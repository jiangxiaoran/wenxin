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
rm -f /home/wwwroot/mall-dev/_probe_login_url.php
echo "=== hop2 location now ==="
curl -sS --max-time 15 -H "Host: 154.9.226.169:8088" -D - -o /dev/null \
  "http://127.0.0.1:8088/administrator.php?ctl=Login&met=login&forward=/administrator.php" | tr -d "\r" | grep -i location

# inspect login page JS for submit url
curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -c /tmp/ck -b /tmp/ck \
  -o /tmp/lp.html \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=index&typ=e"
grep -nE "submit|Login|user_password|ajax|met=|url\(" /tmp/lp.html | head -40
# external js?
grep -oE 'src="[^"]+\.js"' /tmp/lp.html | head -20

# try common ZeroPHP account login
for URL in \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=login&typ=json" \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=doLogin&typ=json" \
  "http://127.0.0.1:8088/account.php?ctl=Api_User_Login&met=login&typ=json"
 do
  echo "URL $URL"
  curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -H "X-Requested-With: XMLHttpRequest" \
    -H "Content-Type: application/x-www-form-urlencoded; charset=UTF-8" \
    -c /tmp/ck -b /tmp/ck \
    --data "user_account=admin&user_password=admin123456&from=shop" \
    -o /tmp/out.json -w " http=%{http_code}\n" "$URL"
  python - <<'PY'
import json
try:
  d=json.load(open("/tmp/out.json"))
  print("status",d.get("status"),"code",d.get("code"),"msg",d.get("msg"))
  data=d.get("data")
  if isinstance(data,dict):
    print("data keys", list(data.keys())[:12])
    for k in ("user_id","user_account","perm_key","token","callback"):
      if k in data: print(k, data[k])
  else:
    print(str(data)[:200])
except Exception as e:
  print(open("/tmp/out.json").read(300), e)
PY
done
'''
sftp = c.open_sftp()
with sftp.file('/tmp/retest_hop_and_login.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/retest_hop_and_login.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:9000])
print(e.read().decode('utf-8', 'replace')[:1000])
c.close()
