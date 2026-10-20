<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="申请白条" />
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="inputBox">
				<view><text>真实姓名</text><input type="text" placeholder="请输入真实姓名" maxlength="10" v-model="user_realname" :disabled="status==2"></view>
				<view><text>身份证号</text><input type="text" placeholder="请输入身份证号码" maxlength="18" v-model="user_idcard" @input="checkInput" :disabled="status==2"></view>
				<view><text>手机号</text><input type="number" placeholder="请输入手机号" maxlength="11" v-model="phone" :disabled="status==2"></view>
				<view><text>联系地址</text><input type="text" placeholder="请输入联系地址" maxlength="100" v-model="address" :disabled="status==2"></view>
			</view>
			<view class="photoBox">
				<view class="title">上传身份证照片</view>
				<view class="upload">
					<view @click="upload(1)" v-if="imageOne==''" class="img">
						<image src="/static/icon/photo.png" />
						<text>正面照片</text>
					</view>
					<xzw-imgcache :src="imageOne" v-if="imageOne!==''" class="img img2 img-cache" @click="upload(1)" mode="aspectFill"/>
					<view @click="upload(2)" v-if="imageTwo==''" class="img">
						<image src="/static/icon/photo.png" />
						<text>反面照片</text>
					</view>
					<xzw-imgcache :src="imageTwo" v-if="imageTwo!==''" class="img img2 img-cache" @click="upload(2)" mode="aspectFill"/>
				</view>
			</view>
			<view class="bottom"><image src="/static/icon/danger.png" />图片上传最多不超过2M，保证拍摄的证件完整，清晰</view>
			<view class="button" @click="submit()" :class="{gray:status==2}">{{status==2?'审核通过':'提交'}}</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_realname: '',
				user_idcard: '',
				phone:'',
				address:'',
				imageOne: '',
				imageTwo: '',
				show:false,
				status:''//2已通过
			};
		},
		methods: {
			checkInput(e){
				let val = e.target.value.replace(/(^\s*)|(\s*$)/g, "")
				if (!val) {
					this.user_idcard = '';
					return
				}
				var reg = /[^\dXx]/g
				val = val.replace(reg, "")
				this.$nextTick(() => {
					this.user_idcard = val;
				})
			},
			getList() {
				this.$get('index.php?ctl=User_Baitiao&met=info&typ=json')
				.then(res => {
					this.show=true
					if(res.data.info.status){
						this.user_realname = res.data.info.username
						this.user_idcard = res.data.info.usernumber
						this.phone = res.data.info.usermobile
						this.address = res.data.info.useraddress
						this.imageOne = res.data.info.usericcardzhengpic
						this.imageTwo = res.data.info.useridcardfanpic
						this.status=res.data.info.status
					}
				})
			},
			upload(e) {
				if(this.status!=2){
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
									if(e==1){
										this.imageOne = JSON.parse(suc.data).data.url
									}else{
										this.imageTwo = JSON.parse(suc.data).data.url
									}
								}
							})
						}
					})
				}
			},
			submit() {
				if(this.status==2){
					return
				}else if (!(/^[\u4e00-\u9fa5]+$/gi.test(this.user_realname)) || this.user_realname.length < 2) {
					this.toast('请输入真实姓名')
				} else if (!this.checkCard(this.user_idcard)) {
					this.toast('身份证号码不正确')
				} else if(!this.checkPhone(this.phone)){
					this.toast('手机号不正确')
				}else if(this.address==''){
					this.toast('请输入联系地址')
				}else if(this.address.length<6){
					this.toast('联系地址不能少于6个字')
				}else if (this.imageOne == '' || this.imageTwo == '') {
					this.toast('请上传身份证照片')
				}else {
					this.$post('index.php?ctl=User_Baitiao&met=editinfo&typ=json', {
						username: this.user_realname,
						usermobile: this.phone,
						useraddress: this.address,
						usernumber: this.user_idcard,
						usericcardzhengpic: this.imageOne,
						useridcardfanpic: this.imageTwo
					}).then(res => {
						if (res.status == 200) {
							this.toast(res.msg)
							this.jump('/note/info')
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
				border-bottom: 1upx solid #D8D8D8;
				input {
					width: 500upx;
					font-size: 28upx;
				}
				text {
					width: 152upx;
				}
			}
			view:last-child {
				border-bottom: none;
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
		.tip{
			color: $mainColor;
			font-size: 28upx;
			margin: 20upx 20upx 0;
		}
		.button {
			width: 710upx;
			height: 76upx;
			background: #fa0;
			border-radius: 43upx;
			margin:200upx auto;
			color: #fff;
			line-height: 76upx;
			text-align: center;
			font-size: 28upx;
			&.gray{
				background: #aaa;
			}
		}
	}
</style>
