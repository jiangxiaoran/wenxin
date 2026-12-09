# -*- coding: utf-8 -*-
"""
真实积分加减准确度审计（mall-dev + 本机库）

规则（代码）：
  加分：floor(amount_yuan * points_per_yuan)
  冲正累计：floor(original_points * cumulative_refund / original_amount)
          全额退完时强制 = original_points
  本次扣分：max(0, cumulative_points - hist_reversed_points)
  冲正允许负余额（allow_negative）

会员：9001 / user 10709 / community 1001 / tenant_001
"""
from __future__ import print_function
import math
import os
import sys
import time
import uuid

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)

import pymysql
from client import PropertyApiClient

BASE = "http://154.9.226.169:8088"
TENANT = "tenant_001"
COMM = "1001"
MEMBER = "9001"
USER_ID = 10709
RATIO = 10.0  # shop_property_points_rule mall_community_id=1

passed = failed = 0
cases = []


def check(cond, title, detail=""):
    global passed, failed
    ok = bool(cond)
    mark = "PASS" if ok else "FAIL"
    if ok:
        passed += 1
    else:
        failed += 1
    line = "[%s] %s" % (mark, title)
    if detail:
        line += " | " + detail
    print(line)
    cases.append((mark, title, detail))
    return ok


def db():
    return pymysql.connect(
        host="127.0.0.1", port=3307, user="wfwx",
        password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4",
        autocommit=True,
    )


def bal():
    c = db()
    cur = c.cursor()
    cur.execute("SELECT user_points FROM pay_user_resource WHERE user_id=%s", (USER_ID,))
    row = cur.fetchone()
    c.close()
    return int(row[0]) if row else None


def expect_grant(amount):
    return int(math.floor(float(amount) * RATIO))


def expect_deduct(orig_amt, orig_pts, hist_amt, hist_pts, this_amt):
    """镜像 PropertyRefundCalcService::compute"""
    orig_amt = round(float(orig_amt), 2)
    this_amt = round(float(this_amt), 2)
    hist_amt = round(float(hist_amt), 2)
    cum = round(hist_amt + this_amt, 2)
    if orig_pts <= 0:
        return 0, cum
    cum_pts = int(math.floor(orig_pts * cum / orig_amt))
    if cum_pts > orig_pts:
        cum_pts = orig_pts
    if abs(cum - orig_amt) < 0.009:
        cum_pts = orig_pts
    deduct = cum_pts - int(hist_pts)
    if deduct < 0:
        deduct = 0
    return deduct, cum


def stamp():
    return time.strftime("%Y%m%d%H%M%S") + "_" + uuid.uuid4().hex[:6]


def main():
    client = PropertyApiClient(
        BASE, "property_dev_client", "key_v1", "dev_only_secret_change_me", timeout=60
    )
    print("Base", BASE, "user", USER_ID, "member", MEMBER, "ratio", RATIO)
    b0 = bal()
    print("起始余额", b0)
    check(b0 is not None, "可读 pay_user_resource.user_points", "bal=%s" % b0)

    # ---------- A. 加分：整数元 ----------
    oid_a = "ACC_GRANT_A_" + stamp()
    eid_a = "evt_" + oid_a
    amt_a = "10.00"
    exp_a = expect_grant(amt_a)
    before = bal()
    r = client.payment_event(TENANT, COMM, MEMBER, eid_a, oid_a, amount=amt_a)
    after = bal()
    d = (r.get("data") or {})
    check(
        r.get("code") == "SUCCESS" and int(d.get("points_granted") or 0) == exp_a,
        "A1 缴费加分 API points_granted",
        "exp=%s got=%s code=%s" % (exp_a, d.get("points_granted"), r.get("code")),
    )
    check(
        after == before + exp_a,
        "A2 缴费加分 DB 余额 +%s" % exp_a,
        "before=%s after=%s delta=%s" % (before, after, None if after is None else after - before),
    )

    # ---------- B. 加分：带小数金额 ----------
    oid_b = "ACC_GRANT_B_" + stamp()
    eid_b = "evt_" + oid_b
    amt_b = "33.37"  # floor(333.7)=333
    exp_b = expect_grant(amt_b)
    before = bal()
    r = client.payment_event(TENANT, COMM, MEMBER, eid_b, oid_b, amount=amt_b)
    time.sleep(0.3)
    after = bal()
    d = (r.get("data") or {})
    check(
        r.get("code") == "SUCCESS" and int(d.get("points_granted") or 0) == exp_b,
        "B1 小数金额 floor 加分",
        "amt=%s exp=%s got=%s code=%s msg=%s" % (
            amt_b, exp_b, d.get("points_granted"), r.get("code"), r.get("message")),
    )
    check(after == before + exp_b, "B2 小数金额 DB 余额", "before=%s after=%s" % (before, after))
    if after != before + exp_b and r.get("code") != "SUCCESS":
        # 瞬时失败则重试一单，避免污染后续基线
        oid_b2 = "ACC_GRANT_B2_" + stamp()
        before = bal()
        r = client.payment_event(TENANT, COMM, MEMBER, "evt_" + oid_b2, oid_b2, amount=amt_b)
        time.sleep(0.3)
        after = bal()
        d = (r.get("data") or {})
        check(
            r.get("code") == "SUCCESS" and after == before + exp_b,
            "B2r 小数金额重试",
            "got=%s delta=%s" % (d.get("points_granted"), after - before if after is not None else None),
        )

    # ---------- C. 部分冲正 + 再退完（累计比例）----------
    # 原单 100 元 → 1000 分；退 30 → 扣 300；再退 70 → 扣 700；总扣 1000
    oid_c = "ACC_REV_C_" + stamp()
    eid_c = "evt_" + oid_c
    amt_c = "100.00"
    exp_c = expect_grant(amt_c)  # 1000
    before_c = bal()
    r = client.payment_event(TENANT, COMM, MEMBER, eid_c, oid_c, amount=amt_c)
    after_grant = bal()
    check(
        r.get("code") == "SUCCESS" and after_grant == before_c + exp_c,
        "C0 冲正原单发奖 1000",
        "bal %s -> %s" % (before_c, after_grant),
    )

    # C1 refunds/check 30
    need1, _ = expect_deduct(100, exp_c, 0, 0, 30)
    rc = client.refund_check(TENANT, MEMBER, oid_c, "100.00", "30.00")
    rd = rc.get("data") or {}
    check(
        rc.get("code") == "SUCCESS"
        and rd.get("refund_allowed") is True
        and int(rd.get("required_deduct_points") or -1) == need1,
        "C1 refunds/check 退30 需扣=%s" % need1,
        "allowed=%s need=%s bal=%s code=%s" % (
            rd.get("refund_allowed"), rd.get("required_deduct_points"),
            rd.get("current_available_points"), rc.get("code")),
    )

    before = bal()
    eid_c1 = "evt_rev1_" + oid_c
    r1 = client.payment_event(
        TENANT, COMM, MEMBER, eid_c1, oid_c, amount="30.00",
        event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_c,
    )
    after = bal()
    d1 = r1.get("data") or {}
    check(
        r1.get("code") == "SUCCESS" and int(d1.get("points_granted") or 0) == need1,
        "C2 正式冲正30 API 扣分",
        "exp=%s got=%s reward=%s" % (need1, d1.get("points_granted"), d1.get("reward_status")),
    )
    check(
        after == before - need1,
        "C3 正式冲正30 DB 余额 -%s" % need1,
        "before=%s after=%s" % (before, after),
    )

    # C2 再退 70 退完
    need2, _ = expect_deduct(100, exp_c, 30, need1, 70)
    check(need2 == exp_c - need1, "C4 公式：退完应补扣剩余", "need2=%s remain=%s" % (need2, exp_c - need1))
    rc2 = client.refund_check(TENANT, MEMBER, oid_c, "100.00", "70.00")
    rd2 = rc2.get("data") or {}
    check(
        int(rd2.get("required_deduct_points") or -1) == need2,
        "C5 refunds/check 退70 需扣=%s" % need2,
        "got=%s" % rd2.get("required_deduct_points"),
    )
    before = bal()
    eid_c2 = "evt_rev2_" + oid_c
    r2 = client.payment_event(
        TENANT, COMM, MEMBER, eid_c2, oid_c, amount="70.00",
        event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_c,
    )
    if r2.get("code") != "SUCCESS":
        time.sleep(0.5)
        r2 = client.payment_event(
            TENANT, COMM, MEMBER, eid_c2, oid_c, amount="70.00",
            event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_c,
        )
    time.sleep(0.3)
    after = bal()
    d2 = r2.get("data") or {}
    check(
        r2.get("code") == "SUCCESS" and int(d2.get("points_granted") or 0) == need2,
        "C6 正式冲正70 API 扣分",
        "exp=%s got=%s code=%s msg=%s" % (
            need2, d2.get("points_granted"), r2.get("code"), r2.get("message")),
    )
    # 发奖前 before_c；发奖后 after_grant；两笔冲正后应 = before_c（净零）
    check(
        after == before_c,
        "C7 两笔冲正后余额回到发奖前",
        "before_c=%s after_grant=%s after_rev=%s (expect before_c)" % (before_c, after_grant, after),
    )

    # C3 超额退款应拒绝
    rc3 = client.refund_check(TENANT, MEMBER, oid_c, "100.00", "0.01")
    check(
        rc3.get("code") in ("REFUND_AMOUNT_EXCEEDED", "INVALID_ARGUMENT")
        or (rc3.get("data") or {}).get("refund_allowed") is False,
        "C8 已退完再退应超额/拒绝",
        "code=%s data=%s" % (rc3.get("code"), rc3.get("data")),
    )

    # ---------- D. floor 边界：3 元 30 分，三次各退 1 元 ----------
    oid_d = "ACC_REV_D_" + stamp()
    r = client.payment_event(TENANT, COMM, MEMBER, "evt_" + oid_d, oid_d, amount="3.00")
    check(r.get("code") == "SUCCESS" and int((r.get("data") or {}).get("points_granted") or 0) == 30,
          "D0 发奖 3元→30分", str((r.get("data") or {}).get("points_granted")))
    hist_amt = 0.0
    hist_pts = 0
    bal_before_series = bal()
    for i, part in enumerate((1.00, 1.00, 1.00), 1):
        need, cum = expect_deduct(3.00, 30, hist_amt, hist_pts, part)
        before = bal()
        eid = "evt_d%s_%s" % (i, oid_d)
        rr = client.payment_event(
            TENANT, COMM, MEMBER, eid, oid_d, amount=("%.2f" % part),
            event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_d,
        )
        after = bal()
        got = int((rr.get("data") or {}).get("points_granted") or -1)
        check(
            rr.get("code") == "SUCCESS" and got == need and after == before - need,
            "D%s 退%.2f 扣=%s" % (i, part, need),
            "got=%s delta=%s cum_amt=%s" % (got, None if after is None else after - before, cum),
        )
        hist_amt = cum
        hist_pts += need if got == need else 0
    check(
        bal() == bal_before_series - 30,
        "D4 三段退完净扣 30，回到发奖前序列起点-30",
        "start=%s now=%s" % (bal_before_series, bal()),
    )

    # ---------- E. 幂等：同 event_id 冲正不重复扣 ----------
    oid_e = "ACC_REV_E_" + stamp()
    client.payment_event(TENANT, COMM, MEMBER, "evt_" + oid_e, oid_e, amount="5.00")
    eid_e = "evt_rev_" + oid_e
    before = bal()
    r1 = client.payment_event(
        TENANT, COMM, MEMBER, eid_e, oid_e, amount="5.00",
        event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_e,
    )
    mid = bal()
    r2 = client.payment_event(
        TENANT, COMM, MEMBER, eid_e, oid_e, amount="5.00",
        event_type="PAYMENT_REVERSED", reversal_of_order_id=oid_e,
    )
    end = bal()
    check(
        r1.get("code") == "SUCCESS" and r2.get("code") == "SUCCESS" and mid == end == before - 50,
        "E 同 event_id 冲正幂等不重复扣",
        "before=%s mid=%s end=%s c1=%s c2=%s" % (before, mid, end, r1.get("code"), r2.get("code")),
    )

    # ---------- F. 金额不一致（check）----------
    oid_f = "ACC_REV_F_" + stamp()
    client.payment_event(TENANT, COMM, MEMBER, "evt_" + oid_f, oid_f, amount="8.00")
    rc = client.refund_check(TENANT, MEMBER, oid_f, "9.00", "1.00")  # original mismatch
    check(
        rc.get("code") in ("AMOUNT_MISMATCH", "INVALID_ARGUMENT", "ORIGINAL_AMOUNT_MISMATCH")
        or rc.get("http") in (400, 409, 422),
        "F refunds/check 原单金额不符应失败",
        "code=%s http=%s" % (rc.get("code"), rc.get("http")),
    )

    print("=" * 72)
    print("SUMMARY: %s PASS / %s FAIL / total %s" % (passed, failed, passed + failed))
    print("最终余额", bal(), "(起始 %s)" % b0)
    return 0 if failed == 0 else 1


if __name__ == "__main__":
    raise SystemExit(main())
