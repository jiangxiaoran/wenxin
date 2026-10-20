<template>
	<view :class="product_state_id==''?'container':'container normal'">
		<view class="headerBox">
			<view class="topBox">
				<view class="center">
					<image src="/static/icon/search.png" class="search"/>
					<input type="text" placeholder="请输入商品名称" v-model="product_name" @confirm="search">
					<image src="/static/icon/close6.png" class="close" v-if="product_name!==''" @click="product_name=''"/>
				</view>
				<view class="rightText" @click="search">搜索</view>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="changeItem($event)" activeColor="#fff" color="#fff" :bgColor="$mainColor" lineColor="#fff"/>
		</view>
		
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="goodBox">
					<image src="/static/icon/select_after.png" class="circle" v-if="item.select&product_state_id!==''" @click.stop="selectId(item.product_id,index)"/>
					<image src="/static/icon/select_before.png" class="circle" v-if="!item.select&product_state_id!==''" @click.stop="selectId(item.product_id,index)"/>
					<image :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo" lazy-load="true" @click="jump('/goods/detail?product_id='+item.product_id)"/>
					<view :class="product_state_id==''?'info':'info info2'" @click="jump('/goods/detail?product_id='+item.product_id)">
						<view class="name">{{item.product_name}}</view>
						<view class="tip" v-if="item.product_verify_id!==3001">{{item.product_verify_id==3000?'审核未通过':'审核中'}}</view>
						<view class="bottom">
							<view class="peice"><text class="moneyType">¥</text>{{item.product_unit_price}}</view>
							<view class="number">销量{{item.product_sale_num||0}}</view>
						</view>
					</view>
				</view>
				<view class="button">
					<view @click.stop="deleteGood(item.product_id,index)">删除</view>
					<view v-if="item.product_state_id==1001" @click.stop="changeGoodsStatus(item.product_id,1002)">下架</view>
					<view v-if="item.product_state_id==1002" @click.stop="changeGoodsStatus(item.product_id,1001)" :class="{gray:item.canOnShelf==false}">上架</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/good2.png" mode="aspectFit" />
			<view>没有相关商品</view>
		</view>
		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="inBox">
				<view class="selectBox" v-if="product_state_id!==''&records>0">
					<view class="left" @click="selectAll">
						<image src="/static/icon/select_before.png"  v-if="!all"/>
						<image src="/static/icon/select_after.png"  v-if="all"/>
						全选
					</view>
					<view class="right" v-if="product_state_id==1001" @click.stop="changeGoodsStatus(selectArr,1002)">下架</view>
					<view class="right" v-if="product_state_id==1002" @click.stop="changeGoodsStatus(selectArr,1001)">上架</view>
				</view>
				<view class="tabLine">
					<view class="item" @click="jump('/seller/seller')">
						<image src="/static/icon/seller_index.png" mode="aspectFit"/>
						<view>商家中心</view>
					</view>
					<view class="item" @click="jump('/seller/order')">
						<image src="/static/icon/seller_order.png" mode="aspectFit"/>
						<view>订单管理</view>
					</view>
					<view class="item" >
						<image src="/static/icon/seller_good2.png" mode="aspectFit"/>
						<view>商品管理</view>
					</view>
				</view>
			</view>
		</view>
		<xzw-centerPopup ref="confirmPopup" :title="title" :subTitle="subTitle" @confirmClick="confirmClick(type)"/>
		<uni-load-more :status="more" v-if="records>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['全部', '出售中', '仓库中'],
				current: 0,
				page:1,
				rows:8,
				total:1,
				list:[],
				more:'more',
				records:1,
				product_state_id:'',//空为全部,1001出售中,1002仓库中
				product_name:'',//搜索关键词
				allArr:[],
				selectArr:[],
				all:false,
				title:'',
				subTitle:'',
				type:''
			};
		},        
		methods: {
			deleteGood(product_id,index){
				this.index=index
				this.type=1
				this.title="确定要删除商品?"
				this.subTitle="删除后系统不保存!"
				this.product_id=product_id
				this.$refs.confirmPopup.show()
			},
			confirmClick(type){
				this.$refs.confirmPopup.hidden()
				if(this.type==1){
					this.$post('administrator.php?mdu=seller&ctl=Product_Base&met=remove&typ=json',{
						product_id:this.product_id,
					}).then(res => {
						this.toast(res.msg)
						if (res.status==200) {
							this.product_id=''
							this.list.splice(this.index,1)
						} 
					})
				}else{
					this.$post('administrator.php?mdu=seller&ctl=Product_Base&met=editState&typ=json',{
						product_id:this.product_id,
						product_state_id:1002
					})
					.then(res => {
						this.$refs.confirmPopup.hidden()
						this.toast(res.msg)
						if (res.status==200) {
							this.list=[]
							this.page=1
							this.all=false
							this.getList()
						} 
					})
				}
			},
			selectAll(){
				this.selectArr=[]
				if(this.all){
					
					for (var i in this.list) {
						this.list[i].select = false
					}
				}else{
					for (var i in this.list) {
						if(this.list[i].canOnShelf){
							this.list[i].select =true
							this.selectArr.push(this.list[i].product_id)
						}
					}
				}
				this.all=!this.all
				this.list.splice(0,0)
			},
			selectId(product_id,index){
				if(this.list[index].select){
					this.list[index].select=false
					this.selectArr.shift(product_id)
				}else{
					this.list[index].select=true
					this.selectArr.push(product_id)
				}
				if(this.selectArr.length==this.list.length){
					this.all=true
				}else{
					this.all=false
				}
				this.list.splice(0,0)
			},
			search(){
				this.list=[]
				this.page=1
				this.getList()
			},
			changeGoodsStatus(product_id,product_state_id) {
				if(typeof(product_id)=='object'&product_id.length==0){
					return
				}else{
					if(product_state_id==1001){
						this.$post('administrator.php?mdu=seller&ctl=Product_Base&met=editState&typ=json',{
							product_id:product_id,
							product_state_id:product_state_id
						})
						.then(res => {
							if (res.status==200) {
								this.list=[]
								this.page=1
								this.all=false
								this.getList()
								this.toast(res.msg)
							}else{
								this.toast('该商品已被供应商下架，无法上架')
							}
						})
					}else{
						this.type=2
						this.product_id=product_id
						this.title="是否下架商品？"
						this.subTitle="下架后还可以在仓库中上架！"
						this.$refs.confirmPopup.show()
					}
				}
			},
			changeItem(e){
				this.selectArr=[]
				this.all=false
				this.current=e
				if(e==0){
					this.product_state_id=''
				}else if(e==1){
					this.product_state_id=1001
				}else{
					this.product_state_id=1002
				}
				this.list=[]
				this.page=1
				this.getList()
			},
			getList() {
				this.more='loading'
				this.$post('administrator.php?mdu=seller&ctl=Product_Base&met=lists&typ=json',{
					page:this.page,
					rows:this.rows,
					product_name:this.product_name,
					product_state_id:this.product_state_id
				})
				.then(res => {
					if(res.status==200){
						this.list=this.list.concat(res.data.items)
						for (var i in this.list) {
							if(!this.list[i].select){
								this.list[i].select = false
							}
						}
						this.total=res.data.total
						this.records=res.data.records
						if (this.page == this.total) {
							this.more = "no"
						} else {
							this.more = "more"
						}
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.reLaunch('/user/user')
						},1000)
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.all=false
				this.getList()
			}
		},
		onLoad(){
			if(this.$state.hasLogin){
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 220upx 0 120upx 0;
		.headerBox {
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			position: fixed;
			top: 0;
			left: 0;
			width: 750upx;
			height: 200upx;
			z-index: 50;
			background-color: $mainColor;
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx;
				box-sizing: border-box;
				.center {
					position: relative;
					.search {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						width: 616upx;
						height: 64upx;
						border-radius: 34upx;
						padding: 0 90upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
						background-color: #F8F8F8;
					}
					.close{
						position: absolute;
						right: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 40upx;
						width: 40upx;
					}
				}
				.rightText{
					font-size: 28upx;
					color: #fff;
				}
			}
		}
		.main{
			/* #ifndef MP-WEIXIN */
			padding-top:var(--status-bar-height);
			/* #endif */
			.content{
				border-radius: 18upx;
				background-color: #fff;
				margin:0 20upx 20upx;
				padding: 20upx 20upx 32upx;
				.goodBox{
					display: flex;
					align-items: center;
					.circle{
						width: 40upx;
						height: 40upx;
					}
					.logo{
						height: 174upx;
						width: 174upx;
						border-radius: 10upx;
						margin: 0 15upx;
					}
					.info{
						flex: 1;
						height: 174upx;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						.name{
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.tip{
							font-size: 28upx;
							color: $mainColor;
						}
						.bottom{
							display: flex;
							justify-content: space-between;
							font-size: 26upx;
							color: #999999;
						}
					}
					.info2{
						width: 430upx;
					}
				}
				.button{
					display: flex;
					align-items: center;
					flex-direction:row-reverse;
					margin:30upx 0 0 0;
					view{
						margin: 0 0 0 20upx;
						width: 202upx;
						height: 60upx;
						line-height: 60upx;
						text-align: center;
						color: $mainColor;
						border: 1upx solid $mainColor;
						box-sizing: border-box;
						border-radius: 6upx;
						font-size: 26upx;
					}
					.gray{
						color: #999;
						border: 1upx solid #999;
					}
				}
			}
			.content:last-child{
				margin: 0 20upx;
			}
		}
		.empty {
			text-align: center;
			font-size: 28upx;
			image {
				width: 82upx;
				height: 82upx;
				margin: 300upx 0 20upx 0;
			}
		}
		.bottomContainer {
			.inBox{
				width: 100%;
				.selectBox{
					padding: 0 20upx 0 42upx;
					height: 100upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					.left{
						display: flex;
						align-items: center;
						font-size: 28upx;
						image{
							width: 40upx;
							height: 40upx;
							margin:0 20upx 0 0;
						}
					}
					.right{
						font-size: 32upx;
						width: 200upx;
						height: 68upx;
						background-color: $mainColor;
						border-radius: 43upx;
						text-align: center;
						line-height: 68upx;
						color: #fff;
					}
				}
				.tabLine{
					height: 100upx;
					display: flex;
					align-items: center;
					.item{
						width: 33.3%;
						text-align: center;
						font-size: 20upx;
						image{
							height: 40upx;
							width: 40upx;
						}
					}
					.item:nth-child(3){
						color: $mainColor;
					}
				}
			}
		}
	}
	.normal{
		padding: 220upx 0 220upx;
	}
</style>
