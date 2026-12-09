# 物业 × 商城集成 · 无感（热）部署计划

| 项 | 内容 |
|----|------|
| 依据清单 | `docs/ops/deploy/changes/property-integration.md` |
| 本地验收 | 模拟器 T01–T16 + 异常边界已绿（2026-10-21） |
| 部署原则 | **增量拷贝**；**不整包覆盖**；**不覆盖 ini / data**；PHP 业务文件可无重启热更 |
| 日期 | 2026-10-22 |

---

## 1. 目标与分期

| 波次 | 目标 | 库 | 是否对物业开放 API | 说明 |
|------|------|-----|-------------------|------|
| **A** | 测试站 `mall-dev`（`/home/wwwroot/mall-dev`，`:8088`） | 测试库（与 154 隧道/本机约定一致） | **联调当天才开放** | 先发代码+SQL+nginx，密钥用联调专用，勿用本地 `dev_only_secret` |
| **B** | 生产主站 `default` → www | `wfwx` | 业务确认后再开 | 与小程序/主站域名绑定评估后执行 |
| **C** | 生产副站 `default2` → shop | `wfwx2` | 按需 | **TOUCH 必须以线上文件为基线合并**，禁止本地整文件盖掉 |

同一波次内：**一次只打一个站点、一个库**，禁止混目录混库。

---

## 2. 无感热部署说明（能做什么、不能做什么）

### 2.1 可以做到「业务无感」的部分

| 动作 | 是否需要重启 Nginx/php-fpm | 说明 |
|------|---------------------------|------|
| 增量拷贝 NEW `.php` / 后台视图 | **否** | 下一请求即走新代码 |
| 覆盖已备份的 TOUCH `.php`（合并后） | **否** | 同上 |
| 执行建表 SQL `001` | **否** | 与 Web 进程无关；窗口选低峰即可 |
| 插入菜单 `004`、登记 API client | **否** | 纯数据 |
| 后台配置小区映射 / 积分规则 | **否** | 运营配置 |

### 2.2 需要 reload（仍属「轻量无感」，非 stop）

| 动作 | 操作 | 说明 |
|------|------|------|
| 新增 nginx `location /open-api/property/v1/` | `nginx -t && nginx -s reload` | **reload 不断连接**；仅该 location 增量并入，勿整文件覆盖 conf |
| （可选）确认 OPcache | 若生产关闭了 `validate_timestamps`，拷贝后执行一次 `php-fpm reload` | 常见默认会按 mtime 失效，多数环境**不必** |

### 2.3 明确不要做的事

- 不要 `systemctl restart nginx` / `kill -9 php-fpm`（无必要）。
- 不要 rsync 整站、不要带 `shop/data`、`shop_admin/data`、`account/data`。
- 不要覆盖任何 `*config*.ini.php`、`cache.ini.php`、`redis.ini.php`、`global.ini.php`、`db.ini.php`。
- 不要把本地 `docs/`、`property-simulator`、`002/003/005` 开发种子当生产发布物。
- 生产 **禁止** 使用 `dev_only_secret_change_me`。

---

## 3. 发布物清单（按站点根相对路径）

### 3.1 NEW（可直接拷贝，目录不存在则先 `mkdir -p`）

```
shop/modules/property/lib/
shop/modules/property/services/
shop/open-api/property/v1/index.php
shop_admin/controllers/Property/ChannelCtl.php
shop_admin/controllers/Property/ManageCtl.php
shop_admin/views/default/Property/Manage/
```

### 3.2 TOUCH_EXISTING（先备份线上 → 以线上为基线合入本地改动）

| 文件 | 改动要点 |
|------|----------|
| `account/controllers/Connect/WeixinCtl.php` | 登录成功调用 `PropertyLoginHook` |
| `shop_admin/controllers/Base/OuterCtl.php` | 保存渠道时校验 `channel_code` 唯一 |

> **default2**：先 `diff` 线上 vs 本地，冲突按线上语义保留，再手工合入物业相关片段。

### 3.3 小程序（与 Web 热更解耦，单独发版）

| 文件 | 说明 |
|------|------|
| `uniapp/common/propertyChannel.js` | NEW |
| `uniapp/App.vue`、`uniapp/pages/index/index.vue` | TOUCH scene |

Web Open API / 后台可先上；小程序码扫码入库等 uniapp 发版后再验。

### 3.4 仅在目标库执行（不上业务目录）

| SQL | 环境 |
|-----|------|
| `docs/ops/sql/property/001_property_integration_tables.sql` | 测试 / 生产 **必做** |
| `004_admin_menu.sql` | 测试 / 生产 **必做**（菜单） |
| `002` / `003` / `005` | **仅本地或内网联调**；生产禁用 |

### 3.5 不上线

- `docs/**`、`docs/ops/property-simulator/**`
- 本地 `php.ini`、本机 PHP 内置路由脚本

---

## 4. 推荐时间窗与角色

| 角色 | 职责 |
|------|------|
| 运维 | 备份、rsync/scp、nginx -t/reload、回滚文件 |
| 研发 | TOUCH 合并确认、冒烟脚本、API client 登记 |
| 业务/运营 | 小区映射、规则开关、联调密钥交接（不对物业发开发种子） |

建议：波次 A 可工作时间；波次 B/C 选业务低峰（如凌晨），SQL + 文件 + reload 预计 **15～30 分钟**（含冒烟）。

---

## 5. 波次操作手册（可勾选）

下列以 **单一目标站** 为例；换站时替换 `SITE_ROOT` 与库名。

### 约定变量

```bash
# 示例：测试站
SITE_ROOT=/home/wwwroot/mall-dev
BACKUP_DIR=/home/backup/property-$(date +%Y%m%d%H%M)
# 生产主站则 SITE_ROOT=/home/wwwroot/default ，库 wfwx
# 生产副站则 SITE_ROOT=/home/wwwroot/default2 ，库 wfwx2
```

### 步骤 0 — 冻结与确认

- [ ] 确认本波次目标站 / 库（只勾选一个）
- [ ] 确认本地验收基线仍有效（或复跑模拟器核心用例）
- [ ] 确认本波次 **是否** 对物业开放外网 API（默认否：可先不配公网白名单）

### 步骤 1 — 备份（必须）

```bash
mkdir -p "$BACKUP_DIR"
# TOUCH 必备
cp -a "$SITE_ROOT/account/controllers/Connect/WeixinCtl.php" "$BACKUP_DIR/"
cp -a "$SITE_ROOT/shop_admin/controllers/Base/OuterCtl.php" "$BACKUP_DIR/"
# 若目标已有 property 目录（回滚用）
[ -d "$SITE_ROOT/shop/modules/property" ] && cp -a "$SITE_ROOT/shop/modules/property" "$BACKUP_DIR/"
[ -d "$SITE_ROOT/shop/open-api/property" ] && cp -a "$SITE_ROOT/shop/open-api/property" "$BACKUP_DIR/"
# nginx 片段备份（路径按实机）
# cp -a /etc/nginx/conf.d/xxx.conf "$BACKUP_DIR/"
```

- [ ] 备份目录路径记入发布记录

### 步骤 2 — 数据库（目标库，无感）

```bash
# 在跳板/有权限机器上对【目标库】执行
mysql ... < docs/ops/sql/property/001_property_integration_tables.sql
mysql ... < docs/ops/sql/property/004_admin_menu.sql
```

- [ ] `SHOW TABLES LIKE 'shop_property%';` 表存在
- [ ] `admin_base_menu` 可见 `menu_id` 91000～91005
- [ ] **不要** 执行 002/003/005 到生产

生产 API 客户端：用后台或 SQL **单独插入** `shop_property_api_client`（强随机 secret、`ACTIVE`、按需 `allowed_ips`）。

### 步骤 3 — 增量代码（无重启）

```bash
# 在发布机：仅同步清单路径（示例 rsync，exclude 配置与 data）
rsync -av --relative \
  ./shop/modules/property \
  ./shop/open-api/property \
  ./shop_admin/controllers/Property \
  ./shop_admin/views/default/Property \
  user@host:"$SITE_ROOT/"
```

TOUCH：

1. 从 `$BACKUP_DIR` / 线上拉当前 `WeixinCtl.php`、`OuterCtl.php`
2. 合入物业相关改动（或已合并好的补丁）
3. 再拷回 `$SITE_ROOT`

- [ ] NEW 目录权限与站点 www 用户一致（如 `chown -R www:www ...`）
- [ ] `head` 确认 TOUCH 文件为明文 PHP（注意 Zend Guard 编码文件勿误覆盖）

### 步骤 4 — Nginx location（仅首次或变更时 reload）

将 `docs/ops/deploy/nginx/open-api-property.conf.example` **片段**并入该站 `server{}`：

- `SCRIPT_FILENAME` 指向 `$SITE_ROOT/shop/open-api/property/v1/index.php`
- `fastcgi_pass` 与现网 php-fpm 一致（测试站曾用 `127.0.0.1:9056`，生产以实机为准）

```bash
nginx -t && nginx -s reload
```

- [ ] `nginx -t` 通过
- [ ] reload 成功
- [ ] **未** restart

若 location 已在上波次加过且无改动：**跳过本步**。

### 步骤 5 — 业务配置（后台，无感）

登录目标站后台 → **设置 → 物业集成**：

- [ ] 小区映射：`MAPPED` + 正确 `mall_community_id`
- [ ] 积分规则：`enabled`、积分/元（与契约一致；本地验收为 10 分/元）
- [ ] API client 已登记且密钥已交接到位（联调/生产各自一套）

### 步骤 6 — 冒烟（发布当场）

**健康检查（免鉴权）：**

```text
GET https://<域名或IP:端口>/open-api/property/v1/health
→ code=SUCCESS
```

**鉴权冒烟（用本波次 client，可用模拟器改 base_url）：**

| 检查 | 预期 |
|------|------|
| `communities/sync` | SUCCESS |
| 未知手机号 `members/sync` | `PENDING_VERIFICATION`（不建号） |
| 未关联会员缴费 | `MEMBER_NOT_LINKED` |
| 请求带 `points` 字段 | `400 INVALID_ARGUMENT` |
| 已关联 + 映射小区缴费 | `GRANTED`，积分按规则 |
| 同 `event_id` 重放 | 不重复加分 |
| 后台「缴费事件」 | 能看到对应 `event_id` |
| 后台「会员关联」 | PENDING / LINKED / CONFLICT 可见 |

- [ ] 核心冒烟通过并截图/记入发布记录  
- [ ] （可选）模拟器 `--only EX00,T01,T06,T10` 打目标 Base URL

### 步骤 7 — 对物业开放（单独门禁，可晚于代码发布）

- [ ] 正式 `client_id` / `key_id` / `secret`（非开发种子）
- [ ] IP 白名单（如需要）
- [ ] Base URL + 契约 + 签名样例交接
- [ ] 约定重试：超时/`ACCEPTED` 用同 `event_id`；`AUTH_FAILED`/`EVENT_ID_CONFLICT` 不盲目重试

---

## 6. 回滚（仍尽量无感）

### 6.1 代码回滚

```bash
# 恢复 TOUCH
cp -a "$BACKUP_DIR/WeixinCtl.php" "$SITE_ROOT/account/controllers/Connect/"
cp -a "$BACKUP_DIR/OuterCtl.php" "$SITE_ROOT/shop_admin/controllers/Base/"
# 若需下线整模块：移走或恢复备份的 property 目录
# nginx：恢复 conf 后 nginx -t && nginx -s reload
```

- PHP 文件恢复后 **无需 restart**；nginx 仅改 conf 时 reload。

### 6.2 数据库

- **优先不回滚表**：空表/无业务写入可保留。
- 必须撤表时再用 `001_property_integration_tables_rollback.sql`（**先确认无积分流水依赖**）。
- 菜单可用 SQL 删 `menu_id` 91000～91005。

### 6.3 业务止血（不必撤代码）

- 将积分规则 `enabled=0` → 新缴费 `NOT_GRANTED`
- 或将 API client `status` 非 `ACTIVE` → 拒绝调用

---

## 7. 发布记录模板（复制填写）

```text
日期：
波次：A mall-dev / B default / C default2
执行人：
SITE_ROOT：
库：
备份目录：
SQL：001□ 004□
代码：NEW□ TOUCH□
nginx reload：是□ 否□（已存在）
冒烟：health□ 发奖□ 幂等□ 后台事件□
对物业开放：是□ 否□
异常与处理：
```

---

## 8. 与监控/联调的边界

- 模拟器、运维脚本、探测程序放独立目录（如本机 `docs/ops/property-simulator` 或服务器 `/opt/mall-ops-monitor`），**不影响** 业务站 80/443。
- 测试站联调优先外置库/隧道时，仍遵守「只打 mall-dev、不混生产库」。

---

## 9. 验收口径（本计划完成标准）

波次视为成功，当且仅当：

1. 目标站 health = SUCCESS  
2. 鉴权主路径发奖 / 幂等 / 拒绝非法 `points` 符合契约  
3. 后台物业集成五页可打开，事件与会员状态可核对  
4. 未覆盖任何线上 ini / data  
5. 全程无 Nginx/php-fpm **restart**（至多 reload）  
6. 回滚包路径已记录可恢复  

小程序扫码与 `generateQrcode` 可列为波次后事项，不阻塞 Open API 热部署完成判定。
