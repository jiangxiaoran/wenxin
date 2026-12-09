<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar bgColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="topBox">
			<view class="content">
				<view class="left">
					<!-- #ifndef MP-WEIXIN -->
					<uni-icons type="back" size="20" @click="goback()"/>
					<!-- #endif -->
					<image :src="image" mode="aspectFill" />
					<view>{{goodName}}</view>
				</view>
				<uni-icons type="more-filled" size="24" color="#999999" @click="$refs.topPopup.open()" />
			</view>
		</view>

		<view class="companyBox" @click="callPhone(deliver.tel)" v-if="show">
			<image :src="deliver.logo" mode="aspectFill" />
			<view class="right">
				<view>{{deliver.express_name}}</view>
				<view class="phone"><text>官方电话</text>{{deliver.tel}}<uni-icons type="forward" size="12"/></view>
			</view>
		</view>

		<view class="detailBox" v-if="show">
			<view class="header" @click="$copy(deliver.shipping_code)">
				<text>{{deliver.express_name}}</text>
				<text>{{deliver.shipping_code}}</text>
				<image src="/static/icon/copy.png" />
			</view>
			<view class="deliver">
				<view v-if="list.length==0" class="empty">还没有物流信息~</view>
				<view class=" address" v-if="list.length>0">
					<view class="left"></view>
					<view class="center">
						<view class="after">收</view>
					</view>
					<view class="right">
						<view>{{address}}</view>
					</view>
				</view>
				<view class="content" v-for="(item,index) in list" :key="index" v-if="list.length>0">
					<view class="subContent" v-if="moreButton==1&index<1">
						<view class="left">
							<view class="date">{{item.time.slice(5,10)}}</view>
							<view class="time">{{item.time.slice(10,16)}}</view>
						</view>
						<view class="center">
							<view :class="{active:index==0}"></view>
						</view>
						<view class="right">
							<view v-html="item.context2" @click="verify(item.context)">{{item.context}}</view>
						</view>
					</view>
					<view class="subContent" v-if="moreButton==2">
						<view class="left">
							<view class="date">{{item.time.slice(5,10)}}</view>
							<view class="time">{{item.time.slice(10,16)}}</view>
						</view>
						<view class="center">
							<view :class="{active:index==0}"></view>
						</view>
						<view class="right">
							<view class="type">{{item.type}}</view>
							<view v-html="item.context2" @click="verify(item.context)">{{item.context}}</view>
						</view>
					</view>
				</view>
				<view class="tip" v-if="moreButton==1" @click="moreButton=2">点击查看更多物流详情<image src="/static/icon/down.png"/></view>
			</view>
		</view>
		
		<view v-if="text!==''" class="textBox">{{text}}</view>
		<!-- 顶部功能直达 -->
		<xzw-fastJump ref="topPopup" />
		<!-- 更多商品 -->
		<xzw-recommend v-if="recShow" ref="recommend" @func="func"/>
		<!-- 电话弹窗 -->
		<uni-popup ref="phonePopup" type="bottom">
			<view class="phonePopup">
				<view v-for="(item,index) in phone" :key="index" @click="callPhone(item)">{{item}}</view>
				<view @click="$refs.phonePopup.close()">取消</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				image: "",
				deliver: [],
				list: [],
				goodName: '',
				address: '',
				first: false,
				recShow:false,
				recTotal:1,
				recPage:1,
				moreButton:0,
				phone:[],
				show:false,
				text:''
			};
		},
		methods: {
			func(data){
				this.recTotal=data
			},
			verify(e){
				if((/\d{11}/g).test(e)){
					this.phone=e.match(/\d{11}/g)
					this.$refs.phonePopup.open()
				}
			},
			callPhone(item){
				uni.makePhoneCall({
				    phoneNumber: item 
				});
			},
			getTranspot(order_id) {
				this.$post('shop/api/delivery.php?typ=json', {
					order_id: order_id
				}).then(res => {
					if(res.status==200){
						this.deliver = res.data
						if(!this.deliver.deliver_info||this.deliver.deliver_info.length<2){
							this.moreButton=2
						}else{
							this.list = this.deliver.deliver_info.reverse()
							this.list.forEach((item, i) => {
								item.context2=item.context.replace(/\d{11}/g, "<a style='color:#2EA353;'>$&</a>")
							})
							this.moreButton=1
						}
						setTimeout(()=>{
							this.recShow=true
						},1000)
						this.show=true
					}else{
						this.text=res.msg
					}
				})
			},
			getReturnTranspot(number,id,tel){
				this.$post('shop/api/delivery2.php?typ=json', {
					order_tracking_number:number,
					express_id:id,
					tel:tel
				})
				.then(res => {
					if(res.status==200){
						this.deliver = res.data
						if(!this.deliver.deliver_info||this.deliver.deliver_info.length<2){
							this.moreButton=2
						}else{
							this.list = this.deliver.deliver_info.reverse()
							this.list.forEach((item, i) => {
								item.context2=item.context.replace(/\d{11}/g, "<a style='color:#2EA353;'>$&</a>")
							})
							this.moreButton=1
						}
						this.show=true
					}else{
						this.text=res.msg
					}
				})
			},
			getOrder(order_id) {
				this.$post('index.php?ctl=User_Order&met=detail&typ=json', {
					order_id: order_id
				})
				.then(res => {
					this.address = res.data.delivery.da_province + res.data.delivery.da_city + res.data.delivery.da_county + res.data.delivery.da_address
					this.image = this.toImgSize(res.data.items[0].order_item_image)
					this.goodName=res.data.items[0].item_name
				})
			}
		},
		onReachBottom() {
			if (this.recPage < this.recTotal) {
				this.recPage++
				this.$refs.recommend.getRecommendGoods()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.getOrder(e.order_id)
				if(e.return_tracking_number){
					this.getReturnTranspot(e.return_tracking_number,e.express_id,e.return_tel)
				}else{
					this.getTranspot(e.order_id)
				}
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
		padding: 150upx 0 0 0;
		.topBox {
			z-index: 100;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			padding: 20upx 0;
			background-color: #F8F8F8;
			width: 100%;
			.content{
				background-color: #fff;
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 110upx;
				border-radius: 20upx;
				margin: 0 20upx;
				padding: 0 30upx 0 20upx;
				.left {
					display: flex;
					align-items: center;
					image {
						height: 64upx;
						width: 64upx;
						border-radius: 10upx;
						margin: 0 20upx 0 10upx;
					}
					view {
						font-size: 30upx;
						font-weight: bold;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						width: 400upx;
					}
				}
			}
		}

		.companyBox {
			display: flex;
			align-items: center;
			padding: 26upx 32upx;
			margin: 0 20upx 20upx 20upx;
			border-radius: 20upx;
			background-color: #fff;
			image {
				margin: 0 42upx 0 0;
				width: 88upx;
				height: 88upx;
				border-radius: 50%;
			}

			.right {
				font-size: 28upx;
				.phone {
					font-size: 24upx;
					display: flex;
					align-items: center;
					text {
						margin: 0 10upx 0 0;	
					}
					.uni-icons{
						margin-top: 4upx;
					}
				}
			}
		}

		.detailBox {
			border-radius: 24upx;
			margin: 0 20upx 20upx;
			background-color: #fff;

			.header {
				padding: 0 30upx;
				border-radius: 24upx 24upx 0 0;
				background-color: $mainColor;
				color: #fff;
				display: flex;
				align-items: center;
				height: 70upx;
				font-size: 26upx;

				text {
					margin: 0upx 10upx 0 0;
				}

				image {
					margin: 0 0 3upx 0;
					width: 22upx;
					height: 20upx;
				}
			}
			.empty{
				background-color: #fff;
				text-align: center;
				padding: 30upx 0 80upx;
				border-radius: 0 0 24upx 24upx;
				font-size: 30upx;
			}

			.deliver {
				padding: 50upx 0 0 0;
				.content {
					font-size: 24upx;
					color: #999999;

					.subContent {
						display: flex;
						.left {
							border-right: 1upx solid #E5E5E5;
							width: 122upx;
							text-align: center;
							padding: 0upx 0 0 0;
							.date{
								color: #333;
							}
							.time {
								font-size: 20upx;
							}

						}

						.center {
							width: 48upx;
							view{
								transform: translate(-6upx, 20upx);
								border-radius: 50%;
								height: 13upx;
								width: 13upx;
								background-color: #E5E5E5;
							}
							.active{
								background-color: $mainColor;
							}
						}
						.right {
							padding: 0 0 48upx 0;
							margin: 0 0 0 -10upx;
							width: 540upx;
							.type {
								font-size: 28upx;
							}
						}
					}

				}
				.tip{
					text-align: center;
					font-size: 24upx;
					color:#999999;
					padding: 0 0 20upx 0;
					display: flex;
					align-items: center;
					justify-content: center;
					image{
						height: 26upx;
						width: 26upx;
						margin: 0 0 0 5upx;
					}
				}

				.address {
					display: flex;
					font-size: 24upx;
					color: #999999;
					transform: translateY(10upx);
					.left {
						padding: 0 0 100upx 0;
						border-right: 1upx solid #E5E5E5;
						width: 122upx;
						text-align: center;
						margin: 4upx 0 0 0;
					}
					.center {
						transform: translate(-50%, -5upx);
						view {
							width: 48upx;
							height: 48upx;
							border-radius: 50%;
							color: #fff;
							background-color: #E5E5E5;
							line-height: 48upx;
							text-align: center;
						}
						.after {
							background-color: $mainColor;
						}
					}
					.right {
						padding: 0 0 48upx 0;
						margin: 0 0 0 -10upx;
						width: 540upx;
					}
				}
				.content:last-child {
					.left {
						border: none;
					}
				}
			}
		}
		.phonePopup{
			view{
				background-color: #fff;
				text-align: center;
				font-size: 32upx;
				margin: 0 20upx 20upx;
				height: 80upx;
				line-height: 80upx;
				text-align: center;
				border-radius: 10upx;
			}
		}
		.textBox{
			background-color: #fff;
			border-radius: 24upx;
			margin: 20upx;
			padding: 100upx 0;
			text-align: center;
			font-size: 30upx;
		}
	}
</style>
