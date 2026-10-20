<template>
	<view class="container">
		<view class="topBox" v-if="show">
			<view class="leftBox" @click="$refs.personPopup.open()">
				<image :src="list.head" class="header" mode="aspectFill" />
				<view class="info">
					<view class="name">{{list.name}}</view>
					<view>{{on_online}}观看</view>
				</view>
				<view class="button" @click.stop="focus" v-if="list.is_follow==0"><image src="/static/icon/heart4.png" class="right" />关注</view>
				<view class="button" @click.stop="focus" v-if="list.is_follow==1">取消关注</view>
			</view>
			<uni-icons type="closeempty" color="#fff" class="closeIcon" @click="goUrl()" size="30"/>
		</view>
		
		<view id="videoBox" :class="videoShow==1?'success':videoShow==2?'fail':''"></view>
		

		<scroll-view class="msgBox" scroll-y :scroll-into-view="scrollToView" scroll-with-animation="true">
			<view class="content" v-for="(item,index) in msgList" :key="index" :id="'msg'+index">
				<image :src="item.client_header||header" class="header" mode="aspectFill" v-if="item.type=='login'"/>
				<image :src="item.from_client_header||header" class="header" mode="aspectFill" v-if="item.type!=='login'"/>
				<text class="name" >{{item.type=='login'?item.client_name:item.from_client_name}}<text class="center">{{item.type=='say'?':':''}}</text></text>
				<text v-if="item.type=='login'" class="cont">加入了直播间</text>
				<text v-if="item.type=='logout'" class="cont">离开了直播间</text>
				<text v-if="item.type=='say'" class="cont">{{item.content}}</text>
			</view>
		</scroll-view>
		<!-- 底部栏 -->
		<view class="bottomLine bottomFixed" v-if="!inputShow">
			<view class="left" @click="inputShow=true">
				<image src="/static/icon/message2.png"/>
			</view>
			<view class="right" >
				<view class="goodIcon" @click="$refs.goodsPopup.open()" v-if="goods.length>0">
					<image src="/static/icon/good4.png" />
					<view>{{goods.length}}</view>
				</view>
			</view>
		</view>
		<view class="bottomLine2 bottomFixed" v-if="inputShow">
			<input type="text" v-model="text" placeholder="跟主播聊点什么吧" @confirm="send" focus="inputShow" maxlength="40">
			<view @click="send">发送</view>
		</view>
		<!-- 商品弹窗 -->
		<uni-popup ref="goodsPopup" type="bottom">
			<view class="goodsPopup">
				<view class="title">全部商品<text>{{goods.length}}</text>
					<uni-icons type="closeempty" color="#999" @click="$refs.goodsPopup.close()"/>
				</view>
				<scroll-view scroll-y class="goodBox">
					<view class="content" v-for="(item,index) in goods" :key="index" @click="jump('/goods/detail?product_id='+item.product_id)">
						<view class="left">
							<xzw-imgcache :src="toImgSize(item.product_image,300)" mode="aspectFill" />
							<view>{{goods.length-index}}</view>
						</view>
						<view class="right">
							<view class="name">{{item.product_name}}</view>
							<view class="center">
								<view>直播中</view>
							</view>
							<view class="bottom">
								<text>¥{{item.product_unit_price}}</text><text>¥{{item.product_unit_price}}</text>
								<view>马上抢</view>
							</view>
						</view>
					</view>
				</scroll-view>
			</view>
		</uni-popup>
		<!-- 主播弹窗 -->
		<uni-popup ref="personPopup" type="bottom">
			<view class="personPopup">
				<image :src="list.head" class="header" mode="aspectFill" />
				<view class="name">{{list.name}}</view>
				<view class="likeBox" @click="focus" v-if="list.is_follow==0"><image src="/static/icon/heart4.png" class="right" />关注</view>
				<view class="likeBox likeBox2" @click="focus" v-if="list.is_follow==1">取消关注</view>
				<view class="centerBox">
					<view class="item">
						<view>{{list.fensi_num}}</view>
						<view>粉丝数</view>
					</view>
					<image src="/static/icon/background6.png" />
				</view>
				<view class="bottomBox" @click="jump('/store/store?store_id='+goods[0].store_id)">逛店铺</view>
			</view>
		</uni-popup>
		<uni-popup ref="centerPopup" type="center" :maskClick="false">
			<view class="centerPopup">
				<view>当前系统环境下不支持播放该视频格式</view>
				<view @click="reLaunch('/video/video')">退出直播间</view>
			</view>
		</uni-popup>
		<uni-popup ref="centerPopup2" type="center">
			<view class="centerPopup">
				<view>主播已下线</view>
				<view @click="reLaunch('/video/video')">退出直播间</view>
			</view>
		</uni-popup>
		<view class="mask" @click="inputShow=false" v-show="inputShow"></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				header:'',
				storeId: '',
				roomId: '',
				sysRoomId: '',
				goods: [],
				inputShow: false,
				text: '',
				list: [],
				player: null,
				mp4: '',
				jpg: '',
				show: false,
				node_site_url:'',
				on_online:1,
				msgList:[],
				scrollToView:'',
				videoShow:0,
				type:1
			};
		},
		methods: {
			goUrl() {
				if(this.type==1){
					this.goback()
				}else{
					this.reLaunch('/index/index')
				}
			},
			send() {
				if(this.text!==''){
					var send_data={
						type:'say',
						to_client_id:"all",
						to_client_name:"所有人",
						content:this.text.replace(/"/g,'\\"').replace(/\n/g, '\\n').replace(/\r/g, '\\r')
					}
					uni.sendSocketMessage({
						data:JSON.stringify(send_data)
					})
					this.text = ''
					this.inputShow=false
				}
			},
			focus() {
				if (this.$state.hasLogin) {
					this.$get('index.php?ctl=Zhibo&met=guanzhu2&typ=json', {
						storeId: this.storeId,
						roomId: this.roomId,
						sysRoomId: this.sysRoomId
					}).then(res => {
						this.list.is_follow = res
					})
				} else {
					this.toast('请登录')
					setTimeout(()=>{
						this.jump('/index/login')
					},2000)
				}
			},
			getGoods() {
				this.$get('index.php?ctl=Zhibo&met=getRoomPro&typ=json', {
					storeId: this.storeId,
					roomId: this.roomId,
					sysRoomId: this.sysRoomId
				}).then(res => {
					for (let i in res.data) {
						this.goods.push(res.data[i]);
					}
				})
			},
			getConfig() {
				if(this.$state.hasLogin){
					var client_header=this.$state.userInfo.user_avator
					var client_name=this.$state.userInfo.user_nickname
				}else{
					var client_header='/static/icon/header.png'
					var client_name="游客"
				}
				var login_data={
					type:'login',
					client_name:client_name,
					room_id:this.sysRoomId+this.storeId+this.roomId,
					client_header:client_header
				}
				uni.connectSocket({
					url: this.baseWs, 
					complete: (res)=> {
						console.log('WebSocket创建成功！');
					}
				})	
				uni.onSocketOpen(()=>{
					console.log('WebSocket连接已打开！');
					uni.sendSocketMessage({
						data:JSON.stringify(login_data)
					})
				})
				uni.onSocketClose(()=>{
					console.log('WebSocket连接已关闭！');
				})
				uni.onSocketError(()=>{
					console.log('WebSocket连接打开失败');
				})
				uni.onSocketMessage((res)=>{
					var message=JSON.parse(res.data)
					if(message.type=="ping"){
						uni.sendSocketMessage({
							data: "pong"
						})
					}
					if(message.type=="login"){
						this.on_online++
						if(this.on_online<1){
							this.on_online=1
						}
						this.msgList.push(message)
					}
					if(message.type=="logout"){
						this.on_online--
						if(this.on_online<1){
							this.on_online=1
						}
						this.msgList.push(message)
					}
					if(message.type=="zbout"){
						this.$refs.centerPopup2.open()
					}
					if(message.type=="zbin"){
						this.toast('主播已上线!')
						this.$refs.centerPopup.close()
						this.$refs.centerPopup2.close()
						this.getVideo()
					}
					if(message.type=="say"){
						this.msgList.push(message)
					}
					var index=this.msgList.length-1
					this.$nextTick(function() {
						this.scrollToView = 'msg' + index
					});
				})
			},
			getVideo() {
				this.$get('index.php?ctl=Zhibo&met=sdkInt2&typ=json', {
					storeId: this.storeId,
					roomId: this.roomId,
					sysRoomId: this.sysRoomId
				}).then(res => {
					this.list = res.data
					if(this.list.name){
						this.list.name = this.list.name.toString().slice(0, 5)
					}
					if(this.list.play_url==''){
						this.$refs.centerPopup.open()
					}else{
						this.playVideo()
						this.on_online=this.list.on_online?this.list.on_online:1
						this.show = true
					}
					// #ifdef H5
					var info={
						title:this.baseName,
						desc:this.list.activity_desc||this.baseDesc,
						link:this.localUrl+'/pages/video/play?type=2&storeId='+this.storeId+'&roomId='+this.roomId+'&sysRoomId='+this.sysRoomId,
						imgUrl:this.staticPath+'/static/icon/app_logo2.png'
					}
					this.wechatShare(info)
					// #endif
				})
			},
			playVideo() {
				var that=this
				this.mp4=this.list.play_url
				this.jpg=this.list.cover
				if (this.mp4.indexOf('.mp4') >-1) {
					var player =  new TcPlayer('videoBox', {
					    "mp4": this.mp4,
					    "autoplay" : true,
					    "poster" : this.jpg,
						"listener":function(res){
							setTimeout(()=>{
								if(res.type=="error"){
									if(res.detail.reason=='MEDIA_ERR_SRC_NOT_SUPPORTED'){
										that.$refs.centerPopup.open()
									}
									that.videoShow=2
								}else{
									that.videoShow=1
								}
							},1000)
						}
					});
				} else if(this.mp4.indexOf('.m3u8') >-1){
					var player =  new TcPlayer('videoBox', {
					    "m3u8": this.mp4,
					    "autoplay" : true,
					    "poster" : this.jpg,
						"listener":function(res){
							setTimeout(()=>{
								if(res.type=="error"){
									if(res.detail.reason=='MEDIA_ERR_SRC_NOT_SUPPORTED'){
										that.$refs.centerPopup.open()
									}
									that.videoShow=2
								}else{
									that.videoShow=1
								}
							},1000)
						}
					});
				}else{
					
				}
			}
		},
		onUnload() {
			uni.closeSocket()
		},
		onLoad(e) {
			this.ifParam(e)
			var weixin = document.createElement('script');
			weixin.type = 'text/javascript';
			weixin.src = 'https://web.sdk.qcloud.com/player/tcplayerlite/release/v2.4.1/TcPlayer-2.4.1.js';
			document.body.appendChild(weixin);
			this.header=this.staticPath+'/static/icon/header2.png'
			this.storeId = e.storeId
			this.roomId = e.roomId
			this.sysRoomId = e.sysRoomId
			if(e.mp4){
				this.mp4 = e.mp4
			}
			if(e.jpg){
				this.jpg = e.jpg
			}
			if(e.type){
				this.type=e.type
			}
			if (e.invite) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.invite
					})
				}
			} 
			this.getVideo()
			this.getGoods()
			this.getConfig()
		}
	}
</script>

<style lang="scss">
	.container {
		background-color: rgba(0, 0, 0, 8);
		height: 100vh;
		#videoBox{
			width: 750upx;
			height: 100%;
			opacity: 1;
			::v-deep .vcp-error-tips{
				width: 600upx;
				top:40%;
				left: 75upx;
			}
		}
		::v-deep .vcp-controls-panel{
			height: 60upx;
			position: fixed;
			bottom: 0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			opacity: 0;
			width: 750upx;
		}
		::v-deep .vcp-playtoggle{
			transform: scale(0.8);
			background-repeat: no-repeat;
			width: 50upx;
		}
		::v-deep .vcp-timeline{
			display: flex;
			align-items: center;
			height: 12upx;
			top: -8upx;
			z-index: 1999;
		}
		::v-deep .vcp-timelabel{
			transform: scale(0.8);
			background-repeat: no-repeat;
		}
		::v-deep .vcp-slider{
			height: 6upx !important;
			margin-top: 0 !important;
		}
		::v-deep .vcp-slider .vcp-slider-thumb{
			height: 18upx !important;
			width: 18upx !important;
			top: -8upx !important;
			margin-left: 0 !important;
		}
		::v-deep .vcp-slider .vcp-slider-thumb:hover{
			margin-left: 0 !important;
		}
		::v-deep .vcp-volume{
			display: none;
		}
		::v-deep .vcp-fullscreen-toggle{
			transform: scale(0.6);
			background-repeat: no-repeat;
			margin: 0 -16upx 0 0;
		}
		::v-deep  .vcp-error-tips{
			display: none !important;
		}
		#videoBox.success{
			opacity: 1;
		}
		#videoBox.success .vcp-controls-panel{
			opacity: 1;
		}
		#videoBox.fail{
			opacity: 1;
		}
		#videoBox.fail .vcp-controls-panel{
			display: none;
		}
		
		.topBox {
			width: 100%;
			position: fixed;
			z-index: 100;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			padding: 42upx 42upx 0 34upx;
			box-sizing: border-box;
			display: flex;
			justify-content: space-between;
			align-items: center;
			.leftBox {
				height: 92upx;
				padding: 0 20upx;
				display: flex;
				align-items: center;
				background-color: rgba(0,0,0,0.2);
				border-radius: 38upx;
				.header {
					width: 62upx;
					height: 62upx;
					border-radius: 50%;
				}

				.info {
					color: #fff;
					margin: 0 30upx 0 12upx;
					font-size: 20upx;

					view:nth-child(1) {
						font-size: 24upx;
						;
						font-weight: bold;
					}
				}
				.button {
					display: flex;
					align-items: center;
					justify-content: center;
					color: #fff;
					padding: 0 14upx;
					font-size: 26upx;
					height: 50upx;
					background: linear-gradient(270deg, $mainColor 0%, $lightColor 100%);
					border-radius: 30upx;
					image {
						margin: 0 3upx 0 0;
						width: 26upx;
						height: 22upx;
					}
				}
			}
		}
		.msgBox{
			width: 450upx;
			max-height: 350upx;
			padding: 10upx 0;
			height: auto;
			position: fixed;
			bottom: 160upx;
			left:calc(50% - 130upx);
			z-index: 110;
			transform: translateX(-50%);
			.content{
				width: fit-content;
				padding: 4upx 10upx;
				box-sizing: border-box;
				flex-wrap: wrap;
				font-size: 28upx;
				background-color: rgba(0,0,0,0.3);
				border-radius: 20upx;
				color: #fff;
				margin: 0 0 10upx;
				display: flex;
				align-items: center;
				flex-wrap: wrap;
				image{
					display: inline-block;
					vertical-align: middle;
					width: 40upx;
					height: 40upx;
					border-radius: 50%;
					margin: 0 10upx 0 0;
					background-color: #333333;
				}
				.name{
					color: #4ceeff;
					display: inline-block;
					.center{
						width: 15upx;
						display: inline-block;
					}
				}
				.cont{
					display: inline-block;
					word-wrap:break-word;
				}
			}
		}

		.bottomLine {
			z-index: 200;
			display: flex;
			align-items: center;
			justify-content: space-between;
			position: fixed;
			bottom: 75upx;
			width:750upx;
			.left{
				background-color: rgba(0,0,0,0.3);
				height: 60upx;
				width: 60upx;
				border-radius: 50%;
				margin: 0 0 0 20upx;
				display: flex;
				align-items: center;
				justify-content: center;
				image{
					height: 40upx;
					width: 40upx;
				}
			}
			.right {
				display: flex;
				align-items: center;
				margin: 0 20upx 0 0;
				.goodIcon{
					position: relative;
					height: 70upx;
					width: 70upx;
					image{
						height: 70upx;
						width: 70upx;
					}
					view{
						position: absolute;
						top:36upx;
						left: 50%;
						transform: translateX(-50%);
						color: #fff;
						font-size: 24upx;
					}
				}
				.closeIcon{
					background-color: rgba(0,0,0,0.3);
					height: 60upx;
					width: 60upx;
					border-radius: 50%;
					margin: 0 0 0 30upx;
					display: flex;
					align-items: center;
					justify-content: center;
					image{
						height: 30upx;
						width: 30upx;
					}
				}
			}
		}

		.bottomLine2 {
			width: 750upx;
			height: 80upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			position: fixed;
			z-index: 200;
			bottom: 0;
			background-color: #fff;
			padding: 0 0 0upx;
			input {
				padding: 0 0 0 20upx;
				font-size: 28upx;
				height: 64upx;
				width: 570upx;
			}

			view {
				display: flex;
				align-items: center;
				justify-content: center;
				width: 130upx;
				height: 80upx;
				background-color: $mainColor;
				color: #fff;
				font-size: 28upx;
			}
		}

		.goodsPopup {
			height: 834upx;
			background-color: #FFFFFF;
			border-radius: 20upx 20upx 0 0;
			width: 750upx;
			margin: 0 auto;
			.title {
				font-size: 30upx;
				text-align: center;
				position: relative;
				height: 96upx;
				line-height: 96upx;
				font-weight: bold;
				border-bottom: 1upx solid #eee;
				text {
					margin: 0 0 0 10upx;
				}
				.uni-icons {
					position: absolute;
					right: 36upx;
					top: 0;
				}
			}
			.goodBox {
				height: 734upx;
				.content {
					padding: 20upx 32upx;
					display: flex;
					.left {
						position: relative;
						image {
							width: 218upx;
							height: 218upx;
							border-radius: 10upx;
						}
						view {
							top: 0;
							position: absolute;
							width: 60upx;
							height: 34upx;
							display: flex;
							align-items: center;
							justify-content: center;
							background: rgba(0, 0, 0, .5);
							border-radius: 10upx 0 10upx 0;
							font-size: 20upx;
							color: #fff;
						}
					}

					.right {
						margin: 0 0 0 30upx;
						height: 218upx;
						width: 100%;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						padding: 10upx 0;
						box-sizing: border-box;
						.name {
							font-size: 30upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}

						.center {
							margin: 10upx 0 0 0;
							display: flex;
							view {
								padding: 0 12upx;
								height: 30upx;
								border: 1upx solid $mainColor;
								font-size: 20upx;
								border-radius: 6upx;
								color: $mainColor;
								display: flex;
								align-items: center;
								justify-content: center;
							}
						}

						.bottom {
							color: $redColor;
							position: relative;

							text:nth-child(1) {
								font-size: 28upx;
								margin: 0 10upx 0 0;
							}
							text:nth-child(2) {
								font-size: 20upx;
								color: #999999;
								text-decoration: line-through;
							}
							view {
								font-size: 24upx;
								position: absolute;
								right: 0;
								top: 0;
								background-color: $mainColor;
								color: #fff;
								height: 48upx;
								width: 122upx;
								border-radius: 29upx;
								display: flex;
								align-items: center;
								justify-content: center;
							}
						}
					}
				}
			}
		}
		.mask {
			z-index: 120;
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			background-color: rgba(0, 0, 0, 0);
			touch-action: none;
		}

		.personPopup {
			background-color: #fff;
			height: 440upx;
			text-align: center;
			border-radius: 20upx 20upx 0 0;
			width: 750upx;
			margin: 0 auto;
			.header {
				height: 150upx;
				width: 150upx;
				border-radius: 50%;
				margin: -76upx 0 0 0;
			}

			.name {
				font-size: 28upx;
			}

			.likeBox {
				padding: 0 8upx;
				margin: 8upx auto 24upx;
				display: flex;
				align-items: center;
				justify-content: center;
				color: #fff;
				font-size: 26upx;
				width: 110upx;
				height: 50upx;
				background: linear-gradient(270deg, $mainColor 0%,$lightColor 100%);
				border-radius: 31upx;
				image {
					margin: 0 5upx 0 0;
					width: 26upx;
					height: 22upx;
				}
			}
			.likeBox2{
				width: 130upx;
			}

			.centerBox {
				height: 98upx;
				width: 630upx;
				margin: 0 auto;
				display: flex;
				justify-content: space-around;
				align-items: center;
				position: relative;

				image {
					height: 98upx;
					width: 630upx;
					position: absolute;
				}

				.item {
					z-index: 10;
					position: absolute;
					line-height: 25upx;
					height: 50upx;
					width: 33%;
					text-align: center;
					font-size: 26upx;

					view:last-child {
						margin: 10upx 0 0 0;
						color: #999999;
						font-size: 20upx;
					}
				}
			}
			.bottomBox {
				border-top: 1upx solid #ddd;
				position: fixed;
				bottom: 0;
				width: 750upx;
				height: 102upx;
				line-height: 102upx;
				font-size: 28upx;
				text-align: center;
			}
		}

		.centerPopup {
			background-color: #fff;
			width: 538upx;
			font-size: 32upx;
			text-align: center;
			border-radius: 30upx;
			padding: 60upx 0 0;
			box-sizing: border-box;
			view:first-child{
				padding: 0 60upx;
			}
			view:last-child {
				margin: 90upx 0 0 0;
				border-top: 1upx solid #eee;
				color: $mainColor;
				height: 100upx;
				line-height: 100upx;
			}
		}
	}
</style>
