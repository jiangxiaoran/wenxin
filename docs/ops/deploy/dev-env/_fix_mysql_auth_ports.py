# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

# try common root passwords empty / known; then wfwx
candidates = [
    dict(user='wfwx', password='z3hrNypL2spfFn7S@&', database='wfwx'),
    dict(user='root', password=''),
    dict(user='root', password='root'),
    dict(user='root', password='123456'),
]

conn = None
for c in candidates:
    try:
        conn = pymysql.connect(host='127.0.0.1', port=3306, charset='utf8mb4', **c)
        print('connected as', c['user'])
        break
    except Exception as e:
        print('fail', c['user'], str(e)[:120])

if not conn:
    raise SystemExit('cannot connect 3306')

cur = conn.cursor()
cur.execute("SELECT @@version, @@port, @@datadir")
print('server', cur.fetchone())
cur.execute(
    "SELECT user, host, plugin, LEFT(authentication_string,12) AS auth_prefix "
    "FROM mysql.user WHERE user IN ('wfwx','root') ORDER BY user, host"
)
print('users:')
for row in cur.fetchall():
    print(' ', row)
cur.execute("SHOW VARIABLES LIKE 'default_authentication_plugin'")
print('default_auth', cur.fetchone())
conn.close()
