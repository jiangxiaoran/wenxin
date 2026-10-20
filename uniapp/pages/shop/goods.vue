<template>
	<view class="container">
		<view class="headerBox">
			<view class="topBox">
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" class="back" @click="goback()"/>
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png" class="searchIcon"/>
					<input type="text" placeholder="请输入关键词"  v-model="keyword" @confirm="toSearch">
				</view>
				<image src="/static/icon/cate2.png" v-if="showStatus" @click="showStatus=!showStatus" />
				<image src="/static/icon/cate.png" v-if="!showStatus" @click="showStatus=!showStatus" />
			</view>
			<view class="selectBox">
				<view :class="active==1?'main after':'main'" @click="choose">
					<text v-if="type==1">综合</text>
					<text v-if="type==2">人气排序</text>
					<uni-icons type="arrowdown" size="10" v-if="!popup" />
					<uni-icons type="arrowup" size="10" v-if="popup" />
					<view v-if="active==1"></view>
				</view>
				<view :class="active==2?'number after':'number'" @click="changeType(3)">销量<view v-if="active==2"></view></view>
				<view class="price">
					<text v-if="priceType==1" @click="changeType(4)">价格</text>
					<text v-if="priceType==2" @click="changeType(5)">价格</text>
					<text v-if="priceType==3" @click="changeType(4)">价格</text>
					<image src="/static/icon/paixu.png" v-if="priceType==1" @click="changeType(4)"/>
					<uni-icons type="arrowup" size="10" v-if="priceType==2" @click="changeType(5)"/>
					<uni-icons type="arrowdown" size="10" v-if="priceType==3" @click="changeType(4)"/>
					<view v-if="active==3"></view>
				</view>
			</view>
		</view>

		<view :class="showStatus?'content':'afterContent'" v-if="records>0&&searchList.length>0">
			<view class="goodBox" v-for="(item,index) in searchList" :key="index" @click="jump('/goods/detail?addShop=1&item_id='+item.item_id)">
				<view class="img">
					<view class="tip" v-if="item.activity.activity_type_id==1101">加价购</view>
					<view class="tip tip2" v-if="item.activity.activity_type_id==1102">满赠</view>
					<view class="tip tip3" v-if="item.activity.activity_type_id==1103">限时折扣</view>
					<view class="tip tip4" v-if="item.activity.activity_type_id==1107">满减</view>
					<view class="tip tip5" v-if="item.activity.activity_type_id==1109">积分兑换</view>
					<view class="tip tip6" v-if="item.activity.activity_type_id==1122">秒杀</view>
					<view class="tip tip7" v-if="item.activity.activity_type_id==1123">拼团</view>
					<view class="tip tip8" v-if="item.activity.activity_type_id==1124">砍价</view>
					<view class="tip tip9" v-if="item.is_virtual&!item.activity.activity_type_id">虚拟</view>
					<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill" lazyLoad/>
				</view>
				<view class="info">
					<view class="top">
						<view class="name">{{item.product_name}}</view>
						<view class="ad" v-if="item.product_tips!==''">{{item.product_tips}}</view>
						<view class="tagBox" v-if="item.product_tips==''">
							<view v-for="(item2,index2) in item.activity.product_tags" :key="index2" v-if="item2!==''">{{item2}}</view>
						</view>
					</view>
					<view class="bottom">
						<view class="price">
							<text>¥</text>{{item.activity.activity_item_row.activity_item_price||item.product_unit_price}}
							<view>销量{{item.product_sale_num}}</view>
						</view>
						<view class="number"><text></text><view>{{item.store_name}}</view></view>
					</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />

		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptySearch.png"></image>
			<view class="first">没有找到任何相关信息</view>
			<view class="second">选择或搜索其他商品分类/名称</view>
			<view class="third" @click="jump('/goods/search')">重新搜索</view>
		</view>
		
		<!-- #ifndef MP-WEIXIN -->
		<xzw-toTop  :style="'right: ' + (scrollTop>1500 ? '40upx':'-1000upx')"/>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<xzw-toTop   v-if="scrollTop>1500"/>
		<!-- #endif -->

		<uni-popup ref="changePopup" type="top" @change="change()">
			<view class="changePopup">
				<view @click="changeType(1)">
					<text :class="type==1?'chosen':''">综合</text>
					<uni-icons type="checkmarkempty" size="26" :color="mainColor" v-if="type==1"/>
				</view>
				<view @click="changeType(2)">
					<text :class="type==2?'chosen':''">人气排序</text>
					<uni-icons type="checkmarkempty" size="26" :color="mainColor" v-if="type==2"/>
				</view>
			</view>
		</uni-popup>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				keyword: '',
				searchList: [],
				data: [],
				active: 1,
				type: 1,//1综合,2人气,3销量
				priceType:1,//1无,2升序,3降序
				showStatus: true,
				popup: false,
				records: 1, 
				total:1,
				curpage: 1,
				rows: 10,
				price_from: '',
				price_to: '',
				activity_type_id:'',
				more:'more',
				subsite_id:0,
				mainColor:'',
				scrollTop:0
			}
		},
		methods: {
			toSearch(){
				this.page=1
				this.records=1
				this.searchList=[]
				this.data.keyword=this.keyword
				this.getSearchList()
			},
			getSearchList() {
				this.more = 'loading'
				if(this.activity_type_id!==''){
					this.data.activity_type_id=this.activity_type_id
				}
				this.$get('index.php?ctl=Product&met=lists&typ=json',this.data)
				.then(res => {
					this.searchList = this.searchList.concat(res.data.items)
					this.records = this.searchList.length
					this.total=res.data.total
					if (this.curpage == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			choose() {
				if (!this.popup) {
					this.$refs.changePopup.open()
				} else {
					this.$refs.changePopup.close()
				}
			},
			change() {
				this.popup = !this.popup
			},
			changeType(type) {
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 0
				})
				this.searchList = []
				this.curpage=1
				this.data.curpage=1
				if (type == 1) {
					this.priceType = 1
					this.type = type
					this.data.sidx = ''
					this.data.sord = ''
					this.active = 1
				} else if (type == 2) {
					this.priceType = 1
					this.type = type
					this.data.sidx = 'product_favorite_num'
					this.data.sord = 'DESC'
					this.active = 1
				} else if (type == 3) {
					this.priceType = 1
					this.data.sidx = 'product_sale_num'
					this.data.sord = 'DESC'
					this.active = 2
				} else if (type == 4) {
					this.priceType = 2
					this.data.sidx = 'product_unit_price'
					this.data.sord = 'ASC'
					this.active = 3
				} else {
					this.priceType = 3
					this.data.sidx = 'product_unit_price'
					this.data.sord = 'DESC'
					this.active = 3
				}
				if (this.popup) {
					this.$refs.changePopup.close()
				}
				this.getSearchList()
			}
		},
		onReachBottom() {
			if (this.curpage < this.total) {
				this.curpage++
				this.data.curpage++
				this.getSearchList()
			}
		},
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
		},
		onLoad(e) {
			var that=this
			this.mainColor=this.$mainColor
			uni.getStorage({
				key: 'selectCity',
				success: function(res) {
					that.subsite_id=res.data.subsite_id
				}
			})
			if(e.type=='activity'){
				this.data={
					activity_type:true,
					curpage: this.curpage,
					rows: this.rows,
					subsite_id:this.subsite_id
				}
			}else{
				if (e.keyword!==undefined) {
					this.keyword=decodeURIComponent(e.keyword)
					this.data = {
						keyword: this.keyword,
						curpage: this.curpage,
						rows: this.rows,
						subsite_id:this.subsite_id
					}
				} else {
					this.data = {
						category_id: e.category_id,
						curpage: this.curpage,
						rows: this.rows,
						subsite_id:this.subsite_id
					}
				}
			}
			this.getSearchList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	.container {
		padding: 200upx 0 20upx 0;
		/* #ifdef APP-PLUS */
		padding-top: calc(200upx + var(--status-bar-height));
		/* #endif */
		.changePopup {
			height: 180upx;
			background-color: #fff;
			padding: 160upx 0 0 0;
			/* #ifdef APP-PLUS */
			margin-top:var(--status-bar-height);
			/* #endif */
			view {
				height: 90upx;
				padding: 0 34upx 0 36upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 26upx;
			}

			.chosen {
				font-weight: bold;
			}
		}

		.empty {
			text-align: center;
			image {
				width: 176upx;
				height: 164upx;
				margin: 216upx 0 0 0;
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
				font-size: 26upx;
				display: flex;
				align-items: center;
				justify-content: center;
			}
		}
		.headerBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			padding-top:var(--status-bar-height);
			/* #endif */
			top:0;
			left: 0;
			right: 0;
			margin: 0 auto;
			width: 750upx;
			z-index: 300;
			background-color: #fff;
			.topBox {
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				.back{
					margin: 0 0 0 10upx;
				}
				.center {
					/* #ifdef MP-WEIXIN */
					margin: 0 0 0 20upx;
					/* #endif */
					/* #ifndef MP-WEIXIN */
					margin: 0 0 0 10upx;
					/* #endif */
					flex:1;
					position: relative;
					display: flex;
					align-items: center;
					background-color: #F8F8F8;
					border-radius: 34upx;
					.searchIcon {
						width: 32upx;
						height: 32upx;
						margin: 0 10upx 0 26upx;
					}
					input {
						height: 64upx;
						font-size: 24upx;
						width: 400upx;
					}
				}
				image {
					width: 40upx;
					height: 40upx;
					margin: 0 30upx;
				}
			}

			.selectBox {
				padding: 10upx 0 36upx 0;
				display: flex;
				justify-content: space-around;
				align-items: center;
				font-size: 28upx;

				.main {
					width: 25%;
					text-align: center;
					position: relative;
					.uni-icons {
						margin: 0 0 0 5upx;
					}

					view {
						left: 50%;
						transform: translate(-60%);
						bottom: -10upx;
						position: absolute;
						width: 62upx;
						height: 5upx;
						background-color: $mainColor;
						border-radius: 4upx;
					}
				}

				.number {
					width: 25%;
					text-align: center;
					position: relative;

					view {
						left: 50%;
						transform: translateX(-50%);
						bottom: -10upx;
						position: absolute;
						margin: 0 auto;
						width: 55upx;
						height: 5upx;
						background-color: $mainColor;
						border-radius: 4upx;
					}
				}

				.after {
					font-weight: bold;
					font-size: 28upx;
				}

				.price {
					padding: 0 40upx 0 0;
					box-sizing: border-box;
					width: 25%;
					text-align: center;
					position: relative;
					view {
						left: 50%;
						transform: translateX(-66%);
						bottom: -10upx;
						position: absolute;
						width: 55upx;
						height: 5upx;
						background-color: $mainColor;
						border-radius: 4upx;
					}
					image {
						width: 15upx;
						height: 18upx;
						right: 65upx;
						position: absolute;
						top:50%;
						transform: translateY(-50%);
					}
					.uni-icons{
						right: 60upx;
						position: absolute;
						top:50%;
						transform: translateY(-50%);
					}
				}
			}
		}
		.content {
			padding: 12upx 0;
			background-color: #fff;

			.goodBox {
				height: 242upx;
				display: flex;
				.img{
					position: relative;
					width: 222upx;
					height: 222upx;
					margin: 12upx 18upx 10upx 20upx;
					image {
						width: 222upx;
						height: 222upx;
						border-radius: 10upx;
					}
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
				}
				.info {
					border-bottom: 1upx solid #D8D8D8;
					font-size: 28upx;
					flex:1;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					padding: 5upx 20upx 10upx 0;
					box-sizing: border-box;
					.top{
						.name {
							width: 470upx;
							margin: 15upx 0 0 0;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.ad{
							font-size: 24upx;
							color: #999;
							margin-top: 5upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
						.tagBox{
							display: flex;
							align-items: center;
							margin-top: 5upx;
							view{
								display: flex;
								align-items: center;
								justify-content: center;
								margin: 0 10upx 0 0;
								color: $redColor;
								border: 1upx solid $redColor;
								height: 28upx;
								font-size: 22upx;
								padding: 0 5upx;
								border-radius: 8upx;
							}
							view:last-child{
								margin: 0;
							}
						}
					}
					.bottom{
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
							margin: 10upx 0 0 0;
							color: #999999;
							font-size: 22upx;
							display: flex;
							align-items: center;
							text{
								width: 7upx;
								height: 7upx;
								border-radius: 50%;
								background-color: #999;
							}
							view{
								margin: 0 0 0 10upx;
								max-width: 290upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
								color: #999;
							}
						}
					}
				}
			}
			.goodBox:last-child{
				.info {
					border-bottom: 1upx solid #fff;
				}
			}
		}
		.afterContent {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			margin: 0 18upx;
			.goodBox {
				width: 348upx;
				background-color: #fff;
				border-radius: 10upx;
				margin: 0 0 20upx 0;
				padding: 0 0 10upx 0;
				.img{
					margin: 0 0 -5upx;
					position: relative;
					image {
						width: 348upx;
						height: 348upx;
						border-radius: 10upx;
					}
					.tip{
						background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
						border-radius:10upx 0 10upx 0;
						font-size:26upx;
						position: absolute;
						z-index: 10;
						color: #fff;
						padding: 0 15upx;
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
				}

				.info {
					font-size: 28upx;
					padding: 0 20upx;
					.top{
						.name {
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.ad{
							font-size: 24upx;
							color: #999;
							margin-top: 5upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
						.tagBox{
							display: flex;
							align-items: center;
							margin: 5upx 0 0 0;
							view{
								display: flex;
								align-items: center;
								justify-content: center;
								margin: 0 10upx 0 0;
								color: $redColor;
								border: 1upx solid $redColor;
								height: 28upx;
								font-size: 22upx;
								padding: 0 5upx;
								border-radius: 8upx;
							}
							view:last-child{
								margin: 0;
							}
						}
					}
					.bottom{
						.price {
							margin: 5upx 0 0 0;
							color: $redColor;
							font-size: 32upx;
							font-weight: bold;
							display: flex;
							align-items: center;
							text {
								font-size: 24upx;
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
							margin: 6upx 0 0 0;
							color: #999999;
							font-size: 22upx;
							display: flex;
							align-items: center;
							text{
								width: 7upx;
								height: 7upx;
								border-radius: 50%;
								background-color: #999;
							}
							view{
								margin: 0 0 0 10upx;
								max-width: 290upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
								color: #999;
							}
						}
					}
				}
			}
		}
	}
</style>
