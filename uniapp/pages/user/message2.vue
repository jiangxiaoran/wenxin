<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="消息中心" leftIcon=""/>
		<!-- #endif -->
		<view class="header">
			<view class="icon" @click="navTo('/user/transportMessage')">
				<image src="/static/icon/logistics.png" mode="aspectFit" />
				<view>交易物流</view>
			</view>
			<view class="icon" @click="jump('/goods/searchList?type=activity')">
				<image src="/static/icon/gift.png" mode="aspectFit" />
				<view>优惠活动</view>
			</view>
		</view>
		<view class="main" v-if="records>0">
			<uni-swipe-action>
				<uni-swipe-action-item :options="options"  v-for="(item,index) in list" :key="index" @click="swipeClick(item.user_other_id,index)" class="contentBox" @change="changeSwipe">
					<view class="content" @click="goUrl(index,item.user_other_id,item.user_other_nickname)">
						<view class="left">
							<text v-if="item.message_is_read==0"></text>
							<xzw-imgcache :src="toImgSize(item.user_other_avatar)" mode="aspectFill"/>
						</view>
						<view class="right">
							<view class="info">
								<view class="name">{{item.user_other_nickname}}</view>
								<view class="text">{{item.message_content}}</view>
							</view>
							<view class="time">{{item.message_time2}}</view>  
						</view>
					</view>
				</uni-swipe-action-item>
			</uni-swipe-action>
		</view>
		<view class="empty"  v-if="records==0">
			<image src="/static/icon/message4.png" />
			<view>还没消息呦～</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				records:1,
				page:1,
				rows:8,
				total:1,
				end:false,
				swipeStatus:false,
				options: [{
					text: '删除',
					style: {
						backgroundColor: ''
					}
				}]
			}
		},
		methods: {
			changeSwipe(e) {
				this.swipeStatus = e=='none'?false:true
			},
			goUrl(index,user_other_id,user_other_nickname){
				if(!this.swipeStatus){
					this.list[index].message_is_read=1
					this.list.splice(0,0)
					this.navTo('/user/chat?user_id='+user_other_id+'&user_nickname='+user_other_nickname)
				}
			},
			swipeClick(user_other_id,index){
				this.$post('account.php?mdu=sns&ctl=User_Message&met=removeUserMsg&typ=json',{
					user_other_id:user_other_id
				}).then(res => {
					if(res.status==200){
						this.list.splice(index,1)
						this.toast('删除成功')
						if(this.list.length==0){
							this.records=0
						}
					}else{
						this.toast(res.msg)
					}
				})
			},
			getMessage(e) {
				if(this.list.length==0){
					uni.showLoading({
						mask:true
					})
				}
				if(e==2){
					this.page=1
					this.end=false
				}
				this.more='loading'
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgUser&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					uni.hideLoading()
					var tmp=res.data.items
					if(tmp.length==0){
						this.end=true
						this.more='no'
					}else{
						this.more='more'
						for(var i in tmp){
							if(tmp[i].message_category==2){
								tmp[i].message_content='图片'
							}else if(tmp[i].message_category==3){
								tmp[i].message_content='视频'
							}else if(tmp[i].message_category==4){
								tmp[i].message_content='商品消息'
							}else{
								tmp[i].message_content=tmp[i].message_content
							}
							if(new Date(tmp[i].message_time).getTime()>=new Date(new Date().toLocaleDateString()).getTime() ){
								tmp[i].message_time2 = tmp[i].message_time.slice(11,16)
							}else{
								tmp[i].message_time2 = tmp[i].message_time.slice(0,10)
							}
						}
					}
					if(e==2){
						this.list=tmp
					}else{
						this.list=this.list.concat(tmp)
					}
					this.records=this.list.length
				})
			},
			checkMessage(){
				if(this.list.length>0){
					this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgUser&typ=json',{
						page:1,
						rows:1
					}).then(res => {
						if(res.data.items[0].message_id!==this.list[0].message_id){
							this.getMessage(2)
						}
					})
				}
			},
			getConfig(){
				this.$get('account.php?ctl=Index&met=getConfig&typ=json')
				.then(res => {
					uni.connectSocket({
					    url: res.data.node_site_url, 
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
					uni.onSocketMessage((res)=>{
						var last=JSON.parse(res.data)
						if(last.message_id){
							this.getMessage(2)
						}
					})
				})
			}
		},
		onReachBottom() {
			if (!this.end) {
				this.page++
				this.getMessage()
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getMessage()
			}else{
				this.records=0
			}
		},
		onShow() {
			this.options[0].style.backgroundColor=this.$redColor
			if(this.$state.hasLogin){
				this.checkMessage()
				setTimeout(()=>{
					this.getConfig()
				},400)
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		padding: 0 0 50upx 0;
		.header {
			margin: 50upx 0 34upx 0;
			display: flex;
			justify-content: space-around;
			.icon {
				text-align: center;
				width: 33.3%;
				font-size: 26upx;
				image {
					width: 42upx;
					height: 42upx;
				}
			}
		}
		.main {
			margin: 17upx 0 0 0;
			.content {
				display: flex;
				align-items: center;
				height: 146upx;
				.left{
					margin: auto 40upx auto 20upx;
					position: relative;
					text{
						width: 16upx;
						height: 16upx;
						border-radius: 50%;
						background-color: $redColor;
						position:absolute;
						right:0;
						top:0;
					}
					image {
						width: 80upx;
						height: 80upx;
						border-radius: 50%;
					}
				}
				.right {
					height: 145upx;
					width: 610upx;
					display: flex;
					justify-content: space-between;
					border-bottom: 2upx solid #e5e5e5;
					box-sizing: border-box;
					.info {
						margin: 35upx 0 0 0;
						width: 420upx;
						.name {
							font-size: 30upx;
						}
						.text {
							margin: 5upx 0 0 0;
							font-size: 24upx;
							color: #999999;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
					}

					.time {
						margin: 38upx 20upx 0 0;
						font-size: 22upx;
						color: #999999;
					}
				}
			}
		}
		.empty{
			margin: 300upx 0 0 0;
			text-align: center;
			image{
				width: 230upx;
				height: 230upx;
				margin: 0 0 34upx 25upx;
			}
			view{
				font-size: 24upx;
				color:#999;
			}
		}
	}
</style>
