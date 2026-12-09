# -*- coding: utf-8 -*-
"""测站 T：写入 QQ SMTP 配置、刷新配置缓存并发送测试邮件。"""
from __future__ import print_function

import json
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE_ROOT = "/home/wwwroot/default"

import os

TEST_EMAIL_ADDR = os.environ.get("TEST_SMTP_ADDR", "380753075@qq.com")
TEST_EMAIL_PASS = os.environ.get("TEST_SMTP_PASS", "")
TEST_TO = os.environ.get("TEST_SMTP_TO", TEST_EMAIL_ADDR)


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def mysql_escape(s):
    return s.replace("\\", "\\\\").replace("'", "''")


def main():
    if not TEST_EMAIL_PASS:
        print("Set env TEST_SMTP_PASS=授权码", file=sys.stderr)
        return 2
    sec = load_secrets()
    pw_shell = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
    u = sec.get("TEST_SERVER_MYSQL_USER", "wfwx")
    db = sec.get("TEST_SERVER_MYSQL_DB", "wfwx")

    pairs = [
        ("email_host", "smtp.qq.com"),
        ("email_port", "465"),
        ("email_addr", TEST_EMAIL_ADDR),
        ("email_id", TEST_EMAIL_ADDR),
        ("email_pass", TEST_EMAIL_PASS),
        ("email_secure", "ssl"),
        ("email_debug", "0"),
    ]
    stmts = []
    for k, v in pairs:
        stmts.append(
            "INSERT INTO account_base_config (config_key,config_value,config_type) "
            "VALUES ('%s','%s','email') ON DUPLICATE KEY UPDATE "
            "config_value=VALUES(config_value), config_type=VALUES(config_type)"
            % (k, mysql_escape(v))
        )
    stmts.append(
        "SELECT config_key,CASE WHEN config_value='' THEN 'empty' "
        "WHEN config_key='email_pass' THEN '***' "
        "ELSE LEFT(config_value,48) END v "
        "FROM account_base_config WHERE config_key LIKE 'email_%%' ORDER BY config_key"
    )
    sql = ";".join(stmts)
    mysql_cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"%s\""
        % (pw_shell, u, db, sql.replace('"', '\\"'))
    )

    php = r"""<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
if (class_exists('Base_ConfigModel')) {
    Base_ConfigModel::incDataVersionIni();
}
$dbg = array(
    'host' => Base_ConfigModel::getConfig('email_host'),
    'port' => Base_ConfigModel::getConfig('email_port'),
    'addr' => Base_ConfigModel::getConfig('email_addr'),
    'secure' => Base_ConfigModel::getConfig('email_secure'),
    'pass_len' => strlen((string)Base_ConfigModel::getConfig('email_pass')),
);
$rs = Zero_Utils_Mail::send('%s', "\xe6\xb5\x8b\xe7\xab\x99T SMTP \xe6\xb5\x8b\xe8\xaf\x95", "\xe6\xb5\x8b\xe8\xaf\x95\xe9\x82\xae\xe4\xbb\xb6 " . date('Y-m-d H:i:s'));
echo json_encode(array('dbg'=>$dbg, 'rs'=>$rs), JSON_UNESCAPED_UNICODE);
""" % (
        REMOTE_ROOT,
        mysql_escape(TEST_TO),
    )

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )

    print("=== update account_base_config (email_*) ===")
    _, o, e = ssh.exec_command(mysql_cmd, timeout=60)
    print(o.read().decode("utf-8", "ignore"))
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[mysql stderr]", err)

    remote_php = "/tmp/test_smtp_qq.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote_php, "w") as f:
        f.write(php)
    sftp.close()

    print("=== send (timeout 40s) ===")
    _, o, e = ssh.exec_command(
        "/usr/bin/timeout 40 php56 %s 2>/dev/null | tail -1" % remote_php,
        timeout=50,
    )
    out = o.read().decode("utf-8", "ignore").strip()
    print(out)
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[ssh stderr]", err[-800:])

    ssh.close()

    if not out:
        return 1
    try:
        payload = json.loads(out)
    except Exception:
        return 1
    rs = payload.get("rs") or {}
    print("resolved SMTP:", payload.get("dbg"))
    if rs.get("status") != 200:
        print("FAIL:", rs.get("msg"))
        return 1
    print("OK:", rs.get("msg"))
    return 0


if __name__ == "__main__":
    sys.exit(main())