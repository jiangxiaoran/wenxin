# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()

php = r"""
<?php
$salt = '20879064276a87fa54a8421';
$pw = 'svcTech123456';
echo 'php_hash=' . md5($salt . md5($pw)) . "\n";
"""

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(
    sec["TEST_SERVER_HOST"],
    username=sec["TEST_SERVER_SSH_USER"],
    password=sec["TEST_SERVER_SSH_PASS"],
    timeout=25,
)
sftp = ssh.open_sftp()
remote = "/tmp/_dbg_login.php"
with sftp.open(remote, "w") as f:
    f.write(php)
sftp.close()
_, stdout, stderr = ssh.exec_command(
    "/usr/bin/php56 %s 2>&1" % remote, timeout=60
)
print(stdout.read().decode("utf-8", "ignore"))
print(stderr.read().decode("utf-8", "ignore")[-800:])
ssh.close()