# -*- coding: utf-8 -*-
"""恢复测站技师 order 分包（fixImgUrl 热补丁可能损坏渲染）。"""
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js"
BAK = REMOTE + ".bak_20261204200525"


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
    _, o, e = ssh.exec_command(
        "test -f %s && cp -a %s %s.bad_before_restore && cp -a %s %s && echo restored || echo no_bak"
        % (BAK, REMOTE, REMOTE, BAK, REMOTE),
        timeout=20,
    )
    print(o.read().decode().strip(), e.read().decode().strip())
    _, o, _ = ssh.exec_command(
        "grep -c 'image.php?path=' %s; wc -c %s" % (REMOTE, REMOTE),
        timeout=15,
    )
    print("after", o.read().decode().strip())
    ssh.close()
    print("==== ORDER JS RESTORED ====")


if __name__ == "__main__":
    main()