# -*- coding: utf-8 -*-
"""修复 account_user_* 自增，并为 15099972019 重试 silentJump。"""
from __future__ import print_function
import hashlib
import time
import urllib.parse
import urllib.request
import pymysql

MOBILE = "15099972019"
SECRET = "wy10001xzy"

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()

for t in ("account_user_base", "account_user_info", "account_user_bind_connect"):
    try:
        cur.execute("SELECT MAX(user_id) FROM %s" % t.replace("bind_connect", "base"))
    except Exception:
        pass

cur.execute("SELECT MAX(user_id) FROM account_user_base")
max_base = cur.fetchone()[0] or 0
cur.execute("SELECT MAX(user_id) FROM account_user_info")
max_info = cur.fetchone()[0] or 0
print("max_base", max_base, "max_info", max_info)

cur.execute("SHOW TABLE STATUS LIKE 'account_user_base'")
st = cur.fetchone()
# Auto_increment is typically index 10
cur.execute(
    "SELECT AUTO_INCREMENT FROM information_schema.TABLES "
    "WHERE TABLE_SCHEMA='wfwx' AND TABLE_NAME='account_user_base'"
)
ai_base = cur.fetchone()[0]
cur.execute(
    "SELECT AUTO_INCREMENT FROM information_schema.TABLES "
    "WHERE TABLE_SCHEMA='wfwx' AND TABLE_NAME='account_user_info'"
)
ai_info = cur.fetchone()[0]
print("AI before base", ai_base, "info", ai_info)

nxt = max(int(max_base or 0), int(max_info or 0), int(ai_base or 0), int(ai_info or 0)) + 1
print("set AI to", nxt)
cur.execute("ALTER TABLE account_user_base AUTO_INCREMENT=%s" % nxt)
cur.execute("ALTER TABLE account_user_info AUTO_INCREMENT=%s" % nxt)
c.commit()

cur.execute(
    "SELECT AUTO_INCREMENT FROM information_schema.TABLES "
    "WHERE TABLE_SCHEMA='wfwx' AND TABLE_NAME='account_user_base'"
)
print("AI after base", cur.fetchone()[0])
c.close()

# retry silentJump
ts = str(int(time.time()))
params = {
    "ctl": "Property_Entry",
    "met": "silentJump",
    "typ": "json",
    "channel_code": "10001",
    "mobile": MOBILE,
    "timestamp": ts,
}
plain = "channel_code=10001&mobile=%s&timestamp=%s%s" % (MOBILE, ts, SECRET)
params["sign"] = hashlib.md5(plain.encode("utf-8")).hexdigest()
url = "http://154.9.226.169:8088/index.php?" + urllib.parse.urlencode(params)
print("URL", url)
with urllib.request.urlopen(url, timeout=60) as r:
    raw = r.read().decode("utf-8", "replace")
    print("HTTP", r.status)
    print(raw[:1000])

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
cur.execute(
    "SELECT user_id,user_account,user_state,channel_id,user_level_id FROM account_user_base "
    "WHERE user_account=%s",
    (MOBILE,),
)
print("base", cur.fetchall())
cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s", (MOBILE,)
)
print("info", cur.fetchall())

# product access levels sample
cur.execute(
    "SELECT product_id, access_user_level_id FROM shop_product_index "
    "WHERE access_user_level_id IS NOT NULL AND access_user_level_id<>'' "
    "ORDER BY product_id DESC LIMIT 15"
)
print("product access samples", cur.fetchall())
c.close()
