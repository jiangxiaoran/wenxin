<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="" :default="false" @clickLeft="goUrl()"/>
		<!-- #endif -->
		<view class="topBox">
			<view class="top">
				<image src="/static/icon/select_after2.png"/>
				<view>兑换成功</view>
			</view>
			<view class="bottom">
				<view @click="jump('/point/orderDetail?order_id='+order_id)">查看订单</view>
				<view @click="reLaunch('/index/index')">返回首页</view>
			</view>
		</view>
		<view class="main">
			<view class="content" @click="navTo('/point/goodDetail?activity_item_id='+item.activity_item_id)" v-for="(item,index) in list" :key="index">
				<image :src="toImgSize(item.product_image,300)" mode="aspectFill"/>
				<view class="name">{{item.product_item_name}}</view>
				<view class="price">{{item.activity_points_num}}积分<text v-if="item.activity_item_price>0">+{{item.activity_item_price}}元</text></view>
				<view class="number">已兑{{item.activity_salenum}}件</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				records:1,
				page:1,
				total:1,
				more:'',
				end:false,
				order_id:''
			};
		},
		methods: {
			goUrl(){
				// #ifdef H5
				this.$router.go(-2)
				// #endif
				// #ifndef H5
				uni.navigateBack({
				    delta: 2
				});
				// #endif
			},
			getList(){
				this.more='loading'
				this.$get('index.php?ctl=Point&met=index&typ=json',{
					page:this.page
				})
				.then(res => {
					this.more = "no"
					var arr=res.data.product_rows
					if(this.arr==''){
						this.end=true
					}
					this.list = this.list.concat(arr)
					this.records=res.data.product_rows.length
					this.total=res.data.total
				})
			}
		},
		onReachBottom() {
			if (!this.end) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.order_id){
					this.order_id=e.order_id
					this.getList()
					// #ifdef H5
					this.wechatShare()
					// #endif
				}
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.topBox{
			height: 400upx;
			background-color: #fff;
			padding: 40upx 30upx 0;
			box-sizing: border-box;
			.top{
	
				text-align: center;
				font-size: 32upx;
				font-weight: bold;
				image{
					height: 116upx;
					width: 116upx;
				}
			}
			.bottom{
				margin: 52upx 0 0 0;
				display: flex;
				justify-content: space-between;
				view{
					width: 334upx;
					height: 86upx;
					line-height: 86upx;
					border-radius: 2upx;
					background-color: #FFF5D6;
					color: #FFC300;
					text-align: center;
					font-size: 26upx;
				}
				view:last-child{
					color: #fff;
					background-color: #FFC300;
				}
			}
		}
		.main {
			display: flex;
			flex-wrap: wrap;
			padding: 20upx;
			justify-content: space-between;
			.content {
				border-radius: 10upx;
				height: 500upx;
				font-size: 28upx;
				margin-bottom: 20upx;
				width: 342upx;
				background-color: #fff;
				image {
					width: 342upx;
					height: 332upx;
					border-radius: 10upx;
				}
		
				.name {
					margin: 10upx 0 12upx 16upx;
					overflow: hidden;
					text-overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
				}
				.price {
					margin: 0 0 4upx 16upx;
					color: #FFC300;
				}
				.number {
					margin: 0 0 0 16upx;
					font-size: 18upx;
					color: #838383;
				}
			}
		}

	}
</style>