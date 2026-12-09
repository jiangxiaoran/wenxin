# 改动清单：wy-notify-skip-inventory-audit

| 项 | 内容 |
|----|------|
| 功能 | 严选/易采回调：库存校准不再写 `shop_wy_callback` 与整包 REQUEST 日志，避免表与日志暴涨 |
| 目标站点 | **`default`（www / `wfwx`）**；**`default2`** 若同样接严选回调则同路径增量 |
| 对应库 | 无 SQL；仅减少 `shop_wy_callback` 写入 |
| 开发者 | 运维/商城 |
| 日期 | 2026-11-27 |

## 背景

| 项 | 说明 |
|----|------|
| 现象 | `shop_wy_callback` 体积过大；`wy_notifyyicai.sku.inventory.count.check.callback.log` 体量极大 |
| 策略 | 方案 **A（最小）**：仅 `yicai.sku.inventory.count.check.callback` 跳过落库与全量日志 |
| 保留 | 验签、`freshSkuStock`、其它 method 仍落库/写日志（与改前一致） |

## 设计原则

- [x] 只改 `shop/api/wy_notify.php` 一处
- [x] 不改 ini / db / `shop/data`
- [x] 不关闭 `wy_notify` 入口

## 改动文件表

| 路径（相对站点根） | 操作 | 标记 | 是否可覆盖线上同名 | 说明 |
|--------------------|------|------|-------------------|------|
| `shop/api/wy_notify.php` | 修改 | `TOUCH_EXISTING` | 是（**必须先备份**） | 库存校准时跳过 `Zero_Log` 整包与 `WYCallBack::save` |
| `docs/ops/deploy/changes/wy-notify-skip-inventory-audit.md` | 新增 | `DO_NOT_DEPLOY` | — | 本清单 |

## 代码要点（部署核对）

- `in_array($method, …, true)` 含 `yicai.sku.inventory.count.check.callback` 时：
  - 不执行 `Zero_Log::log(var_export($_REQUEST…`
  - 不执行 `WY_WYCallBack::save`
- `case "yicai.sku.inventory.count.check.callback"` 内 `freshSkuStock` **未删**

## 数据库 / 配置

| 项 | 是否需要 | 说明 |
|----|----------|------|
| SQL | 否 | 历史大表已运维清理；本发布不 TRUNCATE |
| 配置 | 否 | — |

## 部署步骤（发布时勾选）

1. [ ] 节奏：**先 T（`60.205.148.114`）→ 再 P**（与 `ENV-ISOLATION.md` 一致）；你本次若只发生产，仍须先备份
2. [ ] 确认目标：`/home/wwwroot/default`（及需要的 `default2`）
3. [ ] **备份**（示例）：
   ```bash
   TS=$(date +%Y%m%d%H%M%S)
   BAK=/home/wwwroot/_ops_backup/wy-notify-inventory-audit-$TS
   mkdir -p "$BAK"
   cp -a /home/wwwroot/default/shop/api/wy_notify.php "$BAK/"
   # default2 若也发：
   # cp -a /home/wwwroot/default2/shop/api/wy_notify.php "$BAK/wy_notify.default2.php"
   ```
4. [ ] 增量拷贝：仓库 `shop/api/wy_notify.php` → 线上同路径（禁止整包覆盖）
5. [ ] `chown www:www`（与同目录一致）
6. [ ] 冒烟（见下）
7. [ ] 回滚：`cp -a "$BAK/wy_notify.php" /home/wwwroot/default/shop/api/wy_notify.php`

## 冒烟检查

- [ ] 严选 SKU 库存仍会变（抽 1 个严选商品对比库存或触发一次校准后观察）
- [ ] 新产生的 `wy_notifyyicai.sku.inventory.count.check.callback.log` 不再暴涨（可 `ls -lh` 对比）
- [ ] `shop_wy_callback` 行数/体积增速明显放缓（`COUNT(*)` 或 `information_schema` 抽样）
- [ ] 任选一单严选相关：发货/退款回调仍 200（其它 method 落库逻辑未动）

## 回滚

恢复备份的 `wy_notify.php` 即可；不需要库回滚。