# -*- coding: utf-8 -*-
"""
1) 尝试用 wfwx 自身改成 mysql_native_password（供 PHP5.6）
2) 在 3307 起 TCP 转发到 3306（无需管理员 portproxy）
"""
from __future__ import print_function
import pymysql
import select
import socket
import threading
import time

WFWX_PASS = 'z3hrNypL2spfFn7S@&'


def fix_auth():
    conn = pymysql.connect(
        host='127.0.0.1', port=3306, user='wfwx', password=WFWX_PASS,
        database='wfwx', charset='utf8mb4', autocommit=True,
    )
    cur = conn.cursor()
    try:
        # MySQL 8 允许用户改自己的认证方式（部分环境需权限）
        cur.execute(
            "ALTER USER CURRENT_USER() IDENTIFIED WITH mysql_native_password BY %s",
            (WFWX_PASS,),
        )
        cur.execute('FLUSH PRIVILEGES')
        print('AUTH: ALTER CURRENT_USER OK')
    except Exception as e:
        print('AUTH: ALTER CURRENT_USER FAIL:', e)
        try:
            cur.execute(
                "ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY %s",
                (WFWX_PASS,),
            )
            cur.execute('FLUSH PRIVILEGES')
            print('AUTH: ALTER wfwx@localhost OK')
        except Exception as e2:
            print('AUTH: ALTER wfwx@localhost FAIL:', e2)
            print('AUTH: need MySQL root to run:')
            print("  ALTER USER 'wfwx'@'%' IDENTIFIED WITH mysql_native_password BY '...';")
            print("  ALTER USER 'wfwx'@'localhost' IDENTIFIED WITH mysql_native_password BY '...'; FLUSH PRIVILEGES;")
    finally:
        conn.close()


def pipe(a, b):
    try:
        while True:
            r, _, _ = select.select([a, b], [], [], 60)
            if not r:
                continue
            for src in r:
                dst = b if src is a else a
                data = src.recv(65536)
                if not data:
                    return
                dst.sendall(data)
    except Exception:
        pass
    finally:
        try:
            a.close()
        except Exception:
            pass
        try:
            b.close()
        except Exception:
            pass


def handle(client):
    upstream = socket.socket()
    try:
        upstream.connect(('127.0.0.1', 3306))
    except Exception as e:
        print('upstream fail', e)
        client.close()
        return
    t = threading.Thread(target=pipe, args=(client, upstream))
    t.daemon = True
    t.start()
    pipe(upstream, client)


def serve_proxy():
    srv = socket.socket()
    srv.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
    srv.bind(('127.0.0.1', 3307))
    srv.listen(50)
    print('PROXY READY 127.0.0.1:3307 -> 127.0.0.1:3306', flush=True)
    while True:
        cli, addr = srv.accept()
        t = threading.Thread(target=handle, args=(cli,))
        t.daemon = True
        t.start()


if __name__ == '__main__':
    fix_auth()
    serve_proxy()
