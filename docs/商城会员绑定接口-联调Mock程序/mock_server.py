#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
商城会员绑定接口 —— 联调 Mock 服务（模拟物业收费系统侧）

严格对齐《商城会员绑定接口-对外文档-V1.1》：
  POST /service/gateway/mall/member/bind
  请求头：BOSS-TOKEN（签名） / BOSS-TIMESTAMP（13 位毫秒时间戳） / Content-Type
  待签串：timestamp + body（无分隔符直接拼接，body 为原始报文字符串）
  算法  ：LowerHex( HMAC-SHA256( 待签串, secretKey ) )   —— 小写十六进制 64 位
  鉴权失败：HTTP 401；密钥用于非 /service/gateway/mall/ 路径：HTTP 403
  业务码：0000 成功 / 40001 参数错误 / 40401 无档案 / 40402 不属于该小区
          / 40403 多小区待选择 / 50000 系统异常
  V1.1  ：commId 选填。不传时按 mobile 反查：
          仅关联 1 个小区 -> 自动绑定；关联多个小区 -> 40403 携带小区列表
  幂等  ：同一 (commId, mallMemberId) 重复调用为 upsert，手机号变更时 custId 刷新
  成功响应 data：{ commId, custId, mobile }

零第三方依赖，仅需 Python 3.8+。

启动：
  python3 mock_server.py                          # 默认 8989 端口，开启签名校验
  python3 mock_server.py --port 9000              # 指定端口
  python3 mock_server.py --secret-key your-key    # 自定义联调密钥
  python3 mock_server.py --no-sign                # 关闭签名校验（Postman 裸调调试用）
  python3 mock_server.py --time-tolerance 300     # 时间戳容差（秒），默认 300 即 ±5 分钟（文档 2.2）

辅助接口（仅联调用，不参与签名）：
  GET /health          健康检查
  GET /__mock/state    查看当前已产生的绑定数据
  POST /__mock/reset   清空绑定数据
"""

import argparse
import hashlib
import hmac
import json
import threading
import time
import zlib
from datetime import datetime
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

# =========================================================================
# 默认配置（可被命令行参数覆盖）
# =========================================================================
DEFAULT_SECRET_KEY = "test-secret-123"   # 联调密钥 secretKey
DEFAULT_PORT = 8989
DEFAULT_TIME_TOLERANCE_SEC = 300         # 时间戳容差 ±5 分钟（文档 2.2 规定）

BIND_PATH = "/service/gateway/mall/member/bind"
MALL_PATH_PREFIX = "/service/gateway/mall/"     # 本密钥只对这个路径下有效
GATEWAY_PATH_PREFIX = "/service/"               # 命中但不在 mall 下 -> 403

# =========================================================================
# Mock 测试数据
# =========================================================================
# 小区对照表（commId -> 小区名）
MOCK_COMMUNITIES = {
    1001: "阳光花园",
    1002: "翠湖名郡",
    1003: "天石大厦",
}

# 对方联调（--peer-e2e）：未开通小区（请求该 commId → 40001，与 demo_client_e2e 一致）
UNOPENED_COMMUNITIES = {1002}
PEER_E2E_MODE = False

# 已登记业主/家庭成员（mobile -> 该手机号归属的小区列表）
# 未登记的手机号一律返回 40401；已登记但小区不匹配返回 40402
REGISTERED_MEMBERS = {
    "13800138000": [1001, 1002],   # 主业主，同时在两个小区有房（文档 Demo）
    "13900139000": [1001],
    "13700137000": [1002],
    "13600136000": [1003],
    "13500135000": [1001],         # 家庭成员
    # 对方本次交付用例（物业租户 tenant_001）
    "13800000001": [1001],         # → custId 9001
    "13800000002": [1001],         # → custId 9002
}

# 固定 custId（对方交付）；未列出的仍走 gen_cust_id
FIXED_CUST_IDS = {
    (1001, "13800000001"): 9001,
    (1001, "13800000002"): 9002,
}

# 触发 50000 系统异常的手机号（用于联调异常分支）
FAIL_TRIGGER_MOBILES = {"19999990000"}
# 触发 50000 的 mallMemberId 前缀
FAIL_TRIGGER_MEMBER_PREFIX = "FAIL"

CUST_ID_BASE = 88000000


def gen_cust_id(comm_id, mobile):
    """由 (小区, 手机号) 确定性生成物业客户 ID，联调期间稳定可复现"""
    fixed = FIXED_CUST_IDS.get((comm_id, mobile))
    if fixed is not None:
        return fixed
    return CUST_ID_BASE + zlib.crc32(("%s-%s" % (comm_id, mobile)).encode("utf-8")) % 1000000


# =========================================================================
# 运行时状态（内存态，重启即清空）
# =========================================================================
class MockState(object):
    def __init__(self):
        self.lock = threading.Lock()
        # (commId, mallMemberId) -> {"mobile": str, "custId": int, "bound_at": ts}
        self.bindings = {}

    def reset(self):
        with self.lock:
            self.bindings.clear()

    def upsert(self, comm_id, mall_member_id, mobile):
        """幂等 upsert：同一 (commId, mallMemberId) 重复调用不产生重复数据；
        手机号变更时 custId 刷新为新值"""
        with self.lock:
            cust_id = gen_cust_id(comm_id, mobile)
            key = (comm_id, mall_member_id)
            self.bindings[key] = {
                "mobile": mobile,
                "custId": cust_id,
                "bound_at": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
            }
            return cust_id


STATE = MockState()
CONFIG = {
    "secret_key": DEFAULT_SECRET_KEY,
    "verify_sign": True,
    "time_tolerance_sec": DEFAULT_TIME_TOLERANCE_SEC,
}


# =========================================================================
# 日志
# =========================================================================
def log(msg):
    print("[%s] %s" % (datetime.now().strftime("%H:%M:%S"), msg), flush=True)


# =========================================================================
# 鉴权（严格按文档 V1.0 第 2 节）
# =========================================================================
def compute_sign(timestamp, body, secret_key):
    """待签串 = timestamp + body（无分隔符），HMAC-SHA256，小写十六进制"""
    plain = str(timestamp) + body
    mac = hmac.new(secret_key.encode("utf-8"), plain.encode("utf-8"), hashlib.sha256)
    return mac.hexdigest()   # hexdigest() 天然小写，符合文档要求


def verify_auth(headers, body_str):
    """校验通过返回 None；失败返回 (HTTP 状态码, 业务 code, 错误说明)"""
    token = (headers.get("BOSS-TOKEN") or "").strip()
    timestamp = (headers.get("BOSS-TIMESTAMP") or "").strip()

    # 文档 2.4：BOSS-TOKEN 或 BOSS-TIMESTAMP 缺失 -> HTTP 401
    if not token:
        return 401, "40100", "请求头 BOSS-TOKEN（签名值）缺失"
    if not timestamp:
        return 401, "40100", "请求头 BOSS-TIMESTAMP（13 位毫秒时间戳）缺失"

    if not timestamp.isdigit() or len(timestamp) != 13:
        return 401, "40100", "BOSS-TIMESTAMP 必须为 13 位毫秒级 Unix 时间戳"

    # 时间偏差校验：文档 2.2 规定 ±5 分钟（默认 300 秒；--time-tolerance 0 可关闭）
    tol = CONFIG["time_tolerance_sec"]
    if tol > 0:
        now_ms = int(time.time() * 1000)
        if abs(now_ms - int(timestamp)) > tol * 1000:
            win = ("%g" % (tol / 60.0)) if tol % 60 else str(tol // 60)
            return 401, "40100", (
                "BOSS-TIMESTAMP 与服务器时间偏差超过 %s 秒（文档容差 ±%s 分钟），"
                "请检查服务器时间/NTP 同步" % (tol, win))

    if CONFIG["verify_sign"]:
        expect = compute_sign(timestamp, body_str, CONFIG["secret_key"])
        # 严格比对：文档要求小写十六进制，大写会被拒绝（提前暴露客户端实现问题）
        if not hmac.compare_digest(expect, token):
            if hmac.compare_digest(expect, token.lower()):
                return 401, "40100", (
                    "签名值大小写不符：文档要求小写十六进制，收到的是大写。"
                    "请改用 LowerHex 输出（Python hexdigest() 天然小写）")
            log("sign_mismatch secret=%r ts=%r body_len=%s expect=%s... got=%s..."
                % (CONFIG["secret_key"], timestamp, len(body_str), expect[:16], token[:16]))
            return 401, "40100", (
                "签名不一致（待签串 = BOSS-TIMESTAMP + body 原始串，"
                "HMAC-SHA256 + secretKey，输出小写十六进制 64 位）")
    return None


# =========================================================================
# 业务处理
# =========================================================================
def resp(code, msg, data=None):
    return {"code": code, "msg": msg, "data": data}


def handle_bind(body_str):
    # ---- 参数解析与校验（40001）----
    try:
        body = json.loads(body_str)
        if not isinstance(body, dict):
            raise ValueError("body 不是 JSON 对象")
    except Exception:
        return "40001", "请求体不是合法 JSON 对象", None

    errors = []

    # V1.1：commId 选填，不传时按 mobile 反查
    comm_id = body.get("commId")
    if comm_id is not None and (isinstance(comm_id, bool) or not isinstance(comm_id, int)):
        errors.append("commId 必须为整数")

    mall_member_id = body.get("mallMemberId")
    if mall_member_id is None or (isinstance(mall_member_id, str) and not mall_member_id.strip()):
        errors.append("mallMemberId 缺失或为空")
    elif not isinstance(mall_member_id, str):
        errors.append("mallMemberId 必须为字符串")
    elif len(mall_member_id) > 64:
        errors.append("mallMemberId 长度超过 64")

    mobile = body.get("mobile")
    if mobile is None or (isinstance(mobile, str) and not mobile.strip()):
        errors.append("mobile 缺失或为空")
    elif not isinstance(mobile, str) or len(mobile) != 11 or not mobile.isdigit() \
            or not mobile.startswith(("13", "14", "15", "16", "17", "18", "19")):
        errors.append("mobile 必须为 11 位中国大陆手机号")

    if errors:
        return "40001", "参数错误：" + "；".join(errors), None

    # ---- 模拟系统异常（50000）----
    if mobile in FAIL_TRIGGER_MOBILES or mall_member_id.startswith(FAIL_TRIGGER_MEMBER_PREFIX):
        return "50000", "系统异常（Mock 触发：该手机号/mallMemberId 命中异常模拟规则）", None

    # ---- 对方联调档：未开通小区 → 40001 ----
    if PEER_E2E_MODE and comm_id is not None and comm_id in UNOPENED_COMMUNITIES:
        return "40001", "小区未开通商城绑定（Mock 对齐对方联调：commId=%s）" % comm_id, None

    # ---- 档案校验（40401 / 40402）----
    owned = REGISTERED_MEMBERS.get(mobile)
    if owned is None:
        return "40401", "手机号不存在（该手机号在物业系统无客户档案）", None

    # ---- V1.1：commId 未传时按手机号反查 ----
    if comm_id is None:
        if len(owned) > 1:
            return "40403", "该手机号关联多个小区，请指定 commId 后重试", {
                "mobile": mobile,
                "communities": [
                    {"commId": c, "commName": MOCK_COMMUNITIES.get(c, "未知小区")}
                    for c in sorted(owned)
                ],
            }
        comm_id = owned[0]   # 仅关联 1 个小区，自动确定

    if comm_id not in owned:
        return "40402", "该手机号不属于本小区（%s，小区 %s：%s）" % (
            mobile, comm_id, MOCK_COMMUNITIES.get(comm_id, "未知小区")), None

    # ---- 幂等 upsert（0000）----
    cust_id = STATE.upsert(comm_id, mall_member_id, mobile)
    return "0000", "操作成功", {"commId": comm_id, "custId": cust_id, "mobile": mobile}


# =========================================================================
# HTTP Handler
# =========================================================================
class MockHandler(BaseHTTPRequestHandler):
    server_version = "MallMemberBindMock/1.0"
    protocol_version = "HTTP/1.1"

    # ---------- 工具 ----------
    def _send_json(self, http_status, payload):
        data = json.dumps(payload, ensure_ascii=False).encode("utf-8")
        self.send_response(http_status)
        self.send_header("Content-Type", "application/json; charset=UTF-8")
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def _read_body(self):
        length = int(self.headers.get("Content-Length", 0) or 0)
        if length <= 0:
            return ""
        return self.rfile.read(length).decode("utf-8")

    def _client(self):
        return "%s:%s" % self.client_address[:2]

    # ---------- GET：健康检查 / 联调辅助 ----------
    def do_GET(self):
        if self.path == "/health":
            self._send_json(200, {"status": "UP", "service": "mall-member-bind-mock",
                                  "time": datetime.now().strftime("%Y-%m-%d %H:%M:%S")})
        elif self.path == "/__mock/state":
            with STATE.lock:
                data = [
                    {"commId": k[0], "commName": MOCK_COMMUNITIES.get(k[0], "未知小区"),
                     "mallMemberId": k[1], **v}
                    for k, v in sorted(STATE.bindings.items())
                ]
            self._send_json(200, {"count": len(data), "bindings": data})
        else:
            self._send_json(404, resp("40400", "接口不存在，绑定接口路径为 " + BIND_PATH))

    # ---------- POST：绑定接口 / 重置 ----------
    def do_POST(self):
        # 联调辅助接口（不需要签名）
        if self.path == "/__mock/reset":
            STATE.reset()
            log("%s POST /__mock/reset 已清空 Mock 数据" % self._client())
            self._send_json(200, {"code": "0000", "msg": "Mock 数据已重置", "data": None})
            return

        start = time.time()
        body_str = self._read_body()

        # 文档 2.4：本密钥被用于非 /service/gateway/mall/ 路径 -> HTTP 403
        if self.path != BIND_PATH and self.path.startswith(GATEWAY_PATH_PREFIX) \
                and not self.path.startswith(MALL_PATH_PREFIX):
            reason = "FORBIDDEN：本密钥仅适用于 %s 下的接口，当前路径 %s 不在授权范围" % (
                MALL_PATH_PREFIX, self.path)
            log("%s POST %s -> HTTP 403 | %s" % (self._client(), self.path, reason))
            self._send_json(403, resp("403", reason, None))
            return

        if self.path != BIND_PATH:
            self._send_json(404, resp("40400", "接口不存在，绑定接口路径为 " + BIND_PATH))
            return

        # 鉴权（鉴权失败按文档返回 HTTP 401）
        auth_err = verify_auth(self.headers, body_str)
        if auth_err is not None:
            http_status, code, reason = auth_err
            log("%s POST %s -> HTTP %s | %s" % (self._client(), self.path, http_status, reason))
            self._send_json(http_status, resp(code, reason, None))
            return

        code, msg, data = handle_bind(body_str)
        cost_ms = int((time.time() - start) * 1000)
        log("%s POST %s | body=%s -> code=%s (%sms)"
            % (self._client(), self.path, body_str.replace("\n", "")[:120], code, cost_ms))
        self._send_json(200, resp(code, msg, data))

    def log_message(self, fmt, *args):
        # 关闭 BaseHTTPRequestHandler 默认噪音日志，统一用 log()
        pass


# =========================================================================
# 启动
# =========================================================================
def banner(port):
    sign_mode = "开启" if CONFIG["verify_sign"] else "关闭（--no-sign）"
    tol = CONFIG["time_tolerance_sec"]
    tol_text = "不校验（--time-tolerance 0）" if tol <= 0 else \
        "±%s 分钟（文档 2.2）" % (("%g" % (tol / 60.0)) if tol % 60 else str(tol // 60))
    print("=" * 74)
    print("  商城会员绑定接口 · 联调 Mock 服务（模拟物业收费系统）")
    print("-" * 74)
    print("  绑定接口 : POST http://127.0.0.1:%s%s" % (port, BIND_PATH))
    print("  健康检查 : GET  http://127.0.0.1:%s/health" % port)
    print("  查看数据 : GET  http://127.0.0.1:%s/__mock/state" % port)
    print("  重置数据 : POST http://127.0.0.1:%s/__mock/reset" % port)
    print("-" * 74)
    print("  【联调密钥】secretKey : %s" % CONFIG["secret_key"])
    print("  签名请求头 : BOSS-TOKEN / BOSS-TIMESTAMP（13 位毫秒）")
    print("  待签串     : BOSS-TIMESTAMP + body（原始串，无分隔符）")
    print("  算法       : HMAC-SHA256 + secretKey，输出小写十六进制 64 位")
    print("  签名校验   : %s     时间偏差校验 : %s" % (sign_mode, tol_text))
    print("  密钥范围   : 仅 %s* ，其他 /service/ 路径返回 403" % MALL_PATH_PREFIX)
    print("-" * 74)
    print("  小区对照 : %s" % "；".join("%s=%s" % (k, v) for k, v in sorted(MOCK_COMMUNITIES.items())))
    print("  已登记手机号 :")
    for m, comms in sorted(REGISTERED_MEMBERS.items()):
        print("    %s -> %s" % (m, "、".join("%s(%s)" % (c, MOCK_COMMUNITIES[c]) for c in sorted(comms))))
    print("  V1.1 反查 : 请求不传 commId 时按手机号反查小区；仅 1 个小区自动绑定，")
    print("              多个小区返回 40403（data.communities 携带小区列表）")
    print("  成功响应 data : { commId, custId, mobile }")
    print("  异常触发 : 手机号 %s，或 mallMemberId 以 %s 开头 -> 返回 50000"
          % ("、".join(sorted(FAIL_TRIGGER_MOBILES)), FAIL_TRIGGER_MEMBER_PREFIX))
    print("=" * 74)
    print("Ctrl+C 停止服务", flush=True)


def main():
    parser = argparse.ArgumentParser(description="商城会员绑定接口联调 Mock 服务")
    parser.add_argument("--port", type=int, default=DEFAULT_PORT, help="监听端口，默认 %s" % DEFAULT_PORT)
    parser.add_argument("--secret-key", "--secret", dest="secret_key", default=DEFAULT_SECRET_KEY,
                        help="签名密钥 secretKey，默认 %s" % DEFAULT_SECRET_KEY)
    parser.add_argument("--no-sign", action="store_true", help="关闭签名校验（仅本机 Postman 调试用）")
    parser.add_argument("--time-tolerance", type=int, default=DEFAULT_TIME_TOLERANCE_SEC,
                        help="时间戳偏差容差（秒），默认 %s 秒（±5 分钟，文档 2.2）；0=不校验"
                             % DEFAULT_TIME_TOLERANCE_SEC)
    parser.add_argument("--peer-e2e", action="store_true",
                        help="对齐对方联调：secret 默认 e2e-sign-secret；1002 未开通→40001；"
                             "13800000001/02 固定 custId 9001/9002")
    args = parser.parse_args()

    global PEER_E2E_MODE
    PEER_E2E_MODE = bool(args.peer_e2e)
    if PEER_E2E_MODE and args.secret_key == DEFAULT_SECRET_KEY:
        args.secret_key = "e2e-sign-secret"

    CONFIG["secret_key"] = args.secret_key
    CONFIG["verify_sign"] = not args.no_sign
    CONFIG["time_tolerance_sec"] = args.time_tolerance

    if PEER_E2E_MODE:
        print("[peer-e2e] UNOPENED=%s FIXED_CUST=%s" % (sorted(UNOPENED_COMMUNITIES), FIXED_CUST_IDS),
              flush=True)

    banner(args.port)
    server = ThreadingHTTPServer(("0.0.0.0", args.port), MockHandler)
    try:
        server.serve_forever()
    except KeyboardInterrupt:
        print("\n服务已停止")


if __name__ == "__main__":
    main()
