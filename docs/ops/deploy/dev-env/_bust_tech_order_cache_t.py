# -*- coding: utf-8
"""测站：技师 order 分包换新文件名并改 index 引用，避免浏览器缓存坏包。"""
from pathlib import Path
import paramiko
import time

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
INDEX = "/home/wwwroot/default/wap/static/js/index.1dd90290.js"
OLD = "e8f871bd"
NEW = "f4c20261204"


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
    src = "/home/wwwroot/default/wap/static/js/pages-technician-order.%s.js" % OLD
    dst = "/home/wwwroot/default/wap/static/js/pages-technician-order.%s.js" % NEW
    ts = time.strftime("%Y%m%d%H%M%S")
    cmd = (
        "test -f %(src)s && cp -a %(src)s %(dst)s && "
        "cp -a %(INDEX)s %(INDEX)s.bak_%(ts)s && "
        "python -c \"import io; p='%(INDEX)s'; "
        "s=io.open(p,encoding='utf-8').read(); oc=s.count('%(OLD)s'); "
        "s2=s.replace('%(OLD)s','%(NEW)s'); io.open(p,'w',encoding='utf-8').write(s2); "
        "print('replaced',oc,'->',s2.count('%(NEW)s'))\" && "
        "grep -c %(NEW)s %(INDEX)s && wc -c %(dst)s"
    ) % {"src": src, "dst": dst, "INDEX": INDEX, "ts": ts, "OLD": OLD, "NEW": NEW}
    _, o, e = ssh.exec_command(cmd, timeout=40)
    print(o.read().decode())
    err = e.read().decode()
    if err.strip():
        print("[stderr]", err[:500])
    ssh.close()
    print("==== ORDER CHUNK CACHE BUSTED %s ====" % NEW)


if __name__ == "__main__":
    main()