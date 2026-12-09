# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql
import socket

WFWX_PASS = 'z3hrNypL2spfFn7S@&'


def port_open(port):
    s = socket.socket()
    s.settimeout(2)
    try:
        s.connect(('127.0.0.1', port))
        s.close()
        return True
    except Exception as e:
        return False


print('listen 3306', port_open(3306), '3307', port_open(3307))

for port in (3306, 3307):
    try:
        c = pymysql.connect(
            host='127.0.0.1', port=port, user='wfwx', password=WFWX_PASS,
            database='wfwx', charset='utf8mb4', connect_timeout=5,
        )
        cur = c.cursor()
        cur.execute('SELECT @@port, @@version, CURRENT_USER()')
        print('connect', port, 'OK', cur.fetchone())
        try:
            cur.execute("SHOW VARIABLES LIKE 'default_authentication_plugin'")
            print(' default_auth', cur.fetchone())
        except Exception as e:
            print(' default_auth fail', e)
        c.close()
    except Exception as e:
        print('connect', port, 'FAIL', e)
