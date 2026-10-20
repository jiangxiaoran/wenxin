<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="新增关注" border/>
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="left">
					<image :src="toImgSize(item.user_avatar)" class="avatar" @click="jump('/find/person?user_id='+item.user_id)" mode="aspectFill"/>
					<view class="name">{{item.user_nickname}}</view>
					<view class="text">关注了你</view>
				</view>
				<view class="time">{{item.follow_time}}</view>
			</view>
			<uni-load-more :status="more" v-if="records>0" />
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/message4.png"/>
			<view>还没有消息哦~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				records: 1,
				page: 1,
				total: 1,
				list: [],
				more: 'more'
			};
		},
		methods: {
			getList() {
				this.more = 'loading'
				this.$get('index.php?mdu=moments&ctl=Message&met=follow&typ=json', {
					page: this.page,
					rows: 10
				}).then(res => {
					if (res.data.items == null) {
						this.records = 0
					} else {
						this.records = res.data.items.length
					}
					this.total = res.data.total
					this.list = this.list.concat(res.data.items)
					if (this.page == this.total) {
						this.more = "noMore"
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
	page {
		background-color: #fff;
	}
	.container {
		padding: 10upx 0 0 0;
		.main {
			.content {
				margin: 0 20upx;
				border-bottom: 1upx solid #ddd;
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 146upx;
				color: #999999;
				font-size: 26upx;
				.left {
					height: 146upx;
					width: 550upx;
					display: flex;
					align-items: center;
					image {
						width: 80upx;
						height: 80upx;
						border-radius: 50%;
						margin: auto 40upx auto 20upx;
					}
					.name {
						color: #333333;
					   margin:0 20upx 0 0;
					}
				}
			}
		}
		.empty{
			text-align: center;
			color: #999999;
			font-size: 30upx;
			image{
				width: 230upx;
				height: 230upx;
				margin: 40% 0 20upx;
			}
		}
	}
</style>
