<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单发货物流信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-07, Javi
 * @version    1.0
 * @todo
 */
class Order_LogisticsModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_logistics';
    public $_tablePrimaryKey = 'order_logistics_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_logistics_cond'=>array(
            'order_id' => null,
            'stock_bill_id' => null,
            'logistics_enable' => null,
            'logistics_id' => null,
            'order_tracking_number' => null
        )
    );

    public $_validateRules = array('date'=>array('logistics_time'), 'integer'=>array('logistics_id'));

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
     * 1.订单发货审核
     * 2.添加物流信息
     *
     * @param array $column_row 物流发货数据
     * @param integer $store_id 店铺ID
     *
     * @access public
     * @return bool
     */
    public function saveOrderLogistics($column_row=array(), $store_id = 0, $order_base_row=array()){
        $rs_row = array();
        
        $flag = $this->save($column_row, true);

        if (false === check_rs($flag, $rs_row)){
            throw new Zero_Exception_Db(__('添加物流信息失败!'));
        }
    
    
        //检验是否需要进行发货审核
        // 改造，直接发货，更新发货的状态信息
         $flag = Order_BaseModel::getInstance()->editNextState($column_row['order_id'],StateCode::ORDER_STATE_WAIT_SHIPPING);
         return 111;
        if(false === check_rs($flag, $rs_row)) {
            throw new Zero_Exception_Db(__('发货审核失败!'));
        }
        
        return is_ok($rs_row);
    }

    /**
     * 检测订单是否完全发货完毕
     * 1.检测订单状态处于出库审核完毕
     * 2.检测订单所有有效出库信息都有有效的物流信息
     *
     * @param $order_id string 订单ID
     * @param $order_base_row array 订单ID对应的order_base记录
     * @access public
     * @return boolean
     */
    public function checkOrderItemLogisticsComplete($order_id, $order_base_row=array()){
        if (!$order_base_row) {
            $order_base_row = Order_BaseModel::getInstance()->getOne($order_id);
        }

        if ($order_base_row['order_state_id'] != StateCode::ORDER_STATE_WAIT_SHIPPING) {
            return false;
        }
    
        $stock_bill_id_rows = Stock_BillModel::getInstance()->findKey(array('order_id' => $order_id, 'stock_bill_enable' => 1));
        $order_logistics_num = Order_LogisticsModel::getInstance()->getNum(array('stock_bill_id:in' => $stock_bill_id_rows, 'logistics_enable' => 1));

        if (count($stock_bill_id_rows) != $order_logistics_num) {
            return false;
        }

        return true;
    }

    /**
     * 1.订单发货审核--修改
     * ---2.删除物流信息
     *
     * @param string $order_logistics_id 发货记录ID
     * @param string $order_id 订单ID
     *
     * @access public
     * @return bool
     */
    public function removeOrderLogistics($order_logistics_id, $order_id = ''){
        $rs_row = array();

        //TODO  发货审核状态--修改
        /*$flag = Order_BaseModel::getInstance()->reviewShipping($order_id);

        if (false === check_rs($flag, $rs_row)){
            throw new Zero_Exception_Db(__('发货审核失败!'));
        }*/

        $flag = $this->remove($order_logistics_id);

        if (false === check_rs($flag, $rs_row)){
            throw new Zero_Exception_Db(__('添加物流信息失败!'));
        }

        return is_ok($rs_row);
    }
}