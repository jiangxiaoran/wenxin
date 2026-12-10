<template>
	<view class="hx-page">
		<hx-nav title="留言详情" />
		<view class="hx-body">
			<view class="hx-state" v-if="error">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="m">
				<view class="hx-card">
					<view class="md-head">
						<text class="md-tag" v-if="m.channel_name">{{ m.channel_name }}</text>
						<text class="md-tag gray" v-if="m.category_name">{{ m.category_name }}</text>
						<text class="md-status" :class="'st-' + m.status">{{ m.status_name }}</text>
					</view>
					<text class="md-title">{{ m.title }}</text>
					<text class="md-time">{{ (m.created_at || m.date || '').slice(0, 16) }}<text v-if="m.mine && m.is_anonymous">　匿名</text></text>
					<text class="md-content" selectable>{{ m.content }}</text>
					<view class="md-imgs" v-if="m.images && m.images.length">
						<image v-for="(u, i) in m.images" :key="u" :src="u" mode="aspectFill" class="md-img" @click="preview(i)" />
					</view>
				</view>

				<view class="hx-card" v-if="m.reply">
					<hx-title title="办理回复" icon="scroll" small />
					<text class="md-content">{{ m.reply }}</text>
				</view>

				<view class="hx-card" v-if="m.logs && m.logs.length">
					<hx-title title="办理过程" icon="clock" small />
					<view class="md-log" v-for="(l, i) in m.logs" :key="i">
						<view class="md-dot" />
						<view class="md-log-body">
							<text class="md-log-act">{{ l.action }}</text>
							<text class="md-log-note" v-if="l.note">{{ l.note }}</text>
							<text class="md-log-time">{{ l.time.slice(0, 16) }}</text>
						</view>
					</view>
				</view>

				<view class="hx-card" v-if="m.can_rate">
					<hx-title title="评价办理结果" icon="sprout" small />
					<view class="md-rates">
						<text v-for="r in rates" :key="r.code" class="md-rate" :class="{ on: rating === r.code }" @click="rating = r.code">{{ r.name }}</text>
					</view>
					<textarea class="md-note" v-model="note" maxlength="200" placeholder="还有什么想说的（选填）" />
					<view class="md-submit" :class="{ off: !rating || submitting }" @click="rate">提交评价</view>
				</view>
				<view class="hx-card md-rated" v-else-if="m.rating_name">您的评价：{{ m.rating_name }}</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, toast } from '@/common/hometown.js'

	export default {
		data() {
			return {
				id: 0, m: null, error: '', rating: '', note: '', submitting: false,
				rates: [{ code: 'SATISFIED', name: '满意' }, { code: 'BASIC', name: '基本满意' }, { code: 'UNSATISFIED', name: '不满意' }]
			}
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			this.load()
		},
		methods: {
			load() {
				this.error = ''
				hxGet('Message&met=detail', { id: this.id }).then(d => {
					this.m = d
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				})
			},
			preview(i) {
				uni.previewImage({ urls: this.m.images, current: i })
			},
			rate() {
				if (!this.rating || this.submitting) return
				this.submitting = true
				hxPost('Message&met=rate', { id: this.id, rating: this.rating, note: this.note }).then(() => {
					toast('感谢您的评价')
					this.load()
				}).catch(e => toast(e && e.msg)).finally(() => {
					this.submitting = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.md-head {
		display: flex;
		align-items: center;
	}

	.md-tag {
		margin-right: 10rpx;
		padding: 0 12rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;

		&.gray {
			background: #EFEFEC;
			color: $hx-text-2;
		}
	}

	.md-status {
		margin-left: auto;
		font-size: $hx-fs-body;
		color: $hx-orange;

		&.st-PROCESSING { color: $hx-blue; }
		&.st-DONE { color: $hx-green-dark; }
		&.st-CLOSED { color: $hx-text-3; }
	}

	.md-title {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
	}

	.md-time {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.md-content {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-body;
		line-height: 1.7;
		color: $hx-text-1;
		white-space: pre-wrap;
	}

	.md-imgs {
		display: flex;
		flex-wrap: wrap;
		margin-top: 16rpx;
	}

	.md-img {
		width: 200rpx;
		height: 200rpx;
		margin: 0 12rpx 12rpx 0;
		border-radius: 12rpx;
	}

	.md-log {
		display: flex;
		padding-bottom: 20rpx;
	}

	.md-dot {
		flex-shrink: 0;
		width: 16rpx;
		height: 16rpx;
		margin: 12rpx 20rpx 0 4rpx;
		border-radius: 50%;
		background: $mainColor;
	}

	.md-log-body {
		display: flex;
		flex-direction: column;
	}

	.md-log-act {
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.md-log-note {
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.md-log-time {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.md-rates {
		display: flex;
	}

	.md-rate {
		flex: 1;
		margin-right: 16rpx;
		height: 68rpx;
		line-height: 68rpx;
		text-align: center;
		border-radius: 34rpx;
		font-size: $hx-fs-body;
		background: #F1F2EF;
		color: $hx-text-2;

		&:last-child {
			margin-right: 0;
		}

		&.on {
			background: $mainColor;
			color: #fff;
		}
	}

	.md-note {
		width: 100%;
		height: 140rpx;
		margin-top: 20rpx;
		padding: 16rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.md-submit {
		margin-top: 20rpx;
		height: 80rpx;
		line-height: 80rpx;
		border-radius: 40rpx;
		text-align: center;
		font-size: $hx-fs-h3;
		color: #fff;
		background: linear-gradient(90deg, $hx-nav-start, $hx-nav-end);

		&.off {
			opacity: .5;
		}
	}

	.md-rated {
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}
</style>
