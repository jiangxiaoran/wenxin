<?php

class PaymentModel
{
    const PAYMENT_MET_MONEY = 1; //余额支付
    const PAYMENT_MET_RECHARGE_CARD = 2; //充值卡支付
    const PAYMENT_MET_POINTS = 3; //积分支付
    const PAYMENT_MET_CREDIT = 4; //信用支付
    const PAYMENT_MET_REDPACK = 5; //红包支付
    const PAYMENT_MET_BAITIAO = 6; //白条支付

    /**
     * 构造函数
     *
     * @access    private
     */
    public function __construct(){}

    /**
     * 得到支付句柄
     *
     * @param array  $channel   使用的支付驱动
     *
     * @return    Payment_Interface
     *
     * @access public
     */
    public static function create($channel, $store_id=0, $chain_id=0)
    {
        $Payment_ChannelModel = new Payment_ChannelModel();

        //根据系统全局设置获取不同的支付方式通联支付 1：系统默认（原生支付）2：通联支付 3：银联支付
        $payType = Zero_Registry::get('pay_type');
        if($payType == 2){
            $config_row = $Payment_ChannelModel->getChannelConfig('allinpay');
        }else{
            // 银联APP公用的支付方式
            if($channel == "unipayapp" || $channel == "unipayappaliy" || $channel == "unipayappwx"){
                $channel = "unipayapp" ;
            }
            $config_row = $Payment_ChannelModel->getChannelConfig($channel, $store_id, $chain_id);
        }
        if (!$config_row)
        {
            throw new Exception(__('支付配置数据错误!'));
        }
        $PaymentModel = null;
        if($payType == 2){
           // 通联支付
           switch ( $channel ){
                case 'wechat':
                    $payMethod = 'SCAN_WEIXIN';
                    break;
                case 'alipay':
                    $payMethod = 'SCAN_ALIPAY';
                    break;
                case 'quick':
                    $payMethod = 'QUICKPAY_VSP';
                    break;
                case 'balance':
                    $payMethod = 'BALANCE';
                    break;
                case 'gateway':
                    $payMethod = 'GATEWAY_VSP';
                    break;
            }
            $config_row['payMethod'] = $payMethod;
            $PaymentModel = new Payment_Allinpay($config_row);
        }else{
            // 默认的
            if ('alipay' == $channel)
            {
                $PaymentModel = new Payment_Alipay($config_row);
            }
            elseif ('tenpay' == $channel)
            {
                $PaymentModel = new Payment_TenpayModel($config_row);
            }
            elseif ('tenpay_wap' == $channel)
            {
                $PaymentModel = new Payment_TenpayWapModel($config_row);
            }
            elseif ('wx_native' == $channel)
            {
                //小程序app
                if (i('prepay_flag')) {
                    !defined('APPID_DEF') && define('APPID_DEF', $config_row['wechat_xcx_app_id']);
                    !defined('APPSECRET_DEF') && define('APPSECRET_DEF', $config_row['wechat_xcx_app_secret']);
                } else {
                    !defined('APPID_DEF') && define('APPID_DEF', $config_row['wechat_app_id']);
                    !defined('APPSECRET_DEF') && define('APPSECRET_DEF', $config_row['wechat_app_secret']);
                }

                //微信变量, 不变动程序,修正数据
                !defined('MCHID_DEF') && define('MCHID_DEF', $config_row['mchid']);
                !defined('KEY_DEF') && define('KEY_DEF', $config_row['key']);

                !defined('SSLCERT_PATH_DEF') && define('SSLCERT_PATH', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
                !defined('SSLKEY_PATH_DEF') && define('SSLKEY_PATH', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');

                $config_row['appid'] = APPID_DEF;
                $config_row['appsecret'] = APPSECRET_DEF;

                error_log(var_export($config_row,true),3,__FILE__.'.log');

                //自动检测是否在微信中调用，如果在则Payment_WxJsModel
                if (Zero_Utils_Device::isWeixin() || i('mp_flag') ||  i('prepay_flag'))
                {
                    $PaymentModel = new Payment_WxJsModel($config_row);
                }
                else
                {
                    if( s('auth_code') && i('micropay') ){

                        $PaymentModel = new Payment_WxMicropayModel($config_row);

                    } else {
                        if (Zero_Utils_Device::isMobile())
                        {
                            $PaymentModel = new Payment_WxH5Model($config_row);
                        }
                        else
                        {
                            $PaymentModel = new Payment_WxNativeModel($config_row);
                        }
                    }
                }

                error_log(var_export($PaymentModel,true),3,__FILE__.'.log');
            }
            elseif( 'wx_app' == $channel ){

                !defined('APPID_DEF') && define('APPID_DEF', $config_row['wechat_app_id']);
                !defined('APPSECRET_DEF') && define('APPSECRET_DEF', $config_row['wechat_app_secret']);
                //微信变量, 不变动程序,修正数据
                !defined('MCHID_DEF') && define('MCHID_DEF', $config_row['mchid']);
                !defined('KEY_DEF') && define('KEY_DEF', $config_row['key']);

                !defined('SSLCERT_PATH') && define('SSLCERT_PATH', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
                !defined('SSLKEY_PATH') && define('SSLKEY_PATH', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');

                !defined('SSLCERT_PATH_DEF') && define('SSLCERT_PATH_DEF', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
                !defined('SSLKEY_PATH_DEF') && define('SSLKEY_PATH_DEF', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');

                $config_row['appid'] = APPID_DEF;
                $config_row['appsecret'] = APPSECRET_DEF;

                $PaymentModel = new Payment_WxNativeModel($config_row);
                Zero_Log::log(1, '$_wxpay3', Zero_Log::INFO);
            }
            elseif( 'wx_micro' == $channel ){
                !defined('APPID_DEF') && define('APPID_DEF', $config_row['wechat_app_id']);
                !defined('APPSECRET_DEF') && define('APPSECRET_DEF', $config_row['wechat_app_secret']);
                //微信变量, 不变动程序,修正数据
                !defined('MCHID_DEF') && define('MCHID_DEF', $config_row['mchid']);
                !defined('KEY_DEF') && define('KEY_DEF', $config_row['key']);
                !defined('SSLCERT_PATH_DEF') && define('SSLCERT_PATH', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
                !defined('SSLKEY_PATH_DEF') && define('SSLKEY_PATH', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');
                $config_row['appid'] = APPID_DEF;
                $config_row['appsecret'] = APPSECRET_DEF;
                $PaymentModel = new Payment_WxMicropayModel($config_row);
                Zero_Log::log(1, '$_wxpay4', Zero_Log::INFO);
            }elseif('unipay' == $channel){
                $PaymentModel = new Payment_UniPay($config_row);
            }
            elseif('unipayh5' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }elseif('unipayh5alipay' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }elseif('unipayh5wx' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }
            elseif('unipaywxxcx' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }
            elseif('unipayapp' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }elseif('unipayappaliy' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }elseif('unipayappwx' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }
            elseif('unipaycommon' == $channel){
                 $PaymentModel = new Payment_UniPay($config_row);
            }else {
                throw new Exception(__('错误的支付渠道!'));
            }
        }
        return $PaymentModel;
    }

    /**
     * 得到支付句柄
     *
     * @param array  $channel   使用的支付驱动
     *
     * @return Object   Payment Object
     *
     * @access public
     */
    public static function get($channel)
    {
        return self::create($channel);
    }
}
?>