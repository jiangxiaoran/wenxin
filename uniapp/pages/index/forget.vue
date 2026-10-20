<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="账号找回密码" rightText="返回首页" @clickRight="reLaunch('/index/index')"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" v-if="show!==3"><text>验证码</text><input type="number" placeholder="输入图形验证码" maxlength="4" v-model="codeImg">
				<image :src="codeUrl" @click="refresh()" class="img"/>
			</view>
			<view class="content" v-if="show!==3"><text>手机号</text><input type="number" placeholder="输入手机号" maxlength="11" v-model="mobile">
				<view class="code" v-if="sendCode&show==2" @click="timeDown()">获取验证码</view>
				<view class="code after" v-if="!sendCode&show==2">{{count}}秒后重新获取</view>
			</view>
			<view class="content" v-if="show==2"><text>短信验证</text><input  type="number" placeholder="请输入短信验证码" maxlength="6" v-model="auth_code"></view>
			<view class="content" v-if="show==3">
				<text>登录密码</text>
				<input  type="text" :placeholder="safePwd?'设置登录密码(8-20位数字、字母组合)':'设置登录密码(6-20位)'" maxlength="20" v-model="pwd" :password="pwdShow?false:true">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
		</view>
		<view class="button" @click="submit">下一步</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				sendCode:true,
				count:60,
				codeImg:'',
				timer: null,
				codeUrl:'',
				rand_key:'',
				auth_code:'',//短信
				mobile:'',
				show:1,
				user_id:'',
				pwd:'',
				safePwd:'',
				pwdShow:false
			};
		},
		methods:{
			refresh(){
				this.rand_key=Math.random()
				this.codeUrl= this.baseUrl+"/account.php?ctl=VerifyCode&met=image&typ=json&rand_key="+this.rand_key
			},
			submit() {
				if(this.show==1){
					if(this.codeImg.length!== 4) {
						this.toast('请输入验证码')
					}else if (!(/^[1][3-9][0-9]{9}$/).test(this.mobile)) {
						this.toast('输入的手机号不正确')
					}else {
						this.$post('account.php?ctl=Login&met=findpwdStepTwo&typ=json',{
							user_account: this.mobile,
							verify_code:this.codeImg,
							rand_key:this.rand_key
						})
						.then(res => {
							if (res.status == 200) {
								this.user_id=res.data.user_id
								this.show=2
								this.timeDown()
							} else {
								this.toast(res.msg)
							}
						})
					}
				}else if(this.show==2){
					this.$post('account.php?ctl=Login&met=checkMobileOrEmail&typ=json', {
						user_id: this.user_id,
						channel:'mobile',
						channel_verify_key:this.mobile,
						channel_verify_code:this.auth_code
					}).then(res => {
						if(res.status==250){
							this.toast(res.msg)
						}else{
							this.show=3
						}
					})
				}else{
					if (this.pwd.length<8&this.safePwd) {
						this.toast('请输入8-20位密码')
					}else if(/^[0-9]*$/.test(this.pwd)&this.safePwd){
						this.toast('密码不能是纯数字')
					}else if(this.pwd.length<6&!this.safePwd) {
						this.toast('密码至少6位数')
					}else{
						this.$post('account.php?ctl=Login&met=setNewPassword&typ=json', {
							channel: 'mobile',
							channel_verify_key:this.mobile,
							channel_verify_code: this.auth_code,
							pwd: this.pwd,
							client: 'wap'
						}).then(res => {
							if(res.status==250){
								this.toast(res.msg)
							}else{
								this.$get('account.php?ctl=Login&met=doLogin&typ=json', {
									user_account:this.mobile,
									user_password:this.pwd
								}).then(res => {
									if(res.status==200){
										this.$login(res.data)
										this.reLaunch('/user/user')
									}else{
										this.toast(res.msg)
									}
								})
							}
						})
					}
				}
			},
			timeDown(){
				if(this.codeImg.length!== 4) {
					this.toast('请输入图形验证码')
				}else if (!(/^[1][3-9][0-9]{9}$/).test(this.mobile)) {
					this.toast('输入的手机号不正确')
				}else {
					this.$post('account.php?ctl=VerifyCode&met=mobile&typ=json', {
						image_value: this.codeImg,
						image_key:this.rand_key,
						mobile: this.mobile,
						is_find:1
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
		onLoad() {
			this.refresh()
			this.safePwd=this.$safePwd
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container{
		.main{
			background-color: #fff;
			.content{
				position: relative;
				font-size: 28upx;
				margin: 0 0 0 20upx;
				height: 124upx;
				display: flex;
				align-items: center;
				border-bottom: 1upx solid #e5e5e5;
				text{
					width: 168upx;
				}
				input{
					font-size: 28upx;
					flex:1
				}
				.img{
					position: absolute;
					right:20upx;
					width: 174upx;
					height: 64upx;
				}
				.code{
					position: absolute;
					right:20upx;
					width: 174upx;
					height: 64upx;
					background: $mainColor;
					color: #fff;
					font-size: 24upx;
					line-height: 64upx;
					text-align: center;
					border-radius: 6upx;
				}
				.after{
					width: auto;
					padding: 0 10upx;
				}
			}
			.content:last-child{
				border:none;
			}
		}
		.button{
			margin: 48upx 20upx;
			height: 86upx;
			background: $mainColor;
			border-radius: 43upx;
			color: #fff;
			line-height: 86upx;
			text-align: center;
			font-size: 28upx;
		}
	}
</style>

