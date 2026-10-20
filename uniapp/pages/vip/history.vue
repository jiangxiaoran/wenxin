<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="购买记录" backgroundColor="#f8f8f8" />
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view>{{item.card_name}}</view>
				<view>有效期：{{item.start_time.replace(new RegExp("-","g"),'.').slice(0,10)}} - {{item.end_time.replace(new RegExp("-","g"),'.').slice(0,10)}}</view>
				<view>{{item.pay_time.slice(0,10)}}{{item.status_con}}<text>{{item.card_note}}</text></view>
				<image :src="vip_bg2" />
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptyOrder.png" mode="heightFix" />
			<view>暂无购买记录 ，<text @click="navTo('/vip/buy')">去开通</text></view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />

	</view>
</template>

<script>
	export default {
		data() {
			return {
				vip_bg2: '',
				more: '',
				records: 1,
				total: 1,
				page: 1,
				list: []
			};
		},
		methods: {
			getList() {
				this.more = "loading"
				this.$post('index.php?ctl=Plus_Card&met=plusUserCardRecord&typ=json', {
					page: this.page,
					rows: 10
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.records = this.list.length
					this.total = res.data.total
					if (this.page == this.total || this.total == 0) {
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
			if (this.$state.hasLogin) {
				this.vip_bg2 = this.staticPath + '/static/vip/vip_bg2.png'
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			} else {
				this.jump('/index/login?type=1')
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 20upx 0;

		.main {
			margin: 0 30upx;

			.content {
				height: 228upx;
				background: #FFFFFF;
				box-shadow: 0 4upx 24upx 0 rgba(226, 226, 226, 0.5);
				border-radius: 16upx;
				padding: 44upx 22upx;
				box-sizing: border-box;
				display: flex;
				justify-content: space-between;
				flex-direction: column;
				position: relative;
				margin: 0 0 16px;

				image {
					position: absolute;
					width: 330upx;
					height: 138upx;
					right: 0;
					bottom: 0;
				}

				view:nth-child(1) {
					font-size: 28upx;
					font-weight: bold;
				}

				view:nth-child(2) {
					font-size: 26upx;
					color: #666;
				}

				view:nth-child(3) {
					font-size: 24upx;
					color: #999;
					display: flex;
					align-items: center;
					justify-content: space-between;
				}
			}
		}

		.empty {
			text-align: center;
			image {
				height: 200upx;
				margin: 40% 0 20upx;
			}
			view {
				font-size: 26upx;
				color: #666;
				text{
					color: #DFC899;
				}
			}
		}
	}
</style>
