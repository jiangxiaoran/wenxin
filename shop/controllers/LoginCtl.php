<?php
class LoginCtl extends PlatformController
{
	/*
	 * 检测登录数据是否正确
	 *
	 *
	 */
	public function login()
	{
		if (!Zero_Perm::checkUserPerm(true))
		{
			$login_url   = Base_ConfigModel::getLoginUrl();
			$reg_url     = Base_ConfigModel::getRegUrl();
			$findpwd_url = Base_ConfigModel::getFindpwdUrl();;

			$callback = $this->registry('url') . '?ctl=Login&met=check&typ=e&redirect=' . urlencode(request_string('forward'));

			$login_url = $login_url . '&from=shop&callback=' . urlencode($callback);
            //die($login_url);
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
	public function register()
	{
		if (!Zero_Perm::checkUserPerm(true))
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
	    //die("FDSDS");
        $redirect = request_string('redirect');
        

        //同域
        if (Zero_Perm::checkUserPerm(true))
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
            //以下代码备用
            //跨域
            //本地读取远程信息
            $key = Base_ConfigModel::getConfig('passport_app_key');;
            $url    = Base_ConfigModel::getConfig('passport_app_url');
            $app_id = Base_ConfigModel::getConfig('passport_app_id');
    
            $redirect = request_string('redirect');
    
    
            $formvars            = array();
            //$formvars['user_id'] = request_int('us');
            $formvars['user_token']       = request_string('ut');
            //$formvars['k']       = request_string('ks');
            $formvars['app_id']  = $app_id;
    
            $url     = sprintf('%s?ctl=%s&met=%s&typ=%s', $url, 'Login', 'checkLogin', 'json');
            $init_rs = get_url_with_encrypt($key, $url, $formvars);

            if (200 == $init_rs['status'])
            {
                //读取服务列表
        
                $user_row  = $init_rs['data'];
                $user_id   = $user_row['user_id'];
                $user_account = $user_row['user_account'];
        
        
                $User_BaseModel  = new User_BaseModel();
                $User_InfoModel  = new User_InfoModel();
                //$Points_LogModel = new Points_LogModel();
        
                //本地数据校验登录
                $user_row = $User_BaseModel->getOne($user_id);
        
                if ($user_row)
                {
                    //判断状态是否开启
                    if ($user_row['user_delete'] == 1)
                    {
                        $msg = __('该账户未启用，请启用后登录！');
                
                        $this->forward($msg);
                    }
                    else
                    {
                        //本地登录
                
                        $data            = array();
                        $data['user_id'] = $user_id;
                
                        $encrypt_str = Zero_Perm::encryptUserInfo($data, $user_row['user_key']);
                        $data['k'] = $encrypt_str;
                    }
                }
                else
                {
                    //添加用户
                    $LoginModel = new LoginModel();
                    $data = $LoginModel->register($user_row['user_account'], '111111');
                }
        
                if ($user_row)
                {
                    //$this->render('default', $data);
            
                    if ('e' == $this->typ)
                    {
                        if($redirect)
                        {
                            //$this->redirect($msg, $msg_type, $status, $data, $code, true);
                    
                            //$this->redirect($msg);
                            location_to(urldecode($redirect));
                        }
                        else
                        {
                            location_to($this->registry('url'));
                        }
                    }
                    else
                    {
                        $this->render('default', $data);
                    }
                }
                else
                {
                    if ('e' == $this->typ)
                    {
                        $login_url   = Base_ConfigModel::getLoginUrl();
                        $callback = $this->registry('url') . '?ctl=Login&met=check&typ=e&redirect=' . urlencode($redirect);
                        $login_url = $login_url . '&from=shop&callback=' . urlencode($callback);
                        header('location:' . $login_url);
                        exit();
                    }
                    else
                    {
                        $msg = __('登录出错！');
                        $this->forward($msg);
                    }
                }
            }
            else
            {
                if ('e' == $this->typ)
                {
                    $login_url   = Base_ConfigModel::getLoginUrl();
                    $callback = $this->registry('url');
                    $login_url = $login_url . '&from=shop&callback=' . urlencode($callback);
                    header('location:' . $login_url);
                    exit();
                }
                else
                {
                    $msg = __('登录出错！');
                    $this->forward($msg);
                }
            }
        }
        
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
            
            $url = s('callback', Zero_Registry::get('url'));
            location_to($url);
            
            
			$login_url = Base_ConfigModel::getLogoutUrl();
			$callback  = $this->registry('url') . '?redirect=' . urlencode($this->registry('url')) . '&type=shop';

			$login_url = $login_url . '&from=shop&callback=' . urlencode($callback);

			header('location:' . $login_url);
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