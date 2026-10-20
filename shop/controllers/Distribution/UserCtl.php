<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基础信息-用户来源关系记录，此记录不可以改变。控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-03, Javi
 * @request int $user_id 用户id
 * @request int $user_parent_id 上级用户id - 注册决定，不可更改，推广公平性考虑
 */
class Distribution_UserCtl extends UserCenterController
{
    /* @var $distributionPlantformUserBaseModel Distribution_PlantformUserModel */
    public $distributionPlantformUserBaseModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @throws Exception
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->distributionPlantformUserBaseModel = new Distribution_PlantformUserModel();
        $this->distributionPlantformUserBaseModel = Distribution_PlantformUserModel::getInstance();
        
        $this->model = $this->distributionPlantformUserBaseModel;
    }

    /**
     * 用户基础信息-用户来源关系记录，此记录不可以改变。首页
     *
     * @access public
     */
    public function index()
    {
        $data = array('member_info'=>array());
    
        $user_id = Zero_Perm::getUserId();
        $data['base'] = Zero_Perm::getUserRow();
    
        //用户信息
        $User_InfoModel = User_InfoModel::getInstance();
        $user_info_row = $User_InfoModel->getOne(Zero_Perm::getUserId());
    
    
        //用户等级
        $Base_UserLevelModel = Base_UserLevelModel::getInstance();
    
        if ($user_info_row['user_level_id'])
        {
            $user_level_row = $Base_UserLevelModel->getOne($user_info_row['user_level_id']);
        }
    
        $data['member_info']['user_avatar'] = $user_info_row['user_avatar'];
        $data['member_info']['user_nickname'] = $data['base']['user_nickname'];
        $data['member_info']['user_level_name'] = isset($user_level_row['user_level_name']) ? $user_level_row['user_level_name'] : __('V1');
    
        //读取用户身份
        //
        $user_role_row = Distribution_UserModel::getInstance()->getOne($user_id);
        $user_role_row['user_role_name'] = ($user_role_row['user_is_sp'] ? '服务商' : '') . ($user_role_row['user_is_da'] ? '区代理' : '') . ($user_role_row['user_is_ca'] ? '市代理' : '') ;
    
        $data['user_role'] = $user_role_row;
        
        //累计用户
        $all_num = Distribution_PlantformUserModel::getInstance()->getChildNum($user_id);
        $data['all_num'] = $all_num;
        
        
        //当月用户
        $month_num = Distribution_PlantformUserModel::getInstance()->getChildNum($user_id, true);
        $data['month_num'] = $month_num;
        
        //推广员历史总佣金
        $user_commission_row = Distribution_UserCommissionModel::getInstance()->getOne($user_id);
        $data['commission_buy_amount'] = floatval(@$user_commission_row['commission_buy_amount_0'] + @$user_commission_row['commission_buy_amount_1'] + @$user_commission_row['commission_buy_amount_2']);
    
    
        //当前可用余额
        $data['user_commission_buy'] =  $data['commission_buy_amount'] - @$user_commission_row['commission_buy_settled'];
        $data['user_commission_now'] =  $user_commission_row['commission_amount'] - @$user_commission_row['commission_settled'];
        
        //本月预计佣金
        //sql 统计
        $data['month_commission_buy'] = Distribution_UserCommissionModel::calCommissionTotal($user_id, true);


        //计算总预计佣金
        $buy_commission_row = Distribution_UserOrderModel::getInstance()->calCommissionByTime($user_id, 1, null,true);
        $data['buy_commission_total'] = $buy_commission_row['uo_buy_commission'];
        
        //总订单
        $order_num = Distribution_UserOrderModel::getInstance()->getNum(array('user_id'=>$user_id)); //, 'uo_level'=>1
        $data['order_num'] = $order_num;
    
        //当月订单数
        $order_num = Distribution_UserOrderModel::getInstance()->getOrderNum($user_id, true);
        $data['order_month_num'] = $order_num;
        
        $user_info = User_InfoModel::getInstance()->getOne($user_id);
        $data['user_info'] = $user_info; 
        $order_finished_row = Order_BaseModel::getInstance()->find(array('order_state_id'=>StateCode::ORDER_STATE_FINISH,'buyer_user_id'=>$user_id,'order_time:>='=>'2021-06-08 00:00:00'));
        $order_payment_amount_sum = 0;
        foreach ($order_finished_row as $key => $value) {
            $order_payment_amount_sum += $value['order_payment_amount'];
        }
        if($user_info['user_distribution_level']==0){
            $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
            $consumption_one = $Distribution_ThresholdConfigModel->getOne('consumption_one');
            $data['user_info']['differ_amount'] = $consumption_one['config_value']-$order_payment_amount_sum;
        }

        // 查看是否开启银联分账信息
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        // 默认没有开启分账信息
        $unipay_status = 0 ;
        //获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
            $unipay_status =  $plamptAccount["accounttype"] ;
        }
        // 提示菜单
        $btntitle = "提现到余额";
        $separatestatus = 0 ;
        if($unipay_status){
            $btntitle = "提现到银行卡";
            $separatestatus = 1 ;
        }
        $data["btntitle"] = $btntitle  ;
        $data["separatestatus"] = $separatestatus  ;
        
        $this->render('default', $data);
    }

    public function withdraw()
    {
        $user_id = Zero_Perm::getUserId();

        //推广员历史总佣金
        $user_commission_row = Distribution_UserCommissionModel::getInstance()->getOne($user_id);
        $data['commission_buy_amount'] = floatval(@$user_commission_row['commission_buy_amount_0'] + @$user_commission_row['commission_buy_amount_1'] + @$user_commission_row['commission_buy_amount_2']);


        //当前可用余额
        $data['user_commission_buy'] =  $data['commission_buy_amount'] - @$user_commission_row['commission_buy_settled'];
        $data['user_commission_now'] =  $user_commission_row['commission_amount'] - @$user_commission_row['commission_settled'];

        $data['min_withdraw'] = Base_ConfigModel::getConfig('plantform_fx_withdraw_min_amount', 0);

        $data['title'] = "提现到余额";
        $data['isopen'] = 1 ; // 是否可以提现 1 可以 2 禁止

        // 开启银联商务的分账功能
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        $accounttype  = 0 ;
        $fenxiaotype = 0 ;
        $setminprice = 0 ; // 分销提现最低金额
        $fenxiaosettle = 1 ; // 到余额
        if($plamptAccount["accounttype"] == "2"){
            // 开启银商资管分账
            $accounttype  = $plamptAccount["accounttype"] ;
            // '分销结算方式 1 提现 2 自动',
            $fenxiaotype = $plamptAccount["fenxiaotype"] ;
            $setminprice = $plamptAccount["setminprice"] ;
            $fenxiaosettle = $plamptAccount["fenxiaosettle"] ;
            if($fenxiaotype == 2){
                // 如果是自动分账到银联就不能提现操作
                $data['isopen'] = 2 ;
            }
            if($fenxiaosettle == 2){
                $data['title'] = "提现到银商账户";
            }
            if($setminprice >0){
                $data['min_withdraw'] = $setminprice ;
            }
        }




        $this->render('default', $data);
    }

    public function doWithdraw()
    {

        
        $user_id = Zero_Perm::getUserId();
        $money =f("money");
        if($user_id >0){

        }else{
            $msg    = __('请先登录');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }
        if($money>0){

        }else{
            $msg    = __('提现金额错误1');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }



        $Distribution_UserCommissionModel = Distribution_UserCommissionModel::getInstance();
        //推广员历史总佣金
        $user_commission_row           = $Distribution_UserCommissionModel->getOne($user_id);
        $data['commission_buy_amount'] = floatval(@$user_commission_row['commission_buy_amount_0'] + @$user_commission_row['commission_buy_amount_1'] + @$user_commission_row['commission_buy_amount_2']);


        // 当前可用余额
        $data['user_commission_buy'] = $data['commission_buy_amount'] - @$user_commission_row['commission_buy_settled'];
        $data['user_commission_now'] =  $user_commission_row['commission_amount'] - @$user_commission_row['commission_settled'];
        $data['min_withdraw'] = Base_ConfigModel::getConfig('plantform_fx_withdraw_min_amount', 0);


        // 开启银联商务的分账功能
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        $accounttype  = 0 ;
        $fenxiaotype = 0 ;
        $setminprice = 0 ; // 分销提现最低金额
        $fenxiaosettle = 1 ; // 到余额
        if($plamptAccount["accounttype"] == "2"){
            // 开启银商资管分账
            $accounttype  = $plamptAccount["accounttype"] ;
            // '分销结算方式 1 提现 2 自动',
            $fenxiaotype = $plamptAccount["fenxiaotype"] ;
            $setminprice = $plamptAccount["setminprice"] ;
            $fenxiaosettle = $plamptAccount["fenxiaosettle"] ;
            if($fenxiaotype == 2){
                // 如果是自动分账到银联就不能提现操作
                $data['isopen'] = 2 ;
            }
            if($fenxiaosettle == 2){
                $data['title'] = "提现到银商账户";
            }
            if($setminprice >0){
                $data['min_withdraw'] = $setminprice ;
            }



            // 验证一下这个人是否申请开通账户了

            $Separate_AccountModel = new Separate_AccountModel();
            $where = array();
            $where["user_id"] =  $user_id ;
            $curInfo = $Separate_AccountModel-> findOne($where);
            if($curInfo){

            }else{
                $msg    = __('请先开通分账设置信息');
                $status = 250;
                $data = [] ;
                $this->render('default', $data, $msg, $status);
                return  false ;
            }
            if($curInfo["status"] == 1){

            }else{
                $msg    = __('账号未开启');
                $status = 250;
                $data = [] ;
                $this->render('default', $data, $msg, $status);
                return  false ;
            }


        }

        if($fenxiaotype == 2){
            $msg    = __('提现关闭，原因：等待系统结算佣金到银商账户');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }


        if($money >=$data['min_withdraw']){

        }else{
            $msg    = __('佣金余额小于最小提现金额');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }
        if ($data['min_withdraw'] <= $data['user_commission_now'] && $data['user_commission_now'] > 0) {

        }else{
            $msg    = __('佣金余额小于最小提现金额');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }
        if($money<=$data['user_commission_now']){

        }else{
            $msg    = __('提现金额错误2');
            $status = 250;
            $data = [] ;
            $this->render('default', $data, $msg, $status);
            return  false ;
        }


        $user_commission_now = $money ;


            $Distribution_UserCommissionModel->sql->startTransactionDb();

            //$flag = $Distribution_UserCommissionModel->doWithdraw($user_id, $data['commission_buy_amount']);
            $flag = $Distribution_UserCommissionModel->doWithdraw($user_id, $user_commission_now);

            if ($flag && $Distribution_UserCommissionModel->sql->commitDb()) {

                $msg    = __('操作成功');
                $status = 200;
            } else {
                $Distribution_UserCommissionModel->sql->rollBackDb();
                $msg    = __('操作失败');
                $status = 250;
            }



        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 用户基础信息-用户来源关系记录，此记录不可以改变。首页
     * 
     * @access public
     */
    public function invite()
    {
        $data = array();
    
        $user_id = Zero_Perm::getUserId();

        $wap_url = Zero_Registry::get('wap_url') . '/#/pages/index/index?invite=' . $user_id;
        $pc_url = Zero_Registry::get('url') . '#FX' . $user_id;
        // print_r($wap_url);die;
        // https://www.xunyoutest.com/wap/#/pages/index/index?invite=12594
        $invite_info['invite_url'] = $pc_url;
        $invite_info['qrcode'] = Base_ConfigModel::qrcodeUrl($wap_url);
        $invite_info['download_url'] = $invite_info['qrcode'] . '&d=1';
        $data['invite_info'] = $invite_info;
        
        $this->render('default', $data);
    }
	
    public function invite_s()
    {
        $data = array();
        $wap_url = s("url");
        $invite_info['qrcode'] = Base_ConfigModel::qrcodeUrls($wap_url);
        $invite_info['download_url'] = $invite_info['qrcode'] . '&d=1';
        $data['invite_info'] = $invite_info;
        $this->render('default', $data);
    }

    /**
     * @throws Exception
     * 小程序的二维码推广连接信息
     */
    public function invite_wap()
    {
        $invite=s("invite");
        if( $invite){
        }else{
            $data = [] ;
            $msg = "参数invite不能为空";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }

        $where = [] ;
        $where["user_id"] = $invite;
        $userbase = User_BaseModel::getInstance() ;
        $userinfo = $userbase -> findOne($where);
        if($userinfo){

        }else{
            $data = [] ;
            $msg = "用户不存在";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }


        $type = "wechat";
        $configModel = new Base_ConfigModel();
        $configinfo = $configModel->getConfigFormatByType($type);
        // 小程序的
        $APPID = $configinfo['wechat_xcx_app_id']['config_value'] ;
        $APPSECRET = $configinfo['wechat_xcx_app_secret']['config_value'];
        if($APPID && $APPSECRET){
        }else{
            $data = [] ;
            $msg = "小程序的配置信息不存在";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        $access_token = "https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=$APPID&secret=$APPSECRET";
        $json = $this->httpRequest($access_token);
        $json = json_decode($json, true);

        $ACCESS_TOKEN = $json['access_token'];

        $qcode ="https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=$ACCESS_TOKEN";
        $scene="&invite=$invite";
        $param = json_encode(array("scene"=>$scene));
        $result = $this->httpRequest($qcode, $param, "POST");


        $dirPath = ROOT_PATH . '/shop/data/';

        !is_dir($dirPath) && mkdir($dirPath, 0755, true);
        // 文件名称
        $fileName = 'qrcode_' . md5($invite) . '.png';
        // 文件路径
        $savePath = "{$dirPath}/{$fileName}";
        if(file_exists($savePath)){
            unlink($savePath);
        }
        file_put_contents($savePath, $result);
        if(!file_exists($savePath)){
            $data = [] ;
            $msg = "生成二维码失败";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }
        $invite_info['qrcode']= Zero_Registry::get('base_url') ."/shop/data/$fileName";
        $data['invite_info'] = $invite_info;
        $this->render('default', $data);


    }
    public function httpRequest($url, $data='', $method='GET')
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_AUTOREFERER, 1);
        if ($method=='POST') {
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data != '') {
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            }
        }
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        curl_close($curl);
        return $result;
    }




    /**
     * 用户基础信息-用户来源关系记录，此记录不可以改变。列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        //权限判断
    
        $column_row['user_parent_id'] = $user_id;
        //$column_row['user_id'] = s('user_nickname');

        $data = $this->distributionPlantformUserBaseModel->getLists($column_row, $sort, $page, $rows);

        foreach ($data['items'] as $key => $row ) {
            $data['items'][$key]['user_time'] = date('Y-m-d H:i:s',$row['user_time']);
        }

        $this->render('default', $data);
    }


    /**
     * 佣金划转到余额申请列表数据
     *
     * @access public
     */
    public function lists2()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;


        $data = Distribution_UserWithdrawModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        $this->render('default', $data);
    }
    
    /**
     * 用户基础信息-用户来源关系记录，此记录不可以改变。列表数据
     *
     * @access public
     */
    public function listsCommission()
    {
        $user_id = Zero_Perm::getUserId();
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        $Distribution_PlantformUserGeneratedCommissionModel = Distribution_PlantformUserGeneratedCommissionModel::getInstance();
    
        $column_row['user_parent_id'] = $user_id;
        $column_row['ugc_level'] = i('ugc_level', 1);
    
        $data = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->getLists($column_row, $sort, $page, $rows);


        $data['user_fans']['level_1'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 1));
        $data['user_fans']['level_2'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 2));
        $data['user_fans']['level_3'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 3));


        $this->render('default', $data);
    }

    public function listsCommission2()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $column_row = array();
        $Distribution_PlantformUserGeneratedCommissionModel = Distribution_PlantformUserGeneratedCommissionModel::getInstance();

        $column_row['user_parent_id'] = $user_id;
        $column_row['ugc_level'] = i('ugc_level', 1);
        $column_row['ugc_num_wait:>'] = 0;

        $data = Distribution_PlantformUserGeneratedCommissionModel::getInstance()->getLists($column_row, $sort, $page, $rows);


        $data['user_fans']['level_1'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 1));
        $data['user_fans']['level_2'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 2));
        $data['user_fans']['level_3'] = $Distribution_PlantformUserGeneratedCommissionModel->getNum(array('user_parent_id' => $user_id, 'ugc_level' => 3));


        $this->render('default', $data);
    }
    
    /**
     * 用户基础信息-用户来源关系记录，此记录不可以改变。列表数据
     *
     * @access public
     */
    public function listsOrder()
    {
        $user_id = Zero_Perm::getUserId();
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        $time_flag = i('time_flag');
        
        if (1 == $time_flag)
        {
            $time = strtotime(date('Y-m-d'));
            $column_row['uo_time:>='] = $time;
        }
        elseif (2 == $time_flag)
        {
            $time = strtotime('-1 month');
            $column_row['uo_time:>='] = $time;
        }
        elseif (3 == $time_flag)
        {
            $time = strtotime('-3 months');
            $column_row['uo_time:>='] = $time;
        }
        elseif (4 == $time_flag)
        {
            $time = null;
        }
        
        $column_row['user_id'] = $user_id;
        $data = Distribution_UserOrderModel::getInstance()->getLists($column_row, $sort, $page, $rows);
    
    
    
        if ($data['items'])
        {
            $uo_buy_commission_row = Distribution_UserOrderModel::getInstance()->calCommissionByTime($user_id, 0, $time);

            //计算总金额
            $data['items'][0]['uo_buy_commission_total'] = $uo_buy_commission_row['uo_buy_commission'];
        }

        $this->render('default', $data);
    }

    public function getDistributionUserLevel(){
        $user_id = Zero_Perm::getUserId();
        $User_InfoModel = new User_InfoModel();
        $user_info = $User_InfoModel->getOne($user_id);
        //v1升级
        $Distribution_ThresholdConfigModel = new Distribution_ThresholdConfigModel();
        $invitation_one = $Distribution_ThresholdConfigModel->getOne('invitation_one');
        $invitation_two = $Distribution_ThresholdConfigModel->getOne('invitation_two');
        $invitation_three = $Distribution_ThresholdConfigModel->getOne('invitation_three');
        $consumption_one = $Distribution_ThresholdConfigModel->getOne('consumption_one');
        $consumption_two = $Distribution_ThresholdConfigModel->getOne('consumption_two');
        $consumption_three = $Distribution_ThresholdConfigModel->getOne('consumption_three');
        //查询已邀请和已消费
        $child_num = Distribution_PlantformUserModel::getInstance()->getChildNum($user_id);
        $order_finished_row = Order_BaseModel::getInstance()->find(array('order_state_id'=>StateCode::ORDER_STATE_FINISH,'buyer_user_id'=>$user_id,'order_time:>='=>'2021-06-08 00:00:00'));
        $order_payment_amount_sum = 0;
        foreach ($order_finished_row as $key => $value) {
            $order_payment_amount_sum += $value['order_payment_amount'];
        }
        $data = $user_info;
        $data['already_invitation'] = $child_num;
        $data['already_consumption'] = $order_payment_amount_sum;
        if($user_info['user_distribution_level']==0){
            $data['invitation'] = $invitation_one['config_value'];
            $data['consumption'] = $consumption_one['config_value'];
            $data['level'] = '普通';
        }
        if($user_info['user_distribution_level']==1){
            $data['invitation'] = $invitation_two['config_value'];
            $data['consumption'] = $consumption_two['config_value'];
            $data['level'] = '初级会员';
        }
        if($user_info['user_distribution_level']==2){
            $data['invitation'] = $invitation_three['config_value'];
            $data['consumption'] = $consumption_three['config_value'];
            $data['level'] = '中级会员';
        }
        if($user_info['user_distribution_level']==3){
            $data['level'] = '高级会员';
        }
        $this->render('default', $data);
    }

    /**
     * 获取分销的海报
     */
    public function  shareinfo(){
         $style = s("style") ;
         if($style){
         }else{
             $style = 1 ;
         }
        $user_id = Zero_Perm::getUserId();
        $User_InfoModel = new User_InfoModel();
        $user_info = $User_InfoModel->getOne($user_id);
        $bagimage = "";
        if($style == 1){
            $bagimage = ROOT_PATH."/shop/static/src/default/images/code_bg1.png";
        }
        if($style == 2){
            $bagimage = ROOT_PATH."/shop/static/src/default/images/code_bg2.png";
        }
        if($style == 3){
            $bagimage = ROOT_PATH."/shop/static/src/default/images/code_bg3.png";
        }
        if($bagimage == ""){
            $data = [] ;
            $msg = "style参数错误";
            $status = 250 ;
            return $this->render('default', $data, $msg, $status);
        }

        // 头像图片
        $user_avatar = $user_info["user_avatar"] ;
        $user_name = $user_info["user_id"] ;
        $letter1 = "分享二维码";
        $letter2 = "成功要求粉丝注册商城";
        $letter3 = "长按图片保存到手机";
        $user_ercode = "" ;

        $newavatar = ROOT_PATH."/shop/data/upload/media/user/".$user_id."/avatar01.jpg";
        $this ->thumbImage($user_avatar,$newavatar,200,200);
        $newimage = ROOT_PATH."/shop/data/upload/media/user/".$user_id."/share01.png";
        $newimage = $this ->mergeImage($bagimage,$newavatar,0,0,1,$newimage);

        print_r($newavatar);
        die ;

        die("SSSS");

    }

    /**
     * @param $bgImgPath
     * @param $thumbImagePath
     * @param int $dstx
     * @param int $dsty
     * 合成图片
     */
    public function mergeImage($bgImgPath, $thumbImagePath, $dstx = 290, $dsty = 600,$bigType=2,$newImage=""){
        $bigImg = imagecreatefromstring(file_get_contents($bgImgPath));

        $qCodeImg = imagecreatefromstring(file_get_contents($thumbImagePath));
        list($qCodeWidth, $qCodeHight, $qCodeType) = getimagesize($thumbImagePath);
        imagecopymerge($bigImg, $qCodeImg, $dstx, $dsty, 0, 0, $qCodeWidth, $qCodeHight, 100);

        switch ($bigType) {
            case 1: //jpg
                //header('Content-Type:image/png');
                imagepng($bigImg,$newImage);
                break;
            case 2: //jpg
                //header('Content-Type:image/jpg');
                imagejpeg($bigImg,$newImage);
                break;
            default:
                # code...
                break;
        }

        imagedestroy($bigImg);
        imagedestroy($qCodeImg);
        return $newImage ;

    }

    /** 生成文水印 **/
    public function waterMark($text, $left, $top, $bgDir = '')
    {
        if ($this->newImage) {
            $bgDir = $this->newImage;
        }
        $img = imagecreatefromstring(file_get_contents($bgDir));
        $font = realpath('.') . DS . 'font' . DS . 'fangzhenghuali_GBK.ttf';//字体

        $black = imagecolorallocate($img, 51, 51, 51);//字体颜色 RGB

        $fontSize = 33;   //字体大小
        $circleSize = 0; //旋转角度

        imagefttext($img, $fontSize, $circleSize, $left, $top, $black, $font, $text);
        // list($bgWidth, $bgHight, $bgType) = getimagesize($bigImgPath);
        imagejpeg($img, $this->newImage);

        imagedestroy($img);
    }
    /**
     * 缩小图片
     * @param $filename
     */
    public function thumbImage($filename, $newFileName, $n_w = 160, $n_h = 160)
    {
        list($width, $height) = getimagesize($filename);
        //缩放比例
        if ($width > $n_w) {
            $new = imagecreatetruecolor($n_w, $n_h);
            $img = imagecreatefromjpeg($filename);
            //copy部分图像并调整
            imagecopyresized($new, $img, 0, 0, 0, 0, $n_w, $n_h, $width, $height);
            //图像输出新图片、另存为
            imagejpeg($new, $newFileName);
            imagedestroy($new);
            imagedestroy($img);
            return array('width' => $n_w, 'height' => $n_h);
        } else {
            return array('width' => $width, 'height' => $height);
        }

    }

    /**
     * 生成圆角图片
     */
    public function roundCornerImage($thumbAvatarDir,$roundCornerAvatar)
    {
        include_once APP . '/Lib/ThumbImage.php';
        $thumb = new Lib\ThumbImage();
        $thumb->Backgroundcolor = '#0000FF';
        //$thumb->Thumblocation = '/data/www/cake/zhly_api/topicPoiQrcode/';
        //$thumb->Thumbprefix = 'roundCornerAvatar';
        $thumb->ThumbFileDir = $roundCornerAvatar;
        $thumb->Clipcorner = array(2, 50, 0, 1, 1, 1, 1);
        $thumb->Maketransparent = array(1, 1, '#0000FF', 30);
        $thumb->Createthumb($thumbAvatarDir, 'file');

    }





}
