<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends PlatformController
{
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
        $this->name = 'home';

        
        //判断站点是否关闭
        if (!Base_ConfigModel::getConfig('site_status'))
        {
            die(Base_ConfigModel::getConfig('closed_reason'));
        }
    }

    public function config()
    {
        die(Base_ConfigModel::getConfig('admin_logo'));
    }

    public function today_new_banner()
    {
        $data = array();
        if(Base_ConfigModel::getConfig('today_pic1') && Base_ConfigModel::getConfig('today_pic1_url')){
           $data[] = array("pic"=>Base_ConfigModel::getConfig('today_pic1'),"url"=>Base_ConfigModel::getConfig('today_pic1_url'));
        }
        if(Base_ConfigModel::getConfig('today_pic2') && Base_ConfigModel::getConfig('today_pic2_url')){
           $data[] = array("pic"=>Base_ConfigModel::getConfig('today_pic2'),"url"=>Base_ConfigModel::getConfig('today_pic2_url'));
        }
        if(Base_ConfigModel::getConfig('today_pic3') && Base_ConfigModel::getConfig('today_pic3_url')){
              $data[] = array("pic"=>Base_ConfigModel::getConfig('today_pic3'),"url"=>Base_ConfigModel::getConfig('today_pic3_url'));
        }
        $this->render("default",$data);
    }
    public function  icp()
    {
        $data=array();
        if(Base_ConfigModel::getConfig('icp_number'))
        {
           $data['icp_number']=Base_ConfigModel::getConfig('icp_number');
        }
        if(Base_ConfigModel::getConfig('copyright'))
        {
            $data['copyright']=Base_ConfigModel::getConfig('copyright');
        }
        $this->render("default",$data);
    }

    public function index()
    {
        $subsite_ids = i('subsite_id',0);
        $page = Page_DiyModel::getInstance()->findOne(['enabled' => 1,'type' => 1],['sort' => 'asc']);
        if($subsite_ids == 0){
            setcookie('subsite_id','', time() - 86400, '/', null);
            setcookie('subsite_id', '0', null, '/', null, 0, null);
            setcookie('subsite_name', '全国', null, '/', null, 0, null);
        }
        else
        {
            //城市分站
            if (Base_ConfigModel::ifSubsite()) {
                $subsite_id = Subsite_BaseModel::getInstance()->getSubsiteId();
                if($subsite_id > 0 ){
                    $page = Page_DiyModel::getInstance()->findOne(['enabled' => 1,'type' => 1,'subsite_id' => $subsite_id],['sort' => 'asc']);
                }
            }
        }
        
        $data['user_row'] = [];
        if (Zero_Perm::checkUserPerm(true))
        {
            $data['user_row'] = Zero_Perm::getUserRow();
        }

        $Zero_Cache = Zero_Cache::create('html');
        $cache_id = Zero_Cache::getCacheId(Zero_Registry::get('cache_site_index'));

        //if (!($Zero_Cache->start($cache_id)))
        if (true)
        {

            $data['page'] = $page;
            //服务
            $data['contract'] = array_values(Base_ContractTypeModel::getInstance()->find(array('contract_type_enable'=>1), array('contract_type_order'=>'ASC')));
            if ($this->typ == 'e')
            {
                $this->setTitle(str_replace(array('{site_name}'), array(Base_ConfigModel::getConfig('site_name')), Base_ConfigModel::getConfig('site_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword')), Base_ConfigModel::getConfig('site_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}'), array(Base_ConfigModel::getConfig('site_meta_description')), Base_ConfigModel::getConfig('site_description')));
            }

            $this->productBaseModel = Product_BaseModel::getInstance();

            $column_row=array();
            $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;     //上架的商品
            $column_row['store_is_open'] = 1;                                   //有效店铺
            $column_row['product_type']=StateCode::PRODUCT_TYPE_GENERAL;

            if (Base_ConfigModel::ifSubsite()) {
                $Subsite_BaseModel = Subsite_BaseModel::getInstance();
                $subsite_id  = $Subsite_BaseModel->getSubsiteId();

                if( $subsite_id ){
                    $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                    $column_row['store_id'] = $store_ids;
                }
            }

            $sort = array();
            $sort["product_id"] ="DESC" ;
            $sort["product_add_time"] = "DESC" ;

          
        $user_id = Zero_Perm::getUserId();
        //查询浏览记录，购买记录，收藏记录，购物车记录
        $browser = User_ProductBrowseModel::getBrowser($user_id);
        $category_ids = array_column($browser, 'category_id');

        $Order_ItemModel = new Order_ItemModel();
        $order_row = $Order_ItemModel->find(array('buyer_id'=>$user_id));
        $category_ids = array_merge($category_ids,array_column($order_row, 'category_id'));
        
        $User_CartModel = new User_CartModel();
        $cart_row = $User_CartModel->find(array('user_id'=>$user_id));
        $item_ids = array_column($cart_row,'item_id');
        $Product_ItemModel = new Product_ItemModel();
        $cart_item_row = $Product_ItemModel->find(array('item_id'=>$item_ids));
        $product_ids = array_column($cart_item_row,'product_id');
        $Product_IndexModel = new Product_IndexModel();
        $product_row = $Product_IndexModel->find(array('product_id'=>$product_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $category_ids = array_merge($category_ids,array_column($product_row, 'category_id'));

        $User_FavoritesItemModel = new User_FavoritesItemModel();
        $user_favorites = $User_FavoritesItemModel->find(array('user_id'=>$user_id));
        $item_ids = array_column($user_favorites,'item_id');
        $item_row = $Product_ItemModel->find(array('item_id'=>$item_ids));
        $product_ids = array_column($item_row,'product_id');
        $product_row = $Product_IndexModel->find(array('product_id'=>$product_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $category_ids = array_merge($category_ids,array_column($product_row, 'category_id'));

        $product_row = $Product_IndexModel->find(array('category_id'=>$category_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $product_ids = array_column($product_row,'product_id');
        
        if(count($product_row)>0){
            $column_row['product_id'] = $product_ids;
        }
            $data['index_goods'] = $this->productBaseModel->listProduct($column_row, $sort, 1, 20);

            $this->render('default', $data);
            $Zero_Cache->end($cache_id);
        }
    }

    public function diy(){
        $id = i('id');
        $page = Page_DiyModel::getInstance()->getOne($id);
        $data['page'] = $page;
        $this->render('default', $data);
    }

    function like_goods()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        // $browse_row = User_ProductBrowseModel::getBrowser(Zero_Perm::getUserId());
        // $category_ids = array_unique(array_column($browse_row, 'category_id'));
        $column_row=array();
        // $column_row['category_id'] = $category_ids;
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;     //上架的商品
        $column_row['store_is_open']    = 1;                                   //有效店铺
        $column_row['product_type']=StateCode::PRODUCT_TYPE_GENERAL;

        $user_id = Zero_Perm::getUserId();
        //查询浏览记录，购买记录，收藏记录，购物车记录
        $browser = User_ProductBrowseModel::getBrowser($user_id);
        $category_ids = array_column($browser, 'category_id');

        $Order_ItemModel = new Order_ItemModel();
        $order_row = $Order_ItemModel->find(array('buyer_id'=>$user_id));
        $category_ids = array_merge($category_ids,array_column($order_row, 'category_id'));
        
        $User_CartModel = new User_CartModel();
        $cart_row = $User_CartModel->find(array('user_id'=>$user_id));
        $item_ids = array_column($cart_row,'item_id');
        $Product_ItemModel = new Product_ItemModel();
        $cart_item_row = $Product_ItemModel->find(array('item_id'=>$item_ids));
        $product_ids = array_column($cart_item_row,'product_id');
        $Product_IndexModel = new Product_IndexModel();
        $product_row = $Product_IndexModel->find(array('product_id'=>$product_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $category_ids = array_merge($category_ids,array_column($product_row, 'category_id'));

        $User_FavoritesItemModel = new User_FavoritesItemModel();
        $user_favorites = $User_FavoritesItemModel->find(array('user_id'=>$user_id));
        $item_ids = array_column($user_favorites,'item_id');
        $item_row = $Product_ItemModel->find(array('item_id'=>$item_ids));
        $product_ids = array_column($item_row,'product_id');
        $product_row = $Product_IndexModel->find(array('product_id'=>$product_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $category_ids = array_merge($category_ids,array_column($product_row, 'category_id'));

        $product_row = $Product_IndexModel->find(array('category_id'=>$category_ids,'product_state_id'=>StateCode::PRODUCT_STATE_NORMAL,'store_is_open'=>1,'product_type'=>StateCode::PRODUCT_TYPE_GENERAL));
        $product_ids = array_column($product_row,'product_id');
        
        if(count($product_row)>0){
            $column_row['product_id'] = $product_ids;
        }
        
        $sort = array();
        $sort["product_id"] ="DESC" ;
        $sort["product_add_time"] = "DESC" ;
        $data['index_goods'] = Product_BaseModel::getInstance()->listProduct($column_row, $sort, $page, $rows);
        $data['index_goods']['items'] = $this->shuffle_assoc($data['index_goods']['items']);
        $data['cart_row'] = $cart_row;
        

        $this->render('default', $data);
    }

    public function shuffle_assoc($list) {

        if (!is_array($list)) return $list;

        $keys = array_keys($list);

        shuffle($keys);

        $random = array();

        foreach ($keys as $key=>$val){
            $random[$key] = $list[$val];
        }

        return $random;

    }

    function points_rule()
    {
        $data = [];
        $data['points_reg'] = Base_ConfigModel::getConfig('points_reg');
        $data['points_evaluate_good'] = Base_ConfigModel::getConfig('points_evaluate_good');
        $data['points_login'] = Base_ConfigModel::getConfig('points_login');
        $data['points_consume_rate'] = Base_ConfigModel::getConfig('points_consume_rate');
        $data['points_consume_max'] = Base_ConfigModel::getConfig('points_consume_max');
        $data['points_vaue_rate'] = Base_ConfigModel::getConfig('points_vaue_rate');


        $this->render('default', $data);
    }


    public function mobile2()
    {

        $data = [];
        //城市分站
        if( $subsite_id = i('subsite_id') ){
            $rs = Subsite_BaseModel::getInstance()->getPage($subsite_id,1,2);
        } else {
            
            $where = array();
            $where["page_id"] = 1001;
            $where["pm_enable"] = 1;
            $rs = Page_ModuleModel::getInstance()->findPageData( $where, array('pm_order'=>'ASC'));
        }
        
        //print_r($rs);die;
        $rs['items']['welcome'] = array("pic"=>Base_ConfigModel::getConfig('mobile_welcome_pic1'),"url"=>Base_ConfigModel::getConfig('mobile_welcome_pic1_url'));
        $rs['items']['all'] = array();
        foreach ($rs['items'] as $k => $v)
        {
            foreach ($v as $k1 => $v1)
            {
                if($k1 == 'goods')
                {
                    $rs['items']['all'][] = ['title'=>$v1['title'],'data'=>$v1['item']];
                    unset($rs['items'][$k]);
                }
            }

        }
        foreach ( $rs['items']['all'][0]['data'] as $key=>$val )
        {

            if(count($val['item_color'])>1)
            {

                foreach ($val['item_color'] as $k=>$v)
                {
                    if($val['product_unit_price']==$v['item_unit_price'])
                    {

                        $rs['items']['all'][0]['data'][$key]['item_id']=$val['item_color'][$k]['item_id'];
                    }
                }
            }
        }
///start 

        // 根据时间，结束时间就结束了，其他的商品也可以参与其中
        $curtime = date("Y-m-d H:i:s");
        $where = array();
        $where["activity_type_id"] = StateCode::ACTIVITY_TYPE_FLASHSALE ;
        $where["activity_endtime:>="] = $curtime;
        $num=date("H");
        if ($num % 2 === 1) {
            $num-=1;
        }
        $where["activity_period"] = $num.":00";
        $activityBase = Store_ActivityBaseModel::getInstance()  -> find($where);
        $activityBase_ids = array_column($activityBase,"activity_id") ;

        $where = array();
        $where["activity_id:IN"] =  $activityBase_ids ;
        $where["activity_type_id"] = StateCode::ACTIVITY_TYPE_FLASHSALE ;
        $where["activity_item_state"] = 1 ;
        $where["activity_item_verify"] = 1 ;
        $where["activity_item_starttime:<="] = date("Y-m-d H:i:s") ;
        $where["activity_item_endtime:>="] = date("Y-m-d H:i:s") ;
        $order = array();
        $order["activity_item_id"] = "DESC" ;
        $miaoshaids = Store_ActivityItemModel::getInstance() ->lists($where, $order,1,30);


        $miaosha_ids = [];
        foreach ($miaoshaids['items'] as $v)
        {
            $miaosha_ids[] = $v['product_id'];
            $miaoshaids['items'][$v['product_id']]=$v;
        }
        $where = array();
        $where["product_id:IN"] = $miaosha_ids ;
        $where["store_is_open"] = 1 ;
        $where["product_state_id"] = 1001;
        $miaosha_pro = Product_IndexModel::getInstance()->find($where);
        $miaosha_pro = array_values($miaosha_pro);
        foreach ($miaosha_pro as $k=>$v)
        {
            $product_id = $v["product_id"] ;
            $product_base = Product_BaseModel::getInstance()->get($product_id);
            $product_base = $product_base[$product_id] ;
            $v = $v + $product_base ;
            $v["product_market_price"] =  $v['product_unit_price'];
            $v['product_unit_price'] = $miaoshaids['items'][$v['product_id']]['activity_item_price'];
            $miaosha_pro[$k] = $v;
        }
        $rs['items'][] = [
            'title' => '在线秒杀',
            'data' => $miaosha_pro
        ];
///end
///start
        $where = array();
        $where["activity_type_id"] = StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT ;
        $where["activity_item_state"] = 1 ;
        $where["activity_item_verify"] = 1 ;
        $where["activity_item_starttime:<="] = date("Y-m-d H:i:s") ;
        $where["activity_item_endtime:>="] = date("Y-m-d H:i:s") ;
        $order = array();
        $order["activity_item_id"] = "DESC" ;
        $zkids = Store_ActivityItemModel::getInstance() ->lists($where, $order,1,30);


        $zk_ids = [];
        foreach ($zkids['items'] as $v)
        {
            $zk_ids[] = $v['product_id'];
            $zkids['items'][$v['product_id']]=$v;
        }
        $where = array();
        $where["product_id:IN"] = $zk_ids ;
        $where["store_is_open"] = 1 ;
        $zk_pro = Product_IndexModel::getInstance()->find($where);
        $zk_pro = array_values($zk_pro);
        foreach ($zk_pro as $k=>$v)
        {
            $product_id = $v["product_id"] ;
            $product_base = Product_BaseModel::getInstance()->get($product_id);
            $product_base = $product_base[$product_id] ;
            $v = $v + $product_base ;

            $v["product_market_price"] =  $v['product_unit_price'];
            $v['product_unit_price'] = $zkids['items'][$v['product_id']]['activity_item_price'];
            $zk_pro[$k] = $v;
        }
        $rs['items'][] = [
            'title' => '限时折扣',
            'data' => $zk_pro,
        ];
///end
///start
        $ptids = Store_ActivityItemModel::getInstance()->lists(array('activity_type_id'=>1123,'activity_item_state'=>1), array('activity_item_id'=>'DESC'),1,30,"product_id");
        $pt_ids = [];
        foreach ($ptids['items'] as $v)
        {
            $pt_ids[] = $v['product_id'];
            $ptids['items'][$v['product_id']]=$v;
        }
        $where = array();
        $where["product_id:IN"] = $pt_ids ;
        $where["store_is_open"] = 1 ;
        $pt_pro = Product_IndexModel::getInstance()->find($where);
        $pt_pro = array_values($pt_pro);
        foreach ($pt_pro as $k=>$v)
        {
            $product_id = $v["product_id"] ;
            $product_base = Product_BaseModel::getInstance()->get($product_id);
            $product_base = $product_base[$product_id] ;
            $v = $v + $product_base ;
            $v['product_unit_price'] = $ptids['items'][$v['product_id']]['activity_item_price'];
            $pt_pro[$k] = $v;
        }
        $rs['items'][] = [
            'title' => '拼团活动',
            'data' => $pt_pro,
            'st' => $ptids
        ];
///end
///start
        $broadcast = Store_BroadcastBaseModel::getInstance()->lists([], ['broadcast_id'=>'desc'], 1, 2);
        $broadcastItem = [];
        foreach ($broadcast['items'] as $v)
        {
            $broadcastItem[] = [
                'storeId' => $v['store_id'],
                'roomId' => $v['room_id'],
                'sysRoomId' =>$v['broadcast_id'],
                'cover' => $v['broadcast_image'],
                'title' => $v['broadcast_title']
            ];
        }

        $rs['items'][] = [
            'title' => '在线直播',
            'data' => $broadcastItem
        ];
///end

        $data['pages'] = $rs;
        //获取手机端titile
        $data['pages']['items']['wap_title']=Base_ConfigModel::getConfig('wap_site_name');

        if($channel_code = s('channel_code')){
            $channel_row = Base_ExternalChannelModel::getInstance()->findOne(['channel_id'=>$channel_code]);
            if($channel_row){
                $data['pages']['items']['wap_title'] = $channel_row['channel_name'];
            }
        }

         //查找开放礼包
         $package_row['is_start']=1;
         $package_row['activity_type']=1;
         $activity_row = array();
         $packages=Store_ActivityPackageModel::getInstance()->find($package_row);
         if($packages)
         {
            // 根据礼包id获取礼包内的红包id
             $package_ids=array_column($packages, 'activity_id');
             $resenvelopes=Store_PackageRedenvelopesModel::getInstance()->get($package_ids);
             foreach ($resenvelopes as $key => $value) {
                 $resenvelopes[$value['package_id']]['redenvelopes_id']=explode(",",$resenvelopes[$value['package_id']]['redenvelopes_id']);
             }
             $resenvelopes_ids=array_column($resenvelopes, 'redenvelopes_id');

             foreach($resenvelopes_ids as $k=>$v){
                 foreach($v as $key=>$val){
                     $activity_row['activity_id'][]=$val;
                 }
             }
             if(!empty($activity_row))
             {
                //获取红包的活动id
                 $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
                 $User_RedenvelopesModel=User_RedenvelopesModel::getInstance();
                 $activity_row['activity_state'] = StateCode::ACTIVITY_STATE_NORMAL;  //正常
                 $activity_row['activity_type_id'] = array(1132,1133);  //是店铺红包/优惠卷
                 $store_activity = $Store_ActivityBaseModel->lists($activity_row);
                $data['pages']['items']['new_package']=$store_activity['items'];
             }
         }

         $store_base_rows  = Store_BaseModel::getInstance()->find(['store_is_open'=>1,'store_video:!='=>'']);
         if($store_base_rows){
             $video_list = array();
             foreach($store_base_rows as $key=>$store){
                 $video_list[$store['store_id']]['store_id'] = $store['store_id'];
                 $video_list[$store['store_id']]['store_video'] = $store['store_video'];
                 $video_list[$store['store_id']]['store_video_cover'] = $store['store_video_cover'];
             }

             $data['pages']['items']['store_video_list'] = array_values($video_list);
         }else{
             $data['pages']['items']['store_video_list'] = array();
         }

        $this->render('default', $data);
    }


    public function mobile()
    {

        $data = [];
        //城市分站
        if( $subsite_id = i('subsite_id') ){
            $rs = Subsite_BaseModel::getInstance()->getPage($subsite_id,1,2);
        } else {
            $rs = Page_ModuleModel::getInstance()->findPageData(array('page_id'=>1001, 'pm_enable'=>1), array('pm_order'=>'ASC'));
        }

        $data['pages'] = $rs;
        $this->render('default', $data);
    }

    public function message()
    {

        $user_id= Zero_Perm::getUserId();
        $user_history_package=User_PackageModel::getInstance()->get($user_id);
        if($user_history_package)
        {
            if($user_history_package[$user_id]['user_message']==0)
            {
                User_PackageModel::getInstance()->edit($user_id, array('user_message'=>"1"));
                $data['status']=200;
            }else
            {
                $data['status']=250;
            }
        }else
        {
            $data['status']=250;
        }

        $this->render('default', $data);
    }

    public function app()
    {
        $tpl_id  = Base_ConfigModel::getConfig('plantform_template', '105');
        $store_id = 0;

        $app_row = Page_AppModel::getInstance()->findOne(array('store_id'=>$store_id, 'tpl_id'=>$tpl_id));
        $app_id = $app_row['app_id'];

        $page_base_row = Page_BaseModel::getInstance()->findOne(array('store_id'=>$store_id, 'app_id'=>$app_id, 'page_index'=>1));
        $page_base_row['plantform_template'] = $app_row['app_id'];


        $this->render('store', $page_base_row);
    }

    /**
     * menu
     *
     * @access public
     */
    public function userCenterMenu()
    {
        $user_id = Zero_Perm::getUserId();

        $data['menu'] = decode_json('{"type":1,"list":[{"id":1,"name":"我的拼团","isShow":true,"color":"#DB384C","icon":"icon-gouwu","FeatureKey":"FightGrp"},{"id":2,"name":"分销佣金","isShow":true,"color":"#44afa4","icon":"icon-xiaojinku","FeatureKey":"MemCashAcct"},{"id":3,"name":"我的预约","isShow":true,"color":"#44afa4","icon":"icon-shijian","FeatureKey":""},{"id":4,"name":"我的砍价","isShow":true,"color":"#ffc333","icon":"icon-kanjia","FeatureKey":"CutPrice"},{"id":5,"name":"优惠券","isShow":true,"color":"#56ABE4","icon":"icon-youhuiquan","FeatureKey":"Coupon"},{"id":6,"name":"会员俱乐部","isShow":true,"color":"#ffc333","icon":"icon-zuanshi","FeatureKey":"MemGrade"},{"id":7,"name":"商品收藏","isShow":true,"color":"#56ABE4","icon":"icon-liwu","FeatureKey":"FavProd"},{"id":8,"name":"收货地址","isShow":true,"color":"#1BC2A6","icon":"icon-shouhuodizhi","FeatureKey":""},{"id":9,"name":"关于商家","isShow":false,"color":"#DB384C","icon":"icon-store","FeatureKey":"AbtVendor"},{"id":10,"name":"用户反馈","isShow":true,"color":"#DB384C","icon":"icon-yonghufankui","FeatureKey":""},{"id":11,"name":"清除缓存","isShow":true,"color":"#DB384C","icon":"icon-yonghufankui","CleanCacheKey":""}]}');

        $this->render('store', $data);
    }

    /**
     * 返回搜索关键词
     *
     * @access public
     */
    public function getSearchInfo()
    {
        $data = array();

        $Base_ConfigModel = Base_ConfigModel::getInstance();
        $suggest_search_words = $Base_ConfigModel->getConfig('suggest_search_words');
        $search_hot_words = $Base_ConfigModel->getConfig('search_hot_words');

        $suggest_search_row = $suggest_search_words[array_rand($suggest_search_words)];

        $data['suggest_search_words'] = $suggest_search_row;
        $data['search_hot_words'] = $search_hot_words;


        if (Zero_Perm::getUserId())
        {
            $User_SearchHistoryModel = User_SearchHistoryModel::getInstance();
            $key_rows = $User_SearchHistoryModel->find(array('user_id'=>Zero_Perm::getUserId()), array('search_time'=>'DESC'));
            $data['search_history_words'] = array_values(array_column_unique($key_rows, 'search_keyword'));
        }
        else
        {
            $data['search_history_words'] = array();
        }

        $this->render('default', $data);
    }


    /**
     * 返回搜索关键词
     *
     * @access public
     */
    public function delSearchHistory()
    {
        $user_id = Zero_Perm::getUserId();

        $User_SearchHistoryModel = User_SearchHistoryModel::getInstance();

        $key_rows = $User_SearchHistoryModel->find(array('user_id'=>Zero_Perm::getUserId()));

        $search_id_row = array_values(array_column_unique($key_rows, 'search_id'));

        $flag = $User_SearchHistoryModel->remove($search_id_row);

        if( $flag ){
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data = array();
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 返回商品搜索过滤信息
     *
     *
     * @access public
     */
    public function getSearchFilter()
    {
        $data = array();

        $district_parent_id = i('district_parent_id', 0);

        $Base_DistrictModel = Base_DistrictModel::getInstance();
        $district_rows = $Base_DistrictModel->getDistrictByParentId($district_parent_id, false);

        $data['area'] = $district_rows;

        /* @var $Base_ContractTypeModel Base_ContractTypeModel */
        $Base_ContractTypeModel = Base_ContractTypeModel::getInstance();

        $data['contract'] = array_values($Base_ContractTypeModel->find());

        $this->render('default', $data);
    }

    public function district()
    {
        $district_id = i('district_id');

        /* @var $Base_DistrictModel Base_DistrictModel*/
        $Base_DistrictModel = Base_DistrictModel::getInstance();
        $data['items'] = $Base_DistrictModel->getDistrictByParentId($district_id);
        $this->render('default', $data);
    }

    public function getAllDistrict()
    {
        $district_id = i('district_id');

        /* @var $Base_DistrictModel Base_DistrictModel*/
        $Base_DistrictModel = Base_DistrictModel::getInstance();
        $data['items'] = $Base_DistrictModel->getDistrictByParentId($district_id);
        $this->render('default', $data);
    }

    public function getDistrictByName()
    {
        $district_name_row = r('district_name_row');

        /* @var $Base_DistrictModel Base_DistrictModel*/
        $Base_DistrictModel = Base_DistrictModel::getInstance();
        $data = $Base_DistrictModel->getDistrictByName($district_name_row);

        $this->render('default', $data);
    }


    public function info()
    {
        $data = array(
            'version'=>VER,
            'name'=>Base_ConfigModel::getConfig('site_name'),
            'logo'=>Base_ConfigModel::getConfig('site_logo'),
            'logo_code'=>Base_ConfigModel::getConfig('site_logo'),
            'copyright'=>Base_ConfigModel::getConfig('copyright'),
            'icp_number'=>Base_ConfigModel::getConfig('icp_number'),
            'plantform_template'=>Base_ConfigModel::getConfig('plantform_template'),
            'statistics_code'=>Base_ConfigModel::getConfig('statistics_code'),

            'config'=>array(
                'multishop_enable'=>Base_ConfigModel::getConfig('multishop_enable'),
                'evaluation_enable'=>Base_ConfigModel::getConfig('evaluation_enable'),
                'saas_status'=>Base_ConfigModel::getConfig('saas_status'),
                'virtual_enable'=>Base_ConfigModel::getConfig('virtual_enable'),
                'o2o_enable'=>Base_ConfigModel::getConfig('o2o_enable'),
                'redpacket_enable'=>Base_ConfigModel::getConfig('redpacket_enable'),
                'credit_enable'=>Base_ConfigModel::getConfig('credit_enable'),
                'cache_expire'=>Base_ConfigModel::getConfig('client_cache_expire', 3600),
                'cache'=>Base_ConfigModel::getConfig('client_cache', 1),
            )
        );

        $this->render('default', $data);
    }

    public function shop()
    {
        $this->render();
    }

    public function error()
    {
        $this->render('default');
    }

    public function maintenance()
    {
        $this->render('default');
    }

    public function getLoginInfo()
    {
        //七天自动确认收货
        //  $res=Order_BaseModel::getInstance()->lists(array('order_state_id'=>"2040"));
        // for($i=0;$i<=count($res['items']);$i++)
        // {
        //  if(floor((strtotime(date("Y-m-d H:i:s"))-strtotime($res['items'][$i]['order_time']))/86400)>=7)
        //  {
        //      $a[]=$res['items'][$i]['order_id'];
        //  }
        // }

        //   foreach ($a as $key => $value) {
        //   if(empty($value))
        //   {
        //     continue;
        //   }
        //   $arr[]=$value;
        // }
        //  $rows=Order_BaseModel::getInstance()->get($arr);
        // $flag=Order_BaseModel::getInstance()->receive($arr, $rows);
        $data = array('user_row'=>array());

        if (Zero_Perm::checkUserPerm(true))
        {
            $data['user_row'] = Zero_Perm::getUserRow();
            $user_info_row = User_InfoModel::getInstance()->getOne($data['user_row']['user_id']);
            $user_level_id = intval($user_info_row['user_level_id']);
            $user_level_row = Base_UserLevelModel::getInstance()->getOne($user_level_id);


            $data['user_row']['user_avatar'] = $user_info_row['user_avatar'];
            $data['user_row']['user_rank'] = $user_level_row;
        }



        if (self::isLogin())
        {
            $url_logout = url('Login', 'logout') . LoginModel::callbackStr();
            $url_favorites = url('User_Favorites', 'item') . LoginModel::callbackStr();
            $url_order = url('User_Order', 'index') . LoginModel::callbackStr();
            $url_account = url('User_Account', 'index') . LoginModel::callbackStr();

            $nickname = self::$data['user']['user_nickname'];
            $top_html = <<<EOT
    <div id="user-info-top" class="user-info pull-right">
        <div class="dropdown">
            <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="{$url_account}"   data-pjax="#page-container"  ><span>{$nickname}</span></a>
            <ul class="dropdown-menu mega_dropdown" role="menu">
                <li><a href="{$url_order}"  data-pjax="#page-container" >我的订单</a></li>
                <li><a href="{$url_favorites}"  data-pjax="#page-container" >我的收藏</a></li>
                <li><a href="{$url_logout}">退出</a></li>
            </ul>
        </div>
    </div>
EOT;
            $center_html = <<<EOT
                <p class="hi"><span>Hi, {$nickname}！</span></p>
                <p class="hide"><a href="{$url_order}" class="login"> 用户中心</a> <a class="register" href="{$url_logout}"> 退出</a></p>
                <p></p>
EOT;
        }
        else
        {
            $url_login = url('Login', 'login') . LoginModel::callbackStr();
            $url_register = url('Login', 'register') . LoginModel::callbackStr();

            $top_html = <<<EOT
    <div class="support-link">
        <a href="{$url_login}">登录</a>
        <a href="{$url_register}">注册</a>
    </div>
EOT;

            $center_html = <<<EOT
                <p class="hi hide"><span>Hi~欢迎您！!</span></p>
                <p class="hi"><a href="{$url_login}" class="login"><span class="fa fa-user-circle "></span> 登录</a> <a class="register" href="{$url_register}"><i class="fa fa-id-card"></i> 注册</a></p>
                <p></p>
EOT;
        }

        $data['top_html'] = $top_html;
        $data['center_html'] = $center_html;


        $this->render('default', $data);
    }

    //专题页面
    public function special(){
        $page_id = i('page_id');

        $data = [
            'user_row' => []
        ];

        if (Zero_Perm::checkUserPerm(true))
        {
            $data['user_row'] = Zero_Perm::getUserRow();
        }

        $Page_ModuleModel = Page_ModuleModel::getInstance();

        $page_data = $Page_ModuleModel->find(array('page_id'=>$page_id, 'pm_enable'=>1), array('pm_order'=>'ASC'));
        $data['floor'] = $Page_ModuleModel->fixPcPageModuleData($page_data);
        $pm_rows =[];
        foreach ($data['floor'] as $pm_row)
        {
            if (1003 == $pm_row['module_id'] || 1000 == $pm_row['module_id'])
            {
                $pm_rows[$pm_row['module_id']] = $pm_row;
            }
            else
            {
                $pm_rows[1001][] = $pm_row;
            }
        }
        $data['floor'] = $pm_rows;

        //服务
        $data['contract'] = array_values(Base_ContractTypeModel::getInstance()->find(array('contract_type_enable'=>1), array('contract_type_order'=>'ASC')));

        if ($this->typ == 'e')
        {
            $this->setTitle(str_replace(array('{site_name}'), array(Base_ConfigModel::getConfig('site_name')), Base_ConfigModel::getConfig('site_title')));
            $this->setKeywords(str_replace(array('{site_meta_keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword')), Base_ConfigModel::getConfig('site_keywords')));
            $this->setDescription(str_replace(array('{site_meta_description}'), array(Base_ConfigModel::getConfig('site_meta_description')), Base_ConfigModel::getConfig('site_description')));
        }
        $this->render('default', $data);
    }


    public function city(){
        $this->name = 'category-page';

        $data = array();

        $Subsite_BaseModel = Subsite_BaseModel::getInstance();
        $hot_lists = $Subsite_BaseModel->lists(array('subsite_enable'=>1),array('subsite_is_hot'=>'DESC'),1,10);
        $data['hot_lists'] = $hot_lists['items'];


        $city_rows = Subsite_BaseModel::getInstance()->lists(['subsite_enable'=>1],['subsite_initial'=>'ASC']);
        $initial = array_column($data, 'subsite_initial');

        $city_lists = array();
        foreach ($city_rows['items'] as $key => $value) {
            $city_lists['items'][$value['subsite_initial']][] = $value;
        }

        $data['city_lists'] = $city_lists['items'];

        $this->render('default', $data);
    }


    public function pageViews(){
        if(  Base_ConfigModel::getConfig('Plugin_Statistics') ){
            Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));

            //页面浏览
            if (Zero_Perm::checkUserPerm(true))
            {
                $user_row = Zero_Perm::getUserRow();
                $res = do_action('page_views',$user_row['user_account'],'Statistics');
            } else {
                $res = do_action('page_views','Statistics');
            }
        }
    }


    public function goodsViews(){
        if(  Base_ConfigModel::getConfig('Plugin_Statistics') ){
            Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));
            $item_id = i('item_id');
            //商品浏览
            if( Zero_Perm::getUserId() ){
                $user_row = Zero_Perm::getUserRow();
                do_action('goods_views', $item_id,$user_row['user_account'],'Statistics');
            } else {
                do_action('goods_views', $item_id, 'Statistics');
            }
        }
    }

    public function test1()
    {
        /*$message_id = 'balance-change-reminder';
        $args = array(
            'change_amount' => '666',
            'des' => "测试1",
            'freeze_amount' => '',
        );
        Message_TemplateModel::getInstance()->sendNoticeMsg(10002, 0, $message_id, $args);*/



    }


    public function locales(){
        $registry = Zero_Registry::getInstance();

        $language = $registry['language'];

        $data = include LAN_PATH . '/'. $language .'/message.php';

        $this->render('index', $data);
    }

    public function translate(){
        $key = s('key');

        $data[$key] = __($key);
        $this->render('index', $data);
    }

    public function test(){
         // $activity = new Activity_ActivityModel("group");
//        $user = User_BaseModel::getInstance();
//        $rs = $user->findOne(['user_id'=>10001]);
//        $rs = $user->find(['user_id:IN'=>[10001,11396]]);
//        $rs = $user->find2(['user_id:IN'=>[10001,11396]]);
//        foreach($rs as $v)
//        {
//            var_dump($v->user_id);
//        }
//        print_r($user->UserInfo);//findOne()时用
//       var_dump($user->UserBind);//findOne()时用
         

        
         $data =  array("code"=>"00001");
         
         $this->render('index', $data);
    




    }

    public function join_info()
    {
        $data = [];
        $data['joinin_investment_direction'] = Base_ConfigModel::getConfig('joinin_investment_direction');
        $data['joinin_standard'] = Base_ConfigModel::getConfig('joinin_standard');
        $data['joinin_condition'] = Base_ConfigModel::getConfig('joinin_condition');
        $data['joinin_cooperation_details'] =  Base_ConfigModel::getConfig('joinin_cooperation_details');
        $data['joinin_expenses_details'] = Base_ConfigModel::getConfig('joinin_expenses_details');
        $this->render('index', $data);
    }

    public function reg_info()
    {
        $data = [];
        $data['reg_protocols_description'] = Base_ConfigModel::getConfig('reg_protocols_description');
        $data['open_store_description'] = Base_ConfigModel::getConfig('open_store_description');
        $data['purchase_activity_description'] = Base_ConfigModel::getConfig('purchase_activity_description');
        $data['circle_used_protocols_description'] = Base_ConfigModel::getConfig('circle_used_protocols_description');
        $data['distribution_protocols_description'] = Base_ConfigModel::getConfig('distribution_protocols_description');
        $data['distribution_vip'] = Base_ConfigModel::getConfig('distribution_vip');
        $data['presale'] = Base_ConfigModel::getConfig('presale');
        $data['member_upgrade_protocol'] = Base_ConfigModel::getConfig('member_upgrade_protocol');
        $this->render('index', $data);
    }

    public function store_info()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();
        $data = [];
        if( !$store_id ){
            $data = Store_BaseModel::getInstance()->findOne(['user_id' => $user_id,'store_is_open' => 1,'store_state_id' => 3240]);
            if( $data ){
                $user_row = User_BaseModel::getInstance()->getOne($user_id);
                $encrypt_row            = array();
                $encrypt_row['user_id'] = $user_id;
                $user_key = $user_row['user_key'];
                $encrypt_str = Zero_Perm::encryptUserInfo($encrypt_row, $user_key);
                $data['k']   = $encrypt_str;
                $data['key'] = $encrypt_str;
                $data['rid'] = $_COOKIE[Zero_Perm::getCookieRoleId()];
                $store_id = $data['store_id'];
            }
        } else {
            $data = Store_BaseModel::getInstance()->getOne($store_id);
        }

        if( $data ){
            $Order_BaseModel = Order_BaseModel::getInstance();
            $data['order']['day_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, true);
            $data['order']['yestoday_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, 1);
            $data['order']['month_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, null, true);
            $data['order']['lastmonth_num'] = $Order_BaseModel->getOrderNum(null, $store_id, null, null, 1);
            $data['order']['pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH, $store_id);

            $where=[];
            $where['return_state_id']=3125;
            $where['return_finish_time:>=']=date("Y-m-d 00:00:00");
            $where['return_finish_time:<=']=date("Y-m-d 23:59:59");
            $where['store_id']=$store_id;
            $oreder_return=Order_ReturnModel::getInstance()->lists($where);
            $sum = 0;
            foreach($oreder_return as $item){
                $sum += (int) $item['return_refund_amount'];
            }
            $today=  $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH,$store_id,true);
            $amount= $today-$sum;
            $data['order']['day_pay_amount'] =$amount;



//            $data['order']['day_pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH,$store_id,true);
            $data['order']['yestoday_pay_amount'] = $Order_BaseModel->getOrderPaymentAmount(StateCode::ORDER_STATE_FINISH,$store_id,1);
        }

        // 查询账户余额
       
       $User_ResourceModel = new User_ResourceModel();
       $where = array();
       $where["user_id"] =  $user_id  ;
       $resourceInfo = $User_ResourceModel -> findOne($where);
       $data['user_money'] = $resourceInfo["user_money"] ;
       $data['user_money_frozen'] = $resourceInfo["user_money_frozen"] ;
       $data['user_recharge_card'] = $resourceInfo["user_recharge_card"] ;
       $data['user_recharge_card_frozen'] = $resourceInfo["user_recharge_card_frozen"] ;
       $data['user_points'] = $resourceInfo["user_points"] ;
       $data['user_points_frozen'] = $resourceInfo["user_points_frozen"] ;
       $data['user_credit'] = $resourceInfo["user_credit"] ;
       $data['user_credit_frozen'] = $resourceInfo["user_credit_frozen"] ;
       $data['user_credit_total'] = $resourceInfo["user_credit_total"] ;
       $data['user_margin'] = $resourceInfo["user_margin"] ;
       $data['user_redpack'] = $resourceInfo["user_redpack"] ;
       $data['user_sp_frozen'] = $resourceInfo["user_sp_frozen"] ;
       $data['user_sp_base'] = $resourceInfo["user_sp_base"] ;
       $data['user_sp_buy'] = $resourceInfo["user_sp_buy"] ;
       $data['user_sp_profit'] = $resourceInfo["user_sp_profit"] ;

        $this->render('index', $data);
    }

    private function fixedvoucher(&$voucher_list,$money)
    {
        //过滤掉不可使用的优惠券，
        foreach ($voucher_list['items'] as $key=>$item) {

            if ($item['voucher_state_id'] != StateCode::VOUCHER_STATE_UNUSED || $money < $item['voucher_subtotal'])
            {
                unset($voucher_list['items'][$key]);
            }
        }
    }

    public function calUnUsedVoucher() //预留，代码不全，已作废
    {
        $type = i('type',1);//1.平台，2，店铺
        $money = s("money");
        $column_row                     = array();
        $column_row['voucher_state_id'] = StateCode::VOUCHER_STATE_UNUSED;//可用的的优惠券
        $User_VoucherModel              = User_VoucherModel::getInstance();
        if($type == 1)
        {
            $voucher_list  = $User_VoucherModel->getLists($column_row, array('voucher_subtotal'=>'DESC'));
            $this->fixedvoucher($voucher_list);
        }
        else
        {
            $store_id = i("store_id");
            $column_row['user_id']          = Zero_Perm::getUserId();
            $column_row['store_id']          = $store_id;
            $voucher_list  = $User_VoucherModel->getLists($column_row, array('voucher_subtotal'=>'DESC'));
            $this->fixedvoucher($voucher_list);
        }
        $this->render('index', $voucher_list);
    }

    public function income()
    {
        $store_id = Zero_Perm::getStoreId();

        $sql = "select sum(order_payment_amount) as order_payment_amount,count(*) as num from shop_order_base WHERE order_state_id = 2060 AND store_id = $store_id";
        $s = s("start_time");
        $e = s("end_time");
        if($s)
        {
            if($e)
            {
                $start_time = $s." 00:00:00";
                $end_time = $e." 23:59:59";
            }
            else
            {
                $start_time = $s." 00:00:00";
                $end_time = $s." 23:59:59";
            }
            $sql.=" AND order_time >= '$start_time' AND order_time <= '$end_time'";
        }
        $data = Order_BaseModel::getInstance()->sql->getAll($sql);
        $data = current($data);
        $data['data_payment_amount'] = money_format("%.2n", $data["order_payment_amount"] / $data["num"]);

        $where=[];
        $where['return_state_id']=3125;
        $where['return_finish_time:>=']=$start_time;
        $where['return_finish_time:<=']=$end_time;
        $where['store_id']=$store_id;
        $oreder_return=Order_ReturnModel::getInstance()->lists($where);
        $sum = 0;
        foreach($oreder_return as $item){
            $sum += (int) $item['return_refund_amount'];
        }

        $data['data_payment_amount']= money_format("%.2n", $data['data_payment_amount']-$sum);
        $data['order_payment_amount']= money_format("%.2n", $data['order_payment_amount']-$sum);

        $this->render('index', $data);
    }

    public function verification()
    {
        $data = [];
        $store_id = Zero_Perm::getStoreId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        $column_row['delivery_type_id'] = 5;//订单类型为核心订单
        $column_row['store_id'] = $store_id;
        $column_row['order_is_received'] = s("type",0);

        $chan_code_order = Order_ChainCodeModel::getInstance()->getLists(['store_id'=>$store_id,'chain_code_status'=>s("type",0)],$sort,$page,$rows);
        $order_ids = [];
        foreach($chan_code_order["items"] as $v)
        {
            $order_ids[] = $v["order_id"];
        }

        $temp = Order_InfoModel::getInstance()->getLists(["order_id:IN"=>$order_ids],$sort,1,5000);
//        $temp = Order_InfoModel::getInstance()->getLists($column_row,$sort,$page,$rows);
        foreach ($temp['items'] as $v)
        {
            $order_items = Order_ItemModel::getInstance()->find(array('order_id'=>$v['order_id']), array('order_item_id'=>'DESC'));
            $user = User_BaseModel::getInstance()->findOne(['chain_ids'=>$v['chain_id']]);
            $user = $user;
            foreach ($order_items as $v1)
            {
                $data[] = [
                    "order_id" => $v['order_id'],
                    "order_item_id" => $v1['order_item_id'],
                    "item_id" => $v1['item_id'],
                    "order_title" => $v['order_title'],
                    "item_name" => $v1['item_name'],
                    "order_item_image" => $v1['order_item_image'],
                    "spec_info" => $v1["spec_info"],
                    "order_item_unit_price" => $v1["order_item_unit_price"],
                    "order_item_quantity"=>$v1["order_item_quantity"],
                    "order_verification_finished_time"=>$v["order_finished_time"],
                   "verification_user"=>isset($v['verification_user']) ? $v['verification_user'] : ""  
                ];
            }

        }
        $this->render('index', $data);
    }

    public function testabc()
    {
        $data = Order_BaseModel::getInstance()->lists([],[],1,550);
        $this->render('index', $data);
    }

    public function cutRule()
    {
        $data = [];
        $activity_rules = Base_ConfigModel::getConfig('cutprice_rules');
        $data['cutprice_rules'] = htmlspecialchars_decode($activity_rules);
        $this->render('index', $data);
    }

    public function protocol()
    {
        $data = [];
        $data[] = Base_ConfigModel::getConfig('privite_protocols_description');
        $this->render('index', $data);
    }

    public function about()
    {
        $data = [];
        $data[] = Base_ConfigModel::getConfig('newaboutus');
        $this->render('index', $data);
    }

        //注销账号
    public function cancel(){
        $user_id=Zero_Perm::getUserId();
        $user_base=User_BaseModel::getInstance()->getOne($user_id);
        if(!$user_base){
            throw new Exception(__("用户不存在"));
        }
        if( $user_base["user_id"] == "10001" || $user_base["user_account"] == "admin"){
            throw new Exception(__("管理员账号无法注销"));
        }
        if(Zero_Perm::getStoreId()){
            throw new Exception(__("商家账号无法注销"));
        }
        $rs_row = [];
        User_BaseModel::getInstance()->sql->startTransactionDb();
        $flag = User_BaseModel::getInstance()->remove($user_id);
        if(check_rs($flag,$rs_row) === false){
            throw new Exception("账号注销失败");
        }
        $flag = User_InfoModel::getInstance()->remove($user_id);
        if(check_rs($flag,$rs_row) === false){
            throw new Exception("账号注销失败");
        }
        $bindIds = User_BindConnectModel::getInstance()->findKey(['user_id' => $user_id]);
        if($bindIds){
            $flag = User_BindConnectModel::getInstance()->remove($bindIds);
            if(check_rs($flag,$rs_row) === false){
                throw new Exception("账号注销失败");
            }
        }
        if(is_ok($rs_row) && User_BaseModel::getInstance()->sql->commitDb()) {
            $msg    = __('操作成功');
            $status = 200;
        }else{
            User_BaseModel::getInstance()->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }
        $data['user_id']=$user_id;
        $this->render('default', $data, $msg, $status);
    }

    public function send()
    {
//        $user_id = Zero_Perm::getUserId();
//        $store_id = Zero_Perm::getStoreId();
//        // 退货单提交成功，对商家进行提醒
//        $message_id = 'new_order_reminder';
//        $args = array(
//            'order_id' => 123456789,
//            'order_price' => "123.00",
//        );
//        Message_TemplateModel::getInstance()->sendNoticeMsg(0, $store_id, $message_id, $args);
    }

    public function is_config()
    {
        $data = [];
        $data[] = Base_ConfigModel::getConfig(s("key"));
        $this->render('index', $data);
    }


    public function check(){
        Zero_Perm::checkUserPerm(true);
    }





    public function up(){
        $Product_BaseModel=Product_BaseModel::getInstance();
        $Product_JingDongModel=Product_JingDongModel::getInstance();
        $Product_IndexModel=Product_IndexModel::getInstance();
        $flag=array();
        $store_list=$Product_BaseModel->sql->getAll("SELECT shop_product_base.product_id, shop_product_base.sku_ids FROM `shop_product_base` WHERE shop_product_base.sku_ids != 0");
        foreach($store_list as $key=>$val){
            $sku_ids=$val['sku_ids'];
            $product_id=$val['product_id'];

            $jd_info=$Product_JingDongModel->getOne($sku_ids);
            if($jd_info&&$jd_info['brand_id']){
                $flag[$product_id]=$Product_IndexModel->edit($product_id,array('brand_id'=>$jd_info['brand_id']));
            }
        }
        var_dump($flag);exit;
    }

    //个人中心基本设置
    public function  setList(){
       
        $menList = array();

        $item = array();
        $item["title"] = "基本信息";
        $item["subtitle"] = "账户基本信息管理";
        $item["url"] = "/pages/user/userInfo";
        $item["isshow"] = "1";
        $item["itemid"] = "baseinfo";

        $menList[] = $item ;

        $item = array();
        $item["title"] = "手机验证";
        $item["subtitle"] = "若您的手机已经丢失或停用，请立即修改更换";
        $item["url"] = "/pages/user/verifyPhone";
        $item["isshow"] = "1";
        $item["itemid"] = "vertel";

        $menList[] = $item ;


        $item = array();
        $item["title"] = "登录密码";
        $item["subtitle"] = "建议您定期更改密码以保护账户安全";
        $item["url"] = "/pages/user/changeMode?type=1";
        $item["isshow"] = "1";
        $item["itemid"] = "loginpwd";

        $menList[] = $item ;


         $item = array();
        $item["title"] = "支付密码";
        $item["subtitle"] = "建议您定期更改密码以保护账户安全";
        $item["url"] = "/pages/user/changeMode?type=2";
        $item["isshow"] = "1";
        $item["itemid"] = "paypwd";

        $menList[] = $item ;


         $item = array();
        $item["title"] = "实名认证";
        $item["subtitle"] = "账户实名认证信息管理";
        $item["url"] = "/pages/user/verify";
        $item["isshow"] = "1";
        $item["itemid"] = "veripeo";

        $menList[] = $item ;



         $item = array();
        $item["title"] = "账号绑定管理";
        $item["subtitle"] = "绑定微信快捷登录";
        $item["url"] = "/pages/user/account";
        $item["isshow"] = "1";
        $item["itemid"] = "bindaccount";

        $menList[] = $item ;


         $item = array();
        $item["title"] = "隐私政策";
        $item["subtitle"] = "";
        $item["url"] = "/pages/index/privacy";
        $item["isshow"] = "1";
        $item["itemid"] = "privacy";

        $menList[] = $item ;


        $item = array();
        $item["title"] = "服务协议";
        $item["subtitle"] = "";
        $item["url"] = "/pages/index/about";
        $item["isshow"] = "1";
        $item["itemid"] = "about";

        $menList[] = $item ;


        $item = array();
        $item["title"] = "联系客服";
        $item["subtitle"] = "";
        $item["url"] = "/pages/user/chat";
        $item["isshow"] = "1";
        $item["itemid"] = "chat";

        $menList[] = $item ;

        $item = array();
        $item["title"] = "注销账号";
        $item["subtitle"] = "";
        $item["url"] = "";
        $item["isshow"] = "1";
        $item["itemid"] = "cancelaccount";

        $menList[] = $item ;


        $data = array();

        $data['menList']=$menList;

        $msg = "个人中心基本设置";
        $status = 200 ;
        $this->render('default', $data, $msg, $status);


    }

    //关于我们 
    function about_us(){
        $data = array();  

        $article_id = 1037;

        $article = Article_BaseModel::getInstance()->getOne($article_id);
           
        $data[0] = $article['article_content'];

        $this->render('default', $data);
    }

}
?>