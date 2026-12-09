# -*- coding: utf-8 -*-
"""把 ResourceModel user_id_other 修复部署到 mall-dev（测站）。"""
from __future__ import print_function
import os
import paramiko

LOCAL = os.path.join(
    os.path.dirname(os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))),
    'account', 'modules', 'pay', 'models', 'User', 'ResourceModel.php',
)
# docs/ops/property-simulator -> repo root is ../../../..
# wait: __file__ = .../docs/ops/property-simulator/_deploy...
# dirname x1 = property-simulator, x2=ops, x3=docs, x4=repo root. OK.

REMOTE = '/home/wwwroot/mall-dev/account/modules/pay/models/User/ResourceModel.php'
PASS = os.environ.get('OPS_SSH_PASS') or ''

print('local', LOCAL, 'exists', os.path.isfile(LOCAL))
c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=PASS, timeout=25,
          allow_agent=False, look_for_keys=False)
sftp = c.open_sftp()
# backup
sftp.get(REMOTE, LOCAL + '.mall-dev.bak')
print('backed up remote -> local .mall-dev.bak')
sftp.put(LOCAL, REMOTE)
sftp.chmod(REMOTE, 0o644)
print('uploaded', REMOTE)
_, o, e = c.exec_command(
    "grep -n \"user_id_other.*intval\\|MySQL 8 严格\" " + REMOTE + " | head -5; "
    "chown www:www " + REMOTE + "; "
    "systemctl reload php56-php-fpm 2>/dev/null || service php56-php-fpm reload 2>/dev/null; "
    "echo FPM_RELOADED",
    timeout=30,
)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:500])
c.close()
print('DONE')
