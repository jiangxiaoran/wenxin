# -*- coding: utf-8 -*-
"""测站：把 svc_fulfillment.proof_images 里 image.php/PATH 改为 ?path=，并去掉多余反斜杠。"""
from pathlib import Path
import json
import re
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


def clean_url(u):
    s = str(u or "").strip()
    # 双重转义残留：http:\/\/host\/image.php\/...
    s = s.replace("\\/", "/").replace("\\", "")
    s = re.sub(
        r"^(https?://[^/]+)/image\.php/(.+)$",
        r"\1/image.php?path=\2",
        s,
        flags=re.I,
    )
    s = re.sub(r"^/image\.php/(.+)$", r"/image.php?path=\1", s, flags=re.I)
    return s


def parse_list(raw):
    raw = (raw or "").strip()
    if not raw:
        return []
    # mysql 客户端有时带回车；去掉外壳空白
    try:
        data = json.loads(raw)
    except Exception:
        # 再试：把 \/ 先还原成 / 再 parse
        try:
            data = json.loads(raw.replace("\\/", "/"))
        except Exception:
            return []
    if isinstance(data, str):
        try:
            data = json.loads(data)
        except Exception:
            data = [data]
    if not isinstance(data, list):
        return []
    out = []
    for item in data:
        if isinstance(item, list) and item:
            item = item[0]
        u = clean_url(item)
        if u:
            out.append(u)
    # 去重保序
    uniq = []
    for u in out:
        if u not in uniq:
            uniq.append(u)
    return uniq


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
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    sql = (
        "SELECT id, order_id, proof_images FROM svc_fulfillment "
        "WHERE proof_images IS NOT NULL AND proof_images!='' AND proof_images!='[]';"
    )
    # 用 PHP 读库，避免 mysql CLI 转义干扰
    php = r"""<?php
$m=new mysqli('127.0.0.1','%s','%s','%s');
$m->set_charset('utf8mb4');
$r=$m->query("SELECT id, order_id, proof_images FROM svc_fulfillment WHERE proof_images IS NOT NULL AND proof_images!='' AND proof_images!='[]'");
$rows=[];
while($row=$r->fetch_assoc()){$rows[]=$row;}
echo json_encode($rows, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
""" % (
        sec["TEST_SERVER_MYSQL_USER"],
        sec["TEST_SERVER_MYSQL_PASS"].replace("\\", "\\\\").replace("'", "\\'"),
        sec["TEST_SERVER_MYSQL_DB"],
    )
    remote = "/tmp/_fix_proof_urls.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()
    php_bin = "/usr/bin/php56"
    _, o, e = ssh.exec_command("%s %s" % (php_bin, remote), timeout=30)
    out = o.read().decode("utf-8", "ignore")
    err = e.read().decode("utf-8", "ignore")
    if err.strip():
        print("[stderr]", err[:500])
    rows = json.loads(out)
    print("rows", len(rows))
    for row in rows:
        fid = int(row["id"])
        oid = int(row["order_id"])
        raw = row["proof_images"]
        arr = parse_list(raw)
        print("id=%s order=%s before=%r" % (fid, oid, raw[:160] if isinstance(raw, str) else raw))
        print("  after=", arr)
        if not arr:
            continue
        payload = json.dumps(arr, ensure_ascii=False)
        # 再经 PHP 更新，保证写入干净
        upd = r"""<?php
$m=new mysqli('127.0.0.1','%s','%s','%s');
$m->set_charset('utf8mb4');
$id=%d;
$payload=%s;
$st=$m->prepare('UPDATE svc_fulfillment SET proof_images=? WHERE id=?');
$st->bind_param('si',$payload,$id);
$st->execute();
echo 'updated '.$id.' affected='.$st->affected_rows;
""" % (
            sec["TEST_SERVER_MYSQL_USER"],
            sec["TEST_SERVER_MYSQL_PASS"].replace("\\", "\\\\").replace("'", "\\'"),
            sec["TEST_SERVER_MYSQL_DB"],
            fid,
            json.dumps(payload, ensure_ascii=False),
        )
        remote_u = "/tmp/_fix_proof_one.php"
        sftp = ssh.open_sftp()
        with sftp.file(remote_u, "w") as f:
            f.write(upd)
        sftp.close()
        _, o2, e2 = ssh.exec_command("%s %s" % (php_bin, remote_u), timeout=30)
        print(" ", o2.read().decode(), e2.read().decode())
    # 校验可访问
    import requests

    for row in rows:
        arr = parse_list(row["proof_images"])
        # 用修复后的规则再取
        arr2 = [clean_url(x) for x in parse_list(json.dumps(arr))]
        for u in arr if arr else []:
            u2 = clean_url(u)
            try:
                r = requests.get(u2, timeout=15)
                ct = r.headers.get("content-type", "")
                print("GET", u2, r.status_code, ct, len(r.content), repr(r.content[:12]))
            except Exception as ex:
                print("GET fail", u2, ex)
    ssh.exec_command("rm -f /tmp/_fix_proof_urls.php /tmp/_fix_proof_one.php")
    ssh.close()


if __name__ == "__main__":
    main()