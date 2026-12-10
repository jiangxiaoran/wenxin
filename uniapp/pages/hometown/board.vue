<template>
	<view class="hx-page">
		<hx-nav :title="navTitle" />
		<hx-head :channels="channels" :crumbs="crumbs" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !board">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="board">
				<!-- 同类榜单切换 -->
				<view class="hx-card bd-tabs" v-if="siblings.length > 1">
					<view v-for="s in siblings" :key="s.id" class="bd-tab" :class="{ on: s.id === board.id }" @click="switchBoard(s.id)">
						<text>{{ s.name }}</text>
					</view>
				</view>

				<!-- 阶段与我的票数 -->
				<view class="bd-status">
					<text class="bd-stage" :class="'st-' + board.stage">{{ board.stage_name }}</text>
					<text class="bd-period" v-if="board.period_label">{{ board.period_label }}</text>
					<text class="bd-deadline" v-if="board.stage === 'VOTING' && board.vote_end_at">截止 {{ shortTime(board.vote_end_at) }}</text>
					<text class="bd-quota" v-if="board.my.can_vote">{{ quotaText }}</text>
				</view>

				<!-- 前三名 -->
				<view class="hx-card bd-podium-card" v-if="podium.length">
					<view class="bd-podium-title">
						<view class="bd-line"></view><text>{{ board.board_type === 'VOTE' ? '前三名' : '上榜名单' }}</text><view class="bd-line"></view>
					</view>
					<view class="bd-podium">
						<view v-for="m in podium" :key="m.id" class="bd-pod" :class="'pos-' + m.rank" @click="openCandidate(m)">
							<view class="bd-pod-avatar">
								<hx-img :src="m.avatar" :width="m.rank === 1 && podium.length > 1 ? '170rpx' : '150rpx'" :height="m.rank === 1 && podium.length > 1 ? '170rpx' : '150rpx'" round :text="m.name" />
								<image v-if="m.rank <= 3" class="bd-medal" :src="'/static/hometown/rank-' + m.rank + '.png'" mode="aspectFit" />
							</view>
							<text class="bd-pod-name">{{ m.name }}</text>
							<text class="bd-pod-title">{{ m.title || ' ' }}</text>
							<text class="bd-votes" v-if="board.show_votes">{{ m.vote_count }}<text class="bd-unit">票</text></text>
							<text class="bd-stars" v-else-if="m.star_level > 0">{{ stars(m.star_level) }}</text>
							<view v-if="board.my.can_vote" class="bd-vote-btn" :class="btnClass(m)" @click.stop="vote(m)">{{ btnText(m) }}</view>
						</view>
					</view>
				</view>

				<!-- 第 4 名起 -->
				<view class="hx-card bd-list" v-if="rest.length">
					<view class="bd-row" v-for="m in rest" :key="m.id" @click="openCandidate(m)">
						<text class="bd-no">{{ m.rank }}</text>
						<hx-img :src="m.avatar" width="96rpx" height="96rpx" round :text="m.name" />
						<view class="bd-row-info">
							<text class="bd-row-name">{{ m.name }}</text>
							<text class="bd-row-title">{{ m.title }}<text class="bd-frozen" v-if="m.frozen"> · 核查中</text></text>
						</view>
						<text class="bd-votes" v-if="board.show_votes">{{ m.vote_count }}<text class="bd-unit">票</text></text>
						<text class="bd-stars" v-else-if="m.star_level > 0">{{ stars(m.star_level) }}</text>
						<view v-if="board.my.can_vote" class="bd-vote-btn small" :class="btnClass(m)" @click.stop="vote(m)">{{ btnText(m) }}</view>
					</view>
				</view>

				<view class="hx-empty" v-if="board.candidates.length === 0">候选人正在征集中</view>

				<!-- 评选规则 -->
				<view class="bd-rule" @click="ruleOpen = !ruleOpen">
					<image class="bd-rule-icon" src="/static/hometown/ent-doc.png" mode="aspectFit" />
					<text class="bd-rule-text">{{ board.board_type === 'VOTE' ? '评选规则' : '认定标准' }}</text>
					<image class="bd-rule-arrow" :class="{ open: ruleOpen }" src="/static/hometown/arrow.png" mode="aspectFit" />
				</view>
				<view class="hx-card bd-rule-body" v-if="ruleOpen">
					<rich-text v-if="board.rule_html" :nodes="board.rule_html" />
					<text v-else class="hx-text">{{ defaultRule }}</text>
				</view>
				<view class="hx-foot" v-if="board.board_type === 'VOTE'">投票须登录并绑定手机号 · 结果以主办方确认公示为准</view>
			</block>
		</view>

		<!-- 候选人事迹 -->
		<view class="bd-mask" v-if="detail" @click="detail = null">
			<view class="bd-sheet" @click.stop>
				<view class="bd-sheet-head">
					<hx-img :src="detail.avatar" width="120rpx" height="120rpx" round :text="detail.name" />
					<view class="bd-row-info">
						<text class="bd-row-name">{{ detail.name }}</text>
						<text class="bd-row-title">{{ detail.title }}{{ detail.vote_count !== null ? ' · ' + detail.vote_count + '票' : '' }}</text>
					</view>
					<text class="bd-close" @click="detail = null">关闭</text>
				</view>
				<scroll-view scroll-y class="bd-sheet-body">
					<rich-text v-if="detail.intro_html" :nodes="detail.intro_html" />
					<text v-else class="hx-text">暂无事迹介绍</text>
				</scroll-view>
				<view v-if="board && board.my.can_vote && current(detail.id)" class="bd-vote-btn big" :class="btnClass(current(detail.id))" @click="vote(current(detail.id))">{{ btnText(current(detail.id)) }}</view>
			</view>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, hxPost, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]
	const DEVICE_KEY = 'hx_device_id'

	/** 设备标识：本地生成并持久化，只用于投票防刷统计 */
	function deviceId() {
		let id = uni.getStorageSync(DEVICE_KEY)
		if (!id) {
			id = 'd' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10)
			uni.setStorageSync(DEVICE_KEY, id)
		}
		return id
	}

	/** 排行榜 / 评选投票（设计 §4.5） */
	export default {
		data() {
			return {
				boardId: 0, channels: CHANNELS, crumbs: [], siblings: [], board: null,
				error: '', ruleOpen: false, detail: null, voting: false,
				defaultRule: '每人每天可投若干票，同一候选人每天限投一次。投票须登录并绑定手机号，严禁刷票，异常票数将被核查作废。'
			}
		},
		computed: {
			navTitle() {
				if (!this.board) return '排行榜'
				return this.board.category_name || this.board.name
			},
			podium() {
				const list = (this.board && this.board.candidates || []).slice(0, 3)
				// 领奖台：二、一、三
				return list.length === 3 ? [list[1], list[0], list[2]] : list
			},
			rest() {
				return (this.board && this.board.candidates || []).slice(3)
			},
			quotaText() {
				const my = this.board.my
				if (!my.login) return '登录后可投票'
				return my.left > 0 ? '今日还可投 ' + my.left + ' 票' : '今日票数已用完'
			}
		},
		onLoad(e) {
			this.boardId = parseInt((e && (e.id || e.board_id)) || 0) || 0
			this.load()
		},
		onShow() {
			// 登录/绑定手机返回后刷新剩余票数
			if (this.board) this.load(true)
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: this.board ? this.board.name + ' · 快来为TA投票' : '排行榜', path: sharePath('/pages/hometown/board?id=' + this.boardId) }
		},
		methods: {
			load(silent) {
				if (!this.boardId) {
					this.error = '榜单参数错误'
					return Promise.resolve()
				}
				if (!silent) this.error = ''
				return hxGet('Board&met=detail', { board_id: this.boardId }).then(d => {
					this.board = d.board
					this.siblings = d.siblings || []
					this.crumbs = d.breadcrumb || []
				}).catch(e => {
					if (!silent) this.error = (e && e.msg) || '加载失败'
				})
			},
			switchBoard(id) {
				if (id === this.boardId) return
				this.boardId = id
				this.ruleOpen = false
				this.load()
			},
			current(id) {
				return (this.board.candidates || []).find(c => c.id === id) || null
			},
			votedToday(m) {
				const v = this.board.my.voted || {}
				return (v[m.id] || 0) >= (this.board.my.per_candidate_daily || 1)
			},
			btnClass(m) {
				if (m.frozen) return 'off'
				if (this.votedToday(m)) return 'done'
				if (this.board.my.login && this.board.my.left <= 0) return 'off'
				return ''
			},
			btnText(m) {
				if (m.frozen) return '核查中'
				if (this.votedToday(m)) return '已投'
				return '投票'
			},
			vote(m) {
				if (!m || this.voting) return
				if (!this.$state.hasLogin) {
					uni.navigateTo({ url: '/pages/index/login?type=1' })
					return
				}
				if (m.frozen || this.votedToday(m) || this.board.my.left <= 0) {
					toast(m.frozen ? '该候选人票数正在核查，暂停投票' : (this.votedToday(m) ? '今天已为TA投过票了' : '今日票数已用完，明天再来'))
					return
				}
				this.voting = true
				const info = this.$state.userInfo || {}
				hxPost('Board&met=vote', { candidate_id: m.id, device_id: deviceId(), openid: info.openId || '' }).then(d => {
					m.vote_count = d.vote_count
					this.board.my = d.my
					uni.showToast({ title: '投票成功', icon: 'success' })
				}).catch(e => {
					if (e && e.code === 'MOBILE_REQUIRED') {
						uni.showModal({
							title: '绑定手机号',
							content: '为保证投票公平，请先绑定手机号',
							confirmText: '去绑定',
							success: r => { if (r.confirm) uni.navigateTo({ url: '/pages/user/verifyPhone' }) }
						})
						return
					}
					if (e && e.code === 'UNAUTHORIZED') {
						uni.navigateTo({ url: '/pages/index/login?type=1' })
						return
					}
					toast(e && e.msg)
					if (e && /^VOTE_|CANDIDATE_FROZEN/.test(e.code || '')) this.load(true)
				}).finally(() => {
					this.voting = false
				})
			},
			openCandidate(m) {
				hxGet('Board&met=candidate', { id: m.id }).then(d => {
					this.detail = d
				}).catch(e => toast(e && e.msg))
			},
			stars(n) {
				return '★★★★★'.slice(0, Math.max(0, Math.min(5, n)))
			},
			shortTime(t) {
				return String(t || '').slice(5, 16).replace('-', '月').replace(' ', '日 ')
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-foot {
		padding: 12rpx 0 24rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.bd-tabs {
		display: flex;
		padding: 12rpx;
	}

	.bd-tab {
		flex: 1;
		height: 76rpx;
		line-height: 76rpx;
		text-align: center;
		border-radius: 16rpx;
		font-size: $hx-fs-tab;
		color: $hx-text-1;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-dark;
			font-weight: bold;
		}
	}

	.bd-status {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		margin: 0 4rpx 20rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.bd-stage {
		padding: 4rpx 16rpx;
		margin-right: 16rpx;
		border-radius: 8rpx;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;

		&.st-COUNTING {
			background: #FBEFD9;
			color: $hx-gold;
		}

		&.st-ARCHIVED {
			background: #ECECEC;
			color: $hx-text-2;
		}
	}

	.bd-period,
	.bd-deadline {
		margin-right: 16rpx;
	}

	.bd-quota {
		margin-left: auto;
		color: $hx-green-text;
		font-weight: bold;
	}

	.bd-podium-card {
		padding-bottom: 32rpx;
	}

	.bd-podium-title {
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: $hx-fs-h3;
		font-weight: bold;
		margin-bottom: 24rpx;
	}

	.bd-line {
		width: 100rpx;
		height: 2rpx;
		margin: 0 24rpx;
		background: linear-gradient(90deg, rgba(0, 0, 0, 0), #D5D8D3, rgba(0, 0, 0, 0));
	}

	.bd-podium {
		display: flex;
		align-items: flex-end;
		justify-content: space-around;
	}

	.bd-pod {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
		min-width: 0;

		&.pos-1 {
			margin-bottom: 12rpx;
		}
	}

	.bd-pod-avatar {
		position: relative;
		padding: 6rpx;
		border-radius: 50%;
		background: linear-gradient(135deg, #E9D7A8, #C88729);
	}

	.pos-2 .bd-pod-avatar {
		background: linear-gradient(135deg, #E6E9EC, #9EA3A8);
	}

	.pos-3 .bd-pod-avatar {
		background: linear-gradient(135deg, #EBC6A8, #B4693A);
	}

	.bd-medal {
		position: absolute;
		right: -18rpx;
		bottom: -6rpx;
		width: 64rpx;
		height: 64rpx;
	}

	.bd-pod-name {
		margin-top: 16rpx;
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-text-1;
	}

	.bd-pod-title {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.bd-votes {
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-text;
	}

	.bd-pod .bd-votes {
		margin-top: 8rpx;
	}

	.bd-unit {
		margin-left: 4rpx;
		font-size: $hx-fs-caption;
		font-weight: normal;
	}

	.bd-stars {
		color: $hx-gold;
		font-size: $hx-fs-caption;
		letter-spacing: 2rpx;
	}

	.bd-vote-btn {
		margin-top: 14rpx;
		min-width: 120rpx;
		height: 56rpx;
		line-height: 56rpx;
		padding: 0 24rpx;
		border-radius: 28rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: #fff;
		background: linear-gradient(90deg, $hx-nav-start, $hx-nav-end);

		&.small {
			margin: 0 0 0 20rpx;
			min-width: 104rpx;
			padding: 0 16rpx;
		}

		&.big {
			margin: 24rpx 0 0;
			height: 80rpx;
			line-height: 80rpx;
			border-radius: 40rpx;
			font-size: $hx-fs-body;
		}

		&.done {
			background: $hx-green-tag-bg;
			color: $hx-green-dark;
		}

		&.off {
			background: #E6E6E3;
			color: $hx-text-3;
		}
	}

	.bd-list {
		padding-top: 8rpx;
		padding-bottom: 8rpx;
	}

	.bd-row {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}
	}

	.bd-no {
		width: 52rpx;
		font-size: $hx-fs-h3;
		color: $hx-text-2;
	}

	.bd-row-info {
		flex: 1;
		min-width: 0;
		display: flex;
		flex-direction: column;
		margin-left: 24rpx;
	}

	.bd-row-name {
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-text-1;
	}

	.bd-row-title {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.bd-frozen {
		color: $hx-orange;
	}

	.bd-rule {
		display: flex;
		align-items: center;
		height: 96rpx;
		padding: 0 $hx-card-pad;
		margin-bottom: 20rpx;
		border-radius: $hx-radius;
		background: $hx-green-tag-bg;
	}

	.bd-rule-icon {
		width: 40rpx;
		height: 40rpx;
	}

	.bd-rule-text {
		flex: 1;
		margin-left: 16rpx;
		font-size: $hx-fs-tab;
		color: $hx-text-1;
	}

	.bd-rule-arrow {
		width: 28rpx;
		height: 28rpx;
		transition: transform .2s;

		&.open {
			transform: rotate(90deg);
		}
	}

	.bd-rule-body {
		font-size: $hx-fs-body;
		line-height: 1.8;
		color: #333;
	}

	.bd-mask {
		position: fixed;
		left: 0;
		top: 0;
		right: 0;
		bottom: 0;
		z-index: 999;
		display: flex;
		align-items: flex-end;
		background: rgba(0, 0, 0, .45);
	}

	.bd-sheet {
		width: 100%;
		padding: 32rpx 32rpx calc(32rpx + env(safe-area-inset-bottom));
		border-radius: 32rpx 32rpx 0 0;
		background: #fff;
		box-sizing: border-box;
	}

	.bd-sheet-head {
		display: flex;
		align-items: center;
		margin-bottom: 24rpx;
	}

	.bd-close {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
		padding: 12rpx;
	}

	.bd-sheet-body {
		max-height: 55vh;
		font-size: $hx-fs-body;
		line-height: 1.8;
		color: #333;
	}
</style>
