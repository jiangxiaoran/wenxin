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
    pw = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
    u = sec.get("TEST_SERVER_MYSQL_USER", "wfwx")
    db = sec.get("TEST_SERVER_MYSQL_DB", "wfwx")
    sql = (
        "SELECT id,order_no,order_status,pay_status,created_at,paid_at FROM svc_order WHERE id=21;"
        "SELECT id,order_id,payment_no,payment_type,amount,status,paid_at FROM svc_payment WHERE order_id=21;"
        "SELECT payment_no,notify_id,result,created_at FROM svc_payment_notify_log "
        "WHERE payment_no IN (SELECT payment_no FROM svc_payment WHERE order_id=21);"
        "SHOW TABLES LIKE '%rights_group%';"
        "SELECT user_id,user_account,user_state,user_is_admin,rights_group_id FROM account_user_base "
        "WHERE user_is_admin=1 OR user_account='admin' LIMIT 5;"
    )
    cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -e \"%s\""
        % (pw, u, db, sql.replace('"', '\\"'))
    )
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    _, o, e = ssh.exec_command(cmd, timeout=45)
    print(o.read().decode("utf-8", "ignore"))
    print(e.read().decode("utf-8", "ignore")[:400])
    ssh.close()


if __name__ == "__main__":
    main()