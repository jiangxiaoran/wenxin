# 微信小程序上线前代码审计报告 V1.0

| 项 | 内容 |
|----|------|
| 审计日期 | 2026-11-12 |
| 审计范围 | `uniapp/`（商城微信小程序 / uni-app） |
| 审计性质 | **只读审计**；未修改业务源码、未改配置、未上传微信、未连生产写操作 |
| 工程路径 | `q:\work\wenxin\code\uniapp` |
| 对应发版意图 | 物业渠道入口（silentJump / bind）版本更新；非全新项目 |

**最终结论（摘要）：修复指定阻断项（生产 `baseUrl`）后，可进入 HBuilderX 编译与微信开发者工具测试；当前工作区配置不可直接作为正式包上传。**

详见第九部分。

---

## 第一部分：项目基本信息

### 1.1 技术栈（以仓库实际为准）

| 项 | 结论 | 依据 |
|----|------|------|
| 框架 | uni-app（HBuilderX 工程） | 存在 `manifest.json` / `pages.json` / `.hbuilderx/`；**无** CLI 常用的根级 `package.json` 与构建脚本 |
| Vue 版本 | **Vue 2** | `main.js`：`import Vue from 'vue'`、`new Vue({...App})`、`Vue.prototype` |
| 语言 | JavaScript（非 TypeScript） | 无 `tsconfig` / `.ts` 业务入口；入口为 `main.js` |
| 状态管理 | Vuex | `public/store.js` |
| npm 依赖 | 极简；可见 `package-lock.json` 仅锁定 `vue-jsonp@0.1.8` | 无完整 `package.json`；`node_modules` 主要为该依赖 |
| uni-app 精确版本号 | **无法从仓库可靠判定** | 无 `@dcloudio/uni-*` 版本声明；实际以本机 HBuilderX 编译器版本为准 |
| 目标平台（本审计重点） | 微信小程序 `mp-weixin` | `manifest.json` → `mp-weixin` |
| 应用版本字段 | `versionName` 1.6.1 / `versionCode` 211108 | `manifest.json` |

### 1.2 微信小程序 AppID

- `manifest.json` → `mp-weixin.appid` = `wx334b909f5300c622`（与发版指南一致）
- uni 应用标识：`__UNI__A50473A`
- **说明：** App 端另有其它微信 AppID（`app-plus` 支付/分享/oauth）；与小程序 `mp-weixin.appid` 不同，属历史多端配置，发小程序包时以 `mp-weixin` 为准。

### 1.3 目录结构（要点）

```text
uniapp/
  App.vue                 # 启动逻辑 + 全局样式
  main.js                 # Vue2 入口与全局方法挂载
  manifest.json / pages.json
  public/http.js          # API baseUrl、请求封装
  public/store.js         # 登录态
  common/propertyChannel.js   # 【本次新增·未入库】物业渠道入口
  pages/                  # 主包 + 业务页
  components/ / static/ / uni_modules/
  unpackage/              # 本地编译产物（现有多为 app-plus dev，未见本次 mp 正式产物）
  .hbuilderx/             # HBuilderX 工程配置（未跟踪）
```

### 1.4 构建方式

- **正确方式：** HBuilderX 打开 `uniapp/` →「运行到小程序模拟器 / 发行 → 微信小程序」→ 微信开发者工具预览 / 上传。
- **本审计未执行编译：** 避免覆盖现有产物、避免自动装依赖；且当前 `baseUrl` 指向测站，本地构建验证意义有限。
- `pages.json` 使用 `//#ifdef` 条件编译；微信端排除「发现」Tab 与部分社交页，主包页面量可控。

### 1.5 主包路由 / TabBar / 分包（摘要）

- 首页：`pages/index/index`
- TabBar（MP）：首页 / 分类 / 购物车 / 我的（发现 Tab 在 `MP-WEIXIN` 下条件排除）
- 分包：`store`、`bargain`、`distribution`、`property`（账户资产）、`note`、`vip`、`point`、`seller`、`shop`、`video` 等
- `mp-weixin.setting`：`urlCheck=true`，`es6=false`，`minified=true`，`postcss=true`

---

## 第二部分：Git 修改情况

### 2.1 仓库与分支

| 项 | 值 |
|----|----|
| 当前分支 | `main`（跟踪 `origin/main`） |
| HEAD | `3767e5b` — Merge remote GitLab main; keep project README（2026-10-21） |
| uniapp 历史 | 实质仅有 Initial import（`9040267`）；**无 release tag / 无「线上版本」对应提交可映射** |
| 远程 | `origin` → 内网 GitLab |

**重要声明：** 无法假设当前工作区或当前 HEAD 等于微信公众平台已发布的线上包。线上小程序可能由 HBuilderX 直接上传，未必有可追溯的 Git 标签。本审计仅针对**当前磁盘工作区**源码。

### 2.2 工作区与 uniapp 相关变更（相对 HEAD）

#### 已修改（tracked）

| 路径 | 性质 | 影响范围 |
|------|------|----------|
| `uniapp/public/http.js` | **环境切换** | 全局所有 API；当前指向测站 HTTP |
| `uniapp/App.vue` | 物业入口 bootstrap + 少量全局样式微调（忽略空白后约 +44/-5） | 启动链路、全页样式 |
| `uniapp/pages/index/index.vue` | 首页 `onLoad` 接入物业 silentJump；与安全猫五参互斥 | 首页启动、渠道登录 |
| `uniapp/pages/index/login.vue` | 登录成功后 `tryPropertyBindAfterLogin` | 微信手机号登录后绑定 |

#### 新增（untracked）

| 路径 | 性质 |
|------|------|
| `uniapp/common/propertyChannel.js` | 物业渠道解析 / silentJump / bind / 选小区 |
| `uniapp/.hbuilderx/` | IDE 配置（一般不随业务发布） |

#### 同仓库其它未提交改动（非小程序源码，但属同次物业上线）

- 服务端：`shop/controllers/Property/`、`shop/modules/property/`、`shop/open-api/` 等（本报告不展开 PHP 审计）
- `account/.../WxH5Model.php` 等（H5 支付回跳，非小程序包内）

### 2.3 相对「仓库内生产默认」的关键差异

| 文件 | HEAD（仓库） | 当前工作区 |
|------|--------------|------------|
| `public/http.js` `baseUrl` | `https://www.wenxinkj.top` | `http://154.9.226.169:8088`（测站） |

发版指南 `docs/ops/deploy/plans/mall-miniprogram-golive-guide-20261110.md` 已明确：体验/正式前必须改回生产 HTTPS。

### 2.4 意外修改 / 临时文件风险

| 项 | 说明 |
|----|------|
| `App.vue` 大 diff | 多为换行/空白；实质逻辑为物业 bootstrap；样式增加 `margin:0 auto`、隐藏滚动条等，对 MP 影响有限 |
| `pages/index/login_bak.vue`、`pages/find/find-备份.vue` | 备份残留；未在 `pages.json` 注册为入口，一般不进主包路由，但增加噪音 |
| 空 `catch` | `App.vue` / `index.vue` / `propertyChannel` 多处吞异常，排障困难 |
| 调试产物 | `unpackage/dist/dev` 以 app-plus 为主；未见干净 mp 发行产物 |

---

## 第三部分：生产环境配置

### 3.1 API Base URL（阻断）

当前 `uniapp/public/http.js`：

- 生产域名被注释：`https://www.wenxinkj.top`
- **生效地址：`http://154.9.226.169:8088`（mall-dev / 测站）**
- 另注释保留：`127.0.0.1:8080`、历史 UAT IP

**影响：** 若以此状态编译上传，体验版/正式版将打到测站；且 **HTTP + IP** 通常无法配置为微信「request 合法域名」（要求 HTTPS 域名）。

### 3.2 其它环境痕迹

| 位置 | 风险 |
|------|------|
| `main.js` `baseWs` | 固定 `wss://shop.xunyoutest.com:7272`（模板域名）；若 MP 使用 WebSocket 客服/聊天可能连错环境 |
| `manifest.json` H5/`app-plus` 隐私链接、UniversalLinks | `xunyoutest.com`（主要影响 App/H5，非 MP 请求域名） |
| `pages/user/shareGif.vue` | 部分分享链写死 `shop.xunyoutest.com`（H5 向） |
| `pages/index/index.vue` | 条件展示含 `xunyoutest` 静态图 URL（仅 `baseUrl` 含 xunyou 时） |

### 3.3 请求封装要点

- `perm_id` / `perm_key` 随登录用户附在 query/body（非 Authorization Header）
- `uni.request`：**未设置 timeout**；`error` 回调名在部分运行时不如 `fail` 可靠
- POST 非 200 时 toast；GET 几乎不区分 HTTP 状态
- **未发现** 前端硬编码生产库密码；会话 key 存 `uni.storage`

### 3.4 域名后台待核验（源码无法证明）

- request / uploadFile / downloadFile 合法域名是否含 `https://www.wenxinkj.top`
- 业务域名、web-view（若有）
- 跳转物业小程序 AppId 白名单（双向）

---

## 第四部分：小程序兼容性

### 4.1 条件编译

- 登录、支付、TabBar、「发现」页等对 `MP-WEIXIN` 有分支，整体符合多端项目习惯。
- `main.js` 中 `document` / `window` 均在 `#ifdef H5`，MP 侧安全。
- `vue-jsonp` 仅 H5 `Vue.use`，不进 MP 关键路径。

### 4.2 潜在兼容风险

| 等级倾向 | 说明 |
|----------|------|
| P2 | `http.js` 使用 `error` 而非 `fail` 处理网络失败，部分基础库下失败可能无回调 |
| P2 | 全局样式含 `body`、`::-webkit-scrollbar`、`::v-deep`：MP 下部分无效，一般不致编译失败 |
| P3 | `es6: false` 依赖工具转译；需用与现网一致的 HBuilderX/基础库组合验证 |
| 信息 | 主包页面较多；已用分包。需在开发者工具确认主包体积是否超限（本次未编译测体积） |

### 4.3 编译失败风险（配置面）

- `pages.json` / `manifest` **本次未改**；新增逻辑为 JS 模块 + 页面引用，**预期可编译**。
- 若发行时未把 `common/propertyChannel.js` 一并纳入工程（遗漏拷贝），则 `App.vue`/`index`/`login` import 会失败——工作区文件存在，发布清单须包含该文件。

---

## 第五部分：业务功能审计

### 5.1 模块覆盖（现有能力，非本次全改）

首页、登录/注册、分类、购物车、商品、订单、退款、积分、优惠券、用户中心、分销、商家、拼团/秒杀等活动、地址定位等均在工程中；**本次 diff 主要触及启动与登录绑定**。

### 5.2 登录

- MP：`open-type="getPhoneNumber"` → 服务端 `Connect_Weixin/wxXcxMobileLoginOrRegister`，写入 Vuex + storage。
- 本次：登录成功后调用 `afterLoginPropertyBind`（入口 B）。
- 协议勾选仅《用户协议》，未见同屏《隐私政策》强绑定（合规见第六部分）。

### 5.3 物业渠道（本次核心新增）

`common/propertyChannel.js`：

- 解析 `channel_code` / `scene=c_*` / `comm_id` / `mobile` / `sign` / `timestamp`
- 入口 A：`Property_Entry/silentJump` → 本地 `$login` → bind 结果处理（含选小区 ActionSheet）
- 入口 B：登录后 `Property_Bind/bindAfterEntry` / `bindWithCommId`
- 与安全猫五参包（`channel_code+mobile+points+sign+timestamp`）在首页互斥，避免并行
- 静默锁约 8s；`silent_done_at` 15s 内跳过重复 bind

**回归关注：**

1. `App.onLaunch` 与 `index.onLoad` **可能双触发** bootstrap（有锁，仍建议真机验证只调一次 silentJump）。
2. 依赖服务端 `Property_*` 控制器已在目标环境部署（生产 W2 文档称已就绪；测站另论）。
3. 签名校验在服务端；前端透传 `sign`，**未**在小程序内嵌跳转 secret（正确）。

### 5.4 支付（存量，重点抽查）

`components/xzw-payPopup/xzw-payPopup.vue`（MP 微信）：

1. 先请求服务端 `account.php?...&met=pay&typ=json`（`prepay_flag=1`，带 `openid`）拿到支付参数；
2. 再 `uni.requestPayment`；
3. success/fail 仅做页面跳转，**不以前端回调作为账务最终依据**（符合常见模式；最终以服务端异步通知为准——源码侧未见前端写「已支付」落库）。

取消/失败：跳转订单详情等；未见单独「主动查单」强化逻辑（P2：弱网下用户可能看到未更新状态，依赖用户刷新/服务端通知）。

### 5.5 订单 / 积分 / 其它

- 订单、退款、积分页未在本次 diff 中修改；回归风险主要来自 **错误 baseUrl** 与 **登录态被 silentJump 覆盖**。
- silentJump 成功会 `$login` 新用户对象：若本地已登录其他账号，可能被物业手机号会话替换——属产品设计点，需在验收说明中明确。

---

## 第六部分：安全和隐私审计

### 6.1 源码安全

| 风险类型 | 位置 | 说明（不复制敏感值） |
|----------|------|----------------------|
| AppSecret 硬编码 | `manifest.json` → `app-plus.distribute.sdkConfigs.oauth.weixin.appsecret` | **不应出现在客户端工程**；主要威胁 App 打包泄露；建议移出仓库并轮换。小程序编译通常不消费该字段，但仍属源码泄露。 |
| 地图 Key | `manifest` / `main.js` mapKey | 第三方 Key 暴露于客户端属常见；需控制配额与域名限制 |
| 会话凭证 | `userInfo.key` → storage + 请求参数 | 存量模式；注意 XSS/调试器导出风险（小程序相对可控） |
| 跳转签名 secret | 不在 `uniapp` 业务 JS 内硬编码 | 正确；secret 在发版文档中，注意文档 ACL |
| console | 支付/更新等多处 `console.log` | 可能打印支付响应片段；建议发行前评估 |

### 6.2 隐私与合规（源码可见部分）

| 项 | 状态 |
|----|------|
| 隐私政策页 | `pages/index/privacy` 存在；设置页可跳转 |
| 登录页 | 同意《用户协议》；**未见强制勾选隐私政策** |
| 手机号能力 | `getPhoneNumber` |
| 位置 | `pages/address/location.vue` 使用 `uni.getLocation`；`manifest.mp-weixin.permission.scope.userLocation` 已声明文案 |
| App 隐私弹窗模板 | 链接仍指向 `xunyoutest`（App 向） |
| 微信「用户隐私保护指引」弹窗 API / `__usePrivacyCheck__` | **源码未看到** 显式接入；多依赖公众平台后台配置——须后台核验 |

### 6.3 仅后台可确认（清单）

- 隐私保护指引是否已提交且与实际接口一致  
- 是否声明：手机号、位置、选相册/相机（上传评价等）  
- 是否开通微信支付、商户号与小程序 AppId 绑定  
- 体验成员 / 正式发布权限  

---

## 第七部分：问题清单

### P0

#### AUDIT-P0-001

| 字段 | 内容 |
|------|------|
| 风险等级 | P0 |
| 文件路径 | `uniapp/public/http.js` |
| 具体位置 | 文件顶部 `baseUrl` 赋值 |
| 问题描述 | 当前生效 API 为测站 `http://154.9.226.169:8088`，生产 `https://www.wenxinkj.top` 被注释 |
| 可能影响 | 正式/体验包连错环境；HTTP/IP 无法作为合法 request 域名；用户数据进测站 |
| 建议修复 | 发行前将 `baseUrl` 改回 `https://www.wenxinkj.top`；测站仅本地调试使用；改完后由人工确认无其它环境残留 |

#### AUDIT-P0-002

| 字段 | 内容 |
|------|------|
| 风险等级 | P0 |
| 文件路径 | Git / 发布流程 |
| 具体位置 | 工作区未提交；无线上版本 tag |
| 问题描述 | 无法证明「即将上传的包」与「已线上运营包」的基线差异；物业相关文件部分 **untracked** |
| 可能影响 | 漏传 `propertyChannel.js`、误传测站配置、无法回滚对照 |
| 建议修复 | 发行前：固定配置 → 纳入版本管理或发布清单核对 → 记录上传的版本号与 git commit（或打包时间戳） |

### P1

#### AUDIT-P1-001

| 字段 | 内容 |
|------|------|
| 风险等级 | P1 |
| 文件路径 | `uniapp/App.vue`、`uniapp/pages/index/index.vue`、`uniapp/common/propertyChannel.js` |
| 具体位置 | `onLaunch` bootstrap 与首页 `onLoad` bootstrap |
| 问题描述 | 启动路径可能双触发 silentJump/bind（虽有短时锁） |
| 可能影响 | 偶发重复请求、toast 重复、竞态覆盖登录态 |
| 建议修复 | 真机验证只触发一次；必要时收敛为单一入口调用 |

#### AUDIT-P1-002

| 字段 | 内容 |
|------|------|
| 风险等级 | P1 |
| 文件路径 | `uniapp/manifest.json` |
| 具体位置 | `app-plus` → oauth → weixin → `appsecret` |
| 问题描述 | 客户端工程硬编码 AppSecret |
| 可能影响 | 仓库/拷贝泄露导致第三方登录凭证滥用；合规与安全审查不通过风险 |
| 建议修复 | 移出前端工程、轮换密钥；小程序发版虽可不改该字段，但应尽快治理（**本审计按要求未改代码**） |

#### AUDIT-P1-003

| 字段 | 内容 |
|------|------|
| 风险等级 | P1 |
| 文件路径 | `uniapp/main.js` |
| 具体位置 | `Vue.prototype.baseWs` |
| 问题描述 | WebSocket 指向模板域名 `shop.xunyoutest.com` |
| 可能影响 | 若 MP 聊天/消息依赖该地址，生产功能异常或串环境 |
| 建议修复 | 确认 MP 是否使用；若使用则改为生产 WSS 并配置 socket 合法域名 |

### P2

#### AUDIT-P2-001

| 字段 | 内容 |
|------|------|
| 风险等级 | P2 |
| 文件路径 | `uniapp/pages/index/login.vue` |
| 具体位置 | 协议勾选文案 |
| 问题描述 | 登录仅同意《用户协议》，未见隐私政策同屏强提示 |
| 可能影响 | 微信审核/隐私合规驳回或整改 |
| 建议修复 | 对照公众平台隐私指引补充入口与勾选；后台声明与真机授权路径一致 |

#### AUDIT-P2-002

| 字段 | 内容 |
|------|------|
| 风险等级 | P2 |
| 文件路径 | `uniapp/public/http.js` |
| 具体位置 | `uni.request` 回调 |
| 问题描述 | 使用 `error` 而非 `fail`；无 timeout；业务码/登录过期无统一处理 |
| 可能影响 | 弱网无提示；过期会话体验差 |
| 建议修复 | 评估存量行为后增强（非本版本必须，但建议排期） |

#### AUDIT-P2-003

| 字段 | 内容 |
|------|------|
| 风险等级 | P2 |
| 文件路径 | 支付相关组件/页面 |
| 具体位置 | `requestPayment` success 后直接跳转成功页 |
| 问题描述 | 无显式订单终态查询；依赖异步通知 |
| 可能影响 | 用户短时看到状态不一致（存量行为） |
| 建议修复 | 成功页增加查单/轮询（产品决定） |

#### AUDIT-P2-004

| 字段 | 内容 |
|------|------|
| 风险等级 | P2 |
| 文件路径 | 多处 |
| 具体位置 | `xunyoutest` 硬编码链接（分享、隐私模板等） |
| 问题描述 | 模板域名残留 |
| 可能影响 | H5/分享/App 隐私链错误；MP 主路径影响有限 |
| 建议修复 | 全局检索替换为生产域名（按端区分） |

### P3

#### AUDIT-P3-001

| 字段 | 内容 |
|------|------|
| 风险等级 | P3 |
| 文件路径 | `login_bak.vue`、`find-备份.vue` 等 |
| 问题描述 | 备份文件残留 |
| 建议修复 | 清理或移出工程，避免误编 |

#### AUDIT-P3-002

| 字段 | 内容 |
|------|------|
| 风险等级 | P3 |
| 文件路径 | 支付/更新逻辑 |
| 问题描述 | 生产路径残留 `console.log` |
| 建议修复 | 发行编译可压缩；仍建议去掉敏感日志 |

#### AUDIT-P3-003

| 字段 | 内容 |
|------|------|
| 风险等级 | P3 |
| 文件路径 | `propertyChannel` / App / index |
| 问题描述 | 空 `catch` 吞错 |
| 建议修复 | 至少开发期可上报/日志开关 |

---

## 第八部分：上线前人工检查清单

### 8.1 源码审计已确认

- [x] 工程为 HBuilderX + uni-app + **Vue 2** + JS  
- [x] 微信小程序 AppId 配置为 `wx334b909f5300c622`  
- [x] 本次业务改动集中在物业渠道入口（`propertyChannel` + App/首页/登录）  
- [x] 支付 MP 路径为「服务端下单参数 + `uni.requestPayment`」  
- [x] 当前工作区 `baseUrl` **不是**生产地址（阻断）  
- [x] Git 无法映射线上已发布版本  

### 8.2 需要人工改配置后确认（审计未改代码）

- [ ] `http.js` 改回 `https://www.wenxinkj.top`  
- [ ] 确认 `common/propertyChannel.js` 在发行工程内  
- [ ] 确认不把 `.hbuilderx`、本地 `unpackage` 误当唯一交付物  

### 8.3 需要 HBuilderX 验证

- [ ] 使用与历史发版一致的 HBuilderX 版本编译到微信开发者工具  
- [ ] 编译无报错；主包/分包体积合格  
- [ ] 发行「微信小程序」生成上传包（勿覆盖不明产物前先备份）  

### 8.4 需要微信开发者工具验证

- [ ] 详情 → 域名校验开启下，请求生产 API 成功  
- [ ] 普通打开首页 / 分类 / 购物车 / 我的  
- [ ] 手机号登录  
- [ ] 编译模式模拟入口 A：`channel_code`+`mobile`+`comm_id`+`timestamp`+`sign`  
- [ ] 入口 B：仅 `channel_code` / 小程序码 scene → 登录后 bind  
- [ ] 安全猫五参包回归（与物业互斥）  
- [ ] 下单支付（沙箱/小额）取消与成功  

### 8.5 需要微信公众平台后台验证

- [ ] request/upload/download 合法域名  
- [ ] 隐私指引与接口声明  
- [ ] 支付商户绑定  
- [ ] 可跳转小程序（物业 AppId）  
- [ ] 体验成员；审核类目与本次功能说明  

### 8.6 需要真机验证

- [ ] 从物业小程序跳入商城（双向白名单）  
- [ ] silentJump 登录态与积分展示  
- [ ] 支付真机；弱网返回订单状态  
- [ ] 位置选地址（若使用）  

---

## 第九部分：最终上线建议

### 结论

**2. 修复指定问题后进入编译和测试阶段。**

指定阻断项：

1. **必须**将 `uniapp/public/http.js` 的 `baseUrl` 恢复为生产 `https://www.wenxinkj.top` 后再做体验版/提审包。  
2. **必须**保证 `uniapp/common/propertyChannel.js` 与 App/首页/登录改动一并进入编译工程，并用开发者工具完成入口 A/B 与安全猫回归。  
3. **强烈建议**在上传前记录版本号与源码基线（commit 或打包清单）；当前 Git **不能**证明等同线上旧包。

物业渠道相关逻辑从代码审阅看目标清晰、与服务端接口匹配，**未发现必然导致 MP 编译失败的语法/配置破坏**；但在测站 `baseUrl` 未改回之前，**不具备**上传微信平台 / 提交审核的条件。

### 免责声明

- 代码审计通过 ≠ 微信审核通过 ≠ 可正式全量发布。  
- 本报告不覆盖未部署服务端行为、微信后台实时配置、也未执行真机或上传。  
- 按任务要求：**未对业务源码与项目配置做任何修改**；仅新增本审计文档。

---

*报告文件：`docs/WECHAT_MINIPROGRAM_RELEASE_AUDIT_V1.0.md`*
