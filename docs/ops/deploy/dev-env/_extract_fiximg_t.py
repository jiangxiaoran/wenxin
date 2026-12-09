# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko
import re

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js"


def load():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            d[k.strip()] = v.strip()
    return d


def main():
    sec = load()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    sftp = ssh.open_sftp()
    local = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_tech_order.js")
    sftp.get(REMOTE, str(local))
    sftp.close()
    ssh.close()
    s = local.read_text(encoding="utf-8", errors="ignore")
    # find fixImgUrl method body
    i = s.find("fixImgUrl")
    print("first fixImgUrl at", i)
    print(s[i : i + 600])
    print("---")
    print("has ?path=", "image.php?path=" in s)
    print("has PATH rewrite", bool(re.search(r"image\.php\?path=", s)))
    print("has replace PATH", "image.php/" in s)


if __name__ == "__main__":
    main()