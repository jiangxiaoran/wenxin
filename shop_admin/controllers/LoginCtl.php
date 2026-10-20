<?php
class LoginCtl extends Zero_Api_AdminController
{
	/*
	 * 检测登录数据是否正确
	 *
	 *
	 */
	public function login()
	{

		if (!Zero_Perm::checkUserPerm())
		{
			$login_url   = Base_ConfigModel::getLoginUrl();
			$reg_url     = Base_ConfigModel::getRegUrl();
			$findpwd_url = Base_ConfigModel::getFindpwdUrl();;

			$callback = $this->registry('url') . '?ctl=Login&met=check&typ=e&redirect=' . urlencode(request_string('forward'));

			$login_url = $login_url . '&from=shop&callback=' . urlencode($callback);

			header('location:' . $login_url);
			exit();
   
			//$this->render('login');//
		}
		else
		{
			header('location:' . $this->registry('url'));
		}
	}

	/*
	 * 检测登录数据是否正确
	 *
	 *
	 */
	public function register()
	{	

		if (!Zero_Perm::checkUserPerm())
		{
			$login_url   = Base_ConfigModel::getLoginUrl();
			$reg_url     = Base_ConfigModel::getRegUrl();
			$findpwd_url = Base_ConfigModel::getFindpwdUrl();;

			$callback = $this->registry('url') . '?ctl=Login&met=check&typ=e&redirect=' . urlencode(request_string('forward'));


			$login_url = $reg_url . '&from=shop&callback=' . urlencode($callback);
			header('location:' . $login_url);
			exit();
		}
		else
		{
			header('location:' . $this->registry('url'));
		}
	}

	/*
	 * 检测登录数据是否正确
	 *
	 *
	 */
	public function check()
	{
        $redirect = request_string('redirect');
        if($redirect)
        {
            //$this->redirect($msg, $msg_type, $status, $data, $code, true);
            
            location_to(urldecode($redirect));
        }
        else
        {
            location_to($this->registry('url'));
        }
        
	    /*
		//本地读取远程信息
		$key = Base_ConfigModel::getConfig('passport_app_key');;
		$url    = Base_ConfigModel::getConfig('passport_app_url');
		$app_id = Base_ConfigModel::getConfig('passport_app_id');

		$redirect = request_string('redirect');


		$formvars            = array();
		$formvars['user_id'] = request_int('us');
		$formvars['user_token']       = request_string('ut');
		$formvars['k']       = request_string('ks');
		$formvars['app_id']  = $app_id;

		$url     = sprintf('%s?ctl=%s&met=%s&typ=%s', $url, 'Login', 'checkLogin', 'json');
		$init_rs = get_url_with_encrypt($key, $url, $formvars);


		if (200 == $init_rs['status'])
		{
			//读取服务列表

			$user_row  = $init_rs['data'];
			$user_id   = $user_row['user_id'];
			$user_name = $user_row['user_name'];


			$User_BaseModel  = new User_BaseModel();
			$User_InfoModel  = new User_InfoModel();
			$Points_LogModel = new Points_LogModel();

			//本地数据校验登录
			$user_row = $User_BaseModel->getOne($user_id);

			if ($user_row)
			{
				//判断状态是否开启
				if ($user_row['user_delete'] == 1)
				{
					$msg = __('该账户未启用，请启用后登录！');
					if ('e' == $this->typ)
					{
						$this->forward(__('初始化用户出错!'));
					}
					else
					{
						return $this->dataModel->setError($msg, array());
					}
				}
			}
			else
			{
				//添加用户
				//$data['user_id']       = $user_row['user_id']; // 用户id
				//$data['user_account']  = $user_row['user_name']; // 用户帐号

				$data['user_id']      = $init_rs['data']['user_id']; // 用户id
				$data['user_account'] = $init_rs['data']['user_name']; // 用户帐号

				$data['user_delete'] = 0; // 用户状态
				$user_id             = $User_BaseModel->addBase($data, true);

				//判断状态是否开启
				if (!$user_id)
				{
					$msg = __('初始化用户出错!');
					if ('e' == $this->typ)
					{
						$this->forward(__('初始化用户出错!'));
					}
					else
					{
						return $this->dataModel->setError($msg, array());
					}
				}
				else
				{
					//初始化用户信息
					$user_info_row                  = array();
					$user_info_row['user_id']       = $user_id;
					$user_info_row['user_realname'] = @$init_rs['data']['user_truename'];
					$user_info_row['user_name']     = isset($init_rs['data']['nickname']) && $init_rs['data']['nickname'] != '' ? $init_rs['data']['nickname'] : $data['user_account'];
					$user_info_row['user_mobile']   = @$init_rs['data']['user_mobile'];
					$user_info_row['user_logo']   = @$init_rs['data']['user_avatar'];
					$user_info_row['user_regtime']  = get_date_time();
					$User_InfoModel                 = new User_InfoModel();
					$info_flag                      = $User_InfoModel->addInfo($user_info_row);
					
					if(Base_ConfigModel::getConfig('Plugin_Directseller'))
					{
						//regDone
						$PluginManager = Zero_Plugin_Manager::getInstance();
						$PluginManager->trigger('regDone',$user_id);
					}
					
					$user_resource_row                = array();
					$user_resource_row['user_id']     = $user_id;
					$user_resource_row['user_points'] = Base_ConfigModel::getConfig("points_reg");//注册获取积分;
					
					$User_ResourceModel = new User_ResourceModel();
					$res_flag           = $User_ResourceModel->addResource($user_resource_row);

					$User_PrivacyModel           = new User_PrivacyModel();
					$user_privacy_row['user_id'] = $user_id;
					$privacy_flag                = $User_PrivacyModel->addPrivacy($user_privacy_row);
					//积分
					$user_points_row['user_id']           = $user_id;
					$user_points_row['user_name']         = $data['user_account'];
					$user_points_row['class_id']          = Points_LogModel::ONREG;
					$user_points_row['points_log_points'] = $user_resource_row['user_points'];
					$user_points_row['points_log_time']   = get_date_time();
					$user_points_row['points_log_desc']   = __('会员注册');
					$user_points_row['points_log_flag']   = 'reg';
					$Points_LogModel->addLog($user_points_row);
					//发送站内信
					$message = new MessageModel();
					$message->sendMessage('welcome', $user_id, $data['user_account'], '', '', 0, MessageModel::OTHER_MESSAGE);
     
				}

				$user_row = $data;
			}

			if ($user_row)
			{
				$data            = array();
				$data['user_id'] = $user_row['user_id'];
				srand((double)microtime() * 1000000);
				//$user_key = md5(rand(0, 32000));
				$user_key = 'ttt';
				$time     = get_date_time();
				//获取上次登录的时间
				$info = $User_BaseModel->getBase($user_row['user_id']);
				
				$lotime   = strtotime($info[$user_row['user_id']]['user_login_time']);
				$last_day = date("d ", $lotime);
				$now_day  = date("d ");
				$now      = time();

				$login_info_row                     = array();
				$login_info_row['user_key']         = $user_key;
				$login_info_row['user_login_time']  = $time;
				$login_info_row['user_login_times'] = $info[$user_row['user_id']]['user_login_times'] + 1;
				$login_info_row['user_login_ip']    = get_ip();

				$flag = $User_BaseModel->editBase($user_row['user_id'], $login_info_row, false);
				
				$login_row['user_logintime'] = $time;
				$login_row['lastlogintime']  = $info[$user_row['user_id']]['user_login_time'];
				$login_row['user_ip']        = get_ip();
				$login_row['user_lastip']    = $info[$user_row['user_id']]['user_login_ip'];
				$flag                        = $User_InfoModel->editInfo($user_row['user_id'], $login_row, false);
				//当天没有登录过执行

				if ($last_day != $now_day && $now > $lotime)
				{

					$user_points = Base_ConfigModel::getConfig("points_login");
					$user_grade  = Base_ConfigModel::getConfig("grade_login");
					
					$User_ResourceModel = new User_ResourceModel();
					//获取当前登录的积分经验值
					$ce = $User_ResourceModel->getResource($user_row['user_id']);
					
					$resource_row['user_points'] = $ce[$user_row['user_id']]['user_points'] * 1 + $user_points * 1;
					$resource_row['user_growth'] = $ce[$user_row['user_id']]['user_growth'] * 1 + $user_grade * 1;
					
					$res_flag = $User_ResourceModel->editResource($user_row['user_id'], $resource_row);
					
					$User_GradeModel = new User_GradeModel;
					//升级判断
					$res_flag = $User_GradeModel->upGrade($user_row['user_id'], $resource_row['user_growth']);
					//积分
					$points_row['user_id']           = $user_id;
					$points_row['user_name']         = $user_row['user_account'];
					$points_row['class_id']          = Points_LogModel::ONLOGIN;
					$points_row['points_log_points'] = $user_points;
					$points_row['points_log_time']   = $time;
					$points_row['points_log_desc']   = __('会员登录');
					$points_row['points_log_flag']   = 'login';

					$Points_LogModel = new Points_LogModel();

					$Points_LogModel->addLog($points_row);
					
					//成长值
					$grade_row['user_id']         = $user_id;
					$grade_row['user_name']       = $user_row['user_account'];
					$grade_row['class_id']        = Grade_LogModel::ONLOGIN;
					$grade_row['grade_log_grade'] = $user_grade;
					$grade_row['grade_log_time']  = $time;
					$grade_row['grade_log_desc']  = __('会员登录');
					$grade_row['grade_log_flag']  = 'login';

					$Grade_LogModel = new Grade_LogModel;
					$Grade_LogModel->addLog($grade_row);
				}

				//$flag     = $User_BaseModel->editBaseSingleField($user_row['user_id'], 'user_key', $user_key, $user_row['user_key']);
				Zero_Hash::setKey($user_key);

				//
				$Store_EmployeeModel = new Store_EmployeeModel();
				$seller_rows      = $Store_EmployeeModel->getByWhere(array('user_id' => $data['user_id']));
				$Chain_UserModel  = new Chain_UserModel();
				$chain_rows 		  = $Chain_UserModel->getByWhere(array('user_id' => $data['user_id']));
				if($chain_rows)
				{
					$data['chain_id_row']	 = array_column($chain_rows,'chain_id');
					$data['chain_id']	   = current($data['chain_id_row']);
				}
				else
				{
					$data['chain_id'] = 0;
				}
				if ($seller_rows)
				{
					$data['shop_id_row'] = array_column($seller_rows, 'shop_id');
					$data['shop_id']     = current($data['shop_id_row']);
				}
				else
				{
					$data['shop_id'] = 0;
				}
				//user_account 这个COOKIE IM是需要的。by sunkang
				$data['user_account'] = $user_row['user_account'];

				$encrypt_str = Zero_Perm::encryptUserInfo($data);
				unset($data['user_account']);
				/////
                
                
                $this->render('default', $data);
				if ('e' == $this->typ)
				{
					if($redirect)
					{
                        //$this->redirect($msg, $msg_type, $status, $data, $code, true);
                        
                        location_to(urldecode($redirect));
					}
					else
					{
                        location_to($this->registry('url'));
					}
				}
				else
				{
					$data            = array();
					$data['user_id'] = $user_row['user_id'];
					$data['user_account'] = $user_row['user_account'];
					$data['key'] = $encrypt_str;
					$this->render('default', $data);
				}
			}
			else
			{
				$msg = __('登录出错！');
                $this->forward($msg);
			}
		}
		else
		{
			$msg = __('登录信息有误！');
            $this->forward($msg);
		}
	    */
	}


	/*
	 * 用户退出
	 *
	 *
	 */
	public function logout()
	{
		if ($_REQUEST['met'] == 'logout')
		{
            Zero_Perm::removeUserInfo();
            
            /*$url = s('callback', Zero_Registry::get('url'));

            location_to($url);
            
            
			$login_url = Base_ConfigModel::getLogoutUrl();
			$callback  = $this->registry('url') . '?redirect=' . urlencode($this->registry('url')) . '&type=shop';

			$login_url = $login_url . '&from=shop&callback=' . urlencode($callback);

			header('location:' . $login_url);
			exit();*/
           Zero_Perm::removeUserInfo();
           $url =Zero_Registry::get('base_url');
           header('location:' . $url);
           // $login_url = "//".$_SERVER['SERVER_NAME'].'/center';
            //header('location:' . $login_url);
            exit();
		}
	}


	public function doLoginOut()
	{
		if (isset($_COOKIE['key']) || isset($_COOKIE['id']))
		{
			echo "<script>parent.location.href='index.php';</script>";
			setcookie("key", null, time() - 3600 * 24 * 365);
			setcookie("id", null, time() - 3600 * 24 * 365);
		}

		$redirect = request_string('redirect');
		if($redirect)
		{
			header('location:' . urldecode($redirect));
			exit();
		}


		/*//本地读取远程信息
		$key = Base_ConfigModel::getConfig('passport_app_key');

		$url                       = Base_ConfigModel::getConfig('passport_app_url');
		$passport_app_id            = Base_ConfigModel::getConfig('passport_app_id');
		$formvars                  = array();
		$formvars['user_account']  = $_REQUEST['user_account'];
		$formvars['user_password'] = $_REQUEST['user_password'];
		$formvars['app_id']        = $passport_app_id;

		$formvars['ctl'] = 'Api';
		$formvars['met'] = 'loginout';
		$formvars['typ'] = 'json';
		$init_rs         = get_url_with_encrypt($key, $url, $formvars);

		$this->dataModel->addBody(100, $init_rs);*/

	}
    
}

?>