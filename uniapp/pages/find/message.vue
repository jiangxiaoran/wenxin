<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="消息"/>
		<!-- #endif -->
		<view class="header">
			<view class="icon">
				<view class="img" @click="jump('/find/likeMessage')">
					<image src="/static/icon/heart3.png" mode="aspectFit" />
				</view>
				<view>赞和收藏</view>
			</view>
			<view class="icon">
				<view class="img img2" @click="jump('/find/focusMessage')">
					<image src="/static/icon/person.png" mode="aspectFit" />
				</view>
				<view>新增关注</view>
			</view> 
			<view class="icon">
				<view class="img img3" @click="jump('/find/commentMessage')">
					<image src="/static/icon/message7.png" mode="aspectFit" />
				</view>
				<view>评论和@</view>
			</view>
		</view>
		<view class="main" v-if="records>0">
			<uni-swipe-action>
				<uni-swipe-action-item :options="options"  v-for="(item,index) in list" :key="index" @click="swipeClick(item.user_other_id,index)" class="contentBox">
					<view class="content" >
						<view class="left">
							<text v-if="item.message_is_read==0"></text>
							<image :src="toImgSize(item.user_other_avatar)" mode="aspectFill" @click="jump('/find/person?user_id='+item.user_other_id)"/>
						</view>
						<view class="right">
							<view class="info" @click="goUrl(index,item.user_other_id,item.user_other_nickname)">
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
		<view class="bottomContainer">
			<view @click="reLaunch('/find/find')">首页</view>
			<view @click="reLaunch('/index/index')">商城</view>
			<view><text @click="jump('/find/write')">+</text></view>
			<view>消息</view>
			<view @click="jump('/find/person?user_id='+user_id)">我</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_id:'',
				list:[],
				records:1,
				page:1,
				rows:8,
				total:1,
				end:false,
				options: [{
					text: '删除',
					style: {
						backgroundColor: ''
					}
				}]
			}
		},
		methods: {
			goUrl(index,user_other_id,user_other_nickname){
				this.list[index].message_is_read=1
				this.list.splice(0,0)
				this.navTo('/user/chat?user_id='+user_other_id+'&user_nickname='+user_other_nickname)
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
				if(e==2){
					this.page=1
					this.list=[]
					this.end=false
				}
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgUser&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					var tmp=res.data.items
					if(tmp.length==0){
						this.end=true
					}
					for(var i in tmp){
						if(tmp[i].message_content.length>2){
							if(tmp[i].message_content.slice(0,3)=='img'){
								tmp[i].message_content='图片'
							}
						}
						if(new Date(tmp[i].message_time).getTime()>=new Date(new Date().toLocaleDateString()).getTime() ){
							tmp[i].message_time2 = tmp[i].message_time.slice(11,16)
						}else{
							tmp[i].message_time2 = tmp[i].message_time.slice(0,10)
						}
					}
					this.list=this.list.concat(tmp)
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
			}
		},
		onReachBottom() {
			if (!this.end) {
				this.page++
				this.getMessage()
			}
		},
		onLoad() {
			this.getMessage()
		},
		onShow() {
			this.options[0].style.backgroundColor=this.$redColor
			if(this.$state.hasLogin){
				this.user_id=this.$state.userInfo.user_id
				this.checkMessage()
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
	page{
		background-color: #fff;
	}
	.container {
		/* #ifndef H5 */
		padding: 0 0 calc(100upx + env(safe-area-inset-bottom));
		/* #endif */
		/* #ifdef H5 */
		padding: 0 0 100upx;
		/* #endif */
		.header {
			padding: 40upx 0 34upx 0;
			display: flex;
			justify-content: space-around;
			background-color: #fff;
			.icon {
				text-align: center;
				width: 33%;
				font-size: 26upx;
				.img{
					background-color: #FF5971;
					border-radius: 20upx;
					margin: 0 auto 20upx;
					width: 80upx;
					height: 80upx;
					image {
						margin: 50% 0 0 0;
						transform: translateY(-50%);
						width: 42upx;
						height: 42upx;
					}
				}
				.img2{
					background-color: #3A9CFF;
				}
				.img3{
					background-color: #4DDBB1;
				}
			}
		}
		.main {
			margin: 17upx 0 0 0;
			.contentBox{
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
						height: 146upx;
						border-top: 1upx solid #ddd;
						width: 610upx;
						display: flex;
						justify-content: space-between;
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
			.contentBox:first-child{
				.content{
					.right{
						border: none;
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
		.bottomContainer{
			display: flex;
			align-items: center;
			background-color: #fff;
			position: fixed;
			bottom:0;
			left: 0;
			right: 0;
			margin: 0 auto;
			z-index: 200;
			height: 100upx;
			view{
				text-align: center;
				width: 25%;
				font-size: 36upx;
			}
			view:nth-child(4){
				color: $mainColor;;
				font-weight: bold;
			}
			view:nth-child(3) {
				text {
					margin:auto;
					background-color: $mainColor;
					border-radius: 30upx;
					color: #fff;
					width: 120upx;
					height: 60upx;
					display: flex;
					align-items: center;
					justify-content: center;
				}
			}
		}
	}
</style>
