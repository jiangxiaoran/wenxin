# -*- coding: utf-8 -*-
"""直连物业新 bind 地址冒烟（对方交付用例）。"""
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


def post(body_obj, tamper=False):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    ts = str(int(time.time() * 1000))
    tok = hmac.new(SECRET.encode("utf-8"), (ts + body).encode("utf-8"), hashlib.sha256).hexdigest()
    if tamper:
        tok = ("0" if tok[0] != "0" else "1") + tok[1:]
    req = Request(BASE + PATH, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", tok)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        with urlopen(req, timeout=25) as resp:
            raw = resp.read().decode("utf-8", "replace")
            return resp.getcode(), json.loads(raw)
    except HTTPError as e:
        raw = e.read().decode("utf-8", "replace")
        try:
            return e.code, json.loads(raw)
        except Exception:
            return e.code, {"raw": raw}
    except URLError as e:
        return 0, {"msg": str(e)}


def main():
    print("URL", BASE + PATH)
    cases = []
    # 1 开通小区
    st, p = post({"commId": 1001, "mallMemberId": "PEER_URL_9001", "mobile": "13800000001"})
    cust = str(((p or {}).get("data") or {}).get("custId") or "")
    ok = st == 200 and str((p or {}).get("code")) == "0000" and cust == "9001"
    print("[%s] 1001/13800000001 -> 9001 HTTP=%s %s" % ("PASS" if ok else "FAIL", st, json.dumps(p, ensure_ascii=False)[:400]))
    cases.append(ok)
    # 2 幂等
    st2, p2 = post({"commId": 1001, "mallMemberId": "PEER_URL_9001", "mobile": "13800000001"})
    cust2 = str(((p2 or {}).get("data") or {}).get("custId") or "")
    ok2 = st2 == 200 and str((p2 or {}).get("code")) == "0000" and cust2 == cust == "9001"
    print("[%s] 幂等 HTTP=%s cust=%s" % ("PASS" if ok2 else "FAIL", st2, cust2))
    cases.append(ok2)
    # 3 业主2
    st3, p3 = post({"commId": 1001, "mallMemberId": "PEER_URL_9002", "mobile": "13800000002"})
    cust3 = str(((p3 or {}).get("data") or {}).get("custId") or "")
    ok3 = st3 == 200 and str((p3 or {}).get("code")) == "0000" and cust3 == "9002"
    print("[%s] 业主2 -> 9002 HTTP=%s %s" % ("PASS" if ok3 else "FAIL", st3, json.dumps(p3, ensure_ascii=False)[:300]))
    cases.append(ok3)
    passed = sum(1 for x in cases if x)
    print("RESULT: %s/%s PASS" % (passed, len(cases)))
    return 0 if passed == len(cases) else 1


if __name__ == "__main__":
    raise SystemExit(main())
