<?php

if (!defined("ROOT_PATH")) {
	die("No Permission");
}
class Connect_WeixinCtl extends Zero_AppController implements Connect_Interface
{
	public $options = null;
	public $api = null;
	public $redirectUrl = null;
	public function __construct(&$H9r7C, $P5DKc, $g8bIB)
	{   

		parent::__construct($H9r7C, $P5DKc, $g8bIB);
		if ("jscode2session" == $P5DKc) {
			$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_xcx_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_xcx_app_secret"), "cache_name" => "wechat");
		}elseif("wxXcxMobileLoginOrRegister" == $P5DKc || "bindMiniUserByMobile" == $P5DKc || "getOpendidByCode" == $P5DKc || "bindWxXcheUser" ==$P5DKc ){
			$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_xcx_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_xcx_app_secret"), "cache_name" => "wechat");
		} else {
			if (Zero_Utils_Device::isWeixin() || "mp" == s("flag")) {
				$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_app_secret"), "cache_name" => "wechat");
			} else {
				$this->options = array("appid" => Base_ConfigModel::getConfig("weixin_app_id"), "appsecret" => Base_ConfigModel::getConfig("weixin_app_key"), "cache_name" => "wechat");
			}
		}
		//$this->options['appsecret'] = '9280b52bc03101b9e6acc35f761b9228';
		$this->api = new Zero_Api_Wechat($this->options);
	}
	public function select()
	{
	}
	public function login()
	{
		if (Zero_Perm::checkUserPerm()) {
			$YKJ9A = Zero_Perm::getUserId();
			$l50Le = new User_BindConnectModel();
			$prX2w = array("bind_type" => User_BindConnectModel::WEIXIN, "user_id" => $YKJ9A, "bind_active" => 1);
            $res = $l50Le->find($prX2w);
            if ($res) {
                $detect = new Device_Detect();
                if ($detect->isMobile())
                {
                    $user = User_BaseModel::getInstance()->findOne(array('user_id'=>current($res)['user_id']));
                    location_to(sprintf('%s/%s?token=%s', Zero_Registry::get('wap_url'), '#/pages/user/user',$user["user_token"]));
                    die;
                }
                else
                {
                    location_to(urlh(Zero_Registry::get("index_page"), "User_Account", "index"));
                    die;
                }
            }
		}
		if ("mp" == s("flag")) {
			$LrD3P = sprintf("%s?ctl=Connect_Weixin&met=mpCallback&flag=mp%s", Zero_Registry::get("url"), LoginModel::callbackStr(false));
		} else {
			$LrD3P = sprintf("%s?ctl=Connect_Weixin&met=callback%s", Zero_Registry::get("url"), LoginModel::callbackStr(false));
		}
		$this->redirectUrl = $LrD3P;

		if (Zero_Utils_Device::isWeixin() || "mp" == s("flag")) {
			$y4spJ = $this->api->getOauthRedirect($LrD3P, 1, "snsapi_userinfo");
		} else {
			$y4spJ = $this->api->getOauthPcRedirect($LrD3P, "1", "snsapi_login");
		}

		
		location_to($y4spJ);
	}
	public function callback()
	{
		$e5Ay1 = s("code", null);
		$data = array();
		$msg = "success";
		$lp2wr = 200;
		$ym6SM = false;
		if (Zero_Perm::checkUserPerm()) {
			$YKJ9A = Zero_Perm::getUserId();
		} else {
			$YKJ9A = 0;
		}
		if ($e5Ay1) {
			$odsTb = $this->api->getOauthAccessToken($e5Ay1);
			
			//$url = 'https://api.weixin.qq.com/sns/oauth2/access_token?appid=wx6545f9ffc88965e2&secret=9280b52bc03101b9e6acc35f761b9228&code='. $e5Ay1 .'&grant_type=authorization_code';
			// var_dump( file_get_contents($url) );die;
			$odsTb["access_token"];
			$odsTb["expires_in"];
			$odsTb["refresh_token"];
			$odsTb["openid"];
			$odsTb["scope"];
			$odsTb["unionid"];
			if ($odsTb) {
				$WDqJN = $this->api->getOauthUserinfo($odsTb["access_token"], $odsTb["openid"]);
				if (isset($WDqJN["unionid"])) {
					$oPeFk = sprintf("%s_%s", "weixin", $WDqJN["unionid"]);
				} else {
					throw new Exception(__("unionid 不存在"));
				}
				$data = array();
				$data["bind_id"] = $oPeFk;
				$data["bind_type"] = User_BindConnectModel::WEIXIN;
				$data["user_id"] = $YKJ9A;
				$data["bind_nickname"] = $WDqJN["nickname"];
				$data["bind_icon"] = $WDqJN["headimgurl"];
				$data["bind_gender"] = $WDqJN["sex"];
				$data["bind_country"] = $WDqJN["country"];
				$data["bind_province"] = $WDqJN["province"];
				$data["bind_city"] = $WDqJN["city"];
				$data["bind_openid"] = $WDqJN["openid"];
				$data["bind_unionid"] = isset($WDqJN["unionid"]) ? $WDqJN["unionid"] : 0;
				$data["bind_access_token"] = $odsTb["access_token"];
				$data["bind_expires_in"] = $odsTb["expires_in"];
				$data["bind_refresh_token"] = $odsTb["refresh_token"];
				$data["bind_active"] = 1;
				$l50Le = new User_BindConnectModel();
				$JOpS7 = $l50Le->checkBind($oPeFk, User_BindConnectModel::WEIXIN, $YKJ9A, $data);
				if ($JOpS7) {
					$msg = $JOpS7;
					$this->redirect($JOpS7);
				} else {
					$msg = __("检测绑定失败");
					$lp2wr = 250;
				}
			} else {
				$msg = __("获取token失败!");
				$lp2wr = 250;
			}
		} else {
			$msg = __("返回数据错误");
			$lp2wr = 250;
		}
		$this->render("login", $data, $msg, $lp2wr);
	}

	public function mpCallback()
	{
		
		$e5Ay1 = s("code", null);
		$data = array();
		$msg = "success";
		$lp2wr = 200;
		$ym6SM = false;
		if (Zero_Perm::checkUserPerm()) {
			$YKJ9A = Zero_Perm::getUserId();

		} else {
			$YKJ9A = 0;
			if ($e5Ay1) {
				$odsTb = $this->api->getOauthAccessToken($e5Ay1);

				if ($odsTb) {
					$WDqJN = $this->api->getOauthUserinfo($odsTb["access_token"], $odsTb["openid"]);
					$bind_id = sprintf("%s_%s", "weixin", $WDqJN["openid"]);

					$bind_row = User_BindConnectModel::getInstance()->getOne( $bind_id );
					

					if( $bind_row && $bind_row['user_id']){

						$YKJ9A = $bind_row['user_id'];

						$user_base = User_BaseModel::getInstance()->getOne( $YKJ9A );
						if( !$user_base ){
							$flag = User_BindConnectModel::getInstance()->edit( $bind_id,array('user_id'=>0) );
							$YKJ9A = 0;
						}
					}

					if(!$YKJ9A) {
						$seq_name = 'user_account';
						$seq = new Number_SeqModel();
						$user_account  = $seq->createNextSeq($seq_name, 10, false);

						$oPeFk = 'wx'.$user_account;

						$aR_D0 = User_InfoModel::getInstance()->register($oPeFk, rand(1000000000, 9999999999), null, null, null, false);

						$YKJ9A = $aR_D0["user_id"];

						if ($YKJ9A) {
							$gXoTn = array();
							$gXoTn["user_nickname"] = $WDqJN["nickname"];
							$gXoTn["user_avatar"] = $WDqJN["headimgurl"];
							$gXoTn["user_gender"] = $WDqJN["sex"];
							$JOpS7 = User_InfoModel::getInstance()->editAccount($YKJ9A, $gXoTn);
							$data = array();
							$data["bind_id"] = $bind_id;
							$data["bind_type"] = User_BindConnectModel::WEIXIN;
							$data["user_id"] = $YKJ9A;
							$data["bind_nickname"] = $WDqJN["nickname"];
							$data["bind_icon"] = $WDqJN["headimgurl"];
							$data["bind_gender"] = $WDqJN["sex"];
							$data["bind_country"] = $WDqJN["country"];
							$data["bind_province"] = $WDqJN["province"];
							$data["bind_city"] = $WDqJN["city"];
							$data["bind_openid"] = $WDqJN["openid"];
							$data["bind_unionid"] = isset($WDqJN["unionid"]) ? $WDqJN["unionid"] : 0;
							$data["bind_access_token"] = $odsTb["access_token"];
							$data["bind_expires_in"] = $odsTb["expires_in"];
							$data["bind_refresh_token"] = $odsTb["refresh_token"];
							$data["bind_active"] = 1;

							

							$l50Le = new User_BindConnectModel();
							$JOpS7 = $l50Le->checkBind($bind_id, User_BindConnectModel::WEIXIN, $YKJ9A, $data, false);
							
							if (Base_ConfigModel::ifPlantformFx()) {
								User_BaseModel::addSourceUserId($data["user_id"]);
							}
							if (Base_ConfigModel::ifStoreFx()) {
								User_BaseModel::addStoreSourceUserId($data["user_id"]);
							}
							$lCtyQ = "registration-of-welcome-information";
							$XKzDw = array();
							Message_TemplateModel::getInstance()->sendNoticeMsg($data["user_id"], 0, $lCtyQ, $XKzDw);
						}
					}
					$data = $WDqJN;
					if ($YKJ9A) {

						$msg = @$JOpS7;
						$rtpff = new LoginModel();
						$data = $rtpff->doLogin($YKJ9A);
                        $callback = s('callback');
                        if( !$callback ){
                            $detect = new Device_Detect();
                            if ($detect->isMobile())
                            {
                                $callback = sprintf('%s/%s', Zero_Registry::get('wap_url'), 'tmpl/member/member.html');
                            }
                            else
                            {
                                $callback = Zero_Registry::get('url');
                            }
                        }
                        location_to($callback);
					} else {
						$msg = __("检测绑定失败");
						$lp2wr = 250;
					}
				} else {
					$msg = __("获取token失败!!");
					$lp2wr = 250;
				}
			}
		}

		$this->render("login", $data, $msg, $lp2wr);
	}
	public function jscode2session()
	{
		$e5Ay1 = s("code", null);
		$data = array();
		if (Zero_Perm::checkUserPerm()) {
			$YKJ9A = Zero_Perm::getUserId();
		} else {
			$YKJ9A = 0;
		}
		if ($e5Ay1) {
			$lcQ57 = $this->api->getJsCode2Session($e5Ay1);
            
            // 测试
			//$lcQ57 = array();
			//$lcQ57["session_key"] = "111111";
			if ($lcQ57) {
				$QNLmw = urldecode(s("encryptedData"));
				$hkwZ6 = s("iv");
				$WJFDO = '';
				$QquSP = new WXBizDataCrypt($this->options["appid"], $lcQ57["session_key"]);
				$Ol0NA = $QquSP->decryptData($QNLmw, $hkwZ6, $WJFDO);


				// 测试
				//$Ol0NA=0;
				if ($Ol0NA == 0) {
					$msg = __('');
					$lp2wr = 200;
					$WDqJN = decode_json($WJFDO);
                    // 测试
					//$WDqJN["openId"] = "111111";
					$oPeFk = sprintf("%s_%s", "wxapp", $WDqJN["openId"]);
					if ($aR_D0 = User_BaseModel::getInstance()->getByAccount($oPeFk)) {
						$YKJ9A = $aR_D0["user_id"];
						if (Base_ConfigModel::ifStoreFx()) {
							User_BaseModel::addStoreSourceUserId($YKJ9A);
						}
					} else {
						$F0wVa = User_InfoModel::getInstance();
						$F0wVa->sql->startTransaction();
						$aR_D0 = $F0wVa->register($oPeFk, rand(1000000000, 9999999999), null, null, null, false);
						$YKJ9A = $aR_D0["user_id"];
						$Aq39y = array();
						$Aq39y[] = $YKJ9A;
						if ($YKJ9A) {
							$gXoTn = array();
							$gXoTn["user_nickname"] = $WDqJN["nickName"];
							$gXoTn["user_avatar"] = $WDqJN["avatarUrl"];
							$gXoTn["user_gender"] = $WDqJN["gender"];
							$JOpS7 = User_InfoModel::getInstance()->editAccount($YKJ9A, $gXoTn);
							check_rs($JOpS7, $Aq39y);
							$data = array();
							$data["bind_id"] = $oPeFk;
							$data["bind_type"] = User_BindConnectModel::WEIXIN;
							$data["user_id"] = $YKJ9A;
							$data["bind_nickname"] = $WDqJN["nickName"];
							$data["bind_icon"] = $WDqJN["avatarUrl"];
							$data["bind_gender"] = $WDqJN["gender"];
							$data["bind_country"] = $WDqJN["country"];
							$data["bind_province"] = $WDqJN["province"];
							$data["bind_city"] = $WDqJN["city"];
							$data["bind_openid"] = $WDqJN["openId"];
							$data["bind_unionid"] = isset($WDqJN["unionid"]) ? $WDqJN["unionid"] : 0;
							$data["bind_access_token"] = '';
							$data["bind_expires_in"] = '';
							$data["bind_refresh_token"] = '';
							$data["bind_active"] = 1;
							$l50Le = new User_BindConnectModel();
							$JOpS7 = $l50Le->checkBind($oPeFk, User_BindConnectModel::WEIXIN, $YKJ9A, $data, true);
							check_rs($JOpS7, $Aq39y);
							if (Base_ConfigModel::ifPlantformFx()) {
								User_BaseModel::addSourceUserId($YKJ9A);
							}
							if (Base_ConfigModel::ifStoreFx()) {
								User_BaseModel::addStoreSourceUserId($YKJ9A);
							}
							$lCtyQ = "registration-of-welcome-information";
							$XKzDw = array();
							Message_TemplateModel::getInstance()->sendNoticeMsg($data["user_id"], 0, $lCtyQ, $XKzDw);
						}
						if (!is_ok($Aq39y) || !$F0wVa->sql->commit()) {
							$F0wVa->sql->rollBack();
						}
					}
					$data = $WDqJN;
					if ($YKJ9A) {
						$msg = @$JOpS7;
						$rtpff = new LoginModel();
						$data = $data + (array) $rtpff->doLogin($YKJ9A);
						$data = $data + (array) User_InfoModel::getInstance()->getUserOne($YKJ9A);

                        //增加代码主要为了小程序同步主账号用s
                        $bind_info = User_BindConnectModel::getInstance()->get($oPeFk);
                        if($bind_info)
                        {
                            $data = $WDqJN;
                            $data['bind_info'] = current($bind_info);
                            $data = $data + (array) $rtpff->doLogin($data['bind_info']['user_id']);
                            $data = $data + (array) User_InfoModel::getInstance()->getUserOne($data['user_id']);
                            $data['user_avatar'] = $data['avatarUrl'];
                            $data['user_nickname'] = $data['nickName'];
                        }
                        //end

					} else {
						$msg = __("检测绑定失败");
						$lp2wr = 250;
					}
				} else {
					$msg = $Ol0NA;
					$lp2wr = 250;
				}
			} else {
				$msg = __("获取token失败!!!");
				$lp2wr = 250;
			}
		} else {
			$msg = __("返回数据错误");
			$lp2wr = 250;
		}
		$this->render("login", $data, $msg, $lp2wr);
	}

    public function bindMiniUser()
    {
        $user_account = s('account', null);
        $user_password  = s('pwd', null);
        $auth_code     = s('auth_code', null);
        $bind_id     = s('bind_id', null);
        $user_account = strtolower($user_account);
        $LoginModel  = new LoginModel();
        $data   = $LoginModel->login($user_account, $user_password, $auth_code);
        if($data)
        {
            $status = 200;
            $msg = "";
            $user_id = $data['user_id'];
        }
        else
        {
            $status = 250;
            $msg = $LoginModel->msg->getMsg();
            // 账号不存在就注册一个
            if($msg[0]['code'] == "9001")
            {
                $data = $LoginModel->register($user_account, $user_password, null, null, 0, true);
                $user_id = $data['user_id'];
                //分销用户来源 - 平台推广员功能，佣金平台出
                User_BaseModel::addSourceUserId($user_id);
                $status = 200;
            }
        }

        if($status == 200)
        {
            User_BindConnectModel::getInstance()->edit($bind_id,['user_id'=>$user_id,'bind_active'=>1]);
        }

        $this->render("login", $data, $msg, $status);
    }

	public function share()
	{
		$data = array();
		$Jdw35 = $this->api->checkAuth();

		if (!$this->api->getJsTicket()) {
			$data = array(sprintf("获取js_ticket失败: %s", $this->api->errCode));
			print_r(encode_json($data));
			die;
		} else {
			$y4spJ = s("href");
			$data = $this->api->getJsSign($y4spJ);
		}
		$this->render("login", $data);
	}

	public function wxConfig()
	{	


		$href = s('href');
		$data = array();
		
		$jssdk = new Connect_JSSDK($this->options['appid'],$this->options['appsecret']); 
		$data = $jssdk->getSignPackage($href);

		
		echo <<<EOT
wx.config({
    debug: false,
    appId: '{$data['appId']}',
    timestamp: '{$data['timestamp']}',
    nonceStr: '{$data['nonceStr']}',
    signature: '{$data['signature']}',
    href: '{$href}',
    jsApiList: ['onMenuShareTimeline','onMenuShareAppMessage']
});


EOT;

	die;
		/*$Jdw35 = $this->api->checkAuth( $this->options['appid'],$this->options['appsecret']);



		Zero_Log::log($this->api->getJsTicket(), 'wx_config_3', Zero_Log::INFO);

		if (!$this->api->getJsTicket()) {




			$data = array(sprintf("获取js_ticket失败: %s", $this->api->errMsg));

			Zero_Log::log(json_encode($data), 'wx_config_1', Zero_Log::INFO);


			print_r(encode_json($data));
			die;
		} else {





			$y4spJ = s("href");
			$data = $this->api->getJsSign($y4spJ);

			Zero_Log::log(json_encode($data), 'wx_config_2', Zero_Log::INFO);

			if (Base_ConfigModel::getConfig("plantform_fx_enable")) {
				$HfrY1 = Zero_Perm::getUserId();
				$data["data"]["href"] = $y4spJ . "&FX=" . $HfrY1;
			} else {
				$data["data"]["href"] = $y4spJ;
			}
		}*/

		
		$this->render("login", $data);
	}
	public function wxPayConfig()
	{
		$data = array();
		$this->render("login", $data);
	}
	public function getQRCode()
	{
		$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_app_secret"), "cache_name" => "wechat");
		$this->api = new Zero_Api_Wechat($this->options);
		$data = array();
		$K9A07 = s("scene_id", "index");
		if (is_numeric($K9A07)) {
			$Lnyue = $this->api->getQRCode($K9A07);
		} else {
			$qHHLI["scene_id"] = s("scene_id", "index");
			if ($mAidM = i("fxid")) {
				$qHHLI["fxid"] = $mAidM;
			}
			if ($dcxk0 = i("chain_id")) {
				$qHHLI["chain_id"] = $dcxk0;
			}
			$K9A07 = http_build_query($qHHLI);
			$Lnyue = $this->api->getQRCode($K9A07, 2);
		}
		if ($Lnyue) {
			$data = $Lnyue;
			$y4spJ = $this->api->getQRUrl($Lnyue["ticket"]);
			$data["url"] = $y4spJ;
			if ("index" == $K9A07) {
				$_REQUEST["config_type"][] = "site";
				$_REQUEST["site"] = array("config_key" => "mp_img_url", "config_value" => $y4spJ, "config_type" => "site", "config_type" => "site");
				Base_ConfigModel::getInstance()->save();
			}
		}
		$this->render("login", $data);
	}
	public function getMiniAppQRCode()
	{
		$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_xcx_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_xcx_app_secret"), "cache_name" => "wechat");
		$this->api = new Zero_Api_Wechat($this->options);
		$data = array();
		$QtCY3 = s("path");
		$Lnyue = $this->api->getWxAcode($QtCY3);
		$msg = '';
		if ($Lnyue) {
			$I8J5y = "acode";
			$y4spJ = sprintf("%s/account/data/media/plantform/xcx/%s.png", Zero_Registry::get("base_url"), $I8J5y);
			$QJMmn = sprintf("%s/data/media/plantform/xcx/%s.png", APP_PATH, $I8J5y);
			$VvFQP = dirname($QJMmn);
			if (!file_exists($VvFQP) && !mkdir($VvFQP, 511, true)) {
				$msg = "ERROR_CREATE_DIR";
			} else {
				if (!is_writeable($VvFQP)) {
					$msg = "ERROR_DIR_NOT_WRITEABLE";
				} else {
					file_put_contents($QJMmn, $Lnyue);
					$data["url"] = $y4spJ;
					$_REQUEST["config_type"][] = "site";
					$_REQUEST["site"] = array("config_key" => "xcx_img_url", "config_value" => $y4spJ, "config_type" => "site", "config_type" => "site");
					Base_ConfigModel::getInstance()->save();
				}
			}
		}
		$this->render("login", $data, $msg);
	}
	public function getMiniAppQRCodeUnlimit()
	{
		$this->options = array("appid" => Base_ConfigModel::getConfig("wechat_xcx_app_id"), "appsecret" => Base_ConfigModel::getConfig("wechat_xcx_app_secret"), "cache_name" => "wechat");
		$this->api = new Zero_Api_Wechat($this->options);
		$QtCY3 = s("path", s("Path"));
		$TQ_wJ = parse_url($QtCY3);
		$iVDw9 = $TQ_wJ["query"];
		$W9FSV = ltrim($TQ_wJ["path"], "/");
		$Lnyue = $this->api->getWxAcodeUnlimit($iVDw9, $W9FSV);
		if ($Lnyue) {
			$OWmFf = array();
			$OWmFf["path"] = $QtCY3;
			$OWmFf["item_id"] = i("item_id");
			$OWmFf["user_id"] = i("user_id");
			$OWmFf["activity_id"] = i("activity_id");
			$I8J5y = md5(encode_json($OWmFf));
			$y4spJ = sprintf("%s/account/data/media/plantform/xcx/temp/%s.png", Zero_Registry::get("base_url"), $I8J5y);
			$QJMmn = sprintf("%s/data/media/plantform/xcx/temp/%s.png", APP_PATH, $I8J5y);
			$VvFQP = dirname($QJMmn);
			if (!file_exists($VvFQP) && !mkdir($VvFQP, 511, true)) {
				$msg = "ERROR_CREATE_DIR";
			} else {
				if (!is_writeable($VvFQP)) {
					$msg = "ERROR_DIR_NOT_WRITEABLE";
				} else {
					file_put_contents($QJMmn, $Lnyue);
					$data["url"] = $y4spJ;
				}
			}
		}
		$this->render("login", $data);
	}



     // 绑定微信小程序，通过手机号自动注册账号信息
    public function bindMiniUserByMobile()
	{
		
		$encryptedData = s("encryptedData");
		$iv = s("iv");
		$code = s("code");
       
		
		if(!$encryptedData){
		  $data = array();
		  $msg = "获取用户信息encryptedData失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		if(!$iv){
		  $data = array();
		  $msg = "获取用户信息iv失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		if(!$code){
		  $data = array();
		  $msg = "获取用户信息code失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
        
        $codeResult = $this->api->getJsCode2Session($code);
        $WJFDO = '';
        
		 $encryptedData = urldecode($encryptedData);
		$WXBizDataCrypt = new WXBizDataCrypt($this->options["appid"], $codeResult["session_key"]);
		$wxinfo = $WXBizDataCrypt->decryptData($encryptedData, $iv, $WJFDO);
      
		if($wxinfo == 0){
		
		}else{
		  $data = array();
		  $msg = "获取用户手机号失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
        
		$WDqJN = json_decode($WJFDO,true);
        if(!$WDqJN){
		  $data = array();
		  $msg = "获取用户手机号失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		$phoneNumber = $WDqJN["phoneNumber"] ;


		// 根据用户的手机号登录账号start

		// 根据用户的手机号登录账号end
		


		$data = array();
		$data["phoneNumber"] =  $phoneNumber  ;
		$data["openid"] = $codeResult["openid"]  ;
		$data["session_key"] =  $codeResult["session_key"]  ;
		$msg = "获取用户手机号成功";
        $status = 200;
        return $this->render("login", $data, $msg,$status);
	}
    


	  
	// 微信小程序的手机号登录
   
	public function  wxXcxMobileLogin()
	{
		$e5Ay1 = s("code", null);
		$phoneNumber = s("phoneNumber");//通过微信的手机号注册登录
		$data = array();
		if (Zero_Perm::checkUserPerm()) {
			$YKJ9A = Zero_Perm::getUserId();
		} else {
			$YKJ9A = 0;
		}

		// 检测一下数据信息
		$encryptedData = s("encryptedData");
		$iv = s("iv");
		$code = s("code");
      
		if(!$encryptedData){
		  $data = array();
		  $msg = "获取用户信息encryptedData失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}

		/******
		if(!$iv){
		  $data = array();
		  $msg = "获取用户信息iv失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		if(!$code){
		  $data = array();
		  $msg = "获取用户信息code失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		****/
        
		/********
		$codeInfo = $this->api->getJsCode2Session($code);

		$encryptedData = urldecode($encryptedData);
		$hkwZ6 = s("iv");
		$WJFDO = '';
		$WXBizDataCrypt = new WXBizDataCrypt($this->options["appid"], $codeInfo["session_key"]);
		$resFlag = $WXBizDataCrypt->decryptData($encryptedData, $iv, $WJFDO);

		if($resFlag == 0){
		
		}else{
          $data = array();
		  $msg = "获取微信基本用户信息失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}

		$wxInfo = decode_json($WJFDO);
		if($wxInfo){
		
		}else{
		  $data = array();
		  $msg = "获取微信基本用户信息失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		*****/
        
		$openid = s("openid");
		$session_key = s("session_key");
         
	

        // 登录方式：微信授权登录
        $_POST["logintype"] = "wxmobileLogin";
        $user_account = strtolower($phoneNumber);
        $LoginModel  = new LoginModel();

		$LoginModel->sql->startTransaction();
		$flag = true;

		// 根据手机号登录，账号不存在就注册
        $data   = $LoginModel->login($user_account);
        
		
        if($data)
        {
            $status = 200;
            $msg = "用户登录成功";
            $user_id = $data['user_id'];
        }
        else
        {
            $status = 250;
            $msg = $LoginModel->msg->getMsg();

		
            // 账号不存在就注册一个
            if($msg[0]['code'] == "9001")
            {
                $data = $LoginModel->register($user_account);
                $user_id = $data['user_id'];
				$res = $LoginModel->doLogin($user_id);
				$data =  $data  + (array)$res ;

                //分销用户来源 - 平台推广员功能，佣金平台出
               // User_BaseModel::addSourceUserId($user_id);
				if($user_id){
					$status = 200;
					$msg = "用户登录成功";
					$flag = $flag && true ;
				}else{
				    $status = 250;
					$msg = "用户初始化失败";
					$flag = $flag && false ;
				} 

                if($data["user_id"]){
	                // 分销商品信息
					if (Base_ConfigModel::ifPlantformFx()) {
						User_BaseModel::addSourceUserId($data["user_id"]);
					}
					if (Base_ConfigModel::ifStoreFx()) {
						User_BaseModel::addStoreSourceUserId($data["user_id"]);
					}
			    }





                
            }
        }





        if($status == 200)
        {  

			$User_BindConnectModel = new User_BindConnectModel();
            
			// 绑定手机号
            $bind_id = $phoneNumber ;
            
			$where = array();
			$where["bind_id"] = $bind_id ;
			$where["bind_type"] = User_BindConnectModel::MOBILE ;
			$bind_row = User_BindConnectModel::getInstance()->findOne($where) ;

		
			if(!$bind_row){
			 //  不存在就添加手机号信息
              
			  $bind_row = array();
			  $bind_row["bind_active"] = "1";
			  $bind_row["user_id"] = $user_id ;
			  $bind_row["bind_type"] =  User_BindConnectModel::MOBILE ;
			  $bind_row["bind_id"] =$bind_id ;
			  $bind_row["bind_openid"] =$bind_id ;

			  $flag1 =User_BindConnectModel::getInstance()->add($bind_row);
			  $flag = $flag1 && true ;
			}



			// 绑定微信
             
			 $bind_id = sprintf("%s_%s", "wxapp", $openid);
             
			$binddata = array();
			$binddata["bind_id"] = $bind_id;
			$binddata["bind_type"] = User_BindConnectModel::WEIXIN;
			$binddata["user_id"] = $user_id;
			/*********
			$binddata["bind_nickname"] = $wxInfo["nickName"];
			$binddata["bind_icon"] = $wxInfo["avatarUrl"];
			$binddata["bind_gender"] = $wxInfo["gender"];
			$binddata["bind_country"] = $wxInfo["country"];
			$binddata["bind_province"] = $wxInfo["province"];
			$binddata["bind_city"] = $wxInfo["city"];
			$binddata["bind_openid"] = $wxInfo["openId"];
			$binddata["bind_unionid"] = isset($wxInfo["unionid"]) ? $wxInfo["unionid"] : 0;
			*****/
			$binddata["bind_access_token"] = '';
			$binddata["bind_expires_in"] = '';
			$binddata["bind_refresh_token"] = '';
			$binddata["bind_active"] = 1;

			
			// 查询一下，查不到就添加，查到就更新

			$where = array();
			$where["bind_id"] = $bind_id ;
			$where["bind_type"] = User_BindConnectModel::WEIXIN ;

            /****
			$bind_row = User_BindConnectModel::getInstance()->findOne($where) ;
			if($bind_row){
			   $flag1 = User_BindConnectModel::getInstance()->edit($bind_id,$binddata);
			}else{
		       
			   $flag1 =User_BindConnectModel::getInstance()->add($binddata);
			   $flag = $flag1 && true ;
			}
			****/

			// 更新用户的信息
			$userInfo = array();
		//	$userInfo["user_nickname"] = $wxInfo["nickName"];
		//	$userInfo["user_avatar"] = $wxInfo["avatarUrl"];
		//	$userInfo["user_gender"] = $wxInfo["gender"];
			$userInfo['user_mobile'] =  $phoneNumber;
			$flag1 = User_InfoModel::getInstance()->editAccount($user_id, $userInfo);


			//$flag = $flag1 && true ;


			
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
        $this->render("login", $data, $msg, $status);


	}


    //微信小程序登录或注册
    public function  wxXcxMobileLoginOrRegister()
    {
        $encryptedData  = s("encryptedData");
        $iv             = s("iv");
        $code           = s("code");

        if(!$encryptedData){
            $data   = array();
            $msg    = "获取用户信息encryptedData失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }
        if(!$iv){
            $data = array();
            $msg = "获取用户信息iv失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }
        if(!$code){
            $data = array();
            $msg = "获取用户信息code失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }

        $codeResult  = $this->api->getJsCode2Session($code);
        $openid      = $codeResult["openid"];
        $session_key = $codeResult["session_key"];

        $WJFDO = '';
        $encryptedData  = urldecode($encryptedData);
        $WXBizDataCrypt = new WXBizDataCrypt($this->options["appid"], $session_key);
        $wxinfo = $WXBizDataCrypt->decryptData($encryptedData, $iv, $WJFDO);

        if($wxinfo == 0){

        }else{
            $data   = array();
            $msg    = "获取用户手机号失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }


        Zero_Log::log($WJFDO, 'wx_decryptData', Zero_Log::INFO);

        $WDqJN = json_decode($WJFDO,true);
        if(!$WDqJN){
            $data = array();
            $msg  = "获取用户手机号失败";
            $status = 250;
            return $this->render("login", $data, $msg,$status);
        }

        $phoneNumber = $WDqJN["phoneNumber"];


        $data = array();
        if (Zero_Perm::checkUserPerm()) {
            $YKJ9A = Zero_Perm::getUserId();
        } else {
            $YKJ9A = 0;
        }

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
            $status = 200;
            $msg = "用户登录成功";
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
                    // 分销商品信息
                    if (Base_ConfigModel::ifPlantformFx()) {
                        User_BaseModel::addSourceUserId($data["user_id"]);
                    }
                    if (Base_ConfigModel::ifStoreFx()) {
                        User_BaseModel::addStoreSourceUserId($data["user_id"]);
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
                $bind_row["bind_active"] = "1";
                $bind_row["user_id"] = $user_id ;
                $bind_row["bind_type"] =  User_BindConnectModel::MOBILE ;
                $bind_row["bind_id"] =$bind_id ;
                $bind_row["bind_openid"] =$bind_id ;

                $flag1 =User_BindConnectModel::getInstance()->add($bind_row);
                $flag = $flag1 && true ;
            }

            // 更新用户的信息
            $userInfo = array();
            $userInfo['user_mobile'] =  $phoneNumber;
            $flag1 = User_InfoModel::getInstance()->editAccount($user_id, $userInfo);
        }

        $data['openid'] = $openid;

        if( $flag !== false && $LoginModel->sql->commit() )
        {
            $status = 200 ;
            $msg = "登录成功" ;
            // 物业集成：登录成功后显式关联待绑定会员（独立模块；异常不影响登录）
            if (!empty($user_id) && !empty($phoneNumber)
                && is_file(ROOT_PATH . '/shop/modules/property/services/PropertyLoginHook.php'))
            {
                require_once ROOT_PATH . '/shop/modules/property/services/PropertyLoginHook.php';
                PropertyLoginHook::afterMobileLogin($user_id, $phoneNumber);
            }
        }else{
            $status = 250 ;
            $msg = "登陆失败" ;
            $LoginModel->sql->rollBack();
        }


        $this->render("login", $data, $msg, $status);
    }


    // 小程序获取openid 
    public function  getOpendidByCode()
	{
		
		
		$code = s("code");
		if(!$code){
		  $data = array();
		  $msg = "获取用户信息code失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
        
        $codeResult = $this->api->getJsCode2Session($code);

        if($codeResult ){
        }else{
          $data = array();
		  $msg = "获取openid失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
        }

        $data = array();
        $data = $codeResult ;
		$msg = "获取openid成功";
        $status = 200;
        return $this->render("login", $data, $msg,$status);
	}

    // 检查微信是否绑定信息
	public function  checkWexinBind()
	{
		

		if(Zero_Perm::checkUserPerm()) {
			$user_id = Zero_Perm::getUserId();
		} else {
			$user_id = 0;
            
          $data = array();
		  $msg = "请先登录";
          $status = 250;
          return $this->render("login", $data, $msg,$status);

		}
		$where = array();
		$where["user_id"] = $user_id ;
		$where["bind_type"] = User_BindConnectModel::WEIXIN ;
		$bind_row = User_BindConnectModel::getInstance()->findOne($where) ;
		$bind_wxstatus = 0;
		if($bind_row){
            $bind_wxstatus = 1;
		}else{
           $bind_wxstatus = 2;
		}
        $data = array();
        $data["bind_wxstatus"] = $bind_wxstatus ;
        $data = $data + (array)$bind_row ;

		$msg = "绑定微信的状态";
        $status = 200;
        return $this->render("login", $data, $msg,$status);
	}

	// 绑定微信小程序的功能
	public function bindWxXcheUser()
	{
		
		if(Zero_Perm::checkUserPerm()) {
			$user_id = Zero_Perm::getUserId();
		} else {
		  $user_id = 0;
          $data = array();
		  $msg = "请先登录";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		$code = s("code");
		$encryptedData = s("encryptedData");
		$iv = s("iv");
		if($code && $encryptedData && $iv){


		}else{
          $data = array();
		  $msg = "微信授权信息不能为空";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		$wxinfo = $this->api->getJsCode2Session($code);
		if($wxinfo){

		}else{
		  $data = array();
		  $msg = "微信授权失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}

		$encryptedDataInfo = urldecode($encryptedData);
				
		$wxdeDataInfo = '';
		$WXBizDataCrypt = new WXBizDataCrypt($this->options["appid"], $wxinfo["session_key"]);
		$deflag = $WXBizDataCrypt->decryptData($encryptedDataInfo, $iv, $wxdeDataInfo);
		if($deflag == 0){

		}else{
          
          $data = array();
		  $msg = "微信授权失败";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}
		$wxdeDataInfo = decode_json($wxdeDataInfo);

		$where = array();
		$where["user_id"] = $user_id ;
		$where["bind_type"] = User_BindConnectModel::WEIXIN ;
		$bind_row = User_BindConnectModel::getInstance()->findOne($where) ;
        
        $User_BindConnectModel = new User_BindConnectModel();
        $User_BindConnectModel->sql->startTransaction();


        $rwo = array();
        $flag  = true ;
		$userinforow = array();
		$userinforow["user_nickname"] = $wxdeDataInfo["nickName"];
		$userinforow["user_avatar"] = $wxdeDataInfo["avatarUrl"];
		$userinforow["user_gender"] = $wxdeDataInfo["gender"];
		$flag1 = User_InfoModel::getInstance()->editAccount($user_id, $userinforow);

		$flag  =  $flag && $flag1 ;
		
		$bind_id = sprintf("%s_%s", "wxapp", $wxdeDataInfo["openId"]);
		$data = array();
		$data["bind_id"] = $bind_id;
		$data["bind_type"] = User_BindConnectModel::WEIXIN;
		$data["user_id"] = $user_id;
		$data["bind_nickname"] = $wxdeDataInfo["nickName"];
		$data["bind_icon"] = $wxdeDataInfo["avatarUrl"];
		$data["bind_gender"] = $wxdeDataInfo["gender"];
		$data["bind_country"] = $wxdeDataInfo["country"];
		$data["bind_province"] = $wxdeDataInfo["province"];
		$data["bind_city"] = $wxdeDataInfo["city"];
		$data["bind_openid"] = $wxdeDataInfo["openId"];
		$data["bind_unionid"] = isset($wxdeDataInfo["unionid"]) ? $wxdeDataInfo["unionid"] : 0;
		$data["bind_access_token"] = '';
		$data["bind_expires_in"] = '';
		$data["bind_refresh_token"] = '';
		$data["bind_active"] = 1;
		

		if($bind_row){
			   $flag1 = User_BindConnectModel::getInstance()->edit($bind_row["bind_id"],$data);
			  
			   $flag  =  $flag && true ;
		}else{
			   $flag1 =User_BindConnectModel::getInstance()->add($data);
			    $flag  =  $flag && true ;
		}

		if( $flag && $User_BindConnectModel->sql->commit() )
        {
		   
		   $status = 200 ;
		   $msg = "微信绑定成功" ;

		}else{
		   $status = 250 ;
		   $msg = "微信绑定失败" ;
		   $User_BindConnectModel->sql->rollBack();
		}

		$msg = "微信绑定成功";
        $status = 200;
        return $this->render("login", $data, $msg,$status);

	}

    // 解绑微信
    public function  unbindWx(){

    	if(Zero_Perm::checkUserPerm()) {
			$user_id = Zero_Perm::getUserId();
		} else {
		  $user_id = 0;
          $data = array();
		  $msg = "请先登录";
          $status = 250;
          return $this->render("login", $data, $msg,$status);
		}

		$where = array();
		$where["user_id"] = $user_id ;
		$where["bind_type"] = User_BindConnectModel::WEIXIN ;
		$bind_row = User_BindConnectModel::getInstance()->find($where) ;
		foreach($bind_row as $k=>$v){
           $bind_id = $v["bind_id"] ;
           User_BindConnectModel::getInstance()-> remove($bind_id);
		}
        $data = array();
		$msg = "解绑成功";
        $status = 200;
        return $this->render("login", $data, $msg,$status);
        
    }
    
    
    // 微信公众号绑定账号信息
    
    public function wxBindLogin()
	{
		
		

		if (Zero_Perm::checkUserPerm()) {

		}else{
           throw new Exception(__("请先登录"));
           return true ;
		}

		if(Zero_Utils_Device::isWeixin()){

		}else{
             throw new Exception(__("请在微信中绑定"));
             return true ;
		}

		$detect = new Device_Detect();
		if ($detect->isMobile())
        {
           
        }else{
        	 throw new Exception(__("请在微信中绑定"));
           return true ;
        }

        
        $callbackurl = s("callbackurl"); // 绑定成功回调的的前端地址url

		$userid = Zero_Perm::getUserId();

		$User_BindConnectModel = new User_BindConnectModel();
		$where = array();
		$where["bind_type"] =  User_BindConnectModel::WEIXIN ;
		$where["user_id"] =  $userid ;
		$where["bind_active"] =  "1" ;
		$res = $User_BindConnectModel->find($where);
		
		if($res){
	        $user = User_BaseModel::getInstance()->findOne(array('user_id'=>current($res)['user_id']));
	        location_to(sprintf('%s/%s?token=%s', Zero_Registry::get('wap_url'), '#/pages/user/account',$user["user_token"]));
	        die;
		}
        
        if($callbackurl){

        }else{
           $callbackurl = sprintf('%s/%s', Zero_Registry::get('wap_url'), '#/pages/user/account') ;
        }
        $callbackurl = urlencode($callbackurl);
		$redirectUrl = sprintf("%s?ctl=Connect_Weixin&met=wxCallback&type=uniapp&callbackurl=%s", Zero_Registry::get("url"),$callbackurl);

       
		
		$url = $this->api->getOauthRedirect($redirectUrl, 1, "snsapi_userinfo");

        location_to($url);


        die;
		
	}

    // 微信回调的方法
	public function wxCallback()
	{
		$code = s("code", null);
		$data = array();
		$msg = "success";
		$status = 200;
		$flag = false;


		if (Zero_Perm::checkUserPerm()) {
			$userid = Zero_Perm::getUserId();
		} else {
	        
	        throw new Exception(__("请先登录"));
            return true ;
	        $userid = 0;
	         
		}

		if($code){
		}else{
	         
	           throw new Exception(__("微信code不存在"));
               return true ;
			
		}
		
			$wxdeInfo = $this->api->getOauthAccessToken($code);
			if($wxdeInfo){
             
             

			}else{
               throw new Exception(__("解析数据错误"));
               return true ;
			
			}
			
			// 回调地址信息
			$callbackurl = s("callbackurl");

			$wxUserInfo = $this->api->getOauthUserinfo($wxdeInfo["access_token"], $wxdeInfo["openid"]);
			if (isset($wxUserInfo["unionid"])) {
					$bind_id = sprintf("%s_%s", "weixin", $wxUserInfo["unionid"]);
			} else {
			   throw new Exception(__("unionid 不存在"));
			   return true ;
			}


				$data = array();
				$data["bind_id"] = $bind_id;
				$data["bind_type"] = User_BindConnectModel::WEIXIN;
				$data["user_id"] = $userid;
				$data["bind_nickname"] = $wxUserInfo["nickname"];
				$data["bind_icon"] = $wxUserInfo["headimgurl"];
				$data["bind_gender"] = $wxUserInfo["sex"];
				$data["bind_country"] = $wxUserInfo["country"];
				$data["bind_province"] = $wxUserInfo["province"];
				$data["bind_city"] = $wxUserInfo["city"];
				$data["bind_openid"] = $wxUserInfo["openid"];
				$data["bind_unionid"] = isset($wxUserInfo["unionid"]) ? $wxUserInfo["unionid"] : 0;
				$data["bind_access_token"] = $wxdeInfo["access_token"];
				$data["bind_expires_in"] = $wxdeInfo["expires_in"];
				$data["bind_refresh_token"] = $wxdeInfo["refresh_token"];
				$data["bind_active"] = 1;



				$User_BindConnectModel = new User_BindConnectModel();
				// 先查询，查询不到就添加
				// 然后添加
			    $where = array();
			    $where["bind_id"] = $bind_id; 
			    //$where["user_id"] = $userid;
			    $bindrow = $User_BindConnectModel -> findOne($where);
			    if($bindrow){
			       unset($data["bind_id"]);
                   $User_BindConnectModel->edit($bindrow["bind_id"],$data);
                   $flag = true ;
			    }else{
                    $User_BindConnectModel->add($data,true);
                    $flag = true ;
			    }

                // 更新用户信息
                
                /********
			    $userinforow = array();
				$userinforow["user_nickname"] = $wxUserInfo["nickname"];
				$userinforow["user_avatar"] = $wxUserInfo["headimgurl"];
				$userinforow["user_gender"] = $wxUserInfo["sex"];
				$flag1 = User_InfoModel::getInstance()->editAccount($userid, $userinforow);
				****/

				


				if($flag) {
					$msg = "绑定成功";
					$status = 200;
					$this->redirect($callbackurl);
					return true ;
				} else {
					$data = array();
					$msg = __("绑定失败");
					$status = 250;
				}
			
		       $this->render("login", $data, $msg, $status);
	}

	// 微信app的绑定信息用户信息
	
	public function bindUserFomApp()
	{
		
				$data = array();
				$msg = "success";
				$status = 200;
				$flag = false;

		        
		        
		        $bind_id = s("bind_id");
		        $access_token = s("access_token");
		        $openid = s("openid");
		        $bind_avator = s("bind_avator");
		        $bind_nickname = s("bind_nickname");
		        $bind_gender = s("bind_gender");
		        $type = s("type");


				if (Zero_Perm::checkUserPerm()) {
					$userid = Zero_Perm::getUserId();
				} else {
			        
			        throw new Exception(__("请先登录"));
		            return true ;
			        $userid = 0;  
				}
				// 验证一下数据信息
				if($bind_id){

				}else{
					throw new Exception(__("bind_id不能为空"));
		            return true ;
				}
				if($access_token){

				}else{
					throw new Exception(__("access_token不能为空"));
		            return true ;
				}
				if($openid){

				}else{
					throw new Exception(__("openid不能为空"));
		            return true ;
				}

				if($type){

				}else{
					throw new Exception(__("type不能为空"));
		            return true ;
				}


				if($bind_avator){

				}else{
					$bind_avator = "";
				}
				if($bind_nickname){

				}else{
					$bind_nickname = "";
				}

				if($bind_gender){

				}else{
					$bind_gender = 0 ;
				}
				
		        
		        $bind_type = "";
				if($type == "weixin"){
		         $bind_type = User_BindConnectModel::WEIXIN;
		         $bind_id = sprintf("%s_%s", "weixin", $bind_id);
				}
				$data = array();
				$data["bind_id"] = $bind_id;
				$data["bind_type"] =  $bind_type;
				$data["user_id"] = $userid;
				$data["bind_nickname"] = $bind_nickname;
				$data["bind_icon"] = $bind_avator ;
				$data["bind_gender"] =  $bind_gender ;
				$data["bind_openid"] = $openid;
				$data["bind_unionid"] = isset($bind_id) ? $bind_id : 0;
				$data["bind_access_token"] = $access_token;
				$data["bind_active"] = 1;


				$User_BindConnectModel = new User_BindConnectModel();
				// 先查询，查询不到就添加
				// 然后添加
			    $where = array();
			    $where["bind_id"] = $bind_id; 
			    $bindrow = $User_BindConnectModel -> findOne($where);
			    if($bindrow){
			       unset($data["bind_id"]);
                   $User_BindConnectModel->edit($bindrow["bind_id"],$data);
                   $flag = true ;
			    }else{
                    $User_BindConnectModel->add($data);
                    $flag = true ;
			    }
                // 更新用户信息
                /******
			    $userinforow = array();
				$userinforow["user_nickname"] = $data["bind_nickname"] ;
				$userinforow["user_avatar"] = $data["bind_icon"];
				$userinforow["user_gender"] = $data["bind_gender"] ;
				$flag1 = User_InfoModel::getInstance()->editAccount($userid, $userinforow);
				*****/
				if($flag) {
					$msg = "绑定成功";
					$status = 200;
				} else {
					$data = array();
					$msg = __("绑定失败");
					$status = 250;
				}
		       $this->render("login", $data, $msg, $status);
	}
	











}
class WxErrorCode
{
	public static $OK = 0;
	public static $IllegalAesKey = -41001;
	public static $IllegalIv = -41002;
	public static $IllegalBuffer = -41003;
	public static $DecodeBase64Error = -41004;
}
class WXBizDataCrypt
{
	private $appid;
	private $sessionKey;
	public function WXBizDataCrypt($u3aBL, $wny1B)
	{
		$this->sessionKey = $wny1B;
		$this->appid = $u3aBL;
	}
	public function decryptData($QNLmw, $hkwZ6, &$data)
	{
		if (strlen($this->sessionKey) != 24) {
			return WxErrorCode::$IllegalAesKey;
		}
		$l4c3e = base64_decode($this->sessionKey);
		if (strlen($hkwZ6) != 24) {
			return WxErrorCode::$IllegalIv;
		}
		$AVvyp = base64_decode($hkwZ6);
		$uUGnd = base64_decode($QNLmw);
		$A0HE9 = openssl_decrypt($uUGnd, "AES-128-CBC", $l4c3e, 1, $AVvyp);
		$IJslb = json_decode($A0HE9);
		if ($IJslb == NULL) {
			return WxErrorCode::$IllegalBuffer;
		}
		if ($IJslb->watermark->appid != $this->appid) {
			return WxErrorCode::$IllegalBuffer;
		}
		$data = $A0HE9;
		return WxErrorCode::$OK;
	}
}