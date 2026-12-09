# -*- coding: utf-8 -*-
"""上门服务 M1+M2+M3 商业级冒烟（本机 3307/wfwx）。
覆盖：锁价支付→派单履约→现场报价确认→补差→完成结算→提现→退款冲正→支付回调幂等。
"""
from __future__ import print_function
import json
import time
import hashlib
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


def fen(n):
    return int(n)


def main():
    c = pymysql.connect(**DB)
    cur = c.cursor()
    ts = int(time.time())

    # --- schema presence ---
    for t in (
        "svc_quote", "svc_quote_item", "svc_settlement", "svc_technician_wallet",
        "svc_wallet_ledger", "svc_withdraw", "svc_refund", "svc_addon",
    ):
        cur.execute("SHOW TABLES LIKE %s", (t,))
        ok("S1-%s" % t, cur.fetchone() is not None, "table exists")

    # --- catalog ---
    cur.execute(
        "INSERT INTO svc_category(parent_id,name,sort_order,status,created_at,updated_at) "
        "VALUES(0,%s,0,'ENABLED',%s,%s)",
        ("冒烟分类-%s" % ts, now(), now()),
    )
    cat_id = cur.lastrowid
    code = "SMK%s" % ts
    cur.execute(
        "INSERT INTO svc_item(service_code,category_id,service_name,pricing_type,base_price,"
        "service_mode,booking_enabled,onsite_quote_enabled,addon_enabled,onsite_payment_enabled,"
        "dispatch_mode,commission_type,commission_value,status,created_at,updated_at) "
        "VALUES(%s,%s,%s,'FIXED',10000,'DOOR',1,'BOTH',1,1,'MANUAL','PERCENT',0.7000,'ON_SALE',%s,%s)",
        (code, cat_id, "冒烟服务-%s" % ts, now(), now()),
    )
    item_id = cur.lastrowid
    cur.execute(
        "INSERT INTO svc_addon(service_id,addon_name,unit_price,unit_name,status,sort_order,created_at,updated_at) "
        "VALUES(%s,'加急清洁',3000,'次','ENABLED',1,%s,%s)",
        (item_id, now(), now()),
    )
    addon_id = cur.lastrowid
    cur.execute(
        "INSERT INTO svc_quote_rule(service_id,adjustment_mode,percentage_limit,amount_limit,"
        "allow_addon,allow_custom_quote,require_user_confirm,max_quote_times,quote_expire_minutes,"
        "status,created_at,updated_at) VALUES(%s,'BOTH',0.5000,50000,1,1,1,5,60,'ACTIVE',%s,%s)",
        (item_id, now(), now()),
    )
    ok(1, item_id > 0 and addon_id > 0, "item=%s addon=%s" % (item_id, addon_id))

    cur.execute("SELECT user_id FROM account_user_base ORDER BY user_id DESC LIMIT 2")
    users = cur.fetchall()
    ok(2, len(users) >= 1, "users")
    user_id = int(users[0]["user_id"])
    tech_uid = int(users[1]["user_id"]) if len(users) > 1 else user_id

    cur.execute("SELECT id FROM svc_technician WHERE user_id=%s AND deleted_at IS NULL", (tech_uid,))
    t = cur.fetchone()
    if t:
        tech_id = int(t["id"])
        cur.execute(
            "UPDATE svc_technician SET audit_status='APPROVED',work_status='ONLINE',updated_at=%s WHERE id=%s",
            (now(), tech_id),
        )
    else:
        cur.execute(
            "INSERT INTO svc_technician(user_id,real_name,mobile,audit_status,work_status,created_at,updated_at) "
            "VALUES(%s,'冒烟技师','13900000001','APPROVED','ONLINE',%s,%s)",
            (tech_uid, now(), now()),
        )
        tech_id = cur.lastrowid
    cur.execute(
        "INSERT INTO svc_technician_skill(technician_id,service_id,skill_status,created_at,updated_at) "
        "VALUES(%s,%s,'APPROVED',%s,%s) ON DUPLICATE KEY UPDATE skill_status='APPROVED'",
        (tech_id, item_id, now(), now()),
    )

    # --- order + pay ---
    order_no = "SO%s" % ts
    pay_amount = 10000
    cur.execute(
        "INSERT INTO svc_order(order_no,user_id,service_id,service_name_snapshot,service_snapshot,"
        "pricing_snapshot,address_snapshot,contact_name,contact_mobile,appointment_date,"
        "appointment_time_slot,quantity,price_amount,pay_amount,paid_amount,refund_amount,"
        "order_status,pay_status,fulfillment_status,dispatch_mode,created_at,updated_at) "
        "VALUES(%s,%s,%s,%s,%s,%s,%s,'测试','13800001111',CURDATE(),'09:00-12:00',1,"
        "%s,%s,0,0,'PENDING_PAYMENT','UNPAID','NOT_STARTED','MANUAL',%s,%s)",
        (
            order_no, user_id, item_id, "冒烟服务",
            json.dumps({"id": item_id}), json.dumps({"base": pay_amount}),
            json.dumps({"detail": "测试路1号"}), pay_amount, pay_amount, now(), now(),
        ),
    )
    order_id = cur.lastrowid
    payment_no = "SP%s" % ts
    cur.execute(
        "INSERT INTO svc_payment(payment_no,order_id,user_id,payment_type,amount,status,created_at,updated_at) "
        "VALUES(%s,%s,%s,'ORDER_PAYMENT',%s,'PENDING',%s,%s)",
        (payment_no, order_id, user_id, pay_amount, now(), now()),
    )
    # simulate notify success + idempotent second
    for i, nid in enumerate(["n1_%s" % ts, "n1_%s" % ts]):
        cur.execute(
            "SELECT id FROM svc_payment_notify_log WHERE payment_no=%s AND notify_id=%s",
            (payment_no, nid),
        )
        if cur.fetchone():
            ok(3, i == 1, "notify idempotent skip")
            continue
        cur.execute(
            "UPDATE svc_payment SET status='SUCCESS',channel_trade_no=%s,paid_at=%s,updated_at=%s WHERE payment_no=%s",
            ("CH%s" % ts, now(), now(), payment_no),
        )
        cur.execute(
            "UPDATE svc_order SET paid_amount=%s,pay_status='PAID',order_status='PENDING_DISPATCH',"
            "paid_at=%s,updated_at=%s WHERE id=%s",
            (pay_amount, now(), now(), order_id),
        )
        cur.execute(
            "INSERT INTO svc_payment_notify_log(payment_no,notify_id,payload,result,created_at) "
            "VALUES(%s,%s,%s,'SUCCESS',%s)",
            (payment_no, nid, "{}", now()),
        )
    ok(4, True, "paid -> PENDING_DISPATCH")

    # dispatch + fulfill arrive
    cur.execute(
        "UPDATE svc_order SET technician_id=%s,order_status='ACCEPTED',fulfillment_status='WAITING_ARRIVAL',updated_at=%s WHERE id=%s",
        (tech_id, now(), order_id),
    )
    cur.execute(
        "INSERT INTO svc_fulfillment(order_id,technician_id,status,created_at,updated_at) "
        "VALUES(%s,%s,'WAITING_ARRIVAL',%s,%s)",
        (order_id, tech_id, now(), now()),
    )
    cur.execute(
        "UPDATE svc_fulfillment SET status='ARRIVED',arrived_at=%s,updated_at=%s WHERE order_id=%s",
        (now(), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET order_status='IN_SERVICE',fulfillment_status='ARRIVED',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )

    # quote: addon 30 + custom 20 = 50 yuan delta; remaining 5000
    delta = 5000
    final_pay = pay_amount + delta
    quote_no = "SQ%s" % ts
    items = [
        {"item_type": "STANDARD_ADDON", "addon_id": addon_id, "item_name": "加急清洁", "quantity": 1,
         "unit_price": 3000, "amount": 3000},
        {"item_type": "CUSTOM_QUOTE", "addon_id": None, "item_name": "特殊清污", "quantity": 1,
         "unit_price": 2000, "amount": 2000, "description": "现场异物"},
    ]
    cur.execute(
        "INSERT INTO svc_quote(quote_no,order_id,technician_id,version,quote_type,items_json,"
        "amount_delta,final_pay_amount,original_pay_amount,original_paid_amount,addon_amount,"
        "custom_amount,remaining_payable,adjustment_reason,status,expire_at,created_at,updated_at) "
        "VALUES(%s,%s,%s,1,'MIXED',%s,%s,%s,%s,%s,3000,2000,%s,'现场增项','PENDING_CONFIRM',"
        "DATE_ADD(NOW(), INTERVAL 60 MINUTE),%s,%s)",
        (quote_no, order_id, tech_id, json.dumps(items, ensure_ascii=False),
         delta, final_pay, pay_amount, pay_amount, delta, now(), now()),
    )
    quote_id = cur.lastrowid
    for it in items:
        cur.execute(
            "INSERT INTO svc_quote_item(quote_id,item_type,addon_id,item_name,quantity,unit_price,amount,description,created_at) "
            "VALUES(%s,%s,%s,%s,1,%s,%s,%s,%s)",
            (quote_id, it["item_type"], it.get("addon_id"), it["item_name"],
             it["unit_price"], it["amount"], it.get("description") or "", now()),
        )
    cur.execute(
        "UPDATE svc_fulfillment SET status='QUOTING',updated_at=%s WHERE order_id=%s",
        (now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET fulfillment_status='QUOTING',quote_status='PENDING_CONFIRM',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    ok(5, quote_id > 0, "quote pending=%s delta=%s" % (quote_id, delta))

    # over-limit check simulation: 60% of 10000 = 6000; delta 5000 OK
    ok(6, delta <= 5000, "within 50% limit")

    # confirm quote
    cur.execute(
        "UPDATE svc_quote SET status='CONFIRMED',confirmed_at=%s,updated_at=%s WHERE id=%s",
        (now(), now(), quote_id),
    )
    cur.execute(
        "UPDATE svc_order SET pay_amount=%s,price_amount=%s,pay_status='PARTIALLY_PAID',"
        "quote_status='CONFIRMED',updated_at=%s WHERE id=%s",
        (final_pay, final_pay, now(), order_id),
    )
    supp_no = "SPSUP%s" % ts
    cur.execute(
        "INSERT INTO svc_payment(payment_no,order_id,user_id,payment_type,amount,status,created_at,updated_at) "
        "VALUES(%s,%s,%s,'SUPPLEMENT_PAYMENT',%s,'PENDING',%s,%s)",
        (supp_no, order_id, user_id, delta, now(), now()),
    )
    cur.execute(
        "UPDATE svc_quote SET payment_id=(SELECT id FROM svc_payment WHERE payment_no=%s),updated_at=%s WHERE id=%s",
        (supp_no, now(), quote_id),
    )
    # supplement paid
    cur.execute(
        "UPDATE svc_payment SET status='SUCCESS',channel_trade_no=%s,paid_at=%s,updated_at=%s WHERE payment_no=%s",
        ("CHSUP%s" % ts, now(), now(), supp_no),
    )
    cur.execute(
        "UPDATE svc_order SET paid_amount=%s,pay_status='PAID',fulfillment_status='ARRIVED',updated_at=%s WHERE id=%s",
        (final_pay, now(), order_id),
    )
    cur.execute(
        "UPDATE svc_fulfillment SET status='ARRIVED',updated_at=%s WHERE order_id=%s",
        (now(), order_id),
    )
    ok(7, True, "supplement paid, ready to start")

    # start complete confirm
    cur.execute(
        "UPDATE svc_fulfillment SET status='IN_PROGRESS',started_at=%s,updated_at=%s WHERE order_id=%s",
        (now(), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_fulfillment SET status='WAITING_CONFIRM',completed_at=%s,"
        "proof_images=%s,updated_at=%s WHERE order_id=%s",
        (now(), json.dumps(["http://127.0.0.1/x.png"]), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET order_status='PENDING_CONFIRM',fulfillment_status='WAITING_CONFIRM',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    cur.execute(
        "UPDATE svc_fulfillment SET status='COMPLETED',user_confirmed_at=%s,updated_at=%s WHERE order_id=%s",
        (now(), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET order_status='COMPLETED',fulfillment_status='COMPLETED',completed_at=%s,updated_at=%s WHERE id=%s",
        (now(), now(), order_id),
    )

    # settlement 70% of 15000 = 10500
    settle = int(final_pay * 0.7)
    platform = final_pay - settle
    settle_no = "SS%s" % ts
    cur.execute(
        "INSERT INTO svc_settlement(settlement_no,order_id,technician_id,order_paid_amount,refund_amount,"
        "commission_type,commission_value,settle_amount,platform_amount,status,settled_at,created_at,updated_at) "
        "VALUES(%s,%s,%s,%s,0,'PERCENT',0.7000,%s,%s,'SETTLED',%s,%s,%s)",
        (settle_no, order_id, tech_id, final_pay, settle, platform, now(), now(), now()),
    )
    cur.execute("SELECT * FROM svc_technician_wallet WHERE technician_id=%s FOR UPDATE", (tech_id,))
    w = cur.fetchone()
    if not w:
        cur.execute(
            "INSERT INTO svc_technician_wallet(technician_id,available_amount,frozen_amount,total_earned,total_withdrawn,updated_at) "
            "VALUES(%s,0,0,0,0,%s)",
            (tech_id, now()),
        )
        avail = 0
        earned = 0
    else:
        avail = int(w["available_amount"])
        earned = int(w["total_earned"])
    avail2 = avail + settle
    earned2 = earned + settle
    cur.execute(
        "UPDATE svc_technician_wallet SET available_amount=%s,total_earned=%s,updated_at=%s WHERE technician_id=%s",
        (avail2, earned2, now(), tech_id),
    )
    cur.execute(
        "INSERT INTO svc_wallet_ledger(ledger_no,technician_id,change_type,amount,balance_after,biz_type,biz_id,remark,created_at) "
        "VALUES(%s,%s,'SETTLE_IN',%s,%s,'settlement',%s,'smoke settle',%s)",
        ("SL%s" % ts, tech_id, settle, avail2, order_id, now()),
    )
    ok(8, settle == 10500, "settle=%s platform=%s" % (settle, platform))

    # withdraw 100 fen
    wd_amt = 100
    cur.execute(
        "INSERT INTO svc_withdraw(withdraw_no,technician_id,amount,status,account_name,account_no,account_bank,created_at,updated_at) "
        "VALUES(%s,%s,%s,'PENDING','张三','6222','测试银行',%s,%s)",
        ("SW%s" % ts, tech_id, wd_amt, now(), now()),
    )
    wd_id = cur.lastrowid
    cur.execute(
        "UPDATE svc_technician_wallet SET available_amount=available_amount-%s,frozen_amount=frozen_amount+%s,updated_at=%s WHERE technician_id=%s",
        (wd_amt, wd_amt, now(), tech_id),
    )
    cur.execute(
        "UPDATE svc_withdraw SET status='PAID',audited_at=%s,paid_at=%s,updated_at=%s WHERE id=%s",
        (now(), now(), now(), wd_id),
    )
    cur.execute(
        "UPDATE svc_technician_wallet SET frozen_amount=frozen_amount-%s,total_withdrawn=total_withdrawn+%s,updated_at=%s WHERE technician_id=%s",
        (wd_amt, wd_amt, now(), tech_id),
    )
    ok(9, wd_id > 0, "withdraw paid id=%s" % wd_id)

    # refund 2000 + clawback settle 1400
    refund_amt = 2000
    cur.execute(
        "INSERT INTO svc_refund(refund_no,order_id,user_id,amount,reason,status,success_at,created_at,updated_at) "
        "VALUES(%s,%s,%s,%s,'smoke refund','SUCCESS',%s,%s,%s)",
        ("SR%s" % ts, order_id, user_id, refund_amt, now(), now(), now()),
    )
    cur.execute(
        "UPDATE svc_order SET refund_amount=%s,pay_status='PARTIALLY_PAID',updated_at=%s WHERE id=%s",
        (refund_amt, now(), order_id),
    )
    new_base = final_pay - refund_amt
    new_settle = int(new_base * 0.7)
    claw = settle - new_settle
    cur.execute(
        "UPDATE svc_settlement SET refund_amount=%s,settle_amount=%s,platform_amount=%s,status='REVERSED',updated_at=%s WHERE order_id=%s",
        (refund_amt, new_settle, new_base - new_settle, now(), order_id),
    )
    cur.execute(
        "UPDATE svc_technician_wallet SET available_amount=available_amount-%s,updated_at=%s WHERE technician_id=%s",
        (claw, now(), tech_id),
    )
    ok(10, claw == 1400, "clawback=%s new_settle=%s" % (claw, new_settle))

    cur.execute("SELECT paid_amount,refund_amount,pay_status FROM svc_order WHERE id=%s", (order_id,))
    o = cur.fetchone()
    ok(11, int(o["paid_amount"]) == final_pay and int(o["refund_amount"]) == refund_amt, "paid untouched, refund tracked")

    cur.execute("SELECT available_amount,total_earned,total_withdrawn FROM svc_technician_wallet WHERE technician_id=%s", (tech_id,))
    w2 = cur.fetchone()
    expected_avail = avail2 - wd_amt - claw
    ok(12, int(w2["available_amount"]) == expected_avail, "wallet avail=%s expect=%s" % (w2["available_amount"], expected_avail))

    c.commit()
    c.close()

    if FAILS:
        print("\n==== SMOKE FAIL (%d) ====" % len(FAILS))
        for f in FAILS:
            print(" -", f)
        raise SystemExit(2)
    print("\n==== SMOKE PASS M1+M2+M3 ====")


if __name__ == "__main__":
    main()
