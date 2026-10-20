<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="充值"  backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<view class="topBox">
			<view class="title">充值金额</view>
			<view class="item">
				<view @click="clickMoney(1,5)" :class="clickItme==1?'check':''">5元</view>
				<view @click="clickMoney(2,10)" :class="clickItme==2?'check':''">10元</view>
				<view @click="clickMoney(3,30)" :class="clickItme==3?'check':''">30元</view>
				<view @click="clickMoney(4,50)" :class="clickItme==4?'check':''">50元</view>
			</view>
			<view class="title">其他充值金额</view>
			<view class="bottom"><input type="number" maxlength="5" @input="input()" v-model="inputMoney"><text>元</text></view>
		</view>
		<view class="centerBox">
			<view class="title">支付方式</view>
			<view @click="payType=1" :class="payType==1?'check payItem':'payItem'">
				<image src="/static/icon/wxpay3.png" v-if="payType==1" />
				<image src="/static/icon/wxpay4.png" v-if="payType==2" />
				<text>微信支付</text>
				<image src="/static/icon/select_before2.png" v-if="payType==2" />
				<image src="/static/icon/select_after2.png" v-if="payType==1" />
			</view>
			<!-- #ifndef MP-WEIXIN -->
			<view @click="payType=2" :class="payType==2?'check payItem':'payItem'" v-if="weixinShow">
				<image src="/static/icon/alipay3.png" v-if="payType==2" />
				<image src="/static/icon/alipay4.png" v-if="payType==1" />
				<text>支付宝支付</text>
				<image src="/static/icon/select_before2.png" v-if="payType==1" />
				<image src="/static/icon/select_after2.png" v-if="payType==2" />
			</view>
			<!-- #endif -->
		</view>
		<view class="bottomBox" v-show="money>0" @click="submit">确认付款<text>¥</text>{{money.toFixed(2)}}</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				clickItme: 0,
				payType: 1,
				money: 0,
				lastMoney:0,
				inputMoney: '',
				weixinShow:true,
				pay_sn:''
			}
		},
		methods: {
			submit() {
				if(this.money>0){
					if(this.pay_sn==''){
						this.createOrder()
					}else{
						//如果切换金额重新生成订单
						if(this.lastMoney!==this.money){
							this.createOrder()
						}else{
							this.pay()
						}
					}
					this.lastMoney=this.money
				}
			},
			createOrder(){
				uni.showLoading({
				   mask:true,
				   title:'订单生成中'
				});
				this.$post('account.php?mdu=pay&ctl=Index&met=recharge&typ=json',{
					pdr_amount: this.money,
					client: "wap"
				}).then(res => {
					uni.hideLoading()
					if(res.status=200){
						this.pay_sn=res.data.pay_sn
						this.pay()
					}else{
						this.toast(res.msg)
					}
				})
			},
			pay(){
				var that=this
				if(this.payType==1){
					// #ifdef H5
					this.href(this.baseUrl+'/account.php?mdu=pay&ctl=Index&met=pay&typ=e&payment_channel_code=wx_native&pay_sn='+this.pay_sn+'&key='+this.$state.userInfo.key)
					// #endif
					// #ifdef APP-PLUS
					this.$post('account.php?mdu=pay&ctl=Index&met=wxpay&typ=json', {
						order_id:this.pay_sn,
						trade_type:'app',
					}).then(payRes => {
						if(payRes.status==200){
							var orderInfo={
								"appid": payRes.data.orderString.appid,
								"noncestr": payRes.data.orderString.nonce_str,
								"package": "Sign=WXPay",
								"partnerid": payRes.data.orderString.mch_id.toString(),
								"prepayid": payRes.data.orderString.prepay_id,
								"timestamp": payRes.data.orderString.timeStamp.toString(),
								"sign": payRes.data.orderString.sign
							}
							uni.requestPayment({
								provider: 'wxpay',
								orderInfo:orderInfo,
								success(suc) {
									that.jump('/property/property')	
								},
								fail(err) {
									if(err.errMsg.indexOf('cancel')>-1){
										that.toast('取消支付')
									}else{
										if(uni.getSystemInfoSync().platform !== 'ios'){
											that.toast(err.errMsg)
										}
									}
								}
							})
						}else{
							that.toast(payRes.msg)
						}
					})
					// #endif
					// #ifdef MP-WEIXIN
					this.$get('account.php?mdu=pay&ctl=Index&met=pay&typ=json', {
						order_id:this.pay_sn,
						openid:this.$state.userInfo.openId,
						payment_channel_code:'wx_native',
						prepay_flag:1
					}).then(res => {
						if(res.status==200){
							uni.requestPayment({
								provider: 'wxpay',
								nonceStr:res.data.nonceStr,
								package: res.data.package,
								signType:res.data.signType,
								timeStamp:res.data.timeStamp,
								paySign:res.data.paySign,
								success(suc) {
									that.jump('/property/property')	
								},
								fail(err) {	
									that.toast(err)
								}
							});
						}else{
							that.toast(res.msg)
						}
					})
					// #endif
				}else{
					// #ifdef H5
					this.href(this.baseUrl+'/account.php?mdu=pay&ctl=Index&met=pay&typ=e&payment_channel_code=alipay&pay_sn='+this.pay_sn+'&key='+this.$state.userInfo.key)
					// #endif
					// #ifdef APP-PLUS
					this.$post('account.php?mdu=pay&ctl=Index&met=alipay&typ=json', {
						order_id:this.pay_sn,
						trade_type:'app',
					}).then(payRes => {
						if(payRes.status==200){
							uni.requestPayment({
							    provider: 'alipay',
							    orderInfo: payRes.data.orderString, 
							    success: function (res) {
									that.jump('/property/property')						
							    },
								fail: function (err) {
									that.toast(err)						
								}
							});
						}else{
							that.toast(payRes.msg)
						}
					})
					// #endif
				}
			},
			clickMoney(clickItme, money) {
				this.inputMoney=''
				this.clickItme = clickItme
				this.money = money
			},
			input() {
				if (this.inputMoney != '') {
					this.clickItme = 0
					this.money = Number(this.inputMoney)
				}else{
					this.money=0
				}
			}
		},
		onLoad() {
			// #ifdef APP-PLUS
			this.payType=2
			// #endif
			if(this.$state.hasLogin){
				// #ifdef H5
				if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
					this.weixinShow=false
				}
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
		padding-top: 20upx;
		.topBox {
			margin: 0 20upx 0;
			border-radius: 10upx;
			height: 450upx;
			background-color: #fff;
			padding: 40upx 24upx 0 30upx;
			.title {
				font-size: 30upx;
			}
			.item {
				margin: 42upx 0 40upx 0;
				display: flex;

				view {
					margin: 0 26upx 0 0;
					width: 144upx;
					height: 60upx;
					border-radius: 4upx;
					background-color: #FFEECD;
					text-align: center;
					line-height: 60upx;
					font-size: 28upx;
				}

				.check {
					background-color: #FFAB00;
					color: #fff;
				}
			}

			.bottom {
				margin: 20upx 0 0 0;
				display: flex;
				align-items: center;

				input {
					font-size: 60upx;
					width: 240upx;
					border-bottom: 1upx solid #D8D8D8;
				}

				text {
					font-size: 28upx;
					margin: 0 0 0 22upx;
				}
			}
		}

		.centerBox {
			margin: 26upx 20upx 0;
			background-color: #fff;
			border-radius: 10upx;
			padding: 42upx 26upx 58upx;

			.title {
				font-size: 30upx;
				margin: 0 0 42upx 0;
			}

			.payItem {
				margin: 0 0 32upx 0;
				position: relative;
				display: flex;
				align-items: center;
				height: 84upx;
				border-radius: 54upx;
				border: 2upx solid #F0EEEE;
				box-sizing: border-box;
				font-size: 28upx;

				image:first-child {
					width: 44upx;
					height: 40upx;
					margin: 0 34upx 0 38upx;
				}

				image:last-child {
					width: 44upx;
					height: 44upx;
					right: 36upx;
					position: absolute;
				}
			}

			.check {
				border: 2upx solid #FFAA00;
				color: #FFAA00;
			}
		}

		.bottomBox {
			background-color: #FFAA00;
			color: #fff;
			font-size: 32upx;
			height: 76upx;
			line-height: 76upx;
			border-radius: 43upx;
			text-align: center;
			position: fixed;
			bottom: 30upx;
			left: 50%;
			transform: translateX(-50%);
			width: 678upx;
			text {
				margin: 0 0 0 10upx;
			}
		}
	}
</style>
