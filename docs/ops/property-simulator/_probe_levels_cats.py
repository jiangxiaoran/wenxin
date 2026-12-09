# -*- coding: utf-8 -*-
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
for t in (
    "account_base_user_level",
    "shop_base_user_level",
    "base_user_level",
    "ucenter_base_user_level",
):
    try:
        cur.execute("SELECT user_level_id,user_level_name FROM %s ORDER BY user_level_id" % t)
        print(t, cur.fetchall())
    except Exception as e:
        print(t, "skip", e)

cur.execute(
    "SELECT channel_id,channel_code,channel_name,user_level_id "
    "FROM shop_external_channel WHERE is_delete=0 ORDER BY channel_id"
)
print("channels", cur.fetchall())
cur.execute(
    "SELECT access_user_level_id, COUNT(*) cnt FROM shop_product_index "
    "GROUP BY access_user_level_id ORDER BY cnt DESC LIMIT 15"
)
print("product by access", cur.fetchall())
cur.execute(
    "SELECT TABLE_NAME FROM information_schema.TABLES "
    "WHERE TABLE_SCHEMA='wfwx' AND TABLE_NAME LIKE '%user_level%'"
)
print("level tables", cur.fetchall())
c.close()
