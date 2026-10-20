<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */
class CommentLikeCtl extends MomentsController
{
    /* @var $momentsCommentLikeModel Moments_CommentLikeModel */
    public $momentsCommentLikeModel = null;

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

        //$this->momentsCommentLikeModel = new Moments_CommentLikeModel();
        $this->momentsCommentLikeModel = Moments_CommentLikeModel::getInstance();
        
        $this->model = $this->momentsCommentLikeModel;
    }



    /**
     * 点赞列表数据
     * 
     * @access public
     */
    public function lists()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
    
        if( $user_id = Zero_Perm::getUserId() ){
            $column_row['user_id'] = $user_id;
        }

        $data = $this->momentsCommentLikeModel->getLists($column_row, $sort, $page, $rows);
        

        $this->render('default', $data);
    }

    /**
     * 读取点赞
     * 
     * @access public
     */
    public function get()
    {
        $like_id = i('like_id'); //ID

        $rows = $this->momentsCommentLikeModel->get($like_id);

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
     * 添加点赞
     *
     * @access public
     */
    public function add()
    {
        $data['like_id']             = i('like_id')                ; // ID              
        $data['user_id']             = i('user_id')                      ; // 会员ID          
        $data['comment_id']          = i('comment_id')                   ; // 原帖ID                  
        $data['like_time']           = get_datetime()                    ; // 添加时间        

        unset($data['like_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;
        
        $like_id = $this->momentsCommentLikeModel->add($data, true);
       
        if ( $like_id !== false )
        {   
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {   
            $msg = __('操作失败');
            $status = 250;
        }

        $data['like_id'] = $like_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除点赞
     *
     * @access public
     */
    public function remove()
    {
        $like_id = i('like_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (true || Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCommentLikeModel->get($like_id), 'user_id'))
        {   

            $flag = $this->momentsCommentLikeModel->remove($like_id);

            if ( $flag !== false )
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

        $data['like_id'] = $like_id;

        $this->render('default', $data, $msg, $status);
    }
}
