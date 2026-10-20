<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 *
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
class LoginModel extends User_BaseModel
{
	public static function checkCallback($return_flag=false)
	{	
		$callback = htmlspecialchars_decode(s('callback'));
		if( !$callback ){

		    $detect = new Device_Detect();
		    if ($detect->isMobile())
	        {
	            $callback = sprintf('%s/%s', Zero_Registry::get('wap_url'), '#/pages/user/user');
	        }
	        else
	        {
	            $callback = Zero_Registry::get('url');
	        }
		}

		$callback_url = $callback;
		$from         = s('from');

		//如果已经登录,则直接跳转
		if (Zero_Perm::checkUserPerm())
		{
			
			$data = Zero_Perm::getUserRow();

			$k = $_COOKIE[Zero_Perm::getCookieName()];
			$u = $_COOKIE[Zero_Perm::getCookieId()];

            $callback_url = urldecode($callback_url);

            if (strpos($callback_url, '?') === false)
            {
                $callback_url = sprintf('%s?token=%s', $callback_url, $data['user_token']);
            }
            else
            {
                $callback_url = sprintf('%s&ut=%s', $callback_url, $data['user_token']);
            }

			//$callback_url = sprintf('%s&au=%s&ak=%s', $callback_url, urlencode($u), urlencode($k));

			
			if (!$return_flag)
			{
				location_to($callback_url);
			}
			else
			{
	            $callback_url = urlencode($callback_url);
			}
		}

		
		return $callback_url;
	}

	public static function callbackStr($flag=true)
	{
		$row = array();
		$row['bind_type'] = urlencode(s('bind_type'));
		$row['t'] = urlencode(s('t'));
		$row['from'] = urlencode(s('from'));
		$row['callback'] = s('callback');
		//$row['callback'] = urlencode(s('callback'));

		$row = array_filter($row);
		$url_query = http_build_query($row); //会urlencode

		$from_callback_str = '';

		if ($url_query)
		{
			if ($flag && Zero_Registry::get('friendly_url_flag'))
			{
				$from_callback_str = '?' . $url_query;
			}
			else
			{
				$from_callback_str =  '&' . $url_query;
			}
		}

		return $from_callback_str;
	}

	/**
	 * 登录
	 *
	 * @param  string $user_account 用户账号
	 * @param  string $user_password 用户密码
	 * @param  mixed $verification_code 验证码
	 * @return array 用户登录数据
	 * @access public
	 */
    public function login($user_account, $user_password, $verification_code=null, $type = 'wx')
    {
        $logintype = $_POST["logintype"]  ;// 登录方式
        $data = array();

        $user_account = strtolower($user_account);

        if (!$user_account)
        {
            $this->msg->setMsg(__('请输入账号'), ErrorCode::E_ACCOUNT);
        }


        // 判断是手机号加验证码方式登录
        
        if($logintype == "loginmobile"){
            
            $bind_id = $user_account;
	        $bind_row = User_BindConnectModel::getInstance()->findOne(array('bind_id'=>$bind_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));
	        if ($bind_row)
	        {
	            $user_base_row   = $this->getOne($bind_row['user_id']);
	        }else{
                return $this->msg->setMsg(__('手机号不存在'),9001);
	        }

        }else{

	        $user_base_row   = $this->getByAccount($user_account);

	        if (!$user_base_row)
	        {
	            //判断用户手机是否存在
	            if (Zero_Utils_String::isMobile($user_account))
	            {
	                $bind_id = $user_account;
	                $bind_row = User_BindConnectModel::getInstance()->findOne(array('bind_id'=>$bind_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));
	                if ($bind_row)
	                {
	                    $user_base_row   = $this->getOne($bind_row['user_id']);
	                }
	            }
	        }


        }

        if (!$user_base_row)
        {
           
			if($type == 'wx'){
				// 备注一定写成账号不存在，并且code为9001,否则微信小程序绑定微信失败
				return  $this->msg->setMsg(__('账号不存在'), 9001);
			}else{
				return array();
			}

        }
        else
        {
            $user_state = $user_base_row['user_state'];
            if($user_base_row['user_account'] == "admin"){
              // 如果是管理员账号，不受封禁的限制
              $user_state = 1 ;
            }

            if ($user_state)
            {
                 if($logintype == "wxmobileLogin"){
                 // 微信登录手机号授权登录
			
                 $data = $this->doLogin($user_base_row['user_id'], $user_base_row);

				}elseif($verification_code)
                {
                    //通过短信验证码登录
                    if(VerifyCode::checkCode($user_account, $verification_code))
                    {
                        $data = $this->doLogin($user_base_row['user_id'], $user_base_row);
                    }
                    else
					{
                        $this->msg->setMsg(__('短信验证码错误'), ErrorCode::E_DISABLED);
					}
                }
                else
                {
                    if (!$user_password)
                    {
                        $this->msg->setMsg(__('请输入密码'), ErrorCode::E_PASSWORD);
                    }

                    $user_salt = $user_base_row['user_salt'];

                    if (md5($user_salt . md5($user_password)) != $user_base_row['user_password'])
                    {
                        $cache = Zero_Cache::create();
                        $key = "LG-".$user_account;
                        $login_num = $cache->get($key);
                        $cache->set($key,$login_num + 1,0,7200);
                        if($login_num >= 5)
						{
                            //$this->edit($user_base_row['user_id'], array("user_state" => 0));
						}
                        $this->msg->setMsg(__('账号或密码不正确'), ErrorCode::E_PASSWORD);
                    }
                    else
                    {

                        $data = $this->doLogin($user_base_row['user_id'], $user_base_row);


                    }
                }

            }
            else
            {
                $this->msg->setMsg(__('账号被封禁'), ErrorCode::E_DISABLED);
            }

        }


        return $data;
    }

	/**
	 * 执行登录操作
	 *
	 * @param  int $user_id 用户账号
	 * @param  array $user_base_row 用户信息
	 * @return array 用户登录数据
	 * @access public
	 */
	public function doLogin($user_id, $user_base_row=array())
	{
		$data = array();

		$User_InfoModel = new User_InfoModel();

		if (!$user_base_row)
		{
			$user_base_row   = $this->getOne($user_id);
		}

		if (!$user_base_row)
		{
			$this->msg->setMsg(__('账号或密码不正确'), ErrorCode::E_ACCOUNT);
		}
		else
		{	

			
			if( !$user_base_row['user_state'] ){
				$this->msg->setMsg(__('账号被封禁'), ErrorCode::E_DISABLED);
			}

			if( $user_base_row['user_state'] == 1 ){
				$this->msg->setMsg(__('账号未激活'), ErrorCode::E_DISABLED);
			}
			
			$user_key = $user_base_row['user_key'];

			$user_key_row               = array();
			/*
			srand((double) microtime() * 1000000);
			$user_key                 = uniqid(rand());
			$user_key_row['user_key'] = $user_key;  //修改密码时候修改,登录暂时不变
			*/

			srand((double) microtime() * 1000000);
			$user_key_row['user_token'] = uniqid(rand());

			if ($this->edit($user_id, $user_key_row) > 0)
			{
				$encrypt_row            = array();
				$encrypt_row['user_id'] = $user_id;

				$encrypt_str = Zero_Perm::encryptUserInfo($encrypt_row, $user_key);
				
				$data = $user_base_row;

				unset($data['user_password']);
				unset($data['user_key']);
				unset($data['user_token']);
				unset($data['user_salt']);

				$data['k']   = $encrypt_str;
				$data['key'] = $encrypt_str;
				$data['rid'] = $_COOKIE[Zero_Perm::getCookieRoleId()]; 
				//登陆完成，登录时间变动
                $now_time=time();
				$user_login_reg_row                        = array();
				$user_login_reg_row['user_lastlogin_time'] = date('Y-m-d H:i:s', $now_time);;
				$User_LoginModel = User_LoginModel::getInstance();
				$User_LoginModel->edit($user_id,$user_login_reg_row);
				//登录完成，积分变动，插件机制
                //login_done
                $PluginManager = Zero_Plugin_Manager::getInstance();
                $PluginManager->trigger('login_done', $user_id);

                $points_login = Base_ConfigModel::getConfig('points_login');

                User_ResourceModel::points($user_id, $points_login, PointsTypeModel::POINTS_TYPE_LOGIN, sprintf(__('登录赠送积分 %s'), $points_login));

                User_InfoModel::experience($user_id, Base_ConfigModel::getConfig('exp_login'), Base_UserLevelModel::EXP_TYPE_LOGIN);


                //判断是否绑定，是否填写地址
                
                $cookie = Zero_Cookie::getInstance();
                
				if ($bind_row = User_BindConnectModel::getInstance()->getBind($user_id, User_BindConnectModel::MOBILE))
				{
				
				}
                
                $user_info_row = $User_InfoModel->getOne($user_id);
                $data['user_avator'] = $user_info_row['user_avatar'];
                
				
				if (!$user_info_row['user_province_id'] || !$user_info_row['user_city_id'] || !$user_info_row['user_county_id'])
				{
                    $cookie->setCookie('as', 0);
                    $data['as'] = 0;
				}
				else
				{
                    $cookie->setCookie('as', 1);
                    $data['as'] = 1;
				}
            }
			else
			{
				$this->msg->setMsg('登录失败');
			}
		}

		return $data;
	}

    public function valid_pass($candidate) {
        $r1='/[A-Z]/';  //uppercase
        $r2='/[a-z]/';  //lowercase
        $r3='/[0-9]/';  //numbers
        $r4='/[~!@#$%^&*()\-_=+{};:<,.>?]/';  // special char

        // if(preg_match_all($r1,$candidate, $o)<1) {
        //     // echo "密码必须包含至少一个大写字母，请返回修改！<br />";
        //     throw new Exception('密码必须包含至少一个大写字母，请返回修改！');
        //     return FALSE;
        // }
        // if(preg_match_all($r2,$candidate, $o)<1) {
        //     //echo "密码必须包含至少一个小写字母，请返回修改！<br />";
        //     throw new Exception('密码必须包含至少一个小写字母，请返回修改！');
        //     return FALSE;
        // }
        // if(preg_match_all($r3,$candidate, $o)<1) {
        //    //echo "密码必须包含至少一个数字，请返回修改！<br />";
        //     throw new Exception('密码必须包含至少一个数字，请返回修改！');
        //     return FALSE;
        // }
        // if(preg_match_all($r4,$candidate, $o)<1) {
        //     //echo "密码必须包含至少一个特殊符号：[~!@#$%^&*()\-_=+{};:<,.>?]，请返回修改！<br />";
        //     throw new Exception('密码必须包含至少一个特殊符号：[~!@#$%^&*()\-_=+{};:<,.>?]，请返回修改！');
        //     return FALSE;
        // }
        // if(strlen($candidate)<8) {
        //     //echo "密码必须包含至少含有8个字符，请返回修改！<br />";
        //     throw new Exception('密码必须包含至少含有8个字符，请返回修改！');
        //     return FALSE;
        // }
        return TRUE;
    }


    /**
	 * 注册
	 *
	 * @param  string $user_account 用户账号
	 * @param  string $user_password 用户密码
	 * @param  mixed $rand_key 验证码, 如果启用,则有值. 是否启用有控制器判断
	 * @param  mixed $verification_code 验证码
	 * @param  mixed $app_id 来源id
	 * @return array 用户登录数据
	 * @access public
	 */
	public function register($user_account, $user_password=null, $rand_key=null, $verification_code=null, $app_id=null, $auto_login=false, $rights_group_id=0, $is_admin=0, $store_id='', $runner = array())
	{


	

		$flag = true;
		$data = array();
		$logintype = $_POST["logintype"]; // 登录方式 	

		if (!$user_account)
		{
			$flag = false;
			$this->msg->setMsg(__('请输入账号'), ErrorCode::E_ACCOUNT);

		}
         
         /****
        if(s('met') != 'doRegisterMobile' && s('met') != 'phoneIn' )
        {
        }
        *****/

            if($logintype == "wxmobileLogin"){
				// 微信小程序授权登录
			}elseif($logintype == "loginmobile" || s('met') == 'phoneIn'){
			  // 手机号加验证码注册登录
			  // 
			}else{
			
					if (!$user_password)
					{
						$flag = false;
						$this->msg->setMsg(__('请输入密码'), ErrorCode::E_PASSWORD);
					}
                    
                    if(!$this->valid_pass($user_password))
					{
            		    $this->msg->setMsg(__('密码不合法'), ErrorCode::E_PASSWORD);
					}

			}


		if ($rand_key)
		{
			if (!$verification_code)
			{
				$flag = false;
				$this->msg->setMsg(__('请输入验证码'), ErrorCode::E_VERIFYCODE);
			}

			$verification_code_flag = Zero_VerifyCode::checkCode($rand_key, $verification_code);

			// if (!$verification_code_flag)
			// {
			// 	$flag = false;
			// 	$this->msg->setMsg(__('验证码错误'), ErrorCode::E_VERIFYCODE);
			// }
		}
		// file_put_contents('66.txt', json_encode(value))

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

				$user_base_reg_row                = array();
				$user_base_reg_row['user_id']     = $user_id;
				$user_base_reg_row['user_account']   = $user_account;

                if($logintype == "wxmobileLogin"){
				// 微信小程序授权登
                  $user_base_reg_row['user_password'] = "";
                
                }elseif($logintype == "loginmobile"){
				   $user_base_reg_row['user_password'] = "";

				}elseif(s('met') != 'doRegisterMobile' || s('met') != 'phoneIn' ) {
                    $user_base_reg_row['user_password']    = md5($user_salt . md5($user_password));
                }
				$user_base_reg_row['user_nickname'] = "user_".$user_id;//$user_account;
				$user_base_reg_row['user_state']   = 2;
				$user_base_reg_row['user_key']  = $user_key;
				$user_base_reg_row['user_salt']  = $user_salt;
    
				$user_base_reg_row['rights_group_id']  = $rights_group_id;
				$user_base_reg_row['user_is_admin']  = $is_admin;
				$user_base_reg_row['store_ids']  = $store_id;
                if($runner){
                    $user_base_reg_row['user_runner']  = $runner['user_runner'];              //是否是骑手
                    $user_base_reg_row['runner_identity_card']  = $runner['identity_card'];   //身份证
                    $user_base_reg_row['runner_temporary_card']  = $runner['temporary_card'];  //暂住证
                    $user_base_reg_row['runner_name']  = $runner['member'];                    //姓名
                    $user_base_reg_row['runner_address']  = $runner['address'];                //住址
                    $user_base_reg_row['runner_dress_ids']  = $runner['dress_ids'];
                }

				srand((double) microtime() * 1000000);
				$user_base_reg_row['user_token']  = uniqid(rand());

				$flag = $this->add($user_base_reg_row);
				array_push($rs_row, $flag);

				$user_login_reg_row                        = array();
				$user_login_reg_row['user_id']           = $user_id;
				$user_login_reg_row['user_reg_time']       = date('Y-m-d H:i:s', $now_time);
				$user_login_reg_row['user_reg_ip']       = $ip;
				$user_login_reg_row['user_lastlogin_time'] = date('Y-m-d H:i:s', $now_time);;
				$user_login_reg_row['user_lastlogin_ip']   = $ip;
				$user_login_reg_row['user_count_login']    = 1;
                
                
                $User_LoginModel = User_LoginModel::getInstance();
				$flag = $User_LoginModel->add($user_login_reg_row);
				array_push($rs_row, $flag);
                
                $user_info_reg_row                        = array();
                $user_info_reg_row['user_id']             = $user_id;
                $user_info_reg_row['user_mobile']         = $user_account;
                $user_info_reg_row['user_level_id']       = 1;
                $user_info_reg_row['user_avatar']         = Base_ConfigModel::getConfig('default_user_avatar');

                if($runner){
                    $user_info_reg_row['user_runner']  = $runner['user_runner'];              //是否是骑手
                }
                $User_InfoModel = User_InfoModel::getInstance();


                $flag = $User_InfoModel->add($user_info_reg_row);
                //var_dump($flag.$user_info_reg_row);die();
                array_push($rs_row, $flag);
                
			

				$Base_App = new Base_AppModel();
				//var_dump($flag);
				if ($app_id && !($base_app_rows = $Base_App->getApp($app_id)))
				{
					/*
					$base_app_row = array_pop($base_app_rows);

					$arr_field_user_app = array();
					$arr_field_user_app['user_account'] = $user_account;
					$arr_field_user_app['app_id'] = $app_id;
					$arr_field_user_app['active_time'] = time();

					$User_App = new User_AppModel();

					//是否存在
					$user_app_row = $User_App->getAppByNameAndAppId($user_account, $app_id);

					if ($user_app_row)
					{
						// update app_quantity
						$app_quantity_row = array();
						$app_quantity_row['app_quantity'] = $user_app_row['app_quantity'] + 1;
						$flag = $User_App->editApp($user_account, $app_quantity_row);
						array_push($rs_row, $flag);
					}
					else
					{

						$flag = $User_App->addApp($arr_field_user_app);
						array_push($rs_row, $flag);

					}

					$User_AppServerModel = new User_AppServerModel();

					$user_app_server_row = array();
					$user_app_server_row['user_account'] = $user_account;
					$user_app_server_row['app_id'] = $app_id;
					$user_app_server_row['server_id'] = $server_id;
					$user_app_server_row['active_time'] = time();

					$flag = $User_AppServerModel->addAppServer($user_app_server_row);
					*/
				}
		
				if (is_ok($rs_row))
				{	

                    //login_done

                    $PluginManager = Zero_Plugin_Manager::getInstance();
                    $PluginManager->trigger('register_done', $user_id);

                    $points_reg = Base_ConfigModel::getConfig('points_reg');
                    User_ResourceModel::points($user_id,  $points_reg, PointsTypeModel::POINTS_TYPE_REG, sprintf(__('注册赠送积分 %s'), $points_reg));
                    User_InfoModel::experience($user_id, Base_ConfigModel::getConfig('exp_reg'), Base_UserLevelModel::EXP_TYPE_REG);


					// 新人注册赠送新人礼包
					$Store_PackageRedenvelopesModel = Store_PackageRedenvelopesModel::getInstance();
					$flag = $Store_PackageRedenvelopesModel->regGiveRedPackge($user_id); //返回信息不加入事务判断

					//分享注册成功，添加红包给主用户
					$share_user_id = i("share"); //主用户ID
					if($share_user_id)
					{
						$Share_RedenvelopesModel = Share_RedenvelopesModel::getInstance();
						$flag = $Share_RedenvelopesModel->shareGiveRedPackge($share_user_id, $user_id, $user_account); //返回信息不加入事务判断
					}
 

                    $flag = true;
					if ($auto_login)
					{
                        //登录
                        $data = $this->doLogin($user_id, $user_base_reg_row);
                        //
                        Zero_VerifyCode::removeCode($rand_key, $verification_code);
                        
					}
					else
					{
                        $data = array('user_id'=>$user_id);
					}
				}
				else
				{
					$flag = false;
				}
			}

		}


		return $data;
	}


	

	/**
	 * 注册
	 *
	 * @param  string $user_account 用户账号
	 * @param  string $user_password 用户密码
	 * @param  mixed $rand_key 验证码, 如果启用,则有值. 是否启用有控制器判断
	 * @param  mixed $verification_code 验证码
	 * @param  mixed $app_id 来源id
	 * @return array 用户登录数据
	 * @access public
	 */
	public function doResetPasswd($user_account, $user_password, $old_password = null, $app_id=0)
	{
		$flag = true;
		$data = array();

		if (!$user_account)
		{
			$flag = false;
			$this->msg->setMsg(__('请输入账号'), ErrorCode::E_ACCOUNT);
			return  false;

		}

		if (!$user_password)
		{
			$flag = false;
			$this->msg->setMsg(__('请输入密码'), ErrorCode::E_PASSWORD);
			return  false;
		}

        if(!$this->valid_pass($user_password))
        {
            $flag = false;
            $this->msg->setMsg(__('密码不合法'), ErrorCode::E_PASSWORD);
            return false;
        }

		if ($flag)
		{
			//检测登录状态
			$user_row = $this->getByAccount($user_account);

			if ($user_row)
			{
				if($old_password)
				{
					$user_salt = $user_row['user_salt'];

					if (md5($user_salt . md5($old_password)) != $user_row['user_password'])
					{
						$flag = false;
						$this->msg->setMsg(__('原密码错误'), ErrorCode::E_PASSWORD);
					}

				}

				if($flag)
				{

					//重置密码
					$user_id          = $user_row['user_id'];
					$reset_passwd_row = array();

					srand((double) microtime() * 1000000);
					$user_key                         = uniqid(rand());
					$user_salt                        = $user_row['user_salt'];

					$reset_passwd_row['user_password']  = md5($user_salt . md5($user_password));
					$reset_passwd_row['user_key']       = $user_key;

					$flag = $this->edit($user_id, $reset_passwd_row);

					if ($flag)
					{
						$msg    = '重置密码成功';
                        $this->msg->setMsg($msg, ErrorCode::E_PASSWORD);
						$status = 200;

					}
					else
					{
						$msg    = '重置密码失败';
                        $this->msg->setMsg($msg, ErrorCode::E_PASSWORD);
						$status = 250;
					}

				}

			}
			else
			{
				$msg    = '用户不存在';
				$status = 250;
                $this->msg->setMsg($msg, ErrorCode::E_PASSWORD);
			}
		}
		else
		{
			$msg    = '密码不能为空';
			$status = 250;
            $this->msg->setMsg($msg, ErrorCode::E_PASSWORD);
		}
        
        // 改造一下，把密码密码修改成功以后，把修改后的key返回
        if($flag){
           $data = array() ;
           $data["user_password"] = $reset_passwd_row['user_password']  ;
           // 密码设置成功，重新设置登录一下。设置一下key
		   $encrypt_row = array();
		   $encrypt_row['user_id'] = $user_id;
		   $encrypt_str = Zero_Perm::encryptUserInfo($encrypt_row, $user_key );
		   $data["key"]  = $encrypt_str ;


        }else{
           $data = false ;
        }
		return $data;
	}



	// apache AllowEncodedSlashes 允许URL中对路径分隔符进行编码, AllowEncodedSlashes 经常和pathinfo配合使用

	public function checkUserToken($user_token)
	{
		$user_row = array();

		$crond = array();
		$crond['user_token'] = $user_token;

		$user_rows = $this->find($crond);

		if ($user_rows)
		{
			$user_row = array_pop($user_rows);

			//验证后, 重置
			srand((double) microtime() * 1000000);

			$user_key_row               = array();
			$user_key_row['user_token'] = uniqid(rand());

			if ($this->edit($user_row['user_id'], $user_key_row) > 0)
			{

			}
		}

		return $user_row;
	}


	public function shopCookie($user_id,$user_key){
		$encrypt_row            = array();
		$encrypt_row['user_id'] = $user_id;
		$encrypt = Zero_Perm::encryptUserInfo($encrypt_row, $user_key);
		return $encrypt;
	}

	// 根据用户id,自动登陆刷新
	public  static  function  autoLoginByUid($user_id=0){
		if($user_id >0){

		}else{
			return false;
		}
		$data = array();
		$User_BaseModel = new User_BaseModel();
		$user_base_row   = $User_BaseModel->getOne($user_id);
		if($user_base_row ){

		}else{
			return false ;
		}
		if( !$user_base_row['user_state'] ){
			return false ;
		}
		if( $user_base_row['user_state'] == 1 ){
			return false ;
		}
		$user_key = $user_base_row['user_key'];

		$encrypt_row            = array();
		$encrypt_row['user_id'] = $user_id;
		$encrypt_str = Zero_Perm::encryptUserInfo($encrypt_row, $user_key);
		Zero_Perm::checkLogin();
		return  true ;

	}


}
?>
