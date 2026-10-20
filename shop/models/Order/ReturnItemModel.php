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
class Order_ReturnItemModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_return_item';
    public $_tablePrimaryKey = 'order_return_item_id';
    public $_useCache        = false;

    public $fieldType = array('return_item_image'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_return_item_cond'=>array(
            'order_id' => null,
            'return_id' => 'string',
            'order_item_id' => null,
            'external_sku_id' => null,
            'goods_source_id' => null,
        )
    );

    public $_validateRules = array('numeric'=>array('order_return_item_id', 'order_item_id', 'return_item_num'),'array'=>array('return_item_image'));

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