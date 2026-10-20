<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单发票模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-07, Javi
 * @version    1.0
 * @todo
 */
class Order_InvoiceModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_invoice';
    public $_tablePrimaryKey = 'order_invoice_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_invoice_cond'=>array(
            'order_invoice_id'     => null,
            'buyer_user_id' => null,
            'invoice_state_id' => null,
            'invoice_is_cancel' => null,
            'order_id' => null,
            'store_id' => null,
            'invoice_from' => null,
        )
    );

    public static $state_name_map = array(
        1=>'待开票',
        2=>'已开票',
    );

    public $_validateRules = array('integer'=>array('buyer_user_id', 'store_id', 'invoice_state_id','invoice_type_id','invoice_kind_id','invoice_from'), 'numeric'=>array('price', 'payment_amount'));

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

