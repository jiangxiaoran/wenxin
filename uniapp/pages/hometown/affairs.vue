<template>
	<view class="hx-page">
		<hx-nav title="三务公开" />
		<hx-head :channels="channels" :crumbs="crumbs" tail="三务公开" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !tabs.length">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="init">重新加载</text>
			</view>

			<view class="hx-card af-card" v-if="tabs.length">
				<view class="af-tabs">
					<view v-for="(t, i) in tabs" :key="t.code" class="af-tab" :class="{ on: i === tabIndex }" @click="pickTab(i)">
						<text>{{ t.name }}</text>
					</view>
				</view>

				<view class="af-item" v-for="c in items" :key="c.id" @click="open(c)">
					<view class="af-item-body">
						<text class="af-title"><text class="af-top" v-if="c.is_top">置顶</text>{{ c.title }}</text>
						<view class="af-meta">
							<text class="af-date">{{ c.publish_at }}</text>
							<view class="af-att" v-if="c.attachment_count">
								<uni-icons type="paperclip" size="16" color="#8A8F89" />
								<text class="af-att-tag">附件</text>
							</view>
							<view class="af-view">
								<uni-icons type="eye" size="16" color="#8A8F89" />
								<text>浏览 {{ c.view_count }}</text>
							</view>
						</view>
					</view>
					<image class="af-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
				</view>
				<view class="af-empty" v-if="!loading && !items.length">暂无{{ tabs[tabIndex].name }}内容</view>
				<view class="af-more" v-if="items.length && page < total" @click="loadMore">{{ loading ? '加载中…' : '加载更多' }}</view>

				<view class="af-report" @click="report">
					<view class="af-report-body">
						<view class="af-report-title">
							<view class="af-shield"><image src="/static/hometown/ent-shield.png" mode="aspectFit" /></view>
							<text>监督举报</text>
						</view>
						<text class="af-report-sub">已公开 {{ totalCount }} 项，随时接受村民监督</text>
					</view>
					<image class="af-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
				</view>
			</view>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, contentUrl, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 三务公开（设计 §4.8，效果图「村06」）：村务 / 财务 / 惠民政策 + 监督举报（直达镇街） */
	export default {
		data() {
			return {
				regionId: 0, channels: CHANNELS, crumbs: [], tabs: [], tabIndex: 0, totalCount: 0,
				items: [], page: 0, total: 0, loading: false, error: ''
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.initTab = e.tab || ''
			this.init()
		},
		onPullDownRefresh() {
			this.init().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			this.loadMore()
		},
		onShareAppMessage() {
			return { title: '三务公开', path: sharePath('/pages/hometown/affairs?region_id=' + this.regionId) }
		},
		methods: {
			init() {
				this.error = ''
				return hxGet('Content&met=affairs', { region_id: this.regionId }).then(d => {
					this.crumbs = d.breadcrumb || []
					this.tabs = d.tabs || []
					this.totalCount = d.total || 0
					const i = this.tabs.findIndex(t => t.code === this.initTab)
					this.tabIndex = i > -1 ? i : (this.tabIndex < this.tabs.length ? this.tabIndex : 0)
					return this.load(1)
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			pickTab(i) {
				if (i === this.tabIndex) return
				this.tabIndex = i
				this.items = []
				this.load(1)
			},
			load(page) {
				const t = this.tabs[this.tabIndex]
				if (!t) return Promise.resolve()
				this.loading = true
				return hxGet('Content&met=lists', { region_id: this.regionId, column: t.code, page, rows: 20, with_parent: t.with_parent }).then(d => {
					if (this.tabs[this.tabIndex] !== t) return
					this.items = page === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.total = d.total
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			loadMore() {
				if (!this.loading && this.page < this.total) this.load(this.page + 1)
			},
			open(c) {
				openPage(contentUrl(c.id, '三务公开'))
			},
			report() {
				openPage('/pages/hometown/message-form?region_id=' + this.regionId + '&channel=REPORT')
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.af-card {
		padding: 0 0 8rpx;
		overflow: hidden;
	}

	.af-tabs {
		display: flex;
		padding: 0 28rpx;
		border-bottom: 1rpx solid #E6E8E3;
	}

	.af-tab {
		position: relative;
		margin-right: 48rpx;
		padding: 28rpx 0 22rpx;
		font-size: $hx-fs-tab;
		color: $hx-text-2;

		&.on {
			color: $hx-green-dark;
			font-weight: bold;

			&::after {
				content: '';
				position: absolute;
				left: 50%;
				bottom: 0;
				width: 64rpx;
				height: 6rpx;
				margin-left: -32rpx;
				border-radius: 3rpx;
				background: $hx-green-dark;
			}
		}
	}

	.af-item {
		display: flex;
		align-items: center;
		margin: 0 28rpx;
		padding: 26rpx 0;
		border-bottom: 1rpx solid #E9EBE6;
	}

	.af-item-body {
		flex: 1;
		min-width: 0;
	}

	.af-title {
		display: block;
		font-size: $hx-fs-h3;
		color: $hx-text-1;
		font-weight: 500;
	}

	.af-top {
		margin-right: 10rpx;
		padding: 0 10rpx;
		border-radius: 6rpx;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-red;
	}

	.af-meta {
		display: flex;
		align-items: center;
		margin-top: 14rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.af-date {
		width: 220rpx;
	}

	.af-att {
		display: flex;
		align-items: center;
		width: 190rpx;
	}

	.af-att-tag {
		margin-left: 8rpx;
		padding: 2rpx 12rpx;
		border-radius: 6rpx;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;
	}

	.af-view {
		display: flex;
		align-items: center;

		text {
			margin-left: 8rpx;
		}
	}

	.af-arrow {
		flex-shrink: 0;
		width: 28rpx;
		height: 28rpx;
		margin-left: 16rpx;
		opacity: .6;
	}

	.af-empty, .af-more {
		padding: 60rpx 0;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.af-more {
		padding: 28rpx 0;
		color: $hx-green-text;
	}

	.af-report {
		display: flex;
		align-items: center;
		margin: 0 28rpx;
		padding: 28rpx 0 20rpx;
	}

	.af-report-body {
		flex: 1;
	}

	.af-report-title {
		display: flex;
		align-items: center;
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-green-dark;
	}

	.af-shield {
		width: 48rpx;
		height: 48rpx;
		margin-right: 14rpx;
		border-radius: 50%;
		background: $mainColor;
		display: flex;
		align-items: center;
		justify-content: center;

		image {
			width: 34rpx;
			height: 34rpx;
		}
	}

	.af-report-sub {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}
</style>
