<template>
	<view class="hx-page">
		<hx-nav :title="navTitle" />
		<view v-if="!d" class="hx-state">
			<uni-load-more v-if="loading" status="loading" />
			<block v-else>
				<text class="hx-state-text">{{ error || '内容不存在' }}</text>
				<view class="hx-btn-line" @click="load">重新加载</view>
			</block>
		</view>

		<block v-if="d">
			<hx-head :channels="channels" :crumbs="d.breadcrumb" :tail="crumb || c.title" :extra="extra" />
			<view class="hx-body">

				<!-- ===================== 时间轴（历史沿革 / 大事记） ===================== -->
				<block v-if="c.template === 'TIMELINE'">
					<view class="hx-card hx-beige">
						<view class="hx-big-title">
							<text>{{ c.title }}</text>
							<text class="hx-big-sub" v-if="c.summary">{{ c.summary }}</text>
						</view>
						<view class="hx-timeline detail">
							<view class="hx-tl-node" v-for="it in byType.NODE" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
								<text class="hx-tl-text" v-if="it.text">{{ it.text }}</text>
								<hx-img v-if="it.image" :src="it.image" width="100%" height="280rpx" radius="12rpx" />
							</view>
						</view>
					</view>
					<view class="hx-tip" v-for="t in byType.TIP" :key="t.id">
						<uni-icons type="info" size="16" color="#8A7A5C" />
						<text>{{ t.text || t.title }}</text>
					</view>
				</block>

				<!-- ===================== 人物 ===================== -->
				<block v-else-if="c.template === 'PERSON'">
					<view class="hx-card hx-person-card">
						<hx-img :src="c.cover_image" width="160rpx" height="160rpx" round :text="c.title" />
						<view class="hx-person-main">
							<text class="hx-person-name">{{ c.title }}</text>
							<view class="hx-person-tags">
								<text class="hx-tag" v-if="c.subtitle">{{ c.subtitle }}</text>
								<text class="hx-tag gray" v-if="c.ext && c.ext.dynasty">{{ c.ext.dynasty }}</text>
							</view>
						</view>
					</view>
					<view class="hx-card">
						<view class="hx-sec-title">人物简介</view>
						<text class="hx-text" v-if="c.summary">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
					</view>
				</block>

				<!-- ===================== 地点（古迹） ===================== -->
				<block v-else-if="c.template === 'PLACE'">
					<hx-img :src="c.cover_image" width="702rpx" height="300rpx" radius="24rpx" :text="c.title" />
					<view class="hx-card">
						<view class="hx-sec-title">{{ c.title }}</view>
						<text class="hx-text" v-if="c.summary">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
					</view>
					<view class="hx-card" v-if="byType.HIGHLIGHT.length">
						<view class="hx-sec-title">{{ (c.ext && c.ext.highlight_title) || '主要看点' }}</view>
						<text class="hx-caption" v-if="c.ext && c.ext.highlight_sub">{{ c.ext.highlight_sub }}</text>
						<scroll-view scroll-x class="hx-hscroll">
							<view class="hx-hl" v-for="h in byType.HIGHLIGHT" :key="h.id" @click="preview(h.image)">
								<hx-img :src="h.image" width="260rpx" height="180rpx" radius="12rpx" :text="h.title" />
								<text class="hx-hl-name">{{ h.title }}</text>
							</view>
						</scroll-view>
					</view>
					<view class="hx-card">
						<view class="hx-sec-title">游览信息</view>
						<view class="hx-info-row" v-if="c.ext && c.ext.open_time">
							<uni-icons type="calendar" size="18" color="#2EA353" /><text class="k">开放时间</text><text class="v">{{ c.ext.open_time }}</text>
						</view>
						<view class="hx-info-row" v-if="c.ext && c.ext.ticket">
							<uni-icons type="wallet" size="18" color="#2EA353" /><text class="k">门票</text><text class="v">{{ c.ext.ticket }}</text>
						</view>
						<view class="hx-info-row" v-if="c.address">
							<uni-icons type="location" size="18" color="#2EA353" /><text class="k">地址</text><text class="v">{{ c.address }}</text>
						</view>
					</view>
					<view class="hx-main-btn" @click="navigate">
						<uni-icons type="paperplane-filled" size="20" color="#fff" />
						<text>一键导航</text>
					</view>
				</block>

				<!-- ===================== 非遗 ===================== -->
				<block v-else-if="c.template === 'HERITAGE'">
					<view class="hx-hero">
						<hx-img :src="c.cover_image" width="702rpx" height="300rpx" radius="24rpx" :text="c.title" />
						<text class="hx-hero-level" v-if="c.ext && c.ext.level_text">{{ c.ext.level_text }}</text>
					</view>
					<view class="hx-card hx-beige">
						<view class="hx-sec-title">项目简介</view>
						<text class="hx-text">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
						<text class="hx-caption" v-if="c.ext && c.ext.inheritor">代表性传承人：{{ c.ext.inheritor }}</text>
					</view>
					<view class="hx-card" v-if="byType.STORY.length">
						<view class="hx-sec-title">传说故事</view>
						<view class="hx-story" v-for="s in byType.STORY" :key="s.id">
							<hx-img :src="s.image" width="200rpx" height="140rpx" radius="12rpx" :text="s.title" />
							<view class="hx-story-body">
								<text class="hx-story-title">{{ s.title }}</text>
								<text class="hx-story-text">{{ s.text }}</text>
							</view>
						</view>
					</view>
					<view class="hx-card" v-if="byType.PROTECT.length">
						<view class="hx-sec-title">保护传承</view>
						<view class="hx-protects">
							<view class="hx-protect" v-for="p in byType.PROTECT" :key="p.id">
								<view class="hx-protect-icon"><text>{{ p.title.slice(0, 1) }}</text></view>
								<text class="hx-protect-title">{{ p.title }}</text>
								<text class="hx-protect-text" v-if="p.text">{{ p.text }}</text>
							</view>
						</view>
					</view>
				</block>

				<!-- ===================== 图文（由来 / 村史村志 / 风貌等） ===================== -->
				<block v-else>
					<hx-img v-if="c.cover_image" :src="c.cover_image" width="702rpx" height="300rpx" radius="24rpx" />
					<view class="hx-card hx-beige" v-if="c.quote">
						<view class="hx-sec-title">{{ c.title }}</view>
						<view class="hx-quote">
							<text class="hx-quote-mark">“</text>
							<text class="hx-quote-text">{{ c.quote }}</text>
						</view>
					</view>
					<view class="hx-card" v-if="c.body || (!c.quote && c.summary)">
						<view class="hx-sec-title" v-if="!c.quote">{{ c.title }}</view>
						<text class="hx-text" v-if="!c.body">{{ c.summary }}</text>
						<rich-text v-else class="hx-rich" :nodes="c.body" />
					</view>
					<!-- 村志：时间节点 -->
					<view class="hx-card hx-beige" v-if="byType.NODE.length">
						<view class="hx-sec-title">发展历程</view>
						<view class="hx-timeline detail">
							<view class="hx-tl-node" v-for="it in byType.NODE" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
								<text class="hx-tl-text" v-if="it.text">{{ it.text }}</text>
							</view>
						</view>
					</view>
					<!-- 村志：章节 -->
					<view class="hx-card" v-if="byType.CHAPTER.length">
						<view class="hx-sec-title">村志章节</view>
						<view class="hx-chapter" v-for="(ch, i) in byType.CHAPTER" :key="ch.id" @click="toggle(ch.id)">
							<view class="hx-chapter-head">
								<text class="hx-chapter-no">{{ i + 1 }}</text>
								<text class="hx-chapter-title">{{ ch.title }}</text>
								<uni-icons :type="open[ch.id] ? 'arrowup' : 'arrowdown'" size="14" color="#999" />
							</view>
							<text class="hx-chapter-text" :class="{ muted: !ch.text }" v-if="open[ch.id]">{{ ch.text || '本章内容正在整理中' }}</text>
						</view>
					</view>
					<!-- 影像 -->
					<view class="hx-card" v-if="byType.PHOTO.length">
						<view class="hx-sec-title">影像</view>
						<scroll-view scroll-x class="hx-hscroll">
							<view class="hx-hl" v-for="ph in byType.PHOTO" :key="ph.id" @click="preview(ph.image)">
								<hx-img :src="ph.image" width="260rpx" height="180rpx" radius="12rpx" :text="ph.title" />
								<text class="hx-hl-name">{{ ph.title }}</text>
							</view>
						</scroll-view>
					</view>
					<!-- 文化地标 -->
					<view class="hx-card" v-if="byType.LANDMARK.length">
						<view class="hx-sec-title">文化地标</view>
						<view class="hx-grid2">
							<view class="hx-landmark" v-for="lm in byType.LANDMARK" :key="lm.id" @click="tapLandmark(lm)">
								<hx-img :src="lm.image" width="100%" height="200rpx" radius="12rpx" :text="lm.title" />
								<text class="hx-landmark-name">{{ lm.title }}</text>
								<text class="hx-landmark-text" v-if="lm.text">{{ lm.text }}</text>
							</view>
						</view>
					</view>
				</block>

				<!-- 附件 -->
				<view class="hx-card" v-if="c.attachments && c.attachments.length">
					<view class="hx-sec-title">附件</view>
					<view class="hx-att" v-for="(a, i) in c.attachments" :key="i" @click="openFile(a)">
						<uni-icons type="paperclip" size="16" color="#2EA353" />
						<text>{{ a.name || ('附件' + (i + 1)) }}</text>
					</view>
				</view>

				<view class="hx-meta">
					<text v-if="c.publisher">{{ c.publisher }}</text>
					<text v-if="c.publish_at">{{ c.publish_at }}</text>
					<text>浏览 {{ c.view_count || 0 }}</text>
				</view>
			</view>
		</block>
	</view>
</template>

<script>
	import { hxGet, openPage, contentUrl, toast } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: false },
		{ code: 'CONVENIENCE', name: '便民服务', open: false },
		{ code: 'GOODS', name: '好物直达', open: false },
		{ code: 'AGRI', name: '农技在线', open: false }
	]
	const TYPES = ['NODE', 'HIGHLIGHT', 'STORY', 'PHOTO', 'CHAPTER', 'LANDMARK', 'PROTECT', 'TIP']

	/** 内容详情：按模板 ARTICLE / TIMELINE / PERSON / PLACE / HERITAGE 渲染 */
	export default {
		data() {
			return { id: 0, crumb: '', d: null, loading: false, error: '', open: {}, channels: CHANNELS }
		},
		computed: {
			c() {
				return (this.d && this.d.content) || {}
			},
			byType() {
				const out = {}
				TYPES.forEach(t => { out[t] = [] })
				;(this.c.items || []).forEach(it => {
					if (out[it.item_type]) out[it.item_type].push(it)
				})
				return out
			},
			navTitle() {
				return this.crumb || this.c.title || '详情'
			},
			extra() {
				return this.c.template === 'PLACE' || this.c.template === 'HERITAGE' ? '文化' + ((this.d && this.d.region.short_name) || '') : ''
			}
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			this.crumb = e && e.crumb ? decodeURIComponent(e.crumb) : ''
			this.load()
		},
		onShareAppMessage() {
			return { title: this.c.title || '我的家乡', path: '/pages/hometown/content?id=' + this.id, imageUrl: this.c.cover_image || '' }
		},
		methods: {
			load() {
				this.loading = true
				this.error = ''
				hxGet('Content&met=detail', { id: this.id }).then(d => {
					this.d = d
					// 村志章节默认展开第一章
					const first = (d.content.items || []).filter(i => i.item_type === 'CHAPTER')[0]
					if (first) this.$set(this.open, first.id, true)
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			toggle(id) {
				this.$set(this.open, id, !this.open[id])
			},
			go(id) {
				openPage(contentUrl(id))
			},
			tapLandmark(lm) {
				if (lm.ref_content_id > 0) this.go(lm.ref_content_id)
				else this.preview(lm.image)
			},
			preview(img) {
				if (img) uni.previewImage({ urls: [img] })
			},
			navigate() {
				const c = this.c
				if (c.lat && c.lng) {
					uni.openLocation({ latitude: Number(c.lat), longitude: Number(c.lng), name: c.title, address: c.address || '' })
				} else if (c.address) {
					uni.setClipboardData({ data: c.address, success: () => toast('暂无定位，已复制地址') })
				} else {
					toast('暂无位置信息')
				}
			},
			openFile(a) {
				if (!a || !a.url) return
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

	.hx-big-title {
		text-align: center;
		margin-bottom: 24rpx;

		text {
			display: block;
			font-size: $hx-fs-h2;
			font-weight: bold;
		}

		.hx-big-sub {
			margin-top: 6rpx;
			font-size: $hx-fs-caption;
			font-weight: normal;
			color: #8A7A5C;
		}
	}

	.hx-person-card {
		display: flex;
		align-items: center;
	}

	.hx-person-main {
		margin-left: 28rpx;
	}

	.hx-person-name {
		display: block;
		font-size: $hx-fs-h2;
		font-weight: bold;
	}

	.hx-person-tags {
		margin-top: 10rpx;
	}

	.hx-hl {
		display: inline-block;
		vertical-align: top;
		width: 260rpx;
		margin-right: 16rpx;
	}

	.hx-hl-name {
		display: block;
		margin-top: 8rpx;
		text-align: center;
		font-size: $hx-fs-caption;
	}

	.hx-info-row {
		display: flex;
		align-items: flex-start;
		padding: 12rpx 0;
		font-size: $hx-fs-body;

		.k {
			flex: none;
			width: 140rpx;
			margin-left: 12rpx;
			color: $hx-text-2;
		}

		.v {
			flex: 1;
			color: $hx-text-1;
		}
	}

	.hx-hero {
		position: relative;
	}

	.hx-hero-level {
		position: absolute;
		left: 24rpx;
		top: 24rpx;
		padding: 0 16rpx;
		height: 44rpx;
		line-height: 44rpx;
		border-radius: 8rpx;
		font-size: $hx-fs-caption;
		color: #fff;
		background: $hx-orange;
	}

	.hx-story {
		display: flex;
		padding: 16rpx 0;
		border-bottom: 1rpx solid #f2f2f2;
	}

	.hx-story-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
		display: flex;
		flex-direction: column;
	}

	.hx-story-title {
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-story-text {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
		line-height: 1.6;
	}

	.hx-protects {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.hx-protect {
		width: 31.5%;
		padding: 20rpx 12rpx;
		border-radius: 16rpx;
		background: $hx-green-tag-bg;
		box-sizing: border-box;
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-bottom: 16rpx;
	}

	.hx-protect-icon {
		width: 72rpx;
		height: 72rpx;
		border-radius: 50%;
		background: $mainColor;
		display: flex;
		align-items: center;
		justify-content: center;

		text {
			color: #fff;
			font-weight: bold;
		}
	}

	.hx-protect-title {
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		font-weight: bold;
		color: $hx-green-text;
		text-align: center;
	}

	.hx-protect-text {
		margin-top: 4rpx;
		font-size: 22rpx;
		color: $hx-text-2;
		text-align: center;
	}

	.hx-quote {
		position: relative;
		padding: 8rpx 0 0 48rpx;
	}

	.hx-quote-mark {
		position: absolute;
		left: 0;
		top: -10rpx;
		font-size: 72rpx;
		color: $hx-green-dark;
		font-family: serif;
	}

	.hx-quote-text {
		font-size: $hx-fs-body;
		line-height: 1.8;
		color: #3B2E1A;
	}

	.hx-chapter {
		padding: 20rpx 0;
		border-bottom: 1rpx solid #f2f2f2;
	}

	.hx-chapter-head {
		display: flex;
		align-items: center;
	}

	.hx-chapter-no {
		width: 40rpx;
		height: 40rpx;
		line-height: 40rpx;
		text-align: center;
		border-radius: 8rpx;
		background: $hx-green-tag-bg;
		color: $hx-green-text;
		font-size: $hx-fs-caption;
		font-weight: bold;
		margin-right: 16rpx;
	}

	.hx-chapter-title {
		flex: 1;
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-chapter-text.muted {
		color: $hx-text-3;
		font-size: $hx-fs-caption;
	}

	.hx-chapter-text {
		display: block;
		margin-top: 14rpx;
		font-size: $hx-fs-body;
		line-height: 1.8;
		color: #333;
	}

	.hx-landmark {
		width: 48.5%;
		margin-bottom: 20rpx;
	}

	.hx-landmark-name {
		display: block;
		margin-top: 8rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
	}

	.hx-landmark-text {
		display: block;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-att {
		display: flex;
		align-items: center;
		padding: 12rpx 0;
		color: $hx-green-text;

		text {
			margin-left: 8rpx;
		}
	}

	.hx-meta {
		display: flex;
		justify-content: center;
		padding: 30rpx 0 10rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;

		text {
			margin: 0 12rpx;
		}
	}
</style>
