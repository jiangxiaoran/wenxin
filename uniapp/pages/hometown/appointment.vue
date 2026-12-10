<template>
	<view class="hx-page">
		<hx-nav :title="bizType === 'AFFAIR' ? '预约办事' : '预约面谈'" />
		<view class="hx-body">
			<view class="ap-tip">选择时间后提交，村干部确认后会通知您，请按时到村委会。</view>

			<view class="hx-card" v-if="days.length">
				<scroll-view scroll-x class="ap-days" :show-scrollbar="false">
					<view v-for="(d, i) in days" :key="d.date" class="ap-day" :class="{ on: i === dayIndex }" @click="pickDay(i)">
						<text class="ap-day-week">{{ d.week }}</text>
						<text class="ap-day-date">{{ d.label }}</text>
					</view>
				</scroll-view>
				<view class="ap-slots">
					<view v-for="s in days[dayIndex].slots" :key="s.id" class="ap-slot" :class="{ on: slotId === s.id, off: s.left <= 0 || s.mine }" @click="pickSlot(s)">
						<text class="ap-slot-time">{{ s.time }}</text>
						<text class="ap-slot-left">{{ s.mine ? '已预约' : (s.left > 0 ? '剩 ' + s.left + ' 个' : '已约满') }}</text>
					</view>
				</view>
			</view>
			<view class="hx-card hx-empty" v-else-if="!loading">{{ error || '近两周暂无可预约时段，可先在线留言或电话联系' }}</view>

			<view class="hx-card" v-if="days.length">
				<view class="ap-row">
					<text class="ap-label">联系人</text>
					<input class="ap-input" v-model="name" maxlength="30" placeholder="您的称呼" />
				</view>
				<view class="ap-row">
					<text class="ap-label">联系电话</text>
					<input class="ap-input" v-model="mobile" type="number" maxlength="11" placeholder="默认用绑定手机号" />
				</view>
				<view class="ap-row col">
					<text class="ap-label">事由</text>
					<textarea class="ap-textarea" v-model="subject" maxlength="200" placeholder="简单写一下想谈的事" />
				</view>
			</view>

			<view v-if="days.length" class="ap-submit" :class="{ off: submitting || !slotId }" @click="submit">{{ submitting ? '提交中…' : '提交预约' }}</view>
			<view class="ap-mine" @click="goMine">查看我的预约</view>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, askBindMobile, openPage, toast, hxLoadTemplates, hxSubscribe } from '@/common/hometown.js'

	export default {
		data() {
			return { regionId: 0, bizType: 'TALK', days: [], dayIndex: 0, slotId: 0, name: '', mobile: '', subject: '', loading: false, submitting: false, error: '' }
		},
		onLoad(e) {
			hxLoadTemplates()
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			this.bizType = (e && e.type) === 'AFFAIR' ? 'AFFAIR' : 'TALK'
			if (this.bizType === 'AFFAIR') uni.setNavigationBarTitle({ title: '预约办事' })
			const info = this.$state.userInfo || {}
			this.name = info.user_nickname && !/^\d+$/.test(info.user_nickname) ? info.user_nickname : ''
			this.load()
		},
		methods: {
			load() {
				this.loading = true
				this.error = ''
				return hxGet('Appointment&met=slots', { region_id: this.regionId, biz_type: this.bizType }).then(d => {
					this.days = d.days || []
					this.dayIndex = 0
					this.slotId = 0
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			pickDay(i) {
				this.dayIndex = i
				this.slotId = 0
			},
			pickSlot(s) {
				if (s.mine) return toast('您已预约这个时段')
				if (s.left <= 0) return toast('该时段已约满')
				this.slotId = s.id
			},
			submit() {
				if (this.submitting || !needLogin(this)) return
				if (!this.slotId) return toast('请选择时段')
				if (!this.name.trim()) return toast('请填写联系人')
				if (this.mobile && !/^1\d{10}$/.test(this.mobile)) return toast('联系电话格式不正确')
				if (this.subject.trim().length < 2) return toast('请简单写一下事由')
				this.submitting = true
				hxSubscribe(['APPOINTMENT']).then(() => hxPost('Appointment&met=book', { slot_id: this.slotId, contact_name: this.name, contact_mobile: this.mobile, subject: this.subject })).then(() => {
					uni.showModal({
						title: '预约成功',
						content: '村干部确认后会通知您，可在「我的预约」查看或取消。',
						showCancel: false,
						success: () => uni.redirectTo({ url: '/pages/hometown/messages?mode=mine&tab=appt' })
					})
				}).catch(err => {
					if (err && err.code === 'MOBILE_REQUIRED') return askBindMobile()
					toast(err && err.msg)
					if (err && /^SLOT_/.test(err.code || '')) this.load()
				}).finally(() => {
					this.submitting = false
				})
			},
			goMine() {
				if (needLogin(this)) openPage('/pages/hometown/messages?mode=mine&tab=appt')
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.ap-tip {
		margin: 4rpx 4rpx 20rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.ap-days {
		white-space: nowrap;
		margin-bottom: 20rpx;
	}

	.ap-day {
		display: inline-flex;
		flex-direction: column;
		align-items: center;
		width: 130rpx;
		padding: 14rpx 0;
		margin-right: 14rpx;
		border-radius: 14rpx;
		background: #F4F5F2;

		&.on {
			background: $hx-green-tag-bg;

			text {
				color: $hx-green-dark;
				font-weight: bold;
			}
		}
	}

	.ap-day-week {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.ap-day-date {
		margin-top: 4rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.ap-slots {
		display: flex;
		flex-wrap: wrap;
	}

	.ap-slot {
		width: 48%;
		margin: 0 4% 18rpx 0;
		padding: 18rpx 0;
		border-radius: 14rpx;
		border: 2rpx solid #E1E4DE;
		display: flex;
		flex-direction: column;
		align-items: center;
		box-sizing: border-box;

		&:nth-child(2n) {
			margin-right: 0;
		}

		&.on {
			border-color: $mainColor;
			background: #F1F8F1;
		}

		&.off {
			opacity: .45;
		}
	}

	.ap-slot-time {
		font-size: $hx-fs-h3;
		color: $hx-text-1;
	}

	.ap-slot-left {
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.ap-row {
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

	.ap-label {
		width: 150rpx;
		flex-shrink: 0;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.col .ap-label {
		margin-bottom: 14rpx;
	}

	.ap-input {
		flex: 1;
		height: 72rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.ap-textarea {
		width: 100%;
		height: 180rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.ap-submit {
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

	.ap-mine {
		margin: 28rpx 0;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}
</style>
