<template>
	<view class="hx-page">
		<hx-nav :title="townId ? '村史村情' : '选择家乡'" />
		<view class="hx-body">
			<view class="hx-tipbar" v-if="!townId">选择你的家乡，「家乡」页将默认打开该镇街或村庄</view>
			<view class="hx-sbox">
				<uni-icons type="search" size="16" color="#999" />
				<input class="hx-sinput" v-model="kw" placeholder="输入镇街或村庄名称" />
			</view>

			<uni-load-more v-if="loading" status="loading" />
			<view class="hx-empty" v-else-if="error">{{ error }}</view>

			<view class="hx-county" v-for="c in shownTree" :key="c.district_id">
				<text class="hx-county-name">{{ c.path || c.name }}</text>
				<view class="hx-card hx-town" v-for="t in c.towns" :key="t.id">
					<view class="hx-row">
						<text class="hx-row-name town" @click="enter(t.id)">{{ t.name }}</text>
						<text class="hx-cur" v-if="t.id === homeId">我的家乡</text>
						<view class="hx-act" @click="enter(t.id)">进入</view>
						<view class="hx-act solid" v-if="!townId && t.id !== homeId" @click="setHome(t)">设为家乡</view>
					</view>
					<view class="hx-row sub" v-for="v in t.villages" :key="v.id">
						<text class="hx-row-name" @click="enter(v.id)">{{ v.name }}</text>
						<text class="hx-cur" v-if="v.id === homeId">我的家乡</text>
						<view class="hx-act" @click="enter(v.id)">进入</view>
						<view class="hx-act solid" v-if="!townId && v.id !== homeId" @click="setHome(v)">设为家乡</view>
					</view>
					<view class="hx-row sub empty" v-if="!t.villages.length">暂无已开通的村庄</view>
				</view>
			</view>
			<view class="hx-empty" v-if="!loading && !error && shownTree.length === 0">没有匹配的镇街或村庄</view>
			<view class="hx-foot">更多镇村正在陆续开通</view>
		</view>
		<hx-tabbar />
	</view>
</template>

<script>
	import { hxGet, hxPost, openPage, regionUrl, localHome, saveLocalHome, toast } from '@/common/hometown.js'

	/** 区域选择：县 > 镇街 > 村；town_id 参数时只显示该镇（村史村情入口） */
	export default {
		data() {
			return { tree: [], kw: '', townId: 0, homeId: 0, loading: true, error: '' }
		},
		computed: {
			shownTree() {
				const kw = (this.kw || '').trim()
				const out = []
				this.tree.forEach(c => {
					const towns = []
					c.towns.forEach(t => {
						if (this.townId && t.id !== this.townId) return
						if (!kw || t.name.indexOf(kw) > -1) {
							towns.push(t)
							return
						}
						const vs = t.villages.filter(v => v.name.indexOf(kw) > -1)
						if (vs.length) towns.push(Object.assign({}, t, { villages: vs }))
					})
					if (towns.length) out.push(Object.assign({}, c, { towns }))
				})
				return out
			}
		},
		onLoad(e) {
			this.townId = parseInt((e && e.town_id) || 0) || 0
			hxGet('Region&met=tree').then(d => {
				this.tree = d.items || []
			}).catch(err => {
				this.error = (err && err.msg) || '加载失败'
			}).finally(() => {
				this.loading = false
			})
			hxGet('Region&met=myHome').then(d => {
				this.homeId = d.home ? d.home.id : (d.logged_in ? 0 : localHome())
			}).catch(() => {})
		},
		methods: {
			enter(id) {
				openPage(regionUrl(id))
			},
			setHome(r) {
				const done = () => {
					this.homeId = r.id
					uni.setStorageSync('hx_home_changed', 1)
					toast('已设为我的家乡')
					setTimeout(() => uni.reLaunch({ url: '/pages/index/hometown' }), 600)
				}
				if (!this.$state.hasLogin) {
					saveLocalHome(r.id)
					done()
					return
				}
				hxPost('Region&met=setHome', { region_id: r.id, source: 'MANUAL' }).then(() => {
					saveLocalHome(r.id)
					done()
				}).catch(e => toast(e && e.msg))
			}
		}
	}
</script>

<style lang="scss">
	@import './hometown.scss';

	.hx-tipbar {
		padding: 16rpx 24rpx;
		margin-bottom: 20rpx;
		border-radius: 12rpx;
		background: $hx-green-tag-bg;
		color: $hx-green-text;
		font-size: $hx-fs-caption;
	}

	.hx-sbox {
		display: flex;
		align-items: center;
		height: 72rpx;
		padding: 0 24rpx;
		margin-bottom: 24rpx;
		border-radius: 36rpx;
		background: #fff;
	}

	.hx-sinput {
		flex: 1;
		margin-left: 10rpx;
		font-size: $hx-fs-body;
	}

	.hx-county-name {
		display: block;
		margin: 0 0 16rpx 8rpx;
		font-size: $hx-fs-caption;
		color: $hx-text-2;
	}

	.hx-town {
		padding: 8rpx $hx-card-pad;
	}

	.hx-row {
		display: flex;
		align-items: center;
		min-height: 96rpx;
		border-bottom: 1rpx solid #f2f2f2;

		&:last-child {
			border-bottom: none;
		}

		&.sub {
			padding-left: 32rpx;
		}

		&.empty {
			color: $hx-text-3;
			font-size: $hx-fs-caption;
		}
	}

	.hx-row-name {
		flex: 1;
		font-size: $hx-fs-body;

		&.town {
			font-size: $hx-fs-h3;
			font-weight: bold;
		}
	}

	.hx-cur {
		margin-right: 12rpx;
		font-size: 22rpx;
		color: $hx-green-text;
	}

	.hx-act {
		height: 52rpx;
		line-height: 48rpx;
		padding: 0 22rpx;
		margin-left: 12rpx;
		border-radius: 26rpx;
		border: 2rpx solid $mainColor;
		box-sizing: border-box;
		color: $mainColor;
		font-size: $hx-fs-caption;

		&.solid {
			background: $mainColor;
			color: #fff;
		}
	}

	.hx-foot {
		padding: 30rpx 0;
		text-align: center;
		font-size: $hx-fs-caption;
		color: $hx-text-3;
	}
</style>
