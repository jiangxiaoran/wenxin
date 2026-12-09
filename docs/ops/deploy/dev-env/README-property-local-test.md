# 物业集成：本地自测 / 物业联调节奏

## 环境隔离（强制）

完整约定见：**[ENV-ISOLATION.md](../ENV-ISOLATION.md)**

| 顺序 | 环境 | 做什么 |
|------|------|--------|
| ① | **本地** `127.0.0.1:8080` + MySQL `3307/wfwx` | Open API 模拟器 + 后台验收，全部 PASS |
| ② | **测试站** `mall-dev` / `154:8088` | 增量部署；独立 client/密钥；物业联调 |
| ③ | **生产** 正式域名 + `wfwx`/`wfwx2` | 仅清单增量；禁止模拟器压测与开发种子 |

正式生产域名与正式库与本地/测试站**完全隔离**，禁止混配、混库、混目录。

---

## 本地自测清单（当前主战场）

### 数据库

在**本机** `wfwx`（3307）执行（按需）：

1. `docs/ops/sql/property/001_property_integration_tables.sql`
2. `002_seed_dev_client.sql`（仅本地/内网）
3. `003_seed_e2e_linked_member.sql`（可选，测发奖）
4. `004_admin_menu.sql`（后台菜单）
5. `005_seed_t03_t13.sql`（T03/T13）
6. `006_seed_robustness.sql`（健壮性套件）

> `002`～`006` **禁止**在生产库执行。

### 后台（浏览器）

- 打开本地 `administrator.php`，登录后：**设置 → 物业集成**
- 验收脚本见 `docs/ops/property-simulator/ADMIN-TEST.md`  
  （临时改本机 `passport_app_url` 时必须测完 restore）

### 本机商城进程

本地不是 8088（那是测试站）。PHP 内置服务器**单线程**：后台 `getUrl` 会 curl `shop_app_url`，通行证也要独立端口，否则会在 `__init__.php` curl 处卡到 15s 超时。本机约定：

| 服务 | 地址 | 用途 |
|------|------|------|
| 前台/后台 UI | http://127.0.0.1:8080 | 浏览器打开 |
| shop API | http://127.0.0.1:8081 | `shop_app_url`（后台内部调用） |
| 通行证 | http://127.0.0.1:8082 | `passport_app_url` |
| MySQL | 127.0.0.1:3307 / `wfwx` | |
| Redis（商城） | 127.0.0.1:6380 | |

```powershell
$php="C:\Users\zxr\tools\php-5.6.40\php.exe"
$root="q:\work\wenxin\code"
$router="$root\docs\ops\deploy\dev-env\php-builtin-router.php"
& $php -S 127.0.0.1:8080 -t $root $router
& $php -S 127.0.0.1:8081 -t $root $router
& $php -S 127.0.0.1:8082 -t $root $router
python docs\ops\property-simulator\_passport_local_toggle.py --apply
# 测完：python docs\ops\property-simulator\_passport_local_toggle.py --restore
```

模拟器看板 `base_url` **必须**为 `http://127.0.0.1:8080`。

### Open API / 模拟器

```text
cd docs/ops/property-simulator
python run_suite.py --report report-local.json
python web_server.py
```

计划：`TEST-PLAN.md`。密钥仅用本地种子 `property_dev_client`。

---

## 测试站（本地全绿后再做）

- [ ] 按 `changes/property-integration.md` 增量部署到 `mall-dev`
- [ ] 为目标站换**独立** `client_id` / `key_id` / secret（勿用 `dev_only_secret`）
- [ ] 配置 IP 白名单（如需）
- [ ] Base URL：`http://154.9.226.169:8088/open-api/property/v1`
- [ ] 小流量冒烟后，再把契约与样例交给物业

---

## 生产（测试站通过后再做）

- [ ] 目标站 `default` / `default2` 分波次，对应 `wfwx` / `wfwx2`
- [ ] 只执行 `001`（+ 需要的 `004`）；禁止开发种子
- [ ] 生产密钥全新；无模拟器压测
- [ ] 步骤见 `plans/property-integration-hot-deploy.md`
