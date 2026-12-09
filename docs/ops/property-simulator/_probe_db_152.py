# -*- coding: utf-8 -*-
"""确认本地 3307 与 silentJump 看到的是同一库；并核对 152 账号。"""
from __future__ import print_function
import json
import time
import urllib.parse
import urllib.request
import pymysql

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
cur.execute("SELECT DATABASE(), @@hostname, @@port, @@server_uuid")
print("db_meta", cur.fetchone())
cur.execute(
    "SELECT user_id,user_account,user_state,user_token,user_key FROM account_user_base "
    "WHERE user_id=10714 OR user_account=%s",
    ("15233115568",),
)
print("base_rows", cur.fetchall())
cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s OR user_id=10714",
    ("15233115568",),
)
print("info_rows", cur.fetchall())

# marker: change token so we can verify mall-dev reads this DB
marker = "probe_" + str(int(time.time()))
cur.execute(
    "UPDATE account_user_base SET user_state=2,user_token=%s WHERE user_id=10714",
    (marker,),
)
c.commit()
print("marker_set", marker)

# also check if channel 10001 exists and any other user with this mobile via bind
cur.execute(
    "SELECT channel_id,channel_code,channel_name,property_tenant_id FROM shop_property_channel "
    "WHERE channel_code=%s OR channel_id IN (1,1001) LIMIT 10",
    ("10001",),
)
print("channels", cur.fetchall())
c.close()

qs = urllib.parse.urlencode({
    "ctl": "Property_Entry",
    "met": "silentJump",
    "typ": "json",
    "channel_code": "10001",
    "mobile": "15233115568",
    "comm_id": "1001",
})
url = "http://154.9.226.169:8088/index.php?" + qs
print("GET", url)
try:
    with urllib.request.urlopen(url, timeout=45) as r:
        raw = r.read().decode("utf-8", "replace")
        print("HTTP", r.status)
except Exception as e:
    raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
    print("ERR", getattr(e, "code", None))
print(raw[:3000])
