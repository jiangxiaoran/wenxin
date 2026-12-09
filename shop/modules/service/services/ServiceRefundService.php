<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * M3 退款：独立流水；禁止改写历史支付成功记录来「假装」退款。
 * 商城渠道退款对接：记录 mall_refund_no；本机/测站可 mock 成功。
 */
class ServiceRefundService
{
    public static function genNo()
    {
        return 'SR' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function getById($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_refund` WHERE `id`=' . intval($id) . ' LIMIT 1');
    }

    public static function apply($orderId, $userId, $amount, $reason = '', $paymentId = 0)
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order)
        {
            throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
        }
        // 用户或后台：后台传 userId=0 跳过归属
        if ($userId > 0)
        {
            ServiceOrderService::assertOwnedByUser($order, $userId);
        }
        $amount = intval($amount);
        if ($amount <= 0)
        {
            throw new ServiceException('退款金额无效', 'INVALID_AMOUNT');
        }
        $paid = intval($order['paid_amount']);
        $refunded = isset($order['refund_amount']) ? intval($order['refund_amount']) : 0;
        $left = $paid - $refunded;
        if ($left <= 0)
        {
            throw new ServiceException('该订单已无可退金额', 'REFUND_NONE');
        }
        if ($amount > $left)
        {
            throw new ServiceException('退款超过可退余额', 'REFUND_OVERFLOW');
        }
        if (!empty($order['pay_status']) && $order['pay_status'] === ServiceConstants::PAY_REFUNDED)
        {
            throw new ServiceException('订单已退款', 'REFUND_DONE');
        }
        $pending = ServiceDb::fetchOne(
            'SELECT `id` FROM `svc_refund` WHERE `order_id`=' . intval($orderId)
            . " AND `status`='" . ServiceConstants::REFUND_PENDING . "' LIMIT 1"
        );
        if ($pending)
        {
            throw new ServiceException('已有退款申请处理中，请等待平台审核', 'REFUND_PENDING_EXISTS');
        }
        $now = ServiceDb::now();
        $id = ServiceDb::insert('svc_refund', array(
            'refund_no'  => self::genNo(),
            'order_id'   => intval($orderId),
            'payment_id' => $paymentId ? intval($paymentId) : null,
            'user_id'    => intval($order['user_id']),
            'amount'     => $amount,
            'reason'     => strval($reason),
            'status'     => ServiceConstants::REFUND_PENDING,
            'created_at' => $now,
            'updated_at' => $now,
        ));
        ServiceLogService::op('refund', $id, 'APPLY', $userId > 0 ? 'USER' : 'ADMIN', $userId, array(
            'amount' => $amount,
        ));
        if (in_array($order['pay_status'], array(
            ServiceConstants::PAY_PAID,
            ServiceConstants::PAY_PARTIALLY_PAID,
        ), true))
        {
            ServiceDb::update('svc_order', array(
                'pay_status'  => ServiceConstants::PAY_REFUNDING,
                'updated_at'  => $now,
            ), '`id`=' . intval($orderId));
        }
        ServiceSettlementService::freezeForRefund($orderId, '退款申请中');
        return self::getById($id);
    }

    public static function approveAndSucceed($refundId, $adminId, $channelRefundNo = '', $mock = true)
    {
        $refund = self::getById($refundId);
        if (!$refund || $refund['status'] !== ServiceConstants::REFUND_PENDING)
        {
            throw new ServiceException('退款单状态不可审核', 'INVALID_STATUS');
        }
        $order = ServiceOrderService::getById(intval($refund['order_id']));
        $now = ServiceDb::now();

        // 渠道退款：优先原路；无凭证且允许 mock 时记账成功
        $allowMock = $mock || ServiceBootstrap::mockPayEnabled();
        $payment = null;
        if (!empty($refund['payment_id']))
        {
            $payment = ServiceDb::fetchOne('SELECT * FROM `svc_payment` WHERE `id`=' . intval($refund['payment_id']) . ' LIMIT 1');
        }
        if (!$payment)
        {
            $payment = ServiceDb::fetchOne(
                'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($refund['order_id'])
                . " AND `status`='SUCCESS' ORDER BY `id` DESC LIMIT 1"
            );
        }
        if ($channelRefundNo === '')
        {
            $channelRefundNo = ServiceChannelRefund::refund($payment, $refund, $allowMock);
        }

        ServiceDb::begin();
        try
        {
            ServiceDb::update('svc_refund', array(
                'status'            => ServiceConstants::REFUND_SUCCESS,
                'channel_refund_no' => $channelRefundNo,
                'audited_by'        => intval($adminId),
                'audited_at'        => $now,
                'success_at'        => $now,
                'updated_at'        => $now,
            ), '`id`=' . intval($refundId));

            $newRefunded = (isset($order['refund_amount']) ? intval($order['refund_amount']) : 0) + intval($refund['amount']);
            $payStatus = ($newRefunded >= intval($order['paid_amount']))
                ? ServiceConstants::PAY_REFUNDED
                : ServiceConstants::PAY_PARTIALLY_PAID;
            // 注意：不改 paid_amount；refund_amount 累加
            $orderPatch = array(
                'refund_amount' => $newRefunded,
                'pay_status'    => $payStatus,
                'updated_at'    => $now,
            );
            // 全额退款且未完结：关闭订单，避免 C 端仍显示「待派单」
            if ($payStatus === ServiceConstants::PAY_REFUNDED
                && $order['order_status'] !== ServiceConstants::ORDER_COMPLETED)
            {
                $orderPatch['order_status'] = ServiceConstants::ORDER_CANCELLED;
            }
            ServiceDb::update('svc_order', $orderPatch, '`id`=' . intval($order['id']));

            ServiceSettlementService::recalcAfterRefund(intval($order['id']));
            ServiceLogService::op('refund', $refundId, 'SUCCESS', 'ADMIN', $adminId, null);
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getById($refundId);
    }

    public static function reject($refundId, $adminId, $remark = '')
    {
        $refund = self::getById($refundId);
        if (!$refund || $refund['status'] !== ServiceConstants::REFUND_PENDING)
        {
            throw new ServiceException('退款单状态不可拒绝', 'INVALID_STATUS');
        }
        $now = ServiceDb::now();
        ServiceDb::update('svc_refund', array(
            'status'     => ServiceConstants::REFUND_REJECTED,
            'audited_by' => intval($adminId),
            'audited_at' => $now,
            'reason'     => trim($refund['reason'] . ' | reject:' . $remark),
            'updated_at' => $now,
        ), '`id`=' . intval($refundId));
        $order = ServiceOrderService::getById(intval($refund['order_id']));
        if ($order && $order['pay_status'] === ServiceConstants::PAY_REFUNDING)
        {
            $refunded = isset($order['refund_amount']) ? intval($order['refund_amount']) : 0;
            $paid = intval($order['paid_amount']);
            $restorePay = $refunded > 0 && $refunded < $paid
                ? ServiceConstants::PAY_PARTIALLY_PAID
                : ($paid > 0 ? ServiceConstants::PAY_PAID : ServiceConstants::PAY_UNPAID);
            ServiceDb::update('svc_order', array(
                'pay_status' => $restorePay,
                'updated_at' => $now,
            ), '`id`=' . intval($order['id']));
        }
        ServiceSettlementService::unfreezeAfterRefundReject(intval($refund['order_id']));
        return self::getById($refundId);
    }
}
