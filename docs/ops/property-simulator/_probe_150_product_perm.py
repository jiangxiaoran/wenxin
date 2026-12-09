# -*- coding: utf-8 -*-
"""分析 15099972019 无权限看商品：试 silentJump + 查商品等级门槛。"""
from __future__ import print_function
import hashlib
import json
import time
import urllib.parse
import urllib.request
import pymysql

MOBILE = "15099972019"
SECRET = "wy10001xzy"


def silent_jump(with_sign=True):
    params = {
        "ctl": "Property_Entry",
        "met": "silentJump",
        "typ": "json",
        "channel_code": "10001",
        "mobile": MOBILE,
    }
    if with_sign:
        ts = str(int(time.time()))
        sign_params = {
            "channel_code": "10001",
            "mobile": MOBILE,
            "timestamp": ts,
        }
        plain = "&".join(k + "=" + sign_params[k] for k in sorted(sign_params)) + SECRET
        params["timestamp"] = ts
        params["sign"] = hashlib.md5(plain.encode("utf-8")).hexdigest()
    url = "http://154.9.226.169:8088/index.php?" + urllib.parse.urlencode(params)
    with urllib.request.urlopen(url, timeout=45) as r:
        raw = r.read().decode("utf-8", "replace")
        return r.status, raw, url


st, raw, url = silent_jump(True)
print("URL", url)
print("HTTP", st)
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
print("base after jump", cur.fetchall())
cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s", (MOBILE,)
)
print("info after jump", cur.fetchall())

# sample products with access_user_level_id
try:
    cur.execute(
        "SHOW COLUMNS FROM shop_product_base LIKE '%access%'"
    )
    print("access cols product_base", cur.fetchall())
except Exception as e:
    print(e)
for t in ("shop_product_base", "shop_product_item", "product_base", "product_item"):
    try:
        cur.execute("SHOW COLUMNS FROM %s" % t)
        cols = [r[0] for r in cur.fetchall()]
        if any("access" in x or "level" in x for x in cols):
            print(t, [x for x in cols if "access" in x or "level" in x])
    except Exception:
        pass

# find field usage
cur.execute(
    "SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS "
    "WHERE TABLE_SCHEMA='wfwx' AND COLUMN_NAME LIKE '%access_user_level%'"
)
print("schema access_user_level", cur.fetchall())

c.close()
