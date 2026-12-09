<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 退款冲正积分计算（预校验与 PAYMENT_REVERSED 共用）
 * 金额单位：元；积分：整数 floor
 */
class PropertyRefundCalcService
{
    /**
     * 加载原单成功发奖事件（须 PAYMENT_SUCCEEDED）
     */
    public static function findOriginalGrant($channelId, $tenant, $orderId)
    {
        $channelId = intval($channelId);
        $tenant = PropertyDb::escape($tenant);
        $orderId = PropertyDb::escape($orderId);
        return PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='{$tenant}'"
            . " AND `property_order_id`='{$orderId}'"
            . " AND `event_type`='PAYMENT_SUCCEEDED'"
            . " AND `event_status`='" . PropertyOpenApiConstants::EVENT_SUCCEEDED . "'"
            . " ORDER BY `id` ASC LIMIT 1"
        );
    }

    /**
     * 已正式冲正的退款行（reward_status=REVERSED）
     * @return array list
     */
    public static function listFormalReversals($channelId, $tenant, $orderId)
    {
        $channelId = intval($channelId);
        $tenant = PropertyDb::escape($tenant);
        $orderId = PropertyDb::escape($orderId);
        return PropertyDb::fetchAll(
            "SELECT * FROM `shop_channel_point_event` WHERE `channel_id`={$channelId}"
            . " AND `property_tenant_id`='{$tenant}'"
            . " AND `property_order_id`='{$orderId}'"
            . " AND `event_type`='PAYMENT_REVERSED'"
            . " AND `reward_status`='" . PropertyOpenApiConstants::REWARD_REVERSED . "'"
            . " ORDER BY `id` ASC"
        );
    }

    public static function sumReversalAmount($rows)
    {
        $sum = 0.0;
        if (!$rows)
        {
            return $sum;
        }
        foreach ($rows as $r)
        {
            $sum += floatval($r['amount']);
        }
        return round($sum, 2);
    }

    public static function sumReversalPoints($rows)
    {
        $sum = 0;
        if (!$rows)
        {
            return $sum;
        }
        foreach ($rows as $r)
        {
            // points_granted 存本次冲正积分数（正数）
            $sum += intval($r['points_granted']);
        }
        return $sum;
    }

    /**
     * @return array{
     *   original_amount: float,
     *   original_points: int,
     *   hist_refund_amount: float,
     *   hist_reversed_points: int,
     *   this_refund_amount: float,
     *   cumulative_refund_amount: float,
     *   cumulative_points: int,
     *   this_deduct_points: int,
     *   remaining_refundable: float
     * }
     */
    public static function compute($originalAmount, $originalPoints, $histRefundAmount, $histReversedPoints, $thisRefundAmount)
    {
        $originalAmount = round(floatval($originalAmount), 2);
        $originalPoints = intval($originalPoints);
        $histRefundAmount = round(floatval($histRefundAmount), 2);
        $histReversedPoints = intval($histReversedPoints);
        $thisRefundAmount = round(floatval($thisRefundAmount), 2);

        if ($originalAmount <= 0)
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', '原订单金额无效');
        }
        if ($thisRefundAmount <= 0)
        {
            throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', '退款金额必须大于 0');
        }

        $remaining = round($originalAmount - $histRefundAmount, 2);
        if ($thisRefundAmount - $remaining > 0.009)
        {
            throw new PropertyOpenApiException(400, 'REFUND_AMOUNT_EXCEEDED', '退款金额超过原订单剩余可退款金额');
        }

        $cumulativeRefund = round($histRefundAmount + $thisRefundAmount, 2);
        if ($originalPoints <= 0)
        {
            $cumulativePoints = 0;
            $thisDeduct = 0;
        }
        else
        {
            $cumulativePoints = intval(floor($originalPoints * $cumulativeRefund / $originalAmount));
            if ($cumulativePoints > $originalPoints)
            {
                $cumulativePoints = $originalPoints;
            }
            // 全额退完时强制冲满
            if (abs($cumulativeRefund - $originalAmount) < 0.009)
            {
                $cumulativePoints = $originalPoints;
            }
            $thisDeduct = $cumulativePoints - $histReversedPoints;
            if ($thisDeduct < 0)
            {
                $thisDeduct = 0;
            }
        }

        return array(
            'original_amount'          => $originalAmount,
            'original_points'          => $originalPoints,
            'hist_refund_amount'       => $histRefundAmount,
            'hist_reversed_points'     => $histReversedPoints,
            'this_refund_amount'       => $thisRefundAmount,
            'cumulative_refund_amount' => $cumulativeRefund,
            'cumulative_points'        => $cumulativePoints,
            'this_deduct_points'       => $thisDeduct,
            'remaining_refundable'     => $remaining,
        );
    }

    public static function amountsEqual($a, $b, $eps = 0.009)
    {
        return abs(floatval($a) - floatval($b)) <= $eps;
    }

    public static function getPointsBalance($userId)
    {
        $r = PropertyDb::fetchOne(
            'SELECT `user_points` FROM `pay_user_resource` WHERE `user_id`=' . intval($userId) . ' LIMIT 1'
        );
        return $r ? intval($r['user_points']) : 0;
    }
}
