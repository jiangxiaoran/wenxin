<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 京东商品池 - vop
 *
 * @package    Controller
 * @author     Sxl
 * @copyright  Copyright (c) 2020-07-31, Sxl
 */
class Product_JingDongCtl extends UserCenterController
{

    public $productBaseModel = null;
    public $productIndexModel = null;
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
        $this->productBaseModel = new Product_BaseModel();
        $this->productIndexModel = new Product_IndexModel();
    }


    public function test(){
        $data = array();
        $Product_JingDongModel = Product_JingDongModel::getInstance();

        $skuIDs = array(
            "skuIds"=>100597
        );

       //$data = $Product_JingDongModel->productMessagePrice();
       $datas = $Product_JingDongModel->test_detail($skuIDs);
//        $data = $Product_JingDongModel->productMessageState();

        die;

        $this->render('default',$data);
    }


    /**
     * 商品池列表
     */
    public function lists(){

        $page                = i('page', 1);  //当前页码
        $rows                = i('rows', 10); //每页记录条数
        $sort                = grid_sort();
        $sort['jd_add_time'] = 'DESC';
        $data                = array();
        $column_row          = array();
        $name                = s('name');
        $price_start                        = s('price_start');
        $price_end                          = s('price_end');
        $gross_margin_start                 = s('gross_margin_start');
        $gross_margin_end                   = s('gross_margin_end');
        $jdPrice_start                      = s('jdPrice_start');
        $jdPrice_end                        = s('jdPrice_end');
        $category_name                      = s('category_name');
        $automatic_import                      = i('automatic_import');

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();

        if(Zero_Api_Controller::getPlantformRole()){

        }

        //如果是商家 需要排除已经加入到自己的店铺的商品 且 只能看到主站已经上架的
        if($store_id){
            $column_row['state'] = Product_JingDongModel::STATE_PUT;  //已经上架的

            //排除已经同步的
            $Product_BaseModel = Product_BaseModel::getInstance();
            $base_row          = array();
            $base_row['is_jd']    = 2;
            $base_row['store_id'] = $store_id;
            $Product_Base = $Product_BaseModel->find($base_row);

            if($Product_Base){
                $sku_ids = array_column($Product_Base, 'sku_ids');

                $column_row['sku_id:NOT IN'] = $sku_ids;
            }

        }


        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        if($category_name){
            $category_row = array();
            $category_row['category_name'] = $category_name;
            $Base_ProductCategory = $Base_ProductCategoryModel->findOne($category_row);
            if($Base_ProductCategory){
                $category_id = $Base_ProductCategory['category_id'];
            }
            $column_row['category:LIKE'] = "%" . $category_id . "%";
        }


        if($name){
            $column_row['name:LIKE'] = "%" . $name . "%";
        }
        if($price_start){
            $column_row['price:>='] = $price_start;
        }
        if($price_end){
            $column_row['price:<='] = $price_end;
        }
        if($gross_margin_start){
            $column_row['gross_margin:>='] = $gross_margin_start;
        }
        if($gross_margin_end){
            $column_row['gross_margin:<='] = $gross_margin_end;
        }
        if($jdPrice_start){
            $column_row['jdPrice:>='] = $jdPrice_start;
        }
        if($jdPrice_end){
            $column_row['jdPrice:<='] = $jdPrice_end;
        }
        if($automatic_import!=-1){
            $column_row['automatic_import'] = $automatic_import;
        }

        $res = $Product_JingDongModel->getLists($column_row, array(),$page, $rows);
        //京东已下架，也下架我们这边的商品
        foreach ($res['items'] as $k=>$v )
        {
            $state = $Product_JingDongModel->getProductState($v['sku_id']);
            if(!$state){
                //已下架，修改商品状态
                $jing=[];
                $jing['state']=0;
                $flag= $Product_JingDongModel->edit($v['sku_id'],$jing);
            }
        }

        $data = $Product_JingDongModel->getLists($column_row, array(),$page, $rows);
        //$update_jd_ids = array_column($data['items'],'sku_id');
        $data['items'] = $this->count_jd_price($data['items']);
        if($data['items']){
            foreach ($data['items'] as $key=>$val){
                   $category_name = '';
                   $category = explode(';', $val['category']);
                   if(is_array($category) && $category){
                       foreach ($category as $keyCate=>$valCate){
                           $gory = $Base_ProductCategoryModel->getOne($valCate);

                           $category_name .= $gory['category_name'] . '/';
                       }
                   }
                $data['items'][$key]['category'] = rtrim($category_name, '/');
            }
        }




        $this->render('default',$data);
    }



    /*
     * 根据比例计算平台指导价+平台给店铺的价格*/
    public function count_jd_price($jsshops)
    {
        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        foreach($jsshops as $key=>$val){
            //计算平台指导价格
            $guide_price = Base_ConfigModel::getConfig('site_plantform_guide_price');
            $store_price = Base_ConfigModel::getConfig('site_plantform_store_price');
            $service_charge = Base_ConfigModel::getConfig('site_jd_service_charge');

            $plantform_store_price = (float)$val['price']+((float)$val['jdPrice']-(float)$val['price'])*$store_price/100;//平台给店铺的价格

            $plantform_guide_price = (float)$val['price']+((float)$val['jdPrice']-(float)$val['price'])*$guide_price/100;//平台指导价

            if(empty((float)$val['plantform_store_price'])){
                $up_conf['plantform_store_price'] = $plantform_store_price;
                $up_conf['plantform_guide_price'] = $plantform_guide_price;

                $jsshops[$key]['plantform_store_price']  = $plantform_store_price;
                $jsshops[$key]['plantform_guide_price']  = $plantform_guide_price;
                //更新;
                $res_jd = $Product_JingDongModel->edit($val['sku_id'],$up_conf);
            }
        }

        //返回结果集
      /*  $jd_ids = array_column($jsshops,'sku_id');
        $column_row['sku_id'] = $jd_ids;
        $last_result = $Product_JingDongModel->getLists($column_row,$sort,$page,$rows);*/
        return $jsshops;

    }

    /**
     * 商家选择平台商品池的商品 上架到自己的店铺
     */
   public function putMyStore(){
       $data     = array();
       $status   = 250;
       $msg      = __('上架失败');

       $sku_ids  =  s('sku_ids');
       $store_id = Zero_Perm::getStoreId();
       $Product_JingDongModel = Product_JingDongModel::getInstance();
       $Product_BaseModel     = Product_BaseModel::getInstance();
        //根据等级获取商品发布数量限制
        $Store_BaseModel = new Store_BaseModel();
        $store_base = $Store_BaseModel->getOne($store_id);
        $Base_StoreGradeModel = new Base_StoreGradeModel();
        $store_grade = $Base_StoreGradeModel->getOne($store_base['store_grade_id']);
        $grade_product_limit = $store_grade['store_grade_product_limit'];
        //查询店铺商品数量
        
        $product_num = $Product_BaseModel->getNum(array('store_id'=>$store_id));
        if($product_num>=$grade_product_limit){
            throw new Exception(__('已达到当前等级发布产品数量限制'));
        }
       if($store_id){
           $sku_ids = explode(',', $sku_ids);
           if($sku_ids){
                $column_row     = array();
                foreach ($sku_ids as $key=>$suk_id){


                    $jingdong_row = $Product_JingDongModel->getOne($suk_id);
                    $category     = explode(';', $jingdong_row['category']);
                    $category_id  = $category[2];

                    /*导入京东商品的时候，同时添加对应的分类到店铺*/
                    $res_category = $this->addStoreCategory($category);

                    if(!$res_category){
                        throw new Exception('添加分类出错');
                    }
                    $base_row     = array();
                    //base
                    $base_row['base']['product_name']        = $jingdong_row['name'];       //商品名称
                    $base_row['base']['product_unit_price']  = $jingdong_row['jdPrice'];    //商品价格
                    $base_row['base']['product_market_price']  = $jingdong_row['jdPrice'];    //商品价格

//                    $base_row['base']['plantform_store_price']  = $jingdong_row['plantform_store_price'];    //平台给的店铺价格
//                    $base_row['base']['plantform_guide_price']  = $jingdong_row['plantform_guide_price'];    //平台指导价格

                    $base_row['base']['product_cost_price']  = 0.00;      //成本价
                    $base_row['base']['product_image']       = $jingdong_row['imagePath'];  //
                    $base_row['base']['product_image_other'] = $jingdong_row['imagePathOthers'];  //
                    $base_row['base']['product_detail']      = $jingdong_row['introduction'];  //
                    $base_row['base']['sku_ids']             = $suk_id;  //
                    $base_row['base']['is_jd']               = 2;  //

                    //index
                    $base_row['index']['category_id']       = $category_id;
                    $base_row['index']['category_ids']      = implode(',', $category);
                    $base_row['index']['kind_id']           = 1201;                             // 商品种类:1201-实物;1202-虚拟

                    $state = $Product_JingDongModel->getProductState($suk_id);

                    if($state){
                        $this->saveProduct($base_row);
                    }else{
                        $msg = $jingdong_row['name'] . '已下架，请重新选择！';
                        return $this->render('default',$data, $msg, $status);
                    }
                }
           }
       }
       $this->render('default',$data, $msg, $status);
   }



    /**
     * 修改商品基础-SPU
     *
     * @access public
     */
    public function saveProduct($base_row = array())
    {
        $store_id = Zero_Perm::getStoreId();
        if (!$store_id)
        {
            throw new Exception(__('错误的店铺ID'));
        }


        $product_image = $base_row['base']['product_image'];

        $product_video = "" ;
        $product_video_cover = "";
        if(r("product_video")){
            $product_video       = implode("",r("product_video")) ; // 视频地址，暂时定义为数据，防止上传多个视频 . 目前是一个视频
            $product_video_cover = implode("",r("product_video_cover")) ;
        }

        // 验证一下数据信息


        if($base_row['base']['product_name']){

        }else{

            $data = array();
            $msg = "产品名称不能为空" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }

        if($base_row['index']['kind_id']){

        }else{

            $data = array();
            $msg = "请选择商品类型" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }


        $fixfreightfee = 0;
        if($fixfreightfee >=0){

        }else{

            $data = array();
            $msg = "固定运费信息错误" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }



        $store_row = Store_BaseModel::getInstance()->getOne($store_id);

        //todo Base
        $base['sku_ids']              = $base_row['base']['sku_ids'];  //
        $base['is_jd']                = $base_row['base']['is_jd'];  //
        $base['product_image']        = $base_row['base']['product_image'] ;  //
        $base['product_image_other']  = $base_row['base']['product_image_other'] ;  //
        $base['product_name']         = $base_row['base']['product_name'] ;  //
        $base['product_unit_price']         = $base_row['base']['product_unit_price'] ;  //
        $base['product_cost_price']         = $base_row['base']['product_cost_price'] ;  //
        $base['product_market_price']         = $base_row['base']['product_market_price'] ;  //

//        $base['plantform_store_price']         = $base_row['base']['plantform_store_price'] ;  //
//        $base['plantform_guide_price']         = $base_row['base']['plantform_guide_price'] ;  //

        /*京东商品不审核*/
//        $base['product_partner_verify_id']         = 3001;  //
        $base['product_verify_id']                 = 3001;  //


        $base['product_id']           = s('product_id'); // 产品id
        $base['store_id']             = $store_id; // 店铺id
        $base['store_name']           = $store_row['store_name']; // 店铺名称
        $base['transport_type']       = 1 ;  // 运费方式 1 固定运费 2 运费模板
        $base['fixfreightfee']        = 0 ; // 固定运费的费用信息
        $base['transport_type_id']    = 0 ; // 选择售卖区域:完成售卖区域及运费设置
        $base['unit_id']              = i('unit_id'); // 单位id
        $base['product_state_id']     = i('product_state_id', StateCode::PRODUCT_STATE_NORMAL); // 商品状态(LIST):1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
        $base['product_sale_time']    = $base['product_state_id'] == StateCode::PRODUCT_STATE_OFF_THE_SHELF ? s('product_sale_time', get_datetime()) : get_datetime(); // 上架时间:预设上架时间,可以动态修正状态
        $base['product_type']        = $store_row['store_type'] ? $store_row['store_type'] : 1001;
//        if( i('product_is_behalf_delivery') ){
//            $base['product_is_behalf_delivery'] = i('product_is_behalf_delivery'); //支持代发货
//        }
        $colorimg = r("colorimg") ;  // 规格图片信息 编辑商品使用
        if($colorimg){
            $base['colorimg'] = r("colorimg") ;
        }else{
            $base['colorimg'] = array() ;
        }
        $base['buynow']         = s('buynow'); // 立即购买按钮 1001   1002
        if($base['buynow'] == "1001"){
            $base['buynowname']         = "" ; // 自定义立即购买文字
        }else{
            $base['buynowname']         = s('buynowname'); // 自定义立即购买文字
        }
        $base['province']         = s('province'); // 发货地址的省
        $base['city']             = s('city'); // 发货地址的市
        $base['area']             = s('area'); // 发货地址的区域
        $base['provinceId']       = s('provinceId');
        $base['cityId']           = s('cityId');
        $base['areaId']           = s('areaId');
        $base['product_video']    = $product_video;  //商品视频
        $base['product_video_cover'] = $product_video_cover;  //商品视频
        $product_row['product_id'] = $base['product_id'];
        $product_row['base'] = $base;
        //todo base END



        $product_id  = $base['product_id'];
        $category_id = i('category_id');

        unset($base['product_id']);


        $product_assist_data = array();

        //product_assist
        if ($assist_option = r('assist_option'))
        {

            $product_row['product_assist'] = array();
            foreach ($assist_option as $assist_id=>$assist_item_id)
            {
                $product_assist_index = array();
                $product_assist_index['product_assist_index_id'] = sprintf('%d-%d', $product_row['product_id'], $assist_id);
                $product_assist_index['product_id'] = $product_row['product_id'];
                $product_assist_index['assist_id'] = $assist_id;
                $product_assist_index['assist_item_id'] = $assist_item_id;

                $product_row['product_assist'][] = $product_assist_index;

                $product_assist_data[] = is_array($assist_item_id) ? implode(',', $assist_item_id) : $assist_item_id;
            }
        }



        // 产品标签
        // 自定义产品标签
        $product_tags = array();
        $protag = r('pro_tag')  ;
        if($protag){
            // 去掉空格的问题
            $protag = array_filter($protag) ;
            $product_tags = array_values($protag);
        }


            //新增
            $index['product_id']             = s('product_id')                 ; // 产品id:定为SPU编号
            $index['product_name']           = $base_row['base']['product_name']               ; // 产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
            $index['product_name_index']     = $base_row['base']['product_name']         ; // 名称索引关键字(DOT)
            $index['store_id']               = $store_id                   ; // 店铺id
            $index['store_is_open']          = i('store_is_open', 1)              ; // 店铺状态:0-关闭;  1-运营中商品是否可用，需要判断该商品店铺状态 冗余列表检索使用
            $index['store_category_ids']      = s('store_category_ids', 0)             ; // 店铺分类id(DOT)
            $index['store_product_cat_id']      = i('store_product_cat_id')  ;  // 店铺分类
            $index['category_id']            = $base_row['index']['category_id']                ; // 商品分类
            $index['category_ids']           = $base_row['index']['category_ids']               ; // 商品分类Id(DOT)




            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $category_row = $Base_ProductCategoryModel->getOne($category_id);
            $type_id = $category_row['type_id'];

            $index['type_id']                = $type_id                             ; // 类型id:冗余检索
            $index['product_quantity']       = i('product_quantity', 50)           ; // 商品库存:冗余计算
            $index['product_warn_quantity']  = i('product_warn_quantity', 50)      ; // 预警数量

            // $index['brand_id']               = i('brand_id')                   ; // 品牌id

            $jingdong_info= Product_JingDongModel::getInstance()->getOne($sku_ids);
            $index['brand_id']               = $jingdong_info['brand_id']; // 品牌id
            
            $index['product_service_type_ids'] = s('product_service_type_ids')   ; // 售后服务(DOT)

            //$index['product_state_id']       = i('product_state_id')           ; // 商品状态:1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
            //$index['product_verify_id']      = i('product_verify_id')          ; // 商品审核:3001-审核通过;3002-审核中;3000-审核未通过

            $index['product_is_invoices']    = i('product_is_invoices')        ; // 是否开具增值税发票: 1-是; 0-否
            $index['product_is_return']      = i('product_is_return')          ; // 是否允许退换货: 1-是; 0-否
            $index['product_is_recommend']   = i('product_is_recommend')       ; // 商品推荐:1-是; 0-否
            $index['product_stock_status']   = i('product_stock_status')       ; // 缺货状态:0-有现货;1-预售商品;2-缺货;3-2至3天
            $index['kind_id']                = $base_row['index']['kind_id']                    ; // 商品种类:1201-实物;1202-虚拟
            $index['activity_type_ids']      = s('activity_type_ids')          ; // 参与活动(DOT)
            $index['contract_type_ids']      = s('contract_type_ids')              ; // 消费者保障(DOT):由店铺映射到商品
            $index['product_assist_data']    = $product_assist_data        ; // 辅助属性值列(DOT):assist_item_id每个都不用 , setFilter(tagid, array(2,3,4));是表示含有标签值2,3,4中的任意一个即符合筛选，这里是or关系。 setFilter(‘tagid’, array(2)); setFilter(‘tagid’, array(3)); 形成and关系| msyql where FIND_IN_SET('1', product_assist_data)

            $index['product_unit_price']     = $base_row['base']['product_unit_price']         ; // 商品单价
            $index['product_sale_num']       = i('product_sale_num')           ; // 销售量
            $index['product_favorite_num']   = i('product_favorite_num')       ; // 收藏数量人气
            $index['product_sale_district_ids'] = s('product_sale_district_ids')  ; // 销售区域(DOT): district_id0为不限制查询带入条件
            $index['product_region_district_ids'] = s('product_region_district_ids'); // 所属区域(DOT): 商品所属分站根据省市区街道分割
            $index['product_freight']        = f('product_freight')            ; // 运费:包邮为0，检索使用
            $index['product_evaluation_num']    = i('product_evaluation_num')        ; // 评价次数
            $index['product_tags']           = $product_tags               ; // 商品标签(DOT)
            $index['product_type']           = $base['product_type']           ; // 商品类型
            $index['product_is_behalf_delivery'] = i('product_is_behalf_delivery',0);//支持代发货
            $product_row['index'] = $index;



        $product_row['index']['product_assist_data']           = $product_assist_data               ;

        /*
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_region_district_ids'] = s('product_region_district_ids'); // 商品所在地(DOT): 商品所属分站根据省市区街道分割
        $data['product_region']         = s('product_region')             ; // 商品所在地-区域-省 市 区
        $data['product_is_lock']        = i('product_is_lock')            ; // 是否锁定(ENUM):0-未锁定; 1-锁定,参加团购的商品不予许修改
        $data['product_verify_remark']  = s('product_verify_remark')      ; // 审核原因
        $data['product_state_remark']   = s('product_state_remark')       ; // 违规原因
        $data['product_edit_time']      = s('product_edit_time')          ; // 编辑时间
        */

        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_edit_time']      = get_datetime()          ; // 编辑时间
        $product_row['data'] = $data;


        $detail['product_id']             = s('product_id')                 ; // 产品id-定为SPU编号
        $detail['product_detail']         = $base_row['base']['product_detail']             ; // 商品描述
        $detail['product_param']         = s('product_param')               ; // 规格参数
        $detail['product_service']         = s('product_service')               ; // 售后服务
        $detail['product_meta_title']     = s('product_meta_title')         ; // Meta Tag 标题
        $detail['product_meta_description'] = s('product_meta_description')   ; // Meta Tag 描述
        $detail['product_meta_keyword']   = s('product_meta_keyword')       ; // Meta Tag 关键字
        $detail['product_tags']           = $product_tags                 ; // 商品标签(DOT)

        $product_row['detail'] = $detail;

        $info['product_id']             = s('product_id')                 ; // 产品id
        $info['product_number']         = s('product_number')             ; // SPU商家编码:货号
        $info['product_barcode']        = s('product_barcode')            ; // 商品条形码
        $info['product_model']          = s('product_model')              ; // 商品型号
        $info['product_assist']         = s('product_assist')             ; // 属性(JSON) - 辅助属性及VAL
        $info['product_spec']           = s('product_spec')               ; // 规格(JSON)-规格、规格值、goods_id  规格不需要全选就可以添加对应数据
        $info['unit_length_id']         = i('unit_length_id')             ; // 长度单位
        $info['unit_weight_id']         = i('unit_weight_id')             ; // 重量单位
        $info['product_weight']         = f('product_weight')             ; // 商品重量
        $info['product_cubage']         = s('product_cubage')             ; // 尺寸长 x 宽 x 高(DOT):商品体积
        // $info['product_length']         = i('product_length')             ; //长度
        // $info['product_width']          = i('product_width')              ; //宽度
        // $info['product_height']         = i('product_height')             ; //高度
        $info['product_subtract']       = i('product_subtract')           ; // 扣减库存
        $info['unit_type_id']           = i('unit_type_id')               ; // 计量单位
        $info['tax_class_id']           = i('tax_class_id')               ; // 商品税别:商品税率可以按照商品分类来设置
        $info['product_buy_limit']      = i('product_buy_limit')          ; // 每人限购
        $info['product_user_level_discount'] = i('product_user_level_discount'); // 参加会员等级折扣
        $info['product_shop_card_discount']  = i('product_shop_card_discount') ; // 参加店铺发放的会员卡折扣

        $product_row['info'] = $info;



        $items['item_id']                = s('item_id')                    ; // 商品id-SKU编号
        $items['item_name']              = ''                  ; // 副标题(DOT):SKU名称
        $items['product_id']             = s('product_id')                 ; // 产品id
        $items['color_id']               = 0                   ; // 颜色SKU，规格值
        $items['item_is_default']        = 0            ; // 是否为默认展示的商品-列表页展示，必须为item_enable
        $items['item_number']            = ''                ; // SKU商家编码:SKU商家编码为非必填项，若不填写，系统会自动生成一个SKU商家编码。
        $items['item_barcode']           = ''               ; // 条形码
        $items['item_cost_price']        = $base_row['base']['product_cost_price']            ; // 成本价
        $items['item_unit_price']        = $base_row['base']['product_unit_price']            ; // 商品价格
        $items['item_market_price']      = $base_row['base']['product_market_price']          ; // 市场价22
        $items['item_quantity']          = i('item_quantity', 100)              ; // 商品库存
        $items['item_warn_quantity']     = i('item_warn_quantity', 50)         ; // 库存预警值
        $items['item_spec']              = '{}'                 ; // 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
        $items['item_enable']            = 1001               ; // 是否启用:0-下架;1-下架

        $product_row['items'][] = $items;



        $product_row['image'] = decode_json(s('image', '{}'));
        //$product_row['image'] = array();

        $buildin_spec_id = 0;


        //预先获取所有sku的规格。
        $spec_img_flag = false;

        //根据第一个数据，获取规格信息
        if ($product_row['items'][0]['item_spec'])
        {
            $spec_ids = array_keys($product_row['items'][0]['item_spec']);

            //判断是否有图片规格
            $spec_rows = Base_ProductSpecModel::getInstance()->get($spec_ids);
            foreach ($spec_rows as $spec_row)
            {
                if ('image' == $spec_row['spec_format'])
                {
                    //存在图片规格
                    $spec_img_flag = true;
                    $buildin_spec_id = $spec_row['spec_id'];
                }
            }
        }




        // 产品图片，第一个版本一个，以后再扩展
        $proimgList = r("proimg") ;


        foreach ($product_row['items'] as $id=>$item)
        {

            // 产品的图片 item
            $product_row['items'][$id]["proimg"] = "" ;
            $proimg = isset($proimgList[$id + 1]) ? $proimgList[$id + 1] : array() ;
            if($proimg){
                $product_row['items'][$id]["proimg"]  = implode(",",$proimg);
            }

            //存在图片规格
            if ($spec_img_flag)
            {
                $color_id = $item['item_spec'][$buildin_spec_id]['item']['id'];


                // 获取规格图片值

                $product_row['image'][$color_id]['product_id']             = $product_id                     ; // 产品di
                $product_row['image'][$color_id]['store_id']               = $store_id              ; // 店铺id
                $product_row['image'][$color_id]['color_id']               = $color_id                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
                $product_row['image'][$color_id]['color_name']             = $item['item_spec'][$buildin_spec_id]['item']['name']              ; // 规格值

                //修改color_id - 前端传入， 临时修正。
                $product_row['items'][$id]['color_id'] = $color_id;
                //$product_row['items'][$id]['item_enable'] = 1;


                //item_is_default 不准确
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                //
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image        ; // 商品主图
                }

                if($product_row['items'][$id]["proimg"]){
                    $product_row['image'][$color_id]['item_image_other'][] = $proimg[0] ; // 商品主图
                }


                if (isset( $base['colorimg'][$buildin_spec_id][$color_id] ))
                {
                    $product_row['image'][$color_id]['item_image_default']     = @$base['colorimg'][$buildin_spec_id][$color_id];
                }

            }
            else
            {
                //修改color_id - 前端传入， 临时修正。

                $color_id = 0;
                $product_row['items'][$id]['color_id'] = $color_id;
                //$product_row['items'][$id]['item_enable'] = 1;


                //item_is_default 不准确
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image         ; // 商品主图
                }


                if (true)
                {
                    $product_row['image'][$color_id]['item_image_default']     = $product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
                }
            }

            // if( !$item['item_unit_price'] || $item['item_unit_price'] < 0 ){
            //     throw new Exception(__('商品价格有误！'));
            // }

            // //最高零售价 最低零售及
            // if( $base['product_type'] == StateCode::PRODUCT_TYPE_SUPPLIER ){
            //     if( !$item['item_min_retail_price'] || $item['item_min_retail_price'] < 0 || $item['item_min_retail_price'] < $item['item_unit_price'] ){
            //         throw new Exception(__('商品最低零售价格有误！'));
            //     }

            //     if( !$item['item_max_retail_price'] || $item['item_max_retail_price'] < 0 || $item['item_max_retail_price'] < $item['item_unit_price'] || $item['item_max_retail_price'] < $item['item_min_retail_price'] ){
            //         throw new Exception(__('商品最高零售价格有误！'));
            //     }

            // }
        }


        //不存在内置图片规格
        if ($spec_img_flag)
        {
            //
            unset($product_row['image'][0]);
        }
        else
        {
            //删除错误临时数据
            foreach ($product_row['image'] as $spec_item_id=>$spec_image_row)
            {
                if ($spec_item_id)
                {
                    unset($product_row['image'][$spec_item_id]);
                }
            }


            /*
            $product_row['image'][0]['product_id']             = $product_id                     ; // 产品di
            $product_row['image'][0]['store_id']               = $store_id              ; // 店铺id
            $product_row['image'][0]['color_id']               = 0                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
            $product_row['image'][0]['color_name']             = ''              ; // 规格值

            //修改color_id - 前端传入， 临时修正。
            $product_row['items'][0]['color_id'] = 0;
            $product_row['items'][0]['item_enable'] = 1;
            $product_row['items'][0]['item_is_default'] = 1;


            if (true || !isset($product_row['image'][0]['item_image_other']))
            {
                $product_row['image'][0]['item_image_other'][]     = s('product_image')         ; // 商品主图
            }


            if (true || !isset($product_row['image'][0]['item_image_default']))
            {
                $product_row['image'][0]['item_image_default']     = $product_row['image'][0]['item_image_other'][0]         ; // 商品主图
            }
            */
        }

        $product_row['image'] = array_values($product_row['image']);

        /*
        $product_row['base'] = $base;
        $product_row['data'] = $data;
        $product_row['info'] = $info;
        $product_row['index'] = $index;
        $product_row['detail'] = $detail;
        $product_row['items'] = $items;
        $product_row['image'] = $image;
        */

        $kind_id = $base_row['index']['kind_id'];

        //修改， 根据商品获取
        if (!$kind_id)
        {
            $product_index_row = Product_IndexModel::getInstance()->getOne($product_id);
            $kind_id = $product_index_row['kind_id'];
        }

        //服务类商品判断
        $virtual = array();
        $product_row['virtual'] = array();

        if ($kind_id == StateCode::PRODUCT_KIND_FUWU)
        {
            $virtual['product_valid_period']     = i('product_valid_period', 1001)          ; //
            $virtual['product_validity_end']     = s('product_validity_end')               ; //
            $virtual['product_service_date_flag']       = i('product_service_date_flag')               ; //
            $virtual['product_service_contactor_flag']       = i('product_service_contactor_flag')               ; //

            if ($product_id)
            {
            }
            else
            {
                $virtual['product_valid_type']       = i('product_valid_type')               ; //
                $virtual['product_valid_refund_flag']       = i('product_valid_refund_flag')               ; //
            }

            $product_row['virtual'] = $virtual;
        }

        //权限判断
        $flag = false;

        if ($store_id)
        {

            $temp_row = $this->productBaseModel->getOne($product_id);

            if ($temp_row)
            {
                if (Zero_Perm::checkDataRights($store_id, $temp_row, 'store_id'))
                {

                }
                else
                {
                    throw new Exception(__('无操作权限！'));
                }
            }


            //权限判断
            $this->productBaseModel->sql->startTransactionDb();
            $flag = $this->productBaseModel->saveJDProduct($product_row);


            if ($flag && $this->productBaseModel->sql->commitDb())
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

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data_rs = $product_row['base'];
        $data_rs['product_id'] = $flag;
        $this->render('default', $data_rs, $msg, $status);
    }


    /**
     * 京东余额变动明细
     */
    public function balanceLists(){
        $data                           = array();
        $page                           = i('page', 1);  //当前页码
        $rows                           = i('rows', 20); //每页记录条数
        $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
        $token                          = $Jingdong_ConfigModel->getAccessToken();
        $user_id = Zero_Perm::getUserId();
        if(Zero_Api_Controller::getPlantformRole() || $user_id){
            $detail = JD::getBalanceDetail($token, '', $page, $rows);

            $data['items']    = $detail['data'];
            $data['page']     = $detail['pageNo'];
            $data['records']  = $detail['total'];
            $data['total']    = $detail['pageCount'];
        }
        $this->render('default', $data);

    }

    public function importJdToStoreCopy()
    {
        $store_id = i('store_id');

        $sku_ids = s('sku_ids');
        $sku_ids = explode(',',$sku_ids);
        if(count($sku_ids)>100){
            throw new Exception('每次不能超过100个');
        }

        //获取状态为允许导入的京东商品
        $jdcnf['automatic_import']=1;

        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $Product_BaseModel     = Product_BaseModel::getInstance();

        //获取总共有多少条记录---------------------start
        $sql = "select count(sku_id) as counts from shop_product_jingdong where automatic_import=1";

        $numbers = $Product_JingDongModel->getRows($sql);
        $numbers = (int)$numbers['counts'];

        $order_row = array();
        //获取总共有多少条记录---------------end

        $res_jd = $Product_JingDongModel->find($jdcnf, $order_row, $page = 1,$numbers);

        //获取店铺的京东商品;
        $store_conf['is_jd']=2;
        $store_conf['store_id']=$store_id;

        //获取总共有多少条记录---------------------start
        $sql2 = "select count(sku_ids) as counts from shop_product_base where is_jd=2 and store_id={$store_id}";

        $numbers2 = $Product_BaseModel->getRows($sql2);
        $numbers2 = (int)$numbers2['counts'];

        $order_row = array();
        //获取总共有多少条记录---------------end
        $store_infos = $Product_BaseModel->find($store_conf, $order_row, $page = 1,$numbers2);



        $store_infos = array_values($store_infos);
        if($res_jd){
            //取两个数组的差集;
            $jd_sku_ids = array_column($res_jd,'sku_id');

            $store_product_ids = array_column($store_infos,'sku_ids');

            $result_sku_ids = array_diff($jd_sku_ids,$store_product_ids);

            if(empty(!$result_sku_ids)){
                $this->putMyStoreAutoImport($store_id,$result_sku_ids);
            }else{

                //throw new Exception('已经导入过了，无需重复导入');
            }


        }else{
            $msg='请先设置自动导入的商品';
            $status =250;
        }
        $data = array($store_id);
        $this->render('default', $data);
    }
    //一键导入京东商品
    public function importJdToStore()
    {
        $store_id = i('store_id');

        $sku_ids = s('sku_ids');
        $sku_ids = explode(',',$sku_ids);
        if(count($sku_ids)>100){
            throw new Exception('每次不能超过100个');
        }


        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $Product_BaseModel     = Product_BaseModel::getInstance();


        //获取店铺的京东商品;
        $store_conf['is_jd']=2;
        $store_conf['store_id']=$store_id;

        //获取总共有多少条记录---------------------start
        $sql2 = "select count(sku_ids) as counts from shop_product_base where is_jd=2 and store_id={$store_id}";

        $numbers2 = $Product_BaseModel->getRows($sql2);
        $numbers2 = (int)$numbers2['counts'];

        $order_row = array();
        //获取总共有多少条记录---------------end
        $store_infos = $Product_BaseModel->find($store_conf, $order_row, $page = 1,$numbers2);



        $store_infos = array_values($store_infos);
        if(1){
            //取两个数组的差集;
            $jd_sku_ids = $sku_ids;

            $store_product_ids = array_column($store_infos,'sku_ids');

            $result_sku_ids = array_diff($jd_sku_ids,$store_product_ids);

            if(empty(!$result_sku_ids)){
                $this->putMyStoreAutoImport($store_id,$result_sku_ids);
            }else{
                throw new Exception('已经导入过了，无需重复导入');
            }


        }else{
            $msg='请先设置自动导入的商品';
            $status =250;
        }
        $msg='success';
        $status =200;
        $data = array($store_id);

        $this->render('default', $data,$msg, $status);
    }




    /**
     * 商家选择平台商品池的商品 上架到自己的店铺
     */
    public function putMyStoreAutoImport($store_id,$sku_ids){

        $Product_JingDongModel = Product_JingDongModel::getInstance();

        //更新商品的价钱,有任务计划跑，这里就不跑了
        //$this->loop_jd_datas($sku_ids);


        $data     = array();
        $status   = 200;
        $msg      = __('导入成功');

        $store_id = $store_id;

        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $Product_BaseModel     = Product_BaseModel::getInstance();
        if($store_id){
            $sku_ids = $sku_ids;
            if($sku_ids){
                $column_row     = array();
                $this->loop_jd_datas_all($sku_ids,$store_id);

            }
        }

        $this->render('default',$data, $msg, $status);
    }



    /**
     * 修改商品基础-SPU
     *
     * @access public
     */
    public function saveProductAutoImport($base_row = array(),$store_id)
    {

        $store_id = $store_id;
        if (!$store_id)
        {
            throw new Exception(__('错误的店铺ID'));
        }


        $product_image = $base_row['base']['product_image'];

        $product_video = "" ;
        $product_video_cover = "";
        if(r("product_video")){
            $product_video       = implode("",r("product_video")) ; // 视频地址，暂时定义为数据，防止上传多个视频 . 目前是一个视频
            $product_video_cover = implode("",r("product_video_cover")) ;
        }

        // 验证一下数据信息


        if($base_row['base']['product_name']){

        }else{

            $data = array();
            $msg = "产品名称不能为空" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }

        if($base_row['index']['kind_id']){

        }else{

            $data = array();
            $msg = "请选择商品类型" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);

        }


        $fixfreightfee = 0;
        if($fixfreightfee >=0){

        }else{

            $data = array();
            $msg = "固定运费信息错误" ;
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }



        $store_row = Store_BaseModel::getInstance()->getOne($store_id);

        //todo Base
        $base['sku_ids']              = $base_row['base']['sku_ids'];  //
        $base['is_jd']                = $base_row['base']['is_jd'];  //
        $base['product_image']        = $base_row['base']['product_image'] ;  //
        $base['product_image_other']  = $base_row['base']['product_image_other'] ;  //
        $base['product_name']         = $base_row['base']['product_name'] ;  //
        $base['product_unit_price']         = $base_row['base']['product_unit_price'] ;  //
        $base['product_cost_price']         = $base_row['base']['product_cost_price'] ;  //
        $base['product_market_price']         = $base_row['base']['product_market_price'] ;  //
        $base['product_id']           = s('product_id'); // 产品id
        $base['store_id']             = $store_id; // 店铺id
        $base['store_name']           = $store_row['store_name']; // 店铺名称
        $base['transport_type']       = 1 ;  // 运费方式 1 固定运费 2 运费模板
        $base['fixfreightfee']        = 0 ; // 固定运费的费用信息
        $base['transport_type_id']    = 0 ; // 选择售卖区域:完成售卖区域及运费设置
        $base['unit_id']              = i('unit_id'); // 单位id
        $base['product_state_id']     = i('product_state_id', StateCode::PRODUCT_STATE_NORMAL); // 商品状态(LIST):1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
        $base['product_sale_time']    = $base['product_state_id'] == StateCode::PRODUCT_STATE_OFF_THE_SHELF ? s('product_sale_time', get_datetime()) : get_datetime(); // 上架时间:预设上架时间,可以动态修正状态
        $base['product_type']        = $store_row['store_type'] ? $store_row['store_type'] : 1001;
//        if( i('product_is_behalf_delivery') ){
//            $base['product_is_behalf_delivery'] = i('product_is_behalf_delivery'); //支持代发货
//        }
        $colorimg = r("colorimg") ;  // 规格图片信息 编辑商品使用
        if($colorimg){
            $base['colorimg'] = r("colorimg") ;
        }else{
            $base['colorimg'] = array() ;
        }
        $base['buynow']         = s('buynow'); // 立即购买按钮 1001   1002
        if($base['buynow'] == "1001"){
            $base['buynowname']         = "" ; // 自定义立即购买文字
        }else{
            $base['buynowname']         = s('buynowname'); // 自定义立即购买文字
        }
        $base['province']         = s('province'); // 发货地址的省
        $base['city']             = s('city'); // 发货地址的市
        $base['area']             = s('area'); // 发货地址的区域
        $base['provinceId']       = s('provinceId');
        $base['cityId']           = s('cityId');
        $base['areaId']           = s('areaId');
        $base['product_video']    = $product_video;  //商品视频
        $base['product_video_cover'] = $product_video_cover;  //商品视频
        $product_row['product_id'] = $base['product_id'];
        $product_row['base'] = $base;
        //todo base END



        $product_id  = $base['product_id'];
        $category_id = i('category_id');

        unset($base['product_id']);


        $product_assist_data = array();

        //product_assist
        if ($assist_option = r('assist_option'))
        {

            $product_row['product_assist'] = array();
            foreach ($assist_option as $assist_id=>$assist_item_id)
            {
                $product_assist_index = array();
                $product_assist_index['product_assist_index_id'] = sprintf('%d-%d', $product_row['product_id'], $assist_id);
                $product_assist_index['product_id'] = $product_row['product_id'];
                $product_assist_index['assist_id'] = $assist_id;
                $product_assist_index['assist_item_id'] = $assist_item_id;

                $product_row['product_assist'][] = $product_assist_index;

                $product_assist_data[] = is_array($assist_item_id) ? implode(',', $assist_item_id) : $assist_item_id;
            }
        }



        // 产品标签
        // 自定义产品标签
        $product_tags = array();
        $protag = r('pro_tag')  ;
        if($protag){
            // 去掉空格的问题
            $protag = array_filter($protag) ;
            $product_tags = array_values($protag);
        }


        //新增
        $index['product_id']             = s('product_id')                 ; // 产品id:定为SPU编号
        $index['product_name']           = $base_row['base']['product_name']               ; // 产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
        $index['product_name_index']     = $base_row['base']['product_name']         ; // 名称索引关键字(DOT)
        $index['store_id']               = $store_id                   ; // 店铺id
        $index['store_is_open']          = i('store_is_open', 1)              ; // 店铺状态:0-关闭;  1-运营中商品是否可用，需要判断该商品店铺状态 冗余列表检索使用
        $index['store_category_ids']      = s('store_category_ids', 0)             ; // 店铺分类id(DOT)
        $index['store_product_cat_id']      = i('store_product_cat_id')  ;  // 店铺分类
        $index['category_id']            = $base_row['index']['category_id']                ; // 商品分类
        $index['category_ids']           = $base_row['index']['category_ids']               ; // 商品分类Id(DOT)

        //绑定商品的店铺分类
        $index['store_product_cat_id']            = $base_row['index']['category_id']                ; // 商品分类
        $index['store_category_ids']              = $base_row['index']['category_ids']               ; // 商品分类Id(DOT)


        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
        $category_row = $Base_ProductCategoryModel->getOne($category_id);
        $type_id = $category_row['type_id'];

        $index['type_id']                = $type_id                             ; // 类型id:冗余检索
        $index['product_quantity']       = i('product_quantity', 50)           ; // 商品库存:冗余计算
        $index['product_warn_quantity']  = i('product_warn_quantity', 50)      ; // 预警数量
        $index['brand_id']               = i('brand_id')                   ; // 品牌id
        $index['product_service_type_ids'] = s('product_service_type_ids')   ; // 售后服务(DOT)

        //$index['product_state_id']       = i('product_state_id')           ; // 商品状态:1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
        //$index['product_verify_id']      = i('product_verify_id')          ; // 商品审核:3001-审核通过;3002-审核中;3000-审核未通过

        $index['product_is_invoices']    = i('product_is_invoices')        ; // 是否开具增值税发票: 1-是; 0-否
        $index['product_is_return']      = i('product_is_return')          ; // 是否允许退换货: 1-是; 0-否
        $index['product_is_recommend']   = i('product_is_recommend')       ; // 商品推荐:1-是; 0-否
        $index['product_stock_status']   = i('product_stock_status')       ; // 缺货状态:0-有现货;1-预售商品;2-缺货;3-2至3天
        $index['kind_id']                = $base_row['index']['kind_id']                    ; // 商品种类:1201-实物;1202-虚拟
        $index['activity_type_ids']      = s('activity_type_ids')          ; // 参与活动(DOT)
        $index['contract_type_ids']      = s('contract_type_ids')              ; // 消费者保障(DOT):由店铺映射到商品
        $index['product_assist_data']    = $product_assist_data        ; // 辅助属性值列(DOT):assist_item_id每个都不用 , setFilter(tagid, array(2,3,4));是表示含有标签值2,3,4中的任意一个即符合筛选，这里是or关系。 setFilter(‘tagid’, array(2)); setFilter(‘tagid’, array(3)); 形成and关系| msyql where FIND_IN_SET('1', product_assist_data)

        $index['product_unit_price']     = $base_row['base']['product_unit_price']         ; // 商品单价
        $index['product_sale_num']       = i('product_sale_num')           ; // 销售量
        $index['product_favorite_num']   = i('product_favorite_num')       ; // 收藏数量人气
        $index['product_sale_district_ids'] = s('product_sale_district_ids')  ; // 销售区域(DOT): district_id0为不限制查询带入条件
        $index['product_region_district_ids'] = s('product_region_district_ids'); // 所属区域(DOT): 商品所属分站根据省市区街道分割
        $index['product_freight']        = f('product_freight')            ; // 运费:包邮为0，检索使用
        $index['product_evaluation_num']    = i('product_evaluation_num')        ; // 评价次数
        $index['product_tags']           = $product_tags               ; // 商品标签(DOT)
        $index['product_type']           = $base['product_type']           ; // 商品类型
        $index['product_is_behalf_delivery'] = i('product_is_behalf_delivery',0);//支持代发货
        $product_row['index'] = $index;



        $product_row['index']['product_assist_data']           = $product_assist_data               ;

        /*
        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_region_district_ids'] = s('product_region_district_ids'); // 商品所在地(DOT): 商品所属分站根据省市区街道分割
        $data['product_region']         = s('product_region')             ; // 商品所在地-区域-省 市 区
        $data['product_is_lock']        = i('product_is_lock')            ; // 是否锁定(ENUM):0-未锁定; 1-锁定,参加团购的商品不予许修改
        $data['product_verify_remark']  = s('product_verify_remark')      ; // 审核原因
        $data['product_state_remark']   = s('product_state_remark')       ; // 违规原因
        $data['product_edit_time']      = s('product_edit_time')          ; // 编辑时间
        */

        $data['product_id']             = s('product_id')                 ; // 产品id
        $data['product_edit_time']      = get_datetime()          ; // 编辑时间
        $product_row['data'] = $data;


        $detail['product_id']             = s('product_id')                 ; // 产品id-定为SPU编号
        $detail['product_detail']         = $base_row['base']['product_detail']             ; // 商品描述
        $detail['product_param']         = s('product_param')               ; // 规格参数
        $detail['product_service']         = s('product_service')               ; // 售后服务
        $detail['product_meta_title']     = s('product_meta_title')         ; // Meta Tag 标题
        $detail['product_meta_description'] = s('product_meta_description')   ; // Meta Tag 描述
        $detail['product_meta_keyword']   = s('product_meta_keyword')       ; // Meta Tag 关键字
        $detail['product_tags']           = $product_tags                 ; // 商品标签(DOT)

        $product_row['detail'] = $detail;

        $info['product_id']             = s('product_id')                 ; // 产品id
        $info['product_number']         = s('product_number')             ; // SPU商家编码:货号
        $info['product_barcode']        = s('product_barcode')            ; // 商品条形码
        $info['product_model']          = s('product_model')              ; // 商品型号
        $info['product_assist']         = s('product_assist')             ; // 属性(JSON) - 辅助属性及VAL
        $info['product_spec']           = s('product_spec')               ; // 规格(JSON)-规格、规格值、goods_id  规格不需要全选就可以添加对应数据
        $info['unit_length_id']         = i('unit_length_id')             ; // 长度单位
        $info['unit_weight_id']         = i('unit_weight_id')             ; // 重量单位
        $info['product_weight']         = f('product_weight')             ; // 商品重量
        $info['product_cubage']         = s('product_cubage')             ; // 尺寸长 x 宽 x 高(DOT):商品体积
        // $info['product_length']         = i('product_length')             ; //长度
        // $info['product_width']          = i('product_width')              ; //宽度
        // $info['product_height']         = i('product_height')             ; //高度
        $info['product_subtract']       = i('product_subtract')           ; // 扣减库存
        $info['unit_type_id']           = i('unit_type_id')               ; // 计量单位
        $info['tax_class_id']           = i('tax_class_id')               ; // 商品税别:商品税率可以按照商品分类来设置
        $info['product_buy_limit']      = i('product_buy_limit')          ; // 每人限购
        $info['product_user_level_discount'] = i('product_user_level_discount'); // 参加会员等级折扣
        $info['product_shop_card_discount']  = i('product_shop_card_discount') ; // 参加店铺发放的会员卡折扣

        $product_row['info'] = $info;



        $items['item_id']                = s('item_id')                    ; // 商品id-SKU编号
        $items['item_name']              = ''                  ; // 副标题(DOT):SKU名称
        $items['product_id']             = s('product_id')                 ; // 产品id
        $items['color_id']               = 0                   ; // 颜色SKU，规格值
        $items['item_is_default']        = 0            ; // 是否为默认展示的商品-列表页展示，必须为item_enable
        $items['item_number']            = ''                ; // SKU商家编码:SKU商家编码为非必填项，若不填写，系统会自动生成一个SKU商家编码。
        $items['item_barcode']           = ''               ; // 条形码
        $items['item_cost_price']        = $base_row['base']['product_cost_price']            ; // 成本价
        $items['item_unit_price']        = $base_row['base']['product_unit_price']            ; // 商品价格
        $items['item_market_price']      = $base_row['base']['product_market_price']          ; // 市场价
        $items['item_quantity']          = i('item_quantity', 100)              ; // 商品库存
        $items['item_warn_quantity']     = i('item_warn_quantity', 50)         ; // 库存预警值
        $items['item_spec']              = '{}'                 ; // 商品规格序列化 {spec_id:spec_item_id, spec_id:spec_item_id, spec_id:spec_item_id}
        $items['item_enable']            = 1001               ; // 是否启用:0-下架;1-下架

        $product_row['items'][] = $items;



        $product_row['image'] = decode_json(s('image', '{}'));
        //$product_row['image'] = array();

        $buildin_spec_id = 0;


        //预先获取所有sku的规格。
        $spec_img_flag = false;

        //根据第一个数据，获取规格信息
        if ($product_row['items'][0]['item_spec'])
        {
            $spec_ids = array_keys($product_row['items'][0]['item_spec']);

            //判断是否有图片规格
            $spec_rows = Base_ProductSpecModel::getInstance()->get($spec_ids);
            foreach ($spec_rows as $spec_row)
            {
                if ('image' == $spec_row['spec_format'])
                {
                    //存在图片规格
                    $spec_img_flag = true;
                    $buildin_spec_id = $spec_row['spec_id'];
                }
            }
        }




        // 产品图片，第一个版本一个，以后再扩展
        $proimgList = r("proimg") ;


        foreach ($product_row['items'] as $id=>$item)
        {

            // 产品的图片 item
            $product_row['items'][$id]["proimg"] = "" ;
            $proimg = isset($proimgList[$id + 1]) ? $proimgList[$id + 1] : array() ;
            if($proimg){
                $product_row['items'][$id]["proimg"]  = implode(",",$proimg);
            }

            //存在图片规格
            if ($spec_img_flag)
            {
                $color_id = $item['item_spec'][$buildin_spec_id]['item']['id'];


                // 获取规格图片值

                $product_row['image'][$color_id]['product_id']             = $product_id                     ; // 产品di
                $product_row['image'][$color_id]['store_id']               = $store_id              ; // 店铺id
                $product_row['image'][$color_id]['color_id']               = $color_id                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
                $product_row['image'][$color_id]['color_name']             = $item['item_spec'][$buildin_spec_id]['item']['name']              ; // 规格值

                //修改color_id - 前端传入， 临时修正。
                $product_row['items'][$id]['color_id'] = $color_id;
                //$product_row['items'][$id]['item_enable'] = 1;


                //item_is_default 不准确
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                //
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image        ; // 商品主图
                }

                if($product_row['items'][$id]["proimg"]){
                    $product_row['image'][$color_id]['item_image_other'][] = $proimg[0] ; // 商品主图
                }


                if (isset( $base['colorimg'][$buildin_spec_id][$color_id] ))
                {
                    $product_row['image'][$color_id]['item_image_default']     = @$base['colorimg'][$buildin_spec_id][$color_id];
                }

            }
            else
            {
                //修改color_id - 前端传入， 临时修正。

                $color_id = 0;
                $product_row['items'][$id]['color_id'] = $color_id;
                //$product_row['items'][$id]['item_enable'] = 1;


                //item_is_default 不准确
                if (!isset($product_row['image'][$color_id]['item_default_id']))
                {
                    $product_row['items'][$id]['item_is_default'] = 1;
                    $product_row['image'][$color_id]['item_default_id'] = 1;
                }
                else
                {
                    $product_row['items'][$id]['item_is_default'] = 0;
                }

                //如果为设置图片，使用主图设置默认一个
                if (!isset($product_row['image'][$color_id]['item_image_other']))
                {
                    $product_row['image'][$color_id]['item_image_other'][]     = $product_image         ; // 商品主图
                }


                if (true)
                {
                    $product_row['image'][$color_id]['item_image_default']     = $product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
                }
            }

            // if( !$item['item_unit_price'] || $item['item_unit_price'] < 0 ){
            //     throw new Exception(__('商品价格有误！'));
            // }

            // //最高零售价 最低零售及
            // if( $base['product_type'] == StateCode::PRODUCT_TYPE_SUPPLIER ){
            //     if( !$item['item_min_retail_price'] || $item['item_min_retail_price'] < 0 || $item['item_min_retail_price'] < $item['item_unit_price'] ){
            //         throw new Exception(__('商品最低零售价格有误！'));
            //     }

            //     if( !$item['item_max_retail_price'] || $item['item_max_retail_price'] < 0 || $item['item_max_retail_price'] < $item['item_unit_price'] || $item['item_max_retail_price'] < $item['item_min_retail_price'] ){
            //         throw new Exception(__('商品最高零售价格有误！'));
            //     }

            // }
        }


        //不存在内置图片规格
        if ($spec_img_flag)
        {
            //
            unset($product_row['image'][0]);
        }
        else
        {
            //删除错误临时数据
            foreach ($product_row['image'] as $spec_item_id=>$spec_image_row)
            {
                if ($spec_item_id)
                {
                    unset($product_row['image'][$spec_item_id]);
                }
            }


            /*
            $product_row['image'][0]['product_id']             = $product_id                     ; // 产品di
            $product_row['image'][0]['store_id']               = $store_id              ; // 店铺id
            $product_row['image'][0]['color_id']               = 0                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
            $product_row['image'][0]['color_name']             = ''              ; // 规格值

            //修改color_id - 前端传入， 临时修正。
            $product_row['items'][0]['color_id'] = 0;
            $product_row['items'][0]['item_enable'] = 1;
            $product_row['items'][0]['item_is_default'] = 1;


            if (true || !isset($product_row['image'][0]['item_image_other']))
            {
                $product_row['image'][0]['item_image_other'][]     = s('product_image')         ; // 商品主图
            }


            if (true || !isset($product_row['image'][0]['item_image_default']))
            {
                $product_row['image'][0]['item_image_default']     = $product_row['image'][0]['item_image_other'][0]         ; // 商品主图
            }
            */
        }

        $product_row['image'] = array_values($product_row['image']);

        /*
        $product_row['base'] = $base;
        $product_row['data'] = $data;
        $product_row['info'] = $info;
        $product_row['index'] = $index;
        $product_row['detail'] = $detail;
        $product_row['items'] = $items;
        $product_row['image'] = $image;
        */

        $kind_id = $base_row['index']['kind_id'];

        //修改， 根据商品获取
        if (!$kind_id)
        {
            $product_index_row = Product_IndexModel::getInstance()->getOne($product_id);
            $kind_id = $product_index_row['kind_id'];
        }

        //服务类商品判断
        $virtual = array();
        $product_row['virtual'] = array();

        if ($kind_id == StateCode::PRODUCT_KIND_FUWU)
        {
            $virtual['product_valid_period']     = i('product_valid_period', 1001)          ; //
            $virtual['product_validity_end']     = s('product_validity_end')               ; //
            $virtual['product_service_date_flag']       = i('product_service_date_flag')               ; //
            $virtual['product_service_contactor_flag']       = i('product_service_contactor_flag')               ; //

            if ($product_id)
            {
            }
            else
            {
                $virtual['product_valid_type']       = i('product_valid_type')               ; //
                $virtual['product_valid_refund_flag']       = i('product_valid_refund_flag')               ; //
            }

            $product_row['virtual'] = $virtual;
        }

        //权限判断
        $flag = false;

        if ($store_id)
        {

            $temp_row = $this->productBaseModel->getOne($product_id);

            if ($temp_row)
            {
                if (Zero_Perm::checkDataRights($store_id, $temp_row, 'store_id'))
                {

                }
                else
                {
                    throw new Exception(__('无操作权限！'));
                }
            }


            //权限判断
            $this->productBaseModel->sql->startTransactionDb();
            $flag = $this->productBaseModel->saveJDProduct($product_row);


            if ($flag && $this->productBaseModel->sql->commitDb())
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

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data_rs = $product_row['base'];
        $data_rs['product_id'] = $flag;
        $this->render('default', $data_rs, $msg, $status);
    }


    //添加店铺分类
    public function addStoreCategory($category,$store_id=0)
    {
        if(!$store_id){
            $store_id = Zero_Perm::getStoreId();
            if(!$store_id){
                throw new Exception('没有此店铺');
            }
        }

        $Product_JingDongModel = Product_JingDongModel::getInstance();

        $result = $Product_JingDongModel->ImportStoreCategroy($store_id,$category);
        return $result;
    }

    public function testmessage()
    {
        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $datas = Product_JingDongModel::getInstance()->productMessagePrice();

        if(!empty($datas)){
            //更新价格到本地的京东商品池；price  Jdprice
            $res = $Product_JingDongModel->getPriceChange($datas);
            if($res){
                $Product_JingDongModel->delJdmessage($datas);
            }
            //执行成功，将ID推动给jD,删除此消息；

            //15分钟执行一次；
        }
    }


    //核查价格接口
    public function check_one_jd_price()
    {
        $sku = s('sku');
        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $skus[]=$sku;


        $Product_JingDongModel->getPriceTest($skus);

    }

    //查询运费
    public function get_order_yun()
    {
        $Product_JingDongModel = Product_JingDongModel::getInstance();

        $dressDetail = "江苏省/常州市/新北区 荣盛锦绣天地19-11号商铺";
        $JDdress      = JD::getJDAddressFromAddress($dressDetail);

        $JdSkuInfos[] = array(
            'skuId'=>100003881618,
            'num'=>1
        );

        $res = $Product_JingDongModel->getProductOrderFreight($JdSkuInfos,101,$JDdress['provinceId'],$JDdress['cityId'],$JDdress['countyId'],$JDdress['townId']);

        var_dump($res);die;
    }

    //测试确认收货扣款问题
    public function test_receive()
    {

        $order_id ='DD-20200911-0006';
        $Order_ThirdModel = Order_ThirdModel::getInstance();
        $flag = $Order_ThirdModel->JDpriceDifferenceToStore($order_id);
        var_dump($flag);die;
        //
    }

    //循环执行函数，防止PHP超时导致出现问题
    public function loop_jd_datas($sku_ids)
    {
        $Product_JingDongModel = Product_JingDongModel::getInstance();
        set_time_limit(0);
        ob_end_clean();
        ob_implicit_flush();
        header('X-Accel-Buffering: no');

        foreach($sku_ids as $val){
            $sql = "select *  from shop_product_jingdong where sku_id in ({$val}) ";
            $result_jd = $Product_JingDongModel->getAll($sql);
            //更新商品的价钱
            $res_count = $this->count_jd_price($result_jd);
            sleep(10);
        }
    }


    //循环执行函数2，导入商品到店铺并增加分类
    public function loop_jd_datas_all($sku_ids,$store_id)
    {


        $Product_JingDongModel = Product_JingDongModel::getInstance();
        set_time_limit(0);
        ob_end_clean();
        ob_implicit_flush();
        header('X-Accel-Buffering: no');
        $ids_box = array();
        foreach ($sku_ids as $key=>$suk_id){
            $jingdong_row = $Product_JingDongModel->getOne($suk_id);
            $category     = explode(';', $jingdong_row['category']);
            $category_id  = $category[2];

            /*导入京东商品的时候，同时添加对应的分类到店铺*/
            $res_category = $this->addStoreCategory($category,$store_id);
            if(!$res_category){
                throw new Exception('添加分类出错');
            }

            $base_row     = array();
            //base
            $base_row['base']['product_name']        = $jingdong_row['name'];       //商品名称
            $base_row['base']['product_unit_price']  = $jingdong_row['product_unit_price'];    //商品价格

            $base_row['base']['product_market_price']  = $jingdong_row['jdPrice'];    //商品价格
            $base_row['base']['product_cost_price']  = 0.00;      //成本价
            $base_row['base']['product_image']       = $jingdong_row['imagePath'];  //
            $base_row['base']['product_image_other'] = $jingdong_row['imagePath'];  //
            $base_row['base']['product_detail']      = $jingdong_row['introduction'];  //
            $base_row['base']['sku_ids']             = $suk_id;  //
            $base_row['base']['is_jd']               = 2;  //

            //index
            $base_row['index']['category_id']       = $category_id;
            $base_row['index']['category_ids']      = implode(',', $category);
            $base_row['index']['kind_id']           = 1201;                             // 商品种类:1201-实物;1202-虚拟

            $state = $Product_JingDongModel->getProductState($suk_id);

            if($state){

                $this->saveProductAutoImport($base_row,$store_id);
            }else{
                $data     = array();
                $status   = 250;
                $msg = $jingdong_row['name'] . '已下架，请重新选择！';
                return $this->render('default',$data, $msg, $status);
            }

            //等待10s继续执行
            sleep(2);
            ob_flush();
            flush();
        }
        return true;
    }


    public function test_time_for()
    {
        set_time_limit(0);
        ob_end_clean();
        ob_implicit_flush();
        header('X-Accel-Buffering: no');
        for($i=0;$i<50;$i++){
            echo $i."<br>";
            sleep(3);
            ob_flush();
            flush();
        }
        die;
    }



}
