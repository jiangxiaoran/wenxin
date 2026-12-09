# 商城小程序上线指南（给首次操作 · 2026-11-10）

| 项 | 内容 |
|----|------|
| 你是谁 | 商城侧发版（不是发物业小程序） |
| 工程目录 | 仓库 `uniapp/` |
| AppId | `wx334b909f5300c622` |
| 落地页 | `pages/index/index` |
| 生产 API | **`https://www.wenxinkj.top`**（今天 PHP 已上这套） |
| 渠道 | `channel_code=10003` / 跳转 secret 见交接单 |
| 前置 | **服务端已就绪**（今天 W1/W2 已完成）✓ |

> 完整协议见 `mall-miniprogram-channel-entry-release.md`。本文按「第一次做」拆成可勾选步骤。

---

## 先搞清三件事

1. **发的是商城小程序**，不是天山/橙意邻里物业小程序。  
2. 物业只负责：在他们小程序里 `navigateToMiniProgram` 跳到你的 AppId。  
3. 体验版联调 → 提审 → 正式发布；**不要跳过体验版直接提审**。

```text
物业小程序（对方）──跳转──► 商城小程序（你发）──请求──► www.wenxinkj.top（已部署）
```

---

## 第 0 步 · 你需要准备的账号与工具

| 准备 | 说明 |
|------|------|
| 微信公众平台账号 | 能登录小程序 `wx334b909f5300c622` 的管理员/开发者 |
| 本机 | 已装 **HBuilderX**（或能编译 uni-app 到微信）+ **微信开发者工具** |
| 测试微信号 | 至少 1 个，会加到「体验成员」 |
| 物业侧 | 对方 AppId、对方体验成员微信号（联调时互加白名单） |

---

## 第 1 步 · 改请求域名（必做，否则体验版打到测站）

打开：`uniapp/public/http.js`

当前若是：

```js
const baseUrl = 'http://154.9.226.169:8088'
```

**发生产体验/正式前必须改成：**

```js
const baseUrl = 'https://www.wenxinkj.top'
```

保存。其它环境用注释切换，**不要**把测站 IP 打进正式包。

核对：`uniapp/manifest.json` 里 `mp-weixin.appid` = `wx334b909f5300c622`。

必含代码（仓库应已有）：

- `uniapp/common/propertyChannel.js`
- `uniapp/App.vue`（已引用 bootstrap）
- `uniapp/pages/index/index.vue`
- `uniapp/pages/index/login.vue`

---

## 第 2 步 · 微信公众平台：合法域名与跳转白名单

登录 https://mp.weixin.qq.com → 该小程序：

### 2.1 开发 → 开发管理 → 开发设置 → 服务器域名

至少配置（按现网实际再增补）：

| 类型 | 域名 |
|------|------|
| request 合法域名 | `https://www.wenxinkj.top` |
| uploadFile（若上传图） | 同左或现网已有域名 |
| downloadFile | 按现网 |

保存后一般要等几分钟生效。

### 2.2 设置 → 第三方设置 / 半屏或跳转小程序

把**物业小程序 AppId** 加到「可跳转的小程序」列表（对方也要把你的 `wx334b909f5300c622` 加到他们那边）。

对方 AppId 未拿到前，可先做商城**单侧**体验（开发者工具带参启动）。

---

## 第 3 步 · 用 HBuilderX 发到微信开发者工具

1. HBuilderX 打开目录：`q:\work\wenxin\code\uniapp`（或你的仓库 uniapp）  
2. 确认已改 `http.js` 的 `baseUrl`  
3. 菜单：**运行 → 运行到小程序模拟器 → 微信开发者工具**  
4. 首次会调起微信开发者工具；若 AppId 不对，在开发者工具详情里核对  
5. 模拟器能打开首页即编译成功  

### 3.1 单侧自测启动参数（不依赖物业）

微信开发者工具 → 编译模式 → 添加：

- 模式名称：`物业渠道入口A`
- 启动页面：`pages/index/index`
- 启动参数（先自己算 sign，见下）：

```text
channel_code=10003&mobile=你的测试手机&comm_id=543049067815972864&timestamp=秒级时间戳&sign=算好的md5
```

**签名算法（与生产渠道 secret）：**

1. 参与：`channel_code`、`comm_id`、`mobile`、`timestamp`（有值才参与）  
2. 按参数名 ASCII 排序拼：`k=v&k=v...`  
3. **串尾直接拼** secret：`e80dfb8a1ab1b501463e93c6496e7a084b68e1efc2909718`  
4. `sign = md5(整串).小写`

服务器可先测接口是否通（不经过小程序 UI）：

```bash
# 用 Python 生成 timestamp+sign 后 curl silentJump
# 期望非 404；成功会有 user / bind 信息
```

---

## 第 4 步 · 上传体验版

在微信开发者工具：

1. 右上角 **上传**  
2. 版本号建议：`1.x.x` 或 `channel-entry-20261110`  
3. 备注：`通用渠道入口 silentJump / 天山物业 10003`  
4. 上传成功后，登录公众平台 → **管理 → 版本管理**  
5. 把刚上传的版本选为 **体验版**  
6. **成员管理 → 体验成员**：加上你的微信、内部测试、物业联调同学  
7. 生成 **体验版二维码**，发给测试的人（封面可写：商城体验版，请于 x 月 x 日前扫）

> 未加体验成员的人扫码进不去或不是体验版。

---

## 第 5 步 · 与物业双侧联调

把下面发给物业（可复制）：

```text
商城小程序 AppId：wx334b909f5300c622
落地 path：pages/index/index
联调 envVersion：trial
channel_code：10003
comm_id 示例：543049067815972864（必须完整）
跳转验签 secret：（书面单独发，勿进群明文长期存）
禁止带 points 字段
正式后 envVersion 改为 release
```

对方示例：

```javascript
wx.navigateToMiniProgram({
  appId: 'wx334b909f5300c622',
  path: 'pages/index/index?' + queryString, // channel_code/mobile/comm_id/timestamp/sign
  envVersion: 'trial',
  success() {},
  fail(err) { console.error(err) }
})
```

联调路径：

```text
扫「物业体验版」→ 点进商城 → 应打开「商城体验版」→ 自动登录 → 后台会员映射 LINKED
```

失败排查：

| 现象 | 常见原因 |
|------|----------|
| 跳转失败 | 双方未加对方 AppId；或商城无体验版/未加体验成员 |
| 进了商城但没登录 | sign 错、timestamp 过期、缺参 |
| 登录了未 LINKED | `comm_id` 截断；小区未 MAPPED；BOSS bind 失败 |
| 请求失败 | `baseUrl` 仍是测站；合法域名未配 `www.wenxinkj.top` |

---

## 第 6 步 · 提审 → 正式发布

体验版验收通过后再做：

1. 开发者工具再上传一版（可与体验同代码），备注写清功能与测试账号  
2. 公众平台 → 版本管理 → **提交审核**  
3. 审核说明建议写：  
   - 第三方物业渠道携带手机号静默登录并绑定业主  
   - 测试路径：从合作方小程序跳转进入  
   - 测试号：________（真实可登录的号）  
4. 审核通过（通常 1～3 个工作日）→ **选低峰点「发布」**  
5. 通知物业：`envVersion` 改为 `release`  
6. 正式版再冒烟 1 次 silentJump +（可选）缴费  

回滚：公众平台可回退上一正式版；PHP 按今日备份回滚。

---

## 第 7 步 · 时间建议

| 步骤 | 建议 |
|------|------|
| 改 baseUrl + 本地编译自测 | 半天内 |
| 上传体验版 + 域名/白名单 | 半天 |
| 与物业双侧联调 | 1～2 天 |
| 提审 + 等审核 | 1～3 工作日 |
| 发布 | 0.5 天 |

服务端今天已完成，**卡点主要在体验联调与微信审核**。

---

## 你现在立刻做的事（按序）

1. [ ] 改 `uniapp/public/http.js` → `https://www.wenxinkj.top`  
2. [ ] HBuilderX 运行到微信开发者工具，首页能开  
3. [ ] 公众平台确认 request 域名含 `www.wenxinkj.top`  
4. [ ] 上传并设为体验版，加自己为体验成员  
5. [ ] 开发者工具带 `10003` 参数单侧测通  
6. [ ] 把商城体验码 + 对接参数发给物业  

做完第 1～2 步把结果（能否编译、baseUrl 截图/原文）告诉我，我再带你算一条带 sign 的启动参数并测 `silentJump`。
