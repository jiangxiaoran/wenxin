# -*- coding: utf-8 -*-
"""测站：全额退款但 order_status 未关闭的历史单纠正一次。"""
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()
esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
sql = (
    "UPDATE svc_order SET order_status='CANCELLED', updated_at=NOW() "
    "WHERE pay_status='REFUNDED' AND order_status NOT IN ('COMPLETED','CANCELLED'); "
    "SELECT COUNT(*) AS cnt FROM svc_order WHERE pay_status='REFUNDED'"
)
cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql)
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)
_, o, _ = ssh.exec_command(cmd)
print(o.read().decode())
ssh.close()