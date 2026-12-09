# -*- coding: utf-8 -*-
"""查 mall-dev 静默登录失败原因（php-fpm 日志 / 最近错误）。"""
from __future__ import print_function
import os
import paramiko

PASS = os.environ['OPS_SSH_PASS']
c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=PASS, timeout=20,
          allow_agent=False, look_for_keys=False)

cmds = [
    'ls -lt /home/wwwroot/mall-dev/shop/data/logs 2>/dev/null | head -5',
    'ls -lt /var/log/php-fpm 2>/dev/null | head -5; ls -lt /var/log/php* 2>/dev/null | head -10',
    'tail -n 80 /home/wwwroot/mall-dev/shop/data/logs/error.log 2>/dev/null || true',
    'find /home/wwwroot/mall-dev -name "*.log" -mtime -1 2>/dev/null | head -20',
    # 再打一枪并把响应完整拉回
    'curl -sS -m 60 "http://127.0.0.1:8088/index.php?ctl=Property_Entry&met=silentJump&typ=json'
    '&channel_code=10001&mobile=13800000001&comm_id=1001" | head -c 2500; echo',
]
for cmd in cmds:
    print('=======')
    print(cmd[:140])
    _, o, e = c.exec_command(cmd, timeout=70)
    print(o.read().decode('utf-8', 'replace')[:3000])
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('ERR', err[:800])
c.close()
