<template>
	<view class="hx-page">
		<hx-nav title="大事记" />
		<hx-head :channels="channels" :crumbs="crumbs" tail="大事记" />
		<view class="hx-body">
			<view class="hx-eras">
				<text class="hx-era" v-for="e in eras" :key="e.key" :class="{ on: era === e.key }" @click="era = e.key">{{ e.name }}</text>
			</view>
			<view class="hx-card" v-if="shown.length">
				<view class="hx-event" v-for="it in shown" :key="it.id">
					<view class="hx-event-year">
						<text class="y">{{ yearText(it) }}</text>
					</view>
					<view class="hx-event-line">
						<view class="hx-event-dot"></view>
					</view>
					<view class="hx-event-body">
						<text class="hx-event-title">{{ it.title }}</text>
						<text class="hx-event-text" v-if="it.text">{{ it.text }}</text>
						<hx-img v-if="it.image" :src="it.image" width="100%" height="260rpx" radius="12rpx" />
					</view>
				</view>
			</view>
			<view class="hx-empty" v-else>
				<uni-load-more v-if="loading" status="loading" />
				<text v-else>{{ error || '该时期暂无记录' }}</text>
			</view>
		</view>
	</view>
</template>

<script>
	import { hxGet } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: false },
		{ code: 'CONVENIENCE', name: '便民服务', open: false },
		{ code: 'GOODS', name: '好物直达', open: false },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 村大事记：按年代筛选（2020年代 / 2010年代 / 2000年代 / 1990年代 / 更早），新的在前 */
	export default {
		data() {
			return {
				channels: CHANNELS, crumbs: [], nodes: [], era: 'ALL', loading: true, error: '',
				eras: [
					{ key: 'ALL', name: '全部' },
					{ key: '2020', name: '2020年代' },
					{ key: '2010', name: '2010年代' },
					{ key: '2000', name: '2000年代' },
					{ key: '1990', name: '1990年代' },
					{ key: 'OLD', name: '更早' }
				]
			}
		},
		computed: {
			shown() {
				const list = this.nodes.slice().sort((a, b) => (b.year_value || 0) - (a.year_value || 0))
				if (this.era === 'ALL') return list
				if (this.era === 'OLD') return list.filter(n => (n.year_value || 0) < 1990)
				const start = parseInt(this.era)
				return list.filter(n => n.year_value >= start && n.year_value < start + 10)
			}
		},
		onLoad(e) {
			const rid = parseInt((e && e.region_id) || 0) || 0
			hxGet('Content&met=lists', { region_id: rid, column: 'CHRONICLE', rows: 1 }).then(d => {
				this.crumbs = d.breadcrumb || []
				if (!d.items || !d.items.length) return null
				return hxGet('Content&met=detail', { id: d.items[0].id })
			}).then(d => {
				if (d) this.nodes = (d.content.items || []).filter(i => i.item_type === 'NODE')
			}).catch(err => {
				this.error = (err && err.msg) || '加载失败'
			}).finally(() => {
				this.loading = false
			})
		},
		methods: {
			yearText(it) {
				if (it.era_label) return it.era_label
				return it.year_value > 0 ? it.year_value + '年' : ''
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-eras {
		display: flex;
		flex-wrap: wrap;
		margin-bottom: 12rpx;
	}

	.hx-era {
		height: 56rpx;
		line-height: 56rpx;
		padding: 0 24rpx;
		margin: 0 14rpx 14rpx 0;
		border-radius: 28rpx;
		background: #fff;
		font-size: $hx-fs-caption;
		color: $hx-text-2;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-event {
		display: flex;
	}

	.hx-event-year {
		width: 130rpx;
		flex: none;
		padding-top: 4rpx;

		.y {
			font-size: $hx-fs-body;
			font-weight: bold;
			color: $hx-green-dark;
		}
	}

	.hx-event-line {
		position: relative;
		width: 32rpx;
		flex: none;

		&::before {
			content: '';
			position: absolute;
			left: 14rpx;
			top: 0;
			bottom: 0;
			width: 4rpx;
			background: #D7E7DA;
		}
	}

	.hx-event-dot {
		position: absolute;
		left: 8rpx;
		top: 14rpx;
		width: 16rpx;
		height: 16rpx;
		border-radius: 50%;
		background: $hx-green-dark;
	}

	.hx-event-body {
		flex: 1;
		min-width: 0;
		padding: 0 0 36rpx 16rpx;
	}

	.hx-event-title {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.hx-event-text {
		display: block;
		margin: 6rpx 0 10rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;
	}
</style>
