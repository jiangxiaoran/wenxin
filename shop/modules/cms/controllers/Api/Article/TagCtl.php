<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 文章标签控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-27, Javi
 * @request int $tag_id 分类id
 * @request string $tag_name 分类名称
 * @request int $category_parent_id 
 * @request string $category_image_url 
 * @request string $category_desc 分类描述
 * @request int $tag_count 分类内容数量
 */
class Api_Article_TagCtl extends Api_Controller
{
    /* @var $articleTagModel Article_TagModel */
    public $articleTagModel = null;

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

        //$this->articleTagModel = new Article_TagModel();
        $this->articleTagModel = Article_TagModel::getInstance();
        
        $this->model = $this->articleTagModel;
    }

    /**
     * 文章标签首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 文章标签管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
 * 文章标签列表数据
 *
 * @access public
 */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $tag_name = s('tag_name', '');

        $column_row = array();
        if ($tag_name) {
            $column_row['tag_name:like'] = '%' .  trim($tag_name) . '%';
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }
        $data = $this->articleTagModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 文章标签列表数据
     *
     * @access public
     */
    public function listsUserTag()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $tag_name = s('tag_name', '');

        $column_row = array();
        if ($tag_name) {
            $column_row['tag_name:like'] = '%' .  trim($tag_name) . '%';
        }

        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;

        $data = $this->articleTagModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取文章标签
     * 
     * @access public
     */
    public function get()
    {
        $tag_id_row = id('tag_id'); //分类id

        $rows = $this->articleTagModel->get($tag_id_row);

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
     * 添加文章标签
     *
     * @access public
     */
    public function add()
    {
        $data['tag_id']            = i('tag_id')                ; // 分类id          
        $data['tag_name']          = s('tag_name')              ; // 分类名称
        $data['tag_count']         = i('tag_count')             ; // 分类内容数量    

        unset($data['tag_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $tag_id = $this->articleTagModel->add($data, true);

        if ($tag_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['tag_id'] = $tag_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除文章标签
     *
     * @access public
     */
    public function remove()
    {
        $tag_id_row = id('tag_id'); //分类id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->articleTagModel->get($tag_id_row), 'user_id'))
        {
            $flag = $this->articleTagModel->remove($tag_id_row);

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

        $data['tag_id'] = $tag_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改文章标签
     *
     * @access public
     */
    public function edit()
    {
        $data['tag_id']            = i('tag_id')                ; // 分类id          
        $data['tag_name']          = s('tag_name')              ; // 分类名称
        $data['tag_count']         = i('tag_count')             ; // 分类内容数量    


        $tag_id = $data['tag_id'];
        $data_rs = $data;
        unset($data['tag_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->articleTagModel->get($tag_id), 'user_id'))
        {
            $flag = $this->articleTagModel->edit($tag_id, $data);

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
