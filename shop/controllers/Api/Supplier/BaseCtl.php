<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Supplier_BaseCtl extends Api_Controller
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
            $column_row['store_id'] = $store_id;
        }
        

        if( i('distributor_enable') && i('distributor_enable') >= -1 ){

            $column_row['distributor_enable'] = i('distributor_enable');
        }
       
        $data = $this->storeDistributorModel->getLists($column_row, $sort, $page, $rows);
        $distributor_ids  = array_column($data['items'], 'distributor_id');

        //店铺信息
        $distributor_base = Store_BaseModel::getInstance()->get($distributor_ids);
        $distributor_info = Store_InfoModel::getInstance()->get($distributor_ids);

        //用户信息
        $user_ids         = array_column($distributor_base, 'user_id');
        $user_base        = User_InfoModel::getInstance()->get($user_ids);

        if( $distributor_base ){
            foreach ($distributor_base as $key => $val ) {
                $distributor_base[$key]['user_name'] = $user_base[$val['user_id']]['user_mobile'];
            }
        }

          //等级
        $distributor_level_ids  = array_column($data['items'], 'distributor_level_id');
        $distributor_level_rows = Distribution_StoreDistributorLevelModel::getInstance()->get($distributor_level_ids);

        if( $data ) {
            foreach ($data['items'] as $key => $val ) {
                $data['items'][$key]['user_name']        = $distributor_base[$val['distributor_id']]['user_name'];
                $data['items'][$key]['distributor_name'] = $distributor_base[$val['distributor_id']]['store_name'];
                $data['items'][$key]['distributor_tel']  = $distributor_info[$val['distributor_id']]['store_tel'];
                $data['items'][$key]['distributor_level_name'] = $distributor_level_rows[$val['distributor_level_id']]['distributor_level_name'];
                $data['items'][$key]['distributor_level_discount_rate'] = $distributor_level_rows[$val['distributor_level_id']]['distributor_level_discount_rate'];
            }
        } 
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


     /**
     * 审核
     *
     * @access public
     */
    public function distributorVerify(){
        $store_id = Zero_Perm::getStoreId();

        $store_distributor_id             = i('store_distributor_id');
        $data['distributor_enable']       = i('distributor_enable');
        $data['store_distributor_reason'] = s('store_distributor_reason');

        $flag = $this->storeDistributorModel->edit( $store_distributor_id,$data );

        if( $flag !== false ){
            $status = 200;
            $msg    = __('success');
        } else {
            $status = 250;
            $msg    = __('failure');
        }
        $data['store_distributor_id'] = $store_distributor_id;
        $this->render('default', $data, $msg, $status);
    }

     /**
     * 等级
     *
     * @access public
     */
    public function distributorGrade(){
        $store_id = Zero_Perm::getStoreId();
        $store_distributor_id         = i('store_distributor_id');
        $data['distributor_level_id'] = i('distributor_level_id');
        $flag = $this->storeDistributorModel->edit( $store_distributor_id,$data );
         if( $flag !== false ){
            $status = 200;
            $msg    = __('success');
        } else {
            $status = 250;
            $msg    = __('failure');
        }
        $data['store_distributor_id'] = $store_distributor_id;
        $this->render('default', $data, $msg, $status);
    }
}
?>