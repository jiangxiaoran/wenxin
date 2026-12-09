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
class Product_BaseModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_base';
    public $_tablePrimaryKey = 'product_id';
    public $_useCache        = false;

    public $fieldType = array('product_image_other'=>'DOT',/*'product_combo' => 'JSON',*/'colorimg' => 'JSON');

    // 查询条件
    public $column = [];

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_base_cond'=>array(
//            'item_id'=>null
        'store_id'=>null,
        'product_parent_id' => null,
        'product_state_id' => null,
        'product_verify_id'=>null,
        'product_is_behalf_delivery' => null,
        'product_is_distribution' => null,
        'product_id'=>null,
        'product_sale_time'=>null,
        'product_sort' => null ,
        'product_name'=>null,
        'product_type'=>null,
        'is_jd'=>null,
        'sort'=>null,
        'automatic_import'=>null,
        'product_admin_id'=>null,
        'sku_ids'=>null,
        'copy_product_id'=>null,
        'goods_source_id'=>null,
        'external_sku_id'=>null,

        ),
        'product_index_cond'=>array('product_sale_time'=>null,)
      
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
        
       
        $order = array();
        $order["sort"] = "DESC" ;
        $order["product_id"] = "DESC" ;
        $order = (array)$order  + (array)$sort ;



        $data = $this->lists($column_row, $order, $page, $rows);

        //

        //是否启用评论及统计数据
        $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

        if ($evaluation_enable)
        {
            $product_id_row = array_column_unique($data['items'], 'product_id');

            /* @var $Product_AnalyticsModel Product_AnalyticsModel */
            $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
            $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);

            foreach ($data['items'] as $id=>$product_row)
            {
                
                $data['items'][$id]['analytics_row'] =  (array)$product_analytics_rows[$product_row['product_id']];
            }
        }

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
            $Product_InfoModel = Product_InfoModel::getInstance();
            $product_info_rows = $Product_InfoModel->get($product_id);

            //Index
            //$Product_IndexModel = Product_IndexModel::getInstance();
            //$product_index_rows = $Product_IndexModel->get($product_id);

            //详情数据
            //$Product_DetailModel = Product_DetailModel::getInstance();
            //$product_detail_rows = $Product_DetailModel->get($product_id);

            //判断是否虚拟商品

            //判断是否虚拟商品
            /*
            $product_virtual_rows = array();
            $virtual_ids = array();

            foreach ($product_index_rows as $product_index_row)
            {
                if (StateCode::PRODUCT_KIND_ENTITY != $product_index_row['kind_id'])
                {
                    $virtual_ids[] = $product_index_row['kind_id'];
                }
            }

            if ($virtual_ids)
            {
                $product_virtual_rows = Product_ValidPeriodModel::getInstance()->get($virtual_ids);
            }
            */


            foreach ($product_base_rows as $id=>$product_row)
            {
                $product_base_rows[$id] = $product_row + (array)$product_info_rows[$product_row['product_id']];

                //(array)$product_index_rows[$product_row['product_id']] + (array)$product_detail_rows[$product_row['product_id']]

            }

            //规格值,默认,从product_data  product_spec 中读取信息, 此信息可以修改规格值Label, 此规格不需要全选就可以添加对应数据!!
            //规格(JSON)-规格、规格值、product_item_id  规格不需要全选就可以添加对应数据
            //$Product_SpecItemModel = new Product_SpecItemModel();
            //$Product_SpecItemModel->find(array('store_id'=>1, 'category_id'=>1), array('spec_item_order'=>'ASC'));

            /*
            product_data - product_spec
            [
                {'spec_id' : spec_name, 'item':[[spec_item_id, spec_item_name], [spec_item_id, spec_item_name]]},
                {'spec_id' : spec_name, 'item':[[spec_item_id, spec_item_name], [spec_item_id, spec_item_name]]},
            ]

            product_item_base - product_item_spec
            {
                spec_id:spec_item_id,
                spec_id:spec_item_id,
                spec_id:spec_item_id
            }
            */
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
           
           
                //商品数据
                $Product_InfoModel = new Product_InfoModel();
                $product_info_rows = $Product_InfoModel->get($product_id_row);

                //详情数据
                $Product_DetailModel = new Product_DetailModel();
                $product_detail_rows = $Product_DetailModel->get($product_id_row);


                //Index
                $Product_IndexModel = Product_IndexModel::getInstance();
                $product_index_rows = $Product_IndexModel->get($product_id_row);

                $Product_ItemModel = Product_ItemModel::getInstance();
                $product_item_rows = $Product_ItemModel->find(array('product_id'=>$product_id_row));
            
                $product_item_byid = array();
                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {

                $product_item_byid[$product_item_row['product_id']]['items'][] = $product_item_row;
                $product_item_byid[$product_item_row['product_id']]['product_quantity'] += $product_item_row["item_quantity"];
                $product_item_byid[$product_item_row['product_id']]['product_warn_quantity'] += $product_item_row["item_warn_quantity"];



                }



                //判断是否虚拟商品
                $product_virtual_rows = array();
                $virtual_ids = array();

                foreach ($product_index_rows as  $k => $product_index_row)
                {
                    if (StateCode::PRODUCT_KIND_ENTITY != $product_index_row['kind_id'])
                    {
                        $virtual_ids[] = $product_index_row['product_id'];
                    }

                    // 如果是阶梯产品，则

                    $step_salepricelist[] = ['mininums'=>"","product_sales_price"=>""] ;
                    if($product_index_row['is_step_saleprice'] == 1){

                        $where = [] ;
                        $where["product_id"] =  $product_index_row['product_id'] ;
                        $step_salepricelist = Product_StepSalepriceModel::getInstance()->getStepPriceList(getStepPriceList);
                    }
                    $product_index_rows[$k]["step_salepricelist"] = $step_salepricelist ;

                }

                if ($virtual_ids)
                {
                    $product_virtual_rows = Product_ValidPeriodModel::getInstance()->get($virtual_ids);
                }

                foreach ($product_all_rows as $id=>$product_row)
                {
                    $product_all_rows[$id] = $product_row + (array)@$product_info_rows[$id] + (array)@$product_detail_rows[$id] + (array)@$product_index_rows[$id] + (array)@$product_virtual_rows[$id];

                    $product_all_rows[$id]['items'] = array();
                    if($product_item_byid && isset($product_item_byid[$id])){
                        $product_all_rows[$id]['items'] = $product_item_byid[$id]["items"] ;
                        $product_all_rows[$id]['product_quantity'] = $product_item_byid[$id]["product_quantity"] ;
                    }
                }
                

                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    $product_all_rows[$product_image_row['product_id']]['spec_img'][$product_image_row['color_id']] = $product_image_row;
                }

                //$color_id_row = array_column($product_image_rows, 'color_id');


                //详情数据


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
//        throw new Zero_Exception_Db(json_encode($product_base));
        if( !$product_base || $product_base['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL ){
            return null;
        }

        //product_info
        $product_info = Product_InfoModel::getInstance()->getOne( $product_id );
        if( !$product_info ){
            return null;
        }

        //product_data
        $product_data = Product_DataModel::getInstance()->getOne( $product_id );
        if( !$product_data ){
            //return null;
        }

        //product_index
        $product_index = Product_IndexModel::getInstance()->getOne( $product_id );
        if( !$product_index ){
            //return null;
        }

        //product_detail
        $product_detail = Product_DetailModel::getInstance()->getOne( $product_id );
        if( !$product_detail ){
            //return null;
        }

        //product_image
        $product_image = Product_ImageModel::getInstance()->find( array('product_id'=>$product_id) );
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
		if(Zero_Perm::getUserId()){
			$user_level_rate = User_InfoModel::getInstance()->getUserLevelRate( Zero_Perm::getUserId() );
		}else{
			$user_level_rate = 1;
		}
				
				
        $item_rows = array();
        //$tables = array('Product_DetailModel', 'Product_ImageModel', 'Product_IndexModel', 'Product_AnalyticsModel', 'Store_ActivityItemModel', 'Product_InfoModel');

        if ($product_item_id)
        {
            //是否启用评论
            $evaluation_enable = Base_ConfigModel::getConfig('evaluation_enable', false);

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();
            $product_item_rows = $Product_ItemModel->get($product_item_id);


            if ($product_item_rows)
            {
                $product_id_row = array_column_unique($product_item_rows, 'product_id');
                $product_rows = $this->get($product_id_row);


                //商品数据
                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Product_InfoModel::getInstance();
                $product_info_rows = $Product_InfoModel->get($product_id_row);

                //活动数据, 判断活动相关
                /* @var $Store_ActivityItemModel Store_ActivityItemModel */
                $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
                $time = date("Y-m-d H:i:s");
                $where = array();
                $where["item_id"] = $product_item_id ;
                $where["activity_item_endtime:>="] = $time ;
                $where["activity_item_state"] = array(StateCode::ACTIVITY_STATE_NORMAL,StateCode::ACTIVITY_STATE_WAITING) ;
                $activity_item_rows = $Store_ActivityItemModel->find($where);

                $activity_item_rows = $Store_ActivityItemModel->fixActivityItemData($activity_item_rows);

                

                //评价信息
                if ($evaluation_enable)
                {
                    /* @var $Product_AnalyticsModel Product_AnalyticsModel */
                    $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();
                    $product_analytics_rows = $Product_AnalyticsModel->getAnalytics($product_id_row);
                }

                /* @var $Product_IndexModel Product_IndexModel */
                $Product_IndexModel = Product_IndexModel::getInstance();
                $product_index_rows = $Product_IndexModel->get($product_id_row);


                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //微信小程序端。
                if (i('frontend_id', 5) == 5)
                {
                    /* @var $Product_DetailModel Product_DetailModel */
                    $Product_DetailModel = Product_DetailModel::getInstance();
                    $product_detail_rows = $Product_DetailModel->get($product_id_row);
                }

                $plantform_fx_enable = Base_ConfigModel::getConfig('plantform_fx_enable');
                $plantform_fx_cps_rate_1 = Base_ConfigModel::getConfig('plantform_fx_cps_rate_1');
                $points_consume_rate = Base_ConfigModel::getConfig('points_consume_rate');


                /* @var $Product_DetailModel Product_DetailModel */
                $Product_DetailModel  = Product_DetailModel::getInstance();
                $product_detail_rows  = $Product_DetailModel->get($product_id_row);

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {

                    // 以产品店铺的id为准
                    $productbase = $product_rows[$product_item_row['product_id']];
                    $item_row['store_id'] = $productbase["store_id"] ;
                    $product_item_row['store_id'] = $productbase["store_id"] ;

                    // 获取自定义的规格图片信息
                     $proimg = $product_item_row["proimg"] ;
                     $item_spec = $product_item_row["item_spec"] ;
                     $color_id = 0 ;
                     foreach($item_spec as $k=>$v){
                         if($v["sformat"] == "image"){
                             $color_id = $v["item"]["id"] ;
                             break ;
                         }
                     }


                    //图片数据。
                    $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_item_row['product_id']));
                    //var_dump($product_image_rows);
                    $product_image_row = array();
                    $product_spec_image_row = array();

                    foreach ($product_image_rows as $product_image_temp_row)
                    {
                        $product_spec_image_row[$product_image_temp_row['color_id']] = $product_image_temp_row['item_image_default'];

                        // 如果设置了自定义的颜色，则使用自定义的颜色处理
                        if($color_id >0 && $color_id == $product_image_temp_row['color_id'] && $proimg){

                            $product_spec_image_row[$product_image_temp_row['color_id']] =  $proimg ;
                        }

                        if ($product_image_temp_row['color_id'] == $product_item_row['color_id'])
                        {

                            //$product_image_row = $Product_ImageModel->findOne(array('product_id'=>$product_item_row['product_id'], 'color_id'=>$product_item_row['color_id']));
                            //$product_image_row = $product_image_temp_row;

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

                        /******

                        $product_item_row['item_image_row'] = array_merge($product_item_row['item_image_row'],(array)$product_rows[$product_item_row['product_id']]['product_image_other']);
                        ****/
                       
                       // 如果图片更多图片存在，就已更多图片为准
                       // 因为主图里面存的也是更多图片的第一个图片信息

                       $product_item_row['item_image_row'] = $product_rows[$product_item_row['product_id']]['product_image_other'];

                    }

                    if($product_item_row['proimg']){
                        array_unshift($product_item_row['item_image_row'],$product_item_row['proimg']);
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
                            //库存
                            $product_item_row = $Product_ItemModel->getOne( $uniqid_row[0] );
                            $item_row['product_uniqid'][$id][3] = $product_item_row['item_quantity'];
                        }
                    }
                    $item_row['item_spec_name']         = implode(' ', (array)$item_row['item_name']);
                    $item_row['product_item_name']      = $item_row['product_name'] . ' ' .  $item_row['item_spec_name'];
                    $item_row['item_sale_price']        = $item_row['item_unit_price'];// todo pricessadsadasda
                    //是否虚拟
                    $item_row['access_user_level_id']   = @$product_index_rows[$product_item_row['product_id']]['access_user_level_id'];
                    $item_row['kind_id']                = @$product_index_rows[$product_item_row['product_id']]['kind_id'];
                    $item_row['is_virtual']             = @$product_index_rows[$product_item_row['product_id']]['kind_id'] == StateCode::PRODUCT_KIND_ENTITY ? 0 : 1;
                    //$item_row['activity_type_ids']      = @$product_index_rows[$product_item_row['product_id']]['activity_type_ids'];
                    //$item_row['item_name'] = $item_row['product_name'] . ' ' . implode(' ', $item_row['item_name']);
                    //修正product_spec 选中状态
                    $item_row['product_detail']                = @$product_detail_rows[$product_item_row['product_id']]['product_detail'];

                    if($user_level_rate){
                        
						$item_row['item_sale_price']   = round($item_row['item_sale_price'] * $user_level_rate,2);
                        $item_row['item_unit_price']   = round($item_row['item_unit_price'] * $user_level_rate,2);
                        //$item_row['item_market_price'] = round($item_row['item_market_price'] * $user_level_rate,2); 
                    }
						
						
                    //////////针对积分商品，列出spec,//////start 2020.08.12
                    $temp_activity_item_rows = current($activity_item_rows);
                    if($temp_activity_item_rows['activity_points_num'] > 0)//类型有点乱，暂时不用类型，直接通过所需积分判断是否为积分商品
                    {
                        $activity_item = $Store_ActivityItemModel::getInstance()->find(['product_id' => $product_item_row['product_id'], 'activity_item_state' => 1, 'activity_points_num:>' => 0]);
                        //unset($activity_item[$temp_activity_item_rows['activity_item_id']]);
                        $activity_product_spec = [];
                        foreach ($activity_item as $v)
                        {
                            $item = current($Product_ItemModel->get($v['item_id']));
                            $temp_item_spec_id = [];
                            foreach($item['item_spec'] as $v1)
                            {
                                $temp_item_spec_id[] = $v1['item']['id'];
                            }
                            sort($temp_item_spec_id);
                            $item = [];
                            $item[implode("-",$temp_item_spec_id)] = $v['activity_item_id'];
                            $activity_product_spec[] = $item;
                        }
                        $item_row['activity_product_spec'] = $activity_product_spec;
                    }

                    //////////针对积分商品，列出spec,//////end20.08.12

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
                    $item_row['activity_type_name']        = @$activity_item_rows[$item_row['item_id']]['activity_type_row']['activity_type_name'];
                    $item_row['activity_item_starttime']= @$activity_item_rows[$item_row['item_id']]['activity_item_starttime'];
                    $item_row['activity_item_endtime']    = @$activity_item_rows[$item_row['item_id']]['activity_item_endtime'];
                    $item_row['activity_item_state']    = @$activity_item_rows[$item_row['item_id']]['activity_item_state'];
                    $item_row['activity_pretime']         = @$activity_item_rows[$item_row['item_id']]['activity_pretime'];

                    if(StateCode::ACTIVITY_TYPE_POINT_SHOPPING == $item_row['activity_type_id']){
                        $item_row['activity_points_num'] = @$activity_item_rows[$item_row['item_id']]['activity_points_num'];
                    }

                // 距离活动开始时间 单位秒
                // 活动预告时间
                $item_row['activity_pretime_start'] = 0 ; 
                $curtime = time();
                if($item_row['activity_item_starttime'] && $item_row['activity_pretime'] && $item_row['activity_pretime'] !=0){
                    $activity_item_starttime = strtotime($item_row['activity_item_starttime']);
                    $activity_pretime = strtotime($item_row['activity_pretime']);
                    if($curtime >$activity_pretime && $curtime<$activity_item_starttime){
                        $item_row['activity_pretime_start'] = $activity_item_starttime - $curtime ;
                    }
                }



                    
                    $product_index_rowsInfo = $product_index_rows[$product_item_row['product_id']] ;
                   
                     // 活动销量
                     // 默认先显示商品的销量吧
                     if($item_row['activity_id'] >0){
                        $activity_salenum =$product_index_rowsInfo["product_sale_num"];
                        $activity_item_row = (array)@$activity_item_rows[$item_row['item_id']];
                        if($activity_item_row["activity_salenum"]){
                            $activity_salenum = $activity_item_row["activity_salenum"] ;
                        }
                        $item_row['activity_salenum']   = $activity_salenum ;
                     }else{
                        $item_row['activity_salenum']  = 0 ;
                     }






                    $gift_item_ids = array();
                     //预售
                    if(StateCode::ACTIVITY_TYPE_PRE == $item_row['activity_type_id']){
                        if($item_row['activity_item_row']['activity_rule']['balance_endtime']<=get_date()){
                            //活动已经结束
                            $item_row['activity_id']                 = '';
                            $item_row['activity_type_id']            = '';
                            $item_row['activity_item_row']           = array();
                            $item_row['activity_type_name']        = '';
                            $item_row['activity_item_starttime']= '';
                            $item_row['activity_item_endtime']    = '';
                             $item_row['activity_item_state']    ='';
                            $item_row['activity_pretime']  = '';
                        } 
                    }

                    // 买即送
                    if (StateCode::ACTIVITY_TYPE_GIFT == $item_row['activity_type_id'] && $item_row['activity_id'])
                    {
                        foreach ($item_row['activity_item_row']['activity_rule']['rule'] as $rule)
                        {
                            $gift_item_ids = array_merge($gift_item_ids, $rule['item']);
                        }

                        if ($gift_item_ids)
                        {
                            $item_row['activity_item_row']['activity_rule']['item_rows'] = Product_BaseModel::getInstance()->getProductByItemId($gift_item_ids);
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
                            $item_row['activity_item_row']['activity_rule']['item_rows'] = Product_BaseModel::getInstance()->getProductByItemId($bargain_item_ids);
                        }
                    }

                    // 限时折扣
                    if (StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT == $item_row['activity_type_id'] && $item_row['activity_id']) {
                        $activity_row = $activity_item_rows[$item_row['item_id']];
                       
                       $item_row['item_sale_price'] = $activity_row["activity_item_price"] ;
                        
                       /******
                        foreach ($activity_row['activity_rule']['discount'] as $discount_item) {

                            if ($item_row['item_id'] == $discount_item['item_id']) {
                                $item_row['item_sale_price'] = $discount_item['price'];
                            }

                        }
                        *****/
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

                        // 读取当前用户的参团情况及团参加人数情况
                        if ($gb_id) {
                            $gd_row = Activity_GroupbookingModel::getInstance()->getOne($gb_id);
                            $item_row['activity_item_row']['gb_amount_quantity'] = $gd_row['gb_amount_quantity'];
                            $item_row['activity_item_row']['gb_endtime'] = $gd_row['gb_amount_quantity'];
                        }

                        //读取正在当前活动正在拼的团
                        $group_rows = Activity_GroupbookingModel::getInstance()->getGroupLists(array('activity_id'=>$item_row['activity_id'],'gb_enable'=>2,'gb_endtime:>='=>date('Y-m-d H:i:s')),array('gb_id'=>'DESC'),1,10);
                        
                        foreach ($group_rows['items'] as $group_key => $group_item) {
                            $group_history_row = Activity_GroupbookingHistoryModel::getInstance()->findOne(array('gb_id' => $group_item['gb_id'],'user_id' => $group_item['user_id']));

                            if(!$group_history_row || !$group_history_row['gbh_flag'] ){
                                unset($group_rows['items'][$group_key]);
                            }
                        }
                        $item_row['activity_item_row']['group_rows'] = array_values($group_rows['items']);

                        $success_num = Activity_GroupbookingHistoryModel::getInstance()->getNum(array('activity_id' => $item_row['activity_id'],'gb_enable' => 1));
                        $item_row['activity_item_row']['success_num'] = $success_num;

                    }

                    //plus会员
                    $Plus_ProductItemModel = new Plus_ProductItemModel();
                    $plus_product_item = $Plus_ProductItemModel->findOne(array('item_id'=>$item_row['item_id']));
                    if(in_array($item_row['item_id'],$plus_product_item)&&$plus_product_item['plusy_product_state']==1){
                        $item_row['plus_item_price'] = $plus_product_item['plus_item_price'];
                        $item_row['plus_save_price'] = $item_row['item_sale_price'] - $item_row['plus_item_price'];
                    }
                    $Plus_ConponItemModel = new Plus_ConponItemModel();
                    $plus_conpon = $Plus_ConponItemModel->find(array('type'=>1));
                    $conpon_amount = array_column($plus_conpon, 'amount');
                    if($conpon_amount){
                         $item_row['plus_pos'] = max($conpon_amount);
                    }
                   

                    //end 活动相关， 修正活动赠品数据

                    $item_row['if_cart']                     = 1;  //是否可以放入购物车

                    $item_row['category_id']      = $product_index_rows[$product_item_row['product_id']]['category_id'];
                    //$item_row['product_sale_district_ids']      = $product_index_rows[$product_item_row['product_id']]['product_sale_district_ids']; //销售区域

                    if ($evaluation_enable)
                    {
                        $item_row['analytics_row']             = @$product_analytics_rows[$product_item_row['product_id']];
                    }
                    else
                    {
                        $item_row['analytics_row'] = array();
                    }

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

                    // 查询商品的阶梯价格
                    $item_row['is_step_saleprice']                = @$product_index_rows[$product_item_row['product_id']]['is_step_saleprice'];
                    if($item_row['is_step_saleprice'] == 1){
                        $where = [] ;
                        $where["product_id"] = $item_row['product_id'] ;
                        $stepsalepricelist = Product_StepSalepriceModel::getInstance()->getLabelStepPRiceList($where,  $item_row);
                        if($stepsalepricelist){
                        }else{
                            $stepsalepricelist = [] ;
                        }
                        $item_row['stepsalepricelist'] = $stepsalepricelist ;
                    }else{
                        $item_row['stepsalepricelist'] = [] ;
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
        
        $sort = grid_sort();
        //$sort = grid_sort();
        $column  = $this ->column ;
        //print_r($sort);die;

        $lat=0;
        $lng=0;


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

        if(isset($column["product_verify_id"])){
            $column_row['product_verify_id'] = $column["product_verify_id"] ;
        }
        if(isset($column["product_state_id"])){
            $column_row['product_state_id'] = $column["product_state_id"] ;
        }

        if(isset($column["lat"]) && isset($column["lng"])){
            $lat = $column["lat"];
            $lng = $column["lng"];
        }



        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //MySQL5.6 INNODB支持全文索引.
        //if ($assist_row = r('assist_row'))


        if ($assist_row = r('assist'))
        {
            foreach ($assist_row as $id)
            {
                $column_row['product_assist_data:FIND_IN_SET'][] = $id;
            }
            
            //$column_row['product_assist_data:MATCH'] = $assist_row;  //全文索引
            //$column_row['product_assist_data'] = array(array(424243, 422222), array(422222));  //全文索引
            //$column_row['product_assist_data'] = $product_assist_data;
            //var_dump($column_row);die;
        }

        //价格范围
        $price_from = f('price_from');
        $price_to = f('price_to');

        if ($price_from || $price_to)
        {   
            // 这个不能用注释掉
           // $column_row['product_unit_price:BETWEEN'] = array(max($price_from, 0), min($price_to, 9999999));
              if($price_from >=0){
                $column_row['product_unit_price:>='] =  $price_from ;
              }

               if($price_to >=0){
                $column_row['product_unit_price:<='] =  $price_to ;
              }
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

//        if ($store_category_ids = r('store_category_ids'))
//        {
//            $store_category_ids = array_filter((array)$store_category_ids);
//            $column_row['store_category_ids:FIND_IN_SET'] = $store_category_ids;
//        }

        if($store_category_ids = i('store_category_ids')){

            $store_category_id_row[] = $store_category_ids;

            if($store_id)
            {
                $sub_store_category_id_row = Store_ProductCategoryModel::getInstance()->getCategoryIdByParentId($store_id,$store_category_ids);

                $store_category_id_row = array_merge($store_category_id_row,$sub_store_category_id_row);
            }

            $column_row['store_product_cat_id'] = $store_category_id_row;
        }

        if($category_ids=r("category_id") && $category_ids && $category_ids !='' )
        {
           $category_ids = array_filter((array)$category_ids);
            $column_row['category_id:IN'] = $category_ids;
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

        if(isset($_FILES['img']))
        {
            $filename = $_FILES['img']['name'];
            $tmpname  = $_FILES['img']['tmp_name'];
            $file_path = './search_imgs/'.time().$filename;
            if (move_uploaded_file($tmpname, $file_path))
            {
                $hash  = Zero_Utils_Image::getHashValue($file_path);
                $hash1 = substr($hash,0,4);
                $hash2 = substr($hash,4,4);
                $hash3 = substr($hash,8,4);
                $hash4 = substr($hash,12,4);
                $sql   = "SELECT product_id,(BIT_COUNT((CONV(`img_hash1`,16,10)^CONV('".$hash1."',16,10))) + BIT_COUNT((CONV(`img_hash2`,16,10)^CONV('".$hash2."',16,10))) + BIT_COUNT((CONV(`img_hash3`,16,10)^CONV('".$hash3."',16,10))) + BIT_COUNT((CONV(`img_hash4`,16,10)^CONV('".$hash4."',16,10)))) as hamming_distance FROM `shop_product_image` where img_hash1 != '' HAVING hamming_distance < 10 ORDER BY `hamming_distance` ASC limit 20";
                //die($sql);
                $result = $this->sql->getAll($sql);
                $product_ids = array_column($result,'product_id');
               //var_dump($product_ids);die;
                $column_row['product_id:IN'] = $product_ids;
            }
        }

        if ($keyword = s('keyword', s('keywords')))
        {
            $keyword = trim($keyword);
//            $product_name_index = Zero_Utils_String::segmentWord($keyword);
            $words = Zero_Utils_WordSegmentation::segmentWord($keyword);
            if(is_array($words))
            {
                $product_name_index = array_column($words,"word");
                $product_name_index  = implode(",",$product_name_index);
                if($product_name_index)
                {
                     $column_row['product_name_index:LIKE']='%' . $product_name_index . '%';
                }else{
                    $column_row['product_name_index:LIKE']='%' . $keyword. '%';
                }
                // var_dump($product_name_index);die;
                // $column_row['product_name_index'] = $product_name_index ? $product_name_index : $keyword;  //全文索引
            }
            else
            {
                $column_row['product_name:LIKE'] = '%' . $keyword . '%';
            }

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
                if($store_ids)
                {
                    $column_row['store_id'] = $store_ids;
                }

            }
        }

        // 优化城市分站的东西
        if ($store_id)
        {
            $column_row['store_id'] = $store_id;
        }
        else if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }


        // 活动类型
        $activity_type_id = s("activity_type_id");
        if($activity_type_id){
            $Store_ActivityBaseModel = new Store_ActivityBaseModel();
            $Store_ActivityItemModel = new Store_ActivityItemModel();
            $where = array();
            $where["activity_type_id"] = $activity_type_id;
            $where["activity_starttime:<="] = date("Y-m-d H:i:s");
            $where["activity_endtime:>="] = date("Y-m-d H:i:s");
            $activityAct = $Store_ActivityBaseModel -> find($where);
            $activity_ids = array_column($activityAct,"activity_id");

            $where = array();
            $where["activity_type_id"] = $activity_type_id;
            $where["activity_id:IN"] = $activity_ids;
            $listAcitivtyItem = $Store_ActivityItemModel -> find($where);
            $activity_product_ids = array_column($listAcitivtyItem,"product_id");
            if($column_row['product_id:IN'] && is_array($column_row['product_id:IN'])){
                 $product_id_old = $column_row['product_id:IN'] ;
                 // 取出交集
                 $activity_product_ids = array_intersect($product_id_old, $activity_product_ids);
                 $activity_product_ids = array_values($activity_product_ids);
            }
            $column_row['product_id:IN'] = $activity_product_ids;
        }
        $activity_type=s("activity_type");
        if($activity_type){
            $activity_type=[1124,1123,1102,1101,1107,1109,1122,1103,1142];
            $Store_ActivityBaseModel = new Store_ActivityBaseModel();
            $Store_ActivityItemModel = new Store_ActivityItemModel();
            $where = array();
            $where["activity_type_id"] = $activity_type;
            $where["activity_starttime:<="] = date("Y-m-d H:i:s");
            $where["activity_endtime:>="] = date("Y-m-d H:i:s");
            $where["activity_state"] =1;
            $activityAct = $Store_ActivityBaseModel -> find($where);
            $activity_ids = array_column($activityAct,"activity_id");
      
            $where = array();
            $where["activity_type_id"] = $activity_type;
            $where["activity_id:IN"] = $activity_ids;
            $where["activity_item_state"] =1;
            $where["activity_item_starttime:<="] = date("Y-m-d H:i:s");
            $where["activity_item_endtime:>="] = date("Y-m-d H:i:s");
            $listAcitivtyItem = $Store_ActivityItemModel -> find($where);
            $activity_product_ids = array_column($listAcitivtyItem,"product_id");
            if($column_row['product_id:IN'] && is_array($column_row['product_id:IN'])){
                 $product_id_old = $column_row['product_id:IN'] ;
                 // 取出交集
                 $activity_product_ids = array_intersect($product_id_old, $activity_product_ids);
                 $activity_product_ids = array_values($activity_product_ids);
            }
            $column_row['product_id:IN'] = $activity_product_ids;
        }
        
        // 如果店铺ID存在，那么这个店铺可能是普通店铺 也可能是供货商店铺信息
            $store_id = Zero_Perm::getStoreId();
        if(!is_array($column_row['store_id']) && $column_row['store_id'] >0 && $store_id >0){
             unset($column_row['product_type']);
             $column_row['product_type:IN'] = array(StateCode::PRODUCT_TYPE_SUPPLIER,StateCode::PRODUCT_TYPE_GENERAL);
        }

        if($product_type = s("product_type")){
            unset($column_row['product_type']);
            unset($column_row['product_type:IN']);
            $column_row['product_type'] = $product_type ;
        }

        $product_stock_status = s('product_stock_status');
        if($product_stock_status == 1){
          $where = [];
          $where["item_quantity:>"] = 0 ;
          $listitems = Product_ItemModel::getInstance() ->getInfoBySql($where);
          if($listitems){
              $product_ids = array_column($listitems,"product_id");
          }else{
              $product_ids = [0];
          }
          $column_row['product_id:IN'] = $product_ids;

        }

        $data = $this->listProduct($column_row, $sort, $page, $rows, $show_type, $lat,$lng);
        //根据店铺等级给商品重新做排名
         // 功能有有问题，屏蔽掉
         /*****
        $Store_BaseModel = new Store_BaseModel();
        $Base_StoreGradeModel = new Base_StoreGradeModel();
        $store_base = $Store_BaseModel->find();
        //根据等级排名查询店铺等级
        $store_grade = $Base_StoreGradeModel->lists(array(),array('store_grade_fee'=>'DESC'),1,100);
        $store_grade_ids = array_column($store_grade['items'],'store_grade_id');
        $store_ids = array();
        foreach ($store_grade_ids as $key => $value) {
            foreach ($store_base as $k => $v) {
                if($v['store_grade_id']==$value){
                    $store_ids[] = $v['store_id'];
                }
            }
        }
        $new_data = [];
        foreach ($store_ids as $key => $value) {
            foreach ($data['items'] as $k => $v) {
                if($v['store_id']==$value){
                    $new_data[] = $v;
                }
            }
        }
        
        $data['items'] = $new_data;
          * ****/

    
        if ($data['page'] == $data['total'])
        {
            $data['hasmore'] = false;
        }
        else
        {
            $data['hasmore'] = true;
        }
        $data['store_grade_ids'] = $store_grade_ids;
        $data['store_ids'] = $store_ids;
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
    public function listProductKey($column_row=array(), $sort=array(), $page=1, $rows=20,$lat=0, $lng=0)
    {
        /*
        SELECT shop_product_index.product_id,
            shop_product_index.product_name,
            shop_product_index.store_id,
            shop_product_index.store_is_open,
            shop_product_index.shop_category_id,
            shop_product_index.category_id,
            shop_product_index.category_id_1,
            shop_product_index.category_id_2,
            shop_product_index.category_id_3,
            shop_product_index.category_id_4,
            shop_product_index.type_id,
            shop_product_index.product_quantity,
            shop_product_index.product_warn_quantity,
            shop_product_index.brand_id,
            shop_product_index.product_service_type_ids,
            shop_product_index.product_state_id,
            shop_product_index.product_verify_id,
            shop_product_index.product_is_invoices,
            shop_product_index.product_is_return,
            shop_product_index.product_is_recommend,
            shop_product_index.product_is_pre_sale,
            shop_product_index.product_is_virtual,
            shop_product_index.活动状态冗余数据,
            shop_product_index.contract_type_ids_1,
            shop_product_index.contract_type_ids_2,
            shop_product_index.contract_type_ids_3,
            shop_product_index.contract_type_ids_4,
            shop_product_index.product_assist_data,
            shop_product_index.product_add_time,
            shop_product_index.product_unit_price,
            shop_product_index.product_sale_num,
            shop_product_index.product_favorite_num,
            shop_product_index.product_sale_district_ids,
            shop_product_index.product_freight,
            shop_product_index.product_evaluation_num,
            shop_product_assist_index.product_assist_index_id
        FROM
            shop_product_index LEFT OUTER JOIN shop_product_assist_index ON shop_product_index.product_id = shop_product_assist_index.product_id
        WHERE
            shop_product_assist_index.product_assist_index_id IS NOT NULL
        */

        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //FIND_IN_SET, 默认可以通过这么搜索,但是FIND_IN_SET 还不如LEFT JOIN查询效率高. 可以直接使用SPHINX替代,方便.

        //MySQL5.6 INNODB支持全文索引.
        /*
         SELECT * FROM shop_product_index WHERE MATCH(product_assist_data) AGAINST('424243');

            主要特性
            下面是标准的全文索引搜索的主要特性:
            1.排除重复词语
            2.排除长度小于4的词语  -- assist id 初始从1001 开始
            3.排除在多于一半记录中出现的词语(就是说只要要有3条记录)
            4.带连字符的词语被认为两个词语
            5.结果按照关联度降序返回
            6.忽略列表中的词语也被从搜索结果中排除.忽略列表基于普通的英文单词,因此如果你的数据用作不同的目的,你可能希望改变忽略列表.不幸的是,这样作并 不容易.你需要编辑文件myisam/ft_static.c,重新编辑MySQL,并重建索引!这里有一个忽略列表.注意,这些在不同的版本里有所更 改.
         */
        //支持全文索引
        if (Base_ConfigModel::getConfig('db_is_fulltext') && $this->sql->getDb()->hasCap('fulltext'))
        {
            $symbol = 'MATCH';
            //$symbol = 'FIND_IN_SET';
        }
        else
        {
            $symbol = 'FIND_IN_SET';
        }
        $symbol = 'MATCH';
        if (isset($column_row['category_id']) && $column_row['category_id'])
        {
            //
            $category_id_row = array_column_unique(Base_ProductCategoryModel::getInstance()->getCategoryByParentId($column_row['category_id']), 'category_id');
            $category_id_row[] = $column_row['category_id'];

            $column_row['category_id'] = $category_id_row;
        }

        /*
        if (isset($column_row['product_assist_data']))
        {
            $column_row['product_assist_data:' . $symbol] = $column_row['product_assist_data'];  //全文索引
            unset($column_row['product_assist_data']);
        }

        if (isset($column_row['product_sale_district_ids']))
        {
            $column_row['product_sale_district_ids:' . $symbol] = $column_row['product_sale_district_ids'];  //全文索引
            unset($column_row['product_sale_district_ids']);
        }

        if (isset($column_row['product_name_index']))
        {
            $column_row['product_name_index:' . $symbol] = $column_row['product_name_index'];  //全文索引
            unset($column_row['product_name_index']);
        }
        */

        $dot_row = array('access_user_level_id','product_assist_data', 'product_sale_district_ids', 'product_name_index', 'product_region_district_ids', 'contract_type_ids', 'activity_type_ids', 'product_tags', 'store_category_ids');

        foreach ($dot_row as $filed_name)
        {
            if (isset($column_row[$filed_name]))
            {
                is_array($column_row[$filed_name]) ? '' : $column_row[$filed_name] = array($column_row[$filed_name]);
                $column_row[$filed_name . ':' . $symbol] = $column_row[$filed_name];
                unset($column_row[$filed_name]);
            }
        }
        // 分类搜索
        if($column_row["category_id"]){
           unset($column_row["category_id:IN"]);
        }
    
        //搜索，获取商品Id
        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();



        if($lat && $lng){
            // 按照距离查询商品信息
            $data = $Product_IndexModel->getNearShopGoods($column_row, $sort, $page, $rows,$lat , $lng);
            $items = [] ;
            foreach($data["items"] as $k=>$v){
                $items[] = $v["product_id"];
            }
            $data["items"] = $items ;
        }else{
            $data = $Product_IndexModel->listKey($column_row, $sort, $page, $rows);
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
    public function listProduct($column_row=array(), $sort=array(), $page=1, $rows=12, $show_type='SPU',$lat=0, $lng=0)
    {
		
		if(Zero_Perm::getUserId()){
			$user_base_row = User_BaseModel::getInstance()->getOne(Zero_Perm::getUserId());
			
			if($user_base_row['user_is_admin'] != 1)
			{
				$user_level_rate = User_InfoModel::getInstance()->getUserLevelRate(Zero_Perm::getUserId());
				
				$user_info_row = User_InfoModel::getInstance()->getOne(Zero_Perm::getUserId());
				if($user_info_row['user_level_id']){
					$column_row['access_user_level_id:FIND_IN_SET'] = $user_info_row['user_level_id'];
				}else if($user_info_row['user_level_id'] == 0){
					$column_row['access_user_level_id:FIND_IN_SET'] = $user_info_row['user_level_id'];
				}
			}
			
		}else{
			$user_level_rate = 1;
			$column_row['access_user_level_id:FIND_IN_SET'] = 1;
		}
		
        $order = array();
        $order = (array)$order  + (array)$sort ;
        //$order["sort"] = "DESC" ;

        $data = $this->listProductKey($column_row, $order, $page, $rows,$lat, $lng);
        $data['sort'] = $sort;

        $product_base_rows = array();


        if ('SKU' == $show_type)
        {
            //获取product_id
            //$product_id_row = array_column($data['items'], 'product_id');

            $product_id_row = $data['items'];

            if ($product_id_row)
            {
                $where = array();
                $where["product_id:IN"] = $product_id_row ;
                $list = $this->find($where);
                // 重新排序数据信息
                // 因为排序，所以这么写
                $product_base_rows = array();
                foreach($product_id_row as $k=>$v){
                   if(isset($list[$v])){
                        $product_base_rows[$v] = $list[$v] ;
                   }
                }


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
                    /*
                    //商品数据
                    $Product_InfoModel = new Product_InfoModel();
                    $product_info_rows = $Product_InfoModel->get($product_id_row);

                    //详情数据
                    $Product_DetailModel = new Product_DetailModel();
                    $product_detail_rows = $Product_DetailModel->get($product_id_row);

                    foreach ($product_base_rows as $id=>$product_row)
                    {
                        $product_base_rows[$id] = $product_row + (array)$product_info_rows[$product_row['product_id']] + (array)$product_detail_rows[$product_row['product_id']];
                    }
                    */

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
                        $product_base_rows[$k]['sales_virtual_nums'] = $product_info_rows[$k]['sales_virtual_nums'];
                        if($product_base_rows[$k]['sales_virtual_nums']>0){
                        }else{
                            $product_base_rows[$k]['sales_virtual_nums'] = 0 ;
                        }
                        foreach ($product_index_rows[$k]['activity_type_ids'] as $activity_type_id)
                        {
                            if ($activity_type_id)
                            {
                                $product_base_rows[$k]['activity_type_id'] = $activity_type_id;
                                $product_base_rows[$k]['activity_type_name'] = StateCode::getText($activity_type_id);
                                break;
                            }
                        }

                        foreach ($product_index_rows[$k]['product_tags'] as $product_tag)
                        {
                            if ($product_tag)
                            {
                                if($product_tag == StateCode::PRODUCT_TAG_NEW)
                                {
                                    $product_tag_name = "新品上架";
                                }
                                else if($product_tag == StateCode::PRODUCT_TAG_REC)
                                {
                                    $product_tag_name = "热卖推荐";
                                }
                                else if($product_tag == StateCode::PRODUCT_TAG_BARGAIN)
                                {
                                    $product_tag_name = "清仓优惠";
                                }
                                else
                                {
                                    $product_tag_name = $product_tag;
                                }
                                $product_base_rows[$k]['product_tag'][] = $product_tag_name;
                                break;
                            }
                        }


                        $product_base_rows[$k]['store_latitude'] = $product_index_rows[$k]['store_latitude'];
                        $product_base_rows[$k]['store_longitude'] = $product_index_rows[$k]['store_longitude'];
                        $product_base_rows[$k]['store_addressdetails'] = $product_index_rows[$k]['store_addressdetails'];

                        // 计算距离
                        $distance =0;
                        if($lat && $lng){
                            $from =[$lat,$lng];
                            $to = [$product_base_rows[$k]['store_latitude'] ,$product_base_rows[$k]['store_longitude'] ] ;
                            $distance = $this ->get_distance($from,$to);
                        }
                        $product_base_rows[$k]['distance'] = $distance;




                    }
                }



                //获取显示的规格
                $Product_ImageModel = Product_ImageModel::getInstance();
                $product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id_row));

                //处理数组，根据product_id color_id  img 显示
                $product_color_img_rows = Zero_Utils_Array::map($product_image_rows, 'color_id', 'item_image_default', 'product_id');

                $color_id_row = array_column($product_image_rows, 'color_id');

                $Product_ItemModel = Product_ItemModel::getInstance();
                $column_row = [];
                $column_row["product_id"] = $product_id_row ;
                $column_row["color_id"] = $color_id_row ;
                $column_row["item_enable"] = StateCode::PRODUCT_STATE_NORMAL ;
                $column_row["item_is_default"] = 1 ;

                $orderbyitem = [] ;
                $orderbyitem["item_unit_price"] = "ASC";
                $product_item_rows = $Product_ItemModel->find($column_row,$orderbyitem);
                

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
                
                $where = array();
                $where["product_id:IN"] = $product_id_row ;
                $list = $this->find($where);
                // 重新排序数据信息
                // 因为排序，所以这么写
                $product_base_rows = array();
                foreach($product_id_row as $k=>$v){
                   if(isset($list[$v])){
                        $product_base_rows[$v] = $list[$v] ;
                   }
                }

    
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
                        $product_base_rows[$k]['sales_virtual_nums'] = $product_index_rows[$k]['sales_virtual_nums'];
                        if($product_base_rows[$k]['sales_virtual_nums']>0){
                        }else{
                            $product_base_rows[$k]['sales_virtual_nums'] = 0 ;
                        }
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
                        foreach ($product_index_rows[$k]['product_tags'] as $product_tag)
                        {
                            if ($product_tag)
                            {
                                if($product_tag == StateCode::PRODUCT_TAG_NEW)
                                {
                                    $product_tag_name = "新品上架";
                                }
                                else if($product_tag == StateCode::PRODUCT_TAG_REC)
                                {
                                    $product_tag_name = "热卖推荐";
                                }
                                else if($product_tag == StateCode::PRODUCT_TAG_BARGAIN)
                                {
                                    $product_tag_name = "清仓优惠";
                                }
                                else
                                {
                                    $product_tag_name = $product_tag;
                                }
                                $product_base_rows[$k]['product_tag'][] = $product_tag_name;
                                break;
                            }
                        }


                        $product_base_rows[$k]['store_latitude'] = $product_index_rows[$k]['store_latitude'];
                        $product_base_rows[$k]['store_longitude'] = $product_index_rows[$k]['store_longitude'];
                        $product_base_rows[$k]['store_addressdetails'] = $product_index_rows[$k]['store_addressdetails'];

                        // 计算距离
                        $distance =0;
                        if($lat && $lng){
                            $from =[$lat,$lng];
                            $to = [$product_base_rows[$k]['store_latitude'] ,$product_base_rows[$k]['store_longitude'] ] ;
                            $distance = $this ->get_distance($from,$to);
                        }
                        $product_base_rows[$k]['distance'] = $distance;

						if($user_level_rate){
                            //$product_base_rows[$k]['product_market_price'] = round( $product_base_rows[$k]['product_market_price'] * $user_level_rate,2);
                            $product_base_rows[$k]['product_unit_price']   = round( $product_base_rows[$k]['product_unit_price'] * $user_level_rate,2);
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

                $column_row = [];
                $column_row["product_id"] = $product_id_row ;
                $orderbyitem = [] ;
                $orderbyitem["item_unit_price"] = "DESC";


                $product_item_rows = $Product_ItemModel->find($column_row,$orderbyitem);
               


                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                   
                    if (in_array($product_item_row['product_id'], $product_id_row))
                    {

                        $product_item_row['item_sale_price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['price'] = $product_item_row['item_unit_price'];// todo pricessadsadasda
                        $product_item_row['url'] = url('Product', 'detail', '',
                                                       'item_id=' . $product_item_row['item_id']);

						if($user_level_rate){
							$product_item_row['item_sale_price'] = round($product_item_row['item_sale_price'] * $user_level_rate,2);
							$product_item_row['price'] = round($product_item_row['price'] * $user_level_rate,2);
						   // $product_item_row['item_market_price'] = round($product_item_row['item_market_price'] * $user_level_rate,2);
						}
						
                        $product_item_row['color_image'] = $product_color_img_rows[$product_item_row['product_id']][$product_item_row['color_id']];

                        //活动信息。item_color

                        $product_base_rows[$product_item_row['product_id']]['product_market_price'] = $product_item_row['item_market_price'];

                        $product_base_rows[$product_item_row['product_id']]['item_color'][] = $product_item_row;
                        $product_base_rows[$product_item_row['product_id']]['item_id'] = $product_item_row['item_id'];
                        $product_base_rows[$product_item_row['product_id']]['item_quantity'] = $product_item_row['item_quantity'];

                        //修正主图图片的当前图片
                        //$product_base_rows[$product_item_row['product_id']]['product_image'] = $product_item_row['color_image'];
                        //
						
						
                        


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

        // 过滤无用的数据信息
        foreach($product_base_rows as $k=>$v){

            if($v["item_id"]>0){
            }else{
                unset($product_base_rows[$k]) ;
            }

        }

        //活动判断, 折扣促销等等, 直接在info中冗余,提升效率

        $data['items'] = array_values($product_base_rows);
        //var_dump($data['items']);die;
        return $data;
    }


    /**
     * 添加或者编辑商品,平台权限
     *
     * @param  mix  $table_primary_key_value
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function saveProduct($product_row)
    {
        if (!$product_row['base']['store_id'])
        {
            throw new Exception(__('错误的店铺ID'));
        }



        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $rs_row = array();

        $Number_SeqModel = new Number_SeqModel();

        if (isset($product_row['product_id']) && $product_row['product_id'])
        {

            //修改
            //$verify_type = false;

            $product_id = $product_row['product_id'];

            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_row['base']['product_id'] = $product_id;
            }
        }
        else
        {

            //$verify_type = true;

            //generate $product_id
            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

                if ($product_id)
                {
                    $product_row['base']['product_id'] = $product_id;
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品Id异常!'));
                }
            }
            else
            {
                throw new Zero_Exception_Db(__('商品Id不存在!'));
            }


            $product_row['base']['product_add_time']       = get_datetime()           ; // 添加时间
            $product_row['index']['product_add_time']      = $product_row['base']['product_add_time']          ; // 添加时间
        }

        //Base
        if (isset($product_row['base']) && $product_row['base'])
        {
            //默认下架状态


            //判断审核状态
            if ($verify_type) //如果需要审核
            {
                $product_row['base']['product_verify_id']      = StateCode::PRODUCT_VERIFY_WAITING          ;
                $product_row['base']['product_state_id']       = StateCode::PRODUCT_STATE_OFF_THE_SHELF          ;
            }
            else
            {
                //判断item状态，决定spu状态
                /*****
                 商品的状态由发布商品的时候决定
                foreach ($product_row['items'] as $item_row)
                {
                    //这里取消了商品发布时 商品规格上下架选项 所有的商品都默认为上架状态
                    $item_row['item_enable'] = StateCode::PRODUCT_STATE_NORMAL;

                    if ($item_row['item_enable'] == StateCode::PRODUCT_STATE_NORMAL)
                    {
                        $product_row['base']['product_state_id']       = StateCode::PRODUCT_STATE_NORMAL;
                        break;
                    }
                }
                ******/

                $product_row['base']['product_verify_id']      = StateCode::PRODUCT_VERIFY_PASSED          ;
            }
            $product_row['base']['product_unit_price'] = min(array_column($product_row['items'], 'item_unit_price'));
            $product_row['base']['product_unit_points'] = min(array_column($product_row['items'], 'item_unit_points'));
            $product_row['base']['product_min_retail_price'] = min( array_column($product_row['items'], 'item_min_retail_price'));
            $product_row['base']['product_max_retail_price'] = max( array_column($product_row['items'], 'item_max_retail_price'));
            //todo 定制可以增加市场价 item_market_price
            $product_row['base']['product_market_price'] = max(max(array_column($product_row['items'], 'item_market_price')), max(array_column($product_row['items'], 'item_unit_price')));


            $product_id = $this->save($product_row['base'], true);


            $flag = $product_id;
            if (false === check_rs($product_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
            }

        }

        $Product_SpecItemModel = new Product_SpecItemModel();
        // 先保存一下规格图片信息
        if(isset($product_row['base']['colorimg']) && is_array($product_row['base']['colorimg'])){
            foreach($product_row['base']['colorimg'] as $speck=>$specv){
                foreach($specv as $spec_item_id=>$specitemv){
                    $firrow = array();
                    $firrow["specimg"] = $specitemv ;
                    $Product_SpecItemModel ->edit($spec_item_id, $firrow);
                }
            }
        }

        
        // 更新规格值
        if(isset($product_row['specitem']['specitemtxt']) && is_array($product_row['specitem']['specitemtxt'])){
             foreach($product_row['specitem']['specitemtxt'] as $speck=>$specv){
                foreach($specv as $spec_item_id=>$specitemv){
                    $firrow = array();
                    $firrow["spec_item_name"] = $specitemv ;
                    $firrow["product_id"] =  $product_id  ;
                    $Product_SpecItemModel ->edit($spec_item_id, $firrow);
                }
            }
        }
        




        // return $product_row['product_assist'];

        //商品辅助属性
        if (isset($product_row['product_assist']) && $product_row['product_assist'])
        {
            /* @var $Product_AssistIndexModel  Product_AssistIndexModel  */
            $Product_AssistIndexModel  = Product_AssistIndexModel::getInstance();
            $flag = $Product_AssistIndexModel ->save($product_row['product_assist']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品辅助属性失败!'));
            }
        }

        if (isset($product_row['index']) && $product_row['index'])
        {
            $product_row['index']['product_id'] = $product_id;

            /*
            //判断审核状态
            if ($verify_type)
            {
                $product_row['index']['product_state_id']       = StateCode::PRODUCT_STATE_OFF_THE_SHELF          ;
                $product_row['index']['product_verify_id']      = StateCode::PRODUCT_VERIFY_WAITING          ;
            }
            else
            {
                $product_row['index']['product_state_id']       = $product_row['base']['product_state_id']  ;
                $product_row['index']['product_verify_id']      = StateCode::PRODUCT_VERIFY_PASSED          ;
            }
            */

            $product_row['index']['product_unit_price']       = $product_row['base']['product_unit_price']  ;
            $product_row['index']['product_unit_points']       = $product_row['base']['product_unit_points']  ;
            $product_row['index']['product_state_id']       = $product_row['base']['product_state_id']  ;
            $product_row['index']['product_verify_id']      = $product_row['base']['product_verify_id']          ;
            $product_row['index']['product_min_retail_price']       = $product_row['base']['product_min_retail_price']  ;
            $product_row['index']['product_max_retail_price']       = $product_row['base']['product_max_retail_price']  ;

            //判断店铺是否开启
            $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
            $product_row['index']['store_is_open'] = $store_row['store_is_open'];
            $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];


                // 计算库存总数量
            $product_row['index']['product_quantity'] = array_sum(array_column($product_row['items'], 'item_quantity'));



            /* @var $Product_IndexModel Product_IndexModel */
            $Product_IndexModel = Product_IndexModel::getInstance();
            $flag = $Product_IndexModel->save($product_row['index']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        }

        if (isset($product_row['detail']) && $product_row['detail'])
        {
            $product_row['detail']['product_id'] = $product_id;

            /* @var $Product_DetailModel Product_DetailModel */
            $Product_DetailModel = Product_DetailModel::getInstance();
            $flag = $Product_DetailModel->save($product_row['detail']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }


        if (isset($product_row['data']) && $product_row['data'])
        {
            $product_row['data']['product_id'] = $product_id;

            /* @var $Product_DataModel Product_DataModel */
            $Product_DataModel = Product_DataModel::getInstance();
            $flag = $Product_DataModel->save($product_row['data']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        }


        //meta id

        $product_spec = array();
        $product_uniqid = array();

        //保存item
        if (false !== check_rs($flag, $rs_row))
        {
            //根据规格，计算当前的item_id.

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();

            /* @var $Product_ItemSeqModel Product_ItemSeqModel */
            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            //判断店铺是否开启进销存
            $sc_is_enabled_invoicing = Store_ConfigModel::ifEnabledInvoicing($product_row['base']['store_id']);


            foreach ($product_row['items'] as $key => $item_row) {

                //进销存，禁止修改数量
                if ($sc_is_enabled_invoicing)
                {
                    unset($product_row['items'][$key]['item_quantity']);
                }

                $product_row['items'][$key]['product_id']   = $product_id;
                $product_row['items'][$key]['product_type'] = $product_row['base']['product_type'];

                foreach ($item_row['item_spec'] as $spec)
                {
                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
                }

                $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);



                if ( false && isset($product_row['items'][$key]['item_id']) && $product_row['items'][$key]['item_id'])
                {
                    //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_id且是合法的itemid
                    //不根据用户传入处理数据，省事些。

                }
                else
                {
                    //ITEM_ID/SKU唯一编号表。
                    //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                    $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                    sort($spec_item_id_row);
                    //print_r($spec_item_id_row);
                    //die();
                    $sku_uniqid = implode('-', $spec_item_id_row);
                    $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                    $product_item_seq_id = md5($product_item_seq_val);


                    if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
                    {
                        $item_id = $product_item_seq_row['item_id'];
                    }
                    else
                    {
                        $field_row = array();
                        $field_row['product_id'] = $product_id;
                        $field_row['product_item_seq_val'] = $product_item_seq_val;
                        $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                        if ($item_id)
                        {
                            $field_row['item_id']  = $item_id;

                            $flag = $Product_ItemSeqModel->add($field_row);
                            check_rs($flag, $rs_row);
                        }
                        else
                        {
                            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                        }
                    }

                    $product_row['items'][$key]['item_id']   = $item_id;
                    $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));

                    //生成商家SKU
                    if ($product_row['items'][$key]['item_number'])
                    {
                        //item_number
                    }
                    else
                    {
                        $product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);
                    }
                }




                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }

            if (isset($product_row['info']) && $product_row['info'])
            {
                $product_row['info']['product_id'] = $product_id;

                //修改数据格式
                foreach ($product_spec as $i=>$item)
                {
                    $product_spec[$i]['item'] = array_values($item['item']);
                }

                $product_row['info']['product_spec'] = array_values($product_spec);

                $product_row['info']['product_uniqid'] = $product_uniqid;

                //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]


                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            }


            //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]

            //保存product image, 图片和规格属性一起保存
            if (isset($product_row['image']) && $product_row['image'])
            {

                foreach ($product_row['image'] as $k=>$image_row)
                {
                    unset($product_row['image'][$k]['id']);
                    unset($product_row['image'][$k]['item_default_id']);
                    $product_row['image'][$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_row['image'][$k]['item_image_other'])
                    {
                        $product_row['image'][$k]['item_image_other'] = array_filter($product_row['image'][$k]['item_image_other']);
                    }
                }

                //spec_id == 1 buildin
                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //to do 删除废弃的
                //处理item_id
                if ($product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id)))
                {
                }

                //不需要则删除
                $product_image_id_now_row = array();

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    foreach ($product_row['image'] as $k=>$image_row)
                    {
                        if ($image_row['color_id'] == $product_image_row['color_id'])
                        {
                            $product_image_id_now_row[] = $product_image_id;

                            //修正id
                            $product_row['image'][$k]['product_image_id'] = $product_image_id;
                            continue;
                        }
                    }
                }

                //查找当前商品下信息，删除废弃的， 取差集
                $del_product_image_id_row = array_diff(array_keys($product_image_rows), $product_image_id_now_row);

                if ($del_product_image_id_row)
                {
                    $Product_ImageModel->remove($del_product_image_id_row);
                }

                fb($product_row['image']);

                $flag = $Product_ImageModel->save($product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }



            //处理item_id
            if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
            {
                //查找当前商品下信息，删除废弃的， 取差集
                $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_id'));

                if ($del_item_id_row)
                {
                    $Product_ItemModel->remove($del_item_id_row);
                }
            }


           //var_dump(  $product_row['items'] );die();
            //添加修改当前的
            if ($product_row['items'])
            {
                $flag = $Product_ItemModel->save($product_row['items'], true);

                check_rs($flag, $rs_row);
            }


        }


        if (isset($product_row['virtual']) && $product_row['virtual'])
        {
            $product_row['virtual']['product_id'] = $product_id;

            $flag = Product_ValidPeriodModel::getInstance()->save($product_row['virtual']);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存服务类商品数据失败!'));
            }
        }




        $setminnums = $product_row['setminnums'] ;
        $setprice = $product_row['setprice'] ;
        // 删除这个商品的阶梯价格
        $where = [] ;
        $where["product_id"] =  $product_id;
        $lists = Product_StepSalepriceModel::getInstance() ->find($where);
        foreach ($lists as $k=>$v){
            Product_StepSalepriceModel::getInstance() ->removeSetPrice($v["id"]);
        }

        // 添加阶梯价格
        foreach ($setminnums as $k=>$v){
            $product_sales_price = $setprice[$k];
            if($product_sales_price >0 && $v >=1){
            }else{
                continue ;
            }
            $product_sales_price = sprintf("%.2f", $product_sales_price);
            $fieldrow = [] ;
            $fieldrow["product_id"] = $product_id;
            $fieldrow["unitname"] = $product_row['info']['unit_name'] ;
            $fieldrow["mininums"] = $v;
            $fieldrow["product_sales_price"] = $product_sales_price;
            $fieldrow["update_time"] = date("Y-m-d H:i:s");
            Product_StepSalepriceModel::getInstance()->add($fieldrow);
        }






        // 添加商品的规格属性组，以产品为单位
        // 这个地方应该会影响性能

        /*****
        if(isset($product_row['specitem']['specitemtxt']) && is_array($product_row['specitem']['specitemtxt'])){
            foreach($product_row['specitem']['specitemtxt'] as $speck=>$specv){
                foreach($specv as $spec_item_id=>$specitemv){

                    // 查询一下
                    $where = [] ;
                    $where["spec_item_id"] = $spec_item_id ;
                    $basespecgoodsinfo = $Product_SpecItemModel ->findOne($where) ;

                    $where = [] ;
                    $where["product_id"] = $product_id ;
                    $where["source_spec_item_id"] = $spec_item_id ;
                    $proitemspecinfo = $Product_SpecItemModel ->findOne($where);
                    if($proitemspecinfo){
                        $editid = $proitemspecinfo["spec_item_id"] ;
                        $fiedlrow = array();
                        $fiedlrow["spec_item_name"] = $specitemv ;
                        $fiedlrow["store_id"] = $basespecgoodsinfo["store_id"] ;
                        $fiedlrow["category_id"] =  $basespecgoodsinfo["category_id"]  ;
                        $fiedlrow["spec_id"] =  $basespecgoodsinfo["spec_id"] ;
                        $fiedlrow["spec_item_order"] =  $basespecgoodsinfo["spec_item_order"]  ;
                        $fiedlrow["specimg"] = $basespecgoodsinfo["specimg"]   ;
                        $Product_SpecItemModel ->edit($editid, $fiedlrow);
                    }else{

                        $fiedlrow = [] ;
                        $fiedlrow["spec_item_name"] = $specitemv ;
                        $fiedlrow["store_id"] =  $basespecgoodsinfo["store_id"] ;
                        $fiedlrow["category_id"] =  $basespecgoodsinfo["category_id"] ;
                        $fiedlrow["spec_id"] =  $basespecgoodsinfo["spec_id"] ;
                        $fiedlrow["spec_item_order"] =  $basespecgoodsinfo["spec_item_order"] ;
                        $fiedlrow["specimg"] =  $basespecgoodsinfo["specimg"] ;
                        $fiedlrow["product_id"] =  $product_id  ;
                        $fiedlrow["source_spec_item_id"] = $spec_item_id  ;
                        $fiedlrow["isdelete"] = 0  ;
                        $Product_SpecItemModel ->add($fiedlrow);

                    }

                }
            }
        }

        ******/




        //同步分销商商品
        $distributor_product = $this->find(array('product_parent_id'=>$product_id,'product_is_distribution' =>1));
        if( $distributor_product ){
            foreach ($distributor_product as $distributor_key => $distributor_row) {
                $product_row['base']['product_is_distribution'] = 1;
                $flag = $this->synProduct( $product_row,$product_row['items'],$distributor_row['store_id'] );
            }
        }
        return is_ok($rs_row) ? $product_id : false;

    }

    /**
     * 删除商品,平台权限
     *
     * @param  mix  $table_primary_key_value
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeProduct($product_id)
    {
        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();

        //商品数据INFO
        /* @var $Product_DataModel Product_DataModel */
        $Product_DataModel = Product_DataModel::getInstance();

        //商品
        $Product_InfoModel = Product_InfoModel::getInstance();

        /* @var $Product_DetailModel Product_DetailModel */
        $Product_DetailModel = Product_DetailModel::getInstance();

        /* @var $Product_PreSaleModel Product_PreSaleModel */
        $Product_PreSaleModel = Product_PreSaleModel::getInstance();

        /* @var $Product_ValidPeriodModel Product_ValidPeriodModel */
        $Product_ValidPeriodModel = Product_ValidPeriodModel::getInstance();


        /* @var $Product_AnalyticsModel Product_AnalyticsModel */
        $Product_AnalyticsModel = Product_AnalyticsModel::getInstance();

        $rs_row = array();

        //删除product
        $flag = $Product_DetailModel->remove($product_id);

        if (false !== check_rs($flag, $rs_row))
        {
            //shop_product_meta
            /* @var $Product_MetaModel Zero_Meta_Model */
            // $Product_MetaModel = Zero_Meta_Factory::create('Product_MetaModel');
            // $meta_id_row = $Product_MetaModel->findKey(array('data_id'=>$product_id));
            //
            // if ($meta_id_row)
            // {
            //     $flag = $Product_MetaModel->remove($meta_id_row);
            // }

            if (false !== check_rs($flag, $rs_row))
            {
                $flag = $Product_ValidPeriodModel->remove($product_id);

                if (false !== check_rs($flag, $rs_row))
                {
                    $flag = $Product_PreSaleModel->remove($product_id);

                    if (false !== check_rs($flag, $rs_row))
                    {
                        $flag = $Product_DataModel->remove($product_id);

                        if (false !== check_rs($flag, $rs_row))
                        {
                            $flag = $Product_InfoModel->remove($product_id);

                            if (false !== check_rs($flag, $rs_row))
                            {
                                $flag = $Product_IndexModel->remove($product_id);

                                if (false !== check_rs($flag, $rs_row))
                                {
                                    //meta id

                                    //

                                    $flag = $Product_AnalyticsModel->remove($product_id);
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                    }

                                    //删除product image
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                        /* @var $Product_ImageModel Product_ImageModel */
                                        $Product_ImageModel = Product_ImageModel::getInstance();

                                        if ($product_image_id_row = $Product_ImageModel->findKey(array('product_id'=>$product_id)))
                                        {
                                            $flag = $Product_ImageModel->remove($product_image_id_row);

                                            check_rs($flag, $rs_row);
                                        }
                                    }

                                    //删除item
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                        /* @var $Product_ItemModel Product_ItemModel */
                                        $Product_ItemModel = Product_ItemModel::getInstance();

                                        if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
                                        {
                                            $flag = $Product_ItemModel->remove($product_item_id_row);
                                            check_rs($flag, $rs_row);

                                            //删除购物车
                                            $flag = User_CartModel::getInstance()->removeCond(array('item_id'=>$product_item_id_row));
                                            check_rs($flag, $rs_row);
                                        }
                                    }

                                    //删除活动数据Item
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                        $Store_ActivityItemModel = Store_ActivityItemModel::getInstance();
                                        $flag = $Store_ActivityItemModel->removeCond(array('product_id'=>$product_id));
                                        check_rs($flag, $rs_row);
                                    }

                                    $flag = $this->remove($product_id);
                                    check_rs($flag, $rs_row);
                                }
                            }
                        }
                    }
                }
            }
        }


        //鍚屾鍒犻櫎鍒嗛攢鍟嗗晢鍝
        $distributor_product = $this->find(['product_is_distribution'=>1,'product_parent_id'=>$product_id]);

        if( $distributor_product ){
            foreach ($distributor_product as $key => $product_row) {

                $flag = $this->removeProduct($product_row['product_id']);

                check_rs($flag, $rs_row);
            }
        }

        return is_ok($rs_row);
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
            // 定义一个默认值
            $product_freight_info = array();
            $product_freight_info["district_info"] ="全国" ;
            $product_freight_info["content"] ="有货" ;
            $product_freight_info["if_store"] ="1" ;
            $product_freight_info["if_store_cn"] ="有货" ;


            //配送设置
            if ($item_row['transport_type_id'])
            {
                //$district_id = 310100;
                //配送区域及运费transport_type_id
                /* @var $Store_TransportTypeModel Store_TransportTypeModel */
                $Store_TransportTypeModel = Store_TransportTypeModel::getInstance();
                $product_freight_info = $Store_TransportTypeModel->shippingDistrict($item_row['transport_type_id'], $district_id);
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

        if(empty($item_row['sku_ids']))
        {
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
        }
        else
        {
            //状态正常、可配送区域、商品数量
            // todo 库存是否可以销售，需要根据配置判断
            if ($item_row['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item_row['item_enable']==StateCode::PRODUCT_STATE_NORMAL)
            {
                $flag = true;
            }
            else
            {

            }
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
    public function editState($product_id, $store_is_open, $product_state_id, $product_state_remark=null)
    {
        $data = array('product_state_id'=>$product_state_id);
        
        // 如果是违规禁售卖
        if($product_state_id == StateCode::PRODUCT_STATE_ILLEGAL){
            // 违规下架，商品变成待审核状态
            $data["product_verify_id"] = StateCode::PRODUCT_VERIFY_WAITING ;
        }

      

        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();

        /* @var $Product_ItemModel Product_ItemModel */
        $Product_ItemModel = Product_ItemModel::getInstance();



        //判断item是否全部下架状态
        // if ($product_state_id == StateCode::PRODUCT_STATE_NORMAL)
        // {
        //     $flag = false;
        //     $item_rows = $Product_ItemModel->find(array('product_id'=>$product_id));



        //     foreach ($item_rows as $item_row)
        //     {

        //         if ($item_row['item_enable'] == StateCode::PRODUCT_STATE_NORMAL)
        //         {
        //             $flag = true;
        //             break;
        //         }
        //     }


        //     //如果没有上架的item
        //     if (!$flag)
        //     {
        //         return $flag;
        //     }
        // }



        $flag = $this->edit($product_id, $data);

        if (false !== check_rs($flag, $rs_row))
        {
            //判断店铺是否开启
            $product_row['index']['store_is_open'] = $store_is_open;

            $flag = $Product_IndexModel->edit($product_id, $data);

            if (false !== check_rs($flag, $rs_row))
            {
                /*
                //item 状态修改
                $data_item_row = array('item_enable'=>$product_state_id);
                $flag = $Product_ItemModel->editCond(array('product_id'=>$product_id), $data_item_row);
                check_rs($flag, $rs_row);
                */

                if ($product_state_remark)
                {
                    //商品
                    $Product_DataModel = Product_DataModel::getInstance();
                    $remark = array('product_state_remark'=>$product_state_remark);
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
                $item_info = $this->getProductItemOne($row['item_id']);
                $rows[$key] = $row;// + $item_rows[$row['item_id']];
                $rows[$key]['item_name'] = $item_info['product_name'];
                $rows[$key]['item_sale_price'] = $item_info['item_sale_price'];
                $rows[$key]['activity_salenum'] = $item_info['activity_salenum'];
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
     *
     */
    public function synProduct( $product_row,$item_rows,$store_id ){

        $rs_row = array();

        $product_id   = $product_row['base']['product_id'];
        $product_is_distribution = $product_row['base']['product_is_distribution'];
        $product_is_behalf_delivery = $product_row['base']['product_is_behalf_delivery'];

        $base = Product_BaseModel::getInstance()->findOne(array('product_parent_id'=>$product_id,'store_id'=>$store_id,'product_is_distribution'=>$product_is_distribution));

        if( $base ){
            $product_id = $base['product_id'];

        } else {
            $Number_SeqModel = new Number_SeqModel();
            $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);
            if ($product_id)
            {

            }
            else
            {
                throw new Zero_Exception_Db(__('生成商品Id异常!'));
            }
        }
        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $product_verify_id = $verify_type ? StateCode::PRODUCT_VERIFY_WAITING : StateCode::PRODUCT_VERIFY_PASSED;
        $store_base = Store_BaseModel::getInstance()->getOne( $store_id );

        $product_row['base']['store_id']             = $store_id;
        $product_row['base']['store_name']           = $store_base['store_name'];

        $product_row['base']['product_market_price'] = $product_row['base']['product_max_retail_price'];
        $product_row['base']['product_unit_price']   = $product_row['base']['product_min_retail_price'];
        $product_row['base']['product_add_time']     = time(); // 添加时间
        $product_row['base']['product_type']         = StateCode::STORE_TYPE_GENERAL;
        $product_row['base']['product_verify_id']    = $product_verify_id;
        $product_row['base']['product_is_behalf_delivery'] = StateCode::PRODUCT_BEHALF_DELIVERY_FALSE;

        if( $product_is_behalf_delivery == StateCode::PRODUCT_BEHALF_DELIVERY_TRUE ){
            $product_row['base']['product_parent_id']    = $product_row['base']['product_id'];

        } else {
            $product_row['base']['product_parent_id']    = $product_row['base']['product_id'];

            $product_row['base']['product_state_id']     = StateCode::PRODUCT_STATE_OFF_THE_SHELF;
        }
        $product_row['base']['product_is_distribution']  = $product_is_distribution;

        // unset($product_row['base']['product_min_retail_price']);
        // unset($product_row['base']['product_max_retail_price']);
        $product_row['base']['product_id']           = $product_id;

        // $product_row['base']                         = array_filter( $product_row['base'] );

        unset( $product_row['base']['id'] );
        //file_put_contents('6.txt',$product_row['base']);
        $product_id  = Product_BaseModel::getInstance()->save($product_row['base'], true);
        $flag        = $product_id;

        if (false === check_rs($product_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
        }

         /* @var $Product_DataModel Product_DataModel */
        if( isset($product_row['data']) && $product_row['data'] ){

            $product_row['data']['product_id']        = $product_id;
            $product_row['data']['product_edit_time'] = date('Y-m-d H:i:s',$product_row['base']['product_add_time']);
            $product_row['data']                      = array_filter( $product_row['data'] );

            unset( $product_row['data']['id'] );
            $flag = Product_DataModel::getInstance()->save($product_row['data'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        }

        /* @var $Product_IndexModel Product_IndexModel */
        if( isset($product_row['index']) && $product_row['index'] ){

            $product_row['index']['product_id']                 = $product_id;
            $product_row['index']['store_id']                   = $store_id;
            $product_row['index']['store_is_open']              = $store_base['store_is_open'];
            $product_row['index']['store_is_selfsupport']       = $store_base['store_is_selfsupport'];
            $product_row['index']['product_is_behalf_delivery'] = $product_row['base']['product_is_behalf_delivery'];
            $product_row['index']['product_type']               = StateCode::PRODUCT_TYPE_GENERAL;
            $product_row['index']['product_verify_id']          = $verify_type ?  StateCode::PRODUCT_VERIFY_WAITING :  StateCode::PRODUCT_VERIFY_PASSED;
            $product_row['index']['product_add_time']           = $product_row['base']['product_add_time'];
            $product_row['index']['product_is_distribution']    = $product_is_distribution;

            unset( $product_row['index']['id'],$product_row['index']['store_category_ids'],$product_row['index']['activity_type_ids'],$product_row['index']['product_evaluation_num'],$product_row['index']['product_sale_num'],$product_row['index']['product_favorite_num']);
            //$product_row['index'] = array_filter( $product_row['index'] );
            
            $product_row['index']['product_unit_price'] = $product_row['base']['product_unit_price'] ;
            



            $flag = Product_IndexModel::getInstance()->save( $product_row['index'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        }

        /* @var $Product_DetailModel Product_DetailModel */
        if( isset($product_row['detail']) && $product_row['detail'] ){

            $product_row['detail']['product_id'] = $product_id;
            //$product_row['detail']               = array_filter( $detail );

            unset( $product_row['detail']['id'] );
            $flag = Product_DetailModel::getInstance()->save( $product_row['detail'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }

        $product_spec = array();
        $product_uniqid = array();

        if (false !== check_rs($flag, $rs_row)){
            //根据规格，计算当前的item_id.

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();

            /* @var $Product_ItemSeqModel Product_ItemSeqModel */
            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            //判断店铺是否开启进销存
            $sc_is_enabled_invoicing = Store_ConfigModel::ifEnabledInvoicing($store_id);

            $items = $Product_ItemModel->find(array('product_id'=>$product_id));

            if( $product_is_behalf_delivery == StateCode::PRODUCT_BEHALF_DELIVERY_FALSE ){

                $items = $Product_ItemModel->find(array('product_id'=>$product_id));

                foreach ($item_rows as $key => $item_row) {

                    if( in_array($item_row['item_id'], array_column($items,'item_parent_id')) ){
                        $item = $Product_ItemModel->findOne(array('product_id'=>$product_id,'item_parent_id'=>$item_row['item_id']));
                        $items[$item['item_id']]['item_name']         = $item_row['item_name'];
                        $items[$item['item_id']]['item_unit_points']  = $item_row['item_unit_points'];
                        $items[$item['item_id']]['item_unit_price']   = $item_row['item_min_retail_price'];
                        $items[$item['item_id']]['item_market_price'] = $item_row['item_max_retail_price'];
                        $items[$item['item_id']]['item_quantity']     +=$item_row['item_quantity'];
                        $items[$item['item_id']]['item_weight']       = $item_row['item_weight'];
                        $items[$item['item_id']]['item_cubage']       = $item_row['item_cubage'];
                        $items[$item['item_id']]['item_spec']         = $item_row['item_spec'];
                        $items[$item['item_id']]['item_min_retail_price'] = $item_row['item_min_retail_price'];
                        $items[$item['item_id']]['item_max_retail_price'] = $item_row['item_max_retail_price'];
                        $items[$item['item_id']]['item_parent_id']    = $item_row['item_id'];
                        unset( $item_rows[$key] );
                    } else {
                        $item_rows[$key]['product_id']        = $product_id;
                        $item_rows[$key]['item_parent_id']    = $item_row['item_id'];
                        $item_rows[$key]['item_unit_price']   = $item_row['item_min_retail_price'];
                        $item_rows[$key]['item_market_price'] = $item_row['item_max_retail_price'];
                        $item_rows[$key]['item_quantity'] = $item_row['item_quantity'];
                    }
                }

                $product_row['items'] = array_merge($item_rows,$items);
            } else {

                foreach ($item_rows as $key => $item_row) {
                    $item = $Product_ItemModel->findOne(array('product_id'=>$product_id,'item_parent_id'=>$item_row['item_id']));
                    if( $item ){
                        $item_rows[$key]['item_id'] = $item['item_id'];
                    }
                    $item_rows[$key]['product_id']        = $product_id;
                    $item_rows[$key]['item_parent_id']    = $item_row['item_id'];
                    $item_rows[$key]['item_unit_price']   = $item_row['item_min_retail_price'];
                    $item_rows[$key]['item_market_price'] = $item_row['item_max_retail_price'];
                    $item_rows[$key]['item_quantity'] = $item_row['item_quantity'];
                    unset($item_rows[$key]['id']);
                }
                $product_row['items'] = $item_rows;
            }


            foreach ($product_row['items'] as $key => $item_row) {

                //进销存，禁止修改数量
                // if ( $sc_is_enabled_invoicing)
                // {
                //     unset($product_row['items'][$key]['item_quantity']);
                // }
                unset( $product_row['items'][$key]['id'] );
                $product_row['items'][$key]['product_id']   = $product_id;
                $product_row['items'][$key]['product_type'] = $product_row['base']['product_type'];
                $product_row['items'][$key]['store_id']   =  $product_row['base']['store_id'];

                foreach ($item_row['item_spec'] as $spec_key => $spec )
                {

                    $productSpecItemModel = Product_SpecItemModel::getInstance();
                    $spec_item_data       = $productSpecItemModel->findOne(array('spec_id'=>$spec['id'],'spec_item_name'=>$spec['item']['name'],'store_id'=>$store_id));
                    if( $spec_item_data ){
                        $spec['item']['id'] = $spec_item_data['spec_item_id'];
                    } else {
                        $add_spec_item_row = array();
                        $add_spec_item_row['store_id']       = $store_id;
                        $add_spec_item_row['spec_id']        = $spec['id'];
                        $add_spec_item_row['spec_item_name'] = $spec['item']['name'];
                        $spec_item_id = $productSpecItemModel->add($add_spec_item_row,true);
                        if (false === check_rs($spec_item_id, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('同步商品规格失败'));
                        }

                        $spec['item']['id'] = $spec_item_id;

                    }

                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];

                    $item_row['item_spec'][$spec_key] = $spec;

                    if( $spec['id'] == 1001 ){
                        $product_row['items'][$key]['color_id'] = $spec['item']['id'];
                    }
                }

                $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);


                if (false && isset($product_row['items'][$key]['item_id']) && $product_row['items'][$key]['item_id'])
                {
                    //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_id且是合法的itemid
                    //不根据用户传入处理数据，省事些。
                }
                else
                {
                    //ITEM_ID/SKU唯一编号表。
                    //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                    $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                    sort($spec_item_id_row);
                    //print_r($spec_item_id_row);
                    //die();
                    $sku_uniqid = implode('-', $spec_item_id_row);
                    $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                    $product_item_seq_id = md5($product_item_seq_val);

                    if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
                    {
                        $item_id = $product_item_seq_row['item_id'];
                    }
                    else
                    {
                        $field_row = array();
                        $field_row['product_id'] = $product_id;
                        $field_row['product_item_seq_val'] = $product_item_seq_val;
                        $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                        $Number_SeqModel = new Number_SeqModel();
                        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                        if ($item_id)
                        {
                            $field_row['item_id']  = $item_id;

                            $flag = $Product_ItemSeqModel->add($field_row);
                            check_rs($flag, $rs_row);
                        }
                        else
                        {
                            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                        }
                    }

                    $product_row['items'][$key]['item_id'] = $item_id;
                    $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));


                    //生成商家SKU
                    if ($product_row['items'][$key]['item_number'])
                    {
                        //item_number
                    }
                    else
                    {
                        //$product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);
                        $product_row['items'][$key]['item_number'] = "";
                    }
                }


                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }


            /* @var $Product_InfoModel Product_InfoModel */
            if (isset($product_row['info']) && $product_row['info'])
            {

                $product_row['info']['product_id'] = $product_id;

                //修改数据格式
                foreach ($product_spec as $i=>$item)
                {
                    $product_spec[$i]['item'] = array_values($item['item']);
                }

                $product_row['info']['product_spec'] = array_values($product_spec);

                $product_row['info']['product_uniqid'] = $product_uniqid;

                //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]


                /* @var $Product_InfoModel Product_InfoModel */
                //$product_row['info'] = array_filter( $product_row['info'] );
                unset( $product_row['info']['id']);
                $Product_InfoModel   = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            }

                 //保存product image, 图片和规格属性一起保存
            if (isset($product_row['image']) && $product_row['image'])
            {
                $spec_color_row = array();
                if( $product_spec[1001]  ){
                    foreach ($product_spec[1001]['item'] as $k => $product_spec_color_row ) {
                        $spec_color_row[$product_spec_color_row['name']] = $product_spec_color_row['id'];
                    }
                }


                foreach ($product_row['image'] as $k=>$image_row)
                {
                    unset($product_row['image'][$k]['product_image_id']);
                    unset($product_row['image'][$k]['id']);
                    unset($product_row['image'][$k]['item_default_id']);

                    if( $spec_color_row[$image_row['color_name']] ){
                        $product_row['image'][$k]['color_id'] = $spec_color_row[$image_row['color_name']];
                    }


                    $product_row['image'][$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_row['image'][$k]['item_image_other'])
                    {
                        $product_row['image'][$k]['item_image_other'] = array_filter($product_row['image'][$k]['item_image_other']);
                    }
                }

                //spec_id == 1 buildin
                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //to do 删除废弃的
                //处理item_id
                if ($product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id)))
                {
                }

                //不需要则删除
                $product_image_id_now_row = array();

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    foreach ($product_row['image'] as $k=>$image_row)
                    {
                        if ($image_row['color_id'] == $product_image_row['color_id'])
                        {
                            $product_image_id_now_row[] = $product_image_id;

                            //修正id
                            $product_row['image'][$k]['product_image_id'] = $product_image_id;
                            continue;
                        }

                    }
                }

                //查找当前商品下信息，删除废弃的， 取差集
                $del_product_image_id_row = array_diff(array_keys($product_image_rows), $product_image_id_now_row);

                if ($del_product_image_id_row)
                {
                    //$Product_ImageModel->remove($del_product_image_id_row);
                }

                fb($product_row['image']);

                $flag = $Product_ImageModel->save(array_values($product_row['image']));

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }


            //处理item_id
            if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
            {
                //查找当前商品下信息，删除废弃的， 取差集
                $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_id'));

                if ($del_item_id_row)
                {
                    $Product_ItemModel->remove($del_item_id_row);
                }
            }

            //添加修改当前的

            if ($product_row['items'])
            {
                $flag = $Product_ItemModel->save(array_values($product_row['items']), true);
                check_rs($flag, $rs_row);
            }

        }

        if (isset($product_row['virtual']) && $product_row['virtual'])
        {
            $product_row['virtual']['product_id'] = $product_id;

            $flag = Product_ValidPeriodModel::getInstance()->save($product_row['virtual']);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存服务类商品数据失败!'));
            }
        }

        return is_ok($rs_row) ? $product_id : false;
    }

    /**
     * 添加或者编辑商品,平台权限
     *
     * @param  mix  $table_primary_key_value
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function saveJDProduct($product_row)
    {
        if (!$product_row['base']['store_id'])
        {
            throw new Exception(__('错误的店铺ID'));
        }


        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $rs_row = array();

        $Number_SeqModel = new Number_SeqModel();

        if (isset($product_row['product_id']) && $product_row['product_id'])
        {

            //修改
            //$verify_type = false;

            $product_id = $product_row['product_id'];

            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_row['base']['product_id'] = $product_id;
            }
        }
        else
        {

            //$verify_type = true;

            //generate $product_id
            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

                if ($product_id)
                {
                    $product_row['base']['product_id'] = $product_id;
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品Id异常!'));
                }
            }
            else
            {
                throw new Zero_Exception_Db(__('商品Id不存在!'));
            }


            $product_row['base']['product_add_time']       = get_datetime()           ; // 添加时间
            $product_row['index']['product_add_time']      = $product_row['base']['product_add_time']          ; // 添加时间
        }

        //Base
        if (isset($product_row['base']) && $product_row['base'])
        {
            //默认下架状态


            //判断审核状态
            if ($verify_type) //如果需要审核
            {
                $product_row['base']['product_verify_id']      = StateCode::PRODUCT_VERIFY_WAITING;
                $product_row['base']['product_state_id']       = StateCode::PRODUCT_STATE_OFF_THE_SHELF;
            }
            else
            {
                //判断item状态，决定spu状态
                /*****
                商品的状态由发布商品的时候决定
                foreach ($product_row['items'] as $item_row)
                {
                //这里取消了商品发布时 商品规格上下架选项 所有的商品都默认为上架状态
                $item_row['item_enable'] = StateCode::PRODUCT_STATE_NORMAL;

                if ($item_row['item_enable'] == StateCode::PRODUCT_STATE_NORMAL)
                {
                $product_row['base']['product_state_id']       = StateCode::PRODUCT_STATE_NORMAL;
                break;
                }
                }
                 ******/

                $product_row['base']['product_verify_id']      = StateCode::PRODUCT_VERIFY_PASSED          ;
            }
            $product_row['base']['product_verify_id']              = 3001;
//            $product_row['base']['product_partner_verify_id']      = 3001;
            $product_row['base']['product_state_id']      = 1001;

            if($product_row['base']['is_jd'] == 2){
                $product_row['base']['product_min_retail_price'] = $product_row['base']['product_unit_price'];
                $product_row['base']['product_max_retail_price'] = $product_row['base']['product_unit_price'];
                //todo 定制可以增加市场价 item_market_price
            }else{
                $product_row['base']['product_unit_price'] = min(array_column($product_row['items'], 'item_unit_price'));
                $product_row['base']['product_unit_points'] = min(array_column($product_row['items'], 'item_unit_points'));
                $product_row['base']['product_min_retail_price'] = min( array_column($product_row['items'], 'item_min_retail_price'));
                $product_row['base']['product_max_retail_price'] = max( array_column($product_row['items'], 'item_max_retail_price'));
                //todo 定制可以增加市场价 item_market_price
                $product_row['base']['product_market_price'] = max(max(array_column($product_row['items'], 'item_market_price')), max(array_column($product_row['items'], 'item_unit_price')));
            }



            $product_id = $this->save($product_row['base'], true);

            $flag = $product_id;
            if (false === check_rs($product_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
            }
        }

        // return $product_row['product_assist'];

        //商品辅助属性
        if (isset($product_row['product_assist']) && $product_row['product_assist'])
        {
            /* @var $Product_AssistIndexModel  Product_AssistIndexModel  */
            $Product_AssistIndexModel  = Product_AssistIndexModel::getInstance();
            $flag = $Product_AssistIndexModel ->save($product_row['product_assist']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品辅助属性失败!'));
            }
        }

        if (isset($product_row['index']) && $product_row['index'])
        {
            $product_row['index']['product_id'] = $product_id;

            /*
            //判断审核状态
            if ($verify_type)
            {
                $product_row['index']['product_state_id']       = StateCode::PRODUCT_STATE_OFF_THE_SHELF          ;
                $product_row['index']['product_verify_id']      = StateCode::PRODUCT_VERIFY_WAITING          ;
            }
            else
            {
                $product_row['index']['product_state_id']       = $product_row['base']['product_state_id']  ;
                $product_row['index']['product_verify_id']      = StateCode::PRODUCT_VERIFY_PASSED          ;
            }
            */

            $product_row['index']['product_unit_price']             = $product_row['base']['product_unit_price']  ;
            $product_row['index']['product_unit_points']            = $product_row['base']['product_unit_points']  ;
            $product_row['index']['product_state_id']               = $product_row['base']['product_state_id']  ;
            $product_row['index']['product_verify_id']              = $product_row['base']['product_verify_id']          ;
            $product_row['index']['product_min_retail_price']       = $product_row['base']['product_min_retail_price']  ;
            $product_row['index']['product_max_retail_price']       = $product_row['base']['product_max_retail_price']  ;
            $product_row['index']['product_verify_id']              = 3001;
            $product_row['index']['product_state_id']               = 1001;

            //绑定商品的店铺分类
            $product_row['index']['store_product_cat_id']            = $product_row['index']['store_category_ids']          ; // 商品分类
            $product_row['index']['store_category_ids']              = $product_row['index']['store_category_ids']          ; // 店铺商品分类

            //判断店铺是否开启
            $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
            $product_row['index']['store_is_open']        = $store_row['store_is_open'];
            $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];

            /* @var $Product_IndexModel Product_IndexModel */
            $Product_IndexModel = Product_IndexModel::getInstance();

            $flag = $Product_IndexModel->save($product_row['index']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        }

        if (isset($product_row['detail']) && $product_row['detail'])
        {
            $product_row['detail']['product_id'] = $product_id;

            /* @var $Product_DetailModel Product_DetailModel */
            $Product_DetailModel = Product_DetailModel::getInstance();
            $flag = $Product_DetailModel->save($product_row['detail']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }


        if (isset($product_row['data']) && $product_row['data'])
        {
            $product_row['data']['product_id'] = $product_id;

            /* @var $Product_DataModel Product_DataModel */
            $Product_DataModel = Product_DataModel::getInstance();
            $flag = $Product_DataModel->save($product_row['data']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        }


        //meta id

        $product_spec = array();
        $product_uniqid = array();

        //保存item
        if (false !== check_rs($flag, $rs_row))
        {
            //根据规格，计算当前的item_id.

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();

            /* @var $Product_ItemSeqModel Product_ItemSeqModel */
            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            //判断店铺是否开启进销存
            $sc_is_enabled_invoicing = Store_ConfigModel::ifEnabledInvoicing($product_row['base']['store_id']);


            foreach ($product_row['items'] as $key => $item_row) {

                //进销存，禁止修改数量
                if ($sc_is_enabled_invoicing)
                {
                    unset($product_row['items'][$key]['item_quantity']);
                }

                $product_row['items'][$key]['product_id']   = $product_id;
                $product_row['items'][$key]['product_type'] = $product_row['base']['product_type'];

                foreach ($item_row['item_spec'] as $spec)
                {
                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
                }

                $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);



                if ( false && isset($product_row['items'][$key]['item_id']) && $product_row['items'][$key]['item_id'])
                {
                    //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_id且是合法的itemid
                    //不根据用户传入处理数据，省事些。

                }
                else
                {
                    //ITEM_ID/SKU唯一编号表。
                    //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                    $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                    sort($spec_item_id_row);
                    //print_r($spec_item_id_row);
                    //die();
                    $sku_uniqid = implode('-', $spec_item_id_row);
                    $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                    $product_item_seq_id = md5($product_item_seq_val);


                    if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
                    {
                        $item_id = $product_item_seq_row['item_id'];
                    }
                    else
                    {
                        $field_row = array();
                        $field_row['product_id'] = $product_id;
                        $field_row['product_item_seq_val'] = $product_item_seq_val;
                        $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                        if ($item_id)
                        {
                            $field_row['item_id']  = $item_id;

                            $flag = $Product_ItemSeqModel->add($field_row);
                            check_rs($flag, $rs_row);
                        }
                        else
                        {
                            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                        }
                    }

                    $product_row['items'][$key]['item_id']   = $item_id;
                    $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));

                    //生成商家SKU
                    if ($product_row['items'][$key]['item_number'])
                    {
                        //item_number
                    }
                    else
                    {
                        //$product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);
                        $product_row['items'][$key]['item_number'] = "";
                    }
                }




                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }



            if (isset($product_row['info']) && $product_row['info'])
            {
                $product_row['info']['product_id'] = $product_id;

                //修改数据格式
                foreach ($product_spec as $i=>$item)
                {
                    $product_spec[$i]['item'] = array_values($item['item']);
                }

                $product_row['info']['product_spec'] = array_values($product_spec);

                $product_row['info']['product_uniqid'] = $product_uniqid;

                //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]


                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            }


            //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]

            //保存product image, 图片和规格属性一起保存
            if (isset($product_row['image']) && $product_row['image'])
            {

                foreach ($product_row['image'] as $k=>$image_row)
                {
                    unset($product_row['image'][$k]['id']);
                    unset($product_row['image'][$k]['item_default_id']);
                    $product_row['image'][$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_row['image'][$k]['item_image_other'])
                    {
                        $product_row['image'][$k]['item_image_other'] = array_filter($product_row['image'][$k]['item_image_other']);
                    }
                }

                //spec_id == 1 buildin
                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //to do 删除废弃的
                //处理item_id
                if ($product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id)))
                {
                }

                //不需要则删除
                $product_image_id_now_row = array();

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    foreach ($product_row['image'] as $k=>$image_row)
                    {
                        if ($image_row['color_id'] == $product_image_row['color_id'])
                        {
                            $product_image_id_now_row[] = $product_image_id;

                            //修正id
                            $product_row['image'][$k]['product_image_id'] = $product_image_id;
                            continue;
                        }
                    }
                }

                //查找当前商品下信息，删除废弃的， 取差集
                $del_product_image_id_row = array_diff(array_keys($product_image_rows), $product_image_id_now_row);

                if ($del_product_image_id_row)
                {
                    $Product_ImageModel->remove($del_product_image_id_row);
                }

                fb($product_row['image']);

                $flag = $Product_ImageModel->save($product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }



            //处理item_id
            if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
            {
                //查找当前商品下信息，删除废弃的， 取差集
                $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_id'));

                if ($del_item_id_row)
                {
                    $Product_ItemModel->remove($del_item_id_row);
                }
            }


            //var_dump(  $product_row['items'] );die();
            //添加修改当前的
            if ($product_row['items'])
            {


                $flag = $Product_ItemModel->save($product_row['items'], true);



                check_rs($flag, $rs_row);
            }
        }



        return is_ok($rs_row) ? $product_id : false;

    }


    /**
     * 添加怡亚通供应链的商品到店铺
     */
    public function saveYYTProduct($product_row)
    {
        if (!$product_row['base']['store_id'])
        {
            throw new Exception(__('错误的店铺ID'));
        }


        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $rs_row = array();

        $Number_SeqModel = new Number_SeqModel();

        if (isset($product_row['product_id']) && $product_row['product_id'])
        {
            $product_id = $product_row['product_id'];

            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_row['base']['product_id'] = $product_id;
            }
        }
        else
        {
            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

                if ($product_id)
                {
                    $product_row['base']['product_id'] = $product_id;
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品Id异常!'));
                }
            }
            else
            {
                throw new Zero_Exception_Db(__('商品Id不存在!'));
            }


            $product_row['base']['product_add_time']       = get_datetime()           ; // 添加时间
            $product_row['index']['product_add_time']      = $product_row['base']['product_add_time']          ; // 添加时间
        }

        //Base
        if (isset($product_row['base']) && $product_row['base'])
        {
            $product_row['base']['product_verify_id']          = 3001;
            $product_row['base']['product_state_id']           = 1001;
            $product_row['base']['product_min_retail_price']   = $product_row['base']['product_unit_price'];
            $product_row['base']['product_max_retail_price']   = $product_row['base']['product_unit_price'];

            $product_id = $this->save($product_row['base'], true);

            $flag = $product_id;
            if (false === check_rs($product_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
            }
        }

        //商品辅助属性
        if (isset($product_row['product_assist']) && $product_row['product_assist'])
        {
            /* @var $Product_AssistIndexModel  Product_AssistIndexModel  */
            $Product_AssistIndexModel  = Product_AssistIndexModel::getInstance();
            $flag = $Product_AssistIndexModel ->save($product_row['product_assist']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品辅助属性失败!'));
            }
        }

        if (isset($product_row['index']) && $product_row['index'])
        {
            $product_row['index']['product_id'] = $product_id;

            $product_row['index']['product_unit_price']             = $product_row['base']['product_unit_price']  ;
            $product_row['index']['product_unit_points']            = $product_row['base']['product_unit_points']  ;
            $product_row['index']['product_min_retail_price']       = $product_row['base']['product_min_retail_price']  ;
            $product_row['index']['product_max_retail_price']       = $product_row['base']['product_max_retail_price']  ;
            $product_row['index']['product_verify_id']              = 3001;
            $product_row['index']['product_state_id']               = 1001;

            //绑定商品的店铺分类
            $product_row['index']['store_product_cat_id']           = $product_row['index']['store_category_ids']          ; // 商品分类
            $product_row['index']['store_category_ids']             = $product_row['index']['store_category_ids']          ; // 店铺商品分类

            //判断店铺是否开启
            $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
            $product_row['index']['store_is_open']        = $store_row['store_is_open'];
            $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];

            /* @var $Product_IndexModel Product_IndexModel */
            $Product_IndexModel = Product_IndexModel::getInstance();

            $flag = $Product_IndexModel->save($product_row['index']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        }

        if (isset($product_row['detail']) && $product_row['detail'])
        {
            $product_row['detail']['product_id'] = $product_id;

            /* @var $Product_DetailModel Product_DetailModel */
            $Product_DetailModel = Product_DetailModel::getInstance();
            $flag = $Product_DetailModel->save($product_row['detail']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }


        if (isset($product_row['data']) && $product_row['data'])
        {
            $product_row['data']['product_id'] = $product_id;

            /* @var $Product_DataModel Product_DataModel */
            $Product_DataModel = Product_DataModel::getInstance();
            $flag = $Product_DataModel->save($product_row['data']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        }


        $product_spec = array();
        $product_uniqid = array();

        //保存item
        if (false !== check_rs($flag, $rs_row))
        {
            //根据规格，计算当前的item_id.

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();

            /* @var $Product_ItemSeqModel Product_ItemSeqModel */
            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            //判断店铺是否开启进销存
            $sc_is_enabled_invoicing = Store_ConfigModel::ifEnabledInvoicing($product_row['base']['store_id']);


            foreach ($product_row['items'] as $key => $item_row) {

                //进销存，禁止修改数量
                if ($sc_is_enabled_invoicing)
                {
                    unset($product_row['items'][$key]['item_quantity']);
                }

                $product_row['items'][$key]['product_id']   = $product_id;
                $product_row['items'][$key]['product_type'] = $product_row['base']['product_type'];

                foreach ($item_row['item_spec'] as $spec)
                {
                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
                }

                $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);



                if ( false && isset($product_row['items'][$key]['item_id']) && $product_row['items'][$key]['item_id'])
                {
                    //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_id且是合法的itemid
                    //不根据用户传入处理数据，省事些。

                }
                else
                {
                    //ITEM_ID/SKU唯一编号表。
                    //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                    $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                    sort($spec_item_id_row);
                    //print_r($spec_item_id_row);
                    //die();
                    $sku_uniqid = implode('-', $spec_item_id_row);
                    $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                    $product_item_seq_id = md5($product_item_seq_val);


                    if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
                    {
                        $item_id = $product_item_seq_row['item_id'];
                    }
                    else
                    {
                        $field_row = array();
                        $field_row['product_id'] = $product_id;
                        $field_row['product_item_seq_val'] = $product_item_seq_val;
                        $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                        if ($item_id)
                        {
                            $field_row['item_id']  = $item_id;

                            $flag = $Product_ItemSeqModel->add($field_row);
                            check_rs($flag, $rs_row);
                        }
                        else
                        {
                            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                        }
                    }

                    $product_row['items'][$key]['item_id']   = $item_id;
                    $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));

                    //生成商家SKU
                    if ($product_row['items'][$key]['item_number'])
                    {
                        //item_number
                    }
                    else
                    {
                        //$product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);
                        $product_row['items'][$key]['item_number'] = "";
                    }
                }


                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }



            if (isset($product_row['info']) && $product_row['info'])
            {
                $product_row['info']['product_id'] = $product_id;

                //修改数据格式
                foreach ($product_spec as $i=>$item)
                {
                    $product_spec[$i]['item'] = array_values($item['item']);
                }

                $product_row['info']['product_spec'] = array_values($product_spec);

                $product_row['info']['product_uniqid'] = $product_uniqid;

                //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]


                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            }


            //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]

            //保存product image, 图片和规格属性一起保存
            if (isset($product_row['image']) && $product_row['image'])
            {

                foreach ($product_row['image'] as $k=>$image_row)
                {
                    unset($product_row['image'][$k]['id']);
                    unset($product_row['image'][$k]['item_default_id']);
                    $product_row['image'][$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_row['image'][$k]['item_image_other'])
                    {
                        $product_row['image'][$k]['item_image_other'] = array_filter($product_row['image'][$k]['item_image_other']);
                    }
                }

                //spec_id == 1 buildin
                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //to do 删除废弃的
                //处理item_id
                if ($product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id)))
                {
                }

                //不需要则删除
                $product_image_id_now_row = array();

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    foreach ($product_row['image'] as $k=>$image_row)
                    {
                        if ($image_row['color_id'] == $product_image_row['color_id'])
                        {
                            $product_image_id_now_row[] = $product_image_id;

                            //修正id
                            $product_row['image'][$k]['product_image_id'] = $product_image_id;
                            continue;
                        }
                    }
                }

                //查找当前商品下信息，删除废弃的， 取差集
                $del_product_image_id_row = array_diff(array_keys($product_image_rows), $product_image_id_now_row);

                if ($del_product_image_id_row)
                {
                    $Product_ImageModel->remove($del_product_image_id_row);
                }

                fb($product_row['image']);

                $flag = $Product_ImageModel->save($product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }



            //处理item_id
            if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
            {
                //查找当前商品下信息，删除废弃的， 取差集
                $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_id'));

                if ($del_item_id_row)
                {
                    $Product_ItemModel->remove($del_item_id_row);
                }
            }

            //添加修改当前的
            if ($product_row['items'])
            {
                $flag = $Product_ItemModel->save($product_row['items'], true);
                check_rs($flag, $rs_row);
            }
        }


        return is_ok($rs_row) ? $product_id : false;
    }



    /**
     * 商品是否可以上架
     * 如果是分销商品 在供应商已下架商品的情况下 这个分销商品不能下架
     * @param array $productRow 商品ID
     * @return bool
     */
    public function canOnShelf($productRow){
        if(!$productRow){
            return false;
        }
        //判断库存
        if($productRow['items']){
            $itemQuantityNum  = array_sum(array_column($productRow['items'],'item_quantity'));
        } else {
            $productId = $productRow['product_id'];
            $productItemLists = Product_ItemModel::getInstance()->find(['product_id' => $productId]);
            $itemQuantityNum  = array_sum(array_column($productItemLists,'item_quantity'));
        }
        if($itemQuantityNum <= 0 ){
            return false;
        }
        //判断供应商商品
        if($productRow['product_parent_id']){
            $productParentId = $productRow['product_parent_id'];
            $productParentRow = $this->getOne($productParentId);
            if( !$productParentRow || $productParentRow['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL ){
                return false;
            }
            $productParentItemLists = Product_ItemModel::getInstance()->find(['product_id' => $productParentId]);
            $parentItemQuantityNum = array_sum(array_column($productParentItemLists,'item_quantity'));
            if($parentItemQuantityNum <= 0 ){
                return false;
            }
        }
        return true;
    }

    /*
    *设置查询条件
     */
    final public function setColumns($column=[]){
        $this ->column = $column ;
    }
    /*
    获取查询条件
     */
    final public function getColumns(){
        return $this ->column ;
    }


     public function   getInfoBySql($column_row = array()){
     
        $sql = "SELECT * FROM  {$this->_tableName} WHERE 1=1 ";
       
        $where = " " ;
        foreach($column_row as $k=>$v){
            
            $sumble = explode(":",$k);
            $filed = $sumble[0] ;
            $simple = "=" ;


            if(isset($sumble[1])){
               $simple = $sumble[1] ;
               $simple = trim($simple) ;
            }
            switch($simple) {
                case '=':
                    $where .= " and {$filed} =  '".$v."'" ;
                    break;
                default:
                    $where .= " and {$filed}  {$simple} '".$v."'" ;
                    # code...
                    break;
            }
           
        }
         
        $sql .= $where ;
        $result = $this->sql->getAll($sql);
        return $result ;
       

    }

    // 计算两点的距离

    /**
     * 根据起点坐标和终点坐标测距离
     * @param  [array]   $from 	[起点坐标(经纬度),例如:array(118.012951,36.810024)]
     * @param  [array]   $to 	[终点坐标(经纬度)]
     * @param  [bool]    $km        是否以公里为单位 false:米 true:公里(千米)
     * @param  [int]     $decimal   精度 保留小数位数
     * @return [string]  距离数值
     */
    public  function get_distance($from,$to,$km=true,$decimal=2)
    {
        sort($from);
        sort($to);
        $EARTH_RADIUS = 6370.996; // 地球半径系数

        $distance = $EARTH_RADIUS * 2 * asin(sqrt(pow(sin(($from[0] * pi() / 180 - $to[0] * pi() / 180) / 2), 2) + cos($from[0] * pi() / 180) * cos($to[0] * pi() / 180) * pow(sin(($from[1] * pi() / 180 - $to[1] * pi() / 180) / 2), 2))) * 1000;

        if ($km) {
            $distance = $distance / 1000;
        }
        return round($distance, $decimal);

    }
    public function saveImgProduct($product_base)
    {
        $Number_SeqModel = new Number_SeqModel();
        $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

        if ($product_id)
        {
            $product_row['base']['product_id'] = $product_id;
        }
        else
        {
            throw new Zero_Exception_Db(__('生成商品Id异常!'));
        }
        $product_row['base']['product_name'] = $product_base['items'][0]['product_name'];
        $product_row['base']['product_image'] = $product_base['items'][0]['product_image'];
        $product_row['base']['product_image_other'] = array_column($product_base['items'],'product_image');
        $product_row['base']['store_id'] =$product_base['items'][0]['store_id'];
        $product_row['base']['store_name'] = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id'])['store_name'];
        $product_row['base']['product_market_price'] = max(array_column($product_base['items'],'product_market_price')) ;
        $product_row['base']['product_unit_price'] = max(array_column($product_base['items'],'product_unit_price')) ;
        $product_row['base']['product_verify_id'] = 3001;
        $product_row['base']['product_state_id'] = 1001;
        $product_row['base']['product_add_time'] = date("Y-m-d H:i:s");
        $product_id = $this->save($product_row['base'], true);
        if (false === check_rs($product_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品base数据失败!'));
        }
        $product_row['index']['product_id'] = $product_id;
        $product_row['index']['product_name'] = $product_row['base']['product_name'];
        $product_row['index']['product_name_index'] = $product_row['base']['product_name'];
        $product_row['index']['kind_id'] = 1201;
        $product_row['index']['store_id'] = $product_row['base']['store_id'];

        $product_row['index']['category_id'] = $product_base['items'][0]['category_id'];
        $product_row['index']['category_ids'] = $product_base['items'][0]['category_ids'];
        $product_row['index']['product_quantity'] = array_sum(array_column($product_base['items'],'product_quantity'));

        $product_row['index']['product_state_id']       = 1001  ;
        $product_row['index']['product_verify_id']      = 3001 ;
        $product_row['index']['product_unit_price']       = $product_row['base']['product_unit_price'] ;
        //判断店铺是否开启
        $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
        $product_row['index']['store_is_open'] = $store_row['store_is_open'];
        $product_row['index']['store_category_ids'] = $store_row['store_category_ids'];
        $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];
        $product_row['index']['product_add_time']       = $product_row['base']['product_add_time'];

        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();
        $flag = $Product_IndexModel->save($product_row['index']);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品index数据失败!'));
        }
        $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

        $product_row['items']['product_id']   = $product_id;



        $product_row['items']['item_spec'] = [];

        $field_row = array();
        $field_row['product_id'] = $product_id;

        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

        if ($item_id)
        {
            $field_row['item_id']  = $item_id;

            $flag = $Product_ItemSeqModel->add($field_row);
            check_rs($flag, $rs_row);
        }
        else
        {
            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
        }


        $product_row['items']['item_id']   = $item_id;
        $product_row['items']['item_market_price']   = max(array_column($product_base['items'],'product_market_price'));
        $product_row['items']['item_unit_price']   = max(array_column($product_base['items'],'product_unit_price'));
        $product_row['items']['item_quantity']   = array_sum(array_column($product_base['items'],'product_quantity'));;

        $product_row['items']['item_number'] = Zero_Utils_Url::short($item_id);


        $product_uniqid[$sku_uniqid] = array($item_id, $product_row['base']['product_unit_price']);// todo pricessadsadasda


        $product_row['info']['product_id'] = $product_id;


        $product_row['info']['product_spec'] = [];

        $product_row['info']['product_uniqid'] = $product_uniqid;

        /* @var $Product_InfoModel Product_InfoModel */
        $Product_InfoModel = Product_InfoModel::getInstance();
        $flag = $Product_InfoModel->save($product_row['info']);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
        }

        $product_row['data']['product_id'] = $product_id;

        /* @var $Product_DataModel Product_DataModel */
        $Product_DataModel = Product_DataModel::getInstance();
        $flag = $Product_DataModel->save($product_row['data']);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品data数据失败!'));
        }

        $flag = Product_ItemModel::getInstance()->save($product_row['items'], true);

        check_rs($flag, $rs_row);
    }
    public function loadZipProduct($data,$pics_file,$details_file,$str)
    {
        $data = array_values($data);
        $product_base = array();
        foreach ($data as $key => $value) {
            $store_id = $value["store_id"];

            $product_base[$key]['product_name']= $value["product_name"];
            $product_base[$key]['product_image_other']= $this->getAllImage($pics_file.'/'.$value["product_image_other"],$str);
            $product_base[$key]['product_image']= $product_base[$key]['product_image_other'][0];
            $product_base[$key]['product_unit_price']= $value["product_unit_price"];
            $product_base[$key]['product_quantity']= $value["product_quantity"];
            $product_base[$key]['product_sales_num']= $value["product_sales_num"];
            $product_base[$key]['product_market_price']= $value["product_market_price"];
            $store_base = Store_BaseModel::getInstance()->findOne(array('store_id'=>$store_id));
            $product_base[$key]['store_id']= $store_id ;
            $product_base[$key]['store_name']=  $store_base["store_name"];

            if(file_exists($details_file.'/'.$value["product_detail"])){
                $product_detail = $details_file.'/'.$value["product_detail"] ;
                $product_base[$key]['product_detail']= $this->getDetail($product_detail);
            }else {
                $product_base[$key]['product_detail']= '';
            }
            $category_ids = Base_ProductCategoryModel::getInstance()->fixCategory($value["category_names"]);
            if($category_ids){

            }else{
                throw new Zero_Exception_Db(__('产品分类错误!'));
                continue ;
            }
            $product_base[$key]['category_id']= end($category_ids);
            $product_base[$key]['category_ids']= implode(',',$category_ids);
            $product_base[$key]['product_add_time']= date('Y-m-d H:i:s');
            $product_base[$key]['product_tags']= $store_base["product_tags"];
            $items = array();
            $items['item_spec'] =[];
            $items['item_unit_price'] = $product_base[$key]['product_unit_price'];
            $items['item_market_price'] =$product_base[$key]['product_market_price'];
            $items['item_quantity'] = $product_base[$key]['product_quantity'];
            $product_base[$key]['items'][0]= $items;
        }
        // return $product_base;
        foreach ($product_base as $key => $value) {
            $flag[] = $this->saveImportProduct($value);

        }

        return is_ok($flag) ? $flag : false;
    }
    public function getAllImage($filename,$tmpname)
    {
        $arr = [];
        $prefix = ROOT_PATH . '/shop/data/upload/media/plantform/image/'.$tmpname;
        $url_prefix = Zero_Registry::get('base_url') . '/image.php/shop/data/upload/media/plantform/image/'.$tmpname;
        mkdir($prefix,0777);
        chmod($prefix,0777);
        if ($dh = opendir($filename)) {
            while (($file = readdir($dh)) !== false) {
                if ($file!="." && $file!="..") {
                    $arr[] = $filed_name.'/'.$file;
                }
            }
            closedir($dh);
        }
        foreach ($arr as $key => $value) {
            $file_type = explode('.',$value)[1];
            $str = time().rand(1000,10000);
            $file_name = $str . "." . $file_type;
            $filename1 =  $prefix .'/'. $file_name;
            chmod($filename.$value,0777);
            copy($filename.$value,$filename1);
            $arr1[$key] = $url_prefix.'/'. $file_name;
            //
        }
        return $arr1;
    }
    public function getDetail($filename)
    {
        $phpword = new WordPHP();
        $html = $phpword->readDocument($filename);

        return $html;
    }
    /**
     * 导入商品
     */

    public function importExcelProducts($array)
    {
        $product_base = array();

        foreach ($array as $key => $value) {

            $product_base[$key]['product_name']= $value[0]["product_name"];
            $product_base[$key]['store_id']= $value[0]["store_id"];

            $product_base[$key]['product_number']= $value[0]["product_number"];
            $product_base[$key]['product_tips']= $value[0]["product_tips"];
            $category_ids = Base_ProductCategoryModel::getInstance()->fixCategory($value[0]["category_id"]);
            if($category_ids ){

            }else{
                throw new Zero_Exception_Db(__('产品分类category_id错误'));
            }
            $product_base[$key]['category_id']= end($category_ids);
            $product_base[$key]['category_ids']= implode(',',$category_ids);
            $product_base[$key]['product_add_time']= $value[0]["product_add_time"];
            $product_base[$key]['product_tags']= $value[0]["product_tags"];

            $store_id = $product_base[$key]['store_id'] ;


            $item = array();
            foreach ($value as $k => $v) {
                $item[$k]['item_market_price'] = $v["item_market_price"];
                $item[$k]['item_unit_price'] = $v["item_unit_price"];
                $item[$k]['item_min_buy'] = $v["item_min_buy"];
                $item[$k]['item_buy_limit'] = $v["item_buy_limit"];
                $item[$k]['item_quantity'] = $v["item_quantity"];
                $spec1 =[];$spec2 =[];$spec3 =[];$spec4 =[];$spec5 =[];
                $spec6 =[];$spec7 =[];$spec8 =[];$spec9 =[];$spec10 =[];
                $base_product_spec = Base_ProductSpecModel::getInstance();
                if($v["specname1"]){
                    $v["specname1"] = trim($v["specname1"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname1"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec1= ['id'=>$spec_id,'name'=>$v["specname1"],'value'=>$v["specval1"]];
                    }

                }
                if($v["specname2"]){
                    $v["specname2"] = trim($v["specname2"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname2"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec2= ['id'=>$spec_id,'name'=>$v["specname2"],'value'=>$v["specval2"]];
                    }

                }
                if($v["specname3"]){
                    $v["specname3"] = trim($v["specname3"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname3"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec3= ['id'=>$spec_id,'name'=>$v["specname3"],'value'=>$v["specval3"]];
                    }
                }
                if($v["specname4"]){
                    $v["specname4"] = trim($v["specname4"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname4"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec4= ['id'=>$spec_id,'name'=>$v["specname4"],'value'=>$v["specval4"]];
                    }
                }
                if($v["specname5"]){
                    $v["specname5"] = trim($v["specname5"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname5"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec5= ['id'=>$spec_id,'name'=>$v["specname5"],'value'=>$v["specval5"]];
                    }
                }
                if($v["specname6"]){
                    $v["specname6"] = trim($v["specname6"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname6"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec6= ['id'=>$spec_id,'name'=>$v["specname6"],'value'=>$v["specval6"]];
                    }
                }
                if($v["specname7"]){
                    $v["specname7"] = trim($v["specname7"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname7"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec7= ['id'=>$spec_id,'name'=>$v["specname7"],'value'=>$v["specval7"]];
                    }
                }
                if($v["specname8"]){
                    $v["specname8"] = trim($v["specname8"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname8"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec8= ['id'=>$spec_id,'name'=>$v["specname8"],'value'=>$v["specval8"]];
                    }
                }
                if($v["specname9"]){
                    $v["specname9"] = trim($v["specname9"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname9"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec9 = ['id'=>$spec_id,'name'=>$v["specname9"],'value'=>$v["specval9"]];
                    }
                }
                if($v["specname10"]){
                    $v["specname10"] = trim($v["specname10"]);
                    $spec_id1 = $base_product_spec->findOne(array('spec_name'=>$v["specname10"]));
                    if($spec_id1){
                        $spec_id = $spec_id1['spec_id'];
                        $spec10= ['id'=>$spec_id,'name'=>$v["specname10"],'value'=>$v["specval10"]];
                    }
                }
                $spec_row = array_filter([$spec1,$spec2,$spec3,$spec4,$spec5,$spec6,$spec7,$spec8,$spec9,$spec10]);
                $spec =[];
                foreach ($spec_row as $kk => $vv) {
                    $productSpecItemModel = Product_SpecItemModel::getInstance();
                    $spec_item_data       = $productSpecItemModel->findOne(array('spec_id'=>$vv['id'],'spec_item_name'=>$vv['value'],'store_id'=>$store_id));
                    if( $spec_item_data ){
                        $item1['id'] = $spec_item_data['spec_item_id'];
                        $item1['name'] = $vv['value'];
                    } else {
                        $add_spec_item_row = array();
                        $add_spec_item_row['store_id']       = $store_id;
                        $add_spec_item_row['spec_id']        = $vv['id'];
                        $add_spec_item_row['spec_item_name'] = $vv['value'];
                        $spec_item_id = $productSpecItemModel->add($add_spec_item_row,true);
                        if (false === check_rs($spec_item_id, $rs_row))
                        {
                            throw new Zero_Exception_Db(__('同步商品规格失败'));
                        }
                        $item1['id'] = $spec_item_id;
                        $item1['name'] = $vv['value'];
                    }
                    $spec[$kk]['id']= $vv['id'];
                    $spec[$kk]['name']= $vv['name'];
                    $spec[$kk]['item']= $item1;
                }
                $item[$k]['item_spec'] = $spec;

            }
            $product_base[$key]['product_market_price']= min(array_column($item,'item_market_price'));
            $product_base[$key]['product_unit_price']= min(array_column($item,'item_unit_price'));
            $product_base[$key]['product_buy_limit']= min(array_column($item,'item_buy_limit'));
            $product_base[$key]['product_quantity']= array_sum(array_column($item,'item_quantity'));
            $product_base[$key]['items']= $item;
        }
        // return $product_base;
        foreach ($product_base as $key => $value) {
            $flag[] = $this->saveImportProduct($value);
        }

        return is_ok($flag) ? $flag : false;
    }
    public function saveImportProduct($product_base)
    {
        $Number_SeqModel = new Number_SeqModel();
        $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

        if ($product_id)
        {
            $product_row['base']['product_id'] = $product_id;
        }
        else
        {
            throw new Zero_Exception_Db(__('生成商品Id异常!'));
        }
        $product_row['base']['product_name'] = $product_base['product_name'];
        $product_row['base']['product_image'] = $product_base['product_image'];
        $product_row['base']['product_image_other'] = $product_base['product_image_other']?$product_base['product_image_other']:$product_base['product_image'];
        $product_row['base']['store_id'] = $product_base['store_id'];
        $product_row['base']['store_name'] = Store_BaseModel::getInstance()->getOne($product_base['store_id'])['store_name'];
        $product_row['base']['product_market_price'] = $product_base['product_market_price'];
        $product_row['base']['product_unit_price'] = $product_base['product_unit_price'];
        $product_row['base']['product_verify_id'] = 3001;
        $product_row['base']['product_state_id'] = 1001;
        $product_row['base']['product_add_time'] = $product_base['product_add_time']?$product_base['product_add_time']: date("Y-m-d H:i:s");
        $product_id = $this->save($product_row['base'], true);
        if (false === check_rs($product_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品base数据失败!'));
        }
        $product_row['index']['product_id'] = $product_id;
        $product_row['index']['product_name'] = $product_base['product_name'];
        $product_row['index']['product_name_index'] = $product_base['product_name'];
        $product_row['index']['kind_id'] = 1201;
        $product_row['index']['store_id'] = $product_base['store_id'];
        $product_row['index']['category_id'] = $product_base['category_id'];
        $product_row['index']['category_ids'] = $product_base['category_ids'];
        $product_row['index']['product_quantity'] = $product_base['product_quantity'];

        $product_row['index']['product_state_id']       = $product_row['base']['product_state_id']  ;
        $product_row['index']['product_verify_id']      = $product_row['base']['product_verify_id']          ;
        $product_row['index']['product_unit_price']       = $product_row['base']['product_unit_price']  ;
        //判断店铺是否开启
        $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
        $product_row['index']['store_is_open'] = $store_row['store_is_open'];
        $product_row['index']['store_category_ids'] = $store_row['store_category_ids'];
        $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];
        $product_row['index']['product_add_time']       = $product_row['base']['product_add_time'];

        /* @var $Product_IndexModel Product_IndexModel */
        $Product_IndexModel = Product_IndexModel::getInstance();
        $flag = $Product_IndexModel->save($product_row['index']);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品index数据失败!'));
        }
        $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();
        $product_row['items'] = $product_base['items'];
        foreach ($product_row['items'] as $key => $item_row) {


            foreach ($item_row['item_spec'] as $spec)
            {
                $product_spec[$spec['id']]['id'] = $spec['id'];
                $product_spec[$spec['id']]['name'] = $spec['name'];
                $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
            }

            $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);

            $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
            sort($spec_item_id_row);

            $sku_uniqid = implode('-', $spec_item_id_row);
            $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
            $product_item_seq_id = md5($product_item_seq_val);


            if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
            {
                $item_id = $product_item_seq_row['item_id'];
            }
            else
            {
                $field_row = array();
                $field_row['product_id'] = $product_id;
                $field_row['product_item_seq_val'] = $product_item_seq_val;
                $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                if ($item_id)
                {
                    $field_row['item_id']  = $item_id;

                    $flag = $Product_ItemSeqModel->add($field_row);
                    check_rs($flag, $rs_row);
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                }
            }
            $product_row['items'][$key]['product_id']   = $product_id;
            $product_row['items'][$key]['item_id']   = $item_id;

            $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));

            $product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);


            $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
        }

        $product_row['info']['product_id'] = $product_id;
        $product_row['info']['product_number'] = $product_base['product_number'];

        //修改数据格式
        foreach ($product_spec as $i=>$item)
        {
            $product_spec[$i]['item'] = array_values($item['item']);
        }

        $product_row['info']['product_spec'] = array_values($product_spec);

        $product_row['info']['product_uniqid'] = $product_uniqid;

        //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]
        $product_row['info']['product_buy_limit'] = $product_base['product_buy_limit'];

        /* @var $Product_InfoModel Product_InfoModel */
        $Product_InfoModel = Product_InfoModel::getInstance();
        $flag = $Product_InfoModel->save($product_row['info']);


        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
        }

        $product_row['data']['product_id'] = $product_id;

        /* @var $Product_DataModel Product_DataModel */
        $Product_DataModel = Product_DataModel::getInstance();
        $flag = $Product_DataModel->save($product_row['data']);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品data数据失败!'));
        }

        $flag = Product_ItemModel::getInstance()->save($product_row['items'], true);

        check_rs($flag, $rs_row);
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品item数据失败!'));
        }

        if (isset($product_base['product_detail']) && $product_base['product_detail'])
        {
            $product_row['detail']['product_id'] = $product_id;
            $product_row['detail']['product_detail'] = $product_base['product_detail'];
            /* @var $Product_DetailModel Product_DetailModel */
            $Product_DetailModel = Product_DetailModel::getInstance();
            $flag = $Product_DetailModel->save($product_row['detail']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }
        return is_ok($rs_row) ? $product_id : false;
    }



    /*
     * 拷贝商品，单个拷贝
     * */
    public function copyProduct($store_id,$old_product_id,$product_name,$proportion_id,$access_user_level_id,$price_increase_ratio  = 0,$price = 0){
        $rs_row = array();

        $product_spec   = array();
        $product_uniqid = array();

        $product_base = $this->getOne($old_product_id);
        if(empty($product_base)){
            throw new Zero_Exception_Db(__('商品不存在!'));
        }

        if($product_base['store_id'] != $store_id){
            throw new Zero_Exception_Db(__('店铺ID有误!'));
        }

        $goods_source_id = $product_base['goods_source_id'];
        //$external_sku_id = $product_base['external_sku_id'];

        //平台内部商品
        if($goods_source_id == 0){
            if(empty($price_increase_ratio) || $price_increase_ratio < 0)
            {
                throw new Exception('请填写价格上浮比例');
            }
        }else{
            if(empty($price) || $price < 0)
            {
                throw new Exception('请填写销售价格');
            }
        }

        $base_user_level     = Base_UserLevelModel::getInstance()->getOne($access_user_level_id);
        $price_increase_rate = $base_user_level['price_increase_rate'];


        $product_item_rows = Product_ItemModel::getInstance()->find(array('product_id'=>$old_product_id));
        $product_item_rows = array_values($product_item_rows);

        //判断商品是否已经复制过
        $exist_product_index = Product_IndexModel::getInstance()->findOne(array('copy_product_id'=>$old_product_id,'access_user_level_id'=>$access_user_level_id));

        $remove_flag = true;
        if($exist_product_index)
        {
            //删除之后，重新添加
            $remove_flag = $this->removeProduct($exist_product_index['product_id']);
        }

        if($remove_flag)
        {
            $Number_SeqModel = new Number_SeqModel();
            $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);
            if ($product_id)
            {

            }
            else
            {
                throw new Zero_Exception_Db(__('生成商品Id异常!'));
            }

            $product_base['product_id'] = $product_id;
            $product_base['product_add_time']      = get_datetime(); // 添加时间
            $product_base['product_sale_time']     = get_datetime(); // 添加时间
            // MySQL 8 拒绝源商品遗留的 null/'0000-00-00' 写入 datetime
            $product_base['product_update_time']   = get_datetime();
            $product_base['proportion_id']         = $proportion_id;
            unset($product_base['id']);


            if($goods_source_id == 0){
                $product_unit_price = $product_base['product_unit_price']/$price_increase_ratio;
            }else{
                $product_unit_price = $price;
            }

            $product_base['product_unit_price'] = round($product_unit_price, 2);
            $product_base['copy_product_id']      = $old_product_id;

            $flag = Product_BaseModel::getInstance()->save($product_base);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品base数据失败!'));
            }


            $product_index = Product_IndexModel::getInstance()->getOne($old_product_id);
            $product_index['product_id']           = $product_id;
            $product_index['product_name']         = $product_name;
            $product_index['product_name_index']   = $product_name;
            $product_index['product_add_time']     = get_datetime(); // 添加时间
            $product_index['access_user_level_id'] = $access_user_level_id;

            if($goods_source_id == 0){
                $product_unit_price = $product_index['product_unit_price']/$price_increase_ratio;
            }else{
                $product_unit_price = $price;
            }

            $product_index['product_unit_price'] = round($product_unit_price, 2);
            $product_index['copy_product_id']      = $old_product_id;
            $product_index['price_increase_rate']  = $price_increase_rate;

            unset($product_index['id']);
            $flag = Product_IndexModel::getInstance()->save($product_index);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }


            $product_data  = Product_DataModel::getInstance()->getOne($old_product_id);
            $product_data['product_id'] = $product_id;
            $product_data['product_edit_time'] = date('Y-m-d H:i:s',time());
            unset($product_data['id']);
            $flag = Product_DataModel::getInstance()->save($product_data);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }


            $product_detail  = Product_DetailModel::getInstance()->getOne($old_product_id);
            $product_detail['product_id'] = $product_id;
            unset($product_detail['id']);
            $flag = Product_DetailModel::getInstance()->save($product_detail);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }


            $proportion = Distribution_ProportionModel::getInstance()->getOne($proportion_id);
            $productSpecItemModel = Product_SpecItemModel::getInstance();
            foreach($product_item_rows as $key => $item_row)
            {
                $product_item_rows[$key]['product_id']       = $product_id;
                $product_item_rows[$key]['copy_product_id']  = $old_product_id;
                $product_item_rows[$key]['copy_item_id']     = $item_row['item_id'];
                unset($product_item_rows[$key]['id']);


                if($goods_source_id == 0){
                    $item_unit_price = $item_row['item_unit_price']/$price_increase_ratio;
                }else{
                    $item_unit_price = $price;
                }

                $product_item_rows[$key]['item_unit_price'] = round($item_unit_price, 2);

                if($proportion){
                    $product_item_rows[$key]['distribution_one_primary'] = round(($proportion['one_primary']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_one_intermediate'] = round(($proportion['one_intermediate']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_one_senior'] = round(($proportion['one_senior']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_two_primary'] = round(($proportion['two_primary']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_two_intermediate'] = round(($proportion['two_intermediate']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_two_senior'] = round(($proportion['two_senior']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_three_primary'] = round(($proportion['three_primary']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_three_intermediate'] = round(($proportion['three_intermediate']*$item_unit_price/100),2);
                    $product_item_rows[$key]['distribution_three_senior'] = round(($proportion['three_senior']*$item_unit_price/100),2);
                }


                foreach ($item_row['item_spec'] as $spec_key => $spec )
                {
                    $spec_item_data       = $productSpecItemModel->findOne(array('spec_id'=>$spec['id'],'spec_item_name'=>$spec['item']['name'],'store_id'=>$store_id));

                    $spec['item']['id']                = $spec_item_data['spec_item_id'];
                    $product_spec[$spec['id']]['id']   = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id']   = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];

                    $item_row['item_spec'][$spec_key] = $spec;

                    if( $spec['id'] == 1001 ){
                        $product_item_rows[$key]['color_id'] = $spec['item']['id'];
                    }
                }

                $product_item_rows[$key]['item_spec'] = array_values($item_row['item_spec']);

                //ITEM_ID/SKU唯一编号表。
                //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                sort($spec_item_id_row);
                $sku_uniqid = implode('-', $spec_item_id_row);
                $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                $product_item_seq_id = md5($product_item_seq_val);

                $field_row = array();
                $field_row['product_id'] = $product_id;
                $field_row['product_item_seq_val'] = $product_item_seq_val;
                $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                $Number_SeqModel = new Number_SeqModel();
                $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                if ($item_id)
                {
                    $field_row['item_id']  = $item_id;
                    $flag = Product_ItemSeqModel::getInstance()->add($field_row);
                    check_rs($flag, $rs_row);
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                }


                $product_item_rows[$key]['item_id'] = $item_id;
                $product_item_rows[$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));


                //生成商家SKU
                if ($product_item_rows[$key]['item_number'])
                {
                    //item_number
                }
                else
                {
                    $product_item_rows[$key]['item_number'] = "";
                }


                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }

            if($product_item_rows)
            {
                $flag = Product_ItemModel::getInstance()->save(array_values($product_item_rows), true);
                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品item数据失败!'));
                }
            }

            $product_info  = Product_InfoModel::getInstance()->getOne($old_product_id);
            $product_info['product_id'] = $product_id;
            unset($product_info['id']);

            if(!$product_info['unit_name']){
                $product_info['unit_name'] = "";
            }
            foreach ($product_spec as $i=>$item)
            {
                $product_spec[$i]['item'] = array_values($item['item']);
            }
            $product_info['product_spec']   = array_values($product_spec);
            $product_info['product_uniqid'] = $product_uniqid;
            $flag = Product_InfoModel::getInstance()->save($product_info);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品info数据失败!'));
            }


            $product_image_rows  = Product_ImageModel::getInstance()->find(array('product_id'=>$old_product_id));
            //保存product image, 图片和规格属性一起保存
            if ($product_image_rows)
            {
                $spec_color_row = array();
                if( $product_spec[1001]  ){
                    foreach ($product_spec[1001]['item'] as $k => $product_spec_color_row ) {
                        $spec_color_row[$product_spec_color_row['name']] = $product_spec_color_row['id'];
                    }
                }


                foreach ($product_image_rows as $k=>$image_row)
                {
                    unset($product_image_rows[$k]['product_image_id']);
                    unset($product_image_rows[$k]['id']);
                    unset($product_image_rows[$k]['item_default_id']);

                    if( $spec_color_row[$image_row['color_name']] ){
                        $product_image_rows[$k]['color_id'] = $spec_color_row[$image_row['color_name']];
                    }


                    $product_image_rows[$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_image_rows[$k]['item_image_other'])
                    {
                        $product_image_rows[$k]['item_image_other'] = array_filter($product_image_rows[$k]['item_image_other']);
                    }
                }

                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();
                $flag = $Product_ImageModel->save(array_values($product_image_rows));

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }


        }


        return is_ok($rs_row) ? $product_id : false;
    }


    /**
     * 添加怡亚通供应链的商品到店铺
     */
    public function saveWYProduct($product_row)
    {
        if (!$product_row['base']['store_id'])
        {
            throw new Exception(__('错误的店铺ID'));
        }


        $rs_row = array();

        $Number_SeqModel = new Number_SeqModel();

        if (isset($product_row['product_id']) && $product_row['product_id'])
        {
            $product_id = $product_row['product_id'];

            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_row['base']['product_id'] = $product_id;
            }
        }
        else
        {
            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);

                if ($product_id)
                {
                    $product_row['base']['product_id'] = $product_id;
                }
                else
                {
                    throw new Zero_Exception_Db(__('生成商品Id异常!'));
                }
            }
            else
            {
                throw new Zero_Exception_Db(__('商品Id不存在!'));
            }


            $product_row['base']['product_add_time']       = get_datetime()           ; // 添加时间
            $product_row['index']['product_add_time']      = $product_row['base']['product_add_time']          ; // 添加时间
        }

        //Base
        if (isset($product_row['base']) && $product_row['base'])
        {
            $product_row['base']['product_verify_id']          = 3001;
            $product_row['base']['product_state_id']           = 1001;

            $product_id = $this->save($product_row['base'], true);

            $flag = $product_id;
            if (false === check_rs($product_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
            }
        }

        //商品辅助属性
        if (isset($product_row['product_assist']) && $product_row['product_assist'])
        {
            /* @var $Product_AssistIndexModel  Product_AssistIndexModel  */
            $Product_AssistIndexModel  = Product_AssistIndexModel::getInstance();
            $flag = $Product_AssistIndexModel ->save($product_row['product_assist']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品辅助属性失败!'));
            }
        }

        if (isset($product_row['index']) && $product_row['index'])
        {
            $product_row['index']['product_id'] = $product_id;

            $product_row['index']['product_unit_price']             = $product_row['base']['product_unit_price']  ;
            $product_row['index']['product_unit_points']            = $product_row['base']['product_unit_points']  ;
            $product_row['index']['product_verify_id']              = 3001;
            $product_row['index']['product_state_id']               = 1001;

            //绑定商品的店铺分类
            $product_row['index']['store_product_cat_id']           = $product_row['index']['store_category_ids']          ; // 商品分类
            $product_row['index']['store_category_ids']             = $product_row['index']['store_category_ids']          ; // 店铺商品分类

            //判断店铺是否开启
            $store_row = Store_BaseModel::getInstance()->getOne($product_row['base']['store_id']);
            $product_row['index']['store_is_open']        = $store_row['store_is_open'];
            $product_row['index']['store_is_selfsupport'] = $store_row['store_is_selfsupport'];

            /* @var $Product_IndexModel Product_IndexModel */
            $Product_IndexModel = Product_IndexModel::getInstance();

            $flag = $Product_IndexModel->save($product_row['index']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        }

        if (isset($product_row['detail']) && $product_row['detail'])
        {
            $product_row['detail']['product_id'] = $product_id;

            /* @var $Product_DetailModel Product_DetailModel */
            $Product_DetailModel = Product_DetailModel::getInstance();
            $flag = $Product_DetailModel->save($product_row['detail']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }


        if (isset($product_row['data']) && $product_row['data'])
        {
            $product_row['data']['product_id'] = $product_id;

            /* @var $Product_DataModel Product_DataModel */
            $Product_DataModel = Product_DataModel::getInstance();
            $flag = $Product_DataModel->save($product_row['data']);


            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        }


        $product_spec = array();
        $product_uniqid = array();

        //保存item
        if (false !== check_rs($flag, $rs_row))
        {
            //根据规格，计算当前的item_id.

            /* @var $Product_ItemModel Product_ItemModel */
            $Product_ItemModel = Product_ItemModel::getInstance();

            /* @var $Product_ItemSeqModel Product_ItemSeqModel */
            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            //判断店铺是否开启进销存
            $sc_is_enabled_invoicing = Store_ConfigModel::ifEnabledInvoicing($product_row['base']['store_id']);


            foreach ($product_row['items'] as $key => $item_row) {

                //进销存，禁止修改数量
                if ($sc_is_enabled_invoicing)
                {
                    unset($product_row['items'][$key]['item_quantity']);
                }

                $product_row['items'][$key]['product_id']   = $product_id;
                $product_row['items'][$key]['product_type'] = $product_row['base']['product_type'];

                foreach ($item_row['item_spec'] as $spec)
                {
                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
                }

                //$product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);
                $product_row['items'][$key]['item_spec'] = [];



                if ( false && isset($product_row['items'][$key]['item_id']) && $product_row['items'][$key]['item_id'])
                {
                    //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_id且是合法的itemid
                    //不根据用户传入处理数据，省事些。

                }
                else
                {
                    //ITEM_ID/SKU唯一编号表。
                    //product_id + sort(spec_item_id)   = 构造唯一ITEM ID
                    $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                    sort($spec_item_id_row);
                    //print_r($spec_item_id_row);
                    //die();
                    $sku_uniqid = implode('-', $spec_item_id_row);
                    $product_item_seq_val = sprintf('%s:%s', $product_id, $sku_uniqid);
                    $product_item_seq_id = md5($product_item_seq_val);


                    if ($product_item_seq_row = $Product_ItemSeqModel->getOne($product_item_seq_id))
                    {
                        $item_id = $product_item_seq_row['item_id'];
                    }
                    else
                    {
                        $field_row = array();
                        $field_row['product_id'] = $product_id;
                        $field_row['product_item_seq_val'] = $product_item_seq_val;
                        $field_row['product_item_seq_id']  = md5($product_item_seq_val);

                        $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                        if ($item_id)
                        {
                            $field_row['item_id']  = $item_id;

                            $flag = $Product_ItemSeqModel->add($field_row);
                            check_rs($flag, $rs_row);
                        }
                        else
                        {
                            throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                        }
                    }

                    $product_row['items'][$key]['item_id']   = $item_id;
                    $product_row['items'][$key]['item_name'] = $item_row['item_name'];

                    //生成商家SKU
                    if ($product_row['items'][$key]['item_number'])
                    {
                        //item_number
                    }
                    else
                    {
                        //$product_row['items'][$key]['item_number'] = Zero_Utils_Url::short($item_id);
                        $product_row['items'][$key]['item_number'] = "";
                    }
                }


                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);// todo pricessadsadasda
            }



            if (isset($product_row['info']) && $product_row['info'])
            {
                $product_row['info']['product_id'] = $product_id;

                //修改数据格式
                foreach ($product_spec as $i=>$item)
                {
                    $product_spec[$i]['item'] = array_values($item['item']);
                }

                $product_row['info']['product_spec'] = array_values($product_spec);

                $product_row['info']['product_uniqid'] = $product_uniqid;

                //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]


                /* @var $Product_InfoModel Product_InfoModel */
                $Product_InfoModel = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            }


            //[{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]},{'id' : spec_id, 'name' : spec_name, 'item':[{'id' : spec_item_id, 'name' : spec_item_name}, {'id' : spec_item_id, 'name' : spec_item_name}]}]

            //保存product image, 图片和规格属性一起保存
            if (isset($product_row['image']) && $product_row['image'])
            {

                foreach ($product_row['image'] as $k=>$image_row)
                {
                    unset($product_row['image'][$k]['id']);
                    unset($product_row['image'][$k]['item_default_id']);
                    $product_row['image'][$k]['product_id'] = $product_id;

                    //防御处理，防止传递空图片地址记录
                    if ($product_row['image'][$k]['item_image_other'])
                    {
                        $product_row['image'][$k]['item_image_other'] = array_filter($product_row['image'][$k]['item_image_other']);
                    }
                }

                //spec_id == 1 buildin
                /* @var $Product_ImageModel Product_ImageModel */
                $Product_ImageModel = Product_ImageModel::getInstance();

                //to do 删除废弃的
                //处理item_id
                if ($product_image_rows = $Product_ImageModel->find(array('product_id'=>$product_id)))
                {
                }

                //不需要则删除
                $product_image_id_now_row = array();

                foreach ($product_image_rows as $product_image_id=>$product_image_row)
                {
                    foreach ($product_row['image'] as $k=>$image_row)
                    {
                        if ($image_row['color_id'] == $product_image_row['color_id'])
                        {
                            $product_image_id_now_row[] = $product_image_id;

                            //修正id
                            $product_row['image'][$k]['product_image_id'] = $product_image_id;
                            continue;
                        }
                    }
                }

                //查找当前商品下信息，删除废弃的， 取差集
                $del_product_image_id_row = array_diff(array_keys($product_image_rows), $product_image_id_now_row);

                if ($del_product_image_id_row)
                {
                    $Product_ImageModel->remove($del_product_image_id_row);
                }

                fb($product_row['image']);

                $flag = $Product_ImageModel->save($product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            }



            //处理item_id
            if ($product_item_id_row = $Product_ItemModel->findKey(array('product_id'=>$product_id)))
            {
                //查找当前商品下信息，删除废弃的， 取差集
                $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_id'));

                if ($del_item_id_row)
                {
                    $Product_ItemModel->remove($del_item_id_row);
                }
            }

            //添加修改当前的
            if ($product_row['items'])
            {
                $flag = $Product_ItemModel->save($product_row['items'], true);
                check_rs($flag, $rs_row);
            }
        }


        return is_ok($rs_row) ? $product_id : false;
    }





}
