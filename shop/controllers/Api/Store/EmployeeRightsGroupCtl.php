<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 权限组控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-30, Javi
 * @request int $rights_group_id 权限组id
 * @request string $rights_group_name 权限组名称
 * @request string $rights_group_rights_ids 权限列表(DOT)
 * @request string $rights_group_rights_data 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
 * @request string $rights_group_add_time 创建时间
 */
class Api_Store_EmployeeRightsGroupCtl extends Api_Controller
{
    /* @var $storeEmployeeRightsGroupModel Store_EmployeeRightsGroupModel */
    public $storeEmployeeRightsGroupModel = null;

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

        //$this->storeEmployeeRightsGroupModel = new Store_EmployeeRightsGroupModel();
        $this->storeEmployeeRightsGroupModel = Store_EmployeeRightsGroupModel::getInstance();

        $this->model = $this->storeEmployeeRightsGroupModel;
    }

    /**
     * 权限组首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 权限组管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 权限组列表数据
     *
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $column_row['store_id'] = $store_id;

        $data = $this->storeEmployeeRightsGroupModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取权限组
     *
     * @access public
     */
    public function find()
    {
        $column_row = array();
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $column_row['store_id'] = $store_id;

        $rows = $this->storeEmployeeRightsGroupModel->find($column_row);



        $this->render('default', $rows);
    }

    /**
     * 读取权限组
     *
     * @access public
     */
    public function get()
    {
        $rights_group_id_row = id('rights_group_id'); //权限组id

        $rows = $this->storeEmployeeRightsGroupModel->get($rights_group_id_row);



        $this->render('default', $rows);
    }
    
    /**
     * 添加权限组
     *
     * @access public
     */
    public function add()
    {
        $data['rights_group_id']        = i('rights_group_id')            ; // 权限组id
        $data['rights_group_name']      = s('rights_group_name')          ; // 权限组名称
        $data['rights_group_rights_ids'] = s('rights_group_rights_ids')    ; // 权限列表(DOT)
        $data['rights_group_rights_data'] = s('rights_group_rights_data')   ; // 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
        $data['rights_group_add_time']  = s('rights_group_add_time')      ; // 创建时间
        if(!$data['rights_group_name']){
           return $this->render('default', array(), '权限组名称不能为空', 250);
        }
        unset($data['rights_group_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $rights_group_id = $this->storeEmployeeRightsGroupModel->add($data, true);

        if ($rights_group_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['rights_group_id'] = $rights_group_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除权限组
     *
     * @access public
     */
    public function remove()
    {
        $rights_group_id_row = id('rights_group_id'); //权限组id

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeEmployeeRightsGroupModel->get($rights_group_id_row), 'store_id'))
        {
            $flag = $this->storeEmployeeRightsGroupModel->remove($rights_group_id_row);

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

        $data['rights_group_id'] = $rights_group_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改权限组
     *
     * @access public
     */
    public function edit()
    {
        $data['rights_group_id']        = i('rights_group_id')            ; // 权限组id
        $data['rights_group_name']      = s('rights_group_name')          ; // 权限组名称
        $data['rights_group_rights_ids'] = s('rights_group_rights_ids')    ; // 权限列表(DOT)
        $data['rights_group_rights_data'] = s('rights_group_rights_data')   ; // 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
        $data['rights_group_add_time']  = s('rights_group_add_time')      ; // 创建时间


        $rights_group_id = $data['rights_group_id'];
        $data_rs = $data;
        unset($data['rights_group_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeEmployeeRightsGroupModel->get($rights_group_id), 'store_id'))
        {
            $flag = $this->storeEmployeeRightsGroupModel->edit($rights_group_id, $data);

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
