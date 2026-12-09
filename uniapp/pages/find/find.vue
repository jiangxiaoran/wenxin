<template>
	<view :class="!showCate?'container':'container container2'">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar />
		<!-- #endif -->
		<view class="topBox">
			<image :src="avator||'/static/icon/header.png'" class="avator"
				@click="navTo('/find/person?user_id='+$state.userInfo.id)" mode="aspectFill" />
			<view class="tabLine">
				<view :class="{active:current==0}" @click="change(0)">关注</view>
				<view :class="{active:current==1}" @click="change(1)">发现</view>
				<view :class="{active:current==2}" @click="change(2)">本地</view>
				<view :class="{active:current==3}" @click="change(3)">视频</view>
			</view>
			<view class="right">
				<image src="/static/icon/message.png" class="message" @click="navTo('/find/message')" />
				<image src="/static/icon/search2.png" class="search" @click="navTo('/find/search?type='+current)" />
				<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
			</view>
		</view>
		<!-- 动态分类 -->
		<view class="tabBox" v-if="showCate">
			<xzw-tab v-model="current2" :tabs="items2" @change="change2($event)" lineColor="transparent"
				fontSize="26rpx" activeFontSize="26rpx" :scroll="isScroll" />
		</view>
		<!-- 关注 -->
		<view class="main" v-if="current==0">
			<view class="content" v-for="(item,index) in list[current]" :key="index">
				<view class="header">
					<xzw-imgcache :src="toImgSize(item.user_avatar)"
						@click="navTo('/find/person?user_id='+item.user_id)" mode="aspectFill" />
					<view class="info">
						<view>{{item.user_nickname}}</view>
						<view class="time">
							{{item.difference_time==0?'刚刚':item.difference_time.length>2?item.difference_time:item.difference_time+'小时前'}}
						</view>
					</view>
				</view>
				<view class="text" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<view class="title">{{item.moments_title}}</view>
					<view>{{item.moments_content}}</view>
					<view
						:class="item.moments_image.length==1?'img':item.moments_image.length==2||item.moments_image.length==4?'imgB':'imgC'"
						v-if="item.moments_video==''">
						<view v-for="(item2,index2) in item.moments_image" :key="index2">
							<xzw-imgcache :src="toImgSize(item2,300)" mode="aspectFill" lazy-load />
						</view>
					</view>
					<view class="video" @click="jump('/find/findDetail?moments_id='+item.moments_id)"
						v-if="item.moments_video!==''">
						<xzw-imgcache :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="img-cache" />
						<image src="/static/icon/play.png" class="button" />
					</view>
				</view>
				<view class="bottom">
					<view class="left">
						<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
							class="nolike" />
						<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)'
							v-if="item.is_like!=0" class="like" />
						{{item.moments_like_count}}
					</view>
				</view>
			</view>
		</view>
		<!-- 发现 -->
		<view class="mainB" v-if="current==1&&more=='no'">
			<!-- <waterfall column-count="2" column-width="auto" show-scrollbar="false">
			    <cell v-for="(item,index) in list[current]" :key="index"  class="content">
			     <view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
			     	<xzw-imgcache :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="img-cache"/>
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
			    </cell>
			  </waterfall> -->
			  
			<!--  <view class="waterfall-box h-flex-x h-flex-2">
			  	<view>
			  		<helang-waterfall 
			  			v-for="(item,index) in list[current]" 
			  			:key="index" 
			  			:params="item" 
			  			tag="left"
			  			:index="index"
			  			@height="onHeight"
			  			@click="onClick"
			  		></helang-waterfall>
			  	</view>
			  	<view>
			  		<helang-waterfall 
			  			v-for="(item,index) in list[current]" 
			  			:key="index" 
			  			:params="item" 
			  			@height="onHeight"
			  			@click="onClick"
			  			tag="right"
			  			:index="index"
			  		></helang-waterfall>
			  	</view>
			  </view> -->
			  
			<view class="content" v-for="(item,index) in list[current]" :key="index" v-if="index%2==1">
				<view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<xzw-imgcache :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="img-cache" />
					<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''" />
				</view>
				<view class="text">{{item.moments_title}}</view>
				<view class="info">
					<view class="left">
						<image :src="item.user_avatar" mode="aspectFill" />
						<view>{{item.user_nickname}}</view>
					</view>
					<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
						class="nolike" />
					<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)' v-if="item.is_like!=0"
						class="like" />
				</view>
			</view>
			<view class="content" v-for="(item,index) in list[current]" :key="index" v-if="index%2==0">
				<view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<xzw-imgcache :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="img-cache" />
					<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''" />
				</view>
				<view class="text">{{item.moments_title}}</view>
				<view class="info">
					<view class="left">
						<image :src="item.user_avatar" mode="aspectFill" />
						<view>{{item.user_nickname}}</view>
					</view>
					<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
						class="nolike" />
					<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)' v-if="item.is_like!=0"
						class="like" />
				</view>
			</view>
		</view>

		<!-- 本地 -->
		<view class="mainC" v-if="current==2">
			<view class="contentC" v-for="(item,index) in list[current]" :key="index">
				<view class="header">
					<xzw-imgcache :src="toImgSize(item.user_avatar)"
						@click="navTo('/find/person?user_id='+item.user_id)" mode="aspectFill" />
					<view class="info">
						<view>{{item.user_nickname}}</view>
						<view class="time">
							{{item.difference_time==0?'刚刚':item.difference_time.length>2?item.difference_time:item.difference_time+'小时前'}}
						</view>
					</view>
					<view class="focus" @click="focus(item.user_id,index)"
						v-if="item.is_follow==0&user_id!==item.user_id">关注</view>
					<view class="focus after" @click="removeFocus(item.is_follow,index)"
						v-if="item.is_follow>0&user_id!==item.user_id">已关注</view>
				</view>
				<view class="text" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<view class="title">{{item.moments_title}}</view>
					<view>{{item.moments_content}}</view>
					<view
						:class="item.moments_image.length==1?'img':item.moments_image.length==2||item.moments_image.length==4?'imgB':'imgC'"
						v-if="item.moments_video==''">
						<view v-for="(item2,index2) in item.moments_image" :key="index2">
							<xzw-imgcache :src="toImgSize(item2,300)" mode="aspectFill" lazy-load />
						</view>
					</view>
					<view class="video" @click="jump('/find/findDetail?moments_id='+item.moments_id)"
						v-if="item.moments_video!==''">
						<xzw-imgcache :src="toImgSize(item.moments_image[0])" mode="aspectFill" class="img-cache"
							lazy-load />
						<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''" />
					</view>
				</view>
				<view class="bottom">
					<view class="left">
						<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
							class="nolike" />
						<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)'
							v-if="item.is_like!=0" class="like" />
						{{item.moments_like_count}}
					</view>
				</view>
			</view>
		</view>
		<!-- 视频-->
		<view class="mainD" v-if="current==3">
			<view class="contentD" v-for="(item,index) in list[current]" :key="index">
				<view class="header" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<xzw-imgcache :src="toImgSize(item.user_avatar)"
						@click.stop="navTo('/find/person?user_id='+item.user_id)" mode="aspectFill" />
					<view class="info">
						<view>{{item.user_nickname}}</view>
						<view class="time">
							{{item.difference_time==0?'刚刚':item.difference_time.length>2?item.difference_time:item.difference_time+'小时前'}}
						</view>
					</view>
					<view class="focus" @click.stop="focus(item.user_id,index)"
						v-if="item.is_follow==0&user_id!==item.user_id">关注</view>
					<view class="focus after" @click.stop="removeFocus(item.is_follow,index)"
						v-if="item.is_follow>0&user_id!==item.user_id">已关注</view>
				</view>
				<view class="text" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
					<view class="video">
						<xzw-imgcache :src="toImgSize(item.moments_image[0],300)" mode="aspectFill" class="img-cache" />
						<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''" />
					</view>
					<view>{{item.moments_title!=''?item.moments_title:item.moments_content}}</view>
				</view>
				<view class="bottom">
					<view class="left">
						<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
							class="nolike" />
						<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)'
							v-if="item.is_like!=0" class="like" />
						{{item.moments_like_count}}
					</view>
				</view>
			</view>
		</view>
		<view class="emptyBox" v-if="records[current]==0">
			<image src="/static/icon/empty2.png" />
			<view>这里空空的~</view>
		</view>
		<uni-load-more :status="more" v-if="records[current]==0||records[current]==1" />
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
		<view class="bottomContainer" v-if="showBottom">
			<view>首页</view>
			<view @click="goIndex()">商城</view>
			<view><text @click="navTo('/find/write')">＋</text></view>
			<view @click="navTo('/find/message')">消息</view>
			<view @click="navTo('/find/person?user_id='+user_id)">我</view>
		</view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				more: 'no',
				more2: [],
				current: 1,
				page: [1, 1, 1, 1],
				records: [1, 1, 1, 1],
				total: [1, 1, 1, 1],
				rows: 10,
				list: [],
				kind: ['follow', '', 'location', 'video'],
				current2: 0,
				items2: ['热门', '榜单', '社会', '搞笑', "家居", "育儿", "明星", "明星"],
				showCate: false, //是否显示动态分类
				isScroll: true,
				title: '',
				is_follow: '',
				index: '',
				avator: '',
				keyword: '',
				last_time: [], //第一条动态的时间
				showBottom: false,
				user_id: '',
				number: 0 //消息数
			}
		},
		methods: {
			goIndex() {
				this.showBottom = false
				this.jump('/index/index') // 「商城」打开商城首页（首页 Tab 已换成家乡）
			},
			like(id, index) {
				if (this.$state.hasLogin) {
					this.$post('index.php?mdu=moments&ctl=Like&met=add&typ=json', {
						moments_id: id
					}).then(res => {
						if (res.status == 200) {
							this.list[this.current][index].is_like = res.data.like_id
							this.list[this.current][index].moments_like_count++
							this.list.splice(0, 0)
						}
					})
				} else {
					this.jump('/index/login?type=1')
				}
			},
			removeLike(id, index) {
				if (this.$state.hasLogin) {
					this.$post('index.php?mdu=moments&ctl=Like&met=remove&typ=json', {
						like_id: id
					}).then(res => {
						if (res.status == 200) {
							this.list[this.current][index].is_like = 0
							this.list[this.current][index].moments_like_count--
							this.list.splice(0, 0)
						}
					})
				} else {
					this.jump('/index/login?type=1')
				}
			},
			focus(user_id, index) {
				if (!this.$state.hasLogin) {
					this.jump('/index/login')
				} else {
					this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
						up_user_id: user_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('关注成功')
							this.list[this.current][index].is_follow = res.data.follow_id
							this.list.splice(0, 0)
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			removeFocus(is_follow, index) {
				if (!this.$state.hasLogin) {
					this.jump('/index/login')
				} else {
					this.$refs.centerPopup.show()
					this.title = "确定不再关注?"
					this.is_follow = is_follow
					this.index = index
				}
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
					follow_id: this.is_follow
				}).then(res => {
					if (res.status == 200) {
						this.list[this.current][this.index].is_follow = 0
						this.list.splice(0, 0)
					} else {
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.records[this.current] = 1
				this.more = 'loading'
				this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json', {
					kind: this.kind[this.current],
					page: this.page[this.current],
					rows: this.rows,
					keyword: this.keyword
				}).then(res => {
					this.list[this.current] = res.data.items
					this.total[this.current] = res.data.total
					this.records[this.current] = res.data.records
					if (this.page[this.current] == this.total[this.current] || this.total[this.current] == 0) {
						this.more2[this.current] = "no"
					} else {
						this.more2[this.current] = "more"
					}
					this.more = this.more2[this.current]
					if (this.list[this.current].length == 0) {
						this.records[this.current] = 0
					} else {
						this.last_time[this.current] = this.list[this.current][0].moments_time
					}
					this.list[this.current].splice(0, 0)
					uni.removeStorage({
						key: this.$md5('findKeyword'),
					})
					this.keyword = ''
				})
			},
			change(e) {
				this.current = e
				if (e == 0 & !this.$state.hasLogin) {
					this.jump('/index/login')
					this.records[0] = 0
				} else {
					this.getList()
				}
			},
			// 动态分类切换
			change2(e) {
				this.current2 = e
			},
			getMessageNum() {
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
					.then(res => {
						this.number = res.data.num > 99 ? 99 : res.data.num
					})
			}
		},
		onPullDownRefresh() {
			this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json', {
				kind: this.kind[this.current],
				last_time: this.last_time[this.current]
			}).then(res => {
				if (res.data.records > 0) {
					this.list[this.current] = res.data.items.concat(this.list[this.current])
					this.list.splice(0, 0)
					this.last_time[this.current] = this.list[this.current][0].moments_time
				} else {
					this.toast('没有更新动态了')
				}
				uni.stopPullDownRefresh();
			})
		},
		onShow() {
			uni.hideTabBar()
			if (this.$state.hasLogin) {
				this.avator = uni.getStorageSync('userInfo').user_avator
				this.user_id = uni.getStorageSync('userInfo').user_id
				this.getMessageNum()
			}
		},
		onTabItemTap(e) {
			uni.hideTabBar()
		},
		onReachBottom() {
			if (this.page[this.current] < this.total[this.current]) {
				this.page[this.current]++
				this.getList()
			}
		},
		onLoad() {
			var that = this
			setTimeout(() => {
				this.showBottom = true
			}, 400)
			for (var i in this.items) {
				this.page[i] = 1
				this.total[i] = 1
				this.records[i] = 1
				this.list[i] = []
				this.more2[i] = ''
				this.last_time[i] = ''
			}
			uni.getStorage({
				key: that.$md5('findKeyword'),
				success: function(res) {
					that.keyword = res.data.keyword
					that.current = Number(res.data.current)
					that.getList()
				},
				fail: function(res) {
					that.getList()
				}
			})
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		/* #ifdef APP-PLUS */
		padding: 100upx 0 calc(100upx + env(safe-area-inset-bottom));
		/* #endif */
		/* #ifndef APP-PLUS */
		padding: 100upx 0 100upx;

		/* #endif */
		.emptyBox {
			text-align: center;
			font-size: 28upx;

			image {
				width: 280upx;
				height: 184upx;
				margin: 40% 0 16upx;
			}
		}

		.bottomContainer {
			display: flex;
			align-items: center;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			left: 0;
			right: 0;
			margin: 0 auto;
			z-index: 200;
			height: 100upx;

			view {
				text-align: center;
				width: 25%;
				font-size: 36upx;
			}

			view:nth-child(1) {
				color: $mainColor;
				font-weight: bold;
			}

			view:nth-child(3) {
				text {
					margin: auto;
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

		.topBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top: 0;
			/* #endif */
			z-index: 100;
			background-color: #fff;
			width: 750upx;
			height: 100upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			border-bottom: 1upx solid #F1F1F1;
			box-sizing: border-box;

			.avator {
				margin: 0 0 0 20upx;
				width: 56upx;
				height: 56upx;
				border-radius: 50%;
				box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
			}

			.tabLine {
				width: 520upx;
				display: flex;
				align-items: center;
				justify-content: space-around;
				font-size: 28upx;

				.active {
					font-size: 32upx;
					font-weight: bold;
				}
			}

			.right {
				display: flex;
				align-items: center;
				flex-direction: row-reverse;
				position: relative;

				.search {
					width: 36upx;
					height: 36upx;
				}

				.message {
					width: 36upx;
					height: 36upx;
					margin: 0 24upx 0 28upx;
				}

				text {
					position: absolute;
					text-align: center;
					line-height: 30upx;
					border-radius: 50%;
					height: 30upx;
					padding: 0 4upx;
					font-size: 16upx;
					background: $mainColor;
					color: #fff;
					top: -15upx;
					right: 8upx;
				}

				.num {
					width: 30upx;
					padding: 0;
				}
			}
		}

		.tabBox {
			width: 100%;
			position: fixed;
			top: 100upx;
			border-bottom: 1upx solid #F1F1F1;
			background-color: #fff;
			padding: 0 0 10upx;
			z-index: 100;

			.tabLine {
				height: 70upx;
			}
		}

		.main {
			.content {
				background-color: #fff;
				padding: 20upx;
				margin: 0 0 10upx 0;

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
					.title {
						font-weight: bold;
						font-size: 30upx;
					}

					.video {
						margin: 20upx 0 10upx;
						position: relative;
						width: 460upx;
						height: 460upx;

						.img-cache {
							border-radius: 10upx;
							width: 460upx;
							height: 460upx;
						}

						.button {
							top: 50%;
							left: 50%;
							transform: translate(-50%, -50%);
							position: absolute;
							height: 70upx;
							width: 70upx;
						}
					}

					view {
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
						width: 470upx;
						display: flex;
						flex-wrap: wrap;
						justify-content: space-between;
						margin: 20upx 0 0 0;

						image {
							width: 230upx;
							height: 230upx;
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
				}

				.bottom {
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 20upx;
					color: #999999;
					margin: 15upx 5upx 0;

					.left {
						display: flex;
						align-items: center;

						image {
							height: 36upx;
							width: 36upx;
							margin: 0 10upx 0 0;
						}
					}
				}
			}
		}

		.mainB {
			padding: 10upx 20upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			
			.content {
				border-radius: 20upx;
				width: 344upx;
				margin: 0 0 15upx 0;
				box-shadow: 2upx 4upx 6upx rgba(0, 0, 0, .1);
				background-color: #fff;
				display: inline-block;
				vertical-align: top;

				.img {
					width: 344upx;
					height: 400upx;
					position: relative;

					.img-cache {
						border-radius: 20upx;
						width: 344upx;
						height: 400upx;
					}

					.button {
						top: 50%;
						left: 50%;
						transform: translate(-50%, -50%);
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
					-webkit-line-clamp: 1;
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

						view {
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
							max-width: 190upx;
						}

						image {
							width: 56upx;
							height: 56upx;
							border-radius: 50%;
							margin: 0 10upx 0 0;
						}
					}

					.like,
					.nolike {
						height: 36upx;
						width: 36upx;
					}
				}
			}
		}

		.mainC {
			.contentC {
				background-color: #fff;
				padding: 20upx;
				margin: 0 0 8upx 0;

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
					.title {
						font-weight: bold;
						font-size: 30upx;
					}

					.video {
						margin: 20upx 0 10upx;
						position: relative;
						width: 460upx;
						height: 460upx;

						.img-cache {
							border-radius: 10upx;
							width: 460upx;
							height: 460upx;
						}

						.button {
							top: 50%;
							left: 50%;
							transform: translate(-50%, -50%);
							position: absolute;
							height: 70upx;
							width: 70upx;
						}
					}

					view {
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
						display: flex;
						flex-wrap: wrap;
						justify-content: space-between;
						margin: 20upx 0 0 0;
						width: 470upx;

						image {
							width: 230upx;
							height: 230upx;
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
				}

				.bottom {
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 20upx;
					color: #999999;
					margin: 15upx 5upx 0;

					.left {
						display: flex;
						align-items: center;

						image {
							height: 36upx;
							width: 36upx;
							margin: 0 10upx 0 0;
						}
					}
				}
			}
		}

		.mainD {
			.contentD {
				background-color: #fff;
				padding: 20upx;
				margin: 0 0 10upx 0;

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
					.video {
						margin: 20upx 0 10upx;
						position: relative;
						width: 460upx;
						height: 460upx;

						.img-cache {
							border-radius: 10upx;
							width: 460upx;
							height: 460upx;
						}

						.button {
							top: 50%;
							left: 50%;
							transform: translate(-50%, -50%);
							position: absolute;
							height: 70upx;
							width: 70upx;
						}
					}

					view {
						margin: 0 0 10upx 0;
						font-size: 28upx;
						font-weight: bold;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
				}

				.bottom {
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 20upx;
					color: #999999;
					margin: 15upx 5upx 0;

					.left {
						display: flex;
						align-items: center;

						image {
							height: 36upx;
							width: 36upx;
							margin: 0 10upx 0 0;
						}
					}
				}
			}
		}
	}

	.container2 {
		padding: 180upx 0 100upx 0;
	}
</style>
