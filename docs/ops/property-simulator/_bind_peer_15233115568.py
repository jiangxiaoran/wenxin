# -*- coding: utf-8 -*-
"""出站 bind 单测：新联调号 15233115568 / 小区 1001。"""
from __future__ import print_function
import hashlib
import hmac
import json
import sys
import time

try:
    from urllib.request import Request, urlopen
    from urllib.error import HTTPError, URLError
except ImportError:
    from urllib2 import Request, urlopen, HTTPError, URLError

BASE = "https://tssf.hbzhsq.cn"
PATH = "/gateway/boss-enterprise-interface/gateway/mall/member/bind"
SECRET = "e2e-sign-secret"

MOBILE = "15233115568"
COMM_ID = 1001
MALL_MEMBER_ID = "10715"  # mall-dev account_user_base.user_id


def post(body_obj):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    ts = str(int(time.time() * 1000))
    tok = hmac.new(
        SECRET.encode("utf-8"), (ts + body).encode("utf-8"), hashlib.sha256
    ).hexdigest()
    req = Request(BASE + PATH, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", tok)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        with urlopen(req, timeout=25) as resp:
            raw = resp.read().decode("utf-8", "replace")
            return resp.getcode(), json.loads(raw), body, ts, tok
    except HTTPError as e:
        raw = e.read().decode("utf-8", "replace")
        try:
            return e.code, json.loads(raw), body, ts, tok
        except Exception:
            return e.code, {"raw": raw}, body, ts, tok
    except URLError as e:
        return 0, {"msg": str(e)}, body, ts, ""


def main():
    payload = {
        "commId": COMM_ID,
        "mallMemberId": MALL_MEMBER_ID,
        "mobile": MOBILE,
    }
    print("URL", BASE + PATH)
    print("BODY", json.dumps(payload, ensure_ascii=False))
    st, p, body, ts, tok = post(payload)
    print("BOSS-TIMESTAMP", ts)
    print("BOSS-TOKEN", tok)
    print("HTTP", st)
    print("RESP", json.dumps(p, ensure_ascii=False, indent=2))
    code = str((p or {}).get("code") or "")
    cust = str(((p or {}).get("data") or {}).get("custId") or "")
    ok = st == 200 and code == "0000" and bool(cust)
    print("RESULT:", "PASS" if ok else "FAIL", "code=%s custId=%s" % (code, cust or "-"))
    return 0 if ok else 1


if __name__ == "__main__":
    raise SystemExit(main())
