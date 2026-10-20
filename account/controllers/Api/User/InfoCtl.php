<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基本信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @request int $user_id 用户ID
 * @request string $user_account 用户名
 * @request string $user_password 密码
 * @request string $user_nickname 用户昵称
 * @request int $user_state 状态:0-锁定;1-未激活;2-已激活;
 * @request string $user_key session_id-修改密码更改（登录修改涉及多端，影响用户中心）
 * @request string $user_salt 加点盐
 * @request string $user_token for site connect check： user_key密码登录更改， user_token connect请求验证就更改

 * 用户详细信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @request int $user_id 用户id
 * @request int $user_group 用户组
 * @request string $user_avatar 头像
 * @request int $user_gender 性别  1:男  2:女
 * @request string $user_realname 真实姓名
 * @request string $user_mobile 手机号码
 * @request string $user_tel 电话
 * @request string $user_email 用户邮箱
 * @request string $user_qq QQ
 * @request string $user_msn MSN
 * @request string $user_birthday 生日(DATE)
 * @request int $user_province_id 省
 * @request string $user_province 省份
 * @request int $user_city_id 城市
 * @request string $user_city 城市
 * @request int $user_county_id 县
 * @request string $user_county 县
 * @request string $user_address 详细地址
 * @request string $user_intro 个人简介
 * @request string $user_sign 用户签名
 * @request string $user_reg_time 注册时间
 * @request string $user_reg_ip 注册IP
 * @request string $user_lastlogin_time 上次登录时间
 * @request string $user_lastlogin_ip 上次登录IP
 * @request int $user_count_login 登录次数
 * @request int $user_money 用户资金
 * @request int $user_points 积分
 * @request int $user_credit 用户信用
 * @request string $user_idcard 身份证
 */
class Api_User_InfoCtl extends Api_AccountController
{
    public $userBaseModel = null;
    public $userInfoModel = null;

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

        $this->userBaseModel = new User_BaseModel();
        $this->userInfoModel = new User_InfoModel();
    }

    /**
     * 用户基本信息列表数据
     *
     * @access public
     */
    public function lists()
    {
		$page = i('page', 1);  //当前页码
		$rows = i('rows', 500); //每页记录条数
		$sort = grid_sort();

        $data = array('items'=>array());
        $column_data = array();


        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }

        if($user_certificationi=i("user_certification"))
        {
            $column_data['user_certification'] =  $user_certificationi;
        }
        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;

        }
		
		if ($user_level_id= i('user_level_id'))
		{
			if($user_level_id > 0){
				 $column_data['user_level_id'] =  $user_level_id;
			}
		}

        if ($channel_id= i('channel_id'))
        {
            if($channel_id > 0){
                $column_data['channel_id'] =  $channel_id;
            }
        }
		
        $start_datetime = s("start_datetime");
        $reg_column = [] ;
        if($start_datetime!="undefined" && $start_datetime){
            $reg_column['user_reg_time:>='] = $start_datetime ;
        }
        $end_datetime = s("end_datetime");
        if($end_datetime!="undefined" && $end_datetime){
            $reg_column['user_reg_time:<='] = $end_datetime ;
        }
        if($reg_column){
            $reguserList = User_LoginModel::getInstance()->getInfoBySql($reg_column);
            if($reguserList){
                $user_ids = array_column( $reguserList,"user_id");
                $column_data['user_id'] =  $user_ids;
            }else{
                $column_data['user_id'] = [0];
            }
        }


        if( $user_id = i('user_id') ){
            if($column_data['user_id']){
            }else{
                $column_data['user_id'] =[] ;
            }
            array_push($column_data['user_id'],$user_id);
        }



        $data =  $this->userInfoModel->getLists($column_data, $sort, $page, $rows);
        $data['column_data'] = $column_data;
     //   $user_id_row = array_column_unique($data['items'], 'user_id');
//        $res=User_BaseModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$val)
//        {
//            if($val['user_id']==$res[$val['user_id']]['user_id'])
//            {
//                $data['items'][$key]['user_account']=$res[$val['user_id']]['user_account'];
//                $data['items'][$key]['user_nickname']=$res[$val['user_id']]['user_nickname'];
//            }
//        }
//        $user_login_rows = User_LoginModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$row)
//        {
//            unset($data['items'][$key]['user_key']);
//            unset($data['items'][$key]['user_password']);
//            unset($data['items'][$key]['user_salt']);
//            unset($data['items'][$key]['user_token']);
//            $data['items'][$key]['user_reg_time']    = $user_login_rows[$row['user_id']]['user_reg_time'];
//            $data['items'][$key]['user_reg_ip']    = $user_login_rows[$row['user_id']]['user_reg_ip'];
//            $data['items'][$key]['user_lastlogin_time']    = $user_login_rows[$row['user_id']]['user_lastlogin_time'];
//            $data['items'][$key]['user_lastlogin_ip']    = $user_login_rows[$row['user_id']]['user_lastlogin_ip'];
//        }
        //file_put_contents('77.txt',json_encode($res));

        $data = $this->userInfoModel->fixUserResource( $data );

        //file_put_contents('77.txt',json_encode($data['items']));
        // if (Zero_Api_Controller::getPlantformRole()) {
        //     $data['items'] = Plantform_SubsiteModel::getInstance()->fixSubsite($data['items']);
        // }

        /*//权限判断
        if (Zero_Api_Controller::getPlantformRole()) {

        } else {
            // 非平台权限时
            /* @var $Store_EmployeeModel Store_EmployeeModel
            $Store_EmployeeModel = Store_EmployeeModel::getInstance();
            $store_id = Zero_Perm::getStoreId();

            $data = $Store_EmployeeModel->getLists(array('store_id' => $store_id), $sort, $page, $rows);
            $data['items'] = $Store_EmployeeModel->fixUserInfo($data['items']);
        }*/



        $this->render('user', $data);
    }
    /**
     * 用户基本信息列表数据
     *
     * @access public
     */
    public function getlists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $data = array('items'=>array());
        $column_data = array();

        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }

        if($user_certificationi=i("user_certification"))
        {
            $column_data['user_certification'] =  $user_certificationi;
        }
        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;

        }
        if( $user_id = i('user_id') ){
            $column_data['user_id'] =  $user_id;
        }
        $data =  User_InfoModel::getInstance()->lists($column_data, $sort, $page, $rows);
        $user_id_row = array_column_unique($data['items'], 'user_id');
        $res=User_BaseModel::getInstance()->get($user_id_row);
        foreach ($data['items'] as $key=>$val)
        {
            if($val['user_id']==$res[$val['user_id']]['user_id'])
            {
                $data['items'][$key]['user_account']=$res[$val['user_id']]['user_account'];
                $data['items'][$key]['user_nickname']=$res[$val['user_id']]['user_nickname'];
            }
        }
        $user_login_rows = User_LoginModel::getInstance()->get($user_id_row);
        foreach ($data['items'] as $key=>$row)
        {
            unset($data['items'][$key]['user_key']);
            unset($data['items'][$key]['user_password']);
            unset($data['items'][$key]['user_salt']);
            unset($data['items'][$key]['user_token']);
            $data['items'][$key]['user_reg_time']    = $user_login_rows[$row['user_id']]['user_reg_time'];
            $data['items'][$key]['user_reg_ip']    = $user_login_rows[$row['user_id']]['user_reg_ip'];
            $data['items'][$key]['user_lastlogin_time']    = $user_login_rows[$row['user_id']]['user_lastlogin_time'];
            $data['items'][$key]['user_lastlogin_ip']    = $user_login_rows[$row['user_id']]['user_lastlogin_ip'];
        }


        $data = $this->userInfoModel->fixUserResource( $data );
        $this->render('user', $data);
    }
    public function listUserResource()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_data = array();

        if ($user_account = s('user_account'))
        {
           $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
           //$column_data['user_account'] =  $user_account;
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }
        
     
        if ($user_id = s('user_id'))
        {
            $column_data['user_id'] = $user_id;
        }

        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;
        }

        $data = $this->userInfoModel->getLists($column_data, $sort, $page, $rows);

        if(s('user_account') == "" || true )
        {
            unset($column_data['user_account:LIKE']);
            $column_data['user_id'] = array_column($data['items'],'user_id');
        }

        //file_put_contents("66.txt",json_encode($column_data));
        $resource_rows = User_ResourceModel::getInstance()->find($column_data, $sort, 1, $rows);

        $data['items'] = Zero_Utils_Array::leftjoin($data['items'], $resource_rows, 'user_id');

        if (!Zero_Api_Controller::getPlantformRole()) {
            $data['page'] = 0;
            $data['total'] = 0;
            $data['records'] = 0;
            $data['items'] = array();
        }        
        $this->render('user', $data);
    }
   public function listUserChange()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_data = array();

        if ($user_account = s('user_account'))
        {
           $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
           //$column_data['user_account'] =  $user_account;
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }
        
     
        if ($user_id = s('user_id'))
        {
            $column_data['user_id'] = $user_id;
        }

        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;
        }
     $user_info= $this->userInfoModel->getLists($column_data, $sort, "1", "500");
        //file_put_contents("66.txt",json_encode($column_data));
       $user_ids= array_column($user_info['items'],'user_id');
       
       // $resource_rows = Consume_RecordModel::getInstance()->find($column_data, $sort, $page, $rows);

      $column_row['user_id'] = $user_ids;
     $column_row['record_title']="管理员变更用户余额";
     $data = Consume_RecordModel::getInstance()->lists($column_row, array('record_time'=>'desc'), $page, $rows);

     foreach ($data['items'] as $key => $value) {
        $data['items'][$key]['user_info']=User_BaseModel::getInstance()->getOne(array('user_id'=>$value['user_id']));
     }
     $this->render('user', $data);
        
    }
    /**
     * 读取用户基本信息
     *
     * @access public
     */
    public function get()
    {
		$user_id_str = s('user_id'); //用户ID ","分割
		$user_id_row = explode(',', $user_id_str);

        $rows = array();

		//权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $rows = $this->userInfoModel->getUser($user_id_row);
        }

        $this->render('user', $rows);
    }

    /**
     * 添加用户基本信息
     *
     * @access public
     */
    public function add()
    {
        $data['user_account']           = s('user_account')               ; // 用户名
        $data['user_password']          = s('user_password')              ; // 密码
        $data['user_nickname']          = s('user_nickname', s('user_account'))           ; //  用户昵称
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
       
        $this->userInfoModel->sql->startTransactionDb();

        if (Zero_Api_Controller::getPlantformRole())
        {


            if (i('is_admin'))
            {
                $is_admin = 1;
                $rights_group_id = 0;
            }
            else
            {
                $is_admin = 0;
                $rights_group_id = 0;
            }
            $data['user_is_admin'] = $is_admin;
            $data['rights_group_id'] = [$rights_group_id];

            $user_base_row = $this->userBaseModel->addUser($data);
            $user_id = $user_base_row['user_id'];
           

        } else {
            $store_id = Zero_Perm::getStoreId();
            $user_id = $this->userInfoModel->registerStoreEmployee($base['user_account'], $base['user_password'], $store_id);
        }


        if ($user_id && $this->userInfoModel->sql->commitDb())
        {
            $user_resource=[];
            $user_resource['user_id']=$user_id;
            $flag=  User_ResourceModel::getInstance()->add($user_resource);
            if($flag)
            {
                $msg = __('操作成功');
                $status = 200;
            }else{
                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $this->userInfoModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $data['user_id'] = $user_id;

        $user_base_row = User_BaseModel::getInstance()->getOne($user_id);
        $data = array_merge($user_base_row,$data);

        $this->render('user', $data, $msg, $status);
    }

    /**
     * 删除用户基本信息
     *
     * @access public
     */
    public function remove()
    {
        $user_id_str = s('user_id'); //用户ID ","分割
		$user_id_row = explode(',', $user_id_str);

		//权限判断

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->userInfoModel->removeUser($user_id_row);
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

        $data['user_id'] = $user_id_row;

        $this->render('user', $data, $msg, $status);
    }

    /**
     * 修改用户基本信息
     *
     * @access public
     */
    public function editRightGroupIds()
    {
        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['rights_group_id']        = s('rights_group_id')            ; // 权限组(DOT)

        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag = $this->userBaseModel->edit($user_id, $data);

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

    /**
     * 修改用户基本信息
     *
     * @access public
     */
    public function edit()
    {
        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['user_account']           = s('user_account')               ; // 用户名
        $data['user_password']          = s('user_password')              ; // 密码
        $data['user_nickname']          = s('user_nickname')              ; //  用户昵称
        $data['user_state']             = i('user_state')                 ; // 状态:0-锁定;1-未激活;2-已激活;
        //$data['rights_group_id']        = i('rights_group_id')                 ; // 状态:0-锁定;1-未激活;2-已激活;
        
        /*
        $data['user_type_id']           = i('user_type_id')               ; // 用户类别
        $data['user_level_id']          = i('user_level_id')              ; // 用户等级
        */
        
        $data['user_avatar']            = s('user_avatar')                ; // 头像
        $data['user_gender']            = i('user_gender')                ; // 性别(ENUM):1-男;  2-女;
        $data['user_mobile']            = s('user_mobile')                ; // 手机号码(mobile)


        // $data['user_realname']          = s('user_realname')              ; // 真实姓名
        // $data['user_birthday']          = s('user_birthday')              ; // 生日(DATE) 
        // $data['user_tel']               = s('user_tel')                   ; // 电话
        // $data['user_email']             = s('user_email')                 ; // 用户邮箱(email)
        // $data['user_qq']                = s('user_qq')                    ; // QQ
        // $data['user_ww']                = s('user_ww')                    ; // 阿里旺旺
        // $data['user_idcard']            = s('user_idcard')                ; // 身份证
        // $data['user_province_id']       = i('user_province_id')           ; // 省
        // $data['user_city_id']           = i('user_city_id')               ; // 城市
        // $data['user_county_id']         = i('user_county_id')             ; // 县
        // $data['user_address']           = s('user_address')               ; // 详细地址
        // $data['user_sign']              = s('user_sign')                  ; // 签名
        // $data['user_right']             = s('user_right')                 ; // 1 系统管理员 2 分站管理员
        //$data['user_level_id'] = i('user_level_id');
        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        // 验证一下数据信息
        if($data['user_mobile']){
            $data['user_mobile'] = trim($data['user_mobile']);
            $where = [] ;
            $where["user_mobile:like"] = "%".$data['user_mobile']."%" ;
            $where["user_id:!="] = $user_id;
            $uerinfo =User_InfoModel::getInstance()->find($where);
            if($uerinfo){
                $msg    = __('手机号已被使用，请换个手机号');
                $status = 250;
                $data = [];
                $this->render('user', $data, $msg, $status);
                return false ;
            }
        }



        //权限判断
        if (Zero_Api_Controller::getPlantformRole()) {
            $flag = $this->userInfoModel->editUser($user_id, $data);

        }

        if ($flag !== false) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('user', $data_rs, $msg, $status);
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
        $data['user_jb_state']             = i('user_jb_state')                 ; // 状态:0-锁定;1-未激活;2-已激活;


        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            if ('user_jb_state' == s('enable_name'))
            {
                $flag = $this->userInfoModel->editJbState($user_id, $data['user_jb_state']);
            }
            else
            {
                $flag = $this->userInfoModel->editState($user_id, $data['user_state']);
            }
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

    /**
     * 修改活动状态
     *
     * @access public
     */
    public function editCertification()
    {
        $data['user_id']             =  r('user_id')                 ; // 产品id
        $data['user_certification']       = i('user_certification')           ;
        $data_rs = $data;
        $user_id = $data['user_id'];
        unset($data['user_id']);


        if (Zero_Api_Controller::getPlantformRole())
        {

            $this->userInfoModel->sql->startTransactionDb();

            $flag = $this->userInfoModel->editCertification($user_id, $data['user_certification']);

            if ($flag && $this->userInfoModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->userInfoModel->sql->rollBackDb();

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

    public function classManage(){
        $user_id = s('user_id');
        $User_InfoModel = new User_InfoModel();
        $user_info = $User_InfoModel->getOne($user_id);
        $User_ClassModel = new User_ClassModel();
        $data['items'] = $User_ClassModel->find();
        $data['user_class_id'] = $user_info['user_class_id'];
        $this->render('default', $data);
    }

    //绑定分类
    public function bindClass(){
        $user_id = i('user_id');
        $user_class_id = i('user_class_id');
        $User_InfoModel = new User_InfoModel();
        $User_ClassModel = new User_ClassModel();
        $User_BaseModel = new User_BaseModel();
        $user_info = $User_InfoModel->getOne($user_id);
        if($user_info['user_class_id']==$user_class_id){
            throw new Exception(__('不能绑定原有分类'));
        }
        $edit_user_row['user_class_id'] = $user_class_id;
        $User_BaseModel->edit($user_id,$edit_user_row);
        $flag = $User_InfoModel->edit($user_id,$edit_user_row);
        $edit_class_row['num'] = 1;
        $flag1 = $User_ClassModel->edit($user_class_id,$edit_class_row,true);
        if($flag&&$flag1){
            $status = 200;
            $msg = '绑定成功';
        }else{
            $status = 250;
            $msg = '绑定失败';
        }
        $this->render('default', array(), $msg, $status);
    }

    public function bindClassUser(){
        $user_id_row = r('user_id_row');
        $user_class_id = i('user_class_id');
        $User_InfoModel = new User_InfoModel();
        $User_ClassModel = new User_ClassModel();
        $User_BaseModel = new User_BaseModel();
        $edit_user_row['user_class_id'] = $user_class_id;
        $User_BaseModel->edit($user_id_row,$edit_user_row);
        $flag = $User_InfoModel->edit($user_id_row,$edit_user_row);
        $edit_class_row['num'] = count($user_id_row);
        $flag1 = $User_ClassModel->edit($user_class_id,$edit_class_row,true);
        if($flag&&$flag1){
            $status = 200;
            $msg = '绑定成功';
        }else{
            $status = 250;
            $msg = '绑定失败';
        }
        $this->render('default', array(), $msg, $status);
    }


    //解绑分类
    public function removeClass(){
        $user_id = i('user_id');
        $User_InfoModel = new User_InfoModel();
        $User_ClassModel = new User_ClassModel();
        $User_BaseModel = new User_BaseModel();
        $edit_user_row['user_class_id'] = 0;
        $user_info = $User_InfoModel->getOne($user_id);
        $user_class_id = $user_info['user_class_id'];
        $User_BaseModel->edit($user_id,$edit_user_row);  
        $flag = $User_InfoModel->edit($user_id,$edit_user_row);
        $edit_class_row['num'] = -1;
        $flag1 = $User_ClassModel->edit($user_class_id,$edit_class_row,true);

        if($flag&&$flag1){
            $status = 200;
            $msg = '解绑成功';
        }else{
            $status = 250;
            $msg = '解绑失败';
        }
        $this->render('default', array(), $msg, $status);
    }

    //换绑分类
    public function bindClassEdit(){
        $user_id = i('user_id');
        $user_class_id = i('user_class_id');
        $User_InfoModel = new User_InfoModel();
        $User_ClassModel = new User_ClassModel();
        $User_BaseModel = new User_BaseModel();

        $user_base = $User_BaseModel->getOne($user_id);
        $old_user_class_id = $user_base['user_class_id'];
        $edit_user_row['user_class_id'] = $user_class_id;
        $User_BaseModel->edit($user_id,$edit_user_row);      

        $user_info = $User_InfoModel->getOne($user_id);
        $old_user_class_id = $user_info['user_class_id'];
        $edit_user_row['user_class_id'] = $user_class_id;
        $flag = $User_InfoModel->edit($user_id,$edit_user_row);

        $edit_class_row['num'] = 1;
        $flag1 = $User_ClassModel->edit($user_class_id,$edit_class_row,true);
        $edit_old_class_row['num'] = -1;
        $flag2 = $User_ClassModel->edit($old_user_class_id,$edit_old_class_row,true);

        if($flag&&$flag1&&$flag2){
            $status = 200;
            $msg = '换绑成功';
        }else{
            $status = 250;
            $msg = '换绑失败';
        }
        $this->render('default', array(), $msg, $status);
    }

    public function classLists(){
        $user_class_id = i('user_class_id');
        
       

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $data = array('items'=>array());
        $column_data = array();
        
        
        if($user_class_id){
            $info_row = $this->userInfoModel ->find(array('user_class_id'=>$user_class_id));
            $user_ids = array_column($info_row,'user_id');
            $column_data['user_id'] =  $user_ids;
        }
        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }

        if($user_certificationi=i("user_certification"))
        {
            $column_data['user_certification'] =  $user_certificationi;
        }
        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;

        }
        if ($start_datetime = s('start_datetime')) {
            $user = User_LoginModel::getInstance()->find(['user_reg_time:>=' => $start_datetime]);
            $user_id1 = array_column($user, 'user_id');
        }else{
            $user_id1 = [];
        }

        if ($end_datetime = s('end_datetime')) {
            $user = User_LoginModel::getInstance()->find(['user_reg_time:<=' => $end_datetime]);
            $user_id2 = array_column($user, 'user_id');
        }else{
            $user_id2 = [];
        }

        if($user_id1 && $user_id2){
            $column_data['user_id'] = array_values(array_intersect($user_id1,$user_id2));
        }else{
            if($user_id1){
                $column_data['user_id'] = $user_id1;
            }
            if($user_id2){
                $column_data['user_id'] = $user_id2;
            }
        }

        if( $user_id = i('user_id') ){
            array_push($column_data['user_id'],$user_id);
        }

        //file_put_contents("aaa.txt",json_encode($column_data));

        $data =  $this->userInfoModel->getLists($column_data, $sort, $page, $rows);
        $data['column_data'] = $column_data;
     //   $user_id_row = array_column_unique($data['items'], 'user_id');
//        $res=User_BaseModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$val)
//        {
//            if($val['user_id']==$res[$val['user_id']]['user_id'])
//            {
//                $data['items'][$key]['user_account']=$res[$val['user_id']]['user_account'];
//                $data['items'][$key]['user_nickname']=$res[$val['user_id']]['user_nickname'];
//            }
//        }
//        $user_login_rows = User_LoginModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$row)
//        {
//            unset($data['items'][$key]['user_key']);
//            unset($data['items'][$key]['user_password']);
//            unset($data['items'][$key]['user_salt']);
//            unset($data['items'][$key]['user_token']);
//            $data['items'][$key]['user_reg_time']    = $user_login_rows[$row['user_id']]['user_reg_time'];
//            $data['items'][$key]['user_reg_ip']    = $user_login_rows[$row['user_id']]['user_reg_ip'];
//            $data['items'][$key]['user_lastlogin_time']    = $user_login_rows[$row['user_id']]['user_lastlogin_time'];
//            $data['items'][$key]['user_lastlogin_ip']    = $user_login_rows[$row['user_id']]['user_lastlogin_ip'];
//        }
        //file_put_contents('77.txt',json_encode($res));

        $data = $this->userInfoModel->fixUserResource( $data );

        //file_put_contents('77.txt',json_encode($data['items']));
        // if (Zero_Api_Controller::getPlantformRole()) {
        //     $data['items'] = Plantform_SubsiteModel::getInstance()->fixSubsite($data['items']);
        // }

        /*//权限判断
        if (Zero_Api_Controller::getPlantformRole()) {

        } else {
            // 非平台权限时
            /* @var $Store_EmployeeModel Store_EmployeeModel
            $Store_EmployeeModel = Store_EmployeeModel::getInstance();
            $store_id = Zero_Perm::getStoreId();

            $data = $Store_EmployeeModel->getLists(array('store_id' => $store_id), $sort, $page, $rows);
            $data['items'] = $Store_EmployeeModel->fixUserInfo($data['items']);
        }*/



        $this->render('user', $data);

    }

    public function classListsNo(){
        $user_class_id = i('user_class_id');
        
       

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $data = array('items'=>array());
        $column_data = array();
        
        $column_data['user_class_id'] =  0;
       
        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }

        if($user_certificationi=i("user_certification"))
        {
            $column_data['user_certification'] =  $user_certificationi;
        }
        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;

        }
       

        

        if( $user_id = i('user_id') ){
            $column_data['user_id'] = $user_id;
        }

        //file_put_contents("aaa.txt",json_encode($column_data));

        $data =  $this->userInfoModel->getLists($column_data, $sort, $page, $rows);
        $data['column_data'] = $column_data;
     //   $user_id_row = array_column_unique($data['items'], 'user_id');
//        $res=User_BaseModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$val)
//        {
//            if($val['user_id']==$res[$val['user_id']]['user_id'])
//            {
//                $data['items'][$key]['user_account']=$res[$val['user_id']]['user_account'];
//                $data['items'][$key]['user_nickname']=$res[$val['user_id']]['user_nickname'];
//            }
//        }
//        $user_login_rows = User_LoginModel::getInstance()->get($user_id_row);
//        foreach ($data['items'] as $key=>$row)
//        {
//            unset($data['items'][$key]['user_key']);
//            unset($data['items'][$key]['user_password']);
//            unset($data['items'][$key]['user_salt']);
//            unset($data['items'][$key]['user_token']);
//            $data['items'][$key]['user_reg_time']    = $user_login_rows[$row['user_id']]['user_reg_time'];
//            $data['items'][$key]['user_reg_ip']    = $user_login_rows[$row['user_id']]['user_reg_ip'];
//            $data['items'][$key]['user_lastlogin_time']    = $user_login_rows[$row['user_id']]['user_lastlogin_time'];
//            $data['items'][$key]['user_lastlogin_ip']    = $user_login_rows[$row['user_id']]['user_lastlogin_ip'];
//        }
        //file_put_contents('77.txt',json_encode($res));

        $data = $this->userInfoModel->fixUserResource( $data );

        //file_put_contents('77.txt',json_encode($data['items']));
        // if (Zero_Api_Controller::getPlantformRole()) {
        //     $data['items'] = Plantform_SubsiteModel::getInstance()->fixSubsite($data['items']);
        // }

        /*//权限判断
        if (Zero_Api_Controller::getPlantformRole()) {

        } else {
            // 非平台权限时
            /* @var $Store_EmployeeModel Store_EmployeeModel
            $Store_EmployeeModel = Store_EmployeeModel::getInstance();
            $store_id = Zero_Perm::getStoreId();

            $data = $Store_EmployeeModel->getLists(array('store_id' => $store_id), $sort, $page, $rows);
            $data['items'] = $Store_EmployeeModel->fixUserInfo($data['items']);
        }*/



        $this->render('user', $data);

    }

    //批量发消息
    public function sendMessageUsers(){
        $user_id_row = s('user_id_row');
        $arr = explode(',', $user_id_row);
        $message_content = s('message_content');
        $admin_user_id = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
        foreach ($arr as $key => $value) {
            $flag = User_MessageModel::getInstance()->noticeMsg($value, $admin_user_id, $message_content, 1);
        }
        
        
        
       
        $this->render('user', array());
    }

    //批量发优惠券
    public function sendCouponsUsers(){
        $user_id_row = s('user_id_row');
        $arr = explode(',', $user_id_row);
        $num = i('num');
        $User_RedenvelopesModel = new User_RedenvelopesModel();

        for($i=0;$i<$num;$i++){
            foreach ($arr as $key => $value) {
                $data['activity_id'] = i('activity_id');
                $data['redenvelopes_state_id'] = StateCode::VOUCHER_STATE_UNUSED;
                $data['user_redenvelopes_time'] = get_datetime();
                $data['user_id'] = $value;
                $activity_row = Store_ActivityBaseModel::getInstance()->getOne($data['activity_id']);
                $user_redenvelopes_id = $User_RedenvelopesModel->addRedenvelopes($data);
            }
        }
       
        

        $this->render('default', array());
    }

   public function levelManage(){
           $user_id = s('user_id');
           $User_InfoModel         = new User_InfoModel();
           $user_info              = $User_InfoModel->getOne($user_id);
           $User_LevelModel        = new Base_UserLevelModel();
           $data['items']          = $User_LevelModel->find();
           $data['user_level_id']  = $user_info['user_level_id'];
           $this->render('default', $data);
       }
   
       //绑定分类
       public function bindUserLevel(){
           $user_id            = i('user_id');
           $user_level_id      = i('user_level_id');
           $User_InfoModel     = new User_InfoModel();
   
           $user_info = $User_InfoModel->getOne($user_id);
   
           $edit_user_row['user_level_id'] = $user_level_id;
           $flag1 = $User_InfoModel->edit($user_id,$edit_user_row);
		   
		   $flag2 = User_BaseModel::getInstance()->edit($user_id,$edit_user_row);
   
           if($flag1 !== false && $flag2 !== false){
               $status = 200;
               $msg = '绑定成功';
           }else{
               $status = 250;
               $msg = '绑定失败';
           }
           $this->render('default', array(), $msg, $status);
       }



    /**
     * 增加渠道管理员的接口
     * 在user_base表里，将admin_channel_id设置为对应多个渠道id
     * 如果输入的账号不存在，新增一个账号，并将其设置为渠道管理员，addUser已经实现
     * 如果账号已经存在，将其设置为管理员，并且更新用户的密码为新传入的密码
     *
     * @access public
     */
    public function addChannelManager()
    {
        $admin_channel_id = i('channel_id');
        $user_mobile      = s('user_mobile');
        $user_password    = s('user_password');
        $real_name        = s('real_name');

        if(empty($admin_channel_id)){
            throw new Exception('渠道id不能为空');
        }

        if(empty($user_mobile)){
            throw new Exception('手机号不能为空');
        }

        if(empty($user_password)){
            throw new Exception('请输入密码');
        }


        if (Zero_Api_Controller::getPlantformRole())
        {
            $rs_row = array();

            $this->userInfoModel->sql->startTransactionDb();

            // 查询账号是否存在
            $existUser = $this->userBaseModel->findOne(['user_account' => $user_mobile]);
            $user_id = 0;

            if (empty($existUser)) {
                // 账号不存在：新增账号
                $data = array();
                $data['user_account']           = $user_mobile;        // 用户名
                $data['user_password']          = $user_password;       // 密码
                $data['user_nickname']          = s('user_nickname', $user_mobile);
                $data['real_name']              = $real_name;
                $data['user_state']             = 2;                    // 状态:0-锁定;1-未激活;2-已激活;
                $data['admin_channel_id']       = $admin_channel_id;
                $data['user_is_admin']          = 0;
                $data['rights_group_id']        = [0];

                $user_base_row = $this->userBaseModel->addUser($data);
                $user_id = $user_base_row['user_id'];
                check_rs($user_id,$rs_row);

                $user_resource  = [];
                $user_resource['user_id'] = $user_id;
                $flag =  User_ResourceModel::getInstance()->add($user_resource);
                check_rs($flag,$rs_row);

            } else {
                // 账号已存在：更新密码 + admin_channel_id
                $user_id        = $existUser['user_id'];
                $user_is_admin  = $existUser['user_is_admin'];
                $user_salt      = $existUser['user_salt'];

                //如果已经是平台超级管理员
                if($user_is_admin == 1){

                    $this->userInfoModel->sql->rollBackDb();
                    $msg = __('该账号已经是平台超级管理员');
                    $status = 250;
                    $this->render('user', [], $msg, $status);
                    return;
                }


                $updateData = [
                    'user_password'    => md5($user_salt . md5($user_password)),
                    'admin_channel_id' => $admin_channel_id,
                    //'real_name'        => $real_name
                ];

                $updateRes = $this->userBaseModel->edit($user_id,$updateData,false);
                check_rs($updateRes,$rs_row);


                if(!$updateRes){
                    $this->userInfoModel->sql->rollBackDb();
                    $msg = __('更新用户信息失败');
                    $status = 250;
                    $this->render('user', [], $msg, $status);
                    return;
                }
            }

            if (is_ok($rs_row) && $this->userInfoModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;

            }
            else
            {
                $this->userInfoModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            throw new Exception('操作失败，无平台权限');
        }

        $ret_data = Base_ExternalChannelModel::getInstance()->getOne($admin_channel_id);
        $ret_data['user_mobile'] = $user_mobile;

        $this->render('user', $ret_data, $msg, $status);
    }


}
?>
