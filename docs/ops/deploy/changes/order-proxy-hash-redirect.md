# 改动清单：order-proxy-hash-redirect

| 项 | 内容 |
|----|------|
| 功能 | 支付同步回跳保留 WAP hash，修复 iOS 回商城却进不了 `orderFinish` |
| 目标站点 | `default`（www / `wfwx`）；`default2` 若也有同路径 `shop/api/order_proxy.php` 且承接同一支付回跳则同样增量拷贝 |
| 对应库 | 无 DB 变更（`wfwx` / `wfwx2` 均不执行 SQL） |
| 关联清单 | 前置：`wxh5-mweb-redirect-url.md`（补 `mweb_url` 的 `redirect_url`）；本项修链路最后一跳 |
| 开发者 | 文心商城侧 |
| 日期 | 2026-11-15 |

## 背景与现象

| 项 | 说明 |
|----|------|
| 已验证 | Android：付完可进 `{wap}/#/pages/order/orderFinish?...` |
| 问题 | iOS（含安全猫 WKWebView）：能回商城，但停在 WAP 根路径，**不是** orderFinish |
| 根因 | `shop/api/order_proxy.php` 末尾 `location_to()` → `Header("Location:$url")`；iOS 对 302 Location **常丢弃 `#` 及之后路由** |
| 非根因 | `WxH5Model` 的 `redirect_url` 拼参（Android 已通，说明前半段 OK） |

## 设计原则

- [x] 尽量少改存量：仅改 `order_proxy.php` 出口跳转方式
- [x] 未改线上敏感配置 / ini
- [x] 未依赖整包覆盖发布
- [x] 无 hash 的 PC 跳转仍走原 `location_to`，行为不变

## 改动文件表

| 路径（相对站点根） | 操作 | 标记 | 是否可覆盖线上同名文件 | 说明 |
|--------------------|------|------|------------------------|------|
| `shop/api/order_proxy.php` | 修改 | `TOUCH_EXISTING` | 是（**必须先备份**） | 当 `$jump_url` 含 `#` 时输出 HTML + `location.replace(url)`；否则仍 `location_to` |
| `docs/ops/deploy/changes/order-proxy-hash-redirect.md` | 新增 | `DO_NOT_DEPLOY` | — | 本清单，不上业务站 |
| `docs/ops/deploy/changes/wxh5-mweb-redirect-url.md` | 修改 | `DO_NOT_DEPLOY` | — | 增加「后续跟进」交叉引用 |

标记说明：`NEW` / `TOUCH_EXISTING` / `DELETE` / `DO_NOT_DEPLOY`。

## 代码要点（部署核对用）

```php
// 含 # 时：Content-Type text/html + location.replace(json_encode($jump_url))
// 无 # 时：location_to($jump_url)  // 与改前一致
```

涉及成功页 URL 形态（逻辑未改，仅跳转方式）：

- 手机购物/充值/线下：`{wap_url}/#/pages/order/orderFinish?type=order&order_id=`
- 餐饮等带 `#` 的路径同样受益
- PC：仍无 `#`，仍 302

## 数据库 / 配置

| 项 | 是否需要 | 说明 |
|----|----------|------|
| SQL 迁移 | 否 | — |
| 配置项 | 否 | 不改 `*config*.ini.php` / redis / cache |

## 部署步骤（发布时勾选）

1. [ ] 确认目标站：`/home/wwwroot/default`（及是否需要 default2）
2. [ ] 备份线上文件：
   ```bash
   cp -a /home/wwwroot/default/shop/api/order_proxy.php \
         /home/wwwroot/_ops_backup/order_proxy.php.$(date +%Y%m%d%H%M%S)
   ```
3. [ ] 仅增量拷贝本仓库 `shop/api/order_proxy.php` → 线上同路径（禁止整包覆盖；不碰 `shop/data`、配置 ini）
4. [ ] 权限与同目录文件一致（如 `chown www:www`）
5. [ ] 冒烟（见下）
6. [ ] 回滚：用备份覆盖回 `order_proxy.php`

## 冒烟检查

- [ ] iOS 安全猫 WebView：小额支付 → 出现「支付完成，正在跳转…」→ 进入 `orderFinish`（地址栏含 `#/pages/order/orderFinish`）
- [ ] iOS Safari（若走 H5 支付）：同上
- [ ] Android 安全猫：回归仍进 `orderFinish`
- [ ] 异步入账 / 订单已支付状态正常（本改不动 notify）
- [ ] PC 支付回跳（无 `#`）仍进订单详情

## 回滚

```bash
cp -a /home/wwwroot/_ops_backup/order_proxy.php.时间戳 \
      /home/wwwroot/default/shop/api/order_proxy.php
```

## 环境隔离

- 验收顺序：本地（可选）→ 测站 → 生产；本项为支付回跳，优先在测站或生产受控小额验证
- 模拟器 / 压测禁止指向生产（与 `ENV-ISOLATION` 一致）
