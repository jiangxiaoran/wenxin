<template>
	<view class="hx-page">
		<hx-nav title="留言详情" />
		<view class="hx-body">
			<view class="hx-state" v-if="error && !d">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="d">
				<view class="mg-item">
					<view class="mg-row">
						<text class="mg-title">{{ d.title }}</text>
						<text class="mg-status" :class="{ warn: d.status === 'SUBMITTED' }">{{ d.status_name }}</text>
					</view>
					<text class="mg-meta">{{ d.region_name }} · {{ d.channel_name }}{{ d.category_name ? ' · ' + d.category_name : '' }} · {{ d.created_at.substr(0, 16) }}</text>
					<view v-if="d.urged"><text class="mg-badge">镇街已督办</text></view>
					<text class="mg-text">{{ d.content }}</text>
					<view class="md-imgs" v-if="d.images.length">
						<image class="md-img" v-for="(u, i) in d.images" :key="i" :src="u" mode="aspectFill" @click="preview(i)" />
					</view>
					<view class="md-who">
						<text>留言人：{{ d.submitter }}</text>
						<text class="md-call" v-if="d.contact_mobile" @click="call">联系电话 {{ d.contact_mobile }}</text>
					</view>
				</view>

				<view class="mg-item" v-if="d.reply">
					<text class="md-label">当前回复</text>
					<text class="mg-text">{{ d.reply }}</text>
				</view>

				<view class="mg-item">
					<text class="md-label">办理记录</text>
					<view class="hx-timeline compact">
						<view class="hx-tl-node" v-for="(l, i) in d.logs" :key="i">
							<view class="hx-tl-dot" />
							<text class="hx-tl-title">{{ l.action }}</text>
							<text class="hx-tl-text">{{ l.time }}{{ l.note ? '：' + l.note : '' }}</text>
						</view>
					</view>
				</view>

				<view class="mg-item" v-if="d.actions.reply">
					<text class="md-label">回复内容</text>
					<textarea class="md-input" v-model="reply" maxlength="1000" placeholder="写给留言人的办理情况，会通知留言人" />
					<view class="mg-btns">
						<text class="mg-btn" v-if="d.actions.accept" @click="act('accept')">受理</text>
						<text class="mg-btn" @click="act('reply')">回复</text>
						<text class="mg-btn main" @click="act('finish')">回复并办结</text>
					</view>
					<view class="mg-btns">
						<text class="mg-btn" v-if="d.actions.transfer" @click="act('transfer')">转镇街办理</text>
						<text class="mg-btn danger" @click="act('close')">关闭</text>
					</view>
				</view>
				<view class="md-tip" v-else>该留言已{{ d.status_name }}，无需再办理。</view>
			</block>
		</view>
	</view>
</template>

<script>
	import { needLogin, toast } from '@/common/hometown.js'
	import { mgrGet, mgrAct, askText, confirmDo, noAccess } from './admin.js'

	export default {
		data() {
			return { id: 0, d: null, error: '', reply: '', busy: false }
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			if (needLogin(this)) this.load()
		},
		methods: {
			load() {
				this.error = ''
				mgrGet('message', { id: this.id }).then(d => {
					this.d = d
				}).catch(err => {
					if (noAccess(err)) return
					this.error = (err && err.msg) || '加载失败'
				})
			},
			act(key) {
				if (this.busy) return
				const text = this.reply.trim()
				let p
				if (key === 'reply' || key === 'finish') {
					if (!text) return toast('请先填写回复内容')
					p = key === 'finish' ? confirmDo('回复并办结', '办结后留言人可以评价，不能再回复。').then(() => text) : Promise.resolve(text)
				} else if (key === 'close') {
					p = askText('关闭留言', '关闭原因（会通知留言人）', true)
				} else if (key === 'transfer') {
					p = askText('转镇街办理', '转办说明（可不填）', false)
				} else {
					p = Promise.resolve(text)
				}
				p.then(remark => {
					this.busy = true
					return mgrAct('message', this.id, key, remark).then(() => {
						if (key === 'reply' || key === 'finish') this.reply = ''
						this.load()
					})
				}).catch(() => {}).finally(() => {
					this.busy = false
				})
			},
			preview(i) {
				uni.previewImage({ urls: this.d.images, current: i })
			},
			call() {
				uni.makePhoneCall({ phoneNumber: this.d.contact_mobile })
			}
		}
	}
</script>

<style lang="scss">
	@import '../hometown.scss';
	@import './admin.scss';

	.md-imgs {
		display: flex;
		flex-wrap: wrap;
		margin-top: 16rpx;
	}

	.md-img {
		width: 200rpx;
		height: 200rpx;
		margin: 0 12rpx 12rpx 0;
		border-radius: 8rpx;
	}

	.md-who {
		display: flex;
		flex-direction: column;
		margin-top: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.md-call {
		margin-top: 6rpx;
		color: $hx-blue;
	}

	.md-label {
		display: block;
		margin-bottom: 12rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-text-1;
	}

	.md-input {
		width: 100%;
		height: 200rpx;
		box-sizing: border-box;
		padding: 16rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-body;
		background: #F6F7F5;
	}

	.md-tip {
		padding: 30rpx 0;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
