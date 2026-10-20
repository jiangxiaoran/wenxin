<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="基本信息" />
		<!-- #endif -->
		<view class="main">
			<view class="img">
				<xzw-imgcache :src="toImgSize(user_avatar,200)" mode="aspectFill" @click="previewImg(user_avatar)"/>
				<view class="xzwBtn_light" @click="upLoad()">更换头像</view>
			</view>
			<view class="item"><text>ID号</text>{{user_id}}</view>
			<view class="item"><text>账号</text><input type="text" placeholder="账号" v-model="user_account" disabled></view>
			<view class="item"><text>昵称</text><input type="text" placeholder="请填写昵称" v-model="user_nickname" maxlength="11" @blur="blurBack()" @input="input"></view>
			<picker mode="selector" :range="gender" @change="changeGender">
				<view class="item" ><text>性别</text><input type="text" placeholder="性别" v-model="user_gender" disabled></view>
			</picker>
			<picker mode="date" :end="endDate" @change="change">
				<view class="item"><text>生日</text><input type="text" placeholder="生日" v-model="user_birthday" disabled></view>
			</picker>
			<view class="item"><text>签名</text><input type="text" placeholder="请填写签名" v-model="user_sign" maxlength="20" @blur="blurBack()"></view>
			<view class='item'>
				<text>验证码</text>
				<input type="number" placeholder="请输入验证码" maxlength="4" v-model="verify_code" @blur="blurBack()">
				<image :src="codeUrl" @click="refresh()" class="yzm_img"/>
			</view>
		</view>
		<view class="bottomBox" @click="save()">保存</view>
		<xzw-compress ref='wCompress'/>
	</view> 
</template>

<script>
	export default {
		data() {
			return {
				user_account: '',
				user_nickname: '',
				user_avatar: '',
				user_birthday: '',
				user_sign: '',
				user_gender:'',
				user_id: '',
				endDate:'',
				verify_code:'',
				rand_key:'',
				codeUrl:'',
				gender:['男','女']
			};
		},
		methods: {
			input(){
				this.user_nickname=this.user_nickname.replace(/\s+/g,""); 
			},
			refresh(){
				this.rand_key=Math.random()
				this.codeUrl= this.baseUrl+"/account.php?ctl=VerifyCode&met=image&typ=json&rand_key="+this.rand_key
			},
			change(e){
				this.user_birthday=e.detail.value
			},
			changeGender(e){
				if(e.detail.value==0){
					this.user_gender='男'
				}else{
					this.user_gender='女'
				}
			},
			getUserInfo() {
				this.$get('account.php?ctl=Index&met=getConfig&typ=json')
				.then(res => {
					this.user_avatar =res.data.user_info.user_avatar
					this.user_id=res.data.user_info.user_id
					this.user_account = res.data.user_info.user_account
					this.user_nickname = res.data.user_info.user_nickname
					this.user_birthday = res.data.user_info.user_birthday
					this.user_sign = res.data.user_info.user_sign
					this.user_gender=res.data.user_info.user_gender==0?'未知':res.data.user_info.user_gender==1?'男':'女'
				})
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
						if(res.tempFiles[0].size<100000){
							this.uploadFile(res.tempFilePaths[0])
						}else{
							this.$refs.wCompress.start(res.tempFilePaths[0], {
								pixels: 100000,
								quality: 0.9, 
								type: 'png', 
								base64: false, 
							}).then((compress)=>{
								this.uploadFile(compress)
							})
						}
					}
				})
			},
			uploadFile(path){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						this.user_avatar = JSON.parse(res.data).data.url
					}
				})
			},
			save() {
				if(this.user_nickname==''){
					this.toast('昵称不能为空!')
				}else if(this.verify_code.length<4){
					this.toast('请输入4位验证码')
				}else{
					this.$post('account.php?ctl=User_Account&met=edit&typ=json', {
						user_nickname: this.user_nickname,
						user_avatar: this.user_avatar,
						user_sign: this.user_sign,
						user_birthday: this.user_birthday,
						user_gender:this.user_gender=='未知'?0:this.user_gender=='男'?1:2,
						verify_code: this.verify_code,
						rand_key:this.rand_key
					}).then(res => {
						if (res.status == 200) {
							let _userInfo = uni.getStorageSync('userInfo');
							_userInfo.user_nickname = this.user_nickname
							_userInfo.user_avator = this.user_avatar
							_userInfo.user_sign = this.user_sign
							_userInfo.user_birthday = this.user_birthday
							uni.setStorageSync('userInfo', _userInfo);
							this.toast('保存成功')
							setTimeout(() => {
								this.reLaunch('/user/user')
							}, 500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.endDate=this.changeTime().time.slice(0,10)
				var userInfo=this.$state.userInfo
				this.user_avatar = userInfo.user_avator
				this.user_account = userInfo.user_account
				this.user_nickname = userInfo.user_nickname
				this.user_birthday = userInfo.user_birthday
				this.user_sign = userInfo.user_sign
				this.getUserInfo()
				this.refresh()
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
	.container {
		padding: 0 0 30upx;
		.main {
			background-color: #fff;
			.img {
				text-align: center;
				image {
					width: 204upx;
					height: 204upx;
					border-radius: 50%;
					margin: 70upx 0 16upx;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
				}
				.xzwBtn_light {
					width: 152upx;
					height: 52upx;
					border-radius: 44upx;
					font-size: 24upx;
					margin: 0 auto 40upx;
				}
			}
			.item {
				height: 100upx;
				border-top: 1upx solid #d8d8d8;
				display: flex;
				align-items: center;
				margin: 0 20upx;
				font-size: 28upx;
				position: relative;

				text {
					width: 168upx;
					display: inline-block;
				}

				input {
					font-size: 28upx;
					width: 520upx;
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
			}
		}

		.bottomBox {
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			margin: 40upx 25upx 0;
			color: #fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
	}
</style>
