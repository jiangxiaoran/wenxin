# 商城项目接手 · 30 天清单

| 项 | 内容 |
|----|------|
| 适用 | 全盘接手研发 + 运维基线（文心商城 ZeroPHP 4.5.43） |
| 原则 | 先总图 → 主链 → 模块深挖 → 发布/运维；每天有可勾选产出 |
| 环境 | 默认只碰 **本地 L**；测试站 / 生产须单独确认（见 `ENV-ISOLATION.md`） |
| 日期 | 2026-10-23 |

> 用法：每天结束勾选当日项；卡壳只记「卡在哪条链路 + 哪个文件」，第二天继续。  
> 相关地图：`docs/technical-audit/01`～`10`、`docs/ops/deploy/`、`docs/ops/商城平台生产运维方案 V1.0.md`。

---

## 总进度

| 周 | 主题 | 完成标准（周末自检） |
|----|------|----------------------|
| W1 | 总图 + 本地可跑 + 双站概念 | 能口述入口/目录/双库；本机 health 或首页可开 |
| W2 | 会员 / 登录 / 积分 | 能画出「登录→user_id→积分余额/流水」 |
| W3 | 订单支付 + 后台权限 | 能说明支付回调幂等；知道后台 rights 怎么拦 |
| W4 | 物业模块 + 发布纪律 + 运维基线 | 能按改动清单增量发布；知道回滚与止血 |

---

## 第 1 周 · 总图与本地

### Day 1 — 仓库与文档地图

- [ ] 浏览根目录：`shop` / `account` / `shop_admin` / `uniapp` / `libraries` / `docs`
- [ ] 通读 `docs/technical-audit/01-project-overview.md`
- [ ] 通读 `docs/ops/deploy/DEPLOY-NOTES-FROM-AUDIT.md`（双站双库）
- [ ] 通读 `docs/ops/deploy/ENV-ISOLATION.md`
- [ ] **产出**：自己画一张草图（纸或 md）：三入口 → 三应用 → MySQL/Redis

### Day 2 — 路由与配置边界

- [ ] 打开 `index.php`、`account.php`、`administrator.php`，确认 `INI_PATH` 都指向 `shop/configs`
- [ ] 理解路由：`?ctl=&met=&typ=json`（可在本地后台 Network 里抓一条）
- [ ] 只读浏览 `shop/configs/` 文件名；**不改**线上同名 ini
- [ ] 记下禁止覆盖项（ini、`*/data`）
- [ ] **产出**：列出「可发代码路径 vs 绝不可覆盖路径」各 5 条

### Day 3 — 本地环境拉起

- [ ] 按 `docs/ops/deploy/dev-env/README-property-local-test.md` 确认本机 MySQL `3307`、Redis、PHP 8080/8081/8082
- [ ] 浏览器打开本机前台 / 后台能进（或记录阻塞点）
- [ ] `curl http://127.0.0.1:8080/open-api/property/v1/health`（若物业模块已在本地）
- [ ] **产出**：本机端口与进程对照表（写在本文件末尾「个人笔记」）

### Day 4 — 双站与发布纪律

- [ ] 再读 `DEPLOY-NOTES-FROM-AUDIT.md`：default/wfwx vs default2/wfwx2
- [ ] 读 `docs/ops/deploy/README.md` + `changes/_TEMPLATE.md`
- [ ] 浏览一份真实清单：`changes/property-integration.md`
- [ ] **产出**：用模板空白起草一份虚构小改动清单（练手，不必真发）

### Day 5 — 运维画像（只读）

- [ ] 读 `docs/ops/商城平台生产运维方案 V1.0.md` 第 1～3、12 章
- [ ] 知道：备份 / 证书 / 安全组原则；监控独立目录不进业务站
- [ ] （可选）扫一眼 `docs/ops/monitor/README.md`
- [ ] **产出**：P0 故障你会先查哪三样（站点、日志路径、配置）

### Day 6～7 — 复习与补洞

- [ ] 复述给自己听：三入口、双站、本地端口、改动清单用途
- [ ] 把 W1 未勾项补完
- [ ] **周末标准**：新人问「代码往哪拷、库连哪个」你能 2 分钟说清

---

## 第 2 周 · 会员 / 登录 / 积分

### Day 8 — 会员模型

- [ ] 读 `docs/technical-audit/02-member-system-audit.md`
- [ ] 对照表：`account_user_base` / `account_user_info` / `account_user_bind_connect`（库或 `wfwx.sql`）
- [ ] 确认：主键 `user_id`；`user_account` 唯一；资料手机号**不**保证唯一
- [ ] **产出**：会员相关表关系三行说明

### Day 9 — 登录主链

- [ ] 读审计中登录相关结论；打开 `account/models/LoginModel.php`（login/register）
- [ ] 打开 `account/controllers/Connect/WeixinCtl.php`，定位 `wxXcxMobileLoginOrRegister`
- [ ] 打开 `uniapp/pages/index/login.vue`（或同类登录页），看调哪个接口
- [ ] **产出**：从「点登录」到「拿到 user_id」的调用链（ctl → model）

### Day 10 — 会话与鉴权

- [ ] 搞清前端如何带身份：`perm_id` / `perm_key` 或 cookie（见 `uniapp/public/http.js`）
- [ ] 后台：`shop_admin` 里任意需登录 JSON，看未登录返回
- [ ] **产出**：小程序请求头/参数里身份字段名称列表

### Day 11 — 积分账本

- [ ] 读 `docs/technical-audit/03-points-system-audit.md`
- [ ] 定位：`User_ResourceModel::points()` → `PointsHistoryModel::addPoints`
- [ ] 表：`pay_user_resource.user_points`、`shop_user_points_history`
- [ ] 看 `PointsTypeModel` 类型枚举（注册/消费/同步等）
- [ ] **产出**：一句话「余额存哪、流水何时写、有无行锁/幂等」

### Day 12 — 购物积分路径

- [ ] 在 `Order_BaseModel` 中找支付成功写 `order_points_add`、确认收货发放的位置（审计有行号线索）
- [ ] 区分：**购物积分** vs **物业缴费积分**（后者在 `shop/modules/property`）
- [ ] **产出**：两种积分入口对照表（触发条件 / 类型 / 是否可重入）

### Day 13～14 — 动手验证

- [ ] 本机或测试数据：查一个 `user_id` 的余额 + 最近 5 条流水
- [ ] （可选）走一遍手机号登录后看 `user_id` 是否稳定
- [ ] **周末标准**：能不看文档口述积分落账函数名与两张核心表

---

## 第 3 周 · 订单支付与后台

### Day 15 — 下单主链

- [ ] 读 `docs/technical-audit/05-order-payment-audit.md` 前半（订单）
- [ ] 跟一条：加购/下单相关 ctl（从 Network 或 `shop/controllers` 搜 Order）
- [ ] **产出**：订单主状态你关心的 3～5 个字段名

### Day 16 — 支付与回调

- [ ] 读审计支付/回调部分
- [ ] 打开 `account/modules/pay/models/Consume/DepositModel.php`（`processDeposit`）
- [ ] 理解：回调幂等靠什么状态位
- [ ] **产出**：「重复回调会怎样」的答案（自己写 5 行）

### Day 17 — 微信与渠道（边界）

- [ ] 读 `docs/technical-audit/04-wechat-channel-audit.md`
- [ ] 区分：公众号/小程序配置键、`shop_external_channel`、分销 invite scene
- [ ] 扫一眼 `shop_admin/controllers/Base/OuterCtl.php`（渠道 CRUD）
- [ ] **产出**：渠道码（物业）vs 分销码 差异三句话

### Day 18 — 后台权限

- [ ] 读 `docs/technical-audit/07-admin-permission-audit.md`
- [ ] 打开 `AdminController` 权限检查；随便点开后台一个菜单看 `rights_id`
- [ ] **产出**：新后台页要挂菜单时要动哪张表/哪个 SQL 习惯（对照物业 `004_admin_menu.sql`）

### Day 19 — 第三方供应链（只识图）

- [ ] 读 `06-api-integration-audit.md` 或 overview 中 BenLai/WY/JD 段落
- [ ] 明确：这些是**商品/订单同步**，不是会员积分权威账本
- [ ] **产出**：一张「外部系统 → 同步什么」四格表

### Day 20～21 — 串起来

- [ ] 端到端口述：浏览商品 → 下单 → 支付回调 →（可选）收货发积分
- [ ] 补读 `08-gap-analysis.md`、`09-data-model-inventory.md` 挑与你工作相关的表
- [ ] **周末标准**：能讲清资金链路与积分链路哪里相交、哪里独立

---

## 第 4 周 · 物业集成 + 发布 + 运维

### Day 22 — 物业方案与契约

- [ ] 读 `docs/商城平台 × 物业系统业务逻辑落地与开发实施方案 V2.0.md` 目录 + 会员关联 + 缴费发奖章节
- [ ] 浏览 Open API 路径：`shop/open-api/property/v1/index.php`
- [ ] 浏览 `shop/modules/property/services/` 文件名与职责
- [ ] **产出**：API-01～05（或现网实际 path）与 Service 类对照表

### Day 23 — 会员关联与号码假设

- [ ] 精读 `PropertyMemberService.php`：LINKED / PENDING / CONFLICT 条件
- [ ] 精读 `PropertyLoginHook` + WeixinCtl 中调用点
- [ ] 复习约定：默认信任商城手机号归属；已 LINKED 不静默转绑
- [ ] **产出**：关联状态机草图（含登录补绑）

### Day 24 — 缴费发奖与幂等

- [ ] 精读 `PropertyPaymentEventService.php`（event_id、订单防重、points 字段拒绝）
- [ ] 本地跑：`docs/ops/property-simulator` → `python run_suite.py --only EX00,T01,T06,T10`
- [ ] **产出**：把 FAIL（若有）记下来；全绿则贴 PASS 摘要

### Day 25 — 后台物业六页

- [ ] 按 `docs/ops/property-simulator/ADMIN-TEST.md` 打开：API密钥/映射/规则/会员/事件/渠道码
- [ ] 知道导出、待核验筛选、渠道码生成依赖微信配置
- [ ] **产出**：运营同学问「积分怎么配」你的三步回答

### Day 26 — 部署方案走读（可不上线）

- [ ] 通读 `docs/ops/deploy/plans/property-integration-full-deploy.md` §0～§5、§9～§11
- [ ] 明确波次 A/B/C/M；生产禁种子与模拟器
- [ ] **产出**：用 §11 模板填一份「假想波次 A」发布记录（练手）

### Day 27 — 小程序与渠道 scene

- [ ] 读 `uniapp/common/propertyChannel.js`；看 `App.vue` / `pages/index/index.vue` 调用
- [ ] 知道：不改 `http.js` 则打正式域名；真机 scene 需体验版
- [ ] **产出**：scene=`c_xxx` 从扫码到 `storage channel_code` 的步骤

### Day 28～30 — 交接验收

- [ ] 对照下方「接手合格线」自测，缺什么补什么
- [ ] 读生产运维方案第 12 章交接核对清单，能勾的勾、不能勾的标责任人
- [ ] （可选）监控：按 `docs/ops/monitor/README.md` 只做本机看板认知
- [ ] **产出**：交给负责人的一页纸——你会什么、待开通权限、风险清单

---

## 接手合格线（30 天末）

能独立完成下列事项则视为「可值班接手」：

1. [ ] 指出任意常见功能的 `ctl → model → 表`
2. [ ] 说明积分两种来源（购物 vs 物业）及落账入口
3. [ ] 说明支付回调如何防重复
4. [ ] 正确选择目标站/库；写出改动清单；说出禁止覆盖项
5. [ ] 物业：health、未关联拒绝、同 event_id 幂等、冲突不静默合并
6. [ ] 出问题知道日志大概在 `*/data/logs`；P0 先保支付/登录
7. [ ] 回滚：文件备份路径 + 规则关闭/client 停用止血

---

## 深入某一模块时的五问（永久套路）

每挖一个模块必答：

1. **入口**：哪个 ctl/met 或 OpenAPI？  
2. **鉴权**：cookie / perm_key / HMAC / rights？  
3. **写库**：哪些表？唯一键/幂等？  
4. **副作用**：积分、短信、微信、第三方、定时任务？  
5. **失败态**：错误码、能否重试、后台能否看见？

---

## 文档速查

| 需求 | 文档 |
|------|------|
| 总结构 | `docs/technical-audit/01-project-overview.md` |
| 会员 | `02-member-system-audit.md` |
| 积分 | `03-points-system-audit.md` |
| 微信渠道 | `04-wechat-channel-audit.md` |
| 订单支付 | `05-order-payment-audit.md` |
| 对外集成 | `06-api-integration-audit.md` |
| 后台权限 | `07-admin-permission-audit.md` |
| 表清单 | `09-data-model-inventory.md` |
| 双站部署注意 | `docs/ops/deploy/DEPLOY-NOTES-FROM-AUDIT.md` |
| 环境隔离 | `docs/ops/deploy/ENV-ISOLATION.md` |
| 改动清单模板 | `docs/ops/deploy/changes/_TEMPLATE.md` |
| 物业完整发布 | `docs/ops/deploy/plans/property-integration-full-deploy.md` |
| 本地自测 | `docs/ops/deploy/dev-env/README-property-local-test.md` |
| 生产运维 | `docs/ops/商城平台生产运维方案 V1.0.md` |

---

## 个人笔记（自行追加）

```text
本机端口：
卡点：
待开通权限：
风险/待确认：
```
