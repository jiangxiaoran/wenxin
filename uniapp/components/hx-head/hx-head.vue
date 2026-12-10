<template>
	<view class="hx-head">
		<view class="hx-channels" v-if="channels && channels.length">
			<view class="hx-channel" v-for="ch in channels" :key="ch.code" :class="{ on: ch.code === active }" @click="tapChannel(ch)">
				<text class="hx-channel-text">{{ ch.name }}</text>
				<view class="hx-channel-line" v-if="ch.code === active"></view>
			</view>
		</view>
		<view class="hx-crumb" v-if="crumbs && crumbs.length">
			<image class="hx-crumb-pin" src="/static/hometown/crumb-pin.png" mode="aspectFit" />
			<scroll-view scroll-x class="hx-crumb-scroll" :show-scrollbar="false" :scroll-left="9999">
				<view class="hx-crumb-list">
					<block v-for="(c, i) in crumbs" :key="i">
						<text class="hx-crumb-item" :class="{ last: i === crumbs.length - 1 && !tail }" @click="tapCrumb(c, i)">{{ c.name }}</text>
						<text class="hx-crumb-sep" v-if="i < crumbs.length - 1 || tail">&gt;</text>
					</block>
					<text class="hx-crumb-item last" v-if="tail">{{ tail }}</text>
				</view>
			</scroll-view>
			<text class="hx-crumb-extra" v-if="extra">{{ extra }}</text>
		</view>
	</view>
</template>

<script>
	import { openChannel, openCrumb } from '@/common/hometown.js'
	/** 家乡体系页面顶部：5 频道 Tab（等分一行）+ 单行面包屑（超长时横向滑动） */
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
		padding: 0 $hx-gap;
	}

	.hx-channels {
		display: flex;
		justify-content: space-between;
		height: 84rpx;
		padding: 0 6rpx;
	}

	.hx-channel {
		position: relative;
		display: flex;
		align-items: center;
		justify-content: center;
		height: 84rpx;
		font-size: $hx-fs-tab;
		color: #6E736E;
		white-space: nowrap;

		&.on {
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-channel-line {
		position: absolute;
		left: 50%;
		bottom: 6rpx;
		width: 44rpx;
		height: 6rpx;
		margin-left: -22rpx;
		border-radius: 3rpx;
		background: $hx-green-text;
	}

	.hx-crumb {
		display: flex;
		align-items: center;
		height: 56rpx;
		font-size: $hx-fs-crumb;
		color: #5E635E;
	}

	.hx-crumb-pin {
		flex: none;
		width: 30rpx;
		height: 30rpx;
		margin-right: 8rpx;
	}

	.hx-crumb-scroll {
		flex: 1;
		min-width: 0;
		white-space: nowrap;
	}

	.hx-crumb-list {
		display: inline-block;
		white-space: nowrap;
		line-height: 56rpx;
	}

	/* H5 的 text 默认 white-space: pre-line，会把长面包屑折成两行 */
	.hx-crumb-item,
	.hx-crumb-sep {
		white-space: nowrap;
	}

	.hx-crumb-item.last {
		color: $hx-text-1;
	}

	.hx-crumb-sep {
		margin: 0 10rpx;
		color: #9A9F9A;
	}

	.hx-crumb-extra {
		flex: none;
		max-width: 260rpx;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		margin-left: 16rpx;
		color: #8A8F8A;
	}

	/* H5 下隐藏横向滚动条（小程序 show-scrollbar=false 已生效） */
	.hx-crumb-scroll ::-webkit-scrollbar {
		display: none;
		width: 0 !important;
		height: 0 !important;
	}
</style>
