<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Help_BaseCtl extends CateringAdminController
{
    /* @var $helpModel HelpModel */
    public $helpModel = null;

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
        $this->helpModel = Catering_Help_BaseModel::getInstance();
    }

    /**
     * 网站初始化内容设置首页
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 网站初始化内容设置管理界面
     * @access public
     */
    public function manage()
    {
        $categoryLists = Catering_Help_CategoryModel::getInstance()->find();
        $data['category'] = $categoryLists;
        $this->render('manage',$data);
    }

    /**
     * 网站初始化内容设置列表数据
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort['help_sort'] = 'ASC';
        $column_row = array();
        $data = $this->helpModel->getLists($column_row, [], $page, $rows);
        if($data['items']){
            $categoryIds = array_column($data['items'],'category_id');
            $categoryLists = Catering_Help_CategoryModel::getInstance()->get($categoryIds);
            foreach ($data['items'] as $key => $item ){
                if($categoryLists[$item['category_id']]){
                    $data['items'][$key]['category_name'] = $categoryLists[$item['category_id']]['category_name'];
                }
            }
        }


        $this->render('default', $data);

    }

    /**
     * 读取网站初始化内容设置
     * @access public
     */
    public function get()
    {
        $help_id = s('help_id'); //ID ","分割
        $rows = $this->helpModel->get($help_id);
        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->render('default', $rows);
        }
    }

    /**
     * 添加网站初始化内容设置
     * @access public
     */
    public function add()
    {
        $data['help_title']           = s('help_title')               ; // 文章别名slug
        $data['category_id']         = i('category_id')                ; // 所属分类
        $data['help_type']           = i('help_type')               ; // 文章类型:1-文章;2-公告
        $data['help_sort']           = i('help_sort')               ; // 排序
        $data['help_status']         = i('help_status')             ; // 状态(BOOL):1-启用; 2-关闭
        $data['help_time']           = date('Y-m-d H:i:s',time())      ; // 添加世间
        $data['help_image']          = s('help_image')              ; // 文章图片
        $data['help_content']        = s('help_content')              ; // 文章图片
        $user_id                        = Zero_Perm::getUserId()                    ; // 文章作者
        $data['user_id']                = $user_id                   ; // 文章作者

        $this->helpModel->sql->startTransactionDb();
        $help_id = $this->helpModel->add($data, $user_id);
        if ($help_id && $this->helpModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->helpModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }
        $data['help_id'] = $help_id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除网站初始化内容设置
     * @access public
     */
    public function remove()
    {
        $help_id = i('help_id'); //ID ","分割
        if ( Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->helpModel->remove($help_id);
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
        $data['help_id'][] = $help_id;
        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改网站初始化内容设置
     *
     * @access public
     */
    public function edit()
    {
        $data['help_id']             = i('help_id')                 ; // ID
        $data['help_title']           = s('help_title')               ; // 文章别名slug
        $data['help_content']        = s('help_content')            ; // 文章内容(HTML)
        $data['category_id']         = i('category_id')                ; // 所属分类
        $data['help_type']           = i('help_type')               ; // 文章类型:1-文章;2-公告
        $data['help_sort']           = i('help_sort')               ; // 排序
        $data['help_status']         = i('help_status')             ; // 状态(BOOL):1-启用; 2-关闭
        $data['help_image']          = s('help_image')              ; // 文章图片
        $help_id = $data['help_id'];
        $data_rs = $data;
        unset($data['help_id']);
        $flag = $this->helpModel->edit($help_id, $data);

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

    /**
     * 修改，单一字段。
     * @access public
     * @param bool $render
     */
    public function enable($render = false)
    {
        $enable_name = s('enable_name');
        $help_id = s('help_id');
        //权限判断
        $user_id = Zero_Perm::getUserId();
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->helpModel->get($help_id), 'user_id'))
        {
            parent::enable(true);
        }
    }
    public function setStatus()
    {
        $data['help_id']             = i('help_id')                 ; // ID
        $data['help_status']         = i('help_status')             ; // 状态(BOOL):1-启用; 2-关闭
        $help_id = $data['help_id'];
        $data_rs = $data;
        unset($data['help_id']);
        $flag = $this->helpModel->edit($help_id, $data);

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
