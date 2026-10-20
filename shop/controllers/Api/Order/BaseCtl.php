<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单详细信息-检索不分也行，cache控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-10, Javi
 * @request string $order_id 订单Id
 * @request string $order_number 订单编号，商城内部使用
 * @request int $order_state_id 订单状态:2010-待付款;2020-待配货;2030-待发货;2040-已发货;2050-已签收;2060-已完成;2070-已取消;
 * @request float $order_payment_amount 应付金额/应支付金额=order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
 * @request string $order_time 订单生成时间
 * @request int $store_id 卖家店铺id
 * @request string $store_name 卖家店铺名称
 * @request int $buyer_user_id 买家id
 * @request string $buyer_user_name 买家姓名
 */
class Api_Order_BaseCtl extends Api_Controller
{
    /* @var $orderBaseModel Order_BaseModel */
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

        //$this->orderBaseModel = new Order_BaseModel();
        $this->orderBaseModel = Order_BaseModel::getInstance();

        $this->model = $this->orderBaseModel;
    }

    /**
     * showdoc
     * @catalog 接口文档/订单
     * @title 订单管理/订单列表
     * @description 获取订单分页列表
     * @method get
     * @url https://www.xunyoutest.com/index.php
     * @param ctl 必选 string 控制器名称(User_Activity)
     * @param met 必选 string 方法名称(doLottery)
     * @param typ 必选 string 请求类型(json)
     * @return {"cmd_id":-100,"status":200,"code":0,"msg":"success","data":{"items":[{"order_id":"DD-20180730-0007","order_title":"百富帝(byford)凉席竹席 双面折叠双人竹藤席子碳化清凉竹席1.5米 简约双面席A(不含枕套) ","store_id":1001,"buyer_user_id":10013,"kind_id":1201,"order_lock_status":0,"order_is_settlemented":0,"order_settlement_time":"2019-07-12 11:33:18","order_buyer_evaluation_status":0,"order_seller_evaluation_status":0,"order_year":2018,"order_month":7,"order_day":30,"order_time":"2018-07-30 20:07:30","order_deal_time":"2019-07-12 11:33:18","order_buyer_hidden":0,"order_shop_hidden":0,"payment_type_id":1,"payment_time":"2018-07-30 20:07:30","order_state_id":2060,"order_finished_time":"2019-07-12 15:08:28","order_is_review":0,"order_finance_review":0,"order_is_paid":3013,"order_is_out":3020,"order_is_shipped":3032,"order_is_received":1,"chain_id":0,"delivery_type_id":10,"order_is_offline":0,"cart_type_id":2,"order_source_id":"","order_eorder_id":"","subsite_id":0,"subsite_is_settlemented":0,"subsite_settlement_time":"","id":"DD-20180730-0007","order_number":"","order_payment_amount":106,"store_name":"百富帝旗舰店","buyer_user_name":"test","order_desc":"","order_delay_time":0,"delivery_time_id":1,"invoice_type_id":1,"order_invoice_title":"积分换购","order_message":"","order_item_amount":106,"order_discount_amount":0,"order_adjust_fee":0,"order_points_fee":100,"order_shipping_fee_amount":0,"order_shipping_fee":0,"voucher_id":0,"voucher_number":"","voucher_price":0,"redpacket_id":0,"redpacket_number":0,"redpacket_price":0,"order_redpacket_price":0,"order_resource_ext1":30,"trade_payment_money":0,"trade_payment_recharge_card":0,"trade_payment_credit":0,"order_refund_status":0,"order_refund_amount":0,"order_return_status":0,"order_return_num":0,"order_return_ids":"","order_commission_fee":0,"order_commission_fee_refund":0,"order_points_add":0,"order_promotion_info":0,"order_cancel_identity":1,"order_cancel_reason":"","order_cancel_time":"","order_bp_add":0,"subsite_order_commission_fee":0,"subsite_order_commission_fee_refund":0,"order_state_name":"已完成\/已签收"}],"total":1,"page":1,"records":1}}
     * @return_param groupid int 用户组id
     * @return_param name string 用户昵称
     * @remark 1. 将中奖纪录写入数据库,2. 将更新奖品剩余数量
     * @number 99
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if ($order_state_id = i('order_state_id'))
        {
               if($order_state_id == 2030){
                     // 待发货的的东西
                    $can_shiping_state = array();
                    $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_PAID; // 已经付款
                    $can_shiping_state[] = StateCode::ORDER_STATE_PICKING; // 待配货
                    $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货
                    $column_row['order_state_id:IN'] = $can_shiping_state;

               }else{
                    $column_row['order_state_id'] = $order_state_id;
               }

                
        }



        if ($order_title = s('order_title'))
        {
            $column_row['order_title:LIKE'] =  '%' . $order_title . '%';
        }

        if ($order_id = s('order_id'))
        {
            $column_row['order_id:LIKE'] = '%'. $order_id.'%';
        }

        if ($channel_id= i('channel_id'))
        {
            if($channel_id > 0){
                $column_row['channel_id'] =  $channel_id;
            }
        }

        if( $buyer_user_name = s('buyer_user_name') ){


            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);

            $column_row['buyer_user_id'] = array_column($user,'user_id');
        }


        if( $store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');

        }


        if ($order_date = s('order_date'))
        {
            $order_time = strtotime($order_date);


            $column_row['order_year']  = date('Y', $order_time); // 订单年份-索引查询;
            $column_row['order_month'] = date('n', $order_time); // 订单月份-索引查询
            $column_row['order_day']   = date('j', $order_time); // 订单日-索引查询

        }

        //是否线下订单
        if (isset($_REQUEST['order_is_offline']))
        {
            $column_row['order_is_offline'] = i('order_is_offline');
        }

        //是否线下订单
        if ($kind_id = i('kind_id'))
        {
            $column_row['kind_id'] = $kind_id;
        }


        if($start_datetime = s('start_datetime')){
            $column_row['order_time:>='] = strtotime($start_datetime);
        }

        if($end_datetime = s('end_datetime')){
            $column_row['order_time:<='] = strtotime($end_datetime);
        }

        //权限判断

        $data = array();

        if ( Zero_Perm::getStoreId()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } elseif( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        } else {

        }


        if($order_state_id == 2030){
            // 退款的订单屏蔽掉
            $where = [] ;
            $where["store_id"] = $store_id ;
            $where["return_state_id:NOTIN"] = [StateCode::RETURN_PROCESS_CANCEL,StateCode::RETURN_PROCESS_REFUSED] ;
            $returnOrderids = Order_ReturnModel::getReturnOrderids( $where) ;
            $column_row['order_id:NOT IN'] =  $returnOrderids;


        }

        
        if($act_order_state_id = s('act_order_state_id') ){
           // 待发货的订单列表信息
            if($act_order_state_id  == "waitshiping"){
               $column_row["order_state_id:IN"] = array(StateCode::ORDER_STATE_WAIT_SHIPPING) ;
            } 
        }

        $static_act =  s('static_act') ;
        if($static_act == "1"){
           $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
        }
        if($static_act == "2"){
            $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
           $column_row['order_is_paid']   = StateCode::ORDER_PAID_STATE_YES;
        }
        if($static_act == "3"){
           $column_row['order_year']   = date('Y'); // 订单日-索引查询
           $column_row['order_month']   = date('m'); // 订单日-索引查询
           $column_row['order_day']   = date('d'); // 订单日-索引查询
           $column_row['order_is_paid']   = StateCode::ORDER_PAID_STATE_NO;
        }

        if($static_act == "4"){
           // 全部的订单
        }

        if($static_act == "5"){
           // 已经完成的
            $column_row['order_state_id']   = StateCode::ORDER_STATE_FINISH;
        }
        if($static_act == "6"){
           // 已经发货的订单数据
            $column_row['order_is_shipped:IN'] = array(StateCode::ORDER_SHIPPED_STATE_PART,StateCode::ORDER_SHIPPED_STATE_YES);
        }
        if($static_act == "7"){
           // 待付款
            $column_row['order_state_id']   = StateCode::ORDER_STATE_WAIT_PAY;
        }
        if($static_act == "8"){
           // 待评价的
            $column_row['order_buyer_evaluation_status']   = StateCode::ORDER_ITEM_EVALUATION_NO;
            $column_row['order_state_id']   = StateCode::ORDER_STATE_FINISH;
        }


        $data = $this->orderBaseModel->getLists($column_row, ['order_time'=>'desc'], $page, $rows);
        foreach($data['items'] as $key =>$val )
        {
            $Activity_GroupbookingHistoryModel = Activity_GroupbookingHistoryModel::getInstance();
            $gph_row = $Activity_GroupbookingHistoryModel->findOne( array('order_id'=> $val['order_id']) );
			$data['items'][$key]['gph']=$gph_row;
			if($gph_row)
			{
				
                $acvitifyinfo  =Store_ActivityBaseModel::getInstance()->findOne(array("activity_id"=>$gph_row['activity_id']));
                $data['items'][$key]['activity']=$acvitifyinfo ;
			}
            
            // 拼团状态
            $gphstatus = "普通订单";
            if($gph_row){
                 $gphstatus = "";
                
                if($gph_row["gb_enable"] == "2"){
                     $gphstatus = "拼团进行中";
                 }


                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "1"){
                    $gphstatus = "拼团进行中";
                }
                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "2"){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "2" && $acvitifyinfo["activity_state"] == "3"){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "2" && !$acvitifyinfo){
                    $gphstatus = "拼团失败";
                }
                if($gph_row["gb_enable"] == "0"){
                    $gphstatus = "拼团失败";
                }



                if($gph_row["gb_enable"] == "1"){
                    $gphstatus = "拼团成功";
                }
            }
            
            $data['items'][$key]['gphstatus']=$gphstatus ;

			//判断改订单是否可以发货(通过退货数量比对，这里不合理)
            $gift_and_bargain_rows = array();
            $if_action = false;
			$order_item = Order_ItemModel::getInstance()->find(array('order_id' => $val['order_id']));

            $order_name = '';
            $order_img = '';
            $i = 0;
			foreach ($order_item as $v)
            {  
               
                
                
                if( $v['activity_id'] ){
//                    $order_item_activity_rows[$v['activity_id']] = array();
//                    $order_item_activity_rows[$v['activity_id']]['activity_id'] = $v['activity_id'];
//                    $order_item_activity_rows[$v['activity_id']]['activity_type_id'] = $v['activity_type_id'];
//                    $order_item_activity_rows[$v['activity_id']]['activity_rule'] = $v['activity_rule'];

                    $activity_rule = json_decode( $v['activity_rule'],true );
                    $rule = $activity_rule['rule'];
                    if( $v['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT ){
                        foreach ($rule as $key1 => $val1 ) {
                            if( in_array($v['item_id'],$val1['item']) ){
                                $gift_and_bargain_rows[] = $v['order_item_id'];
                            }
                        }
                    }
                }
                if( $v['order_item_quantity'] > $v['order_item_return_num'] && !in_array($v['order_item_id'],$gift_and_bargain_rows)){
                    $if_action = true;
                    break;
                }

               
            }
            foreach ($order_item as $v)
            {  
                if($i<3){
                    if($i==0){
                        $order_name .= $v['item_name'];
                        $order_img  .= $v['order_item_image'];
                    }else{
                        $order_name .= ','.$v['item_name'];
                        $order_img  .= ','.$v['order_item_image'];
                    }
                }
                
                
               
                
                $i++;
            }
            $data['items'][$key]['order_title'] = $order_name;
            $data['items'][$key]['order_img'] = $order_img;
            //撤销退款，可以发货
           $order_return= Order_ReturnModel::getInstance()->findOne(array('order_id' => $val['order_id']));
           $order_return_state_id = 0 ;
           if( $order_return)
           {
            if( $order_return['return_state_id']==StateCode::RETURN_PROCESS_CANCEL || $order_return['return_state_id']==StateCode::RETURN_PROCESS_REFUSED )
            {
                $if_action = true;
            }else{
                $order_return_state_id = 1 ;
            }
           }
            $data['items'][$key]['if_action']=$if_action;
            //是否可以发货
            $canShipping = $this->orderBaseModel->canShipping($val['order_id'],$val['order_state_id']);
            if( $canShipping ){
                //如果都退货了也不能发货了
                $where = [
                    'order_id' => $val['order_id'],
                    'return_state_id' => [3100,3105,3110,3115,3120,3125]
                ];
                $returnIds = Order_ReturnModel::getInstance()->findKey($where);
                if($returnIds){
                    $returnItemLists = Order_ReturnItemModel::getInstance()->find(['return_id' => $returnIds]);
                    $orderItemQuantitys = array_sum(array_column($order_item,'order_item_quantity'));
                    $returnItemQuantitys = array_sum(array_column($returnItemLists,'return_item_num'));
                    if( $returnItemQuantitys >= $orderItemQuantitys ){
                        $canShipping = false;
                    }
                }
            }
            $data['items'][$key]['canShipping']=$canShipping;

            // 是否可以修改物流信息
            $iacaneditwuinfo = 0 ;
            if($val['order_is_shipped'] == StateCode::ORDER_SHIPPED_STATE_YES && $val['order_state_id'] == StateCode::ORDER_STATE_SHIPPED && $val['order_source_flag'] == 1){
                $iacaneditwuinfo = 1 ;
            }
            $data['items'][$key]['iacaneditwuinfo']=$iacaneditwuinfo;

            // 付款状态
            $order_is_paidlabel="";
            $order_is_paid =  $val['order_is_paid'];
            if($order_is_paid == "3010"){
                $order_is_paidlabel="未付款";
            }elseif($order_is_paid == "3011"){
                $order_is_paidlabel="付款待审核";
            }elseif($order_is_paid == "3012"){
                $order_is_paidlabel="部分付款";
            }elseif($order_is_paid == "3013"){
                $order_is_paidlabel="已付款";
            }
            //货到付款
            if($val['payment_type_id'] == "1301"){
                $order_is_paidlabel .="【货到付款】";
            }
            $data['items'][$key]['order_is_paidlabel'] = $order_is_paidlabel ;

            // 订单的状态信息
            $order_state_id =  $val['order_state_id'];
            $liststatus = Order_BaseModel::getStoreOrderStatusList();
            $statuslabel = "";
            if(isset($liststatus[$order_state_id])){
                $statuslabel = $liststatus[$order_state_id] ;
            }
            if($val['order_return_state_id'] == "2"){
                $statuslabel .="【退货退款】";
			}elseif( $order_return_state_id == 1 ){
                $statuslabel .="【退货退款】";
            }
            $data['items'][$key]['statuslabel'] = $statuslabel ;



        }
        
        $data["column_row"] = $column_row ;


        foreach ($data['items'] as $key=>$val )
        {
            if($val['order_state_id']==2060)
            {
                $order_return=Order_ReturnModel::getInstance()->findOne(['order_id'=>$data['items'][$key]['order_id']]);
                if($order_return && $order_return['return_state_id']==3125 )
                {
                    $data['items'][$key]['order_state_id']=2080;
                }
            }
        }

        $this->render('default', $data);
    }

    public function orderCommission(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if ($order_id = s('order_id'))
        {
            $column_row['order_id'] =  $order_id;
        }

        if ($order_id = s('order_id'))
        {
            $column_row['order_id'] =  $order_id;
        }


        if( $buyer_user_name = s('buyer_user_name') ){


            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);

            $column_row['buyer_user_id'] = array_column($user,'user_id');
        }


        if($store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');

        }

        if( $store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');

        }

    
        if ( $store_id = Zero_Perm::getStoreId() ) {
            $column_row['store_id'] = $store_id;
        } elseif( $subsite_id = Zero_Perm::getSubsiteId() ){
            $column_row['subsite_id'] = $subsite_id;
        } else {

        }

        $column_row['order_state_id'] = [
            StateCode::ORDER_STATE_RECEIVED,
            StateCode::ORDER_STATE_FINISH
        ];
        $data = $this->orderBaseModel->getLists($column_row, $sort, $page, $rows);


        $this->render('default', $data);
    }

    /**
     * 订单详细信息-检索不分也行，cache列表数据
     *
     * @access public
     */
    public function listsOrderAndsProduct()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $order_state_id = r('order_state_id') ? r('order_state_id', array()) : i('order_state_id', 0);
        if ($order_state_id)
        {
            $column_row['order_state_id'] = $order_state_id;
        }



        if ($order_title = s('order_title'))
        {
            $column_row['order_title:LIKE'] =  '%' . $order_title . '%';
        }

        if ($order_id = s('order_id'))
        {
            $column_row['order_id'] =  $order_id;
        }

        if ($order_key = s('order_key'))
        {
            $order_key_arr =  explode("-", $order_key);
            if( is_array( $order_key_arr) && ($order_key_arr[0] == 'DD' || $order_key_arr[0] == 'FX') ){
                $column_row['order_id:LIKE'] =  '%' . $order_key . '%';
            } else {
                $column_row['order_title:LIKE'] = '%' . $order_key . '%';
            }
        }


        if ($buyer_user_id = i('buyer_user_id'))
        {
            $column_row['buyer_user_id'] = $buyer_user_id;
        }


        if ($order_date = s('order_date'))
        {
            $order_time = strtotime($order_date);

            $column_row['order_year']  = date('Y', $order_time); // 订单年份-索引查询;
            $column_row['order_month'] = date('n', $order_time); // 订单月份-索引查询
            $column_row['order_day']   = date('j', $order_time); // 订单日-索引查询
        }


        //权限判断


        $data = array();

        if (!Zero_Api_Controller::getPlantformRole()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }

        $data = $this->orderBaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);

        // if($data['items']){
        //     //商家访问
        //     $store_id = Zero_Perm::getStoreId();

        //     foreach ($data['items'] as $key=>$val){
        //         if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_NO){
        //             if($val['order_state_id'] == StateCode::ORDER_STATE_PICKING){
        //                 $data['items'][$key]['order_state_name'] = '商家待接单';
        //             }
        //             if($val['order_state_id'] == StateCode::ORDER_STATE_SHIPPED || $val['order_state_id'] == StateCode::ORDER_STATE_WAIT_SHIPPING){
        //                 $data['items'][$key]['order_state_name'] = '已接单/备货中';
        //             }

        //             if($val['order_state_id'] == StateCode::ORDER_STATE_RECEIVED){
        //                 $data['items'][$key]['order_state_name'] = '已送达/已完成';
        //             }
        //             if($val['order_state_id'] == StateCode::ORDER_STATE_FINISH){
        //                 $data['items'][$key]['order_state_name'] = '已送达/已完成';
        //             }
        //         }else{
        //             if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OFF){
        //                 $data['items'][$key]['order_state_name'] = '骑手已接单/取货中';
        //             }

        //             if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_SER){
        //                 $data['items'][$key]['order_state_name'] = '订单已取消';
        //             }
        //             if($val['runner_state_id'] == StateCode::RUNNER_ORDER_STATE_OK){
        //                 $data['items'][$key]['order_state_name'] = '骑手已送达/已完成';
        //             }

        //         }

        //         $row = $this->orderBaseModel->getOne($val['order_id']);
        //         if ($store_id && $store_id == $row['store_id'])
        //         {
        //             $admin_surplus_time = $val['order_surplus_time'] * 60;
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
     * 店铺订单统计接口
     */
    public function getOrderNumTimeline()
    {
        $days = i('days', 7);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data = $this->orderBaseModel->getOrderNumTimeline($days, $store_id, $chain_id, false);

        $this->render('default', $data);
    }

    /**
     * 店铺订单成交统计接口
     */
    public function getPaymentDate()
    {
        $days = i('days', 7);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data = $this->orderBaseModel->getPaymentTimeline($days, $store_id, $chain_id, false);

        $this->render('default', $data);
    }

    /**
     * 店铺顾客访问量接口
     */
    public function getCustomerDate()
    {
        $days = i('days', 7);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data = $this->orderBaseModel->getCustomerTimeline($days, $store_id, $chain_id, false);

        $this->render('default', $data);
    }

    /**
     * 读取订单详细信息-检索不分也行，cache
     *
     * @access public
     */
    public function get()
    {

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
     * 添加订单详细信息-检索不分也行，cache
     *
     * @access public
     */
    public function add()
    {

        $user_id = i('buyer_user_id');
        $user_voucher_ids = array();
        $checkout_row = array();

        $user_row = User_InfoModel::getInstance()->getUserOne($user_id);


        /* @var $User_CartModel User_CartModel */
        $User_CartModel = User_CartModel::getInstance();
        $Product_ItemModel = Product_ItemModel::getInstance();
        $Product_BaseModel = Product_BaseModel::getInstance();

        {
            $item_rows = r('items', array());

            foreach ($item_rows as $k => $item_row) {
                if ($item_row['cart_quantity'] >= 1) {
                    $product_item_row = $Product_ItemModel->getOne($item_row['item_id']);
                    if ($product_item_row && $product_item_row['product_id']) {
                        $product_row = $Product_BaseModel->getOne($product_item_row['product_id']);
                        $cart_rows[$k]['user_id'] = $user_id;
                        $cart_rows[$k]['store_id'] = $product_row['store_id'];
                        $cart_rows[$k]['item_id'] = $item_row['item_id'];
                        $cart_rows[$k]['cart_quantity'] = $item_row['cart_quantity'];
                        $cart_rows[$k]['cart_select'] = 1;
                        $cart_rows[$k]['cart_type'] = 1;
                        $cart_rows[$k]['activity_id'] = 0;
                    }
                }
            }
            $cart_data = $User_CartModel->formatCartRows($cart_rows);

        }


        $cart_data['info'] = $_POST;
        $cart_data['info']['order_is_offline'] = 1;



        if ($ud_id = i('ud_id'))
        {
            $cart_data['address_row'] = User_DeliveryAddressModel::getInstance()->getOne($ud_id);
        }
        else
        {
            $cart_data['address_row'] = User_DeliveryAddressModel::getInstance()->findOne(array('user_id'=>$user_id), array('ud_is_default' => 'DESC'));
        }


        $cart_data['user_voucher_ids'] = $user_voucher_ids;
        $cart_data['checkout_row'] = $checkout_row;


        $cart_data['buyer_user_id'] = $user_id;
        $cart_data['buyer_user_name'] = $user_row['user_nickname'];


        if ($user_voucher_ids)
        {
            $cart_data = $User_CartModel->calUnUsedVoucher($cart_data, $user_id);
        }


        //
        if ($cart_data['address_row'])
        {
            $district_id = $cart_data['address_row']['ud_city_id'];
        }
        else
        {
            throw new Exception(__('请选择正确的收货地址！'));
        }

        $cart_data = $User_CartModel->calTransportFreight($cart_data, $district_id);//配送检测


        $this->orderBaseModel->sql->startTransactionDb();

        $order_id_row = $this->orderBaseModel->addOrder($cart_data, true);

        if ($order_id_row && $this->orderBaseModel->sql->commitDb())
        {
            //优惠券使用提醒
            if ($user_voucher_ids) {
                $message_id = 'the-use-of-vouchers-to-remind';
                $args = array(
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
            }

            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->orderBaseModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }


        //$cart_data['payment_code'] = 'offline';
        $cart_data['order_id'] = $order_id_row;

        $this->render('default', $cart_data, $msg, $status);
    }


    /**
     * 修改订单详细信息-检索不分也行，cache
     *
     * @access public
     */
    public function edit()
    {
        $data['order_id']               = s('order_id')                   ; // 订单Id
        $data['order_number']           = s('order_number')               ; // 订单编号，商城内部使用
        $data['order_state_id']         = i('order_state_id')             ; // 订单状态:2010-待付款;2020-待配货;2030-待发货;2040-已发货;2050-已签收;2060-已完成;2070-已取消;
        $data['order_payment_amount']   = f('order_payment_amount')       ; // 应付金额/应支付金额=order_goods_amount - order_discount_amount + order_shipping_fee - order_voucher_price - order_points_fee - order_adjust_fee
        $data['order_time']             = s('order_time')                 ; // 订单生成时间
        $data['store_id']               = i('store_id')                   ; // 卖家店铺id
        $data['store_name']             = s('store_name')                 ; // 卖家店铺名称
        $data['buyer_user_id']          = i('buyer_user_id')              ; // 买家id
        $data['buyer_user_name']        = s('buyer_user_name')            ; // 买家姓名


        $order_id = $data['order_id'];
        $data_rs = $data;
        unset($data['order_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();


        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $this->orderBaseModel->get($order_id)))
        {
            $flag = $this->orderBaseModel->edit($order_id, $data);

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
   public function save()
   {
     $data['order_id']               = s('order_id')                   ; // 订单Id
     $data['order_state_id']         =2070           ; // 订单状态:2010-待付款;2020-待配货;2030-待发货;2040-已发货;2050-已签收;2060-已完成;2070-已取消;
     $data_rs = $data;
     $order_id = $data['order_id'];
     unset($data['order_id']);

       //权限判断
        $user_id = Zero_Perm::getUserId();

     if (Zero_Api_Controller::getPlantformRole() || true || Zero_Perm::checkDataRights($user_id, $this->orderBaseModel->get($order_id)))
        {
            $flag = $this->orderBaseModel->edit($order_id, $data);  
            $flag = Order_InfoModel::getInstance()->edit($order_id, $data);  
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
    public function saveFukuan()
    {
        $order_id             = s('order_id')                   ; // 订单Id

        $user_id = Zero_Perm::getUserId();

        //插入充值记录
        $Consume_DepositModel = new Consume_DepositModel();
        //开启事务
        $Consume_DepositModel->sql->startTransactionDb();
        $notify_row['order_id']=$order_id;
        $flag=Order_BaseModel::getInstance()->edit($order_id,['order_state_id'=>2030]);
        if($flag) {
            $flag = Order_InfoModel::getInstance()->edit($order_id, ['order_state_id' => 2030, 'order_is_paid' => 3013]);

        }
            if($flag)
            {
                $msg = __('操作成功');
                $status = 200;
            }else{
                $msg = __('操作失败');
                $status = 250;
            }

        $this->render('default', $notify_row, $msg, $status);
    }
    /**
     * 修改订单运费等
     */
    public function editFee(){

        $order_id = s('order_id', '');
        $fee_amount = i('fee_amount',0);


        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data = array();


        $Order_InfoModel = Order_InfoModel::getInstance();
        $order_info_row = $Order_InfoModel->getOne($order_id);

        //已支付或者已发货状态不可进行修改邮费
        if (Order_BaseModel::ifEditFee($order_info_row['order_state_id'], $order_info_row['order_is_paid'])) {

            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $order_info_row, 'store_id'))
            {
                $order_data_row = array();
                $this->orderBaseModel->sql->startTransactionDb();

                $flag = $this->orderBaseModel->editFee($order_id, $order_data_row, $fee_amount);

                if ($flag && $this->orderBaseModel->sql->commitDb())
                {
                    $data = $order_data_row;
                    $msg = __('操作成功');
                    $status = 200;
                } else {
                    $this->orderBaseModel->sql->rollBackDb();

                    $msg = __('操作失败');
                    $status = 250;
                }

            } else {
                $msg = __('无操作权限!');
                $status = 250;
            }

        } else {
            $msg = __('该状态无法修改邮费!');
            $status = 250;
        }



        $this->render('default', $data, $msg, $status);

    }

    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->orderBaseModel;
        $order_ids = r('order_id');
        $order_state_id = i('order_state_id');
        $flag = false;


        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $this->orderBaseModel->get($order_id), 'store_id'))
        {
            $this->orderBaseModel->sql->startTransactionDb();

            //审核
            if ($order_is_review = i('order_is_review') || $order_state_id == StateCode::ORDER_STATE_WAIT_REVIEW)
            {
                $flag = $this->orderBaseModel->review($order_id);
            }

            //财务审核
            if ($order_finance_review = i('order_finance_review') || $order_state_id == StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW)
            {
                $flag = $this->orderBaseModel->reviewFinance($order_id);
            }

            //出库审核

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
            $msg = __('无操作权限!');
            $status = 250;
        }


        $this->render('default', array($order_id), $msg, $status);
    }


    /**
     * 重写修改，单一字段。
     * @param
     * @author wang
     */
     private function _enableCheck($order_id, $filter, $method)
     {
         $this->model = $this->orderBaseModel;

         //权限判断
         $store_id = Zero_Perm::getStoreId();

         if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $this->orderBaseModel->get($order_id), 'store_id'))
         {
             $this->orderBaseModel->sql->startTransactionDb();

             //审核
             if ($filter)
             {
                 $flag = $this->orderBaseModel->$method($order_id);
             }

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
             $msg = __('无操作权限!');
             $status = 250;
         }


         $this->render('default', $order_id, $msg, $status);
     }




    /**
     * 取消订单
     *
     * @author wang
     */

    public function cancel()
    {
        $order_id = r('order_id');

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        $Order_InfoModel = Order_InfoModel::getInstance();

        $rows = $Order_InfoModel->get($order_id);

        if ($rows && Order_BaseModel::ifCancel(current($rows)['order_state_id'], current($rows)['order_is_paid'])) {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
            {
                $this->orderBaseModel->sql->startTransactionDb();

                //取消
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
                $msg = __('无操作权限!');
                $status = 250;
            }
        } else {
            $msg = __('不可取消!');
            $status = 250;
        }



        $this->render('default', array(), $msg, $status);
        //$this->_enableCheck($order_id, true, 'reviewFinance');
    }


    /**
     * 出库审核, 从默认仓库中审核
     *
     */
    public function reviewPicking()
    {
        $order_ids = r('order_id');
        $picking_order_ids = array();
        $order_finance_review = i('order_is_out');

        //权限判断
        $store_id        = Zero_Perm::getStoreId();
        $user_id         = Zero_Perm::getUserId();
        $chain_id        = Zero_Perm::getChainId();
        $is_chain        = $chain_id ? true : false;
        $Order_InfoModel = Order_InfoModel::getInstance();
        $rows            = $Order_InfoModel->get($order_ids);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
        {
            $order_base_rows=$this->orderBaseModel->get($order_ids);
            $rs_row = array();

            $this->orderBaseModel->sql->startTransactionDb();

            $warehouse_id = 0;

            if (Store_ConfigModel::ifEnabledInvoicing($store_id)){

                //生成出库单，根据订单id，读取数据
                $warehouse_row = Warehouse_BaseModel::getInstance()->findOne(array('warehouse_enable' => 1, 'store_id' => $store_id), array('warehouse_is_default' => 'DESC'));
                $warehouse_id = @$warehouse_row['warehouse_id'];

                if (!$warehouse_id)
                {
                    throw new Exception(__('没有可用仓库！'));
                }
            }


            foreach ($order_ids as $order_id)
            {
                if (Order_BaseModel::ifPicking($order_base_rows[$order_id]['order_state_id']))
                {
                    $picking_order_ids[] = $order_id;

                    $order_data = Order_BaseModel::getInstance()->getOrderStock($order_id, $warehouse_id, $is_chain);

                    $data = array();

                    $data['bill']['stock_bill_date']         = get_date();//s('stock_bill_date')            ; // 单据日期
                    $data['bill']['bill_type_id']            = StateCode::BILL_TYPE_OUT               ; // 业务类别purchase_type_id, sale_type_id(ENUM):1-入库;2-出库
                    $data['bill']['stock_transport_type_id'] = StateCode::STOCK_OUT_SALE;
                    $data['bill']['warehouse_id']            = $warehouse_id               ;
                    $data['bill']['store_id']                = $store_id         ;
                    $data['bill']['employee_id']             = $user_id          ;
                    $data['bill']['order_id']                = $order_id;

                    $data['item'] = array();

                    foreach ($order_data['order_detail']['items'] as $order_item)
                    {
                        if ($order_item['not_out_of_warehouse_num'] > 0){

                            $item = array();

                            $item['bill_item_quantity'] = $order_item['not_out_of_warehouse_num'];
                            $item['order_item_unit_price'] = $order_item['order_item_unit_price'];
                            $item['bill_item_subtotal'] = $item['order_item_unit_price'] * $item['bill_item_quantity'];

                            $item['item_id'] = $order_item['item_id'];
                            $item['order_item_id'] = $order_item['order_item_id'];

                            $item_row = array(
                                'item_id'      => $item['item_id'],
                                'order_item_id' =>$item['order_item_id'],
                                'bill_item_quantity' => $item['bill_item_quantity'],
                                'bill_type_id' => $data['bill']['bill_type_id'],
                                'stock_transport_type_id' => $data['bill']['stock_transport_type_id'],
                                'warehouse_id' => $data['bill']['warehouse_id'],
                                'store_id' => $data['bill']['store_id'],
                                'bill_item_remark' => '',
                                'bill_item_subtotal'=> $item['bill_item_subtotal']
                            );

                            $data['bill']['stock_bill_amount'] += $item['bill_item_subtotal'];

                            $data['item'][] = $item_row;
                        }

                    }

                    //判断出库是否为空
                    if ($data['item']) {
                        //
                        $stock_bill_id = Stock_BillModel::getInstance()->addOrderBill($data, true);
                        $rs_row[] = $stock_bill_id;
                    }
                }
            }


            //更改状态
            $flag = $this->orderBaseModel->reviewPicking($order_ids);
            $rs_row[] = $flag;

            
            if ($picking_order_ids)
            {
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
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('无符合条件的订单');
                $status = 250;
            }
        }
        else
        {
            $msg = __('无操作权限!');
            $status = 250;
        }


        $this->render('default', $picking_order_ids, $msg, $status);

        //$this->_enableCheck($order_id, true, 'reviewPicking');
    }


    /**
     * 出库 - 传入仓库及拆单信息  添加商品出入库单据-所有商品变动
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
            $order_data_row = $Order_BaseModel->get($order_id);

            if ( true ||  Zero_Perm::checkDataRights($data['bill']['store_id'], $order_data_row, 'store_id')) {

                if (!Order_BaseModel::ifPicking($order_data_row[$order_id]['order_state_id'])) {
                    throw new Exception(__('该状态不可进行出库审核！').$order_data_row[$order_id]['order_state_id']);
                }
            } else {
                throw new Exception(__('没有操作权限！'));
            }
        }

        if (Store_ConfigModel::ifEnabledInvoicing($store_id) && !$data['bill']['warehouse_id'])
        {
            throw new Exception(__('请选择仓库！'));
        }

        $res = Order_BaseModel::getInstance()->getOrderDetail($order_id);
        foreach ($res['items'] as $key=>$val)
        {
            $res['items'][$val['order_item_id']]=$res['items'][$key];
            unset($res['items'][$key]);
        }
        $data['item'] = array();


        foreach (r('items') as $key=> $item)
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
//            if($res['items'][$item['order_item_id']]['if_return']==1)
//                 {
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

//             }



            $data['bill']['stock_bill_amount'] += $item['bill_item_subtotal'];
            if ($item_row['bill_item_quantity'] >= 0){
                // $data['item'][] = $item_row;
            }

             $data['item'][] = $item_row;
        }
       

       
        //判断出库是否为空
        if (!empty($data['item'])) {
            /* @var $Stock_BillModel Stock_BillModel */
            $Stock_BillModel = Stock_BillModel::getInstance();
            $Stock_BillModel->sql->startTransactionDb();

//            存入stock_bill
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
     * 查询订单信息
     */
    public function getOrderDetail()
    {
        $order_id = s('order_id', '');


        $data = Order_BaseModel::getInstance()->getOrderDetail($order_id);
        $data['order_deal_time'] = get_datetime($data['order_deal_time']);
        $data['order_time'] = get_datetime($data['order_time']);
     
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            if ($data['store_id'] != Zero_Perm::getStoreId() && $data['chain_id'] != Zero_Perm::getChainId()) {
                $data = array();
            }

        }



        //如果有退款信息，添加到订单详情页面
        $order_return = Order_ReturnModel::getInstance()->findOne(['order_id'=>$order_id,'return_state_id:!='=>StateCode::RETURN_PROCESS_CANCEL]);
        if($order_return)
        {
            if($order_return['return_parent_id'])
            {
                $return_id=$order_return['return_parent_id'];

            }else{
                $return_id=$order_return['return_id'];
            }

            $return_item=Order_ReturnItemModel::getInstance()->findOne(['return_id'=>$return_id]);
            $order_item=Order_ItemModel::getInstance()->lists(['order_id'=>$order_id]);

            if($order_return['return_parent_id'])
            {
            foreach ($order_item['items'] as $key=>$val )
            {
                if($val['item_unit_price']==$return_item['return_item_subtotal'])
                {
                    $return_item['order_item_id']=$order_item['items'][$key]['order_item_id'];
                }
            }
            }

            if($return_item)
            {
                foreach ($data['items'] as $key=>$val )
                {
                    if($return_item['order_item_id']==$data['items'][$key]['order_item_id'])
                    {
                        $data['items'][$key]['return_state_id']=$order_return['return_state_id'];
                        switch ( $data['items'][$key]['return_state_id']) {
                            case 3100:
                                $data['items'][$key]['return_state_name']="【客户】提交退单";
                                break;
                            case 3105:
                                $data['items'][$key]['return_state_name']="退单审核";
                                break;
                            case 3110:
                                $data['items'][$key]['return_state_name']="收货确认";
                                break;
                            case 3115:
                                $data['items'][$key]['return_state_name']="退款确认";
                                break;
                            case 3120:
                                $data['items'][$key]['return_state_name']="【客户】收款确认";
                                break;
                            case 3125:
                                $data['items'][$key]['return_state_name']="完成";
                                break;
                        }
                    }
                }
            }
        }
        $Product_BaseModel = new Product_BaseModel();
        foreach ($data['items'] as $key => $value) {
            $product_row = $Product_BaseModel->getOne($value['product_id']);
            if($product_row['product_is_distribution']==1){
                $data['items'][$key]['product_distribution']="分销商品";
            }else{
                $data['items'][$key]['product_distribution']="自有商品";
            }
        }
        
        $state_log_rows = Order_StateLogModel::getInstance()->find(array('order_id' => $order_id), array('order_state_log_id' => 'desc'));
        $data['state_log_items'] = array_values($state_log_rows);

        foreach ($data['items'] as $k=>$v )
        {
           if($v['spec_info']=="null")
           {
               
               $data['items'][$k]['spec_info']="";
           }
        }
        
        $invoice = Order_InvoiceModel::getInstance()->findOne(array('order_id'=>$order_id,'invoice_from'=>1));
        if($invoice){

        }else{
            if($data['order_invoice_title']!==''){
                $order_invoice_title = explode('&',$data['order_invoice_title']);
                $invoice['order_invoice_title'] = $order_invoice_title[0];
                $invoice['invoice_company_code'] = $order_invoice_title[1];
                
            }
        }
        $data['invoice'] = $invoice?$invoice:[];
        $this->render('default', $data);
    }


    /**
     * 查询订单出入库信息
     */
    public function getOrderStock()
    {   



        $order_id = s('order_id', '');
        $warehouse_id = s('warehouse_id', 0);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        $is_chain = $chain_id ? true : false;


        $data = Order_BaseModel::getInstance()->getOrderStock($order_id, $warehouse_id, $is_chain);

     

        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || $store_id ==  @$data['order_detail']['store_id'] || $chain_id ==  @$data['order_detail']['chain_id'])
        {

        }
        else
        {
            $data = array();
        }

        $this->render('default', $data);
    }



    /**
     * 根据order_logistics_id删除物流信息
     */
    public function removeOrderLogistics()
    {
        $order_id = s('order_id', '');
        $order_logistics_id = s('order_logistics_id', '');
        $store_id = Zero_Perm::getStoreId();
        $flag = false;

        $Order_LogisticsModel = Order_LogisticsModel::getInstance();

        if ($order_id){
            $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);
        } else {
            $order_logistics_row = $Order_LogisticsModel->getOne($order_logistics_id);
            $order_base_row = Order_BaseModel::getInstance()->getOne($order_logistics_row['order_id']);
        }
        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $order_base_row, 'store_id')){
            $this->orderBaseModel->sql->startTransactionDb();
            $flag = $Order_LogisticsModel->removeOrderLogistics($order_logistics_id, $order_id);
        }

        if($flag && $this->orderBaseModel->sql->commitDb())
        {
            $data = array($order_logistics_id);
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->orderBaseModel->sql->rollBackDb();
            $data = array();
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 添加发货信息和发货审核
     */
    public function saveOrderLogistics()
    {
        //临时使用，从ERP角度来说，需要加入物流公司信息 shop_store_express_logistics， 传入logistics_id， 根据logistics_id获取express_id等等信息
        $data = array();

        $column_row = array();
        $order_id = s('order_id', '');
        $stock_bill_id = s('stock_bill_id', '');
        $shipping_id = i('shipping_id');
        $stock_up_time = s('set_runner_time');   //备货时间

        $column_row['order_id'] = $order_id;
        $column_row['stock_bill_id'] = $stock_bill_id;
        $column_row['logistics_time'] = s('logistics_time', '');
        $column_row['logistics_id'] = i('logistics_id');
        $column_row['logistics_eorder_id'] = s('logistics_eorder_id');

        $express_row = Store_ExpressLogisticsModel::getInstance()->getOne($column_row['logistics_id']);
        $column_row['logistics_name'] = $express_row['logistics_name'];
        $column_row['express_id']     = $express_row['express_id'];

        $column_row['order_tracking_number'] = s('order_tracking_number', s('logistics_number', ''));
        $column_row['logistics_number'] = $express_row['express_pinyin'];

        $column_row['logistics_phone'] = s('logistics_phone', '');
        $column_row['logistics_contacter'] = s('logistics_contacter', '');
        $column_row['logistics_explain'] = s('logistics_explain', '');
        $column_row['order_logistics_id'] = i('order_logistics_id', 0);

        /* @var $Stock_BillModel Stock_BillModel */
        $Stock_BillModel = Stock_BillModel::getInstance();

        /* @var $Order_LogisticsModel Order_LogisticsModel */
        $Order_LogisticsModel = Order_LogisticsModel::getInstance();


        $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);


        //权限判断
        $user_id         = Zero_Perm::getUserId();
        $store_id        = Zero_Perm::getStoreId();
        $chain_id        = Zero_Perm::getChainId();
        $Order_InfoModel = Order_InfoModel::getInstance();
        $rows            = $Order_InfoModel->get($order_id);


        $rs_row   = array();
        //查询订单状态 是否是超时取消订单
        if($order_base_row['order_state_id'] == StateCode::ORDER_STATE_CANCEL && $rows['order_state_id'] == StateCode::ORDER_STATE_CANCEL){
            $flag = false;
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('订单因超时已取消!'));
            }
        }

        // 验证是否是待发货的状态，是 防止重复发货
        
        $can_shiping_state = array();
        $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_PAID; // 已经付款
        $can_shiping_state[] = StateCode::ORDER_STATE_PICKING; // 待配货
        $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货

        if(in_array($order_base_row['order_state_id'],$can_shiping_state)  ){
           
        }else{
            $flag = false;
            if(false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('发货失败,非待发货状态'));
            }
            return false ;
        }

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
        {
            if (!$store_id) {
                $chain_id = Zero_Perm::getChainId();
                $chain_row = Chain_BaseModel::getInstance()->getOne($chain_id);
                $store_id = $chain_row['store_id'];
            }

            $this->orderBaseModel->sql->startTransactionDb();

            $flag = $Order_LogisticsModel->saveOrderLogistics($column_row, $store_id, $order_base_row);
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('订单发货失败!'));
            }

            $Store_ShippingAddressModel = Store_ShippingAddressModel::getInstance();
            $shipping_row = $Store_ShippingAddressModel->getOne( $shipping_id );

            if( $shipping_row ){
                $order_shipping_row['order_id']         = $order_id;
                $order_shipping_row['sa_name']          = $shipping_row['ss_name'];
                $order_shipping_row['sa_mobile']        = $shipping_row['ss_mobile'];
                $order_shipping_row['sa_telephone']     = $shipping_row['ss_telephone'];
                $order_shipping_row['sa_contacter']     = $shipping_row['ss_contacter'];
                $order_shipping_row['sa_province_id']   = $shipping_row['ss_province_id'];
                $order_shipping_row['sa_province']      = $shipping_row['ss_province'];
                $order_shipping_row['sa_city_id']       = $shipping_row['ss_city_id'];
                $order_shipping_row['sa_city']          = $shipping_row['ss_city'];
                $order_shipping_row['sa_county_id']     = $shipping_row['ss_county_id'];
                $order_shipping_row['sa_county']        = $shipping_row['ss_county'];
                $order_shipping_row['sa_address']       = $shipping_row['ss_address'];
                $order_shipping_row['sa_postalcode']    = $shipping_row['ss_postalcode'];
                $order_shipping_row['sa_time']          = get_datetime();
                $order_shipping_row['shipping_id']      = $shipping_id;



                $flag = Order_ShippingAddressModel::getInstance()->add($order_shipping_row);

                if (false === check_rs($flag, $rs_row)) {
                    $flag=  Order_ShippingAddressModel::getInstance()->save($order_shipping_row);
                    if(false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('订单发货失败!'));
                    }
                }
            }
            

            $flag = Order_BaseModel::getInstance()->synDistributorOrder( $order_id,StateCode::ORDER_STATE_WAIT_SHIPPING );

            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('发货单同步失败!'));
            }


            if ($flag && $this->orderBaseModel->sql->commitDb()) {

                // 添加发货通知
                $message_id = 'ordor_complete_shipping';
                $args = array(
                    'order_id' => $order_id,
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg($order_base_row['buyer_user_id'], 0, $message_id, $args);
                $data = array('stock_bill_id'=>$stock_bill_id, 'order_id'=>$order_id);
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }
    /**
     * 批量添加发货信息和发货审核
     */
    public function allSaveOrderLogistics()
    {

        $data = $_POST;
        $tmp=$data['josn'];
        if(!$tmp)
        {
            throw new Zero_Exception_Db(__('请选择发货订单!'));
        }

        $store_id = Zero_Perm::getStoreId();

        $chain_id = Zero_Perm::getChainId();

        /* @var $Stock_BillModel Stock_BillModel */
        $Stock_BillModel = Stock_BillModel::getInstance();

        /* @var $Order_LogisticsModel Order_LogisticsModel */
        $Order_LogisticsModel = Order_LogisticsModel::getInstance();

        $Order_InfoModel = Order_InfoModel::getInstance();

        foreach ($tmp as $key => $val) {
            // 0-订单编号 1-物流编号 2-物流公司id 3-发货地址id 4-物流备注
            $column_row = array();
            $order_id = $val['order_id']; // 订单编号
            $order_tracking_number = $val['order_tracking_number'];  // 物流单号
            if(!$order_tracking_number)
            {
                throw new Zero_Exception_Db(__('请填写物流单号!'));
            }

            $logistics_id = $val['logistics_id'];  //  物流公司id
            if(!$logistics_id)
            {
                throw new Zero_Exception_Db(__('请选择物流公司!'));
            }

            $logistics_explain  = $val['logistics_explain ']; //物流备注id

            //店铺发货地址
            $ss_row                     = Store_ShippingAddressModel::getInstance()->findOne(array('store_id' => $store_id, 'ss_is_default' => 1));
            $shipping_id                = $ss_row['ss_id']; //店铺默认发货地址

            //店铺物流表  //默认物流公司
            $ex_row                                 = Store_ExpressLogisticsModel::getInstance()->findOne(array('store_id' => $store_id, 'logistics_id' => $logistics_id));
            $column_row['logistics_id']             = $ex_row['logistics_id'];
            $column_row['logistics_name']           = $ex_row['logistics_name'];
            $column_row['express_id']               = $ex_row['express_id'];
            $column_row['logistics_number']         = $ex_row['express_pinyin'];
            $column_row['order_id']                 = $order_id;
            $column_row['logistics_time']           = date("Y-m-d", time());;
            $column_row['order_tracking_number']    = $order_tracking_number;
            $column_row['logistics_explain']        = $logistics_explain;
            $column_row['order_logistics_id']       = 0;


            $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);

            //权限判断
            $rows = $Order_InfoModel->get($order_id);

            $rs_row = array();
            //查询订单状态 是否是超时取消订单
            if ($order_base_row['order_state_id'] == StateCode::ORDER_STATE_CANCEL && $rows['order_state_id'] == StateCode::ORDER_STATE_CANCEL) {
                $flag = false;
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__($val['order_id']. '订单因超时已取消!'));
                }
            }

            // 验证是否是待发货的状态，是 防止重复发货

            $can_shiping_state = array();
            $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_PAID; // 已经付款
            $can_shiping_state[] = StateCode::ORDER_STATE_PICKING; // 待配货
            $can_shiping_state[] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货

            if (in_array($order_base_row['order_state_id'], $can_shiping_state)) {

            } else {
                $flag = false;
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__($val['order_id'] . '发货失败,非待发货状态'));
                }
                return false;
            }

            if (Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id')) {
                if (!$store_id) {
                    $chain_id = Zero_Perm::getChainId();
                    $chain_row = Chain_BaseModel::getInstance()->getOne($chain_id);
                    $store_id = $chain_row['store_id'];
                }

                $this->orderBaseModel->sql->startTransactionDb();

                //订单发货物流
                $flag = $Order_LogisticsModel->saveOrderLogistics($column_row, $store_id, $order_base_row);
                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__($val['order_id'] . '订单发货失败!'));
                }

                $Store_ShippingAddressModel = Store_ShippingAddressModel::getInstance();
                $shipping_row = $Store_ShippingAddressModel->getOne($shipping_id);

                if ($shipping_row) {
                    $order_shipping_row['order_id'] = $order_id;
                    $order_shipping_row['sa_name'] = $shipping_row['ss_name'];
                    $order_shipping_row['sa_mobile'] = $shipping_row['ss_mobile'];
                    $order_shipping_row['sa_telephone'] = $shipping_row['ss_telephone'];
                    $order_shipping_row['sa_contacter'] = $shipping_row['ss_contacter'];
                    $order_shipping_row['sa_province_id'] = $shipping_row['ss_province_id'];
                    $order_shipping_row['sa_province'] = $shipping_row['ss_province'];
                    $order_shipping_row['sa_city_id'] = $shipping_row['ss_city_id'];
                    $order_shipping_row['sa_city'] = $shipping_row['ss_city'];
                    $order_shipping_row['sa_county_id'] = $shipping_row['ss_county_id'];
                    $order_shipping_row['sa_county'] = $shipping_row['ss_county'];
                    $order_shipping_row['sa_address'] = $shipping_row['ss_address'];
                    $order_shipping_row['sa_postalcode'] = $shipping_row['ss_contacter'];
                    $order_shipping_row['sa_time'] = get_datetime();

                    //订单发货地址表
                    $flag = Order_ShippingAddressModel::getInstance()->add($order_shipping_row);

                    if (false === check_rs($flag, $rs_row)) {
                        $flag = Order_ShippingAddressModel::getInstance()->save($order_shipping_row);
                        if (false === check_rs($flag, $rs_row)) {
                            throw new Zero_Exception_Db(__($val['order_id'] . '订单发货失败!'));
                        }
                    }
                }

                $flag = Order_BaseModel::getInstance()->synDistributorOrder($order_id, StateCode::ORDER_STATE_WAIT_SHIPPING);

                if (false === check_rs($flag, $rs_row)) {
                    throw new Zero_Exception_Db(__($val['order_id']. '发货单同步失败!'));
                }


                if ($flag && $this->orderBaseModel->sql->commitDb()) {

                    // 添加发货通知
                    $message_id = 'order_complete_shipping';
                    $args = array(
                        'order_id' => $order_id,
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($order_base_row['buyer_user_id'], 0, $message_id, $args);
                    $data = array('stock_bill_id' => '', 'order_id' => $order_id);
                    $msg = __('操作成功');
                    $status = 200;
                } else {
                    $this->orderBaseModel->sql->rollBackDb();

                    $msg = __('操作失败');
                    $status = 250;
                }

            } else {
                $msg = __('操作失败');
                $status = 250;
            }

        }

        $this->render('default', $tmp, $msg, $status);

    }
    /**
     * 訂單日志
     */
    public function getOrderStateLog()
    {

        $order_id = s('order_id', '');
        $sort = array('order_state_log_id' => 'desc');
        $data = Order_StateLogModel::getInstance()->find(array('order_id' => $order_id), $sort);
        $data = array_values($data);

        $this->render('default', $data);

    }



    /**
     *  修改订单的物流信息
     */
    public function editOrderLogistics()
    {

        $data = array();
        $order_id = s('order_id', '');
        $stock_bill_id = s('stock_bill_id', '');
        $shipping_id = i('shipping_id');
        $column_row = array();
        $column_row['order_id'] = $order_id;
        $column_row['logistics_time'] = s('logistics_time', '');
        $column_row['logistics_id'] = i('logistics_id');

        $express_row = Store_ExpressLogisticsModel::getInstance()->getOne($column_row['logistics_id']);
        $column_row['logistics_name'] = $express_row['logistics_name'];

        $column_row['order_tracking_number'] = s('order_tracking_number', s('logistics_number', ''));
        $column_row['logistics_number'] = $express_row['express_pinyin'];

        $column_row['logistics_phone'] = s('logistics_phone', '');
        $column_row['logistics_contacter'] = s('logistics_contacter', '');
        $column_row['logistics_explain'] = s('logistics_explain', '');


        /* @var $Order_LogisticsModel Order_LogisticsModel */
        $Order_LogisticsModel = Order_LogisticsModel::getInstance();

        $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);

        //权限判断
        $Order_InfoModel = Order_InfoModel::getInstance();
        $rows            = $Order_InfoModel->get($order_id);
        $where = [] ;
        $where["order_id"] = $order_id;
        $orderlogisterinfo =  $Order_LogisticsModel  ->findOne($where);
        if($orderlogisterinfo ){

        }else{
            throw new Zero_Exception_Db(__('物流信息不存在!'));
        }

         $flag = true;

         $Order_LogisticsModel->sql->startTransactionDb();
         $flag1 = $Order_LogisticsModel ->edit($orderlogisterinfo["order_logistics_id"], $column_row);
         $flag =  $flag && $flag1;

         $Order_ShippingAddressModel =  Order_ShippingAddressModel::getInstance();
        $where = [] ;
        $where["order_id"] = $order_id;
        $ordershipaddinfo =  $Order_ShippingAddressModel  ->findOne($where);
        if($ordershipaddinfo){

        }else{
            throw new Zero_Exception_Db(__('发货地址不完整!'));
        }
        $Store_ShippingAddressModel = Store_ShippingAddressModel::getInstance();
        $shipping_row = $Store_ShippingAddressModel->getOne( $shipping_id );


        if($ordershipaddinfo){
            $order_shipping_row =[] ;
            $order_shipping_row['sa_name'] = $shipping_row['ss_name'];
            $order_shipping_row['sa_mobile'] = $shipping_row['ss_mobile'];
            $order_shipping_row['sa_telephone'] = $shipping_row['ss_telephone'];
            $order_shipping_row['sa_contacter'] = $shipping_row['ss_contacter'];
            $order_shipping_row['sa_province_id'] = $shipping_row['ss_province_id'];
            $order_shipping_row['sa_province'] = $shipping_row['ss_province'];
            $order_shipping_row['sa_city_id'] = $shipping_row['ss_city_id'];
            $order_shipping_row['sa_city'] = $shipping_row['ss_city'];
            $order_shipping_row['sa_county_id'] = $shipping_row['ss_county_id'];
            $order_shipping_row['sa_county'] = $shipping_row['ss_county'];
            $order_shipping_row['sa_address'] = $shipping_row['ss_address'];
            $order_shipping_row['sa_postalcode'] = $shipping_row['ss_postalcode'];
            $order_shipping_row['sa_time'] = get_datetime();
            $order_shipping_row['shipping_id'] = $shipping_id;
            $flag1 = $Order_ShippingAddressModel ->edit($orderlogisterinfo["order_id"], $order_shipping_row);
            $flag =  $flag && $flag1;

        }

          if ($flag && $this->orderBaseModel->sql->commitDb()) {


              $data = [] ;
              $data["order_id"] =$order_id ;
              $msg = __('操作成功');
              $status = 200;
          } else {
              $this->orderBaseModel->sql->rollBackDb();
              $data = [] ;
              $data["order_id"] =$order_id ;
              $msg = __('操作失败');
              $status = 250;
          }
          $this->render('default', $data, $msg, $status);
    }



    /**
     * 读取门店自提\到店核销等等
     *
     * @access public
     */
    public function doPickUp()
    {
        $order_id = r('order_id'); //订单ID
        $chain_code = s('chain_code' , s('chain_pickup_code' , s('pickup_code'))); //门店Id

        //todo 权限判断

        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_BaseModel->sql->startTransactionDb();

        $flag = $Order_BaseModel->pickUp($order_id, $chain_code);

        if ($flag !== false && $Order_BaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Order_BaseModel->sql->rollBackDb();
            $msg = __('提货操作失败，请确认提货码是否正确！');
            $status = 250;
        }

        $this->render('default', array('order_id' => $order_id), $msg, $status);
    }

    /**
     * 根据自提码查找订单
     *
     */
    public function getOrderByPickUpCode()
    {
        $chain_code = s('chain_code');

        $order_row = array();

        //todo 权限判断

        $store_id = Zero_Perm::getStoreId();
        $order_row = Order_BaseModel::getInstance()->getOrderByPickUpCode($chain_code, $store_id);

        if ($order_row) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('提货码错误');
            $status = 250;
        }

        $this->render('default', $order_row, $msg, $status);
    }

    /**
     * 获取单子面单
     *
     */
    public function sendOrderLogistics(){
        $order_id = s('order_id');
        $shipping_id  = i('shipping_id');
        $logistics_id = i('logistics_id');

        // //构造电子面单提交信息
        // $eorder = [];
        // $eorder["ShipperCode"] = "SF";
        // $eorder["OrderCode"] = "DD-230525823072523532";
        // $eorder["PayType"] = 1;
        // $eorder["ExpType"] = 1;

        // $sender = [];
        // $sender["Name"] = "李先生";
        // $sender["Mobile"] = "18888888888";
        // $sender["ProvinceName"] = "深圳市";
        // $sender["CityName"] = "深圳市";
        // $sender["ExpAreaName"] = "福田区";
        // $sender["Address"] = "赛格广场5401AB";

        // $receiver = [];
        // $receiver["Name"] = "李先生";
        // $receiver["Mobile"] = "18888888888";
        // $receiver["ProvinceName"] = "李先生";
        // $receiver["CityName"] = "深圳市";
        // $receiver["ExpAreaName"] = "福田区";
        // $receiver["Address"] = "赛格广场5401AB";

        // $commodityOne = [];
        // $commodityOne["GoodsName"] = "其他";
        // $commodity = [];
        // $commodity[] = $commodityOne;

        // $eorder["Sender"] = $sender;
        // $eorder["Receiver"] = $receiver;
        // $eorder["Commodity"] = $commodity;

        $express_row = Store_ExpressLogisticsModel::getInstance()->getOne($logistics_id);
        if( !$express_row ){
            throw new Zero_Exception_Db(__('物流信息有误!'));
        }

        $eorder = [];
        $eorder["ShipperCode"] = current(Base_ExpressModel::getInstance()->get($express_row['express_id']))['express_pinyin'];

        // $eorder["ShipperCode"] = 'SF';
        $eorder["OrderCode"]   = $order_id;
        $eorder["PayType"]     = 1;
        $eorder["ExpType"]     = 1;

        $sender = [];
        //发货地址
        $shipping_row = Store_ShippingAddressModel::getInstance()->get($shipping_id);
        if( !$shipping_row ){
            throw new Zero_Exception_Db(__('发货地址信息有误!'));
        }

        $sender_row = $shipping_row[$shipping_id];
        $sender["Name"] = $sender_row['ss_name'];
        $sender["Mobile"] = $sender_row['ss_mobile'];
        $sender["ProvinceName"] = $sender_row['ss_province'];
        $sender["CityName"] = $sender_row['ss_city'];
        $sender["ExpAreaName"] = $sender_row['ss_county'];
        $sender["Address"] = $sender_row['ss_address'];
        $sender["PostCode"] ='200000';
        //收货地址
        $delivery_row = Order_DeliveryAddressModel::getInstance()->get($order_id);
        if( !$delivery_row ){
            throw new Zero_Exception_Db(__('收货地址信息有误!'));
        }
        $receiver_row = $delivery_row[$order_id];
        $receiver = [];
        $receiver["Name"] = $receiver_row['da_name'];
        $receiver["Mobile"] = $receiver_row['da_mobile'];
        $receiver["ProvinceName"] = $receiver_row['da_province'];
        $receiver["CityName"] = $receiver_row['da_city'];
        $receiver["ExpAreaName"] = $receiver_row['da_county'];
        $receiver["Address"] = $receiver_row['da_address'];
        $receiver["PostCode"] =$receiver_row['da_postalcode'];

        $order_items = Order_ItemModel::getInstance()->find(['order_id'=>$order_id]);
        $commodity = [];
        foreach($order_items as $k=>$v ){
            $commodityOne = array();
            $commodityOne["GoodsName"] = $v["item_name"];
            $commodityOne["Goodsquantity"] = $v["order_item_quantity"];
            $commodityOne["GoodsPrice"] = $v["order_item_unit_price"];
            $commodity[] = $commodityOne;
        }

        $eorder["Sender"] = $sender;
        $eorder["Receiver"] = $receiver;
        $eorder["Commodity"] = $commodity;
        $eorder["IsReturnPrintTemplate"] = "1"; //返回电子面单模板
        $eorder["Remark"] = s('logistics_explain'); //备注
        //调用电子面单
        $jsonParam = json_encode($eorder, JSON_UNESCAPED_UNICODE);

        // $jsonParam = JSON($eorder);//兼容php5.2（含）以下
        // $e_business_id = Base_ConfigModel::getConfig('kuaidiniao_e_business_id');
        // $app_key = Base_ConfigModel::getConfig('kuaidiniao_app_key');
        
        $e_business_id = Base_ConfigModel::getConfig('kuaidiniao_e_business_id');
        $app_key = Base_ConfigModel::getConfig('kuaidiniao_app_key');

        $kdo = new Api_KdNiao($e_business_id, $app_key);



        $kdo = new Api_KdNiao();

        $jsonResult = $kdo -> createWayBillOnlineByJson($eorder);



        if( $jsonResult['ResultCode'] == 100 || $jsonResult['ResultCode'] == 106 ){
            $PrintTemplate  = array();
            // if($jsonResult["PrintTemplate"]){
            //      $PrintTemplate[] = $jsonResult["PrintTemplate"] ;
            // }
            // if($jsonResult["SubPrintTemplates"]){
            //     foreach($jsonResult["SubPrintTemplates"]  as $k=>$v){
            //         $PrintTemplate[] = $v ;
            //     }
            // }
            // $jsonResult['LogisticTemplate'] = json_encode($PrintTemplate,true);

            $LogisticCode  = array();
            $LogisticCode[] = $jsonResult["Order"]["LogisticCode"] ;
            if($jsonResult["SubOrders"]){
                $LogisticCode  = array_merge($LogisticCode,$jsonResult["SubOrders"]);
            }
            $jsonResult["Order"]["LogisticCode"] = implode(",",$LogisticCode);


            $field_row = array();
            $field_row['logistic_code'] = $jsonResult["Order"]["LogisticCode"];
            $field_row['order_code'] = $order_id;
            $field_row['shipper_code'] = $eorder["ShipperCode"];
            $field_row['pay_type'] = $eorder["PayType"];
            $field_row['exp_type'] = $eorder["PayType"];
            $field_row['sender_name'] = $eorder["Sender"]['Name'];
            $field_row['sender_mobile'] = $eorder["Sender"]['Mobile'];
            $field_row['sender_province'] = $eorder["Sender"]['ProvinceName'];
            $field_row['sender_city'] = $eorder["Sender"]['CityName'];
            $field_row['sender_area'] = $eorder["Sender"]['ExpAreaName'];
            $field_row['sender_address'] = $eorder["Sender"]['Address'];
            $field_row['receiver_name'] = $eorder["Receiver"]['Name'];
            $field_row['receiver_mobile'] = $eorder["Receiver"]['Mobile'];
            $field_row['receiver_province'] = $eorder["Receiver"]['ProvinceName'];
            $field_row['receiver_city'] = $eorder["Receiver"]['CityName'];
            $field_row['receiver_area'] = $eorder["Receiver"]['ExpAreaName'];
            $field_row['receiver_address'] = $eorder["Receiver"]["ExpAreaName"];
            $field_row['commodity'] = $eorder["Commodity"];
            $field_row['remark'] = $jsonResult["Remark"];
            $field_row["logistics_template"] =  $jsonResult["PrintTemplate"];

            $field_row['store_id'] = Zero_Perm::getStoreId();

            $flag = Store_EorderModel::getInstance()->save($field_row,true);

            $jsonResult["Order"]["EorderId"] = $flag;


            $msg = __('success');
            $status = 200;

        } else {
            $Reason = "";
            if(isset( $jsonResult["Reason"])){
              $Reason = $jsonResult["Reason"];
            }
            $msg = __('发货单生成错误'.$Reason);
            $status = 250;
        }

        $this->render('default', $jsonResult,$msg,$status);
    }

    public function logisticsRows(){
        $store_id = Zero_Perm::getStoreId();
        $data['shipper_row'] = Store_ShippingAddressModel::getInstance()->find(['store_id'=>$store_id],['ss_is_default'=>'DESC']);
        $data['express_row'] = Store_ExpressLogisticsModel::getInstance()->find(['store_id'=>$store_id,'logistics_is_enable'=>1]);

        $express_id = array_column($data['express_row'],'express_id');
        $express_data = Base_ExpressModel::getInstance()->get($express_id);
        foreach ($data['express_row'] as $key => $value) {
            $data['express_row'][$key]['express_pinyin'] = $express_data[$value['express_id']]['express_pinyin'];
        }


        $this->render('default', $data);
    }

    /**
     * @throws Exception
     * 查询物流信息
     */
    public function logisticsRowsInfo(){
        $order_id = s('order_id');
        $store_id = Zero_Perm::getStoreId();
        $data['shipper_row'] = Store_ShippingAddressModel::getInstance()->find(['store_id'=>$store_id],['ss_is_default'=>'DESC']);
        $data['express_row'] = Store_ExpressLogisticsModel::getInstance()->find(['store_id'=>$store_id,'logistics_is_enable'=>1]);

        $express_id = array_column($data['express_row'],'express_id');
        $express_data = Base_ExpressModel::getInstance()->get($express_id);
        foreach ($data['express_row'] as $key => $value) {
            $data['express_row'][$key]['express_pinyin'] = $express_data[$value['express_id']]['express_pinyin'];
        }

        // 查询一下物流信息
        $Order_LogisticsModel = Order_LogisticsModel::getInstance();
        $where = [] ;
        $where["order_id"] = $order_id;
        $logisticsinfo = $Order_LogisticsModel ->findOne($where);
        if($logisticsinfo){
            $data['order_logistics_id'] = $logisticsinfo["order_logistics_id"] ;
            $data['order_id'] = $logisticsinfo["order_id"] ;
            $data['order_tracking_number'] = $logisticsinfo["order_tracking_number"] ;
            $data['logistics_explain'] = $logisticsinfo["logistics_explain"] ;
            $data['logistics_time'] = $logisticsinfo["logistics_time"] ;
            $data['logistics_id'] = $logisticsinfo["logistics_id"] ;
            $data['logistics_name'] = $logisticsinfo["logistics_name"] ;
        }else{
            $data['order_logistics_id'] = 0 ;
            $data['order_id'] = $order_id ;
            $data['order_tracking_number'] = "" ;
            $data['logistics_explain'] = "" ;
            $data['logistics_time'] ="" ;
            $data['logistics_id'] = "" ;
            $data['logistics_name'] = "" ;
        }

        // 查询发货地址信息
        $Order_ShippingAddressModel = Order_ShippingAddressModel::getInstance();
        $where = [] ;
        $where["order_id"] = $order_id;
        $ordershioaddinfo = $Order_ShippingAddressModel ->findOne($where);
        if($ordershioaddinfo){
            $data['shipping_id'] = $ordershioaddinfo["shipping_id"];
        }else{
            $data['shipping_id'] = 0 ;
        }



        $this->render('default', $data);
    }

      /**
     * 外卖订单发货 不需要订单号1
     */
    public function deliver(){

        $data = array();

        $column_row = array();
        $order_id = s('order_id', '');
        $column_row['order_id'] = $order_id;
        $column_row['logistics_phone'] = s('logistics_phone', '');
        $column_row['logistics_contacter'] = s('logistics_contacter', '');
        $column_row['logistics_explain'] = s('logistics_explain', '');

        $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);


        //权限判断
        $user_id         = Zero_Perm::getUserId();
        $store_id        = Zero_Perm::getStoreId();
        $chain_id        = Zero_Perm::getChainId();
        $Order_InfoModel = Order_InfoModel::getInstance();
        $rows            = $Order_InfoModel->get($order_id);


        $rs_row   = array();
        //查询订单状态 是否是超时取消订单
        if($order_base_row['order_state_id'] == StateCode::ORDER_STATE_CANCEL && $rows['order_state_id'] == StateCode::ORDER_STATE_CANCEL){
            $flag = false;
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('订单因超时已取消!'));
            }
        }

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {

            $this->orderBaseModel->sql->startTransactionDb();

            /* @var $Order_LogisticsModel Order_LogisticsModel */
            $Order_LogisticsModel = Order_LogisticsModel::getInstance();

            $flag = $Order_LogisticsModel->save($column_row);
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('订单发货失败!'));
            }


            $flag = $Order_InfoModel->edit($order_id, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED));
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('确认备货失败!'));
            }

            $flag = $this->orderBaseModel->edit($order_id, array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED ));

            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('确认备货失败!'));
            }


            if ($flag && $this->orderBaseModel->sql->commitDb()) {

                // 添加发货通知
                $message_id = 'order_complete_shipping';
                $args = array(
                    'order_id' => $order_id,
                );
                Message_TemplateModel::getInstance()->sendNoticeMsg($order_base_row['buyer_user_id'], 0, $message_id, $args);
                $data = array('stock_bill_id'=>$stock_bill_id, 'order_id'=>$order_id);
                $msg = __('操作成功');
                $status = 200;
            } else {
                $this->orderBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }


    public function orderDelivery(){

        $order_id = s('order_id');

        if(empty($order_id)){
            $data    = array();
            $msg     = "订单信息不存在";
            $status  = 250 ;
            return  $this->render('default', $data, $msg, $status);
        }

        $Order_LogisticsModel = Order_LogisticsModel::getInstance();
        $order_base = Order_BaseModel::getInstance()->getOne($order_id);

        $logisticsList = array();
       /* if($order_base['order_source_flag'] == 2){
            $logisticsList = WY_WYOrderSkuModel::getInstance()->getSkuExpressList($order_id);
        }
        else*/
        {
            $where = array();
            $where["order_id"] = $order_id ;
            $order = array();
            $order["logistics_time"] =  "DESC" ;
            
            $order_logistics_rows  =  $Order_LogisticsModel ->find($where,$order);
            $order_logistics_list = array();
            if($order_logistics_rows){
                foreach($order_logistics_rows as  $k=>$v){
                    $items = array();
                    $items["express_name"]              = $v["logistics_name"] ;
                    $items["order_tracking_number"]     = $v["order_tracking_number"] ;
                    $items["order_id"]                  = $v["order_id"] ;
                    $order_logistics_list[]             = $items ;
                    //break ;
                }
            }
        }

        $data  = array();
        $data["logisticsList"] = $order_logistics_list ;
        
        $this->render('default', $data);

    }


    
    // 审核订单的资料信息
    public function verifyOrderBaseInfo(){
        $store_id = Zero_Perm::getStoreId();

        $Order_BaseModel = new Order_BaseModel();
        $Order_InfoModel = new Order_InfoModel();
        $Order_ItemModel = new Order_ItemModel();
        $Consume_TradeModel = new Consume_TradeModel();

        $order_id = s("order_id");

        $where = array();
        $where["order_id"] = $order_id ;
        $orderInfo = $Order_InfoModel -> findOne($where);

        $data = array();
        if($orderInfo){
            $data = $orderInfo ;
        }
        $this->render('default', $data);
    }





     /**
     * 审核订单功能
     */
    public function  verifyOrderStatus()
    {

       
        $Order_BaseModel = new Order_BaseModel();
        $Order_InfoModel = new Order_InfoModel();
        $Order_ItemModel = new Order_ItemModel();
        $Consume_TradeModel = new Consume_TradeModel();



        $data = array();

        $column_row = array();
        $order_id = s('order_id');
        $product_verify_id = s('product_verify_id');
        $review_note = s('review_note');   //备注

        // 验证数据信息
        if($order_id){

        }else{

         throw new Exception(__('订单号不存在'));
          return false ;
        }

      

        $where = array();
        $where["order_id"] = $order_id ;
        $info = $Order_InfoModel -> findOne($where);
        $order_state_id = $info["order_state_id"];

        if($order_state_id == StateCode::ORDER_STATE_WAIT_REVIEW){
          
        }else{
            throw new Exception(__('无效的订单,已经审核'));
            return false ;
        }


        $order_id_row       = explode(',', $order_id);
        $Consume_TradeModel = new Consume_TradeModel();
        $trade_rows         = $Consume_TradeModel->find(array('order_id' => $order_id_row));

        foreach( $trade_rows as $k=>$v){
            
            $orderid = $v["order_id"] ;
            if($orderid == $order_id){
               $trade_rows[$k]["payment_type_id"] = $info["payment_type_id"] ;
            }
        }
        
        //开启事务
        $Consume_TradeModel->sql->startTransactionDb();
        

        if($product_verify_id == "3001"){
            // 如果是审核通过
            $flag = $Consume_TradeModel->processOfflinePay($trade_rows);

            // 
            $filerow = array();
            $filerow["order_is_review"] = "1"; // 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
            $filerow["review_note"] = $review_note ;
            $filerow["review_time"] = date("Y-m-d h:i:s");
            $flag1 = $Order_InfoModel ->edit($order_id, $filerow);
            $flag = $flag && $flag1;

        }else{
            // 审核没通过，恢复成待付款状态
            $flag = true ;
            $filerow = array();
            $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_PAY; // 订单待支付
            $filerow["order_is_paid"] = StateCode::ORDER_PAID_STATE_NO; // 为付款
            $filerow["order_is_review"] = "2"; // 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
            $filerow["payment_type_id"] = 0 ; // 线下付款
            $filerow["review_note"] = $review_note ;
            $filerow["offpay_info"] = array() ;
            $filerow["payment_time"] = "0000-00-00 00-00-00";
            $filerow["review_time"] = date("Y-m-d h:i:s");
            $flag1 = $Order_InfoModel ->edit($order_id, $filerow);
            $flag = $flag && $flag1;

            $filerow = array();
            $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_PAY; // 订单待支付
            $flag1 = $Order_BaseModel ->edit($order_id, $filerow);
            $flag = $flag && $flag1;

            $where = array();
            $where["order_id"] =$order_id; 

            $consuleinfo = $Consume_TradeModel -> find($where);
            $consume_trade_ids = array_column($consuleinfo,"consume_trade_id");

            $filerow = array();
            $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_PAY; // 2011-待订单审核  已经付款 待审核
            $filerow["trade_is_paid"] = StateCode::ORDER_PAID_STATE_NO;
            $flag1 = $Consume_TradeModel ->edit($consume_trade_ids, $filerow);
            $flag = $flag && $flag1;
        }

        //重新加载数据
        if ($flag && $Consume_TradeModel->sql->commitDb())
       {
            $msg = __('操作成功');
            $status = 200;    
        }else
        {
             $msg = __('操作失败');
            $status = 250;
            //错误，则在线支付
            $Consume_TradeModel->sql->rollBackDb();
        }
        
        $where = array();
        $where["order_id"] = $order_id ;
        $info = $Order_InfoModel -> findOne($where);


        $data = array();
        $data = $info ;

        $this->render('default', $data, $msg, $status);
    }

    //导出供货商
    public function member()
    {
        $orders_row = json_decode(s('order_ids'), true);   //订单编号数组
        ob_end_clean();
        ob_start();

        $PHPExcel = new PHPExcel();
        $title = '订单批量导入发货模版';
        $PHPExcel->setActiveSheetIndex(0);
        $PHPExcel->getActiveSheet()->setTitle("$title");
        $PHPExcel->getActiveSheet()->setCellValue('A1', "$title"); //填入表头主标题

        //填入表头副标题
        $str = "模版数据填写注意事项：\r\n" . "1、物流单号不能留空、快递公司id不填则使用默认地址、发货地址id不填同样使用默认地址，导入条数最多为500条!请不要修改列名,否则数据将无法导入!";
        $PHPExcel->getActiveSheet()->setCellValue('A2', $str);
        $PHPExcel->getActiveSheet()->getStyle('A2')->getAlignment()->setWrapText(true);

        //合并表头单元格
        $PHPExcel->getActiveSheet()->mergeCells('A1:E1');
        $PHPExcel->getActiveSheet()->getStyle('A1')->applyFromArray(
            array(
                'font' => array(
                    'bold' => true
                ),
                'alignment' => array(
                    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
                )
            )
        );
        $PHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $PHPExcel->getActiveSheet()->mergeCells('A2:E2');

        //设置表头行高
        $PHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(40);
        $PHPExcel->getActiveSheet()->getRowDimension(2)->setRowHeight(60);
        $PHPExcel->getActiveSheet()->getRowDimension(3)->setRowHeight(30);

        //设置表头字体
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setName('黑体');
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(20);
        $PHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $PHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setName('宋体');
        $PHPExcel->getActiveSheet()->getStyle('A2')->getFont()->setSize(14);
        $PHPExcel->getActiveSheet()->getStyle('A3:E3')->getFont()->setBold(true);
        $PHPExcel->getActiveSheet()->getStyle('A3:E3')->getFont()->setColor(new PHPExcel_Style_Color(PHPExcel_Style_Color::COLOR_RED));
        //$PHPExcel->getActiveSheet()->getStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $PHPExcel->setActiveSheetIndex(0)->getStyle('A3:E3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        //设置单元格边框
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    //'style' => PHPExcel_Style_Border::BORDER_THICK,//边框是粗的
                    'style' => PHPExcel_Style_Border::BORDER_THIN,//细边框
                    //'color' => array('argb' => 'FFFF0000'),
                ),
            ),
        );

        //表格宽度
        $PHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);  //订单编号
        $PHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);  //物流编号
        $PHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);  //物流公司
        $PHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);  //物流公司
        $PHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(50);  //物流备注

        //表格标题
        $PHPExcel->getActiveSheet()->setCellValue('A3', '订单编号(*)');
        $PHPExcel->getActiveSheet()->setCellValue('B3', '物流单号(*)');
        $PHPExcel->getActiveSheet()->setCellValue('C3', '物流公司名称');
        $PHPExcel->getActiveSheet()->setCellValue('D3', '发货地址ID');
        $PHPExcel->getActiveSheet()->setCellValue('E3', '物流备注');


        for ($i = 4; $i < count($orders_row) + 4; $i++) {
            $PHPExcel->getActiveSheet()->setCellValue("A" . $i, $orders_row[$i - 4]);
        }

        $savePath = ROOT_PATH . '/shop_admin/data/excel/';
        $name = date('Ymd'). "批量导入订单发货模板.xls";
        $filename = $savePath . $name;

        $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');
        $objWriter->save($filename);
        $data['filepath'] = Zero_Registry::get('base_url') . '/shop_admin/data/excel/' . $name;

        $this->render('default', $data);
    }

    /**
     * 商家确认付款 ,
     * 应于货到付款的状态信息
     */
    public  function   confirmPayManage(){


        $Order_BaseModel = new Order_BaseModel();
        $Order_InfoModel = new Order_InfoModel();
        $Order_ItemModel = new Order_ItemModel();
        $Consume_TradeModel = new Consume_TradeModel();

        $data = array();
        $order_id = s('order_id');
        // 验证数据信息
        if($order_id){

        }else{

            throw new Exception(__('订单号不存在'));
            return false ;
        }

        $store_id        = Zero_Perm::getStoreId();
        $where = array();
        $where["order_id"] = $order_id ;
        $where["store_id"] = $store_id ;
        $info = $Order_InfoModel -> findOne($where);
        if(!$info){
            throw new Exception(__('无效的订单'));
            return false ;
        }
        $order_is_paid = $info["order_is_paid"] ;
        if($order_is_paid == StateCode::ORDER_PAID_STATE_YES){
            throw new Exception(__('订单已经付款'));
            return false ;
        }
        $flag = true ;
        //开启事务
        $Consume_TradeModel->sql->startTransactionDb();

        $filerow = array();
        $filerow["order_is_review"] = "1"; // 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
        $filerow["review_note"] = "货到付款审核通过" ;
        $filerow["review_time"] = date("Y-m-d h:i:s");
        $filerow["order_is_paid"] = StateCode::ORDER_PAID_STATE_YES; // 为付款
        $filerow["payment_type_id"] = 1301 ; // 货到付款
        $filerow["payment_time"] = date("Y-m-d h:i:s");
        $filerow["can_settlemented"] = 0 ; // 货到付款
        $filerow["order_is_settlemented"] = 1 ; // 已经结算
        $filerow["order_settlement_time"] =  date("Y-m-d h:i:s"); // 已经结算

        $flag1 = $Order_InfoModel ->edit($order_id, $filerow);
        $flag = $flag && $flag1;

        $where = array();
        $where["order_id"] =$order_id;
        $consuleinfo = $Consume_TradeModel -> find($where);
        $consume_trade_ids = array_column($consuleinfo,"consume_trade_id");

        $filerow = array();
        $filerow["trade_is_paid"] = StateCode::ORDER_PAID_STATE_YES;
        $flag1 = $Consume_TradeModel ->edit($consume_trade_ids, $filerow);
        $flag = $flag && $flag1;

        //重新加载数据
        if ($flag && $Consume_TradeModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }else
        {
            $msg = __('操作失败');
            $status = 250;
            //错误，则在线支付
            $Consume_TradeModel->sql->rollBackDb();
        }

        $where = array();
        $where["order_id"] = $order_id ;
        $info = $Order_InfoModel -> findOne($where);

        // 付款状态
        $order_is_paidlabel="";
        $order_is_paid =  $info['order_is_paid'];
        if($order_is_paid == "3010"){
            $order_is_paidlabel="未付款";
        }elseif($order_is_paid == "3011"){
            $order_is_paidlabel="付款待审核";
        }elseif($order_is_paid == "3012"){
            $order_is_paidlabel="部分付款";
        }elseif($order_is_paid == "3013"){
            $order_is_paidlabel="已付款";
        }
        //货到付款
        if($info['payment_type_id'] == "1301"){
            $order_is_paidlabel .="【货到付款】";
        }
        $info['order_is_paidlabel'] = $order_is_paidlabel ;

        $data = array();
        $data = $info ;
        $this->render('default', $data, $msg, $status);


    }









}
