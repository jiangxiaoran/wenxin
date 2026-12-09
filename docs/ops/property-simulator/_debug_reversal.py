# -*- coding: utf-8 -*-
from __future__ import print_function
import os, sys, time, uuid
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from client import PropertyApiClient
import pymysql
import paramiko

BASE = "http://154.9.226.169:8088"
client = PropertyApiClient(BASE, "property_dev_client", "key_v1", "dev_only_secret_change_me", timeout=45)
oid = "DBG_REV_" + time.strftime("%H%M%S") + uuid.uuid4().hex[:4]
print("order", oid)
r = client.payment_event("tenant_001", "1001", "9001", "evt_" + oid, oid, amount="10.00")
print("grant", r.get("code"), r.get("data"), r.get("message"))
r2 = client.payment_event(
    "tenant_001", "1001", "9001", "evt_rev_" + oid, oid, amount="10.00",
    event_type="PAYMENT_REVERSED", reversal_of_order_id=oid,
)
print("rev http", r2.get("http"), "code", r2.get("code"), "msg", r2.get("message"))
print("data", r2.get("data"))
print("raw", (r2.get("raw") or "")[:1500])

# remote log
c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect("154.9.226.169", username="root", password=os.environ["OPS_SSH_PASS"],
          timeout=20, allow_agent=False, look_for_keys=False)
_, o, _ = c.exec_command(
    "tail -n 60 /home/wwwroot/mall-dev/shop/data/logs/db_error_2026-11-04.log; "
    "echo ----; tail -n 40 /home/wwwroot/mall-dev/shop/data/logs/default.log | tail -n 40",
    timeout=20,
)
print(o.read().decode("utf-8", "replace")[-3000:])
c.close()

db = pymysql.connect(host="127.0.0.1", port=3307, user="wfwx", password="z3hrNypL2spfFn7S@&",
                     database="wfwx", charset="utf8mb4")
cur = db.cursor()
cur.execute(
    "SELECT event_id,event_type,event_status,reward_status,points_granted,error_code,error_message,reason "
    "FROM shop_channel_point_event WHERE property_order_id=%s ORDER BY id",
    (oid,),
)
print("events", cur.fetchall())
db.close()
