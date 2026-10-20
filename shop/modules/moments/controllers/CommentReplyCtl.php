<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class CommentReplyCtl extends MomentsController
{
    /* @var $momentsCommentReplyModel Moments_CommentReplyModel */
    public $momentsCommentReplyModel = null;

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

        
        //$this->momentsCommentReplyModel = new Moments_CommentReplyModel();
        $this->momentsCommentReplyModel = Moments_CommentReplyModel::getInstance();
        
        $this->model = $this->momentsCommentReplyModel;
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

        if( $comment_id = i('comment_id') ){
            $column_row['comment_id'] = $comment_id;
        }

        if( $comment_reply_id = i('comment_reply_id') ){
            $column_row['comment_reply_id:!='] = $comment_reply_id;
        }

        $sort = array('comment_reply_time' => 'desc');
        $data = $this->momentsCommentReplyModel->getLists($column_row, $sort, $page, $rows);
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );
        foreach ($data['items'] as $key => $value) {
            $data['items'][$key]['user_avatar']   = $user_rows[$value['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$value['user_id']]['user_nickname'];
        }

        $this->render('default', $data);
    }

    /**
     * 读取评论
     * 
     * @access public
     */
    public function get()
    {
        $comment_reply_id_row = i('comment_reply_id'); //ID

        $rows = $this->momentsCommentReplyModel->get($comment_reply_id_row);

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

   
    public function add($comment_id, $comment_reply_content, $is_admin = false){
        $comment_id = i('comment_id');
        $comment_reply_parent_id = i('comment_reply_parent_id');
        $comment_reply_content = s('comment_reply_content');

        $Moments_CommentModel = Moments_CommentModel::getInstance();
        if( $comment_id ){
            $comment_row = $Moments_CommentModel->getOne($comment_id);
            $user_id_to =  $comment_row['user_id'];
        }

        if( $comment_reply_parent_id ){
            $reply_row   = $this->momentsCommentReplyModel->getOne( $comment_reply_parent_id );
            $user_id_to = $reply_row['user_id'];
        }
       
        $user_row = Zero_Perm::getUserRow();
        $user_to_row = User_InfoModel::getInstance()->getUserOne( $user_id_to );

        $data = array();
        if ($user_row){
            $data['comment_id']             = $comment_id                 ; // 评论id
            $data['user_id']                = $user_row['user_id']        ; // 评论id
            $data['user_name']              = $user_row['user_nickname']  ; // 买家评论者姓名
            $data['user_id_to']             = $user_to_row['user_id']     ; // 回复用户
            $data['user_name_to']           = $user_to_row['user_nickname']           ; // 回复用户名称
            $data['comment_reply_content']  = $comment_reply_content      ; // 评论回复内容
            $data['comment_reply_time']     = get_datetime()              ; // 评论回复时间
            $data['comment_reply_enable']   = 0       ; // 允许显示
           
            $comment_reply_id = $this->momentsCommentReplyModel->add($data);
            if ($comment_reply_id !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        $data['comment_reply_id'] = $comment_reply_id;
        $this->render('default', $data, $msg, $status);
    }
    /**
     * 删除评论
     *
     * @access public
     */
    public function remove()
    {
        $comment_reply_id_row = i('comment_reply_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCommentReplyModel->get($comment_reply_id_row), 'user_id'))
        {
            $flag = $this->momentsCommentReplyModel->remove($comment_reply_id_row);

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

        $data['comment_reply_id'] = $comment_reply_id_row;

        $this->render('default', $data, $msg, $status);
    }

}
