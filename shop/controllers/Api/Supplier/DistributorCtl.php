<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Supplier_DistributorCtl extends Api_Controller
{
    public $storeDistributorModel = null;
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
        $this->storeDistributorModel = Distribution_StoreDistributorModel::getInstance();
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

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['distributor_id'] = $store_id;
        }
    

        $data = $this->storeDistributorModel->getLists($column_row, $sort, $page, $rows);
        $store_ids  = array_column($data['items'], 'store_id');

        //店铺信息
        $distributor_base = Store_BaseModel::getInstance()->get($store_ids);

          //等级
        $distributor_level_ids  = array_column($data['items'], 'distributor_level_id');
        $distributor_level_rows = Distribution_StoreDistributorLevelModel::getInstance()->get($distributor_level_ids);
    
        if( $data ) {
            foreach ($data['items'] as $key => $val ) {
                $data['items'][$key]['store_name'] = $distributor_base[$val['store_id']]['store_name'];
                $data['items'][$key]['distributor_level_name'] = $distributor_level_rows[$val['distributor_level_id']]['distributor_level_name'];
                $data['items'][$key]['distributor_level_discount_rate'] = $distributor_level_rows[$val['distributor_level_id']]['distributor_level_discount_rate'];
            }
        } 
          file_put_contents('77.txt', json_encode($data['items']));
     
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
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        $store_distributor_id = id('store_distributor_id'); //

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $flag = $this->storeDistributorModel->remove($store_distributor_id);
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

        $data['store_distributor_id'] = $store_distributor_id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
     
        $this->render('default', $data_rs, $msg, $status);
    }
}
?>