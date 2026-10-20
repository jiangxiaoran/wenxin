<template>
	<view class="container" :class="showOther =='showOther'||showGif =='showGif'?'up':'down'">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar :title="user_nickname||'聊天'" :backgroundColor="$mainColor" color="#fff" :rightText="user_other_id==10001?'':'举报'" @clickRight="navTo('/user/chatInfo?user_id='+user_other_id)"/>
		<!-- #endif -->
		
		<view class="main">
			<view class="time" v-if="time!==''">{{time}}</view>
			<view class="messageBox" v-for="(item, index) in list" :key="index" v-if="item.message_category<5"> 
				<view class="message" :class="item.message_kind==1 ? 'right' : 'left'">
					<image :src="item.message_kind==2?item.user_other_avatar:item.user_avatar" class="header" mode="aspectFill"/>
					<view class="textCont" v-if="item.message_category==1" v-html="item.message_content" :class="item.message_kind==1 ? 'right_item' : 'left_item'"></view>
					<view class="imgCont" v-if="item.message_category==2" :class="item.message_kind==1 ? 'right_item' : 'left_item'">
						<image :src="item.message_content" mode="widthFix" @click.stop="look(item.message_content)"/>
					</view>
					<view class="videoCont" v-if="item.message_category==3" :class="item.message_kind==1 ? 'right_item' : 'left_item'" @click="playVideo(item.message_content)">
						<image :src="getSplit(item.message_content,1)" mode="aspectFill"  class="cover"/>
						<image src="/static/icon/play.png" class="button"/>
					</view>
					<view class="goodCont" v-if="item.message_category==4" @click="goGood(item.message_content)" :class="item.message_kind==1 ? 'right_item' : 'left_item'">
						<view class="good">
							<image :src="getSplit(item.message_content,1)" mode="aspectFill"/>
							<view class="info">
								<view class="name">{{getSplit(item.message_content,2)}}</view>
								<view class="price">
									<text>¥</text>{{getSplit(item.message_content,3)}}
								</view>
							</view>
						</view>
					</view>
				</view>
			</view>   
		</view>
		<view class="goodContent" v-if="goodShow">
			<view class="top">
				<image :src="toImgSize(goodInfo.product_image,200)" mode="aspectFill" class="logo"/>
				<view class="center">
					<view class="name">{{goodInfo.product_name}}</view>
					<view class="price">
						<text>¥</text>
						<text>{{goodInfo.product_unit_price}}</text>
					</view>
				</view>
				<image src="/static/icon/close2.png" class="close" @click="goodShow=false"/>
			</view>
			<view class="bottom" @click="sendGood()">发送链接</view>
		</view>
		
		<view class="inputBox bottomContainer" :class="showInput">
			<input type="text"  @click="openKeyboard" @confirm="send(1)" v-model="message_content" :class="message_content!==''?'input':''" :focus="inputShow">
			<view class="right">
				<image src="/static/icon/face.png"  @click="openKeyboard" v-if="showGif=='showGif'"/>
				<image src="/static/icon/face.png"  @click="openFace" v-if="showGif!=='showGif'"/>
				<image src="/static/icon/add4.png"  @click="openOther" v-if="message_content==''"/>
				<view class="send"  @click="send(1)" v-if="message_content!==''">发送</view>
			</view>
		</view>
		
		<view  class="gifBox" :class="showGif">
			<swiper class="swiper" indicator-dots="true" duration="150" :indicator-active-color="mainColor" indicator-color="#ccc">
				<swiper-item v-for="(item,index) in gifArr" :key="index">
					<view v-for="(item2,index2) in item" :key="index2">
						<image mode="widthFix" :src="item2.url2" @click="addGif(item2.alt)">
					</view>
				</swiper-item>
			</swiper>
		</view>
		<view  class="otherBox" :class="showOther">
			<swiper class="swiper"  duration="150">
				<swiper-item class="swiperIn">
					<view class="sub" @click="upLoad(1)">
						<view class="img"><image src="/static/icon/chat_photo.png" mode="aspectFit"/></view>
						<view>拍照</view>
					</view>
					<view class="sub" @click="upLoad(2)">
						<view class="img"><image src="/static/icon/chat_album.png" mode="aspectFit"/></view>
						<view>相册</view>
					</view>
					<!-- #ifndef MP-WEIXIN -->
					<view class="sub" @click="upLoadVideo()" v-if="1>2">
						<view class="img"><image src="/static/icon/chat_video.png" mode="aspectFit"/></view>
						<view>视频</view>
					</view>
					<!-- #endif -->
				</swiper-item>
			</swiper>
		</view>
		<view class="mask" @click="hideInput()" v-show="inputShow||showGif=='showGif'||showInput=='showInput'" @touchmove.stop.prevent></view>
		
		<view class="videoShow" v-if="isPlay">
			<!-- #ifndef MP-WEIXIN -->
			<uni-nav-bar title="" backgroundColor="#f8f8f8" @clickLeft="isPlay=false" :default="false" leftText="退出" leftIcon=""/>
			<!-- #endif -->
			<!-- #ifdef MP-WEIXIN -->
			<view class="header"><text @click="isPlay=false">退出</text></view>
			<!-- #endif -->
			<video :src="video" :poster="img"  ref="video"  object-fit="cover"  @ended="isPlay=false"  @pause="isPlay=false" :autoplay="true"></video>
		</view>
		
		<xzw-compress ref='wCompress'/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_info:{},
				user_other_info:{},
				node_site_url:'',
				goodShow:false,
				goodInfo:[],
				reg:/\[([^(\]|\[)]*)\]/g,
				time: '',
				list: [],
				inputShow: false,
				message_content: '',
				send_content:'',
				user_other_id: '',
				page: 1,
				total: 1,
				user_nickname:'',
				inchat:false,
				mainColor:'',
				item_id:0,
				showGif:'',
				showOther:'',
				showInput:'',
				message_category:1,
				img:'',
				video:'',
				isPlay:false,
				gifArr:[
					[{"url":"100.gif",alt:"[微笑]"},{"url":"101.gif",alt:"[伤心]"},{"url":"102.gif",alt:"[美女]"},{"url":"103.gif",alt:"[发呆]"},{"url":"104.gif",alt:"[墨镜]"},{"url":"105.gif",alt:"[哭]"},{"url":"106.gif",alt:"[羞]"},{"url":"107.gif",alt:"[哑]"},{"url":"108.gif",alt:"[睡]"},{"url":"109.gif",alt:"[哭]"},{"url":"110.gif",alt:"[囧]"},{"url":"111.gif",alt:"[怒]"},{"url":"112.gif",alt:"[调皮]"},{"url":"113.gif",alt:"[笑]"},{"url":"114.gif",alt:"[惊讶]"},{"url":"115.gif",alt:"[难过]"},{"url":"116.gif",alt:"[酷]"},{"url":"117.gif",alt:"[汗]"},{"url":"118.gif",alt:"[抓狂]"},{"url":"119.gif",alt:"[吐]"},{"url":"120.gif",alt:"[笑]"},{"url":"121.gif",alt:"[快乐]"},{"url":"122.gif",alt:"[奇]"},{"url":"123.gif",alt:"[傲]"}],
					[{"url":"124.gif",alt:"[饿]"},{"url":"125.gif",alt:"[累]"},{"url":"126.gif",alt:"[吓]"},{"url":"127.gif",alt:"[汗]"},{"url":"128.gif",alt:"[高兴]"},{"url":"129.gif",alt:"[闲]"},{"url":"130.gif",alt:"[努力]"},{"url":"131.gif",alt:"[骂]"},{"url":"132.gif",alt:"[疑问]"},{"url":"133.gif",alt:"[秘密]"},{"url":"134.gif",alt:"[乱]"},{"url":"135.gif",alt:"[疯]"},{"url":"136.gif",alt:"[哀]"},{"url":"137.gif",alt:"[鬼]"},{"url":"138.gif",alt:"[打击]"},{"url":"139.gif",alt:"[bye]"},{"url":"140.gif",alt:"[汗]"},{"url":"141.gif",alt:"[抠]"},{"url":"142.gif",alt:"[鼓掌]"},{"url":"143.gif",alt:"[糟糕]"},{"url":"144.gif",alt:"[恶搞]"},{"url":"145.gif",alt:"[什么]"},{"url":"146.gif",alt:"[什么]"},{"url":"147.gif",alt:"[累]"}],
					[{"url":"148.gif",alt:"[看]"},{"url":"149.gif",alt:"[难过]"},{"url":"150.gif",alt:"[难过]"},{"url":"151.gif",alt:"[坏]"},{"url":"152.gif",alt:"[亲]"},{"url":"153.gif",alt:"[吓]"},{"url":"154.gif",alt:"[可怜]"},{"url":"155.gif",alt:"[刀]"},{"url":"156.gif",alt:"[水果]"},{"url":"157.gif",alt:"[酒]"},{"url":"158.gif",alt:"[篮球]"},{"url":"159.gif",alt:"[乒乓]"},{"url":"160.gif",alt:"[咖啡]"},{"url":"161.gif",alt:"[美食]"},{"url":"162.gif",alt:"[动物]"},{"url":"163.gif",alt:"[鲜花]"},{"url":"164.gif",alt:"[枯]"},{"url":"165.gif",alt:"[唇]"},{"url":"166.gif",alt:"[爱]"},{"url":"167.gif",alt:"[分手]"},{"url":"168.gif",alt:"[生日]"},{"url":"169.gif",alt:"[电]"},{"url":"170.gif",alt:"[炸弹]"},{"url":"171.gif",alt:"[刀子]"}],
					[{"url":"172.gif",alt:"[足球]"},{"url":"173.gif",alt:"[瓢虫]"},{"url":"174.gif",alt:"[翔]"},{"url":"175.gif",alt:"[月亮]"},{"url":"176.gif",alt:"[太阳]"},{"url":"177.gif",alt:"[礼物]"},{"url":"178.gif",alt:"[抱抱]"},{"url":"179.gif",alt:"[拇指]"},{"url":"180.gif",alt:"[贬低]"},{"url":"181.gif",alt:"[握手]"},{"url":"182.gif",alt:"[剪刀手]"},{"url":"183.gif",alt:"[抱拳]"},{"url":"184.gif",alt:"[勾引]"},{"url":"185.gif",alt:"[拳头]"},{"url":"186.gif",alt:"[小拇指]"},{"url":"187.gif",alt:"[拇指八]"},{"url":"188.gif",alt:"[食指]"},{"url":"189.gif",alt:"[ok]"},{"url":"190.gif",alt:"[情侣]"},{"url":"191.gif",alt:"[爱心]"},{"url":"192.gif",alt:"[蹦哒]"},{"url":"193.gif",alt:"[颤抖]"},{"url":"194.gif",alt:"[怄气]"},{"url":"195.gif",alt:"[跳舞]"}],
					[{"url":"196.gif",alt:"[发呆]"},{"url":"197.gif",alt:"[背着]"},{"url":"198.gif",alt:"[伸手]"},{"url":"199.gif",alt:"[耍帅]"},{"url":"200.png",alt:"[微笑]"},{"url":"201.png",alt:"[生病]"},{"url":"202.png",alt:"[哭泣]"},{"url":"203.png",alt:"[吐舌]"},{"url":"204.png",alt:"[迷糊]"},{"url":"205.png",alt:"[瞪眼]"},{"url":"206.png",alt:"[恐怖]"},{"url":"207.png",alt:"[忧愁]"},{"url":"208.png",alt:"[眨眉]"},{"url":"209.png",alt:"[闭眼]"},{"url":"210.png",alt:"[鄙视]"},{"url":"211.png",alt:"[阴暗]"},{"url":"212.png",alt:"[小鬼]"},{"url":"213.png",alt:"[礼物]"},{"url":"214.png",alt:"[拜佛]"},{"url":"215.png",alt:"[力量]"},{"url":"216.png",alt:"[金钱]"},{"url":"217.png",alt:"[蛋糕]"},{"url":"218.png",alt:"[彩带]"},{"url":"219.png",alt:"[礼物]"}]				
				]
			};
		},
		methods: {
			goGood(item){
				var id=item.split(',')[0]
				this.jump('/goods/detail?product_id='+id)
			},
			getSplit(item,index){
				if(index==1){
					return item.split(',')[index]+'?200*200.png'
				}else{
					return item.split(',')[index]
				}
			},
			input(){
				this.message_content=this.message_content.replace(/\s+/g,""); 
			},
			sendGood(){
				if(!this.$state.hasLogin){
					this.jump('/index/login')
				}else{
					this.goodShow=false
					this.send_content=this.goodInfo.product_id+','+this.goodInfo.product_image+','+this.goodInfo.product_name+','+this.goodInfo.product_unit_price
					this.send(4)
				}
			},
			addGif(msg){
				this.message_content+=msg
			},
			hideInput(){
				this.inputShow=false
				if(this.showGif=='showGif'){
					this.showGif = 'hideGif'
				}
				if(this.showInput=='showInput'){
					this.showInput = 'hideInput'
				}
				if(this.showOther=='showOther'){
					this.showOther = 'hideOther'
				}
			},
			openFace(){
				this.goodShow=false
				this.inputShow=false
				if(this.showInput=='showInput'){
					if(this.showOther =='showOther'){
						this.showOther ='hideOther'
						this.showGif='showGif'
					}else{
						this.showInput='hideInput'
						this.showGif='hideGif'
					}
				}else{
					this.showInput='showInput'
					this.showGif='showGif'
				}
				setTimeout(()=>{
					uni.pageScrollTo({
						scrollTop: 9999999,
						duration: 0
					});
				},150)
			},
			openKeyboard(){
				this.goodShow=false
				this.inputShow=true
				this.showGif = this.showGif=='showGif'?'hideGif':''
				this.showOther = this.showOther=='showOther'?'hideOther':''
				this.showInput = this.showInput=='showInput'?'hideInput':''
				setTimeout(()=>{
					uni.pageScrollTo({
						scrollTop: 9999999,
						duration: 0
					});
				},400)
			},
			openOther(){
				this.goodShow=false
				this.inputShow=false
				if(this.showInput=='showInput'){
					if(this.showGif =='showGif'){
						this.showGif ='hideGif'
						this.showOther='showOther'
					}else{
						this.showInput='hideInput'
						this.showOther='hideOther'
					}
				}else{
					this.showInput='showInput'
					this.showOther='showOther'
				}
				setTimeout(()=>{
					uni.pageScrollTo({
						scrollTop: 9999999,
						duration: 0
					});
				},150)
			},
			openKeybord(){
				this.goodShow=false
				this.inputShow=true
				this.showGif = this.showGif=='showGif'?'hideGif':'';
				setTimeout(()=>{
					uni.pageScrollTo({
						scrollTop: 9999999,
						duration: 0
					});
				},150)
			},
			playVideo(item){
				this.video=item.split(',')[0]
				this.img=item.split(',')[1]
				this.isPlay=true
				// #ifdef H5
				setTimeout(()=>{
					this.$refs.video.play()
				},100)
				// #endif
			},
			upLoad(e) {
				this.goodShow=false
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: e==1?['camera']:['album'],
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
						this.send_content = JSON.parse(res.data).data.url
						this.send(2)
					}
				})
			},
			upLoadVideo(){
				var that=this
				uni.chooseVideo({
				    count: 1,
				    sourceType: ['camera', 'album'],
				    success: function(res) {
						uni.showLoading({
						    title: '视频上传中..',
							mask:true
						});
				        uni.uploadFile({
				            url: that.baseUrl + '/index.php?ctl=Media&met=uploadMoments&typ=json',
				            filePath: res.tempFilePath,
				            name: 'upfile',
				            success: (res) => {
								uni.hideLoading()
								that.send_content=JSON.parse(res.data).data.url+','+JSON.parse(res.data).data.cover
								that.send(3)
				            }
				        })
				    }
				});
			},
			send(type) {
				if(!this.$state.hasLogin){
					this.jump('/index/login')
				}else{
					if(type==1&this.message_content==''){
						return
					}
					if(type==1){
						var data=this.message_content
						this.message_content = ''
					}else{
						var data=this.send_content
					}
					this.$get('account.php?mdu=sns&ctl=User_Message&met=add&typ=json', {
						user_other_id: this.user_other_id,
						message_content: data,
						message_category:type
					}).then(res => {
						this.hideInput()
						var last=res.data
						last.user_avatar=this.$state.userInfo.user_avator
						
						if(last.message_category==1){
							last.message_content = last.message_content.toString().replace(this.reg,this.toEmoji)
						}
						this.list=this.list.concat(last)
						this.$nextTick(()=>{
							uni.pageScrollTo({
								scrollTop: 999999,
								duration: 100
							});
						})
						var send = {mine:{}, to:{}};
						send.mine.id = this.user_info.puid;
						send.mine.avatar = this.user_info.user_avatar;
						send.mine.username = this.user_info.user_nickname;
						send.mine.content = last.message_content;
						send['mine']['message_id'] = last.message_other_id;
						send.to.id = this.user_other_info.puid;
						send.to.avatar = this.user_other_info.user_avatar;
						send.to.username = this.user_other_info.user_nickname;
						send.to.kind=last.message_category
						send.to.type = 'friend';
						uni.sendSocketMessage({
							data:JSON.stringify(send)
						})
					})
				}
			},
			look(url) {
				uni.previewImage({
					urls: [url]
				})
			},
			getList(status) {
				this.$get('account.php?mdu=sns&ctl=User_Message&met=lists&typ=json', {
					user_other_id: this.user_other_id,
					page: this.page,
					rows:15
				}).then(res => {
					uni.stopPullDownRefresh();
					this.total = res.data.total
					this.list = res.data.items.reverse().concat(this.list)
					if(this.list.length>0){
						for (var i in this.list) {
							if (this.list[i].message_category==1) {
								this.list[i].message_content = this.list[i].message_content.toString().replace(this.reg,this.toEmoji)
							}
						}
						this.list.splice(0,0)
						this.time = this.list[0].message_time.slice(5,16)
						if(status==1){
							this.$nextTick(()=>{
								uni.pageScrollTo({
									scrollTop: 999999,
									duration: 0
								});
							})
						}
					}
				})
			},
			toEmoji(e){
				for(let i in this.gifArr){
					for(let j in this.gifArr[i]){
						if(this.gifArr[i][j].alt==e){
							return "<img class='emojiImg' src='"+this.gifArr[i][j].url2+"'/>"
						}
					}
				}
			},
			getGood(){
				this.$get('index.php?ctl=Product&met=item&typ=json', {
					item_id:this.item_id
				}).then(res => {
					this.goodInfo=res.data.item_row
					this.goodShow=true
					this.$nextTick(()=>{
						uni.pageScrollTo({
						    scrollTop: 999999,
						    duration: 0
						});
					})
				})
			},
			getConfig(){
				this.$get('account.php?ctl=Index&met=getConfig&typ=json', {
					user_other_id:this.user_other_id
				}).then(res => {
					this.node_site_url=res.data.node_site_url
					this.user_info=res.data.user_info
					this.user_other_info=res.data.user_other_info
					uni.connectSocket({
					    url: this.node_site_url, 
					    complete: (res)=> {
							console.log('WebSocket创建成功！');
						}
					});
					uni.onSocketOpen(()=>{
						console.log('WebSocket连接已打开！');
					})
					uni.onSocketClose(()=>{
						console.log('WebSocket连接已关闭！');
					})
					uni.onSocketError(()=>{
						console.log('WebSocket连接打开失败');
					})
					//监听消息
					uni.onSocketMessage((res)=>{
						var last=JSON.parse(res.data)
						last.message_kind=2
						last.user_other_avatar=last.avatar
						if (last.kind==1) {
							last.message_category=last.kind
							last.message_content = last.content.toString().replace(this.reg,this.toEmoji)
						}else{
							last.message_category=last.kind
							last.message_content = last.content
						}
						this.list=this.list.concat(last)
						if(this.inchat){
							setTimeout(()=>{
								this.$nextTick(()=>{
									uni.pageScrollTo({
										scrollTop: 999999,
										duration: 100
									});
								})
							},500)
						}
					})
					var pop
					clearInterval(pop)
					pop=setInterval(()=>{
						uni.sendSocketMessage({
							data: "ping"
						})
					},20000)
				})
			}
		},
		onPullDownRefresh() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			} else {
				uni.stopPullDownRefresh();
			}
		},
		onUnload() {
			this.inchat = false
			// uni.closeSocket()
		},
		onReady() {
			// #ifndef H5
			setTimeout(()=>{
				this.getConfig()
			},1000)
			// #endif
			// #ifdef H5
			this.getConfig()
			// #endif
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				var that=this
				this.ifParam(e)
				this.inchat = true
				this.user_nickname=e.user_nickname
				this.user_other_id = e.user_id
				this.mainColor=this.$mainColor
				if(e.user_id){
					// #ifndef H5
					uni.setNavigationBarTitle({
						title:e.user_nickname
					});
					// #endif
					uni.getStorage({
						key: that.$md5('gifArr'),
						success: function(res) {
							that.gifArr=res.data
							that.getList(1)
						},
						fail: function(res) {
							for(var i in that.gifArr){
								for(var j in that.gifArr[i]){
									that.gifArr[i][j].url2=that.staticPath+"/static/gif/"+that.gifArr[i][j].url
								}
							}
							uni.setStorage({
								key: that.$md5('gifArr'),
								data:that.gifArr
							})
							that.getList(1)
						}
					})
					if(e.item_id){
						this.item_id=e.item_id
						this.getGood()
					}
					// #ifdef H5
					this.wechatShare()
					// #endif
				}
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	@keyframes showGif {
		0% {transform: translateY(0);}
		100% {transform: translateY(-340upx);}
	}
	@keyframes hideGif {
		0% {transform: translateY(-340upx);}
		100% {transform: translateY(0);}
	}
	@keyframes showOther {
		0% {transform: translateY(0);}
		100% {transform: translateY(-340upx);}
	}
	@keyframes hideOther {
		0% {transform: translateY(-340upx);}
		100% {transform: translateY(0);}
	}
	@keyframes showInput {
		0% {transform: translateY(0);}
		100% {transform: translateY(-340upx);}
	}
	@keyframes hideInput {
		0% {transform: translateY(-340upx);}
		100% {transform: translateY(0);}
	}
	.container {
		&.down{
			padding: 30upx 0 100upx;
		}
		&.up{
			padding: 30upx 0 440upx;
		}
		.nav_right{
			padding: 0 10upx 0 0;
			image{
				height: 50upx;
				width: 50upx;
				margin: 0 0 0 20upx;
			}
		}
		.main{
			.time {
				text-align: center;
				font-size: 24upx;
			}
			.messageBox {
				.message {
					padding: 14upx 20upx;
					display: flex;
					justify-content: flex-start;
					align-items: flex-start;
					align-content: flex-start;
					flex-wrap: nowrap;
					flex-direction: row;
					.header {
						width: 80upx;
						height: 80upx;
						border-radius: 5upx;
					}
					.textCont {
						padding: 20upx 30upx;
						max-width: 400upx;
						border-radius: 10upx;
						font-size: 28upx;
						min-width: 50upx;
						min-height: 80upx;
						box-sizing: border-box;
						word-break: break-all;
						line-height: 36upx;
					}
					.imgCont{
						background-color: #f8f8f8 !important;
						border-radius: 0 !important;
						image {
							width: 300upx;
							height: 300upx;
						}
					}
					.videoCont{
						background-color: #f8f8f8 !important;
						border-radius: 0 !important;
						width: 300upx;
						height: 300upx;
						position: relative;
						.cover{
							width: 300upx;
							height: 300upx;
						}
						.button{
							width: 60upx;
							height: 60upx;
							position: absolute;
							top:50%;
							left:50%;
							transform: translate(-50%,-50%);
						}
					}
					.goodCont{
						border-radius: 20upx;
						padding: 10upx;
						width: 480upx;
						font-size: 20upx;
						padding: 20upx;
						.good{
							display: flex;
							align-items: center;
							background-color: #fff;
							padding: 10upx 15upx;
							border-radius: 14upx;
							image{
								height: 110upx;
								width: 110upx;
								margin: 0 10upx 0 0;
								border-radius: 4upx;
							}
							.info{
								flex:1;
								height: 110upx;
								display: flex;
								flex-direction: column;
								justify-content: space-between;
								.name{
									overflow: hidden;
									text-overflow: hidden;
									display: -webkit-box;
									-webkit-line-clamp: 2;
									-webkit-box-orient: vertical;
								}
								.price{
									color: $redColor;
									font-size: 32upx;
									text{
										font-size: 18upx;
									}
								}
							}
						}
					}
				}
				.right {
					flex-direction: row-reverse;
					.right_item{
						border-radius: 40upx 0 40upx 40upx;
						background-color: $mainColor;
						margin-right: 28upx;
					}
					.textCont {
						color: #fff;
					}
				}
				.left {
					.left_item{
						border-radius: 0 40upx 40upx 40upx;
						background-color: #fff;
						margin-left: 28upx;
					}
				}
			}
		}

		.goodContent {
			background-color: #fff;
			margin: 10upx 22upx 20upx;
			height: 334upx;
			border-radius: 20upx;
			.top {
				padding: 26upx 0 28upx;
				margin: 0 28upx;
				border-bottom: 1upx solid #e5e5e5;
				display: flex;
				justify-content: space-between;
				.logo {
					width: 170upx;
					height: 170upx;
					border-radius: 10upx;
					margin: 0 20upx 0 0;
				}
				.center{
					width: 410upx;
					.name{
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.price{
						margin-top: 20upx;
						font-size: 20upx;
						text:nth-child(2){
							font-size: 30upx;
						}
					}
				}
				.close{
					margin: 5upx 0 0 0;
					width: 24upx;
					height: 24upx;
				}
			}
			.bottom {
				width: 182upx;
				height: 64upx;
				background: $mainColor;
				border-radius: 43upx;
				color:#fff;
				margin:  20upx auto 0;
				font-size: 28upx;
				display: flex;
				align-items: center;
				justify-content: center;
			}
		}
		.otherBox{
			&.hideOther{animation: hideOther .15s linear both;}
			&.showOther{animation: showOther .15s linear both;}
			width: 100%;
			height: 340upx;
			padding: 20upx 2%;
			background-color: #fff;
			border-top: solid 1upx #ddd;
			position: fixed;
			z-index: 20;
			top: 100%;
			display: flex;
			box-sizing: border-box;
			.swiper {
				width: 100%;
				.swiperIn{
					display: flex;
					align-items: center;
					.sub{
						width: 25%;
						text-align: center;
						font-size: 24upx;
						text-align: center;
						.img{
							display: flex;
							align-items: center;
							justify-content: center;
							margin: 0 auto 10upx;
							height: 112upx;
							width: 112upx;
							background: #F7F7F8;
							border-radius: 34upx;
							image{
								width: 48upx;
								height: 48upx;
							}
						}
					}
				}
			}
		}
		.inputBox{
			&.hideInput{animation: hideInput .15s linear both;}
			&.showInput{animation: showInput .15s linear both;}
			z-index: 100;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			width: 100%;
			z-index: 100;
			height: 100upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			input {
				padding: 0 20upx;
				background-color: #f7f7f7;
				height: 68upx;
				border-radius: 30upx;
				margin: 0 10upx 0 20upx;
				flex:1;
			}
			.right {
				margin: 0 20upx 0 0;
				display: flex;
				align-items: center;
				image{
					width: 52upx;
					height: 52upx;
					margin: 0 0 0 20upx;
				}
				.send {
					background-color:$mainColor;
					color: #fff;
					border-radius: 12upx;
					width: 100upx;;
					font-size: 30upx;
					height: 56upx;
					display: flex;
					align-items: center;
					justify-content: center;
					margin: 0 0 0 20upx;
				}
			}
		}

		.gifBox {
			&.hideGif {
				animation: hideGif .15s linear both;
			}
			&.showGif {
				animation: showGif .15s linear both;
			}
			width: 100%;
			height: 340upx;
			padding: 20upx 2%;
			background-color: #fff;
			border-top: solid 1upx #ddd;
			position: fixed;
			z-index: 20;
			top: 100%;
			box-sizing: border-box;
			.swiper {
				width: 100%;
				::v-deep .uni-swiper-dots{
					bottom: 0;
				}
				swiper-item {
					display: flex;
					flex-wrap: wrap;
					view {
						height: 90upx;
						width: 12.5%;
						display: flex;
						justify-content: center;
						image {
							width: 60%;
						}
					}
				}
			}
		}
		.videoShow{
			position: fixed;
			top:0;
			bottom: 0;
			left: 0;
			width: 100%;
			z-index: 500;
			background-color: #fff;
			.header{
				padding: 0 30upx;
				font-size: 28upx;
				height: 80upx;
				line-height: 80upx;
				background-color: #fff;
			}
			video{
				position: absolute;
				/* #ifdef MP-WEIXIN */
				top:80upx;
				/* #endif */
				/* #ifndef MP-WEIXIN */
				top:calc(var(--status-bar-height) + 80upx);
				/* #endif */
				bottom: 0;
				width: 750upx;
				height: 90%;
			}
		}

		.mask {
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
		}
		::v-deep .uni-swiper-dots-horizontal{
			bottom:0;
		}
	}
</style>
