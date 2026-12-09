# 物业 × 商城积分集成 · 完整部署方案（可落地）

| 项 | 内容 |
|----|------|
| 依据清单 | `docs/ops/deploy/changes/property-integration.md` |
| 环境隔离 | `docs/ops/deploy/ENV-ISOLATION.md`（强制：本地 → 测试站 → 生产） |
| 热更摘要 | `docs/ops/deploy/plans/property-integration-hot-deploy.md`（本文件为**逐步落实版**） |
| 本地验收基线 | 模拟器 40/40；后台 ADMIN 已绿（2026-10-22） |
| 日期 | 2026-10-23 |

> **用法**：每一波次只选一个目标站；按章节顺序勾选。禁止跳过「门禁」直接打生产。

---

## 0. 范围与不在范围

### 0.1 本方案要上线的能力

1. 物业 Open API（HMAC）：小区同步、会员同步、缴费发奖、事件查询  
2. 商城后台「物业集成」：API 密钥 / 小区映射 / 积分规则 / 会员关联 / 缴费事件 / 渠道二维码  
3. 登录后物业会员关联钩子（手机号快捷登录）  
4. 渠道小程序码生成与扫码 scene 解析（`c_{channel_code}`）  
5. （可选同期）运维监控独立部署 — 见 `docs/ops/monitor/README.md`，**不进业务站目录**

### 0.2 明确不做 / 不上业务站

| 项 | 说明 |
|----|------|
| 整包覆盖 `default` / `default2` | 禁止 |
| 覆盖 `*config*.ini.php` / `db` / `redis` / `cache` / `global` / 各站 `*/data` | 禁止 |
| 开发种子 `002`/`003`/`005`/`006` | **生产禁止**；测试站仅联调最小集 |
| `docs/`、`property-simulator`、本机 PHP 路由脚本 | 不上业务目录 |
| 物业侧发缴费的业务代码 | 不在本仓；只交接 API 契约与密钥 |

### 0.3 三档环境（禁止混用）

| 档 | 应用 | 库 | 模拟器 |
|----|------|-----|--------|
| **L 本地** | `127.0.0.1:8080` | `3307/wfwx` | 允许 |
| **T 测试站** | `154.9.226.169:8088` / `mall-dev` | 测试站独立库 | 小流量、独立 client |
| **P 生产** | 正式域名；`default`→`wfwx`，`default2`→`wfwx2` | 生产库 | **禁止** |

---

## 1. 发布门禁（不满足不准进下一档）

### 1.1 进入测试站（波次 A）前

- [ ] 本地模拟器：`cd docs/ops/property-simulator && python run_suite.py` → **FAIL=0**  
- [ ] 本地 Open API：`GET http://127.0.0.1:8080/open-api/property/v1/health` → `SUCCESS`  
- [ ] 改动清单路径与本仓库一致（见 §3）  
- [ ] 已确认测试站 `SITE_ROOT`、库名、php-fpm 端口

### 1.2 进入生产主站（波次 B）前

- [ ] 测试站 health + 受控发奖 + 幂等通过并留记录  
- [ ] 测试站后台六页可打开（含 API 密钥）  
- [ ] 生产 API 密钥**已生成且未**使用 `dev_only_secret` / `property_dev_client`  
- [ ] 业务确认：先上哪站（通常 `default`）、是否当日对物业开放外网  
- [ ] 回滚包负责人与备份盘路径已指定

### 1.3 进入生产副站（波次 C）前

- [ ] 波次 B 稳定观察 ≥ 约定时长（建议 ≥1 个工作日，无 P0）  
- [ ] `default2` 的 TOUCH 文件已与**线上基线** diff，合并方案已书面确认

### 1.4 小程序发版（波次 M）门禁

- [ ] Web Open API 至少在目标环境（T 或 P）已冒烟通过  
- [ ] 微信小程序后台已配置合法 request 域名（与 `uniapp/public/http.js` 的 `baseUrl` 一致）  
- [ ] 体验版/正式版发版账号与审核材料就绪

---

## 2. 角色与时间窗

| 角色 | 职责 |
|------|------|
| 运维 | 备份、scp/rsync、SQL 执行权限、nginx -t/reload、回滚 |
| 研发 | 发布包整理、TOUCH 合并、冒烟、密钥登记协助 |
| 运营/业务 | 小区映射、规则、渠道码物料、对物业开放窗口确认 |
| 物业方 | 按契约对接；仅在「对物业开放」门禁通过后联调 |

| 波次 | 建议窗口 | 预估时长 |
|------|----------|----------|
| A 测试站 | 工作时间 | 30～60 分钟 |
| B/C 生产 | 业务低峰 | 30～45 分钟（含冒烟） |
| M 小程序 | 与审核周期独立 | 编译提交 + 审核；扫码验收另约 |

---

## 3. 发布物清单（相对站点根）

### 3.1 NEW — 可直接增量拷贝

```text
shop/modules/property/lib/
shop/modules/property/services/
shop/open-api/property/v1/index.php
shop_admin/controllers/Property/ChannelCtl.php
shop_admin/controllers/Property/ManageCtl.php
shop_admin/views/default/Property/Manage/
  ├── _grid_boot.php
  ├── apiClient.php
  ├── apiClientEdit.php
  ├── channelQr.php
  ├── communityMap.php
  ├── mapEdit.php
  ├── memberLink.php
  ├── memberVerify.php
  ├── paymentEvent.php
  ├── pointsRule.php
  └── ruleEdit.php
```

### 3.2 TOUCH_EXISTING — 先备份线上，再合入

| 文件 | 合入内容（检索关键字） |
|------|------------------------|
| `account/controllers/Connect/WeixinCtl.php` | `PropertyLoginHook::afterMobileLogin`（手机号登录成功后） |
| `shop_admin/controllers/Base/OuterCtl.php` | `PropertyChannelQrService::assertChannelCodeUnique` |

**合入规则：**

1. `cp` 线上文件到备份目录  
2. 以**线上文件**为基线，只插入物业相关片段（可用 `diff` / 手工）  
3. 若线上为 Zend Guard 编码：勿用本地明文整文件覆盖；改为在可编辑副本上改或联系原维护方式  
4. `default2`：线上与本地常有漂移，**禁止**本地整文件盖掉

### 3.3 小程序（与 Web 解耦，波次 M）

| 路径 | 操作 |
|------|------|
| `uniapp/common/propertyChannel.js` | NEW |
| `uniapp/App.vue` | TOUCH：`captureChannelFromOptions` |
| `uniapp/pages/index/index.vue` | TOUCH：onLoad 捕获 scene |

> 小程序**不**通过 rsync 进 `/home/wwwroot`；走微信开发者工具上传。

### 3.4 仅在目标库执行的 SQL

| 文件 | 测试站 | 生产 |
|------|--------|------|
| `docs/ops/sql/property/001_property_integration_tables.sql` | 必做 | 必做 |
| `docs/ops/sql/property/004_admin_menu.sql` | 必做 | 必做 |
| `docs/ops/sql/property/007_admin_menu_api_client.sql` | 若 004 已含 91006 可跳过；否则补跑 | 同左 |
| `002` / `003` / `005` / `006` | 仅联调需要时 | **禁止** |

回滚脚本（慎用）：`001_property_integration_tables_rollback.sql`

### 3.5 Nginx 片段

`docs/ops/deploy/nginx/open-api-property.conf.example`  
→ 增量并入目标站 `server{}`，**勿整文件覆盖**现网 conf。

### 3.6 不上线

`docs/**`、`docs/ops/property-simulator/**`、本地 `config.json`、监控代码（监控另部 `/opt/mall-ops-monitor`）

---

## 4. 发布包准备（本机操作，发布前一天完成）

在开发机仓库根目录：

```powershell
cd q:\work\wenxin\code
$STAMP = Get-Date -Format "yyyyMMdd-HHmm"
$PKG = "q:\work\wenxin\release\property-$STAMP"
New-Item -ItemType Directory -Force -Path $PKG | Out-Null

# NEW
$paths = @(
  "shop\modules\property",
  "shop\open-api\property",
  "shop_admin\controllers\Property",
  "shop_admin\views\default\Property"
)
foreach ($p in $paths) {
  $dest = Join-Path $PKG $p
  New-Item -ItemType Directory -Force -Path (Split-Path $dest) | Out-Null
  Copy-Item -Recurse -Force $p $dest
}

# SQL + nginx 示例 + 本方案
Copy-Item -Recurse -Force "docs\ops\sql\property" "$PKG\sql-property"
Copy-Item -Force "docs\ops\deploy\nginx\open-api-property.conf.example" "$PKG\"
Copy-Item -Force "docs\ops\deploy\plans\property-integration-full-deploy.md" "$PKG\"
Copy-Item -Force "docs\ops\deploy\changes\property-integration.md" "$PKG\"

# 小程序增量（单独目录，不进服务器站点）
New-Item -ItemType Directory -Force -Path "$PKG\uniapp-delta\common" | Out-Null
Copy-Item -Force "uniapp\common\propertyChannel.js" "$PKG\uniapp-delta\common\"
Copy-Item -Force "uniapp\App.vue" "$PKG\uniapp-delta\"
Copy-Item -Force "uniapp\pages\index\index.vue" "$PKG\uniapp-delta\pages-index-index.vue"

# TOUCH 参考片段说明
@"
TOUCH 合入检索：
1) WeixinCtl.php → PropertyLoginHook
2) OuterCtl.php → assertChannelCodeUnique
以线上文件为基线，勿整包覆盖。
"@ | Set-Content "$PKG\TOUCH-NOTES.txt" -Encoding UTF8

Write-Host "Package: $PKG"
Get-ChildItem -Recurse $PKG | Measure-Object | Select-Object Count
```

- [ ] 发布包路径记入发布记录  
- [ ] 确认包内**无** `*.ini.php`、无 `shop/data`

上传到跳板（示例）：

```bash
scp -r property-YYYYMMDD-HHMM user@JUMP:/tmp/
```

---

## 5. 波次 A — 测试站 mall-dev

### 5.0 变量

```bash
SITE_ROOT=/home/wwwroot/mall-dev
BACKUP_DIR=/home/backup/property-$(date +%Y%m%d%H%M)-mall-dev
# 库：测试站独立库（名称以实机为准，勿用生产 wfwx/wfwx2）
# 对外：http://154.9.226.169:8088
# php-fpm：以实机为准（历史曾用 127.0.0.1:9056）
PKG=/tmp/property-YYYYMMDD-HHMM
```

### 5.1 备份

```bash
mkdir -p "$BACKUP_DIR"
cp -a "$SITE_ROOT/account/controllers/Connect/WeixinCtl.php" "$BACKUP_DIR/" 2>/dev/null || true
cp -a "$SITE_ROOT/shop_admin/controllers/Base/OuterCtl.php" "$BACKUP_DIR/" 2>/dev/null || true
[ -d "$SITE_ROOT/shop/modules/property" ] && cp -a "$SITE_ROOT/shop/modules/property" "$BACKUP_DIR/"
[ -d "$SITE_ROOT/shop/open-api/property" ] && cp -a "$SITE_ROOT/shop/open-api/property" "$BACKUP_DIR/"
# nginx 业务 conf 路径按实机
# cp -a /etc/nginx/conf.d/mall-dev.conf "$BACKUP_DIR/"
ls -la "$BACKUP_DIR"
```

- [ ] 备份目录已记录

### 5.2 数据库

```bash
# 将 PKG/sql-property 拷到可连库的机器后：
mysql -h... -u... -p... 测试库名 < 001_property_integration_tables.sql
mysql -h... -u... -p... 测试库名 < 004_admin_menu.sql
# 若菜单缺「API密钥」：
mysql -h... -u... -p... 测试库名 < 007_admin_menu_api_client.sql
```

校验：

```sql
SHOW TABLES LIKE 'shop_channel%';
SHOW TABLES LIKE 'shop_property%';
SELECT menu_id, menu_name FROM admin_base_menu WHERE menu_id BETWEEN 91000 AND 91006;
```

- [ ] 表与菜单齐全  
- [ ] **未**执行 002～006 到若与生产同源的库（测试站独立库才允许最小联调种子）

### 5.3 增量代码

```bash
mkdir -p \
  "$SITE_ROOT/shop/modules" \
  "$SITE_ROOT/shop/open-api" \
  "$SITE_ROOT/shop_admin/controllers" \
  "$SITE_ROOT/shop_admin/views/default"

rsync -av "$PKG/shop/modules/property/"     "$SITE_ROOT/shop/modules/property/"
rsync -av "$PKG/shop/open-api/property/"    "$SITE_ROOT/shop/open-api/property/"
rsync -av "$PKG/shop_admin/controllers/Property/" "$SITE_ROOT/shop_admin/controllers/Property/"
rsync -av "$PKG/shop_admin/views/default/Property/" "$SITE_ROOT/shop_admin/views/default/Property/"

# 属主（按实机 www 用户调整）
chown -R www:www \
  "$SITE_ROOT/shop/modules/property" \
  "$SITE_ROOT/shop/open-api/property" \
  "$SITE_ROOT/shop_admin/controllers/Property" \
  "$SITE_ROOT/shop_admin/views/default/Property"
```

TOUCH：

```bash
# 1) 确认备份存在
# 2) 编辑 $SITE_ROOT 下两文件，合入 PropertyLoginHook / assertChannelCodeUnique
# 3) php -l 检查语法（若服务器有 php CLI）
php -l "$SITE_ROOT/account/controllers/Connect/WeixinCtl.php"
php -l "$SITE_ROOT/shop_admin/controllers/Base/OuterCtl.php"
```

- [ ] NEW 已到位  
- [ ] TOUCH 已合入且 `php -l` 通过

### 5.4 Nginx（首次）

将示例 location 并入 mall-dev 的 `server`，注意：

- `SCRIPT_FILENAME` → `$SITE_ROOT/shop/open-api/property/v1/index.php`  
- `fastcgi_pass` → 与现网一致  

```bash
nginx -t && nginx -s reload
```

- [ ] `-t` 通过；**reload** 而非 restart

### 5.5 后台配置（测试站）

浏览器：`http://154.9.226.169:8088/administrator.php`  
登录 → **设置 → 物业集成**：

1. **API 密钥**：新建联调专用 `client_id` / `key_id` / 强随机 secret（**不要**用本地 `dev_only_secret`）  
2. **小区映射**：物业小区 ID ↔ 商城小区；状态 `MAPPED`  
3. **积分规则**：对该商城小区启用；积分/元与契约一致（验收常用 10）  
4. （可选）渠道码：有小程序配置再生成

- [ ] client / 映射 / 规则已配

### 5.6 冒烟（测试站）

```bash
curl -sS "http://127.0.0.1:8088/open-api/property/v1/health"
# 或外网：http://154.9.226.169:8088/open-api/property/v1/health
# 期望：code=SUCCESS
```

本机模拟器（**仅测站**）：

```bat
cd docs\ops\property-simulator
rem 临时改 config.json 的 base_url 为 http://154.9.226.169:8088
rem client/secret 改为测试站专用
python run_suite.py --only EX00,EX02,T01,T05,T06,T10 --report report-mall-dev.json
rem 测完务必把 base_url 改回 http://127.0.0.1:8080
```

| 检查 | 预期 | 勾选 |
|------|------|------|
| health | SUCCESS | ☐ |
| 未知手机号 sync | PENDING_VERIFICATION | ☐ |
| 未关联缴费 | MEMBER_NOT_LINKED | ☐ |
| 已关联发奖 | GRANTED + 积分正确 | ☐ |
| 同 event_id 重放 | 不重复加分 | ☐ |
| 后台缴费事件 | 可见 event_id | ☐ |
| 后台会员关联 | 状态可见 | ☐ |

- [ ] 波次 A 发布记录已填（§11）

---

## 6. 波次 B — 生产主站 default（www / wfwx）

### 6.0 变量

```bash
SITE_ROOT=/home/wwwroot/default
BACKUP_DIR=/home/backup/property-$(date +%Y%m%d%H%M)-default
# 库：wfwx
# 域名：正式 www（以实机为准）
PKG=/tmp/property-YYYYMMDD-HHMM
```

### 6.1～6.4

与 §5.1～5.4 **相同步骤**，替换 `SITE_ROOT` / 库为 `wfwx`。

硬性差异：

- [ ] **禁止** 002/003/005/006  
- [ ] API client **全新**生产密钥；IP 白名单按需  
- [ ] 模拟器 **禁止** 指向生产域名；冒烟用手工 curl + 后台，或受控单笔  

### 6.5 生产后台配置

1. API 密钥（生产）  
2. 小区映射（真实物业小区）  
3. 积分规则（业务确认积分/元与生效时间）  
4. 渠道：确认 `channel_code` 唯一后再生成码（需 `wechat_xcx_app_id/secret`）

### 6.6 生产冒烟（受控）

```bash
curl -sS "https://<正式域名>/open-api/property/v1/health"
```

| 检查 | 说明 | 勾选 |
|------|------|------|
| health | SUCCESS | ☐ |
| 鉴权单笔（业务确认金额） | GRANTED 或预期拒绝码 | ☐ |
| 同 event_id 再发一次 | 不重复加分 | ☐ |
| 后台事件/会员 | 可对账 | ☐ |
| 登录关联 | 用测试手机号验 PENDING→LINKED（可选） | ☐ |

- [ ] **默认不对物业开放公网**，直至 §8 门禁勾完

### 6.7 观察

- [ ] 观察期无 P0（建议 ≥1 工作日）后再做波次 C / 对物业开放

---

## 7. 波次 C — 生产副站 default2（shop / wfwx2）

仅当业务确认副站也要物业积分时执行。

```bash
SITE_ROOT=/home/wwwroot/default2
BACKUP_DIR=/home/backup/property-$(date +%Y%m%d%H%M)-default2
# 库：wfwx2
```

额外强制：

```bash
# 发布前拉线上 TOUCH 与本地 diff
diff -u "$BACKUP_DIR/WeixinCtl.php" /path/to/local/WeixinCtl.php | less
diff -u "$BACKUP_DIR/OuterCtl.php"  /path/to/local/OuterCtl.php  | less
```

- [ ] 以线上为基线完成合并后再拷回  
- [ ] SQL 在 **wfwx2** 执行 001 + 004（+007 如需）  
- [ ] 密钥/映射/规则与 default **独立**，禁止混用 wfwx 数据  
- [ ] 冒烟同 §6.6

---

## 8. 对物业开放 API（独立门禁，可晚于代码）

代码与表可以先上，**对外联调另开窗口**：

- [ ] 生产/联调 `client_id`、`key_id`、`secret` 已交接（密件通道）  
- [ ] Base URL：`https://<域名>/open-api/property/v1`  
- [ ] IP 白名单已配（若启用）  
- [ ] 契约文档 + 签名样例已发  
- [ ] 重试约定：超时用同 `event_id`；`AUTH_FAILED` / `EVENT_ID_CONFLICT` **不盲目重试**  
- [ ] 约定联调小区与小金额试单  
- [ ] 值班人与回滚联系人

---

## 9. 波次 M — 小程序发版（渠道 scene）

与 Web 热更**解耦**：Open API 可先上；扫码归因等小程序发版后验收。

### 9.1 代码合入（HBuilderX / 现有 uniapp 工程）

1. 打开工程：`uniapp/`  
2. 确认已有：  
   - `common/propertyChannel.js`  
   - `App.vue` onLaunch 调用 `captureChannelFromOptions`  
   - `pages/index/index.vue` onLoad 调用 `captureChannelFromOptions`  
3. **本方案不要求改** `public/http.js` 的 `baseUrl`（正式环境保持正式域名）  
4. 发行 → 小程序-微信 → 上传  

### 9.2 微信开发者工具

1. 导入/打开上传后的工程  
2. 详情 → 本地设置：开发阶段可关「校验合法域名」（仅开发）；**正式版必须域名已配白**  
3. 体验版：添加体验者；真机扫码验证  

### 9.3 渠道 scene 验收

1. 商城后台 → 物业集成 → 渠道二维码 → 选渠道 → **生成小程序码**  
2. 真机扫码进入小程序  
3. 验证本地存储存在 `channel_code`（开发者工具 Storage，或业务侧埋点/日志）  
4. （可选）用户手机号登录后，后台「会员关联」出现 PENDING→LINKED  

| 检查 | 勾选 |
|------|------|
| 体验版可打开首页 | ☐ |
| 扫渠道码 scene=`c_xxx` 能解析 | ☐ |
| 与分销 invite 语义不冲突 | ☐ |
| 正式版提交审核 / 发布 | ☐ |

### 9.4 回滚小程序

微信后台 → 版本管理 → 回退上一线上版本；Web 物业 API 可保持不动。

---

## 10. 回滚与止血

### 10.1 代码回滚（无需 restart）

```bash
cp -a "$BACKUP_DIR/WeixinCtl.php" "$SITE_ROOT/account/controllers/Connect/"
cp -a "$BACKUP_DIR/OuterCtl.php"  "$SITE_ROOT/shop_admin/controllers/Base/"
# 下线模块（可选）
mv "$SITE_ROOT/shop/modules/property" "$BACKUP_DIR/property-off-$(date +%H%M)"
mv "$SITE_ROOT/shop/open-api/property" "$BACKUP_DIR/open-api-property-off-$(date +%H%M)"
# 若改过 nginx：恢复 conf 后
nginx -t && nginx -s reload
```

### 10.2 业务止血（可保留代码）

- 积分规则 `enabled=0` → 新缴费 `NOT_GRANTED`  
- API client 设为非 `ACTIVE` → 调用失败  

### 10.3 数据库

- 优先**不删表**  
- 必须撤表：确认无业务依赖后执行 `001_*_rollback.sql`  
- 菜单：删除 `menu_id` 91000～91006

---

## 11. 发布记录模板（每波次复制一份）

```text
======== 物业集成发布记录 ========
日期：
波次：A mall-dev / B default / C default2 / M 小程序
执行人：运维____ 研发____ 业务____
SITE_ROOT：
库：
备份目录：
发布包路径：

SQL：001□  004□  007□  （禁止002-006□已确认）
代码 NEW□  TOUCH Weixin□  TOUCH Outer□
nginx reload：是□ 否□（已有 location）
属主/权限□

冒烟：
  health□  发奖□  幂等□  非法points□  后台事件□  会员□

对物业开放：是□ 否□
小程序：体验版□ 正式版□ scene□

异常与处理：
观察结论 / 是否允许下一波次：
================================
```

---

## 12. 验收口径（波次成功标准）

**Web 波次（A/B/C）成功当且仅当：**

1. 目标站 `health` = SUCCESS  
2. 鉴权主路径符合契约（发奖/拒绝/幂等）  
3. 后台物业集成页面可打开并可对账  
4. 未覆盖任何线上 ini / data  
5. 全程无 Nginx/php-fpm **restart**（至多 reload）  
6. 备份目录可回滚  

**小程序波次（M）成功当且仅当：**

1. 体验版/正式版可打开  
2. 渠道码扫入可解析 `channel_code`  
3. 不破坏原有登录与分销 invite  

---

## 13. 相关文档索引

| 文档 | 用途 |
|------|------|
| `docs/ops/deploy/changes/property-integration.md` | 改动文件权威清单 |
| `docs/ops/deploy/ENV-ISOLATION.md` | 环境隔离硬规则 |
| `docs/ops/deploy/plans/property-integration-hot-deploy.md` | 热更边界摘要 |
| `docs/ops/deploy/dev-env/README-property-local-test.md` | 本地双端口与模拟器 |
| `docs/ops/property-simulator/TEST-PLAN.md` | API 用例 |
| `docs/ops/property-simulator/ADMIN-TEST.md` | 后台验收 |
| `docs/ops/deploy/nginx/open-api-property.conf.example` | nginx 片段 |
| `docs/ops/monitor/README.md` | 监控独立部署（可选） |

---

## 14. 推荐执行顺序（总览）

```text
① 本机门禁绿
② 打发布包（§4）
③ 波次 A 测试站：备份 → SQL → 代码 → nginx → 配置 → 冒烟
④ 业务确认后波次 B 生产 default（不对物业开放也可先上）
⑤ 观察稳定后波次 C default2（如需要）
⑥ 波次 M 小程序体验版 → 扫码验收 → 正式版
⑦ §8 对物业开放 + 小流量试单
⑧ （可选）监控 /opt 部署
```
