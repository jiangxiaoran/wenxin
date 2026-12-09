# -*- coding: utf-8 -*-
"""
按当前 config 的租户/API channel 补齐套件种子（T03/T13/RULE04/停用小区/第二小区）。
仅测站共享库；禁止生产。
"""
from __future__ import print_function
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

import dbutil
from run_suite import load_config


def upsert_map(cfg, ch, tenant, prop_cid, name, mall_cid, status='ACTIVE', mapping='MAPPED'):
    row = dbutil.fetchone(
        cfg,
        "SELECT id FROM shop_property_community_map "
        "WHERE channel_id=%s AND property_tenant_id=%s AND property_community_id=%s",
        (ch, tenant, prop_cid),
    )
    if row:
        dbutil.execute(
            cfg,
            "UPDATE shop_property_community_map SET mall_community_id=%s, mapping_status=%s, "
            "property_status=%s, community_name=%s, updated_at=NOW() WHERE id=%s",
            (mall_cid, mapping, status, name, int(row[0])),
        )
        print('map upd', prop_cid, 'ch', ch)
    else:
        dbutil.execute(
            cfg,
            "INSERT INTO shop_property_community_map "
            "(channel_id,property_tenant_id,property_community_id,community_name,"
            " mall_community_id,mapping_status,property_status,created_at,updated_at) "
            "VALUES (%s,%s,%s,%s,%s,%s,%s,NOW(),NOW())",
            (ch, tenant, prop_cid, name, mall_cid, mapping, status),
        )
        print('map ins', prop_cid, 'ch', ch)


def upsert_member_comm(cfg, ch, tenant, member, prop_cid):
    row = dbutil.fetchone(
        cfg,
        "SELECT id FROM shop_property_member_community "
        "WHERE channel_id=%s AND property_tenant_id=%s AND property_member_id=%s "
        "AND property_community_id=%s",
        (ch, tenant, member, prop_cid),
    )
    if row:
        dbutil.execute(
            cfg,
            "UPDATE shop_property_member_community SET status='ACTIVE', updated_at=NOW() WHERE id=%s",
            (int(row[0]),),
        )
    else:
        dbutil.execute(
            cfg,
            "INSERT INTO shop_property_member_community "
            "(channel_id,property_tenant_id,property_member_id,property_community_id,"
            " status,updated_at,created_at) VALUES (%s,%s,%s,%s,'ACTIVE',NOW(),NOW())",
            (ch, tenant, member, prop_cid),
        )


def main():
    path = os.path.join(HERE, 'config.local.json')
    for a in sys.argv[1:]:
        if not a.startswith('-'):
            path = a if os.path.isabs(a) else os.path.join(HERE, a)
    cfg = load_config(path)
    if cfg.get('is_production'):
        raise SystemExit('refuse prod')
    if not dbutil.available(cfg):
        raise SystemExit('db required')

    tenant = cfg['tenant_id']
    member = cfg['member_linked']
    client_id = cfg['client_id']
    api = dbutil.fetchone(
        cfg,
        "SELECT channel_id FROM shop_property_api_client WHERE client_id=%s AND status='ACTIVE' LIMIT 1",
        (client_id,),
    )
    if not api:
        raise SystemExit('api client missing')
    ch = int(api[0])
    print('tenant', tenant, 'channel', ch, 'member', member)

    # T03：规则关闭
    upsert_map(cfg, ch, tenant, 'community_rule_off', '规则关闭测试小区', 90001)
    upsert_member_comm(cfg, ch, tenant, member, 'community_rule_off')
    row = dbutil.fetchone(
        cfg,
        "SELECT id FROM shop_property_points_rule WHERE mall_community_id=90001 AND rule_version=1",
    )
    if not row:
        dbutil.execute(
            cfg,
            "INSERT INTO shop_property_points_rule "
            "(mall_community_id,rule_version,enabled,points_per_yuan,effective_at,expired_at,"
            " created_by,change_reason,created_at) "
            "VALUES (90001,1,0,10.000000,'2020-01-01 00:00:00',NULL,0,'T03 rule off',NOW())",
        )
        print('rule 90001 disabled inserted')
    else:
        dbutil.execute(
            cfg,
            "UPDATE shop_property_points_rule SET enabled=0, points_per_yuan=10 WHERE id=%s",
            (int(row[0]),),
        )
        print('rule 90001 disabled')

    # RULE04：有映射无规则
    upsert_map(cfg, ch, tenant, 'community_no_rule', '无规则映射小区', 90002)
    upsert_member_comm(cfg, ch, tenant, member, 'community_no_rule')
    dbutil.execute(cfg, "DELETE FROM shop_property_points_rule WHERE mall_community_id=90002")
    print('cleared rules 90002')

    # 停用小区
    upsert_map(cfg, ch, tenant, 'community_inactive', '停用测试小区', 1, status='INACTIVE')

    # 第二小区
    upsert_map(cfg, ch, tenant, 'community_10242', '第二联调小区', 1)
    upsert_member_comm(cfg, ch, tenant, member, 'community_10242')

    # T13：双用户同号
    mobile = cfg.get('conflict_mobile') or '13990007788'
    # 找两个可用用户；优先 10009/10010
    for uid in (10009, 10010):
        exists = dbutil.fetchone(cfg, "SELECT user_id FROM account_user_base WHERE user_id=%s", (uid,))
        if not exists:
            print('WARN missing user', uid)
    dbutil.execute(cfg, "UPDATE account_user_info SET user_mobile=%s WHERE user_id IN (10009,10010)", (mobile,))
    print('conflict mobile', mobile, '→ 10009/10010',
          dbutil.fetchall(cfg, "SELECT user_id,user_mobile FROM account_user_info WHERE user_id IN (10009,10010)"))

    print('DONE')


if __name__ == '__main__':
    main()
