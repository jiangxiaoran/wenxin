<?php

header("Content-Type:text/html;charset=utf-8");

class LoginCtl extends Zero_AppController
{

	const USER_ROLE_ADMIN         = 1;    //管理员
    const USER_ROLE_STORE         = 2;    //店主
    const USER_ROLE_CHAIN         = 3;    //门店
    const USER_ROLE_SUBSITE       = 4;    //分站
    const USER_ROLE_CASHIER       = 5;    //收银员
    const USER_ROLE_WAITER        = 6;    //服务员

    /**
     * layout数据初始化, layoutdata只能在layout view中调用， 控制器 不可以调用
     *
     * @access public
     */
    protected function getLayoutData()
    {
        $layout_data['site_company_name']            = Base_ConfigModel::getConfig('site_company_name');
        $layout_data['site_tel']            = Base_ConfigModel::getConfig('site_tel');
        $layout_data['site_email']            = Base_ConfigModel::getConfig('site_email');
        $layout_data['site_address']            = Base_ConfigModel::getConfig('site_address');
        //$layout_data['site_hotline']            = Base_ConfigModel::getConfig('site_hotline');
        
        $layout_data['icp_number']            = Base_ConfigModel::getConfig('icp_number');
        $layout_data['copyright']             = Base_ConfigModel::getConfig('copyright');
        

        $layout_data['statistics_code']     = Base_ConfigModel::getConfig('statistics_code');
        
        
        
        return $layout_data;
    }
    
    public function getConnectInfo()
    {
        $connect_row = array();

        $Base_ConfigModel = new Base_ConfigModel();
        $data['connect'] = $Base_ConfigModel->getConfigFormatByType(array('connect'));

        if ($data['connect']['mobile_status']['config_value'])
        {
            $item = array();
            $item['url'] = urlh(Zero_Registry::get('index_page'), 'Connect_Weixin', 'login') . LoginModel::callbackStr();
            $item['icon'] = 'sms';

            $connect_row['items'][] = $item;
            $connect_row['sms']= 1;
            $connect_row['sms_url']= $item['url'];
        }

        if ($data['connect']['weixin_status']['config_value'])
        {
            $item = array();
            $item['url'] = urlh(Zero_Registry::get('index_page'), 'Connect_Weixin', 'login') . LoginModel::callbackStr();
            $item['icon'] = 'weixin';

            $connect_row['items'][] = $item;
            $connect_row['weixin']= 1;
            $connect_row['weixin_url']= $item['url'];
        }

        if ($data['connect']['qq_status']['config_value'])
        {
            $item = array();
            $item['url'] = urlh(Zero_Registry::get('index_page'), 'Connect_Qq', 'login') . LoginModel::callbackStr();
            $item['icon'] = 'qq';

            $connect_row['items'][] = $item;
            $connect_row['qq']= 1;
            $connect_row['qq_url']= $item['url'];

        }

        if ($data['connect']['weibo_status']['config_value'])
        {
            $item = array();
            $item['url'] = urlh(Zero_Registry::get('index_page'), 'Connect_Weibo', 'login') . LoginModel::callbackStr();
            $item['icon'] = 'weibo';

            $connect_row['items'][] = $item;
            $connect_row['weibo']= 1;
            $connect_row['weibo_url']= $item['url'];

        }

        $this->render('login', $connect_row);
    }

    public function index()
    {
        $callback = LoginModel::checkCallback();
        
        $Base_ConfigModel = new Base_ConfigModel();
        $data['connect'] = $Base_ConfigModel->getConfigFormatByType(array('connect'));

        $layouts = strpos($callback,"administrator.php") ? "sysLogin" : "login";
        $layouts == "sysLogin" ? $this->setMet('sysLogin') : $this->setMet('login');
        $this->render($layouts, $data);
        
        return get_defined_vars();
    }
    
	public function login()
	{
        $callback = LoginModel::checkCallback();

        $Base_ConfigModel = new Base_ConfigModel();
		$data['connect'] = $Base_ConfigModel->getConfigFormatByType(array('connect'));
        $layouts = strpos($callback,"administrator.php") ? "sysLogin" : "login";
        $layouts == "sysLogin" ? $this->setMet('sysLogin') : $this->setMet('login');
		$this->render($layouts, $data);

        return get_defined_vars();
	}
 
	public function register()
	{
	    //$this->redirect(url('Login', 'register_mobile').LoginModel::callbackStr(true));
        $callback = LoginModel::checkCallback();

        $Base_ConfigModel = new Base_ConfigModel();
		$data['connect'] = $Base_ConfigModel->getConfigFormatByType(array('connect'));
        //die("B");
		$this->render('login', $data);
	}

    public function register_mobile()
    {
        LoginModel::checkCallback();

        $Base_ConfigModel = new Base_ConfigModel();
        $data['connect'] = $Base_ConfigModel->getConfigFormatByType(array('connect'));
        $this->render('login', $data);
    }

	public function findpwd()
	{
		LoginModel::checkCallback();

        $step = i('step', 1);
        $data = array();

		$this->render('login' ,$data);
	}


	public function findpwdStepTwo()
	{
//		LoginModel::checkCallback();

        $data = array();
        //修改密码第二步

        $rand_key = s('rand_key', null);
        $verify_code = s('verify_code', null);
        $user_account = s('user_account', null);
//        file_put_contents('66.txt',json_encode($user_phone));
        $user_account= urldecode($user_account);
        $channel = strtolower(s('channel', 'mobile'));
//        if ($channel == 'mobile'){
//            $isNext = 1;
//            $verification_code_flag = VerifyCode::checkCode($channel_verify_key, $channel_verify_code, $isNext);
//        }else{
//            $verification_code_flag = Zero_VerifyCode::checkCode($channel_verify_key, $channel_verify_code);
//        }
        $verification_code_flag = Zero_VerifyCode::checkCode($rand_key, $verify_code);
        $data['channel_verify_key'] = $user_account;
        $data['channel'] = $channel;
        $msg = __('操作成功');
        $status = 200;

        //验证码验证
        if (!$verification_code_flag || !$verify_code) {

            $data['error'] = __('验证码错误');
            $msg = __('验证码错误');
            $status = 250;
        }
        $user_base_row = LoginModel::getInstance()->getByAccount($user_account);
        //用户信息验证
        if (!$user_base_row || !$user_account) {
            $user_base_row = LoginModel::getInstance()->getByAccount1($user_account);
            if(!$user_base_row || !$user_account)
            {
                $data['error'] = __('用户名错误');
                $msg = __('用户名错误');
                $status = 250;
            }

        }
		else
		{
			$user_id = $user_base_row['user_id'];
			$column_data = array('user_id' => $user_id, 'bind_active' => 1);

			//修改方式

			$column_data['bind_type:in'] = array(User_BindConnectModel::MOBILE, User_BindConnectModel::EMAIL);

			$bind_row = User_BindConnectModel::getInstance()->find($column_data);



			if ($bind_row) {
				$current_type = current($bind_row)['bind_type'];
				$current_bind_id = current($bind_row)['bind_id'];
				$next_bind_id = next($bind_row)['bind_id'];

				$data['user_id'] = $user_id;
				$data['channel'] = $channel;
				$data['canChange'] = count($bind_row) == 2 ? true : false;

				//仅仅只有一种方式可以选择时
				if (!$data['canChange']){
					$data['channel_verify_key'] = $current_bind_id;
					$data['channel'] = $current_type == User_BindConnectModel::MOBILE ? 'mobile' : 'email';
				}

				//多种修改方式时
				if (($current_type == User_BindConnectModel::MOBILE && $data['channel'] == 'mobile') || ($current_type == User_BindConnectModel::EMAIL && $data['channel'] != 'mobile')){
					$data['channel_verify_key'] = $current_bind_id;
				} else {
					$data['channel_verify_key'] = $next_bind_id;
				}

			} else {
				if ($channel == 'mobile') {
					$data['error'] = __('未绑定手机, 无法通过手机验证找回密码');
                    $msg = __('未绑定手机, 无法通过手机验证找回密码');
                    $status = 250;
				} else {
					$data['error'] = __('未绑定邮箱, 无法通过邮箱验证找回密码');
                    $msg = __('未绑定邮箱, 无法通过邮箱验证找回密码');
                    $status = 250;
				}
			}

		}

		$this->render('login' ,$data,$msg,$status);
	}

    public function findpwdStepThree()
    {
        LoginModel::checkCallback();

        $data = array();
        //修改密码第二步
        $channel_verify_key = s('channel_verify_key', null);
        $channel_verify_code = s('channel_verify_code', null);
        $channel = strtolower(s('channel', null));



        if ($channel == 'mobile'){
            $isNext = 1;
            $verification_code_flag = VerifyCode::checkCode($channel_verify_key, $channel_verify_code, $isNext);
        }else{
            $verification_code_flag = Zero_VerifyCode::checkCode($channel_verify_key, $channel_verify_code);
        }


        if ($verification_code_flag == false || !$channel_verify_code || !$channel_verify_key)
        {
            if ($channel == 'mobile'){
                $data['error'] =  __('手机验证码错误或过期！');
            } else {
                $data['error'] =  __('邮件验证码错误或过期！');
            }
        }

        $this->render('login' ,$data);
    }


    //修改密码
    public function setNewPassword()
    {
        $pwd = trim(s('pwd', ''));
        $channel_verify_key = s('channel_verify_key', null);
        $channel_verify_code = s('channel_verify_code', null);
        $channel = strtolower(s('channel', null));

        $data = array();

        if (!$pwd) {
            $msg = __('密码不可为空！');
            $status = 250;
        } else {

            if ($channel == 'mobile'){
                $isNext = 1;
                $verification_code_flag = VerifyCode::checkCode($channel_verify_key, $channel_verify_code, $isNext);
            }else{
                $verification_code_flag = Zero_VerifyCode::checkCode($channel_verify_key, $channel_verify_code);
            }
           // $verification_code_flag = Zero_VerifyCode::checkCode($channel_verify_key, $channel_verify_code);
            if ($verification_code_flag !== false) {

                $user_row = User_BindConnectModel::getInstance()->find(array('bind_id'=>$channel_verify_key, 'bind_active'=>1, 'bind_type'=> User_BindConnectModel::MOBILE));
                $user_id = current($user_row)['user_id'];

                $user_account_row = User_BaseModel::getInstance()->getOne($user_id);
                $user_account = $user_account_row['user_account'];

                $LoginMode = new LoginModel();
                $flag = $LoginMode->doResetPasswd($user_account, $pwd);

                if($flag !== false)
                {
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $msg = $LoginMode->msg->getMsg();
                    $status = 250;
                }
            } else {
                $msg = __('操作失败');
                $status = 250;
            }
        }


        $this->render('user', $data, $msg, $status);
    }

	/**
	 * 自动绑定,随机账号,账号可以修改. 或者采用现有模式, 确定绑定或者注册
	 * 手机注册,邮箱注册,必须验证激活! 无账号注册,可以用户修改用户名当做账号.
	 *
	 * @access public
	 */
	public function select()
	{
		LoginModel::checkCallback();


		//如果不强调绑定的话，此处可以自动创建新账号，自动登录。
		if (true)
		{
			$user_account = s('nickname');
			//判断用户是否存在
			$user_account = $user_account . rand(1000, 9999);

			$user_password = '';

			$LoginModel  = new LoginModel();

			$LoginModel->sql->startTransaction();
			$data = $LoginModel->register($user_account, $user_password);

			if ($data && $LoginModel->sql->commit())
			{
				$msg = __('注册成功');
				$callback_url = LoginModel::checkCallback(true);
				$data['callback_url'] = $callback_url;

				//connect绑定操作
				$User_BindConnectModel = new User_BindConnectModel();
				$User_BindConnectModel->bind(Zero_Perm::getUserId(), s('t'));
			}
			else
			{
				$LoginModel->sql->rollBack();
				$msg = __('创建用户信息失败');
				$msg = $LoginModel->msg->getMsg();
			}

			if ($data)
			{
				$status = 200;
			}
			else
			{
				$status = 250;
			}
		}
        
        $this->render('login', $data);
	}

	/**
	 * 手机获取注册码
	 *
	 * @access public
	 */
	public function getRegCode()
	{
		$mobile = s('user_mobile');
		$user_account = s('user_account');

		$data = array();

		$data['verify_code'] = rand(1000, 9999);

		$cache = Zero_Cache::create();
		$cache->save($data['verify_code'], $user_account);

		//发送短消息
		$contents = sprintf('您的验证码是：%s。请不要把验证码泄露给其他人。如非本人操作，可不用理会！', $data['verify_code']);

		$result = Zero_Utils_Sms::send($mobile, $contents);

		{
			if (true)
			{
				$msg    = 'success';
				$status = 200;
			}
			else
			{
				$msg    = '失败';
				$status = 250;
			}

		}

		$this->render('login', $data, $msg, $status);
	}


	/**
	 * 手机获取找回密码验证码
	 *
	 * @access public
	 */
	public function getResetPasswdCode()
	{
		$mobile = s('user_mobile');
		$user_account = s('user_account');

		//判断用户是否存在  $mobile
		if (true)
		{
			$data = array();

			$data['verify_code'] = rand(1000, 9999);

			$cache = Zero_Cache::create();
			$cache->save($data['verify_code'], $user_account);

			//发送短消息
			$contents = sprintf('您的验证码是：%s。请不要把验证码泄露给其他人。如非本人操作，可不用理会！', $data['verify_code']);

			$result = Zero_Utils_Sms::send($mobile, $contents);

			{
				if (true)
				{
					$msg    = 'success';
					$status = 200;
				}
				else
				{
					$msg    = '失败';
					$status = 250;
				}

			}
		}
		else
		{
			$msg    = '账号或密码不正确';
			$status = 250;
		}

		$this->render('user', $data, $msg, $status);
	}

	/**
	 * 手机获取找回密码-尚未正确
	 *
	 * @access public
	 */
	public function doResetPassword()
	{
		$app_id = s('app_id_from', null);
		$rand_key = s('rand_key', null);
		$verify_code = s('verify_code', null);

		$user_account   = s('user_account');
		$user_mobile    = s('user_mobile');
		$user_password    = s('user_password');

		if (!$user_mobile)
		{
			throw  new Zero_Exception_Protocol('手机号不能为空');
			return false;
		}


		if ($rand_key)
		{
			if (!$verify_code)
			{
				$flag = false;
				$this->msg->setMsg(__('请输入验证码'), ErrorCode::E_VERIFYCODE);
			}

			$verification_code_flag = Zero_VerifyCode::checkCode($rand_key, $verify_code);

			if (!$verification_code_flag)
			{
				$flag = false;
				$this->msg->setMsg(__('验证码错误'), ErrorCode::E_VERIFYCODE);
			}
		}

		if ($verify_code)
		{
			//用户是否存在
			$LoginModel  = new LoginModel();

			$LoginModel->sql->startTransaction();
			$data = $LoginModel->doResetPasswd($user_account, $user_password, null, $app_id);

			if ($data && $LoginModel->sql->commit())
			{
				$msg = __('修改密码成功');

				$callback_url = LoginModel::checkCallback(true);
				$data['callback_url'] = $callback_url;

				Zero_VerifyCode::removeCode($rand_key, $verify_code);

			}
			else
			{
				$LoginModel->sql->rollBack();
				$msg = __('修改密码失败');
				$msg = $LoginModel->msg->getMsg();
			}

			if ($data)
			{
				$status = 200;
			}
			else
			{
				$status = 250;
			}
		}
		else
		{
			$msg    = '验证码不能为空';
			$status = 250;
		}

		$this->render('user', $data, $msg, $status);
	}

	//如果不需要验证码, 则$rand_key $verify_code 为null即可
	public function doRegister()
	{
		$app_id = i('app_id_from', 0);
		$user_account = s('user_account', null);
		$user_password  = s('user_password', null);
		$rand_key = s('rand_key', null);
		$verify_code = s('verify_code', null);
        $channel_verify_code=s("channel_verify_code",s("auth_code"));
		$password_confirm = s('password_confirm', null);

		$regType = s('regType', "mobile"); // 账号注册方式 mobile ： 手机注册  account ：账号密码注册

		$LoginModel  = new LoginModel();
		if($regType){

		}else{
			$regType = "mobile" ;
		}
        
		if (!$user_account)
		{
			throw  new Zero_Exception_Protocol('请输入账号', ErrorCode::E_ACCOUNT);
			return false;
		}

		if (!$user_password)
		{
			throw  new Zero_Exception_Protocol('请输入密码', ErrorCode::E_PASSWORD);
			return false;
		}


		if(!$LoginModel->valid_pass($user_password))
		{
            throw  new Zero_Exception_Protocol('密码不合法', ErrorCode::E_PASSWORD);
			return false;
		}


		if (!$rand_key)
		{
			throw  new Zero_Exception_Protocol('程序非法请求, 检测验证码键值');
			return false;
		}

		if (!$verify_code)
		{
			throw  new Zero_Exception_Protocol('请输入验证码', ErrorCode::E_VERIFYCODE);
			return false;
		}

		if($regType == "mobile"){

			 // 验证一下手机格式
             if(!Zero_Utils_String::isMobile($user_account)){
                 
                throw  new Zero_Exception_Protocol('手机格式错误');
                return false;
             }

             // 验证一下手机短信验证码
            if(VerifyCode::checkCode($user_account, $channel_verify_code) == false)
            {
                throw  new Zero_Exception_Protocol('短信验证码错误');
                return false;
            }
           

		}else{
          
          throw  new Zero_Exception_Protocol('注册方式不能为空');
		  return false;

		}


		//用户是否存在
		

		$LoginModel->sql->startTransaction();
		$data = $LoginModel->register($user_account, $user_password, $rand_key, $verify_code, $app_id, true);
	
		if($data){
			$flag = true;
			$data['user_level_name'] = "V1";
            // 如果验证码存在，并且是手机号，则绑定手机号
            if($regType == "mobile"){
               $data_bind['bind_id'] = $user_account;
               $data_bind['bind_access_token'] = $channel_verify_code;
               $yanZ = true ;
               $flag1 = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data_bind, $data['user_id'],$yanZ);  
                $flag = $flag && $flag1 ;

			}


		}
        
      
		/*
		//修改用户所在地
		$user_info_row = array();
		$user_info_row['user_province_id'] = $user_province_id;
		$user_info_row['user_city_id'] = $user_city_id;
		$user_info_row['user_county_id'] = $user_county_id;

		$flag = User_InfoModel::getInstance()->edit($data['user_id'], $user_info_row);
		*/
	
		if ($data && $flag && $LoginModel->sql->commit())
		{
            {
                //初次注册
                $message_id = 'registration-of-welcome-information';
                $args = array();
                
                Message_TemplateModel::getInstance()->sendNoticeMsg($data['user_id'], 0, $message_id, $args);
            }
            
			//connect绑定操作
			$User_BindConnectModel = new User_BindConnectModel();
            //$User_BindConnectModel->bind(Zero_Perm::getUserId(), s('t'));
            $User_BindConnectModel->bind($data['user_id'], s('t'));
			
			/*
			//分配用户所属门店

            if ($chain_id = User_BaseModel::getSourceChainId())
            {
                User_BaseModel::addSourceChainId($data['user_id'], $chain_id);
            }
            else
            {
                //计算附近的门店
                $ip = get_ip();
                $coord = Zero_Utils_Ip::getLatAndLngByIp($ip);
                
                if ($coord)
                {
                    $chain_list = Chain_BaseModel::getInstance()->getNearChain($coord['lat'], $coord['lng'], null, 999999999);
                    
                    if ($chain_list['items'])
                    {
                        $chain_id = $chain_list['items'][0]['chain_id'];
                        
                        if ($chain_id)
                        {
                            User_BaseModel::addSourceChainId($data['user_id'], $chain_id);
                        }
                    }
                }
            }
            */
            
			//分销用户来源 - 平台推广员功能，佣金平台出
			if (Base_ConfigModel::ifPlantformFx())
			{
				User_BaseModel::addSourceUserId($data['user_id']);
			}

            //店铺销售员
			if (Base_ConfigModel::ifStoreFx())
			{
				User_BaseModel::addStoreSourceUserId($data['user_id']);
			}
            
            $msg = __('注册成功');
            $callback_url = LoginModel::checkCallback(true);
            $data['callback_url'] = $callback_url;
        }
		else
		{
			$LoginModel->sql->rollBack();
			$msg = __('创建用户信息失败');
			$msg = $LoginModel->msg->getMsg();
		}

		if ($data)
		{
			$status = 200;
		}
		else
		{
			$status = 250;
		}

		$this->render('user', $data, $msg, $status);
	}

	public function doLogin()
	{
		$user_account   = trim(s('user_account', null));

        if(!$user_account){

           return $this->render('user', array(), __('请输入正确的登录账号！'), 250);
        } 

		$user_password  = s('user_password', null);
        $auth_code      = s('auth_code', null);
		$user_account   = strtolower($user_account);
		$LoginModel     = new LoginModel();

        $user_base_row   = $LoginModel->getByAccount($user_account);

    
		if ($user_base_row)
		{
            $data            = $LoginModel->login($user_account, $user_password, $auth_code, 'register');
            if($data){
                $user_id        = $data['user_id'];
                $data['uid']    = $data['user_id'];
                $data['name']   = $data['user_account'];
                $data['avator'] = $data['user_avator'];
                $data['rid']    = $data['rid'];
                $data['ukey']   = $data['key'];
               
                $status = 200;
                $msg = $LoginModel->msg->getMsg();
    
                $callback_url = LoginModel::checkCallback(true);
                $data['callback_url'] = $callback_url;
    
                //connect绑定操作
                $User_BindConnectModel = new User_BindConnectModel();
                $User_BindConnectModel->bind($user_id, s('t'));
            }else{
                return $this->render('user', array(), __('登录错误！'), 250);
            }
		
		}else{

			$data = array();
			$status = 250;
			$msg = $LoginModel->msg->getMsg();

            $user_base_row   = $LoginModel->getByAccount($user_account);
			// 账号不存在就注册一个
            // if($msg[0]['code'] == "9001")
            if(!$user_base_row)
            {
                
				// 手机验证登录
                $verification_code = s("auth_code");// 手机验证码
				$logintype = s("logintype"); // 登方式  mbbile 手机验证码登录
				// $logintype = "loginmobile";
				$_POST["logintype"] = $logintype ;
				//通过短信验证码登
				// mobile start
				if($logintype == "loginmobile"){
				
					if(!VerifyCode::checkCode($user_account, $verification_code))
					{

                        $status = 250 ;
                        $msg = "短信验证码错误" ;
                        $data = array();
                        return $this->render('user', $data, $msg, $status);
					}



					$LoginModel->sql->startTransaction();
					$flag = true;

					$data = $LoginModel->register($user_account);
					$user_id = $data['user_id'];
		
                    // $LoginModel->sql->commit();
                    // return $this->render('user', $data, $msg, 200);

					//分销用户来源 - 平台推广员功能，佣金平台出
					//User_BaseModel::addSourceUserId($user_id);
					if($user_id){


						$res  = $LoginModel->doLogin($user_id);
						$data =  $data  + (array)$res ;

						$status = 200;
						$msg = "用户登录成功";
						$flag = $flag && true ;
					}else{
						$status = 250;
						$msg = "用户登录失败";
						$flag = $flag && false ;
					} 

					  if( $data['user_id']){
					
						//分销用户来源 - 平台推广员功能，佣金平台出
						if (Base_ConfigModel::ifPlantformFx())
						{
							User_BaseModel::addSourceUserId($data['user_id']);
						}

						//店铺销售员
						if (Base_ConfigModel::ifStoreFx())
						{
							User_BaseModel::addStoreSourceUserId($data['user_id']);
						}

					}
					
				  //绑定手机号
				   if($status == 200){
                        $User_BindConnectModel = new User_BindConnectModel();
                        // 绑定手机号
                        if (Zero_Utils_String::isMobile($user_account))
                        {
                            $bind_id = $user_account ;
                            $where   = array();
                            $where["bind_id"]   = $bind_id ;
                            $where["bind_type"] = User_BindConnectModel::MOBILE ;
                            $bind_row = User_BindConnectModel::getInstance()->findOne($where);
                            if(!$bind_row){
                                //  不存在就添加手机号信息
                                $bind_row = array();
                                $bind_row["bind_active"] = "1";
                                $bind_row["user_id"]     = $user_id ;
                                $bind_row["bind_type"]   = User_BindConnectModel::MOBILE ;
                                $bind_row["bind_id"]     = $bind_id ;
                                $bind_row["bind_openid"] = $bind_id ;

                                $flag1 = User_BindConnectModel::getInstance()->add($bind_row);
                                $flag  = $flag1 && true ;
                            }
                        }
				   }


					if( $flag !== false && $LoginModel->sql->commit() )
					{
			   
						$status = 200 ;
						$msg = "登录成功" ;
		
					}else{
						$status = 250 ;
						$msg = "登陆失败" ;
						$LoginModel->sql->rollBack();
					}

				}
                // else{
                //     $status = 250 ;
                //     $msg = "注册类型错误！"; 
                //     $data = array();
                //     return $this->render('user', $data, $msg, $status);
                // }
				// mobileend
                
            }

		}
		
		$this->render('user', $data, $msg, $status);
	}

    public function tologin()
    {
        $user_name = s('user_account');
        $user_password = s('user_password');
        $user_name = strtolower($user_name);
        $LoginModel  = new LoginModel();
        $data   = $LoginModel->login($user_name, $user_password);

        if( $data ){

            $user_row          = $data;
            $user_id           = $user_row['user_id'];
            $data_rs['uid']    = $user_row['user_id'];
            $data_rs['name']   = $user_row['user_account'];
            $data_rs['avator'] = $user_row['user_avator'];
            $data_rs['rid']    = $user_row['rid'];
            $data_rs['ukey']   = $user_row['key'];

            if( $user_row['user_is_admin'] ){
                $data_rs['rid'] = 1;
            } else {
                if( ($store_id = Zero_Perm::getStoreId()) || ($store_id = $user_row['store_ids'][0]) ){
                    $store_base = Catering_Store_BaseModel::getInstance()->getOne( $store_id );

                    //可以不用同步店铺信息 直接用商城的店铺信息
                    if( !$store_base ){

                        $store_row = Store_BaseModel::getInstance()->getOne( $store_id );
                        $store_base_row['store_id'] = $store_id;
                        $store_base_row['user_id']  = $user_id;
                        $store_base_row['store_name']  = $store_row['store_name'];
                        $store_base_row['store_logo']  = $store_row['store_logo'];
                        $store_base_row['store_banner']  = $store_row['store_banner'];
                        $store_base_row['store_description']  = $store_row['store_description'];
                        $store_base_row['store_area']  = $store_row['store_area'];
                        $store_base_row['store_address']  = $store_row['store_address'];
                        $store_base_row['district_ids']  = $store_row['district_ids'];
                        $store_base_row['district_id']  = $store_row['district_id'];
                        $store_base_row['store_latitude']  = $store_row['store_latitude'];
                        $store_base_row['store_longitude']  = $store_row['store_longitude'];
                        $store_base_row['store_status']  = $store_row['store_status'];
                        $store_base_row['store_time']  = $store_row['store_time'];
                        $store_base_row['store_end_time']  = $store_row['store_end_time'];

                        $flag = Catering_Store_BaseModel::getInstance()->add( $store_base_row );

                        if( $flag !== false ){
                            $status = 250;
                            $msg = __('店铺初始化失败！');

                        }
                    }
                    $data_rs['rid'] = 2;
                } else {

                    //判断服务员端
                    $waiter_info = Catering_Store_WaiterModel::getInstance()->getOne( $user_id );
                    if( $waiter_info ){
                        $data_rs['rid'] = 6;
                    }
                }
            }

            $status = 200;
            $msg = $LoginModel->msg->getMsg();

            $callback_url = LoginModel::checkCallback(true);
            $data['callback_url'] = $callback_url;

            //connect绑定操作
            $User_BindConnectModel = new User_BindConnectModel();
            $User_BindConnectModel->bind($user_id, s('t'));


        } else {
            $data_rs = array();
            $status = 250;
            $msg = __('登录信息有误！');
        }

        $this->render('default', $data_rs, $msg, $status);
    }

	public function tokenLogin(){
		$user_token = s('user_token');

		$LoginModel  = new LoginModel();
		$user_base_row = $LoginModel->checkUserToken($user_token);
		if ( $user_base_row )
		{
			$data = $LoginModel->doLogin($user_base_row['user_id'], $user_base_row);
			if ($data)
			{
				$status = 200;
				$msg = $LoginModel->msg->getMsg();
				$callback_url = LoginModel::checkCallback(true);
				$data['callback_url'] = $callback_url;
			}
			else
			{
				$status = 250;
				$msg = $LoginModel->msg->getMsg();
			}

		}
		else
		{
			$msg = __('token错误');
			$status = 250;
		}

		$this->render('user', $data, $msg, $status);
	}

	/*
	 * 用户退出
	 *
	 *
	 */
	public function logout()
	{
		Zero_Perm::removeUserInfo();
        
        $url = s('callback', Zero_Registry::get('url'));

        $this->redirect($url);
	}

	/*
	 * 检测用户登录, 通过u 和 k   子站登录后验证, 废弃,不这么使用.
	 */
	public function getUser()
	{
		if (Zero_Perm::checkUserPerm())
		{
			$msg = '数据正确';
			$status = 200;
			$data = Zero_Perm::getUserRow();
		}
		else
		{
			$msg = '权限错误';
			$status = 250;
			$data = array();
		}

		$this->dataModel->addBody(100, $data, $msg, $status);
	}

    public function checkMobileOrEmail()
    {

        $channel_verify_key = s('channel_verify_key', null);
        $channel_verify_code = s('channel_verify_code', null);
        $channel = strtolower(s('channel', null));
        $data = array();

        if ($channel == 'mobile') {
            $isNext = 1;
            $verification_code_flag = VerifyCode::checkCode($channel_verify_key, $channel_verify_code, $isNext);
        }
        else
        {
            $verification_code_flag = Zero_VerifyCode::checkCode($channel_verify_key, $channel_verify_code);
        }


        //手机验证码检测
        if (!$channel_verify_key || !$channel_verify_code || $verification_code_flag == false) {
            if ($channel == 'mobile') {
                $msg = __('短信验证码错误');
            } else {
                $msg = __('邮箱验证码错误');
            }
            $status = 250;
        } else {
            $msg = __('操作成功');
            $status = 200;
        }


        $this->render('user', $data, $msg, $status);
    }


	/*
	 * 子站登录后验证 user_token
	 */
    public function checkLogin()
    {
        $this->getUserByToken();
    }
	
	public function getUserByToken()
	{
		//user_token,  根据用户传入的user_token, 判断是否正确.
		$user_token = s('user_token');


		$LoginModel  = new LoginModel();

		$data = array();

		if ($data = $LoginModel->checkUserToken($user_token))
		{
			unset($data['user_password']);
			unset($data['user_key']);
			unset($data['user_token']);
			unset($data['user_salt']);
   
			$msg = '数据正确';
			$status = 200;
		}
		else
		{
			$msg = __('token错误');
			$status = 250;
		}
        
        
        $this->render('user', $data, $msg, $status);
	}
	
    /**
     * 用户协议
     */
    public function protocol()
    {
        $this->render('login', array());
    }
    
    
    
    /**
     * 用户消息
     *
     * @access public
     */
    public function doRegisterWechatAccount()
    {
        $user_id = Zero_Perm::getUserId();
    
        $User_InfoModel = User_InfoModel::getInstance();
    
        $User_InfoModel->sql->startTransaction();

        $data['bind_id'] = s('mobile');
        $data['bind_access_token'] = s('auth_code');
    
        $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data);
    
        $data_rs['bind_type'] = User_BindConnectModel::MOBILE;
    
        $data_rs['bind_id'] = strHandel(User_BindConnectModel::MOBILE, $data['bind_id']);
    
        if ($flag !== false)
        {
			/*
            //修改用户密码及区域问题。
            //修改用户所在地
            $user_province_id = i('user_province_id');
            $user_city_id = i('user_city_id');
            $user_county_id = i('user_county_id');
            
            $user_info_row = array();
            $user_info_row['user_province_id'] = $user_province_id;
            $user_info_row['user_city_id'] = $user_city_id;
            $user_info_row['user_county_id'] = $user_county_id;
    
            $flag1 = User_InfoModel::getInstance()->edit($user_id, $user_info_row);
			*/
			$flag1 = true;
            
            if ($flag1 !== false)
            {
                //更改密码
                $user_account = Zero_Perm::$row['user_account'];
                $user_password = s('user_password');
    
                $LoginModel  = new LoginModel();
                $flag1 = $LoginModel->doResetPasswd($user_account, $user_password);
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
    
            $flag1 = false;
        }
    
        if ($flag!==false && $flag1!==false && $User_InfoModel->sql->commit())
        {
            $msg = __('绑定成功');
            $status = 200;
    
    
    
            $cookie = Zero_Cookie::getInstance();
            $cookie->setCookie('as', 1);
            $data['as'] = 1;
            
        }
        else
        {
            $User_InfoModel->sql->rollBack();
            
            $msg = __('绑定失败');
            $status = 250;
        }
        
    
        $this->render('user', $data_rs, $msg, $status);
    }

    /**
	 * wap 第三方登录接口
	 * @param  string data 用户信息数组
	 * @param
	 * @return type
	 */
	public function connect()
	{
		
		// $bind_id = request_string('bind_id');
		// $access_token = request_string('access_token');
		// $openid = request_string('openid');
		// $bind_avator = request_string('bind_avator');
		// $bind_nickname =  request_string('bind_nickname');
		// $bind_gender = request_int('bind_gender');
		// $ty = request_string('type'); //qq,weixin,weibo
		$_REQUEST['redirect'] = sprintf('%s/%s', Zero_Registry::get('wap_url'), '#/pages/user/user');

		$access_token_row['bind_id'] = request_string('bind_id');
		$access_token_row['access_token'] = request_string('access_token');
		$access_token_row['openid'] = request_string('openid');
		$access_token_row['bind_avator'] = request_string('bind_avator');
		$access_token_row['bind_nickname'] =  request_string('bind_nickname');
		$access_token_row['bind_gender'] = request_int('bind_gender');
		$ty = request_string('type','weixin'); //qq,weixin,weibo


		if($ty == 'qq')
		{
			$type = User_BindConnectModel::QQ;
		}
		if($ty == 'weixin')
		{
			$type = User_BindConnectModel::WEIXIN;
		}
		if($ty == 'weibo')
		{
			$type = User_BindConnectModel::SINA_WEIBO;
		}
		
		$login_flag = false;

		//判断当前登录账户
		if (Zero_Perm::checkUserPerm())
		{
			$user_id = Zero_Perm::getUserId();
		}
		else
		{
			$user_id = 0;
		}
		
		if( $access_token_row ){
			if( $type == User_BindConnectModel::QQ ){
				$this->options = array(
					'appid'      => Base_ConfigModel::getConfig('qq_app_id'), //填写高级调用功能的app id
					'appsecret'  => Base_ConfigModel::getConfig('qq_app_key'), //填写高级调用功能的密钥
					'cache_name' => 'wechat',//填写缓存目录，默认为当前运行目录的子目录cache下
				);
				$this->api      = new Zero_Api_Wechat($this->options);
				$user_info_row = $this->api->getOauthUserinfo($access_token_row['access_token'], $access_token_row['openid']);


				

				$bind_id = sprintf('%s_%s', 'qq', $user_info_row['unionid']);
				$bind_type = User_BindConnectModel::QQ;

				$data = array();

				$data['bind_id']                = $bind_id            ;
				$data['bind_type']              = User_BindConnectModel::QQ;
				$data['user_id']                = $user_id;
				$data['bind_nickname']          = $user_info_row['nickname']      ; // 名称
				$data['bind_icon']              = $user_info_row['headimgurl']    ; //
				$data['bind_gender']            = $user_info_row['sex']        ; // 性别 1:男  2:女
				$data['bind_country']           = $user_info_row['country']       ; //
				$data['bind_province']          = $user_info_row['province']      ; // 省
				$data['bind_city']              = $user_info_row['city']          ; // 城市
				$data['bind_openid']            = $user_info_row['openid']        ; // 访问
				$data['bind_unionid']           = isset($user_info_row['unionid']) ? $user_info_row['unionid'] : 0;     ; // for wechat
				$data['bind_access_token']      = $access_token_row['access_token']     ;
				$data['bind_expires_in']        = $access_token_row['expires_in'];
				$data['bind_refresh_token']     = $access_token_row['refresh_token'];
				$data['bind_active'] =1;
			} 

			if( $type == User_BindConnectModel::WEIXIN ){
				
				$this->options = array(
					'appid'      => Base_ConfigModel::getConfig('weixin_app_id'), //填写高级调用功能的app id
					'appsecret'  => Base_ConfigModel::getConfig('weixin_app_key'), //填写高级调用功能的密钥
					'cache_name' => 'wechat',//填写缓存目录，默认为当前运行目录的子目录cache下
				);
				$this->api      = new Zero_Api_Wechat($this->options);
				$user_info_row = $this->api->getOauthUserinfo($access_token_row['access_token'], $access_token_row['openid']);
				Zero_Log::log(json_encode($user_info_row), 'user_info_row', Zero_Log::INFO);
				
				$bind_id = sprintf('%s_%s', 'weixin', $user_info_row['unionid']);
				$bind_type = User_BindConnectModel::WEIXIN;

				$data = array();

				$data['bind_id']                = $bind_id            ;
				$data['bind_type']              = User_BindConnectModel::WEIXIN;
				$data['user_id']                = $user_id;
				$data['bind_nickname']          = $user_info_row['nickname']      ; // 名称
				$data['bind_icon']              = $user_info_row['headimgurl']    ; //
				$data['bind_gender']            = $user_info_row['sex']       ; // 性别 1:男  2:女
				$data['bind_country']           = $user_info_row['country']       ; //
				$data['bind_province']          = $user_info_row['province']      ; // 省
				$data['bind_city']              = $user_info_row['city']          ; // 城市
				$data['bind_openid']            = $user_info_row['openid']        ; // 访问
				$data['bind_unionid']           = isset($user_info_row['unionid']) ? $user_info_row['unionid'] : 0;     ; // for wechat
				$data['bind_access_token']      = $access_token_row['access_token']     ;
				$data['bind_expires_in']        = $access_token_row['expires_in'];
				$data['bind_refresh_token']     = $access_token_row['refresh_token'];
				$data['bind_active'] =1;
			}

			if( $type == User_BindConnectModel::SINA_WEIBO ){
				
				$c = new SaeTClientV2(Base_ConfigModel::getConfig('weibo_app_id'), Base_ConfigModel::getConfig('weibo_app_key'), $access_token_row['access_token']);
				$ms  = $c->home_timeline(); // done
				$uid_get = $c->get_uid();
				$uid = $uid_get['uid'];
				$user_info_row = $c->show_user_by_id( $uid);//根据ID获取用户等基本信息

				//$user_info_row = $this->api->getOauthUserinfo($access_token_row['access_token'], $access_token_row['openid']);
				$user_info_row['openid'] = $uid;
				
				$bind_id = sprintf('%s_%s', 'weibo', $user_info_row['openid']);
				$bind_type = User_BindConnectModel::SINA_WEIBO;

				$data = array();

				$data['bind_id']                = $bind_id            ;
				$data['bind_type']              = User_BindConnectModel::SINA_WEIBO;
				$data['user_id']                = $user_id;
				$data['bind_nickname']          = $user_info_row['name']      ; // 名称
				$data['bind_icon']              = $user_info_row['avatar_hd']    ; //
				$data['bind_gender']            = $user_info_row['gender']=='m' ? 1 : 2        ; // 性别 1:男  2:女
				$data['bind_country']           = $user_info_row['country']       ; //
				$data['bind_province']          = $user_info_row['province']      ; // 省
				$data['bind_city']              = $user_info_row['city']          ; // 城市
				$data['bind_openid']            = $user_info_row['openid']        ; // 访问
				$data['bind_unionid']           = isset($user_info_row['unionid']) ? $user_info_row['unionid'] : 0;     ; // for wechat
				$data['bind_access_token']      = $access_token_row['access_token']     ;
				$data['bind_expires_in']        = $access_token_row['expires_in'];
				$data['bind_refresh_token']     = $access_token_row['refresh_token'];
				$data['bind_active'] =1;
                
			}
			
			$User_BindConnectModel = new User_BindConnectModel();
			
			$flag = $User_BindConnectModel->checkBind($bind_id,$bind_type, $user_id, $data,true);
			
			Zero_Log::log($flag, '$_wx_connect_3', Zero_Log::INFO);
			if ($flag)
            {
                $msg    = 'success';
                $status = 200;
                $data['url'] = $flag;
                //$data['url'] = 'http://www.xunwushi.vip/wap/tmpl/member/member.html';     
            }
            else
            {
                $msg    = __('检测绑定失败');
                $status = 250;
                $data   = array();
            }

			if ($data)
            {
                $msg    = 'success';
                $status = 200;
             
            }
            else
            {
                $msg    = __('检测绑定失败');
                $status = 250;
                $data   = array();
            }
		}
		else
		{
			//失败
			$msg = __('操作失败');
            $status = 250;
            $data = array();
		}

		$this->render('user', $data, $msg, $status);
	}


	/**
	 * APP登录
	 * @param
	 * @return type
	 */
	public function appLogin(){
		$unionid = request_string('bind_id');
		$access_token = request_string('access_token');
		$openid = request_string('openid');
		$bind_avator = request_string('bind_avator');
		$bind_nickname =  request_string('bind_nickname');
		$bind_gender = request_int('bind_gender');
		$type = request_string('type','weixin'); //qq,weixin,weibo
		

//		Zero_Log::log( json_encode( $_REQUEST ), 'app_login_request', Zero_Log::INFO);


		if( $unionid ){
			if( $type == 'weixin' ){
				$bind_id = sprintf('%s_%s', 'weixin', $unionid);
				$bind_type = User_BindConnectModel::WEIXIN;
			}

			if( $type == 'qq' ){
				$bind_id = sprintf('%s_%s', 'qq', $unionid);
				$bind_type = User_BindConnectModel::QQ;
			}

			$where = array();
			$where["bind_id"] = $bind_id; 
			$bind_row = User_BindConnectModel::getInstance() -> findOne($where);


			$flag = true;
			$user_id = 0;
			$ut = 'user token';
			$us = 'access token';
			$at = '';
			
			if( !$bind_row ){
				$bind_row = array();
				$bind_row['bind_id']                = $bind_id;
				$bind_row['user_id']                = 0;
				$bind_row['bind_type']              = $bind_type;
				$bind_row['bind_nickname']          = $bind_nickname; // 名称
				$bind_row['bind_icon']              = $bind_avator; //
				$bind_row['bind_gender']            = $bind_gender == "男" ? 1 : 2 ;// 性别 1:男  2:女
				$bind_row['bind_openid']            = $openid; // 访问
				$bind_row['bind_unionid']           = $bind_id;// for wechat
				$bind_row['bind_access_token']      = $access_token     ;
				$bind_row['bind_active'] =1;
				$flag = User_BindConnectModel::getInstance()->add( $bind_row );
				$us     = $access_token;
				$at = 'bind';

//				Zero_Log::log( json_encode( $_REQUEST ), 'app_login_request1', Zero_Log::INFO);

			} else {
				$user_id = $bind_row['user_id'];
				$user_base  = User_BaseModel::getInstance()->getOne( $user_id );
				if( !$user_base ){
					$bind_row = array();
					$bind_row['user_id']                = 0;
					$bind_row['bind_type']              = $bind_type;
					$bind_row['bind_nickname']          = $bind_nickname; // 名称
					$bind_row['bind_icon']              = $bind_avator; //
					$bind_row['bind_gender']            = $bind_gender == "男" ? 1 : 2 ;// 性别 1:男  2:女
					$bind_row['bind_openid']            = $openid; // 访问
					$bind_row['bind_unionid']           = $bind_id;// for wechat
					$bind_row['bind_access_token']      = $access_token     ;
					$bind_row['bind_active'] =1;
					$bind_row['bind_time'] = date("Y-m-d H:i:s");
					$flag  = User_BindConnectModel::getInstance()->edit($bind_id,$bind_row );
					$us     = $access_token;
					$at = 'bind';

//					Zero_Log::log( $flag, 'app_login_request2', Zero_Log::INFO);

				} else {
					$LoginModel = new LoginModel();
            		$data = $LoginModel->doLogin($user_id,$user_base);
            		$user_row  = User_BaseModel::getInstance()->getOne($bind_row['user_id']);
            		$ut        = $user_row['user_token'];
            		$at = 'login';

//            		Zero_Log::log( $data, 'app_login_request3', Zero_Log::INFO);
				}
				
			}

			$data = array('ut' => $ut,'us' => $us,'at' => $at );

			if ($flag !== false )
            {
                $msg    = 'success';
                $status = 200;
             	
            }
            else
            {
                $msg    = __('检测绑定失败');
                $status = 250;
                $data   = array();
            }

            $this->render('user', $data, $msg, $status);
		}
	}

	/*
     * 绑定
     * 
    */
    public function doConnectBind()
    {

        $app_id         = i('app_id_from', 0);
       	$user_account 	= s('user_account', null);
		$user_password  = s('user_password', null);
        $auth_code      = s('auth_code');           //短信验证码

        $user_account = strtolower($user_account);

		$LoginModel  = new LoginModel();
		
		if (!$user_account)
        {
            $this->msg->setMsg(__('请输入账号'), ErrorCode::E_ACCOUNT);
        }

        $data = array();
        $user_base_row   = $LoginModel->getByAccount($user_account);

        if (!$user_base_row)
        {
            //判断用户手机是否存在
            if (Zero_Utils_String::isMobile($user_account))
            {
                $bind_id = $user_account;

                $bind_row = User_BindConnectModel::getInstance()->findOne(array('bind_id'=>$bind_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));

                if ($bind_row)
                {
                    $user_base_row   = $LoginModel->getOne($bind_row['user_id']);
                }
            }
        }

        if( $user_base_row ){
        	$user_state = $user_base_row['user_state'];

            if ($user_state)
            {
                //通过短信验证码登录
                if($verification_code)
                {
                    if(VerifyCode::checkCode($user_account, $verification_code))
                    {
                        $data = $LoginModel->doLogin($user_base_row['user_id'], $user_base_row);
                    }
                }
                else
                {
                    if (!$user_password)
                    {
//                        $this->msg->setMsg(__('请输入密码'), ErrorCode::E_PASSWORD);
                        $msg = __('请输入密码');
                    }

                    $user_salt = $user_base_row['user_salt'];

                    if (md5($user_salt . md5($user_password)) != $user_base_row['user_password'])
                    {
                        $msg = __('密码错误');
                    }
                    else
                    {
                        $data = $LoginModel->doLogin($user_base_row['user_id'], $user_base_row);
                    }
                }

            }
            else
            {
//                $this->msg->setMsg(__('账号被封禁'), ErrorCode::E_DISABLED);
                $msg = __('账号被封禁');
            }
        } else {

            //通过短信验证码登录
            if($auth_code && VerifyCode::checkCode($user_account, $auth_code))//兼容新版绑定账号
            {
                $LoginModel->sql->startTransaction();
                $data = $LoginModel->register($user_account, $user_password, null, null, $app_id, true);

                $flag = true;

                if ($data && $flag && $LoginModel->sql->commit())
                {
                    {
                        //初次注册
                        $message_id = 'registration-of-welcome-information';
                        $args = array(
                        );

                        Message_TemplateModel::getInstance()->sendNoticeMsg($data['user_id'], 0, $message_id, $args);
                    }


                    //分销用户来源 - 平台推广员功能，佣金平台出
                    User_BaseModel::addSourceUserId($data['user_id']);
                    /*if (Base_ConfigModel::ifPlantformFx())
                    {
                        User_BaseModel::addSourceUserId($data['user_id']);
                    }*/

                    //店铺销售员
                    if (Base_ConfigModel::ifStoreFx())
                    {
                        //User_BaseModel::addStoreSourceUserId($data['user_id']);
                    }

                    $msg = __('注册成功');
                    $callback_url = LoginModel::checkCallback(true);
                    $data['callback_url'] = $callback_url;
                }
                else
                {
                    $LoginModel->sql->rollBack();
                    $msg = __('创建用户信息失败');
                    //$msg = $LoginModel->msg->getMsg();
                }
            }
            else
            {
                $msg = __('手机验证码错误');
                $data = [];
            }


        }

        //Zero_Log::log(json_encode($_REQUEST), '$_REQUEST', Zero_Log::INFO);
        if ($data)
        {
            //connect绑定操作
            $User_BindConnectModel = new User_BindConnectModel();
            $User_BindConnectModel->bind($data['user_id'], s('t'));


            $status = 200;
        }
        else
        {
            $status = 250;
        }

        $this->render('user', $data, $msg, $status);
    }

	 /**
	 * wap 第三方登录接口
	 * @param  string data 用户信息数组
	 * @param
	 * @return type
	 */
	public function test()
	{	

		$user_id = 10368;
		$bind_id = sprintf('%s_%s', 'weixin', 'oyBdZ0-L-4OvK6aiVuti-aeMp3j8');
		$bind_type = User_BindConnectModel::WEIXIN;

		$res = array();

		$data['bind_id']                = $bind_id            ;
		$data['bind_type']              = User_BindConnectModel::WEIXIN;
		$data['user_id']                = 10368;
		$data['bind_nickname']          = 'A 态度潮鞋1号 假期结束正常接单'      ; // 名称
		$data['bind_gender']            = 1        ; // 性别 1:男  2:女
		$data['bind_openid']            = 'oyBdZ0-L-4OvK6aiVuti-aeMp3j8'        ; // 访问
		$data['bind_unionid']           = 0;     ; // for wechat
		$data['bind_active'] =1;
		
		
		$User_BindConnectModel = new User_BindConnectModel();
		$flag = $User_BindConnectModel->checkBind($bind_id,$bind_type, $user_id, $data,true);
		
		if ($flag)
        {
            $msg    = 'success';
            $status = 200;
            $res['url'] = $flag;     
        }
        else
        {
            $msg    = __('检测绑定失败');
            $status = 250;
            $res   = array();
        }

		$this->render('user', $res, $msg, $status);
	}


    /*
    * 通过手机号验证码登录
    * 如果不需要验证码, 则$rand_key $verify_code 为null即可
   */
    public function doRegisterMobile()
    {
        $app_id         = i('app_id_from', 0);
        $mobile         = trim(s('mobile', null));
        //$user_password  = s('auth_code', null);
        $rand_key       = s('rand_key', null);
        $verify_code    = s('verify_code', null);   //图形验证码
        $auth_code      = s('auth_code');           //短信验证码

        $is_runner = s('is_runner');                //是否是骑手
        $runner = array();
        if($is_runner){
            //获取身份信息
            $runner['identity_card'] = s('identity_card');                    //身份证号
            $runner['temporary_card'] = s('temporary_card');                  //暂住证号
            $runner['address'] = strtr(s('address'), array(' '=>'')) . s('xxaddress');                                //联系地址
            $runner['dress_ids'] = s('dress_ids');
            $runner['member'] = s('member');                                  //账号
            $runner['user_runner'] = StateCode::RUNNER_TYPE_NORMAL;           //是骑手

            //   /(^\d{15}$)|(^\d{18}$)|(^\d{17}(\d|X|x)$)/    身份证号正则
            if (!$runner['member'])
            {
                throw  new Zero_Exception_Protocol('请输入姓名', ErrorCode::E_ACCOUNT);
                return false;
            }

            if (!$runner['identity_card'])
            {
                throw  new Zero_Exception_Protocol('请输入身份证号码', ErrorCode::E_ACCOUNT);
                return false;
            }

            if (!$runner['temporary_card'])
            {
                //throw  new Zero_Exception_Protocol('请输入暂住证号', ErrorCode::E_ACCOUNT);
                //return false;
            }

            if (!$runner['address'])
            {
                throw  new Zero_Exception_Protocol('请输入联系地址', ErrorCode::E_ACCOUNT);
                return false;
            }


        }
        if (!$mobile)
        {
            throw  new Zero_Exception_Protocol('请输入手机号', ErrorCode::E_ACCOUNT);
            return false;
        }

        if(!preg_match("/^1[3456789]{1}\d{9}$/",$mobile))
        {
            throw  new Zero_Exception_Protocol('手机号格式有误');
            return false;
        }

       /* if (!$user_password)
        {
            throw  new Zero_Exception_Protocol('请输入密码', ErrorCode::E_PASSWORD);
            return false;
        }*/

        //如果不需要验证码，rand_key，去掉下面两个判断即可
        if (!$rand_key)
        {
            throw  new Zero_Exception_Protocol('程序非法请求, 检测验证码键值');
            return false;
        }

        if (!$verify_code)
        {
            throw  new Zero_Exception_Protocol('请输入验证码', ErrorCode::E_VERIFYCODE);
            return false;
        }

        if (!$auth_code)
        {
            throw  new Zero_Exception_Protocol('请输入短信验证码', ErrorCode::E_VERIFYCODE);
            return false;
        }


        //用户是否存在
        $LoginModel  = new LoginModel();

        $LoginModel->sql->startTransaction();
        $data = $LoginModel->register($mobile, null, $rand_key, $verify_code, $app_id, true,0, 0 ,'', $runner);
        //var_dump($data);die;

        $data_bind['bind_id'] = $mobile;
        $data_bind['bind_access_token'] = $auth_code;
        $yanZ=true;
        $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data_bind, $data['user_id'],$yanZ);


        if ($data && $flag && $LoginModel->sql->commit())
        {
            {
                //初次注册
                $message_id = 'registration-of-welcome-information';
                $args = array(
                );

                Message_TemplateModel::getInstance()->sendNoticeMsg($data['user_id'], 0, $message_id, $args);
            }

            //connect绑定操作
            $User_BindConnectModel = new User_BindConnectModel();
            $User_BindConnectModel->bind(Zero_Perm::getUserId(), s('t'));


            //分销用户来源 - 平台推广员功能，佣金平台出
            if (Base_ConfigModel::ifPlantformFx())
            {
                User_BaseModel::addSourceUserId($data['user_id']);
            }

            //店铺销售员
            if (Base_ConfigModel::ifStoreFx())
            {
                User_BaseModel::addStoreSourceUserId($data['user_id']);
            }

            $msg = __('注册成功');
            $callback_url = LoginModel::checkCallback(true);
            $data['callback_url'] = $callback_url;
        }
        else
        {
            $LoginModel->sql->rollBack();
            $msg = __('创建用户信息失败');
            $msg = $LoginModel->msg->getMsg();
        }
        

        if ($data)
        {
            $status = 200;
        }
        else
        {
            $status = 250;
        }

        $this->render('user', $data, $msg, $status);
    }


    /*
    * 通过手机号验证码登录/注册
    * 如果不需要验证码, 则$rand_key $verify_code 为null即可
   */
    public function phoneIn()
    {
        $app_id         = i('app_id_from', 0);
        $mobile         = trim(s('mobile', null));
        $rand_key       = s('rand_key', null);
        $verify_code    = s('verify_code', null);   //图形验证码
        $auth_code      = s('auth_code');           //短信验证码
        $is_runner      = i('is_runner');      //是否是骑手
        if (!$mobile)
        {
            throw  new Zero_Exception_Protocol('请输入手机号', ErrorCode::E_ACCOUNT);
            return false;
        }

        if(!preg_match("/^1[3456789]{1}\d{9}$/",$mobile))
        {
            throw  new Zero_Exception_Protocol('手机号格式有误');
            return false;
        }

        //如果不需要验证码，rand_key，去掉下面两个判断即可
        if (!$rand_key)
        {
            throw  new Zero_Exception_Protocol('程序非法请求, 检测验证码键值');
            return false;
        }

        if (!$verify_code)
        {
            throw  new Zero_Exception_Protocol('请输入验证码', ErrorCode::E_VERIFYCODE);
            return false;
        }

        if (!$auth_code)
        {
            throw  new Zero_Exception_Protocol('请输入短信验证码', ErrorCode::E_VERIFYCODE);
            return false;
        }

        $verification_code_flag = Zero_VerifyCode::checkCode($rand_key, $verify_code);

        if( !$verification_code_flag ){
            throw  new Zero_Exception_Protocol('图形验证码有误', ErrorCode::E_VERIFYCODE);
            return false;
        }

        $LoginModel  = new LoginModel();
        $LoginModel->sql->startTransaction();

        $user_account = strtolower($mobile);
        //判断用户是否存在
        $user_base_row = $LoginModel->getByAccount($user_account);

        $flag = true;
        if( $user_base_row ){
            $data   = $LoginModel->login($user_account, '', $auth_code);
            if($data && $flag && $is_runner){
                $rider_info = Catering_Rider_InfoModel::getInstance()->getOne($data['user_id']);
                if( !$rider_info ){
                    $flag = Catering_Rider_InfoModel::getInstance()->add(['user_id' => $data['user_id']]);
                }
            }

        } else {
            $data = $LoginModel->register($user_account, '', $rand_key, $verify_code, $app_id, true);
            $data_bind['bind_id'] = $mobile;
            $data_bind['bind_access_token'] = $auth_code;
            $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data_bind, $data['user_id']);
            if( $data && $flag && $is_runner ){
                $flag = Catering_Rider_InfoModel::getInstance()->add(['user_id' => $data['user_id']]);
            }
        }
        
        if ($data && $flag !== false && $LoginModel->sql->commit() )
        {
            $user_id          = $data['user_id'];

            $status = 200;
            $msg = $LoginModel->msg->getMsg();

            $callback_url = LoginModel::checkCallback(true);
            $data['callback_url'] = $callback_url;

            //connect绑定操作
            $User_BindConnectModel = new User_BindConnectModel();
            $User_BindConnectModel->bind($user_id, s('t'));
        }
        else
        {
            $LoginModel->sql->rollBack();
            $status = 250;
            $msg = $LoginModel->msg->getMsg();
        }

        $this->render('user', $data, $msg, $status);
    }

    /**
     * 注销账号信息
     * @return [type] [description]
     */
    public function cancelAccount()
	{
		
		if (Zero_Perm::checkUserPerm())
		{
			$user_id = Zero_Perm::getUserId();
		}
		else
		{
			$user_id = 0;
		}
        if($user_id>0){

        }else{
        	throw  new Zero_Exception_Protocol('请先登录');
        }
        
        if("10001" == $user_id ){

			throw  new Zero_Exception_Protocol('管理员账号不能注销');
			return true ;
		
		}


      $user_row = Zero_Perm::getUserRow();


		if("10001" == $user_id ){

			throw  new Zero_Exception_Protocol('管理员账号不能注销');
			return true ;
		
		}

		if($user_row["user_account"] == "admin"){
			throw  new Zero_Exception_Protocol('管理员账号不能注销');
			return true ;
		}
         


         
        $LoginModel  = new LoginModel();
        $LoginModel->sql->startTransaction();
        $flag = true ;

        
        $User_BaseModel = new User_BaseModel();
        $User_BindConnectModel = new User_BindConnectModel();
        $User_InfoModel = new User_InfoModel();
        $User_LoginModel = new User_LoginModel();
        $User_ResourceModel = new User_ResourceModel();
        $User_PayModel = new User_PayModel();
        $Card_InfoModel = new Card_InfoModel();
        $Store_BaseModel = new Store_BaseModel();
        
        $where = array();
        $where["user_id"] =  $user_id; 
        $userBaseInfo = $User_BaseModel ->find($where);
        if($userBaseInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_BaseModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }
        

        $where = array();
        $where["user_id"] =  $user_id; 
        $userConnectInfo = $User_BindConnectModel ->find($where);
        if($userConnectInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_BindConnectModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }
        
        $where = array();
        $where["user_id"] =  $user_id; 
        $userInfo = $User_InfoModel ->find($where);
        if($userInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_InfoModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }
        

        $where = array();
        $where["user_id"] =  $user_id; 
        $userLoginInfo = $User_LoginModel ->find($where);
        if($userLoginInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_LoginModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }
        
        // 以下信息暂时先屏蔽掉

        /*******
        $where = array();
        $where["user_id"] =  $user_id; 
        $userResourceInfo = $User_ResourceModel ->find($where);
        if($userResourceInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_ResourceModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }


        $where = array();
        $where["user_id"] =  $user_id; 
        $userPInfo = $User_PayModel ->find($where);
        if($userPInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $User_PayModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }

        $where = array();
        $where["user_id"] =  $user_id; 
        $userCInfo = $Card_InfoModel ->find($where);
        if( $userCInfo ){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $Card_InfoModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
         }
        
         $where = array();
        $where["user_id"] =  $user_id; 
        $userSInfo = $Store_BaseModel ->find($where);
        if($userSInfo){
	        $cond_row = array();  
	        $cond_row["user_id"] =   $user_id;   
	        $flag1 = $Store_BaseModel -> removeCond( $cond_row);
	        $flag =  $flag && $flag1;
        }
        
        *****/
		

        $data = array();
        $data["user_id"] = $user_id;   
		if($flag && $LoginModel->sql->commit() )
        {
            $status = 200;
            $msg = "注销成功";
            Zero_Perm::removeUserInfo();
        }
        else
        {
            $LoginModel->sql->rollBack();
            $status = 250;
            $msg = $LoginModel->msg->getMsg();
        }
         $this->render('user', $data, $msg, $status);


      
	}


    //第三方平台注册登录
    public function  thirdMobileLoginOrRegister()
    {
        $channel_code   = s("channel_code");
        $sign           = s("sign");
        $mobile         = s("mobile");
        $points         = s("points");
        $timestamp      = s("timestamp");

        if(empty($channel_code)){
            $data = array();
            $msg = "渠道不能为空";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }

        $channel_row = Base_ExternalChannelModel::getInstance()->getOne($channel_code);
        if(empty($channel_row)){
            $data = array();
            $msg = "渠道不存在";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }


        if(!$sign){
            $data   = array();
            $msg    = "加密签名不能为空";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }
        if(empty($mobile)){
            $data = array();
            $msg = "手机号不能为空";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }

        $field_row = array();
        $field_row["channel_code"] = $channel_code;
        $field_row["mobile"]       = $mobile;
        $field_row["points"]       = $points;
        $field_row["timestamp"]    = $timestamp;
        $signModel = new Sign();
        $encryptSign = $signModel->sign_build($field_row);


        if($encryptSign != $sign){
            $data   = array();
            $msg    = "签名校验失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }

        $phoneNumber = $mobile;

        // 登录方式：微信授权登录
        $_POST["logintype"] = "wxmobileLogin";
        $user_account = strtolower($phoneNumber);
        $LoginModel   = new LoginModel();

        $LoginModel->sql->startTransaction();
        $flag = true;

        //根据手机号登录，账号不存在就注册
        $data   = $LoginModel->login($user_account);

        if($data)
        {
            $status  = 200;
            $msg     = "用户登录成功";
            $user_id = $data['user_id'];
        }
        else
        {
            $status = 250;
            $msg    = $LoginModel->msg->getMsg();

            // 账号不存在就注册一个
            if($msg[0]['code'] == "9001")
            {
                $data       = $LoginModel->register($user_account);
                $user_id    = $data['user_id'];
                $res        = $LoginModel->doLogin($user_id);
                $data       =  $data  + (array)$res ;


                if($user_id){
                    $status = 200;
                    $msg    = "用户登录成功";
                    $flag   = $flag && true ;
                }else{
                    $status = 250;
                    $msg    = "用户初始化失败";
                    $flag   = $flag && false ;
                }

                if($data["user_id"]){
                    // 分销信息
                    if (Base_ConfigModel::ifPlantformFx()) {
                        User_BaseModel::addSourceUserId($data["user_id"]);
                    }
                }

            }
        }


        if($status == 200)
        {
            // 绑定手机号
            $bind_id = $phoneNumber ;
            $where = array();
            $where["bind_id"] = $bind_id ;
            $where["bind_type"] = User_BindConnectModel::MOBILE ;
            $bind_row = User_BindConnectModel::getInstance()->findOne($where) ;

            if(!$bind_row){
                //  不存在就添加手机号信息
                $bind_row = array();
                $bind_row["bind_active"]    = "1";
                $bind_row["user_id"]        = $user_id ;
                $bind_row["bind_type"]      =  User_BindConnectModel::MOBILE ;
                $bind_row["bind_id"]        = $bind_id ;
                $bind_row["bind_openid"]    = $bind_id ;

                $flag1 =User_BindConnectModel::getInstance()->add($bind_row);
                $flag = $flag1 && true ;
            }

            $channel_id    = $channel_row['channel_id'];
            $user_level_id = $channel_row['user_level_id'];


            // 更新用户的信息
            $userInfo = array();
            $userInfo['user_mobile']   =  $phoneNumber;
            $userInfo['user_level_id'] =  $user_level_id;
            $flag1 = User_InfoModel::getInstance()->editAccount($user_id, $userInfo);

            // 更新用户的信息
            $base_row = array();
            $base_row['channel_id']    =  $channel_id;
            $base_row['user_level_id'] =  $user_level_id;
            $flag2 = User_BaseModel::getInstance()->edit($user_id, $base_row,false);
        }



        if( $flag !== false && $LoginModel->sql->commit() )
        {
            $status = 200 ;
            $msg = "登录成功" ;

            if($points > 0){
                User_ResourceModel::getInstance()->syncThirdPoints($points,$mobile,$timestamp,$data['user_id']);
            }

        }else{
            $status = 250 ;
            $msg = "登陆失败" ;
            $LoginModel->sql->rollBack();
        }


        $this->render("login", $data, $msg, $status);
    }



}

function strHandel($type = 1, $str='')
{
    
    $str_complete = '';
    
    if($type == User_BindConnectModel::MOBILE )
    {
        $str_complete = substr($str,0,3).'******'.substr($str,9,2);
        
    }
    
    if($type == User_BindConnectModel::EMAIL )
    {
        $str_complete = substr($str,0,2).'******'.substr($str,-6,6);
    }
    
    
    return $str_complete;
}


?>