<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
}


class PointCtl extends PointController
{
    public $store_id = null;
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->name = 'point';

        //增加店铺筛选
        $user_row = Zero_Perm::getUserRow();
        $this->store_id = $user_row['store_ids'][0] ? $user_row['store_ids'][0] : -1;
        //end
    }

    public function userPoint()
    {
        $res   = User_ResourceModel::getInstance()->getOne(i("user_id"),Zero_Perm::getUserId());
        $data['user_points']=$res['user_points'];
        $this->render('default', $data);
    }


    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $data = $this->voucher();

        $this->setTitle('积分中心');
        $this->render('default', $data);
    }
    public function redenvelopes()
    {
        $data = $this->red_envelopes();

        $this->setTitle('红包专题页');
        $this->render('default', $data);
    }

    /**
     * 优惠券
     *
     * @access public
     */
    public function red_envelopes()
    {
        $store_id = i('store_id', 0);
//        $page = i('page', 1);
//        $rows = i('rows', 10);
        $met = strtolower(s('met'));// 通过判断是否使用的index方法来判断是否调用  积分商品
        if ($met == 'index'){
            $rows = 3;
        }
        $sort = grid_sort();

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        //根据店铺读取活动
        $activity_column_row                     = array();

        //增加店铺筛选
        if ($store_id) {
            $activity_column_row['store_id']         = $store_id;
        }

        $activity_column_row['activity_state']   = array(
            StateCode::ACTIVITY_STATE_NORMAL
        );

        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_RED_ENVELOPES;

        $activity_column_row['store_id']=0;
        $data = $Store_ActivityBaseModel->getLists($activity_column_row, $sort);


        $data['items'] = $Store_ActivityBaseModel->fixActivityData($data['items']);

        $column_data = array();
        if (Zero_Perm::checkUserPerm(true)) {
            $user_id = Zero_Perm::getUserId();
            $column_data['user_id'] = $user_id;
        }
        $data['items'] = $Store_ActivityBaseModel->fixIfGain($data['items'], $column_data);


        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);


        // 独立页面title
        if (s('typ') == 'e'){
            $this->setTitle('红包');
        }
        for($i=0;$i<count($data['items']);$i++)
        {
            $user_redenvelopes_row = User_RedenvelopesModel::getInstance()->find(array('activity_id'=>$data['items'][$i]['activity_id']));
            $activity_row = Store_ActivityBaseModel::getInstance()->get($data['items'][$i]['activity_id']);
            if (count($user_redenvelopes_row) < $activity_row[$data['items'][$i]['activity_id']]['activity_rule']['redenvelopes_quantity'])
            {
                $data['items'][$i]['if_gain']=3;
            }else{
                $data['items'][$i]['if_gain']=1;
            }
            if($activity_row[$data['items'][$i]['activity_id']]['activity_starttime']>date("Y-m-d H:i:s"))
            {
                $data['items'][$i]['if_gain']=2;
            }
        }
        $packages= Store_ActivityPackageModel::getInstance()->find(array('is_start'=>"1"));
        
         $activity_ids=array_column($packages,'activity_id');

         $redenvelopes=Store_PackageRedenvelopesModel::getInstance()->get($activity_ids);

         $redenvelopes_ids=array_column($redenvelopes,'redenvelopes_id');

         $redenvelopes_id_row=implode(",", $redenvelopes_ids);
         $redenvelopes_row=explode(",", $redenvelopes_id_row);
          for($i=0;$i<count($data['items']);$i++)
        {
            if(in_array($data['items'][$i]['activity_id'],$redenvelopes_row))
            {
                unset($data['items'][$i]);
            }
        }

        $this->render('default', $data);
    }
    public function voucher()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = i('store_id', 0);
        $page = i('page', 1);
        $rows = i('rows', 100);
        $met = strtolower(s('met'));// 通过判断是否使用的index方法来判断是否调用  积分商品
        if ($met == 'index'){
            $rows = 3;
        }
        $sort = grid_sort();
        $ctl = strtolower(s('ctl'));
        if($ctl == "point" && $met == 'index' && s('typ') != 'json'){
            $rows = 1000;
        }

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        //根据店铺读取活动
        $activity_column_row                     = array();

        //增加店铺筛选
        if ($store_id) {
            $activity_column_row['store_id']         = $store_id;
        }
        
        $activity_column_row['activity_state']   = array(
            StateCode::ACTIVITY_STATE_NORMAL
        );

        if($category_id = i('category_id')){
            $category_tree_data = $Base_ProductCategoryModel->getCategoryByParentId( $category_id );
            $category_id_rows   = array_column_unique($category_tree_data,'category_id');
            $activity_item_data = $Store_ActivityItemModel->find(array('category_id' => $category_id_rows));
            $activity_ids = array_column_unique($activity_item_data,'activity_id');
            $activity_column_row['activity_id'] = $activity_ids;
        }
        
        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_VOUCHER;


        $data = $Store_ActivityBaseModel->getLists($activity_column_row, $sort, $page, $rows);
        
        $data['items'] = $Store_ActivityBaseModel->fixActivityData($data['items']);



        $column_data = array();
        if (Zero_Perm::checkUserPerm(true)) {
            $user_id = Zero_Perm::getUserId();
            $column_data['user_id'] = $user_id;
        }
        $data['items'] = $Store_ActivityBaseModel->fixIfGain($data['items'], $column_data);


        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);

        //是否返回积分兑换商品
        if (s('met') == 'index')
        {
            $data['product_rows'] = $this->product();
        }

        // 独立页面title
        if (s('typ') == 'e'){
            $this->setTitle('优惠券');
        }
       //var_dump($data);
        $res   = User_ResourceModel::getInstance()->getOne($user_id);
        $data['user_points']=$res['user_points'];
        $this->render('default', $data);
    }

    /**
     * 商品详情
     *
     * @access public
     */
    public function detail()
    {
        $item_id    = i('item_id', i('id'));
        $user_id    = Zero_Perm::getUserId();
        $product_id = i('product_id', i('id'));

        if (!$item_id && $product_id)
        {
            $product_item_id_row = Product_BaseModel::getInstance()->getProductItemIdByProductId($product_id);
            $item_id = @$product_item_id_row[0];
        }
        else
        {

        }

        $data = array();
        $item_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);

        if ($item_row)
        {
            $data['item_row'] = (array)@$item_row;

            if (true)
            {
                $store_id = $item_row['store_id'];

                $store_rows        = Store_BaseModel::getInstance()->getStore($store_id);
                $analytics_rows    = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);
                $product_analytics = Product_AnalyticsModel::getInstance()->getAnalyticsByItemId($item_id);

                $data['product_analytics']     = $product_analytics;
                $data['store_info']            = (array)@$store_rows[$store_id] + (array)@$analytics_rows[$store_id];
                $data['store_info']['im_chat'] = Base_ConfigModel::getConfig('im_enable', false);

                $data['user_address_row']      = User_DeliveryAddressModel::getInstance()->find(array('user_id' => $user_id));
            }

            $status = 200;
            $msg = __('');
        }
        else
        {
            $status = 250;
            $msg = __('商品不存在！');
        }
       
        $this->render('default', $data, $msg, $status);
    }


    /**
     * 积分商品详情
     *
     * @access public
     */
    public function productDetail()
    {
        $activity_item_id = i('activity_item_id', 0);

        /* @var $Store_ActivityItemModel Store_ActivityItemModel */
        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();

        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();

        $data = $Store_ActivityItemModel->getOne($activity_item_id);
        if ($data) {
            $data = array_merge($data, $Product_BaseModel->getProductItemOne($data['item_id']));

            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
            $data = array();
        }

        $this->render('default', $data, $msg, $status);
    }
    
    
    /**
     * 积分兑换商品
     *
     * @access public
     */
    public function product()
    {
        $store_id = i('store_id', 0);
        $page = i('page', 1);
        $rows = i('rows', 9);
        $met = strtolower(s('met'));
        if ($met == 'index') {
            $rows = 1000;
        }
        $sort = grid_sort();

        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
        $Product_BaseModel = Product_BaseModel::getInstance();
        $Base_ProductCategoryModel= Base_ProductCategoryModel::getInstance();
        //根据店铺读取活动
        $activity_column_row                     = array();
        $activity_column_row['activity_item_state']   = array(
            StateCode::ACTIVITY_STATE_NORMAL
        ); //活动状态
        
        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_POINT_SHOPPING; //活动类型
        //增加店铺筛选 只能看到该店铺下面的商品
        if ($store_id) {
            $activity_column_row['store_id']         = $store_id;
        }


        if ($category_id = i('category_id')) {
            $category_id_row = $Base_ProductCategoryModel->getCategoryIdByParentId($category_id);

            if ($category_id_row) {
                $activity_column_row['category_id'] = $category_id_row;
            } else {
                $activity_column_row['category_id'] = $category_id;
            }
        }

        // 活动结束的不显示
        $time = date("Y-m-d H:i:s");
        $activity_column_row["activity_item_endtime:>="] = $time ;

        if ($met == "index") {
            $data = $Store_ActivityItemModel->lists($activity_column_row, $sort, $page, $rows);
        }else{
            $data = $Store_ActivityItemModel->lists($activity_column_row, $sort, $page, $rows,'product_id');
        }
        $data['items'] = $Product_BaseModel->fixProductItemInfo($data['items']);

        if ($met == "index") {
            return $data['items'];
        }

        $this->render('default', $data);
    }

    /**
     * 积分接口
     *
     * @access public
     */
    public function api()
    {
        //51youdian_key

        $token = s('token');

        $key = Zero_Registry::get('51youdian_key');

        $hash_row = array();
        $hash_row['id'] = s('id');
        $hash_row['money'] = s('money');
        $hash_row['seller_id'] = s('seller_id');
        $hash_row['user_mobile'] = s('user_mobile');
        $hash_row['key'] = $key;

        $tmp_str         = http_build_query($hash_row);

        if (!trim($hash_row['id']))
        {
            throw new Exception(__('支付订单不可以为空'));
        }

        if ($hash_row['money'] < 0)
        {
            throw new Exception(__('消费额度必须大于0'));
        }

        if (!$hash_row['seller_id'])
        {
            throw new Exception(__('商家Id必须填写'));
        }

        if (!$hash_row['user_mobile'])
        {
            throw new Exception(__('消费者手机号必须填写'));
        }

        //可以判断请求时间是否超过某个期限, 1分钟内
        if ($token == md5($tmp_str))
        {
            //数据处理

            //读取店铺，获取积分规则
            //$store_row = Store_BaseModel::getInstance()->findOne(array('yd_store_id'=>$hash_row['seller_id']));
            $store_row = Store_BaseModel::getInstance()->getOne($hash_row['seller_id']);

            if (!$store_row)
            {
                throw new Exception(__('商家不存在'));
            }

            $store_id = $store_row['store_id'];

            //根据商家计算积分
            $points_num = $hash_row['money'] * 1;

            //发放积分
            $user_connect_row = User_BaseModel::getInstance()->getByMobile($hash_row['user_mobile']);

            if ($user_id = $user_connect_row['user_id'])
            {
                $points_log_id = User_ResourceModel::points($user_id, $points_num, PointsTypeModel::POINTS_TYPE_CONSUME, sprintf(__('线下消费赠送积分 %s'), $points_num), $store_id);

                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('用户不存在！');
                $status = 250;
            }
        } else {
            $msg    = __('数据有误！');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }


    public function record(){
        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();

        $column_row['order_type'] = 2;
        $column_row['order_state_id'] = StateCode::ORDER_STATE_FINISH;

        $column_row['buyer_user_id'] = $user_id;
        $data = Order_BaseModel::getInstance()->getOrderInfoLists($column_row, $sort, $page, $rows);

      
        $this->render('default', $data);

    }
}