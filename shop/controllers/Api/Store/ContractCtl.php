<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消费者保障服务店铺关联控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-29, Javi
 * @request int $contract_id 关联ID
 * @request int $contract_type_id 服务ID
 * @request string $contract_type_name 服务类别名称
 * @request int $store_id 店铺编号
 * @request string $store_name 商铺名称
 * @request int $contract_state 申请状态(ENUM):1-申请加入;2-申请退出;9-通过
 * @request int $contract_use_state 加入状态(BOOL):1-已加入;2-已退出
 * @request float $contract_deposit 保障金余额
 */
class Api_Store_ContractCtl extends Api_Controller
{
    /* @var $storeContractModel Store_ContractModel */
    public $storeContractModel = null;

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

        //$this->storeContractModel = new Store_ContractModel();
        $this->storeContractModel = Store_ContractModel::getInstance();
        
        $this->model = $this->storeContractModel;
    }

    /**
     * 消费者保障服务店铺关联首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 消费者保障服务店铺关联管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 消费者保障服务店铺关联列表数据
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
        else
        {
            if($store_id = i('store_id'))
            {
                $column_row['store_id'] = $store_id;
            }
        }


        $data = $this->storeContractModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取消费者保障服务店铺关联
     * 
     * @access public
     */
    public function get()
    {
        $contract_id_str = s('contract_id'); //关联ID ","分割
        $contract_id_row = explode(',', $contract_id_str);

        $rows = $this->storeContractModel->get($contract_id_row);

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
     * 添加消费者保障服务店铺关联
     *
     * @access public
     */
    public function add()
    {

        $data['contract_type_id']       = i('contract_type_id')           ; // 服务ID          
        $data['contract_type_name']     = s('contract_type_name')         ; // 服务ID

        $data['store_id']               =  i('store_id');        // 店铺编号
        $data['contract_state']         = i('contract_state')             ; // 申请状态(ENUM):1-申请加入;2-申请退出;9-通过
        $data['contract_use_state']     = i('contract_use_state')         ; // 加入状态(BOOL):1-已加入;2-已退出
        $data['contract_deposit']       = f('contract_deposit')           ; // 保障金余额      

        unset($data['contract_id']);
        $store_base_row = Store_BaseModel::getInstance()->getOne($data['store_id']);
        $data['store_name'] = $store_base_row['store_name'];


        $contract_id = $this->storeContractModel->add($data, true);

        if ($contract_id)
        {
            $msg = 'reload';
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['contract_id'] = $contract_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除消费者保障服务店铺关联
     *
     * @access public
     */
    public function remove()
    {
        $contract_id = i('contract_id'); //关联ID ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeContractModel->get($contract_id), 'store_id'))
        {
            $flag = $this->storeContractModel->remove($contract_id);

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

        $data['contract_id'][] = $contract_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改消费者保障服务店铺关联
     *
     * @access public
     */
    public function edit()
    {
        $data['contract_id']            = i('contract_id')                ; // 关联ID          
        $data['contract_type_id']       = i('contract_type_id')           ; // 服务ID
        $data['contract_type_name']     = s('contract_type_name')         ; // 服务类别名称
        $data['store_id']               = i('store_id')                   ; // 店铺编号
        $data['store_name']             = s('store_name')                 ; // 商铺名称
        $data['contract_state']         = i('contract_state')             ; // 申请状态(ENUM):1-申请加入;2-申请退出;9-通过
        $data['contract_use_state']     = i('contract_use_state')         ; // 加入状态(BOOL):1-已加入;2-已退出
        $data['contract_deposit']       = f('contract_deposit')           ; // 保障金余额


        $contract_id = $data['contract_id'];
        $data_rs = $data;
        unset($data['contract_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->storeContractModel->get($contract_id), 'store_id'))
        {
            $flag = $this->storeContractModel->edit($contract_id, $data);

            if ($flag !== false)
            {
                $msg = 'reload';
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

        $data_rs['action'] = 'contract';

        $this->render('default', $data_rs, $msg, $status);
    }



    public function getStoreInfo()
    {

        $contract_rows = $this->storeContractModel->getLists();

        $store_id_row = array_column_unique($contract_rows['items'],'store_id');

        $data = array();
        
        $store_row = Store_BaseModel::getInstance()->get($store_id_row);
        
        if ($store_row)
        {
            $data = $store_row;
        }
        
        $this->render('default', $data);
    }
}
