<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 文章分类控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-21, Javi
 * @request int $category_id 分类id
 * @request string $category_name 分类名称
 * @request string $category_alias 分类别名
 * @request int $category_parent_id
 * @request string $category_image_url
 * @request string $category_keywords 分类关键词
 * @request string $category_desc 分类描述
 * @request int $category_count 分类内容数量
 * @request string $category_template 分类模板
 */
class Api_Article_CategoryCtl extends Api_Controller
{
    /* @var $articleCategoryModel Article_CategoryModel */
    public $articleCategoryModel = null;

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

        //$this->articleCategoryModel = new Article_CategoryModel();
        $this->articleCategoryModel = Article_CategoryModel::getInstance();

        $this->model = $this->articleCategoryModel;
    }

    /**
     * 文章分类首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 文章分类管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 文章分类列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $column_sort = grid_sort();

        $sort = array();
        $sort["category_order"] = "ASC";

        $column_row = array();
        
        if ($category_name = trim(request_string('category_name', s('search_key'))))
        {
            $column_row['category_name:LIKE'] =  '%' . $category_name . '%';
        }
        // $column_row['category_parent_id'] =  0;
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {

            $data = $this->articleCategoryModel->getLists($column_row, $sort, $page, $rows);

            $this->render('default', $data);

        }
        else
        {
            throw new Zero_Exception_Db(__('必须为平台权限!'));
        }


    }

    public function tree()
    {

        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);
        $rows = i('rows', 500);
        $sort = grid_sort();

        $parent_id = i('nodeid', 0);
        $store_product_cat_level = i('n_level', 0);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole() )
        {

            $data['items']           = $this->articleCategoryModel->getArticleCategoryByParentId($parent_id, true, $store_product_cat_level);

            $this->render('default', $data);

        }
        else
        {
            throw new Zero_Exception_Db(__('必须为平台权限!'));
        }

        //$data = $this->baseDistrictModel->getLists(array(), $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取文章分类
     *
     * @access public
     */
    public function get()
    {
        $category_id_str = s('category_id'); //分类id ","分割
        $category_id_row = explode(',', $category_id_str);

        $rows = $this->articleCategoryModel->get($category_id_row);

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
     * 添加文章分类
     *
     * @access public
     */
    public function add()
    {
        $data['category_id']            = i('category_id')                ; // 分类id
        $data['category_name']          = s('category_name')              ; // 分类名称
        $data['category_alias']         = s('category_alias')             ; // 分类别名
        $data['category_parent_id']     = i('category_parent_id')         ; //
        $data['category_image_url']     = s('category_image_url')         ; //
        $data['category_keywords']      = s('category_keywords')          ; // 分类关键词
        $data['category_desc']          = s('category_desc')              ; // 分类描述
        $data['category_count']         = i('category_count')             ; // 分类内容数量
        $data['category_template']      = s('category_template')          ; // 分类模板
        $data['category_order']         = i('category_order')          ; // 分类排序

        unset($data['category_id']);

        $category_id = $this->articleCategoryModel->add($data, true);

        if ($category_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['category_id'] = $category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除文章分类
     *
     * @access public
     */
    public function remove()
    {
        $category_id = i('category_id'); //分类id ","分割

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->articleCategoryModel->removeCategory($category_id);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $article_ids = Article_BaseModel::getInstance()->findKey(array('category_id' => $category_id));
                $msg = "该分类下的文章未删除完全" . implode(',', $article_ids) . "或该分类下还有其他分类";
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['category_id'][] = $category_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改文章分类
     *
     * @access public
     */
    public function edit()
    {
        $data['category_id']            = i('category_id')                ; // 分类id
        $data['category_name']          = s('category_name')              ; // 分类名称
        $data['category_alias']         = s('category_alias')             ; // 分类别名
        $data['category_parent_id']     = i('category_parent_id')         ; //
        $data['category_image_url']     = s('category_image_url')         ; //
        $data['category_keywords']      = s('category_keywords')          ; // 分类关键词
        $data['category_desc']          = s('category_desc')              ; // 分类描述
        $data['category_count']         = i('category_count')             ; // 分类内容数量
        $data['category_template']      = s('category_template')          ; // 分类模板
        $data['category_order']         = i('category_order')          ; // 分类排序

        $category_id = $data['category_id'];
        $data_rs = $data;
        unset($data['category_id']);

        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->articleCategoryModel->edit($category_id, $data);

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