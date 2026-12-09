# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko
import re

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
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
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )

    _, o, _ = ssh.exec_command(
        "grep -n SMTPOptions %s/libraries/vendor/php5.6/Zero/Utils/Mail.php | head -3"
        % REMOTE_ROOT,
        timeout=20,
    )
    print("=== Mail.php patch ===")
    print(o.read().decode("utf-8", "ignore"))

    php = r"""<?php
ob_start();
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
if (class_exists('Base_ConfigModel')) {
    Base_ConfigModel::incDataVersionIni();
}
$rs = Zero_Utils_Mail::send('380753075@qq.com', 'framework mail test', 'ok ' . date('c'));
ob_end_clean();
echo json_encode($rs, JSON_UNESCAPED_UNICODE);
""" % REMOTE_ROOT

    remote = "/tmp/test_framework_mail.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()

    _, o, e = ssh.exec_command("/usr/bin/timeout 35 php56 %s 2>&1" % remote, timeout=45)
    raw = o.read().decode("utf-8", "ignore")
    print("=== send ===")
    print(raw[-1500:])
    m = re.findall(r"\{[^\n]+\}", raw)
    if m:
        print("JSON:", m[-1])
    ssh.close()


if __name__ == "__main__":
    main()