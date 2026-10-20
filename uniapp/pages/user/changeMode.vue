<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="选择修改密码方式"/>
		<!-- #endif -->
		<view class="content">
			<image src="/static/icon/password.png"/>
			<view @click="jump('/user/changePassword?status=0&type='+type)">{{type==1?'原登录密码修改':'原支付密码修改'}}</view>
		</view>
		<view class="content phone">
			<image src="/static/icon/phone.png"/>
			<view @click="jump('/user/verifyPhone?type='+type)">手机验证修改</view>
		</view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				type: 0
			};
		},
		onLoad(e) {
			this.type=e.type
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>
<style lang="scss">
	.container {
		.content {
			margin: 20upx 20upx 0 20upx;
			background-color: #fff;
			border-radius: 40upx;
			text-align: center;
			height: 324upx;
			image {
				width: 68upx;
				height: 76upx;
				margin: 80upx 0 28upx;
			}
			view {
				margin: 0 auto;
				width: 210upx;
				height: 50upx;
				text-align: center;
				line-height: 50upx;
				border-radius: 25upx;
				background-color: $mainColor;
				font-size: 24upx;
				color: #fff;
			}
		}
		.phone{
			image {
				height: 88upx;
			}
			view{
				width: 194upx;
			}
		}
	}
</style>
