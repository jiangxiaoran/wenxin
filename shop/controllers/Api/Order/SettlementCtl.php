<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单结算控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-07, Javi
 * @request string $os_id 结算单编号(年月日店铺ID)
 * @request int $os_start_time 开始日期
 * @request int $os_end_time 结束日期
 * @request float $os_order_amount 订单金额
 * @request float $os_shipping_amount 运费
 * @request float $os_order_return_amount 退单金额
 * @request float $os_commission_amount 佣金金额
 * @request float $os_commission_return_amount 退还佣金
 * @request float $os_store_expense_amount 店铺促销活动费用
 * @request float $os_amount 应结金额
 * @request string $os_datetime 生成结算单日期
 * @request string $os_date 结算单年月份
 * @request int $os_state 状态(ENUM):1-默认已出账;2-店家已确认;3-平台已审核;4-结算完成
 * @request string $os_pay_date 付款日期
 * @request string $os_pay_content 支付备注
 * @request int $store_id 店铺ID
 * @request string $store_name 店铺名
 * @request int $kind_id 结算订单种类(ENUM):1-实物订单;2-虚拟订单
 */
class Api_Order_SettlementCtl extends Api_Controller
{
    /* @var $orderSettlementModel Order_SettlementModel */
    public $orderSettlementModel = null;
    public $orderBaseModel = null;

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

        //$this->orderSettlementModel = new Order_SettlementModel();
        $this->orderSettlementModel = Order_SettlementModel::getInstance();
        
        $this->orderBaseModel = Order_BaseModel::getInstance();

        $this->orderReturnModel = Order_ReturnModel::getInstance();

        $this->model = $this->orderSettlementModel;
    }

    /**
     * 订单结算首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 订单结算管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 订单结算列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $os_id           = request_string('os_id');
        $store_name           = request_string('store_name');
        $start_datetime           = request_string('start_datetime');
        $end_datetime           = request_string('end_datetime');
        $store_name           = request_string('store_name');

        $column_row = array();

        if( $os_state = i('os_state') ){
            $column_row['os_state'] = $os_state;
        }

        if($os_id){
            $column_row['os_id:LIKE'] = "%".$os_id."%";
        }

        if($store_name){
            $column_row['store_name:LIKE'] = "%".$store_name."%";
        }

        if($start_datetime ){
            $column_row['os_datetime:>='] = $start_datetime;
        }
        if($end_datetime ){
            $column_row['os_datetime:<='] = $end_datetime;
        }



        //权限判断
        if( Zero_Api_Controller::getPlantformRole() ){
            if (request_string('store_id'))
            {
                $cond_row['store_id'] =  request_int('store_id');
            }
        } else if( Zero_Perm::getStoreId() ){
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;

        } else if( Zero_Perm::getSubsiteId()){
            //$store_id = Zero_Perm::getSubsiteStore();
            //$column_row['subsite_id'] = $store_id;
            $subsite_id = Zero_Perm::getSubsiteId() ;
            $column_row['subsite_id'] = $subsite_id;
        }


        if($act_os_state = s('act_os_state') ){
           // 待平台审核的结算单信息
            if($act_os_state  == "waitveriy"){
               $column_row["os_state"] = "2" ;
            } 
        }



        $data = $this->orderSettlementModel->getLists($column_row, $sort, $page, $rows);

        foreach($data["items"] as $k=>$v){
            $data["items"][$k]["os_start_time"] = date("Y-m-d H:i:s",$v["os_start_time"]);
            $data["items"][$k]["os_end_time"] = date("Y-m-d H:i:s",$v["os_end_time"]);

            if($v["kind_id"] == "2001"){
                $data["items"][$k]["kindtypename"] = "银商资管";
            }else{
                $data["items"][$k]["kindtypename"] = "商城结算";
            }

        }

         $data["aaaaaa"] = $column_row ;
        $this->render('default', $data);
    }

    /**
     * 读取订单结算详情
     * 
     * @access public
     */
    public function getSettle(){
        $os_id = s('os_id');
        $data = $this->orderSettlementModel->getOne($os_id);
        if($data["os_end_time"]){
            $data["os_end_time"] = date("Y-m-d H:i:s", $data["os_end_time"]);
        }
        if($data["os_start_time"]){
            $data["os_start_time"] = date("Y-m-d H:i:s", $data["os_start_time"]);
        }
        $this->render('default', $data);
    }


    /**
     * 读取订单订单列表
     * 
     * @access public
     */

    public function getOrder()
    {
        $page               = request_int('page', 1);
        $rows               = request_int('rows', 10);
        $order_id           = request_string('order_id');
        $oname              = request_string('sidx');
        $osort              = request_string('sord');
        $os_id              = request_string('os_id');

        $cond_row = array();
        $sort     = array();
        if ($order_id)
        {
            $cond_row['order_id'] = $order_id;
        }
       
        $settle                             = $this->orderSettlementModel->getOne($os_id);
        $os_order_ids = explode(",",$settle["os_order_ids"]);
        if($os_order_ids){

        }else{
            $os_order_ids = [1] ;
        }

        //$cond_row["order_deal_time:>="] = $settle['os_start_time'];
        //$cond_row["order_deal_time:<="] = $settle['os_end_time'];
        $cond_row["order_id"]               = $os_order_ids;
        $cond_row["store_id"]               = $settle['store_id'];
        $cond_row["order_is_settlemented"]  = 1;
        $data                               = array();

        if($start_datetime = s('start_datetime')){
            $cond_row['order_deal_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $cond_row['order_deal_time:<='] = $end_datetime;
        }
        $data = $this->orderBaseModel->getOrderInfoLists($cond_row, $sort, $page, $rows);
        foreach ($data["items"] as $k=>$v){
            if(date("Y-m-d H:i:s",$v["order_deal_time"])){
                $data["items"][$k]["order_deal_time"] = date("Y-m-d H:i:s",$v["order_deal_time"]);
            }
            if(date("Y-m-d H:i:s",$v["order_time"])){
                $data["items"][$k]["order_time"] = date("Y-m-d H:i:s",$v["order_time"]);
            }
        }
        $this->render('default', $data);
    }


    /**
     * 读取订单订单列表
     * 
     * @access public
     */

    public function getReturn()
    {
        $page               = request_int('page', 1);
        $rows               = request_int('rows', 10);
        $order_id           = request_string('order_id');
        $oname              = request_string('sidx');
        $osort              = request_string('sord');
        $os_id              = request_string('os_id');

        $cond_row = array();
        $sort     = array();
        if ($order_id)
        {
            $cond_row['order_id'] = $order_id;
        }

        $settle                              = $this->orderSettlementModel->getOne($os_id);
        $os_return_ids = explode(",",$settle["os_return_ids"]);
        if( $os_return_ids){

        }else{
            $os_return_ids = [] ;
        }
        //$cond_row["return_finish_time:>="]   = $settle['os_start_time'];
        //$cond_row["return_finish_time:<="]   = $settle['os_end_time'];
        $cond_row["store_id"]                = $settle['store_id'];
        $cond_row["return_is_settlemented"]  = 1;
        $cond_row["return_id"]  =  $os_return_ids ;


        $data                                = array();

        if($start_datetime = s('start_datetime')){
            $cond_row['return_finish_time:>='] = max($settle['os_start_time'],$start_datetime);
        }

        if($end_datetime = s('end_datetime')){
            $cond_row['return_finish_time:<='] = min($settle['os_end_time'],$end_datetime);
        }

        $data = $this->orderReturnModel->getLists($cond_row, $sort, $page, $rows);
        $this->render('default', $data);
    }

     /**
     * 商户确认
     * 
     * @access public
     */
    public function confirm(){
        $os_id = s('os_id');
        $os_state = i('os_state');

        $data = [];
        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->orderSettlementModel->get($os_id), 'store_id') &&  $os_state == StateCode::SETTLEMENT_WAIT_OPERATE )
        {   

            $flag = $this->orderSettlementModel->edit($os_id,['os_state'=>StateCode::SETTLEMENT_SELLER_COMFIRMED]);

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
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);

    }

     /**
     * 平台审核
     * 
     * @access public
     */
    public function review(){
        $os_id = s('os_id');
        $os_state = i('os_state');

        $data = [];

        $row = $this->orderSettlementModel->getOne( $os_id );

        if (Zero_Api_Controller::getPlantformRole() && $os_state == StateCode::SETTLEMENT_SELLER_COMFIRMED )
        {   
           
            $flag = $this->orderSettlementModel->edit($os_id,['os_state'=>StateCode::SETTLEMENT_PLATFORM_COMFIRMED]);
           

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
        } else {
            $msg = __('操作失败');
            $status = 250;
        }
        $this->render('default', $data, $msg, $status);

    }

    /**
     * 完成
     * 
     * @access public
     */
    public function finish(){
        $os_id = s('os_id');
        $os_state = i('os_state');

        $data = [];
        $row = $this->orderSettlementModel->getOne( $os_id );

        if($row){

        }else{
            $msg = __('账单不存在');
            $status = 250;
            $data = array();
            return $this->render('default', $data, $msg, $status);
        }
        
        if($row["os_state"] != StateCode::SETTLEMENT_PLATFORM_COMFIRMED){
            
            $msg = __('没有审核，禁止付款');
            $status = 250;
            $data = array();
            return $this->render('default', $data, $msg, $status);
        }

        // 如果开启了银联分账的功能
        // 确认打款只是更新一下结算单的状态为待银联处理
        // 其他的操作不做
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        $accounttype  = 0 ;
        if($plamptAccount["accounttype"] == "2" ){
            $accounttype  = $plamptAccount["accounttype"] ;
        }
        if($accounttype == 2 && $row['kind_id'] == 2001){
            // 更新成处理中 8
            $flag = $this->orderSettlementModel->edit($os_id,['os_state'=>StateCode::SETTLEMENT_STATE_YNLWAIT]);
            $data = [] ;
            $msg = "成功，等待银联处理";
            $status = 200 ;
            $this->render('default', $data, $msg, $status);
            return  true ;
        }
        

        if (Zero_Api_Controller::getPlantformRole())
        {   
           
            $rs_row   = [];
            $this->orderSettlementModel->sql->startTransactionDb();

            $flag = $this->orderSettlementModel->edit($os_id,['os_state'=>StateCode::SETTLEMENT_FINISH,'os_pay_date'=>get_datetime()]);
            check_rs($flag, $rs_row);

            $store_id = $row['store_id'];
            $store_base = Store_BaseModel::getInstance()->getOne( $store_id );

        
            $flag = $this->orderSettlementModel->doSettle( $row['os_amount'],$store_base['user_id'],$row['os_id'] );


            check_rs($flag, $rs_row);
            
            if ( is_ok($rs_row) && $this->orderSettlementModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderSettlementModel->sql->rollBackDb();
                $message = Order_SettlementModel::$message ;
                $msg = __('操作失败'.$message);
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);

    }

    /**
     * 读取订单结算
     * 
     * @access public
     */
    public function get()
    {
        $os_id_row = id('os_id'); //结算单编号(年月日店铺ID)

        $rows = $this->orderSettlementModel->get($os_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 添加订单结算
     *
     * @access public
     */
    public function add()
    {
        $data['os_id']                  = s('os_id')                      ; // 结算单编号(年月日店铺ID)
        $data['os_start_time']          = i('os_start_time')              ; // 开始日期        
        $data['os_end_time']            = i('os_end_time')                ; // 结束日期        
        $data['os_order_amount']        = f('os_order_amount')            ; // 订单金额        
        $data['os_shipping_amount']     = f('os_shipping_amount')         ; // 运费            
        $data['os_order_return_amount'] = f('os_order_return_amount')     ; // 退单金额        
        $data['os_commission_amount']   = f('os_commission_amount')       ; // 佣金金额        
        $data['os_commission_return_amount'] = f('os_commission_return_amount'); // 退还佣金        
        $data['os_store_expense_amount'] = f('os_store_expense_amount')    ; // 店铺促销活动费用
        $data['os_amount']              = f('os_amount')                  ; // 应结金额        
        $data['os_datetime']            = s('os_datetime')                ; // 生成结算单日期  
        $data['os_date']                = s('os_date')                    ; // 结算单年月份    
        $data['os_state']               = i('os_state')                   ; // 状态(ENUM):1-默认已出账;2-店家已确认;3-平台已审核;4-结算完成
        $data['os_pay_date']            = s('os_pay_date')                ; // 付款日期        
        $data['os_pay_content']         = s('os_pay_content')             ; // 支付备注        
        $data['store_id']               = i('store_id')                   ; // 店铺ID          
        $data['store_name']             = s('store_name')                 ; // 店铺名          
        $data['kind_id']                = i('kind_id')                    ; // 结算订单种类(ENUM):1-实物订单;2-虚拟订单

        unset($data['os_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id;

        $os_id = $this->orderSettlementModel->add($data, true);

        if ($os_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['os_id'] = $os_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除订单结算
     *
     * @access public
     */
    public function remove()
    {
        $os_id_row = id('os_id'); //结算单编号(年月日店铺ID)

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderSettlementModel->get($os_id_row), 'user_id'))
        {
            $flag = $this->orderSettlementModel->remove($os_id_row);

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
            $msg = __('操作失败');
            $status = 250;
        }

        $data['os_id'] = $os_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改订单结算
     *
     * @access public
     */
    public function edit()
    {
        $data['os_id']                  = s('os_id')                      ; // 结算单编号(年月日店铺ID)
        $data['os_start_time']          = i('os_start_time')              ; // 开始日期        
        $data['os_end_time']            = i('os_end_time')                ; // 结束日期        
        $data['os_order_amount']        = f('os_order_amount')            ; // 订单金额        
        $data['os_shipping_amount']     = f('os_shipping_amount')         ; // 运费            
        $data['os_order_return_amount'] = f('os_order_return_amount')     ; // 退单金额        
        $data['os_commission_amount']   = f('os_commission_amount')       ; // 佣金金额        
        $data['os_commission_return_amount'] = f('os_commission_return_amount'); // 退还佣金        
        $data['os_store_expense_amount'] = f('os_store_expense_amount')    ; // 店铺促销活动费用
        $data['os_amount']              = f('os_amount')                  ; // 应结金额        
        $data['os_datetime']            = s('os_datetime')                ; // 生成结算单日期  
        $data['os_date']                = s('os_date')                    ; // 结算单年月份    
        $data['os_state']               = i('os_state')                   ; // 状态(ENUM):1-默认已出账;2-店家已确认;3-平台已审核;4-结算完成
        $data['os_pay_date']            = s('os_pay_date')                ; // 付款日期        
        $data['os_pay_content']         = s('os_pay_content')             ; // 支付备注        
        $data['store_id']               = i('store_id')                   ; // 店铺ID          
        $data['store_name']             = s('store_name')                 ; // 店铺名          
        $data['kind_id']                = i('kind_id')                    ; // 结算订单种类(ENUM):1-实物订单;2-虚拟订单


        $os_id = $data['os_id'];
        $data_rs = $data;
        unset($data['os_id']);

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($user_id, $rows=$this->orderSettlementModel->get($os_id), 'user_id'))
        {
            $flag = $this->orderSettlementModel->edit($os_id, $data);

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
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    
   
}
