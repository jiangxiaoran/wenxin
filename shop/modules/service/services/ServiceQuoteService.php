<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * M2 现场报价：标准增项 + 自主报价 + 上限校验 + 用户确认/拒绝 + 补差支付单
 */
class ServiceQuoteService
{
    public static function genQuoteNo()
    {
        return 'SQ' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function getById($id)
    {
        return ServiceDb::fetchOne('SELECT * FROM `svc_quote` WHERE `id`=' . intval($id) . ' LIMIT 1');
    }

    public static function getByNo($no)
    {
        return ServiceDb::fetchOne(
            "SELECT * FROM `svc_quote` WHERE `quote_no`='" . ServiceDb::escape($no) . "' LIMIT 1"
        );
    }

    public static function listItems($quoteId)
    {
        return ServiceDb::fetchAll(
            'SELECT * FROM `svc_quote_item` WHERE `quote_id`=' . intval($quoteId) . ' ORDER BY `id` ASC'
        );
    }

    public static function listAddonsForService($serviceId)
    {
        return ServiceDb::fetchAll(
            'SELECT * FROM `svc_addon` WHERE `service_id`=' . intval($serviceId)
            . " AND `status`='ENABLED' ORDER BY `sort_order` ASC, `id` ASC"
        );
    }

    public static function getQuoteRule($serviceId)
    {
        $rule = ServiceDb::fetchOne(
            'SELECT * FROM `svc_quote_rule` WHERE `service_id`=' . intval($serviceId)
            . " AND `status`='ACTIVE' LIMIT 1"
        );
        if ($rule)
        {
            return $rule;
        }
        // 默认：允许增项；自主报价关；确认必填；最多 3 次；60 分钟
        return array(
            'service_id'            => intval($serviceId),
            'adjustment_mode'       => ServiceConstants::QUOTE_MODE_NONE,
            'percentage_limit'      => null,
            'amount_limit'          => null,
            'allow_addon'           => 1,
            'allow_custom_quote'    => 0,
            'require_user_confirm'  => 1,
            'require_platform_audit'=> 0,
            'max_quote_times'       => 3,
            'quote_expire_minutes'  => 60,
        );
    }

    public static function pendingForOrder($orderId)
    {
        return ServiceDb::fetchOne(
            'SELECT * FROM `svc_quote` WHERE `order_id`=' . intval($orderId)
            . " AND `status`='" . ServiceConstants::QUOTE_PENDING . "' ORDER BY `id` DESC LIMIT 1"
        );
    }

    /**
     * 技师提交报价
     * $addonLines: array of {addon_id, quantity}
     * $customLines: array of {item_name, unit_price(分), quantity, description}
     */
    public static function submitByTech($technicianId, $orderId, $addonLines, $customLines, $reason = '')
    {
        $order = ServiceOrderService::getById($orderId);
        if (!$order || intval($order['technician_id']) !== intval($technicianId))
        {
            throw new ServiceException('无权操作该订单', 'FORBIDDEN');
        }
        if (!in_array($order['order_status'], array(
            ServiceConstants::ORDER_ACCEPTED,
            ServiceConstants::ORDER_IN_SERVICE,
        ), true))
        {
            throw new ServiceException('当前订单状态不可报价', 'INVALID_STATUS');
        }
        $item = ServiceCatalogService::getItem(intval($order['service_id']));
        if (!$item)
        {
            throw new ServiceException('服务项目不存在', 'ITEM_NOT_FOUND');
        }
        $quoteMode = isset($item['onsite_quote_enabled']) ? $item['onsite_quote_enabled'] : ServiceConstants::QUOTE_MODE_NONE;
        if ($quoteMode === ServiceConstants::QUOTE_MODE_NONE && intval($item['addon_enabled']) !== 1)
        {
            throw new ServiceException('该服务未开放现场调价', 'QUOTE_DISABLED');
        }

        $rule = self::getQuoteRule(intval($order['service_id']));
        $cnt = ServiceDb::fetchOne(
            'SELECT COUNT(*) AS c FROM `svc_quote` WHERE `order_id`=' . intval($orderId)
            . " AND `status` IN ('" . ServiceConstants::QUOTE_CONFIRMED . "','" . ServiceConstants::QUOTE_PENDING . "','" . ServiceConstants::QUOTE_REJECTED . "')"
        );
        $used = $cnt ? intval($cnt['c']) : 0;
        if ($used >= intval($rule['max_quote_times']))
        {
            throw new ServiceException('已达最大报价次数', 'QUOTE_LIMIT');
        }

        $pending = self::pendingForOrder($orderId);
        if ($pending)
        {
            // 新报价替代旧待确认
            ServiceDb::update('svc_quote', array(
                'status'     => ServiceConstants::QUOTE_REVOKED,
                'updated_at' => ServiceDb::now(),
            ), '`id`=' . intval($pending['id']));
        }

        if (!is_array($addonLines))
        {
            $addonLines = array();
        }
        if (!is_array($customLines))
        {
            $customLines = array();
        }
        if (!$addonLines && !$customLines)
        {
            throw new ServiceException('请至少添加一项增项或自主报价', 'EMPTY_QUOTE');
        }
        if ($customLines && !intval($rule['allow_custom_quote']) && $quoteMode === ServiceConstants::QUOTE_MODE_NONE)
        {
            throw new ServiceException('未开放自主报价', 'CUSTOM_DISABLED');
        }
        if ($customLines && !intval($rule['allow_custom_quote']))
        {
            // 服务开了调价模式也允许 custom；规则表可关
            if (!in_array($quoteMode, array(
                ServiceConstants::QUOTE_MODE_PERCENTAGE,
                ServiceConstants::QUOTE_MODE_FIXED_AMOUNT,
                ServiceConstants::QUOTE_MODE_BOTH,
            ), true))
            {
                throw new ServiceException('未开放自主报价', 'CUSTOM_DISABLED');
            }
        }

        $items = array();
        $addonAmount = 0;
        $customAmount = 0;

        foreach ($addonLines as $line)
        {
            $addonId = intval(isset($line['addon_id']) ? $line['addon_id'] : 0);
            $qty = floatval(isset($line['quantity']) ? $line['quantity'] : 1);
            if ($addonId <= 0 || $qty <= 0)
            {
                continue;
            }
            $addon = ServiceDb::fetchOne(
                'SELECT * FROM `svc_addon` WHERE `id`=' . $addonId
                . ' AND `service_id`=' . intval($order['service_id'])
                . " AND `status`='ENABLED' LIMIT 1"
            );
            if (!$addon)
            {
                throw new ServiceException('增项无效: ' . $addonId, 'INVALID_ADDON');
            }
            $unit = intval($addon['unit_price']);
            $amt = intval(round($unit * $qty));
            $addonAmount += $amt;
            $items[] = array(
                'item_type'   => ServiceConstants::QUOTE_ITEM_ADDON,
                'addon_id'    => $addonId,
                'item_name'   => $addon['addon_name'],
                'quantity'    => $qty,
                'unit_name'   => $addon['unit_name'],
                'unit_price'  => $unit,
                'amount'      => $amt,
                'description' => '',
            );
        }

        foreach ($customLines as $line)
        {
            $name = trim(strval(isset($line['item_name']) ? $line['item_name'] : ''));
            $unit = intval(isset($line['unit_price']) ? $line['unit_price'] : 0);
            $qty = floatval(isset($line['quantity']) ? $line['quantity'] : 1);
            $desc = trim(strval(isset($line['description']) ? $line['description'] : ''));
            if ($name === '' || $unit <= 0 || $qty <= 0)
            {
                throw new ServiceException('自主报价明细不完整', 'INVALID_CUSTOM');
            }
            $amt = intval(round($unit * $qty));
            $customAmount += $amt;
            $items[] = array(
                'item_type'   => ServiceConstants::QUOTE_ITEM_CUSTOM,
                'addon_id'    => null,
                'item_name'   => $name,
                'quantity'    => $qty,
                'unit_name'   => isset($line['unit_name']) ? $line['unit_name'] : '',
                'unit_price'  => $unit,
                'amount'      => $amt,
                'description' => $desc,
            );
        }

        if (!$items)
        {
            throw new ServiceException('报价明细为空', 'EMPTY_QUOTE');
        }

        $delta = $addonAmount + $customAmount;
        self::assertWithinLimit($order, $item, $rule, $delta, $customAmount);

        $verRow = ServiceDb::fetchOne(
            'SELECT MAX(`version`) AS v FROM `svc_quote` WHERE `order_id`=' . intval($orderId)
        );
        $version = ($verRow && $verRow['v']) ? (intval($verRow['v']) + 1) : 1;

        $origPay = intval($order['pay_amount']);
        $origPaid = intval($order['paid_amount']);
        $finalPay = $origPay + $delta;
        $remaining = max(0, $finalPay - $origPaid);
        $expireMin = max(5, intval($rule['quote_expire_minutes']));
        $now = ServiceDb::now();
        $expireAt = date('Y-m-d H:i:s', strtotime($now) + $expireMin * 60);

        $quoteType = ServiceConstants::QUOTE_TYPE_MIXED;
        if ($addonAmount > 0 && $customAmount === 0)
        {
            $quoteType = ServiceConstants::QUOTE_TYPE_ADDON;
        }
        else if ($addonAmount === 0 && $customAmount > 0)
        {
            $quoteType = ServiceConstants::QUOTE_TYPE_CUSTOM;
        }

        ServiceDb::begin();
        try
        {
            $qid = ServiceDb::insert('svc_quote', array(
                'quote_no'             => self::genQuoteNo(),
                'order_id'             => intval($orderId),
                'technician_id'        => intval($technicianId),
                'version'              => $version,
                'quote_type'           => $quoteType,
                'items_json'           => json_encode($items, JSON_UNESCAPED_UNICODE),
                'amount_delta'         => $delta,
                'final_pay_amount'     => $finalPay,
                'original_pay_amount'  => $origPay,
                'original_paid_amount' => $origPaid,
                'addon_amount'         => $addonAmount,
                'custom_amount'        => $customAmount,
                'remaining_payable'    => $remaining,
                'adjustment_reason'    => strval($reason),
                'status'               => ServiceConstants::QUOTE_PENDING,
                'expire_at'            => $expireAt,
                'created_at'           => $now,
                'updated_at'           => $now,
            ));
            foreach ($items as $it)
            {
                ServiceDb::insert('svc_quote_item', array(
                    'quote_id'        => $qid,
                    'item_type'       => $it['item_type'],
                    'addon_id'        => $it['addon_id'],
                    'item_name'       => $it['item_name'],
                    'quantity'        => $it['quantity'],
                    'unit_name'       => $it['unit_name'],
                    'unit_price'      => $it['unit_price'],
                    'amount'          => $it['amount'],
                    'description'     => $it['description'],
                    'evidence_images' => null,
                    'created_at'      => $now,
                ));
            }

            $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
            if ($ful)
            {
                ServiceDb::update('svc_fulfillment', array(
                    'status'     => ServiceConstants::FULFILL_QUOTING,
                    'updated_at' => $now,
                ), '`id`=' . intval($ful['id']));
            }
            ServiceDb::update('svc_order', array(
                'fulfillment_status' => ServiceConstants::FULFILL_QUOTING,
                'quote_status'       => ServiceConstants::QUOTE_PENDING,
                'updated_at'         => $now,
            ), '`id`=' . intval($orderId));

            ServiceLogService::op('quote', $qid, 'SUBMIT', 'TECH', $technicianId, array(
                'order_id' => $orderId,
                'delta'    => $delta,
                'remaining'=> $remaining,
            ));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }

        return self::present(self::getById($qid));
    }

    private static function assertWithinLimit($order, $item, $rule, $delta, $customAmount)
    {
        // 累计已确认 delta
        $sumRow = ServiceDb::fetchOne(
            'SELECT COALESCE(SUM(`amount_delta`),0) AS s FROM `svc_quote` WHERE `order_id`=' . intval($order['id'])
            . " AND `status`='" . ServiceConstants::QUOTE_CONFIRMED . "'"
        );
        $confirmedDelta = $sumRow ? intval($sumRow['s']) : 0;
        $totalDelta = $confirmedDelta + intval($delta);
        $base = max(1, intval($order['pay_amount'])); // 原单应付作基数
        $mode = isset($item['onsite_quote_enabled']) ? $item['onsite_quote_enabled'] : ServiceConstants::QUOTE_MODE_NONE;

        $pctLimit = isset($rule['percentage_limit']) && $rule['percentage_limit'] !== null
            ? floatval($rule['percentage_limit']) : null;
        $amtLimit = isset($rule['amount_limit']) && $rule['amount_limit'] !== null
            ? intval($rule['amount_limit']) : null;

        // 服务项目级模式兜底：PERCENTAGE 默认 30%、FIXED 默认 50000 分
        if ($mode === ServiceConstants::QUOTE_MODE_PERCENTAGE || $mode === ServiceConstants::QUOTE_MODE_BOTH)
        {
            if ($pctLimit === null)
            {
                $pctLimit = 0.30;
            }
        }
        if ($mode === ServiceConstants::QUOTE_MODE_FIXED_AMOUNT || $mode === ServiceConstants::QUOTE_MODE_BOTH)
        {
            if ($amtLimit === null)
            {
                $amtLimit = 50000;
            }
        }

        if ($pctLimit !== null && $pctLimit > 0)
        {
            $maxByPct = intval(floor($base * $pctLimit));
            if ($totalDelta > $maxByPct)
            {
                throw new ServiceException('累计调价超过比例上限', 'QUOTE_OVER_PERCENT');
            }
        }
        if ($amtLimit !== null && $amtLimit > 0 && $totalDelta > $amtLimit)
        {
            throw new ServiceException('累计调价超过金额上限', 'QUOTE_OVER_AMOUNT');
        }
        // 自主报价部分单独也受同一上限约束
        if ($customAmount > 0 && $amtLimit !== null && $amtLimit > 0 && intval($customAmount) > $amtLimit)
        {
            throw new ServiceException('自主报价超过金额上限', 'CUSTOM_OVER_AMOUNT');
        }
    }

    public static function confirmByUser($userId, $quoteId)
    {
        $quote = self::getById($quoteId);
        if (!$quote)
        {
            throw new ServiceException('报价不存在', 'QUOTE_NOT_FOUND');
        }
        $order = ServiceOrderService::getById(intval($quote['order_id']));
        ServiceOrderService::assertOwnedByUser($order, $userId);
        if ($quote['status'] !== ServiceConstants::QUOTE_PENDING)
        {
            throw new ServiceException('报价不是待确认状态', 'INVALID_STATUS');
        }
        if (!empty($quote['expire_at']) && strtotime($quote['expire_at']) < time())
        {
            ServiceDb::update('svc_quote', array(
                'status' => ServiceConstants::QUOTE_EXPIRED,
                'updated_at' => ServiceDb::now(),
            ), '`id`=' . intval($quoteId));
            throw new ServiceException('报价已过期', 'QUOTE_EXPIRED');
        }

        $now = ServiceDb::now();
        $remaining = intval($quote['remaining_payable']);
        $payment = null;

        ServiceDb::begin();
        try
        {
            ServiceDb::update('svc_quote', array(
                'status'       => ServiceConstants::QUOTE_CONFIRMED,
                'confirmed_at' => $now,
                'updated_at'   => $now,
            ), '`id`=' . intval($quoteId));

            $newPayAmount = intval($quote['final_pay_amount']);
            $orderPatch = array(
                'pay_amount'   => $newPayAmount,
                'price_amount' => $newPayAmount,
                'quote_status' => ServiceConstants::QUOTE_CONFIRMED,
                'updated_at'   => $now,
            );
            if ($remaining > 0)
            {
                $orderPatch['pay_status'] = ServiceConstants::PAY_PARTIALLY_PAID;
            }
            else
            {
                $orderPatch['pay_status'] = ServiceConstants::PAY_PAID;
            }
            ServiceDb::update('svc_order', $orderPatch, '`id`=' . intval($order['id']));

            if ($remaining > 0)
            {
                $payment = ServicePaymentAdapter::createPayment(
                    intval($order['id']),
                    intval($userId),
                    $remaining,
                    ServiceConstants::PAY_TYPE_SUPPLEMENT
                );
                ServiceDb::update('svc_quote', array(
                    'payment_id' => intval($payment['id']),
                    'updated_at' => $now,
                ), '`id`=' . intval($quoteId));
            }
            else
            {
                // 无补差：履约回到 ARRIVED，可开始服务
                $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($order['id']) . ' LIMIT 1');
                if ($ful && $ful['status'] === ServiceConstants::FULFILL_QUOTING)
                {
                    ServiceDb::update('svc_fulfillment', array(
                        'status' => ServiceConstants::FULFILL_ARRIVED,
                        'updated_at' => $now,
                    ), '`id`=' . intval($ful['id']));
                    ServiceDb::update('svc_order', array(
                        'fulfillment_status' => ServiceConstants::FULFILL_ARRIVED,
                        'updated_at' => $now,
                    ), '`id`=' . intval($order['id']));
                }
            }

            ServiceLogService::op('quote', $quoteId, 'CONFIRM', 'USER', $userId, array(
                'remaining' => $remaining,
            ));
            ServiceDb::commit();
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }

        return array(
            'quote'   => self::present(self::getById($quoteId)),
            'order'   => ServiceOrderService::present(ServiceOrderService::getById(intval($order['id']))),
            'payment' => $payment,
        );
    }

    public static function rejectByUser($userId, $quoteId, $reason = '')
    {
        $quote = self::getById($quoteId);
        if (!$quote)
        {
            throw new ServiceException('报价不存在', 'QUOTE_NOT_FOUND');
        }
        $order = ServiceOrderService::getById(intval($quote['order_id']));
        ServiceOrderService::assertOwnedByUser($order, $userId);
        if ($quote['status'] !== ServiceConstants::QUOTE_PENDING)
        {
            throw new ServiceException('报价不是待确认状态', 'INVALID_STATUS');
        }
        $now = ServiceDb::now();
        ServiceDb::update('svc_quote', array(
            'status'        => ServiceConstants::QUOTE_REJECTED,
            'rejected_at'   => $now,
            'reject_reason' => strval($reason),
            'updated_at'    => $now,
        ), '`id`=' . intval($quoteId));

        $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($order['id']) . ' LIMIT 1');
        if ($ful && $ful['status'] === ServiceConstants::FULFILL_QUOTING)
        {
            ServiceDb::update('svc_fulfillment', array(
                'status' => ServiceConstants::FULFILL_ARRIVED,
                'updated_at' => $now,
            ), '`id`=' . intval($ful['id']));
        }
        ServiceDb::update('svc_order', array(
            'fulfillment_status' => ServiceConstants::FULFILL_ARRIVED,
            'quote_status'       => ServiceConstants::QUOTE_REJECTED,
            'updated_at'         => $now,
        ), '`id`=' . intval($order['id']));

        ServiceLogService::op('quote', $quoteId, 'REJECT', 'USER', $userId, array('reason' => $reason));
        return self::present(self::getById($quoteId));
    }

    /** 补差支付成功后：恢复履约可开始 */
    public static function onSupplementPaid($orderId)
    {
        $now = ServiceDb::now();
        $ful = ServiceDb::fetchOne('SELECT * FROM `svc_fulfillment` WHERE `order_id`=' . intval($orderId) . ' LIMIT 1');
        if ($ful && in_array($ful['status'], array(ServiceConstants::FULFILL_QUOTING, ServiceConstants::FULFILL_ARRIVED), true))
        {
            ServiceDb::update('svc_fulfillment', array(
                'status' => ServiceConstants::FULFILL_ARRIVED,
                'updated_at' => $now,
            ), '`id`=' . intval($ful['id']));
        }
        ServiceDb::update('svc_order', array(
            'fulfillment_status' => ServiceConstants::FULFILL_ARRIVED,
            'updated_at'         => $now,
        ), '`id`=' . intval($orderId));
    }

    public static function present($quote)
    {
        if (!$quote)
        {
            return null;
        }
        $quote['items'] = self::listItems(intval($quote['id']));
        foreach (array(
            'original_pay_amount',
            'original_paid_amount',
            'amount_delta',
            'final_pay_amount',
            'remaining_payable',
            'addon_amount',
            'custom_amount',
        ) as $k)
        {
            if (isset($quote[$k]))
            {
                $quote[$k . '_yuan'] = number_format(intval($quote[$k]) / 100, 2, '.', '');
            }
        }
        foreach ($quote['items'] as &$it)
        {
            $it['unit_price_yuan'] = number_format(intval($it['unit_price']) / 100, 2, '.', '');
            $it['amount_yuan'] = number_format(intval($it['amount']) / 100, 2, '.', '');
        }
        unset($it);
        return $quote;
    }
}
