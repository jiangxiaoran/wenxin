# -*- coding: utf-8 -*-
import re
import urllib.request

js = urllib.request.urlopen(
    'http://154.9.226.169:8088/wap/static/js/index.961fac8d.js', timeout=20
).read().decode('utf-8', 'replace')

for pat in (
    r'https?://www\.wenxinkj[^"\'\s]*',
    r'https?://154\.9\.226\.169[^"\'\s]*',
    r'https?://139\.196\.205\.72[^"\'\s]*',
    r'baseUrl["\']?\s*[:=]\s*["\'][^"\']+["\']',
):
    found = re.findall(pat, js)
    print(pat, '=>', found[:10], 'count', len(found))
