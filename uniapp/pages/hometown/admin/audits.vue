<template>
	<view class="hx-page">
		<hx-nav title="审核" />
		<view class="hx-body">
			<view class="mg-tabs">
				<text class="mg-tab" :class="{ on: tab === 'topic' }" @click="switchTab('topic')">村民提议</text>
				<text class="mg-tab" :class="{ on: tab === 'resident' }" @click="switchTab('resident')">认证申请</text>
				<text class="mg-tab" :class="{ on: tab === 'approved' }" @click="switchTab('approved')">已认证村民</text>
			</view>

			<block v-if="tab === 'topic'">
				<view class="mg-item" v-for="t in items" :key="t.id">
					<view class="mg-row">
						<text class="mg-title">{{ t.title }}</text>
						<text class="mg-status warn">待审核</text>
					</view>
					<text class="mg-meta">{{ t.region_name }} · {{ t.proposer }} · {{ t.created_at }}</text>
					<text class="mg-text">{{ t.content }}</text>
					<view class="au-imgs" v-if="t.images.length">
						<image class="au-img" v-for="(u, i) in t.images" :key="i" :src="u" mode="aspectFill" @click="preview(t.images, i)" />
					</view>
					<view class="mg-btns" v-if="t.can_audit">
						<text class="mg-btn danger" @click="act('topic', t, 'reject')">不予立项</text>
						<text class="mg-btn main" @click="act('topic', t, 'approve')">通过并发布</text>
					</view>
					<text class="mg-meta" v-else>村委发起的议题由镇街审核</text>
				</view>
			</block>

			<block v-else>
				<view class="mg-item" v-for="r in items" :key="r.id">
					<view class="mg-row">
						<text class="mg-title">{{ r.real_name }}{{ r.is_household_head ? '（户主）' : '' }}</text>
						<text class="mg-status" :class="{ warn: tab === 'resident' }">{{ tab === 'resident' ? '待审核' : '已认证' }}</text>
					</view>
					<text class="mg-meta">{{ r.region_name }} · 申请于 {{ r.created_at }}</text>
					<text class="mg-text">
						身份证{{ r.id_card_text }}{{ r.household_no ? ' · 户号 ' + r.household_no : '' }}
					</text>
					<text class="mg-text">
						手机 <text class="au-call" @click="call(r.mobile)">{{ r.mobile }}</text>
					</text>
					<view class="mg-btns" v-if="tab === 'resident'">
						<text class="mg-btn danger" @click="act('resident', r, 'reject')">驳回</text>
						<text class="mg-btn main" @click="act('resident', r, 'approve')">确认是本村村民</text>
					</view>
				</view>
				<view class="au-tip" v-if="tab === 'resident' && items.length">请对照村里花名册或户籍信息核实后再通过。</view>
			</block>

			<view class="hx-empty" v-if="loaded && !items.length">{{ emptyText }}</view>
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
			return { regionId: 0, tab: 'topic', items: [], page: 1, hasMore: false, loaded: false, error: '' }
		},
		computed: {
			emptyText() {
				return { topic: '没有待审核的提议', resident: '没有待审核的认证申请', approved: '还没有认证村民' }[this.tab]
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			if (['topic', 'resident', 'approved'].indexOf(e.tab) >= 0) this.tab = e.tab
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
				this.loaded = false
				this.load(1)
			},
			load(p) {
				this.error = ''
				const tab = this.tab
				const req = tab === 'topic'
					? mgrGet('topics', { region_id: this.regionId, page: p })
					: mgrGet('residents', { region_id: this.regionId, tab: tab === 'approved' ? 'approved' : 'pending', page: p })
				req.then(d => {
					if (tab !== this.tab) return
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.hasMore = d.has_more
					this.loaded = true
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => uni.stopPullDownRefresh())
			},
			act(entity, row, key) {
				let p
				if (key === 'reject') {
					p = askText(entity === 'topic' ? '不予立项' : '驳回认证', entity === 'topic' ? '原因（会通知提议人）' : '驳回原因（会通知申请人）', true)
				} else if (entity === 'topic') {
					p = confirmDo('通过并发布？', '发布后全村可见，大家可以发表意见。').then(() => '')
				} else {
					p = confirmDo('确认 ' + row.real_name + ' 是本村村民？', '通过后 TA 的投票和意见会标注「本村村民」。').then(() => '')
				}
				p.then(remark => mgrAct(entity, row.id, key, remark)).then(() => this.load(1)).catch(() => {})
			},
			preview(urls, i) {
				uni.previewImage({ urls, current: i })
			},
			call(m) {
				if (m) uni.makePhoneCall({ phoneNumber: m })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.au-imgs {
		display: flex;
		flex-wrap: wrap;
		margin-top: 12rpx;
	}

	.au-img {
		width: 180rpx;
		height: 180rpx;
		margin: 0 12rpx 12rpx 0;
		border-radius: 8rpx;
	}

	.au-call {
		color: $hx-blue;
	}

	.au-tip {
		padding: 10rpx 0 20rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
