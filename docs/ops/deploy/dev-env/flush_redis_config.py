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
import socket,re
HOST="47.94.34.162"
PASS="20030615z"

def cmd(s, c):
    s.sendall(c + "\r\n")
    buf=b""
    while True:
        chunk=s.recv(65536)
        if not chunk:
            break
        buf += chunk
        # crude: if starts with * or $ and we have enough, or + - :
        if buf.startswith(b"+") or buf.startswith(b"-") or buf.startswith(b":"):
            if b"\r\n" in buf:
                break
        if buf.startswith(b"$"):
            # bulk
            first, rest = buf.split(b"\r\n", 1)
            n = int(first[1:])
            if n < 0:
                break
            if len(rest) >= n + 2:
                break
        if buf.startswith(b"*"):
            # array - wait until idle-ish: if ends with \r\n and reasonable size
            if buf.count(b"\r\n") > 2 and len(buf) > 20:
                # keep reading a bit more for large arrays
                s.settimeout(0.5)
                try:
                    while True:
                        chunk=s.recv(65536)
                        if not chunk: break
                        buf += chunk
                except Exception:
                    pass
                break
    return buf

s=socket.socket(); s.settimeout(8); s.connect((HOST,6379))
print("AUTH", cmd(s, "AUTH " + PASS)[:40])

for db in range(0, 8):
    print("==== DB", db)
    print(cmd(s, "SELECT %d" % db)[:40])
    for pattern in ("*passport*", "*config*", "*base_config*", "*Base_Config*", "*shop*config*", "*admin_base*"):
        raw = cmd(s, "KEYS %s" % pattern)
        # parse simple KEYS response
        text = raw.decode("utf-8", "replace")
        keys = re.findall(r"\$\d+\r\n([^\r\n]+)", text)
        if keys:
            print("pattern", pattern, "count", len(keys))
            for k in keys[:30]:
                if "passport" in k.lower() or "config" in k.lower() or "8080" in k or "base" in k.lower():
                    val = cmd(s, "GET %s" % k)
                    vs = val.decode("utf-8", "replace")
                    if "8080" in vs or "passport" in vs.lower() or "154.9" in vs or "wenxin" in vs.lower() or "storesystem" in vs.lower():
                        print(" KEY", k)
                        print(" VAL", vs[:500].replace("\r","\\r").replace("\n","\\n"))

# Also SCAN for 8080 in values - too heavy; instead FLUSH config-like keys after listing
# Fix: delete keys that contain old passport url
deleted = 0
for db in range(0, 8):
    cmd(s, "SELECT %d" % db)
    raw = cmd(s, "KEYS *")
    text = raw.decode("utf-8", "replace")
    keys = re.findall(r"\$\d+\r\n([^\r\n]+)", text)
    print("DB", db, "total keys", len(keys))
    for k in keys:
        # get type
        t = cmd(s, "TYPE %s" % k).decode("utf-8","replace")
        if "string" not in t and "none" not in t and "+" not in t:
            # try GET anyway for string; for hash use HGETALL
            if "hash" in t:
                val = cmd(s, "HGETALL %s" % k)
            elif "string" in t or t.strip().endswith("string"):
                val = cmd(s, "GET %s" % k)
            else:
                continue
        else:
            # TYPE reply like +string
            if "string" in t:
                val = cmd(s, "GET %s" % k)
            elif "hash" in t:
                val = cmd(s, "HGETALL %s" % k)
            else:
                continue
        vs = val.decode("utf-8", "replace", errors="replace") if isinstance(val, bytes) else str(val)
        if "127.0.0.1:8080" in vs or "storesystem" in vs:
            print("FOUND bad in", db, k, "type", t.strip()[:20])
            print(vs[:300])
            cmd(s, "DEL %s" % k)
            deleted += 1
print("deleted", deleted)
s.close()
PY

# also clear PHP file caches under shop/account
rm -rf /home/wwwroot/mall-dev/shop/data/cache/* /home/wwwroot/mall-dev/account/data/cache/* 2>/dev/null || true
# restart fpm to drop APCu/opcache if any
systemctl restart php56-php-fpm 2>/dev/null || systemctl restart php-fpm 2>/dev/null || true
sleep 1

echo "=== hop2 after flush ==="
curl -sSI --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=index&typ=e" | tr -d '\r' | grep -iE 'HTTP/|Location'

# follow one more hop from Location if needed - use python
python - <<'PY'
import urllib2
req=urllib2.Request("http://127.0.0.1:8088/administrator.php?ctl=Login&met=index&typ=e")
req.add_header("Host","154.9.226.169:8088")
try:
  urllib2.urlopen(req, timeout=15)
except urllib2.HTTPError as e:
  loc=e.headers.get("Location")
  print("hop1", e.code, loc)
  if loc and "administrator" in loc and "Login" in loc:
    req2=urllib2.Request(loc.replace("http://154.9.226.169:8088","http://127.0.0.1:8088"))
    req2.add_header("Host","154.9.226.169:8088")
    try:
      urllib2.urlopen(req2, timeout=15)
    except urllib2.HTTPError as e2:
      print("hop2", e2.code, e2.headers.get("Location"))
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/flush_redis_config.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/flush_redis_config.sh', timeout=180)
print(o.read().decode('utf-8', 'replace')[:12000])
print('STDERR:', e.read().decode('utf-8', 'replace')[:2000])
c.close()
