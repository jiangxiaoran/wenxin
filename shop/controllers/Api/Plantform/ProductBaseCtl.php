F<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Plantform_ProductBaseCtl extends Api_Controller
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
        $this->productBaseModel = new Plantform_ProductBaseModel();
        $this->productIndexModel = new Plantform_ProductIndexModel();
    }
    /**
     * 商品库列表
     *
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = ["product_id"=>"DESC"];

        $cond_row = array();
        if (!Zero_Api_Controller::getPlantformRole()){
            $cond_row = array('product_state_id'=>'1001');
        }

        if (request_int('product_id'))
        {
            $cond_row['product_id'] = request_int('product_id');
        }

        if ($product_name = trim(request_string('product_name', s('search_key'))))
        {
            $cond_row['product_name:LIKE'] =  '%' . $product_name . '%';
        }

        $data = $this->productIndexModel->getLists($cond_row, $sort, $page, $rows);
        if ($data['items'])
        {
            $data['items'] = array_values($this->productBaseModel->getProduct(array_column_unique($data['items'], 'product_id')));
        }

        foreach ($data['items'] as $key=>$val)
        {
            for($i=0;$i<count($val['product_tags']);$i++)
            {
                if($val['product_tags'][$i]=='1401')
                {
                    $data['items'][$key]['product_tags'][$i]="新品上架";
                }elseif ($val['product_tags'][$i]=='1402')
                {
                    $data['items'][$key]['product_tags'][$i]="热卖推荐";
                }elseif ($val['product_tags'][$i]=='1403')
                {
                    $data['items'][$key]['product_tags'][$i]="清仓优惠";
                }
            }
        }
        foreach ($data['items'] as $key=> $val )
        {
            $data['items'][$key]['product_tags']=implode(',', $data['items'][$key]['product_tags']);

        }

        $this->render('default', $data);
    }
    /**
     * 商品库列表
     *
     * @access public
     */
    public function storeLists()
    {
        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = ["product_id"=>"DESC"];
        $store_id =i('store_id');

        if(!$store_id){
            throw new Exception('缺少店铺编号');
        }
        $product_base_lists=Product_BaseModel::getInstance()->find(array('store_id'=>$store_id,'product_parent_id:!='=>0),array('product_id'=>'desc'),1,5000);
        $column=array();
        $column['product_id']=array_column_unique($product_base_lists,'product_id');
        $data=Product_ItemModel::getInstance()->getLists($column,array('item_id'=>'desc'));
        //存在product_id,但是item没有就删了
        if (count($column['product_id'])>0  &&  count($data['items'])==0){
            foreach($column['product_id'] as $k=>$value){
                $flag[] =Product_BaseModel::getInstance()->removeProduct($value);
            }
            Zero_Log::log("product_id=" . json_encode($column['product_id']), '33333333333333', Zero_Log::INFO);
        }
        foreach($data['items'] as $key=>$val){
            $data['items'][$key]['product_name']=$product_base_lists[$val['product_id']]['product_name'].implode(',',$val['item_name']);
            $data['items'][$key]['product_image']=$product_base_lists[$val['product_id']]['product_image'];
        }
        $this->render('default', $data);
    }

    /**
     * manage方法用到
     *
     * @access public
     */
    public function info()
    {
        $data = array();
        $store_id = 0;
        //所属分类
        $category_id             = i('category_id', 0)                 ; // 产品分类
        $product_id             = i('product_id')                 ; // 产品id
        //是否编辑
        if ($product_id)
        {
            //权限判断
            if (Zero_Api_Controller::getPlantformRole())
            {
                $rows = $this->productBaseModel->getProductInfo($product_id);
                if ($rows)
                {
                    $data['product_id'] = $product_id;
                    $data['product'] = $rows;
                    $category_id = $rows[$product_id]['category_id'];
                }
            }
            $store_id = $rows[$product_id]['store_id'];
            $brand_id = $rows[$product_id]['brand_id'];
        }
        if ($category_id)
        {
            //根据分类获得商品规格及值
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['spec' ]= array_values($Base_ProductCategoryModel->getSepcByCategoryId($category_id, $store_id));

            //选中的规格规格及规格值
            $spec_row_checked = array();
            $spec_item_row_checked = array();
            //构造item-spec-item-uniqid
            $spec_item_uniqid_row = array();
            //辅助属性
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);
            if (isset($data['assist']))
            {
                foreach ($data['assist'] as $assist_id_tmp=>$assist_tmp)
                {
                    foreach ($data['assist'][$assist_id_tmp]['item'] as $assist_item_id=>$datum)
                    {
                        $data['assist'][$assist_id_tmp]['item'][$assist_item_id]['selected'] = false;
                    }
                }
            }
            /* @var $Product_AssistIndexModel Product_AssistIndexModel*/
            $Product_AssistIndexModel = Product_AssistIndexModel::getInstance();
            $product_assist_index_rows = $Product_AssistIndexModel->find(array('product_id'=>$product_id));
            foreach ($product_assist_index_rows as $product_assist_index_row)
            {
                $assist_id = $product_assist_index_row['assist_id'];
                if (isset($data['assist'][$assist_id]['item']))
                {
                    foreach ($data['assist'][$assist_id]['item'] as $assist_item_id=>$datum)
                    {
                        if (!in_array($data['assist'][$assist_id]['assist_format'], array('select','checkbox','radio')))
                        {
                            $data['assist'][$assist_id]['option_value'] = $product_assist_index_row['assist_item_id'][0];
                        }

                        if( !is_array( $product_assist_index_row['assist_item_id'] )){
                            $product_assist_index_row['assist_item_id'] = array($product_assist_index_row['assist_item_id']);
                        }
                        if (in_array($assist_item_id, $product_assist_index_row['assist_item_id']))
                        {
                            $data['assist'][$assist_id]['item'][$assist_item_id]['selected'] = true;
                        }
                        else
                        {
                            $data['assist'][$assist_id]['item'][$assist_item_id]['selected'] = false;
                        }
                    }
                }
            }
            $data['assist'] = array_values($data['assist']);
        }
        if ($category_id)
        {
            $data['brand'] = array();
            //读取品牌 brand_id
            $category_row = $Base_ProductCategoryModel->getOne($category_id);
            if ($category_row)
            {
                $type_id = $category_row['type_id'];
                $base_product_type_row = Base_ProductTypeModel::getInstance()->getOne($type_id);

                if ($type_brand_ids = $base_product_type_row['type_brand_ids'])
                {
                    $data['brand'] = Base_ProductBrandModel::getInstance()->get($type_brand_ids);

                    foreach ($data['brand'] as $bid=>$brand)
                    {
                        if ($bid == $brand_id)
                        {
                            $data['brand'][$bid]['selected'] = 1;
                        }
                    }
                }
            }
        }
        if (isset($data['product_id']) && isset($data['product'][$data['product_id']]))
        {
            $product_sepc = $data['product'][$product_id]['product_spec'];

            $spec_row_checked = array_column($product_sepc, 'id');

            $item_spec_rows = array_column($product_sepc, 'item');

            foreach ($item_spec_rows as $item_spec_row)
            {
                $spec_item_row_checked = array_merge($spec_item_row_checked, array_column($item_spec_row, 'id'));
            }

            foreach (@$data['product'][$product_id]['items'] as $item_row)
            {

                $item_spec_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                if( $item_spec_id_row ){
                    sort($item_spec_id_row);

                    $spec_item_uniqid = implode('-', $item_spec_id_row);
                } else {
                    $spec_item_uniqid = 0;
                }


                $spec_item_uniqid_row[$spec_item_uniqid] = $item_row;
            }
        }
        $data['category_id'] = $category_id;
        $data['spec_row_checked'] = $spec_row_checked;
        $data['spec_item_row_checked'] = $spec_item_row_checked;
        $data['spec_item_uniqid_row'] = $spec_item_uniqid_row;
        /* @var $Store_TransportTypeModel Store_TransportTypeModel */
        $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();
        $column_row = array();
        $column_row['store_id'] = $store_id;
        $data['transport_type'] = $Store_TransportTypeModel->find($column_row);
        //是否开启进销存管理库存
        $data['sc_is_enabled_invoicing'] = Store_ConfigModel::ifEnabledInvoicing($store_id);
        $data['store_id'] = $store_id;
        $this->render('default', $data);
    }
    /**
     * 修改商品基础-SPU
     *
     * @access public
     */
//    public function edit()
//    {
//        $store_id = Zero_Perm::getStoreId();
//        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
//        $base['product_id'] = s('product_id'); // 产品id
//        $base['product_id'] || $base['product_add_time'] = time(); // 产品添加时间
//        $base['product_name']           = s('product_name'); // 产品名称(in=>2,100)
//        $base['product_name_translate'] = s('product_name_translate'); // 产品名称翻译
//        $base['product_tips']           = s('product_tips'); // 商品卖点:商品广告词
//        $base['product_tips_translate'] = s('product_tips_translate'); // 商品卖点翻译内容
//        $base['store_id']             = $store_id; // 店铺id
//        $base['store_name']           = $store_row['store_name']; // 店铺名称
//        $base['product_market_price'] = f('product_market_price'); // 市场价
//        $base['product_unit_price']   = f('product_unit_price'); // 商品单价
//        $base['product_cost_price']   = f('product_cost_price'); // 成本价
//        $base['product_image']        = s('product_image'); // 商品主图
//        $base['product_image_other']  = r('product_image_other'); // 商品主图
//
//        $base['transport_type_id']    = i('transport_type_id'); // 选择售卖区域:完成售卖区域及运费设置
//        $base['product_seo_url']      = s('product_seo_url'); // 如果启用跳转页面
//        $base['layout_route_id']      = i('layout_route_id'); // 专题布局Id
//        $base['unit_id']              = i('unit_id'); // 单位id
//        //$base['product_verify_id']      = i('product_verify_id')          ; // 商品审核(LIST):3001-审核通过;3002-审核中;3000-审核未通过
//        $base['product_state_id']  = i('product_state_id', StateCode::PRODUCT_STATE_NORMAL); // 商品状态(LIST):1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
//        $base['product_sale_time'] = $base['product_state_id'] == StateCode::PRODUCT_STATE_OFF_THE_SHELF ? s('product_sale_time', get_datetime()) : get_datetime(); // 上架时间:预设上架时间,可以动态修正状态
//        $base['product_type'] = $store_row['store_type'] ? $store_row['store_type']:1001;
//        if( i('product_is_behalf_delivery') ){
//            $base['product_is_behalf_delivery'] = i('product_is_behalf_delivery'); //支持代发货
//        }
//        $base['product_video'] = s('product_video');  //商品视频
//        $base['product_video_cover'] = s('product_video_cover');  //商品视频
//        $product_row['product_id'] = $base['product_id'];
//        $product_row['base'] = $base;
//        $product_id  = $base['product_id'];
//        $category_id = i('category_id');
//        unset($base['product_id']);
//        $product_assist_data = array();
//        if ($assist_option = r('assist_option'))
//        {
//            $product_row['product_assist'] = array();
//            foreach ($assist_option as $assist_id=>$assist_item_id)
//            {
//                $product_assist_index = array();
//                $product_assist_index['product_assist_index_id'] = sprintf('%d-%d', $product_row['product_id'], $assist_id);
//                $product_assist_index['product_id'] = $product_row['product_id'];
//                $product_assist_index['assist_id'] = $assist_id;
//                $product_assist_index['assist_item_id'] = $assist_item_id;
//                $product_row['product_assist'][] = $product_assist_index;
//                $product_assist_data[] = is_array($assist_item_id) ? implode(',', $assist_item_id) : $assist_item_id;
//            }
//        }
//
//
//        if ($product_id)
//        {
//            //编辑
//            $index['product_name']            = s('product_name')                   ; // 品牌id
//            $index['store_category_ids']      = r('store_category_ids')          ; // 店铺分类id(DOT)
//            $index['product_tags']           = s('product_tags')               ; // 商品标签(DOT)
//            $index['brand_id']               = i('brand_id')                   ; // 品牌id
//            $product_row['index'] = $index;
//        }
//        else
//        {
//            //新增
//            $index['product_id']             = s('product_id')                 ; // 产品id:定为SPU编号
//            $index['product_name']           = s('product_name')               ; // 产品名称:店铺平台先在对用表中检索后通过id检索,检索使用
//            $index['product_name_index']     = s('product_name_index')         ; // 名称索引关键字(DOT)
//            $index['store_id']               = $store_id                   ; // 店铺id
//            $index['store_is_open']          = i('store_is_open')              ; // 店铺状态:0-关闭;  1-运营中商品是否可用，需要判断该商品店铺状态 冗余列表检索使用
//            $index['store_category_ids']      = r('store_category_ids')          ; // 店铺分类id(DOT)
//            $index['category_id']            = i('category_id')                ; // 商品分类
//            $index['category_ids']           = s('category_ids')               ; // 商品分类Id(DOT)
//
//            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
//            $category_row = $Base_ProductCategoryModel->getOne($category_id);
//            $type_id = $category_row['type_id'];
//
//            $index['type_id']                = $type_id                             ; // 类型id:冗余检索
//            $index['product_quantity']       = i('product_quantity')           ; // 商品库存:冗余计算
//            $index['product_warn_quantity']  = i('product_warn_quantity')      ; // 预警数量
//            $index['brand_id']               = i('brand_id')                   ; // 品牌id
//            $index['product_service_type_ids'] = s('product_service_type_ids')   ; // 售后服务(DOT)
//
//            //$index['product_state_id']       = i('product_state_id')           ; // 商品状态:1001-正常;1002-下架仓库中;1003-待审核; 1000-违规禁售
//            //$index['product_verify_id']      = i('product_verify_id')          ; // 商品审核:3001-审核通过;3002-审核中;3000-审核未通过
//
//            $index['product_is_invoices']    = i('product_is_invoices')        ; // 是否开具增值税发票: 1-是; 0-否
//            $index['product_is_return']      = i('product_is_return')          ; // 是否允许退换货: 1-是; 0-否
//            $index['product_is_recommend']   = i('product_is_recommend')       ; // 商品推荐:1-是; 0-否
//            $index['product_stock_status']   = i('product_stock_status')       ; // 缺货状态:0-有现货;1-预售商品;2-缺货;3-2至3天
//            $index['kind_id']                = i('kind_id')                    ; // 商品种类:1201-实物;1202-虚拟
//            $index['activity_type_ids']      = s('activity_type_ids')          ; // 参与活动(DOT)
//            $index['contract_type_ids']      = s('contract_type_ids')              ; // 消费者保障(DOT):由店铺映射到商品
//            $index['product_assist_data']    = $product_assist_data        ; // 辅助属性值列(DOT):assist_item_id每个都不用 , setFilter(tagid, array(2,3,4));是表示含有标签值2,3,4中的任意一个即符合筛选，这里是or关系。 setFilter(‘tagid’, array(2)); setFilter(‘tagid’, array(3)); 形成and关系| msyql where FIND_IN_SET('1', product_assist_data)
//
//            $index['product_unit_price']     = f('product_unit_price')         ; // 商品单价
//            $index['product_sale_num']       = i('product_sale_num')           ; // 销售量
//            $index['product_favorite_num']   = i('product_favorite_num')       ; // 收藏数量人气
//            $index['product_sale_district_ids'] = s('product_sale_district_ids')  ; // 销售区域(DOT): district_id0为不限制查询带入条件
//            $index['product_region_district_ids'] = s('product_region_district_ids'); // 所属区域(DOT): 商品所属分站根据省市区街道分割
//            $index['product_freight']        = f('product_freight')            ; // 运费:包邮为0，检索使用
//            $index['product_evaluation_num']    = i('product_evaluation_num')        ; // 评价次数
//            $index['product_tags']           = s('product_tags')               ; // 商品标签(DOT)
//            $index['product_type']           = $base['product_type']           ; // 商品类型
//            $index['product_is_behalf_delivery'] = i('product_is_behalf_delivery',0);//支持代发货
//            $product_row['index'] = $index;
//
//        }
//
//        $product_row['info'] = $info;
//        $product_row['items'] = decode_json(s('items', '{}'));
//        $product_row['image'] = decode_json(s('image', '{}'));
//        $buildin_spec_id = 0;
//        //预先获取所有sku的规格。
//        $spec_img_flag = false;
//        //根据第一个数据，获取规格信息
//        if ($product_row['items'][0]['item_spec'])
//        {
//            $spec_ids = array_keys($product_row['items'][0]['item_spec']);
//            //判断是否有图片规格
//            $spec_rows = Base_ProductSpecModel::getInstance()->get($spec_ids);
//            foreach ($spec_rows as $spec_row)
//            {
//                if ('image' == $spec_row['spec_format'])
//                {
//                    //存在图片规格
//                    $spec_img_flag = true;
//                    $buildin_spec_id = $spec_row['spec_id'];
//                }
//            }
//        }
//
//        foreach ($product_row['items'] as $id=>$item)
//        {
//            //存在图片规格
//            if ($spec_img_flag)
//            {
//                $color_id = $item['item_spec'][$buildin_spec_id]['item']['id'];
//
//                $product_row['image'][$color_id]['product_id']             = $product_id                     ; // 产品di
//                $product_row['image'][$color_id]['store_id']               = $store_id              ; // 店铺id
//                $product_row['image'][$color_id]['color_id']               = $color_id                ; // 系统默认颜色规格Id/spec_item_id, 如果没有则一条记录为0
//                $product_row['image'][$color_id]['color_name']             = $item['item_spec'][$buildin_spec_id]['item']['name']              ; // 规格值
//                //修改color_id - 前端传入， 临时修正。
//                $product_row['items'][$id]['color_id'] = $color_id;
//                //item_is_default 不准确
//                if (!isset($product_row['image'][$color_id]['item_default_id']))
//                {
//                    $product_row['items'][$id]['item_is_default'] = 1;
//                    $product_row['image'][$color_id]['item_default_id'] = 1;
//                }
//                else
//                {
//                    $product_row['items'][$id]['item_is_default'] = 0;
//                }
//
//                //如果为设置图片，使用主图设置默认一个
//                if (!isset($product_row['image'][$color_id]['item_image_other']))
//                {
//                    $product_row['image'][$color_id]['item_image_other'][]     = s('product_image')         ; // 商品主图
//                }
//                if (isset($product_row['image'][$color_id]['item_image_other'][0]))
//                {
//                    $product_row['image'][$color_id]['item_image_default']     = @$product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
//                }
//            } else {
//                //修改color_id - 前端传入， 临时修正。
//                $color_id = 0;
//                $product_row['items'][$id]['color_id'] = $color_id;
//                //item_is_default 不准确
//                if (!isset($product_row['image'][$color_id]['item_default_id']))
//                {
//                    $product_row['items'][$id]['item_is_default'] = 1;
//                    $product_row['image'][$color_id]['item_default_id'] = 1;
//                } else {
//                    $product_row['items'][$id]['item_is_default'] = 0;
//                }
//
//                //如果为设置图片，使用主图设置默认一个
//                if (!isset($product_row['image'][$color_id]['item_image_other']))
//                {
//                    $product_row['image'][$color_id]['item_image_other'][]     = s('product_image')         ; // 商品主图
//                }
//                $product_row['image'][$color_id]['item_image_default']     = $product_row['image'][$color_id]['item_image_other'][0]         ; // 商品主图
//            }
//        }
//
//
//        //不存在内置图片规格
//        if ($spec_img_flag)
//        {
//            unset($product_row['image'][0]);
//        } else {
//            //删除错误临时数据
//            foreach ($product_row['image'] as $spec_item_id=>$spec_image_row)
//            {
//                if ($spec_item_id)
//                {
//                    unset($product_row['image'][$spec_item_id]);
//                }
//            }
//        }
//
//        $product_row['image'] = array_values($product_row['image']);
//        $kind_id = i('kind_id');
//
//        //修改， 根据商品获取
//        if (!$kind_id)
//        {
//            $product_index_row = Product_IndexModel::getInstance()->getOne($product_id);
//            $kind_id = $product_index_row['kind_id'];
//        }
//
//        //服务类商品判断
//        $virtual = array();
//        $product_row['virtual'] = array();
//        if ($kind_id == StateCode::PRODUCT_KIND_FUWU)
//        {
//            $virtual['product_valid_period']     = i('product_valid_period', 1001); //
//            $virtual['product_validity_end']     = s('product_validity_end')               ; //
//            $virtual['product_service_date_flag']       = i('product_service_date_flag'); //
//            $virtual['product_service_contactor_flag']       = i('product_service_contactor_flag'); //
//            if ($product_id)
//            {
//            }
//            else
//            {
//                $virtual['product_valid_type']       = i('product_valid_type')               ; //
//                $virtual['product_valid_refund_flag']       = i('product_valid_refund_flag')               ; //
//            }
//
//            $product_row['virtual'] = $virtual;
//        }
//
//        //权限判断
//        $flag = false;
//
//        if ($store_id)
//        {
//
//            $temp_row = $this->productBaseModel->getOne($product_id);
//
//            if ($temp_row)
//            {
//                if (Zero_Perm::checkDataRights($store_id, $temp_row, 'store_id'))
//                {
//
//                }
//                else
//                {
//                    throw new Exception(__('无操作权限！'));
//                }
//            }
//
//            //权限判断
//            $this->productBaseModel->sql->startTransactionDb();
//            $flag = $this->productBaseModel->saveProduct($product_row);
//
//            if ($flag && $this->productBaseModel->sql->commitDb())
//            {
//                $msg = __('操作成功');
//                $status = 200;
//            }
//            else
//            {
//                $this->productBaseModel->sql->rollBackDb();
//
//                $msg = __('操作失败');
//                $status = 250;
//            }
//        }
//        else
//        {
//            $msg = __('操作失败');
//            $status = 250;
//        }
//
//        $data_rs = $product_row['base'];
//        $data_rs['product_id'] = $flag;
//        $this->render('default', $data_rs, $msg, $status);
//    }
    /**
     * 修改商品库商品上下架
     * @access public
     */
    public function editState()
    {
        $data['product_id']             =  r('product_id')                 ; // 产品id
        $data['product_state_id']       =   i('product_state_id')           ;
        $data_rs = $data;
        $product_id = $data['product_id'];
        unset($data['product_id']);
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->productBaseModel->sql->startTransactionDb();
            $flag = $this->productBaseModel->editState($product_id, $data['product_state_id']);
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
            $msg = __('权限不足');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    /**
     * 删除商品库商品
     */
    public function remove()
    {
        $product_id= i('product_id'); //产品id ","分割
        if(!$product_id){
            throw new Exception('缺少商品编号');
        }
        //权限判断
        if (Zero_Api_Controller::getPlantformRole()) {
            //权限判断
            $this->productBaseModel->sql->startTransactionDb();
            $flag = $this->productBaseModel->removeProduct($product_id);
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

        } else {
            throw new Exception('权限不足');
        }

        $data['product_id'] =array($product_id);

        $this->render('default', $data, $msg, $status);
    }
    /**
     * 加入版本库
     */
    public function addPlant(){
        $product_id=i('product_id',0);
        if(!$product_id){
            throw new Exception('缺少商品编号');
        }
        $product_base       =   Product_BaseModel::getInstance()->getOne($product_id);
        $product_is_tmp            =   $product_base['product_is_tmp'];
        $product_plantform_id  =   $product_base['product_plantform_id'];
        if($product_plantform_id){
            throw new Exception('模板添加商品不能添加至模板库');
        }
        $this->productBaseModel->sql->startTransactionDb();
        if(!$product_is_tmp){
            $flag[]=Plantform_ProductBaseModel::getInstance()->synProduct($product_id);
        }else{
            $flag[]=Plantform_ProductBaseModel::getInstance()->removeSynProduct($product_id);
        }

        if(is_ok($flag) && $this->productBaseModel->sql->commitDb()){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $this->productBaseModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $data_rs['product_id']=$product_id;
        $data_rs['product_is_tmp']=$product_is_tmp;
        $this->render('default', $data_rs, $msg, $status);



    }
    /**
     * 使用版本库
     */
    public function usePlant(){
        $product_id     =   i('product_id',0);
        $product_type   =   s('product_type',1005);
        if(!$product_id){
            throw new Exception('缺少商品编号');
        }
        $product_base       =   $this->productBaseModel->getOne($product_id);
        if(count($product_base)==0){
            throw new Exception('库存不存在该商品');
        }
        if($product_base['product_state_id']!='1001'){
            throw new Exception('当前库商品已下架');
        }
        $store_id = Zero_Perm::getStoreId();
        if(!$store_id){
            throw new Exception('获取店铺信息失败,请退出后再试');
        }
        $product_base_ckeck=Product_BaseModel::getInstance()->findOne(array('product_plantform_id'=>$product_id,'store_id'=>$store_id,'product_type'=>$product_type));
        if($product_base_ckeck){
            throw new Exception('已存在使用该模板的商品,商品编号:'.$product_base_ckeck['product_id']);
        }
        $this->productBaseModel->sql->startTransactionDb();

        $flag[]=$this->productBaseModel->useProduct($product_id,$product_type);

        if(is_ok($flag) && $this->productBaseModel->sql->commitDb()){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $this->productBaseModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }
        $data_rs['product_id']=$product_id;
        $this->render('default', $data_rs, $msg, $status);

    }
    /**
     * 使用版本库
     */
    public function addCompanyPlant(){
        $product_ids    =   r('product_id');
        $store_id       =   s('store_id');
        if(count($product_ids)==0){
            throw new Exception('缺少商品库编号');
        }
        if(!$store_id){
            throw new Exception('缺少企业编号信息');
        }
        $store_row=Store_BaseModel::getInstance()->getOne($store_id);
        $add_product=array();
        $use_product=array();
        $no_product=array();
        foreach($product_ids as $key=>$product_id){
            $product_base       =   $this->productBaseModel->getOne($product_id);
            if(count($product_base)==0){
                throw new Exception('库编号'.$product_id.'不存在');
            }
            if($product_base['product_state_id']!='1001'){
                throw new Exception('库编号'.$product_id.'商品已下架');
            }
            $product_base_ckeck=Product_BaseModel::getInstance()->findOne(array('product_parent_id'=>$product_id,'store_id'=>$store_id,'product_type'=>'1001'));
            if($product_base_ckeck){
                $use_product[]=$product_id;
                continue;
            }
            $this->productBaseModel->sql->startTransactionDb();

            $flag[]=$this->productBaseModel->useProduct($product_id,'1001',$store_row);

            if(is_ok($flag) && $this->productBaseModel->sql->commitDb()){
                $add_product[]=$product_id;
            }else{
                $this->productBaseModel->sql->rollBackDb();
                $no_product[]=$product_id;
            }
        }
        $msg='操作成功,';
        if(count($add_product)>0){
            $msg.='添加成功:'.count($add_product).'个;';
        }
        if(count($use_product)>0){
            $msg.='已存在:'.count($use_product).'个;';
        }
        if(count($no_product)>0){
            $msg.='失败:'.count($no_product).'个';
        }

        $data_rs['product_id']=$product_ids;
        $this->render('default', $data_rs, $msg);

    }
    /**
     * 商品库列表
     *
     * @access public
     */
    public function editItemQuantity()
    {
        $item_id=i('item_id');
        $item_quantity=i('item_quantity');
        $store_id =i('store_id'); //店铺id
        $res= Store_BaseModel::getInstance()->getOne($store_id);
        $store_name=$res['store_name'];
        if (!Zero_Api_Controller::getPlantformRole()) {
            throw new Exception('权限不足');
        }
        if($item_quantity<0){
            throw new Exception('库存数量不能小于0');
        }
        $Product_ApplyModel =   Product_ApplyModel::getInstance();
        $Product_ItemModel  =   Product_ItemModel::getInstance();
        $Product_IndexModel =   Product_IndexModel::getInstance();

        $product_item=$Product_ItemModel->getOne($item_id);
        if(!$product_item){
            throw new Exception('商品不存在');
        }
        $product_item=$Product_ItemModel->getOne($item_id);
        $item_parent_id=$product_item['item_parent_id'];
        $product_item_parent=$Product_ItemModel->getOne($item_parent_id);
        $parent_item_quantity   =   $product_item_parent['item_quantity'];//自营店库存
        $product_item_old       =   $product_item['item_quantity'];//店铺原先的库存
        $item_quantit_differ    =   $item_quantity-$product_item_old;

        if($parent_item_quantity-$item_quantit_differ<0){
            throw new Exception('平台库存不足:剩余库存'.$parent_item_quantity);
        }


        $product_id=$product_item['product_id'];
        $Product_ItemModel->sql->startTransactionDb();
        //店铺修改库存
        $flag[]=$Product_ItemModel->edit($item_id,array('item_quantity'=>$item_quantity));
        $flag[]=$Product_IndexModel->edit($product_item['product_id'],array('product_quantity'=>$item_quantity));
        //平台减库存
        $flag[]=$Product_ItemModel->edit($item_parent_id,array('item_quantity'=>-$item_quantit_differ),true);
        $flag[]=$Product_IndexModel->edit($product_item_parent['product_id'],array('product_quantity'=>-$item_quantit_differ),true);


        //添加一条记录
        $product_base=Product_BaseModel::getInstance()->getOne($product_id);
        $column_app=array();
        $column_app['product_id']   =   $product_id;
        $column_app['product_name'] =   $product_base['product_name'].implode(',',$product_item['item_name']);
        $column_app['item_id']      =   $item_id;
        $column_app['apply_num']    =   $item_quantity;
        $column_app['apply_user_id']=   '10001';
        $column_app['store_id']     =   $store_id;
        $column_app['store_name']   =   $store_name;
        $column_app['apply_state']  =   1;
        $column_app['old_num']      =   $product_item['item_quantity'];
        $column_app['apply_msg']    =   '平台调配库存';
        $column_app['create_time']  =   date('Y-m-d H:i:s');
        $column_app['update_time']  =   $column_app['create_time'];
        $flag[]=$Product_ApplyModel->add($column_app);
        if (is_ok($flag) && $Product_ItemModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $Product_ItemModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(),$msg,$status);
    }
    public function removeStoreItem()
    {
        $item_id= i('item_id'); //产品id ","分割
        if(!$item_id){
            throw new Exception('缺少商品编号');
        }
        $product_item=Product_ItemModel::getInstance()->getOne($item_id);
        if(!$product_item){
            throw new Exception('未查询到商品信息');
        }
        //权限判断
        if (Zero_Api_Controller::getPlantformRole()) {
            //权限判断
            $this->productBaseModel->sql->startTransactionDb();
            $flag =Product_BaseModel::getInstance()->removeProduct($product_item['product_id']);
//            $this->productBaseModel->sql->rollBackDb();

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
        } else {
            throw new Exception('权限不足');
        }

        $data['item_id'] =array($item_id);

        $this->render('default', $data, $msg, $status);
    }
}
