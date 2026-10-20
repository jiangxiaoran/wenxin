<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单详细信息-检索不分也行，cache控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-07, Javi
 * @request string $order_id 订单Id
 * @request string $order_number 订单编号，商城内部使用
 * @request int $order_state_id 订单状态(LIST):2011-待订单审核;2013待财务审核;2020-待配货/待出库审核;2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
 * @request float $order_payment_amount 应付金额/应支付金额=order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
 * @request string $order_time 订单生成时间
 * @request int $store_id 卖家店铺id
 * @request string $store_name 卖家店铺名称
 * @request int $buyer_user_id 买家id
 * @request string $buyer_user_name 买家姓名
 * @request int $order_is_review 订单审核(BOOL):0-未审核;1-已审核;
 * @request int $order_finance_review 财务状态(BOOL):0-未审核;1-已审核
 * @request int $order_is_paid 付款状态(BOOL):0-未付款;6-付款待审核;7-部分付款;1-已付款
 * @request int $order_is_out 出库状态(LIST):0-未出库;1-已出库;6-部分出库通过拆单解决这种问题
 * @request int $order_is_received 收货状态(BOOL):0-未收货;1-已收货
 */
class User_OrderCtl extends UserCenterController
{

    public $orderBaseModel = null;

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
        /* @var $orderBaseModel Order_BaseModel */
        $this->orderBaseModel = Order_BaseModel::getInstance();

        $this->model = $this->orderBaseModel;
        Zero_Plugin_Manager::getInstance()->init(array('Plugin_Activity' => array('name' => 'Plugin_Activity')));
    }

    /**
     * 订单详细信息-检索不分也行，cache首页
     *
     * @access public
     */
    public function index()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $order_key = s('order_key');
        $order_state_id = s('state_type');
        $kind_id = i('kind_id');

        if ($order_state_id)
        {
            if($order_state_id == StateCode::ORDER_STATE_WAIT_PAY){
               $column_row['order_state_id'] = $order_state_id;
               $column_row['order_state_id:!='] = StateCode::ORDER_STATE_CANCEL;
               $column_row['order_is_paid'] = StateCode::ORDER_PAID_STATE_NO;
            }else{
              $column_row['order_state_id'] = $order_state_id;
            }

        }

        if ($kind_id)
        {
            $column_row['kind_id'] = $kind_id;
        }

        if ($order_key)
        {
            //分析order_key， 是否为订单id。
            if ('DD-' == substr($order_key, 0, 3))
            {
                $column_row['order_id'] = $order_key;
            }
            else
            {
                //或者搜索订单名称 order_data
                $column_row['order_title:LIKE'] = '%' . $order_key . '%';
            }
        }
        

        $column_row['buyer_user_id'] = $user_id;
        $column_row['order_buyer_hidden'] = 0;
        $column_row['cart_type_id:!='] = "2";

        $data = $this->orderBaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);
        
        $where = array();
        $where["order_is_paid"] = StateCode::ORDER_PAID_STATE_NO ;
        $where["order_state_id:!="] = StateCode::ORDER_STATE_CANCEL ;
        $where["buyer_user_id"] = $user_id ;
        $where['order_buyer_hidden'] = 0;
        $where['cart_type_id:!='] = "2";
        $data['pay'] =  Order_BaseModel::getInstance()->getWaitPayNum($user_id);
        

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_SHIPPED ;
        $where["buyer_user_id"] = $user_id ;
        $where['order_buyer_hidden'] = 0;
        $where['cart_type_id:!='] = "2";

        $data['confirm'] = Order_InfoModel::getInstance()->getNum($where);

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $where["buyer_user_id"] = $user_id ;
        $where['order_buyer_hidden'] = 0;
        $where['cart_type_id:!='] = "2";


        $data['delivery'] = Order_InfoModel::getInstance()->getNum($where);

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_CANCEL ;
        $where["buyer_user_id"] = $user_id ;
        $where['order_buyer_hidden'] = 0;
        $where['cart_type_id:!='] = "2";

        $data['close'] = Order_InfoModel::getInstance()->getNum($where);

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
        $where["buyer_user_id"] = $user_id ;
        $where['order_buyer_hidden'] = 0;
        $where['cart_type_id:!='] = "2";

        $data['finish'] = Order_InfoModel::getInstance()->getNum($where);

        $this->render('default',$data);
    }
    public function index1()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 1000); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $order_key = s('order_key');
        $order_state_id = s('state_type');
        $kind_id = i('kind_id');

        if ($order_state_id)
        {
           
            if($order_state_id == StateCode::ORDER_STATE_WAIT_PAY){
               $column_row['order_state_id'] = $order_state_id;
               $column_row['order_state_id:!='] = StateCode::ORDER_STATE_CANCEL;
               $column_row['order_is_paid'] = StateCode::ORDER_PAID_STATE_NO;
            }else{
              $column_row['order_state_id'] = $order_state_id;
            }

        }

        if ($kind_id)
        {
            $column_row['kind_id'] = $kind_id;
        }

        if ($order_key)
        {
            //分析order_key， 是否为订单id。
            if ('DD-' == substr($order_key, 0, 3))
            {
                $column_row['order_id'] = $order_key;
            }
            else
            {
                //或者搜索订单名称 order_data
                $column_row['order_title:LIKE'] = '%' . $order_key . '%';
            }
        }

        $column_row['buyer_user_id'] = $user_id;
        $column_row['order_buyer_hidden'] = 0;
        $column_row['cart_type_id'] = "2";


        

        $data = $this->orderBaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);
        
        $where = array();
        $where["order_is_paid"] = StateCode::ORDER_PAID_STATE_NO ;
        $where["order_state_id:!="] = StateCode::ORDER_STATE_CANCEL ;
        $where["buyer_user_id"] = $user_id ;
        $where["cart_type_id"] = "2";
        $where['order_buyer_hidden'] = 0;
        $data['pay'] = Order_InfoModel::getInstance()->getNum($where);
        

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_SHIPPED ;
        $where["buyer_user_id"] = $user_id ;
        $where["cart_type_id"] = "2";
        $where['order_buyer_hidden'] = 0;
        $data['confirm'] = Order_InfoModel::getInstance()->getNum($where);

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $where["buyer_user_id"] = $user_id ;
        $where["cart_type_id"] = "2";
        $where['order_buyer_hidden'] = 0;
        $data['delivery'] = Order_InfoModel::getInstance()->getNum($where);
        

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_CANCEL ;
        $where["buyer_user_id"] = $user_id ;
        $where["cart_type_id"] = "2";
        $where['order_buyer_hidden'] = 0;

        $data['close'] = Order_InfoModel::getInstance()->getNum($where);

        $where = array();
        $where["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
        $where["buyer_user_id"] = $user_id ;
        $where["cart_type_id"] = "2";
        $where['order_buyer_hidden'] = 0;

        $data['finish'] = Order_InfoModel::getInstance()->getNum($where);
        $this->render('default',$data);
    }

    /**
     * 订单详细信息-检索不分也行，cache管理界面
     *
     * @access public
     */
    public function manage()
    {


        $this->render('manage');
    }

    /**
     * 订单详细信息-检索不分也行，cache列表数据
     *
     * @access public
     */


    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $order_key = s('order_key');
        $order_state_id = s('state_type');
        $kind_id = i('kind_id');
        $column_row['is_micro_order'] = 1;
        $cart_type_id = s('cart_type_id');
        if($cart_type_id)
        {
            $column_row['cart_type_id:IN'] = ($cart_type_id);
        }

        if ($order_state_id)
        {
            $column_row['order_state_id'] = $order_state_id;
        }
     

        if ($kind_id)
        {
            $column_row['kind_id'] = $kind_id;
        }

        $order_type =  s('order_type');
        // 订单类型
        if($order_type ==1){
            // 普通订单
             $column_row['cart_type_id:NOT IN'] = array(2);
        }
        if($order_type ==2){
           // 积分兑换
            $column_row['cart_type_id:IN'] = array(2);
        }
        $is_mp = i('is_mp');
        if($is_mp == 1){
            $column_row['is_micro_order'] = 2;
        }
        

        if ($order_key)
        {


            $order_key_arr =  explode("-", $order_key);

            if( is_array( $order_key_arr) && ($order_key_arr[0] == 'DD' || $order_key_arr[0] == 'FX') ){
                $column_row['order_id:LIKE'] =  '%' . $order_key . '%';
            } else {
                $column_row['order_title:LIKE'] = '%' . $order_key . '%';
            }
            //或者搜索订单名称 order_data
            //$column_row['order_title:LIKE'] = '%' . $order_key . '%';
        }

        if(i("all",0) == 0)
        {
            $column_row['buyer_user_id'] = $user_id;
        }
        $column_row['order_buyer_hidden'] = 0;

        $data = $this->orderBaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);
        if($data['items']){
            $Store_ActivityBaseModel = new Store_ActivityBaseModel();
            foreach ($data['items'] as $key=>$val){
                     if(!empty($val['chain_id']))
                    {
                          if($val['delivery_type_id']==5)
                            {
                        if($val['order_state_id'] == 2060)
                        {
                          $data['items'][$key]['order_state_name'] = '已完成/已自提';
                        }else
                        {
                        
                              $data['items'][$key]['order_state_name'] = '待自提';
                            }
                        }
                
                    }
                    if($val['kind_id'] == 1201)
                    {
                        $logistic = Order_LogisticsModel::getInstance()->findOne(['order_id' => $val['order_id']]);
                        if($logistic)
                            $data['items'][$key]['logistic'] = $logistic;
                    }
                    if($val['order_state_id'] == StateCode::ORDER_STATE_FINISH && $val['order_buyer_evaluation_status'] == 1)
                    {
                        $comment = Order_CommentModel::getInstance()->find(['order_id' => $val['order_id']]);
                        if($comment)
                            $data['items'][$key]['comment'] = $comment;
                    }
                    foreach ($val['item'] as $k=>$v)
                    {
                        $commentInfo = Product_CommentModel::getInstance()->findOne(['order_id' => $v['order_id'],'product_id' => $v['product_id'],'item_id' => $v['item_id']]);
                        if($commentInfo)
                            $data['items'][$key]['item'][$k]['commentInfo'] = $commentInfo;
                    }
                    if($val['is_pre']==1){
                        if($val['pre_status']==0){
                            $data['items'][$key]['order_payment_amount'] = $val['deposit_price'];
                        }
                        if($val['pre_status']==1){

                           
                            if($val['is_expand']==1){
                                $data['items'][$key]['order_payment_amount'] = $val['order_payment_amount'] - $val['expand_price'];
                            }else{
                                $data['items'][$key]['order_payment_amount'] = $val['balance_price'];
                            }
                        }
                        
                    }
                    foreach ($val['item'] as $k => $v) {
                        $data['items'][$key]['item'][$k]['activity_item'] = $Store_ActivityBaseModel->getOne($v['activity_id']);
                    }
                    
            }
        }
        foreach ($data['items'] as $key=>$val )
        {
            if($val['order_state_id']==2060)
            {
                $order_return=Order_ReturnModel::getInstance()->findOne(['order_id'=>$data['items'][$key]['order_id']]);
                if($order_return && $order_return['return_state_id']==3125 )
                {
                    $data['items'][$key]['order_state_name']='退款已完成';
                }
            }
        }
        // if($data['items']){
        //     //商家访问
        //     $store_id = Zero_Perm::getStoreId();

        //     foreach ($data['items'] as $key=>$val){
        //         if(Base_ConfigModel::getConfig('is_rider'))
        //         {
        //             if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_NO){
        //                 if($val['order_state_id'] == StateCode::ORDER_STATE_PICKING){
        //                     $data['items'][$key]['order_state_name'] = '商家待接单';
        //                 }
        //                 if($val['order_state_id'] == StateCode::ORDER_STATE_SHIPPED || $val['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){
        //                     $data['items'][$key]['order_state_name'] = '已接单/备货中';
        //                 }

        //                 if($val['order_state_id'] == StateCode::ORDER_STATE_RECEIVED){
        //                     $data['items'][$key]['order_state_name'] = '已送达/已完成';
        //                 }
        //                 if($val['order_state_id'] == StateCode::ORDER_STATE_FINISH){
        //                     $data['items'][$key]['order_state_name'] = '已送达/已完成';
        //                 }
        //             }else{
        //                 if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OFF){
        //                     $data['items'][$key]['order_state_name'] = '骑手已接单/取货中';
        //                 }

        //                 if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_RECEIVE){
        //                     $data['items'][$key]['order_state_name'] = '骑手已取货/配送中';
        //                 }

        //                 if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_SER){
        //                     $data['items'][$key]['order_state_name'] = '订单已取消';
        //                 }
        //                 if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OK){
        //                     $data['items'][$key]['order_state_name'] = '骑手已送达/已完成';
        //                 }

        //             }
        //         }






        //         $row = $this->orderBaseModel->getOne($val['order_id']);
        //         if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id') || ($store_id && $store_id == $row['store_id']) )
        //         {
        //             // $admin_surplus_time = $val['order_surplus_time'] * 60;

        //             $admin_surplus_time = Base_ConfigModel::getConfig('surplus_time') * 60;
        //             if($val['order_state_id'] == StateCode::ORDER_STATE_PICKING || $val['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){

        //                 $user_buy_time = strtotime($val['payment_time']);
        //                 $surplus_time = time() - $user_buy_time;                               //距离付款时间过去了多长时间 单位/秒

        //                 //判断 如果超过了时间 修改订单状态 并退还付款金额到买家余额
        //                 if($admin_surplus_time < $surplus_time){

        //                     $flag = $this->editOrderState($data['items'][$key]);

        //                     if($flag){
        //                         $data['items'][$key]['order_state_name'] = '订单已取消';
        //                         $data['items'][$key]['order_state_id'] = StateCode::ORDER_STATE_CANCEL;
        //                     }

        //                 }

        //             }
        //         }


        //     }
        // }

        $this->render('default', $data);
    }

    /**
     * 读取订单详细信息-检索不分也行，cache
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::$userId;

        $order_id_str = s('order_id'); //订单Id ","分割
        $order_id_row = explode(',', $order_id_str);

        $rows = $this->orderBaseModel->get($order_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }


    /**
     * 添加积分商品兑换订单
     */
    public function addPointShoppingOrder()
    {
        $ud_id = i("ud_id", 0);
        $buynum = i("buynum", 0);
        $activity_item_id = i("activity_item_id", 0);

        Zero_Perm::checkLogin(true);
        $user_row    = Zero_Perm::getUserRow();
        $user_id    = $user_row['user_id'];

        $data = array();
        if (!Base_ConfigModel::getConfig('force_bind_mobile', 0) || User_BindConnectModel::getInstance()->getBind($user_id, User_BindConnectModel::MOBILE))
        {
            $status = 250;
            /* @var $Store_ActivityItemModel Store_ActivityItemModel */
            $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
            $activity_item_row = $Store_ActivityItemModel->getOne($activity_item_id);
            $user_info = User_InfoModel::getInstance()->getUserOne( $user_id );
            if(  $user_info['user_level_id'] ==0)
            {
                $user_info['user_level_id']=1;
            }
            if (!$activity_item_row) {
                // 活动失效
                $msg = __('积分兑换活动已失效！');
            } else if ($activity_item_row['activity_points_product_num'] < $buynum) {
                // 兑换数量超过活动商品数量

                $msg = __('积分兑换活动已失效！');
            } else if($activity_item_row['activity_level_limits'] && ( $user_info['user_level_id'] < $activity_item_row['activity_level_limits']) ) {
                $msg = __('会员等级不足！');

            }else {


                $point_minus = $activity_item_row['activity_points_num'] * $buynum;
                $user_resource_row = User_ResourceModel::getInstance()->getOne($user_id);

                if ($user_resource_row['user_points'] < $point_minus || $point_minus < 0) {
                    // 积分不足

                    $msg = __('积分不足！');
                } else {

                    $activity_id = $activity_item_row['activity_id'];

                    $checkout_row = array(
                        'payment_type_id' => 1,
                        'delivery_type_id' => 10,
                        'delivery_time_id' => 1,
                        'invoice_type_id' => 1,
                        'order_invoice_title' => __("积分换购"),
                    );


                    /* @var $User_CartModel User_CartModel */
                    $User_CartModel = User_CartModel::getInstance();

                    $cart_rows = array(
                        array(
                            'user_id'       => $user_id,
                            'store_id'      => $activity_item_row['store_id'],
                            'item_id'       => $activity_item_row['item_id'],
                            'cart_quantity' => $buynum,
                            'cart_select'   => 1,
                            'cart_type'     => 2,
                            'points_amount'     => $point_minus,
                            'activity_id'   => $activity_id,
                        )
                    );

                    $cart_data = $User_CartModel->formatCartRows($cart_rows);

                    $cart_data['info']          = $_REQUEST;
                    $cart_data['order_message'] = __("积分换购");


                    // 自提和上门服务走User_DeliveryAddressModel，到店取货填写手机接受短信兑换码
                    if ($ud_id) {
                        $cart_data['address_row'] = User_DeliveryAddressModel::getInstance()->getOne($ud_id);
                    }

                    $cart_data['user_voucher_ids'] = array();
                    $cart_data['checkout_row']     = $checkout_row;

                    $cart_data['buyer_user_id']   = $user_id;
                    $cart_data['buyer_user_name'] = $user_row['user_nickname'];
                     

                     if(!$cart_data['items'][0]['items'][0]['is_on_sale'])
                     {
                             $flag = $Store_ActivityItemModel->edit($activity_item_id,array('activity_item_state'=>0));
                             throw new Exception(__('当前兑换商品已下架!'));
                       }
                    //var_dump($cart_data['info']);die;

                    $this->orderBaseModel->sql->startTransactionDb();

                    $rs_row = array();


                    $order_id_row = $this->orderBaseModel->addOrder($cart_data, TRUE);
                    if (false === check_rs($order_id_row, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('提交积分换购订单错误!'));
                    }

                    //订单付款状态处理，
                    // 不需要添加收款记录，直接修改订单状态
//                    if($activity_item_row['activity_item_price'] == 0)//积分活动如果价格是0，那么直接付款
//                    {
//                        $flag = Order_BaseModel::getInstance()->setPaidYes($order_id_row);
//
//                        if (false === check_rs($flag, $rs_row))
//                        {
//                            throw new Zero_Exception_Db(__('修改积分换购订单状态错误!'));
//                        }
//                    }//下单除已做付款状态处理

                    $store_id = $activity_item_row['store_id'];

                    // 扣除积分
                    $flag = User_ResourceModel::points($user_id, -$point_minus, PointsTypeModel::POINTS_TYPE_EXCHANGE_PRODUCT, sprintf(__("%s 积分换购"), $point_minus), $store_id);

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('修改积分错误!'));
                    }

                    $store_base = Store_BaseModel::getInstance()->getOne( $store_id );

                    $flag = User_ResourceModel::points($store_base['user_id'], $point_minus, PointsTypeModel::POINTS_TYPE_EXCHANGE_PRODUCT, sprintf(__("%s 积分换购"), $point_minus), $store_id);

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('修改积分错误!'));
                    }



                    // 修改商品的积分兑换数量
                    $Store_ActivityItemModel->edit($activity_item_id,array('activity_points_product_num' => -$buynum), true);
                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('更新积分商品数量错误!'));
                    }
                    //增加商品成功兑换数量
                      $Store_ActivityItemModel->edit($activity_item_id,array('activity_part_num' => +$buynum), true);
                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('更新积分成功商品数量错误!'));
                    }
                    if (is_ok($rs_row) && $this->orderBaseModel->sql->commitDb()) {

                        $msg    = __('操作成功');
                        $status = 200;
                    } else {
                        $this->orderBaseModel->sql->rollBackDb();
                        $msg    = __('操作失败');
                        $status = 250;
                    }
                    // $cart_data['payment_code'] = 'offline';
                    $cart_data['order_id'] = $order_id_row;
                    $data = $cart_data;
                }

            }
        } else {
            $data   = array('mobile_is_bind' => false);
            $msg    = __('请先绑定手机');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);
    }


    /**
     * 添加订单详细信息-检索不分也行，cache
     *
     * @access public
     */
    public function add()
    {
       
        Zero_Perm::checkLogin(true);
        $user_row    = Zero_Perm::getUserRow();
        $user_id    = $user_row['user_id'];
        //
        if (!Base_ConfigModel::getConfig('force_bind_mobile', 0) || User_BindConnectModel::getInstance()->getBind($user_id, User_BindConnectModel::MOBILE)) {
            $activity_id = i('activity_id', 0);
            $chain_id    = i('chain_id');
            $if_chain    = i('if_chain', 0);
            $pre = i('pre'); //是否是预售 1代表是
            //@todo 优惠券id检测
            $user_voucher_rows = array();
            $user_voucher_ids  = r('user_voucher_ids', array());
            $user_redenvelopes_rows = array();
            $user_redenvelopes_ids  = r('user_redenvelopes_ids', array());
            $checkout_row = r('checkout_row', array());
            if (!$checkout_row){
                $checkout_row['payment_type_id']     = 1;
                $checkout_row['delivery_type_id']    = 10;
                $checkout_row['delivery_time_id']    = 1;
                $checkout_row['invoice_type_id']     = 1;
                $checkout_row['order_invoice_title'] = "";
                $checkout_row['piao'] = "1";
            }
            /* @var $User_CartModel User_CartModel */
            $User_CartModel = User_CartModel::getInstance();
            //从购物车走
            if (s('ifcart')) {
                $column_row = array();
                //权限判断
                $column_row['user_id']     = $user_id;
                $column_row['cart_select'] = 1;
                $cart_data = $User_CartModel->getLists($column_row);
                //file_put_contents("6667.txt",json_encode($cart_data));
            } else {
                //@todo
                $item_info = s('cart_id');
                $item_info_row = explode(',', $item_info);
                $cart_rows     = array();
                foreach ($item_info_row as $k => $item) {
                    $item_row = explode('|', $item);
                    $product_item_row = Product_ItemModel::getInstance()->getOne($item_row[0]);
                    if ($product_item_row && $product_item_row['product_id']) {
                        $product_row = Product_BaseModel::getInstance()->getOne($product_item_row['product_id']);
                        // 传入chain_id
                        $if_chain && $cart_rows[$k]['chain_id'] = $chain_id;
                        $cart_rows[$k]['user_id']         = $user_id;
                        $cart_rows[$k]['store_id']        = $product_row['store_id'];
                        $cart_rows[$k]['item_id']         = $item_row[0];
                        $cart_rows[$k]['cart_quantity']   = $item_row[1];
                        $cart_rows[$k]['single_activity'] = User_CartModel::ifSingleActivity();
                        $cart_rows[$k]['cart_select']     = 1;
                        $cart_rows[$k]['cart_type']       = 1;
                        $cart_rows[$k]['activity_id']     = $activity_id;

                    }
                }
                $cart_data = $User_CartModel->formatCartRows($cart_rows);
                //file_put_contents("6668.txt",json_encode($cart_data));
            }


            $cart_data['info']          = $_REQUEST;
            $cart_data['order_message'] = $checkout_row['order_message'];


            // 自提和上门服务走User_DeliveryAddressModel，到店取货填写手机接受短信兑换码
            if ($ud_id = i('ud_id')) {
                $cart_data['address_row'] = User_DeliveryAddressModel::getInstance()->getOne($ud_id);
            }

            $cart_data['user_voucher_ids'] = $user_voucher_ids;
            $cart_data['user_redenvelopes_ids'] =$user_redenvelopes_ids;
            $cart_data['checkout_row']     = $checkout_row;


            $cart_data['buyer_user_id']   = $user_id;
            $cart_data['buyer_user_name'] = $user_row['user_nickname'];
            $cart_data['channel_id']      = $user_row['channel_id'];
            $cart_data['bag'] = i('bag',0);
            if($pre){
                $cart_data['pre'] = $pre;
            }
            //判断是否拼团购买
            if (isset($_REQUEST['gb_id'])) {
                $gb_id              = i('gb_id'); // 拼团ID, 为0，在创建拼团
                $cart_data['gb_id'] = $gb_id;
            }
            //判断是否砍价购买
            if (isset($_REQUEST['ac_id'])) {
                $ac_id              = i('ac_id'); // 拼团ID, 为0，在创建拼团
                $cart_data['ac_id'] = $ac_id;
            }

             $this->orderBaseModel->sql->startTransactionDb();
            //file_put_contents('77.txt',json_encode($aaa));
            //加个文件锁
            $fp = fopen(ROOT_PATH.'/lock.txt', "w+");
            $lock = true;
            if(flock($fp, LOCK_EX | LOCK_NB)) { //进行排他型锁定
                
                fwrite($fp, "lock success\n");
                fflush($fp); //flush output before releasing the lock
                $order_id_row = $this->orderBaseModel->addOrder($cart_data, false);
                $lock = true;
                flock($fp, LOCK_UN); //释放锁定
            } else {
                $lock = false;
            }

            fclose($fp);
            

          

            if ($order_id_row && $this->orderBaseModel->sql->commitDb()) {
                //优惠券使用提醒
                if ($user_voucher_ids && array_filter($user_voucher_ids)) {
                    $message_id = 'the-use-of-vouchers-to-remind';
                    $args       = array();
                    Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
                }

                if( Base_ConfigModel::getConfig('Plugin_Statistics') ){
                    Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));
                    $user_row = Zero_Perm::getUserRow();
                    $res = do_action('order', $order_id_row,$user_row['user_account'],'Statistics');
                }
                //使用优惠券，添加使用记录
                if($user_redenvelopes_ids)
                {
                $user_redenvelopes_ids=implode(",",$user_redenvelopes_ids);
                $orderBaseRow=[];
                $orderBaseRow['order_id']=$order_id_row;
                $orderBaseRow['order_total']=$cart_data['orderSelMoneyAmount'];
                $record_id=User_RedenvelopesRecordModel::getInstance()->addUseTime($user_id,$user_redenvelopes_ids,$orderBaseRow);
            
                }

                foreach($order_id_row as $k=>$oid){
                    LogicFactory::createOrder($oid);
                }


                $msg    = __('操作成功');
                $status = 200;
            } else {
                $this->orderBaseModel->sql->rollBackDb();
                if(!$lock){
                    $msg    = __('当前下单人较多，请稍后~');
                    $status = 250;
                }else{
                    $msg    = __('操作失败');
                    $status = 250;
                }    
                
            }


            $cart_data['order_id'] = $order_id_row;
            $cart_data['info']['checkout_row']     = $checkout_row;

        } else {
            $cart_data   = array('mobile_is_bind' => false);
            $msg    = __('请先绑定手机');
            $status = 250;
        }


        $this->render('default', $cart_data, $msg, $status);
    }


    /**
     * 确认支付，选择支付方式
     *
     * @access public
     */
    public function confirmPay()
    {
        $order_ids = explode(',', s('order_id'));
        $data = array();

        foreach (array_unique($order_ids) as $order_id){
            if ($order_id){
                $data['order'][] = $this->orderBaseModel->getOrderDetail($order_id);
            }
        }

        $user_id = Zero_Perm::getUserId();
        $widthdraw = GeneralFactory::create('Withdraw');
        $bankLists = $widthdraw->getBankCardLists($user_id);
        if ($bankLists)
        {
            $data['bindCardList'] = $bankLists;
        }
        $this->render('default', $data);
    }

    /**
     * 确认支付，选择支付方式
     *
     * @access public
     */
    public function confirmPay2()
    {
        $order_ids = explode(',', s('order_id'));
        $data = array();

        foreach (array_unique($order_ids) as $order_id){
            if ($order_id){
                $data['order'][] = $this->orderBaseModel->getOrderDetail($order_id);
            }
        }

        $this->render('trade', $data);
    }

    public function confirmPayStore()
    {
        $order_id = s('order_id');
        $data = array();

        
        if ($order_id){
            $data['order'][0] = $this->orderBaseModel->getOrderDetail($order_id);
        }
        

        $user_id = Zero_Perm::getUserId();
        $widthdraw = GeneralFactory::create('Withdraw');
        $bankLists = $widthdraw->getBankCardLists($user_id);
        if ($bankLists)
        {
            $data['bindCardList'] = $bankLists;
        }
        $Consume_TradeModel = new Consume_TradeModel();
        $trade = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
        $data['order'][0]['order_payment_amount'] = $trade['order_payment_amount'];
        $this->render('default', $data);
    }


    /**
     * 移除订单
     *
     */
    public function remove()
    {
        $order_id_str = s('order_id'); //订单Id ","分割
        $order_id = explode(',', $order_id_str);


        //权限判断
        $user_id = Zero_Perm::getUserId();

        $Order_InfoModel = Order_InfoModel::getInstance();

        $rs_row = array();
        $data['order_buyer_hidden'] = 1;

        if (Zero_Perm::checkDataRights($user_id, $row=$Order_InfoModel->getOne($order_id), 'buyer_user_id'))
        {

            $this->orderBaseModel->sql->startTransactionDb();
            if (Order_BaseModel::ifRemove($row['order_state_id']))
            {
                $flag = $Order_InfoModel->edit($order_id, $data);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('订单移除失败!'));
                }

                $flag = Order_BaseModel::getInstance()->synRemove($order_id);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__('同步移除订单失败!'));
                }
            } else {
                check_rs(false, $rs_row);
            }

            if (is_ok($rs_row) && $this->orderBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['order_id'][] = $order_id;

        $this->render('default', $data, $msg, $status);
    }



    /**
     * 取消订单
     *
     */
    public function cancel()
    {


        $order_id_str = s('order_id'); //订单Id ","分割
        $order_id = explode(',', $order_id_str);


        $data['order_state_id'] = StateCode::ORDER_STATE_CANCEL;

        //权限判断
        $user_id = Zero_Perm::getUserId();


        $Order_InfoModel = Order_InfoModel::getInstance();
        if (Zero_Perm::checkDataRights($user_id, $rows=$Order_InfoModel->get($order_id), 'buyer_user_id'))
        {
            $this->orderBaseModel->sql->startTransactionDb();

            $flag = $this->orderBaseModel->cancel($order_id, $rows);


            if ($flag && $this->orderBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['order_id'][] = $order_id;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 确认收货
     *
     */
    public function receive()
    {
        $order_id_str = s('order_id'); //订单Id ","分割
        $order_id = explode(',', $order_id_str);


        $data['order_state_id'] = StateCode::ORDER_STATE_FINISH;
        $data['order_is_received'] = 1;

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Perm::checkDataRights($user_id, $rows=$this->orderBaseModel->get($order_id),'buyer_user_id'))
        {   
             //$Payment_UniPay = new Payment_UniPay();
             //   $Payment_UniPay ->rsysparate($rows);

              //  die("测试分账接口信息");

            $this->orderBaseModel->sql->startTransactionDb();
            $flag = $this->orderBaseModel->receive($order_id, $rows);
            if ($flag && $this->orderBaseModel->sql->commitDb())
            {
                //升级会员分销等级
                $order_finished_row = $this->orderBaseModel->find(array('order_state_id'=>StateCode::ORDER_STATE_FINISH,'buyer_user_id'=>$user_id,'order_time:>='=>'2021-06-08 00:00:00'));
                
                $order_payment_amount_sum = 0;
                foreach ($order_finished_row as $key => $value) {
                    $order_payment_amount_sum += $value['order_payment_amount'];
                }
                $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
                $consumption_one = $Distribution_ThresholdConfigModel->getOne('consumption_one');
                $consumption_two = $Distribution_ThresholdConfigModel->getOne('consumption_two');
                $consumption_three = $Distribution_ThresholdConfigModel->getOne('consumption_three');
                Zero_Log::log($order_payment_amount_sum, 'order_payment_amount_sum', Zero_Log::INFO);
                if($order_payment_amount_sum>=$consumption_one['config_value']){
                    //累计消费初级
                    User_InfoModel::getInstance()->distribution_level($user_id,1);
                }
                if($order_payment_amount_sum>=$consumption_two['config_value']){
                    //累计消费初级
                    User_InfoModel::getInstance()->distribution_level($user_id,2);
                }
                if($order_payment_amount_sum>=$consumption_three['config_value']){
                    //累计消费初级
                    User_InfoModel::getInstance()->distribution_level($user_id,3);
                }
                // 执行分账处理操作
                // 20200709
                // 可以忽略
//                $Payment_UniPay = new Payment_UniPay();
//                $Payment_UniPay ->rsysparate($rows);


                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['order_id'][] = $order_id;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 订单详情
     *
     */
    public function detail()
    {
        header('content-type: text/html; charset=utf-8');
        $order_id = s('order_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $Order_InfoModel = Order_InfoModel::getInstance();
        $User_BaseModel = User_BaseModel::getInstance();
         // 银联支付的订单查询订单的接口信息
         // 防止由于网络原因导通知失败，订单状态没有更新
         // 只是针对待付款的，银联支付的订单
        $Order_InfoModel -> unipayStatus($order_id);




        $row = $this->orderBaseModel->getOne($order_id);


        //商家访问
        $store_id = Zero_Perm::getStoreId();
        //骑手访问
       $microStoreId         = Store_MicroBaseModel::microStoreId();
        $runner_user_base = $User_BaseModel->getOne($user_id);
        //是骑手
        $runner_order_info = array();
        if($runner_user_base['user_runner'] == StateCode::RUNNER_TYPE_NORMAL){
            $runner_order_info = $Order_InfoModel->findOne(array('runner_id'=>$user_id, 'order_id'=>$order_id));
        }
        //微店铺访问
        $microStoreId         = Store_MicroBaseModel::microStoreId();

        $data = array();
        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id') || ($store_id && $store_id == $row['store_id']) || $runner_order_info||($microStoreId && $microStoreId == $row['micro_store_id']))
        {
            $data = $this->orderBaseModel->getOrderDetail($order_id, $row);

            //file_put_contents("666.txt",json_encode($data));

            $user_base = $User_BaseModel->getOne($data['buyer_user_id']);
            if(!$data['buyer_user_name']){
                $data['buyer_user_name'] = $user_base['user_account'];
            }
           //  if(Base_ConfigModel::getConfig('is_rider'))
           //  {
           //      if($data['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_NO){
           //          if($data['order_state_id'] == StateCode::ORDER_STATE_PICKING){
           //              $data['order_state_name'] = '商家待接单';
           //          }
           //          if($data['order_state_id'] == StateCode::ORDER_STATE_SHIPPED || $data['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){
           //              $data['order_state_name'] = '已接单/备货中';
           //          }

           //          if($data['order_state_id'] == StateCode::ORDER_STATE_RECEIVED){
           //              $data['order_state_name'] = '已送达/已完成';
           //          }
           //          if($data['order_state_id'] == StateCode::ORDER_STATE_FINISH){
           //              $data['order_state_name'] = '已送达/已完成';
           //          }
           //      }else{
           //          if($data['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OFF){
           //              $data['order_state_name'] = '骑手已接单/取货中';
           //          }

           //          if($data['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_RECEIVE){
           //              $data['order_state_name'] = '骑手已取货/配送中';
           //          }

           //          if($data['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_SER){
           //              $data['order_state_name'] = '订单已取消';
           //          }
           //          if($data['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OK){
           //              $data['order_state_name'] = '骑手已送达/已完成';
           //          }

           //      }
           // }

                    //如果商家未接单 计算取消订单倒计时时间 到时未接单取消订单
            //已付款时间为准

//            //获取规定时间
           //$Base_ConfigModel = Base_ConfigModel::getInstance();
//             $data['order_surplus_time'] =Base_ConfigModel::getConfig('surplus_time');          //平台规定的超时限制 单位/秒
//             $admin_surplus_time = $data['order_surplus_time'] * 60;
//             $data['admin_surplus_time'] = $admin_surplus_time / 60;

//             if($data['order_state_id'] == StateCode::ORDER_STATE_PICKING || $data['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){

//                   $user_buy_time = strtotime($data['payment_time']);
//                   $surplus_time = time() - $user_buy_time;                               //距离付款时间过去了多长时间 单位/秒

//                   //判断 如果超过了时间 修改订单状态 并退还付款金额到买家余额
//                   if($admin_surplus_time < $surplus_time){

//                       $flag = $this->editOrderState($data);

//                       if($flag){
//                           $data['order_state_name'] = '订单已取消';
//                           $data['order_state_id'] = StateCode::ORDER_STATE_CANCEL;
//                       }

//                   }else{
//                       $data['surplus_time'] = (intval($admin_surplus_time) - intval($surplus_time));  //相差时间戳
//                   }


//                   $data['surplus_minute_time'] = floor($surplus_time%86400/60);  //相差分钟

//             }
//    //城市名
//               //file_put_contents("666.txt",json_encode($data['delivery']));
//               $city=$data['delivery']['da_province'].$data['delivery']["da_city"].$data['delivery']["da_county"];
// //              $city=$data['delivery']["da_city"];
//               //地址
//               $address=$data['delivery']['da_address'];
//               if(strpos($address,"省") !== false){
//                   $address = substr($address,strripos($address,"省"));
//               }
//               if(strpos($address,"市") !== false){
//                   $address = substr($address,strripos($address,"市"));
//               }
//               if(strpos($address,"区") !== false){
//                   $address = substr($address,strripos($address,"区"));
//               }
//               //var_dump($address);exit;
//               $address=$this->splitUtf8($address);
//               //用户经纬度
//               $data_O=$this->getLatLng($address,$city);

//               //$data['delivery']['da_lat']=$data_O['lat'];
//               //$data['delivery']['da_lng']=$data_O['lng'];
//               //卖家经纬度
//               $store_city=str_replace('/','',$data['store_area']);
// //              $store_city_o = substr($data['store_area'],strripos($data['store_area'],"/") + 1);
// //              $store_city = substr($store_city_o,0,strrpos($store_city_o,"/"));
//               $store_address = $data['store_address'];
//             //var_dump($store_address);
//                 //var_dump($store_address);exit;
//               $data_store = $this->getLatLng($store_address, $store_city);

//               //$data['store_latitude'] = $data_store['lat'];
//               //$data['store_longitude'] = $data_store['lng'];

//             //获取买家与卖家啊之间的距离
//             //$data['dress_distance'] = $this->getDistance($data['store_latitude'], $data['store_longitude'], $data['delivery']['da_lat'], $data['delivery']['da_lng']);

//             $address = $this->txMap_to_bdMap($data['delivery']['da_lat'], $data['delivery']['da_lng']);
//             $data['dress_distance'] = $this->getDistance_three($address['lat'], $address['lng'], $data['store_latitude'], $data['store_longitude']);

            //todo  京东查询物流信息
            if($data['is_jd_order'] == StateCode::JD_ORDER_YES){
                $third_order_id = $row["third_order_id"];
                $data['jd_wl'] = Order_ThirdModel::getInstance()->JDorderTrack($third_order_id);
                $logistics_time = $data['payment_time'];
                if($data['jd_wl']['orderTrack']){
                    $data['if_logistics']    = true;
                    $data['order_state_name'] = "卖家已处理";
                    $logistics_time = $data['jd_wl']['orderTrack'][0]["msgTime"];
                }
                $item = array();
                $item["logistics_time"] = "京东快递"; 
                $item["logistics_time"] = $logistics_time; 

                 $data['logistics'] = array();
                 $data['logistics'][] = $item;
            }


            $msg = __('操作成功');
            $status = 200;
        }else
        {
            $msg = __('无该订单访问权限!');
            $status = 250;
        }
//        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
//        {
//            $data = $this->orderBaseModel->getOrderDetail($order_id, $row);
//
//            $msg = __('操作成功');
//            $status = 200;
//        }
//        else
//        {
//            $msg = __('无该订单访问权限!');
//            $status = 250;
//        }

          
      
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['activity_item'] = $Store_ActivityBaseModel->getOne($value['activity_id']);
        }
        if($data['is_pre']==1){
            if($data['pre_status']==0){
                $cencel_flag = false;
                $cancel_time = $data['order_time']+($data['items'][0]['activity_item']['activity_rule']['payDuration']*60);
                Zero_Log::log($cancel_time, 'cancel_time', Zero_Log::INFO);
                if(time()>$cancel_time){
                    $cencel_flag = true;

                }
                if((strtotime($data['items'][0]['activity_item']['activity_rule']['pre_endtime'])<time())&& ($data['order_state_id']!=2070)||$cencel_flag){
                    //过了待付定金的时间还是没付，把订单状态改成已取消
                    $data['order_state_id'] = 2070;
                    $edit_data['order_state_id'] = 2070;
                    $Order_BaseModel = new Order_BaseModel();
                    $Order_InfoModel = new Order_InfoModel();
                    $Consume_TradeModel = new Consume_TradeModel();
                    $Order_InfoModel->edit($order_id,$edit_data);
                    $Order_BaseModel->edit($order_id,$edit_data);
                    $trade_row = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
                    $Consume_TradeModel->edit($trade_row['consume_trade_id'],$edit_data);
                }

                $data['order_payment_amount'] = $data['deposit_price'];
            }
            if($data['pre_status']==1){

                //待付尾款
                if((strtotime($data['items'][0]['activity_item']['activity_rule']['balance_endtime'])<time())&& ($data['order_state_id']!=2070)){
                    //过了待付定金的时间还是没付，把订单状态改成已取消
                    $data['order_state_id'] = 2070;
                    $edit_data['order_state_id'] = 2070;
                    $Order_BaseModel = new Order_BaseModel();
                    $Order_InfoModel = new Order_InfoModel();
                    $Consume_TradeModel = new Consume_TradeModel();
                    $Order_InfoModel->edit($order_id,$edit_data);
                    $Order_BaseModel->edit($order_id,$edit_data);
                    $trade_row = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
                    $Consume_TradeModel->edit($trade_row['consume_trade_id'],$edit_data);
                }
                if($data['is_expand']==1){
                    $data['order_payment_amount'] = $data['order_payment_amount'] - $data['expand_price'];
                }else{
                    $data['order_payment_amount'] = $data['balance_price'];
                }
            }
            
        }
        $data['wait_shipping_cancel_time']=date("Y-m-d H:i:s");

        $data['cancel_time']=Order_BaseModel::CANCEL_TIME ; // 自定取消时间，单位是小时
        
        $data['payee_account_name'] = Base_ConfigModel::getConfig("payee_account_name");
        $data['bank_name'] = Base_ConfigModel::getConfig("bank_name");
        $data['bank_account'] = Base_ConfigModel::getConfig("bank_account");
        $data['inter_bank_num'] = Base_ConfigModel::getConfig("inter_bank_num");
        
        
        $invoice_row = Order_InvoiceModel::getInstance()->findOne(array('order_id'=>$order_id));
        $data['invoice'] = $invoice_row;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 订单详情
     *
     */
    public function detail2()
    {
        header('content-type: text/html; charset=utf-8');
        $out_trade_no = s('id');

        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($out_trade_no);
        if ($trade_combine){
            $order_id_row   = implode(",", $trade_combine["order_ids"]);
            $order_id       = $order_id_row[0];
        }else{
            $order_id = $out_trade_no;
        }

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $Order_InfoModel = Order_InfoModel::getInstance();
        $User_BaseModel = User_BaseModel::getInstance();
        // 银联支付的订单查询订单的接口信息
        // 防止由于网络原因导通知失败，订单状态没有更新
        // 只是针对待付款的，银联支付的订单
        $Order_InfoModel -> unipayStatus($order_id);
        $row = $this->orderBaseModel->getOne($order_id);


        //商家访问
        $store_id = Zero_Perm::getStoreId();
        //骑手访问
        $microStoreId         = Store_MicroBaseModel::microStoreId();
        $runner_user_base = $User_BaseModel->getOne($user_id);
        //是骑手
        $runner_order_info = array();
        if($runner_user_base['user_runner'] == StateCode::RUNNER_TYPE_NORMAL){
            $runner_order_info = $Order_InfoModel->findOne(array('runner_id'=>$user_id, 'order_id'=>$order_id));
        }
        //微店铺访问
        $microStoreId         = Store_MicroBaseModel::microStoreId();

        $data = array();
        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id') || ($store_id && $store_id == $row['store_id']) || $runner_order_info||($microStoreId && $microStoreId == $row['micro_store_id']))
        {
            $data = $this->orderBaseModel->getOrderDetail($order_id, $row);

            //file_put_contents("666.txt",json_encode($data));

            $user_base = $User_BaseModel->getOne($data['buyer_user_id']);
            if(!$data['buyer_user_name']){
                $data['buyer_user_name'] = $user_base['user_account'];
            }

            //todo  京东查询物流信息
            if($data['is_jd_order'] == StateCode::JD_ORDER_YES){
                $third_order_id = $row["third_order_id"];
                $data['jd_wl'] = Order_ThirdModel::getInstance()->JDorderTrack($third_order_id);
                $logistics_time = $data['payment_time'];
                if($data['jd_wl']['orderTrack']){
                    $data['if_logistics']    = true;
                    $data['order_state_name'] = "卖家已处理";
                    $logistics_time = $data['jd_wl']['orderTrack'][0]["msgTime"];
                }
                $item = array();
                $item["logistics_time"] = "京东快递";
                $item["logistics_time"] = $logistics_time;

                $data['logistics'] = array();
                $data['logistics'][] = $item;
            }


            $msg = __('操作成功');
            $status = 200;
        }else
        {
            $msg = __('无该订单访问权限!');
            $status = 250;
        }

        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['activity_item'] = $Store_ActivityBaseModel->getOne($value['activity_id']);
        }
        if($data['is_pre']==1){
            if($data['pre_status']==0){
                $cencel_flag = false;
                $cancel_time = $data['order_time']+($data['items'][0]['activity_item']['activity_rule']['payDuration']*60);
                Zero_Log::log($cancel_time, 'cancel_time', Zero_Log::INFO);
                if(time()>$cancel_time){
                    $cencel_flag = true;

                }
                if((strtotime($data['items'][0]['activity_item']['activity_rule']['pre_endtime'])<time())&& ($data['order_state_id']!=2070)||$cencel_flag){
                    //过了待付定金的时间还是没付，把订单状态改成已取消
                    $data['order_state_id'] = 2070;
                    $edit_data['order_state_id'] = 2070;
                    $Order_BaseModel = new Order_BaseModel();
                    $Order_InfoModel = new Order_InfoModel();
                    $Consume_TradeModel = new Consume_TradeModel();
                    $Order_InfoModel->edit($order_id,$edit_data);
                    $Order_BaseModel->edit($order_id,$edit_data);
                    $trade_row = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
                    $Consume_TradeModel->edit($trade_row['consume_trade_id'],$edit_data);
                }

                $data['order_payment_amount'] = $data['deposit_price'];
            }
            if($data['pre_status']==1){

                //待付尾款
                if((strtotime($data['items'][0]['activity_item']['activity_rule']['balance_endtime'])<time())&& ($data['order_state_id']!=2070)){
                    //过了待付定金的时间还是没付，把订单状态改成已取消
                    $data['order_state_id'] = 2070;
                    $edit_data['order_state_id'] = 2070;
                    $Order_BaseModel = new Order_BaseModel();
                    $Order_InfoModel = new Order_InfoModel();
                    $Consume_TradeModel = new Consume_TradeModel();
                    $Order_InfoModel->edit($order_id,$edit_data);
                    $Order_BaseModel->edit($order_id,$edit_data);
                    $trade_row = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
                    $Consume_TradeModel->edit($trade_row['consume_trade_id'],$edit_data);
                }
                if($data['is_expand']==1){
                    $data['order_payment_amount'] = $data['order_payment_amount'] - $data['expand_price'];
                }else{
                    $data['order_payment_amount'] = $data['balance_price'];
                }
            }

        }
        $data['wait_shipping_cancel_time']=date("Y-m-d H:i:s");

        $data['cancel_time']=Order_BaseModel::CANCEL_TIME ; // 自定取消时间，单位是小时

        $data['payee_account_name'] = Base_ConfigModel::getConfig("payee_account_name");
        $data['bank_name'] = Base_ConfigModel::getConfig("bank_name");
        $data['bank_account'] = Base_ConfigModel::getConfig("bank_account");
        $data['inter_bank_num'] = Base_ConfigModel::getConfig("inter_bank_num");


        $invoice_row = Order_InvoiceModel::getInstance()->findOne(array('order_id'=>$order_id));
        $data['invoice'] = $invoice_row;

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 申请开票
     *
     */
    public function invoiceApply()
    {
        header('content-type: text/html; charset=utf-8');
        $order_id = s('order_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $User_BaseModel = User_BaseModel::getInstance();

        $row = $this->orderBaseModel->getOne($order_id);

        //商家访问
        $store_id = Zero_Perm::getStoreId();

        //微店铺访问
        $microStoreId         = Store_MicroBaseModel::microStoreId();
        $data = array();
        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
        {
            $data = $this->orderBaseModel->getOrderDetail($order_id, $row);

            $user_base = $User_BaseModel->getOne($data['buyer_user_id']);
            if(!$data['buyer_user_name']){
                $data['buyer_user_name'] = $user_base['user_account'];
            }


            $invoice_row = Order_InvoiceModel::getInstance()->findOne(array('order_id'=>$order_id));
            $data['invoice'] = $invoice_row;
        
        
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('无该订单访问权限!');
            $status = 250;
        }


        $this->render('default', $data, $msg, $status);
    }

       /**
     * 提交订单开票信息
     */
    public function saveOrderInvoiceApply()
    {
        $order_id                       = s('order_id');//订单号
        $invoice_title                  = s('invoice_title');//发票抬头
        $invoice_company_code           = s('invoice_company_code');//纳税人识别号
        $invoice_kind_id                = s('invoice_kind_id'); //发票类型，1-普票；2-专票
        
        $invoice_company_address        = s('invoice_company_address');//地址
        $invoice_company_phone          = s('invoice_company_phone');//电话
        $invoice_company_bank           = s('invoice_company_bank');//开户银行
        $invoice_company_bank_account   = s('invoice_company_bank_account');//开户银行账号

        /*$invoice_delivery_address     = s('invoice_delivery_address');//发票收件地址
        $invoice_delivery_contacter   = s('invoice_delivery_contacter');//联系人
        $invoice_delivery_mobile      = s('invoice_delivery_mobile');//电话
        */
        
        $invoice_receive_email        = s('invoice_receive_email');//邮箱

        $row = $this->orderBaseModel->getOne($order_id);

        Zero_Perm::checkLogin(true);
        $user_row   = Zero_Perm::getUserRow();
        $user_id    = $user_row['user_id'];

        $data = array();
        if(Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
        {
            //判断订单是否已经开票，已经开过了，不能开。
            $order_info = Order_InfoModel::getInstance()->getOne($order_id);
            if($order_info['invoice_is_write'] == 2)
            {
                throw new Exception('发票已开，不可以重复申请');
            }

            //已经申请，尚未开票的，可以开
            $add_data = array();
            $add_data['order_id']                       = $order_id;
            $add_data['store_id']                       = $row['store_id'];
            $add_data['buyer_user_id']                  = $row['buyer_user_id'];
            $add_data['invoice_type_id']                = 2;//发票类型(ENUM):0-none; 1-纸质发票; 2-电子;
            $add_data['invoice_kind_id']                = 1;//发票种类(ENUM):0-none; 1-普票; 2-专票
            $add_data['invoice_from']                   = 1;//发票来源(ENUM):1-买家向卖家申请; 2-卖家向平台申请
            $add_data['invoice_type']                   = "company";//发票类型(ENUM):person-个人;company-公司
            $add_data['order_invoice_title']            = $invoice_title;
            $add_data['invoice_kind_id']                = $invoice_kind_id;//发票类型
            $add_data['invoice_company_code']           = $invoice_company_code;
            $add_data['invoice_company_address']        = $invoice_company_address;
            $add_data['invoice_company_phone']          = $invoice_company_phone;
            $add_data['invoice_company_bank']           = $invoice_company_bank;
            $add_data['invoice_company_bank_account']   = $invoice_company_bank_account;
            $add_data['invoice_receive_email']          = $invoice_receive_email;
            $add_data['invoice_state_id']               = 1;//1-待开票；2-已开票
            $add_data['create_time']                    = get_datetime();

            $field_row = array();
            $field_row['order_id']     = $order_id;
            $field_row['store_id']     = $row['store_id'];
            $field_row['invoice_from'] = 1;
            $invoice_row = Order_InvoiceModel::getInstance()->findOne($field_row);
            if($invoice_row)
            {
                $add_data['order_invoice_id'] = $invoice_row['order_invoice_id'];
            }
            $flag = Order_InvoiceModel::getInstance()->save($add_data,true);

            if($flag)
            {
                $status = 200;
                $msg = "成功";

                $flag2 = Order_InfoModel::getInstance()->edit($order_id,array('invoice_is_write'=>1),false);
            }
            else
            {
                $status = 250;
                $msg = "失败";
            }
        }
        else
        {
            $msg = __('无该订单访问权限!');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }


    
    
    
        function getLatLng($address='',$city='')
    {
        header('content-type: text/html; charset=utf-8');
        $result = array();
        //$url ="http://api.map.baidu.com/reverse_geocoding/v3/?address=".$address."&city=".$city."&ak="."qTx4y93e0GhF7xN3f8IifaMyCnFlHdgb";
        $url ="http://api.map.baidu.com/geocoder/v2/?callback=renderOption&output=json&address=".$address."&city=".$city."&ak="."Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF&callback=initialize";
        $data = file_get_contents($url);
        $data = str_replace('initialize&&initialize(', '', $data);
        //var_dump($data);exit;
        $data = str_replace(')', '', $data);
        $data = json_decode($data,true);
        if (!empty($data) && $data['status'] == 0) {
            $result['lat'] = $data['result']['location']['lat'];
            $result['lng'] = $data['result']['location']['lng'];
            return $result;//返回经纬度结果
        }else{
            return null;
        }

    }

    function splitUtf8($string, $len = 1) {
        $start  = 0;
        $strlen = mb_strlen($string);
        while ($strlen) {
            $array[] = mb_substr($string, $start, $len,"utf8");
            $string  = mb_substr($string, $len, $strlen,"utf8");
            $strlen  = mb_strlen($string);
        }

        $in_str = ['栋',
                   '单元',
                   '楼号',
                    '号',
                   '楼',
                   '室','0','1','2','3','4','5','6','7','8','9','10',
                    '一','二', '三', '四', '五', '六', '七', '八', '九', '十'
                ];


        foreach ($array as $key=>$val){
            if(in_array($val ,$in_str)){
                unset($array[$key]);
            }
        }

        $imStr = implode(',', $array);
        return  str_replace(",","",$imStr);
    }

    function txMap_to_bdMap($lat,$lng){
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $lng;
        $y = $lat;
        $z =sqrt($x * $x + $y * $y) + 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) + 0.000003 * cos($x * $x_pi);
        $lng = $z * cos($theta) + 0.0065;
        $lat = $z * sin($theta) + 0.006;
        return array('lng'=>$lng,'lat'=>$lat);
    }


    public function getDistance_three($lat1=0,$lng1=0,$lat2=0,$lng2=0)
    {
        $result = array();
        $result['distance'] = 0.00;//距离 公里
        $result['duration'] = 0.00;//时间 分钟
        $ak = 'ZU1ldcY0cvDp4CpZVIHHu4j6hfHDFxUT';
        $url = 'http://api.map.baidu.com/routematrix/v2/riding?output=json&origins='.$lat1.','.$lng1.'&destinations='.$lat2.','.$lng2.'&ak='.$ak.'&tactics=11';
        $data = file_get_contents($url);
        $data = json_decode($data,true);
        if (!empty($data) && $data['status'] == 0) {
            $result['distance'] = $data['result'][0]['distance']['text'];
            $result['duration'] = $data['result'][0]['duration']['text'];
        }
        $result['distance'] = str_replace("公里","",$result['distance']);
        $result['distance'] = str_replace("米","",$result['distance']);
        return $result['distance'];
        return $result;
    }

     public function getDistance($lat_two, $lng_two, $lat_one = 31.13076, $lng_one = 121.39556){
         $radLat1 = deg2rad($lat_one);  //当前地址 纬度
         $radLat2 = deg2rad($lat_two);  //目标地址 纬度
         $radLng1 = deg2rad($lng_one);  //当前地址 经度
         $radLng2 = deg2rad($lng_two);  //目标地址 经度
         $a = $radLat1 - $radLat2;//两纬度之差,纬度<90
         $b = $radLng1 - $radLng2;//两经度之差纬度<180
         $s_distance = 2*asin(sqrt(pow(sin($a/2),2) + cos($radLat1)*cos($radLat2)*pow(sin($b/2),2)))*6378.137;
         return round($s_distance,2);  //单位km
     }
          //超时未接单 修改订单状态
     public function editOrderState($data_r = array()){
         $Order_BaseModel = Order_BaseModel::getInstance();
         $Order_InfoModel = Order_InfoModel::getInstance();
         $flag = true;
         $data = $data_r;

         //如果是前端发出的请求
         if(!$data_r){
            $order_id = s('order_id');
            $data['order_id'] = $order_id;

            $user_id = Zero_Perm::getUserId();
            if(!$user_id){
                  $msg = __('操作失败');
                  $status = 250;
                return $this->render('default', $data, $msg, $status);
            }

            $base_data = $Order_BaseModel->getOne($order_id);
            $info_data = $Order_InfoModel->getOne($order_id);
            $data = array_merge($base_data, $info_data);
         }
         //权限判断
         $user_id = Zero_Perm::getUserId();

         $row = $this->orderBaseModel->getOne($data['order_id']);

         //商家访问
         $store_id = Zero_Perm::getStoreId();

         //权限判断
         if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id') || ($store_id && $store_id == $row['store_id']) ){
             if($data){
                 $order_info = $Order_InfoModel->getOne($data['order_id']);

                 //如果还未接单执行操作
                 if($order_info['order_state_id'] == StateCode::ORDER_STATE_PICKING  || $data['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){
                     $Order_BaseModel->sql->startTransactionDb();

                     $flag_base = $Order_BaseModel->edit($data['order_id'], array('order_state_id'=>StateCode::ORDER_STATE_CANCEL));
                     $flag_info = $Order_InfoModel->edit($data['order_id'], array('order_state_id'=>StateCode::ORDER_STATE_CANCEL));

                     //买家已经付款 进行退款到余额
                     $flag_money = true;
                      $flag_his = true ;
                      /******
                        骑手功能 退款的屏蔽掉 20200716
                     if($data['order_is_paid'] == StateCode::ORDER_PAID_STATE_YES){
                         $User_ResourceModel = User_ResourceModel::getInstance();

                         //买家已经有的余额
                         $AlreadyMoney = $User_ResourceModel->getOne($data['buyer_user_id']);

                         //查询订单付款金额 order_payment_amount
                         $order_payment_amount = $data['order_payment_amount'];

                         $after_money = $AlreadyMoney['user_money'] + $order_payment_amount;

                         $flag_money = $User_ResourceModel->edit($data['buyer_user_id'], array('user_money'=>$after_money));

                         //添加用户记录
                         $flag_his = $this->addUserMoneyHistory($data['order_id'] ,$order_payment_amount, $data['buyer_user_id']);
                     }

                     *****/

                     //提交
                     if($flag_base && $flag_info && $flag_money && $flag_his && $Order_BaseModel->sql->commitDb()){
                         $flag = true;
                     }else{
                         $Order_BaseModel->sql->rollBackDb();
                         $flag = false;
                     }
                 }

             }
         }


         if($data_r){
             return $flag;
         }else{

             if($flag){
                 $msg = __('操作成功');
                 $status = 200;
             }else{
                 $msg = __('操作失败');
                 $status = 250;
             }

             return  $this->render('default', $data, $msg, $status);
         }
     }


     //余额变动日志信息表
     public function addUserMoneyHistory($order_id, $order_payment_amount, $user_id){
         $Consume_RecordModel = Consume_RecordModel::getInstance();
         $User_BaseModel = User_BaseModel::getInstance();

         $consume_record_row = array();
         $time = time();
         $user_base = $User_BaseModel->getOne($user_id);
         $consume_record_row['order_id'] = $order_id;
         $consume_record_row['user_id']  = $user_id;
         $consume_record_row['user_nickname']  = $user_base['user_nickname'];
         $consume_record_row['store_id']  = 0;
         $consume_record_row['chain_id']  = 0;
         $consume_record_row['record_total']  = $order_payment_amount;
         $consume_record_row['record_money']  = $order_payment_amount;
         $consume_record_row['record_date']  = date('Y-m-d', $time);


         $consume_record_row['record_year']  = date('Y', $time);
         $consume_record_row['record_month']  = date('n', $time);
         $consume_record_row['record_day']  = date('j', $time);

         $consume_record_row['record_title']  = '商家超时未接单自动退款';
         $consume_record_row['record_desc']  = '超时退款';
         $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
         $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;
         $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;

         $flag = $Consume_RecordModel->add($consume_record_row);

         return $flag;
     }


    /**
     * 查看订单物流信息
     *
     */
    public function delivery()
    {
        $order_id = s('order_id');

        //权限判断
        $user_id = Zero_Perm::getUserId();

        $store_id = Zero_Perm::getStoreId();

        $data = $this->orderBaseModel->getOrderDetail($order_id);


        $this->render('default', $data);
    }


    /**
     * 订单商品评价
     *
     */
    public function comment()
    {
        //权限判断
        $user_id = Zero_Perm::getUserId();

        $order_item_evaluation_status = i('order_item_evaluation_status', 0);



        $data = $this->orderBaseModel->getEvaluationItem($user_id, $order_item_evaluation_status);

        /* @var $Product_CommentModel Product_CommentModel*/
        //$Product_CommentModel = Product_CommentModel::getInstance();
        //$Product_CommentModel->find(array('user_id'=>$user_id));

        $this->render('default', $data);
    }


    /**
     * 商品评价
     *
     * @access public
     */
    public function commentAdd()
    {
        $item_id = i('item_id');
        $order_id = s('order_id');

        $this->render('default', array());
    }

    /**
     * 订单商品评价
     *
     */
    public function storeComment()
    {
        //权限判断
        $user_id = Zero_Perm::getUserId();

        $order_evaluation_status = i('order_evaluation_status', 1);

        $data = $this->orderBaseModel->getStoreEvaluation($user_id, $order_evaluation_status);

        /* @var $Product_CommentModel Product_CommentModel*/
        //$Product_CommentModel = Product_CommentModel::getInstance();
        //$Product_CommentModel->find(array('user_id'=>$user_id));

        $this->render('default', $data);
    }



    /**
     * 添加订单评价  = order_comment
     *
     * @access public
     */
    public function storeCommentManage()
    {
        $data = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $order_id = s('order_id');
        $Order_InfoModel = Order_InfoModel::getInstance();

        $row = $Order_InfoModel->getOne($order_id);

        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
        {

            if (Order_BaseModel::ifBuyEvaluation($row['order_state_id'], $row['order_buyer_evaluation_status'])) {

                $order_item_evaluation_status = i('order_item_evaluation_status', StateCode::ORDER_ITEM_EVALUATION_NO);

                $data = $this->orderBaseModel->getEvaluationItem($user_id, $order_item_evaluation_status, $order_id);
                $data['is_evaluation'] = false;
                $msg = __('操作成功');
                $status = 200;
            } else {
                $order_item_evaluation_status = i('order_item_evaluation_status', StateCode::ORDER_ITEM_EVALUATION_YES);
                $data = $this->orderBaseModel->getEvaluationItem($user_id, $order_item_evaluation_status, $order_id);
                $data['order_evaluation'] = Order_CommentModel::getInstance()->getOne($order_id);

                $data['is_evaluation'] = true;
                //店铺信息
                $msg = __('该订单已评价！');
                $status = 200;
            }

            //店铺信息
            $data['store_info'] = current(Store_BaseModel::getInstance()->getStore($row['store_id']));
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 订单评价
     * 1.读取订单商品，
     * 2.如果评价了读取评价信息
     *
     * @access public
     */
    public function storeEvaluationWithContent()
    {
        $data = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $order_id = s('order_id');
        $Order_InfoModel = Order_InfoModel::getInstance();

        $row = $Order_InfoModel->getOne($order_id);
        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
        {
            $order_item_evaluation_status = array(StateCode::ORDER_ITEM_EVALUATION_NO, StateCode::ORDER_ITEM_EVALUATION_YES);

            $data = $this->orderBaseModel->getEvaluationItem($user_id, $order_item_evaluation_status, $order_id);

            $product_comment_rows = Product_CommentModel::getInstance()->find(array('order_id' => $order_id, 'user_id' => $user_id));

            foreach ($data['items'] as $key=>$item) {
                foreach ($product_comment_rows as $product_comment_row) {
                    if ($product_comment_row['item_id'] == $item['item_id']) {
                        $data['items'][$key] = $data['items'][$key] + $product_comment_row;
                    }
                }
            }
            $data['order_evaluation'] = Order_CommentModel::getInstance()->getOne($order_id);


            //店铺信息
            $data['store_info'] = current(Store_BaseModel::getInstance()->getStore($row['store_id']));

            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改订单地址
     */

    public function changeOrderAddress()
    {
        //没做相关判断，后期补充
        $user_id = Zero_Perm::getUserId();
        $data = array();
        $order_id = s('order_id');
        $data['da_province_id'] = s('da_province_id', '');
        $data['da_province'] = s('da_province', '');
        $data['da_city_id'] = s('da_city_id', '');
        $data['da_city'] = s('da_city', '');
        $data['da_county_id'] = s('da_county_id', '');
        $data['da_county'] = s('da_county', '');
        $data['da_address'] = s('da_address', '');
        $data['da_postalcode'] = s('da_postalcode', '');

        $data['da_name'] = s('da_name', '');
        $data['da_mobile'] = s('da_mobile', '');
        $flag = Order_DeliveryAddressModel::getInstance()->edit($order_id,$data);
        if ($flag)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', array(), $msg, $status);
    }

    /**
     * 添加订单评价
     *
     * @access public
     */
    public function addOrderComment()
    {
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data = array();
        $data['order_id'] = s('order_id');
        $data['item_column'] = r('item', array());

        if (!is_array($data['item_column']))
        {
            //以字符串的形式接受，然后转成数组
            $data['item_column'] =  json_decode($data['item_column']);
        }

        $data['store_desccredit'] = i('store_desccredit', 5);
        $data['store_servicecredit'] = i('store_servicecredit', 5);
        $data['store_deliverycredit'] = i('store_deliverycredit', 5);
        $data['comment_is_anonymous']=s("comment_is_anonymous");
        $data['comment_image'] = array_filter(r('upload_img',array()));
        $data['comment_content'] = trim(s('comment_content',''));
        $data['comment_video'] = trim(s('comment_video',''));
        $data['video_image'] = trim(s('video_image',''));
        //
        Zero_Log::log($data, 'userOrder');
        if (Zero_Perm::checkDataRights($user_id, $row=$this->orderBaseModel->getOne($data['order_id']),'buyer_user_id'))
        {

            $this->orderBaseModel->sql->startTransactionDb();

            $comment_id = $this->orderBaseModel->addOrderComment($data);

            if ($comment_id && $this->orderBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }

    public function fixActivitySingData( &$cart_rows ){
        if( !$cart_rows ){
            throw new Zero_Exception_Db(__('订单信息有误!'));
        }

        if( !$cart_rows['info']['ac_id'] && !$cart_rows['info']['ac_id'] ){
            return $cart_rows;
        }

        //单一活动中只有一个订单且只有一个商品
        $store_rows = current( $cart_rows['items'] );
        $item_rows  = current( $store_rows['items'] );
        if( ($cart_rows['info']['ac_id'] && !$item_rows['pulse_cutprice']) || ( $cart_rows['info']['gb_id'] && $item_rows['pulse']['pluse_groupbook']) ){
            throw new Zero_Exception_Db(__('促销信息有误!'));
        }

        $store_rows['activitys']['gift'] = array();      //取消店铺活动
        $store_rows['activitys']['reduction'] = array(); //取消店铺活动
        $store_rows['activitys']['coupons'] = array();   //取消店铺活动
        $store_rows['activitys']['activitys'] = array(); //取消店铺活动
        $store_rows['bargains']   = array();
        $store_rows['bargainDiv'] = array();
        $store_rows['giftsDiv']   = array();
        $store_rows['postFree']   = array();
        $store_rows['freight']    = 0;
        $item_rows['pulse_discount']  = array();         //取消商品活动
        $item_rows['pulse_gift']      = array();         //取消商品活动
        $item_rows['pulse_reduction'] = array();         //取消商品活动
        $item_rows['pulse_bargains']  = array();         //取消商品活动
        $item_rows['pulse_gift_cart'] = array();         //取消商品活动

        if( $cart_rows['info']['ac_id'] && $item_rows['pulse_cutprice'] ){
            $cutprice_row = Activity_CutpriceModel::getInstance()->getOne( $cart_rows['info']['ac_id'] );
            if( !$cutprice_row || ($cutprice_row['activity_id'] != $item_rows['pulse_cutprice']['activity_id'])){
                throw new Zero_Exception_Db(__('活动信息有误!'));
            }
            // if( $cutprice_row['ac_status'] != StateCode::CUTPRICE_ACTYVITY_SUC ){
            //     throw new Zero_Exception_Db(__('活动未完成!'));
            // }
            $store_rows['activityDiscountMoney'] = $cutprice_row['ac_sale_price'] - $cutprice_row['ac_mix_limit_price'];
        }

        if( $cart_rows['info']['gb_id'] && $item_rows['pluse_groupbook'] ){

        }

        $store_rows['order_money_select_items'] = max($store_rows['productMoneySelGoods'] - $store_rows['activityDiscountMoney'],0);
        $store_rows['items'] =  array($item_rows);

        $cart_rows['orderSelMoneyAmount'] = $store_rows['order_money_select_items'];
        $cart_rows['orderSelPointsAmount'] = 0;
        $cart_rows['user_voucher_ids']    = array();
        $cart_rows['items'] = array($store_rows);

        return $cart_rows;
    }


    /**
     * 出库审核 - 传入仓库及拆单信息  添加商品出入库单据-所有商品变动
     * 订单捡货/出库接口
     *
     * @copy mdu=invoicing&ctl=Stock_Bill&met=add
     * @access public
     */

    public function picking()
    {
        $store_id = Zero_Perm::getStoreId();

        if (!$store_id) {
            $chain_id = Zero_Perm::getChainId();
            $chain_row = Chain_BaseModel::getInstance()->getOne($chain_id);
            $store_id = $chain_row['store_id'];
        }

        $data['bill']['stock_bill_date']         = get_date();//s('stock_bill_date')            ; // 单据日期
        $data['bill']['bill_type_id']            = i('bill_type_id')               ; // 业务类别purchase_type_id, sale_type_id(ENUM):1-入库;2-出库
        $data['bill']['stock_transport_type_id'] = i('stock_transport_type_id')    ;
        $data['bill']['warehouse_id']            = i('warehouse_id')               ;
        $data['bill']['store_id']                = $store_id         ;
        $data['bill']['employee_id']             = Zero_Perm::getUserId()          ;
        $order_id                                = s('order_id')                ;
        $data['bill']['order_id']                = $order_id;

        $data['bill']['stock_bill_amount'] = 0;

        if (!$data['bill']['bill_type_id'])
        {
            throw new Exception(__('错误的业务类别！'));
        }

        if (!$data['bill']['stock_transport_type_id'])
        {
            throw new Exception(__('错误的stock_transport_type_id！'));
        }

        //todo 订单信息验证。  $data['bill']['order_id']
        if ($order_id) {
            $Order_BaseModel = Order_BaseModel::getInstance();
            $order_data_row = $Order_BaseModel->getOne($order_id);
            if (!Order_BaseModel::ifPicking($order_data_row['order_state_id'])) {
                throw new Exception(__('该状态不可进行出库审核！'));
            }
            if (!Order_BaseModel::canPicking($order_id,$order_data_row['order_state_id'])) {
                throw new Exception(__('该状态不可进行出库审核！'));
            }
            if (!Order_BaseModel::canShipping($order_id,$order_data_row['order_state_id'])) {
                throw new Exception(__('该状态不可进行出库审核！'));
            }
        }

        if (Store_ConfigModel::ifEnabledInvoicing($store_id) && !$data['bill']['warehouse_id'])
        {
            throw new Exception(__('请选择仓库！'));
        }

        $data['item'] = array();

        foreach (r('items') as $item)
        {
            if (isset($item['order_item_unit_price'])){
                $item['bill_item_subtotal'] = $item['order_item_unit_price'] * $item['bill_item_quantity'];
            }
            else
            {
                $item['bill_item_subtotal'] = 0;
            }


            if ($order_id){
                if (!isset($item['order_item_id'])){
                    throw new Exception(__('order_item_id is dismiss！'));
                }
            }
            $item_row = array(
                'item_id'      => $item['item_id'],
                'order_item_id' => @intval($item['order_item_id']),
                'bill_item_quantity' => $item['bill_item_quantity'],
                'bill_type_id' => $data['bill']['bill_type_id'],
                'stock_transport_type_id' => $data['bill']['stock_transport_type_id'],
                'warehouse_id' => $data['bill']['warehouse_id'],
                'store_id' => $data['bill']['store_id'],
                'bill_item_remark' => s('bill_item_remark'),
                'bill_item_subtotal'=> $item['bill_item_subtotal']
            );

            $data['bill']['stock_bill_amount'] += $item['bill_item_subtotal'];
            if ($item_row['bill_item_quantity'] > 0){
                $data['item'][] = $item_row;
            }
        }

        //判断出库是否为空
        if (!empty($data['item'])) {
            /* @var $Stock_BillModel Stock_BillModel */
            $Stock_BillModel = Stock_BillModel::getInstance();
            $Stock_BillModel->sql->startTransactionDb();

            //存入stock_bill
            if (!$order_id){
                $stock_bill_id = $Stock_BillModel->addBill($data, true);
            } else {
                $stock_bill_id = $Stock_BillModel->addOrderBill($data, true);
            }

            if ($stock_bill_id && $Stock_BillModel->sql->commitDb()) {
                $msg = __('操作成功');
                $status = 200;
            } else {
                $Stock_BillModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

            $data['bill']['stock_bill_id'] = $stock_bill_id;

        } else {
            $msg = __('请选择出库商品');
            $status = 250;
        }
        $this->render('default', $data['bill'], $msg, $status);

    }


/**
     * 上传支付凭证
     *
     * @access public
     */
    public function uploadPaymentVoucherImg()
    {
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $order_id                   = s('order_id');
        $payment_voucher_url        = r('payment_voucher_url');//付款凭证
        $payment_voucher_url = implode(',',$payment_voucher_url);

        if(empty($order_id)){
            throw new Exception("参数有误");
        }

        if(empty($payment_voucher_url)){
            throw new Exception("请上传支付凭证");
        }

        $row = Order_InfoModel::getInstance()->getOne($order_id);

        if (Zero_Perm::checkDataRights($user_id, $row,'buyer_user_id'))
        {
            $data = array();
            $data['payment_voucher_url']            = $payment_voucher_url;//付款凭证
            $data['payment_voucher_is_upload']      = 1;//是否上传付款凭证
            $flag = Order_InfoModel::getInstance()->edit($order_id,$data);

            if ($flag)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }


}
