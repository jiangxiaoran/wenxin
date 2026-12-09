/**
 * 物业/渠道小程序入口解析（不改动分销 invite 语义）
 * - 渠道码 scene：c_{channel_code}（入口 B：登录后再 bind）
 * - 物业业主小程序跳转：channel_id / channel_code + mobile（入口 A：静默登录再 bind）
 */
const STORAGE_KEY = 'property_entry'
const SILENT_LOCK_KEY = 'property_silent_jump_lock'

export function parsePropertyChannelScene(scene) {
	if (!scene && scene !== 0) return ''
	let s = String(scene)
	try {
		s = decodeURIComponent(s)
	} catch (e) {}
	if (s.indexOf('c_') === 0) {
		return s.slice(2)
	}
	if (/^[A-Za-z0-9_\-]{1,32}$/.test(s)) {
		return s
	}
	const m = s.match(/(?:^|[&?])channel_code=([^&]+)/)
	if (m) {
		try {
			return decodeURIComponent(m[1])
		} catch (e) {
			return m[1]
		}
	}
	return ''
}

export function saveChannelCode(channelCode) {
	if (!channelCode) return
	try {
		uni.setStorageSync('channel_code', channelCode)
	} catch (e) {}
}

export function getPropertyEntry() {
	try {
		return uni.getStorageSync(STORAGE_KEY) || null
	} catch (e) {
		return null
	}
}

export function savePropertyEntry(entry) {
	if (!entry) return
	try {
		const prev = getPropertyEntry() || {}
		const next = Object.assign({}, prev, entry, { updated_at: Date.now() })
		uni.setStorageSync(STORAGE_KEY, next)
		if (next.channel_code) {
			saveChannelCode(next.channel_code)
		}
	} catch (e) {}
}

export function clearPropertyEntry() {
	try {
		uni.removeStorageSync(STORAGE_KEY)
	} catch (e) {}
}

/**
 * 从启动/页面参数提取渠道与物业跳转字段
 */
export function captureChannelFromOptions(options) {
	if (!options) return ''
	const q = options.query || {}
	let code = ''
	if (options.channel_code) {
		code = String(options.channel_code)
	} else if (q.channel_code) {
		code = String(q.channel_code)
	} else if (options.scene) {
		code = parsePropertyChannelScene(options.scene)
	} else if (q.scene) {
		code = parsePropertyChannelScene(q.scene)
	}

	const channelId = options.channel_id || q.channel_id || options.channelId || q.channelId || ''
	const commId = options.commId || q.commId || options.comm_id || q.comm_id || ''
	const mobile = options.mobile || q.mobile || ''
	const timestamp = options.timestamp || q.timestamp || ''
	const sign = options.sign || q.sign || ''

	const entry = {}
	if (code) {
		entry.channel_code = code
		entry.source = entry.source || 'channel_qr'
	}
	if (channelId) {
		entry.channel_id = String(channelId)
		entry.source = 'property_jump'
	}
	if (commId) {
		entry.comm_id = String(commId)
		entry.source = entry.source || 'property_jump'
	}
	if (mobile) {
		entry.jump_mobile = String(mobile)
		// 带手机号的跳转视为入口 A（即使仅有 channel_code）
		entry.source = 'property_jump'
	}
	if (timestamp) {
		entry.jump_timestamp = String(timestamp)
	}
	if (sign) {
		entry.jump_sign = String(sign)
	}
	if (Object.keys(entry).length) {
		savePropertyEntry(entry)
	}
	if (code) {
		saveChannelCode(code)
	}
	return code
}

/**
 * 是否应走入口 A 静默跳转（有手机号 + 渠道）
 */
export function shouldSilentJump(entry) {
	const e = entry || getPropertyEntry()
	if (!e) return false
	if (!e.jump_mobile) return false
	if (!e.channel_code && !e.channel_id) return false
	return true
}

function acquireSilentLock() {
	try {
		const now = Date.now()
		const prev = uni.getStorageSync(SILENT_LOCK_KEY) || 0
		if (prev && now - Number(prev) < 8000) {
			return false
		}
		uni.setStorageSync(SILENT_LOCK_KEY, now)
		return true
	} catch (e) {
		return true
	}
}

function releaseSilentLock() {
	try {
		uni.removeStorageSync(SILENT_LOCK_KEY)
	} catch (e) {}
}

/**
 * 统一处理 bind 结果（选小区 / 非业主提示）
 */
export function handlePropertyBindResult(r, apiPost, toastFn) {
	if (!r || r.skipped || r.success) {
		return Promise.resolve(r)
	}
	const toast = typeof toastFn === 'function' ? toastFn : function(msg) {
		if (msg) {
			uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
		}
	}
	if (r.needCommunity && r.communities && r.communities.length) {
		const names = r.communities.map(function(c) {
			return (c.commName || c.comm_name || ('小区' + (c.commId || c.comm_id || '')))
		})
		return new Promise(function(resolve) {
			uni.showActionSheet({
				itemList: names,
				success: function(sel) {
					const item = r.communities[sel.tapIndex]
					const cid = item && (item.commId || item.comm_id)
					if (!cid) {
						resolve(r)
						return
					}
					bindWithCommunity(apiPost, cid).then(function(br) {
						if (br && br.failed) {
							toast((br.msg) || '绑定小区失败')
						}
						resolve(br || r)
					}).catch(function() {
						resolve(r)
					})
				},
				fail: function() {
					resolve(r)
				}
			})
		})
	}
	if (r.failed && r.msg) {
		// 非业主等：提示但不阻断进店
		toast(r.msg)
	}
	return Promise.resolve(r)
}

function mapBindPayloadFromData(d, entry) {
	if (!d) {
		return { failed: true, msg: '无绑定结果' }
	}
	if (d.status === 'NEED_COMMUNITY' || d.code === '40403') {
		return {
			needCommunity: true,
			communities: d.communities || (d.data && d.data.communities) || [],
			msg: d.msg,
			entry: entry
		}
	}
	if (d.status === 'SUCCESS' || d.code === '0000') {
		return { success: true, data: d }
	}
	if (d.status === 'SKIPPED') {
		return { skipped: true, data: d, msg: d.msg }
	}
	return { failed: true, data: d, msg: d.msg || '绑定未成功' }
}

/**
 * 微信小程序：补拉 openId 并合并进本地会话（支付依赖）
 * @param {Function} apiPost
 * @param {Function} onLoginUser
 * @returns {Promise<string|null>}
 */
export function refreshMpOpenId(apiPost, onLoginUser) {
	return new Promise(function(resolve) {
		// #ifdef MP-WEIXIN
		try {
			uni.login({
				provider: 'weixin',
				success: function(loginRes) {
					if (!loginRes || !loginRes.code) {
						resolve(null)
						return
					}
					var req = typeof apiPost === 'function'
						? apiPost('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app', {
							code: loginRes.code
						})
						: Promise.resolve(null)
					Promise.resolve(req).then(function(res) {
						var oid = res && res.data && (res.data.openid || res.data.openId)
						if (oid && typeof onLoginUser === 'function') {
							try {
								onLoginUser({ openId: oid, openid: oid })
							} catch (e) {}
						}
						resolve(oid || null)
					}).catch(function() {
						resolve(null)
					})
				},
				fail: function() {
					resolve(null)
				}
			})
		} catch (e) {
			resolve(null)
		}
		// #endif
		// #ifndef MP-WEIXIN
		resolve(null)
		// #endif
	})
}

/**
 * 入口 A：静默登录 + bind
 * @param {Function} apiPost (url, data) => Promise
 * @param {Function} onLoginUser (user) => void  写入本地会话，如 vm.$login
 */
export function tryPropertySilentJump(apiPost, onLoginUser) {
	const entry = getPropertyEntry()
	if (!shouldSilentJump(entry)) {
		return Promise.resolve({ skipped: true, reason: 'not_entry_a' })
	}
	if (typeof apiPost !== 'function') {
		return Promise.resolve({ skipped: true, reason: 'no_post' })
	}
	if (!acquireSilentLock()) {
		return Promise.resolve({ skipped: true, reason: 'inflight' })
	}

	const payload = {
		mobile: entry.jump_mobile
	}
	if (entry.channel_id) payload.channel_id = entry.channel_id
	if (entry.channel_code) payload.channel_code = entry.channel_code
	if (entry.comm_id) payload.comm_id = entry.comm_id
	if (entry.jump_timestamp) payload.timestamp = entry.jump_timestamp
	if (entry.jump_sign) payload.sign = entry.jump_sign

	return apiPost('index.php?ctl=Property_Entry&met=silentJump&typ=json', payload).then(function(res) {
		releaseSilentLock()
		if (!res || res.status != 200) {
			return {
				failed: true,
				silent: true,
				msg: (res && res.msg) || '静默进入商城失败',
				res: res
			}
		}
		const d = res.data || {}
		if (d.user && typeof onLoginUser === 'function') {
			try {
				onLoginUser(d.user)
			} catch (e) {}
		}
		savePropertyEntry({ silent_done_at: Date.now() })
		const bindMapped = mapBindPayloadFromData(d.bind, entry)
		bindMapped.silent = true
		bindMapped.user = d.user
		bindMapped.created = !!d.created
		bindMapped.need_openid = d.need_openid
		// 服务端 silentJump 不带 openid；补拉后合并进会话，避免微信支付 PARAM_ERROR
		const needOid = d.need_openid == 1 || d.need_openid === true || d.need_openid === undefined
		if (!needOid) {
			return bindMapped
		}
		return refreshMpOpenId(apiPost, onLoginUser).then(function(oid) {
			bindMapped.openId = oid
			return bindMapped
		})
	}).catch(function(err) {
		releaseSilentLock()
		return { failed: true, silent: true, msg: '静默进入商城异常', err: err }
	})
}

/**
 * 登录成功后尝试物业绑定（入口 B / 已登录再进）
 */
export function tryPropertyBindAfterLogin(apiPost) {
	const entry = getPropertyEntry()
	if (!entry || (!entry.channel_code && !entry.channel_id)) {
		return Promise.resolve({ skipped: true })
	}
	// 入口 A 刚静默完成则跳过重复 bind（选小区场景除外）
	if (entry.silent_done_at && Date.now() - Number(entry.silent_done_at) < 15000 && !entry.force_rebind) {
		return Promise.resolve({ skipped: true, reason: 'silent_just_done' })
	}
	const post = apiPost || null
	if (typeof post !== 'function') {
		return Promise.resolve({ skipped: true, reason: 'no_post' })
	}
	const payload = {}
	if (entry.channel_id) payload.channel_id = entry.channel_id
	if (entry.channel_code) payload.channel_code = entry.channel_code
	if (entry.comm_id) payload.comm_id = entry.comm_id

	return post('index.php?ctl=Property_Bind&met=bindAfterEntry&typ=json', payload).then(function(res) {
		if (!res || res.status != 200) {
			return { failed: true, res: res, msg: (res && res.msg) || '' }
		}
		return mapBindPayloadFromData(res.data || {}, entry)
	})
}

export function bindWithCommunity(apiPost, commId) {
	const entry = getPropertyEntry() || {}
	const post = apiPost
	if (typeof post !== 'function') {
		return Promise.resolve({ failed: true, reason: 'no_post' })
	}
	const payload = { comm_id: commId }
	if (entry.channel_id) payload.channel_id = entry.channel_id
	if (entry.channel_code) payload.channel_code = entry.channel_code
	return post('index.php?ctl=Property_Bind&met=bindWithCommId&typ=json', payload).then(function(res) {
		if (!res || res.status != 200) {
			return { failed: true, res: res, msg: (res && res.msg) || '' }
		}
		const d = res.data || {}
		if (d.status === 'SUCCESS' || d.code === '0000') {
			return { success: true, data: d }
		}
		return { failed: true, data: d, msg: d.msg || (res && res.msg) || '' }
	})
}

/**
 * App/首页统一引导：有手机号走静默；否则若已登录则 bind
 */
export function bootstrapPropertyEntry(apiPost, onLoginUser, hasLogin, toastFn) {
	if (shouldSilentJump()) {
		return tryPropertySilentJump(apiPost, onLoginUser).then(function(r) {
			return handlePropertyBindResult(r, apiPost, toastFn)
		})
	}
	if (hasLogin) {
		return tryPropertyBindAfterLogin(apiPost).then(function(r) {
			return handlePropertyBindResult(r, apiPost, toastFn)
		})
	}
	return Promise.resolve({ skipped: true, reason: 'wait_login' })
}
