# -*- coding: utf-8 -*-
"""收尾：channel 属性、config.local、silentJump 结果摘要。"""
from __future__ import print_function
import json
import urllib.parse
import urllib.request
import pymysql

MOBILE = "15233115568"
UID = 10715

c = pymysql.connect(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
)
cur = c.cursor()
# mirror 138: channel_id=1001, user_level_id=2, runner
cur.execute(
    "UPDATE account_user_base SET channel_id=1001,user_level_id=2,"
    "user_runner=1001,user_runner_state=1001,user_state=1 WHERE user_id=%s",
    (UID,),
)
c.commit()
cur.execute(
    "SELECT user_id,user_account,user_state,channel_id,user_level_id "
    "FROM account_user_base WHERE user_id=%s",
    (UID,),
)
print("base", cur.fetchall())
c.close()

cfg_path = r"q:\work\wenxin\code\docs\ops\property-simulator\config.local.json"
with open(cfg_path, "r", encoding="utf-8") as f:
    cfg = json.load(f)
cfg["member_joint_mobile"] = MOBILE
cfg["member_joint_user_id"] = UID
cfg["member_joint_comm_id"] = "1001"
cfg["member_joint_channel_code"] = "10001"
with open(cfg_path, "w", encoding="utf-8") as f:
    json.dump(cfg, f, ensure_ascii=False, indent=2)
    f.write("\n")
print("config.local updated")

qs = urllib.parse.urlencode({
    "ctl": "Property_Entry",
    "met": "silentJump",
    "typ": "json",
    "channel_code": "10001",
    "mobile": MOBILE,
    "comm_id": "1001",
})
url = "http://154.9.226.169:8088/index.php?" + qs
with urllib.request.urlopen(url, timeout=45) as r:
    raw = r.read().decode("utf-8", "replace")
j = json.loads(raw)
data = j.get("data") or {}
user = data.get("user") or {}
bind = data.get("bind") or {}
print("silentJump status", j.get("status"), "msg", j.get("msg"))
print("user_id", user.get("user_id"), "channel_id", user.get("channel_id"))
print("bind", {k: bind.get(k) for k in ("status", "code", "msg")})
print("URL", url)
