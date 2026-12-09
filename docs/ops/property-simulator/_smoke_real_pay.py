# -*- coding: utf-8 -*-
"""用对方真实地包打 mall-dev payments/events。"""
from __future__ import print_function
import json
import os
import sys
import uuid

sys.path.insert(0, os.path.dirname(__file__))
from client import PropertyApiClient

cfg = json.load(open(os.path.join(os.path.dirname(__file__), "config.local.json"), encoding="utf-8"))
client = PropertyApiClient(
    cfg["base_url"],
    cfg["client_id"],
    cfg["key_id"],
    cfg["secret"],
    timeout=int(cfg.get("timeout_sec") or 45),
)

body = {
    "event_id": "PAY-2118368993986220033",
    "event_type": "PAYMENT_SUCCEEDED",
    "metadata": {"source_system": "property-platform", "source_version": "1.0"},
    "occurred_at": "2026-11-05T23:45:00+08:00",
    "payment": {
        "amount": "624.00",
        "business_type": "PROPERTY_FEE",
        "currency": "CNY",
        "paid_at": "2026-11-05T23:45:00+08:00",
        "payment_status": "SUCCEEDED",
        "payment_type": "OFFLINE",
        "property_order_id": "su000000000000000073-2118368993986220033",
    },
    "property_community_id": "566763709304881152",
    "property_member_id": "983526026253103104",
    "property_tenant_id": "541477594512961536",
}

# 首次用对方 event_id；若已存在冲突则换新 id 再试一次发奖
r = client.call("POST", "/open-api/property/v1/payments/events", body)
print("HTTP/biz", r.get("_http"), r.get("code"), r.get("message"))
print(json.dumps(r.get("data") or r, ensure_ascii=False, indent=2)[:2000])

if r.get("code") in ("EVENT_ID_CONFLICT",) or (
    r.get("code") == "SUCCESS" and (r.get("data") or {}).get("event_status")
):
    pass

if r.get("code") not in ("SUCCESS",) and r.get("code") not in (
    "IDEMPOTENT_REPLAY",
):
    # 换新 event 再验 GRANTED 路径
    body2 = dict(body)
    body2["event_id"] = "PAY-SMOKE-" + uuid.uuid4().hex[:16]
    body2["payment"] = dict(body["payment"])
    body2["payment"]["property_order_id"] = "su-smoke-" + uuid.uuid4().hex[:12]
    r2 = client.call("POST", "/open-api/property/v1/payments/events", body2)
    print("retry", r2.get("code"), r2.get("message"))
    print(json.dumps(r2.get("data") or r2, ensure_ascii=False, indent=2)[:1500])
