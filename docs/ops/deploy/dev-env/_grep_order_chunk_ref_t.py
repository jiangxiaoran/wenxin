# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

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
    cmds = [
        "grep -ohE 'pages-technician-order\\.[a-f0-9]+\\.js' /home/wwwroot/default/wap/static/js/index.*.js 2>/dev/null | sort | uniq -c | sort -rn",
        "head -c 400 /home/wwwroot/default/wap/index.html",
        "ls -la /home/wwwroot/default/wap/static/js/pages-technician-order*.js",
    ]
    for c in cmds:
        print(">>", c)
        _, o, e = ssh.exec_command(c, timeout=40)
        print(o.read().decode())
        err = e.read().decode()
        if err.strip():
            print("[err]", err[:200])
    ssh.close()


if __name__ == "__main__":
    main()