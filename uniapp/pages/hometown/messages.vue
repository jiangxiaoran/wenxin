<template>
	<view class="hx-page">
		<hx-nav :title="mode === 'public' ? '留言办理公示' : '我的留言与预约'" />
		<view class="hx-body">
			<view class="ms-tabs" v-if="mode === 'mine'">
				<text class="ms-tab" :class="{ on: tab === 'msg' }" @click="switchTab('msg')">我的留言</text>
				<text class="ms-tab" :class="{ on: tab === 'appt' }" @click="switchTab('appt')">我的预约</text>
			</view>

			<block v-if="tab === 'msg'">
				<view class="hx-card ms-item" v-for="m in items" :key="m.id" @click="goDetail(m.id)">
					<view class="ms-head">
						<text class="ms-tag" v-if="m.channel_name">{{ m.channel_name }}</text>
						<text class="ms-tag gray" v-if="m.category_name && m.channel !== 'REPORT'">{{ m.category_name }}</text>
						<text class="ms-title">{{ m.title }}</text>
						<text class="ms-status" :class="'st-' + m.status">{{ m.status_name }}</text>
					</view>
					<text class="ms-content">{{ m.content }}</text>
					<view class="ms-reply" v-if="m.reply">
						<text class="ms-reply-label">办理回复：</text>{{ m.reply }}
					</view>
					<view class="ms-foot">
						<text>{{ m.region_name || '' }} {{ (m.created_at || m.date || '').slice(0, 10) }}</text>
						<text class="ms-rate" v-if="m.can_rate">去评价 ›</text>
						<text v-else-if="m.rating_name">评价：{{ m.rating_name }}</text>
					</view>
				</view>
			</block>

			<block v-else>
				<view class="hx-card ms-item" v-for="a in appts" :key="a.id">
					<view class="ms-head">
						<text class="ms-tag">{{ a.type_name }}</text>
						<text class="ms-title">{{ a.when }}</text>
						<text class="ms-status" :class="'st-' + a.status">{{ a.status_name }}</text>
					</view>
					<text class="ms-content">{{ a.region_name }} · {{ a.subject }}</text>
					<view class="ms-reply" v-if="a.admin_note"><text class="ms-reply-label">备注：</text>{{ a.admin_note }}</view>
					<view class="ms-foot" v-if="a.can_cancel">
						<text></text>
						<text class="ms-cancel" @click.stop="cancel(a)">取消预约</text>
					</view>
				</view>
			</block>

			<view class="hx-empty" v-if="!loading && !(tab === 'msg' ? items.length : appts.length)">{{ error || (tab === 'msg' ? '还没有留言' : '还没有预约') }}</view>
			<view class="ms-more" v-if="tab === 'msg' && items.length && page < total">{{ loading ? '加载中…' : '上拉加载更多' }}</view>
		</view>
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, openPage, toast } from '@/common/hometown.js'

	/** 留言办理公示（mode=public&region_id=）/ 我的留言与预约（mode=mine&tab=msg|appt） */
	export default {
		data() {
			return { mode: 'mine', tab: 'msg', regionId: 0, items: [], appts: [], page: 0, total: 0, loading: false, error: '' }
		},
		onLoad(e) {
			e = e || {}
			this.mode = e.mode === 'public' ? 'public' : 'mine'
			this.regionId = parseInt(e.region_id || 0) || 0
			this.tab = this.mode === 'mine' && e.tab === 'appt' ? 'appt' : 'msg'
			if (this.mode === 'mine' && !needLogin(this)) return
			this.reload()
		},
		onShow() {
			if (this.page > 0 || this.appts.length) this.reload()
		},
		onPullDownRefresh() {
			this.reload().finally(() => uni.stopPullDownRefresh())
		},
		onReachBottom() {
			if (this.tab === 'msg' && this.page < this.total && !this.loading) this.loadMsg(this.page + 1)
		},
		methods: {
			switchTab(t) {
				this.tab = t
				this.reload()
			},
			reload() {
				this.error = ''
				return this.tab === 'appt' ? this.loadAppt() : this.loadMsg(1)
			},
			loadMsg(page) {
				this.loading = true
				const api = this.mode === 'public' ? 'Message&met=publicList' : 'Message&met=myList'
				return hxGet(api, { region_id: this.regionId, page, rows: 20 }).then(d => {
					this.items = page === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.total = d.total
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			loadAppt() {
				this.loading = true
				return hxGet('Appointment&met=myList').then(d => {
					this.appts = d.items || []
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			goDetail(id) {
				openPage('/pages/hometown/message-detail?id=' + id)
			},
			cancel(a) {
				uni.showModal({
					title: '取消预约',
					content: '确定取消 ' + a.when + ' 的预约吗？',
					success: r => {
						if (!r.confirm) return
						hxPost('Appointment&met=cancel', { id: a.id }).then(() => {
							toast('已取消')
							this.loadAppt()
						}).catch(e => toast(e && e.msg))
					}
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.ms-tabs {
		display: flex;
		margin-bottom: 20rpx;
		padding: 8rpx;
		border-radius: 40rpx;
		background: rgba(255, 255, 255, .7);
	}

	.ms-tab {
		flex: 1;
		text-align: center;
		height: 68rpx;
		line-height: 68rpx;
		border-radius: 34rpx;
		font-size: $hx-fs-body;
		color: $hx-text-2;

		&.on {
			background: $mainColor;
			color: #fff;
			font-weight: bold;
		}
	}

	.ms-head {
		display: flex;
		align-items: center;
	}

	.ms-tag {
		flex-shrink: 0;
		margin-right: 10rpx;
		padding: 0 12rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;

		&.gray {
			background: #EFEFEC;
			color: $hx-text-2;
		}
	}

	.ms-title {
		flex: 1;
		min-width: 0;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-text-1;
		overflow: hidden;
		white-space: nowrap;
		text-overflow: ellipsis;
	}

	.ms-status {
		flex-shrink: 0;
		margin-left: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-orange;

		&.st-PROCESSING, &.st-CONFIRMED { color: $hx-blue; }
		&.st-DONE { color: $hx-green-dark; }
		&.st-CLOSED, &.st-CANCELLED, &.st-NO_SHOW { color: $hx-text-3; }
	}

	.ms-content {
		display: block;
		margin-top: 12rpx;
		font-size: $hx-fs-body;
		color: $hx-text-2;
		line-height: 1.6;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	.ms-reply {
		margin-top: 12rpx;
		padding: 16rpx 20rpx;
		border-radius: 12rpx;
		background: #EEF3EC;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.ms-reply-label {
		color: $hx-green-text;
	}

	.ms-foot {
		margin-top: 14rpx;
		display: flex;
		justify-content: space-between;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.ms-rate, .ms-cancel {
		color: $hx-green-text;
		font-size: $hx-fs-body;
	}

	.ms-cancel {
		color: $hx-red;
	}

	.ms-more {
		padding: 20rpx 0 40rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
