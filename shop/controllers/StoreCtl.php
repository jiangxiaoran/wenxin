<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class StoreCtl extends StoreController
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

        $this->storeBaseModel = new Store_BaseModel();
        $this->productBaseModel = new Product_BaseModel();
    }
    /**
     * 首页
     *
     * @access public
     */
    public function getConfig()
    {

    }

    /**
     * menu
     *
     * @access public
     */
    public function menu()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = i('store_id');

        $data['menu'] = decode_json('{"type":1,"list":[{"id":1,"name":"我的拼团","isShow":true,"color":"#DB384C","icon":"icon-gouwu","FeatureKey":"FightGrp"},{"id":2,"name":"分销佣金","isShow":true,"color":"#44afa4","icon":"icon-xiaojinku","FeatureKey":"MemCashAcct"},{"id":3,"name":"我的预约","isShow":true,"color":"#44afa4","icon":"icon-shijian","FeatureKey":""},{"id":4,"name":"我的砍价","isShow":true,"color":"#ffc333","icon":"icon-kanjia","FeatureKey":"CutPrice"},{"id":5,"name":"优惠券","isShow":true,"color":"#56ABE4","icon":"icon-youhuiquan","FeatureKey":"Coupon"},{"id":6,"name":"会员俱乐部","isShow":true,"color":"#ffc333","icon":"icon-zuanshi","FeatureKey":"MemGrade"},{"id":7,"name":"商品收藏","isShow":true,"color":"#56ABE4","icon":"icon-liwu","FeatureKey":"FavProd"},{"id":8,"name":"收货地址","isShow":true,"color":"#1BC2A6","icon":"icon-shouhuodizhi","FeatureKey":""},{"id":9,"name":"关于商家","isShow":false,"color":"#DB384C","icon":"icon-store","FeatureKey":"AbtVendor"},{"id":10,"name":"用户反馈","isShow":true,"color":"#DB384C","icon":"icon-yonghufankui","FeatureKey":""}]}');

        $this->render('store', $data);
    }


    /**
     * 店铺数据
     * @access public
     */
    public function self(){
        $storeId = Zero_Perm::getStoreId();
        if($storeId){
            $data = $this->storeBaseModel->getOne($storeId);
        }else{
            $userId = Zero_Perm::getUserId();
            $data = $this->storeBaseModel->findOne(['user_id' => $userId]);
        }
        if(!$data){
            $data = [];
        }
        $this->render('store', $data);
    }

    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->setMet('get');
        $this->render('store');
    }

    /**
     * 列表数据
     *
     * @access public
     */
    public function lists()
    {
        //file_put_contents("77.txt",time()."ad");
        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();
        $sort['store_order'] = 'ASC'; 
        $store_id = i('store_id');
        $store_category_id = i('store_category_id');

        // 查询店铺分类
        $baseLists = Base_StoreCategoryModel::getInstance()->find([],['store_category_order'=>"ASC"]);
        if($baseLists){
            $cateLists[] = ['store_category_id'=>0,'store_category_name'=>'全部'];
            $cateLists = array_merge( $cateLists,$baseLists);
        }else{
            $cateLists = [] ;
        }
        $sortorder = s("sord") ;
        $sidx = s("sidx") ;

        if($sortorder == "sales"){
            $sidx = strtoupper($sidx);
            if($sidx == "DESC"){
            }else{
                $sidx = "ASC" ;
            }
            $sort = [] ;
            $sort["sales_goods_nums"] = $sidx ;
        }
        if($sortorder == "collect"){
            $sidx = strtoupper($sidx);
            if($sidx == "DESC"){
            }else{
                $sidx = "ASC" ;
            }
            $sort = [] ;
            $sort["collect_store_nums"] = $sidx ;
        }



        $column_row = array();
        if($store_category_id)
        {
            $column_row['store_category_id'] = $store_category_id;
        }

        $column_row['store_is_open'] = 1;
        $column_row['store_type']    = array (StateCode::STORE_TYPE_GENERAL,0);
        //处理附近的店铺


        //$column_row['store_latitude'] = 1;
        //$column_row['store_longitude'] = 1;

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



        if($store_id)
        {
            $column_row['store_id'] = $store_id;
        }

        $coordinate = r('coordinate');

        if ($coordinate)
        {
            if($keyword = s('keyword'))
            {
                $column_row['store_name:LIKE'] = '%' . $keyword . '%';
            }

            $lng = $coordinate['lng'];
            $lat = $coordinate['lat'];

            $data = $this->storeBaseModel->getNearShop($lat, $lng, $column_row,20000000,$page);

            //是否启用多店铺
            $multishop_enable = Base_ConfigModel::getConfig('multishop_enable', false);
            if ($multishop_enable)
            {
            }

            $store_info_rows = Store_InfoModel::getInstance()->get(array_column_unique($data['items'],'store_id'));
            $base_store_cats_rows = Base_StoreCategoryModel::getInstance()->get(array_column_unique($data['items'],'store_category_id'));

            $analytics_rows = Store_AnalyticsModel::getInstance()->get(array_column_unique($data['items'], 'store_id'));

            foreach ($data['items'] as $k=>$item)
            {
                if(isset($analytics_rows[$item['store_id']])){
                    $staticinfo = $analytics_rows[$item['store_id']] ;
                    $item['store_sales_num'] =$staticinfo['store_sales_num'];
                    $item['store_product_num'] = $staticinfo['store_product_num'];
                    $item['store_favorite_num'] = $staticinfo['store_favorite_num'];
                    $item['store_sales_virtual_num'] = $staticinfo['store_sales_virtual_num'];



                    $item['store_desccredit'] = $staticinfo['store_desccredit'];
                    $item['store_servicecredit'] = $staticinfo['store_servicecredit'];
                    $item['store_deliverycredit'] = $staticinfo['store_deliverycredit'];


                    if($staticinfo['store_evaluation_num'] >0){
                        $item['store_evaluation_rate'] = $staticinfo['store_servicecredit'] / $staticinfo['store_evaluation_num'];
                        $item['scores_arr'] = range(1, $data['items'][$k]['store_evaluation_rate']);

                        $store_desccredit = $staticinfo['store_desccredit']/$staticinfo['store_evaluation_num'] ;
                        $store_desccredit = sprintf('%.2f', $store_desccredit);
                        $item['store_desccredit'] = $store_desccredit ;

                        $store_servicecredit = $staticinfo['store_servicecredit']/$staticinfo['store_evaluation_num'] ;
                        $store_servicecredit = sprintf('%.2f', $store_servicecredit);
                        $item['store_servicecredit'] = $store_servicecredit ;

                        $store_deliverycredit = $staticinfo['store_deliverycredit']/$staticinfo['store_evaluation_num'] ;
                        $store_deliverycredit = sprintf('%.2f', $store_deliverycredit);
                        $item['store_deliverycredit'] = $store_deliverycredit ;


                    }else{
                        $item['store_evaluation_rate'] = '5.0';
                        $item['scores_arr'] = array(1,1,1,1,1);
                    }
                    $item['store_evaluation_rate'] = sprintf('%.2f', $data['items'][$k]['store_evaluation_rate']);
                    $item['store_evaluation_rate'] = $data['items'][$k]['store_evaluation_rate']*100 ."%" ;
                }else{
                    $item['store_sales_num'] = 0 ;
                    $item['store_product_num'] = 0 ;
                    $item['store_favorite_num'] = 0 ;

                    $item['store_desccredit'] = 0 ;
                    $item['store_servicecredit'] = 0 ;
                    $item['store_deliverycredit'] = 0 ;

                    $item['store_evaluation_rate'] = '5.0';
                    $item['scores_arr'] = array(1,1,1,1,1);
                    $item['store_evaluation_rate'] = sprintf('%.2f', $data['items'][$k]['store_evaluation_rate']);
                    $item['store_evaluation_rate'] = $data['items'][$k]['store_evaluation_rate']*100 ."%" ;
                }


                $data['items'][$k] = array_merge($item + (array)$store_info_rows[@$item['store_id']]);
                $data['items'][$k]['store_category_name'] = @$base_store_cats_rows[@$item['store_category_id']]['store_category_name'];
                $data['items'][$k]['store_is_favorite'] = User_FavoritesStoreModel::getInstance()->findOne(array('user_id'=>$user_id, 'store_id'=>@$item['store_id']));
                //$data['items'][$k]['goods'] = Product_BaseModel::getInstance()->lists(array('store_id'=>@$item['store_id']),array("product_id"=>"DESC"),1,3);

                $virsaloepn = $data['items'][$k]["virsaloepn"];
                if($virsaloepn == 1){
                    $data['items'][$k]['store_sales_num'] =  $item['store_sales_num'] +  $item['store_sales_virtual_num'] ;
                }
            }
        }
        else
        {
            if($keyword = s('keyword'))
            {
                $column_row['store_name:LIKE'] = '%' . $keyword . '%';
            }
            $data = $this->storeBaseModel->getLists($column_row, $sort, $page, $rows);
        }

        foreach ($data['items'] as $k=>$item)
        {
            $data['items'][$k]['goods'] = Product_BaseModel::getInstance()->lists(array('store_id'=>@$item['store_id'],'product_verify_id'=>3001,'product_state_id'=>1001),array("product_id"=>"DESC"),1,3);
        }



        //PC端列出商品
        if ('e' == $this->typ)
        {
            foreach ($data['items'] as $k=>$item)
            {

                $virsaloepn = $item["virsaloepn"];

                $product_list = Product_BaseModel::getInstance()->listProduct(array('store_id'=>$item['store_id'],'product_verify_id'=>StateCode::PRODUCT_VERIFY_PASSED,'product_state_id'=>'1001'), array(), 1, 4);

                if($virsaloepn == 1){
                    // 开启虚拟
                    foreach ( $product_list['items'] as $k=>$v){
                        $product_list['items'][$k]["product_sale_num"] = $v["product_sale_num"] + $v["sales_virtual_nums"] ;
                    }
                }

                 $data['items'][$k]['products'] = $product_list['items'];
                $data['items'][$k]['store_is_favorite'] = User_FavoritesStoreModel::getInstance()->findOne(array('user_id'=>$user_id, 'store_id'=>@$item['store_id']));
            }
        }
        $data["cateLists"] = $cateLists ;

        $this->render('default', $data);
    }



    /**
     * 列表数据
     *
     * @access public
     */
    public function near()
    {
        $page = i('page', 1);
        $rows = i('rows', 10);
        $sort = grid_sort();

        $store_id = i('store_id');
        $store_category_id = i('store_category_id');

        $column_row = array();

        if($store_id)
        {
            $column_row['store_id'] = $store_id;
        }

        if($store_category_id)
        {
            $column_row['store_category_id'] = $store_category_id;
        }

        if($keyword = s('keyword'))
        {
            $column_row['store_name:LIKE'] = '%' . $keyword . '%';
        }


        //读取实体店铺 district_info
        if($district_info = s('district_info'))
        {
            $column_row['store_name:LIKE'] = '%' . $keyword . '%';
        }

        $data = array();

        //near
        if($coordinate = r('coordinate'))
        {
            $lat = $coordinate['lat'];
            $lng = $coordinate['lng'];

            $data = $this->storeBaseModel->getNearShop($lat, $lng);
        }


        $this->render('store', $data);
    }


    /**
     * 读取
     *
     * @access public
     */
    public function credit()
    {
        $data = array();

        if ($store_id = i('store_id'))
        {
            $analytics = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);

            if (!$analytics)
            {
                Store_AnalyticsModel::getInstance()->add(array('store_id'=>$store_id));
                $analytics = Store_AnalyticsModel::getInstance()->getAnalytics($store_id);
            }

            $data['store_credit'] = $analytics[$store_id]['store_credit'];
        }
        else
        {

        }

        $this->render('store', $data);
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

           
//            file_put_contents("111.txt",json_encode($data));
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
          
  
        $this->render('store', $data);
    }


    /**
     * 读取
     *
     * @access public
     */
    public function getStoreInfo(){
        $store_id = Zero_Perm::getStoreId();
        $data     = $this->getOne( $store_id );
        $this->render('store', $data);
    }


    /**
     * 读取
     *
     * @access public
     */
    public function info()
    {
        $user_id = Zero_Perm::getUserId();

        $store_id = i('store_id');

        $rows['base'] = $this->storeBaseModel->getOne($store_id);

        if( $rows['base']['store_description'] ){
            $rows['base']['store_description'] = htmlspecialchars_decode($rows['base']['store_description']);
        }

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
         $storeDistributorModel      = Distribution_StoreDistributorModel::getInstance();
        //供应商
        $distributor_list = $storeDistributorModel->find(array(
                                                    'store_id'       => $store_id,
                                                    'distributor_id' => Zero_Perm::getStoreId(),
                                                    'distributor_enable'=> 1 //是否审核通过: 0-待审核;  1-通过;-1未通过
                                                ));
        $distributor_rows = array();
        foreach ($distributor_list as $key => $val ) {
            $distributor_rows[$val['store_id']] = $val; 
        }
        if( @$distributor_rows[$val['store_id']] ){
            $rows['info']['store_is_distributor'] = true;
        } else {
            $rows['info']['store_is_distributor'] = false;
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

        $this->render('store', $rows);
    }

    /**
     * 店铺概况
     *
     * @access public
     */
    public function profile()
    {
        $user_id = Zero_Perm::getUserId();

        $store_id = i('store_id');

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

        $action = s('action');

        if($action === 'intro')
        {
            $rows['company'] = Store_CompanyModel::getInstance()->findOne(array('store_id' => $store_id));

            $store_category_row = Base_StoreCategoryModel::getInstance()->getOne($rows['base']['store_category_id']);

            $rows['store_category_name'] = $store_category_row['store_category_name'];
            $rows['base']['store_category_name'] = $rows['store_category_name'];

        }
        else
        {
            //店主推荐
            $data = Product_BaseModel::getInstance()->listProduct(array('store_id'=>$store_id, 'product_tags'=>StateCode::PRODUCT_TAG_REC));
            $rows['rec_items'] = $data['items'];
        }

        $this->render('store', $rows);

    }


    /**
     * 店铺首页内容
     *
     * @access public
     */
    public function contents()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = i('store_id');

        $data = array();

        //选择模板

        $store_info_row = Store_InfoModel::getInstance()->getOne($store_id);


        $data  =  $store_info_row;
        $data['contents']  =  array();

        $data['contents']['F1TitleType'] = '';
        $data['contents']['F1ProductContents']  =  array();

        $data['contents']['F2TitleType'] = '';
        $data['contents']['F2ProductContents']  =  array();

        $data['contents']['F3TitleType'] = '';
        $data['contents']['F3ProductContents']  = array();


        //店主推荐
        if ('shop7' == $store_info_row['store_template'])
        {/*
            //diy内容读取
            //contents
            $tpl_id  = 107;
            $store_id = $store_id;

            $app_row = Page_AppModel::getInstance()->findOne(array('store_id'=>$store_id, 'tpl_id'=>$tpl_id));
            $app_id = $app_row['app_id'];

            $page_base_row = Page_BaseModel::getInstance()->findOne(array('store_id'=>$store_id, 'app_id'=>$app_id, 'page_index'=>1));
            $data['contents'] = $page_base_row;*/
        }
        else
        {

            $rec_lists = Product_BaseModel::getInstance()->listProduct(array('store_id'=>$store_id, 'product_tags'=>StateCode::PRODUCT_TAG_REC));

            $data['contents']['F1TitleType'] = __('店主推荐');
            foreach ($rec_lists['items'] as $rec_row)
            {
                $data['contents']['F1ProductContents'][]  =  $rec_row;
            }


            //slider
            $data['contents']['F2TitleType'] = __('');

            if (is_array($store_info_row['store_slide']))
            {
                foreach ($store_info_row['store_slide'] as $store_slide_row)
                {
                    $data['contents']['F2ProductContents'][]  =  $store_slide_row;
                }
            }


            $func = <<<EOD
                [
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon23.png",
                        "link_url": "../scan/scan",
                        "title": "扫码点餐",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon22.png",
                        "link_url": "../bargainlist/bargainlist",
                        "title": "好友砍价",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon16.png",
                        "link_url": "../article-list/article-list",
                        "title": "新闻资讯",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon15.png",
                        "link_url": "../favorable/favorable",
                        "title": "优惠买单",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon17.png",
                        "link_url": "../takeOut/takeOut",
                        "title": "餐饮外卖",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon14.png",
                        "link_url": "../../page/productlist/productlist?kind_id=1202",
                        "title": "服务预约",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon13.png",
                        "link_url": "../fightgroupslist/fightgroupslist",
                        "title": "拼团活动",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon12.png",
                        "link_url": "../fansrank/fansrank",
                        "title": "粉丝榜",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon11.png",
                        "link_url": "../smashgoldeneggs/smashgoldeneggs",
                        "title": "砸金蛋",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon10.png",
                        "link_url": "../luckydraw/luckydraw",
                        "title": "幸运抽奖",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon9.png",
                        "link_url": "../receivecontent/receivecontent",
                        "title": "领券中心",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon8.png",
                        "link_url": "../nearbylist/nearbylist",
                        "title": "附近门店",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon3.png",
                        "link_url": "../activitylist/activitylist",
                        "title": "活动中心",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon7.png",
                        "link_url": "../orderlist/orderlist?type=3\u0026sl=3",
                        "title": "物流查询",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon5.png",
                        "link_url": "../fanslist/fanslist",
                        "title": "我的粉丝",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon4.png",
                        "link_url": "../endorsement/endorsement",
                        "title": "分享赚钱",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon6.png",
                        "link_url": "../goodcollection/goodcollection",
                        "title": "我的收藏",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon2.png",
                        "link_url": "../fightgroupsorderlist/fightgroupsorderlist",
                        "title": "我的拼团",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    },
                    {
                        "item_id": "0",
                        "product_name": null,
                        "product_unit_price": null,
                        "showproduct_unit_price": null,
                        "product_image": "https://shop.xunyoutest.com/xcxfile/appicon/icon1.png",
                        "link_url": "../cashaccount/cashaccount",
                        "title": "我的金库",
                        "ActivityCreatTime": null,
                        "ActivityEndTime": null,
                        "IsActivityCreat": 0,
                        "ActivityEndDayTime": null,
                        "Discount": null
                    }
                ]
EOD;

            $data['contents']['F3ProductContents']  = decode_json($func);
        }

        $this->render('store', $data);
    }



    /**
     * 店铺首页内容
     *
     * @access public
     */
    public function indexDiy()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = i('store_id');

        //

        $info_row  = Store_InfoModel::getInstance()->getOne($store_id);
        $tpl_id = $info_row['store_template'] == 'shop7' ? 107 : $info_row['store_template'];

        $app_row = Page_AppModel::getInstance()->findOne(array('store_id'=>$store_id, 'tpl_id'=>$tpl_id));
        $app_id = $app_row['app_id'];

        $page_base_row = Page_BaseModel::getInstance()->findOne(array('store_id'=>$store_id, 'app_id'=>$app_id, 'page_index'=>1));


        $this->render('store', $page_base_row);
    }


    /**
     * 添加店铺基础信息
     *
     * @access public
     */
    public function add()
    {
        $Base_ConfigModel = new Base_ConfigModel();

        $data['user_id']                = Zero_Perm::getUserId();         ; // 用户id
        $data['store_name']             = s('store_name')                 ; // 店铺名称
        $data['store_grade_id']         = i('store_grade_id', 1001)        ; // 店铺等级
        $data['store_logo']             = s('store_logo',$Base_ConfigModel->getConfigValue('default_store_logo'))                 ; // 店铺logo
        $data['store_domain']           = s('store_domain')               ; // 二级域名
        $data['store_latitude']         = s('store_latitude')             ; // 纬度
        $data['store_longitude']        = s('store_longitude')            ; // 经度
        $data['store_is_selfsupport']   = 0                               ; // 是否自营(BOOL):1-自营;0-非自营
        $data['store_type']              = i('store_type',StateCode::STORE_TYPE_GENERAL)             ; // 店铺类型: 卖家店铺; 供应商店铺
        $data['store_is_open']          = 0                               ; // 店铺状态:0-关闭;  1-运营中, 商品是否可用，需要判断该商品店铺状态
        $data['store_parent_id']         = i('store_parent_id')        ; // 上级店铺id:创建店铺决定，所属分销商-不可更改！ 佣金公平性考虑
        $data['store_category_id']      = i('store_category_id')     ; // 店铺分类id
        $data['store_o2o_flag']         = i('store_o2o_flag')     ; // 店铺分类id
        $product_category_ids           = r('product_category_ids')     ; // 店铺分类id
        //$data['product_category_ids']   = implode(',', $product_category_ids);
         $data['product_category_ids']   = $product_category_ids;

         $data['district_ids']            = s('district_ids')                ;
         $data['district_id']             = end(explode("/",s('district_ids')))                ;

         $data['store_service_type']      = i('store_o2o_flag')     ; // 服务商类型
         $data['store_state_id'] = StateCode::STORE_STATE_WAIT_VERIFY;


        $company_data['company_id']             = i('company_id')                 ; // 公司Id
        $company_data['company_name']           = s('company_name')               ; // 企业全称(length=>2,50)
        $company_data['company_area']           = s('company_area')               ; // 公司所在地
        $company_data['company_address']        = s('company_address')            ; // 地址:请输入公司详细地址
        $company_data['company_zipcode']        = s('company_zipcode')            ; // 邮编:请输入公司邮编
        $company_data['company_phone']          = s('company_phone')              ; // 电话:请输入公司电话
        $company_data['company_website']        = s('company_website')            ; // 公司网址:请输入公司网址
        $company_data['company_description']    = s('company_description')        ; // 公司介绍:请输入公司介绍
        $company_data['contacts_name']          = s('contacts_name')              ; // 联系人
        $company_data['contacts_position']      = s('contacts_position')          ; // 职位
        $company_data['contacts_phone']         = s('contacts_phone')             ; // 联系人电话
        $company_data['contacts_email']         = s('contacts_email')             ; // 联系人email
        $company_data['company_registered_capital'] = i('company_registered_capital') ; // 注册资金(required)
        $company_data['company_employee_count'] = i('company_employee_count')     ; // 员工总数
        $company_data['company_taxnum']         = s('company_taxnum')             ; // 纳税人识别号
        $company_data['company_invoice']        = s('company_invoice')            ; // 发票抬头

        $company_data['bank_account_name']      = s('bank_account_name')            ; // 发票抬头
        $company_data['bank_name']              = s('bank_name')            ; // 发票抬头
        $company_data['bank_account_number']    = s('bank_account_number')            ; // 发票抬头
       

        $business_license_electronic            =  r('business_license_electronic')            ; // 发票抬头
        if ($business_license_electronic) {
            $company_data['business_license_electronic'] = $business_license_electronic;
        }
        //
        $data['store_end_time'] = strtotime("+1 year");

        $user_id  = Zero_Perm::getUserId();
        $user_row = Zero_Perm::getUserRow();
        $store_id = Zero_Perm::getStoreId();


        /* @var $Store_EmployeeModel Store_EmployeeModel*/
        $Store_EmployeeModel = Store_EmployeeModel::getInstance();
        $epl_row = $Store_EmployeeModel->findOne(array('user_id'=>$user_id, 'employee_is_admin'=>1));

        if ($epl_row)
        {
            $store_id = $epl_row['store_id'];
        }
        else
        {
            $store_id = 0;
        }


        //判断店铺是否审核通过。
        if ($store_id)
        {
            $store_base_row = Store_BaseModel::getInstance()->getOne($store_id);
        }

        //权限判断
        if (!$store_id || ($store_id && 3240 != $store_base_row['store_state_id']))
        {
            if (!$user_row['user_is_admin']) {
                $this->storeBaseModel->sql->startTransactionDb();


                $flag_row = array();

                //扣款
                if (!$store_id)
                {
                    $need_user_money        = Base_ConfigModel::getConfig('reg_seller_fee');
                    $waiting_payment_amount = $need_user_money;

                    if ($waiting_payment_amount && false)
                    {
                        $time = time();

                        $user_resource_row = User_ResourceModel::getInstance()->getOne($user_id);
                        $user_money        = $user_resource_row['user_money'];

                        //余额支付
                        if ($user_money >= $waiting_payment_amount && $waiting_payment_amount > 0)
                        {
                            //不创建订单，只记录流水
                            $Consume_TradeModel = Consume_TradeModel::getInstance();

                            //分红订单id
                            $type_code = 'US';
                            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code,
                                date('Ymd')));

                            //
                            //写入流水
                            $consume_record_rows        = array();
                            $seller_consume_record_rows = array();

                            $consume_record_row                  = array();
                            $consume_record_row['order_id']      = $order_id;
                            $consume_record_row['user_id']       = $user_id;
                            $consume_record_row['user_nickname'] = Zero_Perm::$row['user_nickname'];
                            $consume_record_row['record_date']   = date('Y-m-d', $time);

                            $consume_record_row['record_year']  = date('Y', $time);
                            $consume_record_row['record_month'] = date('n', $time);
                            $consume_record_row['record_day']   = date('j', $time);

                            $consume_record_row['record_title'] = sprintf(__('开通商家付款 %s'), $order_id);
                            //$consume_record_row['record_desc']  = $trade_row['trade_title'];
                            $consume_record_row['record_time'] = date('Y-m-d H:i:s', $time);


                            $trade_data           = array();
                            $resource_data        = array();
                            $seller_resource_data = array();

                            $consume_record_row['payment_met_id'] = PaymentModel::PAYMENT_MET_MONEY;

                            $order_points_add = $waiting_payment_amount;
                            //订单支付完成
                            if ($user_money >= $waiting_payment_amount)
                            {
                                $resource_data['user_money'] = -$waiting_payment_amount;

                                //扣除流水
                                $consume_record_row['record_money'] = -$waiting_payment_amount;

                                //订单支付完成
                                $user_money             = $user_money - $waiting_payment_amount;
                                $waiting_payment_amount = 0;

                            }
                            else
                            {
                                throw new Zero_Exception_Db(sprintf(__('余额不足 %s 元，请先充值后再申请开通店铺!'), $waiting_payment_amount));
                            }

                            $consume_record_row['trade_type_id'] = StateCode::TRADE_TYPE_BUY_SELLER;
                            $consume_record_row['user_id']       = $user_id;
                            $consume_record_row['user_nickname'] = @$user_nickname;
                            $consume_record_rows[]               = $consume_record_row;

                            //买家数据
                            if ($consume_record_rows)
                            {
                                $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_rows);
                            }

                            $flag_row[] = User_ResourceModel::getInstance()->edit($user_id, $resource_data, true); //where


                            //赠送积分
                            $order_points_add =  $order_points_add * Base_ConfigModel::getConfig('points_gift_rate', 1);
                            $flag_row[] = User_ResourceModel::points($user_id, $order_points_add, PointsTypeModel::POINTS_TYPE_UP_SELLER, sprintf(__('开通店铺赠送积分 %s'), $order_points_add), $store_id);

                            /*
                            //修改状态
                            if ($user_role_row = Distribution_UserModel::getInstance()->getOne($user_id))
                            {
                                $flag_row[] = Distribution_UserModel::getInstance()->edit($user_id, array('user_is_sp'=>1), null, array('user_is_sp'=>0));
                            }
                            else
                            {
                                $flag_row[] = Distribution_UserModel::getInstance()->add(array('user_id'=>$user_id, 'user_is_sp'=>1));
                            }
                            */


                            /*
                            //获取金宝
                            $chang_bp =  Base_ConfigModel::getConfig('reg_sp_bp');
                            $flag_row[] = User_ResourceModel::bp($user_id, $chang_bp, BpTypeModel::BP_TYPE_AGENT_GIFT);
                            */

                            //上级获得推荐奖励  商家推荐奖


                            //判断用户是否有上级。
                            $dist_user_row = Distribution_PlantformUserModel::getInstance()->getOne($user_id);

                            if ($dist_user_row)
                            {
                                //判断上级是否为服务商
                                $parent_user_role_row = Distribution_UserModel::getInstance()->getOne($dist_user_row['user_parent_id']);

                                if ($parent_user_role_row && $parent_user_role_row['user_is_sp'])
                                {
                                    //$zs_seller_prize =  Base_ConfigModel::getConfig('zs_seller_prize');
                                    $zs_seller_prize = Base_ConfigModel::getConfig('zs_seller_prize') * $need_user_money / 100;

                                    $user_order_row                  = array();
                                    $user_order_row['buyer_user_id'] = $user_id; // 用户编号
                                    $user_order_row['user_id']       = $dist_user_row['user_parent_id']; // 用户编号
                                    $user_order_row['order_id']      = $user_id; // 订单编号

                                    //！！！！！！！！！！！分成比例为平台佣金再按照设定分成。
                                    $user_order_row['uo_buy_commission'] = 0;
                                    //服务商获得佣金
                                    $user_order_row['uo_directseller_commission'] = $zs_seller_prize; // 销售员佣金


                                    $user_order_row['uo_level']  = 51; // 等级:51-推荐商家奖励;52-推荐服务商奖励
                                    $user_order_row['uo_time']   = time(); // 时间
                                    $user_order_row['uo_active'] = 1; // 是否有效(BOOL):0-未生效;1-有效

                                    $flag_row[] = Distribution_UserOrderModel::getInstance()->add($user_order_row);


                                    //推广员获取佣金
                                    $user_commission_row                                     = array();
                                    $user_commission_row['commission_amount']                = $zs_seller_prize;
                                    $user_commission_row['commission_directseller_amount_0'] = $zs_seller_prize;

                                    $flag_row[] = Distribution_UserCommissionModel::getInstance()->editInc($user_order_row['user_id'],
                                        $user_commission_row);
                                }

                            }
                        }
                        else
                        {
                            throw new Zero_Exception_Db(sprintf(__('余额不足 %s 元，请先充值后再申请开通店铺!'), $waiting_payment_amount));
                        }
                    }
                }

                $store_id = $this->storeBaseModel->addStore($data, $company_data );

                if ($store_id!==false && is_ok($flag_row) && $this->storeBaseModel->sql->commitDb()) {

                    $msg = __('操作成功');
                    $status = 200;
                } else {
                    $this->storeBaseModel->sql->rollBackDb();

                    $msg = __('操作失败');
                    $status = 250;
                }
            } else {
                $msg = __('管理员不可申请开通店铺！');
                $status = 250;
            }
        }
        else
        {
            $msg = __('已提交申请，或已开通店铺，请联系平台管理员！');
            $status = 250;
        }



        $data['store_id'] = $store_id;

        $this->render('default', $data, $msg, $status);
    }



    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        $data['store_id']               = i('store_id')                   ; //
//        $data['user_id']                = i('user_id')                    ; // 用户id
//        $data['user_name']              = s('user_name')                  ; // 用户名称
        $data['store_name']             = s('store_name')                 ; // 店铺名称
        $data['store_grade_id']         = i('store_grade_id')             ; // 店铺等级
        $data['store_category_id']      = i('store_category_id')          ; // 店铺等级
//        $data['store_is_selfsupport']   = i('store_is_selfsupport')       ; // 是否自营
//        $data['store_logo']             = s('store_logo')                 ; // 店铺logo
//        $data['store_latitude']         = s('store_latitude')             ; // 纬度
//        $data['store_longitude']        = s('store_longitude')            ; // 经度
        $data['store_is_open']          = i('store_is_open')              ; // 店铺状态-    0:关闭  1:运营中
//        $data['store_info_state']       = i('store_info_state')           ; // 店铺资料信息状态-  10:((20,21))待完善资料   20:等待审核   21:资料审核没有通过     30:(资料审核通过)待付款
//        $data['store_payment_state']    = i('store_payment_state')        ; // 付款状态  0:未付款   1:已付款待审核   2:审核通过
//        $data['store_start_time']       = s('store_start_time')           ; // 本次开始时间
//        $data['store_end_time']         = s('store_end_time')             ; // 有效期截止时间
//        $data['store_time']             = s('store_time')                 ; // 加入时间
//        $data['store_settlement_cycle'] = i('store_settlement_cycle')     ; // 结算周期-天为单位-如果您想设置结算周期为一个月，则可以输入30
//        $data['store_points']           = i('store_points')               ; // 积分
//        $data['store_banner']           = s('store_banner')               ; // 店铺banner
//        $data['store_close_reason']     = s('store_close_reason')         ; // 关闭原因
//        $data['store_comment_num']      = i('store_comment_num')          ; // 评价次数
//        $data['store_praise_rate']      = f('store_praise_rate')          ; // 好评率
//        $data['store_desccredit']       = f('store_desccredit')           ; //
//        $data['store_servicecredit']    = f('store_servicecredit')        ; //
//        $data['store_deliverycredit']   = f('store_deliverycredit')       ; //
//        $data['store_favorite_num']     = i('store_favorite_num')         ; // 收藏数量
//        $data['store_template']         = s('store_template')             ; // 店铺绑定模板
//        $data['store_workingtime']      = s('store_workingtime')          ; // 工作时间
//        $data['store_slide']            = s('store_slide')                ; // 店铺幻灯片
//        $data['store_slide_url']        = s('store_slide_url')            ; // 店铺幻灯片链接
//        $data['store_stamp']            = s('store_stamp')                ; // 店铺印章
//        $data['store_print_desc']       = s('store_print_desc')           ; // 打印订单页面下方说明文字
//        $data['store_sales_num']        = i('store_sales_num')            ; // 店铺销量
//        $data['store_domain']           = s('store_domain')               ; // 二级域名
//        $data['store_region']           = s('store_region')               ; // 地址
//        $data['store_address']          = s('store_address')              ; // 详细地址
//        $data['store_qq']               = s('store_qq')                   ; // qq
//        $data['store_ww']               = s('store_ww')                   ; // 旺旺
//        $data['store_tel']              = s('store_tel')                  ; // 卖家电话
//        $data['store_free_shipping']    = i('store_free_shipping')        ; // 免运费额度
//

        $store_id = $data['store_id'];
        $data_rs = $data;
        unset($data['store_id']);

        //权限判断

        $flag = $this->storeBaseModel->edit($store_id, $data);

        if ($flag !== false)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('store', $data_rs, $msg, $status);
    }

    /**
     * 店铺活动
     *
     * @access public
     */
    public function activity()
    {
        $store_id            = i('store_id');
        $sort                = grid_sort();

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();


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

        $activity_type_id = i('activity_type_id');

        if ($activity_type_id)
        {
            $activity_column_row['activity_type_id'] = $activity_type_id;

            if (!$sort) {
                $sort['activity_id'] = 'DESC'; //为执行排序设置默认排序
            }
        }
        else
        {
            //全部过滤
            $activity_column_row['activity_type_id']   = array(
                StateCode::ACTIVITY_TYPE_BARGAIN,
                StateCode::ACTIVITY_TYPE_GIFT,
                StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT,
                StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE,
                StateCode::ACTIVITY_TYPE_DIY_PACKAGE,
                StateCode::ACTIVITY_TYPE_REDUCTION,
                StateCode::ACTIVITY_TYPE_RED_ENVELOPES,
                //StateCode::ACTIVITY_TYPE_GROUPBOOKING,
                //StateCode::ACTIVITY_TYPE_FLASHSALE,
                //StateCode::ACTIVITY_TYPE_YIYUAN,
            );
        }

        $data = $Store_ActivityBaseModel->getLists($activity_column_row, $sort);
        $data['items'] = $Store_ActivityBaseModel->checkListActivetys($data['items']) ;
        $data['activity_rows'] = $data['items'];

        $data['activity_rows'] = array_values($Store_ActivityBaseModel->fixActivityData($data['activity_rows']));
        for($i=0;$i<count($data['activity_rows']);$i++)
        {
            $user_redenvelopes_row = User_RedenvelopesModel::getInstance()->find(array('activity_id'=>$data['activity_rows'][$i]['activity_id']));
            $activity_row = Store_ActivityBaseModel::getInstance()->get($data['activity_rows'][$i]['activity_id']);
            if (count($user_redenvelopes_row) < $activity_row[$data['activity_rows'][$i]['activity_id']]['activity_rule']['redenvelopes_quantity'])
            {
                $data['activity_rows'][$i]['if_gain']=3;
            }else{
                $data['activity_rows'][$i]['if_gain']=1;
            }
            if($activity_row[$data['activity_rows'][$i]['activity_id']]['activity_starttime']>date("Y-m-d H:i:s"))
            {
                $data['activity_rows'][$i]['if_gain']=2;
            }
       $user_redenvelopesed = User_RedenvelopesModel::getInstance()->find(array('activity_id'=>$data['activity_rows'][$i]['activity_id'],'user_id'=>Zero_Perm::getUserId() ));
            
                if (count($user_redenvelopesed) >= $activity_row[$data['activity_rows'][$i]['activity_id']]['activity_rule']['redenvelopes_pre_quantity'])
                {
                     $data['activity_rows'][$i]['is_can']=flase;
                }else{
                    $data['activity_rows'][$i]['is_can']=true;
                }
        }

        $data['activity_item_rows'] = $Store_ActivityBaseModel->getActivityAllItem($data['activity_rows'] , true);
        $data['banner']= Base_ConfigModel::getInstance()->find(array('config_type'=>"activity"));
       //获取礼包id
        $packages= Store_ActivityPackageModel::getInstance()->find(array('is_start'=>"1",'activity_type'=>"1"));
         $activity_ids=array_column($packages,'activity_id');
         //获取用户id
         $user_id=Zero_Perm::getUserId();
         //判断店铺活动页面是否展示红包
        $users=User_PackageModel::getInstance()->find(array('user_id'=>$user_id));
         //获取用户领取的礼包
        $package_ids=explode('"', $users[$user_id]['package_id']);
         for($i=0;$i<=count($package_ids);$i++)
         {
            if(!is_numeric ($package_ids[$i]))
            {
                 unset($package_ids[$i]);
            }
         }
         //判断用户是否领取过礼包
         if($users)
         {
            //获取用户领取过的礼包id
         foreach ($activity_ids as $key => $value) {
             foreach ($package_ids as $k => $v) {
                 if($value=$v)
                 {
                    $activity_id=$value;
                 }
             }
          }     
        //获取礼包中的红包
        $redenvelopes=Store_PackageRedenvelopesModel::getInstance()->get($activity_id);

         $redenvelopes_ids=array_column($redenvelopes,'redenvelopes_id');

         $redenvelopes_id_row=implode(",", $redenvelopes_ids);
         $redenvelopes_row=explode(",", $redenvelopes_id_row);
      //去除新人礼包中已经发送给用户的红包
          for($i=0;$i<count($redenvelopes_row);$i++)
        {
             if(in_array($data['activity_rows'][$i]['activity_id'],$redenvelopes_row))
             {
             unset($data['activity_rows'][$i]);
            }
         }
            
              
         }   


         //获取分类
        $category = array();

    

        $this->render('store', $data);
    }

    /**
     * 店铺活动
     *
     * @access public
     */
    public function activityInfo()
    {
        $activity_id = i('activity_id');

        /* @var $Store_ActivityBaseModel Store_ActivityBaseModel */
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $activity_row = $Store_ActivityBaseModel->get($activity_id);
        $data['activity_info'] = $Store_ActivityBaseModel->fixActivityData($activity_row);

        $data['activity_item_rows'] = $Store_ActivityBaseModel->getActivityAllItem($data['activity_info'][$activity_id]);

        $this->render('store',$data);
    }

    /**
     * 拼团活动
     *
     * @access public
     */
    public function group()
    {
        $data=array();
        $data['groups']=Base_ConfigModel::getConfig('group_details');
        $this->render('store',$data);
    }

    /**
     * 店铺活动
     *
     * @access public
     */
    public function groupBook()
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
        
        // 查询有效的活动
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        $where["activity_type_id"] = StateCode::ACTIVITY_TYPE_GROUPBOOKING;
        $where["activity_starttime:<="] = date("Y-m-d H:i:s");
        $where["activity_endtime:>="] = date("Y-m-d H:i:s");
        $activityAct = $Store_ActivityBaseModel -> find($where);
        $activity_ids = array_column($activityAct,"activity_id");


        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_GROUPBOOKING;
        $activity_column_row['activity_product_verify'] = 1;
        $activity_column_row['activity_product_state:IN'] = array(0,1);
        $activity_column_row["activity_id:IN"] = $activity_ids;
        
        $data = $Store_ActivityProductModel->getLists($activity_column_row, $sort,$page,$rows);
        $data['items'] = $Store_ActivityProductModel->fixActivityData( $data['items'] );
        foreach ($data['items'] as $key => $item ) {
            $success_num = Activity_GroupbookingHistoryModel::getInstance()->getNum(array('activity_id' => $item['activity_id'],'gb_enable' => 1));
            $data['items'][$key]['success_num'] = $success_num;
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
        
        
        $data['category'] = $Base_ProductCategoryModel->getCategoryByParentId(0, false);
        
          $data["ssss"] = $category_id_row ;
        $this->render('store', $data);
    }

    /**
     * 店铺优惠券
     * @deprecated 新接口在PointCtl的voucher方法
     * @access public
     */
    public function voucher()
    {
        $store_id = i('store_id', 0);
        $page = i('page', 1);
        $rows = i('rows', 12);
        $sort = grid_sort();

        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();


        //根据店铺读取活动
        $activity_column_row                     = array();
        if ($store_id) {
            $activity_column_row['store_id']         = $store_id;
        }
        $activity_column_row['activity_state']   = array(
            StateCode::ACTIVITY_STATE_WAITING,
            StateCode::ACTIVITY_STATE_NORMAL
        );
        $activity_column_row['activity_type_id'] = StateCode::ACTIVITY_TYPE_VOUCHER;

        $data = $Store_ActivityBaseModel->getLists($activity_column_row, $sort, $page, $rows);

        $data['items'] = $Store_ActivityBaseModel->fixActivityData($data['items']);

        $this->render('store',$data);

        //$data = decode_json('{"items":[{"voucher_t_id":"2","voucher_t_title":"\u597d\u5546\u57ce\u4f18\u60e0\u52382","voucher_t_desc":"\u597d\u5546\u57ce\u4ee3\u91d1\u5238","voucher_t_start_date":"1478616783","voucher_t_end_date":"1509638400","voucher_t_price":"10","voucher_t_limit":"33.00","voucher_t_store_id":"3","voucher_t_storename":"\u597d\u5546\u57ce\u6d4b\u8bd5\u5e97","voucher_t_sc_id":"2","voucher_t_creator_id":"2","voucher_t_state":"1","voucher_t_total":"1000","voucher_t_giveout":"18","voucher_t_used":"5","voucher_t_add_date":"1478616783","voucher_t_quotaid":"1","voucher_t_points":"0","voucher_t_eachlimit":"1","voucher_t_styleimg":null,"voucher_t_customimg":"http:\/\/v5.33hao.com\/data\/upload\/shop\/voucher\/3\/05319607830781377.jpg","voucher_t_recommend":"0","voucher_t_gettype":"3","voucher_t_isbuild":"0","voucher_t_mgradelimit":"0","voucher_t_sc_name":"\u670d\u88c5\u978b\u5305","voucher_t_gettype_key":"free","voucher_t_gettype_text":"\u514d\u8d39\u9886\u53d6","voucher_t_state_text":"\u6709\u6548","voucher_t_mgradelimittext":"V0","voucher_t_end_date_text":"2017\u5e7411\u670803\u65e5"}]}');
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

        $this->render('store', $data);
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

        $this->render('store', $data);
    }

    /**
     * 销量最高
     *
     * @access public
     */
    public function paymentVoucher()
    {
        $user_id = Zero_Perm::getUserId();

        $data['payment_voucher']        = s('payment_voucher')            ; // 付款凭证
        $data['payment_voucher_explain'] = s('payment_voucher_explain')    ; // 付款凭证说明\
        $Store_CompanyModel = Store_CompanyModel::getInstance();
        $store_company_row = $Store_CompanyModel->findOne(array('user_id' => $user_id));
        if ($store_company_row && (!$store_company_row['payment_voucher'] || !$store_company_row['payment_voucher_explain'])) {
            $flag = $Store_CompanyModel->edit($store_company_row['company_id'], $data);
            if ($flag) {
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


        $this->render('store', $data, $msg, $status);
    }


    /**
     * 列出店铺等级
     */
    public function listsStoreGrade()
    {
        $data['items'] = Base_StoreGradeModel::getInstance()->find(array());
        $data['items'] = array_values($data['items']);
        $this->render('default', $data);
    }


    /**
     * 店铺商品分类
     */

    public function productCategory()
    {
        $this->name = '';

        $store_id = i('store_id');
        $store_product_cat_id = i('store_product_cat_id', 0);
        $recursive = i('recursive', 1);

        $column_row['store_id'] = $store_id;

        $product_category_rows = Store_ProductCategoryModel::getInstance()->getCategoryByParentId($store_id, $store_product_cat_id, $recursive);
        $cate_rows = [] ;
        foreach ($product_category_rows as $k=>$v){
            if($v["store_product_cat_enable"] == 1){
                $cate_rows[] = $v ;
            }
        }
        $data['items'] = Zero_Utils_Array::arr2tree($cate_rows, $store_product_cat_id, 'sub');
        $data['info'] = $cate_rows;

        foreach ($cate_rows as $product_category_row)
        {
            if ($product_category_row['store_product_cat_is_leaf'])
            {
                $data['leaf'][] = $product_category_row;
            }
        }

        if (s('action') == 'tree')
        {
        }
        else
        {

        }
        $data['store_id'] = $store_id;
        $this->render('store',$data);
    }

    /**
     * 店铺分类
     *
     * @access public
     */
    public function category()
    {   

        $column_row=array();
        $sort=array();
        $sort["store_category_order"] = "ASC" ;
        $page=1;
        $rows=500;
        $store_category_rows = Base_StoreCategoryModel::getInstance()->getLists($column_row,$sort,$page,$rows);

        $this->render('store', $store_category_rows);
    }

    /**
     * 列出店铺分类
     */
    public function listsStoreCategory()
    {
        $data['items'] = Base_StoreCategoryModel::getInstance()->find(array());
        $data['items'] = array_values($data['items']);
        $this->render('default', $data);
    }


    public function productGroup(){
        $store_id = i('store_id');
        $productIndexModel = Product_IndexModel::getInstance();
        $productItemModel = Product_ItemModel::getInstance();

        $column_row = array();
        $column_row['store_id'] = $store_id;

        //商品审核状态
        $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //

        //商品状态
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;

        //有效店铺
        $column_row['store_is_open'] = 1;

        //商品类型
        $column_row['product_type'] = 1003;

        $product_lists = $this->productBaseModel->listProduct( $column_row,array(),1,500 );
        $product_rows = $product_lists['items'];
        foreach ($product_rows as $key => $value) {
            $product_items = $productItemModel->find(array('product_id' => $value['product_id']));
            $product_rows[$key]['items'] = array_values( $product_items );
        }

        $storeProductCategory = Store_ProductCategoryModel::getInstance();
        $store_product_cat_id_row = array_column_unique( $product_rows,'store_product_cat_id');
        $store_product_cat_rows = $storeProductCategory->get( $store_product_cat_id_row );

        foreach ($store_product_cat_rows as $key => $value) {
            foreach ($product_rows as $k => $val ) {
                if( $val['store_product_cat_id'] == $value['store_product_cat_id'] ){
                    $store_product_cat_rows[$key]['items'][$k] = $val;
                }
            }

            $store_product_cat_rows[$key]['items'] = array_values( $store_product_cat_rows[$key]['items'] );
        }

        $data = array_values( $store_product_cat_rows );
        $this->render('default', $data);
    }


    public function storeCart(){
        //Zero_Perm::checkUserPerm(true);
       
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 100); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $user_id               = 10001;            
       // $column_row['user_id'] = $user_id;
        $column_row['cart_type'] = 5;


        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        $userCartModel = User_CartModel::getInstance();
        $data = $userCartModel->getLists($column_row, $sort, $page, $rows);

        //计算满单免运费
        //$data = $userCartModel->calFreeFreight($data);

        $data = current( $data['items'] );

        $this->render('default', $data);

    }



    public function storeProduct(){
        $store_id = i('store_id');
        $this->productBaseModel = Product_BaseModel::getInstance();
        $productItemModel = Product_ItemModel::getInstance();

        $product_type = StateCode::PRODUCT_TYPE_TAKEOUT; 
        $show_type = Base_ConfigModel::getProductShowType();    
        $product_rows = $this->productBaseModel->getSearchProduct($store_id, $show_type,$product_type );
        
        $store_product_cat_id_row = array_column($product_rows['items'],'store_product_cat_id');
        $product_category_rows = Store_ProductCategoryModel::getInstance()->get($store_product_cat_id_row);

        //商品根据店铺分类进行分组
        $data = array();
        foreach ($product_category_rows as $key => $category ) {
            
            $data[$key] = $category;
            foreach ($product_rows['items'] as $k => $product) {
                $item_rows = $productItemModel->find( array('product_id'=>$product['product_id']));
                $product = array_merge( current($item_rows),$product );
                
                $product['items'] = array_values( $item_rows );
                if( $category['store_product_cat_id'] == $product['store_product_cat_id']) {
                    $data[$key]['items'][$k] = $product;
                }
            }
            
            $data[$key]['items'] = array_values( $data[$key]['items'] );
        }
        $data = array_values( $data );
        $this->render('default', $data);

    }

    /**
     * 外卖入驻底部信息
     * LUO
     */
    public function footerData(){
        //帮助
        $helpCategoryModel = Catering_Help_CategoryModel::getInstance();
        $categoryLists = $helpCategoryModel->find(['category_parent_id' => 0],['category_order' => 'asc'],1,4);
        if($categoryLists){
            $helpBaseModel = Catering_Help_BaseModel::getInstance();
            foreach ($categoryLists as $key => $categoryItem){
                $categoryIds = $helpCategoryModel->getCategoryIdByParentId($categoryItem['category_id']);
                $where = [
                    'category_id' => $categoryIds,
                    'help_type' => 1,
                    'help_status' => 1
                ];
                $helpLists = $helpBaseModel->find($where,['help_sort'=>'asc'],1,5);
                if($helpLists){
                    $categoryLists[$key]['helpLists'] = array_values($helpLists);
                }else{
                    $categoryLists[$key]['helpLists'] = [];
                }
            }
        }
        $data['help'] = $categoryLists;
        //手机端二维码
        $qrcode = Base_ConfigModel::qrcodeUrl(Zero_Registry::get('wap_url'));
        $data['qrcode'] = $qrcode;
        $this->render('default', $data);
    }

    /**
     * 外卖商家入驻
     * 第一步：填写门店信息 第二步：填写公司信息 第三步：填写法人信息
     * 数据暂存在REDIS里 最后一步提交的时候才存入数据库
     * LUO
     */
     public function settled(){
         $userId = Zero_Perm::getUserId();
         $method = $_SERVER['REQUEST_METHOD'];//如果是GET就是获取入驻信息 POST就是保存入驻信息
         $data = [];
         $storeBase = Store_BaseModel::getInstance()->findOne(['user_id' => $userId]);
         $storeId = $storeBase['store_id'];
         $storeSettled = new Store_Settled();
         if( 'POST' === $method ){
             $key = s('key');// store,company,legal
             if( $key === 'store' ){
                 $storeName = s('storeName');//门店名称
                 $storeCategory = i('storeCategory');//门店分类
                 $storeContactPerson = s('storeContactPerson');//门店联系人
                 $storeContactNumber = s('storeContactNumber');//门店联系方式
                 $storeDiscrict = s('storeDiscrict');//门店所在地
                 $storeAddress = s('storeAddress');//门店详细地址
                 $storeDoorPhoto = s('storeDoorPhoto');//门店门脸照片
                 $storeInsidePhoto = s('storeInsidePhoto');//店内照片
                 $storeLongitude = s('storeLongitude');//门店经度
                 $storeLatitude = s('storeLatitude');//门店纬度
                 $data = [
                     'storeName' => $storeName,
                     'storeCategory' => $storeCategory,
                     'storeContactPerson' => $storeContactPerson,
                     'storeContactNumber' => $storeContactNumber,
                     'storeDiscrict' => $storeDiscrict,
                     'storeAddress' => $storeAddress,
                     'storeDoorPhoto' => $storeDoorPhoto,
                     'storeInsidePhoto' => $storeInsidePhoto,
                     'storeLongitude' => $storeLongitude,
                     'storeLatitude' => $storeLatitude
                 ];
             } else if ( $key === 'company' ){
                 $companyName = s('companyName');//企业名称
                 $companyAddress = s('companyAddress');//企业所在地
                 $companyTelephone = s('companyTelephone');//企业联系方式
                 $authType = i('authType');//企业证照类型
                 $uniCredit = s('uniCredit');//统一社会信用执照
                 $businessLicense = s('businessLicense');//已经执照
                 $organizationCode = s('organizationCode');//组织机构代码
                 $taxRegister = s('taxRegister');//税务登记照
                 $data = [
                     'companyName' => $companyName,
                     'companyAddress' => $companyAddress,
                     'companyTelephone' => $companyTelephone,
                     'authType' => $authType,
                     'uniCredit' => $uniCredit,
                     'businessLicense' => $businessLicense,
                     'organizationCode' => $organizationCode,
                     'taxRegister' => $taxRegister
                 ];
             } else if( $key === 'legal' ){
                 $legalName = s('legalName');//法人姓名
                 $legalPhone = s('legalPhone');//法人联系方式
                 $legalIdCardNumber = s('legalIdCardNo');//法人身份证号
                 $legalIdCardFront = s('legalIdCardFront');//身份证正面照
                 $legalIdCardBack = s('legalIdCardBack');//身份证反面照
                 $accountNo = s('accountNo');//企业对公账号
                 $parentBankName = s('parentBankName');//开户银行名称
                 $bankName = s('bankName');//开户行支行名称
                 $data = [
                     'legalName' => $legalName,
                     'legalPhone' => $legalPhone,
                     'legalIdCardNo' => $legalIdCardNumber,
                     'legalIdCardFront' => $legalIdCardFront,
                     'legalIdCardBack' => $legalIdCardBack,
                     'accountNo' => $accountNo,
                     'parentBankName' => $parentBankName,
                     'bankName' => $bankName
                 ];
             }
             $result = $storeSettled->set($userId,$key,$data);

             if($result === false){
                 throw new Exception(__('保存数据失败！'));
             }
             //信息已填写完成 需存入数据库中
             if( $key === 'legal' ){
                 $result = $storeSettled->getAll($userId);
                 if($result){
                     return $this->doSettled($result);
                 }
             }
         }
         if( 'GET' === $method ){
             $result = $storeSettled->getAll($userId);
             if($result){
                 $data = $result;
             }
         }
         $this->render('default', $data);
     }

    /**
     * 外卖商家入驻信息存入数据库中
     * 第一步：填写商家信息 第二步：填写经营信息 第三步：填写法人信息
     * 数据暂存在REDIS 最后一步提交的时候才存入数据库
     */
    public function doSettled($data){
        $userId = Zero_Perm::getUserId();
        $userRow = Zero_Perm::getUserRow();
//        $storeSettled = new Store_Settled();
//        $data = $storeSettled->getAll($userId);
        if(!$data){
            throw new Exception(__('入驻信息有误！'));
        }

        $storeData = $data['store'];
        $companyData = $data['company'];
        $legalData = $data['legal'];

        //店铺基本信息
        $storeRow = [
            'user_id' => $userId,
            'store_name' => $storeData['storeName'],
            'store_logo' => $storeData['storeDoorPhoto'],
            'store_latitude' => $storeData['storeLatitude'],
            'store_longitude' => $storeData['storeLongitude'],
            'store_is_selfsupport' => 0,
            'store_type' => StateCode::STORE_TYPE_GENERAL,
            'store_is_open' => 0,
            'district_ids' => implode('/',$storeData['storeDiscrict']),
            'district_id' => end($storeData['storeDiscrict']),
            'store_state_id' => StateCode::STORE_STATE_WAIT_VERIFY,
            'store_end_time' => strtotime("+1 year")
        ];

        //企业信息
        $companyRow = [
            'company_name' => $companyData['companyName'],
            'company_area' => '',
            'company_phone' => $companyData['companyTelephone'],
            'contacts_name' => $companyData['companyTelephone'],
            'legal_person' => $legalData['legalName'],
            'legal_person_number' => $legalData['legalIdCardNo'],
            'legal_person_electronic' => $legalData['legalIdCardFront'].','.$legalData['legalIdCardBack'],
            'business_license_electronic' => $companyData['businessLicense'],
            'organization_code' => $companyData['organizationCode'],
            'tax_registration_certificate_electronic' => $companyData['taxRegister'],
            'bank_account_name' => $legalData['parentBankName'],
            'bank_account_number' => $legalData['accountNo'],
            'bank_name' => $legalData['bankName']
        ];

        //权限判断
        if ($userRow['user_is_admin']) {
            throw new Exception(__('管理员不可申请开通店铺！'));
        }
        $rsRow = [];
        $this->storeBaseModel->sql->startTransactionDb();
        $storeId = $this->storeBaseModel->addStore($storeRow, $companyRow);

        if (false === check_rs($storeId, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存店铺信息失败!'));
        }

        if($storeId !== false){
            //信息同步到外卖表
            $cateringRow = [
                'store_id' => $storeId,
                'user_id' => $userId,
                'store_name' => $storeData['storeName'],
                'store_logo' => $storeData['storeDoorPhoto'],
                'store_telephone' => $storeData['storeContactNumber'],
                'store_address' => $storeData['storeAddress'],
                'district_ids' => implode('/',$storeData['storeDiscrict']),
                'district_id' => end($storeData['storeDiscrict']),
                'store_latitude' => $storeData['storeLatitude'],
                'store_longitude' => $storeData['storeLongitude'],
                'store_time' => get_datetime(),
                'store_category_id' => $storeData['storeCategory'],
                'store_end_time' => strtotime("+1 year")
            ];
            if($storeData['storeDiscrict']){
                $districtLists = Base_DistrictModel::getInstance()->get($storeData['storeDiscrict']);
                $districtNameLists = array_column($districtLists,'district_name');
                $districtNameString = implode('/',$districtNameLists);
                $cateringRow['store_area'] = $districtNameString;
            }

            $flag = Catering_Store_BaseModel::getInstance()->save( $cateringRow );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存店铺信息失败!'));
            }
        }

        if (is_ok($rsRow) && $this->storeBaseModel->sql->commitDb()) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $this->storeBaseModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['storeId'] = $storeId;

        $this->render('default', $data, $msg, $status);
    }

    public function listsStoreCategoryConfig(){
        $id = i('id');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $data = $Store_CategoryConfigModel->getOne($id);
        $store_category = explode(',', $data['store_category'] );
        $data['items'] = $store_category;
        $this->render('default', $data);
        
    }

    public function listsBusinessConfig(){
        $id = i('id');
        $Store_CategoryConfigModel = new Store_CategoryConfigModel();
        $data = $Store_CategoryConfigModel->getOne($id);
        $business_category = explode(',', $data['business_category'] );
        $data['items'] = $business_category;
        $this->render('default', $data);
    }

    public function getPriceFw(){
        $id = i('id');
        $store_category = s('store_category');
        $business_category = s('business_category');
        $Store_SettleTemplateModel = new Store_SettleTemplateModel();
        $where = array();
        $where['shop_type'] = $id;
        $where['store_category'] = $store_category;
        $where['business_category'] = $business_category;
        $row = $Store_SettleTemplateModel->find($where);
        $data = array();
        $data['store_category'] = $store_category;
        $data['business_category'] = $business_category;
        $data['fw_price'] = 0 ;
        $data['bz_price'] = 0 ;
        $data['remind'] = 0 ;
        foreach ($row as $key => $value) {
            if($value['price_type']==1){
                //保证金
                $data['fw_price'] = $value['price']?$value['price']:0;
            }
            if($value['price_type']==2){
                //服务费
                $data['bz_price'] = $value['price']?$value['price']:0;
            }
            if($value['price_type']==3){
                //提点
                $data['remind'] = $value['remind']?$value['remind']:0;
            }
        }
        $this->render('default', $data);
    }

      /**
     * 缴纳保证金
     *
     * @access public
     */
    public function pay()
    {

        // 是否需要缴费 1 需要
        $storefee = Base_ConfigModel::getConfig("storefee");
        if($storefee ==1){
            // 需要缴费
        }else{
            // 不需要缴费
            $msg    = __('提交成功，免费申请');
            $status = 200;
            $data = [] ;
            $data['act'] = 1; //
            $this->render('pay', $data, $msg, $status);
            return false ;
        }

        $user_id = Zero_Perm::getUserId();
        $store_row  = Store_BaseModel::getInstance()->findOne(array('user_id'=>$user_id));
        $store_grade_id = $store_row['store_grade_id'];
        $grade_row = Base_StoreGradeModel::getInstance()->getOne($store_grade_id);
        $price = $grade_row['store_grade_fee'];

        $user_id = Zero_Perm::getUserId();
        $user_base_row = User_BaseModel::getInstance()->getOne($user_id);


        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_STORE);
        if($type_code){
        }else{
            $type_code = "BZ";
        }
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = '10001'; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_STORE; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $price; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $price; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $price; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = '店铺保证金缴纳'; // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);

        if($price <=0){
            // 如果小于0 说明已经缴费了 ，直接变成已付款
            $Consume_TradeModel = new Consume_TradeModel();
            $trade = $Consume_TradeModel->findOne(array('order_id'=>$order_id));
            $user_id = $trade['buyer_id'];
            $Store_BaseModel = new Store_BaseModel();
            $store_row = $Store_BaseModel->findOne(array('user_id'=>$user_id));
            $edit_row['store_is_pay'] = 1;
            $flag = $Store_BaseModel->edit($store_row['store_id'],$edit_row);
            //商家交钱 添加流水
            $store_bond_record['order_id'] = $order_id;
            $store_bond_record['user_id'] = $user_id;
            $store_bond_record['store_id'] = $store_row['store_id'];
            $store_bond_record['price'] = -1*$trade['order_payment_amount'];
            $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
            $store_bond_record['record_title'] = '店铺缴纳保证金';
            $Store_BondModel = new Store_BondModel();
            $flag = $Store_BondModel->add($store_bond_record);
            //商家交钱 添加流水
            $store_bond_record['order_id'] = $order_id;
            $store_bond_record['user_id'] = '10001';
            $store_bond_record['store_id'] = 0;
            $store_bond_record['price'] = $trade['order_payment_amount'];
            $store_bond_record['pay_time'] = date('Y-m-d H:i:s');
            $store_bond_record['record_title'] = '平台收取店铺保证金';
            $flag = $Store_BondModel->add($store_bond_record);

        }

        if ($flag)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }


        $data['pay_sn'] = $order_id;
        $data['price'] = $price; // 支付费用

        $this->render('pay', $data, $msg, $status);
    }

    /**
     * 店铺统计管理
     */
    public function staticstore(){
        $model = new Store_BaseModel();
        $model -> storeStatics();
        $data = [] ;
        $msg = "成功";
        $status = 200 ;
        $this->render('pay', $data, $msg, $status);
    }

}
