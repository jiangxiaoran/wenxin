# -*- coding: utf-8 -*-
"""对本机/测站共用库 wfwx 执行 012 列升级（幂等）。"""
from __future__ import print_function
import pymysql

HOST = '127.0.0.1'
PORT = 3306
USER = 'wfwx'
PASS = 'z3hrNypL2spfFn7S@&'
DB = 'wfwx'

CHECKS = [
    ('shop_property_points_rule', 'rule_config'),
    ('shop_channel_point_event', 'billing_months'),
    ('shop_channel_point_event', 'points_multiplier'),
]

ALTERS = {
    ('shop_property_points_rule', 'rule_config'):
        "ALTER TABLE `shop_property_points_rule` "
        "ADD COLUMN `rule_config` TEXT NULL COMMENT 'JSON：strategy/tiers/rounding；空则走 points_per_yuan' "
        "AFTER `points_per_yuan`",
    ('shop_channel_point_event', 'billing_months'):
        "ALTER TABLE `shop_channel_point_event` "
        "ADD COLUMN `billing_months` INT UNSIGNED NULL COMMENT '开票月数' AFTER `amount`",
    ('shop_channel_point_event', 'points_multiplier'):
        "ALTER TABLE `shop_channel_point_event` "
        "ADD COLUMN `points_multiplier` DECIMAL(18,6) NULL COMMENT '本笔倍率快照' AFTER `rule_version`",
}


def main():
    conn = pymysql.connect(
        host=HOST, port=PORT, user=USER, password=PASS, database=DB,
        charset='utf8mb4', autocommit=True,
    )
    cur = conn.cursor()
    cur.execute('SELECT DATABASE(), NOW()')
    print('db', cur.fetchone())
    for t, c in CHECKS:
        cur.execute('SHOW COLUMNS FROM `%s` LIKE %%s' % t, (c,))
        exists = cur.fetchone() is not None
        print(t, c, 'EXISTS' if exists else 'MISSING')
        if not exists:
            sql = ALTERS[(t, c)]
            print('RUN', sql[:100], '...')
            cur.execute(sql)
            print('OK')
    print('--- final ---')
    for t, c in CHECKS:
        cur.execute('SHOW COLUMNS FROM `%s` LIKE %%s' % t, (c,))
        print('final', t, c, bool(cur.fetchone()))
    conn.close()
    print('SQL DONE')


if __name__ == '__main__':
    main()
