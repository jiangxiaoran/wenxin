<template>
	<view class="hx-nav-wrap">
		<view class="hx-nav" :style="{ paddingTop: statusBar + 'px' }">
			<view class="hx-nav-bar" :style="{ height: barHeight + 'px', paddingRight: capsuleSpace + 'px' }">
				<view class="hx-nav-left" @click="goBack" v-if="showBack">
					<uni-icons type="back" size="22" color="#fff" />
				</view>
				<view class="hx-nav-left" @click="$emit('left')" v-if="leftText">
					<uni-icons type="location-filled" size="16" color="#fff" />
					<text class="hx-nav-left-text">{{ leftText }}</text>
					<uni-icons type="arrowdown" size="12" color="#fff" />
				</view>
				<view class="hx-nav-title" :style="{ left: capsuleSpace + 'px', right: capsuleSpace + 'px' }">{{ title }}</view>
			</view>
		</view>
		<view :style="{ height: (statusBar + barHeight) + 'px' }"></view>
	</view>
</template>

<script>
	import { captureShare } from '@/common/hometown.js'

	/** 家乡模块绿色渐变导航栏（页面需 navigationStyle: custom）；顺带记下分享链接里的分享人 */
	export default {
		name: 'hx-nav',
		props: {
			title: { type: String, default: '' },
			back: { type: Boolean, default: true },
			leftText: { type: String, default: '' },
			// 页面栈只剩本页时（分享直达等）返回到哪：二级页回家乡首页，家乡首页回商城首页
			backUrl: { type: String, default: '/pages/index/hometown' }
		},
		data() {
			return { statusBar: 0, barHeight: 44, capsuleSpace: 12, canBack: false }
		},
		computed: {
			showBack() {
				return this.back
			}
		},
		created() {
			const pages = getCurrentPages()
			const cur = pages[pages.length - 1]
			if (cur) captureShare(cur.options || (cur.$page && cur.$page.options) || {})
			const sys = uni.getSystemInfoSync()
			this.statusBar = sys.statusBarHeight || 0
			// #ifdef MP-WEIXIN
			try {
				const m = uni.getMenuButtonBoundingClientRect()
				if (m && m.height) {
					this.barHeight = (m.top - this.statusBar) * 2 + m.height
					this.capsuleSpace = sys.windowWidth - m.left + 8
				}
			} catch (e) {}
			// #endif
		},
		methods: {
			goBack() {
				if (getCurrentPages().length > 1) {
					uni.navigateBack()
				} else {
					const url = this.backUrl
					uni.switchTab({ url, fail: () => uni.reLaunch({ url }) })
				}
			}
		}
	}
</script>

<style lang="scss">
	.hx-nav {
		position: fixed;
		left: 0;
		right: 0;
		top: 0;
		z-index: 99;
		background: linear-gradient(180deg, $hx-nav-start 0%, $hx-nav-end 100%);
	}

	.hx-nav-bar {
		position: relative;
		display: flex;
		align-items: center;
		box-sizing: border-box;
		padding-left: 12px;
	}

	.hx-nav-left {
		position: relative;
		z-index: 2;
		display: flex;
		align-items: center;
		height: 100%;
		padding-right: 16rpx;
	}

	.hx-nav-left-text {
		color: #fff;
		font-size: $hx-fs-caption;
		margin: 0 4rpx 0 6rpx;
		max-width: 160rpx;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.hx-nav-title {
		position: absolute;
		top: 0;
		bottom: 0;
		display: flex;
		align-items: center;
		justify-content: center;
		color: #fff;
		font-size: $hx-fs-h1;
		font-weight: bold;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
</style>
