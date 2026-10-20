<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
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
class Api_Store_ActivityBaseCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $storeActivityBaseModel = null;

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

        //$this->storeActivityBaseModel = new Store_ActivityBaseModel();
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $this->model = $this->storeActivityBaseModel;
    }

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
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
        if ($activity_id = i('activity_id')) {
            $column_row['activity_id'] = $activity_id;
        }

        if ($activity_title = s('activity_title')) {
            $column_row['activity_title:LIKE'] = '%' . $activity_title . '%';
        }

        if ($user_id = i('user_id')) {
            $column_row['user_id'] = $user_id;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        } else {

        }

        if ($activity_type_id = i('activity_type_id')) {
            $column_row['activity_type_id'] = $activity_type_id;
        }

        $data = $this->storeActivityBaseModel->getLists($column_row, ['activity_id'=>'desc'], $page, $rows);
        $Store_ActivityItemModel = new Store_ActivityItemModel();
        $Store_ActivityProductModel = new Store_ActivityProductModel();


        //读取店铺意义何在？
        $store_id_row = array_column_unique($data['items'], 'store_id');
        $store_rows = Store_BaseModel::getInstance()->get($store_id_row);
        $curtime = date("Y-m-d H:i:s");
        foreach ($data['items'] as $key => $activity_row) {

           
            $activity_id = $activity_row['activity_id'];

            if($activity_row['activity_starttime'] <= $curtime && $activity_row['activity_endtime'] > $curtime && $activity_row['activity_state']==0){
                // 变成活动开始
                $this->storeActivityBaseModel->editState($activity_row['activity_id'],1);
                $activity_row['activity_state'] = 1 ;
                $data['items'][$key]["activity_state"] = $activity_row['activity_state'];

                // 修改活动商品表信息
                $where = array();
                $where["activity_id"] = $activity_id;
                $itemList = $Store_ActivityItemModel -> find($where);
                foreach($itemList as $k=>$v){
                    $activity_item_id = $v["activity_item_id"] ;
                    $firow = array();
                    $firow["activity_item_state"] = 1;
                    $Store_ActivityItemModel ->edit($activity_item_id,$firow);
                }
                $where = array();
                $where["activity_id"] = $activity_id;
                $itemList = $Store_ActivityProductModel -> find($where);
                foreach($itemList as $k=>$v){
                    $activity_product_id = $v["activity_product_id"] ;
                    $firow = array();
                    $firow["activity_product_state"] = 1;
                    $Store_ActivityProductModel ->edit($activity_product_id,$firow);
                }

                
            }
            
            if($activity_row['activity_endtime'] <= date("Y-m-d H:i:s") && $activity_row['activity_state']==1 )
            {
                // 活动已经结束变成活动结束
                $this->storeActivityBaseModel->editState($activity_row['activity_id'],2);
                $activity_row['activity_state'] = 2 ;
                $data['items'][$key]["activity_state"] = $activity_row['activity_state'];


                // 修改活动商品表信息
                $where = array();
                $where["activity_id"] = $activity_id;
                $itemList = $Store_ActivityItemModel -> find($where);
                foreach($itemList as $k=>$v){
                    $activity_item_id = $v["activity_item_id"] ;
                    $firow = array();
                    $firow["activity_item_state"] = 2;
                    $Store_ActivityItemModel ->edit($activity_item_id,$firow);
                }
                $where = array();
                $where["activity_id"] = $activity_id;
                $itemList = $Store_ActivityProductModel -> find($where);
                foreach($itemList as $k=>$v){
                    $activity_product_id = $v["activity_product_id"] ;
                    $firow = array();
                    $firow["activity_product_state"] = 2;
                    $Store_ActivityProductModel ->edit($activity_product_id,$firow);
                }

                


            }

            $data['items'][$key]['store_name'] = $store_rows[$activity_row['store_id']]['store_name'];

            if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE) {
                $data['items'][$key]['item_number'] = count($activity_row['activity_rule']['discount']);
            }
            if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_RED_ENVELOPES) {
                $data['items'][$key]['item_number'] = count($activity_row['activity_rule']['discount']);
            }

            if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION) {
                $data['items'][$key]['item'] = Product_ItemModel::getInstance()->getItem($activity_row['activity_rule']['requirement']['buy']['item'], false);
            }elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN){
                // 加价购功能
                $data['items'][$key]['item'] = Product_ItemModel::getInstance()->getItem($activity_row['activity_rule']['requirement']['buy']['item'], false);
            } else {
                $data['items'][$key]['item'] = $this->storeActivityBaseModel->getActivityAllItem($activity_row);

            }
        }
        for($i=0;$i<count($data['items']);$i++)
        {
            $data['items'][$i]['activity_rule']['store_category_ids']=explode(',',$data['items'][$i]['activity_rule']['store_category_ids']);
       }
        for($i=0;$i<count($data['items']);$i++)
        {
            $base_category_rows = Base_ProductCategoryModel::getInstance()->get($data['items'][$i]['activity_rule']['store_category_ids']);
            $res = array();
            foreach ($base_category_rows as $key=>$val)
            {
                $res[] =$val['category_name'];
            }
            $data['items'][$i]['activity_rule']['store_category_ids'] =implode($res,",");
        }
        $store_ids = array_map('store_id', $data['items']);
        foreach ($data['items'] as $key=>$val )
        {
            $store_ids[]=$val['store_id'];
        }
        $store=Store_BaseModel::getInstance()->get($store_ids);
        for($i=0;$i<count($data['items']);$i++)
        {
            if($data['items'][$i]['store_id']==$store['items'][$i]['store_id'])
            {
                $data['items'][$i]['store_name']=$store['items'][$i]['store_name'];
            }
       }

        $this->render('default', $data);
     }


    /**
     * 活动商品
     *
     * @access public
     */
    public function productItems(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $where = [
            'product_state_id' => StateCode::PRODUCT_STATE_NORMAL,
            'store_is_open' => 1,
            'store_id' => Zero_Perm::getStoreId()
        ];
        if (request_int('category_id'))
        {
            $where['category_id'] = request_int('category_id');
        }

        if ($product_name = request_string('product_name'))
        {
            $where['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        $productIds = Product_IndexModel::getInstance()->findKey($where);
        $column_row['product_id'] = $productIds;

        //排除已经参加了活动的商品
        $where = [
            'store_id' => Zero_Perm::getStoreId(),
            'activity_state' => [0,1],
            'activity_endtime:>=' => get_datetime()
        ];
        $activityIds = Store_ActivityBaseModel::getInstance()->findKey($where);

        $where = array();
        $where["store_id"] =Zero_Perm::getStoreId();
        $where["activity_id:IN"] = $activityIds;
        $where["activity_item_verify:NOT IN"] = array(2);

        $activityItemLists = Store_ActivityItemModel::getInstance()->find($where);
        $itemIds = array_column($activityItemLists,'item_id');
        $plusItemLists = Plus_ProductItemModel::getInstance()->find(array('store_id'=>Zero_Perm::getStoreId()));
        $plusItemIds = array_column($plusItemLists, 'item_id');
        $itemIds = array_merge($itemIds,$plusItemIds);
        if($itemIds){
            $column_row['item_id:NOT IN'] = $itemIds;
        }
        
        $data = Product_ItemModel::getInstance()->getLists($column_row, array(), $page, $rows);
        if($data){
            $productIds = array_column($data['items'],'product_id');
            $productLists = Product_BaseModel::getInstance()->get($productIds);
            foreach ($data['items'] as $key => $item){
                if($productLists[$item['product_id']]){
                    $data['items'][$key] = array_merge($item,$productLists[$item['product_id']]);
                    $data['items'][$key]["item_name"] = $data['items'][$key]["product_name"];
                }
            }
        }
        //判断商品是否审核
        foreach ($data['items'] as $k=>$v )
        {
            if($v['product_id'])
            {
                $product_index=Product_IndexModel::getInstance()->getOne($v['product_id']);
                if($product_index['product_verify_id']!=3001)
                {
                    unset($data['items'][$k]);
                }
            }
        }
        $data['items']=array_values($data['items']);
        $this->render('default', $data);
    }

    /**
     * 修改店铺红包 新人注册是否赠送红包
     */
    public function enableActivity(){
        $data = array();
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $activity_id =  s('activity_id');
            $activity_new_user_enable =  s('activity_new_user');

            $storeActivit = $this->storeActivityBaseModel->getOne($activity_id);

            //正常活动
            if($storeActivit && $storeActivit['activity_state'] == StateCode::ACTIVITY_STATE_NORMAL){


                $flag = $this->storeActivityBaseModel->edit($activity_id, array('activity_new_user'=>$activity_new_user_enable));

                if($flag){
                    $msg    = __('操作成功');
                    $status = 200;
                }else{

                    $msg    = __('操作失败');
                    $status = 250;
                }

            }else{
                $msg    = __('活动不存在或已关闭！无法设置');
                $status = 250;
            }

//

        }else{

            $msg    = __('操作失败');
            $status = 250;
        }



        $this->render('default', $data, $msg, $status);
    }

    
    /**
     * 删除活动商品
     * 根据产品的id
     * @return [type] [description]
     */
    public function deleteActivityPro(){

         $product_id =  s('product_id');
         if($product_id >0){

         }else{
               
            $msg    = __('产品id不存在');
            $status = 250;
            $data = array();
            $this->render('default', $data, $msg, $status);

         }
        
        $Store_ActivityItemModel = new Store_ActivityItemModel();
        $Store_ActivityProductModel = new Store_ActivityProductModel();
        $Product_IndexModel = new Product_IndexModel();

        $where = array();
        $where["product_id"] = $product_id;
        $item = $Store_ActivityItemModel -> find($where);
        if($item){
           $activity_item_id = array_column($item ,"activity_item_id");
           $flag1 = $Store_ActivityItemModel  -> remove($activity_item_id);
        }
        $where = array();
        $where["product_id"] = $product_id;
        $activityPro = $Store_ActivityProductModel -> find($where);
        if($activityPro){
            $activity_product_id = array_column($activityPro ,"activity_product_id");
            $flag1 = $Store_ActivityProductModel  -> remove($activity_product_id);
        }

        $colum_row = array();
        $colum_row["activity_type_id"] = 0 ;
        $colum_row["activity_type_ids"] = "" ;
        $flag1 =$Product_IndexModel ->edit($product_id, $colum_row,false);

        $msg    = __('操作成功');
        $status = 200;
        $data = array();
        $this->render('default', $data, $msg, $status);


    }


    /**
     * 读取活动-通过插件实现
     *
     * @access public
     */
    public function get()
    {
        $activity_id = i('activity_id'); //活动编号 ","分割

        $rows = $this->storeActivityBaseModel->getOne($activity_id);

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
    public function detail()
    {
        $activity_id = i('activity_id'); //活动编号 ","分割

        $data = $this->storeActivityBaseModel->getOne($activity_id);

        $activity_product = Store_ActivityProductModel::getInstance()->find(array('activity_id' => $data['activity_id']));
        $activity_item    = Store_ActivityItemModel::getInstance()->find(array('activity_id' => $data['activity_id']));

        $product_id_row   = array_column_unique($activity_product,'product_id');
        $product_row      = Product_BaseModel::getInstance()->get( $product_id_row );
        $item_row         = Product_ItemModel::getInstance()->find(array('product_id' => $product_id_row,'item_enable' => 1001));

        $Product_IndexModel = Product_IndexModel::getInstance() ;
        $productIndex_row = $Product_IndexModel ->get($product_id_row) ;

        $activity_item_row = array();
        foreach ($activity_item as $key => $item) {
            $activity_item_row[$item['item_id']] = $item;
        }

        $activity_item_group = array();
        foreach ($item_row as $key => $item) {
            if( $activity_item_row[$item['item_id']] ){
                $item = array_merge($item,$activity_item_row[$item['item_id']]);
                $item['selected'] = true;
            }

            $activity_item_group[$item['product_id']][$key] = $item;
        }

        $category_id = 0 ;
        $activity_product_group = array();
        foreach ($activity_product as $key => $product) {
            if($product_row[$product['product_id']] ){
                $productIndexInfo =  $productIndex_row[$product['product_id']] ;
                $product["category_id"] = $productIndexInfo["category_id"];
                $product = array_merge($product_row[$product['product_id']],$product);
            }else{
                unset($activity_product[$key]);
                continue ;
            }
            $activity_product_group[$product['product_id']] = $product;
            $activity_product_group[$product['product_id']]['items'] = array_values($activity_item_group[$product['product_id']]);
        }
        if($activity_product_group){
          $data['product'] = array_values($activity_product_group);
        }
        $this->render('default', $data);
    }


    /**
     * 添加活动-通过插件实现
     *
     * @access public
     */
    public function add()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        $data['activity_title']     = s('activity_title'); // 活动标题
        $data['activity_remark']    = s('activity_remark'); // 活动说明
        $data['activity_name']      = $data['activity_title']; // 活动说明
        $data['activity_type_id']   = i('activity_type_id'); // 活动类型
        $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
        $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
        $data['activity_type']      = i('activity_type'); // 活动结束时间


        if ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_VOUCHER) {
            $data['activity_rule']['voucher_image']                   = s('voucher_image');
            $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
            $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
            $data['activity_rule']['voucher_price']                   = i('voucher_price');
            $data['activity_rule']['voucher_end_date']                = s('activity_endtime');
            $data['activity_rule']['voucher_start_date']              = s('activity_starttime');
            $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
            $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
            $data['activity_rule']['activity_intro']                  = s('activity_intro');
        }   else if ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_STORE_ENVELOPES) {
        $data['activity_rule']['voucher_image']                   = s('voucher_image');
        $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
        $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
        $data['activity_rule']['voucher_price']                   = i('voucher_price');
        $data['activity_rule']['voucher_end_date']                = s('activity_endtime');
        $data['activity_rule']['voucher_start_date']              = s('activity_starttime');
        $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
        $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
        $data['activity_rule']['activity_intro']                  = s('activity_intro');
    } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_RED_ENVELOPES)
        {
            $data['activity_rule']['redenvelopes_image']                   = s('redenvelopes_image');
            $data['activity_rule']['requirement']['points']['needed'] = i('redenvelopes_points_needed', 0);
            $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
            $data['activity_rule']['redenvelopes_price']                   = i('redenvelopes_price');
            $data['activity_rule']['redenvelopes_end_date']                = s('activity_endtime');
            $data['activity_rule']['redenvelopes_start_date']              = s('activity_starttime');
            $data['activity_rule']['redenvelopes_quantity']                = i('redenvelopes_quantity');
            $data['activity_rule']['redenvelopes_pre_quantity']            = i('redenvelopes_pre_quantity');
            $data['activity_rule']['activity_intro']                  = s('activity_intro');
            $data['activity_rule']['store_category_ids']=r("store_category_ids");
            $data1 = Base_ProductBrandModel::getInstance()->getLists($column_row, $sort, $page, $rows);
          foreach ($data1['items'] as $brand_id)
          {
              $ids[]=s("store_brand_ids".$brand_id['brand_id']."");

          }
          foreach ($ids as $val)
          {
              if($val=="")
              {
                  unset($val);
              }else
              {
                  $brand_ids[]=$val;
              }
          }
            $data['activity_rule']['store_brand_ids']=$brand_ids;

        }

        elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_MARKETING) {
            $data['activity_rule'] = array(
                'start_join_time'       => s('start_join_time'), // 参加开始时间
                'end_join_time'         => s('end_join_time'), // 参加截止时间
                'activity_address'      => s('activity_address'), // 举办地址
                'activity_sponsor'      => s('activity_sponsor'), //主办方
                'activity_co_sponsor'   => s('activity_co_sponsor'), //
                'contact_organizer'     => s('contact_organizer'), // 联系人
                'contact_phone'         => s('contact_phone'), // 联系人电话
                'activity_image'        => s('activity_image'), // 活动主图
                'guest_image'           => s('guest_image'), // 嘉宾介绍
                'activity_process'      => s('activity_process'), //活动流程
                'activity_detail_intro' => s('activity_detail_intro'), // 活动详细规则
                'activity_intro'        => s('activity_intro'), // 活动介绍
            );
        } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LOTTERY) {
            $data['activity_rule'] = array(
                "lottery_subtitle"          => s("lottery_subtitle"), // 抽奖副标题
                "lottery_type"              => i("lottery_type"), // 2砸金蛋，1大转盘
                "lottery_image"             => s("lottery_image"), // 抽奖主题图片
                "lottery_not_awards_remark" => s("lottery_not_awards_remark"), // 抽奖主题图片
                "lottery_probability"       => s("lottery_probability"), // 抽奖主题图片
                "lottery_day_times"         => s("lottery_day_times"), // 抽奖主题图片
                "lottery_share_add_times"   => s("lottery_share_add_times"), // 抽奖主题图片
                "lottery_max_awards_times"  => s("lottery_max_awards_times"), // 最大获奖图片
                "lottery_used_times"        => s("lottery_used_times"), // 抽奖次数
                "lottery_awards_times"      => s("lottery_awards_times"), // 抽奖中奖次数
                "activity_intro"            => s("activity_intro"), // 活动介绍
                "lottery_award"             => array(), // 奖品信息
            );
            $data['activity_type'] = i("lottery_type");
        } elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING) {
            //$item_id = i('item_id');
            //Store_ActivityBaseModel::getInstance()->checkItem($item_id);
            // 拼团活动
            $data['activity_rule'] = array(
                "group_buy_limit"       => s('group_buy_limit'), // 限购数，0为不限
                "group_remain_quantity" => s('group_quantity'), // 团购剩余次数
                "group_quantity"        => s('group_quantity'), // 团购总数量
                "group_sale_price"      => s('group_sale_price'), // 固定售价
                "group_days_limit"      => s('group_days_limit'), // 成团天数限制
                "group_discount_type"   => s('group_discount_type'), // 折扣方式1.以固定折扣购买2.固定售价3.团购固定价格优惠
                "item_name"             => s('item_name'), // 产品名称
                "item_id"               => s('item_id'), // 产品ID
                "activity_intro"        => s('activity_intro'), // 活动介绍
                'alone_sale_price'      => s('alone_sale_price'),//单独购买
            );

            $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
            $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

            $data['activity_rule']["product_image"]   = $product_row['product_image'];
            $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
        }elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE) {
            //$item_id = i('item_id');
            //Store_ActivityBaseModel::getInstance()->checkItem($item_id);
            // 拼团活动
            $data['activity_title']                            = s('activity_title');
            $data['activity_remark']                           = s('activity_remark');
            $data['activity_rule']['cut_down_fixed_price']     = s('cut_down_fixed_price'); // 固定砍价价格
            $data['activity_rule']['cut_down_max_price']       = s('cut_down_max_price'); // 砍价最高范围
            $data['activity_rule']['cut_down_min_price']       = s('cut_down_min_price'); // 砍价最低范围
            $data['activity_rule']['cut_down_type']            = s('cut_down_type'); // 折扣方式1.固定砍价价格2.范围
            $data['activity_rule']['cut_down_min_limit_price'] = s('cut_down_min_limit_price'); // 最低售价

            $data['activity_rule']['cut_down_share_fixed_price']  = s('cut_down_share_fixed_price'); //分享后固定砍价价格
            $data['activity_rule']['cut_down_share_max_price']    = s('cut_down_share_max_price'); // 分享后砍价最高范围
            $data['activity_rule']['cut_down_share_min_price']    = s('cut_down_share_min_price'); //

            $data['activity_rule']['item_name']      = s('item_name'); // 产品名称
            $data['activity_rule']['item_id']        = s('item_id'); // 产品ID
            $data['activity_rule']['activity_intro'] = s('activity_intro'); //

            $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
            $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

            $data['activity_rule']["product_image"]   = $product_row['product_image'];
            $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
        }elseif ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
        {
            $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
            $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
            $data['activity_type']      = i('activity_type'); // 活动结束时间
            $activity_item_starttime=substr( s('activity_starttime'),0,10)." ".s('activity_remark');
            $activity_remark=s('activity_remark')+02;
            $activity_item_endtime=substr(s('activity_endtime'),0,10)." ".$activity_remark.":00:00";
            $data['activity_starttime']= $activity_item_starttime;
            $data['activity_endtime'] = $activity_item_endtime;
           $start_date=substr( s('activity_starttime'),0,10);
           $end_date=substr(s('activity_endtime'),0,10);
           $start_time=  $data['activity_remark'];
           $end_time=$activity_remark.":00:00";
           if($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time>=date("H:i:s") &&$end_time<=date("H:i:s") )
           {
               $data['activity_type']  =0;
           }elseif ($start_date>=date("Y-m-d") && $end_date>=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s") )
           {
               $data['activity_type']  =2;

           }elseif ($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s"))
           {
               $data['activity_type']  =1;
           }else{
               $data['activity_type']  =4;
           }

        }


        $data['store_id'] = Zero_Perm::getStoreId();
        $data['user_id']  = Zero_Perm::getUserId();

        $this->storeActivityBaseModel->sql->startTransactionDb();

        $data_rs = $this->storeActivityBaseModel->addActivityBase($data, true);

        if ($data_rs && $this->storeActivityBaseModel->sql->commitDb()) {

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $this->storeActivityBaseModel->sql->rollBackDb();

            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 删除活动-通过插件实现
     *
     * @access public
     */
    public function remove()
    {
        $activity_id = i('activity_id'); //活动编号 ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $row=$this->storeActivityBaseModel->getOne($activity_id);

        if ($row['activity_state'] != 1) {
            if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
                //权限判断
                $this->storeActivityBaseModel->sql->startTransactionDb();

                $flag = $this->storeActivityBaseModel->removeActivityBase($activity_id, $row);
                if ($flag && $this->storeActivityBaseModel->sql->commitDb()) {
                    $msg    = __('操作成功');
                    $status = 200;
                } else {
                    $this->storeActivityBaseModel->sql->rollBackDb();

                    $msg    = __('操作失败1');
                    $status = 250;
                }
            } else {

                $msg    = __('操作失败');
                $status = 250;
            }

        } else {

            $msg    = __('删除失败，仅可删除未开启的活动！');
            $status = 250;
        }


        $data['activity_id'][] = $activity_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改活动-通过插件实现
     *
     * @access public
     */
    public function edit()
    {
        $activity_id = i('activity_id');
        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $data['activity_title'] = s('activity_title'); // 活动标题
        $data['activity_name']  = s('activity_title'); // 活动说明

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $activity_row = $this->storeActivityBaseModel->getOne($activity_id), 'store_id')) {

            if (strtotime($activity_row['activity_starttime']) < time()) {
                throw new Exception(__('活动已开始不可进行修改！'));
            }

            $data['store_id']         = $activity_row['store_id'];
            $data['activity_type_id'] = $activity_row['activity_type_id'];

            if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_VOUCHER) {
                // 优惠券
                $data['activity_type']                                    = i('activity_type');
                $data['activity_state']                                   = i('activity_state');
                $data['activity_rule']                                    = $activity_row['activity_rule'];
                $data['activity_rule']['voucher_image']                   = s('voucher_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal');
                $data['activity_rule']['voucher_price']                   = i('voucher_price');
                $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
                $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
                $data['activity_rule']['activity_intro']                  = i('activity_intro');
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_STORE_ENVELOPES) {
                // 限时折扣
                $data['activity_type']                                    = i('activity_type');
                $data['activity_state']                                   = i('activity_state');
                $data['activity_rule']                                    = $activity_row['activity_rule'];
                $data['activity_rule']['voucher_image']                   = s('voucher_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('voucher_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal');
                $data['activity_rule']['voucher_price']                   = i('voucher_price');
                $data['activity_rule']['voucher_quantity']                = i('voucher_quantity');
                $data['activity_rule']['voucher_pre_quantity']            = i('voucher_pre_quantity');
                $data['activity_rule']['activity_intro']                  = i('activity_intro');
            }elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT) {
                // 限时折扣
                $data['activity_rule']                                   = $activity_row['activity_rule'];
                $data['activity_rule']['requirement']['buy']['subtotal'] = i('subtotal');
            }elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
            {
                $data['activity_starttime'] = s('activity_starttime'); // 活动开始时间
                $data['activity_endtime']   = s('activity_endtime'); // 活动结束时间
                $data['activity_type']      = i('activity_type'); // 活动结束时间
                $activity_item_starttime=substr( s('activity_starttime'),0,10)." ".s('activity_remark');
                $activity_remark=s('activity_remark')+02;
                $activity_item_endtime=substr(s('activity_endtime'),0,10)." ".$activity_remark.":00:00";
                $data['activity_starttime']= $activity_item_starttime;
                $data['activity_endtime'] = $activity_item_endtime;
                $start_date=substr( s('activity_starttime'),0,10);
                $end_date=substr(s('activity_endtime'),0,10);
                $start_time=  $data['activity_remark'];
                $end_time=$activity_remark.":00:00";
                if($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time>=date("H:i:s") &&$end_time<=date("H:i:s") )
                {
                    $data['activity_type']  =0;
                }elseif ($start_date>=date("Y-m-d") && $end_date>=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s") )
                {
                    $data['activity_type']  =2;

                }elseif ($start_date<=date("Y-m-d") && $end_date<=date("Y-m-d") && $start_time<=date("H:i:s") &&$end_time<=date("H:i:s"))
                {
                    $data['activity_type']  =1;
                }else{
                    $data['activity_type']  =4;
                }
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_MARKETING) {
                // 市场活动
                $data['activity_rule']['contact_phone']         = s('contact_phone');
                $data['activity_rule']['contact_organizer']     = s('contact_organizer');
                $data['activity_rule']['activity_co_sponsor']   = s('activity_co_sponsor');
                $data['activity_rule']['activity_sponsor']      = s('activity_sponsor');
                $data['activity_rule']['end_join_time']         = s('end_join_time');
                $data['activity_rule']['start_join_time']       = s('start_join_time');
                $data['activity_rule']['guest_image']           = s('guest_image');
                $data['activity_rule']['activity_process']      = s('activity_process');
                $data['activity_rule']['activity_detail_intro'] = s('activity_detail_intro');
                $data['activity_rule']['activity_intro']        = s('activity_intro');
            } elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING) {
                // 市场活动
                $data['activity_rule']['group_buy_limit']    = s('group_buy_limit'); // 限购数，0为不限
                $data['activity_rule']['group_remain_quantity'] = s('group_quantity'); // 团购剩余次数
                $data['activity_rule']['group_quantity']        = s('group_quantity'); // 团购总数量
                $data['activity_rule']['group_fixed_amount']    = s('group_fixed_amount'); // 团购固定价格优惠
                $data['activity_rule']['group_fixed_discount']  = s('group_fixed_discount'); // 固定折扣
                $data['activity_rule']['group_sale_price']      = s('group_sale_price'); // 固定售价
                $data['activity_rule']['group_days_limit']      = s('group_days_limit'); // 成团天数限制
                $data['activity_rule']['group_discount_type']   = s('group_discount_type'); // 折扣方式1.以固定折扣购买2.固定售价3.团购固定价格优惠
                $data['activity_rule']['alone_sale_price']      = s('alone_sale_price');//单独购买
                $data['activity_rule']['item_name']             = s('item_name'); // 产品名称
                $data['activity_rule']['item_id']               = s('item_id'); // 产品ID
                $data['activity_rule']['activity_intro']        = s('activity_intro'); //


                $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
                $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

                $data['activity_rule']["product_image"]   = $product_row['product_image'];
                $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
            }
            elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE) {
                $data['activity_rule']['cut_down_fixed_price']     = s('cut_down_fixed_price'); // 固定砍价价格
                $data['activity_rule']['cut_down_max_price']       = s('cut_down_max_price'); // 砍价最高范围
                $data['activity_rule']['cut_down_min_price']       = s('cut_down_min_price'); // 砍价最低范围
                $data['activity_rule']['cut_down_type']            = s('cut_down_type'); // 折扣方式1.固定砍价价格2.范围
                $data['activity_rule']['cut_down_min_limit_price'] = s('cut_down_min_limit_price'); // 最低售价

                $data['activity_rule']['cut_down_share_fixed_price']  = s('cut_down_share_fixed_price'); //分享后固定砍价价格
                $data['activity_rule']['cut_down_share_max_price']    = s('cut_down_share_max_price'); // 分享后砍价最高范围
                $data['activity_rule']['cut_down_share_min_price']    = s('cut_down_share_min_price'); //

                $data['activity_rule']['item_name']      = s('item_name'); // 产品名称
                $data['activity_rule']['item_id']        = s('item_id'); // 产品ID
                $data['activity_rule']['activity_intro'] = s('activity_intro'); //

                $item_row    = Product_ItemModel::getInstance()->getOne($data['activity_rule']['item_id']);
                $product_row = Product_BaseModel::getInstance()->getOne($item_row['product_id']);

                $data['activity_rule']["product_image"]   = $product_row['product_image'];
                $data['activity_rule']["item_unit_price"] = $item_row['item_unit_price'];
            }elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_RED_ENVELOPES)
            {
                $data['activity_rule']['redenvelopes_image']                   = s('redenvelopes_image');
                $data['activity_rule']['requirement']['points']['needed'] = i('redenvelopes_points_needed', 0);
                $data['activity_rule']['requirement']['buy']['subtotal']  = i('subtotal', 0);
                $data['activity_rule']['redenvelopes_price']                   = i('redenvelopes_price');
                $data['activity_rule']['redenvelopes_end_date']                = s('activity_endtime');
                $data['activity_rule']['redenvelopes_start_date']              = s('activity_starttime');
                $data['activity_rule']['redenvelopes_quantity']                = i('redenvelopes_quantity');
                $data['activity_rule']['redenvelopes_pre_quantity']            = i('redenvelopes_pre_quantity');
                $data['activity_rule']['activity_intro']                  = s('activity_intro');
                $data['activity_rule']['store_category_ids']=r("store_category_ids");

            }


            $data_rs = $data;
            $data_rs['activity_id']        = $activity_id;
            $data_rs['activity_starttime'] = $activity_row['activity_starttime'];
            $data_rs['activity_endtime']   = $activity_row['activity_endtime'];



            $this->storeActivityBaseModel->sql->startTransactionDb();
            $flag = $this->storeActivityBaseModel->editActivityBase($activity_id, $data);

            if ($flag && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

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
     * 修改活动状态
     *
     * @access public
     */
    public function editState()
    {
        $data['activity_id']             =  r('activity_id')                 ; // 产品id
        $data['activity_state']       = i('activity_state')           ;
        $data_rs = $data;
        $activity_id = $data['activity_id'];
        unset($data['activity_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
//        || Zero_Perm::checkDataRights($store_id, $this->productBaseModel->get($product_id), 'store_id')
        if (Zero_Api_Controller::getPlantformRole())
        {

            $this->storeActivityBaseModel->sql->startTransactionDb();

            $flag = $this->storeActivityBaseModel->editState($activity_id, $data['activity_state']);

            if ($flag && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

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



    public function listBuyItem()
    {
        $activity_id = s('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $buy_item_id =  $activity_row['activity_rule']['requirement']['buy']['item'];

        $item_row = Product_ItemModel::getInstance()->getItem($buy_item_id);

        $data = array();

        foreach($item_row as $key=>$val)
        {
            $data['items'][$key]['activity_id'] = $activity_id;
            $data['items'][$key]['item_id'] = $val['item_id'];
            $data['items'][$key]['product_name'] = $val['product_name'];
            $data['items'][$key]['product_image'] = $val['product_image'];
            $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];

        }

        $this->render('default', $data);

    }

    public function productItem(){
        $this->render('default');
    }


    /**
     * 修改活动-通过插件实现
     *
     * @access public
     */
    public function save(){
        $store_id = Zero_Perm::getStoreId();
        $user_id  = Zero_Perm::getUserId();

        $activity_data_id = i('activity_data_id');
        $activity_id = i('activity_id',0);

        $Store_ActivityDataModel = Store_ActivityDataModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $Store_ActivityProductModel = Store_ActivityProductModel::getInstance();

        $actvity_data = $Store_ActivityDataModel->getOne( $activity_data_id );
        if( !$actvity_data ){
             throw new Exception(__('活动信息有误！'));
        }

        if( $actvity_data['activity_state'] == 2 || $actvity_data['activity_state'] == 3 ){
            throw new Exception(__('活动状态有误！'));
        }

        // 如果已经审核通过，并且活动开始了，就不能修改
        if ($activity_id && $actvity_data['activity_product_verify'] == "1" && strtotime($actvity_data['activity_starttime']) < time()) {

            throw new Exception(__('活动已开始不可进行修改！'));
        }

      
        $data['activity_type_id']  = $actvity_data['activity_type_id']; // 活动类型

        if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)
        {
            $data['activity_order'] = 10;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT)
        {
            $data['activity_order'] = 20;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION)
        {
            $data['activity_order'] = 30;
        }
        else if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING)
        {
            $data['activity_order'] = 40;
        }
        else
        {
            $data['activity_order'] = 50;
        }
        
       // $data = array();
       // $data["ruler"] =  r('activity_rule');  
        // return $this->render('default', $data);
        
       
        $data['store_id']          = $store_id; 
        $data['user_id']           = $user_id; 
        $data['activity_title']    = $actvity_data['activity_title'];  // 活动标题
        $data['activity_name']     = $actvity_data['activity_name']; // 活动名称
        $data['activity_remark']   = $actvity_data['activity_desc']; // 活动说明
        $data['activity_starttime']= $actvity_data['activity_starttime']; // 开始时间
        $data['activity_endtime']  = $actvity_data['activity_endtime']; // 结束时间
        $data['activity_rule']     = r('activity_rule');             //活动规则
        $data['activity_id']       = $activity_id;
        $data['activity_data_id']  = i('activity_data_id');
        $data['category_id']       = s("category_id") ;  // 产品分类ID
        $data['activity_period']   = s("activity_period") ;  // 活动场次

        //活动预告处理 秒杀/限时折扣
        if ($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE || $data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT ) {
            if( $data['activity_rule']['previewType'] == 1 ){
                $data['activity_pretime'] = get_datetime();
            }
            elseif( $data['activity_rule']['previewType'] == 2 ){
                $data['activity_pretime'] = $data['activity_starttime'];
            }
            elseif( $data['activity_rule']['previewType'] == 3 ){
                $data['activity_pretime'] = date('Y-m-d H:i:s',strtotime($data['activity_starttime']." -{$data['activity_rule']['previewTime']} hours"));
            }
        }

        $activity_product_data = r('products');
        $activity_item_data    = r('items');

        if( !$activity_product_data || !$activity_item_data ){
            throw new Exception(__('活动商品信息有误！'));
        }
        

        // 验证一下输入的数据是否合法
        if( $data['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT){
            // 限时折扣

               $activity_rule = $data['activity_rule'];
               if($activity_rule["rulebasetype"] && $activity_rule["ruletype"] == 1){
                  // 按照天循环                 
                  $daystime =  date("Y-m-d ".$activity_rule["daystime"].":00") ;
                  $dayetime =  date("Y-m-d ".$activity_rule["dayetime"].":00" );
                  $daystime = strtotime($daystime);
                  $dayetime = strtotime($dayetime);
                  if($daystime && $dayetime && $daystime <$dayetime){
                  }else{
                    throw new Exception(__('输入的时间格式有误'));
                  }

               }
               
               // 按照周循环
               if($activity_rule["rulebasetype"] && $activity_rule["ruletype"] == 2){
                  
                  $off = 1 ;// 默认没有选中
                  if($activity_rule["week1"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week2"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week3"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week4"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week5"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week6"]){
                      $off = 2 ;
                  }
                  if($activity_rule["week7"]){
                      $off = 2 ;
                  }
                  if($off == 1){
                    throw new Exception(__('请选择循环时间'));
                  }

               }

               // 按照月份循环
               
               if($activity_rule["rulebasetype"] && $activity_rule["ruletype"] == 3){
                  
                   $mothday = $activity_rule["mothday"] ;
                    $daystime =  date("Y-m-".$mothday." ".$activity_rule["mothstime"].":00") ;
                    $dayetime =  date("Y-m-".$mothday." ".$activity_rule["mothetime"].":00" );
                    $daystime = strtotime( $daystime);
                    $dayetime = strtotime( $dayetime);
                    if($daystime && $dayetime && $daystime <$dayetime){
                    }else{
                        throw new Exception(__('输入的时间格式有误'));
                    }

               }


              $noticetime = $activity_rule["noticetime"] ;
              $noticehour = $activity_rule["noticehour"] ;

              if($noticetime == 3){
                if($noticehour >=0){
                }else{
                    throw new Exception(__('输入的时间格式有误'));
                }

              }
        }


        // 验证一下数据是否合法
        // 限时秒杀
        if($data['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE){
              
            if($data['activity_rule']['previewType'] == 1 ){
                $data['activity_pretime'] = get_datetime();
            }
            elseif( $data['activity_rule']['previewType'] == 2 ){
                $data['activity_pretime'] = $data['activity_starttime'];
            }
            elseif( $data['activity_rule']['previewType'] == 3 ){
                if($data['activity_rule']['previewTime'] >=0){
                }else{
                   $data['activity_rule']['previewTime'] = 0 ;
                }
                $data['activity_pretime'] = date('Y-m-d H:i:s',strtotime($data['activity_starttime']." -{$data['activity_rule']['previewTime']} hours"));
            }

            if($data['activity_rule']['actDuration'] >0){
               if($data['activity_rule']['actDuration'] <=2){

               }else{
                 throw new Exception(__('设置秒杀时长不能超过时间段2小时'));
                 return false ;
               } 
                

            }else{
                $data['activity_rule']['actDuration'] = "" ;
            }
            





        }







        $rs_row = array();
         $errormsg = "";
        $this->storeActivityBaseModel->sql->startTransactionDb();
        $flag = $this->storeActivityBaseModel->save($data,true);
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('活动保存失败'));
        }


        $activity_id = $flag;
        foreach ($activity_product_data as $key => $item ) {
            $activity_product_data[$key]['activity_id'] = $activity_id;
            $activity_product_data[$key]['store_id']    = $store_id;
            $activity_product_data[$key]['activity_product_starttime'] = $actvity_data['activity_starttime']; // 开始时间
            $activity_product_data[$key]['activity_product_endtime']   = $actvity_data['activity_endtime']; // 开始时间
            $activity_product_data[$key]['activity_product_state']     = $actvity_data['activity_state']; // 开
            $activity_product_data[$key]['activity_type_id']           = $actvity_data['activity_type_id'];
            $activity_product_data[$key]['activity_product_verify']    = 0;
            $activity_product_data[$key]['category_id']    = $item['category_id'] ;  // 产品分类ID


        }

        $product_id_row = array_column_unique($activity_product_data,'product_id');
        $activity_product_row    = $Store_ActivityProductModel->find(array('activity_id' => $activity_id,'product_id' => $product_id_row));
        $activity_product_id_row = array_column_unique($activity_product_row,'activity_product_id');

         //查找当前活动商品下信息，删除废弃的， 取差集
        $del_activity_product_id_row = array_diff($activity_product_id_row,array_column_unique($activity_product_data,'activity_data_id'));
        if ($del_activity_product_id_row)
        {
           $flag = $Store_ActivityProductModel->remove($del_activity_product_id_row);
            check_rs($flag, $rs_row);
        }

        $diff_product_id_row = array_diff(array_column_unique($activity_product_row,'product_id'),$product_id_row);

        if( $product_id_row ){
            Product_IndexModel::getInstance()->edit($product_id_row,array('activity_type_id' => $actvity_data['activity_type_id']));
            if(is_numeric($data['activity_rule']['limitQuantity'])){
                Product_InfoModel::getInstance()->edit($product_id_row,['product_buy_limit' => $data['activity_rule']['limitQuantity']]);
            }
        }

        if( $diff_product_id_row ){
            Product_IndexModel::getInstance()->edit($diff_product_id_row,array('activity_type_id' => 0));
        }
        
        $flag = $Store_ActivityProductModel->save($activity_product_data);
        check_rs($flag, $rs_row);

       
        foreach ($activity_item_data as $key => $item ) {
            $activity_item_data[$key]['store_id']     = $store_id;
            $activity_item_data[$key]['activity_id']  = $activity_id;

            $activity_item_data[$key]['activity_item_starttime'] = $actvity_data['activity_starttime'];// 开始时间
            $activity_item_data[$key]['activity_item_endtime']   = $actvity_data['activity_endtime'];  // 开始时间
            $activity_item_data[$key]['activity_item_state']     = $actvity_data['activity_state'];    // 开
            $activity_item_data[$key]['activity_type_id']        = $actvity_data['activity_type_id'];

            if($data['activity_type_id']==StateCode::ACTIVITY_TYPE_PRE)
            {
                if($item["activity_deposit_price"] >0&&$item["activity_balance_price"] >0){

                }else{
                   $errormsg = "设置价格格式有误";
                   check_rs(false, $rs_row);
                }
            }else{
                // 验证一下价格问题
                if($item["activity_item_price"] >0){

                }else{
                    $errormsg = "设置价格格式有误";
                   check_rs(false, $rs_row);
                }
            } 
            


        }

        $activity_item_id_row = $Store_ActivityItemModel->findKey(array('activity_id' => $activity_id,'item_id' => array_column_unique($activity_item_data,'item_id')));
        
        //查找当前活动商品下信息，删除废弃的， 取差集
        $del_activity_item_id_row = array_diff($activity_item_id_row,array_column_unique($activity_item_data,'activity_data_id'));
        if ($del_activity_item_id_row)
        {
           $flag = $Store_ActivityItemModel->remove($del_activity_item_id_row);
           check_rs($flag, $rs_row);
        }

        $flag = $Store_ActivityItemModel->save($activity_item_data);
        check_rs($flag, $rs_row);
        

        if (is_ok($rs_row) && $this->storeActivityBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->storeActivityBaseModel->sql->rollBackDb();

            $msg = __('操作失败');
            if($errormsg){
               $msg =   $errormsg ;
            }
            
            $status = 250;
        }

         // 执行计划任务，处理一下活动任务
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        $Store_ActivityBaseModel -> checkActivityStatus();

        
        $this->render('default', $data, $msg, $status);
    }

    public function data(){
        $activity_type_id = i('activity_type_id');
        $Store_ActivityDataModel = new Store_ActivityDataModel();
        $activity_data = $Store_ActivityDataModel->find(array('activity_type_id' => $activity_type_id,'activity_state' => [0,1]));
        $data = array_values($activity_data);
        $this->render('default', $data);
    }

}
