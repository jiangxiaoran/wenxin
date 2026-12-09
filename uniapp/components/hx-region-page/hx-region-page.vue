<template>
	<view class="hx-page">
		<hx-nav :title="navTitle" :back="!isTab" :left-text="isTab ? homeName : ''" @left="goPicker" />

		<view v-if="loading && !page" class="hx-state">
			<uni-load-more status="loading" />
		</view>
		<view v-else-if="error && !page" class="hx-state">
			<text class="hx-state-text">{{ error }}</text>
			<view class="hx-btn-line" @click="load">重新加载</view>
		</view>

		<block v-if="page">
			<hx-head :channels="page.channels" :crumbs="page.breadcrumb" />

			<view class="hx-body">
				<block v-for="b in page.blocks" :key="b.id">

					<!-- 搜索 -->
					<view v-if="b.type === 'SEARCH'" class="hx-search" @click="goSearch">
						<uni-icons type="search" size="18" color="#999" />
						<text class="hx-search-ph">{{ b.data.placeholder || '搜索' }}</text>
						<view class="hx-search-btn">搜索</view>
					</view>

					<!-- 横幅 -->
					<view v-else-if="b.type === 'BANNER'" class="hx-banner">
						<swiper class="hx-banner-swiper" circular :autoplay="b.data.length > 1" interval="5000"
							:indicator-dots="b.data.length > 1" indicator-active-color="#fff" indicator-color="rgba(255,255,255,.5)">
							<swiper-item v-for="it in b.data" :key="it.id" @click="tapLink(it.link_type, it.link_value)">
								<view class="hx-banner-item">
									<hx-img :src="it.image" width="702rpx" height="260rpx" radius="24rpx" text="" />
									<view class="hx-banner-mask">
										<text class="hx-banner-title" v-if="it.title">{{ it.title }}</text>
										<text class="hx-banner-sub" v-if="it.subtitle">{{ it.subtitle }}</text>
									</view>
									<!-- #ifdef MP-WEIXIN -->
									<button class="hx-banner-share" open-type="share" v-if="it.show_share == 1" @click.stop>
										<uni-icons type="redo" size="20" color="#fff" />
									</button>
									<!-- #endif -->
								</view>
							</swiper-item>
						</swiper>
					</view>

					<!-- 简介 -->
					<view v-else-if="b.type === 'INTRO'" class="hx-card">
						<hx-title :title="b.title" />
						<text class="hx-text">{{ b.data.text }}</text>
					</view>

					<!-- 下辖村庄 -->
					<view v-else-if="b.type === 'SUB_REGIONS'" class="hx-card">
						<hx-title :title="b.title">
							<view class="hx-mode">
								<text class="on">列表模式</text>
								<text class="sep">|</text>
								<text @click="mapSoon">地图模式</text>
							</view>
						</hx-title>
						<view class="hx-mini-search" v-if="b.data.items.length > 0">
							<uni-icons type="search" size="14" color="#999" />
							<input v-model="villageKw" placeholder="搜索村庄名称" class="hx-mini-input" confirm-type="search" />
						</view>
						<scroll-view scroll-x class="hx-hscroll" @scroll="onVillageScroll">
							<view class="hx-village" v-for="v in filterVillages(b.data.items)" :key="v.id" @click="goRegion(v.id)">
								<hx-img :src="v.cover_image" width="230rpx" height="140rpx" radius="16rpx 16rpx 0 0" :text="v.name" />
								<view class="hx-village-body">
									<text class="hx-village-name">{{ v.name }}</text>
									<view class="hx-tags">
										<text class="hx-tag" v-for="t in v.tags.slice(0, 1)" :key="t.id"
											:style="{ color: t.text_color, background: t.bg_color }">{{ t.name }}</text>
									</view>
								</view>
							</view>
						</scroll-view>
						<view class="hx-dots" v-if="b.data.items.length > 3">
							<view class="hx-dot" v-for="n in dotCount(b.data.items.length)" :key="n" :class="{ on: n - 1 === villageDot }"></view>
						</view>
					</view>

					<!-- 文化专题大卡 -->
					<view v-else-if="b.type === 'CULTURE'" class="hx-culture">
						<view class="hx-culture-head">
							<text class="hx-culture-title">{{ b.title }}</text>
							<text class="hx-culture-sub" v-if="b.subtitle">{{ b.subtitle }}</text>
						</view>
						<view class="hx-culture-sec" v-for="s in b.data.sections" :key="s.code">
							<!-- 由来 -->
							<block v-if="s.code === 'ORIGIN'">
								<hx-title :title="s.content.title" more="查看" @more="goContent(s.content.id, s.content.title)" />
								<view class="hx-quote-line" @click="goContent(s.content.id, s.content.title)">
									<text class="hx-quote-mark">“</text>
									<text class="hx-text">{{ s.content.quote || s.content.summary }}</text>
								</view>
							</block>
							<!-- 沿革 -->
							<block v-else-if="s.code === 'HISTORY'">
								<hx-title :title="s.content.title" more="查看全部" @more="goContent(s.content.id, s.content.title)" />
								<view class="hx-timeline">
									<view class="hx-tl-node" v-for="it in timelineNodes(s.content.items, b.config.history_limit || 5)" :key="it.id">
										<view class="hx-tl-dot"></view>
										<text class="hx-tl-title">{{ it.title }}</text>
									</view>
								</view>
							</block>
							<!-- 名人 -->
							<block v-else-if="s.code === 'CELEBRITY'">
								<hx-title :title="s.name" :more="s.more ? '名人馆' : ''" @more="goList('CELEBRITY', s.name)" />
								<view class="hx-grid3">
									<view class="hx-person" v-for="p in s.items" :key="p.id" @click="goContent(p.id, s.name)">
										<hx-img :src="p.cover_image" width="72rpx" height="72rpx" round :text="p.title" />
										<view class="hx-person-info">
											<text class="hx-person-name">{{ p.title }}·</text>
											<text class="hx-person-sub">{{ p.subtitle }}</text>
										</view>
									</view>
								</view>
								<view class="hx-more-line" v-if="!s.more" @click="goList('CELEBRITY', s.name)">进入名人馆</view>
							</block>
							<!-- 古迹 -->
							<block v-else-if="s.code === 'RELIC'">
								<hx-title :title="s.name" more="全部" @more="goList('RELIC', s.name)" />
								<scroll-view scroll-x class="hx-hscroll">
									<view class="hx-relic" v-for="r in s.items" :key="r.id" @click="goContent(r.id, s.name)">
										<hx-img :src="r.cover_image" width="240rpx" height="160rpx" radius="12rpx" :text="r.title" />
										<text class="hx-relic-name">{{ r.title }}</text>
									</view>
								</scroll-view>
							</block>
							<!-- 非遗 -->
							<block v-else-if="s.code === 'HERITAGE'">
								<hx-title :title="s.name" />
								<view class="hx-heritage" v-for="h in s.items" :key="h.id" @click="goContent(h.id, s.name)">
									<text class="hx-heritage-level" v-if="h.ext && h.ext.level_text">{{ h.ext.level_text }}</text>
									<text class="hx-heritage-name">{{ h.title }}</text>
									<uni-icons type="arrowright" size="14" color="#999" />
								</view>
							</block>
						</view>
					</view>

					<!-- 村：由来（米黄卡） -->
					<view v-else-if="b.type === 'ORIGIN'" class="hx-card hx-beige">
						<hx-title :title="b.title || b.data.title" more="详情" @more="goContent(b.data.id, b.title)" />
						<text class="hx-text hx-clamp4" @click="goContent(b.data.id, b.title)">{{ b.data.quote || b.data.summary }}</text>
					</view>

					<!-- 村：历史沿革 -->
					<view v-else-if="b.type === 'TIMELINE'" class="hx-card hx-beige">
						<hx-title :title="b.title || b.data.title" more="查看全部" @more="goContent(b.data.id, b.title)" />
						<view class="hx-timeline">
							<view class="hx-tl-node" v-for="it in timelineNodes(b.data.items, b.config.limit || 6)" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
							</view>
						</view>
					</view>

					<!-- 村：历史名人 -->
					<view v-else-if="b.type === 'PERSON'" class="hx-card hx-beige">
						<hx-title :title="b.title" :more="b.data.more ? '更多' : ''" @more="goList('CELEBRITY', b.title)" />
						<view class="hx-grid2">
							<view class="hx-person-row" v-for="p in b.data.items" :key="p.id" @click="goContent(p.id, b.title)">
								<hx-img :src="p.cover_image" width="96rpx" height="96rpx" round :text="p.title" />
								<view class="hx-person-info">
									<text class="hx-person-name">{{ p.title }}</text>
									<text class="hx-person-sub">{{ p.subtitle || p.summary }}</text>
								</view>
							</view>
						</view>
					</view>

					<!-- 村：主要姓氏 -->
					<view v-else-if="b.type === 'SURNAME'" class="hx-card hx-beige">
						<hx-title :title="b.title" />
						<view class="hx-surnames">
							<view class="hx-surname" v-for="(s, i) in b.data.items" :key="i">
								<text class="hx-surname-char">{{ s.surname }}</text>
								<text class="hx-surname-note" v-if="s.note">{{ s.note }}</text>
							</view>
						</view>
						<text class="hx-caption" v-if="b.data.households || b.data.population">
							全村 {{ b.data.households || '-' }} 户 · {{ b.data.population || '-' }} 人{{ b.data.surname_note ? '，' + b.data.surname_note : '' }}
						</text>
					</view>

					<!-- 村：本村风貌 -->
					<view v-else-if="b.type === 'SCENE'" class="hx-card">
						<hx-title :title="b.title">
							<view class="hx-mode">
								<text class="on">列表模式</text>
								<text class="sep">|</text>
								<text @click="mapSoon">地图模式</text>
							</view>
						</hx-title>
						<view class="hx-grid2">
							<view class="hx-scene" v-for="sc in b.data.items" :key="sc.id" @click="goContent(sc.id, b.title)">
								<hx-img :src="sc.cover_image" width="100%" height="200rpx" radius="12rpx" :text="sc.title" />
								<text class="hx-scene-tag" v-if="sc.tag" :style="{ color: sc.tag.text_color, background: sc.tag.bg_color }">{{ sc.tag.name }}</text>
								<text class="hx-scene-name">{{ sc.title }}</text>
							</view>
						</view>
					</view>

					<!-- 荣誉资质 -->
					<view v-else-if="b.type === 'HONOR'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-honors">
							<view class="hx-honor" v-for="(h, i) in b.data" :key="h.id" :class="'lv-' + h.honor_level" :style="{ marginTop: (i % 2 ? 28 : 0) + 'rpx' }">
								<view class="hx-medal"><text>{{ h.badge_text || '荣誉' }}</text></view>
								<text class="hx-honor-name">{{ h.name }}</text>
							</view>
						</view>
					</view>

					<!-- 基本数据 -->
					<view v-else-if="b.type === 'STATS'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-stats">
							<view class="hx-stat" v-for="s in b.data" :key="s.id" :class="'st-' + s.style">
								<image v-if="s.icon" class="hx-stat-icon" :src="s.icon" mode="aspectFit" />
								<view class="hx-stat-main">
									<text class="hx-stat-label">{{ s.label }}</text>
									<view><text class="hx-stat-val">{{ s.value_text }}</text><text class="hx-stat-unit">{{ s.unit }}</text></view>
								</view>
							</view>
						</view>
					</view>

					<!-- 支柱产业 -->
					<view v-else-if="b.type === 'PILLAR'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-pillars">
							<view class="hx-pillar" v-for="p in b.data" :key="p.id" :style="{ background: p.bg_color || '#E3F0DD' }"
								@click="goContent(p.content_id, b.title)">
								<text class="hx-pillar-name">{{ p.name }}</text>
								<text class="hx-pillar-desc" v-if="p.description">{{ p.description }}</text>
								<image v-if="p.icon" class="hx-pillar-icon" :src="p.icon" mode="aspectFit" />
							</view>
						</view>
					</view>

					<!-- 重点发展赛道 -->
					<view v-else-if="b.type === 'TRACK'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-tracks">
							<view class="hx-track" v-for="t in b.data" :key="t.id" @click="goContent(t.content_id, b.title)">{{ t.name }}</view>
						</view>
					</view>

					<!-- 宫格入口 -->
					<view v-else-if="b.type === 'ENTRY_GRID'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-entries">
							<view class="hx-entry" v-for="e in b.data" :key="e.id" @click="tapLink(e.link_type, e.link_value, e.need_login)">
								<view class="hx-entry-icon" :style="{ background: e.icon_bg || '#2EA353' }">
									<image v-if="e.icon" :src="e.icon" mode="aspectFit" class="hx-entry-img" />
									<text v-else class="hx-entry-char">{{ e.name.slice(0, 1) }}</text>
								</view>
								<text class="hx-entry-name">{{ e.name }}</text>
							</view>
						</view>
					</view>

					<!-- 镇级排行榜（横滑） -->
					<view v-else-if="b.type === 'BOARD_SLIDER'" class="hx-card">
						<hx-title :title="b.title" />
						<scroll-view scroll-x class="hx-hscroll">
							<view class="hx-board" v-for="bd in b.data" :key="bd.id">
								<view class="hx-board-head">
									<text class="hx-board-name">{{ bd.name }}</text>
									<text class="hx-board-period" v-if="bd.period_label">{{ bd.period_label }}</text>
								</view>
								<view class="hx-board-row" v-for="m in bd.top" :key="m.id">
									<view class="hx-rank" :class="'r' + m.rank">{{ m.rank }}</view>
									<hx-img :src="m.avatar" width="64rpx" height="64rpx" round :text="m.name" />
									<view class="hx-board-info">
										<text class="hx-board-person">{{ m.name }}</text>
										<text class="hx-board-title">{{ m.title }}</text>
									</view>
									<text class="hx-board-votes" v-if="m.vote_count > 0">{{ m.vote_count }}票</text>
								</view>
							</view>
						</scroll-view>
					</view>

					<!-- 村级荣誉榜（Tab） -->
					<view v-else-if="b.type === 'VILLAGE_BOARD'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-seg">
							<text v-for="(bd, i) in b.data" :key="bd.id" class="hx-seg-item" :class="{ on: i === boardTab }" @click="boardTab = i">{{ bd.name }}</text>
						</view>
						<block v-if="b.data[boardTab]">
							<view class="hx-board-row big" v-for="m in b.data[boardTab].top" :key="m.id">
								<view class="hx-rank" :class="'r' + m.rank">{{ m.rank }}</view>
								<hx-img :src="m.avatar" width="80rpx" height="80rpx" round :text="m.name" />
								<view class="hx-board-info">
									<text class="hx-board-person">{{ m.name }}</text>
									<text class="hx-board-title">{{ m.title }}</text>
								</view>
								<view class="hx-stars" v-if="m.star_level > 0">
									<uni-icons v-for="n in m.star_level" :key="n" type="star-filled" size="14" color="#C88729" />
								</view>
							</view>
						</block>
					</view>
				</block>

				<view class="hx-foot" v-if="page.blocks.length === 0">该区域内容正在建设中</view>
				<view class="hx-foot" v-else>内容由{{ page.region.name }}提供 · 如有疏漏欢迎指正</view>
			</view>
		</block>
	</view>
</template>

<script>
	import { hxGet, openLink, openPage, regionUrl, contentUrl, listUrl, toast } from '@/common/hometown.js'

	/**
	 * 镇街 / 村首页（家乡 Tab 与分包 region 页共用）
	 * 数据：index.php?ctl=Hometown_Page&met=region&region_id=
	 */
	export default {
		name: 'hx-region-page',
		props: {
			regionId: { type: [Number, String], default: 0 },
			isTab: { type: Boolean, default: false },
			homeName: { type: String, default: '' }
		},
		data() {
			return { page: null, loading: false, error: '', villageKw: '', villageDot: 0, boardTab: 0 }
		},
		computed: {
			navTitle() {
				if (!this.page) return '家乡'
				return this.page.region.page_title || this.page.region.name
			}
		},
		watch: {
			regionId() {
				this.load()
			}
		},
		mounted() {
			if (this.regionId !== '' && this.regionId !== null) this.load()
		},
		methods: {
			load() {
				this.loading = true
				this.error = ''
				return hxGet('Page&met=region', { region_id: this.regionId || 0 }).then(d => {
					this.page = d
					this.boardTab = 0
					this.$emit('loaded', d)
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
					if (this.page) toast(this.error)
				}).finally(() => {
					this.loading = false
				})
			},
			goSearch() {
				openPage('/pages/hometown/search?region_id=' + this.page.region.id)
			},
			goPicker() {
				openPage('/pages/hometown/picker')
			},
			goRegion(id) {
				openPage(regionUrl(id))
			},
			goContent(id, crumb) {
				if (id > 0) openPage(contentUrl(id, crumb))
			},
			goList(column, title) {
				openPage(listUrl(this.page.region.id, column, title))
			},
			tapLink(type, value, needLogin) {
				openLink(this, type, value, needLogin)
			},
			mapSoon() {
				toast('地图模式即将开放')
			},
			filterVillages(list) {
				const kw = (this.villageKw || '').trim()
				return kw ? list.filter(v => v.name.indexOf(kw) > -1) : list
			},
			dotCount(n) {
				return Math.max(1, n - 2)
			},
			onVillageScroll(e) {
				// 卡片宽 230 + 间距 16（rpx）
				const w = uni.upx2px(246)
				this.villageDot = Math.round(e.detail.scrollLeft / w)
			},
			timelineNodes(items, limit) {
				return (items || []).filter(i => i.item_type === 'NODE').slice(0, limit)
			}
		}
	}
</script>

<style lang="scss">
	.hx-page {
		min-height: 100vh;
		background: $hx-page-bg;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.hx-state {
		padding: 200rpx 0;
		text-align: center;
	}

	.hx-state-text {
		display: block;
		color: $hx-text-2;
		margin-bottom: 30rpx;
	}

	.hx-btn-line {
		display: inline-block;
		padding: 0 48rpx;
		height: 72rpx;
		line-height: 72rpx;
		border-radius: 36rpx;
		border: 2rpx solid $mainColor;
		color: $mainColor;
	}

	.hx-body {
		padding: 4rpx $hx-gap 40rpx;
	}

	.hx-card {
		margin-top: 20rpx;
		padding: $hx-card-pad;
		border-radius: $hx-radius;
		background: $hx-card-bg;
		box-shadow: $hx-shadow;
	}

	.hx-beige {
		background: $hx-culture-bg;
	}

	.hx-text {
		display: block;
		font-size: $hx-fs-body;
		line-height: 1.75;
		color: #333;
		text-align: justify;
	}

	.hx-clamp4 {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 4;
		overflow: hidden;
	}

	.hx-caption {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	/* 搜索 */
	.hx-search {
		display: flex;
		align-items: center;
		height: 80rpx;
		margin-top: 20rpx;
		padding: 0 10rpx 0 28rpx;
		border-radius: 40rpx;
		background: #fff;
	}

	.hx-search-ph {
		flex: 1;
		margin-left: 12rpx;
		color: $hx-text-3;
		font-size: $hx-fs-body;
	}

	.hx-search-btn {
		width: 120rpx;
		height: 60rpx;
		line-height: 56rpx;
		text-align: center;
		border-radius: 30rpx;
		border: 2rpx solid $mainColor;
		box-sizing: border-box;
		color: $mainColor;
		font-size: $hx-fs-caption;
	}

	/* 横幅 */
	.hx-banner {
		margin-top: 20rpx;
	}

	.hx-banner-swiper {
		height: 260rpx;
		border-radius: $hx-radius;
		overflow: hidden;
	}

	.hx-banner-item {
		position: relative;
		height: 260rpx;
	}

	.hx-banner-mask {
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		top: 0;
		display: flex;
		flex-direction: column;
		justify-content: flex-end;
		padding: 0 32rpx 32rpx;
		border-radius: $hx-radius;
		background: linear-gradient(60deg, rgba(0, 0, 0, .45) 0%, rgba(0, 0, 0, 0) 70%);
	}

	.hx-banner-title {
		color: #fff;
		font-size: $hx-fs-h0;
		font-weight: bold;
		letter-spacing: 4rpx;
	}

	.hx-banner-sub {
		margin-top: 8rpx;
		color: rgba(255, 255, 255, .92);
		font-size: $hx-fs-caption;
	}

	.hx-banner-share {
		position: absolute;
		right: 20rpx;
		top: 20rpx;
		width: 80rpx;
		height: 80rpx;
		padding: 0;
		border-radius: 50%;
		background: $mainColor;
		display: flex;
		align-items: center;
		justify-content: center;

		&::after {
			border: none;
		}
	}

	/* 列表/地图切换 */
	.hx-mode {
		font-size: $hx-fs-caption;
		color: $hx-text-3;

		.on {
			color: $hx-green-text;
			font-weight: bold;
		}

		.sep {
			margin: 0 10rpx;
			color: #ddd;
		}
	}

	.hx-mini-search {
		display: flex;
		align-items: center;
		height: 60rpx;
		padding: 0 20rpx;
		margin-bottom: 20rpx;
		border-radius: 30rpx;
		background: #F5F5F3;
	}

	.hx-mini-input {
		flex: 1;
		margin-left: 10rpx;
		font-size: $hx-fs-caption;
	}

	.hx-hscroll {
		white-space: nowrap;
		width: 100%;
	}

	/* 村庄卡 */
	.hx-village {
		display: inline-block;
		vertical-align: top;
		width: 230rpx;
		height: 250rpx;
		margin-right: 16rpx;
		border-radius: 16rpx;
		background: #fff;
		box-shadow: 0 2rpx 10rpx rgba(0, 0, 0, .06);
		overflow: hidden;
	}

	.hx-village-body {
		padding: 10rpx 14rpx;
	}

	.hx-village-name {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}

	.hx-tags {
		margin-top: 6rpx;
		white-space: nowrap;
		overflow: hidden;
	}

	.hx-tag {
		display: inline-block;
		height: 36rpx;
		line-height: 36rpx;
		padding: 0 12rpx;
		border-radius: 6rpx;
		font-size: 22rpx;
		margin-right: 8rpx;
	}

	.hx-dots {
		display: flex;
		justify-content: center;
		margin-top: 20rpx;
	}

	.hx-dot {
		width: 8rpx;
		height: 8rpx;
		border-radius: 4rpx;
		margin: 0 5rpx;
		background: #D5D5D5;

		&.on {
			width: 24rpx;
			background: $mainColor;
		}
	}

	/* 文化专题 */
	.hx-culture {
		margin-top: 20rpx;
		padding: 36rpx $hx-card-pad $hx-card-pad;
		border-radius: $hx-radius;
		background: $hx-culture-bg;
		box-shadow: $hx-shadow;
		border: 2rpx solid #EADFC8;
	}

	.hx-culture-head {
		text-align: center;
		margin-bottom: 12rpx;
	}

	.hx-culture-title {
		display: block;
		font-size: $hx-fs-h0;
		font-weight: 900;
		color: #3B2E1A;
		letter-spacing: 6rpx;
		font-family: "Source Han Serif SC", "Noto Serif SC", "Songti SC", "SimSun", serif;
	}

	.hx-culture-sub {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: #8A7A5C;
	}

	.hx-culture-sec {
		margin-top: 24rpx;
		padding: 24rpx;
		border-radius: 16rpx;
		background: rgba(255, 255, 255, .7);
	}

	.hx-timeline {
		position: relative;
		padding-left: 32rpx;

		&::before {
			content: '';
			position: absolute;
			left: 6rpx;
			top: 14rpx;
			bottom: 14rpx;
			width: 4rpx;
			background: $hx-green-dark;
			opacity: .6;
		}
	}

	.hx-tl-node {
		position: relative;
		padding: 10rpx 0;
	}

	.hx-tl-dot {
		position: absolute;
		left: -34rpx;
		top: 22rpx;
		width: 16rpx;
		height: 16rpx;
		border-radius: 50%;
		background: $hx-green-dark;
	}

	.hx-tl-title {
		font-size: $hx-fs-body;
		color: #333;
	}

	.hx-grid3 {
		display: flex;
		flex-wrap: wrap;
	}

	.hx-person {
		width: 33.33%;
		display: flex;
		align-items: center;
		margin-bottom: 24rpx;

		.hx-person-info {
			margin-left: 10rpx;
		}

		.hx-person-name {
			font-size: 26rpx;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	}

	.hx-person-name {
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.hx-quote-line {
		position: relative;
		padding-left: 40rpx;
	}

	.hx-quote-mark {
		position: absolute;
		left: 0;
		top: -6rpx;
		font-size: 56rpx;
		line-height: 1;
		font-weight: bold;
		color: $hx-green-dark;
		font-family: serif;
	}

	.hx-person-sub {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
		max-width: 100%;
	}

	.hx-more-line {
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.hx-relic {
		display: inline-block;
		vertical-align: top;
		width: 240rpx;
		margin-right: 16rpx;
	}

	.hx-relic-name {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		text-align: center;
	}

	.hx-heritage {
		display: flex;
		align-items: center;
		padding: 18rpx 20rpx;
		margin-bottom: 12rpx;
		border-radius: 12rpx;
		background: #FBEDE3;
	}

	.hx-heritage-level {
		flex: none;
		padding: 0 12rpx;
		height: 36rpx;
		line-height: 36rpx;
		border-radius: 6rpx;
		font-size: 22rpx;
		color: #fff;
		background: $hx-orange;
		margin-right: 12rpx;
	}

	.hx-heritage-name {
		flex: 1;
		font-size: $hx-fs-body;
	}

	/* 村：名人 2 列 */
	.hx-grid2 {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.hx-person-row {
		width: 48.5%;
		display: flex;
		align-items: center;
		padding: 16rpx;
		margin-bottom: 16rpx;
		border-radius: 16rpx;
		background: rgba(255, 255, 255, .75);
		box-sizing: border-box;
	}

	.hx-person-info {
		flex: 1;
		min-width: 0;
		margin-left: 14rpx;
		display: flex;
		flex-direction: column;

		.hx-person-name {
			margin-top: 0;
		}
	}

	/* 姓氏 */
	.hx-surnames {
		display: flex;
		flex-wrap: wrap;
	}

	.hx-surname {
		display: flex;
		align-items: center;
		height: 64rpx;
		padding: 0 24rpx;
		margin: 0 16rpx 16rpx 0;
		border-radius: 32rpx;
		background: $hx-green-tag-bg;
	}

	.hx-surname-char {
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-text;
	}

	.hx-surname-note {
		margin-left: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	/* 风貌 */
	.hx-scene {
		position: relative;
		width: 48.5%;
		margin-bottom: 20rpx;
	}

	.hx-scene-tag {
		position: absolute;
		left: 12rpx;
		top: 12rpx;
		padding: 0 12rpx;
		height: 36rpx;
		line-height: 36rpx;
		border-radius: 6rpx;
		font-size: 22rpx;
	}

	.hx-scene-name {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: #333;
	}

	/* 荣誉 */
	.hx-honors {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-around;
	}

	.hx-honor {
		width: 30%;
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 16rpx;
	}

	.hx-medal {
		width: 120rpx;
		height: 120rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		background: radial-gradient(circle, #F6D58A 0%, #D9A441 70%, #C88729 100%);
		box-shadow: 0 4rpx 10rpx rgba(200, 135, 41, .35);

		text {
			width: 84rpx;
			text-align: center;
			font-size: 22rpx;
			font-weight: bold;
			color: #7A4B0C;
			line-height: 1.2;
		}
	}

	.lv-PROVINCE .hx-medal {
		background: radial-gradient(circle, #E9EDF0 0%, #BFC5CA 70%, #9EA3A8 100%);

		text {
			color: #4C5157;
		}
	}

	.lv-CITY .hx-medal,
	.lv-COUNTY .hx-medal {
		background: radial-gradient(circle, #F3C7A5 0%, #D08A5A 70%, #B4693A 100%);

		text {
			color: #5E2E10;
		}
	}

	.hx-honor-name {
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		color: #333;
		text-align: center;
	}

	/* 数据 */
	.hx-stats {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.hx-stat-icon {
		width: 64rpx;
		height: 64rpx;
		margin-right: 16rpx;
		flex: none;
	}

	.hx-stat-main {
		flex: 1;
		min-width: 0;
	}

	.hx-stat {
		display: flex;
		align-items: center;
		width: 48.5%;
		padding: 20rpx 24rpx;
		margin-bottom: 20rpx;
		border-radius: 16rpx;
		box-sizing: border-box;
		background: $hx-stat-green;
		color: #fff;

		&.st-LIGHT {
			background: $hx-green-tag-bg;
			color: $hx-green-text;
		}

		&.st-PLAIN {
			background: #fff;
			color: $hx-text-1;
		}
	}

	.hx-stat-val {
		font-size: 52rpx;
		font-weight: bold;
		font-variant-numeric: tabular-nums;
	}

	.hx-stat-unit {
		margin-left: 6rpx;
		font-size: $hx-fs-caption;
	}

	.hx-stat-label {
		display: block;
		margin-bottom: 2rpx;
		font-size: $hx-fs-caption;
		opacity: .9;
	}

	/* 产业 */
	.hx-pillars {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.hx-pillar {
		position: relative;
		width: 48.5%;
		height: 150rpx;
		padding: 24rpx;
		margin-bottom: 20rpx;
		border-radius: 16rpx;
		box-sizing: border-box;
		overflow: hidden;
	}

	.hx-pillar-name {
		display: block;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-text-1;
	}

	.hx-pillar-desc {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-pillar-icon {
		position: absolute;
		right: 12rpx;
		bottom: 8rpx;
		width: 96rpx;
		height: 96rpx;
	}

	.hx-tracks {
		display: flex;
		justify-content: space-between;
	}

	.hx-track {
		flex: 1;
		margin: 0 8rpx;
		height: 72rpx;
		line-height: 72rpx;
		text-align: center;
		border-radius: 36rpx;
		background: $hx-green-tag-bg;
		color: $hx-green-text;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	/* 宫格 */
	.hx-entries {
		display: flex;
		flex-wrap: wrap;
	}

	.hx-entry {
		width: 33.33%;
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 28rpx;
	}

	.hx-entry-icon {
		width: 88rpx;
		height: 88rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.hx-entry-img {
		width: 52rpx;
		height: 52rpx;
	}

	.hx-entry-char {
		color: #fff;
		font-size: 36rpx;
		font-weight: bold;
	}

	.hx-entry-name {
		margin-top: 12rpx;
		font-size: 26rpx;
		color: #333;
	}

	/* 榜单 */
	.hx-board {
		display: inline-block;
		vertical-align: top;
		width: 440rpx;
		margin-right: 20rpx;
		padding: 20rpx;
		border-radius: 16rpx;
		background: linear-gradient(180deg, #EEF6EF 0%, #fff 60%);
		box-sizing: border-box;
		white-space: normal;
	}

	.hx-board-head {
		display: flex;
		align-items: center;
		margin-bottom: 10rpx;
	}

	.hx-board-name {
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-dark;
	}

	.hx-board-period {
		margin-left: auto;
		font-size: 22rpx;
		color: $hx-text-3;
	}

	.hx-board-row {
		display: flex;
		align-items: center;
		padding: 10rpx 0;

		&.big {
			padding: 18rpx 0;
			border-bottom: 1rpx solid #f0f0f0;
		}
	}

	.hx-rank {
		width: 40rpx;
		height: 40rpx;
		line-height: 40rpx;
		margin-right: 12rpx;
		border-radius: 50%;
		text-align: center;
		font-size: 24rpx;
		font-weight: bold;
		color: #fff;
		background: #ccc;
		flex: none;

		&.r1 {
			background: $hx-gold;
		}

		&.r2 {
			background: $hx-silver;
		}

		&.r3 {
			background: $hx-bronze;
		}
	}

	.hx-board-info {
		flex: 1;
		min-width: 0;
		margin-left: 14rpx;
		display: flex;
		flex-direction: column;
	}

	.hx-board-person {
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.hx-board-title {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-board-votes {
		font-size: $hx-fs-caption;
		color: $hx-green-dark;
		font-weight: bold;
	}

	.hx-seg {
		display: flex;
		padding: 6rpx;
		margin-bottom: 10rpx;
		border-radius: 12rpx;
		background: #F3F3F1;
	}

	.hx-seg-item {
		flex: 1;
		height: 60rpx;
		line-height: 60rpx;
		text-align: center;
		border-radius: 10rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-stars {
		display: flex;
	}

	.hx-foot {
		padding: 40rpx 0 20rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
