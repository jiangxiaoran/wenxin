<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @version    1.0
 * @todo
 */
class Distribution_UserModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_user';
    public $_tablePrimaryKey = 'user_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_user_cond'=>array(
            'user_id' => null,
            'user_is_sp'=>null, 'user_is_da'=>null, 'user_is_ca'=>null
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'user_fans_num', 'user_active', 'user_time'));

    public $_validateLabels= array();


    /**
     * @param string $db_id
     * @param string $user User Object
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

    /**
     * @param $rows
     * @return mixed
     */
    public static function fixCommission($rows)
    {
        if ($rows) {
            $user_ids = array_column_unique($rows, 'user_id');

            $user_commission_rows = Distribution_UserCommissionModel::getInstance()->get($user_ids);

            foreach ($rows as $key=>$row) {
                $rows[$key] = $row + @(array)$user_commission_rows[$row['user_id']];
            }
        }
        return $rows;
    }


     

    


}

