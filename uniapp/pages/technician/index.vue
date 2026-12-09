<template>
	<view class="page">
		<!-- 顶栏 -->
		<view class="head">
			<view class="head-row">
				<view class="avatar">{{ nameShort }}</view>
				<view class="head-main">
					<view class="name-line">
						<text class="name">{{ techName }}</text>
						<text class="badge" :class="online ? 'on' : 'off'">{{ online ? '接单中' : '已离线' }}</text>
					</view>
					<view class="sub">{{ technician.mobile || '-' }} · 平台派单履约</view>
				</view>
				<view class="head-act" @click="toggleOnline">{{ online ? '暂停' : '上线' }}</view>
			</view>
		</view>

		<!-- 四态 Tab -->
		<view class="tabs">
			<view
				v-for="(t, i) in tabs"
				:key="t.key"
				class="tab"
				:class="{ active: tab === t.key }"
				@click="switchTab(t.key)"
			>
				<text>{{ t.label }}</text>
				<text v-if="t.count > 0" class="dot">{{ t.count > 99 ? '99+' : t.count }}</text>
			</view>
		</view>

		<!-- 列表 -->
		<scroll-view scroll-y class="list" @scrolltolower="noop">
			<view v-if="denied" class="empty">
				<view class="empty-title">暂无技师权限</view>
				<view class="empty-desc">请联系运营在后台录入技师并审核通过后，使用本账号登录。</view>
			</view>
			<view v-else-if="loading" class="empty">加载中…</view>
			<view v-else-if="!filtered.length" class="empty">
				<view class="empty-title">暂无{{ currentTabLabel }}订单</view>
				<view class="empty-desc">平台派单后会出现在这里，下拉或点刷新获取最新。</view>
			</view>
			<view
				v-for="o in filtered"
				:key="o.id"
				class="card"
				@click="goDetail(o.id)"
			>
				<view class="card-top">
					<text class="svc">{{ o.service_name_snapshot }}</text>
					<text class="st">{{ statusLabel(o) }}</text>
				</view>
				<view class="meta">单号 {{ o.order_no }}</view>
				<view class="meta">预约 {{ o.appointment_date }} {{ o.appointment_time_slot || '' }}</view>
				<view class="meta">{{ o.contact_name }} {{ o.contact_mobile }}</view>
				<view class="addr">{{ o.address_detail || '地址见详情' }}</view>
				<view class="card-foot">
					<text class="price">¥{{ o.pay_amount_yuan || yuan(o.pay_amount) }}</text>
					<view class="quick" @click.stop>
						<button
							v-if="hasAction(o, 'accept')"
							class="qbtn"
							size="mini"
							:disabled="busyId===o.id"
							@click="confirmAccept(o)"
						>确认接单</button>
						<button
							v-if="hasAction(o, 'reject')"
							class="qbtn ghost"
							size="mini"
							:disabled="busyId===o.id"
							@click="confirmReject(o)"
						>拒单</button>
						<button
							v-if="hasAction(o, 'depart')"
							class="qbtn"
							size="mini"
							:disabled="busyId===o.id"
							@click="confirmAct(o, 'depart', '出发上门', '确认出发前往客户地址？')"
						>出发上门</button>
						<button
							v-if="hasAction(o, 'arrive')"
							class="qbtn"
							size="mini"
							:disabled="busyId===o.id"
							@click="confirmAct(o, 'arrive', '确认到达', '确认已到达客户地址？')"
						>确认到达</button>
						<button
							v-if="hasAction(o, 'start')"
							class="qbtn"
							size="mini"
							:disabled="busyId===o.id"
							@click="confirmAct(o, 'start', '开始服务', '确认开始上门服务？')"
						>开始服务</button>
						<button
							class="qbtn ghost"
							size="mini"
							@click="goDetail(o.id)"
						>{{ primaryActions(o).length ? '详情' : '去处理' }}</button>
					</view>
				</view>
			</view>
			<view class="safe-pad"></view>
		</scroll-view>

		<!-- 底栏 -->
		<view class="foot">
			<view class="foot-item" @click="goSettings">
				<text class="fi">设</text>
				<text>接单设置</text>
			</view>
			<view class="foot-item" @click="goWallet">
				<text class="fi">钱</text>
				<text>钱包提现</text>
			</view>
			<view class="foot-item" @click="goOrdersUser">
				<text class="fi">单</text>
				<text>我的用户单</text>
			</view>
			<view class="refresh" @click="reload">刷新列表</view>
		</view>
	</view>
</template>

<script>
const TABS = [
	{ key: 'todo', label: '待处理' },
	{ key: 'serving', label: '服务中' },
	{ key: 'confirm', label: '待确认' },
	{ key: 'done', label: '已完成' }
]

export default {
	data() {
		return {
			tab: 'todo',
			items: [],
			technician: {},
			counts: { todo: 0, serving: 0, confirm: 0, done: 0 },
			denied: false,
			loading: false,
			busy: false,
			busyId: 0
		}
	},
	computed: {
		tabs() {
			return TABS.map((t) => ({
				...t,
				count: Number(this.counts[t.key] || 0)
			}))
		},
		currentTabLabel() {
			const t = TABS.find((x) => x.key === this.tab)
			return (t && t.label) || ''
		},
		techName() {
			return (this.technician && this.technician.real_name) || '技师'
		},
		nameShort() {
			const n = this.techName
			return n ? n.slice(0, 1) : '师'
		},
		online() {
			return this.technician && this.technician.work_status === 'ONLINE'
		},
		filtered() {
			return (this.items || []).filter((o) => this.matchTab(o, this.tab))
		}
	},
	onShow() {
		this.reload()
	},
	methods: {
		noop() {},
		yuan(fen) {
			return (Number(fen || 0) / 100).toFixed(2)
		},
		matchTab(o, key) {
			const st = o.order_status
			if (key === 'todo') return st === 'ACCEPTED'
			if (key === 'serving') return st === 'IN_SERVICE'
			if (key === 'confirm') return st === 'PENDING_CONFIRM'
			if (key === 'done') return st === 'COMPLETED' || st === 'CANCELLED'
			return true
		},
		statusLabel(o) {
			if (o && o.tech_stage_label) return o.tech_stage_label
			const fs = o && o.fulfillment_status
			const fsMap = {
				NOT_STARTED: '待确认接单',
				WAITING_ARRIVAL: '已接单·待出发',
				EN_ROUTE: '前往客户途中',
				ARRIVED: '已到达·待开始',
				QUOTING: '报价确认中',
				IN_PROGRESS: '服务中',
				WAITING_CONFIRM: '待用户确认',
				COMPLETED: '已完成'
			}
			if (fs && fsMap[fs]) return fsMap[fs]
			const map = {
				ACCEPTED: '待确认接单',
				IN_SERVICE: '服务中',
				PENDING_CONFIRM: '待用户确认',
				COMPLETED: '已完成',
				CANCELLED: '已取消'
			}
			return map[o.order_status] || o.order_status
		},
		primaryActions(o) {
			if (o && Array.isArray(o.tech_next_actions) && o.tech_next_actions.length) {
				const list = o.tech_next_actions.filter((a) => a !== 'quote' && a !== 'complete')
				if (o.tech_accepted && list.indexOf('accept') >= 0) {
					return list.filter((a) => a !== 'accept')
				}
				return list
			}
			const fs = (o && o.fulfillment_status) || ''
			const os = (o && o.order_status) || ''
			const accepted = !!(o && o.tech_accepted)
			if (os === 'ACCEPTED' && !accepted) return ['accept', 'reject']
			if (os === 'ACCEPTED' && accepted && (fs === 'NOT_STARTED' || !fs || fs === 'WAITING_ARRIVAL')) {
				return ['depart', 'reject']
			}
			if (os === 'ACCEPTED' && fs === 'WAITING_ARRIVAL') return ['depart', 'reject']
			if ((os === 'ACCEPTED' || os === 'IN_SERVICE') && fs === 'EN_ROUTE') return ['arrive']
			if (fs === 'ARRIVED') return ['start']
			return []
		},
		hasAction(o, act) {
			return this.primaryActions(o).indexOf(act) >= 0
		},
		apiOk(res) {
			return res && Number(res.status) === 200
		},
		switchTab(key) {
			this.tab = key
		},
		ensureLogin() {
			if (this.$state && this.$state.hasLogin) return true
			uni.showModal({
				title: '需要登录',
				content: '请先登录商城账号',
				confirmText: '去登录',
				success: (r) => {
					if (r.confirm) uni.navigateTo({ url: '/pages/index/login' })
				}
			})
			return false
		},
		reload() {
			if (!this.ensureLogin()) {
				this.loading = false
				return
			}
			this.loading = true
			this.$get('index.php?ctl=Service_Tech&met=orders&typ=json', {})
				.then((res) => {
					if (!this.apiOk(res)) {
						this.items = []
						this.denied = Number(res && res.status) === 250
						const msg = (res && res.msg) || '加载失败'
						uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
						return
					}
					this.denied = false
					this.items = (res && res.data && res.data.items) || []
					this.technician = (res && res.data && res.data.technician) || {}
					this.recalcCounts()
				})
				.catch((e) => {
					this.items = []
					this.technician = {}
					this.counts = { todo: 0, serving: 0, confirm: 0, done: 0 }
					const msg = (e && e.msg) || ''
					this.denied = true
					if (msg) uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
				})
				.finally(() => {
					this.loading = false
				})
			this.$get('index.php?ctl=Service_Tech&met=profile&typ=json', {}).then((res) => {
				if (this.apiOk(res) && res.data) {
					if (res.data.technician) this.technician = res.data.technician
					if (res.data.counts) this.counts = res.data.counts
				}
			}).catch(() => {})
		},
		recalcCounts() {
			const c = { todo: 0, serving: 0, confirm: 0, done: 0 }
			;(this.items || []).forEach((o) => {
				if (this.matchTab(o, 'todo')) c.todo++
				else if (this.matchTab(o, 'serving')) c.serving++
				else if (this.matchTab(o, 'confirm')) c.confirm++
				else if (this.matchTab(o, 'done')) c.done++
			})
			this.counts = c
		},
		toggleOnline() {
			if (this.denied || this.busy) return
			const next = this.online ? 'OFFLINE' : 'ONLINE'
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=setWorkStatus&typ=json', { work_status: next })
				.then((res) => {
					this.technician = (res && res.data && res.data.technician) || this.technician
					uni.showToast({ title: next === 'ONLINE' ? '已上线接单' : '已暂停接单' })
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '切换失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		confirmAccept(o) {
			uni.showModal({
				title: '确认接单',
				content: '确认接受「' + (o.service_name_snapshot || '该服务') + '」订单？接单后请按预约时间上门。',
				confirmText: '确认接单',
				success: (r) => {
					if (r.confirm) this.quick(o, 'accept', '已接单，请按时出发')
				}
			})
		},
		confirmReject(o) {
			uni.showModal({
				title: '拒单',
				content: '拒单后订单将退回平台待派，确认拒绝？',
				confirmText: '确认拒单',
				confirmColor: '#ec673e',
				success: (r) => {
					if (!r.confirm) return
					this.busyId = o.id
					this.$post('index.php?ctl=Service_Tech&met=reject&typ=json', {
						order_id: o.id,
						reason: '技师拒单'
					})
						.then((res) => {
							if (!this.apiOk(res)) {
								uni.showToast({ title: (res && res.msg) || '拒单失败', icon: 'none' })
								return
							}
							uni.showToast({ title: '已拒单' })
							this.reload()
						})
						.catch((e) => {
							uni.showToast({ title: (e && e.msg) || '拒单失败', icon: 'none' })
						})
						.finally(() => {
							this.busyId = 0
						})
				}
			})
		},
		confirmAct(o, met, title, content) {
			uni.showModal({
				title: title || '确认操作',
				content: content || '确认执行该操作？',
				confirmText: '确认',
				success: (r) => {
					if (r.confirm) this.quick(o, met)
				}
			})
		},
		patchOrderAfterAccept(id) {
			this.items = (this.items || []).map((it) => {
				if (!it || Number(it.id) !== Number(id)) return it
				return {
					...it,
					tech_accepted: true,
					fulfillment_status: 'WAITING_ARRIVAL',
					tech_stage: 'wait_depart',
					tech_stage_label: '已接单·待出发',
					tech_next_actions: ['depart', 'reject']
				}
			})
			this.recalcCounts()
		},
		quick(o, met, okMsg) {
			this.busyId = o.id
			this.$post('index.php?ctl=Service_Tech&met=' + met + '&typ=json', { order_id: o.id })
				.then((res) => {
					if (!this.apiOk(res)) {
						uni.showToast({ title: (res && res.msg) || '操作失败', icon: 'none', duration: 3000 })
						return
					}
					if (met === 'accept') {
						this.patchOrderAfterAccept(o.id)
					}
					uni.showToast({ title: okMsg || '已更新' })
					this.reload()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '操作失败', icon: 'none' })
				})
				.finally(() => {
					this.busyId = 0
				})
		},
		goDetail(id) {
			uni.navigateTo({ url: '/pages/technician/order?id=' + id })
		},
		goSettings() {
			uni.navigateTo({ url: '/pages/technician/settings' })
		},
		goWallet() {
			uni.navigateTo({ url: '/pages/technician/wallet' })
		},
		goOrdersUser() {
			uni.navigateTo({ url: '/pages/service/orders' })
		}
	}
}
</script>

<style lang="scss" scoped>
$svc: #09bf8c;
$dark: #1e2927;
$gray: #71817d;
$bg: #f3f5f5;

.page {
	height: 100vh;
	background: $bg;
	display: flex;
	flex-direction: column;
	overflow: hidden;
	box-sizing: border-box;
}
.head {
	flex: none;
	background: linear-gradient(120deg, #e7f8f2 0%, #f7fafb 100%);
	padding: 28rpx 28rpx 20rpx;
}
.head-row {
	display: flex;
	align-items: center;
	gap: 20rpx;
}
.avatar {
	width: 88rpx;
	height: 88rpx;
	border-radius: 50%;
	background: $svc;
	color: #fff;
	font-size: 36rpx;
	font-weight: 700;
	display: flex;
	align-items: center;
	justify-content: center;
	flex: none;
}
.head-main {
	flex: 1;
	min-width: 0;
}
.name-line {
	display: flex;
	align-items: center;
	gap: 12rpx;
}
.name {
	font-size: 34rpx;
	font-weight: 700;
	color: $dark;
}
.badge {
	font-size: 20rpx;
	padding: 4rpx 12rpx;
	border-radius: 20rpx;
}
.badge.on {
	background: rgba(9, 191, 140, 0.15);
	color: $svc;
}
.badge.off {
	background: #eee;
	color: #999;
}
.sub {
	margin-top: 6rpx;
	font-size: 22rpx;
	color: $gray;
}
.head-act {
	flex: none;
	padding: 12rpx 22rpx;
	border-radius: 32rpx;
	background: #fff;
	color: $svc;
	font-size: 24rpx;
	font-weight: 600;
	border: 1px solid rgba(9, 191, 140, 0.35);
}
.tabs {
	flex: none;
	display: flex;
	background: #fff;
	border-bottom: 1px solid #eef1f1;
	padding: 0 8rpx;
}
.tab {
	flex: 1;
	text-align: center;
	padding: 24rpx 0 20rpx;
	font-size: 26rpx;
	color: #666;
	position: relative;
}
.tab.active {
	color: $svc;
	font-weight: 700;
}
.tab.active::after {
	content: '';
	position: absolute;
	left: 28%;
	right: 28%;
	bottom: 0;
	height: 4rpx;
	border-radius: 4rpx;
	background: $svc;
}
.dot {
	margin-left: 6rpx;
	font-size: 20rpx;
	background: #ff6b4a;
	color: #fff;
	border-radius: 20rpx;
	padding: 0 8rpx;
	line-height: 1.4;
}
.list {
	flex: 1;
	height: 0;
	padding: 20rpx 24rpx 0;
	box-sizing: border-box;
}
.empty {
	padding: 120rpx 40rpx;
	text-align: center;
}
.empty-title {
	font-size: 30rpx;
	color: $dark;
	font-weight: 650;
}
.empty-desc {
	margin-top: 12rpx;
	font-size: 24rpx;
	color: #a0aaa8;
	line-height: 1.6;
}
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
	box-shadow: 0 4rpx 18rpx rgba(0, 0, 0, 0.03);
}
.card-top {
	display: flex;
	justify-content: space-between;
	gap: 16rpx;
}
.svc {
	font-size: 30rpx;
	font-weight: 700;
	color: $dark;
	flex: 1;
	min-width: 0;
}
.st {
	flex: none;
	font-size: 24rpx;
	color: $svc;
}
.meta {
	margin-top: 8rpx;
	font-size: 24rpx;
	color: $gray;
}
.addr {
	margin-top: 10rpx;
	font-size: 24rpx;
	color: $dark;
	line-height: 1.45;
}
.card-foot {
	margin-top: 18rpx;
	padding-top: 16rpx;
	border-top: 1px solid #f0f2f2;
	display: flex;
	align-items: center;
	justify-content: space-between;
}
.price {
	color: #ec673e;
	font-size: 32rpx;
	font-weight: 700;
}
.quick {
	display: flex;
	gap: 12rpx;
}
.qbtn {
	margin: 0;
	background: $svc;
	color: #fff;
	border-radius: 28rpx;
	font-size: 24rpx;
	padding: 0 22rpx;
	border: none;
	line-height: 2;
}
.qbtn.ghost {
	background: #f0f3f3;
	color: #555;
}
.qbtn::after { border: none; }
.safe-pad {
	height: 160rpx;
}
.foot {
	flex: none;
	display: flex;
	align-items: center;
	gap: 16rpx;
	padding: 16rpx 24rpx calc(16rpx + env(safe-area-inset-bottom));
	background: #fff;
	border-top: 1px solid #eef1f1;
	box-sizing: border-box;
}
.foot-item {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	width: 120rpx;
	font-size: 20rpx;
	color: #666;
	gap: 4rpx;
}
.fi {
	width: 48rpx;
	height: 48rpx;
	border-radius: 12rpx;
	background: #eef8f4;
	color: $svc;
	font-size: 24rpx;
	font-weight: 700;
	display: flex;
	align-items: center;
	justify-content: center;
}
.refresh {
	flex: 1;
	height: 80rpx;
	border-radius: 40rpx;
	background: $svc;
	color: #fff;
	font-size: 28rpx;
	font-weight: 650;
	display: flex;
	align-items: center;
	justify-content: center;
}
</style>
