<template>
	<view class="hx-page">
		<hx-nav title="产业招商" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="init">重新加载</text>
			</view>

			<block v-if="d">
				<!-- 头图 + 两个按钮 -->
				<view class="iv-hero">
					<swiper v-if="d.banners.length" class="iv-swiper" circular :autoplay="d.banners.length > 1" interval="5000">
						<swiper-item v-for="b in d.banners" :key="b.id" @click="tapLink(b.link_type, b.link_value)">
							<hx-img :src="b.image" width="702rpx" height="300rpx" radius="24rpx" text="" />
						</swiper-item>
					</swiper>
					<view v-else class="iv-hero-plain">
						<text class="iv-hero-title">{{ d.region ? d.region.name : '' }}产业招商</text>
						<text class="iv-hero-sub">项目对接 · 土地厂房 · 政策服务</text>
					</view>
					<view class="iv-hero-btns">
						<view class="iv-hbtn" @click="goForm('VISIT')">预约考察</view>
						<view class="iv-hbtn ghost" @click="goForm('INTENT')">对接意向</view>
					</view>
				</view>

				<!-- 六宫格 -->
				<view class="hx-card iv-grid" v-if="d.entries.length">
					<view class="iv-cell" v-for="(e, i) in d.entries" :key="e.id" @click="tapEntry(e)">
						<view class="iv-icon-bg" :style="{ background: e.icon_bg || bgOf(i) }">
							<image class="iv-icon" :src="e.icon || iconOf(e.name, i)" mode="aspectFit" />
						</view>
						<text class="iv-cell-name">{{ e.name }}</text>
					</view>
				</view>

				<!-- 筛选 -->
				<view class="iv-filter">
					<picker class="iv-pick" :range="kindNames" :value="kindIndex" @change="onKind">
						<view class="iv-pick-in"><text>{{ kindIndex > 0 ? kindNames[kindIndex] : '全部类型' }}</text><text class="iv-caret">▾</text></view>
					</picker>
					<picker class="iv-pick" :range="industryNames" :value="industryIndex" @change="onIndustry">
						<view class="iv-pick-in"><text>{{ industryIndex > 0 ? industryNames[industryIndex] : '全部产业' }}</text><text class="iv-caret">▾</text></view>
					</picker>
					<picker class="iv-pick" v-if="d.regions.length > 1" :range="regionNames" :value="regionIndex" @change="onRegion">
						<view class="iv-pick-in"><text>{{ regionIndex > 0 ? regionNames[regionIndex] : '全部镇村' }}</text><text class="iv-caret">▾</text></view>
					</picker>
					<view class="iv-sort" @click="toggleSort"><text>{{ sort === 'invest' ? '投资额' : '最新发布' }}</text><text class="iv-caret">⇅</text></view>
				</view>

				<!-- 项目列表 -->
				<view class="hx-card iv-item" v-for="p in list" :key="p.id" @click="goProject(p.id)">
					<view class="iv-cover">
						<hx-img :src="p.cover" width="240rpx" height="180rpx" radius="14rpx" :text="p.kind_name" />
						<text class="iv-quality" v-if="p.quality">优质项目</text>
					</view>
					<view class="iv-body">
						<text class="iv-title">{{ p.title }}</text>
						<view class="iv-meta">
							<text class="iv-loc">{{ p.location }}</text>
							<text class="iv-tag" v-if="p.industry" :style="{ color: p.industry.text_color, background: p.industry.bg_color }">{{ p.industry.name }}</text>
							<text class="iv-deal" :class="p.deal_status">{{ p.deal_name }}</text>
						</view>
						<text class="iv-facts" v-if="p.facts.length">{{ factsText(p) }}</text>
						<view class="iv-acts" v-if="p.can_contact">
							<text class="iv-act" v-if="p.phone" @click.stop="call(p.phone)">电话</text>
							<text class="iv-act main" @click.stop="goMsg(p.id)">留言对接</text>
						</view>
					</view>
				</view>
				<view class="hx-empty" v-if="!loading && !list.length">暂无符合条件的项目</view>
				<uni-load-more v-if="list.length" :status="loading ? 'loading' : (page >= total ? 'noMore' : 'more')" />

				<!-- 落地案例 -->
				<view class="hx-card" v-if="d.cases.stats.length || d.cases.items.length">
					<hx-title title="落地案例" small />
					<view class="iv-stats" v-if="d.cases.stats.length">
						<view class="iv-stat" v-for="s in d.cases.stats" :key="s.label">
							<text class="iv-stat-num">{{ s.value }}<text class="iv-stat-unit">{{ s.unit }}</text></text>
							<text class="iv-stat-label">{{ s.label }}</text>
						</view>
					</view>
					<view class="iv-case" v-for="c in d.cases.items" :key="c.id">
						<hx-img :src="c.logo" width="96rpx" height="96rpx" radius="12rpx" :text="c.name" />
						<view class="iv-case-body">
							<text class="iv-case-name">{{ c.name }}</text>
							<text class="iv-case-sub">{{ caseSub(c) }}</text>
							<text class="iv-case-intro" v-if="c.intro">{{ c.intro }}</text>
						</view>
					</view>
				</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, openLink, toast, sharePath } from '@/common/hometown.js'

	// 与镇村首页宫格同一套白色线性图标，放在彩色圆底上
	const ICONS = { 土地招租: 'ent-shield', 厂房招租: 'ent-building', 招商项目: 'ent-shop', 政策解读: 'ent-doc', 招商公告: 'ent-megaphone', 联系我们: 'ent-people' }
	const FALLBACK = ['ent-shield', 'ent-building', 'ent-shop', 'ent-doc', 'ent-megaphone', 'ent-people', 'ent-chat', 'ent-calendar']
	const BGS = ['#2EA353', '#E8833A', '#3F79C7', '#2EA353', '#DF583A', '#3F79C7']

	/** 产业招商（设计 §4.10，效果图 6）：头图按钮、六宫格、项目筛选列表、落地案例；意向都进后台线索池 */
	export default {
		data() {
			return {
				regionId: 0, d: null, error: '', kind: '', industry: 0, rid: 0, sort: 'latest',
				list: [], page: 0, total: 0, loading: false, seq: 0
			}
		},
		computed: {
			kindNames() {
				return this.d ? this.d.kinds.map(k => k.name) : []
			},
			kindIndex() {
				return this.d ? Math.max(0, this.d.kinds.findIndex(k => k.code === this.kind)) : 0
			},
			industryNames() {
				return ['全部产业'].concat(this.d ? this.d.industries.map(t => t.name) : [])
			},
			industryIndex() {
				return this.d ? this.d.industries.findIndex(t => t.id === this.industry) + 1 : 0
			},
			regionNames() {
				return ['全部镇村'].concat(this.d ? this.d.regions.map(r => r.name) : [])
			},
			regionIndex() {
				return this.d ? this.d.regions.findIndex(r => r.id === this.rid) + 1 : 0
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.kind = (e && e.kind) || ''
			this.init()
		},
		onPullDownRefresh() {
			this.init().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			this.more()
		},
		onShareAppMessage() {
			return { title: ((this.d && this.d.region) ? this.d.region.name : '') + '产业招商', path: sharePath('/pages/hometown/invest?region_id=' + this.regionId) }
		},
		methods: {
			init() {
				this.error = ''
				return hxGet('Invest&met=page', { region_id: this.regionId }).then(d => {
					this.d = d
					return this.reload()
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			reload() {
				this.list = []
				this.page = 0
				this.total = 0
				this.loading = false
				return this.more()
			},
			more() {
				if (this.loading || (this.page > 0 && this.page >= this.total)) return Promise.resolve()
				this.loading = true
				const seq = ++this.seq
				return hxGet('Invest&met=projects', {
					region_id: this.regionId, kind: this.kind, industry: this.industry, rid: this.rid, sort: this.sort, page: this.page + 1
				}).then(d => {
					if (seq !== this.seq) return
					this.list = this.list.concat(d.items)
					this.page = d.page
					this.total = d.total
				}).catch(err => toast(err && err.msg)).finally(() => {
					if (seq === this.seq) this.loading = false
				})
			},
			onKind(e) {
				this.kind = this.d.kinds[e.detail.value].code
				this.reload()
			},
			onIndustry(e) {
				const i = parseInt(e.detail.value)
				this.industry = i > 0 ? this.d.industries[i - 1].id : 0
				this.reload()
			},
			onRegion(e) {
				const i = parseInt(e.detail.value)
				this.rid = i > 0 ? this.d.regions[i - 1].id : 0
				this.reload()
			},
			toggleSort() {
				this.sort = this.sort === 'invest' ? 'latest' : 'invest'
				this.reload()
			},
			factsText(p) {
				return p.facts.slice(0, 3).map(f => f.value).join(' ｜ ')
			},
			caseSub(c) {
				return [c.year ? c.year + '年落地' : '', c.location, c.status].filter(Boolean).join(' · ')
			},
			bgOf(i) {
				return BGS[i % BGS.length]
			},
			iconOf(name, i) {
				return '/static/hometown/' + (ICONS[name] || FALLBACK[i % FALLBACK.length]) + '.png'
			},
			tapEntry(e) {
				if (e.link_value === '#contact') return this.showContacts()
				// 本页的类型筛选入口：就地切换，不再压一层页面
				const m = /^\/pages\/hometown\/invest\?.*kind=([A-Z]+)/.exec(e.link_value || '')
				if (m) {
					this.kind = m[1]
					this.reload()
					uni.pageScrollTo({ selector: '.iv-filter', duration: 200 })
					return
				}
				openLink(this, e.link_type, e.link_value)
			},
			tapLink(type, value) {
				openLink(this, type, value)
			},
			showContacts() {
				const cs = (this.d && this.d.contacts) || []
				if (!cs.length) return toast('暂未公布招商联系电话，可点「对接意向」留下联系方式')
				uni.showActionSheet({
					itemList: cs.map(c => c.name + (c.position ? '（' + c.position + '）' : '') + ' ' + c.phone),
					success: res => this.call(cs[res.tapIndex].phone)
				})
			},
			call(phone) {
				uni.makePhoneCall({ phoneNumber: String(phone).replace(/[^\d-]/g, '') })
			},
			goProject(id) {
				uni.navigateTo({ url: '/pages/hometown/invest-project?id=' + id })
			},
			goMsg(id) {
				uni.navigateTo({ url: '/pages/hometown/invest-form?type=PROJECT_MSG&ref_id=' + id + '&region_id=' + this.regionId })
			},
			goForm(type) {
				uni.navigateTo({ url: '/pages/hometown/invest-form?type=' + type + '&region_id=' + this.regionId })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.iv-hero {
		position: relative;
		margin-bottom: 20rpx;
	}

	.iv-swiper {
		height: 300rpx;
	}

	.iv-hero-plain {
		height: 300rpx;
		padding: 48rpx 36rpx 0;
		box-sizing: border-box;
		border-radius: 24rpx;
		background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);
		color: #fff;
	}

	.iv-hero-title {
		display: block;
		font-size: 44rpx;
		font-weight: bold;
	}

	.iv-hero-sub {
		display: block;
		margin-top: 12rpx;
		font-size: $hx-fs-body;
		opacity: .9;
	}

	.iv-hero-btns {
		position: absolute;
		left: 36rpx;
		bottom: 32rpx;
		display: flex;
	}

	.iv-hbtn {
		margin-right: 20rpx;
		padding: 0 32rpx;
		height: 64rpx;
		line-height: 64rpx;
		border-radius: 32rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-green-dark;
		background: #fff;

		&.ghost {
			color: #fff;
			background: rgba(255, 255, 255, .15);
			border: 2rpx solid rgba(255, 255, 255, .85);
		}
	}

	.iv-grid {
		display: flex;
		flex-wrap: wrap;
		padding: 20rpx 0 4rpx;
	}

	.iv-cell {
		width: 33.33%;
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 20rpx;
	}

	.iv-icon-bg {
		width: 84rpx;
		height: 84rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		box-shadow: inset 0 -6rpx 12rpx rgba(0, 0, 0, .14), 0 6rpx 14rpx rgba(0, 0, 0, .12);
	}

	.iv-icon {
		width: 48rpx;
		height: 48rpx;
	}

	.iv-cell-name {
		margin-top: 8rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.iv-filter {
		display: flex;
		align-items: center;
		margin: 4rpx 0 20rpx;
	}

	.iv-pick,
	.iv-sort {
		flex: 1;
		min-width: 0;
	}

	.iv-pick-in,
	.iv-sort {
		display: flex;
		align-items: center;
		justify-content: center;
		height: 64rpx;
		margin-right: 12rpx;
		border-radius: 32rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-1;
		background: #fff;
		white-space: nowrap;
		overflow: hidden;
	}

	.iv-sort {
		margin-right: 0;
	}

	.iv-caret {
		margin-left: 6rpx;
		color: $hx-text-3;
	}

	.iv-item {
		display: flex;
	}

	.iv-cover {
		position: relative;
		flex-shrink: 0;
	}

	.iv-quality {
		position: absolute;
		left: 0;
		top: 0;
		padding: 0 12rpx;
		height: 40rpx;
		line-height: 40rpx;
		border-radius: 14rpx 0 14rpx 0;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-orange;
	}

	.iv-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.iv-title {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		font-size: $hx-fs-h3;
		font-weight: bold;
		line-height: 1.4;
		color: $hx-text-1;
	}

	.iv-meta {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		margin-top: 8rpx;
	}

	.iv-loc {
		margin-right: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.iv-tag,
	.iv-deal {
		margin-right: 10rpx;
		padding: 0 12rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
	}

	.iv-deal {
		color: $hx-green-text;
		background: $hx-green-tag-bg;

		&.NEGOTIATING {
			color: $hx-orange;
			background: #FCEDE3;
		}

		&.SIGNED,
		&.CLOSED {
			color: $hx-text-3;
			background: #EFEFEC;
		}
	}

	.iv-facts {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.iv-acts {
		display: flex;
		justify-content: flex-end;
		margin-top: 12rpx;
	}

	.iv-act {
		margin-left: 16rpx;
		padding: 0 24rpx;
		height: 52rpx;
		line-height: 52rpx;
		border-radius: 26rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
		border: 2rpx solid $hx-green-dark;

		&.main {
			color: #fff;
			background: $hx-green-dark;
		}
	}

	.iv-stats {
		display: flex;
		margin: 16rpx 0 8rpx;
		padding: 20rpx 0;
		border-radius: 16rpx;
		background: $hx-green-tag-bg;
	}

	.iv-stat {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.iv-stat-num {
		font-size: 40rpx;
		font-weight: bold;
		color: $hx-green-text;
	}

	.iv-stat-unit {
		margin-left: 4rpx;
		font-size: $hx-fs-caption;
		font-weight: normal;
	}

	.iv-stat-label {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.iv-case {
		display: flex;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.iv-case-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.iv-case-name {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.iv-case-sub,
	.iv-case-intro {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}
</style>
