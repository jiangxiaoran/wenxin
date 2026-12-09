# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

HOST = '154.9.226.169'
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL = r'q:\work\wenxin\code'
REMOTE = '/home/wwwroot/mall-dev'

FILES = [
    'shop/modules/property/services/PropertyChannelQrService.php',
    'shop/modules/property/services/PropertyPaymentEventService.php',
    'shop/open-api/property/v1/index.php',
    'shop_admin/controllers/Property/ChannelCtl.php',
    'shop_admin/controllers/Base/OuterCtl.php',
    'account/controllers/Connect/WeixinCtl.php',
]


def main():
    c = paramiko.SSHClient()
    c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    c.connect(HOST, username='root', password=PASS, timeout=20, allow_agent=False, look_for_keys=False)
    sftp = c.open_sftp()
    for rel in FILES:
        local = os.path.join(LOCAL, rel.replace('/', os.sep))
        remote = REMOTE + '/' + rel
        c.exec_command('mkdir -p ' + os.path.dirname(remote).replace('\\', '/'))
        print('put', rel)
        sftp.put(local, remote)
    sftp.put(os.path.join(LOCAL, 'docs', 'ops', 'sql', 'property', '003_seed_e2e_linked_member.sql'),
             '/tmp/property_003.sql')
    sftp.close()

    cmd = r'''
chown -R www:www /home/wwwroot/mall-dev/shop/modules/property /home/wwwroot/mall-dev/shop_admin/controllers/Property || true
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx < /tmp/property_003.sql
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx -e "SELECT property_member_id,mall_user_id,link_status FROM shop_channel_user_map WHERE property_member_id='owner_e2e_linked'; SELECT user_id,user_points FROM pay_user_resource WHERE user_id=10001;"
'''
    _, o, e = c.exec_command(cmd, timeout=60)
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('STDERR', err[:2000])
    c.close()


if __name__ == '__main__':
    main()
