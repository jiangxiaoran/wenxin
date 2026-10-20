<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 城市分站管理员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-21, Javi
 * @request int $subsite_user_id 分站管理员
 * @request int $subsite_id 分站编号
 * @request int $user_id 所属管理员
 */
class Api_Plantform_SubsiteUserCtl extends Api_Controller
{
    /* @var $plantformSubsiteUserModel Plantform_SubsiteUserModel */
    public $plantformSubsiteUserModel = null;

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

        //$this->plantformSubsiteUserModel = new Plantform_SubsiteUserModel();
        $this->plantformSubsiteUserModel = Plantform_SubsiteUserModel::getInstance();
        
        $this->model = $this->plantformSubsiteUserModel;
    }

    /**
     * 城市分站管理员列表数据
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
    

        $data = $this->plantformSubsiteUserModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取城市分站管理员
     * 
     * @access public
     */
    public function get()
    {
        $subsite_user_id_row = id('subsite_user_id'); //分站管理员

        $rows = $this->plantformSubsiteUserModel->get($subsite_user_id_row);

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
     * 添加城市分站管理员
     *
     * @access public
     */
    public function add()
    {
        $data['subsite_user_id']        = i('subsite_user_id')            ; // 分站管理员      
        $data['subsite_id']             = i('subsite_id')                 ; // 分站编号        
        $data['user_id']                = i('user_id')                    ; // 所属管理员      

        unset($data['subsite_user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $subsite_user_id = $this->plantformSubsiteUserModel->add($data, true);

        if ($subsite_user_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['subsite_user_id'] = $subsite_user_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除城市分站管理员
     *
     * @access public
     */
    public function remove()
    {
        $subsite_user_id_row = id('subsite_user_id'); //分站管理员

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformSubsiteUserModel->get($subsite_user_id_row), 'user_id'))
        {
            $flag = $this->plantformSubsiteUserModel->remove($subsite_user_id_row);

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

        $data['subsite_user_id'] = $subsite_user_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改城市分站管理员
     *
     * @access public
     */
    public function edit()
    {
        $data['subsite_user_id']        = i('subsite_user_id')            ; // 分站管理员      
        $data['subsite_id']             = i('subsite_id')                 ; // 分站编号        
        $data['user_id']                = i('user_id')                    ; // 所属管理员      


        $subsite_user_id = $data['subsite_user_id'];
        $data_rs = $data;
        unset($data['subsite_user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformSubsiteUserModel->get($subsite_user_id), 'user_id'))
        {
            $flag = $this->plantformSubsiteUserModel->edit($subsite_user_id, $data);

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
    
    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function enable($render = false)
    {
        $this->model = $this->plantformSubsiteUserModel;
        $subsite_user_id = s('subsite_user_id');
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformSubsiteUserModel->get($subsite_user_id), 'user_id'))
        {
            parent::enable($render);
        }
    }


    /**
     * 修改，单一字段。
     *
     * @access public
     */
    public function setSubsite()
    {
        $this->model     = $this->plantformSubsiteUserModel;
        $subsite_user_id = i('subsite_user_id');
        $subsite_id      = i('subsite_id');
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->plantformSubsiteUserModel->get($subsite_user_id), 'user_id'))
        {
            $flag = $this->plantformSubsiteUserModel->edit($subsite_user_id,['subsite_id'=>$subsite_id]);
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
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        $data = [];
        $this->render('default', $data, $msg, $status);
    }

}
