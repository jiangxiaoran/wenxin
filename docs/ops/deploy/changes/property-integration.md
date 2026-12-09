# 改动清单：物业 × 商城跨系统集成

| 项 | 内容 |
|----|------|
| 功能 | 物业缴费事件 → 商城积分（Open API V1.x + 独立模块） |
| 目标站点 | **待确认**（测试：`mall-dev`；生产：`default` / `default2` 分别评估） |
| 对应库 | `wfwx` / `wfwx2`（随站点，禁止混库） |
| 方案基线 | `docs/商城平台 × 物业系统业务逻辑落地与开发实施方案 V2.0.md` |
| 契约基线 | API 契约 V1.x（不改对外字段语义） |
| 状态 | 本地验收通过；**完整部署方案（含小程序）** → `docs/ops/deploy/plans/property-integration-full-deploy.md`；热更摘要 → `property-integration-hot-deploy.md`；**会员按需绑定** → `changes/property-member-bind.md`；**退款前置校验+冲正** → `changes/property-refund-check.md` |
| 日期 | 2026-10-23（绑定/退款切片 2026-10-30） |

## 设计原则（已约定）

- [x] 新增能力独立目录 `shop/modules/property` + `shop/open-api/property`，不深度融合存量业务
- [x] 部署仅增量拷贝本清单文件
- [x] 不覆盖线上 `*.ini.php` 与 `*/data`
- [x] 正式链路不依赖 `syncThirdPoints` / `thirdMobileLoginOrRegister`
- [x] 不自动创建未匹配商城会员；冲突不静默合并
- [x] 关键步骤可审计（本文件 + technical-design 文档）

## 阶段进度

| 阶段 | 状态 | 说明 |
|------|------|------|
| 0 源码审计 | 完成 | `docs/technical-design/V2.0-源码审计报告.md` |
| 1 接口与表结构 | 完成 | Open API 入口 + HMAC + SQL |
| 2 会员同步/登录关联 | 完成 | API-02/05 + 登录 hook |
| 3 规则与缴费事件 | 完成 | API-03/04；**测试站 e2e 发奖/幂等通过** |
| 4 渠道二维码 | 完成 | 生成服务 + 后台 API + 小程序 scene 解析 |
| 后台管理 | 完成 | 小区映射（含手动新增/编辑/停用）/规则/会员/事件/渠道码 + 菜单 |
| 5 物业侧 | 模拟器 | `docs/ops/property-simulator`（T01–T16+压测）；真实物业源码不在本仓 |
| 6～7 联调/发布 | 计划就绪 | 见无感部署计划；波次 A=mall-dev → B=default → C=default2 |

## 改动文件表

| 路径（相对站点根） | 操作 | 标记 | 说明 |
|--------------------|------|------|------|
| `shop/modules/property/lib/*` | 新增 | NEW | 常量/响应/DB/异常 |
| `shop/modules/property/services/PropertyHmacAuthService.php` | 新增 | NEW | HMAC/nonce |
| `shop/modules/property/services/PropertyApiLogService.php` | 新增 | NEW | 审计日志 |
| `shop/modules/property/services/PropertyCommunityService.php` | 新增 | NEW | API-01 |
| `shop/modules/property/services/PropertyMemberService.php` | 新增 | NEW | API-02/05 |
| `shop/modules/property/services/PropertyPointsRuleService.php` | 新增 | NEW | 规则计分 |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 新增 | NEW | API-03/04 |
| `shop/modules/property/services/PropertyLoginHook.php` | 新增 | NEW | 登录关联钩子 |
| `shop/modules/property/services/PropertyChannelQrService.php` | 新增 | NEW | 渠道码生成/唯一性/scene |
| `shop/open-api/property/v1/index.php` | 新增 | NEW | REST 入口 |
| `shop_admin/controllers/Property/ChannelCtl.php` | 新增 | NEW | 后台：校验编码/生成码/列表 |
| `shop_admin/controllers/Property/ManageCtl.php` | 新增 | NEW | 后台管理 JSON + 页面入口 |
| `shop_admin/views/default/Property/Manage/*.php` | 新增/修订 | NEW | API密钥/小区映射手动增改停；规则/会员/事件/渠道码 UI；会员·缴费 CSV 导出；渠道码删除 |
| `docs/ops/sql/property/004_admin_menu.sql` | 新增 | DO_NOT_DEPLOY | 后台菜单（设置→物业集成） |
| `docs/ops/sql/property/007_admin_menu_api_client.sql` | 新增 | DO_NOT_DEPLOY | 增量菜单：API密钥 |
| `account/controllers/Connect/WeixinCtl.php` | 修改 | TOUCH_EXISTING | 登录成功调 PropertyLoginHook |
| `shop_admin/controllers/Base/OuterCtl.php` | 修改 | TOUCH_EXISTING | save 时校验 channel_code 唯一 |
| `uniapp/common/propertyChannel.js` | 新增 | NEW | scene 解析工具 |
| `uniapp/App.vue` | 修改 | TOUCH_EXISTING | onLaunch 捕获渠道 scene |
| `uniapp/pages/index/index.vue` | 修改 | TOUCH_EXISTING | onLoad 捕获渠道 scene |
| `docs/ops/sql/property/001_*.sql` | 新增 | DO_NOT_DEPLOY | 表结构 |
| `docs/ops/sql/property/002_seed_dev_client.sql` | 新增 | DO_NOT_DEPLOY | 测试客户端种子 |
| `docs/ops/sql/property/003_seed_e2e_linked_member.sql` | 新增 | DO_NOT_DEPLOY | e2e 已关联会员 |
| `docs/ops/sql/property/005_seed_t03_t13.sql` | 新增 | DO_NOT_DEPLOY | T03 规则关闭小区 + T13 冲突手机号 |
| `docs/ops/sql/property/006_seed_robustness.sql` | 新增 | DO_NOT_DEPLOY | 无规则/停用小区/第二小区（健壮性套件） |
| `docs/ops/deploy/nginx/open-api-property.conf.example` | 新增 | DO_NOT_DEPLOY | nginx 示例 |
| `docs/technical-design/*` | 新增 | DO_NOT_DEPLOY | 审计/迁移文档 |
| `docs/ops/deploy/changes/property-integration.md` | 修改 | DO_NOT_DEPLOY | 本清单 |
| `docs/ops/property-simulator/*` | 新增 | DO_NOT_DEPLOY | 模拟器 + 后台验收脚本 ADMIN-TEST / admin_property_test.py |
| `docs/ops/monitor/*` | 修订 | DO_NOT_DEPLOY | 运维监控 V1.1（诊断/分组看板/备份检查）；独立 `/opt` 部署 |

## 数据库 / 配置

| 项 | 是否需要 | 说明 |
|----|----------|------|
| SQL 迁移 | 是 | `001_*.sql`；双库分别执行 |
| 测试种子 | 可选 | `002`/`003`；生产禁用 |
| 配置项 | 是 | API client 密钥；微信小程序 appid/secret（生成码） |
| nginx | 是 | `/open-api/property/v1/` → `shop/open-api/property/v1/index.php` |

## 后台管理入口

菜单：设置 → **物业集成**（需执行 `004_admin_menu.sql`，rights 复用渠道设置 113）

| 菜单 | 页面 URL |
|------|----------|
| API密钥 | `administrator.php?ctl=Property_Manage&met=apiClient&typ=e` |
| 小区映射 | `...?met=communityMap&typ=e` |
| 积分规则 | `...?met=pointsRule&typ=e` |
| 会员关联 | `...?met=memberLink&typ=e` |
| 缴费事件 | `...?met=paymentEvent&typ=e` |
| 渠道二维码 | `...?met=channelQr&typ=e` |

渠道码 API：`Property_Channel` 的 `generateQrcode` / `deleteQrcode` / `checkChannelCode` 等。scene：`c_{channel_code}`。

导出：`Property_Manage&met=memberLinkExport` / `paymentEventExport`（UTF-8 CSV，跟随当前筛选，最多 1 万行）。

会员「仅待核验/冲突」=`link_status IN (PENDING, CONFLICT)`：待核验=未绑商城用户；冲突=身份不一致需人工。

## 测试节奏（已确认 · 强制隔离）

权威：`docs/ops/deploy/ENV-ISOLATION.md`

| 阶段 | 范围 | 说明 |
|------|------|------|
| ① 现在 | **本地严格测试** | `TEST-PLAN.md` + `ADMIN-TEST.md`；库仅本机 `3307/wfwx` |
| ② 联调 | **测试站 mall-dev** | 本地全绿后再增量部署；独立 client/密钥；小流量；**对物业开放清单** → `plans/property-integration-test-handover.md` |
| ③ 上线 | **生产 default/default2** | 仅清单增量；**禁止**模拟器压测与 `002`～`006` 种子；正式域名/正式库与测网完全隔离 |

## 部署步骤（发布时勾选）

**完整可落地方案（门禁、发包、A/B/C、小程序 M、对物业开放、回滚、记录模板）：**  
`docs/ops/deploy/plans/property-integration-full-deploy.md`

热更边界摘要：`docs/ops/deploy/plans/property-integration-hot-deploy.md`

摘要：

1. [ ] 门禁：本地模拟器绿 → 才进测试站 → 才进生产
2. [ ] 打发布包（方案 §4）；确认目标站（mall-dev / default / default2）与对应库
3. [ ] 备份 TOUCH：`WeixinCtl.php`、`OuterCtl.php`（及已有 property 目录）
4. [ ] 目标库执行 SQL `001` + `004`（+`007` 如需）；生产禁用 `002`～`006`
5. [ ] 增量拷贝 NEW；TOUCH 以**线上基线**合并（default2 强制 diff）
6. [ ] 配置 API client / 小区映射 / 规则（生产密钥勿用开发种子）
7. [ ] nginx 增量 location + `nginx -t && nginx -s reload`（无 restart）
8. [ ] 冒烟；对物业开放单独门禁（方案 §8）
9. [ ] 小程序波次 M：体验版 → 扫渠道码 → 正式版（方案 §9）
10. [ ] 回滚：恢复备份；规则关闭或 client 停用可作止血

## 冒烟检查

- [x] `GET /open-api/property/v1/health` → SUCCESS（测试站）
- [x] `POST communities/sync` 签名通过
- [x] `members/sync` 未知手机号 → `PENDING_VERIFICATION`（不建号）
- [x] 未关联缴费 → `MEMBER_NOT_LINKED`
- [x] 含 `points` → `400 INVALID_ARGUMENT`
- [x] 已关联缴费 30 元 → `GRANTED` 300 分（规则 10 分/元）
- [x] 同 `event_id` 重放 → 不重复加分
- [x] 同订单不同 `event_id` → 返回原结果、余额不变
- [x] `GET events/{event_id}` 可查
- [ ] 后台 `generateQrcode`（依赖微信小程序配置，需人工点一次）
- [ ] 真机扫码 scene → `channel_code` 入库（需发小程序）

## 变更记录（审计时间线）

| 时间 | 步骤 | 说明 |
|------|------|------|
| 2026-10-21 | 阶段 0～3 | Open API + 表 + 会员/事件 |
| 2026-10-21 | 测试站 | mall-dev 部署 + nginx；health=200 |
| 2026-10-21 | e2e | 发奖 300 分；幂等通过；余额 7100→7400 仅一次 |
| 2026-10-21 | 阶段 4 | ChannelQrService + Property_ChannelCtl；uniapp scene；OuterCtl 唯一性 |
| 2026-10-21 | 后台管理 | Property_ManageCtl + 5 个列表页 + 004 菜单 SQL |
| 2026-10-21 | 测试策略 | 先本地自测；物业联调时再开放测试站 API |
| 2026-10-21 | 物业模拟器 | `docs/ops/property-simulator`：HMAC 客户端、T01–T16、异常边界、多线程压测 |
| 2026-10-21 | 模拟器看板 | `web_server.py` + `web/`：双栏对照物业请求/商城回包 + 进度 |
| 2026-10-21 | 本地 HMAC | 32 位 PHP `intval(毫秒时间戳)` 溢出导致全量 AUTH_FAILED；已修 `PropertyHmacAuthService`；php.ini `always_populate_raw_post_data=-1` |
| 2026-10-22 | 无感部署计划 | `docs/ops/deploy/plans/property-integration-hot-deploy.md`（分期 A/B/C、热更边界、回滚） |
| 2026-10-22 | 严格测试计划 | `docs/ops/property-simulator/TEST-PLAN.md`（契约 T01–T16 × V2.0 §17 矩阵 + 分会话） |
| 2026-10-22 | 本地验收 | 模拟器 40/40 + 压测；后台 ADMIN 35/35 + 逻辑 20/20 |
| 2026-10-22 | 环境隔离 | `docs/ops/deploy/ENV-ISOLATION.md`：本地→测试站→生产；生产禁模拟器/开发种子 |
| 2026-10-23 | 完整部署方案 | `docs/ops/deploy/plans/property-integration-full-deploy.md`（商城+SQL+nginx+小程序+开放门禁） |
| 2026-11-09 | 生产上线 Runbook | `plans/property-production-golive-20261109.md` + `scripts/backup_property_changed_files.sh`（热更/备份结构/回滚） |
| 2026-11-09 | MySQL 专业备份脚本 | `scripts/backup_property_mysql.sh`（property/full/schema、白名单库名、sha256、gzip） |

## 已知风险 / 待确认

1. 积分取整：当前 `floor(amount * points_per_yuan)`。  
2. `PAYMENT_REVERSED`：只记事件，不自动冲正。  
3. 积分入账与事件事务可能跨连接：e2e 成功，生产需再观察失败回滚。  
4. 生成小程序码依赖现网 `wechat_xcx_app_id/secret`。  
5. TOUCH 文件在 default2 必须以线上基线合并。  
6. 阶段 5 物业侧不在本仓，需另库对接发送任务。
