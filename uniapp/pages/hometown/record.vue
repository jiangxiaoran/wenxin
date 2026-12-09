<template>
	<view class="hx-page">
		<hx-nav title="村史村志" />
		<view class="hx-state">
			<uni-load-more v-if="loading" status="loading" />
			<text v-else class="hx-state-text">{{ error || '本村村志正在编纂中' }}</text>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, contentUrl } from '@/common/hometown.js'

	/** 村史村志入口：取该村「村史村志」栏目最新一篇，转到详情页 */
	export default {
		data() {
			return { loading: true, error: '' }
		},
		onLoad(e) {
			const rid = parseInt((e && e.region_id) || 0) || 0
			hxGet('Content&met=lists', { region_id: rid, column: 'VILLAGE_RECORD', rows: 1 }).then(d => {
				if (d.items && d.items.length) {
					uni.redirectTo({ url: contentUrl(d.items[0].id, '村史村志') })
				} else {
					this.loading = false
				}
			}).catch(err => {
				this.error = (err && err.msg) || '加载失败'
				this.loading = false
			})
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';
</style>
