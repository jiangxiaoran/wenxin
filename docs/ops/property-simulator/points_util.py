# -*- coding: utf-8 -*-
"""契约 V1.2 / 合同档：月数推算与期望赠送积分。"""
from __future__ import print_function
import math


def months_from_period(period_start, period_end):
    """自然月闭区间：(Y2-Y1)*12+(M2-M1)+1；非法返回 None。"""
    try:
        y0, m0, d0 = [int(x) for x in str(period_start).split('-')[:3]]
        y1, m1, d1 = [int(x) for x in str(period_end).split('-')[:3]]
    except Exception:
        return None
    if (y1, m1, d1) < (y0, m0, d0):
        return None
    months = (y1 - y0) * 12 + (m1 - m0) + 1
    return months if months > 0 else None


def contract_multiplier(months, cfg=None):
    """合同默认：1-5→1.0，6-11→1.2，≥12→1.5。"""
    cfg = cfg or {}
    tiers = cfg.get('points_tiers') or [
        [1, 5, 1.0],
        [6, 11, 1.2],
        [12, 120, 1.5],
    ]
    months = int(months)
    for row in tiers:
        mn, mx, mult = int(row[0]), int(row[1]), float(row[2])
        if months >= mn and months <= mx:
            return mult
    return float(cfg.get('default_multiplier', 1.0))


def expected_grant_points(amount, cfg, months=None, period_start=None, period_end=None):
    """
    按配置计算期望赠送积分（floor）。
    points_rule_mode=amount_multiplier_by_months 时走合同档；否则 points_per_yuan。
    """
    amt = float(amount)
    mode = str(cfg.get('points_rule_mode') or 'flat_points_per_yuan')
    if mode == 'amount_multiplier_by_months':
        if months is None:
            if period_start and period_end:
                months = months_from_period(period_start, period_end)
            elif cfg.get('period_start') and cfg.get('period_end'):
                months = months_from_period(cfg.get('period_start'), cfg.get('period_end'))
            elif cfg.get('billing_months'):
                months = int(cfg.get('billing_months'))
        if months is None:
            return None  # 调用方应期望 NOT_GRANTED
        mult = contract_multiplier(months, cfg)
        return int(math.floor(amt * mult))
    ratio = float(cfg.get('points_per_yuan', 1))
    return int(math.floor(amt * ratio))


def payment_period_kwargs(cfg, **override):
    """组装 payment_event 的周期/费项参数（可被 override 覆盖或置 None 删除）。

    默认只带 period_start/end + fee_item（契约：不传 billing_months 时由商城按日期推算）。
    仅当 config 显式写了 billing_months，或调用方 override 传入时才带该字段。
    """
    start = cfg.get('period_start', '2026-01-01')
    end = cfg.get('period_end', '2026-06-30')
    kw = {
        'fee_item_code': cfg.get('fee_item_code', 'B001'),
        'period_start': start,
        'period_end': end,
    }
    if cfg.get('billing_months') not in (None, ''):
        kw['billing_months'] = int(cfg.get('billing_months'))
    kw.update(override)
    # 显式传 None 表示去掉该字段
    return dict((k, v) for k, v in kw.items() if v is not None)
