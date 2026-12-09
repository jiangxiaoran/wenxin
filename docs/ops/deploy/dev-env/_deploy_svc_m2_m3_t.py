# -*- coding: utf-8 -*-
"""增量部署上门服务 M2/M3 到测站 T（60.205.148.114 / default / wfwx）。
仅拷清单内业务文件 + 执行 004/005；不碰 config/data。
"""
from __future__ import print_function
import os
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE_ROOT = "/home/wwwroot/default"

FILES = [
    # modules
    "shop/modules/service/lib/ServiceBootstrap.php",
    "shop/modules/service/lib/ServiceConstants.php",
    "shop/modules/service/services/ServiceQuoteService.php",
    "shop/modules/service/services/ServiceWalletService.php",
    "shop/modules/service/services/ServiceSettlementService.php",
    "shop/modules/service/services/ServiceRefundService.php",
    "shop/modules/service/services/ServiceChannelRefund.php",
    "shop/modules/service/services/ServiceWithdrawService.php",
    "shop/modules/service/services/ServicePaymentAdapter.php",
    "shop/modules/service/services/ServiceFulfillmentService.php",
    "shop/modules/service/services/ServiceOrderService.php",
    "shop/modules/service/services/ServiceCatalogService.php",
    "shop/modules/service/config/mvp.json",
    # controllers
    "shop/controllers/Service/OrderCtl.php",
    "shop/controllers/Service/TechCtl.php",
    "shop/controllers/Service/PaymentCtl.php",
    "shop/controllers/Service/CatalogCtl.php",
    "shop_admin/controllers/Service/ManageCtl.php",
    # admin views
    "shop_admin/views/default/Service/Manage/addon.php",
    "shop_admin/views/default/Service/Manage/settlement.php",
    "shop_admin/views/default/Service/Manage/withdraw.php",
    "shop_admin/views/default/Service/Manage/refund.php",
    "shop_admin/views/default/Service/Manage/itemEdit.php",
    # pay hook + cron
    "account/modules/pay/models/Consume/DepositModel.php",
    "shop/task/crons/svc_auto_confirm.php",
]

SQL_FILES = [
    "docs/ops/sql/service/004_m2_m3_quote_finance.sql",
    "docs/ops/sql/service/005_admin_menu_m2_m3.sql",
]


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def ensure_remote_dir(sftp, path):
    parts = path.strip("/").split("/")
    cur = ""
    for p in parts:
        cur += "/" + p
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)


def put_file(sftp, local, remote):
    ensure_remote_dir(sftp, str(Path(remote).parent).replace("\\", "/"))
    sftp.put(str(local), remote)
    print("PUT", remote)


def run(ssh, cmd, timeout=120):
    print(">>", cmd[:160])
    _, stdout, stderr = ssh.exec_command(cmd, timeout=timeout)
    out = stdout.read().decode("utf-8", "ignore")
    err = stderr.read().decode("utf-8", "ignore")
    code = stdout.channel.recv_exit_status()
    if out.strip():
        print(out[-2000:])
    if err.strip():
        print("[stderr]", err[-1000:])
    return code, out, err


def main():
    sec = load_secrets()
    host = sec["TEST_SERVER_HOST"]
    user = sec["TEST_SERVER_SSH_USER"]
    pwd = sec["TEST_SERVER_SSH_PASS"]
    db_user = sec["TEST_SERVER_MYSQL_USER"]
    db_pass = sec["TEST_SERVER_MYSQL_PASS"]
    db_name = sec["TEST_SERVER_MYSQL_DB"]

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, username=user, password=pwd, timeout=30)
    sftp = ssh.open_sftp()

    # 1) code
    for rel in FILES:
        local = ROOT / rel
        if not local.exists():
            print("SKIP missing", rel)
            continue
        put_file(sftp, local, REMOTE_ROOT + "/" + rel.replace("\\", "/"))

    # 2) SQL to /tmp then apply
    remote_sql_dir = "/tmp/svc_m2_m3_sql"
    run(ssh, "mkdir -p %s" % remote_sql_dir)
    for rel in SQL_FILES:
        local = ROOT / rel
        rpath = remote_sql_dir + "/" + Path(rel).name
        put_file(sftp, local, rpath)

    # prefer mysql client; escape password for shell
    esc_pass = db_pass.replace("'", "'\\''")
    for rel in SQL_FILES:
        name = Path(rel).name
        rpath = remote_sql_dir + "/" + name
        cmd = "mysql -u%s -p'%s' %s < %s" % (db_user, esc_pass, db_name, rpath)
        code, out, err = run(ssh, cmd, timeout=180)
        if code != 0:
            print("SQL FAIL", name, "code=", code)
            # fallback: try root socket if needed
            sys.exit(1)
        print("SQL OK", name)

    # 3) verify tables
    verify = (
        "mysql -u%s -p'%s' %s -e "
        "\"SHOW TABLES LIKE 'svc_settlement'; "
        "SHOW TABLES LIKE 'svc_refund'; "
        "SHOW COLUMNS FROM svc_order LIKE 'refund_amount'; "
        "SELECT menu_id,menu_name FROM admin_base_menu WHERE menu_id IN (92013,92050,92051,92052,92053);\""
    ) % (db_user, esc_pass, db_name)
    run(ssh, verify)

    # 4) upload smoke + run on remote against local mysql
    smoke_local = ROOT / "docs/ops/deploy/dev-env/smoke_svc_m2_m3.py"
    smoke_remote = "/tmp/smoke_svc_m2_m3.py"
    # patch DB host for remote: use 127.0.0.1:3306 typically
    text = smoke_local.read_text(encoding="utf-8")
    text = text.replace('port=3307', 'port=3306')
    text = text.replace('password="z3hrNypL2spfFn7S@&"', 'password="%s"' % db_pass.replace('"', '\\"'))
    # write temp
    tmp = ROOT / "docs/ops/deploy/dev-env/_tmp_smoke_t.py"
    tmp.write_text(text, encoding="utf-8")
    put_file(sftp, tmp, smoke_remote)
    code, out, err = run(ssh, "python3 %s || python %s" % (smoke_remote, smoke_remote), timeout=180)
    sftp.close()
    ssh.close()
    if "SMOKE PASS" not in out:
        print("REMOTE SMOKE NOT PASS")
        sys.exit(2)
    print("==== DEPLOY + REMOTE SMOKE PASS ====")


if __name__ == "__main__":
    main()
