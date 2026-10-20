<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ProductCtl extends SupplierCtl {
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
    
        $this->productBaseModel = Product_BaseModel::getInstance();
    }
    
    
    /**
     * 列表数据, 不论用户是否登录，收藏等等数据不做处理。
     *
     * @access public
     */
    public function lists()
    {
        Zero_Perm::checkLogin(true);
        $store_id = Zero_Perm::getStoreId();
        $data = array();
        $column_row = array();
        
        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }
    
        if ($shop_id = i('store_id'))
        {
        }

        if ($brand_id = i('brand_id', 0))
        {
        }
       
        //进入商品分类页面
        if (true || $column_row)
        {   
            $product_type = StateCode::PRODUCT_TYPE_SUPPLIER;
            
            $show_type = Base_ConfigModel::getProductShowType();
            
            $data = $this->productBaseModel->getSearchProduct($shop_id, $show_type,$product_type );

           
            $data['show_type'] = $show_type;
        
            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $shop_id);
    
            $data['cat'] = array();
            $data['cat_child'] = array();
    
    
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
            
        }
        else
        {
            $this->setMet('category');
        }
        
        $store_ids = array_unique(array_column($data['items'], 'store_id'));

        $storeDistributorModel      = Distribution_StoreDistributorModel::getInstance();
        $storeDistributorLevelModel = Distribution_StoreDistributorLevelModel::getInstance();

        //所有供货商，用于对商品操作的判断
        $distributor_list = $storeDistributorModel->find(array(
            'store_id'       => $store_ids,
            'distributor_id' => $store_id,
            'distributor_enable'=> 1 //是否审核通过: 0-待审核;  1-通过;-1未通过
        ));
        $distributor_rows = array();
        foreach ($distributor_list as $key => $val ) {
            $distributor_rows[$val['store_id']] = $val;
        }
        //分销商等级
        $distributor_level_ids  = array_column($distributor_rows, 'distributor_level_id');
        $distributor_level_rows = $storeDistributorLevelModel->get( $distributor_level_ids );
        //已分销商品
        $product_ids            = array_column($data['items'], 'product_id');
        $distribution_products  = $this->productBaseModel->find( array(
            "store_id" => $store_id,
            "product_parent_id" => $product_ids,
            "product_is_distribution" => 1
        ));
        $distribution_products_ids = array_column($distribution_products,'product_parent_id');
        foreach ($data['items'] as $key => $val ) {
            if( @$distributor_rows[$val['store_id']] ){
                $distributor_level_id = $distributor_rows[$val['store_id']]['distributor_level_id'];
                $data['items'][$key]['store_is_distributor'] = true;
            } else {
                $data['items'][$key]['store_is_distributor'] = false;
            }
            if( in_array($val['product_id'], $distribution_products_ids) ){
                $data['items'][$key]['product_is_distributed'] = true;
            } else {
                $data['items'][$key]['product_is_distributed'] = false;
            }
            //重新计算价格
            if( @$distributor_level_id ){
                $distributor_level_row = $distributor_level_rows[$distributor_level_id];
                $distributor_leve_discount_rate = $distributor_level_row['distributor_level_discount_rate'];
                if( $distributor_leve_discount_rate ){
                    $data['items'][$key]['product_unit_price'] = $val['product_unit_price']*$distributor_leve_discount_rate/100;
                }
            }
            //计算利润率
            $product_retail_min_rate = sprintf('%.2f',(intval($val['product_min_retail_price']) / $val['product_unit_price'] - 1)*100);
            $product_retail_max_rate = sprintf('%.2f',(intval($val['product_max_retail_price']) / $val['product_unit_price'] - 1)*100);
            $data['items'][$key]['product_retail_min_rate'] = $product_retail_min_rate;
            $data['items'][$key]['product_retail_max_rate'] = $product_retail_max_rate;
        }
        //增加热卖商品
        $show_type = Base_ConfigModel::getProductShowType();
        $column_row = array();
        $column_row['category_id'] = $category_id;
        $column_row['product_type'] = StateCode::PRODUCT_TYPE_SUPPLIER;
        $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        $column_row['product_state_id'] ="1001";
        //城市分站
        if(Base_ConfigModel::ifSubsite() ){
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId();

            if( $subsite_id ){
                $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                $column_row['store_id'] = $store_ids;
            }
        }
        $data['hot_goods'] = $this->productBaseModel->listProduct($column_row, $sort=array(), $page=1, $rows=5, $show_type);
        //print_r($data['hot_goods']);
        $this->render('supplier', $data);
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
        
        if( !Zero_Perm::getStoreId() ){
            throw new Zero_Exception_Db(__('无访问权限!'));
//            location_to(url('Pruduct','detail','','item_id='.$item_id));
        }
           
        // 根据item_id读取一个产品的信息，活动信息一并读取出来
        $item_row = $this->productBaseModel->getProductItemOne($item_id);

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


            //comment_flag: 1  //如果有，则读取一条评论
            if ($comment_flag = i('comment_flag'))
            {
                $last_comment_row = Product_CommentModel::getInstance()->findOne(array('product_id' => $item_row['product_id']), array('comment_id' => 'DESC'));
                $data['item_row']['last_comment_row'] = User_InfoModel::fixUserAvatar($last_comment_row, 1);
            }

            // 获取店铺消费者服务关联
            if ($data['item_row']['store_id'])
            {
                $store_contract = Store_ContractModel::getInstance()->find(array("store_id"=>$data['item_row']['store_id'], "contract_state"=>9));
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
            
            //分销
            $storeDistributorModel      = Distribution_StoreDistributorModel::getInstance();
            $storeDistributorLevelModel = Distribution_StoreDistributorLevelModel::getInstance();
            $distributor = $storeDistributorModel->findOne(array(
                                                            'store_id' => $data['store_info']['store_id'],
                                                            'distributor_id' => Zero_Perm::getStoreId(),
                                                            'distributor_enable' => 1
                                                        ));
        
            $data['item_row']['store_is_distributor'] = !empty( $distributor ) ? true : false;
           

            $distribution_product  = $this->productBaseModel->findOne( array(
                                                                    "store_id" => Zero_Perm::getStoreId(),
                                                                    "product_parent_id" => $data['item_row']['product_id'],
                                                                    "product_is_distribution" => 1
                                                           ));

            //var_dump( $distribution_product );die();
            $data['item_row']['product_is_distributed'] = isset( $distribution_product ) && !empty( $distribution_product ) ? true : false;
            if( $data['item_row']['store_is_distributor'] ){
                if( $distributor['distributor_level_id'] ){
                    $distributor_level_row = $storeDistributorLevelModel->getOne( $distributor['distributor_level_id'] );
                    $distributor_leve_discount_rate = $distributor_level_row['distributor_level_discount_rate'];
                    if( $distributor_leve_discount_rate ){
                        $item_row['product_unit_price'] *= $distributor_leve_discount_rate/100;
                    }
                }
            }
            $data['item_row']['product_unit_price'] = $item_row['product_unit_price'];

            //计算利润率
            $product_retail_min_rate = sprintf('%.2f',(intval($item_row['product_min_retail_price']) / $item_row['product_unit_price'] - 1)*100);
            $product_retail_max_rate = sprintf('%.2f',(intval($item_row['product_max_retail_price']) / $item_row['product_unit_price'] - 1)*100);
            $data['item_row']['product_retail_min_rate'] = $product_retail_min_rate;
            $data['item_row']['product_retail_max_rate'] = $product_retail_max_rate;
            
            //用户信息
            $store_user_id = $data['store_info']['user_id'];
            $data['user_info'] = User_InfoModel::getInstance()->getUserOne($store_user_id);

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
        
        $this->render('supplier', $data, $msg, $status);
        
    }

  

    /**
     * 供货商商品一键上架
     *      synchronize
     * @access public
     */
   public function addDistributionProduct(){
        Zero_Perm::checkLogin(true);

        $product_id = i('product_id');
        $store_id   = Zero_Perm::getStoreId();

        if( !$store_id ){
            throw new Zero_Exception_Db(__('您还未申请开通店铺!'));
        }
        $store_base = Store_BaseModel::getInstance()->getOne( $store_id );
         //获取店铺信息
       
        if( $store_base['store_type'] == StateCode::STORE_TYPE_SUPPLIER ){
            throw new Zero_Exception_Db(__('供应商不能分销商品!'));
        }

        //查看商品信息
        $product_row = Product_BaseModel::getInstance()->getProductAllData( $product_id );

        $item_rows    = Product_ItemModel::getInstance()->find(array('product_id'=>$product_id,'item_enable'=>StateCode::PRODUCT_STATE_NORMAL));

        if( !$product_row || !$item_rows ){
            throw new Zero_Exception_Db(__('商品信息有误!'));
        }

        $product_store_base = $product_row['store_base'];
        if( $product_store_base['store_id'] == $store_id ){
            throw new Zero_Exception_Db(__('不能批发自己的商品!'));
        }

        $Store_DistributorModel = Distribution_StoreDistributorModel::getInstance();
        $store_distributor      = $Store_DistributorModel->findOne(array(
                                                        'store_id' => $product_store_base['store_id'],
                                                        'distributor_id' => $store_id,
                                                        'distributor_enable' => 1,
                                                    ));
        if( !$store_distributor ){
            throw new Zero_Exception_Db(__('分销商申请未通过!'));
        }


        $distribution_product = $this->productBaseModel->findOne(array('store_id'=>$store_id,'product_parent_id' => $product_id,'product_is_distribution'=>1));
       
        if( $distribution_product ){
            throw new Zero_Exception_Db(__('已分销该商品!'));
        }

        $rs_row = array();
        $this->productBaseModel->sql->startTransactionDb();

        $product_row['base']['product_is_distribution'] = 1; 
        $flag   = $this->productBaseModel->synProduct( $product_row,$item_rows,$store_id);

        check_rs($flag, $rs_row);
       
        if (is_ok($rs_row) && $this->productBaseModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->productBaseModel->sql->rollBackDb();
    
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('supplier', array(), $msg, $status);
    }

    public function checkSpec(){
        $product_id   = i('product_id');
        $spec_item_id_row = s('spec');
        sort($spec_item_id_row);
        $sku_uniqid = implode('-', $spec_item_id_row);
        $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
        $product_item_seq_id = md5($product_item_seq_val);
        $product_item_seq_row = Product_ItemSeqModel::getInstance()->getOne($product_item_seq_id);
        if( $product_item_seq_row ){
            $data['item_id'] = $product_item_seq_row['item_id'];
            $status = 200;
            $msg    = __('success');
        } else {
            $status = 250;
            $msg    = __('failure');
            $data   = array();
        }
        $this->render('supplier', $data,$msg,$status );
    }
}

?>