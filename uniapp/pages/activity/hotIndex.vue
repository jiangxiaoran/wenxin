<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="热销排行" backgroundColor="#231942" color="#fff" />
		<!-- #endif -->
		<view class="background"></view>
		<view class="main">
			<view class="title">好物排行榜</view>
			<view class="topGoods" v-if="show">
				<view class="top" @click="jump('/goods/detail?product_id='+topList[1].product_id)">
					<view class="xzw_word2">{{topList[1].product_name}}</view>
					<xzw-imgcache :src="toImgSize(topList[1].product_image,200)" mode="aspectFill"/>
				</view>
				<view class="top" @click="jump('/goods/detail?product_id='+topList[0].product_id)">
					<view class="xzw_word2">{{topList[0].product_name}}</view>
					<xzw-imgcache :src="toImgSize(topList[0].product_image,200)" mode="aspectFill"/>
				</view>
				<view class="top" @click="jump('/goods/detail?product_id='+topList[2].product_id)">
					<view class="xzw_word2">{{topList[2].product_name}}</view>
					<xzw-imgcache :src="toImgSize(topList[2].product_image,200)" mode="aspectFill"/>
				</view>
			</view>
			<view class="otherGoods">
				<view class="content" v-for="(item,index) in goods" :key="index" @click="jump('/goods/detail?product_id='+item.product_id)">
					<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.product_name}}</view>
						<view class="tagBox" >
							<view class="tag" v-for="(item2,index2) in item.product_tag" :key="index2">{{item2}}</view>
						</view>
						<view class="bottom">
							<view class="price"><text>¥</text>{{item.product_unit_price.toFixed(2)}}</view>
							<view class="button">立即查看</view>
						</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="list.length>0"/>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				page:1,
				rows:10,
				list:[],
				goods:[],
				topList:[],
				more:'',
				show:false
			};
		},
		methods: {
			getList() {
				this.more='loading'
				this.$get('index.php?ctl=Product&met=saleLists&typ=json',{
					rows:this.rows,
					page:this.page
				}).then(res => {
					this.total=res.data.total
					this.list=this.list.concat(res.data.items)
					if(this.list.length>2){
						this.topList=this.list.slice(0,3)
						this.goods=this.list.slice(3,this.list.length)
						this.show=true
					}else{
						this.goods=this.list
					}
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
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
		onLoad() {
			// #ifdef H5
			this.wechatShare()			
			// #endif
			this.getList()
		}
	}
</script>

<style lang="scss">
	.container {
		.background{
			background: linear-gradient(180deg, #231942 0%, rgba(94, 84, 142, 0) 100%);
			position: fixed;
			z-index: -1;
			width: 750upx;
			bottom: 0;
			/* #ifdef APP-PLUS */
			top:calc(var(--status-bar-height) + 80upx)
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifdef H5 */
			top:80upx
			/* #endif */
		}
		.main {
			padding: 20upx 0 20upx 0;
			.title {
				text-align: center;
				font-size: 68upx;
				color: #ffd1b0;
				margin-bottom: 40upx;
			}
			.topGoods{
				margin: 10upx auto 0;
				width: 616upx;
				display: flex;
				align-items: flex-end;
				height: 318upx;
				font-size:28upx;
				position: relative;
				.top:nth-child(1){
					bottom: 0;
					left:0;
					width: 180upx;
					height: 240upx;
					border-radius: 20upx 0 0 0;
					background: linear-gradient(180deg, #E4FFF0 0%, rgba(191, 255, 218, 0) 100%);
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					view{
						margin: 15upx 40upx 10upx;
					}
					image{
						border-radius: 30upx;
						width: 130upx;
						height: 130upx;
						margin: 0 auto 14upx;
					}
				}
				.top:nth-child(2){
					z-index: 10;
					bottom: 0;
					left: 180upx;
					width: 258upx;
					height: 314upx;
					border-radius: 20upx 20upx 0 0;
					text-align: center;
					background: linear-gradient(180deg, #ADF5FF 0%, rgba(188, 255, 255, 0) 100%);
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					view{
						margin: 30upx 50upx 25upx;
					}
					image{
						border-radius: 30upx;
						width: 170upx;
						height: 170upx;
						margin: 0 auto 14upx;
					}
				}
				.top:nth-child(3){
					z-index: 5;
					bottom: 0;
					right: 0;
					width: 180upx;
					height: 240upx;
					border-radius: 0 20upx 0 0;
					text-align: center;
					background: linear-gradient(180deg, #FFEECA 0%, rgba(255, 246, 226, 0) 100%);
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					view{
						margin: 15upx 40upx 10upx;
					}
					image{
						border-radius: 30upx;
						width: 130upx;
						height: 130upx;
						margin: 0 auto 14upx;
					}
				}
			}
			.otherGoods{
				.content{
					display: flex;
					background-color: #fff;
					margin:20upx;
					border-radius: 20upx;
					height: 228upx;
					image{
						width: 228upx;
						height: 228upx;
						border-radius: 20upx;
					}
					.info{
						width: 480upx;
						padding: 10upx 28upx;
						box-sizing: border-box;
						display: flex;
						flex-direction: column;
						justify-content: space-between;
						
						.name{
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.tagBox{
							height: 50upx;
							display: flex;
							.tag{
								padding: 0 20upx;
								display: inline-block;
								height: 36upx;
								background-color: #FFEFE6;
								border-radius: 8upx;
								color: #AC7331;
								font-size:20upx;
								text-align: center;
								line-height: 36upx;
							}
						}
						.bottom{
							display: flex;
							align-items: center;
							justify-content: space-between;
							.price{
								text{
									margin: 0 5upx 0 0;
									font-family: none;
								}
								color:$redColor;
								font-size: 28upx;
							}
							.button{
								line-height: 40upx;
								text-align: center;
								background: linear-gradient(14.37deg, #FCB61B 23.04%, #FF5B18 173.96%);
								width: 130upx;
								height: 40upx;
								border-radius: 20upx 0 20upx 20upx;
								color: #fff;
								font-size: 20upx;
							}
						}
					}
				}
			}
		}
	}
</style>
