<?php
if (!defined('ROOT_PATH')) {
    exit('No Permission');
}

/**
 * @author     Xinze <xinze@live.cn>
 */
class Payment_Alipay implements Payment_Interface
{
    public $notifyUrl;
    public $returnUrl;
    public $gatewayUrl    = 'https://openapi.alipay.com/gateway.do';
    public $apiVersion    = '1.0';
    public $signType      = 'RSA2';
    public $postCharset   = 'UTF-8';
    public $format        = 'json';
    public $appId         = '2018080760986345';
    public $rsaPrivateKey = '';
    public $alipayPublicKey = '';
    public $payment_channel_code = "alipay";
    public function __construct($payment_row = array(), $order_row = array()){
        $this->payment = $payment_row;
        $this->appId           = $payment_row['appid'];
        $this->rsaPrivateKey   = $payment_row['rsaPrivateKey'];
        $this->alipayPublicKey = $payment_row['alipayPublicKey'];
        $this->notifyUrl       = Zero_Registry::get('app_url') . "/api/payment/alipay/notify_url.php";
        $this->returnUrl       = Zero_Registry::get('app_url') . "/api/payment/alipay/return_url.php";
    }
     // 获取系统支付渠道编码
    public function getPaymentChannelCode(){
       return $this ->payment_channel_code;
    }
    // 设置支付渠道编码
    public function setPaymentChannelCode($code=""){
        if($code){
            $this ->payment_channel_code = $code ;
        }
    }

    public function pay($order_row = array())
    {

        if($order_row['auth_code']){
            $micro = true;
        }
        $detect = new Device_Detect();
        // TODO: Implement pay() method.
        require_once LIB_PATH .'/Api/alipay/AopSdk.php';
        
        //构造参数
        $aop = new AopClient ();
        $aop->gatewayUrl = $this->gatewayUrl;
        $aop->apiVersion = $this->apiVersion;
        $aop->signType   = $this->signType;
        $aop->postCharset= $this->postCharset;
        $aop->format     = $this->format;

        $aop->appId = $this->appId; //请填写APPID
        $aop->rsaPrivateKey = $this->rsaPrivateKey; //请填写商户私钥

       
        if ($detect->isMobile())
        {  
            //wap修改字段
            $request = new AlipayTradeWapPayRequest ();
        }
        else
        {
            $request = new AlipayTradePagePayRequest ();
        }

        if($micro)
        {
            $request = new AlipayTradePayRequest ();
        }

        
        $request->setReturnUrl(Zero_Registry::get('base_url').'/account/modules/pay/api/payment/alipay/return_url.php'); //请填写您的页面同步跳转地址
        $request->setNotifyUrl(Zero_Registry::get('base_url').'/account/modules/pay/api/payment/alipay/notify_url.php'); //请填写您的异步通知地址
       
       /* $requestJson = <<<EOF
        {
            "product_code":"FAST_INSTANT_TRADE_PAY",
            "out_trade_no":"$order_row[order_id]",
            "subject":"$order_row[trade_title]",
            "total_amount":"$order_row[trade_payment_amount]",
            "body":"$order_row[trade_title]"
        }
EOF;
        if($micro)
        {
            $requestJson = <<<EOF
        {
            "scene":"bar_code",
            "out_trade_no":"$order_row[order_id]",
            "auth_code":"$order_row[auth_code]",
            "subject":"$order_row[trade_title]",
            "total_amount":"$order_row[trade_payment_amount]",
            "store_id":"XY_001",
            "timeout_express":"30m"
        }
EOF;
        }
        $request->setBizContent($requestJson);*/


        $bizArr = [
            "product_code" => "FAST_INSTANT_TRADE_PAY",
            "out_trade_no" => $order_row['order_id'],
            "subject"      => $order_row['trade_title'],
            "total_amount" => $order_row['trade_payment_amount'],
            "body"         => $order_row['trade_title']
        ];
        $requestJson = json_encode($bizArr, JSON_UNESCAPED_UNICODE);
        $request->setBizContent($requestJson);


        //请求
        if($micro) {
            $result = $aop->execute($request);
            $code = $result->alipay_trade_pay_response->code;
            $url = $this->returnUrl . "?out_trade_no=" . $order_row['order_id'];
            if($code == '10000'){

                $data = [] ;
                $data["status"] = 200 ;
                $data["message"] = "支付成功";
                $data["data"]["redirect_url"] = $url ;
                $data["data"]["order_id"] = $order_row['order_id'] ;
                $data["data"]["total_fee"] = $order_row['trade_payment_amount'] ;
                // 微信支付成功，返回结果
                return  $data ;


                echo "<script>alert('支付成功');window.location.href = '" .$url. "';</script>";
            } else {

                $data = [] ;
                $data["status"] = 250 ;
                $data["message"] = "支付失败";
                $data["data"]["redirect_url"] = $url ;
                // 微信支付成功，返回结果
                return  $data ;


                echo "<script>alert('支付失败');window.location.href = '" .$url. "';</script>";
            }
        }
        else
        {
            Zero_Log::log($request, 'alipayLog', Zero_Log::INFO);
            $result = $aop->pageExecute($request);
        }

        Zero_Log::log($result, 'alipayLog', Zero_Log::INFO);
        //输出
        echo $result;
    }

    public function getPayString($order_row)
    {       

        require_once LIB_PATH .'/Api/alipay/AopSdk.php';
        $aop = new AopClient;
        $aop->gatewayUrl = $this->gatewayUrl;
        $aop->appId = $this->appId;
        $aop->rsaPrivateKey = $this->rsaPrivateKey;
        $aop->format = $this->format;
        $aop->charset = $this->postCharset;
        $aop->signType = $this->signType;
        $aop->alipayrsaPublicKey = $this->alipayPublicKey;

        $request = new AlipayTradeAppPayRequest();
        $requestJson = <<<EOF
        {
            "product_code":"QUICK_MSECURITY_PAY",
            "out_trade_no":"$order_row[order_id]",
            "subject":"$order_row[trade_title]",
            "total_amount":"$order_row[trade_payment_amount]",
            "body":"$order_row[trade_title]"
        }
EOF;
        //$request->setNotifyUrl(Zero_Registry::get('app_url') . "/api/payment/alipay/notify_url.php"); //请填写您的异步通知地址
        $request->setNotifyUrl(Zero_Registry::get('base_url').'/account/modules/pay/api/payment/alipay/notify_url.php'); //请填写您的异步通知地址

       
        $request->setBizContent($requestJson);

        //这里和普通的接口调用不同，使用的是sdkExecute

        $response = $aop->sdkExecute($request);
        //htmlspecialchars是为了输出到页面时防止被浏览器将关键参数html转义，实际打印到日志以及http传输不会有这个问题
        return $response;
    }

    public function getPayResult($param)
    {
        // TODO: Implement getPayResult() method.
        require_once LIB_PATH .'/Api/alipay/AopSdk.php';
        $aop = new AopClient;
        $aop->gatewayUrl = $this->gatewayUrl;
        $aop->appId = $this->appId;
        $aop->rsaPrivateKey = $this->rsaPrivateKey;
        $aop->format = $this->format;
        $aop->charset = $this->postCharset;
        $aop->signType = $this->signType;
        $aop->alipayrsaPublicKey = $this->alipayPublicKey;

        $request = new AlipayTradeQueryRequest();
        $out_trade_no = $param["out_trade_no"];
        $trade_no = $param["trade_no"];
        $requestJson = <<<EOF
        {
            "out_trade_no":$out_trade_no,
            "trade_no":$trade_no
        }
EOF;

        $request->setBizContent($requestJson);
        $response = $aop->execute($request);
        return $response;
    }

    public function verifyNotify()
    {
        // TODO: Implement verifyNotify() method.
    }

    public function verifyReturn()
    {
        // TODO: Implement verifyReturn() method.
    }

    public function sign($parameter)
    {
        // TODO: Implement sign() method.
    }

    public function request()
    {
        // TODO: Implement request() method.
    }

    /**
     * 得到同步返回数据
     *
     * @access public
     */
    public function getNotifyData($notify_param)
    {   

        //插入充值记录, 如果同步数据没有,从订单数据中读取过来
        $notify_row = array();

        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($notify_param["out_trade_no"]);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] = $notify_param["out_trade_no"];
        }

        //$notify_row['order_id'] = $notify_param['out_trade_no'];
        $notify_row['deposit_trade_no'] = $notify_param['trade_no'];
        $notify_row['deposit_subject'] = $notify_param['subject'];
        $notify_row['deposit_body'] = isset($notify_param['body']) ? $notify_param['body'] : '';
        //$notify_row['deposit_buyer_email']  = $notify_param['buyer_email'];
        $notify_row['deposit_gmt_create'] = isset($notify_param['gmt_create']) ? $notify_param['gmt_create'] : '0000-00-00 00:00:00';
        $notify_row['deposit_notify_type'] = $notify_param['notify_type'];
        $notify_row['deposit_quantity'] = isset($notify_param['quantity']) ? $notify_param['quantity'] : '0';
        $notify_row['deposit_notify_time'] = $notify_param['notify_time'];
        $notify_row['deposit_seller_id'] = $notify_param['seller_id'];
        $notify_row['deposit_trade_status'] = $notify_param['trade_status'];
        $notify_row['deposit_is_total_fee_adjust'] = isset($notify_param['is_total_fee_adjust']) ? $notify_param['is_total_fee_adjust'] : 0;
        $notify_row['deposit_total_fee'] = $notify_param['total_amount'];
        $notify_row['deposit_gmt_payment'] = isset($notify_param['gmt_payment']) ? $notify_param['gmt_payment'] : '0000-00-00 00:00:00';
        //$notify_row['deposit_seller_email']  = $notify_param['seller_email'];
        $notify_row['deposit_gmt_close'] = isset($notify_param['gmt_close']) ? $notify_param['gmt_close'] : '0000-00-00 00:00:00';
        $notify_row['deposit_price'] = isset($notify_param['price']) ? $notify_param['price'] : '0';
        $notify_row['deposit_buyer_id'] = $notify_param['buyer_id'];
        $notify_row['deposit_notify_id'] = $notify_param['notify_id'];
        $notify_row['deposit_use_coupon'] = isset($notify_param['use_coupon']) ? $notify_param['use_coupon'] : '';
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;

        $notify_row['deposit_extra_param'] = isset($notify_param['extra_param']) ? $notify_param['extra_param'] : '';
        $notify_row['deposit_service'] = isset($notify_param['exterface']) ? $notify_param['exterface'] : '';
        $notify_row['deposit_sign_type'] = $_REQUEST['sign_type'];
        $notify_row['deposit_sign'] = $_REQUEST['sign'];

        //根据$notify_param['payment_type']  || $_REQUEST['service']可以判断其它类型
        $notify_row['payment_channel_id'] = Payment_ChannelModel::ALIPAY;

        return $notify_row;
    }


    /**
     * 得到同步返回数据
     *
     * @access public
     */
    public function getReturnData($notify_param)
    {   
        //插入充值记录, 如果同步数据没有,从订单数据中读取过来
        $notify_row = array();

        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($notify_param["out_trade_no"]);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] = $notify_param["out_trade_no"];
        }

        //$notify_row['order_id'] = $notify_param['out_trade_no'];
        $notify_row['deposit_trade_no'] = $notify_param['transaction_id'];

        $notify_row['deposit_quantity']  = isset($notify_param['quantity']) ? $notify_param['quantity'] : '0';
        $notify_row['deposit_notify_time']  = date('Y-m-d H:i:s');
        $notify_row['deposit_seller_id']  = $notify_param['mch_id'];

        $notify_row['deposit_is_total_fee_adjust']  = isset($notify_param['is_total_fee_adjust']) ? $notify_param['is_total_fee_adjust'] : 0;
        $notify_row['deposit_total_fee']  = $notify_param['total_fee']/100;

        $notify_row['deposit_price']  =     isset($notify_param['cash_fee']) ? $notify_param['cash_fee']/100 : '0';
        $notify_row['deposit_buyer_id']  = $notify_param['openid'];
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;

        $notify_row['deposit_service']     = isset($notify_param['trade_type']) ? $notify_param['trade_type'] : '';
        $notify_row['deposit_sign']         = isset($notify_param['sign']) ? $notify_param['sign'] : '';

        $notify_row['deposit_extra_param']         = encode_json($notify_param);

        //根据$notify_param['payment_type']  || $_REQUEST['service']可以判断其它类型
        $notify_row['payment_channel_id']   =$this->payment["payment_channel_id"];

        return $notify_row;

    }



    public function getConfig()
    {
        return array(
            //应用ID,您的APPID。
            'app_id' => $this->appId,

            //商户私钥
            'merchant_private_key' => $this->rsaPrivateKey,

            //异步通知地址
            'notify_url' => $this->notifyUrl,

            //同步跳转
            'return_url' => $this->returnUrl,

            //编码格式
            'charset' => $this->postCharset,

            //签名方式
            'sign_type'=> $this->signType,

            //支付宝网关
            'gatewayUrl' => "https://openapi.alipay.com/gateway.do",

            //支付宝公钥,查看地址：https://openhome.alipay.com/platform/keyManage.htm 对应APPID下的支付宝公钥。
            'alipay_public_key' => $this->alipayPublicKey,
        );
    }

    public function getChannelId(){
       return $this->payment['payment_channel_id'];
    }
}