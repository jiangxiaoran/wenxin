<template>
	<view class="hx-page">
		<hx-nav :title="title" />
		<view class="hx-soon">
			<view class="hx-soon-icon"><image class="hx-soon-img" src="/static/hometown/sec-sprout.png" mode="aspectFit" /></view>
			<text class="hx-soon-title">{{ title }}正在建设中</text>
			<text class="hx-soon-text">我们正在和镇村一起整理内容，敬请期待</text>
			<view class="hx-btn-line" @click="back">返回</view>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { goHometown } from '@/common/hometown.js'
	/** 建设中占位页（P0 未开放的入口） */
	export default {
		data() {
			return { title: '功能' }
		},
		onLoad(e) {
			if (e && e.title) this.title = decodeURIComponent(e.title)
		},
		methods: {
			back() {
				if (getCurrentPages().length > 1) uni.navigateBack()
				else goHometown()
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-soon {
		padding: 180rpx 60rpx;
		text-align: center;
	}

	.hx-soon-icon {
		width: 160rpx;
		height: 160rpx;
		margin: 0 auto 40rpx;
		border-radius: 50%;
		background: $hx-green-tag-bg;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.hx-soon-img {
		width: 88rpx;
		height: 88rpx;
	}

	.hx-soon-title {
		display: block;
		font-size: $hx-fs-h2;
		font-weight: bold;
	}

	.hx-soon-text {
		display: block;
		margin: 16rpx 0 60rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}
</style>
