# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

PASS = os.environ['OPS_SSH_PASS']
c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=PASS, timeout=20,
          allow_agent=False, look_for_keys=False)

cmds = [
    'curl -sS -m 8 http://127.0.0.1:8989/health || echo MOCK_FAIL',
    'curl -sS -m 45 -o /tmp/entry.out -w "HTTP=%{http_code}\\n" '
    '"http://127.0.0.1:8088/index.php?ctl=Property_Entry&met=silentJump&typ=json'
    '&channel_code=10001&mobile=13800000001&comm_id=1001"',
    'head -c 1500 /tmp/entry.out; echo',
]
for cmd in cmds:
    print('>>', cmd[:120])
    _, o, e = c.exec_command(cmd, timeout=60)
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('ERR', err[:500])
c.close()
