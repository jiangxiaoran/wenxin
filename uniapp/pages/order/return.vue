<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  right-icon="more-filled" title="退换/售后"  :default="false" @clickLeft="clickLeft" @clickRight="$refs.topPopup.open()" :backgroundColor="$mainColor" color="#fff" />
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in returnList" :key="index">
				<view class="store">
					<view class="left" @click="goUrl(item)">
						<image src="/static/icon/shop.png" />
						<text v-if="item.store">{{item.store.store_name}}</text>
						<text v-if="!item.store"></text>
						<uni-icons type="arrowright" size="12" color="#999" />
					</view>
					<view class="right">{{item.return_state_name}}</view>
				</view>

				<view class="good" v-for="(item2,index2) in item.items" :key="index2" @click="goDetail('/order/returnDetail?return_id='+item.return_id)">
					<image v-if="item2.order_source_flag == 1" :src="toImgSize(item2.order_item_image,200)" mode="aspectFill"/>
					<image v-else :src="item2.order_item_image" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item2.item_name}}</view>
						<view class="spec">
							<text>{{item2.spec_info=='null'?'':item2.spec_info}}</text>
							<text>x{{item2.order_item_quantity}}</text>
						</view>
						<view class="price">退款：¥{{item.return_refund_amount.toFixed(2)}}</view>
					</view>
				</view>
				<view class="button">
					<view @click="goDetail('/order/returnDetail?return_id='+item.return_id)">退款详情</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptyOrder.png" />
			<view>您还没有相关的订单～</view>
		</view>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
		<xzw-fastJump ref="topPopup"/>
		<uni-load-more :status="more" v-if="records>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				returnList: [],
				records: 1,
				title:'',
				page:1,
				total:1,
				more:'',
				order_typ:'normal',
				is_mp:false
			}
		},
		methods: {
			goDetail(url){
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			clickLeft(){
				if(this.is_mp){
					this.jump('/shop/index?tab=2&id='+uni.getStorageSync('shopId'))
				}else{
					this.jump('/user/user')
				}
			},
			goUrl(item){
				if(item.store){
					if(item.store.store_id){
						this.jump('/store/store?store_id='+item.store.store_id)
					}
				}
			},
			deleteOrder(order_id) {
				this.order_id = order_id
				this.$refs.confirmPopup.show()
				this.title = '确认删除订单？（删除订单之后无法恢复，请慎重考虑）'
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				this.$post('index.php?ctl=User_Order&met=receive&typ=json', {
						order_id: this.order_id
					})
					.then(res => {
						this.toast(res.msg)
						this.getList()
					})
			},
			getList() {
				this.more="loading"
				var data={
					page:this.page,
					order_typ: this.order_typ
				}
				if(this.is_mp){
					data.is_mp=1
				}
				this.$post('index.php?ctl=User_Return&met=lists&typ=json',data)
				.then(res => {
					this.records = res.data.records
					this.total=res.data.total
					this.returnList = this.returnList.concat(res.data.items)
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			if(e.order_typ=='vir'){
				this.order_typ='vir'
			}
			if(this.$state.hasLogin){
				if(e.is_mp){
					this.is_mp=true
				}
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
		padding: 20upx 0 0 0;
		.main {
			.content {
				width: 710upx;
				background-color: #fff;
				margin: 0 auto 24upx;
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
						font-weight: bold;

						image {
							width: 32upx;
							height: 28upx;
							margin: 0 16upx 0 2upx;
						}

						.uni-icons {
							margin: 10upx 0 0 10upx;
						}
					}

					.right {
						margin: 5upx 0 0 0;
						font-size: 26upx;
						color: #999999;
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
						width: 480upx;
						.name {
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.spec {
							margin: 10upx 0 10upx 0;
							color: #999999;
							font-size: 26upx;
							display: flex;
							justify-content: space-between;
						}

						.price {
							font-size: 26upx;
						}
					}
				}

				.button {
					display: flex;
					flex-direction: row-reverse;
					view {
						width: 186upx;
						height: 60upx;
						border-radius: 43upx;
						border: 1upx solid $mainColor;
						color: $mainColor;
						text-align: center;
						line-height: 60upx;
						font-size: 26upx;
						margin: 0 0 0 18upx;
					}
				}
			}
		}

		.empty {
			text-align: center;
			color: #999999;
			font-size: 24upx;
			margin: 200upx 0 158upx;
			image {
				width: 148upx;
				height: 142upx;
				margin: 158upx 0 30upx 0;
			}
		}
	}
</style>
