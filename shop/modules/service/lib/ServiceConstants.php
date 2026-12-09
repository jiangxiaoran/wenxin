<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 上门服务业务常量（对齐 V1.1 / MVP 分期）
 * M1 默认：锁价全额支付 + 人工派单；现场调价关闭
 */
class ServiceConstants
{
    // 服务商品状态
    const ITEM_DRAFT = 'DRAFT';
    const ITEM_ON_SALE = 'ON_SALE';
    const ITEM_OFF_SALE = 'OFF_SALE';
    const ITEM_DISABLED = 'DISABLED';

    // 计价
    const PRICING_FIXED = 'FIXED';
    const PRICING_HOURLY = 'HOURLY';
    const PRICING_QUANTITY = 'QUANTITY';
    const PRICING_AREA = 'AREA';
    const PRICING_MIXED = 'MIXED';

    // 现场调价（服务项目级）
    const QUOTE_MODE_NONE = 'NONE';
    const QUOTE_MODE_PERCENTAGE = 'PERCENTAGE';
    const QUOTE_MODE_FIXED_AMOUNT = 'FIXED_AMOUNT';
    const QUOTE_MODE_BOTH = 'BOTH';

    // 派单
    const DISPATCH_MANUAL = 'MANUAL';
    const DISPATCH_AUTO = 'AUTO';
    const DISPATCH_GRAB = 'GRAB';

    // 订单主状态（M1 最小集）
    const ORDER_PENDING_PAYMENT = 'PENDING_PAYMENT';
    const ORDER_PENDING_DISPATCH = 'PENDING_DISPATCH';
    const ORDER_ACCEPTED = 'ACCEPTED';
    const ORDER_IN_SERVICE = 'IN_SERVICE';
    const ORDER_PENDING_CONFIRM = 'PENDING_CONFIRM';
    const ORDER_COMPLETED = 'COMPLETED';
    const ORDER_CANCELLED = 'CANCELLED';

    // 支付状态
    const PAY_UNPAID = 'UNPAID';
    const PAY_PARTIALLY_PAID = 'PARTIALLY_PAID';
    const PAY_PAID = 'PAID';
    const PAY_REFUNDING = 'REFUNDING';
    const PAY_REFUNDED = 'REFUNDED';

    // 支付类型
    const PAY_TYPE_ORDER = 'ORDER_PAYMENT';
    const PAY_TYPE_ONSITE = 'ONSITE_PAYMENT';
    const PAY_TYPE_SUPPLEMENT = 'SUPPLEMENT_PAYMENT';

    // 履约状态
    const FULFILL_NOT_STARTED = 'NOT_STARTED';
    const FULFILL_WAITING_ARRIVAL = 'WAITING_ARRIVAL';
    /** 技师已出发上门 */
    const FULFILL_EN_ROUTE = 'EN_ROUTE';
    const FULFILL_ARRIVED = 'ARRIVED';
    const FULFILL_QUOTING = 'QUOTING';
    const FULFILL_IN_PROGRESS = 'IN_PROGRESS';
    const FULFILL_WAITING_CONFIRM = 'WAITING_CONFIRM';
    const FULFILL_COMPLETED = 'COMPLETED';

    // 技师审核 / 工作状态
    const TECH_APPROVED = 'APPROVED';
    const TECH_ONLINE = 'ONLINE';
    const TECH_OFFLINE = 'OFFLINE';

    // 报价
    const QUOTE_TYPE_ADDON = 'ADDON';
    const QUOTE_TYPE_CUSTOM = 'CUSTOM';
    const QUOTE_TYPE_MIXED = 'MIXED';
    const QUOTE_DRAFT = 'DRAFT';
    const QUOTE_PENDING = 'PENDING_CONFIRM';
    const QUOTE_CONFIRMED = 'CONFIRMED';
    const QUOTE_REJECTED = 'REJECTED';
    const QUOTE_REVOKED = 'REVOKED';
    const QUOTE_EXPIRED = 'EXPIRED';
    const QUOTE_ITEM_ADDON = 'STANDARD_ADDON';
    const QUOTE_ITEM_CUSTOM = 'CUSTOM_QUOTE';

    // 结算 / 钱包 / 提现 / 退款
    const SETTLE_PENDING = 'PENDING';
    const SETTLE_SETTLED = 'SETTLED';
    const SETTLE_FROZEN = 'FROZEN';
    const SETTLE_REVERSED = 'REVERSED';
    const LEDGER_SETTLE_IN = 'SETTLE_IN';
    const LEDGER_WITHDRAW_FREEZE = 'WITHDRAW_FREEZE';
    const LEDGER_WITHDRAW_OUT = 'WITHDRAW_OUT';
    const LEDGER_WITHDRAW_UNFREEZE = 'WITHDRAW_UNFREEZE';
    const LEDGER_REFUND_CLAWBACK = 'REFUND_CLAWBACK';
    const WITHDRAW_PENDING = 'PENDING';
    const WITHDRAW_APPROVED = 'APPROVED';
    const WITHDRAW_REJECTED = 'REJECTED';
    const WITHDRAW_PAID = 'PAID';
    const REFUND_PENDING = 'PENDING';
    const REFUND_APPROVED = 'APPROVED';
    const REFUND_SUCCESS = 'SUCCESS';
    const REFUND_REJECTED = 'REJECTED';
    const REFUND_FAILED = 'FAILED';
}
