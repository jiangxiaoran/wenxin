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
echo "=== find nginx ==="
which nginx || true
ls /usr/sbin/nginx /usr/local/nginx/sbin/nginx 2>/dev/null || true
ps aux | grep -E '[n]ginx|[o]penresty' | head
echo "=== confs mentioning 8088 or mall-dev ==="
grep -RIn "8088\|mall-dev" /etc/nginx /usr/local/nginx/conf /www/server/nginx/conf 2>/dev/null | head -40 || true
echo "=== php-fpm listen ==="
ps aux | grep php-fpm | head -5
grep -R "listen\s*=" /etc/php* /opt/remi/*/php-fpm.d /etc/opt/remi/*/php-fpm.d 2>/dev/null | head -20 || true

# direct php-cgi test via existing index
curl -sS -m 10 -o /tmp/i.out -w "index=%{http_code}\n" -H "Host: 154.9.226.169:8088" http://127.0.0.1:8088/ || true

# try invoking php cli on openapi bootstrap
PHPBIN=$(ls /opt/remi/php56/root/usr/bin/php /usr/bin/php56 /usr/bin/php 2>/dev/null | head -1)
echo "PHPBIN=$PHPBIN"
if [ -n "$PHPBIN" ]; then
  cd /home/wwwroot/mall-dev/shop/open-api/property/v1
  REQUEST_METHOD=GET REQUEST_URI=/open-api/property/v1/health \
  SCRIPT_NAME=/open-api/property/v1/index.php \
  $PHPBIN -d display_errors=1 index.php 2>&1 | head -80
fi
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_property_nginx.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_property_nginx.sh', timeout=60)
print(o.read().decode('utf-8', 'replace')[:8000])
print(e.read().decode('utf-8', 'replace')[:2000])
c.close()
