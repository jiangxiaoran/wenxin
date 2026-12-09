# -*- coding: utf-8 -*-
"""把 channel=1001 上的 9001 LINKED 镜像到 property_dev_client 的 channel=1。"""
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor(pymysql.cursors.DictCursor)
cur.execute(
    "SELECT * FROM shop_channel_user_map WHERE channel_id=1001 AND property_tenant_id='tenant_001' "
    "AND property_member_id='9001' LIMIT 1"
)
src = cur.fetchone()
print("src", src)
if not src:
    raise SystemExit("no source link")
cur.execute(
    "SELECT id FROM shop_channel_user_map WHERE channel_id=1 AND property_tenant_id='tenant_001' "
    "AND property_member_id='9001' LIMIT 1"
)
row = cur.fetchone()
fields = {
    "mall_user_id": src["mall_user_id"],
    "mobile_hash": src["mobile_hash"],
    "mobile_mask": src["mobile_mask"],
    "display_name": src["display_name"],
    "link_status": "LINKED",
    "linked_at": src["linked_at"],
    "conflict_note": "bind_outbound_mirror_ch1",
    "updated_at": src["updated_at"],
}
if row:
    sets = ", ".join("%s=%%s" % k for k in fields)
    cur.execute(
        "UPDATE shop_channel_user_map SET " + sets + " WHERE id=%s",
        list(fields.values()) + [row["id"]],
    )
else:
    cur.execute(
        "INSERT INTO shop_channel_user_map"
        "(channel_id,property_tenant_id,property_member_id,mall_user_id,mobile_hash,mobile_mask,"
        "display_name,link_status,linked_at,conflict_note,created_at,updated_at)"
        " VALUES (1,'tenant_001','9001',%s,%s,%s,%s,'LINKED',%s,%s,NOW(),NOW())",
        (
            fields["mall_user_id"], fields["mobile_hash"], fields["mobile_mask"],
            fields["display_name"], fields["linked_at"], fields["conflict_note"],
        ),
    )
# member community
cur.execute(
    "SELECT id FROM shop_property_member_community WHERE channel_id=1 AND property_tenant_id='tenant_001' "
    "AND property_member_id='9001' AND property_community_id='1001'"
)
if not cur.fetchone():
    cur.execute(
        "INSERT INTO shop_property_member_community"
        "(channel_id,property_tenant_id,property_member_id,property_community_id,status,updated_at,created_at)"
        " VALUES (1,'tenant_001','9001','1001','ACTIVE',NOW(),NOW())"
    )
else:
    cur.execute(
        "UPDATE shop_property_member_community SET status='ACTIVE',updated_at=NOW() "
        "WHERE channel_id=1 AND property_tenant_id='tenant_001' AND property_member_id='9001' "
        "AND property_community_id='1001'"
    )
c.commit()
cur.execute(
    "SELECT channel_id,property_member_id,mall_user_id,link_status FROM shop_channel_user_map "
    "WHERE property_member_id='9001'"
)
print("links", cur.fetchall())
c.close()
