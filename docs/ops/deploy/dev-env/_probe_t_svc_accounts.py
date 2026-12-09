# -*- coding: utf-8 -*-
"""只读：拉测站上门服务技师/管理员账号与配置。"""
from pathlib import Path
import paramiko

ROOT = Path(__file__).resolve().parents[4]  # repo root: .../code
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
    ("TECH", "SELECT t.id AS tech_id,t.user_id,t.real_name,t.mobile,t.audit_status,t.work_status,u.user_account FROM svc_technician t LEFT JOIN account_user_base u ON u.user_id=t.user_id WHERE t.deleted_at IS NULL"),
    ("ADMIN", "SELECT u.user_id,u.user_account,u.user_nickname,IFNULL(m.user_mobile,'') AS mobile,u.user_is_admin FROM account_user_base u LEFT JOIN account_user_bind_mobile m ON m.user_id=u.user_id WHERE u.user_is_admin=1 ORDER BY u.user_id LIMIT 15"),
    ("USER10707", "SELECT u.user_id,u.user_account,u.user_nickname,m.user_mobile FROM account_user_base u LEFT JOIN account_user_bind_mobile m ON m.user_id=u.user_id WHERE u.user_id=10707"),
    ("ORDERS", "SELECT COUNT(*) AS svc_orders, SUM(pay_status='PAID') paid FROM svc_order"),
    ("MOBILE_USERS", "SELECT u.user_id,u.user_account,m.user_mobile FROM account_user_bind_mobile m JOIN account_user_base u ON u.user_id=m.user_id WHERE m.user_mobile IN ('13800138000','13900000001','18881486058') OR u.user_id NOT IN (10707,10001) ORDER BY m.bind_id DESC LIMIT 8"),
    ("DEMO_ITEMS", "SELECT id,service_code,service_name,onsite_quote_enabled,base_price/100 AS yuan FROM svc_item WHERE deleted_at IS NULL AND status='ON_SALE' ORDER BY id LIMIT 12"),
    ("MENU", "SELECT menu_id,menu_name FROM admin_base_menu WHERE menu_id>=92000 AND menu_id<92100 ORDER BY menu_id"),
    ("TABLES", "SELECT COUNT(*) AS svc_table_count FROM information_schema.tables WHERE table_schema='wfwx' AND table_name LIKE 'svc_%'"),
]

for name, sql in queries:
    _, stdout, stderr = ssh.exec_command(mysql_q(sql), timeout=45)
    print("\n=== %s ===\n%s" % (name, stdout.read().decode("utf-8", "ignore")))
    err = stderr.read().decode("utf-8", "ignore").strip()
    if err and "Warning" not in err:
        print("[stderr]", err[-400:])

_, stdout, _ = ssh.exec_command("cat /home/wwwroot/default/shop/modules/service/config/mvp.json 2>/dev/null", timeout=15)
print("\n=== mvp.json (T) ===\n", stdout.read().decode("utf-8", "ignore"))

for label, cmd in [
    ("WAP", "test -f /home/wwwroot/default/wap/index.html && echo HAS_WAP || echo NO_WAP; ls -d /home/wwwroot/default/uniapp 2>/dev/null || echo NO_UNIAPP_DIR"),
    (
        "URL_CFG",
        mysql_q(
            "SELECT config_key,LEFT(config_value,100) v FROM shop_base_config "
            "WHERE config_key IN ('shop_app_url','wap_app_url','passport_app_url','site_url') OR config_key LIKE '%app_url%'"
        ),
    ),
]:
    _, stdout, stderr = ssh.exec_command(cmd, timeout=45)
    print("\n=== %s ===\n%s" % (label, stdout.read().decode("utf-8", "ignore")))

ssh.close()