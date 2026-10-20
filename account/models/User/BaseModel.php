<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基本信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-10-14, Javi
 * @version    1.0
 * @todo
 */
class User_BaseModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'user_base';
    public $_tablePrimaryKey = 'user_id';
    public $_useCache        = false;

    public $fieldType = array('rights_group_id'=>'DOT', 'store_ids'=>'DOT', 'chain_ids'=>'DOT','subsite_ids'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'user_base_cond'=>array(
            'user_account'=>null,
            'user_nickname'=>null,
            'user_token'=>null,
            'user_state'=>null,
            'user_is_admin'=>null,
            'store_id'=>null,
            'user_id'=>null,
            'user_admin_type' => null,
            'user_runner'=>null,
            'runner_state'=>null,
            'user_certification'=>null,
            'chain_ids'=>null,
            'user_class_id'=>null,
			'user_level_id'=>null,
			'channel_id'=>null,
			'admin_channel_id'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'user_state'));

    public $_validateLabels= array();

    //是否是骑手 1001 - 否  1002 - 是
    const USER_RUNNER_YES = 1002;
    const USER_RUNNER_NO  = 1001;


    const RUNNER_STATE_YES   = 1;
    const RUNNER_STATE_NO    = 2;


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='account', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_ACCOUNT_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
        
        foreach ($data['items'] as $k=>$item)
        {
            unset($data['items'][$k]['user_key']);
            unset($data['items'][$k]['user_password']);
            unset($data['items'][$k]['user_salt']);
            unset($data['items'][$k]['user_token']);
        }

        return $data;
    }


    public function clean()
    {
        $data = array();

        foreach ($this->_multiCond as $group=>$cond)
        {
            //通过组删除操作, 数据量如果大, 则可以通过异步方式删除
            $flag = $this->cleanGroup($group);
            $data[] = $flag;
        }

        return $data;
    }


    public function getByAccount($user_account)
    {
        $data = array();
        $group = 'user_base_cond';
        $column_row['user_account'] = $user_account;


        //修改值 $column_row
        //$column_tpl_row = $this->checkColumn($group, $column_row);
        
        $data = $this->findOne($column_row, array('user_account'=>'asc', 'user_password'=>'asc'), 1, 500);
//        if($data==false)
//         {
//
//                 $bind_id = $user_account;
//
//                 $bind_row = User_BindConnectModel::getInstance()->findOne(array('bind_id'=>$bind_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));
//
//                 if ($bind_row)
//                 {
//                     $data1  = LoginModel::getInstance()->getOne($bind_row['user_id']);
//                     $column_row['user_account'] = $data1['user_account'];
//                     $data = $this->findOne($column_row, array('user_account'=>'asc', 'user_password'=>'asc'), 1, 500);
//                 }
//
//         }

        return $data;
    }
    public function getByAccount1($user_account)
    {

        $column_row['user_account'] = $user_account;


                 $bind_id = $user_account;

                 $bind_row = User_BindConnectModel::getInstance()->findOne(array('bind_id'=>$bind_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));

                 if ($bind_row)
                 {
                     $data1  = LoginModel::getInstance()->getOne($bind_row['user_id']);
                     $column_row['user_account'] = $data1['user_account'];
                     $data = $this->findOne($column_row, array('user_account'=>'asc', 'user_password'=>'asc'), 1, 500);
                 }


        return $data;
    }
    // 用户 根据 用户账号名称筛选
    public static function getUserIdsByAccount($account = '')
    {
        $user_base_rows = User_BaseModel::getInstance()->find(array('user_account:LIKE'=>'%'.$account.'%'));
        if(empty($user_base_rows) || !$account){
            $data = array(-1);
        }else{
            $data = array_unique(array_column($user_base_rows,'user_id'));
        }

        return $data;
    }
 
    public function getByNickname($user_nickname){
        $column_row['user_nickname'] = $user_nickname;

        $data = $this->findOne($column_row);


        return $data;
    }

    public function getByMobile($user_mobile){
        $user_connect_row = User_BindConnectModel::getInstance()->getOne($user_mobile);

        if ($user_connect_row && $user_connect_row['bind_type']==User_BindConnectModel::MOBILE)
        {

        }
        else
        {
            return false;
        }

        return $user_connect_row;
    }


    public function addUser( $user_row ){
        $user_account       = $user_row['user_account'];
        $user_password      = $user_row['user_password'];
        $user_mobile        = $user_row['user_mobile'];
        $rights_group_id    = $user_row['rights_group_id'];
        $user_is_admin      = $user_row['user_is_admin'];
        $admin_channel_id   = $user_row['admin_channel_id'];
        $user_state         = $user_row['user_state'];
        $user_avatar        = $user_row['user_avatar'];
        $user_type_id       = $user_row['user_type_id'];
        $user_level_id      = $user_row['user_level_id'] ? $user_row['user_level_id'] : 1;
        $user_group         = $user_row['user_group'];
        $user_gender        = $user_row['user_gender'];
        $user_birthday      = $user_row['user_birthday'];
        $user_tel           = $user_row['user_tel'];
        $user_email         = $user_row['user_email'];
        $user_qq            = $user_row['user_qq'];
        $user_ww            = $user_row['user_ww'];
        $user_province_id   = $user_row['user_province_id'];
        $user_city_id       = $user_row['user_city_id'];
        $user_county_id     = $user_row['user_county_id'];
        $user_address       = $user_row['user_address'];




        $flag = true;
        $data = array();
        
        if (!$user_account)
        {
            $flag = false;
            $this->msg->setMsg(__('请输入账号'), ErrorCode::E_ACCOUNT);

        }

        if (!$user_password)
        {
            $flag = false;
            $this->msg->setMsg(__('请输入密码'), ErrorCode::E_PASSWORD);
        }

        if ($flag)
        {
            $user_base_row = $this->getByAccount($user_account);

            if ($user_base_row)
            {
                $this->msg->setMsg('用户已经存在,请更换用户名!', ErrorCode::E_ACCOUNT);
            }
            else
            {
                $rs_row = array();

                $seq_name = 'user_id';
                $seq = new Number_SeqModel();
                $user_id  = $seq->createNextSeq($seq_name, 10, false);

                $now_time = time();
                $ip       = get_ip();

                srand((double) microtime() * 1000000);

                $user_key                         = uniqid(rand());
                $user_salt                        = uniqid(rand());

                $user_base_reg_row                      = array();
                $user_base_reg_row['user_id']           = $user_id;
                $user_base_reg_row['user_account']      = $user_account;

                $user_base_reg_row['user_password']     = md5($user_salt . md5($user_password));

                $user_base_reg_row['user_nickname']     = $user_account;
                $user_base_reg_row['user_state']        = $user_state;
                $user_base_reg_row['user_key']          = $user_key;
                $user_base_reg_row['user_salt']         = $user_salt;
    
                $user_base_reg_row['rights_group_id']   = $rights_group_id;
                $user_base_reg_row['user_is_admin']     = $user_is_admin;
                $user_base_reg_row['admin_channel_id']  = $admin_channel_id;

                srand((double) microtime() * 1000000);
                $user_base_reg_row['user_token']  = uniqid(rand());

                $flag = $this->add($user_base_reg_row); 
                array_push($rs_row, $flag);

                $user_login_reg_row                        = array();
                $user_login_reg_row['user_id']           = $user_id;
                $user_login_reg_row['user_reg_time']       = date('Y-m-d H:i:s', $now_time);
                $user_login_reg_row['user_reg_ip']       = $ip;
                // $user_login_reg_row['user_lastlogin_time'] = date('Y-m-d H:i:s', $now_time);;
                // $user_login_reg_row['user_lastlogin_ip']   = $ip;
                // $user_login_reg_row['user_count_login']    = 1;
                
                
                $User_LoginModel = User_LoginModel::getInstance();
                $flag = $User_LoginModel->add($user_login_reg_row);
                array_push($rs_row, $flag);
                
                $user_info_reg_row                        = array();
                $user_info_reg_row['user_id']             = $user_id;
                $user_info_reg_row['user_mobile']         = $user_mobile;
                $user_info_reg_row['user_avatar']         = $user_avatar ? $user_avatar : Base_ConfigModel::getConfig('default_user_avatar');
                $user_info_reg_row['user_gender']         = $user_gender;



                $User_InfoModel = User_InfoModel::getInstance();
                $flag = $User_InfoModel->add($user_info_reg_row);
                array_push($rs_row, $flag);
               
                $Base_App = new Base_AppModel();

                if ($app_id && !($base_app_rows = $Base_App->getApp($app_id)))
                {
                    
                }
                else
                {
                }

                if (is_ok($rs_row))
                {
                    $data = array('user_id'=>$user_id);
                }
                else
                {
                    $flag = false;
                }
            }

        }

        return $data;
    }

    public function removeUser($user_id)
    {
        $rs_row = array();

        $flag = $this->remove($user_id);

        check_rs($flag, $rs_row);

        $remove_array = ['User_BindConnectModel','User_FriendModel','User_GroupModel','User_InfoModel','User_ResourceModel'];

        foreach($remove_array as $val)
        {
            $tmp = $val::getInstance();

            $flag = $tmp->removeCond(array('user_id'=>$user_id));

            check_rs($flag, $rs_row);

        }

        return is_ok($rs_row);

    }
    
    
    /**
     * 用户数量
     *
     * @access public
     * @return int
     */
    public function getUserNum($user_state = null)
    {
        $where = array();
        
        if (null !== $user_state)
        {
            $where = array('user_state' => $user_state);
        }

        return $this->getNum($where);
    }
    
    /**
     * 门店客户来源
     *
     * @access public
     * @return int
     */
    public static function getSourceChainId()
    {
        return i('source_chain_id') ? i('source_chain_id') : Zero_Cookie::getInstance()->getCookie('chid');
    }
    
    /**
     * 添加分销来源用户 - 台推广员功能，佣金平台出
     *
     * @access public
     * @return int
     */
    public static function addSourceChainId($user_id, $chain_id=null)
    {
        $flag = true;
        
        
        if ($chain_id || $chain_id = User_BaseModel::getSourceChainId())
        {
            //读取门店所属店铺
            $chain_base_row = Chain_BaseModel::getInstance()->getOne($chain_id);
            if ($chain_base_row && @$chain_base_row['store_id'])
            {
                $User_ChainModel = User_ChainModel::getInstance();
                $user_chain_row  = $User_ChainModel->findOne(array('user_id' => $user_id));

                $user_chain_row['chain_id'] = $chain_id;
                $user_chain_row['user_id']  = $user_id;
                $user_chain_row['store_id']  = $chain_base_row['store_id'];

                $flag = $User_ChainModel->saveUserChain($user_chain_row);
            }
            else
            {
                $flag = false;
            }
        }
        
        return $flag;
    }
    
    
    /**
     * 用户来源
     *
     * @access public
     * @return int
     */
    public static function getSourceUserId()
    {
        return i('source_user_id') ? i('source_user_id') : Zero_Cookie::getInstance()->getCookie('fxid');
    }
    
    /**
     * 添加分销来源用户 - 台推广员功能，佣金平台出
     *
     * @access public
     * @return int
     */
    public static function addSourceUserId($user_id, $user_parent_id=null)
    {
        $flag = true;
        
        //分销用户来源 - 平台推广员功能，佣金平台出
        if ($user_parent_id || $user_parent_id = User_BaseModel::getSourceUserId())
        {
            $fx_row = array();
            $fx_row['user_id'] = $user_id;
            $fx_row['user_parent_id'] = $user_parent_id;
            $fx_row['user_time'] = time();
            
            $flag = Distribution_PlantformUserModel::getInstance()->addPlantformUser($fx_row);
            
            //添加父收益表，判断
    
            if (!Distribution_UserCommissionModel::getInstance()->getOne($user_parent_id))
            {
                $distribution_user_commission_row = array();
                $distribution_user_commission_row['user_id'] = $user_parent_id;
    
                Distribution_UserCommissionModel::getInstance()->add($distribution_user_commission_row);
            }
            
    
            //初始化推销员记录
            if (!Distribution_UserModel::getInstance()->getOne($user_parent_id))
            {
                Distribution_UserModel::getInstance()->add(array('user_id'=>$user_parent_id, 'user_time'=>time()));
            }

            $user_parent_row = Distribution_PlantformUserModel::getInstance()->find(array('user_parent_id'=>$user_parent_id));
            $user_parent_count = count($user_parent_row);   
            //升级推广员等级
            $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
            $invitation_one_row = $Distribution_ThresholdConfigModel->getOne('invitation_one');
            $invitation_two_row = $Distribution_ThresholdConfigModel->getOne('invitation_two');
            $invitation_three_row = $Distribution_ThresholdConfigModel->getOne('invitation_three');
            if($user_parent_count>=$invitation_one_row['config_value']){
                //初级
                User_InfoModel::getInstance()->distribution_level($user_parent_id,1);
            }  
            if($user_parent_count>=$invitation_two_row['config_value']){
                //中级
                User_InfoModel::getInstance()->distribution_level($user_parent_id,2);
            }  
            if($user_parent_count>=$invitation_three_row['config_value']){
                //高级
                User_InfoModel::getInstance()->distribution_level($user_parent_id,3);
            }

            $parent_user_row      = User_BaseModel::getInstance()->getOne($user_parent_id);
            $parent_user_level_id = $parent_user_row['user_level_id'];
            if($parent_user_level_id){
                $user_level_row = Base_UserLevelModel::getInstance()->getOne($parent_user_level_id);
                if($user_level_row['child_user_level_id']){
                    User_BaseModel::getInstance()->edit($user_id,array('user_level_id'=>$user_level_row['child_user_level_id']));
                    User_InfoModel::getInstance()->edit($user_id,array('user_level_id'=>$user_level_row['child_user_level_id']));
                }
            }

        }
        
        return $flag;
    }
    
    /**
     * 店铺客户来源
     *
     * @access public
     * @return int
     */
    public static function getSourceStoreId()
    {
        return i('source_store_id') ? i('source_store_id') : Zero_Cookie::getInstance()->getCookie('stid');
    }
    
    /**
     * 添加分销来源用户 - 店铺销售员功能  - 所有分享入口都要判断。 用户关系可更改。
     *
     * @access public
     * @return int
     */
    public static function addStoreSourceUserId($user_id, $user_parent_id=null, $store_id=null)
    {
        $flag = true;
        
        //分销用户来源 - 平台推广员功能，佣金平台出
        if (($user_parent_id|| $user_parent_id = User_BaseModel::getSourceUserId()) && ($store_id || $store_id=User_BaseModel::getSourceStoreId()))
        {
            $fx_row = array();
            $fx_row['user_id'] = $user_id;
            $fx_row['user_parent_id'] = $user_parent_id;
            $fx_row['store_id'] = $store_id;
            $fx_row['user_time'] = time();
            
            //$flag = Distribution_PlantformUserModel::getInstance()->addPlantformUser($fx_row);
        }
        
        return $flag;
    }


	public function getNameById($user_id)
	{
		if(!$user_id)
		{
			return false;
		}
		$user_base=$this->getOne($user_id);
		if($user_base)
		{
				return $user_base['user_account'];
		}
		else
		{
				return false;
		}
	}


    /**
     * 判断是否拥有骑手的身份/权限
     * @param null $user_id
     * @return bool
     */
	public static function isRider($user_id ){
        $flag = false;

        if( !$user_id ){
            $user_id = Zero_Perm::getUserId();
        }


        if($user_id){

            $rider_info =  Catering_Rider_InfoModel::getInstance()->getOne($user_id);

            if($rider_info){
                $flag = true;
            }
        }
        return $flag;
    }

    public function getUserInfo()
    {
        return $this->hasOne(User_InfoModel::getInstance(),['user_id'=>'user_id']);
    }

    public function getUserBind()
    {
        return $this->hasMany(User_BindConnectModel::getInstance(),['user_id'=>'user_id']);
    }


}
?>
