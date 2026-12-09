# -*- coding: utf-8 -*-
"""Upload monitor package and enable :18080 + cron. Password via env OPS_SSH_PASS."""
from __future__ import print_function

import os
import sys
import time

import paramiko

HOST = os.environ.get('OPS_SSH_HOST', '154.9.226.169')
USER = os.environ.get('OPS_SSH_USER', 'root')
PASSWORD = os.environ.get('OPS_SSH_PASS')
REMOTE_ROOT = '/opt/mall-ops-monitor'
WEB_USER = os.environ.get('OPS_WEB_USER', 'opsadmin')
WEB_PASS = os.environ.get('OPS_WEB_PASS', 'OpsTest@2026')

LOCAL_MONITOR = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))

SKIP_NAMES = {'.git', '__pycache__', '.gitignore'}
SKIP_PREFIXES = ('_remote_',)
SKIP_FILES = {'deploy_to_host.py', '_remote_probe.py'}


def run(ssh, cmd, timeout=120):
    print('>>', cmd)
    _, stdout, stderr = ssh.exec_command(cmd, timeout=timeout)
    out = stdout.read().decode('utf-8', 'replace')
    err = stderr.read().decode('utf-8', 'replace')
    code = stdout.channel.recv_exit_status()
    if out:
        print(out.rstrip())
    if err and code != 0:
        print(err.rstrip(), file=sys.stderr)
    return code, out, err


def sftp_mkdirs(sftp, path):
    parts = path.strip('/').split('/')
    cur = ''
    for p in parts:
        cur += '/' + p
        try:
            sftp.stat(cur)
        except IOError:
            sftp.mkdir(cur)


def should_skip(rel):
    name = os.path.basename(rel)
    if name in SKIP_FILES or name in SKIP_NAMES:
        return True
    if name.startswith(SKIP_PREFIXES):
        return True
    if name.endswith('.pyc'):
        return True
    if name == 'config.json':
        return True
    if rel.replace('\\', '/').startswith('data/') and name != '.gitkeep':
        return True
    return False


def upload_tree(sftp, local_root, remote_root):
    for root, dirs, files in os.walk(local_root):
        dirs[:] = [d for d in dirs if d not in SKIP_NAMES]
        rel_dir = os.path.relpath(root, local_root)
        if rel_dir == '.':
            remote_dir = remote_root
        else:
            if should_skip(rel_dir):
                continue
            remote_dir = remote_root + '/' + rel_dir.replace('\\', '/')
        sftp_mkdirs(sftp, remote_dir)
        for fn in files:
            rel = fn if rel_dir == '.' else os.path.join(rel_dir, fn)
            if should_skip(rel.replace('\\', '/')) or should_skip(fn):
                continue
            local_path = os.path.join(root, fn)
            remote_path = remote_dir + '/' + fn
            print('put', rel.replace('\\', '/'), '->', remote_path)
            sftp.put(local_path, remote_path)


NGINX_CONF = r'''
server {
    listen 18080;
    server_name _;

    auth_basic "Mall Ops Monitor";
    auth_basic_user_file /opt/mall-ops-monitor/data/.htpasswd;

    root /opt/mall-ops-monitor/web;
    index index.html;

    location = /status.json {
        alias /opt/mall-ops-monitor/data/status.json;
        add_header Cache-Control "no-store";
        default_type application/json;
    }

    location / {
        try_files $uri $uri/ /index.html;
    }

    access_log /etc/nginx/logs/ops_monitor_access.log;
    error_log  /etc/nginx/logs/ops_monitor_error.log;
}
'''

TEST_CONFIG = r'''{
  "meta": {
    "name": "wenxin-mall-ops-test",
    "comment": "测试机 154.9.226.169；生产域名外探 + 本机端口"
  },
  "output": {
    "status_json": "data/status.json",
    "alert_state": "data/alert_state.json"
  },
  "http_checks": [
    {
      "id": "local_nginx",
      "name": "本机 Nginx 默认页",
      "url": "http://127.0.0.1/",
      "timeout_sec": 5,
      "ok_codes": [200, 301, 302]
    },
    {
      "id": "www_home",
      "name": "主站 www（外探）",
      "url": "https://www.wenxinkj.top/",
      "timeout_sec": 8,
      "ok_codes": [200, 301, 302]
    },
    {
      "id": "shop_home",
      "name": "副站 shop（外探）",
      "url": "https://shop.wenxinkj.top/",
      "timeout_sec": 8,
      "ok_codes": [200, 301, 302]
    }
  ],
  "tls_checks": [
    {
      "id": "tls_www",
      "name": "证书 www.wenxinkj.top",
      "host": "www.wenxinkj.top",
      "port": 443,
      "warn_days": 30,
      "crit_days": 7
    }
  ],
  "disk_checks": [
    {"id": "disk_root", "name": "磁盘 /", "path": "/", "warn_pct": 85, "crit_pct": 92}
  ],
  "port_checks": [
    {"id": "port_nginx_80", "name": "Nginx :80", "host": "127.0.0.1", "port": 80},
    {"id": "port_nginx_443", "name": "Nginx :443", "host": "127.0.0.1", "port": 443},
    {"id": "port_ssh", "name": "SSH :22", "host": "127.0.0.1", "port": 22}
  ],
  "backup_checks": [
    {
      "id": "backup_sql",
      "name": "MySQL备份文件",
      "globs": ["/data/backup/*.sql.gz", "/backup/*.sql.gz"],
      "max_age_hours": 26,
      "enabled": false
    }
  ],
  "log_checks": [
    {
      "id": "cron_heartbeat_www",
      "name": "crontab.log 心跳",
      "path": "/home/wwwroot/default/shop/data/logs/crontab.log",
      "max_age_hours": 24,
      "enabled": false
    }
  ],
  "email": {
    "enabled": false,
    "smtp_server": "smtp.qq.com",
    "smtp_port": 587,
    "use_tls": true,
    "username": "1160491982@qq.com",
    "password": "在此填写QQ邮箱授权码",
    "from": "1160491982@qq.com",
    "to": ["380753075@qq.com", "1160491982@qq.com"],
    "only_on_change": true
  }
}
'''


def main():
    if not PASSWORD:
        print('Set OPS_SSH_PASS first', file=sys.stderr)
        sys.exit(2)

    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    print('connect', HOST)
    ssh.connect(HOST, username=USER, password=PASSWORD, timeout=25,
                allow_agent=False, look_for_keys=False)

    run(ssh, 'mkdir -p %s/data %s/web %s/agent %s/deploy' % (
        REMOTE_ROOT, REMOTE_ROOT, REMOTE_ROOT, REMOTE_ROOT))

    sftp = ssh.open_sftp()
    upload_tree(sftp, LOCAL_MONITOR, REMOTE_ROOT)

    # write test config + nginx snippet via sftp
    with sftp.file(REMOTE_ROOT + '/config.json', 'w') as f:
        f.write(TEST_CONFIG)
    with sftp.file('/etc/nginx/conf/conf.d/ops-monitor.conf', 'w') as f:
        f.write(NGINX_CONF)
    sftp.close()

    # htpasswd (overwrite for known test creds)
    run(ssh, 'htpasswd -bc %s/data/.htpasswd %s %s' % (REMOTE_ROOT, WEB_USER, WEB_PASS))
    run(ssh, 'chmod 640 %s/data/.htpasswd; chown root:root %s/data/.htpasswd' % (
        REMOTE_ROOT, REMOTE_ROOT))

    # ensure conf.d included
    code, out, _ = run(ssh, 'grep -n "conf.d" /etc/nginx/conf/nginx.conf | head')
    if 'conf.d' not in out:
        run(ssh,
            "sed -i '/http {/a\\    include /etc/nginx/conf/conf.d/*.conf;' "
            "/etc/nginx/conf/nginx.conf")

    run(ssh, '/etc/nginx/sbin/nginx -t')
    run(ssh, '/etc/nginx/sbin/nginx -s reload || /etc/nginx/sbin/nginx')

    # firewall / iptables best-effort
    run(ssh, 'iptables -C INPUT -p tcp --dport 18080 -j ACCEPT 2>/dev/null || '
             'iptables -I INPUT -p tcp --dport 18080 -j ACCEPT; '
             'firewall-cmd --add-port=18080/tcp --permanent 2>/dev/null; '
             'firewall-cmd --reload 2>/dev/null; true')

    print('--- run agent ---')
    run(ssh, 'cd %s && /usr/bin/python agent/mall_ops_agent.py %s/config.json' % (
        REMOTE_ROOT, REMOTE_ROOT), timeout=180)

    run(ssh, 'ls -l %s/data/status.json; head -c 400 %s/data/status.json' % (
        REMOTE_ROOT, REMOTE_ROOT))

    # cron
    cron_line = '*/5 * * * * /usr/bin/python %s/agent/mall_ops_agent.py %s/config.json >> %s/data/agent.log 2>&1' % (
        REMOTE_ROOT, REMOTE_ROOT, REMOTE_ROOT)
    run(ssh, '(crontab -l 2>/dev/null | grep -v mall_ops_agent; echo "%s") | crontab -' % cron_line)
    run(ssh, 'crontab -l | grep mall_ops')

    # local curl with auth
    print('--- local curl ---')
    run(ssh, 'curl -s -u %s:%s -o /dev/null -w "%%{http_code}\\n" http://127.0.0.1:18080/' % (
        WEB_USER, WEB_PASS))
    run(ssh, 'curl -s -u %s:%s http://127.0.0.1:18080/status.json | head -c 500' % (
        WEB_USER, WEB_PASS))

    ssh.close()
    print('')
    print('OK')
    print('URL: http://%s:18080/' % HOST)
    print('User: %s' % WEB_USER)
    print('Pass: %s' % WEB_PASS)
    print('Email disabled on test host until SMTP auth code is set.')


if __name__ == '__main__':
    main()
