<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 支付信息-一个订单可以多个记录支付。模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-01, Javi
 * @version    1.0
 * @todo
 */
class Order_PaymentModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_payment';
    public $_tablePrimaryKey = 'order_payment_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_payment_cond'=>array(
            'order_id' => null,
        )
    );

    public $_validateRules = array('numeric'=>array('payment_need_amount', 'order_point_sub', 'order_point_fee', 'gift_card_price', 'payment_cash', 'payment_offline'), 'order_payment_amount'=>array('payment_need_amount'), 'integer'=>array('gift_card_id', 'order_point_add', 'payment_type_id', 'payment_id', 'payment_status'), 'date'=>array('payment_start_time', 'payment_end_time'));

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