# 改动清单：物业会员按需绑定（商城→物业 bind）

| 项 | 内容 |
|----|------|
| 功能 | 停用全量 `members/sync` 主路径；用户从物业跳转/渠道码进入后，商城调用物业 bind，本地 `LINKED`；缴费仍用现有 Open API |
| 方案定稿 | `docs/ops/deploy/plans/property-member-bind-redirect.md` |
| 契约 | 商城会员绑定接口对外文档 V1.1 |
| 目标站点 | 测试站 `mall-dev` 优先；生产另评估（default / default2 按清单增量） |
| 日期 | 2026-10-30 基线；**2026-11-03 入口 A 静默登录已实现**；**2026-11-04 出站指向物业联调隧道** |

## 决议摘要

1. `property_member_id` = bind 返回 `custId`（字符串）  
2. **入口 A**：物业小程序跳转（渠道 + 手机号 [+commId] [+timestamp/sign]）→ **静默登录/注册 → 立刻 bind**（空密码；不复用 `syncThirdPoints`）  
3. **入口 B**：渠道码（仅渠道）→ **登录后 bind**，本修订不改扫码路径  
4. 出站 Mock / 真实 `bind_outbound.json`；一人多小区允许多条 `LINKED`  
5. bind 失败（非业主）：**保留普通商城会话**，不 LINKED、不删号  

## 改动文件表

### 2026-10-30 基线

| 路径（相对站点根） | 操作 | 标记 | 说明 |
|--------------------|------|------|------|
| `shop/modules/property/services/PropertyBindOutboundClient.php` | 新增 | NEW | BOSS 签名出站客户端 |
| `shop/modules/property/services/PropertyBindService.php` | 新增 | NEW | 绑定编排 + 落库 + 渠道/租户解析 |
| `shop/modules/property/config/bind_outbound.example.json` | 新增 | NEW | 出站配置样例（可发布） |
| `shop/modules/property/config/bind_outbound.json` | 新增 | NEW / 勿提交密钥 | 本机 Mock 默认；生产单独配置 |
| `shop/modules/property/config/.gitignore` | 新增 | DO_NOT_DEPLOY | 忽略本地 `bind_outbound.json` |
| `shop/controllers/Property/BindCtl.php` | 新增 | NEW | `bindAfterEntry` / `bindWithCommId`（需登录） |
| `shop/modules/property/services/PropertyMemberService.php` | 修改 | TOUCH_EXISTING | 放宽一人多小区 CONFLICT |
| `shop_admin/controllers/Property/ManageCtl.php` | 修改 | TOUCH_EXISTING | 人工核验冲突规则同上 |
| `uniapp/common/propertyChannel.js` | 修改 | TOUCH_EXISTING | 跳转参数、绑定辅助方法 |
| `uniapp/pages/index/login.vue` | 修改 | TOUCH_EXISTING | 登录成功后触发绑定 / 40403 选小区 |
| `uniapp/App.vue` | 修改 | TOUCH_EXISTING | 已登录再次进入时尝试绑定 |

### 2026-11-03 入口 A 静默登录

| 路径（相对站点根） | 操作 | 标记 | 说明 |
|--------------------|------|------|------|
| `shop/modules/property/services/PropertySilentLoginService.php` | 新增 | NEW | 空密码静默开户/登录；可选跳转验签；**无积分同步** |
| `shop/controllers/Property/EntryCtl.php` | 新增 | NEW | `silentJump`：先登录再 bind；非业主仍返回 user 会话 |
| `shop/modules/property/config/bind_outbound.example.json` | 修改 | NEW | 增加 `silent_jump_*` 配置项 |
| `shop/modules/property/config/bind_outbound.json` | 修改 | 勿覆盖生产密钥 | 本机同步 `silent_jump_*`（require_sign=false） |
| `uniapp/common/propertyChannel.js` | 修改 | TOUCH_EXISTING | `tryPropertySilentJump` / `bootstrapPropertyEntry`；与入口 B 分流 |
| `uniapp/App.vue` | 修改 | TOUCH_EXISTING | 启动时 bootstrap（有 mobile 静默；否则已登录 bind） |
| `uniapp/pages/index/index.vue` | 修改 | TOUCH_EXISTING | 首页同样触发入口 A；避开安全猫五参包 |
| `uniapp/pages/index/login.vue` | 修改 | TOUCH_EXISTING | 复用 `handlePropertyBindResult`（入口 B） |
| `docs/ops/deploy/plans/property-member-bind-redirect.md` | 修订 | DO_NOT_DEPLOY | 方案与变更记录 |
| `docs/ops/deploy/changes/property-member-bind.md` | 修订 | DO_NOT_DEPLOY | 本清单 |

## 不上线

- `docs/**`、联调 Mock、探测脚本  
- 全量 `members/sync` 代码保留兼容，产品停用全量推送  
- **禁止**发布时覆盖 `*config*.ini.php` / `shop/data` 等  

## 部署注意

1. 增量拷贝上表 NEW/TOUCH；**站点：以需求勾选 default / default2 / 测试站**，勿混库。  
2. 目标机放置/合并 `bind_outbound.json`（从 example 复制）；生产建议 `silent_jump_require_sign=true`，密钥用渠道 `channel_secret` 或 `silent_jump_sign_secret`。  
3. 小程序发版必含：`propertyChannel.js`、`App.vue`、`pages/index/index.vue`、`login.vue`。  
4. 渠道须有 `shop_property_api_client` ACTIVE，否则判定非物业渠道。  
5. 物业跳转方：入口 A 至少带 `mobile` + `channel_id|channel_code`；开启强制验签后还须 `timestamp`+`sign`。  

## 冒烟

### 基线

- [x] Mock `demo_client.py` **14/14 PASS**（2026-10-30，本机 8989）  
- [x] `docs/ops/property-simulator/_bind_outbound_smoke.py` PASS  
- [x] `_bind_php_client_smoke.php`（PropertyBindOutboundClient → Mock）PASS  
- [ ] `Property_Bind&met=bindAfterEntry`（已登录 + channel_code）→ SUCCESS 或 NEED_COMMUNITY  
- [ ] 后台会员关联可见 `property_member_id=custId`、`conflict_note=bind_outbound`  
- [ ] 同用户第二小区再绑 → 第二条 LINKED（不 CONFLICT）  

### 出站联调档（2026-11-04）

| 路径 | 操作 | 说明 |
|------|------|------|
| `shop/modules/property/config/bind_outbound.json` | 修改 | **运行时唯一生效**；`profiles[property_tenant_id]` 含 `base_url`/`bind_path`/`secret_key`（BOSS 签名密钥） |
| `shop/modules/property/config/bind_outbound.e2e.json` | 新增/同步 | 联调档**备份**，代码不加载 |
| `shop/modules/property/config/bind_outbound.example.json` | 修改 | 多物业 `profiles` 样例 |
| `shop/modules/property/services/PropertyBindOutboundClient.php` | 修改 | `forTenant` / `resolveConfig`：按租户合并 profile |
| `shop/modules/property/services/PropertyBindService.php` | 修改 | 出站按渠道解析出的 `property_tenant_id` 取 client |
| `docs/商城会员绑定接口-联调Mock程序/demo_client_e2e.py` | 新增 | 按对方用例冒烟 |

- [x] `demo_client_e2e.py`：1001/13800000001→9001、幂等、坏签名 PASS（9002/1002 与对方说明有偏差，已反馈）  
- [x] `_bind_php_e2e_cfg_smoke.php`：`default_profile=tenant_001` → 隧道 bind PASS  
- [x] 本机 Mock `--peer-e2e` + `PropertyBindService`：渠道1001/`tenant_001`/小区1001/业主13800000001→9001、9002、1002→40001、落库 LINKED **5/5 PASS**；`demo_client_e2e.py --local-mock` **5/5 PASS**  
- [x] **mall-dev**：增量部署 Bind/Entry + `bind_outbound.json`；反向隧道 `154:8989→本机 Mock`；`silentJump`→custId **9001 SUCCESS**；模拟器缴费 `9001/1001` **GRANTED 300**；`run_suite EX00,T01,T05` PASS  
- [ ] **2026-11-05**：`tenant_001` 改指向 `https://tssf.hbzhsq.cn/gateway/boss-enterprise-interface/gateway/mall/member/bind`；当前 `e2e-sign-secret` 返回 **40100 签名认证失败**，待对方确认正式联调 BOSS 密钥后再测  


### 本机联调档（对方真实数据，mall-dev）

| 项 | 值 |
|----|-----|
| 物业租户 | `541477594512961536`（`property_dev_client` / `admin_ui_49392` 已改；渠道 `10001`） |
| 小区 | `566763709304881152` → mall_community `1`（ch1/1001 均 MAPPED） |
| 业主 | `15233115568`→custId `983526026253103104`（user 10715）；`13800000001`→`1278146192310489088`（user 10709） |
| 出站 | `bind_outbound.json` default_profile=`541477594512961536` → tssf + `e2e-sign-secret`（mall-dev 已同步） |
| 冒烟 | `_smoke_real_pay.py`：对方地包 `PAY-2118368993986220033` → **GRANTED 6240** |

> 旧 e2e 假数据 `tenant_001` / 小区 `1001` / custId `9001` 仅作历史兼容；新联调以真实 ID 为准。

### 多物业出站配置约定

- 生效文件：`bind_outbound.json`（从 example 复制）；`*.e2e.json` 仅人工备份。
- 通道加密密钥：每个 profile 的 `secret_key` = 对方发放的 **BOSS-TOKEN** HMAC 密钥（≠ 入站 Open API `secret`）。
- 多物业：`profiles` 的 key = `shop_property_api_client.property_tenant_id`；缺省走 `default_profile`；无 profiles 时仍可用顶层扁平字段（单物业）。

### 入口 A（2026-11-03）

- [ ] `Property_Entry&met=silentJump`（物业渠道 + mobile，联调/Mock bind）→ `status=200` 且返回 `user.key` + `bind`  
- [ ] 新手机号：`created=true`，`user_password` 为空，可会话访问商城  
- [ ] Mock 返回非业主错误：仍有 `user` 会话，`bind.status=FAILED`，不删号  
- [ ] `40403`：前端选小区后 `bindWithCommId` → LINKED  
- [ ] 入口 B：仅 `scene=c_xxx` 无 mobile → **不**调 `silentJump`；登录后仍走 `bindAfterEntry`  
- [ ] 安全猫五参 URL：仍走 `thirdMobileLoginOrRegister`，不并行 silentJump  

## 回滚

- 入口 A：下线/移走 `EntryCtl` + `PropertySilentLoginService`；恢复 `propertyChannel.js` / `App.vue` / `index.vue` 至仅「登录后 bind」。  
- 全量：移走 `BindCtl` + Bind 服务；停用 `bind_outbound.json` 的 `enabled`。  

## 变更记录

| 日期 | 说明 |
|------|------|
| 2026-10-30 | 基线：出站 bind、BindCtl、多小区 LINKED、小程序登录后绑定 |
| 2026-11-03 | 方案修订：入口 A 静默登录再 bind |
| 2026-11-03 | **实现**：`PropertySilentLoginService` + `Property_Entry.silentJump` + uniapp bootstrap；清单与方案同步 |
| 2026-11-06 | **真实租户对齐**：client/映射/会员/`bind_outbound`/`config.local` → `541477594512961536` + 小区 `566763709304881152`；对方缴费地包冒烟 GRANTED |
| 2026-11-08 | **跳转强制验签**：渠道 `10001` `channel_secret=wy10001xzy`；`silent_jump_require_sign=true`；mall-dev `bind_outbound.json` 已同步 |
| 2026-11-16 | **模拟器看板**：新增「跳转 / 绑定」标签；`scenarios_bind_jump.py`（JUMP01–05 / BIND01–03）；`run_suite.py --bind-jump`（DO_NOT_DEPLOY） |
