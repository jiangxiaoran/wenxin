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
cur.execute(
    "UPDATE account_user_base SET user_state=2 WHERE user_id=10714 OR user_account=%s",
    ("15233115568",),
)
c.commit()
cur.execute(
    "SELECT user_id,user_account,user_state FROM account_user_base WHERE user_id=10714"
)
print("after", cur.fetchall())
c.close()
