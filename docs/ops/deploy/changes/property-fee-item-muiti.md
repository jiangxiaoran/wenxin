# 改动清单：property-fee-item-muiti

| 项 | 内容 |
|----|------|
| 功能 | `fee_item_code` 增加合并项 `MUITI`（物业费+车位费） |
| 目标站点 | `default`（与物业 Open API 同站）；契约文档不同步发业务站 |
| 对应库 | 无结构变更（`fee_item_code` VARCHAR(16) 已够） |
| 日期 | 2026-11-18 |

## 说明

- 码值按业务约定：**`MUITI`**（非 `MULTI`）。
- 算分：与 B001/B002 相同，走小区当前规则；`amount` 为合并可奖励实收。
- 幂等键含 `fee_item_code`：同一实收勿既传 `MUITI` 又拆 B001/B002。

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `shop/modules/property/services/PropertyPointsRuleService.php` | 修改 | `TOUCH_EXISTING` | 是 | `$FEE_ITEM_CODES` 增加 `MUITI` |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 修改 | `TOUCH_EXISTING` | 是 | 校验文案 |
| `docs/商城平台 × 物业系统跨系统集成 API 契约 V1.0.md` | 修改 | `DO_NOT_DEPLOY` | — | §7.3.1 / 金额口径 / 修订记录 |
| `docs/ops/property-simulator/scenarios.py` | 修改 | `DO_NOT_DEPLOY` | — | PT06 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

## 部署

仅增量覆盖上表 2 个 PHP；备份目录建议 `/home/wwwroot/_ops_backup/property-fee-item-muiti-$TS/`。

## 冒烟

```bat
cd docs\ops\property-simulator
python run_suite.py --env local --only PT05,PT06,T01
```

- [ ] `fee_item_code=MUITI` → `SUCCESS` / `GRANTED`（周期档下积分与同金额 B001 一致）
- [ ] `fee_item_code=FOO` → `400 INVALID_ARGUMENT`
- [ ] 旧 `B001`/`B002` 仍通过
