# -*- coding: utf-8 -*-
"""设置物业跳转验签密钥 wy10001xzy，并打开强制验签。"""
from __future__ import print_function
import hashlib
import json
import os
import time
import urllib.parse
import urllib.request

import pymysql

SECRET = "wy10001xzy"
CHANNEL_ID = 1001
CHANNEL_CODE = "10001"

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
    "UPDATE shop_external_channel SET channel_secret=%s, update_time=NOW() "
    "WHERE channel_id=%s OR channel_code=%s",
    (SECRET, CHANNEL_ID, CHANNEL_CODE),
)
c.commit()
cur.execute(
    "SELECT channel_id, channel_code, channel_name, channel_secret "
    "FROM shop_external_channel WHERE channel_id=%s",
    (CHANNEL_ID,),
)
print("channel", cur.fetchone())
c.close()

# bind_outbound.json
path = r"q:\work\wenxin\code\shop\modules\property\config\bind_outbound.json"
with open(path, "r", encoding="utf-8") as f:
    cfg = json.load(f)
cfg["silent_jump_require_sign"] = True
cfg["silent_jump_sign_secret"] = SECRET
cfg["silent_jump_sign_skew_sec"] = 600
cfg["comment"] = (
    "联调：跳转强制验签 secret=wy10001xzy；出站 profile=541477594512961536"
)
with open(path, "w", encoding="utf-8") as f:
    json.dump(cfg, f, ensure_ascii=False, indent=2)
    f.write("\n")
print("wrote", path)

e2e = r"q:\work\wenxin\code\shop\modules\property\config\bind_outbound.e2e.json"
with open(e2e, "r", encoding="utf-8") as f:
    e = json.load(f)
e["silent_jump_require_sign"] = True
e["silent_jump_sign_secret"] = SECRET
with open(e2e, "w", encoding="utf-8") as f:
    json.dump(e, f, ensure_ascii=False, indent=2)
    f.write("\n")


def build_sign(params, secret):
    keys = sorted(
        k
        for k in ("channel_code", "channel_id", "comm_id", "mobile", "timestamp")
        if params.get(k) not in (None, "")
    )
    plain = "&".join("%s=%s" % (k, str(params[k]).strip()) for k in keys) + secret
    return hashlib.md5(plain.encode("utf-8")).hexdigest(), plain


def silent_jump(params):
    qs = urllib.parse.urlencode(params)
    url = "http://154.9.226.169:8088/index.php?ctl=Property_Entry&met=silentJump&typ=json&" + qs
    try:
        with urllib.request.urlopen(url, timeout=45) as r:
            return r.status, r.read().decode("utf-8", "replace"), url
    except Exception as e:
        raw = e.read().decode("utf-8", "replace") if hasattr(e, "read") else str(e)
        return getattr(e, "code", 0), raw, url


# deploy bind_outbound to mall-dev
try:
    import paramiko

    cli = paramiko.SSHClient()
    cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    cli.connect(
        "154.9.226.169",
        username="root",
        password=os.environ.get("OPS_SSH_PASS", "MeR93Q54"),
        timeout=30,
        allow_agent=False,
        look_for_keys=False,
    )
    remote = "/home/wwwroot/mall-dev/shop/modules/property/config/bind_outbound.json"
    sftp = cli.open_sftp()
    sftp.put(path, remote)
    sftp.close()
    print("deployed", remote)
    cli.close()
except Exception as e:
    print("deploy fail", e)

ts = str(int(time.time()))
base = {
    "channel_code": CHANNEL_CODE,
    "mobile": "15233115568",
    "timestamp": ts,
}
sig, plain = build_sign(base, SECRET)
print("plain", plain)
print("sign", sig)

# 1) 无签应失败（已强制）
st, raw, url = silent_jump({"channel_code": CHANNEL_CODE, "mobile": "15233115568"})
print("unsigned HTTP", st, raw[:300])

# 2) 错签应失败
st2, raw2, _ = silent_jump(dict(base, sign="0" * 32))
print("badsig HTTP", st2, raw2[:300])

# 3) 正确签应通过验签（bind 结果另论）
st3, raw3, url3 = silent_jump(dict(base, sign=sig))
print("goodsig URL", url3)
print("goodsig HTTP", st3, raw3[:500])
