<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class CommentCtl extends MomentsController
{
    /* @var $momentsCommentModel Moments_CommentModel */
    public $momentsCommentModel = null;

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

        //$this->momentsCommentModel = new Moments_CommentModel();
        $this->momentsCommentModel = Moments_CommentModel::getInstance();
        
        $this->model = $this->momentsCommentModel;
    }

    /**
     * 评论首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 评论管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 评论列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        //权限判断
        if( $mements_id = i('moments_id') ){
            $column_row['moments_id'] = $mements_id;
        }
        $column_row['comment_is_reply'] = 0;
        if( $comment_id = i('comment_id') ){
            $column_row['comment_id:!'] = $comment_id;
        }
        $sort = array('comment_time' => 'desc');

        if( $comment_parent_id = i('comment_parent_id') ){
            $column_row['comment_parent_id'] = $comment_parent_id;
            $column_row['comment_is_reply'] = 1;
            $sort = array('comment_time' => 'asc');
        }

        if($comment_top_id = i('comment_top_id')){
            $column_row['comment_top_id'] = $comment_top_id;
        }
        $data = $this->momentsCommentModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = $this->fixItemsData($data['items']);
        foreach ($data['items'] as $key => $value) {
            $moments_comment_reply_rows =  $this->momentsCommentModel->getLists(array('comment_top_id'=>$value['comment_id']),array('comment_time'=>'asc'),1,5);
            $data['items'][$key]['moments_comment_reply'] = $moments_comment_reply_rows;
            $data['items'][$key]['moments_comment_reply']['items'] = $this->fixItemsData( $moments_comment_reply_rows['items'] );
            $data['items'][$key]['moments_comment_reply_count'] = $this->momentsCommentModel->getCountByWhere(array('comment_top_id'=>$value['comment_id']));
        }
        $this->render('default', $data);
    }

    /**
     * 评论回复列表
     * 
     * @access public
     */
    public function reply()
    {
        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row = array();
        if( $mements_id = i('moments_id') ){
            $column_row['moments_id'] = $mements_id;
        }
        if( $comment_parent_id = i('comment_parent_id') ){
            $column_row['comment_parent_id'] = $comment_parent_id;
        }
        $column_row['comment_is_reply'] = 1;
        $sort['comment_time'] = 'asc';
        $data = $this->momentsCommentModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = $this->fixItemsData($data['items']);

        $this->render('default', $data);
    }


    /**
     * 处理数据
     *
     * @param  array $items 
     * @return array $data 返回内容
     * @access public
     */
    public function fixItemsData( $items ){
        $user_id_row = array_column($items, 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );

        $to_user_id_row = array_column($items, 'to_user_id');
        $to_user_rows = User_InfoModel::getInstance()->getUser( $to_user_id_row );
        $Moments_CommentLikeModel  = Moments_CommentLikeModel::getInstance();
        foreach ($items as $key => $value) {
            $items[$key]['user_avatar']   = $user_rows[$value['user_id']]['user_avatar'];
            $items[$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
            $items[$key]['comment_time']  = $this->formatTime($value['comment_time']);
            $items[$key]['is_like']       = $Moments_CommentLikeModel->isLike($value['comment_id'],Zero_Perm::getUserId());
            $items[$key]['to_user_avatar']   = $to_user_rows[$value['to_user_id']]['user_avatar'];
            $items[$key]['to_user_nickname'] = $to_user_rows[$value['to_user_id']]['user_nickname'];
        }

        return $items;
    }


    /**
     * 读取评论
     * 
     * @access public
     */
    public function get()
    {
        $comment_id_row = i('comment_id'); //ID
        $rows = $this->momentsCommentModel->get($comment_id_row);
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            $user_id = Zero_Perm::getUserId();
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        $this->render('default', $rows);
    }

    /**
     * 添加评论
     *
     * @access public
     */
    public function add()
    {
        $data['moments_id']             = i('moments_id')                 ; // 原帖ID  
        $data['comment_parent_id']      = i('comment_parent_id')          ; //
        $data['comment_content']        = s('comment_content')            ; // 评论内容         
        $data['comment_time']           = get_datetime()                  ; // 添加时间
        unset($data['comment_id']);

        $moments = Moments_BaseModel::getInstance()->getOne($data['moments_id']);
        if(!$moments){
            throw new Exception("动态不存在或已删除");
        }
        $data['to_user_id'] = $moments['user_id'];

        if( $data['comment_parent_id'] ){
            $data['comment_is_reply'] = 1;
            $comment_row = $this->momentsCommentModel->getOne( $data['comment_parent_id'] );
            if(!$comment_row['comment_top_id']){
                //直接对评论进行回复
                $data['comment_top_id'] = $data['comment_parent_id'];
            }else{
                //对别人的回复进行回复
                $data['comment_top_id'] = $comment_row['comment_top_id'];
            }
            $data['to_user_id'] = $comment_row['user_id'];
        } else {
            $data['comment_is_reply'] = 0;
            $data['comment_top_id'] = 0;
        }

        $matche_row = array();
        //有违禁词
        if (Text_Filter::checkBanned($data['comment_content'], $matche_row))
        {
        }
        else
        {
            $msg    = __('含有违禁词');

            $status = 250;
            $this->render('default', array(), $msg, $status);
            return false;
        }

        $data['comment_content']           = Text_Filter::filterWords($data['comment_content']);  

        $user_id = Zero_Perm::getUserId();
      
        $user_row = User_InfoModel::getInstance()->getUserOne( $user_id );
        $data['user_id'] = $user_id;

        $rs_row = array();
        $this->momentsCommentModel->sql->startTransactionDb();
        $comment_id = $this->momentsCommentModel->add($data, true);
        check_rs($comment_id, $rs_row);

        $flag = Moments_BaseModel::getInstance()->edit($data['moments_id'],array('moments_comment_count'=>1),true);
        check_rs($flag, $rs_row);

        if ( is_ok($rs_row) && $this->momentsCommentModel->sql->commitDb())
        {   
            User_InfoModel::experience($user_id, Base_ConfigModel::getConfig('moments_comment_experience'), Base_UserLevelModel::EXP_TYPE_MOMENTS_COMMENT);

            $msg = __('操作成功');
            $status = 200;
        }
        else
        {   
            $this->momentsCommentModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['comment_id'] = $comment_id;
        $data['user_avatar']   = $user_row['user_avatar'];
        $data['user_nickname'] = $user_row['user_nickname'];

        if( $data['comment_parent_id'] ){
            $to_user_row = User_InfoModel::getInstance()->getUserOne( $comment_row['user_id'] );
            $data['to_user_nickname'] = $to_user_row['user_nickname'];
            $data['to_user_avatar']   = $to_user_row['user_avatar'];
        }


        $moments_comment_reply_rows =  $this->momentsCommentModel->getLists(array('comment_parent_id'=>$comment_id));
        $data['moments_comment_reply'] = $moments_comment_reply_rows;
       
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除评论
     *
     * @access public
     */
    public function remove()
    {
        $comment_id_row = i('comment_id'); //ID
        //权限判断
        $user_id = Zero_Perm::getUserId();
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCommentModel->get($comment_id_row), 'user_id'))
        {
            $flag = $this->momentsCommentModel->remove($comment_id_row);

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

        $data['comment_id'] = $comment_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改评论
     *
     * @access public
     */
    public function edit()
    {
        $data['comment_id']             = i('comment_id')                 ; // ID                     
        $data['comment_content']        = s('comment_content')            ; // 评论内容        
        $data['comment_time']           = get_datetime()                  ; // 添加时间        


        $matche_row = array();
        //有违禁词
        if (Text_Filter::checkBanned($data['comment_content'], $matche_row))
        {
        }
        else
        {
            $msg    = __('含有违禁词');

            $status = 250;
            $this->render('default', array(), $msg, $status);
            return false;
        }
        $data['comment_content']           = Text_Filter::filterWords($data['comment_content']);  
        $comment_id = $data['comment_id'];
        $data_rs = $data;
        unset($data['comment_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCommentModel->get($comment_id), 'user_id'))
        {
            $flag = $this->momentsCommentModel->edit($comment_id, $data);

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
