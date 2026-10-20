<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品基础-SKU模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
class Product_AdminItemModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_admin_item';
    public $_tablePrimaryKey = 'item_admin_id';
    public $_useCache        = false;
    public $fieldType = array('item_name'=>'DOT', 'item_spec'=>'JSON');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_admin_item_cond'=>array(
            'item_admin_id' => null,
            'item_number' => null,
            'product_admin_id' => null,
            'product_name'=>null,
            'item_code'=>null
        )
    );

    public $_validateRules = array();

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

    public function synAdminProduct($item_admin_id,$store_id)
    {
        $rs_row = array();
        $admin_item = $this->getOne($item_admin_id);
        $admin_base = Product_AdminBaseModel::getInstance()->getOne($admin_item['product_admin_id']); //商品信息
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
        
        $product_row['base']['product_is_distribution']  = 1;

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
            $product_row['index']['product_is_distribution']    = 1;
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
                $items['item_id']           = $item_id;
                $items['product_id']        = $product_id;
                $items['product_type']      = StateCode::STORE_TYPE_GENERAL;
                $items['item_name']         = $admin_item['item_name'];
                $items['item_unit_points']  = 0;
                $items['item_unit_price']   = 0;
                $items['item_market_price'] = $admin_item['item_market_price'];
                $items['item_quantity']     = 0;
                $items['item_weight']       = $admin_item['item_weight'];
                $items['item_cubage']       = $admin_item['item_cubage'];
                $items['item_spec']         = $admin_item['item_spec'];
                $items['item_admin_id']     = $admin_item['item_admin_id'];
                $items['proimg']            = $admin_item['proimg'];
                $items['color_id']          = $admin_item['color_id'];
                $items['item_is_default']   = $admin_item['item_is_default'];
                

                //$product_row['items'] = $items;
            
            $flag = Product_ItemModel::getInstance()->save($items);
            if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('保存商品sku数据失败!'));
                }
            /* @var $Product_InfoModel Product_InfoModel */
                $product_row['info']['product_id'] = $product_id;

                $product_row['info']['product_spec'] = $admin_base['product_spec'];

                $product_row['info']['product_uniqid'] = $admin_base['product_uniqid'];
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


        return is_ok($rs_row) ? $item_id : false;
    }
}
