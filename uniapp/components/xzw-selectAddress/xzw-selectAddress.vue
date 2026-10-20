<template>
	<view class="address_container">
		<uni-popup type="bottom" ref="addressPopup">
			<view class="xzw-addressPopup">
				<view class="title_view">
					<view class="title">请选择所在地区</view>
					<view class="close_view" @click="hidden()"><image src="/static/icon/close2.png"/></view>
				</view>
				<view class="select_top">
					<view class="select_top_item" ref="select_top_item" v-for="(item,index) in dataList" :key="index" @click="select_top_item_click(index)">
						<text class="address_value">{{item}}</text>
					</view>
					<view class="indicator" :style="{ left: indicatorStyleLeft + 'px' }" ref="indicator"></view>
				</view>
				<swiper class="swiper" :current="currentIndex" @change="swiperChange">
					<swiper-item v-for="(swiper_item,swiper_index) in dataList" :key="swiper_index">
						<view class="swiper-item">
							<scroll-view class="scroll-view-item" scroll-y="true">
								<view class="address_item" v-for="(item,index) in cityAreaArray[swiper_index]" :key="index" @click="address_item_click(swiper_index,index)">
									{{item.name}}
									<uni-icons type="checkmarkempty" size="24" :color="mainColor" v-if="selectIndexArr[swiper_index] === index"
									 class="address_item_icon" />
								</view>
							</scroll-view>
						</view>
					</swiper-item>
				</swiper>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	import cityData from './city.json'
	export default {
		props: {
			level: {
				type: [String,Number],
				default: 3
			}
		},
		data() {
			return {
				dataList: ['请选择'],
				currentIndex: 0,
				cityData: {},
				cityAreaArray: [],
				selectIndexArr: [],
				indicatorStyleLeft: 16,
				arrList: [],
				mainColor: ''
			};
		},
		methods: {
			show() {
				this.$refs.addressPopup.open()
			},
			hidden() {
				this.$refs.addressPopup.close()
			},
			select_top_item_click(index) {
				this.currentIndex = index
				this.$nextTick(() => {
					this.changeIndicator(index)
				})
			},
			swiperChange(event) {
				let index = event.detail.current
				this.currentIndex = index
				this.changeIndicator(index)
			},
			changeIndicator(index) {
				let indicatorWidth = 30
				const query = uni.createSelectorQuery().in(this);
				let arr = query.selectAll('.select_top_item .address_value')
				arr.fields({
					size: true,
					scrollOffset: false
				}, data => {
					let itemWidth = data[index]["width"] > 80 ? 70 : data[index]["width"]
					let itemCenterX = 10 + index * 80 + itemWidth / 2
					let left = itemCenterX - indicatorWidth / 2
					this.indicatorStyleLeft = left
				}).exec();
			},
			address_item_click(swiper_index, index) {
				this.selectIndexArr.splice(swiper_index, 5, index)
				if (swiper_index === 0) {
					let currentObj = this.cityData[index]
					let city = currentObj.name
					this.arrList.splice(swiper_index, 6, currentObj["code"])
					this.dataList.splice(swiper_index, 5, city)
					if(this.level==1){
						this.$emit("selectAddress", this.dataList, this.arrList)
						this.hidden()
					}else{
						this.dataList.splice(swiper_index + 1, 0, '请选择')
						this.cityAreaArray.splice(swiper_index + 1, 1, currentObj["city"])
						setTimeout(() => {
							this.currentIndex = 1
							this.changeIndicator(1)
						}, 50);
					}
				} else {
					let currentAreaArray = this.cityAreaArray[swiper_index]
					let currentObj = currentAreaArray[index]
					let area = currentObj["area"]
					if (area !== undefined) {
						let city = currentObj.name
						this.arrList.splice(swiper_index, 6, currentObj["code"])
						this.dataList.splice(swiper_index, 5, city)
						if(this.level==2){
							this.$emit("selectAddress", this.dataList, this.arrList)
							this.hidden()
						}else{
							this.dataList.splice(swiper_index + 1, 0, '请选择')
							this.cityAreaArray.splice(swiper_index + 1, 1, currentObj["area"])
							setTimeout(() => {
								this.currentIndex = swiper_index + 1
								this.changeIndicator(swiper_index + 1)
							}, 50);
						}
					} else {
						let city = currentObj.name
						this.dataList.splice(swiper_index, 1, city)
						this.arrList.splice(swiper_index, 6, currentObj["code"])
						this.$emit("selectAddress", this.dataList, this.arrList)
						this.$nextTick(() => {
							this.changeIndicator(swiper_index)
						})
						this.hidden()
					}
				}
			}
		},
		created() {
			this.mainColor = this.$mainColor
			this.cityData = cityData
			this.cityAreaArray.push(cityData)
		}
	}
</script>

<style lang="scss">
	// 不换行
	@mixin no-wrap() {
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
	}
	.address_container {
		.xzw-addressPopup {
			background-color: #fff;
			height: 1000upx;
			border-top-left-radius: 30upx;
			border-top-right-radius: 30upx;
			width: 750upx;
			margin: 0 auto;
			.title_view {
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 30upx 0 20upx;
				.title {
					font-size: 32upx;
				}
				image {
					height: 30upx;
					width: 30upx;
				}
			}
			.select_top {
				height: 80upx;
				display: flex;
				align-items: center;
				padding: 10px;
				position: relative;
				box-sizing: border-box;
				.select_top_item {
					width: 80px;
					font-size: 14px;
					@include no-wrap();
				}
				.indicator {
					position: absolute;
					width: 30px;
					height: 2px;
					background: $mainColor;
					left: 16px;
					bottom: 0;
					transition: left 0.5s ease;
				}
			}
			.swiper {
				height: 80%;
				position: relative;
				left: 0;
				top: 0;
				bottom: 0;
				right: 0;
				.swiper-item {
					height: 100%;
					.scroll-view-item {
						height: 100%;
						padding: 0 10px;
						.address_item {
							padding: 5px 0;
							font-size: 14px;
							display: flex;
							align-items: center;
							height: 48upx;
							.address_item_icon {
								margin: 4upx 0 0 30upx;
							}
						}
					}
				}
			}
		}
	}
</style>
