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
# Dump exact passport from global.ini via php include
php -r '
$g=include "/home/wwwroot/mall-dev/shop/configs/global.ini.php";
var_export($g["passport"]);
echo "\n";
'

echo "=== grep 8080 everywhere under mall-dev (configs+cache+data) ==="
grep -R "127.0.0.1:8080" /home/wwwroot/mall-dev/shop/configs /home/wwwroot/mall-dev/account/configs /home/wwwroot/mall-dev/shop/data /home/wwwroot/mall-dev/account/data 2>/dev/null | head -30 || true
grep -R "127.0.0.1:8080" /home/wwwroot/mall-dev --include="*.php" --include="*.ini" --include="*.json" --include="*.ser" 2>/dev/null | head -40 || true

echo "=== memcached? ==="
php -r 'if(class_exists("Memcached")){$m=new Memcached();$m->addServer("127.0.0.1",11211);echo "keys try\n";} elseif(class_exists("Memcache")){echo "Memcache\n";$m=new Memcache();@$m->connect("127.0.0.1",11211); echo "ok\n";} else echo "no memcache ext\n";'

# Find Base_ConfigModel definition used by shop
echo "=== Base_ConfigModel files ==="
find /home/wwwroot/mall-dev -name "ConfigModel.php" 2>/dev/null | head
grep -R "function getLoginUrl" /home/wwwroot/mall-dev --include="*.php" 2>/dev/null | head -10

# Create probe via administrator bootstrap is hard; instead add temporary debug in Login by wrapping with a standalone that loads shop app
# Simpler: use strings on LoginCtl and check Zero_Registry config

# Check if getConfig reads from Redis with password - read cache.ini redis password / dbName for base
python - <<'PY'
import re
p="/home/wwwroot/mall-dev/shop/configs/cache.ini.php"
text=open(p).read()
# print base and default sections around dbName/password
for m in re.finditer(r"\$config_cache\['(?:base|default|redis)'\].{0,400}", text, re.S):
  print("---")
  print(m.group(0)[:400])
print("PASSWORD LINES:")
for i,l in enumerate(text.splitlines(),1):
  if "password" in l.lower() or "dbName" in l or "47.94" in l or "6380" in l or "6379" in l:
    print(i, l.strip()[:120])
PY

# Check redis connection from PHP redis extension used by app - maybe uses redis.ini password and db
php -r '
$r=include "/home/wwwroot/mall-dev/shop/configs/redis.ini.php";
var_export($r);
echo "\n";
'

# Direct redis DB1 write test - maybe shop writes to different key prefix
# Also scan ALL redis dbs for 8080 after a login hop
python - <<'PY'
import socket,re,subprocess
# trigger hop2
subprocess.call(["curl","-sS","-o","/dev/null","--max-time","15","-H","Host: 154.9.226.169:8088",
 "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php"])

s=socket.socket(); s.settimeout(5); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print("a",s.recv(32))
for db in range(0,8):
  s.sendall("SELECT %d\r\n"%db); s.recv(32)
  # KEYS *8080* wont work; scan all keys for 8080 in value - limited
  s.settimeout(3)
  s.sendall("KEYS *\r\n")
  buf=b""
  try:
    while True:
      c=s.recv(65536)
      if not c: break
      buf+=c
  except Exception:
    pass
  keys=re.findall(r"\$\d+\r\n([^\r\n]+)", buf.decode("utf-8","replace"))
  hits=[]
  for k in keys[:500]:
    s.sendall("GET %s\r\n"%k)
    s.settimeout(1.5)
    vb=b""
    try:
      while True:
        c=s.recv(65536)
        if not c: break
        vb+=c
        if vb.startswith(b"$"):
          first,rest=vb.split(b"\r\n",1)
          n=int(first[1:])
          if n<0 or len(rest)>=n+2: break
        elif vb.startswith((b"+",b"-",b":")) and b"\r\n" in vb:
          break
    except Exception:
      pass
    if "127.0.0.1:8080" in vb:
      hits.append(k)
  print("DB",db,"keys",len(keys),"8080_hits",hits[:10])
s.close()
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/probe_get_login_url.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/probe_get_login_url.sh', timeout=180)
print(o.read().decode('utf-8', 'replace')[:12000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
