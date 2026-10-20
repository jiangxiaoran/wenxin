<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="实名认证" />
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="inputBox">
				<view><text>真实姓名</text><input type="text" placeholder="请输入真实姓名" maxlength="10" v-model="user_realname" :disabled="user_certification==1||user_certification==2"></view>
				<view><text>身份证号</text><input type="text" placeholder="请输入身份证号码" maxlength="18" v-model="user_idcard" :disabled="user_certification==1||user_certification==2"></view>
			</view>
			<view class="photoBox">
				<view class="title">上传身份证照片</view>
				<view class="upload">
					<view @click="upload(1)" v-if="imageOne==''" class="img">
						<image src="/static/icon/photo.png" />
						<text>正面照片</text>
					</view>
					<xzw-imgcache :src="imageOne" v-if="imageOne!==''" class="img img2 img-cache" @click="upload(1,imageOne)" mode="aspectFill"/>
					<view @click="upload(2)" v-if="imageTwo==''" class="img">
						<image src="/static/icon/photo.png" />
						<text>反面照片</text>
					</view>
					<xzw-imgcache :src="imageTwo" v-if="imageTwo!==''" class="img img2 img-cache" @click="upload(2,imageTwo)" mode="aspectFill"/>
				</view>
			</view>
			<view class="bottom"><image src="/static/icon/danger.png" />图片上传最多不超过2M，保证拍摄的证件完整，清晰</view>
			<view class="code">
				<text>验证码</text>
				<input type="number" placeholder="请输入验证码" maxlength="4" v-model="verify_code">
				<image :src="codeUrl" @click="refresh()" class="yzm_img"/>
			</view>
			<view class="tip" v-if="user_certification==3">审核不通过 , 请重新审核 !</view>
			<view class="button" @click="submit()" v-if="user_certification==0||user_certification==3">提交</view>
			<view class="button" v-if="user_certification==1||user_certification==2">{{user_certification==1?'已认证通过':'审核中'}}</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_realname: '',
				user_idcard: '',
				imageOne: '',
				imageTwo: '',
				user_idcard_images: [],
				show:false,
				verify_code:'',
				rand_key:'',
				codeUrl:'',
				user_certification:'',//0未认证1已认证2审核中3审核失败
				index:''
			};
		},
		methods: {
			refresh(){
				this.rand_key=Math.random()
				this.codeUrl= this.baseUrl+"/account.php?ctl=VerifyCode&met=image&typ=json&rand_key="+this.rand_key
			},
			getList() {
				this.$get('account.php?ctl=User_Security&met=certification&typ=json')
					.then(res => {
						this.show=true
						if(res.data.user_certification){
							this.user_certification=res.data.user_certification
						}else{
							this.user_certification=0
						}
						if(this.user_certification>0){
							this.user_realname = res.data.user_realname
							this.user_idcard = res.data.user_idcard
							this.imageOne = res.data.user_idcard_images[0]
							this.imageTwo = res.data.user_idcard_images[1]
						}
					})
			},
			upload(index,item) {
				if(this.user_certification!==1&&this.user_certification!==2){
					uni.chooseImage({
						count: 1,
						sizeType: ['compressed'],
						sourceType: ['album', 'camera '],
						success: res => {
							uni.showLoading({
							   title: '上传中...',
							   mask:true
						  });
						  this.index=index
						  this.uploadFile(res.tempFilePaths[0])
						}
					})
				}else{
					var arr=[]
					arr.push(item)
					uni.previewImage({
						urls: arr
					})
				}
			},
			uploadFile(path){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						if (this.index == 1) {
							this.imageOne = JSON.parse(res.data).data.url
						} else {
							this.imageTwo = JSON.parse(res.data).data.url
						}
					}
				})
			},
			submit() {
				var preg=/^([1-6][1-9]|50)\d{4}(18|19|20)\d{2}((0[1-9])|10|11|12)(([0-2][1-9])|10|20|30|31)\d{3}[0-9Xx]$/
				if (!(/^[\u4e00-\u9fa5]+$/gi.test(this.user_realname)) || this.user_realname.length < 2) {
					this.toast('请输入真实姓名')
				} else if (!preg.test(this.user_idcard)) {
					this.toast('身份证号码不正确')
				} else if (this.imageOne == '' || this.imageTwo == '') {
					this.toast('请上传身份证照片')
				} else if(this.verify_code.length<4){
					this.toast('请输入4位验证码')
				}else {
					this.$post('account.php?ctl=User_Security&met=saveCertificate&typ=json', {
						user_realname: this.user_realname,
						user_idcard: this.user_idcard,
						'user_idcard_images[0]': this.imageOne,
						'user_idcard_images[1]': this.imageTwo,
						verify_code: this.verify_code,
						rand_key:this.rand_key
					}).then(res => {
						if (res.status == 200) {
							this.toast(res.msg)
							setTimeout(() => {
								this.goback()
							}, 500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getList()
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
		.bottom {
			padding: 0 20upx;
			display: flex;
			align-items: center;
			height: 78upx;
			font-size: 24upx;
			color: #999999;
			background-color: #fff;
			image {
				margin: 0 12upx 0 0;
				width: 24upx;
				height: 24upx;
			}
		}

		.inputBox {
			background-color: #fff;

			view {
				height: 118upx;
				margin: 0 20upx;
				font-size: 28upx;
				display: flex;
				align-items: center;

				input {
					width: 500upx;
					font-size: 28upx;
				}

				text {
					width: 152upx;
				}
			}

			view:first-child {
				border-bottom: 1upx solid #D8D8D8;
			}
		}

		.photoBox {
			margin: 22upx 0 0 0;
			padding: 0 20upx;
			background-color: #FFFFFF;

			.title {
				font-size: 28upx;
				padding: 30upx 0;
			}

			.upload {
				display: flex;
				justify-content: space-between;
				.img {
					width: 344upx;
					height: 218upx;
					border: 2upx dashed #D8D8D8;
					text-align: center;
					box-sizing: border-box;
					image {
						margin: 60upx 0 0 0;
						width: 56upx;
						height: 50upx;
					}
					text {
						display: block;
						font-size: 22upx;
					}
				}
				.img-cache{
					border: none;
					width: 344upx;
					height: 218upx;
					display: block;
				}
			}
		}
		
		.code {
			height: 114upx;
			background-color: #fff;
			display: flex;
			align-items: center;
			padding: 0 20upx;
			font-size: 28upx;
			position: relative;
			margin-top: 20upx;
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
				right: 20upx;
				top: 25upx;
				z-index: 10;
			}
		}
		.tip{
			color: $mainColor;
			font-size: 28upx;
			margin: 20upx 20upx 0;
		}
		.button {
			width: 710upx;
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			margin:200upx auto;
			color: #fff;
			line-height: 76upx;
			text-align: center;
			font-size: 28upx;
		}
	}
</style>
