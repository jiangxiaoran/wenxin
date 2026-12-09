# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

conn = pymysql.connect(
    host='127.0.0.1', port=3306, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx', charset='utf8mb4',
)
cur = conn.cursor()
cur.execute('SHOW TABLES')
tables = [r[0] for r in cur.fetchall()]
print('table_count', len(tables))
for key in ('user', 'goods', 'order', 'property', 'channel', 'points'):
    hit = [t for t in tables if key in t.lower()]
    print(key, len(hit), hit[:12])
conn.close()
