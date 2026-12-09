# -*- coding: utf-8 -*-
"""测站最小种子：API client + 小区映射 + 默认 flat 规则（便于用户再发「按月数」版）。"""
from __future__ import print_function
import pymysql

conn = pymysql.connect(
    host='127.0.0.1', port=3306, user='wfwx',
    password='z3hrNypL2spfFn7S@&', database='wfwx',
    charset='utf8mb4', autocommit=True,
)
cur = conn.cursor(pymysql.cursors.DictCursor)

# 渠道：优先 1001 / code 10001（联调），否则取第一个非删
cur.execute(
    "SELECT channel_id, channel_code, channel_name FROM shop_external_channel "
    "WHERE is_delete=0 ORDER BY CASE WHEN channel_id IN (1001,1) THEN 0 ELSE 1 END, channel_id LIMIT 10"
)
chs = cur.fetchall() or []
print('channels', chs)
channel_id = None
for r in chs:
    if int(r['channel_id']) in (1001, 1) or str(r.get('channel_code')) in ('10001', '1001', '1'):
        channel_id = int(r['channel_id'])
        break
if channel_id is None and chs:
    channel_id = int(chs[0]['channel_id'])
if not channel_id:
    raise SystemExit('no shop_external_channel')

tenant = '541477594512961536'
pcid = '1001'
cname = '测站联调小区'
mall_cid = 1

# API client（与历史联调一致；仅测站）
cur.execute(
    "INSERT INTO shop_property_api_client "
    "(client_id,key_id,channel_id,property_tenant_id,secret,status,allowed_ips,created_at,updated_at) "
    "VALUES (%s,%s,%s,%s,%s,'ACTIVE',NULL,NOW(),NOW()) "
    "ON DUPLICATE KEY UPDATE secret=VALUES(secret), status='ACTIVE', channel_id=VALUES(channel_id), "
    "property_tenant_id=VALUES(property_tenant_id), updated_at=NOW()",
    ('property_dev_client', 'key_v1', channel_id, tenant, 'dev_only_secret_change_me'),
)

cur.execute(
    "INSERT INTO shop_property_community_map "
    "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
    "mapping_status,property_status,created_at,updated_at) "
    "VALUES (%s,%s,%s,%s,%s,'MAPPED','ACTIVE',NOW(),NOW()) "
    "ON DUPLICATE KEY UPDATE mall_community_id=VALUES(mall_community_id), mapping_status='MAPPED', "
    "community_name=VALUES(community_name), property_status='ACTIVE', updated_at=NOW()",
    (channel_id, tenant, pcid, cname, mall_cid),
)

# 默认 flat 规则：1 元=1 分（现网逻辑）；用户后台可再发「按开票月数」新版本
cur.execute(
    "SELECT id FROM shop_property_points_rule WHERE mall_community_id=%s AND rule_version=1",
    (mall_cid,),
)
if not cur.fetchone():
    cur.execute(
        "INSERT INTO shop_property_points_rule "
        "(mall_community_id,rule_version,enabled,points_per_yuan,rule_config,effective_at,expired_at,"
        "created_by,change_reason,created_at) "
        "VALUES (%s,1,1,1.000000,NULL,'2020-01-01 00:00:00',NULL,0,'seed flat for billing test',NOW())",
        (mall_cid,),
    )
    print('inserted flat rule v1')
else:
    print('flat rule v1 already exists')

cur.execute(
    "SELECT id,client_id,channel_id,property_tenant_id,status FROM shop_property_api_client "
    "WHERE client_id='property_dev_client'"
)
print('client', cur.fetchone())
cur.execute(
    "SELECT id,channel_id,property_tenant_id,property_community_id,mall_community_id,mapping_status "
    "FROM shop_property_community_map WHERE property_tenant_id=%s",
    (tenant,),
)
print('maps', cur.fetchall())
cur.execute(
    "SELECT id,mall_community_id,rule_version,enabled,points_per_yuan, "
    "LEFT(IFNULL(rule_config,''),80) AS rule_config, effective_at, expired_at "
    "FROM shop_property_points_rule WHERE mall_community_id=%s ORDER BY rule_version",
    (mall_cid,),
)
print('rules', cur.fetchall())
conn.close()
print('SEED DONE channel_id=', channel_id)
