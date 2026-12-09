# -*- coding: utf-8 -*-
from __future__ import print_function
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

# all candidates for this mobile
for sql, args in [
    ("SELECT user_id,user_account,user_state,user_token FROM account_user_base WHERE user_account=%s", ("15233115568",)),
    ("SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s", ("15233115568",)),
]:
    cur.execute(sql, args)
    print(sql.split()[1], cur.fetchall())

# bind_connect
cur.execute("SHOW TABLES LIKE '%bind%'")
print("bind_tables", [r[0] for r in cur.fetchall()])
for t in ["account_user_bind_connect", "user_bind_connect", "ucenter_user_bind_connect"]:
    try:
        cur.execute(
            "SELECT * FROM %s WHERE bind_id=%%s OR bind_id LIKE %%s LIMIT 5" % t,
            ("15233115568", "%15233115568%"),
        )
        print(t, cur.fetchall())
    except Exception as e:
        print(t, "skip", e)

# channel table name
cur.execute("SHOW TABLES LIKE '%channel%'")
print("channel_tables", [r[0] for r in cur.fetchall()][:20])
cur.execute("SHOW TABLES LIKE '%external%'")
print("external", [r[0] for r in cur.fetchall()][:20])

# verify marker still there (mall may have rewritten?)
cur.execute("SELECT user_id,user_state,user_token FROM account_user_base WHERE user_id=10714")
print("marker_now", cur.fetchall())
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
try:
    with urllib.request.urlopen(url, timeout=45) as r:
        raw = r.read().decode("utf-8", "replace")
        print("HTTP", r.status)
except Exception as e:
    raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
    print("ERR", getattr(e, "code", None))
print(raw[:2500])

# after call, check if token changed (proves mall hit this DB)
c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
cur.execute("SELECT user_id,user_state,user_token,user_key FROM account_user_base WHERE user_id=10714")
print("after_jump", cur.fetchall())
c.close()
