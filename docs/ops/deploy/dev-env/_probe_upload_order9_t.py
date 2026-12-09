# -*- coding: utf-8 -*-
from __future__ import print_function
import io
import json
from pathlib import Path

import paramiko
import requests

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
BASE = "http://60.205.148.114"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            d[k.strip()] = v.strip()
    return d


def main():
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    sql = (
        "SELECT id,order_no,order_status,fulfillment_status,technician_id FROM svc_order WHERE id=9\\G;"
        "SELECT id,status,proof_images FROM svc_fulfillment WHERE order_id=9\\G;"
        "SELECT t.id,t.user_id,u.user_account FROM svc_technician t "
        "LEFT JOIN account_user_base u ON u.user_id=t.user_id WHERE t.id=(SELECT technician_id FROM svc_order WHERE id=9);"
    )
    cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
    _, o, e = ssh.exec_command(cmd, timeout=30)
    print("=== DB ===")
    print(o.read().decode())
    err = e.read().decode()
    if err.strip():
        print("ERR", err[:400])

    _, o, _ = ssh.exec_command(
        "ls -ld /home/wwwroot/default/shop/data/upload /home/wwwroot/default/shop/data/upload/media 2>&1; "
        "stat -c '%U:%G %a %n' /home/wwwroot/default/shop/data/upload 2>&1; "
        "php -r 'echo ini_get(\"upload_max_filesize\"),\" \",ini_get(\"post_max_size\"),\"\\n\";' 2>/dev/null || "
        "/opt/remi/php56/root/usr/bin/php -r 'echo ini_get(\"upload_max_filesize\"),\" \",ini_get(\"post_max_size\"),\"\\n\";'",
        timeout=30,
    )
    print("=== FS/PHP ===")
    print(o.read().decode())

    # login as svctech
    print("=== LOGIN ===")
    s = requests.Session()
    login = s.post(
        BASE + "/account.php?ctl=Login&met=doLogin&typ=json",
        data={"user_account": "svctech", "user_password": "svcTech123456"},
        timeout=30,
    )
    print("login http", login.status_code)
    try:
        lj = login.json()
    except Exception:
        print(login.text[:500])
        ssh.close()
        return
    print("login status", lj.get("status"), "msg", lj.get("msg"))
    data = lj.get("data") or {}
    user = data.get("user") or data
    # sometimes nested
    if "user_id" not in user and isinstance(data, dict):
        for k in ("user_info", "userInfo", "member"):
            if isinstance(data.get(k), dict) and data[k].get("user_id"):
                user = data[k]
                break
    uid = user.get("user_id") or data.get("user_id")
    key = user.get("key") or data.get("key") or user.get("perm_key")
    print("uid", uid, "key", (str(key)[:8] + "...") if key else None)
    print("keys", list(data.keys())[:20] if isinstance(data, dict) else type(data))

    if not uid or not key:
        # try account.php Login
        login2 = s.post(
            BASE + "/account.php?ctl=Login&met=login&typ=json",
            data={"user_account": "svctech", "user_password": "svcTech123456"},
            timeout=30,
        )
        print("account login", login2.status_code, login2.text[:400])
        try:
            lj2 = login2.json()
            data = lj2.get("data") or {}
            uid = data.get("user_id") or (data.get("user") or {}).get("user_id")
            key = data.get("key") or (data.get("user") or {}).get("key")
            print("uid2", uid, "key2", (str(key)[:8] + "...") if key else None)
        except Exception:
            pass

    if uid and key:
        detail = s.get(
            BASE + "/index.php",
            params={
                "ctl": "Service_Tech",
                "met": "detail",
                "typ": "json",
                "order_id": 9,
                "perm_id": uid,
                "perm_key": key,
            },
            timeout=30,
        )
        print("=== DETAIL ===")
        try:
            dj = detail.json()
            print("status", dj.get("status"), "msg", dj.get("msg"))
            od = (dj.get("data") or {}).get("order") or {}
            print(
                "order_status",
                od.get("order_status"),
                "fulfillment",
                od.get("fulfillment_status"),
                "tech_accepted",
                (dj.get("data") or {}).get("tech_accepted"),
            )
        except Exception:
            print(detail.text[:500])

        # tiny jpeg
        jpeg = (
            b"\xff\xd8\xff\xe0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00"
            b"\xff\xdb\x00C\x00\x08\x06\x06\x07\x06\x05\x08\x07\x07\x07\t\t"
            b"\x08\n\x0c\x14\r\x0c\x0b\x0b\x0c\x19\x12\x13\x0f\x14\x1d\x1a\x1f\x1e"
            b"\x1d\x1a\x1c\x1c $.\' \",#\x1c\x1c(7),01444\x1f\'9=82<.342"
            b"\xff\xc0\x00\x0b\x08\x00\x01\x00\x01\x01\x01\x11\x00"
            b"\xff\xc4\x00\x1f\x00\x00\x01\x05\x01\x01\x01\x01\x01\x01\x00\x00"
            b"\x00\x00\x00\x00\x00\x00\x01\x02\x03\x04\x05\x06\x07\x08\t\n\x0b"
            b"\xff\xda\x00\x08\x01\x01\x00\x00?\x00\xaa\xff\xd9"
        )
        files = {"upfile": ("proof.jpg", io.BytesIO(jpeg), "image/jpeg")}
        form = {"order_id": "9", "perm_id": str(uid), "perm_key": str(key)}
        up = s.post(
            BASE + "/index.php?ctl=Service_Tech&met=uploadProof&typ=json",
            data=form,
            files=files,
            timeout=60,
        )
        print("=== UPLOAD ===")
        print("http", up.status_code)
        print(up.text[:800])

        # also without auth
        up2 = s.post(
            BASE + "/index.php?ctl=Service_Tech&met=uploadProof&typ=json",
            data={"order_id": "9"},
            files=files,
            timeout=60,
        )
        print("=== UPLOAD no auth ===")
        print(up2.text[:400])

    # recent php/nginx errors
    _, o, _ = ssh.exec_command(
        "tail -n 30 /var/log/nginx/default_error.log 2>/dev/null; "
        "tail -n 20 /home/wwwroot/default/shop/data/logs/*.log 2>/dev/null | tail -40",
        timeout=30,
    )
    print("=== LOGS ===")
    print(o.read().decode()[-2000:])
    ssh.close()


if __name__ == "__main__":
    main()