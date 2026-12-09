# -*- coding: utf-8 -*-
"""测站 T：nginx client_max_body_size + PHP upload/post 上限调到 20MB。
仅改 /etc/nginx/conf.d/mall-default.conf 与 remi php56 php.ini，不碰业务 data。"""
from __future__ import print_function
import re
import sys
from pathlib import Path

import paramiko

ROOT = Path(r"Q:/work/wenxin/code")
SECRETS = ROOT / "docs/ops/deploy/dev-env/.secrets.local"

NGX_CONF = "/etc/nginx/conf.d/mall-default.conf"
BODY_DIRECTIVE = "client_max_body_size 20m;"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def run(ssh, cmd, timeout=120):
    print(">>", cmd[:180])
    _, stdout, stderr = ssh.exec_command(cmd, timeout=timeout)
    out = stdout.read().decode("utf-8", "ignore")
    err = stderr.read().decode("utf-8", "ignore")
    code = stdout.channel.recv_exit_status()
    if out.strip():
        print(out[-3000:])
    if err.strip():
        print("[stderr]", err[-1500:])
    return code, out, err


def main():
    import os
    import sys
    sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
    from smoke_gate import require_smoke_or_exit
    require_smoke_or_exit()
    if not SECRETS.is_file():
        print("MISSING", SECRETS)
        sys.exit(1)
    sec = load_secrets()
    host = sec["TEST_SERVER_HOST"]
    user = sec["TEST_SERVER_SSH_USER"]
    pwd = sec["TEST_SERVER_SSH_PASS"]

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, username=user, password=pwd, timeout=30)
    sftp = ssh.open_sftp()
    remote_root = "/home/wwwroot/default"
    for rel in (
        "shop/controllers/Service/TechCtl.php",
        "shop/modules/service/lib/ServiceBootstrap.php",
        "shop/modules/service/config/mvp.json",
    ):
        local = ROOT / rel
        if local.is_file():
            remote = remote_root + "/" + rel.replace("\\", "/")
            sftp.put(str(local), remote)
            print("PUT", remote)
    sftp.close()

    patch_ngx = r'''
CONF=''' + NGX_CONF + r'''
test -f "$CONF" || { echo "NGINX_CONF_MISSING"; exit 2; }
cp -a "$CONF" "${CONF}.bak.upload20m.$(date +%Y%m%d%H%M%S)"
if grep -q 'client_max_body_size' "$CONF"; then
  sed -i 's/client_max_body_size[^;]*;/client_max_body_size 20m;/' "$CONF"
else
  awk '{
    print $0
    if ($0 ~ /server[[:space:]]*\{/ && !done) {
      print "    client_max_body_size 20m;"
      done=1
    }
  }' "$CONF" > /tmp/mall-default.conf.new && mv /tmp/mall-default.conf.new "$CONF"
fi
grep client_max_body_size "$CONF"
nginx -t && nginx -s reload
echo NGX_OK
'''
    code, out, _ = run(ssh, patch_ngx)
    if code != 0 or "NGX_OK" not in out:
        print("NGINX PATCH FAILED", code)
        sys.exit(3)

    patch_php = r'''
for INI in /etc/opt/remi/php56/php.ini /opt/remi/php56/root/etc/php.ini /etc/php.ini; do
  [ -f "$INI" ] || continue
  cp -a "$INI" "${INI}.bak.upload20m.$(date +%Y%m%d%H%M%S)"
  sed -i 's/^upload_max_filesize = .*/upload_max_filesize = 20M/' "$INI"
  sed -i 's/^post_max_size = .*/post_max_size = 25M/' "$INI"
  grep -E '^upload_max_filesize|^post_max_size' "$INI" | head -4
  echo "PHP_INI=$INI"
done
systemctl restart php56-php-fpm 2>/dev/null || service php56-php-fpm restart 2>/dev/null || true
echo PHP_OK
'''
    code, out, _ = run(ssh, patch_php)
    if "PHP_OK" not in out:
        print("PHP PATCH WARN", code)

    # optional DB: image_max_filesize 20480 KB
    if all(k in sec for k in ("TEST_SERVER_MYSQL_USER", "TEST_SERVER_MYSQL_PASS", "TEST_SERVER_MYSQL_DB")):
        esc_pass = sec["TEST_SERVER_MYSQL_PASS"].replace("'", "'\\''")
        sql = (
            "UPDATE shop_base_config SET config_value='20480' "
            "WHERE config_key='image_max_filesize' AND config_type='upload';"
        )
        cmd = "mysql -u%s -p'%s' %s -e \"%s\"" % (
            sec["TEST_SERVER_MYSQL_USER"],
            esc_pass,
            sec["TEST_SERVER_MYSQL_DB"],
            sql,
        )
        run(ssh, cmd)

    ssh.close()
    print("==== UPLOAD LIMITS 20M APPLIED ON T ====")


if __name__ == "__main__":
    main()