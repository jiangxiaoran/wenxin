#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""对 Mock 8989 做 BOSS 签名冒烟（对齐 V1.1 / demo_client）。不连生产。"""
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

BASE = "http://127.0.0.1:8989"
SECRET = "test-secret-123"
PATH = "/service/gateway/mall/member/bind"


def sign(ts, body, secret):
    return hmac.new(secret.encode("utf-8"), (str(ts) + body).encode("utf-8"), hashlib.sha256).hexdigest()


def post(body_obj):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    ts = str(int(time.time() * 1000))
    token = sign(ts, body, SECRET)
    req = Request(BASE + PATH, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", token)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        resp = urlopen(req, timeout=5)
        raw = resp.read().decode("utf-8")
        return resp.getcode(), json.loads(raw)
    except HTTPError as e:
        raw = e.read().decode("utf-8")
        try:
            return e.code, json.loads(raw)
        except Exception:
            return e.code, {"raw": raw}
    except URLError as e:
        return 0, {"error": str(e)}


def main():
    print("smoke bind outbound ->", BASE + PATH)
    st, p = post({"commId": 1001, "mallMemberId": "SMOKE001", "mobile": "13800138000"})
    code = (p or {}).get("code")
    ok = st == 200 and code == "0000" and (p.get("data") or {}).get("custId")
    print("HTTP", st, "code", code, "custId", (p.get("data") or {}).get("custId"))
    print("RESULT:", "PASS" if ok else "FAIL", p)
    return 0 if ok else 1


if __name__ == "__main__":
    sys.exit(main())
