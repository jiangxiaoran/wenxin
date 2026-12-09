# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()

cmd = (
    "curl -s -X POST 'http://127.0.0.1/account.php?ctl=Login&met=doLogin&typ=json' "
    "-d 'user_account=18881486058&user_password=svcTech123456' ; echo ; "
    "curl -s -X POST 'http://127.0.0.1/account.php?ctl=Login&met=doLogin&typ=json' "
    "-d 'user_account=17710605996&user_password=svcUser123456' ; echo ; "
    "curl -s -X POST 'http://127.0.0.1/account.php?ctl=Login&met=doLogin&typ=json' "
    "-d 'user_account=shop&user_password=123456'"
)
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
_, o, e = ssh.exec_command(cmd, timeout=30)
print(o.read().decode("utf-8", "ignore"))
ssh.close()