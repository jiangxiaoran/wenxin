# -*- coding: utf-8 -*-
from __future__ import print_function
import re
import urllib.request

def get(u, timeout=15):
    r = urllib.request.urlopen(u, timeout=timeout)
    return r.status, r.read()

for u in [
    'http://154.9.226.169:8088/open-api/property/v1/health',
    'http://154.9.226.169:8088/wap/',
]:
    try:
        st, body = get(u)
        print('OK', st, u, body[:100])
    except Exception as e:
        print('ERR', u, e)

st, html = get('http://154.9.226.169:8088/wap/')
html = html.decode('utf-8', 'replace')
srcs = re.findall(r'src=["\']?([^"\'> ]+)', html)
print('srcs', srcs)
for s in srcs:
    if '.js' not in s:
        continue
    if s.startswith('/'):
        url = 'http://154.9.226.169:8088' + s
    elif s.startswith('http'):
        url = s
    else:
        url = 'http://154.9.226.169:8088/wap/' + s.lstrip('./')
    try:
        _, raw = get(url, timeout=20)
        js = raw.decode('utf-8', 'replace')
        for pat in ('154.9.226.169', '139.196.205.72', 'wenxin_uat', 'www.wenxinkj', 'baseUrl'):
            if pat in js:
                print('FOUND', pat, 'in', url)
    except Exception as e:
        print('js fail', url, e)

# backend sample
for u in [
    'http://154.9.226.169:8088/index.php?ctl=Api_Index&met=index&typ=json',
    'http://154.9.226.169:8088/index.php?ctl=Mobile&met=index&typ=json',
]:
    try:
        st, body = get(u, timeout=20)
        print('API', st, u, body[:200])
    except Exception as e:
        print('API ERR', u, e)
