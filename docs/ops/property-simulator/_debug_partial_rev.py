# -*- coding: utf-8 -*-
"""单独验证：100元发奖 → 退30 → 退70，打印每次 raw + DB 事件行。"""
from __future__ import print_function
import os, sys, time, uuid
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from client import PropertyApiClient
import pymysql

client = PropertyApiClient(
    "http://154.9.226.169:8088", "property_dev_client", "key_v1",
    "dev_only_secret_change_me", timeout=60,
)
oid = "PART_" + time.strftime("%H%M%S") + uuid.uuid4().hex[:5]
print("ORDER", oid)

def bal():
    c = pymysql.connect(host="127.0.0.1", port=3307, user="wfwx",
                        password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4")
    cur = c.cursor()
    cur.execute("SELECT user_points FROM pay_user_resource WHERE user_id=10709")
    v = int(cur.fetchone()[0])
    c.close()
    return v

def events():
    c = pymysql.connect(host="127.0.0.1", port=3307, user="wfwx",
                        password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4")
    cur = c.cursor()
    cur.execute(
        "SELECT event_id,event_type,event_status,reward_status,points_granted,amount,error_message,reason "
        "FROM shop_channel_point_event WHERE property_order_id=%s ORDER BY id", (oid,))
    rows = cur.fetchall()
    c.close()
    return rows

b0 = bal()
print("bal0", b0)
r = client.payment_event("tenant_001", "1001", "9001", "evt_g_" + oid, oid, amount="100.00")
print("GRANT", r.get("code"), r.get("data"), "bal", bal(), "raw", (r.get("raw") or "")[:300])
print("events", events())

r1 = client.payment_event(
    "tenant_001", "1001", "9001", "evt_r1_" + oid, oid, amount="30.00",
    event_type="PAYMENT_REVERSED", reversal_of_order_id=oid,
)
print("REV30", r1.get("http"), r1.get("code"), r1.get("data"), "bal", bal())
print("raw30", (r1.get("raw") or "")[:500])
print("events", events())

r2 = client.payment_event(
    "tenant_001", "1001", "9001", "evt_r2_" + oid, oid, amount="70.00",
    event_type="PAYMENT_REVERSED", reversal_of_order_id=oid,
)
print("REV70", r2.get("http"), r2.get("code"), r2.get("message"), r2.get("data"), "bal", bal())
print("raw70", (r2.get("raw") or "")[:800])
print("events", events())
print("net delta", bal() - b0, "expect 0")
