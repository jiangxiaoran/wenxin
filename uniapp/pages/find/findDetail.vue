<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="动态详情"  :rightIcon="!self&&status==0?'':'more-filled'" @clickRight="clickRight"/>
		 <!-- #endif -->
		<view class="mainBox">
			<view class="headerBox">
				<xzw-imgcache :src="list.user_avatar" @click="jump('/find/person?user_id='+list.user_id)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{list.user_nickname}}</view>
					<view class="time">{{list.moments_time}}</view>
				</view>
				<view class="focus" @click="focus(list.user_id)" v-if="list.is_follow==0&$state.userInfo.user_id!==list.user_id">关注</view>
				<view class="focus after" @click="removeFocus(list.is_follow)" v-if="list.is_follow>0&$state.userInfo.user_id!==list.user_id">已关注</view>
			</view>
			<view class="text">
				<view class="title">{{list.moments_title}}</view>
				<view>{{list.moments_content}}</view>
				<view class="topicBox">
					<view v-for="(item,index) in list.moments_tag" :key="index" class="topic" @click="jump('/find/topic?tag_id='+item.tag_id+'&title='+item.tag_name)">
						<image src="/static/icon/topic3.png"/><text>{{item.tag_name}}</text>
					</view>
				</view>
				<view :class="number==1?'img':number==2||number==4?'imgB':'imgC'" v-if="list.moments_type==1">
					<view v-for="(item,index) in moments_image" :key="index">
						<xzw-imgcache :src="toImgSize(item,300)" mode="aspectFill"  @click="openImage(index)"/>
					</view>
				</view>
				<video :src="list.moments_video" :poster="list.moments_image[0]" v-if="list.moments_type==4&&isPlay" ref="video"  object-fit="cover"  @ended="isPlay=false"  @pause="isPlay=false" :autoplay="true"></video>
				<view class="video" v-if="list.moments_type==4&&!isPlay"  @click="playVideo()">
					<xzw-imgcache :src="list.moments_image[0]" mode="aspectFill" class="img-cache"/>
					<image src="/static/icon/play.png" class="button"/>
				</view>
			</view>
		</view>

		<view class="commentBox" v-if="show">
			<view class="title" v-if="records==0">暂无评论,快来抢沙发吧</view>
			<view class="title" v-if="records>0">{{'共'+records+'条评论'}}</view>
			<view class="comment" v-for="(item,index) in commentList" :key="index">
				<view class="box">
					<image :src="item.user_avatar" mode="aspectFill" />
					<view class="right">
						<view class="first">
							<view class="name">{{item.user_nickname}}
								<view v-if="list.user_id==item.user_id">作者</view>
							</view>
							<view class="content" @click="openSelect(item.comment_id,item.user_id,item.comment_id)">{{item.comment_content}}<text>{{item.comment_time.length>15?item.comment_time.slice(0,10):item.comment_time}}</text></view>
							 <image src="/static/icon/heart2.png"  @click='like(item.comment_id,index,1,1)' v-if="item.is_like==0" class="nolike" />
							 <image src="/static/icon/heart.png"  @click='removeLike(item.is_like,index,1,1)' v-if="item.is_like!=0" class="like" />
						</view>
						<view v-for="(item2,index2) in item.moments_comment_reply.items" :key="index2" class="second">
							<view class="subContent">
								<image :src="item2.user_avatar" mode="aspectFill" />
								<view class="subright">
									<view class="name">{{item2.user_nickname}}
										<view v-if="list.user_id==item2.user_id">作者</view>
									</view>
									<view class="content" @click="openSelect(item2.comment_id,item2.user_id,item2.comment_id)">回复<text
										 class="toReply">{{item2.to_user_nickname}}</text>{{item2.comment_content}}<text class="time">{{item2.comment_time.length>15?item2.comment_time.slice(0,10):item2.comment_time}}</text></view>
									 <image src="/static/icon/heart2.png"  @click='like(item2.comment_id,index,index2,2)' v-if="item2.is_like==0" class="nolike" />
									 <image src="/static/icon/heart.png"  @click='removeLike(item2.is_like,index,index2,2)' v-if="item2.is_like!=0" class="like" />
								</view>
							</view>
							<view class="subContent" v-for="(item3,index3) in subList[index]" :key="index3">
								<image :src="item3.user_avatar" mode="aspectFill" />
								<view class="subright">
									<view class="name">{{item3.user_nickname}}
										<view v-if="list.user_id==item3.user_id">作者</view>
									</view>
									<view class="content" @click="openSelect(item3.comment_id,item3.user_id,item3.comment_id)">回复<text
										 class="toReply">{{item3.to_user_nickname}}</text>{{item3.comment_content}} <text class="time">{{item3.comment_time.length>15?item3.comment_time.slice(0,10):item3.comment_time}}</text></view>				 
									 <image src="/static/icon/heart2.png"  @click='like(item3.comment_id,index,index3,3)' v-if="item3.is_like==0" class="nolike" />
									 <image src="/static/icon/heart.png" @click='removeLike(item3.is_like,index,index3,3)' v-if="item3.is_like!=0" class="like" />
								</view>
							</view>
							<view class="moreButton" @click="more(item2.comment_id,item2.comment_parent_id,index)" v-if="item.moments_comment_reply.records>1&item.moments_comment_reply.show">展开{{item.moments_comment_reply.records-1}}条回复</view>

						</view>
					</view>
				</view>
			</view>
			<view class="loadMore" @click="loadMore" v-if="page<total">加载更多</view>
		</view>
		
		<view class="goodsBox" v-if="goodsList.length>0&&show">
			<view class="title">相关商品</view>
			<view class="goodsList">
				<view v-for="(item,index) in goodsList" :key="index" class="goodContent" @click="jump('/goods/detail?product_id='+item.product_id)">
					<xzw-imgcache :src="toImgSize(item.product_image,300)" mode="aspectFill"/>
					<view class="name">{{item.product_name}}</view>
					<view class="price"><text>¥</text>{{item.product_unit_price}}</view>
				</view>
			</view>
		</view>
		<!-- 底部输入栏 -->
		<view :class="!inputShow?'bottomContainer':'bottomContainer after'">
			<view class="left">
				<input type="text" placeholder="说点什么..." @input="input()" @click="inputClick()" cursor-spacing="9" @confirm="send"  v-model="comment_content">
			</view>
			<view class="right" v-if="inputShow" @click="send()">发送</view>
			<view class="right" v-if="!inputShow">
				<!-- #ifndef MP-WEIXIN -->
				<view class="heart share" @click="share()">
					<image src="/static/icon/share4.png"/>
				</view>
				<!-- #endif -->
				<view class="heart">
					<image src="/static/icon/heart2.png"  @click='articleLike(list.id)' v-if="list.is_like==0" class="nolike" />
					<image src="/static/icon/heart.png"  @click='articleRemoveLike(list.is_like)' v-if="list.is_like!=0" class="like" />
					<text class="number">{{list.moments_like_count}}</text>
				</view>
				<view class="heart">
					<image src="/static/icon/star.png" @click='collect(list.id)' v-if="list.is_collect==0"  class="nolike" />
					<image src="/static/icon/star2.png"  @click='removeCollect(list.is_collect)'  v-if="list.is_collect!=0" class="like" />
					<text class="number">{{list.moments_collection_count}}</text>
				</view>
			</view>
		</view>
		<!-- 二次确认弹窗 -->
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick()" />
		<!-- 删除动态弹窗 -->
		<uni-popup ref="bottomPopup" type="bottom">
			<view class="bottomPopup">
				<view class="icon" @click="deleteMoments">
					<uni-icons type="trash" size="30" color="#999" />
				</view>
				<view class="delete" @click="deleteMoments">删除</view>
				<view class="cancel" @click="$refs.bottomPopup.close()">取消</view>
			</view>
		</uni-popup>
		<!-- 评论操作选择 -->
		<uni-popup ref="replyPopup" type="bottom">
			<view class="replyPopup">
				<view @click="reply(1)">回复</view>
				<view @click="reply(2)" v-if="user_id==$state.userInfo.user_id">删除</view>
				<view @click="reply(3)" v-if="user_id!==$state.userInfo.user_id">举报</view>
				<view class="cancel" @click="$refs.replyPopup.close()">取消</view>
			</view>
		</uni-popup>
		<!-- 举报弹窗 -->
		<uni-popup ref="reportPopup" type="bottom">
			<view class="reportPopup">
				<image src="/static/icon/close2.png" class="close" @click="$refs.reportPopup.close()" />
				<view class="title">举报评论</view>
				<view class="item first" @click="reportType=1">
					<text>广告</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==1" />
					<image src="/static/icon/select_after.png" v-if="reportType==1" />
				</view>
				<view class="item" @click="reportType=2">
					<text>色情低俗</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==2" />
					<image src="/static/icon/select_after.png" v-if="reportType==2" />
				</view>
				<view class="item" @click="reportType=3">
					<text>反动</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==3" />
					<image src="/static/icon/select_after.png" v-if="reportType==3" />
				</view>
				<view class="item" @click="reportType=4">
					<text>谣言</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==4" />
					<image src="/static/icon/select_after.png" v-if="reportType==4" />
				</view>
				<view class="item" @click="reportType=5">
					<text>欺诈或恶意营销</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==5" />
					<image src="/static/icon/select_after.png" v-if="reportType==5" />
				</view>
				<view class="item" @click="reportType=6">
					<text>谩骂</text>
					<image src="/static/icon/select_before.png" v-if="reportType!==6" />
					<image src="/static/icon/select_after.png" v-if="reportType==6" />
				</view>
				<view class="button" @click="submitReport()">提交</view>
			</view>
		</uni-popup>
		<!-- 蒙版 -->
		<view class="mask" @click="inputShow=false" v-if="inputShow" @touchmove.prevent></view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
		<!-- #ifdef H5 -->
		<uni-popup type="top" ref="shareWxPopup">
			<view class="shareWxPopup" @click="$refs.shareWxPopup.close()">
				<image :src="staticPath+'/static/icon/wx_share.png'"/>
			</view>
		</uni-popup>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				moments_image: [],
				page: 1,
				rows: 10,
				commentList: [],
				total: 1,
				moreStatus: false,
				records: 1,
				moments_id: '',
				number: 0,
				imageUrl: '',
				current: 0,
				title: '',
				is_follow: '',
				inputShow: false,
				subList: [],
				comment_content: '',
				comment_parent_id: 0,
				user_id: '', //用户id
				comment_id: '', //回复id
				reportType: 1, //举报id
				clickType: 1,
				goodsList:[],
				self:false,
				status:0,//0正常进入1分享进入
				isPlay:false,
				show:false,
				sharePath:''
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			onShareAppMessage(res){
				return {
					title: this.list.moments_content,
					path: this.sharePath,
					imageUrl: this.list.moments_image[0]
				}
			},
			// #endif
			share(){
				// #ifdef H5
				this.$refs.shareWxPopup.open()
				// #endif
				// #ifdef APP-PLUS
				uni.share({
				    provider: "weixin",
				    scene: "WXSceneSession",
				    type: 0,
				    href: this.localUrl+this.sharePath,
				    title: this.list.moments_title||this.baseName,
				    summary:this.list.moments_content,
				    imageUrl: this.list.moments_image[0],
				    success: function (res) {
				        console.log("success:" + JSON.stringify(res));
				    },
				    fail: function (err) {
				        console.log("fail:" + JSON.stringify(err));
				    }
				})
				// #endif
			},
			input(){
				this.comment_content=this.comment_content.replace(/\s+/g,""); 
			},
			clickRight(){
				if(this.self&&this.status==0){
					this.$refs.bottomPopup.open()
				}
				if(this.status==1){
					this.$refs.topPopup.open()
				}
			},
			inputClick(){
				this.inputShow=true
				this.isPlay=false
			},
			playVideo(){
				this.isPlay=true
				// #ifdef H5
				setTimeout(()=>{
					 this.$refs.video.play()
				},50)
				// #endif
			},
			submitReport() {
				this.$refs.reportPopup.close()
				this.$post('index.php?mdu=moments&ctl=Complaint&met=add&typ=json', {
					complaint_reason_id: this.reportType,
					comment_id: this.comment_id
				}).then(res => {
					if (res.status == 200) {
						this.toast(res.msg)
					} else {
						this.toast(res.msg)
					}
				})
			},
			openSelect(comment_parent_id, user_id, comment_id) {
				this.comment_parent_id = comment_parent_id
				this.user_id = user_id
				this.comment_id = comment_id
				this.$refs.replyPopup.open()
			},
			send() {
				if(!this.$state.hasLogin){
					this.jump('/index/login')
				}else{
					if (this.comment_content !== '') {
						var comment_content=this.comment_content
						this.comment_content = ''
						this.inputShow = false
						this.$post('index.php?mdu=moments&ctl=Comment&met=add&typ=json', {
							moments_id: this.moments_id,
							comment_content: comment_content,
							comment_parent_id: this.comment_parent_id
						}).then(res => {
							if (res.status == 200) {
								this.commentList = []
								this.subList = []
								this.toast('发布成功')
								this.getComment()
							} else {
								this.toast(res.msg)
							}
						})
					}
				}
			},
			openImage(index) {
				uni.previewImage({
					urls: this.moments_image,
					current: index
				})
			},
			more(comment_id, comment_parent_id, index) {
				this.$post('index.php?mdu=moments&ctl=Comment&met=lists&typ=json', {
					comment_id: comment_id,
					comment_parent_id: comment_parent_id,
					page: 1,
					rows: 50
				}).then(res => {
					this.commentList[index].moments_comment_reply.show = false
					this.commentList.splice(0, 0)
					this.subList[index] = res.data.items
				})
			},
			focus(user_id) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
						up_user_id: user_id
					}).then(res => {
						if (res.status == 200) {
							this.list.is_follow = res.data.follow_id
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeFocus(is_follow) {
				if(this.$state.hasLogin){
					this.isPlay=false
					this.clickType = 1
					this.is_follow = is_follow
					this.title = "确定不再关注?"
					this.$refs.centerPopup.show()
				}else{
					this.jump('/index/login')
				}
			},
			reply(type) {
				this.$refs.replyPopup.close()
				if(this.$state.hasLogin){
					if (type == 1) {
						this.inputShow = true
					} else if (type == 2) {
						this.clickType = 2
						// #ifndef APP-PLUS
						this.title = "确定删除评论吗?"
						this.$refs.centerPopup.show()
						// #endif
						// #ifdef APP-PLUS
						this.confirmClick()
						// #endif
					} else {
						this.$refs.reportPopup.open()
					}
				}else{
					this.jump('/index/login')
				}
			},
			deleteMoments() {
				this.$refs.bottomPopup.close()
				this.clickType = 3
				// #ifdef APP-PLUS
				this.confirmClick()
				// #endif
				// #ifndef APP-PLUS
				this.$refs.centerPopup.show()
				this.title = "确定删除动态吗?"
				// #endif
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if (this.clickType == 1) {
					this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
						follow_id: this.is_follow
					}).then(res => {
						if (res.status == 200) {
							this.list.is_follow = 0
						} else {
							this.toast(res.msg)
						}
					})
				} else if (this.clickType == 2) {
					this.$post('index.php?mdu=moments&ctl=Comment&met=remove&typ=json', {
						comment_id: this.comment_id
					}).then(res => {
						if (res.status == 200) {
							this.subList = []
							this.commentList = []
							this.toast('删除成功')
							this.getComment()
						} else {
							this.toast(res.msg)
						}
					})
				} else {
					this.$post('index.php?mdu=moments&ctl=Base&met=remove&typ=json', {
						moments_id: this.moments_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('删除成功')
							setTimeout(()=>{
								this.reLaunch('/find/person?user_id=' + this.list.user_id)
							},500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			like(id, index, index2, e) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=CommentLike&met=add&typ=json', {
						comment_id: id
					}).then(res => {
						if (res.status == 200) {
							if (e == 1) {
								this.commentList[index].is_like = res.data.like_id
							} else if (e == 2) {
								this.commentList[index].moments_comment_reply.items[index2].is_like = res.data.like_id
							} else {
								this.subList[index][index2].is_like = res.data.like_id
								this.subList.splice(0, 0)
							}
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeLike(id, index, index2, e) {
				this.$post('index.php?mdu=moments&ctl=CommentLike&met=remove&typ=json', {
					like_id: id
				}).then(res => {
					if (res.status == 200) {
						if (e == 1) {
							this.commentList[index].is_like = 0
						} else if (e == 2) {
							this.commentList[index].moments_comment_reply.items[index2].is_like = 0
						} else {
							this.subList[index][index2].is_like = 0
							this.subList.splice(0, 0)
						}
					}
				})
			},
			articleLike(id) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Like&met=add&typ=json', {
						moments_id: id
					}).then(res => {
						if (res.status == 200) {
							this.list.is_like = res.data.like_id
							this.list.moments_like_count++
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			articleRemoveLike(id) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Like&met=remove&typ=json', {
						like_id: id
					}).then(res => {
						if (res.status == 200) {
							this.list.is_like = 0
							this.list.moments_like_count--
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			collect(id) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Collection&met=add&typ=json', {
						moments_id: id
					 }).then(res => {
						if (res.status == 200) {
							this.list.is_collect = res.data.collection_id
							this.list.moments_collection_count++
						}
					})
				}else{
				    this.jump('/index/login')
				}
			},
			removeCollect(id) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Collection&met=remove&typ=json', {
						collection_id: id
					}).then(res => {
						if (res.status == 200) {
							this.list.is_collect = 0
							this.list.moments_collection_count--
						}
					})
				}else{
				    this.jump('/index/login')
				}
			},
			getDetail() {
				this.$get('index.php?mdu=moments&ctl=Base&met=detail&typ=json', {
					moments_id: this.moments_id
				}).then(res => {
					this.list = res.data
					this.moments_image = this.list.moments_image
					this.number = this.moments_image.length
					this.goodsList=this.list.moments_product
					if(this.$state.hasLogin){
						if(this.list.user_id==this.$state.userInfo.user_id){
							this.self=true
						}
					}
					this.getComment()
					if(this.$state.hasLogin){
						this.sharePath='/pages/find/findDetail?status=1&moments_id='+this.moments_id+'&invite='+this.$state.userInfo.user_id
					}else{
						this.sharePath='/pages/find/findDetail?status=1&moments_id='+this.moments_id
					}
					// #ifdef H5
					var info={
						title:this.list.moments_title||this.baseName,
						desc:this.list.moments_content,
						link:this.localUrl+this.sharePath,
						imgUrl:this.list.moments_image[0]
					}
					this.wechatShare(info)	
					// #endif
				})
			},
			getComment(moments_id) {
				this.$get('index.php?mdu=moments&ctl=Comment&met=lists&typ=json', {
					moments_id: this.moments_id,
					rows: this.rows,
					page: this.page
				}).then(res => {
					this.show=true
					this.records = res.data.records
					this.total = res.data.total
					this.commentList = this.commentList.concat(res.data.items)
					for (var i in this.commentList) {
						this.commentList[i].moments_comment_reply.show = true
					}
					if (this.page < this.total) {
						this.moreStatus = true
					} else {
						this.moreStatus = false
					}
				})
			},
			loadMore(){
				this.page++
				this.getComment()
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.moments_id = e.moments_id
			this.getDetail()
			if (e.invite>0) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.invite
					})
				}
			} 
			if(e.status==1){
				this.status=1
			}
		}
	}
</script>

<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		padding: 30upx 0 130upx 0;
		.mainBox {
			border-bottom: 1upx solid #F1F1F1;
			padding: 0 20upx;
			.headerBox {
				margin: 0 4upx 40upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				position: relative;
				image {
					width: 64upx;
					height: 64upx;
					border-radius: 50%;
					margin: 0 16upx 0 0;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
				}
				.info {
					margin: 5upx 0 0 0;
					font-size: 28upx;
					.time {
						color: #999999;
						font-size: 20upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						width: 450upx;
					}
				}
				.focus {
					color: $mainColor;
					font-size: 26upx;
					background-color: #F5F5F5;
					border-radius: 20upx;
					height: 60upx;
					width: 144upx;
					display: flex;
					align-items: center;
					justify-content: center;
					position: absolute;
					right: 0;
				}

				.after {
					color: #333;
				}
			}
			.text {
				font-size: 28upx;
				.title {
					font-weight: bold;
					font-size: 30upx;
				}
				.topicBox{
					display: flex;
					align-items: center;
					flex-wrap: wrap;
					.topic{
						margin: 10upx 15upx 0 0;
						background-color: #eeeeee;
						border-radius: 20upx;
						padding: 2upx 15upx;
						color: #7499CE;
						display: flex;
						align-items: center;
						justify-content: center;
						image{
							width: 32upx;
							height: 32upx;
						}
					}
				}
				.video {
					margin: 10upx 0;
					width: 710upx;
					height: 710upx;
					position: relative;
					.img-cache{
						width: 710upx;
						height: 710upx;
					}
					.button{
						left: 50%;
						top:50%;
						transform: translate(-50%,-50%);
						position: absolute;
						width: 130upx;
						height: 130upx;
					}
				}
				video{
					margin: 10upx 0 0 0;
					width: 710upx;
					height: 710upx;
				}
				.img {
					margin: 15upx 0 0 0;
					image {
						width: 710upx;
						height: 710upx;
					}
				}
				.imgB {
					display: flex;
					flex-wrap: wrap;
					justify-content: space-between;
					margin: 20upx 0 0 0;

					image {
						width: 348upx;
						height: 348upx;
					}
				}

				.imgC {
					
					width: 725upx;
					display: flex;
					flex-wrap: wrap;
					margin: 20upx 0 0 0;

					image {
						width: 230upx;
						height: 230upx;
						margin: 0 10upx 0 0;
					}
				}

				.time {
					color: #999999;
					font-size: 20upx;
					margin: 26upx 0;
				}
			}
		}

		.commentBox {
			margin: 0 0 20upx 0;
			padding: 0 20upx;

			.title {
				color: #999999;
				font-size: 24upx;
				margin: 46upx 0 10upx;
			}

			.comment {
				margin: 0 0 20upx 0;

				.box {
					display: flex;

					image {
						width: 50upx;
						height: 50upx;
						border-radius: 50%;
						margin: 32upx 20upx 0 0;
					}

					.right {
						border-bottom: 1upx solid #F1F1F1;

						.first {
							width: 640upx;
							box-sizing: border-box;
							padding: 26upx 90upx 10upx 0;
							position: relative;
							font-size: 28upx;
							color: #999999;

							.name {
								display: flex;
								align-items: center;
								height: 40upx;

								view {
									margin: 0 0 0 15upx;
									padding: 0upx 10upx;
									height: 30upx;
									line-height: 30upx;
									font-size: 20upx;
									color: #333;
									background-color: #eee;
									border-radius: 20upx;
								}
							}

							.content {
								color: #333333;
								margin: 0 0 12upx 0;

								text {
									font-size: 20upx;
									color: #999;
									margin: 0 0 0 20upx;
								}
							}

							image {
								position: absolute;
								right: 0upx;
								top: 32upx;
								height: 36upx;
								width: 36upx;
							}
						}

						.second {
							.subContent {
								position: relative;
								display: flex;
								font-size: 24upx;

								image {
									width: 40upx;
									height: 40upx;
									border-radius: 50%;
									margin: 0 20upx 0 0;
								}
								.subright {
									width: 520upx;
									box-sizing: border-box;
									font-size: 28upx;
									color: #999999;
									.name {
										display: flex;
										align-items: center;
										height: 40upx;
										view {
											margin: 0 0 0 15upx;
											padding: 0upx 10upx;
											height: 30upx;
											line-height: 30upx;
											font-size: 20upx;
											color: #333;
											background-color: #eee;
											border-radius: 20upx;
										}
									}

									.content {
										margin: 0 0 15upx 0;
										color: #333333;
										word-break:break-all;
										.toReply {
											color: #999;
											margin: 0 10upx;
										}
										.time {
											font-size: 20upx;
											color: #999;
											margin: 0 0 0 20upx;
										}
									}
									image {
										position: absolute;
										right: 0upx;
										top: 32upx;
										height: 36upx;
										width: 36upx;
									}
								}
							}
							.moreButton {
								color: #507daf;
								font-size: 28upx;
								padding: 0 0 20upx 60upx;
							}
						}
					}
				}
			}
			.loadMore{
				text-align: center;
				font-size: 28upx;
				color: #507daf;
			}
		}
		.goodsBox{
			padding:0 20upx;
			.title{
				text-align: center;
				font-size: 32upx;
				margin: 40upx 0 20upx 0;
				font-weight: 550;
			}
			.goodsList{
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				.goodContent{
					width: 348upx;
					margin: 0 0 20upx 0;
					box-shadow: 2upx 2upx 4upx rgba(0, 0, 0, 0.1);
					border-radius: 10upx;
					image{
						width: 348upx;
						height: 348upx;
						border-radius: 10upx 10upx 0 0;
					}
					.name{
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.price {
						color: $redColor;
						font-size: 32upx;
						font-weight: bold;
						padding: 0 6upx 6upx;
						text {
							font-size: 24upx;
						}
					}
				}
			}
		}

		.bottomContainer {
			display: flex;
			align-items: center;
			justify-content: space-between;
			height: 100upx;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			z-index: 200;
			width: 100%;
			box-shadow: 0 4upx 20upx rgba(0, 0, 0, 0.1);

			.left {
				width: 226upx;
				height: 64upx;
				position: relative;
				margin: 0 0 0 20upx;
				image {
					width: 32upx;
					height: 32upx;
					position: absolute;
					right: 0;
					top: 50%;
					left: 20upx;
					transform: translateY(-50%);
				}
				input {
					font-size: 28upx;
					width: 300upx;
					height: 64upx;
					line-height: 64upx;
					border-radius: 20upx;
					background-color: #F5F5F5;
					padding: 0 0 0 20upx;
					box-sizing: border-box;
				}
			}
			.right {
				display: flex;
				margin: 0 20upx 0 0;
				.heart {
					width: 100upx;
					display: flex;
					align-items: center;
					text {
						margin: 0 0 0 10upx;
						font-size: 32upx;
					}
					image {
						width: 40upx;
						height: 40upx;
					}
				}
				.share{
					width: 70upx;
					image {
						width: 34upx;
						height: 30upx;
					}
				}
			}
		}

		.after {
			.left {
				input {
					width: 600upx;
				}
			}

			.right {
				font-size: 28upx;
				padding: 0 20upx 0 0;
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
		.bottomPopup {
			height: 270upx;
			background-color: #fff;
			padding: 50upx 0 0 0;
			text-align: center;
			.icon {
				line-height: 100upx;
				border: 1px solid #999;
				height: 100upx;
				width: 100upx;
				border-radius: 50%;
				margin: 0 0 20upx 50upx;
			}
			.delete {
				margin: 0 0 20upx 50upx;
				width: 100upx;
				font-size: 28upx;
			}

			.cancel {
				border-top: 1upx solid #d8d8d8;
				font-size: 32upx;
				line-height: 80upx;
				height: 80upx;
			}
		}

		.replyPopup {
			view {
				background-color: #fff;
				height: 90upx;
				text-align: center;
				line-height: 90upx;
				margin: 10upx 20upx 20upx 20upx;
				border-radius: 0 0 10upx 10upx;
				font-size: 36upx;
			}

			view:first-child {
				margin: 0 20upx -10upx;
				border-radius: 10upx 10upx 0 0;
				border-bottom: 1upx solid #d8d8d8;
			}

			view:last-child {
				border-radius: 10upx;
			}
		}

		.reportPopup {
			height: 792upx;
			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			font-size: 32upx;

			.close {
				width: 30upx;
				height: 30upx;
				position: absolute;
				right: 30upx;
				top: 20upx;
			}

			.title {
				text-align: center;
				padding: 20upx 0;
			}

			.item {
				height: 92upx;
				margin: 0 0 0 20upx;
				border-top: 1upx solid #F8F8F8;
				display: flex;
				align-items: center;
				justify-content: space-between;

				image {
					width: 44upx;
					height: 44upx;
					margin: 0 22upx 0 0;
				}
			}

			.first {
				border: none;
			}

			.button {
				width: 678upx;
				height: 76upx;
				background: $mainColor;
				border-radius: 43upx;
				position: fixed;
				bottom: 14upx;
				left: 50%;
				transform: translateX(-50%);
				color: #fff;
				line-height: 76upx;
				text-align: center;
				font-size: 28upx;
			}
		}
	}
</style>
