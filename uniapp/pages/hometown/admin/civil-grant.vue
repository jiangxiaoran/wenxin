<template>
	<view class="hx-page">
		<hx-nav title="发放文明积分" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !villages.length">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="init">重新加载</text>
			</view>

			<block v-if="villages.length">
				<scroll-view scroll-x class="mg-chips" v-if="villages.length > 1">
					<text class="mg-chip" v-for="v in villages" :key="v.id" :class="{ on: regionId === v.id }" @click="pickVillage(v.id)">{{ v.name }}</text>
				</scroll-view>

				<view class="mg-item">
					<text class="cg-label">事由（村民能看到）</text>
					<input class="cg-input" v-model="title" maxlength="50" placeholder="如：参加环境整治志愿活动" />
					<text class="cg-label">分值</text>
					<view class="cg-points">
						<text class="mg-chip" v-for="n in presets" :key="n" :class="{ on: points === n }" @click="points = n">{{ n > 0 ? '+' + n : n }}</text>
					</view>
					<input class="cg-input" type="number" v-model="custom" placeholder="其它分值，-100 到 100（负数为扣减）" @input="onCustom" />
				</view>

				<view class="mg-item">
					<view class="mg-row">
						<text class="cg-label">选择村民（已选 {{ picked.length }} 人）</text>
						<text class="cg-all" v-if="people.length" @click="toggleAll">{{ allOn ? '全不选' : '全选' }}</text>
					</view>
					<view class="cg-person" v-for="p in people" :key="p.user_id" @click="toggle(p.user_id)">
						<view class="cg-check" :class="{ on: picked.indexOf(p.user_id) >= 0 }">✓</view>
						<text class="cg-name">{{ p.real_name }}{{ p.is_household_head ? '（户主）' : '' }}</text>
						<text class="cg-mobile">{{ p.mobile }}</text>
					</view>
					<view class="mg-more" v-if="hasMore" @click="loadPeople(page + 1)">加载更多村民</view>
					<view class="hx-empty small" v-if="loaded && !people.length">本村还没有认证村民。村民在本村首页底部「申请认证」，审核通过后才能发放。</view>
				</view>

				<view class="hx-main-btn" @click="submit">{{ points < 0 ? '扣减' : '发放' }}积分</view>
				<view class="cg-tip">只能发给本村认证村民。同一事由 10 分钟内不会重复发放；扣减时余额不足的会跳过。</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { hxPost, needLogin, toast } from '@/common/hometown.js'
	import { mgrGet, confirmDo, noAccess } from './admin.js'

	export default {
		data() {
			return {
				villages: [], regionId: 0, error: '',
				title: '', points: 2, custom: '', presets: [1, 2, 5, 10, -2],
				people: [], picked: [], page: 1, hasMore: false, loaded: false, busy: false
			}
		},
		computed: {
			allOn() {
				return this.people.length > 0 && this.people.every(p => this.picked.indexOf(p.user_id) >= 0)
			}
		},
		onLoad(e) {
			this.regionId = parseInt((e && e.region_id) || 0) || 0
			if (needLogin(this)) this.init()
		},
		methods: {
			init() {
				this.error = ''
				mgrGet('home', {}).then(d => {
					this.villages = d.regions.filter(r => r.is_village)
					if (!this.villages.length) {
						this.error = '文明积分按村发放，您没有管理的村'
						return
					}
					if (!this.villages.some(v => v.id === this.regionId)) this.regionId = this.villages[0].id
					this.loadPeople(1)
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				})
			},
			pickVillage(id) {
				if (id === this.regionId) return
				this.regionId = id
				this.picked = []
				this.loadPeople(1)
			},
			loadPeople(p) {
				mgrGet('residents', { region_id: this.regionId, tab: 'approved', page: p }).then(d => {
					this.people = p === 1 ? d.items : this.people.concat(d.items)
					this.page = d.page
					this.hasMore = d.has_more
					this.loaded = true
				}).catch(err => toast(err && err.msg))
			},
			toggle(id) {
				const i = this.picked.indexOf(id)
				if (i >= 0) this.picked.splice(i, 1)
				else this.picked.push(id)
			},
			toggleAll() {
				this.picked = this.allOn ? [] : this.people.map(p => p.user_id)
			},
			onCustom() {
				const n = parseInt(this.custom)
				if (!isNaN(n)) this.points = n
			},
			submit() {
				if (this.busy) return
				const pts = parseInt(this.points)
				if (this.title.trim().length < 2) return toast('请填写事由')
				if (!pts || pts > 100 || pts < -100) return toast('分值须在 -100 到 100 之间且不为 0')
				if (!this.picked.length) return toast('请勾选村民')
				const v = this.villages.find(x => x.id === this.regionId)
				confirmDo('确认' + (pts > 0 ? '发放' : '扣减') + '？', (v ? v.name : '') + '：' + this.picked.length + ' 人，每人 ' + (pts > 0 ? '+' : '') + pts + ' 分。事由：' + this.title.trim()).then(() => {
					this.busy = true
					uni.showLoading({ title: '提交中', mask: true })
					return hxPost('Mgr&met=grant', { region_id: this.regionId, user_ids: this.picked.join(','), points: pts, title: this.title.trim() }).then(d => {
						uni.hideLoading()
						this.picked = []
						// 返回明细（成功几人、跳过几人），用弹框完整显示
						uni.showModal({ title: '处理结果', content: (d && d.msg) || '已处理', showCancel: false, confirmColor: '#2F7436' })
					}, err => {
						uni.hideLoading()
						uni.showModal({ title: '未发放', content: (err && err.msg) || '操作失败', showCancel: false, confirmColor: '#2F7436' })
					})
				}).catch(() => {}).finally(() => {
					this.busy = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.cg-label {
		display: block;
		margin: 10rpx 0 14rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.cg-input {
		height: 80rpx;
		padding: 0 20rpx;
		margin-bottom: 16rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-body;
		background: #F6F7F5;
	}

	.cg-points {
		margin-bottom: 16rpx;

		.mg-chip {
			background: #F6F7F5;
			margin-bottom: 10rpx;
		}

		.mg-chip.on {
			background: $hx-green-dark;
		}
	}

	.cg-all {
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.cg-person {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #EEE;
	}

	.cg-check {
		width: 40rpx;
		height: 40rpx;
		line-height: 40rpx;
		margin-right: 20rpx;
		text-align: center;
		border-radius: 50%;
		font-size: $hx-fs-caption;
		color: transparent;
		border: 2rpx solid #CCC;

		&.on {
			color: #fff;
			background: $hx-green-dark;
			border-color: $hx-green-dark;
		}
	}

	.cg-name {
		flex: 1;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.cg-mobile {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.cg-tip {
		padding: 10rpx 0 40rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
