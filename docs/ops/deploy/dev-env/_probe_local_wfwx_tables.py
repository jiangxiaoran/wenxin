# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

conn = pymysql.connect(
    host='127.0.0.1', port=3306, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx', charset='utf8mb4',
)
cur = conn.cursor()
cur.execute("SHOW TABLES LIKE 'shop_property%'")
print('property tables', cur.fetchall())
cur.execute("SHOW TABLES LIKE 'shop_channel%'")
print('channel tables', cur.fetchall())
cur.execute('SHOW DATABASES')
print('dbs', cur.fetchall())
conn.close()
