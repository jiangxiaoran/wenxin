# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")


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
    cmds = [
        "redis-cli -p 6380 -a foobared987 KEYS '*email_host*' 2>/dev/null | head -5",
        "redis-cli -p 6380 -a foobared987 --scan --pattern '*base_config*' 2>/dev/null | head -8",
        "redis-cli -p 6380 -a foobared987 FLUSHDB 2>/dev/null",
    ]
    for c in cmds:
        print("###", c)
        _, o, e = ssh.exec_command(c, timeout=60)
        print(o.read().decode("utf-8", "ignore")[:1000])
        er = e.read().decode("utf-8", "ignore")
        if er.strip():
            print("[stderr]", er[:300])
    ssh.close()


if __name__ == "__main__":
    main()