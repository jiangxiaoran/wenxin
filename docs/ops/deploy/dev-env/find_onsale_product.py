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
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8")
cur=c.cursor()
cur.execute("DESC shop_product_base")
cols=[r[0] for r in cur.fetchall()]
print("cols", cols)
# pick likely state fields
state_cols=[x for x in cols if 'state' in x.lower() or 'verify' in x.lower() or 'sale' in x.lower() or 'enable' in x.lower()]
print("stateish", state_cols)
# sample 3057
cur.execute("SELECT * FROM shop_product_base WHERE product_id=3057")
row=cur.fetchone()
if row:
  d=dict(zip(cols,row))
  for k in state_cols + ['product_id','product_name','product_spu']:
    if k in d: print("3057", k, d[k])
# find onsale candidates
# common ZeroPHP: product_state 1000 or 1 means on sale?
for sql in [
  "SELECT product_id,product_state,product_verify FROM shop_product_base WHERE product_state=1000 LIMIT 5",
  "SELECT product_id,product_state,product_verify FROM shop_product_base WHERE product_state=1 LIMIT 5",
  "SELECT product_state, COUNT(*) c FROM shop_product_base GROUP BY product_state ORDER BY c DESC LIMIT 20",
]:
  try:
    cur.execute(sql)
    print("OK", sql, cur.fetchall())
  except Exception as e:
    print("FAIL", sql, e)
c.close()
PY

# test first onsale id if any
python - <<'PY'
import pymysql,urllib
import subprocess
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8")
cur=c.cursor()
cur.execute("SELECT product_id,product_state FROM shop_product_base WHERE product_state=1000 LIMIT 3")
rows=cur.fetchall()
print("candidates", rows)
c.close()
for pid,_ in rows[:2]:
  url="http://127.0.0.1:8088/index.php?ctl=Product&met=detail&product_id=%s&typ=e"%pid
  out=subprocess.check_output(["curl","-sS","-o","/dev/null","-w","%{http_code} %{redirect_url}","--max-time","40","-H","Host: 154.9.226.169:8088",url])
  print("pid",pid,out)
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/find_onsale.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/find_onsale.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:6000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
