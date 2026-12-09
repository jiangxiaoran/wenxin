# 正式双站探测解读（2026-10-21 09:21 / 09:22）

| 报告 | 站点目录 | 对应域名 |
|---|---|---|
| `mall-probe-20261021-092154.txt` | `/home/wwwroot/default` | **www.wenxinkj.top** |
| `mall-probe-20261021-092231.txt` | `/home/wwwroot/default2` | **shop.wenxinkj.top** |

主机、系统栈与上次相同（CentOS7 / Nginx1.18 / PHP5.6.40 / MySQL5.5.62 / Redis·Memcached 本机）。以下只写**相对 backup0519 扫错之后的新结论**。

---

## 1. 双站对照

| 项 | default（www） | default2（shop） |
|---|---|---|
| 框架版本 | ZeroPHP **4.5.43** | ZeroPHP **4.5.43** |
| 数据库 | **`wfwx`** @ 127.0.0.1:3306 用户 wfwx | **`wfwx2`** @ 127.0.0.1:3306 用户 wfwx |
| Redis | 127.0.0.1:6379（同机，配置里有密码） | 同左（各自 ini，需确认是否同 db index） |
| `site_is_https` | **1** | **1** |
| URL 脏数据 | `passport_app_url` / `shop_app_url` 为 **`https//www...`**（缺冒号） | **`https//shop...`**（同样缺冒号） |
| `shop/data` | **约 67G**（upload≈51G，**logs≈16G**） | **约 38G**（upload≈37G，logs≈991M） |
| 业务日志活跃 | `crontab.log` **今日仍在写**（约 9.8MB，09:21） | `crontab.log` 停在 6 月；`default.log`≈**462MB** 且今日在写 |
| 部署方式 | `.svn`，无 `.git` | 无 `.git`（未见 `.svn` 列出） |
| 配置权限 | 多处 **777**（含 db/redis/global） | 同左 |

结论：**两套独立商城实例 + 两个库（wfwx / wfwx2）**，共用一台机、一套 PHP/Nginx/MySQL/Redis。运维时不要混目录、混库。

---

## 2. 仍成立的 P0（正式站确认后更严重）

### 2.1 磁盘

- `/` ~94%、`/home/wwwroot` ~89%（与上次一致）。
- **www 站日志约 16G**（`/home/wwwroot/default/shop/data/logs`）——优先清理/轮转这里，比动业务 upload 更安全。
- www upload≈51G、shop upload≈37G，另有 `backup0519` 占空间，建议评估归档。

### 2.2 备份

- 两份报告仍**未发现**近期 `.sql.gz` / 备份 cron。  
- **必须立刻**对 `wfwx` 与 `wfwx2` 做日备 + 异地。

### 2.3 定时任务

- 系统 `/var/spool/cron/root` 仍几乎为空（88 字节）。  
- 但 **www 的 `crontab.log` 今日有写入** → 说明有进程在打 cron 脚本（可能是别的用户 crontab、面板任务，或外部调度）。  
- **必查**：

```bash
crontab -l
crontab -u www -l
crontab -u mysql -l
ls -la /var/spool/cron/
grep -r "task/crons" /etc/cron* /var/spool/cron 2>/dev/null
```

弄清「谁在调、调的是 www 还是 shop 域名」。

### 2.4 配置缺陷（两站都有）

- `https//` 缺少 `:`，可能导致内部跳转/回调拼错 URL。建议改为 `https://`（改前先备份 ini，低峰验证登录与支付）。

### 2.5 证书

- 路径仍是 `/etc/nginx/cert/wenxinkj.top.pem`；报告仍未打出到期日。请手工：

```bash
openssl x509 -in /etc/nginx/cert/wenxinkj.top.pem -noout -dates -subject
```

---

## 3. 其它注意

| 项 | 说明 |
|---|---|
| PHP `short_open_tag` | 报告里仍未打印 `php -i` 该项；请执行：`/usr/local/php/bin/php -i \| grep short_open_tag` |
| MySQL `*:3306` | 仍全网卡监听；靠 iptables DROP；建议 bind 127.0.0.1 + 核安全组 |
| SSH | root+密码、扫号多（与上次同） |
| SVN :3690 | 公网监听，建议收紧 |
| 权限 777 | 配置与代码可写面过大，中期应收紧 |
| Redis 密码 | 报告脱敏不完全，**勿把探测原文发到公开群**；必要时轮换密码 |

---

## 4. 运维对象清单（以后以这个为准）

| 用途 | 路径 / 资源 |
|---|---|
| 主站代码 | `/home/wwwroot/default` |
| 副站代码 | `/home/wwwroot/default2` |
| 主站库 | MySQL `wfwx` |
| 副站库 | MySQL `wfwx2` |
| 证书 | `/etc/nginx/cert/wenxinkj.top.*` |
| 历史备份目录 | `/home/wwwroot/backup0519`（非线上 root，可评估迁走） |
| Nginx 站点 | `/usr/local/nginx/conf/vhost/443.conf`、`443-shop.conf` |

---

## 5. 建议本周动作（最短路径）

1. **清日志**：先处理 `default/shop/data/logs`（16G）与过大 `default.log`，腾出磁盘。  
2. **查清 crontab 真正配置位置**，保证订单/结算任务指向正确域名。  
3. **备份 `wfwx` + `wfwx2`** 并做一次恢复验证。  
4. **修 `https//` → `https://`**（两站 global.ini）。  
5. **查证书到期 + SSH 收紧**。  

需要的话，下一步可以直接给你「只读安全的日志清理命令清单」（先 `du`/`ls` 再删，避免误删 upload）。
