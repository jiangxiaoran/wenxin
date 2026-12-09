#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""跨平台代码指纹（与 mall-code-fingerprint.sh 规则一致）。"""
from __future__ import print_function

import hashlib
import os
import sys
from datetime import datetime

# 仅扫业务部署相关路径；docs/（运维文档）等本地新增目录故意不纳入
INCLUDE = [
    'account.php', 'administrator.php', 'image.php', 'index.php', 'seller.php',
    'account', 'shop', 'shop_admin', 'libraries', 'tools',
    'wap', 'uniapp', 'xcxfile', 'css', 'fonts', 'images', 'thumb',
]

SKIP_DIR_PARTS = {
    '.git', 'shop/data', 'shop_admin/data', 'account/data', 'runtime', 'cache',
}
SKIP_NAMES = {'.DS_Store', 'config.ini.php', 'db.ini.php'}
SKIP_SUFFIX = ('.log', '.sql')


def should_skip(rel):
    rel = rel.replace('\\', '/')
    base = os.path.basename(rel)
    if base in SKIP_NAMES or base.endswith(SKIP_SUFFIX):
        return True
    parts = rel.split('/')
    if '.git' in parts or 'runtime' in parts or 'cache' in parts:
        return True
    # */shop/data/* 等
    for i in range(len(parts) - 1):
        two = parts[i] + '/' + parts[i + 1]
        if two in ('shop/data', 'shop_admin/data', 'account/data'):
            return True
    return False


def iter_files(root):
    for name in INCLUDE:
        path = os.path.join(root, name)
        if not os.path.exists(path):
            continue
        if os.path.isfile(path):
            rel = name.replace('\\', '/')
            if not should_skip(rel):
                yield rel
            continue
        for dirpath, dirnames, filenames in os.walk(path):
            # prune
            rel_dir = os.path.relpath(dirpath, root).replace('\\', '/')
            if should_skip(rel_dir):
                dirnames[:] = []
                continue
            dirnames[:] = [
                d for d in dirnames
                if not should_skip(os.path.join(rel_dir, d).replace('\\', '/'))
            ]
            for fn in filenames:
                rel = os.path.join(rel_dir, fn).replace('\\', '/')
                if should_skip(rel):
                    continue
                yield rel


def sha256_file(path):
    h = hashlib.sha256()
    with open(path, 'rb') as f:
        while True:
            chunk = f.read(1024 * 1024)
            if not chunk:
                break
            h.update(chunk)
    return h.hexdigest()


def _as_utf8_bytes(s):
    """Python 2.7: str 已是字节则原样写；unicode 再 encode。"""
    if sys.version_info[0] < 3:
        if isinstance(s, unicode):  # noqa: F821
            return s.encode('utf-8')
        return s
    return s.encode('utf-8') if isinstance(s, str) else s


def main():
    root = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else '.')
    out = sys.argv[2] if len(sys.argv) > 2 else None
    lines = [
        '# root=%s' % root,
        '# generated=%s' % datetime.now().isoformat(),
        '# note=paths relative to root; config.ini.php / data / upload excluded',
    ]
    rels = sorted(set(iter_files(root)))
    for rel in rels:
        digest = sha256_file(os.path.join(root, rel))
        lines.append('%s  %s' % (digest, rel))
    # py2 路径含中文时 join 结果是 str(utf-8)，不能再 .encode('utf-8')
    body = '\n'.join(lines) + '\n'
    data = _as_utf8_bytes(body)
    if out:
        with open(out, 'wb') as f:
            f.write(data)
        print('wrote %s files=%s' % (out, len(rels)))
    else:
        if sys.version_info[0] < 3:
            sys.stdout.write(data)
        else:
            sys.stdout.buffer.write(data)
    return 0


if __name__ == '__main__':
    sys.exit(main())
