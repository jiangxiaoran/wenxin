<?php

class Payment_Allinpay implements Payment_Interface
{
    private $accountSetNo = '400193';
    private $frontUrl;
    private $backUrl;
    private $checkUrl;
    private $payConfig;
    public $payMethod;
    public $payment_channel_code = "alinpay";

    /**
     * @inheritDoc
     */
    public function __construct($payment_row = array(), $order_row = array())
    {
        //服务器异步通知页面路径
        $this->backUrl   = Zero_Registry::get('app_url') . "/api/payment/allinpay/notify_url.php";
        //页面跳转同步通知页面路径
        $this->frontUrl  = Zero_Registry::get('app_url') . "/api/payment/allinpay/return_url.php";
        //检测订单状态url
        $this->checkUrl  = Zero_Registry::get('app_url') . "/api/payment/allinpay/check_url.php";
        $this->payConfig = $payment_row;
        $this->payMethod = $payment_row['payMethod'];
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

    /**
     * @inheritDoc
     */
    public function pay($order_row)
    {
        $prefix = substr($order_row['order_id'], 0, 2);
        if ('CZ' == $prefix) {
            $data = $this->depositApply($order_row);
        } else {
            $data = $this->agentCollectApply($order_row);
        }
        if( $_REQUEST['typ'] != 'json' && $data['state']){
            $this->processingPayInfo( $data['data'] );
        }
        return $data;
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
    public function getNotifyData()
    {
        $input = file_get_contents("php://input");
        parse_str($input,$data);
        //$data = $_REQUEST;
        $notify_row = array();
        $data['bizContent'] = json_decode($data['bizContent'],true);
        $order_id_row = explode(",",$data['bizContent']['bizOrderNo']);
        foreach ($order_id_row as $key => $order_id ) {
            $order_id_row[$key] = substr($order_id,0, 16);
        }
        $notify_row["order_id"] = implode(",", $order_id_row);
        $notify_row['deposit_trade_no'] = $data['bizContent']['orderNo'];
        $notify_row['deposit_order_no'] = $data['bizContent']['bizOrderNo'];
        $notify_row['deposit_quantity'] = 0;
        $notify_row['deposit_notify_time']  = date('Y-m-d H:i:s');
        $notify_row['deposit_seller_id']  = $data['bizContent']['cusid'];
        $notify_row['deposit_is_total_fee_adjust']  = 0;
        $notify_row['deposit_total_fee']  = $data['bizContent']['amount']/100;
        $notify_row['deposit_price']  =  $data['bizContent']['amount']/100;
        $notify_row['deposit_buyer_id']  = $data['bizContent']['acct'];
        $notify_row['deposit_payment_type'] = self::payInterfacetrxcode($data['bizContent']['payInterfacetrxcode']);
        $notify_row['deposit_service']     = '';
        $notify_row['deposit_sign']        = $data['sign'];
        $notify_row['deposit_extra_param'] =  $data['bizContent']['extendInfo'];
        $notify_row['payment_channel_id']  = $this->payment["payment_channel_id"];
        $notify_row['deposit_trade_status'] = $data['bizContent']['status'] == "OK" ? 4 : 3;
        return $notify_row;
    }


    /**
     * 得到订单数据
     *
     * @access public
     */
    public function getOrderData( $order_id ){
        $data = $this->getOrderDetail( $order_id );
        $order_row = array();
        if( $data['state']){
            $data = $data['data'];
            $tradeLists = Consume_TradeModel::getInstance()->find(['allinpay_order_id' => $data['bizOrderNo']]);
            $order_id_row = array_column_unique($tradeLists,'order_id');
            $order_row["order_id"] = implode(",", $order_id_row);
            $order_row['deposit_trade_no'] = $data['orderNo'];
            $order_row['deposit_quantity'] = 0;
            $order_row['deposit_notify_time']  = date('Y-m-d H:i:s');
            $order_row['deposit_seller_id']  = $data['cusid'];
            $order_row['deposit_is_total_fee_adjust']  = 0;
            $order_row['deposit_total_fee']  = $data['amount']/100;
            $order_row['deposit_price']  =  $data['amount']/100;
            $order_row['deposit_buyer_id']  = $data['acct'];
            $order_row['deposit_payment_type'] = self::payInterfacetrxcode($data['payInterfacetrxcode']);
            $order_row['deposit_service']     = '';
            $order_row['deposit_sign']        = $data['sign'];
            $order_row['deposit_extra_param'] =  $data['extendInfo'];
            $order_row['deposit_trade_status'] = $data['orderStatus'];
        }
        return $order_row;
    }

    /**
     * 得到交易类型
     * @access public
     */
    public static function payInterfacetrxcode( $trxcode ){
        $payInterfacetrxcode = array(
            'VSP501' => '微信支付',
            'VSP502' => '微信支付撤销',
            'VSP503' => '微信支付退款',
            'VSP511' => '支付宝支付',
            'VSP512' => '支付宝支付撤销',
            'VSP513' => '支付宝支付退款',
            'VSP551' => '银联扫码支付',
            'VSP552' => '银联扫码撤销',
            'VSP553' => '银联扫码退货'
        );
        return $payInterfacetrxcode[$trxcode];
    }

    public function getChannelId(){
        return $this->payment['payment_channel_id'];
    }

    /**
     * [depositApply 充值申请]
     * @param array $order_row   订单信息
     * @param string $payMethod 支付方式
     * @return [type] [description]
     */
    public function depositApply( $order_row ){
        $param["bizOrderNo"] = self::setOrderid($order_row['order_id']);
        $param["bizUserId"]  = Allinpay_MemberService::getBizUserId($order_row['user_id']);
        $param["accountSetNo"] = $this->accountSetNo;
        $param["amount"] = $order_row['trade_payment_amount'] * 100;
        $param["fee"] = 0;
        $param["validateType"] = $this->getValidateType();
        $param["frontUrl"] = $this->frontUrl;
        $param["backUrl"]  = $this->backUrl;
        $parammethodobj = $this->getPayMethodParams($param["amount"],$this->payMethod);
        $param["payMethod"] = $parammethodobj;
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $this->getSourceid();
        $extendInfo = ['tradeType' => StateCode::TRADE_TYPE_DEPOSIT];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->depositApply($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
            $this->saveBizOrderNo($order_row['order_id'],$param["bizOrderNo"]);
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [consumeApply 消费申请]
     * @param array $order_row   订单
     * @param string $payMethod 支付方式
     * @return [type] [description]
     */
    public function consumeApply( $order_row ){
        $param["payerId"] = Allinpay_MemberService::getBizUserId($order_row['user_id']);
        $param["recieverId"] = '#yunBizUserId_B2C#';
        $param["amount"] = $order_row['trade_payment_amount'] * 100;
        $param["fee"] = 0;
        $param["bizOrderNo"] = self::setOrderId($order_row['order_id']);
        $param["validateType"] = $this->getValidateType();
        $param["splitRule"] = $this->getSplitRule($order_row);
        $param["frontUrl"]  = $this->frontUrl;
        $param["backUrl"]   = $this->backUrl;
        $parammethodobj = $this->getPayMethodParams($param["amount"],$this->payMethod);
        $param["payMethod"] = $parammethodobj;
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = self::getSourceid();
        $extendInfo = ['tradeType' => StateCode::TRADE_TYPE_SHOPPING,'payMethod' => $this->payMethod];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->consumeApply($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
            $this->saveBizOrderNo($order_row['order_id'],$param["bizOrderNo"]);
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [agentCollectApply 托管代收]
     * 支付方式【收银宝快捷支付】
     * @return [type] [description]
     */
    public function agentCollectApply(  $order_row )
    {
        $param["bizOrderNo"] = self::setOrderId($order_row['order_id']);
        $param["payerId"] = Allinpay_MemberService::getBizUserId($order_row['user_id']);//收款列表
        $param["recieverList"] = $this->getRecieverList($order_row);
        $param["tradeCode"] = "3001";
        $param["amount"] = $order_row['trade_payment_amount'] * 100;
        $param["backUrl"]  = $this->backUrl;
        $param["frontUrl"]  = $this->frontUrl;
        $param["validateType"] = $this->getValidateType();
        $param["payMethod"] = $this->getPayMethodParams($param["amount"],$this->payMethod);
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = self::getSourceid();
        $extendInfo = ['payMethod' => $this->payMethod];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->agentCollectApply($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
            $this->saveBizOrderNo($order_row['order_id'],$param["bizOrderNo"]);
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [signalAgentPay 单笔托管代付]
     */
    public function signalAgentPay( $order_row,$splitRuleList = [] ,$collectPayList = [])
    {
        $bizOrderNo  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', 'DF', date('Ymd')));
        $param["bizOrderNo"] = self::setOrderId($bizOrderNo);
        if( !$collectPayList ){
            //托管代收中的付款人列表
            $collectPayList[0]["bizOrderNo"] = $this->getBizOrderNo($order_row['order_id']);
            $collectPayList[0]["amount"] = $order_row['order_payment_amount'] * 100;
        }
        $param["collectPayList"] = $collectPayList;
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($order_row['seller_id']);
        $param["backUrl"]   = $this->backUrl;
        $param["amount"]    = $order_row['order_payment_amount'] * 100;
        $param["fee"] = 0;
        $param["accountSetNo"] = $this->accountSetNo;
        $param["tradeCode"] = "4001";
        $param['splitRuleList'] = $splitRuleList;
        $extendInfo = ['tradeType' => StateCode::TRADE_TYPE_SHOPPING];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->signalAgentPay($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [freezeMoney 冻结金额]
     */
    public function freezeMoney($user_id,$amount)
    {
        $bizFreezenNo  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', 'DJ', date('Ymd')));
        $param["bizFreezenNo"] = self::setOrderId($bizFreezenNo);
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($user_id);
        $param["accountSetNo"] = "400193";
        $param["amount"] = $amount * 100;
        $data = (new Allinpay_OrderService())->freezeMoney($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [unfreezeMoney 解冻金额]
     */
    public function unfreezeMoney($user_id,$amount,$bizFreezenNo)
    {
        $param["bizFreezenNo"] = $bizFreezenNo;
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($user_id);
        $param["accountSetNo"] = $this->accountSetNo;
        $param["amount"] = $amount * 100;
        $data = (new Allinpay_OrderService())->unfreezeMoney($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }
    /**
     * [payBGCode 确认支付（后台+短信验证码确认）]
     * 收银宝快捷支付确认支付
     * @return [type] [description]
     */
    public function payByBackSMS( $userId,$bizOrderNo,$verifCode )
    {
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($userId);
        $param["bizOrderNo"] = $bizOrderNo;
        $param["verificationCode"] = $verifCode;
        $param["consumerIp"] = get_ip();
        $data = (new Allinpay_OrderService())->payByBackSMS($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [payFront 确认支付（前台+密码确认）]
     * 收银宝网关支付确认支付
     * @return [type] [description]
     */
    public function payByPwd($userId,$bizOrderNo)
    {
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($userId);
        $param["bizOrderNo"] = $bizOrderNo;
        $param["jumpUrl"] = $this->frontUrl;
        $param["consumerIp"] = get_ip();
        (new Allinpay_OrderService())->payByPwd($param);
    }

    /**
     * [payFront 确认支付（前台+短信验证码确认）]
     * 收银宝网关支付确认支付
     * @return [type] [description]
     */
    public function payBySMS($userId,$bizOrderNo,$verificationCode = null)
    {
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($userId);
        $param["bizOrderNo"] = $bizOrderNo;
        $param["verificationCode"] = $verificationCode;
        $param["jumpUrl"] = $this->frontUrl;
        $param["consumerIp"] = get_ip();
        (new Allinpay_OrderService())->payBySMS($param);
    }

    /**
     * [withdrawApply 提现申请]
     * 支付方式默认为通联通代付
     * 提现方式默认为D0到账
     * @return [type] [description]
     */
    public function withdrawApply($order_row,$bankCardNo)
    {
        $param["bizOrderNo"] = self::setOrderId($order_row['order_id']);;
        $param["bizUserId"]  = Allinpay_MemberService::getBizUserId($order_row['buyer_id']);
        $param["accountSetNo"] = $this->accountSetNo;
        $param["amount"] = $order_row['order_payment_amount'] * 100;
        $param["fee"] = 0;
        $param["validateType"] = 1;
        $param["backUrl"] = $this->backUrl;
        $param["bankCardNo"] = $bankCardNo;
        $param["bankCardPro"] = 0;
        $param['withdrawType'] = 'D0';
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $this->getSourceid();
        $extendInfo = ['tradeType' => StateCode::TRADE_TYPE_WITHDRAW];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->withdrawApply($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [refund 退款申请]
     * 支持充值、消费、托管代收（未代付、已代付）、平台转账订单发起退款。
     * 支持个人会员、企业会员相关订单的退款，不支持平台自身发起订单的退款。
     * @return [type] [description]
     */
    public function refund( $return_row,$refundList = [] )
    {
        $param["bizOrderNo"] = self::setOrderId($return_row['return_id']);
        $param["oriBizOrderNo"] = $this->getBizOrderNo($return_row['order_id']);
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($return_row['buyer_user_id']);
        $param["refundType"] = "D0";
        $param["refundList"] = $refundList;
        $param["amount"]  = $return_row['return_refund_amount'] * 100;
        $param["backUrl"] = $this->backUrl;
        $extendInfo = ['payMethod' => $this->payMethod];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->refund($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [applicationTransfer 平台转账]
     * 目前只支持从平台标准余额账户集、保证金账户、营销专用账户、预付卡账户集和自定义 A 帐户转账到用户托管账户余额。
     * 源帐户集：标准余额账户集、平台保证金账户、营销专用账户、预付卡账户集和自定义 A 帐户所属的账户集。
     * 目标账户集：通商云分配给业务端的托管专用账户集。
     * @return [type] [description]
     */
    public function applicationTransfer()
    {
        $param["bizTransferNo"] = "yunno".date("Ymdhis");
        $param["sourceAccountSetNo"] = "100001";
        $param["targetBizUserId"] = "TLSXTESTUSER";
        $param["targetAccountSetNo"] = "400193";
        $param["amount"] = 2;
        $param["backUrl"] = $this->backUrl;
        $extendInfo = ['tradeType' => StateCode::TRADE_TYPE_TRANSFER_GATHERING,'payMethod' => $this->payMethod];
        $param["extendInfo"] = json_encode($extendInfo);
        $data = (new Allinpay_OrderService())->applicationTransfer($param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
            $this->saveOrderDetail($data['data']['bizOrderNo']);
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [queryBalance 查询余额]
     * @return [type] [description]
     */
    public function queryBalance( $userId)
    {
        $bizUserId = Allinpay_MemberService::getBizUserId($userId);
        $accountSetNo = $this->accountSetNo;
        $data = (new Allinpay_OrderService())->queryBalance($bizUserId,$accountSetNo);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [getOrderDetail 查询订单状态]
     * @return [type] [description]
     */
    public function getOrderDetail( $bizOrderNo )
    {
        $data = (new Allinpay_OrderService())->getOrderDetail($bizOrderNo);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;

        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }
    /**
     * [queryInExpDetail 查询账户收支明细]
     * @return [type] [description]
     */
    public function queryInExpDetail($userId,$timestart = null,$timeend = null,$startPosition = 1,$queryNum = 100 )
    {
        $bizUserId = Allinpay_MemberService::getBizUserId($userId);
        if( !$timestart ){
            $timestart = date("Y-m-d H:i:s",strtotime("-30 day"));
        }
        if( !$timeend ){
            $timeend = date("Y-m-d",time());
        }
        $data = (new Allinpay_OrderService())->queryInExpDetail($bizUserId,$timestart,$timeend,$startPosition,$queryNum);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;

        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }



    /**
     * 获取不同支付所需参数
     * 支持查询平台在通商云系统中各账户集余额
     *[
     *  WECHATPAY_MINIPROGRAM 微信小程序支付（收银宝）
     *  WECHAT_PUBLIC 微信JS支付（公众号）——收银宝
     *  SCAN_ALIPAY 支付宝扫码支付(正扫) —— 收银宝
     *  ALIPAY_SERVICE 支付宝 JS 支付 （生活号）— —收银宝
     *  QUICKPAY_VSP 收银宝快捷支付
     *]
     * APP支付使用首映宝正扫来封装
     * @return [type] [description]
     */
    public function getPayMethodParams( $amount,$payMethod,$options = []){
        $parammethod = array();
        if( 'WECHATPAY_MINIPROGRAM' == $payMethod ){
            $parammethod['limitPay'] = "no_credit";
            $parammethod["amount"] = $amount;
            $parammethod['acct'] = $this->getOpenid();
        } elseif( 'SCAN_WEIXIN' == $payMethod ){
            $parammethod['limitPay'] = "no_credit";
            $parammethod["amount"] = $amount;
        } elseif( 'WECHAT_PUBLIC' == $payMethod ){
            $parammethod['limitPay'] = "no_credit";
            $parammethod["amount"] = $amount;
            $parammethod["acct"] = $this->getOpenid();
        } elseif( 'SCAN_ALIPAY' == $payMethod ){
            $parammethod['limitPay'] = "no_credit";
            $parammethod["amount"] = $amount;
        } elseif( 'ALIPAY_SERVICE' == $payMethod ){
            $parammethod["amount"] = $amount;
            $parammethod["acct"] = $this->getOpenid();
        } elseif( 'BALANCE' == $payMethod ){
            $parammethod[0]["accountSetNo"]="400193";
            $parammethod[0]["amount"]= $amount;
        } elseif( 'QUICKPAY_VSP' == $payMethod ){
            $parammethod['amount'] = $amount;
            $parammethod['bankCardNo'] =s('bankCardNo');
        } elseif( 'QUICKPAY_TLT' == $payMethod ){
            $parammethod['amount'] = $amount;
            $parammethod['bankCardNo'] =s('bankCardNo');
        } elseif( 'GATEWAY_VSP' == $payMethod ){
            $parammethod["amount"]= $amount;
            //$parammethod[0]["gateid"]= '0100';
            $parammethod["paytype"]= 'B2C,B2B';
        }

        $parammethodobj[$payMethod] = $parammethod;
        return $parammethodobj;
    }

    /**
     * 获取分账规则
     * @return [type] [description] 支付采用批量代收
     */
    public function getSplitRule( $order_row ){

        $order_id_row = explode(',',$order_row['order_id']);
        $trade_rows = Consume_TradeModel::getInstance()->find( array('order_id' => $order_id_row) );

        $splitRuleList = array();
        $user_id_row   = array();

        foreach ($trade_rows as $order_id => $trade_row ) {
            $admin_id = '#yunBizUserId_B2C#';
            $user_id_row[] = $trade_row['seller_id'];
            if( $trade_row['order_commission_fee'] > 0 ){
                if( $splitRuleList[$admin_id] ){
                    $splitRuleList[$admin_id]['amount'] += $trade_row['order_commission_fee'] * 100;
                } else {
                    $splitRuleList[$admin_id]['bizUserId'] = $admin_id;
                    $splitRuleList[$admin_id]['amount'] = $trade_row['order_commission_fee'] * 100;
                    $splitRuleList[$admin_id]['fee'] = 0;
                    $splitRuleList[$admin_id]['remark'] = '消费订单分账';
                    $splitRuleList[$admin_id]['accountSetNo'] = '100001';
                }
            }

            //平台分账 分站分佣
            if( $splitRuleList[$admin_id] ){
                $commission_subsite_one_ammount_user_id = Allinpay_MemberService::getBizUserId($trade_row['commission_subsite_one_ammount_user_id']);
                $user_id_row[] = $trade_row['commission_subsite_one_ammount_user_id'];
                if( $commission_subsite_one_ammount_user_id && $trade_row['commission_subsite_one_ammount'] ){
                    if( $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id] ){
                        $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id]['amount'] += round($trade_row['commission_subsite_one_ammount'] * 100);
                    } else {
                        $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id]['bizUserId'] = $commission_subsite_one_ammount_user_id;
                        $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id]['amount'] = round($trade_row['commission_subsite_one_ammount'] * 100);
                        $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id]['fee'] = 0;
                        $splitRuleList[$admin_id]['splitRuleList'][$commission_subsite_one_ammount_user_id]['remark'] = '分站佣金分账';
                    }
                }
            }
        }

        foreach ($splitRuleList as $key => $row ) {
            if( $row['amount'] <= 0 ){
                unset($splitRuleList[$key]);
            }
        }

        return array_values($splitRuleList);
    }


    /**
     * 获取收款人列表
     * @return [type] [description]
     */
    public function getRecieverList( $order_row ){
        $order_id_row = explode(',',$order_row['order_id']);
        $trade_rows = Consume_TradeModel::getInstance()->find(array('order_id' => $order_id_row));

        $recieverList = array();
        $user_id_row  = array();
        $allinpayUser = AllinpayUser::getInstance();
        foreach ($trade_rows as $order_id => $trade_row ) {
            $allinpayUser->setAllinpayUser($trade_row['seller_id']);
        }
        $allinpayUser->checkAllinpayUser();

        foreach ($trade_rows as $order_id => $trade_row ) {
            $seller_id = Allinpay_MemberService::getBizUserId($trade_row['seller_id']);
            $user_id_row[] = $trade_row['seller_id'];
            if( $recieverList[$seller_id] ){
                $recieverList[$seller_id]['amount'] += $trade_row['order_payment_amount'] * 100;
            } else {
                $recieverList[$seller_id]['bizUserId'] = $seller_id;
                $recieverList[$seller_id]['amount'] = $trade_row['order_payment_amount'] * 100;
            }
        }

        foreach ($recieverList as $key => $row ) {
            if( $row['amount'] <= 0 ){
                unset($recieverList[$key]);
            }
        }

        return array_values($recieverList);
    }

    /**
     * 获取bizOrderNo
     * @return [type] [description]
     */
    public function getBizOrderNo( $order_id ){
        $trade = Consume_TradeModel::getInstance()->findOne(array('order_id' => $order_id));
        return $trade['allinpay_order_id'];
    }

    /**
     * [saveBizOrderNo 储存订单号]
     * @return [type] [description]
     */
    public function saveBizOrderNo( $order_id,$bizOrderNo ){
        //1.先从pay_consume_trade表里面获取
        $tradeRow = Consume_TradeModel::getInstance()->findOne(['order_id' => $order_id]);
        if($tradeRow){
            $flag = Consume_TradeModel::getInstance()->editCond(array('order_id' => $order_id), array(
                'allinpay_order_id' => $bizOrderNo
            ));
        }else{
            //2 从pay_consume_trade_combine表里面获取
            $tradeRow = Consume_TradeCombineModel::getInstance()->getOne($order_id);
            if($tradeRow){
                $orderIds = $tradeRow['order_ids'];
                return Consume_TradeModel::getInstance()->editCond(array('order_id' => $orderIds), array(
                    'allinpay_order_id' => $bizOrderNo
                ));
            }
        }
    }

    /**
     * 获取SOURCEID
     * @return [SOURCEID] [description]
     */
    public function getSourceid(){
        return Zero_Utils_Device::isMobile() ? 1 : 2;
    }

    /**
     * 获取ORDERID
     * @return [ORDERID] [description]
     */
    public static function setOrderId($order_id){
        return  md5($order_id.uniqid());
    }

    /**
     * 获取验证方式
     * @return [type] [description]
     */
    public function getValidateType( $validateType = 0 ){
        
        if( !$validateType ){
            if( 'BALANCE' == $this->payMethod || 'QUICKPAY_VSP' == $this->payMethod || 'QUICKPAY_TLT' == $this->payMethod ){
                $validateType = 1;
            } else {
                $validateType = 0;
            }
        }
        return $validateType;
    }

    /**
     * 处理付款信息
     * @return [type] [description]
     */
    public function processingPayInfo( $data ){
        $out_trade_no = $data['bizOrderNo'];
        $payInfo = $data['payInfo'];

        if( 'GATEWAY_VSP' == $this->payMethod ){
            $this->payBySMS($data['bizUserId'],$data['bizOrderNo']);
        }
        elseif( 'SCAN_WEIXIN' == $this->payMethod || 'SCAN_ALIPAY' == $this->payMethod || 'SCAN_WEIXIN_ORG' == $this->payMethod || 'SCAN_ALIPAY_ORG' == $this->payMethod){
            if(  Zero_Utils_Device::isMobile() ){

                location_to($payInfo);
                die();
            }
            $base_url = Zero_Registry::get('base_url');
            $check_url = $this->checkUrl;
            $jump_url  = $this->frontUrl.'?bizOrderNo='.$out_trade_no;
            $url_data  = $payInfo;
            print <<<EOT
<!DOCTYPE html>
<html>
<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="text/javascript" src="https://cdn.bootcdn.net/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
    <title>二维码</title>
    <style type="text/css">
    body {
        background:#fff;
        width: 100%;
        z-index: -10;
        padding: 0;
    }
    </style>
</head>
<body>
<div id="content" align="center">
    <div style="margin-left: 10px;margin-top:100px;color:#556B2F;font-size:30px;font-weight: bolder;">扫描支付模式</div><br/>
    <img alt="模式二扫码支付" src="{$base_url}/shop/api/qrcode.php?data={$url_data}" style="width:300px;height:px;"/>
</div>
<script type="text/javascript">
    var ajaxlock = false;
    var ajaxhandle;

    function synclogin(){

        if (!ajaxlock) {

            $.post("{$check_url}",{bizOrderNo:"{$out_trade_no}"},function(json){
                //console.log(json);
                if (json.status) {
                    console.log(json.status);
                    if (json.status==200) {
                        alert('付款成功');
                        ajaxlock = true;
                        window.location.href = "{$jump_url}";
                        clearInterval(ajaxhandle);
                    }
                }
                ajaxlock = false;
            },'json');
        }
    }
    $(function(){
        ajaxhandle = setInterval("synclogin()",5000);
    });
</script>
</body>
</html>
EOT;

        } elseif ( 'WECHATPAY_PUBLIC' == $this->payMethod || 'WECHATPAY_PUBLIC_OPEN' == $this->payMethod || 'WECHATPAY_MINIPROGRAM' == $this->payMethod || 'WECHAT_PUBLIC_ORG' == $this->payMethod ) {

            $jsApiParameters = $payInfo;
            $jump_url  = $this->frontUrl.'?bizOrderNo='.$out_trade_no;
            print <<<EOT
<html>
<head>
    <meta http-equiv="content-type" content="text/html;charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>微信支付样例-支付</title>
    <script type="text/javascript">
	//调用微信JS api 支付
	function jsApiCall()
	{
		WeixinJSBridge.invoke(
			'getBrandWCPayRequest',
			{$jsApiParameters},
			function(res){
				WeixinJSBridge.log(res.err_msg);

				if (res.err_msg == "get_brand_wcpay_request:ok")
				{
                    alert('支付成功');
				    window.location.href = "{$jump_url}";
				}
				else
				{
                    if (res.err_msg == "get_brand_wcpay_request:cancel")
                    {
				        alert('取消支付');
                        history.back(-1);
                    }
				    else
				    {
				        alert(res.err_code+res.err_desc+res.err_msg);
                        history.back(-1);
				    }
				}
			}
		);
	}

	function callpay()
	{
		if (typeof WeixinJSBridge == "undefined"){
		    if( document.addEventListener ){
		        document.addEventListener('WeixinJSBridgeReady', jsApiCall, false);
		    }else if (document.attachEvent){
		        document.attachEvent('WeixinJSBridgeReady', jsApiCall);
		        document.attachEvent('onWeixinJSBridgeReady', jsApiCall);
		    }
		}else{
		    jsApiCall();
		}
	}
	
	window.onload = function(){
		if (typeof WeixinJSBridge == "undefined"){
		    if( document.addEventListener ){
		        document.addEventListener('WeixinJSBridgeReady', callpay, false);
		    }else if (document.attachEvent){
		        document.attachEvent('WeixinJSBridgeReady', callpay);
		        document.attachEvent('onWeixinJSBridgeReady', callpay);
		    }
		}else{
			callpay();
		}
	};
	</script>

</head>
<body>
	<!--
    <br/>
    <font color="#9ACD32"><b>该笔订单支付金额为<span style="color:#f00;font-size:50px">1分</span>钱</b></font><br/><br/>
	<div align="center">
		<button style="width:210px; height:50px; border-radius: 15px;background-color:#FE6714; border:0px #FE6714 solid; cursor: pointer;  color:white;  font-size:16px;" type="button" onclick="callpay()" >立即支付</button>
	</div>-->
</body>
</html>
EOT;

        } elseif ( 'WECHATPAY_H5_OPEN' == $this->payMethod || 'ALIPAY_MWEB_OPEN' == $this->payMethod ) {
            $mweb_url  = $payInfo;
            $mweb_url .= '&redirect_url='.urlencode($this->frontUrl.'?bizOrderNo='.$out_trade_no );
            location_to($mweb_url);
        } elseif ( 'BALANCE' == $this->payMethod || 'QUICKPAY_VSP' == $this->payMethod || 'QUICKPAY_TLT' == $this->payMethod ) {
            $jump_url  =  $this->frontUrl.'?bizOrderNo='.$data['bizOrderNo'];
            $check_url = url('Index', 'checkPayVerify', 'pay', '', array(), 'default', 'json',  Zero_Registry::get('base_url') . '/account.php', true);

            $base_url = Zero_Registry::get('base_url');
            $order = $this->getOrderDetail($data['bizOrderNo']);

            if( $order['data']['orderStatus'] == 1 ){
                print <<<EOT
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="content-type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="text/javascript" charset="UTF-8" src="https://cdn.staticfile.org/jquery/1.10.2/jquery.min.js"></script>
    <script type="text/javascript" charset="UTF-8" src="{$base_url}/account/static/src/common/js/plugins/layer/layer.js"></script>
    <title>短信验证码</title>
</head>
<body>
<script type="text/javascript">
;!function(){
layer.ready(function(){ 
  
    layer.prompt({
      title: '输入短信验证码，并确认', 
      formType: 0,
      closeBtn:0,
      btn2: function(){
        window.history.go(-1);
      }
    },
    function(value, index, elem){
        if( value ){
            $.post("{$check_url}",{bizUserId:"{$order['data']['buyerBizUserId']}",bizOrderNo:"{$data['bizOrderNo']}",verifyCode:value},function(json){
                if (json.status) {
                    if (json.status==200) {
                        alert('付款成功');
                        window.location.href = "{$jump_url}";
                         layer.close(index);
                    } else {
                        alert(json.msg);
                    }
                }
            },'json');
           
        }
    });
});

}();

</script>
</body>
</html>
EOT;
                die;
            } else {
                location_to($jump_url);
            }
        }

        die();
    }
}