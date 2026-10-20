<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title=""  backgroundColor="transparent" color="#fff" :default="false" @clickLeft="jump('/seller/seller')"/>
		<!-- #endif -->
		<image :src="background8" class="bg"/>
		<view class="main">
			<view class="content" @click="jump('/seller/storeList')">
				<view><image src="/static/icon/store2.png" mode="aspectFit"/>找店铺</view>
				<image src="/static/icon/forward4.png" mode="aspectFit"/>
			</view>
			<view class="content" @click="jump('/seller/goodList')">
				<view><image src="/static/icon/good8.png" mode="aspectFit"/>找商品</view>
				<image src="/static/icon/forward4.png" mode="aspectFit"/>
			</view>
			<view class="content" @click="jump('/seller/already')">
				<view><image src="/static/icon/right5.png" mode="aspectFit"/>已分销</view>
				<image src="/static/icon/forward4.png" mode="aspectFit"/>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				background8:''
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.background8=this.staticPath+'/static/icon/background8.png'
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
		.bg{
			position: fixed;
			top:0;
			width: 100%;
			height: 100%;
			left: 0;
			z-index: -1;
		}
		.main{
			width: 100%;
			position: fixed;
			bottom: 0;
			height: 782upx;
			background-color: rgba(248,209,165,0.8);
			border-radius: 40upx 40upx 0 0;
			.content{
				font-size: 38upx;
				margin: 0 auto 38upx;
				border-radius: 20upx;
				width: 640upx;
				height: 182upx;
				background-color: #fff;
				display: flex;
				align-items: center;
				justify-content: space-between;
				image{
					margin: 0 48upx 0 64upx;
					height: 64upx;
					width: 64upx;
				}
				view{
					display: flex;
					align-items: center;
				}
			}
			.content:first-child{
				margin: 82upx auto 38upx;
			}
		}
	}
</style>