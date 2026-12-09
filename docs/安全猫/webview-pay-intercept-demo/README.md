# WebView 微信支付唤起拦截 Demo（方案 A）

给安全猫的**跨机型通用样例**。

正式说明（选型原因 + 合入规范）见上级目录：

**[积分商城H5-微信支付-App内WebView拦截方案.md](../积分商城H5-微信支付-App内WebView拦截方案.md)**

## 关键结论（合入必看）

| URL | 正确处理 |
|-----|----------|
| `https://wx.tenpay.com/...`（mweb_url） | **留在 WebView 内加载**，不要丢给 Chrome |
| `weixin://` / `intent://` | **外开微信** |

把财付通 https 丢给第三方浏览器，会丢 Referer/场景，微信侧常报**参数错误**——此路不通。

合入只需：`PayUrlOpener.java` + Manifest `<queries>` + `shouldOverrideUrlLoading`：

```java
if (PayUrlOpener.shouldOpenExternally(url)) {
    PayUrlOpener.open(context, url, null);
    return true;
}
return false; // https 继续走 WebView
```

不要按机型写分支；不要 `resolveActivity` 预判失败；不要依赖 JS Bridge（Bridge 仅 Demo 自测）。

## 预编译 APK

`dist/wxpay-webview-demo-debug.apk` · `install-to-device.bat`

## 怎么测

1. 自测页：①② 能唤起微信（假单「系统繁忙」正常）；③ 假 tenpay **应留在 WebView**，不应跳 Chrome  
2. 现网 `https://www.wenxinkj.top/wap/` 下单微信支付：中间 https 在 App 内，最终应出现 `weixin://` 并唤起微信收银台  

## 目录

```
PayUrlOpener.java   ← 给安全猫抄
MainActivity.java   ← Demo 壳
AndroidManifest.xml
```
