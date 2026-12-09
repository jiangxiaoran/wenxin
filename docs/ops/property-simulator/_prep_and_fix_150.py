# -*- coding: utf-8 -*-
"""1) 修 seq 2) 手工开户 15099972019 3) silentJump 登录+渠道等级。"""
from __future__ import print_function
import hashlib
import time
import urllib.parse
import urllib.request
import pymysql

MOBILE = "15099972019"
SECRET = "wy10001xzy"
CHANNEL_ID = 1001
LEVEL_ID = 2

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

for t in ("account_number_seq", "shop_number_seq"):
    try:
        cur.execute("SELECT * FROM %s WHERE prefix='user_id'" % t)
        print(t, "before", cur.fetchall())
        cur.execute(
            "INSERT INTO %s (prefix,number) VALUES ('user_id', 50000) "
            "ON DUPLICATE KEY UPDATE number=50000" % t
        )
        print(t, "set 50000")
    except Exception as e:
        print(t, e)

cur.execute("SELECT MAX(user_id) FROM account_user_base")
max_uid = int(cur.fetchone()[0] or 0)
uid = max(max_uid + 1, 20000)
print("new uid", uid)

cur.execute("SELECT user_id FROM account_user_base WHERE user_account=%s", (MOBILE,))
row = cur.fetchone()
if row:
    uid = int(row[0])
    print("exists", uid)
    cur.execute(
        "UPDATE account_user_base SET user_state=1, channel_id=%s, user_level_id=%s, "
        "user_password='', user_account=%s WHERE user_id=%s",
        (CHANNEL_ID, LEVEL_ID, MOBILE, uid),
    )
else:
    cur.execute(
        "INSERT INTO account_user_base "
        "(user_id,user_account,user_password,user_token,user_key,user_salt,user_state,"
        "channel_id,user_level_id) "
        "VALUES (%s,%s,'',%s,%s,%s,1,%s,%s)",
        (
            uid,
            MOBILE,
            "e2e_tok_" + MOBILE,
            "e2e_key_" + MOBILE,
            "salt" + MOBILE[-4:],
            CHANNEL_ID,
            LEVEL_ID,
        ),
    )
    cur.execute(
        "INSERT INTO account_user_info (user_id,user_mobile,user_level_id) VALUES (%s,%s,%s)",
        (uid, MOBILE, LEVEL_ID),
    )
    print("inserted base+info", uid)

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
    print("bind inserted")

# keep seq ahead of uid
cur.execute(
    "UPDATE account_number_seq SET number=%s WHERE prefix='user_id'",
    (uid + 100,),
)
try:
    cur.execute(
        "UPDATE shop_number_seq SET number=%s WHERE prefix='user_id'",
        (uid + 100,),
    )
except Exception:
    pass

c.commit()
cur.execute(
    "SELECT user_id,user_account,user_state,channel_id,user_level_id FROM account_user_base "
    "WHERE user_id=%s",
    (uid,),
)
print("base", cur.fetchall())
c.close()

# silentJump should now login existing user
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
    print(raw[:1500])

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
cur.execute(
    "SELECT user_id,user_account,user_state,channel_id,user_level_id FROM account_user_base "
    "WHERE user_account=%s",
    (MOBILE,),
)
print("after jump", cur.fetchall())
print(
    "NOTE: many products access_user_level_id=4; channel sets level=2. "
    "If still 无权限 after login, product等级门槛是 4。"
)
c.close()
