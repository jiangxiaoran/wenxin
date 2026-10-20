<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员积分日志模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-26, Javi
 * @version    1.0
 * @todo
 */
class User_ThirdPointsSyncLoginModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'third_point_sync_log';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'third_point_sync_log_cond'=>array(
            'user_id'=>null,
            'mobile'=>null,
            'timestamp'=>null,
            'third_total_point' => null,
        )
    );

    public $_validateRules = array('integer'=>array('id', 'third_total_point', 'user_id'));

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
        $sort['id'] = 'DESC';

        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

}

