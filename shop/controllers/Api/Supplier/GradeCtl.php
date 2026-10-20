<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Supplier_GradeCtl extends Api_Controller
{
    public $storeDistributorLevelModel = null;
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
        $this->storeDistributorLevelModel = Distribution_StoreDistributorLevelModel::getInstance();
    }

    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
         $this->render('default');
    }
    
    /**
     * 管理界面
     * 
     * @access public
     */
    public function manage()
    {
         $this->render('default');
    }

    /**
     * 列表数据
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
        $column_row['store_id'] = $store_id;
        $data = $this->storeDistributorLevelModel->getLists($column_row,$sort,$page,$rows);
        $this->render('default',$data);
    }

    /**
     * 读取
     * 
     * @access public
     */
    public function get()
    {
		$this->render('default', $data);
    }

    
     /**
     * 修改商品基础-SPU
     *
     * @access public
     */
    public function add()
    {
        $data['distributor_level_name']          = s('distributor_level_name'); // 等级名称        
        $data['distributor_level_discount_rate'] = i('distributor_level_discount_rate'); //等级折扣        
        $data['distributor_level_order']         = i('distributor_level_order'); // 等级排序

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id']    = $store_id;
        $distributor_level_id = $this->storeDistributorLevelModel->add($data);
        if ($distributor_level_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['distributor_level_id'] = $distributor_level_id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $distributor_level_row = id('distributor_level_id'); //物流Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        $rows     = $this->storeDistributorLevelModel->get($distributor_level_row);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id')) {
            $flag = $this->storeDistributorLevelModel->remove($distributor_level_row);

            if ($flag !== false) {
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

        $data['distributor_level_id'] = $distributor_level_row;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {   
        $data['distributor_level_id']            = i('distributor_level_id')               ; //          
        $data['distributor_level_name']          = s('distributor_level_name')                   ; //           
        $data['distributor_level_discount_rate'] = s('distributor_level_discount_rate')             ; //         
        $data['distributor_level_order']         = s('distributor_level_order')           ; //            
       
        $data_rs = $data;
        $distributor_level_id = $data['distributor_level_id'];

        unset($data['distributor_level_id']);
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();

        $data['store_id'] = $store_id;

        $rows     = $this->storeDistributorLevelModel->getOne($distributor_level_id);

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id') || Zero_Perm::checkDataRights($chain_id, $rows, 'chain_id'))
        {

            $flag = $this->storeDistributorLevelModel->edit($distributor_level_id, $data);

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
?>