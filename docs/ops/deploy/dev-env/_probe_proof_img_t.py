# -*- coding: utf-8 -*-
from __future__ import print_function
import io
from pathlib import Path
import paramiko
import requests

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
BASE = "http://60.205.148.114"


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
    s = requests.Session()
    login = s.post(
        BASE + "/account.php?ctl=Login&met=doLogin&typ=json",
        data={"user_account": "svctech", "user_password": "svcTech123456"},
        timeout=30,
    ).json()
    data = login.get("data") or {}
    uid = data.get("user_id")
    key = data.get("key")
    print("login", login.get("status"), uid)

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
    up = s.post(
        BASE + "/index.php?ctl=Service_Tech&met=uploadProof&typ=json",
        data={"order_id": "9", "perm_id": str(uid), "perm_key": str(key)},
        files={"upfile": ("proof.jpg", io.BytesIO(jpeg), "image/jpeg")},
        timeout=60,
    ).json()
    print("upload", up.get("status"), up.get("msg"))
    url = ((up.get("data") or {}).get("url")) or ""
    print("url", url)

    for u in [
        url,
        url.replace("/image.php/shop/data/upload", "/shop/data/upload"),
        url.replace("http://60.205.148.114/image.php/shop/data/upload", ""),
    ]:
        if not u:
            continue
        try:
            r = s.get(u if u.startswith("http") else BASE + u, timeout=20)
            print("GET", u[:90], "->", r.status_code, r.headers.get("content-type"), "len", len(r.content))
        except Exception as ex:
            print("GET fail", u[:60], ex)

    # filesystem
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)
    _, o, _ = ssh.exec_command(
        "ls -la /home/wwwroot/default/shop/data/upload/media/user/10709/service/proof/20261204/ 2>&1 | tail -10; "
        "ls -la /home/wwwroot/default/image.php 2>&1; "
        "head -c 200 /home/wwwroot/default/shop/data/upload/media/user/10709/service/proof/20261204/* 2>/dev/null | xxd | head -5",
        timeout=30,
    )
    print(o.read().decode())

    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    sql = "SELECT id,proof_images FROM svc_fulfillment WHERE order_id=9\\G;"
    _, o, _ = ssh.exec_command(
        "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql),
        timeout=30,
    )
    print("fulfillment", o.read().decode())
    ssh.close()


if __name__ == "__main__":
    main()