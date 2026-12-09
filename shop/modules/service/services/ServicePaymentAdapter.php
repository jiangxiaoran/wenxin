<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 支付适配层：服务侧支付单 + 幂等入账。
 * 真实渠道：商城支付成功后回调 handleChannelNotify。
 * MVP：mock_pay=true 时可 mockPaySuccess（仅本机/测站）。
 */
class ServicePaymentAdapter
{
    public static function genPaymentNo()
    {
        return 'SP' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
    }

    public static function createPayment($orderId, $userId, $amount, $paymentType)
    {
        $amount = intval($amount);
        if ($amount <= 0)
        {
            throw new ServiceException('支付金额无效', 'INVALID_AMOUNT');
        }
        $now = ServiceDb::now();
        $paymentNo = self::genPaymentNo();
        $id = ServiceDb::insert('svc_payment', array(
            'payment_no'   => $paymentNo,
            'order_id'     => intval($orderId),
            'user_id'      => intval($userId),
            'payment_type' => $paymentType,
            'amount'       => $amount,
            'status'       => 'PENDING',
            'mall_trade_no'=> $paymentNo,
            'created_at'   => $now,
            'updated_at'   => $now,
        ));
        $pay = ServiceDb::fetchOne('SELECT * FROM `svc_payment` WHERE `id`=' . intval($id));
        // 同步创建商城支付交易（order_id=SP…），供现网收银台/回调复用
        try
        {
            self::ensureMallTrade($pay);
        }
        catch (Exception $e)
        {
            // 本机无 pay 模块时不阻断 mock；真实支付 prepare 会再次 ensure
            if (class_exists('Zero_Log', false))
            {
                Zero_Log::log('svc_ensure_mall_trade:' . $e->getMessage(), Zero_Log::ERROR, 'svc_payment');
            }
        }
        return self::getByNo($paymentNo);
    }

    /**
     * 支付挂靠店：与现网商城收银一致（非后台可配项，见 mvp.json）。
     * 优先 mvp.pay_platform_store_id（生产 P 平台自营店 14）+ shop_store_base.user_id；
     * 未配 seller 或 store 无效时，按已启用的 default_payment_channel_code 反查 payment_channel。
     *
     * @return array 0=>store_id, 1=>seller user_id
     */
    public static function resolvePayPlatformStore()
    {
        $cfg = ServiceBootstrap::config();
        $cfgStoreId = isset($cfg['pay_platform_store_id']) ? intval($cfg['pay_platform_store_id']) : 0;
        $cfgSellerId = isset($cfg['pay_platform_seller_id']) ? intval($cfg['pay_platform_seller_id']) : 0;
        $channelCode = !empty($cfg['default_payment_channel_code'])
            ? strval($cfg['default_payment_channel_code'])
            : 'wx_native';

        if ($cfgStoreId > 0)
        {
            $store = ServiceDb::fetchOne(
                'SELECT `store_id`,`user_id` FROM `shop_store_base` WHERE `store_id`=' . intval($cfgStoreId) . ' LIMIT 1'
            );
            if ($store)
            {
                $sellerId = ($cfgSellerId > 0) ? $cfgSellerId : intval($store['user_id']);
                return array(intval($store['store_id']), $sellerId);
            }
        }

        $escCh = ServiceDb::escape($channelCode);
        $viaPay = ServiceDb::fetchOne(
            'SELECT b.`store_id`, b.`user_id` FROM `payment_channel` c'
            . ' INNER JOIN `shop_store_base` b ON b.`store_id`=c.`store_id`'
            . " WHERE c.`payment_channel_code`='" . $escCh . "' AND c.`payment_channel_enable`=1"
            . ' ORDER BY b.`store_is_selfsupport` DESC, b.`store_id` ASC LIMIT 1'
        );
        if ($viaPay)
        {
            return array(intval($viaPay['store_id']), intval($viaPay['user_id']));
        }

        $self = ServiceDb::fetchOne(
            'SELECT `store_id`,`user_id` FROM `shop_store_base`'
            . ' WHERE `store_is_selfsupport`=1 AND `store_is_open`=1'
            . ' ORDER BY `store_id` ASC LIMIT 1'
        );
        if ($self)
        {
            return array(intval($self['store_id']), intval($self['user_id']));
        }

        $min = ServiceDb::fetchOne('SELECT `store_id`,`user_id` FROM `shop_store_base` ORDER BY `store_id` ASC LIMIT 1');
        if ($min)
        {
            return array(intval($min['store_id']), intval($min['user_id']));
        }
        return array(0, 0);
    }

    /**
     * 在 pay_consume_trade 落一条上门服务交易：
     * - order_id = payment_no（SP…）
     * - 金额单位：元（商城约定）
     * - trade_type_id = TRADE_TYPE_OTHER，避免走购物 setPaidYes
     */
    public static function ensureMallTrade($payment)
    {
        if (!$payment || empty($payment['payment_no']))
        {
            return null;
        }
        if (!class_exists('Consume_TradeModel', false))
        {
            // 尝试加载（shop/account 同 ROOT 场景）
            if (defined('ROOT_PATH') && is_file(ROOT_PATH . '/account/modules/pay/models/Consume/TradeModel.php'))
            {
                // 由框架自动加载；此处仅探测
            }
            if (!class_exists('Consume_TradeModel'))
            {
                return null;
            }
        }
        $paymentNo = strval($payment['payment_no']);
        $tradeModel = Consume_TradeModel::getInstance();
        $exist = $tradeModel->findOne(array('order_id' => $paymentNo));
        if ($exist)
        {
            return $exist;
        }
        list($storeId, $sellerId) = self::resolvePayPlatformStore();
        $yuan = round(intval($payment['amount']) / 100, 2);
        $time = time();
        $tradeTypeOther = 1215;
        $paidNo = 3010;
        $waitPay = 2010;
        if (class_exists('StateCode'))
        {
            $tradeTypeOther = StateCode::TRADE_TYPE_OTHER;
            $paidNo = StateCode::ORDER_PAID_STATE_NO;
            $waitPay = StateCode::ORDER_STATE_WAIT_PAY;
        }
        $row = array(
            'order_id'                    => $paymentNo,
            'buyer_id'                    => intval($payment['user_id']),
            'seller_id'                   => $sellerId,
            'store_id'                    => $storeId,
            'chain_id'                    => 0,
            'order_state_id'              => $waitPay,
            'trade_is_paid'               => $paidNo,
            'trade_type_id'               => $tradeTypeOther,
            'payment_channel_id'          => 0,
            'app_id'                      => 0,
            'server_id'                   => 0,
            'trade_mode_id'               => 1,
            'order_payment_amount'        => $yuan,
            'order_commission_fee'        => 0,
            'trade_payment_amount'        => $yuan,
            'trade_payment_money'         => 0,
            'trade_payment_recharge_card' => 0,
            'trade_payment_points'        => 0,
            'trade_payment_credit'        => 0,
            'trade_payment_redpack'       => 0,
            'trade_discount'              => 0,
            'trade_amount'                => $yuan,
            'trade_date'                  => date('Y-m-d', $time),
            'trade_year'                  => intval(date('Y', $time)),
            'trade_month'                 => intval(date('m', $time)),
            'trade_day'                   => intval(date('d', $time)),
            'trade_title'                 => '上门服务-' . $paymentNo,
            'trade_create_time'           => date('Y-m-d H:i:s', $time),
            'allinpay_order_id'           => '',
        );
        $tradeModel->add($row);
        if (empty($payment['mall_trade_no']))
        {
            ServiceDb::update('svc_payment', array(
                'mall_trade_no' => $paymentNo,
                'updated_at'    => ServiceDb::now(),
            ), '`id`=' . intval($payment['id']));
        }
        return $tradeModel->findOne(array('order_id' => $paymentNo));
    }

    /** 收银台跳转 URL（相对 account 入口） */
    public static function buildPayUrl($paymentNo, $channelCode = '')
    {
        $channelCode = strval($channelCode);
        if ($channelCode === '')
        {
            $cfg = ServiceBootstrap::config();
            if (!empty($cfg['default_payment_channel_code']))
            {
                $channelCode = strval($cfg['default_payment_channel_code']);
            }
            else
            {
                // 与商城 xzw-payPopup H5 微信支付一致；PC 浏览器走 Native 扫码
                $channelCode = 'wx_native';
            }
        }
        $q = 'mdu=pay&ctl=Index&met=pay&typ=e&pay_sn=' . urlencode($paymentNo);
        $q .= '&payment_channel_code=' . urlencode($channelCode);
        return 'account.php?' . $q;
    }

    public static function getByNo($paymentNo)
    {
        return ServiceDb::fetchOne(
            "SELECT * FROM `svc_payment` WHERE `payment_no`='" . ServiceDb::escape($paymentNo) . "' LIMIT 1"
        );
    }

    /**
     * 渠道回调 / mock 入账（幂等）
     */
    public static function handleChannelNotify($paymentNo, $paidAmount, $channelTradeNo, $notifyId = '')
    {
        $paymentNo = strval($paymentNo);
        $paidAmount = intval($paidAmount);
        $notifyId = $notifyId !== '' ? strval($notifyId) : ('auto_' . md5($paymentNo . '|' . $channelTradeNo));

        $existLog = ServiceDb::fetchOne(
            "SELECT * FROM `svc_payment_notify_log` WHERE `payment_no`='" . ServiceDb::escape($paymentNo) . "'"
            . " AND `notify_id`='" . ServiceDb::escape($notifyId) . "' LIMIT 1"
        );
        if ($existLog)
        {
            return array('ok' => true, 'duplicated' => true, 'payment' => self::getByNo($paymentNo));
        }

        ServiceDb::begin();
        try
        {
            $payment = self::getByNo($paymentNo);
            if (!$payment)
            {
                throw new ServiceException('支付单不存在', 'PAYMENT_NOT_FOUND');
            }
            if (intval($payment['amount']) !== $paidAmount)
            {
                throw new ServiceException('支付金额不匹配', 'AMOUNT_MISMATCH');
            }

            if ($payment['status'] === 'SUCCESS')
            {
                ServiceDb::insert('svc_payment_notify_log', array(
                    'payment_no' => $paymentNo,
                    'notify_id'  => $notifyId,
                    'payload'    => json_encode(array('channel_trade_no' => $channelTradeNo), JSON_UNESCAPED_UNICODE),
                    'result'     => 'DUP_SUCCESS',
                    'created_at' => ServiceDb::now(),
                ));
                ServiceDb::commit();
                return array('ok' => true, 'duplicated' => true, 'payment' => $payment);
            }

            $order = ServiceOrderService::getById(intval($payment['order_id']));
            if (!$order)
            {
                throw new ServiceException('订单不存在', 'ORDER_NOT_FOUND');
            }

            $now = ServiceDb::now();
            ServiceDb::update('svc_payment', array(
                'status'           => 'SUCCESS',
                'channel_trade_no' => strval($channelTradeNo),
                'paid_at'          => $now,
                'updated_at'       => $now,
            ), '`id`=' . intval($payment['id']));

            $newPaid = intval($order['paid_amount']) + $paidAmount;
            $payStatus = ($newPaid >= intval($order['pay_amount']))
                ? ServiceConstants::PAY_PAID
                : ServiceConstants::PAY_PARTIALLY_PAID;

            $orderPatch = array(
                'paid_amount' => $newPaid,
                'pay_status'  => $payStatus,
                'updated_at'  => $now,
            );
            $orderFrom = $order['order_status'];
            if ($payStatus === ServiceConstants::PAY_PAID
                && $order['order_status'] === ServiceConstants::ORDER_PENDING_PAYMENT)
            {
                $orderPatch['order_status'] = ServiceConstants::ORDER_PENDING_DISPATCH;
                $orderPatch['paid_at'] = $now;
            }

            ServiceDb::update('svc_order', $orderPatch, '`id`=' . intval($order['id']));

            if (isset($orderPatch['order_status']))
            {
                ServiceLogService::status(
                    intval($order['id']),
                    'order_status',
                    $orderFrom,
                    $orderPatch['order_status'],
                    'SYSTEM',
                    0,
                    'paid'
                );
            }
            ServiceLogService::status(
                intval($order['id']),
                'pay_status',
                $order['pay_status'],
                $payStatus,
                'SYSTEM',
                0,
                'notify'
            );

            ServiceDb::insert('svc_payment_notify_log', array(
                'payment_no' => $paymentNo,
                'notify_id'  => $notifyId,
                'payload'    => json_encode(array(
                    'channel_trade_no' => $channelTradeNo,
                    'paid_amount'      => $paidAmount,
                    'payment_type'     => $payment['payment_type'],
                ), JSON_UNESCAPED_UNICODE),
                'result'     => 'SUCCESS',
                'created_at' => $now,
            ));

            // 补差支付成功：恢复履约可开始
            if ($payment['payment_type'] === ServiceConstants::PAY_TYPE_SUPPLEMENT
                || $payment['payment_type'] === ServiceConstants::PAY_TYPE_ONSITE)
            {
                ServiceQuoteService::onSupplementPaid(intval($order['id']));
            }

            $becamePendingDispatch = isset($orderPatch['order_status'])
                && $orderPatch['order_status'] === ServiceConstants::ORDER_PENDING_DISPATCH;
            $notifyOrderId = intval($order['id']);

            ServiceDb::commit();

            if ($becamePendingDispatch)
            {
                try
                {
                    ServiceNotifyService::onOrderPendingDispatch($notifyOrderId);
                }
                catch (Exception $notifyEx)
                {
                    if (class_exists('Zero_Log'))
                    {
                        Zero_Log::log('svc_notify:' . $notifyEx->getMessage(), 'svc_notify', 'ERROR');
                    }
                }
            }

            return array(
                'ok'         => true,
                'duplicated' => false,
                'payment'    => self::getByNo($paymentNo),
                'order'      => ServiceOrderService::getById($notifyOrderId),
            );
        }
        catch (Exception $e)
        {
            ServiceDb::rollback();
            throw $e;
        }
    }

    /** 仅 mock_pay 开启时可用 */
    public static function mockPaySuccess($paymentNo, $operatorType = 'USER', $operatorId = 0)
    {
        if (!ServiceBootstrap::mockPayEnabled())
        {
            throw new ServiceException('未开启模拟支付', 'MOCK_PAY_DISABLED');
        }
        $payment = self::getByNo($paymentNo);
        if (!$payment)
        {
            throw new ServiceException('支付单不存在', 'PAYMENT_NOT_FOUND');
        }
        $res = self::handleChannelNotify(
            $paymentNo,
            intval($payment['amount']),
            'MOCK' . date('YmdHis'),
            'mock_' . $paymentNo
        );
        ServiceLogService::op('payment', intval($payment['id']), 'MOCK_PAY', $operatorType, $operatorId, null);
        return $res;
    }
}
