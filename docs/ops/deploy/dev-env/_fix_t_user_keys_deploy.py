# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
sftp = ssh.open_sftp()
local = ROOT / "docs/ops/deploy/dev-env/_fix_t_user_keys.php"
remote = "/tmp/_fix_t_user_keys.php"
sftp.put(str(local), remote)
sftp.close()
pass_esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
cmd = "SVC_DB_PASS='%s' /usr/bin/php56 %s" % (pass_esc, remote)
_, o, e = ssh.exec_command(cmd, timeout=30)
print(o.read().decode())
err = e.read().decode()
if err.strip():
    print(err)
ssh.close()