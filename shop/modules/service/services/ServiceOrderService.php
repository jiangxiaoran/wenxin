<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceOrderService
{
    public static function genOrderNo()
    {
        return 'SO' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function getById($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_order` WHERE `id`=' . intval($id) . ' LIMIT 1');
    }

    public static function getByNo($orderNo)
    {
        return ServiceDb::fetchOne(
            "SELECT * FROM `svc_order` WHERE `order_no`='" . ServiceDb::escape($orderNo) . "' LIMIT 1"
        );
    }

    public static function listByUser($userId, $limit = 50)
    {
        return ServiceDb::fetchAll(
            'SELECT * FROM `svc_order` WHERE `user_id`=' . intval($userId)
            . ' ORDER BY `id` DESC LIMIT ' . intval($limit)
        );
    }

    public static function listAdmin($filters = array(), $limit = 100)
    {
        $sql = 'SELECT * FROM `svc_order` WHERE 1=1';
        if (!empty($filters['order_status']))
        {
            $sql .= " AND `order_status`='" . ServiceDb::escape($filters['order_status']) . "'";
        }
        $sql .= ' ORDER BY `id` DESC LIMIT ' . intval($limit);
        return ServiceDb::fetchAll($sql);
    }

    public static function listByTechnician($technicianId, $limit = 50)
    {
        return ServiceDb::fetchAll(
            'SELECT * FROM `svc_order` WHERE `technician_id`=' . intval($technicianId)
            . ' ORDER BY `id` DESC LIMIT ' . intval($limit)
        );
    }

    /**
     * M1：锁价下单。金额服务端按商品 base_price * quantity 计算。
     */
    public static function create($userId, $payload)
    {
        $userId = intval($userId);
        $serviceId = isset($payload['service_id']) ? intval($payload['service_id']) : 0;
        $qty = isset($payload['quantity']) ? floatval($payload['quantity']) : 1;
        if ($userId <= 0 || $serviceId <= 0 || $qty <= 0)
        {
            throw new ServiceException('参数无效', 'INVALID_ARGUMENT');
        }

        $item = ServiceCatalogService::getItem($serviceId, true);
        if (!$item)
        {
            throw new ServiceException('服务未上架', 'ITEM_NOT_ON_SALE');
        }
        if (intval($item['booking_enabled']) !== 1)
        {
            throw new ServiceException('该服务暂不可预约', 'BOOKING_DISABLED');
        }

        // M1 仅 FIXED
        if ($item['pricing_type'] !== ServiceConstants::PRICING_FIXED)
        {
            throw new ServiceException('MVP 仅支持固定价服务', 'PRICING_NOT_SUPPORTED');
        }

        $unitPrice = intval($item['base_price']);
        $payAmount = intval(round($unitPrice * $qty));
        if ($payAmount <= 0)
        {
            throw new ServiceException('订单金额无效', 'INVALID_AMOUNT');
        }

        $contactName = trim(isset($payload['contact_name']) ? $payload['contact_name'] : '');
        $contactMobile = trim(isset($payload['contact_mobile']) ? $payload['contact_mobile'] : '');
        if ($contactName === '' || $contactMobile === '')
        {
            throw new ServiceException('联系人与手机号必填', 'INVALID_ARGUMENT');
        }

        $address = isset($payload['address']) ? $payload['address'] : array();
        if (!is_array($address) || empty($address['detail']))
        {
            throw new ServiceException('服务地址必填', 'INVALID_ARGUMENT');
        }

        $apptDate = isset($payload['appointment_date']) ? strval($payload['appointment_date']) : '';
        $apptSlot = isset($payload['appointment_time_slot']) ? strval($payload['appointment_time_slot']) : '';
        if ($apptDate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $apptDate))
        {
            throw new ServiceException('预约日期无效', 'INVALID_ARGUMENT');
        }
        if ($apptSlot === '')
        {
            throw new ServiceException('请选择预约时段', 'INVALID_ARGUMENT');
        }
        if ($apptDate < date('Y-m-d'))
        {
            throw new ServiceException('预约日期不能早于今天', 'INVALID_ARGUMENT');
        }

        self::assertSlotCapacity($serviceId, $apptDate, $apptSlot);

        $now = ServiceDb::now();
        $orderNo = self::genOrderNo();
        $serviceSnapshot = array(
            'id'           => intval($item['id']),
            'service_code' => $item['service_code'],
            'service_name' => $item['service_name'],
            'pricing_type' => $item['pricing_type'],
            'base_price'   => $unitPrice,
        );
        $pricingSnapshot = array(
            'unit_price' => $unitPrice,
            'quantity'   => $qty,
            'pay_amount' => $payAmount,
            'currency'   => 'CNY_FEN',
        );

        ServiceDb::begin();
        try
        {
            $orderId = ServiceDb::insert('svc_order', array(
                'order_no'              => $orderNo,
                'user_id'               => $userId,
                'service_id'            => $serviceId,
                'service_name_snapshot' => $item['service_name'],
                'service_snapshot'      => json_encode($serviceSnapshot, JSON_UNESCAPED_UNICODE),
                'pricing_snapshot'      => json_encode($pricingSnapshot, JSON_UNESCAPED_UNICODE),
                'address_snapshot'      => json_encode($address, JSON_UNESCAPED_UNICODE),
                'contact_name'          => $contactName,
                'contact_mobile'        => $contactMobile,
                'appointment_date'      => $apptDate,
                'appointment_time_slot' => $apptSlot,
                'quantity'              => $qty,
                'price_amount'          => $payAmount,
                'discount_amount'       => 0,
                'pay_amount'            => $payAmount,
                'paid_amount'           => 0,
                'order_status'          => ServiceConstants::ORDER_PENDING_PAYMENT,
                'pay_status'            => ServiceConstants::PAY_UNPAID,
                'fulfillment_status'    => ServiceConstants::FULFILL_NOT_STARTED,
                'dispatch_mode'         => $item['dispatch_mode'] ? $item['dispatch_mode'] : ServiceConstants::DISPATCH_MANUAL,
                'user_remark'           => isset($payload['user_remark']) ? strval($payload['user_remark']) : null,
                'created_at'            => $now,
                'updated_at'            => $now,
            ));

            ServiceLogService::status($orderId, 'order_status', null, ServiceConstants::ORDER_PENDING_PAYMENT, 'USER', $userId, 'create');
            ServiceLogService::op('order', $orderId, 'CREATE', 'USER', $userId, array('pay_amount' => $payAmount));

            $payment = ServicePaymentAdapter::createPayment($orderId, $userId, $payAmount, ServiceConstants::PAY_TYPE_ORDER);

            ServiceDb::commit();
            $order = self::getById($orderId);
            return array('order' => $order, 'payment' => $payment);
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
    }

    /**
     * 按报价下单（家乡「装修整装」等先量房后报价的服务）：金额由后台报价决定，不按服务项目单价计算。
     * 仅服务端调用（不开放给前端接口）；服务项目只需未删除、未停用（可为下架状态，避免出现在普通服务列表里被直接预约）。
     * 之后的支付、派单、履约、完工确认、结算与普通订单完全一致。
     *
     * @param array $payload contact_name, contact_mobile, address(array, detail 必填), appointment_date(Y-m-d), appointment_time_slot, user_remark, quote_title
     */
    public static function createQuoted($userId, $serviceId, $amountFen, $payload, $operatorType = 'ADMIN', $operatorId = 0)
    {
        $userId = intval($userId);
        $amountFen = intval($amountFen);
        $item = ServiceCatalogService::getItem($serviceId, false);
        if ($userId <= 0 || !$item || $item['status'] === ServiceConstants::ITEM_DISABLED)
        {
            throw new ServiceException('报价服务项目无效', 'INVALID_ARGUMENT');
        }
        if ($amountFen <= 0)
        {
            throw new ServiceException('报价金额无效', 'INVALID_AMOUNT');
        }
        $contactName = trim(isset($payload['contact_name']) ? strval($payload['contact_name']) : '');
        $contactMobile = trim(isset($payload['contact_mobile']) ? strval($payload['contact_mobile']) : '');
        $address = isset($payload['address']) ? $payload['address'] : array();
        if ($contactName === '' || $contactMobile === '' || !is_array($address) || empty($address['detail']))
        {
            throw new ServiceException('联系人、手机号、服务地址必填', 'INVALID_ARGUMENT');
        }
        $apptDate = isset($payload['appointment_date']) ? strval($payload['appointment_date']) : '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $apptDate))
        {
            $apptDate = date('Y-m-d', time() + 86400);
        }
        $apptSlot = isset($payload['appointment_time_slot']) && $payload['appointment_time_slot'] !== '' ? strval($payload['appointment_time_slot']) : '全天';
        $title = isset($payload['quote_title']) && $payload['quote_title'] !== '' ? strval($payload['quote_title']) : $item['service_name'];

        $now = ServiceDb::now();
        $orderNo = self::genOrderNo();
        $serviceSnapshot = array(
            'id' => intval($item['id']), 'service_code' => $item['service_code'], 'service_name' => $item['service_name'],
            'pricing_type' => 'QUOTED', 'base_price' => $amountFen, 'quote_title' => $title,
        );
        $pricingSnapshot = array('unit_price' => $amountFen, 'quantity' => 1, 'pay_amount' => $amountFen, 'currency' => 'CNY_FEN', 'quoted' => true);

        ServiceDb::begin();
        try
        {
            $orderId = ServiceDb::insert('svc_order', array(
                'order_no'              => $orderNo,
                'user_id'               => $userId,
                'service_id'            => intval($item['id']),
                'service_name_snapshot' => $title,
                'service_snapshot'      => json_encode($serviceSnapshot, JSON_UNESCAPED_UNICODE),
                'pricing_snapshot'      => json_encode($pricingSnapshot, JSON_UNESCAPED_UNICODE),
                'address_snapshot'      => json_encode($address, JSON_UNESCAPED_UNICODE),
                'contact_name'          => $contactName,
                'contact_mobile'        => $contactMobile,
                'appointment_date'      => $apptDate,
                'appointment_time_slot' => $apptSlot,
                'quantity'              => 1,
                'price_amount'          => $amountFen,
                'discount_amount'       => 0,
                'pay_amount'            => $amountFen,
                'paid_amount'           => 0,
                'order_status'          => ServiceConstants::ORDER_PENDING_PAYMENT,
                'pay_status'            => ServiceConstants::PAY_UNPAID,
                'fulfillment_status'    => ServiceConstants::FULFILL_NOT_STARTED,
                'dispatch_mode'         => ServiceConstants::DISPATCH_MANUAL,
                'user_remark'           => isset($payload['user_remark']) ? strval($payload['user_remark']) : null,
                'created_at'            => $now,
                'updated_at'            => $now,
            ));
            ServiceLogService::status($orderId, 'order_status', null, ServiceConstants::ORDER_PENDING_PAYMENT, $operatorType, intval($operatorId), 'create_quoted');
            ServiceLogService::op('order', $orderId, 'CREATE_QUOTED', $operatorType, intval($operatorId), array('pay_amount' => $amountFen, 'user_id' => $userId));
            $payment = ServicePaymentAdapter::createPayment($orderId, $userId, $amountFen, ServiceConstants::PAY_TYPE_ORDER);
            ServiceDb::commit();
            return array('order' => self::getById($orderId), 'payment' => $payment);
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
    }

    /**
     * 简单时段容量：同服务 + 同日 + 同时段，未取消订单数不超过配置上限。
     */
    public static function assertSlotCapacity($serviceId, $apptDate, $apptSlot)
    {
        $max = ServiceBootstrap::maxOrdersPerSlot();
        $sql = 'SELECT COUNT(*) AS c FROM `svc_order` WHERE `service_id`=' . intval($serviceId)
            . " AND `appointment_date`='" . ServiceDb::escape($apptDate) . "'"
            . " AND `appointment_time_slot`='" . ServiceDb::escape($apptSlot) . "'"
            . " AND `order_status`<>'" . ServiceConstants::ORDER_CANCELLED . "'";
        $row = ServiceDb::fetchOne($sql);
        $cnt = $row ? intval($row['c']) : 0;
        if ($cnt >= $max)
        {
            throw new ServiceException('该时段预约已满，请换其他时段', 'SLOT_FULL');
        }
    }

    public static function cancelByUser($userId, $orderId)
    {
        $order = self::getById($orderId);
        if (!$order || intval($order['user_id']) !== intval($userId))
        {
            throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
        }
        // M1：用户仅可取消待支付单；已支付退款走 M3
        if ($order['order_status'] !== ServiceConstants::ORDER_PENDING_PAYMENT
            || $order['pay_status'] !== ServiceConstants::PAY_UNPAID)
        {
            throw new ServiceException('已支付订单请联系客服处理，暂不支持自助取消', 'INVALID_STATUS');
        }
        $from = $order['order_status'];
        $now = ServiceDb::now();
        ServiceDb::begin();
        try
        {
            ServiceDb::update('svc_order', array(
                'order_status' => ServiceConstants::ORDER_CANCELLED,
                'canceled_at'  => $now,
                'updated_at'   => $now,
            ), '`id`=' . intval($orderId));
            ServiceDb::query(
                "UPDATE `svc_payment` SET `status`='CLOSED', `updated_at`='" . ServiceDb::escape($now) . "'"
                . ' WHERE `order_id`=' . intval($orderId) . " AND `status`='PENDING'"
            );
            ServiceLogService::status($orderId, 'order_status', $from, ServiceConstants::ORDER_CANCELLED, 'USER', $userId, 'cancel');
            ServiceLogService::op('order', $orderId, 'CANCEL', 'USER', $userId, null);
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
        return self::getById($orderId);
    }

    public static function assertOwnedByUser($order, $userId)
    {
        if (!$order || intval($order['user_id']) !== intval($userId))
        {
            throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
        }
    }

    /** API 展示字段（分→元字符串，不改变库内分） */
    public static function present($order)
    {
        if (!$order)
        {
            return $order;
        }
        $order['pay_amount_yuan'] = number_format(intval($order['pay_amount']) / 100, 2, '.', '');
        $order['paid_amount_yuan'] = number_format(intval($order['paid_amount']) / 100, 2, '.', '');
        $order['price_amount_yuan'] = number_format(intval($order['price_amount']) / 100, 2, '.', '');
        $due = max(0, intval($order['pay_amount']) - intval($order['paid_amount']));
        $order['due_amount'] = $due;
        $order['due_amount_yuan'] = number_format($due / 100, 2, '.', '');
        $addr = json_decode(isset($order['address_snapshot']) ? $order['address_snapshot'] : '', true);
        $order['address_detail'] = (is_array($addr) && !empty($addr['detail'])) ? $addr['detail'] : '';
        $pay = ServiceDb::fetchOne(
            'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($order['id'])
            . " AND `status`='PENDING' ORDER BY `id` DESC LIMIT 1"
        );
        $order['pending_payment_no'] = $pay ? $pay['payment_no'] : '';
        $order['pending_payment_type'] = $pay ? $pay['payment_type'] : '';
        $order['pending_payment_amount'] = $pay ? intval($pay['amount']) : 0;
        $order['pending_payment_amount_yuan'] = $pay
            ? number_format(intval($pay['amount']) / 100, 2, '.', '')
            : '0.00';
        $refunded = isset($order['refund_amount']) ? intval($order['refund_amount']) : 0;
        $order['refund_amount_yuan'] = number_format($refunded / 100, 2, '.', '');
        $order['pay_status_label'] = self::payStatusLabel(isset($order['pay_status']) ? $order['pay_status'] : '');
        $order['status_label'] = self::orderDisplayLabel($order);
        $fs = isset($order['fulfillment_status']) ? $order['fulfillment_status'] : '';
        $order['fulfillment_status_label'] = self::fulfillmentStatusLabel($fs);
        $tid = isset($order['technician_id']) ? intval($order['technician_id']) : 0;
        $order['tech_accepted'] = ($tid > 0)
            ? self::hasAcceptedAfterAssign(intval($order['id']), $tid)
            : false;
        $order['tech_stage'] = self::techStage($order);
        $order['tech_stage_label'] = self::techStageLabel($order['tech_stage']);
        $order['tech_next_actions'] = self::techNextActions($order);
        $pendingRefund = ServiceDb::fetchOne(
            'SELECT `id`,`refund_no`,`status`,`amount`,`created_at` FROM `svc_refund` WHERE `order_id`=' . intval($order['id'])
            . " AND `status`='" . ServiceConstants::REFUND_PENDING . "' ORDER BY `id` DESC LIMIT 1"
        );
        $order['pending_refund'] = $pendingRefund ? $pendingRefund : null;
        $lastRefund = ServiceDb::fetchOne(
            'SELECT `id`,`refund_no`,`status`,`amount`,`success_at`,`created_at` FROM `svc_refund` WHERE `order_id`=' . intval($order['id'])
            . ' ORDER BY `id` DESC LIMIT 1'
        );
        if ($lastRefund)
        {
            $lastRefund['amount_yuan'] = number_format(intval($lastRefund['amount']) / 100, 2, '.', '');
            $lastRefund['status_label'] = self::refundStatusLabel($lastRefund['status']);
        }
        $order['last_refund'] = $lastRefund ? $lastRefund : null;
        return $order;
    }

    public static function payStatusLabel($payStatus)
    {
        $map = array(
            ServiceConstants::PAY_UNPAID         => '未支付',
            ServiceConstants::PAY_PARTIALLY_PAID => '部分支付',
            ServiceConstants::PAY_PAID           => '已支付',
            ServiceConstants::PAY_REFUNDING      => '退款中',
            ServiceConstants::PAY_REFUNDED       => '已退款',
        );
        return isset($map[$payStatus]) ? $map[$payStatus] : $payStatus;
    }

    public static function refundStatusLabel($status)
    {
        $map = array(
            ServiceConstants::REFUND_PENDING  => '待审核',
            ServiceConstants::REFUND_SUCCESS  => '退款成功',
            ServiceConstants::REFUND_REJECTED => '已拒绝',
            ServiceConstants::REFUND_FAILED   => '退款失败',
        );
        return isset($map[$status]) ? $map[$status] : $status;
    }

    /** 履约子状态（客户/技师详情展示，与 svc_order.fulfillment_status 一致） */
    public static function fulfillmentStatusLabel($fs)
    {
        $map = array(
            ServiceConstants::FULFILL_NOT_STARTED        => '等待技师确认接单',
            ServiceConstants::FULFILL_WAITING_ARRIVAL    => '技师已接单，待上门',
            ServiceConstants::FULFILL_EN_ROUTE           => '技师正在前往',
            ServiceConstants::FULFILL_ARRIVED            => '技师已到达',
            ServiceConstants::FULFILL_QUOTING            => '现场报价确认中',
            ServiceConstants::FULFILL_IN_PROGRESS        => '服务进行中',
            ServiceConstants::FULFILL_WAITING_CONFIRM    => '待您确认完工',
            ServiceConstants::FULFILL_COMPLETED          => '服务已完成',
        );
        return isset($map[$fs]) ? $map[$fs] : $fs;
    }

    /** 列表/详情展示用：支付退款态优先于履约主状态 */
    public static function orderDisplayLabel($order)
    {
        if (!empty($order['pay_status']))
        {
            if ($order['pay_status'] === ServiceConstants::PAY_REFUNDING)
            {
                return '退款审核中';
            }
            if ($order['pay_status'] === ServiceConstants::PAY_REFUNDED)
            {
                return '已退款';
            }
        }
        $st = isset($order['order_status']) ? $order['order_status'] : '';
        $map = array(
            ServiceConstants::ORDER_PENDING_PAYMENT  => '待支付',
            ServiceConstants::ORDER_PENDING_DISPATCH => '待派单',
            ServiceConstants::ORDER_ACCEPTED         => '已接单',
            ServiceConstants::ORDER_IN_SERVICE       => '服务中',
            ServiceConstants::ORDER_PENDING_CONFIRM    => '待确认',
            ServiceConstants::ORDER_COMPLETED          => '已完成',
            ServiceConstants::ORDER_CANCELLED          => '已取消',
        );
        return isset($map[$st]) ? $map[$st] : $st;
    }

    public static function presentList($rows)
    {
        $out = array();
        if (!is_array($rows))
        {
            return $out;
        }
        foreach ($rows as $row)
        {
            $out[] = self::present($row);
        }
        return $out;
    }

    /**
     * 技师工作台阶段（列表/详情 CTA 单一来源，与履约状态机对齐）
     * accept → depart → arrive → start → complete
     */
    /**
     * 当前派单周期内技师是否已点「确认接单」（以最近 ASSIGN/REASSIGN 为界）
     */
    public static function hasAcceptedAfterAssign($orderId, $technicianId)
    {
        $orderId = intval($orderId);
        $technicianId = intval($technicianId);
        if ($orderId <= 0 || $technicianId <= 0)
        {
            return false;
        }
        $lastAssign = ServiceDb::fetchOne(
            'SELECT `id` FROM `svc_dispatch_log` WHERE `order_id`=' . $orderId
            . " AND `action` IN ('ASSIGN','REASSIGN')"
            . ' ORDER BY `id` DESC LIMIT 1'
        );
        $sql = 'SELECT `id` FROM `svc_dispatch_log` WHERE `order_id`=' . $orderId
            . ' AND `technician_id`=' . $technicianId
            . " AND `action`='ACCEPT'";
        if ($lastAssign)
        {
            $sql .= ' AND `id`>' . intval($lastAssign['id']);
        }
        $sql .= ' LIMIT 1';
        $row = ServiceDb::fetchOne($sql);
        return $row ? true : false;
    }

    public static function techStage($order)
    {
        $os = isset($order['order_status']) ? $order['order_status'] : '';
        $fs = isset($order['fulfillment_status']) ? $order['fulfillment_status'] : '';
        $accepted = !empty($order['tech_accepted']);
        if ($os === ServiceConstants::ORDER_CANCELLED)
        {
            return 'cancelled';
        }
        if ($os === ServiceConstants::ORDER_COMPLETED || $fs === ServiceConstants::FULFILL_COMPLETED)
        {
            return 'done';
        }
        if ($os === ServiceConstants::ORDER_PENDING_CONFIRM || $fs === ServiceConstants::FULFILL_WAITING_CONFIRM)
        {
            return 'wait_confirm';
        }
        if ($fs === ServiceConstants::FULFILL_IN_PROGRESS)
        {
            return 'in_progress';
        }
        if ($fs === ServiceConstants::FULFILL_QUOTING)
        {
            return 'quoting';
        }
        if ($fs === ServiceConstants::FULFILL_ARRIVED)
        {
            return 'arrived';
        }
        if ($fs === ServiceConstants::FULFILL_EN_ROUTE)
        {
            return 'en_route';
        }
        if ($os === ServiceConstants::ORDER_ACCEPTED)
        {
            if (!$accepted)
            {
                return 'wait_accept';
            }
            return 'wait_depart';
        }
        if ($os === ServiceConstants::ORDER_IN_SERVICE)
        {
            if ($fs === ServiceConstants::FULFILL_NOT_STARTED
                || $fs === ServiceConstants::FULFILL_WAITING_ARRIVAL
                || $fs === '')
            {
                return $accepted ? 'wait_depart' : 'wait_accept';
            }
        }
        if ($fs === ServiceConstants::FULFILL_NOT_STARTED)
        {
            return $accepted ? 'wait_depart' : 'wait_accept';
        }
        if ($fs === ServiceConstants::FULFILL_WAITING_ARRIVAL)
        {
            return $accepted ? 'wait_depart' : 'wait_accept';
        }
        return 'other';
    }

    public static function techStageLabel($stage)
    {
        $map = array(
            'wait_accept'  => '待确认接单',
            'wait_depart'  => '已接单·待出发',
            'en_route'     => '前往客户途中',
            'arrived'      => '已到达·待开始',
            'quoting'      => '报价确认中',
            'in_progress'  => '服务中',
            'wait_confirm' => '待用户确认',
            'done'         => '已完成',
            'cancelled'    => '已取消',
            'other'        => '处理中',
        );
        return isset($map[$stage]) ? $map[$stage] : $stage;
    }

    /** @return string[] 技师端下一步可执行动作 */
    public static function techNextActions($order)
    {
        $stage = self::techStage($order);
        switch ($stage)
        {
            case 'wait_accept':
                return array('accept', 'reject');
            case 'wait_depart':
                return array('depart', 'reject');
            case 'en_route':
                return array('arrive');
            case 'arrived':
                return array('start', 'quote');
            case 'quoting':
                return array('quote');
            case 'in_progress':
                return array('complete');
            default:
                return array();
        }
    }
}
