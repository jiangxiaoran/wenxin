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
cmds = [
    'systemctl is-active php56-php-fpm; ss -lnt | egrep "9056|8088|3307"',
    'tail -30 /opt/remi/php56/root/var/log/php-fpm/error.log 2>/dev/null; tail -30 /var/opt/remi/php56/log/php-fpm/error.log 2>/dev/null; ls /opt/remi/php56/root/var/log/php-fpm/ 2>/dev/null',
    'cd /home/wwwroot/mall-dev && timeout 15 /opt/remi/php56/root/usr/bin/php -d display_errors=1 -d error_reporting=E_ALL index.php 2>&1 | head -c 2000; echo EXIT:$?',
    'curl -v --max-time 8 http://127.0.0.1:8088/_ping.php 2>&1 | tail -20',
    'echo "<?php echo \"pong\"; ?>" > /home/wwwroot/mall-dev/_ping.php; chown www:www /home/wwwroot/mall-dev/_ping.php; curl -s --max-time 5 http://127.0.0.1:8088/_ping.php; echo',
    'php56 -m | tr " " "\\n" | egrep -i "mysql|redis|memcache|mcrypt|gd|mbstring"',
]
for cmd in cmds:
    print('====', cmd[:100], flush=True)
    _, o, e = c.exec_command(cmd, timeout=60)
    print(o.read().decode('utf-8', 'replace')[:3000], flush=True)
    err = e.read().decode('utf-8', 'replace')
    if err:
        print('E', err[:800], flush=True)
c.close()
