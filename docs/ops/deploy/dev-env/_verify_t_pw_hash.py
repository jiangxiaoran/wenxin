# -*- coding: utf-8 -*-
import hashlib
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()
esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
sql = "SELECT user_id,user_account,user_salt,user_password,user_state FROM account_user_base WHERE user_id IN (10707,10708)"
cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
_, o, _ = ssh.exec_command(cmd, timeout=30)
print(o.read().decode())

def hpw(salt, plain):
    inner = hashlib.md5(plain.encode()).hexdigest()
    return hashlib.md5((salt + inner).encode()).hexdigest()

# paste salts from output manually in next run
ssh.close()