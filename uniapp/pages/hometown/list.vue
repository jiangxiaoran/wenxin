<template>
	<view class="hx-page">
		<hx-nav :title="title" />
		<hx-head :channels="channels" :crumbs="crumbs" />

		<view class="hx-body">
			<!-- 栏目头图（后台 横幅管理 · 位置=栏目） -->
			<view class="hx-hero" v-if="banner" @click="tapBanner">
				<hx-img :src="banner.image" width="702rpx" height="210rpx" radius="24rpx" text="" />
				<view class="hx-hero-mask">
					<text class="hx-hero-title">{{ banner.title }}</text>
					<text class="hx-hero-sub" v-if="banner.subtitle">{{ banner.subtitle }}</text>
				</view>
			</view>

			<scroll-view scroll-x class="hx-subtabs" :show-scrollbar="false" v-if="subTabs.length">
				<text class="hx-subtab" :class="{ on: subTab === '' }" @click="pickTab('')">全部</text>
				<text class="hx-subtab" v-for="t in subTabs" :key="t.name" :class="{ on: subTab === t.name }" @click="pickTab(t.name)">{{ t.name }}</text>
			</scroll-view>

			<!-- 名人馆 -->
			<block v-if="template === 'PERSON'">
				<view class="hx-card hx-celebrity" v-for="p in items" :key="p.id" @click="go(p.id)">
					<hx-img :src="p.cover_image" width="150rpx" height="150rpx" round :text="p.title" />
					<view class="hx-celebrity-body">
						<text class="hx-celebrity-name">{{ p.title }}·</text>
						<view><text class="hx-tag" v-if="tagOf(p)">{{ tagOf(p) }}</text></view>
						<text class="hx-celebrity-text">{{ p.summary }}</text>
					</view>
					<image class="hx-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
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
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, openLink, contentUrl } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 栏目列表：名人馆（PERSON）/ 古迹（PLACE）/ 其他图文 */
	export default {
		data() {
			return {
				regionId: 0, column: '', title: '', withParent: 0, channels: CHANNELS, crumbs: [],
				template: '', banner: null, subTabs: [], subTab: '', items: [], page: 0, total: 1, loading: false, error: ''
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.column = String(e.column || '').toUpperCase()
			this.title = e.title ? decodeURIComponent(e.title) : ''
			// 村里同时看所属镇发布的（便民类栏目）
			this.withParent = e.with_parent === '1' ? 1 : 0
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
				return hxGet('Content&met=lists', { region_id: this.regionId, column: this.column, sub_tab: this.subTab, with_parent: this.withParent, page: p, rows: 20 }).then(d => {
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.total = d.total
					this.crumbs = d.breadcrumb || []
					if (p === 1) this.banner = (d.banners || [])[0] || null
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
			/** 名人馆标签：ext.tag（如「黄帝史官」），无则用副标题 */
			tagOf(p) {
				return (p.ext && p.ext.tag) || p.subtitle || ''
			},
			tapBanner() {
				if (this.banner) openLink(this, this.banner.link_type, this.banner.link_value)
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

	.hx-hero {
		position: relative;
		margin-bottom: 20rpx;
		border-radius: $hx-radius;
		overflow: hidden;
		box-shadow: 0 6rpx 20rpx rgba(30, 60, 35, .12);
	}

	.hx-hero-mask {
		position: absolute;
		left: 0;
		top: 0;
		right: 0;
		bottom: 0;
		padding: 0 32rpx;
		display: flex;
		flex-direction: column;
		justify-content: center;
		background: linear-gradient(90deg, rgba(14, 44, 22, .7) 0%, rgba(14, 44, 22, .35) 55%, rgba(0, 0, 0, 0) 85%);
	}

	.hx-hero-title {
		color: #fff;
		font-size: 40rpx;
		font-weight: bold;
		letter-spacing: 2rpx;
		text-shadow: 0 2rpx 8rpx rgba(0, 0, 0, .3);
	}

	.hx-hero-sub {
		margin-top: 6rpx;
		color: rgba(255, 255, 255, .92);
		font-size: $hx-fs-caption;
	}

	.hx-celebrity {
		display: flex;
		align-items: center;
		padding: 22rpx 24rpx;
	}

	.hx-celebrity-body {
		flex: 1;
		min-width: 0;
		margin: 0 16rpx 0 28rpx;
		display: flex;
		flex-direction: column;
		align-items: flex-start;
	}

	.hx-celebrity-name {
		font-size: $hx-fs-h2;
		font-weight: bold;
		margin-bottom: 8rpx;
	}

	.hx-celebrity .hx-tag {
		border-radius: 6rpx;
		font-size: $hx-fs-caption;
	}

	.hx-celebrity-text {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		margin-top: 10rpx;
		font-size: $hx-fs-body;
		line-height: 1.5;
		color: $hx-text-2;
	}

	.hx-arrow {
		flex: none;
		width: 30rpx;
		height: 30rpx;
		opacity: .7;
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
