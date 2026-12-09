# -*- coding: utf-8 -*-
"""确保天山物业渠道 1003 有 ACTIVE 的 property API client，便于 silentJump 判定为物业渠道。"""
from __future__ import print_function
import pymysql

c = pymysql.connect(
    host='127.0.0.1', port=3307, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx', charset='utf8mb4',
)
cur = c.cursor()
cur.execute(
    "SELECT id, client_id, channel_id, property_tenant_id, status "
    "FROM shop_property_api_client WHERE channel_id IN (1001,1003)"
)
print('before', cur.fetchall())
cur.execute(
    "SELECT id FROM shop_property_api_client WHERE channel_id=1003 AND status='ACTIVE' LIMIT 1"
)
row = cur.fetchone()
if row:
    print('already have ACTIVE client on 1003 id=', row[0])
else:
    # 复用测站密钥口径，挂到天山渠道
    cur.execute(
        "INSERT INTO shop_property_api_client "
        "(client_id, key_id, channel_id, property_tenant_id, secret, status, allowed_ips, created_at, updated_at) "
        "VALUES ('property_ts_channel', 'key_v1', 1003, '541477594512961536', "
        "'dev_only_secret_change_me', 'ACTIVE', NULL, NOW(), NOW())"
    )
    c.commit()
    print('inserted client for channel 1003 id=', cur.lastrowid)

# 渠道密钥对齐跳转验签（本机/看板用 local_wy1000）
cur.execute(
    "UPDATE shop_external_channel SET channel_secret=%s, update_time=NOW() WHERE channel_id=1003",
    ('local_wy1000',),
)
c.commit()
cur.execute(
    "SELECT channel_id, channel_code, LEFT(channel_secret,16) FROM shop_external_channel WHERE channel_id IN (1001,1003)"
)
print('channels', cur.fetchall())
cur.execute(
    "SELECT id, client_id, channel_id, property_tenant_id, status FROM shop_property_api_client WHERE channel_id IN (1001,1003)"
)
print('after', cur.fetchall())
c.close()
print('DONE')
