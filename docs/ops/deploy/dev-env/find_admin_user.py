# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host='127.0.0.1', port=3307, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx',
    connect_timeout=8, charset='utf8',
)
cur = c.cursor()
cur.execute("SHOW TABLES LIKE %s", ('%admin%',))
print('admin tables:', cur.fetchall()[:50])

# common ZeroPHP admin tables
for t in (
    'account_user_base',
    'account_user_info',
    'shop_admin_user',
    'admin_user_base',
    'shop_user_admin',
):
    try:
        cur.execute('SHOW TABLES LIKE %s', (t,))
        if not cur.fetchone():
            continue
        cur.execute('DESC `%s`' % t)
        cols = [r[0] for r in cur.fetchall()]
        print('\n==', t, 'cols', cols[:25])
    except Exception as e:
        print(t, e)

# look for is_admin / user_type fields
cur.execute("DESC account_user_base")
cols = [r[0] for r in cur.fetchall()]
print('\naccount_user_base cols', cols)
interesting = [x for x in cols if any(k in x.lower() for k in ('admin', 'type', 'state', 'account', 'password', 'rights', 'key'))]
print('interesting', interesting)

# sample possible admins
sqls = [
    "SELECT user_id,user_account,user_state,user_key FROM account_user_base WHERE user_account IN ('admin','administrator','root','test','demo') OR user_account LIKE 'admin%' LIMIT 20",
    "SELECT user_id,user_account,user_state FROM account_user_base ORDER BY user_id ASC LIMIT 15",
]
for sql in sqls:
    try:
        cur.execute(sql)
        print('\n', sql)
        for row in cur.fetchall():
            print(' ', row)
    except Exception as e:
        print('FAIL', e)

# rights / role tables
cur.execute("SHOW TABLES LIKE %s", ('%right%',))
print('\nrights tables', cur.fetchall()[:30])
cur.execute("SHOW TABLES LIKE %s", ('%role%',))
print('role tables', cur.fetchall()[:30])

c.close()
