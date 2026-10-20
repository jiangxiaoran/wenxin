<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 卖家日志控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @request string $employee_log_id
 * @request string $employee_log_content 日志内容
 * @request string $employee_log_time 日志时间
 * @request int $user_id 卖家id
 * @request string $user_name 卖家帐号
 * @request int $store_id 店铺id
 * @request string $employee_log_ip 卖家ip
 * @request string $employee_log_url 日志url
 * @request int $employee_log_status 日志状态(0-失败 1-成功)
 */
class Api_Store_EmployeeLogCtl extends Api_Controller
{
    /* @var $storeEmployeeLogModel Store_EmployeeLogModel */
    public $storeEmployeeLogModel = null;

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

        //$this->storeEmployeeLogModel = new Store_EmployeeLogModel();
        $this->storeEmployeeLogModel = Store_EmployeeLogModel::getInstance();

        $this->model = $this->storeEmployeeLogModel;
    }

    /**
     * 卖家日志首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 卖家日志管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 卖家日志列表数据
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


        $data = $this->storeEmployeeLogModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取卖家日志
     *
     * @access public
     */
    public function get()
    {
        $employee_log_id_row = id('employee_log_id'); //

        $rows = $this->storeEmployeeLogModel->get($employee_log_id_row);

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
     * 添加卖家日志
     *
     * @access public
     */
    public function add()
    {
        $data['employee_log_id']        = s('employee_log_id')            ; //
        $data['employee_log_content']   = s('employee_log_content')       ; // 日志内容
        $data['employee_log_time']      = s('employee_log_time')          ; // 日志时间
        $data['user_id']                = i('user_id')                    ; // 卖家id
        $data['user_name']              = s('user_name')                  ; // 卖家帐号
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['employee_log_ip']        = s('employee_log_ip')            ; // 卖家ip
        $data['employee_log_url']       = s('employee_log_url')           ; // 日志url
        $data['employee_log_status']    = i('employee_log_status')        ; // 日志状态(0-失败 1-成功)

        unset($data['employee_log_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $employee_log_id = $this->storeEmployeeLogModel->add($data, true);

        if ($employee_log_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['employee_log_id'] = $employee_log_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除卖家日志
     *
     * @access public
     */
    public function remove()
    {
        $employee_log_id_row = id('employee_log_id'); //

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->storeEmployeeLogModel->get($employee_log_id_row), 'user_id'))
        {
            $flag = $this->storeEmployeeLogModel->remove($employee_log_id_row);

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

        $data['employee_log_id'] = $employee_log_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改卖家日志
     *
     * @access public
     */
    public function edit()
    {
        $data['employee_log_id']        = s('employee_log_id')            ; //
        $data['employee_log_content']   = s('employee_log_content')       ; // 日志内容
        $data['employee_log_time']      = s('employee_log_time')          ; // 日志时间
        $data['user_id']                = i('user_id')                    ; // 卖家id
        $data['user_name']              = s('user_name')                  ; // 卖家帐号
        $data['store_id']               = i('store_id')                   ; // 店铺id
        $data['employee_log_ip']        = s('employee_log_ip')            ; // 卖家ip
        $data['employee_log_url']       = s('employee_log_url')           ; // 日志url
        $data['employee_log_status']    = i('employee_log_status')        ; // 日志状态(0-失败 1-成功)


        $employee_log_id = $data['employee_log_id'];
        $data_rs = $data;
        unset($data['employee_log_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->storeEmployeeLogModel->get($employee_log_id), 'user_id'))
        {
            $flag = $this->storeEmployeeLogModel->edit($employee_log_id, $data);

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