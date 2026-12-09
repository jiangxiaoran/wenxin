# -*- coding: utf-8 -*-
"""修复 account_number_seq.user_id，再为 15099972019 做 silentJump。"""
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

# find seq table
cur.execute("SHOW TABLES LIKE '%number_seq%'")
print("seq tables", cur.fetchall())
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("seq before", cur.fetchall())

cur.execute("SELECT MAX(user_id) FROM account_user_base")
max_uid = int(cur.fetchone()[0] or 0)
print("max_uid", max_uid)

# set sequence to max so next createNextSeq (+1) yields max+1
cur.execute(
    "INSERT INTO account_number_seq (prefix, number) VALUES ('user_id', %s) "
    "ON DUPLICATE KEY UPDATE number=%s",
    (max_uid, max_uid),
)
c.commit()
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("seq after", cur.fetchall())
c.close()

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
    print(raw[:1200])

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
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("seq now", cur.fetchall())
cur.execute(
    "SELECT bind_id,user_id,bind_active FROM account_user_bind_connect WHERE bind_id=%s",
    (MOBILE,),
)
print("bind", cur.fetchall())

# channel level vs product
cur.execute(
    "SELECT channel_id,channel_code,user_level_id FROM shop_external_channel WHERE channel_id=1001"
)
print("channel", cur.fetchall())
cur.execute(
    "SELECT access_user_level_id, COUNT(*) cnt FROM shop_product_index "
    "GROUP BY access_user_level_id ORDER BY cnt DESC LIMIT 10"
)
print("product level dist", cur.fetchall())
c.close()
