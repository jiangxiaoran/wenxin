<template>
	<view class="hx-page">
		<hx-nav title="村务管理" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="wb-hello">
					<text class="wb-name">{{ d.display_name || '您好' }}</text>
					<text class="wb-sub">管辖 {{ d.regions.length }} 个镇村，以下为待办事项</text>
				</view>

				<scroll-view scroll-x class="mg-chips" v-if="d.regions.length > 1">
					<text class="mg-chip" :class="{ on: regionId === 0 }" @click="pick(0)">全部</text>
					<text class="mg-chip" v-for="r in d.regions" :key="r.id" :class="{ on: regionId === r.id }" @click="pick(r.id)">{{ r.name }}</text>
				</scroll-view>

				<view class="wb-warn" v-if="d.overdue" @click="go('messages')">
					有 {{ d.overdue }} 条留言超过 {{ d.overdue_days }} 天未受理，请尽快处理 ›
				</view>

				<view class="wb-grid">
					<view class="wb-tile" v-for="t in tiles" :key="t.key" @click="go(t.page, t.query)">
						<text class="wb-num" :class="{ zero: !d.counts[t.key] }">{{ d.counts[t.key] }}</text>
						<text class="wb-label">{{ t.label }}</text>
						<text class="wb-hint">{{ t.hint }}</text>
					</view>
				</view>

				<view class="hx-card wb-links">
					<view class="wb-link" v-if="d.can_civil" @click="go('civil-grant')">
						<text>发放文明积分</text><text class="wb-arrow">›</text>
					</view>
					<view class="wb-link" v-if="d.can_civil" @click="go('bulk')">
						<text>上传大宗产品</text><text class="wb-arrow">›</text>
					</view>
					<view class="wb-link" @click="go('audits', 'tab=approved')">
						<text>本村认证村民</text><text class="wb-arrow">›</text>
					</view>
					<view class="wb-link" @click="go('messages', 'tab=done')">
						<text>已办结留言</text><text class="wb-arrow">›</text>
					</view>
				</view>

				<view class="wb-foot">发布村务、三务公开、栏目内容等请到电脑后台操作。</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { needLogin } from '@/common/hometown.js'
	import { mgrGet, noAccess } from './admin.js'

	export default {
		data() {
			return {
				d: null,
				error: '',
				regionId: 0,
				tiles: [
					{ key: 'message', label: '留言待办', hint: '受理、回复、办结', page: 'messages' },
					{ key: 'appointment', label: '预约待确认', hint: '面谈预约', page: 'appointments' },
					{ key: 'topic', label: '提议待审核', hint: '村民提议', page: 'audits' },
					{ key: 'resident', label: '认证待审核', hint: '村民认证', page: 'audits', query: 'tab=resident' }
				]
			}
		},
		onShow() {
			if (needLogin(this)) this.load()
		},
		onPullDownRefresh() {
			this.load()
		},
		methods: {
			load() {
				this.error = ''
				mgrGet('home', { region_id: this.regionId }).then(d => {
					this.d = d
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => uni.stopPullDownRefresh())
			},
			pick(id) {
				this.regionId = id
				this.load()
			},
			go(page, query) {
				const q = 'region_id=' + this.regionId + (query ? '&' + query : '')
				uni.navigateTo({ url: '/pages/hometown/admin/' + page + '?' + q })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.wb-hello {
		padding: 10rpx 4rpx 24rpx;
	}

	.wb-name {
		display: block;
		font-size: $hx-fs-h1;
		font-weight: bold;
		color: $hx-text-1;
	}

	.wb-sub {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.wb-warn {
		padding: 20rpx 24rpx;
		margin-bottom: 20rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
		background: #FCEDE3;
	}

	.wb-grid {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.wb-tile {
		width: 48.5%;
		box-sizing: border-box;
		padding: 28rpx 24rpx;
		margin-bottom: 20rpx;
		border-radius: 16rpx;
		background: #fff;
	}

	.wb-num {
		display: block;
		font-size: $hx-fs-h0;
		font-weight: bold;
		color: $hx-orange;

		&.zero {
			color: $hx-text-3;
		}
	}

	.wb-label {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.wb-hint {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.wb-link {
		display: flex;
		justify-content: space-between;
		padding: 26rpx 0;
		font-size: $hx-fs-body;
		color: $hx-text-1;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.wb-arrow {
		color: $hx-text-3;
	}

	.wb-foot {
		padding: 30rpx 0;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
