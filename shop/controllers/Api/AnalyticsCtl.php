<?php

class Api_AnalyticsCtl extends Api_Controller
{

    /**
     * 统计列表
     *
     * @access public
     */
    // public function dashboardPlantform()
    // {
    //     $data = array();

    //     $data['user_num'] = User_BaseModel::getInstance()->getUserNum();
    //     $data['store_num'] = Store_BaseModel::getInstance()->getStoreNum();
    //     $data['order_day_num'] = Order_BaseModel::getInstance()->getOrderNum(null, null, true);
    //     $data['product_num'] = Product_BaseModel::getInstance()->getProductNum(null, null, false);
    //     $plantform_resource_row = Plantform_ResourceModel::getInstance()->getOne(DATA_ID);
    //     $data['plantform_commission_fee'] = $plantform_resource_row['plantform_commission_fee'];

    //     $admin_user_id = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
    //     $data['notice'] = User_MessageModel::getInstance()->getNotice($admin_user_id);

    //     //授权信息
    //     $data['licence_row'] = array();
    //     $licence_file = LIB_PATH . '/data/licence/licence.lic';
    //     $public_file = LIB_PATH . '/data/licence/public.pem';

    //     //本地检测, 为正常企业使用
    //     if (is_file($licence_file) && is_file($public_file))
    //     {
    //         $lic              = new Zero_Licence();
    //         $licence_data_row = $lic->getLicenceData($licence_file, $public_file);

    //         $runtime_row = array();

    //         if (isset($_SERVER['HTTP_HOST']))
    //         {
    //             try
    //             {
    //                 $dn     = Zero_Utils_Domain::detect($_SERVER['HTTP_HOST']);
    //                 $f_tlds = $dn->getFeildTopLevelDomains();
    //                 array_unshift($f_tlds, $dn->getFeildDomainName());

    //                 $runtime_row['host'] = implode('', $f_tlds);
    //             }
    //             catch (Zero_Utils_DomainException $e)
    //             {
    //                 $runtime_row['host'] = '127.0.0.1';
    //             }
    //         }
    //         else
    //         {
    //             $runtime_row['host'] = '127.0.0.1';
    //         }

    //         $flag = $lic->checkAllData($licence_data_row, $runtime_row);
    //         $licence_data_row['pass'] = $flag;
    //         $data['licence_row'] = $licence_data_row;
    //     }

    //     $this->render('default', $data);
    // }


    public function dashboardPlantform()
    {

        $data = array();

        $Store_BaseModel = Store_BaseModel::getInstance();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_ItemModel = Order_ItemModel::getInstance();
        $Order_SettlementModel = Order_SettlementModel::getInstance(); 
        $Product_BaseModel = Product_BaseModel::getInstance();
        $User_MessageModel = User_MessageModel::getInstance();
        $Consume_WithdrawModel = Consume_WithdrawModel::getInstance();
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
        $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
        $User_LoginModel = User_LoginModel::getInstance();
        $Product_AskBaseModel = Product_AskBaseModel::getInstance();
        $Product_IndexModel = new Product_IndexModel();
        $Order_ReturnModel = new Order_ReturnModel();


        // $data['user_num'] = User_BaseModel::getInstance()->getUserNum();
        // $data['store_num'] = Store_BaseModel::getInstance()->getStoreNum();
        // $data['order_day_num'] = Order_BaseModel::getInstance()->getOrderNum(null, null, true);
        // $data['product_num'] = Product_BaseModel::getInstance()->getProductNum(null, null, false);
        // $plantform_resource_row = Plantform_ResourceModel::getInstance()->getOne(DATA_ID);
        // $data['plantform_commission_fee'] = $plantform_resource_row['plantform_commission_fee'];

        // $admin_user_id = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
        // $data['notice'] = User_MessageModel::getInstance()->getNotice($admin_user_id);

        //加载页面时首先渲染默认数据

        //1.运营数据 全平台 今日
        
        $data['statistics']['store_num'] = $Store_BaseModel->getNum(['store_time:>='=>get_date()]);
        $data['statistics']['product_num'] = $Product_BaseModel->getNum(['product_add_time:>='=>get_date()]);
        $data['statistics']['order_num'] = $Order_BaseModel->getNum(['order_time:>='=>get_date()]);
        $data['statistics']['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date()]);
        $where = [] ;
        $where["order_time:>="] = get_date() ;

        $orderstatuslist = [] ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_PAID ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_PICKING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_SHIPPED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_RECEIVED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_FINISH ;
        $where["order_state_id"] =  $orderstatuslist;

        $order_amount = $Order_BaseModel->find($where);
        $data['statistics']['order_amount'] = array_sum(array_column($order_amount,'order_payment_amount'));
        $data['statistics']['settle_num'] = $Order_SettlementModel->getWaitSettleSumByWhere(['os_datetime:>='=>get_date()]);
        $data['statistics']['order_return'] = $Order_ReturnModel->getNum(['return_add_time:>='=>get_date()]);
        $return_order_amount = $Order_ReturnModel->find(['return_add_time:>='=>get_date(),'return_state_id'=>StateCode::RETURN_PROCESS_FINISH]);
        $data['statistics']['return_order_amount'] = array_sum(array_column($return_order_amount,'return_refund_amount'));
        //今日待结算金额
        //$data['statistics']['settle_sum'] = $Order_SettlementModel->getSum([]);

        //昨日
        $data['yestertoday']['order_num'] = $Order_BaseModel->getNum(['order_time:>='=>get_date(strtotime('-1 days'))]);
        $data['statistics']['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date()]);
        $order_amount = $Order_BaseModel->find(['order_time:>='=>get_date(strtotime('-1 days')),'order_state_id:>='=>StateCode::ORDER_STATE_WAIT_PAID,'order_state_id:<='=>StateCode::ORDER_STATE_CANCEL]);
        $data['yestertoday']['order_amount'] = array_sum(array_column($order_amount,'order_payment_amount'));
        $data['yestertoday']['order_return'] = $Order_ReturnModel->getNum(['return_add_time:>='=>get_date(strtotime('-1 days'))]);
        $return_order_amount = $Order_ReturnModel->find(['return_add_time:>='=>get_date(strtotime('-1 days')),'return_state_id'=>StateCode::RETURN_PROCESS_FINISH]);
        $data['yestertoday']['return_order_amount'] = array_sum(array_column($return_order_amount,'return_refund_amount'));

        //比较昨日上升或者下降
        $data['bai']['order_num'] = ($data['statistics']['order_num']- $data['yestertoday']['order_num'])/ $data['yestertoday']['order_num'];
        $data['bai']['order_amount'] =($data['statistics']['order_amount']- $data['yestertoday']['order_amount'])/ $data['yestertoday']['order_amount'];
        $data['bai']['order_return']=($data['statistics']['order_return']- $data['yestertoday']['order_return'])/ $data['yestertoday']['order_return'];
        $data['bai']['return_order_amount']=($data['statistics']['return_order_amount']- $data['yestertoday']['return_order_amount'])/ $data['yestertoday']['return_order_amount'];

        //交易总额
        $order_payment_amount_rows = Order_BaseModel::getInstance()->getInfoBySql(array('order_state_id:>'=>2010,'order_state_id:<'=>2070));
        $data['zong']['order_payment_amount_sum'] = array_sum(array_column($order_payment_amount_rows,'order_payment_amount'));
        
        //退款总额
        $return_order_payment_amount_rows = Order_ReturnModel::getInstance()->getInfoBySql(array('return_state_id'=>3125));
        $data['zong']['return_order_payment_amount_sum'] = array_sum(array_column($return_order_payment_amount_rows,'return_refund_amount'));

        //提现总额
        $withdraw_rows = Consume_WithdrawModel::getInstance()->getInfoBySql(array('withdraw_state'=>1));
        $data['zong']['withdraw_amount_sum'] = array_sum(array_column($withdraw_rows,'withdraw_amount'));

        //总会员数
        $User_BaseModel = new User_BaseModel();
        $data['zong']['user_num'] = $User_BaseModel->getNum();
        //本月新增会员数
        $year = date('Y');
        $month = date('m');
        $date = $year.'-'.$month.'-01 00:00:00';
        $data['zong']['new_user_num'] = $User_LoginModel->getNum(array('user_reg_time:>='=>$date));

        //总订单数
        $data['zong']['order_num'] = Order_InfoModel::getInstance()->getNum();
        //本月新增订单
        $data['zong']['new_order_num'] = Order_BaseModel::getInstance()->getNum(array('order_time:>='=>$date));

         //总退单数
        $data['zong']['return_order_num'] = Order_ReturnModel::getInstance()->getNum();
        //本月新增订单
        $data['zong']['new_return_order_num'] = Order_ReturnModel::getInstance()->getNum(array('return_add_time:>='=>$date));

        //本月新增提现金额
        $new_withdraw_rows = Consume_WithdrawModel::getInstance()->getInfoBySql(array('withdraw_state'=>1,'withdraw_time:>='=>$date));
        $data['zong']['new_withdraw_amount_sum'] = array_sum(array_column($new_withdraw_rows,'withdraw_amount'));
        //2 待处理数据
        $data['delay']['store_num'] = $Store_BaseModel->getNum(['store_state_id'=>StateCode::STORE_STATE_WAIT_VERIFY]);
        $data['delay']['product_num'] = $Product_IndexModel->getNum(['product_verify_id'=>StateCode::PRODUCT_VERIFY_WAITING]);
        $data['delay']['order_num'] = $Product_AskBaseModel -> countNumsByWhere();
        $data['delay']['settle_num'] = $Order_SettlementModel->getNum(['os_state'=>2]);
        $data['delay']['withdraw_num'] =  $Consume_WithdrawModel->countWaitVeriyNumBy();
        $data['delay']['activity_num'] =  $Order_BaseModel -> countWaitShippedNumBy()   ;// 待发货的数量统计信息

        // //3.销量数据
        $sql = 'SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE order_item_time >= "'.get_date().' AND order_item_time < '.get_date(strtotime('+1 days')).'" GROUP BY store_id ORDER BY order_item_nums DESC LIMIT 0 ,10';

        $rows = $Order_ItemModel->sql->getAll($sql);
        $store_id = array_column($rows, 'store_id');
        $store_rows = $Store_BaseModel->get( $store_id );
        // $store_analytics = $Store_AnalyticsModel->get( $store_id );

        $Product_BaseModel = Product_BaseModel::getInstance();
        $User_FavoritesStoreModel = User_FavoritesStoreModel::getInstance();
        foreach ($rows as $key => $row ) {
            $rows[$key] = array_merge($row,$store_rows[$row['store_id']]);
            $rows[$key]['store_product_num'] = $Product_BaseModel->getNum(['store_id'=>$row['store_id']]);
            $rows[$key]['store_favorite_num'] = $User_FavoritesStoreModel->getNum(['store_id'=>$row['store_id']]);
        }

        $data['sales']['store']   = $rows;
        // $data['sales']['product'] = $Product_AnalyticsModel->getLists([],['product_sale_num'=>'DESC'],1,10)['items'];

        //4.订单数量
        $data['orders']['num'] = $this->fixAnalyticsData($Order_BaseModel->find(['order_time:>='=>get_date()]),1,'order_time');
        // $data['orders']['sum'] = $this->fixAnalyticsData($Order_BaseModel->find(['order_time:>='=>get_date()]),'order_time','order_payment_amount');

        //5.会员数据
        $data['users']['num'] = $this->fixAnalyticsData($User_LoginModel->find(['user_reg_time:>='=>get_date()]),1,'user_reg_time');
        $data['users']['week_num']= User_LoginModel::getInstance()->getNum(array('user_reg_time:>='=>get_date(strtotime('-1 week'))));
        $start = date('Y-m-01 00:00:00');
        $data['users']['month_num']= User_LoginModel::getInstance()->getNum(array('user_reg_time:>='=>$start));
        //销售额
        $Base_ProductCategoryModel = new  Base_ProductCategoryModel();
        $Order_ItemModel = new Order_ItemModel();
        $category_row = $Base_ProductCategoryModel->find(array('category_parent_id'=>0));
        // $category_ids = array_column($category_row,'category_id');
        $data['category_name'] = array_column($category_row,'category_name');
        $data['zong']['store_num'] = $Store_BaseModel->getNum(array('store_state_id'=>3220));
        $data['money'] = array();
        $i = 0;
        foreach ($category_row as $key => $value) {
            if($i==7){
                break;
            }
            $sub_category_row = $Base_ProductCategoryModel->find(array('category_parent_id'=>$value['category_id']));
            $sub_category_ids = array_column($sub_category_row,'category_id');
            $sub_category_ids[] = $value['category_id']; 
            $order_item_row = $Order_ItemModel->find(array('category_id'=>$sub_category_ids,'order_item_time:>='=>get_date()));
            $data['money'][$key]['name'] = $value['category_name'];
            $data['money'][$key]['value'] = 0; 
            foreach ($order_item_row as $k => $v) {
                $data['money'][$key]['value'] += $v['order_item_unit_price']*$v['order_item_quantity'];
            }
            $data['category_name_row'][] = $value['category_name'];

            $i++;
        }
        foreach ($data['money'] as $key => $value) {
            $data['category_money_sum'] += $value['value'];
        }

        // //授权信息
        // $data['licence_row'] = array();
        // $licence_file = LIB_PATH . '/data/licence/licence.lic';
        // $public_file  = LIB_PATH . '/data/licence/public.pem';


        //本地检测, 为正常企业使用
        // if (is_file($licence_file) && is_file($public_file))
        // {
        //     $lic              = new Zero_Licence();
        //     $licence_data_row = $lic->getLicenceData($licence_file, $public_file);

        //     $runtime_row = array();

        //     if (isset($_SERVER['HTTP_HOST']))
        //     {
        //         try
        //         {
        //             $dn     = Zero_Utils_Domain::detect($_SERVER['HTTP_HOST']);
        //             $f_tlds = $dn->getFeildTopLevelDomains();
        //             array_unshift($f_tlds, $dn->getFeildDomainName());

        //             $runtime_row['host'] = implode('', $f_tlds);
        //         }
        //         catch (Zero_Utils_DomainException $e)
        //         {
        //             $runtime_row['host'] = '127.0.0.1';
        //         }
        //     }
        //     else
        //     {
        //         $runtime_row['host'] = '127.0.0.1';
        //     }

        //     $flag = $lic->checkAllData($licence_data_row, $runtime_row);
        //     $licence_data_row['pass'] = $flag;
        //     $data['licence_row'] = $licence_data_row;
        // }
        // $user_pv=  User_PvModel::getInstance()->getOne([0]);
        // $data['today_data_pv'] =$user_pv['today_data_pv'];
        // $data['yestoday_data_pv'] = $user_pv['yestoday_data_pv'];
        // $data['all_data_pv'] = $user_pv['all_data_pv'];

        // $data['today_data_uv'] = $user_pv['today_data_uv'];
        // $data['yestoday_data_uv'] = $user_pv['yestoday_data_uv'];
        // $data['all_data_uv'] = $user_pv['all_data_uv'];

        $this->render('default', $data);
    }


    public function dashboardChannel()
    {
        $user_row   = Zero_Perm::getUserRow();
        $channel_id = $user_row['admin_channel_id'];

        $data = array();
        $Store_BaseModel = Store_BaseModel::getInstance();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_SettlementModel = Order_SettlementModel::getInstance();
        $Product_BaseModel = Product_BaseModel::getInstance();
        $Product_AskBaseModel = Product_AskBaseModel::getInstance();
        $Order_ReturnModel = new Order_ReturnModel();


        //1.运营数据 全平台 今日
        $data['statistics']['order_num']    = $Order_BaseModel->getNum(['order_time:>='=>get_date()]);
        $data['statistics']['trade_sum']    = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date()]);
        $where = [] ;
        $where["order_time:>="] = get_date() ;

        $orderstatuslist = [] ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_PAID ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_PICKING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_SHIPPED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_RECEIVED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_FINISH ;
        $where["order_state_id"] =  $orderstatuslist;

        $order_amount = $Order_BaseModel->find($where);
        $data['statistics']['order_amount'] = array_sum(array_column($order_amount,'order_payment_amount'));
        $data['statistics']['order_return'] = $Order_ReturnModel->getNum(['return_add_time:>='=>get_date()]);
        $return_order_amount = $Order_ReturnModel->find(['return_add_time:>='=>get_date(),'return_state_id'=>StateCode::RETURN_PROCESS_FINISH]);
        $data['statistics']['return_order_amount'] = array_sum(array_column($return_order_amount,'return_refund_amount'));


        //昨日
        $data['statistics']['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date()]);

        //交易总额
        $order_payment_amount_rows = Order_BaseModel::getInstance()->getInfoBySql(array('order_state_id:>'=>2010,'order_state_id:<'=>2070));
        $data['zong']['order_payment_amount_sum'] = array_sum(array_column($order_payment_amount_rows,'order_payment_amount'));

        //退款总额
        $return_order_payment_amount_rows = Order_ReturnModel::getInstance()->getInfoBySql(array('return_state_id'=>3125));
        $data['zong']['return_order_payment_amount_sum'] = array_sum(array_column($return_order_payment_amount_rows,'return_refund_amount'));


        //总会员数
        $User_BaseModel = new User_BaseModel();
        $data['zong']['user_num'] = $User_BaseModel->getNum(array('channel_id'=>$channel_id));
        $data['zong']['user_num'] = 1;

        $data['channel_id'] = $channel_id;

        //总订单数
        $data['zong']['order_num'] = Order_InfoModel::getInstance()->getNum(array('channel_id'=>$channel_id));

        //总退单数
        $data['zong']['return_order_num'] = Order_ReturnModel::getInstance()->getNum();

        //2 待处理数据
        $data['delay']['order_num'] = $Product_AskBaseModel -> countNumsByWhere();


        $this->render('default', $data);
    }

    //运营数据
    public function statisticsData(){
        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');

        $Store_BaseModel = Store_BaseModel::getInstance();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Product_BaseModel = Product_BaseModel::getInstance();
         
        // 结算单的统计信息
        $Order_SettlementModel = Order_SettlementModel::getInstance();


        if( $date ){
            if( $date == 'today' ){

                 //当天开始时间
                $start_time=strtotime(date("Y-m-d",time()));

                $store_num_cond['store_time:>='] = get_date();
                $product_num_cond['product_add_time:>='] = get_date();
                $order_num_cond['order_time:>='] = get_date();
                $trade_sum_cond['order_time:>='] = get_date();

                $settle_sum_cond['os_datetime:>='] = get_date();

            } elseif( $date == 'yestertoday'){

                // 昨天的开始时间和结束时间
                $yesterday_start = date('Y-m-d H:i:s',mktime(0,0,0,date('m'),date('d')-1,date('Y')));
                $yesterday_end = date('Y-m-d H:i:s',mktime(0,0,0,date('m'),date('d'),date('Y'))-1);




                $store_num_cond['store_time:>='] = $yesterday_start ;
                $store_num_cond['store_time:<='] = $yesterday_end ;

                $product_num_cond['product_add_time:>='] = $yesterday_start ;
                $product_num_cond['product_add_time:<='] = $yesterday_end ;


                $order_num_cond['order_time:>='] =$yesterday_start ;
                $order_num_cond['order_time:<='] = $yesterday_end ;


                $trade_sum_cond['order_time:>='] = $yesterday_start ;
                $trade_sum_cond['order_time:<='] = $yesterday_end ;



                $settle_sum_cond['os_datetime:>='] = $yesterday_start ;
                $settle_sum_cond['os_datetime:<='] = $yesterday_end ;

            } elseif( $date == 'week' ){
                // 本周开始时间和结束时间
                $today = date('Y-m-d H:i:s',mktime(0,0,0,date('m'),date('d'),date('Y')));
                $w = date('w',strtotime($today));
                $this_mon = date('Y-m-d H:i:s',mktime(0,0,0,date('m'),date('d')-$w+1,date('Y')));
                $this_sun = date('Y-m-d H:i:s',mktime(23,59,59,date('m'),date('d')+(7-$w),date('Y')));



                $store_num_cond['store_time:>='] = $this_mon ;
                $product_num_cond['product_add_time:>='] = $this_mon ;
                $order_num_cond['order_time:>='] = $this_mon ;
                $trade_sum_cond['order_time:>='] = $this_mon ;


                $settle_sum_cond['os_datetime:>='] = $this_mon ;
                

            }
        } else {
            if($start_date){
                $store_num_cond['store_time:>='] = $start_date;
                $product_num_cond['product_add_time:>='] = $start_date;
                $order_num_cond['order_time:>='] = $start_date;
                $trade_sum_cond['order_time:>='] = $start_date;


                $settle_sum_cond['os_datetime:>='] = $start_date;
            }

            if( $end_date ){
                $store_num_cond['store_time:<='] = $end_date;
                $product_num_cond['product_add_time:<='] = $end_date;
                $order_num_cond['order_time:<='] = $end_date;
                $trade_sum_cond['order_time:<='] = $end_date;

                $settle_sum_cond['os_datetime:<='] = $end_date;
            }
        }

        if( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $store_num_cond['store_id'] = $store_id;
            $product_num_cond['store_id'] = $store_id;
            $order_num_cond['store_id'] = $store_id;
            $trade_sum_cond['store_id'] = $store_id;


            $settle_sum_cond['store_id'] = $store_id;

            
        }
       
        $data['store_num'] = $Store_BaseModel->getNum($store_num_cond);
        $data['product_num'] = $Product_BaseModel->getNum($product_num_cond);
        $data['order_num'] = $Order_BaseModel->getNum($order_num_cond);
        $data['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',$trade_sum_cond);
    
        $data['settle_num'] = $Order_SettlementModel->getWaitSettleSumByWhere($settle_sum_cond);


        if( !$data['store_num'] ){
            $data['store_num'] = 0;
        }

        if( !$data['product_num'] ){
            $data['store_num'] = 0;
        }

        if( !$data['order_num'] ){
            $data['order_num'] = 0;
        }

        if( !$data['trade_sum'] ){
            $data['trade_sum'] = 0;
        }

        if( !$data['settle_num'] ){
            $data['settle_num'] = 0;
        }
        
        $this->render('default', $data);
    }

    //销量数据
    public function salesData(){
        $date = s('date');
        $kind = s('kind');

        // $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
        // $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
        $Order_ItemModel = Order_ItemModel::getInstance();

        $where = '';
        if( $date == 'today' ){
            $where = 'order_item_time >= "' . get_date() . '" AND order_item_time < "' . get_date(strtotime('+1 days')) . '"';

        } elseif( $date == 'yestertoday'){
            $where = 'order_item_time >= "' . get_date(strtotime('-1 days')) . '" AND order_item_time < "' . get_date() . '"';

        } elseif( $date == 'week' ){
            $where = 'order_item_time >= "' . get_date(strtotime('-6 days')) . '" AND order_item_time < "' . get_date(strtotime('+1 days')) . '"';
        } else {
            $where = 'order_item_time >= "' . get_date() . '" AND order_item_time < "' . get_date(strtotime('+1 days')) . '"';

        }

        if( Zero_Perm::getSubsiteId() ){
           $where.= ' AND store_id = ('. implode(",",$store_id) .') ';
        }


        if( $kind == 'store' ){

            $Store_BaseModel = Store_BaseModel::getInstance();
            $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
            $Product_BaseModel = Product_BaseModel::getInstance();
            $User_FavoritesStoreModel = User_FavoritesStoreModel::getInstance();

            $sql = "SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE " . $where . " GROUP BY store_id ORDER BY order_item_nums DESC LIMIT 0 ,6" ;


            $rows = $Order_ItemModel->sql->getAll($sql);


            $store_id = array_column($rows, 'store_id');
            $store_rows = $Store_BaseModel->get( $store_id );
            $store_analytics = $Store_AnalyticsModel->get( $store_id );

            $num = $Product_BaseModel->getNum(['store_id'=>1001]);

            foreach ($rows as $key => $row ) {
                $rows[$key] = array_merge($row,$store_rows[$row['store_id']],(array)$store_analytics[$row['store_id']]);
                $rows[$key]['store_product_num'] = $Product_BaseModel->getNum(['store_id'=>$row['store_id']]);
                $rows[$key]['store_favorite_num'] = $User_FavoritesStoreModel->getNum(['store_id'=>$row['store_id']]) ;
            }



            $data  = $rows;
        } else {

            $Product_BaseModel = Product_BaseModel::getInstance();
            $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();

            $sql = "SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE " . $where . " GROUP BY product_id ORDER BY order_item_nums DESC LIMIT 0 ,6" ;


            $rows = $Order_ItemModel->sql->getAll($sql);

            $product_id = array_column($rows,'product_id');
            $product_rows = $Product_BaseModel->get( $product_id );
            $product_analytics = $Product_AnalyticsModel->get( $product_id );

            foreach ($rows as $key => $row ) {
                $rows[$key] = array_merge($row,$product_rows[$row['product_id']],(array)$product_analytics[$row['product_id']]);
                $rows[$key]['product_favorite_num'] = (int)$row['product_favorite_num'];
            }

            $data   = $rows;
        }

        $this->render('default', $data);
    }

    //订单数据
    public function ordersData(){

        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');
        $kind = s('kind');

        //$date_type = $date == 'week' ? 2 : 1;
        if($date == 'today'){
            $date_type = 1;
        }
        if($date == 'week'){
            $date_type = 2;
        }
        if($date == 'month'){
            $date_type = 3;
        }
        if( $date ){
            if( $date == 'today' ){
                $column_row['order_time:>='] = get_date();
            } elseif( $date == 'yestertoday'){
                $column_row['order_time:>='] = get_date(strtotime('-1 days'));
                $column_row['order_time:>='] = get_date();

            } elseif( $date == 'week' ){
                $column_row['order_time:>='] = get_date(strtotime('-1 week'));
            }elseif($date=='month'){
                $column_row['order_time:>='] = date('Y-m-01 00:00:00');
            }
        } else {
            if($start_date){
                $column_row['order_time:>='] = $start_date;
            }

            if( $end_date ){
                $column_row['order_time:<='] = $end_date;
            }
        }

        if( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        }

        //$data = Order_BaseModel::getInstance()->find($column_row);
        $data = Order_BaseModel::getInstance()->getInfoBySql($column_row);
        $datas = $data;
        if( $kind == 'sum' ){
            $data = $this->fixAnalyticsData($data,$date_type,'order_time','order_payment_amount');
        } else {
            $data = $this->fixAnalyticsData($data,$date_type,'order_time');
        }

        //订单金额比例图
        $data['money_items'][0] = array();
        $data['money_items'][0]['value'] =  0;
        $data['money_items'][0]['name'] = '未付款订单';
        $data['money_items'][1] = array();
        $data['money_items'][1]['value'] =  0;
        $data['money_items'][1]['name'] = '已付款订单';
        foreach ($datas as $key => $value) {
            if($value['order_state_id']==StateCode::ORDER_STATE_WAIT_PAY){
                $data['money_items'][0]['value'] += $value['order_payment_amount']; 
            }
            if($value['order_state_id']>StateCode::ORDER_STATE_WAIT_PAY&&$value['order_state_id']<StateCode::ORDER_STATE_CANCEL){
                $data['money_items'][1]['value'] += $value['order_payment_amount']; 
            }
        }

        $this->render('default', $data);
    }

    //会员数据
    public function usersData(){
        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');

        //$date_type = $date == 'week' ? 2 : 1;
        if($date =='week'){
            $date_type=2;
        }
        if($date == 'month'){
            $date_type=3;
        }
        if($date == 'today'){
            $date_type=1;
        }

        
        if( $date ){
            if( $date == 'today' ){
                $column_row['user_reg_time:>='] = get_date();
            } elseif( $date == 'yestertoday'){
                $column_row['user_reg_time:>='] = get_date(strtotime('-1 days'));
                $column_row['user_reg_time:<='] = get_date();

            } elseif( $date == 'week' ){
                $column_row['user_reg_time:>='] = get_date(strtotime('-1 week'));
            }elseif( $date=='month'){
               
                $column_row['user_reg_time:>='] = date('Y-m-01 00:00:00');
            }
        } else {
            if($start_date){
                $column_row['user_reg_time:>='] = $start_date;
            }

            if( $end_date ){
                $column_row['user_reg_time:<='] = $end_date;
            }
        }

        if( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        }

        // $data = User_LoginModel::getInstance()->find($column_row);
        $data = User_LoginModel::getInstance()->getInfoBySql($column_row);
        $data = $this->fixAnalyticsData($data,$date_type,'user_reg_time');

        $this->render('default', $data);
    }

    //获取时间组
    public function getHoursRow(){
        $hourRows = [];

        for( $i = 0; $i < 6; $i++ ){
            $hourRows[($i*4).'-'.(($i+1)*4)] = ['s' => $i * 3600 * 4,'e' => ($i + 1) * 3600 * 4];
        }

        return $hourRows;
    }


    public function getMonthRow(){
        $num = $this->get_day();
        $monthRows = [];       
        if($num=='28'){
            for( $i = 0; $i < 5; $i++ ){

                $s = date("m-d",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                if($i==4){
                    $e = date("m-d",strtotime(date('Y-m-01').' +27 days'));
                }else{
                    $e = date("m-d",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                }
                
              
                $key=$s.'~'.$e;
                $s = date("Y-m-d 00:00:00",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                $s = strtotime($s);
                $e = date("Y-m-d 23:59:59",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                $e = strtotime($e);
                $monthRows[$key]["s"] = $s ;
                $monthRows[$key]["e"] = $e ;
            }
        }
        if($num=='29'){
             for( $i = 0; $i < 5; $i++ ){

                $s = date("m-d",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                if($i==4){
                    $e = date("m-d",strtotime(date('Y-m-01').' +28 days'));
                }else{
                    $e = date("m-d",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                }
                
              
                $key=$s.'~'.$e;
                $s = date("Y-m-d 00:00:00",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                $s = strtotime($s);
                $e = date("Y-m-d 23:59:59",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                $e = strtotime($e);
                $monthRows[$key]["s"] = $s ;
                $monthRows[$key]["e"] = $e ;
            }
        }
        if($num=='30'){
            for( $i = 0; $i < 5; $i++ ){
                $s = date("Y-m-d",strtotime(date('Y-m-01').' +'.($i *6).' days'));
               
                $e = date("Y-m-d",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
              
                $key=$s.'~'.$e;
                $s = date("Y-m-d 00:00:00",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                $s = strtotime($s);
                $e = date("Y-m-d 23:59:59",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                $e = strtotime($e);
                $monthRows[$key]["s"] = $s ;
                $monthRows[$key]["e"] = $e ;
            }
        }
        if($num=='31'){
            for( $i = 0; $i < 5; $i++ ){

                $s = date("m-d",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                if($i==4){
                    $e = date("m-d",strtotime(date('Y-m-01').' +30 days'));
                }else{
                    $e = date("m-d",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                }
                
              
                $key=$s.'~'.$e;
                $s = date("Y-m-d 00:00:00",strtotime(date('Y-m-01').' +'.($i *6).' days'));
                $s = strtotime($s);
                $e = date("Y-m-d 23:59:59",strtotime(date('Y-m-01').' +'.(($i+1)*6-1).' days'));
                $e = strtotime($e);
                $monthRows[$key]["s"] = $s ;
                $monthRows[$key]["e"] = $e ;
            }
        }

        return $monthRows;
    }

    public function get_day(  )   
    {
                  //切割日期  得到年份和月份
            $year = date('Y');
            $month = date('M');

            if( in_array($month , array( 1 , 3 , 5 , 7 , 8 , 01 , 03 , 05 , 07 , 08 , 10 , 12)))
            {
                // $text = $year.'年的'.$month.'月有31天';
                $text = '31';
            }
            elseif( $month == 2 )
            {
                if ( $year%400 == 0  || ($year%4 == 0 && $year%100 !== 0) )        //判断是否是闰年
                {
                    // $text = $year.'年的'.$month.'月有29天';
                    $text = '29';
                }
                else{
                    // $text = $year.'年的'.$month.'月有28天';
                    $text = '28';
                }
            }
            else{

                // $text = $year.'年的'.$month.'月有30天';
                $text = '30';
            }
            return $text;
    }

    
    /***
    public function getWeeksRow(){
        $weekRows = [];
       
        $monthArray = ['Jan' => "1月", 'Feb' => "2月","Mar" => "3月","Apr" => "4月","May" => "5月", "Jun" => "6月","Jul" => "7月", "Aug" => "8月", "Sep" => "9月", "Oct" => "10月","Nov" => "11月","Dec" => "12"];

        for( $i = 0; $i < 7; $i++ ){
            $key = $monthArray[date('M',strtotime(-(6-$i).' days'))].date('d',strtotime(-(6-$i).' days'));
            $weekRows[$key] = ['s'=>strtotime(-(6-$i).' days'),'e'=> strtotime(-(5-$i).' days')];
        }

        return $weekRows;
    }
    **/



    public function getWeeksRow(){
        $weekRows = [];
     
        $monthArray = ['Jan' => "1月", 'Feb' => "2月","Mar" => "3月","Apr" => "4月","May" => "5月", "Jun" => "6月","Jul" => "7月", "Aug" => "8月", "Sep" => "9月", "Oct" => "10月","Nov" => "11月","Dec" => "12"];

        for( $i = 0; $i < 7; $i++ ){
            
            $mkey =  date('M', strtotime('this week +'.$i.' days')) ;
            $dkey =  date('d', strtotime('this week +'.$i.' days')) ;
            $key = $monthArray[$mkey].$dkey;
            $s = date("Y-m-d 00:00:00",strtotime('this week +'.$i.' days'));
            $s = strtotime($s);
            $e = date("Y-m-d 23:59:59",strtotime('this week +'.$i.' days'));
            $e = strtotime($e);
            $weekRows[$key]["s"] = $s ;
            $weekRows[$key]["e"] = $e ;
        }

        return $weekRows;
    }

    /**
     * 整理数据
     * @param array $data 返回的查询内容
     * @param date_type 1.day 2.week
     * @param string  $time_field 时间字段
     * @param string  $sum_field 需要计算和的字段
     * @return array  $rows
     * @access public
     */

    public function fixAnalyticsData( $data ,$date_type = 1,$time_field = NULL,$sum_field = NULL ){

        //$dateRows = $date_type == 2 ? $this->getWeeksRow() : $this->getHoursRow();

        if($date_type ==2){
            $dateRows=$this->getWeeksRow();
        }
        if($date_type == 3){
            $dateRows=$this->getMonthRow();
            
        }
        if($date_type == 1){
            $dateRows=$this->getHoursRow();
        }
        foreach ( $dateRows as $key => $date_item ) {
            $res['items'][$key]    = 0;
            $res['pay_items'][$key]    = 0;
            if( $date_type == 2 ){
                foreach ( $data as $row ) {
                    if( strtotime($row[$time_field]) >= $date_item['s'] && strtotime($row[$time_field]) <  $date_item['e'] ){
                        if( $sum_field ){
                            $res['items'][$key]    += $row[$sum_field];
                            if($row['order_state_id']>StateCode::ORDER_STATE_WAIT_PAY&&$row['order_state_id']<StateCode::ORDER_STATE_CANCEL){
                                $res['pay_items'][$key] += $row[$sum_field];
                            }
                            
                        } else {
                            $res['items'][$key]    += 1;
                        }
                    }
                }
            }else if($date_type==3){
                 foreach ( $data as $row ) {
                    if( strtotime($row[$time_field]) >= $date_item['s'] && strtotime($row[$time_field]) <  $date_item['e'] ){
                        if( $sum_field ){
                            $res['items'][$key]    += $row[$sum_field];
                            if($row['order_state_id']>StateCode::ORDER_STATE_WAIT_PAY&&$row['order_state_id']<StateCode::ORDER_STATE_CANCEL){
                                $res['pay_items'][$key] += $row[$sum_field];
                            }
                            
                        } else {
                            $res['items'][$key]    += 1;
                        }
                    }
                }
            } else {
                foreach ( $data as $row ) {

                    if( strtotime($row[$time_field]) - strtotime(date('Y-m-d',strtotime($row[$time_field]))) >= $date_item['s'] && strtotime($row[$time_field]) - strtotime(date('Y-m-d',strtotime($row[$time_field]))) <= $date_item['e'] ){

                        if( $sum_field ){
                            $res['items'][$key]    += $row[$sum_field];
                            if($row['order_state_id']>StateCode::ORDER_STATE_WAIT_PAY&&$row['order_state_id']<StateCode::ORDER_STATE_CANCEL){
                                $res['pay_items'][$key] += $row[$sum_field];
                            }
                        } else {
                            $res['items'][$key]    += 1;
                        }
                    }
                }
            }

        }
        $res['items'] = array_values($res['items']);
        $res['pay_items'] = array_values($res['pay_items']);
        $res['abscissa'] = array_keys($dateRows);
        return $res;
    }

    /**
     * 统计列表
     *
     * @access public
     */
    public function dashboardSeller()
    {
        $data = array();
        $store_id = Zero_Perm::getStoreId();
        $user_id = Zero_Perm::getUserId();

        $Product_BaseModel = Product_BaseModel::getInstance();
        $Product_IndexModel = Product_IndexModel::getInstance();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_ReturnModel = Order_ReturnModel::getInstance();
        $Consume_RecordModel=Consume_RecordModel::getInstance();
        $Consume_WithdrawModel = Consume_WithdrawModel::getInstance();
        $Store_InfoModel = new Store_InfoModel();
        $store_info = $Store_InfoModel->getOne($store_id);

      
        $data['store_pay'] = Base_ConfigModel::getConfig('store_pay');
        if($store_info['store_bz_price_state']==0|| $store_info['store_fw_price_state']==0){
            $data['pay_state'] = 0;
        }
        //新仪表盘
        //今日订单数
        $data['order']['day_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, true);
        $data['order']['yesterday_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, 1);
        $data['order']['bai_num'] = ($data['order']['day_num']-$data['order']['yesterday_num'])/$data['order']['yesterday_num'];
        
        //今日订单收入
        $data['order']['day_pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(null, $store_id,true);
        $data['order']['yesterday_pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(null, $store_id,1);
        $data['order']['bai_pay_amount'] = ($data['order']['day_pay_amount']-$data['order']['yesterday_pay_amount'])/$data['order']['yesterday_pay_amount'];
        //今日退款单数
        $where = [] ;
        $where["return_add_time:>="] = date("Y-m-d 00:00:01") ;
        $where["return_add_time:<="] = date("Y-m-d 24:59:59") ;
        $where["store_id"] =$store_id ;
        $data['order']['day_return_num'] = $Order_ReturnModel->getNum($where);
        $where = [] ;
        $where["return_add_time:>="] =  date("Y-m-d 00:00:01",strtotime('-1 days')) ;
        $where["return_add_time:<="] =  date("Y-m-d 24:59:59",strtotime('-1 days')) ;
        $where["store_id"] =$store_id ;
        $data['order']['yesterday_return_num'] = $Order_ReturnModel->getNum($where);
        $data['order']['bai_return_num'] = ($data['order']['day_return_num']-$data['order']['yesterday_return_num'])/$data['order']['yesterday_return_num'];
        //今日退款总额
        $where = [] ;
        $where["return_add_time:>="] = date("Y-m-d 00:00:01") ;
        $where["return_add_time:<="] = date("Y-m-d 24:59:59") ;
        $where["store_id"] =$store_id ;
        $return_row = $Order_ReturnModel->find($where);
        $data['order']['day_return_money'] =array_sum(array_column($return_row, 'return_refund_amount'));


        $where1 = array();
        $where1['store_id'] = $store_id;
        $where1['return_add_time'] = get_date(strtotime('-1 days'));
        $where1['return_state_id'] = 3125;
        $return_rows = $Order_ReturnModel->find($where1);
        $data['order']['yesterday_return_money'] =array_sum(array_column($return_row, 'return_refund_amount'));

        $data['order']['bai_return_money'] = ($data['order']['day_return_money']-$data['order']['yesterday_return_money'])/$data['order']['yesterday_return_money'];

        //交易总额
        $data['all']['all_money']=$Order_BaseModel->getOrderPaymentAmount(null, $store_id);
        //退款总额
        $data['all']['return_all_money']=$Order_ReturnModel->getSumOne('return_refund_amount', array('return_state_id'=>3125,'store_id'=>$store_id));
        //提现总额
        $data['all']['withdarw_all_money']=$Consume_WithdrawModel->getSumOne('withdraw_amount',array('withdraw_state'=>1,'store_id'=>$store_id));

        // 待发货货订单数
        $data['order']['wait_shipping_num'] = $Order_BaseModel->getWaitShippingNum(null, $store_id);
        //退款退货处理
        $data['return']['review_num'] = $Order_ReturnModel->getReturnNum(array(StateCode::RETURN_PROCESS_SUBMIT, StateCode::RETURN_PROCESS_CHECK), $store_id);
        //出售中
        $data['product']['verify_passed_off_num'] = $Product_IndexModel->getProductNum(StateCode::PRODUCT_STATE_NORMAL, $store_id);
        //待确认订单
        $data['order']['wait_pay_num'] = $Order_BaseModel->getWaitPayNum(null, $store_id);

        $Order_ItemModel = new Order_ItemModel();
        //商品排名
        /*$time = get_date();
        $sql = 'SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE order_item_time >= "'.$time.' AND order_item_time < '.get_date(strtotime('+1 days')).' AND store_id = ('. $store_id .')" ORDER BY order_item_nums DESC LIMIT 0 ,5';
        $rows = $Order_ItemModel->sql->getAll($sql);*/
        

        $Base_ProductCategoryModel = new Base_ProductCategoryModel();
        foreach ($rows as $key => $value) {
            $category = $Base_ProductCategoryModel->getOne($value['category_id']);
            $rows[$key]['category_name'] = $category['category_name'];
        }
        $data['sales']['store'] = $rows;

        //本月新增会员数
        $year = date('Y');
        $month = date('m');
        $date = $year.'-'.$month.'-01 00:00:00';
        
        //总订单数
        $data['zong']['order_num'] = Order_BaseModel::getInstance()->getNum(array('store_id'=>$store_id));
        //本月新增订单
        $data['zong']['new_order_num'] = Order_BaseModel::getInstance()->getNum(array('order_time:>='=>$date,'store_id'=>$store_id));


        //总退款数
        $data['zong']['return_num'] = Order_ReturnModel::getInstance()->getNum(array('store_id'=>$store_id));
        //本月新增退款
        $data['zong']['new_return_num'] = Order_ReturnModel::getInstance()->getNum(array('return_add_time:>='=>$date,'store_id'=>$store_id));


        //总提现金额
        $withdraw_rows = Consume_WithdrawModel::getInstance()->getInfoBySql(array('withdraw_state'=>1,'store_id'=>$store_id));
        //本月提现金额
        $new_withdraw_rows = Consume_WithdrawModel::getInstance()->getInfoBySql(array('withdraw_state'=>1,'store_id'=>$store_id,'withdraw_time:>='=>$date));
        $data['zong']['withdraw_amount'] = array_sum(array_column($withdraw_rows, 'withdraw_amount'));   
        $data['zong']['new_withdraw_amount'] = array_sum(array_column($new_withdraw_rows, 'withdraw_amount'));   

        $this->render('default', $data);

        $data['notice'] = User_MessageModel::getInstance()->getNotice($user_id);

        // 今日订单数
        $data['order']['day_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, true);
        $data['order']['total_num'] = $Order_BaseModel->getOrderNum(null, $store_id);

        $data['order']['day_paid_num'] = $Order_BaseModel->getOrderNum(array(StateCode::ORDER_STATE_WAIT_PAID,StateCode::ORDER_STATE_WAIT_REVIEW,StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW,StateCode::ORDER_STATE_PICKING,StateCode::ORDER_STATE_WAIT_SHIPPING,StateCode::ORDER_STATE_SHIPPED,StateCode::ORDER_STATE_RECEIVED,StateCode::ORDER_STATE_FINISH), $store_id, null, true);
        $data['order']['day_unpaid_num'] = $Order_BaseModel->getOrderNum(array(StateCode::ORDER_STATE_WAIT_PAY), $store_id, null, true);


        // 今日订单完成数
        $data['order']['day_fin_num'] = $Order_BaseModel->getOrderNum(StateCode::ORDER_STATE_FINISH, $store_id, null, true);

        //$data['order']['total_num'] = $Order_BaseModel->getOrderNum(null, $store_id);

        //本月总业绩

        $month_order_id_rows = Order_InfoModel::getInstance()->findKey(array('order_state_id' => StateCode::ORDER_STATE_FINISH,'store_id' => $store_id,'order_year' => date('Y'),'order_month' => date('n')));
        $data['order']['month_order_total'] = $Order_BaseModel->getOrderSumByWhere(array('order_id' => $month_order_id_rows));


        // 评论订单数
        $data['order']['eva_num'] = $Order_BaseModel->getEvaNum(null, $store_id);
        // 完成订单数
        $data['order']['fin_num'] = $Order_BaseModel->getFinishedNum(null, $store_id);

        // 待发货货订单数
        $data['order']['wait_shipping_num'] = $Order_BaseModel->getWaitShippingNum(null, $store_id);

        // 已发货订单数
        $data['order']['ship_num'] = $Order_BaseModel->getShippedNum(null, $store_id);

        // 等待支付订单数
        $data['order']['wait_pay_num'] = $Order_BaseModel->getWaitPayNum(null, $store_id);
        $data['order']['pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH, $store_id);

        //昨日订单
        $data['order']['yestoday_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, 1);
        $data['order']['month_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, null, true);
        $data['order']['lastmonth_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, null, 1);



        $data['product']['total_num'] = $Product_IndexModel->getProductNum(null, $store_id);
        // 商品的上下架状态
        $data['product']['illegal_num'] = $Product_IndexModel->getProductNum(StateCode::PRODUCT_STATE_ILLEGAL, $store_id);
        $data['product']['normal_num'] = $Product_IndexModel->getProductNum(StateCode::PRODUCT_STATE_NORMAL, $store_id);
        $data['product']['off_num'] = $Product_IndexModel->getProductNum(StateCode::PRODUCT_STATE_OFF_THE_SHELF, $store_id);
        // 商品的审核状态
        $data['product']['verify_refused_num'] = $Product_IndexModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_REFUSED, $store_id);
        $data['product']['verify_passed_off_num'] = $Product_IndexModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_PASSED, $store_id);
        $data['product']['verify_waiting_num'] = $Product_IndexModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_WAITING, $store_id);


        $data['return']['total_num'] = $Order_ReturnModel->getReturnNum(null, $store_id);
        $data['return']['fin_num'] = $Order_ReturnModel->getReturnNum(StateCode::RETURN_PROCESS_FINISH, $store_id);
        $data['return']['review_num'] = $Order_ReturnModel->getReturnNum(array(StateCode::RETURN_PROCESS_SUBMIT, StateCode::RETURN_PROCESS_CHECK), $store_id);
        $data['return']['un_fin_num'] = $Order_ReturnModel->getReturnNum(array(
            StateCode::RETURN_PROCESS_RECEIVED,
            StateCode::RETURN_PROCESS_REFUND,
            StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
        ), $store_id);


        //读取当前店铺信息
        $data['store_info'] = Store_BaseModel::getInstance()->getStoreInfo($store_id);
        $data['store_grade'] = Base_StoreGradeModel::getInstance()->lists();
        $data['category_rows'] = Base_StoreCategoryModel::getInstance()->lists();
        $data['seller_info'] = Zero_Perm::getUserRow();

        
//        $data['today_data_pv'] = Log_BaseModel::getInstance()->getDataPv(0,$store_id);
//        $data['yestoday_data_pv'] = Log_BaseModel::getInstance()->getDataPv(1,$store_id);
//        $data['all_data_pv'] = Log_BaseModel::getInstance()->getDataPv(-1,$store_id);
//
//        $data['today_data_uv'] = Log_BaseModel::getInstance()->getDataUv(0,$store_id);
//        $data['yestoday_data_uv'] = Log_BaseModel::getInstance()->getDataUv(1,$store_id);
//        $data['all_data_uv'] = Log_BaseModel::getInstance()->getDataUv(-1,$store_id);




        $this->render('default', $data);
    }

    /**
     * 统计列表
     *
     * @access public
     */
    public function dashboardChain()
    {
        $data = array();
        $user_id = Zero_Perm::getUserId();
        if(i('chain_id')){
            $chain_id = i('chain_id');
        }else{
            $chain_id = Zero_Perm::getChainId();
        }

        /* @var $Product_BaseModel Product_BaseModel*/
        // $Product_BaseModel = Product_BaseModel::getInstance();
        /* @var $Order_BaseModel Order_BaseModel*/
        $Order_BaseModel = Order_BaseModel::getInstance();
        /* @var $Order_ReturnModel Order_ReturnModel*/
        // $Order_ReturnModel = Order_ReturnModel::getInstance();

        $data['notice'] = User_MessageModel::getInstance()->getNotice($user_id);

        // 今日订单数
        $data['order']['day_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id, true);
       
        $data['order']['total_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id);

        // 今日订单完成数
        $data['order']['day_fin_num'] = $Order_BaseModel->getOrderNum(StateCode::ORDER_STATE_FINISH, null, $chain_id, true);

        //$data['order']['total_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id);

        // 评论订单数
        // $data['order']['eva_num'] = $Order_BaseModel->getEvaNum(null, null, $chain_id);
        // 完成订单数
        $data['order']['fin_num'] = $Order_BaseModel->getFinishedNum(null, null, $chain_id);

        // 待发货货订单数
        $data['order']['wait_shipping_num'] = $Order_BaseModel->getWaitShippingNum(null, null, $chain_id);

        // 已发货订单数
        $data['order']['ship_num'] = $Order_BaseModel->getShippedNum(null, null, $chain_id);

        // 等待支付订单数
        $data['order']['wait_pay_num'] = $Order_BaseModel->getWaitPayNum(null, null, $chain_id);
        $data['order']['pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH, null, $chain_id);

        //昨日订单
        $data['order']['yestoday_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id, 1);
        $data['order']['month_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id, null, true);
        $data['order']['lastmonth_num'] = $Order_BaseModel->getOrderNum(null, null, $chain_id, null, 1);


        /*$data['product']['total_num'] = $Product_BaseModel->getProductNum(null, null);
        // 商品的上下架状态
        $data['product']['illegal_num'] = $Product_BaseModel->getProductNum(StateCode::PRODUCT_STATE_ILLEGAL, null);
        $data['product']['normal_num'] = $Product_BaseModel->getProductNum(StateCode::PRODUCT_STATE_NORMAL, null);
        $data['product']['off_num'] = $Product_BaseModel->getProductNum(StateCode::PRODUCT_STATE_OFF_THE_SHELF, null);
        // 商品的审核状态
        $data['product']['verify_refused_num'] = $Product_BaseModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_REFUSED, null);
        $data['product']['verify_passed_off_num'] = $Product_BaseModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_PASSED, null);
        $data['product']['verify_waiting_num'] = $Product_BaseModel->getVerifyProductNum(StateCode::PRODUCT_VERIFY_WAITING, null);


        $data['return']['total_num'] = $Order_ReturnModel->getReturnNum(null, null);
        $data['return']['fin_num'] = $Order_ReturnModel->getReturnNum(StateCode::RETURN_PROCESS_FINISH, null);
        $data['return']['review_num'] = $Order_ReturnModel->getReturnNum(array(StateCode::RETURN_PROCESS_SUBMIT, StateCode::RETURN_PROCESS_CHECK), null);
        $data['return']['un_fin_num'] = $Order_ReturnModel->getReturnNum(array(
            StateCode::RETURN_PROCESS_RECEIVED,
            StateCode::RETURN_PROCESS_REFUND,
            StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
        ), null);*/


        //读取当前店铺信息
        /* $data['store_info'] = Store_BaseModel::getInstance()->getStoreInfo($store_id);
        $data['seller_info'] = Zero_Perm::getUserRow();*/
        $this->render('default', $data);
    }

    public function dashboardSubsite()
    {
        $store_id = Zero_Perm::getSubsiteStore();

        $data = array();

        $Store_BaseModel = Store_BaseModel::getInstance();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_ItemModel = Order_ItemModel::getInstance();
        $Order_SettlementModel = Order_SettlementModel::getInstance();
        $Product_BaseModel = Product_BaseModel::getInstance();
        $User_MessageModel = User_MessageModel::getInstance();
        $Consume_WithdrawModel = Consume_WithdrawModel::getInstance();
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_AnalyticsModel = Store_AnalyticsModel::getInstance();
        $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
        $User_LoginModel = User_LoginModel::getInstance();
        $Product_AskBaseModel = Product_AskBaseModel::getInstance();

        //1.运营数据 全平台 今日
        
        $data['statistics']['store_num'] = $Store_BaseModel->getNum(['store_time:>='=>get_date(),'store_id'=>$store_id]);
        $data['statistics']['product_num'] = $Product_BaseModel->getNum(['product_add_time:>='=>strtotime(get_date()),'store_id'=>$store_id]);
        $data['statistics']['order_num'] = $Order_BaseModel->getNum(['order_time:>='=>get_date(),'store_id'=>$store_id]);
        $data['statistics']['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date(),'store_id'=>$store_id]);
        //今日待结算金额
        //$data['statistics']['settle_sum'] = $Order_SettlementModel->getSum([]);

        //2 待处理数据
        $data['delay']['store_num'] = $Store_BaseModel->getNum(['store_state_id'=>StateCode::STORE_STATE_WAIT_VERIFY,'store_id'=>$store_id]);
        $data['delay']['product_num'] = $Product_BaseModel->getNum(['product_verify_id'=>StateCode::PRODUCT_VERIFY_WAITING,'store_id'=>$store_id]);
        $data['delay']['order_num'] = $Product_AskBaseModel -> countNumsByWhere(['store_id'=>$store_id]);
        $data['delay']['settle_num'] = $Order_SettlementModel->getNum(['os_state'=>2,'store_id'=>$store_id]);
        $data['delay']['withdraw_num'] = $Consume_WithdrawModel->countWaitVeriyNumBy(['store_id'=>$store_id]);
        $data['delay']['activity_num'] =  $Order_BaseModel -> countWaitShippedNumBy(['store_id'=>$store_id])   ;// 待发货的数量统计信息';


        // //3.销量数据
        $sql = 'SELECT *,SUM(order_item_quantity) as order_item_nums from shop_order_item WHERE order_item_time >= "'.get_date().' AND order_item_time < '.get_date(strtotime('+1 days')).' AND store_id = ('. implode(",",$store_id) .')" GROUP BY store_id ORDER BY order_item_nums DESC LIMIT 0 ,10';

        $rows = $Order_ItemModel->sql->getAll($sql);
        $store_id = array_column($rows, 'store_id');
        $store_rows = $Store_BaseModel->get( $store_id );
        // $store_analytics = $Store_AnalyticsModel->get( $store_id );

        $Product_BaseModel = Product_BaseModel::getInstance();
        $User_FavoritesStoreModel = User_FavoritesStoreModel::getInstance();
        foreach ($rows as $key => $row ) {
            $rows[$key] = array_merge($row,$store_rows[$row['store_id']]);
            $rows[$key]['store_product_num'] = $Product_BaseModel->getNum(['store_id'=>$row['store_id']]);
            $rows[$key]['store_favorite_num'] = $User_FavoritesStoreModel->getNum(['store_id'=>$row['store_id']]);
        }

        $data['sales']['store']   = $rows;
        // $data['sales']['product'] = $Product_AnalyticsModel->getLists([],['product_sale_num'=>'DESC'],1,10)['items'];

        //4.订单数量
        $data['orders']['num'] = $this->fixAnalyticsData($Order_BaseModel->find(['order_time:>='=>get_date(),'store_id'=>$store_id]),1,'order_time');
        // $data['orders']['sum'] = $this->fixAnalyticsData($Order_BaseModel->find(['order_time:>='=>get_date()]),'order_time','order_payment_amount');

        //5.会员数据
        $data['users']['num'] = $this->fixAnalyticsData($User_LoginModel->find(['user_reg_time:>='=>get_date(),'store_id'=>$store_id]),1,'user_reg_time');

        //授权信息
        $data['licence_row'] = array();
        $licence_file = LIB_PATH . '/data/licence/licence.lic';
        $public_file  = LIB_PATH . '/data/licence/public.pem';


        //本地检测, 为正常企业使用
        if (is_file($licence_file) && is_file($public_file))
        {
            $lic              = new Zero_Licence();
            $licence_data_row = $lic->getLicenceData($licence_file, $public_file);

            $runtime_row = array();

            if (isset($_SERVER['HTTP_HOST']))
            {
                try
                {
                    $dn     = Zero_Utils_Domain::detect($_SERVER['HTTP_HOST']);
                    $f_tlds = $dn->getFeildTopLevelDomains();
                    array_unshift($f_tlds, $dn->getFeildDomainName());

                    $runtime_row['host'] = implode('', $f_tlds);
                }
                catch (Zero_Utils_DomainException $e)
                {
                    $runtime_row['host'] = '127.0.0.1';
                }
            }
            else
            {
                $runtime_row['host'] = '127.0.0.1';
            }

            $flag = $lic->checkAllData($licence_data_row, $runtime_row);
            $licence_data_row['pass'] = $flag;
            $data['licence_row'] = $licence_data_row;
        }

        $this->render('default', $data);
    }

    //销量数据
    public function buyData(){
        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');
         //销售额
        $Base_ProductCategoryModel = new  Base_ProductCategoryModel();
        $Order_ItemModel = new Order_ItemModel();
        $category_row = $Base_ProductCategoryModel->find(array('category_parent_id'=>0));
        // $category_ids = array_column($category_row,'category_id');
        $data['category_name'] = array_column($category_row,'category_name');
        
        $data['money'] = array();
        $i = 0;
        foreach ($category_row as $key => $value) {
            if($i==7){
                break;
            }
            $sub_category_row = $Base_ProductCategoryModel->find(array('category_parent_id'=>$value['category_id']));
            $sub_category_ids = array_column($sub_category_row,'category_id');
            $sub_category_ids[] = $value['category_id']; 
            $column_row['category_id'] = $sub_category_ids;
            if( $date == 'today' ){
                $column_row['order_item_time:>='] = get_date();
            } elseif( $date == 'week'){
                $column_row['order_item_time:>='] = get_date(strtotime('-1 week'));
            } elseif( $date == 'month' ){
                $column_row['order_item_time:>='] = date('Y-m-01 H:i:s');
            }
            $order_item_row = $Order_ItemModel->find($column_row);
            $data['items'][$key]['name'] = $value['category_name'];
            $data['items'][$key]['value'] = 0; 
            foreach ($order_item_row as $k => $v) {
                $data['items'][$key]['value'] += $v['order_item_unit_price']*$v['order_item_quantity'];
            }
            $i++;
        }

        $data['items'] = array_merge($data['items']);
        foreach ($data['items'] as $key => $value) {
            $data['category_money_sum']+= $value['value'];
        }
        $this->render('default', $data);
    }

    //会员数据
    public function productData(){
        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');

        $date_type = $date == 'week' ? 2 : 1;

        if( $date ){
            if( $date == 'today' ){
                $column_row['product_add_time:>='] = get_date();
            } elseif( $date == 'yestertoday'){
                $column_row['product_add_time:>='] = get_date(strtotime('-1 days'));
                $column_row['product_add_time:<='] = get_date();

            } elseif( $date == 'week' ){
                $column_row['product_add_time:>='] = get_date(strtotime('-1 week'));
            }
        } else {
            if($start_date){
                $column_row['product_add_time:>='] = $start_date;
            }

            if( $end_date ){
                $column_row['product_add_time:<='] = $end_date;
            }
        }

        if( Zero_Perm::getSubsiteId() ){
            $store_id = Zero_Perm::getSubsiteStore();
            $column_row['store_id'] = $store_id;
        }

        // $data = User_LoginModel::getInstance()->find($column_row);
        $data = Product_BaseModel::getInstance()->getInfoBySql($column_row);
        $data = $this->fixAnalyticsData($data,$date_type,'product_add_time');

        $this->render('default', $data);
    }
}
?>