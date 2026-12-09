# -*- coding: utf-8 -*-
"""测站 T：探针上门服务通知表 + 最近 svc_notification_log。"""
from __future__ import print_function
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"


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
    pw = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
    u = sec.get("TEST_SERVER_MYSQL_USER", "wfwx")
    db = sec.get("TEST_SERVER_MYSQL_DB", "wfwx")
    sql = (
        "SHOW COLUMNS FROM svc_technician LIKE 'notify_email';"
        "SELECT COUNT(*) AS n FROM svc_notification_log;"
        "SELECT id,order_id,event_type,channel,recipient,status,LEFT(error_msg,80) em,"
        "created_at FROM svc_notification_log ORDER BY id DESC LIMIT 8;"
        "SELECT config_key,IF(config_value='','(empty)',LEFT(config_value,40)) v "
        "FROM shop_base_config WHERE config_key LIKE 'email_%' ORDER BY config_key;"
    )
    cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"%s\""
        % (pw, u, db, sql.replace('"', '\\"'))
    )
    _, o, e = ssh.exec_command(cmd, timeout=60)
    print(o.read().decode("utf-8", "ignore"))
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err)
    ssh.close()


if __name__ == "__main__":
    main()