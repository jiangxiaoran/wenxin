<template>
	<view class="hx-tabbar-wrap">
		<view class="hx-tabbar-space"></view>
		<view class="hx-tabbar">
			<view class="hx-tabbar-item" v-for="t in tabs" :key="t.key" @click="go(t)">
				<image class="hx-tabbar-icon" :src="'/static/hometown/tab-' + t.key + (t.key === active ? '-on' : '') + '.png'" mode="aspectFit" />
				<text class="hx-tabbar-text" :class="{ on: t.key === active }">{{ t.name }}</text>
			</view>
		</view>
	</view>
</template>

<script>
	/**
	 * 家乡体系二级页面的底部导航（效果图每页都有底栏）。
	 * App 主 Tab 沿用商城（家乡/分类/发现/购物车/我的）；进入家乡二级页后用本组件的家乡导航（家乡/商城/购物车/我的）。
	 */
	const TABS = [
		{ key: 'home', name: '家乡', url: '/pages/index/hometown' },
		{ key: 'mall', name: '商城', url: '/pages/index/index' },
		{ key: 'car', name: '购物车', url: '/pages/goods/car' },
		{ key: 'my', name: '我的', url: '/pages/user/user' }
	]
	export default {
		name: 'hx-tabbar',
		props: {
			active: { type: String, default: 'home' }
		},
		data() {
			return { tabs: TABS }
		},
		methods: {
			go(t) {
				if (t.key === 'mall' && this.active === 'mall') return // 已在商城首页
				// 商城首页不是 Tab 页（首页 Tab 已换成家乡），压栈打开，可返回
				if (t.key === 'mall') {
					uni.navigateTo({ url: t.url, fail: () => uni.redirectTo({ url: t.url }) })
					return
				}
				uni.switchTab({
					url: t.url,
					fail: () => uni.reLaunch({ url: t.url })
				})
			}
		}
	}
</script>

<style lang="scss">
	.hx-tabbar-space {
		height: calc(100rpx + env(safe-area-inset-bottom));
	}

	.hx-tabbar {
		position: fixed;
		left: 0;
		right: 0;
		bottom: 0;
		z-index: 98;
		display: flex;
		height: 100rpx;
		padding-bottom: env(safe-area-inset-bottom);
		background: #fff;
		box-shadow: 0 -1rpx 0 rgba(0, 0, 0, .06), 0 -6rpx 20rpx rgba(0, 0, 0, .03);
	}

	.hx-tabbar-item {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
	}

	.hx-tabbar-icon {
		width: 48rpx;
		height: 48rpx;
	}

	.hx-tabbar-text {
		margin-top: 4rpx;
		font-size: 20rpx;
		color: #7B7F7A;

		&.on {
			color: $mainColor;
		}
	}
</style>
