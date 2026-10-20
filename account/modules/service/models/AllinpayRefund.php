<?php
class AllinpayRefund implements Refund
{

    public function doRefund($return)
    {
        //当前订单需要支付额度
        $returnRefundAmount   = $return['return_refund_amount'];
        $Payment_Allinpay = new Payment_Allinpay();
        $returnId = $return['return_id'];
        $userId   = $return['buyer_user_id'];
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
        if ($returnRefundAmount > 0)
        {
            $refundList = [];//退款列表
            $refundList[0]["bizUserId"] = Allinpay_MemberService::getBizUserId($return['seller_user_id']);
            $refundList[0]["amount"] = $return['return_refund_amount'] * 100;

            //原路返回
            $res = $Payment_Allinpay->refund($return,$refundList);
            if( !$res['state'] ){
                throw new Exception(__($res['msg']));
            }

            //退款都是先从冻结资金里面扣
            $userBalance = User_BalanceModel::getInstance();
            $userBalanceRow = $userBalance->findOne(['user_id' => $return['seller_id'],'order_no' => $return['order_id']]);
            if($userBalanceRow && $userBalanceRow['freezen_state'] == 1){
                $res = $Payment_Allinpay->unfreezeMoney( $userBalanceRow['user_id'],$returnRefundAmount,$userBalanceRow['freezen_no'] );
                if($res['state']){
                    $flag = $userBalance->unfreeze($userBalanceRow['id'],$returnRefundAmount);
                }
            }

            $orderData = Order_DataModel::getInstance()->getOne($return['order_id']);
            $orderBase = Order_BaseModel::getInstance()->getOne($return['order_id']);
            if($orderData['order_commission_fee']){
                $adminBalance = $userBalance->findOne(['user_id' => 10001,'order_no' => $return['order_id']]);
                if($adminBalance && $adminBalance['freezen_state'] == 1 ){
                    $admin_id = '#yunBizUserId_B2C#';
                    $amount   = round($returnRefundAmount / $orderBase['order_payment_amount'] * $orderData['order_commission_fee'] * 100);
                    $res = $Payment_Allinpay->unfreezeMoney( $admin_id,$amount,$adminBalance['freezen_no'] );
                    if($res['state']){
                        $flag = $userBalance->unfreeze($admin_id,$amount);
                    }
                }
            }

            if($orderData['subsite_order_commission_fee'] && $orderData['subsite_user_id']){
                $subsiteBalance = $userBalance->findOne(['user_id' => $orderData['subsite_user_id'],'order_no' => $return['order_id']]);
                if($subsiteBalance && $subsiteBalance['freezen_state'] == 1 ){
                    $amount   = round($returnRefundAmount / $orderBase['order_payment_amount'] * $orderData['subsite_order_commission_fee'] * 100);
                    $res = $Payment_Allinpay->unfreezeMoney( $orderData['subsite_user_id'],$amount,$subsiteBalance['freezen_no'] );
                    if($res['state']){
                        $flag = $userBalance->unfreeze($orderData['subsite_user_id'],$amount);
                    }
                }
            }

            //记录流水
            $flagRow = [];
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
            $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('添加退款记录失败'));
            }
            // 平台退回佣金
            $returnCommisionFee = $return['return_commision_fee'];
            if($returnCommisionFee > 0){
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

            return $return['return_id'];
        }
        throw new Exception('退款金额有误');
    }


}