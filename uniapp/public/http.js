const baseUrl = 'https://www.wenxinkj.top' // 生产 P：H5/小程序发行用
//const baseUrl = 'http://127.0.0.1:8080' // 本机联调完改回此行
//const baseUrl = 'http://139.196.205.72/wenxin_uat'
//const baseUrl = 'http://60.205.148.114' // 测站 T H5 发行时用
//const baseUrl = 'http://154.9.226.169:8088'
const mode = true
import store from './store.js'
import main from '../main.js'

export function post(url, data = {}) {
	if (mode) {
		var link = baseUrl + '/' + url
	} else {
		var link = '/api/' + url
	}
	if (store.state.hasLogin) {
		var userInfo = uni.getStorageSync('userInfo')
		data.perm_id = userInfo.user_id,
			data.perm_key = userInfo.key
	}
	var promise = new Promise((resolve, reject) => {
		uni.request({
			url: link,
			data: data,
			method: "POST",
			timeout: 45000,
			header: {
				"content-type": "application/x-www-form-urlencoded"
			},
			success: function(res) {
				switch (res.statusCode) {
					case 200:
						resolve(res.data);
						break;
					default:
						main.toast(res.data.msg,3000)
						reject(res.data || { msg: '请求失败' })
						break;
				}
			},
			fail: function(error) {
				reject(error || { msg: '网络超时，请重试' })
			}
		})
	})
	return promise
}
export function get(url, data = {}) {
	if (mode) {
		var link = baseUrl + '/' + url
	} else {
		var link = '/api/' + url
	}
	if (store.state.hasLogin) {
		var userInfo = uni.getStorageSync('userInfo')
		data.perm_id = userInfo.user_id,
			data.perm_key = userInfo.key
	}
	var promise = new Promise((resolve, reject) => {
		uni.request({
			url: link,
			data: data,
			method: "GET",
			timeout: 45000,
			header: {
				"content-type": "application/json"
			},
			success: function(res) {
				resolve(res.data)
			},
			fail: function(error) {
				reject(error || { msg: '网络超时，请重试' })
			}
		})
	})
	return promise
}

/** 与 post/get 一致；storage 有会话即带上（不依赖 hasLogin 是否已 hydrate） */
export function authFields() {
	let userInfo = (store.state && store.state.userInfo) || {}
	if (!userInfo.user_id) {
		userInfo = uni.getStorageSync('userInfo') || {}
	}
	if (!userInfo.user_id) {
		return {}
	}
	return {
		perm_id: userInfo.user_id,
		perm_key: userInfo.key || userInfo.k || ''
	}
}

export function withAuthQuery(url) {
	const f = authFields()
	if (!f.perm_id) {
		return url
	}
	const sep = url.indexOf('?') >= 0 ? '&' : '?'
	return (
		url
		+ sep
		+ 'perm_id='
		+ encodeURIComponent(f.perm_id)
		+ '&perm_key='
		+ encodeURIComponent(f.perm_key || '')
	)
}

export default {
	baseUrl,
	post,
	get,
	authFields,
	withAuthQuery
}
