<template>
	<view class="hx-page">
		<hx-nav title="兑换本村好物" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="cg-head">
					<text class="cg-num">{{ d.balance }}</text>
					<text class="cg-label">{{ d.region.name }}可用文明积分</text>
				</view>

				<view class="hx-card" v-if="!d.open">
					<text class="cg-text">本村兑换专区还没有上架商品，上架后会通知大家。</text>
				</view>

				<view class="cg-grid" v-else>
					<view class="cg-item" v-for="g in d.items" :key="g.id">
						<hx-img :src="g.image" width="335rpx" height="335rpx" radius="16rpx 16rpx 0 0" :text="g.name" />
						<view class="cg-item-body">
							<text class="cg-name">{{ g.name }}</text>
							<text class="cg-pts">{{ g.points }}<text class="cg-pts-u"> 文明积分</text></text>
							<text class="cg-meta">商城价 ¥{{ g.price }}{{ g.year_limit ? ' · 每年限兑' + g.year_limit + '件' : '' }}</text>
							<view class="cg-btn" :class="{ off: d.balance < g.points }" @click="pick(g)">{{ d.balance < g.points ? '积分不足' : '兑换' }}</view>
						</view>
					</view>
				</view>

				<view class="hx-card" v-if="d.open">
					<view class="cg-tips">
						<text class="cg-tip" v-for="(t, i) in d.tips" :key="i">{{ i + 1 }}. {{ t }}</text>
					</view>
				</view>

				<view class="hx-card">
					<view class="cg-row">
						<hx-title title="兑换记录" small />
						<text class="cg-link" @click="goOrders">我的订单 ›</text>
					</view>
					<view class="cg-rec" v-for="r in d.records" :key="r.id">
						<view class="cg-rec-body">
							<text class="cg-rec-title">{{ r.name }} ×{{ r.quantity }}</text>
							<text class="cg-rec-time">{{ r.time }} · {{ r.civil }} 文明积分{{ r.order_id ? ' · ' + r.order_id : '' }}</text>
						</view>
						<text class="cg-rec-st" :class="{ bad: r.status !== 'SUCCESS' }">{{ r.status_name }}</text>
					</view>
					<view class="hx-empty small" v-if="!d.records.length">还没有兑换记录</view>
				</view>
			</block>
		</view>

		<!-- 确认兑换 -->
		<view class="cg-mask" v-if="cur" @click="cur = null">
			<view class="cg-sheet" @click.stop>
				<view class="cg-sheet-head">
					<hx-img :src="cur.image" width="120rpx" height="120rpx" radius="12rpx" :text="cur.name" />
					<view class="cg-sheet-info">
						<text class="cg-name">{{ cur.name }}</text>
						<text class="cg-pts">{{ cur.points * qty }}<text class="cg-pts-u"> 文明积分</text></text>
					</view>
				</view>
				<view class="cg-qty-row">
					<text class="cg-sheet-label">数量</text>
					<view class="cg-qty">
						<text class="cg-qty-btn" @click="qty > 1 && qty--">−</text>
						<text class="cg-qty-n">{{ qty }}</text>
						<text class="cg-qty-btn" @click="qty < maxQty && qty++">+</text>
					</view>
				</view>
				<text class="cg-sheet-label">收货地址</text>
				<view class="cg-addr" v-for="a in d.addresses" :key="a.id" :class="{ on: addressId === a.id }" @click="addressId = a.id">
					<text class="cg-addr-name">{{ a.name }} {{ a.mobile }}{{ a.is_default ? '（默认）' : '' }}</text>
					<text class="cg-addr-text">{{ a.address }}</text>
				</view>
				<view class="cg-addr cg-addr-add" @click="goAddress">{{ d.addresses.length ? '管理收货地址 ›' : '+ 添加收货地址' }}</view>
				<view class="hx-main-btn" :class="{ off: busy || !addressId }" @click="submit">{{ busy ? '兑换中…' : '确认兑换' }}</view>
				<text class="cg-sheet-note">兑换后生成 0 元订单，不能撤回；订单取消后积分自动退回。</text>
			</view>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, toast } from '@/common/hometown.js'

	function reqId() {
		return 'eg' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10)
	}

	/** 文明积分兑换本村好物：0 元商城订单，由村级店铺发货 */
	export default {
		data() {
			return { regionId: 0, d: null, error: '', cur: null, qty: 1, addressId: 0, busy: false, req: '' }
		},
		computed: {
			maxQty() {
				if (!this.cur || !this.d) return 1
				return Math.max(1, Math.min(10, this.cur.stock, Math.floor(this.d.balance / this.cur.points)))
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
		},
		onShow() {
			// 从地址管理返回时刷新地址
			if (needLogin(this)) this.load()
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Civil&met=goods', { region_id: this.regionId }).then(d => {
					this.d = d
					if (!d.addresses.some(a => a.id === this.addressId)) {
						this.addressId = d.addresses.length ? d.addresses[0].id : 0
					}
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			pick(g) {
				if (this.d.balance < g.points) return toast('文明积分不够，参加村里文明实践可以获得')
				this.cur = g
				this.qty = 1
				this.req = reqId()
			},
			goAddress() {
				uni.navigateTo({ url: '/pages/address/address' })
			},
			goOrders() {
				uni.navigateTo({ url: '/pages/order/orderList' })
			},
			submit() {
				if (this.busy) return
				if (!this.addressId) return toast('请先添加收货地址')
				this.busy = true
				hxPost('Civil&met=goodsExchange', { goods_id: this.cur.id, quantity: this.qty, address_id: this.addressId, req_id: this.req }).then(r => {
					this.cur = null
					uni.showModal({
						title: '兑换成功', content: '订单号 ' + r.order_id + '，店铺发货后可在「我的订单」查看物流。', confirmText: '看订单', cancelText: '知道了', confirmColor: '#2F7436',
						success: res => {
							if (res.confirm) this.goOrders()
						}
					})
					this.load()
				}).catch(err => {
					toast((err && err.msg) || '兑换失败')
					this.req = reqId()
					this.load()
				}).finally(() => {
					this.busy = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.cg-head {
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 20rpx;
		padding: 36rpx 0;
		border-radius: 24rpx;
		color: #fff;
		background: linear-gradient(135deg, $hx-nav-start, $hx-nav-end);
	}

	.cg-num {
		font-size: 64rpx;
		font-weight: bold;
	}

	.cg-label {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		opacity: .9;
	}

	.cg-text {
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.cg-grid {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.cg-item {
		width: 335rpx;
		margin-bottom: 20rpx;
		border-radius: 16rpx;
		overflow: hidden;
		background: #fff;
		display: flex;
		flex-direction: column;
	}

	.cg-item-body {
		flex: 1;
		display: flex;
		flex-direction: column;
		padding: 14rpx 16rpx 18rpx;
	}

	.cg-name {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		font-size: $hx-fs-body;
		line-height: 1.4;
		color: $hx-text-1;
	}

	.cg-pts {
		display: block;
		margin-top: 8rpx;
		font-size: 36rpx;
		font-weight: bold;
		color: $hx-orange;
	}

	.cg-pts-u {
		font-size: $hx-fs-caption;
		font-weight: normal;
	}

	.cg-meta {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
		margin-bottom: 14rpx;
	}

	.cg-btn {
		margin-top: auto;
		height: 60rpx;
		line-height: 60rpx;
		text-align: center;
		border-radius: 30rpx;
		font-size: $hx-fs-body;
		color: #fff;
		background: $hx-green-dark;

		&.off {
			background: #C9CCC5;
		}
	}

	.cg-tips {
		display: flex;
		flex-direction: column;
	}

	.cg-tip {
		font-size: $hx-fs-caption;
		line-height: 1.7;
		color: $hx-text-2;
	}

	.cg-row {
		display: flex;
		justify-content: space-between;
		align-items: center;
	}

	.cg-link {
		font-size: $hx-fs-caption;
		color: $hx-green-text;
	}

	.cg-rec {
		display: flex;
		align-items: center;
		padding: 18rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.cg-rec-body {
		flex: 1;
		min-width: 0;
	}

	.cg-rec-title {
		display: block;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.cg-rec-time {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.cg-rec-st {
		margin-left: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;

		&.bad {
			color: $hx-orange;
		}
	}

	.cg-mask {
		position: fixed;
		left: 0;
		right: 0;
		top: 0;
		bottom: 0;
		z-index: 99;
		display: flex;
		align-items: flex-end;
		background: rgba(0, 0, 0, .45);
	}

	.cg-sheet {
		width: 100%;
		max-height: 85vh;
		overflow-y: auto;
		padding: 30rpx 30rpx calc(30rpx + env(safe-area-inset-bottom));
		box-sizing: border-box;
		border-radius: 24rpx 24rpx 0 0;
		background: #fff;
	}

	.cg-sheet-head {
		display: flex;
		align-items: center;
	}

	.cg-sheet-info {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.cg-qty-row {
		display: flex;
		justify-content: space-between;
		align-items: center;
		margin: 24rpx 0 8rpx;
	}

	.cg-sheet-label {
		display: block;
		margin: 16rpx 0 12rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.cg-qty {
		display: flex;
		align-items: center;
	}

	.cg-qty-btn {
		width: 60rpx;
		height: 60rpx;
		line-height: 56rpx;
		text-align: center;
		border-radius: 12rpx;
		font-size: 36rpx;
		background: #F2F3F0;
	}

	.cg-qty-n {
		width: 80rpx;
		text-align: center;
		font-size: $hx-fs-body;
	}

	.cg-addr {
		margin-bottom: 14rpx;
		padding: 18rpx 20rpx;
		border-radius: 12rpx;
		border: 2rpx solid #ECEDEA;

		&.on {
			border-color: $hx-green-dark;
			background: $hx-green-tag-bg;
		}
	}

	.cg-addr-name {
		display: block;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.cg-addr-text {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.cg-addr-add {
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-green-text;
		border-style: dashed;
	}

	.cg-sheet-note {
		display: block;
		margin-top: 16rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
