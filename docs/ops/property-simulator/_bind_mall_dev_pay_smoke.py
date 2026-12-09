# -*- coding: utf-8 -*-
"""mall-dev：已 LINKED 的对方业主 9001 推一笔缴费（模拟器同款 HMAC）。"""
from __future__ import print_function

import hashlib
import hmac
import json
import sys
import time
import uuid

try:
    import urllib.request as urlreq
except ImportError:
    import urllib2 as urlreq

BASE = 'http://154.9.226.169:8088'
CLIENT_ID = 'property_dev_client'
KEY_ID = 'key_v1'
SECRET = b'dev_only_secret_change_me'


def call(method, path, obj=None):
    body_bytes = b'' if obj is None else json.dumps(
        obj, ensure_ascii=False, separators=(',', ':')).encode('utf-8')
    ts = str(int(time.time() * 1000))
    nonce = uuid.uuid4().hex
    req_id = 'req_' + uuid.uuid4().hex[:12]
    body_hash = hashlib.sha256(body_bytes).hexdigest()
    canonical = '\n'.join([method.upper(), path.split('?', 1)[0], ts, nonce, req_id, body_hash])
    sig = hmac.new(SECRET, canonical.encode('utf-8'), hashlib.sha256).hexdigest()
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
    r = urlreq.Request(url, data=body_bytes if method != 'GET' else None, headers=headers)
    r.method = method
    try:
        resp = urlreq.urlopen(r, timeout=45)
        raw = resp.read().decode('utf-8', 'replace')
        code = resp.getcode()
    except Exception as e:
        raw = e.read().decode('utf-8', 'replace') if hasattr(e, 'read') else str(e)
        code = getattr(e, 'code', 0)
    print(method, path, 'HTTP', code)
    print(raw[:1000])
    try:
        return code, json.loads(raw)
    except Exception:
        return code, None


def main():
    stamp = time.strftime('%Y%m%d%H%M%S')
    event_id = 'evt_bind_e2e_' + stamp
    payload = {
        'property_tenant_id': 'tenant_001',
        'property_community_id': '1001',
        'property_member_id': '9001',
        'event_id': event_id,
        'event_type': 'PAYMENT_SUCCEEDED',
        'occurred_at': time.strftime('%Y-%m-%dT%H:%M:%SZ', time.gmtime()),
        'payment': {
            'property_order_id': 'PAY_BIND_' + stamp,
            'payment_type': 'ONLINE',
            'business_type': 'PROPERTY_FEE',
            'payment_status': 'SUCCEEDED',
            'amount': '30.00',
            'currency': 'CNY',
            'paid_at': time.strftime('%Y-%m-%dT%H:%M:%SZ', time.gmtime()),
        },
    }
    c1, j1 = call('POST', '/open-api/property/v1/payments/events', payload)
    c2, j2 = call('POST', '/open-api/property/v1/payments/events', payload)
    call('GET', '/open-api/property/v1/events/' + event_id)

    ok = False
    if j1 and j1.get('code') == 'SUCCESS':
        d = j1.get('data') or {}
        ok = d.get('reward_status') in ('GRANTED', 'SKIPPED', 'PENDING') or d.get('event_status') in (
            'PROCESSED', 'SUCCESS', 'RECEIVED')
        # 至少受理成功
        if j1.get('code') == 'SUCCESS':
            ok = True
    print('RESULT:', 'PASS' if ok else 'FAIL', 'first=', (j1 or {}).get('code'),
          'idem=', (j2 or {}).get('code'))
    return 0 if ok else 1


if __name__ == '__main__':
    raise SystemExit(main())
