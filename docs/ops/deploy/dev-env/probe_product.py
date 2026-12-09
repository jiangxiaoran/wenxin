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
# capture redirect + msg
URL='http://127.0.0.1:8088/index.php?ctl=Product&met=detail&product_id=3057&typ=e'
echo "=== curl product ==="
curl -sS -L --max-time 45 -H 'Host: 154.9.226.169:8088' -D /tmp/prod.hdr -o /tmp/prod.body \
  -w 'final=%{url_effective} code=%{http_code}\n' "$URL" || true
echo "--- headers ---"
head -40 /tmp/prod.hdr
echo "--- body head ---"
head -c 1200 /tmp/prod.body; echo
echo "--- body grep msg ---"
grep -oE 'msg=[^&"<> ]+|code=[0-9]+|Something went wrong|错误' /tmp/prod.body /tmp/prod.hdr 2>/dev/null | head

# check product row
python - <<'PY'
# -*- coding: utf-8 -*-
import pymysql
c=pymysql.connect(host="127.0.0.1",port=3307,user="wfwx",password="z3hrNypL2spfFn7S@&",database="wfwx",connect_timeout=8,charset="utf8")
cur=c.cursor(pymysql.cursors.DictCursor)
cur.execute("SELECT product_id,common_id,product_state,product_verify FROM shop_product_base WHERE product_id=3057")
print("base", cur.fetchone())
cur.execute("SELECT common_id,common_name,common_state,shop_id,store_id FROM shop_product_common WHERE common_id IN (SELECT common_id FROM shop_product_base WHERE product_id=3057)")
print("common", cur.fetchone())
# goods images
for t,sql in [
 ("img","SELECT COUNT(*) c FROM shop_product_image WHERE product_id=3057"),
 ("img2","SELECT COUNT(*) c FROM shop_goods_images WHERE goods_id=3057"),
]:
  try:
    cur.execute(sql); print(t, cur.fetchone())
  except Exception as e:
    print(t, e)
c.close()
PY

echo "=== latest nginx after request ==="
tail -15 /etc/nginx/logs/mall_dev_error.log
echo "=== default.log last lines with Error/Exception ==="
grep -iE 'error|exception|fatal|3057|Product' /home/wwwroot/mall-dev/shop/data/logs/default.log | tail -30
'''
sftp = c.open_sftp()
with sftp.file('/tmp/probe_product.sh', 'w') as f:
    f.write(script)
sftp.close()
_, o, e = c.exec_command('bash /tmp/probe_product.sh', timeout=90)
print(o.read().decode('utf-8', 'replace')[:8000])
print(e.read().decode('utf-8', 'replace')[:2000])
c.close()
