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
SESS_APP=/home/wwwroot/mall-dev/shop/data/session
mkdir -p "$SESS_APP" /opt/remi/php56/root/var/lib/php/session
chown -R www:www "$SESS_APP" /opt/remi/php56/root/var/lib/php/session
chmod 770 "$SESS_APP" /opt/remi/php56/root/var/lib/php/session
INI=/etc/opt/remi/php56/php.ini
sed -i 's|^;session.save_path = .*|session.save_path = "/home/wwwroot/mall-dev/shop/data/session"|' "$INI"
sed -i 's|^session.save_path = .*|session.save_path = "/home/wwwroot/mall-dev/shop/data/session"|' "$INI"
grep session.save_path "$INI" | head -3
systemctl restart php56-php-fpm
sleep 1
echo '=== HEAD ==='
curl -sI --max-time 20 http://127.0.0.1:8088/index.php | head -20
echo '=== BODY ==='
curl -s --max-time 25 -o /tmp/idx.out -w 'http_code=%{http_code} size=%{size_download}\n' http://127.0.0.1:8088/index.php
head -c 800 /tmp/idx.out; echo
echo '=== ERR LOG ==='
tail -5 /etc/nginx/logs/mall_dev_error.log || true
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_session.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_session.sh', timeout=90)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
