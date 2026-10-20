<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar right-icon="more-filled" title="拼团活动" @clickRight="$refs.topPopup.open()" :backgroundColor="$mainColor" color="#fff"/>
		<!-- #endif -->
		<xzw-tab v-model="current" :tabs="items"  @change="change" activeColor="#fff" color="#fff" lineColor="#fff" v-if="show" scroll :bgColor="mainColor"/>
		<view :class="records<2?'topBox topBox2':'topBox'" v-if="show"></view>
		<view class="main">
			<view v-for="(item,index) in list" :key="index" class="content" @click="jump('/goods/detail?item_id='+item.item_id)">
				<image :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="number">已拼{{item.activity_rule.group_success||item.success_num}}件</view>
					<view class="bottom">
						<view class="price"><text>¥</text>{{item.activity_product_price.toFixed(2)}}<text>¥</text><text>{{item.product_unit_price}}</text></view>
						<view class="button">马上拼</view>
					</view>
				</view>
			</view>
		</view>
		<view class="ruleBox" @click="jump('/together/explain')">拼团规则</view>
		<view v-if="records==0" class="emptyBox">
			<image src="/static/icon/empty2.png"/>
			<view>这里空空的~</view>
		</view>
		<xzw-fastJump ref="topPopup"/>
		<uni-load-more :status="more" v-if="records>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				current: 0,
				cateList: [],
				items: [],
				show: false,
				category_id:'',
				total:1,
				page:1,
				records:1,
				mainColor:'',
				more:''
			};
		},
		methods: {
			change(e){
				this.current=e
				this.category_id=this.cateList[e].category_id
				this.list=[]
				this.page=1
				this.records=1
				this.getList()
			},
			getList() {
				this.more="loading"
				this.$get('index.php?ctl=Store&met=groupBook&typ=json', {
					page:this.page,
					category_id: this.category_id
				}).then(res => {
					if(this.cateList.length==0){
						this.cateList = res.data.category
						for(var i in this.cateList){
							this.items.push(this.cateList[i].name)
						}
						this.show=true
					}
					if(this.category_id!==''){
						this.list =this.list.concat(res.data.items)
						this.total=res.data.total
						this.records=this.list.length
					}
					if(this.category_id==''){
						this.category_id=this.cateList[0].category_id
						this.getList()
					}
					if(this.page < this.total||this.total==0){
						this.more='more'
					}else{
						this.more='no'
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getSubList()
			}
		},
		onLoad() {
			this.mainColor=this.$mainColor
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	.container {
		.tabLine {
			position: fixed;
			width: 100%;
			z-index: 100;
			padding: 0 0 10upx 0;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}

		.topBox {
			/* #ifndef MP-WEIXIN */
			margin: 80upx 0 0 0;
			/* #endif */
			width: 100%;
			position: fixed;
			z-index: -1;
			background: linear-gradient(180deg, $mainColor 0%, $lightColor 100%);
			height: 180upx;
			border-radius: 0 0 76upx 76upx;
		}
		.topBox2{
			display: none;
		}
		.main {
			margin: 100upx 20upx 0;
			.content {
				margin: 0 0 20upx 0;
				border-radius: 20upx;
				background-color: #fff;
				height: 280upx;
				display: flex;

				image {
					width: 240upx;
					height: 240upx;
					margin: 20upx;
					border-radius: 20upx;
				}

				.info {
					width: 410upx;
					.name {
						margin: 20upx 0 0 0;
						height: 80upx;
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}

					.number {
						font-size: 20upx;
						color: #999999;
						margin: 60upx 0 10upx 0;
					}

					.bottom {
						display: flex;
						align-items: center;
						justify-content: space-between;
						.price {
							font-size: 36upx;
							font-weight: bold;
							color: $redColor;
							text:first-child {
								font-size: 24upx;
								font-family: none;
							}
							text:nth-child(2) {
								margin: 0 0 0 10upx;
								color: #999999;
								font-size: 24upx;
								font-weight: normal;
							}
							text:last-child {
								font-size: 24upx;
								font-family: none;
								color: #999999;
								text-decoration: line-through;
								font-weight: normal;
							}
						}
						.button {
							text-align: center;
							line-height: 50upx;
							height: 50upx;
							border-radius: 30upx;
							width: 120upx;
							color: #fff;
							font-size: 28upx;
							background-color: $mainColor;
						}
					}
				}
			}
		}
		.ruleBox{
			position: fixed;
			background-color: $mainColor;
			right: 0;
			color: #fff;
			font-size: 26upx;
			padding: 10upx;
			border-radius: 15upx 0 0 15upx;
			/* #ifndef MP-WEIXIN */
			margin-top: var(--status-bar-height);
			top:250upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:170upx;
			/* #endif */
		}
		.emptyBox {
			text-align: center;
			font-size: 28upx;
			image {
				width: 280upx;
				height: 184upx;
				margin: 40% 0 16upx;
			}
		}
	}
</style>
