# -*- coding: utf-8 -*-
"""按对方真实地包对齐 mall-dev 联调配置（本机 3307）。"""
from __future__ import print_function
import json
import os
import pymysql

REAL_TENANT = "541477594512961536"
REAL_COMM = "566763709304881152"
REAL_MEMBERS = (
    "983526026253103104",   # 15233115568
    "1278146192310489088",  # 13800000001
)
MALL_COMMUNITY_ID = 1
CHANNEL_IDS = (1, 1001)  # sim + 渠道码 10001

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
    autocommit=False,
)
cur = c.cursor()

print("=== before clients ===")
cur.execute(
    "SELECT client_id, channel_id, property_tenant_id, status FROM shop_property_api_client"
)
for r in cur.fetchall():
    print(r)

# 1) API client：联调用的 client 改真实租户（保留 property_prod_client_01 不动）
cur.execute(
    "UPDATE shop_property_api_client SET property_tenant_id=%s "
    "WHERE client_id IN ('property_dev_client','admin_ui_49392')",
    (REAL_TENANT,),
)
print("clients updated", cur.rowcount)

# 2) 小区映射：真实小区 → MAPPED
for ch in CHANNEL_IDS:
    cur.execute(
        "SELECT id, mapping_status, mall_community_id FROM shop_property_community_map "
        "WHERE channel_id=%s AND property_tenant_id=%s AND property_community_id=%s",
        (ch, REAL_TENANT, REAL_COMM),
    )
    row = cur.fetchone()
    if row:
        cur.execute(
            "UPDATE shop_property_community_map SET mall_community_id=%s, mapping_status='MAPPED', "
            "property_status='ACTIVE', community_name=%s, updated_at=NOW() WHERE id=%s",
            (MALL_COMMUNITY_ID, "联调真实小区", row[0]),
        )
        print("community updated ch", ch, "id", row[0])
    else:
        # 也可能误登在旧 tenant_001 下，先查旧再迁
        cur.execute(
            "SELECT id FROM shop_property_community_map "
            "WHERE channel_id=%s AND property_community_id=%s LIMIT 1",
            (ch, REAL_COMM),
        )
        old = cur.fetchone()
        if old:
            cur.execute(
                "UPDATE shop_property_community_map SET property_tenant_id=%s, mall_community_id=%s, "
                "mapping_status='MAPPED', property_status='ACTIVE', community_name=%s, updated_at=NOW() "
                "WHERE id=%s",
                (REAL_TENANT, MALL_COMMUNITY_ID, "联调真实小区", old[0]),
            )
            print("community migrated ch", ch, "id", old[0])
        else:
            cur.execute(
                "INSERT INTO shop_property_community_map "
                "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
                "mapping_status,property_status,created_at,updated_at) "
                "VALUES (%s,%s,%s,%s,%s,'MAPPED','ACTIVE',NOW(),NOW())",
                (ch, REAL_TENANT, REAL_COMM, "联调真实小区", MALL_COMMUNITY_ID),
            )
            print("community inserted ch", ch)

# 3) 会员 LINKED 迁到真实租户
for mid in REAL_MEMBERS:
    cur.execute(
        "UPDATE shop_channel_user_map SET property_tenant_id=%s, updated_at=NOW() "
        "WHERE property_member_id=%s",
        (REAL_TENANT, mid),
    )
    print("user_map", mid, "rows", cur.rowcount)
    cur.execute(
        "UPDATE shop_property_member_community SET property_tenant_id=%s, "
        "property_community_id=%s, updated_at=NOW() WHERE property_member_id=%s",
        (REAL_TENANT, REAL_COMM, mid),
    )
    print("member_community", mid, "rows", cur.rowcount)

# 4) 积分规则：确保 mall_community 1 有可用规则
cur.execute("SHOW COLUMNS FROM shop_property_points_rule")
cols = [r[0] for r in cur.fetchall()]
print("rule_cols", cols)
cur.execute(
    "SELECT id, mall_community_id, enabled, points_per_yuan, rule_version "
    "FROM shop_property_points_rule WHERE mall_community_id=%s LIMIT 5",
    (MALL_COMMUNITY_ID,),
)
rules = cur.fetchall()
print("rules for mall_comm", rules)
if not rules:
    cur.execute(
        "INSERT INTO shop_property_points_rule "
        "(mall_community_id, rule_version, enabled, points_per_yuan, effective_at, created_at) "
        "VALUES (%s, 1, 1, 10, NOW(), NOW())",
        (MALL_COMMUNITY_ID,),
    )
    print("rule inserted")
else:
    cur.execute(
        "UPDATE shop_property_points_rule SET enabled=1 WHERE mall_community_id=%s AND enabled=0",
        (MALL_COMMUNITY_ID,),
    )
    print("rule enable touch", cur.rowcount)

c.commit()

print("=== after clients ===")
cur.execute(
    "SELECT client_id, channel_id, property_tenant_id, status FROM shop_property_api_client"
)
for r in cur.fetchall():
    print(r)

print("=== community ===")
cur.execute(
    "SELECT channel_id, property_tenant_id, property_community_id, mall_community_id, mapping_status "
    "FROM shop_property_community_map WHERE property_community_id=%s",
    (REAL_COMM,),
)
for r in cur.fetchall():
    print(r)

print("=== members ===")
cur.execute(
    "SELECT channel_id, property_tenant_id, property_member_id, mall_user_id, link_status "
    "FROM shop_channel_user_map WHERE property_member_id IN (%s,%s)",
    REAL_MEMBERS,
)
for r in cur.fetchall():
    print(r)

c.close()

# 5) 模拟器 config.local.json
cfg_path = os.path.join(
    os.path.dirname(__file__), "config.local.json"
)
with open(cfg_path, "r", encoding="utf-8") as f:
    cfg = json.load(f)
cfg["tenant_id"] = REAL_TENANT
cfg["community_mapped"] = REAL_COMM
cfg["member_linked"] = REAL_MEMBERS[0]
cfg["member_linked_mobile"] = "15233115568"
cfg["member_joint_mobile"] = "15233115568"
cfg["member_joint_user_id"] = 10715
cfg["member_joint_comm_id"] = REAL_COMM
cfg["member_joint_channel_code"] = "10001"
cfg["real_peer"] = {
    "property_tenant_id": REAL_TENANT,
    "property_community_id": REAL_COMM,
    "property_member_id": REAL_MEMBERS[0],
    "cust_id_138": REAL_MEMBERS[1],
}
with open(cfg_path, "w", encoding="utf-8") as f:
    json.dump(cfg, f, ensure_ascii=False, indent=2)
    f.write("\n")
print("wrote", cfg_path)
