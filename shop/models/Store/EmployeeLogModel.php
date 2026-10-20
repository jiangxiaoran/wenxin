<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 卖家日志模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @version    1.0
 * @todo
 */
class Store_EmployeeLogModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_employee_log';
    public $_tablePrimaryKey = 'employee_log_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_employee_log_cond'=>array(
        )
    );

    public $_validateRules = array('date'=>array('employee_log_time'), 'integer'=>array('user_id', 'store_id', 'employee_log_status'), '0-失败 1-成功'=>array('employee_log_status'));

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