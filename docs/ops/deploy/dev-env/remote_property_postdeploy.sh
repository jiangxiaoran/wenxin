#!/bin/bash
set -e
chown -R www:www /home/wwwroot/mall-dev/shop/modules/property /home/wwwroot/mall-dev/shop/open-api || true

echo "=== apply SQL ==="
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx < /tmp/property_001.sql
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx < /tmp/property_002.sql
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx -e "SHOW TABLES LIKE 'shop_property%'; SHOW TABLES LIKE 'shop_channel_%';"

echo "=== patch nginx ==="
python - <<'PY'
# -*- coding: utf-8 -*-
import glob, os
snippet = (
"    location ^~ /open-api/property/v1/ {\n"
"        include fastcgi_params;\n"
"        fastcgi_param SCRIPT_FILENAME /home/wwwroot/mall-dev/shop/open-api/property/v1/index.php;\n"
"        fastcgi_pass 127.0.0.1:9056;\n"
"    }\n"
)
paths = glob.glob('/etc/nginx/conf.d/*.conf')
found = False
for p in paths:
    try:
        t = open(p).read()
    except Exception:
        continue
    if 'mall-dev' not in t or '8088' not in t:
        continue
    if 'open-api/property/v1' in t:
        print('already configured:', p)
        found = True
        break
    idx = t.rfind('}')
    if idx > 0:
        open(p, 'w').write(t[:idx] + snippet + t[idx:])
        print('patched', p)
        found = True
        break
if not found:
    print('WARN: no mall-dev :8088 server found to patch')
PY

nginx -t && nginx -s reload

echo "=== health ==="
curl -sS -w "\nhttp=%{http_code}\n" --max-time 15 -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/open-api/property/v1/health" || true
