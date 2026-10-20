<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺费用-先花费，统一结算控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-07, Javi
 * @request int $expense_id 费用编号
 * @request int $store_id 所属用户
 * @request int $store_id 所属店铺
 * @request float $expense_value 费用
 * @request string $expense_name 描述
 * @request int $expense_status 状态(BOOL): 0-未结算; 1-已结算
 * @request int $expense_time 创建时间
 */
class Api_Store_ExpenseCtl extends Api_Controller
{
    /* @var $storeExpenseModel Store_ExpenseModel */
    public $storeExpenseModel = null;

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

        //$this->storeExpenseModel = new Store_ExpenseModel();
        $this->storeExpenseModel = Store_ExpenseModel::getInstance();
        
        $this->model = $this->storeExpenseModel;
    }
    
    /**
     * 店铺费用-先花费，统一结算列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $store_id = Zero_Perm::getStoreId();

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
    

        $data = $this->storeExpenseModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取店铺费用-先花费，统一结算
     * 
     * @access public
     */
    public function get()
    {
        $expense_id_row = id('expense_id'); //费用编号

        $rows = $this->storeExpenseModel->get($expense_id_row);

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
     * 添加店铺费用-先花费，统一结算
     *
     * @access public
     */
    public function add()
    {
        $data['expense_id']             = i('expense_id')                 ; // 费用编号        
        $data['store_id']                = i('store_id')                    ; // 所属用户        
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['expense_value']          = f('expense_value')              ; // 费用            
        $data['expense_name']           = s('expense_name')               ; // 描述            
        $data['expense_status']         = i('expense_status')             ; // 状态(BOOL): 0-未结算; 1-已结算
        $data['expense_time']           = i('expense_time')               ; // 创建时间        

        unset($data['expense_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $expense_id = $this->storeExpenseModel->add($data, true);

        if ($expense_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['expense_id'] = $expense_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除店铺费用-先花费，统一结算
     *
     * @access public
     */
    public function remove()
    {
        $expense_id_row = id('expense_id'); //费用编号

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeExpenseModel->get($expense_id_row), 'store_id'))
        {
            $flag = $this->storeExpenseModel->remove($expense_id_row);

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

        $data['expense_id'] = $expense_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改店铺费用-先花费，统一结算
     *
     * @access public
     */
    public function edit()
    {
        $data['expense_id']             = i('expense_id')                 ; // 费用编号        
        $data['store_id']                = i('store_id')                    ; // 所属用户        
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['expense_value']          = f('expense_value')              ; // 费用            
        $data['expense_name']           = s('expense_name')               ; // 描述            
        $data['expense_status']         = i('expense_status')             ; // 状态(BOOL): 0-未结算; 1-已结算
        $data['expense_time']           = i('expense_time')               ; // 创建时间        


        $expense_id = $data['expense_id'];
        $data_rs = $data;
        unset($data['expense_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeExpenseModel->get($expense_id), 'store_id'))
        {
            $flag = $this->storeExpenseModel->edit($expense_id, $data);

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
