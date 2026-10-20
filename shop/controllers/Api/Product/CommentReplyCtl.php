<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品评价回复控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-31, Javi
 * @request string $comment_reply_id 评论回复id
 * @request string $comment_id 评论id
 * @request int $user_id 评论id
 * @request string $user_name 买家评论者姓名
 * @request int $user_id_to 回复用户
 * @request string $user_name_to 回复用户名称
 * @request string $comment_reply_content 评论回复内容
 * @request string $comment_reply_time 评论回复时间
 * @request int $comment_reply_enable 允许显示
 * @request int $comment_reply_isadmin 管理员评价
 */
class Api_Product_CommentReplyCtl extends Api_Controller
{
    /* @var $productCommentReplyModel Product_CommentReplyModel */
    public $productCommentReplyModel = null;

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

        //$this->productCommentReplyModel = new Product_CommentReplyModel();
        $this->productCommentReplyModel = Product_CommentReplyModel::getInstance();

        $this->model = $this->productCommentReplyModel;
    }


    /**
     * 商品评价回复列表数据
     *
     * @access public
     */
    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $cond_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){

            $store_id = Zero_Perm::getSubsiteStore();
            $cond_row['store_id'] = $store_id;
        }


        $data = $this->productCommentReplyModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 某个商品评价回复
     *
     * @access public
     */
    public function listCommentReply(){

        $comment_id = i('comment_id');
        $rows = array();
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows = Product_CommentModel::getInstance()->getOne($comment_id);
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $column_row = array();
            $column_row['comment_id'] = $comment_id;

            if ($user_name_to = s('user_name_to', '')){
                $column_row['user_name_to:LIKE'] = '%' . trim($user_name_to) . '%';
            }

            if ($user_name = s('user_name', '')){
                $column_row['user_name:LIKE'] = '%' . trim($user_name) . '%';
            }

            if ($comment_reply_content = s('comment_reply_content', '')){
                $column_row['comment_reply_content:LIKE'] = '%' . trim($comment_reply_content) . '%';
            }



            $rows = $this->productCommentReplyModel->getLists($column_row);
        }


        $this->render('default', $rows);

    }

    /**
     * 添加商品评论商品评价回复
     *
     * @access public
     */
    public function add(){
       
        /* @var $Product_CommentReplyModel Product_CommentReplyModel*/
        $comment_id = i('comment_id', 0);
        $comment_reply_content = s('comment_reply_content', '');

        if ($comment_id && $comment_reply_content){
            //权限判断
            $store_id = Zero_Perm::getStoreId();
            $rows = Product_CommentModel::getInstance()->getOne($comment_id);


            if (!Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $Product_CommentReplyModel = Product_CommentReplyModel::getInstance();
                $flag = $Product_CommentReplyModel->addCommentReply($comment_id, $comment_reply_content, true);


                if ($flag) {
                    $msg = __('操作成功');
                    $status = 200;
                } else {
                    $msg = __('操作失败');
                    $status = 250;
                }

            } else {
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $this->render('default', array(), $msg, $status);

    }

    /**
     * 读取商品评价回复
     *
     * @access public
     */
    public function get()
    {
        $comment_reply_id_str = s('comment_reply_id'); //评论回复id ","分割
        $comment_reply_id_row = explode(',', $comment_reply_id_str);

        $rows = array();
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $rows = $this->productCommentReplyModel->get($comment_reply_id_row);
            $store_id = Zero_Perm::getStoreId();

            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }


    /**
     * 删除商品评价回复
     *
     * @access public
     */
    public function remove()
    {
        $comment_reply_id_str = s('comment_reply_id'); //评论回复id ","分割
        $comment_reply_id_row = explode(',', $comment_reply_id_str);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $comment_reply_row = $this->productCommentReplyModel->get($comment_reply_id_row);
        $rows = Product_CommentModel::getInstance()->getOne($comment_reply_row['comment_id']);
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $flag = $this->productCommentReplyModel->remove($comment_reply_id_row);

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

    /**
     * 修改商品评价回复
     *
     * @access public
     */
    public function edit()
    {
        $data['comment_reply_id']       = s('comment_reply_id')           ; // 评论回复id
        $data['comment_id']             = s('comment_id')                 ; // 评论id
        $data['user_id']                = i('user_id')                    ; // 评论id
        $data['user_name']              = s('user_name')                  ; // 买家评论者姓名
        $data['user_id_to']             = i('user_id_to')                 ; // 回复用户
        $data['user_name_to']           = s('user_name_to')               ; // 回复用户名称
        $data['comment_reply_content']  = s('comment_reply_content')      ; // 评论回复内容
        $data['comment_reply_time']     = s('comment_reply_time')         ; // 评论回复时间
        $data['comment_reply_enable']   = i('comment_reply_enable')       ; // 允许显示
        $data['comment_reply_isadmin']  = i('comment_reply_isadmin')      ; // 管理员评价


        $comment_reply_id = $data['comment_reply_id'];
        $data_rs = $data;
        unset($data['comment_reply_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $comment_reply_row = $this->productCommentReplyModel->getOne($comment_reply_id);
        $rows = Product_CommentModel::getInstance()->getOne($comment_reply_row['comment_id']);
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $flag = $this->productCommentReplyModel->edit($comment_reply_id, $data);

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


    public function enable()
    {
        $data['comment_reply_id']    = i('comment_reply_id');
        $data['comment_reply_enable'] = i('comment_reply_enable');

        $comment_reply_id = $data['comment_reply_id'];
        $user_id = Zero_Perm::getUserId();
        $row = $this->model->getOne($comment_reply_id);

        //权限判断
        //if (Zero_Api_Controller::getPlantformRole()/* || $row['user_id'] == $user_id*/)
        //{
            $flag = $this->model->edit($comment_reply_id, array('comment_reply_enable'=>$data['comment_reply_enable']));
        //}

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

        $this->render('default', $data, $msg, $status);
    }
}
