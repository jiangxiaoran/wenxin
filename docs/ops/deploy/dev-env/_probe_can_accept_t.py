# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko
import re
import requests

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
    remote = "/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js"
    sftp = ssh.open_sftp()
    local = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_order_js.js")
    sftp.get(remote, str(local))
    # also get index html to see which chunk is active
    with sftp.file("/home/wwwroot/default/wap/index.html") as f:
        html = f.read().decode("utf-8", "ignore")
    sftp.close()
    s = local.read_text(encoding="utf-8", errors="ignore")
    for key in ["canAccept", "确认接单", "NOT_STARTED", "techAccepted", "hasBarActions", "WAITING_ARRIVAL"]:
        print(key, s.count(key))
    i = s.find("canAccept:")
    print("snippet canAccept:", s[i : i + 280])
    i2 = s.find("hasBarActions:")
    print("snippet hasBar:", s[i2 : i2 + 200])
    # which index referenced
    refs = re.findall(r"pages-technician-(?:order|index)[^\"]+", html)
    print("html refs", refs[:20])
    # check app-config or pages.json in wap
    _, o, _ = ssh.exec_command(
        "grep -R --include='*.js' -l 'pages-technician-order' /home/wwwroot/default/wap/static/js/index.*.js /home/wwwroot/default/wap/static/js/chunk*.js 2>/dev/null | head -5; "
        "ls /home/wwwroot/default/wap/static/js/index.*.js 2>/dev/null | head -5; "
        "grep -o 'pages-technician-order[^\"]*' /home/wwwroot/default/wap/static/js/*.js 2>/dev/null | head -20",
        timeout=60,
    )
    print(o.read().decode()[:2500])
    ssh.close()

    # API smoke without auth should fail; with fake still useful to see route
    r = requests.get(
        "http://60.205.148.114/index.php",
        params={"ctl": "Service_Tech", "met": "detail", "typ": "json", "order_id": 11},
        timeout=15,
    )
    print("detail noauth", r.status_code, r.text[:300])


if __name__ == "__main__":
    main()