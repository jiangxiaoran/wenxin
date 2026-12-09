# -*- coding: utf-8 -*-
"""
按手机号（或物业会员 ID）查物业→商城四步状态：

  1. 是否跳转进商城（silentJump 后有商城账号/渠道痕迹）
  2. 是否绑定成功（shop_channel_user_map.link_status=LINKED）
  3. 是否有缴费推送（api_log + point_event）
  4. 是否已加到用户积分（event GRANTED + pay_user_resource / points_history）

默认读同目录 config.mall-dev.json 的 db（127.0.0.1:3307 隧道）。
勿对生产库乱查写；本脚本只读。

用法:
  python query_user_flow.py 15011111111
  python query_user_flow.py 15233115568 --config config.mall-dev.json
  python query_user_flow.py --member 983526026253103104
  python query_user_flow.py 15011111111 --days 7
"""
from __future__ import print_function

import argparse
import json
import os
import sys
from datetime import datetime, timedelta

try:
    import pymysql
except ImportError:
    print("需要 pymysql: pip install pymysql", file=sys.stderr)
    sys.exit(2)

HERE = os.path.dirname(os.path.abspath(__file__))


def load_db(cfg_path):
    path = cfg_path
    if not os.path.isabs(path):
        path = os.path.join(HERE, path)
    if not os.path.isfile(path):
        raise SystemExit("配置不存在: %s" % path)
    with open(path, "r", encoding="utf-8") as f:
        cfg = json.load(f)
    db = cfg.get("db") or {}
    if not db.get("host") or not db.get("user") or not db.get("database"):
        raise SystemExit("配置缺少 db.host/user/database: %s" % path)
    return db, path


def connect(db):
    return pymysql.connect(
        host=db.get("host", "127.0.0.1"),
        port=int(db.get("port", 3306)),
        user=db["user"],
        password=db.get("password", ""),
        database=db["database"],
        charset="utf8mb4",
        cursorclass=pymysql.cursors.DictCursor,
    )


def mask_mobile(m):
    m = str(m or "")
    if len(m) >= 7:
        return m[:3] + "****" + m[-4:]
    return m


def verdict(ok, yes="是", no="否"):
    return yes if ok else no


def hr(title):
    print("")
    print("=" * 60)
    print(title)
    print("=" * 60)


def find_users(cur, mobile):
    cur.execute(
        "SELECT b.user_id, b.user_account, b.user_state, b.channel_id, b.user_level_id, "
        "b.user_token, i.user_mobile "
        "FROM account_user_base b "
        "LEFT JOIN account_user_info i ON i.user_id=b.user_id "
        "WHERE i.user_mobile=%s OR b.user_account=%s",
        (mobile, mobile),
    )
    rows = cur.fetchall() or []
    # 补 bind_connect
    cur.execute(
        "SELECT bind_id, bind_type, user_id, bind_active "
        "FROM account_user_bind_connect WHERE bind_id=%s",
        (mobile,),
    )
    binds = cur.fetchall() or []
    return rows, binds


def find_maps(cur, uids, mobile, member_id):
    conds = []
    args = []
    if uids:
        conds.append("mall_user_id IN (%s)" % ",".join(str(int(u)) for u in uids))
    if member_id:
        conds.append("property_member_id=%s")
        args.append(member_id)
    if mobile:
        conds.append("mobile_mask LIKE %s")
        args.append("%" + mobile[-4:] + "%")
    if not conds:
        return []
    sql = (
        "SELECT id, channel_id, property_tenant_id, property_member_id, mall_user_id, "
        "link_status, mobile_mask, display_name, conflict_note, linked_at, created_at, updated_at "
        "FROM shop_channel_user_map WHERE (%s) ORDER BY id DESC LIMIT 30"
        % " OR ".join(conds)
    )
    cur.execute(sql, args)
    rows = cur.fetchall() or []
    # 手机号后四位可能误命中，若给了完整手机号再收紧
    if mobile and len(mobile) >= 11:
        want = mask_mobile(mobile)
        tight = [r for r in rows if (r.get("mobile_mask") or "") == want or (member_id and r.get("property_member_id") == member_id) or (r.get("mall_user_id") in uids)]
        if tight:
            return tight
    return rows


def find_events(cur, uids, member_ids, since):
    conds = []
    args = [since]
    if uids:
        conds.append("mall_user_id IN (%s)" % ",".join(str(int(u)) for u in uids))
    if member_ids:
        ph = ",".join(["%s"] * len(member_ids))
        conds.append("property_member_id IN (%s)" % ph)
        args.extend(member_ids)
    if not conds:
        return []
    sql = (
        "SELECT id, event_id, event_type, property_order_id, property_member_id, mall_user_id, "
        "amount, points_granted, event_status, reward_status, points_history_id, "
        "error_code, error_message, received_at, processed_at "
        "FROM shop_channel_point_event "
        "WHERE received_at>=%s AND (" + " OR ".join(conds) + ") "
        "ORDER BY id DESC LIMIT 50"
    )
    cur.execute(sql, args)
    return cur.fetchall() or []


def find_api_logs(cur, event_ids, order_ids, since, limit=40):
    rows = []
    if event_ids:
        ph = ",".join(["%s"] * len(event_ids))
        cur.execute(
            "SELECT id, request_id, api_path, http_status, biz_code, event_id, "
            "property_order_id, error_message, created_at "
            "FROM shop_channel_api_log "
            "WHERE created_at>=%s AND event_id IN (" + ph + ") "
            "ORDER BY id DESC LIMIT %s",
            [since] + list(event_ids) + [limit],
        )
        rows.extend(cur.fetchall() or [])
    if order_ids:
        # 订单前缀模糊
        for oid in list(order_ids)[:10]:
            cur.execute(
                "SELECT id, request_id, api_path, http_status, biz_code, event_id, "
                "property_order_id, error_message, created_at "
                "FROM shop_channel_api_log "
                "WHERE created_at>=%s AND property_order_id LIKE %s "
                "ORDER BY id DESC LIMIT 10",
                (since, "%" + str(oid)[:24] + "%"),
            )
            rows.extend(cur.fetchall() or [])
    # 去重
    seen = set()
    out = []
    for r in rows:
        k = r.get("id")
        if k in seen:
            continue
        seen.add(k)
        out.append(r)
    out.sort(key=lambda x: x.get("id") or 0, reverse=True)
    return out[:limit]


def recent_not_linked(cur, since, limit=15):
    cur.execute(
        "SELECT id, biz_code, event_id, property_order_id, error_message, created_at "
        "FROM shop_channel_api_log "
        "WHERE created_at>=%s AND api_path LIKE %s AND biz_code=%s "
        "ORDER BY id DESC LIMIT %s",
        (since, "%payments/events%", "MEMBER_NOT_LINKED", limit),
    )
    return cur.fetchall() or []


def points_balance(cur, uids):
    if not uids:
        return []
    cur.execute(
        "SELECT user_id, user_points, user_points_frozen FROM pay_user_resource "
        "WHERE user_id IN (%s)" % ",".join(str(int(u)) for u in uids)
    )
    return cur.fetchall() or []


def points_hist(cur, history_ids, uids, since):
    rows = []
    seen = set()
    if history_ids:
        ph = ",".join(["%s"] * len(history_ids))
        cur.execute(
            "SELECT points_log_id, user_id, points_log_points, user_points, "
            "points_log_desc, points_log_time "
            "FROM shop_user_points_history "
            "WHERE points_log_id IN (" + ph + ") ORDER BY points_log_id DESC",
            list(history_ids),
        )
        for r in cur.fetchall() or []:
            seen.add(r["points_log_id"])
            rows.append(r)
    if uids:
        cur.execute(
            "SELECT points_log_id, user_id, points_log_points, user_points, "
            "points_log_desc, points_log_time "
            "FROM shop_user_points_history "
            "WHERE user_id IN (" + ",".join(str(int(u)) for u in uids) + ") "
            "AND points_log_time>=%s "
            "AND (points_log_desc LIKE %s OR points_log_desc LIKE %s OR points_log_desc LIKE %s) "
            "ORDER BY points_log_id DESC LIMIT 30",
            (since, "%物业%", "%缴费%", "%property%"),
        )
        for r in cur.fetchall() or []:
            if r["points_log_id"] not in seen:
                seen.add(r["points_log_id"])
                rows.append(r)
    return rows


def property_channels(cur):
    cur.execute(
        "SELECT channel_id, channel_code, channel_name, user_level_id, is_delete "
        "FROM shop_external_channel WHERE is_delete=0"
    )
    return {int(r["channel_id"]): r for r in (cur.fetchall() or [])}


def main():
    ap = argparse.ArgumentParser(description="查询物业跳转/绑定/缴费/积分四步状态")
    ap.add_argument("mobile", nargs="?", help="手机号，如 15011111111")
    ap.add_argument("--member", dest="member_id", help="物业 property_member_id")
    ap.add_argument("--config", default="config.mall-dev.json", help="含 db 段的 json")
    ap.add_argument("--days", type=int, default=14, help="缴费/日志回看天数，默认 14")
    args = ap.parse_args()

    mobile = (args.mobile or "").strip()
    member_id = (args.member_id or "").strip() or None
    if not mobile and not member_id:
        ap.error("请提供手机号或 --member")

    db, cfg_path = load_db(args.config)
    since = (datetime.now() - timedelta(days=max(1, args.days))).strftime("%Y-%m-%d 00:00:00")

    print("配置: %s  db=%s@%s:%s/%s" % (
        cfg_path, db.get("user"), db.get("host"), db.get("port"), db.get("database"),
    ))
    print("查询: mobile=%s member=%s since=%s" % (mobile or "-", member_id or "-", since))

    conn = connect(db)
    cur = conn.cursor()
    channels = property_channels(cur)

    # ---- resolve user ----
    users, bind_rows = ([], [])
    if mobile:
        users, bind_rows = find_users(cur, mobile)
    uids = []
    for u in users:
        uid = int(u["user_id"])
        if uid not in uids:
            uids.append(uid)
    for b in bind_rows:
        uid = int(b["user_id"])
        if uid not in uids:
            uids.append(uid)
            cur.execute(
                "SELECT b.user_id, b.user_account, b.user_state, b.channel_id, b.user_level_id, "
                "b.user_token, i.user_mobile FROM account_user_base b "
                "LEFT JOIN account_user_info i ON i.user_id=b.user_id WHERE b.user_id=%s",
                (uid,),
            )
            users.extend(cur.fetchall() or [])

    maps = find_maps(cur, uids, mobile, member_id)
    for m in maps:
        mid = m.get("mall_user_id")
        if mid and int(mid) not in uids:
            uids.append(int(mid))
            cur.execute(
                "SELECT b.user_id, b.user_account, b.user_state, b.channel_id, b.user_level_id, "
                "b.user_token, i.user_mobile FROM account_user_base b "
                "LEFT JOIN account_user_info i ON i.user_id=b.user_id WHERE b.user_id=%s",
                (int(mid),),
            )
            users.extend(cur.fetchall() or [])

    member_ids = []
    if member_id:
        member_ids.append(member_id)
    for m in maps:
        pmid = str(m.get("property_member_id") or "")
        if pmid and pmid not in member_ids:
            member_ids.append(pmid)

    linked_maps = [m for m in maps if str(m.get("link_status") or "") == "LINKED" and m.get("mall_user_id")]

    # ===================== 1 跳转 =====================
    hr("1) 是否跳转进商城（silentJump）")
    # 无独立 jump 审计表：用「有商城账号 + 物业渠道痕迹」推断
    jump_ok = False
    reasons = []
    if users:
        jump_ok = True
        reasons.append("已有商城账号")
        for u in users:
            ch = int(u.get("channel_id") or 0)
            if ch and ch in channels:
                reasons.append("channel_id=%s(%s) 属物业渠道" % (ch, channels[ch].get("channel_code")))
            if u.get("user_token"):
                reasons.append("user_id=%s 有登录 token" % u["user_id"])
            st = int(u.get("user_state") if u.get("user_state") is not None else 1)
            if st == 0:
                reasons.append("警告: user_id=%s user_state=0 已禁用" % u["user_id"])
    else:
        reasons.append("无商城账号 → 未见成功 silentJump/注册")
    if bind_rows:
        reasons.append("account_user_bind_connect 命中 %d 条" % len(bind_rows))

    print("结论: %s" % verdict(jump_ok))
    for r in reasons:
        print("  - %s" % r)
    if users:
        print("账号明细:")
        for u in users:
            print(
                "  user_id=%s account=%s mobile=%s state=%s channel_id=%s level=%s token=%s"
                % (
                    u["user_id"],
                    u.get("user_account"),
                    u.get("user_mobile"),
                    u.get("user_state"),
                    u.get("channel_id"),
                    u.get("user_level_id"),
                    "Y" if u.get("user_token") else "N",
                )
            )
    else:
        print("账号明细: (无)")

    # ===================== 2 绑定 =====================
    hr("2) 是否绑定成功（渠道会员映射）")
    bind_ok = bool(linked_maps)
    print("结论: %s" % verdict(bind_ok))
    if not maps:
        print("  - shop_channel_user_map 无记录 → 未绑定")
        print("  - 缴费推送会返回 MEMBER_NOT_LINKED，事件不落库")
    else:
        for m in maps:
            print(
                "  map_id=%s status=%s member=%s mall_user=%s mask=%s tenant=%s linked_at=%s note=%s"
                % (
                    m.get("id"),
                    m.get("link_status"),
                    m.get("property_member_id"),
                    m.get("mall_user_id"),
                    m.get("mobile_mask"),
                    m.get("property_tenant_id"),
                    m.get("linked_at"),
                    m.get("conflict_note") or "",
                )
            )

    # ===================== 3 缴费推送 =====================
    hr("3) 是否有缴费记录推送（payments/events）")
    events = find_events(cur, uids, member_ids, since)
    event_ids = [e["event_id"] for e in events if e.get("event_id")]
    order_ids = [e["property_order_id"] for e in events if e.get("property_order_id")]
    logs = find_api_logs(cur, event_ids, order_ids, since)

    push_ok = bool(events) or bool(logs)
    print("结论: %s（回看 %s 天内）" % (verdict(push_ok, "有推送痕迹", "无推送痕迹"), args.days))

    if events:
        print("已落库事件 shop_channel_point_event (%d):" % len(events))
        for e in events:
            print(
                "  id=%s event=%s type=%s order=%s amount=%s pts=%s evt=%s reward=%s at=%s"
                % (
                    e.get("id"),
                    e.get("event_id"),
                    e.get("event_type"),
                    e.get("property_order_id"),
                    e.get("amount"),
                    e.get("points_granted"),
                    e.get("event_status"),
                    e.get("reward_status"),
                    e.get("received_at"),
                )
            )
    else:
        print("已落库事件: (无) — 若未绑定，失败回调不会写事件表")

    if logs:
        print("api_log 命中 (%d):" % len(logs))
        for r in logs[:20]:
            print(
                "  id=%s code=%s http=%s event=%s order=%s err=%s at=%s"
                % (
                    r.get("id"),
                    r.get("biz_code"),
                    r.get("http_status"),
                    r.get("event_id"),
                    r.get("property_order_id"),
                    r.get("error_message") or "",
                    r.get("created_at"),
                )
            )

    if not bind_ok:
        nl = recent_not_linked(cur, since, 12)
        if nl:
            print("近期 MEMBER_NOT_LINKED（无法确认是否本用户，仅供对照）:")
            for r in nl:
                print(
                    "  id=%s event=%s order=%s at=%s"
                    % (r.get("id"), r.get("event_id"), r.get("property_order_id"), r.get("created_at"))
                )

    # ===================== 4 积分 =====================
    hr("4) 是否加到用户账户积分")
    bal = points_balance(cur, uids)
    granted = [e for e in events if str(e.get("reward_status") or "") == "GRANTED"]
    hist_ids = [int(e["points_history_id"]) for e in granted if e.get("points_history_id")]
    hist = points_hist(cur, hist_ids, uids, since)

    credit_ok = bool(granted)
    print("结论: %s" % verdict(credit_ok, "有 GRANTED 入账", "无成功入账"))
    if bal:
        for b in bal:
            print("  余额 user_id=%s points=%s frozen=%s" % (
                b.get("user_id"), b.get("user_points"), b.get("user_points_frozen"),
            ))
    else:
        print("  余额: (无 pay_user_resource 或无 uid)")

    if granted:
        total_amt = 0.0
        total_pts = 0
        for e in granted:
            try:
                total_amt += float(e.get("amount") or 0)
            except Exception:
                pass
            try:
                total_pts += int(e.get("points_granted") or 0)
            except Exception:
                pass
        print("  GRANTED 合计: amount=%.2f points=%d 笔数=%d" % (total_amt, total_pts, len(granted)))
        for e in granted:
            print(
                "  event=%s amount=%s +%s分 history_id=%s at=%s"
                % (
                    e.get("event_id"),
                    e.get("amount"),
                    e.get("points_granted"),
                    e.get("points_history_id"),
                    e.get("processed_at") or e.get("received_at"),
                )
            )
    else:
        print("  GRANTED 事件: (无)")

    if hist:
        print("积分流水对照:")
        for h in hist[:20]:
            print(
                "  log_id=%s user=%s delta=%s bal_after=%s desc=%s time=%s"
                % (
                    h.get("points_log_id"),
                    h.get("user_id"),
                    h.get("points_log_points"),
                    h.get("user_points"),
                    (h.get("points_log_desc") or "")[:60],
                    h.get("points_log_time"),
                )
            )

    # ===================== 汇总 =====================
    hr("汇总")
    print("1 跳转商城: %s" % verdict(jump_ok))
    print("2 绑定成功: %s" % verdict(bind_ok))
    print("3 缴费推送: %s" % verdict(push_ok, "有", "无/未见"))
    print("4 积分入账: %s" % verdict(credit_ok, "有 GRANTED", "无"))
    if jump_ok and not bind_ok:
        print("提示: 已有账号但未 LINKED → 先 silentJump/bind，再让物业重推同一 event_id")
    if bind_ok and not push_ok:
        print("提示: 已绑定但无推送 → 查物业侧是否打到本环境 Base URL / 密钥")
    if push_ok and not credit_ok:
        print("提示: 有推送但未 GRANTED → 看 reward_status / MEMBER_NOT_LINKED / 规则关闭")

    conn.close()
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)
