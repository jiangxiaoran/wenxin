<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="推广二维码" backgroundColor="#FF3123" color="#fff" :backgroundImg="share_hearder"/>
		<!-- #endif -->
		<view class="background" :style="{backgroundImage:'url(' + share_hearder + ')'}"></view>
		<view class="main" v-if="show">
			<swiper class="swiperOut" @change="swiperChange" duration="600" circular :indicator-dots="false" :autoplay="false" previous-margin="41px" next-margin="41px" v-if="swiperList.length>0">
				<swiper-item v-for="(item ,index) in swiperList" :key="index">
					<view class="swiperIn" :class="{active:active==index}" :style="{backgroundImage:'url(' + item.bg + ')'}">
						<view class="name">
							<image :src="userInfo.user_avator" mode="aspectFill"/>
							<text>{{userInfo.user_nickname}}</text>
						</view>
						<view class="tip1">分享二维码</view>
						<view class="tip2">成功邀请粉丝注册商城</view>
						<view class="code">
							<image :src="qrcodeSrc"/>
						</view>
						<view class="tip3">长按图片保存到手机</view>
					</view>
				</swiper-item>
			</swiper>
			<view class="createButton text_center" @click="createClick()">生成推广码</view>
		</view>
		<xzw-poster v-if="showPoster" :board="base" isRenderImage @success="successPoster($event)" class="poster"/>
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<view class="posterImg">
					<image :src="activeImg"/>
				</view>
				<view class="bottom">
					<!-- #ifdef MP-WEIXIN -->
					<button class="shareBtn" open-type="share">分享</button>
					<!-- #endif -->
					<!-- #ifndef MP-WEIXIN -->
					<view class="shareBtn" @click="sharePhoto">分享</view>
					<!-- #endif -->
					<view class="shareBtn" @click="savePhoto">保存到相册</view>
				</view>
				<image class="close" @click="$refs.centerPopup.close()" src="/static/icon/close4.png">
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				active:0,
				swiperList:[],
				qrcodeSrc: '',
				img1:'',
				img2:'',
				img3:'',
				activeImg:'',
				showPoster: false,
				show:false,
				share_hearder:'',
				userInfo:{},
				base: {
					width: '586rpx',
					height: '924rpx',
					background: '#fff',
					views: [{
							type: 'image',
							url: '背景',
							css: {
								left: '0',
								top: '0',
								width: '586rpx',
								height: '924rpx'
							}
						},
						{
							type: 'image',
							url: '头像',
							mode:"aspectFill",
							css: {
								left: '190rpx',
								top: '180rpx',
								width: '62rpx',
								height: '62rpx',
								radius: '50%'
							}
						},
						{
							type: 'text',
							text: '名字',
							css: {
								left: '274rpx',
								top: '180rpx',
								fontSize: '28rpx',
								color: '#fff',
								width:'200rpx',
								maxLines:1,
								lineHeight:'62rpx'
							}
						},
						{
							type: 'text',
							text: '分享二维码',
							css: {
								width: '586rpx',
								top: '290rpx',
								left:'0rpx',
								fontSize: '28rpx',
								color: '#fff',
								textAlign: 'center'
							}
						},
						{
							type: 'text',
							text: '成功邀请粉丝注册商城',
							css: {
								width: '586rpx',
								top: '330rpx',
								left:'0rpx',
								fontSize: '28rpx',
								color: '#fff',
								textAlign: 'center'
							}
						},
						{
							type: 'image',
							url: '二维码',
							css: {
								left: '193rpx',
								top: '420rpx',
								width: '200rpx',
								height: '200rpx'
							}
						},
						{
							type: 'text',
							text: '长按图片保存到手机',
							css: {
								width: '586rpx',
								top: '654rpx',
								left:'0rpx',
								fontSize: '20rpx',
								color: '#fff',
								textAlign: 'center'
							}
						}
					]
				}
			};
		},
		methods: {
			getSwiper(){
				for(var i=1;i<=3;i++){
					var obj={
						bg: this.staticPath + '/static/icon/code_bg' + i + '.png'
					}
					this.swiperList.push(obj)
				}
				this.make()
			},
			make() {
				this.userInfo=this.$state.userInfo
				var url=this.localUrl+'/pages/index/index?invite='+this.userInfo.user_id
				this.$post('index.php?ctl=Distribution_User&met=invite_s&typ=json',{
					url:url
				}).then(res => {
					this.qrcodeSrc=res.data.invite_info.qrcode
					this.show=true
				})
				return
				//小程序太阳码
				// #ifdef MP-WEIXIN
				this.$post('index.php?ctl=Distribution_User&met=invite_wap&typ=json',{
					url:url,
					invite:this.userInfo.user_id
				}).then(res => {
					this.qrcodeSrc=res.data.invite_info.qrcode
					this.show=true
				})
				// #endif
			},
			swiperChange(e){
				this.active = e.detail.current;
			},
			createClick() {
				if(this.active==0){
					if(this.img1==''){
						this.createPoster(1)
					}else{
						this.activeImg=this.img1
						this.$refs.centerPopup.open()
					}
				}else if(this.active==1){
					if(this.img2==''){
						this.createPoster(2)
					}else{
						this.activeImg=this.img2
						this.$refs.centerPopup.open()
					}
				}else{
					if(this.img3==''){
						this.createPoster(3)
					}else{
						this.activeImg=this.img3
						this.$refs.centerPopup.open()
					}
				}
			},
			createPoster(e){
				uni.showLoading({
					title: '海报生成中..',
					mask:true
				});
				this.base.views[0].url = this.staticPath + '/static/icon/code_bg' + e + '.png'
				this.base.views[1].url = this.userInfo.user_avator
				this.base.views[2].text = this.userInfo.user_nickname
				this.base.views[5].url = this.qrcodeSrc
				this.showPoster = true
			},
			successPoster(e) {
				uni.hideLoading()
				if(this.active==0){
					this.img1=e
				}else if(this.active==1){
					this.img2=e
				}else{
					this.img3=e
				}
				this.activeImg=e
				this.showPoster = false
				this.$refs.centerPopup.open()
			},
			sharePhoto() {
				//#ifdef H5
				this.toast('长按图片发送给好友')
				//#endif
				// #ifdef APP-PLUS
				uni.share({
				    provider: "weixin",
				    scene: "WXSceneSession",
				    type: 2,
				    imageUrl: this.activeImg,
				    success: function (res) {
				        console.log(res);
				    },
				    fail: function (err) {
				        console.log(err);
				    }
				});
				// #endif
			},
			savePhoto() {
				var that=this
				//#ifdef H5
				this.toast('长按图片保存到相册')
				//#endif
				// #ifndef H5
				uni.saveImageToPhotosAlbum({
				    filePath: this.activeImg,
				    success: function (res) {
						that.toast('保存成功,分享给好友吧')
				    }
				});
				// #endif
			}
		},
		// #ifdef MP-WEIXIN
		 onShareAppMessage(res) {
			return {
			  title: this.baseName,
			  path: '/pages/index/index?invite='+this.userInfo.user_id,
			  imageUrl:this.staticPath+'/static/icon/app_logo.png'
			}
		 },
		 onShareTimeline(res) {
			return {
			  title: this.baseName,
			  path: '/pages/index/index?invite='+this.userInfo.user_id,
			  imageUrl:this.staticPath+'/static/icon/app_logo.png'
			}
		 },
		 // #endif
		onLoad() {
			if(this.$state.hasLogin){
				// #ifndef MP-WEIXIN
				this.share_hearder=this.staticPath + '/static/vip/share_header.png'
				// #endif
				
				this.getSwiper()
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
		padding: 40upx 0 20upx 0;
		.background{
			position: absolute;
			top: 0;
			width: 100%;
			left: 0;
			height: 460upx;
			background-repeat: no-repeat;
			background-size: 100% auto;
			z-index: -1;
			background-color: #FF3123;
			border-radius: 0 0 60% 60% / 0 0 10% 10%;
		}
		.swiperOut{
			width: 750upx;
			height: 980upx;
			.swiperIn{
				margin: 0 auto;
				height: 924upx;
				width: 586upx;
				text-align: center;
				background-size: 100% 100%;
				background-repeat: no-repeat;
				transform: scale(0.92);
				transition: 0.5s;
				text-align: center;
				color: #FCF2F2;
				padding: 194upx 0 0 0;
				box-sizing: border-box;
				.name{
					display: flex;
					align-items: center;
					justify-content: center;
					margin: 0 0 36upx;
					image{
						width: 62upx;
						height: 62upx;
						margin: 0 24upx 0 0;
						border-radius: 50%;
					}
					text{
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						font-size: 28upx;
						max-width: 200upx;
					}
				}
				.tip1{
					font-size: 28upx;
				}
				.tip2{
					font-size: 28upx;
				}
				.code{
					margin: 46upx auto 32upx;
					height: 200upx;
					width: 200upx;
					image{
						height: 200upx;
						width: 200upx;
					}
				}
				.tip3{
					font-size: 22upx;
					transform: scale(0.8);
				}
			}
			.active{
				transform: scale(1);
			}
		}
		.createButton{
			background-color: #FF3123;
			color: #fff;
			margin: 0 30upx;
			height: 92upx;
			font-size: 28upx;
			border-radius: 44upx;
		}
		.poster{
			position: absolute;
			left:-1000upx;
			top:-1000upx;
			z-index: -10;
		}
		.centerPopup {
			text-align: center;
			.posterImg {
				width: 750upx;
				height: 924upx;
				text-align: center;
				image {
					width: 586upx;
					height: 924upx;
				}
			}

			.bottom {
				display: flex;
				align-items: center;
				justify-content: space-between;
				margin: 30upx auto;
				width: 586upx;
				.shareBtn {
					width: 272upx;
					height: 74upx;
					font-size: 32upx;
					background-color: #fff;
					border-radius: 37upx;
					text-align: center;
					line-height: 74upx;
				}
				.shareBtn:last-child {
					color: #fff;
					background-color: #FF3123;
				}
			}
			.close {
				width: 62upx;
				height: 62upx;
			}
		}
	}
</style>
