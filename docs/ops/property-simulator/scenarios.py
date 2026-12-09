# -*- coding: utf-8 -*-
"""契约 T01–T16 + 异常边界 + V1.2 周期档位场景。依赖本地 seed（002/003）与已映射小区。"""
from __future__ import print_function
import time
import uuid

from points_util import expected_grant_points, payment_period_kwargs, months_from_period


def _uid(prefix):
    return '%s_%s' % (prefix, uuid.uuid4().hex[:12])


def _ok(r):
    return r.get('ok') is True


def _reward(r):
    d = r.get('data') or {}
    return d.get('reward_status'), d.get('points_granted'), d.get('reason')


def _expect(cond, msg):
    return (True, msg) if cond else (False, msg)


def _case(cid, title, fn):
    return {'id': cid, 'title': title, 'fn': fn}


def build_scenarios(cfg, client):
    tenant = cfg['tenant_id']
    community = cfg['community_mapped']
    community_x = cfg.get('community_unmapped', 'community_not_mapped_x')
    member = cfg['member_linked']
    member_pending = cfg.get('member_pending', 'owner_e2e_001')
    amount = cfg.get('amount', '30.00')
    pay_kw = payment_period_kwargs(cfg)
    expect_pts = expected_grant_points(amount, cfg)
    if expect_pts is None:
        expect_pts = int(float(amount) * float(cfg.get('points_per_yuan', 1)))

    def t01():
        eid = _uid('evt_t01')
        oid = _uid('PAY_T01')
        r = client.payment_event(
            tenant, community, member, eid, oid,
            amount=amount, payment_type='ONLINE', **pay_kw)
        rs, pts, _ = _reward(r)
        return _expect(
            _ok(r) and rs == 'GRANTED' and int(pts or 0) == expect_pts,
            'T01 online grant: http=%s code=%s reward=%s pts=%s expect=%s raw=%s' % (
                r['http'], r['code'], rs, pts, expect_pts, r.get('message'))
        )

    def t02():
        eid = _uid('evt_t02')
        oid = _uid('PAY_T02')
        r = client.payment_event(
            tenant, community, member, eid, oid,
            amount=amount, payment_type='OFFLINE', **pay_kw)
        rs, pts, _ = _reward(r)
        return _expect(
            _ok(r) and rs == 'GRANTED' and int(pts or 0) == expect_pts,
            'T02 offline grant: reward=%s pts=%s expect=%s' % (rs, pts, expect_pts)
        )

    def t03():
        # 优先用独立「规则关闭」小区（005_seed）；否则需 rule_disabled_ready
        c_off = cfg.get('community_rule_disabled') or ''
        if c_off:
            pay_community = c_off
        elif cfg.get('rule_disabled_ready'):
            pay_community = community
        else:
            return None, 'SKIP T03: run 005_seed_t03_t13.sql or set community_rule_disabled / rule_disabled_ready'
        eid = _uid('evt_t03')
        oid = _uid('PAY_T03')
        r = client.payment_event(tenant, pay_community, member, eid, oid, amount=amount, **pay_kw)
        rs, pts, reason = _reward(r)
        return _expect(
            _ok(r) and rs == 'NOT_GRANTED' and int(pts or 0) == 0
            and reason == 'COMMUNITY_DISABLED',
            'T03 rule off: community=%s reward=%s pts=%s reason=%s' % (pay_community, rs, pts, reason)
        )

    def t04():
        eid = _uid('evt_t04')
        oid = _uid('PAY_T04')
        r = client.payment_event(tenant, community_x, member, eid, oid, amount=amount, **pay_kw)
        return _expect(
            r.get('code') == 'COMMUNITY_NOT_MAPPED',
            'T04 unmapped: code=%s http=%s' % (r.get('code'), r.get('http'))
        )

    def t05():
        eid = _uid('evt_t05')
        oid = _uid('PAY_T05')
        r = client.payment_event(tenant, community, member_pending, eid, oid, amount=amount, **pay_kw)
        return _expect(
            r.get('code') == 'MEMBER_NOT_LINKED',
            'T05 not linked: code=%s' % r.get('code')
        )

    def t06():
        eid = _uid('evt_t06')
        oid = _uid('PAY_T06')
        r1 = client.payment_event(tenant, community, member, eid, oid, amount=amount, **pay_kw)
        bal1 = (r1.get('data') or {}).get('mall_points_balance')
        r2 = client.payment_event(tenant, community, member, eid, oid, amount=amount, **pay_kw)
        bal2 = (r2.get('data') or {}).get('mall_points_balance')
        rs2, pts2, _ = _reward(r2)
        return _expect(
            _ok(r1) and _ok(r2) and rs2 == 'GRANTED'
            and bal1 is not None and bal2 is not None and bal1 == bal2,
            'T06 idempotent: bal1=%s bal2=%s pts=%s' % (bal1, bal2, pts2)
        )

    def t07():
        eid = _uid('evt_t07')
        oid = _uid('PAY_T07')
        r1 = client.payment_event(tenant, community, member, eid, oid, amount=amount, **pay_kw)
        # 同 event_id、改金额
        r2 = client.payment_event(tenant, community, member, eid, oid, amount='31.00', **pay_kw)
        return _expect(
            _ok(r1) and r2.get('code') == 'EVENT_ID_CONFLICT' and r2.get('http') == 409,
            'T07 conflict: first=%s second=%s/%s' % (r1.get('code'), r2.get('http'), r2.get('code'))
        )

    def t08():
        oid = _uid('PAY_T08')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t08a'), oid, amount=amount, **pay_kw)
        bal1 = (r1.get('data') or {}).get('mall_points_balance')
        r2 = client.payment_event(tenant, community, member, _uid('evt_t08b'), oid, amount=amount, **pay_kw)
        bal2 = (r2.get('data') or {}).get('mall_points_balance')
        pts2 = int((r2.get('data') or {}).get('points_granted') or 0)
        return _expect(
            _ok(r1) and _ok(r2)
            and bal1 is not None and bal2 is not None and bal1 == bal2
            and pts2 == expect_pts,
            'T08 order uniq: bal1=%s bal2=%s pts2=%s code2=%s' % (bal1, bal2, pts2, r2.get('code'))
        )

    def t09():
        eid = _uid('evt_t09')
        oid = _uid('PAY_T09')
        r1 = client.payment_event(tenant, community, member, eid, oid, amount=amount, **pay_kw)
        # 模拟响应丢失：直接查 API-04
        path = '/open-api/property/v1/events/' + eid
        r2 = client.call('GET', path)
        d1 = (r1.get('data') or {}).get('reward_status')
        d2 = (r2.get('data') or {}).get('reward_status')
        return _expect(
            _ok(r1) and _ok(r2) and d1 == d2 == 'GRANTED',
            'T09 query after loss: submit=%s query=%s' % (d1, d2)
        )

    def t10():
        # 坏签名
        r_bad = client.call(
            'POST', '/open-api/property/v1/payments/events',
            {
                'property_tenant_id': tenant,
                'property_community_id': community,
                'property_member_id': member,
                'event_id': _uid('evt_t10'),
                'event_type': 'PAYMENT_SUCCEEDED',
                'occurred_at': '2026-10-21T08:10:00Z',
                'payment': {
                    'property_order_id': _uid('PAY_T10'),
                    'payment_type': 'ONLINE',
                    'business_type': 'PROPERTY_FEE',
                    'payment_status': 'SUCCEEDED',
                    'amount': amount,
                    'currency': 'CNY',
                    'paid_at': '2026-10-21T08:09:30Z',
                },
            },
            force_sig='deadbeef' * 8,
        )
        # 过期时间戳（>5min）
        old_ts = str(int(time.time() * 1000) - 600000)
        r_old = client.call(
            'POST', '/open-api/property/v1/payments/events',
            {
                'property_tenant_id': tenant,
                'property_community_id': community,
                'property_member_id': member,
                'event_id': _uid('evt_t10b'),
                'event_type': 'PAYMENT_SUCCEEDED',
                'occurred_at': '2026-10-21T08:10:00Z',
                'payment': {
                    'property_order_id': _uid('PAY_T10B'),
                    'payment_type': 'ONLINE',
                    'business_type': 'PROPERTY_FEE',
                    'payment_status': 'SUCCEEDED',
                    'amount': amount,
                    'currency': 'CNY',
                    'paid_at': '2026-10-21T08:09:30Z',
                },
            },
            force_ts=old_ts,
        )
        return _expect(
            r_bad.get('code') == 'AUTH_FAILED' and r_old.get('code') == 'AUTH_FAILED',
            'T10 auth: bad_sig=%s expired=%s' % (r_bad.get('code'), r_old.get('code'))
        )

    def t11():
        body = {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'property_member_id': member,
            'event_id': _uid('evt_t11'),
            'event_type': 'PAYMENT_SUCCEEDED',
            'occurred_at': '2026-10-21T08:10:00Z',
            'payment': {
                'property_order_id': _uid('PAY_T11'),
                'payment_type': 'ONLINE',
                'business_type': 'PROPERTY_FEE',
                'payment_status': 'SUCCEEDED',
                'amount': amount,
                'currency': 'CNY',
                'paid_at': '2026-10-21T08:09:30Z',
            },
        }
        fixed_nonce = 'nonce_replay_' + uuid.uuid4().hex
        r1 = client.call('POST', '/open-api/property/v1/payments/events', body, force_nonce=fixed_nonce)
        r2 = client.call('POST', '/open-api/property/v1/payments/events', body, force_nonce=fixed_nonce)
        return _expect(
            _ok(r1) and r2.get('code') == 'AUTH_FAILED',
            'T11 nonce replay: first=%s second=%s' % (r1.get('code'), r2.get('code'))
        )

    def t12():
        # 兼容保留：完整多小区断言见 T12R（community_second）
        mid = member
        community2 = cfg.get('community_second', 'community_10242')
        r_sync = client.call('POST', '/open-api/property/v1/members/sync', {
            'property_tenant_id': tenant,
            'property_community_id': community2,
            'members': [{
                'property_member_id': mid,
                'mobile': cfg.get('member_linked_mobile', '+8613800000000'),
                'display_name': 'E2E-Multi',
                'status': 'ACTIVE',
                'updated_at': '2026-10-21T08:00:00Z',
            }],
        })
        path = '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (mid, tenant)
        r_q = client.call('GET', path)
        st = (r_q.get('data') or {}).get('link_status')
        uid = (r_q.get('data') or {}).get('mall_user_id')
        return _expect(
            _ok(r_sync) and _ok(r_q) and st == 'LINKED' and str(uid) == '10001',
            'T12 multi-community keep link: sync=%s status=%s uid=%s' % (r_sync.get('code'), st, uid)
        )

    def t13():
        mobile = cfg.get('conflict_mobile') or ''
        if not cfg.get('conflict_mobile_ready') or not mobile:
            return None, 'SKIP T13: run 005_seed_t03_t13.sql and set conflict_mobile_ready=true'
        r = client.call('POST', '/open-api/property/v1/members/sync', {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'members': [{
                'property_member_id': _uid('owner_conflict'),
                'mobile': mobile,
                'display_name': 'Conflict',
                'status': 'ACTIVE',
                'updated_at': '2026-10-21T08:00:00Z',
            }],
        })
        items = ((r.get('data') or {}).get('items') or [{}])
        result = items[0].get('result') if items else None
        link = items[0].get('link_status') if items else None
        return _expect(
            _ok(r) and result == 'CONFLICT',
            'T13 phone conflict: result=%s link=%s' % (result, link)
        )

    def t14():
        # 积分服务失败难以在模拟器注入；校验非法 points 字段被拒 + 坏 JSON 边界
        r_pts = client.payment_event(
            tenant, community, member, _uid('evt_t14'), _uid('PAY_T14'),
            amount=amount, points=999, **pay_kw
        )
        r_miss = client.call('POST', '/open-api/property/v1/payments/events', {'event_id': 'x'})
        return _expect(
            r_pts.get('code') == 'INVALID_ARGUMENT' and r_miss.get('code') == 'INVALID_ARGUMENT',
            'T14 exception paths: points_field=%s missing=%s (points-svc failure needs fault inject)' % (
                r_pts.get('code'), r_miss.get('code'))
        )

    def t15():
        # 先成功再全额冲正：实扣积分，reward=REVERSED / REVERSAL_APPLIED
        oid = _uid('PAY_T15')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t15a'), oid, amount=amount, **pay_kw)
        bal1 = (r1.get('data') or {}).get('mall_points_balance')
        r2 = client.payment_event(
            tenant, community, member, _uid('evt_t15b'), oid,
            amount=amount, event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        rs, pts, reason = _reward(r2)
        bal2 = (r2.get('data') or {}).get('mall_points_balance')
        bal_ok = True
        if bal1 is not None and bal2 is not None:
            bal_ok = (int(bal2) == int(bal1) - expect_pts)
        return _expect(
            _ok(r1) and _ok(r2) and rs == 'REVERSED'
            and reason == 'REVERSAL_APPLIED' and int(pts or 0) == expect_pts and bal_ok,
            'T15 reverse: first=%s second=%s/%s reason=%s pts=%s bal %s→%s' % (
                r1.get('code'), r2.get('code'), rs, reason, pts, bal1, bal2)
        )

    def t17():
        # 前置校验：缴费后全额退，积分充足
        oid = _uid('PAY_T17')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t17a'), oid, amount=amount, **pay_kw)
        if not _ok(r1):
            return _expect(False, 'T17 grant failed: %s' % r1.get('code'))
        rc = client.refund_check(tenant, member, oid, amount, amount)
        d = rc.get('data') or {}
        return _expect(
            _ok(rc) and d.get('refund_allowed') is True and d.get('points_sufficient') is True
            and int(d.get('required_deduct_points') or 0) == expect_pts
            and int(d.get('points_shortage') or 0) == 0,
            'T17 refunds/check ok: allowed=%s need=%s bal=%s code=%s' % (
                d.get('refund_allowed'), d.get('required_deduct_points'),
                d.get('current_available_points'), rc.get('code'))
        )

    def t18():
        # 前置校验：原单金额不一致
        oid = _uid('PAY_T18')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t18a'), oid, amount=amount, **pay_kw)
        if not _ok(r1):
            return _expect(False, 'T18 grant failed: %s' % r1.get('code'))
        wrong = '%.2f' % (float(amount) + 1.0)
        rc = client.refund_check(tenant, member, oid, wrong, amount)
        return _expect(
            rc.get('code') == 'AMOUNT_MISMATCH',
            'T18 amount mismatch: code=%s' % rc.get('code')
        )

    def t19():
        # 前置校验：退款超额
        oid = _uid('PAY_T19')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t19a'), oid, amount=amount, **pay_kw)
        if not _ok(r1):
            return _expect(False, 'T19 grant failed: %s' % r1.get('code'))
        over = '%.2f' % (float(amount) + 0.01)
        rc = client.refund_check(tenant, member, oid, amount, over)
        return _expect(
            rc.get('code') == 'REFUND_AMOUNT_EXCEEDED',
            'T19 refund exceeded: code=%s' % rc.get('code')
        )

    def t20():
        # 部分退 + 前置校验累计：先退 1/3，再 check 另 1/3
        oid = _uid('PAY_T20')
        r1 = client.payment_event(tenant, community, member, _uid('evt_t20a'), oid, amount=amount, **pay_kw)
        if not _ok(r1):
            return _expect(False, 'T20 grant failed: %s' % r1.get('code'))
        part = '%.2f' % (float(amount) / 3.0)
        # floor(expect_pts * part / amount)
        need1 = int(float(expect_pts) * float(part) / float(amount))
        r2 = client.payment_event(
            tenant, community, member, _uid('evt_t20b'), oid,
            amount=part, event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        rs2, pts2, reason2 = _reward(r2)
        rc = client.refund_check(tenant, member, oid, amount, part)
        d = rc.get('data') or {}
        # 第二次部分：累计 2*part → cumulative_pts - hist
        cum = float(part) * 2
        need2 = int(float(expect_pts) * cum / float(amount)) - int(pts2 or 0)
        if need2 < 0:
            need2 = 0
        return _expect(
            _ok(r2) and rs2 == 'REVERSED' and reason2 == 'REVERSAL_APPLIED'
            and int(pts2 or 0) == need1 and _ok(rc)
            and int(d.get('required_deduct_points') or -1) == need2,
            'T20 partial: rev_pts=%s(need1=%s) check_need=%s(expect=%s) code=%s' % (
                pts2, need1, d.get('required_deduct_points'), need2, rc.get('code'))
        )

    def t16():
        # 跨租户：请求体 tenant 与 client 登记不一致 → PERMISSION_DENIED
        other = cfg.get('foreign_tenant_id', 'tenant_foreign_xxx')
        eid = _uid('evt_t16')
        oid = _uid('PAY_T16')
        r = client.payment_event(other, community, member, eid, oid, amount=amount, **pay_kw)
        return _expect(
            r.get('code') == 'PERMISSION_DENIED',
            'T16 cross-tenant: code=%s' % r.get('code')
        )

    def ex_health():
        r = client.call('GET', '/open-api/property/v1/health')
        return _expect(_ok(r), 'health: %s' % r.get('code'))

    def ex_community_sync():
        r = client.call('POST', '/open-api/property/v1/communities/sync', {
            'property_tenant_id': tenant,
            'communities': [{
                'property_community_id': community,
                'community_name': '联调测试小区',
                'status': 'ACTIVE',
                'updated_at': '2026-10-21T08:00:00Z',
            }],
        })
        return _expect(_ok(r), 'communities/sync: %s' % r.get('code'))

    def ex_member_pending():
        r = client.call('POST', '/open-api/property/v1/members/sync', {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'members': [{
                'property_member_id': _uid('owner_new'),
                'mobile': '+861399000%s' % (uuid.uuid4().int % 10000),
                'display_name': 'Unknown',
                'status': 'ACTIVE',
                'updated_at': '2026-10-21T08:00:00Z',
            }],
        })
        items = ((r.get('data') or {}).get('items') or [{}])
        result = items[0].get('result') if items else None
        return _expect(
            _ok(r) and result in ('PENDING_VERIFICATION', 'PENDING', 'CONFLICT'),
            'member unknown mobile: result=%s' % result
        )

    def ex_amount_format():
        r = client.payment_event(
            tenant, community, member, _uid('evt_amt'), _uid('PAY_AMT'),
            amount='30.001', **pay_kw
        )
        return _expect(
            r.get('code') == 'INVALID_ARGUMENT',
            'bad amount: code=%s' % r.get('code')
        )

    def _tier_case(tag, start, end, fee_code='B001'):
        def _fn():
            if str(cfg.get('points_rule_mode') or '') != 'amount_multiplier_by_months':
                return None, 'SKIP %s: set points_rule_mode=amount_multiplier_by_months 并发布合同档规则' % tag
            months = months_from_period(start, end)
            expect = expected_grant_points('1000.00', cfg, months=months)
            # 只传 period：不传 billing_months，由商城按契约推算月数
            kw = payment_period_kwargs(
                cfg,
                period_start=start,
                period_end=end,
                fee_item_code=fee_code,
                billing_months=None,
            )
            r = client.payment_event(
                tenant, community, member, _uid('evt_' + tag.lower()), _uid('PAY_' + tag),
                amount='1000.00', payment_type='ONLINE', **kw)
            rs, pts, reason = _reward(r)
            return _expect(
                _ok(r) and rs == 'GRANTED' and int(pts or 0) == int(expect),
                '%s months=%s fee=%s pts=%s expect=%s reason=%s' % (
                    tag, months, fee_code, pts, expect, reason)
            )
        return _fn

    def pt04_no_period():
        if str(cfg.get('points_rule_mode') or '') != 'amount_multiplier_by_months':
            return None, 'SKIP PT04: points_rule_mode 非周期档'
        # 故意不传 period/billing_months → 回退现网 amount×points_per_yuan
        flat = int(float(cfg.get('points_per_yuan') or 1))
        expect_flat = int(float('100.00') * flat)
        r = client.payment_event(
            tenant, community, member, _uid('evt_pt04'), _uid('PAY_PT04'),
            amount='100.00', payment_type='ONLINE', fee_item_code='B001')
        rs, pts, reason = _reward(r)
        return _expect(
            _ok(r) and rs == 'GRANTED' and int(pts or 0) == expect_flat,
            'PT04 no period fallback flat: reward=%s pts=%s expect=%s reason=%s' % (
                rs, pts, expect_flat, reason)
        )

    def pt05_fee_b002():
        return _tier_case('PT05', '2026-01-01', '2026-06-30', 'B002')()

    def pt06_fee_muiti():
        return _tier_case('PT06', '2026-01-01', '2026-06-30', 'MUITI')()

    core = [
        _case('EX00', 'health', ex_health),
        _case('EX01', 'communities/sync', ex_community_sync),
        _case('EX02', 'members/sync unknown mobile', ex_member_pending),
        _case('EX03', 'invalid amount format', ex_amount_format),
        _case('PT01', 'tier <半年 ×1.0 (3月)', _tier_case('PT01', '2026-01-01', '2026-03-31')),
        _case('PT02', 'tier 半年 ×1.2 (6月)', _tier_case('PT02', '2026-01-01', '2026-06-30')),
        _case('PT03', 'tier ≥1年 ×1.5 (12月)', _tier_case('PT03', '2026-01-01', '2026-12-31')),
        _case('PT04', 'no period → flat points_per_yuan', pt04_no_period),
        _case('PT05', 'tier B002 车位费 半年', pt05_fee_b002),
        _case('PT06', 'tier MUITI 合并项 半年', pt06_fee_muiti),
        _case('T01', 'online payment grant', t01),
        _case('T02', 'offline payment grant', t02),
        _case('T03', 'rule disabled NOT_GRANTED', t03),
        _case('T04', 'community not mapped', t04),
        _case('T05', 'member not linked', t05),
        _case('T06', 'idempotent same event_id', t06),
        _case('T07', 'event_id body conflict', t07),
        _case('T08', 'same order different event_id', t08),
        _case('T09', 'query after response loss', t09),
        _case('T10', 'bad signature / expired ts', t10),
        _case('T11', 'nonce replay', t11),
        _case('T12', 'multi-community keep link', t12),
        _case('T13', 'mobile conflict', t13),
        _case('T14', 'exception / invalid points field', t14),
        _case('T15', 'payment reversed (clawback)', t15),
        _case('T16', 'cross-tenant denied', t16),
        _case('T17', 'refunds/check sufficient', t17),
        _case('T18', 'refunds/check amount mismatch', t18),
        _case('T19', 'refunds/check amount exceeded', t19),
        _case('T20', 'partial reverse + check cumulative', t20),
    ]
    from scenarios_robust import build_robust_scenarios
    return core + build_robust_scenarios(cfg, client)
