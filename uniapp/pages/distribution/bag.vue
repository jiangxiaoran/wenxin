<template>
	<view class="container" :style="{backgroundImage:'url(' + bag_bg + ')'}">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="" backgroundColor="transparent" color="#fff"/>
		<!-- #endif -->
		<view class="main">
			<view class="block" v-for="(item,index) in list" :key='index' v-if="show==1">
				<view class="text">
					<text></text>{{item.id==1?'初级会员礼包':item.id==2?'中级会员礼包':'高级会员礼包'}}<text></text>
				</view>
				<view class="goodsBox">
					<view class="good" v-for="(item2,index2) in item.product_base" :key="index2" @click="jump('/goods/detail?item_id='+item2.item_id[0])">
						<image :src="item2.product_image" mode="aspectFill"/>
						<view class="name xzw_word1">{{item2.product_name}}</view>
						<view class="price">¥{{item2.product_unit_price}}</view>
					</view>
				</view>
				<view class="button text_center" @click="toBuy(index,item.id)"><text>{{toPrice(item.bag_price)}}元立即购买</text></view>
			</view>
		</view>

		<view v-if="show==2" class="emptyBox">暂无礼包，敬请期待</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				bag_bg:'',
				show:0
			};
		},
		methods: {
			toBuy(index,id){
				var arr=this.list[index].product_base
				var tmp=[]
				for(var i in arr){
					tmp.push(arr[i].item_id[0] + '|1')
				}
				this.navTo('/order/orderConfirm?ifcart=0&bag='+id+'&cart_id=' + tmp)
			},
			toPrice(e){
				if(e>99999){
					return (e/10000).toString().split(".")[0]+'万'
				}else{
					return e
				}
			},
			getList() {
				this.$get('index.php?ctl=Product&met=getDistributionBag&typ=json')
				.then(res => {
					this.list=res.data
					if(this.list.length==0){
						this.show=2
					}else{
						this.show=1
					}
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.bag_bg=this.staticPath+'/static/vip/bag_bg.png'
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
		width: 100%;
		background-position:top;
		background-size: 100% auto;
		min-height: 100vh;
		.main{
			padding: 520upx 0 0upx;
			.block{
				padding: 0 35upx 20upx;
				.text{
					font-size: 36upx;
					font-weight: bold;
					display: flex;
					align-items: center;
					justify-content: center;
					height: 110upx;
					color: #fff;
					text{
						width: 92upx;
						height: 4upx;
						background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,1) 99%);
						border-radius: 4upx;
						margin: 0  26upx 0 0;
					}
					text:last-child{
						background: linear-gradient(270deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,1) 99%);
						margin: 0 0 0 26upx;
					}
				}
				.goodsBox{
					display: flex;
					align-items: center;
					.good{
						width: 219upx;
						height: 360upx;
						text-align: center;
						color: #8F4D1F;
						background-color: #FFE9BA;
						margin: 0 13upx 0 0;
						padding: 8upx 8upx 12upx;
						box-sizing: border-box;
						image{
							width: 203upx;
							height: 279upx;
							display: block;
						}
						.name{
							font-weight: bold;
							font-size: 25upx;
							margin: 6upx 0 0;
						}
						.price{
							font-size: 23upx;
						}
					}
					.good:last-child{
						margin: 0;
					}
				}
				.button{
					width: 339upx;
					height: 82upx;
					background: linear-gradient(0deg, #FFCB6D, #F9D89E);
					box-shadow: 0 4upx 15upx 1upx rgba(222, 36, 36, 0.24);
					border-radius: 41upx;
					margin: 43upx auto 0;
					text{
						font-size: 39upx;
						background: linear-gradient(0deg, #BC4D02 0%, #EF9E4E 100%);
						-webkit-background-clip: text;
						-webkit-text-fill-color: transparent;
						font-weight: bold;
					}
				}
			}
		}
		.emptyBox{
			font-size: 36upx;
			font-weight: bold;
			display: flex;
			align-items: center;
			justify-content: center;
			height: 114upx;
			color: #fff;
			padding: 100upx 0  0 0;
		}
	}
</style>
