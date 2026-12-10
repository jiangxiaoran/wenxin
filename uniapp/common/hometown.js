/**
 * 家乡模块前端公共方法（主包）。
 * 接口：shop/controllers/Hometown/*Ctl.php，统一返回 {status:200|250, msg, data}
 */
import http from '@/public/http.js'

const API = 'index.php?typ=json&ctl=Hometown_'
const HOME_KEY = 'hx_home_region_id'

/** GET 接口；status!=200 时 reject {msg, code} */
export function hxGet(path, data) {
	return http.get(API + path, Object.assign({}, data || {})).then(res => {
		if (res && res.status == 200) {
			return res.data
		}
		const err = { msg: (res && res.msg) || '加载失败，请稍后重试', code: res && res.data && res.data.error_code }
		return Promise.reject(err)
	})
}

export function hxPost(path, data) {
	return http.post(API + path, Object.assign({}, data || {})).then(res => {
		if (res && res.status == 200) {
			return res.data
		}
		return Promise.reject({ msg: (res && res.msg) || '操作失败', code: res && res.data && res.data.error_code })
	})
}

/** 未登录用户的「我的家乡」存在本地 */
export function localHome() {
	return parseInt(uni.getStorageSync(HOME_KEY) || 0) || 0
}

export function saveLocalHome(regionId) {
	uni.setStorageSync(HOME_KEY, parseInt(regionId) || 0)
}

const TAB_PAGES = ['/pages/index/index', '/pages/goods/cate', '/pages/find/find', '/pages/goods/car', '/pages/user/user']

/** 打开站内页面（自动区分 tabBar 页） */
export function openPage(url) {
	if (!url) return
	const path = String(url).split('?')[0]
	if (TAB_PAGES.indexOf(path) > -1) {
		uni.reLaunch({ url })
	} else {
		uni.navigateTo({
			url,
			fail: () => uni.redirectTo({ url })
		})
	}
}

export const HOMETOWN_HOME = '/pages/index/hometown'

/** 回到家乡首页（非 Tab 页）：栈里有就退回去，没有再打开，避免层层压栈 */
export function goHometown() {
	const pages = getCurrentPages()
	for (let i = pages.length - 1; i >= 0; i--) {
		const p = pages[i]
		const route = '/' + String(p.route || (p.$page && p.$page.path) || '').replace(/^\//, '')
		if (route === HOMETOWN_HOME) {
			const delta = pages.length - 1 - i
			if (delta > 0) uni.navigateBack({ delta })
			return
		}
	}
	uni.navigateTo({ url: HOMETOWN_HOME, fail: () => uni.redirectTo({ url: HOMETOWN_HOME }) })
}

export function regionUrl(id) {
	return '/pages/hometown/region?region_id=' + id
}

export function contentUrl(id, crumb) {
	return '/pages/hometown/content?id=' + id + (crumb ? '&crumb=' + encodeURIComponent(crumb) : '')
}

export function listUrl(regionId, column, title) {
	return '/pages/hometown/list?region_id=' + regionId + '&column=' + column + (title ? '&title=' + encodeURIComponent(title) : '')
}

/**
 * 按后台配置的跳转类型打开：PAGE 站内页 / MALL 商城商品或页面 / MINIAPP 其他小程序 / H5 网页 / TEL 拨号
 * @param vm 当前页面实例（用于登录判断、toast）
 */
export function openLink(vm, type, value, needLogin) {
	value = value || ''
	if (needLogin && vm && vm.$state && !vm.$state.hasLogin) {
		uni.navigateTo({ url: '/pages/index/login?type=1' })
		return
	}
	switch (type) {
		case 'PAGE':
			openPage(value)
			break
		case 'MALL':
			if (/^\d+$/.test(value)) {
				openGoods(value, 'GOODS', 0)
			} else {
				openPage(value.indexOf('/pages') === 0 ? value : '/pages' + value)
			}
			break
		case 'MINIAPP': {
			const parts = value.split('|')
			if (!parts[0]) {
				uni.showToast({ title: '该服务暂未开通，敬请期待', icon: 'none' })
				break
			}
			// #ifdef MP-WEIXIN
			uni.navigateToMiniProgram({ appId: parts[0], path: parts[1] || '' })
			// #endif
			// #ifndef MP-WEIXIN
			uni.showToast({ title: '请在微信小程序中打开', icon: 'none' })
			// #endif
			break
		}
		case 'H5':
			if (!/^https:\/\//.test(value)) {
				uni.showToast({ title: '链接无效', icon: 'none' })
				break
			}
			// #ifdef H5
			window.location.href = value
			// #endif
			// #ifndef H5
			// 与商城 goIcon 一致：url 页直接读取原始参数
			openPage('/pages/index/url?url=' + value)
			// #endif
			break
		case 'TEL':
			if (value) uni.makePhoneCall({ phoneNumber: value })
			break
		default:
			break
	}
}

/** 面包屑点击：县及以上没有首页，进入区域选择；镇/村进入区域首页 */
export function openCrumb(item) {
	if (!item) return
	if (item.region_id > 0) {
		openPage(regionUrl(item.region_id))
	} else {
		openPage('/pages/hometown/picker')
	}
}

/** 频道（P0 只开放「我的家乡」） */
/** 已开放的频道页（其余提示即将开放） */
const CHANNEL_PAGES = { GOODS: '/pages/hometown/goods', INVEST: '/pages/hometown/invest', CONVENIENCE: '/pages/hometown/service' }

export function openChannel(ch) {
	if (!ch || ch.code === 'HOME') return
	const path = CHANNEL_PAGES[ch.code]
	if (!ch.open || !path) {
		uni.showToast({ title: ch.name + '即将开放', icon: 'none' })
		return
	}
	// 频道跟着当前浏览的镇村走；取不到时用「我的家乡」
	const pages = getCurrentPages()
	const cur = pages[pages.length - 1]
	const opt = (cur && (cur.options || (cur.$page && cur.$page.options))) || {}
	// 镇村首页用 id，其余页面用 region_id
	const route = (cur && cur.route) || ''
	const rid = parseInt(opt.region_id || (/hometown\/region|index\/hometown/.test(route) ? opt.id : 0) || 0) || localHome()
	openPage(path + '?region_id=' + rid)
}

/** 上传图片（商城 Media 接口），resolve 图片地址 */
export function hxUpload(filePath) {
	return new Promise((resolve, reject) => {
		uni.uploadFile({
			url: http.withAuthQuery(http.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json'),
			filePath,
			name: 'upfile',
			success: res => {
				let d = null
				try { d = JSON.parse(res.data) } catch (e) { d = null }
				if (d && d.status == 200 && d.data && d.data.url) resolve(d.data.url)
				else reject({ msg: (d && d.msg) || '图片上传失败' })
			},
			fail: () => reject({ msg: '图片上传失败' })
		})
	})
}

/** 需要登录：未登录跳登录页并返回 false */
export function needLogin(vm) {
	if (vm && vm.$state && vm.$state.hasLogin) return true
	uni.navigateTo({ url: '/pages/index/login?type=1' })
	return false
}

/** 接口提示需要绑定手机号时引导去绑定 */
export function askBindMobile() {
	uni.showModal({
		title: '绑定手机号',
		content: '为便于村干部联系您，请先绑定手机号',
		confirmText: '去绑定',
		success: r => { if (r.confirm) uni.navigateTo({ url: '/pages/user/verifyPhone' }) }
	})
}

export function toast(msg) {
	uni.showToast({ title: String(msg || '').slice(0, 40) || '加载失败', icon: 'none' })
}

export default {
	hxGet,
	hxPost,
	localHome,
	saveLocalHome,
	openPage,
	openLink,
	openCrumb,
	openChannel,
	regionUrl,
	contentUrl,
	listUrl,
	toast
}

/* ------------------------------------------------------------------
 * 小程序订阅消息（一次性订阅）
 * 用法：页面 onLoad 里调 hxLoadTemplates() 预取模板；在按钮点击处理函数里「最先」调用
 *      hxSubscribe(['GUEST'])（微信要求必须由点击直接触发），再发业务请求。
 * H5 / App 下什么都不做；用户拒绝或未配置模板也不影响业务。
 * ------------------------------------------------------------------ */
let TEMPLATES = null

export function hxLoadTemplates() {
	// #ifdef MP-WEIXIN
	if (TEMPLATES) return Promise.resolve(TEMPLATES)
	return hxGet('Notify&met=templates').then(d => {
		TEMPLATES = d.templates || {}
		return TEMPLATES
	}).catch(() => ({}))
	// #endif
	// #ifndef MP-WEIXIN
	return Promise.resolve({})
	// #endif
}

export function hxSubscribe(scenes) {
	// #ifdef MP-WEIXIN
	const ids = (scenes || []).map(s => TEMPLATES && TEMPLATES[s]).filter(Boolean)
	if (!ids.length) return Promise.resolve(0)
	return new Promise(resolve => {
		uni.requestSubscribeMessage({
			tmplIds: ids,
			success: res => {
				const ok = ids.filter(id => res[id] === 'accept')
				if (!ok.length) return resolve(0)
				uni.login({
					provider: 'weixin',
					success: lr => {
						hxPost('Notify&met=subscribe', { code: lr.code, accepted: ok.join(',') })
							.then(d => resolve(d.count || 0)).catch(() => resolve(0))
					},
					fail: () => resolve(0)
				})
			},
			fail: () => resolve(0)
		})
	})
	// #endif
	// #ifndef MP-WEIXIN
	return Promise.resolve(0)
	// #endif
}

// ---------------- 订单来源归因 / 分享（设计 §9.4） ----------------
const SHARE_KEY = 'hx_share_uid'
const SHARE_TTL = 7 * 86400 * 1000

function myUid() {
	const u = uni.getStorageSync('userInfo')
	return u && u.user_id ? parseInt(u.user_id) || 0 : 0
}

/** 分享路径带上分享人（已登录时）；用于各页 onShareAppMessage */
export function sharePath(path) {
	const uid = myUid()
	if (!uid || !path) return path
	return path + (path.indexOf('?') > -1 ? '&' : '?') + 'share_uid=' + uid
}

/** 页面打开时调用：记下分享人；未登录的新用户按商城分销规则登记邀请人（注册时绑定上下级） */
export function captureShare(options) {
	const sid = parseInt((options && options.share_uid) || 0) || 0
	if (!sid || sid === myUid()) return
	uni.setStorageSync(SHARE_KEY, { uid: sid, t: Date.now() })
	if (!myUid() && !uni.getStorageSync('invite')) {
		uni.setStorageSync('invite', String(sid))
	}
}

function currentShareUid() {
	const s = uni.getStorageSync(SHARE_KEY)
	return s && s.uid && Date.now() - s.t < SHARE_TTL ? s.uid : 0
}

/** 从家乡进入商品详情：记浏览意向（未登录不记），然后打开详情。entry：GOODS 好物直达 / BULK 大宗产品 / SEARCH 家乡搜索 */
export function openGoods(productId, entry, regionId) {
	if (myUid()) {
		hxPost('Goods&met=track', { product_id: productId, entry: entry || 'GOODS', region_id: regionId || 0, share_uid: currentShareUid() }).catch(() => {})
	}
	openPage('/pages/goods/detail?product_id=' + productId)
}
