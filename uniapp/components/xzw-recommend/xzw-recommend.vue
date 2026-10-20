<template>
	<view class="recommendBox">
		<view class="recommendTitle" v-if="show">
			<uni-icons type="heart-filled" :color="mainColor" size="16"/>更多选择
		</view>
		<view class="recommendGoodsBox">
			<view class="goods" v-for="(item,index) in recommendGoods" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)">
				<xzw-imgcache v-if="item.goods_source_id==0" :src="toImgSize(item.product_image,300)" lazy-load mode="aspectFill"/>
				<xzw-imgcache v-else :src="item.product_image" lazy-load mode="aspectFill"/>
				<view class="bottom">
					<view class="xzw_word2">{{item.product_name}}</view>
					<view class="price"><text>¥{{item.product_unit_price}}</text><text>¥{{item.product_market_price}}</text></view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="recRecords>0"/>
	</view>
</template>

<script>
	export default {
		props:{
			category_id:''
		},
		data() {
			return {
				recommendGoods:[],
				show:false,
				recPage:0,
				recTotal:1,
				recRecords:0,
				more:'',
				mainColor:''
			}
		},
		methods: {
			getRecommendGoods() {
				this.more='loading'
				this.recPage++
				this.$get('index.php?ctl=index&met=like_goods&typ=json',{
					page:this.recPage,
					category_id:this.category_id
				}).then(res => {
					this.recommendGoods=this.recommendGoods.concat(res.data.index_goods.items)  
					this.recTotal=res.data.index_goods.total
					this.recRecords=res.data.index_goods.records
					this.$emit('func',this.recTotal)
					if(this.recPage==this.recTotal){
						this.more='no'
					}else{
						this.more='more'
					}
					if(this.recRecords>0){
						this.show=true
					}
				})
			}
		},
		created() {
			this.mainColor=this.$mainColor
			this.getRecommendGoods()
		}
	}
</script>
<style lang="scss">
	.recommendBox{
		.recommendTitle {
			font-size: 28upx;
			padding: 42upx 0 0 0;
			margin: 0 20upx;
			display: flex;
			justify-content: center;
			align-items: center;
			.uni-icons {
				margin: 2upx 8upx 0 0;
			}
		}
		.recommendGoodsBox {
			margin: 0 20upx 20upx;
			padding: 10upx 0 0 0;
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			.goods {
				margin-top: 20upx;
				width: 348upx;
				border-radius: 16upx;
				overflow: hidden;
				background-color: #fff;
				overflow: hidden;
				display: flex;
				justify-content: space-between;
				flex-direction: column;
				image {
					width: 348upx;
					height: 348upx;
				}
				.bottom{
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					padding: 10upx 17upx;
					flex:1;
					font-size: 28upx;
					.price {
						color: $redColor;
						font-size: 30upx;
						font-size: bold;
						padding:6upx 0;
						text:nth-child(2){
							margin: 0 0 0 5upx;
							color: #999;
							font-size: 24upx;
							text-decoration: line-through;
						}
					}
				}
			}
		}
	}
</style>
