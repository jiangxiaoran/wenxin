<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_BaitiaoCtl extends UserCenterController
{




    public function checkoutBaitiao(){

        $user_id = Zero_Perm::getUserId();

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = [];
        $where["user_id"] = $user_id;
        $info = $Baitiao_UserresourceModel ->findOne($where);

        if(s("typ") == "json"){
           if($info){
               return  $info ;
           }else{
              return false ;
           }
        }

        if($info){

        }else{
            $url = "index.php?ctl=User_Baitiao&met=info";
            header('Location: '.$url);
        }
        return $info ;


    }

    // 账单详情信息
    public function billdetails(){
        $editid = s("editid");
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $user_id = Zero_Perm::getUserId();
        $where = [] ;
        $where["id"] = $editid;
        $where["user_id"] = $user_id;
        $info =  $Baitiao_ConsumerecordModel ->getBillDetails($where);


        $data = [] ;
        $data["info"] = $info ;
        $this->render('default',$data);
    }

    // 线下还款
    public function  offpaycash(){
        $editid = s("editid");
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $user_id = Zero_Perm::getUserId();
        $where = [] ;
        $where["id"] = $editid;
        $where["user_id"] = $user_id;
        $info =  $Baitiao_ConsumerecordModel ->getBillDetails($where);

        $data = [] ;
        $data["info"] = $info ;
        $this->render('default',$data);
    }
    // 在线支付还款
    public function  onlinepaycash(){
        $editid = s("editid");
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $user_id = Zero_Perm::getUserId();
        $where = [] ;
        $where["id"] = $editid;
        $where["user_id"] = $user_id;
        $info =  $Baitiao_ConsumerecordModel ->getBillDetails($where);



        // 支付金额
        $totalcash =  $info["record_total"];
        $data = [] ;
        $data["info"] = $info ;
        $data["totalcash"] = $totalcash ;
        $this->render('default',$data);
    }


    // 白条申请信息页面
    public function info(){
        $user_id = Zero_Perm::getUserId();
        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = [];
        $where["user_id"] = $user_id;
        $info = $Baitiao_UserresourceModel ->findOne($where);
        if($info){

        }else{
            $info = [] ;
        }
        // 查询白条设置的信息
        $Baitiao_ConfigModel = new Baitiao_ConfigModel();
        $where = array();
        $where["code"] = "baitao";
        $config = $Baitiao_ConfigModel ->findOne($where);
        if($config){

        }else{
            $config = [] ;
        }
        // 白条协议信息
        if($config["agreeprofile"]){
            $agreeprofile =  $config["agreeprofile"];
            // $profileurl =  ROOT_PATH."/shop/data/upload". $agreeprofile ;
            $profileurl = Zero_Registry::get('base_url') .'/shop/data/upload'.  $agreeprofile ;
        }else{
            $profileurl = "";
        }

        $data = [] ;
        $data["info"] = $info ;
        $data["profileurl"] =  $profileurl ;
        $this->render('default',$data);
    }


    public function index()
    {
        Zero_Perm::checkLogin(true);
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数
        
        $user_id = Zero_Perm::getUserId();
        $info = $this ->checkoutBaitiao();

        if(s("typ") == "json"){

            if($info){
                if($info["status"] == "2"){



                }elseif($info["status"] == "1"){
                    $data = [] ;
                    $data["status"] = "401" ;
                    $msg = "白条待审核";
                    $status = 401;
                    return  $this->render('default', $data, $msg, $status);
                }elseif($info["status"] == "3"){
                    $data = [] ;
                    $data["status"] = "402" ;
                    $msg = "白条审核不通过";
                    $status = 402;
                    return  $this->render('default', $data, $msg, $status);

                }elseif($info["status"] == "0"){
                    $data = [] ;
                    $data["status"] = "403" ;
                    $msg = "白条关闭";
                    $status = 403;
                    return  $this->render('default', $data, $msg, $status);
                }else{
                    $data = [] ;
                    $data["status"] = "404" ;
                    $msg = "白条信息错误";
                    $status = 404;
                    return  $this->render('default', $data, $msg, $status);
                }



            }else{
                $data = [] ;
                $data["status"] = "400" ;
                $msg = "白条信息不存在";
                $status = 400;
                return  $this->render('default', $data, $msg, $status);
            }


        }

        // 查询白条信息

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where =[];
        $where["user_id"] =  $user_id  ;
        $baitiaoInfo = $Baitiao_UserresourceModel ->findOne($where);

        // 查询所有的账单 ，没有还款完成的账单


        if($baitiaoInfo){
            $baitiaoInfo["statuslabel"] = Baitiao_UserresourceModel::statusLabel($baitiaoInfo["status"]);
            $baitiaoInfo["avaiablelimit"] =   $baitiaoInfo["cashlimit"] -   $baitiaoInfo["usedlimit"] ;
            $baitiaoInfo["usedlimitlabel"] =  "待还款￥{$baitiaoInfo['usedlimit']}" ;
        }else{
            $baitiaoInfo = [] ;
        }


        $data = [] ;
        $data['baitiaoInfo'] = $baitiaoInfo ;
        $this->render('default',$data);
        
    }

    // 白条流水记录信息
    public function consumeRecord()
    {
        Zero_Perm::checkLogin(true);
        $aDataSet=r("aDataSet");
        $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
        $page = i('page', max(1, ceil_r(($aDataSet[3]['value']+10) / $rows)));  //当前页码

        $user_id = Zero_Perm::getUserId();
        // 查询白条信息
        $column_row = array();
        $column_row['user_id'] = $user_id;
        $sort = array('record_time'=>'DESC');
        $data = Baitiao_RecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $msg = "信息";
        $status = 200;
        $this->render('default', $data, $msg, $status);
    }
    // 账单记录信息
    public function baibillRecord()
    {
        Zero_Perm::checkLogin(true);
        $aDataSet=r("aDataSet");
        $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
        $page = i('page', max(1, ceil_r(($aDataSet[3]['value']+10) / $rows)));  //当前页码

        $user_id = Zero_Perm::getUserId();
        // 查询白条信息
        $column_row = array();
        $column_row['user_id'] = $user_id;
        $sort = array('record_time'=>'DESC');
        $data = Baitiao_ConsumerecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $msg = "信息";
        $status = 200;
        $this->render('default', $data, $msg, $status);
    }

    // 还款记录信息
    public function  repaysRecord()
    {
        Zero_Perm::checkLogin(true);
        $aDataSet=r("aDataSet");
        $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
        $page = i('page', max(1, ceil_r(($aDataSet[3]['value']+10) / $rows)));  //当前页码

        $user_id = Zero_Perm::getUserId();
        // 查询白条信息
        $column_row = array();
        $column_row['user_id'] = $user_id;
        $sort = array('record_time'=>'DESC');
        $data = Baitiao_RepayrecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $msg = "信息";
        $status = 200;
        $this->render('default', $data, $msg, $status);
    }






    // 编辑白条信息
    public function editinfo(){


        $user_id = Zero_Perm::getUserId();
        $username = s("username");
        $usermobile = s("usermobile");
        $useraddress = s("useraddress");
        $usernumber = s("usernumber");
        $usericcardzhengpic = s("usericcardzhengpic");
        $useridcardfanpic = s("useridcardfanpic");
        $baitiaopropic = s("baitiaopropic");


        if($user_id >0){

        }else{
            $data = [] ;
            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        $User_BaseModel = new User_BaseModel();
        $where = [];
        $where["user_id"] = $user_id;
        $userbase = $User_BaseModel ->findOne($where);
        $user_account = $userbase["user_account"];


        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = [];
        $where["user_id"] = $user_id;
        $info = $Baitiao_UserresourceModel ->findOne($where);

        if($info){
            // 如果已经存在就更新
            $data = array();
            $data['user_account'] = $user_account    ;
            $data['create_time'] = date("Y-m-d H:i:s")     ; //
            $data['username'] = $username     ; // 账号类型
            $data['usermobile']        = $usermobile            ; //
            $data['useraddress']  =  $useraddress      ; //
            $data['usernumber'] = $usernumber    ;
            $data['usericcardzhengpic'] = $usericcardzhengpic    ;
            $data['useridcardfanpic']   = $useridcardfanpic      ; //
            $data['baitiaopropic']   = $baitiaopropic      ; //
            $data['status']   = 1      ;
            $data['notes']   = ""      ;


            $flag =  $Baitiao_UserresourceModel->editBase($info["id"], $data);
        }else{
            // 不存在就添加
            $data = array();
            $data['user_account'] = $user_account    ;
            $data['create_time'] = date("Y-m-d H:i:s")     ; //
            $data['username'] = $username     ; // 账号类型
            $data['usermobile']        = $usermobile            ; //
            $data['useraddress']  =  $useraddress      ; //
            $data['usernumber'] = $usernumber    ;
            $data['usericcardzhengpic'] = $usericcardzhengpic    ;
            $data['useridcardfanpic']   = $useridcardfanpic      ; //
            $data['baitiaopropic']   = $baitiaopropic      ; //
            $data['status']   = 1      ;
            $data['user_id']   = $user_id       ;
            $data['notes']   = ""      ;
            $id = $Baitiao_UserresourceModel->addBase($data);
        }
        $data = [] ;
        $msg    = __('成功');
        $status = 200;
        return $this->render('default', $data, $msg, $status);


    }


    // 线下上传支付凭证信息
    public function offpayconfirm(){


        $user_id = Zero_Perm::getUserId();
        $userinfo  =Zero_Perm::getUserRow();
        $username = $userinfo["user_account"] ;

        $editid = s("editid");
        $bashcash = s("bashcash");
        $record_desc = s("record_desc");
        $idcardspic = r("idcardspic");


        if($user_id >0){

        }else{
            $data = [] ;
            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        if($bashcash>0){

        }else{
            $data = [] ;
            $msg    = __('还款金额错误');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        if($record_desc){

        }else{
            $data = [] ;
            $msg    = __('还款描述不能为空');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        if($idcardspic){

        }else{
            $data = [] ;
            $msg    = __('请上传还款凭证');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        foreach($idcardspic as $k=>$v){
            if($v){

            }else{
                $data = [] ;
                $msg    = __('请上传还款凭证');
                $status = 250;
                return $this->render('default', $data, $msg, $status);
            }
        }


        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $user_id = Zero_Perm::getUserId();
        $where = [] ;
        $where["id"] = $editid;
        $where["user_id"] = $user_id;
        $info =  $Baitiao_ConsumerecordModel ->getBillDetails($where);

        // 验证一下金额
        $record_total_cash = $info["record_total"] ; // 待还金额
        $repaybashcash = $info["repaybashcash"] ; // 已经还金额

        $userates = $info["userates"] ; // 利率
        $useday = $info["useday"] ; // 使用天数
        $rates = $info["rates"];

        $cancash = $record_total_cash - $repaybashcash;
        if($bashcash>$cancash){
            $data = [] ;
            $msg    = __('还款金额错误');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        // 判断一下，如果有待审核的不能提交
        $where = [] ;
        $where["retype"] = 2;
        $where["user_id"] = $user_id;
        $where["verifystatus"] = 1;
        $where["consumeid"] =$editid;
        $inforepay =  $Baitiao_RepayrecordModel ->findOne($where);
        if($inforepay){
            $data = [] ;
            $msg    = __('有未处理的记录，不能重复提交');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }



        if($idcardspic){
            $idcardpics  = implode(",",$idcardspic);
        }else{
            $idcardpics  = "";
        }
        // 利息
        $intervalcash = $bashcash * $userates * $useday;

        $record_total =  $bashcash + $intervalcash ;
        $data = array();
        $data['order_id'] =   $info["order_id"]   ; //
        $data['user_id'] =  $user_id    ; //
        $data['username'] =  $username    ;

        $data['record_total']        = $record_total           ; //
        $data['record_title']  =  "线下还款"      ; //
        $data['record_desc'] = $record_desc    ;
        $data['record_time'] = date("Y-m-d H:i:s")    ;
        $data['type_id']   ="1202"      ; //
        $data['status']   = 1      ;
        $data['paytime'] = date("Y-m-d H:i:s")    ;
        $data['consumeid'] =$info["id"]     ;
        $data['idcardpics'] =$idcardpics     ;
        $data['retype'] =2   ;
        $data['verifystatus'] = 1  ;

        $data['bashcash'] = $bashcash  ; // 还款的本金
        $data['interastcash'] = $intervalcash ;
        $data['rates'] = $rates ;

        $id = $Baitiao_RepayrecordModel->addBase($data);

        $data = [] ;
        $msg    = __('成功');
        $status = 200;
        return $this->render('default', $data, $msg, $status);


    }



    /**
     *  在线支付
     *
     * @access public
     */
    public function recharge()
    {


        $user_id = Zero_Perm::getUserId();
        $userinfo  =Zero_Perm::getUserRow();
        $username = $userinfo["user_account"] ;

        $editid = s("editid");
        $bashcash = s("bashcash");
        if($user_id >0){
        }else{
            $data = [] ;
            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }
        if($bashcash >0){
        }else{
            $data = [] ;
            $msg    = __('还款金额错误');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }


        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = [];
        $where["user_id"] = $user_id;
        $accountinfo = $Baitiao_UserresourceModel ->findOne($where);
        $baitiaoaccountid =$accountinfo["id"] ;


        $user_id = Zero_Perm::getUserId();
        $where = [] ;
        $where["id"] = $editid;
        $where["user_id"] = $user_id;
        $info =  $Baitiao_ConsumerecordModel ->getBillDetails($where);
        // 验证一下金额
        $record_total_cash = $info["record_total"] ; // 待还金额
        $repaybashcash = $info["repaybashcash"] ; // 已经还金额
        $userates = $info["userates"] ; // 利率
        $useday = $info["useday"] ; // 使用天数
        $rates = $info["rates"];

        $cancash = $record_total_cash - $repaybashcash;
        if($cancash > 0){

        }else{
            $data = [] ;
            $msg    = __('还款金额错误');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }

        if($bashcash<=$cancash){
        }else{
            $data = [] ;
            $msg    = __('还款金额错误');
            $status = 250;
            return $this->render('default', $data, $msg, $status);
        }


        // 利息
        $intervalcash = $bashcash * $userates * $useday;

        // 应还金额
        $pdr_amount =  $bashcash + $intervalcash ;


        $Baitiao_RepayrecordModel->sql->startTransactionDb();
        $falg = true ;
        // 创建还款记录的

        $data = array();
        $data['order_id'] =   $info["order_id"]   ; //
        $data['user_id'] =  $user_id    ; //
        $data['username'] =  $username    ;
        $data['record_total']        = $pdr_amount           ; //
        $data['record_title']  =  "线上还款"      ; //
        $data['record_desc'] = "线上还款"    ;
        $data['record_time'] = date("Y-m-d H:i:s")    ;
        $data['type_id']   ="1202"      ; //
        $data['status']   = 1      ;
        $data['paytime'] = date("Y-m-d H:i:s")    ;
        $data['consumeid'] = $info["id"]     ;
        $data['retype'] =1   ;
        $data['verifystatus'] = 0  ;

        $data['bashcash'] = $bashcash  ; // 还款的本金
        $data['interastcash'] = $intervalcash ;
        $data['rates'] = $rates ;


        $billrecordid = $Baitiao_RepayrecordModel->addBase($data);
        $billnoid =  $info["id"] ;

        $falg  = $falg  && $billrecordid ;


        $type_code = StateCode::TRADE_TYPE_BAITIAO;
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = 0; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_BAITIAO; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $pdr_amount; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $pdr_amount; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $pdr_amount; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = "白条还款【".$billnoid."】"; // 标题

        $consume_trade_row['billrecordid']                 = $billrecordid; // 标题
        $consume_trade_row['billnoid']                 = $billnoid; // 标题
        $consume_trade_row['baitiaoaccountid']                 = $baitiaoaccountid; // 标题


        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag1               = $Consume_TradeModel->add($consume_trade_row);

        $falg  = $falg  && $flag1 ;

        if ($falg && $Baitiao_RepayrecordModel->sql->commitDb())
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $Baitiao_RepayrecordModel->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['pay_sn'] = $order_id;
        $this->render('pay', $data, $msg, $status);
    }

    /**
     * 获取白条的协议内容
     */
    public function getBatiaopros(){

        $Baitiao_ConfigModel = new Baitiao_ConfigModel();
        $where = array();
        $where["code"] = "baitao";
        $config = $Baitiao_ConfigModel ->findOne($where);
        if($config){
        }else{
            $config = [] ;
        }
        // 白条协议信息
        if($config["agreeprofile"]){
            $agreeprofile =  $config["agreeprofile"];
            // $profileurl =  ROOT_PATH."/shop/data/upload". $agreeprofile ;
            $profileurl = Zero_Registry::get('base_url') .'/shop/data/upload'.  $agreeprofile ;
        }else{
            $profileurl = "";
        }

        $baitiaoprotxt = "";
        if($config["agreetexts"]){
            $baitiaoprotxt = $config["agreetexts"] ;
        }

        $data = [] ;
        $data["baitiaoprotxt"] = $baitiaoprotxt ;
        $data["profileurl"] =  $profileurl ;
        $this->render('default',$data);

    }



}
?>