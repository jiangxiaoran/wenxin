# -*- coding: utf-8 -*-
"""将 163 SMTP 写入 account_base_config，刷新配置缓存并发送测试信。
凭据仅从 docs/ops/deploy/dev-env/.secrets.local 读取（勿提交 git）。

.secrets.local 键：
  SMTP_163_ADDR / SMTP_163_PASS / SMTP_163_FROMNAME（可选）
  SMTP_TEST_TO（收件人，默认与 SMTP_163_ADDR 相同）
  测站：TEST_SERVER_*
  生产：PROD_SERVER_HOST / PROD_SERVER_SSH_PASS / PROD_SERVER_MYSQL_PASS（可选）
"""
from __future__ import print_function

import argparse
import json
import sys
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


def mysql_escape(s):
    return s.replace("\\", "\\\\").replace("'", "''")


def smtp_pairs(sec):
    addr = sec.get("SMTP_163_ADDR", "").strip()
    pwd = sec.get("SMTP_163_PASS", "").strip()
    if not addr or not pwd:
        print("在 .secrets.local 配置 SMTP_163_ADDR 与 SMTP_163_PASS", file=sys.stderr)
        sys.exit(2)
    fromname = sec.get("SMTP_163_FROMNAME", addr).strip() or addr
    return [
        ("email_host", "smtp.163.com"),
        ("email_port", "465"),
        ("email_addr", addr),
        ("email_id", fromname),
        ("email_pass", pwd),
        ("email_secure", "ssl"),
        ("email_debug", "0"),
    ]


def apply_host(label, sec, prefix, http_host, redis_pass=None):
    """prefix: TEST_SERVER_ or PROD_SERVER_"""
    host = sec.get(prefix + "HOST") or sec.get("TEST_SERVER_HOST" if "TEST" in prefix else "", "")
    if not host:
        print("跳过 %s：未配置 %sHOST" % (label, prefix))
        return False
    ssh_user = sec.get(prefix + "SSH_USER", sec.get("TEST_SERVER_SSH_USER", "root"))
    ssh_pass = sec.get(prefix + "SSH_PASS", "")
    if not ssh_pass:
        print("跳过 %s：未配置 %sSSH_PASS" % (label, prefix))
        return False
    db_user = sec.get(prefix + "MYSQL_USER", sec.get("TEST_SERVER_MYSQL_USER", "wfwx"))
    db_pass = sec.get(prefix + "MYSQL_PASS", sec.get("TEST_SERVER_MYSQL_PASS", ""))
    db_name = sec.get(prefix + "MYSQL_DB", sec.get("TEST_SERVER_MYSQL_DB", "wfwx"))
    if not db_pass:
        print("跳过 %s：未配置 MySQL 密码" % label)
        return False

    pairs = smtp_pairs(sec)
    to_addr = sec.get("SMTP_TEST_TO", sec.get("SMTP_163_ADDR", "")).strip()

    stmts = []
    for k, v in pairs:
        stmts.append(
            "INSERT INTO account_base_config (config_key,config_value,config_type) "
            "VALUES ('%s','%s','email') ON DUPLICATE KEY UPDATE "
            "config_value=VALUES(config_value), config_type=VALUES(config_type)"
            % (k, mysql_escape(v))
        )
    stmts.append(
        "SELECT config_key,CASE WHEN config_key='email_pass' THEN '***' "
        "ELSE LEFT(config_value,60) END FROM account_base_config "
        "WHERE config_key LIKE 'email_%%' ORDER BY config_key"
    )
    sql = ";".join(stmts)
    pw_shell = db_pass.replace("'", "'\"'\"'")
    mysql_cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -e \"%s\""
        % (pw_shell, db_user, db_name, sql.replace('"', '\\"'))
    )

    php = r"""<?php
$_SERVER['HTTP_HOST'] = '%s';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
if (class_exists('Base_ConfigModel')) {
    Base_ConfigModel::incDataVersionIni();
}
$rs = Zero_Utils_Mail::send('%s', 'SMTP 163 test %s', '163 SMTP test ' . date('Y-m-d H:i:s'));
echo json_encode($rs, JSON_UNESCAPED_UNICODE);
""" % (
        mysql_escape(http_host),
        REMOTE,
        mysql_escape(to_addr),
        mysql_escape(label),
    )

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, username=ssh_user, password=ssh_pass, timeout=30)

    print("\n========== %s (%s) ==========" % (label, host))
    print("=== account_base_config email_* ===")
    _, o, e = ssh.exec_command(mysql_cmd, timeout=60)
    print(o.read().decode("utf-8", "ignore"))
    er = e.read().decode("utf-8", "ignore")
    if er.strip():
        print("[mysql stderr]", er[:400])

    if redis_pass:
        print("=== redis FLUSHDB (base 缓存) ===")
        cmd = "redis-cli -p 6380 -a %s FLUSHDB 2>/dev/null || redis-cli FLUSHDB 2>/dev/null" % redis_pass
        _, o, _ = ssh.exec_command(cmd, timeout=30)
        print(o.read().decode("utf-8", "ignore")[:200] or "(ok)")

    remote_php = "/tmp/test_smtp_163.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote_php, "w") as f:
        f.write(php)
    sftp.close()

    print("=== send test mail to", to_addr, "===")
    _, o, e = ssh.exec_command(
        "/usr/bin/timeout 45 php56 %s 2>/dev/null | tail -1" % remote_php,
        timeout=55,
    )
    out = o.read().decode("utf-8", "ignore").strip()
    print(out)
    ssh.close()

    try:
        rs = json.loads(out)
    except Exception:
        print("FAIL: 无有效 JSON 响应")
        return False
    if rs.get("status") != 200:
        print("FAIL:", rs.get("msg"))
        return False
    print("OK:", rs.get("msg"))
    return True


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--target", choices=("t", "p", "both"), default="t", help="t=测站, p=生产, both")
    args = ap.parse_args()
    sec = load_secrets()
    ok = True
    if args.target in ("t", "both"):
        redis = sec.get("TEST_SERVER_REDIS_PASS", "foobared987")
        if not apply_host("T", sec, "TEST_SERVER_", "60.205.148.114", redis):
            ok = False
    if args.target in ("p", "both"):
        redis = sec.get("PROD_SERVER_REDIS_PASS", sec.get("TEST_SERVER_REDIS_PASS", ""))
        host = sec.get("PROD_SERVER_HTTP_HOST", "www.wenxinkj.top")
        if not apply_host("P", sec, "PROD_SERVER_", host, redis or None):
            if args.target == "p":
                ok = False
            else:
                print("提示：生产未配置 PROD_SERVER_*，请在本机 SQL/后台改邮件设置。")
    return 0 if ok else 1


if __name__ == "__main__":
    sys.exit(main())