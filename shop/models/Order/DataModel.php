<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单详细信息模型
 */
class Order_DataModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_data';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;

    public $fieldType = array('order_return_ids'=>'DOT');

    public $_multiCond = array(
        'order_data_cond'=>array(
            'order_id' => null,
            'order_message'=>null
        )
    );

    public $_validateRules = array('integer'=>array('order_delay_time', 'delivery_type_id', 'delivery_time_id', 'invoice_type_id', 'voucher_id', 'redpacket_id', 'order_refund_status', 'order_return_status', 'order_return_num', 'order_points_add', 'order_cancel_identity', 'chain_id'), 'numeric'=>array('order_item_amount', 'order_discount_amount', 'order_adjust_fee', 'order_points_fee', 'order_shipping_fee_amount', 'order_shipping_fee', 'voucher_price', 'redpacket_price', 'order_redpacket_price', 'order_refund_amount', 'order_commission_fee', 'order_commission_fee_refund'), 'array'=>array('order_return_ids'), 'date'=>array('order_cancel_time'));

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
}
