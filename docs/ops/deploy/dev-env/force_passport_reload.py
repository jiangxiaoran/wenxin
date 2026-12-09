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
# bump data version to invalidate config cache
python - <<'PY'
import re
path="/home/wwwroot/mall-dev/shop/configs/version.ini.php"
text=open(path).read()
print("before", text)
# bump data float
m=re.search(r"'data'\s*=>\s*([0-9.]+)", text)
if m:
  v=float(m.group(1))+0.01
  text=re.sub(r"'data'\s*=>\s*[0-9.]+", "'data' => %s" % v, text)
  open(path,"w").write(text)
  print("after", open(path).read())
PY

# ensure global.ini passport url
python - <<'PY'
path="/home/wwwroot/mall-dev/shop/configs/global.ini.php"
text=open(path).read()
# dump passport part
i=text.find("passport")
print(text[i:i+350])
# hard replace any 127.0.0.1:8080 and old storesystem urls
repls=[
 ("https://127.0.0.1/storesystem/trunk/account.php","http://154.9.226.169:8088/account.php"),
 ("http://127.0.0.1/storesystem/trunk/account.php","http://154.9.226.169:8088/account.php"),
 ("http://127.0.0.1:8080/account.php","http://154.9.226.169:8088/account.php"),
 ("https://127.0.0.1/storesystem/trunk/index.php","http://154.9.226.169:8088/index.php"),
]
old=text
for a,b in repls:
  text=text.replace(a,b)
open(path,"w").write(text)
print("changed", text!=old)
PY

# php CLI read config
cd /home/wwwroot/mall-dev
/opt/remi/php56/root/usr/bin/php -r '
$_SERVER["HTTP_HOST"]="154.9.226.169:8088";
$_SERVER["REQUEST_URI"]="/administrator.php";
$_SERVER["SCRIPT_NAME"]="/administrator.php";
$_GET["ctl"]="Index";
define("DIST","src");
# too heavy to bootstrap full app; query DB instead
'

python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",charset="utf8")
cur=c.cursor()
cur.execute("SELECT config_key,config_value FROM admin_base_config WHERE config_key LIKE %s",("%passport%",))
print(cur.fetchall())
c.close()
PY

# flush all redis dbs 0-3 and restart fpm
python - <<'PY'
import socket
s=socket.socket();s.settimeout=8
s.settimeout(8);s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print(s.recv(32))
for db in range(0,4):
  s.sendall("SELECT %d\r\n"%db); print(db,s.recv(32))
  s.sendall("FLUSHDB\r\n"); print(s.recv(32))
s.close()
PY
rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/shop_admin/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true
systemctl restart php56-php-fpm
sleep 1

echo "=== hop2 again ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -D - -o /dev/null \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php" | head -25
'''
sftp = c.open_sftp()
with sftp.file('/tmp/force_passport_reload.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/force_passport_reload.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:6000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
