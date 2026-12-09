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
import json, re, urllib, urllib2, cookielib

class NoRedirect(urllib2.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

CK = "/tmp/adm_e2e.ck"
cj = cookielib.MozillaCookieJar(CK)
opener = urllib2.build_opener(NoRedirect, urllib2.HTTPCookieProcessor(cj))

def local(url):
    return url.replace("http://154.9.226.169:8088", "http://127.0.0.1:8088")

def hit(url, data=None, headers=None):
    h = {"Host": "154.9.226.169:8088", "User-Agent": "Mozilla/5.0"}
    if headers:
        h.update(headers)
    req = urllib2.Request(local(url), data=data, headers=h)
    try:
        resp = opener.open(req, timeout=25)
        body = resp.read()
        return resp.getcode(), None, body
    except urllib2.HTTPError as e:
        loc = e.hdrs.get("Location") or e.hdrs.get("location")
        body = e.read() if e.fp else ""
        return e.code, loc, body

code, loc, body = hit("http://154.9.226.169:8088/administrator.php")
print("1) admin", code, loc)
assert code in (301,302) and "154.9.226.169:8088" in loc and "8080" not in loc

code, loc2, body = hit(loc)
print("2) shop login", code, loc2)
assert code in (301,302) and "account.php" in loc2 and "8080" not in loc2

code, loc3, body = hit(loc2)
print("3) login page", code, ("\xe7\xae\xa1\xe7\x90\x86\xe4\xb8\xad\xe5\xbf\x83" in body), "form", "user_account" in body)
assert code == 200

code, loc4, body = hit(
    "http://154.9.226.169:8088/account.php?ctl=Login&met=doLogin&typ=json",
    data="user_account=admin&user_password=admin123456",
    headers={"X-Requested-With":"XMLHttpRequest","Content-Type":"application/x-www-form-urlencoded"})
print("4) doLogin http", code)
d = json.loads(body)
print("   status", d.get("status"), "uid", (d.get("data") or {}).get("user_id"))
assert d.get("status") == 200
cb = urllib.unquote(str((d.get("data") or {}).get("callback_url")))
print("   callback", cb[:200])
cj.save(ignore_discard=True, ignore_expires=True)

url = cb
final_body = ""
for i in range(8):
    code, loc, body = hit(url)
    print("5.%d) %s -> %s len=%d" % (i, code, loc, len(body or "")))
    if not loc:
        final_body = body or ""
        print("   title", re.findall(r"<title[^>]*>([^<]+)", final_body)[:2])
        break
    url = loc
cj.save(ignore_discard=True, ignore_expires=True)

code, loc, body = hit("http://154.9.226.169:8088/administrator.php")
print("6) administrator", code, loc, "len", len(body or ""))
print("   title", re.findall(r"<title[^>]*>([^<]+)", body or "")[:2])
print("   has_login_form", "user_password" in (body or ""))
print("COOKIES:")
for cookie in cj:
    print(" ", cookie.name, cookie.domain, cookie.path, str(cookie.value)[:40])

if code == 200 and not loc and "user_password" not in (body or ""):
    print("RESULT_OK")
elif loc and "8080" not in loc:
    print("RESULT_PASSPORT_OK_SESSION_CHECK")
else:
    print("RESULT_CHECK")
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/verify_admin_curl_e2e.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/verify_admin_curl_e2e.sh', timeout=120)
print(o.read().decode('utf-8', 'replace'))
err = e.read().decode('utf-8', 'replace')
if err.strip():
    print('STDERR:', err[:2500])
c.close()
