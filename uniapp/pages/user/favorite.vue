<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<view class="topBox">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24" @click="goback()" />
			<!-- #endif -->
			<xzw-tab v-model="current" :tabs="items" @change="change($event)" activeColor="#333"  :lineColor="$mainColor" activeFontSize="30upx"/>
			<text v-if="!edit&!swipe" @click="edit=!edit" class="right">编辑</text>
			<text v-if="edit&!swipe" @click="edit=!edit" class="right">完成</text>
		</view>
		<view class="main" :class="{main2:edit}">
			<view v-if="current==0&goodNum>0" class="favoriteGood">
				<uni-swipe-action>
					<uni-swipe-action-item :disabled="edit" :options="options" @change="changeSwipe" @click="goodClick($event,item.item_id,index)" v-for="(item,index) in goodList" :key="index">
						<view class="goodBox" @click="choose(index,1)">
							<image src="/static/icon/select_after.png" v-if="edit&item.select"  class="check"/>
							<image src="/static/icon/select_before.png" v-if="edit&!item.select"  class="check"/>
							<image v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,300)" @click="jumpDetail(item.item_id,1)" class="logo" mode="aspectFill"/>
							<image v-else :src="item.product_image" @click="jumpDetail(item.item_id,1)" class="logo" mode="aspectFill"/>
							
							<view :class="!edit?'right':'right after'" @click="jumpDetail(item.item_id,1)">
								<view class="name">{{item.product_item_name}}</view>
								<view class="bottom">
									<view class="price" v-if="item.item_unit_price">¥<text>{{item.item_unit_price.toFixed(2).split('.')[0]}}</text>.{{item.item_unit_price.toFixed(2).split('.')[1]}}</view>
									<view style="margin: 24upx 0 0 20upx;text-decoration: line-through;color:#ccc;font-size:24upx;" v-if="item.item_market_price">¥<text>{{item.item_market_price.toFixed(2).split('.')[0]}}</text>.{{item.item_market_price.toFixed(2).split('.')[1]}}</view>
									<image src="/static/icon/car4.png" @click.stop="addCar(item.item_id)" v-if="!edit" />
								</view>
							</view>
						</view>
					</uni-swipe-action-item>
				</uni-swipe-action>
			</view>
			<view v-if="current==0&goodNum==0" class="empty">
				<image src="/static/icon/good2.png" mode="aspectFit" />
				<view class="first">您还没有关注任何商品</view>
				<view class="second">可以去看看哪些商品值得收藏</view>
				<view class="third" @click="reLaunch('/index/index')">随便逛逛</view>
			</view>
			<view v-if="current==1&storeNum>0" class="favoriteStore">
				<uni-swipe-action>
					<uni-swipe-action-item :disabled="edit" :options="options2" @change="changeSwipe" @click="storeClick($event,item.store_id,index)"
					 v-for="(item,index) in storeList" :key="index">
						<view class="storeBox" @click="choose(index,2)">
							<image src="/static/icon/select_after.png" v-if="edit&item.select"  class="check"/>
							<image src="/static/icon/select_before.png" v-if="edit&!item.select"  class="check"/>
							<image :src="toImgSize(item.store_logo,300)" @click="jumpDetail(item.store_id,2)" class="logo" mode="aspectFill"/>
							<view :class="!edit?'right':'right after'" @click="jumpDetail(item.store_id,2)">
								<view class="name">{{item.store_name}}</view>
								<uni-rate  size="10" disabled margin="1" :value="item.analytics" max='5' color="#ccc"/>
								<view class="number">{{item.store_favorite_num}}人关注</view>
							</view>
						</view>
					</uni-swipe-action-item>
				</uni-swipe-action>
			</view>
			<view v-if="current==1&storeNum==0" class="empty">
				<image src="/static/icon/store.png" mode="aspectFit" />
				<view class="first">您还没有关注任何店铺</view>
				<view class="second">可以去看看哪些店铺值得收藏</view>
				<view class="third" @click="jump('/store/list')">随便逛逛</view>
			</view>
			<!-- 加载 -->
			<uni-load-more :status="more" v-if="goodNum>0&current==0"/>
			<uni-load-more :status="more2" v-if="storeNum>0&current==1"/>
		</view>
		
		<view class="bottomContainer" v-if="edit&current==0&goodNum>0">
			<view class="left" @click="selectAll(1)">
				<image src="/static/icon/select_after.png" v-if="allGoods" class="check"/>
				<image src="/static/icon/select_before.png" v-if="!allGoods" class="check"  />
				全选
			</view>
			<view class="right" @click="cancelId(1)">取消关注</view>
		</view>
		<view class="bottomContainer" v-if="edit&current==1&storeNum>0">
			<view class="left" @click="selectAll(2)">
				<image src="/static/icon/select_after.png" v-if="allStores" class="check"/>
				<image src="/static/icon/select_before.png" v-if="!allStores" class="check"/>
				全选
			</view>
			<view class="right" @click="cancelId(2)">取消关注</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['商品', '店铺'],
				current: 0,
				edit: false,
				goodList: [],
				goodTotal:1,
				goodPage:1,
				goodNum: 1,
				storeList: [],
				storeTotal:1,
				storePage:1,
				storeNum: 1,
				goodId: [],
				storeId: [],
				allGoods:false,
				allStores:false,
				more:'',
				more2:'',
				options: [{
					text: '取消关注',
					style: {
						backgroundColor: ''
					}
				}, {
					text: '置顶商品',
					style: {
						backgroundColor: ''
					}
				}],
				options2: [{
					text: '取消关注',
					style: {
						backgroundColor: ''
					}
				}, {
					text: '置顶店铺',
					style: {
						backgroundColor: ''
					}
				}],
				swipe: false
			}
		},
		methods: {
			selectAll(type){
				if(type==1){
					this.allGoods = !this.allGoods
					this.goodId=[]
					if (this.allGoods == true) {
						for (var i in this.goodList) {
							this.goodList[i].select = true
							this.goodId.push(this.goodList[i].item_id)
						}
					} else {
						for (var i in this.goodList) {
							this.goodList[i].select = false
						}
					}
				}else{
					this.allStores = !this.allStores
					this.storeId=[]
					if (this.allStores == true) {
						for (var i in this.storeList) {
							this.storeList[i].select = true
							this.storeId.push(this.storeList[i].store_id)
						}
					} else {
						for (var i in this.storeList) {
							this.storeList[i].select = false
						}
					}
				}
			},
			jumpDetail(id,type) {
				if (!this.edit&type==1) {
					this.jump('/goods/detail?item_id=' + id)
				}
				if(!this.edit&type==2){
					this.jump('/store/store?store_id=' + id)
				}
			},
			goodClick(e, id,index) {
				if (e.index == 0) {
					this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=item', {
						item_id: id
					}).then(res => {
						if (res.status == 200) {
							this.toast('取消关注成功')
							this.goodList.splice(index,1)
							if(this.goodList.length==0){
								this.goodNum=0
							}
						} else {
							this.toast(res.msg)
						}
					})
				} else {
					this.$post('index.php?ctl=User_Favorites&met=lists&typ=json&action=item', {
						item_id: id
					}).then(res => {
						if (res.status == 200) {
							this.toast('置顶成功')
							this.goodPage=1
							this.goodList=res.data.items
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			storeClick(e, id,index) {
				if (e.index == 0) {
					this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=store', {
						store_id: id
					}).then(res => {
						if (res.status == 200) {
							this.toast('取消关注成功')
							this.storeList.splice(index,1)
							if(this.storeList.length==0){
								this.storeNum=0
							}
						} else {
							this.toast(res.msg)
						}
					})
				} else {
					this.$post('index.php?ctl=User_Favorites&met=lists&typ=json&action=store', {
						store_id: id
					}).then(res => {
						if (res.status == 200) {
							this.toast('置顶成功')
							this.storePage=1
							this.storeList=res.data.items
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			changeSwipe(e) {
				this.swipe = e=='none'?false:true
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
			cancelId(type) {
				if (type == 1) {
					if (this.goodId.length > 0) {
						this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=item', {
							item_id: this.goodId.toString()
						}).then(res => {
							if (res.status == 200) {
								this.toast('取消关注成功')
								this.goodId=[]
								this.goodPage=1
								this.goodList=[]
								this.getGoodList()
							} else {
								this.toast(res.msg)
							}
						})
					} else {
						this.toast('请选择商品')
					}
				} else {
					if (this.storeId.length > 0) {
						this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=store', {
							store_id: this.storeId.toString()
						}).then(res => {
							if (res.status == 200) {
								this.toast('取消关注成功')
								this.storeId=[]
								this.storePage=1
								this.storeList=[]
								this.getStoreList()
							} else {
								this.toast(res.msg)
							}
						})
					} else {
						this.toast('请选择店铺')
					}
				}
			},
			choose(index, type) {
				if (type == 1) {
					if (this.goodList[index].select == true) {
						this.goodId.shift(this.goodList[index].item_id)
						this.goodList[index].select = false
					} else {
						this.goodId.push(this.goodList[index].item_id)
						this.goodList[index].select = true
					}
					if (this.goodId.length == this.goodNum) {
						this.allGoods = true
					} else {
						this.allGoods = false
					}
					this.goodList.splice(0, 0)
				} else {
					if (this.storeList[index].select == true) {
						this.storeId.shift(this.storeList[index].store_id)
						this.storeList[index].select = false
					} else {
						this.storeId.push(this.storeList[index].store_id)
						this.storeList[index].select = true
					}
					if (this.storeId.length == this.storeNum) {
						this.allStores = true
					} else {
						this.allStores = false
					}
					this.storeList.splice(0, 0)
				}
			},
			change(e) {
				this.edit = false
				this.current = e
				if(this.current == 0&this.goodList.length==0){
					this.getGoodList()
				} 
				if(this.current == 1&this.storeList.length==0){
					this.getStoreList()
				}
			},
			getGoodList() {
				this.more = 'loading'
				this.$get('index.php?ctl=User_Favorites&met=lists&typ=json&action=item',{
					page: this.goodPage
				}).then(res => {
					this.goodList = this.goodList.concat(res.data.items) 
					this.goodTotal=res.data.total
					this.goodNum = this.goodList.length
					for (var i in this.goodList) {
						this.goodList[i].select = false
					}
					if (this.goodPage == this.goodTotal) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getStoreList(){
				this.more2 = 'loading'
				this.$get('index.php?ctl=User_Favorites&met=lists&typ=json&action=store', {
					page: this.storePage
				}).then(res => {
					this.storeList = this.storeList.concat(res.data.items) 
					this.storeTotal=res.data.total
					this.storeNum = this.storeList.length
					for (var i in this.storeList) {
						this.storeList[i].select = false
					}
					if (this.storePage == this.storeTotal) {
						this.more2 = "no"
					} else {
						this.more2 = "more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.current == 0&this.goodPage < this.goodTotal) {
				this.goodPage++
				this.getGoodList()
			}
			if (this.current == 1&this.storePage < this.storeTotal) {
				this.storePage++
				this.getStoreList()
			}
		},
		onShow(){
			setTimeout(()=>{
				if (this.current == 0) {
					this.$get('index.php?ctl=User_Favorites&met=lists&typ=json&action=item',{
						page: 1
					}).then(res => {
						if(res.data.records!==this.goodList.length){
							this.goodList = res.data.items
							this.goodTotal=res.data.total
							this.goodNum = this.goodList.length
							this.goodPage=1
						}
					})
				} else {
					this.$get('index.php?ctl=User_Favorites&met=lists&typ=json&action=store', {
						page: 1
					}).then(res => {
						if(res.data.records!==this.storeList.length){
							this.storeList = res.data.items
							this.storeTotal=res.data.total
							this.storeNum = this.storeList.length
							this.storePage=1
						}
					})
				}
			},200)
		},
		onLoad(e) {
			this.options[0].style.backgroundColor=this.$lightColor
			this.options[1].style.backgroundColor=this.$mainColor
			this.options2[0].style.backgroundColor=this.$lightColor
			this.options2[1].style.backgroundColor=this.$mainColor
			if(e.id){
				this.current = e.id - 1
			}
			if(this.$state.hasLogin){
				if (this.current == 0) {
					this.getGoodList()
				} else {
					this.getStoreList()
				}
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
		background-color: #FFFFFF;
	}
	.container {
		.topBox {
			height: 100upx;
			display: flex;
			justify-content: center;
			align-items: center;
			z-index: 50;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			width: 100%;
			box-sizing: border-box;
			background-color: #fff;
			.uni-icons {
				position: absolute;
				left: 10upx;
			}
			.tabLine {
				width: 300upx;
			}
			.right {
				position: absolute;
				right: 20upx;
				font-size: 26upx;
			}
		}
		.main {
			padding: 110upx 20upx 10upx;
			&.main2{
				padding: 110upx 20upx 110upx;
			}
			.favoriteGood {
				.goodBox {
					display: flex;
					width: 100%;
					.check{
						height: 44upx;
						width: 44upx;
						margin: auto 20upx auto 0;
					}
					.logo {
						width: 180upx;
						height: 180upx;
						margin: 12upx 22upx 10upx 0;
						border-radius: 10upx;
					}
					.right {
						position: relative;
						border-bottom: 1upx solid #D8D8D8;
						flex:1;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						padding: 10upx 20upx 10upx 0;
						.name {
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.bottom{
							display: flex;
							align-items: center;
							justify-content: space-between;
							.price {
								margin: 20upx 0 0 0;
								font-size: 24upx;
								color: $redColor;
								text {
									font-size: 32upx;
								}
							}
							image {
								height: 30upx;
								width: 30upx;
								margin: 0 0 -20upx 0;
							}
						}
					}
					.after {
						width: 420upx;
					}
				}
			}
			.favoriteStore {
				.storeBox {
					display: flex;
					.check {
						height: 44upx;
						width: 44upx;
						margin: auto 20upx auto 0;
					}
					.logo {
						width: 140upx;
						height: 140upx;
						border-radius: 10upx;
						margin: 14upx 18upx 12upx 0;
					}
					.right {
						border-bottom: 1upx solid #D8D8D8;
						width: 554upx;
						.name {
							height: 40upx;
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
							margin: 12upx 0 5upx 0;
						}
						.uni-rate{
							margin: 30upx 0 25upx;
						}
						.number {
							font-size: 20upx;
							color: #999999;
						}
					}
					.after {
						width: 490upx;
					}
				}
			}
			.empty {
				text-align: center;
				image {
					width: 82upx;
					height: 82upx;
					margin: 300upx 0 0 0;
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
	}
</style>
