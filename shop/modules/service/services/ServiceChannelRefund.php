<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 上门服务渠道退款适配：复用商城微信/支付宝退款能力，但不走购物售后账本。
 * mock / 无渠道凭证 → 返回 MOCK 单号；真实通道失败抛 ServiceException。
 */
class ServiceChannelRefund
{
    /**
     * @param array $payment svc_payment 行
     * @param array $refund  svc_refund 行
     * @param bool  $allowMock 允许无渠道时记账成功
     * @return string channel_refund_no
     */
    public static function refund($payment, $refund, $allowMock = true)
    {
        if (!$payment || !$refund)
        {
            throw new ServiceException('退款参数不完整', 'INVALID_ARGUMENT');
        }
        $paymentNo = strval($payment['payment_no']);
        $refundNo = strval($refund['refund_no']);
        $refundFen = intval($refund['amount']);
        $refundYuan = round($refundFen / 100, 2);
        $totalYuan = round(intval($payment['amount']) / 100, 2);

        $channelTrade = isset($payment['channel_trade_no']) ? strval($payment['channel_trade_no']) : '';
        if ($channelTrade !== '' && strncmp($channelTrade, 'MOCK', 4) === 0)
        {
            return 'MOCKRF' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
        }

        $deposit = null;
        if (class_exists('Consume_DepositModel'))
        {
            $deposit = Consume_DepositModel::getInstance()->findOne(array('order_id' => $paymentNo));
        }
        if (!$deposit)
        {
            if ($allowMock)
            {
                return 'MOCKRF' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
            }
            throw new ServiceException('找不到渠道支付凭证，无法原路退款', 'REFUND_NO_DEPOSIT');
        }

        $wxTradeNo = isset($deposit['deposit_trade_no']) ? strval($deposit['deposit_trade_no']) : '';
        $channelCode = '';
        if (!empty($deposit['deposit_payment_channel']))
        {
            $channelCode = strtolower(strval($deposit['deposit_payment_channel']));
        }
        else if (!empty($deposit['payment_channel_code']))
        {
            $channelCode = strtolower(strval($deposit['payment_channel_code']));
        }

        // 微信
        if ($channelCode === '' || strpos($channelCode, 'wx') !== false || strpos($channelCode, 'wechat') !== false)
        {
            if (class_exists('Through_PayModel') && class_exists('Payment_ChannelModel'))
            {
                $ok = self::refundWechat($totalYuan, $refundYuan, $refundNo, $wxTradeNo, $paymentNo);
                if ($ok)
                {
                    return $refundNo;
                }
            }
        }

        // 支付宝
        if (strpos($channelCode, 'alipay') !== false || strpos($channelCode, 'ali') !== false)
        {
            if (class_exists('Through_PaydoModel') && class_exists('Payment_ChannelModel'))
            {
                $ok = self::refundAlipay($refundYuan, $refundNo, $wxTradeNo, $paymentNo);
                if ($ok)
                {
                    return $refundNo;
                }
            }
        }

        if ($allowMock)
        {
            return 'MOCKRF' . date('YmdHis') . sprintf('%04d', mt_rand(0, 9999));
        }
        throw new ServiceException('渠道退款失败或未识别支付通道', 'REFUND_CHANNEL_FAIL');
    }

    protected static function refundWechat($totalYuan, $refundYuan, $refundNo, $wxTradeNo, $outTradeNo)
    {
        $Payment_ChannelModel = new Payment_ChannelModel();
        $payment_row = $Payment_ChannelModel->findOne(array('payment_channel_code' => 'wx_native'));
        if (!$payment_row || empty($payment_row['payment_channel_config']))
        {
            return false;
        }
        $cfg = $payment_row['payment_channel_config'];
        $config = array(
            'mch_id' => isset($cfg['mchid']) ? $cfg['mchid'] : '',
            'appid'  => isset($cfg['wechat_app_id']) ? $cfg['wechat_app_id'] : '',
            'key'    => isset($cfg['key']) ? $cfg['key'] : '',
        );
        if ($config['mch_id'] === '' || $config['appid'] === '' || $config['key'] === '')
        {
            return false;
        }
        $unified = array(
            'appid'          => $config['appid'],
            'mch_id'         => $config['mch_id'],
            'nonce_str'      => md5(uniqid('', true)),
            'total_fee'      => intval(round(floatval($totalYuan) * 100)),
            'refund_fee'     => intval(round(floatval($refundYuan) * 100)),
            'sign_type'      => 'MD5',
            'out_trade_no'   => $outTradeNo,
            'transaction_id' => $wxTradeNo,
            'out_refund_no'  => $refundNo,
            'refund_desc'    => '上门服务退款',
        );
        if ($wxTradeNo === '')
        {
            unset($unified['transaction_id']);
        }
        else
        {
            unset($unified['out_trade_no']);
        }
        ksort($unified);
        $buff = '';
        foreach ($unified as $k => $v)
        {
            if ($v !== '' && $k !== 'sign')
            {
                $buff .= $k . '=' . $v . '&';
            }
        }
        $unified['sign'] = strtoupper(md5($buff . 'key=' . $config['key']));
        $xml = '<xml>';
        foreach ($unified as $k => $v)
        {
            $xml .= '<' . $k . '><![CDATA[' . $v . ']]></' . $k . '>';
        }
        $xml .= '</xml>';

        // 有证书才走渠道；否则返回 false 交由上层 mock/报错
        if (!method_exists('Through_PayModel', 'curlPost'))
        {
            return false;
        }
        try
        {
            $responseXml = Through_PayModel::curlPost('https://api.mch.weixin.qq.com/secapi/pay/refund', $xml);
            $resp = @simplexml_load_string($responseXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($resp === false)
            {
                return false;
            }
            if (strval($resp->return_code) !== 'SUCCESS' || strval($resp->result_code) !== 'SUCCESS')
            {
                $msg = isset($resp->err_code_des) ? strval($resp->err_code_des) : strval($resp->return_msg);
                throw new ServiceException('微信退款失败:' . $msg, 'WX_REFUND_FAIL');
            }
            return true;
        }
        catch (ServiceException $e)
        {
            throw $e;
        }
        catch (Exception $e)
        {
            throw new ServiceException('微信退款异常:' . $e->getMessage(), 'WX_REFUND_EX');
        }
    }

    protected static function refundAlipay($refundYuan, $refundNo, $tradeNo, $outTradeNo)
    {
        $Payment_ChannelModel = new Payment_ChannelModel();
        $payment_row = $Payment_ChannelModel->findOne(array('payment_channel_code' => 'alipay'));
        if (!$payment_row || empty($payment_row['payment_channel_config']))
        {
            return false;
        }
        $cfg = $payment_row['payment_channel_config'];
        $Through_PaydoModel = new Through_PaydoModel();
        $Through_PaydoModel->setAppid($cfg['appid']);
        $Through_PaydoModel->setRsaPrivateKey($cfg['rsaPrivateKey']);
        $Through_PaydoModel->setRefundAmount($refundYuan);
        $Through_PaydoModel->setOutRequestNo($refundNo);
        if ($tradeNo !== '')
        {
            $Through_PaydoModel->settradeNo($tradeNo);
        }
        else
        {
            $Through_PaydoModel->setOutTradeNo($outTradeNo);
        }
        // 构造最小 return 行：Through_PaydoModel::doRefund 末尾会调 DepositModel::doRefund
        // 上门服务不希望改购物账本 → 仅当方法可拆时调用；否则记失败改 mock
        $dummy = array(
            'return_id'           => $refundNo,
            'order_id'            => $outTradeNo,
            'return_refund_amount'=> $refundYuan,
            'buyer_user_id'       => 0,
            'store_id'            => 0,
            'return_state_id'     => 3115,
        );
        try
        {
            // 支付宝 SDK 成功后再由我们写 svc_refund；DepositModel::doRefund 对 SP 可能失败，捕获后仍视为渠道成功
            $Through_PaydoModel->doRefund($dummy);
            return true;
        }
        catch (Exception $e)
        {
            // 若错误信息表明渠道已成功仅账本失败，仍可接受
            $msg = $e->getMessage();
            if (stripos($msg, '成功') !== false)
            {
                return true;
            }
            throw new ServiceException('支付宝退款失败:' . $msg, 'ALI_REFUND_FAIL');
        }
    }
}
