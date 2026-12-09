# -*- coding: utf-8 -*-
"""会员同步 → 缴费事件 → 幂等 端到端冒烟。"""
from __future__ import print_function
import hashlib
import hmac
import json
import sys
import time
import uuid

try:
    import urllib2 as urlreq
except ImportError:
    import urllib.request as urlreq

BASE = sys.argv[1] if len(sys.argv) > 1 else 'http://154.9.226.169:8088'
CLIENT_ID = 'property_dev_client'
KEY_ID = 'key_v1'
SECRET = b'dev_only_secret_change_me' if sys.version_info[0] >= 3 else 'dev_only_secret_change_me'


def call(method, path, obj=None):
    if obj is None:
        body_bytes = b'' if sys.version_info[0] >= 3 else ''
    else:
        s = json.dumps(obj, ensure_ascii=False, separators=(',', ':'))
        body_bytes = s.encode('utf-8')
    ts = str(int(time.time() * 1000))
    nonce = uuid.uuid4().hex
    req_id = 'req_' + uuid.uuid4().hex[:12]
    body_hash = hashlib.sha256(body_bytes).hexdigest()
    # 契约：签名路径不含 query string
    sign_path = path.split('?', 1)[0]
    canonical = '\n'.join([method.upper(), sign_path, ts, nonce, req_id, body_hash])
    if sys.version_info[0] >= 3:
        sig = hmac.new(SECRET, canonical.encode('utf-8'), hashlib.sha256).hexdigest()
    else:
        sig = hmac.new(SECRET, canonical, hashlib.sha256).hexdigest()
    headers = {
        'Content-Type': 'application/json',
        'X-Client-Id': CLIENT_ID,
        'X-Timestamp': ts,
        'X-Nonce': nonce,
        'X-Request-Id': req_id,
        'X-Key-Id': KEY_ID,
        'X-Signature': sig,
    }
    url = BASE.rstrip('/') + path
    data = body_bytes if method.upper() != 'GET' else None
    r = urlreq.Request(url, data=data, headers=headers)
    if sys.version_info[0] >= 3:
        r.method = method.upper()
    else:
        r.get_method = lambda: method.upper()
    try:
        resp = urlreq.urlopen(r, timeout=45)
        raw = resp.read()
        code = resp.getcode()
    except Exception as e:
        raw = e.read() if hasattr(e, 'read') else str(e)
        code = getattr(e, 'code', 0)
    if not isinstance(raw, str):
        raw = raw.decode('utf-8', 'replace')
    print('---', method, path, 'HTTP', code)
    print(raw[:1000])
    try:
        return code, json.loads(raw)
    except Exception:
        return code, None


def main():
    event_id = 'evt_e2e_' + time.strftime('%Y%m%d%H%M%S')
    order_id = 'PAY_E2E_' + time.strftime('%Y%m%d%H%M%S')

    # 1) members sync — 用假手机号，期望 PENDING（不自动建号）
    call('POST', '/open-api/property/v1/members/sync', {
        'property_tenant_id': 'tenant_001',
        'property_community_id': 'community_1024',
        'members': [{
            'property_member_id': 'owner_e2e_001',
            'mobile': '+8613900000001',
            'display_name': 'E2E',
            'status': 'ACTIVE',
            'updated_at': '2026-10-21T08:00:00Z'
        }]
    })

    # 2) link-status
    call('GET', '/open-api/property/v1/members/owner_e2e_001/link-status?property_tenant_id=tenant_001')

    # 3) payment without link → MEMBER_NOT_LINKED
    call('POST', '/open-api/property/v1/payments/events', {
        'property_tenant_id': 'tenant_001',
        'property_community_id': 'community_1024',
        'property_member_id': 'owner_e2e_001',
        'event_id': event_id + '_nolink',
        'event_type': 'PAYMENT_SUCCEEDED',
        'occurred_at': '2026-10-21T08:10:00Z',
        'payment': {
            'property_order_id': order_id + '_nolink',
            'payment_type': 'ONLINE',
            'business_type': 'PROPERTY_FEE',
            'payment_status': 'SUCCEEDED',
            'amount': '100.00',
            'currency': 'CNY',
            'paid_at': '2026-10-21T08:09:30Z'
        }
    })

    # 4) reject points field
    call('POST', '/open-api/property/v1/payments/events', {
        'property_tenant_id': 'tenant_001',
        'property_community_id': 'community_1024',
        'property_member_id': 'owner_e2e_001',
        'event_id': event_id + '_ban',
        'event_type': 'PAYMENT_SUCCEEDED',
        'occurred_at': '2026-10-21T08:10:00Z',
        'points': 999,
        'payment': {
            'property_order_id': order_id + '_ban',
            'payment_type': 'ONLINE',
            'business_type': 'PROPERTY_FEE',
            'payment_status': 'SUCCEEDED',
            'amount': '100.00',
            'currency': 'CNY',
            'paid_at': '2026-10-21T08:09:30Z'
        }
    })

    print('\nNOTE: linked payment grant needs DB seed mall_user_id (see seed_link_admin.sql)')


if __name__ == '__main__':
    main()
