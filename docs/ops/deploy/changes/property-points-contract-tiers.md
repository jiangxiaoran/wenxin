# 改动清单：property-points-contract-tiers

| 项 | 内容 |
|----|------|
| 功能 | 按物业合同落地周期积分档位；对接契约 V1.2 应收起止 / 费项 |
| 目标站点 | 本机 → mall-dev → 生产 `default`（评估后） |
| 日期 | 2026-11-16 |

## 合同规则（赠送）

| 缴清周期 | 月数（自然月闭区间） | 赠送 |
|----------|----------------------|------|
| 不足半年 | 1～5 | 实缴 × **1.0** |
| 半年 | 6～11 | 实缴 × **1.2** |
| 一年及以上 | ≥12 | 实缴 × **1.5** |

另：合同约定「1 积分抵扣 1 元现金、积分使用期限 1 年」——抵扣比例属兑换侧现网能力；**有效期 1 年**本期仅文档记录，不做过期清零改造。

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `shop/modules/property/services/PropertyPointsRuleService.php` | 修改 | `TOUCH_EXISTING` | 是 | 三档 tiers；`monthsFromPeriod` |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 修改 | `TOUCH_EXISTING` | 是 | period/fee_item 校验、日期优先算月、落库、订单幂等含费项 |
| `shop_admin/controllers/Property/ManageCtl.php` | 修改 | `TOUCH_EXISTING` | 是 | 不足半年倍率入参 |
| `shop_admin/views/default/Property/Manage/ruleEdit.php` | 修改 | `TOUCH_EXISTING` | 是 | 合同三档表单文案 |
| `shop_admin/views/default/Property/Manage/pointsRule.php` | 修改 | `TOUCH_EXISTING` | 是 | 列表显示名 |
| `docs/ops/sql/property/015_payment_period_fee_item.sql` | 新增 | SQL | 先备份再执行 | `fee_item_code` / `period_start` / `period_end` |
| 契约 V1.2 | 已改 | `DO_NOT_DEPLOY` | — | 对外字段说明 |
| `docs/ops/property-simulator/points_util.py` | 新增 | `DO_NOT_DEPLOY` | — | 月数/期望积分 |
| `docs/ops/property-simulator/client.py` | 修改 | `DO_NOT_DEPLOY` | — | payment 带 fee/period |
| `docs/ops/property-simulator/scenarios.py` | 修改 | `DO_NOT_DEPLOY` | — | T* 带 pay_kw；PT01–PT05 |
| `docs/ops/property-simulator/scenarios_robust.py` | 修改 | `DO_NOT_DEPLOY` | — | 期望分随 mode；pay_kw |
| `docs/ops/property-simulator/stress.py` / `web_server.py` | 修改 | `DO_NOT_DEPLOY` | — | 压测/手工模板 V1.2 |
| `docs/ops/property-simulator/_prep_contract_rule_and_levels.py` | 新增 | `DO_NOT_DEPLOY` | — | 发合同规则 + 会员等级 7 + 商品核对 |
| `docs/ops/property-simulator/config*.json` / README / TEST-PLAN | 修改 | `DO_NOT_DEPLOY` | — | 合同档与渠道等级配置 |
| `account/modules/pay/models/User/ResourceModel.php` | 修改 | `TOUCH_EXISTING` | 是 | `user_id_other` null→0，修 MySQL8 积分流水 500 |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 修改 | `TOUCH_EXISTING` | 是 | grant/冲正传 `user_id_other=0`；500 带回异常文案 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |
| 见 `property-points-rule-status.md` | 后续 | — | — | 列表「当前生效」唯一状态 + 整理重叠版本 |

## 后台操作

物业 → 积分规则 → 发布新版 → 选「按缴清周期倍率」，默认倍率 1 / 1.2 / 1.5 即可（旧「仅半年+全年」规则需重新发版才会带上 1～5 月档）。

## 冒烟

| period / months | amount | 期望积分 floor |
|-----------------|--------|----------------|
| 3 月 / months=3 | 1000 | 1000 |
| 6 月 | 1000 | 1200 |
| 12 月 | 1000 | 1500 |
| 无 period 且无 billing_months | 100 | 按 `points_per_yuan`（现网，默认；`on_unknown_months=FLAT_POINTS_PER_YUAN`） |
| 仅 `billing_months=6` | 1000 | 1200（旧调用方兼容） |
| `period` + 不一致的 `billing_months` | 1000 | **以日期推算为准** |

### 本机复测（2026-11-17）

- 旧协议对照：无周期费项 / 仅 `billing_months` / V1.2 起止 / B002 / 日期优先于冲突月数 → **7/7 PASS**
- `run_suite.py --env local --only PT01,PT02,PT03,PT04,PT05,T01,T02,T06,T08`：**9/9 PASS**
- 报告：`docs/ops/property-simulator/report-pay-compat-local.json`

## 协议兼容（相对旧 API-03）

| 调用方 | 行为 |
|--------|------|
| 不传 `fee_item_code` / `period_*` / `billing_months` | 受理；费项缺省 `B001`；周期档规则下回退 `amount × points_per_yuan` 发分 |
| 仅传 `billing_months` | 按月数命中档位（旧「开票月数」路径） |
| 传 `period_start`+`period_end`（V1.2 详细缴费） | 自然月闭区间推算月数后命中档位 |
| 日期与 `billing_months` 同时传且不一致 | **不拒单**，按日期推算发分 |
| 一单多费项 | 须拆多条事件；幂等键含 `fee_item_code` |

## 部署

**生产操作手册（按步勾选）：** [`property-points-v12-RELEASE.md`](./property-points-v12-RELEASE.md)

摘要：

1. 仅 **`default` / `wfwx`**；先备份再拷 6 个 PHP/视图
2. 缺列则执行 `012`、`015`
3. 后台发「按缴清周期」规则（未传周期 → 按积分/元，兼容旧包）
4. 生产禁 seed / `run_suite`；本机可用 `--env local` 复测
