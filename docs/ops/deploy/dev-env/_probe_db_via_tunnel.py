# -*- coding: utf-8 -*-
"""从 154 经隧道查库：确认 property 表是否存在。"""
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

# 用 mysql client；密码含特殊字符，走 defaults-extra-file
cnf = "/tmp/wfwx_012.cnf"
sql = "/tmp/wfwx_012_probe.sql"
body_cnf = (
    "[client]\n"
    "host=127.0.0.1\n"
    "port=3307\n"
    "user=wfwx\n"
    "password=z3hrNypL2spfFn7S@&\n"
    "database=wfwx\n"
)
body_sql = (
    "SHOW TABLES LIKE 'shop_property%';\n"
    "SHOW TABLES LIKE 'shop_channel_point%';\n"
    "SHOW COLUMNS FROM shop_property_points_rule LIKE 'rule_config';\n"
    "SHOW COLUMNS FROM shop_channel_point_event LIKE 'billing_months';\n"
    "SHOW COLUMNS FROM shop_channel_point_event LIKE 'points_multiplier';\n"
)

sftp = c.open_sftp()
with sftp.file(cnf, 'w') as f:
    f.write(body_cnf)
with sftp.file(sql, 'w') as f:
    f.write(body_sql)
sftp.close()

cmd = "mysql --defaults-extra-file=%s < %s; echo EXIT:$?; rm -f %s %s" % (cnf, sql, cnf, sql)
print('>>', cmd)
_, o, e = c.exec_command(cmd, timeout=40)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err.strip():
    print('ERR', err[:2000])
c.close()
