<template>
	<view class="hx-page">
		<hx-nav title="大事记" />
		<hx-head :channels="channels" :crumbs="crumbs" tail="大事记" />
		<view class="hx-body">
			<view class="hx-card">
				<scroll-view scroll-x class="hx-hscroll hx-eras" :show-scrollbar="false">
					<text class="hx-era" v-for="e in eras" :key="e.key" :class="{ on: era === e.key }" @click="era = e.key">{{ e.name }}</text>
				</scroll-view>
				<view class="hx-timeline hx-events" v-if="shown.length">
					<view class="hx-tl-node" v-for="it in shown" :key="it.id">
						<view class="hx-tl-dot"></view>
						<text class="hx-tl-title">{{ yearText(it) }}·</text>
						<text class="hx-event-text">{{ it.title }}</text>
						<text class="hx-tl-text" v-if="it.text">{{ it.text }}</text>
						<hx-img v-if="it.image" :src="it.image" width="100%" height="260rpx" radius="12rpx" />
					</view>
				</view>
				<view class="hx-empty" v-else>
					<uni-load-more v-if="loading" status="loading" />
					<text v-else>{{ error || '该时期暂无记录' }}</text>
				</view>
			</view>
		</view>
		<hx-tabbar />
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

	/** 村大事记（效果图 村04）：按年代筛选，时间正序 */
	export default {
		data() {
			return {
				channels: CHANNELS, crumbs: [], nodes: [], era: 'ALL', loading: true, error: '',
				eras: [
					{ key: 'ALL', name: '全部' },
					{ key: '2020', name: '2020s' },
					{ key: '2010', name: '2010s' },
					{ key: '2000', name: '2000s' },
					{ key: '1990', name: '1990s' },
					{ key: 'OLD', name: '更早' }
				]
			}
		},
		computed: {
			shown() {
				const list = this.nodes.slice().sort((a, b) => (a.year_value || 0) - (b.year_value || 0))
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
		margin-bottom: 20rpx;
	}

	.hx-era {
		display: inline-block;
		height: 60rpx;
		line-height: 60rpx;
		padding: 0 30rpx;
		margin-right: 16rpx;
		border-radius: 30rpx;
		background: #EEF0EC;
		font-size: $hx-fs-body;
		color: #444;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-events {
		padding-top: 6rpx;

		.hx-tl-node {
			padding: 14rpx 0 26rpx;
		}
	}

	.hx-event-text {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-body;
		line-height: 1.6;
		color: #333;
	}
</style>
