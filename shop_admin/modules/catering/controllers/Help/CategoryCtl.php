<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Help_CategoryCtl extends CateringAdminController
{

    public $helpCategoryModel = null;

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
        $this->helpCategoryModel = Catering_Help_CategoryModel::getInstance();
    }

    /**
     * 帮助分类首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 帮助分类管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 帮助分类列表数据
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

        if ($category_name = trim(request_string('category_name', s('search_key'))))
        {
            $column_row['category_name:LIKE'] =  '%' . $category_name . '%';
        }
        $column_row['category_parent_id'] =  0;
        $data = $this->helpCategoryModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);


    }


    /**
     * 读取帮助分类
     *
     * @access public
     */
    public function get()
    {
        $category_id_str = s('category_id'); //分类id ","分割
        $category_id_row = explode(',', $category_id_str);

        $rows = $this->helpCategoryModel->get($category_id_row);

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
     * 添加帮助分类
     *
     * @access public
     */
    public function add()
    {
        $data['category_id']            = i('category_id')                ; // 分类id
        $data['category_name']          = s('category_name')              ; // 分类名称
        $data['category_parent_id']     = i('category_parent_id')         ; //
        $data['category_image_url']     = s('category_image_url')         ; //

        unset($data['category_id']);

        $category_id = $this->helpCategoryModel->add($data, true);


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
     * 删除帮助分类
     *
     * @access public
     */
    public function remove()
    {
        $category_id = i('category_id'); //分类id ","分割

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->helpCategoryModel->remove($category_id);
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
     * 修改帮助分类
     *
     * @access public
     */
    public function edit()
    {
        $data['category_id']            = i('category_id')                ; // 分类id
        $data['category_name']          = s('category_name')              ; // 分类名称

        $data['category_image_url']     = s('category_image_url')         ; //

        $category_id = $data['category_id'];
        $data_rs = $data;
        unset($data['category_id']);

        $flag = $this->helpCategoryModel->edit($category_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }


}