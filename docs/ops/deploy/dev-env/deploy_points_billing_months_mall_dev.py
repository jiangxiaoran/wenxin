# -*- coding: utf-8 -*-
"""增量部署「按开票月数积分」到 mall-dev，并执行 012 SQL。需 OPS_SSH_PASS。"""
from __future__ import print_function
import os
import sys
import time
import paramiko

HOST = os.environ.get('OPS_SSH_HOST', '154.9.226.169')
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL = os.environ.get('OPS_LOCAL_ROOT', r'q:\work\wenxin\code')
REMOTE = '/home/wwwroot/mall-dev'
# mall-dev 库默认与本机隧道一致：127.0.0.1:3307 / wfwx（测站库，非生产）
DB_NAME = os.environ.get('OPS_MALLDEV_DB', 'wfwx')
DB_USER = os.environ.get('OPS_MALLDEV_DB_USER', 'root')
DB_PASS = os.environ.get('OPS_MALLDEV_DB_PASS', '')
DB_PORT = os.environ.get('OPS_MALLDEV_DB_PORT', '3307')

FILES = [
    'shop/modules/property/services/PropertyPointsRuleService.php',
    'shop/modules/property/services/PropertyPaymentEventService.php',
    'shop_admin/controllers/Property/ManageCtl.php',
    'shop_admin/views/default/Property/Manage/ruleEdit.php',
    'shop_admin/views/default/Property/Manage/pointsRule.php',
]

SQL_REL = 'docs/ops/sql/property/012_points_rule_config_billing_months.sql'


def sh(c, cmd, timeout=60):
    print('>>', cmd[:200])
    _, o, e = c.exec_command(cmd, timeout=timeout)
    out = o.read().decode('utf-8', 'replace')
    err = e.read().decode('utf-8', 'replace')
    if out.strip():
        print(out[:4000])
    if err.strip():
        print('STDERR', err[:2000])
    return out, err


def main():
    if not PASS:
        raise SystemExit('OPS_SSH_PASS required')
    stamp = time.strftime('%Y%m%d%H%M%S')
    c = paramiko.SSHClient()
    c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    c.connect(HOST, username='root', password=PASS, timeout=25,
              allow_agent=False, look_for_keys=False)
    sftp = c.open_sftp()

    # 1) 备份 + 上传代码
    for rel in FILES:
        local = os.path.join(LOCAL, rel.replace('/', os.sep))
        if not os.path.isfile(local):
            raise SystemExit('missing local: ' + local)
        remote = REMOTE + '/' + rel
        sh(c, 'mkdir -p ' + os.path.dirname(remote))
        sh(c, 'test -f {0} && cp -a {0} {0}.bak.billing.{1} || true'.format(remote, stamp))
        print('put', rel)
        sftp.put(local, remote)

    # SQL 放到 /tmp
    sql_local = os.path.join(LOCAL, SQL_REL.replace('/', os.sep))
    sql_remote = '/tmp/012_points_rule_config_billing_months_{0}.sql'.format(stamp)
    sftp.put(sql_local, sql_remote)
    sftp.close()

    sh(c, 'chown www:www ' + ' '.join(REMOTE + '/' + f for f in FILES) + ' 2>/dev/null || true')

    # 2) 执行 SQL（幂等检查：列已存在则跳过）
    # 从 mall-dev 的 db.ini.php 解析口令更稳；若环境变量已给则优先
    db_pass = DB_PASS
    if not db_pass:
        out, _ = sh(c, "php -r \"\\$c=include '{0}/shop/configs/db.ini.php'; "
                    "echo isset(\\$c['host']['primary']['password'])?\\$c['host']['primary']['password']:"
                    "(isset(\\$c['password'])?\\$c['password']:'');\"".format(REMOTE))
        db_pass = (out or '').strip().splitlines()[-1] if out.strip() else ''
        # 兼容多种 ini 结构：直接 grep
        if not db_pass or db_pass.startswith('<'):
            out2, _ = sh(
                c,
                "grep -E \"password|passwd\" {0}/shop/configs/db.ini.php | head -5".format(REMOTE),
            )
            print('db.ini snippet (mask in mind):', out2[:500])

    # 用 SHOW 判断再 ALTER
    mysql_base = (
        "mysql -h127.0.0.1 -P{0} -u{1} -p'{2}' {3}".format(DB_PORT, DB_USER, db_pass.replace("'", "'\\''"), DB_NAME)
        if db_pass else
        "mysql -h127.0.0.1 -P{0} -u{1} {2}".format(DB_PORT, DB_USER, DB_NAME)
    )

    check_sql = (
        "SELECT "
        "(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() "
        "AND TABLE_NAME='shop_property_points_rule' AND COLUMN_NAME='rule_config') AS has_rule_config, "
        "(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() "
        "AND TABLE_NAME='shop_channel_point_event' AND COLUMN_NAME='billing_months') AS has_billing_months;"
    )
    out, _ = sh(c, mysql_base + " -N -e \"{0}\"".format(check_sql.replace('"', '\\"')))
    print('column check:', out.strip())

    # 始终尝试执行 012；若列已存在 mysql 会报错，捕获后继续
    out, err = sh(c, mysql_base + " < {0}; echo EXIT:$?".format(sql_remote), timeout=90)
    if 'EXIT:0' not in out and 'Duplicate column' not in (out + err) and 'already exists' not in (out + err).lower():
        # 再看一眼列
        out2, _ = sh(c, mysql_base + " -e \"SHOW COLUMNS FROM shop_property_points_rule LIKE 'rule_config'; "
                     "SHOW COLUMNS FROM shop_channel_point_event LIKE 'billing_months'; "
                     "SHOW COLUMNS FROM shop_channel_point_event LIKE 'points_multiplier';\"")
        if 'rule_config' not in out2 or 'billing_months' not in out2:
            print('WARN: SQL may have failed; inspect above')
            c.close()
            sys.exit(2)
        print('columns present after retry check')
    else:
        print('SQL ok or columns already existed')

    # 3) 冒烟 health
    sh(c, 'curl -sS -m 10 -o /tmp/health.out -w "health=%{http_code}\\n" '
       '-H "Host: 154.9.226.169:8088" '
       'http://127.0.0.1:8088/open-api/property/v1/health || true')
    sh(c, 'cat /tmp/health.out 2>/dev/null | head -c 400; echo')

    c.close()
    print('DONE stamp=', stamp)
    print('Next: admin 发规则 → 模拟器带 billing_months 测')


if __name__ == '__main__':
    main()
