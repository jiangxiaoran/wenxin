# -*- coding: utf-8 -*-
"""测站：补齐验收会员 rights_group_id（与 shop 一致）。"""
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()
esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
sql = "UPDATE account_user_base SET rights_group_id=1,user_level_id=1 WHERE user_id IN (10707,10708)"
cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
_, o, _ = ssh.exec_command(cmd)
print(o.read().decode())
ssh.close()