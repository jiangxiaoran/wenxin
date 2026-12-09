# -*- coding: utf-8 -*-
"""增量部署会员绑定（mall-dev）。需 OPS_SSH_PASS。"""
from __future__ import print_function

import os
import sys

import paramiko

HOST = os.environ.get('OPS_SSH_HOST', '154.9.226.169')
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL_ROOT = r'q:\work\wenxin\code'
REMOTE_ROOT = '/home/wwwroot/mall-dev'

FILES = [
    'shop/modules/property/services/PropertyBindOutboundClient.php',
    'shop/modules/property/services/PropertyBindService.php',
    'shop/modules/property/services/PropertySilentLoginService.php',
    'shop/modules/property/services/PropertyMemberService.php',
    'shop/controllers/Property/BindCtl.php',
    'shop/controllers/Property/EntryCtl.php',
    'shop/modules/property/config/bind_outbound.example.json',
    'shop/modules/property/config/bind_outbound.json',
]


def main():
    if not PASS:
        raise SystemExit('OPS_SSH_PASS required')
    c = paramiko.SSHClient()
    c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    c.connect(HOST, username='root', password=PASS, timeout=25,
              allow_agent=False, look_for_keys=False)
    sftp = c.open_sftp()
    for rel in FILES:
        local = os.path.join(LOCAL_ROOT, rel.replace('/', os.sep))
        if not os.path.isfile(local):
            raise SystemExit('missing local ' + local)
        remote = REMOTE_ROOT + '/' + rel
        remote_dir = os.path.dirname(remote).replace('\\', '/')
        c.exec_command('mkdir -p ' + remote_dir)
        # 备份已有文件
        c.exec_command(
            'test -f %s && cp -a %s %s.bak.$(date +%%Y%%m%%d%%H%%M%%S) || true'
            % (remote, remote, remote)
        )
        print('put', rel)
        sftp.put(local, remote)
    sftp.close()
    _, o, e = c.exec_command(
        'chown -R www:www %s/shop/modules/property %s/shop/controllers/Property 2>/dev/null || '
        'chown -R nginx:nginx %s/shop/modules/property %s/shop/controllers/Property 2>/dev/null || true; '
        'ls -la %s/shop/controllers/Property/; '
        'ls -la %s/shop/modules/property/config/bind_outbound.json; '
        'php -l %s/shop/controllers/Property/EntryCtl.php; '
        'php -l %s/shop/controllers/Property/BindCtl.php; '
        'php -l %s/shop/modules/property/services/PropertyBindService.php'
        % ((REMOTE_ROOT,) * 9),
        timeout=60,
    )
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('STDERR:', err[:2000])
    c.close()
    print('DONE')


if __name__ == '__main__':
    main()
