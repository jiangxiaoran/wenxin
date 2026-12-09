# -*- coding: utf-8 -*-
"""只读：测站账号是否设置了可登录密码（不输出密文）。"""
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()

sql = (
    "SELECT user_id,user_account,"
    "IF(user_password IS NULL OR user_password='','EMPTY','SET') AS pwd_flag "
    "FROM account_user_base "
    "WHERE user_id IN (10707,10708,10001,10002) "
    "OR user_account IN ('13321968918','shop','18881486058','17710605996','13800138000')"
)
esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (
    sec["TEST_SERVER_MYSQL_USER"],
    esc,
    sec["TEST_SERVER_MYSQL_DB"],
    sql,
)
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(
    sec["TEST_SERVER_HOST"],
    username=sec["TEST_SERVER_SSH_USER"],
    password=sec["TEST_SERVER_SSH_PASS"],
    timeout=25,
)
_, stdout, stderr = ssh.exec_command(cmd, timeout=30)
print(stdout.read().decode("utf-8", "ignore"))
err = stderr.read().decode("utf-8", "ignore")
if err.strip():
    print("[stderr]", err[-400:])
ssh.close()