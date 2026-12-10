<template>
	<view>
		<hx-region-page ref="page" :region-id="regionId" @loaded="page = $event" />
	</view>
</template>

<script>
	import { sharePath } from '@/common/hometown.js'
	/** 镇街 / 村首页（非 Tab，从下辖村庄、搜索、面包屑进入） */
	export default {
		data() {
			return { regionId: '', page: null }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
		},
		onPullDownRefresh() {
			const p = this.$refs.page ? this.$refs.page.load() : Promise.resolve()
			p.finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			const s = (this.page && this.page.share) || {}
			return { title: s.title || '我的家乡', path: sharePath(s.path || '/pages/index/hometown'), imageUrl: s.image || '' }
		}
	}
</script>
