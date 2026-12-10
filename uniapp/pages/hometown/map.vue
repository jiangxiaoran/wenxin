<template>
	<view class="hx-page">
		<hx-nav :title="d ? d.title : '地图模式'" />
		<hx-head v-if="d" :channels="channels" :crumbs="d.breadcrumb" :tail="d.title" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="hx-card mp-card">
					<view class="mp-head">
						<text class="mp-title">{{ d.title }}</text>
						<view class="mp-mode">
							<text @click="back">列表模式</text>
							<text class="sep" />
							<text class="on">地图模式</text>
						</view>
					</view>

					<map v-if="d.points.length" id="hxMap" class="mp-map" :latitude="lat" :longitude="lng" :scale="scale"
						:markers="markers" :include-points="includePoints" show-location @markertap="onMarker" @callouttap="onMarker" />
					<view v-else class="mp-empty">
						<text>还没有标注位置的{{ d.kind === 'SCENE' ? '风貌点' : '村庄' }}</text>
						<text class="mp-empty-sub">村委在后台编辑时填写经纬度后，会显示在地图上</text>
					</view>

					<!-- 选中的点 -->
					<view class="mp-pick" v-if="picked" @click="open(picked)">
						<hx-img :src="picked.image" width="160rpx" height="120rpx" radius="12rpx" :text="picked.name" />
						<view class="mp-pick-body">
							<text class="mp-pick-name">{{ picked.name }}</text>
							<text class="hx-chip" v-if="picked.tag" :style="{ color: picked.tag.text_color, background: picked.tag.bg_color }">{{ picked.tag.name }}</text>
							<text class="mp-pick-addr" v-if="picked.address">{{ picked.address }}</text>
						</view>
						<view class="mp-pick-btns">
							<text class="mp-go" @click.stop="open(picked)">查看</text>
							<text class="mp-nav" v-if="picked.lng" @click.stop="navigate(picked)">导航</text>
						</view>
					</view>
				</view>

				<view class="hx-card" v-if="d.points.length > 1">
					<hx-title :title="'地图上的' + (d.kind === 'SCENE' ? '风貌点' : '村庄') + '（' + d.points.length + '）'" small />
					<view class="mp-item" v-for="p in d.points" :key="p.id" :class="{ on: picked && picked.id === p.id }" @click="pick(p, true)">
						<image class="mp-item-pin" :src="picked && picked.id === p.id ? '/static/hometown/map-pin-on.png' : '/static/hometown/map-pin.png'" mode="aspectFit" />
						<text class="mp-item-name">{{ p.name }}</text>
						<text class="mp-item-addr">{{ p.address }}</text>
					</view>
				</view>

				<view class="hx-card" v-if="d.unplaced.length">
					<hx-title title="暂未标注位置" small />
					<view class="mp-item" v-for="p in d.unplaced" :key="p.id" @click="open(p)">
						<text class="mp-item-name">{{ p.name }}</text>
						<image class="mp-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
					</view>
				</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 地图模式（设计 §4.15）：镇街下辖村庄 / 村本村风貌；坐标 GCJ-02 */
	export default {
		data() {
			return { regionId: 0, kind: 'VILLAGES', channels: CHANNELS, d: null, error: '', picked: null, lat: 0, lng: 0, scale: 13 }
		},
		computed: {
			markers() {
				if (!this.d) return []
				return this.d.points.map((p, i) => {
					const on = this.picked && this.picked.id === p.id
					return {
						id: i + 1,
						latitude: p.lat,
						longitude: p.lng,
						iconPath: on ? '/static/hometown/map-pin-on.png' : '/static/hometown/map-pin.png',
						width: on ? 30 : 24,
						height: on ? 40 : 32,
						callout: { content: p.name, display: 'ALWAYS', fontSize: 13, color: on ? '#ffffff' : '#1E5A2C', bgColor: on ? '#E07A1F' : '#ffffff', padding: 6, borderRadius: 6 }
					}
				})
			},
			includePoints() {
				return this.d ? this.d.points.map(p => ({ latitude: p.lat, longitude: p.lng })) : []
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.kind = e.kind === 'SCENE' ? 'SCENE' : 'VILLAGES'
			this.load()
		},
		onShareAppMessage() {
			return { title: this.d ? this.d.region.name + ' · ' + this.d.title : '地图模式', path: sharePath('/pages/hometown/map?region_id=' + this.regionId + '&kind=' + this.kind) }
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Region&met=map', { region_id: this.regionId, kind: this.kind }).then(d => {
					this.d = d
					const c = d.center || (d.points[0] ? { lat: d.points[0].lat, lng: d.points[0].lng } : null)
					if (c) {
						this.lat = c.lat
						this.lng = c.lng
					}
					this.scale = d.kind === 'SCENE' ? 15 : 13
					this.fitLater()
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			/** 让所有点位都在视野内（include-points 在部分端首次渲染时不生效，补一次） */
			fitLater() {
				if (!this.d || this.d.points.length < 2) return
				setTimeout(() => {
					const ctx = uni.createMapContext('hxMap', this)
					if (ctx && ctx.includePoints) ctx.includePoints({ points: this.includePoints, padding: [60, 40, 40, 40] })
				}, 800)
			},
			onMarker(e) {
				const id = e.detail ? e.detail.markerId : e.markerId
				const p = this.d.points[id - 1]
				if (p) this.pick(p, false)
			},
			pick(p, move) {
				this.picked = p
				if (move) {
					this.lat = p.lat
					this.lng = p.lng
					uni.pageScrollTo({ scrollTop: 0, duration: 200 })
				}
			},
			open(p) {
				if (p && p.url) openPage(p.url)
			},
			navigate(p) {
				uni.openLocation({
					latitude: p.lat,
					longitude: p.lng,
					name: p.name,
					address: p.address || '',
					fail: () => toast('无法打开导航')
				})
			},
			back() {
				const pages = getCurrentPages()
				if (pages.length > 1) uni.navigateBack()
				else uni.redirectTo({ url: '/pages/hometown/region?region_id=' + this.regionId })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.mp-card {
		padding-bottom: 20rpx;
	}

	.mp-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		margin-bottom: 18rpx;
	}

	.mp-title {
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
	}

	.mp-mode {
		display: flex;
		align-items: center;
		font-size: $hx-fs-caption;
		color: $hx-text-2;

		.on {
			color: $hx-green-dark;
			font-weight: bold;
		}

		.sep {
			width: 2rpx;
			height: 22rpx;
			margin: 0 14rpx;
			background: #D0D4CE;
		}
	}

	.mp-map {
		width: 100%;
		height: 640rpx;
		border-radius: 16rpx;
		overflow: hidden;
	}

	.mp-empty {
		height: 300rpx;
		border-radius: 16rpx;
		background: #F3F5F1;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.mp-empty-sub {
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.mp-pick {
		display: flex;
		align-items: center;
		margin-top: 20rpx;
		padding: 16rpx;
		border-radius: 16rpx;
		background: #F6F8F4;
	}

	.mp-pick-body {
		flex: 1;
		min-width: 0;
		margin: 0 16rpx;
		display: flex;
		flex-direction: column;
		align-items: flex-start;
	}

	.mp-pick-name {
		margin-bottom: 6rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-text-1;
	}

	.hx-chip {
		display: inline-block;
		height: 36rpx;
		line-height: 36rpx;
		padding: 0 12rpx;
		border-radius: 18rpx;
		font-size: $hx-fs-small;
		white-space: nowrap;
	}

	.mp-pick-addr {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.mp-pick-btns {
		display: flex;
		flex-direction: column;
	}

	.mp-go,
	.mp-nav {
		padding: 8rpx 24rpx;
		border-radius: 30rpx;
		text-align: center;
		font-size: $hx-fs-caption;
	}

	.mp-go {
		color: #fff;
		background: #2F8A43;
	}

	.mp-nav {
		margin-top: 12rpx;
		color: $hx-green-dark;
		border: 2rpx solid #2F8A43;
	}

	.mp-item {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}

		&.on .mp-item-name {
			color: $hx-orange;
		}
	}

	.mp-item-pin {
		width: 30rpx;
		height: 40rpx;
		margin-right: 14rpx;
	}

	.mp-item-name {
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.mp-item-addr {
		flex: 1;
		margin-left: 16rpx;
		text-align: right;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.mp-arrow {
		margin-left: auto;
		width: 28rpx;
		height: 28rpx;
		opacity: .6;
	}
</style>
