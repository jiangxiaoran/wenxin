<template>
	<view class="container">
		<view class="topBox">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24"  class="back" @click="goUrl()"/>
			<!-- #endif -->
			<view class="center">
				<view class="left" @click="open=!open">
					<text>{{searchType==1?'商品':'店铺'}}</text>
					<uni-icons type="arrowdown" size="10" color="#333"></uni-icons>
				</view>
				<input type="text" :placeholder="default_search_words" maxlength="20" v-model="keyword" @confirm="goSearch">
				<view class="xzwBtn" @click="goSearch">搜索</view>
			</view>
		</view>
		<view class="historyBox" v-if="search_history_words.length>0&hasLogin">
			<view class="title">
				<text>历史搜索</text>
				<uni-icons type="trash" size="14" color="#333" @click="clearHistory"/>
			</view>
			<view class="words">
				<text v-for="(item,index) in search_history_words" :key="index" @click="tap(item)">{{item.length>20?item.slice(0,20):item}}</text>
			</view>
		</view>
		<view class="hotBox">
			<view class="title">热门搜索</view>
			<view class="words">
				<text v-for="(item,index) in search_hot_words" :key="index" @click="tap(item)">{{item}}</text>
			</view>
		</view>
		<view class="popup" v-if="open">
			<image src="/static/icon/popup.png" class="background"/>
			<view @click="changeType(1)"><image src="/static/icon/good.png"/><text>商品</text></view>
			<view @click="changeType(2)"><image src="/static/icon/shop2.png"/><text>店铺</text></view>
		</view>
		<view class="mask" v-show="open" @click="open=!open"></view>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>
<script>
	export default {
		data() {
			return {
				searchType: 1,
				open: false,
				search_hot_words: [],
				search_history_words: [],
				keyword: '',
				title:'',
				type:'',
				hasLogin:true,
				default_search_words:''
			};
		},
		methods: {
			goUrl(){
				if(this.type!==''){
					this.reLaunch('/goods/cate')
				}else{
					this.reLaunch('/index/index')
				}
			},
			goSearch(){
				if(this.searchType==1){
					this.jump('/goods/searchList?keyword='+this.keyword)
				}else{
					this.jump('/store/storeSearch?keyword='+this.keyword)
				}
			},
			tap(e){
				this.jump('/goods/searchList?keyword='+e)
			},
			clearHistory(){
				this.$refs.confirmPopup.show()
				this.title = "确定删除历史记录吗?"
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				this.$get('index.php?ctl=Index&met=delSearchHistory&typ=json')
					.then(res => {
						if(res.status==200){
							this.toast('删除成功')
							this.getWords()
						}else{
							this.toast(res.msg)
						}
					})
			},
			getWords() {
				this.$get('index.php?ctl=Index&met=getSearchInfo&typ=json')
					.then(res => {
						this.default_search_words=res.data.suggest_search_words.default_search_label.toString()
						this.keyword=this.default_search_words
						this.search_hot_words = res.data.search_hot_words
						this.search_history_words = res.data.search_history_words.slice(0,10);
					})
			},
			changeType(index) {
				this.searchType = index
				this.open = false
			}
		},
		onLoad(e) {
			if(e.type){
				this.type=e.type
			}
			this.hasLogin=this.$state.hasLogin
			this.getWords()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		padding: 80upx 0 0 0;
		.popup {
			position: absolute;
			z-index: 200;
			top: 90upx;
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			left: 30upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			left: 10upx;
			/* #endif */
			width: 238upx;
			height: 252upx;
			text-align: center;
			.background{
				width: 238upx;
				height: 252upx;
				position: absolute;
				left: 0;
				z-index: -1;
			}
			view {
				margin: 30upx 0 0 0;
				text {
					display: inline-block;
					color: #fff;
					font-size: 32upx;
				}
				image {
					width: 33upx;
					height: 33upx;
					margin: 30upx 25upx 0 0;
					vertical-align: -5upx;
				}
			}
		}
		.mask{
			position: fixed;
			left: 0;
			top:0;
			width: 100%;
			bottom: 0;
			z-index: 150;
		}
		.topBox {
			position: fixed;
			/* #ifdef APP-PLUS */
			padding-top: var(--status-bar-height);
			/* #endif */
			left: 0;
			right: 0;
			top:0;
			margin: 0 auto;
			z-index: 100;
			height: 100upx;
			width: 750upx;
			background-color: #fff;
			display: flex;
			justify-content: space-between;
			align-items: center;
			.uni-icons{
				margin: 0 0 0 10upx;
			}
			.center {
				display: flex;
				align-items: center;
				/* #ifdef MP-WEIXIN */
				margin: 0 20upx 0 20upx;
				/* #endif */
				/* #ifndef MP-WEIXIN */
				margin: 0 20upx 0 10upx;
				/* #endif */
				flex:1;
				background-color: #F8F8F8;
				border-radius: 34upx;
				position: relative;
				height: 68upx;
				
				.left {
					position: absolute;
					font-size: 24upx;
					margin: 0 0 0  30upx;
					.uni-icons {
						margin: 10upx 15upx 0 5upx;
					}
				}
				input {
					width: 500upx;
					height: 64upx;
					padding: 0 0 0 110upx;
					box-sizing: border-box;
					font-size: 24upx;
				}
				.xzwBtn {
					font-size: 24upx;
					background-color: $lightColor;
					color: #fff;
					position: absolute;
					top:50%;
					right:6upx;
					transform: translateY(-50%);
					width: 120upx;
					height: 60upx;
					color: #fff;
					font-size: 24upx;
					border-radius: 30upx;
				}
			}
		}
		.historyBox {
			margin: 40upx 0 0 0;
			padding: 0 30upx;
			.title {
				font-size: 28upx;
				position: relative;
				text{
					font-weight: bold;
				}
				.uni-icons {
					font-weight: normal;
					position: absolute;
					right: 10upx;
					top: 6upx;
				}
			}
			.words {
				font-size: 24upx;
				display: flex;
				flex-wrap: wrap;
				padding: 4upx 10upx 0;
				text {
					min-width: 30upx;
					text-align: center;
					margin: 26upx 20upx 0 0;
					height: 60upx;
					line-height: 60upx;
					border-radius: 30upx;
					padding: 0 20upx;
					background-color: #F5F5F5;
					min-width: 40upx;
				}
			}
		}
		
		.hotBox {
			padding: 0 30upx;
			margin: 40upx 0 0 0;
			.title {
				font-size: 28upx;
				font-weight: bold;
			}
			.words {
				font-size: 26upx;
				display: flex;
				flex-wrap: wrap;
				padding: 0 20upx;
				text {
					width: 49%;
					color: #999999;
					margin: 40upx 0 0 0;
					display: -webkit-box;
					-webkit-box-orient: vertical;
					-webkit-line-clamp: 1;
					overflow: hidden;
				}
			}
		}
	}
</style>
