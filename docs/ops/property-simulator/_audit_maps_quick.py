# -*- coding: utf-8 -*-
import pymysql

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
cur.execute(
    "SELECT channel_id,property_tenant_id,property_community_id,mall_community_id,"
    "mapping_status,property_status FROM shop_property_community_map "
    "WHERE channel_id IN (1,1001) ORDER BY id DESC LIMIT 30"
)
print("community_maps:")
for r in cur.fetchall():
    print(" ", r)

cur.execute("SHOW TABLES LIKE 'shop_property_member%'")
print("tables", cur.fetchall())
cur.execute("SHOW TABLES LIKE '%point%rule%'")
print("rule_tables", cur.fetchall())
cur.execute("SHOW TABLES LIKE 'shop_channel%'")
print("channel_tables", [x[0] for x in cur.fetchall()])

for t in (
    "shop_property_member_community",
    "shop_channel_member_community",
    "shop_property_community_member",
):
    try:
        cur.execute(
            "SELECT * FROM %s WHERE property_member_id=%%s LIMIT 5" % t,
            ("983526026253103104",),
        )
        print(t, cur.fetchall())
    except Exception as e:
        print(t, "skip", e)

# bind used display_name comm:566...
cur.execute(
    "SELECT id,channel_id,property_tenant_id,property_member_id,mall_user_id,"
    "link_status,display_name FROM shop_channel_user_map WHERE mall_user_id IN (10715,10709)"
)
print("linked users", cur.fetchall())
c.close()
