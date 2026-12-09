# -*- coding: utf-8 -*-
"""让 property_dev_client（channel=1）也能命中小区 1001 映射；并核对 1024。"""
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
cur.execute(
    "SELECT id,client_id,channel_id,property_tenant_id,status FROM shop_property_api_client"
)
print("clients", cur.fetchall())
cur.execute(
    "SELECT channel_id,property_tenant_id,property_community_id,mall_community_id,mapping_status "
    "FROM shop_property_community_map"
)
print("maps", cur.fetchall())

# 补 channel=1 / tenant_001 / 1001（与静默绑定时落库的 channel 1001 并行，供模拟器 client 使用）
for ch in (1, 1001):
    cur.execute(
        "SELECT id FROM shop_property_community_map WHERE channel_id=%s AND property_tenant_id=%s "
        "AND property_community_id=%s",
        (ch, "tenant_001", "1001"),
    )
    if cur.fetchone():
        cur.execute(
            "UPDATE shop_property_community_map SET mapping_status='MAPPED',property_status='ACTIVE',"
            "mall_community_id=1,updated_at=NOW() WHERE channel_id=%s AND property_tenant_id=%s "
            "AND property_community_id=%s",
            (ch, "tenant_001", "1001"),
        )
    else:
        cur.execute(
            "INSERT INTO shop_property_community_map"
            "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
            "mapping_status,property_status,created_at,updated_at)"
            " VALUES (%s,'tenant_001','1001','对方联调小区1001',1,'MAPPED','ACTIVE',NOW(),NOW())",
            (ch,),
        )
    # 保留 community_1024 给旧用例
    cur.execute(
        "SELECT id FROM shop_property_community_map WHERE channel_id=%s AND property_tenant_id=%s "
        "AND property_community_id=%s",
        (ch, "tenant_001", "community_1024"),
    )
    if not cur.fetchone() and ch == 1:
        cur.execute(
            "INSERT INTO shop_property_community_map"
            "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
            "mapping_status,property_status,created_at,updated_at)"
            " VALUES (1,'tenant_001','community_1024','联调测试小区',1,'MAPPED','ACTIVE',NOW(),NOW())"
        )
c.commit()
cur.execute(
    "SELECT channel_id,property_tenant_id,property_community_id,mall_community_id,mapping_status "
    "FROM shop_property_community_map WHERE property_community_id IN ('1001','community_1024')"
)
print("maps_after", cur.fetchall())
# points rule for mall_community 1
cur.execute(
    "SELECT id,mall_community_id,enabled,points_per_yuan FROM shop_property_points_rule "
    "WHERE mall_community_id=1"
)
print("rules", cur.fetchall())
c.close()
