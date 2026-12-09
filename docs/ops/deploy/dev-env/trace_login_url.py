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
echo "=== grep 8080 on server app ==="
grep -R "8080" /home/wwwroot/mall-dev/shop/configs /home/wwwroot/mall-dev/account/configs 2>/dev/null | head -20 || true
grep -R "8080" /home/wwwroot/mall-dev/shop/data/cache 2>/dev/null | head -10 || true

# bootstrap minimal via php to print getLoginUrl - use a small probe script under webroot
cat > /home/wwwroot/mall-dev/_probe_login_url.php <<'PHP'
<?php
error_reporting(E_ALL);
$_SERVER["HTTP_HOST"] = "154.9.226.169:8088";
$_SERVER["SERVER_NAME"] = "154.9.226.169";
$_SERVER["REQUEST_URI"] = "/_probe_login_url.php";
$_SERVER["SCRIPT_NAME"] = "/_probe_login_url.php";
$_GET["ctl"] = "Index";
$_REQUEST["ctl"] = "Index";
define("DIST", "src");
define("DS", DIRECTORY_SEPARATOR);
define("RUNTIME", false);
define("DEBUG", true);
try {
  // include same bootstrap as administrator? too heavy.
  // Instead read DB and global.ini directly
  $g = include __DIR__ . "/shop/configs/global.ini.php";
  echo "global_passport=" . $g["passport"]["passport_app_url"] . "\n";
  $db = include __DIR__ . "/shop/configs/db.ini.php";
  $cfg = $db["db_cfg"]["master"]["shop_data"][0];
  $mysqli = new mysqli($cfg["host"], $cfg["user"], $cfg["password"], $cfg["database"], intval($cfg["port"]));
  $rs = $mysqli->query("SELECT config_value FROM admin_base_config WHERE config_key='passport_app_url'");
  $row = $rs->fetch_row();
  echo "db_passport=" . $row[0] . "\n";
  echo "login_url_expected=" . $row[0] . "?ctl=Login&met=index&typ=e\n";
} catch (Exception $e) {
  echo "ERR " . $e->getMessage();
}
PHP
chown www:www /home/wwwroot/mall-dev/_probe_login_url.php
curl -sS --max-time 15 -H "Host: 154.9.226.169:8088" "http://127.0.0.1:8088/_probe_login_url.php"
echo

# What does administrator Login actually output for Location - dump via php by including Login flow is hard.
# Check if Base_ConfigModel getConfig transforms URL - search compiled/runtime
grep -R "8080\|storesystem\|passport_app_url" /home/wwwroot/mall-dev/libraries/vendor/php5.6/Zero -n 2>/dev/null | head -30 || true

# Maybe URL comes from Redis key still - scan keys
python - <<'PY'
import socket,re
s=socket.socket(); s.settimeout(8); s.connect(("47.94.34.162",6379))
s.sendall("AUTH 20030615z\r\n"); print("a",repr(s.recv(32)))
for db in range(4):
  s.sendall("SELECT %d\r\n"%db); print("sel",db,repr(s.recv(32)))
  s.sendall("KEYS *passport*\r\n")
  data=s.recv(4096); print("keys",db,repr(data[:300]))
  s.sendall("KEYS *config*\r\n")
  data=s.recv(8192); print("cfgkeys",db,repr(data[:400]))
s.close()
PY

# direct account login works - test full login AJAX like browser
echo "=== browser-like login ==="
curl -sS --max-time 30 -H "Host: 154.9.226.169:8088" -c /tmp/ck2 -b /tmp/ck2 \
  "http://127.0.0.1:8088/account.php?ctl=Login&met=index&typ=e" -o /tmp/lp.html
# find js login endpoint
grep -oE "met=[a-zA-Z]+|ctl=[A-Za-z_]+|/account\.php[^\"']+" /tmp/lp.html | head -40
# try doLogin / index login variants
for met in login doLogin index; do
  echo "MET $met"
  curl -sS --max-time 20 -H "Host: 154.9.226.169:8088" -H "X-Requested-With: XMLHttpRequest" \
    -H "Referer: http://154.9.226.169:8088/account.php?ctl=Login&met=index&typ=e" \
    -c /tmp/ck2 -b /tmp/ck2 \
    --data "user_account=admin&user_password=admin123456" \
    -o /tmp/r.json -w "code=%{http_code}\n" \
    "http://127.0.0.1:8088/account.php?ctl=Login&met=${met}&typ=json"
  python -c "import json; d=json.load(open('/tmp/r.json')); print(d.get('status'), d.get('code'), d.get('msg'), str(d.get('data'))[:180])" 2>/dev/null || head -c 300 /tmp/r.json; echo
done
'''
sftp = c.open_sftp()
with sftp.file('/tmp/trace_login_url.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/trace_login_url.sh', timeout=180)
print(o.read().decode('utf-8', 'replace')[:10000])
print(e.read().decode('utf-8', 'replace')[:1500])
c.close()
