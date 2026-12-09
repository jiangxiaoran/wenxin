<template>
	<view class="pay_container">
		<uni-popup type="bottom" ref="xzwPay" :mask-click="failJump?false:true">
			<view class="xzw_payPopup">
				<view class="title">支付订单
					<uni-icons type="closeempty" size="24" @click="close()"/>
				</view>
				<view class="top">
					<view class="price">¥<text>{{payMoney}}</text></view>
					<text class="time" v-if="restShow">支付剩余时间:{{rest}}</text>
				</view>
				<scroll-view scroll-y="true" class="chooseBox">
					<view class="content" @click="payType = 1">
						<image src="/static/icon/yue.png" v-if="payType==1"/>
						<image src="/static/icon/yue2.png" v-if="payType!=1"/>
						余额<text>(剩余¥{{userMoney}})</text>
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==1" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==1" class="right"/>
					</view>
					<view class="content" @click="payType = 4">
						<image src="/static/icon/card.png" v-if="payType==4" mode="widthFix"/>
						<image src="/static/icon/card2.png" v-if="payType!=4" mode="widthFix"/>
						充值卡<text>(剩余¥{{user_recharge_card}})</text>
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==4" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==4" class="right"/>
					</view>
					<view class="content" @click="payType = 6" v-if="noteShow">
						<image src="/static/icon/note2.png" v-if="payType==6" mode="widthFix"/>
						<image src="/static/icon/note3.png" v-if="payType!=6" mode="widthFix"/>
						白条<text>(剩余¥{{noteMoney}})</text>
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==6" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==6" class="right"/>
					</view>
					<scroll-view scroll-x="true" v-if="payType==6">
						<view class="noteDay">
							<view class="cont" v-for="(item,index) in cyclelist" :key="index" :class="{active:current==index,disable:item.can==0}" @click="chooseItem(item,index)">
								<view>{{item.title}}</view>
								<view>{{item.subtitle}}</view>
							</view>
						</view>
					</scroll-view>
					<!-- #ifndef MP-WEIXIN -->
					<view class="content" @click="payType = 2" v-if="weixinShow">
						<image src="/static/icon/alipay.png" v-if="payType==2"/>
						<image src="/static/icon/alipay2.png" v-if="payType!=2"/>
						支付宝
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==2" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==2" class="right"/>
					</view>
					<!-- #endif -->
					<view class="content" @click="payType = 3">
						<image src="/static/icon/wxpay.png" v-if="payType==3"/>
						<image src="/static/icon/wxpay2.png" v-if="payType!=3"/>
						微信
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==3" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==3" class="right"/>
					</view>
					<view class="content" @click="payType = 5" v-if="1>2">
						<image src="/static/icon/bankpay.png" v-if="payType==5"/>
						<image src="/static/icon/bankpay2.png" v-if="payType!=5"/>
						银联
						<uni-icons type="checkbox-filled" size="22" :color="mainColor" v-if="payType==5" class="right"/>
						<uni-icons type="circle" size="22" color="#ccc" v-if="payType!==5" class="right"/>
					</view>
				</scroll-view>
				<view class="confirmButton" @click="confirmPay" :style="{background:mainColor}"><text>确认付款</text>¥{{payMoney}}</view>
			</view>
		</uni-popup>
		<view class="pwdBox" v-if="pwdBoxShow">
			<view class="top">
				<input type="text" placeholder="请输入支付密码" maxlength="20" v-model="password" password @confirm="userPay()" focus="true">
			</view>
			<view class="button" @click="userPay()">确定</view>
		</view>
		<view class="mask" @touchmove.prevent v-if="pwdBoxShow" @click="pwdBoxShow=false"></view>
	</view>
</template>

<script>
	export default {
		props: {
			payMoney: '',
			order_id: '',
			rest: '',
			restShow: false,
			color:'',
			bag:'',
			order_type: {
				type: [Number,String],
				default: 1,//1普通2积分3plus4小店
			},
			failJump: {
				type: [Boolean],
				default: false
			}
		},
		data() {
			return {
				payType: 1,//1余额2支付宝3微信4充值卡5银联6白条
				userMoney: '',
				user_recharge_card:'',
				noteMoney:0,
				password: '',
				weixinShow:true,
				mainColor:'',
				pwdBoxShow:false,
				already:false,
				noteShow:false,
				cyclelist:[],
				current:-1,
				noteCan:true
			}
		},
		methods: {
			chooseItem(item,index){
				if(item.can==1){
					this.current=index
				}else{
					this.toast('不可选择')
				}
			},
			/** 支付前确保有 openId（兼容 undefined / 空串） */
			ensureOpenIdThen(cb) {
				var that = this
				var u = (this.$state && this.$state.userInfo) || {}
				var oid = u.openId || u.openid || ''
				if (oid) {
					cb && cb(oid)
					return
				}
				// #ifdef MP-WEIXIN
				uni.login({
					provider: 'weixin',
					success: function(loginRes) {
						if (!loginRes || !loginRes.code) {
							cb && cb('')
							return
						}
						that.$post('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app', {
							code: loginRes.code
						}).then(function(success) {
							var id = success && success.data && (success.data.openid || success.data.openId)
							if (id) {
								that.$state.userInfo.openId = id
								that.$login(that.$state.userInfo)
							}
							cb && cb(id || '')
						}).catch(function() {
							cb && cb('')
						})
					},
					fail: function() {
						cb && cb('')
					}
				})
				// #endif
				// #ifndef MP-WEIXIN
				cb && cb(oid || '')
				// #endif
			},
			confirmPay() {
				var that=this
				if(typeof(this.order_id)=='string'){
					var order_id=this.order_id
				}else{
					var order_id=this.order_id[0]
				}
				if (this.payType == 1) {
					if (Number(this.userMoney) < Number(this.payMoney)) {
						this.toast('余额不足')
					} else{
						this.pwdBoxShow=true
					}
				} else if (this.payType == 2) {
					// #ifdef H5
					this.href(this.baseUrl+'/account.php?mdu=pay&ctl=Index&met=pay&typ=e&payment_channel_code=alipay&pay_sn='+this.order_id+'&bag='+this.bag+'&key='+this.$state.userInfo.key)
					// #endif
					// #ifdef APP-PLUS
					uni.showLoading({
						mask:true
					})
					this.$post('account.php?mdu=pay&ctl=Index&met=alipay&typ=json', {
						order_id:this.order_id,
						trade_type:'app',
						bag:this.bag
					}).then(payRes => {
						if(payRes.status==200){
							console.log(payRes)
							uni.requestPayment({
							    provider: 'alipay',
							    orderInfo: payRes.data.orderString, 
							    success: function (res) {
									uni.hideLoading()
									if(that.order_type==1){
										that.jump('/order/orderFinish?type=order&order_id=' + order_id)
									}else if(that.order_type==2){
										that.jump('/point/finish?order_id='+order_id)
									}else if(that.order_type==3){
										that.jump('/vip/vip?back=1')
									}else if(that.order_type==5){
										that.jump('/vip/member')
									}else{
										that.jump('/order/orderFinish?is_mp=1&type=order&order_id=' + order_id)
									}
							    },
							    fail: function (err) {
									uni.hideLoading()
									if(that.order_type==1){
										that.jump('/order/orderDetail?order_id=' + order_id)
									}else if(that.order_type==2){
										that.jump('/point/orderDetail?order_id='+order_id)
									}else if(that.order_type==3){
										that.jump('/vip/vip?back=1')
									}else if(that.order_type==5){
										that.jump('/vip/member')
									}else{
										that.jump('/order/orderDetail?is_mp=1&order_id=' + order_id)
									}
							    }
							});
						}else{
							uni.hideLoading()
							this.toast(payRes.msg)
						}
					})
					// #endif
				} else if (this.payType == 3) {
					// #ifdef H5
					this.href(this.baseUrl+'/account.php?mdu=pay&ctl=Index&met=pay&typ=e&payment_channel_code=wx_native&pay_sn='+this.order_id+'&bag='+this.bag+'&key='+this.$state.userInfo.key)
					// #endif
					// #ifdef MP-WEIXIN
					if(typeof(this.order_id)=='string'){
						var order=this.order_id
					}else{
						var order=this.order_id.toString()
					}
					this.ensureOpenIdThen(function(openid) {
					if (!openid) {
						that.toast('微信身份缺失，请重新进入小程序后再支付')
						return
					}
					that.$get('account.php?mdu=pay&ctl=Index&met=pay&typ=json', {
						order_id:order,
						openid:openid,
						payment_channel_code:'wx_native',
						prepay_flag:1,
						bag:that.bag
					}).then(res => {
						console.log(res)
						if(res.status==200){
							uni.requestPayment({
								provider: 'wxpay',
								nonceStr:res.data.nonceStr,
								package: res.data.package,
								signType:res.data.signType,
								timeStamp:res.data.timeStamp,
								paySign:res.data.paySign,
								success(suc) {
									if(that.order_type==1){
										that.jump('/order/orderFinish?type=order&order_id=' + order_id)
									}else if(that.order_type==2){
										that.jump('/point/finish?order_id='+order_id)
									}else if(that.order_type==3){
										that.jump('/vip/vip?back=1')
									}else if(that.order_type==5){
										that.jump('/vip/member')
									}else{
										that.jump('/order/orderFinish?is_mp=1&type=order&order_id=' + order_id)
									}
								},
								fail(err) {	
									if(that.order_type==1){
										that.jump('/order/orderDetail?order_id=' +order_id)
									}else if(that.order_type==2){
										that.jump('/point/orderDetail?order_id='+order_id)
									}else if(that.order_type==3){
										that.jump('/vip/vip?back=1')
									}else if(that.order_type==5){
										that.jump('/vip/member')
									}else{
										that.jump('/order/orderDetail?is_mp=1&order_id=' + order_id)
									}
								}
							});
						}else{
							that.toast(res.msg)
						}
					})
					})
					// #endif
					// #ifdef APP-PLUS
					this.$post('account.php?mdu=pay&ctl=Index&met=wxpay&typ=json', {
						order_id:this.order_id,
						trade_type:'app',
						bag:this.bag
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
									if(that.order_type==1){
										that.reLaunch('/order/orderFinish?type=order&order_id=' + order_id)
									}else if(that.order_type==2){
										that.jump('/point/finish?order_id='+order_id)
									}else if(that.order_type==3){
										that.jump('/vip/vip?back=1')
									}else if(that.order_type==5){
										that.jump('/vip/member')
									}else{
										that.reLaunch('/order/orderFinish?is_mp=1&type=order&order_id=' + order_id)
									}
								},
								fail(err) {
									console.log(err)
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
				} else if(this.payType == 4) {
					if (Number(this.user_recharge_card) < Number(this.payMoney)) {
						this.toast('充值卡余额不足！')
					} else{
						this.pwdBoxShow=true
					}
				}else if(this.payType == 5){
					that.toast('银联支付暂未开放')
				}else{
					if(!this.noteCan){
						this.toast('白条支付不可用!')
					}else if(this.current<0){
						this.toast('请选择白条利息')
					}else{
						if (Number(this.noteMoney) < Number(this.payMoney)) {
							this.toast('白条余额不足！')
						} else{
							this.pwdBoxShow=true
						}
					}
				}
			},
			userPay(){
				if(typeof(this.order_id)=='string'){
					var order_id=this.order_id
				}else{
					var order_id=this.order_id[0]
				}
				if(this.password==''){
					this.toast('请输入支付密码!')
				}else if (this.password.length < 6) {
					this.toast('支付密码错误!')
				} else {
					this.$post('account.php?mdu=pay&ctl=Index&met=checkPayPasswd&typ=json', {
						password: this.password
					}).then(res => {
						if (res.status == 200) {
							uni.showLoading({
								mask:true,
								title:'支付中...'
							})
							if(this.payType == 1){
								var data={
									password: this.password,
									pay_sn: this.order_id,
									pm_money: this.payMoney,
									payment_channel_code: "money",
									bag:this.bag
								}
							}else if(this.payType==4){
								var data={
									password: this.password,
									pay_sn: this.order_id,
									pm_recharge_card:this.payMoney,
									payment_channel_code: "recharge_card",
									bag:this.bag
								}
							}else{
								var data={
									password: this.password,
									order_id: this.order_id,
									bag:this.bag,
									periods: this.cyclelist[this.current].time
								}
							}
							this.$post(this.payType == 6?'account.php?mdu=pay&ctl=Index&met=baitiaoPay&typ=json':'account.php?mdu=pay&ctl=Index&met=pay&typ=json', data)
							.then(res => {
								uni.hideLoading()
								this.pwdBoxShow=false
								if(res.status==200){
									if(this.order_type==1){
										this.reLaunch('/order/orderFinish?type=order&order_id=' + order_id)
									}else if(this.order_type==2){
										this.jump('/point/finish?order_id='+order_id)
									}else if(this.order_type==3){
										this.jump('/vip/vip?back=1')
									}else if(this.order_type==5){
										this.jump('/vip/member')
									}else{
										this.reLaunch('/order/orderFinish?is_mp=1&type=order&order_id=' + order_id)
									}
								}else{
									this.toast(res.msg)
								}
							})
						} else {
							this.password=''
							this.toast(res.msg)
							if(res.cmd_id==-1){
								setTimeout(()=>{
									this.jump('/user/changePassword?type=2&status=2&buy=1')
								},600)
							}
						}
					})
				}
			},
			open(){
				if(this.color!==''&this.color!==undefined&this.color!==null){
					this.mainColor=this.color
				}
				if(this.userMoney==''){
					this.$post('account.php?mdu=pay&ctl=Index&met=payLists&typ=json', {
						clientsource: 'app'
					}).then(res => {
						this.userMoney = res.data.pay_info.user_money.toFixed(2)
						this.user_recharge_card=res.data.pay_info.user_recharge_card==0?0:res.data.pay_info.user_recharge_card.toFixed(2)
						if(res.data.pay_info.baitiao==1){
							this.noteShow=true
							this.noteMoney=res.data.pay_info.btinfo.avaiablelimit
							this.cyclelist=res.data.pay_info.btinfo.cyclelist
							var num=0
							for(var i in this.cyclelist){
								if(this.cyclelist[i].can==1){
									num++
								}
							}
							if(num==0){
								this.noteCan=false
							}
						}
						this.$refs.xzwPay.open()
					})
				}else{
					this.$refs.xzwPay.open()
				}
			},
			close(){
				this.$refs.xzwPay.close()
				if(this.failJump){
					if(typeof(this.order_id)=='string'){
						var order_id=this.order_id
					}else{
						var order_id=this.order_id[0]
					}
					setTimeout(()=>{
						if(this.order_type==1){
							this.jump('/order/orderDetail?order_id=' +order_id)
						}else if(this.order_type==2){
							this.jump('/point/orderDetail?order_id='+order_id)
						}else if(this.order_type==3){
							this.jump('/vip/vip?back=1')
						}else if(this.order_type==5){
							this.jump('/vip/member')
						}else{
							this.jump('/order/orderDetail?is_mp=1&order_id=' +order_id)
						}
					},200)
				}
			}
		},
		created() {
			this.mainColor=this.$mainColor
			// #ifdef H5
			if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
				this.weixinShow=false
			}
			// #endif
			
			// #ifdef MP-WEIXIN
			this.payType = 3
			// #endif
		}
	}
</script>
<style lang="scss">
	.pay_container {
		.xzw_payPopup {
			border-radius: 20upx 20upx 0 0;
			background-color: #fff;
			height: 922upx;
			text-align: center;
			width: 750upx;
			margin: 0 auto;
			.title {
				position: relative;
				font-size: 30upx;
				padding: 42upx 0;
				font-weight: bold;
				.uni-icons {
					font-weight: normal;
					top: 30upx;
					right: 30upx;
					position: absolute;
				}
			}
			.top{
				height: 120upx;
				.price {
					margin: 0 0 14upx 0;
					font-size: 24upx;
					font-weight: bold;
					text {
						font-size: 36upx;
					}
				}
				.time {
					font-size: 20upx;
					color: #999999;
					background-color: #F8F8F8;
					padding: 5upx 15upx;
					border-radius: 8upx;
				}
			}
			.chooseBox {
				position: relative;
				height: 540upx;
				padding: 0 40upx;
				box-sizing: border-box;
				.noteDay{
					white-space: nowrap;
					.cont{
						border-radius: 8upx;
						border: 2upx solid #ccc;
						font-size: 24upx;
						display: inline-block;
						flex-direction: column;
						justify-content: center;
						margin: 0 30upx 0 0;
						padding: 20upx 20upx;
						&.active{
							border: 2upx solid #fa0;
							color: #fa0;
						}
						&:last-child{
							margin: 0;
						}
						&.disable{
							color: #999;
							border: 2upx solid #eee;
						}
					}
				}
				.content {
					display: flex;
					align-items: center;
					height: 122upx;
					font-size: 32upx;
					position: relative;
					image {
						width: 56upx;
						height: 56upx;
						margin: 0 48upx 0 0;
					}
					.right {
						position: absolute;
						right: 0;
					}
				}
			}

			.confirmButton {
				position: absolute;
				left: 50%;
				transform: translateX(-50%);
				bottom: 30upx;
				width: 680upx;
				height: 80upx;
				border-radius: 40upx;
				background-color: $mainColor;
				font-size: 32upx;
				text-align: center;
				line-height: 80upx;
				color: #fff;

				text {
					margin: 0 10upx 0 0;
				}
			}
		}

		.pwdBox {
			height: 300upx;
			width: 600upx;
			background-color: #fff;
			border-radius: 20upx;
			position: fixed;
			z-index: 400;
			top:50%;
			left: 50%;
			transform: translate(-50%,-50%);
			animation: in 0.2s ease-in;
			.top {
				height: 200upx;
				padding: 50upx 30upx;
				box-sizing: border-box;
				input {
					padding: 0 20upx;
					border-radius: 10upx;
					height: 100upx;
					background-color: #f1f1f1;
					text-align: center;
				}
			}
		
			.button {
				border-top: 1upx solid #d8d8d8;
				text-align: center;
				font-size: 30upx;
				line-height: 100upx;
				color: #FFA200;
			}
		}
		@keyframes in {
				0% {
					opacity: 0;
				}
				100% {
					opacity: 1;
				}
			}
		.mask {
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			z-index: 330;
			background: rgba(0,0,0,0.4);
		}
	}
</style>
