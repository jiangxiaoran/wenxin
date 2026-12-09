# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
ROOT = "/home/wwwroot/default"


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
        "find %s -type d -name cache 2>/dev/null | head -20" % ROOT,
        "grep -r 'smtp.163.com' %s/account/data %s/shop/data 2>/dev/null | head -5" % (ROOT, ROOT),
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"SELECT config_key,LEFT(config_value,50) FROM account_base_config WHERE config_key='email_host';\"" % (
            sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'"),
            sec.get("TEST_SERVER_MYSQL_USER", "wfwx"),
            sec.get("TEST_SERVER_MYSQL_DB", "wfwx"),
        ),
    ]
    for c in cmds:
        print(">", c[:100])
        _, o, e = ssh.exec_command(c, timeout=120)
        print(o.read().decode("utf-8", "ignore")[:2000])
        er = e.read().decode("utf-8", "ignore")
        if er.strip():
            print("err", er[:300])
    ssh.close()


if __name__ == "__main__":
    main()