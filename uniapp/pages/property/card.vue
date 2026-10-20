<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN-->
		<uni-nav-bar title="充值卡余额"  backgroundColor="#f8f8f8" />
		<!-- #endif -->
		<view class="topBox">
			<image :src="background2" class="background">
			<view class="title">充值卡余额</view>
			<view class="bottom">
				<view class="price"><text>¥</text>{{money}}</view>
				<view class="button" @click="jump('/property/cardRecharge')">充值</view>
			</view>
		</view>

		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<view class="explain">{{item.card_history_remark}}</view>
					<view class="time">{{item.card_history_time}}</view>
				</view>
				<view class="right">{{item.user_recharge_card.toFixed(2)}}</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/yue3.png">
			<view>暂无记录</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				money: 0,
				list: [],
				records:1,
				background2:''
			}
		},
		methods: {
			getMoney() {
				this.$get('account.php?mdu=pay&ctl=Index&met=resourceIndex&typ=json')
				.then(res => {
					this.money = res.data.user_recharge_card
				})
			},
			getList() {
				this.$get('account.php?mdu=pay&ctl=Card&met=cardHistory&typ=json')
				.then(res => {
					this.list = res.data.items
					this.records=res.data.records
				})
			}
		},
		onShow() {
			if(this.$state.hasLogin){
				this.background2=this.staticPath+'/static/icon/background2.png'
				this.getMoney()
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss" scoped>
	.container {
		.topBox {
			border-radius: 10upx;
			margin: 20upx 20upx 0;
			height: 242upx;
			color: #fff;
			padding: 64upx 0 0 98upx;
			box-sizing: border-box;
			position: relative;
			.background{
				position: absolute;
				left: 0;
				top:0;
				height: 242upx;
				width: 710upx;
				z-index: -1;
			}
			.title {
				font-size: 32upx;
			}

			.bottom {
				display: flex;
				align-items: center;
				height: 60upx;
				margin: 20upx 0 0 0;

				.price {
					font-size: 54upx;
					font-weight: bold;

					text {
						margin: 0 5upx 0 0;
						font-size: 28upx;
						font-family: none;
					}
				}

				.button {
					margin: 0 0 0 56upx;
					width: 166upx;
					height: 60upx;
					line-height: 60upx;
					color: #FFAA00;
					border-radius: 43upx;
					background-color: #fff;
					text-align: center;
					font-size: 28upx;
				}
			}

		}

		.main {
			margin: 36upx 0 0 0;
			.content {
				margin: 0 20upx 34upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				display: flex;
				justify-content: space-between;

				.left {
					margin: 5upx 15upx 0 0;

					.explain {
						font-size: 28upx;
					}

					.time {
						font-size: 24upx;
						color: #999999;
						margin: 10upx 0 0 0;

					}
				}

				.right {
					color: #FFAA00;
					font-size: 32upx;
					font-weight: bold;
				}
			}
		}
		.empty{
			margin: 300upx 0 0 0;
			text-align: center;
			image{
				height: 80upx;
				width: 96upx;
			}
			view{
				margin:22upx 0 0 0;
				color:#999999;
				font-size: 24upx;
			}
		}
	}
</style>
