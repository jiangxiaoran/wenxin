<template>
	<view class="hx-page">
		<hx-nav title="搜索结果" />
		<view class="hx-sbar">
			<view class="hx-sbox">
				<uni-icons type="search" size="18" color="#999" />
				<input class="hx-sinput" v-model="kw" placeholder="搜索镇街/村庄/服务/商品" confirm-type="search" :focus="!kw" maxlength="30" @confirm="search" />
				<uni-icons v-if="kw" type="clear" size="16" color="#bbb" @click="kw = ''" />
			</view>
			<view class="hx-sbtn" @click="search">搜索</view>
		</view>
		<view class="hx-stabs">
			<text class="hx-stab" v-for="t in tabs" :key="t.key" :class="{ on: type === t.key }" @click="pick(t.key)">{{ t.name }}</text>
		</view>

		<view class="hx-body">
			<view class="hx-empty" v-if="!searched">输入关键词，查找镇街、村庄、服务和商品</view>
			<uni-load-more v-else-if="loading" status="loading" />
			<view class="hx-empty" v-else-if="res && res.total === 0">没有找到「{{ res.keyword }}」相关结果</view>

			<block v-if="res && !loading">
				<!-- 镇街 + 村庄 -->
				<block v-for="g in regionGroups" :key="g.key">
					<view class="hx-card" v-if="show(g.key) && cnt(g.key) > 0">
						<view class="hx-ghead">
							<view class="hx-gicon" :style="{ background: g.color }"><text>{{ g.name.slice(0, 1) }}</text></view>
							<text class="hx-gname">{{ g.name }}</text>
							<text class="hx-gcount">共 {{ res.groups[g.key].total }} 条结果</text>
						</view>
						<view class="hx-ritem" v-for="r in res.groups[g.key].items" :key="r.id" @click="goRegion(r.id)">
							<hx-img :src="r.cover_image" width="180rpx" height="120rpx" radius="12rpx" :text="r.name" />
							<view class="hx-ritem-body">
								<text class="hx-ritem-name">{{ r.name }}</text>
								<text class="hx-ritem-loc">{{ r.location }}</text>
								<view>
									<text class="hx-mtag" v-for="t in r.tags.slice(0, 2)" :key="t.id" :style="{ color: t.text_color, background: t.bg_color }">{{ t.name }}</text>
								</view>
							</view>
						</view>
					</view>
				</block>

				<!-- 服务 -->
				<view class="hx-card" v-if="show('service') && cnt('service') > 0">
					<view class="hx-ghead">
						<view class="hx-gicon" style="background:#4C7BE0"><text>服</text></view>
						<text class="hx-gname">服务</text>
						<text class="hx-gcount">共 {{ res.groups.service.total }} 条结果</text>
					</view>
					<view class="hx-sitem" v-for="s in res.groups.service.items" :key="s.kind + s.id" @click="tapService(s)">
						<view class="hx-sitem-icon" :style="{ background: s.icon_bg || '#2EA353' }">
							<image v-if="s.icon" :src="s.icon" mode="aspectFit" />
							<text v-else>{{ s.name.slice(0, 1) }}</text>
						</view>
						<text class="hx-sitem-name">{{ s.name }}</text>
						<uni-icons type="arrowright" size="14" color="#bbb" />
					</view>
				</view>

				<!-- 商品 -->
				<view class="hx-card" v-if="show('goods') && cnt('goods') > 0">
					<view class="hx-ghead">
						<view class="hx-gicon" style="background:#F0782F"><text>商</text></view>
						<text class="hx-gname">商品</text>
						<text class="hx-gcount">共 {{ res.groups.goods.total }} 条结果</text>
					</view>
					<view class="hx-goods">
						<view class="hx-good" v-for="gd in res.groups.goods.items" :key="gd.product_id" @click="goGoods(gd.product_id)">
							<hx-img :src="gd.image" width="100%" height="200rpx" radius="12rpx" :text="gd.name" />
							<text class="hx-good-name">{{ gd.name }}</text>
							<text class="hx-good-price">¥{{ gd.price }}</text>
						</view>
					</view>
				</view>

				<!-- 文化内容（仅「全部」中显示） -->
				<view class="hx-card" v-if="type === 'all' && cnt('content') > 0">
					<view class="hx-ghead">
						<view class="hx-gicon" style="background:#C88729"><text>文</text></view>
						<text class="hx-gname">文化内容</text>
						<text class="hx-gcount">共 {{ res.groups.content.total }} 条结果</text>
					</view>
					<view class="hx-sitem" v-for="c in res.groups.content.items" :key="c.id" @click="goContent(c)">
						<text class="hx-sitem-name">{{ c.title }}</text>
						<text class="hx-gcount">{{ c.region_name }} · {{ c.column_name }}</text>
					</view>
				</view>
			</block>
		</view>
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
					{ key: 'town', name: '镇街', color: '#2EA353' },
					{ key: 'village', name: '村庄', color: '#21A89A' }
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

	.hx-sbar {
		display: flex;
		align-items: center;
		padding: 20rpx $hx-gap;
		background: #fff;
	}

	.hx-sbox {
		flex: 1;
		display: flex;
		align-items: center;
		height: 72rpx;
		padding: 0 24rpx;
		border-radius: 36rpx;
		background: #F3F3F1;
	}

	.hx-sinput {
		flex: 1;
		margin: 0 10rpx;
		font-size: $hx-fs-body;
	}

	.hx-sbtn {
		width: 120rpx;
		height: 64rpx;
		line-height: 64rpx;
		margin-left: 16rpx;
		text-align: center;
		border-radius: 32rpx;
		background: $mainColor;
		color: #fff;
		font-size: $hx-fs-body;
	}

	.hx-stabs {
		display: flex;
		background: #fff;
		border-bottom: 1rpx solid #eee;
	}

	.hx-stab {
		flex: 1;
		height: 80rpx;
		line-height: 80rpx;
		text-align: center;
		font-size: $hx-fs-tab;
		color: $hx-text-2;

		&.on {
			color: $hx-green-text;
			font-weight: bold;
			box-shadow: inset 0 -6rpx 0 $hx-green-text;
		}
	}

	.hx-ghead {
		display: flex;
		align-items: center;
		margin-bottom: 16rpx;
	}

	.hx-gicon {
		width: 44rpx;
		height: 44rpx;
		border-radius: 12rpx;
		display: flex;
		align-items: center;
		justify-content: center;

		text {
			color: #fff;
			font-size: 24rpx;
			font-weight: bold;
		}
	}

	.hx-gname {
		margin-left: 12rpx;
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-gcount {
		margin-left: auto;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}

	.hx-ritem {
		display: flex;
		padding: 16rpx 0;
		border-top: 1rpx solid #f2f2f2;
	}

	.hx-ritem-body {
		flex: 1;
		min-width: 0;
		margin-left: 20rpx;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
	}

	.hx-ritem-name {
		font-size: $hx-fs-h3;
		font-weight: bold;
	}

	.hx-ritem-loc {
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-mtag {
		display: inline-block;
		height: 36rpx;
		line-height: 36rpx;
		padding: 0 12rpx;
		margin-right: 8rpx;
		border-radius: 6rpx;
		font-size: 22rpx;
	}

	.hx-sitem {
		display: flex;
		align-items: center;
		padding: 20rpx 0;
		border-top: 1rpx solid #f2f2f2;
	}

	.hx-sitem-icon {
		width: 64rpx;
		height: 64rpx;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-right: 16rpx;

		image {
			width: 40rpx;
			height: 40rpx;
		}

		text {
			color: #fff;
			font-weight: bold;
		}
	}

	.hx-sitem-name {
		flex: 1;
		font-size: $hx-fs-body;
	}

	.hx-goods {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
	}

	.hx-good {
		width: 31.5%;
		margin-bottom: 16rpx;
	}

	.hx-good-name {
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		overflow: hidden;
		margin-top: 8rpx;
		font-size: $hx-fs-caption;
		line-height: 1.4;
		height: 2.8em;
	}

	.hx-good-price {
		display: block;
		margin-top: 4rpx;
		font-size: $hx-fs-body;
		font-weight: bold;
		color: $hx-green-price;
	}
</style>
