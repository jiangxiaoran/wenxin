<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_AccountCtl extends UserCenterController
{
    /* @var $userBaseModel User_BaseModel */
    public $userBaseModel = null;
    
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
        $this->userBaseModel = User_BaseModel::getInstance();
    }
    
    /**
     * 用户基本信息首页
     *
     * @access public
     */
    public function index()
    {
        $user_id = Zero_Perm::getUserId();
        
        
        $data['pay'] = Order_BaseModel::getInstance()->getWaitPayNum($user_id);
        $data['confirm'] = Order_BaseModel::getInstance()->getShippedNum($user_id);
        $data['comment'] = Order_BaseModel::getInstance()->getEvaNum($user_id);
        
        $data['favorites_item'] = User_FavoritesItemModel::getInstance()->getNum(array('user_id' => $user_id));

        $data['user_account'] = (array)User_BaseModel::getInstance()->getOne(Zero_Perm::getUserId()) + (array)User_InfoModel::getInstance()->getOne($user_id);

        $this->render('default', $data);
    }
    
    /**
     * 用户基本信息管理界面
     *
     * @access public
     */

    public function overview()
    {
        $rs = array('member_info'=>array());
        $user_id = Zero_Perm::getUserId();

        if($user_id > 0){

        }else{
             
            $data = array();
            $msg = "请先登录";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
            return false ;
        }

        
        $rs['base'] = Zero_Perm::getUserRow();

        if($rs['base']){

        }else{
          
            $data = array();
            $msg = "请先登录";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
            return false ;

        }
        
        //用户信息
        $User_InfoModel = User_InfoModel::getInstance();
        $user_info_row = $User_InfoModel->getOne(Zero_Perm::getUserId());

        
        //用户等级
        $Base_UserLevelModel = Base_UserLevelModel::getInstance();
        
        if ($user_info_row['user_level_id'])
        {
            $user_level_row = $Base_UserLevelModel->getOne($user_info_row['user_level_id']);
        }
        
        //用户收藏
        
        $favorites_store = User_FavoritesStoreModel::getInstance()->getNum(array('user_id'=>$user_id));
        $favorites_goods = User_FavoritesItemModel::getInstance()->getNum(array('user_id'=>$user_id));

        $rs['member_info']['user_id'] = $user_id;
        $rs['member_info']['user_avatar'] = $user_info_row['user_avatar'];
        $rs['member_info']['user_sign'] = $user_info_row['user_sign'];
        $rs['member_info']['user_birthday'] = $user_info_row['user_birthday'];
        
        $rs['member_info']['user_nickname']   = $rs['base']['user_nickname'];
        $rs['member_info']['user_level_name'] = isset($user_level_row['user_level_name']) ? $user_level_row['user_level_name'] : __('V1');
        $rs['member_info']['favorites_store'] = $favorites_store;
        $rs['member_info']['favorites_goods'] = $favorites_goods;
        $rs['member_info']['user_mobile']     = $user_info_row['user_mobile'];

    //浏览记录
        $rs['member_info']['browser'] = count(User_ProductBrowseModel::getBrowser(Zero_Perm::getUserId()));
    
        //读取用户身份
        //
        $user_role_row = Distribution_UserModel::getInstance()->getOne($user_id);
        //var_dump($user_role_row);die;
        $user_role_row['user_role_name'] = ($user_role_row['user_is_sp'] ? '服务商' : '') . ($user_role_row['user_is_da'] ? '区代理' : '') . ($user_role_row['user_is_ca'] ? '市代理' : '') ;
        
        $rs['user_role'] = $user_role_row;
    

          $user_id = Zero_Perm::getUserId();
      //待付款
          $rs['wait_pay']   = Order_InfoModel::getInstance()->getNum(array('buyer_user_id'=>$user_id,'order_state_id'=>StateCode::ORDER_STATE_WAIT_PAY,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>1));
         //已发货
        $rs['shipped'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED, 'buyer_user_id'=>$user_id,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>1));
      //待 发货

        $where = [] ;
        $where["order_state_id"] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $where["buyer_user_id"] = $user_id ;
        $where["kind_id"] = 1201 ;
        $where["order_buyer_hidden"] = 0 ;
        $where["is_micro_order"] = 1 ;
        $where['cart_type_id:NOT IN'] = array(2);
        $rs['wait_shippind'] = Order_InfoModel::getInstance()->getNum($where);
    
       //已取消
        $rs['cancel'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_CANCEL, 'buyer_user_id'=>$user_id,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>1));
        //已完成
        
        /**
         * 
         * $rs['finish'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_FINISH, 'buyer_user_id'=>$user_id));
         */

          //已完成,待评价的
        $where = array();
        $where["buyer_user_id"] = $user_id;
        $where["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
        $where["order_buyer_evaluation_status"] = 0;
        $where["kind_id"] = "1201";
        $where['is_micro_order'] = 1;
        $where['order_return_state_id'] = [0,1];
        $rs['finish'] = Order_InfoModel::getInstance()->getNum( $where);


        //退款退货
        $where = array();
        $where["buyer_user_id"] = $user_id ;
        $where["return_parent_id"] = "" ;
        $hasstatid =[] ;
        $hasstatid[] = StateCode::RETURN_PROCESS_SUBMIT;
        $hasstatid[] = StateCode::RETURN_PROCESS_CHECK;
        $hasstatid[] = StateCode::RETURN_PROCESS_RECEIVED;
        $hasstatid[] =  StateCode::RETURN_PROCESS_REFUND;
        $hasstatid[] =  StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION;
        $where['return_state_id'] = $hasstatid;
        $rs['order_return'] = Order_ReturnModel::getInstance()->getNum($where);

        $is_mp = i('is_mp');

        if($is_mp==1){
              $rs['wait_pay']   = Order_InfoModel::getInstance()->getNum(array('buyer_user_id'=>$user_id,'order_state_id'=>StateCode::ORDER_STATE_WAIT_PAY,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>2));
               //已发货
              $rs['shipped'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED, 'buyer_user_id'=>$user_id,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>2));
            //待 发货
              $rs['wait_shippind'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_WAIT_SHIPPING, 'buyer_user_id'=>$user_id,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>2));
          
             //已取消
              $rs['cancel'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_CANCEL, 'buyer_user_id'=>$user_id,'kind_id' => 1201,'order_buyer_hidden' => 0,'is_micro_order'=>2));
              //已完成
              
              /**
               * 
               * $rs['finish'] = Order_InfoModel::getInstance()->getNum(array('order_state_id'=>StateCode::ORDER_STATE_FINISH, 'buyer_user_id'=>$user_id));
               */

                //已完成,待评价的
              $where = array();
              $where["buyer_user_id"] = $user_id;
              $where["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
              $where["order_buyer_evaluation_status"] = 0;
              $where["kind_id"] = "1201";
              $where['is_micro_order'] = 2;
              $rs['finish'] = Order_InfoModel::getInstance()->getNum( $where);



              //退款退货
              $Order_BaseModel = new Order_BaseModel();
              $order_base_row = $Order_BaseModel->find(array('is_micro_order'=>2));
              $order_ids = array_column($order_base_row, 'order_id');


              $where = array();
              $where["buyer_user_id"] = $user_id;
              $where["kind_id"] = "1201";
              $where['is_micro_order'] = 2;
              $vr_orderList = Order_InfoModel::getInstance()->find( $where);
              $vr_orderList_ids = array_column($vr_orderList,"order_id");
              $where = array();
              $where["buyer_user_id"] = $user_id ;
              $where["return_parent_id"] = "" ;
              $where["order_id:IN"] = $vr_orderList_ids  ;
              $rs['order_return'] = Order_ReturnModel::getInstance()->getNum($where);
          }

              $rs['is_rider']=Base_ConfigModel::getConfig('is_rider');
              $rs['broadcast_status']=Base_ConfigModel::getConfig('broadcast_status');

             //卖家待发货/待骑手接单订单 
             //
        
        // 虚拟订单里面的数据信息
        // wait_pay 待付款  
          $where = array();
          $where["buyer_user_id"] = $user_id;
          $where["order_state_id"] = "2010";
          $where["kind_id"] = "1202";
          $where['is_micro_order'] = 1;
          $rs['virtul_wait_pay']   = Order_InfoModel::getInstance()->getNum($where);

           

          //待 使用 
          $where = array();
          $where["buyer_user_id"] = $user_id;
          $where["order_state_id"] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
          $where["kind_id"] = "1202";
          $where['is_micro_order'] = 1;
          $rs['virtul_wait_shippind'] = Order_InfoModel::getInstance()->getNum( $where);

          // 待评价
          $where = array();
          $where["buyer_user_id"] = $user_id;
          $where["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
          $where["order_buyer_evaluation_status"] = 0;
          $where["kind_id"] = "1202";
          $where['is_micro_order'] = 1;
          $rs['virtul_wait_emmal'] = Order_InfoModel::getInstance()->getNum( $where);

          // 退款的虚拟订单信息
          // 查询出虚拟订单

          $where = array();
          $where["buyer_user_id"] = $user_id;
          $where["kind_id"] = "1202";
          $where['is_micro_order'] = 1;
          $vr_orderList = Order_InfoModel::getInstance()->find( $where);
          $vr_orderList_ids = array_column($vr_orderList,"order_id");
          $where = array();
          $where["buyer_user_id"] = $user_id ; 
          $where["return_parent_id"] = "" ; 
          $where["order_id:IN"] = $vr_orderList_ids  ; 
         
          $rs['virtul_order_return'] = Order_ReturnModel::getInstance()->getNum($where);
          //plus会员信息
          $Plus_UserModel = new Plus_UserModel();
          $plus_user = $Plus_UserModel->findOne(array('user_id'=>$user_id));

          $rs['plus'] = $plus_user;
          //是否开通微店
          $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID 
          if($microStoreId){
            $rs['is_micro'] = 1;
          }else{
            $rs['is_micro'] = 0;
          }
        $this->render('default', $rs);
    }
    
    /**
     * 获取购物车数量
     *
     * @access public
     */
    public function getCartNum()
    {
        $rs = array();
        
        $user_id = Zero_Perm::getUserId();
        
        $User_CartModel = User_CartModel::getInstance();
        $num = $User_CartModel->getNum(array('user_id'=>$user_id,'is_mp'=>0));
        $rs['cart_count'] = $num;
        
        
        $this->render('default', $rs);
    }
    
    public function getMsgCount()
    {
        $rs = array();
        
        $user_id = Zero_Perm::getUserId();
        
        //$User_CartModel = User_CartModel::getInstance();
        //$num = $User_CartModel->getNum(array('user_id'=>$user_id));
        $rs['num'] = 0;
        
        
        $this->render('default', $rs);
    }
    
    /**
     * 用户基本信息管理界面
     *
     * @access public
     */
    public function profile()
    {
        $this->render('default');
    }
    
    /**
     * 用户基本信息管理界面
     *
     * @access public
     */
    public function settings()
    {
        $this->render('default');
    }
    
    /**
     * 用户消息
     *
     * @access public
     */
    public function message()
    {
        $this->render('default');
    }

    public function home()
    {


        $this->render('default');
    }
    
    
}
?>