# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

PASS = os.environ['OPS_SSH_PASS']
APP = '/home/wwwroot/mall-dev'


def run(c, cmd, timeout=600):
    print('>>', cmd[:160], flush=True)
    _, o, e = c.exec_command(cmd, timeout=timeout)
    out = o.read().decode('utf-8', 'replace')
    err = e.read().decode('utf-8', 'replace')
    code = o.channel.recv_exit_status()
    if out:
        print(out[:4000], flush=True)
    if err:
        print('ERR', err[:1500], flush=True)
    return code, out, err


c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect('154.9.226.169', username='root', password=PASS, timeout=25,
          allow_agent=False, look_for_keys=False)

run(c, 'ls /opt/remi 2>/dev/null; which php56 php php-fpm 2>/dev/null; rpm -qa | grep -E "php56|php-fpm" | head', timeout=60)

# Install php56 packages (may take time)
run(c, '''
set -x
yum -y install php56-php-fpm php56-php-cli php56-php-mysqlnd php56-php-gd \
  php56-php-mbstring php56-php-xml php56-php-bcmath php56-php-mcrypt \
  php56-php-opcache php56-php-process php56-php-pdo php56-php-pecl-redis \
  2>&1 | tail -50
ls /opt/remi/php56/root/usr/sbin/php-fpm /opt/remi/php56/root/usr/bin/php 2>&1
/opt/remi/php56/root/usr/bin/php -v 2>&1 | head -3
''', timeout=900)

# short_open_tag + timezone
run(c, r'''
INI=/etc/opt/remi/php56/php.ini
[ -f $INI ] || INI=/opt/remi/php56/root/etc/php.ini
sed -i 's/^short_open_tag = Off/short_open_tag = On/' $INI
grep -q '^short_open_tag' $INI || echo 'short_open_tag = On' >> $INI
sed -i 's#^;date.timezone =.*#date.timezone = Asia/Shanghai#' $INI
grep short_open_tag $INI | head -2
''', timeout=30)

# fpm pool listen 9056, user www
run(c, r'''
id www 2>/dev/null || useradd -r -s /sbin/nologin www
CONF=/etc/opt/remi/php56/php-fpm.d/www.conf
[ -f $CONF ] || CONF=/opt/remi/php56/root/etc/php-fpm.d/www.conf
cp -a $CONF ${CONF}.bak.$(date +%s)
sed -i 's/^listen = .*/listen = 127.0.0.1:9056/' $CONF
sed -i 's/^user = .*/user = www/' $CONF
sed -i 's/^group = .*/group = www/' $CONF
sed -i 's/^;listen.allowed_clients = .*/listen.allowed_clients = 127.0.0.1/' $CONF
grep -E '^listen|^user|^group' $CONF
systemctl enable php56-php-fpm
systemctl restart php56-php-fpm
systemctl status php56-php-fpm --no-pager | head -15
ss -lnt | grep 9056 || netstat -lnt | grep 9056
''', timeout=60)

# nginx vhost
run(c, r'''
cat > /etc/nginx/conf/conf.d/mall-dev-8088.conf <<'EOF'
server {
    listen 8088;
    server_name _;
    root /home/wwwroot/mall-dev;
    index index.php index.html;

    access_log /etc/nginx/logs/mall_dev_access.log;
    error_log  /etc/nginx/logs/mall_dev_error.log;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9056;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
EOF
grep -n conf.d /etc/nginx/conf/nginx.conf | head
/etc/nginx/sbin/nginx -t
/etc/nginx/sbin/nginx -s reload || /etc/nginx/sbin/nginx
iptables -C INPUT -p tcp --dport 8088 -j ACCEPT 2>/dev/null || iptables -I INPUT -p tcp --dport 8088 -j ACCEPT
ss -lnt | egrep ':8088|:9056|:3307'
''', timeout=60)

run(c, 'chown -R www:www /home/wwwroot/mall-dev; mkdir -p /home/wwwroot/mall-dev/shop/data/{cache,logs,upload}; chmod -R 775 /home/wwwroot/mall-dev/shop/data', timeout=60)

# phpinfo smoke + index
run(c, 'echo "<?php phpinfo();" > /home/wwwroot/mall-dev/_phpinfo.php; curl -s --max-time 10 http://127.0.0.1:8088/_phpinfo.php | head -c 300; echo; curl -sI --max-time 10 http://127.0.0.1:8088/index.php | head -20', timeout=40)

# php cli db/redis quick
run(c, r'''
/opt/remi/php56/root/usr/bin/php -r '
$m=@new mysqli("127.0.0.1","wfwx","z3hrNypL2spfFn7S@&","wfwx",3307);
echo $m && !$m->connect_error ? "PHP_MYSQL_OK\n" : ("PHP_MYSQL_FAIL ".$m->connect_error."\n");
if(class_exists("Redis")){$r=new Redis();$r->connect("47.94.34.162",6379,3);$r->auth("20030615z");echo "PHP_REDIS ".$r->ping()."\n";} else {echo "NO_REDIS_EXT\n";}
'
''', timeout=30)

c.close()
print('FINISH_DONE', flush=True)
