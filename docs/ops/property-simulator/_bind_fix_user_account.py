# -*- coding: utf-8 -*-
"""把联调业主的 user_account 改成手机号，便于 silentJump / wxmobileLogin。"""
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
for mobile in ("13800000001", "13800000002"):
    cur.execute(
        "SELECT i.user_id, b.user_account FROM account_user_info i "
        "LEFT JOIN account_user_base b ON b.user_id=i.user_id WHERE i.user_mobile=%s",
        (mobile,),
    )
    row = cur.fetchone()
    print("before", mobile, row)
    if not row:
        continue
    uid = int(row[0])
    cur.execute(
        "UPDATE account_user_base SET user_account=%s, user_password='' WHERE user_id=%s",
        (mobile, uid),
    )
    c.commit()
    cur.execute(
        "SELECT user_id,user_account FROM account_user_base WHERE user_id=%s",
        (uid,),
    )
    print("after", cur.fetchone())
c.close()
