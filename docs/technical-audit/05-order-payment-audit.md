# 05 订单、支付与物业缴费

## 1. 结论

商城订单和在线支付是完整业务。物业费、小区、房屋、业主、账单在业务代码和业务表中未发现。

检索范围：`shop`、`shop_admin`、`account`、`uniapp` 的 PHP/Vue，以及 `wfwx.sql` 的 `CREATE TABLE`。命中“物业/小区/房屋/业主”的只有支付宝开放平台 SDK 请求类（`libraries/Api/alipay/aop/request/AlipayEcoCplife*`）和结算页地址输入框的“小区”占位文案。这些类没有被商城控制器调用。

`uniapp/pages/property/` 是会员资产页（余额、积分、充值），接口是 `account.php?mdu=pay&ctl=Index&met=resourceIndex`。目录名 `property` 不等于物业缴费。

`shop_wy_*` 是网易严选订单，不是物业。

## 2. 订单表

| 表 | 主键 | 与本次相关的字段 |
|---|---|---|
| `shop_order_base` | `order_id` | `buyer_user_id`、`order_state_id`、`order_payment_amount`、`has_benlai_order`、`has_wy_order`、`third_order_id` |
| `shop_order_info` | `order_id` | `order_is_paid`、`payment_type_id`（含 1305 线下支付）、`channel_id`、`order_type`（1 普通 / 2 积分） |
| `shop_order_data` | `order_id` | `order_points_fee`、`order_points_add`、`order_resource_ext1`、`voucher_id`、`redpacket_id` |
| `shop_order_item` | 订单商品行 | 与 `order_id` 关联 |
| `shop_order_delivery_address` | 收货快照 | 与 `order_id` 关联 |
| `shop_order_return` | `return_id` | 退货退款 |

`order_state_id` 注释：2011 待审、2013 待财务审、2020 待配货、2030 待发货、2040 待收货、2060 完成、2070 取消。

无外键约束。订单、用户、地址靠字段约定关联。

## 3. 支付表

| 表 | 主键 | 作用 |
|---|---|---|
| `pay_consume_trade` | `consume_trade_id` | 交易单。`order_id`、`trade_is_paid`、`trade_payment_amount`、`trade_payment_points` |
| `pay_consume_deposit` | `deposit_id` | 支付流水。`deposit_state`：0 未处理，1 已处理，9 异常。`order_id` 有索引，不唯一 |
| `pay_consume_record` | 资金流水 | 充值与账户变动 |
| `pay_payment_channel` | 支付渠道 | 微信、支付宝、银联、余额、线下等编码 |

没有名为 `pay_consume_refund` 的表。退款在 `shop_order_return` 和 `Consume_DepositModel::doRefund()`。

## 4. 支付成功

1. uni-app `components/xzw-payPopup/xzw-payPopup.vue` 打开 `account.php?mdu=pay&ctl=Index&met=pay`
2. 微信异步通知 `account/modules/pay/api/payment/wx/notify_url.php`：验签后 `processDeposit`，再 `notifyShop`
3. `Consume_DepositModel::processDeposit()`（约 142 行）：仅当 `deposit_state == 0` 入账；交易行仅当 `trade_is_paid` 不是已付才处理；购物类型调用 `Order_BaseModel::setPaidYes()`
4. `setPaidYes()`（`shop/models/Order/BaseModel.php` 约 2541 行）推进订单状态，并计算 `order_points_add`
5. 支付宝、银联、通联回调同样进入 `processDeposit`

重复通知：已处理的 `deposit_state` 不再入账。这是状态位幂等，不是支付单号唯一索引。并发两个回调都读到 `deposit_state=0` 时，是否双入账取决于事务隔离，代码里没有先更新状态的条件更新（`UPDATE ... WHERE deposit_state=0`）证据。标记为待核实的并发窗口。

`notifyShop()` 在处理成功后会再写已付状态。积分不在这个函数里发放。

## 5. 取消与退款

- 取消把 `order_state_id` 置为 2070 一类终态，具体入口在 `Order_BaseModel` / 用户订单控制器。
- 未付款取消应退回下单时扣掉的积分，代码路径在 `Order_BaseModel` 约 3387、6720 行，类型 `POINTS_TYPE_CONSUME_RETRUN`。
- 退货 `Order_ReturnModel::setPaidYes()` 处理退款状态，并反向处理积分换购扣减。
- 购物赠送积分在确认收货才发放。仅支付、未收货的订单取消，不需要冲销“尚未发放”的 `order_points_add`。若收货后发生退货，是否扣回已发购物积分，本次只确认了退还“下单扣掉的积分”，未确认扣回 `POINTS_TYPE_CONSUME`。待核实。

## 6. 与用户、券、积分的关系

- 买家：`buyer_user_id` → `account_user_base.user_id`
- 地址：下单时写入 `shop_order_delivery_address`
- 优惠券 / 红包：`shop_order_data.voucher_*`、`redpacket_*`
- 积分抵扣金额：`order_points_fee`；抵扣所用积分数量在 `order_resource_ext1`
- 赠送积分：`order_points_add`，收货时进 `pay_user_resource`
- 渠道：`shop_order_info.channel_id` 字段存在，赋值时机待核实

## 7. 本来生活 / 网易订单

`shop_order_base.has_benlai_order`、`has_wy_order`、`order_source_flag` 表示供应商拆单，不是外部会员系统。本来生活侧有 `shop_benlai_order_base` 和 `BenLai_OrderModel::createOrder()`。那是商品履约，不能当作物业或会员同步。

## 8. 可复用的缴费奖励基础

| 能力 | 能否复用 | 原因 |
|---|---|---|
| 在线支付回调与 `deposit_state` 幂等 | 可参考，不宜直接当成物业缴费 | 回调绑定商城 `order_id` 与 `pay_consume_trade` |
| `payment_type_id=1305` 线下支付、`payment_voucher_url` | 仅有商城订单凭证字段 | 没有物业账单 |
| `User_ResourceModel::points()` | 可复用为发奖动作 | 需要新的类型和幂等单号 |
| 购物积分比例配置 | 不可直接当小区比例 | 全局两个键，且在收货时发放 |
| 物业线上/线下缴费 | 未发现实现 | 无表、无控制器 |

当前商城未发现物业缴费模块。后续设计应把物业缴费奖励看成新业务，只借用积分账户写入方法。
