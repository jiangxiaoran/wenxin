<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceFulfillmentService
{
    private static function getOrderForTech($orderId, $technicianId)
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order || intval($order['technician_id']) !== intval($technicianId))
        {
            throw new ServiceException('无权操作该订单', 'FORBIDDEN');
        }
        return $order;
    }

    private static function getFulfillment($orderId)
    {
        $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
        if (!$ful)
        {
            throw new ServiceException('履约记录不存在，请先派单', 'FULFILLMENT_MISSING');
        }
        return $ful;
    }

    private static function assertFulStatus($ful, $allowed, $action)
    {
        if (!in_array($ful['status'], $allowed, true))
        {
            throw new ServiceException('当前履约状态不可' . $action, 'INVALID_STATUS');
        }
    }

    /** 出发上门：ACCEPTED + WAITING_ARRIVAL */
    public static function depart($technicianId, $orderId)
    {
        $order = self::getOrderForTech($orderId, $technicianId);
        if ($order['order_status'] !== ServiceConstants::ORDER_ACCEPTED
            && $order['order_status'] !== ServiceConstants::ORDER_IN_SERVICE)
        {
            throw new ServiceException('当前订单状态不可出发', 'INVALID_STATUS');
        }
        $ful = self::getFulfillment($orderId);
        self::assertFulStatus(
            $ful,
            array(ServiceConstants::FULFILL_WAITING_ARRIVAL),
            '出发'
        );
        $now = ServiceDb::now();
        ServiceDb::update('svc_fulfillment', array(
            'status'     => ServiceConstants::FULFILL_EN_ROUTE,
            'updated_at' => $now,
        ), '`id`=' . intval($ful['id']));
        ServiceDb::update('svc_order', array(
            'fulfillment_status' => ServiceConstants::FULFILL_EN_ROUTE,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
        ServiceLogService::status(
            $orderId,
            'fulfillment_status',
            $ful['status'],
            ServiceConstants::FULFILL_EN_ROUTE,
            'TECH',
            $technicianId,
            'depart'
        );
        ServiceLogService::op('order', $orderId, 'DEPART', 'TECH', $technicianId, null);
        return ServiceOrderService::getById($orderId);
    }

    public static function arrive($technicianId, $orderId)
    {
        $order = self::getOrderForTech($orderId, $technicianId);
        if ($order['order_status'] !== ServiceConstants::ORDER_ACCEPTED
            && $order['order_status'] !== ServiceConstants::ORDER_IN_SERVICE)
        {
            throw new ServiceException('当前订单状态不可到达', 'INVALID_STATUS');
        }
        $ful = self::getFulfillment($orderId);
        self::assertFulStatus(
            $ful,
            array(
                ServiceConstants::FULFILL_EN_ROUTE,
                ServiceConstants::FULFILL_WAITING_ARRIVAL,
                ServiceConstants::FULFILL_NOT_STARTED,
            ),
            '到达'
        );
        $now = ServiceDb::now();
        ServiceDb::update('svc_fulfillment', array(
            'status'     => ServiceConstants::FULFILL_ARRIVED,
            'arrived_at' => $now,
            'updated_at' => $now,
        ), '`id`=' . intval($ful['id']));
        ServiceDb::update('svc_order', array(
            'order_status'       => ServiceConstants::ORDER_IN_SERVICE,
            'fulfillment_status' => ServiceConstants::FULFILL_ARRIVED,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
        ServiceLogService::status($orderId, 'fulfillment_status', $ful['status'], ServiceConstants::FULFILL_ARRIVED, 'TECH', $technicianId, 'arrive');
        ServiceLogService::status($orderId, 'order_status', $order['order_status'], ServiceConstants::ORDER_IN_SERVICE, 'TECH', $technicianId, 'arrive');
        return ServiceOrderService::getById($orderId);
    }

    public static function start($technicianId, $orderId)
    {
        $order = self::getOrderForTech($orderId, $technicianId);
        if ($order['pay_status'] !== ServiceConstants::PAY_PAID)
        {
            throw new ServiceException('款项未结清，不能开始服务', 'NOT_PAID');
        }
        $pendingQuote = ServiceQuoteService::pendingForOrder($orderId);
        if ($pendingQuote)
        {
            throw new ServiceException('存在待确认报价，不能开始服务', 'QUOTE_PENDING');
        }
        $ful = self::getFulfillment($orderId);
        self::assertFulStatus(
            $ful,
            array(ServiceConstants::FULFILL_ARRIVED, ServiceConstants::FULFILL_QUOTING),
            '开始服务'
        );
        // QUOTING 且无待确认报价（已确认且已付清）允许开始
        if ($ful['status'] === ServiceConstants::FULFILL_QUOTING)
        {
            // 若仍在报价中且无 pending，视为已处理完
        }
        $now = ServiceDb::now();
        ServiceDb::update('svc_fulfillment', array(
            'status'     => ServiceConstants::FULFILL_IN_PROGRESS,
            'started_at' => $now,
            'updated_at' => $now,
        ), '`id`=' . intval($ful['id']));
        ServiceDb::update('svc_order', array(
            'order_status'       => ServiceConstants::ORDER_IN_SERVICE,
            'fulfillment_status' => ServiceConstants::FULFILL_IN_PROGRESS,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
        ServiceLogService::status($orderId, 'fulfillment_status', $ful['status'], ServiceConstants::FULFILL_IN_PROGRESS, 'TECH', $technicianId, 'start');
        return ServiceOrderService::getById($orderId);
    }

    public static function complete($technicianId, $orderId, $proofImages = array(), $remark = '')
    {
        $order = self::getOrderForTech($orderId, $technicianId);
        $ful = self::getFulfillment($orderId);
        self::assertFulStatus(
            $ful,
            array(ServiceConstants::FULFILL_IN_PROGRESS),
            '完成服务'
        );
        if (!is_array($proofImages) || count($proofImages) < 1)
        {
            throw new ServiceException('请至少上传一张完成凭证', 'PROOF_REQUIRED');
        }
        $now = ServiceDb::now();
        ServiceDb::update('svc_fulfillment', array(
            'status'          => ServiceConstants::FULFILL_WAITING_CONFIRM,
            'completed_at'    => $now,
            'proof_images'    => json_encode($proofImages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'complete_remark' => strval($remark),
            'updated_at'      => $now,
        ), '`id`=' . intval($ful['id']));
        ServiceDb::update('svc_order', array(
            'order_status'       => ServiceConstants::ORDER_PENDING_CONFIRM,
            'fulfillment_status' => ServiceConstants::FULFILL_WAITING_CONFIRM,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
        ServiceLogService::status($orderId, 'order_status', $order['order_status'], ServiceConstants::ORDER_PENDING_CONFIRM, 'TECH', $technicianId, 'complete');
        ServiceLogService::status($orderId, 'fulfillment_status', $ful['status'], ServiceConstants::FULFILL_WAITING_CONFIRM, 'TECH', $technicianId, 'complete');
        return ServiceOrderService::getById($orderId);
    }

    public static function confirmByUser($userId, $orderId)
    {
        $order = ServiceOrderService::getById($orderId);
        ServiceOrderService::assertOwnedByUser($order, $userId);
        if ($order['order_status'] !== ServiceConstants::ORDER_PENDING_CONFIRM)
        {
            throw new ServiceException('当前不可确认完成', 'INVALID_STATUS');
        }
        $ful = self::getFulfillment($orderId);
        $now = ServiceDb::now();
        ServiceDb::update('svc_fulfillment', array(
            'status'            => ServiceConstants::FULFILL_COMPLETED,
            'user_confirmed_at' => $now,
            'updated_at'        => $now,
        ), '`id`=' . intval($ful['id']));
        ServiceDb::update('svc_order', array(
            'order_status'       => ServiceConstants::ORDER_COMPLETED,
            'fulfillment_status' => ServiceConstants::FULFILL_COMPLETED,
            'completed_at'       => $now,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
        ServiceLogService::status($orderId, 'order_status', $order['order_status'], ServiceConstants::ORDER_COMPLETED, 'USER', $userId, 'confirm');
        ServiceLogService::status($orderId, 'fulfillment_status', $ful['status'], ServiceConstants::FULFILL_COMPLETED, 'USER', $userId, 'confirm');
        // M3：完成后结算入账
        try
        {
            ServiceSettlementService::createOnOrderCompleted($orderId);
        }
        catch (Exception $e)
        {
            // 结算失败不回滚订单完成；记日志待补偿
            ServiceLogService::op('settlement', $orderId, 'SETTLE_FAIL', 'SYSTEM', 0, array(
                'err' => $e->getMessage(),
            ));
        }
        return ServiceOrderService::getById($orderId);
    }

    /** 超时自动确认（auto_confirm_hours>0） */
    public static function autoConfirmDue()
    {
        $hours = ServiceBootstrap::autoConfirmHours();
        if ($hours <= 0)
        {
            return array('enabled' => false, 'count' => 0);
        }
        $deadline = date('Y-m-d H:i:s', time() - $hours * 3600);
        $rows = ServiceDb::fetchAll(
            "SELECT o.id, o.user_id FROM `svc_order` o"
            . " INNER JOIN `svc_fulfillment` f ON f.order_id=o.id"
            . " WHERE o.order_status='" . ServiceConstants::ORDER_PENDING_CONFIRM . "'"
            . " AND f.completed_at IS NOT NULL AND f.completed_at<='" . ServiceDb::escape($deadline) . "'"
            . " LIMIT 100"
        );
        $n = 0;
        foreach ($rows as $r)
        {
            try
            {
                self::confirmByUser(intval($r['user_id']), intval($r['id']));
                ServiceLogService::op('order', intval($r['id']), 'AUTO_CONFIRM', 'SYSTEM', 0, null);
                $n++;
            }
            catch (Exception $e)
            {
                // continue
            }
        }
        return array('enabled' => true, 'count' => $n);
    }
}
