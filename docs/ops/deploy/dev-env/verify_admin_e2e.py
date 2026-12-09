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
from __future__ import print_function
import pymysql, socket, re, subprocess, json, urllib, urllib2, cookielib

GOOD="http://154.9.226.169:8088/account.php"
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8",autocommit=True)
cur=c.cursor()
for t in ["account_base_config","admin_base_config","shop_base_config","pay_base_config"]:
  cur.execute("UPDATE `%s` SET config_value=%%s WHERE config_key='passport_app_url'"%t, (GOOD,))
  print(t, "passport", cur.rowcount)
  cur.execute("UPDATE `%s` SET config_value=%%s WHERE config_key='shop_app_url'"%t, ("http://154.9.226.169:8088/index.php",))
  print(t, "shop", cur.rowcount)
c.close()

# clear redis passport on db0/db1
s=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); s.recv(32)
for db in (0,1):
  s.sendall("SELECT %d\r\n"%db); s.recv(32)
  s.sendall("DEL c|20250527001|base_config|basepassport_app_url\r\n"); print("del",db,s.recv(32).strip())
s.close()

# full browser-like flow with cookie jar
cj=cookielib.CookieJar()
opener=urllib2.build_opener(urllib2.HTTPCookieProcessor(cj))

def req(url, data=None, headers=None):
  h={"Host":"154.9.226.169:8088","User-Agent":"Mozilla/5.0"}
  if headers: h.update(headers)
  r=urllib2.Request(url, data=data, headers=h)
  try:
    resp=opener.open(r, timeout=30)
    body=resp.read()
    return resp.getcode(), dict(resp.info()), body
  except urllib2.HTTPError as e:
    return e.code, dict(e.hdrs), e.read()

# hop1
code,hdr,body=req("http://127.0.0.1:8088/administrator.php")
print("hop1", code, hdr.get("location") or hdr.get("Location"))
loc=hdr.get("location") or hdr.get("Location")
# hop2
if loc:
  loc2=loc.replace("http://154.9.226.169:8088","http://127.0.0.1:8088")
  code,hdr,body=req(loc2)
  print("hop2", code, hdr.get("location") or hdr.get("Location"))
  loc=hdr.get("location") or hdr.get("Location")

# account login page
if loc and "account.php" in loc:
  loc2=loc.replace("http://154.9.226.169:8088","http://127.0.0.1:8088")
  code,hdr,body=req(loc2)
  print("loginpage", code, "管理中心" in body.decode("utf-8","replace") if isinstance(body,str) else False, "len", len(body))
  # extract callback from url
  callback = urllib.unquote(loc.split("callback=")[-1]) if "callback=" in loc else ""
else:
  print("NO account redirect")
  callback=""

# doLogin
data=urllib.urlencode({"user_account":"admin","user_password":"admin123456"})
code,hdr,body=req("http://127.0.0.1:8088/account.php?ctl=Login&met=doLogin&typ=json", data=data,
  headers={"X-Requested-With":"XMLHttpRequest","Content-Type":"application/x-www-form-urlencoded"})
print("doLogin http", code)
try:
  j=json.loads(body)
  print("doLogin", j.get("status"), (j.get("data") or {}).get("user_id"), (j.get("data") or {}).get("callback_url","")[:120])
  cb=(j.get("data") or {}).get("callback_url")
except Exception as e:
  print("doLogin parse", e, body[:200])
  cb=None

# follow callback if present
if cb:
  # callback_url may be urlencoded
  try:
    cb2=urllib.unquote(str(cb))
  except Exception:
    cb2=str(cb)
  if cb2.startswith("http"):
    cb_local=cb2.replace("http://154.9.226.169:8088","http://127.0.0.1:8088")
    # may redirect multiple times
    for i in range(5):
      code,hdr,body=req(cb_local)
      loc=hdr.get("location") or hdr.get("Location")
      print("cb hop", i, code, (loc or "")[:160], "body", len(body))
      if not loc:
        # check if admin dashboard
        text=body.decode("utf-8","replace") if isinstance(body,str) else body
        marks=["控制台","仪表盘","欢迎","admin","退出","Logout","Index"]
        print("marks", [m for m in marks if m in text][:8])
        break
      cb_local=loc.replace("http://154.9.226.169:8088","http://127.0.0.1:8088")

# which redis db got passport after hops
s=socket.socket(); s.settimeout(5); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); s.recv(32)
for db in (0,1,2):
  s.sendall("SELECT %d\r\n"%db); s.recv(32)
  s.sendall("GET c|20250527001|base_config|basepassport_app_url\r\n")
  s.settimeout(2)
  buf=b""
  try:
    while True:
      ch=s.recv(65536)
      if not ch: break
      buf+=ch
      if buf.startswith(b"$"):
        first,rest=buf.split(b"\r\n",1)
        n=int(first[1:])
        if n<0 or len(rest)>=n+2: break
  except Exception:
    pass
  flag="none"
  if "154.9.226.169" in buf: flag="TEST_URL"
  elif "127.0.0.1:8080" in buf: flag="OLD_8080"
  elif "wenxinkj" in buf: flag="PROD_HOST"
  print("redis db", db, flag, buf[90:160] if len(buf)>90 else buf[:80])
s.close()
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/verify_admin_e2e.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/verify_admin_e2e.sh', timeout=120)
print(o.read().decode('utf-8', 'replace'))
err=e.read().decode('utf-8','replace')
if err.strip():
    print('STDERR:', err[:2000])
c.close()
