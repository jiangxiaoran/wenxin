<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN-->
		<uni-nav-bar title="交易物流" />
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/order/orderTransport?order_id='+item.order_id)">
				<view class="time">{{item.order_finished_time}}</view>
				<view class="box">
					<view class="title">订单已发货</view>
					<view class="info">
						<image :src="toImgSize(item.item[0].order_item_image)" mode="aspectFill" />
						<view class="right">
							<view class="name">{{item.item[0].item_name}}</view>
							<view class="text">物流单号：{{item.logistic?item.logistic.order_tracking_number:'无'}}</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/logistics.png" mode="aspectFit" />
			<view>还没有物流消息~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: 1
			};
		},
		methods: {
			getList() {
				this.$get('index.php?ctl=User_Order&met=lists&typ=json', {
						state_type: 2040
					})
					.then(res => {
						this.list = res.data.items
						this.records = res.data.records
					})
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
	.container {
		.empty {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				margin: 400upx 0 0 0;
			}
			view {
				margin: 20upx 0 12upx;
				font-size: 28upx;
			}
		}
		.main {
			padding: 0 0 50upx 0;
			.content {
				margin: 0 20upx;
				.time {
					font-size: 24upx;
					text-align: center;
					margin: 20upx 0;
				}
				.box {
					padding: 20upx;
					box-sizing: border-box;
					height: 230upx;
					border-radius: 20upx;
					background-color: #fff;

					.title {
						font-size: 28upx;
						font-weight: bold;
						margin: 0 0 10upx 0;
					}
					.info {
						display: flex;
						image {
							width: 140upx;
							height: 140upx;
							border-radius: 10upx;
							margin: 0 20upx 0 0;
						}
						.right {
							width: 500upx;
							font-size: 28upx;
							.name {
								height: 80upx;
								font-size: 28upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.text {
								margin: 5upx 0 0 0;
								font-size: 24upx;
								color: #999999;
							}
						}
					}
				}
			}
		}
	}
</style>
