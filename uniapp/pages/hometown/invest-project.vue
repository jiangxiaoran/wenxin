<template>
	<view class="hx-page">
		<hx-nav :title="p ? p.kind_name : '项目详情'" />
		<view class="hx-body ip-body">
			<view class="hx-state" v-if="error && !p">
				<text class="hx-state-text">{{ error }}</text>
				<text class="hx-btn-line" @click="load">重新加载</text>
			</view>

			<block v-if="p">
				<swiper v-if="p.images.length" class="ip-swiper" circular :indicator-dots="p.images.length > 1" indicator-active-color="#fff">
					<swiper-item v-for="(img, i) in p.images" :key="i" @click="preview(i)">
						<hx-img :src="img" width="702rpx" height="420rpx" radius="20rpx" text="" />
					</swiper-item>
				</swiper>

				<view class="hx-card">
					<view class="ip-tags">
						<text class="ip-q" v-if="p.quality">优质项目</text>
						<text class="ip-tag" v-if="p.industry" :style="{ color: p.industry.text_color, background: p.industry.bg_color }">{{ p.industry.name }}</text>
						<text class="ip-deal" :class="p.deal_status">{{ p.deal_name }}</text>
					</view>
					<text class="ip-title">{{ p.title }}</text>
					<text class="ip-loc">📍 {{ p.location }}<text v-if="p.date">　发布于 {{ p.date }}</text></text>
					<view class="ip-facts" v-if="p.facts.length">
						<view class="ip-fact" :class="{ wide: f.value.length > 10 }" v-for="f in p.facts" :key="f.label">
							<text class="ip-fact-v">{{ f.value }}</text>
							<text class="ip-fact-l">{{ f.label }}</text>
						</view>
					</view>
				</view>

				<view class="hx-card" v-if="p.body">
					<hx-title title="项目介绍" small />
					<rich-text class="hx-rich" :nodes="p.body" />
				</view>

				<view class="hx-card" v-if="p.contacts.length">
					<hx-title title="招商联系人" small />
					<view class="ip-contact" v-for="(c, i) in p.contacts" :key="i" @click="call(c.phone)">
						<text class="ip-c-name">{{ c.name }}<text class="ip-c-pos" v-if="c.position">{{ c.position }}</text></text>
						<text class="ip-c-phone">{{ c.phone }} ›</text>
					</view>
				</view>

				<view class="ip-tip">项目信息由当地发布，对接前请以实地考察和正式文件为准。</view>
			</block>
		</view>

		<view class="ip-bar" v-if="p">
			<view class="ip-bar-btn line" v-if="p.phone" @click="call(p.phone)">电话咨询</view>
			<view class="ip-bar-btn" :class="{ off: !p.can_contact }" @click="goMsg">{{ p.can_contact ? '留言对接' : p.deal_name }}</view>
		</view>
	</view>
</template>

<script>
	import { hxGet, toast, sharePath } from '@/common/hometown.js'

	/** 招商项目 / 土地 / 厂房详情 */
	export default {
		data() {
			return { id: 0, p: null, error: '' }
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			this.load()
		},
		onShareAppMessage() {
			return { title: this.p ? this.p.title : '招商项目', path: sharePath('/pages/hometown/invest-project?id=' + this.id) }
		},
		methods: {
			load() {
				this.error = ''
				return hxGet('Invest&met=project', { id: this.id }).then(d => {
					this.p = d
				}).catch(err => {
					this.error = (err && err.msg) || '加载失败'
				})
			},
			preview(i) {
				uni.previewImage({ urls: this.p.images, current: i })
			},
			call(phone) {
				uni.makePhoneCall({ phoneNumber: String(phone).replace(/[^\d-]/g, '') })
			},
			goMsg() {
				if (!this.p.can_contact) return toast('该项目' + this.p.deal_name + '，可点「产业招商」看其他项目')
				uni.navigateTo({ url: '/pages/hometown/invest-form?type=PROJECT_MSG&ref_id=' + this.p.id + '&region_id=' + this.p.region_id })
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.ip-body {
		padding-bottom: 160rpx;
	}

	.ip-swiper {
		height: 420rpx;
		margin-bottom: 20rpx;
	}

	.ip-tags {
		display: flex;
		flex-wrap: wrap;
	}

	.ip-q,
	.ip-tag,
	.ip-deal {
		margin-right: 12rpx;
		padding: 0 14rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		line-height: 1.7;
	}

	.ip-q {
		color: #fff;
		background: $hx-orange;
	}

	.ip-deal {
		color: $hx-green-text;
		background: $hx-green-tag-bg;

		&.NEGOTIATING {
			color: $hx-orange;
			background: #FCEDE3;
		}

		&.SIGNED,
		&.CLOSED {
			color: $hx-text-3;
			background: #EFEFEC;
		}
	}

	.ip-title {
		display: block;
		margin-top: 16rpx;
		font-size: $hx-fs-h1;
		font-weight: bold;
		line-height: 1.4;
		color: $hx-text-1;
	}

	.ip-loc {
		display: block;
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.ip-facts {
		display: flex;
		flex-wrap: wrap;
		margin-top: 20rpx;
		padding: 8rpx 0;
		border-radius: 16rpx;
		background: #F6F8F5;
	}

	.ip-fact {
		width: 50%;
		padding: 16rpx 24rpx;
		box-sizing: border-box;

		&.wide {
			width: 100%;
		}
	}

	.ip-fact-v {
		display: block;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-green-text;
	}

	.ip-fact-l {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.ip-contact {
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 20rpx 0;
		border-bottom: 1rpx solid #EEE;

		&:last-child {
			border-bottom: 0;
		}
	}

	.ip-c-name {
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.ip-c-pos {
		margin-left: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.ip-c-phone {
		font-size: $hx-fs-body;
		color: $hx-green-text;
	}

	.ip-tip {
		padding: 10rpx 8rpx 0;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.ip-bar {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		display: flex;
		padding: 16rpx 24rpx;
		padding-bottom: calc(16rpx + env(safe-area-inset-bottom));
		background: #fff;
		box-shadow: 0 -2rpx 12rpx rgba(0, 0, 0, .05);
	}

	.ip-bar-btn {
		flex: 1;
		height: 84rpx;
		line-height: 84rpx;
		text-align: center;
		border-radius: 42rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: #fff;
		background: $hx-green-dark;

		&.line {
			margin-right: 20rpx;
			color: $hx-green-text;
			background: #fff;
			border: 2rpx solid $hx-green-dark;
		}

		&.off {
			background: #BFC4BE;
		}
	}
</style>
