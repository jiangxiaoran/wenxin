<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="提现列表" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" @click="jump('/distribution/withdrawDetail?duw_time='+item.duw_time+'&duw_amount='+item.duw_amount+'&duw_id='+item.duw_id)" v-for="(item,index) in list" :key="index">
				<view class="top">
					<view class="explain">提现</view>
					<view class="money"><text>¥</text>{{item.duw_amount}}</view>
				</view>
				<view class="bottom">
					<view class="time">{{item.duw_time}}</view>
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
				list:[],
				records:1,
				total:1,
				page:1,
				rows:10,
				more:''
			};
		},
		methods: {
			getList() {
				this.more="loading"
				this.$get('index.php?mdu=&ctl=Distribution_User&met=lists2&typ=json',{
					page:this.page,
					rows:this.rows,
					sidx:'duw_id',
					sord:'desc'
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
		padding: 20upx 0 0 0;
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
						font-size: 36upx;
					}
				}
				.bottom{
					margin: 10upx 0 0 0;
					display: flex;
					align-items: center;
					font-size: 24upx;
					color: #999999;
				}
			}
			.content:last-child{
				margin: 0 20upx;
			}

		}
		.emptyBox{
			text-align: center;
			font-size: 24upx;
			image{
				height: 80upx;
				width: 96upx;
				margin: 50% 0 22upx;
			}
		}
	}
</style>
