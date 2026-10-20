<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		  <uni-status-bar/>
		  <!-- #endif -->
		<view :class="!selectPopup?'header':'header cheader'">
			<view class="topBox">
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" class="back" @click="goback()" />
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png" class="searchIcon"/>
					<input type="text" placeholder="搜索商品名称" @click="jump('/seller/goodSearch')" :value="keyword" disabled>
				</view>
				<image src="/static/icon/cate.png" v-if="showStatus" @click="showStatus=!showStatus" />
				<image src="/static/icon/cate2.png" v-if="!showStatus" @click="showStatus=!showStatus" />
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
				<view class="shaixuan" @click="openSelect()">筛选
					<image src='/static/icon/shaixuan.png'/>
				</view>
			</view>
		</view>

		<view :class="showStatus?'content':'afterContent'" v-if="records>0&&searchList.length>0">
			<view class="goodBox" v-for="(item,index) in searchList" :key="index" @click="navTo('/seller/goodDetail?product_id='+item.product_id)">
				<view class="img">
					<view class="tip" v-if="item.product_is_distributed">已分销</view>
					<xzw-imgcache :src="toImgSize(item.product_image,300)" mode="aspectFill"/>
				</view>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="bottom">
						<view class="sub price"><text>利润率</text>{{item.product_retail_min_rate}}%~{{item.product_retail_max_rate}}%</view>
						<view class="sub price"><text>批发价</text>¥{{item.product_unit_price.toFixed(2)}}</view>
						<view class="sub number"><text>销量</text>{{item.product_sale_num}}</view>
					</view>
				</view> 
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />

		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptySearch.png"></image>
			<view class="first">没有找到相关商品</view>
		</view>

		<uni-popup ref="changePopup" type="top" @change="change()">
			<view class="changePopup">
				<view @click="changeType(1)">
					<text :class="type==1?'chosen':''">综合</text>
					<uni-icons type="checkmarkempty" size="28" :color="$mainColor" v-if="type==1"/>
				</view>
				<view @click="changeType(2)">
					<text :class="type==2?'chosen':''">人气排序</text>
					<uni-icons type="checkmarkempty" size="28" :color="$mainColor" v-if="type==2"/>
				</view>
			</view>
		</uni-popup>
		<!-- 右侧弹窗 -->
		<uni-popup ref="selectPopup" type="right" @change="selectChange">
			<view class="selectPopup">
				<view class="content">
					<view class="title">价格区间</view>
					<view class="sub">
						<input type="number" placeholder="最低价格" maxlength="8" v-model="price_from">
						<view></view>
						<input type="number" placeholder="最高价格" maxlength="8" v-model="price_to">
					</view>
				</view>
				<view class="bottom">
					<view @click="renew()">重置</view>
					<view @click="confirm()">确定</view>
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
				showStatus: true, //视图模式
				popup: false,
				selectPopup: false,
				curpage: 1,
				rows: 10,
				searchArr: [],
				records: 1, //总条数
				price_from: '',
				price_to: '',
				more:'more',
				subsite_id:''
			}
		},
		methods: {
			openSelect() {
				if (this.popup) {
					this.$refs.changePopup.close()
				}
				this.$refs.selectPopup.open()
			},
			getSearchList() {
				this.more = 'loading'
				this.$post('index.php?&mdu=supplier&ctl=Product&met=lists&typ=json',this.data)
					.then(res => {
						this.total=res.data.total
						this.searchList = this.searchList.concat(res.data.items)
						this.records = this.searchList.length
						if (this.curpage == this.total) {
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
			selectChange() {
				this.selectPopup = !this.selectPopup
			},
			changeType(type) {
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 0
				})
				this.searchList = []
				this.curpage = 1
				this.data.curpage = 1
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
			},
			renew(){
				this.price_from=''
				this.price_to= ''
			},
			confirm() {
				this.searchList = []
				this.curpage = 1
				this.data.curpage = 1
				if (this.price_from != '') {
					this.data.price_from = this.price_from
				} else{
					delete this.data.price_from
				}
				if (this.price_to != '') {
					this.data.price_to = this.price_to
				}else{
					delete this.data.price_to
				}
				this.$refs.selectPopup.close()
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
		onLoad(e) {
			if(this.$state.hasLogin){
				var that=this
				uni.getStorage({
					key: 'selectCity',
					success: function(res) {
						that.subsite_id=res.data.subsite_id
					}
				})
				if (e.keyword) {
					this.keyword=decodeURIComponent(e.keyword)
					this.data = {
						keyword: this.keyword,
						curpage: this.curpage,
						rows: this.rows,
						subsite_id:this.subsite_id
					}
				}else {
					this.data = {
						curpage: this.curpage,
						rows: this.rows,
						subsite_id:this.subsite_id
					}
				}
				this.searchArr = this.data
				this.getSearchList()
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
		padding: 200upx 0 30upx 0;
		.selectPopup {
			width: 616upx;
			height: 2000upx;
			background-color: #fff;
			position: absolute;
			right: 0;
			/* #ifndef MP-WEIXIN */
			padding-top:var(--status-bar-height);
			/* #endif */
			.content {
				margin: 30upx 0 20upx 38upx;
				.title {
					font-weight: bold;
					font-size: 28upx;
					margin: 0 0 30upx 0;
				}
				.sub {
					position: relative;
					font-size: 24upx;
					display: flex;
					flex-wrap: wrap;
					view {
						border-top: 1upx solid #999999;
						width: 38upx;
						height: 0;
						margin: auto 30upx;
					}
					input {
						margin: 0 0 0 0;
						width: 230upx;
						height: 60upx;
						line-height: 60upx;
						border-radius: 30upx;
						background-color: #F7F7F7;
						font-size: 24upx;
						text-align: center;
					}
				}
			}
			.bottom {
				width: 616upx;
				display: flex;
				position: fixed;
				bottom: 0;
				view {
					width: 50%;
					font-size: 30upx;
					height: 88upx;
					line-height: 88upx;
					text-align: center;
				}
				view:first-child {
					border-top: 1upx solid #d8d8d8;
					box-sizing: border-box;
					background-color: #fff;
				}

				view:last-child {
					background-color: $mainColor;
					border-top: 1upx solid $mainColor;
					color: #fff;
				}
			}
		}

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
			view {
				margin: 40upx 0 12upx;
				font-size: 28upx;
				font-weight: bold;
			}
		}
		.header {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			left: 0;
			z-index: 300;
			width: 100%;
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

				.shaixuan {
					width: 25%;
					text-align: center;

					image {
						width: 22upx;
						height: 22upx;
						margin: 0 0 0 10upx;
					}
				}
			}
		}

		.cheader {
			z-index: 50;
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
					margin: 12upx 0 10upx 20upx;
					.tip{
						background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						border-radius:10upx 0 10upx 0;
						font-size:24upx;
						position: absolute;
						z-index: 10;
						color: #fff;
						padding: 0 10upx;
					}
					image {
						width: 222upx;
						height: 222upx;
						border-radius: 10upx;
					}
				}
				.info {
					border-bottom: 1upx solid #e5e5e5;
					font-size: 28upx;
					flex:1;
					padding: 10upx 20upx;
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					.name {
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.bottom{
						.sub {
							font-size: 24upx;
							color: $redColor;
							line-height: 40upx;
							text {
								display: inline-block;
								margin: 0  15upx 0 0;
								color: #999999;
							}
						}
						.number{
							color: #999999;
							text{
								width: 70upx;
								margin: 0;
							}
						}
					}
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
					.tip{
						background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						border-radius:10upx 0 10upx 0;
						font-size:26upx;
						position: absolute;
						z-index: 10;
						color: #fff;
						padding: 0 15upx;
					}
					image {
						width: 348upx;
						height: 348upx;
						border-radius: 10upx;
					}
				}
				.info {
					font-size: 28upx;
					padding: 0 20upx;
					.name {
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
					.sub {
						font-size: 24upx;
						color: $redColor;
						line-height: 40upx;
						text {
							display: inline-block;
							width: 80upx;
							margin: 0  15upx 0 0;
							color: #999999;
						}
					}
					.number{
						color: #999999;
						text{
							width: 70upx;
							margin: 0;
						}
					}
				}
			}
		}
	}
</style>
