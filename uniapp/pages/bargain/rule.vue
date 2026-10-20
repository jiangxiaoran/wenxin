<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="砍价规则"/>
		<!-- #endif -->
		<view v-html="list" class="main helpContent"></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:''
			}
		},
		methods:{
			getList() {
				this.$post('index.php?ctl=Index&met=cutRule&typ=json')
				.then(res => {
					this.list=res.data.cutprice_rules
				})
			}
		},
		onLoad() {
			this.getList()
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
			padding: 20upx;
		}
	}
</style>
