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
CONF=/etc/opt/remi/php56/php-fpm.d/www.conf
# keep remi defaults for pm.*, only fix session path + perms
sed -i 's|^php_value\[session.save_path\].*|php_value[session.save_path]    = /home/wwwroot/mall-dev/shop/data/session|' "$CONF"
mkdir -p /home/wwwroot/mall-dev/shop/data/session
chown -R www:www /home/wwwroot/mall-dev/shop/data/session /opt/remi/php56/root/var/lib/php/session
chmod 770 /home/wwwroot/mall-dev/shop/data/session
grep session.save_path "$CONF"
/opt/remi/php56/root/usr/sbin/php-fpm -t
systemctl restart php56-php-fpm
rm -f /home/wwwroot/mall-dev/_ping.php /home/wwwroot/mall-dev/_phpinfo.php
curl -sS --max-time 45 -H 'Host: 154.9.226.169' -o /dev/null -w 'index=%{http_code} t=%{time_total}\n' http://127.0.0.1:8088/index.php
'''
sftp = c.open_sftp()
with sftp.file('/tmp/harden_session.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/harden_session.sh', timeout=90)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:800])
c.close()
