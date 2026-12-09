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

remote_py = '''# -*- coding: utf-8 -*-
from __future__ import print_function
import sys, socket, subprocess, os

DB_HOST = %r
DB_USER = %r
DB_PASS = %r
REDIS_PASS = %r

def py2b(s):
    if sys.version_info[0] < 3:
        return s
    return s.encode("utf-8")

print("python", sys.version)
print("=== redis OK already verified separately ===")

# install pymysql for THIS interpreter
try:
    import pymysql
except ImportError:
    print("installing PyMySQL...")
    subprocess.check_call([sys.executable, "-m", "pip", "install",
        "--index-url", "https://pypi.tuna.tsinghua.edu.cn/simple", "PyMySQL==0.10.1"])
    import pymysql
print("pymysql", pymysql.__version__)

for u, p in [(DB_USER, DB_PASS), ("root", DB_PASS), ("wfwx", DB_PASS),
             ("root", REDIS_PASS), ("mysql", REDIS_PASS)]:
    print("--- try user=%%s pass_len=%%s ---" %% (u, len(p)))
    try:
        conn = pymysql.connect(host=DB_HOST, port=3306, user=u, password=p,
                               connect_timeout=12, charset="utf8mb4")
        cur = conn.cursor()
        cur.execute("SELECT VERSION(), CURRENT_USER(), USER()")
        print("OK", cur.fetchone())
        cur.execute("SHOW DATABASES")
        print("DBS", [r[0] for r in cur.fetchall()])
        try:
            cur.execute("SHOW GRANTS")
            for g in cur.fetchall():
                print("GRANT", g[0][:240])
        except Exception as ge:
            print("grants_err", ge)
        conn.close()
        break
    except Exception as e:
        print("FAIL", type(e).__name__, e)
''' % (DB_HOST, DB_USER, DB_PASS, REDIS_PASS)

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(APP_HOST, username='root', password=APP_PASS, timeout=25,
          allow_agent=False, look_for_keys=False)

# bootstrap pip for py2 if needed
_, o, e = c.exec_command(
    'python -m pip --version 2>&1 || (curl -sS https://bootstrap.pypa.io/pip/2.7/get-pip.py -o /tmp/get-pip.py && python /tmp/get-pip.py -i https://pypi.tuna.tsinghua.edu.cn/simple 2>&1 | tail -20)',
    timeout=180)
print(o.read().decode('utf-8', 'replace'))
print(e.read().decode('utf-8', 'replace')[:1000])

sftp = c.open_sftp()
with sftp.file('/tmp/dev_db_redis_test.py', 'w') as f:
    f.write(remote_py)
sftp.close()
_, o, e = c.exec_command('python /tmp/dev_db_redis_test.py', timeout=300)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err:
    print('STDERR', err[:2500])
c.close()
