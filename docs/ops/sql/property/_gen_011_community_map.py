# -*- coding: utf-8 -*-
"""Generate 011_prod_community_map_from_projects.sql from projectsnew.json."""
from __future__ import print_function
import csv
import json
import re
from datetime import datetime

SRC = r"C:\Users\zxr\Documents\xwechat_files\wxid_5980759806911_9f3f\msg\file\2026-11\projectsnew.json"
OUT_SQL = r"q:\work\wenxin\code\docs\ops\sql\property\011_prod_community_map_from_projects.sql"
OUT_CSV = r"q:\work\wenxin\code\docs\ops\sql\property\projects.fixed.csv"

CH_ID = 1003
TENANT = "541477594512961536"
MALL_COMM = 1


def esc_sql(s):
    return s.replace("\\", "\\\\").replace("'", "''")


def main():
    with open(SRC, "r", encoding="utf-8-sig") as f:
        data = json.load(f)
    items = None
    for v in data.values():
        if isinstance(v, list):
            items = v
            break
    if not items:
        raise SystemExit("no list in json")

    rows = []
    for it in items:
        cid = str(it["id"])
        name = str(it["Name"]).strip()
        if not re.fullmatch(r"\d{15,20}", cid):
            raise SystemExit("bad id %s %s" % (cid, name))
        rows.append((cid, name))

    sx = [r for r in rows if r[1] == "水榭花都"]
    if not sx or sx[0][0] != "543049067815972864":
        raise SystemExit("水榭花都 id check failed: %s" % (sx,))

    lines = [
        "-- =============================================================================",
        "-- 生产小区映射：物业 projects → shop_property_community_map",
        "-- 来源：projectsnew.json（2026-11，已校验水榭花都=543049067815972864）",
        "-- 库：wfwx | channel_id=%s | tenant=%s | mall_community_id=%s MAPPED"
        % (CH_ID, TENANT, MALL_COMM),
        "-- 条数：%s | 幂等 ON DUPLICATE KEY UPDATE" % len(rows),
        "-- 生成：%s" % datetime.now().isoformat(timespec="seconds"),
        "-- =============================================================================",
        "SET NAMES utf8mb4;",
        "SELECT DATABASE(); -- 必须 wfwx",
        "",
        "SET @ch_id := %s;" % CH_ID,
        "SET @tenant_id := '%s';" % TENANT,
        "SET @mall_comm_id := %s;" % MALL_COMM,
        "",
    ]
    for cid, name in rows:
        lines.append(
            "INSERT INTO shop_property_community_map "
            "(channel_id,property_tenant_id,property_community_id,community_name,"
            "mall_community_id,mapping_status,property_status,created_at,updated_at) VALUES "
            "(@ch_id,@tenant_id,'%s','%s',@mall_comm_id,'MAPPED','ACTIVE',NOW(),NOW()) "
            "ON DUPLICATE KEY UPDATE "
            "community_name=VALUES(community_name),"
            "mall_community_id=VALUES(mall_community_id),"
            "mapping_status='MAPPED',property_status='ACTIVE',updated_at=NOW();"
            % (cid, esc_sql(name))
        )

    lines.extend(
        [
            "",
            "-- 核对",
            "SELECT COUNT(*) AS mapped_cnt FROM shop_property_community_map "
            "WHERE channel_id=@ch_id AND property_tenant_id=@tenant_id AND mapping_status='MAPPED';",
            "SELECT property_community_id, community_name, mall_community_id, mapping_status "
            "FROM shop_property_community_map "
            "WHERE channel_id=@ch_id AND property_tenant_id=@tenant_id "
            "AND community_name='水榭花都';",
            "SELECT property_community_id, community_name FROM shop_property_community_map "
            "WHERE channel_id=@ch_id AND property_tenant_id=@tenant_id "
            "ORDER BY community_name;",
        ]
    )

    with open(OUT_SQL, "w", encoding="utf-8", newline="\n") as f:
        f.write("\n".join(lines) + "\n")

    with open(OUT_CSV, "w", encoding="utf-8-sig", newline="") as f:
        w = csv.writer(f)
        w.writerow(["Id", "Name"])
        for cid, name in rows:
            w.writerow([cid, name])

    print("OK count=%s" % len(rows))
    print("SQL=%s" % OUT_SQL)
    print("CSV=%s" % OUT_CSV)


if __name__ == "__main__":
    main()
