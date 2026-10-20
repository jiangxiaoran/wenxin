<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分礼品模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @version    1.0
 * @todo
 */
class Points_ItemModel extends Zero_Model
{
    public $_cacheName       = 'points';
    public $_tableName       = 'points_item';
    public $_tablePrimaryKey = 'points_item_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array('points_item_tag'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'points_item_cond'=>array(
        )
    );

    public $_validateRules = array('integer'=>array('points_item_id', 'points_item_points', 'points_item_storage', 'points_item_enable', 'points_item_recommend', 'points_item_salenum', 'points_item_view', 'points_item_user_level', 'points_item_islimit', 'points_item_limitnum', 'points_item_islimittime', 'points_item_order'), 'numeric'=>array('points_item_price'), 'array'=>array('points_item_tag'), 'date'=>array('points_item_add_time', 'points_item_starttime', 'points_item_endtime'));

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

