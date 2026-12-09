# -*- coding: utf-8 -*-
"""清理 15099972019 手工开户数据，便于物业真机重新 silentJump 注册。"""
from __future__ import print_function
import pymysql

MOBILE = "15099972019"

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

uids = set()
cur.execute(
    "SELECT user_id FROM account_user_info WHERE user_mobile=%s", (MOBILE,)
)
uids.update(int(r[0]) for r in cur.fetchall())
cur.execute(
    "SELECT user_id FROM account_user_base WHERE user_account=%s", (MOBILE,)
)
uids.update(int(r[0]) for r in cur.fetchall())
cur.execute(
    "SELECT user_id FROM account_user_bind_connect WHERE bind_id=%s", (MOBILE,)
)
uids.update(int(r[0]) for r in cur.fetchall() if r[0])
print("uids", sorted(uids))

# maps by mobile mask / member if any
for uid in list(uids):
    tables = [
        ("shop_channel_user_map", "mall_user_id=%s", (uid,)),
        ("shop_property_member_community", "mall_user_id=%s", (uid,)),
        ("pay_user_resource", "user_id=%s", (uid,)),
        ("pay_points_history", "user_id=%s", (uid,)),
        ("account_user_bind_connect", "user_id=%s", (uid,)),
        ("account_user_info", "user_id=%s", (uid,)),
        ("account_user_base", "user_id=%s", (uid,)),
    ]
    for t, where, args in tables:
        try:
            # member_community may not have mall_user_id
            sql = "DELETE FROM %s WHERE %s" % (t, where)
            cur.execute(sql, args)
            print("del", t, where, "rows", cur.rowcount)
        except Exception as e:
            print("skip", t, e)

cur.execute("DELETE FROM account_user_bind_connect WHERE bind_id=%s", (MOBILE,))
print("del bind by mobile", cur.rowcount)
cur.execute(
    "DELETE FROM shop_channel_user_map WHERE mobile_mask LIKE %s",
    ("%%%s%%" % MOBILE[-4:],),
)
print("del map by mask", cur.rowcount)

# keep seq healthy for re-register
cur.execute("SELECT MAX(user_id) FROM account_user_base")
max_uid = int(cur.fetchone()[0] or 0)
safe = max(max_uid + 100, 50100)
for t in ("account_number_seq", "shop_number_seq"):
    try:
        cur.execute(
            "INSERT INTO {0} (prefix, number) VALUES ('user_id', %s) "
            "ON DUPLICATE KEY UPDATE number=%s".format(t),
            (safe, safe),
        )
        print(t, "user_id seq ->", safe)
    except Exception as e:
        print(t, e)

c.commit()

# verify gone
cur.execute(
    "SELECT user_id,user_account FROM account_user_base WHERE user_account=%s",
    (MOBILE,),
)
print("base after", cur.fetchall())
cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s",
    (MOBILE,),
)
print("info after", cur.fetchall())
cur.execute(
    "SELECT bind_id,user_id FROM account_user_bind_connect WHERE bind_id=%s",
    (MOBILE,),
)
print("bind after", cur.fetchall())
cur.execute("SELECT * FROM shop_number_seq WHERE prefix='user_id'")
print("shop seq", cur.fetchall())
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("account seq", cur.fetchall())
c.close()
print("DONE cleanup", MOBILE)
