<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="我的收入" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<uni-calendar  :insert="true" :lunar="false"  :showMonth="false"  @change="change" :start-date="startDate" :end-date="endDate" :startMonth="startMonth" :endMonth="endMonth"/>
		<view class="main" v-if="money>0" @click="jump('/seller/history?order_date='+begin+'&money='+money)">
			<view class="left">收入总额（元）</view>
			<view class="right"><text>¥</text>{{money}}<uni-icons size="16" type="forward" color="#999"></uni-icons></view>
		</view>
		<view class="main2" v-if="money==0"><text></text><view>当天暂无收入</view><text></text></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				money:0,
				begin:'',
				startDate:'',
				endDate:'',
				startMonth:'',
				endMonth:''
			};
		},
		methods: {
			change(e){
				this.begin=e.fulldate
				this.getList()
			},
			getList() {
				this.$get('index.php?ctl=Index&met=income&typ=json',{
					start_time:this.begin
				}).then(res => {
					this.money=res.data.order_payment_amount>0?res.data.order_payment_amount:0
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				uni.getStorage({
					key: this.$md5("storeInfo"),
					success: (res) => {
						this.startDate=res.data.store_time.slice(0,10)
						this.startMonth=res.data.store_time.slice(0,7)
					}
				})
				this.begin=this.changeTime().time.slice(0,10)
				this.endMonth=this.changeTime().time.slice(0,7)
				this.endDate=this.changeTime().time.slice(0,10)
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
		.main{
			padding: 0 50upx 0 56upx;
			box-sizing: border-box;
			margin: 0 auto;
			width:710upx;
			height:112upx;
			background:#fff;
			border-radius:76upx;
			box-shadow:0 0 28upx -2upx rgba(231,231,231,0.71);
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			.right{
				display: flex;
				align-items: center;
			}
		}
		.main2{
			color: #999;
			font-size: 24upx;
			margin: 20upx auto;
			width:710upx;
			height:112upx;
			background:#fff;
			border-radius:76upx;
			box-shadow:0 0 28upx -2upx rgba(231,231,231,0.71);
			display: flex;
			align-items: center;
			justify-content: center;
			view{
				margin: 0 20upx;
			}
			text{
				height: 1upx;
				width: 100upx;
				background-color: #D9D9D8;		
			}
		}
	}
</style>