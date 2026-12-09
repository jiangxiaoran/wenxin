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
from __future__ import print_function
import pymysql, socket, re, subprocess

c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()

# find all base_config-like tables
cur.execute("SHOW TABLES LIKE %s",("%base_config%",))
print("tables", cur.fetchall())

for t in ["account_base_config","admin_base_config","shop_base_config","base_config"]:
  try:
    cur.execute("SELECT config_key,config_value FROM `%s` WHERE config_key LIKE %%s OR config_value LIKE %%s"%t, ("%passport%","%8080%"))
    rows=cur.fetchall()
    if rows:
      print("TABLE", t)
      for r in rows:
        print(" ", r[0], r[1][:80] if r[1] else r[1])
  except Exception as e:
    print("skip", t, e)

# Fix account_base_config (TABLE_ACCOUNT_PREFIX=account_)
updates={
  "passport_app_url":"http://154.9.226.169:8088/account.php",
  "shop_app_url":"http://154.9.226.169:8088/index.php",
}
# also any url containing 8080 or storesystem or wenxinkj host that should be test
cur.execute("SELECT config_key,config_value FROM account_base_config WHERE config_value LIKE %s OR config_value LIKE %s OR config_key LIKE %s",
 ("%8080%","%app_url%","%passport%"))
print("account before:")
for r in cur.fetchall():
  print(" ", r[0], (r[1] or "")[:100])

for k,v in updates.items():
  cur.execute("UPDATE account_base_config SET config_value=%s WHERE config_key=%s",(v,k))
  print("upd", k, cur.rowcount)
  if cur.rowcount==0:
    # try insert minimal
    try:
      cur.execute("INSERT INTO account_base_config(config_key,config_value,config_type,config_enable,config_comment,config_datatype,config_name,config_formater,config_category) VALUES(%s,%s,'passport',1,'','string','','','基础参数')",(k,v))
      print("ins", k, cur.rowcount)
    except Exception as e:
      print("ins fail", k, e)

cur.execute("SELECT config_key,config_value FROM account_base_config WHERE config_key IN ('passport_app_url','shop_app_url')")
print("account after", cur.fetchall())
c.close()

# clear redis db1 base_config
s=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print(s.recv(32))
s.sendall("SELECT 1\r\n"); print(s.recv(32))
s.sendall("KEYS c|20250527001|base_config|*\r\n")
s.settimeout(2)
buf=b""
try:
  while True:
    ch=s.recv(65536)
    if not ch: break
    buf+=ch
except Exception:
  pass
keys=re.findall(r"\$\d+\r\n([^\r\n]+)", buf.decode("utf-8","replace"))
for k in keys:
  s.sendall("DEL %s\r\n"%k); s.recv(32)
print("cleared db1", len(keys))
# also clear db0 passport if 8080 (prod reload)
s.sendall("SELECT 0\r\n"); s.recv(32)
s.sendall("GET c|20250527001|base_config|basepassport_app_url\r\n")
s.settimeout(2)
buf=b""
try:
  while True:
    ch=s.recv(65536)
    if not ch: break
    buf+=ch
    if buf.startswith(b"$"):
      first,rest=buf.split(b"\r\n",1)
      n=int(first[1:])
      if n<0 or len(rest)>=n+2: break
except Exception:
  pass
if "127.0.0.1:8080" in buf or "154.9.226.169" in buf:
  s.sendall("DEL c|20250527001|base_config|basepassport_app_url\r\n")
  print("del db0 passport", s.recv(32), "was", buf[80:140])
s.close()
PY

rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true
systemctl restart php56-php-fpm 2>/dev/null || systemctl restart php-fpm 2>/dev/null || true
sleep 1

echo "=== hop2 ==="
curl -sS -o /dev/null -D - --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php" | tr -d '\r' | grep -iE 'HTTP/|Location'
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_account_base_config.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_account_base_config.sh', timeout=90)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
