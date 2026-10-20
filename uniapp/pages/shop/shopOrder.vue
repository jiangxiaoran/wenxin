<template>
	<view class="container">
		<view class="headerBox">
			<view class="topBox"> 
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" @click="goback()" color="#fff" />
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png"/>
					<input type="text" placeholder="搜索商品名/订单号" v-model="order_key" @confirm="getList(2)">
					<text class="xzwBtn" v-if="order_key!=''" @click="getList(2)">搜索</text>
				</view>
				<uni-icons type="more-filled" size="20" color="#fff" @click="$refs.topPopup.open()" v-if="order_key==''"/>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="change" activeColor="#fff" color="#fff" :bgColor="$mainColor" lineColor="#fff"/>
		</view>

		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in orderList" :key="index">
				<view class="store">
					<view class="left" @click="jump('/store/store?store_id='+item.store_id)">
						<image src="/static/icon/shop.png"/>
						<text>{{item.store_name}}</text>
						<uni-icons type="arrowright" size="12" color="#999"/>
					</view>
					<view class="right">{{item.micro_is_sett==2?'已结算':'待结算'}}</view>
				</view>
				<view class="good" v-for="(item2,index2) in item.item" :key="index2" @click="jump('/order/orderDetail?is_shop=1&is_mp=1&type=back&order_id='+item.order_id)">
					<xzw-imgcache :src="toImgSize(item2.order_item_image,200)" mode="aspectFill"/>
					<view class="info">
						<view class="xzw_word2">{{item2.item_name}}</view>
						<view class="bottom">
							<view class="spec">
								<text>{{item2.spec_info=='null'?'':item2.spec_info}}</text>
								<text>x{{item2.order_item_quantity}}</text>
							</view>
							<view class="price">
								<text>¥</text>{{item2.order_item_payment_amount.toFixed(2).split(".")[0]}}<text>.{{item2.order_item_payment_amount.toFixed(2).split(".")[1]}}</text><text v-if="item2.order_item_points_fee">+{{item2.order_item_points_fee}}积分</text>
							</view>
						</view>
					</view>
				</view>
				<view class="buttonLine">
					<view class="left"><view class="text_center"><text></text></view>预估收入 ¥{{item.uo_buy_commission}}</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptyOrder.png"/>
			<view>您还没有相关的订单～</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<xzw-fastJump ref="topPopup"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['全部', '待结算', '已完成'],
				page:1,
				records: 1,
				current: 0,
				orderList: [],
				order_key: '',
				order_id:'',
				total:1,
				more:''
			};
		},
		methods: {
			change(e) {
				this.current = e
				this.getList(2)
			},
			getList(e) {
				if(e==2){
					this.records=1
					this.page=1
					this.orderList=[]
				}
				this.more="loading"
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 0
				})
				this.$get('index.php?ctl=Micro_Store&met=microOrderLists&typ=json', {
					page:this.page,
					micro_is_sett:this.current==0?'':this.current,
					order_key: this.order_key
				}).then(res => {
					this.total=res.data.total
					this.records = res.data.records
					this.orderList = this.orderList.concat(res.data.items)
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			if(e.id){
				this.current = e.id
			}
			if(this.$state.hasLogin){
				this.getList()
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
		padding: 210upx 0 10upx 0;
		/* #ifdef APP-PLUS */
		padding-top: calc(var(--status-bar-height) + 210upx);
		/* #endif */
		.headerBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			top:0;
			left: 0;
			width: 750upx;
			height: 190upx;
			z-index: 50;
			background-color: $mainColor;
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx 0 10upx;
				box-sizing: border-box;
				.center {
					flex:1;
					position: relative;
					background-color: #F8F8F8;
					border-radius: 34upx;
					margin: 0 10upx;
					image {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						width: 610upx;
						height: 64upx;
						padding: 0 100upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
					}
					.xzwBtn{
						background-color: $lightColor;
						color: #fff;
						position: absolute;
						top:50%;
						right:6upx;
						transform: translateY(-50%);
						width: 120upx;
						height: 60upx;
						color: #fff;
						font-size: 24upx;
						border-radius: 30upx;
					}
				}
			}
		}

		.main {
			.content {
				width: 710upx;
				background-color: #fff;
				margin: 0 auto 24upx auto;
				border-radius: 18upx;
				padding: 20upx 20upx 26upx 20upx;
				box-sizing: border-box;
				.store {
					font-size: 32upx;
					display: flex;
					justify-content: space-between;
					align-items: center;
					.left {
						display: flex;
						align-items: center;
						image {
							width: 32upx;
							height: 28upx;
							margin: 0 16upx 0 0;
						}
						text {
							max-width: 360upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
						.uni-icons {
							margin: 8upx 0 0 10upx;
						}
					}
					.right {
						font-size: 26upx;
						color: $mainColor;
					}
				}
				.good {
					display: flex;
					margin: 20upx 0 20upx 0;
					image {
						border-radius: 10upx;
						width: 174upx;
						height: 174upx;
						margin: 0 14upx 0 0;
					}
					.info {
						flex:1;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						font-size: 28upx;
						.bottom{
							.spec {
								color: #999999;
								font-size: 26upx;
								display: flex;
								justify-content: space-between;
							}
							.price {
								margin: 10upx 0 0 0;
								text-align: right;
								color: $redColor;
								font-size: 32upx;
								font-weight: bold;
								text {
									font-size: 24upx;
								}
							}
						}
					}
				}
				.buttonLine {
					align-items: center;
					display: flex;
					justify-content: space-between;
					color: #999999;
					.left{
						font-size: 24upx;
						display: flex;
						align-items: center;
						view{
							width: 32upx;
							height: 32upx;
							background: linear-gradient(180deg, #FE8500 0%, #FF5500 100%);
							border-radius: 50%;
							margin-right: 6upx;
							text{
								background-color: #fff;
								height: 12upx;
								width: 12upx;
								transform:rotate(45deg);
							}
						}
					}
					.xzwBtn {
						width: 186upx;
						height: 60upx;
						border-radius: 43upx;
						border: 1upx solid #ccc;
						font-size: 26upx;
					}
				}
			}
		}

		.empty {
			text-align: center;
			color: #999999;
			font-size: 24upx;
			padding: 60upx 0 158upx;
			image {
				width: 148upx;
				height: 142upx;
				margin: 158upx 0 30upx 0;
			}
		}
	}
</style>
