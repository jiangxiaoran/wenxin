<template>
	<image v-if="src && !failed" class="hx-img" :class="{ round }" :src="src" :mode="mode" :lazy-load="true"
		:style="boxStyle" @error="failed = true" />
	<view v-else class="hx-img hx-img-ph" :class="{ round }" :style="boxStyle">
		<text class="hx-img-ph-text" :style="{ fontSize: phSize }">{{ phText }}</text>
	</view>
</template>

<script>
	/** 图片：未上传或加载失败时显示绿色占位（首批内容图片待替换为授权素材） */
	export default {
		name: 'hx-img',
		props: {
			src: { type: String, default: '' },
			width: { type: String, default: '100%' },
			height: { type: String, default: '200rpx' },
			radius: { type: String, default: '16rpx' },
			round: { type: Boolean, default: false },
			mode: { type: String, default: 'aspectFill' },
			text: { type: String, default: '' }
		},
		data() {
			return { failed: false }
		},
		watch: {
			src() {
				this.failed = false
			}
		},
		computed: {
			boxStyle() {
				return 'width:' + this.width + ';height:' + this.height + ';border-radius:' + (this.round ? '50%' : this.radius)
			},
			phText() {
				const t = (this.text || '').replace(/[·\s]/g, '')
				return this.round ? t.slice(0, 1) : t.slice(0, 6)
			},
			phSize() {
				return this.round ? '40rpx' : '26rpx'
			}
		}
	}
</script>

<style lang="scss">
	.hx-img {
		display: block;
		overflow: hidden;
		flex: none;
	}

	.hx-img-ph {
		display: flex;
		align-items: center;
		justify-content: center;
		background: linear-gradient(135deg, #DCEBDD 0%, #C4DEC8 100%);
	}

	.hx-img-ph-text {
		color: $hx-green-text;
		opacity: .75;
		letter-spacing: 4rpx;
		padding: 0 8rpx;
		text-align: center;
	}
</style>
