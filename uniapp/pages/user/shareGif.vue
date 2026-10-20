<template>
	<view class="container">
		<view class="main">
			<!-- @longtap="saveImgToLocal()" -->
			<!-- <image :src="shareImg" mode="widthFix" class="shareImg" @click="$refs.sharePopup.open()" /> -->
			<image :src="shareImg" mode="widthFix" class="shareImg" @longtap="saveImgToLocal()" />
			<view class="inviteList">
				<view class="invite">
					<view class="head">-<text>成功邀请用户</text>-</view>
					<view class="center">
						<view class="list" v-for="(item,index) in inviteList" :key="index" v-if="inviteList.length>0">
							<view class="l_left">
								<image :src="item.user_avatar" mode="aspectFill" />
								<text>{{item.user_mobile.replace(/^(\d{3})\d{4}(\d+)/, '$1****$2')}}</text>
							</view>
							<view class="l_right">{{item.add_date}}</view>
						</view>
						<view @click="addInvite()" v-if="inviteList.length > 0 && page<total" class="more">查看更多</view>
						<view v-if="inviteList.length > 0 && page==total" class="more">没有更多数据了~</view>
						<view class="empty" v-if="inviteList.length == 0">
							<view>暂无相关数据～</view>
						</view>
					</view>
				</view>

			</view>
			<!-- 分享弹窗 -->
			<uni-popup ref="sharePopup" type="bottom">
				<view class="sharePopup">
					<view class='title'>分享到</view>
					<view class='content'>
						<view @click="share(1)">
							<image src="/static/icon/wx.png" />
							<text>微信好友</text>
						</view>
						<view @click="share(2)">
							<image src="/static/icon/friends.png" />
							<text>朋友圈</text>
						</view>
						<view @click="sharePhoto()">
							<image src="/static/icon/poster.png" />
							<text>保存到相册</text>
						</view>
					</view>
					<view class='cancel' @click="$refs.sharePopup.close()">取消</view>
				</view>
			</uni-popup>
			<!-- #ifdef H5 -->
			<uni-popup type="top" ref="shareWxPopup">
				<view class="shareWxPopup" @click="$refs.shareWxPopup.close()">
					<image :src="staticPath+'/static/icon/wx_share.png'" />
				</view>
			</uni-popup>
			<!-- #endif -->
		</view>

	</view>
</template>
<script>
	export default {
		data() {
			return {
				qrImg: '',
				inviteList: [],
				page: 1,
				total: '',
				shareImg: '', //分享海报
				shareUrl: ''
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if (this.$state.hasLogin) {
					var shareUrl = 'https://shop.xunyoutest.com/h5/#/pages/index/index?share=' + this.$state.userInfo.user_id
				} else {
					var shareUrl = 'https://shop.xunyoutest.com/h5/#/pages/index/index?share=' + this.$state.userInfo.user_id
				}
				return {
					title: this.baseName,
					path: shareUrl,
					imageUrl: this.shareImg
				}
			},
			onShareTimeline(res) {
				if (this.$state.hasLogin) {
					var shareUrl = this.baseUrl + '/pages/index/index?share=' + this.$state.userInfo.user_id
				} else {
					var shareUrl = this.baseUrl + '/pages/index/index?share=' + this.$state.userInfo.user_id
				}
				return {
					title: this.baseName,
					path: shareUrl,
					imageUrl: this.goodInfo.product_image
				}
			},
			// #endif
			// 分享
			share(e) {
				var that = this
				if (e == 1) {
					//#ifdef H5
					this.$refs.shareWxPopup.open()
					//#endif
					// #ifdef APP-PLUS
					uni.share({
						provider: "weixin",
						scene: "WXSceneSession",
						type: 0,
						href: this.shareUrl,
						title: this.baseName,
						summary: this.baseDesc,
						imageUrl: this.shareImg,
						success: function(res) {
							console.log("success:" + JSON.stringify(res));
						},
						fail: function(err) {
							console.log("fail:" + JSON.stringify(err));
						}
					});
					// #endif
				} else if (e == 2) {
					//#ifdef H5
					this.$refs.shareWxPopup.open()
					//#endif
					// #ifdef APP-PLUS
					uni.share({
						provider: "weixin",
						scene: "WXSenceTimeline",
						type: 0,
						href: this.shareUrl,
						title: this.baseName,
						imageUrl: this.shareImg,
						success: function(res) {
							console.log("success:" + JSON.stringify(res));
						},
						fail: function(err) {
							console.log("fail:" + JSON.stringify(err));
						}
					});
					// #endif
				} else {
					//#ifdef H5
					this.toast('长按海报保存到相册')
					//#endif
					// #ifdef APP-PLUS
					uni.saveImageToPhotosAlbum({
						filePath: this.shareImg,
						success: function(res) {
							that.closeShare()
							that.toast('保存成功,分享给好友吧')
						}
					});
					// #endif
				}
			},
			sharePhoto() {
				//#ifdef H5
				this.toast('长按图片发送给好友')
				this.$refs.sharePopup.close()
				//#endif
				// #ifndef H5
				uni.downloadFile({
					url: this.shareImg, //图片地址
					success: res => {
						if (res.statusCode == 200) {
							uni.saveImageToPhotosAlbum({
								filePath: res.tempFilePath,
								success: function() {
									uni.showToast({
										title: "保存成功",
										icon: 'none'
									});
								},
								fail: function() {
									uni.showToast({
										title: "保存失败",
										icon: 'none'
									});
								}
							});
						}
					}
				})
				// #endif
			},
			saveImgToLocal() {
				uni.downloadFile({
					url: this.shareImg, //图片地址
					success: res => {
						if (res.statusCode == 200) {
							uni.saveImageToPhotosAlbum({
								filePath: res.tempFilePath,
								success: function() {
									uni.showToast({
										title: "保存成功",
										icon: 'none'
									});
								},
								fail: function() {
									uni.showToast({
										title: "保存失败",
										icon: 'none'
									});
								}
							});
						}
					}
				})
			},
			addInvite() {
				this.page++
				this.getInvite()
			},
			getInvite() {
				this.$get('index.php?ctl=Share_Redenvelopes&met=share_user&typ=json', {
					page: this.page,
					row: 10
				}).then(res => {
					if (res.status == 200) {
						this.inviteList = this.inviteList.concat(res.data.items)
						this.total = res.data.total
					}
				})
			},
			getShare() {
				var url = 'index.php?ctl=Share_Redenvelopes&met=share&typ=json'
				// #ifdef MP-WEIXIN
				var url = 'index.php?ctl=Share_Redenvelopes&met=share_wap&typ=json'
				// #endif 
				this.$get(url, {
					url: 'https://shop.xunyoutest.com/h5/#/pages/index/index?share=' + this.$state.userInfo.user_id
				}).then(res => {
					if (res.status == 200) {
						// this.qrcode = res.data.invite_info.qrcode
						this.shareImg = res.data.hbImg
						//分享相关
						if (this.$state.hasLogin) {
							this.shareUrl = 'https://shop.xunyoutest.com/h5/#/pages/index/index?share=' + this.$state.userInfo.user_id
						} else {
							this.shareUrl = 'https://shop.xunyoutest.com/h5/#/pages/index/index?share=' + this.$state.userInfo.user_id
						}
						// #ifdef H5
						var info = {
							title: this.baseName,
							desc: this.baseDesc,
							link: this.shareUrl,
							imgUrl: this.shareImg
						}
						this.wechatShare(info)
						// #endif
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getInvite()
			}
		},
		onLoad(e) {
			if (this.$state.hasLogin) {
				this.getInvite()
				this.getShare()
			} else {
				this.jump('/index/login')
			}
		}
	}
</script>
<style lang="scss">
	.container {
		.tabLine {
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top: 0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top: calc(var(--status-bar-height));
			/* #endif */
			padding: 0 80upx;
			box-sizing: border-box;
			z-index: 100;
		}

		.main {
			background: linear-gradient(180deg, #EA3C51 0%, #F23C39 100%);
			padding: 0 0 50upx;

			.shareImg {
				position: relative;
				left: 0;
				right: 0;
				width: 100%;
				height: 80vh;
			}

			.inviteList {
				background-color: #FFF6E9;
				border-radius: 13upx;
				margin: 30upx 14upx 0;
				display: flex;
				flex-direction: column;

				.invite {
					border-radius: 13upx;
					border: 2upx dashed #F4BC7C;
					margin: 16upx 18upx;

					.head {
						color: #FF7B02;
						font-size: 46upx;
						font-weight: 550;
						margin: 36upx auto 20upx;
						text-align: center;

						text {
							margin: 0 30upx;
						}
					}

					.center {
						padding: 0upx 22upx;
						height: 350upx;
						overflow-y: scroll;

						.list {
							display: flex;
							justify-content: space-between;
							align-items: center;
							padding: 16upx 0;
							border-top: 2upx solid #F28439;

							.l_left {
								display: flex;
								align-items: center;

								::v-deep image {
									width: 84upx;
									height: 84upx;
									border-radius: 50%;
								}

								text {
									margin-left: 30upx;
									color: #FF5F02;
									font-size: 32upx;
								}
							}

							.l_right {
								font-size: 24upx;
								color: #FF5F02;
							}
						}

						.list:first-child {
							border-top: none;
						}

						.more {
							font-size: 24upx;
							color: #ff9035;
							text-align: center;
							margin-top: 10upx;
						}

						.empty {
							text-align: center;
							color: #999999;
							font-size: 24upx;
							margin: 7% auto;
						}
					}
				}
			}

		}

		.sharePopup {
			border-radius: 20upx 20upx 0 0;
			height: 508upx;
			width: 750upx;
			background-color: #fff;
			text-align: center;
			margin: 0 auto;

			.title {
				font-size: 32upx;
				font-weight: bold;
				padding: 32upx 0 80upx 0;
			}

			.content {
				display: flex;
				justify-content: space-around;

				view {
					image {
						width: 104upx;
						height: 104upx;
					}

					text {
						display: block;
						font-size: 28upx;
					}
				}
			}

			.cancel {
				width: 680upx;
				height: 88upx;
				line-height: 88upx;
				border-radius: 43upx;
				background-color: #F8F8F8;
				margin: 80upx auto 0 auto;
				color: #999999;
				font-size: 28upx;
			}
		}

		.shareBox {
			.top {
				display: flex;
				justify-content: space-between;

				.other {
					width: 84upx;
				}

				.sharePicture {
					image {
						width: 580upx;
						height: 750upx;
						border-radius: 20upx;
					}
				}
			}

			.kong {
				height: 30upx;
			}

			.sharePopup {
				border-radius: 20upx 20upx 0 0;
				height: 440upx;
				width: 100%;
				background-color: #fff;
				text-align: center;

				.title {
					color: #333;
					font-size: 32upx;
					font-weight: bold;
					padding: 32upx 0 50upx 0;
				}

				.content {
					display: flex;
					justify-content: space-around;

					view {
						image {
							width: 104upx;
							height: 104upx;
						}

						text {
							display: block;
							font-size: 28upx;
						}
					}
				}

				.cancel {
					width: 680upx;
					height: 88upx;
					line-height: 88upx;
					border-radius: 43upx;
					background-color: #F8F8F8;
					margin: 40upx auto 0;
					color: #999999;
					font-size: 28upx;
				}
			}
		}
	}
</style>
