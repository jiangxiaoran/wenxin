#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
物业绑定联调客户端（对方临时隧道 / 真环境用例）

对照 demo_client.py 签名规则，用例按对方本次交付：

  地址   https://9bcf4d84b008d0.lhr.life/gateway/mall/member/bind
  方法   POST application/json
  鉴权   BOSS-TIMESTAMP = 毫秒时间戳
         BOSS-TOKEN = LowerHex(HMAC-SHA256(timestamp + 原始body, secret))
  密钥   e2e-sign-secret（仅测试）
  小区   1001 已开通 / 1002 未开通 → 40001
  业主   13800000001 → custId 9001
         13800000002 → custId 9002
  幂等   同一 mallMemberId 重复绑定 → 0000，custId 不变

用法：
  python demo_client_e2e.py
  python demo_client_e2e.py --base-url https://xxx.lhr.life
  python demo_client_e2e.py --secret-key e2e-sign-secret

若返回 HTTP 502 / no tunnel：对方 localhost.run 隧道未开，与签名无关。
"""

from __future__ import print_function

import argparse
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
# 物业联调正式域（2026-11-05）
DEFAULT_BASE_URL = "https://tssf.hbzhsq.cn"
DEFAULT_SECRET = "e2e-sign-secret"  # 若 401，向对方要 tssf 环境 BOSS secretKey
# 对方正式 path；本机 mock_server 为 /service/gateway/...
DEFAULT_BIND_PATH = "/gateway/boss-enterprise-interface/gateway/mall/member/bind"
LOCAL_MOCK_BIND_PATH = "/service/gateway/mall/member/bind"


def compute_sign(timestamp, body, secret_key):
    """待签串 = timestamp + body；HMAC-SHA256(secretKey)；小写 hex"""
    plain = str(timestamp) + body
    return hmac.new(secret_key.encode("utf-8"), plain.encode("utf-8"), hashlib.sha256).hexdigest()


def post_bind(base_url, secret_key, body_obj, tamper_sign=False, ts_offset_ms=0, bind_path=None):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    timestamp = str(int(time.time() * 1000) + ts_offset_ms)
    token = compute_sign(timestamp, body, secret_key)
    if tamper_sign:
        token = ("0" if token[0] != "0" else "1") + token[1:]

    path = bind_path or DEFAULT_BIND_PATH
    req = Request(base_url.rstrip("/") + path, data=body.encode("utf-8"))
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", token)
    req.add_header("BOSS-TIMESTAMP", timestamp)

    try:
        with urlopen(req, timeout=20) as resp:
            raw = resp.read().decode("utf-8")
            try:
                payload = json.loads(raw)
            except Exception:
                payload = {"code": "-", "msg": raw}
            return resp.getcode(), payload
    except HTTPError as e:
        raw = e.read().decode("utf-8")
        try:
            payload = json.loads(raw)
        except Exception:
            payload = {"code": "-", "msg": raw}
        return e.code, payload
    except URLError as e:
        return 0, {"code": "-", "msg": str(e)}


def show(name, expect_code, http_status, payload, extra_ok=True):
    code = str((payload or {}).get("code", "-"))
    ok = (code == str(expect_code)) and bool(extra_ok)
    mark = "PASS" if ok else "FAIL"
    print("\n[%s] %s" % (mark, name))
    print("  HTTP   : %s" % http_status)
    print("  响应   : %s" % json.dumps(payload, ensure_ascii=False))
    return ok


def cust_id_of(payload):
    d = (payload or {}).get("data") or {}
    if d.get("custId") is None:
        return None
    return str(d.get("custId"))


def main():
    parser = argparse.ArgumentParser(description="物业会员绑定联调（e2e 隧道）")
    parser.add_argument("--base-url", default=DEFAULT_BASE_URL, help="联调 Base，不含 path")
    parser.add_argument("--secret-key", "--secret", dest="secret_key", default=DEFAULT_SECRET,
                        help="联调密钥，默认 e2e-sign-secret")
    parser.add_argument("--bind-path", default=None,
                        help="绑定 path；本机 Mock 用 %s" % LOCAL_MOCK_BIND_PATH)
    parser.add_argument("--local-mock", action="store_true",
                        help="快捷：base=http://127.0.0.1:8989 + Mock path + e2e-sign-secret")
    args = parser.parse_args()
    if args.local_mock:
        args.base_url = "http://127.0.0.1:8989"
        args.bind_path = LOCAL_MOCK_BIND_PATH
        args.secret_key = DEFAULT_SECRET
    bind_path = args.bind_path or DEFAULT_BIND_PATH

    print("目标服务 : %s%s" % (args.base_url.rstrip("/"), bind_path))
    print("secretKey: %s" % args.secret_key)
    print("待签串   : BOSS-TIMESTAMP + body（原始紧凑 JSON）")
    print("鉴权     : BOSS-TOKEN = HMAC-SHA256(secret, timestamp+body) 小写 hex")

    results = []

    # 1. 开通小区 1001 + 业主1 → 9001
    body1 = {"commId": 1001, "mallMemberId": "E2E_MALL_9001", "mobile": "13800000001"}
    st, payload = post_bind(args.base_url, args.secret_key, body1, bind_path=bind_path)
    d1 = (payload or {}).get("data") or {}
    ok = show(
        "场景1 开通小区绑定（1001 / 13800000001 → custId 9001）",
        "0000", st, payload,
        extra_ok=(cust_id_of(payload) == "9001"
                  and str(d1.get("mobile", "")) == "13800000001"
                  and (d1.get("commId") in (1001, "1001"))),
    )
    results.append(ok)
    cust1 = cust_id_of(payload)

    # 2. 幂等：同一 mallMemberId
    st, payload = post_bind(args.base_url, args.secret_key, body1, bind_path=bind_path)
    cust2 = cust_id_of(payload)
    ok = show(
        "场景2 同 mallMemberId 幂等（期望 0000，custId 不变、不重置）",
        "0000", st, payload,
        extra_ok=(cust1 is not None and cust2 == cust1),
    )
    results.append(ok)
    if cust1 and cust2:
        print("  幂等校验: custId %s vs %s → %s" % (cust1, cust2, "一致" if cust1 == cust2 else "不一致"))

    # 3. 业主2 → 9002
    body3 = {"commId": 1001, "mallMemberId": "E2E_MALL_9002", "mobile": "13800000002"}
    st, payload = post_bind(args.base_url, args.secret_key, body3, bind_path=bind_path)
    ok = show(
        "场景3 业主2（1001 / 13800000002 → custId 9002）",
        "0000", st, payload,
        extra_ok=(cust_id_of(payload) == "9002"),
    )
    results.append(ok)

    # 4. 未开通小区 1002 → 40001
    body4 = {"commId": 1002, "mallMemberId": "E2E_MALL_COMM1002", "mobile": "13800000001"}
    st, payload = post_bind(args.base_url, args.secret_key, body4, bind_path=bind_path)
    results.append(show("场景4 未开通小区 1002（期望 40001）", "40001", st, payload))

    # 5. 签名错误
    st, payload = post_bind(args.base_url, args.secret_key, body1, tamper_sign=True, bind_path=bind_path)
    code = str((payload or {}).get("code", ""))
    ok = (st == 401) or code in ("40100", "401", "UNAUTHORIZED")
    print("\n[%s] 场景5 签名错误（期望 HTTP 401 / 鉴权失败）" % ("PASS" if ok else "FAIL"))
    print("  HTTP   : %s" % st)
    print("  响应   : %s" % json.dumps(payload, ensure_ascii=False))
    results.append(ok)

    passed = sum(1 for r in results if r)
    total = len(results)
    print("\n" + "=" * 60)
    print("自测结果: %s/%s PASS" % (passed, total))
    if passed != total:
        msg = str((payload or {}).get("msg", ""))
        if st == 502 or "no tunnel" in msg.lower() or "no tunnel" in str(payload):
            print("当前像是隧道未开（502 / no tunnel）。请对方重新拉起 lhr.life 后再跑。")
        else:
            print("有失败项：核对 path、密钥、手机号/小区测试数据是否与对方环境一致。")
    print("=" * 60)
    return 0 if passed == total else 1


if __name__ == "__main__":
    sys.exit(main())
