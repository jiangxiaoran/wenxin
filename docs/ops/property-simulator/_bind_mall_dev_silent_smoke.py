# -*- coding: utf-8 -*-
"""mall-dev 入口 A silentJump → 出站 bind（本机 Mock via 反向隧道）冒烟。"""
from __future__ import print_function

import json
import sys
import urllib.parse
import urllib.request

BASE = sys.argv[1] if len(sys.argv) > 1 else 'http://154.9.226.169:8088'


def get(path_qs):
    url = BASE.rstrip('/') + '/' + path_qs.lstrip('/')
    req = urllib.request.Request(url)
    try:
        with urllib.request.urlopen(req, timeout=45) as resp:
            raw = resp.read().decode('utf-8', 'replace')
            return resp.status, raw
    except Exception as e:
        raw = e.read().decode('utf-8', 'replace') if hasattr(e, 'read') else str(e)
        code = getattr(e, 'code', 0)
        return code, raw


def main():
    # 对方交付：渠道 code=10001 / 小区 1001 / 业主 13800000001 → 9001
    qs = urllib.parse.urlencode({
        'ctl': 'Property_Entry',
        'met': 'silentJump',
        'typ': 'json',
        'channel_code': '10001',
        'mobile': '13800000001',
        'comm_id': '1001',
    })
    code, raw = get('index.php?' + qs)
    print('HTTP', code)
    print(raw[:2000])
    try:
        j = json.loads(raw)
    except Exception:
        return 1
    # ZeroPHP 包装或直出
    data = j.get('data') if isinstance(j.get('data'), dict) else j
    bind = data.get('bind') if isinstance(data, dict) else None
    status = None
    pmid = None
    if isinstance(bind, dict):
        status = bind.get('status')
        mr = bind.get('map_row') or {}
        pmid = mr.get('property_member_id') or (bind.get('data') or {}).get('custId')
    ok = (code == 200) and (status == 'SUCCESS' or str(pmid) == '9001'
                           or (isinstance(data, dict) and str((data.get('bind') or {}).get('code')) == '0000'))
    # 宽松：响应里出现 9001 / SUCCESS / 0000
    if not ok:
        ok = ('9001' in raw and ('SUCCESS' in raw or '0000' in raw))
    print('RESULT:', 'PASS' if ok else 'FAIL', 'bind_status=', status, 'pmid=', pmid)
    return 0 if ok else 1


if __name__ == '__main__':
    raise SystemExit(main())
