# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()
esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
sqls = [
    "SELECT user_id,HEX(user_account),user_account,user_salt,user_password,user_state FROM account_user_base WHERE user_account IN ('18881486058','17710605996','shop')",
    "SELECT COUNT(*) c FROM account_user_base WHERE user_account='18881486058'",
    "SELECT user_id,bind_id,bind_type FROM account_user_bind_connect WHERE bind_id IN ('18881486058','17710605996')",
]
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
for sql in sqls:
    cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
    _, o, e = ssh.exec_command(cmd)
    print(o.read().decode())
ssh.close()