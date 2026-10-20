<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  :title="page_name||baseName"/>
		<!-- #endif -->
		<view v-for="(item,index) in indexArr" :key="index">
			
			<view class="banner"  v-if="item.block=='banner_box'">
				<view class="bg">
					<image :src="item.banner_box.image.image" mode="widthFix" @click="goIcon(item.banner_box.image.data,item.banner_box.image.type)"/>
				</view>
				<view class="product-scroll-container">
				  <view class="product-scroll">
					<!-- 列容器 - 每列包含2个商品 -->
					<view class="columns-container">
					  <!-- 列项 -->
					  <view class="product-column" v-for="(column, colIndex) in item.banner_box.goods" :key="colIndex">
						<view class="productItem" v-for="(product, index) in column" :key="index" @click="jump('/goods/detail?product_id='+product.product_id)">
						  <view class="productImage">
							<image :src="product.product_image" mode="aspectFill"></image>
						  </view>
						  <view class="proInfo">
							  <view class="productName">{{ product.product_name }}</view>
							  <view class="product-price">¥{{product.product_unit_price.toFixed(2) }}</view>
						  </view>
						</view>
					  </view>
					</view>
				  </view>
				</view>
			</view>
			
			<!-- 模版布局C 品牌版块入口-->
			<view class="block3"  v-if="item.block=='home3'">
				<view class="img">
					<image :src="toImgSize(item2.image,350,500)" mode="aspectFill" @click="goIcon(item2.data,item2.type)" v-for="(item2,index2) in item.home3.item" :key="index2"/>
				</view>
			</view>
			
			<!-- 模版布局C 9宫格，后面用其它的取代-->
			<view class="blockNineGrid"  v-if="item.block=='gongge'">
				<view class="img">
					<image :src="toImgSize(item2.image,300,300)" mode="aspectFill" @click="goIcon(item2.data,item2.type)" v-for="(item2,index2) in item.gongge.item" :key="index2"/>
				</view>
			</view>
			
			<!-- 广告图，一张广告图 -->
			<view class="block1"  v-if="item.block=='home1'">
				<image :src="item.home1.image" mode="widthFix" @click="goIcon(item.home1.data,item.home1.type)"/>
			</view>
			
			<swiper class="swiperBlock" style="height:500upx;" :indicator-dots="false" autoplay="true" interval="6000" duration="1000" circular v-if="item.block=='adv_list'">
				<swiper-item v-for="(item2 ,index2) in item.adv_list.item" :key="index2">
					<image :src="toImgSize(item2.image,710,500)" mode="aspectFill" @click="goIcon(item2.data,item2.type)"/>
				</swiper-item>
			</swiper>
			<view class="iconBox" v-if="item.block=='entrance'">
				<view class="icon" v-for="(item2,index2) in item.entrance.item" :key="index2" @click="goIcon(item2.data,item2.type)">
					<view><image :src="item2.image" mode="aspectFit"/></view>
					<view>{{item2.name}}</view>
				</view>
			</view>
			<swiper class="swiperBlock" :indicator-dots="false" autoplay="true" interval="6000" duration="1000" circular v-if="item.block=='swipe_list'">
				<swiper-item v-for="(item2 ,index2) in item.swipe_list.item" :key="index2">
					<image :src="toImgSize(item2.image,710,288)" mode="aspectFill" @click="goIcon(item2.data,item2.type)"/>
				</swiper-item>
			</swiper>
			<view class="block2"  v-if="item.block=='home2'">
				<view class="blockTitle" v-if="item.home2.title!==''"><text></text>{{item.home2.title}}</view>
				<view class="img">
					<view class='left'>
						<image :src="toImgSize(item.home2.square_image,352,320)" mode="aspectFill" @click="goIcon(item.home2.square_data,item.home2.square_type)"/>
					</view>
					<view class='right'>
						<image :src="toImgSize(item.home2.rectangle1_image,352,157)" mode="aspectFill" @click="goIcon(item.home2.rectangle1_data,item.home2.rectangle1_type)"/>
						<image :src="toImgSize(item.home2.rectangle2_image,352,157)" mode="aspectFill" @click="goIcon(item.home2.rectangle2_data,item.home2.rectangle2_type)"/>
					</view>
				</view>
			</view>
			<view class="block2"  v-if="item.block=='home4'">
				<view class="blockTitle" v-if="item.home4.title!==''"><text></text>{{item.home4.title}}</view>
				<view class="img">
					<view class='right'>
						<image :src="toImgSize(item.home4.rectangle1_image,352,157)" mode="aspectFill" @click="goIcon(item.home4.rectangle1_data,item.home4.rectangle1_type)"/>
						<image :src="toImgSize(item.home4.rectangle2_image,352,157)" mode="aspectFill" @click="goIcon(item.home4.rectangle2_data,item.home4.rectangle2_type)"/>
					</view>
					<view class='left'>
						<image :src="toImgSize(item.home4.square_image,352,320)" mode="aspectFill" @click="goIcon(item.home4.square_data,item.home4.square_type)"/>
					</view>
				</view>
			</view>
			
			
			<view class="cateBox" v-if="item.block=='goodsNew'">
				<view class="goodsBox">
					<view class="goods" v-for="(item2,index2) in item.goodsNew.item" :key="index2" @click="jump('/goods/detail?product_id='+item2.product_id)">
						<image :src="toImgSize(item2.product_image,300)" mode="aspectFill"/>
						<view class="goodsName">{{item2.product_name}}</view>
						<view class="price">
							<view class="salePrice"><text>¥</text>{{item2.product_unit_price}}</view>
							<view class="originalPrice"><text>¥</text>{{item2.product_market_price}}</view>
						</view>
					</view>
				</view>
			</view>
			
		</view>
		
		<view class="cateBoxNew" v-if="items.length>0">
			<!-- <view class="kong"></view> -->
			<xzw-tab v-model="type" :tabs="items" @change="changeItem" :scroll="isScroll" :lineScale="lineScale"
				bgColor="#f8f8f8" />
			<view class="goodsBox">
				<view class="goods" v-for="(item,index) in activeList" :key="index"
					@click="jump('/goods/detail?product_id='+item.product_id)">
					<image :src="toImgSize(item.product_image,300)" mode="aspectFill" lazy-load />
					<view class="goodsName">{{item.product_name}}</view>
					<view class="price">
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
		</view>
		
		
		<view class="empty" v-if="records==0">
			<image src="/static/icon/empty.png"/>
			<view>这里还没有装修哦~</view>
		</view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				id:'',
				page_name:'',
				specialRes:[],
				indexArr:[],
				records:1,
				items: [],
				swiperList: [], //轮播图
				type: 0,
				isScroll:false,
				lineScale: 0.4,
				scrollTop: 0,
				cateList: [], //底部分类
				activeList: [], //选中的分类
				indexRes: [], //首页数据
				indexArr: [], //首页数组
				products:[]
			}
		},
		computed: {
			columns() {
				const cols = [];
				for (let i = 0; i < this.products.length; i += 2) {
				cols.push(this.products.slice(i, i + 2));
				}
				return cols;
			}
		},
		methods: {
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/special?invite=' + this.$state.userInfo.user_id+'&id='+this.id
				} else {
					var path = '/pages/index/special?id='+this.id
				}
				return {
					title: this.baseName,
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo.png?'+Math.random()
				}
			},
			onShareTimeline(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/special?invite=' + this.$state.userInfo.user_id+'&id='+this.id
				} else {
					var path = '/pages/index/special?id='+this.id
				}
				return {
					title: this.baseName,
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo.png?'+Math.random()
				}
			},
			// #endif
			changeItem(e) {
				this.type = e
				this.activeList = this.cateList[e].data
			},
			getList() {
				var that = this
				uni.getStorage({
					key: that.$md5("special"+that.id),
					success: function(res) {
						if (new Date().getTime() > res.data.endTime) {
							uni.removeStorage({
								key: that.$md5("special"+that.id),
							})
							that.getIndex(1)
						} else {
							that.page_name=res.data.page_name
							that.indexRes = res.data.value
							that.specialRes=res.data.value
							that.getInfo()
							that.getIndex(2)
						}
					},
					fail: function(res) {
						that.getIndex(1)
					}
				})
			},
			getIndex(e){
				this.$get('index.php?ctl=Page&met=get&typ=json',{
					page_id:this.id
				}).then(res => {
					this.page_name=res.data.page_name
					
					if (this.page_name) {
						// #ifndef APP-PLUS
						uni.setNavigationBarTitle({
							title: this.page_name
						});
						// #endif
					}
						
					//console.log(res.data.items);
					this.indexRes = res.data.items
					this.specialRes=res.data.items
					uni.setStorage({
						key: this.$md5("special"+this.id),
						data: {
							page_name:this.page_name,
							value: this.specialRes,
							endTime: (new Date()).getTime() + this.cacheTime
						}
					})
					if(e==1){
						this.getInfo()
					}
						
					
				})
			},
			getInfo(){
				for(var i in this.specialRes){
					for(var j in this.specialRes[i]){
						if(j=='home1'||j=='home2'||j=='home3'||j=='home4'||j=='entrance'||j=='swipe_list'||j=='adv_list'||j=='goods'||j=='banner_box'||j=='goodsNew'||j=='gongge'){
							this.specialRes[i].block=j
							this.indexArr.push(this.specialRes[i])
						
							
						}
					}
				}
				
				this.cateList = this.indexRes['all']
				//console.log(this.indexRes);
				if (this.cateList.length > 0) {
					this.activeList = this.cateList[0].data
				}
				var length = 0
				for (var i in this.cateList) {
					this.items.push(this.cateList[i].title)
					length += this.cateList[i].title.toString().length
				}
				if (length > 18) {
					this.isScroll = true
				}
				if (length < 10) {
					this.lineScale = 0.2
				}
				
			},
			
			
		},
		onLoad(e) {
			this.ifParam(e)
			if (e.invite) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.invite
					})
				}
			} 
			if(e.id){
				this.id=e.id
				this.getList()
			}
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	
	.product-scroll-container {
			/* 关键：绝对定位在banner底部 */
			position: absolute;
			left: 0;
			right: 0;
			bottom: 16rpx; /* 向上缩进一部分，实现浮在底部的效果 */
			padding: 0 5rpx;
			box-sizing: border-box;
			z-index: 10; /* 确保在banner图片上方 */
		}
		
		.product-scroll {
			width: 100%;
			white-space: nowrap;
			overflow-x: scroll;
			/* 隐藏滚动条 - 通用写法 */
			-ms-overflow-style: none;  /* IE 和 Edge */
			scrollbar-width: none;     /* Firefox */
		}
		/* 隐藏滚动条 - WebKit 内核（Chrome、Safari、微信小程序等） */
		.product-scroll::-webkit-scrollbar {
		  display: none;
		}
		
		.columns-container {
			display: inline-flex;
			gap: 10rpx;
			padding-right: 10rpx;
		}
		
		.product-column {
			display: flex;
			flex-direction: column;
			gap: 10rpx;
			width: 270rpx;
			flex-shrink: 0;
		}
		
		.productItem {
			background-color: #fff;
			border-radius: 10rpx;
			padding: 6upx;
			overflow: hidden;
			box-shadow: 0 2rpx 8rpx rgba(0, 0, 0, 0.05);
			display: flex;
			height: 130rpx;
			width: 100%;
			box-sizing:border-box;
		}
		
		/* 其他样式保持不变 */
		.productImage {
			margin-right: 16rpx;
			display: flex;
			align-items: center;
			image {
				width: 110upx;
				height: 110upx;
				border-radius: 10rpx;
			}
		}
		
		.proInfo {
			display: flex;
			justify-content: space-between;
			flex-direction: column;
			flex: 1;
			
			.productName {
				font-size: 22rpx;
				padding: 6rpx 0;
				line-height: 1.4;
				text-overflow: ellipsis;
				display: -webkit-box;
				-webkit-line-clamp: 2;
				-webkit-box-orient: vertical;
				white-space: normal;
				word-break: break-all;
				overflow: hidden;
				max-height: calc(20upx * 1.4 * 2);
			}
			
			.product-price {
				font-size: 22rpx;
				color: #ff4d4f;
				padding: 0 0 15rpx;
			}
		}
	
	
	
	
	
	
	
	
	
	page {
		background-color: #F7F6F4;
	}
	.container {
		padding: 20upx 0 20upx 0;
		.blockTitle{
			display: flex;
			align-items: center;
			font-size: 30upx;
			font-weight: bold;
			margin-bottom: 20upx;
			text{
				height: 30upx;
				width: 8upx;
				border-radius: 10upx;
				background-color: $mainColor;
				margin: 0 15upx 0 0;
			}
		}
		.iconBox {
			display: flex;
			flex-wrap: wrap;
			.icon {
				width: 20%;
				text-align: center;
				font-size: 24upx;
				margin: 0 0  25upx;
				image {
					margin: 0 auto 10upx;
					height: 120upx;
					width: 120upx;
					border-radius: 60upx;
				}
			}
		}
		.advBlock{
			width: 100%;
			height: 398upx;
			margin-bottom: 20upx;
			image{
				width: 100%;
				height: 100%;
			}
		}
		::v-deep uni-swiper {
		    display: block;
		    height: 500upx;
		}
		.swiperBlock{
			margin: 20upx 20upx 20upx;
			heigth:500upx !important;
			image {
				border-radius: 10upx;
				height: 500upx;
				width: 100%;
			}
		}
		.banner {
			margin: 0 20upx 20upx;
			position: relative; /* 关键：作为滚动容器的定位参考点 */
			overflow: visible; /* 允许子元素超出banner区域显示 */
			.bg{
				image{
					width: 710upx;
					height: 288upx;
					border-radius: 10upx;
					display: block;
				}
			}
		}
		.block1 {
			margin: 0 20upx 20upx;
			image {
				width: 710upx;
				height: 288upx;
				border-radius: 10upx;
			}
		}
		.block2 {
			margin: 0 20upx 20upx;
			.img {
				margin: 20upx 0 0 0;
				display: flex;
				justify-content: space-between;
				.left {
					height: 320upx;
					width: 350upx;
					image {
						width: 350upx;
						height: 320upx;
						border-radius: 10upx;
					}
				}
				.right {
					height: 320upx;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					width: 350upx;
					image {
						display: block;
						width: 350upx;
						height: 157upx;
						border-radius: 10upx;
					}
				}
			}
		}
		.block3 {
			margin: 20upx 20upx 10upx;
			.img{
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				image {
					margin: 0 0 20upx 0;
					width: 350upx;
					height: 500upx;
					border-radius: 10upx;
				}
			}
		}
		.blockNineGrid {
			margin: 20upx 20upx 20upx;
			.img{
				display: grid;
				grid-template-columns: repeat(3, 1fr);
				gap: 10upx;
				image {
					width: 230upx;
					height: 230upx;
					border-radius: 10upx;
				}
			}
		}
		.cateBox {
			padding: 0 20upx;
			margin-bottom: 20upx;
			.goodsBox {
				display: grid;
				grid-template-columns: repeat(3, 1fr); /* 固定3列 */
				gap: 20upx;
				.goods {
					//border: 1upx solid #d8d8d8;
					box-sizing: border-box;
					width: 224upx;
					margin: 0;
					border-radius: 16upx;
					overflow: hidden;
					background-color: #fff;
					text-align: center;
					padding:16upx 0 10upx;
					image {
						width: 200upx;
						height: 200upx;
						border-radius: 16upx;
					}
					.goodsName {
						margin: 0 16upx;
						font-size: 26upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.price {
						padding: 30upx 16upx 10upx 16upx;
						color: $redColor;
						font-size: 30upx;
						display: flex;
						align-items: center;
						justify-content: space-between;
						.salePrice {
							font-weight: bold;
							text{
								margin-right:6upx;
							}
						}
						.originalPrice {
							color: #999999;
							font-size: 22upx;
							text-decoration: line-through;
						}
					}
				}
			}
		}
		.cateBoxNew {
			//margin-top: -20upx;
		
			.kong {
				height: 20upx;
				background-color: #F8F8F8;
			}
		
			.tabLine {
				padding: 0 0 10upx 0;
				position: sticky;
				position: -webkit-sticky;
				z-index: 100;
				/* #ifdef MP-WEIXIN */
				top: 0;
				/* #endif */
				/* #ifndef MP-WEIXIN */
				top: calc(var(--status-bar-height) + 80upx);
				/* #endif */
			}
		
			.goodsBox {
				padding: 0 20upx;
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
		
				.goods {
					// border: 1upx solid #f2f2f2;
					background-color: #fff;
					//box-sizing: border-box;
					width: 326upx;
					margin: 0 0 22upx 0;
					border-radius: 16upx;
					overflow: hidden;
					padding:10upx 10upx;
					image {
						width: 326upx;
						height: 326upx;
						border-radius: 16upx;
					}
		
					.goodsName {
						margin: 0 16upx;
						font-size: 26upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
		
					.price {
						padding: 0 16upx 10upx 16upx;
						color: $redColor;
						font-size: 30upx;
						display: flex;
						align-items: center;
						justify-content: space-between;
		
						.salePrice {
							font-weight: bold;
						}
		
						.originalPrice {
							color: #999999;
							font-size: 22upx;
							text-decoration: line-through;
						}
					}
				}
			}
		}
		
		.empty {
			text-align: center;
			font-size: 28upx;
			image{
				margin: 50% 0 20upx;
				width: 66upx;
				height: 66upx;
			}
		}
	}
</style>
