<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-18, Javi
 * @request string $return_id 退单号
 * @request int $service_type_id 服务类型
 * @request string $order_id 订单编号
 * @request float $return_refund_amount 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
 * @request int $store_id 店铺id
 * @request int $seller_user_id 卖家ID
 * @request int $buyer_user_id 买家ID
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
 * @request int $return_state_id 卖家处理状态(ENUM): 3100-【客户】提交退单;3105-退单审核;3110-收货确认;3115-退款确认;3120-客户】收款确认;3125-完成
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
class User_ReturnCtl extends UserCenterController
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
        Zero_Perm::checkLogin(true);
        //$this->orderReturnModel = new Order_ReturnModel();
        $this->orderReturnModel = Order_ReturnModel::getInstance();

        $this->model = $this->orderReturnModel;
    }

    /**
     * 退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $return_id = s('return_id', 0);

        $return_id = s('return_id');

        $sort = array('return_add_time'=>'DESC');

        $column_row = array();

        $column_row['buyer_user_id'] = $user_id;
        if ($return_id) {
            $column_row['return_id'] = $return_id;
        }

        if(s("typ") == "json")
        {
            if(s('order_typ') == "vir")
            {
                $column_row['service_type_id'] = 4;
            }
            else
            {
                $column_row['service_type_id'] = 2;
            }
        }

        $Order_BaseModel = new Order_BaseModel();
        // $order_base_row = $Order_BaseModel->find(array('is_micro_order'=>1));
        // $order_ids = array_column($order_base_row, 'order_id');
        // $column_row['order_id'] = $order_ids;
        
        $is_mp = i('is_mp');
        if($is_mp==1){
            //小店退款列表

            $order_base_row = $Order_BaseModel->find(array('is_micro_order'=>2));
            $order_ids = array_column($order_base_row, 'order_id');
            $column_row['order_id'] = $order_ids;
        }

        $data = $this->orderReturnModel->getLists($column_row, $sort, $page, $rows);


        $this->render('default', $data);

    }

    /**
     * 读取退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function get()
    {
        $return_id_row = id('return_id'); //退单号

        $rows = $this->orderReturnModel->getReturnDetail($return_id_row);
        $express = Base_ExpressModel::getInstance()->getOne($rows['express_id']);
        $store = Store_CompanyModel::getInstance()->getOne($rows['store_id']);
        $store_base = Store_BaseModel::getInstance()->getOne($rows['store_id']);
        $store_info = Store_InfoModel::getInstance()->getOne($rows['store_id']);
        $order_info = Order_InfoModel::getInstance()->getOne($rows['order_id']);
        $rows['express_name'] = $express['express_name'];
        $rows['store'] = $store;
        $rows['store_base'] = $store_base;
        $rows['store_info'] = $store_info;
        $rows['order_info'] = $order_info;
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'buyer_user_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 订单item详情,用于退款申请
     *
     */
    public function getDetailByReturnId(){

        $return_id = s('return_id', '');
        $user_id = Zero_Perm::getUserId();
        $data = array();


        if (Zero_Perm::checkDataRights($user_id, $rows=$this->orderReturnModel->getReturnDetail($return_id), 'buyer_user_id'))
        {
            $msg = __('操作成功');
            $status = 200;

        }
        else
        {
            $data = array();
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }




    /**
     * 订单item详情,列出订单的item，及退款详情
     *
     */
    public function returnItem(){

        $order_id = s('order_id', '');
        $order_item_id = i('order_item_id', 0);
        $user_id = Zero_Perm::getUserId();

        $data = array();

        $Order_InfoModel = Order_InfoModel::getInstance();
        $row = $Order_InfoModel->getOne($order_id);

        if (Zero_Perm::checkDataRights($user_id, $row, 'buyer_user_id'))
        {
            $data = Order_BaseModel::getInstance()->returnItem($order_item_id, $row);

             if($data['order']['kind_id']==1202)
            {
               $data['order']['is_virtual'] =true;
            }

            $Order_ReturnReasonModel = Order_ReturnReasonModel::getInstance();
            $data['reason_list'] = $Order_ReturnReasonModel->find(array());

            $msg = __('操作成功');
            $status = 200;

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 订单item详情,列出订单的item
     *
     */
    public function orderReturn(){

        $data = $this->returnItem();

        $this->render('default', $data);
    }

    /**
     * 取消退货
     *
     */
    public function cancel(){

        $return_id = s('return_id', '');
        $user_id = Zero_Perm::getUserId();

        $data = array();

        $row = $this->orderReturnModel->getOne($return_id);

        if (Zero_Perm::checkDataRights($user_id, $row, 'buyer_user_id'))
        {
            $rs_row = array();
            $this->orderReturnModel->sql->startTransactionDb();

            $flag = $this->orderReturnModel->edit($return_id, array('return_state_id'=>StateCode::RETURN_PROCESS_CANCEL));
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('取消退单失败!'));
            }

            $flag = $this->orderReturnModel->synCancelReturn( $return_id );
            
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步取消退单失败!'));
            }

            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb()) {
                $data = array('return_id' => $return_id);
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->orderReturnModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    public function getExepress()
    {
        $data = Base_ExpressModel::getInstance()->getLists([],['express_id'=>'asc'],1,12);
        $this->render('default', $data, '', 200);
    }

    /**
     * 确认收款
     *
     */
    public function confirmRefund(){

        $return_id = s('return_id', '');
        $user_id = Zero_Perm::getUserId();

        $data = array();

        $row = $this->orderReturnModel->getOne($return_id);

        if (Zero_Perm::checkDataRights($user_id, $row, 'buyer_user_id'))
        {
            $flag = $this->orderReturnModel->edit($return_id, array('return_state_id'=>StateCode::RETURN_PROCESS_FINISH));
            if ($flag) {
                $data = array('return_id' => $return_id);
                $msg = __('操作成功');
                $status = 200;
            } else {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 添加退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function addItem()
    {
        $user_id = Zero_Perm::getUserId();
        $order_id = s('order_id');
        $Order_BaseModel = Order_BaseModel::getInstance();
        $row = $Order_BaseModel->getOne($order_id);

        $where = [] ;
        $where["order_id"] = $order_id;
        $orderinfo = Order_InfoModel::getInstance()->findOne($where);
        $order_is_settlemented = $orderinfo["order_is_settlemented"];
        if($order_is_settlemented == 0){

        }else{
            $data = [] ;
            $msg = "订单已经结算，提交失败";
            $status = 250 ;
            $this->render('default', $data, $msg, $status);
            return true ;
        }

        $data = array();

        //todo  检测该订单使用的优惠券等情况
        if (Zero_Perm::checkDataRights($user_id, $row, 'buyer_user_id')) {
            $return_reason_id = i('return_reason_id');
            $return_reason_row = Order_ReturnReasonModel::getInstance()->getOne($return_reason_id);

            if (empty($return_reason_row)) {
                $data = [];
                $msg = "请选择退款原因";
                $status = 250;
                $this->render('default', $data, $msg, $status);
                return true;
            }

            $return_reason_name = $return_reason_row["return_reason_name"];


            $data = array();
            $data['return']['return_id'] = s('return_id');           // 退单号
            $data['return']['order_id'] = $order_id;                // 订单编号
            $data['return']['buyer_user_id'] = $user_id;
            $data['return']['return_reason_id'] = $return_reason_id;
            $data['return']['return_reason'] = $return_reason_name;
            $data['return']['return_buyer_message'] = s('return_buyer_message');
            $data['return']['store_id']   = $row['store_id'];
            $data['return']['channel_id'] = $row['channel_id'];

            if ($row['order_state_id'] <= StateCode::ORDER_STATE_WAIT_SHIPPING) {
                $data['return']['return_flag'] = StateCode::ORDER_NOT_NEED_RETURN_GOODS; // 不用退货 退货类型(BOOL): 0-不用退货;1-需要退货
                $data['return']['return_type'] = 1; // 申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
            } else {
                $data['return']['return_flag'] = StateCode::ORDER_NEED_RETURN_GOODS; // 需要退货 退货类型(BOOL): 0-不用退货;1-需要退货
                $data['return']['return_type'] = 2; // 申请类型(ENUM): 1-退款申请; 2-退货申请; 3-虚拟退款
            }

            if ($row['order_source_flag'] != 1){
                $data['return']['outer_state_id'] = 0;
            }

            $item['channel_id']                         = $row['channel_id'];                       // 退货商品编号(DOT):0为退款
            $item['order_item_id']                      = s('order_item_id');                       // 退货商品编号(DOT):0为退款
            $item['order_id']                           = $order_id;                                // 订单编号
            $item['return_item_num']                    = i('return_item_num');                // 退货商品编号(DOT):0为退款
            $item['return_item_subtotal']               = f('return_refund_amount');           // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
            $item['return_reason_id']                   = $return_reason_id;               // 退款理由id
            $item['return_reason']                      = $return_reason_name;               // 退款理由id
            $item['return_item_note']                   = s('return_buyer_message');                // 买家退货备注
            $item['return_item_image']                  = array_filter(r('refund_pic', r("upload_img")));

            $data['items'][] = $item;

            unset($data['return_id']);

            //判断是否已经提交过退款、退货申请
            $condition_row = array();
            $condition_row['order_id']      = $order_id;
            $condition_row['order_item_id'] = $item['order_item_id'];
            $Order_ReturnItemModel = Order_ReturnItemModel::getInstance();
            $order_return_item_row = $Order_ReturnItemModel->findOne($condition_row);
            if($order_return_item_row)
            {
                $msg    = __('退款处理中，请勿重复提交');
                $status = 250;
                $flag   = false;
            }
            else
            {
                //权限判断
                $this->orderReturnModel->sql->startTransactionDb();

                $return_id = $this->orderReturnModel->addReturnByItem($data, true);

                if ($return_id && $this->orderReturnModel->sql->commitDb())
                {
                    {
                        // 退货单提交成功，对商家进行提醒
                        $message_id = 'return-reminder';
                        $args = array(
                            'order_id' => $return_id,
                        );
                        Message_TemplateModel::getInstance()->sendNoticeMsg(0, $row['store_id'], $message_id, $args);
                    }
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $this->orderReturnModel->sql->rollBackDb();

                    $msg = __('操作失败1'.$return_id);
                    $status = 250;
                }
            }

            $data[] = $flag;
        }
        else
        {
            $msg = __('操作失败2');
            $status = 250;
        }

        $data['order_item_id'] =   $item['order_item_id'];

        $this->render('default', $data, $msg, $status);
    }

    public function edit2()
    {
        $return_id                      = s('return_id');
        $data['return_reason_id']       = $data2['return_reason_id']         = i('return_reason_id');
        $data['return_buyer_message']   = $data2['return_item_note']                  = s('return_buyer_message');
        $data2['return_item_image']     =  array_filter(r('refund_pic', r("upload_img")));

        $data['return_state_id'] = StateCode::RETURN_PROCESS_CHECK;
        $return_item_subtotal    = f('return_refund_amount');           // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
        $user_id = Zero_Perm::getUserId();
        $data_rs = $data;
        if (true  || Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderReturnModel->get($return_id), 'buyer_user_id'))
        {
            if($return_item_subtotal)
            {
                $order_id = s('order_id');
                // $item['items']                      = s('order_item_id');                       // 退货商品编号(DOT):0为退款
                $order_item_id= s('order_item_id');
                $Order_BaseModel = Order_BaseModel::getInstance();
                $Order_InfoModel       = Order_InfoModel::getInstance();
                $Order_ItemModel       = Order_ItemModel::getInstance();
                $Order_BaseModel       = Order_BaseModel::getInstance();
                $Order_ReturnItemModel = Order_ReturnItemModel::getInstance();
                $consume_trade_model=Consume_TradeModel::getInstance();
                $order_item_row = $Order_ItemModel->get($order_item_id);

                $order_base_row = $Order_BaseModel->get(array_column($order_item_row, 'order_id'));

                $order_info_row = $Order_InfoModel->getOne( $order_id );
                $where = array();
                $where["order_id"] = $order_id ;
               
                $orderDataInfo = Order_DataModel::getInstance() ->findOne($where);

                $order_item_amount = $orderDataInfo["order_item_amount"] ; // 交易金额
                $order_commission_fee = $orderDataInfo["order_commission_fee"] ; // 平台佣金
                $subsite_order_commission_fee = $orderDataInfo["subsite_order_commission_fee"] ; // 分站佣金
                $store_amount = $order_item_amount - $order_commission_fee -  $subsite_order_commission_fee ; // 商家货款
                if( $order_info_row['cart_type_id'] == 2 ){
                if ($return_item_subtotal > $order_item_row[$order_item_id]['order_item_points_fee'] || $return_item_subtotal < 0)
                {
                    throw new Zero_Exception_Db(__('退货单金额错误!'.'不能超过积分总额:'.$order_item_row[$order_item_id]['order_item_points_fee']));
                }

                } else {
                if ($return_item_subtotal > $order_item_row[$order_item_id]['order_item_payment_amount'] || $return_item_subtotal < 0)
                {
                    throw new Zero_Exception_Db(__('退货单金额错误!'.'不能超过支付金额:'.$order_item_row[$order_item_id]['order_item_payment_amount']));
                }
                    if($order_base_row[$order_id]['order_state_id']>= StateCode::ORDER_PROCESS_RECEIVED )
                    {
                        if ($return_item_subtotal > $order_item_row[$order_item_id]['item_unit_price'] || $return_item_subtotal < 0)
                        {
                            throw new Zero_Exception_Db(__('退货单金额错误!'.'不能超过商品金额:'.$order_item_row[$order_item_id]['item_unit_price']));
                        }
                    }
                }
                $data['return_refund_amount']=$return_item_subtotal;
                $this->orderReturnModel->edit($return_id, $data);
                $flag = Order_ReturnItemModel::getInstance()->editCond(['return_id'=>$return_id], $data2);
            }else{

                 $this->orderReturnModel->edit($return_id, $data);
                 $flag = Order_ReturnItemModel::getInstance()->editCond(['return_id'=>$return_id], $data2);
             }   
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

    public function editExepress()
    {
        $return_id                      = s('return_id');
        $data['return_tel']             = i('return_tel');
        $data['express_id']             = i('express_id');
        $data['return_tracking_number'] = s('return_tracking_number');
        $data['return_edit_time'] = date("Y-m-d H:i:s");
        $user_id = Zero_Perm::getUserId();
        $data_rs = $data;

        if (true  || Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderReturnModel->get($return_id), 'buyer_user_id'))
        {
            $express_row = Base_ExpressModel::getInstance()->findOne($data['express_id']);

            $data['express_code'] = $express_row['express_code'];
            $data['express_name'] = $express_row['express_name'];
            $data['return_logistics_status'] = 3;

            $flag = $this->orderReturnModel->edit($return_id, $data);
            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;

                $row = current($rows);
                //网易严选的退款单
                if($row['order_source_flag'] == 2){
                    WY_ReturnModel::getInstance()->expressOffer($return_id,$express_row['express_code'],$express_row['express_name']);
                }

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
     * 修改退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。
     *
     * @access public
     */
    public function edit()
    {
        $data['return_id']              = s('return_id')                  ; // 退单号
        $data['service_type_id']        = i('service_type_id')            ; // 服务类型
        $data['order_id']               = s('order_id')                   ; // 订单编号
        $data['return_refund_amount']   = f('return_refund_amount')       ; // 退款金额 = goods_payment_amount/goods_quantity, 因为涉及到折扣等等  或者 为订单中  order_payment_amount
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['seller_user_id']         = i('seller_user_id')             ; // 卖家ID
        $data['buyer_user_id']          = i('buyer_user_id')              ; // 买家ID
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
        $data['return_state_id']        = i('return_state_id')            ; // 卖家处理状态(ENUM): 3100-【客户】提交退单;3105-退单审核;3110-收货确认;3115-退款确认;3120-客户】收款确认;3125-完成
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
        $user_id = Zero_Perm::getUserId();

        if (false  || Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderReturnModel->get($return_id), 'buyer_user_id'))
        {
            $flag = $this->orderReturnModel->editCond($return_id, $data);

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
    
}
