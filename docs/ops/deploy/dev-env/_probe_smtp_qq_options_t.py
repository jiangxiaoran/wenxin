# -*- coding: utf-8 -*-
from __future__ import print_function
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
import os

ADDR = os.environ.get("TEST_SMTP_ADDR", "380753075@qq.com")
PASS = os.environ.get("TEST_SMTP_PASS", "")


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
    if not PASS:
        print("Set env TEST_SMTP_PASS=授权码")
        return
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
include_once '%s/libraries/PHPMailer/PHPMailer/PHPMailerAutoload.php';
$opt = array('ssl'=>array('verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true));
function try_send($host,$port,$sec,$user,$pass,$to) {
    global $opt;
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Timeout = 25;
    $mail->SMTPOptions = $opt;
    $mail->Host = $host;
    $mail->Port = $port;
    $mail->SMTPSecure = $sec;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($user, 'test');
    $mail->addAddress($to);
    $mail->Subject = 'raw phpmailer';
    $mail->Body = date('c');
    $t0 = microtime(true);
    try {
        $mail->send();
        return array('ok'=>true,'sec'=>round(microtime(true)-$t0,2),'combo'=>"$host:$port/$sec");
    } catch (Exception $e) {
        return array('ok'=>false,'sec'=>round(microtime(true)-$t0,2),'combo'=>"$host:$port/$sec",'err'=>$e->getMessage());
    }
}
$user = '%s';
$pass = '%s';
$to = '%s';
$rows = array();
$rows[] = try_send('smtp.qq.com', 465, 'ssl', $user, $pass, $to);
$rows[] = try_send('smtp.qq.com', 587, 'tls', $user, $pass, $to);
echo json_encode($rows);
""" % (
        "/home/wwwroot/default",
        ADDR,
        PASS,
        ADDR,
    )

    remote = "/tmp/test_smtp_raw.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()

    _, o, e = ssh.exec_command("/usr/bin/timeout 70 php56 %s 2>&1" % remote, timeout=80)
    print(o.read().decode("utf-8", "ignore"))
    ssh.close()


if __name__ == "__main__":
    main()