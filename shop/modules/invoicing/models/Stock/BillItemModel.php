<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 出入库单据item模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-15, Javi
 * @version    1.0
 * @todo
 */
class Stock_BillItemModel extends Zero_Model
{
    public $_cacheName       = 'stock';
    public $_tableName       = 'stock_bill_item';
    public $_tablePrimaryKey = 'stock_bill_item_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'stock_bill_item_cond'=>array(
            'item_id' => null,
            'stock_bill_id' => null,
            'store_id' => null,
            'warehouse_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('product_id', 'bill_item_quantity', 'unit_type_id', 'warehouse_item_quantity'), 'numeric'=>array('bill_item_unit_price'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='invoicing', &$user=null)
    {
        $this->_useCache  = false;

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
    
        $Stock_BillModel = Stock_BillModel::getInstance();
        $Warehouse_BaseModel = Warehouse_BaseModel::getInstance();
        $Base_ProductUnitModel = Base_ProductUnitModel::getInstance();
    
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
    
        $bill_id_rows = array_column_unique($data['items'],'stock_bill_id');
        $bill_rows = $Stock_BillModel->get($bill_id_rows);
    
        $warehouse_rows = $Warehouse_BaseModel->find();
    
        $unit_rows = $Base_ProductUnitModel->get(array_column_unique($data['items'],'unit_id'));

        foreach($data['items'] as $key => $item)
        {
            $data['items'][$key]['stock_bill_number']       = $bill_rows[$item['stock_bill_id']]['stock_bill_number'];
            $data['items'][$key]['warehouse_name']          = $warehouse_rows[$item['warehouse_id']]['warehouse_name'];
            $data['items'][$key]['stock_bill_time']         = $bill_rows[$item['stock_bill_id']]['stock_bill_time'];
            $data['items'][$key]['stock_transport_type_id'] = $bill_rows[$item['stock_bill_id']]['stock_transport_type_id'];
            $data['items'][$key]['unit_name']               = isset($unit_rows[$item['unit_id']]['unit_name'])  ? $unit_rows[$item['unit_id']]['unit_name'] : '';
            $data['items'][$key]['stock_transport_type_id'] = $bill_rows[$item['stock_bill_id']]['stock_transport_type_id'];
        }



        
        return $data;
    }
}