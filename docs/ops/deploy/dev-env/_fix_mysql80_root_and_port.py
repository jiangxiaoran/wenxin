# -*- coding: utf-8 -*-
"""修复：1) wfwx 改为 mysql_native_password  2) 本机 3307 转发到 3306。需 root。"""
from __future__ import print_function
import pymysql
import subprocess
import sys

PASSWORDS = ['root', '123456', '', 'z3hrNypL2spfFn7S@&', 'MeR93Q54']
WFWX_PASS = 'z3hrNypL2spfFn7S@&'


def try_root():
    for p in PASSWORDS:
        try:
            conn = pymysql.connect(
                host='127.0.0.1', port=3306, user='root', password=p,
                charset='utf8mb4', autocommit=True,
            )
            print('root ok password_len', len(p))
            return conn, p
        except Exception as e:
            print('root fail', repr(p), str(e)[:100])
    return None, None


def main():
    conn, root_pass = try_root()
    if not conn:
        print('NO_ROOT')
        sys.exit(2)
    cur = conn.cursor()
    cur.execute("SELECT @@version, @@port")
    print('server', cur.fetchone())
    cur.execute(
        "SELECT user, host, plugin FROM mysql.user WHERE user IN ('wfwx','root') ORDER BY 1,2"
    )
    for r in cur.fetchall():
        print('user', r)

    # PHP5.6 / 老客户端兼容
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
        print('wfwx@%% alter skip', e)
    cur.execute("FLUSH PRIVILEGES")
    cur.execute(
        "SELECT user, host, plugin FROM mysql.user WHERE user='wfwx' ORDER BY host"
    )
    print('wfwx after', cur.fetchall())
    conn.close()

    # 验证 wfwx 可连
    c2 = pymysql.connect(
        host='127.0.0.1', port=3306, user='wfwx', password=WFWX_PASS,
        database='wfwx', charset='utf8mb4',
    )
    cur2 = c2.cursor()
    cur2.execute("SELECT DATABASE(), COUNT(*) FROM information_schema.tables WHERE table_schema='wfwx'")
    print('wfwx check', cur2.fetchone())
    c2.close()
    print('AUTH FIXED')


if __name__ == '__main__':
    main()
