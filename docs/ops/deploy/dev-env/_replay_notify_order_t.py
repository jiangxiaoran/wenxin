# -*- coding: utf-8 -*-
"""测站：重放订单待派单通知，查看解析到的邮箱与日志。"""
from pathlib import Path
import paramiko

REMOTE = "/home/wwwroot/default"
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
    php = """<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
chdir('%s/shop');
require_once '%s/shop/configs/config.ini.php';
require_once '%s/shop/modules/service/lib/ServiceBootstrap.php';
ServiceBootstrap::load();
$oid = 21;
if (class_exists('Base_ConfigModel')) { Base_ConfigModel::incDataVersionIni(); }
ServiceNotifyService::onOrderPendingDispatch($oid);
$rows = ServiceDb::fetchAll(
    "SELECT event_type,channel,recipient,status,error_msg FROM svc_notification_log WHERE order_id=$oid ORDER BY id DESC LIMIT 10"
);
echo "logs:\\n";
foreach ($rows as $r) {
    echo implode("\\t", $r) . "\\n";
}
""" % (REMOTE, REMOTE, REMOTE)

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    remote = "/tmp/replay_notify.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()
    _, o, e = ssh.exec_command("/usr/bin/php56 %s 2>&1" % remote, timeout=90)
    print(o.read().decode("utf-8", "ignore"))
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err[-1500:])
    pw = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
    sql = (
        "SELECT event_type,channel,recipient,status,LEFT(error_msg,80) FROM svc_notification_log "
        "WHERE order_id=21 ORDER BY id DESC LIMIT 10;"
    )
    cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"%s\""
        % (pw, sec.get("TEST_SERVER_MYSQL_USER", "wfwx"), sec.get("TEST_SERVER_MYSQL_DB", "wfwx"), sql)
    )
    _, o, _ = ssh.exec_command(cmd, timeout=30)
    print("=== mysql after ===")
    print(o.read().decode("utf-8", "ignore"))
    ssh.close()


if __name__ == "__main__":
    main()