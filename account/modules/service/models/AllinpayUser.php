<?php


class AllinpayUser
{
    private $allinpayUser = [];

    private static $instance;

    //构造方法私有化，防止外部创建实例
    private function __construct(){

    }
    //公有方法，用于获取实例
    public static function getInstance(){
        //判断实例有无创建，没有的话创建实例并返回，有的话直接返回
        if(!(self::$instance instanceof self)){
            self::$instance = new self();
        }
        return self::$instance;
    }
    //克隆方法私有化，防止复制实例
    private function __clone(){}

    public function setAllinpayUser($userId){
        $this->allinpayUser[] = $userId;
    }

    public function getAllinpayUser(){
        return $this->allinpayUser;
    }

    public function saveAllinpayUser($userId){
        $userInfoModel = new User_InfoModel();
        $MemberService = new Allinpay_MemberService();
        $data = $MemberService->createMember($userId);
        if( $data['state'] ){
            $flag  = $userInfoModel->edit($userId,array('user_allinpay_id' =>  $data['data']['memberInfo']['bizUserId']));
        } else {
            $flag  = false;
        }
        return $flag;
    }

    public function checkAllinpayUser(){
        $userInfoModel = new User_InfoModel();
        $userIds = $this->getAllinpayUser();
        $userLists = $userInfoModel->get($userIds);
        $flagRow = array();
        foreach ($userLists as $userInfo ) {
            if( $userInfo['user_allinpay_id'] && $userInfo['user_allinpay_id'] != "null" ){
                $flag  = true;
            } else {
                $MemberService = new Allinpay_MemberService();
                $data = $MemberService->createMember($userInfo['user_id']);
                if( $data['state'] ){
                    $flag  = $userInfoModel->edit($userInfo['user_id'],array('user_allinpay_id' =>  $data['data']['bizUserId']));
                } else {
                    $flag  = false;
                }
            }
            check_rs($flag, $flagRow);
        }
        return is_ok( $flagRow );
    }
}