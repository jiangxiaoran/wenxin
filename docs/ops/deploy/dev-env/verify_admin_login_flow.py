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
# also fix pay url
python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",charset="utf8",autocommit=True)
cur=c.cursor()
cur.execute("UPDATE admin_base_config SET config_value=%s WHERE config_key=%s",
            ("http://154.9.226.169:8088/account.php?mdu=pay","pay_app_url"))
print("pay", cur.rowcount)
c.close()
PY
rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/shop_admin/data/cache/* 2>/dev/null || true

echo "=== hop1 admin ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -D /tmp/h1 -o /dev/null \
  "http://127.0.0.1:8088/administrator.php"
grep -i Location /tmp/h1

echo "=== hop2 Login met=login ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -D /tmp/h2 -o /dev/null \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php"
grep -i Location /tmp/h2

LOC=$(grep -i "^Location:" /tmp/h2 | awk "{print \$2}" | tr -d "\r")
echo "LOC=$LOC"
# rewrite host to local for curl
LOC2=$(echo "$LOC" | sed "s#http://154.9.226.169:8088#http://127.0.0.1:8088#")
echo "=== hop3 account login page ==="
curl -sS -L --max-time 40 -H "Host: 154.9.226.169:8088" -c /tmp/ck -b /tmp/ck \
  -o /tmp/acc.html -w "code=%{http_code} url=%{url_effective} size=%{size_download}\n" "$LOC2"
grep -oE "<title>[^<]+</title>" /tmp/acc.html | head
grep -nE "user_account|user_password|登录" /tmp/acc.html | head -20

echo "=== POST account login ==="
curl -sS --max-time 40 -H "Host: 154.9.226.169:8088" -H "X-Requested-With: XMLHttpRequest" \
  -c /tmp/ck -b /tmp/ck \
  -d "user_account=admin&user_password=admin123456" \
  -D /tmp/plog.hdr -o /tmp/plog.body -w "code=%{http_code}\n" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=login&typ=json"
head -c 600 /tmp/plog.body; echo
grep -iE "Location:|Set-Cookie:" /tmp/plog.hdr | head -15
'''
sftp = c.open_sftp()
with sftp.file('/tmp/verify_admin_login_flow.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/verify_admin_login_flow.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:8000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
