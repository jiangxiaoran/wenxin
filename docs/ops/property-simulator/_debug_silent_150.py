# -*- coding: utf-8 -*-
"""深挖 15099972019 silentJump 失败原因。"""
from __future__ import print_function
import hashlib
import os
import time
import urllib.parse
import urllib.request

import paramiko
import pymysql

MOBILE = "15099972019"
SECRET = "wy10001xzy"


def call():
    ts = str(int(time.time()))
    params = {
        "ctl": "Property_Entry",
        "met": "silentJump",
        "typ": "json",
        "channel_code": "10001",
        "mobile": MOBILE,
        "timestamp": ts,
    }
    plain = (
        "channel_code=10001&mobile=%s&timestamp=%s%s" % (MOBILE, ts, SECRET)
    )
    params["sign"] = hashlib.md5(plain.encode("utf-8")).hexdigest()
    url = "http://154.9.226.169:8088/index.php?" + urllib.parse.urlencode(params)
    print("GET", url)
    with urllib.request.urlopen(url, timeout=60) as r:
        print("HTTP", r.status)
        print(r.read().decode("utf-8", "replace")[:1500])


call()

c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
for sql, args in [
    ("SELECT user_id,user_account,user_state FROM account_user_base WHERE user_account=%s OR user_account LIKE %s",
     (MOBILE, "%" + MOBILE + "%")),
    ("SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s OR user_mobile LIKE %s",
     (MOBILE, "%" + MOBILE + "%")),
    ("SELECT bind_id,user_id,bind_type,bind_active FROM account_user_bind_connect WHERE bind_id=%s",
     (MOBILE,)),
]:
    cur.execute(sql, args)
    print(sql.split()[1], cur.fetchall())

# compare working mobile
cur.execute(
    "SELECT user_id,user_account,user_state,channel_id,user_level_id FROM account_user_base "
    "WHERE user_account='15233115568'"
)
print("working152", cur.fetchall())
c.close()

# mall-dev recent logs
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
cmd = r"""
set +e
d=$(date +%Y-%m-%d)
echo "=== grep mobile in today logs ==="
grep -R "15099972019\|静默登录\|Property_Entry\|silentJump" /home/wwwroot/mall-dev/shop/data/logs/ 2>/dev/null | tail -40
grep -R "15099972019\|静默登录\|Property_Entry\|silentJump" /home/wwwroot/mall-dev/account/data/logs/ 2>/dev/null | tail -40
ls -lt /home/wwwroot/mall-dev/shop/data/logs/ 2>/dev/null | head -15
ls -lt /home/wwwroot/mall-dev/account/data/logs/ 2>/dev/null | head -10
# php error
tail -n 80 /home/wwwroot/mall-dev/shop/data/logs/error_${d}.log 2>/dev/null
tail -n 80 /home/wwwroot/mall-dev/shop/data/logs/db_error_${d}.log 2>/dev/null
tail -n 80 /var/log/php_errors.log 2>/dev/null | tail -40
"""
stdin, stdout, stderr = cli.exec_command(cmd, timeout=60)
print(stdout.read().decode("utf-8", "replace")[-4000:])
print(stderr.read().decode("utf-8", "replace")[-1000:])
cli.close()
