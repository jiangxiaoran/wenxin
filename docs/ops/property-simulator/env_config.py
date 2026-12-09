# -*- coding: utf-8 -*-
"""
模拟器环境解析：业务参数（租户/小区/会员）固定用线上口径；
仅 base_url / client 鉴权 / db 随 active_env 切换。

默认 active_env=test（测站）。切正式需显式确认；正式默认禁压测。
"""
from __future__ import print_function
import copy
import json
import os

HERE = os.path.dirname(os.path.abspath(__file__))

# 线上业务口径（与交接单 / 010 模板一致；测站库需同步映射）
ONLINE_BUSINESS = {
    'tenant_id': '541477594512961536',
    'foreign_tenant_id': 'tenant_foreign_xxx',
    'community_mapped': '543049067815972864',
    'community_name': '水榭花都',
    'community_unmapped': 'community_not_mapped_x',
    'community_rule_disabled': 'community_rule_off',
    'community_second': '566763709304881152',
    'community_no_rule': 'community_no_rule',
    'community_inactive': 'community_inactive',
    'member_linked': '983526026253103104',
    'member_linked_mobile': '15233115568',
    'member_pending': 'owner_e2e_001',
    'mall_community_id': 1,
    'property_channel_id': 1003,
    'property_channel_code': '10003',
    'property_user_level_id': 7,
    'aqm_channel_id': 1001,
    'aqm_user_level_id': 6,
    'fee_item_code': 'B001',
    'period_start': '2026-01-01',
    'period_end': '2026-06-30',
    'points_rule_mode': 'amount_multiplier_by_months',
    'points_per_yuan': 1,
    'points_tiers': [[1, 5, 1.0], [6, 11, 1.2], [12, 120, 1.5]],
    'amount': '30.00',
    'real_peer': {
        'property_tenant_id': '541477594512961536',
        'property_community_id': '543049067815972864',
        'property_member_id': '983526026253103104',
        'cust_id_138': '1278146192310489088',
        'community_alt': '566763709304881152',
    },
}

DEFAULT_ENVIRONMENTS = {
    'local': {
        'label': '本机 8080',
        'base_url': 'http://127.0.0.1:8080',
        'client_id': 'property_dev_client',
        'key_id': 'key_v1',
        'secret': 'dev_only_secret_change_me',
        'timeout_sec': 30,
        'allow_stress': True,
        'is_production': False,
        'db': {
            'host': '127.0.0.1',
            'port': 3307,
            'user': 'wfwx',
            'password': 'CHANGE_ME',
            'database': 'wfwx',
        },
        'stress': {'workers': 5, 'requests': 20, 'mode': 'mixed'},
    },
    'test': {
        'label': '测试机 mall-dev',
        'base_url': 'http://154.9.226.169:8088',
        'client_id': 'property_dev_client',
        'key_id': 'key_v1',
        'secret': 'dev_only_secret_change_me',
        'timeout_sec': 45,
        'allow_stress': True,
        'is_production': False,
        'db': {
            'host': '127.0.0.1',
            'port': 3307,
            'user': 'wfwx',
            'password': 'CHANGE_ME',
            'database': 'wfwx',
        },
        'stress': {'workers': 5, 'requests': 20, 'mode': 'mixed'},
    },
    'prod': {
        'label': '正式 www',
        'base_url': 'https://www.wenxinkj.top',
        'client_id': 'property_prod_client_ts',
        'key_id': 'key_v1',
        'secret': '6f489f8d74761aaed94e179929df325a8cd1045ffa76ffcb',
        'timeout_sec': 30,
        'allow_stress': False,
        'is_production': True,
        'db': None,
        'stress': {'workers': 1, 'requests': 1, 'mode': 'mixed'},
    },
}


def _read_json(path):
    with open(path, 'rb') as f:
        raw = f.read()
    if raw[:3] == b'\xef\xbb\xbf':
        raw = raw[3:]
    return json.loads(raw.decode('utf-8'))


def load_raw(path):
    return _read_json(path)


def list_envs(raw=None):
    raw = raw or {}
    envs = copy.deepcopy(DEFAULT_ENVIRONMENTS)
    custom = raw.get('environments') or {}
    for k, v in custom.items():
        if not isinstance(v, dict):
            continue
        base = envs.get(k) or {}
        merged = copy.deepcopy(base)
        merged.update(v)
        if isinstance(v.get('db'), dict) and isinstance(base.get('db'), dict):
            db = copy.deepcopy(base['db'])
            db.update(v['db'])
            merged['db'] = db
        if isinstance(v.get('stress'), dict) and isinstance(base.get('stress'), dict):
            st = copy.deepcopy(base['stress'])
            st.update(v['stress'])
            merged['stress'] = st
        envs[k] = merged
    return envs


def resolve(path_or_raw, active_env=None):
    """
    返回扁平 cfg，供 client / scenarios 使用。
    兼容旧扁平 config（无 environments 时原样返回并补 active_env）。
    """
    if isinstance(path_or_raw, dict):
        raw = copy.deepcopy(path_or_raw)
        path = None
    else:
        path = path_or_raw
        raw = _read_json(path)

    envs = list_envs(raw)
    # 旧格式：顶层已有 base_url 且无 environments → 当扁平用
    if raw.get('base_url') and not raw.get('environments') and not raw.get('business'):
        cfg = copy.deepcopy(raw)
        cfg['active_env'] = active_env or raw.get('active_env') or 'test'
        cfg['env_label'] = cfg.get('env_label') or cfg['active_env']
        cfg['is_production'] = bool(cfg.get('is_production'))
        if 'allow_stress' not in cfg:
            cfg['allow_stress'] = not cfg['is_production']
        cfg['_config_path'] = path
        return cfg

    env_name = (active_env or raw.get('active_env') or 'test').strip().lower()
    if env_name not in envs:
        raise ValueError('unknown active_env=%s (have %s)' % (env_name, ','.join(sorted(envs.keys()))))

    env = envs[env_name]
    biz = copy.deepcopy(ONLINE_BUSINESS)
    # 文件里 business / 顶层字段可覆盖线上默认（例如换联调会员）
    if isinstance(raw.get('business'), dict):
        biz.update(raw['business'])
    for k, v in raw.items():
        if k in ('environments', 'active_env', 'business', '_comment', '_comment_isolation'):
            continue
        # 顶层勿覆盖 env 专属键；业务键可以覆盖
        if k in ('base_url', 'client_id', 'key_id', 'secret', 'db', 'stress',
                 'timeout_sec', 'allow_stress', 'is_production', 'label'):
            continue
        biz[k] = v

    cfg = {}
    cfg.update(biz)
    cfg['active_env'] = env_name
    cfg['env_label'] = env.get('label') or env_name
    cfg['base_url'] = env['base_url']
    cfg['client_id'] = env['client_id']
    cfg['key_id'] = env.get('key_id', 'key_v1')
    cfg['secret'] = env['secret']
    cfg['timeout_sec'] = int(env.get('timeout_sec') or 30)
    cfg['is_production'] = bool(env.get('is_production'))
    cfg['allow_stress'] = bool(env.get('allow_stress', not cfg['is_production']))
    if env.get('db'):
        cfg['db'] = copy.deepcopy(env['db'])
    elif raw.get('db'):
        cfg['db'] = copy.deepcopy(raw['db'])
    if env.get('stress'):
        cfg['stress'] = copy.deepcopy(env['stress'])
    elif raw.get('stress'):
        cfg['stress'] = copy.deepcopy(raw['stress'])
    # 透传其余开关
    for k in ('rule_disabled_ready', 'conflict_mobile_ready', 'conflict_mobile',
              'member_unique_mobile', 'member_unique_user_id',
              'member_unique_mobile_b', 'member_unique_user_id_b',
              'member_recover_mobile', 'member_linked_user_id',
              'member_joint_mobile', 'member_joint_user_id',
              'member_joint_comm_id', 'member_joint_channel_code',
              'bind_jump'):
        if k in raw:
            cfg[k] = raw[k]
        elif k in biz:
            cfg[k] = biz[k]
    # business.bind_jump 优先合并
    if isinstance(biz.get('bind_jump'), dict):
        merged_bj = copy.deepcopy(biz['bind_jump'])
        if isinstance(cfg.get('bind_jump'), dict):
            top = copy.deepcopy(cfg['bind_jump'])
            top.update(merged_bj)
            if isinstance(merged_bj.get('outbound'), dict) or isinstance(top.get('outbound'), dict):
                ob = {}
                if isinstance(top.get('outbound'), dict):
                    ob.update(top['outbound'])
                if isinstance(merged_bj.get('outbound'), dict):
                    ob.update(merged_bj['outbound'])
                top['outbound'] = ob
            cfg['bind_jump'] = top
        else:
            cfg['bind_jump'] = merged_bj
    cfg['_config_path'] = path
    cfg['_environments'] = {k: {
        'label': v.get('label'),
        'base_url': v.get('base_url'),
        'client_id': v.get('client_id'),
        'is_production': bool(v.get('is_production')),
        'allow_stress': bool(v.get('allow_stress', not v.get('is_production'))),
    } for k, v in envs.items()}
    return cfg


def set_active_env(path, env_name, confirm_prod=False):
    """写回 active_env；切正式必须 confirm_prod=True。返回 resolve 后的 cfg。"""
    raw = _read_json(path)
    envs = list_envs(raw)
    env_name = (env_name or '').strip().lower()
    if env_name not in envs:
        raise ValueError('unknown env: %s' % env_name)
    if envs[env_name].get('is_production') and not confirm_prod:
        raise ValueError('切到正式环境需要 confirm=true（禁止默认打生产）')
    raw['active_env'] = env_name
    # 确保有 environments 骨架，避免下次仍走旧扁平
    if not raw.get('environments'):
        raw['environments'] = {}
        for k, v in DEFAULT_ENVIRONMENTS.items():
            raw['environments'][k] = copy.deepcopy(v)
        # 把现有 db 密码带进 test
        if raw.get('db') and isinstance(raw['environments'].get('test'), dict):
            raw['environments']['test']['db'] = copy.deepcopy(raw['db'])
    if not raw.get('business'):
        raw['business'] = copy.deepcopy(ONLINE_BUSINESS)
    with open(path, 'w', encoding='utf-8') as f:
        json.dump(raw, f, ensure_ascii=False, indent=2)
        f.write('\n')
    return resolve(path)


def assert_run_allowed(cfg, action='suite'):
    """
    action: suite|manual|stress
    正式环境：禁压测；suite/manual 允许但打日志提示。
    """
    if not cfg.get('is_production'):
        return
    if action == 'stress' or (action == 'suite' and not cfg.get('allow_stress') and False):
        pass
    if action == 'stress':
        raise RuntimeError('正式环境禁止压测（active_env=prod, allow_stress=false）')
