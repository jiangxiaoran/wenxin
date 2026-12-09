# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko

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

    php = """<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
include_once LIB_PATH . "/PHPMailer/PHPMailer/PHPMailerAutoload.php";
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Timeout = 20;
$mail->SMTPKeepAlive = false;
$mail->Host = Base_ConfigModel::getConfig('email_host');
$mail->Port = Base_ConfigModel::getConfig('email_port');
$mail->SMTPSecure = Base_ConfigModel::getConfig('email_secure');
$mail->SMTPAuth = true;
$mail->Username = Base_ConfigModel::getConfig('email_addr');
$mail->Password = Base_ConfigModel::getConfig('email_pass');
$mail->CharSet = 'UTF-8';
$mail->setFrom($mail->Username, '测站T');
$mail->addAddress('380753075@qq.com');
$mail->Subject = '测站T SMTP测试';
$mail->Body = 'PHPMailer timeout 20s, ' . date('c');
$mail->isHTML(false);
$t0 = microtime(true);
try {
    $ok = $mail->send();
    echo json_encode(array('ok'=>$ok, 'sec'=>round(microtime(true)-$t0,2), 'err'=>''));
} catch (Exception $e) {
    echo json_encode(array('ok'=>false, 'sec'=>round(microtime(true)-$t0,2), 'err'=>$e->getMessage()));
}
""" % REMOTE_ROOT

    remote = "/tmp/test_smtp_quick.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()

    sql = (
        "SHOW TABLES LIKE '%%base_config%%';"
        "SELECT 'shop',config_key,LEFT(config_value,40) FROM shop_base_config WHERE config_key LIKE 'email_%%';"
        "SELECT 'acct',config_key,LEFT(config_value,40) FROM account_base_config WHERE config_key LIKE 'email_%%';"
    )
    mysql_cmd = (
        "export MYSQL_PWD='%s'; mysql -u%s %s -N -e \"%s\""
        % (pw, u, db, sql.replace('"', '\\"'))
    )

    for label, cmd in [
        ("tables", mysql_cmd),
        ("redis", "redis-cli KEYS '*email_host*' 2>/dev/null | head -5; redis-cli INFO server 2>/dev/null | head -1 || echo no-redis-cli"),
        ("procs", "pgrep -af 'test_smtp' || true"),
        ("openssl", "timeout 10 openssl s_client -connect smtp.qq.com:465 </dev/null 2>&1 | head -5"),
        ("send", "/usr/bin/timeout 35 php56 %s 2>&1 | tail -3" % remote),
    ]:
        print("=== %s ===" % label)
        _, o, e = ssh.exec_command(cmd, timeout=45)
        print(o.read().decode("utf-8", "ignore")[:2000])
        er = e.read().decode("utf-8", "ignore")
        if er.strip():
            print("[stderr]", er[:500])

    ssh.close()


if __name__ == "__main__":
    main()