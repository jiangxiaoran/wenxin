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

# upload fixed index.php
sftp = c.open_sftp()
sftp.put(
    r'q:\work\wenxin\code\shop\open-api\property\v1\index.php',
    '/home/wwwroot/mall-dev/shop/open-api/property/v1/index.php')
sftp.close()

script = r'''
CONF=/etc/nginx/conf/conf.d/mall-dev-8088.conf
echo "=== before ==="
cat "$CONF"
python - <<'PY'
p='/etc/nginx/conf/conf.d/mall-dev-8088.conf'
t=open(p).read()
if 'open-api/property/v1' in t:
  print('already ok')
else:
  snippet=(
"    location ^~ /open-api/property/v1/ {\n"
"        include fastcgi_params;\n"
"        fastcgi_param SCRIPT_FILENAME /home/wwwroot/mall-dev/shop/open-api/property/v1/index.php;\n"
"        fastcgi_pass 127.0.0.1:9056;\n"
"    }\n"
)
  idx=t.rfind('}')
  open(p,'w').write(t[:idx]+snippet+t[idx:])
  print('patched')
PY
echo "=== after ==="
cat "$CONF"
/etc/nginx/sbin/nginx -t -c /etc/nginx/conf/nginx.conf
/etc/nginx/sbin/nginx -s reload -c /etc/nginx/conf/nginx.conf
sleep 1
echo "=== health ==="
curl -sS -m 15 -w "\nhttp=%{http_code}\n" -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/open-api/property/v1/health"
echo "=== index ==="
curl -sS -m 10 -o /dev/null -w "index=%{http_code}\n" -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/"
'''
sftp = c.open_sftp()
with sftp.file('/tmp/patch_property_nginx.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/patch_property_nginx.sh', timeout=60)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:2000])
c.close()
