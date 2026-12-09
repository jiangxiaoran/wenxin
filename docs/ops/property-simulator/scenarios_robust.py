# -*- coding: utf-8 -*-
"""
健壮性扩展用例：会员同步 / 规则边界 / 鉴权细项 / 对账 / 恢复路径。
依赖：005 + 006 种子；config 中 unique mobile / community_* / 可选 db。
"""
from __future__ import print_function
import time
import uuid

import dbutil
from points_util import expected_grant_points, payment_period_kwargs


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


def _sync_member(client, tenant, community, mid, mobile, name='Robust'):
    return client.call('POST', '/open-api/property/v1/members/sync', {
        'property_tenant_id': tenant,
        'property_community_id': community,
        'members': [{
            'property_member_id': mid,
            'mobile': mobile,
            'display_name': name,
            'status': 'ACTIVE',
            'updated_at': '2026-10-21T08:00:00Z',
        }],
    })


def _item0(r):
    items = ((r.get('data') or {}).get('items') or [{}])
    return items[0] if items else {}


def build_robust_scenarios(cfg, client):
    tenant = cfg['tenant_id']
    community = cfg['community_mapped']
    community_x = cfg.get('community_unmapped', 'community_not_mapped_x')
    community2 = cfg.get('community_second', 'community_10242')
    community_no_rule = cfg.get('community_no_rule', 'community_no_rule')
    community_inactive = cfg.get('community_inactive', 'community_inactive')
    member = cfg['member_linked']
    amount = cfg.get('amount', '30.00')
    pay_kw = payment_period_kwargs(cfg)
    linked_uid = int(cfg.get('member_linked_user_id') or cfg.get('member_joint_user_id') or 10001)

    def _pts(amt):
        p = expected_grant_points(amt, cfg)
        return 0 if p is None else int(p)

    # 静态配置作兜底；有 db 时动态分配未 LINKED 的唯一手机号，保证套件可重复跑
    _pool = dbutil.allocate_unique_users(cfg, 3) if dbutil.available(cfg) else []
    if len(_pool) >= 3:
        unique_user, unique_mobile = _pool[0]
        unique_user_b, unique_mobile_b = _pool[1]
        _recover_user, recover_mobile = _pool[2]
    else:
        unique_mobile = cfg.get('member_unique_mobile', '18717964618')
        unique_user = int(cfg.get('member_unique_user_id', 10003))
        unique_mobile_b = cfg.get('member_unique_mobile_b', '18924071446')
        unique_user_b = int(cfg.get('member_unique_user_id_b', 10004))
        recover_mobile = cfg.get('member_recover_mobile', '18608922623')
    secret = cfg.get('secret', '')

    def mem01():
        if dbutil.available(cfg) and len(_pool) < 1:
            return None, 'SKIP MEM-01: no free unique mobile in DB'
        mid = _uid('owner_mem01')
        r = _sync_member(client, tenant, community, mid, unique_mobile, 'MEM01')
        it = _item0(r)
        path = '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (mid, tenant)
        rq = client.call('GET', path)
        st = (rq.get('data') or {}).get('link_status')
        uid = (rq.get('data') or {}).get('mall_user_id')
        return _expect(
            _ok(r) and it.get('result') == 'LINKED' and st == 'LINKED'
            and str(uid) == str(unique_user),
            'MEM-01 unique mobile → LINKED: result=%s status=%s mall_user=%s expect=%s' % (
                it.get('result'), st, uid, unique_user)
        )

    def mem05():
        r1 = _sync_member(client, tenant, community, member,
                          cfg.get('member_linked_mobile', '+8613800000000'), 'MEM05a')
        r2 = _sync_member(client, tenant, community, member,
                          cfg.get('member_linked_mobile', '+8613800000000'), 'MEM05b')
        it1, it2 = _item0(r1), _item0(r2)
        cnt = None
        if dbutil.available(cfg):
            cnt = dbutil.count_user_maps(cfg, tenant, member)
        ok_cnt = (cnt is None) or (cnt == 1)
        return _expect(
            _ok(r1) and _ok(r2)
            and it1.get('result') == 'LINKED' and it2.get('result') == 'LINKED'
            and ok_cnt,
            'MEM-05 resync no double map: r1=%s r2=%s rows=%s' % (
                it1.get('result'), it2.get('result'), cnt)
        )

    def mem06():
        # 已 LINKED 改手机：不转绑（改成库中不存在的号，也不应转绑）
        alt = '13988%06d' % (uuid.uuid4().int % 1000000)
        r = _sync_member(client, tenant, community, member, alt, 'MEM06-rebind-attempt')
        it = _item0(r)
        mall_uid = it.get('mall_user_id')
        if mall_uid is None and dbutil.available(cfg):
            row = dbutil.get_user_map(cfg, tenant, member)
            mall_uid = row[0] if row else None
        path = '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (member, tenant)
        rq = client.call('GET', path)
        keep = (rq.get('data') or {}).get('mall_user_id')
        return _expect(
            _ok(r) and it.get('result') == 'LINKED'
            and str(keep) == str(linked_uid) and str(mall_uid) == str(linked_uid),
            'MEM-06 no rebind: result=%s mall_user=%s link=%s expect=%s' % (
                it.get('result'), mall_uid, keep, linked_uid)
        )

    def mem09():
        # 现网：同一 mall_user 可 LINKED 多个 property_member_id（一人多业主），不再 CONFLICT
        if dbutil.available(cfg) and len(_pool) < 2:
            return None, 'SKIP MEM-09: need 2 free unique mobiles'
        mid1 = _uid('owner_m09a')
        mid2 = _uid('owner_m09b')
        r1 = _sync_member(client, tenant, community, mid1, unique_mobile_b, 'MEM09a')
        r2 = _sync_member(client, tenant, community, mid2, unique_mobile_b, 'MEM09b')
        it1, it2 = _item0(r1), _item0(r2)
        return _expect(
            _ok(r1) and it1.get('result') == 'LINKED'
            and str(it1.get('mall_user_id')) == str(unique_user_b)
            and _ok(r2) and it2.get('result') == 'LINKED'
            and str(it2.get('mall_user_id')) == str(unique_user_b),
            'MEM-09 same mall_user multi pmid LINKED: first=%s/%s second=%s/%s' % (
                it1.get('result'), it1.get('mall_user_id'),
                it2.get('result'), it2.get('mall_user_id'))
        )

    def t12fix():
        # 真正第二小区（非同 community 重复 sync）
        r_sync = _sync_member(
            client, tenant, community2, member,
            cfg.get('member_linked_mobile', '+8613800000000'), 'T12-multi',
        )
        path = '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (member, tenant)
        rq = client.call('GET', path)
        st = (rq.get('data') or {}).get('link_status')
        n = None
        if dbutil.available(cfg):
            n = dbutil.count_member_communities(cfg, tenant, member)
        ok_n = (n is None) or (n >= 2)
        return _expect(
            _ok(r_sync) and _ok(rq) and st == 'LINKED' and ok_n,
            'T12-fix multi-community: status=%s communities=%s sync=%s' % (
                st, n, r_sync.get('code'))
        )

    def ex01b():
        cid = _uid('community_new')
        r = client.call('POST', '/open-api/property/v1/communities/sync', {
            'property_tenant_id': tenant,
            'communities': [{
                'property_community_id': cid,
                'community_name': '新小区待映射',
                'status': 'ACTIVE',
                'updated_at': '2026-10-21T08:00:00Z',
            }],
        })
        items = ((r.get('data') or {}).get('items') or [{}])
        it = items[0] if items else {}
        ms = it.get('mapping_status')
        mid = it.get('mall_community_id')
        return _expect(
            _ok(r) and ms == 'PENDING_MAPPING' and (mid in (None, '', 0, '0')),
            'EX01b new community PENDING: status=%s mall_id=%s' % (ms, mid)
        )

    def rule04():
        eid = _uid('evt_r04')
        oid = _uid('PAY_R04')
        r = client.payment_event(tenant, community_no_rule, member, eid, oid, amount=amount, **pay_kw)
        rs, pts, reason = _reward(r)
        return _expect(
            _ok(r) and rs == 'NOT_GRANTED' and int(pts or 0) == 0 and reason == 'RULE_NOT_FOUND',
            'RULE-04 no rule: reward=%s pts=%s reason=%s' % (rs, pts, reason)
        )

    def rule07():
        # flat: floor(1.15*10)=11；合同档: floor(1.15*mult)
        expect = _pts('1.15')
        eid = _uid('evt_r07')
        oid = _uid('PAY_R07')
        r = client.payment_event(tenant, community, member, eid, oid, amount='1.15', **pay_kw)
        rs, pts, _ = _reward(r)
        return _expect(
            _ok(r) and rs == 'GRANTED' and int(pts or 0) == expect,
            'RULE-07 floor pts: reward=%s pts=%s expect=%s' % (rs, pts, expect)
        )

    def rule05():
        if not dbutil.available(cfg):
            return None, 'SKIP RULE-05: config.db required'
        expect = _pts('2.00')
        eid = _uid('evt_r05')
        oid = _uid('PAY_R05')
        r1 = client.payment_event(tenant, community, member, eid, oid, amount='2.00', **pay_kw)
        rs1, pts1, _ = _reward(r1)
        if not (_ok(r1) and rs1 == 'GRANTED' and int(pts1 or 0) == expect):
            return False, 'RULE-05 setup grant failed: %s/%s expect=%s' % (rs1, pts1, expect)
        mall_cid = int(cfg.get('mall_community_id') or 1)
        # 插入更高版本规则（不影响已落库事件）；测完必须删除，避免 resolve 命中新版本
        dbutil.insert_rule_version(cfg, mall_cid, 99, 1, 99.0, 'RULE-05 test bump')
        try:
            rq = client.call('GET', '/open-api/property/v1/events/' + eid)
            pts_q = int((rq.get('data') or {}).get('points_granted') or -1)
        finally:
            dbutil.delete_rule_version(cfg, mall_cid, 99)
        return _expect(
            _ok(rq) and pts_q == expect,
            'RULE-05 history not recalculated: granted=%s query=%s' % (pts1, pts_q)
        )

    def map_inact():
        eid = _uid('evt_inact')
        oid = _uid('PAY_INACT')
        r = client.payment_event(tenant, community_inactive, member, eid, oid, amount=amount, **pay_kw)
        return _expect(
            r.get('code') == 'COMMUNITY_NOT_MAPPED',
            'MAP-INACT inactive community: code=%s' % r.get('code')
        )

    def auth_skew():
        pay = {
            'property_order_id': _uid('PAY_SKEW_OK'),
            'payment_type': 'ONLINE',
            'business_type': 'PROPERTY_FEE',
            'payment_status': 'SUCCEEDED',
            'amount': '1.00',
            'currency': 'CNY',
            'paid_at': '2026-10-21T08:09:30Z',
        }
        pay.update(pay_kw)
        body = {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'property_member_id': member,
            'event_id': _uid('evt_skew_ok'),
            'event_type': 'PAYMENT_SUCCEEDED',
            'occurred_at': '2026-10-21T08:10:00Z',
            'payment': pay,
        }
        ts_in = str(int(time.time() * 1000) - 240000)   # -4min
        ts_out = str(int(time.time() * 1000) - 360000)  # -6min
        r_in = client.call('POST', '/open-api/property/v1/payments/events', dict(body), force_ts=ts_in)
        body['event_id'] = _uid('evt_skew_out')
        body['payment'] = dict(body['payment'])
        body['payment']['property_order_id'] = _uid('PAY_SKEW_OUT')
        r_out = client.call('POST', '/open-api/property/v1/payments/events', body, force_ts=ts_out)
        return _expect(
            _ok(r_in) and r_out.get('code') == 'AUTH_FAILED',
            'AUTH-SKEW ±4min ok / ±6min deny: in=%s out=%s' % (r_in.get('code'), r_out.get('code'))
        )

    def auth_hdr():
        r = client.call('GET', '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (
            member, tenant), auth=False)
        return _expect(
            r.get('code') == 'AUTH_FAILED',
            'AUTH-HDR missing headers: code=%s' % r.get('code')
        )

    def auth_key():
        path = '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (member, tenant)
        r = client.call('GET', path, force_key_id='key_does_not_exist')
        return _expect(
            r.get('code') == 'AUTH_FAILED',
            'AUTH-KEY wrong key_id: code=%s' % r.get('code')
        )

    def api04_404():
        r = client.call('GET', '/open-api/property/v1/events/evt_not_exist_' + uuid.uuid4().hex[:8])
        return _expect(
            r.get('code') == 'NOT_FOUND' and r.get('http') == 404,
            'API04-404: code=%s http=%s' % (r.get('code'), r.get('http'))
        )

    def pay_val():
        # bad business_type
        r1 = client.call('POST', '/open-api/property/v1/payments/events', {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'property_member_id': member,
            'event_id': _uid('evt_pval1'),
            'event_type': 'PAYMENT_SUCCEEDED',
            'occurred_at': '2026-10-21T08:10:00Z',
            'payment': {
                'property_order_id': _uid('PAY_PVAL1'),
                'payment_type': 'ONLINE',
                'business_type': 'RENT',
                'payment_status': 'SUCCEEDED',
                'amount': amount,
                'currency': 'CNY',
                'paid_at': '2026-10-21T08:09:30Z',
            },
        })
        # missing paid_at
        r2 = client.call('POST', '/open-api/property/v1/payments/events', {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'property_member_id': member,
            'event_id': _uid('evt_pval2'),
            'event_type': 'PAYMENT_SUCCEEDED',
            'occurred_at': '2026-10-21T08:10:00Z',
            'payment': {
                'property_order_id': _uid('PAY_PVAL2'),
                'payment_type': 'ONLINE',
                'business_type': 'PROPERTY_FEE',
                'payment_status': 'SUCCEEDED',
                'amount': amount,
                'currency': 'CNY',
            },
        })
        return _expect(
            r1.get('code') == 'INVALID_ARGUMENT' and r2.get('code') == 'INVALID_ARGUMENT',
            'PAY-VAL business_type/paid_at: %s / %s' % (r1.get('code'), r2.get('code'))
        )

    def idem10():
        # 未关联 → 失败不占 event；关联后再同 event_id 应成功
        mid = _uid('owner_idem10')
        eid = _uid('evt_idem10')
        oid = _uid('PAY_IDEM10')
        r0 = client.payment_event(tenant, community, mid, eid, oid, amount='1.00', **pay_kw)
        if r0.get('code') != 'MEMBER_NOT_LINKED':
            return False, 'IDEM-10 expect MEMBER_NOT_LINKED first, got %s' % r0.get('code')
        if dbutil.available(cfg) and len(_pool) < 3:
            return None, 'SKIP IDEM-10: need 3 free unique mobiles'
        # 使用专用恢复手机号，避免与 MEM-01/MEM-09 抢唯一号
        rs = _sync_member(client, tenant, community, mid, recover_mobile, 'IDEM10')
        it = _item0(rs)
        if it.get('result') != 'LINKED':
            return False, 'IDEM-10 link failed: %s' % it.get('result')
        expect = _pts('1.00')
        r1 = client.payment_event(tenant, community, mid, eid, oid, amount='1.00', **pay_kw)
        rs1, pts1, _ = _reward(r1)
        return _expect(
            _ok(r1) and rs1 == 'GRANTED' and int(pts1 or 0) == expect,
            'IDEM-10 recover after link: first=%s then reward=%s pts=%s expect=%s' % (
                r0.get('code'), rs1, pts1, expect)
        )

    def t15_strict():
        expect = _pts('1.00')
        oid = _uid('PAY_T15S')
        bal0 = None
        if dbutil.available(cfg):
            bal0 = dbutil.points_balance(cfg, linked_uid)
        r1 = client.payment_event(tenant, community, member, _uid('evt_t15sa'), oid, amount='1.00', **pay_kw)
        bal1 = (r1.get('data') or {}).get('mall_points_balance')
        r2 = client.payment_event(
            tenant, community, member, _uid('evt_t15sb'), oid,
            amount='1.00', event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        rs, pts, reason = _reward(r2)
        bal2 = (r2.get('data') or {}).get('mall_points_balance')
        if dbutil.available(cfg):
            bal2 = dbutil.points_balance(cfg, linked_uid)
        bal_ok = True
        if bal0 is not None and bal2 is not None:
            bal_ok = (int(bal2) == int(bal0))
        elif bal1 is not None and bal2 is not None:
            bal_ok = (int(bal2) == int(bal1) - expect)
        return _expect(
            _ok(r1) and _ok(r2) and rs == 'REVERSED'
            and reason == 'REVERSAL_APPLIED' and int(pts or 0) == expect and bal_ok,
            'T15-STRICT: reward=%s reason=%s pts=%s expect=%s bal0=%s bal2=%s' % (
                rs, reason, pts, expect, bal0, bal2)
        )

    def rfchk_idem():
        expect = _pts('2.00')
        oid = _uid('PAY_RFIDEM')
        r1 = client.payment_event(tenant, community, member, _uid('evt_rfidem_a'), oid, amount='2.00', **pay_kw)
        if not _ok(r1):
            return _expect(False, 'RFCHK-IDEM grant fail: %s' % r1.get('code'))
        bal_after_grant = (r1.get('data') or {}).get('mall_points_balance')
        eid = _uid('evt_rfidem_b')
        r2 = client.payment_event(
            tenant, community, member, eid, oid,
            amount='2.00', event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        r3 = client.payment_event(
            tenant, community, member, eid, oid,
            amount='2.00', event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        bal2 = (r2.get('data') or {}).get('mall_points_balance')
        bal3 = (r3.get('data') or {}).get('mall_points_balance')
        rs2, pts2, reason2 = _reward(r2)
        return _expect(
            _ok(r2) and _ok(r3) and rs2 == 'REVERSED' and reason2 == 'REVERSAL_APPLIED'
            and int(pts2 or 0) == expect and bal2 == bal3
            and (bal_after_grant is None or int(bal2) == int(bal_after_grant) - expect),
            'RFCHK-IDEM: pts=%s expect=%s bal_g=%s bal2=%s bal3=%s' % (
                pts2, expect, bal_after_grant, bal2, bal3)
        )

    def rfchk_insuf():
        if not dbutil.available(cfg):
            return None, 'SKIP RFCHK-INSUF: config.db required'
        expect = _pts('5.00')
        oid = _uid('PAY_RFINSUF')
        r1 = client.payment_event(tenant, community, member, _uid('evt_rfinsuf_a'), oid, amount='5.00', **pay_kw)
        if not _ok(r1):
            return _expect(False, 'RFCHK-INSUF grant fail: %s' % r1.get('code'))
        bal_grant = dbutil.points_balance(cfg, linked_uid)
        # 压低余额到 3，缺口 = expect - 3
        dbutil.execute(cfg, 'UPDATE pay_user_resource SET user_points=3 WHERE user_id=%s', (linked_uid,))
        rc = client.refund_check(tenant, member, oid, '5.00', '5.00')
        d = rc.get('data') or {}
        if bal_grant is not None:
            dbutil.execute(cfg, 'UPDATE pay_user_resource SET user_points=%s WHERE user_id=%s', (int(bal_grant), linked_uid))
        shortage = max(0, expect - 3)
        return _expect(
            _ok(rc) and d.get('points_sufficient') is False
            and d.get('refund_allowed') is False
            and int(d.get('required_deduct_points') or 0) == expect
            and int(d.get('points_shortage') or 0) == shortage
            and d.get('need_member_compensation') is True,
            'RFCHK-INSUF: need=%s short=%s allowed=%s expect=%s' % (
                d.get('required_deduct_points'), d.get('points_shortage'),
                d.get('refund_allowed'), expect)
        )

    def rfchk_neg():
        if not dbutil.available(cfg):
            return None, 'SKIP RFCHK-NEG: config.db required'
        expect = _pts('4.00')
        oid = _uid('PAY_RFNEG')
        r1 = client.payment_event(tenant, community, member, _uid('evt_rfneg_a'), oid, amount='4.00', **pay_kw)
        if not _ok(r1):
            return _expect(False, 'RFCHK-NEG grant fail: %s' % r1.get('code'))
        bal_grant = dbutil.points_balance(cfg, linked_uid)
        dbutil.execute(cfg, 'UPDATE pay_user_resource SET user_points=5 WHERE user_id=%s', (linked_uid,))
        r2 = client.payment_event(
            tenant, community, member, _uid('evt_rfneg_b'), oid,
            amount='4.00', event_type='PAYMENT_REVERSED',
            payment_status='REVERSED', reversal_of_order_id=oid,
            fee_item_code=pay_kw.get('fee_item_code', 'B001'),
        )
        rs, pts, reason = _reward(r2)
        bal = dbutil.points_balance(cfg, linked_uid)
        expect_bal = 5 - expect
        ok = (
            _ok(r2) and rs == 'REVERSED' and reason == 'REVERSAL_APPLIED'
            and int(pts or 0) == expect and bal is not None and int(bal) == expect_bal
        )
        if bal_grant is not None:
            dbutil.execute(
                cfg, 'UPDATE pay_user_resource SET user_points=%s WHERE user_id=%s',
                (int(bal_grant) - expect, linked_uid),
            )
        return _expect(ok, 'RFCHK-NEG: pts=%s bal=%s (expect %s)' % (pts, bal, expect_bal))

    def e2e10():
        if not dbutil.available(cfg):
            return None, 'SKIP E2E-10: config.db required'
        expect = _pts('3.00')
        bal0 = dbutil.points_balance(cfg, linked_uid)
        eid = _uid('evt_e2e10')
        oid = _uid('PAY_E2E10')
        r = client.payment_event(tenant, community, member, eid, oid, amount='3.00', **pay_kw)
        rs, pts, _ = _reward(r)
        if not (_ok(r) and rs == 'GRANTED' and int(pts or 0) == expect):
            return False, 'E2E-10 grant failed: %s/%s expect=%s' % (rs, pts, expect)
        row = dbutil.event_row(cfg, eid)
        if not row:
            return False, 'E2E-10 event row missing'
        hist_id = row[3]
        hist = dbutil.points_history(cfg, hist_id) if hist_id else None
        # 若事件未绑对流水，按 desc 含 event_id 再查一次
        if (not hist) or (eid not in str(hist[4] or '')) or (int(hist[3] or 0) != expect):
            alt = dbutil.fetchone(
                cfg,
                "SELECT points_log_id, user_id, points_type_id, points_log_points, points_log_desc "
                "FROM shop_user_points_history WHERE user_id=%s AND points_log_desc LIKE %s "
                "ORDER BY points_log_id DESC LIMIT 1",
                (linked_uid, '%' + eid + '%'),
            )
            if alt:
                hist = alt
                hist_id = alt[0]
        if not hist:
            return False, 'E2E-10 history missing id=%s' % hist_id
        bal1 = dbutil.points_balance(cfg, linked_uid)
        desc_ok = eid in str(hist[4] or '')
        type_ok = int(hist[2]) == 16
        pts_ok = int(float(hist[3])) == expect
        bal_ok = (bal0 is not None and bal1 == bal0 + expect)
        return _expect(
            desc_ok and type_ok and pts_ok and bal_ok and row[1] == 'GRANTED',
            'E2E-10 reconcile: hist_id=%s type=%s pts=%s bal %s→%s desc_has_eid=%s' % (
                hist_id, hist[2], hist[3], bal0, bal1, desc_ok)
        )

    def sec08():
        if not dbutil.available(cfg):
            return None, 'SKIP SEC-08: config.db required'
        # 触发一笔带手机号的 sync，再查审计表不应含 secret / 完整手机号
        mid = _uid('owner_sec08')
        probe_mobile = '1390000%s' % (uuid.uuid4().int % 10000)
        _sync_member(client, tenant, community, mid, probe_mobile, 'SEC08')
        rows = dbutil.latest_api_log_blob(cfg, 8)
        blob = u'|'.join([u'|'.join([u'' if x is None else str(x) for x in row]) for row in rows])
        bad_secret = secret and (secret in blob)
        bad_mobile = probe_mobile in blob
        return _expect(
            (not bad_secret) and (not bad_mobile),
            'SEC-08 log hygiene: secret_leaked=%s mobile_leaked=%s rows=%d' % (
                bad_secret, bad_mobile, len(rows))
        )

    def t16b():
        # 用未映射小区 + 外租户字段已由 T16 覆盖；此处强调本租户访问「完全陌生」community
        r = client.payment_event(
            tenant, community_x, member, _uid('evt_t16b'), _uid('PAY_T16B'),
            amount='1.00', **pay_kw)
        return _expect(
            r.get('code') == 'COMMUNITY_NOT_MAPPED',
            'T16b unmapped under own tenant: code=%s' % r.get('code')
        )

    return [
        _case('EX01b', 'new community stays PENDING_MAPPING', ex01b),
        _case('MEM01', 'unique mobile auto LINKED', mem01),
        _case('MEM05', 'resync no duplicate map', mem05),
        _case('MEM06', 'linked member mobile change no rebind', mem06),
        _case('MEM09', 'same mall_user multi property_member LINKED', mem09),
        _case('T12R', 'true multi-community keep LINKED', t12fix),
        _case('RULE04', 'mapped community without rule', rule04),
        _case('RULE07', 'floor points math 1.15→11', rule07),
        _case('RULE05', 'rule version bump does not rewrite history', rule05),
        _case('MAPINACT', 'inactive community rejected', map_inact),
        _case('AUTHSKEW', 'timestamp skew window 300s', auth_skew),
        _case('AUTHHDR', 'missing auth headers', auth_hdr),
        _case('AUTHKEY', 'wrong key_id', auth_key),
        _case('API404', 'GET unknown event NOT_FOUND', api04_404),
        _case('PAYVAL', 'business_type / paid_at validation', pay_val),
        _case('IDEM10', 'link then retry same event_id', idem10),
        _case('T15S', 'reversal clawback strict + balance', t15_strict),
        _case('RFCHK-IDEM', 'reverse same event_id idempotent', rfchk_idem),
        _case('RFCHK-INSUF', 'refunds/check points shortage', rfchk_insuf),
        _case('RFCHK-NEG', 'reverse allows negative balance', rfchk_neg),
        _case('E2E10', 'event ↔ history ↔ balance reconcile', e2e10),
        _case('SEC08', 'api log no secret/mobile', sec08),
        _case('T16b', 'unmapped community own tenant', t16b),
    ]
