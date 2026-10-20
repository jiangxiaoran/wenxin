<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品SKU存放详情模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-11, Javi
 * @version    1.0
 * @todo
 */
class Warehouse_ItemModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'warehouse_item';
    public $_tablePrimaryKey = 'warehouse_item_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'warehouse_item_cond'=>array(
            'store_id'     => null,
            'warehouse_id' => null,
            'item_id'      => null
        )
    );

    public $_validateRules = array('integer'=>array('product_id', 'unit_id', 'item_id', 'category_id', 'warehouse_id', 'warehouse_item_quantity', 'warehouse_item_quantity_min', 'warehouse_item_quantity_max'), 'numeric'=>array('warehouse_item_cost'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='invoicing', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_INVOICING_PREFIX;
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

    public function getInfo($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        $data = $this->lists($column_row, $sort, $page, $rows);

        $Warehouse_BaseModel = Warehouse_BaseModel::getInstance();
        $warehouse_id_rows = array_column_unique($data['items'],'warehouse_id');
        $warehouse_base_rows = $Warehouse_BaseModel->get($warehouse_id_rows);


        $Product_ItemModel = Product_ItemModel::getInstance();
        $Base_ProductUnitModel = Base_ProductUnitModel::getInstance();
        
        $item_id_row = array_column_unique($data['items'],'item_id');
        $item_info = $Product_ItemModel->getItem($item_id_row);
        
        $unit_id_row = array_column_unique($data['items'],'unit_id');
        $unit_info = $Base_ProductUnitModel->get($unit_id_row);
        
        foreach($data['items'] as $key => $val)
        {
            $data['items'][$key]['warehouse_info'] = $warehouse_base_rows[$val['warehouse_id']];
            $data['items'][$key]['warehouse_name'] = $warehouse_base_rows[$val['warehouse_id']]['warehouse_name'];

            $data['items'][$key]['item_name'] = $item_info[$key]['item_name'];

            $data['items'][$key]['product_name'] = $item_info[$key]['product_name'];

            $data['items'][$key]['unit_name'] = $unit_info[$val['unit_id']]['unit_name'];

        }
        
        return $data;
    }
    
    public function addItem($item_row)
    {
        $rs_row = array();

        if (!Zero_Utils_Array::isMultiple($item_row))
        {
            $item_rows[] = $item_row;
        } else {
            $item_rows = $item_row;
        }
    
        /*
        $item_id_row = array_column_unique($item_rows, 'item_id');
        $product_item_rows = Product_ItemModel::getInstance()->get($item_id_row);
        $product_rows = Product_BaseModel::getInstance()->get(array_column_unique($product_item_rows, 'product_id'));
        */

        
        //可优化为一次执行
        foreach($item_rows as $key => $val)
        {
            //考虑为不同的仓库
            $column_row = array();
            $column_row['warehouse_id'] = $val['warehouse_id'];
            $column_row['item_id']      = $val['item_id']              ;
        
            $warehouse_item_row = $this->findOne($column_row);
        
            //修改
            $warehouse_data = array();
        
            if($warehouse_item_row)
            {
                $warehouse_data['warehouse_item_quantity'] = $val['warehouse_item_quantity'];
                $warehouse_data['warehouse_item_cost']     = $val['bill_item_unit_price'] * $val['warehouse_item_quantity'];
            
                $flag = $this->edit($warehouse_item_row['warehouse_item_id'] , $warehouse_data, true);
            }
            else
            {
                //添加
                $warehouse_data['product_id']              = $val['product_id']   ;
                $warehouse_data['unit_id']                 = $val['unit_id'] ;
                $warehouse_data['item_id']                 = $val['item_id']      ;
                $warehouse_data['warehouse_id']            = $val['warehouse_id'] ;
                $warehouse_data['warehouse_item_cost']     = $val['bill_item_unit_price'] * $val['bill_item_quantity'];
                $warehouse_data['warehouse_item_quantity'] = $val['bill_item_quantity'];
                $warehouse_data['store_id']                = $val['store_id']     ;
            
                $flag = $this->add($warehouse_data, true);
            }
        
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存订单商品数据失败!'));
            }
        
        }
    
        return is_ok($rs_row);
    
    }
}

