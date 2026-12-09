# 测试环境（154.9.226.169）

| 组件 | 位置 |
|------|------|
| 应用代码 | `/home/wwwroot/mall-dev` |
| 访问 | http://154.9.226.169:8088/ |
| PHP | 5.6.40（remi）php-fpm `127.0.0.1:9056` |
| MySQL | 本机 `127.0.0.1:3307` → SSH 反向隧道 → 154 的 `127.0.0.1:3307` |
| Redis | `47.94.34.162:6379` |

## 测前必开：MySQL 隧道（在你电脑上）

```powershell
$env:OPS_SSH_PASS='<154 root 密码>'
$env:PYTHONUNBUFFERED='1'
python -u docs/ops/deploy/dev-env/mysql_reverse_tunnel.py
```

看到 `READY remote 127.0.0.1:3307 -> local 127.0.0.1:3307` 后再访问站点。关掉该窗口即断库。

## 配置说明

- `shop/configs/db.ini.php`：已是 `127.0.0.1:3307` / `wfwx`（与本机一致，勿提交生产密码变更）
- 154 上 `redis.ini.php` / `cache.ini.php` 已指向远程 Redis（仅服务器副本）

## 安全组

需放行 **8088** 到你的办公 IP（若外网打不开先查云安全组 / iptables）。

## 状态（2026-10-21）

- PHP 5.6.40 + Nginx `:8088` 已就绪；首页可返回 200。
- MySQL 隧道脚本：`mysql_reverse_tunnel.py`（测时需在本机保持运行）。
- Redis：`47.94.34.162:6379` 已从应用机连通。
- 代码目录：`/home/wwwroot/mall-dev`（未含 `docs/`、`uniapp/`、业务 `data`）。
