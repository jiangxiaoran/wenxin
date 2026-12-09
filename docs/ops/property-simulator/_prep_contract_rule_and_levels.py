# -*- coding: utf-8 -*-
"""
本地/测站共享库准备（禁止生产）：
1) 为已映射小区发布合同三档积分规则（amount_multiplier_by_months）
2) 将已关联会员对齐天山物业渠道 1003 / 等级 7
3) 核对等级 7 会员商品副本数量

用法：
  python _prep_contract_rule_and_levels.py
  python _prep_contract_rule_and_levels.py config.local.json
  python _prep_contract_rule_and_levels.py --dry-run
"""
from __future__ import print_function
import json
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

import dbutil
from env_config import resolve

CONTRACT_CFG = {
    'strategy': 'amount_multiplier_by_months',
    'rounding': 'floor',
    'default_multiplier': 1.0,
    'on_unknown_months': 'FLAT_POINTS_PER_YUAN',
    'tiers': [
        {'months_min': 1, 'months_max': 5, 'multiplier': 1.0, 'label': '不足半年'},
        {'months_min': 6, 'months_max': 11, 'multiplier': 1.2, 'label': '半年'},
        {'months_min': 12, 'months_max': 120, 'multiplier': 1.5, 'label': '一年及以上'},
    ],
}


def _cfg_path(argv):
    for a in argv[1:]:
        if a.startswith('-'):
            continue
        return a if os.path.isabs(a) else os.path.join(HERE, a)
    for name in ('config.local.json', 'config.json', 'config.example.json'):
        p = os.path.join(HERE, name)
        if os.path.isfile(p):
            return p
    raise SystemExit('no config found')


def main():
    dry = '--dry-run' in sys.argv
    path = _cfg_path(sys.argv)
    # 嵌套 environments/business 配置需 resolve 成扁平 cfg（含 db）
    env_arg = None
    if '--env' in sys.argv:
        i = sys.argv.index('--env')
        if i + 1 < len(sys.argv):
            env_arg = sys.argv[i + 1]
    cfg = resolve(path, active_env=env_arg)
    if not dbutil.available(cfg):
        raise SystemExit('config.db required (use --env local|test with nested config)')

    tenant = cfg['tenant_id']
    community = cfg['community_mapped']
    member = cfg['member_linked']
    level_id = int(cfg.get('property_user_level_id') or 7)
    channel_id = int(cfg.get('property_channel_id') or 1003)
    aqm_level = int(cfg.get('aqm_user_level_id') or 6)

    print('config=', os.path.basename(path), 'dry_run=', dry)
    print('tenant=', tenant, 'community=', community, 'member=', member)

    # --- 1) 小区映射 → mall_community_id ---
    row = dbutil.fetchone(
        cfg,
        "SELECT mall_community_id, mapping_status, property_community_id, channel_id "
        "FROM shop_property_community_map "
        "WHERE property_tenant_id=%s AND property_community_id=%s "
        "ORDER BY id DESC LIMIT 1",
        (tenant, community),
    )
    if (not row or not row[0]) and cfg.get('mall_community_id'):
        row = dbutil.fetchone(
            cfg,
            "SELECT mall_community_id, mapping_status, property_community_id, channel_id "
            "FROM shop_property_community_map "
            "WHERE mall_community_id=%s AND mapping_status='MAPPED' "
            "ORDER BY id DESC LIMIT 1",
            (int(cfg['mall_community_id']),),
        )
    if not row or not row[0]:
        # 回退：该租户任意已映射小区
        row = dbutil.fetchone(
            cfg,
            "SELECT mall_community_id, mapping_status, property_community_id, channel_id "
            "FROM shop_property_community_map "
            "WHERE property_tenant_id=%s AND mapping_status='MAPPED' "
            "ORDER BY id DESC LIMIT 1",
            (tenant,),
        )
        if row:
            print('WARN: config community_mapped 未命中，改用库中', row[2])
            community = str(row[2])
            cfg['community_mapped'] = community
    if not row or not row[0]:
        raise SystemExit('community map missing for %s/%s' % (tenant, community))
    mall_cid = int(row[0])
    print('mall_community_id=', mall_cid, 'mapping=', row[1],
          'prop_community=', row[2], 'map_channel=', row[3])

    ver_row = dbutil.fetchone(
        cfg,
        "SELECT COALESCE(MAX(rule_version),0) FROM shop_property_points_rule "
        "WHERE mall_community_id=%s",
        (mall_cid,),
    )
    next_ver = int(ver_row[0] or 0) + 1
    rule_json = json.dumps(CONTRACT_CFG, ensure_ascii=False, separators=(',', ':'))
    print('publish rule_version=', next_ver, 'strategy=amount_multiplier_by_months')
    if not dry:
        # 兼容未跑 012 的库：无 rule_config 列则失败并提示
        cols = dbutil.fetchall(
            cfg,
            "SHOW COLUMNS FROM shop_property_points_rule LIKE 'rule_config'",
        )
        if not cols:
            raise SystemExit('shop_property_points_rule.rule_config missing — run SQL 012 first')
        # effective_at 必须早于模拟器默认 occurred_at（2026-10-21），否则会命中旧 flat 规则
        # 先关闭同小区未失效旧版，避免列表多条「像都生效」
        eff_at = '2020-01-01 00:00:00'
        dbutil.execute(
            cfg,
            "UPDATE shop_property_points_rule SET expired_at=%s "
            "WHERE mall_community_id=%s AND expired_at IS NULL AND rule_version<%s",
            (eff_at, mall_cid, next_ver),
        )
        dbutil.execute(
            cfg,
            "INSERT INTO shop_property_points_rule "
            "(mall_community_id, rule_version, enabled, points_per_yuan, rule_config, "
            " effective_at, expired_at, created_by, change_reason, created_at) "
            "VALUES (%s, %s, 1, 1.000000, %s, %s, NULL, 0, %s, NOW())",
            (mall_cid, next_ver, rule_json, eff_at, 'simulator prep contract tiers'),
        )
        print('  inserted rule ok (older open versions expired)')

    # --- 2) 会员 → 渠道 1003 / 等级 7 ---
    umap = dbutil.fetchone(
        cfg,
        "SELECT mall_user_id, link_status, channel_id, property_member_id "
        "FROM shop_channel_user_map "
        "WHERE property_tenant_id=%s AND property_member_id=%s "
        "ORDER BY id DESC LIMIT 1",
        (tenant, member),
    )
    if (not umap or not umap[0]) and cfg.get('member_linked_user_id'):
        umap = dbutil.fetchone(
            cfg,
            "SELECT mall_user_id, link_status, channel_id, property_member_id "
            "FROM shop_channel_user_map "
            "WHERE mall_user_id=%s AND link_status='LINKED' "
            "ORDER BY id DESC LIMIT 1",
            (int(cfg['member_linked_user_id']),),
        )
    if not umap or not umap[0]:
        umap = dbutil.fetchone(
            cfg,
            "SELECT mall_user_id, link_status, channel_id, property_member_id "
            "FROM shop_channel_user_map "
            "WHERE property_tenant_id=%s AND link_status='LINKED' "
            "ORDER BY id DESC LIMIT 1",
            (tenant,),
        )
        if umap:
            print('WARN: config member_linked 未命中，改用库中', umap[3])
            member = str(umap[3])
            cfg['member_linked'] = member
    if not umap or not umap[0]:
        uid_fallback = int(cfg.get('member_linked_user_id') or 0)
        exists = None
        if uid_fallback:
            exists = dbutil.fetchone(
                cfg, "SELECT user_id FROM account_user_base WHERE user_id=%s", (uid_fallback,))
        if not exists:
            exists = dbutil.fetchone(
                cfg, "SELECT user_id FROM account_user_base WHERE user_id=10001")
            uid_fallback = 10001 if exists else 0
        if not uid_fallback:
            raise SystemExit('member link missing for %s and no fallback user' % member)
        print('WARN: no channel_user_map; align user_id=', uid_fallback)
        umap = (uid_fallback, 'N/A', None, member)
        cfg['member_linked_user_id'] = uid_fallback
    uid = int(umap[0])
    print('mall_user_id=', uid, 'link=', umap[1], 'map_channel=', umap[2])

    # 商品可见性：天山物业等级 7；缴费映射 channel 须与 API client 一致
    prop_ch = dbutil.fetchone(
        cfg,
        "SELECT channel_id, channel_code, user_level_id FROM shop_external_channel "
        "WHERE channel_id=%s OR channel_code='10003' LIMIT 1",
        (channel_id,),
    )
    if not prop_ch:
        raise SystemExit('channel %s / 10003 missing — run SQL 014 first' % channel_id)
    print('property channel=', prop_ch[0], prop_ch[1], '→ level', prop_ch[2])
    if int(prop_ch[2] or 0) != level_id:
        print('WARN: property channel user_level_id=%s expected %s' % (prop_ch[2], level_id))

    api_ch_row = dbutil.fetchone(
        cfg,
        "SELECT channel_id FROM shop_property_api_client "
        "WHERE client_id=%s AND property_tenant_id=%s AND status='ACTIVE' LIMIT 1",
        (cfg.get('client_id'), tenant),
    )
    map_channel_id = int(api_ch_row[0]) if api_ch_row else int(prop_ch[0])
    print('api client channel_id=', map_channel_id,
          '(maps/payments use this; user_level still →', level_id, ')')

    before = dbutil.fetchone(
        cfg,
        "SELECT channel_id, user_level_id FROM account_user_base WHERE user_id=%s",
        (uid,),
    )
    if not before:
        raise SystemExit('account_user_base missing user_id=%s' % uid)
    print('user before: channel=%s level=%s' % (before[0], before[1]))
    if not dry:
        # 账号挂到物业渠道 1003 + 等级 7，才能看到等级 7 商品副本
        dbutil.execute(
            cfg,
            "UPDATE account_user_base SET channel_id=%s, user_level_id=%s WHERE user_id=%s",
            (int(prop_ch[0]), level_id, uid),
        )
        dbutil.execute(
            cfg,
            "UPDATE account_user_info SET user_level_id=%s WHERE user_id=%s",
            (level_id, uid),
        )
        # 缴费 LINKED 映射挂在 API client 的 channel 上
        has_link = dbutil.fetchone(
            cfg,
            "SELECT id FROM shop_channel_user_map "
            "WHERE channel_id=%s AND property_tenant_id=%s AND property_member_id=%s LIMIT 1",
            (map_channel_id, tenant, member),
        )
        if not has_link:
            dbutil.execute(
                cfg,
                "INSERT INTO shop_channel_user_map "
                "(channel_id,property_tenant_id,property_member_id,mall_user_id,"
                " mobile_hash,mobile_mask,display_name,link_status,linked_at,created_at,updated_at) "
                "VALUES (%s,%s,%s,%s,'','','prep', 'LINKED', NOW(), NOW(), NOW()) "
                "ON DUPLICATE KEY UPDATE mall_user_id=VALUES(mall_user_id), "
                "link_status='LINKED', linked_at=NOW(), updated_at=NOW()",
                (map_channel_id, tenant, member, uid),
            )
            print('  upserted LINKED map ch=%s %s → %s' % (map_channel_id, member, uid))
        else:
            dbutil.execute(
                cfg,
                "UPDATE shop_channel_user_map SET mall_user_id=%s, link_status='LINKED', "
                "linked_at=NOW(), updated_at=NOW() WHERE id=%s",
                (uid, int(has_link[0])),
            )
        mc = dbutil.fetchone(
            cfg,
            "SELECT id FROM shop_property_member_community "
            "WHERE channel_id=%s AND property_tenant_id=%s AND property_member_id=%s "
            "AND property_community_id=%s LIMIT 1",
            (map_channel_id, tenant, member, community),
        )
        if not mc:
            dbutil.execute(
                cfg,
                "INSERT INTO shop_property_member_community "
                "(channel_id,property_tenant_id,property_member_id,property_community_id,"
                " status,updated_at,created_at) "
                "VALUES (%s,%s,%s,%s,'ACTIVE',NOW(),NOW())",
                (map_channel_id, tenant, member, community),
            )
            print('  inserted member_community', community)
        after = dbutil.fetchone(
            cfg,
            "SELECT channel_id, user_level_id FROM account_user_base WHERE user_id=%s",
            (uid,),
        )
        print('user after:  channel=%s level=%s' % (after[0], after[1]))

    # --- 3) 商品等级副本 ---
    prod = dbutil.fetchall(
        cfg,
        "SELECT access_user_level_id, COUNT(*) cnt FROM shop_product_index "
        "WHERE access_user_level_id IN (%s,%s) GROUP BY access_user_level_id "
        "ORDER BY access_user_level_id",
        (aqm_level, level_id),
    )
    print('products by access_user_level_id:')
    for r in (prod or []):
        print('  level', r[0], '→', r[1])
    lvl7 = 0
    for r in (prod or []):
        if int(r[0]) == level_id:
            lvl7 = int(r[1])
    if lvl7 <= 0:
        print('WARN: no products for level %s — run batch_copy_aqm_to_property.php '
              '(--src-level=6 --dst-level=7) or admin clone' % level_id)
    else:
        print('OK: level %s product copies = %s' % (level_id, lvl7))

    # --- 4) 提示改 config ---
    print('')
    print('请确认模拟器 config 含：')
    print(json.dumps({
        'points_rule_mode': 'amount_multiplier_by_months',
        'fee_item_code': 'B001',
        'period_start': cfg.get('period_start', '2026-01-01'),
        'period_end': cfg.get('period_end', '2026-06-30'),
        'mall_community_id': mall_cid,
        'member_linked_user_id': uid,
        'community_mapped': community,
        'member_linked': member,
        'property_channel_id': int(prop_ch[0]),
        'property_user_level_id': level_id,
        'aqm_user_level_id': aqm_level,
        'points_per_yuan': 1,
    }, ensure_ascii=False, indent=2))
    if not dry:
        # 就地补齐关键字段（不改 base_url / secret）
        patch = {
            'points_rule_mode': 'amount_multiplier_by_months',
            'fee_item_code': cfg.get('fee_item_code', 'B001'),
            'period_start': cfg.get('period_start', '2026-01-01'),
            'period_end': cfg.get('period_end', '2026-06-30'),
            'mall_community_id': mall_cid,
            'community_mapped': community,
            'member_linked': member,
            'member_linked_user_id': uid,
            'property_channel_id': int(prop_ch[0]),
            'property_user_level_id': level_id,
            'aqm_user_level_id': aqm_level,
            'points_per_yuan': 1,
            'points_tiers': [[1, 5, 1.0], [6, 11, 1.2], [12, 120, 1.5]],
        }
        cfg.update(patch)
        with open(path, 'w', encoding='utf-8') as f:
            json.dump(cfg, f, ensure_ascii=False, indent=2)
            f.write('\n')
        print('patched', path)


if __name__ == '__main__':
    main()
