<template>
	<view :class="carNum>0?'container':'container container2'">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar :bgColor="$mainColor"/>
		<!-- #endif -->
		<view class="topBox">
			<view class='header'>
				<!-- #ifndef MP-WEIXIN -->
				<text class="left">购物车</text>
				<!-- #endif -->
				<!-- #ifdef MP-WEIXIN -->
				<text class="left"></text>
				<!-- #endif -->
				<view class="right">
					<text class="clear" v-if="clearShow" @click="deleteAll(1)">清空已下架商品</text>
					<text v-if="!editStatus&carNum>0" @click="editStatus=true">编辑</text>
					<text v-if="editStatus&carNum>0" @click="editStatus=false">完成</text>
				</view>
			</view>
			<view class="bottom"></view>
		</view>

		<view class='carBox'>
			<view class="goods" v-for="(item,index) in carList" :key="index">
				<view class="shopHeader">
					<image src="/static/icon/select_after.png" v-if="item.cart_select==1" @click="shopSelect(item.cart_select,item.store_id,1)" />
					<image src="/static/icon/select_before.png" v-if="item.cart_select==0" @click="shopSelect(item.cart_select,item.store_id,1)" />
					<text class="shopName" @click="jump('/store/store?store_id='+item.store_id)">{{item.store_name}}</text>
					<uni-icons type="arrowright" size="12" color="#333" class="arrowright" />
				</view>
				<uni-swipe-action>
					<uni-swipe-action-item :options="options" class='shopGoods' v-for="(item2,index2) in item.items" :key="index2"
					 @click="goodClick($event,item2.item_id,item2.cart_id)">
						<view class="goodsInfo">
							<view class="goodMain">
								<image src="/static/icon/select_after.png" v-if="item2.cart_select==1" @click="shopSelect(item2.cart_select,item2.cart_id,2)" />
								<image src="/static/icon/select_before.png" v-if="item2.cart_select===0&&item2.is_on_sale" @click="shopSelect(item2.cart_select,item2.cart_id,2)" />
								<image src="/static/icon/select_before.png" v-if="item2.cart_select===0&&!item2.is_on_sale"/>
								<image v-if="item2.goods_source_id == 0" :src="toImgSize(item2.product_image,200)" @click="jump('/goods/detail?item_id='+item2.item_id)" class="goodImage" mode="aspectFill" />
								<image v-else :src="item2.product_image" @click="jump('/goods/detail?item_id='+item2.item_id)" class="goodImage" mode="aspectFill" />
								
								<view class="right">
									<view class='name'>{{item2.product_name}}</view>									
									<view class="spec_name">{{item2.item_spec_name}}</view>								
									<view class="middle" v-if="!item2.is_on_sale">
										<view class="status">已下架</view>
									</view>
									<view class="middle" v-if="item2.pulse_reduction.length>0&&item2.pulse_reduction[0].reduceMoney>0">
										<view class="status status2">满减</view>
										<text v-if="item2.pulse_reduction[0].reduceMoney>0">-{{item2.pulse_reduction[0].reduceMoney}}元</text>
									</view>									
									<view class="price">
										<view class="sub"><text>¥</text>{{item2.item_sale_price.toFixed(2)}}</view>
										<view class="sub" v-if="item2.product_unit_points>0"><text style="padding:0 8upx;">+</text>{{item2.product_unit_points.toFixed(2)}}<text class="tip">积分</text></view>
									</view>
									<view class="numDo">
										<xzw-numberBox :value="item2.cart_quantity" :min="1" :max="item2.buy_limit" @change="change" :ID="item2.cart_id" />
									</view>
								</view>
							</view>
							<view class="gift" v-if="item2.pulse_gift_cart.length>0">
								<image :src="toImgSize(item2.pulse_gift_cart[0].product_image,200)" @click="jump('/goods/detail?item_id='+item2.item_id)" class="goodImage" mode="aspectFill" />
								<view class="right">
									<view class='name'>{{item2.pulse_gift_cart[0].product_item_name}}</view>
									<view class="price">
										<view class="sub"><text>¥</text>0<text>赠品</text></view>
										<view class="tip" v-if="item2.pulse_gift_cart[0].selecInfo" @click="openSelect(item2.pulse_gift_cart[0],3)">选择其它赠品<text>1</text></view>
									</view>
								</view>
							</view>
			
							<view class="addLine" v-if="item2.pulse_bargains.length>0" @click="openSelect(item2.pulse_bargains[0],1)">
								<view class="inLine" v-if="item2.pulse_bargains_cart.length<item2.pulse_bargains[0].maxnum">
									<view><text>加价购</text>选购加价购商品</view>
									<uni-icons type="arrowdown" size="16" color="#999999" v-if="item2.pulse_bargains[0].selecInfo"/>
									<uni-icons type="plusempty" size="16" color="#999999" v-if="!item2.pulse_bargains[0].selecInfo"/>
								</view>
							</view>
							<view class="gift gift2" :class="{first:index3==0}" v-if="item2.pulse_bargains_cart.length>0" v-for="(item3,index3) in item2.pulse_bargains_cart" :key="index3">
								<image :src="toImgSize(item3.product_image,200)" @click="jump('/goods/detail?item_id='+item3.item_id)" class="goodImage" mode="aspectFill" />
								<view class="right">
									<view class='name'><view>{{item3.item_name}}</view><uni-icons type="trash" color="#999" size="14upx" @click="deleteItem(item3.cart_id)"/></view>
									<view class="price">
										<view class="sub"><text>¥</text>{{item3.subtotal}}<text>加价购</text></view>
										<view class="tip"><text>{{item3.cart_quantity}}</text></view>
									</view>
								</view>
							</view>
							
						</view>
					</uni-swipe-action-item>
				</uni-swipe-action>
			</view>
		</view>
		<!-- 空 -->
		<view class="empty" v-if="carNum==0">
			<image src="/static/icon/car.png" />
			<view>购物车还是空的哦～</view>
		</view>
		<!-- 底部栏 -->
		<view class='bottomContainer' v-if="carNum>0">
			<view class='left' @click="shopSelect(allSellect,goodsArr,3)">
				<image src="/static/icon/select_after.png" v-if="allSellect==1"/>
				<image src="/static/icon/select_before.png" v-if="allSellect==0"/>
				<text>全选</text>
			</view>
			<view class='right_finish' v-if="editStatus">
				<text class="button first" @click="collect">移入收藏夹</text>
				<text class="button" @click="deleteAll()">删除</text>
			</view>
			<view class='right_edit' v-if="!editStatus">
				<text>合计：</text>
				<text class="total">¥{{money}}</text>
				<text class="totalPoints" v-if="pointsAmount>0"> + {{pointsAmount}} 积分</text>
				<text class="button" @click="toPay(cartArr)">去结算</text>
			</view>
		</view>
		<uni-popup type="bottom" ref="selectPopup">
			<view class="selectPopup">
				<view class="top"><image src="/static/icon/close2.png" @click="$refs.selectPopup.close()"/></view>
				<scroll-view scroll-y class="main">
					<view class="content" v-for="(item,index) in selectGoods" :key="index" @click="selectGood(item.item_id)">
						<xzw-imgcache :src="toImgSize(item.product_image)" mode="aspectFill" class="img-cache"/>
						<view class="info">
							<view class="name">{{item.product_item_name}}</view>
							<view class="price">
								<view>¥{{active==3?0:item.item_sale_price}}</view>
								<image src="/static/icon/car4.png"/>
							</view>
						</view>
					</view>
				</scroll-view>
			</view>
		</uni-popup>
		<xzw-recommend v-if="recShow" ref="recommend" @func="func" />
		<view class="mask" v-if="iswMask" @touchmove.prevent></view>
		
		<!-- #ifndef MP-WEIXIN -->
		<xzw-toTop  :style="{right: scrollTop>1800 ? '40upx':'-300upx',opacity: scrollTop>1800 ? 1:0}" style="bottom:230upx"/>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<xzw-toTop   v-if="scrollTop>1800" style="bottom:230upx"/>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				clearArr:[],
				clearShow:false,
				scrollTop:0,
				iswMask: false,
				seleceId: '',
				editStatus: false,
				allSellect: 0, //是否全选
				goodsArr: [], //全部商品id
				selectArr: [], //勾选的商品购物车id
				selectItemArr: [], //勾选商品规格id
				cartArr: [], //去结算数组
				money: 0,
				pointsAmount:0,
				options: [{
					text: '加入收藏',
					style: {
						backgroundColor: '',
					}
				}, {
					text: '删除',
					style: {
						backgroundColor: ''
					}
				}],
				carList: [],
				goodsList: [],
				carNum: -1,
				recShow: false,
				recTotal: 1,
				recPage: 1,
				selectGoods:[],
				activity_id:'',
				activity_item_id:'',
				active:1//1加价购3满赠
			}
		},
		methods: {
			deleteItem(id){
				this.$get('index.php?ctl=Cart&met=remove&typ=json', {
					cart_id: id
				}).then(res => {
					if (res.status == 200) {
						this.getCarList()
					} else {
						this.toast(res.msg)
					}
				})
			},
			selectGood(item_id){
				this.$refs.selectPopup.close()
				this.$get('index.php?ctl=Cart&met=add&typ=json', {
					item_id: item_id,
					activity_id: this.activity_id,
					cart_type: this.active,
					activity_item_id: this.activity_item_id,
					cart_quantity: 1
				}).then(res => {
					if (res.status == 200) {
						this.getCarList()
					}else{
						this.toast(res.msg)
					}
				})
			},
			openSelect(arr,active){
				this.active=active
				this.activity_id=arr.actId
				this.activity_item_id=arr.activity_item_id
				if(arr.selecInfo){
					this.selectGoods=arr.selecInfo
					this.$refs.selectPopup.open()
				}else{
					this.selectGood(arr.item_id)
				}
			},
			func(data) {
				this.recTotal = data
			},
			toPay(cartArr) {
				if (cartArr.length > 0) {
					this.navTo('/order/orderConfirm?ifcart=1&cart_id=' + cartArr)
				} else {
					this.toast('请选择商品')
				}
			},
			goodClick(e, item_id, cart_id) {
				if (e.index == 0) {
					this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=item', {
						item_id: item_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('收藏成功')
						} else {
							this.toast(res.msg)
						}
					})
				} else {		
					this.$get('index.php?ctl=Cart&met=remove&typ=json', {
						cart_id: cart_id
					}).then(res => {
						if (res.status == 200) {
							this.getCarList()
							this.toast('删除成功')
							this.getCar()
							uni.pageScrollTo({
								scrollTop: 0,
								duration: 0
							})
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			//是否全选
			shopSelect(select, id, index) {
				if (select == 0) {
					var select = 1
				} else {
					var select = 0
				}
				if (index == 1) {
					var data = {
						cart_select: select,
						store_id: id
					}
				} else {
					var data = {
						cart_select: select,
						cart_id: id
					}
				}
				this.$post('index.php?ctl=Cart&met=sel&typ=json', data)
				.then(res => {
					if (res.status == 200) {
						this.getCarList()
					}
				})
			},
			change(e) {
				this.iswMask = true
				if (e.value < 1) {
					var number = 1
				} else if (e.value > e.max) {
					var number = e.value
				} else {
					number = e.value
				}
				setTimeout(() => {
					this.iswMask = false
				}, 800);
				this.$post('index.php?typ=json&ctl=Cart&met=editQuantity', {
					cart_quantity: number,
					cart_id: e.id
				}).then(res => {
					if (res.status == 200) {
						this.money = res.data.orderSelMoneyAmount.toFixed(2)
						this.pointsAmount = res.data.orderSelPointsAmount.toFixed(2)
						
						this.cartArr=[]
						for (var i in res.data.items) {
							for (var j in res.data.items[i].items) {
								this.cartArr.push(res.data.items[i].items[j].item_id + '|' + res.data.items[i].items[j].cart_quantity)
							}
						}
						this.carList = res.data.items
					}else{
						this.toast(res.msg)
					}
				})
			},
			collect() {
				if (this.selectItemArr.length == 0) {
					this.toast("请选择商品")
				} else {
					this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=item', {
						item_id: this.selectItemArr
					}).then(res => {
						if (res.status == 200) {
							this.toast('收藏成功')
							this.getCarList()
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			deleteAll(e) {
				if(e==1){
					var cart_id=this.clearArr.toString()
				}else{
					if (this.selectArr.length == 0) {
						this.toast('请选择要删除的商品')
						return
					}else{
						var cart_id=this.selectArr.toString()
					}
				}
				this.$get('index.php?typ=json&ctl=Cart&met=remove', {
					cart_id: cart_id
				}).then(res => {
					if (res.status == 200) {
						this.getCarList()
						uni.pageScrollTo({
							scrollTop: 0,
							duration: 0
						})
						this.getCar()
					}
				})
			},
			getCarList() {
				this.goodsArr = []
				this.$get('index.php?ctl=Cart&met=lists&typ=json')
				.then(res => {
					this.carList = res.data.items
					this.carNum = this.carList.length
					if (this.carNum > 0) {
						this.money = res.data.orderSelMoneyAmount.toFixed(2)
						this.pointsAmount = res.data.orderSelPointsAmount.toFixed(2)
						this.selectArr = []
						this.selectItemArr = []
						this.cartArr = []
						this.clearArr=[]
						this.allSellect = res.data.cart_select
						for (let i in this.carList) {
							for (let j in  this.carList[i].items) {
								this.goodsArr.push(this.carList[i].items[j].cart_id)
								if (this.carList[i].items[j].cart_select == 1) {
									this.selectArr.push(this.carList[i].items[j].cart_id)
									this.selectItemArr.push(this.carList[i].items[j].item_id)
									this.cartArr.push(this.carList[i].items[j].item_id + '|' + this.carList[i].items[j].cart_quantity)
								}
								if(!this.carList[i].items[j].is_on_sale){
									this.clearArr.push(this.carList[i].items[j].cart_id)
								}
							}
						}
						if(this.clearArr.length>0){
							this.clearShow=true
						}else{
							this.clearShow=false
						}
					}else{
						this.clearShow=false
					}
					this.recShow = true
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
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
		},
		onReachBottom() {
			if (this.recPage < this.recTotal) {
				this.recPage++
				this.$refs.recommend.getRecommendGoods()
			}
		},
		onShow() {
			uni.showTabBar()
			if (this.$state.hasLogin) {
				this.getCarList()
			} else {
				this.carNum = 0
				this.recShow = true
			}
			this.getCar()
		},
		onLoad() {
			this.options[0].style.backgroundColor=this.$lightColor
			this.options[1].style.backgroundColor=this.$mainColor
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	.container {
		padding: 0 0 70upx 0;
		.selectPopup{
			background-color: #fff;
			height: 660upx;
			box-sizing: border-box;
			.top{
				padding: 20upx 30upx;
				text-align: right;
				image{
					width: 30upx;
					height: 30upx;
				}
			}
			.main{
				height: 470upx;
				.content{
					display: flex;
					align-items: center;
					height: 220upx;
					padding: 0 0 0 30upx;
					.img-cache{
						width: 190upx;
						height: 190upx;
						border-radius: 10upx;
						margin: 0 20upx 0 0;
					}
					.info{
						flex:1;
						display: flex;
						flex-direction: column;
						justify-content: space-between;
						height: 220upx;
						border-bottom: 1upx solid #eee;
						padding: 15upx 30upx 15upx 0;
						box-sizing: border-box;
						.name{
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price{
							font-size: 32upx;
							color: $redColor;
							display: flex;
							align-items: center;
							justify-content: space-between;
							image{
								width: 40upx;
								height: 40upx;
							}
						}
					}
				}
				.content:last-child{
					margin: 0 0 30upx;
					.info{
						border: none;
					}
				}
			}
		}
		.topBox {
			border-radius: 0 0 76upx 76upx;
			.header {
				position: fixed;
				/* #ifndef APP-PLUS */
				top: 0;
				/* #endif */
				/* #ifdef APP-PLUS */
				top: var(--status-bar-height);
				/* #endif */
				width: 750upx;
				left: 0;
				right: 0;
				margin: 0 auto;
				height: 80upx;
				color: #fff;
				padding: 0 20upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				justify-content: space-between;
				z-index: 10;
				background-color: $mainColor;
				.left {
					font-size: 40upx;
				}
				.right{
					text{
						margin-left: 30upx;
						font-size: 30upx;
					}
				}
			}
			.bottom {
				padding: 80upx 0 0 0;
				width: 100%;
				height: 260upx;
				background:$mainColor;
				border-radius: 0 0 76upx 76upx;
			}
		}

		.carBox {
			border-radius: 16upx 16upx 0 0;
			margin: -260upx 20upx 0;
			.goods:last-child {
				margin: 0;
			}
			.goods {
				background-color: #fff;
				border-radius: 16upx;
				padding: 30upx 30upx 10upx;
				margin: 0 0 20upx 0;

				.shopHeader {
					position: relative;
					display: flex;
					align-items: center;
					/* #ifndef MP-WEIXIN */
					margin: 0 0 12upx;
					/* #endif */
					/* #ifdef MP-WEIXIN */
					margin: 0 0 -30upx;
					/* #endif */
					image {
						width: 44upx;
						height: 44upx;
						margin: 0upx 20upx 0 0;
					}
					.shopName {
						font-size: 32upx;
					}
					.arrowright {
						margin: 7upx 0 0 5upx;
					}
				}
				
				.shopGoods {
					/* #ifndef MP-WEIXIN */
					margin: 0 0 15upx;
					/* #endif */
					/* #ifdef MP-WEIXIN */
					border: 1upx solid transparent;
					/* #endif */					
					.goodsInfo {

						.goodMain{
							display: flex;
							align-items: center;
							image {
								width: 44upx;
								height: 44upx;
							}
							.goodImage {
								margin: auto 22upx auto 20upx;
								width: 190upx;
								height: 190upx;
								border-radius: 10upx;
							}
							.right {
								height: 190upx;
								width: 370upx;
								display: flex;
								flex-flow: column;
								justify-content: space-between;
								.name {
									font-size: 28upx;
									overflow: hidden;
									text-overflow: hidden;
									display: -webkit-box;
									-webkit-line-clamp: 2;
									-webkit-box-orient: vertical;
								}
								.spec_name{
									font-size: 22upx;
									color: #999;
									overflow: hidden;
									text-overflow: hidden;
									display: -webkit-box;
									-webkit-line-clamp: 1;
									-webkit-box-orient: vertical;
								}
								.middle{
									display: flex;
									align-items: center;
									font-size: 24upx;
									.status{
										background-color:$mainColor;
										width: 75upx;
										height: 35upx;
										border-radius: 10upx;
										color: #fff;
										padding: 0 5upx;
										display: flex;
										align-items: center;
										justify-content: center;
									}
									.status2{
										width: 60upx;
									}
									text{
										color: $redColor;
										font-size: 24upx;
										margin: 0 0 0 10upx;
									}
								}

								.price {
									display: flex;
									justify-content: flex-start;
									align-items: center;
									font-size: 32upx;
									text {
										margin: 0 5upx 0 0;
										font-size: 24upx;
									}
									.sub {
										color: $redColor;
										font-weight: bold;
										.tip{
											font-size:24upx;
											padding:0 0 0 6upx;
										}
										
									}
								}
								.numDo{
									display: flex;
									justify-content: flex-end;
									font-size: 32upx;
									text {
										margin: 0 5upx 0 0;
										font-size: 24upx;
									}
									.sub {
										color: $redColor;
										font-weight: bold;
									}
								}
							}
						}
						.gift{
							display: flex;
							align-items: center;
							padding: 20upx 0 0 46upx;
							.goodImage {
								margin: auto 22upx auto 20upx;
								width: 190upx;
								height: 190upx;
								border-radius: 10upx;
							}
						
							.right {
								height: 190upx;
								width: 370upx;
								display: flex;
								flex-flow: column;
								justify-content: space-between;
								.name {
									font-size: 28upx;
									overflow: hidden;
									text-overflow: hidden;
									display: -webkit-box;
									-webkit-line-clamp: 2;
									-webkit-box-orient: vertical;
								}
								.price {
									display: flex;
									justify-content: space-between;
									.sub {
										color: $redColor;
										font-weight: bold;
										display: flex;
										align-items: center;
										text:first-child {
											margin: 0 5upx 0 0;
											font-size: 24upx;
										}
										text:last-child{
											font-size: 24upx;
											background-color:#FF6700;
											border-radius: 10upx;
											color: #fff;
											padding: 0 10upx;
											margin: 0 0 0 10upx;
										}
									}
									.tip{
										font-size: 24upx;
										display: flex;
										align-items: center;
										text{
											margin:0 0 0 10upx;
											display: flex;
											align-items: center;
											justify-content: center;
											border: 1upx solid #dddddd;
											height: 30upx;
											min-width: 20upx;
											padding: 0 15upx;
											line-height: 36upx;
											border-radius: 6upx;
											text-align: center;
											font-size: 24upx;
										}
									}
								}
							}
						}
						.first{
							border-top: 1upx solid #e5e5e5;
							margin: 15upx 0 0 0;
						}
						.gift2{
							padding-bottom: 15upx;
							.right{
								.name{
									display: flex;
									justify-content: space-between;
									view{
										width: 320upx;
										font-size: 28upx;
										overflow: hidden;
										text-overflow: hidden;
										display: -webkit-box;
										-webkit-line-clamp: 2;
										-webkit-box-orient: vertical;
									}
									.uni-icons{
										margin: 8upx 0 0 0;
									}
								}
							}
						}
						.addLine{
							.inLine{
								display: flex;
								align-items: center;
								justify-content: space-between;
								padding: 15upx 0 0;
								margin: 15upx 0 0 0;
								border-top: 1upx solid #E5E5E5;
								view{
									font-size: 24upx;
									text{
										font-size: 24upx;
										background-color:#FF6700;
										border-radius: 10upx;
										color: #fff;
										padding: 0 10upx;
										margin: 0 10upx 0 10upx;
									}
								}
							}
						}
					}
				}
			}
		}

		.empty {
			border-radius: 16upx;
			width: 708upx;
			height: 574upx;
			background-color: #fff;
			margin: 0 20upx;
			text-align: center;
			image {
				width: 242upx;
				height: 102upx;
				margin: 190upx 0 40upx 50upx;
			}
			view {
				font-size: 24upx;
				color: #999999;
				text-align: center;
			}
		}

		.bottomContainer{
			display: flex;
			justify-content: space-between;
			left: 0;
			right: 0;
			margin: 0 auto;
			background-color: #fff;
			position: fixed;
			font-size: 28upx;
			z-index: 100;
			height: 100upx;
			/* #ifndef H5 */
			bottom: 0;
			/* #endif */
			/* #ifdef H5 */
			bottom: var(--window-bottom);
			/* #endif */
			.left {
				display: flex;
				align-items: center;
				image {
					width: 44upx;
					height: 44upx;
					margin: 0 12upx 0 50upx;
				}
			}
			.right_finish {
				display: flex;
				align-items: center;
				margin: 0 18upx 0 0;
				.button {
					margin: auto 0;
					color: $mainColor;
					border: 1upx solid $mainColor;
					font-size: 32upx;
					border-radius: 43upx;
					padding: 10upx 20upx;
				}
				.first {
					margin: 0 20upx 0 0;
				}
			}
			.right_edit {
				display: flex;
				align-items: center;
				margin: 0 18upx 0 0;
				.total {
					color:$redColor;
					font-weight: bold;
					margin: 0 22upx 0 0;
				}
				.totalPoints{
					color:$redColor;
					font-weight: bold;
					margin: 0 22upx 0 0;
				}
				.button {
					color: #fff;
					font-size: 32upx;
					background-color: $mainColor;
					border-radius: 43upx;
					padding: 10upx 20upx;
				}
			}
		}
		.mask {
			position: absolute;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			touch-action: none;
		}
	}
	.container2 {
		padding: 0 0 20upx 0;
	}
</style>
