# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE_ROOT = "/home/wwwroot/default"


def load_secrets():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if not ln or ln.startswith("#") or "=" not in ln:
            continue
        k, v = ln.split("=", 1)
        d[k.strip()] = v.strip()
    return d


def main():
    sec = load_secrets()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    php = r"""<?php
$_SERVER['HTTP_HOST'] = '60.205.148.114';
$root = '%s';
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
$m = new Base_ConfigModel('account');
$row = $m->getOne('email_host');
$gc = Base_ConfigModel::getConfig('email_host');
echo json_encode(array(
  'table'=>$m->_tableName,
  'prefix'=>$m->_tabelPrefix,
  'db_id'=>$m->_dbId,
  'getOne'=>$row ? $row['config_value'] : null,
  'getConfig'=>$gc,
));
""" % REMOTE_ROOT
    remote = "/tmp/cmp_cfg.php"
    sftp = ssh.open_sftp()
    with sftp.file(remote, "w") as f:
        f.write(php)
    sftp.close()
    _, o, e = ssh.exec_command("/usr/bin/php56 %s 2>/dev/null | tail -1" % remote, timeout=30)
    print(o.read().decode("utf-8", "ignore"))
    ssh.close()


if __name__ == "__main__":
    main()