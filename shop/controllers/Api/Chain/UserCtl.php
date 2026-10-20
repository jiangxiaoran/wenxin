<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店用户控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @request int $chain_user_id 门店用户id
 * @request int $user_id 会员ID
 * @request int $chain_id 所属门店
 * @request int $store_id 店铺ID
 */
class Api_Chain_UserCtl extends Api_Controller
{
    /* @var $chainUserModel Chain_UserModel */
    public $chainUserModel = null;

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

        //$this->chainUserModel = new Chain_UserModel();
        $this->chainUserModel = Chain_UserModel::getInstance();
        
        $this->model = $this->chainUserModel;
    }

    /**
     * 门店用户首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 门店用户管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 门店用户列表数据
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
    

        $data = $this->chainUserModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取门店用户
     * 
     * @access public
     */
    public function get()
    {
        $chain_user_id_row = id('chain_user_id'); //门店用户id

        $rows = $this->chainUserModel->get($chain_user_id_row);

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
     * 添加门店用户
     *
     * @access public
     */
    public function add()
    {
        $data['chain_user_id']          = i('chain_user_id')              ; // 门店用户id      
        $data['user_id']                = i('user_id')                    ; // 会员ID          
        $data['chain_id']               = i('chain_id')                   ; // 所属门店        
        $data['store_id']               = i('store_id')                   ; // 店铺ID          

        unset($data['chain_user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $chain_user_id = $this->chainUserModel->add($data, true);

        if ($chain_user_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['chain_user_id'] = $chain_user_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除门店用户
     *
     * @access public
     */
    public function remove()
    {
        $chain_user_id_row = id('chain_user_id'); //门店用户id

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->chainUserModel->get($chain_user_id_row), 'user_id'))
        {
            $flag = $this->chainUserModel->remove($chain_user_id_row);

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

        $data['chain_user_id'] = $chain_user_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改门店用户
     *
     * @access public
     */
    public function edit()
    {
        $data['chain_user_id']          = i('chain_user_id')              ; // 门店用户id      
        $data['user_id']                = i('user_id')                    ; // 会员ID          
        $data['chain_id']               = i('chain_id')                   ; // 所属门店        
        $data['store_id']               = i('store_id')                   ; // 店铺ID          


        $chain_user_id = $data['chain_user_id'];
        $data_rs = $data;
        unset($data['chain_user_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->chainUserModel->get($chain_user_id), 'user_id'))
        {
            $flag = $this->chainUserModel->edit($chain_user_id, $data);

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
