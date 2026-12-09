# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(
    '154.9.226.169', username='root', password=os.environ['OPS_SSH_PASS'],
    timeout=20, allow_agent=False, look_for_keys=False,
)
script = r'''
set -e
HOST='Host: 154.9.226.169:8088'
BASE='http://127.0.0.1:8088'

echo "=== admin page ==="
curl -sS --max-time 30 -H "$HOST" -D /tmp/adm.hdr -o /tmp/adm.html -w 'code=%{http_code} size=%{size_download}\n' "$BASE/administrator.php"
head -20 /tmp/adm.hdr
grep -oE 'ctl=[A-Za-z_]+|met=[A-Za-z_]+|login|Login|passport|verify|captcha' /tmp/adm.html | sort | uniq -c | sort -rn | head -30
echo "--- title ---"
grep -oE '<title>[^<]+</title>' /tmp/adm.html | head
echo "--- forms/actions ---"
grep -oE 'action="[^"]+"' /tmp/adm.html | head -20
grep -oE 'administrator\.php[^"<> ]+' /tmp/adm.html | head -20

echo "=== try login post common patterns ==="
# ZeroPHP admin login often: index.php?ctl=Login&met=login or account Login
for URL in \
  "$BASE/administrator.php?ctl=Login&met=login&typ=json" \
  "$BASE/administrator.php?ctl=Login&met=login&typ=e" \
  "$BASE/administrator.php?ctl=Index&met=login&typ=json" \
  "$BASE/account.php?ctl=Login&met=login&typ=json" \
  "$BASE/index.php?ctl=Login&met=login&typ=json"
 do
  echo "POST $URL"
  curl -sS --max-time 25 -H "$HOST" -H 'Content-Type: application/x-www-form-urlencoded' \
    -c /tmp/adm.ck -b /tmp/adm.ck \
    -d 'user_account=admin&user_password=admin123456&user_name=admin&password=admin123456' \
    -D /tmp/login.hdr -o /tmp/login.body -w ' http=%{http_code}\n' "$URL" || echo fail
  head -c 400 /tmp/login.body; echo
  grep -iE 'Location:|Set-Cookie:' /tmp/login.hdr | head -10
done

echo "=== recent errors ==="
tail -30 /etc/nginx/logs/mall_dev_error.log
echo "=== default.log ==="
tail -c 2500 /home/wwwroot/mall-dev/shop/data/logs/default.log
echo
echo "=== shop_admin logs ==="
ls -lt /home/wwwroot/mall-dev/shop_admin/data/logs 2>/dev/null | head -5
tail -c 2000 $(ls -t /home/wwwroot/mall-dev/shop_admin/data/logs/*.log 2>/dev/null | head -1) 2>/dev/null || true

echo "=== tunnel mysql ==="
python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=5)
cur=c.cursor(); cur.execute("SELECT user_id,user_account,user_state,user_is_admin,rights_group_id FROM account_user_base WHERE user_account='admin'")
print(cur.fetchone()); c.close()
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/debug_admin_login.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/debug_admin_login.sh', timeout=180)
print(o.read().decode('utf-8', 'replace')[:12000])
print(e.read().decode('utf-8', 'replace')[:2000])
c.close()
