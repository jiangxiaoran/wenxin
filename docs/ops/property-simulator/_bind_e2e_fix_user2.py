# -*- coding: utf-8 -*-
import json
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
mobile = "13800000002"
cur.execute("SELECT user_id FROM account_user_info WHERE user_mobile=%s", (mobile,))
row = cur.fetchone()
if row:
    print("already", row[0])
else:
    cur.execute(
        "SELECT user_id FROM account_user_base WHERE user_account=%s",
        ("e2e_" + mobile,),
    )
    b = cur.fetchone()
    if b:
        uid = int(b[0])
    else:
        cur.execute(
            "INSERT INTO account_user_base (user_account,user_password,user_token,user_key,user_salt,user_state)"
            " VALUES (%s,'',%s,%s,%s,0)",
            ("e2e_" + mobile, "e2e_tok_" + mobile, "e2e_key_" + mobile, "salt0002"),
        )
        uid = int(cur.lastrowid)
    cur.execute(
        "INSERT INTO account_user_info (user_id,user_mobile) VALUES (%s,%s)",
        (uid, mobile),
    )
    c.commit()
    print("linked", uid)

cur.execute(
    "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile IN (%s,%s)",
    ("13800000001", "13800000002"),
)
users = {r[1]: int(r[0]) for r in cur.fetchall()}
print(users)
out = r"q:\work\wenxin\code\docs\ops\property-simulator\_bind_e2e_local_users.json"
payload = {
    "tenant": "tenant_001",
    "channel_id": 1001,
    "channel_code": "10001",
    "comm_id": 1001,
    "users": users,
}
with open(out, "w", encoding="utf-8") as f:
    json.dump(payload, f, ensure_ascii=False, indent=2)
print("wrote", out)
c.close()
