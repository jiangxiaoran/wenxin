<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Subsite_UserCtl extends Zero_AppController
{  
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
  
        $this->userInfoModel = User_InfoModel::getInstance();
        $this->userBaseModel = User_BaseModel::getInstance();
        $this->subsiteUserModel = Subsite_UserModel::getInstance();
    }


    /**
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * @access public
     */
    public function manage()
    {
        $this->render('default');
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

        $userBaseModel = User_BaseModel::getInstance();

        $subsiteBaseModel  = Subsite_BaseModel::getInstance();
        $subsiteRightsGroupModel  = Subsite_RightsGroupModel::getInstance();

        $data= $this->subsiteUserModel->lists(['user_id:>' => 0],$sort,$page,$rows,"user_id");


        if( $data ){
            $user_ids = array_column($data['items'], 'user_id');
            $user_rows  = $userBaseModel->get( $user_ids );
            $user_info_rows = User_InfoModel::getInstance()->get( $user_ids );
            foreach ($data['items'] as $key => $row ) {
                $data['items'][$key]['user_account'] = $user_rows[$row['user_id']]['user_account'];
                $data['items'][$key]['user_avatar'] = $user_info_rows[$row['user_id']]['user_avatar'];
                $data['items'][$key]['user_mobile'] = $user_info_rows[$row['user_id']]['user_mobile'];
                $data['items'][$key]['user_gender'] = $user_info_rows[$row['user_id']]['user_gender'];
                $data['items'][$key]['user_state'] = $user_rows[$row['user_id']]['user_state'];
            }
        }


        $this->render('user', $data);
    }

    /**
     * 用户基本信息列表数据
     *
     * @access public
     */
    public function get()
    {

        $subsite_id = i('subsite_id');
        $column = array();
        $column['user_is_admin'] = 1;
        $column['user_id:>'] = 0;
        $data = $this->subsiteUserModel->find($column,[],1,500,"user_id");

        // 分站管理  管理员展示不全原因
//        if( $data ){
//            foreach ($data as $key => $value) {
//                if( $value['subsite_id'] && $value['subsite_id'] != $subsite_id ){
//                    unset( $data[$key] );
//                }
//            }
//        }

        $user_id = array_unique(array_column($data,'user_id'));

        $user_info_rows = User_InfoModel::getInstance()->get($user_id);
        $user_base_rows = User_BaseModel::getInstance()->get($user_id);
        foreach ($data as $key => $value) {
            $data[$key]['user_account'] = $user_base_rows[$value['user_id']]['user_account'];
        }

        //print_r($data);die;
        $this->render('user', $data);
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

        $rs_row = array();

      
        if ( true || Zero_Api_Controller::getPlantformRole())
        {   

            $user_base_row = $this->userBaseModel->addUser($data);
            $user_id = $user_base_row['user_id'];

            check_rs($user_id, $rs_row);


            if( $user_id ){
                $flag = $this->subsiteUserModel->add(['user_id'=>$user_id,'user_is_admin'=>1]);
                check_rs($flag, $rs_row);
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }


        if ( is_ok($rs_row) && $this->userInfoModel->sql->commitDb())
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

        if (true || Zero_Api_Controller::getPlantformRole())
        {
            //$flag = $this->userInfoModel->removeUser($user_id_row);
            $flag = $this->subsiteUserModel->remove($user_id_row);
        }

        if ($flag !== false)
        {
            $msg = __('操作成功!');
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
    public function edit()
    {

        $data['user_id']                = i('user_id')                    ; // 用户ID
        $data['user_account']           = s('user_account')               ; // 用户名
        $data['user_password']          = s('user_password')              ; // 密码
        $data['user_nickname']          = s('user_nickname')              ; //  用户昵称
        $data['user_state']             = i('user_state')                 ; // 状态:0-锁定;1-未激活;2-已激活;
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
       
        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        //权限判断
        if (true|| Zero_Api_Controller::getPlantformRole()) {
            $flag = $this->userInfoModel->editUser($user_id, $data);

        }

        if ($flag !== false) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        return $this->render('user', $data_rs, $msg, $status);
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
     * 修改，单一字段。
     *
     * @access public
     */
    public function setSubsite()
    {
        $data['user_id'] = i('user_id');
        $data['subsite_id'] = i('subsite_id');
        //权限判断
        $data_rs = $data;

        $user_id = $data['user_id'];
        unset( $data['user_id'] );

        $subsite_row = Subsite_BaseModel::getInstance()->getOne( $data['subsite_id'] );
        if( $subsite_row ){
            $flag = $this->subsiteUserModel->edit($user_id,$data);

            $data_rs['subsite_name'] = $subsite_row['subsite_name'];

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
        
        $this->render('default', $data_rs, $msg, $status);
    }


}
