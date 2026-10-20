<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 权限 控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-05, Javi
 * @request int $rights_id 权限Id
 * @request string $rights_name 权限名称
 * @request int $rights_parent_id 权限父Id
 * @request string $rights_remark 备注
 * @request int $rights_order 排序
 */
class Rights_BaseCtl extends Zero_AppController
{
    /* @var $rightsBaseModel Rights_BaseModel */
    public $rightsBaseModel = null;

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

        //$this->rightsBaseModel = new Rights_BaseModel();
        $this->rightsBaseModel = Subsite_RightsBaseModel::getInstance();

        $this->model = $this->rightsBaseModel;
    }



    /**
     * 权限 首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 权限 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 权限 列表数据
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
        $user_id = Zero_Perm::getUserId();
//        $column_row['user_id'] = $user_id;

        $data = $this->rightsBaseModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取权限
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $rights_id_str = s('rights_id'); //权限Id ","分割
        $rights_id_row = explode(',', $rights_id_str);

        $rows = $this->rightsBaseModel->get($rights_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }

    /**
     * 添加权限
     *
     * @access public
     */
    public function add()
    {
//        $data['rights_id']              = i('rights_id')                  ; // 权限Id
        $data['rights_name']            = s('rights_name')                ; // 权限名称
        $data['rights_parent_id']       = i('rights_parent_id')           ; // 权限父Id
        $data['rights_remark']          = s('rights_remark')              ; // 备注
        $data['rights_order']           = i('rights_order')               ; // 排序

//        unset($data['rights_id']);

        //权限判断
//        $user_id = Zero_Perm::getUserId();
//        $data['user_id'] = $user_id;

        $rights_id = $this->rightsBaseModel->add($data, true);

        if ($rights_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['rights_id'] = $rights_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除权限
     *
     * @access public
     */
    public function remove()
    {
        $rights_id = i('rights_id'); //权限Id ","分割

        $flag = $this->rightsBaseModel->removeRights($rights_id);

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


        $data['rights_id'][] = $rights_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改权限
     *
     * @access public
     */
    public function edit()
    {
//        $data['rights_id']              = i('rights_id')                  ; // 权限Id
        $data['rights_name']            = s('rights_name')                ; // 权限名称
        $data['rights_parent_id']       = i('rights_parent_id')           ; // 权限父Id
        $data['rights_remark']          = s('rights_remark')              ; // 备注
        $data['rights_order']           = i('rights_order')               ; // 排序



//        $rights_id = $data['rights_id'];
        $data_rs = $data;
//        unset($data['rights_id']);

        //权限判断
//        $user_id = Zero_Perm::getUserId();

        if ($rights_id = i('rights_id'))
        {
            $flag = $this->rightsBaseModel->edit($rights_id, $data);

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
