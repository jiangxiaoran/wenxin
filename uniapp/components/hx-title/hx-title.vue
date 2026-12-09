<template>
	<view class="hx-title" v-if="title">
		<view class="hx-title-mark"></view>
		<text class="hx-title-text">{{ title }}</text>
		<view class="hx-title-right">
			<slot>
				<view class="hx-title-more" v-if="more" @click="$emit('more')">
					<text>{{ more }}</text>
					<uni-icons type="arrowright" size="12" color="#999" />
				</view>
			</slot>
		</view>
	</view>
</template>

<script>
	/** 区块标题：图标位 + H2 + 右侧「更多」或自定义插槽 */
	export default {
		name: 'hx-title',
		props: {
			title: { type: String, default: '' },
			more: { type: String, default: '' }
		}
	}
</script>

<style lang="scss">
	.hx-title {
		display: flex;
		align-items: center;
		margin-bottom: 20rpx;
	}

	.hx-title-mark {
		width: 8rpx;
		height: 32rpx;
		border-radius: 4rpx;
		margin-right: 12rpx;
		background: linear-gradient(180deg, $hx-nav-start, $hx-green-text);
	}

	.hx-title-text {
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
	}

	.hx-title-right {
		margin-left: auto;
	}

	.hx-title-more {
		display: flex;
		align-items: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
