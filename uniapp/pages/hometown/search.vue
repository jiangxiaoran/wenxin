<template>
	<view class="hx-page">
		<hx-nav title="搜索结果" />
		<view class="hx-shead">
			<view class="hx-sbox">
				<image class="hx-sicon" src="/static/hometown/search.png" mode="aspectFit" />
				<input class="hx-sinput" v-model="kw" placeholder="搜索镇街/村庄/服务/商品" placeholder-class="hx-ph" confirm-type="search" :focus="!kw" maxlength="30" @confirm="search" />
				<view class="hx-sclear" v-if="kw" @click="kw = ''"><text>×</text></view>
				<view class="hx-sbtn" @click="search">搜索</view>
			</view>
			<view class="hx-stabs">
				<view class="hx-stab" v-for="t in tabs" :key="t.key" :class="{ on: type === t.key }" @click="pick(t.key)">
					<text>{{ t.name }}</text>
					<view class="hx-stab-line" v-if="type === t.key"></view>
				</view>
			</view>
		</view>

		<view class="hx-body">
			<view class="hx-empty" v-if="!searched">输入关键词，查找镇街、村庄、服务和商品</view>
			<uni-load-more v-else-if="loading" status="loading" />
			<view class="hx-empty" v-else-if="res && res.total === 0">没有找到「{{ res.keyword }}」相关结果</view>

			<block v-if="res && !loading">
				<!-- 镇街 + 村庄 -->
				<block v-for="g in regionGroups" :key="g.key">
					<block v-if="show(g.key) && cnt(g.key) > 0">
						<view class="hx-ghead">
							<image class="hx-gicon" :src="'/static/hometown/grp-' + g.icon + '.png'" mode="aspectFit" />
							<text class="hx-gname">{{ g.name }}</text>
							<text class="hx-gcount">共 {{ res.groups[g.key].total }} 条结果</text>
						</view>
						<view class="hx-card hx-ritem" v-for="r in res.groups[g.key].items" :key="r.id" @click="goRegion(r.id)">
							<hx-img :src="r.cover_image" width="200rpx" height="136rpx" radius="14rpx" :text="r.name" />
							<view class="hx-ritem-body">
								<text class="hx-ritem-name">{{ r.name }}</text>
								<text class="hx-ritem-loc" v-if="r.location">{{ g.key === 'village' ? '所属镇街：' : '' }}{{ r.location }}</text>
								<view class="hx-ritem-tags" v-if="r.tags.length">
									<text class="hx-mtag" v-for="t in r.tags.slice(0, 2)" :key="t.id" :style="{ color: t.text_color, background: t.bg_color }">{{ t.name }}</text>
								</view>
							</view>
						</view>
					</block>
				</block>

				<!-- 服务 -->
				<block v-if="show('service') && cnt('service') > 0">
					<view class="hx-ghead">
						<image class="hx-gicon" src="/static/hometown/grp-service.png" mode="aspectFit" />
						<text class="hx-gname">服务</text>
						<text class="hx-gcount">共 {{ res.groups.service.total }} 条结果</text>
					</view>
					<view class="hx-card hx-list-card">
						<view class="hx-sitem" v-for="s in res.groups.service.items" :key="s.kind + s.id" @click="tapService(s)">
							<view class="hx-sitem-icon">
								<image :src="s.icon || '/static/hometown/ent-building.png'" mode="aspectFit" :class="{ tint: !s.icon }" />
							</view>
							<text class="hx-sitem-name">{{ s.name }}</text>
							<image class="hx-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
						</view>
					</view>
				</block>

				<!-- 商品 -->
				<block v-if="show('goods') && cnt('goods') > 0">
					<view class="hx-ghead">
						<image class="hx-gicon" src="/static/hometown/grp-goods.png" mode="aspectFit" />
						<text class="hx-gname">商品</text>
						<text class="hx-gcount">共 {{ res.groups.goods.total }} 条结果</text>
					</view>
					<view class="hx-card hx-good" v-for="gd in res.groups.goods.items" :key="gd.product_id" @click="goGoods(gd.product_id)">
						<hx-img :src="gd.image" width="160rpx" height="136rpx" radius="14rpx" :text="gd.name" />
						<view class="hx-good-body">
							<text class="hx-good-name">{{ gd.name }}</text>
							<text class="hx-good-price">¥{{ gd.price }}</text>
						</view>
					</view>
				</block>

				<!-- 文化内容（仅「全部」中显示） -->
				<block v-if="type === 'all' && cnt('content') > 0">
					<view class="hx-ghead">
						<image class="hx-gicon" src="/static/hometown/grp-content.png" mode="aspectFit" />
						<text class="hx-gname">文化内容</text>
						<text class="hx-gcount">共 {{ res.groups.content.total }} 条结果</text>
					</view>
					<view class="hx-card hx-list-card">
						<view class="hx-sitem" v-for="c in res.groups.content.items" :key="c.id" @click="goContent(c)">
							<view class="hx-sitem-main">
								<text class="hx-sitem-name">{{ c.title }}</text>
								<text class="hx-sitem-sub">{{ c.region_name }} · {{ c.column_name }}</text>
							</view>
							<image class="hx-arrow" src="/static/hometown/arrow.png" mode="aspectFit" />
						</view>
					</view>
				</block>
			</block>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, openLink, openPage, regionUrl, contentUrl, toast } from '@/common/hometown.js'

	/** 全局搜索：全部 / 镇街 / 村庄 / 服务 / 商品 */
	export default {
		data() {
			return {
				kw: '', type: 'all', regionId: 0, res: null, loading: false, searched: false,
				tabs: [
					{ key: 'all', name: '全部' },
					{ key: 'town', name: '镇街' },
					{ key: 'village', name: '村庄' },
					{ key: 'service', name: '服务' },
					{ key: 'goods', name: '商品' }
				],
				regionGroups: [
					{ key: 'town', name: '镇街', icon: 'town' },
					{ key: 'village', name: '村庄', icon: 'village' }
				]
			}
		},
		onLoad(e) {
			e = e || {}
			this.regionId = parseInt(e.region_id || 0) || 0
			if (e.kw) {
				this.kw = decodeURIComponent(e.kw)
				this.search()
			}
		},
		methods: {
			cnt(key) {
				const g = this.res && this.res.groups && this.res.groups[key]
				return g ? g.total : 0
			},
			show(key) {
				return this.type === 'all' || this.type === key
			},
			pick(key) {
				this.type = key
				if (this.searched) this.search()
			},
			search() {
				const kw = (this.kw || '').trim()
				if (!kw) {
					toast('请输入关键词')
					return
				}
				this.searched = true
				this.loading = true
				hxGet('Search&met=all', { kw, type: this.type, region_id: this.regionId }).then(d => {
					this.res = d
				}).catch(e => {
					this.res = null
					toast(e && e.msg)
				}).finally(() => {
					this.loading = false
				})
			},
			goRegion(id) {
				openPage(regionUrl(id))
			},
			goGoods(id) {
				openPage('/pages/goods/detail?product_id=' + id)
			},
			goContent(c) {
				openPage(contentUrl(c.id, c.column_name))
			},
			tapService(s) {
				openLink(this, s.link_type, s.link_value, s.need_login)
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-shead {
		padding: 16rpx $hx-gap 0;
	}

	.hx-sbox {
		display: flex;
		align-items: center;
		height: 84rpx;
		padding: 0 8rpx 0 28rpx;
		border-radius: 42rpx;
		background: rgba(255, 255, 255, .95);
		box-shadow: 0 4rpx 16rpx rgba(48, 72, 52, .07);
	}

	.hx-sicon {
		width: 36rpx;
		height: 36rpx;
	}

	.hx-sinput {
		flex: 1;
		min-width: 0;
		margin: 0 12rpx;
		font-size: $hx-fs-h3;
	}

	.hx-ph {
		color: #A0A4A0;
	}

	.hx-sclear {
		width: 40rpx;
		height: 40rpx;
		line-height: 36rpx;
		margin-right: 12rpx;
		text-align: center;
		border-radius: 50%;
		background: #D8DBD7;
		color: #fff;
		font-size: 30rpx;
	}

	.hx-sbtn {
		width: 128rpx;
		height: 68rpx;
		line-height: 68rpx;
		text-align: center;
		border-radius: 34rpx;
		background: linear-gradient(180deg, #3E9A52 0%, #2E7F41 100%);
		color: #fff;
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-stabs {
		display: flex;
		margin-top: 12rpx;
	}

	.hx-stab {
		position: relative;
		height: 80rpx;
		line-height: 80rpx;
		margin-right: 48rpx;
		font-size: $hx-fs-tab;
		color: #6E736E;

		&.on {
			color: $hx-green-text;
			font-weight: bold;
		}
	}

	.hx-stab-line {
		position: absolute;
		left: 50%;
		bottom: 6rpx;
		width: 44rpx;
		height: 6rpx;
		margin-left: -22rpx;
		border-radius: 3rpx;
		background: $hx-green-text;
	}

	.hx-ghead {
		display: flex;
		align-items: center;
		padding: 16rpx 6rpx 18rpx;
	}

	.hx-gicon {
		width: 48rpx;
		height: 48rpx;
	}

	.hx-gname {
		margin-left: 14rpx;
		font-size: $hx-fs-h2;
		font-weight: bold;
		color: $hx-green-text;
	}

	.hx-gcount {
		margin-left: auto;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.hx-ritem {
		display: flex;
		align-items: center;
		padding: 20rpx;
	}

	.hx-ritem-body {
		flex: 1;
		min-width: 0;
		margin-left: 24rpx;
		display: flex;
		flex-direction: column;
		align-items: flex-start;
	}

	.hx-ritem-name {
		font-size: $hx-fs-h2;
		font-weight: bold;
	}

	.hx-ritem-loc {
		margin-top: 6rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-ritem-tags {
		margin-top: 10rpx;
	}

	.hx-mtag {
		display: inline-block;
		height: 40rpx;
		line-height: 40rpx;
		padding: 0 14rpx;
		margin-right: 8rpx;
		border-radius: 6rpx;
		font-size: $hx-fs-small;
	}

	.hx-list-card {
		padding-top: 4rpx;
		padding-bottom: 4rpx;
	}

	.hx-sitem {
		display: flex;
		align-items: center;
		padding: 22rpx 0;
		border-bottom: 1rpx solid #ECEEEA;

		&:last-child {
			border-bottom: none;
		}
	}

	.hx-sitem-icon {
		flex: none;
		width: 80rpx;
		height: 80rpx;
		margin-right: 24rpx;
		border-radius: 16rpx;
		background: #E3EFE0;
		display: flex;
		align-items: center;
		justify-content: center;

		image {
			width: 48rpx;
			height: 48rpx;
		}

		.tint {
			filter: brightness(0) saturate(100%) invert(31%) sepia(39%) saturate(800%) hue-rotate(83deg) brightness(92%);
		}
	}

	.hx-sitem-main {
		flex: 1;
		min-width: 0;
		display: flex;
		flex-direction: column;
	}

	.hx-sitem-name {
		flex: 1;
		min-width: 0;
		font-size: $hx-fs-body;
		color: $hx-text-1;
	}

	.hx-sitem-sub {
		margin-top: 4rpx;
		font-size: $hx-fs-small;
		color: $hx-text-3;
	}

	.hx-arrow {
		flex: none;
		width: 28rpx;
		height: 28rpx;
		opacity: .7;
	}

	.hx-good {
		display: flex;
		align-items: stretch;
		padding: 20rpx;
	}

	.hx-good-body {
		flex: 1;
		min-width: 0;
		margin-left: 24rpx;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		padding: 4rpx 0;
	}

	.hx-good-name {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		font-size: $hx-fs-body;
		line-height: 1.4;
		color: $hx-text-1;
	}

	.hx-good-price {
		font-size: 34rpx;
		font-weight: bold;
		color: $hx-green-price;
	}
</style>
