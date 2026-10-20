<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Separate_AccountCtl extends UserCenterController
{

    public $user_id = 0;
    
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        Zero_Perm::checkLogin(true);
        $user_id = Zero_Perm::getUserId();
    }
    
    /**
     * 用户基本信息首页
     *
     * @access public
     */
    public function index()
    {
        $user_id = Zero_Perm::getUserId();

        $Separate_AccountModel = new Separate_AccountModel();


        $where = array();
        $where["user_id"] =  $user_id ;
        $curInfo = $Separate_AccountModel-> findOne($where);

        if($curInfo){
            if($curInfo["status"] == 1){
                $curInfo["statusname"] = "开启";
            }else{
                $curInfo["statusname"] = "关闭";
            }
        }

        $banklists = Unipay_YinlianbanksModel::bankLists();

        $data = [] ;
        $data["info"] =$curInfo ;
        $data["banklistsnfo"] =$banklists ;
        $this->render('default', $data);
    }

    public function editinfo(){

        $user_id = Zero_Perm::getUserId();
        $banknum = s("banknum");
        $backname = s("backname");
        $bankcode = s("bankcode");
        $bankusername = s("bankusername");

        if($user_id >0){

        }else{
            $data = [] ;
            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        if($banknum && $backname&& $bankcode &&$bankusername){
        }else{
            $data = [] ;
            $msg    = __('请完善银行卡信息');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }




        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();


        $where = array();
        $where["user_id"] =  $user_id ;
        $userInfo = $User_BaseModel-> findOne($where);
        $username = $userInfo["user_account"] ;



        $where = array();
        $where["user_id"] = $user_id ;
        $storeInfo = $Store_BaseModel -> findOne( $where);
        // 店铺账号
        // 没有店铺也可以添加
        $store_id = 0 ;
        $store_type = ""; // 店铺类型 1001-卖家店铺; 1002-供应商店铺
        $actype = 1 ;
        $status  = 1 ;
        if($storeInfo){
            $store_id = $storeInfo["store_id"] ;
            $store_type = $storeInfo["store_type"] ;
        }
        if($store_type == "1001"){
            $actype = "2";
        }elseif($store_type == "1002"){
            $actype = "3";
        }

        $where = array();
        $where["user_id"] =  $user_id ;
        $curInfo = $Separate_AccountModel-> findOne($where);

        if($curInfo){
           // 如果已经存在就更新
            $data = array();
            $data['uptime'] = date("Y-m-d H:i:s")     ; //
            $data['actype'] = $actype     ; // 账号类型
            $data['banknum']        = $banknum            ; //
            $data['backname']  =  $backname      ; //
            $data['bankusername'] = $bankusername    ;
            $data['bankcode'] = $bankcode    ;
            $data['username']   = $username      ; //
            $flag =  $Separate_AccountModel->editBase($curInfo["id"], $data);
        }else{
          // 不存在就添加
            $data = array();
            $data['username']   = $username      ; //
            $data['user_id']   = $user_id       ; //
            $data['status']  = $status      ; //
            $data['uptime'] = date("Y-m-d H:i:s")     ; //
            $data['actype'] = $actype     ; // 账号类型
            $data['banknum']        = $banknum            ; //
            $data['backname']  =  $backname      ; //
            $data['bankusername'] = $bankusername    ;
            $data['bankcode'] = $bankcode    ;
            $data['store_id'] = $store_id   ; //
            $id = $Separate_AccountModel->addBase($data);

        }
        $data = [] ;
        $msg    = __('成功');
        $status = 200;
        return $this->render('default', $data, $msg, $status);


    }
    

    
    
}
?>