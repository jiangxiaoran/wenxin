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
			<hx-head :channels="channels" :crumbs="d.breadcrumb" :tail="crumbTail" :extra="extra" />
			<view class="hx-body">

				<!-- ===================== 时间轴（历史沿革 / 大事记） ===================== -->
				<block v-if="c.template === 'TIMELINE'">
					<view class="hx-card">
						<hx-title :title="c.title" icon="scroll" />
						<view class="hx-timeline detail">
							<view class="hx-tl-node" v-for="it in byType.NODE" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
								<text class="hx-tl-text" v-if="it.text">{{ it.text }}</text>
								<hx-img v-if="it.image" :src="it.image" width="100%" height="280rpx" radius="12rpx" />
							</view>
						</view>
					</view>
					<view class="hx-tip paper" v-for="t in byType.TIP" :key="t.id">
						<image class="hx-tip-icon big" src="/static/hometown/sec-temple.png" mode="aspectFit" />
						<text class="hx-tip-text">{{ t.text || t.title }}</text>
						<image class="hx-tip-deco" src="/static/hometown/deco-mountain.png" mode="aspectFit" />
					</view>
				</block>

				<!-- ===================== 人物 ===================== -->
				<block v-else-if="c.template === 'PERSON'">
					<view class="hx-card hx-person-card">
						<hx-img :src="c.cover_image" width="168rpx" height="168rpx" round :text="c.title" />
						<view class="hx-person-main">
							<text class="hx-person-name">{{ c.title }}</text>
							<view class="hx-person-tags">
								<text class="hx-tag" v-if="c.subtitle">{{ c.subtitle }}</text>
								<text class="hx-tag gray" v-if="c.ext && c.ext.dynasty">{{ c.ext.dynasty }}</text>
							</view>
						</view>
					</view>
					<view class="hx-card">
						<hx-title title="人物简介" icon="scroll" />
						<text class="hx-text" v-if="c.summary">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
					</view>
				</block>

				<!-- ===================== 地点（古迹） ===================== -->
				<block v-else-if="c.template === 'PLACE'">
					<view class="hx-hero">
						<hx-img :src="c.cover_image" width="702rpx" height="300rpx" radius="24rpx" :text="c.cover_image ? '' : c.title" />
						<view class="hx-hero-mask">
							<text class="hx-hero-title">{{ c.title }}</text>
							<text class="hx-hero-sub" v-if="c.subtitle">{{ c.subtitle }}</text>
						</view>
					</view>
					<view class="hx-card">
						<image class="hx-card-deco" src="/static/hometown/leaf2.png" mode="aspectFit" />
						<hx-title :title="(c.ext && c.ext.intro_title) || '简介'" icon="scroll" />
						<text class="hx-text" v-if="c.summary">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
					</view>
					<view class="hx-card" v-if="byType.HIGHLIGHT.length">
						<hx-title :title="(c.ext && c.ext.highlight_title) || '主要看点'" icon="temple">
							<text class="hx-title-sub" v-if="c.ext && c.ext.highlight_sub">{{ c.ext.highlight_sub }}</text>
						</hx-title>
						<scroll-view scroll-x class="hx-hscroll hx-bleed" :show-scrollbar="false">
							<view class="hx-hl" v-for="h in byType.HIGHLIGHT" :key="h.id" @click="preview(h.image, byType.HIGHLIGHT)">
								<hx-img :src="h.image" width="176rpx" height="144rpx" radius="12rpx" :text="h.title" />
								<text class="hx-hl-name">{{ h.title }}</text>
							</view>
							<view class="hx-hscroll-end"></view>
						</scroll-view>
					</view>
					<view class="hx-card" v-if="infoRows.length">
						<hx-title title="游览信息" icon="knot" />
						<view class="hx-info-row" v-for="r in infoRows" :key="r.k">
							<image class="hx-info-icon" :src="'/static/hometown/info-' + r.icon + '.png'" mode="aspectFit" />
							<text class="k">{{ r.k }}</text>
							<text class="v" :selectable="true">{{ r.v }}</text>
						</view>
						<image class="hx-card-deco bottom" src="/static/hometown/deco-mountain.png" mode="aspectFit" />
					</view>
					<view class="hx-card hx-btn-card">
						<view class="hx-main-btn" @click="navigate">
							<image class="hx-main-btn-icon" src="/static/hometown/nav.png" mode="aspectFit" />
							<text>一键导航</text>
						</view>
					</view>
				</block>

				<!-- ===================== 非遗 ===================== -->
				<block v-else-if="c.template === 'HERITAGE'">
					<view class="hx-hero">
						<hx-img :src="c.cover_image" width="702rpx" height="360rpx" radius="24rpx" :text="c.cover_image ? '' : c.title" />
						<view class="hx-hero-mask">
							<text class="hx-hero-title">{{ c.title }}</text>
							<text class="hx-hero-level" v-if="levelText">{{ levelText }}</text>
						</view>
					</view>
					<view class="hx-card paper">
						<hx-title title="项目简介" icon="scroll" />
						<text class="hx-text">{{ c.summary }}</text>
						<rich-text v-if="c.body" class="hx-rich" :nodes="c.body" />
						<text class="hx-caption" v-if="c.ext && c.ext.inheritor">代表性传承人：{{ c.ext.inheritor }}</text>
					</view>
					<view class="hx-card" v-if="byType.STORY.length || byType.TIP.length">
						<hx-title title="传说故事" icon="scroll" v-if="byType.STORY.length" />
						<view class="hx-stories">
							<view class="hx-story" v-for="s in byType.STORY" :key="s.id" @click="preview(s.image, byType.STORY)">
								<hx-img :src="s.image" width="100%" height="148rpx" radius="12rpx" :text="s.title" />
								<text class="hx-story-title">{{ s.title }}</text>
								<text class="hx-story-text">{{ s.text }}</text>
							</view>
						</view>
						<view class="hx-tip green" v-for="t in byType.TIP" :key="t.id">
							<image class="hx-tip-icon" src="/static/hometown/sec-sprout.png" mode="aspectFit" />
							<text class="hx-tip-text">{{ t.text || t.title }}</text>
						</view>
					</view>
					<view class="hx-card paper" v-if="byType.PROTECT.length">
						<hx-title title="保护传承" icon="temple" />
						<text class="hx-text" v-if="c.ext && c.ext.protect_text">{{ c.ext.protect_text }}</text>
						<view class="hx-protects">
							<view class="hx-protect" v-for="(p, i) in byType.PROTECT" :key="p.id">
								<image class="hx-protect-icon" :src="p.image || protectIcon(i)" mode="aspectFit" />
								<text class="hx-protect-title">{{ p.title }}</text>
								<text class="hx-protect-text" v-if="p.text">{{ p.text }}</text>
							</view>
						</view>
					</view>
				</block>

				<!-- ===================== 图文（由来 / 村史村志 / 风貌等） ===================== -->
				<block v-else>
					<view class="hx-hero" v-if="c.cover_image">
						<hx-img :src="c.cover_image" width="702rpx" height="240rpx" radius="24rpx" />
						<view class="hx-hero-mask">
							<text class="hx-hero-title">{{ c.subtitle || c.title }}</text>
							<text class="hx-hero-sub" v-if="c.subtitle">{{ c.title }}</text>
						</view>
					</view>
					<view class="hx-card hx-quote-card" v-if="c.quote">
						<image class="hx-corner tr" src="/static/hometown/leaf2.png" mode="aspectFit" />
						<hx-title :title="(c.ext && c.ext.quote_title) || '名称由来'" icon="scroll" />
						<view class="hx-quote">
							<image class="hx-quote-mark l" src="/static/hometown/quote-l.png" mode="aspectFit" />
							<text class="hx-quote-text">{{ c.quote }}</text>
							<image class="hx-quote-mark r" src="/static/hometown/quote-r.png" mode="aspectFit" />
						</view>
					</view>
					<view class="hx-card" v-if="!c.quote && (c.body || c.summary)">
						<hx-title :title="(c.ext && c.ext.intro_title) || c.title" icon="scroll" />
						<text class="hx-text" v-if="!c.body">{{ c.summary }}</text>
						<rich-text v-else class="hx-rich" :nodes="c.body" />
					</view>
					<!-- 图文段落（左文右图） -->
					<view class="hx-card" v-for="sec in byType.SECTION" :key="sec.id">
						<hx-title :title="sec.title" icon="scroll" />
						<view class="hx-section">
							<text class="hx-section-text">{{ sec.text }}</text>
							<view class="hx-section-media" v-if="sec.image" @click="preview(sec.image)">
								<hx-img :src="sec.image" width="100%" height="220rpx" radius="14rpx" />
								<text class="hx-section-cap" v-if="sec.era_label">{{ sec.era_label }}</text>
							</view>
						</view>
					</view>
					<!-- 村志：时间节点 -->
					<view class="hx-card" v-if="byType.NODE.length">
						<hx-title :title="(c.ext && c.ext.node_title) || '发展历程'" icon="clock" />
						<view class="hx-timeline compact">
							<view class="hx-tl-node" v-for="it in byType.NODE" :key="it.id">
								<view class="hx-tl-dot"></view>
								<text class="hx-tl-title">{{ it.title }}</text>
								<text class="hx-tl-text" v-if="it.text">{{ it.text }}</text>
							</view>
						</view>
					</view>
					<!-- 村志：章节 -->
					<view class="hx-card" v-if="byType.CHAPTER.length">
						<hx-title title="村志目录" icon="book" />
						<view class="hx-chapter" v-for="ch in byType.CHAPTER" :key="ch.id" @click="toggle(ch)">
							<view class="hx-chapter-head">
								<view class="hx-chapter-bar"></view>
								<text class="hx-chapter-title">{{ ch.title }}</text>
								<image class="hx-chapter-arrow" :class="{ open: open[ch.id] }" src="/static/hometown/arrow.png" mode="aspectFit" />
							</view>
							<text class="hx-chapter-text" v-if="open[ch.id]">{{ ch.text }}</text>
						</view>
					</view>
					<!-- 影像 -->
					<view class="hx-card" v-if="byType.PHOTO.length">
						<hx-title title="历史影像" icon="photo" more="查看更多" @more="preview(byType.PHOTO[0].image, byType.PHOTO)" />
						<scroll-view scroll-x class="hx-hscroll hx-bleed" :show-scrollbar="false" @scroll="onPhotoScroll">
							<view class="hx-photo" v-for="ph in byType.PHOTO" :key="ph.id" @click="preview(ph.image, byType.PHOTO)">
								<hx-img :src="ph.image" width="200rpx" height="132rpx" radius="12rpx" :text="ph.title" />
								<text class="hx-photo-cap">{{ ph.title }}</text>
							</view>
							<view class="hx-hscroll-end"></view>
						</scroll-view>
						<view class="hx-dots" v-if="byType.PHOTO.length > 2">
							<view class="hx-dot" v-for="n in byType.PHOTO.length" :key="n" :class="{ on: n - 1 === photoDot }"></view>
						</view>
					</view>
					<!-- 文化地标 -->
					<view class="hx-card" v-if="byType.LANDMARK.length">
						<hx-title title="文化地标" icon="temple" />
						<view class="hx-grid2">
							<view class="hx-landmark" v-for="lm in byType.LANDMARK" :key="lm.id" @click="tapLandmark(lm)">
								<hx-img :src="lm.image" width="100%" height="200rpx" radius="14rpx" :text="lm.title" />
								<text class="hx-landmark-name">{{ lm.title }}</text>
							</view>
						</view>
					</view>
				</block>

				<!-- 附件 -->
				<view class="hx-card" v-if="c.attachments && c.attachments.length">
					<hx-title title="附件" icon="book" />
					<view class="hx-att" v-for="(a, i) in c.attachments" :key="i" @click="openFile(a)">
						<uni-icons type="paperclip" size="16" color="#2B6E37" />
						<text>{{ a.name || ('附件' + (i + 1)) }}</text>
						<text class="hx-att-size" v-if="a.size">{{ fileSize(a.size) }}</text>
					</view>
				</view>

				<view class="hx-revision" v-if="c.revision">本公示发布后修改过 {{ c.revision.count }} 次，最近一次 {{ c.revision.last_at }}<text v-if="c.revision.reason">，原因：{{ c.revision.reason }}</text></view>

				<view class="hx-meta">
					<text v-if="c.publisher">{{ c.publisher }}</text>
					<text v-if="c.publish_at">{{ c.publish_at }}</text>
					<text>浏览 {{ c.view_count || 0 }}</text>
				</view>
			</view>
		</block>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openPage, contentUrl, toast, sharePath } from '@/common/hometown.js'

	const CHANNELS = [
		{ code: 'HOME', name: '我的家乡', open: true },
		{ code: 'INVEST', name: '产业招商', open: true },
		{ code: 'CONVENIENCE', name: '便民服务', open: true },
		{ code: 'GOODS', name: '好物直达', open: true },
		{ code: 'AGRI', name: '农技在线', open: false }
	]
	const TYPES = ['NODE', 'HIGHLIGHT', 'STORY', 'PHOTO', 'CHAPTER', 'LANDMARK', 'PROTECT', 'TIP', 'SECTION']
	const NAV_TITLE = { HERITAGE: '非遗详情', PERSON: '人物详情' }
	const PROTECT_ICONS = ['sec-book', 'sec-knot', 'sec-scroll']

	/** 内容详情：按模板 ARTICLE / TIMELINE / PERSON / PLACE / HERITAGE 渲染 */
	export default {
		data() {
			return { id: 0, crumb: '', d: null, loading: false, error: '', open: {}, photoDot: 0, channels: CHANNELS }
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
				return NAV_TITLE[this.c.template] || this.c.title || this.crumb || '详情'
			},
			/** 村级页面面包屑带上当前栏目（效果图 村01/村04），镇级详情不带 */
			crumbTail() {
				return this.d && this.d.region && this.d.region.level >= 5 ? (this.crumb || this.c.title) : ''
			},
			extra() {
				return (this.c.ext && this.c.ext.slogan) || ''
			},
			levelText() {
				const e = this.c.ext || {}
				return e.level_full || e.level_text || ''
			},
			infoRows() {
				const e = this.c.ext || {}
				const rows = []
				if (e.open_time) rows.push({ k: '开放时间', v: e.open_time, icon: 'clock' })
				if (e.ticket) rows.push({ k: '门票', v: e.ticket, icon: 'ticket' })
				if (e.phone) rows.push({ k: '电话', v: e.phone, icon: 'phone' })
				if (this.c.address) rows.push({ k: '地址', v: this.c.address, icon: 'pin' })
				return rows
			}
		},
		onLoad(e) {
			this.id = parseInt((e && e.id) || 0) || 0
			this.crumb = e && e.crumb ? decodeURIComponent(e.crumb) : ''
			this.load()
		},
		onShareAppMessage() {
			return { title: this.c.title || '我的家乡', path: sharePath('/pages/hometown/content?id=' + this.id), imageUrl: this.c.cover_image || '' }
		},
		methods: {
			load() {
				this.loading = true
				this.error = ''
				hxGet('Content&met=detail', { id: this.id }).then(d => {
					this.d = d
				}).catch(e => {
					this.error = (e && e.msg) || '加载失败'
				}).finally(() => {
					this.loading = false
				})
			},
			/** 村志目录：有正文的章节就地展开，未整理的给出提示 */
			toggle(ch) {
				if (!ch.text) {
					toast('「' + ch.title + '」正在整理中')
					return
				}
				this.$set(this.open, ch.id, !this.open[ch.id])
			},
			go(id) {
				openPage(contentUrl(id))
			},
			onPhotoScroll(e) {
				this.photoDot = Math.min(this.byType.PHOTO.length - 1, Math.round(e.detail.scrollLeft / uni.upx2px(214)))
			},
			protectIcon(i) {
				return '/static/hometown/' + PROTECT_ICONS[i % PROTECT_ICONS.length] + '.png'
			},
			tapLandmark(lm) {
				if (lm.ref_content_id > 0) this.go(lm.ref_content_id)
				else this.preview(lm.image)
			},
			/** 大图预览：传入同组子项时可左右滑动 */
			preview(img, group) {
				if (!img) return
				const urls = (group || []).map(g => g.image).filter(Boolean)
				uni.previewImage({ current: img, urls: urls.length ? urls : [img] })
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
			fileSize(n) {
				n = parseInt(n) || 0
				return n >= 1048576 ? (n / 1048576).toFixed(1) + 'MB' : Math.max(1, Math.round(n / 1024)) + 'KB'
			},
			openFile(a) {
				if (!a || !a.url) return
				const ext = (a.ext || a.url.split('?')[0].split('.').pop() || '').toLowerCase()
				if (['jpg', 'jpeg', 'png', 'gif'].indexOf(ext) > -1) {
					const imgs = this.c.attachments.filter(x => /\.(jpe?g|png|gif)$/i.test(x.url.split('?')[0])).map(x => x.url)
					uni.previewImage({ urls: imgs, current: a.url })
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

	.hx-title-sub {
		font-size: $hx-fs-small;
		color: $hx-text-2;
	}

	.hx-card-deco {
		position: absolute;
		right: 16rpx;
		top: 8rpx;
		width: 120rpx;
		height: 70rpx;
		opacity: .5;

		&.bottom {
			top: auto;
			bottom: 0;
			right: 0;
			width: 200rpx;
			height: 100rpx;
			opacity: .35;
		}
	}

	/* 头图 */
	.hx-hero {
		position: relative;
		margin-bottom: 20rpx;
		border-radius: $hx-radius;
		overflow: hidden;
		box-shadow: 0 6rpx 20rpx rgba(30, 60, 35, .12);
	}

	.hx-hero-mask {
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		padding: 60rpx 28rpx 22rpx;
		display: flex;
		flex-direction: column;
		align-items: flex-start;
		background: linear-gradient(180deg, rgba(20, 60, 30, 0) 0%, rgba(20, 60, 30, .72) 100%);
	}

	.hx-hero-title {
		color: #fff;
		font-size: 44rpx;
		font-weight: bold;
		letter-spacing: 2rpx;
		text-shadow: 0 2rpx 8rpx rgba(0, 0, 0, .3);
	}

	.hx-hero-sub {
		margin-top: 6rpx;
		color: rgba(255, 255, 255, .95);
		font-size: $hx-fs-caption;
	}

	.hx-hero-level {
		margin-top: 10rpx;
		padding: 0 22rpx;
		height: 46rpx;
		line-height: 46rpx;
		border-radius: 23rpx;
		font-size: $hx-fs-caption;
		font-weight: bold;
		color: #fff;
		background: $hx-orange;
	}

	/* 人物 */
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

	/* 看点 */
	.hx-hl {
		display: inline-block;
		vertical-align: top;
		width: 176rpx;
		margin-right: 14rpx;
	}

	.hx-hl-name {
		display: block;
		margin-top: 10rpx;
		text-align: center;
		font-size: $hx-fs-caption;
		color: #2A2A2A;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	/* 游览信息 */
	.hx-info-row {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: flex-start;
		padding: 20rpx 0;
		font-size: $hx-fs-body;
		border-bottom: 1rpx solid #ECEEEA;

		&:last-of-type {
			border-bottom: none;
		}

		.k {
			flex: none;
			width: 150rpx;
			margin-left: 14rpx;
			color: $hx-text-1;
		}

		.v {
			flex: 1;
			min-width: 0;
			color: $hx-text-2;
			line-height: 1.5;
		}
	}

	.hx-info-icon {
		flex: none;
		width: 36rpx;
		height: 36rpx;
		margin-top: 2rpx;
	}

	.hx-btn-card {
		padding: 20rpx;
	}

	.hx-btn-card .hx-main-btn {
		margin: 0;
	}

	.hx-main-btn-icon {
		width: 36rpx;
		height: 36rpx;
	}

	/* 非遗故事 */
	.hx-stories {
		display: flex;
		justify-content: space-between;
	}

	.hx-story {
		width: 31.5%;
		display: flex;
		flex-direction: column;
	}

	.hx-story-title {
		margin-top: 12rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
		color: $hx-green-text;
	}

	.hx-story-text {
		margin-top: 4rpx;
		font-size: $hx-fs-small;
		color: $hx-text-2;
		line-height: 1.55;
	}

	.hx-protects {
		display: flex;
		justify-content: space-between;
		margin-top: 18rpx;
	}

	.hx-protect {
		width: 31.5%;
		padding: 22rpx 10rpx;
		border-radius: 16rpx;
		background: rgba(255, 255, 255, .6);
		border: 1rpx solid $hx-culture-border;
		box-sizing: border-box;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.hx-protect-icon {
		width: 72rpx;
		height: 72rpx;
	}

	.hx-protect-title {
		margin-top: 10rpx;
		font-size: $hx-fs-caption;
		font-weight: bold;
		color: #3B2E1A;
		text-align: center;
	}

	.hx-protect-text {
		margin-top: 4rpx;
		font-size: $hx-fs-small;
		color: $hx-text-2;
		text-align: center;
	}

	/* 名称由来 */
	.hx-quote-card {
		padding-bottom: 36rpx;
	}

	.hx-corner {
		position: absolute;
		width: 90rpx;
		height: 60rpx;
		opacity: .45;

		&.tr {
			right: 18rpx;
			top: 14rpx;
		}
	}

	.hx-quote {
		position: relative;
		padding: 0 20rpx 0 52rpx;
	}

	.hx-quote-mark {
		position: absolute;
		width: 36rpx;
		height: 36rpx;

		&.l {
			left: 0;
			top: 4rpx;
		}

		&.r {
			right: -6rpx;
			bottom: -26rpx;
		}
	}

	.hx-quote-text {
		font-size: $hx-fs-body;
		line-height: 1.8;
		color: #2A2A2A;
	}

	/* 图文段落 */
	.hx-section {
		display: flex;
		align-items: center;
	}

	.hx-section-text {
		flex: 1;
		min-width: 0;
		font-size: $hx-fs-caption;
		line-height: 1.85;
		color: #333;
	}

	.hx-section-media {
		flex: none;
		width: 340rpx;
		margin-left: 22rpx;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	.hx-section-cap {
		margin-top: 10rpx;
		font-size: $hx-fs-small;
		color: $hx-text-2;
	}

	/* 村志目录 */
	.hx-chapter {
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEEEA;

		&:last-child {
			border-bottom: none;
		}
	}

	.hx-chapter-head {
		display: flex;
		align-items: center;
	}

	.hx-chapter-bar {
		flex: none;
		width: 6rpx;
		height: 30rpx;
		border-radius: 3rpx;
		margin-right: 18rpx;
		background: $hx-green-text;
	}

	.hx-chapter-title {
		flex: 1;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.hx-chapter-arrow {
		width: 26rpx;
		height: 26rpx;
		transition: transform .2s;

		&.open {
			transform: rotate(90deg);
		}
	}

	.hx-chapter-text {
		display: block;
		margin: 14rpx 0 0 24rpx;
		font-size: $hx-fs-caption;
		line-height: 1.8;
		color: #444;
	}

	/* 影像 */
	.hx-photo {
		position: relative;
		display: inline-block;
		vertical-align: top;
		width: 200rpx;
		margin-right: 14rpx;
		border-radius: 12rpx;
		overflow: hidden;
	}

	.hx-photo-cap {
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		padding: 18rpx 10rpx 8rpx;
		font-size: 20rpx;
		color: #fff;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		background: linear-gradient(180deg, rgba(0, 0, 0, 0), rgba(0, 0, 0, .55));
	}

	.hx-dots {
		display: flex;
		justify-content: center;
		margin-top: 18rpx;
	}

	.hx-dot {
		width: 10rpx;
		height: 10rpx;
		border-radius: 5rpx;
		margin: 0 5rpx;
		background: #D5D8D4;

		&.on {
			width: 28rpx;
			background: $mainColor;
		}
	}

	/* 文化地标 */
	.hx-landmark {
		width: 48.5%;
	}

	.hx-landmark-name {
		display: block;
		margin-top: 12rpx;
		text-align: center;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.hx-att-size {
		margin-left: 12rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.hx-revision {
		margin: 0 4rpx 20rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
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
		padding: 24rpx 0 0;
		font-size: $hx-fs-caption;
		color: $hx-text-3;

		text {
			margin: 0 12rpx;
		}
	}
</style>
