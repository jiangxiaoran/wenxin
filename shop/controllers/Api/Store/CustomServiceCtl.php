<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Api_Store_CustomServiceCtl extends Api_Controller
{
    public $storeCustomService = null;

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
        $this->storeCustomService = Store_CustomServiceModel::getInstance();
    }

    /**
     *首页
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 管理界面
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 列表数据
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        $column_row['store_id'] = Zero_Perm::getStoreId();
        $data = $this->storeCustomService->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }

    /**
     * 添加客服
     */
    public function add(){
        $storeId = Zero_Perm::getStoreId();
        $userAccount  = s('user_account');
        $userBase = User_BaseModel::getInstance()->findOne(['user_account' => $userAccount]);
        if(!$userBase){
            throw new Exception('用户不存在');
        }
        $row = $this->storeCustomService->findOne(['store_id' => $storeId,'user_id' => $userBase['user_id']]);
        if($row){
            throw new Exception('用户已添加');
        }
        $data = [
            'store_id' => $storeId,
            'user_id' => $userBase['user_id'],
            'user_account' => $userBase['user_account'],
            'add_time' => get_datetime()
        ];
        $flag = $this->storeCustomService->add($data);
        if($flag){
            $status = 200;
            $msg = __('success');
            $data['id'] = $flag;
        }else{
            $status = 250;
            $msg = __('failure');
        }
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除客服
     */
    public function remove(){
        $id = i('id');
        $flag = $this->storeCustomService->remove($id);
        if($flag !== false){
            $status = 200;
            $msg = __('success');
        }else{
            $status = 250;
            $msg = __('failure');
        }
        $data['id'] = [$id];
        $this->render('default', $data, $msg, $status);
    }

}
