# -*- coding: utf-8 -*-
"""准备本机联调：渠道 1001 + tenant_001 + 小区 1001 + 业主手机号用户。"""
from __future__ import print_function

import json
import pymysql

CFG = dict(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)

TENANT = "tenant_001"
CHANNEL_ID = 1001  # 实库渠道（code=10001）
COMM_PROP = "1001"
OWNER_MOBILES = ("13800000001", "13800000002")
OUT = r"q:\work\wenxin\code\docs\ops\property-simulator\_bind_e2e_local_users.json"


def main():
    c = pymysql.connect(**CFG)
    cur = c.cursor()

    cur.execute(
        "SELECT channel_id,channel_code,channel_name,is_delete FROM shop_external_channel WHERE channel_id=%s",
        (CHANNEL_ID,),
    )
    ch = cur.fetchone()
    print("channel", ch)
    if not ch or int(ch[3] or 0) != 0:
        raise SystemExit("channel 1001 missing/deleted")

    # 保证 channel 1001 上有 tenant_001 的 ACTIVE client（ORDER BY id ASC 优先）
    cur.execute(
        "SELECT id,client_id,property_tenant_id,status FROM shop_property_api_client"
        " WHERE channel_id=%s ORDER BY id ASC",
        (CHANNEL_ID,),
    )
    clients = cur.fetchall()
    print("clients_before", clients)
    has_tenant = any(r[2] == TENANT and r[3] == "ACTIVE" for r in clients)
    if not has_tenant:
        cur.execute(
            "INSERT INTO shop_property_api_client"
            "(client_id,key_id,channel_id,property_tenant_id,secret,status,allowed_ips,created_at,updated_at)"
            " VALUES (%s,%s,%s,%s,%s,'ACTIVE',NULL,NOW(),NOW())",
            ("property_dev_client_ch1001", "key_v1", CHANNEL_ID, TENANT, "dev_only_secret_change_me"),
        )
        c.commit()
    # 让 tenant_001 成为 ORDER BY id ASC 的第一条 ACTIVE：把其它 ACTIVE 暂保持，
    # resolveTenant 取 id 最小；确保 id 最小那条是 tenant_001
    cur.execute(
        "SELECT id,property_tenant_id FROM shop_property_api_client"
        " WHERE channel_id=%s AND status='ACTIVE' ORDER BY id ASC LIMIT 1",
        (CHANNEL_ID,),
    )
    first = cur.fetchone()
    print("resolveTenant_will_be", first)
    if first and first[1] != TENANT:
        cur.execute(
            "UPDATE shop_property_api_client SET property_tenant_id=%s,updated_at=NOW() WHERE id=%s",
            (TENANT, first[0]),
        )
        c.commit()
        print("patched first client tenant ->", TENANT)

    # 小区映射 1001
    cur.execute(
        "SELECT id FROM shop_property_community_map WHERE channel_id=%s AND property_tenant_id=%s"
        " AND property_community_id=%s",
        (CHANNEL_ID, TENANT, COMM_PROP),
    )
    if cur.fetchone():
        cur.execute(
            "UPDATE shop_property_community_map SET community_name=%s,mall_community_id=1,"
            "mapping_status='MAPPED',property_status='ACTIVE',updated_at=NOW()"
            " WHERE channel_id=%s AND property_tenant_id=%s AND property_community_id=%s",
            ("对方联调小区1001", CHANNEL_ID, TENANT, COMM_PROP),
        )
    else:
        cur.execute(
            "INSERT INTO shop_property_community_map"
            "(channel_id,property_tenant_id,property_community_id,community_name,mall_community_id,"
            "mapping_status,property_status,created_at,updated_at) VALUES (%s,%s,%s,%s,1,'MAPPED','ACTIVE',NOW(),NOW())",
            (CHANNEL_ID, TENANT, COMM_PROP, "对方联调小区1001"),
        )
    c.commit()
    cur.execute(
        "SELECT property_community_id,mall_community_id,mapping_status FROM shop_property_community_map"
        " WHERE channel_id=%s AND property_tenant_id=%s",
        (CHANNEL_ID, TENANT),
    )
    print("community_map", cur.fetchall())

    cur.execute("SHOW COLUMNS FROM account_user_base")
    base_cols = [r[0] for r in cur.fetchall()]
    cur.execute("SHOW COLUMNS FROM account_user_info")
    info_cols = [r[0] for r in cur.fetchall()]
    print("base_cols", base_cols)
    print("info_cols", info_cols)

    user_ids = {}
    for mobile in OWNER_MOBILES:
        cur.execute(
            "SELECT user_id,user_mobile FROM account_user_info WHERE user_mobile=%s LIMIT 1",
            (mobile,),
        )
        row = cur.fetchone()
        if row:
            user_ids[mobile] = int(row[0])
            print("exists", mobile, row[0])
            continue
        # 最小可用插入
        account = "e2e_" + mobile
        try:
            token = "e2e_tok_" + mobile
            cur.execute(
                "INSERT INTO account_user_base (user_account,user_password,user_token,user_state)"
                " VALUES (%s,%s,%s,0)",
                (account, "", token),
            )
            uid = int(cur.lastrowid)
            fields = ["user_id", "user_mobile"]
            vals = [uid, mobile]
            if "user_nickname" in info_cols:
                fields.append("user_nickname")
                vals.append("e2e_" + mobile[-4:])
            sql = "INSERT INTO account_user_info (%s) VALUES (%s)" % (
                ",".join(fields),
                ",".join(["%s"] * len(fields)),
            )
            cur.execute(sql, vals)
            c.commit()
            user_ids[mobile] = uid
            print("inserted", mobile, uid)
        except Exception as e:
            c.rollback()
            print("insert_fail", mobile, e)

    payload = {
        "tenant": TENANT,
        "channel_id": CHANNEL_ID,
        "channel_code": ch[1],
        "comm_id": 1001,
        "users": user_ids,
    }
    with open(OUT, "w", encoding="utf-8") as f:
        json.dump(payload, f, ensure_ascii=False, indent=2)
    print("wrote", OUT, payload)
    c.close()
    return 0 if len(user_ids) == 2 else 1


if __name__ == "__main__":
    raise SystemExit(main())
