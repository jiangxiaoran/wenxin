<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar/>
		<!-- #endif -->
		<view class="title">{{theName}}</view>
		<view class="inputContent">
			<view class="content">
				<input type="number" placeholder="请输入手机号" maxlength="11" v-model="user_account" @blur="blurBack()">
			</view>
			<view class="content">
				<input type="text" :placeholder="safePwd?'请输入密码(8-20位数字、字母组合)':'请输入6-20位密码'" maxlength="20" v-model="user_password"  :password="pwdShow?false:true" @blur="blurBack()">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
			<view class="content">
				<input type="text" :placeholder="safePwd?'请再次输入密码(8-20位数字、字母组合)':'请输入6-20位密码'" maxlength="20" v-model="password_confirm"  :password="pwdShow?false:true" @blur="blurBack()">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
			<view class='yzmBox'>
				<input type="number" placeholder="请输入验证码" maxlength="4" v-model="codeImg" @blur="blurBack()">
				<image :src="codeUrl" @click="refresh()" class="yzm_img" />
			</view>
			<view  class="yzmBox">
				<input type="number" placeholder="请输入短信验证码" maxlength="6" v-model="codePhone" @confirm="toRegister()" @blur="blurBack()">
				<text class="yzm_phone" v-if="sendCode" @click="timeDown()">获取验证码</text>
				<text class="yzm_phone after" v-if="!sendCode">{{count}}秒后重新获取</text>
			</view>

			<view class="read">
				<uni-icons type="circle" size="15" :color="$mainColor" v-if="!readstatus" @click="readstatus=!readstatus" />
				<uni-icons type="checkbox-filled" size="15" :color="$mainColor" v-if="readstatus" @click="readstatus=!readstatus" />
				我已阅读并同意<text @click="jump('/index/document')">《用户协议》</text>
			</view>
		</view>
		<view class="bottomButton"  @click="toRegister()" v-if="!registering">注册</view>
		<view class="bottomButton"  v-if="registering">注册中..</view>
		<view class="tip">已有账号？<text @click="jump('/index/login')">立即登录</text></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_account: '',
				user_password: '',
				password_confirm: '',
				codeUrl: '',
				codeImg: '',
				codePhone: '',
				rand_key: '',
				count: '',
				timer: null,
				readstatus: false, //是否阅读协议
				sendCode: true,
				source_user_id:'',
				theName:'',
				safePwd:'',
				pwdShow:false,//密码是否可见
				registering:false,
				shareId:''
				
			};
		},
		methods: {
			timeDown() {
				if (!(/^[1][3-9][0-9]{9}$/).test(this.user_account)) {
					this.toast('请输入11位手机号')
				}else if (this.codeImg.length!= 4) {
					this.toast('请输入4位验证码')
				}  else {
					this.$post('account.php?ctl=VerifyCode&met=mobile&typ=json', {
						image_value: this.codeImg,
						image_key: this.rand_key,
						mobile: this.user_account
					}).then(res => {
						if (res.status == 250) {
							this.toast(res.msg)
						}else{
							clearInterval(this.timer);
							this.toast('获取验证码成功!')
							const TIME_COUNT = 60;
							if (!this.timer) {
								this.count = TIME_COUNT;
								this.sendCode = false;
								this.timer = setInterval(() => {
									if (this.count > 0 && this.count <= TIME_COUNT) {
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
			},
			toRegister() {
				if (!this.readstatus) {
					this.toast('请阅读并同意用户协议')
				} else if(!(/^[1][3-9][0-9]{9}$/).test(this.user_account)){
					this.toast('手机号不正确')
				}else if(this.user_password.length < 8&this.safePwd) {
					this.toast('请输入8-20位密码')
				}else if(/^[0-9]*$/.test(this.user_password)&this.safePwd){
					this.toast('密码不能是纯数字')
				}else if(this.user_password.length < 6&!this.safePwd){
					this.toast('密码至少6位数')
				}else if (this.password_confirm=='') {
					this.toast('请再次输入密码')
				}else if (this.user_password!==this.password_confirm) {
					this.toast('两次输入的密码不一致')
				}else if(this.codePhone.length!= 6){
					this.toast('请输入6位短信验证码')
				}else{
					this.$post('account.php?ctl=Login&met=doRegister&typ=json', {
						user_account: this.user_account,
						user_password:this.user_password,
						rand_key: this.rand_key,
						verify_code:this.codeImg,
						auth_code:this.codePhone,
						source_user_id:this.source_user_id,
						share:this.shareId
					}).then(res => {
						if (res.status == 200) {
							this.registering=true
							uni.setStorage({
								key: this.$md5('newPerson'),
								data: 'newPerson'
							})
							
							this.$login(res.data)
							this.reLaunch('/index/index')
							this.registering=false
						}else{
							this.toast(res.msg)
						}
					})
				}
			},
			refresh() {
				this.rand_key = Math.random()
				this.codeUrl = this.baseUrl + "/account.php?ctl=VerifyCode&met=image&typ=json&rand_key=" + this.rand_key
			}
		},
		onLoad(e) {
			var that=this
			this.safePwd=this.$safePwd
			uni.getStorage({
				key: 'invite',
				success: function(res) {
					that.source_user_id=res.data
				}
			})
			uni.getStorage({
				key: 'share',
				success: function(res) {
					that.shareId=res.data
				}
			})
			this.theName=this.baseName
			this.refresh()
			// #ifdef H5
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
				height: 112upx;
				border-bottom: 1upx solid #D5D5D5;
				input {
					height: 112upx;
					flex:1;
					font-size: 32upx;
				}
				.yzm_phone {
					display: block;
					position: absolute;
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
				.after{
					width: auto;
					padding: 0 10upx;
				}
				.yzm_img {
					width: 174upx;
					height: 64upx;
					border-radius: 6upx;
					position: absolute;
					right: 0upx;
					top: 25upx;
				}
			}
			.read {
				display: flex;
				align-items: center;
				font-size: 24upx;
				margin: 14upx 0 0 0;
				.uni-icons {
					margin: 7upx 10upx 0 0;
				}
				text{
					color: $mainColor;
				}
			}
		}
		.bottomButton {
			margin: 156upx auto 0 auto;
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
	}
</style>
