<template>
	<view class="hx-page">
		<hx-nav title="村民认证" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !loaded">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="loaded">
				<!-- 已有认证 / 审核中 -->
				<view class="hx-card rs-status" v-if="active">
					<view class="rs-badge" :class="active.status">
						<uni-icons :type="active.status === 'APPROVED' ? 'checkbox-filled' : 'info-filled'" size="22" color="#fff" />
						<text>{{ active.status === 'APPROVED' ? '已认证本村村民' : '认证审核中' }}</text>
					</view>
					<view class="rs-line"><text class="rs-k">村庄</text><text class="rs-v">{{ active.region_name }}</text></view>
					<view class="rs-line"><text class="rs-k">姓名</text><text class="rs-v">{{ active.real_name }}</text></view>
					<view class="rs-line"><text class="rs-k">身份证</text><text class="rs-v">**************{{ active.id_card_tail }}</text></view>
					<view class="rs-line" v-if="active.household_no"><text class="rs-k">户号/门牌</text><text class="rs-v">{{ active.household_no }}{{ active.is_household_head ? '（户主）' : '' }}</text></view>
					<view class="rs-line"><text class="rs-k">{{ active.status === 'APPROVED' ? '认证时间' : '提交时间' }}</text><text class="rs-v">{{ active.time }}</text></view>
					<text class="rs-tip" v-if="active.status === 'PENDING'">村委会核对后会通过站内信通知您。</text>
					<text class="rs-tip" v-else>认证村民发表的协商意见会显示「本村村民」标识，议题投票会单独统计本村村民的参与情况。</text>
					<view class="rs-revoke" @click="revoke">{{ active.status === 'APPROVED' ? '撤销认证' : '撤回申请' }}</view>
				</view>

				<!-- 申请表 -->
				<block v-else>
					<view class="hx-card" v-if="!enabled">
						<text class="rs-tip">村民认证暂未开放，敬请期待。</text>
					</view>
					<block v-else>
						<view class="rs-last" v-if="last && last.status === 'REJECTED'">上次申请未通过：{{ last.remark }}</view>
						<view class="hx-card">
							<view class="rs-row">
								<text class="rs-label">认证村庄</text>
								<text class="rs-region">{{ regionName || '请从本村首页进入申请' }}</text>
							</view>
							<view class="rs-row">
								<text class="rs-label">真实姓名</text>
								<input class="rs-input" v-model="form.real_name" maxlength="15" placeholder="与身份证一致" />
							</view>
							<view class="rs-row">
								<text class="rs-label">身份证号</text>
								<input class="rs-input" v-model="form.id_card" type="idcard" maxlength="18" placeholder="18 位身份证号" />
							</view>
							<view class="rs-row">
								<text class="rs-label">户号/门牌（选填）</text>
								<input class="rs-input" v-model="form.household_no" maxlength="30" placeholder="如：3 组 12 号" />
							</view>
							<view class="rs-row rs-inline">
								<text class="rs-label">我是户主</text>
								<switch :checked="form.is_household_head" color="#2F8A43" style="transform: scale(.8)" @change="form.is_household_head = $event.detail.value" />
							</view>
							<view class="rs-row">
								<text class="rs-label">手机号</text>
								<text class="rs-region">{{ mobile || '未绑定（提交前需绑定）' }}</text>
							</view>
						</view>
						<view class="rs-notice">
							<uni-icons type="locked-filled" size="16" color="#2B6E37" />
							<text>{{ notice }}</text>
						</view>
						<view class="rs-submit" :class="{ off: submitting || !regionId }" @click="submit">{{ submitting ? '提交中…' : '提交认证' }}</view>
					</block>
				</block>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, askBindMobile, toast, hxLoadTemplates, hxSubscribe } from '@/common/hometown.js'

	/** 村民认证：申请、查看状态、撤销（身份证号只存摘要和后 4 位） */
	export default {
		data() {
			return {
				regionId: 0, regionName: '', loaded: false, error: '', enabled: true, active: null, last: null,
				mobile: '', notice: '', submitting: false,
				form: { real_name: '', id_card: '', household_no: '', is_household_head: false }
			}
		},
		onLoad(e) {
			hxLoadTemplates()
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.regionName = e.name ? decodeURIComponent(e.name) : ''
			if (needLogin(this)) this.load()
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Resident&met=status').then(d => {
					this.active = d.active
					this.last = (d.items || [])[0] || null
					this.mobile = d.mobile
					this.notice = d.notice
					this.enabled = d.enabled
					this.loaded = true
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			submit() {
				if (this.submitting || !this.regionId) return
				const f = this.form
				if (!/^[一-龥·]{2,15}$/.test(f.real_name.trim())) return toast('请填写真实姓名')
				if (!/^\d{17}[\dXx]$/.test(f.id_card.trim())) return toast('请填写 18 位身份证号')
				this.submitting = true
				hxSubscribe(['RESIDENT']).then(() => hxPost('Resident&met=apply', {
					region_id: this.regionId, real_name: f.real_name.trim(), id_card: f.id_card.trim(),
					household_no: f.household_no, is_household_head: f.is_household_head ? 1 : 0
				})).then(() => {
					this.form.id_card = ''
					toast('已提交，等待村委审核')
					return this.load()
				}).catch(err => {
					if (err && err.code === 'MOBILE_REQUIRED') return askBindMobile()
					toast(err && err.msg)
				}).finally(() => {
					this.submitting = false
				})
			},
			revoke() {
				const a = this.active
				uni.showModal({
					title: a.status === 'APPROVED' ? '撤销认证' : '撤回申请',
					content: '撤销后将清除您的姓名、身份证等认证信息，需要时可以重新申请。',
					success: r => {
						if (!r.confirm) return
						hxPost('Resident&met=revoke', { id: a.id }).then(() => {
							toast('已撤销')
							this.load()
						}).catch(err => toast(err && err.msg))
					}
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.rs-badge {
		display: flex;
		align-items: center;
		justify-content: center;
		height: 88rpx;
		margin-bottom: 20rpx;
		border-radius: 14rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: #fff;
		background: #2F8A43;

		&.PENDING {
			background: $hx-orange;
		}

		text {
			margin-left: 10rpx;
		}
	}

	.rs-line {
		display: flex;
		padding: 14rpx 0;
		font-size: $hx-fs-body;
	}

	.rs-k {
		width: 180rpx;
		color: $hx-text-2;
	}

	.rs-v {
		flex: 1;
		color: $hx-text-1;
	}

	.rs-tip {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;
	}

	.rs-revoke {
		margin-top: 30rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-text-3;
	}

	.rs-last {
		margin-bottom: 20rpx;
		padding: 18rpx 24rpx;
		border-radius: 12rpx;
		font-size: $hx-fs-body;
		color: $hx-orange;
		background: #FBEBDD;
	}

	.rs-row {
		display: flex;
		flex-direction: column;
		padding: 16rpx 0;
	}

	.rs-inline {
		flex-direction: row;
		align-items: center;
		justify-content: space-between;
	}

	.rs-label {
		margin-bottom: 12rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.rs-inline .rs-label {
		margin-bottom: 0;
	}

	.rs-region {
		font-size: $hx-fs-body;
		color: $hx-text-2;
	}

	.rs-input {
		height: 76rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.rs-notice {
		display: flex;
		align-items: flex-start;
		margin: 4rpx 6rpx 24rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;

		text {
			margin-left: 8rpx;
		}
	}

	.rs-submit {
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
</style>
