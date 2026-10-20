<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		  <uni-status-bar/>
		  <!-- #endif -->
		  <!-- #ifndef MP-WEIXIN -->
		  <view class='barBox' :style="{ opacity: 1-opacity}">
		  	<uni-icons type="back" size="24" @click="goback()" />
		  </view>
		  <view class='barBox after' :style="{opacity:opacity}">
		  	<uni-icons type="back" size="24" @click="goback()" />
		  	<view>商品详情</view>
		  </view>
		  <!-- #endif -->
		<view class="main">
			<view class="lunboBox">
				<video :src="list.product_video" :poster="list.product_video_cover" v-show="isPlay" ref="video" object-fit="cover" @ended="isPlay=false" @pause="isPlay=false" :autoplay="false"/>
				<swiper circular="true" @change="swiperChange" v-if="!isPlay">
					<swiper-item v-for="(item ,index) in lunboList" :key="index">
						<image :src="toImgSize(item,400)" mode="aspectFill" @click="previewImage(index)" class="img" />
						<image class="playButton" v-if="index==0&list.product_video!==''" src="/static/icon/play.png" @click="playVideo()">
					</swiper-item>
				</swiper>
				<view v-if="!isPlay">{{current+1}}/{{lunboList.length}}</view>
			</view>
			<view class="goodInfo">
				<view class="name">{{list.product_name}}</view>
				<view class="number">已兑换{{list.activity_part_num}}个</view>
				<view class="price">
					<image src="/static/icon/point_background.png" />
					<view>{{list.activity_points_num}}<text class="small">积分</text><text v-if="list.activity_item_price>0" class="money">
					<text  class="small">+</text>{{Number(list.activity_item_price).toFixed(2)}}<text class="small">元</text></text></view>
				</view>
			</view>
			<!-- 商品详情 -->
			<view class='detailBox' v-if="list.product_detail">
				<view class="header"><text></text>详情<text></text></view>
				<view v-html="list.product_detail" class="goodsDetail"></view>
			</view>
		</view>
		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="center active" v-if="active" @click="openPopup()">立即兑换</view>
			<view class="center" v-if="!active">积分不足</view>
		</view>
		<uni-popup ref="addPopup" type="bottom">
			<view class="addPopup">
				<uni-icons type="closeempty" color="#aaa" size="30" class="close" @click="$refs.addPopup.close()"/>
				<view class="top">
					<image :src="list.proimg||list.product_image" mode="aspectFill" class="logo" />
					<view class="info">
						<view class="price">{{list.activity_points_num}}积分<text v-if="list.activity_item_price>0">+{{Number(list.activity_item_price).toFixed(2)}}元</text></view>
						<view class="number">库存{{list.activity_points_product_num}}</view>
					</view>
				</view>
				<scroll-view scroll-y class="scrollBox">
					<view class="specBox">
						<view class="content" v-for="(item,index) in list.product_spec" :key="index">
							<view class="title">{{item.name}}</view>
							<view class="spec">
								<view :class="item2.select==0?'item':'item active'" v-for="(item2,index2) in item.item" :key="index2" @click="changeSpec(index,index2,item2.id)">{{item2.name}}</view>
							</view>
						</view>
					</view>
				</scroll-view>
				<view class="button" @click="exchange()" v-if="list.activity_points_product_num>0">立即兑换</view>
				<view class="button button2"  v-if="list.activity_points_product_num==0">不支持兑换</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				opacity: 0,
				active: true,
				activity_item_id: '',
				lunboList: [], //轮播图数组
				current: 0, //轮播图下标
				isPlay: false
			};
		},
		methods: {
			openPopup(){
				if(this.$state.hasLogin){
					this.$refs.addPopup.open()
				}else{
					this.jump('/index/login')
				}
			},
			exchange() {
				this.$refs.addPopup.close()
				this.navTo('/point/pointConfirm?activity_item_id=' + this.list.activity_item_id)
			},
			//切换规格
			changeSpec(index,index2,id) {
				for(var i in this.list.product_spec[index].item){
					this.list.product_spec[index].item[i].select=0
				}
				this.list.product_spec[index].item[index2].select=1
				var arr=[]
				for(var i in this.list.product_spec){
					for(var j in this.list.product_spec[i].item){
						if(this.list.product_spec[i].item[j].select==1){
							arr.push(this.list.product_spec[i].item[j].id)
						}
					}
				}
				for (var i = 0; i < arr.length; i++) {
					for (var j = 0; j < arr.length; j++) {
						if (arr[j] > arr[j + 1]) {
							var tmp = arr[j]
							arr[j] = arr[j + 1]
							arr[j + 1] = tmp
						}
					}
				}
	
				var join=arr.join('-')
				for (var i in this.list.activity_product_spec) {
					for (var j in this.list.activity_product_spec[i]) {
						if(j==join){
							this.activity_item_id=this.list.activity_product_spec[i][j]
							this.getList()
							break
						}else{
							this.list.activity_points_product_num=0
							this.list.activity_points_num=0
						}
					}
				}

			},
			//轮播图指示器
			swiperChange(e) {
				this.current = e.detail.current;
			},
			previewImage(index) {
				if (index == 0 & this.list.product_video !== '') {
					return
				} else {
					uni.previewImage({
						urls: this.list.product_image_other,
						current: this.list.product_image_other[index - 1]
					})
				}
			},
			playVideo() {
				this.isPlay = true
				// #ifdef H5
				setTimeout(()=>{
					this.$refs.video.play()
				},100)
				// #endif
			},
			getList() {
				this.$get('index.php?ctl=Point&met=productDetail&typ=json', {
						activity_item_id: this.activity_item_id
					})
					.then(res => {
						this.list = res.data
						this.lunboList = res.data.item_image_row
						if (this.list.product_video_cover !== '') {
							this.lunboList.unshift(this.list.product_video_cover)
						}
						var product_detail=this.list.product_detail
						product_detail.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
							 if(capture.indexOf('http')==-1){
								 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
							 }else{
								 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
							 }	
						});
						this.list.product_detail=product_detail
						// #ifdef H5
						setTimeout(()=>{
							let scrnW = document.body.clientWidth;
						    let scrnSu = scrnW/750;
							if(document.getElementsByClassName("ssd-module-wrap")[0]!==undefined){
								if(scrnSu<1){
							        let contentImg = document.getElementsByClassName("ssd-module-wrap")[0];
									contentImg.style.transform = "scale(0.5)"
							        contentImg.style.transform = "scale('"+scrnSu+")"
							        contentImg.style.transformOrigin = "0 0"
							    }
								let height = document.getElementsByClassName("ssd-module-wrap")[0].clientHeight;
								height = height*scrnSu
								let CententBox = document.getElementsByClassName("goodsDetail")[0]
								CententBox.style.height = height+"px"
							}
						},1000)
						// #endif
					})
			},
		},
		onPageScroll(e) {
			this.opacity = e.scrollTop / 200
		},
		onLoad(e) {
			this.ifParam(e)
			this.activity_item_id = e.activity_item_id
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		.addPopup {
			height: 792upx;
			background-color: #fff;
			padding: 70upx 20upx 0;
			box-sizing: border-box;
			position: relative;

			.close {
				position: absolute;
				right: 30upx;
				top: 30upx;
			}

			.top {
				display: flex;

				.logo {
					width: 146upx;
					height: 146upx;
					margin: 0 28upx 0 0;
				}

				.info {
					margin: 40upx 0 0 0;
					font-size: 24upx;

					.price {
						font-size: 32upx;
						color: #E02020;
					}

					.number {
						margin: 14upx 0 12upx;
						color: #999999;
					}
				}

			}

			.scrollBox {
				height: 360upx;
				margin: 40upx 10upx 0;

				.specBox {
					.content {
						.title {
							font-size: 28upx;
							font-weight: bold;
							margin: 0 0 30upx 0;
						}

						.spec {
							display: flex;
							flex-wrap: wrap;

							.item {
								margin: 0 38upx 20upx 0;
								font-size: 24upx;
								background-color: #F7F7F7;
								height: 60upx;
								line-height: 60upx;
								text-align: center;
								padding: 0 30upx;
								border-radius: 4px;
							}

							.active {
								background-color: #FFF4D0;
								color: #FFC300;
							}
						}
					}
				}
			}

			.button {
				position: absolute;
				bottom: 24upx;
				width: 710upx;
				border-radius: 10upx;
				text-align: center;
				line-height: 80upx;
				height: 80upx;
				background-color: #FFC300;
				color: #fff;
				font-size: 32upx;
			}
			.button2{
				background-color: #999;
			}
		}

		.barBox {
			z-index: 100;
			position: fixed;
			top: var(--status-bar-height);
			width: 750upx;
			text-align: center;
			height: 80upx;
			line-height: 80upx;
			font-size: 32upx;
			color: #fff;
			.uni-icons {
				position: absolute;
				left: 10upx;
			}
		}

		.after {
			color: #333;
			font-size: 32upx;
			background-color: #fff;
		}

		.main {
			.lunboBox {
				height: 750upx;
				width: 750upx;
				position: relative;

				video {
					width: 750upx;
					height: 750upx;
				}

				swiper {
					width: 100%;
					height: 750upx;
					position: relative;
					.img {
						width: 100%;
						height: 100%;
					}
					.playButton{
						left: 50%;
						top:50%;
						transform: translate(-50%,-50%);
						position: absolute;
						width: 120upx;
						height: 120upx;
					}
				}

				view {
					display: flex;
					justify-content: center;
					align-items: center;
					padding: 0 25upx;
					height: 40upx;
					border-radius: 40upx;
					font-size: 22upx;
					position: absolute;
					bottom: 20upx;
					right: 20upx;
					color: #fff;
					background-color: rgba(0, 0, 0, 0.2);
				}
			}

			.logo {
				width: 750upx;
				height: 630upx;
				display: block;
			}

			.goodInfo {
				padding: 15upx 20upx;
				box-sizing: border-box;
				background-color: #FFC300;
				color: #fff;

				.name {
					font-size: 32upx;
					font-weight: bold;
				}

				.number {
					font-size: 26upx;
					margin: 0 0 18upx 0;
				}

				.price {
					width: 710upx;
					height: 112upx;

					image {
						position: absolute;
						width: 710upx;
						height: 112upx;
					}

					view {
						position: absolute;
						padding: 30upx 0 0 30upx;
						box-sizing: border-box;
						color: #E02020;
						font-size: 44upx;

						.small {
							font-size: 26upx;
						}
					}
				}
			}

			.detailBox {
				font-size: 26upx;
				text-align: center;

				.header {
					height: 102upx;
					line-height: 102upx;

					text {
						display: inline-block;
						width: 34upx;
						border-top: 1upx solid #333;
						vertical-align: middle;
						margin: 0 12upx;
					}
				}

				.goodsDetail {
					padding: 10upx 0 0 0;
				}
			}
		}

		.bottomContainer {
			height: 130upx;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			width: 750upx;
			z-index: 100;
			display: flex;
			align-items: center;
			justify-content: center;
			.center {
				width: 710upx;
				border-radius: 10upx;
				display: flex;
				align-items: center;
				justify-content: center;
				height: 80upx;
				background-color: #999999;
				color: #fff;
				font-size: 32upx;
			}
			.active {
				background-color: #FFC300;
				color: #fff;
			}
		}
	}
</style>
