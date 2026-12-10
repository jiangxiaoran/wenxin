<template>
	<view class="hx-page">
		<hx-nav title="兑换商城积分" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="ce-head">
					<view class="ce-col">
						<text class="ce-num">{{ d.balance }}</text>
						<text class="ce-label">{{ d.region.name }}文明积分</text>
					</view>
					<text class="ce-arrow">→</text>
					<view class="ce-col">
						<text class="ce-num">{{ d.mall_points }}</text>
						<text class="ce-label">我的商城积分</text>
					</view>
				</view>

				<view class="hx-card" v-if="!d.open">
					<text class="ce-text">{{ d.closed_tip }}</text>
				</view>

				<view class="hx-card" v-else>
					<text class="ce-ratio">{{ d.ratio_text }}</text>
					<view class="ce-month" v-if="d.month_full">本村本月兑换名额已满，下月再来吧</view>
					<block v-else>
						<text class="ce-label2">兑换多少文明积分</text>
						<input class="ce-input" type="number" v-model="amount" :placeholder="'至少 ' + d.min + ' 分'" />
						<view class="ce-quick">
							<text class="ce-chip" v-for="q in quick" :key="q.label" @click="amount = String(q.value)">{{ q.label }}</text>
						</view>
						<text class="ce-preview" v-if="preview > 0">可得 {{ preview }} 商城积分</text>
						<view class="hx-main-btn" :class="{ off: !canSubmit }" @click="submit">确认兑换</view>
					</block>
					<view class="ce-tips">
						<text class="ce-tip" v-for="(t, i) in d.tips" :key="i">{{ i + 1 }}. {{ t }}</text>
					</view>
				</view>

				<view class="hx-card">
					<view class="ce-row">
						<hx-title title="兑换记录" small />
						<text class="ce-link" @click="goMall">去积分商城 ›</text>
					</view>
					<view class="ce-item" v-for="it in d.items" :key="it.id">
						<view class="ce-item-body">
							<text class="ce-item-title">{{ it.civil }} 文明积分 → {{ it.mall_points }} 商城积分</text>
							<text class="ce-item-time">{{ it.time }}{{ it.reason ? ' · ' + it.reason : '' }}</text>
						</view>
						<text class="ce-item-st" :class="{ bad: it.status !== 'SUCCESS' }">{{ it.status_name }}</text>
					</view>
					<view class="hx-empty small" v-if="!d.items.length">还没有兑换记录</view>
				</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, toast } from '@/common/hometown.js'

	function reqId() {
		return 'ex' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10)
	}

	/** 文明积分兑换商城积分：按本村比例，兑换后进入商城积分账户 */
	export default {
		data() {
			return { regionId: 0, d: null, error: '', amount: '', busy: false, req: reqId() }
		},
		computed: {
			n() {
				const v = parseInt(this.amount)
				return isNaN(v) ? 0 : v
			},
			preview() {
				if (!this.d || !this.d.open || this.n <= 0) return 0
				return Math.floor(this.n * this.d.ratio + 1e-9)
			},
			canSubmit() {
				return this.d && this.n >= this.d.min && this.n <= this.d.balance && !this.busy
			},
			quick() {
				if (!this.d || !this.d.open) return []
				const b = this.d.balance
				const list = [{ label: '最少 ' + this.d.min, value: this.d.min }]
				if (b >= this.d.min * 2) list.push({ label: '一半', value: Math.floor(b / 2) })
				if (b >= this.d.min) list.push({ label: '全部 ' + b, value: b })
				return list
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			if (needLogin(this)) this.load()
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Civil&met=exchangeInfo', { region_id: this.regionId }).then(d => {
					this.d = d
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			submit() {
				if (this.busy) return
				if (this.n < this.d.min) return toast('至少兑换 ' + this.d.min + ' 文明积分')
				if (this.n > this.d.balance) return toast('文明积分余额不足')
				uni.showModal({
					title: '确认兑换',
					content: '用 ' + this.n + ' 文明积分兑换 ' + this.preview + ' 商城积分，兑换后不能撤回。',
					confirmColor: '#2F7436',
					success: res => {
						if (!res.confirm) return
						this.busy = true
						uni.showLoading({ title: '兑换中', mask: true })
						hxPost('Civil&met=exchange', { region_id: this.regionId, points: this.n, req_id: this.req }).then(r => {
							uni.hideLoading()
							this.amount = ''
							this.req = reqId()
							uni.showModal({ title: '兑换成功', content: '已到账 ' + r.mall_points + ' 商城积分，可在商城「我的积分」查看。', showCancel: false, confirmColor: '#2F7436' })
							this.load()
						}).catch(err => {
							uni.hideLoading()
							// 失败时服务端已退回文明积分；换一个请求号，允许修改数量后重试
							this.req = reqId()
							uni.showModal({ title: '没有兑换成功', content: (err && err.msg) || '请稍后再试', showCancel: false, confirmColor: '#2F7436' })
							this.load()
						}).finally(() => {
							this.busy = false
						})
					}
				})
			},
			goMall() {
				uni.navigateTo({ url: '/pages/point/point' })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 30rpx 0;
	}

	.ce-head {
		display: flex;
		align-items: center;
		justify-content: space-around;
		margin-bottom: 20rpx;
		padding: 36rpx 20rpx;
		border-radius: 24rpx;
		color: #fff;
		background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);
	}

	.ce-col {
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.ce-num {
		font-size: 64rpx;
		font-weight: bold;
	}

	.ce-label {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		opacity: .9;
	}

	.ce-arrow {
		font-size: $hx-fs-h1;
		opacity: .8;
	}

	.ce-text {
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.ce-ratio {
		display: block;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-text;
	}

	.ce-month {
		margin-top: 20rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
		background: #FCEDE3;
	}

	.ce-label2 {
		display: block;
		margin: 24rpx 0 12rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.ce-input {
		height: 88rpx;
		padding: 0 24rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-h3;
		background: #F6F7F5;
	}

	.ce-quick {
		margin-top: 16rpx;
	}

	.ce-chip {
		display: inline-block;
		margin-right: 16rpx;
		padding: 0 24rpx;
		height: 56rpx;
		line-height: 56rpx;
		border-radius: 28rpx;
		font-size: $hx-fs-body;
		color: $hx-green-text;
		background: $hx-green-tag-bg;
	}

	.ce-preview {
		display: block;
		margin-top: 20rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
	}

	.hx-main-btn.off {
		opacity: .5;
	}

	.ce-tips {
		margin-top: 20rpx;
	}

	.ce-tip {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-3;
	}

	.ce-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
	}

	.ce-link {
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.ce-item {
		display: flex;
		align-items: center;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #EEE;
	}

	.ce-item-body {
		flex: 1;
	}

	.ce-item-title {
		display: block;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.ce-item-time {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.ce-item-st {
		margin-left: 16rpx;
		white-space: nowrap;
		font-size: $hx-fs-caption;
		color: $hx-green-text;

		&.bad {
			color: $hx-text-3;
		}
	}
</style>
