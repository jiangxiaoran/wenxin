<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="PLUS商品" backgroundColor="#fff" :rightImg="showStatus?'/static/icon/cate2.png':'/static/icon/cate.png'" @clickRight="showStatus=!showStatus"/>
		<!-- #endif -->
		<view :class="showStatus?'content':'afterContent'" v-if="records>0&list.length>0">
			<view class="goodBox" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)">
				<view class="img">
					<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill" lazyLoad/>
				</view>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="bottom">
						<view class="price">
							<text>¥{{item.plus_item_price}}</text><view>¥{{item.product_unit_price}}</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		
		<uni-load-more :status="more" v-if="records>0" />

		<view class="empty" v-if="records==0">
			<image src="/static/icon/good2.png" mode="heightFix"/>
			<view class="first">暂无商品</view>
		</view>
		
		<!-- #ifndef MP-WEIXIN -->
		<xzw-toTop  :style="'right: ' + (scrollTop>1500 ? '40upx':'-1000upx')"/>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<xzw-toTop   v-if="scrollTop>1500"/>
		<!-- #endif -->
	</view>
</template>
<script>
	export default {
		data() {
			return {
				showStatus:false,
				keyword: '',
				more:'more',
				scrollTop:0,
				list: [],
				page:1,
				rows: 10,
				records: 1,
				total:1
			}
		},
		methods: {
			getList() {
				this.more = 'loading'
				this.$get('index.php?ctl=Plus_Product&met=productlist&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.records = this.list.length
					this.total=res.data.total
					if (this.page == this.total||this.total==0) {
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
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
		},
		onLoad(e) {
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	page{
		background-color: #fff;
	}
	.container {
		padding: 0 0 10upx 0;
		.empty {
			text-align: center;
			font-size: 28upx;
			color: #666;
			image {
				height: 100upx;
				margin: 50% 0 20upx 0;
			}
		}
		.content {
			padding: 0 0 12upx;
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
					.name {
						margin: 15upx 0 0 0;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.bottom{
						.price {
							margin: 10upx 0 10upx 0;
							display: flex;
							text {
								height: 40upx;
								display: flex;
								align-items: flex-end;
								transform: translateY(3upx);
								font-size: 32upx;
								font-weight: bold;
								color: $redColor;
							}
							view{
								height: 40upx;
								display: flex;
								align-items: flex-end;
								font-size: 20upx;
								color: #999;
								margin: 0 0 0 12upx;
								text-decoration: line-through;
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
			margin: 12upx 18upx 0;
			.goodBox {
				width: 348upx;
				background-color: #fff;
				border-radius: 10upx;
				margin: 0 0 20upx 0;
				padding: 0 0 10upx 0;
				box-shadow: 0 0 2upx 2upx rgba(0,0,0,0.1);
				.img{
					margin: 0 0 -5upx;
					position: relative;
					image {
						width: 348upx;
						height: 348upx;
						border-radius: 10upx;
					}
				}

				.info {
					font-size: 28upx;
					padding: 0 20upx;
					.name{
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.bottom{
						.price {
							margin: 5upx 0 0 0;
							display: flex;
							text {
								height: 40upx;
								display: flex;
								align-items: flex-end;
								transform: translateY(3upx);
								font-size: 32upx;
								font-weight: bold;
								color: $redColor;
							}
							view{
								height: 40upx;
								display: flex;
								align-items: flex-end;
								font-size: 20upx;
								color: #999;
								margin: 0 0 0 12upx;
								text-decoration: line-through;
							}
						}
					}
				}
			}
		}
	}
</style>
