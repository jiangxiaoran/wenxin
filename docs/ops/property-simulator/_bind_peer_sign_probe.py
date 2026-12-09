# -*- coding: utf-8 -*-
"""探测物业新域名：多种 secret / 待签串变体。"""
from __future__ import print_function
import hashlib
import hmac
import json
import time

try:
    from urllib.request import Request, urlopen
    from urllib.error import HTTPError
except ImportError:
    from urllib2 import Request, urlopen, HTTPError

URL = "https://tssf.hbzhsq.cn/gateway/boss-enterprise-interface/gateway/mall/member/bind"
body_obj = {"commId": 1001, "mallMemberId": "PROBE_1", "mobile": "13800000001"}
# 紧凑 JSON（与既有 demo 一致）
body_compact = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
body_spaced = json.dumps(body_obj, ensure_ascii=False)

SECRETS = [
    "e2e-sign-secret",
    "test-secret-123",
    "dev_only_secret_change_me",
]


def try_once(secret, body, plain_fn, label):
    ts = str(int(time.time() * 1000))
    plain = plain_fn(ts, body)
    tok = hmac.new(secret.encode("utf-8"), plain.encode("utf-8"), hashlib.sha256).hexdigest()
    req = Request(URL, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", tok)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        with urlopen(req, timeout=20) as resp:
            raw = resp.read().decode("utf-8", "replace")
            print("OK", label, secret[:12], resp.getcode(), raw[:200])
            return True
    except HTTPError as e:
        raw = e.read().decode("utf-8", "replace")
        print("HTTP", e.code, label, secret[:16], raw[:180])
    except Exception as e:
        print("ERR", label, secret[:16], e)
    return False


def main():
    plains = [
        ("ts+body", lambda ts, b: ts + b),
        ("body+ts", lambda ts, b: b + ts),
        ("ts\\nbody", lambda ts, b: ts + "\n" + b),
    ]
    for secret in SECRETS:
        for name, fn in plains:
            if try_once(secret, body_compact, fn, "compact/" + name):
                return
            if try_once(secret, body_spaced, fn, "spaced/" + name):
                return
    # 秒级时间戳
    secret = "e2e-sign-secret"
    body = body_compact
    ts = str(int(time.time()))
    tok = hmac.new(secret.encode("utf-8"), (ts + body).encode("utf-8"), hashlib.sha256).hexdigest()
    req = Request(URL, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", tok)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        with urlopen(req, timeout=20) as resp:
            print("OK sec-ts", resp.read()[:200])
    except HTTPError as e:
        print("HTTP sec-ts", e.code, e.read().decode("utf-8", "replace")[:200])


if __name__ == "__main__":
    main()
