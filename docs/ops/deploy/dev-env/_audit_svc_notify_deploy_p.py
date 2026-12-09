# -*- coding: utf-8 -*-
"""生产 P（default / wfwx）：只读核对上门服务邮件通知部署。需在 .secrets.local 配置 PROD_SERVER_*。"""
from __future__ import print_function
import json
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE = "/home/wwwroot/default"


def load_secrets():
    if not SECRETS.is_file():
        print("MISSING", SECRETS)
        sys.exit(1)
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def need(sec, key):
    if key not in sec or not sec[key].strip():
        print("请在 .secrets.local 配置:", key)
        sys.exit(2)
    return sec[key].strip()


def main():
    sec = load_secrets()
    host = need(sec, "PROD_SERVER_HOST")
    ssh_user = sec.get("PROD_SERVER_SSH_USER", sec.get("TEST_SERVER_SSH_USER", "root"))
    ssh_pass = need(sec, "PROD_SERVER_SSH_PASS")
    pw = need(sec, "PROD_SERVER_MYSQL_PASS").replace("'", "'\"'\"'")
    u = sec.get("PROD_SERVER_MYSQL_USER", sec.get("TEST_SERVER_MYSQL_USER", "wfwx"))
    db = sec.get("PROD_SERVER_MYSQL_DB", "wfwx")

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, username=ssh_user, password=ssh_pass, timeout=30)

    checks = [
        ("ServiceNotifyService admin_rights_group",
         "grep -c admin_rights_group %s/shop/modules/service/services/ServiceNotifyService.php" % REMOTE),
        ("ServicePaymentAdapter notify hook",
         "grep -c onOrderPendingDispatch %s/shop/modules/service/services/ServicePaymentAdapter.php" % REMOTE),
        ("DepositModel svc hook",
         "grep -c notifyServicePaymentIfNeeded %s/account/modules/pay/models/Consume/DepositModel.php" % REMOTE),
        ("Mail.php SMTPOptions",
         "grep -c SMTPOptions %s/libraries/vendor/php5.6/Zero/Utils/Mail.php 2>/dev/null || echo 0" % REMOTE),
    ]
    print("=== 生产代码探针 ===")
    for label, cmd in checks:
        _, o, _ = ssh.exec_command(cmd, timeout=20)
        print(label, "->", o.read().decode("utf-8", "ignore").strip())

    _, o, _ = ssh.exec_command("cat %s/shop/modules/service/config/mvp.json" % REMOTE, timeout=20)
    raw = o.read().decode("utf-8", "ignore").strip()
    print("\n=== mvp.json ===")
    try:
        cfg = json.loads(raw)
        for k in (
            "mock_pay",
            "notify_enabled",
            "dispatch_extra_emails",
            "dispatch_notify_use_admin_accounts",
            "dispatch_notify_menu_ids",
            "wap_base_url",
        ):
            print(" ", k, "=", cfg.get(k))
    except Exception as ex:
        print("JSON parse fail:", ex)
        print(raw[:400])

    sql = (
        "SHOW TABLES LIKE 'svc_notification_log';"
        "SHOW COLUMNS FROM svc_technician LIKE 'notify_email';"
        "SELECT COUNT(*) AS log_cnt FROM svc_notification_log;"
        "SELECT id,order_id,event_type,channel,recipient,status,LEFT(IFNULL(error_msg,''),150) AS err,created_at "
        "FROM svc_notification_log ORDER BY id DESC LIMIT 20;"
        "SELECT o.id,o.order_no,o.order_status,o.pay_status,p.status AS pay_st,p.paid_at "
        "FROM svc_order o LEFT JOIN svc_payment p ON p.order_id=o.id AND p.payment_type='ORDER_PAYMENT' "
        "ORDER BY o.id DESC LIMIT 8;"
        "SELECT config_key,CASE WHEN config_key='email_pass' THEN '***' ELSE LEFT(config_value,80) END "
        "FROM account_base_config WHERE config_key LIKE 'email_%%' ORDER BY config_key;"
    )
    cmd = 'export MYSQL_PWD=\'%s\'; mysql -u%s %s -e "%s"' % (pw, u, db, sql.replace('"', '\\"'))
    print("\n=== 生产库 wfwx ===")
    _, o, e = ssh.exec_command(cmd, timeout=90)
    print(o.read().decode("utf-8", "ignore"))
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err[:500])
    ssh.close()
    print("\nDONE. 对照测站：FAILED + no admin email / mail send failed / 无 svc_notification_log 行 → 见 docs/上门服务/上门服务-通知说明.md")


if __name__ == "__main__":
    main()