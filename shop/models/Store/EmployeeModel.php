<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 卖家用户—公司员工employee-通过user id启用用户中心模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-01, Javi
 * @version    1.0
 * @todo
 */
class Store_EmployeeModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_employee';
    public $_tablePrimaryKey = 'employee_id';
    public $_useCache        = false;

    public $fieldType = array('rights_group_id' => 'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_employee_cond'=>array(
            'user_id'=>null,
            'store_id'=>null,
            'employee_is_admin'=>null
        )
    );

    public $_validateRules = array('integer'=>array('employee_id', 'store_id', 'user_id', 'rights_group_id', 'employee_is_admin'), 'date'=>array('employee_login_time'));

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
    
    public function getStoreAdminId($store_id)
    {
        $epl_row = array();
        $epl_row['store_id'] = $store_id;
        $epl_row['employee_is_admin'] = 1;
        $row = $this->findOne($epl_row);
        
        return @$row['user_id'];
    }

    /**
     * @param $user_id int 用戶ID
     * @param $user_base_row array 基础信息
     * @param $user_info array 账号信息
     * @return bool
     * @throws Exception
     */
    public function editEmployeeInfo($user_id, $user_base_row, $user_info)
    {
        $rs_row = array();
        /* @var $User_InfoModel User_InfoModel */
        $User_InfoModel = User_InfoModel::getInstance();

        $flag = $User_InfoModel->editAccount($user_id, $user_base_row);
        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('员工信息修改失败'));
        }


        //修改过管理员密码
        if ($user_id && $user_info['user_password'] )
        {
            //
            $flag = $User_InfoModel->editUser($user_id, $user_info);

            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('员工信息修改失败'));
            }
        }

        return is_ok($rs_row) ? true : false;
    }

    public function removeEmployee($employee_id_rows, $employee_rows)
    {
        $rs_row = array();

        if (!$employee_rows) {
            $employee_rows = $this->get($employee_id_rows);
        }

        $User_InfoModel = User_InfoModel::getInstance();
        $User_BaseModel = User_BaseModel::getInstance();
        $Store_EmployeeRightsModel = Store_EmployeeRightsModel::getInstance();

        foreach ($employee_id_rows as $employee_id) {
            $flag = $User_InfoModel->remove($employee_rows[$employee_id]['user_id']);
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('删除信息失败'));
            }

            $flag = $User_BaseModel->remove($employee_rows[$employee_id]['user_id']);
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('删除用户基础信息失败'));
            }

            $flag = $this->remove($employee_id);
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('删除员工基础信息失败'));
            }

            $flag = $Store_EmployeeRightsModel->remove($employee_id);
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('删除员工基础信息失败'));
            }
        }


        return is_ok($rs_row) && isset($flag) ? true :false;
    }


    public function fixUserInfo($data =array())
    {
        $user_ids = array_column($data, 'user_id');
        $user_rows = User_BaseModel::getInstance()->get($user_ids);
        foreach ($data as $key=>$value) {
            $data[$key]['user_account'] = $user_rows[$value['user_id']]['user_account'];
            $data[$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
            $data[$key]['user_state'] = $user_rows[$value['user_id']]['user_state'];
            $data[$key]['id'] = $user_rows[$value['user_id']]['user_id'];
        }

        return $data;
    }
}

