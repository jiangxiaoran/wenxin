<?php


class XunyouPhoneBind extends PhoneBind
{

    public function bind($userId, $phone,$verifCode)
    {
        $data['bind_id'] = $phone;
        $data['bind_access_token'] = $verifCode;

        $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data,$userId);
        $data = [];
        if($flag){
            $data["msg"] = "绑定成功";
            $data['state'] = true;
        } else {
            $data["msg"] = "绑定失败";
            $data['state'] = false;
        }
        return $data;
    }

    public function unbind($userId,$phone,$verifCode)
    {
        $verifiCodeFlag = VerifyCode::checkCode($phone,  $verifCode);
        if($verifiCodeFlag === false){
            throw new Zero_Exception_Db(__('验证码已过期!'));
        }
        //判断是否已经绑定
        $userBindConnectModel = User_BindConnectModel::getInstance();
        $bindRow = $userBindConnectModel->findOne(['user_id' => $userId,'bind_id' => $phone,'bind_type' => User_BindConnectModel::MOBILE]);
        if (!$bindRow)
        {
            throw new Zero_Exception_Db(__('不能解绑改手机号!'));

        }
        //删除现有绑定
        $flag = $userBindConnectModel->remove($phone);
        if ($flag !==  false)
        {
            $data['msg'] = 'success';
            $data['state'] = true;
        }
        else
        {
            $data['msg'] = '手机号解绑失败';
            $data['state'] = true;
        }
        return $data;
    }

    public function sendVerifCode($userId,$phone = null,$codeType = null){
        if(!$phone){
            $userConnectRow = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$userId, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));
            $phone = $userConnectRow['bind_id'];
        }
        $verifyCode = VerifyCode::getVerifyCode($phone, null, Zero_VerifyCode::MOBILE);
        if ($verifyCode !==  false)
        {
            $data['msg'] = 'success';
            $data['state'] = true;
        }
        else
        {
            $data['msg'] = '短信验证码发送失败';
            $data['state'] = true;
        }
        return $data;
    }
}