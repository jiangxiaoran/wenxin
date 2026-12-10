<template>
	<view class="hx-page">
		<hx-nav title="便民服务" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<!-- 头图 -->
				<view class="sv-hero">
					<swiper v-if="d.banners.length" class="sv-swiper" circular :autoplay="d.banners.length > 1" interval="5000">
						<swiper-item v-for="b in d.banners" :key="b.id" @click="open(b.link_type, b.link_value)">
							<hx-img :src="b.image" width="702rpx" height="300rpx" radius="24rpx" text="" />
						</swiper-item>
					</swiper>
					<view v-else class="sv-hero-plain">
						<text class="sv-hero-title">{{ d.region ? d.region.name : '' }}便民服务</text>
						<text class="sv-hero-sub">办事指南 · 服务网点 · 政务直达</text>
					</view>
					<!-- #ifdef MP-WEIXIN -->
					<button class="sv-share" open-type="share">分享</button>
					<!-- #endif -->
				</view>

				<!-- 八宫格 -->
				<view class="hx-card sv-grid" v-if="d.entries.length">
					<view class="sv-cell" v-for="(e, i) in d.entries" :key="e.id" @click="open(e.link_type, e.link_value, e.need_login)">
						<view class="sv-icon-bg" :style="{ background: e.icon_bg || bgOf(i) }">
							<image class="sv-icon" :src="e.icon || iconOf(e.name, i)" mode="aspectFit" />
						</view>
						<text class="sv-cell-name">{{ e.name }}</text>
					</view>
				</view>

				<!-- 便民公告 -->
				<view class="hx-card" v-if="d.notices.items.length">
					<view class="sv-head">
						<hx-title title="便民公告" small />
						<text class="sv-more" v-if="d.notices.more" @click="goNotice">更多 ›</text>
					</view>
					<view class="sv-notice" v-for="n in d.notices.items" :key="n.id" @click="goContent(n.id)">
						<view class="sv-date">
							<text class="sv-day">{{ n.day }}</text>
							<text class="sv-month">{{ n.month }}</text>
						</view>
						<view class="sv-n-body">
							<text class="sv-n-title">{{ n.title }}</text>
							<text class="sv-n-pub" v-if="n.publisher">{{ n.publisher }}</text>
						</view>
					</view>
				</view>

				<!-- 常用服务 -->
				<view class="hx-card" v-if="d.common.length">
					<hx-title title="常用服务" small />
					<view class="sv-row" v-for="(e, i) in d.common" :key="e.id" @click="open(e.link_type, e.link_value, e.need_login)">
						<view class="sv-row-icon" :style="{ background: e.icon_bg || bgOf(i + 2) }">
							<image class="sv-row-img" :src="e.icon || iconOf(e.name, i + 3)" mode="aspectFit" />
						</view>
						<text class="sv-row-name">{{ e.name }}</text>
						<text class="sv-row-arrow">›</text>
					</view>
				</view>

				<view class="hx-empty" v-if="!d.entries.length && !d.notices.items.length && !d.common.length">本地便民服务正在整理中</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, openLink, contentUrl, listUrl } from '@/common/hometown.js'

	// 与镇村首页宫格同一套白色线性图标，放在彩色圆底上；后台可给入口单独配图标和底色
	const ICONS = [
		[/医保|社保|医疗/, 'ent-shield'], [/缴费|充值|水电/, 'ent-shop'], [/就业|招工|招聘/, 'ent-building'],
		[/法律|援助|调解/, 'ent-doc'], [/书屋|阅读|图书|指南|政策/, 'ent-doc'],
		[/预约|办事|政务/, 'ent-calendar'], [/养老|助老|敬老/, 'ent-people'], [/农技|咨询|问答/, 'ent-chat'], [/网点|服务中心|地址/, 'ent-building'],
		[/公告|通知/, 'ent-megaphone']
	]
	const FALLBACK = ['ent-shield', 'ent-shop', 'ent-building', 'ent-doc', 'ent-calendar', 'ent-people', 'ent-chat', 'ent-megaphone']
	const BGS = ['#3F79C7', '#E8833A', '#2EA353', '#5B5FC7', '#2EA353', '#DF583A', '#3F79C7', '#2EA353']

	/** 便民服务（设计 §4.11，效果图 3）：头图、八宫格、便民公告、常用服务；装修整装卡在后续接入上门服务后显示 */
	export default {
		data() {
			return { regionId: 0, d: null, error: '' }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.load()
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: ((this.d && this.d.region) ? this.d.region.name : '') + '便民服务', path: '/pages/hometown/service?region_id=' + this.regionId }
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Convenience&met=page', { region_id: this.regionId }).then(d => {
					this.d = d
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			iconOf(name, i) {
				const hit = ICONS.find(x => x[0].test(name || ''))
				return '/static/hometown/' + (hit ? hit[1] : FALLBACK[i % FALLBACK.length]) + '.png'
			},
			bgOf(i) {
				return BGS[i % BGS.length]
			},
			open(type, value, needLogin) {
				openLink(this, type, value, needLogin)
			},
			goContent(id) {
				uni.navigateTo({ url: contentUrl(id, '便民公告') })
			},
			goNotice() {
				uni.navigateTo({ url: listUrl(this.regionId, 'NOTICE', '便民公告') + '&with_parent=1' })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.sv-hero {
		position: relative;
		margin-bottom: 20rpx;
	}

	.sv-swiper {
		height: 300rpx;
	}

	.sv-hero-plain {
		height: 260rpx;
		padding: 56rpx 36rpx 0;
		box-sizing: border-box;
		border-radius: 24rpx;
		background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);
		color: #fff;
	}

	.sv-hero-title {
		display: block;
		font-size: 44rpx;
		font-weight: bold;
	}

	.sv-hero-sub {
		display: block;
		margin-top: 12rpx;
		font-size: $hx-fs-body;
		opacity: .9;
	}

	.sv-share {
		position: absolute;
		right: 20rpx;
		top: 20rpx;
		margin: 0;
		padding: 0 24rpx;
		height: 52rpx;
		line-height: 52rpx;
		border-radius: 26rpx;
		font-size: $hx-fs-caption;
		color: #fff;
		background: rgba(0, 0, 0, .25);

		&::after {
			border: 0;
		}
	}

	.sv-grid {
		display: flex;
		flex-wrap: wrap;
		padding: 24rpx 0 4rpx;
	}

	.sv-cell {
		width: 25%;
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 24rpx;
	}

	.sv-icon-bg {
		width: 88rpx;
		height: 88rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		box-shadow: inset 0 -6rpx 12rpx rgba(0, 0, 0, .14), 0 6rpx 14rpx rgba(0, 0, 0, .12);
	}

	.sv-icon {
		width: 50rpx;
		height: 50rpx;
	}

	.sv-cell-name {
		margin-top: 10rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.sv-head {
		display: flex;
		justify-content: space-between;
		align-items: center;
	}

	.sv-more {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.sv-notice {
		display: flex;
		align-items: center;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.sv-date {
		flex-shrink: 0;
		width: 112rpx;
		height: 112rpx;
		border-radius: 14rpx;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		background: $hx-green-tag-bg;
	}

	.sv-day {
		font-size: 44rpx;
		font-weight: bold;
		line-height: 1.1;
		color: $hx-green-text;
	}

	.sv-month {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.sv-n-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.sv-n-title {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		font-size: $hx-fs-body;
		line-height: 1.5;
		color: $hx-text-1;
	}

	.sv-n-pub {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.sv-row {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.sv-row-icon {
		width: 60rpx;
		height: 60rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.sv-row-img {
		width: 34rpx;
		height: 34rpx;
	}

	.sv-row-name {
		flex: 1;
		margin-left: 20rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.sv-row-arrow {
		font-size: 36rpx;
		color: $hx-text-3;
	}
</style>
