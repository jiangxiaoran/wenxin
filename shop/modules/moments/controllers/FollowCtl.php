<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class FollowCtl extends MomentsController
{
    /* @var $momentsFollowModel Moments_FollowModel */
    public $momentsFollowModel = null;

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

        //$this->momentsFollowModel = new Moments_FollowModel();
        $this->momentsFollowModel = Moments_FollowModel::getInstance();
        
        $this->model = $this->momentsFollowModel;
    }

    /**
     * 关注首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 关注管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 关注列表数据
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
        
        $data = $this->momentsFollowModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取关注
     * 
     * @access public
     */
    public function get()
    {
        $follow_id_row = i('follow_id'); //ID

        $rows = $this->momentsFollowModel->get($follow_id_row);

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
        $followed_row = $this->momentsFollowModel->find(array('user_id'=>$user_id));
        $up_user_ids = array_column($followed_row,'up_user_id');
        $column_row['user_id:NOT IN'] = array_merge(array($user_id),$up_user_ids);
        if( !$column_row['user_id:NOT IN'] ){
            unset($column_row['user_id:NOT IN']);
        }

        $sort = array('fans_count' => 'desc');
        $column_row["user_id:>"] = 0 ;
        $Moments_AnalyticsModel = Moments_AnalyticsModel::getInstance();
        $data = $Moments_AnalyticsModel->getLists($column_row, $sort,$page,$rows);
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );
        // 默认头像
        $default_user_avatar = Base_ConfigModel::getConfig("default_user_avatar") ;
        $Moments_BaseModel = Moments_BaseModel::getInstance();
        $userids =  array_column($data['items'], 'user_id');
        $all_user_rows = User_InfoModel::getInstance()->getUser( $userids );
        foreach ($data['items'] as $key => $val) {
            if(!isset($all_user_rows[$val['user_id']])){
               unset($data['items'][$key]);
               continue ;
            }
            $userinfos = $all_user_rows[$val['user_id']] ;
            $data['items'][$key]['user_avatar']   = $userinfos['user_avatar'];
            if($data['items'][$key]['user_avatar']){
            }else{
               $data['items'][$key]['user_avatar'] = $default_user_avatar ;
            }
            $data['items'][$key]['user_nickname'] = $userinfos['user_nickname'];
            if($data['items'][$key]['user_nickname']){
            }else{
                $data['items'][$key]['user_nickname'] = $userinfos['user_account'];
            }
            $data['items'][$key]['is_follow']     = $this->momentsFollowModel->isFollow($val['user_id'],$user_id);
            $data['items'][$key]['follow_id']     = $data['items'][$key]['is_follow'];

            $moments = $Moments_BaseModel->getLists(array('user_id'=>$val['user_id']),array('moments_time'=>'desc'),1,5);
            $data['items'][$key]['moments'] = $moments['items'];
        }
        if($data['items']){
          $data['items'] = array_values( $data['items']);
        }
         
       
        $this->render('default', $data);
    }

    /**
     * 用户关注
     * 
     * @access public
     */
    public function userFollow(){
        $user_id = Zero_Perm::getUserId();

        if( i('user_id') ){
            $user_id = i('user_id');
        }
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数
        $sort = grid_sort();
        $column_row = array();

        $column_row['user_id'] = $user_id;

        $data = $this->momentsFollowModel->getLists($column_row, $sort, $page, $rows);
        $up_user_ids = array_column($data['items'],'up_user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $up_user_ids );
        foreach ($data['items'] as $key => $val) {
            $data['items'][$key]['user_avatar']   = $user_rows[$val['up_user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$val['up_user_id']]['user_nickname'];
            $data['items'][$key]['is_follow']     = true;
        }

        $this->render('default', $data);
    }

     /**
     * 用户粉丝
     * 
     * @access public
     */
    public function fans(){
        $user_id = Zero_Perm::getUserId();

        if( i('user_id') ){
            $user_id = i('user_id');
        }
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 5); //每页记录条数

        $sort    = grid_sort();
        $column_row = array();

        //已经关注的
        $data = $this->momentsFollowModel->lists(array('up_user_id'=>$user_id));
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );
        
        $Moments_BaseModel = Moments_BaseModel::getInstance();

        foreach ($data['items'] as $key => $val) {
            $data['items'][$key]['user_avatar']   = $user_rows[$val['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$val['user_id']]['user_nickname'];
            $data['items'][$key]['is_follow']     = $this->momentsFollowModel->isFollow($val['user_id'],$user_id);
            $moments = $Moments_BaseModel->getLists(array('user_id'=>$val['user_id']),array('moments_time'=>'desc'),1,5);
            $data['items'][$key]['moments'] = $moments['items'];
        }
        $this->render('default', $data);
    }

    /**
     * 添加关注
     *
     * @access public
     */
    public function add()
    {   
        $user_id = Zero_Perm::getUserId();
        
        $data['user_id']                   = $user_id                 ; // 会员ID             
        $data['up_user_id']                = i('up_user_id')          ; // up主      

        $up_user_id = $data['up_user_id'];

        $follow_id = $this->momentsFollowModel->add($data, true);

        if ($follow_id)
        {
            Moments_AnalyticsModel::getInstance()->edit($user_id,array('follow_count'=>1),true);
            Moments_AnalyticsModel::getInstance()->edit($data['up_user_id'],array('fans_count'=>1),true);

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
     * 删除关注
     *
     * @access public
     */
    public function remove()
    {
        $follow_id_row = i('follow_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();
       
        if ( Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsFollowModel->get($follow_id_row), 'user_id'))
        {

            $flag = $this->momentsFollowModel->remove($follow_id_row);
            
            if ($flag !== false)
            {   
                Moments_AnalyticsModel::getInstance()->edit($user_id,array('follow_count'=>-1),true);
                Moments_AnalyticsModel::getInstance()->edit($rows[$follow_id_row]['up_user_id'],array('fans_count'=>-1),true);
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
