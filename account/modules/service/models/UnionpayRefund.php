<?php


class UnionpayRefund implements Refund
{

    public function doRefund($return)
    {
        Zero_Log::log(json_encode($return), 'return', Zero_Log::INFO);
        $returnId = $return['return_id'];
        $userId = $return['buyer_user_id'];
        $storeId  = $return['store_id'];
        $store = Store_BaseModel::getInstance()->getOne($storeId);
        $sellerId = $store['user_id'];
        if (!$sellerId)
        {
            throw new Exception(__('卖家信息有误'));
        }
        if (!$userId)
        {
            throw new Exception(__('买家信息有误'));
        }
        //当前订单需要支付额度
        $returnRefundAmount   = $return['return_refund_amount'];
        if(!$returnRefundAmount || !$returnRefundAmount < 0){
            throw new Exception(__('退款金额有误'));
        }

        $orderInfo = Order_InfoModel::getInstance()->getOne($return['order_id']);
        $orderbase = Order_BaseModel::getInstance()->getOne($return['order_id']);
        if(!$orderInfo ||!$orderbase){
            throw new Exception(__('订单信息有误'));
        }

        $flagRow = [];
        // 如果是银联支付的原路返回
        $param = array();
        $param["billno"] = $orderInfo["billno"] ;
        $param["order_id"] = $orderInfo["order_id"] ;
        $param["order_is_paid"] = $orderInfo["order_is_paid"] ;
        $param["unipaytype"] = $orderInfo["unipaytype"] ; // 支付的方式 银联里面选择的支付方式
        $param["unpayinfo"] = $orderInfo["unpayinfo"] ;// 发送支付的信息
        $param["payment_type"] = $orderInfo["payment_type"] ; // 3 支付方式 ，3 表示银联的
        $param["refundAmount"] =  $returnRefundAmount ;
        $param["order_payment_amount"] = $orderbase["order_payment_amount"];
        $param["unipay_status"] = $orderInfo["unipay_status"];
        $Payment_UniPay = new Payment_UniPay();
        $flag = $Payment_UniPay -> refund($param);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }

        // 更新一下银联的退款信息
        $yinResult =  $Payment_UniPay ->getResult();
        if($yinResult){
            $return_id  = $return['return_id'];
            $resultData = $yinResult["data"] ;
            $data_column = array();
            $data_column["yinmerOrderId"] = $resultData["merOrderId"];
            $data_column["yinseqId"] = $resultData["seqId"];
            $data_column["yintargetOrderId"] = $resultData["targetOrderId"];
            $data_column["yinrefundTargetOrderId"] = $resultData["refundTargetOrderId"];
            $data_column["yinrefundStatus"] = $resultData["refundStatus"];
            $data_column["yinrefundAmount"] = $resultData["refundAmount"];
            $data_column["yinrefundInvoiceAmount"] = $resultData["refundInvoiceAmount"];
            $data_column["yinbillNo"] = $resultData["billNo"];
            $data_column["yinrefundOrderId"] = $resultData["refundOrderId"];
            $data_column["yinRetype"] = $resultData["yinRetype"];
            Order_ReturnModel::getInstance() ->edit( $return_id,$data_column);
        }

        $time = time();
        $buyerRecord = [];//买家流水记录
        $buyerRecord['order_id'] = $returnId;
        $buyerRecord['user_id'] = $userId;
        $buyerRecord['record_date'] = date('Y-m-d', $time);
        $buyerRecord['record_year'] = date('Y', $time);
        $buyerRecord['record_month'] = date('n', $time);
        $buyerRecord['record_day'] = date('j', $time);
        $buyerRecord['record_title'] = __('退款单:') . $return['return_id'];
        $buyerRecord['record_time']  = date('Y-m-d H:i:s', $time);
        $buyerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
        $buyerRecord['record_money']  = $returnRefundAmount;
        $buyerRecord['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;
        //修改用户余额
        $buyerResource = ['user_money' => $returnRefundAmount];
        $flag = User_ResourceModel::getInstance()->edit($userId, $buyerResource, true);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }
        //添加流水记录
        $flag = Consume_RecordModel::getInstance()->add($buyerRecord);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('添加退款记录失败'));
        }

        $sellerRecord = [];//买家流水记录
        $sellerRecord['order_id'] = $returnId;
        $sellerRecord['user_id'] = $sellerId;
        $sellerRecord['record_date'] = date('Y-m-d', $time);
        $sellerRecord['record_year'] = date('Y', $time);
        $sellerRecord['record_month'] = date('n', $time);
        $sellerRecord['record_day'] = date('j', $time);
        $sellerRecord['record_title'] = __('退款单:') . $return['return_id'];
        $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
        $sellerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
        $sellerRecord['record_money']  = -$returnRefundAmount;
        $sellerRecord['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;

        //商家余额  先从冻结余额里面退 如果不足就从可用余额里面退 如果商家余额不足 继续退款 必须保证用户的钱可退 退款之后商家的余额为负值
        $sellerResource = User_ResourceModel::getInstance()->getOne($userId);
        $userMoney = $sellerResource['user_money'];//可用余额
        $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额
        $sellerResourceArr = [];
        if($userMoneyFrozen > $returnRefundAmount){
            $sellerResourceArr['user_money_frozen'] = -$returnRefundAmount;
        }elseif( $userMoney + $userMoneyFrozen > $returnRefundAmount ){
            $sellerResourceArr['user_money_frozen'] = -$userMoneyFrozen;
            $sellerResourceArr['user_money'] = -($returnRefundAmount - $userMoneyFrozen);
        }else{
            $sellerResourceArr['user_money'] = -$userMoney;
            $sellerResourceArr['user_money_frozen'] = -($returnRefundAmount - $userMoney);
        }
        $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResourceArr, true);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }
        $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('添加退款记录失败'));
        }

        // 平台退回佣金
        $returnCommisionFee = $return['return_commision_fee'];
        if($returnCommisionFee > 0){
            $adminResource = User_ResourceModel::getInstance()->getOne(PLANTFORM_UID);
            //先从冻结余额里面退再从可用余额里面退必须保证用户可以退款
            $userMoney = $adminResource['user_money'];//可用余额
            $userMoneyFrozen = $adminResource['user_money_frozen'];//冻结余额
            $adminResourceArr = [];
            if($userMoney > $returnCommisionFee){
                $adminResourceArr['user_money_frozen'] = -$returnCommisionFee;
            }elseif( $userMoney + $userMoneyFrozen > $returnCommisionFee ){
                $adminResourceArr['user_money_frozen'] = -$userMoneyFrozen;
                $adminResourceArr['user_money'] = -($returnCommisionFee - $userMoneyFrozen);
            }else{
                $adminResourceArr['user_money'] = -$userMoney;
                $adminResourceArr['user_money_frozen'] = -($returnCommisionFee - $userMoney);
            }
            $flag = User_ResourceModel::getInstance()->edit(PLANTFORM_UID, $adminResourceArr, true);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('用户退款失败'));
            }

            $adminRecord = [];//买家流水记录
            $adminRecord['order_id'] = $returnId;
            $adminRecord['user_id'] = PLANTFORM_UID;
            $adminRecord['record_date'] = date('Y-m-d', $time);
            $adminRecord['record_year'] = date('Y', $time);
            $adminRecord['record_month'] = date('n', $time);
            $adminRecord['record_day'] = date('j', $time);
            $adminRecord['record_title'] = __('退款单:') . $return['return_id'];
            $adminRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $adminRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $adminRecord['record_money']  = -$returnCommisionFee;
            $adminRecord['trade_type_id']  = StateCode::TRADE_TYPE_COMMISSION;
            $flag = Consume_RecordModel::getInstance()->add($adminRecord);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('添加流水记录失败'));
            }
        }
        return is_ok($flagRow) ? $returnId : false;
    }
}