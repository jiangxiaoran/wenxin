<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 支付渠道-可以用config取代控制器
 *
 * @package    Controller
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2016-11-12, Xinze
 * @request int $payment_channel_id ID
 * @request string $payment_channel_code 代码名称
 * @request string $payment_channel_name 支付名称
 * @request string $payment_channel_config 支付接口配置信息(JSON)
 * @request int $payment_channel_status 接口状态
 * @request string $payment_channel_allow 类型
 * @request int $payment_channel_wechat 微信中是否可以使用
 * @request int $payment_channel_enable 是否启用
 */
class Api_Separate_AssountCtl extends Zero_Api_ConfigController
{
    public $paymentStoreChannelModel = null;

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

      
    }

    /**
     * 支付渠道-可以用config取代列表数据
     * 
     * @access public
     */
    public function lists()
    {
		$page = i('page', 1);  //当前页码
		$rows = i('rows', 500); //每页记录条数
		$sort = grid_sort();
        $sort = array();
        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();
        $where = array();
        
        if(s("username")){
          $where["username:LIKE"] = "%".s("username")."%" ;
        }
        if(s("status")&&s("status") >0){
            $where["status"] = s("status") ;
        }
		$data = $Separate_AccountModel ->getLists($where, $sort, $page, $rows);
        $this->render('pay', $data);
    }

    /**
     * 银行卡信息取代列表数据
     *
     * @access public
     */
    public function bankslists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $sort = array();

        $Unipay_YinlianbanksModel = new Unipay_YinlianbanksModel();
        $where = array();

        if(s("bankname")){
            $where["bankname:LIKE"] = "%".s("bankname")."%" ;
        }
        if(s("bankcode")){
            $where["bankcode:LIKE"] = "%".s("bankcode")."%" ;
        }
        $data = $Unipay_YinlianbanksModel ->getLists($where, $sort, $page, $rows);
        $this->render('pay', $data);
    }

    // 添加银行 addBanks


    public function addBanks()
    {

        $bankname = s('bankname') ;//
        $bankcode = s('bankcode') ;//
        $status = s('status') ;//
        $notes = s('notes') ;//
        $sortnum = i("sortnum");

        if($bankname){
        }else{
            $msg = __('银行名称不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($bankcode){
        }else{
            $msg = __('银行行号不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $Unipay_YinlianbanksModel = new Unipay_YinlianbanksModel();

        $where = array();
        $where["bankname"] = $bankname ;
        $bankIndo = $Unipay_YinlianbanksModel -> findOne($where);
        if($bankIndo){
            $msg = __('不能重复添加');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $data = array();
        $data['bankname']     =  $bankname         ; // ID
        $data['bankcode']   = $bankcode       ; //
        $data['status']   = $status       ; //
        $data['notes'] = $notes   ; //
        $data['uptime']  =  time()     ; //
        $data['sortnum']  =  $sortnum ;


        $id = $Unipay_YinlianbanksModel->addBase($data);
        if ($id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }


        $namestatus = $data["status"];
        $statuslabel = "";
        if($namestatus == "1"){
            $statuslabel = "启用";
        }else{
            $statuslabel = "禁用";
        }
        $data["statuslabel"] = $statuslabel;
        $uptime = date("Y-m-d H:i:s",$data["uptime"]);
        $data["uptime"] = $uptime;


        $data['id'] = $id;
        $this->render('user', $data, $msg, $status);
    }

    // 编辑银行 editBanks
    public function editBanks()
    {

        $id= i('id') ;
        if($id){

        }else{
            $msg = __('数据信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Unipay_YinlianbanksModel = new Unipay_YinlianbanksModel();
        $where = array();
        $where["id"] = $id;
        $row = $Unipay_YinlianbanksModel->findOne($where);
        if($row){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $bankname = s('bankname') ;//
        $bankcode = s('bankcode') ;//
        $status = s('status') ;//
        $notes = s('notes') ;//
        $sortnum = i("sortnum");

        if($bankname){
        }else{
            $msg = __('银行名称不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($bankcode){
        }else{
            $msg = __('银行行号不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $data = array();
        $data['bankname']     =  $bankname         ; // ID
        $data['bankcode'] = $bankcode   ; //
        $data['status']  = $status      ; //
        $data['uptime'] = time()     ; //
        $data['notes'] = $notes     ;
        $data['sortnum'] = $sortnum     ; // 账号类型

        $data_rs = $data;
        $flag =  $Unipay_YinlianbanksModel->editBase($id, $data);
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

        $namestatus = $data["status"];
        $statuslabel = "";
        if($namestatus == "1"){
            $statuslabel = "启用";
        }else{
            $statuslabel = "禁用";
        }
        $data["statuslabel"] = $statuslabel;
        $uptime = date("Y-m-d H:i:s",$data["uptime"]);
        $data["uptime"] = $uptime;


        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }
    // 删除银行信息
    public function banremove()
    {
        $id = id('id'); //ID
        if($id){
        }else{
            $msg = __('操作失败');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $Unipay_YinlianbanksModel = new Unipay_YinlianbanksModel();
        $flag = $Unipay_YinlianbanksModel  ->remove($id);
        $msg = __('操作成功');
        $status = 200;
        $data = [] ;
        $data['id'] = $id;
        $this->render('user', $data, $msg, $status);
    }



    /**
     * 读取支付渠道-可以用config取代
     *
     * @access public
     */
    public function get()
    {
       

		$payment_channel_id_str = s('id'); //ID ","分割
		$payment_channel_id_row = explode(',', $payment_channel_id_str);
        $Separate_AccountModel = new Separate_AccountModel();
		//权限判断
		$rows = $Separate_AccountModel ->get($payment_channel_id_row);

        $this->render('pay', $rows);
    }
    
    /**
     * 添加支付渠道-可以用config取代-收款账户
     *
     * @access public
     */
    public function add()
    {
       
        $username = s('username') ;// 登录的用户账号
        if($username){

        }else{
            $msg = __('用户账号不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();

        
        $where = array();
        $where["user_account"] = $username ;
        $userIndo = $User_BaseModel -> findOne( $where);
        if($userIndo){

        }else{
          
            $msg = __('账号有误,账号信息不存在');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);

        }
        $actype = "1"; // 账号类型 1 普通的 2 店铺 3 供应商的

        $user_id = $userIndo["user_id"] ;
        $where = array();
        $where["user_id"] = $user_id ;
        $storeInfo = $Store_BaseModel -> findOne( $where);
        // 店铺账号
        // 没有店铺也可以添加
        $store_id = 0 ;
        $store_type = ""; // 店铺类型 1001-卖家店铺; 1002-供应商店铺
        if($storeInfo){
            $store_id = $storeInfo["store_id"] ;
            $store_type = $storeInfo["store_type"] ;
        }

        if($store_type == "1001"){
           $actype = "2";
        }elseif($store_type == "1002"){
           $actype = "3";
        }
        
        // 判断一下店铺不是已经存在，如果存在就不能添加了
        
        $where = array();
        $where["user_id"] =  $user_id ; 
        $curInfo = $Separate_AccountModel-> find($where);
        if($curInfo){
            $msg = __('账号已经存在,不能重复添加');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        
        $accounttype = s('accounttype') ; 
        if($accounttype == 1 || $accounttype == 2 || $accounttype == 3 || $accounttype == 4 ){

        }else{

            $msg = __('未开启分账功能');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $mid = s('mid') ; 
        $companycode = s('companycode') ; // 公司的账号
        $banknum = s('banknum') ;
        $backname = s('backname') ;
        $bankusername = s('bankusername') ;
        $type = s('type') ;
        $status = s('status') ;
        $bankcode = s('bankcode') ;
        $yinliancirmstatus = s('$yinliancirmstatus') ;


        if($type){

        }else{
                $msg = __('类型不能为空');
                $status = 250;
                $data = array();
                return $this->render('user', $data, $msg, $status);
        }

        if($accounttype == 1){
              
            if($mid){
            }else{
                $msg = __('商户号不能为空');
                $status = 250;
                $data = array();
                return $this->render('user', $data, $msg, $status);
            }

        }

        if($accounttype == 2 ){

            // 数据验证
            if($store_id >0 ){
                // 如果是店铺，则需要提供信息
                 
                if($mid &&  $companycode){
                }else{
                    $msg = __('店铺账号的企业用户号和商户号不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);
                }

                // 如果是供应商，则需要提供信息
                 if($banknum  && $backname && $bankusername && $bankcode){

                 }else{
                    $msg = __('银行账号信息不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);

                 }


            }else{
                 
                // 普通的账号信息
                if($banknum  && $backname && $bankusername && $bankcode){

                }else{
                    $msg = __('银行账号信息不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);
                }



            }


        }


        $data = array();
        
        $data['type']     =  $type         ; // ID
        $data['username']   = $username       ; //
        $data['user_id']   = $user_id       ; //
        $data['store_id'] = $store_id   ; //
        $data['status']  = $status      ; //
        $data['uptime'] = date("Y-m-d H:i:s")     ; //
        $data['accounttype'] = $accounttype     ; 
        $data['actype'] = $actype     ; // 账号类型
        $data['notes'] =  s('notes') ;      ; // 备注
        $data['yinliancirmstatus'] =  $yinliancirmstatus      ; // 审核通过


        if($accounttype == "1"){

          $data['mid'] = $mid     ;

        }elseif($accounttype == "2" ){
        $data['mid'] = $mid     ;
        $data['companycode'] = $companycode     ; //
        $data['banknum']        = $banknum            ; //
        $data['backname']  =  $backname      ; //
        $data['bankusername'] = $bankusername    ;
        $data['bankcode'] = $bankcode    ;
        

        }

        

        $id = $Separate_AccountModel->addBase($data);
        if ($id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        $typename = "";
        if($type  == "1"){
            $typename = "银联商务";
        }
        $data["typename"] = $typename ;


        $actypename = "";
        if($actype == "1"){
           $actypename = "普通账号";
        }elseif($actype == "2"){
          $actypename = "店铺账号";
        }elseif($actype == "3"){
          $actypename = "供应商账号";
        }
        $data["actypename"] = $actypename ;




        $statutxt = "";
        $sarr = array();
        $sarr[1] = "启用";
        $sarr[2] = "禁用";
        $sarr[3] = "待审核";
        $statutxt = $sarr[$data['status']] ;
        $data["statutxt"] = $statutxt ;

        



        
        $data['id'] = $id;
        $this->render('user', $data, $msg, $status);
    }
    
    /**
     * 删除支付渠道-可以用config取代-收款账户
     *
     * @access public
     */
    public function remove()
    {
        $id = id('id'); //ID
        if($id){

        }else{

            $msg = __('操作失败');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status); 
        }
      
        $Separate_AccountModel = new Separate_AccountModel();
        $where = array();
        $where["id"] = $id ;
        $row = $Separate_AccountModel->findOne($where);
        if ($row)
        {
                $flag = $Separate_AccountModel  ->remove($id);
        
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
            $msg = __('系统内置，不可以删除');
            $status = 250;
        }
        
        $data['id'] = $id;
        
        $this->render('user', $data, $msg, $status);
    }


    
    /**
     * 修改支付渠道-可以用config取代-收款账户
     *
     * @access public
     */
    public function edit()
    {
        
        $id= i('id') ;
        if($id){

        }else{
            $msg = __('数据信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();

        $where = array();
        $where["id"] = $id;
        $row = $Separate_AccountModel->findOne($where);
        if($row){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $accounttype = s('accounttype') ; 
        if($accounttype == 1 || $accounttype == 2 || $accounttype == 3 || $accounttype == 4 ){

        }else{

            $msg = __('未开启分账功能');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $actype = "1"; // 账号类型 1 普通的 2 店铺 3 供应商的
        $user_id = $row["user_id"] ;
        $where = array();
        $where["user_id"] = $user_id ;
        $storeInfo = $Store_BaseModel -> findOne($where);
        // 店铺账号
        // 没有店铺也可以添加
        $store_id = 0 ;
        $store_type = ""; // 店铺类型 1001-卖家店铺; 1002-供应商店铺
        if($storeInfo){
            $store_id = $storeInfo["store_id"] ;
            $store_type = $storeInfo["store_type"] ;
        }

        if($store_type == "1001"){
           $actype = "2";
        }elseif($store_type == "1002"){
           $actype = "3";
        }



        $mid = s('mid') ;
        $companycode = s('companycode') ; // 公司的账号
        $banknum = s('banknum') ;
        $backname = s('backname') ;
        $bankcode = s('bankcode') ;
        $bankusername = s('bankusername') ;
        $type = s('type') ;
        $status = s('status') ;

        $yinliancirmstatus = s('yinliancirmstatus') ;

        if($type > 0 ){

        }else{
            $msg = __('请选择类型');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        if($accounttype == 1){
            if($mid){
            }else{
                $msg = __('商户号不能为空');
                $status = 250;
                $data = array();
                return $this->render('user', $data, $msg, $status);
            }
        }

        
        if($accounttype == 2){



           // 数据验证
            if($store_id >0 ){
                // 如果是店铺，则需要提供信息
                 
                if($mid &&  $companycode){
                }else{
                    $msg = __('店铺账号的企业用户号和商户号不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);
                }

                 if($banknum  && $backname && $bankusername && $bankcode){

                 }else{
                    $msg = __('银行账号信息不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);
                 }
               

            }else{
                 
                // 普通的账号信息
                if($banknum  && $backname && $bankusername && $bankcode){
                }else{
                    $msg = __('银行账号信息不能为空');
                    $status = 250;
                    $data = array();
                    return $this->render('user', $data, $msg, $status);
                }

            }



        }


        $data = array();
        $data['type']     =  $type         ; // ID
        $data['store_id'] = $store_id   ; //
        $data['status']  = $status      ; //
        $data['uptime'] = date("Y-m-d H:i:s")     ; //
        $data['accounttype'] = $accounttype     ; 
        $data['actype'] = $actype     ; // 账号类型
        $data['notes'] = s('notes')     ; // 备注
        $data['yinliancirmstatus'] =  $yinliancirmstatus      ; // 审核通过



        if($accounttype == "1"){
          $data['mid'] = $mid     ;
        }elseif($accounttype == "2" || $accounttype == "3"){
            $data['companycode'] = $companycode     ; //
            $data['mid'] = $mid     ;
            $data['banknum']        = $banknum            ; //
            $data['backname']  =  $backname      ; //
            $data['bankusername'] = $bankusername    ;
            $data['bankcode'] = $bankcode    ;
            
        }


        $data_rs = $data;
      
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $chain_id = Zero_Perm::getChainId();
        
    
            $flag =  $Separate_AccountModel->editBase($id, $data);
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
       

        $typename = "";
        if($type  == "1"){
            $typename = "银联商务";
        }
        $data["typename"] = $typename ;

        $actypename = "";
        if($actype == "1"){
           $actypename = "普通账号";
        }elseif($actype == "2"){
          $actypename = "店铺账号";
        }elseif($actype == "3"){
          $actypename = "供应商账号";
        }
        $data["actypename"] = $actypename ;


        $statutxt = "";
        $sarr = array();
        $sarr[1] = "启用";
        $sarr[2] = "禁用";
        $sarr[3] = "待审核";
        $statutxt = $sarr[$data['status']] ;
        $data["statutxt"] = $statutxt ;



        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }

    /**
     * 分账记录日志信息 - 平台看
     * 
     * @access public
     */
    public function recordLists()
    {
        


        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
        $sort = array();

        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Unipay_RecordModel = new Unipay_RecordModel();
        $where = array();

         if(s("userid")){
             $where["user_id:LIKE"] = "%".s("userid")."%" ;
         }
         if(s("username")){
             $where["useraccouynt:LIKE"] = "%".s("username")."%" ;
         }

         if(s("orderid")){
             $where["order_id:LIKE"] = "%".s("orderid")."%" ;
         }

         if(s("status")){

             $where["status"] = s("status") ;
         }

          if(s("recordtype")){
             $where["recordtype"] = s("recordtype") ;
         }
       
        $sort["uptime"] = "DESC" ;
        $data = $Unipay_RecordModel ->getLists($where, $sort, $page, $rows);
        foreach($data["items"] as $k=>$v){
           


           $data["items"][$k]["createtimestr"] = date("Y-m-d H:i:s",$v["createtime"]);
           $data["items"][$k]["uptimestr"] = date("Y-m-d H:i:s",$v["uptime"]);
            
            $unipayappaliystr= "";
            if($v["unipaytype"] == "unipay"){
              $unipayappaliystr = "扫码支付";
            }
            if($v["unipaytype"] == "unipayh5"){
              $unipayappaliystr = "云闪付H5";
            }
            if($v["unipaytype"] == "unipaywxxcx"){
              $unipayappaliystr = "微信小程序";
            }
            if($v["unipaytype"] == "unipayapp"){
              $unipayappaliystr = "云闪付APP";
            }
            if($v["unipaytype"] == "unipayappaliy"){
              $unipayappaliystr = "支付宝APP";
            }
            if($v["unipaytype"] == "unipayappwx"){
              $unipayappaliystr = "微信APP";
            }
            if($v["unipaytype"] == "unipaycommon"){
              $unipayappaliystr = "公众号";
            }
            if($v["unipaytype"] == "unipayh5alipay"){
              $unipayappaliystr = "支付宝H5";
            }
            if($v["unipaytype"] == "unipayh5wx"){
              $unipayappaliystr = "微信H5";
            }

             $data["items"][$k]["unipaytypestr"] =  $unipayappaliystr ;

            if($v["payment_type"] == 3){
                $data["items"][$k]["payment_typestr"] =  "银联" ;
            }

            $sftpLocalStatus = array();
            $sftpLocalStatus[1] = "待处理" ;
            $sftpLocalStatus[2] = "已经存在" ;
            $sftpLocalStatus[3] = "上传成功" ;

             $data["items"][$k]["sftpLocalStatusstr"] = $sftpLocalStatus[$v["sftpLocalStatus"]] ;


            $sftpRemoteStatus = array();
            $sftpRemoteStatus[1] = "待处理" ;
            $sftpRemoteStatus[2] = "下载成功" ;

             $data["items"][$k]["sftpRemoteStatusstr"] = $sftpLocalStatus[$v["sftpRemoteStatus"]] ;

            $accounttypestr = "" ;
            if($v["accounttype"] == 1){
              $accounttypestr = "银联异步分账" ;
            }
            if($v["accounttype"] == 2){
              $accounttypestr = "银联资管分账" ;
            }
         
            if($v["accounttype"] == 3){
              $accounttypestr = "银联资管划付" ;
            }

            $data["items"][$k]["accounttypestr"] = $accounttypestr ;

            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";
            $status[4] = "关闭";
            $data["items"][$k]["statusstr"] = $status[$v["status"]] ;


            // 划付状态
            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";
            $data["items"][$k]["transtatusstr"] = $status[$v["transtatus"]] ;
            
            // 店铺信息
           $where = array();
           $where["store_id"] = $v["store_id"] ;
           $storeInfo = $Store_BaseModel -> findOne($where);
           $data["items"][$k]["storename"] = $storeInfo["store_name"] ;




           $recordtypestr = "";
           $recordtypearray = array();
           $recordtypearray[1] = "分账";
           $recordtypearray[2] = "划付";
           $recordtypearray[3] = "代付";
           $data["items"][$k]["recordtypestr"] = $recordtypearray[$v["recordtype"]] ;

           if($v["user_id"] >0 && empty($v["useraccouynt"])){
               $where = array();
               $where["user_id"] = $v["user_id"] ;
               $usrInfos = $User_BaseModel -> findOne($where);
               $firow = array();
               $firow["useraccouynt"] = $usrInfos["user_account"] ;
               $Unipay_RecordModel ->edit($v["id"],$firow);
               $data["items"][$k]["useraccouynt"]  =  $usrInfos["user_account"] ; 
           }


           $datatypename = "";
           if($v["datatype"] ==0){
               $datatypename = "订单";
           }
            if($v["datatype"] ==1){
                $datatypename = "结算单";
            }
            if($v["datatype"] ==2){
                $datatypename = "分销记录";
            }
            if($v["datatype"] ==3){
                $datatypename = "分销佣金提现";
            }
            $data["items"][$k]["datatypename"] =  $datatypename ;


        }

        $this->render('pay', $data);
    }

    /**
     * 分账记录文件日志信息
     * 
     * @access public
     */
    public function recordFileLists()
    {
        


        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
         $sort = array();

        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $where = array();

        $id = s("id");
        $status = s("status");
        $sfiletype = s("sfiletype");

        if($id){
            $where["id"] = $id ;
        }
        if($status){
            $where["status"] = $status ;
        }
        if($sfiletype){
            $where["sfiletype"] = $sfiletype ;
        }

      


         $sort["uptime"] = "DESC" ;
        $data = $Unipay_SftpFileModel ->getLists($where, $sort, $page, $rows);
        foreach($data["items"] as $k=>$v){
            
            $data["items"][$k]["uptimestr"] = date("Y-m-d H:i:s",$v["uptime"]);

            $status = array();
            $status[1] = "待处理";
            $status[2] = "发送成功";
            $status[3] = "回盘成功";
            $status[4] = "解析完成";
            $data["items"][$k]["statusstr"] = $status[$v["status"]];

            // 文件类型
            $sfiletype = array();
            $sfiletype[1] = "分账";
            $sfiletype[2] = "划付";
            $sfiletype[3] = "代付";
            $data["items"][$k]["sfiletypestr"] = $sfiletype[$v["sfiletype"]];


        }

        $this->render('pay', $data);
    }

    /**
     * 修改分账记录信息
     * @access public
     */
    public function editTradeRecord()
    {
        
        $id =  i('id') ;
        if($id){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Unipay_RecordModel = new Unipay_RecordModel();

        
        $id= i('id') ;
        $strServer = s('strServer') ; // 公司的账号
        $strServerPort = s('strServerPort') ;
        $strServerUsername = s('strServerUsername') ;
        $strServerPassword = s('strServerPassword') ;
        

        $data = array();
        $data['strServer']     =  $strServer         ; 
        $data['strServerPort']   = $strServerPort       ; 
        $data['strServerUsername']   = $strServerUsername       ; 
        $data['strServerPassword'] = $strServerPassword ;   ; 
       
       
        $flag =  $Unipay_RecordModel->editBase($id, $data);
        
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
      
        
        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }

    
    /**
     * 人工分账
     * @return [type] [description]
     */
    public function workset()
    {
        
        $id =  i('id') ;
        if($id){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $base_url = Zero_Registry::get('base_url');
        $unipay_static_records = $base_url."/shop/task/crons/unipay_static_records.php" ;
        $unipay_sftp_send = $base_url."/shop/task/crons/unipay_sftp_send.php" ;
        $unipay_sftp_transend = $base_url."/shop/task/crons/unipay_sftp_transend.php" ;
        $unipay_sftp_daipaysend = $base_url."/shop/task/crons/unipay_sftp_daipaysend.php" ;

       // 统计订单的记录信息
        $param = array();
        $param["handleact"] = "batch" ;
        $param["recordid"] = $id ;
        $res = $this ->curl_post($unipay_static_records,$param);
        
       // 发送分账的指令
        $param = array();
        $param["handleact"] = "batch" ;
        $param["recordid"] = $id ;
        $res = $this ->curl_post($unipay_sftp_send,$param);
       // 发送划付指令信息
        $param = array();
        $param["handleact"] = "batch" ;
        $param["recordid"] = $id ;
        $res =  $this ->curl_post($unipay_sftp_transend,$param);
       // 发送代付的指令
        $param = array();
        $param["handleact"] = "batch" ;
        $param["recordid"] = $id ;
        $res =  $this ->curl_post($unipay_sftp_daipaysend,$param);
       
     
        $flag = true ;
        $data = array();
        if ($flag  !== false)
        {
                $msg = __('操作成功' );
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
    
        $this->render('user', $data, $msg, $status);



    }

    // 人工回盘某个记录
    
    public function worksetHuiPan()
    {
        
        $id =  i('id') ;
        if($id){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $base_url = Zero_Registry::get('base_url');

       $unipay_sftp_receive = $base_url."/shop/task/crons/unipay_sftp_receive.php" ;
       $unipay_sftp_tranreceive = $base_url."/shop/task/crons/unipay_sftp_tranreceive.php" ;
       $unipay_sftp_daipayreceive = $base_url."/shop/task/crons/unipay_sftp_daipayreceive.php" ;
       
       // 查询文件记录的id
       
       $Unipay_RecordModel = new Unipay_RecordModel();
       $where = array();
       $where["id"] = $id ;
       $recourInfo = $Unipay_RecordModel -> findOne($where);
       if($recourInfo){

       }else{
            $msg = __('记录不存在');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
       }

       $sftyid = $recourInfo["sftyid"] ;

       // 接收分账回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $param["sftyid"] = $sftyid ;
       $res = $this ->curl_post($unipay_sftp_receive,$param);
       // 接收划付回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $param["sftyid"] = $sftyid;
       $res = $this ->curl_post($unipay_sftp_tranreceive,$param);
       // 接收代付回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $param["sftyid"] = $sftyid ;
       $res = $this ->curl_post($unipay_sftp_daipayreceive,$param);
      
    
        $flag = true ;
        $data = array();
        if ($flag  !== false)
        {
                $msg = __('操作成功');
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
      
       
        $this->render('user', $data, $msg, $status);



    }




    /**
     * 批量人工分账处理
     * @return [type] [description]
     */
    public function handleSeparate()
    {
        
        
// 直接执行计划任务
        $base_url = Zero_Registry::get('base_url');
        $unipay_static_records = $base_url."/shop/task/crons/unipay_static_records.php" ;
        $unipay_sftp_send = $base_url."/shop/task/crons/unipay_sftp_send.php" ;
        $unipay_sftp_transend = $base_url."/shop/task/crons/unipay_sftp_transend.php" ;
        $unipay_sftp_daipaysend = $base_url."/shop/task/crons/unipay_sftp_daipaysend.php" ;

       // 统计订单的记录信息
        $param = array();
        $param["handleact"] = "batch" ;
        $res = $this ->curl_post($unipay_static_records,$param);
        
       // 发送分账的指令
      $param = array();
        $param["handleact"] = "batch" ;
         $res = $this ->curl_post($unipay_sftp_send,$param);
       // 发送划付指令信息
       $param = array();
        $param["handleact"] = "batch" ;
        $res =  $this ->curl_post($unipay_sftp_transend,$param);
       // 发送代付的指令
       $param = array();
        $param["handleact"] = "batch" ;
        $res =  $this ->curl_post($unipay_sftp_daipaysend,$param);
       
     
        $flag = true ;
        $data = array();
        if ($flag  !== false)
        {
                $msg = __('操作成功' );
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
    
        $this->render('user', $data, $msg, $status);
    }
    

    /**
     * 批量人工回盘处理
     * @return [type] [description]
     */
    public function handleCounteroffer()
    {
        
        
// 直接执行计划任务
        
       $base_url = Zero_Registry::get('base_url');

       $unipay_sftp_receive = $base_url."/shop/task/crons/unipay_sftp_receive.php" ;
       $unipay_sftp_tranreceive = $base_url."/shop/task/crons/unipay_sftp_tranreceive.php" ;
       $unipay_sftp_daipayreceive = $base_url."/shop/task/crons/unipay_sftp_daipayreceive.php" ;
     
       // 接收分账回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $res = $this ->curl_post($unipay_sftp_receive,$param);
       // 接收划付回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $res = $this ->curl_post($unipay_sftp_tranreceive,$param);
       // 接收代付回盘
       $param = array();
       $param["handleact"] = "batch" ;
       $res = $this ->curl_post($unipay_sftp_daipayreceive,$param);
      
    
        $flag = true ;
        $data = array();
        if ($flag  !== false)
        {
                $msg = __('操作成功');
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
      
       
        $this->render('user', $data, $msg, $status);
    }


    // 人工处理备
    

    public function handleSeparateBak()
    {
        
        
// 直接执行计划任务
        
        // 统计订单数据信息
        include(ROOT_PATH."/shop/task/crons/unipay_static_records.php") ;
        // 发送分账指令
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_send.php") ;
        // 发送划付指令
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_transend.php") ;
        //发送代付指令
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_daipaysend.php") ;
        
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_receive.php") ;
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_tranreceive.php") ;
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_daipaysend.php") ;
        include(ROOT_PATH."/shop/task/crons/unipay_sftp_daipayreceive.php") ;
       

        /******
       $base_url = Zero_Registry::get('base_url');

       $unipay_static_records = $base_url."/shop/task/crons/unipay_static_records.php" ;
       $unipay_sftp_transend = $base_url."/shop/task/crons/unipay_sftp_transend.php" ;
       $unipay_sftp_send = $base_url."/shop/task/crons/unipay_sftp_send.php" ;
       $unipay_sftp_receive = $base_url."/shop/task/crons/unipay_sftp_receive.php" ;
       $unipay_sftp_tranreceive = $base_url."/shop/task/crons/unipay_sftp_tranreceive.php" ;
       $unipay_sftp_daipaysend = $base_url."/shop/task/crons/unipay_sftp_daipaysend.php" ;
       $unipay_sftp_daipayreceive = $base_url."/shop/task/crons/unipay_sftp_daipayreceive.php" ;

       $this ->curl_get($unipay_static_records);
       $this ->curl_get($unipay_sftp_transend);
       $this ->curl_get($unipay_sftp_send);
       $this ->curl_get($unipay_sftp_receive);
       $this ->curl_get($unipay_sftp_tranreceive);
       $this ->curl_get($unipay_sftp_daipaysend);
       $this ->curl_get($unipay_sftp_daipayreceive);


       // 第三个方案
       $this -> exexYnlianfen();
        
       *****/
        
      
       
        $flag = true ;
        $data = array();
        if ($flag  !== false)
        {
                $msg = __('操作成功'.ROOT_PATH);
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
      
        
       
        $this->render('user', $data, $msg, $status);
    }
    


     // 银联分账
    public function  exexYnlianfen(){

         
$Order_BaseModel = new Order_BaseModel();
$Order_DataModel = new Order_DataModel();
$Order_InfoModel =  Order_InfoModel::getInstance() ;
$Payment_StoreChannelModel = new Payment_StoreChannelModel();
$Unipay_RecordModel = new Unipay_RecordModel();
$Order_ReturnModel = new Order_ReturnModel();

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号

$Payment_ChannelModel = new Payment_ChannelModel();
$Store_BaseModel = new Store_BaseModel();
// 分销佣金
$Distribution_UserOrderModel = new Distribution_UserOrderModel();


//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);
if($plamptAccount){

}else{
  return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "1"  || $plamptAccount["accounttype"] == "2" || $plamptAccount["accounttype"] == "3" || 
  $plamptAccount["accounttype"] == "3"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
          // 没有开启资管分账，就不执行这个功能
  return false ;
}


 //ini_set("display_errors", "On"); 
 //error_reporting(E_ALL | E_STRICT);

// 查询已经完成的订单
$column_row  =  array();
// 完成时间跨度一天再结算
// 清算时间，完成之后，清算之后再结算
//  T + 1 日分账
$daty = 1 ;
$settime = time() - $daty*24*60*60 ;
$settime = date("Y-m-d H:i:s",$settime) ;
$column_row["order_finished_time:<"] = $settime ; 

$column_row["order_state_id"] =  StateCode::ORDER_STATE_FINISH ; //  "2060";
$column_row["order_is_paid"] =  StateCode::ORDER_PAID_STATE_YES ; //  已经付款的;
$column_row["unipayact"] = "1"; // 银联没有处理过的
$column_row["payment_type:IN"] = array(3,4);  // 选择银联支付的   // 1-微信  2-支付宝 3-银联-支付宝  4-银联-微信 
$column_row["unipay_status:IN"] = array(1,2,3,4,5); // 支付银联使用的分账方式


//$column_row  =  array();
//$column_row["order_id"] = "DD-20200926-0005";




$sort = array();
//$sort["order_finished_time"] ="ASC" ;
$sort["ylrecordtime"] ="ASC" ;

// 一次处理 1000
$page = 1  ;
$rows = 100 ; 
$order_rows  = $Order_InfoModel->getLists($column_row, $sort, $page, $rows);
$Unipay_RecordModel->sql->startTransactionDb();

$flag = true ;
$actorders = array(); // 处理的订单ID
foreach($order_rows['items'] as $k=>$v){
  
   $order_id = $v["order_id"] ; // 订单号
   $billNo  = $v["billno"] ;  // 银联的商户单号
   $payment_type = $v["payment_type"] ; // 支付方式
   $unipaytype = $v["unipaytype"] ; // 银联的支付方式
   $store_id = $v["store_id"] ; // 店铺的id号
   $unpayinfo = $v["unpayinfo"] ; // 银联的分账信息
   $buyer_user_id =  $v["buyer_user_id"] ;// 买家的
   $actorders[] = $order_id ;


    // 根据订单号验证一下，书否已经存在，如果存在就不处理了 
  $where = array();
  $where["order_id"] =   $order_id ;
  $recordInfo = $Unipay_RecordModel -> find($where);
  if($recordInfo){
    // 如果存在就就不处理了
     continue ;
  }

   // 验证数据信息
    if($billNo  && $unipaytype && $unipaytype != 'null'){
     // 商户号和支付方式必须要有，否则不处理了，过滤掉
    }else{
        $fildrow = array();
        $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
        $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
        $flag  = $flag  && $flag1 ;
        // 没有着支付数据就不处理，信息不全
        continue ;
    }
    $mid = isset($unpayinfo["mid"]) ? $unpayinfo["mid"] : ""  ; // 商户的ID  支付的时候传的
    $platMid = isset($unpayinfo["platMid"]) ? $unpayinfo["platMid"] : ""   ; // 平台商户号 支付的时候传的

  
   


   // 查询交易的店铺的信息
   $where = array();
   $where["store_id"] = $store_id ;
   $storeInfo = $Store_BaseModel -> findOne($where);
  
   $seller_id =  $storeInfo["user_id"] ;
   $platcommionm = 0 ; // 平台的分类佣金
   $allcommionm = 0 ; // 所有分出去的分账金额总和
   // 订单的信息表
   $where = array();
   $where["order_id"] = $order_id ;
   $orderBaseInfo = $Order_BaseModel -> findOne($where);
   // 订单的总额
   $order_amount = $orderBaseInfo["order_payment_amount"] ;


   // 获取退款的订单的钱 
   // 必须是退款完成的钱
   // 3120  RETURN_PROCESS_RECEIPT_CONFIRMATION
   // const RETURN_PROCESS_REFUND               = 3115; //退款确认0ReturnReturn
   // $order_id = "DD-20200708-0031";
   $where = array();
   $where["order_id"] = $order_id ;
   $returnList = $Order_ReturnModel -> find($where);
   $order_return_amount  = 0 ; // 退款完成的钱
   $canuser = array(StateCode::RETURN_PROCESS_CANCEL);  // 取消的退单 ，可以结算
   if($returnList){
      foreach($returnList as $k=>$v){
        
        if(!in_array($v["return_state_id"],$canuser)){
            $order_return_amount += $v["return_refund_amount"] ;
        }
      } 
   }
   // 应该分账的比例 
   $scale = ($order_amount -  $order_return_amount)/$order_amount ;
   if($scale>=0){

   }else{
      // 异常的单子下次再处理
      continue ;
   }


   if($accounttype == "1"){
      // 异步分账
      
          // 验证数据信息
         if($unpayinfo){
         }else{
          $fildrow = array();
          $fildrow["ylrecordtime"] = time() ; // 更新一下处理时间
          $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
          $flag  = $flag  && $flag1 ;
          // 没有着支付数据就不处理，信息不全
          continue ;
         }

      $order_commission_fee = 0 ;
      $order_item_amount = 0 ; // 商品的钱
      $where = array();
      $where["order_id"] = $order_id ;
      $orderDataBaseInfo = $Order_DataModel -> find($where);
      foreach($orderDataBaseInfo as $kk=>$vv){         
         $order_commission_fee += $vv["order_commission_fee"] ;
         $order_item_amount += $vv["order_item_amount"] ;
      }
      $platcommionm = $order_commission_fee*$scale  ; // 平台得到的佣金
       // 分账汇总
      $allcommionm  += $order_commission_fee ;
         

   }

   if($accounttype == "2"){
       // 资管分账的
       // 平台的佣金
      $order_commission_fee = 0 ;
      $order_item_amount = 0 ; // 商品的钱
      $where = array();
      $where["order_id"] = $order_id ;
      $orderDataBaseInfo = $Order_DataModel -> find($where);
      foreach($orderDataBaseInfo as $kk=>$vv){         
         $order_commission_fee += $vv["order_commission_fee"] ;
         $order_item_amount += $vv["order_item_amount"] ;
      }
      $platcommionm = $order_commission_fee*$scale  ; // 平台得到的佣金
      // 分账汇总
      $allcommionm  += $order_commission_fee ;
   }
   
   

  // 查询供货商的的信息
  
  $where = array();
  $where["order_source_id"] = $order_id ;
  $fxOrderList = $Order_InfoModel -> find($where);


  foreach($fxOrderList as $kkkk=>$vvvv){
       
       $fxorderid = $vvvv["order_id"] ;
       $fxstore_id = $vvvv["store_id"] ;
       $where = array();
       $where["order_id"] = $fxorderid ;
       $fxOrderBase = $Order_BaseModel -> findOne($where);
       $fxorder_payment_amount = $fxOrderBase["order_payment_amount"]*$scale;
       // 分账汇总
       $allcommionm  +=  $fxOrderBase["order_payment_amount"] ;

       $where = array();
       $where["store_id"] = $fxstore_id ;
       $fxStoreInfo = $Store_BaseModel -> findOne($where);
       $fxuser_id = $fxStoreInfo["user_id"];
       if($fxOrderBase && $fxStoreInfo){
           // 记录供货商的货款分账款
           $record = array();
           $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
           $record["store_amount"] =   $fxorder_payment_amount  ; // 到的钱 单位是元
           $record["createtime"] =  time() ; // 创建时间
           $record["uptime"] =  time() ; // 更新时间
           if($record["store_amount"] >0){
              $record["status"] = "1" ; // 状态1 待处理
           }else{
              $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
           }
          
           $record["billNo"] =  $billNo ; // 银联支付的单号信息
           $record["user_id"] =  $fxuser_id  ; // 0 表示给平台分账的佣金
           $record["useraccouynt"] =  ""  ;
           $record["payment_type"] =  $payment_type ;
           $record["unipaytype"] =  $unipaytype ;   // 支付方式
           $record["order_amount"] =  $order_amount ;// 订单金额
           $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
           $record["store_id"] = $store_id ;
           $record["accounttype"] = $accounttype ; // 分账的方式
           $record["recordtype"] = 2 ;  // 1 分账 2 划付 3 代付
           $record["mid"] =  $mid ;
           $record["platMid"] =  $platMid ;
           $flag1 = $Unipay_RecordModel -> add($record);
           $flag  = $flag  && $flag1 ;

        }



  }
  

  // 关于三级分销的功能的佣金
  // 佣金都是从平台的分类佣金中获取的
  // start
  $where  = array();
  $where["order_id"] = $order_id ;
  $listdistribu = $Distribution_UserOrderModel -> find($where);
  foreach($listdistribu as $disk=>$disv){
           
           // 三级分销的佣金
           $discommon = $disv["uo_buy_commission"] + $disv["uo_directseller_commission"] ;
           $disuserid = $disv["user_id"] ;
           $record = array();
           $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
           $record["store_amount"] =   $discommon * $scale  ; // 到的钱 单位是元
           $record["createtime"] =  time() ; // 创建时间
           $record["uptime"] =  time() ; // 更新时间
           if($record["store_amount"] >0){
              $record["status"] = "1" ; // 状态1 待处理
           }else{
              $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
           }
           $record["billNo"] =  $billNo ; // 银联支付的单号信息
           $record["user_id"] =  $disuserid  ; // 0 表示给平台分账的佣金
           $record["useraccouynt"] =  ""  ;
           $record["payment_type"] =  $payment_type ;
           $record["unipaytype"] =  $unipaytype ;   // 支付方式
           $record["order_amount"] =  $order_amount ;// 订单金额
           $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
           $record["store_id"] = $store_id ;
           $record["accounttype"] = $accounttype ; // 分账的方式
           $record["recordtype"] = 3 ; // 3 代付的功能
           $record["mid"] =  $mid ;
           $record["platMid"] =  $platMid ;
           $flag1 = $Unipay_RecordModel -> add($record);
           $flag  = $flag  && $flag1 ;
           
  }


   // 1 平台分账的钱
   $record = array();
   $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
   $record["store_amount"] =   $platcommionm   ; // 平台分到的钱 单位是元
   $record["createtime"] =  time() ; // 创建时间
   $record["uptime"] =  time() ; // 更新时间
   if($record["store_amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
   $record["billNo"] =  $billNo ; // 银联支付的单号信息
   $record["user_id"] =  0  ; // 0 表示给平台分账的佣金
   $record["useraccouynt"] =  "admin"  ;
   $record["payment_type"] =  $payment_type ;
   $record["unipaytype"] =  $unipaytype ;   // 支付方式
   $record["order_amount"] =  $order_amount ;// 订单金额
   $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
   $record["store_id"] = $store_id ;
   $record["accounttype"] = $accounttype ; // 分账的方式
   $record["recordtype"] = 1 ;
   $record["mid"] =  $mid ;
   $record["platMid"] =  $platMid ;

   
   $flag1 = $Unipay_RecordModel -> add($record);
   $flag  = $flag  && $flag1 ;


   
   // 给店铺划付的划款
   // 如果负数的钱咋办
   $store_amount =  $order_amount - $allcommionm  ;

   $record = array();
   $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
   $record["store_amount"] =  $store_amount * $scale ; // 单位是元
   $record["createtime"] =  time() ; // 创建时间
   $record["uptime"] =  time() ; // 更新时间
   if($record["store_amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
   $record["billNo"] =  $billNo ; // 银联支付的单号信息
   $record["user_id"] =  $seller_id  ;
   $record["useraccouynt"] =  ""  ;
   $record["payment_type"] =  $payment_type ;
   $record["unipaytype"] =  $unipaytype ;   // 支付方式
   $record["order_amount"] =  $order_amount ;// 订单金额
   $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
   $record["store_id"] = $store_id ;
   $record["accounttype"] = $accounttype ; // 分账的方式
   $record["recordtype"] = "2" ; // 商家划付
   $record["mid"] =  $mid ;
   $record["platMid"] =  $platMid ;



  $flag1 = $Unipay_RecordModel -> add($record);
  $flag  = $flag  && $flag1 ;


  
    // 更新 ，表示处理过了，就不要处理了
  $fildrow = array();
  $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
  $fildrow["ylrecordtime"] = time() ;
  $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
  $flag  = $flag  && $flag1 ;
}



if($flag && $Unipay_RecordModel->sql->commitDb())
{
            
}
else
{
  $Unipay_RecordModel->sql->rollBackDb();
}

// 更新一下处理的时间信
foreach($actorders as $k=>$v){
  $fildrow = array();
  $fildrow["ylrecordtime"] = time() ;
  $flag1 = $Order_InfoModel -> edit($v,$fildrow) ;

}



//////////////////////////////////////////////////////////////////////////////////////////////////////////////

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);

if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}


// 作用：
// 1：生成报文文件
// 通过sftp 发送文件

// Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpSend();
///////////////////////////////////////////////////////////


// 执行划付任务的计划任务

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);

if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}


// 作用：
// 1：生成报文文件
// 通过sftp 发送文件

// Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpTranSend();

////////////////////////////////////////////////

// 执行划付任务的计划任务

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);

if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}


// 作用：
// 1：生成报文文件
// 通过sftp 发送文件

// Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpRepaySend();

/////////////////////////////////////////////////////////////



$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);
if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}




// 作用
// 1：sftp读取结果文件，并且保存在本地服务器上
// 2：更新记录状态结果
// Zero_Log::log(__FILE__, 'crontab');
//ini_set("display_errors", "On"); 
 //       error_reporting(E_ALL | E_STRICT);

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpReceive();
//////////////////////////////////////////////////////////////////////
///


// 执行划付任务的计划任务

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);
if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2" ){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}




// 作用
// 1：sftp读取结果文件，并且保存在本地服务器上
// 2：更新记录状态结果
// Zero_Log::log(__FILE__, 'crontab');
//ini_set("display_errors", "On"); 
 //       error_reporting(E_ALL | E_STRICT);

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpTranReceive();
////////////////////////////////////////////////


// 执行划付任务的计划任务

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);

if($plamptAccount){
}else{
    return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}


// 作用：
// 1：生成报文文件
// 通过sftp 发送文件

// Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpRepayReceive();








    }


public function curl_get($url){
 
    $header = array(
       'Accept: application/json',
    );
    $curl = curl_init();
    //设置抓取的url
    curl_setopt($curl, CURLOPT_URL, $url);
    //设置头文件的信息作为数据流输出
    curl_setopt($curl, CURLOPT_HEADER, 0);
    // 超时设置,以秒为单位
    curl_setopt($curl, CURLOPT_TIMEOUT, 1);

    // 超时设置，以毫秒为单位
    // curl_setopt($curl, CURLOPT_TIMEOUT_MS, 500);
    // 设置请求头
    curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
    //设置获取的信息以文件流的形式返回，而不是直接输出。
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    //执行命令
    $data = curl_exec($curl);

    curl_close($curl);
}


 public function curl_post($url , $data=array()){

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
        // POST数据
        curl_setopt($ch, CURLOPT_POST, 1);
        // 把post的变量加上
        $data = http_build_query($data); 
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }



     /**
     *  删除记录信息
     * @return [type] [description]
     */
    public function delRerods()
    {
        
        $id =  i('id') ;
        if($id){

        }else{
            $msg = __('信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Unipay_RecordModel = new Unipay_RecordModel();

        
        $id= i('id') ;
       
        $flag = true ;
        if ($flag  !== false)
        {
                $msg = __('操作成功');
                $status = 200;
        }
        else
        {
                $msg = __('操作失败');
                $status = 250;
        }
      
        
        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }


    
    /**
     * 查询记录的详情信息
     * @return [type] [description]
     */
    public function recordTradeDetaill()
    {
        
        $id =  i('id') ;
        if($id){

        }else{
            $msg = __('信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Unipay_RecordModel = new Unipay_RecordModel();
        $Store_BaseModel = new Store_BaseModel();

        $where = array();
        $where["id"] = $id ;

        $recordInfo = $Unipay_RecordModel -> findOne($where);
        if($recordInfo){
            $recordInfo["createtimestr"] = date("Y-m-d H:i:s",$recordInfo["createtime"]);
            $recordInfo["uptimestr"] = date("Y-m-d H:i:s",$recordInfo["uptime"]);
            
            $unipayappaliystr= "";
            if($recordInfo["unipaytype"] == "unipay"){
              $unipayappaliystr = "扫码支付";
            }
            if($recordInfo["unipaytype"] == "unipayh5"){
              $unipayappaliystr = "云闪付H5";
            }
            if($recordInfo["unipaytype"] == "unipaywxxcx"){
              $unipayappaliystr = "微信小程序";
            }
            if($recordInfo["unipaytype"] == "unipayapp"){
              $unipayappaliystr = "云闪付APP";
            }
            if($recordInfo["unipaytype"] == "unipayappaliy"){
              $unipayappaliystr = "支付宝APP";
            }
            if($recordInfo["unipaytype"] == "unipayappwx"){
              $unipayappaliystr = "微信APP";
            }
            if($recordInfo["unipaytype"] == "unipaycommon"){
              $unipayappaliystr = "公众号";
            }
            if($recordInfo["unipaytype"] == "unipayh5alipay"){
              $unipayappaliystr = "支付宝H5";
            }
            if($recordInfo["unipaytype"] == "unipayh5wx"){
              $unipayappaliystr = "微信H5";
            }

            $recordInfo["unipaytypestr"] =  $unipayappaliystr ;

            if($recordInfo["payment_type"] == 3){
                 $recordInfo["payment_typestr"] =  "银联" ;
            }

            $sftpLocalStatus = array();
            $sftpLocalStatus[1] = "待处理" ;
            $sftpLocalStatus[2] = "已经存在" ;
            $sftpLocalStatus[3] = "上传成功" ;

            $recordInfo["sftpLocalStatusstr"] = $sftpLocalStatus[$recordInfo["sftpLocalStatus"]] ;


            $sftpRemoteStatus = array();
            $sftpRemoteStatus[1] = "待处理" ;
            $sftpRemoteStatus[2] = "下载成功" ;

            $recordInfo["sftpRemoteStatusstr"] = $sftpLocalStatus[$recordInfo["sftpRemoteStatus"]] ;

            $accounttypestr = "" ;
            if($recordInfo["accounttype"] == 1){
              $accounttypestr = "银联异步分账" ;
            }
            if($recordInfo["accounttype"] == 2){
              $accounttypestr = "银联资管分账" ;
            }
         
            if($recordInfo["accounttype"] == 3){
              $accounttypestr = "银联资管划付" ;
            }

            $recordInfo["accounttypestr"] = $accounttypestr ;


            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";

            $recordInfo["statusstr"] = $status[$recordInfo["status"]] ;



             // 划付状态
            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";
            $recordInfo["transtatusstr"] = $status[$recordInfo["transtatus"]] ;
            
            // 店铺信息
           $where = array();
           $where["store_id"] = $recordInfo["store_id"] ;
           $storeInfo = $Store_BaseModel -> findOne($where);
           $recordInfo["storename"] = $storeInfo["store_name"] ;


            $sftpTranLocalStatus = array();
            $sftpTranLocalStatus[1] = "待处理" ;
            $sftpTranLocalStatus[2] = "已经存在" ;
            $sftpTranLocalStatus[3] = "上传成功" ;
            $recordInfo["sftpTranLocalStatusstr"] = $sftpTranLocalStatus[$recordInfo["sftpTranLocalStatus"]] ;

            $sftpTranRemoteStatus = array();
            $sftpTranRemoteStatus[1] = "待处理" ;
            $sftpTranRemoteStatus[2] = "下载成功" ;
            $sftpTranRemoteStatus[3] = "解析完成" ;
            $recordInfo["sftpTranRemoteStatusstr"] = $sftpTranRemoteStatus[$recordInfo["sftpTranRemoteStatus"]] ;

           // 记录类型
           $recordtypestr = "";
           $recordtypearray = array();
           $recordtypearray[1] = "分账";
           $recordtypearray[2] = "划付";
           $recordtypearray[3] = "代付";
           $recordInfo["recordtypestr"] = $recordtypearray[$recordInfo["recordtype"]] ;







        }



        


        
        $data = array();
        if($recordInfo){
           $data = $recordInfo ;
           $msg = __('操作成功');
           $status = 200;


        }else{

            $msg = __('操作失败');
            $status = 250;
        }

      
        $this->render('user', $data, $msg, $status);
    }
    
    /**
     * 添加编辑信息
     * @return [type] [description]
     */
    public function  getSeparateConfig(){

        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        // 获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
       
        $accounttype  = 0 ;
        if($plamptAccount){
           $accounttype  =  $plamptAccount["accounttype"] ;
        }

        $data = array();
        $data["accounttype"] = $accounttype ;
        $msg = __('操作成功');
        $status = 200;
        $this->render('user', $data, $msg, $status);

    }





     /**
     * 分账明细的id
     * 
     * @access public
     */
    public function recordFileItemLists()
    {
        


        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

         $sort = array();

        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $Unipay_SftpFileItemsModel = new Unipay_SftpFileItemsModel();
        $where = array();



        if(s("id")){
              $where["id"] = s("id") ;
        }
       
        if(s("sfiletype")){
              $where["sfiletype"] = s("sfiletype") ;
        }
        if(s("fileid")){
              $where["fileid"] = s("fileid") ;
        }
        if(s("recordid")){
              $where["recordid"] = s("recordid") ;
        }

        $res05 =  s("res05") ;
        if($res05){
              $where["res05"] = $res05 - 1 ;
        }


        $sort["uptime"] = "DESC" ;
        $data = $Unipay_SftpFileItemsModel ->getLists($where, $sort, $page, $rows);
        foreach($data["items"] as $k=>$v){
            
            $data["items"][$k]["uptime"] = date("Y-m-d H:i:s",$v["uptime"]);

          
            // 文件类型
            $sfiletype = array();
            $sfiletype[1] = "分账";
            $sfiletype[2] = "划付";
            $sfiletype[3] = "代付";
            $data["items"][$k]["sfiletype"] = $sfiletype[$v["sfiletype"]];

           
           $status = array();
           $status[0] = "失败";
           $status[1] = "成功";
           $status[2] = "部分成功";
           $status[3] = "处理中";
           $data["items"][$k]["res05"] =  $status[$v["res05"]] ;



        }

        $this->render('pay', $data);
    }





    // 店铺添加或修改银联的分账账号信息
    public function sellerEditOrAdd()
    {
        
        $store_id = Zero_Perm::getStoreId();
        if($store_id){

        }else{
            $msg = __('请先登录账号信息');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号

        
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if(!$plamptAccount){
            $msg = __('分账功能未开启');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
       }
       $accounttype  =  $plamptAccount["accounttype"] ;
       if($accounttype >0){

       }else{
            $msg = __('分账功能未开启');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
       }


       
        $actype = "1"; // 账号类型 1 普通的 2 店铺 3 供应商的
        // 查询店铺信息
        $where = array();
        $where["store_id"] = $store_id ;
        $storeInfo = $Store_BaseModel -> findOne($where);

        $store_type = ""; // 店铺类型 1001-卖家店铺; 1002-供应商店铺
        if($storeInfo){
            $store_id = $storeInfo["store_id"] ;
            $store_type = $storeInfo["store_type"] ;
        }
        if($store_type == "1001"){
           $actype = "2";
        }elseif($store_type == "1002"){
           $actype = "3";
        }

        
        $user_id = $storeInfo["user_id"] ;

        $where = array();
        $where["user_id"] = $user_id ;
        $userBseInfo = $User_BaseModel -> findOne($where);
        $user_account = $userBseInfo["user_account"] ;



        $mid = s('mid') ;
        $companycode = s('companycode') ; // 公司的账号
        $banknum = s('banknum') ;
        $backname = s('backname') ;
        $bankcode = s('bankcode') ;
        $bankusername = s('bankusername') ;
        $type = s('type') ;
        if($type > 0 ){
        }else{
            $msg = __('类型不能为空');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $where = array();
        $where["store_id"] =  $store_id   ;
        $sellerAccount = $Separate_AccountModel->findOne($where); 



        $data = array();
        $data['type']     =  $type         ; // ID
        $data['store_id'] = $store_id   ; // 支付接口配置信息(JSON)
        $data['status']  = 3      ; // 类型(LIST):both-全终端使用;wap-移动端;pc-PC端
        $data['uptime'] = date("Y-m-d H:i:s")     ; // 微信中是否可以使用(LIST):1-启用; 0-禁用
        $data['accounttype'] = $accounttype     ; 
        $data['actype'] = $actype     ; // 账号类型
        $data['companycode'] = $companycode     ;
        $data['mid'] = $mid     ;
        $data['banknum']        = $banknum            ; // 支付方式(LIST):1302-在线支付【站内支付余额充值卡白条】;1305-线下支付
        $data['backname']  =  $backname      ; // 排序:数字越小排序越靠前
        $data['bankusername'] = $bankusername    ;
        $data['bankcode'] = $bankcode    ;
        $data['user_id'] = $user_id   ;
        $data['username'] = $user_account   ;

        if($sellerAccount){
           $flag =  $Separate_AccountModel->editBase($sellerAccount["id"], $data);
        }else{
            $flag = $Separate_AccountModel->addBase($data);
        }
     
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
       

        $this->render('user', $data, $msg, $status);
    }

    // 查询店铺的账号信息
    public function getAccountsStore(){
         
        $store_id = Zero_Perm::getStoreId();
        if($store_id){

        }else{
            $msg = __('请先登录账号信息');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Separate_AccountModel = new Separate_AccountModel();
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号

        

        $where = array();
        $where["store_id"] =  $store_id   ;
        $sellerAccount = $Separate_AccountModel->findOne($where); 
        if($sellerAccount){

        }else{
            $msg = __('账号信息不存在');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        
        
        // 状态信息
        $statustxt = "" ;
        $statust = array();
        $statust[1] = "启用" ;
        $statust[2] = "禁用" ;
        $statust[3] = "待审核，请耐心等待" ;
        $sellerAccount["statustxt"] =  $statust[$sellerAccount["status"]] ;


        $data = array();
        $data["sellerAccount"] =  $sellerAccount ;
        $msg = __('操作成功');
        $status = 200;

       

        $this->render('user', $data, $msg, $status);

    }




   

   /**
     * 分账记录日志信息 - 商家查看
     * 
     * @access public
     */
    public function recordSelerLists()
    {
        


        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
         $sort = array();

        $User_BaseModel = new User_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $Unipay_RecordModel = new Unipay_RecordModel();
        $where = array();


        $store_id = Zero_Perm::getStoreId();
        if($store_id){

        }else{
            $msg = __('请先登录账号信息');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        
       
        // 商家查看自己化付的金额
        $filrrow = array();
        $filrrow["store_id"] = $store_id   ;
        $storeInfos = $Store_BaseModel ->findOne($filrrow);
        $user_id = $storeInfos["user_id"] ;
        $where["user_id"] =   $user_id   ; 
        

         if(s("orderid")){
             $where["order_id:LIKE"] = "%".s("orderid")."%" ;
         }

         if(s("status")){

             $where["status"] = s("status") ;
         }

          if(s("recordtype")){
             $where["recordtype"] = s("recordtype") ;
         }
       
        $sort["uptime"] = "DESC" ;
        $data = $Unipay_RecordModel ->getLists($where, $sort, $page, $rows);
        foreach($data["items"] as $k=>$v){
           


           $data["items"][$k]["createtimestr"] = date("Y-m-d H:i:s",$v["createtime"]);
           $data["items"][$k]["uptimestr"] = date("Y-m-d H:i:s",$v["uptime"]);
            
            $unipayappaliystr= "";
            if($v["unipaytype"] == "unipay"){
              $unipayappaliystr = "扫码支付";
            }
            if($v["unipaytype"] == "unipayh5"){
              $unipayappaliystr = "云闪付H5";
            }
            if($v["unipaytype"] == "unipaywxxcx"){
              $unipayappaliystr = "微信小程序";
            }
            if($v["unipaytype"] == "unipayapp"){
              $unipayappaliystr = "云闪付APP";
            }
            if($v["unipaytype"] == "unipayappaliy"){
              $unipayappaliystr = "支付宝APP";
            }
            if($v["unipaytype"] == "unipayappwx"){
              $unipayappaliystr = "微信APP";
            }
            if($v["unipaytype"] == "unipaycommon"){
              $unipayappaliystr = "公众号";
            }
            if($v["unipaytype"] == "unipayh5alipay"){
              $unipayappaliystr = "支付宝H5";
            }
            if($v["unipaytype"] == "unipayh5wx"){
              $unipayappaliystr = "微信H5";
            }

             $data["items"][$k]["unipaytypestr"] =  $unipayappaliystr ;

            if($v["payment_type"] == 3){
                $data["items"][$k]["payment_typestr"] =  "银联" ;
            }

            $sftpLocalStatus = array();
            $sftpLocalStatus[1] = "待处理" ;
            $sftpLocalStatus[2] = "已经存在" ;
            $sftpLocalStatus[3] = "上传成功" ;

             $data["items"][$k]["sftpLocalStatusstr"] = $sftpLocalStatus[$v["sftpLocalStatus"]] ;


            $sftpRemoteStatus = array();
            $sftpRemoteStatus[1] = "待处理" ;
            $sftpRemoteStatus[2] = "下载成功" ;

             $data["items"][$k]["sftpRemoteStatusstr"] = $sftpLocalStatus[$v["sftpRemoteStatus"]] ;

            $accounttypestr = "" ;
            if($v["accounttype"] == 1){
              $accounttypestr = "银联异步分账" ;
            }
            if($v["accounttype"] == 2){
              $accounttypestr = "银联资管分账" ;
            }
         
            if($v["accounttype"] == 3){
              $accounttypestr = "银联资管划付" ;
            }

            $data["items"][$k]["accounttypestr"] = $accounttypestr ;

            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";
            $status[4] = "关闭";
            $data["items"][$k]["statusstr"] = $status[$v["status"]] ;


            // 划付状态
            $status = array();
            $status[1] = "待处理";
            $status[2] = "成功";
            $status[3] = "失败";
            $data["items"][$k]["transtatusstr"] = $status[$v["transtatus"]] ;
            
            // 店铺信息
           $where = array();
           $where["store_id"] = $v["store_id"] ;
           $storeInfo = $Store_BaseModel -> findOne($where);
           $data["items"][$k]["storename"] = $storeInfo["store_name"] ;




           $recordtypestr = "";
           $recordtypearray = array();
           $recordtypearray[1] = "分账";
           $recordtypearray[2] = "划付";
           $recordtypearray[3] = "代付";
           $data["items"][$k]["recordtypestr"] = $recordtypearray[$v["recordtype"]] ;

           if($v["user_id"] >0 && empty($v["useraccouynt"])){
               $where = array();
               $where["user_id"] = $v["user_id"] ;
               $usrInfos = $User_BaseModel -> findOne($where);
               $firow = array();
               $firow["useraccouynt"] = $usrInfos["user_account"] ;
               $Unipay_RecordModel ->edit($v["id"],$firow);
               $data["items"][$k]["useraccouynt"]  =  $usrInfos["user_account"] ; 
           }






        }

        $this->render('pay', $data);
    }

    
    // 待处理的订单数据
    public function staticHandleNums(){

        
        $column_row  =  array();
        // 完成时间跨度一天再结算
        // 清算时间，完成之后，清算之后再结算
        //  T + 1 日分账
        $daty = 1 ;
        $settime = time() - $daty*24*60*60 ;
        $settime = date("Y-m-d H:i:s",$settime) ;
        $column_row["order_finished_time:<"] = $settime ; 

        $column_row["order_state_id"] =  StateCode::ORDER_STATE_FINISH ; //  "2060";
        $column_row["order_is_paid"] =  StateCode::ORDER_PAID_STATE_YES ; //  已经付款的;
        $column_row["unipayact"] = "1"; // 银联没有处理过的
        $column_row["payment_type:IN"] = array(3,4);  // 选择银联支付的   // 1-微信  2-支付宝 3-银联-支付宝  4-银联-微信 
        $column_row["unipay_status:IN"] = array(1,2,3,4,5); // 支付银联使用的分账方式

     
        $Order_InfoModel = new Order_InfoModel();
        $numsOrder = $Order_InfoModel ->getNum($column_row);



         // 没成功的都是待处理的
        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["sftpLocalStatus"] = "1" ;  // 这个很重要，已经生成文件的就不在查询处理了，防止重复分账
       // 失败的管理后台手动处理
        $column_row["accounttype"] = "2" ;  // 资管分账
        $column_row["actnum:<"]  = 100 ;  // 超过十次就不处理了
        $Unipay_RecordModel = new Unipay_RecordModel();
        $numsRocord = $Unipay_RecordModel ->getNum($column_row);


        $column_row = array();
        $column_row["status"] = "2" ; // 2 读取发送成功的文件
        $Unipay_SftpFileModel = new Unipay_SftpFileModel();
        $numsFile = $Unipay_SftpFileModel ->getNum($column_row);

    

        $data = array();
        $data["numsOrder"] =  $numsOrder ;
        $data["numsRocord"] =  $numsRocord ;
        $data["numsFile"] =  $numsFile ;
        $msg = __('查询数据信息');
        $status = 200;
        $this->render('user', $data, $msg, $status);

    }
    

    




    

    
   

}
