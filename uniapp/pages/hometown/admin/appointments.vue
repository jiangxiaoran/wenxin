<template>
	<view class="hx-page">
		<hx-nav title="预约面谈" />
		<view class="hx-body">
			<view class="mg-tabs">
				<text class="mg-tab" :class="{ on: tab === 'todo' }" @click="switchTab('todo')">待接待</text>
				<text class="mg-tab" :class="{ on: tab === 'done' }" @click="switchTab('done')">历史</text>
			</view>

			<view class="mg-item" v-for="a in items" :key="a.id">
				<view class="mg-row">
					<text class="mg-title">{{ a.slot_text }}</text>
					<text class="mg-status" :class="{ warn: a.status === 'BOOKED', gray: a.status === 'CANCELLED' || a.status === 'NO_SHOW' }">{{ a.status_name }}</text>
				</view>
				<text class="mg-meta">{{ a.region_name }} · {{ a.biz_name }}</text>
				<text class="mg-text">事由：{{ a.subject }}</text>
				<text class="mg-text">
					联系人：{{ a.contact_name }}
					<text class="ap-call" v-if="a.contact_mobile" @click="call(a)">{{ a.contact_mobile }}</text>
				</text>
				<text class="mg-meta" v-if="a.admin_note">备注：{{ a.admin_note }}</text>
				<view class="mg-btns" v-if="a.actions.confirm || a.actions.done || a.actions.noshow || a.actions.cancel">
					<text class="mg-btn danger" v-if="a.actions.cancel" @click="act(a, 'cancel')">取消</text>
					<text class="mg-btn" v-if="a.actions.noshow" @click="act(a, 'noshow')">未到</text>
					<text class="mg-btn" v-if="a.actions.done" @click="act(a, 'done')">已接待</text>
					<text class="mg-btn main" v-if="a.actions.confirm" @click="act(a, 'confirm')">确认</text>
				</view>
			</view>

			<view class="hx-empty" v-if="loaded && !items.length">{{ tab === 'todo' ? '没有待接待的预约' : '暂无记录' }}</view>
			<view class="mg-more" v-if="hasMore" @click="load(page + 1)">加载更多</view>
			<view class="hx-state" v-if="error">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load(1)">重新加载</text>
			</view>
		</view>
	</view>
</template>

<script>
	import { needLogin } from '@/common/hometown.js'
	import { mgrGet, mgrAct, askText, confirmDo, noAccess } from './admin.js'

	export default {
		data() {
			return { regionId: 0, tab: 'todo', items: [], page: 1, hasMore: false, loaded: false, error: '' }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			if (needLogin(this)) this.load(1)
		},
		onPullDownRefresh() {
			this.load(1)
		},
		onReachBottom() {
			if (this.hasMore) this.load(this.page + 1)
		},
		methods: {
			switchTab(t) {
				if (this.tab === t) return
				this.tab = t
				this.items = []
				this.load(1)
			},
			load(p) {
				this.error = ''
				mgrGet('appointments', { region_id: this.regionId, tab: this.tab, page: p }).then(d => {
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.hasMore = d.has_more
					this.loaded = true
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => uni.stopPullDownRefresh())
			},
			act(a, key) {
				let p
				if (key === 'cancel') p = askText('取消预约', '取消原因（会通知预约人）', true)
				else if (key === 'confirm') p = askText('确认预约', '给预约人的提醒（可不填，如带上土地证）', false)
				else p = confirmDo(key === 'done' ? '标记为已接待？' : '标记为未到？').then(() => '')
				p.then(remark => mgrAct('appointment', a.id, key, remark)).then(() => this.load(1)).catch(() => {})
			},
			call(a) {
				uni.makePhoneCall({ phoneNumber: a.contact_mobile })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.ap-call {
		margin-left: 12rpx;
		color: $hx-blue;
	}
</style>
