<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="收入详情" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main" v-if="list.length>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<image :src="item.item[index].order_item_image" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.item[index].item_name}}</view>
					<view class="number">
						<view>x{{item.item[index].order_item_quantity}}</view>
						<view><text>¥</text>{{item.item[index].order_item_payment_amount}}</view>
					</view>
					<view class="money">佣金:<text>¥</text>{{item.uoi_buy_commission}}</view>
				</view>
			</view>
		</view>
		<view class="otherBox" v-if="list.length>0">
			<view><text>会员名</text><text>{{buyer_user_name}}</text></view>
			<view><text>结算状态</text><text>{{list.is_cancel?'已关闭':'待结算'}}</text></view>
			<view><text>预付金额</text><text><text>¥</text>{{money}}</text></view>
			<view><text>预估佣金</text><text><text>¥</text>{{pridict}}</text></view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				money:0,
				pridict:0,
				buyer_user_name:''
			};
		},
		methods: {
			getList(order_id) {
				this.$get('index.php?ctl=Distribution_Statistics&met=estimateDetail&typ=json',{
					order_id:order_id
				}).then(res => {
					this.list=res.data.items
					this.buyer_user_name=this.list[0].buyer_user_name
					for(var i in this.list){
						this.money+=this.list[i].item[i].order_item_payment_amount
						this.pridict+=this.list[i].uoi_buy_commission
					}
					this.pridict=this.pridict.toFixed(2)
					this.money=this.money.toFixed(2)
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.order_id){
					this.getList(e.order_id)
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
			background-color: #fff;
			padding: 20upx 20upx;
			.content{
				margin: 0 0 20upx 0;
				display: flex;
				image{
					height: 174upx;
					width: 174upx;
					margin: 0 20upx 0 0;
				}
				.info{
					width: 500upx;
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
						align-items: center;
						justify-content: space-between;
						font-size: 28upx;
						color: #999999;
						view:first-child{
							margin: 0 0 0 10upx;
							color: #999999;
						}
					}
					.money{
						margin: 6upx 0 0 0;
						text-align: right;
						font-size: 22upx;
						color: $redColor;
					}
				}
			}
		}
		.otherBox{
			padding: 10upx 0;
			margin: 20upx 0 0 0;
			background-color: #fff;
			font-size: 28upx;
			view{
				height: 80upx;
				padding: 0 20upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
			}
		}
	}
</style>
