<?php
include_once LIB_PATH . "/Api/icbc/IcbcService.php";

class Payment_Icbcpay implements Payment_Interface
{
    private $service = null;

    private $notifyUrl = "www.baidu.com";

    private $jumpUrl = "www.baidu.com";

    private $returnNotifyUrl = "www.baidu.com";

    private $wxProPayUrl = "";

    private $aliProPayUrl = "";

    /**
     * @inheritDoc
     */
    public function __construct($payment_row = array(), $order_row = array())
    {
        $this->service = new IcbcService($payment_row['appid'],$payment_row['private_key'],$payment_row['public_key'],$payment_row['aes_key']);
        $this->notifyUrl = Zero_Registry::get('app_url') . "/api/payment/icbcpay/notify_url.php";
        $this->jumpUrl = Zero_Registry::get('app_url') . "/api/payment/icbcpay/jump_url.php";
    }

    /**
     * @inheritDoc
     */
    public function pay($order_row)
    {
        $params = [
            'outUserId' => $order_row['user_id'],
            'goodsId' => '1001',
            'goodsName' => $order_row['trade_title'],
            'outOrderId' => $order_row['order_id'],
            'payAmount' => (string)$order_row['trade_payment_amount'],
            'notifyUrl' => $this->notifyUrl,
            'jumpUrl' => $this->jumpUrl
        ];
        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($order_row['order_id']);
        $Consume_TradeModel = new Consume_TradeModel();
        if ($trade_combine) {
            $ordeIds = implode(",", $trade_combine["order_ids"]);
            $trade_rows = $Consume_TradeModel->find(array('order_id' => $ordeIds));
            $subOrders = [];
            foreach ($trade_rows as $key => $trade_row){
                $subOrders[$key] = [
                    'OI' => $trade_row['order_id'],
                    'OV' => $trade_row['store_id'],
                    'GN' => $trade_row['trade_title'],
                    'PA' => $trade_row['trade_payment_amount'],
                ];
            }
            $params['subOrders'] = $subOrders;
            $params['payType'] = '02';
        } else {
            $trade_row = $Consume_TradeModel->findOne(array('order_id' => $order_row['order_id']));
            $params['outVendorId'] = '1222maaa';
            $params['payType'] = '01';
        }
        if(Zero_Utils_Device::isMobile()){
            if(Zero_Utils_Device::isWeixin()){
                if(i('mp_flag')){
                    $params['payMode'] = "01";
                }else{
                    $params['payMode'] = "03";
                }
                $params['tpAppId'] = Base_ConfigModel::getConfig('wechat_app_id');
                if(!$_GET['openid']){
                    include_once LIB_PATH . '/Api/wx/WxPay.JsApiPay.php';
                    $tools = new JsApiPay();
                    $openId = $tools->GetOpenid();
                } else {
                    $openId = $_GET['openid'];
                }
                $params['tpOpenId'] = $openId;
            } elseif (Zero_Utils_Device::isAlipay()){
                $params['payMode'] = "02";
                $params['unionId'] = $_GET['unionid'];
            }
            $res = IcbcService::h5pay($params);
            if(!$res){
                throw new Exception('网络请求失败');
            }
            if($res['return_code'] !== 0){
                throw new Exception($res['return_msg']);
            }
            return $order_row['order_id'];
        } else {
            $params['wxProPayUrl'] = $this->wxProPayUrl;
            $params['aliProPayUrl'] = $this->aliProPayUrl;
            IcbcService::pcpay($params);
        }
    }

    /**
     * 查询订单详情
     * @param $order_id
     */
    public function getOrderData($order_id){
        $params = [];
        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($order_id);
        if ($trade_combine) {
            $params['outOrderId'] = $trade_combine['ctc_id'];
            $params['outVendorId'] = "";
        } else {
            $trade = Consume_TradeModel::getInstance()->findOne(['order_id' => $order_id]);
            $params['outOrderId'] = $order_id;
            $params['outVendorId'] = $trade['store_id'];
        }
        $res = IcbcService::orderQuery($params);
        if(!$res){
            throw new Exception('网络请求失败');
        }
        if($res['return_code'] !== 0){
            throw new Exception($res['return_msg']);
        }
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] = $order_id;
        }
        $notify_row['deposit_trade_no'] = $order_id;
        $notify_row['deposit_quantity']  = 0;
        $notify_row['deposit_notify_time']  = date('Y-m-d H:i:s');
        $notify_row['deposit_seller_id']  = $res['vendorId'];
        $notify_row['deposit_total_fee']  = $res['trxAmount'];
        $notify_row['deposit_buyer_id']  = $res['userId'];
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;
        $notify_row['deposit_sign']         = isset($notify_param['sign']) ? $notify_param['sign'] : '';
        $notify_row['deposit_extra_param'] = encode_json($notify_param);
        $notify_row['payment_channel_id']   =$this->payment["payment_channel_id"];
        $notify_row['deposit_trade_status'] = $notify_param['orderStatus'] == "02" ? 4 : 3;
        $notify_row['deposit_state']   = $notify_param['orderStatus'] == "02" ? 1 : 9;

        return $notify_row;
    }

    /**
     *  退款接口
     * @inheritDoc
     */
    public function refund($return_row){
        $params = [
            "vendorId"=> $return_row['store_id'],
            "userId"=> $return_row['buyer_user_id'],
            "payType" => "01",
            "orderId" => $return_row['order_id'],
            "refundId"=>  $return_row['return_id'],
            "refundAmount" => $return_row['return_refund_amount'],
            "notifyUrl" => $this->returnNotifyUrl,
        ];
        $res = IcbcService::pcpay($params);
        if(!$res){
            throw new Exception('网络请求失败');
        }
        if($res['return_code'] !== 0){
            throw new Exception($res['return_msg']);
        }
        return $return_row['return_id'];
    }

    /**
     * 确认收货接口
     */
    public function accept(){

    }

    /**
     * @inheritDoc
     */
    public function getPayResult($param)
    {
        // TODO: Implement getPayResult() method.
    }

    /**
     * @inheritDoc
     */
    public function verifyNotify()
    {
        // TODO: Implement verifyNotify() method.
    }

    /**
     * @inheritDoc
     */
    public function verifyReturn()
    {
        // TODO: Implement verifyReturn() method.
    }

    /**
     * @inheritDoc
     */
    public function sign($parameter)
    {
        // TODO: Implement sign() method.
    }

    /**
     * @inheritDoc
     */
    public function request()
    {
        // TODO: Implement request() method.
    }

    /**
     * 得到异步返回数据
     *
     * @access public
     */
    public function getNotifyData($notify_param)
    {
        $notify_row = array();
        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($notify_param["orderId"]);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] = $notify_param["out_trade_no"];
        }
        $notify_row['deposit_trade_no'] = $notify_param['orderId'];
        $notify_row['deposit_quantity']  = 0;
        $notify_row['deposit_notify_time']  = date('Y-m-d H:i:s');
        $notify_row['deposit_seller_id']  = $notify_param['outVendorId'];
        $notify_row['deposit_trade_status'] = $notify_param['orderStatus'] == "02" ? 4 : 3;
        $notify_row['deposit_total_fee']  = $notify_param['payAmount'];
        $notify_row['deposit_buyer_id']  = $notify_param['userId'];
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;
        $notify_row['deposit_sign']         = isset($notify_param['sign']) ? $notify_param['sign'] : '';
        $notify_row['deposit_extra_param'] = encode_json($notify_param);
        $notify_row['payment_channel_id']   =$this->payment["payment_channel_id"];
        $notify_row['deposit_state']   = $notify_param['orderStatus'] == "02" ? 1 : 9;
        return $notify_row;
    }

    public function getChannelId(){
        return $this->payment['payment_channel_id'];
    }


}