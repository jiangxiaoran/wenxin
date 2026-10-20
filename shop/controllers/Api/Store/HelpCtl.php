<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 网站初始化内容设置控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-21, Javi
 * @request int $help_id ID
 */
class Api_Store_HelpCtl extends Api_Controller
{
    /* @var $storeHelpModel Article_BaseModel */
    public $storeHelpModel = null;
   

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

        $this->storeHelpModel = Store_HelpModel::getInstance();

        $this->model = $this->storeHelpModel;
    }

    /**
     * 网站初始化内容设置首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 网站初始化内容设置管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 网站初始化内容设置列表数据
     *
     * @access public
     */
    public function lists()
    {
       

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        //$sort = grid_sort();
        $sort = array("help_sort"=>"ASC");
        $column_row = array();

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $data = $this->storeHelpModel->getLists($column_row, $sort, $page, $rows);


            $this->render('default', $data);
        }


    }

    /**
     * 读取网站初始化内容设置
     *
     * @access public
     */
    public function get()
    {
        $help_id = s('help_id'); //ID ","分割

        $rows = $this->storeHelpModel->get($help_id);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->render('default', $rows);
        }


    }

    /**
     * 添加网站初始化内容设置
     *
     * @access public
     */
    public function add()
    {
        $data['help_title']          = s('help_title')              ; // 标题
        $data['help_info']        = s('help_info')            ; // 文章内容(HTML)
        $data['help_url']            = s('help_url')                ; // 调用网址:默认为本页面构造的网址
        $data['help_sort']           = i('help_sort')               ; // 排序
        $data['page_show']           = i('page_show')               ; // 
        $data['update_time']         = date('Y-m-d H:i:s',time())      ; // 添加世间

  

        $this->storeHelpModel->sql->startTransactionDb();

        $help_id = $this->storeHelpModel->add($data);

        if ($help_id && $this->storeHelpModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->storeHelpModel->sql->rollBackDb();

            $msg = __('操作失败');
            $status = 250;
        }

        $data['help_id'] = $help_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除网站初始化内容设置
     *
     * @access public
     */
    public function remove()
    {
        $help_id = i('help_id'); //ID ","分割

        if (true || Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->storeHelpModel->remove($help_id);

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
        $data['help_id'] = i('help_id');
        $data['help_title']          = s('help_title')              ; // 标题
        $data['help_info']        = s('help_info')            ; // 文章内容(HTML)
        $data['help_url']            = s('help_url')                ; // 调用网址:默认为本页面构造的网址
        $data['help_sort']           = i('help_sort')               ; // 排序
        $data['page_show']           = i('page_show')               ; //
        $data['update_time']         = date('Y-m-d H:i:s',time())      ; // 添加世间


        $help_id = $data['help_id'];

        $data_rs = $data;
        unset( $data['help_id'] );
        $row = $this->storeHelpModel->getOne($help_id);

        //作者权限检测
        if (Zero_Api_Controller::getPlantformRole() )
        {   
           
            $flag = $this->storeHelpModel->edit($help_id,$data);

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
            var_dump(2);die;
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }

}