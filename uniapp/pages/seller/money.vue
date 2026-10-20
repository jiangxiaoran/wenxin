<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="账户余额"   backgroundColor="#f8f8f8" :default="false"  @clickLeft="jump('/seller/seller')"/>
		<!-- #endif -->
		<view class="topBox">
			<image src="/static/icon/background.png" class="background"/>
			<view class="title">余额</view>
			<view class="price"><text>¥</text>{{money||0}}</view>
			<view class="button" @click="jump('/property/withdraw')">提现</view>
		</view>
		<xzw-tab v-model="current" :tabs="items" @change="change" bgColor="#f8f8f8"  lineColor="#FFAA00" activeFontSize="30rpx" fontSize="30rpx" activeColor="#FFAA00"/>
		<view class="main">
			<view  class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<view class="explain">{{item.record_title}}</view>
					<view class="time">{{item.record_date}}</view>
				</view>
				<view :class="item.trade_type_id!==1205?'out':'out in'"> <text v-if="item.trade_type_id==1205">+</text>{{item.record_money}}</view>
			</view>
			<!-- 加载 -->
			<uni-load-more :status="more" v-if="records>0"/>
			<view v-if="records==0" class="empty">
				<image src="/static/icon/yue3.png">
				<view>还没有任何记录</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current: 0,
				items: ['全部', '收入', '支出'],
				money: 0,
				list:[],
				page:1,
				total:1,
				records:1,
				change_type:5,//5全部3收入4支出
				more:''
			}
		},
		methods: {
			change(e) {
				this.current = e
				this.page=1
				this.list=[]
				if(this.current==0){
					this.change_type=5
				}else if(this.current==1){
					this.change_type=3
				}else{
					this.change_type=4
				}
				this.getList()
			},
			getList() {
				this.more="loading"
				this.$post('account.php?mdu=pay&ctl=Index&met=consumeRecord&typ=json',{
					change_type:this.change_type,
					page:this.page
				}).then(res => {
					this.list=this.list.concat(res.data.items)
					this.records=res.data.records
					this.total=res.data.total
					if (this.page == this.total) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getSeller() {
				this.$get('index.php?ctl=Index&met=store_info&typ=json')
				.then(res => {
					this.money=res.data.user_money
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.getSeller()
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
	.container {
		padding: 30upx 0 20upx;
		.topBox {
			border-radius: 10upx;
			margin: 0 20upx;
			height: 376upx;
			text-align: center;
			color: #fff;
			position: relative;
			.background{
				width: 710upx;
				height: 376upx;
				position: absolute;
				left: 0;
				top: 0;
				z-index: -1;
			}
			.title {
				font-size: 32upx;
				padding: 70upx 0 0 0;
			}
			.price {
				margin: 20upx 0 52upx 0;
				font-size: 54upx;
				font-weight: bold;
				text {
					font-size: 28upx;
					font-family: none;
				}
			}
			.button {
				background-color: #fff;
				color: #FFAA00;
				font-size: 28upx;
				width: 622upx;
				height: 60upx;
				border-radius: 43upx;
				line-height: 60upx;
				margin:0 auto;
			}
		}
		.tabLine {
			position: sticky;
			background-color: #F8F8F8;
			z-index: 10;
			/* #ifdef H5 */
			top:80upx;
			/* #endif */
			/* #ifdef APP-PLUS */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.main {
			.content {
				margin: 0 20upx 20upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				display: flex;
				justify-content: space-between;
				.left {
					margin: 5upx 60upx 0 0;
					.explain {
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.time {
						font-size: 24upx;
						color: #999999;
						margin: 10upx 0 0 0;

					}
				}
				.out {
					font-size: 32upx;
					font-weight: bold;
				}
				.in{
					color: #FFAA00;
				}
			}
			.empty{
				margin: 200upx 0 0 0;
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
	}
</style>
