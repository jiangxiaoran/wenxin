# -*- coding: utf-8 -*-
from __future__ import print_function
import hashlib, hmac, json, time
try:
    from urllib.request import Request, urlopen
except ImportError:
    from urllib2 import Request, urlopen

secret = "e2e-sign-secret"
body_obj = {"mallMemberId": "10709", "mobile": "13800000001", "commId": 1001}
# match PHP key order
body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
# PHP order is insertion: mallMemberId, mobile, commId — same
ts = "1730700000000"
sign = hmac.new(secret.encode("utf-8"), (ts + body).encode("utf-8"), hashlib.sha256).hexdigest()
print("body=", body)
print("sign=", sign)

# live
body2 = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
ts2 = str(int(time.time() * 1000))
tok = hmac.new(secret.encode("utf-8"), (ts2 + body2).encode("utf-8"), hashlib.sha256).hexdigest()
req = Request(
    "http://127.0.0.1:8989/service/gateway/mall/member/bind",
    data=body2.encode("utf-8"),
)
req.add_header("Content-Type", "application/json; charset=UTF-8")
req.add_header("BOSS-TOKEN", tok)
req.add_header("BOSS-TIMESTAMP", ts2)
resp = urlopen(req, timeout=10)
print("live", resp.read().decode("utf-8"))
