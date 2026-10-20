<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="历史订单"/>
		<!-- #endif -->
		<view class="content title"><view>订单号</view><view>订单状态</view><view>预估收入</view></view>
		<view class="content date"><view>{{order_date}}</view><view>完成{{list.records}}单</view><view><text class="moneyType">¥</text>{{money}}</view></view>
		<view class="content order" @click="jump('/seller/orderDetail?order_id='+item.order_id)" v-for="(item,index) in list.items" :key="index"><view>{{item.order_id}}</view><view>已完成</view><view><text>¥</text>{{item.trade_payment_money}}<uni-icons size="14" type="forward" color="#999"/></view></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				order_date:'',
				money:''
			};
		},
		methods: {
			getList(order_date) {
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=listsOrderAndsProduct&typ=json',{
					order_date:order_date,
					order_state_id:2060
				})
				.then(res => {
					if(res.status==200){
						this.list=res.data
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.reLaunch('/user/user')
						},1000)
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.money=e.money
				this.order_date=e.order_date
				this.getList(e.order_date)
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
		padding: 168upx 0 0 0;
		.content{
			background-color: #fff;
			display: flex;
			align-items: center;
			justify-content: space-around;
			height: 108upx;
			font-size: 28upx;
			view{
				width:33.3%;
				display: flex;
				align-items: center;
				justify-content: center;
			}
		}
		.title{
			font-weight: bold;
			position: fixed;
			width: 100%;
			z-index: 80;
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			top: 80upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.date{
			position: fixed;
			width: 100%;
			font-size: 24upx;
			height: 60upx;
			background-color: #e4e4e4;
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			top: 188upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:108upx
			/* #endif */
		}
		.order{
			font-size: 28upx;
			border-bottom: 1upx solid #eee;
			view:nth-child(1){
				font-size: 24upx;
				margin: 0 0 0 10upx;
			}
			view:nth-child(2){
				margin: 0 0 0 -10upx;
			}
			.uni-icons{
				margin: 0 -20upx 0 0;
			}
		}
		.order:last-child{
			border: none;
		}
	}
</style>