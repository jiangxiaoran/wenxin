<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="积分明细"  backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="topBox">
			<image :src="background2" class="background"/>
			<view class="title">我的积分</view>
			<view class="bottom">{{user_points}}</view>
		</view>
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="topLine">
					<view class="explain">{{item.points_type_desc}}</view>
					<view :class="item.points_kind_id==1?'income':'expend'">{{item.points_log_points}}</view>
				</view>
				<view class="bottomLine">
					<view class="time">{{item.points_log_time}}</view>
					<view class="desc">{{item.points_log_desc}}</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/yue3.png">
			<view>暂无记录</view>
		</view>
		<uni-load-more :status="more" v-if="show"/>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup"/>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_points: 0,
				list: [],
				records:1,
				page:1,
				rows:10,
				more:'',
				show:false,
				background2:''
			}
		},
		methods: {
			getList() {
				this.show=true
				this.more="loading"
				this.$get('index.php?ctl=User_Resource&met=pointsHistory&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					this.user_points = res.data.user_points
					this.list = this.list.concat(res.data.items)
					this.records=res.data.records
					this.total=res.data.total
					if(this.page==this.total){
						this.show=false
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
				this.background2=this.staticPath+'/static/icon/background2.png'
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
		padding: 10upx 0 0 0;
		.topBox {
			border-radius: 10upx;
			margin: 0 20upx;
			height: 242upx;
			color: #fff;
			padding: 64upx 0 0 98upx;
			box-sizing: border-box;
			position: relative;
			.background{
				width: 710upx;
				height: 242upx;
				position: absolute;
				left: 0;
				top: 0;
				z-index: -1;
			}
			.title {
				font-size: 32upx;
			}
			.bottom {
				font-size: 54upx;
				font-weight: bold;
				margin: 20upx 0 0 0;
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
				.topLine {
					display: flex;
					align-items: center;
					justify-content: space-between;
					.explain {
						font-size: 28upx;
					}
					.income {
						font-size: 36upx;
						font-weight: bold;
						color:#FFAA00;
					}
					.expend{
						font-size: 36upx;
						font-weight: bold;
					}

				}
				.bottomLine {
					margin: 5upx 0 0 0;
					display: flex;
					align-items: center;
					justify-content: space-between;
					color: #999999;
					font-size: 24upx;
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
