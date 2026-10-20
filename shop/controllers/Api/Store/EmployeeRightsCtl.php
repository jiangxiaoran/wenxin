<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户权限信息-废弃，使用store_employee控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @request int $employee_id 用户id
 * @request string $employee_group_id 用户权限组
 * @request string $employee_rights_ids 用户权限
 */
class Api_Store_EmployeeRightsCtl extends Api_Controller
{
    /* @var $storeEmployeeRightsModel Store_EmployeeRightsModel */
    public $storeEmployeeRightsModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->storeEmployeeRightsModel = new Store_EmployeeRightsModel();
        $this->storeEmployeeRightsModel = Store_EmployeeRightsModel::getInstance();

        $this->model = $this->storeEmployeeRightsModel;
    }

    /**
     * 用户权限信息-废弃，使用store_employee首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 用户权限信息-废弃，使用store_employee管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 用户权限信息-废弃，使用store_employee列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }


        $data = $this->storeEmployeeRightsModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取用户权限信息-废弃，使用store_employee
     *
     * @access public
     */
    public function get()
    {
        $employee_id_row = id('employee_id'); //用户id

        $rows = $this->storeEmployeeRightsModel->get($employee_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 添加用户权限信息-废弃，使用store_employee
     *
     * @access public
     */
    public function add()
    {
        $data['employee_id']            = i('employee_id')                ; // 用户id
        $data['employee_group_id']      = s('employee_group_id')          ; // 用户权限组
        $data['employee_rights_ids']    = s('employee_rights_ids')        ; // 用户权限

        unset($data['employee_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $employee_id = $this->storeEmployeeRightsModel->add($data, true);

        if ($employee_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['employee_id'] = $employee_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除用户权限信息-废弃，使用store_employee
     *
     * @access public
     */
    public function remove()
    {
        $employee_id_row = id('employee_id'); //用户id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->storeEmployeeRightsModel->get($employee_id_row), 'user_id'))
        {
            $flag = $this->storeEmployeeRightsModel->remove($employee_id_row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['employee_id'] = $employee_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改用户权限信息-废弃，使用store_employee
     *
     * @access public
     */
    public function edit()
    {
        $data['employee_id']            = i('employee_id')                ; // 用户id
        $data['employee_group_id']      = s('employee_group_id')          ; // 用户权限组
        $data['employee_rights_ids']    = s('employee_rights_ids')        ; // 用户权限


        $employee_id = $data['employee_id'];
        $data_rs = $data;
        unset($data['employee_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->storeEmployeeRightsModel->get($employee_id), 'user_id'))
        {
            $flag = $this->storeEmployeeRightsModel->edit($employee_id, $data);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }


}