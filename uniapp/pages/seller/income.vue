<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="我的收入" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="topBox" @click="$refs.calendar.open()">
			选择查询范围
			<view><image src="/static/icon/time.png">{{begin||'开始时间'}}<text>至</text><image src="/static/icon/time.png">{{end||'结束时间'}}</view>
		</view>
		<view class="main">
		   <view class="content"><view>订单量</view><view>收入总额</view><view>日均收入</view></view>
		   <view class="content"><view>{{list.num||0}}</view><view class="money"><text>¥</text>{{list.order_payment_amount||0}}</view><view class="money"><text>¥</text>{{list.data_payment_amount||0}}</view></view>
		</view>
		<view class="bottomFixed" @click="jump('/seller/incomeDay')">查看每日收入</view>
		<uni-calendar ref="calendar" :range="true" :insert="false" :lunar="false"  :showMonth="false" :start-date="startDate" :end-date="endDate" :startMonth="startMonth" :endMonth="endMonth"  @confirm="confirm" backgroundColor="#fff"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				begin:'',
				end:'',
				startDate:'',
				endDate:'',
				startMonth:'',
				endMonth:''
			};
		},
		methods: {
			confirm(e){
				if(e.range.before!==''&e.range.after!==''){
					this.begin=e.range.data[0]
					this.end=e.range.data[e.range.data.length-1]
					this.getList()
					this.$refs.calendar.close()
				}else{
					this.toast('请选择要查询的日期范围')
				}
			},
			getList() {
				this.$get('index.php?ctl=Index&met=income&typ=json',{
					start_time:this.begin,
					end_time:this.end
				}).then(res => {
					this.list=res.data
				})
			},
		},
		onLoad() {
			if(this.$state.hasLogin){
				uni.getStorage({
					key: this.$md5("storeInfo"),
					success: (res) => {
						this.startMonth=res.data.store_time.slice(0,7)
						this.startDate=res.data.store_time.slice(0,10)
						this.begin=res.data.store_time.slice(0,10)
					}
				})
				this.endMonth=this.changeTime().time.slice(0,7)
				this.endDate=this.changeTime().time.slice(0,10)
				this.end=this.changeTime().time.slice(0,10)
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
		.topBox{
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 40upx 20upx 0;
			font-size: 28upx;
			view{
				display: flex;
				align-items: center;
				border-radius: 8upx;
				background-color: #fff;
				flex:1;
				height: 68upx;
				font-size: 24upx;
				color: #999;
				margin: 0 0 0 30upx;
				text{
					margin: 0 8upx 0 20upx;
				}
				image{
					margin: 0 22upx 0 28upx;
					height: 26upx;
					width: 26upx;
				}
			}
		}
		.main{
			.content{
				display: flex;
				align-items: center;
				justify-content: space-around;
				height: 108upx;
				font-size: 28upx;
				view{
					text-align: center;
					width: 33%;
				}
			}
			.content:last-child{
				background-color: #fff;
			}
		}
		.bottomFixed{
			width:710upx;
			height:76upx;
			background:$mainColor;
			border-radius:43upx;
			position: fixed;
			bottom: 30upx;
			left:50%;
			transform: translateX(-50%);
			color:#fff;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 28upx;
		}
	}
</style>