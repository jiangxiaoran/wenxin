<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="核销详情" :backgroundColor="$mainColor" color="#fff"/>
		<!-- #endif -->
		<view class="topBox">
			<view>
				<image src="/static/icon/right2.png" v-if="type==1"/>
				<image src="/static/icon/close4.png" v-if="type==0"/>
				<text>{{type==0?"未核销":"已核销"}}</text>
			</view>
		</view>
		<view class="address" v-if="show">
			<view>买家：{{list.buyer_user_name}}</view>
			<view>买家电话：{{delivery.da_mobile}}</view>
			<view>{{type==0?"付款时间":"核销时间"}}：{{list.order_finished_time}}</view>
			<view v-if="list.order_message!==''">买家留言：{{list.order_message}}</view>
		</view>
		
		<view class="infoBox" v-if="show">
			<view class="good" v-for="(item,index) in list.items" :key="index">
				<image :src="item.order_item_image" mode="aspectFill"/>
				<view class="right">
					<view class="name">{{item.item_name}}</view>
					<view class="number">
						<view class="spec">{{item.spec_info!='null'?item.spec_info:''}}</view>
						<view class="price">
							<view><text class="moneyType">¥</text>{{item.order_item_unit_price}}<text>x{{item.order_item_quantity}}</text></view>
						</view>
					</view>
				</view>
			</view>
			<view class="total" v-if="list.order_state_id!==2010">已付款：<text class="moneyType">¥</text><text>{{list.order_payment_amount}}</text></view>
			<view class="total" v-if="list.order_state_id==2010">待付款：<text class="moneyType">¥</text><text>{{list.order_payment_amount}}</text></view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				delivery:[],
				list:[],
				records:1,
				total:1,
				page:1,
				rows:10,
				type:0,
				show:false
			};
		},
		methods: {
			getList() {
				this.more="loading"
				this.$get('index.php?ctl=User_Order&met=detail&typ=json',{
					order_id:this.order_id
				})
				.then(res => {
					this.delivery = res.data.delivery
					this.list=res.data
					this.show=true
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.order_id=e.order_id
				this.type=e.type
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
	.container{
		.topBox{
			background-color: $mainColor;
			height: 200upx;
			view{
				padding: 60upx 0 0 0;
				display: flex;
				align-items: center;
				justify-content: center;
				color: #fff;
				font-size: 32upx;
				image{
					height: 40upx;
					width: 40upx;
					margin: 0 14upx 0 0;
				}
			}
		}
		.address {
		    background-color: #fff;
		    border-radius: 20upx;
		    position: relative;
		    padding: 32upx 32upx 20upx 30upx;
		    view {
		        margin: 12upx 0 0 0;
		        font-size: 24upx;
		        color: #999999;
		    }
		}
		.infoBox{
			background-color: #fff;
			padding: 46upx 20upx 0;
			box-sizing: border-box;
			height: 324upx;
			.good{
				display: flex;
				padding: 0 0 38upx 0;
				border-bottom: 1upx solid #EDEDED;
				image{
					width: 150upx;
					height: 150upx;
					margin: 0 20upx 0 0;
				}
				.right{
					width: 540upx;
					.name{
						height: 80upx;
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.number{
						margin: 20upx 0 0 0;
						display: flex;
						justify-content: space-between;
						.spec{
							color: #999;
							font-size: 26upx;
						}
						.price{
							font-size: 32upx;
							color: $redColor;
							text:last-child{
								margin: 0 0 0 8upx;
								color: #999;
								font-size: 26upx;
							}
						}
					}
				}
			}
			.total{
			    line-height: 96upx;
				text-align: right;
				font-size: 32upx;
				text{
					color: $redColor;
				}
			}
		}
	}
</style>
