<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分兑换订单模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @version    1.0
 * @todo
 */
class Points_OrderModel extends Zero_Model
{
    public $_cacheName       = 'points';
    public $_tableName       = 'points_order';
    public $_tablePrimaryKey = 'points_order_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'points_order_cond'=>array(
        )
    );

    public $_validateRules = array('integer'=>array('points_user_id', 'points_order_points', 'points_order_shipping_type', 'points_order_state'), 'date'=>array('points_addtime', 'points_payment_time', 'points_shipping_time', 'points_order_endtime'), '付款'=>array('points_payment_time'), 'numeric'=>array('points_order_amount', 'points_order_shipping_fee'));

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

