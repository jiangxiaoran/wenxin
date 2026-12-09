# -*- coding: utf-8 -*-
"""mall-dev：开户 + 带签 silentJump（mobile + comm_id）绑定 15033116635。"""
from __future__ import print_function

import hashlib
import json
import time
import urllib.parse
import urllib.request

import pymysql

MOBILE = "15033116635"
COMM_ID = "566763709304881"
# 历史联调成功映射里出现过的完整小区 id（用户给的少 3 位时回退试）
COMM_ID_ALT = "566763709304881152"
SECRET = "wy10001xzy"
CHANNEL_CODE = "10001"
CHANNEL_ID = 1001
LEVEL_ID = 2
BASE = "http://154.9.226.169:8088"


def db():
    return pymysql.connect(
        host="127.0.0.1",
        port=3307,
        user="wfwx",
        password="z3hrNypL2spfFn7S@&",
        database="wfwx",
        charset="utf8mb4",
        cursorclass=pymysql.cursors.DictCursor,
    )


def prep_user():
    c = db()
    cur = c.cursor()
    cur.execute("SELECT MAX(user_id) AS m FROM account_user_base")
    max_uid = int((cur.fetchone() or {}).get("m") or 0)
    cur.execute(
        "SELECT user_id FROM account_user_base WHERE user_account=%s", (MOBILE,)
    )
    row = cur.fetchone()
    if row:
        uid = int(row["user_id"])
        cur.execute(
            "UPDATE account_user_base SET user_state=1, channel_id=%s, user_level_id=%s, "
            "user_password='', user_account=%s WHERE user_id=%s",
            (CHANNEL_ID, LEVEL_ID, MOBILE, uid),
        )
        cur.execute(
            "UPDATE account_user_info SET user_mobile=%s, user_level_id=%s WHERE user_id=%s",
            (MOBILE, LEVEL_ID, uid),
        )
        print("updated existing uid", uid)
    else:
        uid = max(max_uid + 1, 20000)
        cur.execute(
            "INSERT INTO account_user_base "
            "(user_id,user_account,user_password,user_token,user_key,user_salt,user_state,"
            "channel_id,user_level_id) "
            "VALUES (%s,%s,'',%s,%s,%s,1,%s,%s)",
            (
                uid,
                MOBILE,
                "e2e_tok_" + MOBILE,
                "e2e_key_" + MOBILE,
                "salt" + MOBILE[-4:],
                CHANNEL_ID,
                LEVEL_ID,
            ),
        )
        cur.execute(
            "INSERT INTO account_user_info (user_id,user_mobile,user_level_id) VALUES (%s,%s,%s)",
            (uid, MOBILE, LEVEL_ID),
        )
        print("inserted uid", uid)

    cur.execute(
        "SELECT bind_id FROM account_user_bind_connect WHERE bind_id=%s", (MOBILE,)
    )
    if not cur.fetchone():
        cur.execute(
            "INSERT INTO account_user_bind_connect "
            "(bind_id,bind_type,user_id,bind_time,bind_nickname,bind_icon,bind_gender,"
            "bind_vip,bind_level,bind_client_id,bind_country,bind_province,bind_city,"
            "bind_county,bind_openid,bind_unionid,bind_access_token,bind_expires_in,"
            "bind_refresh_token,bind_token_ttl,bind_active) "
            "VALUES (%s,1,%s,NOW(),'','',1,0,0,'','','','','',%s,'','',0,'',0,1)",
            (MOBILE, uid, MOBILE),
        )
        print("mobile bind_connect inserted")

    for t in ("account_number_seq", "shop_number_seq"):
        try:
            cur.execute(
                "INSERT INTO %s (prefix,number) VALUES ('user_id', %%s) "
                "ON DUPLICATE KEY UPDATE number=GREATEST(number, %%s)" % t,
                (uid + 100, uid + 100),
            )
        except Exception as e:
            print(t, e)

    c.commit()
    cur.execute(
        "SELECT user_id,user_account,user_state,channel_id,user_level_id "
        "FROM account_user_base WHERE user_id=%s",
        (uid,),
    )
    print("base", cur.fetchone())
    c.close()
    return uid


def build_sign(params, secret):
    keys = sorted(
        k
        for k, v in params.items()
        if v is not None and str(v) != "" and k != "sign"
    )
    plain = "&".join("%s=%s" % (k, str(params[k]).strip()) for k in keys) + secret
    return hashlib.md5(plain.encode("utf-8")).hexdigest(), plain


def silent_jump(comm_id):
    ts = str(int(time.time()))
    sign_params = {
        "channel_code": CHANNEL_CODE,
        "mobile": MOBILE,
        "timestamp": ts,
        "comm_id": str(comm_id),
    }
    sig, plain = build_sign(sign_params, SECRET)
    q = {
        "ctl": "Property_Entry",
        "met": "silentJump",
        "typ": "json",
        "channel_code": CHANNEL_CODE,
        "mobile": MOBILE,
        "comm_id": str(comm_id),
        "timestamp": ts,
        "sign": sig,
    }
    url = BASE + "/index.php?" + urllib.parse.urlencode(q)
    print("plain", plain)
    print("URL", url)
    try:
        with urllib.request.urlopen(url, timeout=60) as r:
            raw = r.read().decode("utf-8", "replace")
            code = r.status
    except Exception as e:
        raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
        code = getattr(e, "code", 0)
    print("HTTP", code)
    print(raw[:4000])
    try:
        return code, json.loads(raw)
    except Exception:
        return code, None


def show_map(uid):
    c = db()
    cur = c.cursor()
    cur.execute(
        "SELECT id,channel_id,property_tenant_id,property_member_id,mall_user_id,"
        "link_status,mobile_mask,display_name,conflict_note,linked_at "
        "FROM shop_channel_user_map WHERE mall_user_id=%s OR mobile_mask LIKE %s "
        "ORDER BY id DESC LIMIT 10",
        (uid, "%" + MOBILE[-4:] + "%"),
    )
    rows = cur.fetchall()
    print("maps", rows)
    c.close()
    return rows


def main():
    uid = prep_user()
    code, j = silent_jump(COMM_ID)
    data = (j or {}).get("data") if isinstance(j, dict) else None
    bind = (data or {}).get("bind") if isinstance(data, dict) else None
    status = (bind or {}).get("status") if isinstance(bind, dict) else None
    print("bind_status", status, "msg", (j or {}).get("msg"))

    if status != "SUCCESS":
        print("retry with COMM_ID_ALT", COMM_ID_ALT)
        code, j = silent_jump(COMM_ID_ALT)
        data = (j or {}).get("data") if isinstance(j, dict) else None
        bind = (data or {}).get("bind") if isinstance(data, dict) else None
        status = (bind or {}).get("status") if isinstance(bind, dict) else None
        print("bind_status", status, "msg", (j or {}).get("msg"))

    maps = show_map(uid)
    ok = status == "SUCCESS" or any(
        str(m.get("link_status")) == "LINKED" for m in (maps or [])
    )
    print("RESULT:", "PASS" if ok else "FAIL", "uid=", uid)
    return 0 if ok else 1


if __name__ == "__main__":
    raise SystemExit(main())
