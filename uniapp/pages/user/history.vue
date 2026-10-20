<template>
	<view class="container" :class="{container2:edit}">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<!-- #ifndef MP-WEIXIN -->
		<view class="topBox">
			<uni-icons type="back" size="24" @click="goback()"/>
			<view class="title">浏览记录</view>
			<view class="right">
				<text class="clearAll" @click="clearAll" v-if="!edit&!swipe&number>0">清空</text>
				<text @click="change" v-if="!edit&!swipe&number>0">编辑</text>
				<text @click="change" v-if="edit&!swipe&number>0">完成</text>
			</view>
		</view>
		<!-- #endif -->
		<view class="main" v-if="number>0">
			<!-- #ifdef MP-WEIXIN -->
			<view class="line">
				<text class="clearAll" @click="clearAll" v-if="!edit&!swipe">清空</text>
				<text @click="change" v-if="!edit&!swipe">编辑</text>
				<text @click="change" v-if="edit&!swipe">完成</text>
			</view>
			<!-- #endif -->
			<view class="contentBox" v-for="(item,index) in list" :key="index">
				<view class="title">{{item.browse_time}}</view>
				<uni-swipe-action>
					<uni-swipe-action-item :disabled="edit" :options="options" v-for="(item2,index2) in item.subList" :key="index2"
					 class="swipe" @click="goodClick($event,item2.id)" @change="changeSwipe">
						<view class="content">
							<image src="/static/icon/select_after.png" v-if="edit&item2.select==true" @click="select(index,index2,item2.item_id)"
							 class="check" />
							<image src="/static/icon/select_before.png" v-if="edit&item2.select==false" @click="select(index,index2,item2.item_id)"
							 class="check" />
							<xzw-imgcache v-if="item2.goods_source_id == 0" :src="toImgSize(item2.product_image,300)" @click="jumpDetail(item2.item_id)" lazy-load class="img-cache" mode="aspectFill"/>
							<xzw-imgcache v-else :src="item2.product_image" @click="jumpDetail(item2.item_id)" lazy-load class="img-cache" mode="aspectFill"/>
							
							<view class="right">
								<view class="name">{{item2.product_item_name}}</view>
								
								<view style="display:flex;align-items:flex-end;">
									<view class="price"><text>¥</text>{{item2.item_unit_price}}</view>
									<view class="price" style="margin-left:10upx;text-decoration: line-through;color:#ccc;font-size:24upx;"><text>¥</text>{{item2.item_market_price}}</view>
									
								</view>
								
								<view class='bottom'>{{item2.analytics_row?item2.analytics_row.product_evaluation_num:0}}条评价
									<text>{{item2.analytics_row?item2.analytics_row.evaluation_percent:100}}%好评</text>
								</view>
								<image src="/static/icon/car4.png" @click="addCar(item2.item_id)" v-if="!edit" />
							</view>
						</view>
					</uni-swipe-action-item>
				</uni-swipe-action>
			</view>
		</view>

		<view v-if="number==0" class="empty">
			<image src="/static/icon/good2.png" mode="aspectFit" />
			<view class="first">您还没有浏览记录</view>
			<view class="second">可以去看看哪些商品值得购买</view>
			<view class="third" @click="reLaunch('/index/index')">随便逛逛</view>
		</view>

		<view class="bottomContainer" v-if="edit&number>0">
			<view class="left" @click="selectAll" >
				<image src="/static/icon/select_after.png" v-if="allSellect" class="check" />
				<image src="/static/icon/select_before.png" v-if="!allSellect" class="check"/>
				全选
			</view>
			<view class="right" @click="deleteAll()">删除</view>
		</view>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				swipe: false,
				list: [],
				selectArr: [],
				page: 1,
				edit: false,
				allSellect: false,
				number: -1,
				title: '',
				options: [{
					text: '删除',
					style: {
						backgroundColor: ''
					}
				}],
			};
		},
		methods: {
			changeSwipe(e) {
				this.swipe = e=='none'?false:true
			},
			jumpDetail(id) {
				if (!this.edit) {
					this.jump('/goods/detail?item_id=' + id)
				}
			},
			select(index, index2, item_id) {
				if (this.list[index].subList[index2].select == true) {
					this.selectArr.shift(item_id)
					this.list[index].subList[index2].select = false
				} else {
					this.selectArr.push(item_id)
					this.list[index].subList[index2].select = true
				}
				if (this.selectArr.length == this.number) {
					this.allSellect = true
				} else {
					this.allSellect = false
				}
				this.list.splice(0, 0)
			},
			selectAll() {
				this.allSellect = !this.allSellect
				if (this.allSellect == true) {
					for (var i in this.list) {
						for (var j in this.list[i].subList) {
							this.list[i].subList[j].select = true
						}
					}
				} else {
					for (var i in this.list) {
						for (var j in this.list[i].subList) {
							this.list[i].subList[j].select = false
						}
					}
				}
			},
			deleteAll() {
				this.selectArr=[]
				for (var i in this.list) {
					for (var j in this.list[i].subList) {
						if(this.list[i].subList[j].select){
							this.selectArr.push(this.list[i].subList[j].id)
						}
					}
				}
				if (this.selectArr.length == 0) {
					this.toast('请选择要删除的记录')
				} else {
					this.$post('index.php?ctl=User_Favorites&met=removeBtn&typ=json&action=item', {
						item_id: this.selectArr
					})
					.then(res => {
						if (res.status == 200) {
							this.toast('删除成功')
							this.selectArr = []
							this.getHistory()
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			addCar(item_id) {
				this.$get('index.php?ctl=Cart&met=add&typ=json', {
					item_id: item_id
				}).then(res => {
					if (res.status == 200) {
						this.toast('添加成功')
					} else {
						this.toast(res.msg)
					}
				})
			},
			clearAll() {
				this.$refs.confirmPopup.show()
				this.title = '确定要清空全部浏览记录？'
			},
			confirmClick(e) {
				this.$refs.confirmPopup.hidden()
				this.$get('index.php?ctl=User_Favorites&met=removeBrowser&typ=json&action=item')
					.then(res => {
						console.log(res)
						if (res.status == 200) {
							this.toast('清空成功')
							this.getHistory()
						} else {
							this.toast(res.msg)
						}
					})
			},
			goodClick(e, id) {
				this.$get('index.php?ctl=User_Favorites&met=removeOne&typ=json&action=item', {
					item_id: id
				}).then(res => {
					if (res.status == 200) {
						this.toast('删除成功')
						this.getHistory()
					} else {
						this.toast(res.msg)
					}
				})
			},
			change() {
				this.edit = !this.edit
			},
			getHistory() {
				this.$get('index.php?ctl=User_Favorites&met=browser&typ=json&action=item', {
						page: this.page
					}).then(res => {
						this.list = res.data.items
						this.number = res.data.items.length
						let newArr = [];
						this.list.forEach((item, i) => {
							let index = -1;
							item.select = false
							let isExists = newArr.some((newItem, j) => {
								if (item.browse_time.slice(0, 10) == newItem.browse_time.slice(0, 10)) {
									index = j;
									return true;
								}
							})
							if (!isExists) {
								newArr.push({
									browse_time: item.browse_time.slice(0, 10),
									subList: [item]
								})
							} else {
								newArr[index].subList.push(item);
							}
						})
						for (var i in newArr) {
							if (new Date(newArr[i].browse_time).getTime() > new Date(new Date().toLocaleDateString()).getTime()) {
								newArr[i].browse_time = '今天'
							} else {
								newArr[i].browse_time = newArr[i].browse_time.slice(5, 7) + '月' + newArr[i].browse_time.slice(8, 10) + '日'
							}
						}
						this.list = newArr
					})
			}
		},
		onLoad() {
			this.options[0].style.backgroundColor=this.$redColor
			if(this.$state.hasLogin){
				this.getHistory()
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
		padding: 20upx 0 80upx 0;
		/* #ifndef MP-WEIXIN */
		padding: 110upx 0 10upx 0;
		&.container2{
			padding: 20upx 0 80upx 0;
		}
		.topBox {
			background-color: #fff;
			z-index: 50;
			display: flex;
			position: fixed;
			top: var(--status-bar-height);
			width: 100%;
			justify-content: center;
			align-items: center;
			font-size: 32upx;
			height: 80upx;
			.uni-icons {
				position: absolute;
				left: 10upx;
			}
			.right {
				position: absolute;
				right: 20upx;
				font-size: 26upx;
				color: #999999;
				.clearAll {
					margin: 0 18upx 0 0;
				}
			}
		}
		/* #endif */
		.main {
			.line{
				display: flex;
				align-items: center;
				justify-content: flex-end;
				font-size: 26upx;
				color: #999999;
				padding: 0 20upx;
				height: 50upx;
				.clearAll {
					margin: 0 18upx 0 0;
				}
			}
			.contentBox {
				margin: 0 20upx 60upx 20upx;
				.title {
					font-size: 32upx;
					font-weight: bold;
					margin: 0 0 36upx 0;
				}

				.swipe {
					margin: 0 0 12upx 0;

					.content {
						height: 204upx;
						margin: 0 0 0upx 0;
						display: flex;

						.check {
							width: 44upx;
							height: 44upx;
							margin: auto 32upx auto 0;
						}

						.img-cache {
							margin: auto 0;
							width: 188upx;
							height: 188upx;
							border-radius: 10upx;
						}

						.right {
							padding: 10upx 10upx 10upx 20upx;
							flex:1;
							border-bottom: 1upx solid #D8D8D8;
							position: relative;
							display: flex;
							justify-content: space-between;
							flex-direction: column;
							.name {
								font-size: 28upx;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}

							.price {
								font-size: 30upx;
								color: $redColor;
								text{
									font-family: none;
								}
							}
							.bottom {
								color: #999999;
								font-size: 22upx;

								text {
									margin: 0 0 0 10upx;
								}
							}

							image {
								width: 30upx;
								height: 30upx;
								position: absolute;
								right: 10upx;
								bottom: 18upx;
							}
						}
					}
				}
				.swipe:last-child{
					.content{
						.right{
							border:none;
						}
					}
				}
			}
		}

		.bottomContainer {
			position: fixed;
			bottom: 0;
			display: flex;
			justify-content: space-between;
			align-items: center;
			height: 100upx;
			background-color: #fff;
			width: 100%;
			.left {
				font-size: 32upx;
				display: flex;
				align-items: center;
				image {
					width: 44upx;
					height: 44upx;
					margin: 0 10upx 0 20upx;
				}
			}
			.right {
				width: 340upx;
				height: 76upx;
				background: $mainColor;
				border-radius: 43upx;
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 32upx;
				margin: 0 36upx 0 0;
			}
		}

		.empty {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				margin: 370upx 0 0 0;
			}

			.first {
				margin: 40upx 0 12upx;
				font-size: 28upx;
				font-weight: bold;
			}

			.second {
				font-size: 24upx;
				color: #999;
			}

			.third {
				margin: 42upx auto 0;
				width: 194upx;
				height: 50upx;
				background-color: $mainColor;
				border-radius: 25upx;
				color: #fff;
				text-align: center;
				font-size: 26upx;
				line-height: 50upx;
			}
		}
	}
</style>
