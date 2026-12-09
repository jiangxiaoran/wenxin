<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 上门服务支付入口（适配层）
 * ctl=Service_Payment&met=prepare|channelNotify&typ=json
 *
 * channelNotify：供商城支付回调分流调用（幂等）；勿对公网无签名暴露。
 * M1 本机仍以 mockPay 为主；真实渠道对接时在商城 notify 里识别 svc 支付单号后调用本接口。
 */
class Service_PaymentCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        ServiceBootstrap::load();
    }

    /** 用户取待支付单信息 */
    public function prepare()
    {
        try
        {
            $uid = Zero_Perm::getUserId();
            if (!$uid)
            {
                throw new ServiceException('请先登录', 'UNAUTHORIZED', 401);
            }
            $orderId = i('order_id', 0);
            $order = ServiceOrderService::getById($orderId);
            ServiceOrderService::assertOwnedByUser($order, $uid);
            $payType = s('payment_type', ServiceConstants::PAY_TYPE_ORDER);
            // 首款：待支付；补差：已有部分支付且存在 PENDING 补差单或应付>已付
            if ($payType === ServiceConstants::PAY_TYPE_ORDER
                && $order['order_status'] !== ServiceConstants::ORDER_PENDING_PAYMENT)
            {
                // 若仍有待付补差，自动切到补差
                $due = intval($order['pay_amount']) - intval($order['paid_amount']);
                if ($due > 0)
                {
                    $payType = ServiceConstants::PAY_TYPE_SUPPLEMENT;
                }
                else
                {
                    throw new ServiceException('订单不是待支付状态', 'INVALID_STATUS');
                }
            }
            $pay = ServiceDb::fetchOne(
                'SELECT * FROM `svc_payment` WHERE `order_id`=' . intval($orderId)
                . " AND `status`='PENDING' ORDER BY `id` DESC LIMIT 1"
            );
            if (!$pay)
            {
                $amount = ($payType === ServiceConstants::PAY_TYPE_ORDER)
                    ? intval($order['pay_amount'])
                    : max(0, intval($order['pay_amount']) - intval($order['paid_amount']));
                $pay = ServicePaymentAdapter::createPayment(
                    $orderId,
                    $uid,
                    $amount,
                    $payType
                );
            }
            else
            {
                // 已有待付单：补齐商城交易（兼容历史仅写 svc_payment 的记录）
                try
                {
                    ServicePaymentAdapter::ensureMallTrade($pay);
                    $pay = ServicePaymentAdapter::getByNo($pay['payment_no']);
                }
                catch (Exception $e)
                {
                }
            }
            $channel = s('payment_channel_code', '');
            $payUrl = ServicePaymentAdapter::buildPayUrl($pay['payment_no'], $channel);
            return $this->render('default', array(
                'order'      => ServiceOrderService::present($order),
                'payment'    => $pay,
                'pay_url'    => $payUrl,
                'pay_sn'     => $pay['payment_no'],
                'mock_pay'   => ServiceBootstrap::mockPayEnabled(),
            ), 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }

    /**
     * 渠道回调入账（幂等）。
     * 生产应由商城支付 notify 内部转发；此处校验简单内部口令，防误调。
     */
    public function channelNotify()
    {
        try
        {
            $cfg = ServiceBootstrap::config();
            $secret = isset($cfg['notify_internal_secret']) ? strval($cfg['notify_internal_secret']) : '';
            $token = s('internal_token', '');
            // 无配置密钥时仅允许本机 mock 场景；有密钥则必须匹配
            if ($secret !== '')
            {
                if ($token === '' || !hash_equals($secret, $token))
                {
                    throw new ServiceException('非法回调', 'FORBIDDEN', 403);
                }
            }
            else if (!ServiceBootstrap::mockPayEnabled())
            {
                throw new ServiceException('未配置支付回调密钥', 'NOTIFY_NOT_CONFIGURED');
            }

            $paymentNo = s('payment_no', '');
            $paidAmount = i('paid_amount', 0);
            $channelTradeNo = s('channel_trade_no', '');
            $notifyId = s('notify_id', '');
            $mallTradeNo = s('mall_trade_no', '');

            if ($paymentNo === '' || $paidAmount <= 0 || $channelTradeNo === '')
            {
                throw new ServiceException('回调参数不完整', 'INVALID_ARGUMENT');
            }

            $res = ServicePaymentAdapter::handleChannelNotify($paymentNo, $paidAmount, $channelTradeNo, $notifyId);
            if ($mallTradeNo !== '' && !empty($res['payment']))
            {
                ServiceDb::update('svc_payment', array(
                    'mall_trade_no' => $mallTradeNo,
                    'updated_at'    => ServiceDb::now(),
                ), '`id`=' . intval($res['payment']['id']));
                $res['payment'] = ServicePaymentAdapter::getByNo($paymentNo);
            }
            if (!empty($res['order']))
            {
                $res['order'] = ServiceOrderService::present($res['order']);
            }
            return $this->render('default', $res, 'success', 200);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }
    }
}
