# -*- coding: utf-8 -*-
"""修 seq + 开户 15233115568，便于 silentJump（渠道 1003）。"""
from __future__ import print_function
import hashlib
import time
import urllib.parse
import urllib.request
import pymysql

MOBILE = '15233115568'
SECRET = 'local_wy1000'
CHANNEL_ID = 1003
LEVEL_ID = 7
COMM = '566763709304881152'

c = pymysql.connect(
    host='127.0.0.1', port=3307, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx', charset='utf8mb4',
)
cur = c.cursor()
cur.execute('SELECT MAX(user_id) FROM account_user_base')
uid = int(cur.fetchone()[0] or 0) + 1

cur.execute('SELECT user_id FROM account_user_base WHERE user_account=%s', (MOBILE,))
row = cur.fetchone()
if row:
    uid = int(row[0])
    cur.execute(
        'UPDATE account_user_base SET user_state=1, channel_id=%s, user_level_id=%s, '
        "user_password='' WHERE user_id=%s",
        (CHANNEL_ID, LEVEL_ID, uid),
    )
    print('updated', uid)
else:
    cur.execute(
        'INSERT INTO account_user_base '
        '(user_id,user_account,user_password,user_nickname,user_state,user_key,user_salt,user_token,'
        'rights_group_id,user_is_admin,store_ids,chain_ids,subsite_ids,user_runner,user_runner_state,'
        'user_runner_radius,user_class_id,user_level_id,due_time,channel_id) '
        "VALUES (%s,%s,'',%s,1,%s,%s,%s,'0',0,'','','',0,0,0,0,%s,'2099-01-01 00:00:00',%s)",
        (uid, MOBILE, '物业' + MOBILE[-4:], 'k' + str(uid), 's' + str(uid), 't' + str(uid),
         LEVEL_ID, CHANNEL_ID),
    )
    print('inserted', uid)

try:
    cur.execute('SELECT user_id FROM account_user_info WHERE user_id=%s', (uid,))
    if not cur.fetchone():
        cur.execute(
            'INSERT INTO account_user_info (user_id,user_mobile,user_level_id) VALUES (%s,%s,%s)',
            (uid, MOBILE, LEVEL_ID),
        )
except Exception as e:
    print('info', e)

cur.execute('SELECT bind_id FROM account_user_bind_connect WHERE bind_id=%s', (MOBILE,))
if not cur.fetchone():
    cur.execute(
        'INSERT INTO account_user_bind_connect '
        '(bind_id,bind_type,user_id,bind_time,bind_nickname,bind_icon,bind_gender,'
        'bind_vip,bind_level,bind_client_id,bind_country,bind_province,bind_city,'
        'bind_county,bind_openid,bind_unionid,bind_access_token,bind_expires_in,'
        'bind_refresh_token,bind_token_ttl,bind_active) '
        "VALUES (%s,1,%s,NOW(),'','',1,0,0,'','','','','',%s,'','',0,'',0,1)",
        (MOBILE, uid, MOBILE),
    )
    print('bind inserted')

cur.execute(
    "INSERT INTO account_number_seq (prefix,number) VALUES ('user_id', %s) "
    'ON DUPLICATE KEY UPDATE number=%s',
    (uid + 100, uid + 100),
)
c.commit()
print('db ready uid', uid)
c.close()

ts = str(int(time.time()))
params = {
    'ctl': 'Property_Entry', 'met': 'silentJump', 'typ': 'json',
    'channel_code': '10003', 'mobile': MOBILE, 'comm_id': COMM, 'timestamp': ts,
}
keys = sorted(
    k for k in ('channel_code', 'channel_id', 'comm_id', 'mobile', 'timestamp')
    if params.get(k) not in (None, '')
)
plain = '&'.join('%s=%s' % (k, params[k]) for k in keys) + SECRET
params['sign'] = hashlib.md5(plain.encode('utf-8')).hexdigest()
url = 'http://154.9.226.169:8088/index.php?' + urllib.parse.urlencode(params)
print('plain', plain)
try:
    with urllib.request.urlopen(url, timeout=60) as r:
        print('HTTP', r.status)
        print(r.read().decode('utf-8', 'replace')[:2000])
except Exception as e:
    raw = e.read().decode('utf-8', 'replace') if hasattr(e, 'read') else str(e)
    print('ERR', getattr(e, 'code', 0), raw[:2000])
