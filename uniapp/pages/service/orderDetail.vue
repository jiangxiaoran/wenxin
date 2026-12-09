<template>
	<view class="page" v-if="order">
		<view class="card">
			<view class="row-top">
				<text class="name">{{ order.service_name_snapshot }}</text>
				<text class="st">{{ order.status_label || statusLabel(order.order_status) }}</text>
			</view>
			<view class="sub">订单号 {{ order.order_no }}</view>
			<view class="sub">预约 {{ order.appointment_date }} {{ order.appointment_time_slot }}</view>
			<view class="sub">联系人 {{ order.contact_name }} {{ order.contact_mobile }}</view>
			<view class="sub">地址 {{ order.address_detail || '-' }}</view>
			<view class="money">
				应付 ¥{{ order.pay_amount_yuan || yuan(order.pay_amount) }}
				<text class="paid">已付 ¥{{ order.paid_amount_yuan || yuan(order.paid_amount) }}</text>
			</view>
			<view class="sub" v-if="order.pay_status_label">支付状态 {{ order.pay_status_label }}</view>
			<view class="sub warn" v-if="order.pending_refund">退款申请审核中（{{ order.pending_refund.refund_no }}）</view>
			<view class="sub" v-if="order.last_refund && !order.pending_refund">
				退款 {{ order.last_refund.status_label || order.last_refund.status }}
				¥{{ order.last_refund.amount_yuan || yuan(order.last_refund.amount) }}
			</view>
			<view class="sub due" v-if="Number(order.due_amount) > 0">
				待补差 ¥{{ order.due_amount_yuan || yuan(order.due_amount) }}
			</view>
			<view class="sub warn" v-if="customerWaitingWho">
				{{ customerWaitingWho }}
			</view>
			<view class="sub" v-else-if="order.fulfillment_status_label">
				服务进度 {{ order.fulfillment_status_label }}
			</view>
			<view class="sub" v-if="order.user_remark">备注 {{ order.user_remark }}</view>
		</view>

		<view class="card" v-if="customerTimelineShow">
			<view class="sec">服务进度</view>
			<view class="steps-readonly">
				<text
					v-for="(label, idx) in customerSteps"
					:key="idx"
					class="sr-step"
					:class="{
						on: customerStepDone > idx,
						cur: customerStepCur === idx + 1
					}"
				>{{ label }}</text>
			</view>
			<view class="sub" v-if="order.fulfillment_status_label">
				当前 {{ order.fulfillment_status_label }}
			</view>
		</view>

		<view class="card" v-if="fulfillment && fulfillment.complete_remark">
			<view class="sec">履约信息</view>
			<view class="sub" v-if="fulfillment.arrived_at">到达 {{ fulfillment.arrived_at }}</view>
			<view class="sub" v-if="fulfillment.started_at">开始 {{ fulfillment.started_at }}</view>
			<view class="sub" v-if="fulfillment.completed_at">完工 {{ fulfillment.completed_at }}</view>
			<view class="sub" v-if="fulfillment.complete_remark">说明 {{ fulfillment.complete_remark }}</view>
		</view>

		<view class="card quote" v-if="pendingQuote">
			<view class="sec">现场报价待确认</view>
			<view class="sub">原应付 ¥{{ yuan(pendingQuote.original_pay_amount) }}</view>
			<view class="sub">调价差额 +¥{{ yuan(pendingQuote.amount_delta) }}</view>
			<view class="sub">确认后应付 ¥{{ yuan(pendingQuote.final_pay_amount) }}</view>
			<view class="sub strong">需补差 ¥{{ yuan(pendingQuote.remaining_payable) }}</view>
			<view class="sub" v-if="pendingQuote.adjustment_reason">原因 {{ pendingQuote.adjustment_reason }}</view>
			<view class="items" v-if="pendingQuote.items && pendingQuote.items.length">
				<view class="item" v-for="it in pendingQuote.items" :key="it.id">
					<text>{{ it.item_name }} × {{ it.quantity }}</text>
					<text>¥{{ yuan(it.amount) }}</text>
				</view>
			</view>
			<view class="q-actions">
				<button class="btn ghost" :loading="busy" @click="doRejectQuote">拒绝</button>
				<button class="btn primary" :loading="busy" @click="doConfirmQuote">确认报价</button>
			</view>
		</view>

		<view class="card" v-if="quotes.length && !pendingQuote">
			<view class="sec">报价记录</view>
			<view class="sub" v-for="q in quotes" :key="q.id">
				{{ q.quote_no }} · {{ q.status }} · 差额 ¥{{ yuan(q.amount_delta) }}
			</view>
		</view>

		<view class="actions">
			<button
				v-if="order.order_status==='PENDING_PAYMENT' && mockPay"
				class="btn primary"
				:loading="busy"
				@click="doMockPay"
			>模拟支付</button>
			<button
				v-if="order.order_status==='PENDING_PAYMENT' && !mockPay"
				class="btn primary"
				:loading="busy"
				@click="doRealPay"
			>去支付</button>
			<button
				v-if="canPaySupplement && mockPay"
				class="btn primary"
				:loading="busy"
				@click="doSupplementPay"
			>模拟支付补差 ¥{{ order.due_amount_yuan || yuan(order.due_amount) }}</button>
			<button
				v-if="canPaySupplement && !mockPay"
				class="btn primary"
				:loading="busy"
				@click="doRealPay"
			>支付补差 ¥{{ order.due_amount_yuan || yuan(order.due_amount) }}</button>
			<button
				v-if="order.order_status==='PENDING_PAYMENT'"
				class="btn ghost"
				:loading="busy"
				@click="doCancel"
			>取消订单</button>
			<button
				v-if="order.order_status==='PENDING_CONFIRM'"
				class="btn primary"
				:loading="busy"
				@click="doConfirm"
			>确认完成</button>
			<button
				v-if="canRefund"
				class="btn ghost"
				:loading="busy"
				@click="doRefund"
			>申请退款</button>
		</view>
	</view>
	<view v-else class="empty">{{ loading ? '加载中…' : '订单不存在' }}</view>
</template>

<script>
import { CUSTOMER_STEPS, customerTimeline } from '../../public/serviceFulfillTimeline.js'

const STATUS = {
	PENDING_PAYMENT: '待支付',
	PENDING_DISPATCH: '待派单',
	ACCEPTED: '已接单',
	IN_SERVICE: '服务中',
	PENDING_CONFIRM: '待确认',
	COMPLETED: '已完成',
	CANCELLED: '已取消'
}
const FULFILL = {
	NOT_STARTED: '未开始',
	EN_ROUTE: '技师前往中',
	WAITING_ARRIVAL: '技师已接单，待上门',
	ARRIVED: '已到达',
	QUOTING: '报价确认中',
	IN_PROGRESS: '服务中',
	WAITING_CONFIRM: '待用户确认',
	COMPLETED: '已完成'
}

export default {
	data() {
		return {
			id: 0,
			order: null,
			fulfillment: null,
			pendingQuote: null,
			quotes: [],
			mockPay: false,
			loading: true,
			busy: false
		}
	},
	computed: {
		customerSteps() {
			return CUSTOMER_STEPS
		},
		custTimeline() {
			const fs = (this.fulfillment && this.fulfillment.status)
				|| (this.order && this.order.fulfillment_status)
				|| ''
			const os = (this.order && this.order.order_status) || ''
			return customerTimeline(fs, os)
		},
		customerTimelineShow() {
			return this.custTimeline.show
		},
		customerStepDone() {
			return this.custTimeline.stepDone
		},
		customerStepCur() {
			return this.custTimeline.stepCur
		},
		customerWaitingWho() {
			return this.custTimeline.waitingWho || ''
		},
		canPaySupplement() {
			if (!this.order) return false
			if (this.pendingQuote) return false
			return Number(this.order.due_amount || 0) > 0
				&& this.order.order_status !== 'PENDING_PAYMENT'
				&& this.order.order_status !== 'CANCELLED'
		},
		canRefund() {
			if (!this.order) return false
			const st = this.order.order_status
			const ps = this.order.pay_status
			if (this.order.pending_refund) return false
			if (ps === 'REFUNDED' || ps === 'REFUNDING') return false
			const left = Number(this.order.paid_amount || 0) - Number(this.order.refund_amount || 0)
			return left > 0
				&& st !== 'CANCELLED'
				&& st !== 'PENDING_PAYMENT'
		},
		refundAmountFen() {
			if (!this.order) return 0
			return Math.max(0, Number(this.order.paid_amount || 0) - Number(this.order.refund_amount || 0))
		},
	},
	onLoad(q) {
		this.id = Number((q && (q.id || q.order_id)) || 0)
		this.load()
	},
	methods: {
		yuan(fen) {
			return (Number(fen || 0) / 100).toFixed(2)
		},
		statusLabel(s) {
			return STATUS[s] || s || '-'
		},
		fulfillLabel(s) {
			return FULFILL[s] || s || '-'
		},
		load() {
			this.loading = true
			this.$get('index.php?ctl=Service_Order&met=detail&typ=json', { id: this.id })
				.then((res) => {
					const d = (res && res.data) || {}
					this.order = d.order || null
					this.fulfillment = d.fulfillment || null
					this.pendingQuote = d.pending_quote || null
					this.quotes = d.quotes || []
					this.mockPay = !!d.mock_pay
				})
				.catch(() => {
					this.order = null
				})
				.finally(() => {
					this.loading = false
				})
		},
		doMockPay() {
			const paymentNo = this.order && this.order.pending_payment_no
			this.busy = true
			this.$post('index.php?ctl=Service_Order&met=mockPay&typ=json', {
				order_id: this.id,
				payment_no: paymentNo || ''
			})
				.then(() => {
					uni.showToast({ title: '支付成功' })
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '支付失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doSupplementPay() {
			this.busy = true
			this.$post('index.php?ctl=Service_Order&met=mockPay&typ=json', {
				order_id: this.id,
				payment_no: (this.order && this.order.pending_payment_no) || ''
			})
				.then(() => {
					uni.showToast({ title: '补差支付成功' })
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '支付失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doRealPay() {
			this.busy = true
			this.$post('index.php?ctl=Service_Payment&met=prepare&typ=json', { order_id: this.id })
				.then((res) => {
					const payUrl = res && res.data && res.data.pay_url
					if (!payUrl) {
						uni.showToast({ title: '无法发起支付', icon: 'none' })
						return
					}
					let full = payUrl.indexOf('http') === 0
						? payUrl
						: (this.baseUrl.replace(/\/$/, '') + '/' + payUrl.replace(/^\//, ''))
					const ukey = this.$state && this.$state.userInfo && this.$state.userInfo.key
					if (ukey && full.indexOf('key=') < 0) {
						full += (full.indexOf('?') >= 0 ? '&' : '?') + 'key=' + encodeURIComponent(ukey)
					}
					// #ifdef H5
					window.location.href = full
					// #endif
					// #ifndef H5
					uni.setClipboardData({
						data: full,
						success: () => uni.showToast({ title: '支付链接已复制', icon: 'none' })
					})
					// #endif
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '支付准备失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doConfirmQuote() {
			if (!this.pendingQuote) return
			this.busy = true
			this.$post('index.php?ctl=Service_Order&met=confirmQuote&typ=json', {
				quote_id: this.pendingQuote.id
			})
				.then((res) => {
					const pay = res && res.data && res.data.payment
					const remaining = this.pendingQuote.remaining_payable
					uni.showToast({ title: Number(remaining) > 0 ? '已确认，请支付补差' : '已确认报价' })
					this.load()
					if (pay && Number(remaining) > 0) {
						if (this.mockPay) {
							setTimeout(() => this.doSupplementPay(), 400)
						} else {
							setTimeout(() => this.doRealPay(), 400)
						}
					}
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '确认失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doRejectQuote() {
			if (!this.pendingQuote) return
			uni.showModal({
				title: '拒绝报价',
				content: '拒绝后技师可重新报价，确认？',
				editable: true,
				placeholderText: '拒绝原因（可选）',
				success: (r) => {
					if (!r.confirm) return
					this.busy = true
					this.$post('index.php?ctl=Service_Order&met=rejectQuote&typ=json', {
						quote_id: this.pendingQuote.id,
						reason: r.content || ''
					})
						.then(() => {
							uni.showToast({ title: '已拒绝' })
							this.load()
						})
						.catch((e) => {
							uni.showToast({ title: (e && e.msg) || '操作失败', icon: 'none' })
						})
						.finally(() => {
							this.busy = false
						})
				}
			})
		},
		doCancel() {
			uni.showModal({
				title: '取消订单',
				content: '确认取消该待支付订单？',
				success: (r) => {
					if (!r.confirm) return
					this.busy = true
					this.$post('index.php?ctl=Service_Order&met=cancel&typ=json', { order_id: this.id })
						.then(() => {
							uni.showToast({ title: '已取消' })
							this.load()
						})
						.catch((e) => {
							uni.showToast({ title: (e && e.msg) || '取消失败', icon: 'none' })
						})
						.finally(() => {
							this.busy = false
						})
				}
			})
		},
		doConfirm() {
			this.busy = true
			this.$post('index.php?ctl=Service_Order&met=confirmComplete&typ=json', { order_id: this.id })
				.then(() => {
					uni.showToast({ title: '已确认完成' })
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '操作失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doRefund() {
			uni.showModal({
				title: '申请退款',
				content: '将按已付金额发起退款申请，由平台审核。',
				editable: true,
				placeholderText: '退款原因',
				success: (r) => {
					if (!r.confirm) return
					this.busy = true
					this.$post('index.php?ctl=Service_Order&met=applyRefund&typ=json', {
						order_id: this.id,
						amount: this.refundAmountFen,
						reason: r.content || '用户申请退款'
					})
						.then(() => {
							uni.showToast({ title: '已提交退款' })
							this.load()
						})
						.catch((e) => {
							uni.showToast({ title: (e && e.msg) || '提交失败', icon: 'none' })
						})
						.finally(() => {
							this.busy = false
						})
				}
			})
		}
	}
}
</script>

<style lang="scss" scoped>
.page {
	min-height: 100vh;
	background: #f4f6f6;
	padding: 24rpx 24rpx 80rpx;
}
.empty {
	text-align: center;
	color: #a0aaa8;
	padding: 120rpx 0;
}
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.card.quote {
	border: 1px solid #c8f0e2;
	background: #f3fcf8;
}
.row-top {
	display: flex;
	justify-content: space-between;
	gap: 16rpx;
}
.name {
	font-size: 32rpx;
	font-weight: 700;
	color: #1e2927;
	flex: 1;
}
.st {
	color: #09bf8c;
	font-size: 24rpx;
}
.sec {
	font-size: 28rpx;
	font-weight: 650;
	margin-bottom: 12rpx;
	color: #1e2927;
}
.sub {
	margin-top: 10rpx;
	color: #71817d;
	font-size: 24rpx;
	line-height: 1.5;
}
.sub.strong {
	color: #ec673e;
	font-weight: 650;
	font-size: 28rpx;
}
.sub.due {
	color: #ec673e;
	font-weight: 600;
}
.money {
	margin-top: 18rpx;
	color: #ec673e;
	font-size: 30rpx;
	font-weight: 650;
}
.paid {
	margin-left: 16rpx;
	color: #999;
	font-size: 24rpx;
	font-weight: 400;
}
.items {
	margin-top: 12rpx;
	padding-top: 8rpx;
	border-top: 1px dashed #d7e8e1;
}
.item {
	display: flex;
	justify-content: space-between;
	font-size: 24rpx;
	color: #1e2927;
	margin-top: 8rpx;
}
.steps-readonly {
	display: flex;
	flex-wrap: wrap;
	gap: 10rpx;
	margin: 8rpx 0 12rpx;
}
.sr-step {
	font-size: 22rpx;
	color: #b0b8b5;
	background: #f4f7f6;
	padding: 8rpx 14rpx;
	border-radius: 10rpx;
}
.sr-step.on {
	color: #09bf8c;
	background: #e8f8f3;
	font-weight: 600;
}
.sr-step.cur {
	color: #09bf8c;
	box-shadow: inset 0 0 0 1px #09bf8c;
	font-weight: 700;
}
.sub.warn {
	color: #ec673e;
}
.q-actions {
	display: flex;
	gap: 16rpx;
	margin-top: 20rpx;
}
.actions {
	display: flex;
	flex-direction: column;
	gap: 16rpx;
	margin-top: 12rpx;
}
.btn {
	border-radius: 44rpx;
	font-size: 28rpx;
	border: none;
	flex: 1;
}
.btn::after { border: none; }
.primary {
	background: #09bf8c;
	color: #fff;
}
.ghost {
	background: #fff;
	color: #666;
	border: 1px solid #ddd !important;
}
</style>
