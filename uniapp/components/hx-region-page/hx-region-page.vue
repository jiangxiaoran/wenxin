<template>
	<view class="hx-page hx-rp">
		<hx-nav :title="navTitle" :left-text="isTab ? homeName : ''" :back-url="isTab ? '/pages/index/index' : '/pages/index/hometown'" @left="goPicker" />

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
					<view v-if="b.type === 'SEARCH'" class="hx-search" :class="{ plain: isVillage }" @click="goSearch">
						<image class="hx-search-icon" src="/static/hometown/search.png" mode="aspectFit" />
						<text class="hx-search-ph">{{ b.data.placeholder || (isVillage ? '搜索本村服务' : '搜索镇街/村庄') }}</text>
						<view class="hx-search-btn" v-if="!isVillage">搜索</view>
					</view>

					<!-- 横幅 -->
					<view v-else-if="b.type === 'BANNER'" class="hx-banner">
						<swiper class="hx-banner-swiper" circular :autoplay="b.data.length > 1" interval="5000"
							:indicator-dots="b.data.length > 1" indicator-active-color="#fff" indicator-color="rgba(255,255,255,.5)">
							<swiper-item v-for="it in b.data" :key="it.id" @click="tapLink(it.link_type, it.link_value)">
								<view class="hx-banner-item">
									<hx-img :src="it.image" width="702rpx" height="200rpx" radius="24rpx" text="" />
									<view class="hx-banner-mask">
										<text class="hx-banner-title" v-if="it.title">{{ it.title }}</text>
										<text class="hx-banner-sub" v-if="it.subtitle">{{ it.subtitle }}</text>
									</view>
									<!-- #ifdef MP-WEIXIN -->
									<button class="hx-banner-share" open-type="share" v-if="it.show_share == 1" @click.stop>
										<uni-icons type="redo" size="18" color="#fff" />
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
								<text class="sep"></text>
								<text @click="goMap('VILLAGES', b.data.map_open)">地图模式</text>
							</view>
						</hx-title>
						<view class="hx-mini-search" v-if="b.data.items.length > 0">
							<image class="hx-mini-icon" src="/static/hometown/search.png" mode="aspectFit" />
							<input v-model="villageKw" placeholder="搜索村庄名称" placeholder-class="hx-ph" class="hx-mini-input" confirm-type="search" />
						</view>
						<scroll-view scroll-x class="hx-hscroll hx-bleed" :show-scrollbar="false" @scroll="onVillageScroll">
							<view class="hx-village" v-for="v in filterVillages(b.data.items)" :key="v.id" @click="goRegion(v.id)">
								<hx-img :src="v.cover_image" width="208rpx" height="128rpx" radius="16rpx 16rpx 0 0" :text="v.name" />
								<view class="hx-village-body">
									<text class="hx-village-name">{{ v.name }}</text>
									<text class="hx-chip" v-for="t in v.tags.slice(0, 1)" :key="t.id"
										:style="{ color: t.text_color, background: t.bg_color }">{{ t.name }}</text>
								</view>
							</view>
							<view class="hx-hscroll-end"></view>
						</scroll-view>
						<view class="hx-dots" v-if="b.data.items.length > 3">
							<view class="hx-dot" v-for="n in dotCount(b.data.items.length)" :key="n" :class="{ on: n - 1 === villageDot }"></view>
						</view>
					</view>

					<!-- 文化专题大卡（镇） -->
					<view v-else-if="b.type === 'CULTURE'" class="hx-culture">
						<image class="hx-culture-deco" src="/static/hometown/deco-mountain.png" mode="aspectFit" />
						<view class="hx-culture-head">
							<view class="hx-culture-title-row">
								<image class="hx-culture-icon" src="/static/hometown/sec-scroll.png" mode="aspectFit" />
								<text class="hx-culture-title">{{ b.title }}</text>
							</view>
							<text class="hx-culture-sub" v-if="b.subtitle">{{ b.subtitle }}</text>
						</view>
						<view class="hx-culture-sec" v-for="s in b.data.sections" :key="s.code">
							<!-- 由来 -->
							<block v-if="s.code === 'ORIGIN'">
								<hx-title :title="s.content.title" icon="scroll" small />
								<view class="hx-quote-line" @click="goContent(s.content.id, s.content.title)">
									<image class="hx-quote-mark" src="/static/hometown/quote-l.png" mode="aspectFit" />
									<text class="hx-text">{{ s.content.quote || s.content.summary }}</text>
								</view>
							</block>
							<!-- 沿革 -->
							<block v-else-if="s.code === 'HISTORY'">
								<hx-title :title="s.content.title" icon="scroll" small more="全部" @more="goContent(s.content.id, s.content.title)" />
								<view class="hx-timeline" @click="goContent(s.content.id, s.content.title)">
									<view class="hx-tl-node" v-for="it in timelineNodes(s.content.items, b.config.history_limit || 5, b.config.history_eras)" :key="it.id">
										<view class="hx-tl-dot"></view>
										<text class="hx-tl-title">{{ it.title }}</text>
									</view>
								</view>
							</block>
							<!-- 名人 -->
							<block v-else-if="s.code === 'CELEBRITY'">
								<hx-title :title="s.name" icon="person" small :more="s.more ? '名人馆' : ''" @more="goList('CELEBRITY', s.name)" />
								<view class="hx-grid3">
									<view class="hx-person" v-for="p in s.items" :key="p.id" @click="goContent(p.id, s.name)">
										<hx-img :src="p.cover_image" width="68rpx" height="68rpx" round :text="p.title" />
										<view class="hx-person-info">
											<text class="hx-person-name">{{ p.title }}·</text>
											<text class="hx-person-sub">{{ p.subtitle }}</text>
										</view>
									</view>
								</view>
							</block>
							<!-- 古迹 -->
							<block v-else-if="s.code === 'RELIC'">
								<hx-title :title="s.name" icon="temple" small :more="s.more ? '全部' : ''" @more="goList('RELIC', s.name)" />
								<scroll-view scroll-x class="hx-hscroll" :show-scrollbar="false">
									<view class="hx-relic" v-for="r in s.items" :key="r.id" @click="goContent(r.id, s.name)">
										<hx-img :src="r.cover_image" width="216rpx" height="148rpx" radius="12rpx" :text="r.title" />
										<text class="hx-relic-name">{{ r.title }}</text>
									</view>
								</scroll-view>
							</block>
							<!-- 非遗 -->
							<block v-else-if="s.code === 'HERITAGE'">
								<hx-title :title="s.name" icon="knot" small />
								<view class="hx-heritage" v-for="h in s.items" :key="h.id" @click="goContent(h.id, s.name)">
									<text class="hx-heritage-level" v-if="h.ext && h.ext.level_text">{{ h.ext.level_text }}</text>
									<text class="hx-heritage-name">{{ h.title }}<text class="hx-heritage-note" v-if="h.ext && h.ext.level_text">（{{ h.ext.level_text }}）</text></text>
									<image class="hx-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
								</view>
							</block>
						</view>
					</view>

					<!-- 村：由来 -->
					<view v-else-if="b.type === 'ORIGIN'" class="hx-card hx-paper" @click="goContent(b.data.id, b.title || b.data.title)">
						<hx-title :title="b.title || b.data.title" icon="scroll" />
						<text class="hx-text hx-clamp4">{{ b.data.quote || b.data.summary }}</text>
					</view>

					<!-- 村：历史沿革 -->
					<view v-else-if="b.type === 'TIMELINE'" class="hx-card hx-paper">
						<hx-title :title="b.title || b.data.title" icon="scroll" more="全部" @more="goContent(b.data.id, b.title || b.data.title)" />
						<view class="hx-timeline" @click="goContent(b.data.id, b.title || b.data.title)">
							<view class="hx-tl-node" v-for="it in timelineNodes(b.data.items, b.config.limit || 6, b.config.eras)" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
							</view>
						</view>
					</view>

					<!-- 村：历史名人 -->
					<view v-else-if="b.type === 'PERSON'" class="hx-card hx-paper">
						<hx-title :title="b.title" icon="person" :more="b.data.more ? '更多' : ''" @more="goList('CELEBRITY', b.title)" />
						<view class="hx-grid2">
							<view class="hx-person-row" v-for="p in b.data.items" :key="p.id" @click="goContent(p.id, b.title)">
								<hx-img :src="p.cover_image" width="88rpx" height="88rpx" round :text="p.title" />
								<view class="hx-person-info">
									<text class="hx-person-name big">{{ p.title }}·</text>
									<text class="hx-person-sub">{{ p.subtitle || p.summary }}</text>
								</view>
							</view>
						</view>
					</view>

					<!-- 村：主要姓氏 -->
					<view v-else-if="b.type === 'SURNAME'" class="hx-card hx-paper">
						<hx-title :title="b.title" icon="book" />
						<view class="hx-surnames">
							<view class="hx-surname" v-for="(s, i) in b.data.items" :key="i">
								<text class="hx-surname-char">{{ s.surname }}</text>
								<text class="hx-surname-note" v-if="s.note">（{{ s.note }}）</text>
							</view>
						</view>
						<text class="hx-caption" v-if="b.data.households || b.data.population">
							全村 {{ b.data.households || '-' }} 户、{{ b.data.population || '-' }} 人{{ b.data.surname_note ? '，' + b.data.surname_note : '' }}
						</text>
					</view>

					<!-- 村：本村风貌 -->
					<view v-else-if="b.type === 'SCENE'" class="hx-card">
						<hx-title :title="b.title">
							<view class="hx-mode tabs">
								<text class="on">列表模式</text>
								<text @click="goMap('SCENE', b.data.map_open)">地图模式</text>
							</view>
						</hx-title>
						<view class="hx-grid2">
							<view class="hx-scene" v-for="sc in b.data.items" :key="sc.id" @click="goContent(sc.id, b.title)">
								<hx-img :src="sc.cover_image" width="100%" height="168rpx" radius="14rpx" :text="sc.title" />
								<view class="hx-scene-foot">
									<text class="hx-scene-name">{{ sc.title }}</text>
									<text class="hx-chip" v-if="sc.tag" :style="{ color: sc.tag.text_color, background: sc.tag.bg_color }">{{ sc.tag.name }}</text>
								</view>
							</view>
						</view>
					</view>

					<!-- 荣誉资质 -->
					<view v-else-if="b.type === 'HONOR'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-honors">
							<view class="hx-honor" v-for="(h, i) in b.data" :key="h.id" :class="'lv-' + h.honor_level" :style="{ marginTop: (i % 2 ? 8 : 0) + 'rpx' }">
								<view class="hx-medal">
									<image class="hx-medal-img" :src="'/static/hometown/' + medalOf(h.honor_level) + '.png'" mode="aspectFit" />
									<text class="hx-medal-text">{{ h.badge_text || '荣誉' }}</text>
								</view>
								<text class="hx-honor-name">{{ h.name }}</text>
							</view>
						</view>
					</view>

					<!-- 基本数据 -->
					<view v-else-if="b.type === 'STATS'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-stats">
							<view class="hx-stat" v-for="(s, i) in b.data" :key="s.id" :class="'st-' + s.style">
								<image class="hx-stat-icon" :src="s.icon || defIcon('stat', i)" mode="aspectFit" />
								<view class="hx-stat-main">
									<text class="hx-stat-label">{{ s.label }}</text>
									<view class="hx-stat-line"><text class="hx-stat-val">{{ s.value_text }}</text><text class="hx-stat-unit">{{ s.unit }}</text></view>
								</view>
							</view>
						</view>
					</view>

					<!-- 支柱产业 -->
					<view v-else-if="b.type === 'PILLAR'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-pillars">
							<view class="hx-pillar" v-for="(p, i) in b.data" :key="p.id" :style="{ background: p.bg_color || '#E3F0DD' }"
								@click="goContent(p.content_id, b.title)">
								<view class="hx-pillar-main">
									<text class="hx-pillar-name" :style="{ color: ink(p.bg_color || '#E3F0DD') }">{{ p.name }}</text>
									<text class="hx-pillar-desc" v-if="p.description">{{ p.description }}</text>
								</view>
								<image class="hx-pillar-icon" :src="p.icon || defIcon('pillar', i)" mode="aspectFit" />
							</view>
						</view>
					</view>

					<!-- 重点发展赛道 -->
					<view v-else-if="b.type === 'TRACK'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-tracks">
							<view class="hx-track" v-for="(t, i) in b.data" :key="t.id" @click="goContent(t.content_id, b.title)">
								<image class="hx-track-icon" :src="t.icon || defIcon('track', i)" mode="aspectFit" />
								<text>{{ t.name }}</text>
							</view>
						</view>
					</view>

					<!-- 宫格入口 -->
					<view v-else-if="b.type === 'ENTRY_GRID'" class="hx-card">
						<hx-title :title="b.title" />
						<view class="hx-entries">
							<view class="hx-entry" v-for="e in b.data" :key="e.id" @click="tapLink(e.link_type, e.link_value, e.need_login)">
								<view class="hx-entry-icon" :style="{ background: e.icon_bg || '#2EA353' }">
									<image :src="e.icon || entryIcon(e.name)" mode="aspectFit" class="hx-entry-img" />
								</view>
								<text class="hx-entry-name">{{ e.name }}</text>
							</view>
						</view>
					</view>

					<!-- 镇级排行榜（横滑） -->
					<view v-else-if="b.type === 'BOARD_SLIDER'" class="hx-card">
						<hx-title :title="b.title" />
						<scroll-view scroll-x class="hx-hscroll hx-bleed" :show-scrollbar="false" @scroll="onBoardScroll">
							<view class="hx-board" v-for="bd in b.data" :key="bd.id" @click="openBoard(bd.id)">
								<text class="hx-board-name">{{ bd.name }}</text>
								<view class="hx-board-row" v-for="m in bd.top" :key="m.id">
									<hx-img :src="m.avatar" width="60rpx" height="60rpx" round :text="m.name" />
									<view class="hx-board-info">
										<text class="hx-board-person">{{ m.name }}</text>
										<text class="hx-board-title">{{ m.title }}</text>
									</view>
									<image v-if="m.rank <= 3" class="hx-rank-img" :src="'/static/hometown/rank-' + m.rank + '.png'" mode="aspectFit" />
									<text v-else class="hx-rank-no">{{ m.rank }}</text>
								</view>
							</view>
							<view class="hx-hscroll-end"></view>
						</scroll-view>
						<view class="hx-dots" v-if="b.data.length > 2">
							<view class="hx-dot" v-for="n in b.data.length - 1" :key="n" :class="{ on: n - 1 === boardDot }"></view>
						</view>
					</view>

					<!-- 村级荣誉榜（Tab） -->
					<view v-else-if="b.type === 'VILLAGE_BOARD'" class="hx-card">
						<hx-title :title="b.title" more="查看全部" @more="openBoard(b.data[boardTab] && b.data[boardTab].id)" />
						<view class="hx-vtabs">
							<view v-for="(bd, i) in b.data" :key="bd.id" class="hx-vtab" :class="{ on: i === boardTab }" @click="boardTab = i">
								<text>{{ bd.name }}</text>
								<view class="hx-vtab-line" v-if="i === boardTab"></view>
							</view>
						</view>
						<block v-if="b.data[boardTab]">
							<view class="hx-vrow" v-for="m in b.data[boardTab].top" :key="m.id" @click="openBoard(b.data[boardTab].id)">
								<hx-img :src="m.avatar" width="80rpx" height="80rpx" round :text="m.name" />
								<view class="hx-board-info">
									<text class="hx-vrow-name">{{ m.name }}</text>
									<view class="hx-vrow-sub">
										<text>{{ m.title || b.data[boardTab].name }}</text>
										<text class="hx-stars" v-if="m.star_level > 0">{{ stars(m.star_level) }}</text>
									</view>
								</view>
								<image v-if="m.rank <= 3" class="hx-rank-img big" :src="'/static/hometown/rank-' + m.rank + '.png'" mode="aspectFit" />
								<text v-else class="hx-rank-no">{{ m.rank }}</text>
							</view>
						</block>
					</view>
				</block>

				<view class="hx-resident" v-if="isVillage" @click="goResident">
					<image class="hx-resident-icon" src="/static/hometown/sec-person.png" mode="aspectFit" />
					<text class="hx-resident-text">我是本村村民，申请认证</text>
					<image class="hx-resident-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
				</view>
				<view class="hx-foot" v-if="page.blocks.length === 0">该区域内容正在建设中</view>
				<view class="hx-foot" v-else>内容由{{ page.region.name }}提供 · 如有疏漏欢迎指正</view>
			</view>
			<hx-tabbar />
		</block>
	</view>
</template>

<script>
	import { hxGet, openLink, openPage, regionUrl, contentUrl, listUrl, toast } from '@/common/hometown.js'

	// 后台未上传图标时的默认图标（static/hometown）
	const DEF = {
		stat: ['st-area', 'st-community', 'st-village', 'st-factory', 'st-greenhouse'],
		pillar: ['pl-paper', 'pl-gear', 'pl-bowl', 'pl-fabric'],
		track: ['tr-chip', 'tr-shop', 'tr-city']
	}
	const ENTRY_ICON = [
		[/村史|村情|村志|档案/, 'ent-doc'],
		[/产业|村业|企业/, 'ent-building'],
		[/服务中心|书记|会客|干部/, 'ent-people'],
		[/便民|大事|日历|办事/, 'ent-calendar'],
		[/招商|三务|公开|政务/, 'ent-shield'],
		[/乡风|文明|公告|通知/, 'ent-megaphone'],
		[/议事|协商|留言|问答/, 'ent-chat'],
		[/好物|商城|特产/, 'ent-shop']
	]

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
			return { page: null, loading: false, error: '', villageKw: '', villageDot: 0, boardDot: 0, boardTab: 0 }
		},
		computed: {
			navTitle() {
				if (!this.page) return '家乡'
				return this.page.region.page_title || this.page.region.name
			},
			isVillage() {
				return !!(this.page && this.page.region.level >= 5)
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
			openBoard(id) {
				if (id) openPage('/pages/hometown/board?id=' + id)
			},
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
			goMap(kind, open) {
				if (open === false) return toast('地图模式即将开放')
				openPage('/pages/hometown/map?region_id=' + this.page.region.id + '&kind=' + kind)
			},
			filterVillages(list) {
				const kw = (this.villageKw || '').trim()
				return kw ? list.filter(v => v.name.indexOf(kw) > -1) : list
			},
			dotCount(n) {
				return Math.max(1, n - 2)
			},
			onVillageScroll(e) {
				// 卡片宽 208 + 间距 16（rpx）
				this.villageDot = Math.round(e.detail.scrollLeft / uni.upx2px(224))
			},
			onBoardScroll(e) {
				this.boardDot = Math.round(e.detail.scrollLeft / uni.upx2px(268))
			},
			/** 时间轴摘要：后台区块配置 eras（如 ["夏","西周","1993"]）时按朝代挑选，否则取前 limit 条 */
			timelineNodes(items, limit, eras) {
				const nodes = (items || []).filter(i => i.item_type === 'NODE')
				if (eras && eras.length) {
					const picked = nodes.filter(i => eras.indexOf(i.era_label) > -1)
					if (picked.length) return picked.slice(0, limit)
				}
				return nodes.slice(0, limit)
			},
			defIcon(kind, i) {
				const list = DEF[kind]
				return '/static/hometown/' + list[i % list.length] + '.png'
			},
			entryIcon(name) {
				const hit = ENTRY_ICON.filter(r => r[0].test(name || ''))[0]
				return '/static/hometown/' + (hit ? hit[1] : 'ent-doc') + '.png'
			},
			goResident() {
				const r = this.page.region
				openPage('/pages/hometown/resident?region_id=' + r.id + '&name=' + encodeURIComponent(r.name))
			},
			medalOf(level) {
				return level === 'NATIONAL' ? 'medal-gold' : (level === 'PROVINCE' ? 'medal-silver' : 'medal-bronze')
			},
			stars(n) {
				return '★★★★★'.slice(0, Math.min(5, n))
			},
			/** 浅色底配同色系深色字（支柱产业卡） */
			ink(hex) {
				const m = /^#?([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(hex || '')
				if (!m) return '#333'
				const r = parseInt(m[1], 16) / 255, g = parseInt(m[2], 16) / 255, b = parseInt(m[3], 16) / 255
				const max = Math.max(r, g, b), min = Math.min(r, g, b)
				let h = 0
				if (max !== min) {
					const d = max - min
					h = max === r ? ((g - b) / d + (g < b ? 6 : 0)) : (max === g ? (b - r) / d + 2 : (r - g) / d + 4)
					h *= 60
				}
				return 'hsl(' + Math.round(h) + ',48%,34%)'
			}
		}
	}
</script>

<style lang="scss">
	.hx-rp {
		min-height: 100vh;
		background: $hx-page-grad;
		background-color: $hx-page-bg;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	/* 样式都限定在 .hx-rp 内：H5 下页面样式是全局的，避免与分包页同名类互相覆盖 */
	.hx-rp {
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
			padding: 8rpx $hx-gap 24rpx;
		}
	
		.hx-card {
			margin-top: 20rpx;
			padding: 24rpx $hx-card-pad $hx-card-pad;
			border-radius: $hx-radius;
			background: $hx-card-bg;
			border: 1rpx solid $hx-card-border;
			box-shadow: $hx-shadow;
			overflow: hidden;
		}
	
		/* 米黄宣纸卡（村由来 / 沿革 / 名人 / 姓氏） */
		.hx-paper {
			background: linear-gradient(180deg, #F7F3EA 0%, #F3EEE2 100%);
			border: 2rpx solid $hx-culture-border;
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
			margin-top: 12rpx;
			font-size: $hx-fs-body;
			color: #444;
		}
	
		.hx-arrow {
			flex: none;
			width: 28rpx;
			height: 28rpx;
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
	
		/* 搜索 */
		.hx-search {
			display: flex;
			align-items: center;
			height: 80rpx;
			margin-top: 12rpx;
			padding: 0 8rpx 0 28rpx;
			border-radius: 40rpx;
			background: rgba(255, 255, 255, .92);
			box-shadow: 0 4rpx 16rpx rgba(48, 72, 52, .06);
	
			&.plain {
				height: 72rpx;
				background: rgba(255, 255, 255, .7);
				border: 2rpx solid rgba(255, 255, 255, .95);
			}
		}
	
		.hx-search-icon {
			width: 34rpx;
			height: 34rpx;
		}
	
		.hx-search-ph {
			flex: 1;
			margin-left: 14rpx;
			color: #A0A4A0;
			font-size: $hx-fs-body;
		}
	
		.hx-search-btn {
			width: 116rpx;
			height: 60rpx;
			line-height: 56rpx;
			text-align: center;
			border-radius: 30rpx;
			border: 2rpx solid $hx-green-text;
			box-sizing: border-box;
			color: $hx-green-text;
			font-size: $hx-fs-body;
			background: #F4FAF5;
		}
	
		/* 横幅 */
		.hx-banner {
			margin-top: 20rpx;
			border-radius: $hx-radius;
			overflow: hidden;
			box-shadow: 0 6rpx 20rpx rgba(30, 60, 35, .12);
		}
	
		.hx-banner-swiper,
		.hx-banner-item {
			position: relative;
			height: 200rpx;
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
			padding: 0 32rpx 24rpx;
			border-radius: $hx-radius;
			background: linear-gradient(90deg, rgba(10, 40, 18, .62) 0%, rgba(10, 40, 18, .28) 45%, rgba(0, 0, 0, 0) 75%);
		}
	
		.hx-banner-title {
			color: #fff;
			font-size: 44rpx;
			font-weight: bold;
			letter-spacing: 4rpx;
			text-shadow: 0 2rpx 8rpx rgba(0, 0, 0, .3);
		}
	
		.hx-banner-sub {
			margin-top: 4rpx;
			color: rgba(255, 255, 255, .95);
			font-size: $hx-fs-caption;
			letter-spacing: 1rpx;
		}
	
		.hx-banner-share {
			position: absolute;
			right: 20rpx;
			top: 20rpx;
			width: 64rpx;
			height: 64rpx;
			padding: 0;
			border-radius: 50%;
			background: rgba(0, 0, 0, .25);
			display: flex;
			align-items: center;
			justify-content: center;
	
			&::after {
				border: none;
			}
		}
	
		/* 列表/地图切换 */
		.hx-mode {
			display: flex;
			align-items: center;
			font-size: $hx-fs-caption;
			color: #8A8F8A;
	
			.on {
				color: $hx-green-text;
				font-weight: bold;
			}
	
			.sep {
				width: 2rpx;
				height: 22rpx;
				margin: 0 14rpx;
				background: #D6D9D5;
			}
	
			&.tabs text {
				position: relative;
				margin-left: 28rpx;
				padding-bottom: 6rpx;
			}
	
			&.tabs .on {
				border-bottom: 4rpx solid $hx-green-text;
			}
		}
	
		.hx-mini-search {
			display: flex;
			align-items: center;
			height: 64rpx;
			padding: 0 24rpx;
			margin-bottom: 20rpx;
			border-radius: 32rpx;
			background: #F3F4F1;
		}
	
		.hx-mini-icon {
			width: 30rpx;
			height: 30rpx;
		}
	
		.hx-mini-input {
			flex: 1;
			margin-left: 12rpx;
			font-size: $hx-fs-body;
		}
	
		.hx-ph {
			color: #A0A4A0;
		}
	
		.hx-hscroll {
			white-space: nowrap;
			width: 100%;
		}
	
		/* 横滑内容贴到卡片右边缘（效果图露出下一张） */
		.hx-bleed {
			width: auto;
			margin-right: -$hx-card-pad;
		}
	
		.hx-hscroll-end {
			display: inline-block;
			width: 12rpx;
			height: 1rpx;
		}
	
		/* 村庄卡 */
		.hx-village {
			display: inline-block;
			vertical-align: top;
			width: 208rpx;
			margin-right: 16rpx;
			border-radius: 16rpx;
			background: #fff;
			box-shadow: 0 2rpx 12rpx rgba(0, 0, 0, .07);
			overflow: hidden;
			white-space: normal;
		}
	
		.hx-village-body {
			padding: 12rpx 14rpx 14rpx;
		}
	
		.hx-village-name {
			display: block;
			margin-bottom: 8rpx;
			font-size: $hx-fs-body;
			font-weight: bold;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}
	
		.hx-dots {
			display: flex;
			justify-content: center;
			margin-top: 20rpx;
		}
	
		.hx-dot {
			width: 10rpx;
			height: 10rpx;
			border-radius: 5rpx;
			margin: 0 5rpx;
			background: #D5D8D4;
	
			&.on {
				width: 28rpx;
				background: $mainColor;
			}
		}
	
		/* 文化专题 */
		.hx-culture {
			position: relative;
			margin-top: 24rpx;
			padding: 32rpx 20rpx 20rpx;
			border-radius: $hx-radius;
			background: linear-gradient(180deg, #F3ECDD 0%, #F1EADB 60%, #EFE8D8 100%);
			border: 2rpx solid $hx-culture-border;
			box-shadow: $hx-shadow;
			overflow: hidden;
		}
	
		.hx-culture-deco {
			position: absolute;
			right: -10rpx;
			top: 20rpx;
			width: 220rpx;
			height: 120rpx;
			opacity: .55;
		}
	
		.hx-culture-head {
			position: relative;
			text-align: center;
			margin-bottom: 8rpx;
		}
	
		.hx-culture-title-row {
			display: flex;
			align-items: center;
			justify-content: center;
		}
	
		.hx-culture-icon {
			width: 56rpx;
			height: 56rpx;
			margin-right: 12rpx;
		}
	
		.hx-culture-title {
			font-size: 44rpx;
			font-weight: 900;
			color: #2A2418;
			letter-spacing: 6rpx;
			font-family: "STKaiti", "KaiTi", "Kaiti SC", "Source Han Serif SC", "Noto Serif SC", serif;
		}
	
		.hx-culture-sub {
			display: block;
			margin-top: 6rpx;
			font-size: $hx-fs-body;
			color: #4A4234;
			letter-spacing: 6rpx;
			font-family: "STKaiti", "KaiTi", "Kaiti SC", serif;
		}
	
		.hx-culture-sec {
			position: relative;
			margin-top: 20rpx;
			padding: 22rpx 24rpx 24rpx;
			border-radius: 18rpx;
			background: rgba(255, 255, 255, .62);
			border: 1rpx solid rgba(234, 223, 198, .9);
		}
	
		.hx-timeline {
			position: relative;
			padding-left: 34rpx;
	
			&::before {
				content: '';
				position: absolute;
				left: 7rpx;
				top: 20rpx;
				bottom: 20rpx;
				width: 3rpx;
				background: $hx-green-dark;
				opacity: .75;
			}
		}
	
		.hx-tl-node {
			position: relative;
			padding: 6rpx 0;
		}
	
		.hx-tl-dot {
			position: absolute;
			left: -34rpx;
			top: 17rpx;
			width: 18rpx;
			height: 18rpx;
			border-radius: 50%;
			background: $hx-green-dark;
		}
	
		.hx-tl-title {
			font-size: $hx-fs-body;
			color: #2A2A2A;
			line-height: 1.5;
		}
	
		.hx-grid3 {
			display: flex;
			flex-wrap: wrap;
		}
	
		.hx-person {
			width: 33.33%;
			display: flex;
			align-items: center;
			margin-bottom: 20rpx;
		}
	
		.hx-person-info {
			flex: 1;
			min-width: 0;
			margin-left: 12rpx;
			display: flex;
			flex-direction: column;
		}
	
		.hx-person-name {
			font-size: 26rpx;
			font-weight: bold;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
	
			&.big {
				font-size: $hx-fs-h3;
			}
		}
	
		.hx-person-sub {
			font-size: $hx-fs-small;
			color: $hx-text-2;
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}
	
		.hx-quote-line {
			position: relative;
			padding-left: 44rpx;
		}
	
		.hx-quote-mark {
			position: absolute;
			left: 0;
			top: 6rpx;
			width: 34rpx;
			height: 34rpx;
		}
	
		.hx-relic {
			display: inline-block;
			vertical-align: top;
			width: 216rpx;
			margin-right: 14rpx;
		}
	
		.hx-relic-name {
			display: block;
			margin-top: 10rpx;
			font-size: 26rpx;
			text-align: center;
			color: #333;
		}
	
		.hx-heritage {
			display: flex;
			align-items: center;
			padding: 18rpx 20rpx;
			margin-top: 4rpx;
			border-radius: 14rpx;
			background: #FBEDE3;
			border: 1rpx solid #F3D9C6;
		}
	
		.hx-heritage-level {
			flex: none;
			padding: 0 12rpx;
			height: 38rpx;
			line-height: 38rpx;
			border-radius: 8rpx;
			font-size: $hx-fs-small;
			color: #fff;
			background: #DE6B32;
			margin-right: 16rpx;
		}
	
		.hx-heritage-name {
			flex: 1;
			min-width: 0;
			font-size: $hx-fs-body;
			color: #2A2A2A;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	
		.hx-heritage-note {
			font-size: $hx-fs-caption;
			color: $hx-text-2;
		}
	
		/* 村：名人 2 列 */
		.hx-grid2 {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
		}
	
		.hx-person-row {
			width: 49%;
			display: flex;
			align-items: center;
			padding: 8rpx 0;
			box-sizing: border-box;
		}
	
		/* 姓氏 */
		.hx-surnames {
			display: flex;
			flex-wrap: wrap;
		}
	
		.hx-surname {
			display: flex;
			align-items: center;
			height: 60rpx;
			padding: 0 30rpx;
			margin: 0 18rpx 18rpx 0;
			border-radius: 30rpx;
			background: #E1ECDD;
		}
	
		.hx-surname-char {
			font-size: $hx-fs-body;
			color: #2F5E35;
		}
	
		.hx-surname-note {
			font-size: $hx-fs-body;
			color: #2F5E35;
		}
	
		/* 风貌 */
		.hx-scene {
			width: 48.5%;
			margin-bottom: 18rpx;
			border-radius: 14rpx;
			background: #fff;
			overflow: hidden;
			box-shadow: 0 2rpx 10rpx rgba(0, 0, 0, .05);
		}
	
		.hx-scene-foot {
			display: flex;
			align-items: center;
			padding: 10rpx 12rpx 12rpx;
		}
	
		.hx-scene-name {
			flex: 1;
			min-width: 0;
			margin-right: 8rpx;
			font-size: 26rpx;
			color: #222;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	
		/* 荣誉 */
		.hx-honors {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
		}
	
		.hx-honor {
			width: 49%;
			display: flex;
			align-items: center;
			margin-bottom: 18rpx;
		}
	
		.hx-medal {
			position: relative;
			flex: none;
			width: 84rpx;
			height: 84rpx;
			z-index: 1;
		}
	
		.hx-medal-img {
			width: 84rpx;
			height: 84rpx;
		}
	
		.hx-medal-text {
			position: absolute;
			left: 0;
			right: 0;
			top: 22rpx;
			text-align: center;
			font-size: 18rpx;
			line-height: 1.1;
			font-weight: bold;
			color: #7A4B0C;
		}
	
		.lv-PROVINCE .hx-medal-text {
			color: #4C5157;
		}
	
		.lv-CITY .hx-medal-text,
		.lv-COUNTY .hx-medal-text {
			color: #5E2E10;
		}
	
		.hx-honor-name {
			flex: 1;
			min-width: 0;
			margin-left: -18rpx;
			padding: 10rpx 16rpx 10rpx 28rpx;
			border-radius: 0 28rpx 28rpx 0;
			background: linear-gradient(90deg, #FBF1D6 0%, #FFF9EA 100%);
			border: 1rpx solid #EFD9A2;
			font-size: $hx-fs-caption;
			font-weight: bold;
			color: #5B4520;
			line-height: 1.3;
		}
	
		.lv-PROVINCE .hx-honor-name {
			background: linear-gradient(90deg, #EEF0F2 0%, #FAFBFC 100%);
			border-color: #D9DDE1;
			color: #444A50;
		}
	
		/* 数据 */
		.hx-stats {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
		}
	
		.hx-stat {
			display: flex;
			align-items: center;
			width: 48.6%;
			height: 116rpx;
			padding: 0 20rpx;
			margin-bottom: 16rpx;
			border-radius: 14rpx;
			box-sizing: border-box;
			background: linear-gradient(135deg, #4CA563 0%, #3A8F4F 100%);
			color: #fff;
			box-shadow: 0 4rpx 12rpx rgba(46, 120, 66, .22);
	
			&.st-LIGHT {
				background: $hx-green-tag-bg;
				color: $hx-green-text;
				box-shadow: none;
			}
	
			&.st-PLAIN {
				background: #fff;
				color: $hx-text-1;
				box-shadow: none;
			}
		}
	
		.hx-stat-icon {
			flex: none;
			width: 64rpx;
			height: 64rpx;
			margin-right: 18rpx;
		}
	
		.hx-stat-main {
			flex: 1;
			min-width: 0;
		}
	
		.hx-stat-label {
			display: block;
			font-size: $hx-fs-small;
			opacity: .92;
		}
	
		.hx-stat-line {
			white-space: nowrap;
		}
	
		.hx-stat-val {
			font-size: 40rpx;
			font-weight: bold;
			font-variant-numeric: tabular-nums;
		}
	
		.hx-stat-unit {
			margin-left: 4rpx;
			font-size: $hx-fs-caption;
		}
	
		/* 支柱产业 */
		.hx-pillars {
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
		}
	
		.hx-pillar {
			display: flex;
			align-items: center;
			width: 48.6%;
			height: 104rpx;
			padding: 0 16rpx 0 24rpx;
			margin-bottom: 16rpx;
			border-radius: 14rpx;
			box-sizing: border-box;
			overflow: hidden;
		}
	
		.hx-pillar-main {
			flex: 1;
			min-width: 0;
		}
	
		.hx-pillar-name {
			display: block;
			font-size: $hx-fs-body;
			font-weight: bold;
		}
	
		.hx-pillar-desc {
			display: block;
			margin-top: 4rpx;
			font-size: $hx-fs-small;
			color: $hx-text-2;
		}
	
		.hx-pillar-icon {
			flex: none;
			width: 76rpx;
			height: 76rpx;
		}
	
		/* 赛道 */
		.hx-tracks {
			display: flex;
			justify-content: space-between;
		}
	
		.hx-track {
			display: flex;
			align-items: center;
			justify-content: center;
			width: 32%;
			height: 72rpx;
			border-radius: 12rpx;
			background: #F1F3F0;
			color: #2A2A2A;
			font-size: $hx-fs-body;
		}
	
		.hx-track-icon {
			width: 40rpx;
			height: 40rpx;
			margin-right: 10rpx;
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
			margin: 6rpx 0 18rpx;
		}
	
		.hx-entry-icon {
			position: relative;
			width: 84rpx;
			height: 84rpx;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: inset 0 -6rpx 12rpx rgba(0, 0, 0, .14), 0 6rpx 14rpx rgba(0, 0, 0, .12);
			overflow: hidden;
	
			&::after {
				content: '';
				position: absolute;
				left: 12%;
				top: 6%;
				width: 76%;
				height: 42%;
				border-radius: 50%;
				background: linear-gradient(180deg, rgba(255, 255, 255, .45), rgba(255, 255, 255, 0));
			}
		}
	
		.hx-entry-img {
			position: relative;
			z-index: 1;
			width: 48rpx;
			height: 48rpx;
		}
	
		.hx-entry-name {
			margin-top: 12rpx;
			font-size: 26rpx;
			color: #333;
		}
	
		/* 镇级排行榜 */
		.hx-board {
			display: inline-block;
			vertical-align: top;
			width: 252rpx;
			margin-right: 16rpx;
			padding: 18rpx 16rpx 8rpx;
			border-radius: 16rpx;
			background: #F7F8F5;
			border: 1rpx solid #ECEEE9;
			box-sizing: border-box;
			white-space: normal;
		}
	
		.hx-board-name {
			display: block;
			margin-bottom: 8rpx;
			font-size: $hx-fs-body;
			font-weight: bold;
			color: #2A2A2A;
		}
	
		.hx-board-row {
			display: flex;
			align-items: center;
			padding: 10rpx 0;
		}
	
		.hx-board-info {
			flex: 1;
			min-width: 0;
			margin-left: 12rpx;
			display: flex;
			flex-direction: column;
		}
	
		.hx-board-person {
			font-size: 26rpx;
			font-weight: bold;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	
		.hx-board-title {
			font-size: 20rpx;
			color: $hx-text-2;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	
		.hx-rank-img {
			flex: none;
			width: 40rpx;
			height: 40rpx;
	
			&.big {
				width: 56rpx;
				height: 56rpx;
			}
		}
	
		.hx-rank-no {
			flex: none;
			width: 40rpx;
			text-align: center;
			font-size: $hx-fs-caption;
			color: $hx-text-3;
		}
	
		/* 村级荣誉榜 */
		.hx-vtabs {
			display: flex;
			margin: -4rpx 0 6rpx;
		}
	
		.hx-vtab {
			position: relative;
			margin-right: 40rpx;
			padding-bottom: 12rpx;
			font-size: $hx-fs-body;
			color: #6E736E;
	
			&.on {
				color: $hx-green-text;
				font-weight: bold;
			}
		}
	
		.hx-vtab-line {
			position: absolute;
			left: 50%;
			bottom: 0;
			width: 60rpx;
			height: 6rpx;
			margin-left: -30rpx;
			border-radius: 3rpx;
			background: $hx-green-text;
		}
	
		.hx-vrow {
			display: flex;
			align-items: center;
			padding: 18rpx 0;
			border-bottom: 1rpx solid #EEF0EC;
	
			&:last-child {
				border-bottom: none;
			}
		}
	
		.hx-vrow-name {
			font-size: $hx-fs-h3;
			font-weight: bold;
		}
	
		.hx-vrow-sub {
			font-size: $hx-fs-caption;
			color: $hx-text-2;
		}
	
		.hx-stars {
			margin-left: 10rpx;
			color: #D69A2D;
			letter-spacing: 2rpx;
		}
	
		.hx-resident {
			display: flex;
			align-items: center;
			margin-top: 8rpx;
			padding: 24rpx 28rpx;
			border-radius: 20rpx;
			background: #fff;
		}

		.hx-resident-icon {
			width: 40rpx;
			height: 40rpx;
			margin-right: 14rpx;
		}

		.hx-resident-text {
			flex: 1;
			font-size: $hx-fs-body;
			color: $hx-green-text;
		}

		.hx-resident-arrow {
			width: 28rpx;
			height: 28rpx;
			opacity: .6;
		}

		.hx-foot {
			padding: 36rpx 0 12rpx;
			text-align: center;
			font-size: $hx-fs-caption;
			color: $hx-text-3;
		}
	}
</style>
