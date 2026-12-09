# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

PASS = os.environ['OPS_SSH_PASS']
c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(
    '154.9.226.169', username='root', password=PASS, timeout=25,
    allow_agent=False, look_for_keys=False,
)
cmds = [
    "ss -lntp | grep -E '3306|3307' || netstat -lntp | grep -E '3306|3307' || true",
    "which mysql; ls /usr/bin/mysql* 2>/dev/null; rpm -qa | grep -i mysql | head",
    "head -c 400 /home/wwwroot/mall-dev/shop/configs/db.ini.php",
    # try connecting without tunnel ports - maybe there's another host
    "mysql -h127.0.0.1 -P3306 -uroot -e 'SELECT 1' 2>&1 | head -5 || true",
]
for cmd in cmds:
    print('>>', cmd)
    _, o, e = c.exec_command(cmd, timeout=25)
    print(o.read().decode('utf-8', 'replace')[:1500])
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('ERR', err[:800])
c.close()
