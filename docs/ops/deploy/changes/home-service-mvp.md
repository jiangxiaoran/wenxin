# 改动清单：home-service-mvp

| 项 | 内容 |
|----|------|
| 功能 | 上门服务业务中心（按 MVP 分期：M0 骨架 → M1 锁价闭环 → M2 现场报价 → M3 结算） |
| 目标站点 | **`default`**（`wfwx`）；测站可先；**不发 `default2`** 除非另评 |
| 对应库 | `wfwx` |
| 依据 | `docs/上门服务/上门服务业务系统 V1.1.md` + `docs/上门服务/上门服务-MVP分期实施计划.md` |
| 日期 | 2026-11-23（持续追加迭代至本文「迭代记录」） |
| 后台说明 | 已按 V1.1 §15.1 落地 MVP 菜单树；页面风格对齐「物业集成」bootstrap-table + 弹窗表单，**不再使用单页 JSON 演示台** |
| 发布节奏 | **L 本机冒烟 → T 测站验收 → P 生产增量**（禁止整包覆盖；以本清单为唯一拷贝依据） |

## 设计原则

- [x] 独立新目录 `shop/modules/service/`，独立表前缀 `svc_*`
- [x] 不塞入 `order_info` 主交易链路
- [x] 复用会员/支付/消息/后台权限；不重做支付通道
- [x] 不做物业对接（V1.1 非建设范围）
- [x] 未改 `*config*.ini.php` / cache / redis / db 整文件
- [x] 不整包覆盖发布

## 迭代记录（改代码必登记）

| 日期 | 主题 | 测站 T | 生产 P | 验收说明 |
|------|------|--------|--------|----------|
| 2026-11~12 | M2/M3 报价·结算·退款 | 已上（`_deploy_svc_m2_m3_t.py`） | 待排期 | 退款流程 T **测试已通过** |
| **2026-12-03** | 技师履约进度 + 完工照 20MB | **已上**（见下「T 部署日志」） | **未上** | 五步进度、`EN_ROUTE`、专用 `uploadProof`；nginx/PHP 20M |
| **2026-12-03b** | 履约 UX：文案/步骤/接单幂等 | **待重发 wap+PHP** | **未上** | `tech_accepted`、主状态文案、操作提示；出发后不可跳过到达 |
| **2026-12-04** | 完工凭证上传鉴权 + 状态文档 | **PHP+wap 已上**（19:08） | **未上** | `uploadProof` 带 `perm_id/key`；`fulfillment_status_label`；见 `docs/上门服务/上门服务-订单履约状态说明.md` |
| **2026-12-04c** | 凭证图「上传成功但不显示」 | **PHP+DB+wap 补丁已上**（20:05） | **未上** | T nginx 下 `image.php/PATH` 回 HTML；统一 `image.php?path=`；见下「凭证图显示」 |
| **2026-12-04d** | 待处理无「确认接单」动作 | **PHP+列表热补丁已上**（20:52） | **未上** | 列表主 CTA+二次确认；`tech_next_actions`；接单以最近派单为界；正式发 H5 用源码 |
| **2026-12-04e** | 履约时间线「一步一当前步」+ 用户侧同步 | **wap 已上**（00:18） | **未上** | `serviceFulfillTimeline.js`；HBuilderX 发行→`wap_backup_20261205001837`；`order.3b1aecb6.js` |
| **2026-12-06** | 待派单/派单通知（站内信+邮件+可选企微） | **已上**（18:46） | **未上** | `_deploy_svc_notify_t.py`；SMTP 见后台「邮件设置」；`email_pass` 测站须补全后验邮件 |
| **2026-12-09** | 生产上线 + 真实支付 | 测站 mock | **待执行** | 手册 `home-service-production-real-pay-launch.md`；`ServicePaymentAdapter::buildPayUrl` 补 `payment_channel_code=wx_native`（修「支付配置数据错误」） |
| **2026-12-09b** | 小程序主包超限 | — | 待发版 | `pages.json`：`activity`/`together`/`service`/`technician` 迁入 **分包**（主包约 1970KB&lt;2048）；路径仍为 `/pages/service/*` |

### 2026-12-03 变更摘要（本迭代）

**问题**：确认接单/出发后进度条不变；完工拍照超商城默认图床上限。

**后端**

- 新增履约态 `EN_ROUTE`；派单后 `NOT_STARTED` → 技师接单 `WAITING_ARRIVAL` → 出发 `EN_ROUTE` → 到达 `ARRIVED`（旧单仍可从 `WAITING_ARRIVAL` 点到达）。
- `TechCtl::uploadProof`：完工凭证专用上传，上限读 `mvp.json` → `proof_upload_max_bytes`（默认 20MB）。
- `ServiceBootstrap::proofUploadMaxBytes()`。

**前端（uniapp → wap H5）**

- `technician/order.vue`：五步条；按钮互斥；拍照压缩 + 走 `uploadProof`。
- `technician/index.vue`：`canArrive` 含 `EN_ROUTE`。
- `service/orderDetail.vue`：履约文案含 `EN_ROUTE`。

**运维（测站已执行，生产发布时须同样操作）**

- Nginx：`client_max_body_size 20m`（default + default2 server）。
- PHP：`upload_max_filesize=20M`，`post_max_size=25M`。
- 库配置：`shop_base_config.image_max_filesize=20480`（KB）。
- 脚本：`patch_upload_limits_t.py`（含同步前 `smoke_gate` 门闩）。

**本迭代无新表/无 `001~005` 级 SQL**；状态值仅代码与前端约定，历史行兼容。

### 技师履约状态机（推荐，2026-12-03 修订）

| 履约 `fulfillment_status` | 页面主状态文案 | 底部按钮（依次） | 步骤条 |
|----------------------------|----------------|------------------|--------|
| `NOT_STARTED` | 待确认接单 | 拒单 / **确认接单** | 当前=接单 |
| `WAITING_ARRIVAL`（已点接单） | 已接单·待出发 | 拒单 / **出发上门** | 已完成接单，当前=出发 |
| `EN_ROUTE` | 前往客户途中 | **确认到达** | 已完成出发，当前=到达；**无提交完工** |
| `ARRIVED` | 已到达·待开始 | 现场报价(可选) / **开始服务** | 当前=服务 |
| `IN_PROGRESS` | 服务中 | 上传凭证 / **提交完工** | 当前=完工 |
| `WAITING_CONFIRM` | 待用户确认 | （无） | 全部完成 |

**说明**：「提交完工」只在 `IN_PROGRESS` 出现；出发后消失是**正常**——须先到达 → 开始服务 → 再上传凭证提交。顶部原「待上门」已改为按履约细分文案；步骤条区分「已完成」与「当前步」高亮。

### T 部署日志（2026-12-03）

| 时间（约） | 动作 | 结果 |
|------------|------|------|
| 14:xx | `patch_upload_limits_t.py`：nginx/php/`mvp.json`/`TechCtl` 上传限额 | OK |
| 14:28 | `_deploy_svc_fulfillment_t.py`：履约 PHP 6 文件 | OK，`FULFILL_EN_ROUTE` 在测站 |
| 14:28 | `_deploy_wap_h5_t.py`：H5 全量 → `/home/wwwroot/default/wap`，备份 `wap_backup_20261203142801` | OK |
| — | 核对脚本 `_audit_t_svc_deploy.py` | EN_ROUTE + uploadProof + wap 新包 |
| **19:04–19:08** | HBuilderX `publish web`（baseUrl=`60.205.148.114`）→ `smoke_gate` → `_deploy_wap_h5_t.py`；备份 `wap_backup_20261204190801`；技师单 `pages-technician-order.ae1a6bc3.js`（含 `perm_id`） | OK |
| **19:31–19:34** | 修复：完工凭证区嵌「提交完工」；去掉 scroll-view 遮挡底栏；H5 跳过 compress；上传错误文案；备份 `wap_backup_20261204193426`；`pages-technician-order.e8f871bd.js` | OK |
| **20:00–20:05** | 凭证图显示：`TechCtl::normalizeMediaUrl` + `JSON_UNESCAPED_SLASHES`；库内 order=7/9 URL 改 `?path=`；wap `fixImgUrl` 热补丁（bak `e8f871bd.js.bak_20261204200525`） | OK，`?path=` GET→image/png |
| **20:45–20:52** | 待处理接单：`tech_stage`/`tech_next_actions`；派单后接单以最近 ASSIGN 为界；列表热补丁 `da6b04d4.js.bak_20261204205207`（确认接单/拒单+二次确认） | OK，order 10/11 → `wait_accept` |
| **20:57–21:00** | 热补丁 children 含 `null` 导致技师页卡「加载中」→ 恢复 bak 后改稳妥补丁 `20261204e`（单按钮三元+确认接单） | 页面可渲染 |
| **21:05–21:10** | 履约 order 分包 `fixImgUrl` 热补丁坏包→恢复；换新文件名 `f4c20261204.js` 破缓存；order#4=待用户确认 | 须强刷 wap |
| **00:16–00:20** | **2026-12-04e**：HBuilderX `publish web`（baseUrl=114）→ `smoke_gate` → `_deploy_wap_h5_t.py`；备份 `wap_backup_20261205001837`；`pages-technician-order.3b1aecb6.js` / `orderDetail.3481ed7f.js` / `index.a940c363.js` | OK |

### 履约时间线统一（2026-12-04e）

**问题**：确认接单后步骤条仍停在「接单」；用户侧进度与「谁在等什么」不清晰；测站分包热补丁易坏包/缓存。

**修复**

| 路径 | 动作 |
|------|------|
| `uniapp/public/serviceFulfillTimeline.js` | 新增：`techTimeline` / `customerTimeline`（五步，与 `fulfillment_status` + `tech_accepted` 对齐） |
| `uniapp/pages/technician/order.vue` | 步骤条用模块；`canDepart` 须已接单；接单成功乐观更新后再 `load()` |
| `uniapp/pages/service/orderDetail.vue` | 用户五步只读条 + 顶部 `waitingWho` |
| `uniapp/public/http.js` | `timeout: 45000`；POST 非 200 走 `reject`（配合 `apiOk`） |
| `uniapp/pages/technician/index.vue` | 未登录不卡「加载中」；列表 `apiOk` |

**验收**：派单 `NOT_STARTED` → 仅「确认接单」、当前步=接单 → 接单后「接单」已勾、当前=出发、不可再点接单 → 出发/到达/开始/完工各仅一步主按钮；`PENDING_CONFIRM` 无底部技师操作；用户单详情「请您确认」步高亮。

### 凭证图显示（2026-12-04c）

**现象**：上传 toast 成功，点击预览/刷新后图不显示。

**根因**：Uploader 默认写 `http://host/image.php/shop/data/...`（PATH_INFO）。测站 nginx 对该形式回 **HTML**（非图片）；`image.php?path=shop/data/...` 与直链 `/shop/data/...` 正常。

**修复（default / T，P 发布时同样带上）**

| 路径 | 动作 | 可覆盖线上 |
|------|------|------------|
| `shop/controllers/Service/TechCtl.php` | `normalizeMediaUrl`：PATH→`?path=`；去多余 `\`；upload/detail/complete 列表走规范化 | 是（增量） |
| `shop/modules/service/services/ServiceFulfillmentService.php` | `proof_images` 用 `JSON_UNESCAPED_SLASHES` | 是 |
| `uniapp/pages/technician/order.vue` | `fixImgUrl` 同步改写（下次完整发 H5 用） | H5 发行 |
| 测站存量 `svc_fulfillment.proof_images` | 运维脚本 `_fix_proof_urls_t.py` 已改 order 7/9 | 仅 T |
| 测站 wap `pages-technician-order.e8f871bd.js` | `_patch_fiximg_wap_t.py` 热补丁（正式应以 HBuilderX 重发为准） | T 临时 |

> **说明**：14:28 前曾仅上上传限额而未上 `EN_ROUTE`，已在本日补全；后续同步须先 `smoke_gate.py`。

## 分期与可发布物

| 阶段 | 可发布 | 说明 |
|------|--------|------|
| M0 | SQL `001` + 模块骨架 + 后台商品 + uniapp 只读 | 能逛不能买 |
| M1 | 订单/支付适配/派单/履约/确认 + 技师最小工作台 | **首个可灰度闭环** |
| M2 | 报价/增项/补差支付 | 按服务项目开关 |
| M3 | 结算/钱包/提现/退款硬化 | 资金闭环 |

## 改动文件表（随开发追加；部署只拷已勾选阶段）

| 路径（相对仓库/站点根） | 操作 | 标记 | 目标站 | 说明 |
|-------------------------|------|------|--------|------|
| `docs/上门服务/上门服务-MVP分期实施计划.md` | 新增 | `DO_NOT_DEPLOY` | — | 分期计划 |
| `docs/ops/deploy/changes/home-service-mvp.md` | 新增 | `DO_NOT_DEPLOY` | — | 本清单 |
| `docs/ops/sql/service/001_svc_mvp_schema.sql` | 新增 | SQL | default | M0 表结构（已写；各环境执行，不放 web） |
| `shop/modules/service/lib/*` | 新增 | `NEW` | default | Constants/Db/Exception/Bootstrap |
| `shop/modules/service/services/*` | 新增 | `NEW` | default | Catalog/Order/Tech/Dispatch/Fulfillment/Payment/Log |
| `shop/modules/service/config/mvp.json` | 新增 | `NEW` | default | **生产务必 `"mock_pay": false`** |
| `shop/controllers/Service/CatalogCtl.php` | 新增 | `NEW` | default | 分类/列表/详情 |
| `shop/controllers/Service/OrderCtl.php` | 新增 | `NEW` | default | 下单/模拟支付/确认完成 |
| `shop/controllers/Service/TechCtl.php` | 新增 | `NEW` | default | 技师履约 API |
| `shop_admin/controllers/Service/ManageCtl.php` | 新增 | `NEW` | default | 后台页+JSON（分类/商品/技师/派单/订单） |
| `shop_admin/views/default/Service/Manage/*` | 新增 | `NEW` | default | 对齐商城后台风格列表/弹窗（非演示页） |
| `docs/ops/sql/service/002_admin_menu.sql` | 新增 | SQL | default | 菜单：服务中心（图标同商品 icon-shangping；V1.1 §15.1 MVP 子集） |
| `uniapp/pages/service/list.vue` | 新增/重写 | `NEW` | 小程序 | 到家服务目录页（顶部分类+左侧二级+商品栅格；支持 `?category_id=`） |
| `uniapp/pages/service/detail.vue` | 新增/重写 | `NEW` | 小程序 | 服务详情+预约（对齐设计稿风格） |
| `uniapp/pages/service/orders.vue` | 新增/重写 | `NEW` | 小程序 | 服务订单列表（支付/取消/确认+技师入口） |
| `uniapp/pages/service/orderDetail.vue` | 新增 | `NEW` | 小程序 | 用户订单详情 |
| `uniapp/pages/technician/index.vue` | 新增/重写 | `NEW` | 小程序 | 技师工作台：待处理/服务中/待确认/已完成 + 上下线 |
| `uniapp/pages/technician/order.vue` | 新增/重写 | `NEW` | 小程序 | 履约详情：接单/拒单/出发/到达/开始/完工 |
| `uniapp/pages/technician/settings.vue` | 新增 | `NEW` | 小程序 | 接单设置：上下线/技能只读/范围说明 |
| `uniapp/pages/user/user.vue` | 修改 | `TOUCH_EXISTING` | 小程序 | 个人中心「到家服务」区块；技师入口按审核显隐 |
| `shop_admin/views/default/Service/Manage/_form_boot.php` | 新增 | `NEW` | default | 弹窗表单防滚动 + `SvcImgUpload` 选图上传 |
| `shop_admin/views/default/Service/Manage/*Edit.php` | 修改 | `NEW` | default | 分类图标/服务封面与详情图/技师头像可上传 |
| `shop_admin/controllers/Service/ManageCtl.php` | 修改 | `NEW` | default | 保存 icon/cover_image/images_json/avatar |
| `uniapp/pages/technician/order.vue` | 修改 | `NEW` | 小程序 | 完工凭证相册/拍照上传；`fixImgUrl`/`proof_images_list` 防双重编码导致不显示 |
| `shop/controllers/Service/TechCtl.php` | 修改 | `NEW` | default | complete 读原始 `$_REQUEST` 解析凭证 JSON；detail 回 `proof_images_list` |
| `uniapp/pages.json` | 修改 | `TOUCH_EXISTING` | 小程序 | 注册 service / technician 路由与导航栏样式 |
| `shop/controllers/Service/PaymentCtl.php` | 新增 | `NEW` | default | prepare + channelNotify 支付适配入口 |
| `shop/controllers/Service/TechCtl.php` | 修改 | `NEW` | default | 补齐 reject/depart/detail/profile |
| `shop/modules/service/services/ServiceOrderService.php` | 修改 | `NEW` | default | 时段容量、取消仅待支付、present 展示 |
| `shop/modules/service/services/ServiceDispatchService.php` | 修改 | `NEW` | default | 技师拒单回待派 |
| `shop/modules/service/services/ServiceFulfillmentService.php` | 修改 | `NEW` | default | 出发 `EN_ROUTE`、到达兼容旧单；完成凭证必填 |
| `shop/modules/service/lib/ServiceConstants.php` | 修改 | `NEW` | default | 履约态 `EN_ROUTE`（**2026-12-03**） |
| `shop/modules/service/services/ServiceDispatchService.php` | 修改 | `NEW` | default | 派单 `NOT_STARTED`；接单 → `WAITING_ARRIVAL`（**2026-12-03**） |
| `shop/modules/service/services/ServiceFulfillmentService.php` | 修改 | `NEW` | default | 出发写 `EN_ROUTE`；到达允许 `EN_ROUTE`（**2026-12-03**） |
| `shop/modules/service/lib/ServiceBootstrap.php` | 修改 | `NEW` | default | `proofUploadMaxBytes()`（**2026-12-03**） |
| `shop/controllers/Service/TechCtl.php` | 修改 | `NEW` | default | `uploadProof` 完工照 20MB（**2026-12-03**） |
| `shop/modules/service/config/mvp.json` | 修改 | `NEW` | default | `proof_upload_max_bytes`=20971520（**2026-12-03**） |
| `uniapp/pages/technician/order.vue` | 修改 | `NEW` | H5/小程序 | 五步进度；压缩 + `uploadProof`（**2026-12-03**） |
| `uniapp/pages/technician/index.vue` | 修改 | `NEW` | H5/小程序 | 列表「确认到达」含 `EN_ROUTE`（**2026-12-03**） |
| `uniapp/pages/technician/index.vue` | 修改 | `NEW` | H5/小程序 | 待处理主 CTA：确认接单/拒单/出发/到达+二次确认（**2026-12-04d**） |
| `uniapp/pages/technician/order.vue` | 修改 | `NEW` | H5/小程序 | 接单等操作二次确认；校验业务 status（**2026-12-04d**） |
| `shop/modules/service/services/ServiceOrderService.php` | 修改 | `NEW` | default | `tech_stage`/`tech_next_actions`（**2026-12-04d**） |
| `shop/modules/service/services/ServiceDispatchService.php` | 修改 | `NEW` | default | 接单以最近派单为界；派单回 `NOT_STARTED`（**2026-12-04d**） |
| `shop/controllers/Service/TechCtl.php` | 修改 | `NEW` | default | `hasAcceptedAfterAssign`（**2026-12-04d**） |
| `uniapp/public/serviceFulfillTimeline.js` | 新增 | `NEW` | H5/小程序 | 技师/用户履约五步时间线（**2026-12-04e**） |
| `uniapp/pages/technician/order.vue` | 修改 | `NEW` | H5/小程序 | 时间线模块 + 接单后当前=出发（**2026-12-04e**） |
| `uniapp/pages/service/orderDetail.vue` | 修改 | `NEW` | H5/小程序 | 用户五步 + `waitingWho`（**2026-12-04e**） |
| `uniapp/public/http.js` | 修改 | `NEW` | H5/小程序 | 超时与 POST 错误 reject（**2026-12-04e**） |
| `uniapp/pages/service/orderDetail.vue` | 修改 | `NEW` | H5/小程序 | 履约文案 `EN_ROUTE`（**2026-12-03**） |
| `docs/ops/deploy/dev-env/patch_upload_limits_t.py` | 新增 | `DO_NOT_DEPLOY` | T/P 运维 | nginx+PHP 20M + 同步前 `smoke_gate` |
| `docs/ops/deploy/dev-env/_deploy_wap_h5_t.py` | 修改 | `DO_NOT_DEPLOY` | T | 同步前强制 `smoke_gate` |
| `docs/ops/deploy/nginx/mall-upload-body-size.snippet` | 新增 | `DO_NOT_DEPLOY` | P/T | nginx 片段说明 |
| `docs/ops/sql/service/006_upload_image_max_20m.sql` | 新增 | SQL 可选 | default | `image_max_filesize`=20480 KB |
| `docs/ops/deploy/dev-env/smoke_svc_mvp.py` | 修改 | `DO_NOT_DEPLOY` | — | 冒烟含 `EN_ROUTE` 状态链（**2026-12-03**） |
| `docs/ops/deploy/dev-env/smoke_svc_mvp.php` | 修改 | `DO_NOT_DEPLOY` | — | 接单/出发/到达 PHP 服务链（**2026-12-03**） |
| `shop/modules/service/config/mvp.json` | 修改 | `NEW` | default | max_orders_per_slot；生产 mock_pay=false |
| `uniapp/pages/index/index.vue` | 修改 | `TOUCH_EXISTING` | 小程序 | 首页公告上方第三行到家服务分类入口 → `/pages/service/list?category_id=` |
| `shop/controllers/Service/CatalogCtl.php` | 修改 | `NEW` | default | categories 回 tree；items 支持 keyword/子类 |
| `shop/modules/service/services/ServiceCatalogService.php` | 修改 | `NEW` | default | categoryTree / keyword / include_children |
| `docs/ops/sql/service/003_local_demo_catalog_seed.sql` | 新增 | `DO_NOT_DEPLOY` | — | **仅本机**演示目录种子，禁生产 |
| `docs/ops/deploy/dev-env/smoke_svc_mvp.py` | 新增 | `DO_NOT_DEPLOY` | — | 库状态机冒烟 |
| `docs/ops/deploy/dev-env/smoke_svc_mvp.php` | 新增 | `DO_NOT_DEPLOY` | — | PHP CLI 冒烟（有 php 时） |
| `docs/ops/sql/service/004_m2_m3_quote_finance.sql` | 新增 | SQL | default | M2/M3：报价明细扩展 + 结算/钱包/提现/退款表 + order.refund_amount |
| `docs/ops/sql/service/005_admin_menu_m2_m3.sql` | 新增 | SQL | default | 菜单：标准增项 + 财务结算（结算/提现/退款） |
| `shop/modules/service/services/ServiceQuoteService.php` | 新增 | `NEW` | default | 现场报价/增项/确认/拒绝/补差 |
| `shop/modules/service/services/ServiceWalletService.php` | 新增 | `NEW` | default | 技师钱包（独立 svc_*，禁写 user_points） |
| `shop/modules/service/services/ServiceSettlementService.php` | 新增 | `NEW` | default | 完成结算 + 退款冲正 |
| `shop/modules/service/services/ServiceRefundService.php` | 新增 | `NEW` | default | 退款申请/审核（不改写历史支付成功行） |
| `shop/modules/service/services/ServiceWithdrawService.php` | 新增 | `NEW` | default | 提现申请/审核打款记账 |
| `shop/modules/service/services/ServicePaymentAdapter.php` | 修改 | `NEW` | default | 补差支付成功钩子；幂等入账 |
| `shop/modules/service/services/ServiceFulfillmentService.php` | 修改 | `NEW` | default | 报价待确认禁开始；完成触发结算；超时自动确认 |
| `shop/controllers/Service/OrderCtl.php` | 修改 | `NEW` | default | confirmQuote/rejectQuote/applyRefund；补差 mockPay 重建 |
| `shop/controllers/Service/TechCtl.php` | 修改 | `NEW` | default | addons/submitQuote/wallet/applyWithdraw；detail 回报价 |
| `shop_admin/controllers/Service/ManageCtl.php` | 修改 | `NEW` | default | 增项/报价规则/结算/提现/退款 JSON + 页 |
| `shop_admin/views/default/Service/Manage/{addon,settlement,withdraw,refund}.php` | 新增 | `NEW` | default | 后台财务与增项目录页 |
| `shop_admin/views/default/Service/Manage/itemEdit.php` | 修改 | `NEW` | default | 现场报价开关/上限/分佣 |
| `account/modules/pay/models/Consume/DepositModel.php` | 修改 | `TOUCH_EXISTING` | default | notifyShop 后分流 `notifyServicePaymentIfNeeded` |
| `uniapp/pages/service/orderDetail.vue` | 修改 | `NEW` | 小程序 | 报价确认/拒绝/补差支付/退款申请 |
| `uniapp/pages/technician/order.vue` | 修改 | `NEW` | 小程序 | 现场报价提交（标准增项+自主） |
| `uniapp/pages/technician/wallet.vue` | 新增 | `NEW` | 小程序 | 技师钱包余额/流水/提现 |
| `uniapp/pages/technician/index.vue` | 修改 | `NEW` | 小程序 | 底栏入口「钱包提现」 |
| `uniapp/pages.json` | 修改 | `TOUCH_EXISTING` | 小程序 | 注册 technician/wallet |
| `docs/ops/deploy/dev-env/smoke_svc_m2_m3.py` | 新增 | `DO_NOT_DEPLOY` | — | M1+M2+M3 库级商业冒烟 |
| `docs/ops/deploy/dev-env/smoke_svc_remaining.py` | 新增 | `DO_NOT_DEPLOY` | — | 商城交易挂靠/SP隔离/退款mock/超时确认/HTTP回归 |
| `docs/ops/deploy/dev-env/smoke_gate.py` | 新增 | `DO_NOT_DEPLOY` | — | 测站同步前门闩（调 MVP PHP/py 冒烟） |
| `docs/ops/deploy/dev-env/_deploy_svc_fulfillment_t.py` | 新增 | `DO_NOT_DEPLOY` | T | 履约 EN_ROUTE/uploadProof PHP 增量 |
| `docs/ops/deploy/dev-env/_audit_t_svc_deploy.py` | 新增 | `DO_NOT_DEPLOY` | T | 只读核对测站 PHP/wap 版本 |
| `docs/ops/deploy/dev-env/_deploy_svc_m2_m3_t.py` | 新增 | `DO_NOT_DEPLOY` | — | 测站增量部署脚本 |
| `shop/modules/service/services/ServiceChannelRefund.php` | 新增 | `NEW` | default | 微信/支付宝原路退款适配（无凭证可 mock） |
| `shop/modules/service/services/ServicePaymentAdapter.php` | 修改 | `NEW` | default | `ensureMallTrade` 创建 `pay_consume_trade`(SP)；`buildPayUrl` |
| `shop/controllers/Service/PaymentCtl.php` | 修改 | `NEW` | default | prepare 回 `pay_url`/`pay_sn`；补齐 mall trade |
| `account/modules/pay/models/Consume/DepositModel.php` | 修改 | `TOUCH_EXISTING` | default | SP 跳过 order_info；processDeposit 跳过 SP setPaidYes |
| `shop/task/crons/svc_auto_confirm.php` | 新增 | `NEW` | default | 超时自动确认 cron |
| `shop/modules/service/config/mvp.json` | 修改 | `NEW` | default | auto_confirm_hours/pay_platform_*；**生产 mock_pay=false** |
| `uniapp/pages/service/orders.vue` | 修改 | `NEW` | 小程序 | 报价提示/补差/真实支付入口 |
| `uniapp/pages/service/orderDetail.vue` | 修改 | `NEW` | 小程序 | prepare→收银台；mock/真实双路径 |
| `shop/modules/service/services/ServiceRefundService.php` | 修改 | `NEW` | default | 退款成功更新 order_status；防重复申请；支付态 REFUNDING |
| `shop/modules/service/services/ServiceOrderService.php` | 修改 | `NEW` | default | present 含 pay/refund 展示字段 |
| `shop/modules/service/services/ServiceSettlementService.php` | 修改 | `NEW` | default | 退款拒绝解冻结算 |
| `uniapp/pages/service/orderDetail.vue` | 修改 | `NEW` | 小程序/H5 | 退款态展示；canRefund 校验 |
| `uniapp/pages/service/orders.vue` | 修改 | `NEW` | 小程序/H5 | 列表 status_label |
| `shop_admin/views/default/Service/Manage/refund.php` | 修改 | `NEW` | default | 退款状态中文/完成时间 |

## 数据库 / 配置

| 项 | 是否需要 | 说明 |
|----|----------|------|
| SQL `001_svc_mvp_schema.sql` | M0 起 | 仅 `wfwx`；执行前 `SELECT DATABASE()` |
| SQL `002`/`005` 菜单 | M0/M3 | 后台菜单 |
| SQL `004` | M2/M3 | 财务与报价硬化 |
| SQL `007_notify_email.sql` | **通知上线必做** | `svc_technician.notify_email` + `svc_notification_log`；**未执行则后台录入技师 SQL 报错** |
| SQL `006` | 可选 | 仅调大图床 `image_max_filesize`（KB）；**2026-12-03 测站已 UPDATE** |
| `003` 演示种子 | **仅本机** | 禁测站/生产 |
| 配置 ini | 否整文件 | 支付商户等沿用现网；业务开关进 `svc_*` / mvp.json |
| nginx / php.ini | **运维** | 上传 20M：`client_max_body_size` + `upload_max_filesize`（生产 P 发布前对照 T 执行，**禁止覆盖整文件**） |
| crontab | 建议 | `*/5 * * * * php56 .../svc_auto_confirm.php` |

## 部署步骤（每阶段发布时勾选）

**硬约定（2026-12-03）**：凡 `_deploy_*_t.py` / `patch_upload_limits_t.py` 同步测站前，必先本机冒烟：

```bash
python docs/ops/deploy/dev-env/smoke_gate.py
# 或 php docs/ops/deploy/dev-env/smoke_svc_mvp.php --root=Q:/work/wenxin/code
```

未出现 `MVP smoke PASS` / `LOCAL SMOKE PASS` → **不得**上传 T。

1. [x] 确认目标：测站 T `/home/wwwroot/default` + 库 `wfwx`（`60.205.148.114`）

### 测站 H5（wap）含技师页（2026-12-02）

| 路径 | 说明 |
|------|------|
| `uniapp/unpackage/dist/build/web` | HBuilderX「发行 → 网站-H5」产物（**同步脚本不拷贝 `uniapp/`**，须单独发布） |
| `/home/wwwroot/default/wap/` | 测站静态 H5；须含 `static/js/pages-technician-*.js` |
| `docs/ops/deploy/dev-env/_deploy_wap_h5_t.py` | 本机产物上传 T（发布前备份为 `wap_backup_YYYYMMDDHHMMSS`） |

测站验收地址：`http://60.205.148.114/wap/#/pages/technician/index`（发行时 `http.js` 的 `baseUrl` 需指向 `http://60.205.148.114`）。

测站验收账密（2026-12-03，`docs/ops/deploy/dev-env/_seed_t_svc_accounts.php`）：

| 角色 | 账号 | 密码 |
|------|------|------|
| 后台 | `admin` | `admin123456` |
| 客户 | `svcuser` | `svcUser123456` |
| 技师 | `svctech` | `svcTech123456` |
| 备用客户 | `shop` | `123456` |
2. [x] 增量拷贝 M2/M3 `NEW`/`TOUCH_EXISTING`（未整包覆盖；未改 ini）
3. [x] 执行 SQL `004` + `005`（本机 3307 + 测站均已执行）
4. [x] 冒烟：本机 `smoke_svc_m2_m3.py` + `smoke_svc_remaining.py` PASS；测站 PHP56 冒烟 PASS
5. [x] 前端能力已合入仓库（quote/wallet/补差/真实支付入口）；随小程序/H5 发版生效
6. [ ] 生产 P：见下「生产 P 发布清单（待 T 签字后勾选）」

## 生产 P 发布清单（待 T 签字后勾选）

**逐步执行手册（服务端）**：[`docs/ops/deploy/plans/home-service-server-launch.md`](../plans/home-service-server-launch.md) — 备份、SQL 顺序、文件清单、`mvp.json`、cron、冒烟。

目标：`/home/wwwroot/default` + 库 `wfwx`（**禁止 default2 混发，除非单独立项**）。拷贝前备份将覆盖文件；发布后对应用例冒烟。

### 1. 本机门槛

- [ ] `python docs/ops/deploy/dev-env/smoke_gate.py` → `LOCAL SMOKE PASS`
- [ ] T 业务验收签字（含退款存量 + **2026-12-03** 技师履约/上传用例）

### 2. 增量 PHP（与 T 同路径）

| 路径 | 可覆盖线上同名 |
|------|----------------|
| `shop/modules/service/lib/ServiceConstants.php` | 是 |
| `shop/modules/service/lib/ServiceBootstrap.php` | 是 |
| `shop/modules/service/config/mvp.json` | 是（**P 须 `mock_pay:false`**） |
| `shop/modules/service/services/ServiceDispatchService.php` | 是 |
| `shop/modules/service/services/ServiceFulfillmentService.php` | 是 |
| `shop/controllers/Service/TechCtl.php` | 是 |
| 退款等相关（若 T 已验、P 未上） | 按表内 `ServiceRefundService` 等历史行一并核对 |

**禁止覆盖**：`*config*.ini.php`、`cache.ini.php`、`redis.ini.php`、`global.ini.php`、`shop/data` 上传与日志。

### 3. 前端

- [ ] 小程序/H5 发行（baseUrl 指向生产域名）；wap 若生产独立目录，按现网路径增量，**不整包覆盖** user 上传目录
- [ ] 本迭代源文件：`uniapp/pages/technician/order.vue`、`index.vue`、`service/orderDetail.vue`

### 4. 基础设施（生产机手工，记入发布单）

- [ ] nginx：各商城 `server` 增加或改为 `client_max_body_size 20m`（参考 `docs/ops/deploy/nginx/mall-upload-body-size.snippet`）
- [ ] PHP-FPM：`upload_max_filesize=20M`，`post_max_size≥25M`，reload/restart fpm
- [ ] `shop_base_config`：`image_max_filesize=20480`（或后台「上传配置」等价修改）

### 5. 发布后冒烟

- [ ] 技师一单：接单 → 出发 → 到达（进度五步可见）
- [ ] 完工拍照上传 ≤20MB
- [ ] 退款/报价/结算抽查（回归）

### 6. 生产发布记录（发布后填写）

| 字段 | 内容 |
|------|------|
| 发布时间 | |
| 操作人 | |
| 备份路径 | |
| 拷贝清单版本 | 本文件 git 提交或日期 |
| 回滚点 | 上表 PHP 备份 + wap 备份 |

## 冒烟（M1+M2+M3 + 剩余）

- [x] 锁价支付 → 派单履约 → 现场报价确认 → 补差 → 完成结算
- [x] 提现审核记账 + 退款冲正（已付金额不改写伪装）
- [x] 支付回调幂等（重复 notify_id 跳过）
- [x] SP 交易不污染 `shop_order_info`；商城首页/目录 HTTP 200
- [x] 超时确认 cron 文件与 `auto_confirm_hours` 配置就绪
- [x] **2026-12-03** 履约链：`NOT_STARTED` → `WAITING_ARRIVAL` → `EN_ROUTE` → `ARRIVED`（`smoke_svc_mvp.py` / `smoke_svc_mvp.php`）

## 回滚

- 代码：去掉本阶段新增文件；`TOUCH_EXISTING` 用备份恢复
- 数据：`svc_*` 表可保留；业务开关全部下架服务即可停流量
- **禁止**为回滚删除已产生的支付/结算流水表数据（只停用）
