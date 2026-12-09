<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 退款前置积分校验（只读计算，不落冲正账）
 * POST /open-api/property/v1/refunds/check
 */
class PropertyRefundCheckService
{
    public static function check($client, $body)
    {
        foreach (array('property_tenant_id', 'property_member_id', 'property_order_id', 'original_payment_amount', 'refund_amount') as $k)
        {
            if (!isset($body[$k]) || $body[$k] === '' || $body[$k] === null)
            {
                throw new PropertyOpenApiException(400, 'INVALID_ARGUMENT', $k . ' 必填');
            }
        }

        $tenant = strval($body['property_tenant_id']);
        if ($tenant !== strval($client['property_tenant_id']))
        {
            throw new PropertyOpenApiException(403, 'FORBIDDEN', 'property_tenant_id 与客户端不匹配');
        }

        $pmid = strval($body['property_member_id']);
        $orderId = strval($body['property_order_id']);
        $origAmt = floatval($body['original_payment_amount']);
        $refundAmt = floatval($body['refund_amount']);
        $channelId = intval($client['channel_id']);

        $member = PropertyMemberService::requireLinked($client, $tenant, $pmid);
        $grant = PropertyRefundCalcService::findOriginalGrant($channelId, $tenant, $orderId);
        if (!$grant)
        {
            throw new PropertyOpenApiException(404, 'ORDER_NOT_FOUND', '未找到对应的商城支付订单');
        }
        if (strval($grant['property_member_id']) !== $pmid)
        {
            throw new PropertyOpenApiException(403, 'FORBIDDEN', '订单与会员不匹配');
        }

        // 奖励记录异常：成功事件但状态非 GRANTED/NOT_GRANTED
        $rs = strval($grant['reward_status']);
        if ($rs !== PropertyOpenApiConstants::REWARD_GRANTED && $rs !== PropertyOpenApiConstants::REWARD_NOT_GRANTED)
        {
            throw new PropertyOpenApiException(409, 'REWARD_RECORD_ABNORMAL', '原订单奖励积分记录异常，暂无法完成退款积分校验');
        }

        if (!PropertyRefundCalcService::amountsEqual($grant['amount'], $origAmt))
        {
            throw new PropertyOpenApiException(400, 'AMOUNT_MISMATCH', '原订单支付金额与商城记录不一致');
        }

        $reversals = PropertyRefundCalcService::listFormalReversals($channelId, $tenant, $orderId);
        $histAmt = PropertyRefundCalcService::sumReversalAmount($reversals);
        $histPts = PropertyRefundCalcService::sumReversalPoints($reversals);
        $originalPoints = ($rs === PropertyOpenApiConstants::REWARD_GRANTED) ? intval($grant['points_granted']) : 0;

        $calc = PropertyRefundCalcService::compute(
            floatval($grant['amount']),
            $originalPoints,
            $histAmt,
            $histPts,
            $refundAmt
        );

        $balance = PropertyRefundCalcService::getPointsBalance(intval($member['mall_user_id']));
        $need = intval($calc['this_deduct_points']);
        $shortage = max(0, $need - $balance);
        $sufficient = ($shortage === 0);

        return array(
            '_http'    => 200,
            '_code'    => 'SUCCESS',
            '_message' => '校验成功',
            'data'     => array(
                'refund_allowed'            => $sufficient,
                'points_sufficient'         => $sufficient,
                'required_deduct_points'    => $need,
                'current_available_points'  => $balance,
                'points_shortage'           => $shortage,
                'need_member_compensation'  => !$sufficient,
                'currency'                  => 'CNY',
                'message'                   => $sufficient
                    ? '积分充足，可以办理退款'
                    : '积分不足，请按约定处理积分损失补偿后办理退款',
            ),
        );
    }
}
