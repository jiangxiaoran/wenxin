<template>
	<view class="hx-title" :class="{ small: small }" v-if="title">
		<image v-if="iconSrc" class="hx-title-icon" :src="iconSrc" mode="aspectFit" />
		<text class="hx-title-text">{{ title }}</text>
		<view class="hx-title-right">
			<slot>
				<view class="hx-title-more" v-if="more" @click="$emit('more')">
					<text>{{ more }}</text>
					<image class="hx-title-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
				</view>
			</slot>
		</view>
	</view>
</template>

<script>
	/**
	 * 区块标题：可选图标 + 标题 + 右侧「更多」或自定义插槽
	 * icon 传短名（scroll / person / temple / knot / clock / book / photo / sprout / leaf）或完整图片地址
	 */
	export default {
		name: 'hx-title',
		props: {
			title: { type: String, default: '' },
			more: { type: String, default: '' },
			icon: { type: String, default: '' },
			small: { type: Boolean, default: false }
		},
		computed: {
			iconSrc() {
				const i = this.icon
				if (!i) return ''
				return i.indexOf('/') > -1 ? i : '/static/hometown/sec-' + i + '.png'
			}
		}
	}
</script>

<style lang="scss">
	.hx-title {
		display: flex;
		align-items: center;
		min-height: 56rpx;
		margin-bottom: 16rpx;

		&.small .hx-title-text {
			font-size: $hx-fs-h3;
		}
	}

	.hx-title-icon {
		flex: none;
		width: 44rpx;
		height: 44rpx;
		margin-right: 12rpx;
	}

	.hx-title-text {
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
		letter-spacing: 1rpx;
	}

	.hx-title-right {
		margin-left: auto;
	}

	.hx-title-more {
		display: flex;
		align-items: center;
		font-size: $hx-fs-caption;
		color: #8A8F8A;
	}

	.hx-title-arrow {
		width: 24rpx;
		height: 24rpx;
		margin-left: 4rpx;
	}
</style>
