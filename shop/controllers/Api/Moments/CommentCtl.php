<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 评论控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-25, Javi
 * @request int $commect_id ID
 * @request int $user_id 会员ID
 * @request int $moments_id 原帖ID
 * @request string $commect_content 评论内容
 * @request int $commect_state 状态(BOOL): 0-正常; 1-屏蔽
 * @request int $to_user_id 被回复的评论id，0为对动态信息进行评论
 * @request int $commect_like_count 是否点赞
 * @request string $commect_time 添加时间
 */
class Api_Moments_CommentCtl extends Api_Controller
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
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
    

        $data = $this->momentsCommentModel->getLists($column_row, $sort, $page, $rows);
        $user_id_row = array_column($data['items'], 'user_id');
        $user_rows = User_InfoModel::getInstance()->getUser( $user_id_row );

        foreach ($data['items'] as $key => $val ) {
            $data['items'][$key]['user_avatar']   = $user_rows[$val['user_id']]['user_avatar'];
            $data['items'][$key]['user_nickname'] = $user_rows[$val['user_id']]['user_nickname'];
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
        $commect_id_row = id('commect_id'); //ID

        $rows = $this->momentsCommentModel->get($commect_id_row);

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
     * 删除
     *
     * @access public
     */
    public function remove()
    {
        $comment_id = id('comment_id'); //ID

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->momentsCommentModel->get($comment_id), 'user_id'))
        {
            $flag = $this->momentsCommentModel->remove($comment_id);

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

        $data['comment_id'] = $comment_id;

        $this->render('default', $data, $msg, $status);
    }


}
