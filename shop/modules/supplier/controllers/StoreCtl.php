<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class StoreCtl extends SupplierCtl
{
    public $storeBaseModel = null;
    public $productBaseModel = null;
    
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
        
        $this->storeBaseModel   = new Store_BaseModel();
        $this->productBaseModel = new Product_BaseModel();
    }
   
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->setMet('get');
        $this->render('supplier');
    }
    
    /**
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();
        $column_row = array();

        $store_id = i('store_id');
        $store_category_id = i('store_category_id');
        if($store_id)
        {
            $column_row['store_id'] = $store_id;
        }

        if($store_category_id)
        {
            $column_row['store_category_id'] = $store_category_id;
        }
        
        $column_row['store_is_open'] = 1;
        $column_row['store_type']     = StateCode::PRODUCT_TYPE_SUPPLIER;
        if($keyword = s('keyword'))
        {
            $column_row['store_name:LIKE'] = '%' . $keyword . '%';
        }
        //获取分站信息
        if (Base_ConfigModel::ifSubsite()) {
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId();
            if($subsite_id > 0)
            {
                $district_id = $Subsite_BaseModel->getCitysAllId( $subsite_id );
                if( $district_id ){
                    $column_row['district_id'] = $district_id;
                }
            }
        }
        
        $data = $this->storeBaseModel->getLists($column_row, $sort, $page, $rows);

        //PC端列出商品
        if (true || 'e' == $this->typ)
        {
            foreach ($data['items'] as $k=>$item)
            {
                $where = array();
                $where["store_id"] = $item['store_id'] ; 
                $where["product_type"] = StateCode::PRODUCT_TYPE_SUPPLIER ; 
                $where["product_verify_id"] = StateCode::PRODUCT_VERIFY_PASSED ; 
                $where['product_state_id'] ="1001";
                $product_list = Product_BaseModel::getInstance()->listProduct($where, array(), 1, 4);
                $data['items'][$k]['products'] = $product_list['items'];
            }
        }
        
        $this->render('supplier', $data);
    }

    public function supplierGoods()
    {
        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();

        $store_id = $s_id =  Zero_Perm::getStoreId();

        if($key = s("key"))
        {
            $type = i("type",1);
            if($type == 1)
            {
                $product_list = Product_BaseModel::getInstance()->lists(array('product_name:LIKE'=>'%'.$key.'%','store_id'=>$store_id,'product_parent_id:>'=>0,'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED), array("product_id"=>"DESC"), 1,5000);
            }
            else
            {
                $product_list = Product_BaseModel::getInstance()->lists(array('store_name:LIKE'=>'%'.$key.'%','store_id'=>$store_id,'product_parent_id:>'=>0,'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED), array("product_id"=>"DESC"), 1,5000);
            }

        }
        else
        {
            $product_list = Product_BaseModel::getInstance()->lists(array('store_id'=>$store_id,'product_parent_id:>'=>0,'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED), array("product_id"=>"DESC"), 1,5000);
        }

        $product_parent_id = [];
        $product_id_list = [];
        foreach ($product_list['items'] as $v)
        {
            $product_parent_id[] = $v['product_parent_id'];
            $product_id_list[] = $v['product_id'];
        }

        $product_list2 = Product_BaseModel::getInstance()->lists(array('product_id:IN'=>$product_parent_id), array("product_id"=>"DESC"), 1,5000,'store_id');
        $store_id = [];
        foreach ($product_list2['items'] as $v)
        {
            $store_id[] = $v['store_id'];
        }

        $store = Store_BaseModel::getInstance()->find(["store_id:IN"=>$store_id]);
        $data = [];
        foreach (array_values($store) as $k=>$v)
        {
            $data[$k]["store"]=$v;
            $product_list = Product_BaseModel::getInstance()->lists(array('store_id'=>$v['store_id'],'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED), array("product_id"=>"DESC"), 1,200);
            $product_id = [];
            foreach ($product_list['items'] as $v)
            {
                $product_id[] = $v['product_id'];
            }
            $product_list = Product_BaseModel::getInstance()->lists(array('store_id'=>$s_id,'product_parent_id:IN'=>$product_id,'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED), array("product_id"=>"DESC"), 1,200);
            foreach ($product_list['items'] as $i => $v)
            {
                $product = Product_IndexModel::getInstance()->findOne(['product_id'=>$v['product_id']]);
                //计算利润率
                $product_retail_min_rate = sprintf('%.2f',(intval($v['product_min_retail_price']) / $v['product_unit_price'] - 1)*100);
                $product_retail_max_rate = sprintf('%.2f',(intval($v['product_max_retail_price']) / $v['product_unit_price'] - 1)*100);
                $product_list['items'][$i]['rate'] = $product_retail_min_rate."% ~ ".$product_retail_max_rate."%";
                $product_list['items'][$i]['sale_num'] = $product['product_sale_num'];
                if($key != "" && !in_array($v['product_id'],$product_id_list))
                {
                    unset($product_list['items'][$i]);
                }
            }
            $data[$k]["product"]=$product_list['items'];
        }
        $this->render('index', $data);
    }
    
    
    /**
     * 读取
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();
        
        $data = array();
        
        $column_row = array();
        
        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }
        
        if ($store_id = i('store_id'))
        {
            $store_rows = Store_BaseModel::getInstance()->getStore($store_id);
            
            if (!$store_rows[$store_id]['store_is_open'])
            {
                throw new Exception(__('店铺尚未营业！'));
            }
        }
        else
        {
            throw new Exception(__('店铺不存在'));
        }
        
        //进入商品分类页面
        if (true || $column_row)
        {
            $show_type = Base_ConfigModel::getProductShowType();
            $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);
            $data['show_type'] = $show_type;
            
            
            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);
            
            $data['cat'] = array();
            $data['cat_child'] = array();
            
            
            if ($category_id)
            {
                //读取上级分类信息
                $data['cat'] = $Base_ProductCategoryModel->getParentCategory($category_id);
            }
            
            //读取下一级分类信息
            $data['cat_child'] = $Base_ProductCategoryModel->getCategoryByParentId($category_id, false);
        }
        else
        {
            $this->setMet('category');
        }
        
        
        $data['base'] = $store_rows[$store_id];
        $data['info'] = Store_InfoModel::getInstance()->getOne($store_id);
        
        
        $this->render('supplier', $data);
    }
    
    /**
     * 读取
     *
     * @access public
     */
    public function info()
    {
        $user_id      = Zero_Perm::getUserId();
        
        $store_id     = i('store_id');
        
        $rows['base'] = $this->storeBaseModel->getOne($store_id);
        
        $rows['info'] = Store_InfoModel::getInstance()->getOne($store_id);
        
        $analytics = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);
        $rows['analytics'] = $analytics[$store_id];
        
        if ($user_id)
        {
            //判断是否收藏
            if (User_FavoritesStoreModel::getInstance()->findKey(array('user_id'=>$user_id, 'store_id'=>$store_id)))
            {
                $rows['analytics']['store_collect'] = 1;
            }
            else
            {
                
                $rows['analytics']['store_collect'] = 0;
            }
        }
        else
        {
            
            $rows['analytics']['store_collect'] = 0;
        }
        
        //修正统计数据
        $rows['analytics']['store_product_new_num'] = Product_BaseModel::getInstance()->getProductNum(StateCode::PRODUCT_STATE_NORMAL, $store_id, 30);
        $rows['analytics']['store_product_num'] = Product_BaseModel::getInstance()->getProductNum(StateCode::PRODUCT_STATE_NORMAL, $store_id);
        
        
        $action = s('action');
        
        //公司信息
        if($action === 'intro')
        {
            $rows['company'] = Store_CompanyModel::getInstance()->findOne(array('store_id' => $store_id));
            
            $store_category_row = Base_StoreCategoryModel::getInstance()->getOne($rows['base']['store_category_id']);
            
            $rows['store_category_name'] = $store_category_row['store_category_name'];
            
        }
        else
        {
            //店主推荐
            $data = Product_BaseModel::getInstance()->listProduct(array('store_id'=>$store_id, 'product_tags'=>StateCode::PRODUCT_TAG_REC));
            $rows['rec_items'] = $data['items'];
        }
        
        //店铺分类
        if (s('store_category'))
        {
            $store_product_cat_id = i('store_product_cat_id', 0);
            $recursive = i('recursive', 1);
            
            $column_row = array();
            $column_row['store_id'] = $store_id;
            
            $product_category_rows = Store_ProductCategoryModel::getInstance()->getCategoryByParentId($store_id, $store_product_cat_id, $recursive);
            
            $rows['category'] = Zero_Utils_Array::arr2tree($product_category_rows, $store_product_cat_id, 'sub');
            
        }
        
        $this->render('supplier', $rows);
    }
       
    
   
    /**
     * 列表数据, 不论用户是否登录，收藏等等数据不做处理。
     *
     * @access public
     */
    public function product()
    {
        $this->productBaseModel = Product_BaseModel::getInstance();
        
        
        if ($store_id = i('store_id'))
        {
        }
        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }
        
        $show_type = Base_ConfigModel::getProductShowType();
        $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);
        $data['show_type'] = $show_type;
        
        
        if ($data['items'])
        {
            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);
            
            $data['cat'] = array();
            $data['cat_child'] = array();
            
            
            if ($category_id)
            {
                //读取上级分类信息
                $data['cat'] = $Base_ProductCategoryModel->getParentCategory($category_id);
            }
            
            //读取下一级分类信息
            $data['cat_child'] = $Base_ProductCategoryModel->getCategoryByParentId($category_id, false);
            
        }
        
        $this->render('supplier', $data);
    }
    
    
    /**
     * 销量最高
     *
     * @access public
     */
    public function productPopular()
    {
        if ($store_id = i('store_id'))
        {
        }
        
        $this->name = '';
        
        /* @var $Product_BaseModel Product_BaseModel*/
        $this->productBaseModel = Product_BaseModel::getInstance();
        
        $show_type = Base_ConfigModel::getProductShowType();
        $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);
        $data['show_type'] = $show_type;
        
        $this->render('supplier', $data);
    }

    /**
     * 申请分销商
     */
    public function applyDistritor(){
        Zero_Perm::checkLogin(true);

        $store_id = i('store_id');
        $data     = array();

        $distributor_id   = Zero_Perm::getStoreId();

        if( !$distributor_id ){
            throw new Zero_Exception_Db(__('您还未申请开通店铺!'));
        }
        if( $distributor_id == $store_id ){
            throw new Zero_Exception_Db(__('不能申请自己的分销商!'));
        }

        //获取店铺信息
        $distritor_info = current($this->storeBaseModel->get( $distributor_id ));
        if( $distritor_info['store_type'] == StateCode::STORE_TYPE_SUPPLIER ){
            throw new Zero_Exception_Db(__('供应商不能申请分销商!'));
        }

        $Store_DistributorModel = Distribution_StoreDistributorModel::getInstance();
        $store_distritor = $Store_DistributorModel->findOne(array('store_id'=>$store_id,'distributor_id'=>$distributor_id));
        
        if( $store_distritor && $store_distritor['distributor_enable'] == 0 ){
            throw new Zero_Exception_Db(__('等待供应商审核'));
        }

        if( $store_distritor && $store_distritor['distributor_enable'] == 1 ){
            throw new Zero_Exception_Db(__('您已申请分销商!'));
        }

        $add_row['store_id']       = $store_id;
        $add_row['distributor_id'] = $distributor_id;
        $add_row['store_distributor_time'] = get_datetime();
        $flag = $Store_DistributorModel->add( $add_row );

        if( $flag ){
            $status = 200;
            $msg    = __('success');
        } else {
            $status = 250;
            $msg    = __('filure');
        }
        
        $this->render('supplier', $data, $msg, $status);
    }
}
