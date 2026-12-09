# -*- coding: utf-8 -*-
from __future__ import print_function

import collections
import os
import sys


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


def tops(paths, n=15):
    c = collections.Counter()
    for r in paths:
        c[r.split('/', 1)[0]] += 1
    return c.most_common(n)


def compare(local_path, prod_path, label, out_dir):
    local = load(local_path)
    prod = load(prod_path)
    only_local = sorted(set(local) - set(prod))
    only_prod = sorted(set(prod) - set(local))
    common = set(local) & set(prod)
    changed = sorted([r for r in common if local[r] != prod[r]])
    same = len(common) - len(changed)

    print('')
    print('=== local vs prod-%s ===' % label)
    print('local files:', len(local))
    print('prod files :', len(prod))
    print('same hash  :', same)
    print('changed    :', len(changed))
    print('only LOCAL :', len(only_local))
    print('only PROD  :', len(only_prod))
    print('changed by top dir:', tops(changed))
    print('only_local by top :', tops(only_local))
    print('only_prod by top  :', tops(only_prod))

    report = os.path.join(out_dir, 'compare-local-vs-prod-%s.txt' % label)
    with open(report, 'wb') as f:
        def w(s):
            if not isinstance(s, bytes):
                s = s.encode('utf-8')
            f.write(s + b'\n')

        w('local=%s (%d)' % (local_path, len(local)))
        w('prod=%s (%d)' % (prod_path, len(prod)))
        w('same=%d changed=%d only_local=%d only_prod=%d' % (
            same, len(changed), len(only_local), len(only_prod)))
        w('')
        w('## CHANGED')
        for r in changed:
            w('DIFF %s' % r)
        w('')
        w('## ONLY LOCAL')
        for r in only_local:
            w('LOCAL %s' % r)
        w('')
        w('## ONLY PROD')
        for r in only_prod:
            w('PROD %s' % r)
    print('report:', report)
    return {
        'same': same, 'changed': len(changed),
        'only_local': len(only_local), 'only_prod': len(only_prod),
        'changed_list': changed, 'only_local_list': only_local,
        'only_prod_list': only_prod,
    }


def main():
    base = os.path.abspath(os.path.join(os.path.dirname(__file__)))
    local_path = os.path.join(base, 'result', 'local-wenxin-20261021-111157.sha256')
    if len(sys.argv) > 1:
        local_path = sys.argv[1]
    out_dir = os.path.join(base, 'result')
    if not os.path.isdir(out_dir):
        os.makedirs(out_dir)

    print('LOCAL', local_path)
    r1 = compare(local_path, os.path.join(base, 'prod-default.sha256'), 'default', out_dir)
    r2 = compare(local_path, os.path.join(base, 'prod-default2.sha256'), 'default2', out_dir)

    a = load(os.path.join(base, 'prod-default.sha256'))
    b = load(os.path.join(base, 'prod-default2.sha256'))
    only_a = sorted(set(a) - set(b))
    only_b = sorted(set(b) - set(a))
    chg = sorted([r for r in (set(a) & set(b)) if a[r] != b[r]])
    print('')
    print('=== prod-default vs prod-default2 ===')
    print('same', len(set(a) & set(b)) - len(chg),
          'changed', len(chg),
          'only_default', len(only_a),
          'only_default2', len(only_b))

    # short sample of interesting diffs
    for label, r in (('default', r1), ('default2', r2)):
        print('')
        print('--- sample CHANGED (%s) ---' % label)
        for x in r['changed_list'][:30]:
            print(' ', x)
        print('--- sample ONLY LOCAL (%s) ---' % label)
        for x in r['only_local_list'][:20]:
            print(' ', x)
        print('--- sample ONLY PROD (%s) ---' % label)
        for x in r['only_prod_list'][:20]:
            print(' ', x)


if __name__ == '__main__':
    main()
