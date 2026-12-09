# 商城完整测试机（T 档 · 新）

> **自 2026-11-23 起**：商城系统完整测试统一在本机完成。旧 `mall-dev`/`154.9.226.169:8088` 仅作历史参考，新联调/验收默认指向本机。

| 项 | 值 |
|----|-----|
| 用途 | T 档：部署验证 + 商城完整功能测试（非生产） |
| 公网 IP | `60.205.148.114` |
| SSH | `root@60.205.148.114`（密码**勿写入仓库**；本机私密见 `docs/ops/deploy/dev-env/.secrets.local`） |
| 站点目录（对齐生产） | `/home/wwwroot/default` → 库 `wfwx`；`/home/wwwroot/default2` 占位（待 `wfwx2`） |
| HTTP | `http://60.205.148.114/`（default :80）；default2 预留 `:8080` |
| MySQL | `127.0.0.1:3306` / 库 `wfwx` / 用户 `wfwx`（与本机开发账号同口令便于联调；**仅测站**） |
| SQL 源 | `/home/db/wfwx.sql`（已导入，约 549 表） |
| Redis | `127.0.0.1:6380`（与 `cache.ini.php` 一致） |
| PHP | 5.6.40（remi php56-fpm → `127.0.0.1:9056`） |
| Nginx | 系统 nginx 1.20；vhost `/etc/nginx/conf.d/mall-default.conf`（上传体 `client_max_body_size 20m`，见 `docs/ops/deploy/nginx/mall-upload-body-size.snippet`） |

## 与生产对照

| | 生产 P | 本测试机 T |
|--|--------|------------|
| default | `/home/wwwroot/default` + `wfwx` | 同路径 + 独立 `wfwx` |
| default2 | `/home/wwwroot/default2` + `wfwx2` | 目录已建；**尚无 wfwx2 库/程序包** |
| 域名 | www / shop | 先用 IP；可再绑测试域名 |

## Agent / 脚本约定

- 用户说「测站 / 测试服务器 / 完整测试机」→ **本机 `60.205.148.114`**，不是 `154.9.226.169`
- 默认探测仍先本地 L；明确要求测站时再连本机
- **禁止**把本机当生产；**禁止**对本机跑生产密钥或对生产跑本机种子
- 发版节奏仍：L → **本 T** → P；改动清单目标站写 `default`（测站路径同生产）时注明先发 T

## 已装栈（2026-11-23）

- CentOS 7 + MariaDB 5.5.68 + Nginx + Redis + PHP 5.6.40
- 代码：本地仓库同步至 `/home/wwwroot/default`（排除 `docs/`、`uniapp/`、`shop/data/upload` 等）
- 冒烟：`http://60.205.148.114/index.php` → HTTP 200（商城首页）
- **库内 URL 已改指向本机**（原 dump 自 UAT `139.196.205.72/wenxin_uat`）：`passport_app_url` / `shop_app_url` 及 `account/admin/shop_base_config` 中的站点 URL；`global.ini.php` passport/shop 同指向本机
- 后台入口：`http://60.205.148.114/administrator.php` → 本机 `account.php` 登录页（静态 CSS/JS 本机 200）
- **2026-11-23 已执行 SQL（测站 `wfwx`）**：物业 `001/004/007/008/012/015`；上门服务 `001/002` + 演示目录种子 `003`；菜单 91000「物业集成」、92000「服务中心」已入库并清缓存
- **2026-11-23 物业业务数据已从本机 3307 同步**：`api_client`2 / `community_map`12 / `points_rule`5 / `member_community`47 / `point_event`167；渠道 1001/1003 + 等级 6/7；`bind_outbound.json` 已拷到测站

## 上门服务迭代（跟踪）

业务改动与 T→P 拷贝清单：**`docs/ops/deploy/changes/home-service-mvp.md`**（含迭代记录、T 部署日志、生产 P 待办）。测站同步前：**`smoke_gate.py`**。

## 待补

- [ ] `wfwx2.sql` + default2 程序（副站完整测）
- [ ] 上传资源 / 图片（当前无 `shop/data/upload` 大包，图链可能 404）
- [ ] 测试域名 + HTTPS（可选）
- [ ] 安全组长期策略、root 改密钥登录
