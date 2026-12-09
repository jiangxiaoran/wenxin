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
remote = r'''
HOST="Host: 154.9.226.169:8088"
BASE="http://127.0.0.1:8088"
rm -f /tmp/adm.ck

echo "=== follow login page ==="
curl -sS -L --max-time 40 -H "$HOST" -c /tmp/adm.ck -b /tmp/adm.ck \
  -o /tmp/login.html -w "code=%{http_code} url=%{url_effective} size=%{size_download}\n" \
  "$BASE/administrator.php"
grep -oE "<title>[^<]+</title>" /tmp/login.html | head
grep -nE "user_account|user_password|verify|captcha|rand_key|login" /tmp/login.html | head -40
echo "=== cookies ==="
cat /tmp/adm.ck

echo "=== POST login json ==="
curl -sS --max-time 40 -H "$HOST" -H "X-Requested-With: XMLHttpRequest" \
  -c /tmp/adm.ck -b /tmp/adm.ck \
  -d "user_account=admin&user_password=admin123456" \
  -D /tmp/l1.hdr -o /tmp/l1.body -w "code=%{http_code}\n" \
  "$BASE/administrator.php?ctl=Login&met=login&typ=json"
echo "HDR:"; head -30 /tmp/l1.hdr
echo "BODY:"; head -c 800 /tmp/l1.body; echo

echo "=== POST login typ=e ==="
curl -sS --max-time 40 -H "$HOST" \
  -c /tmp/adm.ck -b /tmp/adm.ck \
  -d "user_account=admin&user_password=admin123456" \
  -D /tmp/l2.hdr -o /tmp/l2.body -w "code=%{http_code}\n" \
  "$BASE/administrator.php?ctl=Login&met=login&typ=e"
echo "HDR:"; head -30 /tmp/l2.hdr
echo "BODY:"; head -c 500 /tmp/l2.body; echo

echo "=== try password 111111 ==="
curl -sS --max-time 40 -H "$HOST" -H "X-Requested-With: XMLHttpRequest" \
  -c /tmp/adm.ck -b /tmp/adm.ck \
  -d "user_account=admin&user_password=111111" \
  -o /tmp/l3.body -w "code=%{http_code}\n" \
  "$BASE/administrator.php?ctl=Login&met=login&typ=json"
head -c 500 /tmp/l3.body; echo

echo "=== nginx err ==="
tail -20 /etc/nginx/logs/mall_dev_error.log
echo "=== shop_admin log ==="
tail -c 2000 /home/wwwroot/mall-dev/shop_admin/data/logs/default.log 2>/dev/null || ls /home/wwwroot/mall-dev/shop_admin/data/logs 2>/dev/null | head
'''
sftp = c.open_sftp()
with sftp.file('/tmp/debug_admin_login2.sh', 'w') as f:
    f.write(remote)
sftp.close()
_, o, e = c.exec_command('bash /tmp/debug_admin_login2.sh', timeout=180)
print(o.read().decode('utf-8', 'replace')[:10000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
