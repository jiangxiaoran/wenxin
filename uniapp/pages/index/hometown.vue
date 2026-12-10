<template>
	<view>
		<hx-region-page v-if="ready" ref="page" :region-id="regionId" is-tab :home-name="homeName" @loaded="onLoaded" />
	</view>
</template>

<script>
	import { hxGet, localHome, sharePath, captureShare } from '@/common/hometown.js'

	// 旧入口参数（邀请、物业渠道、小程序码等）仍由商城首页处理
	const LEGACY_KEYS = ['invite', 'channel_code', 'share', 'scene', 'mobile', 'q']

	/** 底部 Tab「家乡」：按「我的家乡」落到镇街或村首页 */
	export default {
		data() {
			return { ready: false, regionId: 0, homeName: '', page: null }
		},
		onLoad(e) {
			e = e || {}
			captureShare(e)
			const legacy = LEGACY_KEYS.filter(k => e[k] !== undefined && e[k] !== '')
			if (legacy.length) {
				const qs = Object.keys(e).map(k => k + '=' + e[k]).join('&')
				uni.reLaunch({ url: '/pages/index/index?' + qs })
				return
			}
			if (e.region_id) {
				this.regionId = parseInt(e.region_id) || 0
				this.ready = true
			} else {
				this.resolveHome()
			}
			// #ifdef MP-WEIXIN
			uni.loadSubPackage && uni.loadSubPackage({ root: 'pages/hometown' })
			// #endif
		},
		onShow() {
			// 在区域选择页改了「我的家乡」后回到本页刷新
			const changed = uni.getStorageSync('hx_home_changed')
			if (changed) {
				uni.removeStorageSync('hx_home_changed')
				this.resolveHome()
			}
		},
		onPullDownRefresh() {
			const p = this.$refs.page ? this.$refs.page.load() : Promise.resolve()
			p.finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			const s = (this.page && this.page.share) || {}
			return { title: s.title || '我的家乡', path: sharePath(s.path || '/pages/index/hometown'), imageUrl: s.image || '' }
		},
		// #ifdef MP-WEIXIN
		onShareTimeline() {
			const s = (this.page && this.page.share) || {}
			return { title: s.title || '我的家乡', query: this.page ? 'region_id=' + this.page.region.id : '' }
		},
		// #endif
		methods: {
			resolveHome() {
				hxGet('Region&met=myHome').then(d => {
					let id = 0
					if (d.home && d.home.id) {
						id = d.home.id
					} else if (!d.logged_in && localHome() > 0) {
						id = localHome()
					} else if (d['default']) {
						id = d['default'].id
					}
					this.regionId = id
				}).catch(() => {
					this.regionId = localHome()
				}).finally(() => {
					this.ready = true
				})
			},
			onLoaded(d) {
				this.page = d
				this.homeName = d.region.short_name || d.region.name
			}
		}
	}
</script>
