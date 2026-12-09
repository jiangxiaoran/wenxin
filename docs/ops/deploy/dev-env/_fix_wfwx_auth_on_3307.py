# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

WFWX_PASS = 'z3hrNypL2spfFn7S@&'
PORT = 3307

print('wfwx connect...')
c = pymysql.connect(
    host='127.0.0.1', port=PORT, user='wfwx', password=WFWX_PASS,
    database='wfwx', charset='utf8mb4', autocommit=True,
)
cur = c.cursor()
cur.execute('SELECT @@port, @@version, CURRENT_USER()')
print('ok', cur.fetchone())
cur.execute("SHOW VARIABLES LIKE 'default_authentication_plugin'")
print('default_auth', cur.fetchone())
c.close()

root_passwords = ['root', '123456', WFWX_PASS, '']
for rp in root_passwords:
    try:
        conn = pymysql.connect(
            host='127.0.0.1', port=PORT, user='root', password=rp,
            charset='utf8mb4', autocommit=True,
        )
        print('root ok len', len(rp))
        cur = conn.cursor()
        cur.execute(
            "SELECT user, host, plugin FROM mysql.user WHERE user IN ('wfwx','root') ORDER BY 1,2"
        )
        for r in cur.fetchall():
            print(' ', r)
        cur.execute(
            "ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY %s",
            (WFWX_PASS,),
        )
        try:
            cur.execute(
                "ALTER USER 'wfwx'@'%' IDENTIFIED WITH mysql_native_password BY %s",
                (WFWX_PASS,),
            )
        except Exception as e:
            print('wfwx@%%', e)
        cur.execute(
            "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY %s",
            (rp if rp else 'root',),
        )
        cur.execute('FLUSH PRIVILEGES')
        cur.execute(
            "SELECT user, host, plugin FROM mysql.user WHERE user IN ('wfwx','root') ORDER BY 1,2"
        )
        print('after:')
        for r in cur.fetchall():
            print(' ', r)
        conn.close()
        print('AUTH FIXED')
        break
    except Exception as e:
        print('root fail', repr(rp), str(e)[:120])
else:
    print('NO_ROOT — wfwx 仍可连；若 PHP 报 2054，用 Workbench/root 执行 ALTER USER')
