<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 权限组控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-05, Javi
 * @request int $rights_group_id 权限组id
 * @request string $rights_group_name 权限组名称
 * @request string $rights_group_rights_ids 权限列表(DOT)
 * @request string $rights_group_rights_data 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
 * @request string $rights_group_add_time 创建时间
 */
class Rights_GroupCtl extends AdminController
{
    /* @var $rightsGroupModel Rights_GroupModel */
    public $rightsGroupModel = null;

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

        //$this->rightsGroupModel = new Rights_GroupModel();
        $this->rightsGroupModel = Subsite_RightsGroupModel::getInstance();
        $this->rightsBaseModel  = Subsite_RightsBaseModel::getInstance();

        $this->model = $this->rightsGroupModel;
    }

    /**
     * 权限组首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 权限组管理界面
     *
     * @access public
     */
    public function manage()
    {
        $rights_group_id   = i('id', i('rights_group_id'))            ; // 权限组id

        $rights_rows =  $this->rightsBaseModel->find(array(), array('rights_order'=>'ASC'));
       
       
        $data['base'] = Zero_Utils_Array::arr2tree($rights_rows, 0, 'son', 'rights_');
        
        $right_group_row = $this->rightsGroupModel->getOne($rights_group_id);

        $data['group'] = $right_group_row['rights_group_rights_ids'];
        
        $this->render('manage', $data);
    }

    

    /**
     * 权限组列表数据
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

        $data = $this->rightsGroupModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

     /**
     * 权限组列表数据
     *
     * @access public
     */
    public function select()
    {
        $data = $this->rightsGroupModel->find();

        
        $this->render('default', $data);
    }


    /**
     * 读取权限组
     *
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $rights_group_id_str = s('rights_group_id'); //权限组id ","分割
        $rights_group_id_row = explode(',', $rights_group_id_str);

        $rows = $this->rightsGroupModel->get($rights_group_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }


     /**
     * 修改权限组
     *
     * @access public
     */
    public function edit()
    {
        $data['rights_group_id']        = i('rights_group_id')            ; // 权限组id
        $data['rights_group_name']      = s('rights_group_name')          ; // 权限组名称
        $data['rights_group_rights_ids'] = r('rights_group_rights_ids')    ; // 权限列表(DOT)
        $data['rights_group_rights_data'] = s('rights_group_rights_data')   ; // 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
//        $data['rights_group_add_time']  = s('rights_group_add_time')      ; // 创建时间
//        $rights_group_id = $data['rights_group_id'];
        $data_rs = $data;
        unset($data['rights_group_id']);

        //权限判断

        if ($rights_group_id = i('rights_group_id'))
        {
            
            $flag = $this->rightsGroupModel->edit($rights_group_id, $data);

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
     * 修改权限组
     *
     * @access public
     */
    public function add()
    {

        $data['rights_group_name']        = s('rights_group_name')          ; // 权限组名称
        $data['rights_group_rights_ids']  = s('rights_group_rights_ids')    ; // 权限列表(DOT)
        $data['rights_group_rights_data'] = s('rights_group_rights_data')   ; // 数据权限(DOT):组数据权限，仅仅用来表示有一定小的结果集的数据。
        $data['rights_group_add_time']    = get_datetime()      ; // 创建时间

        $data_rs = $data;


        //权限判断

        if (Zero_Perm::checkDataRights())
        {

            $flag = $this->rightsGroupModel->add($data);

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

    public function editRightGroupIds(){

        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['rights_group_id']        = s('rights_group_id')            ; // 权限组(DOT)

        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        $group_row = $this->rightsGroupModel->getOne( $data['rights_group_id'] );
          
        //权限判断
        if ($group_row)
        {      
            $Subsite_UserModel = Subsite_UserModel::getInstance();
            $flag = $Subsite_UserModel->edit($user_id, $data);
            $data_rs['rights_group_name'] = $group_row['rights_group_name'];

            if ($flag)
            {
                $msg = __('操作成功');
                $status = 200;
            } else {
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