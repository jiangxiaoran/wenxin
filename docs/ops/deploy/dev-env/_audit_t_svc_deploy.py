# -*- coding: utf-8 -*-
"""只读：测站 T 上门服务/技师相关是否已同步。"""
from __future__ import print_function
from pathlib import Path
import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"
REMOTE = "/home/wwwroot/default"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def run(ssh, cmd, timeout=90):
    _, o, e = ssh.exec_command(cmd, timeout=timeout)
    out = o.read().decode("utf-8", "ignore")
    err = e.read().decode("utf-8", "ignore")
    return out, err


def grep_remote(ssh, path, pattern):
    cmd = "grep -n %s %s 2>/dev/null | head -3" % (pattern, path)
    out, _ = run(ssh, cmd)
    return out.strip() or "(无匹配)"


def main():
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(sec["TEST_SERVER_HOST"], username=sec["TEST_SERVER_SSH_USER"], password=sec["TEST_SERVER_SSH_PASS"], timeout=30)

    checks = [
        ("PHP EN_ROUTE", REMOTE + "/shop/modules/service/lib/ServiceConstants.php", "FULFILL_EN_ROUTE"),
        ("PHP depart EN_ROUTE", REMOTE + "/shop/modules/service/services/ServiceFulfillmentService.php", "FULFILL_EN_ROUTE"),
        ("PHP assign NOT_STARTED", REMOTE + "/shop/modules/service/services/ServiceDispatchService.php", "FULFILL_NOT_STARTED"),
        ("PHP uploadProof", REMOTE + "/shop/controllers/Service/TechCtl.php", "uploadProof"),
        ("PHP proof max 20M", REMOTE + "/shop/modules/service/lib/ServiceBootstrap.php", "proofUploadMaxBytes"),
        ("mvp proof_upload", REMOTE + "/shop/modules/service/config/mvp.json", "proof_upload_max_bytes"),
    ]
    print("=== 测站 PHP / 配置 ===")
    for label, path, pat in checks:
        print("[%s]" % label, grep_remote(ssh, path, pat))

    print("\n=== 基础设施 ===")
    print(run(ssh, "grep client_max_body_size /etc/nginx/conf.d/mall-default.conf | head -2")[0])
    print(run(ssh, "grep -E '^upload_max_filesize|^post_max_size' /etc/opt/remi/php56/php.ini | head -2")[0])
    esc = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
    sql = (
        "SELECT config_value FROM shop_base_config "
        "WHERE config_key='image_max_filesize' AND config_type='upload' LIMIT 1;"
    )
    print(run(ssh, "mysql -u%s -p'%s' %s -N -e \"%s\"" % (sec["TEST_SERVER_MYSQL_USER"], esc, sec["TEST_SERVER_MYSQL_DB"], sql))[0].strip())

    print("\n=== wap H5（技师履约页） ===")
    wap_grep = run(
        ssh,
        "grep -r 'uploadProof\\|EN_ROUTE\\|出发' %s/wap/static/js/*.js 2>/dev/null | head -5" % REMOTE,
    )[0].strip()
    if wap_grep:
        print(wap_grep[:1200])
    else:
        print("(未在 wap/static/js 找到 uploadProof / EN_ROUTE / 五步进度文案 — 可能未重发 H5)")

    out, _ = run(ssh, "ls -la %s/wap/index.html 2>/dev/null; stat -c %%y %%s %s/wap/index.html 2>/dev/null" % (REMOTE, REMOTE))
    print(out.strip())

    local_wap = ROOT / "uniapp/unpackage/dist/build/web/index.html"
    print("\n=== 本机 H5 构建产物 ===")
    print("存在:", local_wap.is_file())
    if local_wap.is_file():
        print("mtime:", local_wap.stat().st_mtime)

    ssh.close()


if __name__ == "__main__":
    main()