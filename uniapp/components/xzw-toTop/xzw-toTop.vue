<template>
	<view class="xzw-toTop"  @click="toTop">
		<view><uni-icons type="arrowup" color="#fff"/></view>
		<view>TOP</view>
	</view>
</template>

<script>
	export default {
		methods:{
			toTop(){
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 100
				})
			}
		}
	}
</script>

<style lang="scss">
	.xzw-toTop {
		position: fixed;
		z-index: 10;
		transition: all 0.4s;
		left: 630upx;
		right: 0;
		margin: 0 auto;
		/* #ifndef H5 */
		bottom: 130upx;
		/* #endif */
		/* #ifdef H5 */
		bottom: 140upx;
		/* #endif */
		margin-bottom: env(safe-area-inset-bottom);
		width: 72upx;
		height: 72upx;
		border-radius: 50%;
		background-color: rgba(0,0,0,.5);
		padding: 8upx 0 0 0;
		box-sizing: border-box;
		view {
			color: #fff;
			text-align: center;
			line-height: 25upx;
			font-size: 20upx;
			font-weight: bold;
		}
	}
</style>
