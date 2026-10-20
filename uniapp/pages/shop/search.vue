<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<xzw-topSearch word="店铺内搜索" @toSearch="toSearch" :rightBgColor="mainColor" border="#fff" rightColor="#fff"/>
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key='index' @click="goGood(item.product_id)">
				<image :src="toImgSize(item.base.product_image,200)"/>
				<view class="info">
					<view class="xzw_word2">{{item.base.product_name}}</view>
					<view class="price"><text>¥</text>{{item.micro_product_unit_price}}</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<view class="emptyBox" v-if="records==0">
			<image :src="emptyImg"/>
			<view>这里没有商品哦~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				page:1,
				records:1,
				total:1,
				mainColor:'',
				more:'',
				keyword:'',
				self:false,
				emptyImg:'',
				id:''
			}
		},
		methods: {
			goGood(product_id){
				if(!this.self){
					uni.setStorageSync('micro_store_id',this.id.toString())
				}
				if(this.self){
					this.jump('/goods/detail?product_id='+product_id)
				}else{
					this.jump('/goods/detail?is_mp=1&product_id='+product_id)
				}
			},
			toSearch(e){
				this.list=[]
				this.page=1
				this.keyword=e
				this.getList()
			},
			getList(){
				this.more="loading"
				var data={
					keyword:this.keyword,
					page:this.page
				}
				if(!this.self){
					data.user_id=this.id
				}
				this.$get(
					this.self?'index.php?ctl=Micro_Store&met=microProductManageLists&typ=json':'index.php?ctl=Micro_Store&met=getMicroProductManageLists&typ=json',
					data
				).then(res => {
					this.list=this.list.concat(res.data.items)
					this.records=this.list.length
					this.total=res.data.total
					if(this.page==this.total||this.total==0){
						this.more="no"
					}else{
						this.more="more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			this.ifParam(e)
			if(e.id){
				this.mainColor=this.$mainColor
				this.emptyImg=this.staticPath+'/static/shop/emptyImg.png'
				this.id=e.id
				if(this.$state.hasLogin){
					if(this.$state.userInfo.id==e.id){
						this.self=true
					}else{
						this.self=false
					}
				}else{
					this.self=false
				}
				this.getList()
			}
		}
	}
</script>
<style lang="scss">
	.container{
		padding-top: 100upx;
		.main{
			background-color: #fff;
			.content{
				display: flex;
				align-items: center;
				padding: 0 20upx;
				height: 240upx;
				image{
					width: 200upx;
					height: 200upx;
					border-radius: 10upx;
					margin: 0 20upx 0 0;
				}
				.info{
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					flex:1;
					font-size: 28upx;
					height: 190upx;
					.price{
						color: $redColor;
						font-size: 32upx;
						text{
							font-size: 24upx;
						}
					}
				}
			}
		}
		.emptyBox {
			text-align: center;
			color: #666;
			font-size: 26upx;
			image {
				width: 242upx;
				height: 170upx;
				margin: 50% 0 20upx;
			}
		}
	}
</style>
