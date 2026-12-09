<template>
	<view class="page">
		<view class="head">
			<view class="label">可提现余额（元）</view>
			<view class="bal">{{ yuan(wallet.available_balance) }}</view>
			<view class="sub-row">
				<text>冻结 {{ yuan(wallet.frozen_balance) }}</text>
				<text>累计入账 {{ yuan(wallet.total_credited) }}</text>
			</view>
		</view>

		<view class="card">
			<view class="sec">申请提现</view>
			<input class="inp" type="digit" v-model="amountYuan" placeholder="提现金额（元）" />
			<input class="inp" v-model="accountName" placeholder="收款户名" maxlength="32" />
			<input class="inp" v-model="accountNo" placeholder="收款账号" maxlength="64" />
			<input class="inp" v-model="accountBank" placeholder="开户行/渠道（支付宝/微信/银行）" maxlength="64" />
			<input class="inp" v-model="remark" placeholder="备注（可选）" maxlength="100" />
			<button class="btn" :loading="busy" @click="doWithdraw">提交提现申请</button>
		</view>

		<view class="card">
			<view class="sec">最近流水</view>
			<view v-if="!ledgers.length" class="empty-line">暂无流水</view>
			<view v-for="l in ledgers" :key="l.id" class="ledger">
				<view class="l-top">
					<text class="l-type">{{ ledgerLabel(l.biz_type || l.change_type) }}</text>
					<text :class="Number(l.amount) >= 0 ? 'pos' : 'neg'">
						{{ Number(l.amount) >= 0 ? '+' : '' }}{{ yuan(l.amount) }}
					</text>
				</view>
				<view class="l-sub">{{ l.remark || l.biz_type || '-' }} · {{ l.created_at }}</view>
				<view class="l-sub">可用 {{ yuan(l.available_after) }} / 冻结 {{ yuan(l.frozen_after) }}</view>
			</view>
		</view>
	</view>
</template>

<script>
export default {
	data() {
		return {
			wallet: {},
			ledgers: [],
			amountYuan: '',
			accountName: '',
			accountNo: '',
			accountBank: '',
			remark: '',
			busy: false
		}
	},
	onShow() {
		this.load()
	},
	methods: {
		yuan(fen) {
			return (Number(fen || 0) / 100).toFixed(2)
		},
		ledgerLabel(t) {
			const map = {
				SETTLEMENT: '结算入账',
				settlement: '结算入账',
				WITHDRAW: '提现',
				withdraw: '提现',
				CLAWBACK: '退款冲正',
				clawback: '退款冲正',
				FREEZE: '冻结',
				UNFREEZE: '解冻',
				PAYOUT: '打款',
				CREDIT: '入账'
			}
			return map[t] || t || '变动'
		},
		load() {
			this.$get('index.php?ctl=Service_Tech&met=wallet&typ=json', {})
				.then((res) => {
					this.wallet = (res && res.data && res.data.wallet) || {}
					this.ledgers = (res && res.data && res.data.ledgers) || []
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '加载失败', icon: 'none' })
				})
		},
		doWithdraw() {
			const fen = Math.round(Number(this.amountYuan || 0) * 100)
			if (!(fen > 0)) {
				uni.showToast({ title: '请输入提现金额', icon: 'none' })
				return
			}
			if (!this.accountName || !this.accountNo) {
				uni.showToast({ title: '请填写收款户名与账号', icon: 'none' })
				return
			}
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=applyWithdraw&typ=json', {
				amount: fen,
				account_name: this.accountName,
				account_no: this.accountNo,
				account_bank: this.accountBank || '',
				remark: this.remark || ''
			})
				.then(() => {
					uni.showToast({ title: '已提交审核' })
					this.amountYuan = ''
					this.remark = ''
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '提交失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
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
	padding: 24rpx 24rpx 80rpx;
	box-sizing: border-box;
}
.head {
	background: linear-gradient(135deg, #0ab98a, #089e76);
	border-radius: 20rpx;
	padding: 36rpx 32rpx;
	color: #fff;
	margin-bottom: 20rpx;
}
.label { font-size: 24rpx; opacity: 0.9; }
.bal { font-size: 64rpx; font-weight: 700; margin-top: 8rpx; letter-spacing: 1rpx; }
.sub-row {
	display: flex;
	justify-content: space-between;
	margin-top: 20rpx;
	font-size: 22rpx;
	opacity: 0.92;
}
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.sec {
	font-size: 28rpx;
	font-weight: 650;
	color: #1e2927;
	margin-bottom: 16rpx;
}
.inp {
	background: #f6f8f8;
	border-radius: 12rpx;
	padding: 20rpx 22rpx;
	margin-bottom: 14rpx;
	font-size: 26rpx;
	width: 100%;
	box-sizing: border-box;
}
.btn {
	margin-top: 8rpx;
	height: 84rpx;
	line-height: 84rpx;
	border-radius: 42rpx;
	background: $svc;
	color: #fff;
	font-size: 28rpx;
	border: none;
}
.btn::after { border: none; }
.empty-line {
	color: #a0aaa8;
	font-size: 24rpx;
	padding: 24rpx 0;
	text-align: center;
}
.ledger {
	padding: 18rpx 0;
	border-bottom: 1px solid #f0f2f2;
}
.ledger:last-child { border-bottom: none; }
.l-top {
	display: flex;
	justify-content: space-between;
	font-size: 28rpx;
	color: #1e2927;
}
.l-type { font-weight: 600; }
.pos { color: $svc; font-weight: 650; }
.neg { color: #ec673e; font-weight: 650; }
.l-sub {
	margin-top: 6rpx;
	font-size: 22rpx;
	color: #99a3a1;
}
</style>
