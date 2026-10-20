<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<view class="headerBox text_center">
			<uni-icons size="24" color="#fff" type="back" @click="goback()"/>
			<view>店铺详情</view>
		</view>
		<view class="topBox" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100%'}" v-if="info.mobile_store_banner">
			<view class="first"></view>
		</view>
		<!-- #endif -->
		<view class="topBox2" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100%'}" v-if="info.mobile_store_banner">
			<view class="first"></view>
			<view class="second"></view>
		</view>
		
		<view class="main">
			<view class='shopInfo'>
				<view class='left'>
					<image :src="base.store_logo" mode="aspectFill"/>
					<view class='content'>
						<view class='shopName'>{{base.store_name}}</view>
						<view class="number">{{analytics.store_favorite_num}}人关注</view>
					</view>
				</view>
				<view class='right' @click="collect()" v-if="analytics.store_collect==0&type==1">
					<image src="/static/icon/heart3.png" />
					<text>关注</text>
				</view>
				<view class='right' @click="$refs.centerPopup.show()" v-if="analytics.store_collect==1&type==1">
					<text>已关注</text>
				</view>
			</view>
			<view class="resultBox">
				<view class="sub"><text class="one">店铺星级</text> <uni-rate size="12" disabled margin="1" :value="store_result" max='5' color="#ddd" :activeColor="$mainColor"/></view>
				<view class="sub"><text class="one">用户评价</text> {{store_deliverycredit}}<text class="two">{{store_deliverycredit>3.9?'高':'中'}}</text></view>
				<view class="sub"><text class="one">物流履约</text> {{store_desccredit}}<text class="two">{{store_desccredit>3.9?'高':'中'}}</text></view>
				<view class="sub"><text class="one">售后服务</text> {{store_servicecredit}} <text class="two">{{store_servicecredit>3.9?'高':'中'}}</text></view>
			</view>
			<view class="otherBox">
				<view @click="previewImage(company.business_license_electronic)" class="item"><text>营业执照</text><image mode="aspectFill" :src="company.business_license_electronic"/></view>
				<view @click="openCode()" class="item" v-if="type==1"><text>店铺二维码</text><image src="/static/icon/code.png" class="code"/></view>
				<view @click="callPhone(info.store_tel)" class="item"><text>商家电话</text><text>{{info.store_tel}}</text><image src="/static/icon/phone2.png" class="code"/></view>
			</view>
			
			<view class="otherBox">
				<view class="item desc"><text>店铺简介</text><view v-html="base.store_description||'暂无店铺简介~'"></view></view>
				<view class="item"><text>开店时间</text><text>{{info.store_workingtime}}</text></view>
			</view>
			
			<view class="otherBox bottom" @click="jump('/store/goodSearch?store_id='+store_id+'&type='+type)">去看看全部商品<uni-icons type="forward" :color="$mainColor" size="16"/></view>
		</view>
		
		<uni-popup ref="codePopup" type="center">
			<view class="codePopup">
				<image :src="qrcodeSrc"/>
				<!-- #ifdef H5 -->
				<view class="tip">长按图片分享给好友</view>
				<!-- #endif -->
				<!-- #ifndef H5 -->
				<view class="bottom">
					<!-- #ifdef MP-WEIXIN -->
					<button class="shareBtn" open-type="share">分享</button>
					<!-- #endif -->
					<!-- #ifdef APP-PLUS -->
					<view class="shareBtn" @click="sharePhoto">分享</view>
					<!-- #endif -->
					<view class="shareBtn" @click="savePhoto">保存</view>
				</view>
				<!-- #endif -->
			</view>
		</uni-popup>
		<xzw-centerPopup ref="centerPopup" title="确定取消关注?" @confirmClick="confirmClick"/>
		<xzw-fastJump ref="topPopup"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				type:1,//1普通店铺2供应商店铺
				store_id:'',
				company:[],
				analytics:[],
				base:[],
				info:[],
				store_result:5,
				store_deliverycredit:5.0,
				store_desccredit:5.0,
				store_servicecredit:5.0,
				shareUrl:'',
				qrcodeSrc:'',//二维码路径
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			 onShareAppMessage(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 onShareTimeline(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 // #endif
			 // #ifdef APP-PLUS
			 sharePhoto() {
			 	uni.share({
			 	    provider: "weixin",
			 	    scene: "WXSceneSession",
			 	    type: 2,
			 	    imageUrl: this.qrcodeSrc,
			 	    success: function (res) {
			 	        console.log(res);
			 	    },
			 	    fail: function (err) {
			 	        console.log(err);
			 	    }
			 	})
			 },
			 // #endif
			 savePhoto() {
			 	var that=this
				// #ifdef APP-PLUS
				uni.saveImageToPhotosAlbum({
				    filePath: that.qrcodeSrc,
				    success: function (res) {
						that.toast('保存成功,分享给好友吧')
				    }
				});
				// #endif
				// #ifdef MP-WEIXIN
				uni.downloadFile({
					url:that.qrcodeSrc,
					success: res => {
						uni.saveImageToPhotosAlbum({
						    filePath: res.tempFilePath,
						    success: function (res) {
								that.toast(res)
						    }
						})
					}
				})
				// #endif
			 },
			 openCode(){
				 if(this.qrcodeSrc==''){
					 this.$post('index.php?ctl=Distribution_User&met=invite_s&typ=json', {
					 	url: this.localUrl+this.shareUrl
					 }).then(res => {
					 	this.qrcodeSrc = res.data.invite_info.qrcode
						this.$refs.codePopup.open()
					 })
				 }else{
					 this.$refs.codePopup.open()
				 }
			 },
			previewImage(imgArr){
				uni.previewImage({
					urls: [imgArr],
					indicator:"number"
				})
			},
			collect() {
				if(this.$state.hasLogin){
					this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=store', {
						store_id: this.store_id
					}).then(res => {
						if(res.status=200){
							this.toast('关注成功')
							this.analytics.store_collect=1
							this.analytics.store_favorite_num++
						}else{
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=store', {
					store_id: this.store_id
				}).then(res => {
					if(res.status=200){
						this.analytics.store_collect=0
						this.analytics.store_favorite_num--
					}else{
						this.toast(res.msg)
					}
				})
			},
			callPhone(item){
				uni.makePhoneCall({
				    phoneNumber: item.toString() 
				});
			},
			getList() {
				this.$post('index.php?ctl=Store&met=info&typ=json', {
					store_id: this.store_id,
					action:"intro"
				}).then(res => {
					this.company=res.data.company
					this.analytics=res.data.analytics
					this.base=res.data.base
					this.info=res.data.info
					this.base.store_logo=this.toImgSize(this.base.store_logo)
					this.base.store_description=this.base.store_description.replace(/<img.*?(?:>|\/>)/gi,'')
					this.store_result=(Number(this.analytics.store_credit.store_deliverycredit.credit)+Number(this.analytics.store_credit.store_desccredit.credit)+Number(this.analytics.store_credit.store_servicecredit.credit))/3
					this.store_deliverycredit=Number(res.data.analytics.store_credit.store_deliverycredit.credit).toFixed(1)
					this.store_desccredit=Number(res.data.analytics.store_credit.store_deliverycredit.credit).toFixed(1)
					this.store_servicecredit=Number(res.data.analytics.store_credit.store_deliverycredit.credit).toFixed(1)
					this.info.mobile_store_banner=this.info.mobile_store_banner==''?this.staticPath+'/static/icon/banner.png':this.info.mobile_store_banner
					// #ifdef H5
					var info={
						title:this.baseName,
						desc:this.base.store_name,
						link:this.localUrl+this.shareUrl,
						imgUrl:this.base.store_logo
					}
					this.wechatShare(info)
					// #endif
				})
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.type=e.type
			if(e.store_id){
				this.store_id=e.store_id
				this.getList()
			}
			if(this.$state.hasLogin){
				this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id+'&invite='+this.$state.userInfo.user_id
			}else{
				this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id
			}
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 0 0 20upx;
		/* #ifndef MP-WEIXIN */
		.topBox {
			z-index: 10;
			position: fixed;
			top:0;
			width: 750upx;
			height: 100upx;
			view{
				position: absolute;
				top: 0;
				left: 0;
				background-color: rgba(0,0,0,0.5);
				width: 100%;
				height: 100upx;
			}
		}
		/* #endif */
		.topBox2{
			z-index: -1;
			position: fixed;
			top:0;
			width: 750upx;
			height: 430upx;
			display: block;
			.first{
				background:linear-gradient(180deg,rgba(0,0,0,.5) 0%,rgba(0,0,0,.5) 100%);
				position: absolute;
				left: 0;
				top:0;
				width: 100%;
				height: 100upx;
			}
			.second{
				background:linear-gradient(180deg,rgba(0,0,0,.5) 0%,rgba(255,255,255,1) 100%);
				top:100upx;
				z-index: 100;
				position: absolute;
				left: 0;
				width: 100%;
				height: 330upx;
			}
		}
		/* #ifndef MP-WEIXIN */
		.headerBox{
			top:var(--status-bar-height);
			z-index: 100;
			position: fixed;
			height: 100upx;
			text-align: center;
			font-size: 32upx;
			width: 750upx;
			color: #fff;
			.uni-icons{
				position: absolute;
				left:10upx;
			}
		}
		/* #endif */
		.main{
			/* #ifndef MP-WEIXIN */
			margin: var(--status-bar-height) 20upx 0;
			padding: 120upx 0 0 0;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			padding: 20upx 0 0 0;
			margin: 0 20upx 0;
			/* #endif */
			.shopInfo{
				background-color: #fff;
				padding: 0 20upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				height: 168upx;
				border-radius: 10upx;
				.left {
					display: flex;
					align-items: center;
					image {
						background-color: #eee;
						width: 82upx;
						height: 82upx;
						margin: 0 30upx 0 0;
						border-radius: 6upx;
					}
					.content {
						font-size: 20upx;
						.shopName {
							font-size: 32upx;
							font-weight: bold;
						}
						.number{
							display: flex;
							align-items: center;
							view{
								height: 32upx;
								background-color: #DDDDDD;
								padding: 0 8upx;
								border-radius: 27upx;
								display: flex;
								align-items: center;
								.uni-rate{
									box-sizing: border-box;
									padding: 8upx 0 0 0;
								}
							}
							text{
								line-height: 32upx;
								height: 32upx;
								margin: 0 0 0 15upx;
							}
						}
					}
				}
				.right {
					width:128upx;
					height:56upx;
					background-color: $mainColor;
					border-radius:28upx;
					color: #fff;
					font-size: 28upx;
					display: flex;
					align-items: center;
					justify-content: center;
					image{
						margin: 0 5upx 3upx 0;
						width: 30upx;
						height: 30upx;
					}
				}
			}
			.resultBox{
				margin: 20upx 0 0 0;
				border-radius: 10upx;
				background-color: #fff;
				padding: 30upx 26upx;
				.sub{
					display: flex;
					align-items: center;
					height: 60upx;
					line-height: 60upx;
					color: $redColor;
					font-size: 24upx;
					.uni-rate{
						margin:  12upx 0 0 0;
					}
					.one{
						width: 140upx;
						color: #999999;
					}
					.two{
						margin: 0 0 0 30upx;
					}
				}
			}
			.otherBox{
				margin: 20upx 0 0 0;
				background-color: #fff;
				border-radius: 10upx;
				.item{
					position: relative;
					display: flex;
					font-size: 24upx;
					align-items: center;
					border-bottom: 1upx solid #eee;
					height: 98upx;
					padding: 0 20upx;
					text:first-child{
						width: 160upx;
						display: inline-block;
						
					}
					text:nth-child(2){
						color: #999999;
					}
					image{
						height: 62upx;
						width: 88upx;
						position: absolute;
						right:20upx;
					}
					.code{
						height: 40upx;
						width: 40upx;
					}
				}
				.item:last-child{
					border: none;
				}
				.desc{
					height: auto;
					min-height: 78upx;
					padding: 10upx 20upx;
					view{
						flex: 1;
					}
				}
			}
			.bottom{
				text-align: center;
				line-height: 100upx;
				color: $mainColor;
				font-size: 30upx;
				height: 100upx;
			}
		}
		.codePopup{
			image{
				width: 400upx;
				height: 400upx;
			}
			/* #ifdef H5 */
			background-color: #fff;
			.tip{
				font-size: 28upx;
				text-align: center;
				height: 60upx;
				line-height: 60upx;
				margin-top: -10upx;
			}
			/* #endif */
			/* #ifndef H5 */
			.bottom {
				display: flex;
				align-items: center;
				justify-content: space-between;
				margin: 20upx auto 0;
				.shareBtn {
					width: 190upx;
					height: 70upx;
					font-size: 32upx;
					background-color: #fff;
					border-radius: 37upx;
					text-align: center;
					line-height: 70upx;
				}
				.shareBtn:last-child {
					color: #fff;
					background-color: $mainColor;
				}
			}
			/* #endif */
		}
	}
</style>
