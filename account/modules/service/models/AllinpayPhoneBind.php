<?php


class AllinpayPhoneBind extends PhoneBind
{
    public $memberService;

    /**
     * AliinpayCert constructor.
     * @param $memberService
     */
    public function __construct()
    {
        $this->memberService = new Allinpay_MemberService();
    }

    public function bind($userId, $phone,$verifCode)
    {
        //验证手机格式
        if(!Zero_Utils_String::isMobile($phone)){
            throw new Zero_Exception_Db(__('手机号格式错误!'));
        }
        //判断是否已经绑定
        $userBindConnectModel = User_BindConnectModel::getInstance();
        $bindRow = $userBindConnectModel->findOne(['bind_id' => $phone,'bind_type' => User_BindConnectModel::MOBILE]);
        if ($bindRow)
        {
            throw new Zero_Exception_Db(__('手机号已经绑定!'));
        }
        $bind = [
            'bind_id' => $phone,
            'user_id' => $userId,
            'bind_active' => 1,
            'bind_type' => User_BindConnectModel::MOBILE,
            'bind_openid' => $phone
        ];
        $userBindConnectModel->sql->startTransactionDb();
        $flag = $userBindConnectModel->add($bind);
        if(!$flag){
            throw new Zero_Exception_Db(__('手机号绑定失败!'));
        }
        $data = $this->memberService->bindPhone($userId,$phone,$verifCode);
        if ($data && $data['subCode'] == "OK" && $userBindConnectModel->sql->commitDb()) {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
            $userBindConnectModel->sql->rollBackDb();
        }
        return $data;
    }

    public function unbind($userId,$phone,$verifCode)
    {
        //判断是否已经绑定
        $userBindConnectModel = User_BindConnectModel::getInstance();
        $userBindConnectModel->sql->startTransactionDb();
        $bindRow = $userBindConnectModel->findOne(['bind_id' => $phone,'bind_type' => User_BindConnectModel::MOBILE]);
        if ($bindRow)
        {
            //删除现有绑定
            $flag = $userBindConnectModel->remove($bindRow['bind_id']);
            if(!$flag){
                throw new Zero_Exception_Db(__('手机号解绑失败!'));
            }
        }

        $data = $this->memberService->unbindPhone($userId,$phone,$verifCode);
        if ($data && $data['subCode'] == "OK" && $userBindConnectModel->sql->commitDb()) {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
            $userBindConnectModel->sql->rollBackDb();
        }
        return $data;
    }

    public function sendVerifCode($userId,$phone,$verificationCodeType = 9){
        $data = $this->memberService->sendVerificationCode($userId,$phone,$verificationCodeType);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }
}