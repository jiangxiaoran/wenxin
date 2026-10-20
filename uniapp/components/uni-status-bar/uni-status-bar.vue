<template>
	<view :style="{ height: statusBarHeight }" class="uni-status-bar">
		<view :style="{ height: statusBarHeight,backgroundColor:bgColor }" class="uni-status-bar2"></view>
	</view>
</template>

<script>
	var statusBarHeight = uni.getSystemInfoSync().statusBarHeight + 'px'
	export default {
		name: 'UniStatusBar',
		props:{
			bgColor:{
				type: String,
				default: "#ffffff"
			}
		},
		data() {
			return {
				statusBarHeight: statusBarHeight
			}
		}
	}
</script>

<style lang="scss">
	.uni-status-bar {
		width: 750rpx;
		.uni-status-bar2{
			position: fixed;
			top:0;
			width: 750rpx;
			z-index: 400;
		}
	}
</style>