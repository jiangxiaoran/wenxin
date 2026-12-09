# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import select
import socket
import sys
import threading
import time

import paramiko

REMOTE = '154.9.226.169'
PASS = os.environ['OPS_SSH_PASS']


def handler(chan):
    sock = socket.socket()
    try:
        sock.connect(('127.0.0.1', 3307))
    except Exception as e:
        print('local fail', e)
        chan.close()
        return
    while True:
        r, _, _ = select.select([sock, chan], [], [], 1)
        if sock in r:
            data = sock.recv(65536)
            if not data:
                break
            chan.sendall(data)
        if chan in r:
            data = chan.recv(65536)
            if not data:
                break
            sock.sendall(data)
    chan.close()
    sock.close()


def main():
    print('connecting', flush=True)
    client = paramiko.SSHClient()
    client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    client.connect(
        REMOTE, username='root', password=PASS, timeout=25,
        allow_agent=False, look_for_keys=False, banner_timeout=25,
    )
    print('ssh ok', flush=True)
    t = client.get_transport()
    t.set_keepalive(30)
    try:
        t.cancel_port_forward('127.0.0.1', 3307)
    except Exception:
        pass
    t.request_port_forward('127.0.0.1', 3307)
    print('forward requested', flush=True)

    stop = threading.Event()

    def accept_loop():
        while not stop.is_set() and t.is_active():
            ch = t.accept(1)
            if ch is not None:
                threading.Thread(target=handler, args=(ch,)).start()

    threading.Thread(target=accept_loop, daemon=True).start()
    time.sleep(0.5)

    remote_py = r'''
import pymysql
c = pymysql.connect(host="127.0.0.1", port=3307, user="wfwx",
                    password="z3hrNypL2spfFn7S@&", database="wfwx",
                    connect_timeout=10)
cur = c.cursor()
cur.execute("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='wfwx'")
print("TUNNEL_OK", cur.fetchone()[0])
c.close()
'''
    sftp = client.open_sftp()
    with sftp.file('/tmp/test_tunnel_mysql.py', 'w') as f:
        f.write(remote_py)
    sftp.close()
    _, o, e = client.exec_command('ss -lntn | grep 3307; python /tmp/test_tunnel_mysql.py', timeout=30)
    print(o.read().decode('utf-8', 'replace'), flush=True)
    err = e.read().decode('utf-8', 'replace')
    if err:
        print('ERR', err, flush=True)
    stop.set()
    client.close()
    print('done', flush=True)


if __name__ == '__main__':
    main()
