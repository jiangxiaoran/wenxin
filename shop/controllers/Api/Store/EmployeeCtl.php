<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 卖家用户—公司员工employee-通过user id启用用户中心控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-01, Javi
 * @request int $employee_id 卖家id
 * @request int $store_id 店铺ID
 * @request int $user_id 会员ID
 * @request int $rights_group_id 卖家组ID
 * @request int $employee_is_admin 是否管理员(0-不是 1-是)
 * @request string $employee_login_time 最后登录时间
 */
class Api_Store_EmployeeCtl extends Api_Controller
{
    /* @var $storeEmployeeModel Store_EmployeeModel */
    public $storeEmployeeModel = null;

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

        //$this->storeEmployeeModel = new Store_EmployeeModel();
        $this->storeEmployeeModel = Store_EmployeeModel::getInstance();
        
        $this->model = $this->storeEmployeeModel;
    }

    /**
     * 卖家用户—公司员工employee-通过user id启用用户中心首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 卖家用户—公司员工employee-通过user id启用用户中心管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 卖家用户—公司员工employee-通过user id启用用户中心列表数据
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
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            // 非平台权限时
            /* @var $Store_EmployeeModel Store_EmployeeModel */
            $store_id = Zero_Perm::getStoreId();

            $data =$this->storeEmployeeModel->getLists(array('store_id' => $store_id,'user_id:!='=>$user_id), $sort, $page, $rows);
            $data['items'] = $this->storeEmployeeModel->fixUserInfo($data['items']);
        } else {
            $data = array();
        }



        $this->render('default', $data);
    }

    /**
     * 读取卖家用户—公司员工employee-通过user id启用用户中心
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $employee_id_str = s('employee_id'); //卖家id ","分割
        $employee_id_row = explode(',', $employee_id_str);

        $rows = $this->storeEmployeeModel->get($employee_id_row);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }

        $this->render('default', $rows);
    }

    /**
     * 添加用户基本信息
     *
     * @access public
     */
    public function add()
    {
        $base['user_account']           = s('user_account')               ; // 用户名
        $base['user_password']          = s('user_password')              ; // 密码
        $base['user_nickname']          = s('user_nickname', s('user_account'))           ; //  用户昵称
        $data['user_state']             = i('user_state')                 ; // 状态:0-锁定;1-未激活;2-已激活;


        $data['user_id']                = i('user_id')                    ; // 用户id
        $data['user_type_id']           = i('user_type_id')               ; // 用户类别
        $data['user_level_id']          = i('user_level_id')              ; // 用户等级
        $data['user_group']             = i('user_group')                 ; // 用户组
        $data['user_avatar']            = s('user_avatar')                ; // 头像
        $data['user_gender']            = i('user_gender')                ; // 性别(ENUM):1-男;  2-女;
        $data['user_realname']          = s('user_realname')              ; // 真实姓名
        $data['user_birthday']          = s('user_birthday')              ; // 生日(DATE)
        $data['user_mobile']            = s('user_mobile')                ; // 手机号码(mobile)
        $data['user_tel']               = s('user_tel')                   ; // 电话
        $data['user_email']             = s('user_email')                 ; // 用户邮箱(email)
        $data['user_qq']                = s('user_qq')                    ; // QQ
        $data['user_ww']                = s('user_ww')                    ; // 阿里旺旺
        $data['user_idcard']            = s('user_idcard')                ; // 身份证
        $data['user_province_id']       = i('user_province_id')           ; // 省
        $data['user_city_id']           = i('user_city_id')               ; // 城市
        $data['user_county_id']         = i('user_county_id')             ; // 县
        $data['user_address']           = s('user_address')               ; // 详细地址
        $data['user_sign']              = s('user_sign')                  ; // 签名

        /* @var User_InfoModel $User_InfoModel */
        $User_InfoModel = User_InfoModel::getInstance();
        $User_BaseModel = User_BaseModel::getInstance();
        $User_InfoModel->sql->startTransactionDb();
        $user_base = $User_BaseModel->findOne(array('user_account'=>$base['user_account']));
        if($user_base){
            $msg = __('已有此账号');
            $status = 250;
            return $this->render('user', $data, $msg, $status);
        }
        if (Zero_Api_Controller::getPlantformRole()) {
            //todo 平台不需要添加店铺雇员？
            //$user_base_row = $User_InfoModel->register($base['user_account'], $base['user_password']);
            //$user_id = $user_base_row;
        } else {
            $store_id = Zero_Perm::getStoreId();
            $user_id = $User_InfoModel->registerStoreEmployee($base['user_account'], $base['user_password'], $store_id);
        }


        if ($user_id && $User_InfoModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $User_InfoModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_id'] = $user_id;

        $this->render('user', $data, $msg, $status);
    }

    /**
     * 删除卖家用户—公司员工employee-通过user id启用用户中心
     *
     * @access public
     */
    public function remove()
    {
        $user_id = s('user_id'); //卖家id ","分割
        $user_id_row = explode(',', $user_id);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows = $this->storeEmployeeModel->find(array('user_id' => $user_id_row));
        $employee_ids = array_column_unique($rows, 'employee_id');


        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $this->storeEmployeeModel->sql->startTransactionDb();

            $flag = $this->storeEmployeeModel->removeEmployee($employee_ids, $rows);

            if ($flag !== false && $this->storeEmployeeModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeEmployeeModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_id'] = $user_id_row;

        $this->render('default', $data, $msg, $status);
    }

    public function editRightGroupIds()
    {

        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['rights_group_id']        = s('rights_group_id')            ; // 权限组(DOT)

        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);


        $store_id = Zero_Perm::getStoreId();
        $row = $this->storeEmployeeModel->findOne(array('user_id' => $user_id));
        //权限判断
        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            $flag = $this->storeEmployeeModel->edit($row['employee_id'], $data);

            if ($flag !== false)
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

    /**
     * 修改卖家用户—公司员工employee-通过user id启用用户中心
     *
     * @access public
     */
    public function edit()
    {
        $data['employee_id']            = i('employee_id')                ; // 卖家id          


        $user_info['user_password']      = s('user_password')          ;
        $user_info['user_state']      = s('user_state')          ;

        $data['user_nickname']      = s('user_nickname')          ;
        $data['user_avatar']      = s('user_avatar')          ;
        $data['user_gender']      = s('user_gender')          ;
        $data['user_mobile']      = s('user_mobile')          ;


        $employee_id = $data['employee_id'];
        $data_rs = $data;
        unset($data['employee_id']);
        unset($data['user_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $rows=$this->storeEmployeeModel->get($employee_id);
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
        {
            $this->storeEmployeeModel->sql->startTransactionDb();

            $flag = $this->storeEmployeeModel->editEmployeeInfo(current($rows)['user_id'], $data, $user_info);

            if ($flag !== false && $this->storeEmployeeModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeEmployeeModel->sql->rollBackDb();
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
     * 修改用户状态
     *
     * @access public
     */
    public function enable($render = false)
    {
        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['user_state']             = i('user_state')                 ; // 状态:0-锁定;1-未激活;2-已激活;

        $flag = false;
        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);
        $store_id = Zero_Perm::getStoreId();
        $User_InfoModel = User_InfoModel::getInstance();
        $row = $this->storeEmployeeModel->findOne(array('user_id' => $user_id));

        //权限判断
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {
            $flag = $User_InfoModel->editState($user_id, $data['user_state']);
        }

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

        $this->render('user', $data_rs, $msg, $status);
    }
}
