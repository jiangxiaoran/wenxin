<template>
	<view class="hx-page">
		<hx-nav title="留言办理" />
		<view class="hx-body">
			<view class="mg-tabs">
				<text class="mg-tab" :class="{ on: tab === 'todo' }" @click="switchTab('todo')">待办</text>
				<text class="mg-tab" :class="{ on: tab === 'done' }" @click="switchTab('done')">已办结/关闭</text>
			</view>

			<view class="mg-item" v-for="m in items" :key="m.id" @click="open(m)">
				<view class="mg-row">
					<text class="mg-title">{{ m.title }}</text>
					<text class="mg-status" :class="{ warn: m.status === 'SUBMITTED', gray: m.status === 'CLOSED' }">{{ m.status_name }}</text>
				</view>
				<text class="mg-meta">
					{{ m.region_name }} · {{ m.channel_name }} · {{ m.created_at }}{{ m.level_text ? ' · ' + m.level_text : '' }}
				</text>
				<view v-if="m.overdue || m.urged">
					<text class="mg-badge" v-if="m.overdue">超期未受理</text>
					<text class="mg-badge" v-if="m.urged">已督办</text>
				</view>
			</view>

			<view class="hx-empty" v-if="loaded && !items.length">{{ tab === 'todo' ? '没有待办留言' : '暂无记录' }}</view>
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
	import { mgrGet, noAccess } from './admin.js'

	export default {
		data() {
			return { regionId: 0, tab: 'todo', items: [], page: 1, hasMore: false, loaded: false, error: '' }
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			if (e && e.tab === 'done') this.tab = 'done'
		},
		onShow() {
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
				mgrGet('messages', { region_id: this.regionId, tab: this.tab, page: p }).then(d => {
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.hasMore = d.has_more
					this.loaded = true
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => uni.stopPullDownRefresh())
			},
			open(m) {
				uni.navigateTo({ url: '/pages/hometown/admin/message?id=' + m.id })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';
</style>
