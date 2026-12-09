# 商城生产环境只读探测

脚本：`mall-readonly-probe.sh`（**只读**，不改配置、不写库）

## 探测范围

| 章节 | 内容 |
|---|---|
| OS / 主机 | 发行版、CPU、内存、磁盘、inode、启动时间 |
| 网络 | IP、路由、监听端口、防火墙（对照安全组） |
| 进程服务 | nginx/apache/php-fpm/mysql/redis |
| PHP | 多版本探测、模块、`short_open_tag`、关键 php.ini |
| Web | nginx/apache 站点、`server_name`/`root`/证书路径、宝塔痕迹 |
| 代码根 | 自动找 `index.php` + `shop/configs`（ZeroPHP） |
| 配置 | `db/redis/global` 等**脱敏**摘录、`site_is_https` |
| MySQL | 版本/配置路径/监听端口；从 ini 解析 host/port/库名（密码打码） |
| Redis | 6379/6380、配置 bind/port |
| SSL | Let’s Encrypt / 面板证书到期；按域名握手探测 |
| 备份 | `/data/backup`、`/www/backup`、近期 `.sql.gz`、cron 中的 mysqldump |
| 定时任务 | crontab、`shop/task/crons` |
| 日志 | nginx/应用 `data/logs` 最近错误（脱敏） |
| 安全观察 | 目录可写、SSH 配置摘要、云监控/宝塔痕迹 |

## 线上用法

```bash
# 上传到服务器后
chmod +x mall-readonly-probe.sh

# 推荐用 sudo（可读更多日志/cron）；仍保持只读
sudo ./mall-readonly-probe.sh

# 若已知网站目录
sudo ./mall-readonly-probe.sh /www/wwwroot/你的站点目录

# 或
sudo APP_ROOT=/www/wwwroot/xxx ./mall-readonly-probe.sh
```

生成文件（当前目录，权限 600）：

- `mall-probe-时间戳.txt` — 完整报告  
- `mall-probe-时间戳-summary.md` — 摘要  

把 `.txt` 拉回本地即可对照《生产运维方案》填交接表。

## 注意

1. 报告含内网拓扑与路径，**勿发到公开群**；传完可删服务器上的报告。  
2. 数据库若需表体积，按报告末尾提示用应用账号**手工**执行只读 SQL（脚本不会要求你写入密码）。  
3. Windows 主机不适用本 bash；若为 Windows，说明后再补 PowerShell 版。  
4. 外连公网 IP 探测失败可忽略（防火墙禁止出站时正常）。
