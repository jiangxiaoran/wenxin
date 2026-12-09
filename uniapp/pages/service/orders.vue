<template>
	<view class="page">
		<view class="link-row">
			<text class="hint">我的上门服务订单</text>
		</view>
		<view v-if="!items.length" class="empty">暂无服务订单</view>
		<view v-for="o in items" :key="o.id" class="card" @click="goDetail(o.id)">
			<view class="row-top">
				<text class="name">{{ o.service_name_snapshot || o.service_name || '上门服务' }}</text>
				<text class="st">{{ o.status_label || statusLabel(o.order_status) }}</text>
			</view>
			<view class="sub">订单号 {{ o.order_no }}</view>
			<view class="sub">预约 {{ o.appointment_date || '-' }} {{ o.appointment_time_slot || '' }}</view>
			<view class="money">
				应付 ¥{{ o.pay_amount_yuan || yuan(o.pay_amount) }}
				<text class="paid">已付 ¥{{ o.paid_amount_yuan || yuan(o.paid_amount) }}</text>
			</view>
			<view class="sub warn" v-if="o.quote_status==='PENDING_CONFIRM'">有现场报价待确认</view>
			<view class="sub warn" v-else-if="Number(o.due_amount)>0">待补差 ¥{{ o.due_amount_yuan || yuan(o.due_amount) }}</view>
			<view class="btns" @click.stop>
				<button
					v-if="o.order_status==='PENDING_PAYMENT' && mockPay"
					class="btn"
					size="mini"
					@click="mockPayOrder(o)"
				>模拟支付</button>
				<button
					v-if="o.order_status==='PENDING_PAYMENT' && !mockPay"
					class="btn"
					size="mini"
					@click="goPay(o)"
				>去支付</button>
				<button
					v-if="canSupplement(o) && mockPay"
					class="btn"
					size="mini"
					@click="mockPayOrder(o)"
				>付补差</button>
				<button
					v-if="canSupplement(o) && !mockPay"
					class="btn"
					size="mini"
					@click="goPay(o)"
				>付补差</button>
				<button
					v-if="o.order_status==='PENDING_PAYMENT'"
					class="btn ghost"
					size="mini"
					@click="cancelOrder(o.id)"
				>取消</button>
				<button
					v-if="o.order_status==='PENDING_CONFIRM'"
					class="btn"
					size="mini"
					@click="confirm(o.id)"
				>确认完成</button>
			</view>
		</view>
	</view>
</template>

<script>
const STATUS = {
	PENDING_PAYMENT: '待支付',
	PENDING_DISPATCH: '待派单',
	ACCEPTED: '已接单',
	IN_SERVICE: '服务中',
	PENDING_CONFIRM: '待确认',
	COMPLETED: '已完成',
	CANCELLED: '已取消'
}

export default {
	data() {
		return { items: [], mockPay: false }
	},
	onShow() {
		this.load()
	},
	methods: {
		yuan(fen) {
			return (Number(fen || 0) / 100).toFixed(2)
		},
		statusLabel(s) {
			return STATUS[s] || s || '-'
		},
		canSupplement(o) {
			return o && Number(o.due_amount || 0) > 0
				&& o.order_status !== 'PENDING_PAYMENT'
				&& o.order_status !== 'CANCELLED'
				&& o.quote_status !== 'PENDING_CONFIRM'
		},
		load() {
			this.$get('index.php?ctl=Service_Order&met=lists&typ=json', {}).then((res) => {
				this.items = (res && res.data && res.data.items) || []
				this.mockPay = !!(res && res.data && res.data.mock_pay)
			}).catch(() => {
				this.items = []
			})
		},
		goDetail(id) {
			uni.navigateTo({ url: '/pages/service/orderDetail?id=' + id })
		},
		goPay(o) {
			this.$post('index.php?ctl=Service_Payment&met=prepare&typ=json', { order_id: o.id })
				.then((res) => {
					const payUrl = res && res.data && res.data.pay_url
					if (!payUrl) {
						uni.showToast({ title: '无法发起支付', icon: 'none' })
						return
					}
					let full = payUrl.indexOf('http') === 0 ? payUrl : (this.baseUrl.replace(/\/$/, '') + '/' + payUrl.replace(/^\//, ''))
					const ukey = this.$state && this.$state.userInfo && this.$state.userInfo.key
					if (ukey && full.indexOf('key=') < 0) {
						full += (full.indexOf('?') >= 0 ? '&' : '?') + 'key=' + encodeURIComponent(ukey)
					}
					// #ifdef H5
					window.location.href = full
					// #endif
					// #ifndef H5
					uni.navigateTo({ url: '/pages/service/orderDetail?id=' + o.id })
					// #endif
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '支付准备失败', icon: 'none' })
				})
		},
		mockPayOrder(o) {
			this.$post('index.php?ctl=Service_Order&met=mockPay&typ=json', {
				order_id: o.id,
				payment_no: o.pending_payment_no || ''
			}).then(() => {
				uni.showToast({ title: '支付成功' })
				this.load()
			}).catch((e) => {
				uni.showToast({ title: (e && e.msg) || '支付失败', icon: 'none' })
			})
		},
		cancelOrder(id) {
			uni.showModal({
				title: '取消订单',
				content: '确认取消该待支付订单？',
				success: (r) => {
					if (!r.confirm) return
					this.$post('index.php?ctl=Service_Order&met=cancel&typ=json', { order_id: id }).then(() => {
						uni.showToast({ title: '已取消' })
						this.load()
					}).catch((e) => {
						uni.showToast({ title: (e && e.msg) || '取消失败', icon: 'none' })
					})
				}
			})
		},
		confirm(id) {
			this.$post('index.php?ctl=Service_Order&met=confirmComplete&typ=json', { order_id: id }).then(() => {
				uni.showToast({ title: '已确认' })
				this.load()
			}).catch((e) => {
				uni.showToast({ title: (e && e.msg) || '操作失败', icon: 'none' })
			})
		}
	}
}
</script>

<style lang="scss" scoped>
.page {
	min-height: 100vh;
	background: #f4f6f6;
	padding: 24rpx;
}
.link-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 16rpx;
}
.hint {
	font-size: 24rpx;
	color: #888;
}
.tech {
	font-size: 24rpx;
	color: #09bf8c;
}
.empty {
	text-align: center;
	color: #a0aaa8;
	padding: 120rpx 0;
	font-size: 26rpx;
}
.card {
	background: #fff;
	padding: 28rpx;
	border-radius: 20rpx;
	margin-bottom: 20rpx;
	box-shadow: 0 4rpx 16rpx rgba(0, 0, 0, 0.03);
}
.row-top {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	gap: 16rpx;
}
.name {
	font-size: 30rpx;
	font-weight: 650;
	color: #1e2927;
	flex: 1;
}
.st {
	font-size: 24rpx;
	color: #09bf8c;
	flex: none;
}
.sub {
	color: #888;
	font-size: 24rpx;
	margin-top: 10rpx;
}
.sub.warn {
	color: #ec673e;
	font-weight: 600;
}
.money {
	margin-top: 16rpx;
	font-size: 28rpx;
	color: #ec673e;
	font-weight: 600;
}
.paid {
	margin-left: 16rpx;
	color: #999;
	font-weight: 400;
	font-size: 24rpx;
}
.btns {
	display: flex;
	flex-wrap: wrap;
	gap: 12rpx;
	margin-top: 16rpx;
}
.btn {
	background: #09bf8c;
	color: #fff;
	border-radius: 32rpx;
	font-size: 24rpx;
	border: none;
	margin: 0;
}
.btn.ghost {
	background: #f0f2f2;
	color: #666;
}
.btn::after { border: none; }
</style>
