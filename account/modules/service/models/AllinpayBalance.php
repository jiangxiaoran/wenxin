<?php


class AllinpayBalance extends Balance
{

    public $service;
    /**
     * AllinpayBalance constructor.
     */
    public function __construct($userId)
    {
        $this->service = new Allinpay_OrderService();
        $data = $this->service->queryBalance($userId);
        if($data['state']){
            $this->allAmount = $data['data']['allAmount'] / 100;
            $this->freezenAmount = $data['data']['freezenAmount'] / 100;
        }
    }

    public function freezeMoney($userId,$amount)
    {
        // TODO: Implement freezeMoney() method.
    }

    public function unfreezeMoney($userId,$amount)
    {
        // TODO: Implement unfreezeMoney() method.
    }

    //托管代付
    public function agentPay( $orderId ){
        $orderBase = Order_BaseModel::getInstance()->getOne($orderId);
        $orderData = Order_DataModel::getInstance()->getOne($orderId);
        $orderRow = $orderBase + $orderData;
        if(!$orderRow){
            throw new Exception("订单信息有误");
        }
        $amount1 = $orderRow['order_payment_amount'];
        $amount2 = $orderRow['order_payment_amount'];
        //需要考虑退货的情况 只考虑已完成退款的订单
        $return_row = Order_ReturnModel::getInstance()->find(array('order_id' => $orderId,'return_state_id'=>[3115,3120,3125]));
        if( $return_row ){
            $return_refund_amount = array_sum(array_column($return_row,'return_refund_amount'));
            $orderRow['order_payment_amount'] -= $return_refund_amount;
            $amount2 -= $return_refund_amount;
        }
        if( $orderRow['order_payment_amount'] <= 0 ){
            return true;
        }
        $splitRuleList = []; //分账规则 平台分佣 分销分佣
        if( $orderRow['order_commission_fee'] > 0 ){
            //平台抽佣
            $admin_id = '#yunBizUserId_B2C#';
            $amount   = round($amount2 / $amount1 * $orderRow['order_commission_fee'] * 100);
            if( $amount > 0 ){
                $splitRuleList[$admin_id]['bizUserId'] = $admin_id;
                $splitRuleList[$admin_id]['amount'] = $amount;
                $splitRuleList[$admin_id]['fee'] = 0;
                $splitRuleList[$admin_id]['remark'] = '消费订单分账';
                $splitRuleList[$admin_id]['accountSetNo'] = '100001';
                //城市分站
                if( $orderRow['subsite_order_commission_fee'] && $orderRow['subsite_user_id']){
                    $amount = round($amount2 / $amount1 * $orderRow['subsite_order_commission_fee'] * 100);
                    if( $amount > 0 ){
                        $subsite_user_id = MemberService::getBizUserId($orderRow['subsite_user_id']);
                        $splitRuleList[$admin_id]['splitRuleList'][$subsite_user_id]['bizUserId'] = $subsite_user_id;
                        $splitRuleList[$admin_id]['splitRuleList'][$subsite_user_id]['amount'] = $amount;
                        $splitRuleList[$admin_id]['splitRuleList'][$subsite_user_id]['fee'] = 0;
                        $splitRuleList[$admin_id]['splitRuleList'][$subsite_user_id]['remark'] = '分站佣金分账';
                    }
                }
                if( $splitRuleList[$admin_id]['splitRuleList'] ){
                    $splitRuleList[$admin_id]['splitRuleList'] = array_values($splitRuleList[$admin_id]['splitRuleList']);
                }
            }
        }

        //分销分佣
        $distributionUserOrderModel = Distribution_UserOrderModel::getInstance();
        $distributionUserOrderLists = $distributionUserOrderModel->find(array('order_id'=>$orderId));
        if($distributionUserOrderLists){
            foreach ($distributionUserOrderLists as $distributionUserOrderItem){
                $uoDirectsellerId = MemberService::getBizUserId($distributionUserOrderItem['user_id']);
                $amount = round($amount2 / $amount1 * $distributionUserOrderItem['uo_directseller_commission'] * 100);
                if($amount){
                    $splitRuleList[$uoDirectsellerId]['bizUserId'] = $uoDirectsellerId;
                    $splitRuleList[$uoDirectsellerId]['amount'] = $amount;
                    $splitRuleList[$uoDirectsellerId]['fee'] = 0;
                    $splitRuleList[$uoDirectsellerId]['remark'] = '分销分用';
                    $splitRuleList[$uoDirectsellerId]['accountSetNo'] = '100001';
                }
            }
        }

        if( $splitRuleList ){
            $splitRuleList = array_values($splitRuleList);
        }
        $store = Store_BaseModel::getInstance()->getOne($orderRow['store_id']);
        $orderRow['seller_id'] = $store['user_id'];
        $Payment_Allinpay = new Payment_Allinpay();
        $data = $Payment_Allinpay->signalAgentPay($orderRow,$splitRuleList);
        if( !$data['state'] ){
            throw new Exception(__($data['msg']));
        }
        $userBalanceModel = User_BalanceModel::getInstance();
        //放入冻结资金中
        $data = $Payment_Allinpay->freezeMoney($orderRow['seller_id'],$orderRow['order_payment_amount']);
        if( $data['state'] ){
            $flag = $userBalanceModel->freeze($orderRow['seller_id'],$orderRow['order_payment_amount'],$data['data']['bizFreezenNo'],$orderRow['order_id']);
        }
        foreach ($splitRuleList as $splitRuleRow){
            $amount = $splitRuleRow['amount'];
            if($splitRuleRow['splitRuleList']){
                $amount -= array_sum(array_column($splitRuleRow['splitRuleList'],'amount'));
            }
            if($amount > 0){
                $data = $Payment_Allinpay->freezeMoney($splitRuleRow['bizUserId'],$amount);
                if( $data['state'] ){
                    $flag = $userBalanceModel->freeze($splitRuleRow['bizUserId'],$amount,$data['data']['bizFreezenNo'],$orderRow['order_id']);
                }
            }
            foreach ($splitRuleRow['splitRuleList'] as $splitRuleSub){
                if($splitRuleSub['amount'] > 0){
                    $data = $Payment_Allinpay->freezeMoney($splitRuleSub['bizUserId'],$splitRuleSub['amount']);
                    if( $data['state'] ){
                        $flag = $userBalanceModel->freeze($splitRuleSub['bizUserId'],$splitRuleSub['amount'],$data['data']['bizFreezenNo'],$orderRow['order_id']);
                    }
                }
            }
        }

        $flag = Order_InfoModel::getInstance()->edit($orderId,['order_agentpay_status' => 1]);
        return $flag;
    }

}