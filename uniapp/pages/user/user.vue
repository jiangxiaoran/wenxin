<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<view class="headerBox"></view>
		<!-- #endif -->
		<view class="topBox">
			<div class="header">
				<!-- #ifdef MP-WEIXIN -->
				<view class="left"></view>
				<!-- #endif -->
				<!-- #ifndef MP-WEIXIN -->
				<view class="left">个人中心</view>
				<!-- #endif -->
				<view class="right">
					<image src="/static/icon/set2.png" @click="navTo('/user/set')" mode="widthFix" />
					<image src="/static/icon/message2.png" @click="navTo('/user/message')" mode="widthFix" />
					<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
				</view>
			</div>
		</view>
		<view class="centerBox">
			<view class="user">
				<view class="left">
					<image src="/static/icon/header.png" class="img-cache" v-if="loginStatus==1" @click="goUrl()" />
					<xzw-imgcache :src="member_info.user_avatar" class="img-cache" v-if="loginStatus==2"
						@click="goUrl()" mode="aspectFill" />
				</view>
				<view class="center" @click="goUrl()">
					<view class="name" v-if="loginStatus==1">游客</view>
					<view class="name" v-if="loginStatus==2">{{member_info.user_nickname}}</view>
					<view class="grade" v-if="loginStatus==1">去登录</view>
					<view class="grade" v-if="loginStatus==2&&member_info.user_level_name">
						等级<text>{{member_info.user_level_name}}</text></view>
				</view>
				<view class="change" v-if="result" @click="jump('/seller/seller')">切换卖家</view>
			</view>
			<view class="number">
				<view class="box" @click="navTo('/user/favorite?id=1')">
					<view>{{member_info.favorites_goods||0}}</view>
					<view>关注商品</view>
				</view>
				<view class="box" @click="navTo('/user/favorite?id=2')">
					<view>{{member_info.favorites_store||0}}</view>
					<view>关注店铺</view>
				</view>
				<view class="box" @click="navTo('/user/history')">
					<view>{{member_info.browser||0}}</view>
					<view>浏览记录</view>
				</view>
			</view>
		</view>
		<view class="vipBox" v-if="loginStatus==2" :style="{backgroundImage:'url(' + vip_my_bg + ')'}">
			<view class="vip_left">
				<view class="img text_center">
					<image src="/static/vip/vip_my_header.png" />
				</view>
				<view class="text" v-if="showPage">
					<view>{{plusTime==''?'开通立享会员价':plusTime+'到期'}}</view>
					<view>会员享不停</view>
				</view>
			</view>
			<view class="vip_right text_center" v-if="showPage" @click="navTo('/vip/vip')">查看</view>
		</view>
		<view class="content">
			<view class="title"><text>我的订单</text><text @click="navTo('/order/orderList?id=0')">查看全部</text></view>
			<view class="iconBox">
				<view class="icon" @click="navTo('/order/orderList?id=1')">
					<view>
						<image src="/static/icon/daifukuan.png" mode="aspectFit">
					</view>
					<view>待付款</view>
					<text v-if="waitPay>0">{{waitPay}}</text>
				</view>
				<view class="icon" @click="navTo('/order/orderList?id=2')">
					<view>
						<image src="/static/icon/daifahuo.png" mode="aspectFit">
					</view>
					<view>待发货</view>
					<text v-if="waitSend>0">{{waitSend}}</text>
				</view>
				<view class="icon" @click="navTo('/order/orderList?id=3')">
					<view>
						<image src="/static/icon/daishouhuo.png" mode="aspectFit">
					</view>
					<view>待收货</view>
					<text v-if="waitReceipt>0">{{waitReceipt}}</text>
				</view>
				<view class="icon" @click="navTo('/order/evaluateList')">
					<view>
						<image src="/static/icon/pingjia.png" mode="aspectFit">
					</view>
					<view>待评价</view>
					<text v-if="waitEvaluate>0">{{waitEvaluate}}</text>
				</view>
				<view class="icon" @click="navTo('/order/return')">
					<view>
						<image src="/static/icon/shouhou.png" mode="aspectFit">
					</view>
					<view>退换/售后</view>
					<text class="number" v-if="reback>0">{{reback}}</text>
				</view>
			</view>
		</view>

		<view class="content">
			<view class="title"><text>到家服务</text><text></text></view>
			<view class="iconBox">
				<view class="icon" @click="navTo('/service/list')">
					<view>
						<image src="/static/icon/index_dianpu2.png" mode="aspectFit">
					</view>
					<view>服务大厅</view>
				</view>
				<view class="icon" @click="navTo('/service/orders')">
					<view>
						<image src="/static/icon/daifukuan.png" mode="aspectFit">
					</view>
					<view>服务订单</view>
				</view>
				<view class="icon" v-if="isTechnician" @click="navTo('/technician/index')">
					<view>
						<image src="/static/icon/index_rexiao2.gif" mode="aspectFit">
					</view>
					<view>技师工作台</view>
				</view>
				<view class="icon" v-if="isVillageAdmin" @click="navTo('/hometown/admin/index')">
					<view>
						<image src="/static/hometown/tab-home-on.png" mode="aspectFit">
					</view>
					<view>村务管理</view>
				</view>
			</view>
		</view>

		<view class="content">
			<view class="title"><text>虚拟订单</text><text @click="navTo('/order/virtualList?id=0')">查看全部</text></view>
			<view class="iconBox">
				<view class="icon" @click="navTo('/order/virtualList?id=1')">
					<view>
						<image src="/static/icon/daifukuan.png" mode="aspectFit">
					</view>
					<view>待付款</view>
					<text class="number number2" v-if="virtul_wait_pay>0">{{virtul_wait_pay}}</text>
				</view>
				<view class="icon" @click="navTo('/order/virtualList?id=2')">
					<view>
						<image src="/static/icon/daifahuo.png" mode="aspectFit">
					</view>
					<view>待使用</view>
					<text class="number number2" v-if="virtul_wait_shippind>0">{{virtul_wait_shippind}}</text>
				</view>
				<view class="icon" @click="navTo('/order/evaluateList?kind_id=1202')">
					<view>
						<image src="/static/icon/pingjia.png" mode="aspectFit">
					</view>
					<view>待评价</view>
					<text class="number number2" v-if="virtul_wait_emmal>0">{{virtul_wait_emmal}}</text>
				</view>
				<view class="icon" @click="navTo('/order/return?order_typ=vir')">
					<view>
						<image src="/static/icon/shouhou.png" mode="aspectFit">
					</view>
					<view>退订服务</view>
					<text class="number number2" v-if="virtul_order_return>0">{{virtul_order_return}}</text>
				</view>
			</view>
		</view>
		<view class="content">
			<view class="title"><text>我的财产</text><text></text></view>
			<view class="iconBox">
				<view class="icon" @click="navTo('/property/property')">
					<view>
						<image src="/static/icon/money.png" mode="aspectFit">
					</view>
					<view>余额</view>
				</view>
				<view class="icon" @click="navTo('/property/card')">
					<view>
						<image src="/static/icon/chongzhi.png" mode="aspectFit">
					</view>
					<view>充值卡</view>
				</view>
				<view class="icon" @click="navTo('/property/coupon')">
					<view>
						<image src="/static/icon/hongbao.png" mode="aspectFit">
					</view>
					<view>优惠券</view>
				</view>
				<view class="icon" @click="navTo('/property/point')">
					<view>
						<image src="/static/icon/jifen.png" mode="aspectFit">
					</view>
					<view>积分</view>
				</view>
				<!-- <view class="icon" @click="navTo('/note/info')">
					<view>
						<image src="/static/icon/note.png" mode="aspectFit">
					</view>
					<view>白条</view>
				</view> -->
			</view>
		</view>
		<!-- <view class="survey" @click="navTo('/user/survey')" v-if="isShows == 1">
			<image src="../../static/icon/survey.png" mode="" />
		</view> -->
		<view class="content last">
			<view class="title"><text>更多服务</text><text></text></view>
			<view class="iconBox">
				<view class="icon" @click="navTo('/together/myself')">
					<view>
						<image src="/static/icon/duoren.png" mode="aspectFit">
					</view>
					<view>我的拼团</view>
				</view>
				<view class="icon" @click="navTo('/bargain/index?id=1')">
					<view>
						<image src="/static/icon/kanjia.png" mode="aspectFit">
					</view>
					<view>砍价</view>
				</view>
				<view class="icon" @click="navTo('/distribution/distribution')" v-if="distributionShow==1">
					<view>
						<image src="/static/icon/tuiguang.png" mode="aspectFit">
					</view>
					<view>推广中心</view>
				</view>
				<view class="icon" @click="goShop">
					<view>
						<image src="/static/icon/shop3.png" mode="aspectFit">
					</view>
					<view>我的小店</view>
				</view>
				<view class="icon" @click="navTo('/user/shareGif')">
					<view>
						<image src="/static/icon/shareIcon.png" mode="aspectFit">
					</view>
					<view>分享有礼</view>
				</view>
				<view class="icon" @click="navTo('/address/address')">
					<view>
						<image src="/static/icon/dizhi.png" mode="aspectFit">
					</view>
					<view>收货地址</view>
				</view>
				<!-- <view class="icon" @click="navTo('/user/fenzhang')">
					<view><image src="/static/icon/fenzhang.png" mode="aspectFit"></view>
					<view>分账配置</view>
				</view> -->
				<view class="icon" @click="navTo('/user/set')">
					<view>
						<image src="/static/icon/set.png" mode="aspectFit">
					</view>
					<view>用户设置</view>
				</view>
				<view class="icon" @click="navTo('/vip/member')">
					<view>
						<image src="/static/icon/header.png" mode="aspectFit">
					</view>
					<view>会员升级</view>
				</view>
				<view class="icon" @click="$refs.centerPopup.show()">
					<view>
						<image src="/static/icon/clear.png" mode="aspectFit">
					</view>
					<view>清除缓存</view>
				</view>
			</view>
		</view>

		<!-- #ifndef MP-WEIXIN -->
		<view class="applyBox" v-if="applyShow">
			<image :src="bgImg" @click="navTo('/store/apply')" />
		</view>
		<!-- #endif -->
		<view class="companyBox" v-if="company!==''">
			<view>{{company.copyright}}</view>
			<view>{{company.icp_number}}</view>
		</view>
		<uni-popup type="center" ref="shopPop">
			<view class="shopPopBox">
				<image src="/static/shop/store.png" />
				<view class="title">我要开店</view>
				<view class="buttonLine">
					<view class="xzwBtn_light" @click="$refs.shopPop.close()">取消</view>
					<view class="xzwBtn_dark" @click="openShop()">确定</view>
				</view>
			</view>
		</uni-popup>
		<xzw-centerPopup ref="centerPopup" title="确定要清除缓存？" @confirmClick="confirmClick" />
	</view>
</template>
<script>
	export default {
		data() {
			return {
				favorites_goods: 0,
				favorites_store: 0,
				records: 0,
				member_info: {},
				waitPay: '', //待付款
				waitSend: '', //待发货
				waitReceipt: '', //待收货
				waitEvaluate: '', //待评价
				reback: '', //退换售后
				virtul_order_return: '',
				virtul_wait_emmal: '',
				virtul_wait_pay: '',
				virtul_wait_shippind: '',
				userInfo: '',
				bgImg: '',
				bgImg2: '',
				number: 0, //消息数量
				result: false, //是否可以切换卖家
				applyShow: false, //是否显示商家入驻
				loginStatus: 0, //1未登录2已登录
				isTechnician: false,
				isVillageAdmin: false,
				distributionShow: '',
				company: '',
				plusTime: '',
				showPage: false,
				vip_my_bg: '',
				is_micro: 0,
				isShows: ''
			}
		},
		methods: {
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/index?invite=' + this.$state.userInfo.user_id
				} else {
					var path = '/pages/index/index'
				}
				return {
					title: this.baseName,
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			onShareTimeline(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/index?invite=' + this.$state.userInfo.user_id
				} else {
					var path = '/pages/index/index'
				}
				return {
					title: this.baseName,
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			// #endif
			goShop() {
				if (this.loginStatus == 1) {
					this.jump('/index/login')
				} else {
					if (this.is_micro == 0) {
						this.$refs.shopPop.open()
					} else {
						this.navTo('/shop/index')
					}
				}
			},
			openShop() {
				this.$post('index.php?ctl=Micro_Store&met=addMicro&typ=json')
					.then(res => {
						this.toast(res.msg)
						if (res.status == 200) {
							this.$refs.shopPop.close()
							this.jump('/shop/index')
						}
					})
			},
			getSurvey() {
				this.$get('index.php?ctl=Exam_Base&met=rule&typ=json')
					.then(res => {
						if (res.status == 200) {
							this.isShows = res.data.config.exam_status
						}
					})
			},
			goRider() {
				// #ifdef APP-PLUS
				var url = this.baseUrl + "/rider"
				this.jump('/index/url?name=骑手&url=' + url)
				// #endif
				// #ifdef H5
				this.href(this.baseUrl + '/rider')
				// #endif
				// #ifdef MP-WEIXIN
				uni.navigateToMiniProgram({
					appId: this.otherAppid,
					path: 'pages/index/index'
				})
				// #endif
			},
			goUrl() {
				if (this.$state.hasLogin) {
					this.navTo('/user/userInfo')
				} else {
					this.jump('/index/login')
				}
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if (this.$state.hasLogin) {
					uni.clearStorage()
					this.toast('清除缓存成功')
					this.$login(this.userInfo)
				} else {
					var that = this
					uni.getStorage({
						key: 'invite',
						success: function(res) {
							var invite = res.data
							uni.clearStorage()
							that.toast('清除缓存成功')
							uni.setStorage({
								key: "invite",
								data: invite
							})
						},
						fail: function(fail) {
							uni.clearStorage()
							that.toast('清除缓存成功')
						}
					})
				}
			},
			getUserInfo() {
				this.$get('index.php?ctl=User_Account&met=overview&typ=json')
					.then(res => {
						if (res.status == 200) {
							this.member_info = res.data.member_info
							this.member_info.user_avatar = this.toImgSize(this.member_info.user_avatar, 200)
							this.is_micro = res.data.is_micro
							this.waitPay = res.data.wait_pay > 99 ? '99' : res.data.wait_pay
							this.waitSend = res.data.wait_shippind > 99 ? '99' : res.data.wait_shippind
							this.waitReceipt = res.data.shipped > 99 ? '99' : res.data.shipped
							this.waitEvaluate = res.data.finish > 99 ? '99' : res.data.finish
							this.reback = res.data.order_return > 99 ? '99' : res.data.order_return
							this.virtul_order_return = res.data.virtul_order_return > 99 ? '99' : res.data
								.virtul_order_return
							this.virtul_wait_emmal = res.data.virtul_wait_emmal > 99 ? '99' : res.data
								.virtul_wait_emmal
							this.virtul_wait_pay = res.data.virtul_wait_pay > 99 ? '99' : res.data.virtul_wait_pay
							this.virtul_wait_shippind = res.data.virtul_wait_shippind > 99 ? '99' : res.data
								.virtul_wait_shippind
							if (res.data.plus) {
								this.plusTime = res.data.plus.end_time.slice(0, 10)
							}
							this.showPage = true
							//更新缓存
							this.userInfo.user_nickname = this.member_info.user_nickname
							this.userInfo.user_avator = this.member_info.user_avatar
							this.userInfo.user_birthday = this.member_info.user_birthday
							this.userInfo.user_sign = this.member_info.user_sign
							uni.setStorageSync('userInfo', this.userInfo);
						} else {
							this.toast('登录失效,请重新登录!')
							this.userInfo = ''
							this.$logout()
						}
					})
			},
			getResult() {
				this.$get('index.php?ctl=Index&met=store_info&typ=json')
					.then(res => {
						if (res.data.store_is_open == 1 & res.data.store_state_id == 3240) {
							this.result = true
						}
						if (res.data.store_state_id !== 3240) {
							this.applyShow = true
						}
						if (res.data.key) {
							var userInfo = uni.getStorageSync('userInfo');
							userInfo.key = res.data.key
							userInfo.k = res.data.key
							uni.setStorageSync('userInfo', userInfo);
						}
					})
			},
			getMessage() {
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
					.then(res => {
						this.number = res.data.num > 99 ? 99 : res.data.num
					})
			},
			// #ifdef H5
			otherLogin(token) {
				this.$post('account.php?ctl=Login&met=tokenLogin&typ=json', {
					user_token: token
				}).then(res => {
					if (res.status == 200) {
						this.$login(res.data)
						this.reLaunch('/user/user')
					} else {
						this.toast(res.msg)
					}
				})
			},
			// #endif
			getCar() {
				var index = this.carIndex
				if (this.$state.hasLogin) {
					this.$get('index.php?ctl=User_Account&met=getCartNum&typ=json')
						.then(res => {
							if (res.data.cart_count > 0) {
								var text = res.data.cart_count + ''
								uni.setTabBarBadge({
									index: index,
									text: text
								})
							} else {
								uni.removeTabBarBadge({
									index: index
								})
							}
						})
				} else {
					uni.removeTabBarBadge({
						index: index
					})
				}
			},
			/** 家乡：绑定了镇/村管理员的会员显示「村务管理」 */
			checkVillageAdmin() {
				this.$get('index.php?ctl=Hometown_Mgr&met=entry&typ=json', {})
					.then((res) => {
						this.isVillageAdmin = !!(res && Number(res.status) === 200 && res.data && res.data.enabled)
					})
					.catch(() => {
						this.isVillageAdmin = false
					})
			},
			checkTechnician() {
				if (!this.$state || !this.$state.hasLogin) {
					this.isTechnician = false
					return
				}
				this.$get('index.php?ctl=Service_Tech&met=profile&typ=json', {})
					.then((res) => {
						// http 层不按业务 status 分流；非技师接口会返回 status=250
						const ok = res && Number(res.status) === 200
						const tech = ok && res.data && res.data.technician
						this.isTechnician = !!(tech && tech.id && tech.audit_status === 'APPROVED')
					})
					.catch(() => {
						this.isTechnician = false
					})
			}
		},
		onShow() {
			this.distributionShow = this.appShow
			uni.showTabBar()
			if (this.$state.hasLogin) {
				this.userInfo = uni.getStorageSync('userInfo')
				this.loginStatus = 2
				// #ifndef H5
				setTimeout(() => {
					this.getUserInfo()
				}, 200)
				// #endif
				// #ifdef H5
				this.getUserInfo()
				// #endif
				this.getResult()
				this.getMessage()
				this.checkTechnician()
				this.checkVillageAdmin()
			} else {
				this.isTechnician = false
				this.isVillageAdmin = false
				this.waitPay = 0
				this.waitSend = 0
				this.waitReceipt = 0
				this.waitEvaluate = 0
				this.reback = 0
				this.virtul_order_return = 0
				this.virtul_wait_emmal = 0
				this.virtul_wait_pay = 0
				this.virtul_wait_shippind = 0
				this.loginStatus = 1
				this.member_info = {}
			}
			this.getCar()
		},
		onLoad(e) {
			// #ifdef H5
			if (e.token) {
				this.otherLogin(e.token)
			}
			this.wechatShare()
			if (this.systemInfo) {
				this.company = this.systemInfo
			} else {
				setTimeout(() => {
					this.company = this.systemInfo
				}, 500)
			}
			// #endif
			this.getSurvey()
			this.vip_my_bg = this.staticPath + '/static/vip/vip_my_bg.png'
			this.bgImg = this.staticPath + '/static/icon/apply_store.png'
			this.bgImg2 = this.staticPath + '/static/icon/apply_rider.png'
		}
	}
</script>
<style lang="scss">
	.container {
		.headerBox {
			position: fixed;
			top: 0;
			width: 750upx;
			background-color: $mainColor;
			height: var(--status-bar-height);
		}

		.topBox {
			height: 320upx;
			background-color: $mainColor;
			border-radius: 0 0 76upx 76upx;
			/* #ifdef APP-PLUS */
			padding: calc(var(--status-bar-height) + 20upx) 20upx 0 20upx;
			/* #endif */
			/* #ifndef APP-PLUS */
			padding: 20upx 30upx 0 20upx;

			/* #endif */
			.header {
				color: #fff;
				font-size: 40upx;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.right {
					position: relative;

					image {
						vertical-align: -8upx;
						height: 40upx;
						width: 40upx;
						margin: 0 0 0 30upx;
					}

					image:first-child {
						width: 44upx;
					}

					text {
						position: absolute;
						font-size: 16upx;
						text-align: center;
						height: 30upx;
						line-height: 30upx;
						padding: 0 4upx;
						right: -18upx;
						top: -6upx;
						background-color: #fff;
						color: $mainColor;
						border-radius: 50%;
					}

					.num {
						padding: 0;
						width: 30upx;
					}
				}
			}
		}

		.centerBox {
			height: 348upx;
			border-radius: 16upx;
			background-color: #fff;
			margin: -230upx 20upx 0;

			.user {
				height: 200upx;
				display: flex;
				position: relative;

				.left {
					margin: auto 26upx auto 28upx;
					margin: auto 26upx auto 28upx;

					.img-cache {
						width: 124upx;
						height: 124upx;
						border-radius: 50%;
					}
				}

				.center {
					font-size: 32upx;
					font-weight: bold;
					margin: auto 0;

					.grade {
						color: #999999;
						font-size: 24upx;
						margin: 10upx 0 0 0;
					}
				}

				.change {
					position: absolute;
					right: 0upx;
					top: 74upx;
					margin: auto 0;
					width: 124upx;
					height: 54upx;
					background-color: $mainColor;
					color: #fff;
					font-size: 24upx;
					text-align: center;
					line-height: 54upx;
					border-radius: 200upx 0px 0 200upx;
				}
			}

			.number {
				display: flex;
				justify-content: space-around;
				font-size: 24upx;
				color: #999;
				text-align: center;

				.box view:first-child {
					color: #333333;
					font-size: 40upx;
					font-weight: bold;
					margin: 0 0 8upx;
				}
			}
		}

		.vipBox {
			margin: 20upx 20upx 0;
			height: 122upx;
			background-color: #E6D0A3;
			background-repeat: no-repeat;
			background-size: 100% 100%;
			border-radius: 16upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 0 30upx 0 44upx;
			box-sizing: border-box;

			.vip_left {
				display: flex;
				align-items: center;

				.img {
					width: 72upx;
					height: 72upx;
					background: #8F7747;
					margin: 0 28upx 0 0;
					border-radius: 50%;

					image {
						width: 41upx;
						height: 34upx;
					}
				}

				.text {
					height: 62upx;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					font-size: 26upx;

					view:last-child {
						color: #937E52;
						font-size: 24upx;
					}
				}
			}

			.vip_right {
				width: 140upx;
				height: 52upx;
				background: #FFFFFF;
				border-radius: 27upx;
				color: #AF9565;
				font-size: 24upx;
			}
		}

		.content {
			margin: 20upx 20upx 0;
			background-color: #fff;
			border-radius: 16upx;
			padding: 0 0 32upx 0;
			box-sizing: border-box;

			.title {
				border-bottom: 1upx solid #F8F8F8;
				height: 90upx;
				padding: 0 30upx;
				font-size: 30upx;
				font-weight: bold;
				display: flex;
				align-items: center;
				justify-content: space-between;

				text:last-child {
					color: #999999;
					font-weight: normal;
					font-size: 24upx;
				}
			}

			.iconBox {
				display: flex;
				justify-content: space-around;
				width: 100%;
				margin: 50upx 0 0 0;

				.icon {
					width: 100%;
					position: relative;

					image {
						height: 40upx;
						width: 100%;
						margin: 0 auto;
					}

					view {
						font-size: 22upx;
						color: #333;
						text-align: center;
					}

					text {
						position: absolute;
						top: -20upx;
						right: 20upx;
						text-align: center;
						line-height: 36upx;
						display: block;
						width: 36upx;
						height: 36upx;
						background: #FFFFFF;
						border-radius: 50%;
						border: 1px solid $mainColor;
						font-size: 20upx;
						color: $mainColor;
						transform: scale(0.8);
					}

					.number {
						right: 28upx;
					}

					.number2 {
						right: 44upx;
					}
				}
			}
		}

		.survey {
			width: 710upx;
			height: 228upx;
			margin: 20upx;

			image {
				width: 100%;
				height: 100%;
			}
		}

		.last {
			margin: 20upx;
			padding: 0 0 10upx 0;

			.iconBox {
				flex-wrap: wrap;
				justify-content: initial;

				.icon {
					width: 25%;
					margin: 0 0 30upx 0;
				}
			}
		}

		.applyBox {
			margin: 0upx 20upx 20upx;

			image {
				width: 100%;
				height: 172upx;
				border-radius: 20upx;
			}
		}

		.companyBox {
			text-align: center;
			font-size: 24upx;
			margin: 10upx 30upx 0;

			view:nth-child(2) {
				font-size: 20upx;
				color: #999;
				padding: 10upx 0 30upx;
			}
		}

		.shopPopBox {
			background: #fff;
			width: 586upx;
			padding: 68upx 54upx 50upx;
			box-sizing: border-box;
			text-align: center;
			border-radius: 20upx;

			image {
				height: 128upx;
				width: 128upx;
			}

			.title {
				font-size: 32upx;
				font-weight: bold;
				margin: 30upx 0 76upx;
			}

			.buttonLine {
				display: flex;
				justify-content: space-between;

				view {
					width: 216upx;
					height: 60upx;
					border-radius: 44upx;
				}
			}
		}
	}
</style>
