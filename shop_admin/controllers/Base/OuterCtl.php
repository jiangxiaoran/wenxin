<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 用户等级控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-24, Javi
 * @request int $user_level_id 
 * @request string $user_level_name 等级名称
 * @request int $user_level_exp 条件-经验值
 * @request string $user_level_logo LOGO
 * @request int $user_level_validity 有效期-会员有效期1年， 0:永久有效  1年后扣除4000成长值，根据剩余成长值重新计算级别
 * @request int $user_level_exp_reduction 年费
 * @request int $user_level_annual_fee 年费
 * @request float $user_level_rate 折扣率
 * @request string $user_level_privilege 权益-参加rights功能-独立表实现
 * @request string $user_level_time 创建时间
 */
class Base_OuterCtl extends AdminController
{
    /**
     * 用户等级首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户等级管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    /**
     * 外部渠道列表
     */
    public function getExternalChannelList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数

        $sort = grid_sort();

        $column = array();

        if($name = s('channel_name'))
        {
            $column['channel_name:LIKE'] = "%".$name."%";
        }

        $column['is_delete'] = 0;

        $data = Base_ExternalChannelModel::getInstance()->getLists($column, $sort, $page, $rows);
        if($data['items']){
            $user_level_id_row = array_column_unique($data['items'],'user_level_id');
            $user_level_rows   = Base_UserLevelModel::getInstance()->get($user_level_id_row);

            $channel_ids        = array_column($data['items'],'channel_id');
            $user_base_rows     = User_BaseModel::getInstance()->find(array('admin_channel_id'=>$channel_ids));
            $admin_channel_rows = array_column($user_base_rows,'user_account','admin_channel_id');

            foreach($data['items'] as $key=>$value){
                $data['items'][$key]['user_level_name']    = $value['user_level_id']?$user_level_rows[$value['user_level_id']]['user_level_name']:"";
                $data['items'][$key]['admin_channel_name'] = empty($admin_channel_rows)?"":$admin_channel_rows[$value['channel_id']];
            }
        }

        $this->render('default', $data);
    }


    /**
     * 保存外部渠道
     */
    public function saveExternalChannel()
    {
        $channel_id      = i('channel_id');
        $user_level_id   = i('user_level_id');
        $channel_name    = s('channel_name');
        $channel_code    = s('channel_code');
        $channel_logo_image    = s('channel_logo_image');

        if($channel_name == "")
        {
            throw new Exception("请填写渠道名称");
        }

        if($channel_code == "")
        {
            throw new Exception("请填写渠道编码");
        }

        if($channel_logo_image == "")
        {
            throw new Exception("请上传渠道专属logo");
        }

        // 物业集成：渠道编码唯一性（独立服务，失败则拒绝保存）
        $propQr = ROOT_PATH . '/shop/modules/property/services/PropertyChannelQrService.php';
        if (is_file($propQr))
        {
            require_once ROOT_PATH . '/shop/modules/property/lib/PropertyDb.php';
            require_once $propQr;
            PropertyChannelQrService::assertChannelCodeUnique($channel_code, $channel_id);
        }

        $save_data = array();
        if($channel_id)
        {
            $save_data['channel_id'] = $channel_id;
        }
        else
        {
            $save_data['create_time']  = get_datetime();
        }
        $save_data['user_level_id'] = $user_level_id;
        $save_data['channel_name']  = $channel_name;
        $save_data['channel_code']  = $channel_code;
        $save_data['channel_logo_image']  = $channel_logo_image;
        $save_data['update_time']   = get_datetime();

        $flag = Base_ExternalChannelModel::getInstance()->save($save_data,true);

        if ($flag === false)
        {
            $msg = __('操作失败');
            $status = 250;
        }
        else
        {
            $msg = __('操作成功');
            $status = 200;
        }

        $data = Base_ExternalChannelModel::getInstance()->getOne($flag);
        if($data['user_level_id']){
            $user_level_row = Base_UserLevelModel::getInstance()->getOne($data['user_level_id']);
            $data['user_level_name'] = $user_level_row['user_level_name'];
        }else{
            $data['user_level_name'] = "";
        }


        $this->render('default', $data,$msg,$status);
    }

    /**
     * 删除外部渠道
     */
    public function removeExternalChannel()
    {
        $channel_id   = i('id');

        $flag = Base_ExternalChannelModel::getInstance()->edit($channel_id,array('is_delete'=>1),true);

        if ($flag === false)
        {
            $msg = __('操作失败');
            $status = 250;
        }
        else
        {
            $msg = __('操作成功');
            $status = 200;
        }

        $data = Base_ExternalChannelModel::getInstance()->getOne($flag);

        $this->render('default', $data,$msg,$status);
    }


    /**
     * 外部渠道列表
     */
    public function getChannelUserList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $data = array('items'=>array());
        $column_data = array();

        $user_id = Zero_Perm::getUserId();
        $user_row = Zero_Perm::getUserRow();
        $user_admin_channel_id = $user_row['admin_channel_id'];

        $column_data['channel_id'] =  $user_admin_channel_id;

        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }

        if($user_certificationi=i("user_certification"))
        {
            $column_data['user_certification'] =  $user_certificationi;
        }
        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;

        }

        if ($user_level_id= i('user_level_id'))
        {
            if($user_level_id > 0){
                $column_data['user_level_id'] =  $user_level_id;
            }
        }

        if ($channel_id= i('channel_id'))
        {
            if($channel_id > 0){
                $column_data['channel_id'] =  $channel_id;
            }
        }

        $start_datetime = s("start_datetime");
        $reg_column = [] ;
        if($start_datetime!="undefined" && $start_datetime){
            $reg_column['user_reg_time:>='] = $start_datetime ;
        }
        $end_datetime = s("end_datetime");
        if($end_datetime!="undefined" && $end_datetime){
            $reg_column['user_reg_time:<='] = $end_datetime ;
        }
        if($reg_column){
            $reguserList = User_LoginModel::getInstance()->getInfoBySql($reg_column);
            if($reguserList){
                $user_ids = array_column( $reguserList,"user_id");
                $column_data['user_id'] =  $user_ids;
            }else{
                $column_data['user_id'] = [0];
            }
        }


        if( $user_id = i('user_id') ){
            if($column_data['user_id']){
            }else{
                $column_data['user_id'] =[] ;
            }
            array_push($column_data['user_id'],$user_id);
        }



        $data =  User_InfoModel::getInstance()->getLists($column_data, $sort, $page, $rows);
        $data['column_data'] = $column_data;


        $data = User_InfoModel::getInstance()->fixUserResource( $data );


        $this->render('user', $data);
    }


    /*订单列表*/
    public function getChannelOrderList(){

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

        $user_row = Zero_Perm::getUserRow();
        $user_admin_channel_id = $user_row['admin_channel_id'];
        $column_row['channel_id'] =  $user_admin_channel_id;


        if($order_state_id == 2030){
            // 退款的订单屏蔽掉
            $where = [] ;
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


        $data = Order_BaseModel::getInstance()->getLists($column_row, ['order_time'=>'desc'], $page, $rows);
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
            $canShipping = Order_BaseModel::getInstance()->canShipping($val['order_id'],$val['order_state_id']);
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

        //$data['order_total_amount'] = Order_BaseModel::getInstance()->getFieldSum('order_payment_amount',$column_row);

        $this->render('default', $data);
    }

    public function orderCal(){

        $column_row = array();
        $column_row_return = array();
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
            $column_row_return['order_id:LIKE'] = '%'. $order_id.'%';
        }


        if( $buyer_user_name = s('buyer_user_name') ){
            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $buyer_user_name . '%']);
            $column_row['buyer_user_id'] = array_column($user,'user_id');
            $column_row_return['buyer_user_id'] = array_column($user,'user_id');
        }

        if( $store_name = s('store_name') ){
            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');
            $column_row_return['store_id'] = array_column($store,'store_id');
        }



        if($start_datetime = s('start_datetime')){
            $column_row['order_time:>='] = $start_datetime;
            $column_row_return['return_finish_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['order_time:<='] = $end_datetime;
            $column_row_return['return_finish_time:<='] = $end_datetime;
        }

        //权限判断

        $data = array();

        $user_row = Zero_Perm::getUserRow();
        $user_admin_channel_id = $user_row['admin_channel_id'];
        $column_row['channel_id'] =  $user_admin_channel_id;
        $column_row_return['channel_id'] =  $user_admin_channel_id;


        if($order_state_id == 2030){
            // 退款的订单屏蔽掉
            $where = [] ;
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

        $data["column_row"] = $column_row ;


        $data['order_total_amount'] = Order_BaseModel::getInstance()->getFieldSum('order_payment_amount',$column_row);


        //退款总额
        $column_row_return['return_state_id'] = 3125;
        $data['order_refund_total_amount'] = Order_ReturnModel::getInstance()->getFieldSum('return_refund_amount',$column_row_return);



        $this->render('default', $data);

    }

    /*订单物流*/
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


    /*退款列表*/
    public function getReturnList()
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

        $user_row = Zero_Perm::getUserRow();
        $user_admin_channel_id = $user_row['admin_channel_id'];
        $column_row['channel_id'] =  $user_admin_channel_id;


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

        $data = Order_ReturnModel::getInstance()->getLists($column_row, $sort, $page, $rows);



        $this->render('default', $data);
    }

    /**
    退款详情
     */
    public function returnDetail()
    {
        $return_id = s('return_id'); //退货记录ID ","分割

        $row = Order_ReturnModel::getInstance()->getReturnDetail($return_id);


        $user_row = Zero_Perm::getUserRow();
        $channel_id = $user_row['admin_channel_id'];

        if($row['channel_id'] != $channel_id){
            $this->render('default', array(),'权限不足',250);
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
     * 会员积分日志列表数据
     *
     * @access public
     */
    public function userPointsHistory()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $user_id = i('user_id');

        $column_row['user_id'] = $user_id;


        $data = User_PointsHistoryModel::getInstance()->getLists($column_row, array(), $page, $rows);
        $data = User_PointsHistoryModel::getInstance()->fixUser( $data );

        $data['cond'] = $column_row;
        $this->render('default', $data);
    }

    

}
