<template>
	<view class="hx-page">
		<hx-nav title="乡风文明" />
		<hx-head v-if="d" :channels="channels" :crumbs="d.breadcrumb" tail="乡风文明" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<!-- 文明评选 -->
				<view class="hx-card" v-if="d.selects.length">
					<hx-title title="文明评选" />
					<scroll-view scroll-x class="cv-sel-scroll">
						<view class="cv-sel-row">
							<view class="cv-sel" v-for="(s, i) in d.selects" :key="s.id" @click="openBoard(s)">
								<view class="cv-sel-tag">
									<uni-icons :type="selIcon(i)" size="16" color="#fff" />
									<text>{{ s.name }}</text>
								</view>
								<image class="cv-sel-img" :src="s.icon || ('/static/hometown/civil-sel-' + (s.index + 1) + '.png')" mode="aspectFill" />
								<text class="cv-sel-stage">{{ s.stage_name }}</text>
							</view>
						</view>
					</scroll-view>
				</view>

				<!-- 文明实践 -->
				<view class="hx-card">
					<hx-title title="文明实践" />
					<view class="cv-grid">
						<view class="cv-cell" v-for="p in d.practice" :key="p.name" @click="go(p.url)">
							<image class="cv-cell-img" :src="'/static/hometown/' + p.icon + '.png'" mode="aspectFit" />
							<text class="cv-cell-name">{{ p.name }}</text>
						</view>
					</view>
				</view>

				<!-- 积分动态 -->
				<view class="hx-card" v-if="d.region.level >= 5">
					<hx-title title="积分动态" :more="d.logs ? '我的积分' : ''" @more="goPoints" />
					<block v-if="d.logs">
						<view class="cv-log" v-for="l in d.logs" :key="l.id">
							<view class="cv-check" :class="{ minus: l.change < 0 }">
								<uni-icons :type="l.change > 0 ? 'checkmarkempty' : 'minus'" size="16" color="#fff" />
							</view>
							<view class="cv-log-body">
								<text class="cv-log-title">{{ l.title }}</text>
								<text class="cv-log-remark" v-if="l.remark">{{ l.remark }}</text>
							</view>
							<text class="cv-log-num" :class="{ minus: l.change < 0 }">{{ l.change > 0 ? '+' : '' }}{{ l.change }}</text>
							<text class="cv-log-date">{{ l.date }}</text>
						</view>
						<view class="hx-empty small" v-if="!d.logs.length">还没有文明积分，参加村里的志愿服务、环境整治等活动就能获得</view>
					</block>
					<view class="cv-login" v-else @click="goPoints">
						<text>登录后查看我的文明积分</text>
						<image class="cv-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
					</view>
				</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, needLogin, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]
	const SEL_ICONS = ['home-filled', 'heart-filled', 'hand-thumbsup-filled']

	/** 乡风文明（设计 §4.9，效果图「乡风文明」）：文明评选、文明实践、积分动态 */
	export default {
		data() {
			return { regionId: 0, channels: CHANNELS, d: null, error: '' }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.load()
		},
		onShow() {
			if (this.d) this.load(true)
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: '乡风文明', path: sharePath('/pages/hometown/civil?region_id=' + this.regionId) }
		},
		methods: {
			load(silent) {
				if (!silent) this.error = ''
				return hxGet('Civil&met=page', { region_id: this.regionId }).then(d => {
					this.d = d
				}).catch(err => {
					if (!silent) this.error = (err && err.msg) || '加载失败'
				})
			},
			selIcon(i) {
				return SEL_ICONS[i % 3]
			},
			openBoard(s) {
				openPage('/pages/hometown/board?id=' + s.id)
			},
			go(url) {
				if (url) openPage(url)
			},
			goPoints() {
				if (needLogin(this)) openPage('/pages/hometown/civil-points?region_id=' + this.regionId)
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 30rpx 0;
		font-size: $hx-fs-caption;
	}

	.cv-sel-scroll {
		width: 100%;
		white-space: nowrap;
	}

	.cv-sel-row {
		display: flex;
	}

	.cv-sel {
		flex-shrink: 0;
		width: 33.33%;
		min-width: 200rpx;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.cv-sel-tag {
		display: flex;
		align-items: center;
		padding: 8rpx 22rpx;
		border-radius: 12rpx;
		background: #2F8A43;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: #fff;

		text {
			margin-left: 8rpx;
		}
	}

	.cv-sel-img {
		width: 170rpx;
		height: 170rpx;
		margin-top: 18rpx;
		border-radius: 50%;
	}

	.cv-sel-stage {
		margin-top: 8rpx;
		font-size: $hx-fs-small;
		color: $hx-text-3;
	}

	.cv-grid {
		display: flex;
		flex-wrap: wrap;
	}

	.cv-cell {
		width: 33.33%;
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 14rpx 0 20rpx;
	}

	.cv-cell-img {
		width: 112rpx;
		height: 112rpx;
	}

	.cv-cell-name {
		margin-top: 12rpx;
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.cv-log {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}
	}

	.cv-check {
		flex-shrink: 0;
		width: 44rpx;
		height: 44rpx;
		border-radius: 50%;
		background: #2F8A43;
		display: flex;
		align-items: center;
		justify-content: center;

		&.minus {
			background: #A5A8A3;
		}
	}

	.cv-log-body {
		flex: 1;
		min-width: 0;
		margin: 0 16rpx;
		display: flex;
		flex-direction: column;
	}

	.cv-log-title {
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.cv-log-remark {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.cv-log-num {
		font-size: $hx-fs-h1;
		font-weight: bold;
		color: #2F8A43;

		&.minus {
			color: $hx-text-3;
		}
	}

	.cv-log-date {
		width: 170rpx;
		text-align: right;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.cv-login {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 16rpx 0;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.cv-arrow {
		width: 28rpx;
		height: 28rpx;
		opacity: .6;
	}
</style>
