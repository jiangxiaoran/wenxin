<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品与属性对应模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-08, Javi
 * @version    1.0
 * @todo
 */
class Product_AssistIndexModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_assist_index';
    public $_tablePrimaryKey = 'product_assist_index_id';
    public $_useCache        = false;

    public $fieldType = array('assist_item_id'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_assist_index_cond'=>array(
            'product_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('assist_id'));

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

