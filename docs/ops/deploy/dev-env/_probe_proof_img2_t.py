# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko
import requests

BASE = "http://60.205.148.114"
SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
url = (
    BASE
    + "/image.php/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png"
)
direct = (
    BASE
    + "/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png"
)
qpath = (
    BASE
    + "/image.php?path=shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png"
)


def main():
    for u in (url, direct, qpath):
        r = requests.get(u, timeout=20)
        ct = r.headers.get("content-type")
        print(r.status_code, ct, len(r.content), u[-70:])
        print("  head", repr(r.content[:40]))

    sec = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            sec[k.strip()] = v.strip()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)
    _, o, _ = ssh.exec_command(
        "grep -n image.php /etc/nginx/conf.d/mall-default.conf; "
        "php -r \"\\$_SERVER['PATH_INFO']='/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png'; "
        "include '/home/wwwroot/default/image.php';\" 2>&1 | head -c 80 | xxd | head -3; "
        "ls -la /home/wwwroot/default/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png; "
        "file /home/wwwroot/default/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png",
        timeout=30,
    )
    print(o.read().decode())
    # order status after complete
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    _, o, _ = ssh.exec_command(
        "mysql -u%s -p'%s' %s -N -e \"SELECT order_status,fulfillment_status FROM svc_order WHERE id=9; "
        "SELECT proof_images FROM svc_fulfillment WHERE order_id=9;\""
        % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"]),
        timeout=30,
    )
    print("order", o.read().decode())
    ssh.close()


if __name__ == "__main__":
    main()