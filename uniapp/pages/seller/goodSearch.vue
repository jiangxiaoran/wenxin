<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<xzw-topSearch word="搜索商品名称" @toSearch="toSearch" outColor="#fff" inColor="#f8f8f8"/>
		<view class="historyBox" v-if="show">
			<view class="title">
				<text>历史搜索</text>
				<uni-icons type="trash" size="14"  @click="$refs.confirmPopup.show()"/>
			</view>
			<view class="words">
				<text v-for="(item,index) in search_history_words" :key="index" @click="jump('/seller/goodList?keyword='+item)" v-if="index<20">{{item.length>20?item.slice(0,20):item}}</text>
			</view>
		</view>
		<xzw-centerPopup ref="confirmPopup" title="确定删除历史记录吗" @confirmClick="confirmClick" />
	</view>
</template>1
<script>
	export default {
		data() {
			return {
				search_history_words: [],
				show:false
			};
		},
		methods: {
			toSearch(keyword){
				if(keyword!==''){
					this.jump('/seller/goodList?keyword='+keyword)
				}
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
					this.search_history_words = res.data.search_history_words
					if(this.search_history_words.length>0&this.$state.hasLogin){
						this.show=true
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.getWords()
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
		padding: 80upx 0 0 0;
		.historyBox {
			margin: 40upx 0 0 0;
			padding: 0 20upx;
			font-size: 24upx;
			.title {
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
				display: flex;
				flex-wrap: wrap;
				padding: 4upx 24upx 0;
				text {
					min-width: 30upx;
					text-align: center;
					margin: 26upx 20upx 0 0;
					height: 60upx;
					line-height: 60upx;
					border-radius: 30upx;
					padding: 0 20upx;
					background-color: #F5F5F5;
				}
			}
		}
	}
</style>
