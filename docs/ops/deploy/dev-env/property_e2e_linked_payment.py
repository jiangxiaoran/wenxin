# -*- coding: utf-8 -*-
"""已关联会员的缴费发奖 + 幂等冒烟。前置：003_seed_e2e_linked_member.sql"""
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
        resp = urlreq.urlopen(r, timeout=60)
        raw = resp.read()
        code = resp.getcode()
    except Exception as e:
        raw = e.read() if hasattr(e, 'read') else str(e)
        code = getattr(e, 'code', 0)
    if not isinstance(raw, str):
        raw = raw.decode('utf-8', 'replace')
    print('---', method, path, 'HTTP', code)
    print(raw[:1200])
    try:
        return code, json.loads(raw)
    except Exception:
        return code, None


def main():
    stamp = time.strftime('%Y%m%d%H%M%S')
    event_id = 'evt_grant_' + stamp
    order_id = 'PAY_GRANT_' + stamp
    payload = {
        'property_tenant_id': 'tenant_001',
        'property_community_id': 'community_1024',
        'property_member_id': 'owner_e2e_linked',
        'event_id': event_id,
        'event_type': 'PAYMENT_SUCCEEDED',
        'occurred_at': '2026-10-21T08:10:00Z',
        'payment': {
            'property_order_id': order_id,
            'payment_type': 'ONLINE',
            'business_type': 'PROPERTY_FEE',
            'payment_status': 'SUCCEEDED',
            'amount': '30.00',
            'currency': 'CNY',
            'paid_at': '2026-10-21T08:09:30Z'
        }
    }

    print('=== 1 first grant ===')
    c1, j1 = call('POST', '/open-api/property/v1/payments/events', payload)

    print('=== 2 same event_id idempotent ===')
    c2, j2 = call('POST', '/open-api/property/v1/payments/events', payload)

    print('=== 3 same order different event_id ===')
    payload2 = dict(payload)
    payload2['event_id'] = event_id + '_dup'
    c3, j3 = call('POST', '/open-api/property/v1/payments/events', payload2)

    print('=== 4 query event ===')
    call('GET', '/open-api/property/v1/events/' + event_id)

    # summary
    def pts(j):
        if not j or 'data' not in j:
            return None
        return j['data'].get('points_granted'), j['data'].get('reward_status'), j['data'].get('event_status')

    print('SUMMARY first', pts(j1), 'second', pts(j2), 'orderDup', pts(j3))


if __name__ == '__main__':
    main()
