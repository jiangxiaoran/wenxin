# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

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
    php = """<?php
$m=new mysqli('127.0.0.1','%s','%s','%s');
$m->set_charset('utf8mb4');
$r=$m->query('SELECT id,order_no,order_status,fulfillment_status,technician_id,pay_status FROM svc_order ORDER BY id DESC LIMIT 15');
while($row=$r->fetch_assoc()){echo implode('|', $row),"\\n";}
echo "---FUL---\\n";
$r=$m->query('SELECT id,order_id,technician_id,status FROM svc_fulfillment ORDER BY id DESC LIMIT 15');
while($row=$r->fetch_assoc()){echo implode('|', $row),"\\n";}
echo "---LOG---\\n";
$r=$m->query('SELECT id,order_id,technician_id,action FROM svc_dispatch_log ORDER BY id DESC LIMIT 25');
while($row=$r->fetch_assoc()){echo implode('|', $row),"\\n";}
""" % (
        sec["TEST_SERVER_MYSQL_USER"],
        sec["TEST_SERVER_MYSQL_PASS"].replace("\\", "\\\\").replace("'", "\\'"),
        sec["TEST_SERVER_MYSQL_DB"],
    )
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    sftp = ssh.open_sftp()
    with sftp.file("/tmp/_ord_chk.php", "w") as f:
        f.write(php)
    sftp.close()
    _, o, e = ssh.exec_command("/usr/bin/php56 /tmp/_ord_chk.php", timeout=20)
    print(o.read().decode())
    print(e.read().decode())
    cmds = [
        "python -c \"import re;s=open('/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js').read();m=re.search(r'canAccept:function\\\\(t\\\\)\\\\{[^}]{0,400}\\\\}',s);print(m.group(0) if m else 'no')\"",
        "python -c \"import re;s=open('/home/wwwroot/default/wap/static/js/pages-technician-index.50171ab6.js').read();print('ACCEPTED',s.count('ACCEPTED'));print('todo',s.count('todo'));i=s.find('matchTab');print(s[i:i+350] if i>=0 else 'no')\"",
        "ls -la /home/wwwroot/default/wap/static/js/pages-technician-index*.js",
    ]
    for c in cmds:
        print(">>", c[:80])
        _, o, e = ssh.exec_command(c, timeout=30)
        print(o.read().decode()[:2000])
        err = e.read().decode()
        if err.strip():
            print("[err]", err[:400])
    ssh.close()


if __name__ == "__main__":
    main()