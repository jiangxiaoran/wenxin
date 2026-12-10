/**
 * 村长手机管理端公共方法
 */
import { hxGet, hxPost, toast } from '@/common/hometown.js'

export function mgrGet(met, data) {
	return hxGet('Mgr&met=' + met, data)
}

/** 办理动作：成功 toast 并 resolve；失败 toast 并 reject */
export function mgrAct(entity, id, key, remark) {
	uni.showLoading({ title: '提交中', mask: true })
	return hxPost('Mgr&met=act', { entity, id, key, remark: remark || '' }).then(() => {
		uni.hideLoading()
		uni.showToast({ title: '已处理', icon: 'success' })
	}).catch(err => {
		uni.hideLoading()
		toast(err && err.msg)
		return Promise.reject(err)
	})
}

/** 弹框填写说明；required 时不能为空。取消返回 reject(null) */
export function askText(title, placeholder, required) {
	return new Promise((resolve, reject) => {
		uni.showModal({
			title,
			editable: true,
			placeholderText: placeholder || '',
			confirmColor: '#2F7436',
			success: res => {
				if (!res.confirm) return reject(null)
				const v = (res.content || '').trim()
				if (required && !v) {
					toast('请填写' + (placeholder || '内容'))
					return reject(null)
				}
				resolve(v)
			},
			fail: () => reject(null)
		})
	})
}

/** 二次确认 */
export function confirmDo(title, content) {
	return new Promise((resolve, reject) => {
		uni.showModal({ title, content: content || '', confirmColor: '#2F7436', success: res => (res.confirm ? resolve() : reject(null)) })
	})
}

/** 没有管理权限时的统一处理 */
export function noAccess(err) {
	if (err && err.code === 'NOT_REGION_ADMIN') {
		uni.showModal({ title: '提示', content: err.msg, showCancel: false, success: () => uni.navigateBack() })
		return true
	}
	return false
}
