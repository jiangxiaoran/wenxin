<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 虚拟兑换码模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-19, Javi
 * @version    1.0
 * @todo
 */
class Order_ChainCodeModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_chain_code';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_chain_code_cond'=>array(
            'user_id' => null,
            'chain_code' => null,
            'chain_code_status' => null,
            'order_id' => null,
            'store_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('chain_code_id', 'item_id', 'chain_code_status'), 'date'=>array('chain_code_usetime', 'product_service_date', 'product_service_time'));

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

