<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar />
		<!-- #endif -->
		<view class="topBox">
			<view class="center">
				<image src="/static/icon/search.png" />
				<input type="text" placeholder="搜索关键词" @click="jump('/goods/search?type=cate')" disabled>
			</view>
			<view class="right">
				<image src="/static/icon/message.png" @click="navTo('/user/message')" />
				<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
			</view>
		</view>

		<view class="main">
			
			<scroll-view scroll-y class="leftBox" :scroll-into-view="scrollToView" scroll-with-animation="true">
				<view v-for="(item,index) in cateList" :key="index" :class="item.id == category_id?'active leftContent':'leftContent'"
				 @click="getLocal(item.category_id,index)" :id="'cate'+item.id">
					{{item.name.toString().substr(0,7)}}
				</view>
			</scroll-view>
			<scroll-view scroll-y class="rightBox">
				<view class="firstBanner">
					<image :src="cateList[imageIndex].category_poster_image" mode=""/>
				</view>
				<view v-for="(item,index) in subList" :key="index" class="rightContent" v-if="subShow">
					<view class="title" @click="jump('/goods/searchList?category_id='+item.category_id)">{{item.category_name}}
						<uni-icons type="forward" size="18" />
					</view>
					<view class="infoBox" v-if="item.sub.length>0">
						<view v-for="(item2,index2) in item.sub" :key="index2" class="subContent" @click="jump('/goods/searchList?category_id='+item2.category_id)">
							<xzw-imgcache :src="item2.category_image||'/static/icon/empty3.png'" lazy-load mode="aspectFill"/>
							<view class="name">{{item2.category_name}}</view>
						</view>
					</view>
				</view>
				<view class="rightContent" v-if="!subShow">
					<view class="firstBanner">
						<image :src="cateList[imageIndex].category_poster_image" mode=""/>
					</view>
					<view class="infoBox" v-if="subList.length>0">
						<view class="subContent" @click="jump('/goods/detail?item_id='+item.item_id)" v-for="(item,index) in subList" :key="index">
							<xzw-imgcache :src="item.product_image" lazy-load mode="aspectFill"/>
							<view class="name">{{item.product_name}}</view>
						</view>
					</view>
				</view>
			</scroll-view>
		</view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				cateList: [],
				subList: [],
				category_id: '',
				subShow: true,
				scrollToView: '',
				number:0,
				imageIndex:0
			}
		},
		methods: {
			getMessageNum(){
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
				.then(res => {
					this.number = res.data.num>99?99:res.data.num
				})
			},
			getCate() {
				var that = this
				uni.getStorage({
					key: that.$md5("cateList"),
					success: function(res) {
						if (that.newDate() > res.data.endTime || true) {
							uni.removeStorage({
								key: that.$md5("cateList"),
							})
							that.getCateList(1)
						} else {
							that.cateList = res.data.value
							that.category_id = that.cateList[0].category_id
							that.getLocal(that.category_id)
							that.getCateList(2)
						}
					},
					fail: function(res) {
						that.getCateList(1)
					}
				})
			},
			getCateList(e) {
				this.$get('index.php?ctl=Product&met=category&typ=json')
					.then(res => {
						if(e==1){
							this.cateList = res.data.items
							this.category_id = res.data.items[0].category_id
							this.imageIndex = 0
							this.getLocal(this.category_id)
						}
						uni.setStorage({
							key: this.$md5("cateList"),
							data: {
								value: this.cateList,
								endTime: this.newDate() + this.cacheTime
							}
						})
					})
			},
			getLocal(category_id,index) {
				if(index){
					this.imageIndex = index
				}else{
					this.imageIndex = 0
				}
				console.log(this.imageIndex)
				this.$nextTick(function() {
					this.scrollToView = 'cate' + category_id
				});
				this.category_id = category_id
				var that = this
				uni.getStorage({
					key: that.$md5("category_id_" + category_id),
					success: function(res) {
						if (new Date().getTime() > res.data.endTime) {
							uni.removeStorage({
								key: that.$md5("category_id_" + category_id)
							})
							that.getSubcate(category_id)
						} else {
							if (res.data.value.items.length > 0) {
								that.subList = res.data.value.items
								that.subShow = true
							} else {
								that.subList = res.data.value.product_items.items
								that.subShow = false
							}
						}
					},
					fail: function(res) {
						that.getSubcate(category_id)
					}
				})
			},
			getSubcate(category_id) {
				this.$get('index.php?ctl=Product&met=category&typ=json', {
					category_id: category_id,
					recursive: 1
				}).then(res => {
					if (res.data.items.length > 0) {
						this.subList = res.data.items
						this.subShow = true
					} else {
						this.subList = res.data.product_items.items
						this.subShow = false
					}
					uni.setStorage({
						key: this.$md5("category_id_" + category_id),
						data: {
							value: res.data,
							endTime: this.newDate() + this.cacheTime
						}
					})
				})
			},
			getCar(){
				var index=this.carIndex
				if(this.$state.hasLogin){
					this.$get('index.php?ctl=User_Account&met=getCartNum&typ=json')
					.then(res => {
						if(res.data.cart_count>0){
							var text=res.data.cart_count+''
							uni.setTabBarBadge({
							  index: index,
							  text: text
							})
						}else{
							uni.removeTabBarBadge({
							  index: index
							})
						}
					})
				}else{
					uni.removeTabBarBadge({
					  index: index
					})
				}
			}
		},
		onShow() {
			uni.showTabBar()
			if (this.$state.hasLogin) {
				this.getMessageNum()
			}
			this.getCar()
		},
		onLoad() {
			this.getCate()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		.topBox {
			position: absolute;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			z-index: 100;
			height: 100upx;
			background-color: #fff;
			display: flex;
			justify-content: space-between;
			align-items: center;
			width: 100%;
			box-sizing: border-box;
			.center {
				flex: 1;
				margin: 0 0 0 30upx;
				position: relative;
				background-color: #F8F8F8;
				display: flex;
				align-items: center;
				border-radius: 34upx;
				height: 64upx;
				image {
					height: 32upx;
					width: 32upx;
					padding: 0 20upx;
				}
				input {
					flex:1;
					font-size: 24upx;
				}
			}
			.right{
				margin: 0 30upx 0 20upx;
				height: 40upx;
				position: relative;
				image {
					width: 40upx;
					height: 40upx;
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
				      right: -18upx;
				 }
				 .num{
					  width: 30upx;
					  padding: 0;
				 }
			}
		}
		.main {
			display: flex;
			.leftBox {
				width: 224upx;
				position: absolute;
				top: 110upx;
				/* #ifdef APP-PLUS */
				margin-top:var(--status-bar-height);
				/* #endif */
				bottom: 0;
				left: 0;
				background-color: #fff;
				.leftContent {
					position: relative;
					height: 100upx;
					display: flex;
					align-items: center;
					justify-content: center;
					color: #999;
					font-size: 28upx;
					&.active {
						font-weight: bold;
						color: #333333;
						background: #f8f8f8;
						&:before {
							content: '';
							position: absolute;
							left: 0;
							top: 50%;
							transform: translateY(-50%);
							height: 44upx;
							width: 6upx;
							background-color: $mainColor;
						}
					}
				}
			}
			.rightBox {
				position: absolute;
				top: 118upx;
				bottom: 0;
				width: 498upx;
				left: 238upx;
				/* #ifdef APP-PLUS */
				margin-top:var(--status-bar-height);
				/* #endif */
				.firstBanner{
					border-radius: 20upx;
					background-color: #f5f5f5;
					margin: 0 0 20upx 0;
					overflow: hidden;
					image{
						width: 100%;
						height: 220upx;
					}
				}
				.rightContent {
					border-radius: 10upx;
					background-color: #fff;
					margin: 0 0 20upx 0;
					padding: 0 0 0 0;

					.title {
						display: flex;
						align-items: center;
						justify-content: space-between;
						font-size: 28upx;
						font-weight: bold;
						padding: 20upx;
						border-bottom: 1upx solid #eee;
						.uni-icons {
							font-weight: normal;
						}
					}
					.infoBox {
						padding: 0 0 20upx;
						display: flex;
						flex-direction: row;
						flex-wrap: wrap;
						.subContent {
							margin: 20upx 0 0 0;
							text-align: center;
							width: 33.3%;
							image {
								height: 124upx;
								width: 124upx;
								border-radius: 5upx;
							}
							.name {
								font-size: 24upx;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
							}
						}
					}
				}
			}
		}
	}
</style>
