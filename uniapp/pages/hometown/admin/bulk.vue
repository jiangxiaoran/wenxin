<template>
	<view class="hx-page">
		<hx-nav title="大宗产品" />
		<view class="hx-body">
			<view class="bk-tip">上传本村的大宗农产品，平台运营审核后发布到村级店铺，出现在「本村产业」页。货款、发货、售后都由平台在商城统一处理。</view>

			<view class="mg-tabs">
				<text class="mg-tab" v-for="t in tabs" :key="t.code" :class="{ on: status === t.code }" @click="switchTab(t.code)">{{ t.name }}</text>
			</view>

			<view class="mg-item bk-item" v-for="a in items" :key="a.id" @click="open(a)">
				<hx-img :src="a.image" width="132rpx" height="132rpx" radius="12rpx" :text="a.name" />
				<view class="bk-body">
					<view class="mg-row">
						<text class="mg-title">{{ a.name }}</text>
						<text class="mg-status" :class="{ warn: a.status === 'PENDING', gray: a.status === 'WITHDRAWN' || a.status === 'REJECTED' }">{{ a.status_name }}</text>
					</view>
					<text class="mg-meta">¥{{ a.price }}/{{ a.unit }} · {{ a.min_qty }}{{ a.unit }}起批 · {{ a.date }}</text>
					<text class="bk-reason" v-if="a.status === 'REJECTED' && a.reject_reason">驳回原因：{{ a.reject_reason }}（点开修改后重新提交）</text>
				</view>
			</view>

			<view class="hx-empty" v-if="loaded && !items.length">还没有上传过大宗产品</view>
			<view class="mg-more" v-if="hasMore" @click="load(page + 1)">加载更多</view>
			<view class="hx-state" v-if="error">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load(1)">重新加载</text>
			</view>
		</view>
		<view class="bk-bar">
			<view class="bk-add" @click="add">上传大宗产品</view>
		</view>
	</view>
</template>

<script>
	import { needLogin } from '@/common/hometown.js'
	import { mgrGet, noAccess } from './admin.js'

	/** 村长：大宗产品申报列表 */
	export default {
		data() {
			return {
				tabs: [{ code: '', name: '全部' }, { code: 'PENDING', name: '待审核' }, { code: 'PUBLISHED', name: '已发布' }, { code: 'REJECTED', name: '已驳回' }],
				status: '', items: [], page: 1, hasMore: false, loaded: false, error: ''
			}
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
			switchTab(code) {
				if (this.status === code) return
				this.status = code
				this.items = []
				this.load(1)
			},
			load(p) {
				this.error = ''
				return mgrGet('bulkList', { status: this.status, page: p }).then(d => {
					this.items = p === 1 ? d.items : this.items.concat(d.items)
					this.page = d.page
					this.hasMore = d.page < d.total
					this.loaded = true
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				}).finally(() => uni.stopPullDownRefresh())
			},
			open(a) {
				uni.navigateTo({ url: '/pages/hometown/admin/bulk-form?id=' + a.id })
			},
			add() {
				uni.navigateTo({ url: '/pages/hometown/admin/bulk-form' })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.bk-tip {
		margin-bottom: 16rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;
	}

	.bk-item {
		display: flex;
	}

	.bk-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
	}

	.bk-reason {
		display: block;
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-orange;
	}

	.hx-body {
		padding-bottom: 160rpx;
	}

	.bk-bar {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		padding: 16rpx 24rpx;
		padding-bottom: calc(16rpx + env(safe-area-inset-bottom));
		background: #fff;
		box-shadow: 0 -2rpx 12rpx rgba(0, 0, 0, .05);
	}

	.bk-add {
		height: 84rpx;
		line-height: 84rpx;
		text-align: center;
		border-radius: 42rpx;
		font-size: $hx-fs-h3;
		color: #fff;
		background: linear-gradient(90deg, $hx-nav-start, $hx-nav-end);
	}
</style>
