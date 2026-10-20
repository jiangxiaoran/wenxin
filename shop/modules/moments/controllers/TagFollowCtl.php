<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class TagFollowCtl extends MomentsController
{
    /* @var $momentsTagFollowModel Moments_TagFollowModel */
    public $momentsTagFollowModel = null;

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

        $this->momentsTagFollowModel = Moments_TagFollowModel::getInstance();
        
        $this->model = $this->momentsTagFollowModel;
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
        
        $data = $this->momentsTagFollowModel->getLists($column_row, $sort, $page, $rows);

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

        $rows = $this->momentsTagFollowModel->get($follow_id_row);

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
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数

        $sort    = grid_sort();
        $column_row = array();

        //已经关注的
        $follow_rows = $this->momentsTagFollowModel->find(array('user_id'=>$user_id));
        $tag_ids     = array_column_unique($follow_rows,'tag_id');
        if( $tag_ids ){
            $column_row['tag_id:NOT IN'] = $tag_ids;
        }
        $data = Moments_TagModel::getInstance()->getLists($column_row, $sort,$page,$rows);
        
        foreach ($data['items'] as $key => $row) {
            $data['items'][$key]['is_follow']     = false;
            $data['items'][$key]['follow_id']     = 0;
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
        if( i('user_id') ){
            $user_id = i('user_id');
        }
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $column_row['user_id'] = $user_id;

        $data = $this->momentsTagFollowModel->getLists($column_row, $sort, $page, $rows);
        $tag_ids  = array_column_unique($data['items'],'tag_id');
        $tag_rows = Moments_TagModel::getInstance()->get( $tag_ids );

        foreach ($data['items'] as $key => $row) {
            $data['items'][$key]['tag_name'] = $tag_rows[$row['tag_id']]['tag_name'];
            $data['items'][$key]['tag_album'] = $tag_rows[$row['tag_id']]['tag_album'];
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
        $data['tag_id']                  = i('tag_id')            ; // 标签      
      
        $follow_id = $this->momentsTagFollowModel->add($data, true);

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
        
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsTagFollowModel->get($follow_id_row), 'user_id'))
        {
            $flag = $this->momentsTagFollowModel->remove($follow_id_row);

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
