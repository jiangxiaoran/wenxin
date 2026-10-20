<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="取货码核销"/>
		<!-- #endif -->
		<view class="resultBox" v-if="show"> 
			<view class="main">
				<view><text>自提地点</text><text>{{list.chain_address}}</text></view>
				<view><text>提货人</text><text>{{delivery.da_name}}</text></view>
				<view><text>手机号</text><text>{{delivery.da_mobile}}</text></view>
				<view><text>支付方式</text><text>{{list.order_payment_name}}</text></view>
				<view><text>买家留言</text><text>{{list.order_message||'无'}}</text></view>
			</view>
			<view class="infoBox">
				<view class="good" v-for="(item,index) in list.items" :key="index">
					<image :src="item.order_item_image" mode="aspectFill"/>
					<view class="right">
						<view class="name">{{item.item_name}}</view>
						<view class="number">
							<view class="spec">{{item.spec_info}}</view>
							<view class="price">
								<view><text class="moneyType">¥</text>{{item.order_item_unit_price}}<text>x{{item.order_item_quantity}}</text></view>
							</view>
						</view>
					</view>
				</view>
				<view class="total">已付款：<text class="moneyType">¥</text><text>{{list.order_payment_amount}}</text></view>
			</view>
			<view class="button" @click="confirm()" v-if="list.can_picking">确认核销</view>
			<view class="button button2" v-if="!list.can_picking">已核销</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				delivery:[],
				list:[],
				code:'',
				show:false
			};
		},
		methods: {
			getList(code) {
				this.$get('administrator.php?mdu=seller&ctl=Order_Base&met=getOrderByPickUpCode&typ=json',{
					chain_code:this.code
				}).then(res => {
					if(res.status==200){
						this.show=true
						this.list=res.data
						this.delivery=res.data.delivery
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.reLaunch('/user/user')
						},1000)
					}
				})
			},
			confirm(){
				this.$get('administrator.php?mdu=seller&ctl=Order_Base&met=doPickUp&typ=json',{
					chain_code:this.code,
					'order_id[]':this.list.order_id
				}).then(res => {
					if(res.status==200){
						this.getList()
						this.toast('提货成功')
					}else{
						this.toast(res.msg)
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.code=e.code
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
		.resultBox{
			.main{
				background-color: #fff;
				padding: 0 20upx;
				view{
					padding: 22upx 0;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 28upx;
					border-bottom: 1upx solid #D9D9D9;
					text:first-child{
						color: #999;
					}
					text:last-child{
						width: 500upx;
						text-align: right;
					}
				}
				view:last-child{
					border: none;
				}
			}
			.infoBox{
				margin: 20upx 0 0 0;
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
			.button{
				position: fixed;
				bottom: 80upx;
				left:50%;
				transform: translateX(-50%);
				width:710upx;
				height:76upx;
				background-color: $mainColor;
				border-radius:10upx;
				font-size: 32upx;
				color: #fff;
				text-align: center;
				line-height: 76upx;
			}
			.button2{
				background-color: #999999;
			}
		}
	}
</style>