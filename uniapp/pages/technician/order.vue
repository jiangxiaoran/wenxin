<template>
	<view class="page" v-if="order">
		<view class="body">
			<view class="card">
				<view class="row-top">
					<text class="name">{{ order.service_name_snapshot }}</text>
					<text class="st">{{ techStatusBrief }}</text>
				</view>
				<view class="sub">{{ order.order_no }}</view>
				<view class="money">¥{{ order.pay_amount_yuan || yuan(order.pay_amount) }}</view>
			</view>

			<view class="card">
				<view class="sec">预约与上门</view>
				<view class="kv"><text class="k">预约</text><text class="v">{{ order.appointment_date }} {{ order.appointment_time_slot }}</text></view>
				<view class="kv"><text class="k">联系人</text><text class="v">{{ order.contact_name }} {{ order.contact_mobile }}</text></view>
				<view class="kv"><text class="k">地址</text><text class="v">{{ order.address_detail || '-' }}</text></view>
				<view class="kv"><text class="k">履约</text><text class="v">{{ fulfillLabel(order.fulfillment_status) }}</text></view>
			</view>

			<view class="card" v-if="pendingQuote">
				<view class="sec">待用户确认报价</view>
				<view class="kv"><text class="k">差额</text><text class="v money-inline">+¥{{ yuan(pendingQuote.amount_delta) }}</text></view>
				<view class="kv"><text class="k">应付</text><text class="v">¥{{ yuan(pendingQuote.final_pay_amount) }}</text></view>
				<view class="kv"><text class="k">补差</text><text class="v">¥{{ yuan(pendingQuote.remaining_payable) }}</text></view>
				<view class="tip">用户确认并完成补差前，不可开始服务</view>
			</view>

			<view class="card" v-if="showQuoteForm">
				<view class="sec">现场报价 / 增项</view>
				<view v-if="!addons.length && !quoteRule.allow_custom_quote" class="tip">本服务未开放增项报价</view>
				<view
					v-for="(a, i) in addons"
					:key="a.id"
					class="addon-row"
					@click="toggleAddon(i)"
				>
					<view class="addon-check" :class="{ on: a._checked }">{{ a._checked ? '✓' : '' }}</view>
					<view class="addon-main">
						<text class="addon-name">{{ a.addon_name }}</text>
						<text class="addon-price">¥{{ yuan(a.unit_price) }}/{{ a.unit_name || '次' }}</text>
					</view>
					<input
						v-if="a._checked"
						class="qty"
						type="number"
						v-model="a._qty"
						@click.stop
					/>
				</view>
				<view v-if="quoteRule.allow_custom_quote" class="custom-box">
					<view class="sec-sub">自主报价</view>
					<input class="inp" v-model="customName" placeholder="项目名称" />
					<input class="inp" type="digit" v-model="customYuan" placeholder="单价（元）" />
					<input class="inp" type="number" v-model="customQty" placeholder="数量" />
					<input class="inp" v-model="customDesc" placeholder="说明（可选）" />
				</view>
				<input class="inp" v-model="quoteReason" placeholder="调价原因（建议填写）" />
				<button class="btn-mini" :loading="busy" @click="doSubmitQuote">提交报价给用户</button>
			</view>

			<view class="card" v-if="showCompleteForm || proofList.length">
				<view class="sec">完工凭证{{ showCompleteForm ? '（必传）' : '' }}</view>
				<view class="proof-grid">
					<view v-for="(u, i) in proofList" :key="i" class="proof-item">
						<image :src="u" mode="aspectFill" class="proof-img" @click="preview(i)" />
						<view v-if="showCompleteForm" class="proof-rm" @click.stop="removeProof(i)">×</view>
					</view>
					<view
						v-if="showCompleteForm && proofList.length < 6"
						class="proof-add"
						@click="chooseProof"
					>
						<text class="plus">+</text>
						<text class="plus-t">上传</text>
					</view>
				</view>
				<input
					v-if="showCompleteForm"
					class="inp"
					v-model="remark"
					placeholder="完工说明（可选）"
				/>
				<button
					v-if="showCompleteForm"
					class="btn-complete"
					:loading="busy"
					:disabled="!proofList.length"
					@click="doComplete"
				>提交完工</button>
				<view v-if="showCompleteForm && !proofList.length" class="tip">请先上传至少一张完工照片</view>
				<view v-if="uploadMsg" class="tip warn">{{ uploadMsg }}</view>
			</view>

			<view class="steps">
				<view
					v-for="(label, idx) in techSteps"
					:key="idx"
					class="step"
					:class="{
						on: stepDone > idx,
						cur: stepCur === idx + 1,
						future: stepCur < idx + 1 && stepDone <= idx
					}"
				>{{ label }}</view>
			</view>
			<view v-if="actionHint" class="action-hint">{{ actionHint }}</view>
			<view class="pad"></view>
		</view>

		<view class="bar" v-if="hasBarActions">
			<button v-if="canReject" class="btn ghost" :loading="busy" @click="doReject">拒单</button>
			<button v-if="canAccept" class="btn" :loading="busy" @click="confirmAccept">确认接单</button>
			<button v-if="canDepart" class="btn" :loading="busy" @click="confirmDepart">出发上门</button>
			<button v-if="canArrive" class="btn" :loading="busy" @click="confirmArrive">确认到达</button>
			<button v-if="canQuote" class="btn ghost2" :loading="busy" @click="openQuote">现场报价</button>
			<button v-if="canStart" class="btn" :loading="busy" @click="confirmStart">开始服务</button>
			<button v-if="canComplete" class="btn" :loading="busy" @click="doComplete">提交完工</button>
		</view>
	</view>
	<view v-else class="empty">{{ loading ? '加载中…' : '订单不存在或无权查看' }}</view>
</template>

<script>
import { TECH_STEPS, techTimeline } from '../../public/serviceFulfillTimeline.js'

const STATUS = {
	PENDING_PAYMENT: '待支付',
	PENDING_DISPATCH: '待派单',
	ACCEPTED: '待上门',
	IN_SERVICE: '服务中',
	PENDING_CONFIRM: '待用户确认',
	COMPLETED: '已完成',
	CANCELLED: '已取消'
}
const FULFILL = {
	NOT_STARTED: '未开始',
	WAITING_ARRIVAL: '待出发',
	EN_ROUTE: '前往中',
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
			addons: [],
			quoteRule: {},
			showQuotePanel: false,
			quoteReason: '',
			customName: '',
			customYuan: '',
			customQty: '1',
			customDesc: '',
			loading: true,
			busy: false,
			proofList: [],
			remark: '',
			techAccepted: false,
			uploadMsg: ''
		}
	},
	computed: {
		techSteps() {
			return TECH_STEPS
		},
		fs() {
			if (this.fulfillment && this.fulfillment.status) return this.fulfillment.status
			return (this.order && this.order.fulfillment_status) || ''
		},
		os() {
			return (this.order && this.order.order_status) || ''
		},
		timeline() {
			return techTimeline(this.fs, this.os, this.techAccepted)
		},
		stepDone() {
			return this.timeline.stepDone
		},
		stepCur() {
			return this.timeline.stepCur
		},
		techStatusBrief() {
			const f = this.fs
			if (f === 'NOT_STARTED') return '待确认接单'
			if (f === 'WAITING_ARRIVAL') return this.techAccepted ? '已接单·待出发' : '待确认接单'
			if (f === 'EN_ROUTE') return '前往客户途中'
			if (f === 'ARRIVED') return '已到达·待开始'
			if (f === 'QUOTING') return '报价确认中'
			if (f === 'IN_PROGRESS') return '服务中'
			if (f === 'WAITING_CONFIRM') return '待用户确认完工'
			if (f === 'COMPLETED') return '已完成'
			return this.statusLabel(this.os)
		},
		actionHint() {
			if (this.isEndedForTech && (this.os === 'PENDING_CONFIRM' || this.fs === 'WAITING_CONFIRM')) {
				return '已提交完工，等待用户在服务订单里确认完成'
			}
			if (this.canAccept) return '请先确认接单'
			if (this.canDepart) return '请出发上门；到达前无需上传完工凭证'
			if (this.canArrive) return '到达客户处后请点「确认到达」，再开始服务后可提交完工'
			if (this.pendingQuote) return '用户确认报价前不可开始服务'
			if (this.canStart) return '请点击「开始服务」，然后上传凭证并提交完工'
			if (this.canComplete) return '上传完工凭证后提交'
			if (this.os === 'PENDING_CONFIRM' || this.fs === 'WAITING_CONFIRM') return '已提交完工，等待用户确认'
			return ''
		},
		isEndedForTech() {
			return this.os === 'PENDING_CONFIRM' || this.fs === 'WAITING_CONFIRM'
				|| this.os === 'COMPLETED' || this.os === 'CANCELLED'
		},
		canAccept() {
			if (this.isEndedForTech) return false
			if (this.os !== 'ACCEPTED') return false
			// 派单后待确认；或历史单已是 WAITING_ARRIVAL 但本周期尚未点接单
			if (this.fs === 'NOT_STARTED' || !this.fs) return true
			return this.fs === 'WAITING_ARRIVAL' && !this.techAccepted
		},
		canReject() {
			return this.os === 'ACCEPTED'
				&& (this.fs === 'NOT_STARTED' || this.fs === 'WAITING_ARRIVAL' || !this.fs)
				&& this.fs !== 'EN_ROUTE'
		},
		canDepart() {
			// 本周期已确认接单后才可出发（避免派单后直接跳过接单）
			return this.os === 'ACCEPTED' && this.fs === 'WAITING_ARRIVAL' && this.techAccepted
		},
		canArrive() {
			return (this.os === 'ACCEPTED' || this.os === 'IN_SERVICE')
				&& this.fs === 'EN_ROUTE'
		},
		canQuote() {
			return !this.pendingQuote
				&& (this.fs === 'ARRIVED' || this.fs === 'QUOTING')
				&& (this.os === 'ACCEPTED' || this.os === 'IN_SERVICE')
		},
		showQuoteForm() {
			return this.showQuotePanel && this.canQuote
		},
		canStart() {
			return this.fs === 'ARRIVED' && !this.pendingQuote
		},
		canComplete() {
			return this.fs === 'IN_PROGRESS'
		},
		showCompleteForm() {
			return this.canComplete
		},
		hasBarActions() {
			return this.canReject || this.canAccept || this.canDepart || this.canArrive
				|| this.canQuote || this.canStart || this.canComplete
		}
	},
	onLoad(q) {
		this.id = Number((q && (q.id || q.order_id)) || 0)
		this.load()
	},
	onShow() {
		if (this.id) this.load()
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
		fixImgUrl(u) {
			if (!u) return ''
			let s = String(u)
			if (s.indexOf('&quot;') >= 0) {
				s = s.replace(/&quot;/g, '"').replace(/&amp;/g, '&')
			}
			// 双重转义残留 http:\/\/...
			if (s.indexOf('\\') >= 0) {
				s = s.replace(/\\\//g, '/').replace(/\\/g, '')
			}
			// 嵌套 JSON 字符串
			if (s.charAt(0) === '[') {
				try {
					const arr = JSON.parse(s)
					if (Array.isArray(arr) && arr[0]) s = String(arr[0])
				} catch (e) {}
			}
			const m = s.match(/https?:\/\/[^\s"'<>\]]+/)
			if (m) s = m[0]
			// image.php/PATH_INFO 在测站 nginx 常回 HTML；改为 ?path=
			s = s.replace(
				/^(https?:\/\/[^/]+)\/image\.php\/(.+)$/i,
				(_, host, path) => host + '/image.php?path=' + path
			)
			s = s.replace(/^\/image\.php\/(.+)$/i, (_, path) => '/image.php?path=' + path)
			if (s.indexOf('http') === 0) return s
			if (s.indexOf('/') === 0 && this.baseUrl) return this.baseUrl.replace(/\/$/, '') + s
			if (s.indexOf('image.php') >= 0 && this.baseUrl) {
				return this.baseUrl.replace(/\/$/, '') + '/' + s.replace(/^\//, '')
			}
			return s
		},
		parseProof(ful) {
			if (!ful) return []
			if (Array.isArray(ful.proof_images_list) && ful.proof_images_list.length) {
				return ful.proof_images_list.map((x) => this.fixImgUrl(x)).filter(Boolean)
			}
			if (!ful.proof_images) return []
			try {
				let raw = ful.proof_images
				if (typeof raw === 'string' && raw.indexOf('&quot;') >= 0) {
					raw = raw.replace(/&quot;/g, '"').replace(/&amp;/g, '&')
				}
				const arr = typeof raw === 'string' ? JSON.parse(raw) : raw
				if (!Array.isArray(arr)) return []
				return arr.map((x) => this.fixImgUrl(x)).filter(Boolean)
			} catch (e) {
				const m = String(ful.proof_images).match(/https?:\/\/[^\s"'<>\]]+/g)
				return m || []
			}
		},
		load() {
			this.loading = true
			this.$get('index.php?ctl=Service_Tech&met=detail&typ=json', { order_id: this.id })
				.then((res) => {
					if (!res || Number(res.status) !== 200) {
						this.order = null
						uni.showToast({ title: (res && res.msg) || '加载失败', icon: 'none' })
						return
					}
					const raw = (res && res.data) || {}
					const d = (raw && !Array.isArray(raw) && typeof raw === 'object') ? raw : {}
					this.order = d.order || null
					this.fulfillment = d.fulfillment || null
					this.techAccepted = !!d.tech_accepted
					this.pendingQuote = d.pending_quote || null
					this.quoteRule = d.quote_rule || {}
					const list = (d.addons || []).map((a) => ({
						...a,
						_checked: false,
						_qty: '1'
					}))
					this.addons = list
					const existed = this.parseProof(this.fulfillment)
					if (existed.length) {
						this.proofList = existed
					}
					if (this.pendingQuote) this.showQuotePanel = false
				})
				.catch((e) => {
					this.order = null
					uni.showToast({ title: (e && e.msg) || '加载失败', icon: 'none' })
				})
				.finally(() => {
					this.loading = false
				})
		},
		openQuote() {
			this.showQuotePanel = !this.showQuotePanel
		},
		toggleAddon(i) {
			const a = this.addons[i]
			if (!a) return
			a._checked = !a._checked
			if (!a._qty) a._qty = '1'
			this.addons = this.addons.slice()
		},
		doSubmitQuote() {
			const addonLines = (this.addons || [])
				.filter((a) => a._checked)
				.map((a) => ({
					addon_id: a.id,
					quantity: Number(a._qty || 1) || 1
				}))
			const customLines = []
			if (this.quoteRule.allow_custom_quote && this.customName && Number(this.customYuan) > 0) {
				customLines.push({
					item_name: this.customName,
					unit_price: Math.round(Number(this.customYuan) * 100),
					quantity: Number(this.customQty || 1) || 1,
					description: this.customDesc || ''
				})
			}
			if (!addonLines.length && !customLines.length) {
				uni.showToast({ title: '请选择增项或填写自主报价', icon: 'none' })
				return
			}
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=submitQuote&typ=json', {
				order_id: this.id,
				addon_lines: JSON.stringify(addonLines),
				custom_lines: JSON.stringify(customLines),
				reason: this.quoteReason || ''
			})
				.then(() => {
					uni.showToast({ title: '报价已提交' })
					this.showQuotePanel = false
					this.customName = ''
					this.customYuan = ''
					this.customDesc = ''
					this.quoteReason = ''
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '提交失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		chooseProof() {
			const left = 6 - this.proofList.length
			if (left <= 0) return
			this.uploadMsg = ''
			uni.chooseImage({
				count: left,
				sizeType: ['compressed'],
				sourceType: ['album', 'camera'],
				success: (res) => {
					const paths = (res && res.tempFilePaths) || []
					if (!paths.length) {
						this.uploadMsg = '未选择到图片'
						return
					}
					paths.forEach((p) => this.compressAndUpload(p))
				},
				fail: (err) => {
					this.uploadMsg = (err && err.errMsg) || '选图失败'
				}
			})
		},
		compressAndUpload(path) {
			// #ifdef H5
			// H5 上 compressImage 常不可用或返回无效路径，直接上传
			this.uploadProof(path)
			// #endif
			// #ifndef H5
			const runUpload = (filePath) => this.uploadProof(filePath)
			if (typeof uni.compressImage !== 'function') {
				runUpload(path)
				return
			}
			uni.compressImage({
				src: path,
				quality: 72,
				success: (r) => runUpload((r && r.tempFilePath) || path),
				fail: () => runUpload(path)
			})
			// #endif
		},
		uploadProof(path) {
			const auth = (this.$authFields && this.$authFields()) || {}
			if (!auth.perm_id) {
				this.uploadMsg = '登录态丢失，请重新登录后再上传'
				uni.showToast({ title: '请先登录', icon: 'none' })
				return
			}
			let url = this.baseUrl + '/index.php?ctl=Service_Tech&met=uploadProof&typ=json'
			if (this.$withAuthQuery) {
				url = this.$withAuthQuery(url)
			}
			uni.showLoading({ title: '上传中...', mask: true })
			uni.uploadFile({
				url,
				filePath: path,
				name: 'upfile',
				formData: Object.assign({ order_id: String(this.id) }, auth),
				success: (res) => {
					uni.hideLoading()
					const statusCode = Number(res.statusCode || 0)
					const raw = res.data || '{}'
					try {
						const data = typeof raw === 'string' ? JSON.parse(raw) : raw
						const payload = (data && data.data) || {}
						const imgUrl = payload.url || payload.media_url
						const ok = Number(data.status) === 200 && imgUrl
						if (ok) {
							const fixed = this.fixImgUrl(imgUrl)
							if (fixed && this.proofList.length < 6) {
								this.proofList = this.proofList.concat([fixed])
								this.uploadMsg = ''
								uni.showToast({ title: '上传成功', icon: 'success' })
							}
						} else {
							const msg = (data && data.msg) || payload.state || ('上传失败(' + statusCode + ')')
							this.uploadMsg = msg
							uni.showToast({ title: String(msg).slice(0, 40), icon: 'none', duration: 3500 })
						}
					} catch (e) {
						this.uploadMsg = '服务器返回异常，请重试'
						uni.showToast({ title: '上传解析失败', icon: 'none' })
					}
				},
				fail: (err) => {
					uni.hideLoading()
					const msg = (err && err.errMsg) || '上传失败，请检查网络'
					this.uploadMsg = msg
					uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
				}
			})
		},
		removeProof(i) {
			this.proofList.splice(i, 1)
			this.proofList = this.proofList.slice()
		},
		preview(i) {
			uni.previewImage({
				current: this.proofList[i],
				urls: this.proofList
			})
		},
		apiOk(res) {
			return res && Number(res.status) === 200
		},
		confirmAccept() {
			uni.showModal({
				title: '确认接单',
				content: '确认接受该服务订单？接单后请按预约时间上门。',
				confirmText: '确认接单',
				success: (r) => {
					if (r.confirm) this.act('accept', '已接单，请出发上门')
				}
			})
		},
		confirmDepart() {
			uni.showModal({
				title: '出发上门',
				content: '确认出发前往客户地址？',
				confirmText: '确认出发',
				success: (r) => {
					if (r.confirm) this.act('depart', '已出发')
				}
			})
		},
		confirmArrive() {
			uni.showModal({
				title: '确认到达',
				content: '确认已到达客户地址？',
				confirmText: '确认到达',
				success: (r) => {
					if (r.confirm) this.act('arrive', '已到达')
				}
			})
		},
		confirmStart() {
			uni.showModal({
				title: '开始服务',
				content: '确认开始上门服务？',
				confirmText: '开始服务',
				success: (r) => {
					if (r.confirm) this.act('start', '服务已开始')
				}
			})
		},
		act(met, okMsg) {
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=' + met + '&typ=json', { order_id: this.id })
				.then((res) => {
					if (!this.apiOk(res)) {
						uni.showToast({ title: (res && res.msg) || '操作失败', icon: 'none', duration: 3000 })
						return
					}
					if (met === 'accept') {
						this.techAccepted = true
						if (this.order) {
							this.order.fulfillment_status = 'WAITING_ARRIVAL'
						}
					} else if (met === 'depart' && this.order) {
						this.order.fulfillment_status = 'EN_ROUTE'
					} else if (met === 'arrive' && this.order) {
						this.order.fulfillment_status = 'ARRIVED'
					} else if (met === 'start' && this.order) {
						this.order.fulfillment_status = 'IN_PROGRESS'
					}
					uni.showToast({ title: okMsg || '已更新' })
					this.load()
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '操作失败', icon: 'none' })
				})
				.finally(() => {
					this.busy = false
				})
		},
		doReject() {
			uni.showModal({
				title: '拒单',
				content: '拒单后将退回平台待派，确认？',
				success: (r) => {
					if (!r.confirm) return
					this.busy = true
					this.$post('index.php?ctl=Service_Tech&met=reject&typ=json', {
						order_id: this.id,
						reason: '技师拒单'
					})
						.then((res) => {
							if (!this.apiOk(res)) {
								uni.showToast({ title: (res && res.msg) || '拒单失败', icon: 'none' })
								return
							}
							uni.showToast({ title: '已拒单' })
							setTimeout(() => uni.navigateBack(), 450)
						})
						.catch((e) => {
							uni.showToast({ title: (e && e.msg) || '拒单失败', icon: 'none' })
						})
						.finally(() => {
							this.busy = false
						})
				}
			})
		},
		doComplete() {
			if (!this.proofList.length) {
				uni.showToast({ title: '请上传至少一张完工凭证', icon: 'none' })
				return
			}
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=complete&typ=json', {
				order_id: this.id,
				proof_images: JSON.stringify(this.proofList),
				remark: this.remark || ''
			})
				.then(() => {
					uni.showToast({ title: '已提交完工' })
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
	height: 100vh;
	background: #f4f6f6;
	display: flex;
	flex-direction: column;
	overflow: hidden;
	box-sizing: border-box;
}
.body {
	flex: 1;
	min-height: 0;
	height: 0;
	padding: 24rpx 24rpx 0;
	box-sizing: border-box;
	overflow-y: auto;
	-webkit-overflow-scrolling: touch;
}
.empty {
	padding: 160rpx 40rpx;
	text-align: center;
	color: #a0aaa8;
}
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.row-top {
	display: flex;
	justify-content: space-between;
	gap: 12rpx;
}
.name {
	font-size: 32rpx;
	font-weight: 700;
	color: #1e2927;
	flex: 1;
	min-width: 0;
}
.st { color: $svc; font-size: 24rpx; flex: none; }
.sub { margin-top: 8rpx; color: #71817d; font-size: 24rpx; }
.money {
	margin-top: 16rpx;
	color: #ec673e;
	font-size: 36rpx;
	font-weight: 700;
}
.sec {
	font-size: 28rpx;
	font-weight: 650;
	margin-bottom: 12rpx;
	color: #1e2927;
}
.kv {
	display: flex;
	gap: 16rpx;
	margin-top: 12rpx;
	font-size: 26rpx;
}
.k {
	width: 110rpx;
	color: #99a3a1;
	flex: none;
}
.v {
	flex: 1;
	min-width: 0;
	color: #1e2927;
	line-height: 1.45;
	word-break: break-all;
}
.proof-grid {
	display: flex;
	flex-wrap: wrap;
	gap: 16rpx;
}
.proof-item, .proof-add {
	width: 160rpx;
	height: 160rpx;
	border-radius: 12rpx;
	overflow: hidden;
	position: relative;
	background: #f6f8f8;
}
.proof-img {
	width: 100%;
	height: 100%;
}
.proof-rm {
	position: absolute;
	right: 6rpx;
	top: 6rpx;
	width: 36rpx;
	height: 36rpx;
	border-radius: 50%;
	background: rgba(0,0,0,.55);
	color: #fff;
	font-size: 24rpx;
	display: flex;
	align-items: center;
	justify-content: center;
}
.proof-add {
	border: 1px dashed #c5cdcb;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	color: #99a3a1;
}
.plus { font-size: 48rpx; line-height: 1; }
.plus-t { font-size: 22rpx; margin-top: 4rpx; }
.inp {
	background: #f6f8f8;
	border-radius: 12rpx;
	padding: 18rpx 20rpx;
	margin-top: 16rpx;
	font-size: 26rpx;
	width: 100%;
	box-sizing: border-box;
}
.steps {
	display: flex;
	gap: 8rpx;
	padding: 8rpx 0 24rpx;
}
.step {
	flex: 1;
	text-align: center;
	font-size: 22rpx;
	color: #aaa;
	background: #fff;
	border-radius: 12rpx;
	padding: 14rpx 0;
}
.step.on {
	color: $svc;
	font-weight: 650;
	background: #e8f8f3;
}
.step.cur {
	box-shadow: inset 0 0 0 2rpx $svc;
	font-weight: 700;
	background: #dff5ed;
}
.step.future {
	color: #bbb;
	background: #fafbfb;
}
.action-hint {
	font-size: 24rpx;
	color: #6b7774;
	line-height: 1.5;
	padding: 0 8rpx 16rpx;
}
.pad { height: 24rpx; }
.btn-complete {
	margin-top: 20rpx;
	height: 84rpx;
	line-height: 84rpx;
	border-radius: 42rpx;
	background: $svc;
	color: #fff;
	font-size: 28rpx;
	border: none;
	width: 100%;
}
.btn-complete::after { border: none; }
.btn-complete[disabled] {
	opacity: 0.45;
}
.tip.warn { color: #ec673e; }
.bar {
	flex: none;
	display: flex;
	flex-wrap: wrap;
	gap: 12rpx;
	padding: 16rpx 24rpx calc(16rpx + env(safe-area-inset-bottom));
	background: #fff;
	border-top: 1px solid #eef1f1;
	box-sizing: border-box;
	z-index: 20;
}
.btn {
	flex: 1;
	min-width: 200rpx;
	height: 80rpx;
	line-height: 80rpx;
	border-radius: 40rpx;
	background: $svc;
	color: #fff;
	font-size: 28rpx;
	border: none;
	margin: 0;
	padding: 0;
}
.btn.ghost {
	background: #f0f2f2;
	color: #666;
	flex: 0.7;
	min-width: 160rpx;
}
.btn.ghost2 {
	background: #fff;
	color: $svc;
	border: 1px solid $svc !important;
}
.btn::after { border: none; }
.money-inline { color: #ec673e; font-weight: 650; }
.tip {
	margin-top: 12rpx;
	font-size: 22rpx;
	color: #99a3a1;
	line-height: 1.4;
}
.addon-row {
	display: flex;
	align-items: center;
	gap: 16rpx;
	padding: 16rpx 0;
	border-bottom: 1px solid #f0f2f2;
}
.addon-check {
	width: 40rpx;
	height: 40rpx;
	border-radius: 8rpx;
	border: 1px solid #c5cdcb;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 22rpx;
	color: #fff;
	flex: none;
}
.addon-check.on {
	background: $svc;
	border-color: $svc;
}
.addon-main {
	flex: 1;
	min-width: 0;
	display: flex;
	flex-direction: column;
	gap: 4rpx;
}
.addon-name { font-size: 26rpx; color: #1e2927; }
.addon-price { font-size: 22rpx; color: #ec673e; }
.qty {
	width: 100rpx;
	background: #f6f8f8;
	border-radius: 8rpx;
	padding: 10rpx;
	text-align: center;
	font-size: 24rpx;
}
.custom-box { margin-top: 12rpx; }
.sec-sub {
	font-size: 24rpx;
	color: #71817d;
	margin-bottom: 8rpx;
}
.btn-mini {
	margin-top: 12rpx;
	height: 76rpx;
	line-height: 76rpx;
	border-radius: 38rpx;
	background: $svc;
	color: #fff;
	font-size: 26rpx;
	border: none;
}
.btn-mini::after { border: none; }
</style>
