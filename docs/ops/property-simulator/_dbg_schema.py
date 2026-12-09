# -*- coding: utf-8 -*-
import pymysql
c = pymysql.connect(host="127.0.0.1", port=3307, user="wfwx", password="z3hrNypL2spfFn7S@&", database="wfwx", charset="utf8mb4")
cur = c.cursor()
cur.execute("SHOW COLUMNS FROM shop_channel_point_event")
cols = [r[0] for r in cur.fetchall()]
print("event_cols", cols)
cur.execute("SELECT points_type_id, points_type_name FROM pay_points_type WHERE points_type_id IN (5,16) OR points_type_name LIKE %s LIMIT 20", ("%物业%",))
print("types", cur.fetchall())
cur.execute("SHOW COLUMNS FROM shop_user_points_history")
print("hist", [r[0] for r in cur.fetchall()])
# recent grant for 9001
cur.execute(
    "SELECT id,event_id,event_type,reward_status,points_granted,channel_id,property_order_id "
    "FROM shop_channel_point_event WHERE property_member_id='9001' ORDER BY id DESC LIMIT 5"
)
print("recent", cur.fetchall())
c.close()
