# -*- coding: utf-8 -*-
"""核对对方缴费地包 vs 本地映射/客户端租户。"""
from __future__ import print_function
import json
import pymysql

payload = {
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

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

tenant = payload["property_tenant_id"]
comm = payload["property_community_id"]
mid = payload["property_member_id"]

print("=== clients ===")
cur.execute(
    "SELECT client_id, channel_id, property_tenant_id, status FROM shop_property_api_client"
)
for r in cur.fetchall():
    match = "MATCH" if str(r[2]) == tenant else ""
    print(r, match)

print("=== community map ===")
cur.execute(
    "SELECT channel_id, property_tenant_id, property_community_id, mall_community_id, "
    "mapping_status, property_status FROM shop_property_community_map "
    "WHERE property_community_id=%s OR property_tenant_id=%s",
    (comm, tenant),
)
rows = cur.fetchall()
print(rows or "(none for this tenant/community)")

cur.execute(
    "SELECT channel_id, property_tenant_id, property_community_id, mall_community_id, "
    "mapping_status, property_status FROM shop_property_community_map "
    "WHERE property_community_id=%s",
    (comm,),
)
print("by community only:", cur.fetchall())

print("=== member map ===")
cur.execute(
    "SELECT id, channel_id, property_tenant_id, property_member_id, mall_user_id, "
    "link_status, mobile_mask FROM shop_channel_user_map "
    "WHERE property_member_id=%s",
    (mid,),
)
print(cur.fetchall() or "(none)")

cur.execute(
    "SELECT id, channel_id, property_tenant_id, property_member_id, mall_user_id, "
    "link_status FROM shop_channel_user_map WHERE property_member_id=%s AND property_tenant_id=%s",
    (mid, tenant),
)
print("member under peer tenant:", cur.fetchall() or "(none)")

print("=== point rule hint ===")
cur.execute(
    "SHOW TABLES LIKE 'shop_channel_point_rule'"
)
print("rule table", cur.fetchall())
try:
    cur.execute(
        "SELECT channel_id, property_tenant_id, status, points_per_yuan "
        "FROM shop_channel_point_rule WHERE channel_id IN (1,1001) LIMIT 10"
    )
    print(cur.fetchall())
except Exception as e:
    print("rule query", e)

c.close()
print("payload keys ok shape:", json.dumps(list(payload.keys()), ensure_ascii=False))
