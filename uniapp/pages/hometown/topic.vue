<template>
	<view class="hx-page">
		<hx-nav title="议题详情" />
		<hx-head v-if="crumbs.length" :channels="channels" :crumbs="crumbs" tail="议事协商" />

		<view class="hx-body">
			<view class="hx-state" v-if="error && !t">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="t">
				<view class="hx-card">
					<view class="td-head">
						<text class="td-tag">{{ t.stage_name }}</text>
						<text class="td-meta">{{ t.proposer }} · {{ t.date }} · 浏览 {{ t.view_count }}</text>
					</view>
					<text class="td-title">{{ t.title }}</text>
					<hx-topic-flow :stage="t.stage" />
				</view>

				<view class="hx-card">
					<hx-title title="议题说明" icon="book" small />
					<rich-text class="hx-rich" :nodes="t.content" />
					<view class="td-files" v-if="t.attachments && t.attachments.length">
						<view class="td-file" v-for="(a, i) in t.attachments" :key="i" @click="openFile(a)">
							<uni-icons type="paperclip" size="16" color="#2B6E37" />
							<text>{{ a.name || ('附件' + (i + 1)) }}</text>
						</view>
					</view>
				</view>

				<!-- 投票 -->
				<view class="hx-card" v-if="t.show_votes || t.can_vote">
					<hx-title title="民意投票" icon="scroll" small>
						<text class="td-end" v-if="t.vote_end_at">{{ t.can_vote ? '截止 ' : '已于 ' }}{{ t.vote_end_at }}{{ t.can_vote ? '' : ' 截止' }}</text>
					</hx-title>
					<view class="tp-bar" v-for="v in t.votes.items" :key="v.code">
						<text class="tp-bar-label">{{ v.name }}</text>
						<view class="tp-bar-track"><view class="tp-bar-fill" :class="'c-' + v.code" :style="{ width: v.pct + '%' }" /></view>
						<text class="tp-bar-num">{{ v.pct }}%<text class="tp-bar-cnt">（{{ v.count }}票）</text></text>
					</view>
					<text class="td-hint" v-if="t.resident_votes > 0">共 {{ t.votes.total }} 票，其中本村认证村民 {{ t.resident_votes }} 票</text>
					<view class="td-opts" v-if="t.can_vote">
						<view v-for="v in t.votes.items" :key="v.code" class="td-opt" :class="['o-' + v.code, { on: t.my_vote === v.code }]" @click="vote(v.code)">
							<text>{{ v.name }}</text>
							<text class="td-opt-mine" v-if="t.my_vote === v.code">我的选择</text>
						</view>
					</view>
					<text class="td-hint" v-if="t.can_vote">{{ t.my_vote ? '截止前可以改票，以最后一次为准。' : '登录并绑定手机号即可投票，每人一票。' }}</text>
					<text class="tp-disclaimer">{{ disclaimer }}</text>
				</view>

				<!-- 村委采纳意见 -->
				<view class="hx-card td-adopt" v-if="t.adopt">
					<hx-title title="村委采纳意见" icon="sprout" small>
						<text class="td-adopt-tag" :class="'a-' + t.adopt.status">{{ t.adopt.name }}</text>
					</hx-title>
					<text class="td-text">{{ t.adopt.note }}</text>
				</view>

				<!-- 执行落实 -->
				<view class="hx-card" v-if="t.progress && t.progress.length">
					<hx-title title="执行落实" icon="clock" small />
					<view class="td-pg" v-for="(g, i) in t.progress" :key="i">
						<view class="td-dot" />
						<view class="td-pg-body">
							<text class="td-pg-time">{{ g.time }}</text>
							<text class="td-text">{{ g.text }}</text>
							<view class="td-imgs" v-if="g.images.length">
								<image v-for="(u, j) in g.images" :key="u" :src="u" mode="aspectFill" class="td-img" @click="preview(g.images, j)" />
							</view>
						</view>
					</view>
				</view>

				<!-- 协商意见 -->
				<view class="hx-card">
					<hx-title :title="'协商意见（' + comments.records + '）'" icon="person" small />
					<view class="td-input" v-if="t.can_comment">
						<textarea v-model="text" maxlength="500" placeholder="说说您的看法和建议" class="td-textarea" />
						<view class="td-send" :class="{ off: sending || !text.trim() }" @click="send">发表</view>
					</view>
					<view class="td-cmt" v-for="c in comments.items" :key="c.id">
						<view class="td-cmt-head">
							<text class="td-cmt-name">{{ c.name }}<text class="td-res" v-if="c.resident">本村村民</text></text>
							<text class="td-cmt-time">{{ c.time }}</text>
						</view>
						<text class="td-text">{{ c.content }}</text>
					</view>
					<view class="hx-empty small" v-if="!comments.items.length">{{ t.can_comment ? '还没有人发表意见，来说第一句吧' : '暂无意见' }}</view>
					<view class="td-more" v-if="comments.page < comments.total" @click="moreComments">查看更多意见</view>
				</view>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, hxPost, needLogin, askBindMobile, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]

	function deviceId() {
		let id = uni.getStorageSync('hx_device_id')
		if (!id) {
			id = 'd' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10)
			uni.setStorageSync('hx_device_id', id)
		}
		return id
	}

	/** 议题详情：说明、民意投票（可改票）、村委采纳意见、执行进度、协商意见 */
	export default {
		data() {
			return {
				id: 0, channels: CHANNELS, crumbs: [], t: null, disclaimer: '', error: '',
				comments: { items: [], page: 1, total: 0, records: 0 }, text: '', sending: false, voting: false
			}
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			this.load()
		},
		onPullDownRefresh() {
			this.load().finally(() => uni.stopPullDownRefresh())
		},
		onShareAppMessage() {
			return { title: this.t ? this.t.title : '议事协商', path: sharePath('/pages/hometown/topic?id=' + this.id) }
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Topic&met=detail', { id: this.id }).then(d => {
					this.t = d.topic
					this.crumbs = d.breadcrumb || []
					this.disclaimer = d.disclaimer
					this.comments = d.topic.comments
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			handleErr(err) {
				if (err && err.code === 'MOBILE_REQUIRED') return askBindMobile()
				if (err && err.code === 'UNAUTHORIZED') return needLogin(null)
				toast(err && err.msg)
			},
			vote(code) {
				if (this.voting || !needLogin(this)) return
				if (this.t.my_vote === code) return toast('您已选择「' + this.t.votes.items.find(v => v.code === code).name + '」')
				const name = this.t.votes.items.find(v => v.code === code).name
				uni.showModal({
					title: this.t.my_vote ? '改票' : '投票',
					content: '确定投「' + name + '」吗？' + (this.t.my_vote ? '' : '截止前可以改票。'),
					success: r => {
						if (!r.confirm) return
						this.voting = true
						hxPost('Topic&met=vote', { id: this.id, option: code, device_id: deviceId() }).then(d => {
							const tp = d.topic
							this.t.votes = tp.votes
							this.t.my_vote = tp.my_vote
							toast(d.changed ? '已改票' : '投票成功')
						}).catch(err => this.handleErr(err)).finally(() => {
							this.voting = false
						})
					}
				})
			},
			send() {
				if (this.sending || !needLogin(this)) return
				if (this.text.trim().length < 2) return toast('请写下您的意见')
				this.sending = true
				hxPost('Topic&met=comment', { id: this.id, content: this.text }).then(() => {
					this.text = ''
					toast('发表成功')
					return hxGet('Topic&met=comments', { id: this.id, page: 1 }).then(d => {
						this.comments = d
					})
				}).catch(err => this.handleErr(err)).finally(() => {
					this.sending = false
				})
			},
			moreComments() {
				hxGet('Topic&met=comments', { id: this.id, page: this.comments.page + 1 }).then(d => {
					this.comments = Object.assign({}, d, { items: this.comments.items.concat(d.items) })
				}).catch(err => toast(err && err.msg))
			},
			preview(urls, i) {
				uni.previewImage({ urls, current: i })
			},
			openFile(a) {
				if (!a || !a.url) return
				if (/\.(jpe?g|png|gif)$/i.test(a.url.split('?')[0])) {
					uni.previewImage({ urls: [a.url] })
					return
				}
				// #ifdef H5
				window.open(a.url)
				// #endif
				// #ifndef H5
				uni.downloadFile({
					url: a.url,
					success: r => uni.openDocument({ filePath: r.tempFilePath, fail: () => toast('无法打开该附件') }),
					fail: () => toast('下载失败')
				})
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-empty.small {
		padding: 30rpx 0;
	}

	.td-head {
		display: flex;
		align-items: center;
	}

	.td-tag {
		padding: 4rpx 18rpx;
		border-radius: 24rpx;
		font-size: $hx-fs-caption;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;
	}

	.td-meta {
		margin-left: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.td-title {
		display: block;
		margin: 16rpx 0 24rpx;
		font-size: $hx-fs-h1;
		font-weight: bold;
		color: $hx-text-1;
	}

	.td-files {
		margin-top: 16rpx;
	}

	.td-file {
		display: flex;
		align-items: center;
		padding: 10rpx 0;
		font-size: $hx-fs-body;
		color: $hx-green-text;

		text {
			margin-left: 8rpx;
		}
	}

	.td-end {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.tp-bar {
		display: flex;
		align-items: center;
		margin-bottom: 18rpx;
	}

	.tp-bar-label {
		width: 80rpx;
		font-size: $hx-fs-body;
	}

	.tp-bar-track {
		flex: 1;
		height: 18rpx;
		border-radius: 9rpx;
		background: #ECEDEA;
		overflow: hidden;
	}

	.tp-bar-fill {
		height: 18rpx;
		border-radius: 9rpx;
		min-width: 4rpx;

		&.c-YES { background: #3A9450; }
		&.c-NO { background: $hx-red; }
		&.c-ABSTAIN { background: #8C8F8B; }
	}

	.tp-bar-num {
		width: 200rpx;
		text-align: right;
		font-size: $hx-fs-body;
	}

	.tp-bar-cnt {
		color: $hx-text-2;
	}

	.td-opts {
		display: flex;
		margin-top: 10rpx;
	}

	.td-opt {
		flex: 1;
		margin-right: 16rpx;
		height: 84rpx;
		border-radius: 14rpx;
		border: 2rpx solid #D8DCD5;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		font-size: $hx-fs-h3;
		color: $hx-text-1;

		&:last-child {
			margin-right: 0;
		}

		&.on.o-YES { background: #3A9450; border-color: #3A9450; color: #fff; }
		&.on.o-NO { background: $hx-red; border-color: $hx-red; color: #fff; }
		&.on.o-ABSTAIN { background: #8C8F8B; border-color: #8C8F8B; color: #fff; }
	}

	.td-opt-mine {
		font-size: $hx-fs-small;
	}

	.td-hint {
		display: block;
		margin-top: 14rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.tp-disclaimer {
		display: block;
		margin-top: 10rpx;
		font-size: $hx-fs-small;
		line-height: 1.5;
		color: $hx-text-3;
	}

	.td-adopt-tag {
		padding: 4rpx 18rpx;
		border-radius: 24rpx;
		font-size: $hx-fs-caption;
		background: $hx-green-tag-bg;
		color: $hx-green-dark;

		&.a-PARTIAL { background: #DCE7F5; color: $hx-blue; }
		&.a-NOT_ADOPTED { background: #EEEFEC; color: $hx-text-2; }
	}

	.td-text {
		display: block;
		font-size: $hx-fs-body;
		line-height: 1.7;
		color: $hx-text-1;
	}

	.td-pg {
		display: flex;
		padding-bottom: 20rpx;
	}

	.td-dot {
		flex-shrink: 0;
		width: 16rpx;
		height: 16rpx;
		margin: 12rpx 20rpx 0 4rpx;
		border-radius: 50%;
		background: $mainColor;
	}

	.td-pg-body {
		flex: 1;
	}

	.td-pg-time {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.td-imgs {
		display: flex;
		flex-wrap: wrap;
		margin-top: 10rpx;
	}

	.td-img {
		width: 180rpx;
		height: 180rpx;
		margin: 0 12rpx 12rpx 0;
		border-radius: 12rpx;
	}

	.td-input {
		margin-bottom: 16rpx;
	}

	.td-textarea {
		width: 100%;
		height: 150rpx;
		padding: 16rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.td-send {
		margin: 14rpx 0 0 auto;
		width: 160rpx;
		height: 64rpx;
		line-height: 64rpx;
		border-radius: 32rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: #fff;
		background: $mainColor;

		&.off {
			opacity: .5;
		}
	}

	.td-cmt {
		padding: 18rpx 0;
		border-top: 1rpx solid #ECEDEA;
	}

	.td-cmt-head {
		display: flex;
		justify-content: space-between;
		margin-bottom: 6rpx;
	}

	.td-cmt-name {
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-green-text;
	}

	.td-res {
		margin-left: 10rpx;
		padding: 2rpx 10rpx;
		border-radius: 6rpx;
		font-size: $hx-fs-small;
		font-weight: normal;
		color: $hx-green-dark;
		background: $hx-green-tag-bg;
	}

	.td-cmt-time {
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.td-more {
		padding: 20rpx 0 4rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}
</style>
