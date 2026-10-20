<?php


class AllinpayWithdraw extends Withdraw
{

    public function getBankCardLists( $userId )
    {
        if( !$this->bankCardLists ){
            $allinpayService = new Allinpay_MemberService();
            $result = $allinpayService->queryBankCard($userId);
            $bankCardLists = [];
            if ($result['state']) {
                $bankCardLists = $result['data']['bindCardList'];
            }
            foreach ($bankCardLists as $key => $item){
                $bankCard = [
                    'user_bank_id' =>$item['bankCardNo'],
                    'user_bank_card_code' => $allinpayService->decryptAES($item['bankCardNo']),
                    'user_bank_card_mobile' => $item['phone'],
                    'user_bank_card_name' => $item['bankName'],
                    'bank_name' => $item['bankName']
                ];
                $bankCardLists[$key] = $bankCard;
            }
            $this->bankCardLists = $bankCardLists;
        }

        return $this->bankCardLists;
    }

    public function addBankCard( $userId,$bankCard )
    {
        $allinpayService = new Allinpay_MemberService();
        $cardNo = $bankCard['user_bank_card_code'];
        $phone  = $bankCard['user_bank_card_mobile'];
        $name   = $bankCard['user_bank_card_name'];
        $identityNo = $bankCard['user_identity_no'];
        $data = $allinpayService->applyBindBankCard($userId,$cardNo,$name,$identityNo,$phone);
        return $data;
    }

     public function bindUserBank($userId,$bankCard){
         $allinpayService = new Allinpay_MemberService();
         $tranceNum = $bankCard['tranceNum'];
         $phone = $bankCard['phone'];
         $verificationCode = $bankCard['verificationCode'];
         $data = $allinpayService->bindBankCard($userId,$phone,$verificationCode,$tranceNum);
         return $data;
     }

    public function deleteBankCard($userId,$bankCardId)
    {
        $allinpayService = new Allinpay_MemberService();
        $data = $allinpayService->unbindBankCard($userId,$bankCardId);
        return $data;
    }

    public function doWithdraw($userId,$withdraw)
    {
        $allinpayService = new Payment_Allinpay();
        $bankCardNo = $withdraw['withdraw_account_no'];
        $orderId  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-','TX', date('Ymd')));//或者通过API
        $consume_trade_row['order_id']                    = $orderId; // 商户订单id
        $consume_trade_row['buyer_id']                    = $userId; // 买家id
        $consume_trade_row['order_payment_amount']        = $withdraw['withdraw_amount']; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $data = $allinpayService->withdrawApply($consume_trade_row,$bankCardNo);
        return $data;
    }

    public function payWithdraw($userId,$withdraw){
        $bizOrderNo  = $withdraw['bizOrderNo'];
        $verifyCode  = $withdraw['verifyCode'];
        $Payment_Allinpay = new Payment_Allinpay();
        $data =  $Payment_Allinpay->payByBackSMS($userId,$bizOrderNo,$verifyCode);
        return $data;
    }

    public function checkPayVerify($userId,$payData){
        $bizOrderNo = $payData['bizOrderNo'];
        $verifyCode = $payData['verifyCode'];
        $Payment_Allinpay = new Payment_Allinpay();
        $data = $Payment_Allinpay->payByBackSMS($userId,$bizOrderNo,$verifyCode);

        if( $data['data']['payStatus'] == 'success' ){
            $data['state'] = true;
        }else{
            $data['state'] = false;
        }
        return $data;
    }

    public function goPayVerify($userId,$payData){
        $bizOrderNo = $payData['bizOrderNo'];
        $verifyCode = $payData['verifyCode'];
        $Payment_Allinpay = new Payment_Allinpay();
        $data = $Payment_Allinpay->payBySMS($userId,$bizOrderNo,$verifyCode);

        return $data;
    }
}