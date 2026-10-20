<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面模块-用户获取最终的广告模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @version    1.0
 * @todo
 */
class Page_ModuleModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'page_module';
	public $_tablePrimaryKey = 'pm_id';
	public $_useCache        = false;

    public $fieldType = array('pm_json'=>'JSON');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'page_module_cond'=>array(
		    'page_id'=>null,
		    'pm_enable'=>null,
			'module_id'=>null
		)
	);

	public $_validateRules = array('integer'=>array('pm_id', 'user_id', 'pm_order', 'pm_enable', 'subsite_id'), 'date'=>array('pm_utime'));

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

		//module_id == goods
        foreach ($data['items'] as $k=>$item)
        {
            if ('goods' == $item['module_id'])
            {
                //获取所有商品信息
    
                /* @var $Product_BaseModel Product_BaseModel */
                $Product_BaseModel = Product_BaseModel::getInstance();
                $where = array();
                $where["product_id"] = $item['pm_json'] ;
                $sort_item = array();
                $page_item = 1;
                $rows_item = 500 ;
                $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);


                 $prolist = array();
                foreach($item['pm_json'] as $pok=>$pov){
                    foreach($product_list["items"]  as $itemk=>$itemv){
                          $product_id = $itemv["product_id"];
                          if($product_id ==$pov ){
                             $prolist[] = $itemv ;
                             unset($product_list["items"][$itemk]);
                          }
                    }
                }

                $data['items'][$k]['pm_json'] = $prolist;
                
                
            }
            if ('goodsNew' == $item['module_id'])
            {
                //获取所有商品信息

                /* @var $Product_BaseModel Product_BaseModel */
                $Product_BaseModel = Product_BaseModel::getInstance();
                $where = array();
                $where["product_id"] = $item['pm_json'] ;
                $sort_item = array();
                $page_item = 1;
                $rows_item = 500 ;
                $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);


                $prolist = array();
                foreach($item['pm_json'] as $pok=>$pov){
                    foreach($product_list["items"]  as $itemk=>$itemv){
                        $product_id = $itemv["product_id"];
                        if($product_id ==$pov ){
                            $prolist[] = $itemv ;
                            unset($product_list["items"][$itemk]);
                        }
                    }
                }

                $data['items'][$k]['pm_json'] = $prolist;
            }
            if ('banner_box' == $item['module_id'])
            {
                $good_id_row = $item['pm_json']['goods'];
                if($good_id_row){
                    //获取所有商品信息
                    /* @var $Product_BaseModel Product_BaseModel */
                    $Product_BaseModel = Product_BaseModel::getInstance();
                    $where = array();
                    $where["product_id"] = $good_id_row ;
                    $sort_item = array();
                    $page_item = 1;
                    $rows_item = 500 ;
                    $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);


                    $prolist = array();
                    foreach($item['pm_json']['goods'] as $pok=>$pov){
                        foreach($product_list["items"]  as $itemk=>$itemv){
                            $product_id = $itemv["product_id"];
                            if($product_id ==$pov ){
                                $prolist[] = $itemv ;
                                unset($product_list["items"][$itemk]);
                            }
                        }
                    }

                    $data['items'][$k]['pm_json']['goods'] = $prolist;
                }

            }

        }
		
		return $data;
	}
    
    /**
     * 根据主键更新表内容
     * @param mix   $table_primary_key_value  主键
     * @param array $field_row   key=>value数组
     * @param bool $flag 是否增量更新
     * @param array $field_old_row key=>value数组
     * @return bool $update_flag 是否成功
     * @access public
     */
    public function editModule($pm_id, $field_row, $flag=null, $field_old_row=null)
    {
        $flag = $this->edit($pm_id, $field_row, $flag, $field_old_row);
        
        if ($flag)
        {
            self::removeIndexCache();

            $version_row = Base_ConfigModel::incDataVersionIni();
        }
        
        return $flag;
    }
    
    public static function removeIndexCache()
    {
        //cache
        $Zero_Cache = Zero_Cache::create('html');
        $cache_id = Zero_Cache::getCacheId(Zero_Registry::get('cache_site_index'));
        $Zero_Cache->remove($cache_id);
        
        //shop/static/src/shop.manifest
    }
    
    public function findPageData($column_row=array(), $sort_row=array(), $page=1, $page_num=500, $group=null, $cache_flag=false)
    {
        $cache_id = sprintf('pagedata-%d', $column_row['page_id']);
        $group = $this->_multiCondKey;
        
        if ( false && $rs = $this->getCache($cache_id, $group))
        {
        
        }
        else
        {
            $data = $this->find($column_row, array('pm_order'=>'ASC'));
            
            $rs = $this->fixPageModuleData($data);
       
            $this->setCache($rs, $cache_id, $group);
        }
        
        return $rs;
    }
    
    public function fixPageModuleData($data = array())
    {
        $rs['items'] = array();
        $rs['items'][0] = array();
        
        if (!empty($data) )
        {
            foreach($data as $pm_id => $module_row)
            {
                if ($module_row['module_id'] == 'adv_list')
                {
                    $adv_list = $module_row;
                    
                    //头部滚动条
                    $slide_rows = $adv_list['pm_json'];
                    $slide_items = array();
                    
                    foreach ($slide_rows as $s_k => $s_v)
                    {
                        $item          = array();
                        $item['image'] = $s_v['image'];
                        $item['type']  = $s_v['image_type'];
                        $item['data']  = $s_v['image_data'];
//				$item['link']  = $s_v['image_data'];
                        $slide_items[]   = $item;
                    }
                    
                    if (!empty($slide_items)) {
                        $rs['items'][0]['adv_list']['item'] = $slide_items;
                    }
                    
                    
                }
                elseif ($module_row['module_id'] == 'swipe_list')
                {
                    $swipe_list = $module_row;

                    //头部滚动条
                    $slide_rows = $swipe_list['pm_json'];
                    $slide_items = array();

                    foreach ($slide_rows as $s_k => $s_v)
                    {
                        $item          = array();
                        $item['image'] = $s_v['image'];
                        $item['type']  = $s_v['image_type'];
                        $item['data']  = $s_v['image_data'];
    //				$item['link']  = $s_v['image_data'];
                        $slide_items[]   = $item;
                    }

                    if (!empty($slide_items)) {
                        $rs['items'][$pm_id]['swipe_list']['item'] = $slide_items;
                    }
                }
                elseif ($module_row['module_id'] == 'home1')
                {
                    $hom1 = array();
                    $pm_json = $module_row['pm_json'];
                    
                    $hom1['title'] = $module_row['pm_name'];
                    $hom1['image'] = $pm_json['image'];
                    $hom1['type']  = $pm_json['image_type'];
                    $hom1['data']  = $pm_json['image_data'];
                    
                    $rs['items'][$pm_id]['home1'] = $hom1;
                }
                
                elseif ($module_row['module_id'] == 'home2' || $module_row['module_id'] == 'home4')
                {
                    $home2_4 = array();
                    $pm_json = $module_row['pm_json'];
                    
                    $home2_4['title'] = $module_row['pm_name'];
                    
                    $home2_4['rectangle1_image'] = $pm_json['rectangle1']['image'];
                    $home2_4['rectangle1_type']  = $pm_json['rectangle1']['image_type'];
                    $home2_4['rectangle1_data']  = $pm_json['rectangle1']['image_data'];
                    
                    $home2_4['rectangle2_image'] = $pm_json['rectangle2']['image'];
                    $home2_4['rectangle2_type']  = $pm_json['rectangle2']['image_type'];
                    $home2_4['rectangle2_data']  = $pm_json['rectangle2']['image_data'];
                    
                    $home2_4['square_image'] = $pm_json['square']['image'];
                    $home2_4['square_type']  = $pm_json['square']['image_type'];
                    $home2_4['square_data']  = $pm_json['square']['image_data'];
                    
                    $rs['items'][$pm_id][$module_row['module_id']] = $home2_4;
                }
                
                elseif ($module_row['module_id'] == 'home3')
                {
                    $home3 = array();
                    $item = array();
                    $pm_json = $module_row['pm_json'];
                    
                    foreach ($pm_json as $key => $layout_data)
                    {
                        $item[$key]['image'] = $layout_data['image'];
                        $item[$key]['type']  = $layout_data['image_type'];
                        $item[$key]['data']  = $layout_data['image_data'];
                    }
                    
                    $home3['item'] = $item;
                    $home3['title'] = $module_row['pm_name'];
                    
                    $rs['items'][$pm_id]['home3'] = $home3;
                }
                elseif ($module_row['module_id'] == 'item3')
                {
                    $home3 = array();
                    $item = array();
                    $pm_json = $module_row['pm_json'];

                    foreach ($pm_json as $key => $layout_data)
                    {
                        $item[$key]['image'] = $layout_data['image'];
                        $item[$key]['type']  = $layout_data['image_type'];
                        $item[$key]['data']  = $layout_data['image_data'];
                    }

                    $home3['item'] = $item;
                    $home3['title'] = $module_row['pm_name'];

                    $rs['items'][$pm_id]['item3'] = $home3;
                }
                elseif ($module_row['module_id'] == 'goods')
                {
                    $goods = array();
                    
                    /* @var $Product_BaseModel Product_BaseModel */
                    $Product_BaseModel = Product_BaseModel::getInstance();


                    $where = array();
                    $where["product_id"] = $module_row['pm_json'] ;
                    $where["store_is_open"] = 1 ;
                    $sort_item = array();
                    $page_item = 1;
                    $rows_item = 500 ;
            
                    $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);

                    $prolist = array();
                    foreach($module_row['pm_json'] as $pok=>$pov){
                       foreach($product_list["items"]  as $itemk=>$itemv){
                          $product_id = $itemv["product_id"];
                          if($product_id ==$pov ){
                             $prolist[] = $itemv ;
                             unset($product_list["items"][$itemk]);
                          }
                       }
                    }
                    
                    
                    $goods['item'] = $prolist;
                    $goods['title'] = $module_row['pm_name'];
                    $rs['items'][$pm_id]['goods'] = $goods;
                }
                elseif ($module_row['module_id'] == 'goodsNew')
                {
                    $goods = array();

                    /* @var $Product_BaseModel Product_BaseModel */
                    $Product_BaseModel = Product_BaseModel::getInstance();


                    $where = array();
                    $where["product_id"] = $module_row['pm_json'] ;
                    $where["store_is_open"] = 1 ;
                    $sort_item = array();
                    $page_item = 1;
                    $rows_item = 500 ;

                    $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);

                    $prolist = array();
                    foreach($module_row['pm_json'] as $pok=>$pov){
                        foreach($product_list["items"]  as $itemk=>$itemv){
                            $product_id = $itemv["product_id"];
                            if($product_id ==$pov ){
                                $prolist[] = $itemv ;
                                unset($product_list["items"][$itemk]);
                            }
                        }
                    }

                    $goods['item'] = $prolist;
                    $goods['title'] = $module_row['pm_name'];
                    $rs['items'][$pm_id]['goodsNew'] = $goods;
                }
                elseif ($module_row['module_id'] == 'banner_box')
                {
                    $goods = array();
                    /* @var $Product_BaseModel Product_BaseModel */
                    $Product_BaseModel = Product_BaseModel::getInstance();
                    $where = array();
                    $where["product_id"] = $module_row['pm_json']['goods'] ;
                    $where["store_is_open"] = 1 ;
                    $sort_item = array();
                    $page_item = 1;
                    $rows_item = 500 ;

                    $product_list = $Product_BaseModel->listProduct($where,$sort_item,$page_item,$rows_item);

                    $prolist = array();
                    foreach($module_row['pm_json']['goods'] as $pok=>$pov){
                        foreach($product_list["items"]  as $itemk=>$itemv){
                            $product_id = $itemv["product_id"];
                            if($product_id ==$pov ){
                                $prolist[] = $itemv ;
                                unset($product_list["items"][$itemk]);
                            }
                        }
                    }

                    // 2. 服务端分组逻辑：每2个商品一组，组成一列
                    $columns = [];
                    $groupSize = 2; // 每组（每列）2个商品
                    $total = count($prolist);

                    for ($i = 0; $i < $total; $i += $groupSize) {
                        // 从当前索引截取2个商品，不足2个则取剩余全部
                        $column = array_slice($prolist, $i, $groupSize);
                        $columns[] = $column;
                    }

                    $rs['items'][$pm_id]['banner_box']['goods'] = $columns;

                    $hom1          = array();
                    $pm_json       = $module_row['pm_json']['image'];
                    $hom1['image'] = $pm_json['image'];
                    $hom1['type']  = $pm_json['image_type'];
                    $hom1['data']  = $pm_json['image_data'];

                    $rs['items'][$pm_id]['banner_box']['image'] = $hom1;

                }
                elseif ($module_row['module_id'] == 'entrance')
                {
                    $entrance = array();
                    $item = array();
                    $pm_json = $module_row['pm_json'];
    
                    foreach ($pm_json as $key => $layout_data)
                    {
                        $item[$key]['image'] = $layout_data['image'];
                        $item[$key]['type']  = $layout_data['image_type'];
                        $item[$key]['data']  = $layout_data['image_data'];
                        $item[$key]['name']  = $layout_data['image_name'];
                    }
    
                    $entrance['item'] = $item;
                    $entrance['title'] = $module_row['pm_name'];
    
                    $rs['items'][$pm_id]['entrance'] = $entrance;
                }
                elseif ($module_row['module_id'] == 'gongge')
                {
                    $home3 = array();
                    $item = array();
                    $pm_json = $module_row['pm_json'];

                    foreach ($pm_json as $key => $layout_data)
                    {
                        $item[$key]['image'] = $layout_data['image'];
                        $item[$key]['type']  = $layout_data['image_type'];
                        $item[$key]['data']  = $layout_data['image_data'];
                    }

                    $home3['item'] = $item;
                    $home3['title'] = $module_row['pm_name'];

                    $rs['items'][$pm_id]['gongge'] = $home3;
                }
            }
        }

        $rs['items'] = array_values($rs['items']);
        return $rs;
    }
    
    
    
    public function fixPcPageModuleData($data = array())
    {
        $rs['items'] = array();
        $rs['items'][0] = array();
        
        if (!empty($data) )
        {
            foreach($data as $pm_id => $module_row)
            {
                if ($module_row['module_id'] == '1001' || $module_row['module_id'] == '1004' || $module_row['module_id'] == '1005' || $module_row['module_id'] == '1006' || $module_row['module_id'] == '1106')
                {
                    //读取商品
                    $item_ids = array();
                    $pm_json = $module_row['pm_json'];
                    
                    foreach ($pm_json['tabs'] as $index=>$tab)
                    {
                        $item_ids = array_merge((array)$item_ids, (array)array_column($tab['items'], 'item_id'));
                    }
                   
                    $item_ids = array_unique($item_ids);
                    
                    //活动信息
                    
                    if( !empty($item_ids) ){
                       
                        $activity_item_rows = Store_ActivityItemModel::getInstance()->getNormalItem($item_ids);
                        $item_rows = Product_ItemModel::getInstance()->getItem($item_ids, false);
                    }
                    
                    
                    foreach ($pm_json['tabs'] as $index=>$tab)
                    {
                        foreach ($tab['items'] as $k=>$item)
                        {
                            $pm_json['tabs'][$index]['items'][$k]['item_unit_price'] = @$item_rows[$item['item_id']]['item_unit_price'];
                            $pm_json['tabs'][$index]['items'][$k]['item_market_price'] = @$item_rows[$item['item_id']]['item_market_price'];
                            
                            //参与活动
                            $pm_json['tabs'][$index]['items'][$k]['activity_type_id'] = 0;
                            $pm_json['tabs'][$index]['items'][$k]['activity_type_name'] = 0;
                            
                            if (isset($item['item_id']) && isset($activity_item_rows[$item['item_id']]['activity_type_id']))
                            {
                                $pm_json['tabs'][$index]['items'][$k]['activity_type_id'] = $activity_item_rows[$item['item_id']]['activity_type_id'];
                                $pm_json['tabs'][$index]['items'][$k]['activity_type_name'] = StateCode::getText($activity_item_rows[$item['item_id']]['activity_type_id']);
                            }
                        }
                    }
             
                    $data[$pm_id]['pm_json'] = $pm_json;
                }
                elseif( $module_row['module_id'] == '1106' || $module_row['module_id'] == '1107' ){
                    //读取商品
                    $item_ids = array();
                    $pm_json  = $module_row['pm_json'];
                    
                    $item_ids = array_column($pm_json['items'], 'item_id');
                    
                    if( $module_row['module_id'] == '1106' ) {
                        $activity_type_id_row                    = array(StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT);
                    } else {
                        $activity_type_id_row                    = array(StateCode::ACTIVITY_TYPE_GROUPBOOKING);
                    }

                    $activity_item_column['activity_item_state'] = StateCode::ACTIVITY_STATE_NORMAL;
                    $activity_item_column['activity_type_id']    = $activity_type_id_row;
                    $activity_item_column['item_id']             = $item_ids;
                    $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
                    $rows   = Store_ActivityItemModel::getInstance()->find($activity_item_column);
                    
                    if( $count =  count($rows) < 4 ){
                        $item_ids = array_column( $rows,'item_id');
                        $activity_item_column['item_id:NOT IN'] = $item_ids;
                        $items    =  Store_ActivityItemModel::getInstance()->getLists($activity_item_column,[],1,4 - $count);   
                        if( $items['items'] ){
                            foreach ($items as $key => $item) {
                                $rows[$item['item_id']] = $item;
                            }
                        }
                    }
                    if( !$rows ) {
                        unset( $data[$pm_id] );
                    } else {
                        $data[$pm_id]['pm_json']['items'] = $rows;
                    }
                }
                elseif ($module_row['module_id'] == '1104')
                {
                    //读取推荐品牌
                    $brand_rows = Base_ProductBrandModel::getInstance()->find(array('brand_recommend'=>1, 'brand_enable' => 1), array(), 1, 30);
                    $data[$pm_id]['pm_json']['brand_rows'] = array_values($brand_rows);
                }
            }
        }
        
        return $data;
    }
}

