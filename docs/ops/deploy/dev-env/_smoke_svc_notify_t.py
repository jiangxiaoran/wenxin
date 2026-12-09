# -*- coding: utf-8 -*-
"""测站 T：触发一次待派单通知并打印 svc_notification_log（验收用）。"""
from __future__ import print_function
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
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
    php = r'''<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
define('ROOT_PATH', $root);
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
require_once $root . '/shop/modules/service/lib/ServiceBootstrap.php';
ServiceBootstrap::load();
$order = ServiceDb::fetchOne(
    "SELECT id FROM svc_order WHERE order_status='PENDING_DISPATCH' ORDER BY id DESC LIMIT 1"
);
if (!$order) {
    echo "NO_PENDING_ORDER\n";
    exit(2);
}
$oid = intval($order['id']);
ServiceNotifyService::onOrderPendingDispatch($oid);
$rows = ServiceDb::fetchAll(
    "SELECT event_type,channel,recipient,status,error_msg FROM svc_notification_log "
    . "WHERE order_id=$oid ORDER BY id DESC LIMIT 20"
);
echo "ORDER=$oid\n";
foreach ($rows as $r) {
    echo implode("\t", array(
        $r['event_type'], $r['channel'], $r['recipient'], $r['status'],
        isset($r['error_msg']) ? $r['error_msg'] : ''
    )) . "\n";
}
''' % REMOTE_ROOT.replace("\\", "/")

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    remote_php = "/tmp/svc_notify_smoke.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote_php, "w") as f:
        f.write(php)
    sftp.close()

    _, o, e = ssh.exec_command(
        "/usr/bin/php56 %s 2>&1" % remote_php,
        timeout=120,
    )
    out = o.read().decode("utf-8", "ignore")
    err = e.read().decode("utf-8", "ignore")
    print(out)
    if err.strip():
        print("[stderr]", err[-1500:])
    ssh.close()
    if "NO_PENDING_ORDER" in out:
        sys.exit(2)
    if "FAILED" in out and "SUCCESS" not in out:
        sys.exit(1)
    return 0


if __name__ == "__main__":
    main()