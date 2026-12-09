# -*- coding: utf-8 -*-
"""只比对业务代码：PHP/关键源码；忽略配置、图片、日志、构建产物等。"""
from __future__ import print_function

import os
import sys

CODE_EXT = {
    '.php', '.js', '.vue', '.ts', '.tsx', '.jsx',
    '.css', '.scss', '.less', '.html', '.htm',
    '.json', '.xml', '.yml', '.yaml',
}
# 仍算「非代码 / 环境相关」即使扩展名像代码
SKIP_NAME_SUBSTR = (
    'config.ini.php', 'db.ini.php', 'cache.ini.php', 'redis.ini.php',
    'global.ini.php', 'version.ini.php', 'passport.ini.php',
    '.log', 'log.txt',
)
SKIP_DIR_PARTS = (
    '/shop/data/', '/shop_admin/data/', '/account/data/',
    '/wap/static/', '/wap/unpackage/', '/uniapp/unpackage/',
    '/shop/static/dist/', '/runtime/', '/cache/',
)
SKIP_EXT = {
    '.png', '.jpg', '.jpeg', '.gif', '.webp', '.ico', '.bmp', '.svg',
    '.mp3', '.mp4', '.wav', '.zip', '.rar', '.7z', '.gz', '.tgz',
    '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ttf', '.woff', '.woff2',
    '.map', '.sql', '.md',
}


def load(path):
    m = {}
    with open(path, 'rb') as f:
        for raw in f:
            line = raw.rstrip(b'\r\n')
            if not line or line.startswith(b'#'):
                continue
            if len(line) < 66:
                continue
            digest = line[:64].decode('ascii', 'replace')
            if line[64:66] in (b'  ', b' *'):
                path_b = line[66:]
            else:
                path_b = line[64:].lstrip()
            rel = path_b.decode('utf-8', 'replace').replace('\\', '/')
            m[rel] = digest
    return m


def is_code_path(rel):
    rel_l = '/' + rel.replace('\\', '/')
    low = rel.lower()
    for s in SKIP_NAME_SUBSTR:
        if s in low:
            return False
    for p in SKIP_DIR_PARTS:
        if p in rel_l:
            return False
    # uniapp 源码本地有、线上一般没有——不参与「线上是否一致」
    if rel.startswith('uniapp/') or rel.startswith('xcxfile/'):
        return False
    base = os.path.basename(low)
    _, ext = os.path.splitext(base)
    if ext in SKIP_EXT:
        return False
    if ext in CODE_EXT:
        return True
    # 无扩展名的少量脚本可忽略
    return False


def filter_map(m):
    return {k: v for k, v in m.items() if is_code_path(k)}


def compare(local, prod, label):
    only_local = sorted(set(local) - set(prod))
    only_prod = sorted(set(prod) - set(local))
    common = set(local) & set(prod)
    changed = sorted([r for r in common if local[r] != prod[r]])
    same = len(common) - len(changed)
    print('')
    print('=== CODE-ONLY local vs %s ===' % label)
    print('code files local/prod: %d / %d' % (len(local), len(prod)))
    print('same: %d' % same)
    print('changed: %d' % len(changed))
    print('only local: %d' % len(only_local))
    print('only prod: %d' % len(only_prod))
    if changed:
        print('-- changed --')
        for r in changed:
            print('  DIFF', r)
    if only_local:
        print('-- only local (first 40) --')
        for r in only_local[:40]:
            print('  LOCAL', r)
        if len(only_local) > 40:
            print('  ... +%d' % (len(only_local) - 40))
    if only_prod:
        print('-- only prod --')
        for r in only_prod:
            print('  PROD', r)
    return changed, only_local, only_prod


def main():
    base = os.path.dirname(os.path.abspath(__file__))
    local_path = os.path.join(base, 'result', 'local-wenxin-20261021-111157.sha256')
    local = filter_map(load(local_path))
    for label, name in (('default', 'prod-default.sha256'),
                        ('default2', 'prod-default2.sha256')):
        prod = filter_map(load(os.path.join(base, name)))
        compare(local, prod, label)


if __name__ == '__main__':
    main()
