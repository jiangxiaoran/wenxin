<?php

class XunyouCert extends Cert
{
    public $userInfoModel = null;

    public function __construct()
    {
        $this->userInfoModel = User_InfoModel::getInstance();
    }

    public function saveCert($userId, $userName, $identityNo, $identityCard)
    {
        $cert = [
            'user_realname' => $userName,
            'user_idcard' => $identityNo,
            'user_idcard_images' => $identityCard,
            'user_certification' => StateCode::USER_CERTIFICATION_VERIFY
        ];
        $user = $this->userInfoModel->getOne($userId);
        if ($user['user_certification'] != StateCode::USER_CERTIFICATION_YES) {
            $flag = $this->userInfoModel->edit($userId, $cert);
            if($flag !== false)
            {
                $msg = __('操作成功');
                $state = true;
            } else {
                $msg = __('操作失败');
                $state = false;
            }
        } else {
            $msg = __('已提交，请勿重复提交！');
            $state = false;
        }

        $data['data'] = $cert;
        $data['state'] = $state;
        $data['msg'] = $msg;
        return $data;
    }

    public function deleteCert($userId)
    {
        // TODO: Implement deleteCert() method.
    }


}