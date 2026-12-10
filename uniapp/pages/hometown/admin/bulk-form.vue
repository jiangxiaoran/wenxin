<template>
	<view class="hx-page">
		<hx-nav :title="id ? '大宗产品申报' : '上传大宗产品'" />
		<view class="hx-body bf-body">
			<view class="hx-state" v-if="error && !meta">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="init">重新加载</text>
			</view>

			<block v-if="meta">
				<view class="bf-status" v-if="detail" :class="detail.status">
					<text>{{ detail.status_name }}</text>
					<text v-if="detail.status === 'REJECTED' && detail.reject_reason">：{{ detail.reject_reason }}</text>
					<text v-if="detail.status === 'PUBLISHED'">，商城商品 #{{ detail.product_id }}；改价、改库存请联系平台运营</text>
				</view>

				<view class="hx-card">
					<view class="bf-row" v-if="meta.regions.length > 1">
						<text class="bf-label">申报村</text>
						<picker class="bf-input bf-pick" :range="regionNames" :value="regionIdx" :disabled="readonly" @change="pickRegion">
							<text>{{ regionNames[regionIdx] }}</text>
						</picker>
					</view>
					<view class="bf-warn" v-if="region && !region.store_ready">{{ region.name }}还没有开通村级店铺，请先联系平台运营开通。</view>

					<view class="bf-row col">
						<text class="bf-label">产品图片<text class="bf-req">*</text><text class="bf-hint">（最多 6 张，第一张为主图）</text></text>
						<view class="bf-imgs">
							<view class="bf-img" v-for="(u, i) in f.images" :key="u">
								<image :src="u" mode="aspectFill" class="bf-img-in" @click="preview(i)" />
								<text class="bf-img-del" v-if="!readonly" @click="f.images.splice(i, 1)">×</text>
							</view>
							<view class="bf-img bf-img-add" v-if="!readonly && f.images.length < 6" @click="pick">+</view>
						</view>
					</view>
					<view class="bf-row">
						<text class="bf-label">产品名称<text class="bf-req">*</text></text>
						<input class="bf-input" v-model="f.name" maxlength="60" placeholder="如 三元朱村设施黄瓜" :disabled="readonly" />
					</view>
					<view class="bf-row">
						<text class="bf-label">计价单位<text class="bf-req">*</text></text>
						<picker class="bf-input bf-pick" :range="meta.units" :disabled="readonly" @change="pickUnit">
							<text>{{ f.unit }}</text>
						</picker>
					</view>
					<view class="bf-row">
						<text class="bf-label">起批单价<text class="bf-req">*</text></text>
						<input class="bf-input" v-model="f.price" type="digit" placeholder="元" :disabled="readonly" />
						<text class="bf-suffix">元/{{ f.unit }}</text>
					</view>
					<view class="bf-row">
						<text class="bf-label">起批量<text class="bf-req">*</text></text>
						<input class="bf-input" v-model="f.min_qty" type="number" placeholder="最少买多少" :disabled="readonly" />
						<text class="bf-suffix">{{ f.unit }}</text>
					</view>
					<view class="bf-row">
						<text class="bf-label">可供数量<text class="bf-req">*</text></text>
						<input class="bf-input" v-model="f.stock" type="number" placeholder="现在能供多少" :disabled="readonly" />
						<text class="bf-suffix">{{ f.unit }}</text>
					</view>
					<view class="bf-row col">
						<text class="bf-label">量大优惠<text class="bf-hint">（选填，买得越多越便宜）</text></text>
						<view class="bf-tier" v-for="(t, i) in f.tiers" :key="i">
							<text class="bf-tier-t">满</text>
							<input class="bf-input bf-tier-in" v-model="t.min" type="number" placeholder="数量" :disabled="readonly" />
							<text class="bf-tier-t">{{ f.unit }}起</text>
							<input class="bf-input bf-tier-in" v-model="t.price" type="digit" placeholder="单价" :disabled="readonly" />
							<text class="bf-tier-t">元/{{ f.unit }}</text>
							<text class="bf-tier-del" v-if="!readonly" @click="f.tiers.splice(i, 1)">×</text>
						</view>
						<text class="bf-link" v-if="!readonly && f.tiers.length < 3" @click="f.tiers.push({ min: '', price: '' })">+ 加一档</text>
					</view>
					<view class="bf-row">
						<text class="bf-label">规格说明</text>
						<input class="bf-input" v-model="f.spec_text" maxlength="100" placeholder="如 顶花带刺 10公斤/箱" :disabled="readonly" />
					</view>
					<view class="bf-row">
						<text class="bf-label">产地</text>
						<input class="bf-input" v-model="f.origin_text" maxlength="30" placeholder="如 寿光·三元朱村" :disabled="readonly" />
					</view>
					<view class="bf-row">
						<text class="bf-label">供货期</text>
						<input class="bf-input" v-model="f.supply_text" maxlength="60" placeholder="如 每年5–10月" :disabled="readonly" />
					</view>
					<view class="bf-row col">
						<text class="bf-label">产品介绍</text>
						<textarea class="bf-textarea" v-model="f.intro" maxlength="2000" placeholder="种植方式、品质、包装、发货方式等" :disabled="readonly" />
					</view>
				</view>

				<block v-if="!readonly">
					<view class="bf-submit" :class="{ off: submitting || (region && !region.store_ready) }" @click="submit">{{ submitting ? '提交中…' : (detail ? '重新提交审核' : '提交审核') }}</view>
				</block>
				<view class="bf-withdraw" v-if="detail && detail.status === 'PENDING'" @click="withdraw">撤回申报</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxPost, hxUpload, needLogin, toast } from '@/common/hometown.js'
	import { mgrGet, noAccess, confirmDo } from './admin.js'

	/** 村长：上传 / 修改大宗产品申报 */
	export default {
		data() {
			return {
				id: 0, meta: null, detail: null, error: '', regionIdx: 0, submitting: false,
				f: { images: [], name: '', unit: '公斤', price: '', min_qty: '', stock: '', tiers: [], spec_text: '', origin_text: '', supply_text: '', intro: '' }
			}
		},
		computed: {
			regionNames() {
				return this.meta ? this.meta.regions.map(r => r.name + (r.store_ready ? '' : '（未开店）')) : []
			},
			region() {
				return this.meta ? this.meta.regions[this.regionIdx] : null
			},
			readonly() {
				return !!(this.detail && (this.detail.status === 'PUBLISHED'))
			}
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			if (needLogin(this)) this.init()
		},
		methods: {
			init() {
				this.error = ''
				return mgrGet('bulkMeta').then(m => {
					this.meta = m
					const i = m.regions.findIndex(r => r.store_ready)
					this.regionIdx = i > -1 ? i : 0
					if (this.id) return mgrGet('bulkDetail', { id: this.id }).then(d => this.fill(d))
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				})
			},
			fill(d) {
				this.detail = d
				const i = this.meta.regions.findIndex(r => r.id === d.region_id)
				if (i > -1) this.regionIdx = i
				Object.assign(this.f, {
					images: d.images.slice(), name: d.name, unit: d.unit, price: d.price, min_qty: String(d.min_qty), stock: String(d.stock),
					tiers: d.tiers.map(t => ({ min: String(t.min), price: String(t.price) })),
					spec_text: d.spec_text, origin_text: d.origin_text, supply_text: d.supply_text, intro: d.intro || ''
				})
			},
			pickRegion(e) {
				this.regionIdx = parseInt(e.detail.value)
			},
			pickUnit(e) {
				this.f.unit = this.meta.units[e.detail.value]
			},
			pick() {
				uni.chooseImage({
					count: 6 - this.f.images.length,
					sizeType: ['compressed'],
					success: res => {
						uni.showLoading({ title: '上传中', mask: true })
						const jobs = res.tempFilePaths.map(p => hxUpload(p).then(u => this.f.images.push(u)))
						Promise.all(jobs).catch(err => toast(err && err.msg)).finally(() => uni.hideLoading())
					}
				})
			},
			preview(i) {
				uni.previewImage({ urls: this.f.images, current: i })
			},
			submit() {
				if (this.submitting) return
				const f = this.f
				if (this.region && !this.region.store_ready) return toast('本村还没有开通村级店铺')
				if (!f.images.length) return toast('请上传产品图片')
				if (f.name.trim().length < 2) return toast('请填写产品名称')
				if (!(parseFloat(f.price) > 0)) return toast('请填写起批单价')
				if (!(parseInt(f.min_qty) > 0)) return toast('请填写起批量')
				if (!(parseInt(f.stock) >= parseInt(f.min_qty))) return toast('可供数量不能少于起批量')
				const tiers = f.tiers.filter(t => t.min !== '' || t.price !== '').map(t => ({ min: parseInt(t.min) || 0, price: parseFloat(t.price) || 0 }))
				if (tiers.some(t => t.min <= parseInt(f.min_qty) || t.price <= 0 || t.price >= parseFloat(f.price))) {
					return toast('优惠档的数量要大于起批量，单价要低于起批价')
				}
				this.submitting = true
				hxPost('Mgr&met=bulkSubmit', {
					id: this.id, region_id: this.region.id, name: f.name, unit: f.unit, price: f.price, min_qty: f.min_qty, stock: f.stock,
					spec_text: f.spec_text, origin_text: f.origin_text, supply_text: f.supply_text, intro: f.intro,
					images: JSON.stringify(f.images), tiers: JSON.stringify(tiers)
				}).then(r => {
					uni.showModal({
						title: '已提交', content: (r && r.msg) || '等待平台审核', showCancel: false, confirmColor: '#2F7436',
						success: () => uni.navigateBack()
					})
				}).catch(err => toast((err && err.msg) || '提交失败')).finally(() => {
					this.submitting = false
				})
			},
			withdraw() {
				confirmDo('撤回申报', '撤回后平台不再审核，可修改后重新提交。').then(() => hxPost('Mgr&met=bulkWithdraw', { id: this.id })).then(() => {
					toast('已撤回')
					return mgrGet('bulkDetail', { id: this.id }).then(d => this.fill(d))
				}).catch(err => {
					if (err) toast(err.msg)
				})
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.bf-body {
		padding-bottom: 60rpx;
	}

	.bf-status {
		margin-bottom: 16rpx;
		padding: 16rpx 20rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-green-text;
		background: $hx-green-tag-bg;

		&.REJECTED,
		&.WITHDRAWN {
			color: $hx-orange;
			background: #FCEDE3;
		}
	}

	.bf-warn {
		margin: 8rpx 0;
		font-size: $hx-fs-caption;
		color: $hx-orange;
	}

	.bf-row {
		display: flex;
		align-items: center;
		padding: 18rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}

		&.col {
			flex-direction: column;
			align-items: stretch;
		}
	}

	.bf-label {
		width: 160rpx;
		flex-shrink: 0;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.col .bf-label {
		width: auto;
		margin-bottom: 14rpx;
	}

	.bf-req {
		margin-left: 4rpx;
		color: $hx-orange;
	}

	.bf-hint {
		font-size: $hx-fs-caption;
		font-weight: normal;
		color: $hx-text-3;
	}

	.bf-input {
		flex: 1;
		min-width: 0;
		height: 72rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.bf-pick {
		display: flex;
		align-items: center;
		line-height: 72rpx;
	}

	.bf-suffix {
		margin-left: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.bf-imgs {
		display: flex;
		flex-wrap: wrap;
	}

	.bf-img {
		position: relative;
		width: 150rpx;
		height: 150rpx;
		margin: 0 16rpx 16rpx 0;
		border-radius: 12rpx;
		overflow: hidden;
	}

	.bf-img-in {
		width: 150rpx;
		height: 150rpx;
	}

	.bf-img-del {
		position: absolute;
		right: 0;
		top: 0;
		width: 44rpx;
		height: 44rpx;
		line-height: 40rpx;
		text-align: center;
		font-size: 34rpx;
		color: #fff;
		background: rgba(0, 0, 0, .45);
	}

	.bf-img-add {
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 60rpx;
		color: $hx-text-3;
		background: #F6F7F4;
	}

	.bf-tier {
		display: flex;
		align-items: center;
		margin-bottom: 12rpx;
	}

	.bf-tier-in {
		flex: none;
		width: 150rpx;
	}

	.bf-tier-t {
		margin: 0 8rpx;
		white-space: nowrap;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.bf-tier-del {
		margin-left: auto;
		padding: 0 8rpx;
		font-size: 40rpx;
		color: $hx-orange;
	}

	.bf-link {
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.bf-textarea {
		width: 100%;
		height: 200rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.bf-submit {
		height: 88rpx;
		line-height: 88rpx;
		border-radius: 44rpx;
		text-align: center;
		font-size: $hx-fs-h3;
		color: #fff;
		background: linear-gradient(90deg, $hx-nav-start, $hx-nav-end);

		&.off {
			opacity: .6;
		}
	}

	.bf-withdraw {
		margin-top: 24rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}
</style>
