<template>
	<view class="page">
		<view class="card">
			<view class="sec">接单状态</view>
			<view class="row">
				<text>当前</text>
				<switch :checked="online" color="#09bf8c" @change="onSwitch" />
			</view>
			<view class="hint">离线后平台不宜再派新单（已派订单仍需处理）。</view>
		</view>

		<view class="card">
			<view class="sec">已开通技能</view>
			<view v-if="!skills.length" class="empty">暂无技能，请联系运营在后台绑定可接服务。</view>
			<view v-for="s in skills" :key="s.service_id" class="skill">
				<view class="sn">{{ s.service_name || ('服务#' + s.service_id) }}</view>
				<view class="ss">{{ s.skill_status === 'APPROVED' ? '已通过' : s.skill_status }}</view>
			</view>
			<view class="hint">技能与服务范围由平台审核配置；技师端后续可开放自助申请。</view>
		</view>

		<view class="card">
			<view class="sec">服务范围</view>
			<view class="empty soft">M1 由平台按城市/区域配置；自助维护将在后续版本开放。</view>
		</view>

		<view class="card">
			<view class="sec">档案</view>
			<view class="kv"><text class="k">姓名</text><text>{{ technician.real_name || '-' }}</text></view>
			<view class="kv"><text class="k">手机</text><text>{{ technician.mobile || '-' }}</text></view>
			<view class="kv"><text class="k">会员ID</text><text>{{ technician.user_id || '-' }}</text></view>
		</view>
	</view>
</template>

<script>
export default {
	data() {
		return {
			technician: {},
			skills: [],
			busy: false
		}
	},
	computed: {
		online() {
			return this.technician && this.technician.work_status === 'ONLINE'
		}
	},
	onShow() {
		this.load()
	},
	methods: {
		load() {
			this.$get('index.php?ctl=Service_Tech&met=profile&typ=json', {})
				.then((res) => {
					this.technician = (res && res.data && res.data.technician) || {}
					this.skills = (res && res.data && res.data.skills) || []
				})
				.catch((e) => {
					uni.showToast({ title: (e && e.msg) || '加载失败', icon: 'none' })
				})
		},
		onSwitch(e) {
			if (this.busy) return
			const on = !!(e && e.detail && e.detail.value)
			const next = on ? 'ONLINE' : 'OFFLINE'
			this.busy = true
			this.$post('index.php?ctl=Service_Tech&met=setWorkStatus&typ=json', { work_status: next })
				.then((res) => {
					this.technician = (res && res.data && res.data.technician) || this.technician
					uni.showToast({ title: on ? '已上线' : '已离线' })
				})
				.catch((err) => {
					uni.showToast({ title: (err && err.msg) || '切换失败', icon: 'none' })
					this.load()
				})
				.finally(() => {
					this.busy = false
				})
		}
	}
}
</script>

<style lang="scss" scoped>
.page {
	min-height: 100vh;
	background: #f4f6f6;
	padding: 24rpx;
	box-sizing: border-box;
	overflow-x: hidden;
}
.card {
	background: #fff;
	border-radius: 20rpx;
	padding: 28rpx;
	margin-bottom: 20rpx;
}
.sec {
	font-size: 30rpx;
	font-weight: 700;
	color: #1e2927;
	margin-bottom: 16rpx;
}
.row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	font-size: 28rpx;
	color: #333;
}
.hint {
	margin-top: 14rpx;
	font-size: 22rpx;
	color: #a0aaa8;
	line-height: 1.5;
}
.skill {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 18rpx 0;
	border-bottom: 1px solid #f2f4f4;
	gap: 16rpx;
}
.skill:last-of-type { border-bottom: none; }
.sn {
	flex: 1;
	min-width: 0;
	font-size: 28rpx;
	color: #1e2927;
}
.ss {
	flex: none;
	font-size: 22rpx;
	color: #09bf8c;
	background: #e8f8f3;
	padding: 4rpx 14rpx;
	border-radius: 20rpx;
}
.empty {
	font-size: 26rpx;
	color: #a0aaa8;
	padding: 12rpx 0 4rpx;
	line-height: 1.5;
}
.empty.soft { color: #99a3a1; }
.kv {
	display: flex;
	justify-content: space-between;
	padding: 14rpx 0;
	font-size: 26rpx;
	color: #333;
	border-bottom: 1px solid #f5f6f6;
}
.kv:last-child { border-bottom: none; }
.k { color: #99a3a1; }
</style>
