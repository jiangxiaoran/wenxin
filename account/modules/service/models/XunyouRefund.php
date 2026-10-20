<?php


class XunyouRefund implements Refund
{
    // 原则是原路返回
    public function doRefund($return)
    {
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
        $time = time();
        $flagRow = [];

        // 1 平台先退佣金给商家
        // 2：商家退钱给买家


        // 平台退回佣金
        $returnCommisionFee = $return['return_commision_fee'];
        if($returnCommisionFee > 0){
            $adminResource = User_ResourceModel::getInstance()->getOne(PLANTFORM_UID);
            //先从冻结余额里面退再从可用余额里面退必须保证用户可以退款
            $userMoney = $adminResource['user_money'];//可用余额
            $userMoneyFrozen = $adminResource['user_money_frozen'];//冻结余额
            $adminResourceArr = [];

            if($userMoneyFrozen >= $returnCommisionFee){
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = -$returnCommisionFee;
            }else{
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
                $user_money_returncash = $returnCommisionFee - $userMoneyFrozen ;
                // 减去账户余额
                $adminResourceArr['user_money'] = "-".$user_money_returncash ;
            }
            $flag = User_ResourceModel::getInstance()->edit(PLANTFORM_UID, $adminResourceArr, true);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('平台佣金退款失败'));
            }
            $adminRecord = [];//流水记录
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
                throw new Exception(__('添加平台佣金流水记录失败'));
            }

            // 给卖家增加账户余额
            // 佣金退回给卖家
            $sellerRecord = [];//买家流水记录
            $sellerRecord['order_id'] = $returnId;
            $sellerRecord['user_id'] = $sellerId;
            $sellerRecord['record_date'] = date('Y-m-d', $time);
            $sellerRecord['record_year'] = date('Y', $time);
            $sellerRecord['record_month'] = date('n', $time);
            $sellerRecord['record_day'] = date('j', $time);
            $sellerRecord['record_title'] = __('退款单:') . $return['return_id'];
            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $sellerRecord["record_money"] = $returnCommisionFee ;
            $sellerRecord["payment_met_id"] = PaymentModel::PAYMENT_MET_MONEY ;
            $sellerRecord["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ;
            $sellerRecord['record_title']=  $sellerRecord['record_title']."【退交易佣金】";
            //添加流水记录
            $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('添加佣金退款记录失败'));
            }
            //修改用户余额
            $sellerResource = [] ;
            $sellerResource = ['user_money_frozen' => $returnCommisionFee];
            $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResource, true);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('平台退佣金失败'));
            }
        }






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


        $return_store_refund_amount = $return['return_store_refund_amount'];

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
        $sellerResource = User_ResourceModel::getInstance()->getOne($sellerId);
        $userMoney = $sellerResource['user_money'];//可用余额
        $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额


        $sellerResourceArr = [];
        if($userMoneyFrozen >= $returnRefundAmount){
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = -$returnRefundAmount;
        }else{
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
            $user_money_returncash = $returnRefundAmount - $userMoneyFrozen ;
            // 减去账户余额
            $sellerResourceArr['user_money'] = "-".$user_money_returncash ;
        }

        $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResourceArr, true);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }
        $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('添加退款记录失败'));
        }

        return is_ok($flagRow) ? $returnId : false;
    }

    // 备份

    // 原则是原路返回
    public function doRefundBak($return)
    {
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
        $time = time();
        $flagRow = [];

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

        // 佣金
        $returnCommisionFee = $return['return_commision_fee'];
        if($returnCommisionFee > 0){
            $returnRefundAmount -= $returnCommisionFee;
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
        $sellerResource = User_ResourceModel::getInstance()->getOne($sellerId);
        $userMoney = $sellerResource['user_money'];//可用余额
        $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额

        $sellerResourceArr = [];
        if($userMoneyFrozen >= $returnRefundAmount){
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = -$returnRefundAmount;
        }else{
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
            $user_money_returncash = $returnRefundAmount - $userMoneyFrozen ;
            // 减去账户余额
            $sellerResourceArr['user_money'] = "-".$user_money_returncash ;
        }

        $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResourceArr, true);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }
        $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('添加退款记录失败'));
        }

        // 佣金
        $returnCommisionFee = $return['return_commision_fee'];
        if($returnCommisionFee > 0){
//            $adminResource = User_ResourceModel::getInstance()->getOne(PLANTFORM_UID);
//            //先从冻结余额里面退再从可用余额里面退必须保证用户可以退款
//            $userMoney = $adminResource['user_money'];//可用余额
//            $userMoneyFrozen = $adminResource['user_money_frozen'];//冻结余额
//            $adminResourceArr = [];
//            if($userMoneyFrozen >= $returnCommisionFee){
//                // 减去冻结资金
//                $adminResourceArr['user_money_frozen'] = -$returnCommisionFee;
//            }else{
//                // 减去冻结资金
//                $adminResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
//                $user_money_returncash = $returnCommisionFee - $userMoneyFrozen ;
//                // 减去账户余额
//                $adminResourceArr['user_money'] = "-".$user_money_returncash ;
//            }
//            $flag = User_ResourceModel::getInstance()->edit(PLANTFORM_UID, $adminResourceArr, true);
//            if(check_rs($flag,$flagRow) === false){
//                throw new Exception(__('平台佣金退款失败'));
//            }
            $adminRecord = [];//流水记录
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
                throw new Exception(__('操作失败'));
            }

            // 给卖家增加账户余额
            // 佣金退回给卖家
//            $sellerRecord = [];//买家流水记录
//            $sellerRecord['order_id'] = $returnId;
//            $sellerRecord['user_id'] = $sellerId;
//            $sellerRecord['record_date'] = date('Y-m-d', $time);
//            $sellerRecord['record_year'] = date('Y', $time);
//            $sellerRecord['record_month'] = date('n', $time);
//            $sellerRecord['record_day'] = date('j', $time);
//            $sellerRecord['record_title'] = __('退款单:') . $return['return_id'];
//            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
//            $sellerRecord["record_money"] = $returnCommisionFee ;
//            $sellerRecord["payment_met_id"] = PaymentModel::PAYMENT_MET_MONEY ;
//            $sellerRecord["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ;
//            $sellerRecord['record_title']=  $sellerRecord['record_title']."【退交易佣金】";
//            //添加流水记录
//            $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
//            if(check_rs($flag,$flagRow) === false){
//                throw new Exception(__('添加佣金退款记录失败'));
//            }
//            //修改用户余额
//            $sellerResource = [] ;
//            $sellerResource = ['user_money_frozen' => $returnCommisionFee];
//            $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResource, true);
//            if(check_rs($flag,$flagRow) === false){
//                throw new Exception(__('平台退佣金失败'));
//            }
        }

        return is_ok($flagRow) ? $returnId : false;
    }




}