# -*- coding: utf-8 -*-
"""对齐 15233115568：state/bind + 清 mall-dev 用户缓存后再 silentJump。"""
from __future__ import print_function
import os
import socket
import urllib.parse
import urllib.request

import paramiko
import pymysql

MOBILE = "15233115568"
UID = 10714
REDIS_HOST = "47.94.34.162"
REDIS_PASS = "20030615z"


def redis_raw(db, command_line):
    """Send one inline command; return raw reply bytes."""
    s = socket.create_connection((REDIS_HOST, 6379), timeout=8)
    try:
        s.sendall(("AUTH %s\r\n" % REDIS_PASS).encode("utf-8"))
        s.recv(4096)
        s.sendall(("SELECT %d\r\n" % db).encode("utf-8"))
        s.recv(4096)
        s.sendall((command_line + "\r\n").encode("utf-8"))
        s.settimeout(3.0)
        buf = b""
        while True:
            try:
                chunk = s.recv(65536)
                if not chunk:
                    break
                buf += chunk
                if len(chunk) < 65536:
                    break
            except socket.timeout:
                break
        return buf
    finally:
        s.close()


def redis_clear_user():
    patterns = ["*10714*", "*15233115568*"]
    for db in (0, 1):
        for pat in patterns:
            raw = redis_raw(db, "KEYS %s" % pat)
            text = raw.decode("utf-8", "replace")
            print("KEYS db%s %s =>" % (db, pat), text[:300].replace("\r", "\\r"))
            # parse RESP array of bulk strings roughly
            keys = []
            lines = text.split("\r\n")
            i = 0
            while i < len(lines):
                line = lines[i]
                if line.startswith("$") and i + 1 < len(lines):
                    keys.append(lines[i + 1])
                    i += 2
                    continue
                i += 1
            for k in keys:
                if not k or k.startswith("*") or k.startswith("$"):
                    continue
                r = redis_raw(db, "DEL %s" % k)
                print("DEL db%s" % db, k, r[:40])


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
    "UPDATE account_user_base SET user_account=%s,user_password='',user_state=1,"
    "user_token=%s,user_key=%s WHERE user_id=%s",
    (MOBILE, "e2e_tok_" + MOBILE, "e2e_key_" + MOBILE, UID),
)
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
        (MOBILE, UID, MOBILE),
    )
    print("bind inserted")
else:
    cur.execute(
        "UPDATE account_user_bind_connect SET user_id=%s,bind_active=1,bind_openid=%s "
        "WHERE bind_id=%s",
        (UID, MOBILE, MOBILE),
    )
    print("bind updated")
c.commit()
cur.execute(
    "SELECT user_id,user_account,user_state FROM account_user_base WHERE user_id=%s",
    (UID,),
)
print("base", cur.fetchall())
cur.execute(
    "SELECT bind_id,user_id,bind_active FROM account_user_bind_connect WHERE bind_id=%s",
    (MOBILE,),
)
print("bind", cur.fetchall())
c.close()

print("clear redis...")
try:
    redis_clear_user()
except Exception as e:
    print("redis_clear fail", e)

# file cache on mall-dev
cli = paramiko.SSHClient()
cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
cli.connect(
    os.environ.get("OPS_SSH_HOST", "154.9.226.169"),
    username=os.environ.get("OPS_SSH_USER", "root"),
    password=os.environ.get("OPS_SSH_PASS", "MeR93Q54"),
    timeout=30, allow_agent=False, look_for_keys=False,
)
stdin, stdout, stderr = cli.exec_command(
    "rm -rf /home/wwwroot/mall-dev/shop/data/cache/* "
    "/home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null; echo CACHE_CLEARED",
    timeout=30,
)
print(stdout.read().decode("utf-8", "replace").strip())
cli.close()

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
