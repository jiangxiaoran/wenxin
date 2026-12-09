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
echo "=== redis.ini on server ==="
grep -n "host\|port\|db\|47.94\|6379" /home/wwwroot/mall-dev/shop/configs/redis.ini.php /home/wwwroot/mall-dev/shop/configs/cache.ini.php 2>/dev/null | head -40

echo "=== hop1 Location (no follow) ==="
curl -sS -o /dev/null -D - --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php" | tr -d '\r' | grep -iE 'HTTP/|Location'

echo "=== hop2 Location (admin Login index) ==="
curl -sS -o /dev/null -D - --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=index&typ=e" | tr -d '\r' | grep -iE 'HTTP/|Location'

echo "=== redis passport key after request ==="
python - <<'PY'
import socket,re
s=socket.socket(); s.settimeout(5); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print(s.recv(32))
s.sendall("SELECT 0\r\n"); print(s.recv(32))
s.sendall("GET c|20250527001|base_config|basepassport_app_url\r\n")
s.settimeout(2)
buf=b""
try:
  while True:
    chunk=s.recv(65536)
    if not chunk: break
    buf+=chunk
    if buf.startswith(b"$"):
      first,rest=buf.split(b"\r\n",1)
      n=int(first[1:])
      if n<0 or len(rest)>=n+2: break
except Exception:
  pass
print(buf[:500])
s.close()
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/verify_admin_redirect.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/verify_admin_redirect.sh', timeout=60)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:800])
c.close()
