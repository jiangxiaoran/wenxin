<template>
	<view class="hx-page">
		<hx-nav :title="mode === 'mine' ? '我的提议' : '议事协商'" />
		<hx-head v-if="mode !== 'mine'" :channels="channels" :crumbs="crumbs" tail="议事协商" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !loaded">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<!-- 我的提议 -->
			<block v-if="mode === 'mine'">
				<view class="hx-card tp-mine" v-for="t in mine" :key="t.id" @click="openTopic(t)">
					<view class="tp-row">
						<text class="tp-name">{{ t.title }}</text>
						<text class="tp-tag" :class="tagClass(t)">{{ t.stage_name }}</text>
					</view>
					<text class="tp-sub">{{ t.region_name }} · {{ t.date }}</text>
					<text class="tp-reject" v-if="t.reject_reason">未立项原因：{{ t.reject_reason }}</text>
				</view>
				<view class="hx-empty" v-if="loaded && !mine.length">还没有提过议题</view>
			</block>

			<block v-else-if="loaded">
				<view class="hx-card">
					<hx-title title="协商流程" icon="scroll" />
					<hx-topic-flow />
				</view>

				<view class="hx-card" v-if="current">
					<hx-title title="进行中议题" icon="scroll">
						<text class="tp-tag on">{{ current.stage_name }}</text>
					</hx-title>
					<text class="tp-cur-title" @click="openTopic(current)">{{ current.title }}</text>
					<view v-if="current.show_votes">
						<view class="tp-bar" v-for="v in current.votes.items" :key="v.code">
							<text class="tp-bar-label">{{ v.name }}</text>
							<view class="tp-bar-track"><view class="tp-bar-fill" :class="'c-' + v.code" :style="{ width: v.pct + '%' }" /></view>
							<text class="tp-bar-num">{{ v.pct }}%<text class="tp-bar-cnt">（{{ v.count }}票）</text></text>
						</view>
					</view>
					<text class="tp-cur-sub" v-else>正在征集大家的意见，欢迎参与讨论</text>
					<view class="tp-btn" @click="openTopic(current)">{{ current.can_vote ? (current.my_vote ? '已投票，去看看' : '我要投票') : (current.can_comment ? '发表意见' : '查看结果') }}</view>
					<text class="tp-disclaimer">{{ disclaimer }}</text>
				</view>

				<view class="hx-card">
					<hx-title title="议题列表" icon="scroll">
						<view class="tp-legend">
							<text class="tp-lg" :class="{ on: group === 'OPEN' }" @click="group = group === 'OPEN' ? '' : 'OPEN'"><text class="dot g" />进行中</text>
							<text class="tp-lg" :class="{ on: group === 'DONE' }" @click="group = group === 'DONE' ? '' : 'DONE'"><text class="dot" />已公示</text>
						</view>
					</hx-title>
					<view class="tp-item" v-for="t in shown" :key="t.id" @click="openTopic(t)">
						<text class="tp-name">{{ t.title }} ·</text>
						<text class="tp-tag" :class="tagClass(t)">{{ t.group === 'OPEN' ? '进行中' : '已公示' }}</text>
						<image class="tp-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
					</view>
					<view class="hx-empty small" v-if="!shown.length">暂无议题</view>
				</view>

				<view class="tp-actions">
					<text class="tp-act" @click="propose">我要提议</text>
					<text class="tp-sep">|</text>
					<text class="tp-act" @click="goMine">我的提议</text>
				</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, needLogin, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 议事协商（设计 §4.7，效果图「村05」）；mode=mine 为我的提议 */
	export default {
		data() {
			return {
				mode: '', regionId: 0, channels: CHANNELS, crumbs: [], current: null, list: [], mine: [],
				disclaimer: '', group: '', loaded: false, error: ''
			}
		},
		computed: {
			shown() {
				return this.group ? this.list.filter(t => t.group === this.group) : this.list
			}
		},
		onLoad(e) {
			e = e || {}
			this.mode = e.mode === 'mine' ? 'mine' : ''
			this.regionId = parseInt(e.region_id || 0) || 0
			if (this.mode === 'mine' && !needLogin(this)) return
			this.load()
		},
		onShow() {
			if (this.loaded) this.load(true)
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: '议事协商', path: sharePath('/pages/hometown/topics?region_id=' + this.regionId) }
		},
		methods: {
			load(silent) {
				if (!silent) this.error = ''
				if (this.mode === 'mine') {
					return hxGet('Topic&met=mine').then(d => {
						this.mine = d.items || []
						this.loaded = true
					}).catch(err => {
						this.error = (err && err.msg) || '加载失败'
					})
				}
				return hxGet('Topic&met=home', { region_id: this.regionId }).then(d => {
					this.crumbs = d.breadcrumb || []
					this.current = d.current
					this.list = d.list || []
					this.disclaimer = d.disclaimer
					this.loaded = true
				}).catch(err => {
					if (!silent) this.error = (err && err.msg) || '加载失败'
				})
			},
			tagClass(t) {
				if (t.stage === 'REJECTED') return 'gray'
				if (t.stage === 'PENDING') return 'warn'
				return t.group === 'OPEN' ? 'on' : 'gray'
			},
			openTopic(t) {
				if (t.stage === 'PENDING' || t.stage === 'REJECTED') {
					toast(t.stage === 'PENDING' ? '村委审核后发布' : '该提议未立项')
					return
				}
				openPage('/pages/hometown/topic?id=' + t.id)
			},
			propose() {
				if (needLogin(this)) openPage('/pages/hometown/topic-propose?region_id=' + this.regionId)
			},
			goMine() {
				if (needLogin(this)) openPage('/pages/hometown/topics?mode=mine')
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 40rpx 0;
	}

	.tp-tag {
		flex-shrink: 0;
		padding: 4rpx 18rpx;
		border-radius: 24rpx;
		font-size: $hx-fs-caption;
		background: #EEEFEC;
		color: $hx-text-2;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-dark;
		}

		&.warn {
			background: #FBEBDD;
			color: $hx-orange;
		}
	}

	.tp-cur-title {
		display: block;
		margin: 8rpx 0 20rpx;
		font-size: $hx-fs-h1;
		font-weight: bold;
		color: $hx-text-1;
	}

	.tp-cur-sub {
		display: block;
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.tp-bar {
		display: flex;
		align-items: center;
		margin-bottom: 18rpx;
	}

	.tp-bar-label {
		width: 80rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.tp-bar-track {
		flex: 1;
		height: 18rpx;
		border-radius: 9rpx;
		background: #ECEDEA;
		overflow: hidden;
	}

	.tp-bar-fill {
		height: 18rpx;
		border-radius: 9rpx;
		min-width: 4rpx;

		&.c-YES { background: #3A9450; }
		&.c-NO { background: $hx-red; }
		&.c-ABSTAIN { background: #8C8F8B; }
	}

	.tp-bar-num {
		width: 200rpx;
		text-align: right;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.tp-bar-cnt {
		color: $hx-text-2;
	}

	.tp-btn {
		margin-top: 16rpx;
		height: 84rpx;
		line-height: 84rpx;
		border-radius: 14rpx;
		text-align: center;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: #fff;
		background: #2F8A43;
	}

	.tp-disclaimer {
		display: block;
		margin-top: 14rpx;
		font-size: $hx-fs-small;
		line-height: 1.5;
		color: $hx-text-3;
	}

	.tp-legend {
		display: flex;
		align-items: center;
	}

	.tp-lg {
		display: flex;
		align-items: center;
		margin-left: 12rpx;
		padding: 4rpx 14rpx;
		border-radius: 24rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-dark;
		}
	}

	.dot {
		display: inline-block;
		width: 14rpx;
		height: 14rpx;
		margin-right: 8rpx;
		border-radius: 50%;
		background: #B5B8B3;

		&.g {
			background: #3A9450;
		}
	}

	.tp-item {
		display: flex;
		align-items: center;
		padding: 26rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}
	}

	.tp-name {
		margin-right: 12rpx;
		font-size: $hx-fs-h3;
		color: $hx-text-1;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.tp-arrow {
		margin-left: auto;
		flex-shrink: 0;
		width: 28rpx;
		height: 28rpx;
		opacity: .6;
	}

	.tp-actions {
		display: flex;
		justify-content: center;
		align-items: center;
		padding: 10rpx 0 30rpx;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.tp-sep {
		margin: 0 24rpx;
		color: #D0D4CE;
	}

	.tp-mine {
		.tp-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
		}
	}

	.tp-sub {
		display: block;
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.tp-reject {
		display: block;
		margin-top: 10rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
	}
</style>
