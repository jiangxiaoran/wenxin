<template>
	<view class="hx-page">
		<hx-nav title="村民会客厅" />
		<hx-head :channels="channels" :crumbs="crumbs" tail="村民会客厅" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !region">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="region">
				<!-- 村干部名片 -->
				<view class="hx-card">
					<hx-title title="村干部名片" icon="person" />
					<view class="hl-cadre" v-for="c in cadres" :key="c.id">
						<view class="hl-avatar">
							<image v-if="c.avatar" :src="c.avatar" mode="aspectFill" class="hl-avatar-img" />
							<uni-icons v-else type="person-filled" size="46" color="#3A9450" />
						</view>
						<view class="hl-cadre-body">
							<text class="hl-cadre-name">{{ c.name }}<text v-if="c.position"> · {{ c.position }}</text></text>
							<text class="hl-cadre-intro" v-if="c.intro">{{ c.intro }}</text>
							<text class="hl-cadre-promise" v-if="c.promise">服务承诺：{{ c.promise }}</text>
						</view>
					</view>
					<view class="hx-empty small" v-if="!cadres.length">村干部信息正在完善中</view>
				</view>

				<!-- 服务入口 -->
				<view class="hx-card">
					<hx-title title="服务入口" icon="sprout" />
					<view class="hl-grid">
						<view class="hl-entry" @click="goForm('MESSAGE')">
							<view class="hl-entry-icon c-green"><uni-icons type="chatbubble-filled" size="28" color="#fff" /></view>
							<text>在线留言</text>
						</view>
						<view class="hl-entry" @click="goAppointment">
							<view class="hl-entry-icon c-orange"><view class="hl-cal"><view class="hl-cal-top" /><view class="hl-cal-ring l" /><view class="hl-cal-ring r" /><view class="hl-cal-dots"><view v-for="n in 4" :key="n" class="hl-cal-dot" /></view></view></view>
							<text>预约面谈</text>
						</view>
						<view class="hl-entry" @click="goForm('MAILBOX')">
							<view class="hl-entry-icon c-blue"><uni-icons type="email-filled" size="28" color="#fff" /></view>
							<text>意见信箱</text>
						</view>
						<view class="hl-entry" @click="call">
							<view class="hl-entry-icon c-teal"><uni-icons type="phone-filled" size="28" color="#fff" /></view>
							<text>联系电话</text>
						</view>
					</view>
					<view class="hl-links">
						<text @click="goMine">我的留言与预约</text>
						<text class="hl-sep">|</text>
						<text @click="goForm('REPORT')">监督举报（直达镇街）</text>
					</view>
				</view>

				<!-- 办理数据 -->
				<view class="hx-card">
					<hx-title title="办理数据" icon="clock" />
					<view class="hl-stats">
						<view class="hl-stat">
							<text class="hl-stat-label">留言回复</text>
							<text class="hl-stat-num">{{ stats.reply_rate === null ? '-' : stats.reply_rate }}<text class="hl-unit" v-if="stats.reply_rate !== null">%</text></text>
						</view>
						<view class="hl-stat">
							<text class="hl-stat-label">已办结</text>
							<text class="hl-stat-num">{{ stats.done }}<text class="hl-unit">件</text></text>
						</view>
						<view class="hl-stat">
							<text class="hl-stat-label">平均响应</text>
							<text class="hl-stat-num" v-if="stats.avg_days === 0">当天</text>
							<text class="hl-stat-num" v-else>{{ stats.avg_days === null ? '-' : stats.avg_days }}<text class="hl-unit" v-if="stats.avg_days !== null">天</text></text>
						</view>
					</view>
				</view>

				<!-- 留言办理公示 -->
				<view class="hx-card">
					<hx-title title="留言办理公示" icon="scroll" :more="publicTotal > publicList.length ? '查看更多' : ''" @more="goPublic" />
					<view class="hl-pub" v-for="m in publicList" :key="m.id" :class="'st-' + m.status" @click="goDetail(m.id)">
						<text class="hl-pub-title">{{ m.title }}</text>
						<view class="hl-pub-reply">
							<text class="hl-pub-label">办理回复：</text>
							<text class="hl-pub-text">{{ m.reply }}</text>
							<text class="hl-badge" :class="'st-' + m.status">{{ m.status_name }}</text>
						</view>
					</view>
					<view class="hx-empty small" v-if="!publicList.length">暂无公示</view>
				</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	/** 书记会客厅（设计 §4.6，效果图「村03」） */
	export default {
		data() {
			return {
				regionId: 0, channels: CHANNELS, crumbs: [], region: null, cadres: [], phone: '', hasSlots: false,
				stats: { reply_rate: null, done: 0, avg_days: null }, publicList: [], publicTotal: 0, error: ''
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.load()
		},
		onShow() {
			if (this.region) this.load(true)
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: (this.region ? this.region.name : '') + '村民会客厅', path: sharePath('/pages/hometown/hall?region_id=' + this.regionId) }
		},
		methods: {
			load(silent) {
				if (!silent) this.error = ''
				return hxGet('Message&met=hall', { region_id: this.regionId }).then(d => {
					this.region = d.region
					this.crumbs = d.breadcrumb || []
					this.cadres = d.cadres || []
					this.phone = d.phone || ''
					this.hasSlots = !!d.has_slots
					this.stats = d.stats
					this.publicList = d.public || []
					this.publicTotal = d.public_total || 0
				}).catch(e => {
					if (!silent) this.error = (e && e.msg) || '加载失败'
				})
			},
			goForm(channel) {
				openPage('/pages/hometown/message-form?region_id=' + this.regionId + '&channel=' + channel)
			},
			goAppointment() {
				openPage('/pages/hometown/appointment?region_id=' + this.regionId)
			},
			goMine() {
				openPage('/pages/hometown/messages?mode=mine')
			},
			goPublic() {
				openPage('/pages/hometown/messages?mode=public&region_id=' + this.regionId)
			},
			goDetail(id) {
				openPage('/pages/hometown/message-detail?id=' + id)
			},
			call() {
				if (!this.phone) {
					toast('村里还没有公布联系电话')
					return
				}
				uni.makePhoneCall({ phoneNumber: this.phone.replace(/[^0-9]/g, '') })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 30rpx 0;
	}

	.hl-cadre {
		display: flex;
		align-items: center;
		padding: 12rpx 0;
	}

	.hl-avatar {
		flex-shrink: 0;
		width: 150rpx;
		height: 150rpx;
		border-radius: 50%;
		overflow: hidden;
		display: flex;
		align-items: center;
		justify-content: center;
		background: #ECF1EA;
	}

	.hl-avatar-img {
		width: 150rpx;
		height: 150rpx;
	}

	.hl-cadre-body {
		flex: 1;
		min-width: 0;
		margin-left: 28rpx;
		display: flex;
		flex-direction: column;
	}

	.hl-cadre-name {
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
	}

	.hl-cadre-intro {
		margin-top: 8rpx;
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.hl-cadre-promise {
		margin-top: 8rpx;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.hl-grid {
		display: flex;
		flex-wrap: wrap;
	}

	.hl-entry {
		width: 50%;
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 20rpx 0;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.hl-entry-icon {
		width: 100rpx;
		height: 100rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-bottom: 14rpx;

		&.c-green { background: linear-gradient(180deg, #4CB060, #36974A); }
		&.c-orange { background: linear-gradient(180deg, #F29A45, #E5782A); }
		&.c-blue { background: linear-gradient(180deg, #5C93E0, #3F79C7); }
		&.c-teal { background: linear-gradient(180deg, #3BB9A4, #23A08B); }
	}

	.hl-cal {
		position: relative;
		width: 48rpx;
		height: 44rpx;
		border-radius: 8rpx;
		background: #fff;
		overflow: visible;
	}

	.hl-cal-top {
		height: 12rpx;
		border-radius: 8rpx 8rpx 0 0;
		background: #FBD3AE;
	}

	.hl-cal-ring {
		position: absolute;
		top: -6rpx;
		width: 6rpx;
		height: 14rpx;
		border-radius: 3rpx;
		background: #fff;

		&.l { left: 10rpx; }
		&.r { right: 10rpx; }
	}

	.hl-cal-dots {
		display: flex;
		flex-wrap: wrap;
		padding: 6rpx 7rpx 0;
	}

	.hl-cal-dot {
		width: 10rpx;
		height: 8rpx;
		margin: 0 6rpx 6rpx 0;
		background: #E5782A;

		&:nth-child(2n) { margin-right: 0; }
	}

	.hl-links {
		display: flex;
		justify-content: center;
		align-items: center;
		padding-top: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.hl-sep {
		margin: 0 20rpx;
		color: #D0D4CE;
	}

	.hl-stats {
		display: flex;
	}

	.hl-stat {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 8rpx 0;
		border-right: 1rpx solid #E6E8E3;

		&:last-child {
			border-right: 0;
		}
	}

	.hl-stat-label {
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.hl-stat-num {
		margin-top: 8rpx;
		font-size: $hx-fs-h0;
		font-weight: bold;
		color: $hx-green-dark;
	}

	.hl-unit {
		margin-left: 4rpx;
		font-size: $hx-fs-body;
		font-weight: normal;
	}

	.hl-pub {
		margin-top: 16rpx;
		padding: 24rpx;
		border-radius: 16rpx;
		background: #EEF3EC;

		&.st-PROCESSING {
			background: #EBF1F8;
		}
	}

	.hl-pub-title {
		display: block;
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.hl-pub-reply {
		margin-top: 10rpx;
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		font-size: $hx-fs-body;
	}

	.hl-pub-label {
		color: $hx-text-2;
	}

	.hl-pub-text {
		color: $hx-text-1;
		margin-right: 12rpx;
	}

	.hl-badge {
		padding: 2rpx 16rpx;
		border-radius: 20rpx;
		font-size: $hx-fs-caption;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;

		&.st-PROCESSING {
			background: #DCE7F5;
			color: $hx-blue;
		}
	}
</style>
