# -*- coding: utf-8 -*-
"""对本机 wfwx 应用物业表结构 001 + 008 + 012（幂等）。"""
from __future__ import print_function
import os
import re
import pymysql

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..', '..'))
SQL_FILES = [
    'docs/ops/sql/property/001_property_integration_tables.sql',
    'docs/ops/sql/property/008_refund_check_and_reversal.sql',
    'docs/ops/sql/property/012_points_rule_config_billing_months.sql',
]


def split_sql(text):
    # 去掉 -- 行注释；按分号切（够用：本仓库 SQL 无复杂过程体）
    lines = []
    for line in text.splitlines():
        if line.strip().startswith('--'):
            continue
        lines.append(line)
    blob = '\n'.join(lines)
    parts = []
    buf = []
    for ch in blob:
        buf.append(ch)
        if ch == ';':
            stmt = ''.join(buf).strip()
            if stmt and stmt != ';':
                parts.append(stmt)
            buf = []
    tail = ''.join(buf).strip()
    if tail:
        parts.append(tail)
    return parts


def main():
    conn = pymysql.connect(
        host='127.0.0.1', port=3306, user='wfwx',
        password='z3hrNypL2spfFn7S@&', database='wfwx',
        charset='utf8mb4', autocommit=True,
    )
    cur = conn.cursor()
    for rel in SQL_FILES:
        path = os.path.join(ROOT, rel.replace('/', os.sep))
        print('===', rel)
        with open(path, 'r', encoding='utf-8') as f:
            text = f.read()
        for stmt in split_sql(text):
            # 跳过纯 SELECT 检查
            if re.match(r'(?is)^\s*SELECT\b', stmt) and 'ALTER' not in stmt.upper():
                try:
                    cur.execute(stmt)
                    print('SELECT', cur.fetchone())
                except Exception as e:
                    print('SELECT skip', e)
                continue
            try:
                cur.execute(stmt)
                print('OK', stmt[:90].replace('\n', ' '))
            except Exception as e:
                msg = str(e)
                if 'Duplicate column' in msg or 'already exists' in msg.lower():
                    print('SKIP exists', stmt[:60].replace('\n', ' '))
                else:
                    print('FAIL', msg)
                    print(stmt[:300])
                    raise
    # verify
    for t, c in [
        ('shop_property_points_rule', 'rule_config'),
        ('shop_channel_point_event', 'billing_months'),
        ('shop_channel_point_event', 'points_multiplier'),
    ]:
        cur.execute('SHOW COLUMNS FROM `%s` LIKE %%s' % t, (c,))
        print('col', t, c, bool(cur.fetchone()))
    cur.execute('SHOW TABLES LIKE %s', ('shop_property%',))
    print('property tables', cur.fetchall())
    conn.close()
    print('SCHEMA DONE')


if __name__ == '__main__':
    main()
