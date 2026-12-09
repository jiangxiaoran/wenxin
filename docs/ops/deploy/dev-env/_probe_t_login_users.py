# -*- coding: utf-8 -*-
"""只读：测站常用测试账号 + 下过服务单的用户（不含密码）。"""
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]
sec = {}
for ln in (ROOT / "docs/ops/deploy/dev-env/.secrets.local").read_text(encoding="utf-8").splitlines():
    if "=" in ln and not ln.strip().startswith("#"):
        k, v = ln.split("=", 1)
        sec[k.strip()] = v.strip()

db = sec["TEST_SERVER_MYSQL_DB"]
u, p = sec["TEST_SERVER_MYSQL_USER"], sec["TEST_SERVER_MYSQL_PASS"]
esc = p.replace("'", "'\\''")


def mysql_q(sql):
    return "mysql -u%s -p'%s' %s -e \"%s\"" % (u, esc, db, sql.replace('"', '\\"'))


ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=25)

queries = [
    (
        "SVC_ORDER_USERS",
        "SELECT o.user_id,b.user_account,b.user_nickname,IFNULL(m.user_mobile,'') mob "
        "FROM svc_order o "
        "JOIN account_user_base b ON b.user_id=o.user_id "
        "LEFT JOIN account_user_bind_mobile m ON m.user_id=o.user_id "
        "GROUP BY o.user_id LIMIT 10",
    ),
    (
        "RECENT_USERS",
        "SELECT b.user_id,b.user_account,b.user_nickname,IFNULL(m.user_mobile,'') mob "
        "FROM account_user_base b "
        "LEFT JOIN account_user_bind_mobile m ON m.user_id=b.user_id "
        "WHERE b.user_id NOT IN (10001,10707) AND b.user_is_admin=0 "
        "ORDER BY b.user_id DESC LIMIT 12",
    ),
]

for title, sql in queries:
    print("\n=== %s ===" % title)
    _, stdout, stderr = ssh.exec_command(mysql_q(sql), timeout=60)
    print(stdout.read().decode("utf-8", "ignore"))
    err = stderr.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err[-500:])

ssh.close()