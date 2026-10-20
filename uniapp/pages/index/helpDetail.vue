<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  :title="title" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="main">
			<view v-html="list" class="helpContent"/>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:'',
				title:'公告详情'
			};
		},
		methods:{
			getList(article_id) {
				this.$post('index.php?mdu=cms&ctl=Article&met=get&typ=json', {
					article_id: article_id
				}).then(res => {
					var list=res.data.article_content
					this.title=res.data.article_title
					list.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
					if(capture.indexOf('http')==-1){
						list=list.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
					}else{
						list=list.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
					}	
					});
					this.list=list
				})
			}
		},
		onLoad(e) {
			this.ifParam(e)
			if(e.article_id){
				this.title=e.title
				uni.setNavigationBarTitle({
					title:e.title
				});
				this.getList(e.article_id)
			}
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		.main{
			margin:0 20upx;
			padding: 20upx 0;
			font-size: 28upx;
		}
	}
</style>
