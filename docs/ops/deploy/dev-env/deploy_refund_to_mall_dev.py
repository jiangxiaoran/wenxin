# -*- coding: utf-8 -*-
"""增量部署退款冲正相关文件到 mall-dev。"""
from __future__ import print_function
import os
import paramiko

HOST = '154.9.226.169'
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL = r'q:\work\wenxin\code'
REMOTE = '/home/wwwroot/mall-dev'

FILES = [
    'shop/modules/property/lib/PropertyOpenApiConstants.php',
    'shop/modules/property/services/PropertyRefundCalcService.php',
    'shop/modules/property/services/PropertyRefundCheckService.php',
    'shop/modules/property/services/PropertyPaymentEventService.php',
    'shop/open-api/property/v1/index.php',
    'account/modules/pay/models/User/ResourceModel.php',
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
        local = os.path.join(LOCAL, rel.replace('/', os.sep))
        remote = REMOTE + '/' + rel
        c.exec_command('mkdir -p ' + os.path.dirname(remote).replace('\\', '/'))
        c.exec_command('test -f %s && cp -a %s %s.bak.refund.$(date +%%Y%%m%%d%%H%%M%%S) || true' % (remote, remote, remote))
        print('put', rel)
        sftp.put(local, remote)
    sftp.close()
    _, o, e = c.exec_command(
        'chown www:www '
        + ' '.join(REMOTE + '/' + f for f in FILES)
        + ' 2>/dev/null || true; ls -la '
        + REMOTE + '/shop/modules/property/services/PropertyRefund*.php',
        timeout=30,
    )
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('STDERR', err[:1000])
    c.close()
    print('DONE')


if __name__ == '__main__':
    main()
