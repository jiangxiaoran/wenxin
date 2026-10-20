<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		  <uni-status-bar/>
		  <!-- #endif -->
		<view class="header">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24" @click="goback()" color="#fff" />
			<!-- #endif -->
			<view class="center" @click="jump('/store/goodSearch?type=2&store_id='+store_id)">
				<image src="/static/icon/search3.png" />
				<view>店铺内搜索</view>
			</view>
		</view>

		<view class="topBox" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100% ',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view></view>
		</view>
		<view class="topBox2" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100%',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view class="first"></view>
			<view class="second"></view>
		</view>

		<!-- 店铺 -->
		<view class="shopInfo">
			<view class='left' @click="jump('/store/detail?type=2&store_id='+store_id)">
				<image :src="base.store_logo" mode="aspectFill"/>
				<view class='content'>
					<view class='shopName'>{{base.store_name}}
						<uni-icons type="forward" size="14" color="#fff" />
					</view>
					<view class="number">
						<view class="bg">
							<uni-rate  size="10" disabled margin="1" :value="store_result" max='5' color="#fff"/>
						</view>
						<text class="text">综合体验</text>
					</view>
				</view>
			</view>
			<view class='right'>
				<image src="/static/icon/cate4.png" v-if="showStatus&current==0" @click="showStatus=!showStatus"/>
				<image src="/static/icon/cate3.png" v-if="!showStatus&current==0" @click="showStatus=!showStatus"/>
			</view>
		</view>

		<!-- 商品 -->
		<view class="goodsBox" v-if="current==0">
			<view :class="showStatus?'listBox':'listBox2'">
				<view class="content" v-for="(item,index) in goodsList" :key="index" @click="jump('/seller/goodDetail?product_id='+item.product_id)">
					<image :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo"/>
					<view class="info">
						<view class="name">{{item.product_name}}</view>
						<view class="price"><text>利润率</text>{{item.rate}}</view>
						<view class="price"><text>批发价</text>¥{{item.product_unit_price}}</view>
						<view class="price last"><text>销量</text>{{item.product_sale_num}}</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="goodsList!==''" />
		</view>
		<!-- 商品分类 -->
		<view class="cateBox" v-if="current==1">
			<scroll-view scroll-y class="leftBox">
				<view v-for="(item,index) in cateList" :key="index" class="leftContent" @click="getSubCates(item.id)" :class="{active: item.id == category_id}">
					{{item.name.toString().substr(0,7)}}
				</view>
			</scroll-view>
			<scroll-view scroll-y  class="rightBox">
				<view class="rightBox2">
					<view v-for="(item,index) in subList" :key="index" class="rightContent" @click="jump('/seller/goodDetail?item_id='+item.item_id)">
						<image :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo"/>
						<view class="info">
							<view class="title">{{item.product_name}}</view>
							<view class="price">¥{{item.product_unit_price}}</view>
						</view>
					</view>
				</view>
			</scroll-view>
		</view>

		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="item" @click="changeCurrent(0)">
				<image src="/static/icon/store_goods.png" v-if="current!==0" mode="widthFix" />
				<image src="/static/icon/store_goodsActive.png" v-if="current==0" mode="widthFix" />
				<view :class="current==0?'active':''">全部商品</view>
			</view>
			<view class="item" @click="changeCurrent(1)">
				<image src="/static/icon/store_cate.png" v-if="current!==1" mode="widthFix" />
				<image src="/static/icon/store_cateActive.png" v-if="current==1" mode="widthFix" />
				<view :class="current==1?'active':''">商品分类</view>
			</view>
			<view class="item" @click="navTo('/user/chat?user_id='+base.user_id+'&user_nickname='+base.store_name)">
				<image src="/static/icon/store_kefu.png" mode="widthFix"/>
				<view :class="current==2?'active':''">客服</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				goodsList: [],
				goodsPage: 1,
				goodsTotal: 1,
				rows: 10,
				showStatus: true,
				current: 0,
				analytics: [],
				base: [],
				info: [],
				store_result: '',
				store_id: '',
				more: '',
				cateList: [],
				subList: [],
				category_id: '',
				keyword: '',
				backImg:'',//店铺背景图
				show:false
			};
		},
		methods: {
			changeCurrent(e) {
				if (this.current !== e) {
					this.current = e
					if (e == 0) {
						if (this.goodsList == '') {
							this.getGoods()
						}
					}
					if (e == 1 & this.cateList == '') {
						this.getCates()
					}
				}
			},
			getCates() {
				this.$post('index.php?ctl=Store&met=productCategory&typ=json', {
					store_id: this.store_id,
				}).then(res => {
					this.cateList = res.data.items
					this.category_id = res.data.items[0].id
					this.getSubCates(this.category_id)
				})
			},
			getSubCates(id) {
				this.category_id = id
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					store_category_ids: id
				}).then(res => {
					this.subList = res.data.items
				})
			},
			getGoods() {
				this.more = 'loading'
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					page: this.goodsPage,
					rows: this.rows
				}).then(res => {
					this.goodsList = this.goodsList.concat(res.data.items)
					this.goodsTotal = res.data.total
					if (this.goodsPage == this.goodsTotal) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getList() {
				this.$post('index.php?ctl=Store&met=info&typ=json', {
					store_id: this.store_id
				}).then(res => {
					this.info = res.data.info
					this.base = res.data.base
					this.analytics = res.data.analytics
					this.store_result = (Number(this.analytics.store_credit.store_deliverycredit.credit) + Number(this.analytics.store_credit.store_desccredit.credit) + Number(this.analytics.store_credit.store_servicecredit.credit)) / 3
					this.info.mobile_store_banner=this.info.mobile_store_banner==''?this.staticPath+'/static/icon/banner.png':this.info.mobile_store_banner
					this.show=true
				})
			}
		},
		onReachBottom() {
			if (this.goodsPage < this.goodsTotal) {
				this.goodsPage++
				this.getGoods()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.store_id){
					this.store_id = e.store_id
					this.getGoods()
					this.getList()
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
	.container {
		padding: 0 0 100upx 0;
		.header {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			z-index: 100;
			width: 100%;
			height: 100upx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0 26upx 0 10upx;
			box-sizing: border-box;
			margin: 0 0 10upx 0;
			.center {
				flex:1;
				display: flex;
				align-items: center;
				background-color: rgba(#f5f5f5,0.5);
				color: #fff;
				border-radius: 27upx;
				height: 54upx;
				font-size: 24upx;
				padding: 0 0 0 20upx;
				box-sizing: border-box;
				margin: 0 0 0 20upx;
				image {
					height: 32upx;
					width: 32upx;
					margin: 0 10upx 0 0;
				}
			}
		}

		.topBox {
			z-index: 10;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			width: 100%;
			height: 100upx;

			view {
				position: absolute;
				top: 0;
				left: 0;
				background-color: #000;
				opacity: .7;
				width: 100%;
				height: 100upx;
			}
		}

		.topBox2 {
			z-index: -1;
			position: fixed;
			top: 0;
			width: 100%;
			height: 430upx;

			.first {
				background: linear-gradient(180deg, rgba(0, 0, 0, .7) 0%, rgba(0, 0, 0, .7) 100%);
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 200upx;
			}

			.second {
				background: linear-gradient(180deg, rgba(0, 0, 0, .7) 0%, #f8f8f8 100%);
				position: absolute;
				top: 200upx;
				left: 0;
				width: 100%;
				height: 235upx;
			}
		}

		.shopInfo {
			margin: 100upx 0 0 0;
			padding: 0 20upx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			height: 120upx;
			.left {
				display: flex;
				align-items: center;
				image {
					background-color: #eee;
					width: 82upx;
					height: 82upx;
					margin: 0 30upx 0 0;
					border-radius: 6upx;
				}
				.content {
					color: #fff;
					font-size: 20upx;
					.shopName {
						font-size: 32upx;
						font-weight: bold;

						.uni-icons {
							font-weight: normal;
						}
					}

					.number {
						display: flex;
						align-items: center;
							.bg{
								height: 32upx;
								background-color: #DDDDDD;
								padding: 0 8upx;
								border-radius: 27upx;
								display: flex;
								align-items: center;
								.uni-rate{
									box-sizing: border-box;
									padding: 8upx 0 0 0;
								}
							}
						.text {
							line-height: 32upx;
							height: 32upx;
							margin: 0 0 0 15upx;
						}
					}
				}
			}
			.right {
				image {
					width: 40upx;
					height: 40upx;
				}
			}
		}

		.goodsBox {
			border-radius: 20upx 20upx 0 0;
			padding: 20upx 0 0 0;
			.listBox {
				.content {
					padding: 0 20upx;
					height: 250upx;
					display: flex;
					background-color: #fff;
					.logo {
						width: 230upx;
						height: 230upx;
						margin: auto 20upx auto 0;
						border-radius: 10upx;
					}

					.info {
						border-bottom: 1upx solid #eeeeee;
						width: 472upx;
						.name {
							font-size: 28upx;
							margin: 15upx 0 30upx 0;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price{
							font-size: 24upx;
							color: $redColor;
							line-height: 40upx;
							text{
								color: #999999;
								margin: 0 16upx 0 0;
							}
						}
						.last {
							color: #999999;
							text{
								margin: 0 10upx 0 0;
							}
						}
					}
				}
				.content:last-child{
					.info{
						border: none;
					}
				}
			}

			.listBox2 {
				margin: 0 20upx;
				display: flex;
				justify-content: space-between;
				flex-wrap: wrap;
				.content {
					background-color: #fff;
					width: 346upx;
					margin: 0 0 25upx 0;
					border-radius: 10upx;
					padding: 0 0 10upx;
					box-sizing: border-box;

					.logo {
						width: 346upx;
						height: 346upx;
						border-radius: 10upx;
					}

					.info {
						margin: 0 10upx 0;

						.name {
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price{
							font-size: 24upx;
							color: $redColor;
							line-height: 40upx;
							text{
								color: #999999;
								margin: 0 16upx 0 0;
							}
						}
						.last {
							color: #999999;
							text{
								margin: 0 10upx 0 0;
							}
						}
					}
				}
			}
		}
		.cateBox {
			background-color: #fff;
			position: absolute;
			top: 280upx;
			bottom: 0;
			width: 100%;
			display: flex;
			.leftBox {
				border-radius: 10upx 0 0 0;
				width: 224upx;
				position: absolute;
				/* #ifndef MP-WEIXIN */
				top: -140upx;
				/* #endif */
				/* #ifdef MP-WEIXIN */
				top:-60upx;
				/* #endif */
				bottom: 100upx;
				left: 20upx;
				background-color: #F8F8F8;
				.leftContent {
					position: relative;
					height: 100upx;
					display: flex;
					align-items: center;
					justify-content: center;
					color: #999;
					font-size: 28upx;
					font-weight: bold;
					&.active {
						color: #333333;
						background: #fff;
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

				.leftContent:first-child {
					border-radius: 10upx 0 0 0;
				}
			}

			.rightBox {
				padding: 20upx 0 0 0;
				border-radius: 0 10upx 0 0;
				background-color: #fff;
				position: absolute;
				/* #ifndef MP-WEIXIN */
				top: -140upx;
				/* #endif */
				/* #ifdef MP-WEIXIN */
				top:-60upx;
				/* #endif */
				bottom: 100upx;
				left: 242upx;
				width: 486upx;
				.rightBox2 {
					margin: 0 20upx;
					flex-wrap: wrap;
					.rightContent {
						background-color: #fff;
						display: flex;
						align-items: center;
						height: 180upx;
						.logo {
							border-radius: 10upx;
							width: 160upx;
							height: 160upx;
						}
						.info{
							height: 180upx;
							flex:1;
							margin: 0 0 0 16upx;
							display: flex;
							justify-content: space-between;
							flex-direction: column;
							padding: 20upx 0;
							box-sizing: border-box;
							border-bottom: 1upx solid #eee;
							.title {
								font-size: 26upx;
								margin: 0 0 20upx 0;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.price{
								color: $redColor;
								font-size: 24upx;
							}
						}
					}
				}
			}
		}

		.bottomContainer {
			display: flex;
			height: 100upx;
			background-color: #FFFFFF;
			position: fixed;
			bottom: 0;
			width: 100%;
			.item {
				text-align: center;
				width: 33.3%;
				font-size: 20upx;
				image {
					margin: 16upx 0 10upx 0;
					height: 40upx;
					width: 40upx;
				}
				view {
					margin: -10upx 0 0 0;
				}
				.active {
					color: $mainColor;
				}
			}
		}
	}
</style>
