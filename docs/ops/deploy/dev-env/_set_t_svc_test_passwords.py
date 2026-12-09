# -*- coding: utf-8 -*-
"""测站 T：为上门服务验收账号写入可登录密码（仅 wfwx.account_user_base）。"""
from __future__ import print_function
import hashlib
import random
import string
import urllib.parse
import urllib.request
import json
from pathlib import Path

import paramiko

ROOT = Path(__file__).resolve().parents[4]
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"

# 测站验收专用（勿用于生产）
ACCOUNTS = (
    ("18881486058", "svcTech123456", 10707),
    ("17710605996", "svcUser123456", 10708),
)


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def hash_password(salt, plain):
    inner = hashlib.md5(plain.encode("utf-8")).hexdigest()
    return hashlib.md5((salt + inner).encode("utf-8")).hexdigest()


def new_salt():
    return "%x" % random.randint(0, 0xFFFFFFFF)


def run_mysql(ssh, sec, sql):
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    cmd = 'mysql -u%s -p\'%s\' %s -N -e "%s"' % (
        sec["TEST_SERVER_MYSQL_USER"],
        esc,
        sec["TEST_SERVER_MYSQL_DB"],
        sql.replace('"', '\\"'),
    )
    _, stdout, stderr = ssh.exec_command(cmd, timeout=60)
    out = stdout.read().decode("utf-8", "ignore").strip()
    err = stderr.read().decode("utf-8", "ignore")
    if err.strip() and "Warning" not in err:
        print("[stderr]", err[-500:])
    return out


def try_login(account, password):
    url = "http://60.205.148.114/account.php?ctl=Login&met=doLogin&typ=json"
    data = urllib.parse.urlencode(
        {"user_account": account, "user_password": password}
    ).encode()
    req = urllib.request.Request(url, data=data, method="POST")
    req.add_header("Content-Type", "application/x-www-form-urlencoded")
    with urllib.request.urlopen(req, timeout=20) as r:
        return json.loads(r.read().decode("utf-8"))


def main():
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )

    for account, plain, uid in ACCOUNTS:
        row = run_mysql(
            ssh,
            sec,
            "SELECT IFNULL(user_salt,''),IFNULL(user_password,'') FROM account_user_base WHERE user_id=%d"
            % uid,
        )
        parts = row.split("\t") if row else []
        salt = parts[0] if parts else ""
        if not salt:
            salt = new_salt()
        hpw = hash_password(salt, plain)
        # 勿改 user_key（否则 perm 加密失败会导致 doLogin 空返回）
        sql = (
            "UPDATE account_user_base SET user_salt='%s', user_password='%s' "
            "WHERE user_id=%d"
            % (salt, hpw, uid)
        )
        run_mysql(ssh, sec, sql)
        print("SET password", account, "user_id", uid, "salt", salt[:8] + "...")

    ssh.close()

    for account, plain, _ in ACCOUNTS:
        try:
            j = try_login(account, plain)
            ok = j.get("status") == 200
            print(
                "LOGIN",
                account,
                "OK" if ok else "FAIL",
                j.get("msg") or "",
                "user_id",
                (j.get("data") or {}).get("user_id"),
            )
        except Exception as e:
            print("LOGIN", account, "ERR", e)

    # shop 仍作备用客户
    try:
        j = try_login("shop", "123456")
        print("LOGIN shop", "OK" if j.get("status") == 200 else "FAIL")
    except Exception as e:
        print("LOGIN shop ERR", e)


if __name__ == "__main__":
    main()