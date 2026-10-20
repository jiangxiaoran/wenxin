<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<view class="topBox">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24" @click='goback()'/>
			<!-- #endif -->
			<view class="center">
				<image src="/static/icon/search.png" />
				<input type="text" placeholder="搜索动态"  @confirm="goSearch" v-model="keyword" v-if="type==0" maxlength="25"> 
				<input type="text" placeholder="发现新鲜事"  @confirm="goSearch" v-model="keyword" v-if="type==1" maxlength="25">
				<input type="text" placeholder="发现本地新鲜事"  @confirm="goSearch" v-model="keyword" v-if="type==2" maxlength="25">
				<input type="text" placeholder="搜视频   "  @confirm="goSearch" v-model="keyword" v-if="type==3" maxlength="25">
				<input type="text" placeholder="搜索TA的动态"  @confirm="goSearch" v-model="keyword" v-if="type==4" maxlength="25">
			</view>
			<view class="text" @click="goSearch">搜索</view>
		</view>

		<view class="historyBox" v-if="records>0">
			<view class="title">
				<view>历史搜索</view>
				<uni-icons type="trash" size="14" color="#333" @click="clearHistory" />
			</view>
			<view class="content">
				<view class="item" v-for="(item,index) in history" :key="index" @click="goSearch(item,2)">{{item}}</view>
			</view>
		</view>

		<view class="topicBox" v-if="1>2">
			<view class="title">视频热搜</view>
			<view class="item">
				<view class="left">
					<image src="/static/icon/topic.png" />
					<view>健康防疫，我的居家秘籍</view>
				</view>
				<view class="right">100围观</view>
			</view>
		</view>


		<view class="topicBox" v-if="1>2">
			<view class="title">本地话题</view>
			<view class="item">
				<view class="left">
					<image src="/static/icon/topic.png" />
					<view>健康防疫，我的居家秘籍</view>
				</view>
				<view class="right">100围观</view>
			</view>
			<view class="item">
				<view class="left">
					<image src="/static/icon/topic.png" />
					<view>健康防疫，我的居家秘籍</view>
				</view>
				<view class="right">100围观</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				keyword: '',
				history: [],
				type:1,
				records:0
			};
		},
		methods: {
			clearHistory() {
				uni.removeStorage({
					key: this.$md5('keyword')
				})
				this.history=[]
				this.records=0
			},
			goSearch(keyword,type) {
				if(type==2){
					this.keyword=keyword
				}
				if (this.keyword !== '') {
					if (this.history.indexOf(this.keyword) == -1) {
						this.history.unshift(this.keyword);
					}
					if (this.history.length > 12) {
						this.history.pop()
					}
					uni.setStorage({
						key: this.$md5('keyword'),
						data: this.history
					})
					uni.setStorage({
						key: this.$md5('findKeyword'),
						data:{
							keyword: this.keyword,
							current: this.type
						}
					})
					this.reLaunch('/find/find?type='+this.type+'&key='+keyword)
				}
			}
		},
		onLoad(e) {
			// #ifdef H5
			this.wechatShare()
			// #endif
			if(e.type){
				this.type=e.type
			}
			var that = this
			uni.getStorage({
				key: that.$md5('keyword'),
				success: function(res) {
					that.history = res.data
					that.records=that.history.length
				},
				fail: function(res) {
					that.records=0
				}
			})
		}
	}
</script>

<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		padding: 120upx 0 0 0;
		.topBox {
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			left: 0;
			z-index: 100;
			height: 100upx;
			width: 750upx;
			background-color: #fff;
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 0 20upx;
			box-sizing: border-box;
			.center {
				margin: 0 30upx 0 20upx;
				position: relative;
				background-color: #F8F8F8;
				box-shadow: 0 4upx 40upx rgba(0, 0, 0, 0.1);
				border-radius: 32upx;
				display: flex;
				align-items: center;
				flex:1;
				padding: 0 0 0 30upx;
				box-sizing: border-box;
				image {
					height: 36upx;
					width: 36upx;
					margin: 0 10upx 0 0;
				}
				input {
					height: 64upx;
					font-size: 28upx;
				}
			}
			.text{
				font-size: 28upx;
			}
		}
		.historyBox {
			margin: 0 24upx;
			.title {
				font-size: 28upx;
				font-weight: bold;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.uni-icons {
					font-weight: normal;
				}
			}
			.content {
				display: flex;
				flex-wrap: wrap;
				padding: 10upx 0 70upx;
				.item {
					font-size: 24upx;
					min-width: 30upx;
					text-align: center;
					margin: 22upx 24upx 0 0;
					height: 48upx;
					line-height: 48upx;
					border-radius: 20upx;
					padding: 0 22upx;
					background-color: #F8F8F8;
				}
			}
		}
		.topicBox {
			margin: 0 24upx 70upx;
			.title {
				font-size: 28upx;
				font-weight: bold;
				display: flex;
				align-items: center;
			}
			.item {
				display: flex;
				align-items: center;
				justify-content: space-between;
				margin: 40upx 0 0 0;
				.left {
					display: flex;
					align-items: center;
					width: 550upx;
					font-size: 28upx;
					image {
						margin: 0 20upx 0 0;
						height: 40upx;
						width: 40upx;
					}
				}
				.right {
					font-size: 24upx;
					color: #999999;
				}
			}
		}
	}
</style>