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
python - <<'PY'
# -*- coding: utf-8 -*-
from __future__ import print_function
import socket, re

HOST = "47.94.34.162"
PASS = "20030615z"
PREFIX = "c|20250527001|base_config|"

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
            if buf.startswith(b"+") or buf.startswith(b"-") or buf.startswith(b":"):
                if b"\r\n" in buf:
                    break
            elif buf.startswith(b"$"):
                first, rest = buf.split(b"\r\n", 1)
                n = int(first[1:])
                if n < 0:
                    break
                if len(rest) >= n + 2:
                    break
            elif buf.startswith(b"*"):
                # keep reading until short timeout
                continue
            else:
                break
        except socket.timeout:
            break
    return buf

s = socket.socket()
s.settimeout(8)
s.connect((HOST, 6379))
print("AUTH", cmd(s, "AUTH " + PASS)[:40])
print("SELECT", cmd(s, "SELECT 0")[:40])

# list and delete all base_config cache keys
raw = cmd(s, "KEYS " + PREFIX + "*")
keys = re.findall(r"\$\d+\r\n([^\r\n]+)", raw.decode("utf-8", "replace"))
print("keys", len(keys))
for k in keys:
    r = cmd(s, "DEL " + k)
    print("DEL", k, r[:30].replace("\r","").replace("\n",""))

# also delete any key containing passport_app_url
raw2 = cmd(s, "KEYS *passport*")
keys2 = re.findall(r"\$\d+\r\n([^\r\n]+)", raw2.decode("utf-8", "replace"))
for k in keys2:
    r = cmd(s, "DEL " + k)
    print("DEL2", k, r[:30].replace("\r","").replace("\n",""))

# confirm gone
print("GET", cmd(s, "GET " + PREFIX + "basepassport_app_url")[:60])
s.close()
PY

rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true
systemctl restart php56-php-fpm 2>/dev/null || systemctl restart php-fpm 2>/dev/null || true
sleep 1

python - <<'PY'
import urllib2
def hop(url):
  req=urllib2.Request(url)
  req.add_header("Host","154.9.226.169:8088")
  try:
    resp=urllib2.urlopen(req, timeout=15)
    print("ok", resp.getcode(), url[:120])
    return None
  except urllib2.HTTPError as e:
    loc=e.headers.get("Location")
    print("redir", e.code, loc)
    return loc

u="http://127.0.0.1:8088/administrator.php"
loc=hop(u)
if loc:
  loc2=loc.replace("http://154.9.226.169:8088","http://127.0.0.1:8088")
  loc=hop(loc2)
  if loc:
    print("FINAL", loc)
    if "127.0.0.1:8080" in loc:
      print("STILL_BAD")
    elif "154.9.226.169:8088" in loc and "account.php" in loc:
      print("FIXED_OK")
    else:
      print("CHECK")
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_redis_passport.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_redis_passport.sh', timeout=90)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err.strip():
    print('STDERR:', err[:1500])
c.close()
