# 09 数据模型清单

结构来自 `wfwx.sql` 的 `CREATE TABLE`，并与 ORM 的 `_tableName` 交叉核对。dump 可能落后于生产代码（见 `admin_channel_id`）。本阶段不修改数据库。

表之间没有数据库外键。关系是字段约定。

## 1. 会员

### `account_user_base`

- 主键 `user_id`
- 唯一索引 `user_account`、`user_token`
- 普通索引 `store_ids`、`user_nickname`
- 字段：`user_password`、`user_key`、`user_salt`、`rights_group_id`、`user_is_admin`、`store_ids`、`chain_ids`、`subsite_ids`、`user_level_id`、`due_time`、`channel_id`
- 代码还读取 `admin_channel_id`，本 dump 的建表语句中不存在

### `account_user_info`

- 主键 `user_id`
- `user_mobile` varchar(20)，无唯一索引
- 另有等级、经验、证件、实名、骑手、通联账户 `user_allinpay_id`

### `account_user_bind_connect`

- 主键 (`bind_id`, `bind_type`)
- 唯一 (`bind_type`, `bind_openid`)
- 唯一 (`bind_type`, `user_id`, `bind_id`)
- `bind_unionid`、`bind_client_id`、`bind_access_token`、`bind_refresh_token`、`bind_active`

### `account_user_login`

- 主键 `user_id`

### `account_user_bind_mobile`

- 主键 `user_mobile`
- 业务写入点待核实

### `shop_user_wechat`

- 无主键、无索引
- `wechat_openid`、`wechat_unionid`、`wechat_app_id`、`user_id`
- dump 无数据

### `shop_external_channel`

- 主键 `channel_id`
- 无 `channel_code` 唯一索引
- `channel_name`、`channel_code`、`channel_secret`、`channel_logo_image`、`user_level_id`、`is_delete`、`operator_user_id`

## 2. 积分

### `pay_user_resource`

- 主键 `user_id`
- `user_points`、`user_points_frozen` decimal(16,6)
- 同表含资金、充值卡、信用、红包、众宝、金宝

### `shop_user_points_history`

- 主键 `points_log_id`
- 索引 (`user_id`, `points_type_id`, `points_log_date`) 非唯一
- `points_kind_id`、`points_type_id`、`points_log_points`、`user_points`（变更前快照）、`points_log_desc`、`store_id`、`user_id_other`
- 无业务单号

### `shop_third_point_sync_log`

- 主键 `id`
- 索引 `mobile`、`create_time`、`timestamp` 均非唯一
- `user_id`、`third_total_point`、`diff_point`、`sync_status`

### `ypos_member_base` / `ypos_points_log`

- POS 会员主键 `member_id`，积分列 `member_points`，`user_id` 可关联商城用户
- 与 `pay_user_resource` 无同步代码证据
- 手机号无唯一索引（`member_mobile` 可空）

## 3. 订单与支付

### `shop_order_base`

- 主键 `order_id`
- 索引 `order_state_id`、(`buyer_user_id`, `order_state_id`)、(`store_id`, `order_state_id`)
- `order_payment_amount`、`has_benlai_order`、`has_wy_order`、`order_source_flag`、`third_order_id`

### `shop_order_info`

- 主键 `order_id`
- `order_is_paid`、`payment_type_id`、`channel_id`、`order_type`、`kind_id`
- `payment_voucher_url`、`payment_voucher_is_upload` 属于商城线下付款凭证

### `shop_order_data`

- 主键 `order_id`
- `order_points_fee`、`order_points_add`、`order_resource_ext1`、`voucher_id`、`redpacket_id`

### `pay_consume_trade`

- 主键 `consume_trade_id`
- `order_id` 非唯一
- `trade_is_paid`、`trade_payment_amount`、`trade_payment_points`、`trade_type_id`

### `pay_consume_deposit`

- 主键 `deposit_id`
- `order_id` 索引非唯一
- `deposit_trade_no`、`deposit_state`、`deposit_total_fee`、`deposit_sign`

### `shop_order_return`

- 主键 `return_id`
- 退款退货状态与金额

### 本来生活

- `shop_benlai_order_base`、`shop_benlai_order_box`、`shop_benlai_order_sku`、`shop_benlai_return`、`shop_bl_callback`、`shop_benlai_product_category`
- 商品与订单履约，无会员映射、无积分字段证据

## 4. 权限与日志

| 表 | 主键 | 说明 |
|---|---|---|
| `admin_rights_base` | `rights_id` | 权限点 |
| `admin_rights_group` | `rights_group_id` | `rights_group_rights_ids`、`rights_group_rights_data` |
| `admin_base_menu` | 菜单 | ctl/met 与权限对应 |
| `admin_log_action` | `log_id` | dump 中无数据 |
| `account_base_config` | 配置 | 含微信与积分比例等键 |
| `account_base_app` | 应用 | 跨应用 `app_key` |
| `account_wechat_access_token` / `shop_wechat_access_token` | 无业务唯一约束证据 | 注释写 access_token 实际在缓存 |

## 5. 关系

```
shop_external_channel.channel_id
    <-- account_user_base.channel_id
    <-- shop_order_info.channel_id

account_user_base.user_id
    = account_user_info.user_id
    = pay_user_resource.user_id
    <-- account_user_bind_connect.user_id
    <-- shop_user_points_history.user_id
    <-- shop_order_base.buyer_user_id
    <-- shop_third_point_sync_log.user_id

shop_order_base.order_id
    = shop_order_info.order_id
    = shop_order_data.order_id
    <-- pay_consume_trade.order_id   （字符串，合并支付时 deposit.order_id 可为逗号分隔）
```

## 6. 迁移与约束现状

- 无 migration 目录。结构变更无法从 Git 历史还原，因为工作区也不是 Git 仓库。
- 关键业务约束缺失：`user_mobile` 不唯一；`channel_code` 不唯一；积分流水无业务单号唯一索引；第三方同步 `(mobile, timestamp)` 不唯一；支付 `order_id` / `deposit_trade_no` 不唯一。
- `shop_user_wechat`、`shop_wechat_access_token` 甚至没有主键。

## 7. 后续可能新增的实体（建议，不是现有表）

以下仅为设计输入，本审计不建表。

| 建议实体 | 原因 |
|---|---|
| 外部会员映射（channel_id + external_member_id + user_id） | 现在只有手机号 |
| 渠道小程序码（channel_id、scene、page、文件、状态） | 现在码文件无表 |
| 小区、房屋、业主关系 | 当前不存在 |
| 物业缴费单（线上/线下、金额、状态、外部单号唯一） | 当前不存在 |
| 小区奖励策略（开关、比例、生效期） | 当前只有全局积分配置 |
| 积分外部流水（channel_id + external_txn_id 唯一） | 现有同步日志不能当流水 |
| 对账批次 | 无对账表 |

积分权威账本未确定之前，不要把 `pay_user_resource.user_points` 和外部累计写成同一张“余额”而不加来源字段。
