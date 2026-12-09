# 积分商城 H5 微信支付 — App 内 WebView 拦截方案（开发参考）

| 项 | 内容 |
|----|------|
| 文档对象 | 安全猫 App 客户端开发 |
| 配套交付 | 可运行 Demo APK + 源码目录 `webview-pay-intercept-demo/` |
| 商城侧现状 | 现网积分商城走微信 **H5/MWEB**（服务端返回 `mweb_url`，多为 `https://wx.tenpay.com/...`） |
| 本文目标 | 在安全猫 App WebView 内完成支付唤起，消除「点微信支付后白屏、无法进入微信收银台」 |
| 与 SaasPay 关系 | 本文为 **方案 A（H5 支付 + URL 拦截）**；`window.SaasPay.wxPay`（App 支付桥）为 **方案 B**，见另文 `h5-wxpay-bridge.md`，二者独立 |

---

## 1. 问题背景

积分商城以 H5 形式嵌在安全猫 App 的 WebView 中。用户选择微信支付后，商城服务端按微信 H5 支付能力下单，返回财付通收银台地址（`mweb_url`）。

在系统浏览器或微信内置浏览器中，该链路可正常跳转至微信完成支付。但在 **App 自研 WebView** 中，若客户端未处理支付过程中的二次跳转（尤其是 `weixin://`），常见现象为：

- 页面停在中间页或出现白屏；
- 抓包仅见 `https` 请求，未见客户端侧对 `weixin://` 的处理；
- 用户无法进入微信收银台。

根因不是商城未下单，而是 **WebView 默认不会把自定义 scheme 交给系统去拉起微信**。

---

## 2. 为什么采用本方案（方案选型说明）

### 2.1 现网支付能力是什么

现网商城已稳定使用微信 **H5/MWEB**：

1. 服务端统一下单，`trade_type` 对应 H5，得到 `mweb_url`；
2. 前端/容器跳转至该 URL（财付通 https 中间页）；
3. 中间页再引导进入微信客户端完成支付。

在未改造商城支付产品形态的前提下，App 侧应优先保证 **现有 H5 链路在 WebView 中可走通**，而不是先切换到 App 支付（需独立 AppID 签名、预下单字段与客户端 SDK）。

### 2.2 为何不能把财付通 https 丢给系统浏览器

联调中验证过：将 `https://wx.tenpay.com/...` 用 `Intent` 丢给 Chrome 等第三方浏览器打开时，微信侧常返回 **参数错误 / 商家参数格式有误 / 请求失效**。

原因简述：

- H5 支付校验与 **支付授权域名、Referer、调用场景** 强相关；
- 从 App 直接拉起外部浏览器时，Referer 与场景往往丢失或不符合商户配置；
- 因此「外开浏览器装收银台」**不能**作为通用修复手段。

**结论：财付通 https 中间页必须继续在 App WebView 内加载；仅在出现可唤起微信的 scheme 时外开。**

### 2.3 为何这是通用做法（而非机型特判）

本方案只依据 URL 形态分支，不依赖厂商 ROM、不绑定某一浏览器包名：

| URL 形态 | 处理 |
|----------|------|
| `https://` 财付通 / 微信支付相关页 | WebView **内**继续加载 |
| `weixin://` / `weixin:` | `Intent.ACTION_VIEW` **外开微信** |
| `intent://`（指向微信） | 按 Android/Chrome 常规解析后外开；失败则回退到其中的 `weixin` data 或由 WebView 加载 http fallback |

该模式与业界在 App 内嵌 H5 承接微信 H5 支付时的常见做法一致，可在主流 Android 机型复用同一套代码。个别 WebView 对 `intent://` 回调不完整，真网链路仍以最终出现的 **`weixin://` 外开** 为准即可。

### 2.4 与方案 B（SaasPay App 支付）的关系

| | 方案 A（本文） | 方案 B（SaasPay） |
|--|----------------|-------------------|
| 支付产品 | 微信 H5/MWEB | 微信 App 支付 |
| 商城改动 | 现网可基本不改 | 需按 App 支付重新预下单与签名 |
| 客户端 | WebView URL 拦截 | 注入 `window.SaasPay.wxPay` + 微信 SDK |
| 适用 | **优先**：快速消除白屏、复用现网 | 后续若产品要求原生 App 支付再上 |

当前交付以方案 A 验证通过为准；方案 B 文档仍可作为后续演进参考，二者不要混用同一套预下单参数（`mweb_url` 不能传给 App 支付接口）。

---

## 3. 推荐实现（Android）

### 3.1 WebViewClient 拦截

在 `shouldOverrideUrlLoading`（含新旧两个重载）中：

```java
if (PayUrlOpener.shouldOpenExternally(url)) {
    PayUrlOpener.open(context, url, null);
    return true;   // 已交系统处理，禁止 WebView 再 load 该 URL
}
return false;      // https 等继续走 WebView，保留 Referer
```

参考实现见配套工程：

`webview-pay-intercept-demo/app/src/main/java/.../PayUrlOpener.java`

### 3.2 外开逻辑要点（务必遵守）

1. **不要**对支付 https 调用系统浏览器 / `createChooser` 外开。  
2. **不要**先用 `resolveActivity() == null` 直接判定失败（Android 11+ 包可见性易误判；应直接 `startActivity`，捕获异常再回退）。  
3. `intent://` 使用 `Intent.parseUri(url, URI_INTENT_SCHEME)`，并按 Chrome 惯例清除 `component`、补 `BROWSABLE` 后再启动。  
4. `weixin://` 使用 `Intent.ACTION_VIEW`；若失败可再尝试 `setPackage("com.tencent.mm")` 作为通用回退（非厂商定制）。  
5. WebView 需开启 JavaScript、DOM Storage；建议允许第三方 Cookie，避免中间页状态丢失。

### 3.3 Manifest（Android 11+）

```xml
<queries>
    <package android:name="com.tencent.mm" />
    <intent>
        <action android:name="android.intent.action.VIEW" />
        <data android:scheme="weixin" />
    </intent>
</queries>
```

并具备 `INTERNET` 权限。

### 3.4 iOS 侧原则（对称）

- `WKWebView` 在 `decidePolicyForNavigationAction` 中：对 `weixin://`（及业务出现的自定义 scheme）调用 `UIApplication.shared.open`；  
- **不要**把财付通 https 改到 `SFSafariViewController`/外部 Safari 仅因「想外开」；  
- 在 Info.plist 配置微信相关 URL Scheme 查询（`LSApplicationQueriesSchemes` 含 `weixin` 等），以符合系统对 `canOpenURL` 的限制。

---

## 4. 联调与验收

### 4.1 配套 Demo

| 文件 | 说明 |
|------|------|
| `webview-pay-intercept-demo/dist/wxpay-webview-demo-debug.apk` | 可安装验证包 |
| `webview-pay-intercept-demo/` | 完整源码与 `PayUrlOpener` |
| 应用名 | WxPay WebView Demo |

建议安装后：

1. 使用「本地自测页」确认 `weixin://` 可拉起微信（假预下单号出现「系统繁忙」为预期）；  
2. 地址栏打开现网积分商城 H5，登录后真实下单走微信支付；  
3. 观察：https 中间页在 App 内展示 → 随后唤起微信收银台 → 支付完成可返回。

### 4.2 验收标准

- [ ] 在安全猫（或本 Demo）WebView 内，微信支付可进入微信收银台；  
- [ ] 不再出现长期白屏、无响应；  
- [ ] 支付过程中 **未** 误跳到第三方浏览器导致「参数错误」；  
- [ ] 日志中在唤起前可见对 `weixin://` 或 `intent://` 的处理（https 中间页可无「外开」日志，属正常）。

### 4.3 问题排查

| 现象 | 优先检查 |
|------|----------|
| 一直白屏，无微信拉起 | 是否拦截到 `weixin://`；WebViewClient 是否对所有导航回调生效 |
| 拉起浏览器并参数错误 | 是否错误外开了 `wx.tenpay.com` 等 https |
| 提示未安装微信 | 设备是否安装正式版微信；`queries` 是否声明 |
| 仅部分机型失败 | 是否写了厂商分支或依赖某浏览器包名；应回归通用 `PayUrlOpener` 逻辑 |

---

## 5. 交付清单（请一并接收）

1. 本文档（Markdown）及 Word 版：`积分商城H5-微信支付-App内WebView拦截方案.docx`  
2. Demo APK：`webview-pay-intercept-demo/dist/wxpay-webview-demo-debug.apk`  
3. Demo 源码目录：`webview-pay-intercept-demo/`（核心类 `PayUrlOpener.java`）  
4. （可选后续）方案 B：`docs/docs/h5-wxpay-bridge.md`

商城侧现网 H5/MWEB 保持不变即可配合本方案验收；若后续升级为 App 支付，再按方案 B 单独排期。

---

## 6. 摘要（一句话）

**在 App WebView 内承接微信 H5 支付时：财付通 https 留在 WebView，仅将 `weixin://` / `intent://` 外开至微信；这是保留 Referer 场景、跨机型可复用的标准做法，已通过配套 Demo 在真机验证可唤起微信支付。**
