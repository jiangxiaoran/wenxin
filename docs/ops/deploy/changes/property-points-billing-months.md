# 改动清单：property-points-billing-months

| 项 | 内容 |
|----|------|
| 功能 | 缴费积分：协议增加 `billing_months`；规则可配「按开票月数倍率」；未配则沿用 `points_per_yuan` |
| 目标站点 | **测站 mall-dev 先**；生产 `default` 另评估 |
| 对应库 | 测站库 / 生产 `wfwx` 执行 `012_points_rule_config_billing_months.sql` |
| 日期 | 2026-11-15 |

## 行为

| 规则配置 | 计算 |
|----------|------|
| `rule_config` 空 / 统一积分元 | `floor(amount × points_per_yuan)`（现网） |
| 按开票月数 | 6～11 → 半年倍率；12～24 → 全年倍率；`floor(amount × multiplier)` |
| 周期规则但未传月数 | 默认不发分 `BILLING_MONTHS_REQUIRED`（可配默认倍率） |

协议：`payment.billing_months` 可选正整数（物业侧加字段）。

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `docs/ops/sql/property/012_points_rule_config_billing_months.sql` | 新增 | SQL | 先备份再执行 | `rule_config` / `billing_months` / `points_multiplier` |
| `shop/modules/property/services/PropertyPointsRuleService.php` | 修改 | `TOUCH_EXISTING` | 是 | 双模式计算 |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 修改 | `TOUCH_EXISTING` | 是 | 接月数、落库 |
| `shop_admin/controllers/Property/ManageCtl.php` | 修改 | `TOUCH_EXISTING` | 是 | 发版写 rule_config |
| `shop_admin/views/default/Property/Manage/ruleEdit.php` | 修改 | `TOUCH_EXISTING` | 是 | 计算方式表单 |
| `shop_admin/views/default/Property/Manage/pointsRule.php` | 修改 | `TOUCH_EXISTING` | 是 | 列表显示方式 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

另含先前 UX：`property-points-rule-version-ux.md`（过期旧版 / 列表刷新），测站建议一并带上。

## 测站部署记录（2026-11-15）

| 项 | 状态 |
|----|------|
| 代码增量 → `/home/wwwroot/mall-dev` | 已上传（含备份 `.bak.billing.*`） |
| health | `200` SUCCESS |
| 库 | 本机 `wfwx`（隧道 `154:3307→本机3306`）；已跑 `001`+`008`+`012`（本机原先缺物业表） |
| 种子 | `property_dev_client` / tenant `541477594512961536` / 小区 `1001`→mall `#1`；flat 规则 v1（1 元=1 分） |
| 隧道 | 测时需保持：`$env:DEV_TUNNEL_LOCAL_PORT='3306'; python docs/ops/deploy/dev-env/mysql_reverse_tunnel.py` |

## 测站验收顺序

1. 后台：http://154.9.226.169:8088/administrator.php → 物业 → 积分规则  
2. **不改规则**：缴费不带/带月数都应按 `points_per_yuan`（现网）  
3. **发新版**：选「按开票月数倍率」，半年 1.2 / 全年 1.5 → 旧版自动失效  
4. 模拟器 `PAYMENT_SUCCEEDED`：`billing_months=6`→×1.2；`=12`→×1.5；不传→不发分（`BILLING_MONTHS_REQUIRED`）

## 冒烟用例

| 规则 | billing_months | amount | 期望积分（floor） |
|------|----------------|--------|-------------------|
| 统一 1 分/元 | 任意/无 | 100 | 100 |
| 按月数 1.2/1.5 | 6 | 1000 | 1200 |
| 按月数 1.2/1.5 | 12 | 1000 | 1500 |
| 按月数 | （不传） | 1000 | 0 + reason BILLING_MONTHS_REQUIRED |

## 回滚

- 发一版「统一积分/元」规则即可业务回退  
- 文件用备份覆盖；列可保留不删  
