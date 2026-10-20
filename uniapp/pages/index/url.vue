<template>
	<view class="container">
		<web-view  :src="url"/>
	</view>
</template>

<script>
	//外网内置页面
	export default {
		data() {
			return {
				url:''
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.url=e.url
			if(e.name){
				uni.setNavigationBarTitle({
					title:e.name
				});
			}
		}
	}
</script>
