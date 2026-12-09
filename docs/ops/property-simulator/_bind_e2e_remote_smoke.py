#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""物业绑定联调冒烟（对方临时隧道）。密钥仅测试环境，勿用于生产。"""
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

BASE = "https://9bcf4d84b008d0.lhr.life"
PATH = "/gateway/mall/member/bind"
SECRET = "e2e-sign-secret"


def sign(ts, body, secret):
    return hmac.new(secret.encode("utf-8"), (str(ts) + body).encode("utf-8"), hashlib.sha256).hexdigest()


def post(body_obj, tamper=False, ts_offset_ms=0):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    ts = str(int(time.time() * 1000) + ts_offset_ms)
    token = sign(ts, body, SECRET)
    if tamper:
        token = ("0" if token[0] != "0" else "1") + token[1:]
    req = Request(BASE + PATH, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", token)
    req.add_header("BOSS-TIMESTAMP", ts)
    try:
        resp = urlopen(req, timeout=20)
        raw = resp.read().decode("utf-8")
        return resp.getcode(), json.loads(raw), body
    except HTTPError as e:
        raw = e.read().decode("utf-8")
        try:
            return e.code, json.loads(raw), body
        except Exception:
            return e.code, {"raw": raw}, body
    except URLError as e:
        return 0, {"error": str(e)}, body


def show(name, expect_code, st, payload, extra_ok=True):
    code = str((payload or {}).get("code", "-"))
    ok = (code == str(expect_code)) and extra_ok
    mark = "PASS" if ok else "FAIL"
    print("\n[%s] %s" % (mark, name))
    print("  HTTP=%s code=%s" % (st, code))
    print("  resp=%s" % json.dumps(payload, ensure_ascii=False)[:500])
    return ok


def main():
    print("target:", BASE + PATH)
    print("secret:", SECRET)
    results = []

    # 1 正常：小区 1001 + 13800000001 → custId 9001
    body1 = {"commId": 1001, "mallMemberId": "E2E_MALL_9001", "mobile": "13800000001"}
    st, p, _ = post(body1)
    d = (p or {}).get("data") or {}
    ok = show("场景1 开通小区绑定 1001/13800000001", "0000", st, p,
              extra_ok=(str(d.get("custId")) == "9001" and d.get("mobile") in ("13800000001", 13800000001)))
    results.append(ok)
    cust1 = d.get("custId")

    # 2 幂等
    st, p, _ = post(body1)
    d2 = (p or {}).get("data") or {}
    ok = show("场景2 同 mallMemberId 幂等", "0000", st, p,
              extra_ok=(cust1 is not None and d2.get("custId") == cust1))
    results.append(ok)

    # 3 业主2
    body3 = {"commId": 1001, "mallMemberId": "E2E_MALL_9002", "mobile": "13800000002"}
    st, p, _ = post(body3)
    d3 = (p or {}).get("data") or {}
    ok = show("场景3 业主2 → 9002", "0000", st, p, extra_ok=(str(d3.get("custId")) == "9002"))
    results.append(ok)

    # 4 未开通小区 1002 → 40001
    body4 = {"commId": 1002, "mallMemberId": "E2E_MALL_1002", "mobile": "13800000001"}
    st, p, _ = post(body4)
    results.append(show("场景4 未开通小区 1002 → 40001", "40001", st, p))

    # 5 坏签名
    st, p, _ = post(body1, tamper=True)
    code = str((p or {}).get("code", ""))
    ok = (st == 401) or code in ("40100", "401", "UNAUTHORIZED")
    print("\n[%s] 场景5 签名错误（期望 HTTP 401 / 鉴权失败码）" % ("PASS" if ok else "FAIL"))
    print("  HTTP=%s code=%s resp=%s" % (st, code, json.dumps(p, ensure_ascii=False)[:300]))
    results.append(ok)

    # 6 仅手机号（若对方支持 V1.1 反查；不支持则记 FAIL 但不阻断主结论）
    body6 = {"mallMemberId": "E2E_MALL_LOOKUP", "mobile": "13800000001"}
    st, p, _ = post(body6)
    code = str((p or {}).get("code", ""))
    # 单小区可能直接 0000；多小区 40403；若强制要 commId 则 40001
    ok6 = code in ("0000", "40403", "40001")
    print("\n[%s] 场景6 仅手机号（观察码=%s，0000/40403/40001 均可接受作联调观察）" % (
        "PASS" if ok6 else "FAIL", code))
    print("  HTTP=%s resp=%s" % (st, json.dumps(p, ensure_ascii=False)[:400]))
    results.append(ok6)

    passed = sum(1 for r in results if r)
    print("\n" + "=" * 50)
    print("结果: %s/%s PASS" % (passed, len(results)))
    print("=" * 50)
    return 0 if passed == len(results) else 1


if __name__ == "__main__":
    sys.exit(main())
