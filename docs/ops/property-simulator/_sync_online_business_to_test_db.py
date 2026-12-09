# -*- coding: utf-8 -*-
"""
把线上业务口径（租户/水榭花都小区/联调会员）同步到测站共享库（本机 3307）。
禁止对生产库执行。

  python _sync_online_business_to_test_db.py
  python _sync_online_business_to_test_db.py config.local.json
"""
from __future__ import print_function
import json
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

import dbutil
from env_config import ONLINE_BUSINESS, resolve


def main():
    path = os.path.join(HERE, 'config.local.json')
    for a in sys.argv[1:]:
        if not a.startswith('-'):
            path = a if os.path.isabs(a) else os.path.join(HERE, a)
            break
    cfg = resolve(path)
    if cfg.get('is_production'):
        raise SystemExit('refuse: active_env is production')
    if not dbutil.available(cfg):
        raise SystemExit('config.db required (test tunnel 3307)')

    biz = ONLINE_BUSINESS
    if isinstance(cfg.get('real_peer'), dict):
        # prefer resolved business fields
        pass
    tenant = cfg.get('tenant_id') or biz['tenant_id']
    community = cfg.get('community_mapped') or biz['community_mapped']
    comm_name = cfg.get('community_name') or biz.get('community_name') or '水榭花都'
    member = cfg.get('member_linked') or biz['member_linked']
    mall_cid = int(cfg.get('mall_community_id') or 1)
    uid = int(cfg.get('member_linked_user_id') or cfg.get('member_joint_user_id') or 10001)
    prop_ch = int(cfg.get('property_channel_id') or 1003)

    print('tenant', tenant)
    print('community', community, comm_name, '→ mall', mall_cid)
    print('member', member, '→ user', uid)

    # API client 租户对齐（保留测站 client_id）
    client_id = cfg.get('client_id') or 'property_dev_client'
    dbutil.execute(
        cfg,
        "UPDATE shop_property_api_client SET property_tenant_id=%s, updated_at=NOW() "
        "WHERE client_id=%s",
        (tenant, client_id),
    )
    api = dbutil.fetchone(
        cfg,
        "SELECT client_id, channel_id, property_tenant_id, status FROM shop_property_api_client "
        "WHERE client_id=%s LIMIT 1",
        (client_id,),
    )
    print('api client', api)
    if not api:
        raise SystemExit('api client missing: %s' % client_id)
    map_ch = int(api[1])

    # 小区映射：API channel + 物业渠道都建
    for ch in sorted(set([map_ch, prop_ch, 1001])):
        row = dbutil.fetchone(
            cfg,
            "SELECT id FROM shop_property_community_map "
            "WHERE channel_id=%s AND property_tenant_id=%s AND property_community_id=%s",
            (ch, tenant, community),
        )
        if row:
            dbutil.execute(
                cfg,
                "UPDATE shop_property_community_map SET mall_community_id=%s, mapping_status='MAPPED', "
                "property_status='ACTIVE', community_name=%s, updated_at=NOW() WHERE id=%s",
                (mall_cid, comm_name, int(row[0])),
            )
            print('community updated ch', ch, 'id', row[0])
        else:
            dbutil.execute(
                cfg,
                "INSERT INTO shop_property_community_map "
                "(channel_id,property_tenant_id,property_community_id,community_name,"
                " mall_community_id,mapping_status,property_status,created_at,updated_at) "
                "VALUES (%s,%s,%s,%s,%s,'MAPPED','ACTIVE',NOW(),NOW())",
                (ch, tenant, community, comm_name, mall_cid),
            )
            print('community inserted ch', ch)

    # 会员 LINKED（挂在 API client channel）
    um = dbutil.fetchone(
        cfg,
        "SELECT id FROM shop_channel_user_map "
        "WHERE channel_id=%s AND property_tenant_id=%s AND property_member_id=%s",
        (map_ch, tenant, member),
    )
    if um:
        dbutil.execute(
            cfg,
            "UPDATE shop_channel_user_map SET mall_user_id=%s, link_status='LINKED', "
            "linked_at=IFNULL(linked_at,NOW()), updated_at=NOW() WHERE id=%s",
            (uid, int(um[0])),
        )
        print('user_map updated', um[0])
    else:
        dbutil.execute(
            cfg,
            "INSERT INTO shop_channel_user_map "
            "(channel_id,property_tenant_id,property_member_id,mall_user_id,"
            " mobile_hash,mobile_mask,display_name,link_status,linked_at,created_at,updated_at) "
            "VALUES (%s,%s,%s,%s,'','','online-sync','LINKED',NOW(),NOW(),NOW())",
            (map_ch, tenant, member, uid),
        )
        print('user_map inserted')

    mc = dbutil.fetchone(
        cfg,
        "SELECT id FROM shop_property_member_community "
        "WHERE channel_id=%s AND property_tenant_id=%s AND property_member_id=%s "
        "AND property_community_id=%s",
        (map_ch, tenant, member, community),
    )
    if not mc:
        dbutil.execute(
            cfg,
            "INSERT INTO shop_property_member_community "
            "(channel_id,property_tenant_id,property_member_id,property_community_id,"
            " status,updated_at,created_at) VALUES (%s,%s,%s,%s,'ACTIVE',NOW(),NOW())",
            (map_ch, tenant, member, community),
        )
        print('member_community inserted')
    else:
        dbutil.execute(
            cfg,
            "UPDATE shop_property_member_community SET status='ACTIVE', updated_at=NOW() WHERE id=%s",
            (int(mc[0]),),
        )
        print('member_community ok', mc[0])

    # 账号等级 → 物业 7（看等级 7 商品）
    exists = dbutil.fetchone(cfg, "SELECT user_id FROM account_user_base WHERE user_id=%s", (uid,))
    if exists:
        dbutil.execute(
            cfg,
            "UPDATE account_user_base SET channel_id=%s, user_level_id=%s WHERE user_id=%s",
            (prop_ch, int(cfg.get('property_user_level_id') or 7), uid),
        )
        dbutil.execute(
            cfg,
            "UPDATE account_user_info SET user_level_id=%s WHERE user_id=%s",
            (int(cfg.get('property_user_level_id') or 7), uid),
        )
        print('user level aligned', uid, '→ ch', prop_ch, 'lv', cfg.get('property_user_level_id') or 7)
    else:
        print('WARN: user_id', uid, 'missing in account_user_base')

    print('DONE — 测站库已按线上业务口径对齐；模拟器默认仍打', cfg.get('base_url'))


if __name__ == '__main__':
    main()
