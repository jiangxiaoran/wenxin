#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
联调自测客户端 —— 模拟商城平台，按《商城会员绑定接口-对外文档-V1.1》的签名规则调用接口

用法：
  1. 先启动 Mock 服务：  python3 mock_server.py
  2. 再运行本脚本：      python3 demo_client.py
                         python3 demo_client.py --base-url http://192.168.1.10:8989
                         python3 demo_client.py --secret-key test-secret-123

签名规则（文档 2.2）：
  待签串 = BOSS-TIMESTAMP + body（body 为发送的原始报文字符串，不可格式化/重排）
  BOSS-TOKEN = LowerHex( HMAC-SHA256( 待签串, secretKey ) )

脚本依次执行 12 个场景：
  正常绑定 / 幂等重复 / 手机号变更 / 仅手机号反查绑定（V1.1）/ 多小区待选择 40403（V1.1）/
  40401 / 40402 / 40001 / 50000 / 签名错误 401 / 越权路径 403 / 时间戳超差 401
全部 PASS 说明签名与对接逻辑正确。
"""

import argparse
import hashlib
import hmac
import json
import time
import urllib.error
import urllib.request

DEFAULT_BASE_URL = "http://127.0.0.1:8989"
DEFAULT_SECRET_KEY = "test-secret-123"
BIND_PATH = "/service/gateway/mall/member/bind"
FORBIDDEN_PATH = "/service/gateway/charge/bill/query"   # 模拟物业侧其他接口（用于验证 403）


def compute_sign(timestamp, body, secret_key):
    """待签串 = timestamp + body（无分隔符），HMAC-SHA256，输出小写十六进制"""
    plain = str(timestamp) + body
    mac = hmac.new(secret_key.encode("utf-8"), plain.encode("utf-8"), hashlib.sha256)
    return mac.hexdigest()


def post_json(base_url, path, body_obj, secret_key, tamper_sign=False, ts_offset_ms=0):
    """发送一次请求，返回 (http_status, response_dict)
    ts_offset_ms 用于构造"时间戳超差"场景（负值=过去）"""
    # 紧凑序列化，签名与发送必须用同一个原始串
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    timestamp = str(int(time.time() * 1000) + ts_offset_ms)
    token = compute_sign(timestamp, body, secret_key)
    if tamper_sign:
        token = ("0" if token[0] != "0" else "1") + token[1:]   # 故意改坏一位

    req = urllib.request.Request(base_url + path, data=body.encode("utf-8"), method="POST")
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", token)
    req.add_header("BOSS-TIMESTAMP", timestamp)

    try:
        with urllib.request.urlopen(req, timeout=10) as resp:
            return resp.status, json.loads(resp.read().decode("utf-8"))
    except urllib.error.HTTPError as e:
        raw = e.read().decode("utf-8")
        try:
            return e.code, json.loads(raw)
        except Exception:
            return e.code, {"code": "-", "msg": raw}


def bind(base_url, secret_key, body_obj, tamper_sign=False, ts_offset_ms=0):
    return post_json(base_url, BIND_PATH, body_obj, secret_key, tamper_sign, ts_offset_ms)


def show(name, expect, http_status, payload):
    code = payload.get("code", "-")
    mark = "PASS" if code == expect else "FAIL"
    print("\n[%s] %s" % (mark, name))
    print("  HTTP   : %s" % http_status)
    print("  响应   : %s" % json.dumps(payload, ensure_ascii=False))
    return mark == "PASS"


def main():
    parser = argparse.ArgumentParser(description="商城会员绑定接口联调自测客户端")
    parser.add_argument("--base-url", default=DEFAULT_BASE_URL, help="Mock 服务地址")
    parser.add_argument("--bind-path", default=BIND_PATH,
                        help="绑定路径，默认 %s；对方临时隧道多为 /gateway/mall/member/bind" % BIND_PATH)
    parser.add_argument("--secret-key", "--secret", dest="secret_key", default=DEFAULT_SECRET_KEY,
                        help="签名密钥 secretKey，默认 %s" % DEFAULT_SECRET_KEY)
    args = parser.parse_args()

    bind_path = args.bind_path
    print("目标服务 : %s%s" % (args.base_url, bind_path))
    print("secretKey: %s" % args.secret_key)
    print("待签串   : BOSS-TIMESTAMP + body（原始串）")

    def bind_call(body_obj, tamper_sign=False, ts_offset_ms=0):
        return post_json(args.base_url, bind_path, body_obj, args.secret_key, tamper_sign, ts_offset_ms)

    results = []

    # 1. 正常绑定
    body1 = {"commId": 1001, "mallMemberId": "M20261029001", "mobile": "13800138000"}
    st, payload = bind_call(body1)
    results.append(show("场景1 正常绑定（期望 0000，data 含 commId/custId/mobile）", "0000", st, payload))
    d1 = payload.get("data") or {}
    cust_id_first = d1.get("custId")
    fields_ok = d1.get("commId") == 1001 and d1.get("mobile") == "13800138000" and cust_id_first
    results.append(bool(fields_ok))
    print("  data 字段校验: %s（%s）"
          % ("PASS" if fields_ok else "FAIL",
             "commId=%s custId=%s mobile=%s" % (d1.get("commId"), cust_id_first, d1.get("mobile"))))

    # 2. 重复绑定（幂等）
    st, payload = bind_call(body1)
    results.append(show("场景2 重复绑定-幂等（期望 0000，custId 不变）", "0000", st, payload))
    cust_id_second = (payload.get("data") or {}).get("custId")
    if cust_id_first and cust_id_second:
        same = cust_id_first == cust_id_second
        results.append(same)
        print("  幂等校验: %s（%s）"
              % ("custId 一致 " + str(cust_id_first) if same
                 else "custId 不一致! %s vs %s" % (cust_id_first, cust_id_second),
                 "PASS" if same else "FAIL"))

    # 3. 手机号变更（同一 mallMemberId 换新手机号，custId 刷新）
    body3 = {"commId": 1001, "mallMemberId": "M20261029001", "mobile": "13500135000"}
    st, payload = bind_call(body3)
    results.append(show("场景3 手机号变更（期望 0000，custId 刷新）", "0000", st, payload))

    # 4. 手机号无档案
    body4 = {"commId": 1001, "mallMemberId": "M20261029002", "mobile": "18877776666"}
    st, payload = bind_call(body4)
    results.append(show("场景4 手机号无档案（期望 40401，勿重试）", "40401", st, payload))

    # 5. 手机号不属于该小区
    body5 = {"commId": 1001, "mallMemberId": "M20261029003", "mobile": "13700137000"}
    st, payload = bind_call(body5)
    results.append(show("场景5 手机号不属于该小区（期望 40402，勿重试）", "40402", st, payload))

    # 6. 参数错误
    body6 = {"commId": 1001, "mallMemberId": "M20261029004", "mobile": "12345"}
    st, payload = bind_call(body6)
    results.append(show("场景6 参数错误-手机号非11位（期望 40001）", "40001", st, payload))

    # 7. 系统异常（可重试）
    body7 = {"commId": 1001, "mallMemberId": "FAIL-50000", "mobile": "13800138000"}
    st, payload = bind_call(body7)
    results.append(show("场景7 系统异常（期望 50000，可重试≤3次）", "50000", st, payload))

    # 8. 签名错误（HTTP 401）
    body8 = {"commId": 1001, "mallMemberId": "M20261029005", "mobile": "13900139000"}
    st, payload = bind_call(body8, tamper_sign=True)
    ok = show("场景8 签名不一致（期望 HTTP 401 / code 40100）", "40100", st, payload)
    results.append(ok and st == 401)

    # 9. 越权路径（本密钥用于非 mall bind 接口，期望 HTTP 403；对方隧道若无此路由可能 404/502）
    body9 = {"commId": 1001, "mallMemberId": "M20261029006", "mobile": "13900139000"}
    st, payload = post_json(args.base_url, FORBIDDEN_PATH, body9, args.secret_key)
    ok = show("场景9 密钥越权路径（期望 HTTP 403 / code 403）", "403", st, payload)
    results.append(ok and st == 403)

    # 10. 时间戳超差（文档 ±5 分钟，期望 HTTP 401）
    body10 = {"commId": 1001, "mallMemberId": "M20261029007", "mobile": "13900139000"}
    st, payload = bind_call(body10, ts_offset_ms=-10 * 60 * 1000)
    ok = show("场景10 时间戳超差 10 分钟（期望 HTTP 401 / code 40100）", "40100", st, payload)
    results.append(ok and st == 401)

    # 11. V1.1：仅传手机号，自动反查小区（13900139000 仅关联 1001，期望 0000 且 commId=1001）
    body11 = {"mallMemberId": "M20261029008", "mobile": "13900139000"}
    st, payload = bind_call(body11)
    ok = show("场景11 仅传手机号-自动反查绑定（期望 0000，commId 自动为 1001）", "0000", st, payload)
    d11 = payload.get("data") or {}
    ok = ok and d11.get("commId") == 1001 and d11.get("custId") and d11.get("mobile") == "13900139000"
    results.append(ok)
    print("  反查校验: %s（data.commId=%s custId=%s mobile=%s）"
          % ("PASS" if ok else "FAIL", d11.get("commId"), d11.get("custId"), d11.get("mobile")))

    # 12. V1.1：仅传手机号且关联多个小区（13800138000 -> 1001、1002，期望 40403 + 小区列表）
    body12 = {"mallMemberId": "M20261029009", "mobile": "13800138000"}
    st, payload = bind_call(body12)
    ok = show("场景12 仅传手机号-多小区待选择（期望 40403，data.communities 列表）", "40403", st, payload)
    d12 = payload.get("data") or {}
    comm_ids = sorted(c.get("commId") for c in d12.get("communities", []))
    ok = ok and comm_ids == [1001, 1002]
    results.append(ok)
    print("  小区列表校验: %s（communities=%s）" % ("PASS" if ok else "FAIL", comm_ids))

    passed = sum(1 for r in results if r)
    total = len(results)
    print("\n" + "=" * 60)
    print("自测结果: %s/%s PASS" % (passed, total))
    if passed != total:
        print("有失败项：优先核对 (1) 待签串是否为 BOSS-TIMESTAMP + body 原始串；"
              "(2) 是否为小写十六进制；(3) 请求头名是否 BOSS-TOKEN / BOSS-TIMESTAMP。")
    print("=" * 60)


if __name__ == "__main__":
    main()
