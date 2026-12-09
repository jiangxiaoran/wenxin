# -*- coding: utf-8 -*-
import os
import pymysql
import paramiko

# local wfwx
c = pymysql.connect(
    host="127.0.0.1", port=3307, user="wfwx",
    password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
)
cur = c.cursor()
cur.execute("SELECT * FROM account_number_seq")
print("wfwx account_number_seq", cur.fetchall())
cur.execute("SHOW DATABASES")
print("dbs", [r[0] for r in cur.fetchall()])
c.close()

# mall-dev db.ini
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
echo '=== shop db.ini ==='
grep -n "host\|port\|database\|account\|user\|password" /home/wwwroot/mall-dev/shop/configs/db.ini.php | head -80
echo '=== account db.ini ==='
grep -n "host\|port\|database\|user\|password" /home/wwwroot/mall-dev/account/configs/db.ini.php 2>/dev/null | head -80
echo '=== seq via mysql on server (through tunnel 3307) ==='
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' -e "SHOW DATABASES; SELECT * FROM wfwx.account_number_seq; SELECT MAX(user_id) FROM wfwx.account_user_base;"
"""
stdin, stdout, stderr = cli.exec_command(cmd, timeout=40)
print(stdout.read().decode("utf-8", "replace"))
print(stderr.read().decode("utf-8", "replace")[-500:])
cli.close()
