# -*- coding: utf-8 -*-
"""测站 T：上门服务通知（007 SQL + svc PHP + 服务中心后台视图）。同步前 smoke_gate。"""
from __future__ import print_function
import os
import sys
import time
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE_ROOT = "/home/wwwroot/default"
SQL_FILE = ROOT / "docs/ops/sql/service/007_notify_email.sql"

PHP_FILES = [
    "shop/modules/service/lib/ServiceConstants.php",
    "shop/modules/service/services/ServiceDispatchService.php",
    "shop/modules/service/services/ServiceFulfillmentService.php",
    "shop/modules/service/services/ServiceOrderService.php",
    "shop/modules/service/services/ServiceNotifyService.php",
    "shop/modules/service/services/ServicePaymentAdapter.php",
    "shop/modules/service/services/ServiceTechnicianService.php",
    "shop/controllers/Service/TechCtl.php",
    "shop/modules/service/lib/ServiceBootstrap.php",
    "shop/modules/service/config/mvp.json",
]

ADMIN_FILES = [
    "shop_admin/controllers/Service/ManageCtl.php",
    "shop_admin/views/default/Service/Manage/technicianEdit.php",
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


def sh_quote(s):
    return "'" + str(s).replace("'", "'\"'\"'") + "'"


def run(ssh, cmd, timeout=120):
    print(">>", cmd[:240])
    _, stdout, stderr = ssh.exec_command(cmd, timeout=timeout)
    out = stdout.read().decode("utf-8", "ignore")
    err = stderr.read().decode("utf-8", "ignore")
    code = stdout.channel.recv_exit_status()
    if out.strip():
        print(out[-2000:])
    if err.strip():
        print("[stderr]", err[-800:])
    return code


def ensure_remote_dir(sftp, path):
    parts = path.strip("/").split("/")
    cur = ""
    for p in parts:
        cur += "/" + p
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)


def put_files(sftp, rel_list):
    for rel in rel_list:
        local = ROOT / rel
        if not local.is_file():
            raise SystemExit("missing file: %s" % local)
        remote = REMOTE_ROOT + "/" + rel.replace("\\", "/")
        ensure_remote_dir(sftp, str(Path(remote).parent).replace("\\", "/"))
        sftp.put(str(local), remote)
        print("PUT", remote)


def main():
    sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
    from smoke_gate import require_smoke_or_exit

    require_smoke_or_exit()
    sec = load_secrets()
    ts = time.strftime("%Y%m%d%H%M%S")

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    sftp = ssh.open_sftp()

    # backup admin files
    for rel in ADMIN_FILES:
        remote = REMOTE_ROOT + "/" + rel.replace("\\", "/")
        run(
            ssh,
            "test -f %s && cp -a %s %s.bak_%s || true"
            % (remote, remote, remote, ts),
        )

    put_files(sftp, PHP_FILES)
    put_files(sftp, ADMIN_FILES)
    sftp.close()

    # upload SQL and apply (idempotent parts may error on re-run — tolerate duplicate column)
    sftp = ssh.open_sftp()
    remote_sql = "/tmp/svc_007_notify_%s.sql" % ts
    sftp.put(str(SQL_FILE), remote_sql)
    sftp.close()

    db_pass = sec.get("TEST_SERVER_MYSQL_PASS", sec.get("TEST_DB_PASS", ""))
    db_user = sec.get("TEST_SERVER_MYSQL_USER", "wfwx")
    db_name = sec.get("TEST_SERVER_MYSQL_DB", "wfwx")
    if not db_pass:
        raise SystemExit("missing TEST_DB_PASS in .secrets.local")

    pwd_q = sh_quote(db_pass)
    run(
        ssh,
        "export MYSQL_PWD=%s; mysql -u%s %s < %s 2>&1 | tail -20"
        % (pwd_q, db_user, db_name, remote_sql),
        timeout=180,
    )

    # 测站 H5 链接 + 保留 notify 开关（远端常见 Python2）
    run(
        ssh,
        r"""python - <<'PY'
import json
p='%s/shop/modules/service/config/mvp.json'
with open(p,'r') as f: c=json.load(f)
c['wap_base_url']='http://60.205.148.114'
c.setdefault('notify_enabled', True)
c.setdefault('dispatch_notify_use_admin_accounts', True)
with open(p,'w') as f: json.dump(c,f,ensure_ascii=True,indent=2)
print('mvp.json wap_base_url ok')
PY"""
        % REMOTE_ROOT,
    )

    # 存量技师：无通知邮箱则占位（避免无法派单冒烟）；运营应在后台改为真实邮箱
    run(
        ssh,
        "export MYSQL_PWD=%s; mysql -u%s %s -e %s"
        % (
            pwd_q,
            db_user,
            db_name,
            sh_quote(
                "UPDATE svc_technician SET notify_email=CONCAT('tech',id,'@svc-notify.local') "
                "WHERE (notify_email IS NULL OR notify_email='') AND deleted_at IS NULL;"
            ),
        ),
    )

    run(
        ssh,
        "grep -c ServiceNotifyService %s/shop/modules/service/lib/ServiceBootstrap.php"
        % REMOTE_ROOT,
    )
    run(
        ssh,
        "export MYSQL_PWD=%s; mysql -u%s %s -N -e %s"
        % (pwd_q, db_user, db_name, sh_quote("SHOW TABLES LIKE 'svc_notification_log'")),
        timeout=30,
    )

    ssh.close()
    print("==== SVC NOTIFY DEPLOYED T %s ====" % ts)


if __name__ == "__main__":
    main()