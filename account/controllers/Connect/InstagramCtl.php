<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

/**
 * Api接口
 *
 *
 * @category   Game
 * @package    User
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 */
class Connect_InstagramCtl extends Zero_AppController implements Connect_Interface
{
	public $appid     = null;
	public $appsecret = null;
	public $redirect_url = null;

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

		$this->appid     = Base_ConfigModel::getConfig('instagram_app_id');
		$this->appsecret = Base_ConfigModel::getConfig('instagram_app_key');

		$this->callback  = request_string('callback');
	
	}

	public function select()
	{
		include $this->view->getView();
	}

	public function login()
	{
		//判断当前登录账户,绑定

		$redirect_url = sprintf('%s?ctl=Connect_Instagram&met=callback%s', Zero_Registry::get('url'), LoginModel::callbackStr(true));
		$this->redirectUrl = $redirect_url;

		$this->appid="223058099961408";
		$redirect_url="https://shop.xunyoutest.com/instagram.php/";
		$scope="user_profile,user_media";
		//1.授权
		$url = "https://api.instagram.com/oauth/authorize?client_id=".$this->appid."&redirect_uri=".urlencode($redirect_url)."&scope=$scope&response_type=code";
		location_to($url);


	}

	/**
	 * callback 回调函数
	 *
	 * @access public
	 */
	public function callback()
	{	


		$code = s('code', null);
		echo 1;die;
		print_r($code);die;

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

		if($code)
		{
			$redirect_url = sprintf('%s?ctl=Connect_Instagram&met=callback%s', Zero_Registry::get('url'), LoginModel::callbackStr(true));

			//登录
			$token_url        = 'https://api.instagram.com/oauth/authorize/?client_id=' . $this->appid . '&redirect_uri='.urlencode($redirect_url).'&response_type=token';

			$token_res = file_get_contents($token_url);
			parse_str($token_res,$access_token_row);

			$openid = '';
			if( $access_token_row ){
				$openid_url = 'http://your-redirect-uri#access_token='.$access_token_row['access_token'];
				$str = file_get_contents($openid_url);

				if (strpos($str, "callback") !== false)
			    {
			        $lpos = strpos($str, "(");
			        $rpos = strrpos($str, ")");
			        $str  = substr($str, $lpos + 1, $rpos - $lpos -1);
			    }
			    $user_openid_info_row = json_decode($str);

				// $user_openid_info = preg_match_all("|{(.*)}|U", $openid_res, $out,PREG_PATTERN_ORDER);
				// $user_openid_info_row = json_decode($out[0][0]);

				$client_id = $user_openid_info_row->client_id;

				$openid = $user_openid_info_row->openid;
			}

			if ($access_token_row)
			{
				$user_info_url = 'https://graph.qq.com/user/get_user_info?access_token='.$access_token_row['access_token'].'&oauth_consumer_key='.$client_id.'&openid='.$openid;
				$user_info_row = json_decode(file_get_contents($user_info_url),true);
				$bind_id = sprintf('%s_%s', 'qq', $openid);
				
				$data = array();

				$data['bind_id']                = $bind_id            ;
				$data['bind_type']              = User_BindConnectModel::QQ;
				$data['user_id']                = $user_id;
				$data['bind_nickname']          = $user_info_row['nickname']      ; // 名称
				$data['bind_icon']              = $user_info_row['figureurl_qq_1']    ; //
				$data['bind_gender']            = $user_info_row['gender'] == '男' ? 1 : 2      ; // 性别 1:男  2:女
				$data['bind_country']           = $user_info_row['country'] ? $user_info_row['country'] : '中国'    ; //
				$data['bind_province']          = $user_info_row['province']      ; // 省
				$data['bind_city']              = $user_info_row['city']          ; // 城市
				$data['bind_openid']            = $openid        ; // 访问
				$data['bind_unionid']           = isset($user_info_row['unionid']) ? $user_info_row['unionid'] : 0;     ; // for wechat
				$data['bind_access_token']      = $access_token_row['access_token']     ;
				$data['bind_expires_in']        = $access_token_row['expires_in'];
				$data['bind_refresh_token']     = $access_token_row['refresh_token'];
				$data['bind_active'] =1;

                $User_BindConnectModel = new User_BindConnectModel();
                $flag = $User_BindConnectModel->checkBind($bind_id,  User_BindConnectModel::QQ, $user_id, $data);
                
                if ($flag)
                {
                    $msg    = $flag;
                    $this->redirect($flag);
                }
                else
                {
                    $msg    = __('检测绑定失败');
                    $status = 250;
                }
			}
			else
			{
				//失败
				echo '获取token失败';
				die();
			}

		}
		else
		{
			//失败
			echo '返回数据错误';
			die();
		}
	}

}

?>
