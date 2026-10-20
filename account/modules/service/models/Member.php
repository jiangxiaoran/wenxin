<?php


class Member
{
    public $userId; //用户ID
    public $realName; //用户名
    public $identityNo;//身份证号
    public $phone;//手机号
    public $identityCard;//身份证图片
    public $identityStatus;//认证状态
    public $isIdentityChecked;//是否实名认证
    public $isPhoneBinded;//是否绑定手机号
    public $isSignContract;//收否签约

    /**
     * Member constructor.
     */
    public function __construct( $userId )
    {
        $type = Zero_Registry::get('pay_type');
        if(Ptype::PTYPE_ALLINPAY == $type) {
            $memberService = new Allinpay_MemberService();
            $data = $memberService->getMemberInfo($userId);
            if ($data && $data['state']) {
                $member = $data['data']['memberInfo'];
                $this->userId = $userId;
                $this->realName = $member['name'];
                $this->identityNo = $memberService->decryptAES($member['identityCardNo']);
                $this->phone = $member['phone'];
                $this->isIdentityChecked = $member['isIdentityChecked'];
                $this->isPhoneBinded = $member['isPhoneChecked'];
                $this->isSignContract = $member['isSignContract'];
                $this->identityStatus = $member['isIdentityChecked'] ? 1 : 0;
                $this->user_certification_mark = "";
            }
        }else{
            
            // 默认商城会员实名认证
            $member = User_InfoModel::getInstance()->getOne($userId);
            $connect = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$userId, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));
            if($member){
                $this->userId = $userId;
                $this->realName = $member['user_realname'];
                $this->identityNo = $member['user_idcard'];
                $this->phone = $connect ? $connect['bind_id'] : '';
                $this->identityCard = $member['user_idcard_images'];
                $this->isIdentityChecked = $member['user_certification'] ? true : false;
                $this->isPhoneBinded = $connect ? true : false;
                $this->identityStatus = $member['user_certification'];
                $this->user_certification_mark = $member['user_certification_mark'];


            }

        }
    }

    public function toArrayAdapter(){
        return [
            'user_id' => $this->userId,
            'user_realname' => $this->realName,
            'user_idcard' => $this->identityNo,
            'user_idcard_images' => $this->identityCard,
            'user_mobile' => $this->phone,
            'user_mobile_binded' => $this->isPhoneBinded,
            'user_certification' => $this->identityStatus,
            'user_is_contract' => $this->isSignContract,
            'user_certification_mark' => $this->user_certification_mark,
        ];
    }
}