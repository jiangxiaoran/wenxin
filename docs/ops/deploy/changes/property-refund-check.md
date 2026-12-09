# 改动清单：退款前置积分校验 + 正式冲正（V1.2）

| 项 | 内容 |
|----|------|
| 功能 | `POST /refunds/check`；`PAYMENT_REVERSED` 按累计比例实扣；物业冲正允许负分 |
| 协议 | `docs/款前置积分校验补充 API 协议规范 V1.2.md`（已对齐现网） |
| 目标站点 | 本地 → mall-dev；生产另评 |
| 日期 | 2026-10-30 |

## 改动文件表

| 路径 | 操作 | 标记 | 说明 |
|------|------|------|------|
| `shop/open-api/property/v1/index.php` | 修改 | TOUCH_EXISTING | 路由 `/refunds/check` |
| `shop/modules/property/services/PropertyRefundCalcService.php` | 新增 | NEW | 累计冲正公式 |
| `shop/modules/property/services/PropertyRefundCheckService.php` | 新增 | NEW | 前置校验 |
| `shop/modules/property/services/PropertyPaymentEventService.php` | 修改 | TOUCH_EXISTING | 冲正实扣 |
| `shop/modules/property/lib/PropertyOpenApiConstants.php` | 修改 | TOUCH_EXISTING | `REWARD_TYPE_REVERSAL` |
| `shop/models/User/PointsHistoryModel.php` | 修改 | TOUCH_EXISTING | `allow_negative` 旁路 |
| `account/modules/pay/models/User/ResourceModel.php` | 修改 | TOUCH_EXISTING | `points(..., $allow_negative)` |
| `docs/ops/sql/property/008_refund_check_and_reversal.sql` | 新增 | SQL | 删 `uk_order_reward`；结算表 |
| `docs/款前置积分校验补充 API 协议规范 V1.2.md` | 修订 | DO_NOT_DEPLOY | 字段/路径对齐 |
| `docs/ops/deploy/changes/property-refund-check.md` | 新增 | DO_NOT_DEPLOY | 本清单 |
| `docs/ops/property-simulator/client.py` | 修改 | DO_NOT_DEPLOY | `refund_check` + focus 字段 |
| `docs/ops/property-simulator/scenarios.py` | 修改 | DO_NOT_DEPLOY | T15 实扣；T17–T20 |
| `docs/ops/property-simulator/scenarios_robust.py` | 修改 | DO_NOT_DEPLOY | T15S / RFCHK-* |
| `docs/ops/property-simulator/web_server.py` | 修改 | DO_NOT_DEPLOY | 手工模板 refunds/check |
| `docs/ops/property-simulator/README.md` / `TEST-PLAN.md` | 修改 | DO_NOT_DEPLOY | 用例说明 |

## 部署注意

1. **先执行** `008_refund_check_and_reversal.sql`（否则多次部分退会撞唯一键；结算表缺失时冲正仍可完成）。
2. 增量拷贝上表 PHP；勿覆盖 ini/data。
3. 兑换/消费扣分逻辑未改默认禁止负分；仅冲正传 `allow_negative`。

## 冒烟建议

- [ ] 模拟器：`python run_suite.py --only T15,T17,T18,T19,T20,T15S,RFCHK-IDEM,RFCHK-INSUF,RFCHK-NEG`  
- [ ] `refunds/check` 积分充足 / 不足  
- [ ] `PAYMENT_REVERSED` 扣分；余额不足变负  
- [ ] 同 `event_id` 重放不重复扣  
- [ ] 两次部分退累计公式正确  
- [ ] 普通积分兑换仍不能透支  

## 回滚

- 恢复 `PropertyPaymentEventService` 冲正为挂起；下线路由；恢复 PointsHistory/Resource 两处；可选 DROP 结算表（勿盲目恢复 `uk_order_reward` 若已有多条冲正）。
