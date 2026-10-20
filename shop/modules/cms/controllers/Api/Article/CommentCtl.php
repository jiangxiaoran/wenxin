<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 文章评论控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-27, Javi
 * @request string $comment_id 评论Id
 * @request string $article_id 文章id
 * @request string $comment_user_ip 评论者的IP地址
 * @request int $comment_time 评论的日期和时间
 * @request string $comment_content 评论内容
 * @request int $comment_karma 评论的karma值
 * @request string $comment_approved 评论许可（0，1，或'spam'）
 * @request string $comment_agent 评论代理（浏览器，操作系统等）
 * @request string $comment_type 有意义的评论类型（pingback|trackback），常规评论类型时为空
 * @request string $comment_parent_id 
 * @request int $user_id 评论者登录后的用户编号（未登录则为0）
 */
class Api_Article_CommentCtl extends Api_Controller
{
    /* @var $articleCommentModel Article_CommentModel */
    public $articleCommentModel = null;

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

        //$this->articleCommentModel = new Article_CommentModel();
        $this->articleCommentModel = Article_CommentModel::getInstance();
        
        $this->model = $this->articleCommentModel;
    }

    /**
     * 文章评论首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 文章评论管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 文章评论列表数据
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
    

        $data = $this->articleCommentModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取文章评论
     * 
     * @access public
     */
    public function get()
    {
        $comment_id_row = id('comment_id'); //评论Id

        $rows = $this->articleCommentModel->get($comment_id_row);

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
     * 添加文章评论
     *
     * @access public
     */
    public function add()
    {
        $data['comment_id']             = s('comment_id')                 ; // 评论Id          
        $data['article_id']             = s('article_id')                 ; // 文章id          
        $data['comment_user_ip']        = s('comment_user_ip')            ; // 评论者的IP地址  
        $data['comment_time']           = i('comment_time')               ; // 评论的日期和时间
        $data['comment_content']        = s('comment_content')            ; // 评论内容        
        $data['comment_karma']          = i('comment_karma')              ; // 评论的karma值   
        $data['comment_approved']       = s('comment_approved')           ; // 评论许可（0，1，或'spam'） 
        $data['comment_agent']          = s('comment_agent')              ; // 评论代理（浏览器，操作系统等） 
        $data['comment_type']           = s('comment_type')               ; // 有意义的评论类型（pingback|trackback），常规评论类型时为空 
        $data['comment_parent_id']      = s('comment_parent_id')          ; //                 
        $data['user_id']                = i('user_id')                    ; // 评论者登录后的用户编号（未登录则为0） 

        unset($data['comment_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $comment_id = $this->articleCommentModel->add($data, true);

        if ($comment_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['comment_id'] = $comment_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除文章评论
     *
     * @access public
     */
    public function remove()
    {
        $comment_id_row = id('comment_id'); //评论Id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->articleCommentModel->get($comment_id_row), 'user_id'))
        {
            $flag = $this->articleCommentModel->remove($comment_id_row);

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
     * 修改文章评论
     *
     * @access public
     */
    public function edit()
    {
        $data['comment_id']             = s('comment_id')                 ; // 评论Id          
        $data['article_id']             = s('article_id')                 ; // 文章id          
        $data['comment_user_ip']        = s('comment_user_ip')            ; // 评论者的IP地址  
        $data['comment_time']           = i('comment_time')               ; // 评论的日期和时间
        $data['comment_content']        = s('comment_content')            ; // 评论内容        
        $data['comment_karma']          = i('comment_karma')              ; // 评论的karma值   
        $data['comment_approved']       = s('comment_approved')           ; // 评论许可（0，1，或'spam'） 
        $data['comment_agent']          = s('comment_agent')              ; // 评论代理（浏览器，操作系统等） 
        $data['comment_type']           = s('comment_type')               ; // 有意义的评论类型（pingback|trackback），常规评论类型时为空 
        $data['comment_parent_id']      = s('comment_parent_id')          ; //                 
        $data['user_id']                = i('user_id')                    ; // 评论者登录后的用户编号（未登录则为0） 


        $comment_id = $data['comment_id'];
        $data_rs = $data;
        unset($data['comment_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->articleCommentModel->get($comment_id), 'user_id'))
        {
            $flag = $this->articleCommentModel->edit($comment_id, $data);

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
