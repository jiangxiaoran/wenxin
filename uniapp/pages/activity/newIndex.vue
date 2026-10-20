<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="每日上新" :backgroundImg="bgImg" color="#fff"/>
		<!-- #endif -->
		<view class="topBox" v-if="swiperList.length>0">
			<image :src="bgImg" class="background" mode="aspectFill"/>
			<view class="tip">让好物唤醒每一天</view>
			<swiper class="swiperBox" @change="change" :indicator-dots="false" autoplay interval="6000" duration="1000" circular>
				<swiper-item v-for="(item ,index) in swiperList" :key="index">
					<view class="swiperCont" :style="{backgroundImage:'url(' + item.pic + ')'}" @click="goIcon(item.url)"></view>
				</swiper-item>
			</swiper>
			<view class="line">
				<view :class="current==index?'active':''" v-for="(item,index) in swiperList" :key="index"></view>
			</view>
		</view>
		<view class="goodsBox">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)">
				<xzw-imgcache :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="tagBox">
						<view v-for="(item2,index2) in item.product_tag" :key="index2">{{item2}}</view>
					</view>
					<view class="bottom">
						<view class="price"><text>¥</text>{{Number(item.product_unit_price).toFixed(2)}}</view>
						<view class="button">立即查看</view>
					</view>
				</view>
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
					page:1,
					rows:10,
					total:1,
					records:1,
					more:'',
					swiperList:[],
					current:0,
					bgImg:''
				};
			},
			methods: {
				change(e) {
					this.current = e.detail.current;
				},
				getImage() {
					this.$get('index.php?ctl=Index&met=today_new_banner&typ=json')
					.then(res => {
						var tmp=res.data
						for(var i in tmp){
							if(tmp[i].pic!==''&tmp[i].pic!==false){
								this.swiperList.push(tmp[i])
							}
						}
					})
				},
				getList() {
					this.more='loading'
					this.$get('index.php?ctl=Product&met=dayLists&typ=json&rows=10&page=1',{
						rows:this.rows,
						page:this.page
					}).then(res => {
						if(res.data==''){
							this.records=0
						}else{
							this.records=res.data.records
							this.total=res.data.total
							this.list=this.list.concat(res.data.items)
						}
						if (this.page == this.total) {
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
				this.bgImg=this.staticPath+'/static/icon/background13.png'
				this.getImage()
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
</script>

<style lang="scss">
	.container {
		.headerBox{
			/* #ifdef APP-PLUS */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef H5 */
			top:0;
			/* #endif */
			position: fixed;
			z-index: 100;
			display: flex;
			justify-content: center;
			align-items: center;
			font-size: 32upx;
			width: 750upx;
			color: #fff;
			height: 80upx;
			.uni-icons{
				position: absolute;
				left: 10upx;
			}
			.background{
				overflow: hidden;
				height: 80upx;
				width: 100%;
				position: fixed;
				z-index: -1;
				image{
					width: 100%;
					height: 458upx;
				}
			}
		}
		.topBox{
			.background{
				width: 750upx;
				height: 458upx;
				position: absolute;
				z-index: -1;
				top: 0;
			}
			.tip{
				margin: 30upx 0 0 0;
				font-size: 24upx;
				color: #fff;
				text-align: center;
			}
			.swiperBox {
				margin: 30upx auto -20upx;
				height: 350upx;
				width: 590upx;
				.swiperCont{
					height: 308upx;
					width: 590upx;
					border-radius: 20upx;
					background-size: 590upx auto;
					background-position: center;
				}
			}
			.line{
				margin: 0 auto 40upx;
				display: flex;
				align-items: center;
				justify-content: center;
				view{
					height: 6upx;
					width: 36upx;
					background-color: #fff;
					margin:0 6upx 0;
					border-radius: 20upx;
				}
				.active{
					background-color: #FCB11B;
				}
			}
		}

		.goodsBox {
			.content {
				display: flex;
				align-items: center;
				background-color: #fff;
				margin: 20upx;
				border-radius: 20upx;

				image {
					width: 228upx;
					height: 228upx;
					border-radius: 20upx;
				}

				.info {
					width: 480upx;
					padding: 20upx 28upx;
					height: 228upx;
					box-sizing: border-box;
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					.name {
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}

					.tagBox {
						height: 60upx;
						display: flex;
						align-items: center;
						view{
							margin: 0 18upx 0 0;
							padding: 0 20upx;
							display: inline-block;
							height: 36upx;
							background-color: #FFEFE6;
							border-radius: 8upx;
							color: #AC7331;
							font-size: 20upx;
							text-align: center;
							line-height: 36upx;
						}
					}

					.bottom {
						display: flex;
						align-items: center;
						justify-content: space-between;

						.price {
							text {
								margin: 0 5upx 0 0;
							}

							color: $redColor;
							font-size: 28upx;
						}

						.button {
							text-align: center;
							background: linear-gradient(14.37deg, #FCB61B 23.04%, #FF5B18 173.96%);
							width: 144upx;
							height: 40upx;
							line-height: 40upx;
							border-radius: 20upx 0 20upx 20upx;
							color: #fff;
							font-size: 20upx;
						}
					}
				}
			}

		}
	}
</style>
