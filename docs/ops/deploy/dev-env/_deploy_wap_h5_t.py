# -*- coding: utf-8 -*-
"""增量：本机 H5 发行产物 → 测站 T /home/wwwroot/default/wap（先备份 wap 目录）。"""
from __future__ import print_function
import os
import time
from pathlib import Path

import paramiko

ROOT = Path(__file__).resolve().parents[4]
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
SRC = ROOT / "uniapp/unpackage/dist/build/web"
REMOTE_ROOT = "/home/wwwroot/default"
REMOTE_WAP = REMOTE_ROOT + "/wap"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def run(ssh, cmd, timeout=300):
    print(">>", cmd[:200])
    _, stdout, stderr = ssh.exec_command(cmd, timeout=timeout)
    out = stdout.read().decode("utf-8", "ignore")
    err = stderr.read().decode("utf-8", "ignore")
    code = stdout.channel.recv_exit_status()
    if out.strip():
        print(out[-1500:])
    if err.strip():
        print("[stderr]", err[-800:])
    return code


def ensure_remote_dir(sftp, path):
    parts = path.strip("/").split("/")
    cur = ""
    for p in parts:
        cur += "/" + p
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)


def put_tree(sftp, local_dir, remote_dir):
    local_dir = Path(local_dir)
    for root, _dirs, files in os.walk(str(local_dir)):
        for name in files:
            lp = Path(root) / name
            rel = lp.relative_to(local_dir).as_posix()
            rp = remote_dir.rstrip("/") + "/" + rel
            ensure_remote_dir(sftp, str(Path(rp).parent).replace("\\", "/"))
            sftp.put(str(lp), rp)
            print("PUT", rp)


def main():
    import os
    import sys
    sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
    from smoke_gate import require_smoke_or_exit
    require_smoke_or_exit()
    if not SRC.is_dir():
        raise SystemExit("missing build dir: %s (先 HBuilderX 发行 H5)" % SRC)
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    ts = time.strftime("%Y%m%d%H%M%S")
    bak = REMOTE_ROOT + ("/wap_backup_%s" % ts)
    code = run(ssh, "test -d %s && cp -a %s %s || echo NO_OLD_WAP" % (REMOTE_WAP, REMOTE_WAP, bak))
    if code != 0:
        raise SystemExit("backup failed")
    print("backup:", bak)
    run(ssh, "mkdir -p %s" % REMOTE_WAP)
    sftp = ssh.open_sftp()
    put_tree(sftp, SRC, REMOTE_WAP)
    sftp.close()
  # verify technician chunk on remote
    code = run(
        ssh,
        "ls %s/static/js/pages-technician-index*.js 2>/dev/null | head -1; "
        "grep -l technician %s/static/js/index*.js 2>/dev/null | head -1 || true" % (REMOTE_WAP, REMOTE_WAP),
    )
    ssh.close()
    print("==== WAP DEPLOY DONE ====")
    return code


if __name__ == "__main__":
    main()