<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="优惠券"  rightIcon="more-filled" @clickRight="$refs.topPopup.open()" :default="false" @clickLeft="reLaunch('/user/user')"/>
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<view>¥<text>{{item.redenvelopes_price}}</text></view>
					<view class="second">满{{item.redenvelopes_subtotal}}元可用</view>
					<image :src="background3" class="background"/>
				</view>
				<view class="right">
					<view class="titleBox">
						<view class="title">
							<text v-if="item.store_name=='(无)'">平台券</text>
							<text v-if="item.store_name!=='(无)'">店铺券</text>
							<view>{{item.store_name=='(无)'?'无门槛，全平台通用':'仅可购买'+item.store_name+'店铺商品'}}</view>
						</view>
					</view>
					<view v-if="item.redenvelopes_type_name" class="s_title">{{item.redenvelopes_type_name}}</view>
					<view class="bottom">
						<view class="time">{{item.user_redenvelopes_time.slice(0,10)}}-{{item.redenvelopes_end_date.slice(0,10)}}</view>
						<view class="button" @click="reLaunch('/goods/cate')" v-if="item.store_name=='(无)'">立即使用</view>
						<view class="button" @click="goUrl(item)" v-if="item.store_name!=='(无)'">立即使用</view>
					</view>
				</view>
			</view>
		</view>
		<view class="bottomContainer">
			<view @click="navTo('/property/couponHistory')">优惠券使用记录</view>
			<view @click="navTo('/property/couponCenter')">领更多好券</view>
		</view>

		<view v-if="records==0" class="empty">
			<image src="/static/icon/coupon.png" mode="aspectFit" />
			<view class="first">您还没有相关的优惠券</view>
			<view class="second">店铺红包可享受商品优惠</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: 1,
				page:1,
				total:1,
				background3:''
			}
		},
		methods: {
			goUrl(item){
				if(item.category_id){
					this.navTo('/store/store?store_id='+item.store_id+'&cate='+item.category_id.toString())
				}else{
					this.navTo('/store/store?store_id='+item.store_id+'&cate=0')
				}
			},
			getList() {
				this.$get('index.php?ctl=User_Redenvelopes&met=lists&typ=json',{
					page:this.page
				}).then(res => {
					this.total=res.data.total
					this.list = res.data.items
					this.records = res.data.records
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.background3=this.staticPath+'/static/icon/background3.png'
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
		padding: 20upx 0 110upx 0;
		.main {
			margin: 0 20upx;
			.content {
				margin: 0 0 16upx 0;
				height: 228upx;
				display: flex;
				width: 710upx;
				.left {
					width: 272upx;
					height: 228upx;
					color: #fff;
					text-align: center;
					position: relative;
					.background{
						top: 0;
						left: 0;
						z-index: -1;
						position: absolute;
						height: 228upx;
						width: 272upx;
					}

					view:first-child {
						margin: 40upx 0 0 0;
						font-size: 34upx;
						text {
							font-size: 74upx;
							margin: 0 0 0 10upx;
						}
					}
					.second {
						margin: -10upx 0 0 0;
						font-size: 24upx;
					}
				}
				.right {
					width: 444upx;
					background-color: #fff;
					padding: 24upx 18upx 0;
					box-sizing: border-box;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.titleBox {
						// height: 130upx;
						.title {
							font-size: 26upx;
							// height: 130upx;
							display: flex;
							text {
								width: 78upx;
								height: 30upx;
								line-height: 30upx;
								background: #FF3F49;
								border-radius: 6upx;
								color: #fff;
								font-size: 20upx;
								text-align: center;
								display: inline-block;
								margin: 5upx 10upx 0 0;
							}
							view{
								width: 310upx;
							}
						}
					}
					.s_title{
						font-size: 26upx;
						font-weight: 550;
						color: $mainColor;
					}
					.bottom {
						display: flex;
						align-items: center;
						justify-content: space-between;
						.time {
							font-size: 20upx;
							color: #999999;
						}
						.button {
							width: 140upx;
							height: 50upx;
							background: linear-gradient(270deg, rgba(255, 50, 62, 1) 0%, rgba(255, 113, 120, 1) 100%);
							border-radius: 25upx;
							color: #fff;
							font-size: 24upx;
							text-align: center;
							line-height: 50upx;
						}
					}
				}
			}
		}

		.bottomContainer {
			position: fixed;
			bottom: 0;
			width: 750upx;
			height: 100upx;
			background-color: #fff;
			display: flex;
			align-items: center;
			view {
				width: 50%;
				text-align: center;
				font-size: 28upx;
			}
			view:first-child {
				border-right: 1upx solid #D8D8D8;

			}
		}

		.empty {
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

			.second {
				font-size: 24upx;
				color: #999;
			}
		}
	}
</style>
