# -*- coding: utf-8 -*-
"""无 DB 的双模式计算对照（与 PropertyPointsRuleService 语义一致）。"""
from __future__ import print_function
import json
import math


def calc(amount, rule, billing_months=None):
    cfg = None
    raw = rule.get('rule_config')
    if raw:
        cfg = json.loads(raw) if isinstance(raw, str) else raw
    strategy = (cfg or {}).get('strategy') or 'flat_points_per_yuan'
    if strategy != 'amount_multiplier_by_months':
        ratio = float(rule['points_per_yuan'])
        return int(math.floor(float(amount) * ratio)), strategy, ratio, None
    if billing_months is None:
        return 0, strategy, None, 'BILLING_MONTHS_REQUIRED'
    months = int(billing_months)
    hit = None
    for tier in cfg.get('tiers') or []:
        if months >= int(tier['months_min']) and months <= int(tier['months_max']):
            hit = tier
            break
    if not hit:
        return 0, strategy, None, 'BILLING_MONTHS_NO_TIER'
    mult = float(hit['multiplier'])
    return int(math.floor(float(amount) * mult)), strategy, mult, None


flat = {'points_per_yuan': 1, 'rule_config': None}
months = {
    'points_per_yuan': 1,
    'rule_config': json.dumps({
        'strategy': 'amount_multiplier_by_months',
        'tiers': [
            {'months_min': 6, 'months_max': 11, 'multiplier': 1.2},
            {'months_min': 12, 'months_max': 24, 'multiplier': 1.5},
        ],
    }),
}

cases = [
    (flat, 100, None, 100),
    (months, 1000, 6, 1200),
    (months, 1000, 12, 1500),
    (months, 1000, None, 0),
]
for rule, amt, bm, expect in cases:
    pts, st, mult, reason = calc(amt, rule, bm)
    ok = pts == expect
    print('OK' if ok else 'FAIL', 'amt', amt, 'bm', bm, '->', pts, 'expect', expect, st, mult, reason)
print('UNIT DONE')
