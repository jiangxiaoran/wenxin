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
python - <<'PY'
# -*- coding: utf-8 -*-
import re, pymysql
path="/home/wwwroot/mall-dev/shop/configs/global.ini.php"
text=open(path,"rb").read().decode("utf-8","replace")
# fix broken https//... passport and shop urls in one line form
text2=re.sub(
  r"'passport_app_url'\s*=>\s*'[^']*'",
  "'passport_app_url' => 'http://154.9.226.169:8088/account.php'",
  text)
text2=re.sub(
  r"'shop_app_url'\s*=>\s*'[^']*'",
  "'shop_app_url' => 'http://154.9.226.169:8088/index.php'",
  text2)
# also collapse newlines inside that broken string if regex missed
text2=text2.replace("https//\nwww.wenxinkj.top/account.php","http://154.9.226.169:8088/account.php")
text2=text2.replace("https//www.wenxinkj.top/account.php","http://154.9.226.169:8088/account.php")
open(path,"wb").write(text2.encode("utf-8"))
i=text2.find("passport_app_url")
print(text2[i:i+120])

c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",charset="utf8",autocommit=True)
cur=c.cursor()
cur.execute("SELECT config_key,config_value FROM admin_base_config WHERE config_value LIKE %s OR config_value LIKE %s",("%8080%","%storesystem%"))
print("db leftovers", cur.fetchall())
cur.execute("UPDATE admin_base_config SET config_value=%s WHERE config_key=%s",
 ("http://154.9.226.169:8088/account.php","passport_app_url"))
print("passport rows", cur.rowcount)
c.close()
PY

# find where 8080 may be cached on disk
grep -R "8080" /home/wwwroot/mall-dev/shop/data/cache 2>/dev/null | head -5 || true
grep -R "8080" /home/wwwroot/mall-dev/shop/configs 2>/dev/null | head -10 || true
rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/shop_admin/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true

# redis flush fix
python - <<'PY'
import socket
s=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print(repr(s.recv(32)))
for db in range(4):
  s.sendall("SELECT %d\r\n"%db); print(repr(s.recv(32)))
  s.sendall("FLUSHDB\r\n"); print(repr(s.recv(32)))
s.close()
PY

systemctl restart php56-php-fpm
sleep 1

echo "=== hop2 ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -D - -o /dev/null \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php" | tr -d "\r" | grep -i location

echo "=== account login page ==="
curl -sS --max-time 30 -H "Host: 154.9.226.169:8088" -L -c /tmp/ck -b /tmp/ck \
  -o /tmp/acc.html -w "code=%{http_code} url=%{url_effective} size=%{size_download}\n" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=index&typ=e&from=shop&callback=http%3A%2F%2F154.9.226.169%3A8088%2Fadministrator.php"
grep -oE "<title>[^<]+</title>" /tmp/acc.html | head
grep -n "user_account\|user_password\|登录" /tmp/acc.html | head -15

echo "=== login post ==="
curl -sS --max-time 30 -H "Host: 154.9.226.169:8088" -H "X-Requested-With: XMLHttpRequest" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -c /tmp/ck -b /tmp/ck \
  --data-urlencode "user_account=admin" --data-urlencode "user_password=admin123456" \
  -o /tmp/login.json -w "code=%{http_code}\n" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=login&typ=json"
head -c 500 /tmp/login.json; echo
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_global_passport.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_global_passport.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:8000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
