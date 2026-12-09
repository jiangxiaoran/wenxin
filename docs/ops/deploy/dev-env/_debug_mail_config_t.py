# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko
import json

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

    php = r"""<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
Base_ConfigModel::incDataVersionIni();
$keys = array('email_host','email_port','email_secure','email_addr','email_pass','email_debug');
$cfg = array();
foreach ($keys as $k) {
    $v = Base_ConfigModel::getConfig($k);
    if ($k === 'email_pass') $v = str_repeat('*', strlen($v));
    $cfg[$k] = $v;
}
include_once LIB_PATH . '/PHPMailer/PHPMailer/PHPMailerAutoload.php';
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Timeout = 15;
$mail->SMTPOptions = array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
$mail->Host = $cfg['email_host'];
$mail->Port = intval($cfg['email_port']);
$mail->SMTPSecure = $cfg['email_secure'];
$mail->SMTPAuth = true;
$mail->Username = $cfg['email_addr'];
$mail->Password = Base_ConfigModel::getConfig('email_pass');
$t0 = microtime(true);
try {
    $mail->smtpConnect();
    $mail->smtpClose();
    $cfg['smtpConnect'] = array('ok'=>true,'sec'=>round(microtime(true)-$t0,2));
} catch (Exception $e) {
    $cfg['smtpConnect'] = array('ok'=>false,'sec'=>round(microtime(true)-$t0,2),'err'=>$e->getMessage());
}
echo json_encode($cfg, JSON_UNESCAPED_UNICODE);
""" % REMOTE_ROOT

    remote = "/tmp/debug_mail_cfg.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()

    _, o, _ = ssh.exec_command(
        "/usr/bin/timeout 25 php56 %s 2>/dev/null | tail -1" % remote,
        timeout=35,
    )
    line = o.read().decode("utf-8", "ignore").strip()
    print(line)
    try:
        print(json.dumps(json.loads(line), indent=2, ensure_ascii=False))
    except Exception:
        pass

    _, o, _ = ssh.exec_command(
        "find %s/shop/data -name '*email_host*' 2>/dev/null | head -5" % REMOTE_ROOT,
        timeout=30,
    )
    print("cache files:", o.read().decode("utf-8", "ignore"))

    ssh.close()


if __name__ == "__main__":
    main()