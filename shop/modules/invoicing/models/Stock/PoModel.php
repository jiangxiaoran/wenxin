<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 采购订单模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-22, Javi
 * @version    1.0
 * @todo
 */
class Stock_PoModel extends Zero_Model
{
    public $_cacheName       = 'stock';
    public $_tableName       = 'stock_po';
    public $_tablePrimaryKey = 'po_id';
    public $_useCache        = false;

    public $fieldType = array('po_items'=>'JSON');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'stock_po_cond'=>array(
            'store_id' => null,
            'po_id' => null,
            'po_checked' => null
        )
    );

    public $_validateRules = array('integer'=>array('po_checked', 'store_id', 'supplier_id', 'employee_id', 'admin_id'), 'date'=>array('po_date', 'po_modify_time', 'pol_time'), 'numeric'=>array('po_other_money', 'po_amount'));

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
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        $supplier_rows = Supplier_BaseModel::getInstance()->get(array_column_unique($data['items'],'supplier_id'));

        $user_rows = User_BaseModel::getInstance()->get(array_column_unique($data['items'],'admin_id'));

        foreach($data['items'] as $k => $item)
        {
            $data['items'][$k]['supplier_name'] = $supplier_rows[$item['supplier_id']]['supplier_name'];
            $data['items'][$k]['admin_account'] = $user_rows[$item['admin_id']]['user_account'];

        }


        return $data;
    }

    public function editPo($po_id,$data)
    {
        $rs_row = array();

        $flag = $this->edit($po_id,$data['po']);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改采购单基础数据失败!'));
        }
        if($data['po']['po_checked'])
        {

            $data['bill']['stock_bill_id'] = $po_id;
            $data['bill']['stock_bill_number'] = $po_id;
            $data['bill']['stock_bill_checked'] = 1;
            $data['bill']['stock_bill_date'] = $data['po']['po_date'];
            $data['bill']['stock_bill_modify_time'] = $data['po']['po_modify_time'];
            $data['bill']['stock_bill_time'] = date('Y-m-d H:i:s',time());
            $data['bill']['bill_type_id'] = StateCode::BILL_TYPE_IN;
            $data['bill']['stock_transport_type_id'] = StateCode::STOCK_IN_PURCHASE;
            $data['bill']['store_id'] = $data['po']['store_id'];
            $data['bill']['order_id'] = $po_id;
            $data['bill']['stock_bill_remark'] = $data['po']['po_remark'];
            $data['bill']['employee_id'] = $data['po']['employee_id'];
            $data['bill']['admin_id'] = $data['po']['admin_id'];
            $data['bill']['stock_bill_other_money'] = $data['po']['po_other_money'];
            $data['bill']['stock_bill_amount'] = $data['po']['po_amount'];

            $stock_bill_id = Stock_BillModel::getInstance()->add($data['bill']);

            if (false === check_rs($stock_bill_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('新增采购单基础数据失败!'));
            }

            $Warehouse_ItemModel = Warehouse_ItemModel::getInstance();

            foreach($data['po_items'] as $k => $item)
            {
                $Warehouse_ItemModel->addItem($item);

                $flag = Product_ItemModel::getInstance()->edit($item['item_id'], array('item_quantity'=>$item['bill_item_quantity']), true);

                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('更新商城商品数量失败!'));
                }

            }

        }

        return is_ok($rs_row) ? $flag : false;

    }
}

