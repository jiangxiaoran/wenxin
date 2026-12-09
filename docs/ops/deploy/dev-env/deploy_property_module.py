# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

HOST = '154.9.226.169'
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL_ROOT = r'q:\work\wenxin\code'
REMOTE_ROOT = '/home/wwwroot/mall-dev'

FILES = [
    'shop/modules/property/lib/PropertyOpenApiConstants.php',
    'shop/modules/property/lib/PropertyOpenApiException.php',
    'shop/modules/property/lib/PropertyOpenApiResponse.php',
    'shop/modules/property/lib/PropertyDb.php',
    'shop/modules/property/services/PropertyHmacAuthService.php',
    'shop/modules/property/services/PropertyApiLogService.php',
    'shop/modules/property/services/PropertyCommunityService.php',
    'shop/modules/property/services/PropertyMemberService.php',
    'shop/modules/property/services/PropertyPointsRuleService.php',
    'shop/modules/property/services/PropertyPaymentEventService.php',
    'shop/modules/property/services/PropertyLoginHook.php',
    'shop/open-api/property/v1/index.php',
    'account/controllers/Connect/WeixinCtl.php',
]


def main():
    if not PASS:
        raise SystemExit('OPS_SSH_PASS required')
    c = paramiko.SSHClient()
    c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    c.connect(HOST, username='root', password=PASS, timeout=20, allow_agent=False, look_for_keys=False)
    sftp = c.open_sftp()

    for rel in FILES:
        local = os.path.join(LOCAL_ROOT, rel.replace('/', os.sep))
        remote = REMOTE_ROOT + '/' + rel
        remote_dir = os.path.dirname(remote).replace('\\', '/')
        c.exec_command('mkdir -p ' + remote_dir)
        print('put', rel)
        sftp.put(local, remote)

    sftp.put(
        os.path.join(LOCAL_ROOT, 'docs', 'ops', 'sql', 'property', '001_property_integration_tables.sql'),
        '/tmp/property_001.sql')
    sftp.put(
        os.path.join(LOCAL_ROOT, 'docs', 'ops', 'sql', 'property', '002_seed_dev_client.sql'),
        '/tmp/property_002.sql')
    sftp.put(
        os.path.join(LOCAL_ROOT, 'docs', 'ops', 'deploy', 'dev-env', 'remote_property_postdeploy.sh'),
        '/tmp/remote_property_postdeploy.sh')
    sftp.close()

    _, o, e = c.exec_command('bash /tmp/remote_property_postdeploy.sh', timeout=120)
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('STDERR:', err[:4000])
    c.close()


if __name__ == '__main__':
    main()
