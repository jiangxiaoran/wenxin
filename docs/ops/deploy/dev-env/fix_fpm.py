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
CONF=/etc/opt/remi/php56/php-fpm.d/www.conf
echo '=== conf listen/user ==='
grep -nE '^(listen|user|group|request_terminate|php_admin|php_value)' "$CONF" || true

# restore from bak if broken
if ! /opt/remi/php56/root/usr/sbin/php-fpm -t 2>&1; then
  echo 'config bad, restore bak'
  BAK=$(ls -t ${CONF}.bak.* 2>/dev/null | head -1)
  if [ -n "$BAK" ]; then cp -a "$BAK" "$CONF"; fi
fi

# re-apply safe settings
sed -i 's/^listen = .*/listen = 127.0.0.1:9056/' "$CONF"
sed -i 's/^user = .*/user = www/' "$CONF"
sed -i 's/^group = .*/group = www/' "$CONF"
# remove broken duplicate request_terminate lines
sed -i '/^request_terminate_timeout/d' "$CONF"
echo 'request_terminate_timeout = 60' >> "$CONF"
# force session path via pool
sed -i '/php_admin_value\[session.save_path\]/d' "$CONF"
echo 'php_admin_value[session.save_path] = /home/wwwroot/mall-dev/shop/data/session' >> "$CONF"

mkdir -p /home/wwwroot/mall-dev/shop/data/session
chown -R www:www /home/wwwroot/mall-dev/shop/data/session /opt/remi/php56/root/var/lib/php/session
chmod 770 /home/wwwroot/mall-dev/shop/data/session /opt/remi/php56/root/var/lib/php/session

/opt/remi/php56/root/usr/sbin/php-fpm -t
systemctl restart php56-php-fpm
systemctl status php56-php-fpm --no-pager | head -20
ss -lnt | grep 9056

echo '=== ping ==='
printf '%s\n' '<?php echo "pong";' > /home/wwwroot/mall-dev/_ping.php
chown www:www /home/wwwroot/mall-dev/_ping.php
curl -s --max-time 5 http://127.0.0.1:8088/_ping.php; echo

echo '=== index ==='
curl -sS --max-time 40 -H 'Host: 154.9.226.169' \
  -o /tmp/idx.html -w 'code=%{http_code} time=%{time_total} size=%{size_download}\n' \
  http://127.0.0.1:8088/index.php || true
head -c 800 /tmp/idx.html; echo
tail -5 /etc/nginx/logs/mall_dev_error.log || true
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_fpm.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_fpm.sh', timeout=120)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:2000])
c.close()
