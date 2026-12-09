# -*- coding: utf-8 -*-
"""
本机用 PHP 内置服务器时，后台会 curl shop_app_url / passport_app_url。
内置服务器单线程：若与 administrator 同端口，会卡死（__init__.php curl_exec 超时）。

因此本地验收必须三端口（只改 DB 配置，不改业务代码）：
  - 8080  后台/前台入口（浏览器打开）
  - 8081  shop API（shop_app_url）
  - 8082  通行证（passport_app_url）

测完务必 --restore，并清 Redis base_config 缓存。
"""
from __future__ import print_function
import argparse
import json
import os
import socket
import pymysql

SHOP_UI_PORT = int(os.environ.get('LOCAL_SHOP_UI_PORT', '8080'))
SHOP_API_PORT = int(os.environ.get('LOCAL_SHOP_API_PORT', '8081'))
ACCOUNT_PORT = int(os.environ.get('LOCAL_ACCOUNT_PORT', '8082'))

LOCAL_PASSPORT = 'http://127.0.0.1:%d/account.php' % ACCOUNT_PORT
LOCAL_SHOP = 'http://127.0.0.1:%d/index.php' % SHOP_API_PORT

BACKUP = os.path.join(os.path.dirname(os.path.abspath(__file__)), '_passport_backup.json')
KEYS = {
    'passport_app_url': LOCAL_PASSPORT,
    'shop_app_url': LOCAL_SHOP,
}
REDIS_KEYS = [
    'c|20250527001|base_config|basepassport_app_url',
    'c|20250527001|base_config|baseshop_app_url',
]


def conn():
    return pymysql.connect(
        host='127.0.0.1', port=3307, user='wfwx',
        password='z3hrNypL2spfFn7S@&', database='wfwx',
        charset='utf8mb4', autocommit=True,
    )


def redis_del_config():
    try:
        s = socket.socket()
        s.settimeout(3)
        s.connect(('127.0.0.1', 6380))
        s.sendall(b'AUTH foobared987\r\n')
        s.recv(64)
        for k in REDIS_KEYS:
            s.sendall(('DEL %s\r\n' % k).encode())
            print('REDIS DEL', k, s.recv(32).strip())
        s.close()
    except Exception as e:
        print('REDIS skip:', e)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--restore', action='store_true')
    ap.add_argument('--apply', action='store_true')
    args = ap.parse_args()
    c = conn()
    cur = c.cursor()
    tables = ['shop_base_config', 'admin_base_config', 'account_base_config']

    if args.apply:
        bak = {}
        for t in tables:
            bak[t] = {}
            for k in KEYS:
                cur.execute(
                    'SELECT config_value FROM `%s` WHERE config_key=%%s' % t, (k,)
                )
                row = cur.fetchone()
                bak[t][k] = row[0] if row else None
                cur.execute(
                    'UPDATE `%s` SET config_value=%%s WHERE config_key=%%s' % t,
                    (KEYS[k], k),
                )
                print('SET', t, k, '->', KEYS[k])
        with open(BACKUP, 'w', encoding='utf-8') as f:
            json.dump(bak, f, ensure_ascii=False, indent=2)
        redis_del_config()
        print('Backup:', BACKUP)
        print('Need 3 PHP servers:')
        print('  php -S 127.0.0.1:%d -t <root> <router>   # UI' % SHOP_UI_PORT)
        print('  php -S 127.0.0.1:%d -t <root> <router>   # shop API' % SHOP_API_PORT)
        print('  php -S 127.0.0.1:%d -t <root> <router>   # passport' % ACCOUNT_PORT)
        print('Open: http://127.0.0.1:%d/administrator.php' % SHOP_UI_PORT)

    elif args.restore:
        with open(BACKUP, encoding='utf-8') as f:
            bak = json.load(f)
        for t, kv in bak.items():
            for k, v in kv.items():
                if v is None:
                    continue
                cur.execute(
                    'UPDATE `%s` SET config_value=%%s WHERE config_key=%%s' % t,
                    (v, k),
                )
                print('RESTORE', t, k, '->', v)
        redis_del_config()
        print('Restored')
    else:
        ap.print_help()
    c.close()


if __name__ == '__main__':
    main()
