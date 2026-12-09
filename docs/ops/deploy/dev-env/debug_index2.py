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
# fpm pool tweaks
CONF=/etc/opt/remi/php56/php-fpm.d/www.conf
sed -i 's/^;request_terminate_timeout = .*/request_terminate_timeout = 60/' "$CONF"
grep -q '^request_terminate_timeout' "$CONF" || echo 'request_terminate_timeout = 60' >> "$CONF"
sed -i 's/^pm.max_children = .*/pm.max_children = 5/' "$CONF"
systemctl restart php56-php-fpm
sleep 1

echo '=== ping ==='
curl -s --max-time 5 http://127.0.0.1:8088/_ping.php; echo

echo '=== index timed ==='
curl -sS --max-time 45 -H 'Host: 154.9.226.169' \
  -o /tmp/idx.html -w 'code=%{http_code} time=%{time_total} size=%{size_download}\n' \
  http://127.0.0.1:8088/index.php || echo CURL_FAIL:$?
head -c 1000 /tmp/idx.html; echo
wc -c /tmp/idx.html

echo '=== nginx err ==='
tail -8 /etc/nginx/logs/mall_dev_error.log

echo '=== fpm slow/www log ==='
ls /var/opt/remi/php56/log/php-fpm/ 2>/dev/null
tail -20 /var/opt/remi/php56/log/php-fpm/www-error.log 2>/dev/null || true
'''
sftp = c.open_sftp()
with sftp.file('/tmp/debug_index2.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/debug_index2.sh', timeout=120)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:1000])
c.close()
