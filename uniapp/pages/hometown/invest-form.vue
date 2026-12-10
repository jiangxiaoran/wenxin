<template>
	<view class="hx-page">
		<hx-nav :title="meta ? meta.title : '招商对接'" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !meta">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="meta">
				<view class="if-tip">{{ tip }}</view>

				<view class="hx-card if-project" v-if="meta.project">
					<text class="if-p-label">{{ type === 'BULK_PURCHASE' ? '询价产品' : '对接项目' }}</text>
					<text class="if-p-title">{{ meta.project.title }}</text>
				</view>

				<view class="hx-card">
					<view class="if-row" v-if="type !== 'DECORATION'">
						<text class="if-label">公司名称<text class="if-req" v-if="companyRequired">*</text></text>
						<input class="if-input" v-model="f.company" maxlength="100" :placeholder="companyRequired ? '公司或机构全称' : '个人可不填'" />
					</view>
					<view class="if-row">
						<text class="if-label">联系人<text class="if-req">*</text></text>
						<input class="if-input" v-model="f.contact_name" maxlength="30" placeholder="您的称呼" />
					</view>
					<view class="if-row">
						<text class="if-label">手机号<text class="if-req">*</text></text>
						<input class="if-input" v-model="f.mobile" type="number" maxlength="11" :placeholder="type === 'DECORATION' ? '用于约量房时间' : '招商人员会通过此号码联系您'" />
					</view>

					<block v-if="type === 'BULK_PURCHASE'">
						<view class="if-row">
							<text class="if-label">采购量<text class="if-req">*</text></text>
							<input class="if-input" v-model="f.quantity" maxlength="30" :placeholder="'如 5000' + (meta.bulk_unit || '') + '，或每周 1 吨'" />
						</view>
						<view class="if-row">
							<text class="if-label">交付时间</text>
							<input class="if-input" v-model="f.deliver" maxlength="30" placeholder="如 12月下旬、长期供货" />
						</view>
					</block>

					<block v-if="type === 'DECORATION'">
						<view class="if-row">
							<text class="if-label">装修类型</text>
							<picker class="if-input if-pick" :range="meta.house_types" @change="pickHouse">
								<text>{{ f.house_type }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">房屋面积<text class="if-req">*</text></text>
							<input class="if-input" v-model="f.area" type="number" maxlength="4" placeholder="建筑面积，单位㎡" />
						</view>
						<view class="if-row" v-if="meta.packages.length">
							<text class="if-label">意向套餐</text>
							<picker class="if-input if-pick" :range="pkgRange" @change="pickPkg">
								<text :class="{ ph: !f.package }">{{ f.package || '还没想好' }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">房屋地址<text class="if-req">*</text></text>
							<input class="if-input" v-model="f.address" maxlength="100" placeholder="村/小区、门牌号" />
						</view>
						<view class="if-row">
							<text class="if-label">量房日期</text>
							<picker class="if-input if-pick" mode="date" :start="today" @change="pickDate">
								<text :class="{ ph: !f.visit_date }">{{ f.visit_date || '选填，平台电话确认' }}</text>
							</picker>
						</view>
					</block>

					<block v-if="type === 'VISIT'">
						<view class="if-row">
							<text class="if-label">意向产业</text>
							<picker class="if-input if-pick" :range="industryRange" @change="pickIndustry">
								<text :class="{ ph: !f.industry }">{{ f.industry || '请选择' }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">考察日期<text class="if-req">*</text></text>
							<picker class="if-input if-pick" mode="date" :start="today" @change="pickDate">
								<text :class="{ ph: !f.visit_date }">{{ f.visit_date || '请选择' }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">考察人数<text class="if-req">*</text></text>
							<input class="if-input" v-model="f.people" type="number" maxlength="3" placeholder="人数" />
						</view>
					</block>

					<block v-if="type === 'INTENT'">
						<view class="if-row">
							<text class="if-label">投资额</text>
							<picker class="if-input if-pick" :range="meta.invest_ranges" @change="pickRange">
								<text :class="{ ph: !f.invest_range }">{{ f.invest_range || '请选择区间' }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">意向产业</text>
							<picker class="if-input if-pick" :range="industryRange" @change="pickIndustry">
								<text :class="{ ph: !f.industry }">{{ f.industry || '请选择' }}</text>
							</picker>
						</view>
						<view class="if-row">
							<text class="if-label">用地需求</text>
							<input class="if-input" v-model="f.land_need" maxlength="50" placeholder="如 工业用地 30 亩" />
						</view>
						<view class="if-row" v-if="meta.regions.length">
							<text class="if-label">意向镇村</text>
							<picker class="if-input if-pick" :range="regionNames" @change="pickRegion">
								<text>{{ regionNames[regionIdx] }}</text>
							</picker>
						</view>
					</block>

					<view class="if-row col">
						<text class="if-label">{{ type === 'PROJECT_MSG' ? '留言内容' : '补充说明' }}<text class="if-req" v-if="type === 'PROJECT_MSG'">*</text></text>
						<textarea class="if-textarea" v-model="f.remark" maxlength="500" :placeholder="type === 'PROJECT_MSG' ? '想了解的情况、合作方式等' : '选填'" />
					</view>
				</view>

				<view class="if-submit" :class="{ off: submitting }" @click="submit">{{ submitting ? '提交中…' : '提交' }}</view>
				<view class="if-privacy">您填写的信息仅用于{{ type === 'BULK_PURCHASE' ? '采购对接' : (type === 'DECORATION' ? '量房和装修服务' : '招商对接') }}，不会公开。</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, toast } from '@/common/hometown.js'

	const TIPS = {
		VISIT: '留下考察时间和人数，招商人员会联系您确认行程。',
		INTENT: '说说您的投资方向和用地需求，我们帮您匹配合适的项目和载体。',
		PROJECT_MSG: '留言会直接送到项目所在地的招商人员。',
		BULK_PURCHASE: '说明采购量和交付时间，村里和平台运营会联系您单独报价。',
		DECORATION: '免费上门量房，量房后出报价；报价发到「我的 → 上门服务订单」，确认后在线一次性支付，由平台合作装修公司施工。'
	}

	/** 招商表单：预约考察 / 对接意向 / 项目留言对接（提交后进后台线索池） */
	export default {
		data() {
			return {
				type: 'INTENT', regionId: 0, refId: 0, meta: null, error: '', submitting: false, regionIdx: 0,
				f: { company: '', contact_name: '', mobile: '', quantity: '', deliver: '', house_type: '新房装修', area: '', package: '', address: '', industry: '', visit_date: '', people: '', invest_range: '', land_need: '', remark: '' }
			}
		},
		computed: {
			companyRequired() {
				return this.type === 'VISIT' || this.type === 'INTENT'
			},
			tip() {
				return TIPS[this.type] || ''
			},
			today() {
				const d = new Date()
				const p = n => (n < 10 ? '0' : '') + n
				return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate())
			},
			pkgRange() {
				return this.meta ? ['还没想好'].concat(this.meta.packages) : []
			},
			industryRange() {
				return this.meta ? this.meta.industries.concat(['其他']) : []
			},
			regionNames() {
				return this.meta ? this.meta.regions.map(r => r.name) : []
			}
		},
		onLoad(e) {
			this.type = (e && e.type) || 'INTENT'
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.refId = parseInt((e && e.ref_id) || 0) || 0
			if (e && e.package) this.f.package = decodeURIComponent(e.package)
			if (needLogin(this)) this.load()
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Invest&met=form', { type: this.type, region_id: this.regionId, ref_id: this.refId }).then(d => {
					this.meta = d
					if (!this.f.mobile && d.mobile) this.f.mobile = d.mobile
					const i = d.regions.findIndex(r => r.id === this.regionId)
					this.regionIdx = i > -1 ? i : 0
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			pickIndustry(e) {
				this.f.industry = this.industryRange[e.detail.value]
			},
			pickDate(e) {
				this.f.visit_date = e.detail.value
			},
			pickHouse(e) {
				this.f.house_type = this.meta.house_types[e.detail.value]
			},
			pickPkg(e) {
				const v = parseInt(e.detail.value)
				this.f.package = v > 0 ? this.pkgRange[v] : ''
			},
			pickRange(e) {
				this.f.invest_range = this.meta.invest_ranges[e.detail.value]
			},
			pickRegion(e) {
				this.regionIdx = parseInt(e.detail.value)
			},
			submit() {
				if (this.submitting) return
				const f = this.f
				if (this.companyRequired && !f.company.trim()) return toast('请填写公司名称')
				if (!f.contact_name.trim()) return toast('请填写联系人')
				if (!/^1[3-9]\d{9}$/.test(f.mobile)) return toast('请填写正确的手机号')
				if (this.type === 'VISIT') {
					if (!f.visit_date) return toast('请选择考察日期')
					if (!(parseInt(f.people) > 0)) return toast('请填写考察人数')
				}
				if (this.type === 'PROJECT_MSG' && !f.remark.trim()) return toast('请填写留言内容')
				if (this.type === 'BULK_PURCHASE' && !f.quantity.trim()) return toast('请填写采购量')
				if (this.type === 'DECORATION') {
					const a = parseInt(f.area)
					if (!(a >= 5 && a <= 2000)) return toast('请填写房屋面积（5–2000㎡）')
					if (f.address.trim().length < 4) return toast('请填写房屋地址')
				}
				const region = this.meta.regions[this.regionIdx]
				this.submitting = true
				hxPost('Invest&met=submit', Object.assign({}, f, {
					type: this.type, ref_id: this.refId,
					region_id: this.type === 'INTENT' && region ? region.id : this.regionId
				})).then(r => {
					uni.showModal({
						title: '已提交', content: (r && r.msg) || '已提交，我们会尽快与您联系', showCancel: false, confirmColor: '#2F7436',
						success: () => uni.navigateBack()
					})
				}).catch(err => toast((err && err.msg) || '提交失败')).finally(() => {
					this.submitting = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.if-tip {
		padding-top: 8rpx;
		margin-bottom: 20rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.if-p-label {
		display: block;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.if-p-title {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.if-row {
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

	.if-label {
		width: 160rpx;
		flex-shrink: 0;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.col .if-label {
		margin-bottom: 14rpx;
	}

	.if-req {
		margin-left: 4rpx;
		color: $hx-orange;
	}

	.if-input {
		flex: 1;
		min-width: 0;
		height: 72rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.if-pick {
		display: flex;
		align-items: center;
		line-height: 72rpx;

		.ph {
			color: #A0A4A0;
		}
	}

	.if-textarea {
		width: 100%;
		height: 200rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.if-submit {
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

	.if-privacy {
		margin-top: 16rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
