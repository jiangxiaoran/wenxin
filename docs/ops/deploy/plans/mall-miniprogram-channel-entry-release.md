# 商城小程序 · 通用渠道入口发版方案（一次发版、多渠道复用）

| 项 | 内容 |
|----|------|
| 版本 | V1.0 |
| 日期 | 2026-11-09 |
| 目标 | 发一版商城小程序「通用渠道入口」；后续新渠道**只配后台/服务端，不再发小程序** |
| 配套 | 《物业小程序跳转商城小程序-对接协议》、`property-production-golive-20261109.md`、`property-member-bind.md` |
| 原则 | 小程序只读参并调统一接口；业务差异全部在服务端按 `channel_code` 配置 |

---

## 0. 结论与边界

### 0.1 为什么必须发版

线上正式小程序目前只认安全猫 **五参**（含 `points`）才调 `thirdMobileLoginOrRegister`。  
物业/后续渠道跳转（`channel + mobile`，**无 points**）不会进新逻辑。  
因此要发含 `propertyChannel.js` 的商城小程序；同时生产 PHP 必须已部署 `Property_Entry` / Bind（否则小程序调接口 404）。

### 0.2 发版后不再为每家渠道发版

只要新渠道遵守本文 **§3 统一跳转协议**，商城小程序**零改动**。  
仅当协议形态变更（新参数体系、新落地 path、微信能力大改）才再发版。

### 0.3 两波发布（顺序强制）

| 波次 | 内容 | 可否并行 |
|------|------|----------|
| **S 服务端** | 生产增量部署 Property（Entry/Bind/OpenAPI/配置） | 必须 **先于或同时** 小程序体验版指向该环境 |
| **M 小程序** | 体验版 → 双方真机联调 → 提审 → 正式版 | 体验版可先于提审；正式版须服务端已冒烟通过 |

> 仅发小程序、生产无 `Property_Entry` → 跳转后接口 404，等于白发。

---

## 1. 角色与 AppId / 路径

### 1.1 商城小程序（本次发版对象）

| 项 | 值 | 说明 |
|----|-----|------|
| 名称（工程） | 文心科技（以微信公众平台显示名为准） | `uniapp/manifest.json` |
| **AppId** | `wx334b909f5300c622` | 必须与公众平台、后台 `wechat_xcx_app_id` 一致 |
| **落地 path** | `pages/index/index` | 物业 `navigateToMiniProgram` 的 path；**不是** `pages/home/home` |
| 源码目录 | 仓库 `uniapp/` | **不是** `H:\wenxin\default`（那是 PHP 站） |
| 发版必含文件 | 见 §2.1 | |

### 1.2 物业小程序（对方，示例：橙意邻里）

| 项 | 说明 |
|----|------|
| 名称示例 | 橙意邻里（以对方公众平台为准） |
| 对方体验版 | 对方可提供「橙意邻里体验版」二维码，例如 path=`pages/home/home`，并注明有效期（如 **11 月 15 日前**） |
| 职责 | 在自家小程序内发起 `wx.navigateToMiniProgram`，`appId`=商城 AppId，`path`=`pages/index/index?...参数`，联调期 `envVersion: 'trial'` |
| 白名单 | 双方小程序后台互相把对方 AppId 加入「跳转小程序」 |

> **说明**：橙意邻里体验码是**物业侧**给测试人员扫的入口；商城侧还需单独上传**商城体验版**，并生成商城体验码（或由物业直接跳转到商城体验版）。两套体验版都要齐，真机跳转才通。

### 1.3 环境与域名

| 环境 | 商城 API / H5 域名 | 小程序 envVersion | 说明 |
|------|-------------------|-------------------|------|
| 联调测试站 | `http://154.9.226.169:8088`（mall-dev） | `develop` / `trial`（若体验包指测站需改请求域名，见 §5） | 仅联调；正式包勿写死测站 IP |
| 生产 | `https://www.wenxinkj.top` 或 `https://shop.wenxinkj.top`（以现网小程序实际请求域名为准） | `trial` → `release` | 发版前核对 `uniapp` 请求基址 |

**体验版 API 指向建议（二选一，发版前书面确认）：**

- **方案 T1（推荐联调）**：体验版暂时指向 mall-dev（合法域名需在微信后台配置；内网 IP 常无法配业务域名 → 多用正式域名的「测试渠道」或 hosts/专测域）。  
- **方案 T2（推荐上线前）**：体验版与正式版均指向**生产域名**，但生产先部署 Property，用测试渠道码 / 测试手机号冒烟。

若测站 IP 无法加入微信 request 合法域名，则 **必须用 T2**，或为测站配置可备案的 HTTPS 测试域名。

---

## 2. 发版物与操作逻辑

### 2.1 小程序必发文件

| 路径 | 作用 |
|------|------|
| `uniapp/common/propertyChannel.js` | 读启动参数、入口 A/B、调 silentJump / bind |
| `uniapp/App.vue` | `onLaunch` 捕获参数并 bootstrap |
| `uniapp/pages/index/index.vue` | 首页再次 bootstrap；**有 points → 安全猫旧链路**；无 points → 渠道静默 |
| `uniapp/pages/index/login.vue` | 入口 B：登录后 bind |

### 2.2 运行时逻辑（发版后行为）

```text
物业/第三方小程序
  → navigateToMiniProgram(商城 AppId, path=pages/index/index?参数, envVersion)
商城小程序启动
  → captureChannelFromOptions（读参，写入本地 property_entry）
  → 判断：
       A. 有 mobile + channel_* 且【无】完整安全猫五参
            → POST Property_Entry&met=silentJump
            → 服务端：验签 → 静默登录/注册 → 出站 bind → 返回 user + bind
            → 小程序 $login(user)，进店
       B. 仅 channel（扫码 scene=c_xxx），无 mobile
            → 用户自行登录后 POST Property_Bind&met=bindAfterEntry
       C. channel + mobile + points + sign + timestamp（五参齐全）
            → 仍走 account.php Login/thirdMobileLoginOrRegister（安全猫，不动）
服务端按 channel_code 读配置
  → 验签密钥、是否物业 bind、租户、积分规则（Open API 缴费另走）
```

**小程序不包含**：各渠道密钥、bind URL、积分比例——全部服务端配置。

### 2.3 服务端波次 S（生产，与小程序配套）

按 `property-production-golive-20261109.md` 增量热更，至少包含：

- `shop/controllers/Property/EntryCtl.php`、`BindCtl.php`
- `shop/modules/property/services/*`（Silent/Bind/Outbound 等）
- `shop/open-api/property/v1/`（缴费）
- 生产现场 `bind_outbound.json`（**禁止**照搬 mall-dev 联调密钥长期使用，除非书面临时授权）
- SQL：`001` / `004` / `007` / `008`（按 Runbook；禁止 `002～006`）
- 后台：渠道 `channel_code`、跳转 `channel_secret`、API client、小区映射、积分规则

冒烟：`silentJump` 非 404；测试号可 LINKED；安全猫五参回归通过。

---

## 3. 统一跳转协议（参数 · 账号 · 签名）

### 3.1 Query 参数（商城落地）

| 参数 | 必填 | 说明 |
|------|------|------|
| `mobile` | 入口 A **是** | 11 位手机号 |
| `channel_code` 或 `channel_id` | **二选一** | 商城后台渠道；联调示例 `10001` / `1001` |
| `comm_id`（或 `commId`） | 强烈建议 | **完整**物业小区 ID；截断会导致 40402 |
| `timestamp` | 强制验签时必填 | Unix **秒** |
| `sign` | 强制验签时必填 | 小写 MD5，见 §3.2 |
| `points` | **禁止**（渠道通用入口） | 带齐五参会进安全猫旧链路 |

### 3.2 跳转签名（与 bind BOSS 密钥不是同一套）

1. 参与字段（有值才参与）：`channel_code`、`channel_id`、`comm_id`、`mobile`、`timestamp`  
2. 去掉空值；**不含** `sign`  
3. 参数名 ASCII 升序拼接：`k1=v1&k2=v2&...`  
4. 串尾直接拼 `secret`（渠道 `channel_secret`）  
5. `sign = md5(串).toLowerCase()`  
6. 时间窗默认 ±600 秒  

联调示例密钥（**仅 mall-dev**）：`wy10001xzy`（渠道 `10001`）。  
生产密钥：后台单独配置，禁止长期沿用联调密钥。

### 3.3 物业侧跳转示例代码

```javascript
wx.navigateToMiniProgram({
  appId: 'wx334b909f5300c622',
  path: 'pages/index/index?' + [
    'channel_code=' + encodeURIComponent('10001'),
    'mobile=' + encodeURIComponent('15033116635'),
    'comm_id=' + encodeURIComponent('566763709304881152'), // 必须完整
    'timestamp=' + encodeURIComponent(String(Math.floor(Date.now() / 1000))),
    'sign=' + encodeURIComponent(sign)
  ].join('&'),
  envVersion: 'trial', // 体验联调；正式改为 release
  success() {},
  fail(err) { console.error(err) }
})
```

### 3.4 联调 / 生产账号与配置清单（填写栏）

#### 商城侧

| 项 | 联调（mall-dev） | 生产（填写） |
|----|------------------|--------------|
| 小程序 AppId | `wx334b909f5300c622` | `wx334b909f5300c622` |
| API Base | `http://154.9.226.169:8088` | `https://________` |
| channel_code | `10001` | ________ |
| channel_id | `1001` | ________ |
| 跳转验签 secret | `wy10001xzy` | ________（新密钥） |
| property_tenant_id | `541477594512961536`（现网联调档） | ________ |
| bind 出站 URL | 见 `bind_outbound.json` | ________ |
| BOSS 签名密钥 | 联调专用 | ________（新密钥） |
| Open API client_id / secret | 联调 client | ________ |
| 管理员账号（后台） | 测站管理员 | ________ |

#### 测试用户（示例，可增删）

| 手机号 | 用途 | 期望 |
|--------|------|------|
| `15033116635` | 真实业主联调 | 完整 `comm_id` → LINKED；可收缴费推送 |
| `15233115568` | 已验证 LINKED 对照 | mall-dev 有历史成功绑定 |
| `13800000001` | Mock/联调档 | custId 视环境而定 |

#### 物业侧（对方填写）

| 项 | 值 |
|----|-----|
| 小程序名称 | 橙意邻里（或正式名）________ |
| 物业 AppId | ________ |
| 体验版二维码 | 见附件 / 企业微信；path 示例 `pages/home/home`；**有效期至 ____年__月__日**（示例：2026-11-15 前） |
| 体验版成员微信号 | ________（需加入对方体验成员） |
| 跳转使用的商城 envVersion | 联调 `trial` / 正式 `release` |

---

## 4. 体验版小程序（快速联调，对齐「橙意邻里体验版」玩法）

对方那种「扫二维码 → 橙意邻里**体验版** → path=`pages/home/home` → 注明有效期」是微信标准能力。商城侧同样做一份即可。

### 4.1 商城体验版制作步骤

1. HBuilderX / 微信开发者工具打开 `uniapp` 工程，确认 AppId=`wx334b909f5300c622`  
2. 确认请求域名指向约定环境（§1.3 T1/T2）  
3. 上传代码：填写版本号（建议 `channel-entry-YYYYMMDD`）与备注「通用渠道入口 silentJump」  
4. 登录 [微信公众平台](https://mp.weixin.qq.com) → 管理 → 版本管理 → **体验版**选该上传版本  
5. **成员管理 → 体验成员**：加入商城测试同学 + 物业联调同学的微信号  
6. 生成 **体验版二维码**（可发给对方，效期以微信平台规则为准；建议封面注明「商城体验版，请于 ____ 前扫码」）  
7. 体验版首页 path 为商城自己的 `pages/index/index`（不是物业的 `pages/home/home`）

### 4.2 推荐联调组合（与橙意邻里体验版配合）

```text
测试同学微信（双方体验成员）
  ① 扫「橙意邻里体验版」码 → 进入物业 pages/home/home（对方保证 11/15 前有效）
  ② 在物业内点击「进商城 / 积分商城」
       → navigateToMiniProgram(
            appId: 商城,
            path: pages/index/index?channel_code&mobile&comm_id&timestamp&sign,
            envVersion: 'trial'
          )
  ③ 打开的是「商城体验版」（须已上传且对方微信号在商城体验成员内）
  ④ 商城自动 silentJump → 进店；后台查 LINKED
```

| 二维码 | 谁生成 | path | 有效期 |
|--------|--------|------|--------|
| 橙意邻里体验版 | 物业 | `pages/home/home` | 对方声明（例：2026-11-15 前） |
| 商城体验版 | 商城 | 扫码进小程序默认首页 / 或开发者工具预览码 | 建议与联调窗口对齐，封面写截止日期 |

> 若物业跳转时 `envVersion:'trial'` 但商城未设体验版或成员未加，会失败或进错版本。  
> 正式验收改为 `envVersion:'release'`，并走提审发布后的正式版。

### 4.3 无物业真机时的商城单侧体验

开发者工具 / 体验版启动参数（编译模式）：

```text
channel_code=10001&mobile=15033116635&comm_id=566763709304881152&timestamp=...&sign=...
```

或用 HTTP 等价自测（不经过小程序 UI）：

```http
GET {API}/index.php?ctl=Property_Entry&met=silentJump&typ=json
  &channel_code=10001&mobile=...&comm_id=...&timestamp=...&sign=...
```

对账脚本（测站库）：

```bat
cd docs\ops\property-simulator
python query_user_flow.py 15033116635
```

---

## 5. 详细操作步骤（执行清单）

### 阶段 A · 服务端就绪（生产）

1. [ ] 确认目标站：`default`（wfwx）和/或 `default2`（wfwx2），**禁止混库**  
2. [ ] 按 Runbook 备份变更文件 + MySQL  
3. [ ] 增量部署 Property 代码与 SQL  
4. [ ] 配置生产 `bind_outbound.json`、渠道 secret、API client  
5. [ ] 冒烟：`Property_Entry` 非 404；测试号 silentJump；Open API health  
6. [ ] 安全猫五参回归（抽 1 个旧渠道号）

### 阶段 B · 商城体验版

1. [ ] 合并发版文件（§2.1），打出微信小程序包  
2. [ ] 上传 → 设为体验版 → 加体验成员  
3. [ ] 生成商城体验二维码，注明有效期，发给内部 + 物业  
4. [ ] 微信后台：request 合法域名、双方跳转 AppId 白名单  
5. [ ] 单侧：体验版带参启动，确认登录且（业主）LINKED  
6. [ ] 双侧：橙意邻里体验版 → 跳商城体验版 → 对账 `query_user_flow` / 后台会员映射  

### 阶段 C · 提审与正式发布

1. [ ] 体验版用例全部通过（§6）  
2. [ ] 上传正式候选版 → 提交审核（说明：第三方渠道静默登录与业主绑定；附测试号）  
3. [ ] 审核通过后低峰点「发布」  
4. [ ] 物业将 `envVersion` 改为 `release`  
5. [ ] 正式版冒烟 + 缴费推送一笔（可选）  
6. [ ] 冻结对外《第三方渠道跳转接入》参数表（即本文 §3），后续新渠道只走后台配置  

### 阶段 D · 回滚

| 层 | 动作 |
|----|------|
| 小程序 | 公众平台回退上一版本 |
| 服务端 | 按 Runbook 回滚 PHP / 配置 |
| 数据 | 已 LINKED 映射不自动删；异常个案人工处理 |

---

## 6. 验收用例（体验版 / 正式版通用）

| 编号 | 步骤 | 期望 |
|------|------|------|
| M01 | 物业体验版跳商城体验版，完整参数 + 正确签名 | 自动登录；`bind=SUCCESS`；map=`LINKED` |
| M02 | `comm_id` 截断（缺尾部） | 可进店；bind 失败（如 40402）；**不** LINKED |
| M03 | 缺 sign / 错签（强制验签开启时） | 静默失败提示；不脏写绑定 |
| M04 | 安全猫五参（含 points） | 仍走 `thirdMobileLoginOrRegister`；不被 silentJump 抢走 |
| M05 | 仅 `scene=c_10001` 无 mobile | 不静默；登录后可 bind（入口 B） |
| M06 | LINKED 后物业推 `payments/events` | 事件 SUCCEEDED / 积分 GRANTED（测站或生产测试渠道） |
| M07 | 对账 | `python query_user_flow.py <mobile>` 四步符合预期 |

---

## 7. 后续新渠道接入（不发小程序）

1. 后台新建渠道 → 得到 `channel_code` + `channel_secret`  
2. 配置 bind 出站 profile / Open API client（按需）  
3. 配置小区映射、积分规则  
4. 将 §3 参数表 + 签名算法发给对方  
5. 对方小程序跳转 path 固定 `pages/index/index`，AppId 固定商城  
6. 体验成员互加 → 用**已发布**的商城正式版或当前体验版联调  
7. 通过后对方切 `release`  

**禁止**为单客户改商城小程序 query 字段名或落地 path。

---

## 8. 时间周期（建议）

| 阶段 | 耗时 |
|------|------|
| 服务端生产部署 + 冒烟 | 0.5～1 天 |
| 商城上传体验版 + 白名单/域名 | 0.5 天 |
| 与橙意邻里体验版双侧联调 | 1～2 天（含 comm_id/签名扯皮） |
| 提审 | 上传 0.5 天 + 微信审核 **1～3 工作日** |
| 发布与正式冒烟 | 0.5 天 |
| **顺利合计** | **约 4～7 个工作日** |
| 含一次审核驳回 | **约 6～10 个工作日** |

对齐对方「橙意邻里体验版 11 月 15 日前有效」时：建议 **11 月 12 日前完成双侧体验验收**，再提审，避免体验码过期无法复测。

---

## 9. 文档与变更追踪

| 文档 | 用途 |
|------|------|
| 本文 | 小程序发版 + 体验版联调 + 多渠道复用 |
| `物业小程序跳转商城小程序-对接协议.md` | 对外参数/签名细则 |
| `property-production-golive-20261109.md` | 生产 PHP 热更 |
| `docs/ops/deploy/changes/property-member-bind.md` | 代码改动清单 |

发版完成后在本页底部追加：

```text
## 变更记录
| 日期 | 事项 | 操作人 |
| 2026-11-__ | 体验版版本号 ____ 上传 | |
| 2026-11-__ | 正式版发布 ____ | |
```

---

## 10. 一页纸：给物业的联调说明（可直接转发）

1. 请提供：**橙意邻里（或贵司）体验版二维码**、有效期、体验成员微信号、物业小程序 AppId。  
2. 我方提供：**商城体验版二维码**、体验成员列表、AppId=`wx334b909f5300c622`。  
3. 跳转：`appId=wx334b909f5300c622`，`path=pages/index/index`，参数见 §3，`envVersion=trial`。  
4. `comm_id` 必须传**完整**小区 ID；不要带 `points`。  
5. 签名用渠道跳转密钥（我方书面下发），算法见对接协议。  
6. 成功标准：进入商城已登录；业主号后台显示已关联；随后缴费可推送积分。  
7. 正式上线后改 `envVersion=release`，无需我方再发小程序（同协议新渠道同理）。
