# 物业会员绑定改造 · 方案（跳转静默登录修订）

| 项 | 内容 |
|----|------|
| 状态 | **基线已实现**（2026-10-30）；**入口 A 静默登录已实现（本地）**（2026-11-03） |
| 契约 | `docs/商城会员绑定接口-联调Mock程序/docs/商城会员绑定接口-对外文档-V1.1.md` |
| Mock | `mock_server.py` + `demo_client.py`（按 V1.1 / BOSS 头联调） |
| 替代关系 | 主路径不再依赖物业全量 `members/sync`；缴费仍走现有 Open API |
| 改动清单 | `docs/ops/deploy/changes/property-member-bind.md` |

---

## 1. 已确认决议

| # | 决议 |
|---|------|
| 1 | 缴费 / 映射中的 **`property_member_id` = 绑定接口返回的 `custId`**（字符串化入库） |
| 2 | 两条进入商城的途径都走「绑定流程」，参数与**登录时机**不同（见 §2） |
| 3 | 现阶段商城出站调用 **按 `demo_client.py` 调 `mock_server.py`**；对方给出真实 URL/密钥后再切环境 |
| 4 | **一人多小区允许多条 `LINKED`**（同一 `mall_user_id` 可对应多个 `custId` / 小区） |
| 5 | **入口 A（物业跳转带手机号）要对齐安全猫「进来即可进店」体验**：静默登录/注册后立刻 bind，**不**再等用户手动点登录 |
| 6 | **入口 B（渠道小程序码）保持现状**：码内无手机号 → 用户自行登录后再 bind；**本修订不影响扫码路径** |
| 7 | 静默开户密码策略与安全猫第三方一致：`user_password` 置空，靠会话进店；设密走「设置/忘记密码」 |
| 8 | **禁止**整段复用 `thirdMobileLoginOrRegister` / `syncThirdPoints`；缴费积分仍仅 `LINKED` 后走 Open API 事件 |
| 9 | bind 契约需要 `mallMemberId`，顺序必须是 **先静默开户/登录 → 再 bind**，不能「先 bind 再登录」 |

---

## 2. 两条入口

落地页均为 `pages/index/index`（小程序）+ `App.vue` 解析入口参数。分流靠**参数形态**，不是按渠道名称写死 if-else；是否调物业 bind 再看渠道是否配置了物业 API 客户端。

### 2.1 入口 A：物业业主小程序跳转（体验修订）

携带：**渠道 ID/编码 + 手机号**；建议带 **`commId`**；建议增加 **`timestamp` + `sign`**（防伪造手机号，密钥与物业约定，勿复用安全猫全局盐业务语义混用）。

目标体验：用户从物业一点进来，**已有商城会话**，并尽快完成业主绑定。

流程：

```text
物业跳转(channel + mobile [+commId] [+sign])
  → 小程序落地解析并写入 property_entry
  → 商城静默：按手机号登录；不存在则注册（密码空，同 wxmobileLogin）
  → 立即调物业 bind(mallMemberId, mobile, commId?)
       · 0000     → LINKED，可收后续缴费积分推送
       · 40403    → 弹选小区 → bindWithCommId → LINKED
       · 40401/02 → 非物业可绑会员：会话可保留为普通商城用户，不 LINKED，提示未匹配业主
       · 5xxxx    → 账号可留，允许稍后重试 bind
  → 缴费仍由物业在 LINKED 之后推 Open API 事件（不在跳转时带总积分）
```

规则补充：

| 项 | 约定 |
|----|------|
| 与微信授权手机号 | 跳转已带可信 `mobile`（建议验签）时，**以跳转手机号**静默开户并调 bind；若用户稍后用另一微信手机号登录，以产品提示为准，默认不自动改绑 |
| 非业主静默号 | **保留为普通商城会员**（可逛可买）；不写 `LINKED`；不收缴费积分；不物理删除（避免误伤已有同号用户） |
| 与安全猫对齐范围 | 仅「免手动登录 + 空密码会话」；**不对齐**累计积分差额同步 |
| 会员等级/专属商品 | 若需与安全猫类似可见性，可另配渠道 `user_level_id` 并在静默登录成功后写入；与 bind 成功与否解耦（产品可选） |

### 2.2 入口 B：商城后台渠道二维码（scene=`c_{channel_code}`）（不变）

仅带：**渠道号**；**无手机号**，无法静默登录。

流程（保持 2026-10-30 实现）：

1. 解析 scene → `channel_code` → 本地记住渠道  
2. 用户自行微信/手机号登录 → 拿到 `mobile` + `mall_user_id`  
3. 渠道为物业集成渠道 → 调 bind（**可不传 `commId`**，走 V1.1 手机号反查）  
4. 单小区 → `LINKED`；**`40403`** → 前端选小区后再绑  
5. 非物业渠道 → `SKIPPED`，不调出站  

> 入口 B **不受**入口 A 静默登录修订影响。

### 2.3 与安全猫入口同页时的互斥约定

| 参数形态 | 走哪条 |
|----------|--------|
| `channel_code + mobile + points + sign + timestamp`（五参） | 安全猫旧链路 `thirdMobileLoginOrRegister`（存量，物业正式链路禁止依赖其积分语义） |
| 物业跳转：`channel_* + mobile`（无 points 差额包） | 入口 A 静默登录 + bind |
| 仅 `channel_code` / `scene=c_xxx` | 入口 B |

物业侧跳转 **不要**附带安全猫式 `points` 总积分包，避免误入旧差额同步。

---

## 3. 出站绑定接口（联调期）

| 项 | 内容 |
|----|------|
| Path | `POST /service/gateway/mall/member/bind` |
| 鉴权 | `BOSS-TOKEN` / `BOSS-TIMESTAMP`；待签串 = `timestamp + body`（与 V1.1、`demo_client.py` 一致） |
| Body | `mallMemberId` 必填；`mobile` 必填；`commId` 可选 |
| 成功 data | `commId`、`custId`、`mobile` |
| Mock | 默认 `http://127.0.0.1:8989`，`secretKey` 与 Mock 配置一致 |

真实环境：配置化 `base_url` + `secretKey`（测试/生产分离），不写死。

---

## 4. 本地落库约定

| 字段 | 来源 |
|------|------|
| `channel_id` | 入口渠道 |
| `property_tenant_id` | 渠道/API 客户端配置的租户 |
| `property_member_id` | **`custId` 转字符串** |
| `mall_user_id` | 当前登录用户（静默或手动） |
| `link_status` | 仅 bind 成功写 `LINKED` |
| 小区 | `commId` → 对照 `shop_property_community_map`；并写/更新 `shop_property_member_community` |

### 4.1 一人多小区

- 允许同一 `mall_user_id` 多条 `LINKED`（不同 `property_member_id`/`commId`）。  
- 表唯一键仍是 `(channel_id, property_tenant_id, property_member_id)`。  
- 仅在「同一 `custId` 被两个 mall_user 争用」等真冲突时 CONFLICT，**不得**因多小区阻断。

### 4.2 与旧 `members/sync` / 安全猫积分

- 主路径为 bind；全量 sync **产品上停用**。  
- 缴费：`payments/events` 仍要求已 `LINKED` 才发奖。  
- **禁止**物业入口调用 `syncThirdPoints` / 依赖跳转 `points` 总积分。

### 4.3 静默账号与密码

- 注册：`logintype` 对齐手机号授权类（如 `wxmobileLogin`），`user_password = ""`。  
- 进店：签发商城登录会话（`doLogin` / `$login`），不校验密码。  
- 用户若需账号密码登录：走设置密码 / 忘记密码 + 短信验证。  
- **禁止**随机密码入库或短信下发明文口令作为正式密码。

---

## 5. 开发切片

### 5.1 已完成（2026-10-30）

1. ~~出站客户端（签名 + 超时重试 + 配置）+ 对本机 Mock 冒烟~~  
2. ~~绑定成功写映射 / 小区关系；调整多小区 CONFLICT 规则~~  
3. ~~入口 A（旧）：参数解析 + **登录后** bind~~  
4. ~~入口 B：渠道码登录后 bind + `40403` 选小区 UI/接口~~  
5. ~~改动清单；后台会员关联列表 `conflict_note=bind_outbound`~~  

### 5.2 已完成（2026-11-03 · 入口 A）

1. ~~跳转带 `mobile`（可选 `sign`）：`Property_Entry.silentJump` + 首页/`App` `bootstrapPropertyEntry`~~  
2. ~~`PropertySilentLoginService`：空密码 `wxmobileLogin`；**不**调用 `syncThirdPoints`~~  
3. ~~bind 失败仍返回 `user` 会话；`40403` 选小区；非业主 toast 可逛~~  
4. ~~入口 B：无 `jump_mobile` 不走 silentJump；登录后 `bindAfterEntry`~~  
5. ~~改动清单与冒烟项：`docs/ops/deploy/changes/property-member-bind.md`~~  

接口：`index.php?ctl=Property_Entry&met=silentJump&typ=json`  
配置：`bind_outbound.json` → `silent_jump_require_sign` / `silent_jump_sign_secret` / `silent_jump_sign_skew_sec`（密钥优先渠道 `channel_secret`）。

---

## 6. 联调约定

- `mallMemberId` = 商城 `user_id` 字符串。  
- 入口 A：以跳转手机号（验签通过后）静默开户并 bind。  
- 入口 B：以登录手机号调 bind。  
- 验收环境顺序：本地 → 测试站 → 生产；模拟器/出站禁止指向生产库与正式域名。  

---

## 7. 变更记录

| 日期 | 说明 |
|------|------|
| 2026-10-30 | 业务确认 1～4；方案文档落盘 |
| 2026-10-30 | 按定稿实现出站 bind / BindCtl / 多小区 LINKED / 小程序入口；清单 `property-member-bind.md` |
| 2026-11-03 | 修订：入口 A 对齐「进来即进店」——先静默登录再 bind；空密码；非业主保留普通会员；入口 B 不变；禁止复用安全猫积分差额同步 |
| 2026-11-03 | **实现落地**：`PropertySilentLoginService`、`Property_EntryCtl::silentJump`、uniapp `bootstrapPropertyEntry`；清单同步 |
