# -*- coding: utf-8 -*-
"""登记联调手机号 15233115568：账号 + bind + 渠道映射（user_state 须为 1/2，禁止 0）。"""
from __future__ import print_function
import json
import pymysql

MOBILE = "15233115568"
CHANNEL_ID = 1001
TENANT = "tenant_001"
COMM = "1001"

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()

cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s LIMIT 1",
    (MOBILE,),
)
row = cur.fetchone()
if row:
    uid = int(row[0])
    print("exists info", uid, row[1])
    cur.execute(
        "UPDATE account_user_base SET user_account=%s,user_password='',user_token=%s,user_key=%s,"
        "user_state=1,channel_id=%s,user_level_id=2,user_runner=%s,user_runner_state=%s "
        "WHERE user_id=%s",
        (MOBILE, "e2e_tok_" + MOBILE, "e2e_key_" + MOBILE, CHANNEL_ID, CHANNEL_ID, CHANNEL_ID, uid),
    )
    c.commit()
else:
    cur.execute(
        "INSERT INTO account_user_base (user_account,user_password,user_token,user_key,user_salt,"
        "user_state,channel_id,user_level_id,user_runner,user_runner_state)"
        " VALUES (%s,'',%s,%s,%s,1,%s,2,%s,%s)",
        (MOBILE, "e2e_tok_" + MOBILE, "e2e_key_" + MOBILE, "salt" + MOBILE[-4:],
         CHANNEL_ID, CHANNEL_ID, CHANNEL_ID),
    )
    uid = int(cur.lastrowid)
    cur.execute(
        "INSERT INTO account_user_info (user_id,user_mobile) VALUES (%s,%s)",
        (uid, MOBILE),
    )
    c.commit()
    print("inserted", uid)

cur.execute(
    "SELECT bind_id FROM account_user_bind_connect WHERE bind_id=%s", (MOBILE,)
)
if not cur.fetchone():
    cur.execute(
        "INSERT INTO account_user_bind_connect "
        "(bind_id,bind_type,user_id,bind_time,bind_nickname,bind_icon,bind_gender,"
        "bind_vip,bind_level,bind_client_id,bind_country,bind_province,bind_city,"
        "bind_county,bind_openid,bind_unionid,bind_access_token,bind_expires_in,"
        "bind_refresh_token,bind_token_ttl,bind_active) "
        "VALUES (%s,1,%s,NOW(),'', '',1,0,0,'','','','','',%s,'','',0,'',0,1)",
        (MOBILE, uid, MOBILE),
    )
    c.commit()
    print("bind inserted")
else:
    cur.execute(
        "UPDATE account_user_bind_connect SET user_id=%s,bind_active=1,bind_openid=%s "
        "WHERE bind_id=%s",
        (uid, MOBILE, MOBILE),
    )
    c.commit()

# ensure community map 1001 on channel 1001
cur.execute(
    "SELECT id FROM shop_property_community_map WHERE channel_id=%s AND property_tenant_id=%s "
    "AND property_community_id=%s",
    (CHANNEL_ID, TENANT, COMM),
)
if not cur.fetchone():
    cur.execute(
        "INSERT INTO shop_property_community_map"
        "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
        "mapping_status,property_status,created_at,updated_at)"
        " VALUES (%s,%s,%s,'联调小区1001',1,'MAPPED','ACTIVE',NOW(),NOW())",
        (CHANNEL_ID, TENANT, COMM),
    )
    c.commit()
    print("community map inserted")
else:
    print("community map ok")

# also mirror for property_dev_client channel=1 (simulator)
cur.execute(
    "SELECT id FROM shop_property_community_map WHERE channel_id=1 AND property_tenant_id=%s "
    "AND property_community_id=%s",
    (TENANT, COMM),
)
if not cur.fetchone():
    cur.execute(
        "INSERT INTO shop_property_community_map"
        "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
        "mapping_status,property_status,created_at,updated_at)"
        " VALUES (1,%s,%s,'联调小区1001',1,'MAPPED','ACTIVE',NOW(),NOW())",
        (TENANT, COMM),
    )
    c.commit()

cur.execute(
    "SELECT user_id,user_account,user_state,channel_id FROM account_user_base WHERE user_id=%s",
    (uid,),
)
print("base", cur.fetchone())
out = {
    "mobile": MOBILE,
    "user_id": uid,
    "channel_id": CHANNEL_ID,
    "channel_code": "10001",
    "comm_id": 1001,
    "tenant": TENANT,
}
path = r"q:\work\wenxin\code\docs\ops\property-simulator\_bind_user_15233115568.json"
with open(path, "w", encoding="utf-8") as f:
    json.dump(out, f, ensure_ascii=False, indent=2)
print("wrote", path, out)
c.close()
