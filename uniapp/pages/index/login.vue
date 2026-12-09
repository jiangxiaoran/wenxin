<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar/>
		<view class="modeBox1">
			<view class="title">{{theName}}</view>
			<view class="inputContent">
				<view class="content" v-if="!phonestatus">
					<input type="text"  placeholder="请输入你的账号" maxlength="20" v-model="user_account"  @confirm="toLogin()" @blur="blurBack()">
				</view>
				<view class="content" v-if="phonestatus">
					<input type="number"  placeholder="请输入你的手机号" maxlength="11" v-model="user_account" @blur="blurBack()">
				</view>
				<view class="content" v-if="!phonestatus">
					<input type="text" placeholder="请输入登录密码" maxlength="20" v-model="user_password"   @confirm="toLogin()" :password="pwdShow?false:true" @blur="blurBack()">
					<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
				</view>
				<view v-if="phonestatus" class='yzmBox'>
					<input type="number" placeholder="请输入验证码" maxlength="4" v-model="codeImg" @blur="blurBack()">
					<image :src="codeUrl" @click="refresh()" class="yzm_img"/>
				</view>
				<view v-if="phonestatus" class='yzmBox'>
					<input type="number" placeholder="请输入短信验证码" maxlength="6" v-model="codePhone" @confirm="toLogin()" @blur="blurBack()">
					<text class="yzm_phone" v-if="sendCode" @click="timeDown()">获取验证码</text>
					<text class="yzm_phone after" v-if="!sendCode">{{count}}秒后重新获取</text>
				</view>
				<view class="forgetBox">
					<text v-if="!phonestatus" @click="changeLogin(1)">短信验证码登录</text>
					<text v-if="phonestatus" @click="changeLogin(2)">账号密码登录</text>
					<text class="forget" @click="jump('/index/forget')">忘记密码</text>
				</view>
			</view>
			<view class="bottomButton"  @click="toLogin()" v-if="!logining">登录</view>
			<view class="bottomButton" v-if="logining">登录中..</view>
			<view class="tip">还没有账号？<text @click="jump('/index/register')">立即注册</text></view>
		</view>
		<view class='thirdLogin' v-if="show==1"><text></text>第三方登录<text></text></view>
		<view class="loginChoose" v-if="show==1">
			<image src="/static/icon/login_wx.png" @click="otherLogin(2)"/>
		</view>
		<!-- #endif -->
		
		<!-- #ifdef MP-WEIXIN -->
		<view class="modeBox2">
			<view class="logoBox" :class="{logoBox2:mode==2}">
				<image :src="logo"/>
				<view>{{theName}}</view>
			</view>
			<view class="loginBox" v-if="mode==2">
				<view class="tabLine">
					<view :class="{active:phonestatus}" @click="changeLogin(1)"><text>短信验证码登录</text></view>
					<view :class="{active:!phonestatus}" class="right" @click="changeLogin(2)"><text>账号密码登录</text></view>
				</view>
				<view class="inputContent inputContent2">
					<view class="content" v-if="!phonestatus">
						<input type="text"  placeholder="请输入你的账号" maxlength="20" v-model="user_account" >
					</view>
					<view class="content" v-if="phonestatus">
						<input type="number"  placeholder="请输入你的手机号" maxlength="11" v-model="user_account">
					</view>
					<view class="content" v-if="!phonestatus">
						<input type="text" placeholder="请输入登录密码" maxlength="20" v-model="user_password"   @confirm="toLogin()" :password="pwdShow?false:true">
						<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
					</view>
					<view v-if="phonestatus" class='yzmBox'>
						<input type="number" placeholder="请输入验证码" maxlength="4" v-model="codeImg">
						<image :src="codeUrl" @click="refresh()" class="yzm_img"/>
					</view>
					<view v-if="phonestatus" class='yzmBox'>
						<input type="number" placeholder="请输入短信验证码" maxlength="6" v-model="codePhone" @confirm="toLogin()">
						<text class="yzm_phone" v-if="sendCode" @click="timeDown()">获取验证码</text>
						<text class="yzm_phone after" v-if="!sendCode">{{count}}秒后重新获取</text>
					</view>
				</view>
			</view>
			<button v-if="mode==1" class="loginButton loginButton1" open-type="getPhoneNumber" lang="zh_CN"  @getphonenumber="getPhoneNumber">手机号快捷登录</button>
			<view v-if="mode==1" class="loginButton loginButton2" @click="mode=2">登录/注册</view>
			<view v-if="mode==2" class="bottomButton bottomButton2"  @click="toLogin()">登录</view>
			
			
			<view class="bottomText">
				<uni-icons type="circle" size="15" :color="$mainColor" v-if="!readstatus" @click="readstatus=!readstatus" />
				<uni-icons type="checkbox-filled" size="15" :color="$mainColor" v-if="readstatus" @click="readstatus=!readstatus" />
				我已阅读并同意<text @click="jump('/index/document')">《用户协议》</text>
			</view>
			
		</view>
		<!-- #endif -->
	</view>
</template>
<script>
	import { tryPropertyBindAfterLogin, handlePropertyBindResult } from '@/common/propertyChannel.js'
	export default {
		data() {
			return {
				readstatus: false, //是否阅读协议
				user_account: '',
				user_password: '',
				codeUrl: '',
				codeImg: '',
				codePhone: '',
				rand_key:'',
				count: '',
				timer: null,
				sendCode: true,
				phonestatus: false,
				param:'',
				logo:'',
				mode:1,
				theName:'',
				code:'',
				source_user_id:'',
				channel_code:'',
				show:'',//1显示2不显示
				pwdShow:false,
				logining:false
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			getPhoneNumber(e){
				var that=this
				if(e.detail.errMsg == "getPhoneNumber:ok"){
					uni.showLoading({
					   title: '登录中...',
					   mask:true
					});
					var iv=e.detail.iv
					var encryptedData=encodeURIComponent(e.detail.encryptedData)
					that.$post('account.php?ctl=Connect_Weixin&met=wxXcxMobileLoginOrRegister&typ=json&flag=app', {
						iv:iv,
						encryptedData:encryptedData,
						code:that.code,
						source_user_id:that.source_user_id
					}).then(phoneRes => {
						
						uni.hideLoading();
						if(phoneRes.status==200){
							phoneRes.data.openId=phoneRes.data.openid
							that.$login(phoneRes.data)
							uni.setStorage({
								key: that.$md5('newPerson'),
								data: 'newPerson'
							})
							that.afterLoginPropertyBind().then(function(){
								if(that.param.type==1){
									that.goback()
								}else{
									that.reLaunch('/user/user')
								}
							})
						}else{
							uni.hideLoading();
							that.toast(phoneRes.msg)
						}
					})
				}else{
					console.log("用户点击了拒绝")
				}
			},
			// #endif
			afterLoginPropertyBind(){
				// 入口 B：手动登录后再 bind；入口 A 一般已在 App/首页 silentJump
				var that = this
				return tryPropertyBindAfterLogin(function(url, data){
					return that.$post(url, data || {})
				}).then(function(r){
					return handlePropertyBindResult(r, function(url, data){
						return that.$post(url, data || {})
					}, function(msg){ that.toast(msg) })
				}).catch(function(){})
			},
			// #ifndef MP-WEIXIN
			otherLogin(e){
				//#ifdef H5
				if(e==1){
					 this.href(this.baseUrl+"/account.php?ctl=Connect_Qq&met=login&type=uniapp")
				}else{
					 this.href(this.baseUrl+"/account.php?ctl=Connect_Weixin&met=login&type=uniapp")
				}
				//#endif
				//#ifdef APP-PLUS
				if(e==1){
					var that=this
					uni.getProvider({
						service: 'oauth',
						success: function (res) {
							if (res.provider.indexOf('qq')!==-1) {
								uni.login({
									provider: 'qq',
									success: function (loginRes) {
										uni.showLoading({
										   title: '登录中...',
										   mask:true
										});
										uni.getUserInfo({
											provider: 'qq',
											success: function(userRes) {
												that.$post('account.php?ctl=Login&met=appLogin&typ=json',{
													bind_id:loginRes.authResult.unionid,
													access_token:loginRes.authResult.access_token,													
													openid:loginRes.authResult.openid,
													bind_avator:userRes.userInfo.avatarUrl,
													bind_nickname:userRes.userInfo.nickName,
													bind_gender:userRes.userInfo.gender,													
													type:'qq'
												}).then(res => {
													if(res.status==200){
														if(res.data.at=='login'){
															that.$post('account.php?ctl=Login&met=tokenLogin&typ=json',{
																user_token:res.data.ut
															}).then(res => {
																uni.hideLoading();
																if(res.status==200){
																	that.$login(res.data)
																	that.reLaunch('/user/user')
																}else{
																	that.toast(res.msg)
																}
															})
														}else{
															uni.hideLoading();
															that.jump('/index/bind?bind_type=qq&t='+res.data.us)
														}
													}else{
														uni.hideLoading();
														that.toast(res.msg)
													}
												})
											},
											fail:function(fail){
												uni.hideLoading();
												that.toast(fail)
											}
										})
									}
								})
							}
						}
					})
				}else{
					var that=this
					uni.getProvider({
						service: 'oauth',
						success: function (res) {
							if (res.provider.indexOf('weixin')!==-1) {
								uni.login({
									provider: 'weixin',
									success: function (loginRes) {
										uni.showLoading({
										   title: '登录中...',
										   mask:true
										});
										uni.getUserInfo({
											provider: 'weixin',
											success: function(userRes) {
												that.$post('account.php?ctl=Login&met=appLogin&typ=json',{
													bind_id:loginRes.authResult.unionid,
													access_token:loginRes.authResult.access_token,													
													openid:loginRes.authResult.openid,
													bind_avator:userRes.userInfo.avatarUrl,
													bind_nickname:userRes.userInfo.nickName,
													bind_gender:userRes.userInfo.gender,													
													type:'weixin'
												}).then(res => {		
													if(res.status==200){
														if(res.data.at=='login'){
															that.$post('account.php?ctl=Login&met=tokenLogin&typ=json',{
																user_token:res.data.ut
															}).then(res => {
																uni.hideLoading();
																if(res.status==200){
																	that.$login(res.data)
																	that.reLaunch('/user/user')
																}else{
																	that.toast(res.msg)
																}
															})
														}else{
															uni.hideLoading();
															that.jump('/index/bind?bind_type=weixin&t='+res.data.us)
														}
													}else{
														uni.hideLoading();
														that.toast(res.msg)
													}
												})
											},
											fail:function(fail){
												uni.hideLoading();
												that.toast(fail)
											}
										})
									},
									fail:function(err){
										that.toast(err)
									}
								})
							}
						}
					})
				}
				//#endif
			},
			// #endif
			refresh(){
				this.rand_key=Math.random()
				this.codeUrl= this.baseUrl+"/account.php?ctl=VerifyCode&met=image&typ=json&rand_key="+this.rand_key
			},
			changeLogin(e){
				var tmp=e==1?true:false
				if(tmp!==this.phonestatus){
					this.phonestatus=!this.phonestatus
					this.user_account=''
					this.user_password=''
					this.codeImg=''
					this.codePhone=''
				}
			},
			toLogin() {
				if (this.user_account=='') {
					this.toast('请输入账号')
				} else if(!this.phonestatus&this.user_password<6){
					this.toast('密码长度不少于6位')
				}else if (this.phonestatus&this.codeImg.length!=4) {
					this.toast('请输入4位验证码')
				} else if (this.phonestatus&this.codePhone.length!=6) {
					this.toast('请输入6位短信验证码')
				} else {
					// #ifdef MP-WEIXIN
					/* var data={
						user_account:this.user_account,
						auth_code: this.codePhone,
					} */
					var data={
						user_account:this.user_account,
						user_password:this.user_password,
						image_value: this.codeImg,
						auth_code: this.codePhone,
						source_user_id:this.source_user_id,
						channel_code:this.channel_code
					}
					if(this.phonestatus){
						data.logintype='loginmobile'
					}
					this.logining=true
					this.$post('account.php?ctl=Login&met=doLogin&typ=json',data)
					.then(res => {
						if (res.status == 250) {
							this.toast(res.msg)
							this.logining=false
						} else {
							var user=res.data
							this.$post('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app',{
								code:this.code
							}).then(success => {
								user.openId=success.data.openid
								this.$login(user)
								uni.setStorage({
									key: this.$md5('newPerson'),
									data: 'newPerson'
								})
								if(this.param!==''){
									if(this.param.type==1){
										this.goback()
									}
								}else{
									this.reLaunch('/user/user')
								}
								this.logining=false
							}).catch(() => { this.logining = false })
						}
					}).catch(() => { this.logining = false }) // 网络/服务异常时恢复登录按钮，避免一直「登录中」
					// #endif
					// #ifndef MP-WEIXIN
					this.logining=true
					this.$post('account.php?ctl=Login&met=doLogin&typ=json',{
						user_account:this.user_account,
						user_password:this.user_password,
						image_value: this.codeImg,
						auth_code: this.codePhone,
						source_user_id:this.source_user_id,
						channel_code:this.channel_code
					}).then(res => {
						if (res.status == 250) {
							this.toast(res.msg)
						} else {
							this.$login(res.data)
							if(this.param!==''){
								if(this.param.type==1){
									this.goback()
								}
							}else{
								this.reLaunch('/user/user')
							}
						}
						this.logining=false
					}).catch(() => { this.logining = false }) // 网络/服务异常时恢复登录按钮，避免一直「登录中」
					// #endif
				}
			},
			timeDown() {
				if (this.user_account == '') {
					this.toast('请输入手机号')
				}else if (this.codeImg.length!= 4) {
					this.toast('请输入4位验证码')
				} else {
					this.$post('account.php?ctl=VerifyCode&met=userMobile&typ=json', {
						image_value: this.codeImg,
						image_key:this.rand_key,
						mobile: this.user_account
					}).then(res => {
						if(res.status==250){
							this.toast(res.msg)
						}else{
							clearInterval(this.timer);
							this.toast('获取验证码成功!')
							const TIME_COUNT = 60;
							if (!this.timer) {
								this.count = TIME_COUNT;
								this.sendCode = false;
								this.timer = setInterval(() => {
									if (this.count > 0 && this.count <=TIME_COUNT) {
										this.count--;
									} else {
										this.sendCode = true;
										clearInterval(this.timer);
										this.timer = null;
									}
								}, 1000)
							}
						}
					})
				}
			}
		},
		onLoad(e){
			var that=this
			// #ifdef APP-PLUS
			if(uni.getSystemInfoSync().platform == 'ios'){
				this.show=this.appShow
			}else{
				this.show=1
			}
			// #endif
			// #ifdef MP-WEIXIN
			this.phonestatus=true
			this.logo=this.staticPath+'/static/icon/app_logo2.png'
			uni.login({
				provider: 'weixin',
				success: function (loginRes) {
					that.code=loginRes.code
				}
			})
			// #endif
			uni.getStorage({
				key: 'invite',
				success: function(res) {
					that.source_user_id=res.data
				}
			})
			uni.getStorage({
				key: 'channel_code',
				success: function(res) {
					that.channel_code=res.data
				}
			})
			this.theName=this.baseName
			if(e.type){
				this.param=e
			}
			this.refresh()
			// #ifdef H5
			this.show=1
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		/* #ifndef APP-PLUS */
		padding: 80upx 0 50upx 0;
		/* #endif */
		/* #ifdef APP-PLUS */
		padding: 120upx 0 50upx 0;
		/* #endif */
		.title {
			font-size: 44upx;
			margin: 0 0 0 66upx;
			font-weight: 600;
		}
		.inputContent {
			height: 380upx;
			margin: 140upx 0 0 0;
			padding: 0 66upx;
			position: relative;
			.uni-input-placeholder{
				color:#C6C6C6;
			}
			.content{
				display: flex;
				align-items: center;
				justify-content: space-between;
				border-bottom: 1upx solid #D5D5D5;
				height: 112upx;
				padding: 0 20upx 0 0;
				input {
					height: 112upx;
					flex:1;
					font-size: 32upx;
				}
			}
			.yzmBox {
				position: relative;
				border-bottom: 1upx solid #D5D5D5;
				height: 112upx;
				input {
					height: 112upx;
					font-size: 32upx;
					width: 300upx;
				}
				.yzm_phone {
					display: block;
					position: absolute;
					z-index: 10;
					right: 0upx;
					top: 25upx;
					width: 174upx;
					height: 64upx;
					background-color: $mainColor;
					border-radius: 6upx;
					font-size: 24upx;
					color: #fff;
					line-height: 64upx;
					text-align: center;
				}
				.yzm_img {
					width: 174upx;
					height: 64upx;
					border-radius: 6upx;
					position: absolute;
					right: 0upx;
					top: 25upx;
					z-index: 10;
				}
				.after{
					width: auto;
					padding: 0 10upx;
				}
			}
			.forgetBox {
				display: flex;
				justify-content: space-between;
				font-size: 24upx;
				margin: 20upx 0 0 0;
				.forget {
					color: #C6C6C6;
				}
			}
		}

		.bottomButton {
			margin: 120upx auto 0 auto;
			height: 86upx;
			width: 620upx;
			background-color: $mainColor;
			box-shadow: 0 12upx 28upx -2upx rgba(255, 219, 228, 0.71);
			border-radius: 40upx;
			font-size: 32upx;
			text-align: center;
			line-height: 86upx;
			color: #fff;
		}
		.tip {
			margin: 48upx 0 0 0;
			font-size: 28upx;
			color: #C6C6C6;
			text-align: center;
			text {
				color: $mainColor;
			}
		}
		/* #ifndef MP-WEIXIN */
		.thirdLogin {
			color: #D8D8D8;
			font-size: 24upx;
			text-align: center;
			margin: 100upx 0 0 0;
			text {
				vertical-align: middle;
				margin: 0 30upx;
				width: 100upx;
				display: inline-block;
				border-top: 2upx solid #D5D5D5;
			}
		}
		.loginChoose {
			margin: 40upx 248upx 0;
			display: flex;
			justify-content: space-around;
			image {
				width: 74upx;
				height: 74upx;
				
			}
		}
		/* #endif */
		/* #ifdef MP-WEIXIN */
		.logoBox{
			text-align: center;
			padding: 200upx 0 0 0;
			font-size: 36upx;
			font-weight: bold;
			image{
				width: 160upx;
				height: 160upx;
				margin: 0 0 10upx;
			}
		}
		.logoBox2{
			padding: 50upx 0 40upx 0;
		}
		.loginBox{
			.tabLine{
				display: flex;
				align-items: center;
				justify-content: center;
				view{
					text-align: center;
					width: 300upx;
					text{
						display: inline-block;
						height: 60upx;
						line-height: 60upx;
						font-size: 30upx;
						border-bottom: 4upx solid transparent;
					}
				}
				.active{
					text{
						color: $lightColor;
						border-bottom: 4upx solid $lightColor;
					}
				}
			}
			.inputContent2{
				margin: 0;
			}
		}
		.bottomButton2{
			margin: 0 auto;
		}
		.loginButton{
			color:#fff;
			margin: 0 auto;
			width: 600upx;
			border-radius: 40upx;
			font-size: 30upx;
			background-color: #28C445;
			display: flex;
			align-items: center;
			justify-content: center;
			height: 80upx;
			image{
				width: 40upx;
				height: 40upx;
				margin-right: 10upx;
			}
		}
		.loginButton::after{
			border: none;
		}
		.loginButton1{
			margin: 80upx auto 0;
		}
		.loginButton2{
			margin: 20upx auto 0;
			color: #333;
			background-color: #eeeeee;
		}
		.bottomText{
			width: 100%;
			position: absolute;
			bottom: 60upx;
			text-align: center;
			font-size: 24upx;
			padding: 0 50upx 0;
			box-sizing: border-box;
			text{
				color: $mainColor;
			}
		}
		/* #endif */
	}
</style>
