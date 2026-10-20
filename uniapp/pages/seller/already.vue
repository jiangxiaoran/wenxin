<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		  <uni-status-bar/>
		  <!-- #endif -->
		<xzw-topSearch word="搜索商品名称" @toSearch="getList"/>
		<view class="main"> 
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="header">
					<view class="left"><image src="/static/icon/shop.png" mode="aspectFit"/><text>{{item.store.store_name}}</text></view>
					<view class="right" @click="jump('/seller/store?store_id='+item.store.store_id)">进店<uni-icons color="#fff" size="16" type="forward"/></view>
				</view>
				<view class="goodBox" v-for="(item2,index2) in item.product" :key="index2" v-if="index2<3&!item.open" @click="jump('/goods/detail?product_id='+item2.product_id)">
					<image :src="toImgSize(item2.product_image,300)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item2.product_name}}</view>
						<view class="price"><text>利润率</text>{{item2.rate}}</view>
						<view class="price"><text>销售价</text>¥{{item2.product_unit_price}}</view>
						<view class="last">
							<view class="number"><text>销量</text>{{item2.sale_num}}</view>
							<view class="text">已分销</view>
						</view>
					</view>
				</view>
				<view class="goodBox" v-for="(item2,index2) in item.product" :key="index2" v-if="item.open" @click="jump('/goods/detail?product_id='+item2.product_id)">
					<image :src="toImgSize(item2.product_image,300)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item2.product_name}}</view>
						<view class="price"><text>利润率</text>{{item2.rate}}</view>
						<view class="price"><text>销售价</text>¥{{item2.product_unit_price}}</view>
						<view class="last">
							<view class="number"><text>销量</text>{{item2.sale_num}}</view>
							<view class="text">已分销</view>
						</view>
					</view>
				</view>
				<view class="more" v-if="item.product.length>3&!item.open" @click="list[index].open=!list[index].open">查看更多</view>
				<view class="more" v-if="item.product.length>3&item.open" @click="list[index].open=!list[index].open">折叠</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/good5.png"/>
			<view>你还没有分销的商品</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				records:1,
				page:1,
				keyword:'',
				type:1
			}
		},
		methods:{
			getList(keyword) {
				this.page=1
				this.list=[]
				this.keyword=keyword
				this.$post('index.php?mdu=supplier&ctl=Store&met=supplierGoods&typ=json', {
					page:this.page,
					key:this.keyword,
					type:this.type
				}).then(res => {
					var arr=res.data
					for(var i in arr){
						arr[i].open=false
					}
					this.list=this.list.concat(arr)
					this.records=this.list.length
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getList(this.keyword)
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
	padding: 100upx 0 0 0;
	.main{
		.content{
			padding: 0 20upx 20upx;
			background-color: #fff;
			margin: 0 0 20upx 0;
			.header{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 104upx;
				border-bottom: 1upx solid #D8D8D8;
				margin: 0 0 28upx;
				.left{
					display: flex;
					align-items: center;
					text{
						font-size: 28upx;
						font-weight: bold;
						width: 400upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
					image{
						width: 38upx;
						height: 36upx;
						margin: 0 14upx 0 0;
					}
				}
				.right{
					padding: 0 14upx 0 0;
					display: flex;
					align-items: center;
					justify-content: center;
					position: relative;
					font-size: 24upx;
					color: #fff;
					width:100upx;
					height:50upx;
					background:linear-gradient(270deg,rgba(255,182,0,1) 0%,rgba(255,203,0,1) 100%);
					border-radius:28upx;
					.uni-icons{
						position: absolute;
						top:52%;
						right: 10upx;
						transform: translateY(-50%);
					}
				}
			}
			.goodBox{
				display: flex;
				padding: 0 0 20upx 0;
				image{
					width: 156upx;
					height: 156upx;
					border-radius: 10upx;
					margin: 0 30upx 0 0;
				}
				.info{
					width: 522upx;
					.name{
						font-size: 30upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
					.price{
						font-size: 24upx;
						color: $redColor;
						line-height: 40upx;
						text{
							color: #999999;
							margin: 0 16upx 0 0;
						}
					}
					.last{
						line-height: 40upx;
						font-size: 24upx;
						color: #999999;
						display: flex;
						align-items: center;
						justify-content: space-between;
						text{
							margin: 0 10upx 0 0;
						}
					}
				}
			}
			.more{
				height: 60upx;
				text-align: center;
				font-size: 28upx;
				line-height: 60upx;
			}
		}
	}
	.empty {
		margin: 380upx 0 0 0;
		text-align: center;
		font-size: 28upx;
		image{
			margin: 0 0 20upx 0;
			width: 74upx;
			height: 82upx;
		}
	}
}
</style>
