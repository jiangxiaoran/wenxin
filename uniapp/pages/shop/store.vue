<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<view class="header">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24" @click="goback()" color="#fff" />
			<!-- #endif -->
			<view class="center" @click="jump('/store/goodSearch?addShop=1&type=1&store_id='+store_id)">
				<image src="/static/icon/search3.png" />
				<view>店铺内搜索</view>
			</view>
			<uni-icons type="more-filled" size="20" @click="$refs.topPopup.open()" color="#fff"/>
		</view>

		<view class="topBox" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100% ',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view></view>
		</view>
		<view class="topBox2" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100%',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view class="first"></view>
			<view class="second"></view>
		</view>

		<view :class="tab==2?'shopInfo shopfix':'shopInfo'">
			<view class='left'>
				<image :src="base.store_logo" mode="aspectFill" />
				<view class='content'>
					<view class='shopName xzw_word1'>{{base.store_name}}</view>
					<view class="number">
						<view class="bg"><uni-rate  size="10" disabled margin="1" :value="store_result" max='5' color="#fff" :activeColor="mainColor"/></view>
						<text class="text">综合体验</text>
					</view>
				</view>
			</view>
			<view class='right' @click="collect()" v-if="analytics.store_collect==0">
				<image src="/static/icon/heart3.png" />
				<text>关注</text>
			</view>
			<view class='right' @click="removeCollect()" v-if="analytics.store_collect==1">
				<text>已关注</text>
			</view>
		</view>

		<view class="goodsBox" v-if="tab==1">
			<view class="goodsLine">
				<view class="item" :class="{active:current==0}" @click="changeType(0)"><text>综合</text>
					<view></view>
				</view>
				<view class="item" :class="{active:current==1}" @click="changeType(1)"><text>人气</text>
					<view></view>
				</view>
				<view class="item" :class="{active:current==2}" @click="changeType(2)"><text>销量</text>
					<view></view>
				</view>
				<view class="item" :class="{active:current==3}" @click="changeType(3)">
					<text>价格</text>
					<uni-icons type="arrowup" size="10" v-if="priceType==1&current==3" :color="$mainColor" />
					<uni-icons type="arrowdown" size="10" v-if="priceType==2&current==3" :color="$mainColor" />
					<view></view>
				</view>
				<view class="item last">
					<image src="/static/icon/cate.png" v-if="!showStatus" @click="showStatus=!showStatus" />
					<image src="/static/icon/cate2.png" v-if="showStatus" @click="showStatus=!showStatus" />
				</view>
			</view>
			<view :class="showStatus?'listBox':'listBox2'">
				<view class="content" v-for="(item,index) in goodsList" :key="index">
					<view class="logo">
						<view class="tip" v-if="item.activity.activity_type_id==1101">加价购</view>
						<view class="tip tip2" v-if="item.activity.activity_type_id==1102">满赠</view>
						<view class="tip tip3" v-if="item.activity.activity_type_id==1103">限时折扣</view>
						<view class="tip tip4" v-if="item.activity.activity_type_id==1107">满减</view>
						<view class="tip tip5" v-if="item.activity.activity_type_id==1109">积分兑换</view>
						<view class="tip tip6" v-if="item.activity.activity_type_id==1122">秒杀</view>
						<view class="tip tip7" v-if="item.activity.activity_type_id==1123">拼团</view>
						<view class="tip tip8" v-if="item.activity.activity_type_id==1124">砍价</view>
						<view class="tip tip9" v-if="item.is_virtual&!item.activity.activity_type_id">虚拟</view>
						<xzw-imgcache :src="toImgSize(item.product_image,300)" mode="aspectFill"  lazy-load @click="jump('/goods/detail?addShop=1&item_id='+item.item_id)"/>
					</view>
					<view class="info">
						<view class="name" @click="jump('/goods/detail?addShop=1&item_id='+item.item_id)">{{item.product_name}}</view>
						<view class="price" @click="jump('/goods/detail?addShop=1&item_id='+item.item_id)"><text>¥</text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[0]}}.<text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[1]}}</text><view class="sale">销量{{item.product_sale_num}}</view></view>
						<view class="number">
							<text>{{item.analytics_row.product_evaluation_num||0}}条评价</text><text>{{item.analytics_row.evaluation_percent||100}}%好评</text>
						</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="goodsRecords>0"/>
			<view v-if="goodsRecords==0" class="emptyBox">
				<image src="/static/icon/good2.png" mode="aspectFit" />
				<view>店铺备货中, 敬请期待</view>
			</view>
		</view>

		<view class="cateBox" v-if="tab==2">
			<scroll-view scroll-y class="leftBox" :scroll-into-view="scrollToView" scroll-with-animation>
				<view v-for="(item,index) in cateList" :key="index" class="leftContent" @click="getSubCates(item.id)" :class="{active: item.id == category_id}" :id="'cate'+item.id">
					{{item.name.toString().substr(0,7)}}
				</view>
			</scroll-view>
			<scroll-view scroll-y class="rightBox">
				<view class="rightBox2">
					<view v-for="(item,index) in subList" :key="index" class="rightContent" @click="jump('/goods/detail?addShop=1&item_id='+item.item_id)">
						<image :src="toImgSize(item.product_image,200)" mode="aspectFill" class="logo"/>
						<view class="info">
							<view class="title xzw_word2">{{item.product_name}}</view>
							<view class="price">¥{{item.product_unit_price}}</view>
						</view>
					</view>
				</view>
			</scroll-view>
		</view>

		<view class="bottomContainer">
			<view class="item" @click="changeCurrent(1)">
				<image :src="tab==1?'/static/icon/store_goodsActive.png':'/static/icon/store_goods.png'" mode="widthFix"/>
				<view :class="{active:tab==1}">全部商品</view>
			</view>
			<view class="item" @click="changeCurrent(2)">
				<image :src="tab==2?'/static/icon/store_cateActive.png':'/static/icon/store_cate.png'" mode="widthFix"/>
				<view :class="{active:tab==2}">商品分类</view>
			</view>
			<view class="item" @click="navTo('/user/chat?user_id='+base.user_id+'&user_nickname='+base.store_name)">
				<image src="/static/icon/store_kefu.png" mode="widthFix"/>
				<view>客服</view>
			</view>
		</view>
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick"/>
		<xzw-fastJump ref="topPopup"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				showStatus: true,
				analytics: [],
				base: [],
				info: [],
				current: 0,
				tab:1,
				store_result: '',
				store_id: '',
				title: '',
				scrollToView: '',
				goodsList: [],
				goodsPage: 1,
				goodsTotal: 1,
				goodsRecords:1,
				priceType: 0,
				more: '',
				cateList: [],
				subList: [],
				category_id: '',
				backImg:'',//店铺背景图
				background3:'',
				show:false,
				mainColor:'',
				cateArr:'',
				shareUrl:'',
				emptyShow:false
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			 onShareAppMessage(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 onShareTimeline(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 // #endif
			changeCurrent(e) {
				if (this.tab !== e) {
					this.tab = e
					if (e == 1) {
						if (this.goodsList == '') {
							this.getGoods()
						}
					}
					if (e == 2 & this.cateList == '') {
						this.getCates()
					}
				}
			},
			getCates() {
				this.$post('index.php?ctl=Store&met=productCategory&typ=json', {
					store_id: this.store_id,
				}).then(res => {
					this.cateList = res.data.items
					if(res.data.items.length>0){
						this.category_id = res.data.items[0].id
						this.getSubCates(this.category_id)
					}
				})
			},
			getSubCates(id) {
				this.category_id = id
				this.$nextTick(function() {
					this.scrollToView = 'cate' + id
				});
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					store_category_ids: id,
					category_id:  '['+ this.cateArr+ ']'
				}).then(res => {
					this.subList = res.data.items
				})
			},
			changeType(e) {
				if (e == 3) {
					if (this.priceType == 0) {
						this.priceType = 1
					} else if (this.priceType == 1) {
						this.priceType = 2
					} else {
						this.priceType = 1
					}
					this.current = e
					this.goodsList = []
					this.goodsPage = 1
					this.getGoods()
				} else {
					this.priceType = 0
					if (this.current !== e) {
						this.current = e
						this.goodsList = []
						this.goodsPage = 1
						this.getGoods()
					}
				}
			},
			getGoods() {
				if (this.current == 0) {
					var sidx = ''
					var sord = ''
				} else if (this.current == 1) {
					var sidx = 'product_favorite_num'
					var sord = 'DESC'
				} else if (this.current == 2) {
					var sidx = 'product_sale_num'
					var sord = 'DESC'
				} else {
					if (this.priceType == 1) {
						var sidx = 'product_unit_price'
						var sord = 'ASC'
					} else {
						var sidx = 'product_unit_price'
						var sord = 'DESC'
					}
				}
				this.more = 'loading'
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					page: this.goodsPage,
					rows: 10,
					sidx: sidx,
					sord: sord,
					category_id:  '['+ this.cateArr+ ']'
				}).then(res => {
					this.goodsList = this.goodsList.concat(res.data.items)
					this.records=this.goodsList.length
					this.goodsTotal = res.data.total
					if (this.goodsPage == this.goodsTotal||this.goodsTotal==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			collect() {
				if(this.$state.hasLogin){
					this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=store', {
						store_id: this.store_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('关注成功')
							this.analytics.store_collect = 1
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeCollect() {
				if(this.$state.hasLogin){
					this.$refs.centerPopup.show()
					this.title = "确定取消关注?"
				}else{
					this.jump('/index/login')
				}
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=store', {
					store_id: this.store_id
				}).then(res => {
					if (res.status == 200) {
						this.analytics.store_collect = 0
					} else {
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.$get('index.php?ctl=Store&met=info&typ=json', {
					store_id: this.store_id
				}).then(res => {
					if(res.status==200){
						this.info = res.data.info
						this.base = res.data.base
						this.base.store_logo=this.toImgSize(this.base.store_logo)
						this.analytics = res.data.analytics
						this.store_result = (Number(this.analytics.store_credit.store_deliverycredit.credit) + Number(this.analytics.store_credit.store_desccredit.credit) + Number(this.analytics.store_credit.store_servicecredit.credit)) / 3
						this.info.mobile_store_banner=this.info.mobile_store_banner==''?this.staticPath+'/static/icon/banner.png':this.info.mobile_store_banner
						this.show=true
						if(this.info.wap_store_slide){
							var swiper = this.info.wap_store_slide
						}else{
							var swiper = this.info.store_slide
						}
						if(typeof(swiper)=='object'&&swiper.length>0){
							for (var i in swiper) {
								if (swiper[i].img !== ''&swiper[i].img.slice(swiper[i].img.length-3,swiper[i].img.length)!=='mp4') {
									this.swiper.push(swiper[i])
								}
							}
						}
						if(this.$state.hasLogin){
							this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id+'&invite='+this.$state.userInfo.user_id
						}else{
							this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id
						}
						// #ifdef H5
						var info={
							title:this.baseName,
							desc:this.base.store_name,
							link:this.localUrl+this.shareUrl,
							imgUrl:this.base.store_logo
						}
						this.wechatShare(info)
						// #endif
					}else{
						this.toast(res.msg,3000)
						setTimeout(()=>{
							this.goback()
						},3000)
					}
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
			this.ifParam(e)
			this.background3=this.staticPath+'/static/icon/background3.png'
			this.mainColor=this.$mainColor
			if(e.store_id){
				this.store_id = e.store_id
				this.getList()
				this.getGoods()
			}
		}
	}
</script>

<style lang="scss">
	.container {
		/* #ifndef H5 */
		padding: 0 0 calc(100upx + env(safe-area-inset-bottom));
		/* #endif */
		/* #ifdef H5 */
		padding: 0 0 100upx;
		/* #endif */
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
				/* #ifndef MP-WEIXIN */
				width: 574upx;
				/* #endif */
				/* #ifdef MP-WEIXIN */
				width: 630upx;
				margin: 0 0 0 10upx;
				/* #endif */
				display: flex;
				align-items: center;
				background-color: rgba(#f5f5f5,0.5);
				color: #fff;
				border-radius: 27upx;
				height: 54upx;
				font-size: 24upx;
				padding: 0 0 0 20upx;
				box-sizing: border-box;
				image {
					height: 32upx;
					width: 32upx;
					margin: 0 10upx 0 0;
				}
			}
		}

		.topBox {
			z-index: 90;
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
				background-color: rgba(0,0,0,0.5);
				width: 100%;
				height: 100upx;
			}
		}

		.topBox2 {
			z-index: -1;
			position: fixed;
			/* #ifdef APP-PLUS */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifndef APP-PLUS */
			top: 0;
			/* #endif */
			width: 100%;
			height: 430upx;
			.first {
				background: linear-gradient(180deg, rgba(0, 0, 0, .5) 0%, rgba(0, 0, 0, .5) 100%);
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 200upx;
			}
			.second {
				background: linear-gradient(180deg, rgba(0, 0, 0, .5) 0%, #f8f8f8 100%);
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
					width: 440upx;
					.shopName {
						font-size: 30upx;
						font-weight: bold;
						margin-bottom: 10upx;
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
				width: 128upx;
				height: 56upx;
				background-color: $mainColor;
				border-radius: 28upx;
				color: #fff;
				font-size: 28upx;
				display: flex;
				align-items: center;
				justify-content: center;

				image {
					margin: 0 5upx 3upx 0;
					width: 30upx;
					height: 30upx;
				}
			}
		}
		.shopfix {
			box-sizing: border-box;
			z-index: 100;
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			width: 750upx;
		}
		.goodsBox {
			border-radius: 20upx 20upx 0 0;
			background-color: #fff;
			.goodsLine {
				/* #ifndef APP-PLUS */
				position: sticky;
				top: 100upx;
				padding: 20upx 0 20upx 0;
				/* #endif */
				/* #ifdef APP-PLUS */
				position: sticky;
				top: var(--status-bar-height);
				padding: 25upx 0 30upx 0;
				/* #endif */
				z-index: 200;
				background-color: #fff;
				display: flex;
				align-items: center;
				.item {
					text-align: center;
					width: 20%;
					font-size: 32upx;
					height: 50upx;
					display: flex;
					align-items: center;
					justify-content: center;

					image {
						width: 30upx;
						height: 30upx;
					}
				}

				.active {
					color: $mainColor;
					font-weight: bold;
					position: relative;

					.uni-icons {
						position: absolute;
						right: 20upx;
						top: 50%;
						transform: translateY(-40%);
					}

					view {
						bottom: -10upx;
						left: 50%;
						transform: translateX(-50%);
						position: absolute;
						display: inline-block;
						height: 5upx;
						width: 54upx;
						background-color: $mainColor;
					}
				}
			}

			.listBox {
				.content {
					padding: 0 20upx;
					height: 280upx;
					display: flex;
					align-items: center;
					.logo {
						width: 250upx;
						height: 250upx;
						margin: 0 20upx 0 0;
						.tip{
							background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
							border-radius:10upx 0 10upx 0;
							font-size:24upx;
							position: absolute;
							z-index: 10;
							color: #fff;
							padding: 0 10upx;
						}
						.tip2{
							 background:linear-gradient(270deg,rgba(172,202,255,1) 0%,rgba(112,165,255,1) 100%);
						}
						.tip3{
							background:linear-gradient(270deg,rgba(255,199,5,1) 0%,rgba(255,150,2,1) 100%);
						}
						.tip4{
							background:linear-gradient(270deg,rgba(26,255,163,1) 0%,rgba(45,193,132,1) 100%);
						}
						.tip5{
							background:linear-gradient(270deg,rgba(255,227,69,1) 0%,rgba(255,186,25,1) 100%);
						}
						.tip6{
							background:linear-gradient(270deg,rgba(193,172,255,1) 0%,rgba(164,112,255,1) 100%);
						}
						.tip7{
							background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						}
						.tip8{
							background:linear-gradient(270deg,rgba(255,157,149,1) 0%,rgba(240,97,85,1) 100%);
						}
						.tip9{
							background:linear-gradient(270deg,#ffa200 0%,#FF6700 100%);
						}
						image{
							width: 250upx;
							height: 250upx;
							border-radius: 10upx;
						}
					}
					.info {
						height: 280upx;
						border-bottom: 1upx solid #eeeeee;
						flex:1;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						padding: 20upx 0;
						box-sizing: border-box;
						.name {
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price {
							margin: 10upx 0 10upx 0;
							color: $redColor;
							font-size: 32upx;
							font-weight: bold;
							display: flex;
							align-items: center;
							text {
								margin: 0 2upx 0 0;
							}
							view{
								font-size: 20upx;
								color: #999;
								font-weight: normal;
								margin: 2upx 0 0 10upx;
							}
						}
						.number {
							position: relative;
							color: #999999;
							font-size: 22upx;
							text {
								margin: 0 10upx 0 0;
							}
						}
					}
					&:last-child{
						.info{
							border-color: #fff;
						}
					}
				}
			}

			.listBox2 {
				margin: 0 20upx;
				display: flex;
				justify-content: space-between;
				flex-wrap: wrap;
				.content {
					border: 1upx solid #e5e5e5;
					width: 346upx;
					margin: 0 0 25upx 0;
					border-radius: 10upx;
					padding: 0 0 10upx;
					box-sizing: border-box;
					overflow: hidden;
					.logo {
						width: 342upx;
						height: 342upx;
						border-radius: 10upx;
						.tip{
							background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
							border-radius:10upx 0 10upx 0;
							font-size:24upx;
							position: absolute;
							z-index: 10;
							color: #fff;
							padding: 0 10upx;
						}
						.tip2{
							 background:linear-gradient(270deg,rgba(172,202,255,1) 0%,rgba(112,165,255,1) 100%);
						}
						.tip3{
							background:linear-gradient(270deg,rgba(255,199,5,1) 0%,rgba(255,150,2,1) 100%);
						}
						.tip4{
							background:linear-gradient(270deg,rgba(26,255,163,1) 0%,rgba(45,193,132,1) 100%);
						}
						.tip5{
							background:linear-gradient(270deg,rgba(255,227,69,1) 0%,rgba(255,186,25,1) 100%);
						}
						.tip6{
							background:linear-gradient(270deg,rgba(193,172,255,1) 0%,rgba(164,112,255,1) 100%);
						}
						.tip7{
							background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						}
						.tip8{
							background:linear-gradient(270deg,rgba(255,157,149,1) 0%,rgba(240,97,85,1) 100%);
						}
						.tip9{
							background:linear-gradient(270deg,#ffa200 0%,#FF6700 100%);
						}
						image{
							width: 342upx;
							height: 342upx;
						}
					}
					.info {
						margin: 0 10upx 0;
						padding: 0 0 10upx;
						.name {
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
						.price {
							margin: 5upx 0 8upx;
							color: $redColor;
							font-size: 24upx;
							font-weight: bold;
							display: flex;
							align-items: center;
							text {
								margin: 0 2upx 0 0;
							}
							view{
								font-size: 20upx;
								color: #999;
								font-weight: normal;
								margin: 0 0 0 10upx;
							}
						}
						.number {
							position: relative;
							color: #999999;
							font-size: 22upx;
							text {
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
			z-index: 100;
			/* #ifndef APP-PLUS */
			top: 240upx;
			/* #endif */
			/* #ifdef APP-PLUS */
			top: calc(240upx + var(--status-bar-height));
			/* #endif */
			bottom: 0;
			width: 100%;
			display: flex;
			.leftBox {
				border-radius: 10upx 0 0 0;
				width: 224upx;
				position: absolute;
				top: 0;
				/* #ifndef APP-PLUS */
				bottom:100upx;
				/* #endif */
				/* #ifdef APP-PLUS */
				bottom: calc(100upx + var(--status-bar-height));
				/* #endif */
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
				top: 0;
				/* #ifndef APP-PLUS */
				bottom:100upx;
				/* #endif */
				/* #ifdef APP-PLUS */
				bottom: calc(100upx + var(--status-bar-height));
				/* #endif */
				left: 242upx;
				width: 486upx;
				.rightBox2 {
					margin: 0 0 0 10upx;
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
							width: 294upx;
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
							}
							.price{
								color: $redColor;
								font-size: 24upx;
								display: flex;
								align-items: center;
								justify-content: space-between;
							}
						}
					}
				}
			}
		}

		.emptyBox {
			text-align: center;
			image {
				width: 116upx;
				height: 116upx;
				margin: 300upx 0 0 0;
			}

			.first {
				margin: 40upx 0 12upx;
				font-size: 28upx;
			}
		}
		.bottomContainer {
			display: flex;
			justify-content: space-evenly;
			height: 100upx;
			background-color: #FFFFFF;
			position: fixed;
			bottom: 0;
			width: 100%;
			z-index: 300;
			.item {
				text-align: center;
				font-size: 20upx;
				flex:1;
				image {
					margin: 10upx 0 10upx 0;
					height: 40upx;
					width: 40upx;
				}
				view {
					margin: -10upx 0 0 0;
					&.active {
						color: $mainColor;
					}
				}
			}
		}
	}
</style>
