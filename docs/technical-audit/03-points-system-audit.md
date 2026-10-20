# 03 积分系统

## 1. 五类数据不是同一个账本

| 概念 | 存储 | 能否在商城消费 | 证据 |
|---|---|---|---|
| 会员当前可消费积分 | `pay_user_resource.user_points` | 能。下单扣减读这张表 | `User_PointsHistoryModel::addPoints` 增减该列 |
| 积分增减事件 / 流水 | `shop_user_points_history` | 不能。只作日志，并保存变更前余额快照 `user_points` | 同方法先插日志再 `edit` 余额 |
| 冻结积分 | `pay_user_resource.user_points_frozen` | 列存在 | 业务代码只有读取（`IndexCtl`、`User_ResourceCtl`），未发现写入 |
| 外部平台累计积分 | `shop_third_point_sync_log.third_total_point` | 本身不可消费。差额写入商城余额后才可消费 | `syncThirdPoints()` |
| POS 积分 | `ypos_member_base.member_points`、`ypos_points_log` | 独立账本 | dump DDL。未发现自动同步到 `pay_user_resource` |
| 众宝 / 金宝 | `user_sp_*`、`user_bp` | 另一套虚拟资产 | `User_ResourceModel::sp()` / `bp()` |

余额是直接存储的列，不是每次由流水汇总。部分页面会汇总流水做统计（`shop/controllers/User/ResourceCtl.php`），结算与展示主路径读 `pay_user_resource`。

流水表没有与余额的外键。快照列名是 `user_points`，注释为“当前积分”，代码写入的是变更前余额。

## 2. 表结构

### `pay_user_resource`

- 主键：`user_id`
- `user_points` decimal(16,6)
- `user_points_frozen` decimal(16,6)
- 同表还有余额、充值卡、信用、红包、众宝、金宝

### `shop_user_points_history`

- 主键：`points_log_id`
- 索引：(`user_id`, `points_type_id`, `points_log_date`)，不是唯一索引
- `points_kind_id`：1 获取，2 消费
- `points_type_id`：见下节
- `points_log_points`：本次变动值（可正可负，由调用方传入）
- 无业务单号、无幂等键列

### `shop_third_point_sync_log`

- 主键：`id`
- 索引：`mobile`、`create_time`、`timestamp`，都不是唯一索引
- `third_total_point`、`diff_point`、`sync_status`（0 待处理 / 1 已同步 / 2 失败）
- 代码插入时 `sync_status` 固定写 0，成功后没有改成 1

## 3. 类型与统一入口

`account/modules/pay/models/PointsTypeModel.php`：

| 常量 | 值 | 方向（`points()` 内） |
|---|---|---|
| `POINTS_TYPE_REG` | 1 | 增加，每用户仅一次 |
| `POINTS_TYPE_LOGIN` | 2 | 增加，每用户每天一次 |
| `POINTS_TYPE_EVALUATE_PRODUCT` | 3 | 增加 |
| `POINTS_TYPE_CONSUME` | 4 | 增加。购物发放 |
| `POINTS_TYPE_OTHER` | 5 | 管理员调整，正负由数值决定 |
| `POINTS_TYPE_EXCHANGE_PRODUCT` | 7 | 减少。积分换购 |
| `POINTS_TYPE_EXCHANGE_VOUCHER` | 8 | 减少 |
| `POINTS_TYPE_TRANSFER_MINUS` / `ADD` | 10 / 11 | 转出 / 转入 |
| `POINTS_TYPE_CONSUME_RETRUN` | 12 | 增加。退款退积分 |
| `POINTS_TYPE_SYNC` | 15 | 代码强制记为“获取”，数值仍用差额 |

入口：`User_ResourceModel::points($user_id, $points, $points_type_id, $desc, $store_id, $user_id_other)`。

落账：`User_PointsHistoryModel::addPoints()`（`shop/models/User/PointsHistoryModel.php` 约 84–115 行）：

1. 读当前 `user_points` 写入流水快照
2. 插入流水
3. 若 `当前余额 + 变动值 >= 0`，以增量模式 `edit` `user_points`
4. 否则抛 `用户积分不能更改为负数`
5. 方法内部没有 `startTransaction`

注册和登录有应用层去重。购物发放、管理员调整、退款退积分、第三方同步没有流水级唯一键。

未发现 `FOR UPDATE` 或对 `pay_user_resource` 的行锁。并发两笔扣减可以同时读到旧余额。负余额检查不是原子的。

未发现积分过期任务、冻结/解冻积分的写路径、积分消息队列或失败重试。

## 4. 订单里的积分

| 场景 | 位置 | 行为 |
|---|---|---|
| 积分换购下单扣减 | `Order_BaseModel::addOrder()` 约 166–182 行 | `POINTS_TYPE_EXCHANGE_PRODUCT` 扣买家，同额记给店主 |
| 支付成功 | `Order_BaseModel::setPaidYes()` 约 2974–3009 行 | 只计算 `order_points_add` 写入 `shop_order_data`，不立刻到账 |
| 确认收货 | 同文件约 3488–3493 行 | `POINTS_TYPE_CONSUME` 发放。注释写明“付款支付积分，此处为收货后发放” |
| 线下单前缀 | 同文件约 2572 行附近 | 支付后直接 `points()` |
| 取消 / 退货退积分 | 约 3387、6720 行；`Order_ReturnModel` 约 1136 行 | `POINTS_TYPE_CONSUME_RETRUN` 退回 `order_resource_ext1` |

购物赠送比例来自配置键 `points_consume_rate`、`points_consume_max`，全局一份，不按小区。计算基数是实付金额减去积分抵扣金额。积分兑换订单不再发放购物积分。

重复收货是否重复发放：`points()` 对 `POINTS_TYPE_CONSUME` 没有“每订单一次”判断。保护依赖订单状态机是否只进入收货一次。待核实并发确认收货。

## 5. 第三方积分同步

`User_ResourceModel::syncThirdPoints($third_total_point, $mobile, $timestamp, $user_id)`：

1. 按 `mobile + timestamp` 查日志，有则直接返回 true（应用层幂等，无唯一索引）
2. 取该 `user_id` 最近一条日志的 `third_total_point`
3. `diff = 本次累计 - 上次累计`，没有历史则上次为 0
4. 插入日志，`sync_status=0`
5. `points(..., POINTS_TYPE_SYNC, '第三方同步')` 把差额加到商城余额

调用方 `thirdMobileLoginOrRegister` 在登录事务提交之后才同步，且仅当 `points > 0`。因此：

- 累计为 0 或负数不会同步
- 同步失败不会回滚登录
- 差额为负时仍把 `points_kind_id` 记成“获取”，数值为负才会减余额
- `sync_status` 不会变成已同步或失败
- 没有外部流水号，只有累计值。外部逐笔流水无法原样落库
- 幂等键是手机号加时间戳，同一时间戳重放会跳过；不同时间戳、相同累计值会再算差额（差额为 0 仍会插日志并调用 `points`）

这不是双向对账，也不是外部流水同步。它把“对方声称的累计积分”折成商城余额增量。商城消费会减少 `user_points`，但不会回写 `third_total_point`。下一次对方仍推旧累计时，差额可能把已消费积分加回来。这是账本权威未确定时的直接风险。

## 6. 查询与后台调整

| 能力 | 位置 |
|---|---|
| 会员看余额和流水 | `shop/controllers/User/ResourceCtl.php`；uni-app `pages/point/point.vue`、`pages/property/point.vue`、`pages/point/pointHistory.vue` 读 `user_points` |
| 后台改积分 | `account/modules/pay/controllers/Api/User/ResourceCtl.php::setPoints()`，类型 `POINTS_TYPE_OTHER`，描述“管理员修改积分” |
| 另一入口 | `shop/controllers/Api/User/PointsHistoryCtl.php::add()`，强制类型 5，自带事务 |
| 后台页面 | `shop_admin/modules/pay/controllers/User/ResourceCtl.php::setPoints()` 只 `render`。真正扣加是否走到 account API，待核实页面表单的提交地址 |
| 渠道后台看流水 | `shop_admin/controllers/Base/OuterCtl.php::userPointsHistory()` |

手工调整会留流水，没有独立审批流。`admin_log_action` 在 dump 中无数据，`Zero_Plugin_Log::addLog()` 是空方法。

## 7. 物业缴费奖励能否复用

可以复用的只有 `User_ResourceModel::points()` 这个加减接口和 `pay_user_resource` 余额。

不能直接复用的部分：

- 购物积分在确认收货才发放，规则是全局 `points_consume_rate` / `points_consume_max`
- 没有小区、账单、缴费单、奖励开关、奖励比例
- 没有“同一缴费单只奖励一次”的幂等键
- 第三方同步是累计差额，不是按缴费金额乘比例

物业奖励若接入，应新增独立 `points_type_id` 和业务单号唯一约束，不要复用 `POINTS_TYPE_CONSUME` 或 `POINTS_TYPE_SYNC` 的现有语义。
