<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar border :title="userList.user_nickname||'个人主页'"  :leftIcon="self?'bars':'back'"  @clickLeft="openSelect"  :default="false"/>
		<!-- #endif -->
		<view class="userBox">
			<view class="header">
				<image :src="userList.user_avatar"  class="avator" mode="aspectFill"/>
				<view class="right">
					<view class="itemBox">
						<view class="item" @click="goUrl()">
							<view class="number">{{userList.follow_count||0}}</view>
							<view>关注</view>
						</view>
						<view class="item" @click="navTo('/find/fansList?user_id='+userList.user_id)">
							<view class="number">{{userList.fan_count||0}}</view>
							<view>粉丝</view>
						</view>
						<view class="item">
							<view class="number">{{(userList.like_count+userList.collect_count)||0}}</view>
							<view>获赞与收藏</view>
						</view>
					</view>
					<view class="setBox">
						<view  @click="navTo('/user/userInfo?user_id='+user_id)" v-if="self">编辑资料</view>
						<view  @click="focus()" v-if="!self&userList.is_follow==0" class="focus">关注</view>
						<view  @click="navTo('/user/chat?user_id='+user_id+'&user_nickname='+userList.user_nickname)" v-if="!self&userList.is_follow>0">发消息</view>
						<view  @click="navTo('/user/set')" v-if="self"><image src="/static/icon/set3.png"/></view>
						<view  @click="navTo('/user/chat?user_id='+user_id+'&user_nickname='+userList.user_nickname)" v-if="!self&userList.is_follow==0" class="removeFocus"><image src="/static/icon/message.png"/></view>
						<view  @click="removeFocus()" v-if="!self&userList.is_follow>0" class="removeFocus"><image src="/static/icon/remove.png"/></view>
					</view>
				</view>
			</view>
			<view class="sign">{{userList.user_sign||"这家伙很神秘啊，什么也没写"}}</view>
		</view>
		<view class="kong"></view>

		<view class="userSource">
			<view class="tabBox">
				<xzw-tab v-model="current" :tabs="items" @change="change"   activeColor="#333"  :lineColor="$mainColor"/>
			</view>
			<view :class="self?'main':'main main2'">
				<view class="title" v-if="current==0&moments.length>0||current==0&draft.length>0">
					<view  :class="type==1?'active':''" @click="changeType(1)">全部动态<text>({{moments.length}})</text></view>
					<view v-if="draft.length>0" :class="type==0?'active':''" @click="changeType(0)">本地草稿<text>({{draft.length}})</text></view>
				</view>
				<view class="momentsBox" v-if="current==0&type==1">
					<view class="content" v-for="(item,index) in moments" :key="index">
						<view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
							<image  :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="logo"/>
							<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''"/>
						</view>
						
						<view class="text">{{item.moments_title}}</view>
						<view class="info">
							<view class="left">
								<image :src="item.user_avatar"  mode="aspectFill"/>
								<view>{{item.user_nickname}}</view>
							</view>
							<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0" class="nolike"/>
							<image src="/static/icon/heart.png"  @click='removeLike(item.is_like,index)' v-if="item.is_like!=0" class="like"/>
						</view>
					</view>
				</view>
				<!-- 草稿 -->
				<view class="momentsBox" v-if="current==0&type==0">
					<view class="content" v-for="(item,index) in draft" :key="index">
						<view class="img" @click="jump('/find/write?moments_id='+item.moments_id)">
							<image :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="logo"/>
							<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''"/>
						</view>
						<view class="info">
							<view class="left">
								<view>{{item.moments_time.slice(5,16)}}</view>
							</view>
							<uni-icons type="trash" size="16" color="#999" @click='deleteMoments(item.moments_id)'/>
						</view>
					</view>
				</view>
				<view class="title" v-if="current==1&collects.length>0">
					<view>全部收藏<text>({{collects.length}})</text></view>
				</view>
				<view class="collectsBox" v-if="current==1">
					<view class="content" v-for="(item,index) in collects" :key="index">
						<view class="header">
							<image :src="item.user_avatar" @click="jump('/find/person?user_id='+item.user_id)"  mode="aspectFill"/>
							<view class="info">
								<view>{{item.user_nickname}}</view>
								<view class="time">{{item.difference_time==0?'刚刚':item.difference_time.length>2?item.difference_time:item.difference_time+'小时前'}}</view>
							</view>
						</view>
						<view class="text">
							<view class="cont">{{item.moments_content}}</view>
							<view :class="item.moments_image.length==1?'img':item.moments_image.length==2||item.moments_image.length==4?'imgB':'imgC'" @click="jump('/find/findDetail?moments_id='+item.moments_id)" v-if="item.moments_video==''">
								<view v-for="(item2,index2) in item.moments_image" :key="index2">
									<image :src="toImgSize(item2,300)" mode="aspectFill"/>
								</view>
							</view>
							<view class="video"  @click="jump('/find/findDetail?moments_id='+item.moments_id)" v-if="item.moments_video!==''">
								<image :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="logo"/>
								<image src="/static/icon/play.png" class="button"/>
							</view>						
						</view>
					</view>
				</view>
				
				<view class="title" v-if="current==2&likes.length>0">
					<view>全部点赞<text>({{likes.length}})</text></view>
				</view>
				<view class="collectsBox" v-if="current==2">
					<view class="content" v-for="(item,index) in likes" :key="index">
						<view class="header">
							<image :src="item.user_avatar" @click="jump('/find/person?user_id='+item.user_id)"  mode="aspectFill"/>
							<view class="info">
								<view>{{item.user_nickname}}</view>
								<view class="time">{{item.difference_time==0?'刚刚':item.difference_time.length>2?item.difference_time:item.difference_time+'小时前'}}</view>
							</view>
						</view>
						<view class="text">
							<view class="cont">{{item.moments_content}}</view>
							<view :class="item.moments_image.length==1?'img':item.moments_image.length==2||item.moments_image.length==4?'imgB':'imgC'" @click="jump('/find/findDetail?moments_id='+item.moments_id)" v-if="item.moments_video==''">
								<view v-for="(item2,index2) in item.moments_image" :key="index2">
									<image :src="toImgSize(item2,300)" mode="aspectFill" lazy-load />
								</view>
							</view>
							<view class="video"  @click="jump('/find/findDetail?moments_id='+item.moments_id)" v-if="item.moments_video!==''">
								<image :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="logo"/>
								<image src="/static/icon/play.png" class="button"/>
							</view>
						</view>
					</view>
				</view>
				
				<view class="empty" v-if="records==0&current==0&type==1"><image src="/static/icon/empty.png"/><view>还没有发布过动态哦</view></view>
				<view class="empty" v-if="draftRecords==0&current==0&type==0"><image src="/static/icon/empty.png"/><view>还没有动态哦</view></view>
				<view class="empty" v-if="collectsRecords==0&current==1"><image src="/static/icon/empty.png"/><view>还没有收藏的动态哦</view></view>
				<view class="empty" v-if="likesRecords==0&current==2"><image src="/static/icon/empty.png"/><view>还没有赞过动态哦</view></view>
			</view>
		</view>
		<!-- 二次确认 -->
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
		<!-- 底部栏 -->
		<view class="bottomContainer" v-if="self">
			<view @click="reLaunch('/find/find')">首页</view>
			<view @click="reLaunch('/index/index')">商城</view>
			<view><text @click="jump('/find/write')">+</text></view>
			<view @click="jump('/find/message')">消息</view>
			<view>我</view>
		</view>
		<!-- 左侧弹窗 -->
		<uni-popup ref="selectPopup" type="left">
			<view class="selectPopup">
				<view class="title">更多</view>
				<view @click="jump('/goods/car')"><image src="/static/icon/car2.png"/>购物车</view>
				<view @click="jump('/order/orderList?id=0')"><image src="/static/icon/order.png"/>订单</view>
				<view @click="jump('/user/set')"><image src="/static/icon/set3.png"/>设置</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				userList: [],
				items: ['动态', '收藏', '赞过'],
				current: 0,
				user_id: '',
				title: '',
				is_follow: '',
				self:false,//是否是自己
				type:1,//1动态0草稿
				moments: [],
				momentsTotal: 1,
				momentsPage: 1,
				records:1,
				collects: [],
				collectsTotal: 1,
				collectsPage: 1,
				collectsRecords:1,
				likes: [],
				likeTotal: 1,
				likesPage: 1,
				likesRecords:1,
				draft:[],//草稿
				draftRecords:1,
				draftTotal:1,
				draftPage:1,
				rows:10,
			}
		},
		methods: {
			goUrl(){
				if(this.self){
					this.navTo('/find/focusList?user_id='+this.userList.user_id)
				}else{
					this.navTo('/find/focusList?user_id='+this.user_id)
				}
			},
			deleteMoments(moments_id) {
				this.$refs.centerPopup.show()
				this.title = "确定删除动态吗?"
				this.moments_id=moments_id
			},
			changeType(e){
				if(this.type!==e){
					this.type=e
				}
			},
			openSelect(){
				if(this.self){
					this.$refs.selectPopup.open()
				}else{
					this.goback()
				}
			},
			change(e) {
				this.current = e
				if (this.current == 0&this.moments.length == 0) {
					this.getMoments()
				} 
				if (this.current == 1&this.collects.length == 0) {
					this.getCollect()
				} 
				if(this.current == 2&this.likes.length == 0) {
					this.getLike()
				}
			},
			like(id, index) {
				this.$post('index.php?mdu=moments&ctl=Like&met=add&typ=json', {
					moments_id: id
				}).then(res => {
					if (res.status == 200) {
						this.moments[index].is_like = res.data.like_id
						this.moments[index].moments_like_count++
					}
				})
			},
			removeLike(id, index) {
				this.$post('index.php?mdu=moments&ctl=Like&met=remove&typ=json', {
					like_id: id
				}).then(res => {
					if (res.status == 200) {
						this.moments[index].is_like = 0
						this.moments[index].moments_like_count--
					} 
				})
			},
			focus(user_id) {
				this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
					up_user_id: this.userList.user_id
				}).then(res => {
					if (res.status == 200) {
						this.userList.is_follow = res.data.follow_id
						this.userList.fan_count++
						this.toast('关注成功')
					} else {
						this.toast(res.msg)
					}
				})
			},
			removeFocus(is_follow) {
				this.$refs.centerPopup.show()
				this.title = "确定不再关注?"
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if(this.type==0){
					this.$post('index.php?mdu=moments&ctl=Base&met=remove&typ=json', {
						moments_id: this.moments_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('删除成功')
							this.draftPage=1
							this.draft=[]
							this.getDraft()
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
						follow_id: this.userList.is_follow
					}).then(res => {
						if (res.status == 200) {
							this.userList.is_follow = 0
							this.userList.fan_count--
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			getUser() {
				this.$post('index.php?mdu=moments&ctl=Base&met=user&typ=json', {
					user_id: this.user_id
				}).then(res => {
					this.userList = res.data
					this.userList.user_avatar=this.toImgSize(this.userList.user_avatar,200)
				})
			},
			//动态
			getMoments() {
				this.$post('index.php?mdu=moments&ctl=Base&met=lists&typ=json&kind=self', {
					user_id: this.user_id,
					page: this.momentsPage,
					rows:this.rows,
					moments_draft:1
				}).then(res => {
					this.records=res.data.items.length
					this.momentsTotal = res.data.total
					this.moments = this.moments.concat(res.data.items)
				})
			},
			getDraft(){
				this.$post('index.php?mdu=moments&ctl=Base&met=lists&typ=json&kind=self', {
					user_id: this.user_id,
					page: this.draftPage,
					rows:this.rows,
					moments_draft:0
				}).then(res => {
					this.draftRecords=res.data.items.length
					this.draftTotal = res.data.total
					this.draft = this.draft.concat(res.data.items)
					if(this.draftRecords==0){
						this.type=1
					}
				})
			},
			getCollect() {
				if(this.self){
					var to_user_id=''
				}else{
					var to_user_id=this.user_id
				}
				this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json&kind=collect', {
					to_user_id: to_user_id,
					page: this.collectsPage,
					rows:10
				}).then(res => {
					this.collectsRecords=res.data.items.length
					this.collectsTotal = res.data.total
					this.collects = this.collects.concat(res.data.items)
				})
			},
			getLike(){
				if(this.self){
					var user_id=''
				}else{
					var user_id=this.user_id
				}
				this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json&kind=like', {
					user_id: user_id,
					page: this.likesPage,
					rows:10
				}).then(res => {
					this.likesRecords=res.data.items.length
					this.likesTotal = res.data.total
					this.likes = this.likes.concat(res.data.items)
				})
			}
		},
		onReachBottom() {
			if (this.current == 0 & this.momentsPage < this.momentsTotal&this.type==1) {
				this.momentsPage++
				this.getMoments()
			}
			if (this.current == 0 & this.draftPage < this.draftTotal&this.type==0) {
				this.draftPage++
				this.getDraft()
			}
			if (this.current == 1 & this.collectsPage < this.collectsTotal) {
				this.collectsPage++
				this.getCollect()
			}
			if (this.current == 2 & this.likesPage < this.likesTotal) {
				this.likesPage++
				this.getLike()
			}
		},
		onShow(){
			if(this.$state.hasLogin){
				this.getUser()
			}
		},
		onLoad(e) {
			this.ifParam(e)
			if(this.$state.hasLogin){
				this.user_id = e.user_id
				if(this.user_id==this.$state.userInfo.user_id){
					this.self=true
					this.getDraft()
				}else{
					this.items=['动态', '收藏']
				}
				this.getMoments()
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
	page {
		background-color: #fff;
	}
	.container {
		padding: 20upx 0 0 0;
		.userBox {
			padding: 0 0 30upx;
			.header {
				height: 180upx;
				display: flex;
				.avator {
					border: 4upx solid #FFFFFF;
					box-sizing: border-box;
					margin: 0 20upx 0 30upx;
					width: 168upx;
					height: 168upx;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
					border-radius: 50%;
				}
				.right{
					margin: 10upx 0 0 0;
					width: 520upx;
					.itemBox{
						padding: 0 0 0 50upx;
						display: flex;
						.item {
							height: 100upx;
							text-align: center;
							width: 190upx;
							color: #999999;
							font-size: 24upx;
							.number {
								font-size: 36upx;
								color: #333333;
							}
						}
					}
					.setBox{
						display: flex;
						view:first-child{
							border: 1px solid #d8d8d8;
							width: 360upx;
							height: 58upx;
							border-radius: 29upx;
							font-size: 28upx;
							display: flex;
							align-items: center;
							justify-content: center;
							margin: 0 24upx 0 30upx;
						}
						.focus{
							border: none;
							background-color: $mainColor;
							color: #fff;
						}
						view:last-child{
							border: 1px solid #d8d8d8;
							width: 96upx;
							height: 58upx;
							border-radius: 29upx;
							display: flex;
							align-items: center;
							justify-content: center;
							image{
								width: 40upx;
								height: 40upx;
							}
						}
					}
				}
			}
			.sign {
				margin: 30upx 40upx 0;
				font-size: 24upx;
			}
		}
		.kong {
			background-color: #F5F5F5;
			height: 20upx;
		}

		.userSource {
			.tabBox {
				background-color: #fff;
				padding: 0 120upx;
				box-sizing: border-box;
				position: sticky;
				width: 100%;
				/* #ifdef MP-WEIXIN */
				top:0;
				/* #endif */
				/* #ifdef APP-PLUS */
				top:calc(80upx + var(--status-bar-height));
				/* #endif */
				/* #ifdef H5 */
				top:80upx;
				/* #endif */
				z-index: 100;
				border-bottom: 1upx solid #f5f5f5;
			}

			.main {
				padding: 0 0 100upx 0;
				.title {
					padding: 0 20upx;
					margin: 0 0 20upx 0;
					display: flex;
					align-items: center;
					height: 80upx;
					border-bottom: 1upx solid #f5f5f5;
					view {
						padding: 0 15upx;
						font-size: 24upx;
						height: 50upx;
						line-height: 50upx;
						text-align: center;
						border-radius: 30upx;
						margin: 0 20upx 0 0;
						text{
							margin: 0 0 0 10upx;
						}
					}
					.active{
						background-color: #f3f3f3;
					}
				}

				.momentsBox {
					display: flex;
					flex-wrap: wrap;
					justify-content: space-between;
					margin: 0 20upx;
					.content {
						border-radius: 20upx;
						width: 344upx;
						margin: 0 0 15upx 0;
						box-shadow:2upx 4upx 6upx rgba(0,0,0,.1);
						.img {
							width: 344upx;
							height: 400upx;
							position: relative;
							.logo{
								border-radius: 20upx;
								width: 344upx;
								height: 400upx;
							}
							.button{
								top:50%;
								left: 50%;
								transform: translate(-50%,-50%);
								position: absolute;
								height: 70upx;
								width: 70upx;
							}
						}
						.text {
							font-size: 24upx;
							padding: 10upx 18upx 0;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.info {
							width: 344upx;
							padding: 10upx 18upx;
							box-sizing: border-box;
							display: flex;
							align-items: center;
							justify-content: space-between;
							.left {
								display: flex;
								align-items: center;
								justify-content: space-between;
								font-size: 24upx;
								view{
									max-width: 180upx;
									overflow: hidden;
									white-space: nowrap;
									text-overflow: ellipsis;
								}
								image {
									width: 56upx;
									height: 56upx;
									border-radius: 50%;
									margin: 0 10upx 0 0;
								}
							}
							.like,.nolike{
								height: 36upx;
								width: 36upx;
							}
						}
					}
				}

				.collectsBox {
					margin: 0 20upx;
					.content {
						background-color: #fff;
						padding: 0 20upx  20upx 0;
						margin: 0 0 8upx 0;
						box-sizing: border-box;
						.header {
							display: flex;
							align-items: center;
							height: 100upx;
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
								}
							}
						}

						.text {
							.cont {
								margin: 10upx 0;
								font-size: 28upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}

							.img {
								margin: 20upx 0 0 0;
								image {
									width: 460upx;
									height: 460upx;
								}
							}

							.imgB {
								width: 710upx;
								display: flex;
								flex-wrap: wrap;
								justify-content: space-between;
								margin: 20upx 0 0 0;
								image {
									width: 350upx;
									height: 350upx;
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
							.video {
								margin: 20upx 0 0 0;
								width: 460upx;
								height: 460upx;
								position: relative;
								.logo{
									border-radius: 10upx;
									width: 460upx;
									height: 460upx;
								}
								.button{
									top:50%;
									left: 50%;
									transform: translate(-50%,-50%);
									position: absolute;
									height: 70upx;
									width: 70upx;
								}
							}
						}

						.bottom {
							image {
								width: 22upx;
								height: 26upx;
							}
						}
					}
				}
				.empty{
					text-align: center;
					margin: 220upx 0 0 0;
					font-size: 28upx;
					image{
						margin: 0 0 20upx 0;
						width: 66upx;
						height: 66upx;
					}
				}
			}
			.main2{
				padding: 0 0 20upx 0;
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
			view:nth-child(5){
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
		.selectPopup{
			padding: 100upx 0 0 0;
			z-index: 300;
			width: 300upx;
			height: 100%;
			background-color: #fff;
			view{
				font-size: 32upx;
				margin: 20upx 0 50upx 60upx;
				display: flex;
				align-items: center;
				image{
					height: 32upx;
					width: 32upx;
					margin: 0 10upx 0 0;
				}
			}
			.title{
				font-size: 40upx;
				font-weight: bold;
			}
		}
	}
</style>
