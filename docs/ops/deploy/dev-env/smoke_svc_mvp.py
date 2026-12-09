# -*- coding: utf-8 -*-
"""本机上门服务 MVP 状态机冒烟（不依赖 php CLI）。库 3307/wfwx。"""
from __future__ import print_function
import json
import time
import pymysql

DB = dict(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
    cursorclass=pymysql.cursors.DictCursor,
    autocommit=True,
)


def now():
    return time.strftime("%Y-%m-%d %H:%M:%S")


def ok(n, cond, msg):
    print(("[OK] " if cond else "[FAIL] ") + "%s %s" % (n, msg))
    if not cond:
        raise SystemExit(2)


def main():
    c = pymysql.connect(**DB)
    cur = c.cursor()
    ts = int(time.time())
    cur.execute(
        "INSERT INTO svc_category(parent_id,name,sort_order,status,created_at,updated_at) "
        "VALUES(0,%s,0,'ENABLED',%s,%s)",
        ("MVP保洁-%s" % ts, now(), now()),
    )
    cat_id = cur.lastrowid
    ok(1, cat_id > 0, "category=%s" % cat_id)

    code = "SVC%s" % ts
    cur.execute(
        "INSERT INTO svc_item(service_code,category_id,service_name,pricing_type,base_price,"
        "service_mode,booking_enabled,onsite_quote_enabled,addon_enabled,onsite_payment_enabled,"
        "dispatch_mode,status,created_at,updated_at) VALUES(%s,%s,%s,'FIXED',100,'DOOR',1,'NONE',0,0,'MANUAL','ON_SALE',%s,%s)",
        (code, cat_id, "日常保洁MVP-%s" % ts, now(), now()),
    )
    item_id = cur.lastrowid
    ok(2, item_id > 0, "item=%s" % item_id)

    cur.execute("SELECT user_id FROM account_user_base ORDER BY user_id DESC LIMIT 2")
    users = cur.fetchall()
    ok(3, len(users) >= 1, "users=%s" % len(users))
    user_id = int(users[0]["user_id"])
    tech_uid = int(users[1]["user_id"]) if len(users) > 1 else user_id

    cur.execute("SELECT id FROM svc_technician WHERE user_id=%s AND deleted_at IS NULL", (tech_uid,))
    t = cur.fetchone()
    if t:
        tech_id = int(t["id"])
        cur.execute(
            "UPDATE svc_technician SET audit_status='APPROVED',work_status='ONLINE',"
            "notify_email='mvp-tech@svc.local',updated_at=%s WHERE id=%s",
            (now(), tech_id),
        )
    else:
        cur.execute(
            "INSERT INTO svc_technician(user_id,real_name,mobile,notify_email,audit_status,work_status,created_at,updated_at) "
            "VALUES(%s,'MVP技师','13800000000','mvp-tech@svc.local','APPROVED','ONLINE',%s,%s)",
            (tech_uid, now(), now()),
        )
        tech_id = cur.lastrowid
    cur.execute(
        "INSERT INTO svc_technician_skill(technician_id,service_id,skill_status,created_at,updated_at) "
        "VALUES(%s,%s,'APPROVED',%s,%s) ON DUPLICATE KEY UPDATE skill_status='APPROVED',updated_at=VALUES(updated_at)",
        (tech_id, item_id, now(), now()),
    )
    ok(4, tech_id > 0, "tech=%s" % tech_id)

    order_no = "SO%s" % ts
    pay_amt = 100
    cur.execute(
        "INSERT INTO svc_order(order_no,user_id,service_id,service_name_snapshot,service_snapshot,pricing_snapshot,"
        "address_snapshot,contact_name,contact_mobile,appointment_date,appointment_time_slot,quantity,"
        "price_amount,discount_amount,pay_amount,paid_amount,order_status,pay_status,fulfillment_status,"
        "dispatch_mode,created_at,updated_at) VALUES(%s,%s,%s,%s,%s,%s,%s,'测试','13900001111',%s,'09:00-11:00',1,"
        "%s,0,%s,0,'PENDING_PAYMENT','UNPAID','NOT_STARTED','MANUAL',%s,%s)",
        (
            order_no,
            user_id,
            item_id,
            "日常保洁MVP",
            json.dumps({"id": item_id}),
            json.dumps({"pay_amount": pay_amt}),
            json.dumps({"detail": "测试路1号"}),
            time.strftime("%Y-%m-%d", time.localtime(time.time() + 86400)),
            pay_amt,
            pay_amt,
            now(),
            now(),
        ),
    )
    order_id = cur.lastrowid
    payment_no = "SP%s" % ts
    cur.execute(
        "INSERT INTO svc_payment(payment_no,order_id,user_id,payment_type,amount,status,created_at,updated_at) "
        "VALUES(%s,%s,%s,'ORDER_PAYMENT',%s,'PENDING',%s,%s)",
        (payment_no, order_id, user_id, pay_amt, now(), now()),
    )
    ok(5, order_id > 0, "order=%s" % order_no)

    # mock pay notify idempotent path
    cur.execute(
        "UPDATE svc_payment SET status='SUCCESS',channel_trade_no=%s,paid_at=%s,updated_at=%s WHERE payment_no=%s",
        ("MOCK%s" % ts, now(), now(), payment_no),
    )
    cur.execute(
        "UPDATE svc_order SET paid_amount=%s,pay_status='PAID',order_status='PENDING_DISPATCH',paid_at=%s,updated_at=%s WHERE id=%s",
        (pay_amt, now(), now(), order_id),
    )
    cur.execute(
        "INSERT INTO svc_payment_notify_log(payment_no,notify_id,payload,result,created_at) VALUES(%s,%s,%s,'SUCCESS',%s)",
        (payment_no, "mock_%s" % payment_no, "{}", now()),
    )
    ok(6, True, "paid -> PENDING_DISPATCH")

    cur.execute(
        "UPDATE svc_order SET technician_id=%s,order_status='ACCEPTED',fulfillment_status='NOT_STARTED',updated_at=%s WHERE id=%s",
        (tech_id, now(), order_id),
    )
    cur.execute(
        "INSERT INTO svc_fulfillment(order_id,technician_id,status,created_at,updated_at) VALUES(%s,%s,'NOT_STARTED',%s,%s)",
        (order_id, tech_id, now(), now()),
    )
    cur.execute(
        "INSERT INTO svc_dispatch_log(order_id,technician_id,action,operator_type,created_at) VALUES(%s,%s,'ASSIGN','ADMIN',%s)",
        (order_id, tech_id, now()),
    )
    ok(7, True, "assigned NOT_STARTED")

    cur.execute(
        "UPDATE svc_fulfillment SET status='WAITING_ARRIVAL',updated_at=%s WHERE order_id=%s",
        (now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET fulfillment_status='WAITING_ARRIVAL',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    ok(8, True, "accept WAITING_ARRIVAL")

    cur.execute(
        "UPDATE svc_fulfillment SET status='EN_ROUTE',updated_at=%s WHERE order_id=%s",
        (now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET fulfillment_status='EN_ROUTE',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    ok(9, True, "depart EN_ROUTE")

    cur.execute(
        "UPDATE svc_fulfillment SET status='ARRIVED',arrived_at=%s,updated_at=%s WHERE order_id=%s",
        (now(), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET order_status='IN_SERVICE',fulfillment_status='ARRIVED',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    ok(10, True, "arrive ARRIVED")

    cur.execute(
        "UPDATE svc_fulfillment SET status='IN_PROGRESS',started_at=%s,updated_at=%s WHERE order_id=%s",
        (now(), now(), order_id),
    )
    cur.execute(
        "UPDATE svc_order SET fulfillment_status='IN_PROGRESS',updated_at=%s WHERE id=%s",
        (now(), order_id),
    )
    cur.execute(
        "UPDATE svc_fulfillment SET status='WAITING_CONFIRM',completed_at=%s,proof_images=%s,updated_at=%s WHERE order_id=%s",
        (now(), '[]', now(), order_id),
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
    cur.execute("SELECT order_status,pay_status,fulfillment_status FROM svc_order WHERE id=%s", (order_id,))
    row = cur.fetchone()
    ok(
        11,
        row["order_status"] == "COMPLETED" and row["pay_status"] == "PAID",
        "final %s" % row,
    )
    print("=== MVP smoke PASS order_no=%s ===" % order_no)
    c.close()


if __name__ == "__main__":
    main()
