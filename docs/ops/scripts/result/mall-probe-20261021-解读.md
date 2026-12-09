# 线上探测解读（2026-10-21）

依据：`mall-probe-20261021-090637.txt`  
云主机：阿里云 ECS（主机名 `iZ2ze2p4ob41x9b6tmifj3Z`，公网约 `47.95.68.20`，内网 `172.27.125.7`）

---

## 0. 先纠正：脚本选错了「运行目录」

| 路径 | 角色 |
|---|---|
| **`/home/wwwroot/default`** | **正式站** `www.wenxinkj.top`（nginx root） |
| **`/home/wwwroot/default2`** | **正式站** `shop.wenxinkj.top`（nginx root） |
| `/home/wwwroot/backup0519` | **备份目录名**（脚本误选为 APP_ROOT）；含 `.svn`、大量 upload |

后续核对配置、cron、日志，请以 **`default` / `default2`** 为准，不要只看 `backup0519`。

建议补跑一次：

```bash
sudo ./mall-readonly-probe.sh /home/wwwroot/default
# 如需再探第二站
sudo ./mall-readonly-probe.sh /home/wwwroot/default2
```

---

## 1. 环境画像（可用）

| 项 | 现状 |
|---|---|
| OS | CentOS 7（已 EOL，中长期要规划换代） |
| 运行时长 | 约 43 天（最近重启 2026-09-07） |
| 规格 | 8 vCPU / 30G 内存 / 磁盘 100G(`/`) + 200G(`/home/wwwroot`) |
| Web | Nginx 1.18.0（LNMP1.7 风格，`/usr/local/nginx`） |
| PHP | **5.6.40** + php-fpm（`/usr/local/php`），含 Zend Guard、redis、memcached、pdo_mysql |
| MySQL | **5.5.62**，端口 **3306**，数据目录 `/usr/local/mysql/var`，库名/用户 **wfwx**（连 127.0.0.1） |
| Redis | **127.0.0.1:6379**（本机） |
| Memcached | **127.0.0.1:11211** |
| 云安全 | 阿里云安骑士 / 云助手在跑 |
| 部署痕迹 | SVN（`svnserve :3690`、目录 `.svn`），非 Git 发布 |

域名与证书路径（nginx）：

- `www.wenxinkj.top` → `/home/wwwroot/default`，证书 `/etc/nginx/cert/wenxinkj.top.pem|.key`
- `shop.wenxinkj.top` → `/home/wwwroot/default2`，同一套证书  
- HTTP 80 默认站 root 也是 `/home/wwwroot/default`

`backup0519` 上 `site_is_https => 1`（正式站需再确认）；`shop_app_url` 仍见残缺 `https//` 风险，正式目录也要查。

框架版本（备份目录读到）：ZeroPHP **4.5.31**（本地仓库曾标 4.5.43，以线上为准）。

---

## 2. 风险清单（按优先级）

### P0 — 马上处理

1. **磁盘告急**  
   - `/` **94%**（剩约 6.4G）  
   - `/home/wwwroot` **89%**（剩约 21G）  
   - `backup0519/shop/data/upload` 约 **37G**；日志 `default.log` 曾达约 **166MB+** 量级（在备份目录）  
   → 清理日志/旧备份/上传垃圾，否则随时写满挂站。

2. **未见有效 MySQL 备份**  
   - 常见备份目录与 `*.sql.gz` **未扫到**  
   - crontab 中无 mysqldump/rclone 痕迹  
   → 按运维方案立刻建「日备 + 异地 + 月恢复演练」。

3. **业务定时任务很可能没在跑**  
   - `/var/spool/cron/root` 仅 **88 字节**（内容未打出有效 curl 任务）  
   - `shop/task/crons` 脚本在，但 README 里的 `curl` 任务**未见写入系统 crontab**  
   → 登录后执行 `crontab -l`，对照 README 核对订单状态/结算等是否配置在 **default 域名**上。

### P1 — 本周处理

4. **MySQL 监听 `*:3306`**  
   - 本机 iptables 有 DROP 3306（好）  
   - 仍建议改 `bind-address=127.0.0.1`，并核阿里云安全组未放行 3306。

5. **SSH 暴露面大**  
   - `PermitRootLogin yes` + `PasswordAuthentication yes`  
   - 日志大量扫号/撞库（root/admin/ubuntu…）  
   → 安全组限制 22 来源 IP；改密钥登录、禁密码、考虑改端口或跳板。

6. **证书到期未读出**  
   - 证书路径已知，但本次 openssl/certbot 未打出到期日  
   → 立刻执行：  
     `openssl x509 -in /etc/nginx/cert/wenxinkj.top.pem -noout -dates -subject`  
   - 确认是否自动续期；无则按运维方案上监控+续期。

7. **公网还开着 SVN `*:3690`**  
   → 不需要则关服务或安全组禁止；需要则仅内网/白名单。

### P2 — 计划改进

8. CentOS 7 / MySQL 5.5 / PHP 5.6 均为过时栈，安全补丁依赖系统与阿里云防护。  
9. 大量目录 `777`、PHP 可写风险高。  
10. `backup0519` 占盘且命名像冷备份，理清是否可归档到异地后删除本地副本。  
11. Redis/Memcached 仅本机监听（好）；继续保持不对公网。  
12. iptables 放行 22/80/443、DROP 3306/6379/11211（方向正确）；仍以**云安全组**为准再核一遍。

---

## 3. 与运维方案对照（交接表可直接填）

| 交接项 | 探测结论 |
|---|---|
| 云厂商/主机 | 阿里云 ECS，公网 47.95.68.20 |
| 代码根（正式） | `/home/wwwroot/default`、`/home/wwwroot/default2` |
| PHP | 5.6.40 @ `/usr/local/php`（`short_open_tag` 需在正式站再 `php -i` 确认） |
| Web | Nginx 1.18 `/usr/local/nginx` |
| DB | MySQL 5.5.62，`127.0.0.1:3306`，库 `wfwx` |
| Redis | `127.0.0.1:6379` |
| 证书 | `/etc/nginx/cert/wenxinkj.top.*`（到期日待补） |
| 备份 | **当前未见** → 必建 |
| Cron | **系统 crontab 疑似空** → 必核 |
| 域名 | www / shop `.wenxinkj.top` |

---

## 4. 建议你马上在服务器执行的 5 条命令

```bash
# 1) 证书到期
openssl x509 -in /etc/nginx/cert/wenxinkj.top.pem -noout -dates -subject

# 2) 真正的 crontab
crontab -l; cat /var/spool/cron/root

# 3) 正式站配置关键项（脱敏自己看）
grep -E "site_is_https|shop_app_url|passport_app_url" /home/wwwroot/default/shop/configs/global.ini.php

# 4) PHP short_open_tag
/usr/local/php/bin/php -i | grep -i short_open_tag

# 5) 磁盘谁占空间
du -xh /home/wwwroot --max-depth=2 | sort -h | tail -20
df -h
```

库体积（交互输入密码，勿贴到聊天）：

```bash
mysql -h127.0.0.1 -P3306 -uwfwx -p -e "SELECT VERSION(); SELECT table_schema, ROUND(SUM(data_length+index_length)/1024/1024,2) MB FROM information_schema.tables WHERE table_schema='wfwx' GROUP BY 1;"
```

---

## 5. 一句话结论

线上是 **阿里云 CentOS7 + LNMP（Nginx1.18 / PHP5.6.40 / MySQL5.5）双站点（www + shop）**；Redis/Memcached 本机绑定、iptables 挡了库缓存端口，方向正确。  
当前最大隐患是：**磁盘将满、看不到数据库备份、业务 crontab 很可能未配置**；且脚本扫到的 `backup0519` **不是** nginx 正在服务的代码根，正式运维对象应是 **`default` / `default2`**。
