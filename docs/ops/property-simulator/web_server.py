# -*- coding: utf-8 -*-
"""
物业模拟器可视化看板（本地）

  python web_server.py
  浏览器打开 http://127.0.0.1:8765
"""
from __future__ import print_function
import json
import os
import sys
import threading
import time
import traceback

try:
    from http.server import BaseHTTPRequestHandler, HTTPServer
    from urllib.parse import urlparse, parse_qs
except ImportError:
    from BaseHTTPServer import BaseHTTPRequestHandler, HTTPServer
    from urlparse import urlparse, parse_qs

HERE = os.path.dirname(os.path.abspath(__file__))
WEB = os.path.join(HERE, 'web')
if HERE not in sys.path:
    sys.path.insert(0, HERE)

import uuid

from client import PropertyApiClient
from env_config import assert_run_allowed, set_active_env
from run_suite import load_config, run_functional
from scenarios_bind_jump import BindJumpRecorder, _bj, jump_sign, run_bind_jump
from stress import run_stress

_STATE_LOCK = threading.Lock()
_STATE = {
    'phase': 'idle',          # idle|running|stress|done|error
    'updated_at': 0,
    'config_summary': {},
    'progress': {
        'total': 0, 'index': 0, 'passed': 0, 'failed': 0, 'skipped': 0,
        'current_id': None, 'current_title': None,
    },
    'cases': [],              # [{id,title,status,ms,detail,exchanges}]
    'selected_id': None,
    'stress': None,
    'error': None,
    'log': [],
    'manual': None,          # 最近一次手工调用 {property, mall, ...}
    'manual_history': [],    # 最近若干条
    'bind_manual': None,     # 跳转/绑定最近一次手工
    'bind_manual_history': [],
}


_CFG_OVERRIDE = None


def _cfg_path():
    if _CFG_OVERRIDE and os.path.isfile(_CFG_OVERRIDE):
        return _CFG_OVERRIDE
    env = os.environ.get('SIM_CONFIG')
    if env:
        p = env if os.path.isabs(env) else os.path.join(HERE, env)
        if os.path.isfile(p):
            return p
    for name in ('config.local.json', 'config.json'):
        p = os.path.join(HERE, name)
        if os.path.isfile(p):
            return p
    return os.path.join(HERE, 'config.example.json')


def _safe_config_summary(cfg):
    return {
        'active_env': cfg.get('active_env') or 'test',
        'env_label': cfg.get('env_label'),
        'is_production': bool(cfg.get('is_production')),
        'allow_stress': bool(cfg.get('allow_stress', True)),
        'environments': cfg.get('_environments') or {},
        'base_url': cfg.get('base_url'),
        'client_id': cfg.get('client_id'),
        'key_id': cfg.get('key_id'),
        'tenant_id': cfg.get('tenant_id'),
        'community_mapped': cfg.get('community_mapped'),
        'community_name': cfg.get('community_name'),
        'community_unmapped': cfg.get('community_unmapped'),
        'member_linked': cfg.get('member_linked'),
        'member_pending': cfg.get('member_pending'),
        'amount': cfg.get('amount'),
        'points_rule_mode': cfg.get('points_rule_mode'),
        'fee_item_code': cfg.get('fee_item_code', 'B001'),
        'period_start': cfg.get('period_start'),
        'period_end': cfg.get('period_end'),
        'property_user_level_id': cfg.get('property_user_level_id', 7),
        'property_channel_id': cfg.get('property_channel_id', 1003),
        'property_channel_code': cfg.get('property_channel_code'),
        'member_linked_mobile': cfg.get('member_linked_mobile'),
        'bind_jump': cfg.get('bind_jump') or {},
        'stress': cfg.get('stress') or {},
        'config_file': os.path.basename(_cfg_path()),
        'secret_set': bool(cfg.get('secret')),
    }


def _uid(prefix):
    return '%s_%s' % (prefix, uuid.uuid4().hex[:12])


def _api_catalog(cfg):
    """单接口模板列表（body 可按 config 预填）。"""
    tenant = cfg.get('tenant_id', 'tenant_001')
    community = cfg.get('community_mapped', 'community_1024')
    member = cfg.get('member_linked', 'owner_e2e_linked')
    amount = cfg.get('amount', '30.00')
    fee_item = cfg.get('fee_item_code', 'B001')
    period_start = cfg.get('period_start', '2026-01-01')
    period_end = cfg.get('period_end', '2026-06-30')
    eid = _uid('evt_manual')
    oid = _uid('PAY_MANUAL')
    return [
        {
            'id': 'health',
            'label': 'GET health',
            'method': 'GET',
            'path': '/open-api/property/v1/health',
            'body': None,
        },
        {
            'id': 'communities_sync',
            'label': 'POST communities/sync',
            'method': 'POST',
            'path': '/open-api/property/v1/communities/sync',
            'body': {
                'property_tenant_id': tenant,
                'communities': [{
                    'property_community_id': community,
                    'community_name': '联调测试小区',
                    'status': 'ACTIVE',
                    'updated_at': '2026-10-21T08:00:00Z',
                }],
            },
        },
        {
            'id': 'members_sync',
            'label': 'POST members/sync',
            'method': 'POST',
            'path': '/open-api/property/v1/members/sync',
            'body': {
                'property_tenant_id': tenant,
                'property_community_id': community,
                'members': [{
                    'property_member_id': member,
                    'mobile': cfg.get('member_linked_mobile', '+8613800000000'),
                    'display_name': 'Manual',
                    'status': 'ACTIVE',
                    'updated_at': '2026-10-21T08:00:00Z',
                }],
            },
        },
        {
            'id': 'payments_succeeded',
            'label': 'POST payments/events · SUCCEEDED',
            'method': 'POST',
            'path': '/open-api/property/v1/payments/events',
            'body': {
                'property_tenant_id': tenant,
                'property_community_id': community,
                'property_member_id': member,
                'event_id': eid,
                'event_type': 'PAYMENT_SUCCEEDED',
                'occurred_at': '2026-10-21T08:10:00Z',
                'payment': {
                    'property_order_id': oid,
                    'payment_type': 'ONLINE',
                    'business_type': 'PROPERTY_FEE',
                    'payment_status': 'SUCCEEDED',
                    'amount': amount,
                    'currency': 'CNY',
                    'fee_item_code': fee_item,
                    'period_start': period_start,
                    'period_end': period_end,
                    'paid_at': '2026-10-21T08:09:30Z',
                },
            },
        },
        {
            'id': 'payments_reversed',
            'label': 'POST payments/events · REVERSED（实扣）',
            'method': 'POST',
            'path': '/open-api/property/v1/payments/events',
            'body': {
                'property_tenant_id': tenant,
                'property_community_id': community,
                'property_member_id': member,
                'event_id': _uid('evt_rev'),
                'event_type': 'PAYMENT_REVERSED',
                'occurred_at': '2026-10-21T08:20:00Z',
                'payment': {
                    'property_order_id': oid,
                    'payment_type': 'ONLINE',
                    'business_type': 'PROPERTY_FEE',
                    'payment_status': 'REVERSED',
                    'amount': amount,
                    'currency': 'CNY',
                    'fee_item_code': fee_item,
                    'reversal_of_order_id': oid,
                },
            },
        },
        {
            'id': 'refunds_check',
            'label': 'POST refunds/check · 退款前置积分校验',
            'method': 'POST',
            'path': '/open-api/property/v1/refunds/check',
            'body': {
                'property_tenant_id': tenant,
                'property_member_id': member,
                'property_order_id': oid,
                'original_payment_amount': amount,
                'refund_amount': amount,
            },
            'path_hint': '请先跑「缴费 SUCCEEDED」拿到同一 property_order_id，再改本模板订单号',
        },
        {
            'id': 'events_get',
            'label': 'GET events/{event_id}',
            'method': 'GET',
            'path': '/open-api/property/v1/events/{event_id}',
            'body': None,
            'path_hint': '填写下方 event_id（可用缴费成功回包里的值）',
            'query_fields': [
                {'key': 'event_id', 'label': 'event_id', 'value': '', 'placeholder': '例：evt_manual_xxx 或套件跑出的 id'},
            ],
        },
        {
            'id': 'link_status',
            'label': 'GET members/.../link-status',
            'method': 'GET',
            'path': '/open-api/property/v1/members/{property_member_id}/link-status',
            'body': None,
            'path_hint': '填写物业会员 ID；租户默认用 config',
            'query_fields': [
                {'key': 'property_member_id', 'label': 'property_member_id', 'value': member, 'placeholder': '例：owner_e2e_linked'},
                {'key': 'property_tenant_id', 'label': 'property_tenant_id', 'value': tenant, 'placeholder': '例：tenant_001'},
            ],
        },
    ]


def _bind_templates(cfg):
    """跳转/绑定手工模板（不发请求）。"""
    bj = _bj(cfg)
    ob = bj.get('outbound') or {}
    mall = (cfg.get('base_url') or '').rstrip('/')
    jump_params = {
        'channel_code': bj.get('channel_code'),
        'mobile': bj.get('owner_mobile'),
        'comm_id': str(bj.get('silent_comm_id') or ''),
    }
    if bj.get('channel_id'):
        jump_params['channel_id'] = str(bj.get('channel_id'))
    return {
        'config': {
            'mall_base': mall,
            'jump_sign_secret_set': bool(bj.get('jump_sign_secret')),
            'outbound_base': (ob.get('base_url') or '') + (ob.get('bind_path') or ''),
        },
        'apis': [
            {
                'id': 'silent_jump',
                'label': 'GET silentJump · 小程序跳转登录+绑定',
                'kind': 'silent_jump',
                'method': 'GET',
                'path_preview': mall + '/index.php?ctl=Property_Entry&met=silentJump&typ=json&…',
                'hint': '物业小程序跳转参数；发送时可选自动加 timestamp+sign',
                'body': jump_params,
            },
            {
                'id': 'outbound_bind',
                'label': 'POST outbound bind · 商城→物业判业主',
                'kind': 'outbound_bind',
                'method': 'POST',
                'path_preview': (ob.get('base_url') or '') + (ob.get('bind_path') or ''),
                'hint': '出站 BOSS 签名 POST；看 HTTP / code / custId',
                'body': {
                    'commId': int(ob.get('comm_id') or 0),
                    'mallMemberId': 'MANUAL_' + uuid.uuid4().hex[:8],
                    'mobile': bj.get('owner_mobile'),
                },
            },
        ],
    }


def _do_bind_manual(payload):
    """手工发 silentJump 或出站 bind，不跑套件。"""
    cfg = load_config(_cfg_path())
    if cfg.get('is_production') and not (cfg.get('bind_jump') or {}).get('allow_prod'):
        raise RuntimeError('正式环境默认禁跑跳转/绑定；需 bind_jump.allow_prod=true')
    bj = _bj(cfg)
    ob = bj.get('outbound') or {}
    kind = (payload.get('kind') or payload.get('id') or 'silent_jump').strip()
    body = payload.get('body')
    if not isinstance(body, dict):
        body = {}
    auto_sign = bool(payload.get('auto_sign', True))
    bad_sign = bool(payload.get('bad_sign'))
    timeout = max(int(cfg.get('timeout_sec') or 45), 90)
    rec = BindJumpRecorder()
    rec.begin_case('BIND_MANUAL')

    if kind == 'outbound_bind':
        if not ob.get('enabled', True):
            raise RuntimeError('outbound.enabled=false')
        r = rec.outbound_bind(
            ob.get('base_url'), ob.get('bind_path'), ob.get('secret_key'),
            body, tamper=bad_sign, timeout=int(ob.get('timeout_sec') or 25),
        )
        path_show = (ob.get('base_url') or '') + (ob.get('bind_path') or '')
        method = 'POST'
        http = r.get('http')
        code = r.get('code')
        message = (r.get('payload') or {}).get('msg') or (r.get('payload') or {}).get('message') or ''
        ok = http == 200 and str(code) == '0000'
        raw_preview = r.get('payload')
        focus = (r.get('data') or {})
        sign_plain = None
    else:
        params = dict(body)
        sign_plain = None
        secret = str(bj.get('jump_sign_secret') or '')
        if auto_sign and secret:
            params['timestamp'] = str(int(time.time()))
            sig, sign_plain = jump_sign(params, secret)
            params['sign'] = sig
        if bad_sign and params.get('sign'):
            s = str(params['sign'])
            params['sign'] = ('0' if s[:1] != '0' else '1') + s[1:]
        r = rec.silent_jump(cfg.get('base_url'), params, timeout=timeout)
        path_show = ((rec.exchanges[-1].get('property') or {}).get('path')
                     if rec.exchanges else '/index.php?…silentJump')
        method = 'GET'
        http = r.get('http')
        bind = r.get('bind') or {}
        code = bind.get('status') or bind.get('code') or (r.get('payload') or {}).get('status')
        message = (r.get('focus') or {}).get('msg') or bind.get('msg') or ''
        top = (r.get('payload') or {}).get('status')
        ok = http == 200 and (top == 200 or str(top) == '200')
        raw_preview = r.get('payload')
        focus = r.get('focus') or {}

    exchanges = rec.drain_exchanges()
    ex = exchanges[0] if exchanges else {}
    item = {
        'id': 'BIND_' + uuid.uuid4().hex[:8],
        'at': int(time.time() * 1000),
        'kind': kind,
        'method': method,
        'path': path_show,
        'ok': ok,
        'http': http,
        'code': code,
        'message': message,
        'latency_ms': (ex.get('mall') or {}).get('latency_ms') or r.get('latency_ms'),
        'sign_plain': sign_plain,
        'request_body': body,
        'response': raw_preview,
        'focus': focus,
        'property': ex.get('property'),
        'mall': ex.get('mall'),
    }
    with _STATE_LOCK:
        _STATE['bind_manual'] = item
        hist = list(_STATE.get('bind_manual_history') or [])
        hist.insert(0, item)
        _STATE['bind_manual_history'] = hist[:30]
        _STATE['updated_at'] = int(time.time() * 1000)
        _STATE['log'].append({
            't': item['at'],
            'msg': '[BIND] %s %s → http=%s code=%s %sms' % (
                method, kind, http, code, item.get('latency_ms')),
        })
        _STATE['log'] = _STATE['log'][-200:]
    return item


def _do_manual_call(payload):
    cfg = load_config(_cfg_path())
    client = PropertyApiClient(
        cfg['base_url'], cfg['client_id'], cfg['key_id'], cfg['secret'],
        timeout=int(cfg.get('timeout_sec', 30)),
    )
    client.begin_case('MANUAL')
    method = (payload.get('method') or 'GET').upper()
    path = payload.get('path') or '/open-api/property/v1/health'
    body = payload.get('body')
    if body == '' or body is False:
        body = None
    kwargs = {}
    if payload.get('force_bad_sig'):
        kwargs['force_sig'] = '00' * 32
    if payload.get('force_expired_ts'):
        kwargs['force_ts'] = str(int(time.time() * 1000) - 600000)
    if payload.get('force_nonce'):
        kwargs['force_nonce'] = str(payload.get('force_nonce'))
    result = client.call(method, path, body, **kwargs)
    exchange = client.last_exchange or {
        'property': result.get('property_side'),
        'mall': result.get('mall_side'),
    }
    item = {
        'id': 'MANUAL_' + uuid.uuid4().hex[:8],
        'at': int(time.time() * 1000),
        'method': method,
        'path': path,
        'ok': result.get('ok'),
        'http': result.get('http'),
        'code': result.get('code'),
        'message': result.get('message'),
        'latency_ms': result.get('latency_ms'),
        'property': exchange.get('property') or result.get('property_side'),
        'mall': exchange.get('mall') or result.get('mall_side'),
    }
    with _STATE_LOCK:
        _STATE['manual'] = item
        hist = list(_STATE.get('manual_history') or [])
        hist.insert(0, item)
        _STATE['manual_history'] = hist[:30]
        _STATE['updated_at'] = int(time.time() * 1000)
        _STATE['log'].append({
            't': item['at'],
            'msg': '[MANUAL] %s %s → %s/%s %sms' % (
                method, path, item.get('http'), item.get('code'), item.get('latency_ms')),
        })
        _STATE['log'] = _STATE['log'][-200:]
    return item


def _push_log(msg):
    with _STATE_LOCK:
        _STATE['log'].append({'t': int(time.time() * 1000), 'msg': msg})
        _STATE['log'] = _STATE['log'][-200:]
        _STATE['updated_at'] = int(time.time() * 1000)


def _snapshot():
    with _STATE_LOCK:
        return json.loads(json.dumps(_STATE))


def _set_phase(phase, **kw):
    with _STATE_LOCK:
        _STATE['phase'] = phase
        _STATE['updated_at'] = int(time.time() * 1000)
        for k, v in kw.items():
            if k in _STATE:
                _STATE[k] = v


def _on_functional_progress(ev):
    t = ev.get('type')
    with _STATE_LOCK:
        _STATE['updated_at'] = int(time.time() * 1000)
        if t == 'start':
            _STATE['phase'] = 'running'
            _STATE['cases'] = list(ev.get('cases') or [])
            _STATE['progress'] = {
                'total': ev.get('total', 0), 'index': 0,
                'passed': 0, 'failed': 0, 'skipped': 0,
                'current_id': None, 'current_title': None,
            }
            _STATE['stress'] = None
            _STATE['error'] = None
            suite = ev.get('suite') or 'functional'
            label = '跳转/绑定' if suite == 'bind_jump' else '功能用例'
            _STATE['log'].append({
                't': int(time.time() * 1000),
                'msg': '开始%s %d 条' % (label, ev.get('total', 0)),
            })
        elif t == 'case_start':
            _STATE['progress']['index'] = ev.get('index', 0)
            _STATE['progress']['current_id'] = ev.get('id')
            _STATE['progress']['current_title'] = ev.get('title')
            # mark RUNNING
            for c in _STATE['cases']:
                if c.get('id') == ev.get('id'):
                    c['status'] = 'RUNNING'
        elif t == 'case_done':
            case = ev.get('case') or {}
            cid = case.get('id')
            found = False
            for i, c in enumerate(_STATE['cases']):
                if c.get('id') == cid:
                    _STATE['cases'][i] = case
                    found = True
                    break
            if not found:
                _STATE['cases'].append(case)
            _STATE['progress']['passed'] = ev.get('passed', 0)
            _STATE['progress']['failed'] = ev.get('failed', 0)
            _STATE['progress']['skipped'] = ev.get('skipped', 0)
            _STATE['progress']['index'] = ev.get('index', 0) + 1
            _STATE['selected_id'] = cid
            _STATE['log'].append({
                't': int(time.time() * 1000),
                'msg': '[%s] %s %s' % (case.get('status'), cid, case.get('detail', '')[:120]),
            })
        elif t == 'done':
            _STATE['phase'] = 'done'
            summary = ev.get('summary') or {}
            _STATE['cases'] = summary.get('cases') or _STATE['cases']
            _STATE['progress']['passed'] = summary.get('passed', 0)
            _STATE['progress']['failed'] = summary.get('failed', 0)
            _STATE['progress']['skipped'] = summary.get('skipped', 0)
            _STATE['log'].append({
                't': int(time.time() * 1000),
                'msg': '完成 PASS=%s FAIL=%s SKIP=%s' % (
                    summary.get('passed'), summary.get('failed'), summary.get('skipped')),
            })


def _on_stress_progress(ev):
    t = ev.get('type')
    with _STATE_LOCK:
        _STATE['updated_at'] = int(time.time() * 1000)
        if t == 'stress_start':
            _STATE['phase'] = 'stress'
            _STATE['stress'] = {
                'mode': ev.get('mode'),
                'workers': ev.get('workers'),
                'total': ev.get('requests'),
                'done': 0, 'ok': 0, 'fail': 0, 'codes': {},
                'report': None,
            }
            _STATE['log'].append({'t': int(time.time() * 1000), 'msg': '压测开始 mode=%s' % ev.get('mode')})
        elif t == 'stress_tick':
            st = _STATE.get('stress') or {}
            st.update({
                'done': ev.get('done'),
                'ok': ev.get('ok'),
                'fail': ev.get('fail'),
                'codes': ev.get('codes') or {},
            })
            _STATE['stress'] = st
        elif t == 'stress_done':
            st = _STATE.get('stress') or {}
            st['report'] = ev.get('report')
            st['done'] = (ev.get('report') or {}).get('requests')
            _STATE['stress'] = st
            _STATE['phase'] = 'done'
            _STATE['log'].append({'t': int(time.time() * 1000), 'msg': '压测完成'})


def _run_suite_bg(only=None):
    try:
        cfg = load_config(_cfg_path())
        _set_phase('running', config_summary=_safe_config_summary(cfg), error=None)
        run_functional(cfg, only=only, on_progress=_on_functional_progress, quiet=True)
    except Exception as e:
        _push_log('错误: %s' % e)
        _set_phase('error', error=str(e) + '\n' + traceback.format_exc())


def _run_bind_jump_bg(only=None):
    try:
        cfg = load_config(_cfg_path())
        if cfg.get('is_production'):
            bj = cfg.get('bind_jump') or {}
            if not bj.get('allow_prod'):
                raise RuntimeError('正式环境默认禁跑跳转/绑定写路径；需 bind_jump.allow_prod=true')
        _set_phase('running', config_summary=_safe_config_summary(cfg), error=None)
        run_bind_jump(cfg, only=only, on_progress=_on_functional_progress, quiet=True)
    except Exception as e:
        _push_log('跳转/绑定错误: %s' % e)
        _set_phase('error', error=str(e) + '\n' + traceback.format_exc())


def _run_stress_bg(mode=None, workers=None, requests=None):
    try:
        cfg = load_config(_cfg_path())
        assert_run_allowed(cfg, 'stress')
        _set_phase('stress', config_summary=_safe_config_summary(cfg), error=None)
        run_stress(cfg, workers=workers, requests=requests, mode=mode, on_progress=_on_stress_progress)
    except Exception as e:
        _push_log('压测错误: %s' % e)
        _set_phase('error', error=str(e) + '\n' + traceback.format_exc())


class Handler(BaseHTTPRequestHandler):
    def log_message(self, fmt, *args):
        pass

    def _cors(self):
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')

    def _json(self, code, obj):
        body = json.dumps(obj, ensure_ascii=False).encode('utf-8')
        self.send_response(code)
        self.send_header('Content-Type', 'application/json; charset=utf-8')
        self.send_header('Content-Length', str(len(body)))
        self._cors()
        self.end_headers()
        self.wfile.write(body)

    def _bytes(self, code, data, ctype):
        self.send_response(code)
        self.send_header('Content-Type', ctype)
        self.send_header('Content-Length', str(len(data)))
        self._cors()
        self.end_headers()
        self.wfile.write(data)

    def do_OPTIONS(self):
        self.send_response(204)
        self._cors()
        self.end_headers()

    def do_GET(self):
        parsed = urlparse(self.path)
        path = parsed.path
        if path in ('/', '/index.html'):
            fp = os.path.join(WEB, 'index.html')
            with open(fp, 'rb') as f:
                data = f.read()
            return self._bytes(200, data, 'text/html; charset=utf-8')
        if path.startswith('/static/'):
            name = path[len('/static/'):].replace('..', '')
            fp = os.path.join(WEB, name)
            if not os.path.isfile(fp):
                return self._json(404, {'error': 'not found'})
            ctype = 'text/css' if name.endswith('.css') else (
                'application/javascript' if name.endswith('.js') else 'application/octet-stream')
            with open(fp, 'rb') as f:
                return self._bytes(200, f.read(), ctype)
        if path == '/api/state':
            return self._json(200, _snapshot())
        if path == '/api/config':
            try:
                cfg = load_config(_cfg_path())
                return self._json(200, _safe_config_summary(cfg))
            except Exception as e:
                return self._json(500, {'error': str(e)})
        if path == '/api/env':
            try:
                cfg = load_config(_cfg_path())
                return self._json(200, {
                    'active_env': cfg.get('active_env'),
                    'env_label': cfg.get('env_label'),
                    'is_production': bool(cfg.get('is_production')),
                    'allow_stress': bool(cfg.get('allow_stress', True)),
                    'environments': cfg.get('_environments') or {},
                    'config': _safe_config_summary(cfg),
                })
            except Exception as e:
                return self._json(500, {'error': str(e)})
        if path == '/api/templates':
            try:
                cfg = load_config(_cfg_path())
                return self._json(200, {
                    'config': _safe_config_summary(cfg),
                    'apis': _api_catalog(cfg),
                })
            except Exception as e:
                return self._json(500, {'error': str(e)})
        if path == '/api/bind_templates':
            try:
                cfg = load_config(_cfg_path())
                return self._json(200, _bind_templates(cfg))
            except Exception as e:
                return self._json(500, {'error': str(e)})
        return self._json(404, {'error': 'not found'})

    def do_POST(self):
        parsed = urlparse(self.path)
        path = parsed.path
        length = int(self.headers.get('Content-Length') or 0)
        raw = self.rfile.read(length) if length else b'{}'
        try:
            body = json.loads(raw.decode('utf-8') if raw else '{}')
        except Exception:
            body = {}

        with _STATE_LOCK:
            busy = _STATE['phase'] in ('running', 'stress')

        if path == '/api/run':
            if busy:
                return self._json(409, {'error': '已有任务在跑'})
            only = body.get('only') or None
            threading.Thread(target=_run_suite_bg, kwargs={'only': only}, daemon=True).start()
            return self._json(202, {'ok': True, 'msg': '功能用例已启动'})

        if path == '/api/run_bind_jump':
            if busy:
                return self._json(409, {'error': '已有任务在跑'})
            only = body.get('only') or None
            try:
                cfg = load_config(_cfg_path())
                if cfg.get('is_production') and not (cfg.get('bind_jump') or {}).get('allow_prod'):
                    return self._json(403, {
                        'error': '正式环境默认禁跑跳转/绑定；需 bind_jump.allow_prod=true',
                    })
            except Exception as e:
                return self._json(500, {'error': str(e)})
            threading.Thread(target=_run_bind_jump_bg, kwargs={'only': only}, daemon=True).start()
            return self._json(202, {'ok': True, 'msg': '跳转/绑定用例已启动'})

        if path == '/api/bind_manual':
            try:
                item = _do_bind_manual(body)
                return self._json(200, {'ok': True, 'result': item})
            except Exception as e:
                return self._json(500, {'error': str(e), 'trace': traceback.format_exc()})

        if path == '/api/stress':
            if busy:
                return self._json(409, {'error': '已有任务在跑'})
            try:
                cfg = load_config(_cfg_path())
                assert_run_allowed(cfg, 'stress')
            except Exception as e:
                return self._json(403, {'error': str(e)})
            threading.Thread(
                target=_run_stress_bg,
                kwargs={
                    'mode': body.get('mode'),
                    'workers': body.get('workers'),
                    'requests': body.get('requests'),
                },
                daemon=True,
            ).start()
            return self._json(202, {'ok': True, 'msg': '压测已启动'})

        if path == '/api/env':
            if busy:
                return self._json(409, {'error': '任务进行中不能切换环境'})
            env_name = (body.get('env') or body.get('active_env') or '').strip().lower()
            confirm = bool(body.get('confirm'))
            try:
                cfg = set_active_env(_cfg_path(), env_name, confirm_prod=confirm)
                summary = _safe_config_summary(cfg)
                with _STATE_LOCK:
                    _STATE['config_summary'] = summary
                    _STATE['updated_at'] = int(time.time() * 1000)
                    _STATE['log'].append({
                        't': int(time.time() * 1000),
                        'msg': '切换环境 → %s (%s) base=%s' % (
                            cfg.get('active_env'), cfg.get('env_label'), cfg.get('base_url')),
                    })
                return self._json(200, {'ok': True, 'config': summary})
            except Exception as e:
                return self._json(400, {'error': str(e)})

        if path == '/api/select':
            cid = body.get('id')
            with _STATE_LOCK:
                _STATE['selected_id'] = cid
                _STATE['updated_at'] = int(time.time() * 1000)
            return self._json(200, {'ok': True})

        if path == '/api/manual':
            # 单接口可与套件并行：套件跑时仍允许手工（各自独立 client）
            try:
                item = _do_manual_call(body)
                return self._json(200, {'ok': True, 'result': item})
            except Exception as e:
                return self._json(500, {'error': str(e), 'trace': traceback.format_exc()})

        if path == '/api/reset':
            if busy:
                return self._json(409, {'error': '任务进行中不能重置'})
            with _STATE_LOCK:
                _STATE['phase'] = 'idle'
                _STATE['cases'] = []
                _STATE['stress'] = None
                _STATE['error'] = None
                _STATE['selected_id'] = None
                _STATE['manual'] = None
                _STATE['manual_history'] = []
                _STATE['bind_manual'] = None
                _STATE['bind_manual_history'] = []
                _STATE['progress'] = {
                    'total': 0, 'index': 0, 'passed': 0, 'failed': 0, 'skipped': 0,
                    'current_id': None, 'current_title': None,
                }
                _STATE['log'] = []
                _STATE['updated_at'] = int(time.time() * 1000)
            return self._json(200, {'ok': True})

        return self._json(404, {'error': 'not found'})


def main():
    global _CFG_OVERRIDE
    port = 8765
    args = sys.argv[1:]
    i = 0
    while i < len(args):
        if args[i] in ('--config', '-c') and i + 1 < len(args):
            _CFG_OVERRIDE = args[i + 1]
            if not os.path.isabs(_CFG_OVERRIDE):
                _CFG_OVERRIDE = os.path.join(HERE, _CFG_OVERRIDE)
            i += 2
            continue
        try:
            port = int(args[i])
        except ValueError:
            pass
        i += 1
    try:
        cfg = load_config(_cfg_path())
        _set_phase('idle', config_summary=_safe_config_summary(cfg))
    except Exception as e:
        _set_phase('idle', error=str(e))

    server = HTTPServer(('127.0.0.1', port), Handler)
    print('Property simulator dashboard: http://127.0.0.1:%d' % port)
    print('Config: %s' % _cfg_path())
    try:
        server.serve_forever()
    except KeyboardInterrupt:
        print('\nbye')


if __name__ == '__main__':
    main()
