<script>
	import { captureChannelFromOptions, bootstrapPropertyEntry, getPropertyEntry } from './common/propertyChannel.js'
	export default {
		onLaunch: function(options) {
			// 物业渠道码 / 业主小程序跳转参数
			try {
				captureChannelFromOptions(options || {})
			} catch (e) {}

			var that = this
			var runPropertyBootstrap = function(hasLogin) {
				try {
					if (!getPropertyEntry()) return
					bootstrapPropertyEntry(
						function(url, data) {
							return that.$post ? that.$post(url, data || {}) : Promise.resolve(null)
						},
						function(user) {
							if (user) that.$login(user)
						},
						!!hasLogin,
						function(msg) {
							if (msg) uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
						}
					)
				} catch (e2) {}
			}

			uni.getStorage({
				key: 'userInfo',
				success: (res) => {
					this.$login(res.data)
					// 入口 A（带手机号）静默登录+bind；入口 B / 已登录再进则 bind
					runPropertyBootstrap(true)
				},
				fail: () => {
					// 未本地登录：仍尝试入口 A 静默跳转
					runPropertyBootstrap(false)
				}
			})
			this.appCheck()
			
			
			
			// #ifdef MP-WEIXIN
			this.checkVersionUpdate();
			
			//静默更新
			//this.silentUpdate();
			// #endif
			
		},
		methods:{
			checkVersionUpdate() {
				const updateManager = uni.getUpdateManager();
				updateManager.onCheckForUpdate((res) => {
					if (res.hasUpdate) {
						console.log('有新版本，准备下载更新');
						// 触发下载更新操作
						updateManager.onUpdateReady(() => {
							uni.showModal({
								title: '更新提示',
								content: '检测到新版本，是否立即更新？',
								success: (modalRes) => {
									if (modalRes.confirm) {
										// 应用新版本并重启小程序
										updateManager.applyUpdate();
									}
								}
							});
						});
						updateManager.onUpdateFailed(() => {
							console.log('版本更新失败');
						});
					} else {
						console.log('当前已是最新版本');
					}
				});
			},
			
			//静默更新
			silentUpdate() {
				// 获取更新管理器
				const updateManager = uni.getUpdateManager();
				// 检查是否有新版本
				updateManager.onCheckForUpdate((res) => {
					if (res.hasUpdate) {
						// 新版本下载成功并准备好后应用更新
						updateManager.onUpdateReady(() => {
							updateManager.applyUpdate();
						});
						// 新版本下载失败的处理
						updateManager.onUpdateFailed(() => {
							console.log('静默更新失败');
						});
					}
				});
			}
			
			
		},
	
	
	}
</script>
<style lang="scss">
	/* #ifdef H5 */
	.shareWxPopup{
		text-align: center;
		image{
			width: 579upx;
			height: 431upx;
		}
	}
	/* #endif */

	/* #ifndef APP-NVUE */
	body {
		color: #333333;
		background-color: #F8F8F8;
		max-width: 750upx;
		margin: 0 auto;
	}
	* {
	  scrollbar-width: none;
	}
	body::-webkit-scrollbar,
	.uni-scroll-view::-webkit-scrollbar{
		display: none;
	}
	::v-deep .uni-toast .uni-toast__content{
		padding: 0 5upx;
		font-size: 28upx;
	}
	.xzwBtn,
	.text_center{
		display: flex;
		align-items: center;
		justify-content: center;
		box-sizing: border-box;
	}
	.xzwBtn_dark{
		display: flex;
		align-items: center;
		justify-content: center;
		color: #fff;
		background-color: $mainColor;
		border: 1px solid $mainColor;
		box-sizing: border-box;
	}
	.xzwBtn_light{
		display: flex;
		align-items: center;
		justify-content: center;
		color: $mainColor;
		background-color: #fff;
		border: 1px solid $mainColor;
		box-sizing: border-box;
	}
	.xzwBtn:active,
	.xzwBtn_light:active,
	.xzwBtn_dark:active{
		opacity: 0.9;
	}
	.xzw_word1{
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 1;
		-webkit-box-orient: vertical;
	}
	.xzw_word2{
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}
	.uni-input-placeholder{
		color: #999999;
	}
	.vjs-big-play-button {
		position: fixed;
		top: 50% !important;
		left: 50% !important;
		transform: translate(-50%, -50%);
	}
	.uni-tabbar {
		max-width: 750upx;
		margin: 0 auto;
		box-shadow: 0 -4upx 14upx 0 rgba(229, 229, 229, 0.5);
	}
	.emojiImg{
		vertical-align: middle;
	}
	.goodsDetail {
		max-width: 750upx !important;
		background-color: #fff;
		.ssd-module-wrap{
			.ssd-module{
				margin: 0 auto;
			}
		}
		table{
			height: auto;
			tr{
				width: 750upx !important;
			}
			td{
				width: 750upx !important;
				text-align: left;
			}
			img{
				width: 750upx !important;
				height: auto;
			}
		}
		p,div {
			text-align: left;
			font-size: 28upx !important;
			img {
				width: 750upx !important;
				display: block;
				height: auto !important;
			}
			a {
				text-decoration: none;
				color: #333333;
			}
		}
		ul {
			padding: 20upx;
			list-style: none;
			text-align: left;
			font-size: 24upx;
			line-height: 40upx;
			li {
				img {
					width: 750upx;
					display: block;
					height: 100%;
				}
			}
		}
	}
	.helpContent {
		p {
			font-size: 28upx !important;
			margin: 0 0 34upx 0 !important;
			line-height: 40upx !important;
			img {
				width: 100% !important;
				display: block;
				height: 100% !important;
			}
			span {
				font-size: 28upx !important;
			}
		}
		h1,h2,h3,h4,h5,h6,li {
			font-size: 28upx !important;
		}
		ol {
			padding: 0 0 0 30upx;
		}
	}
	.like {
		animation: like 0.4s;
	}
	.nolike {
		animation: nolike 0.4s;
	}
	@keyframes like {
		0% {
			transform: scale(.1, .1);
		}
	
		100% {
			transform: scale(1.2, 1.2);
		}
	}
	@keyframes nolike {
		0% {
			transform: scale(.1, .1);
		}
		100% {
			transform: scale(1.2, 1.2);
		}
	}
	.bottomContainer {
		box-shadow: 0 -4upx 14upx 0 rgba(229, 229, 229, 0.5);
		padding-bottom: env(safe-area-inset-bottom);
		display: flex;
		align-items: center;
		position: fixed;
		left: 0;
		right: 0;
		margin: 0 auto;
		bottom: 0;
		width: 750upx;
		background-color: #FFFFFF;
	}
	.bottomFixed{
		display: flex;
		align-items: center;
		justify-content: center;
		position: fixed;
		bottom: 30upx;
		margin-bottom: env(safe-area-inset-bottom);
	}
	/* #endif */
</style>
