# -*- coding: utf-8 -*-
"""部署契约 V1.2 period→月数相关 PHP 到 mall-dev。"""
from __future__ import print_function
import os
import paramiko

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..'))
FILES = [
    (
        os.path.join(ROOT, 'shop', 'modules', 'property', 'services', 'PropertyPaymentEventService.php'),
        '/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPaymentEventService.php',
    ),
    (
        os.path.join(ROOT, 'shop', 'modules', 'property', 'services', 'PropertyPointsRuleService.php'),
        '/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPointsRuleService.php',
    ),
]
PASS = os.environ.get('OPS_SSH_PASS') or ''

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=PASS, timeout=25,
          allow_agent=False, look_for_keys=False)
sftp = c.open_sftp()
for local, remote in FILES:
    if not os.path.isfile(local):
        raise SystemExit('missing ' + local)
    bak = remote + '.bak_before_period'
    try:
        sftp.stat(bak)
    except IOError:
        sftp.get(remote, local + '.mall-dev.bak')
        print('backup downloaded', os.path.basename(local))
    sftp.put(local, remote)
    sftp.chmod(remote, 0o644)
    print('uploaded', remote, 'bytes', os.path.getsize(local))

_, o, e = c.exec_command(
    "chown www:www "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPaymentEventService.php "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPointsRuleService.php; "
    "grep -n 'monthsFromPeriod\\|resolveBillingMonths\\|period_start' "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPaymentEventService.php "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPointsRuleService.php | head -30; "
    "systemctl reload php56-php-fpm 2>/dev/null || service php56-php-fpm reload; "
    "echo FPM_OK",
    timeout=40,
)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err.strip():
    print('ERR', err[:500])
c.close()
print('DONE')
