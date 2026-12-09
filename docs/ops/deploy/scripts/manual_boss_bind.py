# -*- coding: utf-8 -*-
"""
生产手测：商城 → 物业 BOSS 会员绑定（与 PropertyBindOutboundClient 一致）

用法（服务器 Python2/3 均可）：
  python manual_boss_bind.py --mobile 13800138000 --mall-member-id 10810
  python manual_boss_bind.py --mobile 15033116635 --mall-member-id 20000 --comm-id 543049067815972864

鉴权：BOSS-TOKEN = HMAC-SHA256(secret, timestamp毫秒 + body原文) 小写 hex
成功响应期望 code=0000，data.custId 为物业会员 ID（后续 OpenAPI/缴费用）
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

DEFAULT_BASE = "https://tssf.hbzhsq.cn"
DEFAULT_PATH = "/gateway/boss-enterprise-interface/gateway/mall/member/bind"
DEFAULT_SECRET = "e2e-sign-secret"
DEFAULT_COMM = "543049067815972864"  # 水榭花都（生产已 MAPPED）


def post_bind(base_url, bind_path, secret_key, body_obj):
    body = json.dumps(body_obj, ensure_ascii=False, separators=(",", ":"))
    if sys.version_info[0] < 3 and isinstance(body, unicode):
        body = body.encode("utf-8")
    elif sys.version_info[0] >= 3 and isinstance(body, str):
        body = body.encode("utf-8")

    ts = str(int(time.time() * 1000))
    plain = ts.encode("utf-8") + body if sys.version_info[0] >= 3 else (ts + body)
    if sys.version_info[0] >= 3:
        token = hmac.new(secret_key.encode("utf-8"), plain, hashlib.sha256).hexdigest()
    else:
        token = hmac.new(secret_key, plain, hashlib.sha256).hexdigest()

    url = base_url.rstrip("/") + bind_path
    req = Request(url, data=body)
    req.add_header("Content-Type", "application/json; charset=UTF-8")
    req.add_header("BOSS-TOKEN", token)
    req.add_header("BOSS-TIMESTAMP", ts)

    try:
        resp = urlopen(req, timeout=20)
        raw = resp.read()
        code = getattr(resp, "status", None) or resp.getcode()
    except HTTPError as e:
        raw = e.read()
        code = e.code
    except URLError as e:
        return 0, {"code": "-", "msg": str(e)}

    if not isinstance(raw, str):
        raw = raw.decode("utf-8", "replace")
    try:
        payload = json.loads(raw)
    except Exception:
        payload = {"code": "-", "msg": raw}
    return code, payload


def main():
    p = argparse.ArgumentParser(description="手动调用物业 BOSS bind")
    p.add_argument("--base-url", default=DEFAULT_BASE)
    p.add_argument("--bind-path", default=DEFAULT_PATH)
    p.add_argument("--secret-key", default=DEFAULT_SECRET)
    p.add_argument("--mobile", required=True, help="业主手机号")
    p.add_argument("--mall-member-id", required=True, help="商城 user_id（mallMemberId）")
    p.add_argument("--comm-id", default=DEFAULT_COMM, help="物业小区完整 ID")
    args = p.parse_args()

    # commId：对方若要数字可转 int；超大雪花用字符串更稳，先按数字（与商城 PHP 出站一致）
    comm = args.comm_id
    try:
        comm_val = int(comm)
    except ValueError:
        comm_val = comm

    body = {
        "commId": comm_val,
        "mallMemberId": str(args.mall_member_id),
        "mobile": str(args.mobile).strip(),
    }

    print("URL   : %s%s" % (args.base_url.rstrip("/"), args.bind_path))
    print("body  : %s" % json.dumps(body, ensure_ascii=False, separators=(",", ":")))
    http, payload = post_bind(args.base_url, args.bind_path, args.secret_key, body)
    print("HTTP  : %s" % http)
    print("RESP  : %s" % json.dumps(payload, ensure_ascii=False))

    data = (payload or {}).get("data") or {}
    cust = data.get("custId")
    if str((payload or {}).get("code")) == "0000" and cust is not None:
        print("\nOK custId=%s" % cust)
        print("后续可用 OpenAPI members/sync 把 property_member_id=%s 与 mall 用户对齐，或走 silentJump 自动写映射。" % cust)
        return 0
    print("\nFAIL: 检查手机号是否在对方开通小区、secret、commId 是否完整")
    return 1


if __name__ == "__main__":
    sys.exit(main() or 0)
