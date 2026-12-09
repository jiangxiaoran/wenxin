# -*- coding: utf-8 -*-
"""测站 T：技师履约状态机 + 相关 PHP 增量（不重发 wap）。同步前强制本机 smoke_gate。"""
from __future__ import print_function
import sys
from pathlib import Path
import os
import paramiko

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from smoke_gate import require_smoke_or_exit

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE_ROOT = "/home/wwwroot/default"

FILES = [
    "shop/modules/service/lib/ServiceConstants.php",
    "shop/modules/service/services/ServiceDispatchService.php",
    "shop/modules/service/services/ServiceFulfillmentService.php",
    "shop/modules/service/services/ServiceOrderService.php",
    "shop/modules/service/services/ServiceNotifyService.php",
    "shop/modules/service/services/ServicePaymentAdapter.php",
    "shop/modules/service/services/ServiceTechnicianService.php",
    "shop/controllers/Service/TechCtl.php",
    "shop/modules/service/lib/ServiceBootstrap.php",
    "shop/modules/service/config/mvp.json",
]


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def ensure_remote_dir(sftp, path):
    parts = path.strip("/").split("/")
    cur = ""
    for p in parts:
        cur += "/" + p
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)


def main():
    require_smoke_or_exit()
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)
    sftp = ssh.open_sftp()
    for rel in FILES:
        local = ROOT / rel
        if not local.is_file():
            print("MISSING", rel)
            sys.exit(1)
        remote = REMOTE_ROOT + "/" + rel.replace("\\", "/")
        ensure_remote_dir(sftp, str(Path(remote).parent).replace("\\", "/"))
        sftp.put(str(local), remote)
        print("PUT", remote)
    sftp.close()
    _, o, _ = ssh.exec_command(
        "grep -c FULFILL_EN_ROUTE %s/shop/modules/service/lib/ServiceConstants.php" % REMOTE_ROOT,
        timeout=30,
    )
    print("verify EN_ROUTE count:", o.read().decode().strip())
    ssh.close()
    print("==== FULFILLMENT PHP DEPLOYED ====")


if __name__ == "__main__":
    main()