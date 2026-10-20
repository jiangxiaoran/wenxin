<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_SecurityCtl extends AccountController
{
    /* @var $userBaseModel User_BaseModel */
    public $userBaseModel = null;
    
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
        Zero_Perm::checkLogin(true);
        $this->userBaseModel = User_BaseModel::getInstance();
    }
    
    /**
     * 用户基本信息首页
     *
     * @access public
     */
    public function index()
    {
        $user_id = Zero_Perm::getUserId();
        $member = (new Member($user_id))->toArrayAdapter();
        $connectBind = [];
        //邮箱绑定
        $connectEmailBind = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_active'=>1,'bind_type' => 2));
        if($connectEmailBind){
            $connectBind[2] = $connectEmailBind;
            $data[2] = $connectEmailBind['bind_id'];
        }
        //手机绑定
        if($member['user_mobile']){
            $connectPhoneBind = [
                'bind_id' => $member['user_mobile'],
                'bind_type' => 1
            ];
            $connectBind[1] = $connectPhoneBind;
            $data[1] = $member['user_mobile'];
        }

        $data['user_certification'] = $member['user_certification'];
        $data['bind_type_row'] = array_values(array_column_unique($connectBind, 'bind_type'));

        $this->render('user', $data);
    }

    //短信绑定验证
    public function bindMobile()
    {
        $user_id = Zero_Perm::getUserId();
        $phone = s('mobile_bind_id');
        $verifyCode = s('bind_access_token');
        // 完善手机验证的页面
        // 如果输入的是mobile参数
        // 手机端输入过来的,
        // 如果有绑定就更新，如果没有绑定就绑定
        $mobile =  s('mobile'); // 手机号
        $auth_code =  s('auth_code'); // 短信验证码
        if($mobile){
           $phone  = $mobile ;
           $verifyCode = $auth_code ;
        }
        $phoneBind = GeneralFactory::create('PhoneBind');
        $result = $phoneBind->bind($user_id,$phone,$verifyCode);
        if( $result['state'] ){
            $status = 200;
            $msg = __('操作成功');
        }else{
            $status = 250;
            $msg = $result['msg'];
        }
        $data_rs['bind_type'] = User_BindConnectModel::MOBILE;
        $data_rs['bind_id'] = strHandel(User_BindConnectModel::MOBILE, $phone);
        $this->render('user', $data_rs, $msg, $status);
    }

    //绑定手机
    public function unBindMobile(){
        $user_id = Zero_Perm::getUserId();
        $phone = s('mobile');
        $verifyCode = s('code');
        $phoneBind = GeneralFactory::create('PhoneBind');
        $result = $phoneBind->unbind($user_id,$phone,$verifyCode);
        if( $result['state'] ){
            $status = 200;
            $msg = __('操作成功');
        }else{
            $status = 250;
            $msg = $result['msg'];
        }
        $data['bind_id'] = $phone;
        $this->render('user',$data ,$msg, $status);
    }
    
    
    //邮箱绑定验证
    public function checkBindEmail()
    {

        $user_id = Zero_Perm::getUserId();
        if($user_id){

        }else{
            $status = 250;
            $msg = "请先登陆";
            $data = [] ;
            return $this->render('user',$data ,$msg, $status);
        }

        $data = [] ;
        $data['bind_access_token'] = s('bind_access_token');
        $data['bind_id'] = s('email_bind_id');
        $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::EMAIL, $data);

        if($flag){
            $msg = __('操作成功');
            $status = 200;
            $data_rs['bind_type'] = User_BindConnectModel::EMAIL;
            $this->render('user', $data_rs, $msg, $status);
        }else{
            $msg = __('失败');
            $status = 250;
            $data_rs['bind_type'] = User_BindConnectModel::EMAIL;
            $this->render('user', $data_rs, $msg, $status);
        }


    }

    //短信绑定验证
    public function checkBindMobile()
    {

        $user_id = Zero_Perm::getUserId();

        $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);

        $cache = Zero_Cache::create('verify_code');

        if ($cache->get($cache_key))

        {

            $data['bind_access_token'] = s('bind_access_token');

            $data['bind_id'] = s('mobile_bind_id');

            $flag = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data);

            $data_rs['bind_type'] = User_BindConnectModel::MOBILE;

            $data_rs['bind_id'] = strHandel(User_BindConnectModel::MOBILE, $data['bind_id']);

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

        }
        else
        {


            $data = array();

            $user_connect_rows=  User_BindConnectModel::getInstance()->find(array('user_id'=>$user_id, 'bind_active'=>1 , 'bind_type' => array(User_BindConnectModel::EMAIL,User_BindConnectModel::MOBILE)));

            foreach($user_connect_rows as $connect)
            {
                $data[$connect['bind_type']] = $connect['bind_id'];
            }

            if(count($data) >1)
            {
                $data_rs['bind_id'] = $data[User_BindConnectModel::MOBILE];
                $msg = __('checkMobile');
            }
            else
            {
                if(User_BindConnectModel::EMAIL == $connect['bind_type'])
                {
                    $data_rs['bind_id'] = $data[User_BindConnectModel::EMAIL];
                    $msg = __('checkEmail');

                }
                else
                {
                    $data['bind_id'] = $data[User_BindConnectModel::MOBILE];
                    $msg = __('checkMobile');
                }

            }

            $status = 250;
        }

        $this->render('user', $data_rs, $msg, $status);

    }

    //发送短信 通联支付解绑的时候
    public function message()
    {
        $user_id   = Zero_Perm::getUserId();
        $bind_id   = s('bind_id') ; //手机号
        $phoneBind = GeneralFactory::create('PhoneBind');
        $data = $phoneBind->sendVerifCode($user_id,$bind_id);
        if($data['state']){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $msg = $data['msg'];
            $status = 250;
        }

        $data['user_mobile'] = strHandel(User_BindConnectModel::MOBILE, $bind_id);
        $this->render('user', $data, $msg, $status);
    }
    
    /**
     * 检测手机验证码是否正确
     *
     * @access public
     */

    public function checkMobile()
    {
        $code= s('code');
        $codekey=s('codekey');
        $captcha=s('captcha');
        $mobile=s('mobile');

        $user_id = Zero_Perm::getUserId();
        $user_connect_row = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_type'=>User_BindConnectModel::MOBILE, 'bind_active'=>1));

        if(!$user_connect_row){
            $data_bind['bind_id'] = $mobile;
            $data_bind['bind_access_token'] = $code;
            $yanZ = true ;

            $flag1 = User_BindConnectModel::getInstance()->checkAccessToken(User_BindConnectModel::MOBILE, $data_bind, $user_id,$yanZ);

            if(!$flag1){
                $msg = __('手机号绑定失败！');
                $status = 250;
                return $this->render('user', [], $msg, $status);
            }

            $verification_code_flag = true;
        }else{
            $mobile = $user_connect_row['bind_id'];
            $verification_code_flag = VerifyCode::checkCode($mobile, $code);
        }

        $data['verification_code_flag'] = $verification_code_flag;
        $verification_code_flag1 = Zero_VerifyCode::checkCode($codekey, $captcha);
        if ( $verification_code_flag1 !== false )
        {
            if($verification_code_flag !== false)
            {
                $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
                $cache = Zero_Cache::create('verify_code');
                $cache->save(1, $cache_key);
                $cache_type_key = sprintf('%s|security-type|%d', User_BindConnectModel::$prefix, $user_id);
                $bind_type = $cache->get($cache_type_key);

                if($bind_type == 'mobile')
                {
                    $msg = __('manageMobile');
                }
                else if($bind_type == 'email')
                {
                    $msg = __('manageEmail');
                }
                else
                {
                    $msg = __('managePasswd');

                }
                $status = 200;
            }else{
                $msg = __('验证码有误，请重新输入');
                $status = 250;
            }

        }
        else
        {
            $msg = __('验证码有误，请重新输入');
            $status = 250;
        }

        $data['user_mobile'] = strHandel(User_BindConnectModel::MOBILE, $mobile);

        $this->render('user', $data, $msg, $status);
    }

    //发送邮件
    public function email()
    {
        $user_id = Zero_Perm::getUserId();
        $user_connect_row = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_type'=>User_BindConnectModel::EMAIL, 'bind_active'=>1));
        $user_email =  $user_connect_row['bind_id'];
        $verify_code = Zero_VerifyCode::getCode($user_email, null, Zero_VerifyCode::EMAIL);
        if ($verify_code !== false)
        {
            $msg    = 'success';
            $status = 200;
        }
        else
        {
            $msg = '失败';
            $status = 250;
        }

        $data['user_email'] = strHandel(User_BindConnectModel::EMAIL, $user_email);

        $this->render('user', $data, $msg, $status);
    }
    
    /**
     * 检测Email验证码是否正确
     *
     * @access public
     */
    public function checkEmail()
    {
        $code = s('code');

        $user_id = Zero_Perm::getUserId();

        $user_connect_row = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_type'=>User_BindConnectModel::EMAIL, 'bind_active'=>1));

        $email = $user_connect_row['bind_id'];

        $verification_code_flag = Zero_VerifyCode::checkCode($email, $code);

        if ($verification_code_flag !== false)
        {

            $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
            $cache = Zero_Cache::create('verify_code');
            $cache->save(1, $cache_key);

            $cache_type_key = sprintf('%s|security-type|%d', User_BindConnectModel::$prefix, $user_id);

            $bind_type = $cache->get($cache_type_key);
    
            if($bind_type == 'mobile')
            {
                $msg = __('manageMobile');
            }
            else if($bind_type == 'email')
            {
                $msg = __('manageEmail');
            }
            else
            {
                $msg = __('managePasswd');
            }

            $status = 200;
        }
        else
        {
            $msg = __('验证码有误，请重新输入');
            $status = 250;
        }

        $data['user_email'] = strHandel(User_BindConnectModel::MOBILE, $email);

        $this->render('user', $data, $msg, $status);
    }
    
    
    /**
     * 绑定手机操作UI窗口
     *
     * 1、安全判断，检测是否可以直接绑定，如果有权限这直接进入绑定UI界面
     * 2、没有权限，则检测是否有email、mobile绑定，有绑定，则先需要验证，如果没有绑定，这直接去进行绑定操作。
     *
     * @access public
     */
    public function manageMobile()
    {
        $user_id = Zero_Perm::getUserId();
        $member = (new Member($user_id))->toArrayAdapter();
        $user_connect = [];
        if(!$member['user_mobile']){
            $this->setMet('manageMobile');
        }else{
            //邮箱绑定
            $connectEmailBind = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_active'=>1,'bind_type' => 2));
            if($connectEmailBind){
                $user_connect[2] = $connectEmailBind['bind_id'];
            }
            //手机绑定
            if($member['user_mobile']){
                $user_connect[1] = $member['user_mobile'];
            }
            $this->setMet('verifyMobile');
        }


        $this->render('user', $user_connect);
    }


    /**
     * 绑定邮件操作UI窗口
     *
     * 1、安全判断，检测是否可以直接绑定，如果有权限这直接进入绑定UI界面
     * 2、没有权限，则检测是否有email、mobile绑定，有绑定，则先需要验证，如果没有绑定，这直接去进行绑定操作。
     *
     * @access public
     */
    public function manageEmail()
    {
        $user_connect = array();
        $user_id = Zero_Perm::getUserId();

        $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
        $cache = Zero_Cache::create('verify_code');



        if ($cache->get($cache_key))
        {
            $this->setMet('manageEmail');
        }
        else
        {

            $cache_type_key = sprintf('%s|security-type|%d', User_BindConnectModel::$prefix, $user_id);

            $cache->save('email', $cache_type_key);

            $user_connect_rows=  User_BindConnectModel::getInstance()->find(array('user_id'=>$user_id, 'bind_active'=>1 , 'bind_type' => array(User_BindConnectModel::EMAIL,User_BindConnectModel::MOBILE)));

            foreach($user_connect_rows as $connect)
            {
                $user_connect[$connect['bind_type']] = $connect['bind_id'];
            }

            if(count($user_connect) > 1)
            {
                $this->setMet('verifyMobile');
            }
            elseif (count($user_connect) == 1)
            {
                if(User_BindConnectModel::EMAIL == $connect['bind_type'])
                {
                    $this->setMet('verifyEmail');
        
                }
                else
                {
                    $this->setMet('verifyMobile');
                }
            }
            else
            {
                //目前无任何绑定操作，可以直接去绑定。
                //设置权限。
                $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
                $cache = Zero_Cache::create('verify_code');
                $cache->save(1, $cache_key);
        
                $this->setMet('manageEmail');
            }

        }


        $this->render('user', $user_connect);

    }
    
    /**
     * 修改密码入口。
     *
     * 1、安全判断，检测是否可以直接修改
     * 2、没有权限，则检测是否有email、mobile绑定，有绑定，则先需要验证，如果没有绑定，这直接去进行修改密码
     *
     * @access public
     */
    public function checkSecurityChange()
    {
        $user_connect = array();
        $user_id = Zero_Perm::getUserId();
    
        $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
        $cache = Zero_Cache::create('verify_code');
    
    
        if ($cache->get($cache_key))
        {
            $this->setMet('managePassword');
            
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            //当前修改密码

            //判断是否需要验证。
            $cache_type_key = sprintf('%s|security-type|%d', User_BindConnectModel::$prefix, $user_id);
            $cache->save('passwd', $cache_type_key);
    
            //读取当前绑定的类型，可以选权限验证方式
            $user_connect_rows=  User_BindConnectModel::getInstance()->find(array('user_id'=>$user_id, 'bind_active'=>1 , 'bind_type' => array(User_BindConnectModel::EMAIL,User_BindConnectModel::MOBILE)));
    
            foreach($user_connect_rows as $connect)
            {
                $user_connect[$connect['bind_type']] = $connect['bind_id'];
            }
    
            //如果有两个，则必然有mobile
            if(count($user_connect) > 1)
            {
                $this->setMet('verifyMobile');
            }
            elseif (count($user_connect) == 1)
            {
                if(User_BindConnectModel::EMAIL == $connect['bind_type'])
                {
                    $this->setMet('verifyEmail');
            
                }
                else
                {
                    $this->setMet('verifyMobile');
                }
            }
            else
            {
                //目前无任何绑定操作，可以直接去绑定。
                //设置权限。
                $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
                $cache = Zero_Cache::create('verify_code');
                $cache->save(1, $cache_key);
        
                $this->setMet('managePassword');
            }
            
            
            //$this->setMet('managePassword');
            $msg = __('权限不足或操作超时');
            $status = 250;
        }

    
        $this->render('user', $user_connect, $msg, $status);
        
    }

    /**
     *
     *
     * @access public
     */
    public function verifyMobile()
    {
        $user_id = Zero_Perm::getUserId();
        $member = (new Member($user_id))->toArrayAdapter();
        $connectBind = [];
        //邮箱绑定
        $connectEmailBind = User_BindConnectModel::getInstance()->findOne(array('user_id'=>$user_id, 'bind_active'=>1,'bind_type' => 2));
        if($connectEmailBind){
            $connectBind[2] = $connectEmailBind;
        }
        //手机绑定
        if($member['user_mobile']){
            $connectPhoneBind = [
                'bind_id' => $member['user_mobile'],
                'bind_type' => 1
            ];
            $connectBind[1] = $connectPhoneBind;
        }

        $this->render('user', $connectBind);
    }


    public function verifyEmail()
    {
        $user_connect = array();

        $user_id = Zero_Perm::getUserId();

        $user_connect_rows=  User_BindConnectModel::getInstance()->find(array('user_id'=>$user_id, 'bind_active'=>1 , 'bind_type' => array(User_BindConnectModel::EMAIL,User_BindConnectModel::MOBILE)));

        foreach($user_connect_rows as $connect)
        {
            $user_connect[$connect['bind_type']] = $connect['bind_id'];
        }


        $this->render('user', $user_connect);
    }
    
    /**
     * 绑定第一步，输入手机/邮件及图形验证码操作, 判断下一步操作是否合法 -  当前$bind_id是否已经绑定。
     *
     *
     * @access public
     */
    public function checkVerify()
    {
        $user_id = Zero_Perm::getUserId();
        $bind_id = s('bind_id'); //手机号
        $verify_str  = s('verify_code');
        $rand_key = s('rand_key');
        $data['bind_type'] = i('bind_type');

        //判断是否可以绑定。
        $flag = User_BindConnectModel::getInstance()->checkVerify($bind_id, $data, $verify_str, $rand_key);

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

        $data_rs = $data;
        $data_rs['bind_id'] = $bind_id;
        $data_rs['user_id'] = $user_id;

        $this->render('user', $data_rs, $msg, $status);

    }

    //手机发送验证码
    public function sendVerifyCode(){
        $user_id   = Zero_Perm::getUserId();
        $bind_id   = s('bind_id') ; //手机号
        $codeType  = i('codeType',9);
        $phoneBind = GeneralFactory::create('PhoneBind');
        $data = $phoneBind->sendVerifCode($user_id,$bind_id,$codeType);
        if($data['state']){
            $msg = __('操作成功');
            $status = 200;
        }else{
            $msg = $data['msg'];
            $status = 250;
        }
        $this->render('user', $data, $msg, $status);
    }




    //重新发送短信/邮件
    public function resend()
    {
        $bind_id   = s('bind_id')                    ; // 用户ID
        $bind_type = i('bind_type');

        if($bind_type == User_BindConnectModel::MOBILE)
        {

            $verify_code = VerifyCode::getVerifyCode($bind_id, null, Zero_VerifyCode::MOBILE);
        }
        else
        {

            $verify_code = Zero_VerifyCode::getCode($bind_id, null, Zero_VerifyCode::EMAIL);
        }

        if($verify_code !== false)
        {

            $msg = __('操作成功');
            $status = 200;

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

        }

        $data_rs['bind_id'] = $bind_id;

        $this->render('user', $data_rs, $msg, $status);

    }
    
    
    //充值密码
    public function resetPassword()
    {
        $new_password = s('password');

        $user_id = Zero_Perm::getUserId();
        $user_connect = array();
        $user_id = Zero_Perm::getUserId();
    
        $cache_key = sprintf('%s|security-change|%d', User_BindConnectModel::$prefix, $user_id);
        $cache = Zero_Cache::create('verify_code');
    
         $data = array();
        if ($cache->get($cache_key))
        {
            $user_account_row = User_BaseModel::getInstance()->getOne($user_id);
            $user_account = $user_account_row['user_account'];
    
            $LoginMode = new LoginModel();
            $flag = $LoginMode->doResetPasswd($user_account, $new_password);
    
            if($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
                $data["key"] =  $flag["key"] ;
            }
            else
            {
                $msg = $LoginMode->msg->getMsg();
                $status = 250;
            }
        }
        else
        {
            $msg = __('权限不足或操作超时');
            $status = 250;
        }
        
        $this->render('user', $data, $msg, $status);
    }
    
    
    //修改密码
    public function changePassword()
    {
        $old_password = s('old_password');
        $new_password = s('new_password');
        
        $verify_code = s('verify_code');
        $rand_key = s('rand_key');
        $user_id = Zero_Perm::getUserId();
        
        $verification_code_flag = Zero_VerifyCode::checkCode($rand_key, $verify_code);
        //$verification_code_flag = 1;
        
        $data = array();

        if ($verification_code_flag)
        {
            $user_account_row = User_BaseModel::getInstance()->getOne($user_id);
            $user_account = $user_account_row['user_account'];

            $LoginMode = new LoginModel();
            $flag = $LoginMode->doResetPasswd($user_account, $new_password, $old_password);

            if($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
                $data["key"] =  $flag["key"] ;
            }
            else
            {
                $msg = $LoginMode->msg->getMsg();
                $status = 250;
            }
        }
        else
        {
            $msg = __('验证码错误');
            $status = 250;

        }


        $this->render('user', $data, $msg, $status);
    }


    /**
     * 实名认证页面
     */
    public function certification()
    {
        $data = array();
        $user_id = Zero_Perm::getUserId();
        $data = (new Member($user_id))->toArrayAdapter();
        if(!isset($data['user_idcard_images'][0])){
            $data['user_idcard_images'][0] = "";
        }
        if(!isset($data['user_idcard_images'][1])){
            $data['user_idcard_images'][1] = "";
        }

        if($data['user_idcard_images']&&isset($data['user_idcard_images'][0])){
            $data['useridcardimages'] = $data['user_idcard_images'][0] ;
        }else{
            $data['useridcardimages'] = "" ;
        }
        if($data['user_idcard_images']&&isset($data['user_idcard_images'][1])){
            $data['user_idcard_images_back'] = $data['user_idcard_images'][1] ;
        }else{
            $data['user_idcard_images_back'] = "" ;
        }


        $this->render('user', $data);
    }

    /**
     * 实名认证保存接口
     */
    public function saveCertificate()
    {
         $user_id = Zero_Perm::getUserId();
         $user_realname = s('user_realname');
         $user_idcard = s('user_idcard');
         $user_idcard_images = s('user_idcard_images');
         $user_idcard_images_back = s('user_idcard_images_back');

        $listidcard = [] ;
        if($user_idcard_images){
            $listidcard[0] = $user_idcard_images;
        }else{
            $listidcard[0] = "";
        }
        if($user_idcard_images_back){
            $listidcard[1] = $user_idcard_images_back;
        }
        $listidcard = implode(",",$listidcard);

        if($user_realname) {
        }else{
            throw  new Zero_Exception_Protocol('请输入姓名');
        }
        if($user_idcard) {
        }else{
            throw  new Zero_Exception_Protocol('请输入身份账号');
        }


         $cert = GeneralFactory::create('Cert');
         $user_info= User_InfoModel::getInstance()->findOne(['user_idcard'=>$user_idcard]);
         if($user_info && $user_info['user_id']!=$user_id )
         {
            throw  new Zero_Exception_Protocol('身份证号只能绑定一个账号');
         }else{
          $result = $cert->saveCert($user_id,$user_realname,$user_idcard,$listidcard);
         }

         if( $result['state'] ){
             $status = 200;
             $msg = __('操作成功');
         }else{
             $status = 250;
             $msg = $result['msg'];
         }
         $data = $result['data'];
         $this->render('user', $data, $msg, $status);

    }
	/**
	 * 实名认证保存接口
	 */
	public function saveAli()
	{
	    $user_cardnum = i('user_idcard');
	    $user_cardnum_images = s('user_idcard_images_0');
		if(empty($user_cardnum))
		{
			throw  new Zero_Exception_Protocol('身份证号码不正确');
		}

		
		if(empty($user_cardnum_images))
		{
			throw  new Zero_Exception_Protocol('身份证照片有误');
		}
		$imgdata = explode('image.php',$user_cardnum_images);
		$filesize = filesize(ROOT_PATH .$imgdata[1])/1024; //kb
		if($filesize > 2048)
		{
			$user_cardnum_images = $user_cardnum_images.'!600x600.png';
		}
		
		$Aliface_Alicommon = new Aliface_Alicommon();
		$data = $Aliface_Alicommon->DescribeVerifyToken($user_cardnum,$user_cardnum_images);
		if($data && $data['VerifyToken'])
		{
		    $msg = __('操作成功');
		    $status = 200;
		} else {
		    $msg = __('操作失败');
		    $status = 250;
			$data = [];
		}
		$data['filesize'] = $filesize;
		$data['user_cardnum_images'] = $user_cardnum_images;
	    $this->render('user', $data, $msg, $status);
	
	}
	
	public function DescribeVerifyResult()
	{
		$user_idcard = s('user_idcard');
		$Aliface_Alicommon = new Aliface_Alicommon();
		$data = $Aliface_Alicommon->DescribeVerifyResult($user_idcard);
		if($data && $data['VerifyStatus']==1)
		{
			$user_info_rows = User_InfoModel::getInstance()->find(['user_idcard'=>$user_idcard]);
			foreach($user_info_rows as $v)
			{
				User_InfoModel::getInstance()->edit($v['user_id'], ['user_certification'=>1]);
			}
			$result['VerifyStatus'] = 1;
			$result['url'] = 'wap/tmpl/member/member_account.html';
		    $msg = __('操作成功');
		    $status = 200;
			
		} else {
		    $msg = __('操作失败');
		    $status = 250;
			$result['VerifyStatus'] = 2;
			$result['url'] = '';
		}
	    $this->render('user', $result, $msg, $status);
	}

    /**
     * 电子签约
     */
    public function sign(){
        $user_id = Zero_Perm::getUserId();
        $member = (new Member($user_id));
        if( $member->isSignContract ){
            $this->signQuery();
        } else {
            $MemberService = new Allinpay_MemberService();
            $MemberService->signContract( $user_id );
        }
    }

    /**
     * 电子签约查询
     */
    public function signQuery(){
        $user_id = Zero_Perm::getUserId();
        $MemberService = new Allinpay_MemberService();
        $MemberService->signContractQuery( $user_id );
    }

    /**
     * 电子签约通知
     */
    public function signNoify(){
        $response = $_REQUEST;
        $bizContent = json_decode($response['bizContent'],true);
        if( $bizContent['signedValue'] ){
            $bizContent = json_decode($bizContent['signedValue'],true);
        }
        $bizUserId = $bizContent['bizUserId'];
        $ContractNo = $bizContent['ContractNo'];
        $user = User_InfoModel::getInstance()->findOne(['user_allinpay_id' => $bizUserId]);
        if( $user && $ContractNo && !$user['user_contract_no']){
            $flag = User_InfoModel::getInstance()->edit($user['user_id'],['user_contract_no' => $ContractNo]);
        }
        $url = url('User_Security', 'index', '', '', array(), 'default', 'e',  Zero_Registry::get('base_url') . '/account.php', true);
        header("Location:$url");
    }

    // 商城验证手机号是否正确接口
    // 通过 手机号 + 短信密码 方式
    public function verifyTelByCode(){


        $user_id = Zero_Perm::getUserId();
        $mobile =  s('mobile'); // 手机号
        $auth_code =  s('auth_code'); // 短信验证码
        if($mobile){

        }else{
            throw new Zero_Exception_Db(__('请输入绑定的手机号!'));
            return true ;
        }

        if(Zero_Utils_String::isMobile($mobile)){
        }else{
            throw new Zero_Exception_Db(__('手机号格式错误!'));
            return true ;
        }

        if($auth_code){

        }else{
            throw new Zero_Exception_Db(__('请输入短信验证码!'));
            return true ;
        }


        $bind_id = $mobile ;
        $verification_code_flag = VerifyCode::checkCode($bind_id,$auth_code);
        if($verification_code_flag){

        }else{
            throw new Zero_Exception_Db(__('验证码错误或已过期!'));
            return true ;
        }

        $where = array();
        $where["bind_type"] = User_BindConnectModel::MOBILE ;
        $where['user_id'] = $user_id;
        $where['bind_id'] = $bind_id;
        $bind_row = User_BindConnectModel::getInstance()->find($where);
        if($bind_row){

        }else{
            throw new Zero_Exception_Db(__('请输入绑定的手机号!'));
            return true ;
        }

        $data = array();
        $msg = "验证通过";
        $status = 200;
        $this->render('user', $data, $msg, $status);

    }

}
?>