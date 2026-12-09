<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * M3 结算：用户确认完成后生成结算单并入账技师钱包。
 * 可分佣 = 已付 − 已退；技师应得 = 可分佣 × commission_value（PERCENT）
 */
class ServiceSettlementService
{
    public static function genNo()
    {
        return 'SS' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function getByOrderId($orderId)
    {
        return ServiceDb::fetchOne(
            'SELECT * FROM `svc_settlement` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1'
        );
    }

    public static function createOnOrderCompleted($orderId)
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order || $order['order_status'] !== ServiceConstants::ORDER_COMPLETED)
        {
            throw new ServiceException('订单未完成，不可结算', 'INVALID_STATUS');
        }
        if (!intval($order['technician_id']))
        {
            throw new ServiceException('无技师，跳过结算', 'NO_TECH');
        }
        $exist = self::getByOrderId($orderId);
        if ($exist)
        {
            return $exist;
        }

        $item = ServiceCatalogService::getItem(intval($order['service_id']));
        $commissionType = $item && !empty($item['commission_type']) ? $item['commission_type'] : 'PERCENT';
        $commissionValue = $item && isset($item['commission_value']) ? floatval($item['commission_value']) : 0.70;
        if ($commissionValue < 0)
        {
            $commissionValue = 0;
        }
        if ($commissionValue > 1 && $commissionType === 'PERCENT')
        {
            // 兼容误填 70 表示 70%
            if ($commissionValue <= 100)
            {
                $commissionValue = $commissionValue / 100.0;
            }
        }

        $paid = intval($order['paid_amount']);
        $refunded = isset($order['refund_amount']) ? intval($order['refund_amount']) : 0;
        $base = max(0, $paid - $refunded);
        if ($commissionType === 'PERCENT')
        {
            $settle = intval(floor($base * $commissionValue));
        }
        else
        {
            $settle = min($base, intval($commissionValue));
        }
        $platform = $base - $settle;
        $now = ServiceDb::now();

        ServiceDb::begin();
        try
        {
            $sid = ServiceDb::insert('svc_settlement', array(
                'settlement_no'       => self::genNo(),
                'order_id'            => intval($orderId),
                'technician_id'       => intval($order['technician_id']),
                'order_paid_amount'   => $paid,
                'refund_amount'       => $refunded,
                'commission_type'     => $commissionType,
                'commission_value'    => $commissionValue,
                'settle_amount'       => $settle,
                'platform_amount'     => $platform,
                'status'              => ServiceConstants::SETTLE_SETTLED,
                'settled_at'          => $now,
                'created_at'          => $now,
                'updated_at'          => $now,
            ));
            if ($settle > 0)
            {
                ServiceWalletService::credit(
                    intval($order['technician_id']),
                    $settle,
                    ServiceConstants::LEDGER_SETTLE_IN,
                    'settlement',
                    $sid,
                    '订单结算入账 ' . $order['order_no']
                );
            }
            ServiceLogService::op('settlement', $sid, 'SETTLE', 'SYSTEM', 0, array(
                'order_id' => $orderId,
                'settle'   => $settle,
            ));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getByOrderId($orderId);
    }

    public static function freezeForRefund($orderId, $reason = '')
    {
        $s = self::getByOrderId($orderId);
        if (!$s || $s['status'] !== ServiceConstants::SETTLE_SETTLED)
        {
            return $s;
        }
        ServiceDb::update('svc_settlement', array(
            'status'        => ServiceConstants::SETTLE_FROZEN,
            'freeze_reason' => strval($reason),
            'updated_at'    => ServiceDb::now(),
        ), '`id`=' . intval($s['id']));
        return self::getByOrderId($orderId);
    }

    /** 退款申请被拒绝：解冻结算单 */
    public static function unfreezeAfterRefundReject($orderId)
    {
        $s = self::getByOrderId($orderId);
        if (!$s || $s['status'] !== ServiceConstants::SETTLE_FROZEN)
        {
            return $s;
        }
        ServiceDb::update('svc_settlement', array(
            'status'        => ServiceConstants::SETTLE_SETTLED,
            'freeze_reason' => '',
            'updated_at'    => ServiceDb::now(),
        ), '`id`=' . intval($s['id']));
        return self::getByOrderId($orderId);
    }

    /** 退款成功后按新基数重算并冲正差额（从钱包扣回） */
    public static function recalcAfterRefund($orderId)
    {
        $s = self::getByOrderId($orderId);
        if (!$s)
        {
            return null;
        }
        $order = ServiceOrderService::getById($orderId);
        $paid = intval($order['paid_amount']);
        $refunded = isset($order['refund_amount']) ? intval($order['refund_amount']) : 0;
        $base = max(0, $paid - $refunded);
        $cv = floatval($s['commission_value']);
        $newSettle = ($s['commission_type'] === 'PERCENT')
            ? intval(floor($base * $cv))
            : min($base, intval($cv));
        $oldSettle = intval($s['settle_amount']);
        $diff = $oldSettle - $newSettle; // 正数=需从技师扣回
        $now = ServiceDb::now();
        ServiceDb::update('svc_settlement', array(
            'order_paid_amount' => $paid,
            'refund_amount'     => $refunded,
            'settle_amount'     => $newSettle,
            'platform_amount'   => $base - $newSettle,
            'status'            => ($diff > 0 ? ServiceConstants::SETTLE_REVERSED : ServiceConstants::SETTLE_SETTLED),
            'updated_at'        => $now,
        ), '`id`=' . intval($s['id']));
        if ($diff > 0)
        {
            ServiceWalletService::credit(
                intval($s['technician_id']),
                -$diff,
                ServiceConstants::LEDGER_REFUND_CLAWBACK,
                'refund',
                intval($orderId),
                '退款冲正结算'
            );
        }
        return self::getByOrderId($orderId);
    }
}
