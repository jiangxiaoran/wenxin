<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 会员经验日志模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class User_ExpHistoryModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_exp_history';
    public $_tablePrimaryKey = 'exp_log_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_exp_history_cond'=>array(
            'user_id' => null,
            'exp_log_id' => null,
        )
    );

    public $_validateRules = array('integer'=>array('exp_log_id', 'exp_kind_id', 'exp_type_id', 'user_id', 'user_exp', 'store_id'), 'date'=>array('exp_log_time', 'exp_log_date'));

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

    /**
     * 插入
     * @param array $field_row 信息
     * @param bool $return_insert_id 是否返回主键
     * @param bool $replace 覆盖数据
     * @return bool  是否成功
     * @access public
     */
    public function addExp($field_row, $return_insert_id=false, $replace=false)
    {
        $user_id = $field_row['user_id'];

        //当前积分
        $Base_UserLevelModel = Base_UserLevelModel::getInstance();
        $User_InfoModel = User_InfoModel::getInstance();
        $user_info_row = $User_InfoModel->getOne($user_id);

        $field_row['user_exp'] = $user_info_row['user_exp_total'];

        $exp_log_id = $this->add($field_row, true);

        if (false === check_rs($exp_log_id, $rs_row)) {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }

        $user_exp_total = $user_info_row['user_exp_total'] + $field_row['exp_log_value'];
        $level_row = $Base_UserLevelModel->findOne(array('user_level_exp:<' => $user_exp_total), array('user_level_exp' => 'DESC'));

        $info_data = array('user_exp_total'=>$user_exp_total);
        //更新用户积分。

        $flag = $User_InfoModel->edit($user_id, $info_data);
        
        if (false === check_rs($flag, $rs_row)) {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }

        return is_ok($rs_row) ? true : false;
    }
}