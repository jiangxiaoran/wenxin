const baseUrl = 'https://www.wenxinkj.top'
//const baseUrl = 'http://139.196.205.72/wenxin_uat'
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
						break;
				}
			},
			error: function(error) {
				reject("error")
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
			header: {
				"content-type": "application/json"
			},
			success: function(res) {
				resolve(res.data)
			},
			error: function(error) {
				reject(error)
			}
		})
	})
	return promise
}

export default {
	baseUrl,
	post,
	get
}
