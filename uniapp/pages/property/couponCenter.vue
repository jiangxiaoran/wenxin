<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="领券中心" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<view>¥<text>{{item.redenvelopes_price}}</text></view>
					<view class="second">满{{item.subtotal}}元可用</view>
					<image :src="background3" class="background">
				</view>
				<view class="right">
					<view class="title"><text>平台券</text>
						<view>全平台通用</view>
					</view>
					<view class="bottom">
						<view class="time">{{item.activity_starttime}}-{{item.activity_endtime}}</view>
						<view class="button" @click="takeCoupon(item.activity_id)">点击领取</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/coupon.png" mode="aspectFit" />
			<view>还没有相关的优惠券</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: -1,
				background3: ''
			}
		},
		methods: {
			getList() {
				this.$post('index.php?ctl=Point&met=redenvelopes&typ=json')
					.then(res => {
						var tmp = res.data.items
						var tmp2 = []
						for (var i in tmp) {
							tmp[i].redenvelopes_price = tmp[i].activity_rule.redenvelopes_price
							tmp[i].subtotal = tmp[i].activity_rule.requirement.buy.subtotal
							tmp[i].activity_starttime = tmp[i].activity_starttime.slice(0, 10).replace(/-/g, '.')
							tmp[i].activity_endtime = tmp[i].activity_endtime.slice(0, 10).replace(/-/g, '.')
							tmp2.push(tmp[i])
						}
						this.list = this.list.concat(tmp2)
						this.records = this.list.length
					})
			},
			takeCoupon(activity_id) {
				if (this.$state.hasLogin) {
					this.$get('index.php?ctl=User_Redenvelopes&met=add&typ=json', {
						activity_id: activity_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('领取成功')
						} else {
							this.toast(res.msg)
						}
					})
				} else {
					this.jump('/index/login')
				}
			}
		},
		onLoad() {
			this.getList()
			this.background3 = this.staticPath + '/static/icon/background3.png'
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 20upx 0 30upx 0;

		.main {
			margin: 0 20upx;

			.content {
				margin: 0 0 16upx 0;
				height: 228upx;
				width: 710upx;
				display: flex;

				.left {
					width: 272upx;
					height: 228upx;
					color: #fff;
					text-align: center;
					position: relative;

					image {
						top: 0;
						left: 0;
						z-index: -1;
						position: absolute;
						height: 228upx;
						width: 272upx;
					}

					view:first-child {
						margin: 40upx 0 0 0;
						font-size: 34upx;

						text {
							font-size: 74upx;
							margin: 0 0 0 10upx;
						}
					}

					.second {
						margin: -10upx 0 0 0;
						font-size: 24upx;
					}
				}

				.right {
					width: 444upx;
					background-color: #fff;
					padding: 24upx 18upx 0;
					box-sizing: border-box;

					.title {
						font-size: 26upx;
						height: 130upx;
						display: flex;

						text {
							width: 78upx;
							height: 30upx;
							line-height: 30upx;
							background: #FF3F49;
							border-radius: 6upx;
							color: #fff;
							font-size: 20upx;
							text-align: center;
							display: inline-block;
							margin: 5upx 10upx 0 0;
						}
					}

					.bottom {
						display: flex;
						align-items: center;
						justify-content: space-between;

						.time {
							font-size: 20upx;
							color: #999999;
						}

						.button {
							width: 140upx;
							height: 50upx;
							background: linear-gradient(270deg, rgba(255, 50, 62, 1) 0%, rgba(255, 113, 120, 1) 100%);
							border-radius: 25upx;
							color: #fff;
							font-size: 24upx;
							text-align: center;
							line-height: 50upx;
						}
					}
				}
			}
		}

		.empty {
			text-align: center;

			image {
				width: 116upx;
				height: 116upx;
				margin: 300upx 0 0 0;
			}

			view {
				margin: 40upx 0 12upx;
				font-size: 28upx;
			}
		}
	}
</style>
