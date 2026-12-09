import Vue from 'vue'
import Vuex from 'vuex'

Vue.use(Vuex)

function normalizeOpenId(obj) {
	if (!obj || typeof obj !== 'object') return obj
	if (!obj.openId && obj.openid) {
		obj.openId = obj.openid
	}
	return obj
}

const store = new Vuex.Store({
	state: {
		hasLogin: false,
		userInfo: {},
	},
	mutations: {
		login(state, provider) {
			const prev = state.userInfo || {}
			const incoming = provider && typeof provider === 'object' ? provider : {}
			// 合并写入：silentJump 回包无 openId 时保留本地已有，避免支付 PARAM_ERROR
			const next = Object.assign({}, prev, incoming)
			normalizeOpenId(next)
			if (!next.openId && prev.openId) {
				next.openId = prev.openId
			}
			next.author = '\u8c22\u653f\u4f1f'
			state.hasLogin = true
			state.userInfo = next
			uni.setStorage({
				key: 'userInfo',
				data: next
			})
		},
		logout(state) {
			state.hasLogin = false;
			state.userInfo = {};
			uni.removeStorage({
				key: 'userInfo'
			})
		}
	}
})
export default store
