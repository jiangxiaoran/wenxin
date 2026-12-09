#!/bin/bash
# 在 154.9.226.169 上执行：PHP5.6 + 目录 + nginx 测试站
set -e
APP_ROOT=/home/wwwroot/mall-dev
PHP_FPM_SOCK=/tmp/php-cgi-56.sock

echo "== sshd AllowTcpForwarding =="
grep -E '^(AllowTcpForwarding|GatewayPorts)' /etc/ssh/sshd_config || true
if ! grep -q '^AllowTcpForwarding yes' /etc/ssh/sshd_config; then
  sed -i 's/^#\?AllowTcpForwarding.*/AllowTcpForwarding yes/' /etc/ssh/sshd_config || true
  grep -q '^AllowTcpForwarding yes' /etc/ssh/sshd_config || echo 'AllowTcpForwarding yes' >> /etc/ssh/sshd_config
  systemctl reload sshd || service sshd reload || true
fi

echo "== install php56 from remi =="
if ! command -v php56 >/dev/null 2>&1 && ! [ -x /usr/bin/php56 ]; then
  yum -y install epel-release yum-utils || true
  if [ ! -f /etc/yum.repos.d/remi.repo ]; then
    yum -y install https://rpms.remirepo.net/enterprise/remi-release-7.rpm || true
  fi
  yum-config-manager --enable remi-php56 || true
  # remi php56 package names
  yum -y install php56 php56-php-fpm php56-php-cli php56-php-mysqlnd php56-php-gd \
    php56-php-mbstring php56-php-xml php56-php-bcmath php56-php-mcrypt php56-php-opcache \
    php56-php-process php56-php-pdo php56-php-pecl-redis php56-php-pecl-memcached \
    2>&1 | tail -40
fi

# fallback: remi php56 path
PHP_BIN=$(command -v php56 || true)
FPM_BIN=$(command -v php56-php-fpm || true)
if [ -z "$PHP_BIN" ] && [ -x /opt/remi/php56/root/usr/bin/php ]; then
  PHP_BIN=/opt/remi/php56/root/usr/bin/php
fi
if [ -z "$FPM_BIN" ] && [ -x /opt/remi/php56/root/usr/sbin/php-fpm ]; then
  FPM_BIN=/opt/remi/php56/root/usr/sbin/php-fpm
fi

if [ -z "$PHP_BIN" ]; then
  echo "PHP56 install failed, try scl or lnmp later"
  $PHP_BIN -v || true
else
  $PHP_BIN -v
  $PHP_BIN -m | tr '\n' ' '; echo
fi

# short_open_tag
INI_DIR=/etc/opt/remi/php56
if [ -d "$INI_DIR" ]; then
  for f in "$INI_DIR/php.ini" /opt/remi/php56/root/etc/php.ini; do
    [ -f "$f" ] || continue
    sed -i 's/^short_open_tag = Off/short_open_tag = On/' "$f" || true
    grep -q '^short_open_tag' "$f" || echo 'short_open_tag = On' >> "$f"
    sed -i 's/^;date.timezone =.*/date.timezone = Asia\/Shanghai/' "$f" || true
  done
fi

systemctl enable php56-php-fpm 2>/dev/null || true
systemctl restart php56-php-fpm 2>/dev/null || service php56-php-fpm restart 2>/dev/null || true

mkdir -p "$APP_ROOT" /opt/mall-dev
id www >/dev/null 2>&1 || useradd -r -s /sbin/nologin www || true

echo "== nginx vhost :8088 =="
NGX_BIN=/etc/nginx/sbin/nginx
NGX_CONF_D=/etc/nginx/conf/conf.d
mkdir -p "$NGX_CONF_D"
cat > "$NGX_CONF_D/mall-dev-8088.conf" <<EOF
server {
    listen 8088;
    server_name _;
    root $APP_ROOT;
    index index.php index.html;

    access_log /etc/nginx/logs/mall_dev_access.log;
    error_log  /etc/nginx/logs/mall_dev_error.log;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \\.php\$ {
        fastcgi_pass 127.0.0.1:9056;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~* /shop/data/ {
        deny all;
    }
}
EOF

# php-fpm listen 9056
FPM_WWW=/etc/opt/remi/php56/php-fpm.d/www.conf
if [ -f "$FPM_WWW" ]; then
  sed -i 's/^listen = .*/listen = 127.0.0.1:9056/' "$FPM_WWW"
  sed -i 's/^;listen.allowed_clients/listen.allowed_clients/' "$FPM_WWW" || true
  sed -i 's/^user = .*/user = www/' "$FPM_WWW" || true
  sed -i 's/^group = .*/group = www/' "$FPM_WWW" || true
  systemctl restart php56-php-fpm || true
fi

$NGX_BIN -t && $NGX_BIN -s reload || $NGX_BIN

iptables -C INPUT -p tcp --dport 8088 -j ACCEPT 2>/dev/null || iptables -I INPUT -p tcp --dport 8088 -j ACCEPT || true

echo "SETUP_APP_DONE"
ss -lnt | egrep ':8088|:9056|:3307' || netstat -lnt | egrep ':8088|:9056|:3307' || true


$env:OPS_SSH_PASS='<154密码>'
$env:PYTHONUNBUFFERED='1'
python -u docs/ops/deploy/dev-env/mysql_reverse_tunnel.py