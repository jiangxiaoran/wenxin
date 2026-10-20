<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="优惠券使用记录"  rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<view class="topBox">
			<xzw-tab :tabs="items" v-model="current" @change="change"  fontSize="32upx" activeFontSize="32upx" activeColor="#333" :lineScale="0.2"/>
		</view>
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<image src="/static/icon/background4.png"/>
					<view class="first">¥<text>{{item.redenvelopes_price}}</text></view>
					<view>满{{item.redenvelopes_subtotal}}元可用</view>
				</view>
				<view class="right">
					<view class="title"><text v-if="item.store_name=='(无)'">平台券</text>
						<text v-if="item.store_name!=='(无)'">店铺券</text>
						{{item.store_name=='(无)'?'无门槛，全平台通用':'仅可购买'+item.store_name+'店铺商品'}}</view>
					<view class="bottom">
						<view class="time">{{item.user_redenvelopes_time.slice(0,10)}}-{{item.redenvelopes_end_date.slice(0,10)}}</view>
						<view class="button">已使用</view>
					</view>
					<image src="/static/icon/yishiyong.png" v-if="item.redenvelopes_state_id==1503"/>
					<image src="/static/icon/yiguoqi.png" v-if="item.redenvelopes_state_id==1502"/>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/coupon.png"/>
			<view class="first">没有相关的优惠券</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				records: 1,
				items: ['已使用', '已过期'],
				current: 0,
				total:1,
				page:1,
				rows:8,
				more:''
			}
		},
		methods: {
			change(e){
				this.current = e
				this.page=1
				this.list=[]
				this.getList()
			},
			getList() {
				this.more = 'loading'
				this.$post('index.php?ctl=User_Redenvelopes&met=lists&typ=json',{
					redenvelopes_state_id:1503-this.current,
					page:this.page,
					rows:this.rows,
					sidx:'user_redenvelopes_activetime',
					sord:'DESC'
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.records = res.data.records
					this.total=res.data.total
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
			if(this.$state.hasLogin){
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
		padding: 110upx 0 30upx 0;
		.topBox {
			position: fixed;
			padding: 10upx 0 0 0;
			width: 100%;
			background-color: #fff;
			z-index: 100;
			/* #ifndef MP-WEIXIN */
			margin-top: var(--status-bar-height);
			top: 80upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top: 0;
			/* #endif */
		}
		.main {
			margin: 0 20upx;
			.content {
				margin: 0 0 16upx 0;
				height: 228upx;
				display: flex;
				.left {
					color: #fff;
					width: 272upx;
					height: 228upx;
					text-align: center;
					position: relative;
					image{
						left: 0;
						z-index: -1;
						position: absolute;
						height: 228upx;
						width: 272upx;
					}
					.first {
						margin: 40upx 0 0 0;
						font-size: 34upx;
						text {
							font-size: 74upx;
							margin: 0 0 0 10upx;
						}
					}
					view:last-child {
						
						margin: -10upx 0 0 0;
						font-size: 24upx;
					}
				}
				.right {
					width: 444upx;
					background-color: #fff;
					padding: 24upx 18upx 0;
					box-sizing: border-box;
					position: relative;
					.title {
						height: 130upx;
						font-size: 26upx;
						text:first-child{
							vertical-align: middle;
							width: 78upx;
							height: 30upx;
							line-height: 30upx;
							background-color: #D4D4D4;
							border-radius: 6upx;
							color: #fff;
							font-size: 20upx;
							text-align: center;
							display: inline-block;
							margin: 0 10upx 0 0;
						}
					}
					.bottom {
						display: flex;
						align-items: center;
						justify-content: space-between;
						.time {
							font-size: 20upx;
							color: #999999;
						}
						.button {
							width: 140upx;
							height: 50upx;
							background-color: #D4D4D4;
							border-radius: 25upx;
							color: #fff;
							font-size: 24upx;
							text-align: center;
							line-height: 50upx;
						}
					}
					image{
						width: 80upx;
						height: 72upx;
						position: absolute;
						right: 0;
						top:0;
					}
				}
			}
		}
		.empty {
			text-align: center;
		
			image {
				width: 116upx;
				height: 116upx;
				margin: 300upx 0 0 0;
			}
		
			.first {
				margin: 40upx 0 12upx;
				font-size: 28upx;
			}
		}
	}
</style>
