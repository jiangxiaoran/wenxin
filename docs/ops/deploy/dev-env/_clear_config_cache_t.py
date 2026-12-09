# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE_ROOT = "/home/wwwroot/default"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def main():
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    cache_glob = REMOTE_ROOT + "/shop/data/20250527001/cache"
    cmds = [
        "ls -la %s 2>/dev/null | head -8" % cache_glob,
        "find %s -type f -name '*base_config*' 2>/dev/null | head -10" % cache_glob,
        "rm -rf %s/*" % cache_glob,
        "ls -la %s 2>/dev/null | head -5" % cache_glob,
    ]
    for c in cmds:
        _, o, e = ssh.exec_command(c, timeout=60)
        print(">", c)
        print(o.read().decode("utf-8", "ignore")[:1200])
    ssh.close()


if __name__ == "__main__":
    main()