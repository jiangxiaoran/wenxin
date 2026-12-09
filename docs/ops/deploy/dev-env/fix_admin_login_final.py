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

# 1) Inspect/fix Redis DB 1 (test env cache) passport key; leave DB 0 alone after restoring if needed
python - <<'PY'
# -*- coding: utf-8 -*-
from __future__ import print_function
import socket, re

HOST="47.94.34.162"
PASS="20030615z"
KEY="c|20250527001|base_config|basepassport_app_url"
GOOD="http://154.9.226.169:8088/account.php"

def cmd(s, command):
    if not isinstance(command, bytes):
        command = command.encode("utf-8")
    s.sendall(command + b"\r\n")
    s.settimeout(2.0)
    buf = b""
    while True:
        try:
            chunk = s.recv(65536)
            if not chunk:
                break
            buf += chunk
            if buf.startswith((b"+", b"-", b":")) and b"\r\n" in buf:
                break
            if buf.startswith(b"$"):
                first, rest = buf.split(b"\r\n", 1)
                n = int(first[1:])
                if n < 0 or len(rest) >= n + 2:
                    break
            if buf.startswith(b"*"):
                continue
        except socket.timeout:
            break
    return buf

s = socket.socket(); s.settimeout(8); s.connect((HOST, 6379))
print("AUTH", cmd(s, "AUTH " + PASS)[:20])

for db in (0, 1, 2):
    print("==== DB", db)
    print(cmd(s, "SELECT %d" % db)[:20])
    val = cmd(s, "GET " + KEY)
    print("passport", val[:220].replace("\r","\\r").replace("\n","\\n"))
    # list any 8080 keys in this db among base_config
    raw = cmd(s, "KEYS c|20250527001|base_config|*")
    keys = re.findall(r"\$\d+\r\n([^\r\n]+)", raw.decode("utf-8","replace"))
    print("base_config count", len(keys))
    for k in keys:
        v = cmd(s, "GET " + k)
        if "8080" in v or "154.9.226.169" in v:
            print(" ", k, "=>", ("8080" in v and "HAS_8080" or "HAS_154"), v[50:120])

# Fix test DB1: delete passport key so it reloads from test MySQL
print(cmd(s, "SELECT 1")[:20])
print("DEL db1", cmd(s, "DEL " + KEY)[:20])
# Also flush all base_config on db1 to be safe
raw = cmd(s, "KEYS c|20250527001|base_config|*")
keys = re.findall(r"\$\d+\r\n([^\r\n]+)", raw.decode("utf-8","replace"))
for k in keys:
    cmd(s, "DEL " + k)
print("cleared db1 base_config", len(keys))

# For DB0 (prod): if passport is 8080, DELETE so prod reloads from prod MySQL (do NOT set to 154)
print(cmd(s, "SELECT 0")[:20])
val = cmd(s, "GET " + KEY)
if "127.0.0.1:8080" in val:
    print("prod DB0 has bad 8080, deleting so prod reloads from its DB")
    print(cmd(s, "DEL " + KEY)[:20])
elif "154.9.226.169" in val:
    print("WARNING prod DB0 poisoned with test URL, deleting")
    print(cmd(s, "DEL " + KEY)[:20])
else:
    print("prod DB0 passport ok or missing")
s.close()
PY

# ensure DB passport url is correct on test mysql
python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()
cur.execute("UPDATE admin_base_config SET config_value=%s WHERE config_key=%s",
 ("http://154.9.226.169:8088/account.php","passport_app_url"))
print("db update", cur.rowcount)
cur.execute("SELECT config_value FROM admin_base_config WHERE config_key='passport_app_url'")
print("db now", cur.fetchone())
# also shop_app_url / pay if present
for k,v in [
 ("shop_app_url","http://154.9.226.169:8088/index.php"),
 ("paycenter_api_url","http://154.9.226.169:8088/pay.php"),
]:
  cur.execute("UPDATE admin_base_config SET config_value=%s WHERE config_key=%s",(v,k))
  print(k, cur.rowcount)
c.close()
PY

rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true
systemctl restart php56-php-fpm 2>/dev/null || systemctl restart php-fpm 2>/dev/null || true
sleep 1

echo "=== hop1 ==="
curl -sS -o /dev/null -D - --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php" | tr -d '\r' | grep -iE 'HTTP/|Location'

echo "=== hop2 met=login ==="
curl -sS -o /dev/null -D - --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php" | tr -d '\r' | grep -iE 'HTTP/|Location'

echo "=== account login page ==="
curl -sS -o /tmp/alogin.html -w "code=%{http_code}\n" --max-time 20 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=index&typ=e&from=shop&callback=http%3A%2F%2F154.9.226.169%3A8088%2Fadministrator.php%3Fctl%3DLogin%26met%3Dcheck%26typ%3De%26redirect%3D%252Fadministrator.php"
grep -oE "管理中心|sysLogin|user_account|154\.9\.226\.169:8088|127\.0\.0\.1:8080" /tmp/alogin.html | sort | uniq -c | head

echo "=== doLogin ==="
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -H "X-Requested-With: XMLHttpRequest" \
  -c /tmp/adm.ck -b /tmp/adm.ck \
  --data "user_account=admin&user_password=admin123456" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=doLogin&typ=json" | python -c "import sys,json; d=json.load(sys.stdin); print('status',d.get('status'),'uid', (d.get('data') or {}).get('user_id'),'cb',(d.get('data') or {}).get('callback_url'))"

echo "=== redis db1 after hop2 ==="
python - <<'PY'
import socket
s=socket.socket(); s.settimeout(5); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); s.recv(32)
s.sendall("SELECT 1\r\n"); s.recv(32)
s.sendall("GET c|20250527001|base_config|basepassport_app_url\r\n")
s.settimeout(2)
buf=b""
try:
  while True:
    c=s.recv(65536)
    if not c: break
    buf+=c
    if buf.startswith(b"$"):
      first,rest=buf.split(b"\r\n",1)
      n=int(first[1:])
      if n<0 or len(rest)>=n+2: break
except Exception:
  pass
print(buf[:350])
s.close()
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_admin_login_final.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_admin_login_final.sh', timeout=120)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err.strip():
    print('STDERR:', err[:2000])
c.close()
