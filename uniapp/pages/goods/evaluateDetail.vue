<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="评价详情" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="content">
				<view class="item">
					<view class="top">
						<view class="left">
							<image :src="list.user_avatar" mode="aspectFill"/>
							<view class="info">
								<view class='name' v-if="list.comment_is_anonymous==1">{{list.user_nickname?list.user_nickname.toString().slice(0,1)+'**':list.user_nickname}}</view>
								<view class='name' v-if="list.comment_is_anonymous==0">{{list.user_nickname}}</view>
								<uni-rate size="10" disabled margin="1" :value="list.comment_scores" max='5' :active-color="mainColor"></uni-rate>
							</view>
						</view>
						<view class="right">{{list.comment_time}}</view>
					</view>
					<view class="middle">
						<view class='content'>{{list.comment_content}}</view>
						<view class="img" v-if="list.comment_image">
							<view v-for="(item,index) in list.comment_image" :key="index" @click="previewImage(list.comment_image,index)">
								<image :src="item" mode="aspectFill"/>
							</view>
						</view>
					</view>
				</view>
			</view>

			<view class="replyBox">
				<view class="title">{{records}}条回复</view>
				<view class="empty" v-if="records==0">
					<image src="/static/icon/empty.png"/>
					<view>沙发还空着,快来抢吧~</view>
				</view>
				<view class="replyContent" v-for="(item,index) in list.comment_reply" :key="index">
					<view class="top">
						<view class="left">
							<image :src="item.user_avatar" />
							<view class="info">
								<view class='name'>{{item.user_nickname.slice(0,1)+'**'}}</view>
								<view class="time">{{item.comment_reply_time}}</view>
							</view>
						</view>
					</view>
					<view class="text">{{item.comment_reply_content}}</view>
				</view>
			</view>
		</view>
	
		<view  class="bottomContainer" v-if="show">
			<input type="text" placeholder="写点什么吧..." @click="inputShow=true" @confirm="send()" v-model="text" @input="input()" cursor-spacing="9">
			<view v-if="inputShow" @click="send()" class="send">发送</view>
			<view v-if="!inputShow" @click="send()" class="icon">
				<view class="number">
					<image src="/static/icon/zan.png" v-if="list.helpful==0" @click.stop="like()" class="nolike"/>
					<image src="/static/icon/zan2.png" v-if="list.helpful==1" @click.stop="like()" class="like"/>
					<view>{{list.helpful}}</view>
				</view>
				<view class="number">
					<image src="/static/icon/message6.png"/>
					<view class="text2">{{records||0}}</view>
				</view>
			</view>
		</view>
		<view class="mask" @click="inputShow=false" v-show="inputShow" @touchmove.prevent></view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: '',
				comment_id: '',
				text: '',
				reply_id:'',//回复的评论id
				inputShow:false,
				show:false,
				mainColor:''
			};
		},
		methods: {
			input(){
				this.text=this.text.replace(/\s+/g,""); 
			},
			like(comment_id){
				this.$post('index.php?ctl=Product&met=commentHelpful&typ=json', {
					comment_id: this.comment_id
				})
				.then(res => {
					if(res.status==200){
						this.list.helpful=res.data.comment_helpful
					}else{
						this.toast(res.msg)
					}
				})
			},
			previewImage(imgArr, index) {
				uni.previewImage({
					urls: imgArr,
					current: imgArr[index]
				})
			},
			getList() {
				this.$post('index.php?ctl=Product&met=comment&typ=json', {
					comment_id: this.comment_id
				})
				.then(res => {
					this.list = res.data.items[0]
					this.records=res.data.items[0].comment_reply.length
					this.show=true
				})
			},
			//回复
			send() {
				if(this.$state.hasLogin){
					if(this.text==''){
						return
					}else{
						this.inputShow=false
						this.$post('index.php?ctl=Product&met=addCommentReply&typ=json', {
							comment_id: this.comment_id,
							text: this.text
						}).then(res => {
							this.text=''
							if(res.status==200){
								this.toast('评论成功，等待店铺处理')
							}else{
								this.toast(res.msg)
							}
						})
					}
				}else{
					this.jump('/index/login?type=1')
				}
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.comment_id = e.comment_id
			this.mainColor=this.$mainColor
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		padding: 0 0 110upx 0;
		.main {
			padding: 0 20upx;
			.content {
				.item {
					padding: 46upx 0;
					.top {
						display: flex;
						align-items: center;
						justify-content: space-between;
						margin: 24upx 0;
						font-size: 24upx;

						.left {
							display: flex;
							align-items: center;

							image {
								width: 60upx;
								height: 60upx;
								border-radius: 50%;
								margin: auto 24upx auto 0;
							}

							.info {
								.uni-rate {
									margin: 13upx 0 0 -3upx;
								}
							}
						}

						.right {
							color: #999999;
						}
					}

					.middle {
						.content {
							font-size: 28upx;
							margin: 0 0 22upx 0;
						}

						.img {
							display: flex;
							overflow-x: auto;
							image {
								width: 172upx;
								height: 172upx;
								margin: 10upx 8upx 0 0;
							}
						}
					}
				}
			}
			.replyBox {
				.empty{
					font-size: 28upx;
					text-align: center;
					image{
						width: 66upx;
						height: 60upx;
						margin: 45% auto 20upx;
					}
				}
				.title {
					font-size: 24upx;
					border-left: 6upx solid $mainColor;
					height: 30upx;
					padding: 0 0 0 20upx;
					line-height: 32upx;
				}
				.replyContent {
					border-bottom: 1upx solid #D8D8D8;
					padding: 10upx 0;
					.top {
						display: flex;
						align-items: center;
						justify-content: space-between;
						margin: 24upx 0;
						font-size: 24upx;

						.left {
							display: flex;
							align-items: center;

							image {
								width: 60upx;
								height: 60upx;
								border-radius: 50%;
								margin: auto 24upx auto 0;
							}

						}

						.right {
							image {
								height: 30upx;
								width: 30upx;
								margin: 0 0 0 10upx;
							}
						}
					}

					.text {
						font-size: 24upx;
						margin: 0 0 0 26upx
					}
				}
				.replyContent:last-child{
					border: none;
				}
			}
		}
		.bottomContainer{
			z-index: 300;
			height: 100upx;
			width: 100%;
			position: fixed;
			bottom: 0;
			background-color: #fff;
			display: flex;
			align-items: center;
			font-size: 28upx;
			box-sizing: border-box;
			justify-content: space-between;
			border-top: 1px solid #F4F4F4;
			input{
				flex:1;
				padding: 0 10upx 0 30upx;
				font-size: 28upx;
				border-radius:30upx;
				background-color: #EFEFEF;
				height: 72upx;
				margin: 0 20upx;
			}
			.icon{
				display: flex;
				align-items: center;
				margin: 0 10upx 0 0;
				.number{
					justify-content: center;
					height: 40upx;
					font-size: 22upx;
					display: flex;
					align-items: center;
					width: 86upx;
					position: relative;
					box-sizing: border-box;
					image{
						width: 32upx;
						height: 32upx;	
						margin: 0 12upx 0 0;
					}
				}
			}
			.send{
				margin: 0 20upx 0 0;
			}
		}
		.mask {
			z-index: 150;
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			background-color: rgba(0,0,0,0.4);
		}
	}
</style>
