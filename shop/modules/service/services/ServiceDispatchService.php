<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceDispatchService
{
    /** 后台人工派单 */
    public static function assign($orderId, $technicianId, $adminId = 0)
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order)
        {
            throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
        }
        if ($order['order_status'] !== ServiceConstants::ORDER_PENDING_DISPATCH
            && $order['order_status'] !== ServiceConstants::ORDER_ACCEPTED)
        {
            // 允许改派：已接单也可 REASSIGN
            if ($order['order_status'] !== ServiceConstants::ORDER_IN_SERVICE)
            {
                // still allow PENDING_DISPATCH only mostly
            }
        }
        if ($order['pay_status'] !== ServiceConstants::PAY_PAID)
        {
            throw new ServiceException('订单未支付完成', 'NOT_PAID');
        }
        if ($order['order_status'] === ServiceConstants::ORDER_COMPLETED
            || $order['order_status'] === ServiceConstants::ORDER_CANCELLED)
        {
            throw new ServiceException('订单已结束', 'INVALID_STATUS');
        }

        ServiceTechnicianService::assertCanTakeOrder($technicianId, intval($order['service_id']));

        $from = $order['order_status'];
        $now = ServiceDb::now();
        ServiceDb::update('svc_order', array(
            'technician_id' => intval($technicianId),
            'order_status'  => ServiceConstants::ORDER_ACCEPTED,
            'updated_at'    => $now,
        ), '`id`=' . intval($orderId));

        // 有过技师绑定则记 REASSIGN，便于「技师是否已确认接单」以最近一次派单为界
        $assignAction = !empty($order['technician_id']) ? 'REASSIGN' : 'ASSIGN';
        ServiceDb::insert('svc_dispatch_log', array(
            'order_id'       => intval($orderId),
            'technician_id'  => intval($technicianId),
            'action'         => $assignAction,
            'operator_type'  => 'ADMIN',
            'operator_id'    => intval($adminId) > 0 ? intval($adminId) : null,
            'remark'         => 'manual assign',
            'created_at'     => $now,
        ));

        // 履约行：派单/改派一律回到「待确认接单」，避免脏状态跳过接单确认
        $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
        if ($ful)
        {
            ServiceDb::update('svc_fulfillment', array(
                'technician_id' => intval($technicianId),
                'status'        => ServiceConstants::FULFILL_NOT_STARTED,
                'updated_at'    => $now,
            ), '`id`=' . intval($ful['id']));
        }
        else
        {
            ServiceDb::insert('svc_fulfillment', array(
                'order_id'      => intval($orderId),
                'technician_id' => intval($technicianId),
                'status'        => ServiceConstants::FULFILL_NOT_STARTED,
                'created_at'    => $now,
                'updated_at'    => $now,
            ));
        }

        ServiceDb::update('svc_order', array(
            'fulfillment_status' => ServiceConstants::FULFILL_NOT_STARTED,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));

        ServiceLogService::status($orderId, 'order_status', $from, ServiceConstants::ORDER_ACCEPTED, 'ADMIN', $adminId, 'assign');
        ServiceLogService::op('order', $orderId, 'ASSIGN', 'ADMIN', $adminId, array('technician_id' => intval($technicianId)));

        try
        {
            ServiceNotifyService::onTechnicianAssigned(intval($orderId), intval($technicianId));
        }
        catch (Exception $notifyEx)
        {
            if (class_exists('Zero_Log'))
            {
                Zero_Log::log('svc_notify:' . $notifyEx->getMessage(), 'svc_notify', 'ERROR');
            }
        }

        return ServiceOrderService::getById($orderId);
    }

    public static function acceptByTechnician($technicianId, $orderId)
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order || intval($order['technician_id']) !== intval($technicianId))
        {
            throw new ServiceException('订单未派给该技师', 'NOT_YOUR_ORDER');
        }
        if ($order['order_status'] !== ServiceConstants::ORDER_ACCEPTED
            && $order['order_status'] !== ServiceConstants::ORDER_PENDING_DISPATCH)
        {
            throw new ServiceException('当前状态不可接单', 'INVALID_STATUS');
        }
        $now = ServiceDb::now();
        if ($order['order_status'] !== ServiceConstants::ORDER_ACCEPTED)
        {
            ServiceDb::update('svc_order', array(
                'order_status' => ServiceConstants::ORDER_ACCEPTED,
                'updated_at'   => $now,
            ), '`id`=' . intval($orderId));
            ServiceLogService::status(
                $orderId,
                'order_status',
                $order['order_status'],
                ServiceConstants::ORDER_ACCEPTED,
                'TECH',
                $technicianId,
                'accept'
            );
        }
        // 接单日志：仅统计「最近一次派单之后」；改派后必须重新确认接单
        $lastAssign = ServiceDb::fetchOne(
            'SELECT `id` FROM `svc_dispatch_log` WHERE `order_id`=' . intval($orderId)
            . " AND `action` IN ('ASSIGN','REASSIGN')"
            . ' ORDER BY `id` DESC LIMIT 1'
        );
        $acceptSql = 'SELECT `id` FROM `svc_dispatch_log` WHERE `order_id`=' . intval($orderId)
            . ' AND `technician_id`=' . intval($technicianId)
            . " AND `action`='ACCEPT'";
        if ($lastAssign)
        {
            $acceptSql .= ' AND `id`>' . intval($lastAssign['id']);
        }
        $acceptSql .= ' LIMIT 1';
        $hadAccept = ServiceDb::fetchOne($acceptSql);
        if (!$hadAccept)
        {
            ServiceDb::insert('svc_dispatch_log', array(
                'order_id'      => intval($orderId),
                'technician_id' => intval($technicianId),
                'action'        => 'ACCEPT',
                'operator_type' => 'TECH',
                'operator_id'   => intval($technicianId),
                'created_at'    => $now,
            ));
        }
        $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
        $fulStat = $ful ? $ful['status'] : $order['fulfillment_status'];
        // 派单后 / 改派后：确认接单必须落到 WAITING_ARRIVAL（幂等）
        if ($ful && (
            $fulStat === ServiceConstants::FULFILL_NOT_STARTED
            || ($fulStat === ServiceConstants::FULFILL_WAITING_ARRIVAL && !$hadAccept)
        ))
        {
            $fromFs = $fulStat;
            ServiceDb::update('svc_fulfillment', array(
                'status'     => ServiceConstants::FULFILL_WAITING_ARRIVAL,
                'updated_at' => $now,
            ), '`id`=' . intval($ful['id']));
            ServiceDb::update('svc_order', array(
                'fulfillment_status' => ServiceConstants::FULFILL_WAITING_ARRIVAL,
                'updated_at'         => $now,
            ), '`id`=' . intval($orderId));
            if ($fromFs !== ServiceConstants::FULFILL_WAITING_ARRIVAL)
            {
                ServiceLogService::status(
                    $orderId,
                    'fulfillment_status',
                    $fromFs,
                    ServiceConstants::FULFILL_WAITING_ARRIVAL,
                    'TECH',
                    $technicianId,
                    'accept'
                );
            }
        }
        else if (
            $ful
            && $order['fulfillment_status'] === ServiceConstants::FULFILL_NOT_STARTED
            && $ful['status'] !== ServiceConstants::FULFILL_NOT_STARTED
        )
        {
            ServiceDb::update('svc_order', array(
                'fulfillment_status' => $ful['status'],
                'updated_at'         => $now,
            ), '`id`=' . intval($orderId));
        }
        ServiceLogService::op('order', $orderId, 'TECH_ACCEPT', 'TECH', $technicianId, null);
        return ServiceOrderService::getById($orderId);
    }

    /** 技师拒单：回待派，清空技师绑定（人工再派） */
    public static function rejectByTechnician($technicianId, $orderId, $reason = '')
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order || intval($order['technician_id']) !== intval($technicianId))
        {
            throw new ServiceException('订单未派给该技师', 'NOT_YOUR_ORDER');
        }
        if ($order['order_status'] !== ServiceConstants::ORDER_ACCEPTED)
        {
            throw new ServiceException('仅已接单状态可拒单', 'INVALID_STATUS');
        }
        if ($order['fulfillment_status'] !== ServiceConstants::FULFILL_WAITING_ARRIVAL
            && $order['fulfillment_status'] !== ServiceConstants::FULFILL_NOT_STARTED)
        {
            throw new ServiceException('已上门不可拒单', 'INVALID_STATUS');
        }

        $from = $order['order_status'];
        $now = ServiceDb::now();
        ServiceDb::begin();
        try
        {
            ServiceDb::update('svc_order', array(
                'technician_id'      => null,
                'order_status'       => ServiceConstants::ORDER_PENDING_DISPATCH,
                'fulfillment_status' => ServiceConstants::FULFILL_NOT_STARTED,
                'updated_at'         => $now,
            ), '`id`=' . intval($orderId));

            $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
            if ($ful)
            {
                ServiceDb::query('DELETE FROM `svc_fulfillment` WHERE `id`=' . intval($ful['id']));
            }

            ServiceDb::insert('svc_dispatch_log', array(
                'order_id'      => intval($orderId),
                'technician_id' => intval($technicianId),
                'action'        => 'REJECT',
                'operator_type' => 'TECH',
                'operator_id'   => intval($technicianId),
                'remark'        => $reason !== '' ? strval($reason) : 'tech reject',
                'created_at'    => $now,
            ));
            ServiceLogService::status(
                $orderId,
                'order_status',
                $from,
                ServiceConstants::ORDER_PENDING_DISPATCH,
                'TECH',
                $technicianId,
                'reject'
            );
            ServiceLogService::op('order', $orderId, 'TECH_REJECT', 'TECH', $technicianId, array('reason' => $reason));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return ServiceOrderService::getById($orderId);
    }
}
