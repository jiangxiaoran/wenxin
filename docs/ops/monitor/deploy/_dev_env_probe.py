# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

APP_HOST = '154.9.226.169'
APP_PASS = os.environ['OPS_SSH_PASS']
DB_HOST = '47.94.34.162'
DB_USER = 'mysql'
DB_PASS = os.environ['DEV_MYSQL_PASS']
REDIS_PASS = os.environ['DEV_REDIS_PASS']

cmds = [
    'which mysql redis-cli nc timeout 2>&1; rpm -q mysql mariadb 2>&1 | head',
    'timeout 5 bash -c "echo >/dev/tcp/%s/3306" && echo MYSQL_PORT_OK || echo MYSQL_PORT_FAIL' % DB_HOST,
    'timeout 5 bash -c "echo >/dev/tcp/%s/6379" && echo REDIS_PORT_OK || echo REDIS_PORT_FAIL' % DB_HOST,
    # mysql ping if client exists
    'mysql --version 2>&1 || yum -y install mysql 2>&1 | tail -5',
]

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(APP_HOST, username='root', password=APP_PASS, timeout=25,
          allow_agent=False, look_for_keys=False)

for cmd in cmds:
    print('====', cmd)
    _, o, e = c.exec_command(cmd, timeout=120)
    print((o.read() or e.read()).decode('utf-8', 'replace')[:2000])

# mysql connect test
mysql_cmd = (
    "mysql -h%s -P3306 -u%s -p'%s' -e \"SELECT VERSION() AS v; SHOW DATABASES;\" 2>&1"
    % (DB_HOST, DB_USER, DB_PASS.replace("'", "'\\''"))
)
print('==== mysql connect')
_, o, e = c.exec_command(mysql_cmd, timeout=60)
print((o.read() or e.read()).decode('utf-8', 'replace')[:3000])

# redis
redis_cmd = (
    "python - <<'PY'\n"
    "import socket\n"
    "s=socket.socket(); s.settimeout(8)\n"
    "s.connect(('%s',6379))\n"
    "def recv():\n"
    "    return s.recv(4096)\n"
    "s.sendall(b'AUTH %s\\r\\n' % b'%s')\n"
    "print(repr(recv()))\n"
    "s.sendall(b'PING\\r\\n')\n"
    "print(repr(recv()))\n"
    "s.sendall(b'INFO server\\r\\n')\n"
    "print(recv()[:300])\n"
    "s.close()\n"
    "PY" % (DB_HOST, REDIS_PASS)
)
# fix - the above is messy for py2. Simpler with redis-cli or raw
redis_cmd = (
    "(command -v redis-cli >/dev/null && redis-cli -h %s -a '%s' ping) || "
    "python -c \"\n"
    "import socket\n"
    "s=socket.socket(); s.settimeout(8); s.connect(('%s',6379))\n"
    "s.sendall('AUTH %s\\r\\n'); print(s.recv(256))\n"
    "s.sendall('PING\\r\\n'); print(s.recv(256))\n"
    "\"" % (DB_HOST, REDIS_PASS.replace("'", "'\\''"), DB_HOST, REDIS_PASS)
)
print('==== redis connect')
_, o, e = c.exec_command(redis_cmd, timeout=30)
print((o.read() or e.read()).decode('utf-8', 'replace')[:2000])

c.close()
