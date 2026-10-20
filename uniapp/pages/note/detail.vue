<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar :title="title" backgroundColor="#ffaa00" color="#fff" :default="false" @clickLeft="clickLeft"/>
		<!-- #endif -->
		<view class="block" v-if="type==1">
			<view class="main">
				<view><text>订单号</text><text>{{info.order_id}}</text></view>
				<view><text>消费金额</text><text>{{info.record_total}}</text></view>
				<view><text>描述</text><text>{{info.record_desc}}</text></view>
				<view><text>创建时间</text><text>{{info.record_time}}</text></view>
				<view><text>支付时间</text><text>{{info.paytime}}</text></view>
				
				<view><text>支付状态</text><text>{{info.statuslabel}}</text></view>
				<view><text>分期(天)</text><text>{{info.periods}}</text></view>
				<view><text>利率(%/天)</text><text>{{info.rates}}</text></view>
				<view><text>实际还款总额</text><text>{{info.repaycash}}</text></view>
				<view><text>还款状态</text><text>{{info.repaystatuslabel}}</text></view>
				<view><text>还款日期</text><text>{{info.paydatetime}}</text></view>
			</view>
			<view class="buttonLine" v-if="info.huancan==1">
				<view class="xzwBtn" @click="change(2)">线下还款</view>
				<view class="xzwBtn" @click="change(3)">线上还款</view>
			</view>
		</view>
		<view class="block" v-if="type>1">
			<view class="main2">
				<view class="cont must">
					<text>还款金额</text>
					<input type="text" @input="checkInput" v-model="money" placeholder="请输入还款金额" maxlength="8">
				</view>
				<view class="cont must" v-if="type==2">
					<text>还款描述</text>
					<input type="text" v-model="record_desc" placeholder="请输入还款描述" maxlength="50">
				</view>
				<view class="cont cont2 must" v-if="type==2">
					<text>还款凭证</text>
					<view class="box" v-if="img==''"><image src="/static/icon/photo.png" mode="heightFix" @click="upLoad"/>上传凭证</view>
					<view class="img" v-if="img!=''"><image :src="img" mode="aspectFill" @click="upLoad"/></view>
				</view>
				<view class="cont">
					<text>利息</text>
					<text>{{intervalcash}}</text>
				</view>
				<view class="cont">
					<text>实付款</text>
					<text>{{record_total}}</text>
				</view>
			</view>
			<view class="xzwBtn bottomButton" @click="submit" v-if="type==2" :class="{gray:money==0||money==''||img==''||record_desc==''}">提交</view>
			<view class="centerBox" v-if="type==3">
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
			<view class="bottomButton xzwBtn" v-if="type==3" @click="createOrder" :class="{gray:money==0||money==''}">确认付款</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				payType:1,
				type:1,
				id:'',
				info:{},
				img:'',
				money:0,
				record_desc:'',
				intervalcash:0,
				record_total:0,
				title:'白条账单',
				weixinShow:true,
				pay_sn:''
			};
		},
		methods:{
			createOrder(){
				if(this.pay_sn==''){
					uni.showLoading({
					   mask:true,
					   title:'订单生成中'
					});
					this.$post('index.php?ctl=User_Baitiao&met=recharge&typ=json',{
						editid:this.id,
						bashcash:this.money
					}).then(res => {
						uni.hideLoading()
						if(res.status=200){
							this.pay_sn=res.data.pay_sn
							this.pay()
						}else{
							this.toast(res.msg)
						}
					})
				}else{
					this.pay()
				}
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
									that.jump('/note/info')	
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
									that.jump('/note/info')	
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
									that.jump('/note/info')						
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
			upLoad() {
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: ['album','camera'],
					success: res => {
						uni.showLoading({
							title: '上传中...',
							mask:true
						});
						uni.uploadFile({
							url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
							filePath: res.tempFilePaths[0],
							name: 'upfile',
							success: (suc) => {
								uni.hideLoading();
								this.img = JSON.parse(suc.data).data.url
							}
						})
					}
				})
			},
			checkInput(e){
				let val = e.target.value.replace(/(^\s*)|(\s*$)/g, "")
				if (!val) {
					this.money = '';
					return
				}
				if(this.money>this.info.record_total){
					val=this.info.record_total+''
				}
				var reg = /[^\d.]/g
				val = val.replace(reg, "")
				val = val.replace(/^\./g, "");
				val = val.replace(".", "$#$").replace(/\./g, "").replace("$#$", ".");
				val = val.replace(/^(\-)*(\d+)\.(\d\d).*$/, '$1$2.$3');
				this.$nextTick(() => {
					this.money = val;
					this.intervalcash=(this.money*this.info.rates/100*this.info.useday).toFixed(2)
					if(this.intervalcash==0){
						this.intervalcash=0
					}
					this.record_total=(Number(this.money)+Number(this.intervalcash)).toFixed(2)
					if(this.record_total==0){
						this.record_total=0
					}
				})
			},
			clickLeft(){
				if(this.type==1){
					this.goback()
				}else{
					this.change(1)
				}
			},
			change(e){
				this.type=e
				if(e==2){
					this.title="线下还款"
				}else if(e==3){
					this.title="线上还款"
				}else{
					this.title="白条账单"
				}
				uni.setNavigationBarTitle({
					title:this.title
				})
			},
			getinfo(){
				this.$get('index.php?ctl=User_Baitiao&met=billdetails&typ=json',{
					editid:this.id
				}).then(res => {
					this.info=res.data.info
					this.money=this.info.record_total
					this.record_total=this.info.record_total
				})
			},
			submit(){
				if(this.money==''||this.money==0){
					this.toast('请输入还款金额! ')
				}else if(this.record_desc==''){
					this.toast('请输入还款描述! ')
				}else if(this.img==''){
					this.toast('请上传还款凭证! ')
				}else{
					this.$post('index.php?ctl=User_Baitiao&met=offpayconfirm&typ=json',{
						editid:this.id,
						bashcash: this.money,
						record_desc: this.record_desc,
						idcardspic: this.img,
						intervalcash: this.intervalcash,
						record_total: this.record_total
					}).then(res => {
						if(res.status==200){
							this.jump('/note/list')
						}else{
							this.toast(res.msg)
						}
					})
				}
			}
		},
		onLoad(e) {
			// #ifdef APP-PLUS
			this.payType=2
			// #endif
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.id){
					this.id=e.id
					this.getinfo()
				}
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
	.container{
		padding: 20upx 0;
		.main {
			margin: 0 20upx;
			padding: 20upx 0;
			border-radius: 10upx;
			background-color: #fff;
			view {
				font-size: 28upx;
				height: 70upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 32upx;
				text:first-child {

				}
				text:nth-child(2) {
					color: #999;
					text-align: right;
					width: 400upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
				}
			}
		}
		.main2{
			margin: 0 20upx;
			padding: 20upx 0;
			border-radius: 10upx;
			background-color: #fff;
			.cont{
				font-size: 28upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 14upx 36upx;
				text:first-child {
					width: 200upx;
					position: relative;
					&::before{
						position: absolute;
						color: $redColor;
						content: "*";
						left:-18upx;
						top:2upx
					}
				}
				input{
					flex:1;
					font-size: 28upx;
					border: 1upx solid #ddd;
					padding: 10upx 10upx;
					border-radius: 4upx;
					color: #999;
				}
				text:nth-child(2){
					flex:1;
					padding: 4upx 10upx;
					color: #999;
				}
				&.cont2{
					align-items: flex-start;
					justify-content: flex-start;
				}
				.box{
					border: 2upx dashed #d8d8d8;
					height: 170upx;
					width: 170upx;
					box-sizing: border-box;
					display: flex;
					align-items: center;
					justify-content: center;
					flex-direction: column;
					font-size: 20upx;
					image{
						height: 40upx;
						width: 40upx;
					}
				}
				.img{
					height: 170upx;
					width: 170upx;
					image{
						height: 170upx;
						width: 170upx;
						display: block;
					}
				}
			}
		}
		.buttonLine{
			display: flex;
			width: 350upx;
			justify-content: space-between;
			margin-top: 30upx;
			margin: 60upx auto 0;
			.xzwBtn{
				background-color: #ffaa00;
				height: 60upx;
				width: 150upx;
				color: #fff;
				font-size: 28upx;
				border-radius: 10upx;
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
		
		.bottomButton {
			background-color: #FFAA00;
			color: #fff;
			font-size: 32upx;
			height: 76upx;
			border-radius: 43upx;
			width: 678upx;
			margin: 50upx auto;
			&.gray{
				background-color: #bbb;
			}
		}
	}
</style>
