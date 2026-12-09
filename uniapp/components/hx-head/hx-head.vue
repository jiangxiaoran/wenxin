<template>
	<view class="hx-head">
		<scroll-view scroll-x class="hx-channels" v-if="channels && channels.length">
			<view class="hx-channel" v-for="ch in channels" :key="ch.code" :class="{ on: ch.code === active }" @click="tapChannel(ch)">
				<text>{{ ch.name }}</text>
				<view class="hx-channel-line" v-if="ch.code === active"></view>
			</view>
		</scroll-view>
		<view class="hx-crumb" v-if="crumbs && crumbs.length">
			<uni-icons type="location" size="14" color="#999" />
			<view class="hx-crumb-list">
				<block v-for="(c, i) in crumbs" :key="i">
					<text class="hx-crumb-item" :class="{ last: i === crumbs.length - 1 && !tail }" @click="tapCrumb(c, i)">{{ c.name }}</text>
					<text class="hx-crumb-sep" v-if="i < crumbs.length - 1 || tail">&gt;</text>
				</block>
				<text class="hx-crumb-item last" v-if="tail">{{ tail }}</text>
			</view>
			<text class="hx-crumb-extra" v-if="extra">{{ extra }}</text>
		</view>
	</view>
</template>

<script>
	import { openChannel, openCrumb } from '@/common/hometown.js'
	/** 家乡体系页面顶部：5 频道 Tab + 面包屑 */
	export default {
		name: 'hx-head',
		props: {
			channels: { type: Array, default: () => [] },
			active: { type: String, default: 'HOME' },
			crumbs: { type: Array, default: () => [] },
			tail: { type: String, default: '' },
			extra: { type: String, default: '' }
		},
		methods: {
			tapChannel(ch) {
				openChannel(ch)
			},
			tapCrumb(c, i) {
				if (i === this.crumbs.length - 1 && !this.tail) return
				openCrumb(c)
			}
		}
	}
</script>

<style lang="scss">
	.hx-head {
		background: #fff;
	}

	.hx-channels {
		white-space: nowrap;
		height: 72rpx;
		padding: 0 4rpx;
		box-sizing: border-box;
		border-bottom: 1rpx solid #eee;
	}

	.hx-channel {
		position: relative;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		height: 72rpx;
		padding: 0 20rpx;
		font-size: $hx-fs-tab;
		color: $hx-text-1;

		&.on {
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-channel-line {
		position: absolute;
		left: 50%;
		bottom: 4rpx;
		width: 56rpx;
		height: 6rpx;
		margin-left: -28rpx;
		border-radius: 3rpx;
		background: $hx-green-text;
	}

	.hx-crumb {
		display: flex;
		align-items: flex-start;
		padding: 12rpx $hx-gap;
		background: $hx-page-bg;
		font-size: 26rpx;
		color: $hx-text-2;
		line-height: 40rpx;
	}

	.hx-crumb-list {
		flex: 1;
		min-width: 0;
		margin-left: 8rpx;
	}

	.hx-crumb-item {
		white-space: nowrap;
	}

	.hx-crumb-item.last {
		color: $hx-text-1;
	}

	.hx-crumb-sep {
		margin: 0 8rpx;
		color: #bbb;
	}

	.hx-crumb-extra {
		flex: none;
		max-width: 220rpx;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		margin-left: 12rpx;
		color: $hx-text-3;
		font-size: $hx-fs-caption;
	}
</style>
