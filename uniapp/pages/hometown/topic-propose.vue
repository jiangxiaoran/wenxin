<template>
	<view class="hx-page">
		<hx-nav title="我要提议" />
		<view class="hx-body">
			<view class="pp-tip">村里的公共事务，都可以提出来大家商量。提交后由村委审核，通过后发布到议事协商，大家可以发表意见。</view>
			<view class="hx-card">
				<view class="pp-row">
					<text class="pp-label">议题</text>
					<input class="pp-input" v-model="title" maxlength="100" placeholder="如：村口增设路灯" />
				</view>
				<view class="pp-row">
					<text class="pp-label">背景和建议</text>
					<textarea class="pp-textarea" v-model="content" maxlength="2000" placeholder="现在是什么情况、为什么要做、建议怎么做" />
					<text class="pp-count">{{ content.length }}/2000</text>
				</view>
				<view class="pp-row">
					<text class="pp-label">图片（选填，最多 6 张）</text>
					<view class="pp-imgs">
						<view class="pp-img" v-for="(u, i) in images" :key="u">
							<image :src="u" mode="aspectFill" />
							<text class="pp-del" @click="images.splice(i, 1)">×</text>
						</view>
						<view class="pp-img pp-add" v-if="images.length < 6" @click="pick">
							<uni-icons type="camera" size="30" color="#999" />
						</view>
					</view>
				</view>
			</view>
			<view class="pp-submit" :class="{ off: submitting }" @click="submit">{{ submitting ? '提交中…' : '提交提议' }}</view>
		</view>
	</view>
</template>

<script>
	import { hxPost, hxUpload, needLogin, askBindMobile, toast, hxLoadTemplates, hxSubscribe } from '@/common/hometown.js'

	export default {
		data() {
			return { regionId: 0, title: '', content: '', images: [], submitting: false }
		},
		onLoad(e) {
			hxLoadTemplates()
			this.regionId = parseInt((e && e.region_id) || 0) || 0
		},
		methods: {
			pick() {
				uni.chooseImage({
					count: 6 - this.images.length,
					sizeType: ['compressed'],
					success: res => {
						uni.showLoading({ title: '上传中', mask: true })
						Promise.all(res.tempFilePaths.map(p => hxUpload(p).then(u => this.images.push(u))))
							.catch(err => toast(err && err.msg)).finally(() => uni.hideLoading())
					}
				})
			},
			submit() {
				if (this.submitting || !needLogin(this)) return
				if (this.title.trim().length < 4) return toast('议题至少 4 个字')
				if (this.content.trim().length < 10) return toast('请把背景和建议写清楚一些')
				this.submitting = true
				hxSubscribe(['TOPIC']).then(() => hxPost('Topic&met=propose', { region_id: this.regionId, title: this.title, content: this.content, images: JSON.stringify(this.images) })).then(() => {
					uni.showModal({
						title: '提交成功',
						content: '村委审核通过后会发布，并通过站内信通知您。',
						showCancel: false,
						success: () => uni.redirectTo({ url: '/pages/hometown/topics?mode=mine' })
					})
				}).catch(err => {
					if (err && err.code === 'MOBILE_REQUIRED') return askBindMobile()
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

	.pp-tip {
		margin: 4rpx 4rpx 20rpx;
		font-size: $hx-fs-caption;
		line-height: 1.6;
		color: $hx-text-2;
	}

	.pp-row {
		display: flex;
		flex-direction: column;
		padding: 18rpx 0;
	}

	.pp-label {
		margin-bottom: 14rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.pp-input {
		height: 76rpx;
		padding: 0 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
	}

	.pp-textarea {
		width: 100%;
		height: 280rpx;
		padding: 20rpx;
		border-radius: 12rpx;
		background: #F6F7F4;
		font-size: $hx-fs-body;
		box-sizing: border-box;
	}

	.pp-count {
		align-self: flex-end;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.pp-imgs {
		display: flex;
		flex-wrap: wrap;
	}

	.pp-img {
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

	.pp-add {
		display: flex;
		align-items: center;
		justify-content: center;
		background: #F6F7F4;
		border: 2rpx dashed #D5D8D2;
		box-sizing: border-box;
	}

	.pp-del {
		position: absolute;
		right: 0;
		top: 0;
		width: 40rpx;
		height: 40rpx;
		line-height: 36rpx;
		text-align: center;
		color: #fff;
		background: rgba(0, 0, 0, .5);
	}

	.pp-submit {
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
</style>
