# 上门服务模块 — 服务端上线操作手册（单站生产 P）

| 项 | 内容 |
|----|------|
| 文档性质 | **执行型**上线手册：按章节顺序在服务器完成操作 |
| 目标 | **`/home/wwwroot/default`** + 库 **`wfwx`**（**不发 `default2` / `wfwx2`**，除非另立项） |
| 代码依据 | `docs/ops/deploy/changes/home-service-mvp.md` |
| 节奏 | **本机 L 冒烟 PASS →（建议）测站 T 已验收 → 生产 P 按本文执行** |
| 禁止 | 整包覆盖站点；覆盖 `*config*.ini.php`、`db.ini.php`、`redis.ini.php`、`global.ini.php`；执行 `003_local_demo_catalog_seed.sql`；生产 `mock_pay:true` |
| **真实支付上线** | 必读 [`home-service-production-real-pay-launch.md`](home-service-production-real-pay-launch.md)（`mock_pay:false`、DepositModel、微信冒烟） |

---

## 0. 发布范围（本次服务端包含什么）

| 包含 | 不包含（另排期） |
|------|------------------|
| `shop/modules/service/**` 全模块 | `uniapp/` 源码发版（见 **附录 A**） |
| `shop/controllers/Service/*Ctl.php` | `docs/`、模拟器、测站脚本 |
| `shop_admin` 服务中心后台页与 `ManageCtl` | 物业 Open API、京东/严选供应链 cron |
| `account/.../DepositModel.php`（支付回调分流） | 整目录 `shop/data` 上传与日志 |
| `shop/task/crons/svc_auto_confirm.php` | `003` 演示种子 SQL |
| SQL `001` `002` `004` `005` `007`；可选 `006` | 改生产 Redis/MySQL 密码类 ini |

---

## 1. 发布前门槛（未满足则停止）

### 1.1 本机（Windows 开发机，仓库 `Q:/work/wenxin/code`）

```text
cd Q:\work\wenxin\code
python docs\ops\deploy\dev-env\smoke_gate.py
```

必须出现 **`LOCAL SMOKE PASS`** 或 MVP PHP 冒烟成功。失败则 **不得** 上生产。

可选加强：

```text
python docs\ops\deploy\dev-env\smoke_svc_m2_m3.py
python docs\ops\deploy\dev-env\smoke_svc_remaining.py
```

### 1.2 业务与运维确认

- [ ] 发布窗口已确认；有回滚备份人力
- [ ] 生产域名 HTTPS、微信支付回调域名已就绪
- [ ] 后台「邮件设置」SMTP 已在 **`account_base_config`** 配好（见 §8.3）
- [ ] 技师/商品/分类已在后台录入或迁移计划明确
- [ ] 测站 T 同类用例已验收（履约五步、完工照、支付/退款若启用）

### 1.3 填写发布单（建议打印）

| 字段 | 填写 |
|------|------|
| 发布日期 / 时间 | |
| 操作人 | |
| 生产 IP / 主机名 | |
| 站点根目录 | `/home/wwwroot/default` |
| 数据库 | `wfwx` |
| 生产域名 | `https://____________` |
| Git 提交或清单版本 | |
| 回滚备份路径 | §2.1 |

---

## 2. 回滚与备份（第一步必做）

### 2.1 登录生产 Web 机

```bash
ssh <运维用户>@<生产IP>
cd /home/wwwroot/default
```

### 2.2 创建发布备份目录

```bash
TS=$(date +%Y%m%d%H%M%S)
BK=/home/backups/svc_launch_${TS}
mkdir -p "${BK}/shop/modules" "${BK}/shop/controllers" "${BK}/shop_admin" "${BK}/account"
echo "BACKUP_DIR=${BK}" | tee "${BK}/README.txt"
```

### 2.3 备份即将被覆盖的文件

若线上**尚无**上门服务，可只备份 `DepositModel.php` 与即将上传的空目录占位；若**已有部分上线**，对下列路径做 `cp -a`：

```bash
# 模块与控制器（存在则备份）
for p in shop/modules/service shop/controllers/Service; do
  [ -e "$p" ] && cp -a "$p" "${BK}/$(dirname $p)/" || true
done
[ -f shop_admin/controllers/Service/ManageCtl.php ] && \
  cp -a shop_admin/controllers/Service "${BK}/shop_admin/" || true
[ -f account/modules/pay/models/Consume/DepositModel.php ] && \
  cp -a account/modules/pay/models/Consume/DepositModel.php "${BK}/account/DepositModel.php.bak"
[ -f shop/modules/service/config/mvp.json ] && \
  cp -a shop/modules/service/config/mvp.json "${BK}/mvp.json.bak"
```

### 2.4 数据库备份（必做）

```bash
mysqldump -u<用户> -p wfwx \
  --single-transaction \
  --tables $(mysql -u<用户> -p -N -e "SHOW TABLES LIKE 'svc_%'" wfwx | tr '\n' ' ') \
  > "${BK}/wfwx_svc_tables_${TS}.sql"
# 若 svc_* 尚不存在，改为全库备份或至少 admin_base_menu 相关：
mysqldump -u<用户> -p wfwx admin_base_menu > "${BK}/wfwx_admin_menu_${TS}.sql"
```

**回滚**：用 `${BK}` 内文件覆盖回去；SQL 一般不删 `svc_*` 表，仅停业务（下架商品、关 `notify_enabled`）。

---

## 3. 基础设施（与测站 T 对齐，手工改配置）

> **禁止**用开发机 ini 覆盖生产整文件；只在现网文件上**追加/改指定项**。

### 3.1 Nginx 上传体 20MB

在 **default 站**对应的 `server { }` 内增加（或改为）：

```nginx
client_max_body_size 20m;
```

参考：`docs/ops/deploy/nginx/mall-upload-body-size.snippet`

```bash
nginx -t && nginx -s reload
```

### 3.2 PHP-FPM（php56）

在对应 pool 或 `php.ini` 中确认：

```ini
upload_max_filesize = 20M
post_max_size = 25M
```

修改后：

```bash
# 以现网为准，例如：
service php-fpm restart
# 或 /etc/init.d/php-fpm-56 restart
```

### 3.3 图床大小（数据库，可选但建议）

与完工照 20MB 一致，执行 **§5** 中 `006_upload_image_max_20m.sql`，或后台等价配置。

---

## 4. 核对数据库现状（避免重复执行 SQL）

```bash
mysql -u<用户> -p wfwx -e "
SELECT DATABASE() AS db;
SHOW TABLES LIKE 'svc_%';
SELECT menu_id,menu_title FROM admin_base_menu WHERE menu_id BETWEEN 92000 AND 92100;
SHOW COLUMNS FROM svc_technician LIKE 'notify_email';
"
```

| 观察结果 | 动作 |
|----------|------|
| 无 `svc_order` 等表 | 执行 **§5.1** `001` |
| 无 `92000` 菜单 | 执行 **§5.2** `002` |
| 无报价/钱包相关表 | 执行 **§5.3** `004` |
| 无 M2/M3 子菜单 | 执行 **§5.4** `005` |
| 无 `notify_email` 列 | 执行 **§5.6** `007` |
| 已全部存在 | **跳过对应 SQL**，勿重复跑含 `INSERT` 的菜单脚本（002/005 本身幂等，可重复） |

---

## 5. 数据库脚本（按顺序，在 `wfwx`）

在服务器上先将 SQL 放到 `/tmp/svc_sql/`，例如用 scp 从本机上传 `docs/ops/sql/service/*.sql`。

```bash
mkdir -p /tmp/svc_sql
# 本机示例（在 Windows Git Bash 或 scp 工具）：
# scp docs/ops/sql/service/001_svc_mvp_schema.sql <用户>@<IP>:/tmp/svc_sql/
```

每条执行前：

```bash
mysql -u<用户> -p wfwx -e "SELECT DATABASE();"
```

### 5.1 `001_svc_mvp_schema.sql`（M0 核心表）

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/001_svc_mvp_schema.sql
```

验证：

```bash
mysql -u<用户> -p wfwx -e "SHOW TABLES LIKE 'svc_%';"
```

### 5.2 `002_admin_menu.sql`（服务中心菜单）

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/002_admin_menu.sql
```

验证：后台登录应出现 **服务中心**（menu_id 92000）。

### 5.3 `004_m2_m3_quote_finance.sql`（报价/钱包/结算/退款）

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/004_m2_m3_quote_finance.sql
```

### 5.4 `005_admin_menu_m2_m3.sql`（财务子菜单）

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/005_admin_menu_m2_m3.sql
```

### 5.5 `006_upload_image_max_20m.sql`（可选）

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/006_upload_image_max_20m.sql
```

或：

```sql
UPDATE account_base_config SET config_value='20480' WHERE config_key='image_max_filesize';
-- 若键在 shop_base_config，以现网后台「上传设置」为准
```

### 5.6 `007_notify_email.sql`（通知）

若 `notify_email` 已存在会报错，可先查：

```bash
mysql -u<用户> -p wfwx -e "SHOW COLUMNS FROM svc_technician LIKE 'notify_email';"
```

不存在再执行：

```bash
mysql -u<用户> -p wfwx < /tmp/svc_sql/007_notify_email.sql
```

执行后：**为每位技师补全 `notify_email`**（后台或 SQL），否则无法派单。

### 5.7 明确禁止

```text
❌ docs/ops/sql/service/003_local_demo_catalog_seed.sql  — 仅本机演示，禁止生产/测站
❌ 物业/开发种子 002_seed、003、005、006（property 文档）— 非上门服务
```

---

## 6. 代码增量部署（核心）

### 6.1 原则

- 只上传下表路径；**保持目录结构**
- 上传后属主与现网一致（通常 `chown -R www:www` 或 `nginx` 用户）
- **`TOUCH_EXISTING`**：`DepositModel.php` 必须先 §2.3 备份

### 6.2 完整文件清单（相对站点根）

**模块 `shop/modules/service/`**

```text
lib/ServiceBootstrap.php
lib/ServiceConstants.php
lib/ServiceDb.php
lib/ServiceException.php
config/mvp.json                    ← §7 单独处理生产内容
services/ServiceCatalogService.php
services/ServiceChannelRefund.php
services/ServiceDispatchService.php
services/ServiceFulfillmentService.php
services/ServiceLogService.php
services/ServiceNotifyService.php
services/ServiceOrderService.php
services/ServicePaymentAdapter.php
services/ServiceQuoteService.php
services/ServiceRefundService.php
services/ServiceSettlementService.php
services/ServiceTechnicianService.php
services/ServiceWalletService.php
services/ServiceWithdrawService.php
```

**前台 API `shop/controllers/Service/`**

```text
CatalogCtl.php
OrderCtl.php
PaymentCtl.php
TechCtl.php
```

**后台 `shop_admin/`**

```text
controllers/Service/ManageCtl.php
views/default/Service/Manage/_form_boot.php
views/default/Service/Manage/_grid_boot.php
views/default/Service/Manage/index.php
views/default/Service/Manage/category.php
views/default/Service/Manage/categoryEdit.php
views/default/Service/Manage/item.php
views/default/Service/Manage/itemEdit.php
views/default/Service/Manage/technician.php
views/default/Service/Manage/technicianEdit.php
views/default/Service/Manage/dispatch.php
views/default/Service/Manage/assignEdit.php
views/default/Service/Manage/order.php
views/default/Service/Manage/orderDetail.php
views/default/Service/Manage/addon.php
views/default/Service/Manage/settlement.php
views/default/Service/Manage/withdraw.php
views/default/Service/Manage/refund.php
```

**支付回调与定时任务**

```text
account/modules/pay/models/Consume/DepositModel.php
shop/task/crons/svc_auto_confirm.php
```

**邮件 SSL 修复（若生产发信报 SMTP connect failed，与测站相同根因）**

```text
libraries/vendor/php5.6/Zero/Utils/Mail.php
```

### 6.3 上传方式（二选一）

**方式 A — 本机脚本改目标为生产**（复制 `docs/ops/deploy/dev-env/_deploy_svc_m2_m3_t.py` 思路，改 `REMOTE_ROOT` 与 SSH 为生产；**先 smoke_gate**）。生产 IP **勿写入 git**。

**方式 B — 手动 SFTP / rsync**

从开发机 `Q:\work\wenxin\code\` 按 §6.2 上传到 `/home/wwwroot/default/` 对应路径。

上传后：

```bash
cd /home/wwwroot/default
chown -R www:www shop/modules/service shop/controllers/Service shop_admin/controllers/Service shop_admin/views/default/Service
# 用户/组名以现网为准
```

### 6.4 权限组

登录后台 → **权限** → 为运营角色勾选 **服务中心**（92000）及子菜单；否则看不见派单/商品管理。

---

## 7. 生产 `mvp.json`（必改，可覆盖上传）

路径：`shop/modules/service/config/mvp.json`

生产建议值（示例，按现网改域名与商户）：

```json
{
  "mock_pay": false,
  "max_orders_per_slot": 20,
  "auto_confirm_hours": 48,
  "withdraw_min_fen": 100,
  "proof_upload_max_bytes": 20971520,
  "notify_internal_secret": "<随机长字符串，勿用仓库默认值>",
  "pay_platform_store_id": <平台店铺ID>,
  "pay_platform_seller_id": <平台卖家ID>,
  "notify_enabled": true,
  "dispatch_notify_use_admin_accounts": true,
  "dispatch_notify_menu_ids": [92000, 92030],
  "dispatch_extra_emails": ["运营邮箱1@公司.com"],
  "wecom_webhook_url": "",
  "wap_base_url": "https://<生产域名>",
  "notify_site_sender_user_id": 10001
}
```

| 键 | 生产要求 |
|----|----------|
| `mock_pay` | **必须 `false`** |
| `notify_internal_secret` | 必须更换 |
| `wap_base_url` | 技师邮件内 H5 链接前缀，HTTPS 正式域 |
| `pay_platform_*` | 与现网平台店/卖家一致，否则支付挂靠失败 |
| `dispatch_extra_emails` | 最多 2 个待派单通知邮箱 |

改完后无需重启 PHP；若 opcode 缓存极其激进可 reload fpm。

---

## 8. 后台与全局配置（不配则功能不可用）

### 8.1 服务中心业务数据

登录 `https://<域名>/administrator.php`：

1. **服务商品管理**：分类、上架服务、价格（分）、封面图
2. **技师管理**：绑定会员账号、技能、**通知邮箱必填**、审核通过
3. **派单管理**：待派单列表人工派单
4. （若启用 M2/M3）标准增项、结算/提现/退款菜单按流程配置

### 8.2 支付渠道

沿用商城已开通的 **微信支付 JSAPI（小程序）** 等；上门服务走 `Service/PaymentCtl` + `DepositModel` 分流 SP 交易，**勿**重复建商户号，但要确认：

- 支付回调 URL 可达（443）
- 生产小程序 `request` 合法域名已含 API 域

### 8.3 邮件（待派单/派单邮件兜底）

后台：**设置 → 邮件设置**（写入 **`account_base_config`**，运行时 `Base_ConfigModel` 读取）。

1. 填写 SMTP（如 `smtp.qq.com:465/ssl`）
2. 点 **测试**，确认成功
3. 若刚改库仍发旧配置：**刷新 Redis 配置缓存**（§9）

说明：`docs/上门服务/上门服务-通知说明.md`

### 8.4 短信（若用户走验证码登录）

**设置 → 短信设置**（`service_user_id` / `service_app_key` 等），与上门服务无独立通道，共用商城短信。

---

## 9. Redis 配置缓存（改邮件/站点参数后）

改 `account_base_config` 后若仍读旧值，在生产机执行（**仅 default 站 Redis，以现网 `cache.ini.php` 为准，常见端口 6380**）：

```bash
redis-cli -p 6380 -a '<auth>' KEYS '*email_host*'
# 确认后可选：只删 base 相关 key，或运维窗口 FLUSHDB（影响全站缓存，慎用）
```

更安全：后台保存配置触发的版本号递增 + 短暂观察；仍异常再按运维规程清 `base` 组缓存。

---

## 10. 定时任务

在 crontab 或云监控「定时触发」中增加（路径按现网 PHP 二进制）：

```cron
*/5 * * * * /usr/bin/php56 /home/wwwroot/default/shop/task/crons/svc_auto_confirm.php >> /home/wwwroot/default/shop/data/logs/svc_cron.log 2>&1
```

手工跑一次：

```bash
/usr/bin/php56 /home/wwwroot/default/shop/task/crons/svc_auto_confirm.php
```

应输出 `svc_auto_confirm ok count=...`。

> 若 cron 通过 **HTTP curl** 访问任务 URL，须限制内网或带密钥，防公网滥调（见运维方案）。

---

## 11. 服务端冒烟验收（上线当日必做）

### 11.1 后台

- [ ] 能看见 **服务中心** 菜单，列表无 500
- [ ] 上传服务封面/技师头像成功（≤20MB 配置生效）

### 11.2 接口可达（替换域名与登录态）

用户侧（需小程序/H5 或 Postman 带 `perm_id`/`perm_key`）：

```text
GET https://<域名>/index.php?ctl=Service_Catalog&met=categories&typ=json
GET https://<域名>/index.php?ctl=Service_Catalog&met=items&typ=json
```

### 11.3 业务闭环（建议小额真实支付）

| 步骤 | 期望 |
|------|------|
| 用户下单并支付 | 订单 `PENDING_DISPATCH`；`svc_notification_log` 有 `PENDING_DISPATCH` |
| 后台派单 | 技师收到站内信/邮件；`TECH_ASSIGNED` 日志 SUCCESS |
| 技师接单→出发→到达→开工→完工 | 履约状态 `EN_ROUTE` 等正常；凭证图 `image.php?path=` 可访问 |
| 用户确认完成 | 订单完成；若开结算则钱包流水生成 |
| 超时 | `auto_confirm_hours` 后 cron 自动确认（可改小阈值测一单） |

查通知失败：

```sql
SELECT id,order_id,event_type,channel,recipient,status,error_msg,created_at
FROM svc_notification_log ORDER BY id DESC LIMIT 20;
```

### 11.4 支付幂等

重复支付回调不应重复入账（测站已验，生产抽查一笔即可）。

---

## 12. 发布后登记

在 `docs/ops/deploy/changes/home-service-mvp.md` **生产 P 发布清单** 勾选并填写：

| 发布时间 | 操作人 | 备份路径 `${BK}` | 拷贝版本 |
|----------|--------|------------------|----------|

---

## 附录 A：前端（小程序 / H5，常与后端同日）

服务端 API 就绪后，客户端需单独发版，**不在 §6 拷贝范围内**：

| 端 | 操作 |
|----|------|
| **小程序** | HBuilderX 发行；`uniapp/manifest.json` 生产 appid；`uniapp/public/http.js` → `baseUrl` 为 `https://生产域名`；微信后台配置 request 合法域名 |
| **H5（技师工作台）** | HBuilderX「发行 → 网站-H5」→ 产物上传到现网 `wap/`（**先备份 `wap_backup_时间戳`**，勿覆盖用户上传目录） |

测站参考：`docs/ops/deploy/dev-env/_deploy_wap_h5_t.py`（改目标为生产慎用，建议手工备份后上传）。

关键页面验收：

```text
https://<域名>/wap/#/pages/service/list
https://<域名>/wap/#/pages/technician/index
```

---

## 附录 B：本机一键同步测站（非生产）

仅 **T：60.205.148.114**，凭证在 `docs/ops/deploy/dev-env/.secrets.local`（gitignore）：

```text
python docs/ops/deploy/dev-env/smoke_gate.py
python docs/ops/deploy/dev-env/_deploy_svc_m2_m3_t.py
python docs/ops/deploy/dev-env/_deploy_svc_fulfillment_t.py
python docs/ops/deploy/dev-env/_deploy_svc_notify_t.py
```

**生产 P 不要直接跑上述脚本**，除非已改 SSH 目标并走完 §1～§2 审批。

---

## 附录 C：故障速查

| 现象 | 排查 |
|------|------|
| 派单按钮灰 / 技师不可选 | 技师无 `notify_email` 或未审核 |
| 邮件不发 | `account_base_config` SMTP；`svc_notification_log.error_msg`；Redis 旧缓存；`Mail.php` SMTPOptions |
| 支付成功订单仍待支付 | `DepositModel` 是否已更新；回调 URL；`mock_pay` 是否误为 true |
| 完工照上传失败 | nginx 20m、PHP 20M、`proof_upload_max_bytes` |
| 图片不显示 | URL 须 `image.php?path=shop/data/...`（见改动清单「凭证图显示」） |
| 后台无菜单 | 执行 002/005；清权限缓存；角色授权 92000 |

---

## 附录 D：相关文档

- 改动清单：`docs/ops/deploy/changes/home-service-mvp.md`
- 通知说明：`docs/上门服务/上门服务-通知说明.md`
- 履约状态：`docs/上门服务/上门服务-订单履约状态说明.md`（若存在）
- 环境隔离：`docs/ops/deploy/ENV-ISOLATION.md`
- 运维基线：`docs/ops/商城平台生产运维方案 V1.0.md`