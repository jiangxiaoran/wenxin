<template>
	<view class="hx-page">
		<hx-nav :title="title" />
		<hx-head :channels="channels" :crumbs="crumbs" :tail="title" />

		<view class="hx-body">
			<scroll-view scroll-x class="hx-subtabs" v-if="subTabs.length">
				<text class="hx-subtab" :class="{ on: subTab === '' }" @click="pickTab('')">全部</text>
				<text class="hx-subtab" v-for="t in subTabs" :key="t.name" :class="{ on: subTab === t.name }" @click="pickTab(t.name)">{{ t.name }}</text>
			</scroll-view>

			<!-- 名人馆 -->
			<block v-if="template === 'PERSON'">
				<view class="hx-card hx-celebrity" v-for="p in items" :key="p.id" @click="go(p.id)">
					<hx-img :src="p.cover_image" width="160rpx" height="160rpx" round :text="p.title" />
					<view class="hx-celebrity-body">
						<view class="hx-celebrity-head">
							<text class="hx-celebrity-name">{{ p.title }}</text>
							<text class="hx-tag" v-if="p.subtitle">{{ p.subtitle }}</text>
						</view>
						<text class="hx-celebrity-text">{{ p.summary }}</text>
					</view>
					<uni-icons type="arrowright" size="16" color="#bbb" />
				</view>
			</block>

			<!-- 古迹 / 网点：大图卡 -->
			<block v-else-if="template === 'PLACE'">
				<view class="hx-card hx-place" v-for="p in items" :key="p.id" @click="go(p.id)">
					<hx-img :src="p.cover_image" width="100%" height="280rpx" radius="16rpx" :text="p.title" />
					<text class="hx-place-name">{{ p.title }}</text>
					<text class="hx-place-text" v-if="p.summary">{{ p.summary }}</text>
				</view>
			</block>

			<!-- 默认：图文列表 -->
			<block v-else>
				<view class="hx-card hx-row" v-for="p in items" :key="p.id" @click="go(p.id)">
					<view class="hx-row-body">
						<view>
							<text class="hx-tag" v-if="p.sub_tab">{{ p.sub_tab }}</text>
							<text class="hx-row-title">{{ p.title }}</text>
						</view>
						<text class="hx-row-text" v-if="p.summary">{{ p.summary }}</text>
						<text class="hx-row-date">{{ p.publisher ? p.publisher + ' · ' : '' }}{{ p.publish_at }}</text>
					</view>
					<hx-img v-if="p.cover_image" :src="p.cover_image" width="180rpx" height="130rpx" radius="12rpx" />
				</view>
			</block>

			<view class="hx-empty" v-if="!loading && items.length === 0">{{ error || '暂无内容' }}</view>
			<uni-load-more v-if="items.length > 0 || loading" :status="loading ? 'loading' : (page >= total ? 'noMore' : 'more')" />
		</view>
	</view>
</template>

<script>
	import { hxGet, openPage, contentUrl } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: false },
		{ code: 'CONVENIENCE', name: '便民服务', open: false },
		{ code: 'GOODS', name: '好物直达', open: false },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 栏目列表：名人馆（PERSON）/ 古迹（PLACE）/ 其他图文 */
	export default {
		data() {
			return {
				regionId: 0, column: '', title: '', channels: CHANNELS, crumbs: [],
				template: '', subTabs: [], subTab: '', items: [], page: 0, total: 1, loading: false, error: ''
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.column = String(e.column || '').toUpperCase()
			this.title = e.title ? decodeURIComponent(e.title) : ''
			this.reload()
		},
		onPullDownRefresh() {
			this.reload().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			if (!this.loading && this.page < this.total) this.fetch(this.page + 1)
		},
		methods: {
			reload() {
				this.items = []
				this.page = 0
				this.total = 1
				return this.fetch(1)
			},
			fetch(p) {
				this.loading = true
				this.error = ''
				return hxGet('Content&met=lists', { region_id: this.regionId, column: this.column, sub_tab: this.subTab, page: p, rows: 20 }).then(d => {
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.total = d.total
					this.crumbs = d.breadcrumb || []
					this.template = d.column.template
					this.subTabs = d.column.sub_tabs || []
					if (!this.title) this.title = d.column.name
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			pickTab(name) {
				if (this.subTab === name) return
				this.subTab = name
				this.reload()
			},
			go(id) {
				openPage(contentUrl(id, this.title))
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-subtabs {
		white-space: nowrap;
		margin-bottom: 20rpx;
	}

	.hx-subtab {
		display: inline-block;
		height: 56rpx;
		line-height: 56rpx;
		padding: 0 28rpx;
		margin-right: 16rpx;
		border-radius: 28rpx;
		background: #fff;
		font-size: $hx-fs-caption;
		color: $hx-text-2;

		&.on {
			background: $mainColor;
			color: #fff;
		}
	}

	.hx-celebrity {
		display: flex;
		align-items: center;
	}

	.hx-celebrity-body {
		flex: 1;
		min-width: 0;
		margin: 0 16rpx 0 24rpx;
	}

	.hx-celebrity-head {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
	}

	.hx-celebrity-name {
		font-size: $hx-fs-h3;
		font-weight: bold;
		margin-right: 12rpx;
	}

	.hx-celebrity-text {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;
	}

	.hx-place-name {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-place-text {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-row {
		display: flex;
		align-items: center;
	}

	.hx-row-body {
		flex: 1;
		min-width: 0;
		margin-right: 16rpx;
	}

	.hx-row-title {
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-row-text {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-row-date {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
