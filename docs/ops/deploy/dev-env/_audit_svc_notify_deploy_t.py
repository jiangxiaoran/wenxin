# -*- coding: utf-8 -*-
"""测站 T：核对邮件通知代码是否部署 + 最近通知日志与收件人配置。"""
from __future__ import print_function
import json
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE = "/home/wwwroot/default"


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
    pw = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
    u = sec.get("TEST_SERVER_MYSQL_USER", "wfwx")
    db = sec.get("TEST_SERVER_MYSQL_DB", "wfwx")

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )

    files = [
        REMOTE + "/shop/modules/service/services/ServiceNotifyService.php",
        REMOTE + "/shop/modules/service/services/ServicePaymentAdapter.php",
        REMOTE + "/shop/modules/service/config/mvp.json",
        REMOTE + "/shop_admin/views/default/Service/Manage/technicianEdit.php",
        REMOTE + "/libraries/vendor/php5.6/Zero/Utils/Mail.php",
    ]
    print("=== remote files (mtime) ===")
    for f in files:
        cmd = "test -f %s && stat -c '%%y %%n' %s || echo MISSING %s" % (f, f, f)
        _, o, _ = ssh.exec_command(cmd, timeout=15)
        print(o.read().decode("utf-8", "ignore").strip())

    _, o, _ = ssh.exec_command(
        "grep -l onOrderPendingDispatch %s/shop/modules/service/services/ServicePaymentAdapter.php 2>/dev/null && "
        "grep -c dispatch_extra_emails %s/shop/modules/service/config/mvp.json"
        % (REMOTE, REMOTE),
        timeout=15,
    )
    print("hooks:", o.read().decode("utf-8", "ignore").strip())

    _, o, _ = ssh.exec_command("cat %s/shop/modules/service/config/mvp.json 2>/dev/null" % REMOTE, timeout=15)
    raw = o.read().decode("utf-8", "ignore").strip()
    print("\n=== mvp.json (notify相关) ===")
    try:
        cfg = json.loads(raw)
        for k in (
            "notify_enabled",
            "dispatch_extra_emails",
            "dispatch_notify_use_admin_accounts",
            "wap_base_url",
            "mock_pay",
        ):
            print(k, "=", cfg.get(k))
    except Exception:
        print(raw[:500])

    sql = (
        "SHOW COLUMNS FROM svc_technician LIKE 'notify_email';"
        "SELECT COUNT(*) FROM svc_notification_log;"
        "SELECT id,order_id,event_type,channel,recipient,status,LEFT(error_msg,120),created_at "
        "FROM svc_notification_log ORDER BY id DESC LIMIT 15;"
        "SELECT id,order_no,order_status,created_at FROM svc_order ORDER BY id DESC LIMIT 5;"
        "SELECT id,real_name,notify_email,audit_status FROM svc_technician ORDER BY id DESC LIMIT 5;"
        "SELECT config_key,CASE WHEN config_key='email_pass' THEN '***' ELSE LEFT(config_value,50) END "
        "FROM account_base_config WHERE config_key LIKE 'email_%%' ORDER BY config_key;"
    )
    cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"%s\""
        % (pw, u, db, sql.replace('"', '\\"'))
    )
    print("\n=== db ===")
    _, o, e = ssh.exec_command(cmd, timeout=60)
    print(o.read().decode("utf-8", "ignore"))
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err[:400])

    ssh.close()


if __name__ == "__main__":
    main()