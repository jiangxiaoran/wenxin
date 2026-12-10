<template>
	<view class="hx-page">
		<hx-nav :title="d ? d.region.name + ' · 本村产业' : '本村产业'" />
		<hx-head :channels="channels" :crumbs="crumbs" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<swiper v-if="d.banners.length" class="id-swiper" circular :autoplay="d.banners.length > 1" interval="5000">
					<swiper-item v-for="b in d.banners" :key="b.id" @click="tapLink(b.link_type, b.link_value)">
						<hx-img :src="b.image" width="702rpx" height="280rpx" radius="24rpx" text="" />
					</swiper-item>
				</swiper>

				<!-- 主要产业 -->
				<view class="hx-card" v-if="d.main.length">
					<hx-title title="主要产业" small />
					<view class="id-main">
						<view class="id-main-cell" v-for="(m, i) in d.main" :key="i">
							<view class="id-main-icon" :style="{ background: m.icon ? 'transparent' : MAIN_BG[i % MAIN_BG.length] }"><image class="id-main-img" :class="{ full: m.icon }" :src="m.icon || mainIcon(i)" mode="aspectFit" /></view>
							<view class="id-main-body">
								<text class="id-main-name">{{ m.label }}</text>
								<text class="id-main-desc" v-if="m.value || m.unit">{{ m.value }}{{ m.unit }}</text>
							</view>
						</view>
					</view>
				</view>

				<!-- 产量数据 -->
				<view class="hx-card" v-if="d.output.length">
					<hx-title title="产量数据" small />
					<view class="id-output">
						<view class="id-out" v-for="(s, i) in d.output" :key="i" :class="{ first: i === 0 }">
							<text class="id-out-num">{{ s.value }}<text class="id-out-unit">{{ s.unit }}</text></text>
							<text class="id-out-label">{{ s.label }}</text>
						</view>
					</view>
				</view>

				<!-- 大宗产品 -->
				<view class="hx-card" v-if="d.bulk.length">
					<view class="id-head">
						<hx-title title="大宗产品" small />
						<text class="id-badge">村长上传 · 独立商城</text>
					</view>
					<scroll-view scroll-x class="id-bulk" :show-scrollbar="false">
						<view class="id-bk" v-for="p in d.bulk" :key="p.product_id" @click="goProduct(p.product_id)">
							<view class="id-bk-img">
								<hx-img :src="p.image" width="300rpx" height="240rpx" radius="16rpx" :text="p.name" />
								<text class="id-bk-corner" v-if="p.by_chief">村长上传</text>
							</view>
							<text class="id-bk-name">{{ p.name }}</text>
							<view class="id-bk-tags">
								<text class="id-bk-tag">大宗批发</text>
								<text class="id-bk-min" v-if="p.min_text">{{ p.min_text }}</text>
							</view>
							<text class="id-bk-price">¥{{ p.price }}<text class="id-bk-unit">/{{ p.unit }}</text><text class="id-bk-low" v-if="p.low_price && p.low_price !== p.price">  量大低至 ¥{{ p.low_price }}</text></text>
							<view class="id-bk-acts">
								<text class="id-bk-act" @click.stop="inquire(p.product_id)">询价</text>
								<text class="id-bk-act main" @click.stop="goProduct(p.product_id)">下单</text>
							</view>
						</view>
					</scroll-view>
					<view class="id-note">大宗产品由村里上传、平台代运营，下单、支付、发货、售后都在商城完成；采购量大可点「询价」单独报价。</view>
				</view>

				<!-- 头部企业 -->
				<view class="hx-card" v-if="d.leading.length">
					<hx-title title="头部企业" small />
					<view class="id-ent" v-for="e in d.leading" :key="e.id">
						<hx-img :src="e.logo" width="96rpx" height="96rpx" radius="12rpx" :text="e.name" />
						<view class="id-ent-body">
							<text class="id-ent-name">{{ e.name }}</text>
							<text class="id-ent-tags" v-if="e.tags">{{ e.tags }}</text>
							<text class="id-ent-intro" v-if="e.intro">{{ e.intro }}</text>
						</view>
					</view>
				</view>

				<view class="hx-empty" v-if="!d.main.length && !d.output.length && !d.bulk.length && !d.leading.length">本村产业信息正在整理中</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openLink, sharePath, openGoods } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]
	const MAIN_ICONS = ['st-greenhouse', 'st-factory', 'st-village', 'st-area']
	const MAIN_BG = ['#4C9A52', '#E58B3A', '#3D8FB5', '#9A7AC2']

	/** 本村产业（效果图 17）：主要产业、产量数据、大宗产品（村长上传·村级店铺）、头部企业 */
	export default {
		data() {
			return { regionId: 0, d: null, error: '', channels: CHANNELS, crumbs: [], MAIN_BG }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.load()
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: (this.d ? this.d.region.name : '') + '本村产业', path: sharePath('/pages/hometown/industry?region_id=' + this.regionId) }
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Industry&met=page', { region_id: this.regionId }).then(d => {
					this.d = d
					this.crumbs = d.breadcrumb || []
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			mainIcon(i) {
				return '/static/hometown/' + MAIN_ICONS[i % MAIN_ICONS.length] + '.png'
			},
			tapLink(type, value) {
				openLink(this, type, value)
			},
			goProduct(id) {
				openGoods(id, 'BULK', this.regionId)
			},
			inquire(id) {
				uni.navigateTo({ url: '/pages/hometown/invest-form?type=BULK_PURCHASE&ref_id=' + id + '&region_id=' + this.regionId })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.id-swiper {
		height: 280rpx;
		margin-bottom: 20rpx;
	}

	.id-main {
		display: flex;
		flex-wrap: wrap;
		margin-top: 12rpx;
	}

	.id-main-cell {
		width: 50%;
		display: flex;
		align-items: center;
		padding: 16rpx 8rpx;
		box-sizing: border-box;
	}

	.id-main-icon {
		flex-shrink: 0;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 76rpx;
		height: 76rpx;
		border-radius: 50%;
	}

	.id-main-img {
		width: 44rpx;
		height: 44rpx;

		&.full {
			width: 76rpx;
			height: 76rpx;
		}
	}

	.id-main-body {
		flex: 1;
		min-width: 0;
		margin-left: 14rpx;
	}

	.id-main-name {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.id-main-desc {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.id-output {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
		margin-top: 12rpx;
	}

	.id-out {
		width: 48.5%;
		margin-bottom: 16rpx;
		padding: 22rpx 20rpx;
		box-sizing: border-box;
		border-radius: 16rpx;
		background: $hx-green-tag-bg;

		&.first {
			background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);

			.id-out-num,
			.id-out-label {
				color: #fff;
			}
		}
	}

	.id-out-num {
		display: block;
		font-size: 40rpx;
		font-weight: bold;
		color: $hx-green-text;
	}

	.id-out-unit {
		margin-left: 4rpx;
		font-size: $hx-fs-caption;
		font-weight: normal;
	}

	.id-out-label {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.id-head {
		display: flex;
		justify-content: space-between;
		align-items: center;
	}

	.id-badge {
		padding: 0 16rpx;
		height: 44rpx;
		line-height: 44rpx;
		border-radius: 22rpx;
		font-size: $hx-fs-caption;
		color: $hx-orange;
		background: #FCEDE3;
	}

	.id-bulk {
		margin-top: 16rpx;
		white-space: nowrap;
	}

	.id-bk {
		display: inline-block;
		width: 300rpx;
		margin-right: 20rpx;
		vertical-align: top;
		white-space: normal;
	}

	.id-bk-img {
		position: relative;
	}

	.id-bk-corner {
		position: absolute;
		left: 0;
		top: 0;
		padding: 0 12rpx;
		height: 40rpx;
		line-height: 40rpx;
		border-radius: 16rpx 0 16rpx 0;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-orange;
	}

	.id-bk-name {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		margin-top: 10rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		line-height: 1.4;
		color: $hx-text-1;
	}

	.id-bk-tags {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		margin-top: 8rpx;
	}

	.id-bk-tag {
		margin-right: 10rpx;
		padding: 0 10rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-green-text;
		background: $hx-green-tag-bg;
	}

	.id-bk-min {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.id-bk-price {
		display: block;
		margin-top: 8rpx;
		font-size: 34rpx;
		font-weight: bold;
		color: $hx-green-text;
	}

	.id-bk-unit {
		font-size: $hx-fs-caption;
		font-weight: normal;
	}

	.id-bk-low {
		font-size: $hx-fs-caption;
		font-weight: normal;
		color: $hx-orange;
	}

	.id-bk-acts {
		display: flex;
		margin-top: 12rpx;
	}

	.id-bk-act {
		flex: 1;
		height: 56rpx;
		line-height: 56rpx;
		text-align: center;
		border-radius: 28rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
		border: 2rpx solid $hx-green-dark;

		&.main {
			margin-left: 12rpx;
			color: #fff;
			background: $hx-green-dark;
		}
	}

	.id-note {
		margin-top: 16rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-3;
	}

	.id-ent {
		display: flex;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.id-ent-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.id-ent-name {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.id-ent-tags {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-orange;
	}

	.id-ent-intro {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}
</style>
