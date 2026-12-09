# -*- coding: utf-8 -*-
"""只读：测站 T 关键文件是否与本地一致（抽样 md5 / 关键字）。"""
from __future__ import print_function
import hashlib
from pathlib import Path
import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE = "/home/wwwroot/default"

CHECKS = [
    ("PHP uploadProof perm check", REMOTE + "/shop/controllers/Service/TechCtl.php", b"FULFILL_IN_PROGRESS"),
    ("PHP fulfillmentStatusLabel", REMOTE + "/shop/modules/service/services/ServiceOrderService.php", b"fulfillmentStatusLabel"),
    ("PHP tech_accepted detail", REMOTE + "/shop/controllers/Service/TechCtl.php", b"tech_accepted"),
    ("PHP EN_ROUTE", REMOTE + "/shop/modules/service/lib/ServiceConstants.php", b"FULFILL_EN_ROUTE"),
]

LOCAL_WAP_MARKERS = [
    ("wap perm upload", ROOT / "uniapp/unpackage/dist/build/web/static/js/pages-technician-order", "withAuthQuery"),
    ("http authFields", ROOT / "uniapp/public/http.js", "authFields"),
]


def md5_file(path):
    h = hashlib.md5()
    with open(path, "rb") as f:
        h.update(f.read())
    return h.hexdigest()


def main():
    sec = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            sec[k.strip()] = v.strip()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)

    print("=== 测站 PHP（关键字）===")
    for label, path, needle in CHECKS:
        cmd = "grep -q %s %s 2>/dev/null && echo OK || echo MISSING" % (
            needle.decode("utf-8", "ignore").replace("'", "'\\''"),
            path,
        )
        _, o, _ = ssh.exec_command(cmd, timeout=30)
        print(label, o.read().decode().strip())

    _, o, _ = ssh.exec_command("stat -c %%y %%s %s/wap/index.html 2>/dev/null" % REMOTE, timeout=20)
    print("\nwap/index.html", o.read().decode().strip())

    _, o, _ = ssh.exec_command(
        "grep -l 'uploadProof' %s/wap/static/js/pages-technician-order*.js 2>/dev/null | head -1"
        % REMOTE,
        timeout=30,
    )
    rjs = o.read().decode().strip()
    print("remote tech order js:", rjs or "(none)")

    if rjs:
        _, o, _ = ssh.exec_command(
            "grep -c 'perm_id' %s 2>/dev/null || echo 0" % rjs,
            timeout=20,
        )
        print("remote tech order js perm_id count:", o.read().decode().strip())

    ssh.close()

    print("\n=== 本机 H5 构建产物 ===")
    print("http.js authFields:", "authFields" in (ROOT / "uniapp/public/http.js").read_text(encoding="utf-8"))
    order_glob = list((ROOT / "uniapp/unpackage/dist/build/web/static/js").glob("pages-technician-order*.js"))
    if order_glob:
        txt = order_glob[0].read_text(encoding="utf-8", errors="ignore")
        print("local tech order js:", order_glob[0].name)
        print("local perm_id in bundle:", txt.count("perm_id"))
        print("local withAuthQuery in bundle:", "withAuthQuery" in txt or "perm_key" in txt)
    else:
        print("local wap build: MISSING (需 HBuilderX 发行)")


if __name__ == "__main__":
    main()