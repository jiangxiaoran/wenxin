# -*- coding: utf-8 -*-
from __future__ import print_function
import hashlib
import os
import socket
import time
import urllib.parse
import urllib.request

import paramiko
import pymysql

MOBILE = "15099972019"
SECRET = "wy10001xzy"


def redis_del_number_seq():
    host, password = "47.94.34.162", "20030615z"
    for db in (0, 1):
        s = socket.create_connection((host, 6379), timeout=5)
        try:
            s.sendall(("AUTH %s\r\n" % password).encode())
            s.recv(256)
            s.sendall(("SELECT %d\r\n" % db).encode())
            s.recv(256)
            s.sendall(b"KEYS *number_seq*\r\n")
            s.settimeout(2)
            buf = b""
            try:
                while True:
                    chunk = s.recv(65536)
                    if not chunk:
                        break
                    buf += chunk
                    if len(chunk) < 65536:
                        break
            except socket.timeout:
                pass
            text = buf.decode("utf-8", "replace")
            print("redis db", db, "keys raw", text[:300].replace("\r", "\\r"))
            # delete common patterns
            for k in (
                "number_seq",
                "c|number_seq|user_id",
                "Number_SeqModel|get|user_id",
                "account_number_seq|user_id",
            ):
                s.sendall(("DEL %s\r\n" % k).encode())
                print("DEL", db, k, s.recv(128)[:40])
        finally:
            s.close()


c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
cur.execute("SELECT MAX(user_id) FROM account_user_base")
max_uid = int(cur.fetchone()[0] or 0)
# leave headroom; createNextSeq does +1
cur.execute(
    "INSERT INTO account_number_seq(prefix,number) VALUES('user_id',%s) "
    "ON DUPLICATE KEY UPDATE number=%s",
    (max_uid + 100, max_uid + 100),
)
c.commit()
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("seq set", cur.fetchall(), "max_uid", max_uid)
c.close()

try:
    redis_del_number_seq()
except Exception as e:
    print("redis", e)

# clear mall-dev file cache
cli = paramiko.SSHClient()
cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
cli.connect(
    "154.9.226.169",
    username="root",
    password=os.environ.get("OPS_SSH_PASS", "MeR93Q54"),
    timeout=30,
    allow_agent=False,
    look_for_keys=False,
)
stdin, stdout, stderr = cli.exec_command(
    "rm -rf /home/wwwroot/mall-dev/shop/data/cache/* "
    "/home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null; "
    "echo CLEARED; "
    "tail -n 5 /home/wwwroot/mall-dev/shop/data/logs/db_error_2026-11-08.log"
)
print(stdout.read().decode("utf-8", "replace"))
cli.close()

ts = str(int(time.time()))
params = {
    "ctl": "Property_Entry",
    "met": "silentJump",
    "typ": "json",
    "channel_code": "10001",
    "mobile": MOBILE,
    "timestamp": ts,
}
plain = "channel_code=10001&mobile=%s&timestamp=%s%s" % (MOBILE, ts, SECRET)
params["sign"] = hashlib.md5(plain.encode("utf-8")).hexdigest()
url = "http://154.9.226.169:8088/index.php?" + urllib.parse.urlencode(params)
print("URL", url)
with urllib.request.urlopen(url, timeout=60) as r:
    print(r.read().decode("utf-8", "replace")[:1500])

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
    "SELECT user_id,user_account,user_state,channel_id,user_level_id FROM account_user_base "
    "WHERE user_account=%s",
    (MOBILE,),
)
print("base", cur.fetchall())
cur.execute("SELECT * FROM account_number_seq WHERE prefix='user_id'")
print("seq", cur.fetchall())
c.close()

cli = paramiko.SSHClient()
cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
cli.connect(
    "154.9.226.169",
    username="root",
    password=os.environ.get("OPS_SSH_PASS", "MeR93Q54"),
    timeout=30,
    allow_agent=False,
    look_for_keys=False,
)
stdin, stdout, stderr = cli.exec_command(
    "tail -n 10 /home/wwwroot/mall-dev/shop/data/logs/db_error_2026-11-08.log"
)
print("errors", stdout.read().decode("utf-8", "replace"))
cli.close()
