<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="门店列表" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="topBox">全部门店共{{shopList.length}}家</view>
		<view class="main">
			<view class="shopBlock" v-for="(item,index) in shopList" :key="index">
				<view class="title"><image src="/static/icon/store.png" mode="aspectFit"/>门店信息（各个门店价格可能会不一样）</view>
				<view class="middle">
					<view class="shopInfo" @click="jump('/goods/shop?chain_id='+item.chain_id)">
						<view class="name">{{item.chain_name}}</view>
						<view class="sub">门店价格<text>¥{{item.chain_item_unit_price}}</text></view>
						<view class="sub">门店地址<text>{{item.chain_address}}</text></view>
					</view>
					<view class="car">
						<image src="/static/icon/car4.png" @click.stop="navTo('/order/orderConfirm?ifcart=0&cart_id='+item_id+'|1'+'&chain_id='+item.chain_id)"/>
					</view>
				</view>
				<view class="look">
					<view class="left" @click="load(item.chain_lat,item.chain_lng,item.chain_address)"><image src="/static/icon/look.png" mode="aspectFit"/>导航到店</view>
					<view  @click="callPhone(item.chain_telephone)"><image src="/static/icon/phone4.png" mode="aspectFit"/>电话咨询</view>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				shopList:[],
				store_id:'',
				item_id:''
			};
		},
		methods:{
			load(chain_lat,chain_lng,chain_address){
				uni.openLocation({
					latitude: chain_lat,
					longitude: chain_lng,
					name:chain_address,
					success: function (e) {
						console.log(e);
					}
				})
			},
			callPhone(item) {
				uni.makePhoneCall({
					phoneNumber: item
				});
			},
			getShop(){
				this.$get('index.php?ctl=Chain&met=listChainByItem&typ=json',{
					store_id:this.store_id,
					item_id:this.item_id
				})
				.then(res => {
					this.shopList=res.data.items
				})
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.store_id=e.store_id
			this.item_id=e.item_id
			this.getShop()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
.container{
	padding: 20upx 0 0 0;
	.topBox{
		height: 100upx;
		padding: 0 20upx;
		background-color: #fff;
		line-height: 100upx;
		font-size: 26upx;
		margin: 0 0 20upx;
	}
	.main{
		.shopBlock{
			background-color: #fff;
			padding: 0 0 0 20upx;
			margin: 0 0 20upx;
			.title{
				height: 88upx;
				display: flex;
				align-items: center;
				font-size: 24upx;
				image{
					width: 30upx;
					height: 30upx;
					margin: 0 15upx 0 0;
				}
			}
			.middle{
				padding: 15upx 0;
				border-top: 1upx solid #d8d8d8;
				border-bottom: 1upx solid #d8d8d8;
				display: flex;
				align-items: center;
				.shopInfo{
					font-size: 24upx;
					width: 620upx;
					.name{
						font-size: 26upx;
						font-weight: bold;
						line-height: 50upx;
					}
					.sub{
						color: #999999;
						line-height: 40upx;
						text{
							color: #333;
							margin: 0 0 0 20upx;
						}
					}
				}
				.car{
					height: 98upx;
					border-left: 1upx solid #D8D8D8;
					image{
						margin: 29upx 0 0 29upx;
						width: 40upx;
						height: 40upx;
					}
				}
			}
			.look{
				display: flex;
				align-items: center;
				height: 93upx;
				view{
					display: flex;
					align-items: center;
					justify-content: center;
					width: 50%;
					font-size: 24upx;
					image{
						margin: 0 10upx 0 0;
						height: 30upx;
						width: 30upx;
					}
				}
				.left{
					border-right: 1upx solid #d8d8d8;
				}
			}
		}
	}
}
</style>
