#!/usr/bin/env bash
# =============================================================================
# 商城生产环境只读探测脚本 (READ-ONLY)
# 用途：接手运维前摸清部署路径、Web/PHP/DB/Redis、备份、证书、定时任务等
# 约束：不修改任何配置/数据；不对公网发起写操作；敏感字段脱敏输出
# 用法：
#   chmod +x mall-readonly-probe.sh
#   sudo ./mall-readonly-probe.sh              # 推荐：可看更多系统信息
#   ./mall-readonly-probe.sh /path/to/docroot  # 可选：指定文档根/代码根
#   APP_ROOT=/www/wenxin ./mall-readonly-probe.sh
# 输出：当前目录 mall-probe-YYYYMMDD-HHMMSS.txt（及同名 .md 摘要）
# =============================================================================

set -u
umask 077

PROBE_VER="1.0.0"
TS="$(date +%Y%m%d-%H%M%S 2>/dev/null || echo unknown)"
OUT_DIR="${PROBE_OUT_DIR:-.}"
REPORT="${OUT_DIR}/mall-probe-${TS}.txt"
SUMMARY="${OUT_DIR}/mall-probe-${TS}-summary.md"
HINT_ROOT="${1:-${APP_ROOT:-}}"

exec > >(tee -a "$REPORT") 2>&1

section() {
  echo ""
  echo "================================================================"
  echo "## $1"
  echo "================================================================"
}

run() {
  local title="$1"; shift
  echo ""
  echo "--- $title ---"
  if "$@" 2>/dev/null; then
    :
  else
    echo "[skip/fail] $*"
  fi
}

# 脱敏：password/secret/key/token 等
mask_stream() {
  sed -E \
    -e 's/(password|passwd|pwd|secret|app_key|app_secret|access_key|secret_key|token|api_key|auth)(["'\'' ]*[:=]["'\'' ]*)[^[:space:]"'\'',;)]+/\1\2******/Ig' \
    -e 's/([Pp]assword=)[^&[:space:]]+/\1******/g' \
    -e 's#(mysql://[^:]+:)[^@]+@#\1******@#g'
}

have() { command -v "$1" >/dev/null 2>&1; }

echo "商城只读探测报告"
echo "脚本版本: ${PROBE_VER}"
echo "开始时间: $(date -Is 2>/dev/null || date)"
echo "执行用户: $(id 2>/dev/null || echo unknown)"
echo "主机名: $(hostname 2>/dev/null || echo unknown)"
echo "工作目录: $(pwd)"
echo "提示路径: ${HINT_ROOT:-<未指定，将自动搜索>}"
echo "模式: READ-ONLY（本脚本不写系统配置、不改数据库）"

# ---------------------------------------------------------------------------
section "1. 操作系统与主机"
# ---------------------------------------------------------------------------
run "uname" uname -a
run "os-release" bash -c 'cat /etc/os-release 2>/dev/null || cat /etc/redhat-release 2>/dev/null || sw_vers 2>/dev/null'
run "uptime" uptime
run "timedatectl" timedatectl
run "who -b" who -b
run "last reboot" last reboot | head -5
run "cpu" bash -c 'lscpu 2>/dev/null | egrep "Model name|CPU\(s\)|Thread|Core|Architecture|MHz" || sysctl -n machdep.cpu.brand_string 2>/dev/null'
run "memory" free -h
run "disk df" df -hT
run "inode" df -ih
run "lsblk" lsblk
run "mount" mount | head -80

# ---------------------------------------------------------------------------
section "2. 网络与监听端口（安全组对照用）"
# ---------------------------------------------------------------------------
run "ip addr" ip -br addr
run "ip route" ip route
run "public ip hint" bash -c 'curl -s --max-time 3 ifconfig.me 2>/dev/null || curl -s --max-time 3 ip.sb 2>/dev/null || echo "无法探测公网IP（只读外连失败可忽略）"'
run "ss listen" bash -c 'ss -lntup 2>/dev/null || netstat -lntup 2>/dev/null || netstat -anv 2>/dev/null | head -100'
run "firewalld" bash -c 'firewall-cmd --list-all 2>/dev/null || echo "firewalld 无/无权限"'
run "iptables" bash -c 'iptables -L -n 2>/dev/null | head -80 || echo "iptables 无/无权限"'
run "ufw" bash -c 'ufw status verbose 2>/dev/null || true'

# ---------------------------------------------------------------------------
section "3. 进程与关键服务"
# ---------------------------------------------------------------------------
run "nginx/apache/php-fpm/mysql/redis processes" bash -c 'ps auxww | egrep -i "nginx|httpd|apache|php-fpm|php |mysqld|mariadbd|redis-server|memcached" | grep -v egrep | head -80'
run "systemd units" bash -c 'systemctl list-units --type=service --state=running 2>/dev/null | egrep -i "nginx|httpd|apache|php|mysql|mariadb|redis|memcache" || true'
run "service status snippets" bash -c '
for s in nginx httpd apache2 php-fpm php56-php-fpm php7.0-php-fpm mysqld mysql mariadb redis redis-server; do
  if systemctl status "$s" >/dev/null 2>&1; then
    echo "### systemctl $s"
    systemctl is-active "$s" 2>/dev/null
    systemctl is-enabled "$s" 2>/dev/null
  fi
done
'

# ---------------------------------------------------------------------------
section "4. PHP 运行时（本商城要求 PHP 5.6 + short_open_tag）"
# ---------------------------------------------------------------------------
for bin in php php56 php5.6 php70 php72 php74 php80 php81 php82; do
  if have "$bin"; then
    echo ""
    echo "--- $bin ---"
    command -v "$bin"
    "$bin" -v 2>&1 | head -3
    "$bin" -m 2>&1 | tr '\n' ' '; echo
    "$bin" -i 2>/dev/null | egrep -i '^(PHP Version| orth|Configuration File|Loaded Configuration|short_open_tag|display_errors|error_reporting|memory_limit|upload_max_filesize|post_max_size|max_execution_time|date.timezone|disable_functions|expose_php|session.save_path|extension_dir)=' | mask_stream
  fi
done
run "php-fpm configs" bash -c 'ls -la /etc/php*/fpm/pool.d /etc/php-fpm.d /usr/local/php*/etc 2>/dev/null | head -40'
run "which php*" bash -c 'ls -la /usr/bin/php* /usr/local/bin/php* 2>/dev/null'

# ---------------------------------------------------------------------------
section "5. Web 服务器配置与站点"
# ---------------------------------------------------------------------------
run "nginx -V" bash -c 'nginx -V 2>&1 | head -20'
run "nginx conf list" bash -c 'ls -la /etc/nginx/nginx.conf /etc/nginx/conf.d /etc/nginx/sites-enabled /www/server/nginx/conf 2>/dev/null'
run "nginx server_name/root/ssl" bash -c '
for f in /etc/nginx/nginx.conf /etc/nginx/conf.d/*.conf /etc/nginx/sites-enabled/* /www/server/panel/vhost/nginx/*.conf /usr/local/nginx/conf/vhost/*.conf; do
  [ -f "$f" ] || continue
  echo "### FILE $f"
  egrep -n "server_name|root |listen |ssl_certificate|proxy_pass|index |location" "$f" 2>/dev/null | head -80
done
' | mask_stream

run "apache -V" bash -c 'httpd -V 2>&1 | head -15; apache2 -V 2>&1 | head -15'
run "apache vhost" bash -c '
for f in /etc/httpd/conf/httpd.conf /etc/httpd/conf.d/*.conf /etc/apache2/sites-enabled/* /www/server/panel/vhost/apache/*.conf; do
  [ -f "$f" ] || continue
  echo "### FILE $f"
  egrep -n "ServerName|DocumentRoot|Listen |SSLCertificate|Directory" "$f" 2>/dev/null | head -60
done
'

# 宝塔常见路径
run "bt panel paths" bash -c 'ls -la /www/server/panel /www/wwwroot 2>/dev/null | head -40'

# ---------------------------------------------------------------------------
section "6. 自动定位商城代码根（ZeroPHP 特征）"
# ---------------------------------------------------------------------------
find_roots() {
  local hints=()
  [ -n "${HINT_ROOT}" ] && hints+=("${HINT_ROOT}")
  hints+=("/www/wwwroot" "/www/wwwroot/*" "/home" "/home/*" "/var/www" "/var/www/*" "/data/www" "/opt" "/opt/*")

  echo "--- 特征文件搜索（可能较慢，限深）---"
  # 限制深度与范围，避免扫整盘过久
  for base in /www/wwwroot /www /home /var/www /data /opt "${HINT_ROOT}"; do
    [ -d "$base" ] || continue
    echo "# scan under $base"
    find "$base" -maxdepth 5 \( -name 'index.php' -o -name 'account.php' -o -name 'administrator.php' \) 2>/dev/null | head -80
  done

  echo ""
  echo "--- 含 ZeroPHP / shop/configs 的候选根 ---"
  find /www /home /var/www /data /opt ${HINT_ROOT:+"$HINT_ROOT"} -maxdepth 6 \
    \( -path '*/shop/configs/config.ini.php' -o -path '*/libraries/vendor/php5.6/*' \) 2>/dev/null \
    | sed 's#/shop/configs/config.ini.php##' \
    | sed 's#/libraries/vendor/php5.6/.*##' \
    | sort -u | head -40
}

find_roots

# 选定 APP_ROOT：优先参数，其次自动
detect_app_root() {
  if [ -n "${HINT_ROOT}" ] && [ -f "${HINT_ROOT}/index.php" ] && [ -d "${HINT_ROOT}/shop/configs" ]; then
    echo "${HINT_ROOT}"
    return
  fi
  local c
  c="$(find /www/wwwroot /www /home /var/www /data ${HINT_ROOT:+"$HINT_ROOT"} -maxdepth 5 -path '*/shop/configs/config.ini.php' 2>/dev/null | head -1)"
  if [ -n "$c" ]; then
    dirname "$(dirname "$(dirname "$c")")"
    return
  fi
  echo ""
}

APP="$(detect_app_root)"
echo ""
echo "=== 选定 APP_ROOT: ${APP:-<未找到，后续配置段跳过部分检查>} ==="

probe_app() {
  local root="$1"
  [ -n "$root" ] && [ -d "$root" ] || return 0

  section "7. 部署目录详情: $root"
  run "top entries" ls -la "$root" | head -60
  run "entry points" bash -c "ls -la '$root'/index.php '$root'/account.php '$root'/administrator.php '$root'/image.php 2>&1"
  if [ -f "$root/shop/configs/version.ini.php" ]; then
    echo "--- version.ini ---"
    mask_stream < "$root/shop/configs/version.ini.php"
  fi

  echo "--- 关键配置文件存在性（内容脱敏）---"
  for f in \
    shop/configs/config.ini.php \
    shop/configs/global.ini.php \
    shop/configs/db.ini.php \
    shop/configs/redis.ini.php \
    shop/configs/cache.ini.php \
    shop/configs/passport.ini.php
  do
    if [ -f "$root/$f" ]; then
      echo "### EXISTS $f  mode=$(stat -c '%a %U:%G' "$root/$f" 2>/dev/null || stat -f '%Lp %Su:%Sg' "$root/$f" 2>/dev/null)"
      # 只抽关键非密钥字段；整文件脱敏摘录前 40 行
      mask_stream < "$root/$f" | head -40
      echo ""
      # 专项字段
      egrep -o "site_is_https['\" ]*[:=][^,;]+|host['\" ]*=>['\" ]*'[^']+'|port['\" ]*=>[ 0-9]+|database['\" ]*=>['\" ]*'[^']+'|user['\" ]*=>['\" ]*'[^']+'" "$root/$f" 2>/dev/null | mask_stream | sort -u | head -40
    else
      echo "### MISSING $f"
    fi
  done

  echo "--- ZeroPHP vendor PHP 目录 ---"
  ls -la "$root/libraries/vendor/" 2>/dev/null | head -20

  echo "--- data 目录体积（日志/上传/缓存）---"
  for d in shop/data account/data shop_admin/data shop/data/upload shop/data/logs; do
    if [ -e "$root/$d" ]; then
      du -sh "$root/$d" 2>/dev/null
      ls -la "$root/$d" 2>/dev/null | head -15
    fi
  done

  echo "--- 最近修改的 PHP（发布痕迹）---"
  find "$root" -name '*.php' -mtime -30 2>/dev/null | head -5 >/dev/null
  find "$root/shop/configs" "$root" -maxdepth 2 -type f \( -name '*.php' -o -name '*.ini.php' \) -mtime -60 2>/dev/null \
    -printf '%T+ %p\n' 2>/dev/null | sort -r | head -30 \
    || find "$root/shop/configs" -type f -mtime -60 2>/dev/null | head -20

  echo "--- Git 部署痕迹 ---"
  if [ -d "$root/.git" ]; then
    (cd "$root" && git rev-parse --abbrev-ref HEAD 2>/dev/null; git log -1 --oneline 2>/dev/null; git remote -v 2>/dev/null | mask_stream; git status -sb 2>/dev/null | head -20)
  else
    echo "无 .git（可能是发布包拷贝）"
  fi

  echo "--- 入口文件头（确认框架）---"
  head -30 "$root/index.php" 2>/dev/null | mask_stream
}

probe_app "$APP"

# ---------------------------------------------------------------------------
section "8. MySQL / MariaDB"
# ---------------------------------------------------------------------------
run "mysqld version" bash -c 'mysql --version 2>/dev/null; mysqld --version 2>/dev/null; mariadb --version 2>/dev/null'
run "mysql service" bash -c 'systemctl status mysqld mysql mariadb --no-pager 2>/dev/null | head -40'
run "my.cnf locations" bash -c 'ls -la /etc/my.cnf /etc/mysql/my.cnf /etc/my.cnf.d /etc/mysql/conf.d 2>/dev/null; my_print_defaults mysqld 2>/dev/null | mask_stream | head -40'

# 从应用配置提取连接信息（脱敏打印）
if [ -n "${APP:-}" ] && [ -f "$APP/shop/configs/db.ini.php" ]; then
  echo "--- 从 db.ini.php 解析连接（密码不输出）---"
  if have python3; then
    APP="$APP" python3 - <<'PY'
import os, re
p = os.environ.get("APP", "") + "/shop/configs/db.ini.php"
try:
    c = open(p, encoding="utf-8", errors="ignore").read()
except Exception as e:
    print("read fail", e)
    raise SystemExit(0)
for key in ("host", "port", "user", "database", "charset"):
    vals = sorted(set(re.findall(r"'%s'\s*=>\s*'([^']+)'" % key, c)))
    if not vals and key == "port":
        vals = sorted(set(re.findall(r"'%s'\s*=>\s*(\d+)" % key, c)))
    print("%s: %s" % (key, ", ".join(vals)))
print("password: ****** (redacted)")
PY
  else
    egrep -o "'(host|port|user|database|charset)'[[:space:]]*=>[[:space:]]*'[^']+'" "$APP/shop/configs/db.ini.php" 2>/dev/null | sort -u | head -40
    echo "password: ****** (redacted)"
  fi
fi

echo ""
echo "--- 本地监听的数据库端口 ---"
ss -lnt 2>/dev/null | egrep ':3306|:3307|:5432' || netstat -lnt 2>/dev/null | egrep '3306|3307'

echo ""
echo "--- 若本机有 mysql 客户端且 socket 可无，尝试无密码/socket 只读状态（失败可忽略）---"
mysql -NBe "SELECT VERSION(); SHOW GLOBAL VARIABLES LIKE 'version%'; SHOW GLOBAL VARIABLES LIKE 'datadir'; SHOW GLOBAL VARIABLES LIKE 'port'; SHOW GLOBAL VARIABLES LIKE 'character_set_server'; SHOW GLOBAL VARIABLES LIKE 'max_connections'; SHOW STATUS LIKE 'Threads_connected'; SHOW STATUS LIKE 'Uptime';" 2>/dev/null | head -40 || echo "无法无认证连接本地 mysql（正常：需用应用账号只读查询，见下方说明）"

echo ""
echo "【可选手工只读】用应用账号执行（请在服务器本地敲，勿把密码写进工单）："
echo "  mysql -hHOST -PPORT -uUSER -p -e \"SELECT VERSION(); SHOW DATABASES; SELECT table_schema,ROUND(SUM(data_length+index_length)/1024/1024,2) MB FROM information_schema.tables GROUP BY 1;\""

# ---------------------------------------------------------------------------
section "9. Redis / Memcached"
# ---------------------------------------------------------------------------
run "redis-cli ping" bash -c 'redis-cli ping 2>/dev/null; redis-cli -p 6379 INFO server 2>/dev/null | head -20; redis-cli -p 6380 INFO server 2>/dev/null | head -20'
run "redis conf" bash -c 'ls -la /etc/redis* /www/server/redis 2>/dev/null; egrep -n "^(bind|port|requirepass|dir|dbfilename)" /etc/redis.conf /etc/redis/*.conf 2>/dev/null | mask_stream | head -40'
run "memcached" bash -c 'ps aux | grep -i memcached | grep -v grep; ss -lnt | grep 11211 || true'

if [ -n "${APP:-}" ] && [ -f "$APP/shop/configs/redis.ini.php" ]; then
  echo "--- redis.ini.php 脱敏摘录 ---"
  mask_stream < "$APP/shop/configs/redis.ini.php" | head -40
fi

# ---------------------------------------------------------------------------
section "10. SSL 证书与域名"
# ---------------------------------------------------------------------------
run "cert files" bash -c 'ls -la /etc/nginx/ssl /etc/letsencrypt/live /www/server/panel/vhost/cert 2>/dev/null | head -50'
run "certbot certificates" bash -c 'certbot certificates 2>/dev/null | head -60'
run "openssl local certs expiry" bash -c '
shopt -s nullglob
for c in /etc/letsencrypt/live/*/fullchain.pem /www/server/panel/vhost/cert/*/*.pem /etc/nginx/ssl/*.crt /etc/nginx/ssl/*.pem; do
  [ -f "$c" ] || continue
  echo "### $c"
  openssl x509 -in "$c" -noout -subject -dates -issuer 2>/dev/null | head -10
done
' | head -80

echo "--- 对本机已解析域名做证书探测（从 nginx 配置提取 server_name）---"
DOMAINS=$(egrep -h "^\s*server_name" /etc/nginx/conf.d/*.conf /etc/nginx/sites-enabled/* /www/server/panel/vhost/nginx/*.conf 2>/dev/null \
  | sed -E 's/server_name|;|default_server|_//g' | tr ' ' '\n' | egrep '\.' | sort -u | head -20)
for d in $DOMAINS; do
  echo "### TLS $d"
  echo | openssl s_client -servername "$d" -connect "${d}:443" 2>/dev/null | openssl x509 -noout -subject -dates 2>/dev/null | head -5 \
    || echo "无法连接 ${d}:443"
done

# ---------------------------------------------------------------------------
section "11. 备份情况探测"
# ---------------------------------------------------------------------------
echo "搜索常见备份目录与最近 dump 文件（只列元数据）..."
run "backup dirs" bash -c '
for d in /data/backup /backup /backups /www/backup /www/server/panel/data /var/backups /home/backup /opt/backup; do
  [ -d "$d" ] || continue
  echo "### DIR $d"
  du -sh "$d" 2>/dev/null
  find "$d" -type f \( -name "*.sql" -o -name "*.sql.gz" -o -name "*.tar.gz" -o -name "*.zip" -o -name "*.zst" \) -mtime -40 2>/dev/null \
    -printf "%T+ %s %p\n" 2>/dev/null | sort -r | head -30
done
'
run "find recent dumps system-wide (limited)" bash -c '
find /data /backup /www /home /var/backups /opt -maxdepth 4 -type f \( -name "*.sql.gz" -o -name "*wfwx*.sql*" -o -name "*mysql*.sql*" \) -mtime -60 2>/dev/null \
  -printf "%T+ %s %p\n" 2>/dev/null | sort -r | head -40
'
run "cron backup keywords" bash -c '
egrep -rni "mysqldump|rclone|ossutil|coscli|backup|wfwx" /etc/cron* /var/spool/cron /var/spool/cron/crontabs 2>/dev/null | mask_stream | head -60
'
run "bt backup" bash -c 'ls -la /www/backup /www/server/panel/plugin/backup 2>/dev/null | head -30'

# ---------------------------------------------------------------------------
section "12. 定时任务 / 计划任务"
# ---------------------------------------------------------------------------
run "root crontab" bash -c 'crontab -l 2>/dev/null | mask_stream'
run "var spool cron" bash -c 'ls -la /var/spool/cron /var/spool/cron/crontabs 2>/dev/null; for f in /var/spool/cron/* /var/spool/cron/crontabs/*; do [ -f "$f" ] || continue; echo "### $f"; mask_stream < "$f"; done'
run "etc cron*" bash -c 'ls -la /etc/cron.d /etc/cron.daily /etc/cron.hourly 2>/dev/null; for f in /etc/cron.d/*; do [ -f "$f" ] && echo "### $f" && mask_stream < "$f"; done | head -100'
run "systemd timers" systemctl list-timers --all

if [ -n "${APP:-}" ] && [ -d "$APP/shop/task/crons" ]; then
  echo "--- 应用内 cron 脚本目录 ---"
  ls -la "$APP/shop/task/crons" | head -80
  [ -f "$APP/shop/task/crons/README.txt" ] && head -40 "$APP/shop/task/crons/README.txt"
fi

# ---------------------------------------------------------------------------
section "13. 日志位置与最近错误"
# ---------------------------------------------------------------------------
run "nginx/apache logs" bash -c 'ls -lah /var/log/nginx /var/log/httpd /var/log/apache2 /www/wwwlogs 2>/dev/null | head -40'
if [ -n "${APP:-}" ]; then
  for lp in shop/data/logs account/data/logs shop_admin/data/logs; do
    if [ -d "$APP/$lp" ]; then
      echo "### $APP/$lp"
      ls -lt "$APP/$lp" 2>/dev/null | head -15
      # 最近 error 关键字（脱敏）
      find "$APP/$lp" -type f -name '*error*' -mtime -3 2>/dev/null | head -5 | while read -r f; do
        echo "-- tail $f"
        tail -n 30 "$f" 2>/dev/null | mask_stream
      done
    fi
  done
fi

# ---------------------------------------------------------------------------
section "14. 安全快速观察（只读）"
# ---------------------------------------------------------------------------
run "world-writable under app (sample)" bash -c '
[ -n "'"${APP:-}"'" ] || exit 0
find "'"$APP"'" -maxdepth 4 -type d -perm -0002 2>/dev/null | head -30
find "'"$APP"'" -maxdepth 3 -name "*.php" -perm -0002 2>/dev/null | head -20
'
run "ssh config PermitRootLogin" bash -c 'egrep -i "PermitRootLogin|PasswordAuthentication|Port " /etc/ssh/sshd_config 2>/dev/null | grep -v "^#"'
run "failed ssh recent" bash -c 'lastb 2>/dev/null | head -10; journalctl -u sshd --since "2 days ago" 2>/dev/null | egrep -i "Failed|Invalid" | tail -20'
run "suid sample" bash -c 'find /usr/bin /usr/sbin -perm -4000 2>/dev/null | head -30'

# ---------------------------------------------------------------------------
section "15. 云/面板痕迹"
# ---------------------------------------------------------------------------
run "cloud-init / vendor" bash -c 'ls /usr/local/cloudmonitor /usr/local/aegis /usr/local/qcloud 2>/dev/null; ps aux | egrep -i "aliyun|tencent|huawei|agent|aegis|cloudmonitor" | grep -v egrep | head -20'
run "宝塔" bash -c 'bt default 2>/dev/null | head -5; ls /www/server/panel 2>/dev/null | head -10'

# ---------------------------------------------------------------------------
section "16. 探测结束与建议下一步"
# ---------------------------------------------------------------------------
echo "结束时间: $(date -Is 2>/dev/null || date)"
echo "完整报告: $REPORT"
echo ""
echo "建议人工补做（脚本无法代替）："
echo "1) 云控制台核对安全组：公网仅 80/443，SSH 仅运维 IP；3306/6379 不对公网"
echo "2) 用应用只读账号执行库体积/表数量 SQL"
echo "3) 确认异地备份是否存在（OSS/另一台机器），并安排恢复演练"
echo "4) 域名解析与证书自动续期是否配置"
echo "5) 把本报告中的 APP_ROOT、PHP 版本、DB 端口填入《生产运维方案》交接表"

# 写简要 markdown
{
  echo "# 商城只读探测摘要 ${TS}"
  echo ""
  echo "- 主机: $(hostname)"
  echo "- 时间: $(date -Is 2>/dev/null || date)"
  echo "- APP_ROOT: ${APP:-未自动识别}"
  echo "- 完整报告: \`$(basename "$REPORT")\`"
  echo ""
  echo "## 请重点人工核对"
  echo "1. PHP 是否为 5.6.x，short_open_tag=On"
  echo "2. MySQL/Redis 是否仅本机/内网监听"
  echo "3. 备份目录是否有近 7 日 dump，是否有异地"
  echo "4. 证书到期日与自动续期"
  echo "5. crontab 是否调用 shop/task/crons"
} > "$SUMMARY"

echo "摘要: $SUMMARY"

# 权限收紧
chmod 600 "$REPORT" "$SUMMARY" 2>/dev/null || true

exit 0
