# -*- coding: utf-8 -*-
from pathlib import Path
import json
import time

import paramiko
import requests

BASE = "http://60.205.148.114"
SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")


def load():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            d[k.strip()] = v.strip()
    return d


def main():
    sec = load()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    sql = (
        "SELECT id,order_no,order_status,fulfillment_status,technician_id,pay_status "
        "FROM svc_order WHERE id=4\\G "
        "SELECT id,status FROM svc_fulfillment WHERE order_id=4\\G "
        "SELECT id,technician_id,action,created_at FROM svc_dispatch_log WHERE order_id=4 ORDER BY id\\G"
    )
    cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (
        sec["TEST_SERVER_MYSQL_USER"],
        esc,
        sec["TEST_SERVER_MYSQL_DB"],
        sql,
    )
    _, o, e = ssh.exec_command(cmd, timeout=30)
    print("=== DB ===")
    print(o.read().decode())
    if e.read().decode().strip():
        print("ERR", e.read().decode()[:300])

    # login
    s = requests.Session()
    login = s.post(
        BASE + "/account.php?ctl=Login&met=doLogin&typ=json",
        data={"user_account": "svctech", "user_password": "svcTech123456"},
        timeout=30,
    )
    lj = login.json()
    data = lj.get("data") or {}
    user = data.get("user") or data
    uid = user.get("user_id") or data.get("user_id")
    key = user.get("key") or data.get("key")
    print("=== LOGIN", lj.get("status"), lj.get("msg"), "uid", uid)

    for met in ("detail", "accept"):
        auth = {"ctl": "Service_Tech", "met": met, "typ": "json", "order_id": "4", "perm_id": uid, "perm_key": key}
        t0 = time.time()
        try:
            if met == "detail":
                r = s.get(BASE + "/index.php", params=auth, timeout=60)
            else:
                r = s.post(BASE + "/index.php", data=auth, timeout=60)
            dt = time.time() - t0
            print("===", met, "dt", round(dt, 3), "http", r.status_code, r.text[:500])
        except Exception as ex:
            print("===", met, "FAIL", time.time() - t0, ex)

    # local curl on server (bypass CDN/proxy)
    curl = (
        "time curl -sS -m 25 -w '\\nHTTP_CODE:%{http_code} TIME:%{time_total}\\n' "
        "-X POST 'http://127.0.0.1/index.php?ctl=Service_Tech&met=accept&typ=json' "
        "-d 'order_id=4&perm_id=%s&perm_key=%s' 2>&1 | tail -c 800"
    ) % (uid, key)
    _, o, e = ssh.exec_command(curl, timeout=35)
    print("=== LOCAL CURL ===")
    print(o.read().decode())
    print(e.read().decode())

    # php-fpm error log tail
    _, o, _ = ssh.exec_command(
        "tail -30 /opt/remi/php56/root/var/log/php-fpm/www-error.log 2>/dev/null; "
        "tail -30 /var/log/nginx/error.log 2>/dev/null",
        timeout=20,
    )
    print("=== LOGS ===")
    print(o.read().decode()[-2500:])
    ssh.close()


if __name__ == "__main__":
    main()