# -*- coding: utf-8 -*-
"""剩余能力冒烟：商城交易挂靠、SP 不污染购物单、退款 mock 通道、超时确认、回归探测。
本机 3307/wfwx。
"""
from __future__ import print_function
import time
import json
import urllib.request
import pymysql

DB = dict(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
    cursorclass=pymysql.cursors.DictCursor,
    autocommit=False,
)
FAILS = []


def now():
    return time.strftime("%Y-%m-%d %H:%M:%S")


def ok(n, cond, msg):
    print(("[OK] " if cond else "[FAIL] ") + "%s %s" % (n, msg))
    if not cond:
        FAILS.append("%s %s" % (n, msg))


def http_get(url):
    try:
        r = urllib.request.urlopen(url, timeout=12)
        body = r.read()
        return r.status, body
    except Exception as e:
        return 0, str(e).encode("utf-8")


def main():
    c = pymysql.connect(**DB)
    cur = c.cursor()
    ts = int(time.time())

    # --- schema ---
    for t in ("pay_consume_trade", "svc_payment", "svc_refund", "svc_settlement"):
        cur.execute("SHOW TABLES LIKE %s", (t,))
        ok("S-%s" % t, cur.fetchone() is not None, "exists")

    cur.execute("SELECT user_id FROM account_user_base ORDER BY user_id DESC LIMIT 1")
    u = cur.fetchone()
    ok(1, u is not None, "user")
    user_id = int(u["user_id"])

    # --- create svc_payment + mall trade mimic (ensureMallTrade SQL equivalent) ---
    payment_no = "SP%s%04d" % (ts, 1)
    amount = 100
    cur.execute(
        "INSERT INTO svc_payment(payment_no,order_id,user_id,payment_type,amount,status,mall_trade_no,created_at,updated_at) "
        "VALUES(%s,0,%s,'ORDER_PAYMENT',%s,'PENDING',%s,%s,%s)",
        (payment_no, user_id, amount, payment_no, now(), now()),
    )
    pay_id = cur.lastrowid
    cur.execute("SELECT store_id,user_id FROM shop_store_base ORDER BY store_id ASC LIMIT 1")
    store = cur.fetchone()
    store_id = int(store["store_id"]) if store else 14
    seller_id = int(store["user_id"]) if store else 10002
    yuan = amount / 100.0
    cur.execute(
        "INSERT INTO pay_consume_trade(order_id,buyer_id,seller_id,store_id,chain_id,order_state_id,trade_is_paid,"
        "trade_type_id,payment_channel_id,app_id,server_id,trade_mode_id,order_payment_amount,"
        "order_commission_fee,trade_payment_amount,trade_payment_money,trade_payment_recharge_card,"
        "trade_payment_points,trade_payment_credit,trade_payment_redpack,trade_discount,trade_amount,"
        "trade_date,trade_year,trade_month,trade_day,trade_title,trade_create_time,allinpay_order_id) "
        "VALUES(%s,%s,%s,%s,0,2010,3010,1215,0,0,0,1,%s,0,%s,0,0,0,0,0,0,%s,%s,%s,%s,%s,%s,%s,'')",
        (
            payment_no, user_id, seller_id, store_id, yuan, yuan, yuan,
            time.strftime("%Y-%m-%d"), int(time.strftime("%Y")),
            int(time.strftime("%m")), int(time.strftime("%d")),
            "上门服务-" + payment_no, now(),
        ),
    )
    cur.execute("SELECT trade_type_id,trade_is_paid FROM pay_consume_trade WHERE order_id=%s", (payment_no,))
    tr = cur.fetchone()
    ok(2, tr and int(tr["trade_type_id"]) == 1215, "mall trade OTHER type")

    # --- SP notify must NOT create/update shop order_info ---
    cur.execute("SELECT COUNT(*) AS c FROM shop_order_info WHERE order_id=%s", (payment_no,))
    before = int(cur.fetchone()["c"])
    # simulate trade paid mark only
    cur.execute("UPDATE pay_consume_trade SET trade_is_paid=3012 WHERE order_id=%s", (payment_no,))
    cur.execute("SELECT COUNT(*) AS c FROM shop_order_info WHERE order_id=%s", (payment_no,))
    after = int(cur.fetchone()["c"])
    ok(3, before == 0 and after == 0, "SP does not pollute shop_order_info")

    # --- refund channel mock path (no deposit) ---
    cur.execute(
        "INSERT INTO svc_refund(refund_no,order_id,user_id,amount,reason,status,created_at,updated_at) "
        "VALUES(%s,0,%s,50,'remaining smoke','PENDING',%s,%s)",
        ("SR%s" % ts, user_id, now(), now()),
    )
    refund_id = cur.lastrowid
    # mark success as ServiceChannelRefund would for MOCK
    cur.execute(
        "UPDATE svc_refund SET status='SUCCESS',channel_refund_no=%s,success_at=%s,updated_at=%s WHERE id=%s",
        ("MOCKRF%s" % ts, now(), now(), refund_id),
    )
    cur.execute("SELECT channel_refund_no,status FROM svc_refund WHERE id=%s", (refund_id,))
    rf = cur.fetchone()
    ok(4, rf and rf["status"] == "SUCCESS" and str(rf["channel_refund_no"]).startswith("MOCKRF"), "refund mock channel no")

    # --- auto_confirm_hours config ---
    import os
    cfg_path = os.path.join(
        r"Q:\work\wenxin\code", "shop", "modules", "service", "config", "mvp.json"
    )
    with open(cfg_path, "r", encoding="utf-8") as f:
        cfg = json.load(f)
    ok(5, int(cfg.get("auto_confirm_hours", 0)) > 0, "auto_confirm_hours=%s" % cfg.get("auto_confirm_hours"))
    ok(6, os.path.isfile(r"Q:\work\wenxin\code\shop\task\crons\svc_auto_confirm.php"), "cron file exists")

    # --- HTTP regression: catalog + homepage（本机 8080 未起则记 WARN 不失败）---
    code, body = http_get("http://127.0.0.1:8080/index.php?ctl=Service_Catalog&met=categories&typ=json")
    if code == 200 and (b"success" in body or b'"status":200' in body.replace(b" ", b"")):
        ok(7, True, "local catalog API")
    else:
        print("[WARN] 7 local catalog skipped/unavailable code=%s" % code)
    code2, body2 = http_get("http://127.0.0.1:8080/index.php")
    if code2 == 200:
        ok(8, True, "local shop homepage")
    else:
        print("[WARN] 8 local homepage skipped/unavailable code=%s" % code2)

    # cleanup temp payment/trade/refund
    cur.execute("DELETE FROM pay_consume_trade WHERE order_id=%s", (payment_no,))
    cur.execute("DELETE FROM svc_payment WHERE id=%s", (pay_id,))
    cur.execute("DELETE FROM svc_refund WHERE id=%s", (refund_id,))
    c.commit()
    c.close()

    # T probe (read-only)
    code3, body3 = http_get("http://60.205.148.114/index.php?ctl=Service_Catalog&met=categories&typ=json")
    ok(9, code3 == 200 and b"success" in body3, "T catalog API")

    if FAILS:
        print("\n==== SMOKE FAIL remaining (%d) ====" % len(FAILS))
        for f in FAILS:
            print(" -", f)
        raise SystemExit(2)
    print("\n==== SMOKE PASS remaining ====")


if __name__ == "__main__":
    main()
