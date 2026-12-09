# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

HOST = '154.9.226.169'
PASS = os.environ.get('OPS_SSH_PASS', '')
LOCAL = r'q:\work\wenxin\code'
REMOTE = '/home/wwwroot/mall-dev'

FILES = [
    'shop_admin/controllers/Property/ManageCtl.php',
    'shop_admin/controllers/Property/ChannelCtl.php',
    'shop_admin/views/default/Property/Manage/communityMap.php',
    'shop_admin/views/default/Property/Manage/mapEdit.php',
    'shop_admin/views/default/Property/Manage/pointsRule.php',
    'shop_admin/views/default/Property/Manage/ruleEdit.php',
    'shop_admin/views/default/Property/Manage/memberLink.php',
    'shop_admin/views/default/Property/Manage/memberVerify.php',
    'shop_admin/views/default/Property/Manage/paymentEvent.php',
    'shop_admin/views/default/Property/Manage/channelQr.php',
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
    sftp.put(os.path.join(LOCAL, 'docs', 'ops', 'sql', 'property', '004_admin_menu.sql'), '/tmp/property_004.sql')
    sftp.close()

    cmd = r'''
chown -R www:www /home/wwwroot/mall-dev/shop_admin/controllers/Property /home/wwwroot/mall-dev/shop_admin/views/default/Property || true
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx < /tmp/property_004.sql
mysql -h127.0.0.1 -P3307 -uwfwx -p'z3hrNypL2spfFn7S@&' wfwx -e "SELECT menu_id,menu_parent_id,menu_name,menu_url_ctl,menu_url_met FROM admin_base_menu WHERE menu_id>=91000 AND menu_id<91100 ORDER BY menu_id;"

# smoke json APIs via php-cli bootstrap is hard; hit via curl with cookie-less expect login fail or use direct include
curl -sS -m 15 -o /tmp/pa1.json -w "communityMapList=%{http_code}\n" -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Property_Manage&met=communityMapList&typ=json" || true
head -c 200 /tmp/pa1.json; echo
curl -sS -m 15 -o /tmp/pa2.html -w "communityMapPage=%{http_code}\n" -H "Host: 154.9.226.169:8088" \
  "http://127.0.0.1:8088/administrator.php?ctl=Property_Manage&met=communityMap&typ=e" || true
'''
    _, o, e = c.exec_command(cmd, timeout=90)
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err.strip():
        print('STDERR', err[:2500])
    c.close()


if __name__ == '__main__':
    main()
