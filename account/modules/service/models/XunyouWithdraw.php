<?php


class XunyouWithdraw extends Withdraw
{
    public function getBankCardLists($userId)
    {   
        
        $bank_list = Base_BankModel::getInstance()->find();
        $data = User_BankCardModel::getInstance()->find(['user_id'=>$userId]);
        foreach ($data as $key => $value) {
           $bank_id = $value["bank_id"];
           if(isset($bank_list[$bank_id])){
                  $data[$key]["bank_name"] = $bank_list[$bank_id]["bank_name"];
           }

        }
        $bankCardLists = array_values($data);
        return $bankCardLists;
    }

    public function addBankCard($userId,$bankCard)
    {
        $bankCardData['user_id'] = $userId; // 会员ID
        $bankCardData['bank_id']                 = $bankCard['bank_id']; // 银行id
        $bankCardData['user_bank_card_code'] = $bankCard['user_bank_card_code'];
        $bankCardData['user_bank_card_mobile']  = $bankCard['user_bank_card_mobile'];
        $bankCardData['user_bank_card_name'] = $bankCard['user_bank_card_name'];
        $bankCardData['user_bank_card_address']  = $bankCard['user_bank_card_address']; // 开户行地址
        $bankCardData['user_bank_card_time']     = get_datetime(); // 创建时间
        $bankCardData['user_bank_enable']        = 1; // 状态
        $User_BankCardModel = User_BankCardModel::getInstance();
        $flag = $User_BankCardModel->findKey(array('user_bank_card_code' =>$bankCardData['user_bank_card_code']));
        if (!$flag) {
            $User_BankCardModel->sql->startTransactionDb();
            $User_BankCardModel->add($bankCardData);
            if ($User_BankCardModel->sql->commitDb())
            {
                $msg    = __('操作成功');
                $state  = true;
            } else {
                $User_BankCardModel->sql->rollBackDb();
                $msg    = __('添加失败');
                $state = false;
            }
        } else {
            $msg = __('此卡已绑定');
            $state = false;
        }
        $data = [
            'state' => $state,
            'msg' => $msg,
            'data' => $bankCardData
        ];
        return $data;
    }

    public function deleteBankCard($userId,$bankCardId)
    {
        $userBankCardModel = User_BankCardModel::getInstance();
        $bankCard = $userBankCardModel->getOne($bankCardId);
        if($bankCard['user_id'] != $userId){
            throw new Exception("银行卡删除失败");
        }
        $flag = $userBankCardModel->remove($bankCardId);
        if ($flag !==  false)
        {
            $data['msg'] = 'success';
            $data['state'] = true;
        }
        else
        {
            $data['msg'] = '银行卡删除失败';
            $data['state'] = true;
        }
        return $data;
    }

    public function doWithdraw($userId,$withdraw)
    {
        $data['user_id'] = $userId; // 会员支付ID
        $data['order_id']              = $withdraw['order_id']; // 所属订单
        $data['withdraw_amount']       = $withdraw['withdraw_amount']; // 提现额度
        $data['withdraw_state']        = 2; // 是否成功(BOOL):2-申请中;1-提现通过
        $data['withdraw_desc']         = $withdraw['withdraw_desc']; // 描述
        $data['withdraw_bank']         = $withdraw['withdraw_bank']; // 银行
        $data['withdraw_mobile']       = $withdraw['withdraw_mobile']; // 电话
        $data['withdraw_account_no']   = $withdraw['withdraw_account_no']; // 银行账户
        $data['withdraw_account_name'] = $withdraw['withdraw_account_name']; // 开户名称
        $data['withdraw_fee']          = $data['withdraw_amount'] * Base_ConfigModel::getConfig('withdraw_fee_rate', 0.00) / 100; // 提现手续费
        $data['withdraw_time']         = get_datetime(); // 创建时间

        //判断支付密码是否正确
        $password = $withdraw['password'];
        $msg      = '';
        $user_info_row = User_InfoModel::getInstance()->getOne($userId);
        $user_certification = $user_info_row['user_certification'] == StateCode::USER_CERTIFICATION_YES ? 1 : 0;
        if(!$user_certification){
            throw new Exception('尚未实名认证，不可提现');
        }
        $flag = User_PayModel::getInstance()->checkPayPasswd($userId, $password, $msg);
        if ($flag)
        {
            /* @var $Consume_WithdrawModel Consume_WithdrawModel */
            $Consume_WithdrawModel = Consume_WithdrawModel::getInstance();
            $Consume_WithdrawModel->sql->startTransactionDb();
            $data['withdraw_id'] = $Consume_WithdrawModel->doWithdraw($data);
            if ($data['withdraw_id'] && $Consume_WithdrawModel->sql->commitDb())
            {
                $data['res']=$Consume_WithdrawModel->findOne(array('withdraw_time'=>$data['withdraw_time'],'user_id'=>$data['user_id'] ));
                $msg    = __('操作成功');
                $state = true;
            }
            else
            {
                $Consume_WithdrawModel->sql->rollBackDb();

                $msg    = __('申请提现失败');
                $state = false;
            }
        }
        else
        {
            $msg    = __('支付密码有误');
            $state = false;
        }
        $result['data'] = $data;
        $result['state'] = $state;
        $result['msg'] = $msg;
        return $result;
    }
}