<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="拼团规则"/>
		<!-- #endif -->
		<view class="main">
			<view v-html="document" class="helpContent"/>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				document:''
			}
		},
		methods: {
			getArticle(){
				this.$get('index.php?ctl=Store&met=group&typ=json')
				.then(res => {
					if(res.data.groups){
						if(res.data.groups!==''){
							var document=res.data.groups
							document.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
							if(capture.indexOf('http')==-1){
								document=document.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
							}else{
								document=document.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
							}	
							});
							this.document=document
						}
					}
				})
			}
		},
		onLoad(){
			this.getArticle()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #FFFFFF;
	}
	.container{
		.main{
			box-sizing: border-box;
			padding: 20upx 30upx 40upx;
		}
	}
</style>
