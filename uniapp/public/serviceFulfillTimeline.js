/**
 * 上门服务履约时间线（技师 5 步 / 用户 5 步），与 fulfillment_status + 技师是否已确认接单 对齐。
 */

export const TECH_STEPS = ['接单', '出发', '到达', '服务', '完工']

export const CUSTOMER_STEPS = [
	'技师接单',
	'前往上门',
	'服务进行',
	'请您确认',
	'已完成'
]

function normFs(fs) {
	return fs ? String(fs) : ''
}

/** @returns {{ stepDone: number, stepCur: number }} */
export function techTimeline(fs, os, techAccepted) {
	const f = normFs(fs)
	const accepted = !!techAccepted
	if (os === 'COMPLETED' || f === 'COMPLETED') {
		return { stepDone: 5, stepCur: 5 }
	}
	if (os === 'PENDING_CONFIRM' || f === 'WAITING_CONFIRM') {
		return { stepDone: 5, stepCur: 5 }
	}
	if (f === 'IN_PROGRESS') {
		return { stepDone: 3, stepCur: 4 }
	}
	if (f === 'ARRIVED' || f === 'QUOTING') {
		return { stepDone: 3, stepCur: 4 }
	}
	if (f === 'EN_ROUTE') {
		return { stepDone: 2, stepCur: 3 }
	}
	if (f === 'WAITING_ARRIVAL') {
		if (accepted) {
			return { stepDone: 1, stepCur: 2 }
		}
		return { stepDone: 0, stepCur: 1 }
	}
	if (f === 'NOT_STARTED' || (os === 'ACCEPTED' && !f)) {
		return { stepDone: 0, stepCur: 1 }
	}
	return { stepDone: 0, stepCur: 0 }
}

/** @returns {{ show: boolean, stepDone: number, stepCur: number, waitingWho: string }} */
export function customerTimeline(fs, os) {
	const f = normFs(fs)
	if (os === 'CANCELLED') {
		return { show: false, stepDone: 0, stepCur: 0, waitingWho: '' }
	}
	if (os === 'PENDING_PAYMENT' || os === 'PENDING_DISPATCH') {
		return { show: false, stepDone: 0, stepCur: 0, waitingWho: '' }
	}
	if (os === 'COMPLETED' || f === 'COMPLETED') {
		return { show: true, stepDone: 5, stepCur: 5, waitingWho: '' }
	}
	if (os === 'PENDING_CONFIRM' || f === 'WAITING_CONFIRM') {
		return {
			show: true,
			stepDone: 4,
			stepCur: 4,
			waitingWho: '请您确认服务已完成'
		}
	}
	if (f === 'IN_PROGRESS' || f === 'ARRIVED' || f === 'QUOTING') {
		let waitingWho = '服务进行中'
		if (f === 'QUOTING') {
			waitingWho = '请确认现场报价'
		} else if (f === 'ARRIVED') {
			waitingWho = '技师已到达，即将开始服务'
		}
		return { show: true, stepDone: 2, stepCur: 3, waitingWho }
	}
	if (f === 'EN_ROUTE') {
		return { show: true, stepDone: 1, stepCur: 2, waitingWho: '技师正在前往' }
	}
	if (f === 'WAITING_ARRIVAL') {
		return { show: true, stepDone: 1, stepCur: 2, waitingWho: '技师已接单，将按预约上门' }
	}
	if (f === 'NOT_STARTED' || !f) {
		return { show: true, stepDone: 0, stepCur: 1, waitingWho: '等待技师确认接单' }
	}
	return { show: true, stepDone: 0, stepCur: 1, waitingWho: '' }
}

export default {
	TECH_STEPS,
	CUSTOMER_STEPS,
	techTimeline,
	customerTimeline
}