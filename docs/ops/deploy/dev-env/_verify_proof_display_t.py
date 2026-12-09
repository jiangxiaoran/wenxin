# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko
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
    cmds = [
        "grep -n \"str_replace\" /home/wwwroot/default/shop/controllers/Service/TechCtl.php | head -8",
        "grep -n \"image.php?path=\" /home/wwwroot/default/shop/controllers/Service/TechCtl.php | head -8",
        "grep -R --include='*.js' -l 'image.php?path=' /home/wwwroot/default/wap 2>/dev/null | head -8",
        "ls /home/wwwroot/default/wap/assets 2>/dev/null | head -20",
    ]
    for c in cmds:
        print(">>", c)
        _, o, e = ssh.exec_command(c, timeout=60)
        print(o.read().decode("utf-8", "ignore")[:1500])
        err = e.read().decode("utf-8", "ignore")
        if err.strip():
            print("[err]", err[:300])

    php = (
        "<?php\n"
        "$m=new mysqli('127.0.0.1','%s','%s','%s');\n"
        "$m->set_charset('utf8mb4');\n"
        "$r=$m->query('SELECT id,order_id,proof_images FROM svc_fulfillment WHERE id IN (5,6)');\n"
        "while($row=$r->fetch_assoc()){echo $row['id'],'|',$row['order_id'],'|',$row['proof_images'],\"\\n\";}\n"
    ) % (
        sec["TEST_SERVER_MYSQL_USER"],
        sec["TEST_SERVER_MYSQL_PASS"].replace("\\", "\\\\").replace("'", "\\'"),
        sec["TEST_SERVER_MYSQL_DB"],
    )
    remote = "/tmp/_verify_proof.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()
    _, o, e = ssh.exec_command("/usr/bin/php56 %s" % remote, timeout=20)
    print("DB rows:\n", o.read().decode())
    print(e.read().decode())

    urls = [
        "http://60.205.148.114/image.php?path=shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png",
        "http://60.205.148.114/image.php/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png",
        "http://60.205.148.114/shop/data/upload/media/user/10709/service/proof/20261204/1796384902992377.png",
    ]
    for u in urls:
        r = requests.get(u, timeout=20)
        ct = r.headers.get("content-type", "")
        print("GET", r.status_code, ct, len(r.content), u[:90], "head=", repr(r.content[:16]))

    ssh.exec_command("rm -f /tmp/_verify_proof.php")
    ssh.close()


if __name__ == "__main__":
    main()