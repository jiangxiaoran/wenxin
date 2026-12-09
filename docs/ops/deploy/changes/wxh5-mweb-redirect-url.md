# 改动清单：微信 H5（MWEB）支付回跳补 `redirect_url`

| 项 | 内容 |
|----|------|
| 日期 | 2026-11-10 |
| 目的 | 安全猫 / 手机浏览器付完微信后，稳定回到商城约定成功页，与设计链路一致 |
| 目标站 | **default**（`/home/wwwroot/default`，www / `wfwx`）；default2 若也走同一 account 支付再另拷 |
| 背景 | `WxH5Model` 曾计算 `$redirect_url` 但未拼进 `$mweb_url`，付完落地与 WAP 成功页不一致 |

## 文件

| 路径 | 变更 | 可覆盖线上 | 说明 |
|------|------|------------|------|
| `account/modules/pay/models/Payment/WxH5Model.php` | 修改 | 是（先备份） | `TOUCH_EXISTING`：将 `jump_url`/`return_url` 编码后追加为 `mweb_url` 的 `redirect_url` |

## 行为说明

```text
微信支付完成
  → redirect_url → …/api/payment/wx/return_url.php?order_id=&from=
  → …/shop/api/order_proxy.php?order_id=
  → 手机：{wap}/#/pages/order/orderFinish?type=order&order_id=
```

安全猫侧：拉起支付逻辑可不动；若回 App 后仍停在财付通页，再加 onResume 兜底。

## 发布步骤（生产 default）

```bash
# 1) 备份
cp -a /home/wwwroot/default/account/modules/pay/models/Payment/WxH5Model.php \
      /home/wwwroot/_ops_backup/WxH5Model.php.$(date +%Y%m%d%H%M%S)

# 2) 上传本仓库改后的 WxH5Model.php 到
#    /home/wwwroot/default/account/modules/pay/models/Payment/WxH5Model.php

# 3) 权限（与现网 account 一致即可）
chown www:www /home/wwwroot/default/account/modules/pay/models/Payment/WxH5Model.php
# 或保持 root:root，与同目录其它文件一致

# 4) 冒烟：安全猫 / 手机浏览器各付一笔小额
#    期望落到 /wap/#/pages/order/orderFinish?...
```

## 回滚

```bash
cp -a /home/wwwroot/_ops_backup/WxH5Model.php.时间戳 \
      /home/wwwroot/default/account/modules/pay/models/Payment/WxH5Model.php
```

## 验收

- [x] 生产 default 已覆盖（2026-11-10 `grep` 可见拼 `redirect_url`）  
- [ ] 支付仍可拉起微信收银台  
- [ ] 付完后进入 `orderFinish`（或至少进入 `return_url.php` → `order_proxy`）  
- [ ] 异步入账仍正常（notify 未改）  

## 后续跟进（2026-11-15）

| 现象 | 处理 |
|------|------|
| Android 可进 `orderFinish`；iOS 能回商城但不是成功页 | iOS/WKWebView 302 丢 `#hash` |
| 清单 | **`order-proxy-hash-redirect.md`**（改 `shop/api/order_proxy.php` 出口为 JS `location.replace`） |

本清单（`WxH5Model`）与 `order-proxy-hash-redirect` **两份都要按站增量发布**，链路才完整。
