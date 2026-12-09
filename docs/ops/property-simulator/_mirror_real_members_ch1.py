# -*- coding: utf-8 -*-
"""把真实 custId 的 LINKED 从 channel=1001 镜像到 property_dev_client 的 channel=1。"""
from __future__ import print_function
import pymysql

REAL_TENANT = "541477594512961536"
REAL_COMM = "566763709304881152"
MEMBERS = (
    ("983526026253103104", 10715, "152****5568"),
    ("1278146192310489088", 10709, "138****0001"),
)

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

for pmid, uid, mask in MEMBERS:
    cur.execute(
        "SELECT id, link_status, mobile_hash FROM shop_channel_user_map "
        "WHERE channel_id=1001 AND property_tenant_id=%s AND property_member_id=%s",
        (REAL_TENANT, pmid),
    )
    src = cur.fetchone()
    if not src:
        print("skip no src", pmid)
        continue
    mobile_hash = src[2]
    cur.execute(
        "SELECT id FROM shop_channel_user_map "
        "WHERE channel_id=1 AND property_tenant_id=%s AND property_member_id=%s",
        (REAL_TENANT, pmid),
    )
    dst = cur.fetchone()
    if dst:
        cur.execute(
            "UPDATE shop_channel_user_map SET mall_user_id=%s, link_status='LINKED', "
            "mobile_hash=%s, mobile_mask=%s, display_name=%s, linked_at=NOW(), "
            "conflict_note='bind_outbound', updated_at=NOW() WHERE id=%s",
            (uid, mobile_hash, mask, "comm:" + REAL_COMM, dst[0]),
        )
        print("updated ch1", pmid, dst[0])
    else:
        cur.execute(
            "INSERT INTO shop_channel_user_map "
            "(channel_id,property_tenant_id,property_member_id,mall_user_id,mobile_hash,mobile_mask,"
            "display_name,link_status,linked_at,conflict_note,created_at,updated_at) "
            "VALUES (1,%s,%s,%s,%s,%s,%s,'LINKED',NOW(),'bind_outbound',NOW(),NOW())",
            (REAL_TENANT, pmid, uid, mobile_hash, mask, "comm:" + REAL_COMM),
        )
        print("inserted ch1", pmid)

    cur.execute(
        "SELECT id FROM shop_property_member_community "
        "WHERE channel_id=1 AND property_tenant_id=%s AND property_member_id=%s "
        "AND property_community_id=%s",
        (REAL_TENANT, pmid, REAL_COMM),
    )
    if not cur.fetchone():
        cur.execute(
            "INSERT INTO shop_property_member_community "
            "(channel_id,property_tenant_id,property_member_id,property_community_id,"
            "status,created_at,updated_at) VALUES (1,%s,%s,%s,'ACTIVE',NOW(),NOW())",
            (REAL_TENANT, pmid, REAL_COMM),
        )
        print("member_community ch1", pmid)

c.commit()
cur.execute(
    "SELECT channel_id, property_tenant_id, property_member_id, mall_user_id, link_status "
    "FROM shop_channel_user_map WHERE property_member_id IN (%s,%s) ORDER BY channel_id, id",
    (MEMBERS[0][0], MEMBERS[1][0]),
)
for r in cur.fetchall():
    print(r)
c.close()
