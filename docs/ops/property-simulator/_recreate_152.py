# -*- coding: utf-8 -*-
"""彻底重建 15233115568（新 user_id），避开旧缓存；再清 redis 定点 key。"""
from __future__ import print_function
import os
import socket
import time
import urllib.parse
import urllib.request

import paramiko
import pymysql

MOBILE = "15233115568"
REDIS_HOST = "47.94.34.162"
REDIS_PASS = "20030615z"

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()

# collect old ids
cur.execute(
    "SELECT user_id FROM account_user_info WHERE user_mobile=%s", (MOBILE,)
)
old_ids = [int(r[0]) for r in cur.fetchall()]
cur.execute(
    "SELECT user_id FROM account_user_base WHERE user_account=%s", (MOBILE,)
)
old_ids += [int(r[0]) for r in cur.fetchall()]
old_ids = sorted(set(old_ids))
print("old_ids", old_ids)

for uid in old_ids:
    for sql in [
        "DELETE FROM account_user_bind_connect WHERE user_id=%s OR bind_id=%s",
        "DELETE FROM account_user_info WHERE user_id=%s",
        "DELETE FROM account_user_base WHERE user_id=%s",
        "DELETE FROM pay_user_resource WHERE user_id=%s",
        "DELETE FROM shop_channel_user_map WHERE mall_user_id=%s",
    ]:
        try:
            if sql.count("%s") == 2:
                cur.execute(sql, (uid, MOBILE))
            else:
                cur.execute(sql, (uid,))
        except Exception as e:
            print("skip", sql, e)
c.commit()

# create fresh with state=1 from the start
cur.execute(
    "INSERT INTO account_user_base (user_account,user_password,user_token,user_key,user_salt,user_state)"
    " VALUES (%s,'',%s,%s,%s,1)",
    (MOBILE, "e2e_tok_" + MOBILE, "e2e_key_" + MOBILE, "salt" + MOBILE[-4:]),
)
uid = int(cur.lastrowid)
cur.execute(
    "INSERT INTO account_user_info (user_id,user_mobile) VALUES (%s,%s)",
    (uid, MOBILE),
)
cur.execute(
    "INSERT INTO account_user_bind_connect "
    "(bind_id,bind_type,user_id,bind_time,bind_nickname,bind_icon,bind_gender,"
    "bind_vip,bind_level,bind_client_id,bind_country,bind_province,bind_city,"
    "bind_county,bind_openid,bind_unionid,bind_access_token,bind_expires_in,"
    "bind_refresh_token,bind_token_ttl,bind_active) "
    "VALUES (%s,1,%s,NOW(),'', '',1,0,0,'','','','','',%s,'','',0,'',0,1)",
    (MOBILE, uid, MOBILE),
)
# points row
try:
    cur.execute(
        "INSERT INTO pay_user_resource (user_id,user_money,user_recharge_card,user_points,"
        "user_points_frozen,user_money_frozen,user_recharge_card_frozen) "
        "VALUES (%s,0,0,0,0,0,0)",
        (uid,),
    )
except Exception as e:
    print("pay_user_resource", e)
c.commit()
print("new_uid", uid)
cur.execute(
    "SELECT user_id,user_account,user_state FROM account_user_base WHERE user_id=%s",
    (uid,),
)
print("base", cur.fetchall())
c.close()

# write bind json
import json
path = r"q:\work\wenxin\code\docs\ops\property-simulator\_bind_user_15233115568.json"
with open(path, "w", encoding="utf-8") as f:
    json.dump({
        "mobile": MOBILE,
        "user_id": uid,
        "channel_id": 1001,
        "channel_code": "10001",
        "comm_id": 1001,
        "tenant": "tenant_001",
    }, f, ensure_ascii=False, indent=2)
print("wrote", path)

# clear redis: only GET/DEL known patterns via SSH redis-cli if available, else raw GET common keys
cli = paramiko.SSHClient()
cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
cli.connect(
    "154.9.226.169", username="root",
    password=os.environ.get("OPS_SSH_PASS", "MeR93Q54"),
    timeout=30, allow_agent=False, look_for_keys=False,
)
# try redis-cli against remote redis
cmd = (
    "rm -rf /home/wwwroot/mall-dev/shop/data/cache/* "
    "/home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null; "
    "python - <<'PY'\n"
    "import socket\n"
    "HOST='47.94.34.162'; PASS='20030615z'\n"
    "old=%r; mobile=%r; uid=%s\n"
    "def once(db, cmdline):\n"
    "  s=socket.create_connection((HOST,6379),timeout=5)\n"
    "  s.sendall(('AUTH %%s\\r\\n'%%PASS).encode()); s.recv(1024)\n"
    "  s.sendall(('SELECT %%d\\r\\n'%%db).encode()); s.recv(1024)\n"
    "  s.sendall((cmdline+'\\r\\n').encode()); s.settimeout(2)\n"
    "  try:\n"
    "    return s.recv(65536)\n"
    "  except Exception as e:\n"
    "    return str(e).encode()\n"
    "  finally:\n"
    "    s.close()\n"
    "candidates=[]\n"
    "for oid in old+[uid]:\n"
    "  candidates += [\n"
    "    'User_BaseModel|getOne|%%s'%%oid,\n"
    "    'c|User_Base|%%s'%%oid,\n"
    "    'user_base:%%s'%%oid,\n"
    "    'User_Base:%%s'%%oid,\n"
    "  ]\n"
    "candidates += ['User_BaseModel|getByAccount|%%s'%%mobile, 'c|User_Base|account|%%s'%%mobile]\n"
    "for db in (0,1):\n"
    "  for k in candidates:\n"
    "    r=once(db,'DEL %%s'%%k)\n"
    "    if r and not r.startswith(b':0'):\n"
    "      print('db',db,'DEL',k,r[:40])\n"
    "print('done')\n"
    "PY\n"
    "echo CACHE_CLEARED\n"
) % (old_ids, MOBILE, uid)
stdin, stdout, stderr = cli.exec_command(cmd, timeout=60)
print(stdout.read().decode("utf-8", "replace"))
err = stderr.read().decode("utf-8", "replace")
if err.strip():
    print("STDERR", err[:500])
cli.close()

time.sleep(1)
qs = urllib.parse.urlencode({
    "ctl": "Property_Entry",
    "met": "silentJump",
    "typ": "json",
    "channel_code": "10001",
    "mobile": MOBILE,
    "comm_id": "1001",
})
url = "http://154.9.226.169:8088/index.php?" + qs
print("GET", url)
try:
    with urllib.request.urlopen(url, timeout=45) as r:
        print("HTTP", r.status)
        print(r.read().decode("utf-8", "replace")[:2500])
except Exception as e:
    raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
    print("ERR", getattr(e, "code", None), raw[:2500])
