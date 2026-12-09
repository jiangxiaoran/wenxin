# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=os.environ['OPS_SSH_PASS'],
          timeout=20, allow_agent=False, look_for_keys=False)
for f in (
    '/home/wwwroot/mall-dev/shop/data/logs/db_error_2026-11-04.log',
    '/home/wwwroot/mall-dev/shop/data/logs/db_exec_2026-11-04.log',
):
    print('====', f)
    _, o, _ = c.exec_command('tail -n 40 ' + f, timeout=20)
    print(o.read().decode('utf-8', 'replace')[-2500:])
c.close()
