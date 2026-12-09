# -*- coding: utf-8 -*-
from __future__ import print_function

import os
import sys
import tarfile
import time

import paramiko

APP_HOST = '154.9.226.169'
APP_PASS = os.environ['OPS_SSH_PASS']
REDIS_HOST = '47.94.34.162'
REDIS_PASS = os.environ.get('DEV_REDIS_PASS', '20030615z')
ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..', '..'))
# deploy/dev-env -> deploy -> ops -> docs -> code : 4 levels
REMOTE_ROOT = '/home/wwwroot/mall-dev'
TAR_LOCAL = os.path.join(os.environ.get('TEMP', '/tmp'), 'mall-dev-code.tgz')
TAR_REMOTE = '/tmp/mall-dev-code.tgz'

EXCLUDE_PREFIX = (
    'docs/', '.git/', '.cursor/', 'uniapp/', 'xcxfile/',
    'shop/data/', 'shop_admin/data/', 'account/data/',
)
EXCLUDE_NAMES = {
    'wfwx.sql', '.gitignore', '.gitlab-ci.yml',
    'prod-default.sha256', 'prod-default2.sha256',
}


def exclude(ti):
    name = ti.name.replace('\\', '/')
    if name.startswith('./'):
        name = name[2:]
    base = os.path.basename(name)
    if base in EXCLUDE_NAMES or base.endswith('.sha256'):
        return None
    for p in EXCLUDE_PREFIX:
        if name == p.rstrip('/') or name.startswith(p):
            return None
    return ti


def make_tar():
    print('packing', ROOT)
    n = 0
    with tarfile.open(TAR_LOCAL, 'w:gz') as tar:
        for root, dirs, files in os.walk(ROOT):
            rel_root = os.path.relpath(root, ROOT).replace('\\', '/')
            if rel_root == '.':
                rel_root = ''
            # prune dirs
            keep = []
            for d in dirs:
                rel = (d if not rel_root else rel_root + '/' + d) + '/'
                skip = False
                for p in EXCLUDE_PREFIX:
                    if rel == p or rel.startswith(p) or p.rstrip('/') == rel.rstrip('/'):
                        skip = True
                        break
                if not skip and d not in ('.git', '.cursor', 'docs', 'uniapp', 'xcxfile'):
                    # also skip data dirs under apps
                    if d == 'data' and rel_root in ('shop', 'shop_admin', 'account'):
                        skip = True
                if not skip:
                    keep.append(d)
            dirs[:] = keep
            for fn in files:
                rel = fn if not rel_root else rel_root + '/' + fn
                if fn in EXCLUDE_NAMES or fn.endswith('.sha256'):
                    continue
                if any(rel.startswith(p) or rel == p.rstrip('/') for p in EXCLUDE_PREFIX):
                    continue
                full = os.path.join(root, fn)
                tar.add(full, arcname=rel)
                n += 1
                if n % 2000 == 0:
                    print('  files', n)
    print('packed files~', n, 'sizeMB', os.path.getsize(TAR_LOCAL) / 1024.0 / 1024.0)
    return TAR_LOCAL


def run(ssh, cmd, timeout=600):
    print('>>', cmd[:200])
    _, o, e = ssh.exec_command(cmd, timeout=timeout)
    out = o.read().decode('utf-8', 'replace')
    err = e.read().decode('utf-8', 'replace')
    code = o.channel.recv_exit_status()
    if out:
        print(out[:3000])
    if err and code != 0:
        print(err[:1500], file=sys.stderr)
    return code, out, err


def write_redis_configs(sftp):
    redis_ini = '''<?php
return [
    'redis_cfg' => [
        'host' => '%s',
        'port' => '6379',
        'expire' => 3600,
        'password' => '%s',
        'db' => 1,
        'timeout' => 10
    ]
];
''' % (REDIS_HOST, REDIS_PASS)
    # patch cache.ini.php redis hosts via remote sed later; write overlay snippet
    with sftp.file(REMOTE_ROOT + '/shop/configs/redis.ini.php', 'w') as f:
        f.write(redis_ini)


def main():
    make_tar()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(APP_HOST, username='root', password=APP_PASS, timeout=30,
                allow_agent=False, look_for_keys=False)

    # upload setup script
    local_setup = os.path.join(os.path.dirname(__file__), 'setup_app_server.sh')
    sftp = ssh.open_sftp()
    sftp.put(local_setup, '/tmp/setup_app_server.sh')
    print('upload tarball...')
    t0 = time.time()
    sftp.put(TAR_LOCAL, TAR_REMOTE)
    print('upload done %.0fs' % (time.time() - t0))
    sftp.close()

    run(ssh, 'bash /tmp/setup_app_server.sh', timeout=900)

    run(ssh, 'mkdir -p %s && rm -rf %s/* && tar -xzf %s -C %s && ls %s | head' % (
        REMOTE_ROOT, REMOTE_ROOT, TAR_REMOTE, REMOTE_ROOT, REMOTE_ROOT), timeout=300)

    # db.ini already 127.0.0.1:3307 — good for tunnel
    sftp = ssh.open_sftp()
    write_redis_configs(sftp)
    sftp.close()

    # patch cache.ini.php redis host/port/auth on server
    patch_py = (
        '# -*- coding: utf-8 -*-\n'
        'path = "/home/wwwroot/mall-dev/shop/configs/cache.ini.php"\n'
        'text = open(path, "rb").read()\n'
        'text = text.replace("127.0.0.1\' => \'6380\'", "47.94.34.162\' => \'6379\'")\n'
        'text = text.replace("\'auth\'=>\'foobared987\'", "\'auth\'=>\'%s\'")\n'
        'text = text.replace("\'auth\' => \'foobared987\'", "\'auth\' => \'%s\'")\n'
        'open(path, "wb").write(text)\n'
        'print("cache.ini patched")\n'
    ) % (REDIS_PASS, REDIS_PASS)
    sftp = ssh.open_sftp()
    with sftp.file('/tmp/patch_cache_redis.py', 'w') as f:
        f.write(patch_py)
    sftp.close()
    run(ssh, 'python /tmp/patch_cache_redis.py', timeout=30)

    # empty data dirs writable
    run(ssh, '''
APP=%s
mkdir -p $APP/shop/data/cache $APP/shop/data/logs $APP/shop/data/upload \
  $APP/shop_admin/data $APP/account/data
chown -R www:www $APP || chown -R nginx:nginx $APP || true
chmod -R 775 $APP/shop/data $APP/shop_admin/data $APP/account/data || true
''' % REMOTE_ROOT, timeout=60)

    # verify tunnel mysql from 154
    run(ssh, '''python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8)
cur=c.cursor(); cur.execute("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='wfwx'")
print("TUNNEL_MYSQL_OK tables", cur.fetchone()[0]); c.close()
PY''', timeout=30)

    redis_py = (
        'import socket\n'
        's=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))\n'
        's.sendall("AUTH %s\\r\\n"); print("REDIS", repr(s.recv(64)))\n'
        's.sendall("PING\\r\\n"); print(repr(s.recv(64))); s.close()\n'
    ) % REDIS_PASS
    sftp = ssh.open_sftp()
    with sftp.file('/tmp/check_redis.py', 'w') as f:
        f.write(redis_py)
    sftp.close()
    run(ssh, 'python /tmp/check_redis.py', timeout=30)

    run(ssh, 'curl -sI http://127.0.0.1:8088/ | head -15; curl -s http://127.0.0.1:8088/index.php 2>&1 | head -c 400', timeout=30)

    ssh.close()
    print('DONE http://%s:8088/' % APP_HOST)


if __name__ == '__main__':
    main()
