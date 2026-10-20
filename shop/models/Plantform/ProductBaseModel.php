<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品基础-SPU模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
class Plantform_ProductBaseModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'plantform_product_base';
    public $_tablePrimaryKey = 'product_id';
    public $_useCache        = false;
    public $fieldType = array('product_image_other'=>'DOT');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'plantform_product_base_cond'=>array(
            'store_id'=>null,
            'product_parent_id' => null,
            'product_state_id' => null,
            'product_verify_id'=>null,
            'product_is_behalf_delivery' => null,
            'product_is_distribution' => null,
            'product_id'=>null,
            'product_from_id'=>null,
            'sku_ids'=>null,
            'is_jd'=>null
        )
    );

    public $_validateRules = array('integer'=>array('store_id', 'transport_type_id', 'layout_route_id', 'product_verify_id', 'product_state_id'), 'numeric'=>array('product_market_price', 'product_unit_price', 'product_cost_price'), 'date'=>array('product_sale_time'),'array'=>array('product_image_other'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

    public function getProductOne($product_id=null)
    {
        return current($this->getProduct($product_id));
    }

    /**
     * 根据主键值，从数据库读取数据, 必须获取主键后再读取数据
     *
     * @param  int   $table_primary_key_value  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getProduct($product_id=null)
    {
        $product_base_rows = array();

        if ($product_id)
        {
            $product_base_rows = $this->get($product_id);
            //商品数据INFO
            $Product_InfoModel = Plantform_ProductInfoModel::getInstance();
            $product_info_rows = $Product_InfoModel->get($product_id);

            foreach ($product_base_rows as $id=>$product_row)
            {
                $product_base_rows[$id] = $product_row + (array)$product_info_rows[$product_row['product_id']];
            }
        }
        return $product_base_rows;
    }

    public function getProductInfo($product_id_row=null)
    {
        $product_all_rows = array();

        if ($product_id_row)
        {
            //修改值 $column_row
            $product_all_rows = $this->get($product_id_row);

            if (true)
            {
                //商品数据
                $Product_InfoModel = new Plantform_ProductInfoModel();
                $product_info_rows = $Product_InfoModel->get($product_id_row);

                //详情数据
                $Product_DetailModel = new Plantform_ProductDetailModel();
                $product_detail_rows = $Product_DetailModel->get($product_id_row);


                //Index
                $Product_IndexModel = Plantform_ProductIndexModel::getInstance();
                $product_index_rows = $Product_IndexModel->get($product_id_row);

                foreach ($product_all_rows as $id=>$product_row)
                {
                    $product_all_rows[$id] = $product_row + (array)@$product_info_rows[$id] + (array)@$product_detail_rows[$id] + (array)@$product_index_rows[$id];
                }

                //获取显示的规格
                $Product_ImageModel = Plantform_ProductImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    $product_all_rows[$product_image_row['product_id']]['spec_img'][$product_image_row['color_id']] = $product_image_row;
                }
            }


            $Product_ItemModel = Plantform_ProductItemModel::getInstance();
            $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row));

            foreach ($product_item_rows as $product_item_id=>$product_item_row)
            {
                $product_all_rows[$product_item_row['product_id']]['items'][] = $product_item_row;
            }
        }

        return $product_all_rows;
    }

    public function getProductItemOne($product_item_id=null)
    {
        return current($this->getProductItem($product_item_id, array()));
    }

     /**
     * 检查商品状态
     * @access public
     */
    public function getProductAllData( $product_id ){
        $data = array();
        if( $product_id <= 0)
        {
            return null;
        }

        //product_base
        $product_base = $this->getOne( $product_id );
        if( !$product_base || $product_base['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL ){
            return null;
        }

        //product_info
        $product_info = Plantform_ProductInfoModel::getInstance()->getOne( $product_id );
        if( !$product_info ){
            return null;
        }

        //product_data
        $product_data = Plantform_ProductDataModel::getInstance()->getOne( $product_id );
        if( !$product_data ){
            //return null;
        }

        //product_index
        $product_index = Plantform_ProductIndexModel::getInstance()->getOne( $product_id );
        if( !$product_index ){
            //return null;
        }

        //product_detail
        $product_detail = Plantform_ProductDetailModel::getInstance()->getOne( $product_id );
        if( !$product_detail ){
            //return null;
        }

        //product_image
        $product_image = Plantform_ProductImageModel::getInstance()->find( array('product_id'=>$product_id) );
        if( !$product_image ){
            //return null;
        }


        //店铺信息
        $store_base    = Store_BaseModel::getInstance()->getOne($product_base['store_id']);

        if (!$store_base || $store_base['store_state_id'] != StateCode::STORE_STATE_YES)
        {
            return null;
        }


        $data['base']  = $product_base;
        $data['info']  = $product_info;
        $data['data']  = $product_data;
        $data['index'] = $product_index;
        $data['detail']= $product_detail;
        $data['image'] = $product_image;
        $data['store_base']    = $store_base;

        return $data;
     }

    /**
     * 获取商品SKU基本数据
     *
     * @param  mixed $product_item_id 商品SKU Id
     *
     * @param array $tables
     * @param int $gb_id 拼团的团ID
     * @return array $item_rows 商品SKU基本数据
     * @access public
     */
    public function getProductItem($product_item_id=null, $tables = array())
    {
        $item_rows = array();
        //$tables = array('Product_DetailModel', 'Product_ImageModel', 'Product_IndexModel', 'Product_AnalyticsModel', 'Store_ActivityItemModel', 'Product_InfoModel');

        if ($product_item_id)
        {
            //是否启用评论
            $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Plantform_Product_ItemModel::getInstance();
            $product_item_rows = $Product_ItemModel->get($product_item_id);


            if ($product_item_rows)
            {
                $product_id_row = array_column_unique($product_item_rows, 'product_id');
                $product_rows = $this->get($product_id_row);


                //商品数据
                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Plantform_ProductInfoModel::getInstance();
                $product_info_rows = $Product_InfoModel->get($product_id_row);

                //活动数据, 判断活动相关
                /* @var $Store_ActivityItemModel Store_ActivityItemModel */
                $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
                $activity_item_rows = $Store_ActivityItemModel->find(array('item_id'=>$product_item_id, 'activity_item_state'=>array(StateCode::ACTIVITY_STATE_NORMAL, StateCode::ACTIVITY_STATE_WAITING)));

                $activity_item_rows = $Store_ActivityItemModel->fixActivityItemData($activity_item_rows);


                /* @var $Product_IndexModel Product_IndexModel */
                $Product_IndexModel = Plantform_ProductIndexModel::getInstance();
                $product_index_rows = $Product_IndexModel->get($product_id_row);


                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Plantform_ProductImageModel::getInstance();

                //微信小程序端。
                if (i('frontend_id', 5) == 5)
                {
                    /* @var $Product_DetailModel Product_DetailModel */
                    $Product_DetailModel = Plantform_ProductDetailModel::getInstance();
                    $product_detail_rows = $Product_DetailModel->get($product_id_row);
                }

                $plantform_fx_enable = Base_ConfigModel::getConfig('plantform_fx_enable');
                $plantform_fx_cps_rate_1 = Base_ConfigModel::getConfig('plantform_fx_cps_rate_1');
                $points_consume_rate = Base_ConfigModel::getConfig('points_consume_rate');


                /* @var $Product_DetailModel Product_DetailModel */
                $Product_DetailModel  = Plantform_ProductDetailModel::getInstance();
                $product_detail_rows  = $Product_DetailModel->get($product_id_row);

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    //图片数据。
                    $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_item_row['product_id']));
                    //var_dump($product_image_rows);
                    $product_image_row = array();
                    $product_spec_image_row = array();

                    foreach ($product_image_rows as $product_image_temp_row)
                    {
                        $product_spec_image_row[$product_image_temp_row['color_id']] = $product_image_temp_row['item_image_default'];

                        if ($product_image_temp_row['color_id'] == $product_item_row['color_id'])
                        {
                            $product_image_row['item_image_default'] = @$product_image_row['item_image_default'];
                            $product_image_row['item_image_other'] = array_merge($product_image_temp_row['item_image_other'], (array)@$product_image_row['item_image_other']);
                        }
                        else
                        {
                            //如果图片数量不够，则去掉color搜索补全
                            $product_image_row['item_image_other'] = array_merge((array)@$product_image_row['item_image_other'], $product_image_temp_row['item_image_other']);
                        }
                    }

                    $product_rows[$product_item_row['product_id']]['product_spec_image_row'] = $product_spec_image_row;

                    $product_item_row['item_image_row'] = array($product_rows[$product_item_row['product_id']]['product_image']);

                    if( $product_rows[$product_item_row['product_id']]['product_image_other'] ){
                        $product_item_row['item_image_row'] = array_merge($product_item_row['item_image_row'],(array)$product_rows[$product_item_row['product_id']]['product_image_other']);
                    }
                    $item_row = (array)$product_item_row + (array)@$product_rows[$product_item_row['product_id']] + (array)@$product_info_rows[$product_item_row['product_id']];


                    if (i('frontend_id', 5) == 5)
                    {
                        $item_row = $item_row + (array)@$product_detail_rows[$product_item_row['product_id']];
                    }

                    if (isset($item_row['product_uniqid']))
                    {
                        foreach ($item_row['product_uniqid'] as $id=>$uniqid_row)
                        {
                            $item_row['product_uniqid'][$id][2] = url('Product', 'detail', '', '', array('item_id'=>$uniqid_row[0]));
                        }
                    }

                    $item_row['item_spec_name']         = implode(' ', (array)$item_row['item_name']);
                    $item_row['product_item_name']      = $item_row['product_name'] . ' ' .  $item_row['item_spec_name'];
                    $item_row['item_sale_price']        = $item_row['item_unit_price'];// todo pricessadsadasda

                    //是否虚拟
                    $item_row['kind_id']                = @$product_index_rows[$product_item_row['product_id']]['kind_id'];
                    $item_row['is_virtual']                = @$product_index_rows[$product_item_row['product_id']]['kind_id'] == StateCode::PRODUCT_KIND_ENTITY ? 0 : 1;
                    //修正product_spec 选中状态
                    $item_row['product_detail']                = @$product_detail_rows[$product_item_row['product_id']]['product_detail'];

                    foreach ($item_row['product_spec'] as $spec_index=>$spec)
                    {

                        foreach ($spec['item'] as $spec_val_index=>$spec_val)
                        {
                            if ($item_row['item_spec'][$spec_index]['item']['id'] == $spec_val['id'])
                            {
                                $item_row['product_spec'][$spec_index]['item'][$spec_val_index]['select'] = 1;
                            }
                            else
                            {
                                $item_row['product_spec'][$spec_index]['item'][$spec_val_index]['select'] = 0;
                            }
                        }
                    }

                    //活动相关， 修正活动赠品数据
                    $item_row['activity_id']                 = @$activity_item_rows[$item_row['item_id']]['activity_id'];
                    $item_row['activity_type_id']            = @$activity_item_rows[$item_row['item_id']]['activity_type_id'];
                    $item_row['activity_item_row']           = (array)@$activity_item_rows[$item_row['item_id']];
                    $item_row['activity_type_name']          = @$activity_item_rows[$item_row['item_id']]['activity_type_row']['activity_type_name'];
                    $item_row['activity_item_starttime']            = @$activity_item_rows[$item_row['item_id']]['activity_item_starttime'];
                    $item_row['activity_item_endtime']            = @$activity_item_rows[$item_row['item_id']]['activity_item_endtime'];
                     $item_row['activity_item_state']            = @$activity_item_rows[$item_row['item_id']]['activity_item_state'];

                    $gift_item_ids = array();

                    // 买即送
                    if (StateCode::ACTIVITY_TYPE_GIFT == $item_row['activity_type_id'] && $item_row['activity_id'])
                    {
                        foreach ($item_row['activity_item_row']['activity_rule']['rule'] as $rule)
                        {
                            $gift_item_ids = array_merge($gift_item_ids, $rule['item']);
                        }

                        if ($gift_item_ids)
                        {
                            $item_row['activity_item_row']['activity_rule']['item_rows'] = Plantform_Product_BaseModel::getInstance()->getProductByItemId($gift_item_ids);
                        }
                    }

                    //加价购
                    if (StateCode::ACTIVITY_TYPE_BARGAIN == $item_row['activity_type_id'] && $item_row['activity_id'])
                    {
                        $bargain_item_ids = array();

                        foreach ($item_row['activity_item_row']['activity_rule']['rule'] as $rule)
                        {
                            $bargain_item_ids = array_merge($bargain_item_ids, array_keys($rule['item']));
                        }

                        if ($bargain_item_ids)
                        {
                            $item_row['activity_item_row']['activity_rule']['item_rows'] = Plantform_Product_BaseModel::getInstance()->getProductByItemId($bargain_item_ids);
                        }
                    }

                    // 限时折扣
                    if (StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT == $item_row['activity_type_id'] && $item_row['activity_id']) {
                        $activity_row = $activity_item_rows[$item_row['item_id']];

                        foreach ($activity_row['activity_rule']['discount'] as $discount_item) {

                            if ($item_row['item_id'] == $discount_item['item_id']) {
                                $item_row['item_sale_price'] = $discount_item['price'];
                            }

                        }
                    }
                    //限时秒杀
                    if (StateCode::ACTIVITY_TYPE_FLASHSALE == $item_row['activity_type_id'] && $item_row['activity_id']  ) {
                        $activity_row = $activity_item_rows[$item_row['item_id']];

                        foreach ($activity_row['activity_rule']['discount'] as $discount_item) {

                            if ($item_row['item_id'] == $discount_item['item_id']) {
                                $item_row['item_sale_price'] = $discount_item['price'];
                            }

                        }
                    }

                    // 拼团活动
                    if (StateCode::ACTIVITY_TYPE_GROUPBOOKING == $item_row['activity_type_id'] && $item_row['activity_id']) {
                        $gb_id = i('gb_id', 0);

                        $activity_row = $activity_item_rows[$item_row['item_id']];
                        $item_row['item_sale_price'] = Store_ActivityBaseModel::getGroupbookingPrice($activity_row);

                        // 读取当前用户的参团情况及团参加人数情况
                        if ($gb_id) {
                            $gd_row = Activity_GroupbookingModel::getInstance()->getOne($gb_id);
                            $item_row['activity_item_row']['gb_amount_quantity'] = $gd_row['gb_amount_quantity'];
                            $item_row['activity_item_row']['gb_endtime'] = $gd_row['gb_amount_quantity'];
                        }

                        //读取正在当前活动正在拼的团
                        $group_rows = Activity_GroupbookingModel::getInstance()->getGroupLists(array('activity_id'=>$item_row['activity_id'],'gb_enable'=>2,'gb_endtime:>='=>date('Y-m-d H:i:s')),array('gb_id'=>'DESC'),1,10);
                        $item_row['activity_item_row']['group_rows'] = $group_rows['items'];

                    }
                    //end 活动相关， 修正活动赠品数据

                    $item_row['if_cart']                     = 1;  //是否可以放入购物车

                    $item_row['category_id']      = $product_index_rows[$product_item_row['product_id']]['category_id'];

                    $item_row['analytics_row'] = array();


                    //是否分销
                    //item_sale_price
                    if ($plantform_fx_enable)
                    {
                        $item_row['item_fx_commission'] = $item_row['item_unit_price'] * $plantform_fx_cps_rate_1 / 100;
                    }
                    else
                    {
                        $item_row['item_fx_commission'] = 0;
                    }

                    $item_row['item_consume_points'] = $item_row['item_unit_price'] * $points_consume_rate;


                    $item_row['item_consume_jb'] = 0;

                    //判断是否为自营店铺
                    if ($product_index_rows[$product_item_row['product_id']]['store_is_selfsupport'])
                    {
                        $plantform_fx_pp_jinbao_rate = Base_ConfigModel::getConfig('plantform_fx_pp_jinbao_rate');
                        $item_row['item_consume_jb'] = $item_row['item_unit_price'] * $plantform_fx_pp_jinbao_rate;
                    }
                    $item_rows[$product_item_id] = $item_row;
                }
            }
        }

        return $item_rows;
    }

    public function getProductItemIdByProductId($product_id=null)
    {
        $product_row['product_id'] = $product_id;

        $Product_ItemModel = Product_ItemModel::getInstance();
        $product_item_id_row = $Product_ItemModel->findKey($product_row);

        return $product_item_id_row;
    }

    public function getProductByItemId($product_item_id=null)
    {
        $product_item_rows = Product_ItemModel::getInstance()->get($product_item_id);
        $product_ids = array_column_unique($product_item_rows, 'product_id');

        $product_rows = array();
        $product_index_rows = array();
        if ($product_ids)
        {
            $product_rows = $this->get($product_ids);
            $product_index_rows = Product_IndexModel::getInstance()->get($product_ids);
        }


        foreach ($product_item_rows as $product_item_id=>$product_item_row)
        {
            $product_item_rows[$product_item_id] = $product_item_row + $product_rows[$product_item_row['product_id']] + $product_index_rows[$product_item_row['product_id']];
            $product_item_rows[$product_item_id]['item_name'] = implode(' ', $product_item_row['item_name']);
        }

        return $product_item_rows;
    }

     public function getSearchProduct($store_id=null, $show_type='SKU',$product_type = StateCode::PRODUCT_TYPE_GENERAL)
    {

        $page = i('page', i('curpage', 1));
        $rows = i('rows', i('curpage') ? 200 : 20);
        $sort = array("store_order"=>"DESC");
        $sort = array_merge($sort, grid_sort());
        //$sort = grid_sort();
        //var_dump($sort);die;

        $data = array();

        $column_row = array();

        //商品分类
        if ($category_id = i('category_id', 0))
        {
            $column_row['category_id'] = $category_id;
        }

        if ($store_id)
        {
            $column_row['store_id'] = $store_id;
            $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        }
        else if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
            $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的

        }

        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //MySQL5.6 INNODB支持全文索引.
        //if ($assist_row = r('assist_row'))


        if ($assist_row = r('assist'))
        {
            foreach ($assist_row as $id)
            {
                //$column_row['product_assist_data'][] = (array)$id;
            }



            $column_row['product_assist_data:FIND_IN_SET'] = $assist_row;
            //$column_row['product_assist_data:MATCH'] = array('422222', 424243);  //全文索引
            //$column_row['product_assist_data'] = array(array(424243, 422222), array(422222));  //全文索引
            //$column_row['product_assist_data'] = $product_assist_data;
        }



        //价格范围
        $price_from = f('price_from');
        $price_to = f('price_to');

        if ($price_from || $price_to)
        {
            $column_row['product_unit_price:BETWEEN'] = array(max($price_from, 0), min($price_to, 9999999));
        }

        //
        $points_from = f('points_from');
        $points_to = f('points_to');

        if ($points_from || $points_to)
        {
            $column_row['product_unit_points:BETWEEN'] = array(max($points_from, 0), min($points_to, 9999999));
        }

        //商品所在地
        if ($district_id = i('district_id', 0))
        {
            $column_row['product_region_district_ids'] = $district_id;
        }

        //活动
        if ($activity_type_ids = r('activity_type_ids'))
        {
            $column_row['activity_type_ids'] = $activity_type_ids;
        }

        //商品分类
        if ($store_category_ids = r('store_category_ids'))
        {
            $store_category_ids = array_filter((array)$store_category_ids);
            $column_row['store_category_ids'] = $store_category_ids;
        }

        //商品tag
        if ($product_tag_ids = r('product_tag_ids'))
        {
            $product_tag_ids = array_filter((array)$product_tag_ids);
            $column_row['product_tags'] = $product_tag_ids;
        }

        //服务保障
        if ($contract_type_ids = r('contract_type_ids'))
        {
            $contract_type_ids = array_filter((array)$contract_type_ids);

            $column_row['contract_type_ids'] = $contract_type_ids;
        }

        //服务
        if (i('virtual'))
        {
            $column_row['kind_id'] = array(StateCode::PRODUCT_KIND_FUWU, StateCode::PRODUCT_KIND_CARD);
        }

        if ($kind_id = i('kind_id'))
        {
            $column_row['kind_id'] = $kind_id;
        }

        if ($keyword = s('keyword', s('keywords')))
        {

            $column_row['product_name:LIKE'] = '%' . $keyword . '%';

            //$product_name_index = Zero_Utils_String::segmentWord($keyword);
            //$column_row['product_name_index'] = $product_name_index ? $product_name_index : $keyword;  //全文索引


            //记录搜索历史记录
            if (Zero_Perm::isLogin())
            {
                //
                $User_SearchHistoryModel = User_SearchHistoryModel::getInstance();
                $User_SearchHistoryModel->addSearchKeyword($keyword);
            }
        }

        if ($brand_id = i('brand_id', 0))
        {
            $column_row['brand_id'] = $brand_id;
        }

        //进入商品分类页面
        //上架的商品
        $column_row['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;


        //有效店铺
        $column_row['store_is_open'] = 1;

        //商品类型
        $column_row['product_type'] = $product_type;


        //城市分站
        if(Base_ConfigModel::ifSubsite() && !$store_id ){
            $Subsite_BaseModel = Subsite_BaseModel::getInstance();
            $subsite_id  = $Subsite_BaseModel->getSubsiteId();

            if( $subsite_id ){
                $store_ids = $Subsite_BaseModel->getStoreIds( $subsite_id );
                $column_row['store_id'] = $store_ids;
            }

        }

        //var_dump($sort);die;
        $data = $this->listProduct($column_row, $sort, $page, $rows, $show_type);


        if(  empty($data['items']) )
        {
            $column_row['product_type']=StateCode::PRODUCT_TYPE_SUPPLIER;
            $data = $this->listProduct($column_row, $sort, $page, $rows, $show_type);
        }


        if ($data['page'] == $data['total'])
        {
            $data['hasmore'] = false;
        }
        else
        {
            $data['hasmore'] = true;
        }


        return $data;
    }


    /**
     * 显示商品列表, 前台列表权限
     *
     * @param  int $column_row where查询条件
     * @param  int $sort 排序方式
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @param  string $show_type SPU  STORE
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function listProductKey($column_row=array(), $sort=array(), $page=1, $rows=20)
    {
        //支持全文索引
        if (Base_ConfigModel::getConfig('db_is_fulltext') && $this->sql->getDb()->hasCap('fulltext'))
        {
            $symbol = 'MATCH';
        }
        else
        {
            $symbol = 'FIND_IN_SET';
        }


        if (isset($column_row['category_id']))
        {
            //
            $category_id_row = array_column_unique(Base_ProductCategoryModel::getInstance()->getCategoryByParentId($column_row['category_id']), 'category_id');
            $category_id_row[] = $column_row['category_id'];

            $column_row['category_id'] = $category_id_row;
        }

        $dot_row = array('product_assist_data', 'product_sale_district_ids', 'product_name_index', 'product_region_district_ids', 'contract_type_ids', 'activity_type_ids', 'product_tags', 'store_category_ids');

        foreach ($dot_row as $filed_name)
        {
            if (isset($column_row[$filed_name]))
            {
                is_array($column_row[$filed_name]) ? '' : $column_row[$filed_name] = array($column_row[$filed_name]);
                $column_row[$filed_name . ':' . $symbol] = $column_row[$filed_name];
                unset($column_row[$filed_name]);
            }
        }
        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();
        $data = $Product_IndexModel->listKey($column_row, $sort, $page, $rows);
        return $data;
    }



    /**
     * 显示商品列表, 前台列表权限
     *
     * @param  int $column_row where查询条件
     * @param  int $sort 排序方式
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @param  string $show_type SPU  STORE
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function listProduct($column_row=array(), $sort=array(), $page=1, $rows=12, $show_type='SPU')
    {

        $data = $this->listProductKey($column_row, $sort, $page, $rows);
        //var_dump($data['items']);
        $product_base_rows = array();

        if ('SKU' == $show_type)
        {
            //获取product_id
            //$product_id_row = array_column($data['items'], 'product_id');

            $product_id_row = $data['items'];

            if ($product_id_row)
            {
                //如下部分可用替代
                //$this->getProductInfo($product_id_row);

                //修改值 $column_row
                $product_base_rows = $this->get($product_id_row);

                //是否启用评论及统计数据
                $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

                if ($evaluation_enable)
                {
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel */
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['analytics_row'] = (array)@$product_analytics_rows[$k];
                    }
                }


                if (true)
                {
                    $Product_IndexModel = new Product_IndexModel();
                    $product_index_rows = $Product_IndexModel->get($product_id_row);

                    $Product_InfoModel  = new Product_InfoModel();
                    $product_info_rows  = $Product_InfoModel->get($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['is_virtual'] = $product_index_rows[$k]['kind_id'] != StateCode::PRODUCT_KIND_ENTITY;
                        $product_base_rows[$k]['kind_id'] = $product_index_rows[$k]['kind_id'];
                        $product_base_rows[$k]['product_sale_num'] = $product_index_rows[$k]['product_sale_num'];
                        $product_base_rows[$k]['store_product_cat_id'] = $product_index_rows[$k]['store_product_cat_id'];

                        $product_base_rows[$k]['product_spec'] = $product_info_rows[$k]['product_spec'];


                        foreach ($product_index_rows[$k]['activity_type_ids'] as $activity_type_id)
                        {
                            if ($activity_type_id)
                            {
                                $product_base_rows[$k]['activity_type_id'] = $activity_type_id;
                                $product_base_rows[$k]['activity_type_name'] = StateCode::getText($activity_type_id);
                                break;
                            }
                        }
                    }
                }



                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                //处理数组，根据product_id color_id  img 显示
                $product_color_img_rows = Zero_Utils_Array::map($product_image_rows, 'color_id', 'item_image_default', 'product_id');

                $color_id_row = array_column($product_image_rows, 'color_id');

                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row, 'color_id'=>$color_id_row, 'item_enable'=>StateCode::PRODUCT_STATE_NORMAL, 'item_is_default'=>1));

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    if (in_array($product_item_row['product_id'], $product_id_row))
                    {

                        $product_item_row['item_sale_price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['url'] = url('Product', 'detail', '',
                                                       'item_id=' . $product_item_row['item_id']);

                        $product_item_row['color_image'] = $product_color_img_rows[$product_item_row['product_id']][$product_item_row['color_id']];

                        //活动信息。item_color

                        $product_base_rows[$product_item_row['product_id']]['item_color'][] = $product_item_row;
                        $product_base_rows[$product_item_row['product_id']]['item_id'] = $product_item_row['item_id'];
                        $product_base_rows[$product_item_row['product_id']]['item_quantity'] = $product_item_row['item_quantity'];

                        //修正主图图片的当前图片
                        //$product_base_rows[$product_item_row['product_id']]['product_image'] = $product_item_row['color_image'];


                    }
                    else
                    {
                        if (!isset($product_base_rows[$product_item_row['product_id']]['item_color']))
                        {
                            $product_base_rows[$product_item_row['product_id']]['item_color'] = array();
                        }
                    }
                }

                //冗余计算SPU数量
                foreach ($product_id_row as $product_id)
                {
                    $product_base_rows[$product_id]['product_quantity'] = array_sum(array_column($product_base_rows[$product_id]['item_color'], 'item_quantity'));
                }
            }
        }
        else
        {
            //读取店铺及商品列表
            //$store_id_row = array_column_unique($data['items'], 'store_id');


            //获取product_id
            //$product_id_row = array_column($data['items'], 'product_id');
            $product_id_row = $data['items'];

            if ($product_id_row)
            {
                //如下部分可用替代
                //$this->getProductInfo($product_id_row);
                //var_dump($data['items']);
                //修改值 $column_row
                $product_base_rows = $this->get($product_id_row);

                //是否启用评论及统计数据
                $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

                if ($evaluation_enable)
                {
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel */
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['analytics_row'] = (array)@$product_analytics_rows[$k];
                    }
                }


                if (true)
                {
                    $Product_IndexModel = new Product_IndexModel();
                    $product_index_rows = $Product_IndexModel->get($product_id_row);

                    $Product_InfoModel  = new Product_InfoModel();
                    $product_info_rows  = $Product_InfoModel->get($product_id_row);


                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['is_virtual'] = $product_index_rows[$k]['kind_id'] != StateCode::PRODUCT_KIND_ENTITY;
                        $product_base_rows[$k]['product_sale_num'] = $product_index_rows[$k]['product_sale_num'];
                        $product_base_rows[$k]['store_product_cat_id'] = $product_index_rows[$k]['store_product_cat_id'];

                        $product_base_rows[$k]['product_spec'] = $product_info_rows[$k]['product_spec'];

                        foreach ($product_index_rows[$k]['activity_type_ids'] as $activity_type_id)
                        {
                            if ($activity_type_id)
                            {
                                $product_base_rows[$k]['activity_type_id'] = $activity_type_id;
                                $product_base_rows[$k]['activity_type_name'] = StateCode::getText($activity_type_id);
                                break;
                            }
                        }
                    }
                }

                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                //处理数组，根据product_id color_id  img 显示
                $product_color_img_rows = Zero_Utils_Array::map($product_image_rows, 'color_id', 'item_image_default', 'product_id');

                $color_id_row = array_column($product_image_rows, 'color_id');
                //var_dump( $color_id_row );die;
                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row, 'color_id'=>$color_id_row, 'item_enable'=>1001, 'item_is_default'=>1));

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    if (in_array($product_item_row['product_id'], $product_id_row))
                    {

                        $product_item_row['item_sale_price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['url'] = url('Product', 'detail', '',
                                                       'item_id=' . $product_item_row['item_id']);

                        $product_item_row['color_image'] = $product_color_img_rows[$product_item_row['product_id']][$product_item_row['color_id']];

                        //活动信息。item_color

                        $product_base_rows[$product_item_row['product_id']]['item_color'][] = $product_item_row;
                        $product_base_rows[$product_item_row['product_id']]['item_id'] = $product_item_row['item_id'];
                        $product_base_rows[$product_item_row['product_id']]['item_quantity'] = $product_item_row['item_quantity'];

                        //修正主图图片的当前图片
                        //$product_base_rows[$product_item_row['product_id']]['product_image'] = $product_item_row['color_image'];


                    }
                    else
                    {
                        if (!isset($product_base_rows[$product_item_row['product_id']]['item_color']))
                        {
                            $product_base_rows[$product_item_row['product_id']]['item_color'] = array();
                        }
                    }
                }

                //冗余计算SPU数量
                foreach ($product_id_row as $product_id)
                {
                    $product_base_rows[$product_id]['product_quantity'] = array_sum(array_column($product_base_rows[$product_id]['item_color'], 'item_quantity'));
                }
            }
        }

        //活动判断, 折扣促销等等, 直接在info中冗余,提升效率

        $data['items'] = array_values($product_base_rows);

        return $data;
    }






    /**
     * 状态正常、可配送区域、商品数量 配送区域信息及运费
     *
     * @var  array $item_row 商品item数据
     * @var  int $transport_type_id 配送及运费模板
     * @var  int $district_id 用户所在区域
     *
     * @return array $product_freight_info 返回的查询内容
     * @access public
     */
    public function getProductFreightInfo($item_row, $district_id)
    {


        //状态正常、可配送区域、商品数量
        if (self::ifOnSale($item_row))
        {

            //配送设置
            if ($item_row['transport_type_id'])
            {
                //$district_id = 310100;

                //配送区域及运费transport_type_id
                /* @var $Store_TransportTypeModel Store_TransportTypeModel */
                $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();
                $product_freight_info = $Store_TransportTypeModel->shippingDistrict($item_row['transport_type_id'], $district_id);

            }
            else
            {
                throw  new Exception(__('配送区域设置有误！'));
            }
        }
        else
        {

            $district_info = '上海市/上海市';

            $if_store_label = __('无货');
            $if_store = false;

            $transport_content = sprintf('%s', $if_store_label);

            $product_freight_info = array('district_info'=>$district_info, 'content'=>$transport_content, 'if_store'=>$if_store, 'if_store_cn'=>$if_store_label);
        }

        return $product_freight_info;
    }



    /**
     * 判断是否可以销售 - 状态正常、商品数量
     *
     * @var  array $item_row 商品item数据
     *
     * @return array $product_freight_info 返回的查询内容
     * @access public
     */
    public static function ifOnSale($item_row)
    {
        $flag = false;

        //状态正常、可配送区域、商品数量
        // todo 库存是否可以销售，需要根据配置判断
        if ($item_row['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item_row['item_enable']==StateCode::PRODUCT_STATE_NORMAL
            && $item_row['item_quantity'] >0)
        {
            $flag = true;
        }
        else
        {
        }

        return $flag;
    }


    /**
     * 修改商品审核权限
     *
     * @param  int  $product_id
     * @param  int  $product_verify_id
     * @return bool $flag 是否成功
     * @access public
     */
    public function editVerify($product_id, $store_is_open, $product_verify_id, $product_verify_remark=null)
    {
        $data = array('product_verify_id'=>$product_verify_id, 'product_state_id'=>StateCode::PRODUCT_STATE_OFF_THE_SHELF);

        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();


        /* @var $Product_ItemModel Product_ItemModel */
        $Product_ItemModel = Product_ItemModel::getInstance();

        if ($product_verify_id == StateCode::PRODUCT_VERIFY_PASSED)
        {
            $product_base_row = $this->getOne($product_id);
            $product_sale_time = strtotime($product_base_row['product_sale_time']);

            if ($product_sale_time < time())
            {
                //判断item是否全部下架状态

                $item_rows = $Product_ItemModel->find(array('product_id'=>$product_id));

                foreach ($item_rows as $item_row)
                {
                    if ($item_row['item_enable'] == StateCode::PRODUCT_STATE_NORMAL)
                    {
                        $data['product_state_id'] = StateCode::PRODUCT_STATE_NORMAL;
                        break;
                    }
                }
            }
        }

        $flag = $this->edit($product_id, $data);

        if (false !== check_rs($flag, $rs_row))
        {
            //判断店铺是否开启
            $product_row['index']['store_is_open'] = $store_is_open;

            $flag = $Product_IndexModel->edit($product_id, $data);

            if (false !== check_rs($flag, $rs_row))
            {
                /*
                //item 状态修改。 审核通过，此处状态可以不变，完全有商家决定是否启用。
                if ($product_verify_id == StateCode::PRODUCT_VERIFY_PASSED)
                {
                    $data_item_row = array('item_enable'=>StateCode::PRODUCT_STATE_NORMAL);
                }
                else
                {
                    $data_item_row = array('item_enable'=>StateCode::PRODUCT_STATE_OFF_THE_SHELF);
                }

                $flag = $Product_ItemModel->editCond(array('product_id'=>$product_id), $data_item_row);
                check_rs($flag, $rs_row);
                */

                if ($product_verify_remark)
                {
                    //商品
                    $Product_DataModel = Product_DataModel::getInstance();
                    $remark = array('product_verify_remark'=>$product_verify_remark);
                    $flag = $Product_DataModel->edit($product_id, $remark);

                    if (false !== check_rs($flag, $rs_row))
                    {
                    }
                }
            }
        }



        return is_ok($rs_row);
    }

    /**
     * 修改商品状态
     *
     * @param  int  $product_id 产品ID
     * @param  int  $store_is_open 店铺是否开启
     * @param  int  $product_state_id 商品状态
     * @param  int  $product_state_remark
     *
     * @return bool $flag 是否成功
     * @access public
     */
    public function editState($product_id,$product_state_id, $product_state_remark=null)
    {
        $data = array('product_state_id'=>$product_state_id);
        $Product_IndexModel = Plantform_ProductIndexModel::getInstance();
        $flag[] = $this->edit($product_id, $data);
        $flag[] = $Product_IndexModel->edit($product_id, $data);

        if (!is_ok($flag))
        {
            if ($product_state_remark)
            {
                //商品
                $Product_DataModel = Plantform_ProductDataModel::getInstance();
                $remark = array('product_state_remark'=>$product_state_remark);
                $flag[] = $Product_DataModel->edit($product_id, $remark);
            }
        }

        return is_ok($flag);
    }


    /**
     * 修改店铺状态
     *
     * @param  int  $product_id
     * @param  int  $product_verify_id
     * @return bool $flag 是否成功
     * @access public
     */
    public function editStoreState($store_id, $store_is_open)
    {
        $data = array('store_is_open'=>$store_is_open);

        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();

        //$flag = $this->editCond($store_id, $data);
        $flag = $Product_IndexModel->editCond(array('store_id'=>$store_id), $data);

        if (false !== check_rs($flag, $rs_row))
        {
        }

        return is_ok($rs_row);
    }

    public static function qrcode($product_id)
    {
        //return sprintf('%s/api/qrcode.php?data=%s', urlencode(url('Product', 'item', null, 'product_id' . $product_id)));
        return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(sprintf('%s/wap/tmpl/product_detail.html?product_id=%s', Zero_Registry::get('base_url'), $product_id)));
    }


    /**
     * 商品数量
     *
     * @param  int $product_state_id 商品状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag 店铺Id
     *
     * @access public
     * @return int
     */
    public function getVerifyProductNum($product_verify_id = null, $store_id=null, $day_flag=null)
    {
        $where = array();

        if (null !== $product_verify_id)
        {
            $where['product_verify_id'] = $product_verify_id;
        }

        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if (null !== $day_flag)
        {
            $where['product_add_time:>']  = time() - 3600 * 24 * $day_flag;
        }
        return $this->getNum($where);
    }

    /**
     * 商品数量
     *
     * @param  int $product_state_id 商品状态
     * @param  int $store_id 店铺Id
     * @param  int $day_flag 店铺Id
     *
     * @access public
     * @return int
     */
    public function getProductNum($product_state_id = null, $store_id=null, $day_flag=false)
    {
        $where = array();

        if (null !== $product_state_id)
        {
            $where['product_state_id'] = $product_state_id;
        }

        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if ($day_flag)
        {
            $where['product_add_time:>']  = time() - 3600 * 24 * $day_flag;
        }

        return $this->getNum($where);
    }

    /**
     * 商品数量
     * @access public
     * @return int
     */
    public function getProductNumByWhere( $where = [] )
    {
        return $this->getNum($where);
    }


    /**
     * 加上产品信息
     * @return array
     */
    public function fixProductItemInfo($rows = array())
    {
        if ($rows) {
            $item_ids = array_column_unique($rows, 'item_id');
            $item_rows = $this->getProductByItemId($item_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key] = $row;// + $item_rows[$row['item_id']];


                $rows[$key]['item_spec_name']         = implode(' ', (array)$item_rows[$row['item_id']]['item_name']);
                $rows[$key]['product_item_name']      = $item_rows[$row['item_id']]['product_name'] . ' ' .  $rows[$key]['item_spec_name'];
                $rows[$key]['product_image']=$item_rows[$row['item_id']]['product_image'];
            }

        }

        return $rows;
    }

    /**
     * 加上产品信息
     * @return array
     */
    public function fixProductData($rows = array())
    {
        if ($rows) {
            $product_ids = array_column_unique($rows, 'product_id');
            $product_rows = $this->get($product_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['product_name'] = $product_rows[$row['product_id']] ? $product_rows[$row['product_id']]['product_name']: __('(无)');
            }

        }

        return $rows;
    }
    /**
     * 加上产品ITEM信息
     * @return array
     */
    public function fixProductItemData($rows = array())
    {
        if ($rows) {
            $item_ids = array_column_unique($rows, 'item_id');
            $item_rows = Product_ItemModel::getInstance()->get($item_ids);
            $product_ids = array_column_unique($item_rows, 'product_id');
            $product_rows = $this->get($product_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['product_item_name'] =  $item_rows[$row['item_id']] ? $product_rows[$item_rows[$row['item_id']]['product_id']]['product_name'] . " " . implode(" ", $item_rows[$row['item_id']]['item_name']) : __('(无)');
                $rows[$key]['item_unit_price'] =  $item_rows[$row['item_id']] ? $item_rows[$row['item_id']]['item_unit_price'] : __('(无)');// todo pricessadsadasda
                $rows[$key]['product_image'] =  $item_rows[$row['item_id']] ? $product_rows[$item_rows[$row['item_id']]['product_id']]['product_image'] : __('(无)');
            }

        }

        return $rows;
    }

    /**
     * 嵌入商品类型
     */
    public function fixProductTypeDate($rows = array())
    {
        if ($rows) {
            $type_ids = array_column_unique($rows, 'type_id');

            $product_type_rows = Base_ProductTypeModel::getInstance()->get($type_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['type_name'] = $product_type_rows[$row['type_id']] ? $product_type_rows[$row['type_id']]['type_name'] : __('(无)');
            }

        }
        return $rows;
    }

    /**
     * 嵌入店铺信息
     */
    public function fixProductUnitType($rows = array())
    {
        if ($rows) {
            $unit_type_ids = array_column_unique($rows, 'unit_type_id');

            $product_unit_type_rows = Base_ProductUnitTypeModel::getInstance()->get($unit_type_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['unit_type_remark'] = $product_unit_type_rows[$row['unit_type_id']] ? $product_unit_type_rows[$row['unit_type_id']]['unit_type_remark'] : __('(无)');
            }

        }
        return $rows;
    }

    /**
     * fix计量单位信息
     */
    public function fixProductUnit($rows = array())
    {
        if ($rows) {
            $unit_ids = array_unique(array_filter(array_merge(array_column($rows, 'parent_unit_id'), array_column($rows, 'unit_id'))));

            $Base_ProductUnitModel = Base_ProductUnitModel::getInstance();
            $product_unit_rows = $Base_ProductUnitModel->get($unit_ids);

            foreach ($rows as $key=>$row) {
                if (isset($row['parent_unit_id']))
                {
                    $rows[$key]['parent_unit_name'] = $product_unit_rows[$row['parent_unit_id']] ? $product_unit_rows[$row['parent_unit_id']]['unit_name'] : __('');
                }

                if (isset($row['unit_id']) && !isset($row['unit_name']))
                {
                    $rows[$key]['unit_name'] = $product_unit_rows[$row['unit_id']] ? $product_unit_rows[$row['unit_id']]['unit_name'] : __('(无)');
                }
            }

        }
        return $rows;
    }


    /**
     * 嵌入品牌名称
     *
     */
    public function fixProductCategoryData($rows = array(), $isMultiple = true)
    {
        if (!$rows) {
            return array();
        }
        $tmp_rows = array();

        if (!$isMultiple) {
            $tmp_rows[] = $rows;
        } else {
            $tmp_rows = $rows;
        }

        unset($rows);

        $category_ids = array_column_unique($tmp_rows, 'category_id');

        $category_rows = Base_ProductCategoryModel::getInstance()->get($category_ids);

        foreach ($tmp_rows as $key => $tmp_row) {
            $tmp_rows[$key]['category_name'] = $category_rows[$tmp_row['category_id']] ? $category_rows[$tmp_row['category_id']]['category_name'] : __('（无）');
        }
        return !$isMultiple ? $tmp_rows[0] : $tmp_rows;
    }


    /**
     * 同步商品数据
     * @param int $product_id
     * @return array|bool|int
     * @throws Exception
     */
    public function synProduct($product_id=0){
        if(!$product_id){
            return 0;
        }
        $product_base=Product_BaseModel::getInstance()->getOne($product_id);

        //不存在商品 || 已添加模板库 || 模板库添加的商品 都不能加入模板库
        if((!$product_base)|| $product_base['product_is_tmp']==1 || $product_base['product_plantform_id']>0){
            return 0;
        }
        $product_base['product_from_id']=$product_id;
        $product_base['product_verify_id']='3001';

        unset($product_base['product_id']);//去除商品id
        unset($product_base['id']);//去除商品id
        unset($product_base['product_plantform_id']);//模板库id
        unset($product_base['product_is_tmp']);//0:未加入模板库 1:已加入模板库
        unset($product_base['product_is_distribution']);//是否是分销商品 一键分销的商品为1
        $plantform_product_base=$this->findOne(array('product_from_id'=>$product_id));
        if($plantform_product_base){
            $product_base['product_id']=$plantform_product_base['product_id'];
        }

        $plantform_product_id=$this->save($product_base,true);
        if($plantform_product_id>0){
        
        }else{
          throw new Exception("同步平台商品库失败");
          return false ;
        }

        $flag=array();
        $product_detail=Product_DetailModel::getInstance()->getOne($product_id);
        if($product_detail){
            unset($product_detail['product_id']);//去除商品id
            unset($product_detail['id']);//去除商品id
            $product_detail['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductDetailModel::getInstance()->save($product_detail);

        }

        //product_data开始
        $product_data=Product_DataModel::getInstance()->getOne($product_id);
        if($product_data){
            unset($product_data['product_id']);//去除商品id
            unset($product_data['id']);//去除商品id
            $product_data['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductDataModel::getInstance()->save($product_data);
        }

        //product_image开始
        $product_image_lists=Product_ImageModel::getInstance()->find(array('product_id'=>$product_id));
        $flag[]=Plantform_ProductImageModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));//删除旧的图片
        if(count($product_image_lists)>0){
            $product_image=array();
            foreach($product_image_lists as $val){
                unset($val['id']);//去除商品id
                unset($val['product_id']);//去除商品id
                unset($val['product_image_id']);//去除商品id
                $val['product_id']=$plantform_product_id;
                $product_image[]=$val;
            }

            $flag[]=Plantform_ProductImageModel::getInstance()->add($product_image);
        }else{
            $flag[]=Plantform_ProductImageModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));
        }

        //product_index开始
        $product_index=Product_IndexModel::getInstance()->getOne($product_id);
        if($product_index){
            unset($product_index['product_id']);//去除商品id
            unset($product_index['id']);//去除商品id
            $product_index['product_id']    =   $plantform_product_id;
            $product_index['product_verify_id']         = $product_base['product_verify_id'];
            $product_index['product_unit_points']       = 0;
            $product_index['product_sale_district_ids'] = '';
            $product_index['product_region_district_ids'] = '';

            $flag[]=Plantform_ProductIndexModel::getInstance()->save($product_index);
        }

        //product_info开始
        $product_info=Product_InfoModel::getInstance()->getOne($product_id);
        if($product_info){
            unset($product_info['product_id']);//去除商品id
            unset($product_info['id']);//去除商品id
            $product_info['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductInfoModel::getInstance()->save($product_info);
        }
        //product_item开始
        $product_item_lists=Product_ItemModel::getInstance()->find(array('product_id'=>$product_id));
        $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));
        $spec_item_id=array();//product_spec_item表的信息
        if($product_item_lists){
            $product_item=array();
            foreach($product_item_lists as $val){
                $val['item_from_item_id']=$val['item_id'];
                $val['product_id']=$plantform_product_id;
                unset($val['item_id']);
                unset($val['id']);
                unset($val['item_plantform_id']);
                $product_item[]=$val;
                $spec_item_id=array_merge($spec_item_id,array_column(array_column($val['item_spec'],'item'),'id'));
            }
            $flag[]=Plantform_ProductItemModel::getInstance()->add($product_item);
        }else{
            $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));
        }

        //product_spec_item开始
        $spec_item_id=array_values(array_unique($spec_item_id));
        if(count($spec_item_id)>0){
            $spec_item_lists=Product_SpecItemModel::getInstance()->get($spec_item_id);
            $product_spec_item=array();
            foreach($spec_item_lists as $key =>$val){
                unset($val['id']);
                $product_spec_item[]=$val;
            }
            $flag[]=Plantform_ProductSpecItemModel::getInstance()->save($product_spec_item);
        }
        $flag[]=Product_BaseModel::getInstance()->edit($product_id,array('product_is_tmp'=>1));
        return is_ok($flag) ? $plantform_product_id : false;
    }
    /**
     * 同步商品数据
     * @param int $product_id
     * @return array|bool|int
     * @throws Exception
     */
    public function updateProduct($product_id=0){
//        if(!$product_id){
            return 0;

//        }
        $flag=array();
        if(!$product_id){
            return 0;
        }
        $product_base=Product_BaseModel::getInstance()->getOne($product_id);

        //不存在商品 ||  模板库添加的商品 都不能加入模板库
        if((!$product_base)|| $product_base['product_plantform_id']>0){
            return 0;
        }
        $product_base['product_from_id']=$product_id;
        $product_base['product_verify_id']='3001';

        unset($product_base['product_id']);//去除商品id
        unset($product_base['id']);//去除商品id
        unset($product_base['product_plantform_id']);//模板库id
        unset($product_base['product_is_tmp']);//0:未加入模板库 1:已加入模板库
        unset($product_base['product_is_distribution']);//是否是分销商品 一键分销的商品为1
//        unset($product_base['is_special']);//是否是分销商品 一键分销的商品为1
        $plantform_product_base=$this->findOne(array('product_from_id'=>$product_id));
        if($plantform_product_base){
            $product_base['product_id']=$plantform_product_base['product_id'];
        }
        $plantform_product_id=$this->save($product_base,true);
        $unset_array=array('product_id','store_id','store_is_open','store_category_ids','product_quantity','store_product_cat_id','store_order','product_is_distribution','product_is_behalf_delivery','store_name','transport_type_id','product_verify_id','product_state_id','product_is_tmp','product_plantform_id','product_parent_id','product_from_id');

        $product_base_son=Product_BaseModel::getInstance()->find(array('product_parent_id'=>$product_id));
        $product_id_sons=array_column_unique($product_base_son,'product_id');
        //同步子商品信息
        if($product_base_son){
            $product_base_column=$product_base;
            foreach($unset_array as $value){
                if(isset($product_base_column[$value])){
                    unset($product_base_column[$value]);
                }
            }
            $flag[]=Product_BaseModel::getInstance()->edit($product_id_sons,$product_base_column);
        }
        // //product_detail开始
        $product_detail=Product_DetailModel::getInstance()->getOne($product_id);
        if($product_detail){
            unset($product_detail['product_id']);//去除商品id
            unset($product_detail['id']);//去除商品id
            $product_detail['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductDetailModel::getInstance()->save($product_detail);
            if($product_id_sons){
                $product_detail_column=$product_detail;
                unset($product_detail_column['product_id']);
                $flag[]=Product_DetailModel::getInstance()->edit($product_id_sons,$product_detail_column);
            }
        }

        //product_data开始
        $product_data=Product_DataModel::getInstance()->getOne($product_id);
        if($product_data){
            unset($product_data['product_id']);//去除商品id
            unset($product_data['id']);//去除商品id
            $product_data['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductDataModel::getInstance()->save($product_data);

            if($product_id_sons){
                $product_data_column=$product_data;
                unset($product_data_column['product_id']);
                $flag[]=Product_DataModel::getInstance()->edit(product_id_sons,$product_data_column);
            }
        }
        //product_image开始
        $product_image_lists=Product_ImageModel::getInstance()->find(array('product_id'=>$product_id));
        $flag[]=Plantform_ProductImageModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));//删除旧的图片
        $flag[]=Product_ImageModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));//删除旧的图片
        if(count($product_image_lists)>0){
            $product_image=array();
            $product_image_column=array();
            foreach($product_image_lists as $val){
                unset($val['id']);//去除商品id
                unset($val['product_id']);//去除商品id
                unset($val['product_image_id']);//去除商品id
                $product_image_column[]=$val;
                $val['product_id']=$plantform_product_id;
                $product_image[]=$val;
            }
            $flag[]=Plantform_ProductImageModel::getInstance()->add($product_image);
            if($product_id_sons){
                foreach($product_image_column as $key=>$image_item){
                    unset($image_item['store_id']);//去除商品id
                    $flag[]=Product_ImageModel::getInstance()->editCond(array('product_id'=>$product_id_sons),$image_item);
                }
            }
        }

        //product_index开始
        $product_index=Product_IndexModel::getInstance()->getOne($product_id);
        if($product_index){
            unset($product_index['product_id']);//去除商品id
            unset($product_index['id']);//去除商品id
            $product_index['product_id']    =   $plantform_product_id;
            $product_index['product_verify_id']         = $product_base['product_verify_id'];
            $product_index['product_sale_district_ids'] = '';
            $product_index['product_region_district_ids'] = '';

            $flag[]=Plantform_ProductIndexModel::getInstance()->save($product_index);
            if($product_id_sons){
                $product_index_column=$product_index;
                foreach($unset_array as $value){
                    if(isset($product_index_column[$value])){
                        unset($product_index_column[$value]);
                    }
                }
                $flag[]=Product_IndexModel::getInstance()->edit($product_id_sons,$product_index_column);
            }
        }
        //product_item开始
        $product_item_lists=Product_ItemModel::getInstance()->find(array('product_id'=>$product_id));
        $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));
        $spec_item_id=array();//product_spec_item表的信息
        if($product_item_lists){
            $product_item=array();
            $product_item_unset=array('item_id','product_id','item_quantity','item_enable','item_parent_id','item_from_item_id');
            $product_item_lists_son_all=array();
            if($product_id_sons){
                //查出所有同步item
                $product_item_lists_son_all=Product_ItemModel::getInstance()->find(array('product_id'=>$product_id_sons));
            }
            foreach($product_item_lists as $val){
                $val['item_from_item_id']=$val['item_id'];
                $val['product_id']=$plantform_product_id;
                $item_parent_id=$val['item_id'];
                unset($val['item_id']);
                unset($val['id']);
                unset($val['item_plantform_id']);
                $product_item[]=$val;
                $spec_item_id=array_merge($spec_item_id,array_column(array_column($val['item_spec'],'item'),'id'));
                if($product_id_sons){
                    foreach($product_id_sons as $product_id_son){
                        $product_item_lists_son=Product_ItemModel::getInstance()->findOne(array('item_parent_id'=>$item_parent_id,'product_id'=>$product_id_son));
                        foreach($product_item_unset as $value){
                            if(isset($val[$value])){
                                unset($val[$value]);
                            }
                        }
                        if($product_item_lists_son){
                            $flag[]=Product_ItemModel::getInstance()->edit($product_item_lists_son['item_id'],$val);
                            unset($product_item_lists_son_all[$product_item_lists_son['item_id']]);
                        }else{
                            $val['item_parent_id']  =$item_parent_id;
                            $val['product_id']      =$product_id_son;
                            $val['item_quantity']   =0;
                            $flag[]=Product_ItemModel::getInstance()->add($val);
                        }
                    }
                }
            }
            $item_id_del=array_column_unique($product_item_lists_son_all,'item_id');
            if ($item_id_del){
                $flag[]=Product_ItemModel::getInstance()->remove($item_id_del);
            }
            $flag[]=Plantform_ProductItemModel::getInstance()->add($product_item);
        }else{
            $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$plantform_product_id));
        }


        //product_spec_item开始
        $spec_item_id=array_values(array_unique($spec_item_id));
        if(count($spec_item_id)>0){
            $spec_item_lists=Product_SpecItemModel::getInstance()->get($spec_item_id);
            $product_spec_item=array();
            foreach($spec_item_lists as $key =>$val){
                unset($val['id']);
                $product_spec_item[]=$val;
            }
            $flag[]=Plantform_ProductSpecItemModel::getInstance()->save($product_spec_item);
        }

        //product_info开始
        $product_info=Product_InfoModel::getInstance()->getOne($product_id);
        if($product_info){
            unset($product_info['product_id']);//去除商品id
            unset($product_info['id']);//去除商品id
            $product_info['product_id']=$plantform_product_id;
            $flag[]=Plantform_ProductInfoModel::getInstance()->save($product_info);
            if($product_id_sons){
                $product_info_column=$product_info;
                foreach($unset_array as $value){
                    if(isset($product_info_column[$value])){
                        unset($product_info_column[$value]);
                    }
                }
                $flag[]=Product_InfoModel::getInstance()->edit($product_id_sons,$product_info_column);
            }
        }
        $flag[]=Product_BaseModel::getInstance()->edit($product_id,array('product_is_tmp'=>1));

        return is_ok($flag) ? $plantform_product_id : false;
    }
    /**
     * 根据product_base中的product_id删除库模板
     */
    public function removeSynProduct($product_id)
    {

        $flag[]=Product_BaseModel::getInstance()->edit($product_id,array('product_is_tmp'=>0));
        $plantform_product_base=$this->find(array('product_from_id'=>$product_id));
        if(count($plantform_product_base)==0){
            return true;
        }
        $product_ids=array_column_unique($plantform_product_base,'product_id');
        $flag[]=$this->remove($product_ids);
        $flag[]=Plantform_ProductDetailModel::getInstance()->remove($product_ids);
        $flag[]=Plantform_ProductDataModel::getInstance()->remove($product_ids);
        $flag[]=Plantform_ProductImageModel::getInstance()->removeCond(array('product_id'=>$product_ids));
        $flag[]=Plantform_ProductIndexModel::getInstance()->remove($product_ids);
        $flag[]=Plantform_ProductInfoModel::getInstance()->remove($product_ids);
        $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$product_ids));
        //删除用模板库的商品
        $lists=Product_BaseModel::getInstance()->find(array('product_plantform_id'=>$product_ids));
        foreach($lists as $key=>$val){
            $flag[]=Product_BaseModel::getInstance()->removeProduct($val['product_id']);
        }
        return is_ok($flag);
    }
    /**
     * 删除商品,平台权限
     * $product_id模板库的商品id
     */
    public function removeProduct($product_id)
    {
        $plantform_product_base=$this->getOne($product_id);
        if(!$plantform_product_base){
            return true;
        }
        $flag[]=Product_BaseModel::getInstance()->edit($plantform_product_base['product_from_id'],array('product_is_tmp'=>0));
        $flag[]=$this->remove($product_id);
        $flag[]=Plantform_ProductDetailModel::getInstance()->remove($product_id);
        $flag[]=Plantform_ProductDataModel::getInstance()->remove($product_id);
        $flag[]=Plantform_ProductImageModel::getInstance()->removeCond(array('product_id'=>$product_id));
        $flag[]=Plantform_ProductIndexModel::getInstance()->remove($product_id);
        $flag[]=Plantform_ProductInfoModel::getInstance()->remove($product_id);
        $flag[]=Plantform_ProductItemModel::getInstance()->removeCond(array('product_id'=>$product_id));
        //删除用模板库的商品
        $lists=Product_BaseModel::getInstance()->find(array('product_parent_id'=>$product_id));
        foreach($lists as $key=>$val){
            $flag[]=Product_BaseModel::getInstance()->removeProduct($val['product_id']);
        }
        return is_ok($flag);
    }
    /**
     * 同步商品数据
     *
     */
    public function useProduct($palnt_product_id,$product_type='1001',$store_row=array()){
        if(count($store_row)==0){
            $store_id = Zero_Perm::getStoreId();
            $store_row=Store_BaseModel::getInstance()->getOne($store_id);
        }
        $store_tran_type=Store_TransportTypeModel::getInstance()->findOne(array('store_id'=>$store_row['store_id']));
        if(count($store_tran_type)==0){
            $column_tran=array();
            $column_tran['transport_type_name']='通用全免';
            $column_tran['store_id']=$store_row['store_id'];
            $column_tran['chain_id']=0;
            $column_tran['transport_type_pricing_method']=1;
            $column_tran['transport_type_time']=date('Y-m-d H:i:s');
            $column_tran['transport_type_freight_free']=0;
            $column_tran['transport_type_buildin']=0;
            $column_tran['transport_type_free']=1;
            $transport_type_id=Store_TransportTypeModel::getInstance()->add($column_tran,true);
        }else{
            $transport_type_id=$store_tran_type['transport_type_id'];
        }

        $product_base=$this->getOne($palnt_product_id);
        if(!$product_base){
            throw new Exception('不存在该id的商品');
        }

        $product_base['product_parent_id']          =   $product_base['product_from_id'];  //来源商品id
        $product_base['product_is_tmp']             =   0;                  //不是模板
        $product_base['product_type']               =   $product_type;      //商品类型
        $product_base['store_id']                   =   $store_row['store_id'];     //店铺id
        $product_base['store_name']                 =   $store_row['store_name'];   //店铺名称
        $product_base['transport_type_id']          =   $transport_type_id;         //运费模板
        $product_base['product_state_id']           =   1002;                       //默认上架
        $product_base['product_sale_time']          =   date('Y-m-d H:i:s');//上架时间
        $product_base['product_plantform_id']       =   $palnt_product_id;//商品积分
        $product_base['product_is_distribution']    =   1;                          //一键分销的商品为1

        unset($product_base['product_id']);//去除商品id
        unset($product_base['id']);//去除商品id
        unset($product_base['product_from_id']);//模板库id
        $product_id=Product_BaseModel::getInstance()->add($product_base,true);
        //product_detail开始
        $flag=array();
        $product_detail=Plantform_ProductDetailModel::getInstance()->getOne($palnt_product_id);
        if($product_detail){
            unset($product_detail['product_id']);//去除商品id
            unset($product_detail['id']);//去除商品id
            $product_detail['product_id']=$product_id;
            $flag[]=Product_DetailModel::getInstance()->save($product_detail);
        }
        //product_data开始
        $product_data=Plantform_ProductDataModel::getInstance()->getOne($palnt_product_id);
        if($product_data){
            unset($product_data['product_id']);//去除商品id
            unset($product_data['id']);//去除商品id
            $product_data['product_id']=$product_id;
            $flag[]=Product_DataModel::getInstance()->save($product_data);
        }
        //product_image开始
        $product_image_lists=Plantform_ProductImageModel::getInstance()->find(array('product_id'=>$palnt_product_id));
        if(count($product_image_lists)>0){
            $product_image=array();
            foreach($product_image_lists as $val){
                unset($val['id']);//去除商品id
                unset($val['product_id']);//去除商品id
                unset($val['product_image_id']);//去除商品id
                $val['product_id']  =   $product_id;
                $val['store_id']    =   $product_base['store_id'] ;
                $product_image[]=$val;
            }
            $flag[]=Product_ImageModel::getInstance()->add($product_image);
        }else{
            $flag[]=Product_ImageModel::getInstance()->removeCond(array('product_id'=>$product_id));
        }

        //product_index开始
        $product_index=Plantform_ProductIndexModel::getInstance()->getOne($palnt_product_id);
        if($product_index){
            unset($product_index['product_id']);//去除商品id
            unset($product_index['id']);//去除商品id
            $product_index['product_id']    =   $product_id;
            $product_index['store_id']      =   $product_base['store_id'];
            $product_index['store_is_open'] =   1;
            $product_index['store_category_ids']        = '';
            $product_index['product_state_id']          = $product_base['product_state_id'];
            $product_index['store_is_selfsupport']      = $store_row['store_is_selfsupport'];
            $product_index['product_type']              = $product_base['product_type'];
            $flag[]=Product_IndexModel::getInstance()->save($product_index);
        }

        //product_item开始
        $Plantform_ProductSpecItemModel=Plantform_ProductSpecItemModel::getInstance();
        $product_info_spec=array();
        $Product_SpecItemModel=Product_SpecItemModel::getInstance();

        $product_item_lists=Plantform_ProductItemModel::getInstance()->find(array('product_id'=>$palnt_product_id));
        if(count($product_item_lists)>0){
            $product_item=array();
            foreach($product_item_lists as $val){
                $val['item_parent_id']=$val['item_from_item_id'];
                unset($val['item_id']);
                unset($val['id']);
                unset($val['item_from_item_id']);
                $val['product_id']=$product_id;
                $val['product_type']=$product_base['product_type'];
                $val['item_quantity']=0;
                if(count($val['item_spec'])>0){
                    foreach($val['item_spec'] as $key=>$value){
                        if(!isset($product_info_spec[$value['id']])){
                            $product_info_spec[$value['id']]['id']  =$value['id'];
                            $product_info_spec[$value['id']]['name']=$value['name'];
                            $product_info_spec[$value['id']]['item']=array();
                        }

                        $spec_item_id=$value['item']['id'];
                        $palnt_spec=$Plantform_ProductSpecItemModel->getOne($spec_item_id);
                        if($palnt_spec){
                            unset($palnt_spec['id']);
                            unset($palnt_spec['spec_item_id']);
                            unset($palnt_spec['store_id']);
                            $palnt_spec['store_id']=$store_row['store_id'];
                            $product_spec=$Product_SpecItemModel->findOne($palnt_spec);
                            if($product_spec){
                                $val['item_spec'][$key]['item']['id']=(string)$product_spec['spec_item_id'];
                                $product_spec_item_id=$val['item_spec'][$key]['item']['id'];
                            }else{
                                $product_spec_item_id=$Product_SpecItemModel->add($palnt_spec,true);
                                $val['item_spec'][$key]['item']['id']=$product_spec_item_id;
                            }
                            if(!isset($product_info_spec[$value['id']]['item'][$product_spec_item_id])){
                                $product_info_spec[$value['id']]['item'][$product_spec_item_id]['id']=$product_spec_item_id;
                                $product_info_spec[$value['id']]['item'][$product_spec_item_id]['name']=$val['item_spec'][$key]['item']['name'];
                            }
                        }
                    }
                }
                $product_item[]=$val;
            }
            $flag[]=Product_ItemModel::getInstance()->add($product_item);
        }else{
            $flag[]=Product_ItemModel::getInstance()->removeCond(array('product_id'=>$product_id));
        }
        //product_info开始
        $product_info=Plantform_ProductInfoModel::getInstance()->getOne($palnt_product_id);
        if($product_info){
            unset($product_info['product_id']);//去除商品id
            unset($product_info['id']);//去除商品id
            $product_info['product_id']=$product_id;
            if(count($product_info_spec)>0){
                foreach($product_info_spec as$key=>$val){
                    $product_info_spec[$key]['item']=array_values($val['item']);
                }
                $product_info_spec=array_values($product_info_spec);
            }
            $product_info['product_spec']=$product_info_spec;
            $flag[]=Product_InfoModel::getInstance()->save($product_info);
        }
        return is_ok($flag) ? $product_id : false;
    }

    public function listProductLikeGoods($column_row=array(), $sort=array(), $page=1, $rows=12, $show_type='SPU')
    {

        //$data = $this->listProductKey($column_row, $sort, $page, $rows);
        //var_dump($data['items']);
        $product_base_rows = array();

        if ('SKU' == $show_type)
        {
            //获取product_id
            //$product_id_row = array_column($data['items'], 'product_id');

            $product_id_row = $column_row['product_id'];

            if ($product_id_row)
            {
                //如下部分可用替代
                //$this->getProductInfo($product_id_row);

                //修改值 $column_row
                $product_base_rows = $this->get($product_id_row);

                //是否启用评论及统计数据
                $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

                if ($evaluation_enable)
                {
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel */
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['analytics_row'] = (array)@$product_analytics_rows[$k];
                    }
                }


                if (true)
                {
                    $Product_IndexModel = new Product_IndexModel();
                    $product_index_rows = $Product_IndexModel->get($product_id_row);

                    $Product_InfoModel  = new Product_InfoModel();
                    $product_info_rows  = $Product_InfoModel->get($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['is_virtual'] = $product_index_rows[$k]['kind_id'] != StateCode::PRODUCT_KIND_ENTITY;
                        $product_base_rows[$k]['kind_id'] = $product_index_rows[$k]['kind_id'];
                        $product_base_rows[$k]['product_sale_num'] = $product_index_rows[$k]['product_sale_num'];
                        $product_base_rows[$k]['store_product_cat_id'] = $product_index_rows[$k]['store_product_cat_id'];

                        $product_base_rows[$k]['product_spec'] = $product_info_rows[$k]['product_spec'];


                        foreach ($product_index_rows[$k]['activity_type_ids'] as $activity_type_id)
                        {
                            if ($activity_type_id)
                            {
                                $product_base_rows[$k]['activity_type_id'] = $activity_type_id;
                                $product_base_rows[$k]['activity_type_name'] = StateCode::getText($activity_type_id);
                                break;
                            }
                        }
                    }
                }



                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                //处理数组，根据product_id color_id  img 显示
                $product_color_img_rows = Zero_Utils_Array::map($product_image_rows, 'color_id', 'item_image_default', 'product_id');

                $color_id_row = array_column($product_image_rows, 'color_id');

                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row, 'color_id'=>$color_id_row, 'item_enable'=>StateCode::PRODUCT_STATE_NORMAL, 'item_is_default'=>1));

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    if (in_array($product_item_row['product_id'], $product_id_row))
                    {

                        $product_item_row['item_sale_price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['url'] = url('Product', 'detail', '',
                                                       'item_id=' . $product_item_row['item_id']);

                        $product_item_row['color_image'] = $product_color_img_rows[$product_item_row['product_id']][$product_item_row['color_id']];

                        //活动信息。item_color

                        $product_base_rows[$product_item_row['product_id']]['item_color'][] = $product_item_row;
                        $product_base_rows[$product_item_row['product_id']]['item_id'] = $product_item_row['item_id'];
                        $product_base_rows[$product_item_row['product_id']]['item_quantity'] = $product_item_row['item_quantity'];

                        //修正主图图片的当前图片
                        //$product_base_rows[$product_item_row['product_id']]['product_image'] = $product_item_row['color_image'];


                    }
                    else
                    {
                        if (!isset($product_base_rows[$product_item_row['product_id']]['item_color']))
                        {
                            $product_base_rows[$product_item_row['product_id']]['item_color'] = array();
                        }
                    }
                }

                //冗余计算SPU数量
                foreach ($product_id_row as $product_id)
                {
                    $product_base_rows[$product_id]['product_quantity'] = array_sum(array_column($product_base_rows[$product_id]['item_color'], 'item_quantity'));
                }
            }
        }
        else
        {
            //读取店铺及商品列表
            //$store_id_row = array_column_unique($data['items'], 'store_id');


            //获取product_id
            //$product_id_row = array_column($data['items'], 'product_id');
            $product_id_row = $column_row['product_id'];

            if ($product_id_row)
            {
                //如下部分可用替代
                //$this->getProductInfo($product_id_row);
                //var_dump($data['items']);
                //修改值 $column_row
                $product_base_rows = $this->get($product_id_row);

                //是否启用评论及统计数据
                $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

                if ($evaluation_enable)
                {
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel */
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);

                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['analytics_row'] = (array)@$product_analytics_rows[$k];
                    }
                }


                if (true)
                {
                    $Product_IndexModel = new Product_IndexModel();
                    $product_index_rows = $Product_IndexModel->get($product_id_row);

                    $Product_InfoModel  = new Product_InfoModel();
                    $product_info_rows  = $Product_InfoModel->get($product_id_row);


                    foreach ($product_base_rows as $k=>$product_base_row)
                    {
                        $product_base_rows[$k]['is_virtual'] = $product_index_rows[$k]['kind_id'] != StateCode::PRODUCT_KIND_ENTITY;
                        $product_base_rows[$k]['product_sale_num'] = $product_index_rows[$k]['product_sale_num'];
                        $product_base_rows[$k]['store_product_cat_id'] = $product_index_rows[$k]['store_product_cat_id'];

                        $product_base_rows[$k]['product_spec'] = $product_info_rows[$k]['product_spec'];

                        foreach ($product_index_rows[$k]['activity_type_ids'] as $activity_type_id)
                        {
                            if ($activity_type_id)
                            {
                                $product_base_rows[$k]['activity_type_id'] = $activity_type_id;
                                $product_base_rows[$k]['activity_type_name'] = StateCode::getText($activity_type_id);
                                break;
                            }
                        }
                    }
                }

                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                //处理数组，根据product_id color_id  img 显示
                $product_color_img_rows = Zero_Utils_Array::map($product_image_rows, 'color_id', 'item_image_default', 'product_id');

                $color_id_row = array_column($product_image_rows, 'color_id');
                //var_dump( $color_id_row );die;
                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row, 'color_id'=>$color_id_row, 'item_enable'=>1001, 'item_is_default'=>1));

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    if (in_array($product_item_row['product_id'], $product_id_row))
                    {

                        $product_item_row['item_sale_price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['url'] = url('Product', 'detail', '',
                                                       'item_id=' . $product_item_row['item_id']);

                        $product_item_row['color_image'] = $product_color_img_rows[$product_item_row['product_id']][$product_item_row['color_id']];

                        //活动信息。item_color

                        $product_base_rows[$product_item_row['product_id']]['item_color'][] = $product_item_row;
                        $product_base_rows[$product_item_row['product_id']]['item_id'] = $product_item_row['item_id'];
                        $product_base_rows[$product_item_row['product_id']]['item_quantity'] = $product_item_row['item_quantity'];

                        //修正主图图片的当前图片
                        //$product_base_rows[$product_item_row['product_id']]['product_image'] = $product_item_row['color_image'];


                    }
                    else
                    {
                        if (!isset($product_base_rows[$product_item_row['product_id']]['item_color']))
                        {
                            $product_base_rows[$product_item_row['product_id']]['item_color'] = array();
                        }
                    }
                }

                //冗余计算SPU数量
                foreach ($product_id_row as $product_id)
                {
                    $product_base_rows[$product_id]['product_quantity'] = array_sum(array_column($product_base_rows[$product_id]['item_color'], 'item_quantity'));
                }
            }
        }

        //活动判断, 折扣促销等等, 直接在info中冗余,提升效率

        $data['items'] = array_values($product_base_rows);

        return $data;
    }
}
