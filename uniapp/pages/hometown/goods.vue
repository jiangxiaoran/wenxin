<template>
	<view class="hx-page">
		<hx-nav title="好物直达" />
		<view class="gd-head">
			<view class="hx-sbox">
				<image class="hx-sicon" src="/static/hometown/search.png" mode="aspectFit" />
				<input class="hx-sinput" v-model="kw" placeholder="搜索好物" placeholder-class="hx-ph" confirm-type="search" maxlength="30" @confirm="search" />
				<view class="hx-sclear" v-if="kw" @click="clearKw"><text>×</text></view>
				<view class="hx-sbtn" @click="search">搜索</view>
			</view>
			<scroll-view class="gd-tabs" scroll-x :show-scrollbar="false" v-if="channels.length > 1">
				<view class="gd-tab" v-for="c in channels" :key="c.id" :class="{ on: c.id === channelId }" @click="pick(c.id)">
					<text>{{ c.name }}</text>
					<view class="gd-tab-line" v-if="c.id === channelId"></view>
				</view>
			</scroll-view>
		</view>

		<view class="hx-body">
			<view class="hx-state" v-if="error && !list.length">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="reload">重新加载</text>
			</view>

			<view class="gd-banner" v-if="banners.length && !keyword">
				<swiper class="gd-swiper" circular :autoplay="banners.length > 1" interval="5000" :indicator-dots="banners.length > 1"
					indicator-active-color="#fff" indicator-color="rgba(255,255,255,.5)">
					<swiper-item v-for="b in banners" :key="b.id" @click="tapBanner(b)">
						<hx-img :src="b.image" width="702rpx" height="240rpx" radius="20rpx" text="" />
					</swiper-item>
				</swiper>
			</view>

			<view class="gd-local" v-if="regionName && hasLocal && !keyword">
				<text>📍 {{ regionName }}及周边的好物排在前面</text>
			</view>

			<view class="gd-grid">
				<view class="gd-card" v-for="g in list" :key="g.product_id" @click="goDetail(g)">
					<view class="gd-img">
						<hx-img :src="g.image" width="100%" height="339rpx" radius="0" :text="g.name" />
						<text class="gd-badge" v-if="g.local === 1">本地</text>
					</view>
					<view class="gd-info">
						<text class="gd-name">{{ g.name }}</text>
						<text class="gd-origin" v-if="g.origin">📍 {{ g.origin }}</text>
						<view class="gd-row">
							<view class="gd-price-box">
								<text class="gd-price"><text class="gd-yen">¥</text>{{ price(g.price) }}</text>
								<text class="gd-sold">已售 {{ g.sold }}</text>
							</view>
							<text class="gd-go">直达</text>
						</view>
					</view>
				</view>
			</view>

			<view class="hx-empty" v-if="!loading && !error && !list.length">{{ keyword ? '没有找到「' + keyword + '」相关好物' : '这个分类暂时没有商品' }}</view>
			<uni-load-more v-if="list.length || loading" :status="loading ? 'loading' : (page >= total ? 'noMore' : 'more')" />
		</view>
	</view>
</template>

<script>
	import { hxGet, openLink, toast, sharePath, openGoods } from '@/common/hometown.js'

	/** 好物直达（设计 §4.12，效果图 13）：商城商品频道，本镇村商品优先，点「直达」进商城详情下单 */
	export default {
		data() {
			return {
				regionId: 0, regionName: '', channels: [], channelId: 0, banners: [],
				kw: '', keyword: '', list: [], page: 0, total: 0, loading: false, error: '', seq: 0
			}
		},
		computed: {
			hasLocal() {
				return this.list.some(g => g.local > 0)
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.init()
		},
		onPullDownRefresh() {
			this.init().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			this.more()
		},
		onShareAppMessage() {
			return { title: (this.regionName ? this.regionName + '·' : '') + '好物直达', path: sharePath('/pages/hometown/goods?region_id=' + this.regionId) }
		},
		methods: {
			init() {
				this.error = ''
				return hxGet('Goods&met=page', { region_id: this.regionId }).then(d => {
					this.channels = d.channels || []
					this.banners = d.banners || []
					this.regionName = d.region ? d.region.name : ''
					if (!this.channels.some(c => c.id === this.channelId)) this.channelId = this.channels.length ? this.channels[0].id : 0
					return this.reload()
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			reload() {
				this.list = []
				this.page = 0
				this.total = 0
				return this.more()
			},
			more() {
				if (this.loading || (this.page > 0 && this.page >= this.total)) return Promise.resolve()
				this.loading = true
				this.error = ''
				const seq = ++this.seq
				return hxGet('Goods&met=lists', { channel_id: this.channelId, region_id: this.regionId, keyword: this.keyword, page: this.page + 1 }).then(d => {
					if (seq !== this.seq) return
					this.list = this.list.concat(d.items || [])
					this.page = d.page
					this.total = d.total
				}).catch(err => {
					if (seq !== this.seq) return
					this.error = (err && err.msg) || '加载失败'
					if (this.list.length) toast(this.error)
				}).finally(() => {
					if (seq === this.seq) this.loading = false
				})
			},
			pick(id) {
				if (id === this.channelId) return
				this.channelId = id
				this.loading = false
				this.reload()
			},
			search() {
				this.keyword = this.kw.trim()
				this.loading = false
				this.reload()
			},
			clearKw() {
				this.kw = ''
				if (this.keyword) this.search()
			},
			price(p) {
				return Number(p || 0).toFixed(2)
			},
			goDetail(g) {
				openGoods(g.product_id, 'GOODS', this.regionId)
			},
			tapBanner(b) {
				openLink(this, b.link_type, b.link_value)
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-sbox {
		display: flex;
		align-items: center;
		height: 76rpx;
		padding: 0 8rpx 0 28rpx;
		border-radius: 42rpx;
		background: #F4F6F3;
		box-shadow: none;
	}

	.hx-sicon {
		width: 36rpx;
		height: 36rpx;
	}

	.hx-sinput {
		flex: 1;
		min-width: 0;
		margin: 0 12rpx;
		font-size: $hx-fs-h3;
	}

	.hx-ph {
		color: #A0A4A0;
	}

	.hx-sclear {
		width: 40rpx;
		height: 40rpx;
		line-height: 36rpx;
		margin-right: 12rpx;
		text-align: center;
		border-radius: 50%;
		background: #D8DBD7;
		color: #fff;
		font-size: 30rpx;
	}

	.hx-sbtn {
		width: 128rpx;
		height: 60rpx;
		line-height: 60rpx;
		text-align: center;
		border-radius: 34rpx;
		background: linear-gradient(180deg, #3E9A52 0%, #2E7F41 100%);
		color: #fff;
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.gd-head {
		position: sticky;
		top: 0;
		z-index: 5;
		padding: 16rpx 24rpx 0;
		background: #fff;
	}

	.gd-tabs {
		white-space: nowrap;
		margin-top: 8rpx;
	}

	.gd-tab {
		display: inline-flex;
		flex-direction: column;
		align-items: center;
		padding: 18rpx 24rpx 12rpx;
		font-size: $hx-fs-body;
		color: $hx-text-2;

		&.on {
			color: $hx-green-dark;
			font-weight: bold;
		}
	}

	.gd-tab-line {
		margin-top: 8rpx;
		width: 56rpx;
		height: 6rpx;
		border-radius: 3rpx;
		background: $hx-green-dark;
	}

	.gd-banner {
		margin-bottom: 20rpx;
	}

	.gd-swiper {
		height: 240rpx;
		border-radius: 20rpx;
		overflow: hidden;
	}

	.gd-local {
		margin-bottom: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.gd-grid {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.gd-card {
		width: 339rpx;
		margin-bottom: 24rpx;
		border-radius: 20rpx;
		overflow: hidden;
		background: #fff;
	}

	.gd-img {
		position: relative;
	}

	.gd-badge {
		position: absolute;
		left: 0;
		top: 16rpx;
		padding: 0 14rpx;
		height: 40rpx;
		line-height: 40rpx;
		border-radius: 0 20rpx 20rpx 0;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-green-dark;
	}

	.gd-info {
		padding: 16rpx 18rpx 20rpx;
	}

	.gd-name {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		font-size: $hx-fs-body;
		line-height: 1.45;
		color: $hx-text-1;
		height: 2.9em;
	}

	.gd-origin {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.gd-row {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		margin-top: 10rpx;
	}

	.gd-price-box {
		flex: 1;
		min-width: 0;
	}

	.gd-price {
		display: block;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-price;
	}

	.gd-yen {
		font-size: $hx-fs-caption;
	}

	.gd-sold {
		display: block;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.gd-go {
		flex-shrink: 0;
		padding: 0 22rpx;
		height: 52rpx;
		line-height: 52rpx;
		border-radius: 26rpx;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-green-dark;
	}
</style>
