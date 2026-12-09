# -*- coding: utf-8 -*-
"""经测试机直连 47.94.34.162：建库、建账号、导入 wfwx.sql。"""
from __future__ import print_function

import os
import sys
import time

import paramiko

APP_HOST = '154.9.226.169'
APP_PASS = os.environ['OPS_SSH_PASS']
DB_HOST = '47.94.34.162'
ROOT_PASS = os.environ['DEV_MYSQL_PASS']
REDIS_PASS = os.environ['DEV_REDIS_PASS']
APP_DB_USER = 'wfwx'
APP_DB_PASS = os.environ.get('DEV_APP_DB_PASS', 'WfwxDev@2026')
DB_NAME = 'wfwx'
LOCAL_SQL = os.path.abspath(os.path.join(
    os.path.dirname(__file__), '..', '..', '..', '..', 'wfwx.sql'))
REMOTE_SQL = '/tmp/wfwx.sql'


def ssh_connect():
    c = paramiko.SSHClient()
    c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    c.connect(APP_HOST, username='root', password=APP_PASS, timeout=30,
              allow_agent=False, look_for_keys=False)
    return c


def run(c, cmd, timeout=600):
    print('>>', cmd[:220])
    _, o, e = c.exec_command(cmd, timeout=timeout)
    out = o.read().decode('utf-8', 'replace')
    err = e.read().decode('utf-8', 'replace')
    code = o.channel.recv_exit_status()
    if out:
        print(out[:4000])
    if err:
        print(err[:2000], file=sys.stderr)
    return code, out, err


def main():
    if not os.path.isfile(LOCAL_SQL):
        print('missing', LOCAL_SQL, file=sys.stderr)
        sys.exit(2)
    print('sql', LOCAL_SQL, '%.1f MB' % (os.path.getsize(LOCAL_SQL) / 1024.0 / 1024.0))

    c = ssh_connect()
    run(c, 'mkdir -p /opt/mall-dev && chmod 700 /opt/mall-dev')

    # MySQL 8 client (mariadb 5.5 client cannot auth to 8.0 sha2)
    run(c, '''
set -e
if mysql --version 2>/dev/null | grep -q "8\\."; then
  mysql --version; exit 0
fi
cd /tmp
if [ ! -f mysql80-community-release-el7-11.noarch.rpm ]; then
  curl -fsSL -o mysql80-community-release-el7-11.noarch.rpm \
    https://repo.mysql.com/mysql80-community-release-el7-11.noarch.rpm || \
  wget -q -O mysql80-community-release-el7-11.noarch.rpm \
    https://repo.mysql.com/mysql80-community-release-el7-11.noarch.rpm
fi
rpm -Uvh mysql80-community-release-el7-11.noarch.rpm 2>/dev/null || true
yum -y install mysql-community-client 2>&1 | tail -20
mysql --version
''', timeout=600)

    setup_py = '''# -*- coding: utf-8 -*-
import pymysql
conn = pymysql.connect(host=%(h)r, port=3306, user="root", password=%(rp)r,
                       connect_timeout=20, charset="utf8mb4", autocommit=True)
cur = conn.cursor()
cur.execute("CREATE DATABASE IF NOT EXISTS `%(db)s` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci")
try:
    cur.execute("CREATE USER %(u)r@%%%% IDENTIFIED BY %(ap)r")
except Exception as e:
    print("create_user", e)
try:
    cur.execute("ALTER USER %(u)r@%%%% IDENTIFIED WITH mysql_native_password BY %(ap)r")
except Exception as e:
    print("alter_user", e)
cur.execute("GRANT ALL PRIVILEGES ON `%(db)s`.* TO %(u)r@%%%%")
cur.execute("FLUSH PRIVILEGES")
cur.execute("SELECT user,host,plugin FROM mysql.user WHERE user=%(u)r")
print("USER", cur.fetchall())
conn.close()
print("SETUP_OK")
''' % {'h': DB_HOST, 'rp': ROOT_PASS, 'db': DB_NAME, 'u': APP_DB_USER, 'ap': APP_DB_PASS}

    sftp = c.open_sftp()
    with sftp.file('/tmp/setup_wfwx_db.py', 'w') as f:
        f.write(setup_py)
    print('upload sql...')
    t0 = time.time()
    sftp.put(LOCAL_SQL, REMOTE_SQL)
    print('uploaded %.0fs' % (time.time() - t0))
    sftp.close()

    run(c, 'python /tmp/setup_wfwx_db.py', timeout=60)

    # import via mysql 8 client
    # password with @ — use defaults-extra-file
    cnf = (
        '[client]\n'
        'host=%s\n'
        'port=3306\n'
        'user=root\n'
        'password=%s\n'
        'default-character-set=utf8mb4\n'
    ) % (DB_HOST, ROOT_PASS)
    sftp = c.open_sftp()
    with sftp.file('/opt/mall-dev/mysql-root.cnf', 'w') as f:
        f.write(cnf)
    sftp.close()
    run(c, 'chmod 600 /opt/mall-dev/mysql-root.cnf')

    print('import start...')
    code, out, err = run(c, (
        'mysql --defaults-extra-file=/opt/mall-dev/mysql-root.cnf '
        '--database=%s < %s; echo EXIT:$?'
    ) % (DB_NAME, REMOTE_SQL), timeout=7200)

    run(c, (
        'mysql --defaults-extra-file=/opt/mall-dev/mysql-root.cnf -N -e '
        '"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=\'%s\'"'
    ) % DB_NAME, timeout=60)

    # app user cnf + secrets
    app_cnf = (
        '[client]\n'
        'host=%s\n'
        'port=3306\n'
        'user=%s\n'
        'password=%s\n'
        'database=%s\n'
    ) % (DB_HOST, APP_DB_USER, APP_DB_PASS, DB_NAME)
    secrets = (
        'DB_HOST=%s\nDB_PORT=3306\nDB_NAME=%s\nDB_USER=%s\nDB_PASS=%s\n'
        'REDIS_HOST=%s\nREDIS_PORT=6379\nREDIS_PASS=%s\n'
        'MYSQL_ROOT_NOTE=root password is DEV_MYSQL_PASS used only on server cnf\n'
    ) % (DB_HOST, DB_NAME, APP_DB_USER, APP_DB_PASS, DB_HOST, REDIS_PASS)

    sftp = c.open_sftp()
    with sftp.file('/opt/mall-dev/mysql-app.cnf', 'w') as f:
        f.write(app_cnf)
    with sftp.file('/opt/mall-dev/secrets.env', 'w') as f:
        f.write(secrets)
    sftp.close()
    run(c, 'chmod 600 /opt/mall-dev/mysql-app.cnf /opt/mall-dev/secrets.env /opt/mall-dev/mysql-root.cnf')
    run(c, 'mysql --defaults-extra-file=/opt/mall-dev/mysql-app.cnf -N -e "SHOW TABLES" | wc -l', timeout=60)

    # redis check again
    run(c, '''python - <<'PY'
import socket
s=socket.socket(); s.settimeout(8); s.connect(("%s",6379))
s.sendall("AUTH %s\\r\\n"); print(repr(s.recv(64)))
s.sendall("PING\\r\\n"); print(repr(s.recv(64)))
PY''' % (DB_HOST, REDIS_PASS), timeout=30)

    c.close()
    print('DONE')
    print('DB %s.%s user %s (native password)' % (DB_HOST, DB_NAME, APP_DB_USER))
    print('secrets: /opt/mall-dev/secrets.env on %s' % APP_HOST)


if __name__ == '__main__':
    main()
