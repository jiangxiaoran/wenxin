<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class StoreFollowCtl extends MomentsController
{
    /* @var $momentsStoreFollowModel Moments_StoreFollowModel */
    public $momentsStoreFollowModel = null;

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

        //$this->momentsStoreFollowModel = new Moments_StoreFollowModel();
        $this->momentsStoreFollowModel = Moments_StoreFollowModel::getInstance();
        
        $this->model = $this->momentsStoreFollowModel;
    }

    /**
     * 标签首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 标签管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 标签列表数据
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
        
        $data = $this->momentsStoreFollIDowModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取标签
     * 
     * @access public
     */
    public function get()
    {
        $follow_id_row = i('follow_id'); //

        $rows = $this->momentsStoreFollowModel->get($follow_id_row);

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
     * 推荐
     * 
     * @access public
     */
    public function recommend(){
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数

        $sort    = grid_sort();
        $column_row = array();

        //已经关注的
        $follow_rows = $this->momentsStoreFollowModel->find(array('user_id'=>$user_id));
        $store_ids   = array_column_unique($follow_rows,'store_id');

        $column_row['store_id:NOT IN'] = $store_ids;

        if( $store_id ){
            $column_row['store_id:NOT IN'] = array_merge($store_ids,array($store_id));
        }

        if( !$column_row['store_id:NOT IN'] ){
            unset( $column_row['store_id:NOT IN'] );
        }

        $column_row['store_is_open'] = 1;
        $column_row['store_type']    = StateCode::STORE_TYPE_GENERAL;
       
        $data = Store_BaseModel::getInstance()->getLists($column_row, $sort,$page,$rows);
        
        foreach ($data['items'] as $key => $val) {
            $data['items'][$key]['is_follow']     = false;
            $data['items'][$key]['follow_id']     = 0;

            $products = Product_BaseModel::getInstance()->listProduct(array('store_id'=>$val['store_id']), array(), $page,$rows);;
            $data['items'][$key]['products'] = $products['items'];
        }

        $this->render('default', $data);

    }

    /**
     * 用户关注
     * 
     * @access public
     */
    public function follow(){
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $column_row['user_id'] = $user_id;

        $data = $this->momentsStoreFollowModel->getLists($column_row, $sort, $page, $rows);
        $store_ids  = array_column_unique($data['items'],'store_id');
        $store_rows = Store_BaseModel::getInstance()->get( $store_ids );

        foreach ($data['items'] as $key => $row) {
            $data['items'][$key]['store_name'] = $store_rows[$row['store_id']]['store_name'];
            $data['items'][$key]['store_logo'] = $store_rows[$row['store_id']]['store_logo'];
            $data['items'][$key]['is_follow']  = true;
        }

        $this->render('default', $data);
    }

    /**
     * 添加标签
     *
     * @access public
     */
    public function add()
    {   
        $user_id = Zero_Perm::getUserId();
        
        $data['user_id']                 = $user_id                 ; // 会员ID             
        $data['store_id']                = i('store_id')            ; // 店铺       
      
        $follow_id = $this->momentsStoreFollowModel->add($data, true);

        if ($follow_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['follow_id'] = $follow_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除标签
     *
     * @access public
     */
    public function remove()
    {
        $follow_id_row = i('follow_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsStoreFollowModel->get($follow_id_row), 'user_id'))
        {
            $flag = $this->momentsStoreFollowModel->remove($follow_id_row);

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

        $data['follow_id'] = $follow_id_row;

        $this->render('default', $data, $msg, $status);
    }

    

}
