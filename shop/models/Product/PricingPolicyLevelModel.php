<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 价格策略-按客户等级定价模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @version    1.0
 * @todo
 */
class Product_PricingPolicyLevelModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_pricing_policy_level';
    public $_tablePrimaryKey = 'policy_level_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_pricing_policy_level_cond'=>array(
            'store_id'=>null,
            'customer_level_id'=>null,
            'item_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('policy_level_id', 'item_id', 'store_id', 'customer_level_id', 'policy_level_quantity_min', 'policy_level_quantity_max'), 'numeric'=>array('policy_level_price', 'policy_level_discountrate'));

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

