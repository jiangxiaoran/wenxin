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
remote = "/tmp/_seed_t_svc_accounts.php"
sftp.put(str(ROOT / "docs/ops/deploy/dev-env/_seed_t_svc_accounts.php"), remote)
sftp.close()
pass_esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\"'\"'")
_, o, e = ssh.exec_command("SVC_DB_PASS='%s' /usr/bin/php56 %s" % (pass_esc, remote), timeout=60)
print(o.read().decode())
print(e.read().decode()[-500:])
ssh.close()