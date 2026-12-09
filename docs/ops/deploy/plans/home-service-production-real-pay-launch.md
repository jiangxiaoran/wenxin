# 上门服务 — 生产上线与切换真实支付（执行手册）

| 项 | 内容 |
|----|------|
| 适用 | **单站生产 P**：`/home/wwwroot/default` + 库 **`wfwx`** |
| 配套 | 服务端逐步部署见 [`home-service-server-launch.md`](home-service-server-launch.md) |
| 改动清单 | [`changes/home-service-mvp.md`](../changes/home-service-mvp.md) |
| 今日目标 | 模块上生产 + **`mock_pay:false`** + 微信/商城收银台真实扣款 |
| 禁止 | 生产 `mock_pay:true`；执行 `003_local_demo_catalog_seed.sql`；整包覆盖 `*/data` 与 `*config*.ini.php` |

---

## 一、发布顺序（必须）

```text
① 本机 smoke_gate PASS
② 生产备份（代码 + 库）
③ 生产执行 SQL（按需跳过已存在项）
④ 增量上传 PHP（含 DepositModel、ServiceNotifyService 修复）
⑤ 仅生产机改写 mvp.json（mock_pay 等）
⑥ 基础设施（nginx 20M、SMTP、权限组）
⑦ 发版小程序/H5（baseUrl=生产域名）
⑧ 小额真实支付冒烟 → 派单 → 履约
⑨ 填写发布记录
```

---

## 二、真实支付链路（上线前必须理解）

### 2.1 与模拟支付的差异

| 环节 | 模拟支付（测站） | 真实支付（生产） |
|------|------------------|------------------|
| 开关 | `mvp.json` → `"mock_pay": true` | **`"mock_pay": false`** |
| 用户操作 | 前端调 `Service_Order/mockPay` | 调 `Service_Payment/prepare` → 跳转 **`account.php?mdu=pay&ctl=Index&met=pay&pay_sn=SP…`** |
| 入账 | `mockPaySuccess` → `handleChannelNotify` | 微信/支付宝回调 → **`Consume_DepositModel::processDeposit`** → **`notifyServicePaymentIfNeeded`** → `handleChannelNotify` |
| 订单号 | `svc_payment.payment_no` = `SP…` | 同左；`pay_consume_trade.order_id` = **`SP…`**（**不是** `shop_order_info`） |
| 后台 mock 接口 | 可用 | **`mockPay` 返回「未开启模拟支付」** |

### 2.2 关键文件（缺一则无法真实支付）

| 路径 | 作用 |
|------|------|
| `shop/modules/service/services/ServicePaymentAdapter.php` | 创建 `svc_payment` + `ensureMallTrade` + 入账 |
| `shop/controllers/Service/PaymentCtl.php` | `prepare` 返回 `pay_url` |
| `account/modules/pay/models/Consume/DepositModel.php` | 支付成功 **`notifyServicePaymentIfNeeded`**（`TOUCH_EXISTING`） |
| `shop/controllers/Service/OrderCtl.php` | `mockPay` 生产拒绝 |
| `shop/modules/service/config/mvp.json` | **`mock_pay`**、`pay_platform_*` |

### 2.3 支付成功后的业务

`handleChannelNotify` 在事务 **commit 之后** 调用 `ServiceNotifyService::onOrderPendingDispatch` → 待派单邮件/站内信（需 SMTP、`dispatch_extra_emails` 或后台管理员邮箱；权限组表为 **`admin_rights_group`**）。

---

## 三、生产前置条件（外部 + 商城）

### 3.1 微信支付（小程序必选）

- [ ] 生产主体 **微信支付商户号** 已开通 **JSAPI（小程序）**
- [ ] 小程序与商户号 **已绑定**；商户平台配置 **支付授权目录**、**回调 URL**（HTTPS）
- [ ] 后台 **支付渠道** 中微信小程序支付已启用，AppID/密钥与生产小程序一致
- [ ] 生产全站 **`site_is_https`** 与证书一致（`shop/configs` + `account_base_config`）

### 3.2 上门服务挂靠店（`mvp.json`）

`ensureMallTrade` 需要平台店/卖家，用于写 `pay_consume_trade`：

| 键 | 说明 |
|----|------|
| `pay_platform_store_id` | 商城 `shop_store_base.store_id`；**生产 P 固定 `14`**（与现网主店/物业商品店一致） |
| `pay_platform_seller_id` | 该店 `user_id`；**推荐 `0`**，由 `ServicePaymentAdapter::resolvePayPlatformStore` 从库读取，避免手写错 |
| `default_payment_channel_code` | 与现网 H5 一致，通常 `wx_native` |

**上线前在库中确认店 14 已启用该渠道**，写入 **生产机** `mvp.json`（勿用测站抄错）。

```sql
SELECT store_id, user_id, store_name FROM shop_store_base ORDER BY store_id ASC LIMIT 5;
```

### 3.3 客户端发版

- [ ] `uniapp/public/http.js` → **`baseUrl` = `https://生产域名`**
- [ ] 微信小程序后台 **request 合法域名** 含该域名
- [ ] 发行小程序并提审/发布（含本次 `detail.vue` / `orderDetail.vue` **真实支付** 分支）
- [ ] 若技师用 H5：`wap/` 增量发布（见 server-launch 附录 A）

**说明**：当前上门服务在 **小程序内** 真实支付走 `prepare` + 打开 **account 收银台**（非 mock）。H5 为整页跳转；小程序内可能为 **复制支付链接**（依赖用户到浏览器/WebView 完成）——上线当日请在 **真机** 走通一笔；若需原生 `uni.requestPayment`，需另接商城现有支付弹窗组件（非本手册范围）。

---

## 四、本机门槛

```text
cd Q:\work\wenxin\code
python docs\ops\deploy\dev-env\smoke_gate.py
```

可选：

```text
python docs\ops\deploy\dev-env\smoke_svc_m2_m3.py
python docs\ops\deploy\dev-env\smoke_svc_remaining.py
```

未 **LOCAL SMOKE PASS** → **停止上生产**。

---

## 五、生产服务端部署（摘要）

完整拷贝清单、SQL 顺序见 [`home-service-server-launch.md`](home-service-server-launch.md) §2～§6。

### 5.1 SQL（`wfwx`，按现状跳过）

| 文件 | 说明 |
|------|------|
| `001_svc_mvp_schema.sql` | 核心表 |
| `002_admin_menu.sql` | 服务中心菜单 |
| `004_m2_m3_quote_finance.sql` | 报价/钱包/退款 |
| `005_admin_menu_m2_m3.sql` | 财务菜单 |
| `006_upload_image_max_20m.sql` | 可选 |
| `007_notify_email.sql` | 通知邮箱列 + 日志表 |
| **禁止** `003_local_demo_catalog_seed.sql` | 仅本机 |

### 5.2 必传 PHP（真实支付相关加粗）

- 整个 `shop/modules/service/**`
- `shop/controllers/Service/{Catalog,Order,Payment,Tech}Ctl.php`
- **`account/modules/pay/models/Consume/DepositModel.php`**
- `shop_admin/controllers/Service/ManageCtl.php` + `views/default/Service/Manage/*`
- `shop/task/crons/svc_auto_confirm.php`
- **`shop/modules/service/services/ServiceNotifyService.php`**（`admin_rights_group` 修复）
- 建议：`libraries/vendor/php5.6/Zero/Utils/Mail.php`（SMTP SSL 兼容）

### 5.3 基础设施

- nginx `client_max_body_size 20m`；PHP `upload_max_filesize=20M`，`post_max_size≥25M`
- crontab：`*/5` 执行 `svc_auto_confirm.php`

---

## 六、切换真实支付（生产机核心步骤）

### 6.1 备份生产 `mvp.json`

```bash
cp /home/wwwroot/default/shop/modules/service/config/mvp.json \
  /home/backups/mvp.json.bak.$(date +%Y%m%d%H%M%S)
```

### 6.2 编辑生产 `mvp.json`（仅生产，勿把生产密钥提交 git）

**必改项：**

```json
{
  "mock_pay": false,
  "notify_internal_secret": "<随机长字符串，≥32位>",
  "wap_base_url": "https://<生产域名>",
  "pay_platform_store_id": <生产平台店ID>,
  "pay_platform_seller_id": <生产卖家user_id>,
  "notify_enabled": true,
  "dispatch_extra_emails": ["运营邮箱1@公司.com"],
  "dispatch_notify_use_admin_accounts": true
}
```

| 键 | 生产要求 |
|----|----------|
| **`mock_pay`** | **必须 `false`** |
| **`notify_internal_secret`** | 必须更换；供 `Service_Payment/channelNotify` 手工联调，**非**微信回调必需 |
| **`wap_base_url`** | HTTPS 正式域 |
| **`pay_platform_*`** | 与 §3.2 查询结果一致 |
| `dispatch_extra_emails` | 待派单邮件收件（最多 2 个）；无则依赖后台权限组账号邮箱 |

**勿改** 本机开发仓库里的 `mvp.json` 为 `false`（除非团队约定本机也不 mock）；**以生产机文件为准**。

### 6.3 验证 mock 已关闭（生产）

登录用户调接口（或生产 PHP 一行）：

- `Service_Order/lists` 返回 **`mock_pay": false`**
- 直接 POST `Service_Order/mockPay` → 应失败 **「未开启模拟支付」**

### 6.4 验证 `pay_consume_trade` 可创建

1. 后台或小程序创建一单 **待支付**（勿 mock）。
2. 库查：

```sql
SELECT payment_no, mall_trade_no, status, amount FROM svc_payment ORDER BY id DESC LIMIT 1;
SELECT order_id, trade_is_paid, order_payment_amount FROM pay_consume_trade
WHERE order_id LIKE 'SP%' ORDER BY consume_trade_id DESC LIMIT 1;
```

应存在 **`SP…`** 且 `trade_is_paid` 为待支付状态。

---

## 七、生产冒烟（真实支付）

按顺序勾选，**建议最小金额（如 0.01 元商品或测试商品）**：

### 7.1 支付

- [ ] 小程序/H5：预约 → **「去支付」**（非「模拟支付」）→ 进入商城收银台
- [ ] 微信实付成功
- [ ] `svc_order`：`pay_status=PAID`，`order_status=PENDING_DISPATCH`
- [ ] `svc_payment`：`status=SUCCESS`，`channel_trade_no` 非 `MOCK` 开头
- [ ] `svc_payment_notify_log` 有 **SUCCESS** 记录

### 7.2 通知

- [ ] `svc_notification_log`：`PENDING_DISPATCH` + `email` **SUCCESS**（或明确 FAILED 原因）
- [ ] 运营邮箱收到待派单邮件

### 7.3 履约

- [ ] 后台派单 → 技师 `notify_email` 收邮件
- [ ] 技师接单 → 出发 → 到达 → 完工 → 用户确认（或 cron 超时确认）

### 7.4 失败排查

| 现象 | 查什么 |
|------|--------|
| 只能看到模拟支付按钮 | 生产 `mvp.json` 仍为 true；或未发新版小程序 |
| prepare 无 pay_url | 登录态、`ensureMallTrade` 失败（看 `shop/data/logs` / `svc_payment` 日志） |
| `error.php` **支付配置数据错误** | 收银台 URL 缺 `payment_channel_code`（发新版 `ServicePaymentAdapter`）；或 **`pay_platform_store_id` 店铺未配置 `wx_native`**（查 `payment_channel`） |
| 付了款订单仍待支付 | `DepositModel` 未更新；微信回调未达；查 `pay_consume_deposit` / 支付日志 |
| SP 单进了普通订单 | `DepositModel` 旧版未部署；`notifyShop` 未走 SP 分支 |
| 无邮件 | `account_base_config` SMTP；`dispatch_extra_emails`；Redis base 缓存；`ServiceNotifyService` |

```sql
SELECT id,order_id,event_type,channel,recipient,status,error_msg,created_at
FROM svc_notification_log ORDER BY id DESC LIMIT 20;
```

---

## 八、后台与运营（上线当日）

1. **服务中心**：分类、商品上架、技师审核、**notify_email 必填**
2. **权限组**：运营角色含菜单 **92000**（服务中心）
3. **邮件设置**：`account_base_config` SMTP 测试通过
4. **支付渠道**：微信小程序支付启用且为生产商户

---

## 九、回滚

| 情况 | 动作 |
|------|------|
| 仅支付异常 | 生产 `mvp.json` **暂改** `mock_pay:true`（紧急止血，尽快恢复 false）；恢复备份 `DepositModel.php` |
| 代码问题 | 用 §2.1 备份目录覆盖还原 |
| 数据 | **勿删** `svc_*` 与支付流水；可下架商品停新单 |

---

## 十、发布记录（必填）

| 字段 | 内容 |
|------|------|
| 发布时间 | |
| 操作人 | |
| 备份路径 | |
| Git/清单版本 | |
| 生产域名 | |
| `pay_platform_store_id` / `seller_id` | |
| 小程序版本号 | |
| 真实支付冒烟订单号 | |
| 回滚点 | |

在 [`home-service-mvp.md`](../changes/home-service-mvp.md) **生产 P** 节同步勾选。

---

## 附录：本地 `mvp.json` 与生产分离建议

| 环境 | `mock_pay` | 配置位置 |
|------|------------|----------|
| 本机 L | `true` | 仓库 `shop/modules/service/config/mvp.json` |
| 测站 T | `true`（可） | 服务器 `mvp.json` |
| 生产 P | **`false`** | **仅服务器** `mvp.json`，手工维护 |

仓库内保持 `mock_pay:true` 利于本地开发；**不以仓库内 mvp.json 覆盖生产文件**。