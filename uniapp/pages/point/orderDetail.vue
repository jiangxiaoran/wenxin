<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="订单详情" backgroundColor="linear-gradient(90deg,rgba(255,195,0,1) 0%,rgba(255,169,64,1) 100%)" color="#fff" />
		<!-- #endif -->
		<view class="mainBox" v-if="show">
			<view class="topBox">
				<view class="center">
					<image src="/static/icon/point_finish.png"/>
					<view v-if="list.order_state_id==2010">待付款</view>
					<view v-if="list.order_state_id==2020||list.order_state_id==2030">待发货</view>
					<view v-if="list.order_state_id==2040">待收货</view>
					<view v-if="list.order_state_id==2060">兑换成功</view>
				</view>
			</view>
			<view class="main">
				<view class="good">
					<image :src="good.order_item_image" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{good.item_name}}</view>
						<view class="number">x{{good.order_item_quantity}}</view>
					</view>
				</view>
				<view class="content"><text class="first">会员积分</text><text>{{good.order_item_points_fee}}积分<text v-if="good.order_item_payment_amount>0">+{{good.order_item_payment_amount}}元</text></text></view>
				<view class="content"><text class="first">兑换时间</text><text>{{good.order_item_time}}</text></view>
				<view class="content"><text class="first">订单号</text><text>{{good.order_id}}</text></view>
			</view>
			<view class="bottomBox" v-if="list.order_state_id==2010">
				<view @click="$refs.payPopup.open()">去付款</view>
			</view>
			<view class="bottomBox" v-if="list.order_state_id==2040">
				<view @click="$refs.confirmPopup.show()">确认收货</view><view @click="jump('/order/orderTransport?order_id='+order_id)">查看物流</view>
			</view>
		</view>
		<xzw-centerPopup ref="confirmPopup" title="确认收货吗？" @confirmClick="confirmClick" color="#FFC300"/>
		<xzw-payPopup ref="payPopup" :payMoney="good.order_item_payment_amount" :order_id="order_id" :order_type="2" color="#FFC300"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:{},
				good:[],
				code:'',
				order_id:'',
				show:false
			};
		},
		methods: {
			getList(order_id) {
				this.$get('index.php?ctl=User_Order&met=detail&typ=json',{
					order_id:this.order_id
				}).then(res => {
					this.show=true
					this.list=res.data
					this.good=res.data.items[0]
					this.good.order_item_image=this.toImgSize(this.good.order_item_image)
				})
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				this.$post('index.php?ctl=User_Order&met=receive&typ=json', {
					order_id: this.order_id
				}).then(res => {
					if (res.status == 200) {
						this.getList()
					} else {
						this.toast(res.msg)
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.order_id){
					this.order_id=e.order_id
					this.getList()
				}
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
			margin: -80upx 0 0 0;
			width:750upx;
			height:320upx;
			background:linear-gradient(90deg,rgba(255,195,0,1) 0%,rgba(255,169,64,1) 100%);
			.center{
				padding:160upx 0 0 0;
				font-size: 32upx;
				display: flex;
				justify-content: center;
				color: #fff;
				image{
					width: 104upx;
					height: 82upx;
					margin: -30upx 12upx 0 0;
				}
			}
		}
		.main{
			padding: 42upx 20upx 0;
			background-color: #fff;
			.good{
				margin: 0 0 10upx 0;
				display: flex;
				align-items: center;
				image{
					height: 104upx;
					width: 104upx;
					border-radius: 10upx;
					margin: 0 26upx 0 0;
				}
				.info{
					width: 580upx;
					font-size: 26upx;
					color: #999999;
					view:first-child{
						height: 72upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
						color: #333333;
					}
				}
			}
			.content{
				height: 80upx;
				font-size: 26upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.first{
					color: #999999;
				}
			}
		}
		.bottomBox{
			padding: 20upx 20upx 20upx 0;
			box-sizing: border-box;
			display: flex;
			flex-direction: row-reverse;
			background-color: #fff;
			align-items: center;
			position: fixed;
			bottom: 0;
			width: 100%;
			z-index: 50;
			view {
				margin: 0 0 0 20upx;
				color: #FFC300;
				border-radius: 43upx;
				height: 60upx;
				font-size: 26upx;
				text-align: center;
				line-height: 60upx;
				padding: 0 40upx;
				border: 1upx solid #FFC300;
			}
		}
	}
</style>