<template>
	<view class="hx-page">
		<hx-nav title="文明积分" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="cp-hero">
					<text class="cp-region">{{ d.region.name }} · {{ d.year }} 年度</text>
					<text class="cp-balance">{{ d.balance }}</text>
					<text class="cp-unit">当前文明积分</text>
					<view class="cp-stats">
						<view class="cp-stat"><text class="cp-stat-n">{{ d.total_earned }}</text><text class="cp-stat-l">本年累计获得</text></view>
						<view class="cp-stat"><text class="cp-stat-n">{{ d.total_used }}</text><text class="cp-stat-l">已兑换</text></view>
						<view class="cp-stat"><text class="cp-stat-n">{{ d.rank || '-' }}</text><text class="cp-stat-l">本村排名</text></view>
					</view>
				</view>
				<view class="cp-warn" v-if="d.clear_tip">{{ d.clear_tip }}</view>
				<!-- #ifdef MP-WEIXIN -->
				<view class="cp-sub" v-if="canSub" @click="subscribe">
					<uni-icons type="sound-filled" size="18" color="#2B6E37" />
					<text>开启积分变动提醒（微信通知）</text>
				</view>
				<!-- #endif -->

				<view class="hx-card">
					<hx-title title="积分兑换" small />
					<view class="cp-ex" v-if="d.exchange_open" @click="goExchange">
						<view class="cp-ex-body">
							<text class="cp-ex-title">兑换商城积分</text>
							<text class="cp-ex-sub">兑换后可在商城积分商城使用</text>
						</view>
						<text class="cp-ex-btn">去兑换</text>
					</view>
					<text class="cp-text" v-else>本村暂未开放兑换商城积分，开放后会通知大家。</text>
					<view class="cp-ex cp-ex-goods" v-if="d.goods_open" @click="goGoods">
						<view class="cp-ex-body">
							<text class="cp-ex-title">兑换本村好物</text>
							<text class="cp-ex-sub">村级店铺包邮发货，0 元下单</text>
						</view>
						<text class="cp-ex-btn">去兑换</text>
					</view>
					<text class="cp-text cp-soon" v-else>兑换本村好物暂未上架商品，上架后会通知大家。</text>
				</view>

				<view class="hx-card">
					<hx-title title="积分规则" small />
					<view class="cp-rule" v-for="(r, i) in d.rules" :key="i">
						<text class="cp-rule-no">{{ i + 1 }}</text>
						<text class="cp-text">{{ r }}</text>
					</view>
				</view>

				<view class="hx-card">
					<hx-title title="积分明细" small />
					<view class="cp-log" v-for="l in logs.items" :key="l.id">
						<view class="cp-log-body">
							<text class="cp-log-title">{{ l.title }}</text>
							<text class="cp-log-remark">{{ l.date }}{{ l.remark ? ' · ' + l.remark : '' }}</text>
						</view>
						<text class="cp-log-num" :class="{ minus: l.change < 0 }">{{ l.change > 0 ? '+' : '' }}{{ l.change }}</text>
					</view>
					<view class="hx-empty small" v-if="!logs.items.length">暂无积分记录</view>
					<view class="cp-more" v-if="logs.page < logs.total" @click="more">加载更多</view>
				</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, needLogin, toast, hxLoadTemplates, hxSubscribe } from '@/common/hometown.js'

	/** 我的文明积分：余额、排名、规则、明细（按村、按年度；每年 12 月 31 日清零） */
	export default {
		data() {
			return { regionId: 0, d: null, error: '', logs: { items: [], page: 1, total: 0 }, canSub: false }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			if (needLogin(this)) this.load()
			this.loaded = true
			hxLoadTemplates().then(t => {
				this.canSub = !!(t && t.CIVIL)
			})
		},
		onShow() {
			// 从兑换页返回时刷新余额
			if (this.loaded && this.d) this.load()
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			this.more()
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Civil&met=mine', { region_id: this.regionId }).then(d => {
					this.d = d
					this.logs = d.logs
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			goGoods() {
				uni.navigateTo({ url: '/pages/hometown/civil-goods?region_id=' + this.regionId })
			},
			goExchange() {
				uni.navigateTo({ url: '/pages/hometown/civil-exchange?region_id=' + this.regionId })
			},
			subscribe() {
				hxSubscribe(['CIVIL']).then(n => toast(n ? '已开启，积分有变动会通知您' : '未开启提醒'))
			},
			more() {
				if (this.loadingMore || this.logs.page >= this.logs.total) return
				this.loadingMore = true
				hxGet('Civil&met=logs', { region_id: this.regionId, page: this.logs.page + 1 }).then(d => {
					this.logs = Object.assign({}, d, { items: this.logs.items.concat(d.items) })
				}).catch(err => toast(err && err.msg)).finally(() => {
					this.loadingMore = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 30rpx 0;
	}

	.cp-hero {
		margin-bottom: 20rpx;
		padding: 36rpx 30rpx 28rpx;
		border-radius: 24rpx;
		background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);
		color: #fff;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.cp-region {
		font-size: $hx-fs-caption;
		opacity: .9;
	}

	.cp-balance {
		margin-top: 10rpx;
		font-size: 88rpx;
		font-weight: bold;
		line-height: 1.1;
	}

	.cp-unit {
		font-size: $hx-fs-body;
		opacity: .9;
	}

	.cp-stats {
		display: flex;
		width: 100%;
		margin-top: 28rpx;
		padding-top: 22rpx;
		border-top: 1rpx solid rgba(255, 255, 255, .3);
	}

	.cp-stat {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.cp-stat-n {
		font-size: $hx-fs-h1;
		font-weight: bold;
	}

	.cp-stat-l {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		opacity: .9;
	}

	.cp-warn {
		margin-bottom: 20rpx;
		padding: 18rpx 24rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
		background: #FBEBDD;
	}

	.cp-sub {
		display: flex;
		align-items: center;
		justify-content: center;
		margin-bottom: 20rpx;
		padding: 18rpx 0;
		border-radius: 12rpx;
		background: #fff;
		font-size: $hx-fs-body;
		color: $hx-green-text;

		text {
			margin-left: 8rpx;
		}
	}

	.cp-ex {
		display: flex;
		align-items: center;
		padding: 24rpx;
		border-radius: 16rpx;
		background: $hx-green-tag-bg;
	}

	.cp-ex-body {
		flex: 1;
	}

	.cp-ex-title {
		display: block;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-text;
	}

	.cp-ex-sub {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.cp-ex-btn {
		padding: 0 30rpx;
		height: 60rpx;
		line-height: 60rpx;
		border-radius: 30rpx;
		font-size: $hx-fs-body;
		color: #fff;
		background: $hx-green-dark;
	}

	.cp-soon {
		margin-top: 16rpx;
		color: $hx-text-3;
	}

	.cp-text {
		flex: 1;
		font-size: $hx-fs-body;
		line-height: 1.7;
		color: $hx-text-1;
	}

	.cp-rule {
		display: flex;
		align-items: flex-start;
		padding: 8rpx 0;
	}

	.cp-rule-no {
		flex-shrink: 0;
		width: 36rpx;
		height: 36rpx;
		line-height: 36rpx;
		margin: 6rpx 14rpx 0 0;
		border-radius: 50%;
		text-align: center;
		font-size: $hx-fs-small;
		color: #fff;
		background: $mainColor;
	}

	.cp-log {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}
	}

	.cp-log-body {
		flex: 1;
		min-width: 0;
		display: flex;
		flex-direction: column;
	}

	.cp-log-title {
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.cp-log-remark {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.cp-log-num {
		margin-left: 16rpx;
		font-size: $hx-fs-h1;
		font-weight: bold;
		color: #2F8A43;

		&.minus {
			color: $hx-text-3;
		}
	}

	.cp-more {
		padding: 20rpx 0 4rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}
</style>
