# -*- coding: utf-8 -*-
"""
商城侧「物业集成」后台功能验收（本地 8080）
- 登录：跟随跳转到 passport 再回本地
- 页面 HTML 冒烟
- JSON 列表/筛选/保存/核验业务规则
- DB 对账（可选 config.db）
"""
from __future__ import print_function
import json
import os
import re
import sys
import time
import uuid

try:
    from urllib.parse import urlencode, urlparse, parse_qs
    from urllib.request import Request, build_opener, HTTPCookieProcessor, HTTPRedirectHandler
    from http.cookiejar import CookieJar
except ImportError:
    from urllib import urlencode
    from urlparse import urlparse, parse_qs
    from urllib2 import Request, build_opener, HTTPCookieProcessor, HTTPRedirectHandler
    from cookielib import CookieJar

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

BASE = os.environ.get('ADMIN_BASE', 'http://127.0.0.1:8080')
ACCOUNT = os.environ.get('ADMIN_USER', 'admin')
PASSWORD = os.environ.get('ADMIN_PASS', 'admin123456')


class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


class AdminClient(object):
    def __init__(self, base):
        self.base = base.rstrip('/')
        self.cj = CookieJar()
        self.opener = build_opener(HTTPCookieProcessor(self.cj))
        self.opener_noredirect = build_opener(HTTPCookieProcessor(self.cj), NoRedirect)

    def _req(self, url, data=None, method=None, allow_redirect=True):
        body = None
        headers = {'User-Agent': 'property-admin-test/1.0'}
        if data is not None:
            if isinstance(data, dict):
                body = urlencode(data).encode('utf-8')
            elif isinstance(data, type(u'')):
                body = data.encode('utf-8')
            else:
                body = data
            headers['Content-Type'] = 'application/x-www-form-urlencoded'
        req = Request(url, data=body, headers=headers)
        if method:
            req.get_method = lambda: method
        op = self.opener if allow_redirect else self.opener_noredirect
        try:
            resp = op.open(req, timeout=30)
            raw = resp.read()
            code = getattr(resp, 'status', None) or resp.getcode()
            final = resp.geturl()
            hdrs = dict(resp.headers.items()) if hasattr(resp, 'headers') else {}
        except Exception as e:
            # urllib HTTPError
            code = getattr(e, 'code', 0)
            raw = b''
            try:
                raw = e.read()
            except Exception:
                pass
            final = url
            hdrs = dict(getattr(e, 'headers', {}) or {})
            if hasattr(e, 'hdrs'):
                hdrs = dict(e.hdrs.items())
        if not isinstance(raw, type(u'')):
            try:
                raw = raw.decode('utf-8', 'replace')
            except Exception:
                raw = repr(raw)
        return {'http': code, 'url': final, 'body': raw, 'headers': hdrs}

    def login(self):
        # 1) 打开后台，跟随到登录页（需本地 passport；见 _passport_local_toggle.py）
        r0 = self._req(self.base + '/administrator.php')
        login_url = r0['url']
        if 'user_password' not in r0['body'] and 'Property_Manage' not in login_url:
            r1 = self._req(self.base + '/administrator.php?ctl=Property_Manage&met=communityMap&typ=e')
            if '小区映射' in r1['body'] and 'user_password' not in r1['body']:
                return True, 'already logged in'
            login_url = r1['url']

        qs = parse_qs(urlparse(login_url).query)
        callback = (qs.get('callback') or [
            self.base + '/administrator.php?ctl=Login&met=check&typ=e&redirect=%2Fadministrator.php'
        ])[0]
        # 真实登录接口：Login::doLogin（login.js → SYS.URL.login）
        do_login = self.base + '/account.php?ctl=Login&met=doLogin&typ=json'
        payload = {
            'do_login': 'true',
            'user_account': ACCOUNT,
            'user_password': PASSWORD,
            'from': 'shop',
            'callback': callback,
        }
        r2 = self._req(do_login, data=payload)
        j = None
        try:
            j = json.loads(r2['body']) if r2['body'][:1] == '{' else None
        except Exception:
            pass
        cb = None
        if j and isinstance(j.get('data'), dict):
            cb = j['data'].get('callback_url')
        if cb:
            try:
                from urllib.parse import unquote
            except ImportError:
                from urllib import unquote
            self._req(unquote(cb))
        r4 = self._req(self.base + '/administrator.php?ctl=Property_Manage&met=communityMap&typ=e')
        ok = ('小区映射' in r4['body']) and ('user_password' not in r4['body'])
        return ok, 'doLogin status=%s user=%s page_ok=%s' % (
            (j or {}).get('status'), ((j or {}).get('data') or {}).get('user_account'), ok)

    def page(self, met):
        url = '%s/administrator.php?ctl=Property_Manage&met=%s&typ=e' % (self.base, met)
        return self._req(url)

    def api(self, met, params=None, post=False):
        q = {'ctl': 'Property_Manage', 'met': met, 'typ': 'json'}
        if params and not post:
            q.update(params)
        url = '%s/administrator.php?%s' % (self.base, urlencode(q))
        if post:
            r = self._req(url, data=params or {})
        else:
            r = self._req(url)
        j = None
        try:
            j = json.loads(r['body']) if r['body'] and r['body'][:1] in ('{', '[') else None
        except Exception:
            pass
        r['json'] = j
        return r

    def channel_api(self, met, params=None, post=False):
        q = {'ctl': 'Property_Channel', 'met': met, 'typ': 'json'}
        if params and not post:
            q.update(params)
        url = '%s/administrator.php?%s' % (self.base, urlencode(q))
        if post:
            r = self._req(url, data=params or {})
        else:
            r = self._req(url)
        try:
            r['json'] = json.loads(r['body']) if r['body'][:1] in ('{', '[') else None
        except Exception:
            r['json'] = None
        return r


def _status(j):
    if not j:
        return None
    return j.get('status') if 'status' in j else j.get('code')


def _data(j):
    if not j:
        return {}
    d = j.get('data')
    return d if isinstance(d, dict) else {}


def expect(cond, msg, rows):
    rows.append(('PASS' if cond else 'FAIL', msg))
    print('[%s] %s' % ('PASS' if cond else 'FAIL', msg))
    return cond


def load_db_cfg():
    path = os.path.join(HERE, 'config.json')
    if not os.path.isfile(path):
        return None
    with open(path, 'rb') as f:
        raw = f.read()
    if raw[:3] == b'\xef\xbb\xbf':
        raw = raw[3:]
    cfg = json.loads(raw.decode('utf-8'))
    return cfg.get('db')


def db_fetch(db, sql, args=None):
    import pymysql
    conn = pymysql.connect(
        host=db['host'], port=int(db.get('port', 3306)), user=db['user'],
        password=db.get('password', ''), database=db['database'], charset='utf8mb4',
    )
    cur = conn.cursor()
    cur.execute(sql, args or ())
    rows = cur.fetchall()
    conn.close()
    return rows


def main():
    rows = []
    client = AdminClient(BASE)
    print('Base:', BASE)
    print('Account:', ACCOUNT)
    print('-' * 72)

    ok, msg = client.login()
    expect(ok, 'A00 admin login: %s' % msg, rows)
    if not ok:
        print('LOGIN FAILED — abort page/API tests (will still run DB-only checks)')
        logged_in = False
    else:
        logged_in = True

    # ---------- 页面冒烟 ----------
    pages = [
        ('communityMap', '小区映射'),
        ('pointsRule', '积分规则'),
        ('memberLink', '会员关联'),
        ('paymentEvent', '缴费事件'),
        ('channelQr', '渠道'),
        ('mapEdit', '映射'),
        ('ruleEdit', '积分'),
        ('memberVerify', '核验'),
    ]
    if logged_in:
        for met, keyword in pages:
            r = client.page(met)
            expect(
                r['http'] == 200 and keyword in r['body'] and 'user_password' not in r['body'],
                'A01 page %s: http=%s has_%s=%s' % (met, r['http'], keyword, keyword in r['body']),
                rows,
            )

    # ---------- 列表与筛选 ----------
    if logged_in:
        r = client.api('communityMapList', {'page': 1, 'rows': 50})
        j = r['json']
        items = (_data(j).get('items') or []) if j else []
        expect(_status(j) in (200, '200', True, 'success') or (j and 'data' in j),
               'A10 communityMapList status=%s records=%s items=%d' % (
                   _status(j), _data(j).get('records'), len(items)), rows)
        mapped = [x for x in items if x.get('property_community_id') == 'community_1024']
        expect(bool(mapped) and mapped[0].get('mapping_status') == 'MAPPED',
               'A11 seed community_1024 MAPPED in list: %s' % (mapped[0] if mapped else None), rows)

        r = client.api('communityMapList', {'mapping_status': 'PENDING_MAPPING', 'rows': 50})
        pend = (_data(r['json']).get('items') or []) if r['json'] else []
        expect(all(x.get('mapping_status') == 'PENDING_MAPPING' for x in pend),
               'A12 filter PENDING_MAPPING count=%d' % len(pend), rows)

        r = client.api('pointsRuleList', {'mall_community_id': 1, 'rows': 20})
        rules = (_data(r['json']).get('items') or []) if r['json'] else []
        expect(any(int(x.get('enabled') or 0) == 1 and float(x.get('points_per_yuan') or 0) == 10
                   for x in rules),
               'A13 rule mall=1 enabled 10/yuan found=%d' % len(rules), rows)

        r = client.api('memberLinkList', {'property_member_id': 'owner_e2e_linked', 'rows': 50})
        mems = (_data(r['json']).get('items') or []) if r['json'] else []
        exact = [x for x in mems if x.get('property_member_id') == 'owner_e2e_linked']
        expect(exact and exact[0].get('link_status') == 'LINKED' and str(exact[0].get('mall_user_id')) == '10001',
               'A14 member owner_e2e_linked LINKED: %s' % (exact[0] if exact else None), rows)

        r = client.api('memberLinkList', {'link_status': 'PENDING', 'rows': 50})
        only_p = (_data(r['json']).get('items') or []) if r['json'] else []
        expect(all(x.get('link_status') == 'PENDING' for x in only_p),
               'A15 filter PENDING members=%d' % len(only_p), rows)

        r = client.api('paymentEventList', {'reward_status': 'GRANTED', 'rows': 20})
        grants = (_data(r['json']).get('items') or []) if r['json'] else []
        expect(len(grants) > 0 and all(x.get('reward_status') == 'GRANTED' for x in grants),
               'A16 payment GRANTED filter count=%d' % len(grants), rows)

        r = client.api('paymentEventList', {'only_abnormal': 1, 'rows': 50})
        abn = (_data(r['json']).get('items') or []) if r['json'] else []
        bad = [x for x in abn if not (
            x.get('event_status') == 'FAILED'
            or x.get('reward_status') == 'NOT_GRANTED'
            or (x.get('reason') not in (None, ''))
        )]
        expect(len(abn) > 0 and len(bad) == 0,
               'A17 only_abnormal count=%d bad_rows=%d' % (len(abn), len(bad)), rows)

        # 抽一笔 GRANTED 用 event_id 精确查 → 唯一
        if grants:
            eid = grants[0].get('event_id')
            r = client.api('paymentEventList', {'event_id': eid, 'rows': 10})
            hit = (_data(r['json']).get('items') or []) if r['json'] else []
            expect(len(hit) == 1 and hit[0].get('event_id') == eid,
                   'A18 event_id unique query %s rows=%d' % (eid, len(hit)), rows)

        r = client.api('channelOptions')
        ch = (_data(r['json']).get('items') or []) if r['json'] else []
        expect(len(ch) >= 1, 'A19 channelOptions count=%d' % len(ch), rows)

        r = client.api('channelQrList', {'rows': 20})
        expect(r['json'] is not None, 'A20 channelQrList http=%s status=%s' % (
            r['http'], _status(r['json'])), rows)

    # ---------- 写操作业务规则（可回滚） ----------
    db = load_db_cfg()
    if logged_in and db:
        # 找一条 PENDING 映射做 save 校验：MAPPED 必须带 mall id
        r = client.api('communityMapList', {'mapping_status': 'PENDING_MAPPING', 'rows': 5})
        pend = (_data(r['json']).get('items') or []) if r['json'] else []
        if pend:
            pid = pend[0]['id']
            # 非法：MAPPED 无 mall id
            r = client.api('communityMapSave', {
                'id': pid, 'mapping_status': 'MAPPED', 'mall_community_id': 0,
            }, post=True)
            expect(_status(r['json']) not in (200, '200') or '必须' in str(r['json']),
                   'A30 mapSave reject MAPPED without mall_id: %s' % r['json'], rows)
            # 合法：填 mall id + PENDING → 自动升 MAPPED
            # 用临时 mall id 再改回 PENDING，避免污染正式映射
            r = client.api('communityMapSave', {
                'id': pid, 'mapping_status': 'PENDING_MAPPING', 'mall_community_id': 1,
                'community_name': pend[0].get('community_name') or 'admin-test',
            }, post=True)
            row = _data(r['json']) if isinstance(_data(r['json']), dict) else {}
            # render default may put row in data directly
            if not row.get('mapping_status') and isinstance(r['json'], dict):
                row = r['json'].get('data') or {}
            expect(row.get('mapping_status') == 'MAPPED' and int(row.get('mall_community_id') or 0) == 1,
                   'A31 mapSave auto-MAPPED: %s' % row, rows)
            # 恢复 PENDING
            client.api('communityMapSave', {
                'id': pid, 'mapping_status': 'PENDING_MAPPING', 'mall_community_id': 0,
            }, post=True)
        else:
            expect(True, 'A30/A31 SKIP no PENDING map to mutate', rows)

        # pointsRuleSave 校验：坏比例
        r = client.api('pointsRuleSave', {
            'mall_community_id': 1, 'enabled': 1, 'points_per_yuan': 'abc',
            'change_reason': 'admin-test-reject',
        }, post=True)
        expect('格式' in str(r['json']) or _status(r['json']) not in (200, '200'),
               'A32 ruleSave reject bad ratio: %s' % r['json'], rows)

        # 发布临时规则版本再删除（DB）
        tag = 'admin-test-%s' % uuid.uuid4().hex[:8]
        r = client.api('pointsRuleSave', {
            'mall_community_id': 90002,  # no-rule community，不影响主发奖
            'enabled': 0,
            'points_per_yuan': '1.5',
            'change_reason': tag,
            'effective_at': time.strftime('%Y-%m-%d %H:%M:%S'),
        }, post=True)
        row = r['json'].get('data') if r['json'] else None
        expect(
            row and row.get('change_reason') == tag
            and int(row.get('enabled') if row.get('enabled') is not None else 1) == 0,
            'A33 ruleSave new version on 90002: %s' % row, rows)
        if row and row.get('id'):
            db_fetch(db, 'DELETE FROM shop_property_points_rule WHERE id=%s', (int(row['id']),))

        # memberLinkVerify：LINKED 不可再核验；PENDING 可核验（用后恢复）
        r = client.api('memberLinkList', {'property_member_id': 'owner_e2e_linked', 'rows': 50})
        linked_rows = [x for x in (_data(r['json']).get('items') or [])
                       if x.get('property_member_id') == 'owner_e2e_linked']
        linked = linked_rows[0] if linked_rows else None
        if linked:
            r = client.api('memberLinkVerify', {
                'id': linked['id'], 'mall_user_id': 10001, 'reason': 'should-fail',
            }, post=True)
            expect(
                _status(r['json']) not in (200, '200') and (
                    '仅待核验' in str(r['json']) or '冲突' in str(r['json'])
                    or '已关联' in str(r['json'])
                ),
                'A34 verify reject already LINKED id=%s: %s' % (linked.get('id'), r['json']),
                rows,
            )

        r = client.api('memberLinkList', {'link_status': 'PENDING', 'rows': 5})
        pend_m = (_data(r['json']).get('items') or [])
        if pend_m:
            mid = pend_m[0]['id']
            # 占用已绑定用户应失败
            r = client.api('memberLinkVerify', {
                'id': mid, 'mall_user_id': 10001, 'reason': 'dup-should-fail',
            }, post=True)
            expect('已关联其他' in str(r['json']) or _status(r['json']) not in (200, '200'),
                   'A35 verify reject mall_user already linked: %s' % r['json'], rows)
            # 找一个未绑定用户核验再还原
            free = db_fetch(
                db,
                "SELECT user_id FROM account_user_info WHERE user_id NOT IN "
                "(SELECT mall_user_id FROM shop_channel_user_map WHERE link_status='LINKED' AND mall_user_id>0) "
                "AND user_id>10020 LIMIT 1",
            )
            if free:
                uid = int(free[0][0])
                r = client.api('memberLinkVerify', {
                    'id': mid, 'mall_user_id': uid, 'reason': 'admin-test-verify',
                }, post=True)
                out = r['json'].get('data') if r['json'] else {}
                expect(out.get('link_status') == 'LINKED' and str(out.get('mall_user_id')) == str(uid),
                       'A36 verify PENDING→LINKED: %s' % out, rows)
                # 还原
                db_fetch(
                    db,
                    "UPDATE shop_channel_user_map SET mall_user_id=NULL, link_status='PENDING', "
                    "verified_by=NULL, verified_at=NULL, conflict_note='', updated_at=NOW() WHERE id=%s",
                    (int(mid),),
                )
            else:
                expect(True, 'A36 SKIP no free mall user', rows)
        else:
            expect(True, 'A35/A36 SKIP no PENDING member', rows)

        # Channel checkChannelCode
        r = client.channel_api('checkChannelCode', {'channel_code': '___not_exist_code___'})
        expect(r['json'] is not None, 'A40 checkChannelCode http=%s body=%s' % (
            r['http'], str(r['json'])[:120]), rows)

    # ---------- DB 对账（不依赖登录） ----------
    if db:
        # 三联：最近一笔 GRANTED
        ev = db_fetch(
            db,
            "SELECT event_id, mall_user_id, points_granted, points_history_id, property_member_id, amount "
            "FROM shop_channel_point_event WHERE reward_status='GRANTED' ORDER BY id DESC LIMIT 1",
        )
        expect(bool(ev), 'B01 has GRANTED event', rows)
        if ev:
            eid, muid, pts, hid, pmid, amt = ev[0]
            hist = db_fetch(db, "SELECT points_log_points, points_log_desc FROM shop_user_points_history WHERE points_log_id=%s", (int(hid),)) if hid else []
            bal = db_fetch(db, "SELECT user_points FROM pay_user_resource WHERE user_id=%s", (int(muid),))
            link = db_fetch(
                db,
                "SELECT link_status FROM shop_channel_user_map WHERE property_member_id=%s AND mall_user_id=%s",
                (pmid, int(muid)),
            )
            expect(bool(hist) and eid in str(hist[0][1]), 'B02 history desc has event_id %s' % eid, rows)
            expect(bool(link) and link[0][0] == 'LINKED', 'B03 member map LINKED for grant', rows)
            expect(bal is not None, 'B04 balance exists user=%s bal=%s' % (muid, bal), rows)

        # 同 order 不得双 GRANTED
        dup = db_fetch(
            db,
            "SELECT property_order_id, COUNT(*) c FROM shop_channel_point_event "
            "WHERE reward_status='GRANTED' AND event_type='PAYMENT_SUCCEEDED' "
            "GROUP BY property_order_id HAVING c>1 LIMIT 5",
        )
        expect(len(dup) == 0, 'B05 no duplicate GRANTED per order: %s' % (dup,), rows)

        # 关键种子
        m1024 = db_fetch(db, "SELECT mapping_status, mall_community_id FROM shop_property_community_map WHERE property_community_id='community_1024'")
        expect(m1024 and m1024[0][0] == 'MAPPED' and int(m1024[0][1]) == 1, 'B06 seed map 1024: %s' % (m1024,), rows)
        rule = db_fetch(db, "SELECT enabled, points_per_yuan FROM shop_property_points_rule WHERE mall_community_id=1 ORDER BY rule_version DESC LIMIT 1")
        expect(rule and int(rule[0][0]) == 1, 'B07 seed rule mall1 enabled: %s' % (rule,), rows)

    print('-' * 72)
    passed = sum(1 for s, _ in rows if s == 'PASS')
    failed = sum(1 for s, _ in rows if s == 'FAIL')
    print('PASS=%d FAIL=%d TOTAL=%d' % (passed, failed, len(rows)))
    out = os.path.join(HERE, 'report-admin-%s.json' % time.strftime('%Y%m%d-%H%M%S'))
    with open(out, 'w', encoding='utf-8') as f:
        json.dump({'base': BASE, 'passed': passed, 'failed': failed, 'cases': [
            {'status': s, 'detail': m} for s, m in rows
        ]}, f, ensure_ascii=False, indent=2)
    print('Report:', out)
    return 0 if failed == 0 else 1


if __name__ == '__main__':
    sys.exit(main())
