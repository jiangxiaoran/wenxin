<template>
	<view class="page">
		<!-- 顶区：搜索 + 一级分类 -->
		<view class="top">
			<view class="search-row">
				<view class="search" @click="focusSearch">
					<image class="search-ico" src="/static/icon/search.png" mode="aspectFit" />
					<input
						class="search-input"
						type="text"
						confirm-type="search"
						:value="keyword"
						placeholder="搜索空调 / 安装 / 保洁"
						placeholder-class="ph"
						@input="onSearchInput"
						@confirm="reloadItems"
					/>
					<view v-if="keyword" class="clear" @click.stop="clearSearch">清除</view>
				</view>
				<view class="orders-link" @click="goOrders">订单</view>
			</view>
			<scroll-view scroll-x class="top-cats" :show-scrollbar="false">
				<view
					v-for="(c, idx) in topCats"
					:key="c.id"
					class="top-cat"
					:class="{ active: idx === topIndex }"
					@click="selectTop(idx)"
				>
					<view class="orb" :class="'orb-' + (idx % 5)">
						<image v-if="c.icon && isUrl(c.icon)" class="orb-img" :src="c.icon" mode="aspectFill" />
						<text v-else class="orb-em">{{ catEmoji(c.name, idx) }}</text>
					</view>
					<text class="top-name">{{ c.name }}</text>
				</view>
			</scroll-view>
		</view>

		<!-- 左二级 + 右商品 -->
		<view class="main">
			<scroll-view scroll-y class="side">
				<view
					v-for="(s, idx) in sideCats"
					:key="s.id"
					class="side-item"
					:class="{ active: idx === sideIndex }"
					@click="selectSide(idx)"
				>{{ s.name }}</view>
			</scroll-view>
			<scroll-view scroll-y class="right" @scrolltolower="noop">
				<view class="hint">{{ hintText }}</view>
				<view class="sect-title">
					<text>{{ sectionTitle }}</text>
					<text class="cnt">共 {{ items.length }} 项服务</text>
				</view>
				<view v-if="loading" class="empty">加载中…</view>
				<view v-else-if="!items.length" class="empty">暂无匹配服务<br />试试「安装」「清洗」</view>
				<view v-else class="grid">
					<view
						v-for="it in items"
						:key="it.id"
						class="product"
						@click="goDetail(it.id)"
					>
						<view class="art">
							<image
								v-if="it.cover_image"
								class="cover"
								:src="it.cover_image"
								mode="aspectFill"
							/>
							<text v-else class="em">{{ itemEmoji(it.service_name) }}</text>
						</view>
						<view class="prod-name">{{ it.service_name }}</view>
						<view class="prod-price">
							<text class="yen">¥</text>
							<text class="num">{{ it.base_price_yuan }}</text>
							<text class="suf"> 起</text>
						</view>
					</view>
				</view>
			</scroll-view>
		</view>
	</view>
</template>

<script>
const TOP_EMOJI = ['🧰', '🧺', '🪣', '🏠', '🪠', '❄️', '🔌', '🧹']
const NAME_EMOJI = [
	[/空调/, '❄️'], [/洗衣/, '🫧'], [/冰箱/, '🧊'], [/热水/, '🚿'], [/油烟/, '🍳'],
	[/燃气|灶/, '🔥'], [/电视/, '📺'], [/保洁|清洁|清洗/, '🧹'], [/疏通|马桶/, '🚽'],
	[/打孔/, '🛠️'], [/安装/, '🧰'], [/维修/, '🔧'], [/防水|补漏/, '🛡️'], [/门/, '🚪']
]

export default {
	data() {
		return {
			tree: [],
			topIndex: 0,
			sideIndex: 0,
			items: [],
			loading: false,
			keyword: '',
			entryCategoryId: 0,
			searchTimer: null
		}
	},
	computed: {
		topCats() {
			return this.tree || []
		},
		currentTop() {
			return this.topCats[this.topIndex] || null
		},
		sideCats() {
			const top = this.currentTop
			if (!top) return []
			const children = top.children || []
			if (children.length) {
				return [{ id: top.id, name: '全部', _all: true }].concat(children)
			}
			return [{ id: top.id, name: '全部服务', _all: true }]
		},
		currentSide() {
			return this.sideCats[this.sideIndex] || null
		},
		sectionTitle() {
			if (this.keyword) return '搜索结果'
			return (this.currentSide && this.currentSide.name) || '服务'
		},
		hintText() {
			if (this.keyword) return '正在搜索「' + this.keyword + '」'
			return '⌄ 下滑查看更多服务'
		}
	},
	onLoad(q) {
		this.entryCategoryId = Number((q && (q.category_id || q.cid)) || 0)
		this.keyword = (q && q.keyword) ? String(q.keyword) : ''
		this.loadCategories().then(() => this.reloadItems())
	},
	onShow() {
		// 从首页再次带参进入时由 onLoad 处理；此处不强制刷新避免闪烁
	},
	methods: {
		noop() {},
		isUrl(s) {
			return typeof s === 'string' && (/^https?:\/\//.test(s) || s.indexOf('/') === 0)
		},
		catEmoji(name, idx) {
			for (let i = 0; i < NAME_EMOJI.length; i++) {
				if (NAME_EMOJI[i][0].test(name || '')) return NAME_EMOJI[i][1]
			}
			return TOP_EMOJI[idx % TOP_EMOJI.length]
		},
		itemEmoji(name) {
			for (let i = 0; i < NAME_EMOJI.length; i++) {
				if (NAME_EMOJI[i][0].test(name || '')) return NAME_EMOJI[i][1]
			}
			return '🧰'
		},
		focusSearch() {},
		onSearchInput(e) {
			this.keyword = (e.detail && e.detail.value) || ''
			clearTimeout(this.searchTimer)
			this.searchTimer = setTimeout(() => this.reloadItems(), 280)
		},
		clearSearch() {
			this.keyword = ''
			this.reloadItems()
		},
		selectTop(idx) {
			if (this.topIndex === idx) return
			this.topIndex = idx
			this.sideIndex = 0
			this.keyword = ''
			this.reloadItems()
		},
		selectSide(idx) {
			if (this.sideIndex === idx) return
			this.sideIndex = idx
			this.keyword = ''
			this.reloadItems()
		},
		applyEntryCategory() {
			const id = this.entryCategoryId
			if (!id || !this.tree.length) return
			for (let i = 0; i < this.tree.length; i++) {
				const top = this.tree[i]
				if (Number(top.id) === id) {
					this.topIndex = i
					this.sideIndex = 0
					return
				}
				const children = top.children || []
				for (let j = 0; j < children.length; j++) {
					if (Number(children[j].id) === id) {
						this.topIndex = i
						// side: 0=全部, 1..=children
						this.sideIndex = j + 1
						return
					}
				}
			}
		},
		loadCategories() {
			return this.$get('index.php?ctl=Service_Catalog&met=categories&typ=json', {})
				.then((res) => {
					const tree = (res && res.data && res.data.tree) || []
					if (tree.length) {
						this.tree = tree
					} else {
						// 兼容无树：扁平全挂一级
						const flat = (res && res.data && res.data.items) || []
						this.tree = flat.filter((c) => !c.parent_id || Number(c.parent_id) === 0).map((c) => ({
							id: c.id,
							name: c.name,
							icon: c.icon,
							children: flat.filter((x) => Number(x.parent_id) === Number(c.id))
						}))
					}
					this.applyEntryCategory()
				})
				.catch(() => {
					this.tree = []
				})
		},
		reloadItems() {
			const side = this.currentSide
			const top = this.currentTop
			const params = {}
			if (this.keyword) {
				params.keyword = this.keyword
				// 搜索时限定在当前一级（含二级），避免串类
				if (top && top.id) {
					params.category_id = top.id
					params.include_children = 1
				}
			} else if (side && side._all && top) {
				params.category_id = top.id
				params.include_children = 1
			} else if (side && side.id) {
				params.category_id = side.id
				params.include_children = 0
			}
			this.loading = true
			this.$get('index.php?ctl=Service_Catalog&met=items&typ=json', params)
				.then((res) => {
					this.items = (res && res.data && res.data.items) || []
				})
				.catch(() => {
					this.items = []
				})
				.finally(() => {
					this.loading = false
				})
		},
		goDetail(id) {
			uni.navigateTo({ url: '/pages/service/detail?id=' + id })
		},
		goOrders() {
			uni.navigateTo({ url: '/pages/service/orders' })
		}
	}
}
</script>

<style lang="scss" scoped>
$svc: #09bf8c;
$dark: #1e2927;
$gray: #818a8b;
$bg: #f6f6f6;

.page {
	min-height: 100vh;
	background: #fff;
	display: flex;
	flex-direction: column;
}
.top {
	flex: none;
	background: linear-gradient(115deg, #fff5e7 0%, #fff1f4 100%);
	padding-bottom: 8rpx;
}
.search-row {
	display: flex;
	align-items: center;
	padding: 16rpx 24rpx 8rpx;
	gap: 16rpx;
}
.search {
	flex: 1;
	min-width: 0;
	height: 72rpx;
	border: 3rpx solid #2cc6af;
	background: #fff;
	border-radius: 40rpx;
	display: flex;
	align-items: center;
	padding: 0 20rpx;
}
.search-ico {
	width: 32rpx;
	height: 32rpx;
	margin-right: 12rpx;
	flex: none;
}
.search-input {
	flex: 1;
	min-width: 0;
	font-size: 28rpx;
	color: $dark;
}
.ph { color: #c2c7c7; }
.clear {
	font-size: 22rpx;
	color: $svc;
	padding-left: 12rpx;
}
.orders-link {
	flex: none;
	font-size: 26rpx;
	font-weight: 600;
	color: $dark;
	padding: 12rpx 8rpx;
}
.top-cats {
	white-space: nowrap;
	padding: 20rpx 12rpx 24rpx;
	width: 100%;
}
.top-cat {
	display: inline-flex;
	flex-direction: column;
	align-items: center;
	width: 140rpx;
	vertical-align: top;
}
.orb {
	width: 100rpx;
	height: 100rpx;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	background: radial-gradient(circle at 27% 20%, #fff 0%, #e2f9f4 72%);
}
.orb-1 { background: linear-gradient(140deg, #e7f8ff, #cce6ff); }
.orb-2 { background: linear-gradient(140deg, #e7fff7, #a3eee0); }
.orb-3 { background: linear-gradient(140deg, #f3f7ff, #c9e3ff); }
.orb-4 { background: linear-gradient(140deg, #fff8e9, #d4ebff); }
.orb-img {
	width: 100%;
	height: 100%;
	border-radius: 50%;
}
.orb-em { font-size: 48rpx; line-height: 1; }
.top-cat.active .orb {
	outline: 4rpx solid $svc;
	outline-offset: 4rpx;
}
.top-name {
	margin-top: 14rpx;
	font-size: 24rpx;
	font-weight: 650;
	color: $dark;
	line-height: 40rpx;
	max-width: 130rpx;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
.top-cat.active .top-name {
	background: $svc;
	color: #fff;
	padding: 0 12rpx;
	border-radius: 24rpx;
}
.main {
	flex: 1;
	display: flex;
	min-height: 0;
	height: calc(100vh - 280rpx);
}
.side {
	width: 180rpx;
	flex: none;
	background: $bg;
	height: 100%;
}
.side-item {
	min-height: 110rpx;
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 12rpx 8rpx;
	text-align: center;
	font-size: 26rpx;
	color: #727777;
	position: relative;
	box-sizing: border-box;
}
.side-item.active {
	background: #fff;
	color: #202828;
	font-weight: 700;
}
.side-item.active::before {
	content: '';
	position: absolute;
	left: 0;
	top: 50%;
	transform: translateY(-50%);
	width: 6rpx;
	height: 40rpx;
	border-radius: 0 6rpx 6rpx 0;
	background: $svc;
}
.right {
	flex: 1;
	min-width: 0;
	height: 100%;
	padding: 12rpx 16rpx 48rpx;
	box-sizing: border-box;
	background: #fff;
}
.hint {
	text-align: center;
	font-size: 20rpx;
	color: #adb4b3;
	margin: 4rpx 0 16rpx;
}
.sect-title {
	display: flex;
	justify-content: space-between;
	align-items: center;
	font-size: 28rpx;
	font-weight: 700;
	margin: 0 4rpx 20rpx;
	color: $dark;
}
.cnt {
	font-size: 22rpx;
	color: #a0a8a6;
	font-weight: 400;
}
.grid {
	display: flex;
	flex-wrap: wrap;
	margin: 0 -8rpx;
}
.product {
	width: 33.33%;
	padding: 0 8rpx 28rpx;
	box-sizing: border-box;
	text-align: center;
}
.art {
	height: 140rpx;
	display: flex;
	align-items: center;
	justify-content: center;
	background: radial-gradient(ellipse at 50% 70%, #f4f7f7 0%, #fff 70%);
	border-radius: 12rpx;
	overflow: hidden;
}
.cover {
	width: 100%;
	height: 100%;
}
.em { font-size: 64rpx; line-height: 1; }
.prod-name {
	font-size: 24rpx;
	line-height: 1.45;
	color: #666f70;
	min-height: 68rpx;
	padding-top: 8rpx;
	overflow: hidden;
	display: -webkit-box;
	-webkit-line-clamp: 2;
	-webkit-box-orient: vertical;
}
.prod-price {
	margin-top: 4rpx;
	color: #e86d47;
	font-size: 22rpx;
}
.prod-price .yen { font-size: 20rpx; }
.prod-price .num { font-size: 28rpx; font-weight: 700; }
.prod-price .suf { color: #a0a8a6; font-size: 20rpx; }
.empty {
	text-align: center;
	padding: 120rpx 20rpx;
	color: #a0aaa8;
	font-size: 26rpx;
	line-height: 1.7;
	width: 100%;
}
</style>
