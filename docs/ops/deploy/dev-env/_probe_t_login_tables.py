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
    "SELECT user_id FROM account_user_login WHERE user_id IN (10002,10707,10708)",
    "SELECT user_id FROM account_user_info WHERE user_id IN (10002,10707,10708)",
    "SELECT user_id,user_resource_points FROM account_user_resource WHERE user_id IN (10002,10707,10708)",
]
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
for sql in sqls:
    cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
    _, o, _ = ssh.exec_command(cmd)
    print(sql.split()[0], o.read().decode())
ssh.close()