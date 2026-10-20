<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="设置密码"/>
		<!-- #endif -->
		<view class="main">
			<view class="tip"><image src="/static/icon/danger.png" />{{type==1?'登录':'支付'}}密码由{{safePwd?'8':'6'}}-20个大小写英文字母、符号或数字组成</view>
			<view class="item" v-if="status==0">
				<text>原密码</text>
				<input type="text" :placeholder="type==1?'请输入原登录密码':'请输入原支付密码'" maxlength="20" v-model="old_password" :password="pwdShow?false:true">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
			<view class="item">
				<text>新密码</text>
				<input type="text" :placeholder="type==1?(safePwd?'8-20位数字、字母组合':'请输入6-20位新登录密码'):'请输入新支付密码'" maxlength="20" v-model="new_password" :password="pwdShow?false:true">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
			<view class="item">
				<text>确认密码</text>
				<input type="text" :placeholder="type==1?(safePwd?'8-20位数字、字母组合':'请输入6-20位新登录密码'):'请输入新支付密码'" maxlength="20" v-model="password" :password="pwdShow?false:true">
				<uni-icons :type="pwdShow?'eye':'eye-slash'" size="18" color="#999" @click="pwdShow=!pwdShow"/>
			</view>
		</view>
		<view class="button" @click="submit" v-if="status==0">提交</view>
		<view class="button" @click="setPassword" v-if="status==1||status==2">提交</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				type: 0,//1登录密码2支付密码
				old_password:'',
				new_password:'',
				password:'',
				status:0,//0修改密码1设置登录密码2设置支付密码
				buy:0,
				safePwd:'',
				pwdShow:false
			};
		},
		methods:{
			submit(){
				if(this.old_password.length<6){
					this.toast('请输入原密码')
				}else if(this.new_password.length<8&this.type==1&this.safePwd){
					this.toast('请输入8-20位新密码')
				}else if(/^[0-9]*$/.test(this.new_password)&this.type==1&this.safePwd){
					this.toast('密码不能是纯数字')
				}else if(this.new_password.length<6&this.type==1&!this.safePwd){
					this.toast('密码至少6位数')
				}else if(this.new_password!==this.password){
					this.toast('两次输入密码不一致')
				}else if(this.type==1){
					this.$post('account.php?ctl=User_Security&met=changePassword&typ=json', {
						old_password:this.old_password,
						new_password:this.new_password,
						password:this.password
					}).then(res => {
						if (res.status == 200) {
							this.toast('修改成功')
							this.$logout('/index/login')
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.$post('account.php?mdu=pay&ctl=Index&met=changePayPassword&typ=json', {
						old_pay_password:this.old_password,
						new_pay_password:this.new_password,
						password:this.password
					}).then(res => {
						if (res.status == 200) {
							this.toast('修改成功')
						    setTimeout(()=>{
								this.reLaunch('/user/user')
							},500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			setPassword(){
				if(this.new_password.length<8&this.type==1&this.safePwd){
					this.toast('请输入8-20位密码')
				}else if(/^[0-9]*$/.test(this.new_password)&this.type==1&this.safePwd){
					this.toast('密码不能是纯数字')
				}else if(this.new_password.length<6&this.type==1&!this.safePwd){
					this.toast('密码至少6位数')
				}else if(this.new_password.length<6&this.type==2){
					this.toast('密码至少6位数')
				}else if(this.new_password!==this.password){
					this.toast('两次输入密码不一致')
				}else{
					if(this.type==1){
						this.$post('account.php?ctl=User_Security&met=resetPassword&typ=json', {
							password:this.new_password,
							password1:this.password
						}).then(res => {
							this.toast('修改成功')
							this.$logout('/index/login')
						})
					}else{
						this.$post('account.php?mdu=pay&ctl=Index&met=resetPayPassword&typ=json', {
							password:this.new_password,
							password1:this.password
						}).then(res => {
							this.toast('设置成功')
							setTimeout(()=>{
								if(this.buy==1){
									this.goback()
								}else{
									this.reLaunch('/user/user')
								}
							},500)
						})
					}
				}
			}
		},
		onLoad(e) {
			this.status=e.status
			this.type=e.type
			this.safePwd=this.$safePwd
			if(e.buy){
				this.buy=1
			}
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	.container {
		.main {
			background-color: #fff;
			.tip {
				background-color: #F8F8F8;
				padding: 0 20upx;
				display: flex;
				align-items: center;
				height: 78upx;
				font-size: 24upx;
				color: #999999;
				image {
					margin: 0 12upx 0 0;
					width: 24upx;
					height: 24upx;
				}
			}

			.item {
				font-size: 28upx;
				margin: 0 20upx;
				height: 116upx;
				display: flex;
				align-items: center;
				border-bottom: 1upx solid #d8d8d8;
				position: relative;
				text {
					width: 144upx;
				}

				input {
					font-size: 28upx;
					flex:1
				}
			}

			.item:last-child {
				border: none;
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
