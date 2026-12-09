<template>
	<view class="page" v-if="item">
		<view class="hero">
			<view class="hero-icon-wrap">
				<image v-if="item.cover_image" class="hero-img" :src="item.cover_image" mode="aspectFill" />
				<text v-else class="hero-em">{{ emoji }}</text>
			</view>
			<view class="hero-body">
				<view class="name">{{ item.service_name }}</view>
				<view class="desc">{{ item.description || '专业师傅上门服务，明码标价，服务过程留痕。' }}</view>
				<view class="price-row">
					<text class="yen">¥</text>
					<text class="price">{{ item.base_price_yuan }}</text>
					<text class="suf"> 起 / 次</text>
				</view>
			</view>
		</view>

		<view class="card">
			<view class="sec-hd">
				<text>服务保障</text>
				<text class="pill">平台定价</text>
			</view>
			<view class="sec-bd">明码标价 · 预约上门 · 现场增项须您确认后支付</view>
		</view>

		<view class="card">
			<view class="sec-hd">服务包含</view>
			<view class="sec-bd">{{ item.service_content || '上门服务、基础处理及现场检查。具体范围与耗材以实际下单说明为准。' }}</view>
		</view>

		<view class="card">
			<view class="sec-hd">预约信息</view>
			<view class="field">
				<text class="label">联系人</text>
				<input class="inp" v-model="contact_name" placeholder="请输入联系人" />
			</view>
			<view class="field">
				<text class="label">手机号</text>
				<input class="inp" type="number" maxlength="11" v-model="contact_mobile" placeholder="11 位手机号" />
			</view>
			<view class="field">
				<text class="label">服务地址</text>
				<input class="inp" v-model="address_detail" placeholder="小区 / 门牌" />
			</view>
			<view class="field">
				<text class="label">预约日期</text>
				<picker mode="date" :value="appointment_date" :start="minDate" @change="onDate">
					<view class="picker">{{ appointment_date || '请选择' }}</view>
				</picker>
			</view>
			<view class="field">
				<text class="label">时段</text>
				<picker :range="slots" :value="slotIndex" @change="onSlot">
					<view class="picker">{{ appointment_time_slot }}</view>
				</picker>
			</view>
			<view class="notice">下单后进入待支付；支付成功由平台派单，技师上门履约。</view>
		</view>

		<view class="bottom-bar">
			<view class="pay">
				<text class="yen">¥</text>
				<text class="num">{{ item.base_price_yuan }}</text>
			</view>
			<button class="cta" :loading="submitting" @click="submit">立即预约</button>
		</view>
		<view class="safe" />
	</view>
	<view v-else class="loading">加载中…</view>
</template>

<script>
const NAME_EMOJI = [
	[/空调/, '❄️'], [/洗衣/, '🫧'], [/冰箱/, '🧊'], [/热水/, '🚿'], [/油烟/, '🍳'],
	[/保洁|清洁|清洗/, '🧹'], [/疏通|马桶/, '🚽'], [/打孔/, '🛠️'], [/安装/, '🧰'], [/维修/, '🔧']
]

export default {
	data() {
		return {
			id: 0,
			item: null,
			contact_name: '',
			contact_mobile: '',
			address_detail: '',
			appointment_date: '',
			appointment_time_slot: '09:00-11:00',
			slots: ['09:00-11:00', '11:00-13:00', '13:00-15:00', '15:00-17:00', '17:00-19:00'],
			slotIndex: 0,
			minDate: '',
			submitting: false
		}
	},
	computed: {
		emoji() {
			const n = (this.item && this.item.service_name) || ''
			for (let i = 0; i < NAME_EMOJI.length; i++) {
				if (NAME_EMOJI[i][0].test(n)) return NAME_EMOJI[i][1]
			}
			return '🧰'
		}
	},
	onLoad(q) {
		this.id = Number((q && q.id) || 0)
		const d = new Date()
		const m = (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1)
		const day = (d.getDate() < 10 ? '0' : '') + d.getDate()
		this.minDate = d.getFullYear() + '-' + m + '-' + day
		d.setDate(d.getDate() + 1)
		const m2 = (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1)
		const day2 = (d.getDate() < 10 ? '0' : '') + d.getDate()
		this.appointment_date = d.getFullYear() + '-' + m2 + '-' + day2
		const u = this.$state && this.$state.userInfo
		if (u) {
			this.contact_name = u.user_nickname || u.user_name || ''
			this.contact_mobile = u.user_mobile || ''
		}
		this.load()
	},
	methods: {
		onDate(e) {
			this.appointment_date = e.detail.value
		},
		onSlot(e) {
			this.slotIndex = Number(e.detail.value)
			this.appointment_time_slot = this.slots[this.slotIndex]
		},
		load() {
			this.$get('index.php?ctl=Service_Catalog&met=item&typ=json', { id: this.id }).then((res) => {
				this.item = (res && res.data) || null
				if (!this.item) {
					uni.showToast({ title: '服务不存在或未上架', icon: 'none' })
				}
			}).catch(() => {
				uni.showToast({ title: '加载失败', icon: 'none' })
			})
		},
		submit() {
			if (!this.contact_name || !this.contact_mobile || !this.address_detail) {
				uni.showToast({ title: '请完善联系人、手机与地址', icon: 'none' })
				return
			}
			if (!/^1\d{10}$/.test(this.contact_mobile)) {
				uni.showToast({ title: '请填写11位手机号', icon: 'none' })
				return
			}
			if (!this.$state || !this.$state.hasLogin) {
				uni.showModal({
					title: '需要登录',
					content: '预约服务前请先登录商城账号',
					confirmText: '去登录',
					success: (r) => {
						if (r.confirm) uni.navigateTo({ url: '/pages/index/login' })
					}
				})
				return
			}
			this.submitting = true
			this.$post('index.php?ctl=Service_Order&met=create&typ=json', {
				service_id: this.id,
				quantity: 1,
				contact_name: this.contact_name,
				contact_mobile: this.contact_mobile,
				address_detail: this.address_detail,
				appointment_date: this.appointment_date,
				appointment_time_slot: this.appointment_time_slot
			}).then((res) => {
				const pay = res && res.data && res.data.payment
				const order = res && res.data && res.data.order
				const mockPay = !!(res && res.data && res.data.mock_pay)
				if (!order) {
					uni.showToast({ title: (res && res.msg) || '下单失败', icon: 'none' })
					return
				}
				uni.showModal({
					title: '下单成功',
					content: '订单 ' + order.order_no + (pay ? '\n可继续支付' : ''),
					confirmText: pay ? (mockPay ? '模拟支付' : '去支付') : '查看订单',
					success: (r) => {
						if (r.confirm && pay) {
							if (mockPay) {
								this.$post('index.php?ctl=Service_Order&met=mockPay&typ=json', {
									payment_no: pay.payment_no
								}).then(() => {
									uni.showToast({ title: '支付成功' })
									setTimeout(() => this.goOrders(), 500)
								}).catch((e) => {
									uni.showToast({ title: (e && e.msg) || '支付失败', icon: 'none' })
									this.goOrders()
								})
							} else {
								this.startRealPay(order.id)
							}
						} else if (order.id) {
							uni.navigateTo({ url: '/pages/service/orderDetail?id=' + order.id })
						} else {
							this.goOrders()
						}
					}
				})
			}).catch((e) => {
				uni.showToast({ title: (e && e.msg) || '下单失败', icon: 'none' })
			}).finally(() => {
				this.submitting = false
			})
		},
		goOrders() {
			uni.navigateTo({ url: '/pages/service/orders' })
		},
		startRealPay(orderId) {
			this.$post('index.php?ctl=Service_Payment&met=prepare&typ=json', { order_id: orderId })
				.then((res) => {
					const payUrl = res && res.data && res.data.pay_url
					if (!payUrl) {
						uni.showToast({ title: '无法发起支付', icon: 'none' })
						uni.navigateTo({ url: '/pages/service/orderDetail?id=' + orderId })
						return
					}
					const base = (this.baseUrl || '').replace(/\/$/, '')
					let full = payUrl.indexOf('http') === 0
						? payUrl
						: (base + '/' + payUrl.replace(/^\//, ''))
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
						success: () => {
							uni.showToast({ title: '支付链接已复制，请在浏览器完成支付', icon: 'none' })
							uni.navigateTo({ url: '/pages/service/orderDetail?id=' + orderId })
						}
					})
					// #endif
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '支付准备失败', icon: 'none' })
					uni.navigateTo({ url: '/pages/service/orderDetail?id=' + orderId })
				})
		}
	}
}
</script>

<style lang="scss" scoped>
$svc: #09bf8c;

.page {
	min-height: 100vh;
	background: #f4f6f6;
	padding: 24rpx 24rpx 180rpx;
	box-sizing: border-box;
}
.loading {
	padding: 120rpx;
	text-align: center;
	color: #999;
}
.hero {
	display: flex;
	gap: 24rpx;
	align-items: center;
	background: linear-gradient(110deg, #ecfbf6, #f5fafb);
	border-radius: 24rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.hero-icon-wrap {
	width: 140rpx;
	height: 140rpx;
	border-radius: 20rpx;
	background: #fff;
	display: flex;
	align-items: center;
	justify-content: center;
	overflow: hidden;
	flex: none;
}
.hero-img { width: 100%; height: 100%; }
.hero-em { font-size: 72rpx; }
.hero-body { flex: 1; min-width: 0; }
.name { font-size: 36rpx; font-weight: 700; color: #1e2927; }
.desc {
	margin-top: 10rpx;
	font-size: 24rpx;
	color: #71817d;
	line-height: 1.6;
}
.price-row { margin-top: 12rpx; color: #ec673e; }
.yen { font-size: 24rpx; }
.price { font-size: 44rpx; font-weight: 750; }
.suf { font-size: 22rpx; color: #7b8783; font-weight: 400; }
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.sec-hd {
	font-size: 28rpx;
	font-weight: 700;
	margin-bottom: 16rpx;
	display: flex;
	align-items: center;
	gap: 12rpx;
}
.pill {
	font-size: 20rpx;
	background: #e6f9f2;
	color: #00a77b;
	padding: 4rpx 14rpx;
	border-radius: 20rpx;
	font-weight: 500;
}
.sec-bd {
	font-size: 26rpx;
	color: #707d79;
	line-height: 1.75;
}
.field {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 16rpx;
	padding: 18rpx 0;
	border-bottom: 1px solid #edf0ef;
	font-size: 28rpx;
}
.field:last-of-type { border-bottom: 0; }
.label { color: #333; flex: none; width: 140rpx; }
.inp, .picker {
	flex: 1;
	text-align: right;
	color: #333;
	font-size: 28rpx;
}
.notice {
	margin-top: 20rpx;
	background: #f0faf6;
	color: #248467;
	border-radius: 12rpx;
	padding: 20rpx;
	font-size: 22rpx;
	line-height: 1.7;
}
.bottom-bar {
	position: fixed;
	left: 0;
	right: 0;
	bottom: 0;
	background: #fff;
	padding: 16rpx 28rpx calc(16rpx + env(safe-area-inset-bottom));
	display: flex;
	align-items: center;
	gap: 24rpx;
	box-shadow: 0 -8rpx 24rpx rgba(0, 0, 0, 0.04);
	z-index: 20;
}
.pay { color: #ec673e; }
.pay .yen { font-size: 24rpx; }
.pay .num { font-size: 40rpx; font-weight: 700; }
.cta {
	flex: 1;
	background: $svc;
	color: #fff;
	border-radius: 48rpx;
	font-size: 30rpx;
	font-weight: 700;
	height: 84rpx;
	line-height: 84rpx;
	border: none;
}
.cta::after { border: none; }
.safe { height: 20rpx; }
</style>
