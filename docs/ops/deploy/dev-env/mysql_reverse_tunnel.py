# -*- coding: utf-8 -*-
"""本机 MySQL:3307 <- 反向隧道 -> 154:127.0.0.1:3307  保持进程运行。"""
from __future__ import print_function

import os
import select
import socket
import sys
import threading
import time

import paramiko

REMOTE_HOST = os.environ.get('OPS_SSH_HOST', '154.9.226.169')
REMOTE_USER = os.environ.get('OPS_SSH_USER', 'root')
REMOTE_PASS = os.environ['OPS_SSH_PASS']
REMOTE_BIND = '127.0.0.1'
REMOTE_PORT = int(os.environ.get('DEV_TUNNEL_REMOTE_PORT', '3307'))
LOCAL_HOST = '127.0.0.1'
LOCAL_PORT = int(os.environ.get('DEV_TUNNEL_LOCAL_PORT', '3307'))


def handler(chan, host, port):
    sock = socket.socket()
    try:
        sock.connect((LOCAL_HOST, LOCAL_PORT))
    except Exception as e:
        print('local connect fail', e)
        chan.close()
        return
    while True:
        r, _, _ = select.select([sock, chan], [], [])
        if sock in r:
            data = sock.recv(1024 * 64)
            if not data:
                break
            chan.sendall(data)
        if chan in r:
            data = chan.recv(1024 * 64)
            if not data:
                break
            sock.sendall(data)
    chan.close()
    sock.close()


def main():
    while True:
        client = None
        try:
            client = paramiko.SSHClient()
            client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
            print('connect', REMOTE_HOST, flush=True)
            client.connect(
                REMOTE_HOST, username=REMOTE_USER, password=REMOTE_PASS,
                timeout=30, allow_agent=False, look_for_keys=False,
                banner_timeout=30,
            )
            transport = client.get_transport()
            transport.set_keepalive(30)
            try:
                transport.cancel_port_forward(REMOTE_BIND, REMOTE_PORT)
            except Exception:
                pass
            transport.request_port_forward(REMOTE_BIND, REMOTE_PORT)
            print('READY remote %s:%s -> local %s:%s' % (
                REMOTE_BIND, REMOTE_PORT, LOCAL_HOST, LOCAL_PORT), flush=True)

            while transport.is_active():
                chan = transport.accept(timeout=1.0)
                if chan is None:
                    continue
                t = threading.Thread(target=handler, args=(chan, LOCAL_HOST, LOCAL_PORT))
                t.daemon = True
                t.start()
        except KeyboardInterrupt:
            print('stop', flush=True)
            return
        except Exception as e:
            print('tunnel error', e, flush=True)
            time.sleep(5)
        finally:
            try:
                if client is not None:
                    client.close()
            except Exception:
                pass


if __name__ == '__main__':
    main()
