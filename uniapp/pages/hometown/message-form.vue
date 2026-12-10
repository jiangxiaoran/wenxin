<template>
	<view class="hx-page">
		<hx-nav :title="meta.title" />
		<view class="hx-body">
			<view class="mf-tip">{{ meta.tip }}</view>

			<view class="hx-card mf-card">
				<view class="mf-row" v-if="channel !== 'REPORT'">
					<text class="mf-label">分类</text>
					<view class="mf-cats">
						<text v-for="c in cats" :key="c.code" class="mf-cat" :class="{ on: category === c.code }" @click="category = c.code">{{ c.name }}</text>
					</view>
				</view>
				<view class="mf-row" v-else>
					<text class="mf-label">类型</text>
					<view class="mf-cats wrap">
						<text v-for="t in reportTypes" :key="t" class="mf-cat" :class="{ on: reportType === t }" @click="reportType = t">{{ t }}</text>
					</view>
				</view>
				<view class="mf-row col">
					<text class="mf-label">标题</text>
					<input class="mf-input" v-model="title" maxlength="50" :placeholder="channel === 'REPORT' ? '简要说明反映的问题' : '如：大棚灌溉问题'" />
				</view>
				<view class="mf-row col">
					<text class="mf-label">内容</text>
					<textarea class="mf-textarea" v-model="content" maxlength="2000" placeholder="请把时间、地点、具体情况写清楚，便于尽快办理" />
					<text class="mf-count">{{ content.length }}/2000</text>
				</view>
				<view class="mf-row col">
					<text class="mf-label">图片（选填，最多 6 张）</text>
					<view class="mf-imgs">
						<view class="mf-img" v-for="(u, i) in images" :key="u">
							<image :src="u" mode="aspectFill" @click="preview(i)" />
							<text class="mf-del" @click="images.splice(i, 1)">×</text>
						</view>
						<view class="mf-img mf-add" v-if="images.length < 6" @click="pick">
							<uni-icons type="camera" size="30" color="#999" />
						</view>
					</view>
				</view>
				<view class="mf-row col">
					<text class="mf-label">联系电话（选填，默认用绑定手机号）</text>
					<input class="mf-input" v-model="mobile" type="number" maxlength="11" :placeholder="channel === 'REPORT' ? '仅镇街办理人员可见' : '仅村干部可见'" />
				</view>
				<view class="mf-row" v-if="channel !== 'MESSAGE'">
					<text class="mf-label">匿名</text>
					<switch :checked="anonymous" color="#2EA353" @change="anonymous = $event.detail.value" />
					<text class="mf-hint">前台不显示您的信息</text>
				</view>
				<view class="mf-row" v-if="channel !== 'REPORT' && !anonymous">
					<text class="mf-label">同意公示</text>
					<switch :checked="isPublic" color="#2EA353" @change="isPublic = $event.detail.value" />
					<text class="mf-hint">办理后可隐去个人信息公开展示</text>
				</view>
			</view>

			<view class="mf-submit" :class="{ off: submitting }" @click="submit">{{ submitting ? '提交中…' : '提交' }}</view>
			<view class="mf-note">请如实反映情况，恶意捏造、辱骂他人将被关闭并保留记录。</view>
		</view>
	</view>
</template>

<script>
	import { hxPost, hxUpload, needLogin, askBindMobile, openPage, toast, hxLoadTemplates, hxSubscribe } from '@/common/hometown.js'

	const META = {
		MESSAGE: { title: '在线留言', tip: '有建议、诉求或想咨询的事，留言给村干部，办理进度会通知您。' },
		MAILBOX: { title: '意见信箱', tip: '可匿名提意见。匿名只对外不显示，村干部仍可回复您。' },
		REPORT: { title: '监督举报', tip: '举报内容直接交镇街办理，村里看不到，也不会公开。' }
	}

	export default {
		data() {
			return {
				regionId: 0, channel: 'MESSAGE', category: 'SUGGEST', title: '', content: '', images: [], mobile: '',
				anonymous: false, isPublic: true, submitting: false, reportType: '',
				reportTypes: ['村务', '财务', '惠民政策', '干部作风', '其他'],
				cats: [{ code: 'SUGGEST', name: '建议' }, { code: 'APPEAL', name: '诉求' }, { code: 'CONSULT', name: '咨询' }]
			}
		},
		computed: {
			meta() {
				return META[this.channel] || META.MESSAGE
			}
		},
		onLoad(e) {
			hxLoadTemplates()
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			this.channel = META[e.channel] ? e.channel : 'MESSAGE'
			if (this.channel === 'MAILBOX') this.anonymous = true
			uni.setNavigationBarTitle({ title: this.meta.title })
		},
		methods: {
			pick() {
				if (!needLogin(this)) return
				uni.chooseImage({
					count: 6 - this.images.length,
					sizeType: ['compressed'],
					success: res => {
						uni.showLoading({ title: '上传中', mask: true })
						const jobs = res.tempFilePaths.map(p => hxUpload(p).then(u => this.images.push(u)))
						Promise.all(jobs).catch(err => toast(err && err.msg)).finally(() => uni.hideLoading())
					}
				})
			},
			preview(i) {
				uni.previewImage({ urls: this.images, current: i })
			},
			submit() {
				if (this.submitting || !needLogin(this)) return
				if (this.channel === 'REPORT' && !this.reportType) return toast('请选择举报类型')
				if (this.title.trim().length < 2) return toast('请填写标题')
				if (this.content.trim().length < 5) return toast('请把情况写清楚一些')
				if (this.mobile && !/^1\d{10}$/.test(this.mobile)) return toast('联系电话格式不正确')
				this.submitting = true
				hxSubscribe(['GUEST']).then(() => hxPost('Message&met=create', {
					region_id: this.regionId, channel: this.channel, category: this.category,
					title: (this.channel === 'REPORT' ? '【' + this.reportType + '】' : '') + this.title.trim(), content: this.content, images: JSON.stringify(this.images),
					contact_mobile: this.mobile, is_anonymous: this.anonymous ? 1 : 0, is_public: this.isPublic ? 1 : 0
				})).then(() => {
					uni.showModal({
						title: '提交成功',
						content: this.channel === 'REPORT' ? '已交镇街办理，可在「我的留言」查看进度。' : '村干部会尽快办理，办理进度会通知您。',
						showCancel: false,
						success: () => uni.redirectTo({ url: '/pages/hometown/messages?mode=mine' })
					})
				}).catch(err => {
					if (err && err.code === 'MOBILE_REQUIRED') return askBindMobile()
					if (err && err.code === 'UNAUTHORIZED') return needLogin(null)
					toast(err && err.msg)
				}).finally(() => {
					this.submitting = false
				})
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.mf-tip {
		margin: 4rpx 4rpx 20rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
		line-height: 1.6;
	}

	.mf-row {
		display: flex;
		align-items: center;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #ECEDEA;

		&:last-child {
			border-bottom: 0;
		}

		&.col {
			flex-direction: column;
			align-items: stretch;
		}
	}

	.mf-label {
		flex-shrink: 0;
		margin-right: 24rpx;
		font-size: $hx-fs-body;
		color: $hx-text-1;
		font-weight: bold;
	}

	.col .mf-label {
		margin-bottom: 14rpx;
	}

	.mf-cats {
		display: flex;

		&.wrap {
			flex-wrap: wrap;

			.mf-cat {
				margin-bottom: 12rpx;
			}
		}
	}

	.mf-cat {
		padding: 8rpx 28rpx;
		margin-right: 16rpx;
		border-radius: 30rpx;
		font-size: $hx-fs-body;
		background: #F1F2EF;
		color: $hx-text-2;

		&.on {
			background: $hx-green-tag-bg;
			color: $hx-green-dark;
			font-weight: bold;
		}
	}

	.mf-input {
		height: 76rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.mf-textarea {
		width: 100%;
		height: 260rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.mf-count {
		align-self: flex-end;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.mf-imgs {
		display: flex;
		flex-wrap: wrap;
	}

	.mf-img {
		position: relative;
		width: 150rpx;
		height: 150rpx;
		margin: 0 16rpx 16rpx 0;
		border-radius: 12rpx;
		overflow: hidden;

		image {
			width: 150rpx;
			height: 150rpx;
		}
	}

	.mf-add {
		display: flex;
		align-items: center;
		justify-content: center;
		background: #F6F7F4;
		border: 2rpx dashed #D5D8D2;
		box-sizing: border-box;
	}

	.mf-del {
		position: absolute;
		right: 0;
		top: 0;
		width: 40rpx;
		height: 40rpx;
		line-height: 36rpx;
		text-align: center;
		color: #fff;
		background: rgba(0, 0, 0, .5);
		border-radius: 0 0 0 12rpx;
	}

	.mf-hint {
		margin-left: 16rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.mf-submit {
		margin-top: 12rpx;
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

	.mf-note {
		margin: 20rpx 0;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
