<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="核销记录" />
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/seller/saleDetail?type=1&order_id='+item.order_id)">
				<view class="goodBox">
					<image :src="item.order_item_image" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.item_name}}</view>
						<view class="number">
							<view class="spec">{{item.spec_info!='null'?item.spec_info:''}}</view>
							<view><text class="moneyType">¥</text>{{item.order_item_unit_price}}<text>x{{item.order_item_quantity}}</text></view>
						</view>
					</view>
				</view>
				<view class="other">
					<view class="time">核销时间：{{item.order_verification_finished_time}}</view><view>核销员：{{item.verification_user}}</view>
				</view>
			</view>

			<view v-if="records==0" class="empty">
				<image src="/static/icon/seller_order2.png">
				<view>还没有相关记录</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: 1,
				page: 1,
				rows: 8,
				more: '',
				end:false
			};
		},
		methods: {
			getList() {
				this.more = "loading"
				this.$get('index.php?ctl=Index&met=verification&typ=json', {
						page: this.page,
						rows: this.rows,
						type: 1,
						sidx:'order_id',
						sord:'DESC'
					})
					.then(res => {
						var arr=res.data
						if(arr.length==0){
							this.end=true
						}
						this.list=this.list.concat(res.data)
						this.records=this.list.length
						this.more = "no"
					})
			}
		},
		onReachBottom() {
			if (!this.end) {
				this.page++
				this.getList()
			}
		},
		onLoad() {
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
		.main {
			margin: 0 20upx;
			.content {
				background-color: #fff;
				padding: 26upx 20upx 0;
				border-radius: 10upx;
				margin: 20upx 0 0 0;

				.goodBox {
					padding: 0 0 32upx 0;
					border-bottom: 1upx solid #EDEDED;
					display: flex;

					image {
						height: 150upx;
						width: 150upx;
						border-radius: 10upx;
						margin: 0 14upx 0 0;
					}

					.info {
						width: 496upx;

						.name {
							height: 80upx;
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}

						.number {
							margin: 20upx 0 0 0;
							display: flex;
							align-items: center;
							justify-content: space-between;
							font-size: 26upx;
							color: #999999;

							.price {
								font-size: 32upx;
								color: $redColor;

								text:last-child {
									font-size: 26upx;
									color: #999999;
									margin: 0 0 0 10upx;
								}
							}
						}
					}
				}

				.other {
					height: 86upx;
					display: flex;
					align-items: center;
					font-size: 24upx;
					justify-content: space-between;

					.time {
						color: #999;
					}
				}
			}


			.empty {
				margin-top: 45%;
				text-align: center;
				image {
					height: 92upx;
					width: 76upx;
				}
				view {
					margin: 22upx 0 0 0;
					font-size: 28upx;
				}
			}
		}
	}
</style>
