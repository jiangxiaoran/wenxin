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
    "grep -n 'amount_multiplier_by_months\\|billing_months\\|buildRuleConfigFromAdmin' "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPointsRuleService.php | head -20",
    "grep -n 'billing_months\\|points_multiplier\\|calcMeta' "
    "/home/wwwroot/mall-dev/shop/modules/property/services/PropertyPaymentEventService.php | head -20",
    "grep -n 'PropertyPointsRuleService\\|rule_strategy\\|rule_config' "
    "/home/wwwroot/mall-dev/shop_admin/controllers/Property/ManageCtl.php | head -20",
    "grep -n '按开票月数\\|rule_strategy' "
    "/home/wwwroot/mall-dev/shop_admin/views/default/Property/Manage/ruleEdit.php | head -15",
    'curl -sS -m 10 -w "\\nhttp=%{http_code}\\n" -H "Host: 154.9.226.169:8088" '
    'http://127.0.0.1:8088/open-api/property/v1/health',
]
for cmd in cmds:
    print('>>', cmd[:140])
    _, o, e = c.exec_command(cmd, timeout=30)
    print(o.read().decode('utf-8', 'replace')[:2500])
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('ERR', err[:800])
c.close()
print('VERIFY DONE')
