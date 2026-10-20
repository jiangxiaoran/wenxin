<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="" backgroundColor="transparent" mode="aspectFill" v-if="scrollTop<200"/>
		<uni-nav-bar title="门店详情" backgroundColor="#f8f8f8" mode="aspectFill" v-if="scrollTop>=200"/>
		<!-- #endif -->
		<view class="topBox">
			<image :src="list.chain_img" mode="aspectFill"/>
		</view>
		<view class="store">
			<view class="top">
				<image :src="list.chain_img" mode="aspectFill"/>
				<view class="info">
					<view>门店名称<text>{{list.chain_name}}</text></view>
					<view>门店地址<text>{{list.chain_address}}</text></view>
					<view>联系电话<text>{{list.chain_telephone}}</text></view>
					<view>营业时间<text>{{list.chain_opening_hours}}-{{list.chain_close_hours}}</text></view>
				</view>
			</view>
			<view class="bottom" @click="load">地图<text>查看地图</text></view>
		</view>
		<view class="goodBox">
			<view class="content" v-for="(item,index) in goods" :key="index" @click.stop="navTo('/order/orderConfirm?ifcart=0&cart_id='+item.item_id+'|1'+'&chain_id='+item.chain_id)">
				<xzw-imgcache :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_item_name}}</view>
					<view class="other">
						<view class="left">
							<view class="price">¥<text>{{item.chain_item_unit_price}}</text></view>
							<view class="number">库存<text>{{item.chain_item_quantity}}</text></view>
						</view>
						<view class="button">立即购买</view>
					</view>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: {},
				goods: [],
				scrollTop:0
			};
		},
		methods: {
			load(chain_lat,chain_lng,chain_address){
				uni.openLocation({
					latitude: this.list.chain_lat,
					longitude: this.list.chain_lng,
					name:this.list.chain_address,
					success: function (e) {
						console.log(e);
					}
				})
			},
			getList() {
				this.$get('index.php?ctl=Chain&met=getChainInfo&typ=json', {
					chain_id: this.chain_id
				}).then(res => {
					this.list = res.data
					this.list.chain_img=this.toImgSize(this.list.chain_img)
				})
			},
			getGoods() {
				this.$get('index.php?ctl=Chain&met=listsChainItems&typ=json', {
					chain_id: this.chain_id
				})
				.then(res => {
					this.goods = res.data.items
				})
			}
		},
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
		},
		onLoad(e) {
			this.chain_id = e.chain_id
			this.getList()
			this.getGoods()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 0 0 30upx 0;
		.topBox {
			margin: -80upx 0 0 0;
			width: 100%;
			height: 750upx;
			image {
				width: 100%;
				height: 750upx;
			}
		}

		.store {
			background-color: #fff;
			padding: 20upx 20upx 0;
			border-radius: 20upx;
			.top {
				font-size: 24upx;
				display: flex;
				padding: 0 0 30upx 0;
				image {
					height: 170upx;
					width: 170upx;
					margin: 0 32upx 0 0;
				}
				.info {
					view {
						color: #999999;
						line-height: 44upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;

						text {
							margin: 0 0 0 16upx;
							color: #333333;
						}
					}
				}
			}

			.bottom {
				border-top: 1upx solid #d8d8d8;
				height: 88upx;
				line-height: 88upx;
				font-size: 24upx;
				color: #999999;

				text {
					margin: 0 0 0 20upx;
					color: #333333;
				}
			}
		}

		.goodBox {
			padding: 20upx;
			background-color: #fff;
			.content {
				display: flex;
				align-items: center;
				image {
					height: 222upx;
					width: 222upx;
					margin: 0 22upx 0 0;
				}
				.info {
					padding: 20upx 0;
					height: 250upx;
					box-sizing: border-box;
					border-bottom: 1upx solid #D8D8D8;
					flex:1;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.name {
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.other{
						display: flex;
						align-items: center;
						justify-content: space-between;
						.left{
							.price{
								color: $redColor;
								font-size: 24upx;
								text{
									font-size: 32upx;
									margin: 0 10upx 0 0;
								}
							}
							.number{
								font-size: 24upx;
								color: #999999;
								text{
									margin: 0 0 0 10upx;
								}
							}
						}
						.button{
							width:182upx;
							height:60upx;
							border-radius:43upx;
							border: 2upx solid $mainColor;
							color: $mainColor;
							font-size: 26upx;
							display: flex;
							align-items: center;
							justify-content: center;
						}
					}
				}
			}
			.content:last-child{
				.info{
					margin: 0;
					border: none;
				}
			}
		}
	}
</style>
