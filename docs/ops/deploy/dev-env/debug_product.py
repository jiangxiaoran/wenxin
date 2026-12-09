# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import re
import paramiko

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(
    '154.9.226.169', username='root', password=os.environ['OPS_SSH_PASS'],
    timeout=20, allow_agent=False, look_for_keys=False,
)

script = r'''
set -e
APP=/home/wwwroot/mall-dev
echo "=== recent nginx/php errors ==="
tail -40 /etc/nginx/logs/mall_dev_error.log 2>/dev/null || true
echo
echo "=== www-error ==="
tail -40 /opt/remi/php56/root/var/log/php-fpm/www-error.log 2>/dev/null || true
echo
echo "=== shop default.log tail ==="
ls -lt $APP/shop/data/logs 2>/dev/null | head -10
tail -c 4000 $(ls -t $APP/shop/data/logs/default.log $APP/shop/data/logs/error_log_*.log 2>/dev/null | head -1) 2>/dev/null || true
echo
echo "=== find a product id from db via tunnel ==="
python - <<'PY'
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8")
cur=c.cursor()
for sql in [
  "SHOW TABLES LIKE '%product%'",
]:
  cur.execute(sql)
  print(sql, cur.fetchall()[:20])
# common ZeroPHP table names
for table in ['shop_product_base','product_base','shop_goods_base']:
  try:
    cur.execute("SELECT COUNT(*) FROM `%s`" % table)
    print(table, "count", cur.fetchone())
  except Exception as e:
    print(table, "na", e)
# try product id
for sql in [
  "SELECT product_id,product_name,product_state FROM shop_product_base LIMIT 5",
  "SELECT product_id,common_name FROM shop_product_common LIMIT 5",
  "SELECT * FROM shop_product_base LIMIT 1",
]:
  try:
    cur.execute(sql)
    rows=cur.fetchall()
    print("SQL_OK", sql, rows[:3])
    cols=[d[0] for d in cur.description]
    print("COLS", cols[:15])
  except Exception as e:
    print("SQL_FAIL", sql[:60], e)
c.close()
PY

echo "=== homepage product links ==="
curl -sS --max-time 40 -H 'Host: 154.9.226.169' http://127.0.0.1:8088/index.php -o /tmp/home.html
python - <<'PY'
import re
html=open('/tmp/home.html').read()
# find product-like urls
urls=sorted(set(re.findall(r'href=["\']([^"\']*(?:product|goods|Item|ctl=Product)[^"\']*)["\']', html, re.I)))
print("links", len(urls))
for u in urls[:25]:
  print(u)
# also ctl= pattern
urls2=sorted(set(re.findall(r'index\.php\?[^"\'\s<>]+', html)))
prod=[u for u in urls2 if 'Product' in u or 'product' in u or 'Goods' in u]
print("querylinks", len(prod))
for u in prod[:20]:
  print(u)
PY
'''
sftp = c.open_sftp()
with sftp.file('/tmp/debug_product.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/debug_product.sh', timeout=120)
print(o.read().decode('utf-8', 'replace')[:12000])
err = e.read().decode('utf-8', 'replace')
if err:
    print('STDERR', err[:2000])
c.close()
