# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

MOBILE = "15099972019"

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()

print("=== account_user_info ===")
cur.execute(
    "SELECT user_id, user_mobile FROM account_user_info WHERE user_mobile=%s",
    (MOBILE,),
)
infos = cur.fetchall()
print(infos)
uids = [int(r[0]) for r in infos]

print("=== account_user_base ===")
if uids:
    cur.execute(
        "SELECT user_id,user_account,user_state,channel_id,user_level_id,user_class_id,"
        "user_runner,LEFT(user_token,24),LEFT(user_key,24) FROM account_user_base "
        "WHERE user_id IN (%s) OR user_account=%s" % (",".join(str(u) for u in uids), "%s"),
        (MOBILE,),
    )
else:
    cur.execute(
        "SELECT user_id,user_account,user_state,channel_id,user_level_id,user_class_id,"
        "user_runner,LEFT(user_token,24),LEFT(user_key,24) FROM account_user_base "
        "WHERE user_account=%s",
        (MOBILE,),
    )
bases = cur.fetchall()
print(bases)
for r in bases:
    if int(r[0]) not in uids:
        uids.append(int(r[0]))

print("=== bind_connect ===")
cur.execute(
    "SELECT bind_id,bind_type,user_id,bind_active FROM account_user_bind_connect WHERE bind_id=%s",
    (MOBILE,),
)
print(cur.fetchall())

print("=== channel_user_map ===")
if uids:
    cur.execute(
        "SELECT id,channel_id,property_tenant_id,property_member_id,mall_user_id,"
        "link_status,mobile_mask,display_name,conflict_note,linked_at "
        "FROM shop_channel_user_map WHERE mall_user_id IN (%s) OR mobile_mask LIKE %s"
        % (",".join(str(u) for u in uids), "%s"),
        ("%%%s%%" % MOBILE[-4:],),
    )
    print(cur.fetchall())
else:
    print("(no uid)")

print("=== points ===")
if uids:
    cur.execute(
        "SELECT user_id,user_points,user_points_frozen FROM pay_user_resource WHERE user_id IN (%s)"
        % (",".join(str(u) for u in uids),)
    )
    print(cur.fetchall())

print("=== channel 1001 ===")
cur.execute(
    "SELECT channel_id,channel_code,channel_name,channel_secret,user_level_id,is_delete "
    "FROM shop_external_channel WHERE channel_id=1001 OR channel_code='10001'"
)
print(cur.fetchall())

# recent point events for this member if any
print("=== recent api? skip ===")
c.close()
print("uids", uids)
