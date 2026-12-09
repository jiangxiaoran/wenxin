# -*- coding: utf-8 -*-
import sys
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()
acct = sys.argv[1] if len(sys.argv) > 1 else "18881486058"
pwd = sys.argv[2] if len(sys.argv) > 2 else "svcTech123456"
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
sftp = ssh.open_sftp()
remote = "/tmp/_cli_do_login.php"
sftp.put(str(ROOT / "docs/ops/deploy/dev-env/_cli_do_login.php"), remote)
sftp.close()
cmd = "/usr/bin/php56 %s %s %s 2>&1" % (remote, acct, pwd)
_, o, e = ssh.exec_command(cmd, timeout=120)
print(o.read().decode("utf-8", "ignore")[-3000:])
ssh.close()