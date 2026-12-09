# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko
import re

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")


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
    local = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_index.js")
    sftp.get("/home/wwwroot/default/wap/static/js/index.1dd90290.js", str(local))
    sftp.close()
    ssh.close()

    s = local.read_text(encoding="utf-8", errors="ignore")
    i = s.find("pages-technician-order")
    print("first pos", i)
    print("snippet", s[i : i + 250] if i >= 0 else "NONE")
    for key in ("pages-technician-order", "pages-technician-index"):
        m = re.search(r'"%s":"([^"]+)"' % re.escape(key), s)
        print(key, "->", m.group(1) if m else None)


if __name__ == "__main__":
    main()