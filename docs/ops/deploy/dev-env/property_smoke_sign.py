# -*- coding: utf-8 -*-
"""物业 Open API 签名冒烟（Python 2/3）。"""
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


def request(method, path, obj=None):
    if obj is None:
        body_bytes = b'' if sys.version_info[0] >= 3 else ''
    else:
        s = json.dumps(obj, ensure_ascii=False, separators=(',', ':'))
        body_bytes = s.encode('utf-8') if sys.version_info[0] >= 3 else s.encode('utf-8')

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

    url = BASE.rstrip('/') + path
    headers = {
        'Content-Type': 'application/json',
        'X-Client-Id': CLIENT_ID,
        'X-Timestamp': ts,
        'X-Nonce': nonce,
        'X-Request-Id': req_id,
        'X-Key-Id': KEY_ID,
        'X-Signature': sig,
    }
    data = body_bytes if method.upper() != 'GET' else None
    r = urlreq.Request(url, data=data, headers=headers)
    if sys.version_info[0] >= 3:
        r.method = method.upper()
    else:
        r.get_method = lambda: method.upper()
    try:
        resp = urlreq.urlopen(r, timeout=30)
        print(method, path, resp.getcode(), resp.read()[:800])
    except Exception as e:
        if hasattr(e, 'read'):
            print(method, path, getattr(e, 'code', '?'), e.read()[:800])
        else:
            print(method, path, 'ERR', e)


if __name__ == '__main__':
    request('GET', '/open-api/property/v1/health')
    request('POST', '/open-api/property/v1/communities/sync', {
        'property_tenant_id': 'tenant_001',
        'communities': [{
            'property_community_id': 'community_1024',
            'community_name': u'\u8054\u8c03\u6d4b\u8bd5\u5c0f\u533a',
            'status': 'ACTIVE',
            'updated_at': '2026-10-21T00:00:00Z'
        }]
    })
