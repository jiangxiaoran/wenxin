# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(
    '154.9.226.169', username='root', password=os.environ['OPS_SSH_PASS'],
    timeout=20, allow_agent=False, look_for_keys=False,
)
script = r'''
python - <<'PY'
# -*- coding: utf-8 -*-
import pymysql, subprocess
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()
cur.execute("SELECT product_state_id, COUNT(*) FROM shop_product_base GROUP BY product_state_id")
print("state dist", cur.fetchall())
cur.execute("SELECT product_id,product_name,product_state_id,product_verify_id FROM shop_product_base WHERE product_state_id=1001 AND product_verify_id=3001 LIMIT 5")
rows=cur.fetchall()
print("onsale", rows)
# put 3057 on shelf for homepage click test (local test DB only)
cur.execute("UPDATE shop_product_base SET product_state_id=1001 WHERE product_id=3057")
print("updated 3057", cur.rowcount)
# also index table if exists
try:
  cur.execute("UPDATE shop_product_index SET product_state_id=1001 WHERE product_id=3057")
  print("updated index", cur.rowcount)
except Exception as e:
  print("index", e)
c.close()

def hit(pid):
  url="http://127.0.0.1:8088/index.php?ctl=Product&met=detail&product_id=%s&typ=e"%pid
  out=subprocess.check_output([
    "curl","-sS","-o","/tmp/p.html","-w","%{http_code} %{url_effective}",
    "--max-time","45","-L","-H","Host: 154.9.226.169:8088", url])
  body=open("/tmp/p.html").read(300)
  print("HIT", pid, out)
  print(body[:200].replace("\n"," "))

hit(3057)
if rows:
  hit(rows[0][0])
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/fix_product_state.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/fix_product_state.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:5000])
print(e.read().decode('utf-8', 'replace')[:1000])
c.close()
