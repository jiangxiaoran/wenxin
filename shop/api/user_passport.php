<?php
require_once '../configs/config.ini.php';
require_once LIB_PATH .'/Sign.php';
/** 用户注册接口 */

$signC = new Sign();
parse_str(file_get_contents("php://input"),$_REQUEST);
Zero_Log::log(['user_register' => $_REQUEST], 'user_register', Zero_Log::INFO);
$sign = request_string('sign');
$sign1 = $signC->sign_build($_REQUEST);

if($sign != $sign1 ){

    $signC->_json([
        'code' => 4001,
        'msg' => '签名验证错误'
    ]);
}
$loginName = $_REQUEST['loginName'];//用户名--手机号

$type = $_REQUEST['type'];
$userBaseModel = User_BaseModel::getInstance();
$return_data = array();
$rs_rows = array();
$if_userExitst = User_BaseModel::getInstance()->findOne(array('user_account'=>$loginName));
// Zero_Log::log(['if_userExitst' => $if_userExitst], 'user_register', Zero_Log::INFO);
if($if_userExitst){ //用户存在直接登录
      
       $code = '200';
       $msg  = '登录成功';
       $user_id = $if_userExitst['user_id'];
       $user_key = $if_userExitst['user_key'];
       $user_base_reg_row = $if_userExitst;
}else{ //用户不存在先注册

      $code = '200';
      $msg  = '登录成功';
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
      $user_base_reg_row['user_account']   = $loginName;

      $user_base_reg_row['user_nickname'] = $loginName;
      $user_base_reg_row['user_state']   = 1;
      $user_base_reg_row['user_key']     = $user_key;
      $user_base_reg_row['user_salt']    = $user_salt;

      $user_base_reg_row['rights_group_id']  = 0;

      srand((double) microtime() * 1000000);
      $user_base_reg_row['user_token']  = uniqid(rand());
      $flag = $userBaseModel->add($user_base_reg_row);
      if (false === check_rs($flag, $rs_rows))
      {
            $signC->_json([
                  'code' => 250,
                  'msg' => '用户base信息同步失败'
             ]); 
      }
      array_push($rs_rows, $flag);
      $user_login_reg_row                        = array();
      $user_login_reg_row['user_id']           = $user_id;
      $user_login_reg_row['user_reg_time']       = date('Y-m-d H:i:s', $now_time);
      $user_login_reg_row['user_reg_ip']       = $ip;
      $user_login_reg_row['user_lastlogin_time'] = date('Y-m-d H:i:s', $now_time);;
      $user_login_reg_row['user_lastlogin_ip']   = $ip;
      $user_login_reg_row['user_count_login']    = 1;


      $User_LoginModel = User_LoginModel::getInstance();
      $flag = $User_LoginModel->add($user_login_reg_row);
      if (false === check_rs($flag, $rs_rows))
      {
            $signC->_json([
                  'code' => 250,
                  'msg' => '用户login信息同步失败'
             ]); 
      }
      array_push($rs_rows, $flag);

      $user_info_reg_row                        = array();
      $user_info_reg_row['user_id']             = $user_id;
      $user_info_reg_row['user_mobile']         = $loginName;
      $user_info_reg_row['user_level_id']       = 1;
      $user_info_reg_row['user_avatar']         = Base_ConfigModel::getConfig('default_user_avatar');

      $User_InfoModel = User_InfoModel::getInstance();


      $flag = $User_InfoModel->add($user_info_reg_row);
      if (false === check_rs($flag, $rs_rows))
      {
            $signC->_json([
                  'code' => 250,
                  'msg' => '用户info信息同步失败'
             ]); 
          
      }
      //connect绑定操作
	$User_BindConnectModel = new User_BindConnectModel();
	$flag = $User_BindConnectModel->bindUserInfo(1, ['bind_id'=>$loginName], $user_id);
      if (false === check_rs($flag, $rs_rows))
      {
            $signC->_json([
                  'code' => 250,
                  'msg' => '用户信息绑定失败'
             ]); 
          
      }
      array_push($rs_rows, $flag);
     

}
$LoginModel  = new LoginModel();
$data =  $LoginModel->doLogin($user_id, $user_base_reg_row); 
//Zero_Log::log(['data' => $data], 'user_register', Zero_Log::INFO);
      
          



 
  
 $return = array();
 $return['code']   = $code;   //200-成功；非200，需返回错误原因，方便检查接口调用失败原因。
 $return['msg']    = $msg;
 $return['data']    = $data;
echo json_encode($return);die;
