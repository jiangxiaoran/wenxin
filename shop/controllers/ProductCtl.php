<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ProductCtl extends PlatformController {
    /* @var $productBaseModel Product_BaseModel*/
    public $productBaseModel = null;

    /**
     * Constructor
     *
     * @global string $themes 视图风格
     *
     * @param  string $ctl    控制器目录
     * @param  string $met    控制器方法
     * @param  string $typ    返回数据类型
     *
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
    
        $this->name             = 'category-page';
        $this->productBaseModel = Product_BaseModel::getInstance();
    }
    
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('default');
    }
    
    /**
     * 列表数据, 不论用户是否登录，收藏等等数据不做处理。
     * SELECT *,(BIT_COUNT((CONV(`img_hash1`,16,10)^CONV('f000',16,10))) + BIT_COUNT((CONV(`img_hash2`,16,10)^CONV('f000',16,10))) + BIT_COUNT((CONV(`img_hash3`,16,10)^CONV('f000',16,10))) + BIT_COUNT((CONV(`img_hash4`,16,10)^CONV('f000',16,10)))) as hamming_distance FROM `shop_product_image`
     * @access public
     */
    public function lists()
    {
        $data = array();
        
        $column_row = array();
        
        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }
    
        if ($store_id = i('store_id'))
        {
        }

        if ($brand_id = i('brand_id', 0))
        {
        }

    
        //进入商品分类页面
        if (true || $column_row)
        {
    
            $show_type = Base_ConfigModel::getProductShowType();
            $column = array();
            $column["product_verify_id"] =  StateCode::PRODUCT_VERIFY_PASSED;
            $column["product_state_id"] =  StateCode::PRODUCT_STATE_NORMAL;

            $coordinate = r('coordinate');
            if($coordinate){
                $lng = $coordinate['lng'];
                $lat = $coordinate['lat'];
                $column["lng"] =  $lng;
                $column["lat"] =   $lat;
            }

            $this->productBaseModel ->setColumns($column);
            $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);

           
            $data['show_type'] = $show_type;
    
            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);
            
          

            $data['cat'] = array();
            $data['cat_child'] = array();
            $keyword = s('keyword', s('keywords'));
            $data['brand'] = $Base_ProductCategoryModel->getBrandByCategoryId($category_id, $store_id,$keyword);
            
            if ($category_id)
            {
                //读取上级分类信息
                $data['cat'] = $Base_ProductCategoryModel->getParentCategory($category_id);
            }
    
            if ($this->typ == 'e')
            {
                //分类SEO设置
                $keywords = ''; //关键词
                $description = ''; //
        
                if ($category_id)
                {
                    $keywords = ''; //关键词
                    $description = ''; //
                    $category_name = @current($data['cat'])['category_name'];
                }
                else
                {
                    $category_name = __('商品列表');
                }
        
                $title = s('keyword', s('keywords', $category_name));
        
                if ($brand_id)
                {
                    //读取上级分类信息
                    // 根据brand_id todo
                    $brand_row = Base_ProductBrandModel::getInstance()->getOne($brand_id);
    
                    $title = $title . ' - ' . $brand_row['brand_name'];
                }
                
                $this->setTitle(str_replace(array('{site_name}', '{category_name}', '{name}'), array(Base_ConfigModel::getConfig('site_name'), $category_name, $title), Base_ConfigModel::getConfig('category_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('category_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('category_description')));
            }

            //读取下一级分类信息
            $data['cat_child'] = $Base_ProductCategoryModel->getCategoryByParentId($category_id, false);

            if($data['cat_child']){
                foreach($data['cat_child'] as $k=>$v){
                    if($v['isshow'] == 2){
                        unset($data['cat_child'][$k]);
                    }
                }
            }

            $data['cat_child'] = array_values($data['cat_child']);
            
            
            //user_cart_quantity 列出当前商品在购物车中的数量
            if (i('user_cart_quantity'))
            {
                //读取商品在购物车中的数量。
                Zero_Perm::checkUserPerm(true);
                $user_id = Zero_Perm::getUserId();
                $cart_item_rows = array();
    
                if ($user_id && $store_id)
                {
                    $user_cart_rows = User_CartModel::getInstance()->find(array('user_id'=>$user_id, 'store_id'=>$store_id));
    
                    foreach ($user_cart_rows as $user_cart_row)
                    {
                        $cart_item_rows[$user_cart_row['item_id']] = @$cart_item_rows[$user_cart_row['item_id']] + $user_cart_row['cart_quantity'];
                    }
                }
                
                if ($cart_item_rows)
                {
                    foreach ($data['items'] as $product_index=>$product)
                    {
                        $data['items'][$product_index]['user_cart_quantity'] = intval(@$data['items'][$product_index]['user_cart_quantity']);
                        
                        foreach ($product['item_color'] as $item_index=>$item)
                        {
                            if (isset($cart_item_rows[$item['item_id']]))
                            {
                                $data['items'][$product_index]['user_cart_quantity'] += $cart_item_rows[$item['item_id']];
                            }
                            
                        }
                    }
                }
            }
        }
        else
        {
            $this->setMet('category');
        }
        
        //增加热卖商品
        $show_type = Base_ConfigModel::getProductShowType();
        $column_row = array();
        $column_row['category_id']  = $category_id;
        $column_row['product_type'] = StateCode::PRODUCT_TYPE_GENERAL;
        $column_row['product_state_id'] ="1001";
        $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
         //城市分站
        if( Base_ConfigModel::ifSubsite()){
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId(); 
           
            if( $subsite_id ){
                $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                $column_row['store_id'] = $store_ids;
            }
            
        }
        
         $column_row['store_is_open'] = "1";
      
        $data['hot_goods'] = $this->productBaseModel->listProduct($column_row, $sort=array(), $page=1, $rows=5, $show_type);
        
        
          foreach ($data['items'] as $key => $value) {
              $data['items'][$key]['activity']=Product_BaseModel::getInstance()->getProductItemOne($value['item_id']);
              //计算利润率
              $product_retail_min_rate = sprintf('%.2f',(intval($value['product_min_retail_price']) / $value['product_unit_price'] - 1)*100);
              $product_retail_max_rate = sprintf('%.2f',(intval($value['product_max_retail_price']) / $value['product_unit_price'] - 1)*100);
              $data['items'][$key]['rate'] = $product_retail_min_rate."% ~ ".$product_retail_max_rate."%";
          }
        $this->render('default', $data);
    }



    /**
     * 销量排行
     *
     * @access public
     */
    public function saleLists(){
        $page = i('page', 1);
        $rows = i('rows',20);
        $sort = array("product_sale_num"=>"DESC");
        
     
        $data = array();

        $column_row = array();
       
        //进入商品分类页面
        //上架的商品
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;


        //有效店铺
        $column_row['store_is_open'] = 1;

        //商品类型
        $column_row['product_type'] = 1001;


        //城市分站
        if(Base_ConfigModel::ifSubsite() ){
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId();

            if( $subsite_id ){
                $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                $column_row['store_id'] = $store_ids;
            }

        }

        $data = Product_BaseModel::getInstance()->listProduct($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }


    /**
     * 每日上新
     *
     * @access public
     */
    public function dayLists(){
        $page = i('page',1);
        $rows = i('rows',20);
        $sort = array("product_add_time"=>"DESC");
     
        $data = array();

        $column_row = array();

        //进入商品分类页面
        //上架的商品
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;

        //有效店铺
        $column_row['store_is_open'] = 1;

        //商品类型
        $column_row['product_type'] = 1001;

        $recent_row = Product_IndexModel::getInstance()->findOne($column_row,$sort);

         $column_row['product_add_time:>='] = strtotime(date('Y-m-d',$recent_row['product_add_time']));

        //城市分站
        if(Base_ConfigModel::ifSubsite() ){
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId();

            if( $subsite_id ){
                $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                $column_row['store_id'] = $store_ids;
            }

        }

        $data = Product_BaseModel::getInstance()->listProduct($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    public function listName()
    {
        $data = array();

        $column_row = array();

        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }

        if ($store_id = i('store_id'))
        {
        }

        if ($brand_id = i('brand_id', 0))
        {
        }

        $data = Product_BaseModel::getInstance()->lists();



        $this->render('default', $data);
    }

    /**
     * 读取
     *
     * @access public
     */
    public function item()
    {
        $this->detail();
    }
    
    /**
     * 通過item_id或者product_id获取商品详情
     *
     * @access public
     */
    public function detail()
    {


        Zero_Perm::checkUserPerm(true);
        $user_id = Zero_Perm::getUserId();

        $item_id    = i('item_id', i('id'));
        $product_id = i('product_id', i('id'));
        // $gb_id      = i('gb_id', 0); 团购活动修正的地方根据这样读取了
        $activity_id= i('activity_id',0);//活动ID
        
        if (!$item_id && $product_id)
        {
            // 根据$product_id读取产品
            $product_item_id_row = $this->productBaseModel->getProductItemIdByProductId($product_id);
            $item_id = @$product_item_id_row[0];
        }
        else
        {

        }

        // 根据item_id读取一个产品的信息，活动信息一并读取出来
        $item_row = $this->productBaseModel->getProductItemOne($item_id);

        // $mp_id = i('mp_id');
        // if($mp_id){
        //     //微店铺进来的 改价格
        //     $Store_MicroProductModel = new Store_MicroProductModel();
        //     $mp_row = $Store_MicroProductModel->getOne($mp_id);
        //     $item_row['item_sale_price'] = $item_row['item_sale_price']+$mp_row['add_price'];
        // }
        if($user_id == "10001" && s("actdo") == "check"){
           // 管理员审核查看

        }else{

            if($item_row["product_verify_id"] != StateCode::PRODUCT_VERIFY_PASSED){

                throw new Exception(__('商品待审核！'));
                return   false ;
            }
            if($item_row["product_state_id"] != StateCode::PRODUCT_STATE_NORMAL){

                throw new Exception(__('商品已经下架或不可以售'));
                return   false ;
            }

        }
       
        // 虚拟产品信息读取
        if ($item_row['is_virtual']) {
            $item_row = array_merge($item_row, Product_ValidPeriodModel::getInstance()->getOne($item_row['product_id']));
        }
        else
        {
            //判断是否启用门店
            if (true)
            {
                $item_row['is_chain'] = 1;
            }
        }

        $data = array();
        if ($item_row)
        {

            $data['item_row'] = (array)@$item_row;
           //查出用户已购买的数量
           $order_base = Order_BaseModel::getInstance()->find(array('order_state_id:>'=>2010,'order_state_id:<'=>2070,'buyer_user_id'=>$user_id));

           if(!empty($order_base)){
            $order_id_row = array_column($order_base,'order_id');   
           }else{
            $order_id_row = [-1];
           }
           $order_item = Order_ItemModel::getInstance()->find(array('order_id:IN'=>$order_id_row,'item_id'=>$item_id,'buyer_id'=>$user_id,'activity_type_id'=>0)); //已购买数量去除掉参加活动的订单
           $had_buy_num = 0;
           if(!empty($order_item)){
            foreach ($order_item as $key => $value) {
                $had_buy_num += $value['order_item_quantity'];
            }
           }

           $data['already_buy_num'] = $had_buy_num;


            if ($comment_flag = i('comment_flag'))
            {
                $last_comment_row = Product_CommentModel::getInstance()->findOne(array('product_id' => $item_row['product_id']), array('comment_id' => 'DESC'));
                $data['item_row']['last_comment_row'] = User_InfoModel::fixUserAvatar($last_comment_row, 1);
            }

            // 获取店铺消费者服务关联
            if ($data['item_row']['store_id'])
            {
                $store_contract = Store_ContractModel::getInstance()->find(array("store_id"=>$data['item_row']['store_id'], "contract_state"=>9, "contract_use_state"=>1));
                foreach($store_contract as $k=>$v){
                    $store_contract[$k] = $v['contract_type_id'];
                }
                $store_contract = array_values($store_contract);

                $data['item_row']['contractlist'] = Base_ContractTypeModel::getInstance()->get($store_contract);
            }

            // 判断是否有配送地区
            $district_id = Base_DistrictModel::getDefaultDistrictId();
            
            // 状态正常、可配送区域、商品数量
            $data['product_freight_info'] = $this->productBaseModel->getProductFreightInfo($item_row, $district_id);

            // 声明评论信息空数组
            $data['goods_evaluate_info'] = array();
            $data['goods_eval_list'] = array();
            $data['goods_commend_list'] = array();
            
            //店铺信息
            
            //是否启用多店铺
            $multishop_enable = Base_ConfigModel::getConfig('multishop_enable', false);
            
            // 店铺数据
            if ($multishop_enable || true)
            {
                $store_id = $item_row['store_id'];
                $store_rows = Store_BaseModel::getInstance()->getStore($store_id);
                // 验证店铺是否开启
                $store_is_open = $store_rows[$store_id]["store_is_open"];
                if($store_is_open !=1){
                        if(s("typ") == "json"){
                           $data = array();
                           $msg = "店铺已经关闭或不存在";
                           $status = 250 ;

                           $this->render('default', $data, $msg, $status);
                           return true ;
                        }else{
                          throw new Zero_Exception_Db(__('店铺已经关闭或不存在!'));                       
                        }                   
                }
                $analytics_rows = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);

                $product_analytics = Product_AnalyticsModel::getInstance()->getAnalyticsByItemId($item_id);

                $data['product_analytics'] = $product_analytics;
                $data['store_info'] = (array)@$store_rows[$store_id] + (array)@$analytics_rows[$store_id];
                if( $data['store_info']['store_description'] ){
                    $data['store_info']['store_description'] = htmlspecialchars_decode( $data['store_info']['store_description'] );
                }
                
                $data['store_info']['im_chat'] = true;
                
                $data['multishop_enable'] = $multishop_enable;

                $data['store_is_favorite'] = User_FavoritesStoreModel::getInstance()->findOne(array('user_id'=>$user_id, 'store_id'=>$store_id));

            }

           
             $comments=Product_CommentModel::getInstance()->find(array('item_id'=>$item_id));
             $data['item_row']['product_evaluation_num']=count($comments);
            
            $data['is_had_bought'] = 0;

            //收藏标记
            $data['is_favorite'] = 0;
            if ($user_id)
            {
                $wish_row = User_FavoritesItemModel::getInstance()->findOne(array('user_id'=>$user_id,'item_id'=>$item_id));
                
                if ($wish_row)
                {
                    $data['favorites_item_id'] = $wish_row['favorites_item_id'];
                    $data['is_favorite'] = 1;
                }
            }
    
           
            $data['cat'] = array();
    
            if ($category_id = $item_row['category_id'])
            {
                //读取上级分类信息
                $data['cat'] = Base_ProductCategoryModel::getInstance()->getParentCategory($category_id);
                $current_cat_row = end($data['cat']);
    
                $data['item_row']['category_name'] = $current_cat_row['category_name'];
            }

            
            //用户信息
    
            $store_user_id = $data['store_info']['user_id'];
            $data['user_info'] = User_InfoModel::getInstance()->getUserOne($store_user_id);

            //客服
            $kefu_row = Store_CustomServiceModel::getInstance()->find(['store_id' => $data['store_info']['store_id']]);
            $data['kefu'] = array_values(User_InfoModel::fixUserAvatar($kefu_row));
            // 默认就是店铺的客服
            $kefuinfo = [] ;
            $kefuinfo["user_id"] =$data['user_info']["user_id"]  ;
            $kefuinfo["user_avatar"] = $data['user_info']["user_avatar"] ;
            $kefuinfo["user_account"] =$data['user_info']["user_account"]  ;
            $data['kefu'][] = $kefuinfo ;

            // 商品SEO设置
            if ($this->typ == 'e')
            {
                $item_name = $item_row['product_name']. implode(' ', $item_row['item_name']);
                $product_category = implode(' ', array_column($data['cat'], 'category_name'));
                $keywords = ''; //商品关键词， 商品添加出维护
                $description = ''; //商品添加出维护
    
                $this->setTitle(str_replace(array('{site_name}', '{category_name}', '{name}'), array(Base_ConfigModel::getConfig('site_name'), $product_category, $item_name), Base_ConfigModel::getConfig('product_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('product_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('product_description')));
            }
            
            $status = 200;
            $msg = __('');
        }
        else
        {
            $status = 250;
            $msg = __('商品不存在！');
        }
    
        //浏览记录
        if ($user_id)
        {
            $user_base     = Zero_Perm::getUserRow();
            $user_level_id = $user_base['user_level_id']?$user_base['user_level_id']:1;

            if(!in_array($user_level_id,$item_row['access_user_level_id'])){
                throw new Exception(__('您无权限查看该商品！'));
                return   false ;
            }

            $browse_rows = User_ProductBrowseModel::addBrowser($item_id, $user_id);
    
            $product_item_rows = array();
            
            //ajax动态获取
            if ($browse_rows)
            {
                $item_id_row = array_column($browse_rows, 'item_id');
                $random_keys = array_rand($item_id_row, min(4, count($item_id_row)));
                
                if ($random_keys)
                {
                    $item_id_rand_row = array();
                    
                    foreach ($random_keys as $random_key)
                    {
                        $item_id_rand_row[] = $item_id_row[$random_key];
                    }
                    
                    $product_item_rows = Product_BaseModel::getInstance()->getProductItem($item_id_rand_row);
            
            
                    foreach ($browse_rows as $id=>$browse_row)
                    {
                        $browse_rows[$id] = @$product_item_rows[$browse_row['item_id']];
                    }
                }
            }
    
            $data['browse_rows'] =  $product_item_rows ? $product_item_rows : array();
        }
        else
        {
            $rs_data = array();
            $rs_data['error_code'] = 900;
            $this->render('default', $rs_data, "您无权限查看该商品", 250);
            return  false;
        }



        if($data['item_row']){
            //todo 京东
            if($data['item_row']['is_jd'] == StateCode::JD_ORDER_YES){

                $Product_JingDong = Product_JingDongModel::getInstance()->getOne($data['item_row']['sku_ids']);


                $data['item_row']['product_detail'] = $Product_JingDong['introduction'];

                // 调用京东接口获取更新一下京东商品的价格
                $jdpram = array();
                $jdpram["item_unit_price"] = $data['item_row']['item_unit_price'] ;// 当前产品设置的价格
                $product_jd_detail= Product_JingDongModel::getInstance() -> getJdPriceInfos($data['item_row']['sku_ids'],$data['item_row']["product_id"], $jdpram) ;
                $data['item_row']['item_market_price'] = $product_jd_detail["jdPrice"];
                if($data['item_row']['item_unit_price'] >= $product_jd_detail["price"] && $product_jd_detail["price"] >0)
                {

                }else{

                    if($data['item_row']['product_state_id'] != StateCode::PRODUCT_STATE_OFF_THE_SHELF){
                        // 通知卖家京东商品价格变动，下架提醒 系统消息
                        $seller_id = $store_user_id ;
                        $message_content = "下架提醒：京东商品【".$data['item_row']["product_name"]."】价格变动，SKUID:".$data['item_row']['sku_ids'];
                        User_MessageModel::getInstance()->noticeMsg($seller_id,0, $message_content);
                        // 通知管理员 京东商品价格变动，下架提醒 系统消息
                        $admin_id = 10001 ;
                        $message_content = "下架提醒：京东商品【".$data['item_row']["product_name"]."】价格变动，SKUID:".$data['item_row']['sku_ids'];
                        User_MessageModel::getInstance()->noticeMsg($admin_id,0, $message_content);
                    }
                    // 如果销售价格小于京东协议价格 就下架
                    // 下架
                    $data['item_row']['item_enable']  = StateCode::PRODUCT_STATE_OFF_THE_SHELF ;
                    $data['item_row']['product_state_id']  = StateCode::PRODUCT_STATE_OFF_THE_SHELF ;



                }
            }
        }


        $this->render('default', $data, $msg, $status);
        
    }
    
    
     /**
     * 通過item_id或者product_id获取商品详情
     *
     * @access public
     */
    public function verify()
    {


        Zero_Perm::checkUserPerm(true);
        $user_id = Zero_Perm::getUserId();

        $item_id    = i('item_id', i('id'));
        $product_id = i('product_id', i('id'));
        // $gb_id      = i('gb_id', 0); 团购活动修正的地方根据这样读取了
        $activity_id= i('activity_id',0);//活动ID
        
        if (!$item_id && $product_id)
        {
            // 根据$product_id读取产品
            $product_item_id_row = $this->productBaseModel->getProductItemIdByProductId($product_id);
            $item_id = @$product_item_id_row[0];
        }
        else
        {

        }

        // 根据item_id读取一个产品的信息，活动信息一并读取出来
        $item_row = $this->productBaseModel->getProductItemOne($item_id);

        // $mp_id = i('mp_id');
        // if($mp_id){
        //     //微店铺进来的 改价格
        //     $Store_MicroProductModel = new Store_MicroProductModel();
        //     $mp_row = $Store_MicroProductModel->getOne($mp_id);
        //     $item_row['item_sale_price'] = $item_row['item_sale_price']+$mp_row['add_price'];
        // }
        
       
        // 虚拟产品信息读取
        if ($item_row['is_virtual']) {
            $item_row = array_merge($item_row, Product_ValidPeriodModel::getInstance()->getOne($item_row['product_id']));
        }
        else
        {
            //判断是否启用门店
            if (true)
            {
                $item_row['is_chain'] = 1;
            }
        }

        $data = array();
        if ($item_row)
        {

            $data['item_row'] = (array)@$item_row;
           //查出用户已购买的数量
           $order_base = Order_BaseModel::getInstance()->find(array('order_state_id:>'=>2010,'order_state_id:<'=>2070,'buyer_user_id'=>$user_id));

           if(!empty($order_base)){
            $order_id_row = array_column($order_base,'order_id');   
           }else{
            $order_id_row = [-1];
           }
           $order_item = Order_ItemModel::getInstance()->find(array('order_id:IN'=>$order_id_row,'item_id'=>$item_id,'buyer_id'=>$user_id,'activity_type_id'=>0)); //已购买数量去除掉参加活动的订单
           $had_buy_num = 0;
           if(!empty($order_item)){
            foreach ($order_item as $key => $value) {
                $had_buy_num += $value['order_item_quantity'];
            }
           }

           $data['already_buy_num'] = $had_buy_num;


            if ($comment_flag = i('comment_flag'))
            {
                $last_comment_row = Product_CommentModel::getInstance()->findOne(array('product_id' => $item_row['product_id']), array('comment_id' => 'DESC'));
                $data['item_row']['last_comment_row'] = User_InfoModel::fixUserAvatar($last_comment_row, 1);
            }

            // 获取店铺消费者服务关联
            if ($data['item_row']['store_id'])
            {
                $store_contract = Store_ContractModel::getInstance()->find(array("store_id"=>$data['item_row']['store_id'], "contract_state"=>9, "contract_use_state"=>1));
                foreach($store_contract as $k=>$v){
                    $store_contract[$k] = $v['contract_type_id'];
                }
                $store_contract = array_values($store_contract);

                $data['item_row']['contractlist'] = Base_ContractTypeModel::getInstance()->get($store_contract);
            }

            // 判断是否有配送地区
            $district_id = Base_DistrictModel::getDefaultDistrictId();
            
            // 状态正常、可配送区域、商品数量
            $data['product_freight_info'] = $this->productBaseModel->getProductFreightInfo($item_row, $district_id);

            // 声明评论信息空数组
            $data['goods_evaluate_info'] = array();
            $data['goods_eval_list'] = array();
            $data['goods_commend_list'] = array();
            
            //店铺信息
            
            //是否启用多店铺
            $multishop_enable = Base_ConfigModel::getConfig('multishop_enable', false);
            
            // 店铺数据
            if ($multishop_enable || true)
            {
                $store_id = $item_row['store_id'];
                $store_rows = Store_BaseModel::getInstance()->getStore($store_id);
                // 验证店铺是否开启
                $store_is_open = $store_rows[$store_id]["store_is_open"];
                if($store_is_open !=1){
                        if(s("typ") == "json"){
                           $data = array();
                           $msg = "店铺已经关闭或不存在";
                           $status = 250 ;

                           $this->render('default', $data, $msg, $status);
                           return true ;
                        }else{
                          throw new Zero_Exception_Db(__('店铺已经关闭或不存在!'));                       
                        }                   
                }
                $analytics_rows = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);

                $product_analytics = Product_AnalyticsModel::getInstance()->getAnalyticsByItemId($item_id);

                $data['product_analytics'] = $product_analytics;
                $data['store_info'] = (array)@$store_rows[$store_id] + (array)@$analytics_rows[$store_id];
                if( $data['store_info']['store_description'] ){
                    $data['store_info']['store_description'] = htmlspecialchars_decode( $data['store_info']['store_description'] );
                }
                
                $data['store_info']['im_chat'] = true;
                
                $data['multishop_enable'] = $multishop_enable;

                $data['store_is_favorite'] = User_FavoritesStoreModel::getInstance()->findOne(array('user_id'=>$user_id, 'store_id'=>$store_id));

            }

           
             $comments=Product_CommentModel::getInstance()->find(array('item_id'=>$item_id));
             $data['item_row']['product_evaluation_num']=count($comments);
            
            $data['is_had_bought'] = 0;

            //收藏标记
            $data['is_favorite'] = 0;
            if ($user_id)
            {
                $wish_row = User_FavoritesItemModel::getInstance()->findOne(array('user_id'=>$user_id,'item_id'=>$item_id));
                
                if ($wish_row)
                {
                    $data['favorites_item_id'] = $wish_row['favorites_item_id'];
                    $data['is_favorite'] = 1;
                }
            }
    
           
            $data['cat'] = array();
    
            if ($category_id = $item_row['category_id'])
            {
                //读取上级分类信息
                $data['cat'] = Base_ProductCategoryModel::getInstance()->getParentCategory($category_id);
                $current_cat_row = end($data['cat']);
    
                $data['item_row']['category_name'] = $current_cat_row['category_name'];
            }

            
            //用户信息
    
            $store_user_id = $data['store_info']['user_id'];
            $data['user_info'] = User_InfoModel::getInstance()->getUserOne($store_user_id);

            //客服
            $kefu_row = Store_CustomServiceModel::getInstance()->find(['store_id' => $data['store_info']['store_id']]);
            $data['kefu'] = array_values(User_InfoModel::fixUserAvatar($kefu_row));
            // 默认就是店铺的客服
            $kefuinfo = [] ;
            $kefuinfo["user_id"] =$data['user_info']["user_id"]  ;
            $kefuinfo["user_avatar"] = $data['user_info']["user_avatar"] ;
            $kefuinfo["user_account"] =$data['user_info']["user_account"]  ;
            $data['kefu'][] = $kefuinfo ;

            // 商品SEO设置
            if ($this->typ == 'e')
            {
                $item_name = $item_row['product_name']. implode(' ', $item_row['item_name']);
                $product_category = implode(' ', array_column($data['cat'], 'category_name'));
                $keywords = ''; //商品关键词， 商品添加出维护
                $description = ''; //商品添加出维护
    
                $this->setTitle(str_replace(array('{site_name}', '{category_name}', '{name}'), array(Base_ConfigModel::getConfig('site_name'), $product_category, $item_name), Base_ConfigModel::getConfig('product_title')));
                $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('product_keywords')));
                $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('product_description')));
            }
            
            $status = 200;
            $msg = __('');
        }
        else
        {
            $status = 250;
            $msg = __('商品不存在！');
        }
    
        //浏览记录
        if ($user_id)
        {
            $browse_rows = User_ProductBrowseModel::addBrowser($item_id, $user_id);
    
            $product_item_rows = array();
            
            //ajax动态获取
            if ($browse_rows)
            {
                $item_id_row = array_column($browse_rows, 'item_id');
                $random_keys = array_rand($item_id_row, min(4, count($item_id_row)));
                
                if ($random_keys)
                {
                    $item_id_rand_row = array();
                    
                    foreach ($random_keys as $random_key)
                    {
                        $item_id_rand_row[] = $item_id_row[$random_key];
                    }
                    
                    $product_item_rows = Product_BaseModel::getInstance()->getProductItem($item_id_rand_row);
            
            
                    foreach ($browse_rows as $id=>$browse_row)
                    {
                        $browse_rows[$id] = @$product_item_rows[$browse_row['item_id']];
                    }
                }
            }
    
            $data['browse_rows'] =  $product_item_rows ? $product_item_rows : array();
        }



        if($data['item_row']){
//            sku_ids
            //todo 京东
            if($data['item_row']['is_jd'] == StateCode::JD_ORDER_YES){

                $Product_JingDong = Product_JingDongModel::getInstance()->getOne($data['item_row']['sku_ids']);


                $data['item_row']['product_detail'] = $Product_JingDong['introduction'];

                // 调用京东接口获取更新一下京东商品的价格
                $jdpram = array();
                $jdpram["item_unit_price"] = $data['item_row']['item_unit_price'] ;// 当前产品设置的价格
                $product_jd_detail= Product_JingDongModel::getInstance() -> getJdPriceInfos($data['item_row']['sku_ids'],$data['item_row']["product_id"], $jdpram) ;
                $data['item_row']['item_market_price'] = $product_jd_detail["jdPrice"];
                if($data['item_row']['item_unit_price'] >= $product_jd_detail["price"] && $product_jd_detail["price"] >0)
                {

                }else{

                    if($data['item_row']['product_state_id'] != StateCode::PRODUCT_STATE_OFF_THE_SHELF){
                        // 通知卖家京东商品价格变动，下架提醒 系统消息
                        $seller_id = $store_user_id ;
                        $message_content = "下架提醒：京东商品【".$data['item_row']["product_name"]."】价格变动，SKUID:".$data['item_row']['sku_ids'];
                        User_MessageModel::getInstance()->noticeMsg($seller_id,0, $message_content);
                        // 通知管理员 京东商品价格变动，下架提醒 系统消息
                        $admin_id = 10001 ;
                        $message_content = "下架提醒：京东商品【".$data['item_row']["product_name"]."】价格变动，SKUID:".$data['item_row']['sku_ids'];
                        User_MessageModel::getInstance()->noticeMsg($admin_id,0, $message_content);
                    }
                    // 如果销售价格小于京东协议价格 就下架
                    // 下架
                    $data['item_row']['item_enable']  = StateCode::PRODUCT_STATE_OFF_THE_SHELF ;
                    $data['item_row']['product_state_id']  = StateCode::PRODUCT_STATE_OFF_THE_SHELF ;



                }
//                print_r($data['item_row']);die;
//                $Product_JingDongModel    = Product_JingDongModel::getInstance();
//                //todo 京东商品库存查询
//                $JdStoreSku = array();
//                $JdStoreSku[0]['skuId']       = $data['item_row']['sku_ids'];
//                $JdStoreSku[0]['cart_quantity']         = $data['item_row']["cart_quantity"];
//
//                $Product_JingDongModel->getProductStock($JdStoreSku, $JDProvinceid, $JDCityid, $JDCountyid, $JDTownid);


            }



        }
        /*if(  Base_ConfigModel::getConfig('Plugin_Statistics') ){
            Zero_Plugin_Manager::getInstance()->init(array('Plugin_Statistics' => array('name' => 'Plugin_Statistics')));
            $item_id = i(item_id);
            //商品浏览
            if( Zero_Perm::getUserId() ){
                $user_row = Zero_Perm::getUserRow();
                do_action('goods_views', $item_id,$user_row['user_account'],'Statistics');
            } else {
                do_action('goods_views', $item_id, 'Statistics');
            }
        }*/
//        if($data['item_row']['activity_type_id']=="1122")
//        {
//            $order_item = Order_ItemModel::getInstance()->find(array('order_id:IN'=>$order_id_row,'item_id'=>$item_id,'buyer_id'=>$user_id,'activity_type_id'=>"1122")); //已购买数量去除掉参加活动的订单
//            $had_buy_num = 0;
//            if(!empty($order_item)){
//                foreach ($order_item as $key => $value) {
//                    $had_buy_num += $value['order_item_quantity'];
//                }
//            }
//
//            $data['already_buy_num'] = $had_buy_num;
//            $data['product_buy_limit']=$data['item_row']['activity_rule']['activity_item_min_quantity'];
//        }
//      echo "<pre>"; print_r( $data);die;

        $this->render('default', $data, $msg, $status);
        
    }
    
    /**
     * 读取
     *
     * @access public
     */
    public function quick()
    {
        $this->name = '';

        Zero_Perm::checkUserPerm(true);
        $user_id = Zero_Perm::getUserId();
    
        $item_id = i('item_id', i('id'));
        $product_id = i('product_id', i('id'));
    
        if (!$item_id && $product_id)
        {
            $product_item_id_row = $this->productBaseModel->getProductItemIdByProductId($product_id);
            $item_id = @$product_item_id_row[0];
        }
        else
        {
        
        }
    
        $item_row = $this->productBaseModel->getProductItemOne($item_id);
    
        $data = array();
        if ($item_row)
        {
            $data['item_row'] = (array)@$item_row;

            //判断是否有配送地区
            $district_id = Base_DistrictModel::getDefaultDistrictId();
            
            //状态正常、可配送区域、商品数量
            $data['product_freight_info'] = $this->productBaseModel->getProductFreightInfo($item_row, $district_id);
            
    
            $data['goods_evaluate_info'] = array();
            $data['goods_eval_list'] = array();
            $data['goods_commend_list'] = array();
    
            //店铺信息
    
            //是否启用多店铺
            $multishop_enable = Base_ConfigModel::getConfig('multishop_enable', false);
    
            //店铺数据
            if ($multishop_enable || true)
            {
                $store_id = $item_row['store_id'];
        
                $store_rows = Store_BaseModel::getInstance()->getStore($store_id);
                $analytics_rows = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);
        
                $product_analytics = Product_AnalyticsModel::getInstance()->getAnalyticsByItemId($item_id);
        
                $data['product_analytics'] = $product_analytics;
                $data['store_info'] = (array)@$store_rows[$store_id] + (array)@$analytics_rows[$store_id];
                $data['store_info']['im_chat'] = true;
    
    
                $data['multishop_enable'] = $multishop_enable;
            }
        
        
            $data['is_had_bought'] = 0;
        
            //收藏标记
            $data['is_favorite'] = 0;
            if ($user_id)
            {
                $wish_row = User_FavoritesItemModel::getInstance()->findOne(array('user_id'=>$user_id,'item_id'=>$item_id));
            
                if ($wish_row)
                {
                    $data['favorites_item_id'] = $wish_row['favorites_item_id'];
                    $data['is_favorite'] = 1;
                }
            }
    
    
            $data['cat'] = array();
    
            if ($category_id = $item_row['category_id'])
            {
                //读取上级分类信息
                $data['cat'] = Base_ProductCategoryModel::getInstance()->getParentCategory($category_id);
    
                $current_cat_row = end($data['cat']);
                
                $data['item_row']['category_name'] = $current_cat_row['category_name'];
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
    
        //浏览记录
        if ($user_id)
        {
            User_ProductBrowseModel::addBrowser($item_id, Zero_Perm::getUserId());
        }
    }
    
    /**
     * 读取
     *
     * @access public
     */
    public function info()
    {
        $user_id = Zero_Perm::getUserId();
    
        $item_id = i('item_id', i('id'));
    
    
        $item_row = Product_ItemModel::getInstance()->getOne($item_id);
        $row = Product_DetailModel::getInstance()->getOne($item_row['product_id']);
    
        $_REQUEST['_pjax'] = 1;
        $this->render('default', $row);
    }
    
    
    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $product_id_str = s('product_id');
        $product_id_row = explode(',', $product_id_str);
        
        //权限判断
        
        
        $flag = $this->productBaseModel->remove($product_id_row);
        
        if ($flag !== false)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        $data['product_id'] = $product_id_row;
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        $data['product_id']           = s('product_id'); // 产品id
        $data['product_name']         = s('product_name'); // 产品名称
        $data['product_tips']         = s('product_tips'); // 商品广告词-商品卖点
        $data['store_id']             = i('store_id'); // 店铺id
        $data['store_name']           = s('store_name'); // 店铺名称
        $data['product_market_price'] = f('product_market_price'); // 市场价
        $data['product_unit_price']   = f('product_unit_price'); // 商品单价
        $data['product_cost_price']   = f('product_cost_price'); // 成本价
        $data['product_number']       = s('product_number'); // 商品编号-货号
        $data['product_barcode']      = s('product_barcode'); // 商品条形码
        $data['product_image']        = s('product_image'); // 商品主图
        $data['product_sale_time']    = s('product_sale_time'); // 预设上架时间-发布时间
        $data['product_is_lock']      = i('product_is_lock'); // 是否锁定 - 参加团购的商品不予许修改
        
        
        $product_id = $data['product_id'];
        $data_rs    = $data;
        unset($data['product_id']);
        
        //权限判断
        
        $flag = $this->productBaseModel->edit($product_id, $data);
        
        if ($flag !== false)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        $this->render('default', $data_rs, $msg, $status);
    }
    
    
    /**
     *
     *
     * @access public
     */
    public function manufacturer()
    {
        $data = array();
        
        $this->render('default', $data);
    }
    
    /**
     *
     *
     * @access public
     */
    public function compare()
    {
        $data = array();
        
        $this->render('default', $data);
    }
    
    /**
     *
     *
     * @access public
     */
    public function search()
    {
        $data = array();
        
        $this->render('default', $data);
    }

    public function treeview()
    {
        $column_row = array();

        $sort = array('category_order'=>'ASC');

        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

         $items = $Base_ProductCategoryModel -> getProductCategoryTree();
        if($items){
            // 从缓存中读取数信息
            $data['items'] = $items ;
            $this->render('default', $data);
            return true ;
        }
        $rows = $Base_ProductCategoryModel->find($column_row, $sort, 1, 999999);
        foreach ($rows as $k=>$row)
        {
            $rows[$k]['name'] = $row['category_name'];
            unset($rows[$k]['category_name']);
            unset($rows[$k]['category_commission_rate']);
            unset($rows[$k]['category_image']);
            unset($rows[$k]['category_is_hot']);
            unset($rows[$k]['category_is_jd']);
            unset($rows[$k]['category_is_leaf']);
            unset($rows[$k]['category_level']);
            unset($rows[$k]['category_name']);
            unset($rows[$k]['category_order']);
            unset($rows[$k]['category_show_type']);
            unset($rows[$k]['category_virtual_enable']);
        }

         $rows           = Zero_Utils_Array::arr2tree(array_values($rows), 0, 'nodes', 'category_');
         $items = $Base_ProductCategoryModel -> getProductCategoryTree($rows);
         $data['items'] =  $items;
         $this->render('default', $data);
    }
    
    /**
     *
     *
     * @access public
     */
    public function category()
    {
        $data = array();
    
        $category_id = i('category_id', 0);
        $recursive = i('recursive', 0);
        
        // 前端显示出启用的
        $_POST["isshow"] = 1;
        
        /* @var $Base_ProductCategoryModel Base_ProductCategoryModel */
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        
        if ($recursive)
        {
            $data['items'] = $Base_ProductCategoryModel->getCategoryTree($category_id);

            foreach($data['items'] as $k=>$v){
                if($v["isshow"] == "2"){
                    // 禁用关闭掉
                    unset($data['items'][$k]);
                }
            }
            $data['items'] = array_values($data['items']);
    
    
            //如果为递归（一级分类下显示），没有分类数据，则显示该分类下的商品。
            if (!$data['items'])
            {
    
                //$show_type = Base_ConfigModel::getProductShowType();
                $item_rows = Product_BaseModel::getInstance()->getSearchProduct(null, 'SPU');
                
                //
                //$data['product']['show_type'] = $show_type;
                $data['product_items']     = $item_rows;
            }
        }
        else
        {
           
            
            $params=array();
            $params["acttype"] = "fontlist";
            $data['items'] = $Base_ProductCategoryModel->getCategoryByParentId($category_id, $recursive,0,true,$params);
            foreach($data['items'] as $k=>$v){
                if($v["isshow"] == "2"){
                    // 禁用关闭掉
                    unset($data['items'][$k]);
                }
            }
            $data['items'] = array_values($data['items']);


        }
        $Page_ModuleModel = new Page_ModuleModel();
        $page_data = $Page_ModuleModel->find(array('page_id'=>1002, 'pm_enable'=>1), array('pm_order'=>'ASC'));

        $data['floor'] = $Page_ModuleModel->fixPcPageModuleData($page_data);

        $pm_rows = array();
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
        $this->render('default', $data);
    }


    /**
     *
     *
     * @access public
     */
    public function brand()
    {
        $data = array();

        /* @var $Base_ProductCategoryModel Base_ProductCategoryModel */
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        $data['items'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);

        
        $category_ids = array_column_unique($data['items'], 'category_id');

        $brand_rows = Base_ProductBrandModel::getInstance()->find(array('category_id' => $category_ids, 'brand_enable' => 1));

        //读取分类


        $tmp_rows = array();

        foreach ($brand_rows as $brand_row) {
            $tmp_rows[$brand_row['category_id']][] = $brand_row;
        }

        foreach ($data['items'] as $k => $item) {
            @$data['items'][$k]['items'] = (array)$tmp_rows[$item['category_id']];
        }

        if ($this->typ == 'e')
        {
            $title = '';
            $keywords = ''; //商品关键词， 商品添加出维护
            $description = ''; //商品添加出维护

            $this->setTitle(str_replace(array('{site_name}', '{name}'), array(Base_ConfigModel::getConfig('site_name'), $title), Base_ConfigModel::getConfig('brand_title')));
            $this->setKeywords(str_replace(array('{site_meta_keyword}', '{keyword}'), array(Base_ConfigModel::getConfig('site_meta_keyword'), $keywords), Base_ConfigModel::getConfig('brand_keywords')));
            $this->setDescription(str_replace(array('{site_meta_description}', '{description}'), array(Base_ConfigModel::getConfig('site_meta_description'), $description), Base_ConfigModel::getConfig('brand_description')));
        }
        
   // $data['items']['brand']=$brand_rows ;
        

        $this->render('default', $data);
    }
    
    /**
     *
     *
     * @access public
     */
    public function test()
    {
         $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();


        $cond_row = array();

        $data = Product_BaseModel::getInstance()->getLists($cond_row, $sort, $page, $rows);

        //$data = $this->productIndexModel->listKey($cond_row, $sort, $page, $rows);
     

        if ($data['items'])
        {
            $data['items'] = array_values($this->productBaseModel->getProduct(array_column_unique($data['items'], 'product_id')));
            //$data['items'] = array_values($this->productBaseModel->getProduct($data['items']));
        }
        $this->render('default', $data);
        
    }
    
    /**
     * 商品评价
     *
     * @access public
     */
    public function comment()
    {
        $item_id         = i('item_id', 0);
        
        if ($item_id)
        {
            $item_row = Product_ItemModel::getInstance()->getOne($item_id);
            $product_id = $item_row['product_id'];
        }
        else
        {
            $product_id         = i('product_id', 0);
        }
        
        $comment_id         = i('comment_id', 0);

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数
        $only_has_pic = i('only_has_pic', 0);//是否只加载包含图片的评论
        
        $sort = grid_sort();
        $sort['comment_id'] = 'DESC';
        $user_id = Zero_Perm::getUserId();

        $data = array();

    
        
        if ($product_id || $comment_id) {

            $Product_CommentModel = Product_CommentModel::getInstance();
            if ($comment_id) {
                $data['items'][0] = $Product_CommentModel->getOne($comment_id);
            } else {
                $column_row = array();
                $column_row['product_id'] = $product_id;

                if ($only_has_pic == 1){
                    $column_row['comment_image:!='] = "";
                }

                // 根据打分情况获取评论总数
                $column_row['comment_scores:>'] = 3;
                $comment_num['good'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores:>']);

                $column_row['comment_scores'] = 3;
                $comment_num['satisfied'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores']);


                $column_row['comment_scores:<'] = 3;
                $comment_num['bad'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_scores:<']);

                $column_row['comment_image:!='] = '';
                $comment_num['img'] = $Product_CommentModel->getNum($column_row);
                unset($column_row['comment_image:!=']);


                $comment_type = i('comment_type');
                
                if (1 == $comment_type)
                {
                    $column_row['comment_scores:>'] = 3;
                }
                elseif (2 == $comment_type)
                {
                    $column_row['comment_scores'] = 3;
                }
                elseif (3 == $comment_type)
                {
                    $column_row['comment_scores:<'] = 3;
                }
                elseif (4 == $comment_type)
                {
                    $column_row['comment_image:!='] = "";
                }
                elseif (5 == $comment_type)
                {
                    //有评论
                }
                $column_row['comment_enable']=1;
             
                $data = $Product_CommentModel->getLists($column_row, $sort, $page, $rows);

                $data['comment_num'] = $comment_num;
            }


            //读取头像， 未来可去除
            $User_InfoModel = User_InfoModel::getInstance();
            $data['items'] = $User_InfoModel::fixUserAvatar($data['items']);
    
            $comment_ids = array_column_unique($data['items'], 'comment_id');
    
            
            $Product_CommentHelpfulModel = Product_CommentHelpfulModel::getInstance();
            $Product_CommentReplyModel = Product_CommentReplyModel::getInstance();
            
            $comment_reply_rows = array_values($Product_CommentReplyModel->find(array('comment_id:in' =>$comment_ids, 'comment_reply_enable' => 1)));
            
            $User_InfoModel::fixUserAvatar($comment_reply_rows);
            
            $comment_helpful_rows = $Product_CommentHelpfulModel->find(array('comment_id:in' =>$comment_ids,'user_id' => $user_id));

            foreach ($data['items'] as $id => $item) {
                $data['items'][$id]['comment_reply'] = array();
                $product_item_row = Product_ItemModel::getInstance()->getOne($item['item_id']);
                $data['items'][$id]['product_item_row'] = $product_item_row['item_name'];
                foreach ($comment_reply_rows as $key => $comment_reply_row) {
                    if ($comment_reply_row['comment_id'] == $item['comment_id']) {
                        $data['items'][$id]['comment_reply'][] = $comment_reply_row;
                        unset($comment_reply_rows[$key]);
                    }
                }
        
                $data['items'][$id]['helpful'] = isset($comment_helpful_rows[$item['comment_id']]) ? 1 : 0;
                // 评论数量
                $data['items'][$id]['comment_reply_num'] = count($data['items'][$id]['comment_reply']);



            }
            
    
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('缺少产品ID或商品ID');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 商品问答
     *
     * @access public
     */
    public function faq()
    {
        $product_id         = i('product_id', 0);
        $ask_question         = s('ask_question', '');
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 1000); //每页记录条数
        

        $sort = grid_sort();
        $user_id = Zero_Perm::getUserId();
        
        $data = array();
        
        
        
        if ($product_id) {
            
            $Product_AskBaseModel = Product_AskBaseModel::getInstance();
    
    
            $column_row = array();
            $column_row['product_id'] = $product_id;
//            $column_row['ask_status'] = 1;
            $column_row['ask_enable'] = 1;
            
            if ($ask_question)
            {
                $column_row['ask_question:LIKE'] = '%' . $ask_question . '%';
            }

         
            $data = $Product_AskBaseModel->getLists($column_row, $sort, $page, $rows);
    
            $ask_ids = array_column_unique($data['items'], 'ask_id');
            
            $Product_AskHelpfulModel = Product_AskHelpfulModel::getInstance();

            $comment_helpful_rows = $Product_AskHelpfulModel->find(array('ask_id:in' =>$ask_ids,'user_id' => $user_id));
            
            foreach ($data['items'] as $id => $item) {
                $data['items'][$id]['helpful'] = isset($comment_helpful_rows[$item['ask_id']]) ? 1 : 0;
            }
            
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('缺少产品ID或商品ID');
            $status = 250;
        }
        
        $this->render('default', $data, $msg, $status);
    }
    
    
    /**
     * 评论回复
     *
     * @access public
     */
    public function addCommentReply(){
        $comment_id = i('comment_id');
        $comment_reply_content = s('text');
        $data = array();
        if ($comment_id && !empty($comment_reply_content)){
            $Product_CommentReplyModel = Product_CommentReplyModel::getInstance();
            if ($Product_CommentReplyModel->addCommentReply($comment_id, $comment_reply_content)){
                $msg = __('操作成功');
                $status = 200;
            } else {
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
     * 评论点赞
     *
     * @access public
     */
    public function commentHelpful(){
        $comment_id = i('comment_id');
        $user_id = Zero_Perm::getUserId();
        $data = array();

        if ($comment_id) {

            $Product_CommentHelpfulModel = Product_CommentHelpfulModel::getInstance();

            $comment_helpful_row = $Product_CommentHelpfulModel->findOne(array('comment_id' => $comment_id, 'user_id' => $user_id));



            $Product_CommentHelpfulModel->sql->startTransactionDb();
            //是否已经点赞
            if (!empty($comment_helpful_row)) {
                $return = $Product_CommentHelpfulModel->removeCommentHelpful($comment_id, $user_id);
            } else {
                $return = $Product_CommentHelpfulModel->addCommentHelpful($comment_id, $user_id);
            }

            //点赞或取消赞成功与否
            if ($return && $Product_CommentHelpfulModel->sql->commitDb())
            {
                //查询点赞总数
                $Product_CommentModel = Product_CommentModel::getInstance();
                $comment_row = $Product_CommentModel->getOne($comment_id);
                $data['comment_helpful'] = $comment_row['comment_helpful'];
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $Product_CommentHelpfulModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }



            //数据是否修改成功
       } else {
            $msg = __('缺少参数comment_id！');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 配送区域信息及运费
     *
     * @access public
     */
    public function shippingDistrict()
    {
        $item_id = i('item_id');
   
        if ($district_id = i('district_id'))
        {
        
        }
        else
        {
            $district_ids = s('district_ids');
            $district_id_row = explode('/', $district_ids);
            //用户所在区域
            $district_id = @$district_id_row[1];
    
        }
    
        //记录选择的配送地址信息
        if ($district_id)
        {
            Zero_Cookie::getInstance()->setCookie('td_id', $district_id);
        }
        else
        {
            //$district_id = Base_DistrictModel::getDefaultDistrictId();
        }
    
        //
        $item_row = $this->productBaseModel->getProductItemOne($item_id);
        
        //状态正常、可配送区域、商品数量
        $data['product_freight_info'] = $this->productBaseModel->getProductFreightInfo($item_row, $district_id);
        
        $this->render('test', $data);
    }
    
    public function getSpec()
    {
        $product_id = i('product_id');
        
        
        $this->render('test', $data);
    }

    public function getDistributionBag(){
        $user_id = Zero_Perm::getUserId();
        $User_InfoModel = new User_InfoModel();
        $user_info = $User_InfoModel->getOne($user_id);
        $Distribution_BagModel = new Distribution_BagModel();
        $Product_BaseModel = new Product_BaseModel();
        $data = $Distribution_BagModel->find();
        if($user_info['user_distribution_level']==1){
            unset($data[1]);
        }
        if($user_info['user_distribution_level']==2){
            unset($data[1]);
            unset($data[2]);
        }
        if($user_info['user_distribution_level']==3){
            unset($data[1]);
            unset($data[2]);
            unset($data[3]);
        }
        $data = array_merge($data);
        $Product_ItemModel = Product_ItemModel::getInstance();
        foreach ($data as $key => $value) {
            $product_id_row = explode(',', $value['product_id']);
            $product_base = [] ;
            $bag_price = 0 ;
            $item_id = 0 ;
            foreach ($product_id_row as $k => $product_id) {
                if($product_id >0){
                }else{
                    continue ;
                }
                $product =  $Product_BaseModel->findOne(array('product_id'=>$product_id));
                if($product){
                }else{
                    continue ;
                }
                $item = $product ;
                $item["item_id"] = $Product_BaseModel->getProductItemIdByProductId($product_id);
                // 查询一个商品
                $where = [] ;
                $where["product_id"] = $product_id ;
                $itemlist = $Product_ItemModel ->find($where);
                $item_unit_price = 0 ;
                foreach ($itemlist as $itemk =>$itemval){
                    $item["product_unit_price"] = $itemval["item_unit_price"];
                    $item_id   = $itemval["item_id"];
                    $item_unit_price= $itemval['item_unit_price'];
                    $item["skuid"] = $itemval["item_id"];
                }
                $bag_price += $item_unit_price ;
                $product_base[] =$item ;
            }
            $data[$key]["product_base"] = $product_base;
            $data[$key]["bag_price"] = $bag_price;
            $data[$key]["item_id"] = $item_id;
        }
        
        $this->render('default', $data);
    }


}

?>