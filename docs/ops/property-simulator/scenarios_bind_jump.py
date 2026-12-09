# -*- coding: utf-8 -*-
"""
跳转 / 出站绑定用例（与入站 Open API 套件分离）

覆盖：
  - 物业小程序 → 商城 silentJump（验签 / 缺签 / 坏签 / 无渠道 / 业主 / 非业主）
  - 商城 → 物业出站 bind（业主成功 / 坏签 / 非业主）

配置：config 顶层或 business.bind_jump；缺省用线上联调口径。
"""
from __future__ import print_function
import hashlib
import hmac
import json
import time
import uuid

try:
    from urllib.request import Request, urlopen
    from urllib.error import HTTPError, URLError
    from urllib.parse import urlencode
except ImportError:
    from urllib2 import Request, urlopen, HTTPError, URLError
    from urllib import urlencode


def _uid(prefix):
    return '%s_%s' % (prefix, uuid.uuid4().hex[:10])


def _expect(cond, msg):
    return (True, msg) if cond else (False, msg)


def _case(cid, title, fn):
    return {'id': cid, 'title': title, 'fn': fn}


def _bj(cfg):
    raw = cfg.get('bind_jump')
    if not isinstance(raw, dict):
        raw = {}
    out = dict(raw)
    out.setdefault('channel_code', cfg.get('property_channel_code') or '10003')
    out.setdefault('channel_id', int(cfg.get('property_channel_id') or 1003))
    out.setdefault('owner_mobile', cfg.get('member_linked_mobile') or cfg.get('member_joint_mobile') or '15233115568')
    out.setdefault('non_owner_mobile', '13900008888')
    out.setdefault('jump_sign_secret', 'local_wy1000')
    out.setdefault('jump_require_sign', True)
    # 出站/物业侧真实小区 ID（勿用联调假 ID 1001，否则 40402）
    default_comm = str(cfg.get('community_second') or cfg.get('community_mapped') or '566763709304881152')
    out.setdefault('silent_comm_id', default_comm)
    out.setdefault('allow_prod', False)
    ob = out.get('outbound') if isinstance(out.get('outbound'), dict) else {}
    out['outbound'] = {
        'enabled': bool(ob.get('enabled', True)),
        'base_url': ob.get('base_url') or 'https://tssf.hbzhsq.cn',
        'bind_path': ob.get('bind_path') or '/gateway/boss-enterprise-interface/gateway/mall/member/bind',
        'secret_key': ob.get('secret_key') or 'e2e-sign-secret',
        'comm_id': int(ob.get('comm_id') or out.get('silent_comm_id') or default_comm),
        'timeout_sec': int(ob.get('timeout_sec') or 25),
    }
    return out


def jump_sign(params, secret):
    """与 PropertySilentLoginService::verifyJumpSign 一致：非空业务键排序 + secret → MD5。"""
    keys = sorted(
        k for k in ('channel_code', 'channel_id', 'comm_id', 'mobile', 'timestamp')
        if params.get(k) not in (None, '')
    )
    plain = '&'.join('%s=%s' % (k, str(params[k]).strip()) for k in keys) + str(secret or '')
    return hashlib.md5(plain.encode('utf-8')).hexdigest(), plain


class BindJumpRecorder(object):
    """记录请求/回包，供看板左右栏展示。"""

    def __init__(self):
        self.exchanges = []
        self._case_tag = None

    def begin_case(self, case_id):
        self._case_tag = case_id
        self.exchanges = []

    def drain_exchanges(self):
        items = list(self.exchanges)
        self.exchanges = []
        return items

    def _record(self, property_side, mall_side):
        ex = {
            'case_id': self._case_tag,
            'at': int(time.time() * 1000),
            'property': property_side,
            'mall': mall_side,
        }
        self.exchanges.append(ex)
        return ex

    def silent_jump(self, base_url, params, timeout=45):
        q = dict(params)
        q.setdefault('ctl', 'Property_Entry')
        q.setdefault('met', 'silentJump')
        q.setdefault('typ', 'json')
        qs = urlencode(q)
        path = '/index.php?' + qs
        url = base_url.rstrip('/') + path
        t0 = time.time()
        http = 0
        raw = ''
        try:
            req = Request(url)
            resp = urlopen(req, timeout=timeout)
            raw = resp.read().decode('utf-8', 'replace')
            http = getattr(resp, 'status', None) or resp.getcode()
        except HTTPError as e:
            http = e.code
            try:
                raw = e.read().decode('utf-8', 'replace')
            except Exception:
                raw = str(e)
        except Exception as e:
            raw = str(e)
            http = 0
        ms = int((time.time() - t0) * 1000)
        try:
            payload = json.loads(raw) if raw else {}
        except Exception:
            payload = {'raw': raw[:2000]}
        data = payload.get('data') if isinstance(payload.get('data'), dict) else payload
        if not isinstance(data, dict):
            data = {'raw': data}
        bind = data.get('bind') if isinstance(data.get('bind'), dict) else {}
        # ZeroPHP: status 在顶层
        top_status = payload.get('status')
        focus = {
            'bind_status': bind.get('status'),
            'bind_code': bind.get('code'),
            'bind_msg': bind.get('msg'),
            'custId': ((bind.get('data') or {}) if isinstance(bind.get('data'), dict) else {}).get('custId')
                      or ((bind.get('map_row') or {}) if isinstance(bind.get('map_row'), dict) else {}).get('property_member_id'),
            'user_id': (data.get('user') or {}).get('user_id') if isinstance(data.get('user'), dict) else data.get('user_id'),
            'top_status': top_status,
            'msg': payload.get('msg') or data.get('msg'),
        }
        prop = {
            'method': 'GET',
            'path': path[:500],
            'headers': {'模拟': '物业小程序跳转 silentJump'},
            'body': {k: q[k] for k in q if k not in ('ctl', 'met', 'typ')},
        }
        mall = {
            'http': http,
            'code': bind.get('status') or bind.get('code') or top_status or '-',
            'message': focus.get('msg') or bind.get('msg') or '',
            'data': data,
            'raw': (raw or '')[:4000],
            'latency_ms': ms,
            'ok': http == 200,
            'focus': focus,
        }
        self._record(prop, mall)
        return {
            'http': http,
            'payload': payload,
            'data': data,
            'bind': bind,
            'focus': focus,
            'raw': raw,
            'latency_ms': ms,
        }

    def outbound_bind(self, base_url, bind_path, secret, body_obj, tamper=False, timeout=25):
        body = json.dumps(body_obj, ensure_ascii=False, separators=(',', ':'))
        ts = str(int(time.time() * 1000))
        token = hmac.new(
            (secret or '').encode('utf-8'),
            (ts + body).encode('utf-8'),
            hashlib.sha256,
        ).hexdigest()
        if tamper:
            token = ('0' if token[:1] != '0' else '1') + token[1:]
        url = base_url.rstrip('/') + bind_path
        t0 = time.time()
        http = 0
        raw = ''
        try:
            req = Request(url, data=body.encode('utf-8'))
            req.add_header('Content-Type', 'application/json; charset=UTF-8')
            req.add_header('BOSS-TOKEN', token)
            req.add_header('BOSS-TIMESTAMP', ts)
            resp = urlopen(req, timeout=timeout)
            raw = resp.read().decode('utf-8', 'replace')
            http = getattr(resp, 'status', None) or resp.getcode()
        except HTTPError as e:
            http = e.code
            try:
                raw = e.read().decode('utf-8', 'replace')
            except Exception:
                raw = str(e)
        except URLError as e:
            raw = str(e)
            http = 0
        except Exception as e:
            raw = str(e)
            http = 0
        ms = int((time.time() - t0) * 1000)
        try:
            payload = json.loads(raw) if raw else {}
        except Exception:
            payload = {'raw': raw[:2000]}
        code = str(payload.get('code') or '')
        data = payload.get('data') if isinstance(payload.get('data'), dict) else {}
        prop = {
            'method': 'POST',
            'path': bind_path,
            'headers': {
                'BOSS-TIMESTAMP': ts,
                'BOSS-TOKEN': (token[:12] + '…') if len(token) > 12 else token,
                '模拟': '商城出站 → 物业 bind',
            },
            'body': body_obj,
        }
        mall = {
            'http': http,
            'code': code or '-',
            'message': payload.get('msg') or '',
            'data': data,
            'raw': (raw or '')[:4000],
            'latency_ms': ms,
            'ok': http == 200 and code == '0000',
            'focus': {
                'code': code,
                'custId': data.get('custId'),
                'mobile': data.get('mobile'),
                'commId': data.get('commId'),
                'msg': payload.get('msg'),
            },
        }
        self._record(prop, mall)
        return {
            'http': http,
            'payload': payload,
            'code': code,
            'data': data,
            'latency_ms': ms,
        }


def build_bind_jump_scenarios(cfg, recorder=None):
    rec = recorder or BindJumpRecorder()
    bj = _bj(cfg)
    base = (cfg.get('base_url') or '').rstrip('/')
    # silentJump 含出站 bind，测站偶发 >45s
    timeout = max(int(cfg.get('timeout_sec') or 45), 90)
    ch_code = str(bj.get('channel_code') or '')
    owner = str(bj.get('owner_mobile') or '')
    non_owner = str(bj.get('non_owner_mobile') or '13900008888')
    secret = str(bj.get('jump_sign_secret') or '')
    require_sign = bool(bj.get('jump_require_sign', True))
    comm = str(bj.get('silent_comm_id') or '1001')
    ob = bj['outbound']

    def _prod_skip(name):
        if cfg.get('is_production') and not bj.get('allow_prod'):
            return None, 'SKIP %s: 正式环境默认不跑跳转/绑定写路径（bind_jump.allow_prod=true 可开）' % name
        return True, None

    def _with_sign(params):
        p = dict(params)
        if secret:
            p['timestamp'] = str(int(time.time()))
            sig, _ = jump_sign(p, secret)
            p['sign'] = sig
        return p

    def jump01_owner():
        ok, skip = _prod_skip('JUMP01')
        if ok is None:
            return None, skip
        params = _with_sign({
            'channel_code': ch_code,
            'mobile': owner,
            'comm_id': comm,
        })
        r = rec.silent_jump(base, params, timeout=timeout)
        st = (r.get('bind') or {}).get('status')
        # 业主：SUCCESS；多小区待选 NEED_COMMUNITY 也算跳转+出站通路通
        ok_st = r.get('http') == 200 and st in ('SUCCESS', 'NEED_COMMUNITY')
        return _expect(
            ok_st,
            'JUMP01 owner silentJump: http=%s bind=%s cust=%s user=%s msg=%s' % (
                r.get('http'), st, (r.get('focus') or {}).get('custId'),
                (r.get('focus') or {}).get('user_id'),
                (r.get('focus') or {}).get('msg') or (r.get('bind') or {}).get('msg')),
        )

    def jump02_missing_sign():
        if not require_sign:
            return None, 'SKIP JUMP02: jump_require_sign=false'
        ok, skip = _prod_skip('JUMP02')
        if ok is None:
            return None, skip
        params = {
            'channel_code': ch_code,
            'mobile': owner,
            'comm_id': comm,
            'timestamp': str(int(time.time())),
            # 故意不带 sign
        }
        r = rec.silent_jump(base, params, timeout=timeout)
        # 期望拒绝：非 200 业务成功，或 status!=200，或无 bind SUCCESS
        top = (r.get('payload') or {}).get('status')
        bind_st = (r.get('bind') or {}).get('status')
        rejected = (r.get('http') not in (200,)) or (top not in (200, '200', None) and top != 200) \
            or bind_st not in ('SUCCESS', 'NEED_COMMUNITY')
        # ZeroPHP 失败常 http=200 + status=250
        if str(top) == '250' or top == 250:
            rejected = True
        if bind_st in ('SUCCESS', 'NEED_COMMUNITY'):
            rejected = False
        return _expect(
            rejected,
            'JUMP02 missing sign: http=%s top_status=%s bind=%s msg=%s' % (
                r.get('http'), top, bind_st, (r.get('focus') or {}).get('msg')),
        )

    def jump03_bad_sign():
        if not require_sign or not secret:
            return None, 'SKIP JUMP03: 未启用跳转验签'
        ok, skip = _prod_skip('JUMP03')
        if ok is None:
            return None, skip
        params = {
            'channel_code': ch_code,
            'mobile': owner,
            'comm_id': comm,
            'timestamp': str(int(time.time())),
            'sign': 'deadbeef' + ('0' * 24),
        }
        r = rec.silent_jump(base, params, timeout=timeout)
        top = (r.get('payload') or {}).get('status')
        bind_st = (r.get('bind') or {}).get('status')
        rejected = str(top) == '250' or top == 250 or bind_st not in ('SUCCESS', 'NEED_COMMUNITY')
        if bind_st in ('SUCCESS', 'NEED_COMMUNITY'):
            rejected = False
        return _expect(
            rejected,
            'JUMP03 bad sign: http=%s top_status=%s bind=%s msg=%s' % (
                r.get('http'), top, bind_st, (r.get('focus') or {}).get('msg')),
        )

    def jump04_no_channel():
        ok, skip = _prod_skip('JUMP04')
        if ok is None:
            return None, skip
        params = _with_sign({'mobile': owner, 'comm_id': comm})  # 无 channel
        # 无 channel 时签名字段不含 channel_*
        r = rec.silent_jump(base, params, timeout=timeout)
        top = (r.get('payload') or {}).get('status')
        bind = r.get('bind') or {}
        ok_rej = (
            str(top) == '250' or top == 250
            or bind.get('code') == 'CHANNEL_REQUIRED'
            or bind.get('status') == 'SKIPPED'
            or '渠道' in str((r.get('focus') or {}).get('msg') or '')
        )
        return _expect(
            ok_rej,
            'JUMP04 no channel: http=%s top=%s bind=%s/%s msg=%s' % (
                r.get('http'), top, bind.get('status'), bind.get('code'),
                (r.get('focus') or {}).get('msg')),
        )

    def jump05_non_owner():
        ok, skip = _prod_skip('JUMP05')
        if ok is None:
            return None, skip
        params = _with_sign({
            'channel_code': ch_code,
            'mobile': non_owner,
            'comm_id': comm,
        })
        r = rec.silent_jump(base, params, timeout=timeout)
        bind_st = (r.get('bind') or {}).get('status')
        # 非业主：应登录成功但 bind FAILED（可逛）；不能 SUCCESS
        not_linked = bind_st in ('FAILED', 'SKIPPED', 'NEED_COMMUNITY', None) or bind_st != 'SUCCESS'
        # NEED_COMMUNITY 对非业主少见；SUCCESS 则失败
        ok_case = r.get('http') == 200 and bind_st != 'SUCCESS'
        return _expect(
            ok_case and not_linked,
            'JUMP05 non-owner: http=%s bind=%s code=%s (expect not SUCCESS)' % (
                r.get('http'), bind_st, (r.get('bind') or {}).get('code')),
        )

    def bind01_owner_outbound():
        if not ob.get('enabled'):
            return None, 'SKIP BIND01: outbound.enabled=false'
        body = {
            'commId': int(ob['comm_id']),
            'mallMemberId': 'SIM_%s' % _uid('m'),
            'mobile': owner,
        }
        r = rec.outbound_bind(
            ob['base_url'], ob['bind_path'], ob['secret_key'], body,
            timeout=int(ob.get('timeout_sec') or 25))
        cust = str((r.get('data') or {}).get('custId') or '')
        return _expect(
            r.get('http') == 200 and r.get('code') == '0000' and bool(cust),
            'BIND01 outbound owner: http=%s code=%s custId=%s' % (
                r.get('http'), r.get('code'), cust or '-'),
        )

    def bind02_bad_sign():
        if not ob.get('enabled'):
            return None, 'SKIP BIND02: outbound.enabled=false'
        body = {
            'commId': int(ob['comm_id']),
            'mallMemberId': 'SIM_BADSIG',
            'mobile': owner,
        }
        r = rec.outbound_bind(
            ob['base_url'], ob['bind_path'], ob['secret_key'], body,
            tamper=True, timeout=int(ob.get('timeout_sec') or 25))
        code = str(r.get('code') or '')
        ok = (r.get('http') == 401) or code in ('40100', '401', 'UNAUTHORIZED') or code != '0000'
        # 若对方仍 0000 则失败
        if code == '0000':
            ok = False
        return _expect(
            ok,
            'BIND02 outbound bad sign: http=%s code=%s' % (r.get('http'), code or '-'),
        )

    def bind03_non_owner():
        if not ob.get('enabled'):
            return None, 'SKIP BIND03: outbound.enabled=false'
        body = {
            'commId': int(ob['comm_id']),
            'mallMemberId': 'SIM_NON_%s' % _uid('n'),
            'mobile': non_owner,
        }
        r = rec.outbound_bind(
            ob['base_url'], ob['bind_path'], ob['secret_key'], body,
            timeout=int(ob.get('timeout_sec') or 25))
        code = str(r.get('code') or '')
        # 非业主不应 0000
        return _expect(
            code != '0000',
            'BIND03 outbound non-owner: http=%s code=%s msg=%s' % (
                r.get('http'), code or '-', (r.get('payload') or {}).get('msg')),
        )

    return [
        _case('JUMP01', 'silentJump 业主带签 → 登录+bind', jump01_owner),
        _case('JUMP02', 'silentJump 缺 sign → 拒绝', jump02_missing_sign),
        _case('JUMP03', 'silentJump 坏 sign → 拒绝', jump03_bad_sign),
        _case('JUMP04', 'silentJump 无渠道 → 拒绝/SKIPPED', jump04_no_channel),
        _case('JUMP05', 'silentJump 非业主 → 可逛不 LINKED', jump05_non_owner),
        _case('BIND01', '出站 bind 业主 → 0000+custId', bind01_owner_outbound),
        _case('BIND02', '出站 bind 坏签名 → 鉴权失败', bind02_bad_sign),
        _case('BIND03', '出站 bind 非业主 → 非 0000', bind03_non_owner),
    ]


def run_bind_jump(cfg, only=None, on_progress=None, quiet=False):
    rec = BindJumpRecorder()
    cases = build_bind_jump_scenarios(cfg, recorder=rec)
    if only:
        want = set(x.strip() for x in only.split(',') if x.strip())
        cases = [c for c in cases if c['id'] in want]

    passed = failed = skipped = 0
    rows = []
    total = len(cases)
    bj = _bj(cfg)
    if not quiet:
        print('Suite:    bind/jump')
        print('Env:      %s (%s)%s' % (
            cfg.get('active_env'), cfg.get('env_label'),
            ' [PRODUCTION]' if cfg.get('is_production') else ''))
        print('Mall:     %s' % cfg.get('base_url'))
        print('Channel:  %s' % bj.get('channel_code'))
        print('Owner:    %s' % bj.get('owner_mobile'))
        print('Outbound: %s%s' % (
            bj['outbound'].get('base_url'), bj['outbound'].get('bind_path')))
        print('-' * 72)
    if on_progress:
        on_progress({
            'type': 'start',
            'suite': 'bind_jump',
            'total': total,
            'base_url': cfg.get('base_url'),
            'cases': [{'id': c['id'], 'title': c['title'], 'status': 'PENDING'} for c in cases],
        })

    for idx, c in enumerate(cases):
        if on_progress:
            on_progress({
                'type': 'case_start',
                'index': idx,
                'total': total,
                'id': c['id'],
                'title': c['title'],
            })
        rec.begin_case(c['id'])
        t0 = time.time()
        try:
            ok, msg = c['fn']()
        except Exception as e:
            ok, msg = False, 'EXCEPTION: %s' % e
        ms = int((time.time() - t0) * 1000)
        exchanges = rec.drain_exchanges()
        if ok is None:
            status = 'SKIP'
            skipped += 1
        elif ok:
            status = 'PASS'
            passed += 1
        else:
            status = 'FAIL'
            failed += 1
        if not quiet:
            print('[%s] %s %s (%dms) %s' % (status, c['id'], c['title'], ms, msg))
        row = {
            'id': c['id'],
            'title': c['title'],
            'status': status,
            'ms': ms,
            'detail': msg,
            'exchanges': exchanges,
        }
        rows.append(row)
        if on_progress:
            on_progress({
                'type': 'case_done',
                'index': idx,
                'passed': passed,
                'failed': failed,
                'skipped': skipped,
                'case': row,
            })

    summary = {
        'suite': 'bind_jump',
        'passed': passed,
        'failed': failed,
        'skipped': skipped,
        'total': total,
        'cases': rows,
    }
    if on_progress:
        on_progress({'type': 'done', 'summary': summary})
    if not quiet:
        print('-' * 72)
        print('PASS=%s FAIL=%s SKIP=%s TOTAL=%s' % (passed, failed, skipped, total))
    return summary
