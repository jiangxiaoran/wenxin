# -*- coding: utf-8 -*-
"""可选 DB 断言（本地 MySQL）。config.db 缺失时用例应 SKIP 而非 FAIL。"""
from __future__ import print_function

_conn = None


def available(cfg):
    db = cfg.get('db') or {}
    return bool(db.get('host') and db.get('user') and db.get('database'))


def connect(cfg):
    global _conn
    if not available(cfg):
        return None
    try:
        import pymysql
    except ImportError:
        return None
    db = cfg['db']
    _conn = pymysql.connect(
        host=db.get('host', '127.0.0.1'),
        port=int(db.get('port', 3306)),
        user=db['user'],
        password=db.get('password', ''),
        database=db['database'],
        charset='utf8mb4',
        autocommit=True,
    )
    return _conn


def cursor(cfg):
    conn = connect(cfg)
    if not conn:
        return None
    return conn.cursor()


def fetchone(cfg, sql, args=None):
    cur = cursor(cfg)
    if not cur:
        return None
    cur.execute(sql, args or ())
    return cur.fetchone()


def fetchall(cfg, sql, args=None):
    cur = cursor(cfg)
    if not cur:
        return None
    cur.execute(sql, args or ())
    return cur.fetchall()


def execute(cfg, sql, args=None):
    cur = cursor(cfg)
    if not cur:
        return False
    cur.execute(sql, args or ())
    return True


def points_balance(cfg, user_id):
    row = fetchone(cfg, 'SELECT user_points FROM pay_user_resource WHERE user_id=%s', (int(user_id),))
    if not row:
        return None
    return int(row[0])


def count_user_maps(cfg, tenant, member_id):
    row = fetchone(
        cfg,
        "SELECT COUNT(*) FROM shop_channel_user_map WHERE property_tenant_id=%s AND property_member_id=%s",
        (tenant, member_id),
    )
    return int(row[0]) if row else None


def get_user_map(cfg, tenant, member_id):
    return fetchone(
        cfg,
        "SELECT mall_user_id, link_status FROM shop_channel_user_map "
        "WHERE property_tenant_id=%s AND property_member_id=%s LIMIT 1",
        (tenant, member_id),
    )


def count_member_communities(cfg, tenant, member_id):
    row = fetchone(
        cfg,
        "SELECT COUNT(*) FROM shop_property_member_community "
        "WHERE property_tenant_id=%s AND property_member_id=%s AND status='ACTIVE'",
        (tenant, member_id),
    )
    return int(row[0]) if row else None


def event_row(cfg, event_id):
    return fetchone(
        cfg,
        "SELECT event_id, reward_status, points_granted, points_history_id, mall_user_id, reason "
        "FROM shop_channel_point_event WHERE event_id=%s LIMIT 1",
        (event_id,),
    )


def points_history(cfg, history_id):
    return fetchone(
        cfg,
        "SELECT points_log_id, user_id, points_type_id, points_log_points, points_log_desc "
        "FROM shop_user_points_history WHERE points_log_id=%s LIMIT 1",
        (int(history_id),),
    )


def count_granted_for_order(cfg, order_id):
    row = fetchone(
        cfg,
        "SELECT COUNT(*) FROM shop_channel_point_event "
        "WHERE property_order_id=%s AND reward_status='GRANTED' AND event_type='PAYMENT_SUCCEEDED'",
        (order_id,),
    )
    return int(row[0]) if row else None


def latest_api_log_blob(cfg, limit=5):
    rows = fetchall(
        cfg,
        "SELECT request_id, client_id, api_path, biz_code, error_message, event_id, property_order_id "
        "FROM shop_channel_api_log ORDER BY id DESC LIMIT %s",
        (int(limit),),
    )
    return rows or []


def insert_rule_version(cfg, mall_community_id, version, enabled, points_per_yuan, reason):
    return execute(
        cfg,
        "INSERT INTO shop_property_points_rule "
        "(mall_community_id, rule_version, enabled, points_per_yuan, effective_at, expired_at, "
        " created_by, change_reason, created_at) "
        "VALUES (%s, %s, %s, %s, '2020-01-01 00:00:00', NULL, 0, %s, NOW()) "
        "ON DUPLICATE KEY UPDATE points_per_yuan=VALUES(points_per_yuan), enabled=VALUES(enabled), "
        "change_reason=VALUES(change_reason)",
        (int(mall_community_id), int(version), int(enabled), float(points_per_yuan), reason),
    )


def delete_rule_version(cfg, mall_community_id, version):
    return execute(
        cfg,
        "DELETE FROM shop_property_points_rule WHERE mall_community_id=%s AND rule_version=%s",
        (int(mall_community_id), int(version)),
    )


def allocate_unique_users(cfg, n=3):
    """
    取 n 个「手机号唯一且当前未被 LINKED」的商城用户，供 MEM/IDEM 可重复跑。
    返回 [(user_id, mobile), ...]；不足则短列表。
    """
    if not available(cfg):
        return []
    rows = fetchall(
        cfg,
        """
        SELECT ui.user_id, ui.user_mobile
        FROM account_user_info ui
        WHERE ui.user_mobile IS NOT NULL AND ui.user_mobile <> ''
          AND ui.user_mobile REGEXP '^1[0-9]{10}$'
          AND ui.user_mobile NOT IN (
            SELECT user_mobile FROM account_user_info
            WHERE user_mobile IS NOT NULL AND user_mobile <> ''
            GROUP BY user_mobile HAVING COUNT(*) > 1
          )
          AND ui.user_id NOT IN (
            SELECT mall_user_id FROM shop_channel_user_map
            WHERE link_status='LINKED' AND mall_user_id IS NOT NULL AND mall_user_id > 0
          )
        ORDER BY ui.user_id
        LIMIT %s
        """,
        (int(n),),
    )
    return [(int(r[0]), str(r[1])) for r in (rows or [])]
