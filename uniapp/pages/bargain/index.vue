<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="砍价活动" rightText="砍价规则" @clickRight="jump('/bargain/rule')" :default="false" @clickLeft="goUrl()"/>
		<!-- #endif -->
		<view class="topBox"  v-if="current==1&top.cutprice_banner!==''">
			<image :src="top.cutprice_banner" @click="goIcon(top.cutprice_banner_url)" mode="aspectFill"/>
		</view>
		<view class="headerBox"  v-if="current==1&joinList.length>0">
			<view class="left">公告</view>
			<swiper class="swiper" vertical :autoplay="true" :interval="4000" :duration="500" :circular="true" disable-touch>
				<swiper-item v-for="(item, index) in joinList" :key="index">
					<view>{{item.notice_name}}</view>
				</swiper-item>
			</swiper>	
		</view>
		<view class="mainBox" v-if="current==1">
			<view class="content" v-for="(item,index) in list" :key="index" @click="open(item.ac_id,item.activity_id,item.product_id)">
				<image :src="toImgSize(item.product_image,250)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="number">
						<view class="left">
							<view>{{item.activity_part_num}}人{{item.activity_row.activity_rule.cut_down_min_limit_price}}元拿</view>
							<view><text>原价</text><text></text>{{item.item_unit_price}}</view>
						</view>
						<view class="right">砍价{{item.activity_row.activity_rule.cut_down_min_limit_price}}元得</view>
					</view>
				</view>
			</view>
		</view>
		<view class="mainBox" v-if="current==2">
			<view class="content" v-for="(item,index) in myList" :key="index">
				<image :src="toImgSize(item.product_image,250)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="number">
						<view class="left">
							<view>{{item.activity_part_num}}人{{item.ac_mix_limit_price}}元拿</view>
							<view><text>原价</text><text>¥</text>{{item.ac_sale_price}}</view>
						</view>
						<view class="right" v-if="item.ac_status==1" @click="jump('/bargain/detail?id='+item.ac_id)">砍价{{item.ac_mix_limit_price}}元得</view>
						<view class="right" v-if="item.ac_status==3">砍价失败</view>
						<view class="right" v-if="item.ac_status==2||item.ac_status==4" @click="jump('/bargain/detail?id='+item.ac_id)">待支付</view>
						<view class="right" v-if="item.ac_status==5" @click="jump('/bargain/detail?id='+item.ac_id)">砍价成功</view>
					</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0&current==1">
			<image src="/static/icon/good2.png" class="img"/>
			<view>暂无砍价商品~</view>
		</view>
		<view class="empty" v-if="myRecords==0&current==2">
			<image src="/static/icon/good2.png"/>
			<view>你还没参加过砍价~</view>
		</view>
		<view class="bottomContainer">
			<view @click="current=1" :class="{active:current==1}">砍价商品</view>
			<view @click="myBargain()" :class="{active:current==2}">我的砍价</view>
		</view>
		<uni-popup  type="bottom" ref="bottomPopup" >
		    <view class='bottomPopup'>
				<view class="header"><text @click="$refs.bottomPopup.close()">取消</text><view>选择收货地址</view></view>
				<scroll-view scroll-y class="main">
					<view class="content" v-for="(item,index) in  addressList" :key="index" @click="choose(item)">
						<view class="name">{{item.ud_name}}<text>{{item.ud_mobile}}</text><text class="tag" v-if="item.ud_is_default==1">默认</text></view>
						<view class="address">
							<image src="/static/icon/location2.png" class="location" />
							<view class="center">{{item.ud_province}}{{item.ud_city}}{{item.ud_county}}{{item.ud_address}}</view>
							<view class="right" @click.stop="jump('/address/addressEdit?type=5&ud_id='+item.id)">
								<image src="/static/icon/edit.png" class="edit" />
							</view>
						</view>
					</view>
				</scroll-view>
				<view class="bottom" @click="navTo('/address/addressEdit?type=5')">新增收货地址</view>
		    </view>
		</uni-popup>
		<xzw-centerPopup ref="confirmPopup" title="请确认你的收货地址" :subTitle="subTitle" @confirmClick="confirmClick" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:1,
				top:{},
				joinList:[],
				more:'',
				list:[],
				total:1,
				page:1,
				records:1,
				myList:[],
				myTotal:1,
				myPage:1,
				myRecords:1,
				addressList:[],
				subTitle:'',
				activity_id:'',
				product_id:'',
				address_id:'',
				status:0
			}
		},
		methods:{
			myBargain(){
				if(this.$state.hasLogin){
					this.current=2
				}else{
					this.jump('/index/login')
				}
			},
			goUrl(){
				if(this.status==1){
					this.goback()
				}else{
					this.jump('/user/user')
				}
			},
			choose(item){
				this.address_id=item.ud_id
				this.subTitle=item.ud_province+item.ud_city+item.ud_county+item.ud_address+item.ud_name+item.ud_mobile
				this.$refs.confirmPopup.show()
			},
			confirmClick(){
				this.$refs.confirmPopup.hidden()
				this.$refs.bottomPopup.close()
				this.$post('index.php?ctl=Activity&met=addUserCutPriceActivity&typ=json',{
					activity_id: this.activity_id,
					product_item_id: this.product_id,
					address_id: this.address_id
				})
				.then(res => {
					if(res.status==200){
						this.jump('/bargain/detail?type=1&id='+res.data.ac_id)
					}else{
						this.toast(res.msg)
					}
				})
			},
			getAddress() {
				this.$get('index.php?ctl=User_DeliveryAddress&met=lists&typ=json',{
					page:this.page,
					rows:100
				}).then(res => {
					this.addressList = res.data.items
				})
			},
			open(ac_id,activity_id,product_id){
				this.activity_id=activity_id
				this.product_id=product_id
				if(ac_id){
					this.jump('/bargain/detail?id='+ac_id)
				}else{
					this.$refs.bottomPopup.open()
				}
			},
			getBanner() {
				this.more="loading"
				this.$post('index.php?ctl=Activity&met=pageCutPriceActivity&typ=json')
				.then(res => {
					this.top=res.data
					if(res.data.cutprice_success_list.length>0){
						var joinList=res.data.cutprice_success_list.splice(0,20)
						for(var i in joinList){
							joinList[i].notice_id=joinList[i].id
							joinList[i].notice_name=joinList[i].user_name+'砍价成功，'+joinList[i].ac_sale_price+'元拿'+joinList[i].product_name
						}
						this.joinList=joinList
					}
				})
			},
			getList() {
				this.more="loading"
				this.$post('index.php?ctl=Activity&met=listsCutPriceActivity&typ=json', {
					page:this.page,
					sidx:'activity_item_starttime',
					sord:'DESC'
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.total = res.data.total
					this.records = this.list.length
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getMyList() {
				this.more="loading"
				this.$post('index.php?ctl=Activity&met=homeCutPriceActivity&typ=json', {
					page:this.myPage,
					sidx:'ac_datetime',
					sord:'DESC'
				}).then(res => {
					this.myList = this.myList.concat(res.data.items)
					this.myTotal = res.data.total
					this.myRecords = this.myList.length
					if (this.myPage == this.myTotal) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.current==1&this.page < this.total) {
				this.page++
				this.getList()
			}
			if (this.current==2&this.myPage < this.myTotal) {
				this.myPage++
				this.getMyList()
			}
		},
		onShow() {
			if(this.$state.hasLogin){
				this.myPage=1
				this.myList=[]
				this.page=1
				this.list=[]
				this.getMyList()
				this.getList()
			}else{
				this.records=0
				this.myRecords=0
			}
		},
		onLoad(e) {
			// #ifdef H5
			this.wechatShare()
			// #endif
			if(e.id){
				this.current=e.id
			}
			if(e.status){
				this.status=e.status
			}
			this.getBanner()
			if(this.$state.hasLogin){
				this.getAddress()
			}
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
.container{
	padding: 0 0 90upx;
	.topBox{
		height: 316upx;
		image{
			height: 316upx;
			width: 100%;
		}
	}
	.headerBox{
		padding: 0 20upx;
		font-size: 28upx;
		height: 80upx;
		display: flex;
		align-items: center;
		justify-content: space-between;
		.left{
			width: 100upx;
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 0 20upx 0 0;
			width: 60upx;
			height: 34upx;
			border-radius: 10upx;
			background-color: $mainColor;
			color: #fff;
			font-size: 24upx;
			box-shadow: 2upx 4upx 10upx 0 $lightColor;
		}
		.swiper{
			flex:1;
			height: 40upx;
			line-height: 42upx;
		}
	}
	.mainBox{
		background-color: #fff;
		padding: 20upx 0 0 0;
		.content{
			padding: 0 20upx;
			display: flex;
			margin-bottom: 40upx;
			image{
				width: 212upx;
				height: 212upx;
				border-radius: 10upx;
				margin-right: 14upx;
			}
			.info{
				flex:1;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				.name{
					font-size: 28upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
				}
				.number{
					display: flex;
					align-items: center;
					justify-content: space-between;
					.left{
						view:first-child{
							color: #999;
							font-size: 24upx;
						}
						view:last-child{
							color: $redColor;
							font-size: 32upx;
							font-weight: bold;
							text{
								font-size: 24upx;
							}
							text:last-child{
								margin: 0 0 0 10upx;
							}
						}
					}
					.right{
						width: 206upx;
						height: 60upx;
						background-color: $mainColor;
						color: #fff;
						font-size: 28upx;
						border-radius: 44upx;
						text-align: center;
						line-height: 60upx;
						box-shadow: 0 8upx 16upx 0 $lightColor;
					}
				}
			}
		}
	}
	.bottomContainer{
		position: fixed;
		bottom: 0;
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: space-between;
		view{
			height: 88upx;
			color: #FFFFFF;
			width: 50%;
			font-size: 30upx;
			background-color: $lightColor;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.active{
			background-color:$mainColor;
		}
	}
	.empty {
		text-align: center;
		font-size: 28upx;
		image{
			margin: 400upx 0 20upx;
			width: 74upx;
			height: 82upx;
			&.img{
				margin: 200upx 0 20upx;
			}
		}
	}

	.bottomPopup{
		background-color: #fff;
		height: 880upx;
		.header{
			height: 80upx;
			position: absolute;
			top:0;
			width: 100%;
			background-color: #fff;
			z-index: 10;
			display: flex;
			align-items: center;
			justify-content:center;
			font-size: 28upx;
			border-bottom: 1px solid #d8d8d8;
			text{
				position: absolute;
				left:20upx;
			}
		}
		.main {
			height: 680upx;
			padding: 100upx 20upx 0 20upx;
			.content {
				padding: 28upx 0;
				border-bottom: 1px solid #d8d8d8;
				.name {
					display: flex;
					align-items: center;
					font-size: 28upx;
					font-weight: bold;
					text:first-child {
						margin: 0 20upx 0 56upx;
					}
					.tag{
						width:56upx;
						height:28upx;
						line-height: 28upx;
						background:$mainColor;
						border-radius:8upx;
						color: #fff;
						font-size: 20upx;
						text-align: center;
						padding: 0 2upx;
					}
				}
				.address {
					display: flex;
					font-size: 24upx;
					color: #999999;
					margin: 14upx 0 0 0;
					.location {
						width: 22upx;
						height: 26upx;
						margin: 6upx 6upx 0 0;
					}
					.center {
						width: 538upx;
					}
					.right{
						position: relative;
						width: 80upx;
						margin: 0 0 0 70upx;
						.edit {
							position: absolute;
							top: 13upx;
							right: 10upx;
							width: 18upx;
							height: 18upx;
						}
					}
				}
			}
		}
		.bottom{
			background-color: #fff;
			border-top: 1upx solid #d8d8d8;
			width: 100%;
			height: 100upx;
			position: absolute;
			bottom:0;
			font-size: 28upx;
			text-align: center;
			line-height: 100upx;
		}
	}
}
</style>
