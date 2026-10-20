<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品-SKU   商品名称（产品名称+颜色规格名称） =shop_product_item模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
class Plantform_ProductItemModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'plantform_product_item';
    public $_tablePrimaryKey = 'item_id';
    public $_useCache        = false;

    public $fieldType = array('item_name'=>'DOT', 'item_spec'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'plantform_product_item_cond'=>array(
            'item_id'=>null,
            'product_id'=>null,
            'color_id'=>null,
            'item_enable'=>null,
            'item_is_default'=>null,
            'order_id'=>null,
            'store_id'=>null,
            'item_parent_id' => null,
            'item_plantform_price'=>null,
            'item_from_item_id'=>null,
        )
    );

    public $_validateRules = array('array'=>array('item_name', 'item_spec'), 'integer'=>array('color_id', 'item_is_default', 'item_quantity', 'item_warn_quantity', 'item_enable', 'item_is_change'), 'numeric'=>array('item_cost_price', 'item_unit_price', 'item_market_price'));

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
    public function listItem($column_row=array(), $sort=array(), $page=1, $rows=8)
    {
        $offset = max(0, $rows * ($page-1));
        $product_base = 'shop_plantform_product_base';
        $product_index = 'shop_plantform_product_index';
        
        $sql = "SELECT SQL_CALC_FOUND_ROWS i.item_id FROM {$product_base} b LEFT JOIN {$this->_tableName} i ON i.product_id = b.product_id  WHERE 1 ";
    
        foreach ($column_row as $key=>$item)
        {
            $sql = $sql . " AND {$key}='{$item}' ";
        }
        
        $sql = $sql . " LIMIT $offset, $rows";

        $item_rows = $this->sql->getAll($sql);

        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];
    
        $data = array();
        $data['page'] = $page;
        $data['sql'] = $sql;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
    
        $item_ids = array();
    
        foreach ($item_rows as $shop_row)
        {
            $item_ids[] = $shop_row['item_id'];
        }
        
        $data['items'] = array_values($this->getItem($item_ids));
        
        
        return $data;
    }
    
    public function listItems($column_row=array(), $sort=array(), $page=1, $rows=8)
    {
        $offset = max(0, $rows * ($page-1));
        $product_base = TABLE_PREFIX . 'product_base';
        $product_index = TABLE_PREFIX . 'product_index';
        $product_id = implode(",", $column_row);
        $product_id_row = '('.$product_id.')';
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM {$this->_tableName}  WHERE 1 AND product_id IN {$product_id_row}" . " LIMIT $offset, $rows";
        $item_rows = $this->sql->getAll($sql);
        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];
        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
    
        $item_ids = array();
    
        foreach ($item_rows as $shop_row)
        {
            $item_ids[] = $shop_row['item_id'];
        }
        
        $data['items'] = array_values($this->getItem($item_ids));
        
        
        return $data;
    }


    public function getItem($item_id_row, $flag = true)
    {
        $item_rows = array();
        if ($item_id_row)
        {
            $item_rows = $this->get($item_id_row);
            if ($item_rows  )
            {
                $product_id_row = array_column_unique($item_rows, 'product_id');
                // 修改购物车商品上架下架  传到结算页面的bug问题
                $product_rows   = Plantform_ProductBaseModel::getInstance()->get($product_id_row);
                $product_info_rows  = Plantform_ProductInfoModel::getInstance()->get($product_id_row);
                $product_index_rows = Plantform_ProductInfoModel::getInstance()->get($product_id_row);
                if($flag)
                {
                    $item_rows = array_values($item_rows);
                }
                foreach($item_rows as $key=> $val)
                {
                    $item_rows[$key]['item_spec_name']    = implode(' ', (array)$val['item_name']);
                    $item_rows[$key]['product_item_name'] = $product_rows[$val['product_id']]['product_name'] . ' ' . $item_rows[$key]['item_spec_name'];
                    $item_rows[$key]['item_name']    = $item_rows[$key]['product_item_name'];
                    $item_rows[$key]['product_name'] = $product_rows[$val['product_id']]['product_name'];
                    $item_rows[$key]['product_tips'] = $product_rows[$val['product_id']]['product_tips'];
                    $item_rows[$key]['product_image']     = $product_rows[$val['product_id']]['product_image'];
                    $item_rows[$key]['product_parent_id'] = $product_rows[$val['product_id']]['product_parent_id'];
                    $item_rows[$key]['product_is_behalf_delivery'] = $product_rows[$val['product_id']]['product_is_behalf_delivery'];
                    $item_rows[$key]['product_is_distribution'] = $product_rows[$val['product_id']]['product_is_distribution'];
                    $item_rows[$key]['transport_type_id'] = $product_rows[$val['product_id']]['transport_type_id'];
                    $item_rows[$key]['product_tags'] = $product_index_rows[$val['product_id']]['product_tags'];
                    $item_rows[$key]['category_id'] = $product_index_rows[$val['product_id']]['category_id'];
                    $item_rows[$key]['single_buy_limit'] =  $product_info_rows[$val['product_id']]['product_buy_limit'];
                    $item_rows[$key]['product_state_id'] = $product_rows[$val['product_id']]['product_state_id'];
                    $item_rows[$key]['kind_id'] = $product_index_rows[$val['product_id']]['kind_id'];
                    $item_rows[$key]['is_virtual'] = $item_rows[$key]['kind_id'] == StateCode::PRODUCT_KIND_ENTITY ? 0 : 1;
                    $item_rows[$key]['product_weight'] = $product_info_rows[$val['product_id']]['product_weight'];
                    $item_rows[$key]['product_cubage'] = @array_product($product_info_rows[$val['product_id']]['product_cubage']);
                    foreach ($product_index_rows[$key]['activity_type_ids'] as $activity_type_id)
                    {
                        if ($activity_type_id)
                        {
                            $item_rows[$key]['activity_type_id'] = $activity_type_id;
                            $item_rows[$key]['activity_type_name'] = StateCode::getText($activity_type_id);
                            $item_rows[$key]['activity_type_name'] = StateCode::getText($activity_type_id);
                            break;
                        }
                    }
                }
            }
        }
        
        return $item_rows;
        
    }
    
    public function getItemOne($item_id)
    {
        $item_rows = $this->getItem($item_id, false);
        $item_row = current($item_rows);
        
        return $item_row;
    }
    
    public static function qrcode($item_id)
    {
        $url = Zero_Registry::get('base_url');
        
        if ('http' == substr( $url, 0, 4 ))
        {
        
        }
        else
        {
            $url = 'http:' . $url;
        }
        
        //return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(url('Product', 'item', null, 'item_id' . $item_id)));
        return sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode(sprintf('%s/wap/tmpl/product_detail.html?item_id=%s', $url, $item_id)));
    }
}

