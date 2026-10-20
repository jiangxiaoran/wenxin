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
class Product_AdminBaseModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_admin_base';
    public $_tablePrimaryKey = 'product_admin_id';
    public $_useCache        = false;

    public $fieldType = array('product_image_other'=>'DOT','product_assist'=>'JSON', 'product_spec'=>'JSON', 'product_uniqid'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_admin_base_cond'=>array(
            'product_admin_id' => null,
            'product_is_behalf_delivery' => null,
            'product_is_distribution' => null,
            'category_id'=>null,
            'brand_id'=>null,
            'product_name'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('product_admin_id'), 'numeric'=>array('product_market_price'), 'date'=>array('product_add_time'),'array'=>array('product_image_other'));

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

    public function getProductOne($product_admin_id=null)
    {
        return current($this->getProduct($product_admin_id));
    }

    /**
     * 根据主键值，从数据库读取数据, 必须获取主键后再读取数据
     *
     * @param  int   $table_primary_key_value  主键值
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getProduct($product_admin_id=null)
    {
        $product_base_rows = array();

        if ($product_admin_id)
        {
            $product_base_rows = $this->get($product_admin_id);
           
        }

        return $product_base_rows;
    }

    public function getProductInfo($product_admin_id_row=null)
    {
        $product_all_rows = array();

        if ($product_admin_id_row)
        {
            //修改值 $column_row
            $product_all_rows = $this->get($product_admin_id_row);
            $Product_AdminItemModel = Product_AdminItemModel::getInstance();
            $product_item_rows = $Product_AdminItemModel->find(array('product_admin_id'=>$product_admin_id_row));

            foreach ($product_item_rows as $product_item_id=>$product_item_row)
            {
                $product_all_rows[$product_item_row['product_admin_id']]['items'][] = $product_item_row;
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
    public function getProductAllData( $product_admin_id ){
        $data = array();
        if( $product_admin_id <= 0)
        {
            return null;
        }

        //product_base
        $product_base = $this->getOne( $product_admin_id );
        if( !$product_base || $product_base['product_state_id'] != StateCode::PRODUCT_STATE_NORMAL ){
            return null;
        }
        $data['base']  = $product_base;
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
            
            /* @var $Product_AdminItemModel Product_AdminItemModel */
            $Product_AdminItemModel = Product_AdminItemModel::getInstance();
            $product_item_rows = $Product_AdminItemModel->get($product_item_id);


            if ($product_item_rows)
            {
                $product_admin_id_row = array_column_unique($product_item_rows, 'product_admin_id');
                $product_rows = $this->get($product_admin_id_row);

                foreach ($product_item_rows as $product_item_id=>$product_item_row)
                {
                    $product_item_row['item_image_row'] = array($product_rows[$product_item_row['product_admin_id']]['product_image']);

                    $product_item_row['item_image_row'] = array_merge($product_item_row['item_image_row'],(array)$product_rows[$product_item_row['product_admin_id']]['product_image_other']);


    


                    $item_row = (array)$product_item_row + (array)@$product_rows[$product_item_row['product_admin_id']];


                    if (i('frontend_id', 5) == 5)
                    {
                        $item_row = $item_row;
                    }

                    $item_row['item_spec_name']         = implode(' ', (array)$item_row['item_name']);
                    $item_row['product_item_name']      = $item_row['product_name'] . ' ' .  $item_row['item_spec_name'];
                
                    //是否虚拟
                    $item_row['kind_id']                = 1001;
                    $item_row['is_virtual']                = 0;
               

                    //修正product_spec 选中状态
                    $item_row['product_detail']                = @$product_rows[$product_item_row['product_admin_id']]['product_detail'];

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

                    $item_row['if_cart']                     = 1;  //是否可以放入购物车

                    $item_row['category_id']      = $product_index_rows[$product_item_row['product_admin_id']]['category_id'];
                   
                    $item_rows[$product_item_id] = $item_row;
                }
            }
        }

        return $item_rows;
    }

    public function getProductItemIdByProductId($product_admin_id=null)
    {
        $product_row['product_admin_id'] = $product_admin_id;

        $Product_AdminItemModel = Product_AdminItemModel::getInstance();
        $product_item_id_row = $Product_AdminItemModel->findKey($product_row);

        return $product_item_id_row;
    }

    public function getProductByItemId($product_item_id=null)
    {
        $product_item_rows = Product_AdminItemModel::getInstance()->get($product_item_id);
        $product_admin_ids = array_column_unique($product_item_rows, 'product_admin_id');

        $product_rows = array();
        $product_index_rows = array();
        if ($product_admin_ids)
        {
            $product_rows = $this->get($product_admin_ids);
        }


        foreach ($product_item_rows as $product_item_id=>$product_item_row)
        {
            $product_item_rows[$product_item_id] = $product_item_row + $product_rows[$product_item_row['product_admin_id']];
            $product_item_rows[$product_item_id]['item_name'] = implode(' ', $product_item_row['item_name']);
        }

        return $product_item_rows;
    }

    public function adminsaveProduct($product_row)
    {

        //是否需要审核
        $rs_row = array();
        $is_edit = 0;
        $Number_SeqModel = new Number_SeqModel();

        if (isset($product_row['product_admin_id']) && $product_row['product_admin_id'])
        {

            //修改
            //$verify_type = false;
            $is_edit = 1;
            $product_admin_id = $product_row['product_admin_id'];

            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_row['base']['product_admin_id'] = $product_admin_id;
            }

        }
        else
        {

            //$verify_type = true;

            //generate $product_admin_id
            if (isset($product_row['base']) && $product_row['base'])
            {
                $product_admin_id = $Number_SeqModel->createNextSeq('product_admin_id', 4,false);

                if ($product_admin_id)
                {
                    $product_row['base']['product_admin_id'] = $product_admin_id;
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

        }
        $product_row['base']['product_update_time']       = get_datetime()           ; // 添加时间
        //Base
        if (isset($product_row['base']) && $product_row['base'])
        {
            //默认下架状态
            $product_admin_id = $this->save($product_row['base'], true);

            $flag = $product_admin_id;
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
            }
            
        }
        /* @var $Product_AdminItemModel Product_AdminItemModel */
        $Product_AdminItemModel = Product_AdminItemModel::getInstance();
        $product_spec = array();
        $product_uniqid = array();
        /* @var $Product_ItemSeqModel Product_ItemSeqModel */
        $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

        $edit_flag = [];
        $add_flag = [];
        $remove_flag = [];

        foreach ($product_row['items'] as $key => $item_row) {

            $spec_data = [];
            foreach ($item_row['item_spec'] as $spec)
            {
                $spec_data[$spec['id']] = $spec['item']['name'];
                $product_spec[$spec['id']]['id'] = $spec['id'];
                $product_spec[$spec['id']]['name'] = $spec['name'];
                $product_spec[$spec['id']]['type'] = $spec['type'];
                $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
            }

            $product_row['items'][$key]['product_admin_id']   = $product_admin_id;
            $product_row['items'][$key]['item_spec'] = array_values($item_row['item_spec']);
            $product_row['items'][$key]['item_name'] = implode(',', array_column(array_column($item_row['item_spec'], 'item'), 'name'));
            $product_row['items'][$key]['product_name'] = $product_row['base']['product_name'];

            if (isset($product_row['items'][$key]['item_admin_id']) && $product_row['items'][$key]['item_admin_id'])
            {
                //处理数据,根据item_id来修改，如果item_id传入不正确，会造成漏洞。需要检测检测item_id 数据权限是否属于product_admin_id且是合法的itemid
                //不根据用户传入处理数据，省事些。
               $edit_flag[] = $product_row['items'][$key]['item_admin_id'];
            }
            else
            {
                //ITEM_ID/SKU唯一编号表。
                //product_admin_id + sort(spec_item_id)   = 构造唯一ITEM ID
                $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                sort($spec_item_id_row);
                $sku_uniqid = implode('-', $spec_item_id_row);


                $item_id = $Number_SeqModel->createNextSeq('item_admin_id', 4,false);

                if (!$item_id){
                    throw new Zero_Exception_Db(__('生成商品ItemId异常!'));
                }

                $product_row['items'][$key]['item_admin_id']   = $item_id;


                //生成商家SKU
                if (!$product_row['items'][$key]['item_number'])
                {
                    $product_row['items'][$key]['item_number'] = '';
                }
                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_weight']);// todo pricessadsadasda

                $add_flag[] = $item_id;
            }

        }
          //修改数据格式
        foreach ($product_spec as $i=>$item)
        {
            $product_spec[$i]['item'] = array_values($item['item']);
        }

        $pro = array_values($product_spec);
        $flag = $this->edit($product_admin_id,array('product_spec'=>$pro,'product_uniqid'=>$product_uniqid));
        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
        }

        if ($product_item_id_row = $Product_AdminItemModel->findKey(array('product_admin_id'=>$product_admin_id)))
        {
            //查找当前商品下信息，删除废弃的， 取差集
            $del_item_id_row = array_diff($product_item_id_row, array_column($product_row['items'], 'item_admin_id'));
            $remove_flag = $del_item_id_row;
            if ($del_item_id_row)
            {
                $Product_AdminItemModel->remove($del_item_id_row);
            }
        }
         //var_dump(  $product_row['items'] );die();
         //添加修改当前的
        if ($product_row['items'])
        {
            $flag = $Product_AdminItemModel->save($product_row['items'], true);
            check_rs($flag, $rs_row);
        }
        return is_ok($rs_row)  ? $product_admin_id : false;

    }
    /**
     * 删除商品,平台权限
     *
     * @param  mix  $table_primary_key_value
     * @return bool $del_flag 是否成功
     * @access public
     */
    public function removeProduct($product_admin_id)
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
        $flag = $Product_DetailModel->remove($product_admin_id);

        if (false !== check_rs($flag, $rs_row))
        {
            //shop_product_meta
            /* @var $Product_MetaModel Zero_Meta_Model */
            // $Product_MetaModel = Zero_Meta_Factory::create('Product_MetaModel');
            // $meta_id_row = $Product_MetaModel->findKey(array('data_id'=>$product_admin_id));
            //
            // if ($meta_id_row)
            // {
            //     $flag = $Product_MetaModel->remove($meta_id_row);
            // }

            if (false !== check_rs($flag, $rs_row))
            {
                $flag = $Product_ValidPeriodModel->remove($product_admin_id);

                if (false !== check_rs($flag, $rs_row))
                {
                    $flag = $Product_PreSaleModel->remove($product_admin_id);

                    if (false !== check_rs($flag, $rs_row))
                    {
                        $flag = $Product_DataModel->remove($product_admin_id);

                        if (false !== check_rs($flag, $rs_row))
                        {
                            $flag = $Product_InfoModel->remove($product_admin_id);

                            if (false !== check_rs($flag, $rs_row))
                            {
                                $flag = $Product_IndexModel->remove($product_admin_id);

                                if (false !== check_rs($flag, $rs_row))
                                {
                                    //meta id

                                    //

                                    $flag = $Product_AnalyticsModel->remove($product_admin_id);
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                    }

                                    //删除product image
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                        /* @var $Product_ImageModel Product_ImageModel */
                                        $Product_ImageModel = Product_ImageModel::getInstance();

                                        if ($product_image_id_row = $Product_ImageModel->findKey(array('product_admin_id'=>$product_admin_id)))
                                        {
                                            $flag = $Product_ImageModel->remove($product_image_id_row);

                                            check_rs($flag, $rs_row);
                                        }
                                    }

                                    //删除item
                                    if (false !== check_rs($flag, $rs_row))
                                    {
                                        /* @var $Product_AdminItemModel Product_AdminItemModel */
                                        $Product_AdminItemModel = Product_AdminItemModel::getInstance();

                                        if ($product_item_id_row = $Product_AdminItemModel->findKey(array('product_admin_id'=>$product_admin_id)))
                                        {
                                            $flag = $Product_AdminItemModel->remove($product_item_id_row);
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
                                        $flag = $Store_ActivityItemModel->removeCond(array('product_admin_id'=>$product_admin_id));
                                        check_rs($flag, $rs_row);
                                    }

                                    $flag = $this->remove($product_admin_id);
                                    check_rs($flag, $rs_row);
                                }
                            }
                        }
                    }
                }
            }
        }


        //鍚屾鍒犻櫎鍒嗛攢鍟嗗晢鍝
        $distributor_product = $this->find(['product_is_behalf_delivery'=>StateCode::PRODUCT_BEHALF_DELIVERY_TRUE,'product_parent_id'=>$product_admin_id]);

        if( $distributor_product ){
            foreach ($distributor_product as $key => $product_row) {

                $flag = $this->removeProduct($product_row['product_admin_id']);
                check_rs($flag, $rs_row);
            }
        }

        return is_ok($rs_row);
    }

    public static function qrcode($product_admin_id)
    {
        //return sprintf('%s/api/qrcode.php?data=%s', urlencode(url('Product', 'item', null, 'product_admin_id' . $product_admin_id)));
        return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(sprintf('%s/wap/tmpl/product_detail.html?product_admin_id=%s', Zero_Registry::get('base_url'), $product_admin_id)));
    }


    /**
     * 加上产品ITEM信息
     * @return array
     */
    public function fixProductItemData($rows = array())
    {
        if ($rows) {
            $item_ids = array_column_unique($rows, 'item_admin_id');
            $item_rows = Product_AdminItemModel::getInstance()->get($item_ids);
            $product_admin_ids = array_column_unique($item_rows, 'product_admin_id');
            $product_rows = $this->get($product_admin_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key]['product_item_name'] =  $item_rows[$row['item_admin_id']] ? $product_rows[$item_rows[$row['item_admin_id']]['product_admin_id']]['product_name'] . " " . implode(" ", $item_rows[$row['item_admin_id']]['item_name']) : __('(无)');
                $rows[$key]['item_unit_price'] =  $item_rows[$row['item_admin_id']] ? $item_rows[$row['item_admin_id']]['item_unit_price'] : __('(无)');// todo pricessadsadasda
                $rows[$key]['product_image'] =  $item_rows[$row['item_admin_id']] ? $product_rows[$item_rows[$row['item_admin_id']]['product_admin_id']]['product_image'] : __('(无)');
            }

        }

        return $rows;
    }

    /**
     * 同步商品至店铺
     */

     public function synAdminProduct($product_admin_id,$store_id)
     {
        $rs_row = array();

        $admin_base = $this->getOne($product_admin_id); //商品信息
        $store_base = Store_BaseModel::getInstance()->getOne($store_id);
        if(!$store_id || !$store_base['store_is_open']){
            throw new Zero_Exception_Db(__('店铺异常!'));  
        }
      
        $Number_SeqModel = new Number_SeqModel();
        $product_id = $Number_SeqModel->createNextSeq('product_id', 4,false);
        if (!$product_id)
        {
            throw new Zero_Exception_Db(__('生成商品Id异常!'));
        }
        
        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $product_verify_id = $verify_type ? StateCode::PRODUCT_VERIFY_WAITING : StateCode::PRODUCT_VERIFY_PASSED;
        if($product_verify_id==StateCode::PRODUCT_VERIFY_PASSED){
            $product_row['base']['product_sale_time']             = date('Y-m-d H:i:s');
        }
        $product_row['base']['store_id']             = $store_id;
        $product_row['base']['store_name']           = $store_base['store_name'];
        $product_row['base']['product_market_price'] = $admin_base['product_market_price'];
        $product_row['base']['product_unit_price']   = 0;
        $product_row['base']['product_add_time']     = date('Y-m-d H:i:s'); // 添加时间
        $product_row['base']['product_type']         = StateCode::STORE_TYPE_GENERAL;
        $product_row['base']['product_verify_id']    = $product_verify_id;
        $product_row['base']['product_is_behalf_delivery'] = StateCode::PRODUCT_BEHALF_DELIVERY_FALSE;
        $product_row['base']['product_admin_id']     = $admin_base['product_admin_id'];
        $product_row['base']['product_name']         = $admin_base['product_name'];
        $product_row['base']['product_tips']         = $admin_base['product_tips'];
        $product_row['base']['product_image']        = $admin_base['product_image'];
        $product_row['base']['product_image_other']  = $admin_base['product_image_other'];
        $product_row['base']['product_video']        = $admin_base['product_video'];
        $product_row['base']['product_video_cover']  = $admin_base['product_video_cover'];
        $product_row['base']['product_state_id']     = StateCode::PRODUCT_STATE_OFF_THE_SHELF; //默认下架
        $product_row['base']['product_update_time']     = $admin_base['product_update_time']; // 添加时间
        

        $product_row['base']['product_id']           = $product_id;

        $product_id  = Product_BaseModel::getInstance()->save($product_row['base'], true);
        $flag        = $product_id;

        if (false === check_rs($product_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
        }
        //同步至data表
            $product_row['data']['product_id']        = $product_id;
            $product_row['data']['product_edit_time'] = date('Y-m-d H:i:s',$product_row['base']['product_add_time']);
            $flag = Product_DataModel::getInstance()->save($product_row['data'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        

        /* @var $Product_IndexModel Product_IndexModel */
        //同步至index表

            $product_row['index']['product_id']                 = $product_id;
            $product_row['index']['store_id']                   = $store_id;
            $product_row['index']['store_is_open']              = $store_base['store_is_open'];
            $product_row['index']['store_is_selfsupport']       = $store_base['store_is_selfsupport'];
            $product_row['index']['product_is_behalf_delivery'] = $product_row['base']['product_is_behalf_delivery'];
            $product_row['index']['product_type']               = StateCode::PRODUCT_TYPE_GENERAL;
            $product_row['index']['product_verify_id']          = StateCode::PRODUCT_VERIFY_PASSED;
            $product_row['index']['product_add_time']           = $product_row['base']['product_add_time'];
            $product_row['index']['product_name'] = $admin_base['product_name'];
            $product_row['index']['product_unit_price'] = 0;
            $product_row['index']['category_id'] = $admin_base['category_id'];
            $product_row['index']['category_ids'] = $admin_base['category_id'];
            $product_row['index']['brand_id']    = $admin_base['brand_id'];
            $product_row['index']['kind_id']     = $admin_base['kind_id'];
            $product_row['index']['product_admin_id']    = $admin_base['product_admin_id'];
            $product_row['index']['product_state_id']     = StateCode::PRODUCT_STATE_OFF_THE_SHELF; //默认下架


            $flag = Product_IndexModel::getInstance()->save( $product_row['index'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        

        /* @var $Product_DetailModel Product_DetailModel */
        if( isset($admin_base['product_detail']) && $admin_base['product_detail'] ){

            $product_row['detail']['product_id'] = $product_id;
            $product_row['detail']['product_detail'] = $admin_base['product_detail'];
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

          
            $Product_AdminItemModel = Product_AdminItemModel::getInstance();

            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            $item_rows = $Product_AdminItemModel->find(array('product_admin_id'=>$product_admin_id));
            $item_rows = array_values($item_rows);
            $colorimg = $admin_base['colorimg'];
            $items = [];
            foreach ($item_rows as $key => $item_row) {

                foreach ($item_row['item_spec'] as $spec_key => $spec)
                {
                    $productSpecItemModel = Product_SpecItemModel::getInstance();
                    $specItem = $productSpecItemModel->getOne($spec['item']['id']);
                    $spec_item_data       = $productSpecItemModel->findOne(array('spec_id'=>$spec['id'],'spec_item_name'=>$spec['item']['name'],'store_id'=>$store_id));
                    if( $spec_item_data ){
                        $edit_spec_item_row['spec_item_order']= $specItem['spec_item_order'];
                        $edit_spec_item_row['specimg']        = $specItem['specimg']; // 规格图片信息
                        $productSpecItemModel->edit($spec_item_data['spec_item_id'],$edit_spec_item_row);
                        $spec['item']['id'] = $spec_item_data['spec_item_id'];
                        $spec_item_id = $spec_item_data['spec_item_id'];
                    } else {
                        $add_spec_item_row = array();
                        $add_spec_item_row['store_id']       = $store_id;
                        $add_spec_item_row['category_id']    = $specItem['category_id'];
                        $add_spec_item_row['spec_id']        = $specItem['spec_id'];
                        $add_spec_item_row['spec_item_name'] = $specItem['spec_item_name'];
                        $add_spec_item_row['spec_item_order']= $specItem['spec_item_order'];
                        $add_spec_item_row['specimg']        = $specItem['specimg']; // 规格图片信息
                        $spec_item_id = $productSpecItemModel->add($add_spec_item_row,true);
                    }
                    if($colorimg[$spec['id']] && $colorimg[$spec['id']][$spec['item']['id']]){
                        $colorimg[$spec['id']][$spec_item_id] = $colorimg[$spec['id']][$spec['item']['id']];
                        unset($colorimg[$spec['id']][$spec['item']['id']]);
                    }

                    $spec['item']['id'] = $spec_item_id;
                    $item_row['item_spec'][$spec_key] = $spec;


                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec_item_id;
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];

                }

                $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                sort($spec_item_id_row);
                
                $sku_uniqid = implode('-', $spec_item_id_row);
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
                $items[$key]['item_id']           = $item_id;
                $items[$key]['product_id']        = $product_id;
                $items[$key]['product_type']      = StateCode::STORE_TYPE_GENERAL;
                $items[$key]['item_name']         = $item_row['item_name'];
                $items[$key]['item_unit_points']  = 0;
                $items[$key]['item_unit_price']   = 0;
                $items[$key]['item_market_price'] = $item_row['item_market_price'];
                $items[$key]['item_quantity']     = 0;
                $items[$key]['item_weight']       = $item_row['item_weight'];
                $items[$key]['item_cubage']       = $item_row['item_cubage'];
                $items[$key]['item_spec']         = $item_row['item_spec'];
                $items[$key]['item_admin_id']     = $item_row['item_admin_id'];
                $items[$key]['proimg']            = $item_row['proimg'];
                $items[$key]['color_id']          = $item_row['color_id'];
                $items[$key]['item_is_default']   = $item_row['item_is_default'];
                $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);
                  
            }

            $product_row['items'] = $items;

            if($colorimg){
                $flag = Product_BaseModel::getInstance()->edit($product_id,['colorimg' => $colorimg]);
            }
            
            $flag = Product_ItemModel::getInstance()->save($product_row['items']);
            if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品sku数据失败!'));
                }
            /* @var $Product_InfoModel Product_InfoModel */
                $product_row['info']['product_id'] = $product_id;

                $product_row['info']['product_spec'] = $product_spec;

                $product_row['info']['product_uniqid'] = $product_uniqid;
                $Product_InfoModel   = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->save($product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            

                 //保存product image, 图片和规格属性一起保存
                $product_row['image']['product_id'] = $product_id;
                $product_row['image']['store_id']   = $store_id;
                $product_row['image']['item_image_default']   = $admin_base['product_image'];
                $product_row['image']['item_image_other']     = $admin_base['product_image_other'];
                $Product_ImageModel = Product_ImageModel::getInstance();

                $flag = $Product_ImageModel->save($product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            
        }


        return is_ok($rs_row) ? $product_id : false;
     }


    public function synAdminProductEdit($product_admin_id,$store_id)
    {
        $rs_row = array();

        $admin_base = $this->getOne($product_admin_id); //商品信息
        $store_base = Store_BaseModel::getInstance()->getOne($store_id);
        if(!$store_id || !$store_base['store_is_open']){
            throw new Zero_Exception_Db(__('店铺异常!'));  
        }

        // 查询店铺下同步商品库的商品
        $Product_BaseModel = new Product_BaseModel();
        $product_base = $Product_BaseModel->findOne(array('product_admin_id'=>$product_admin_id,'store_id'=>$store_id));
        $product_id = $product_base['product_id'];
      
        
        //是否需要审核
        $verify_type = Base_ConfigModel::getConfig('product_verify_flag', false);
        $product_verify_id = $verify_type ? StateCode::PRODUCT_VERIFY_WAITING : StateCode::PRODUCT_VERIFY_PASSED;
    
        $product_row['base']['store_id']             = $store_id;
        $product_row['base']['store_name']           = $store_base['store_name'];
        $product_row['base']['product_market_price'] = $admin_base['product_market_price'];
        $product_row['base']['product_unit_price']   = 0;
        $product_row['base']['product_add_time']     = date('Y-m-d H:i:s'); // 添加时间
        $product_row['base']['product_type']         = StateCode::STORE_TYPE_GENERAL;
        $product_row['base']['product_verify_id']    = $product_verify_id;
        $product_row['base']['product_is_behalf_delivery'] = StateCode::PRODUCT_BEHALF_DELIVERY_FALSE;
        $product_row['base']['product_admin_id']     = $admin_base['product_admin_id'];
        $product_row['base']['product_name']         = $admin_base['product_name'];
        $product_row['base']['product_tips']         = $admin_base['product_tips'];
        $product_row['base']['product_image']        = $admin_base['product_image'];
        $product_row['base']['product_image_other']  = $admin_base['product_image_other'];
        $product_row['base']['product_video']        = $admin_base['product_video'];
        $product_row['base']['product_video_cover']  = $admin_base['product_video_cover'];
        $product_row['base']['product_state_id']     = StateCode::PRODUCT_STATE_OFF_THE_SHELF; //默认下架
        $product_row['base']['product_update_time']     = $admin_base['product_update_time']; // 添加时间
      

        

        $flag  = Product_BaseModel::getInstance()->edit($product_id,$product_row['base']);
        

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存商品基础数据失败!'));
        }
        //同步至data表
           
            $product_row['data']['product_edit_time'] = date('Y-m-d H:i:s',$product_row['base']['product_add_time']);
            $flag = Product_DataModel::getInstance()->edit($product_id,$product_row['data'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品data数据失败!'));
            }
        

        /* @var $Product_IndexModel Product_IndexModel */
        //同步至index表

            $product_row['index']['store_id']                   = $store_id;
            $product_row['index']['store_is_open']              = $store_base['store_is_open'];
            $product_row['index']['store_is_selfsupport']       = $store_base['store_is_selfsupport'];
            $product_row['index']['product_is_behalf_delivery'] = $product_row['base']['product_is_behalf_delivery'];
            $product_row['index']['product_type']               = StateCode::PRODUCT_TYPE_GENERAL;
            $product_row['index']['product_verify_id']          = StateCode::PRODUCT_VERIFY_PASSED;
            $product_row['index']['product_add_time']           = $product_row['base']['product_add_time'];
            $product_row['index']['product_name'] = $admin_base['product_name'];
            $product_row['index']['product_unit_price'] = 0;
            $product_row['index']['category_id'] = $admin_base['category_id'];
            $product_row['index']['category_ids'] = $admin_base['category_id'];
            $product_row['index']['brand_id']    = $admin_base['brand_id'];
            $product_row['index']['kind_id']     = $admin_base['kind_id'];
            $product_row['index']['product_admin_id']    = $admin_base['product_admin_id'];
            $product_row['index']['product_state_id']     = StateCode::PRODUCT_STATE_OFF_THE_SHELF; //默认下架


            $flag = Product_IndexModel::getInstance()->edit( $product_id,$product_row['index'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品index数据失败!'));
            }
        

        /* @var $Product_DetailModel Product_DetailModel */
        if( isset($admin_base['product_detail']) && $admin_base['product_detail'] ){

           
            $product_row['detail']['product_detail'] = $admin_base['product_detail'];
            $flag = Product_DetailModel::getInstance()->edit( $product_id,$product_row['detail'] );
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存商品detail数据失败!'));
            }
        }

        $product_spec = array();
        $product_uniqid = array();

        if (false !== check_rs($flag, $rs_row)){
            //根据规格，计算当前的item_id.

          
            $Product_AdminItemModel = Product_AdminItemModel::getInstance();

            $Product_ItemSeqModel = Product_ItemSeqModel::getInstance();

            $item_rows = $Product_AdminItemModel->find(array('product_admin_id'=>$product_admin_id));
            $item_rows = array_values($item_rows);
            return $item_rows;
            foreach ($item_rows as $key => $item_row) {

                foreach ($item_row['item_spec'] as $spec)
                {
                    $product_spec[$spec['id']]['id'] = $spec['id'];
                    $product_spec[$spec['id']]['name'] = $spec['name'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['id'] = $spec['item']['id'];
                    $product_spec[$spec['id']]['item'][$spec['item']['id']]['name'] = $spec['item']['name'];
                }

                $spec_item_id_row = array_column(array_column($item_row['item_spec'], 'item'), 'id');
                sort($spec_item_id_row);
                
                $sku_uniqid = implode('-', $spec_item_id_row);
                $Product_ItemModel = new Product_ItemModel();
                //
                $where = [] ;
                $where["item_admin_id"] = $item_row['item_admin_id'] ;
                $where["product_id"] = $product_id  ;
                $itemrow = $Product_ItemModel->findOne(array('item_admin_id'=>$item_row['item_admin_id']));
                if(!$itemrow){
                    $Number_SeqModel = new Number_SeqModel();
                    $item_id = $Number_SeqModel->createNextSeq('item_id', 4,false);

                    $items[$key]['item_id']           = $item_id;
                    $items[$key]['product_id']        = $product_id;
                    $items[$key]['product_type']      = StateCode::STORE_TYPE_GENERAL;
                    $items[$key]['item_name']         = $item_row['item_name'];
                    $items[$key]['item_unit_points']  = 0;
                    $items[$key]['item_unit_price']   = 0;
                    $items[$key]['item_market_price'] = $item_row['item_market_price'];
                    $items[$key]['item_quantity']     = 0;
                    $items[$key]['item_weight']       = $item_row['item_weight'];
                    $items[$key]['item_cubage']       = $item_row['item_cubage'];
                    $items[$key]['item_spec']         = $item_row['item_spec'];
                    $items[$key]['item_admin_id']     = $item_row['item_admin_id'];
                    $items[$key]['proimg']            = $item_row['proimg'];
                    $items[$key]['color_id']          = $item_row['color_id'];
                    $items[$key]['item_is_default']   = $item_row['item_is_default'];
                    $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);
                    //$flag = Product_ItemModel::getInstance()->save($items[$key]);
                }else{

                    $item_id = $itemrow['item_id'];
                    $items[$key]['product_type']      = StateCode::STORE_TYPE_GENERAL;
                    $items[$key]['item_name']         = $item_row['item_name'];
                    $items[$key]['item_unit_points']  = 0;
                    $items[$key]['item_unit_price']   = 0;
                    $items[$key]['item_market_price'] = $item_row['item_market_price'];
                    $items[$key]['item_quantity']     = 0;
                    $items[$key]['item_weight']       = $item_row['item_weight'];
                    $items[$key]['item_cubage']       = $item_row['item_cubage'];
                    $items[$key]['item_spec']         = $item_row['item_spec'];
                    $items[$key]['proimg']            = $item_row['proimg'];
                    $items[$key]['color_id']          = $item_row['color_id'];
                    $items[$key]['item_is_default']   = $item_row['item_is_default'];
                    $product_uniqid[$sku_uniqid] = array($item_id, $item_row['item_unit_price']);
                    $flag = Product_ItemModel::getInstance()->edit($item_id, $items[$key]);
                    if (false === check_rs($flag, $rs_row))
                    {
                        throw new Zero_Exception_Db(__('保存商品sku数据失败!'));
                    }
                }
            }

                $product_row['items'] = $items;
            
            
            
            /* @var $Product_InfoModel Product_InfoModel */
               

                $product_row['info']['product_spec'] = $product_spec;

                $product_row['info']['product_uniqid'] = $product_uniqid;
                $Product_InfoModel   = Product_InfoModel::getInstance();
                $flag = $Product_InfoModel->edit($product_id,$product_row['info']);


                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品Info数据失败!'));
                }
            

                 //保存product image, 图片和规格属性一起保存
              
                $product_row['image']['store_id']   = $store_id;
                $product_row['image']['item_image_default']   = $admin_base['product_image'];
                $product_row['image']['item_image_other']     = $admin_base['product_image_other'];
                $Product_ImageModel = Product_ImageModel::getInstance();

                $flag = $Product_ImageModel->edit($product_id,$product_row['image']);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品image数据失败!'));
                }
            
        }


        return is_ok($rs_row) ? $product_id : false;
     }

}
