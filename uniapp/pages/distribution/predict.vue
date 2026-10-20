<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="预估收入" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" @click="jump('/distribution/predictDetail?order_id='+item.order_id)" v-for="(item,index) in list" :key="index">
				<view class="top">
					<view class="explain">会员:{{item.buyer_user_nickname}}</view>
					<view class="money">{{item.uo_buy_commission}}</view>
				</view>
				<view class="bottom">
					<view class="time">订单号:{{item.order_id}}</view>
					<view class="tip">奖励</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="emptyBox">
			<image src="/static/icon/yue3.png">
			<view>还没有任何记录</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				more:'',
				list:[],
				records:1,
				page:1,
				rows:10
			};
		},
		methods: {
			getList() {
				this.more="loading"
				this.$get('index.php?ctl=Distribution_Statistics&met=estimateRecord&typ=json',{
					rows:this.rows,
					page:this.page,
					sidx:"uo_id",
					sord:"desc"
				})
				.then(res => {
					this.list=this.list.concat(res.data.items)
					this.records=res.data.records
					this.total=res.data.total
					if(this.page==this.total){
						this.more="no"
					}else{
						this.more="more"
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

<style lang="scss">
	.container{
		padding-top: 10upx;
		.main {
			.content {
				margin: 0 20upx 20upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				.top {
					display: flex;
					align-items: center;
					justify-content: space-between;
					.explain {
						font-size: 28upx;
					}
					.money {
						color: #FFAA00;
						font-size: 36upx;
					}
				}
				.bottom{
					margin: 10upx 0 0 0;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 24upx;
					color: #999999;
				}
			}
		}
		.emptyBox{
			text-align: center;
			color:#999999;
			font-size: 24upx;
			image{
				height: 80upx;
				width: 96upx;
				margin: 50% 0 20upx;
			}
		}
	}
</style>
