# 改动清单：安全猫 WebView 支付拦截 Demo

| 项 | 内容 |
|----|------|
| 目的 | 提供方案 A（拦截 weixin:// + 财付通 https 外开）最小 Android 样例，供安全猫参考合入 |
| 环境 | 仅文档/联调样例；**不部署**到 `default` / `default2` / mall-dev 业务目录 |
| 站点 | 无业务站点拷贝 |

## 文件

| 路径 | 变更 | 可覆盖线上 | 说明 |
|------|------|------------|------|
| `docs/安全猫/webview-pay-intercept-demo/**` | 新增 | 否（非业务发布物） | Android WebView Demo + README + APK |
| `docs/安全猫/积分商城H5-微信支付-App内WebView拦截方案.md` | 新增 | 否 | 交给安全猫的正式开发参考 |
| `docs/ops/deploy/changes/webview-pay-intercept-demo.md` | 新增 | 否 | 本清单 |

## 验收

1. Android Studio 打开工程可编译安装到真机  
2. 「本地自测页」三按钮日志出现 `OPEN`  
3. （可选）现网 `https://www.wenxinkj.top/wap/` 微信支付能外开微信  

## 不包含

- 方案 B `SaasPay.wxPay`  
- 商城 PHP / uniapp 改动  
- 对生产库的脚本或种子  
