<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-11, Javi
 * @request string $return_id 退货记录ID
 * @request string $return_number 退货编号
 * @request int $service_type_id 服务类型
 * @request string $order_id 订单编号
 * @request string $order_number 订单编号
 * @request float $order_amount 订单总额
 * @request string $order_item_ids 退货商品编号(DOT):0为退款
 * @request int $item_type_id 1默认2团购商品3限时折扣商品4组合套装5赠品
 * @request string $order_item_name 退款商品名称
 * @request int $order_item_num 退货数量
 * @request string $order_item_image 商品图片
 * @request string $return_item_image 退货凭证
 * @request float $return_refund_amount 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
 * @request int $store_id 店铺id
 * @request int $seller_store_id 卖家ID
 * @request string $seller_user_account 卖家账号
 * @request int $buyer_store_id 买家ID
 * @request string $buyer_user_account 买家会员名
 * @request string $return_add_time 添加时间
 * @request int $return_reason_id 退款理由id
 * @request string $return_reason 退款理由
 * @request string $return_buyer_message 买家退货备注
 * @request string $return_addr_contacter 收货人
 * @request string $return_tel 联系电话
 * @request string $return_addr 收货地址详情
 * @request int $return_post_code 邮编
 * @request int $express_id 物流公司编号
 * @request string $return_tracking_number 物流单号
 * @request int $plantform_return_state_id 申请状态平台(ENUM):3180-处理中;3181-为待管理员处理卖家同意或者收货后;3182-为已完成
 * @request int $return_state_id 卖家处理状态(ENUM): 3190-新发起等待卖家审核;3191-卖家同意; 3192-卖家不同意;3193-卖家审核通过如果有退货则收到退货
 * @request int $return_flag 退货类型(BOOL): 1-不用退货;2-需要退货
 * @request int $return_type 申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
 * @request int $return_order_lock 订单锁定类型(BOOL):1-不用锁定;2-需要锁定
 * @request int $return_item_state_id 物流状态(LIST):2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
 * @request string $return_store_time 商家处理时间
 * @request string $return_store_message 商家备注
 * @request float $return_commision_fee 退还佣金
 * @request string $return_finish_time 退款完成时间
 * @request string $return_platform_message 平台留言
 */
class Api_Order_ReturnCtl extends Api_Controller
{
    /* @var $orderReturnModel Order_ReturnModel */
    public $orderReturnModel = null;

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

        //$this->orderReturnModel = new Order_ReturnModel();
        $this->orderReturnModel = Order_ReturnModel::getInstance();

        $this->model = $this->orderReturnModel;

    }

    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $return_state_id = i('return_state_id', 0);
        $return_id = s('return_id');
        $order_id = s('order_id');
        $return_refund_amount = i('return_refund_amount');
        $sort = array('return_add_time'=>'DESC');
        $data = array();

        $column_row = array();

        if ($order_id) {
            $column_row['order_id:like'] = '%'.$order_id.'%';
        }

        if ($return_id) {
            $column_row['return_id:like'] = '%'.$return_id.'%'; ;
        }

        if ($return_state_id) {
            $column_row['return_state_id'] = $return_state_id;
        }

        if($return_refund_amount){
            $column_row['return_refund_amount'] = $return_refund_amount;  
        }

        if( $buyer_user_name = s('buyer_user_name') ){


            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);

            $column_row['buyer_user_id'] = array_column($user,'user_id');
        }

       
        if( $store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');
             
        }
        
        

        if($start_datetime = s('start_datetime')){
            $column_row['return_add_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['return_add_time:<='] = $end_datetime;
        }


        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $column_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        }
        
        $return_act = s("return_act");
        if($return_act == "1"){
            //退单总数
        }
        if($return_act == "2"){
           // 已经完成
            $column_row['return_state_id'] = StateCode::RETURN_PROCESS_FINISH;
        }
        if($return_act == "3"){
          //待审核
          $column_row['return_state_id'] = array(StateCode::RETURN_PROCESS_CHECK);
        }
        if($return_act == "4"){
          // 未完成
          $column_row['return_state_id'] = array(
            StateCode::RETURN_PROCESS_RECEIVED,
            StateCode::RETURN_PROCESS_REFUND,
            StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
          );

        }
        
        $data = $this->orderReturnModel->getLists($column_row, $sort, $page, $rows);


     
        $this->render('default', $data);
    }

    /**
     * 读取退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function get()
    {
        
        $return_id = s('return_id'); //退货记录ID ","分割



        $row = $this->orderReturnModel->getReturnDetail($return_id);

        if($return_id)
        {
            $order_return=Order_ReturnModel::getInstance()->getOne($return_id);
            if($order_return['return_parent_id'])
            {
                $return_id_s=$order_return['return_parent_id'];
                $rows = $this->orderReturnModel->getReturnDetail($return_id_s);
            }
        }
        if($rows)
        {
            $row['items']=$rows['items'];
        }

        //权限判断
        $store_id = Zero_Perm::getStoreId();
    
        if (!Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            //$row = array();
        }


        $this->render('default', $row);
    }


    /**
     * 退单统计接口
     */
    public function getReturnNumTimeline()
    {
        $days = i('days', 7);

        $data = $this->orderReturnModel->getReturnNumTimeline($days, false);

        $this->render('default', $data);
    }

    /**
     * 添加退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function add()
    {
        $data['return_id']              = s('return_id')                  ; // 退单号
        $data['return_number']          = s('return_number')              ; // 退货编号
        $data['service_type_id']        = i('service_type_id')            ; // 服务类型
        $data['order_id']               = s('order_id')                   ; // 订单编号
        $data['order_number']           = s('order_number')               ; // 订单编号
        $data['order_amount']           = f('order_amount')               ; // 订单总额
        $data['order_item_ids']         = s('order_item_ids')             ; // 退货商品编号(DOT):0为退款
        $data['item_type_id']           = i('item_type_id')               ; // 1默认2团购商品3限时折扣商品4组合套装5赠品
        $data['order_item_name']        = s('order_item_name')            ; // 退款商品名称
        $data['order_item_num']         = i('order_item_num')             ; // 退货数量
        $data['order_item_image']       = s('order_item_image')           ; // 商品图片
        $data['return_item_image']      = s('return_item_image')          ; // 退货凭证
        $data['return_refund_amount']   = f('return_refund_amount')       ; // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['seller_store_id']         = i('seller_store_id')             ; // 卖家ID
        $data['seller_user_account']    = s('seller_user_account')        ; // 卖家账号
        $data['buyer_store_id']          = i('buyer_store_id')              ; // 买家ID
        $data['buyer_user_account']     = s('buyer_user_account')         ; // 买家会员名
        $data['return_add_time']        = s('return_add_time')            ; // 添加时间
        $data['return_reason_id']       = i('return_reason_id')           ; // 退款理由id
        $data['return_reason']          = s('return_reason')              ; // 退款理由
        $data['return_buyer_message']   = s('return_buyer_message')       ; // 买家退货备注
        $data['return_addr_contacter']  = s('return_addr_contacter')      ; // 收货人
        $data['return_tel']             = s('return_tel')                 ; // 联系电话
        $data['return_addr']            = s('return_addr')                ; // 收货地址详情
        $data['return_post_code']       = i('return_post_code')           ; // 邮编
        $data['express_id']             = i('express_id')                 ; // 物流公司编号
        $data['return_tracking_number'] = s('return_tracking_number')     ; // 物流单号
        $data['plantform_return_state_id'] = i('plantform_return_state_id')  ; // 申请状态平台(ENUM):3180-处理中;3181-为待管理员处理卖家同意或者收货后;3182-为已完成
        $data['return_state_id']        = i('return_state_id')            ; // 卖家处理状态(ENUM): 3190-新发起等待卖家审核;3191-卖家同意; 3192-卖家不同意;3193-卖家审核通过如果有退货则收到退货
        $data['return_flag']            = i('return_flag')                ; // 退货类型(BOOL): 1-不用退货;2-需要退货
        $data['return_type']            = i('return_type')                ; // 申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
        $data['return_order_lock']      = i('return_order_lock')          ; // 订单锁定类型(BOOL):1-不用锁定;2-需要锁定
        $data['return_item_state_id']   = i('return_item_state_id')       ; // 物流状态(LIST):2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
        $data['return_store_time']      = s('return_store_time')          ; // 商家处理时间
        $data['return_store_message']   = s('return_store_message')       ; // 商家备注
        $data['return_commision_fee']   = f('return_commision_fee')       ; // 退还佣金
        $data['return_finish_time']     = s('return_finish_time')         ; // 退款完成时间
        $data['return_platform_message'] = s('return_platform_message')    ; // 平台留言

        unset($data['return_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $return_id = $this->orderReturnModel->add($data, true);

        if ($return_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['return_id'] = $return_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function remove()
    {
        $return_id_str = s('return_id'); //退货记录ID ","分割
        $return_id_row = explode(',', $return_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->orderReturnModel->get($return_id_row), 'store_id'))
        {
            $flag = $this->orderReturnModel->remove($return_id_row);

            if ($flag !== false)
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

        $data['return_id'] = $return_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function edit()
    {
        $data['return_id']              = s('return_id')                  ; // 退单号
        $data['return_number']          = s('return_number')              ; // 退货编号
        $data['service_type_id']        = i('service_type_id')            ; // 服务类型
        $data['order_id']               = s('order_id')                   ; // 订单编号
        $data['order_number']           = s('order_number')               ; // 订单编号
        $data['order_amount']           = f('order_amount')               ; // 订单总额
        $data['order_item_ids']         = s('order_item_ids')             ; // 退货商品编号(DOT):0为退款
        $data['item_type_id']           = i('item_type_id')               ; // 1默认2团购商品3限时折扣商品4组合套装5赠品
        $data['order_item_name']        = s('order_item_name')            ; // 退款商品名称
        $data['order_item_num']         = i('order_item_num')             ; // 退货数量
        $data['order_item_image']       = s('order_item_image')           ; // 商品图片
        $data['return_item_image']      = s('return_item_image')          ; // 退货凭证
        $data['return_refund_amount']   = f('return_refund_amount')       ; // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['seller_store_id']         = i('seller_store_id')             ; // 卖家ID
        $data['seller_user_account']    = s('seller_user_account')        ; // 卖家账号
        $data['buyer_store_id']          = i('buyer_store_id')              ; // 买家ID
        $data['buyer_user_account']     = s('buyer_user_account')         ; // 买家会员名
        $data['return_add_time']        = s('return_add_time')            ; // 添加时间
        $data['return_reason_id']       = i('return_reason_id')           ; // 退款理由id
        $data['return_reason']          = s('return_reason')              ; // 退款理由
        $data['return_buyer_message']   = s('return_buyer_message')       ; // 买家退货备注
        $data['return_addr_contacter']  = s('return_addr_contacter')      ; // 收货人
        $data['return_tel']             = s('return_tel')                 ; // 联系电话
        $data['return_addr']            = s('return_addr')                ; // 收货地址详情
        $data['return_post_code']       = i('return_post_code')           ; // 邮编
        $data['express_id']             = i('express_id')                 ; // 物流公司编号
        $data['return_tracking_number'] = s('return_tracking_number')     ; // 物流单号
        $data['plantform_return_state_id'] = i('plantform_return_state_id')  ; // 申请状态平台(ENUM):3180-处理中;3181-为待管理员处理卖家同意或者收货后;3182-为已完成
        $data['return_state_id']        = i('return_state_id')            ; // 卖家处理状态(ENUM): 3190-新发起等待卖家审核;3191-卖家同意; 3192-卖家不同意;3193-卖家审核通过如果有退货则收到退货
        $data['return_flag']            = i('return_flag')                ; // 退货类型(BOOL): 1-不用退货;2-需要退货
        $data['return_type']            = i('return_type')                ; // 申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
        $data['return_order_lock']      = i('return_order_lock')          ; // 订单锁定类型(BOOL):1-不用锁定;2-需要锁定
        $data['return_item_state_id']   = i('return_item_state_id')       ; // 物流状态(LIST):2030-待发货;2040-已发货/待收货确认;2060-已完成/已签收;2070-已取消/已作废;
        $data['return_store_time']      = s('return_store_time')          ; // 商家处理时间
        $data['return_store_message']   = s('return_store_message')       ; // 商家备注
        $data['return_commision_fee']   = f('return_commision_fee')       ; // 退还佣金
        $data['return_finish_time']     = s('return_finish_time')         ; // 退款完成时间
        $data['return_platform_message'] = s('return_platform_message')    ; // 平台留言


        $return_id = $data['return_id'];
        $data_rs = $data;
        unset($data['return_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->orderReturnModel->get($return_id), 'store_id'))
        {
            $flag = $this->orderReturnModel->edit($return_id, $data);

            if ($flag !== false)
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

        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 修改退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function editRefund()
    {

        $data['return_refund_amount']   = f('return_refund_amount')       ; // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
        $data['return_id']              = s('return_id')                  ; // 店铺id


        $return_id = $data['return_id'];
        $data_rs = $data;
        unset($data['return_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows=$this->orderReturnModel->get($return_id);
        if (Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $data_rs['diff_refund'] = $data['return_refund_amount'] - current($rows)['return_refund_amount'];
            $flag = $this->orderReturnModel->edit($return_id, $data);

            if ($flag !== false)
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

        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 退货单审核
     */
    public function review()
    {
        $return_id = s('return_id');
        $return_row = array();
        $return_row['return_flag']          = i('return_flag', 0);
        $return_row['return_store_message'] = s('return_store_message');
        $return_row['return_edit_time']     = date('Y-m-d H:i:s',time());

        
        // 可以参数结算的标记 待定 
        $return_row['can_settlemented'] = StateCode::CAN_SETTLEMENTED ;

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row = $this->orderReturnModel->getOne($return_id);
        
        // 查询一下订单是否可以审核通过
        // 如果对应的订单已经结算不能申请退
        $where = [] ;
        $where["order_id"] = $row['order_id'];
        $orderinfo = Order_InfoModel::getInstance()->findOne($where);
        $order_is_settlemented = $orderinfo["order_is_settlemented"];
        if($order_is_settlemented == 0){

        }else{
            $data = [] ;
            $msg = "订单已经结算，审核不通过";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
            return true ;
        }

        
        
       
        if(Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            $this->orderReturnModel->sql->startTransactionDb();

            $flag = $this->orderReturnModel->edit($return_id, $return_row);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }

            //网易的订单，推送给网易，接口响应成功再继续往下处理
            if($row['order_source_flag'] == 2){
               $ret_data =  WY_ReturnModel::getInstance()->addRefund($row);

               //接口层面
               if($ret_data['flag'] == 0){
                   if($ret_data['type'] == 1)
                   {
                       throw new Zero_Exception_Db('审核失败,网易推送取消订单未通过!'.$ret_data['msg']);
                   }
                   else if($ret_data['type'] == 2)
                   {
                       throw new Zero_Exception_Db('审核失败,网易推送售后单未通过!'.$ret_data['msg']);
                   }

               }else{

                   //取消订单
                   if($ret_data['type'] == 1)
                   {
                       //取消状态 0-取消失败,1-取消成功, 2-取消待确认
                       if($ret_data['data']['cancelStatus'] == 0){
                           //目前好像走不到这一步了，后面看怎么处理
                           $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>9]);
                       }else if($ret_data['data']['cancelStatus'] == 1){
                          $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>4]);
                       }else if($ret_data['data']['cancelStatus'] == 2){
                          //取消待处理
                          $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>8]);
                       }

                   }
                   else if($ret_data['type'] == 2){ //售后
                       $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>1]);
                   }



                   if (false === check_rs($flag, $rs_row))
                   {
                       throw new Zero_Exception_Db(__('修改订单信息失败!'));
                   }

               }
            }

            //本来的退货单
            if($row['order_source_flag'] == 4){
                $ret_data =  BenLai_ReturnModel::getInstance()->addRefund($row);

                //接口层面
                if($ret_data['code'] != 0){
                    if($ret_data['type'] == 1)
                    {
                        throw new Zero_Exception_Db('审核失败,本来推送取消订单未通过!'.$ret_data['msg']);
                    }
                    else if($ret_data['type'] == 2)
                    {
                        throw new Zero_Exception_Db('审核失败,本来推送售后单未通过!'.$ret_data['msg']);
                    }

                }else{

                    //取消订单
                    if($ret_data['type'] == 1)
                    {
                        //取消成功
                        $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>4]);
                    }
                    else if($ret_data['type'] == 2){ //售后
                        $flag = $this->orderReturnModel->edit($return_id, ['outer_state_id'=>1]);
                    }

                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('修改订单信息失败!'));
                    }

                }
            }


            //订单审核
            $flag = $this->orderReturnModel->review($return_id, $row, StateCode::RETURN_PROCESS_CHECK);

        
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
            $flag = $this->orderReturnModel->synReviewReturn($return_id);


            //如果已全部退款 订单状态变成取消
            $where = [
                'order_id' => $row['order_id'],
                'return_state_id' => [3100,3105,3110,3115,3120,3125]
            ];
            $returnIds = Order_ReturnModel::getInstance()->findKey($where);
            if($returnIds)
            {
                $orderItemLists = Order_ItemModel::getInstance()->find(['order_id'=>$row['order_id']]);
                $returnItemLists = Order_ReturnItemModel::getInstance()->find(['return_id' => $returnIds]);
                $orderItemQuantitys = array_sum(array_column($orderItemLists,'order_item_quantity'));
                $returnItemQuantitys = array_sum(array_column($returnItemLists,'return_item_num'));
                if( $returnItemQuantitys >= $orderItemQuantitys )
                {
                    $firel_row = array();
                    $firel_row["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
                    $flag = Order_BaseModel::getInstance()->edit($row['order_id'], $firel_row );
                    check_rs($flag, $rs_row);
                    $firel_row = array();
                    $firel_row["order_state_id"] = StateCode::ORDER_STATE_FINISH ;
                    $firel_row["order_return_state_id"] = 2 ;
                    // 可以参数结算的标记 待定  
                    $firel_row["order_deal_time"] = time() ;
                    $firel_row["can_settlemented"] = StateCode::CAN_SETTLEMENTED ;
                    $firel_row["order_finished_time"] = date("Y-m-d H:i:s") ;
                    $flag = Order_InfoModel::getInstance()->edit($row['order_id'],$firel_row);
                    check_rs($flag, $rs_row);

                }
            }


            
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步修改订单信息失败!'));
            }

            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb())
            {
                //如果是内部商品的订单
                if($row['order_source_flag'] == 1){
                    //申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
                    if($row['return_type'] == 1)
                    {
                        $this->refund(); //如果不需要退货就直接退款，结束流程
                    }
                }


                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderReturnModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }


        }
        else
        {
            $msg = __('无操作权限!');
            $status = 250;
        }

       


        $this->render('default', array(), $msg, $status);
    }


    /**
     * 确认收货
     */
    public function receive()
    {
        $return_id = s('return_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row = $this->orderReturnModel->getOne($return_id);
        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            $rs_row = array();
            $this->orderReturnModel->sql->startTransactionDb();

            //订单审核
            $flag = $this->orderReturnModel->review($return_id, $row, StateCode::RETURN_PROCESS_RECEIVED);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('订单审核失败!'));
            }
           
            $flag = $this->orderReturnModel->synReceiveReturn($return_id);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步订单审核失败!'));
            }

            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderReturnModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('无操作权限!');
            $status = 250;
        }


        $this->render('default', array(), $msg, $status);
    }


    /**
     * 确认收款
     */
    public function refund()
    {
        $return_id = s('return_id');
        $return_row = array();



        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row = $this->orderReturnModel->getOne($return_id);

        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            if($row['return_type'] == 2 && $row['return_state_id'] == StateCode::RETURN_PROCESS_RECEIVED)//申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
            {
                $this->receive(); //如果是退货，点确认收款则自动退货
            }

            $rs_row = array();
            $this->orderReturnModel->sql->startTransactionDb();

            //订单审核
            $flag = $this->orderReturnModel->review($return_id, $row, StateCode::RETURN_PROCESS_REFUND);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('确认收款失败!'));
            }

            $flag = $this->orderReturnModel->synRefundReturn($return_id);


            $fieldrow = [] ;
            $fieldrow["return_state_id"]    = StateCode::RETURN_PROCESS_FINISH ;
            $fieldrow['return_finish_time'] = date('Y-m-d H:i:s',time());
            $fieldrow['return_store_time']  = date('Y-m-d H:i:s',time());

            $flag = $this->orderReturnModel->edit($return_id,$fieldrow);//增加自动确认收款
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步确认收款失败!'));
            }
            

            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderReturnModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('无操作权限!');
            $status = 250;
        }


        $this->render('default', array(), $msg, $status);
    }

    /**
     * 卖家拒绝退款
     */
    public function refused()
    {
        $return_id = s('return_id');


        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $row = $this->orderReturnModel->getOne($return_id);

        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            $data_column['return_store_message'] = s('return_store_message', '卖家拒绝退款/退货');
            $data_column['return_state_id'] = StateCode::RETURN_PROCESS_REFUSED;
            $rs_row = array();
            $this->orderReturnModel->sql->startTransactionDb();

            //订单审核
            $flag = $this->orderReturnModel->edit($return_id, $data_column);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('拒绝退款失败!'));
            }

            $flag = $this->orderReturnModel->synRefuseReturn( $return_id );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步拒绝退款信息失败!'));
            }
            //拒绝退款，金退款金额变为0,方便用户再次申请退款
            $return_item= Order_ReturnItemModel::getInstance()->findOne(['return_id'=>$return_id]);
            if($return_item)
            {
              Order_ReturnItemModel::getInstance()->edit($return_item['order_return_item_id'],['return_item_subtotal'=>0]);
            }
            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderReturnModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('无操作权限!');
            $status = 250;
        }


        $this->render('default', array(), $msg, $status);
    }
    

}
