<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 微店铺控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-10, Javi
 * @request int $admin_id 
 */
class Micro_StoreCtl extends UserCenterController
{
    /* @var $plantformFeedbackModel Plantform_FeedbackModel */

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


    }

    /**
     * 平台反馈-举报首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 平台反馈-举报管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->plantformFeedbackModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }


    /**
     * 判断是否是微店铺
     */
    public function isMicroStore(){
        $data         = array();
        $user_id      = Zero_Perm::getUserId();
        $microStoreId = false;

        if($user_id){
            $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID
        }

        if($microStoreId){
            $status = 200;
            $msg    = $microStoreId;
        }else{
            $status = 250;
            $msg    = false;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 获取微店铺信息
     */
    public function microStoreInfo(){

        $data = array();
        $user_id = Zero_Perm::getUserId();
        $data['micro'] = false;
        if($user_id){
            $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID
            $Store_MicroBaseModel = Store_MicroBaseModel::getInstance();

            $data['micro'] = $Store_MicroBaseModel->getOne($microStoreId);

            $store_state_name = '审核通过';
            if($data['micro']['store_state_id'] == Store_MicroBaseModel::STORE_STATE_WAIT_VERIFY){
                $store_state_name = '审核中';
            }else if($data['micro']['store_state_id'] == Store_MicroBaseModel::STORE_STATE_NO){
                $store_state_name = '审核未通过';
            }else if($data['micro']['store_state_id'] == Store_MicroBaseModel::STORE_STATE_YES){
                $store_state_name = '审核通过';
            }

            $data['micro']['store_state_name'] = $store_state_name;


        }


        $this->render('default', $data);

    }

    /**
     * 申请成为微店铺
     */
    public function addMicro(){
        $data         = array();
        $column_row   = array();
        $user_id      = Zero_Perm::getUserId();
        $flag         = false;

        $time         = time();
        $dateTime     = date('Y-m-d H:i:s', $time);
       
        $User_BaseModel = new User_BaseModel();
        $User_InfoModel = new User_InfoModel();
        $user_base = $User_BaseModel->getOne($user_id);
        $user_info = $User_InfoModel->getOne($user_id);
        if($user_id){

            //判断是否已经申请
            if(Store_MicroBaseModel::microStoreId()){
                $status = 250;
                $msg    = __('已经申请！请耐心等待审核！');
                return $this->render('default', $data, $msg, $status);;
            }

            $Store_MicroBaseModel = Store_MicroBaseModel::getInstance();
            $column_row['store_name']      = $user_base['user_account'].'的小店';
            // $column_row['store_logo']      = $store_logo;
            $column_row['store_mobile']    = $user_info['user_mobile'];
            $column_row['user_id']         = $user_id;
            $column_row['store_is_open']   = Store_MicroBaseModel::STORE_IS_OPEN_NO;
            $column_row['store_state_id']  = Store_MicroBaseModel::STORE_STATE_WAIT_VERIFY;
            $column_row['store_time']      = $dateTime;
            $flag =  $Store_MicroBaseModel->add($column_row);
        }

        if($flag){
            $status = 200;
            $msg    = __('申请成功！');
        }else{
            $status = 250;
            $msg    = __('申请失败！');
        }


        $this->render('default', $data, $msg, $status);
    }


    /**
     * 微店商品管理 - 商品列表
     */
    public function microProductManageLists(){

        $data          = array();
        $data['items'] = array();
        $page = i('page', 1);
        $rows = i('rows',20);
        $sort = array("micro_add_time"=>"DESC");
        $sort = array_merge($sort, grid_sort());

        $Store_MicroProductModel = Store_MicroProductModel::getInstance();

        $user_id              = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID
        $micro_product_state = i('state');

        if($microStoreId){
            $column_row = array();
            $column_row['user_id'] = $user_id;
            if($micro_product_state){
                $column_row['micro_product_state'] = $micro_product_state;
            }
              //商品名搜索
            $keyword = s('keyword');
            if($keyword){
                $Product_BaseModel = new Product_BaseModel();
                $where_row = array();
                $where_row['product_name:LIKE'] = '%'.$keyword.'%';  
                $product_base = $Product_BaseModel->find($where_row);
                $product_ids = array_column($product_base, 'product_id');
                $column_row['product_id'] = $product_ids; 
            }
           
            $data = $Store_MicroProductModel->getLists($column_row, $sort, $page, $rows);


            if($data['items']){
                $Store_MicroItemModel = Store_MicroItemModel::getInstance();
                $Product_BaseModel = Product_BaseModel::getInstance();
                foreach ($data['items'] as $key=>$val){
                    $product_item_id_row = $Product_BaseModel->getProductItemIdByProductId($val['product_id']);
                    $item_id = @$product_item_id_row[0];
                    $product_base = $Product_BaseModel->getProductItemOne($item_id);
                    $product_base_row = $Product_BaseModel->getOne($val['product_id']);
                    $data['items'][$key]['base'] = $product_base_row;

                    // //查询微店的商品价格
                    // $item_row = array();
                    // $item_row['mp_id']      = $val['mp_id'];
                    // $item_row['product_id'] = $val['product_id'];
                    // $MicroItem = $Store_MicroItemModel->find($item_row);
                    // $minPrice         = 0;
                    // $microMinVipPrice = 0;
                    // if($MicroItem){
                    //     $microItemPrice = array_column($MicroItem, 'micro_product_item_price');
                    //     $minPrice       = min($microItemPrice);

                    //     $microItemVipPrice = array_column($MicroItem, 'micro_product_vip_price');
                    //     $microMinVipPrice  = min($microItemVipPrice);
                    // }
                    // //该商品的最低零售价
                    // $data['items'][$key]['micro_min_item_price']    = $minPrice;
                    // //微店低价
                    // $data['items'][$key]['micro_min_vip_price']     = $microMinVipPrice;
                    // //预估收益
                    // $data['items'][$key]['micro_min_profit']        = ($minPrice - $microMinVipPrice) <= 0 ? 0 : ($minPrice - $microMinVipPrice) ;
                    $data['items'][$key]['micro_product_unit_price'] = $product_base['item_sale_price'];
                }
            }

        }


        if ($data['page'] == $data['total'])
        {
            $data['hasmore'] = false;
        }
        else
        {
            $data['hasmore'] = true;
        }

        $this->render('default', $data);
    }


    /**
     * 微店商品管理 - 添加商品到微店
     */
    public function addMicroProduct(){
        $data    = array();
        // $msg     = __('添加失败！');
        $flag    = false;
        $user_id              = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID

        $product_id           = s('product_id');

        if($user_id && $microStoreId){

            $res = Store_MicroProductModel::getInstance()->addMicroProduct($product_id);

            if($res['status'] == 200){
                $flag    = true;
                $msg     = $res['msg'];
            }else{
                
                $msg     = $res['msg'];
            }
        }

        if($flag){
            $status  = 200;
        }else{
            $status  = 250;
        }


        $this->render('default', $data, $msg, $status);
    }


    /**
     * 微店商品管理 - 删除微店商品
     */
    public function removeMicroProduct(){
        $data    = array();
        $msg     = __('移除失败！');
        $flag    = false;
        $user_id              = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID

        $product_id           = s('product_id');
        $mp_id                = s('mp_id');


        if($user_id && $microStoreId && $product_id && $mp_id){

           $Store_MicroProductModel = Store_MicroProductModel::getInstance();
           $Store_MicroItemModel    = Store_MicroItemModel::getInstance();

           $micro_product_row     = array();
           $micro_product_row['mp_id']      = $mp_id;
           $micro_product_row['store_id']   = $microStoreId;
           $micro_product_row['product_id'] = $product_id;
           $MicroProduct = $Store_MicroProductModel->findOne($micro_product_row);

           if($MicroProduct){
               $check = array();
               $Store_MicroProductModel->sql->startTransaction();
               //移除
               $flag_base = $Store_MicroProductModel->remove($mp_id);
               array_push($check, $flag_base);

               $micro_item_row     = array();
               $micro_item_row['mp_id']         = $mp_id;
               $micro_item_row['store_id']      = $microStoreId;
               $MicroItem = $Store_MicroItemModel->find($micro_item_row);

               if($MicroItem){
                   foreach ($MicroItem as $key=>$val){
                       $flag_item = $Store_MicroItemModel->remove($val['mp_item_id']);
                       array_push($check, $flag_item);
                   }
               }
               
               //提交
               if(!in_array(false, $check) && $Store_MicroProductModel->sql->commit()){
                   $flag            = true;
               }else{
                   $Store_MicroProductModel->sql->rollBack();
               }
           }
        }

        if($flag){
            $status  = 200;
        }else{
            $status  = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    //上架
    public function upProduct(){
        $data    = array();
        $user_id              = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID

     
        $mp_id                = s('mp_id');

        if($user_id && $mp_id){

           $Store_MicroProductModel = Store_MicroProductModel::getInstance();
         
           $micro_product_row     = array();
           $micro_product_row['mp_id']      = $mp_id;
           $flag = $Store_MicroProductModel->edit($mp_id,array('micro_product_state'=>2));    
           
        }

        if($flag){
            $status  = 200;
            $msg = '上架成功';
        }else{
            $status  = 250;
            $msg = '上架失败';
        }

        $this->render('default', $data, $msg, $status);
    }

    public function downProduct(){
        $data    = array();
        $user_id              = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID

       
        $mp_id                = s('mp_id');

        if($user_id && $mp_id){

           $Store_MicroProductModel = Store_MicroProductModel::getInstance();
         
           $micro_product_row     = array();
           $micro_product_row['mp_id']      = $mp_id;
           $flag = $Store_MicroProductModel->edit($mp_id,array('micro_product_state'=>1));    
           
        }

        if($flag){
            $status  = 200;
            $msg = '下架成功';
        }else{
            $status  = 250;
            $msg = '下架失败';
        }

        $this->render('default', $data, $msg, $status);
    }












    /**
     * 微店商品列表 - 微店铺
     */
    public function microProductLists(){

        $data          = array();
        $data['items'] = array();
        $page = i('page', i('curpage', 1));
        $rows = i('rows', i('curpage') ? 20 : 20);
        $sort = array("micro_add_time"=>"DESC");
        $sort = array_merge($sort, grid_sort());

        $store_id = s('store_id');    //要查看的微店铺ID

        $Store_MicroProductModel = Store_MicroProductModel::getInstance();
        $user_id              = Zero_Perm::getUserId();

        if($store_id){
            $column_row             = array();
            $column_row['store_id'] = $store_id;

            $column_row['micro_product_veify'] = Store_MicroProductModel::PRODUCT_VERIFY_PASSED;
            $column_row['micro_product_state'] = Store_MicroProductModel::PRODUCT_STATE_NORMAL;

            $data = $Store_MicroProductModel->getLists($column_row, $sort, $page, $rows);

            //商品信息
            if($data['items']){
                $Store_MicroItemModel = Store_MicroItemModel::getInstance();
                $Product_BaseModel    = Product_BaseModel::getInstance();
                $Product_IndexModel   = Product_IndexModel::getInstance();
                foreach ($data['items'] as $key=>$val){
                    $Product_Base = $Product_BaseModel->getOne($val['product_id']);
                    $Product_Index = $Product_IndexModel->getOne($val['product_id']);
                    $data['items'][$key]['base'] = $Product_Base;

                    //查询微店的商品价格
                    $item_row = array();
                    $item_row['mp_id']      = $val['mp_id'];
                    $item_row['product_id'] = $val['product_id'];
                    $MicroItem = $Store_MicroItemModel->find($item_row);
                    $minPrice = 0;
                    if($MicroItem){
                       $microItemPrice = array_column($MicroItem, 'micro_product_item_price');
                       $minPrice       = min($microItemPrice);
                    }
                    //该商品的最低价
                    $data['items'][$key]['micro_min_item_price'] = $minPrice;

                    //查询商品销量
                    $data['items'][$key]['product_sale_num']     = $Product_Index['product_sale_num'];
                }
            }
            //微店铺信息
            $Store_MicroBaseModel = Store_MicroBaseModel::getInstance();
            $User_InfoModel = new User_InfoModel();
            $user_info = $User_InfoModel->getOne($user_id);
            $data['micro'] = $Store_MicroBaseModel->getOne($store_id);
            $data['micro']['store_logo'] = $user_info['user_avatar'];
        }

        if ($data['page'] == $data['total'])
        {
            $data['hasmore'] = false;
        }
        else
        {
            $data['hasmore'] = true;
        }

        $this->render('default', $data);
    }


    /**
     * 微店铺分享
     */
    public function shareMicroStore(){
        $data                 = array();
        $user_id              = Zero_Perm::getUserId();

        if($user_id){



        }

        $this->render('default', $data);
    }

    //订单列表
    

    public function microOrderLists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';

        $Order_BaseModel = new Order_BaseModel();
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId();
        $micro_is_sett = i('micro_is_sett');
        $order_key = s('order_key');
        $order_state_id = s('state_type');
        $kind_id = i('kind_id');
        $column_row['is_micro_order'] = 2;
        if($microStoreId){
            $column_row['micro_store_id'] = $microStoreId;
        }

        if($micro_is_sett){
            $column_row['micro_is_sett'] = $micro_is_sett;
        }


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

      
        $column_row['order_buyer_hidden'] = 0;
        $Distribution_UserOrderModel = new Distribution_UserOrderModel();
        $data = $Order_BaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);
        if($data['items']){
            foreach ($data['items'] as $key=>$val){
                    
                    $distribution_row = $Distribution_UserOrderModel->findOne(array('order_id'=>$val['order_id']));
                    $data['items'][$key]['uo_buy_commission'] = $distribution_row['uo_buy_commission']?$distribution_row['uo_buy_commission']:0;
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
            }
        }
       
        $this->render('default', $data);
    }

    public function setMicroPrice()
    {
        $mp_id = i('mp_id');
        $price = s('price');
        $Store_MicroItemModel = new Store_MicroItemModel();
        $Store_MicroProductModel = new Store_MicroProductModel();
        $edit_row['add_price'] = $price;
        $flag = $Store_MicroProductModel->edit($mp_id,$edit_row);

        if($flag){
            $status = 200;
            $msg = '设置成功';
        }else{
            $status = 250;
            $msg = '设置失败';
        }
        $this->render('default', array(),$msg,$status);
    }

    //佣金明细
    public function recordLists(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $date = s('date');
        $start_date = s('start_date');
        $end_date = s('end_date');
        $user_id = Zero_Perm::getUserId();
        $microStoreId         = Store_MicroBaseModel::microStoreId();
        $column_row = array();
        if($date){
            if($date == 'today'){
                $column_row['uo_time:>='] = strtotime(date('Y-m-d 00:00:00'));
                $column_row['uo_time:<='] = strtotime(date('Y-m-d 23:59:59'));
            }
            if($date == 'yesterday'){
                $column_row['uo_time:>='] = strtotime(date("Y-m-d 00:00:00",strtotime("-1 day")));
                $column_row['uo_time:<='] = strtotime(date("Y-m-d 23:59:59",strtotime("-1 day")));
            }

        }
        if($start_date&&$end_date){
            $column_row['uo_time:>='] = strtotime($start_date.' 00:00:00');
            $column_row['uo_time:<='] = strtotime($end_date.' 23:59:59');
        }
        $column_row["user_id"] = $user_id  ;
        $column_row["uo_active"] = 1  ; // 未生效
        //$column_row['uo_level'] = 1;
        $column_row['is_mp'] = 1;
        $column_row['settle_status'] = 2;
        $data = Distribution_UserOrderModel::getInstance()->lists($column_row, $sort, $page, $rows);
        $Order_InfoModel = new Order_InfoModel();

        foreach ($data['items'] as $key => $value) {
            $order_info = $Order_InfoModel->getOne($value['order_id']);
            $data['items'][$key]['record_title'] = $order_info['order_title'];
            $data['items'][$key]['record_money'] = $value['uo_buy_commission'];
        }
        // $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        $data['amount_sum'] = 0;
        $data['today_amount_sum'] = 0;
        $data['yesterday_amount_sum'] = 0;
        $data['month_amount_sum'] = 0;
        $data['last_month_amount_sum'] = 0;
        $data['withdraw_amount'] = 0;

        //计算金额
        //总收益
        $where_row = array();
        $where_row['user_id'] = $user_id;
        $where_row["uo_active"] = 1  ; // 未生效
        //$where_row['uo_level'] = 1;
        $where_row['is_mp'] = 1;
        $where_row['settle_status'] = 2;
        $user_commission_row = Distribution_UserOrderModel::getInstance()->find($where_row);
        if($user_commission_row){
            $data['amount_sum'] = array_sum(array_column($user_commission_row, 'uo_buy_commission'));
        }
        

        //今日收益
        $where_row = array();
        $where_row['user_id'] = $user_id;
        $where_row["uo_active"] = 1  ; // 未生效
        //$where_row['uo_level'] = 1;
        $where_row['is_mp'] = 1;
        $where_row['settle_status'] = 2;
        $where_row['uo_time:>='] = strtotime(date('Y-m-d 00:00:00'));
        $where_row['uo_time:<='] = strtotime(date('Y-m-d 23:59:59'));
        $user_commission_row = Distribution_UserOrderModel::getInstance()->find($where_row);
        if($user_commission_row){
            $data['today_amount_sum'] = array_sum(array_column($user_commission_row, 'uo_buy_commission'));
        }
       

        //昨日收益
        $where_row = array();
        $where_row['user_id'] = $user_id;
        $where_row["uo_active"] = 1  ; // 未生效
        //$where_row['uo_level'] = 1;
        $where_row['is_mp'] = 1;
        $where_row['settle_status'] = 2;
        $where_row['uo_time:>='] = strtotime(date('Y-m-d 00:00:00',strtotime("-1 day")));
        $where_row['uo_time:<='] = strtotime(date('Y-m-d 23:59:59',strtotime("-1 day")));
        $user_commission_row = Distribution_UserOrderModel::getInstance()->find($where_row);
        if($user_commission_row){
            $data['yesterday_amount_sum'] = array_sum(array_column($user_commission_row, 'uo_buy_commission'));
        }
        


        //本月收益
        $where_row = array();
        $where_row['user_id'] = $user_id;
        $where_row['uo_time:>='] = strtotime(date('Y-m-01 00:00:00'));
        $where_row["uo_active"] = 1  ; // 未生效
        //$where_row['uo_level'] = 1;
        $where_row['is_mp'] = 1;
        $where_row['settle_status'] = 2;
        $user_commission_row = Distribution_UserOrderModel::getInstance()->find($where_row);
        if($user_commission_row){
            $data['month_amount_sum'] = array_sum(array_column($user_commission_row, 'uo_buy_commission'));
        }
        

        //上月收益
        $today = date('Y-m-d');
        $last_first_day = date('Y-m-01 00:00:00',strtotime(date('Y-m-01 00:00:00', strtotime($today)).' -1 month'));
        $where_row['user_id'] = $user_id;
        $where_row['uo_time:>='] = strtotime($last_first_day);
        $where_row['uo_time:<='] = strtotime(date('Y-m-01 00:00:00'));
        $where_row["uo_active"] = 1  ; // 未生效
        //$where_row['uo_level'] = 1;
        $where_row['is_mp'] = 1;
        $where_row['settle_status'] = 2;
        $user_commission_row = Distribution_UserOrderModel::getInstance()->find($where_row);
        if($user_commission_row){
            $data['last_month_amount_sum'] = array_sum(array_column($user_commission_row, 'record_money'));
        }
       

        //可提现
        $user_commission_row = Distribution_UserCommissionModel::getInstance()->getOne($user_id);
        if($user_commission_row){
            $data['withdraw_amount'] =  $user_commission_row['commission_amount'] - @$user_commission_row['commission_settled'];
        }
        
       
        $this->render('default', $data);
    }

    /**
     * 获取微店铺信息
     */
    public function getMicroStoreInfo(){

        $data = array();
        $user_id = s('user_id');
        $data['micro'] = false;
        if($user_id){
           
            $Store_MicroBaseModel = Store_MicroBaseModel::getInstance();

            $data['micro'] = $Store_MicroBaseModel->findOne(array('user_id'=>$user_id));
            $User_InfoModel = new User_InfoModel();
            $user_info = $User_InfoModel->getOne($user_id);
            $data['micro']['store_logo'] = $user_info['user_avatar'];
        }


        $this->render('default', $data);

    }

    //商品列表 用户端

     public function getMicroProductManageLists(){

        $data          = array();
        $data['items'] = array();
        $page = i('page', i('curpage', 1));
        $rows = i('rows', i('curpage') ? 20 : 20);
        $sort = array("micro_add_time"=>"DESC");
        $sort = array_merge($sort, grid_sort());

        $Store_MicroProductModel = Store_MicroProductModel::getInstance();

        $user_id              = i('user_id');
       
        $micro_product_state = i('state');

        
            $column_row = array();
            $column_row['user_id'] = $user_id;
            
            $column_row['micro_product_state'] = 2;
            

            //商品名搜索
            $keyword = s('keyword');
            $Product_BaseModel = new Product_BaseModel();
            $where_row = array();
            $where_row['product_name:LIKE'] = '%'.$keyword.'%';  
            $product_base = $Product_BaseModel->find($where_row);
            $product_ids = array_column($product_base, 'product_id');
            $column_row['product_id'] = $product_ids; 
            $data = $Store_MicroProductModel->getLists($column_row, $sort, $page, $rows);


            if($data['items']){
                $Store_MicroItemModel = Store_MicroItemModel::getInstance();
                $Product_BaseModel = Product_BaseModel::getInstance();
                foreach ($data['items'] as $key=>$val){
                    $Product_Base = $Product_BaseModel->getOne($val['product_id']);
                    $data['items'][$key]['base'] = $Product_Base;

                    // //查询微店的商品价格
                    // $item_row = array();
                    // $item_row['mp_id']      = $val['mp_id'];
                    // $item_row['product_id'] = $val['product_id'];
                    // $MicroItem = $Store_MicroItemModel->find($item_row);
                    // $minPrice         = 0;
                    // $microMinVipPrice = 0;
                    // if($MicroItem){
                    //     $microItemPrice = array_column($MicroItem, 'micro_product_item_price');
                    //     $minPrice       = min($microItemPrice);

                    //     $microItemVipPrice = array_column($MicroItem, 'micro_product_vip_price');
                    //     $microMinVipPrice  = min($microItemVipPrice);
                    // }
                    // //该商品的最低零售价
                    // $data['items'][$key]['micro_min_item_price']    = $minPrice;
                    // //微店低价
                    // $data['items'][$key]['micro_min_vip_price']     = $microMinVipPrice;
                    // //预估收益
                    // $data['items'][$key]['micro_min_profit']        = ($minPrice - $microMinVipPrice) <= 0 ? 0 : ($minPrice - $microMinVipPrice) ;
                    $data['items'][$key]['micro_product_unit_price'] = $data['items'][$key]['base']['product_unit_price'];
                }
            }

        


        if ($data['page'] == $data['total'])
        {
            $data['hasmore'] = false;
        }
        else
        {
            $data['hasmore'] = true;
        }

        $this->render('default', $data);
    }

    public function getOrderNum(){
        $microStoreId         = Store_MicroBaseModel::microStoreId(); //微店铺ID
        //查询店铺待结算和已结算
        $where_row = array();
        $where_row['micro_store_id'] = $microStoreId;
        $where_row['micro_is_sett'] = 1; 
        $Order_BaseModel = new Order_BaseModel();
        $data['unsettled_num'] = $Order_BaseModel->getNum($where_row);

        $where_row = array();
        $where_row['micro_store_id'] = $microStoreId;
        $where_row['micro_is_sett'] = 2; 
        $Order_BaseModel = new Order_BaseModel();
        $data['settled_num'] = $Order_BaseModel->getNum($where_row);

        $where_row = array();
        $where_row['micro_store_id'] = $microStoreId;
        $Order_BaseModel = new Order_BaseModel();
        $data['all_num'] = $Order_BaseModel->getNum($where_row);

        $this->render('default', $data);
    }

    public function microUserOrderLists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort['order_time'] = 'DESC';

        $Order_BaseModel = new Order_BaseModel();
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        $micro_is_sett = i('micro_is_sett');
        $order_key = s('order_key');
        $order_state_id = s('state_type');
        $kind_id = i('kind_id');
        $column_row['is_micro_order'] = 2;
       

        if($micro_is_sett){
            $column_row['micro_is_sett'] = $micro_is_sett;
        }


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

       
        $column_row['buyer_user_id'] = $user_id;
        
        $column_row['order_buyer_hidden'] = 0;

        $data = $Order_BaseModel->getOrderInfoLists($column_row, $sort, $page, $rows);
        if($data['items']){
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
            }
        }
       
        $this->render('default', $data);
    }
}
