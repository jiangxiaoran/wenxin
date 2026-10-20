<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="手机验证" /> 
		<!-- #endif -->
		<view class="tip" v-if="phone!==''">你当前使用的手机号码是：{{phone}}</view>
		<view class="main">
			<view class="content"><text>验证码</text><input type="number" placeholder="输入图形验证码" maxlength="4" v-model="codeImg">
				<image :src="codeUrl" @click="refresh()" class="img"/>
			</view>
			<view class="content"><text>手机号</text><input type="number" :placeholder="type==0?'请输入新手机号':'请输入手机号'" maxlength="11" v-model="mobile">
				<view class="code" v-if="sendCode" @click="timeDown()">获取验证码</view>
				<view class="code after" v-if="!sendCode">{{count}}秒后重新获取</view>
			</view>
			<view class="content"><text>短信验证</text><input type="number" placeholder="请输入短信验证码" maxlength="6" v-model="code"></view>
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
				code:'',
				mobile:'',
				type:0,
				phone:''
			};
		},
		methods:{
			getPhone() {
				this.$post('account.php?ctl=User_Security&met=index&typ=json')
				.then(res => {
					if(res.data[1]){
						this.phone=res.data[1]
					}
				})
			},
			refresh(){
				this.rand_key=Math.random()
				this.codeUrl= this.baseUrl+"/account.php?ctl=VerifyCode&met=image&typ=json&rand_key="+this.rand_key
			},
			//绑定手机
			submit() {
				if(this.mobile==''){
					this.toast('请输入手机号')
				}else if(!(/^[1][3-9][0-9]{9}$/).test(this.mobile)) {
					this.toast('输入的手机号不正确')
				}else if(this.code.length!== 6) {
					this.toast('请输入短信验证码')
				}else {
					if(this.type==0){
						this.$post('account.php?ctl=User_Security&met=bindMobile&typ=json', {
							auth_code: this.code,
							mobile: this.mobile
						}).then(res => {
							if (res.status == 200) {
								this.toast(res.msg)
								setTimeout(()=>{
									this.reLaunch('/user/user')
								},500)
							} else {
								this.toast(res.msg)
							}
						})
					}else{
						this.$post('account.php?ctl=User_Security&met=checkMobile&typ=json',{
							code:this.code,
							mobile: this.mobile
						}).then(res => {
							if(res.status==250){
								this.toast(res.msg)
							}else{
								this.jump('/user/changePassword?type='+this.type+'&status='+this.type)
							}
						})
					}
				}
			},
			timeDown(){
				if(this.codeImg.length!== 4) {
					this.toast('请输入图形验证码')
				}else if(this.mobile==''){
					this.toast('请输入手机号')
				}else if(!(/^[1][3-9][0-9]{9}$/).test(this.mobile)) {
					this.toast('输入的手机号不正确')
				}else {
					this.$post('account.php?ctl=VerifyCode&met=mobile&typ=json', {
						image_value: this.codeImg,
						image_key:this.rand_key,
						mobile: this.mobile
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
		onLoad(e) {
			if(this.$state.hasLogin){
				if(e.type){
					this.type=e.type
				}
				this.refresh()
				this.getPhone()
				// #ifdef H5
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
		.tip {
			background-color: #F8F8F8;
			padding: 0 20upx;
			display: flex;
			align-items: center;
			height: 78upx;
			font-size: 24upx;
			color: #999999;
		}
		.main{
			background-color: #fff;
			.content{
				position: relative;
				font-size: 28upx;
				margin: 0 0 0 20upx;
				height: 116upx;
				display: flex;
				align-items: center;
				border-bottom: 1upx solid #D8D8D8;
				text{
					width: 168upx;
				}
				input{
					font-size: 28upx;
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
