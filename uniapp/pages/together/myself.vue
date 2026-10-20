<template>
	<view class="container">
		<view class="headerBox">
			<view class="topBox">
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" @click="goback()" color="#fff" />
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png"/>
					<input type="text" placeholder="搜索商品" v-model="product_name" @confirm="getList(2)">
					<text class="xzwBtn" v-if="product_name!=''" @click="getList(2)">搜索</text>
				</view>
				<uni-icons type="more-filled" size="20" color="#fff" @click="$refs.topPopup.open()" v-if="product_name==''"/>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="changeItem" activeColor="#fff" color="#fff" :bgColor="$mainColor" lineColor="#fff"/>
		</view>
		
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="header">
					<view>订单编号：{{item.order_id}}</view>
					<view v-if="item.gb_enable==0">拼团失败</view>
					<view v-if="item.gb_enable==1">拼团成功</view>
					<view v-if="item.gb_enable==2">拼团中</view>
				</view>
				<view class="good">
					<xzw-imgcache :src="toImgSize(item.order_item_image,200)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.item_name}}</view>
						<view class="priceBox">
							<view><text class="first"><text>¥</text>{{item.order_item_unit_price}}</text><text class="second"><text>¥</text>{{item.item_unit_price}}</text></view>
						</view>
					</view>
				</view>
				<view class="bottom">
					<view v-if="item.gb_enable==0||item.gb_enable==1" @click="jump('/together/being?gb_id='+item.gb_id)">查看详情</view>
					<view v-if="item.gb_enable==2" @click="jump('/together/being?gb_id='+item.gb_id)">邀请好友参团</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="records>0"/>
			<view class="empty" v-if="records==0">
				<image src="/static/icon/emptyOrder.png">
				<view>这里没有订单哦~<text @click="jump('/together/together')">快去拼团看看吧</text></view>
			</view>
		</view>
		<xzw-fastJump ref="topPopup" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:0,
				items:['全部','进行中','拼团成功','拼团失败'],
				list:[],
				page:1,
				records:1,
				gb_enable:-1,
				more:'more',
				product_name:'',
				end:false
			};
		},
		methods: {
			changeItem(e){
				this.current=e
				if(e==0){
					this.gb_enable=-1
				}
				if(e==1){
					this.gb_enable=2
				}
				if(e==2){
					this.gb_enable=1
				}
				if(e==3){
					this.gb_enable=0
				}
				this.getList(2)
			},
			getList(e) {
				if(e==2){
					this.records=1
					this.page=1
					this.list = []
				}
				this.more="loading"
				this.more = 'loading'
				this.$get('index.php?ctl=User_Activity&met=listsUserGroupbooking&typ=json',{
					page:this.page,
					gb_enable:this.gb_enable,
					product_name:this.product_name
				})
				.then(res => {
					var arr=res.data.items
					if(arr.length==0){
						this.end=true
					}
					this.list=this.list.concat(arr) 
					this.records=this.list.length
					this.more = "no"
				})
			}
		},
		onReachBottom() {
			if (!end) {
				this.page++
				this.getList()
			}
		},
		onLoad() {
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
	.container{
		padding: 210upx 0 20upx 0;
		.headerBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			top:0;
			left: 0;
			width: 750upx;
			height: 190upx;
			z-index: 50;
			background-color: $mainColor;
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx 0 10upx;
				box-sizing: border-box;
				.center {
					flex:1;
					position: relative;
					background-color: #F8F8F8;
					border-radius: 34upx;
					margin: 0 10upx;
					image {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						width: 610upx;
						height: 64upx;
						padding: 0 100upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
					}
					.xzwBtn{
						background-color: $lightColor;
						color: #fff;
						position: absolute;
						top:50%;
						right:6upx;
						transform: translateY(-50%);
						width: 120upx;
						height: 60upx;
						color: #fff;
						font-size: 24upx;
						border-radius: 30upx;
					}
				}
			}
		}
		.main{
			/* #ifndef MP-WEIXIN */
			margin-top: var(--status-bar-height);
			/* #endif */
			.content{
				background-color: #fff;
				padding: 0 20upx 20upx;
				margin: 0 20upx 20upx  20upx;
				border-radius: 18upx;
				.header{
					display: flex;
					justify-content: space-between;
					height: 92upx;
					line-height: 92upx;
					font-size: 26upx;
					view:last-child{
						color: $mainColor;
					}
				}
				.good{
					margin: 20upx 0;
					display: flex;
					image{
						height: 174upx;
						width: 174upx;
						margin: 0 20upx 0 0;
						border-radius: 10upx;
					}
					.info{
						width: 520upx;
						.name{
							height: 80upx;
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.priceBox{
							margin:45upx 0 0 0;
							display: flex;
							align-items: center;
							justify-content: space-between;
							font-size: 24upx;
							color: #999999;
							view:first-child{
								.first{
									font-size: 28upx;
									color:$redColor;
									text{
										font-family: none;
									}
								}
								.second{
									text-decoration: line-through;
									margin: 0 0 0 10upx;
									text{
										font-family: none;
									}
								}
							}
						}
					}
				}
				.bottom{
					display: flex;
					flex-direction: column-reverse;
					flex-direction: row-reverse;
					view{
						border: 1upx solid $mainColor;
						color:$mainColor;
						height: 40upx;
						font-size:26upx;
						height: 60upx;
						line-height: 60upx;
						padding: 0 20upx;
						text-align: center;
						border-radius: 30upx;
					}
				}
			}
			.empty{
				text-align: center;
				margin: 40% 0 0 0;
				image{
					width: 148upx;
					height: 142upx;
				}
				view{
					margin: 50upx 0 0 0;
					font-size: 28upx;
					color: #999999;
					text{
						color: $mainColor;
						text-decoration: underline;
					}
				}
			}
		}
	}
</style>