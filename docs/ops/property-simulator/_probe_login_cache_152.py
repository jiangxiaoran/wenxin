# -*- coding: utf-8 -*-
"""比对 138 / 152 账号状态，清可能缓存，再 silentJump。"""
from __future__ import print_function
import urllib.parse
import urllib.request
import pymysql

try:
    import redis
except ImportError:
    redis = None

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

for m in ("13800000001", "15233115568"):
    cur.execute(
        "SELECT b.user_id,b.user_account,b.user_state,b.user_token FROM account_user_base b "
        "LEFT JOIN account_user_info i ON i.user_id=b.user_id "
        "WHERE b.user_account=%s OR i.user_mobile=%s",
        (m, m),
    )
    print("user", m, cur.fetchall())
    cur.execute(
        "SELECT bind_id,user_id,bind_type,bind_active FROM account_user_bind_connect WHERE bind_id=%s",
        (m,),
    )
    print("bind", m, cur.fetchall())

# channel 10001
cur.execute(
    "SELECT channel_id,channel_code,channel_name,channel_enable,property_tenant_id "
    "FROM shop_external_channel WHERE channel_code=%s OR channel_id IN (1,1001)",
    ("10001",),
)
print("channels", cur.fetchall())
c.close()

if redis:
    for port in (6379, 6380):
        try:
            r = redis.Redis(host="127.0.0.1", port=port, decode_responses=True)
            r.ping()
            keys = []
            for pat in ("*15233115568*", "*10714*", "User_Base*", "*user*10714*"):
                keys.extend(list(r.scan_iter(match=pat, count=100))[:20])
            print("redis", port, "sample_keys", keys[:30], "dbsize", r.dbsize())
            # flush user-ish keys carefully
            for k in list(r.scan_iter(match="*10714*", count=200)):
                r.delete(k)
                print("del", port, k)
            for k in list(r.scan_iter(match="*15233115568*", count=200)):
                r.delete(k)
                print("del", port, k)
        except Exception as e:
            print("redis", port, "fail", e)


def jump(mobile):
    qs = urllib.parse.urlencode({
        "ctl": "Property_Entry",
        "met": "silentJump",
        "typ": "json",
        "channel_code": "10001",
        "mobile": mobile,
        "comm_id": "1001",
    })
    url = "http://154.9.226.169:8088/index.php?" + qs
    try:
        with urllib.request.urlopen(url, timeout=45) as resp:
            raw = resp.read().decode("utf-8", "replace")
            code = resp.status
    except Exception as e:
        raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
        code = getattr(e, "code", 0)
    print("JUMP", mobile, "HTTP", code, raw[:800])


jump("13800000001")
jump("15233115568")
