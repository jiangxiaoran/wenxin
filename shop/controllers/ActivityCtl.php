<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ActivityCtl extends PlatformController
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
        $this->name = 'activity-page';
        parent::__construct($ctl, $met, $typ);
    }

    //抽奖操作
    public function doLottery()
    {

        return array();
    }

    public function flash()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $sort = grid_sort();
   

        $activity_type_id_row                        = array(StateCode::ACTIVITY_TYPE_FLASHSALE);
        $activity_item_column['activity_item_state'] =  array(0,1);
        $activity_item_column['activity_type_id']    = $activity_type_id_row;

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $data          = $Store_ActivityBaseModel->getActivityItemLists($activity_item_column,$sort, $page, $rows);
        $data['items'] = $Store_ActivityBaseModel->fixActivityItemData($data['items']);
        $data['activity']=$Store_ActivityBaseModel->getLists(array('activity_type_id'=>StateCode::ACTIVITY_TYPE_FLASHSALE));

        $this->render('default', $data);
    }
    public function flash_item()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $sort = grid_sort();

        $activity_type_id_row                        = StateCode::ACTIVITY_TYPE_FLASHSALE;
        $activity_item_column['activity_item_state'] =  array(1);
        $activity_item_column['activity_type_id']    = $activity_type_id_row;
        //$activity_item_column['activity_item_starttime:>'] = date('Y-m-d '.substr(s("activity_starttime"),-8));//数据错误，应该是数据生成时导致的
        $activity_item_column['activity_item_starttime:like'] = "%".substr(s("activity_starttime"),-8)."%";
       $activity_order_time=date("Y-m-d")." ".substr(s("activity_starttime"),-8);
 
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $data          = $Store_ActivityBaseModel->getActivityItemLists($activity_item_column, $sort, $page, $rows);
        $data['items'] = $Store_ActivityBaseModel->fixActivityItemData($data['items']);
        foreach ($data['items'] as $key=>$val)
        {
             $result[$val['product_id']][] = count(Order_ItemModel::getInstance()->find(array('product_id'=>$val['product_id'],'activity_type_id'=>StateCode::ACTIVITY_TYPE_FLASHSALE,'order_item_time:>='=>$activity_order_time)));
            $result[$val['product_id']][]=$val['product_id'];
        }
        for($i=0;$i<count($data['items']);$i++)
        {

            $res=$result[ $data['items'][$i]['product_id']][0]/ $data['items'][$i]['activity_row']['activity_rule']['discount'][$i]['activity_num_quantity']*100;
            if($res>=100)
            {
                $res= 100;
            }
            $data['items'][$i]['pay_sold']= round($res, 1);
            $data['items'][$i]['pay_sold1']="width:".$res."%";
        }
        $data['activity']=$Store_ActivityBaseModel->getLists(array('activity_type_id'=>StateCode::ACTIVITY_TYPE_FLASHSALE));
        $this->render('default', $data);
    }
    public function flash_time()
    {   

        $store_id            = i('store_id');
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort                = grid_sort();

        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance(); 

        //根据店铺读取活动
        $activity_column_row                     = array();

        if ($store_id)
        {
            $activity_column_row['store_id']         = $store_id;
        }

        //活动状态
        if (isset($_REQUEST['activity_state']))
        {
            $activity_column_row['activity_state']   = i('activity_state');
        }
        else
        {
            $activity_column_row['activity_state']   = array(
                StateCode::ACTIVITY_STATE_WAITING,
                StateCode::ACTIVITY_STATE_NORMAL
            );
        }

        if( $category_id = i('category_id') ){

            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($category_id);
            array_push($category_id_row,$category_id);

            $activity_column_row['category_id'] = $category_id_row;

        }

        $activity_period_rows = Store_ActivityBaseModel::getPeriod();
        $activity_period_now = '';
        
        // 时间段
        $prochtimes = array();
        foreach ($activity_period_rows as $key => $item ) {
            if( $item['state'] === 1 ){
                $activity_period_now = $item['time'];
            }
            $prochtimes[$item['time']] = array("stime"=>$item['stime'],"etime"=>$item['etime']);

        }

        $activity_column_row['activity_period'] = $activity_period_now;
        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_FLASHSALE;

        if( $activity_period = s('time') ){
            $activity_column_row['activity_period'] = $activity_period;
        }
        $activity_column_row['activity_endtime:>=']  = date("Y-m-d H:i:s",time());
        $activity_column_row['activity_starttime:<=']  = date("Y-m-d H:i:s",time());
        
       // 秒杀时长的问题
        $activity_id_row  = $Store_ActivityBaseModel->findKey($activity_column_row);
        
        $column_row = array();
        $column_row['activity_id'] = $activity_id_row;
        $column_row['activity_product_verify'] = 1;
        $column_row['activity_product_endtime:>=']  = date("Y-m-d H:i:s",time());
        $column_row['activity_product_starttime:<=']  = date("Y-m-d H:i:s",time());
        $data = $Store_ActivityProductModel->getLists($column_row, $sort,$page,$rows);

        $data['items'] = $Store_ActivityProductModel->fixActivityData( $data['items']);

        foreach($data['items'] as $k=>$v){ 
              
            $activity_period = $v["activity_period"] ;
            $activity_rule = $v["activity_rule"] ;
            if(isset($prochtimes[$activity_period])){
                // 开始时间
                $stime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["stime"]));
                // 结束时间
                $etime =  strtotime(date("Y-m-d ". $prochtimes[$activity_period]["etime"]));
                if($activity_rule["actDuration"] >0){
                   // 如果秒杀时长设置了，结束时间以秒杀时长为准
                   $etime = $stime + $activity_rule["actDuration"]*60*60;
                }
                $ctime = time();
                if($ctime <=$etime){

                }else{
                  // 已经结束
                  $data['items'][$k]["activity_product_state"] = 2 ;
                   unset($data['items'][$k]);
                   continue ;
                }

               $data['items'][$k]["activity_product_starttime"]  = date("Y-m-d H:i:s",$stime);
               $data['items'][$k]["activity_product_endtime"]  = date("Y-m-d H:i:s",$etime);
               $data['items'][$k]["activity_starttime"]  = $data['items'][$k]["activity_product_starttime"] ;
               $data['items'][$k]["activity_endtime"]  = $data['items'][$k]["activity_product_endtime"];
               $data['items'][$k]["activity_item_starttime"]  = $data['items'][$k]["activity_product_starttime"] ;
               $data['items'][$k]["activity_item_endtime"]  = $data['items'][$k]["activity_product_endtime"];
               
            }

        }
        foreach ($data['items'] as $k=>$v )
        {
            $product_base=Product_BaseModel::getInstance()->getOne($v['product_id']);
            if($product_base['product_state_id']!="1001")
            {
                unset($data['items'][$k]);
            }
        }
        

        $data['items'] = array_values($data['items']);
        $data['period'] = $activity_period_rows;
        for($i=0;$i<count($data['items']);$i++)
        {


            $res=$data['items'][$i]['activity_salenum']/100*100;
            if($res>=100)
            {
                $res= 100;
            }
            $data['items'][$i]['pay_sold']= round($res, 1);
            $data['items'][$i]['pay_sold1']="width:".$res."%";
        }
      
        $this->render('default', $data);
    }



    public function discount()
    {   


        $store_id            = i('store_id');
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $sort                = grid_sort();

    
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance(); 

        //根据店铺读取活动
        $activity_column_row                     = array();

        if ($store_id)
        {
            $activity_column_row['store_id']         = $store_id;
        }

        //活动状态
        if (isset($_REQUEST['activity_state']))
        {
            $activity_column_row['activity_product_state']   = i('activity_state');
        }
        else
        {
            $activity_column_row['activity_product_state']   = array(
                StateCode::ACTIVITY_STATE_WAITING,
                StateCode::ACTIVITY_STATE_NORMAL
            );
        }

        if( $category_id = i('category_id') ){

            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($category_id);
            array_push($category_id_row,$category_id);
            $activity_column_row['category_id'] = $category_id_row;

        }

        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT;
        $activity_column_row['activity_product_verify'] = 1;

        
        $data = $Store_ActivityProductModel->getLists($activity_column_row, $sort,$page,$rows);
        

        $data['items'] = $Store_ActivityProductModel->fixActivityData( $data['items'] );

        foreach ($data['items'] as $k=>$v )
        {
            $product_base=Product_BaseModel::getInstance()->getOne($v['product_id']);
            if($product_base['product_state_id']!="1001")
            {
                unset($data['items'][$k]);
            }
        }


        $data['items'] = array_values($data['items']);


        foreach ($data['items'] as $key=>$val )
        {
            $item=Product_ItemModel::getInstance()->getOne($val['item_id']);
            if($item)
            {
                $data['items'][$key]['item_unit_price']=$item['item_unit_price'];
            }

        }

        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);


        $this->render('default', $data);
    }

    /**
     * 根据条件列出形成的团
     */
    public function listsGroupbooking()
    {
        $page          = i('page', 1);  //当前页码
        $rows          = i('rows', 10); //每页记录条数
        $sort          = grid_sort();
        $sort['gb_id'] = "DESC";
        $data_column   = array();

        $activity_id = i('activity_id', 0);


        if ($activity_id) {
            $data_column['activity_id'] = $activity_id;
        }
        $data          = Activity_GroupbookingModel::getInstance()->getLists($data_column, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);


        $this->render('default', $data);
    }

    public function listsGroupbookingActivity()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $store_id    = i('store_id', 0);
        $category_id = i('category_id', 0);

        $activity_type_id_row                        = array(StateCode::ACTIVITY_TYPE_GROUPBOOKING);
        $activity_item_column['activity_item_state'] = StateCode::ACTIVITY_STATE_NORMAL;
        $activity_item_column['activity_type_id']    = $activity_type_id_row;


        //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
        /* @var $Base_ProductCategoryModel Base_ProductCategoryModel */
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        //商品分类
        if ($category_id) {
            $category_id_row = $Base_ProductCategoryModel->getCategoryIdByParentId($category_id);

            if ($category_id_row) {
                $activity_item_column['category_id'] = $category_id_row;
            } else {
                $activity_item_column['category_id'] = $category_id;
            }
        }

        if ($store_id) {
            $activity_item_column['store_id'] = $store_id;
        }

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $data          = $Store_ActivityBaseModel->getActivityItemLists($activity_item_column, $sort, $page, $rows);
        $data['items'] = $Store_ActivityBaseModel->fixActivityItemData($data['items']);


        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);


        $this->render('default', $data);
    }


    /*************砍价活动开始****************/

    public function pageCutPriceActivity()
    {
        //获取Brand图
        $data['cutprice_banner']       = Base_ConfigModel::getConfig('cutprice_banner');
        $data['cutprice_banner_url']   = Base_ConfigModel::getConfig('cutprice_banner_url');

        //获取用户信息
        if (Zero_Perm::checkUserPerm(true))
        {
            $data['user_row'] = Zero_Perm::getUserRow();
            $user_info_row = User_InfoModel::getInstance()->getOne($data['user_row']['user_id']);
            $data['user_row']['user_avatar'] = $user_info_row['user_avatar'];
        }

        //获取砍价成功列表
        $data['cutprice_success_list']       = array();
        $success_list                  = Activity_CutpriceModel::getInstance()->getLists(array('ac_status'=>StateCode::CUTPRICE_ACTYVITY_SUC),array('ac_datetime'=>'DESC'));
        $user_ids                      = array_column($success_list['items'], 'user_id');
        $user_info_rows = User_InfoModel::getInstance()->get($user_ids);
        $activity_ids   = array_column($success_list['items'], 'activity_id');
        $activity_lists = Store_ActivityBaseModel::getInstance()->find(array('activity_id:in'=>$activity_ids));
        $ac_item_ids    = array_column($success_list['items'], 'ac_item_id');
        if( $success_list ){
            foreach ($success_list['items'] as $key => $val ) {
                $success_list['items'][$key]['user_image']       = $user_info_rows[$val['user_id']]['user_avatar'];
                $success_list['items'][$key]['product_name']     = $activity_lists[$val['activity_id']]['activity_rule']['item_name'];
            }
        }

        $data['cutprice_success_list'] = $success_list['items'];

        //获取用户收货地址
        $data['address'] = array();
        if( Zero_Perm::getUserId() ){
            $userDeliveryAddressModel  = User_DeliveryAddressModel::getInstance();
            $column_row['user_id']     = Zero_Perm::getUserId();
            $sort_row['ud_is_default'] = 'DESC';
            $address         = $userDeliveryAddressModel->getLists($column_row,$sort_row );
            $data['address'] = $address['items'];
        }
        $this->render('default', $data);
    }


    public function listsCutPriceActivity()
    {
        $page            = i('page', 1);  //当前页码
        $rows            = i('rows', 10); //每页记录条数
        $sort            = grid_sort();
        $activity_column = array();
        $store_id        = i('store_id', 0);
        $type            = i('type');

        // 查询活动开始的砍价活动信息
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $where = array();
        $where["activity_type_id"] = StateCode::ACTIVITY_TYPE_CUTPRICE ;
        $where['activity_endtime:>']=date("Y-m-d H:i:s");
        $where['activity_starttime:<=']=date("Y-m-d H:i:s");
        $listactivity = $Store_ActivityBaseModel ->find($where);
        $activity_ids = array_column($listactivity,"activity_id");

        if ($store_id) {
            $activity_column['store_id'] = $store_id;
        }

        $activity_type_id_row                      = array(StateCode::ACTIVITY_TYPE_CUTPRICE);
        $activity_column['activity_item_state'] = array(StateCode::ACTIVITY_STATE_NORMAL, StateCode::ACTIVITY_STATE_WAITING);
        $activity_column['activity_type_id']       = $activity_type_id_row;
        $activity_column['activity_item_endtime:>']=date("Y-m-d H:i:s");
        $activity_column['activity_item_starttime:<=']=date("Y-m-d H:i:s");
        $activity_column['activity_id:IN']= $activity_ids ;

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
      

        $data          = $Store_ActivityBaseModel->getActivityItemLists($activity_column, ["activity_item_starttime"=>"DESC"], $page, $rows);
        $data['items'] = $Store_ActivityBaseModel->fixActivityItemData($data['items']);
        if( Zero_Perm::getUserId() ){
            $Activity_CutpriceModel = Activity_CutpriceModel::getInstance();
            foreach ($data['items'] as $key => $val ) {
                $activity_row = $Activity_CutpriceModel->findOne(array('activity_id'=>$val['activity_id'],'user_id'=>Zero_Perm::getUserId()));
                $data['items'][$key]['activity_parted'] = $activity_row ? true : false;
                $data['items'][$key]['ac_id']           = $activity_row['ac_id'];
            }
        }

        $this->render('default', $data);
    }

    public function homeCutPriceActivity()
    {
        Zero_Perm::checkLogin(true);

        $page            = i('page', 1);  //当前页码
        $rows            = i('rows', 10); //每页记录条数
        $sort            = grid_sort();
        $activity_column = array();

        $activity_column['user_id'] = @Zero_Perm::getUserId();
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Activity_CutpriceModel = Activity_CutpriceModel::getInstance();
        $data          = $Activity_CutpriceModel->getCutPriceLists($activity_column, array('ac_datetime'=>'DESC'), $page, $rows);
        $this->render('default', $data);
    }

    public function listsCutPriceHistory()
    {
        $page            = i('page', 1);  //当前页码
        $rows            = i('rows', 10); //每页记录条数
        $sort            = grid_sort();
        $activity_column = array();

        $column_data['activity_id'] = i('activity_id', 0);
        $column_data['user_id']     = i('user_id', 0);
        $sort_row['activity_id'] = 'DESC';
        /* @var $Activity_CutpriceModel Activity_CutpriceModel */
        /* @var $Activity_CutpriceHistoryModel Activity_CutpriceHistoryModel */
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */

        $Activity_CutpriceModel = Activity_CutpriceModel::getInstance();
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Activity_CutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();

        $activity_row = $Store_ActivityBaseModel->getOne($column_data['activity_id']);

        if (!$Store_ActivityBaseModel->verifyActivity($activity_row)) {
            throw new Zero_Exception_Db(__('该砍价活动不存在!'));
        }

        $cutprice_row = $Activity_CutpriceModel->findOne(array('activity_id' => $column_data['activity_id'], 'user_id' => $column_data['user_id'] ));

        if (!(isset($cutprice_row['ac_id']) && $cutprice_row['ac_id'])) {
            $cutprice_row['ac_id'] = -1;
        }
        $data = $Activity_CutpriceHistoryModel->getLists(array('ac_id' => $cutprice_row['ac_id']), $sort_row, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        $this->render('default', $data);
    }

    public function getCutPriceActivity()
    {
        $activity_id    = i('activity_id', 0);
        $participant_id = i('participant_id', 0);
        $user_id        = i('user_id', 0);
        $data           = array();

        /* @var $Activity_CutpriceModel Activity_CutpriceModel */
        /* @var $Activity_CutpriceHistoryModel Activity_CutpriceHistoryModel */
        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */


        $Activity_CutpriceModel  = Activity_CutpriceModel::getInstance();
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Activity_CutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();

        $activity_row = $Store_ActivityBaseModel->getOne($activity_id);

        if (!$Store_ActivityBaseModel->verifyActivity($activity_row)) {
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }
        if (!$user_id) {
            $user_id = Zero_Perm::getUserId();
        }

        $cutprice_row = $Activity_CutpriceModel->findOne(array('activity_id' => $activity_id, 'user_id' => $user_id));

        if (!$cutprice_row) {
            $cutprice_row = array(
                'activity_id'        => $activity_id,
                'user_id'            => $user_id,
                'ac_sale_price'      => $activity_row['activity_rule']['item_unit_price'],
                'ac_mix_limit_price' => $activity_row['activity_rule']['cut_down_min_limit_price'],
                'ac_datetime'        => get_datetime(),
                'order_id'           => ''
            );
            $cutprice_row['ac_id'] = $Activity_CutpriceModel->add($cutprice_row);
            if (!$cutprice_row['ac_id']) {
                throw new Zero_Exception_Db(__('创建砍价失败!'));
            }
        }
        $data = array_merge($activity_row, $cutprice_row);

        $data['cut_row'] = $Activity_CutpriceHistoryModel->findOne(array('ac_id' => @$cutprice_row['ac_id'], 'user_id' => $participant_id));

        $data['is_cut'] = $data['cut_row'] ? true : false;

        $this->render('default', $data);
    }
    public function addUserCutPriceActivity(){
        Zero_Perm::checkLogin(true);

        $activity_id =  request_int('activity_id');
        $product_item_id     =  request_int('product_item_id');
        $address_id  =  request_int('address_id',0);
        $ac_id=i('ac_id');
        $data = array();
        $storeActivityBaseModel= Store_ActivityBaseModel::getInstance();
        $storeActivityItemModel= Store_ActivityItemModel::getInstance();
        $activityCutpriceModel = Activity_CutpriceModel::getInstance();
        $activityCutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();

        $user_id = Zero_Perm::getUserId();

        //砍价活动信息
        $activity_row = $storeActivityBaseModel->getOne($activity_id);
        if (!$storeActivityBaseModel->verifyActivity($activity_row)) {
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }

        //活动商品信息
        $activity_item = $storeActivityItemModel->findOne( array('activity_id' => $activity_id) );
        if( !$storeActivityItemModel->verifyActivityItem($activity_item)){
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }

        //用户是否已参加此次活动
        $cutprice_row = $activityCutpriceModel->findOne(array('activity_id' => $activity_id, 'user_id' => $user_id));
         
         $user_htlps= $activityCutpriceHistoryModel->lists(array('activity_id' => $activity_id, 'ach_type' => 2,'ac_id'=>$ac_id));
          
         if( !$cutprice_row || count($user_htlps['items'])==1  ){
            //活动规则
            $activity_rule = $activity_row['activity_rule'];

            $cutprice_row = array(
                'ac_sale_price' => $activity_rule['item_unit_price'],
                'ac_mix_limit_price' => $activity_rule['cut_down_min_limit_price']
            );

            if($ac_id)
            {
  $cut_down_price = $storeActivityBaseModel::getCutDownPriceAgain($activity_row, $cutprice_row);
            }else{
  $cut_down_price = $storeActivityBaseModel::getCutDownPrices($activity_row, $cutprice_row);
            }

             if($ac_id)
             {
                 $cutprice_row = $activityCutpriceModel->getOne( $ac_id );

                 if( !$cutprice_row ){
                     throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
                 }
                 //如果砍价已经到底线 砍价金额等于商品金额减砍价底线 砍价单状态更新为已砍完
                 $can_cut_down_price = $cutprice_row['ac_sale_price'] - $cutprice_row['ac_mix_limit_price'] - $cutprice_row['ac_cut_price'];
                 $cut_down_price = min( $cut_down_price,$can_cut_down_price );
                 $status = ( $cut_down_price >= $can_cut_down_price ) ? StateCode::CUTPRICE_ACTYVITY_SUC : StateCode::CUTPRICE_ACTYVITY_ING;
                 $rs_row = array();
                 //开启事务
                 $activityCutpriceModel->sql->startTransactionDb();
                 $ac_data_s  = array(
                     'ac_status'         => $status,
                     'ac_cut_price'      => $cutprice_row['ac_cut_price'] + $cut_down_price,
                 );

                 $ac_flag_s = $activityCutpriceModel->edit( $ac_id,$ac_data_s );

                 $user_row = Zero_Perm::getUserRow();
                 if( $ac_flag_s ){
                     $ac_data  = array(
                         'activity_id'       => $activity_id,
                         'user_id'           => $user_id,
                         'user_name'         => $user_row['user_account'],
                         'ac_sale_price'     => $activity_rule['item_unit_price'],
                         'ac_mix_limit_price'=> $activity_rule['cut_down_min_limit_price'],
                         'ac_datetime'       => get_datetime(),
                         'ac_status'         => $status,
                         'ac_ud_id'          => $address_id,
                         'ac_item_id'        => $activity_item['activity_item_id'],
                         'ac_cut_price'      => $cut_down_price,
                         'product_item_id'   => $product_item_id,
                     );
                 }

                 $ac_flag = $activityCutpriceModel->add( $ac_data,true );

             }else{
                 //如果砍价已经到底线 砍价金额等于商品金额减砍价底线 砍价单状态更新为已砍完
                 $status = ( $cut_down_price >= ($activity_rule['item_unit_price'] - $activity_rule['cut_down_min_limit_price']) ) ? StateCode::CUTPRICE_ACTYVITY_SUC : StateCode::CUTPRICE_ACTYVITY_ING;
                 $rs_row = array();
                 //开启事务
                 $activityCutpriceModel->sql->startTransactionDb();
                 $user_row = Zero_Perm::getUserRow();
                 $ac_data  = array(
                     'activity_id'       => $activity_id,
                     'user_id'           => $user_id,
                     'user_name'         => $user_row['user_account'],
                     'ac_sale_price'     => $activity_rule['item_unit_price'],
                     'ac_mix_limit_price'=> $activity_rule['cut_down_min_limit_price'],
                     'ac_datetime'       => get_datetime(),
                     'ac_status'         => $status,
                     'ac_ud_id'          => $address_id,
                     'ac_item_id'        => $activity_item['activity_item_id'],
                     'ac_cut_price'      => $cut_down_price,
                     'product_item_id'   => $product_item_id,
                 );

                 if($ac_id)
                 {
                     $ac_flag = $activityCutpriceModel->edit($ac_id,array('ac_cut_price'=>$cut_down_price),true);

                 }
                 $ac_flag = $activityCutpriceModel->add( $ac_data,true );


             }
            check_rs($ac_flag, $rs_row);

            if( $ac_flag ){
                if( $ac_id)
                {
                $ach_data  = array(
                    'activity_id'  => $activity_id,
                    'user_id'      => $user_id,
                    'user_name'    => $user_row['user_account'],
                    'ach_price'    => $cut_down_price,
                    'ach_datetime' => get_datetime(),
                    'item_id'      => $product_item_id,
                    'ac_id'        => $ac_id,
                    'ach_type'     => StateCode::CUTPRICE_ACTYVITY_TYPE_SELF,//自砍
                    'ach_times'    => 1,//第一刀
                );
                }else{
                $ach_data  = array(
                    'activity_id'  => $activity_id,
                    'user_id'      => $user_id,
                    'user_name'    => $user_row['user_account'],
                    'ach_price'    => $cut_down_price,
                    'ach_datetime' => get_datetime(),
                    'item_id'      => $product_item_id,
                    'ac_id'        => $ac_flag,
                    'ach_type'     => StateCode::CUTPRICE_ACTYVITY_TYPE_SELF,//自砍
                    'ach_times'    => 1,//第一刀
                );

                }

            }

            $ach_flag = $activityCutpriceHistoryModel->add( $ach_data );
            check_rs($ach_flag, $rs_row);

            $data['ac_id'] = $ac_flag;
            if (is_ok($rs_row) && $activityCutpriceModel->sql->commitDb()) {

                $msg = __('操作成功');
                $status = 200;
            } else {
                $activityCutpriceModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        } else {

            $data   = array();
            $msg    = __('已经参与活动');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);
    }

    public function getCutPriceActivityDetail(){

        $ac_id = i('ac_id');

        $storeActivityBaseModel= Store_ActivityBaseModel::getInstance();
        $storeActivityItemModel= Store_ActivityItemModel::getInstance();
        $activityCutpriceModel = Activity_CutpriceModel::getInstance();
        $activityCutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();
        $productBaseModel      = Product_BaseModel::getInstance();
        $Product_ItemModel = new Product_ItemModel();
        $cutprice_row = $activityCutpriceModel->getOne( $ac_id );
        if( !$cutprice_row ){
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }
        $activity_id = $cutprice_row['activity_id'];

        //砍价活动信息
        $activity_row = $storeActivityBaseModel->getOne($activity_id);
        if (!$storeActivityBaseModel->verifyActivity($activity_row)) {
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }

        //活动商品信息
        $activity_item = $storeActivityItemModel->findOne( array('activity_id' => $activity_id) );
        if( !$storeActivityItemModel->verifyActivityItem($activity_item)){
            throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
        }
        //砍价发起人信息
        $user_info_row = User_InfoModel::getInstance()->getOne($cutprice_row['user_id']);
        $cutprice_row['user_avatar'] = $user_info_row['user_avatar'];

        $data = array_merge($activity_row,$activity_item,$cutprice_row);

        //商品信息
        $product_base  = $productBaseModel->getOne( $data['product_id'] );
        $data['product_name']  = $product_base['product_name'];
        $data['product_image'] = $product_base['product_image'];
        $data['item_name'] = "";
        $where = array() ;
        $where["item_id"] = $data['item_id'] ;
        $proItemInfo = $Product_ItemModel ->findOne($where );
        if($proItemInfo){
           if(is_array($proItemInfo["item_name"])){
              $data['item_name'] = implode(" ",$proItemInfo["item_name"]) ;
           }else{
             $data['item_name'] = $proItemInfo["item_name"] ;
           }
        }

        //剩余砍价金额
        $data['cutprice_rest'] = round($data['ac_sale_price'] - $data['ac_cut_price'] - $data['ac_mix_limit_price'],2);

        //砍价进度
        $data['cutprice_progress'] = sprintf("%.2f",$data['ac_cut_price'] / ( $data['ac_sale_price'] - $data['ac_mix_limit_price'] )) * 100;

        //判断用户是否是砍价的发起方
        if( Zero_Perm::getUserId() && Zero_Perm::getUserId() == $data['user_id'] ){
            $data['user_is_initiator'] = true;
        } else {
            $data['user_is_initiator'] = false;
        }

        //帮砍信息
        $user_history = $activityCutpriceHistoryModel->findOne(array('activity_id'=>$activity_id,'user_id'=>Zero_Perm::getUserId(),'ac_id'=>$ac_id));

        if( $data['user_is_initiator'] ){
            if( !$user_history ){
                throw new Zero_Exception_Db(__('信息有误'));
            }

            //分享后可多砍一刀
            if( $user_history['ach_times'] > 1 ){
                $cut_down_share_price = 0;

            } else {
                $activity_rule = $activity_row['activity_rule'];
                switch ( $activity_rule['cut_down_type'] ) {
                    case 1:
                        $cut_down_share_price = $activity_rule['cut_down_share_fixed_price'];  //固定金额
                        break;
                    case 2:
                        //产生一个随机的价格
                        $cut_down_share_min_price = $activity_rule['cut_down_share_min_price'] * 100;
                        $cut_down_share_max_price = $activity_rule['cut_down_share_max_price'] * 100;
                        $cut_down_share_price     = rand($cut_down_share_min_price,$cut_down_share_max_price) / 100;
                        break;
                }
            }

            $data['user_self_cut_price']  = $user_history['ach_price'];
            $data['cut_down_share_price'] = $cut_down_share_price;
        } else {
            $data['user_help_parted'] = $user_history ? true : false;
        }

        //帮砍团
        $user_help    = $activityCutpriceHistoryModel->find(array('activity_id'=>$activity_id,'ac_id'=>$ac_id),array('ach_datetime'=>'DESC'));
        $help_user_id = array_column($user_help, 'user_id');
        $help_user_rows = User_InfoModel::getInstance()->get($help_user_id);

        if( $user_help ){
            foreach ($user_help as $key => $value) {
                if(preg_match('/^[1][0-9]{10}$/', $value['user_name'])){
                    $user_help[$key]['user_name'] = substr_replace($value['user_name'],'***','1','-1');
                }
                $user_help[$key]['user_avatar'] = $help_user_rows[$value['user_id']]['user_avatar'];
            }
        }
        $data['user_help'] = array_values($user_help);

        //收货地址
        $address = array();
        if( Zero_Perm::getUserId() ){
            $userDeliveryAddressModel  = User_DeliveryAddressModel::getInstance();
            $column_row['user_id']     = Zero_Perm::getUserId();
            $sort_row['ud_is_default'] = 'DESC';
            $address         = $userDeliveryAddressModel->getLists($column_row,$sort_row );
            $address = $address['items'];
        }
        $data['address'] = $address;

        //活动规则
        $activity_rules = Base_ConfigModel::getConfig('cutprice_rules');
        $data['cutprice_rules'] = $activity_rules;
        
        $ach_num=0;
        $ach_typs=0;
        foreach ($data['user_help'] as $key => $value) {
          if($value['ach_type']==2)
          {
            $ach_num+=1;
          }
          if($value['ach_type']==1)
          {
            $ach_typs+=1;
          }
        }
        if($ach_num==1 && $data['ac_status']==1 && Zero_Perm::getUserId()==$data['user_id'] &&  $ach_typs==1  )
        {
            $data['ac_status']=6;
        }

        $this->render('default', $data);
    }

    //帮砍
    public function helpUserCutPriceActivity()
    {
        Zero_Perm::checkLogin(true);
        $ac_id  = i('ac_id');

        $storeActivityBaseModel= Store_ActivityBaseModel::getInstance();
        $storeActivityItemModel = Store_ActivityItemModel::getInstance();
        $activityCutpriceModel  = Activity_CutpriceModel::getInstance();
        $activityCutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();
        {
            $cutprice_row = $activityCutpriceModel->getOne( $ac_id );

            if( !$cutprice_row ){
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }
            $activity_id = $cutprice_row['activity_id'];

            //砍价活动信息
            $activity_row = $storeActivityBaseModel->getOne($activity_id);

            if (!$storeActivityBaseModel->verifyActivity($activity_row)) {
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }

            //活动商品信息
            $activity_item = $storeActivityItemModel->findOne( array('activity_id' => $activity_id) );
            if( !$storeActivityItemModel->verifyActivityItem($activity_item)){
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }

            //是否已经帮助砍价
            $user_id       = Zero_Perm::getUserId();
            $user_help = $activityCutpriceHistoryModel->findOne( array('ac_id'=>$ac_id,'user_id'=>$user_id) );
            if( $user_help ){
                return  $this->render('default', array(), __('已经帮助好友砍过价'), 240);
            }

            $cut_down_price = $storeActivityBaseModel::getCutDownPrice($activity_row, $cutprice_row);

            //如果砍价已经到底线 砍价金额等于商品金额减砍价底线 砍价单状态更新为已砍完
            $can_cut_down_price = $cutprice_row['ac_sale_price'] - $cutprice_row['ac_mix_limit_price'] - $cutprice_row['ac_cut_price'];
            $cut_down_price = min( $cut_down_price,$can_cut_down_price );

            $status = ( $cut_down_price >= $can_cut_down_price ) ? StateCode::CUTPRICE_ACTYVITY_SUC : StateCode::CUTPRICE_ACTYVITY_ING;

            $rs_row = array();
            //开启事务
            $activityCutpriceModel->sql->startTransactionDb();
            $ac_data  = array(
                'ac_status'         => $status,
                'ac_cut_price'      => $cutprice_row['ac_cut_price'] + $cut_down_price,
            );

            $ac_flag = $activityCutpriceModel->edit( $ac_id,$ac_data );
            check_rs($ac_flag, $rs_row);

            $user_row = Zero_Perm::getUserRow();
            if( $ac_flag ){
                $ach_data  = array(
                    'activity_id'  => $activity_id,
                    'user_id'      => $user_id,
                    'user_name'    => $user_row['user_account'],
                    'ach_price'    => $cut_down_price,
                    'ach_datetime' => get_datetime(),
                    'item_id'      => $activity_item['item_id'],
                    'ac_id'        => $ac_id,
                    'ach_type'     => StateCode::CUTPRICE_ACTYVITY_TYPE_HELP,//自砍
                    'ach_times'    => 1,//第一刀
                );
            }

            $ach_flag = $activityCutpriceHistoryModel->add( $ach_data );
            check_rs($ach_flag, $rs_row);

            $data = $ach_data;
            $data['cut_price']   = $cutprice_row['ac_cut_price'] + $cut_down_price;
            $data['rest_price']  = round($cutprice_row['ac_sale_price'] - $cutprice_row['ac_cut_price'] - $cut_down_price - $cutprice_row['ac_mix_limit_price'],2);
            $user_info_row       = User_InfoModel::getInstance()->getOne($user_row['user_id']);
            $data['user_avatar'] = $user_info_row['user_avatar'];

        }


        if (is_ok($rs_row) && $activityCutpriceModel->sql->commitDb())
        {
            $status = 200;
            $msg    = $msg ? $msg : 'success';
        }
        else
        {
            $activityCutpriceModel->sql->rollBackDb();
            $status = 250;
            $msg    = $msg ? $msg : 'failure';
            $data   = array();
        }
        $this->render('default', $data,$msg,$status);
    }

    public function editUserCutPriceActivity(){
        Zero_Perm::checkLogin(true);
        $ac_id  = i('ac_id');
        $storeActivityBaseModel= Store_ActivityBaseModel::getInstance();
        $storeActivityItemModel = Store_ActivityItemModel::getInstance();
        $activityCutpriceModel  = Activity_CutpriceModel::getInstance();

        $activityCutpriceHistoryModel = Activity_CutpriceHistoryModel::getInstance();
        {
            $cutprice_row = $activityCutpriceModel->getOne( $ac_id );

            if( !$cutprice_row ){
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }
            $activity_id = $cutprice_row['activity_id'];

            //砍价活动信息
            $activity_row = $storeActivityBaseModel->getOne($activity_id);

            if (!$storeActivityBaseModel->verifyActivity($activity_row)) {
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }

            //活动商品信息
            $activity_item = $storeActivityItemModel->findOne( array('activity_id' => $activity_id) );
            if( !$storeActivityItemModel->verifyActivityItem($activity_item)){
                throw new Zero_Exception_Db(__('该活动不存在或已结束!'));
            }

            //是否已经帮助砍价
            $user_id       = Zero_Perm::getUserId();
            $user_help = $activityCutpriceHistoryModel->findOne( array('ac_id'=>$ac_id,'user_id'=>$user_id) );
            if( @$user_help['ach_times'] >= 2 ){
                return  $this->render('default', array(), __('已经多砍一刀'), 240);
            }

            $cut_down_price = $storeActivityBaseModel::getCutDownPrice($activity_row, $cutprice_row);

            //如果砍价已经到底线 砍价金额等于商品金额减砍价底线 砍价单状态更新为已砍完
            $can_cut_down_price = $cutprice_row['ac_sale_price'] - $cutprice_row['ac_mix_limit_price'] - $cutprice_row['ac_cut_price'];
            $cut_down_price = min( $cut_down_price,$can_cut_down_price );
            $status = ( $cut_down_price >= $can_cut_down_price ) ? StateCode::CUTPRICE_ACTYVITY_SUC : StateCode::CUTPRICE_ACTYVITY_ING;

            $rs_row = array();
            //开启事务
            $activityCutpriceModel->sql->startTransactionDb();
            $ac_data  = array(
                'ac_status'         => $status,
                'ac_cut_price'      => $cutprice_row['ac_cut_price'] + $cut_down_price,
            );

            $ac_flag = $activityCutpriceModel->edit( $ac_id,$ac_data );
            check_rs($ac_flag, $rs_row);

            $user_row = Zero_Perm::getUserRow();
            if( $ac_flag ){
                $ach_data  = array(
                    'ach_price'    => $cut_down_price + @$user_help['ach_price'],
                    'ach_datetime' => get_datetime(),
                    'ach_times'    => 2,//第二刀
                );
                $ach_flag = $activityCutpriceHistoryModel->edit( $user_help['ach_id'],$ach_data );
                check_rs($ach_flag, $rs_row);
            }

            $data['cut_price']          = $cutprice_row['ac_cut_price'] + $cut_down_price;
            $data['rest_price']         = max($cutprice_row['ac_sale_price'] - $cutprice_row['ac_mix_limit_price'] - $cutprice_row['ac_cut_price'] - $cut_down_price,0);
            $data['ach_price']          = $cut_down_price + @$user_help['ach_price'];
            $data['ac_status']          = $status;

        }

        if (is_ok($rs_row) && $activityCutpriceModel->sql->commitDb())
        {
            $status = 200;
            $msg    = $msg ? $msg : 'success';
        }
        else
        {
            $activityCutpriceModel->sql->rollBackDb();
            $status = 250;
            $msg    = $msg ? $msg : 'failure';
            $data   = array();
        }

        $this->render('default', $data,$msg,$status);
    }

    public function editCutPriceActivityAddress(){
        $ac_id   = i('ac_id');
        $ud_id   = i('ud_id');
        if( !User_DeliveryAddressModel::getInstance()->getOne( $ud_id) ){
            throw new Zero_Exception_Db(__('地址信息不存在!'));
        }
        $flag = Activity_CutpriceModel::getInstance()->edit( $ac_id, array('ac_ud_id' => $ud_id));
        if( $flag ){
            $status = 200;
            $msg    = __('success');
            $data['ac_id'] = $ac_id;
            $data['ud_id'] = $ud_id;
        } else {
            $status = 250;
            $msg    = __('failure');
            $data   = array();
        }
        $this->render('default', $data,$msg,$status);
    }
    /*************砍价活动结束****************/
    
    /**
     * 过滤出活动。不符要求的活动都关闭掉
     * @return [type] [description]
     */
    public function  filterActivitys(){

        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        $Store_ActivityBaseModel -> checkActivityStatus();


    }

    public function preSale()
    {   


        $store_id            = i('store_id');
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 12); //每页记录条数
        $sort                = grid_sort();

    
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance(); 
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        //根据店铺读取活动
        $activity_column_row                     = array();

        if ($store_id)
        {
            $activity_column_row['store_id']         = $store_id;
        }

        //活动状态
        if (isset($_REQUEST['activity_state']))
        {
            $activity_column_row['activity_product_state']   = i('activity_state');
        }
        else
        {
            $activity_column_row['activity_product_state']   = array(
                //StateCode::ACTIVITY_STATE_WAITING,
                StateCode::ACTIVITY_STATE_NORMAL
            );
        }

        if( $category_id = i('category_id') ){

            $category_id_row = Base_ProductCategoryModel::getInstance()->getCategoryIdByParentId($category_id);
            array_push($category_id_row,$category_id);
            $activity_column_row['category_id'] = $category_id_row;

        }

        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_PRE;
        $activity_column_row['activity_product_verify'] = 1;
        //商品名搜索
        $keyword = s('keyword');
        if($keyword){
            $Product_BaseModel = new Product_BaseModel();
            $where_row = array();
            $where_row['product_name:LIKE'] = '%'.$keyword.'%';  
            $product_base = $Product_BaseModel->find($where_row);
            $product_ids = array_column($product_base, 'product_id');

            $activity_column_row['product_id'] = $product_ids;
        }
        $row = $Store_ActivityBaseModel->find(array('activity_type_id'=>1142));
        $activity_ids = [];
        foreach ($row as $key => $value) {
            if(strtotime($value['activity_rule']['balance_endtime'])>time()){
                $activity_ids[] = $value['activity_id'];
            }
        }

        $activity_column_row['activity_id'] = $activity_ids;
        $data = $Store_ActivityProductModel->getLists($activity_column_row, $sort,$page,$rows);
        

        $data['items'] = $Store_ActivityProductModel->fixActivityData( $data['items'] );

        foreach ($data['items'] as $k=>$v )
        {
            $product_base=Product_BaseModel::getInstance()->getOne($v['product_id']);
            $data['items'][$k]['product_price'] = $v['activity_deposit_price']+$v['activity_balance_price'];
           
            
        }


        $data['items'] = array_values($data['items']);



        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);


        $this->render('default', $data);
    }


}