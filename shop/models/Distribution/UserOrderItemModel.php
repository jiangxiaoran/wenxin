<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广订单商品收益详情模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @version    1.0
 * @todo
 */
class Distribution_UserOrderItemModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_user_order_item';
    public $_tablePrimaryKey = 'uoi_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_user_order_item_cond'=>array(
            'order_id'=>null,
            'user_id'=>null,
            'uoi_level'=>null
        )
    );

    public $_validateRules = array('integer'=>array('uoi_id', 'user_id', 'product_id', 'item_id', 'uoi_level', 'uoi_time', 'uoi_active'), 'numeric'=>array('uoi_buy_commission', 'uoi_directseller_commission', 'uoi_distributor_commission'));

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

