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
import pymysql, subprocess, socket

# verify DB state
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()
cur.execute("SELECT product_id,product_state_id,product_verify_id FROM shop_product_base WHERE product_id=3057")
print("base", cur.fetchone())
try:
  cur.execute("SELECT product_id,product_state_id,product_verify_id,store_is_open FROM shop_product_index WHERE product_id=3057")
  print("index", cur.fetchone())
except Exception as e:
  print("index err", e)
  cur.execute("DESC shop_product_index")
  print([r[0] for r in cur.fetchall() if 'state' in r[0] or 'verify' in r[0] or 'open' in r[0] or 'product_id'==r[0]])
  cur.execute("SELECT product_id,product_state_id,product_verify_id FROM shop_product_index WHERE product_id=3057")
  print("index2", cur.fetchone())

# item table?
for t in ["shop_product_item","shop_goods_base","shop_item_base"]:
  try:
    cur.execute("SHOW TABLES LIKE %s",(t,))
    if cur.fetchone():
      cur.execute("DESC `%s`"%t)
      cols=[r[0] for r in cur.fetchall()]
      print(t, "cols sample", [x for x in cols if 'state' in x or 'verify' in x or 'product' in x or 'item' in x][:20])
  except Exception as e:
    print(t,e)
c.close()

# flush redis db 1
s=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print("auth",repr(s.recv(64)))
s.sendall("SELECT 1\r\n"); print("sel",repr(s.recv(64)))
s.sendall("FLUSHDB\r\n"); print("flush",repr(s.recv(64)))
s.close()

def hit(pid):
  url="http://127.0.0.1:8088/index.php?ctl=Product&met=detail&product_id=%s&typ=e"%pid
  out=subprocess.check_output([
    "curl","-sS","-o","/tmp/p.html","-D","/tmp/p.hdr","-w","%{http_code}",
    "--max-time","50","-H","Host: 154.9.226.169:8088", url])
  hdr=open("/tmp/p.hdr").read()
  loc=[l for l in hdr.splitlines() if l.lower().startswith("location:")]
  print("HIT", pid, "code", out, "loc", loc[:1])
  if not loc:
    body=open("/tmp/p.html").read(400)
    print(body[:300].replace("\n"," "))

hit(3057)
hit(1512)
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/flush_redis_retest.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/flush_redis_retest.sh', timeout=150)
print(o.read().decode('utf-8', 'replace')[:6000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
