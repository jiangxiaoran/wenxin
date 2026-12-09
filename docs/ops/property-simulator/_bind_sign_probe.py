# -*- coding: utf-8 -*-
"""对 Mock 打一枪并打印期望签名，便于对照服务端日志。"""
from __future__ import print_function
import hashlib, hmac, json, time
from urllib.request import Request, urlopen
from urllib.error import HTTPError

secret = "e2e-sign-secret"
body_obj = {"mallMemberId": "10709", "mobile": "13800000001", "commId": 1001}
body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
ts = str(int(time.time() * 1000))
tok = hmac.new(secret.encode("utf-8"), (ts + body).encode("utf-8"), hashlib.sha256).hexdigest()
print("ts", ts)
print("body", repr(body))
print("tok", tok)
print("plain_len", len(ts + body))

req = Request("http://127.0.0.1:8989/service/gateway/mall/member/bind", data=body.encode("utf-8"))
req.add_header("Content-Type", "application/json; charset=UTF-8")
req.add_header("BOSS-TOKEN", tok)
req.add_header("BOSS-TIMESTAMP", ts)
try:
    r = urlopen(req, timeout=10)
    print("OK", r.status, r.read().decode("utf-8"))
except HTTPError as e:
    print("HTTP", e.code, e.read().decode("utf-8"))
