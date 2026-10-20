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
class Api_Baitiao_AssountCtl extends Zero_Api_ConfigController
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
        $sort["id"] = "DESC";
        $sort["create_time"] = "DESC";

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = array();
        
        if(s("username")){
          $where["user_account:LIKE"] = "%".s("username")."%" ;
        }

        if(s("status") == "1"){
          $where["status"] = 0;
        }
        if(s("status") == "2"){
          $where["status"] = 1;
        }
        if(s("status") == "3"){
          $where["status"] = 2;
        }
         if(s("status") == "4"){
          $where["status"] = 3;
        }

		$data = $Baitiao_UserresourceModel ->getLists($where, $sort, $page, $rows);
        $this->render('pay', $data);
    }

    // 还款记录信息

    public function baireturnlist()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 100); //每页记录条数
        $sort = grid_sort();
        $sort = array();
        $sort["id"] = "DESC" ;
        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $where = array();

        if(s("username")){
            $where["username:LIKE"] = "%".s("username")."%" ;
        }

        if(s("status") == "1"){
            $where["status"] = 1;
        }
        if(s("status") == "2"){
            $where["status"] = 2;
        }

        if(s("status") == "3"){
            $where["verifystatus"] = 1;
        }
        if(s("status") == "4"){
            $where["verifystatus"] = 2;
        }
        if(s("status") == "5"){
            $where["verifystatus"] = 3;
        }

        $data = $Baitiao_RepayrecordModel ->getLists($where, $sort, $page, $rows);
        $this->render('pay', $data);
    }

    // 账单交易记录
    public function billList()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();
        $where = array();

        if(s("username")){
            $where["username:LIKE"] = "%".s("username")."%" ;
        }

        if(s("status") == "1"){
            $where["status"] = 1;
        }
        if(s("status") == "2"){
            $where["status"] = 2;
        }


        $data = $Baitiao_ConsumerecordModel ->getLists($where, $sort, $page, $rows);
        $this->render('pay', $data);
    }


    // 审核 verify
    public function verify()
    {

        $id= i('editid') ;
        if($id){

        }else{
            $msg = __('数据信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = array();
        $where["id"] = $id;
        $row = $Baitiao_UserresourceModel->findOne($where);
        if($row){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $status = s('status') ;//
        $notes = s('notes') ;//
        $data = array();
        $data['status']     =  $status         ; // ID
        $data['notes'] = $notes   ; //
        $flag =  $Baitiao_UserresourceModel->editBase($id, $data);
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
        $data["statuslabel"] = Baitiao_UserresourceModel::statusLabel($namestatus);
        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }


    
    /**
     * 删除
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

        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where = array();
        $where["id"] = $id ;
        $row = $Baitiao_UserresourceModel->findOne($where);
        if ($row)
        {
                $flag = $Baitiao_UserresourceModel  ->remove($id);
        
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

    // repaysremove 删除还款记录信息
    public function repaysremove()
    {
        $id = id('id'); //ID
        if($id){
        }else{
            $msg = __('操作失败');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $where = array();
        $where["id"] = $id ;
        $row = $Baitiao_RepayrecordModel->findOne($where);
        if ($row)
        {
            $flag = $Baitiao_RepayrecordModel  ->remove($id);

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
     * 修改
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
        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();


        $where = array();
        $where["id"] = $id;
        $row = $Baitiao_UserresourceModel->findOne($where);
        if($row){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $cashlimit = s('cashlimit') ;
        $canuselimit = s('canuselimit') ; //
        $period = s('period') ;
        $rates = s('rates') ;
        $status = s('status') ;
        $notes = s('notes') ;


        // 验证一下数据信
        if(!is_numeric($cashlimit)){
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($cashlimit>=0){

        }else{
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        if(!is_numeric($canuselimit)){
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($canuselimit >=0){

        }else{
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        if(!is_numeric($period)){
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($period >0){

        }else{
            $msg = __('周期需要大于0');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if(!is_numeric($rates)){
            $msg = __('数据格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        if($rates >=0 && $rates <=100){

        }else{
            $msg = __('利率格式错误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }

        $curcashlimit =  $row["cashlimit"] ; // 用户总额度
        $avaiablelimit =  $row["avaiablelimit"] ;
        $usedlimit =  $row["usedlimit"] ; // 已经使用额度

        if($cashlimit >= $usedlimit){

        }else{
            $msg = __('用户额度需要大于已用额度');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }




        $data = array();
        $data['cashlimit']     =  $cashlimit         ; // ID
        $data['canuselimit'] = $canuselimit   ; //
        $data['period']  = $period      ; //
        $data['rates'] = $rates     ;
        $data['status'] = $status     ; // 账号类型
        $data['notes'] = $notes     ; // 备注

        $flag =  $Baitiao_UserresourceModel->editBase($id, $data);

        $waiting_payment_amount = $curcashlimit   -  $data['cashlimit'] ;
        if($waiting_payment_amount == 0){

        }else{


        // 添加流水记录
        $Baitiao_RecordModel = new Baitiao_RecordModel();
        $fieldrow = [] ;
        $fieldrow["user_id"] = $row["user_id"]  ;
        $fieldrow["record_total"] = -1 * $waiting_payment_amount  ;
        $fieldrow["current_total"] = $data['cashlimit'] ;
        $fieldrow["record_title"] = "管理员编辑额度"  ;
        $fieldrow["record_desc"] = "管理员编辑额度"  ;
        $fieldrow["record_time"] =date("Y-m-d H:i:s")  ;
        $fieldrow["type_id"] = "1202" ;
        $flag1 = $Baitiao_RecordModel ->addBase($fieldrow);

        }


        if ($flag !== false)
        {
                $msg = __('操作成功');
                $status = 200;
        }
        else {
            $msg = __('操作失败');
            $status = 250;
        }

        $namestatus = $data["status"];
        $data["statuslabel"] = Baitiao_UserresourceModel::statusLabel($namestatus);
        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }

    // 编辑还款记录信息
    public function editreturn()
    {

        $id= i('editid') ;
        if($id){
        }else{
            $msg = __('数据信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }
        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();


        $where = array();
        $where["id"] = $id;
        $row = $Baitiao_RepayrecordModel->findOne($where);
        if($row){

        }else{
            $msg = __('编辑信息有误');
            $status = 250;
            $data = array();
            return $this->render('user', $data, $msg, $status);
        }


        $verifystatus = s('verifystatus') ;
        $record_desc = s('record_desc') ;
        $record_total = s('record_total') ;

        $user_id = $row["user_id"] ;
        $where = array();
        $where["user_id"] = $user_id;
        $userbaitaoinfo = $Baitiao_UserresourceModel->findOne($where);

        // 开启事务
        $Baitiao_RepayrecordModel->sql->startTransactionDb();
        $flag = true ;

        $data = array();
        $data['record_total'] = $record_total     ;
        $data['verifystatus'] = $verifystatus     ; // 审核状态
        $data['record_desc'] = $record_desc     ;
        if($verifystatus == 2 && $row["status"] != "2"){
            // 如果是已支付的状态，变成已经支付
            $data['paytime'] = date("Y-m-d H:i:s");
            // 变成已经付款
            $data['status'] = 2;
            // 支付成功，更新一下数据信息
            $params = [] ;
            $params["billrecordid"] = $id ;
            $params["billnoid"] = $row["consumeid"]  ;
            $params["baitiaoaccountid"] =  $userbaitaoinfo["id"]  ;
            $params["trade_amount"] =  $record_total   ;


            $flag1 = Baitiao_UserresourceModel::baitiaoHandler($params);
            $flag =  $flag &&  $flag1 ;


        }

        $flag1 =   $Baitiao_RepayrecordModel->editBase($id, $data);

        $flag =  $flag &&  $flag1 ;
        if ($flag && $Baitiao_RepayrecordModel->sql->commitDb())
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else {
            $Baitiao_RepayrecordModel->sql->rollBackDb();
            $msg = __('操作失败');
            $status = 250;
        }

        $namestatus = $data["verifystatus"];
        $data["verifystatuslabel"] = Baitiao_RepayrecordModel::verifyLabel($namestatus);
        $data['id'] = $id    ;
        $this->render('user', $data, $msg, $status);
    }





    


   

}
