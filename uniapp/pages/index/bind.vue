<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="绑定手机" :default="false" @clickLeft="$refs.confirmPopup.show()" backgroundColor="tranparent"/> 
		<!-- #endif -->
		<view class="main">
			<view class="title">为了您的账户安全，请绑定手机号</view>
			<view class="content"><view>+86<uni-icons type="forward" size="10"/></view><input type="number" placeholder="请输入手机号" maxlength="11" v-model="user_account"></view>
			<view class='content'>
				<input type="number" placeholder="请输入验证码" maxlength="4" v-model="codeImg">
				<image :src="codeUrl" @click="refresh()" class="yzm_img" />
			</view>
			<view class="content">
				<input type="number" placeholder="请输入短信验证码" maxlength="6" v-model="auth_code">
				<view class="code" v-if="sendCode" @click="timeDown()">获取验证码</view>
				<view class="code after" v-if="!sendCode">{{count}}秒后重新获取</view>
			</view>
			<view class="content">
				<input type="text" :placeholder="safePwd?'请输入密码（8-20位数字、字母组合）':'请输入6-20位密码'" maxlength="20" v-model="user_password" class="last" :password="pwdShow?false:true">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
			<view class="button" @click="submit">完成</view>
		</view>
		<!-- 确认弹窗 -->
		<xzw-centerPopup ref="confirmPopup" :default="false" title="登录尚未完成，继续绑定?"  @leftClick="jump('/index/login')" @confirmClick="$refs.confirmPopup.hidden()" leftText="退出登录" rightText="继续绑定"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				sendCode:true,
				count:60,
				timer: null,
				auth_code:'',
				user_account:'',
				user_password:'',
				bind_type:'',
				t:'',
				codeUrl:'',
				codeImg:'',
				source_user_id:'',
				openId:'',
				safePwd:'',
				pwdShow:false
			};
		},
		methods:{
			refresh() {
				this.rand_key = Math.random()
				this.codeUrl = this.baseUrl + "/account.php?ctl=VerifyCode&met=image&typ=json&rand_key=" + this.rand_key
			},
			submit() {
				if(!(/^[1][3-9][0-9]{9}$/).test(this.user_account))  {
					this.toast('输入的手机号不正确')
				}else if(this.auth_code.length!== 6){
					this.toast('请输入短信验证码')
				}else if (this.user_password.length<8&this.safePwd) {
					this.toast('请输入8-20位密码')
				}else if(/^[0-9]*$/.test(this.user_password)&this.safePwd){
					this.toast('密码不能是纯数字')
				}else if (this.user_password.length<6&!this.safePwd) {
					this.toast('密码至少6位数')
				}else {
					// #ifndef MP-WEIXIN
					this.$post('account.php?ctl=Login&met=doConnectBind&typ=json', {
						user_account: this.user_account,
						user_password:this.user_password,
						auth_code:this.auth_code,
						t:this.t,
						bind_type:this.bind_type,
						client:'wap',
						source_user_id:this.source_user_id
					}).then(res => {
						if (res.status == 200) {
							uni.setStorage({
								key: this.$md5('new'),
								data: 1
							})
							this.$login(res.data)
							this.reLaunch('/index/index')
						}else{
							this.toast(res.msg)
						}
					})
					// #endif
					// #ifdef MP-WEIXIN
					this.$post('account.php?ctl=Connect_Weixin&met=bindMiniUser&typ=json&flag=app', {
						account: this.user_account,
						pwd:this.user_password,
						auth_code:this.auth_code,
						bind_id:this.bind_id,
						source_user_id:this.source_user_id
					}).then(res => {
						var user=res.data
						if (res.status == 200) {
							user.openId=this.openId
							this.$login(user)
							this.reLaunch('/user/user')
						}else{
							this.toast(res.msg)
						}
					})
					// #endif
				}
			},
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
			}
		},
		onLoad(e) {
			this.ifParam(e)
			var that=this
			this.safePwd=this.$safePwd
			uni.getStorage({
				key: 'invite',
				success: function(res) {
					that.source_user_id=res.data
				}
			})
			// #ifndef MP-WEIXIN
			this.t=e.t
			this.bind_type=e.bind_type
			// #endif
			// #ifdef MP-WEIXIN
			this.bind_id=e.bind_id
			uni.login({
				provider: 'weixin',
				success: function (loginRes) {
					that.$get('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app',{
						code:loginRes.code
					}).then(success => {
						that.openId=success.data.openid
					})
				},
				fail: function (err) {
					that.toast(err)
				}
			})
			// #endif
			this.refresh()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		.main{
			.title{
				color: #999999;
				font-size: 24upx;
				text-align: center;
				margin: 70upx 0;
			}
			.content{
				position: relative;
				font-size: 28upx;
				margin: 0 64upx;
				height: 112upx;
				display: flex;
				align-items: center;
				border-bottom: 1upx solid #eee;
				view{
					.uni-icons{
						margin: 0 10upx 0 5upx;
					}
				}
				input{
					font-size: 28upx;
					height: 112upx;
				}
				.last{
					width: 600upx;
				}
				.code{
					position: absolute;
					right:20upx;
					width: 174upx;
					height: 64upx;
					background-color: $mainColor;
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
				.yzm_img {
					width: 174upx;
					height: 64upx;
					border-radius: 6upx;
					position: absolute;
					right: 0upx;
					top: 25upx;
				}
			}
			.button{
				margin: 138upx 64upx 0;
				height: 86upx;
				background: $mainColor;
				border-radius: 43upx;
				color: #fff;
				line-height: 86upx;
				text-align: center;
				font-size: 28upx;
			}
		}
	}
</style>
