<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 部门控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-23, Javi
 * @request int $department_id 部门编号
 * @request int $department_parent_id 上级部门
 * @request string $department_name 权限组名称
 * @request string $department_add_time 创建时间
 * @request int $store_id 店铺ID
 * @request int $department_enable 是否启用(BOOL):0-禁用;1-启用
 * @request int $department_buildin 系统内置(BOOL):0-非内置;1-内置
 */
class Api_Store_EmployeeDepartmentCtl extends Api_Controller
{
    /* @var $storeEmployeeDepartmentModel Store_EmployeeDepartmentModel */
    public $storeEmployeeDepartmentModel = null;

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

        //$this->storeEmployeeDepartmentModel = new Store_EmployeeDepartmentModel();
        $this->storeEmployeeDepartmentModel = Store_EmployeeDepartmentModel::getInstance();
        
        $this->model = $this->storeEmployeeDepartmentModel;
    }

    /**
     * 部门首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 部门管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 部门列表数据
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
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->storeEmployeeDepartmentModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    public function tree()
    {

        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $parent_id = i('department_parent_id', 0);
        $store_product_cat_level = i('n_level', 0);

        $data['items']           = $this->storeEmployeeDepartmentModel->getDepartmentByParentId($store_id, $parent_id, true, $store_product_cat_level);

        //$data = $this->baseDistrictModel->getLists(array(), $sort, $page, $rows);

        $this->render('default', $data);
    }


    /**
     * 读取部门
     * 
     * @access public
     */
    public function get()
    {
        $department_id_row = id('department_id'); //部门编号

        $rows = $this->storeEmployeeDepartmentModel->get($department_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加部门
     *
     * @access public
     */
    public function add()
    {
        $data['department_id']          = i('department_id')              ; // 部门编号        
        $data['department_parent_id']   = i('department_parent_id')       ; // 上级部门        
        $data['department_name']        = s('department_name')            ; // 权限组名称      
        $data['department_add_time']    = get_datetime()        ; // 创建时间
        $data['store_id']               = i('store_id')                   ; // 店铺ID          
        $data['department_enable']      = i('department_enable')          ; // 是否启用(BOOL):0-禁用;1-启用
        $data['department_buildin']     = i('department_buildin', 0)         ; // 系统内置(BOOL):0-非内置;1-内置

        unset($data['department_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $department_id = $this->storeEmployeeDepartmentModel->add($data, true);

        if ($department_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['department_id'] = $department_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除部门
     *
     * @access public
     */
    public function remove()
    {
        $department_id = id('department_id'); //部门编号

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows = $this->storeEmployeeDepartmentModel->get($department_id);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id')) {

            $has_children_department = $this->storeEmployeeDepartmentModel->findKey(array('department_parent_id' => $department_id));

            if (!$has_children_department) {

                $flag = $this->storeEmployeeDepartmentModel->remove($department_id);
                if ($flag !== false) {
                    $msg = __('操作成功');
                    $status = 200;
                } else {
                    $msg = __('操作失败');
                    $status = 250;
                }

            } else {
                $msg = __('有子部门不可删除');
                $status = 250;
            }


        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['department_id'] = $department_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改部门
     *
     * @access public
     */
    public function edit()
    {
        $data['department_id']          = i('department_id')              ; // 部门编号        
        $data['department_parent_id']   = i('department_parent_id')       ; // 上级部门        
        $data['department_name']        = s('department_name')            ; // 权限组名称      
        $data['department_add_time']    = s('department_add_time')        ; // 创建时间        
        $data['store_id']               = i('store_id')                   ; // 店铺ID          
        $data['department_enable']      = i('department_enable')          ; // 是否启用(BOOL):0-禁用;1-启用
        $data['department_buildin']     = i('department_buildin')         ; // 系统内置(BOOL):0-非内置;1-内置


        $department_id = $data['department_id'];
        $data_rs = $data;
        unset($data['department_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeEmployeeDepartmentModel->get($department_id), 'store_id'))
        {
            $flag = $this->storeEmployeeDepartmentModel->edit($department_id, $data);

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
