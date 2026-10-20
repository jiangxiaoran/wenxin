<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="订单确认"/>
		<!-- #endif -->
		<view class="main">
			<view class="addressBox" v-if="show" @click="navTo('/address/orderAddress?type=4&activity_item_id='+activity_item_id)">
				<view class="content"><text class="left">收货人:</text> <text>{{address.ud_name}}{{address.ud_mobile}}</text></view>
				<view class="content"><text class="left">收货地址:</text> <text>{{address.ud_province}}{{address.ud_city}}{{address.ud_county}}{{address.ud_address}}</text>
					<image src="/static/icon/forward3.png"/>
				</view>
			</view>
			<view class="addressBox" v-if="!show" @click="navTo('/address/addressEdit?type=4&activity_item_id='+activity_item_id)">
				<view class="content">去添加收货地址<image src="/static/icon/forward3.png"/></view>
			</view>
			<view class="good">
				<image :src="list.product_image" class="logo" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{list.product_name}}</view>
					<view class="other">
						<view class="spec">{{list.item_spec_name}}</view>
						<view class="number">x1</view> 
					</view>
				</view>
			</view>
			<view class="last" v-if="payMoney>0"><view>订单总价(含运费)</view><view><text class="moneyType">¥</text>{{payMoney}}</view></view>
			<view class="last"><view>会员积分</view><view>{{list.activity_points_num}}</view></view>
			<view class="last"><view>配送方式</view><view>快递 包邮（专属权益）</view></view>
		</view>
		
		<view class="bottomContainer">
			<view class="button" @click="submit()">去支付</view>
			<view class="price">
				<view>合计</view>
				<view>{{list.activity_points_num}}积分<text v-if="payMoney>0">+<text class="moneyType">¥</text>{{payMoney}}</text></view>
			</view>
		</view>
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id"  :order_type="2" color="#FFC300"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				ud_id:'',
				activity_item_id:'',
				list:[],
				address:[],
				show:false,
				order_id:'',
				payMoney:''
			};
		},
		methods:{
			submit(){
				if(this.$state.hasLogin){
					if(this.order_id==''){
						uni.showLoading({
						   mask:true,
						   title:'兑换中..'
						});
						this.$post('index.php?ctl=User_Order&met=addPointShoppingOrder&typ=json', {
							ud_id: this.address.ud_id,
							buynum:1,
							activity_item_id:this.activity_item_id
						}).then(res => {
							uni.hideLoading()
							if(res.status==200){
								this.order_id=res.data.order_id[0]
								if(this.payMoney>0){
									this.$refs.payPopup.open()
								}else{
									this.toast('兑换成功')
									this.jump('/point/finish?order_id='+this.order_id)
								}
							}else{
								this.toast(res.msg)
							}
						})
					}else{
						if(this.payMoney>0){
							this.$refs.payPopup.open()
						}else{
							this.toast('兑换成功')
							this.jump('/point/finish?order_id='+this.order_id)
						}
					}
				}else{
					this.jump('/index/login?type=1')
				}
			},
			getList() {
				this.$get('index.php?ctl=Point&met=productDetail&typ=json', {
					activity_item_id: this.activity_item_id
				}).then(res => {
					this.list = res.data
					this.lunboList = res.data.item_image_row
					this.payMoney=this.list.activity_item_price
				})
			},
			getAddress() {
				this.$get('index.php?ctl=User_DeliveryAddress&met=lists&typ=json')
				.then(res => {
					if(res.data.items.length>0){
						this.address=res.data.items[0]
						this.show=true
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.activity_item_id=e.activity_item_id
				this.getList()
				if(e.ud_id){
					this.show=true
					this.address=e
				}else{
					this.getAddress()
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
		.main{
			padding: 24upx 20upx 0;
			background-color: #fff;
			.addressBox{
				font-size: 28upx;
				.content{
					position: relative;
					display: flex;
					margin: 24upx 0 0 0;
					.left{
						color: #999999;
						width: 160upx;
					}
					text:nth-child(2){
						width: 496upx;
					}
					image{
						position: absolute;
						top:6upx;
						right: 6upx;
						width: 16upx;
						height: 26upx;
					}
				}
			}
			.good{
				padding: 40upx 0 0 0;
				border-top: 1upx solid #eee;
				margin: 24upx 0 0 0;
				display: flex;
				position: relative;
				.logo{
					width: 128upx;
					height: 128upx;
				}
				.info{
					margin: 0 0 0 32upx;
					width: 550upx;
					font-size: 28upx;
					.name{
						height: 80upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.other{
						margin: 10upx 0 0 0;
						display: flex;
						align-items: center;
						justify-content: space-between;
						color: #999999;
						font-size: 24upx;
					}
				}
				.forward{
					position: absolute;
					top:50%;
					transform: translateY(-50%);
					right: 6upx;
					width: 16upx;
					height: 26upx;
				}
			}
			.last{
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 28upx;
				height: 70upx;
				view:first-child{
					color: #999999;
				}

			}
			.last:last-child{
				height: 108upx;
				line-height: 108upx;
				border-top: 1upx solid #eee;
				display: flex;
				align-items: center;
				justify-content: space-between;
			}
		}
		.bottomContainer{
			height: 130upx;
			background-color: #fff;
			position: fixed;
			width: 750upx;
			bottom:0;
			display: flex;
			align-items: center;
			flex-direction: row-reverse;
			.price{
				font-size: 32upx;
				color: $redColor;
				view:first-child{
					margin: 5upx 0 -5upx 0;
					font-size: 28upx;
					color: #999999;
					text-align: right;
				}
			}
			.button{
				margin: 0 20upx 0 18upx;
				width: 200upx;
				height: 80upx;
				border-radius: 8upx;
				background-color: #FFC300;
				color: #fff;
				text-align: center;
				line-height: 80upx;
				font-size: 32upx;
			}
		}
	}
</style>
