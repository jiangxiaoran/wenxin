<template>
	<view class="tf">
		<block v-for="(s, i) in steps" :key="s.code">
			<view class="tf-step" :class="{ on: i <= activeIndex && activeIndex > -1, cur: i === activeIndex }">
				<view class="tf-icon"><uni-icons :type="s.icon" size="24" :color="i <= activeIndex && activeIndex > -1 ? '#fff' : '#2F7436'" /></view>
				<text class="tf-name">{{ s.name }}</text>
			</view>
			<text class="tf-arrow" v-if="i < steps.length - 1">→</text>
		</block>
	</view>
</template>

<script>
	const STEPS = [
		{ code: 'PROPOSED', name: '提出议题', icon: 'compose' },
		{ code: 'DISCUSSING', name: '民主协商', icon: 'chatboxes-filled' },
		{ code: 'VOTING', name: '投票表决', icon: 'hand-thumbsup-filled' },
		{ code: 'PUBLISHED', name: '结果公示', icon: 'flag-filled' },
		{ code: 'EXECUTING', name: '执行落实', icon: 'checkbox-filled' }
	]
	const INDEX = { PROPOSED: 0, DISCUSSING: 1, VOTING: 2, COUNTING: 2, PUBLISHED: 3, EXECUTING: 4, ARCHIVED: 4 }

	/** 议事协商 5 步流程；传 stage 时点亮已到达的步骤 */
	export default {
		name: 'hx-topic-flow',
		props: {
			stage: { type: String, default: '' }
		},
		data() {
			return { steps: STEPS }
		},
		computed: {
			activeIndex() {
				return this.stage && INDEX[this.stage] !== undefined ? INDEX[this.stage] : -1
			}
		}
	}
</script>

<style lang="scss">
	.tf {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		padding: 8rpx 0;
	}

	.tf-step {
		display: flex;
		flex-direction: column;
		align-items: center;
		width: 120rpx;
	}

	.tf-icon {
		width: 88rpx;
		height: 88rpx;
		border-radius: 50%;
		background: #E2EDE3;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.tf-step.on .tf-icon {
		background: #3A9450;
	}

	.tf-step.cur .tf-icon {
		box-shadow: 0 0 0 6rpx rgba(58, 148, 80, .2);
	}

	.tf-name {
		margin-top: 12rpx;
		font-size: 24rpx;
		color: #1F1F1F;
		white-space: nowrap;
	}

	.tf-arrow {
		margin-top: 26rpx;
		font-size: 28rpx;
		color: #8A8F89;
	}
</style>
