<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_product_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_ActivityProductCtl extends Api_Controller
{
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
        $this->model = Store_ActivityProductModel::getInstance();
    }


    /**
     * 活动-通过插件实现列表数据
     *
     * @access public
     */
    public function lists()
    {

        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        if ($activity_type_id = i('activity_type_id')) {
            $column_row['activity_type_id'] = $activity_type_id;
        }

        if ($activity_title = s('activity_title')) {
            $activity_id_row = Store_ActivityBaseModel::getInstance()->findKey(array('activity_title:LIKE' => '%'.$activity_title.'%'));
            $column_row['activity_id'] = $activity_id_row;
        }

        if ($activity_id = i('activity_id')) {
            $column_row['activity_id'] = $activity_id;
        }

        if ($activity_product_starttime = s('activity_product_starttime')) {
            $column_row['activity_product_starttime:>='] = $activity_product_starttime;
        }

        if ($activity_product_endtime = s('activity_product_endtime')) {
            $column_row['activity_product_endtime:<='] = $activity_product_endtime;
        }

        if ($product_id = i('product_id')) {
            $column_row['product_id'] = $product_id;
        }
        
        if ($category_id = i('category_id')) {
            $column_row['category_id'] = $category_id;
        }

        if( $product_name = s('product_name') ){
            $product_id_row = Product_BaseModel::getInstance()->findKey(array('product_name:LIKE' => '%'.$product_name.'%'));
            $column_row['product_id'] = $product_id_row;
        }

        if ($store_name = s('store_name')) {
           // 查询店铺的名称
            $Store_BaseModel = new Store_BaseModel();
            $where = array();
            $where["store_name:LIKE"] = "%".$store_name."%";
            $liststore = $Store_BaseModel -> find($where);
            $storeids = array_column($liststore,"store_id");
            $column_row['store_id'] = $storeids;
        }

        
        $activity_state =  s('activity_state') ;
        // 活动状态
        if($activity_state == "1"){
            $column_row['activity_product_state'] = "1";
        }
        if($activity_state == "2"){
           $column_row['activity_product_state'] = "2";
        }
        if($activity_state == "3"){
          $column_row['activity_product_state'] = "3";
        }
        if($activity_state == "4"){
          $column_row['activity_product_verify'] = "0";
        }
        if($activity_state == "5"){
          $column_row['activity_product_verify'] = "1";
        }
        if($activity_state == "6"){
           $column_row['activity_product_verify'] = "2";
        }
        if($activity_state == "7"){
          $column_row['activity_product_shelf'] = "1";
        }
        if($activity_state == "8"){
             $column_row['activity_product_shelf'] = "2";
        }

     

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } else {

        }

        if ($activity_data_id = i('activity_data_id')) {
            $column_row['activity_product_id'] = $activity_data_id;
        }



        


        $data = $this->model->getLists($column_row, $sort, $page, $rows);
        $activity_id_rows = array_column_unique($data['items'],'activity_id');
        $product_id_row   = array_column_unique($data['items'],'product_id');
        $store_id_row     = array_column_unique($data['items'],'store_id');

        $activity_rows    = Store_ActivityBaseModel::getInstance()->get( $activity_id_rows );
        $product_rows     = Product_BaseModel::getInstance()->get( $product_id_row );
        $store_rows       = Store_BaseModel::getInstance()->get( $store_id_row );

        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();
        foreach ($data['items'] as $key => $val)
        {   
            $data['items'][$key] = array_merge((array)$activity_rows[$val['activity_id']],$val);
            $data['items'][$key]['product_name'] = $product_rows[$val['product_id']]['product_name'];
            $data['items'][$key]['product_image'] = $product_rows[$val['product_id']]['product_image'];
            $data['items'][$key]['store_name']   = $store_rows[$val['store_id']]['store_name'];

            if( $val['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING ){
                $data['items'][$key]['activity_data'] = Activity_GroupbookingHistoryModel::getInstance()->calcTotal($val);
            }


            $endtime = strtotime($val['activity_product_endtime']);
            $curtime = time() ;
            if($endtime <= $curtime  && $val['activity_product_state']==1)
            {
                $data['items'][$key]["activity_product_state"] = 2 ;

                $this->storeActivityBaseModel->editState($val['activity_id'],2);
                // 结束
                $filerow = array();
                $filerow["activity_state"] = 2 ;
                $this->storeActivityBaseModel->edit($val['activity_id'],$filerow);

                $filerow = array();
                $filerow["activity_product_state"] = 2 ;
                $this->model->edit($val['activity_product_id'],$filerow);
                
                $where = array();
                $where["activity_id"] = $val['activity_id'] ;
                $where["product_id"] = $val['product_id'] ;
                $activityproitem = $Store_ActivityItemModel -> find($where);
                foreach($activityproitem as $k=>$v){
                    $filerow = array();
                    $filerow["activity_item_state"] = 2 ;
                    $Store_ActivityItemModel->edit($v['activity_item_id'],$filerow); 
                }

                // 查询商品信息
                $where = array();
                $where["product_id"] = $val['product_id'] ;
                $where["activity_type_id"] = $val['activity_type_id'] ;
                $prodiit = $Product_IndexModel->find($where);
                if($prodiit){
                    //已经结束，更新一下产品的信息
                    $firow = array();
                    $firow["activity_type_id"] = 0;
                    $firow["activity_type_ids"] = "";
                    $Product_IndexModel->edit($val['product_id'],$firow);
                }
            }




        }

        $this->render('default', $data);
     }

   

    /**
     * 读取活动-通过插件实现
     *
     * @access public
     */
    public function get()
    {
        $activity_product_id = i('activity_product_id'); //活动编号 ","分割

        $rows = $this->model->getOne($activity_product_id);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }


     /**
     * 读取活动-通过插件实现
     *
     * @access public
     */
    public function info()
    {
        $activity_product_id = i('activity_product_id'); //活动编号 ","分割
        $data = $this->model->getOne($activity_product_id);

        $activity_base = Store_ActivityBaseModel::getInstance()->getOne( $data['activity_id']);
        $data = $activity_base + $data;

        $data['activity_state_name'] = Store_ActivityBaseModel::$activityState[$data['activity_state']];

        $product_base = Product_BaseModel::getInstance()->getOne( $data['product_id'] );
        $data['product_name']  = $product_base['product_name'];
        $data['product_image'] = $product_base['product_image'];

        $store_base   = Store_BaseModel::getInstance()->getOne( $data['store_id'] );
        $data['store_name'] = $store_base['store_name'];

        $category_row = Base_ProductCategoryModel::getInstance()->getOne( $data['category_id'] );
        $data['category_name'] = $category_row['category_name'];

        $items = Store_ActivityItemModel::getInstance()->find(array('activity_id' => $data['activity_id'],'product_id' => $data['product_id']));

        $item_id_row = array_column_unique($items,'item_id');
        $product_item_row = Product_ItemModel::getInstance()->get( $item_id_row );

        foreach ($items as $key => $item) {
            $items[$key] = (array)$product_item_row[$item['item_id']] + $item;
        }

        $data['items'] = $items;
      
        $this->render('default', $data);
    }


     /**
     * 删除
     *
     * @access public
     */
     public function remove(){
        $activity_product_id = i('activity_product_id');
        $activity_product = $this->model->getOne( $activity_product_id );

        $product_id = $activity_product['product_id'] ;
        $activity_id =  $activity_product['activity_id'] ;


       // $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $activity_item_id_row = $Store_ActivityItemModel->findKey(array('activity_id' => $activity_product['activity_id'],'product_id' => $activity_product['product_id']));



        $rs_row = array();
        $this->model->sql->startTransactionDb();
        $flag = $this->model->remove( $activity_product_id );
        check_rs($flag, $rs_row);
        
        // 删除活动规格列表产品列表
        if( $activity_item_id_row ){
             $flag = $Store_ActivityItemModel->remove( $activity_item_id_row );
            check_rs($flag, $rs_row);
        }

        /****
        // 活动由平台删除
        $activity_product_row = $this->model->find(array('activity_id' => $activity_product['activity_id']));
        if( !$activity_product_row ){
            $flag = Store_ActivityBaseModel::getInstance()->remove( $activity_product['activity_id'] );
            check_rs($flag, $rs_row);
        }
        *****/
        // 产品更新
        $flag = Product_IndexModel::getInstance()->edit($product_id,array('activity_type_id' => 0));
        check_rs($flag, $rs_row);
        
        if (is_ok($rs_row) && $this->model->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->model->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['activity_product_id'][] = $activity_product_id;
        $this->render('default', $data, $msg, $status);

     }

    public function editState(){
        $activity_product_id = i('activity_product_id');
        $activity_product_state = i('activity_product_state');

        $rs_row = array();
        $this->model->sql->startTransactionDb();
        $flag = $this->model->edit( $activity_product_id,array('activity_product_state' => $activity_product_state));
        check_rs($flag, $rs_row);

        
        $data = $this->model->getOne( $activity_product_id );

        $where = array();
        $where["activity_id"] =  $data['activity_id'] ;
        $where["product_id"] =  $data['product_id'] ;
        $item = Store_ActivityItemModel::getInstance() -> find($where);

        if($item){
            $filed_row = array();
            $filed_row["activity_item_state"] = $activity_product_state ;
            foreach($item as $k=>$v){
               if($v["activity_item_state"] != $activity_product_state){
                   $flag = Store_ActivityItemModel::getInstance()->edit($v["activity_item_id"] ,$filed_row);
                   check_rs($flag, $rs_row);
                }
            }
        }


        if( $activity_product_state == 2 || $activity_product_state == 3 ){
             Product_IndexModel::getInstance()->edit($data['product_id'],array('activity_type_id' => 0));
        }

        if (is_ok($rs_row) && $this->model->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->model->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);

    }

     /**
     * 上下架
     *
     * @access public
     */
    public function editShelf(){
        $data['activity_product_id'] = i('activity_product_id');
        $data['activity_product_verify'] = i('activity_product_shelf');
        $flag = $this->model->save( $data );

        if( $flag !== false ){
            $status = 200;
            $msg    = _('success');
        } else {
            $status = 250;
            $msg    = _('failure');
        }

        $this->render('default', $data, $msg, $status);
    }

     /**
     * 审核
     *
     * @access public
     */
    public function doVerify(){

       $activity_product_id = i('activity_product_id');
       $activity_product_verify =  i('activity_product_verify');
       $activity_product_verify_message = s('activity_product_verify_message');

       if($activity_product_id ){

       }else{
            $data = array();
            $status = 250;
            $msg    = _('信息有误');
            return  $this->render('default', $data, $msg, $status); 
       }

       if($activity_product_verify){

       }else{
            $data = array();
            $status = 250;
            $msg    = _('请选择审核状态');
            return  $this->render('default', $data, $msg, $status); 
       }

       $Store_ActivityProductModel = new Store_ActivityProductModel();
       $Store_ActivityItemModel = new Store_ActivityItemModel();
    
        $activity_product_id = i('activity_product_id');
        $store_pro = $Store_ActivityProductModel -> getOne($activity_product_id);
        if($store_pro){

       }else{
            $data = array();
            $status = 250;
            $msg    = _('活动商品信息不存在');
            return  $this->render('default', $data, $msg, $status); 
       }


        $where = array();
        $where["product_id"] = $store_pro["product_id"] ;
        $proItem = $Store_ActivityItemModel -> find($where);
        if($proItem){

        }else{
            
            $column_row = array();
            $column_row["activity_product_verify"] = 2;
            $column_row["activity_product_verify_message"] = "活动商品信息不完整,删除重新申请";
            $Store_ActivityProductModel -> edit($activity_product_id,$column_row)  ;

            $data = array();
            $status = 250;
            $msg    = _('活动商品信息不完整');
            return  $this->render('default', $data, $msg, $status);
        }
        $activity_item_ids = array_column($proItem,"activity_item_id");
        $column_row = array();
        $column_row["activity_item_verify"] = i('activity_product_verify');
        $Store_ActivityItemModel -> edit($activity_item_ids,$column_row)  ;


        $column_row = array();
        $column_row["activity_product_verify"] = i('activity_product_verify');
        $column_row["activity_product_verify_message"] = s('activity_product_verify_message');
        $flag = $Store_ActivityProductModel -> edit($activity_product_id,$column_row)  ;



        $data = array();
        if( $flag !== false ){
            $status = 200;
            $msg    = _('success');
            $store_pro["activity_product_verify"] = $column_row["activity_product_verify"] ;
            $store_pro["activity_product_verify_message"] = $column_row["activity_product_verify_message"] ;
        } else {
            $status = 250;
            $msg    = _('failure');
        }
        $data = $store_pro ;

        $this->render('default', $data, $msg, $status);
    }


     /**
     * 读取限时折扣活动数据信息
     *
     * @access public
     */
    public function disData()
    {
        $activity_product_id = i('activity_product_id'); //活动编号 ","分割

        $rows = $this->model->getOne($activity_product_id);

        $Order_ItemModel = new Order_ItemModel();
       
       // 1 活动的商品ID   2 活动ID  3 订单表   
       // 数据表信息   `shop_order_item` product_id  `buyer_id`   activity_type_id  activity_id
       // 写sql语句统计信息
       
       $product_id = $rows["product_id"] ;
       $activity_id = $rows["activity_id"] ;
       $activity_type_id = $rows["activity_type_id"] ;

        // 统计参与的人数
        $joinPeoNum = 0 ;
        $sql = "select count(buyer_id) as peoNum from `shop_order_item` where 1=1  and activity_id=". $activity_id."  and product_id=".
        $product_id ."   GROUP BY  `buyer_id` ";
        $statisPeo =  $Order_ItemModel ->sql->getAll($sql);
        if($statisPeo){
           $joinPeoNum =  array_sum(array_column($statisPeo, "peoNum")) ;
        }
        // 统计订单数据
        $joinOrderNum = 0 ;
        $sql = "select distinct order_id  from `shop_order_item` where 1=1   and activity_id=". $activity_id."  and product_id=".
        $product_id ." ";
        $statisOrder =  $Order_ItemModel ->sql->getAll($sql);
        if($statisOrder){
           $joinOrderNum =  count($statisOrder) ;
        }

        // 统计实际付款的金额
        
        $orderAmounts = "0.00";
        $sql = "select sum(a.order_item_payment_amount)  as amount  from `shop_order_item`  a left join  `shop_order_info`  b on  
          a.order_id = b.order_id  where 1=1   and  b.order_is_paid=".StateCode::ORDER_PAID_STATE_YES." and activity_id=". $activity_id."  and product_id=".$product_id ." ";

        $statisOrder =  $Order_ItemModel ->sql->getAll($sql);
        if($statisOrder){
           $orderAmounts =  array_sum(array_column($statisOrder, "amount")) ; 
        }

        // 查询这个商品退款的金额
        // `shop_order_return`  order_id  return_refund_amount`   return_state_id RETURN_PROCESS_RECEIPT_CONFIRMATION
         $sql = "select sum(a.return_refund_amount)  as amount  from  `shop_order_return`   a left join   `shop_order_item`  b on  
          a.order_id = b.order_id  where 1=1   and  a.return_state_id=".StateCode::ORDER_PAID_STATE_YES." and b.activity_id=". $activity_id."  and product_id=".$product_id ." ";
         $retuenOrder =  $Order_ItemModel ->sql->getAll($sql);
         if($retuenOrder){
           $returnAmounts =  array_sum(array_column($retuenOrder, "amount")) ; 
         }



    
       $data = array();
       $data["productActivityInfo"] = $rows ; // 活动的商品信息
       // 基础数据信
       $baseInfo = array();
       $baseInfo["joinPeoNum"] = $joinPeoNum ;
       $baseInfo["joinOrderNum"] = $joinOrderNum  ;
       $baseInfo["orderAmounts"] = $orderAmounts -  $returnAmounts ;  // 付款的 - 退款成功的
       $data["baseInfo"] = $baseInfo  ;

       // 运营数据信息
       // 不确定哪里来的
       // 先写上
       $business = array();
       $business["pageBrowserNum"]= 0; // 页面访问次数
       $business["pageBrowserPeoNum"]= 0; // 页面访问人数
       $business["regPoeNum"]= 0; // 注册人数
       $business["regOfrate"]= 0; // 注册转化率
       $business["payPeoNum"]= 0; // 付款人数
       $business["payOfrate"]= 0; // 付款转化率
       $data["business"] = $business  ;

    
         
       $this->render('default', $data);
    }



     /**
     * 读取秒杀活动数据信息
     *
     * @access public
     */
    public function flashSkillData()
    {
        
        $activity_product_id = i('activity_product_id'); //活动编号 ","分割

        $rows = $this->model->getOne($activity_product_id);

        $Order_ItemModel = new Order_ItemModel();
       
       // 1 活动的商品ID   2 活动ID  3 订单表   
       // 数据表信息   `shop_order_item` product_id  `buyer_id`   activity_type_id  activity_id
       // 写sql语句统计信息
       
       $product_id = $rows["product_id"] ;
       $activity_id = $rows["activity_id"] ;
       $activity_type_id = $rows["activity_type_id"] ;

        // 统计参与的人数
        $joinPeoNum = 0 ;
        $sql = "select count(buyer_id) as peoNum from `shop_order_item` where 1=1  and activity_id=". $activity_id."  and product_id=".
        $product_id ."   GROUP BY  `buyer_id` ";
        $statisPeo =  $Order_ItemModel ->sql->getAll($sql);
        if($statisPeo){
           $joinPeoNum =  array_sum(array_column($statisPeo, "peoNum")) ;
        }
        // 统计订单数据
        $joinOrderNum = 0 ;
        $sql = "select distinct order_id  from `shop_order_item` where 1=1   and activity_id=". $activity_id."  and product_id=".
        $product_id ." ";
        $statisOrder =  $Order_ItemModel ->sql->getAll($sql);
        if($statisOrder){
           $joinOrderNum =  count($statisOrder) ;
        }

        // 统计实际付款的金额
        
        $orderAmounts = "0.00";
        $sql = "select sum(a.order_item_payment_amount)  as amount  from `shop_order_item`  a left join  `shop_order_info`  b on  
          a.order_id = b.order_id  where 1=1   and  b.order_is_paid=".StateCode::ORDER_PAID_STATE_YES." and activity_id=". $activity_id."  and product_id=".$product_id ." ";

        $statisOrder =  $Order_ItemModel ->sql->getAll($sql);
        if($statisOrder){
           $orderAmounts =  array_sum(array_column($statisOrder, "amount")) ; 
        }

        // 查询这个商品退款的金额
        // `shop_order_return`  order_id  return_refund_amount`   return_state_id RETURN_PROCESS_RECEIPT_CONFIRMATION
         $sql = "select sum(a.return_refund_amount)  as amount  from  `shop_order_return`   a left join   `shop_order_item`  b on  
          a.order_id = b.order_id  where 1=1   and  a.return_state_id=".StateCode::ORDER_PAID_STATE_YES." and b.activity_id=". $activity_id."  and product_id=".$product_id ." ";
         $retuenOrder =  $Order_ItemModel ->sql->getAll($sql);
         if($retuenOrder){
           $returnAmounts =  array_sum(array_column($retuenOrder, "amount")) ; 
         }



    
       $data = array();
       $data["productActivityInfo"] = $rows ; // 活动的商品信息
       // 基础数据信
       $baseInfo = array();
       $baseInfo["joinPeoNum"] = $joinPeoNum ;
       $baseInfo["joinOrderNum"] = $joinOrderNum  ;
       $baseInfo["orderAmounts"] = $orderAmounts -  $returnAmounts ;  // 付款的 - 退款成功的
       $data["baseInfo"] = $baseInfo  ;

       // 运营数据信息
       // 不确定哪里来的
       // 先写上
       $business = array();
       $business["pageBrowserNum"]= 0; // 页面访问次数
       $business["pageBrowserPeoNum"]= 0; // 页面访问人数
       $business["regPoeNum"]= 0; // 注册人数
       $business["regOfrate"]= 0; // 注册转化率
       $business["payPeoNum"]= 0; // 付款人数
       $business["payOfrate"]= 0; // 付款转化率
       $data["business"] = $business  ;

    
         
       $this->render('default', $data);


    }




    
}
