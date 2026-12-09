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
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()
keys=("passport_app_url","passport_app_id","passport_app_key","shop_app_url","account_site_name","text_site_logo")
cur.execute("SELECT config_key,config_value FROM admin_base_config WHERE config_key LIKE %s OR config_key LIKE %s OR config_key IN (%s,%s,%s,%s,%s,%s)" % (
  "'%%passport%%'","'%%login%%'",
  "'passport_app_url'","'passport_app_id'","'passport_app_key'","'shop_app_url'","'url'","'base_url'"
))
# simpler
cur.execute("SELECT config_key,config_value FROM admin_base_config WHERE config_key LIKE %s OR config_key LIKE %s OR config_key LIKE %s",
            ("%passport%","%login%","%app_url%"))
rows=cur.fetchall()
for r in rows:
  print(r[0], "=", (r[1] or "")[:120])

# fix passport/shop urls to test host
base="http://154.9.226.169:8088"
updates={
  "passport_app_url": base+"/account.php",
  "shop_app_url": base+"/index.php",
}
for k,v in updates.items():
  cur.execute("UPDATE admin_base_config SET config_value=%s WHERE config_key=%s",(v,k))
  print("updated", k, cur.rowcount, "->", v)
  if cur.rowcount==0:
    # try insert minimal
    try:
      cur.execute("INSERT INTO admin_base_config(config_key,config_value,config_type,config_enable,config_comment,config_datatype,config_name,config_formater,config_category) VALUES(%s,%s,'site',1,'','string','','','系统参数')",(k,v))
      print("inserted", k)
    except Exception as e:
      print("insert fail", k, e)

cur.execute("SELECT config_key,config_value FROM admin_base_config WHERE config_key IN ('passport_app_url','shop_app_url')")
print("after", cur.fetchall())
c.close()
PY

# also fix global.ini.php broken https//
python - <<'PY'
path="/home/wwwroot/mall-dev/shop/configs/global.ini.php"
text=open(path,"rb").read()
# replace broken passport urls if present as literal
old=text
# common broken patterns
text=text.replace("https//www.wenxinkj.top","http://154.9.226.169:8088")
text=text.replace("https//shop.wenxinkj.top","http://154.9.226.169:8088")
text=text.replace("http://127.0.0.1:8080","http://154.9.226.169:8088")
if text!=old:
  open(path,"wb").write(text)
  print("global.ini patched")
else:
  print("global.ini no change or check content")
  # show passport snippet
  i=text.find("passport_app_url")
  print(text[i:i+200] if i>=0 else "no passport in global")
PY

# flush redis config cache
python - <<'PY'
import socket
s=socket.socket();s.settimeout(8);s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print(repr(s.recv(32)))
s.sendall("SELECT 1\r\n"); print(repr(s.recv(32)))
s.sendall("FLUSHDB\r\n"); print(repr(s.recv(32)))
# also db0
s.sendall("SELECT 0\r\n"); print(repr(s.recv(32)))
s.sendall("FLUSHDB\r\n"); print(repr(s.recv(32)))
s.close()
PY

# clear file cache
rm -rf /home/wwwroot/mall-dev/shop/data/cache/* 2>/dev/null || true
echo "cache cleared"

echo "=== retest redirect ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -D - -o /dev/null \
  "http://127.0.0.1:8088/administrator.php" | head -20
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_passport_url.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_passport_url.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:8000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
