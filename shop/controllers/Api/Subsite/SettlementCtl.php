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
class Api_Subsite_SettlementCtl extends Api_Controller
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

        
        $this->orderSettlementModel = Subsite_OrderSettlementModel::getInstance();
        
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

        $column_row = array();

        if( $os_state = i('os_state') ){
            $column_row['os_state'] = $os_state;
        }

        if( $start_datetime = s('start_datetime') ){

            $column_row['os_start_time:>='] = strtotime($start_datetime);

        }

        if( $end_datetime = s('end_datetime') ){
            $column_row['os_end_time:<='] = strtotime($end_datetime);
        }

        if( $subsite_name = s('subsite_name') ){
            $column_row['subsite_name:LIKE'] = '%'.$subsite_name.'%';
        }
        if( $os_id = s('os_id') ){
            $column_row['os_id:LIKE'] ='%'. $os_id.'%';
        }
        file_put_contents('settlement.txt',json_encode($column_row),FILE_APPEND);


        //权限判断
        if( !Zero_Api_Controller::getPlantformRole()  ){
            $subsite_id = Zero_Perm::getSubsiteId();
            $column_row['subsite_id'] = $subsite_id;
        }

        $data = $this->orderSettlementModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key => $val ) {
            $data['items'][$key]['os_start_time'] = get_datetime($val['os_start_time']);
            $data['items'][$key]['os_end_time'] = get_datetime($val['os_end_time']);
        }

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

        $data['os_start_time'] = date('Y-m-d H:i:s',$data['os_start_time']);
        $data['os_end_time'] = date('Y-m-d H:i:s',$data['os_end_time']);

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
        if ($order_id )
        {
            $cond_row['order_id'] = $order_id;
        }

        $settle                             = $this->orderSettlementModel->getOne($os_id);
        $cond_row["order_deal_time:>="] = $settle['os_start_time'];
        $cond_row["order_deal_time:<="] = $settle['os_end_time'];
        $cond_row["subsite_id"]             = $settle['subsite_id'];
        $cond_row["subsite_is_settlemented"]  = 1;
        $data                               = array();

        if($start_datetime = s('start_datetime')){
            $cond_row['order_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $cond_row['order_time:<='] = $end_datetime;
        }
        $data = $this->orderBaseModel->getOrderInfoLists($cond_row, $sort, $page, $rows);;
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
        $cond_row["return_finish_time:>="]   = $settle['os_start_time'];
        $cond_row["return_finish_time:<="]   = $settle['os_end_time'];
        $cond_row["subsite_id"]              = $settle['subsite_id'];
        $cond_row["subsite_is_settlemented"]  = 1;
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
     * 确认
     * 
     * @access public
     */
    public function confirm(){
        $os_id = s('os_id');
        $os_state = i('os_state');

        $data = [];
        //权限判断
        $subsite_id = Zero_Perm::getSubsiteId();

        if (Zero_Perm::checkDataRights($subsite_id, $rows=$this->orderSettlementModel->get($os_id), 'subsite_id') && $os_state == StateCode::SETTLEMENT_WAIT_OPERATE )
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

        if (Zero_Api_Controller::getPlantformRole() && $os_state == StateCode::SETTLEMENT_PLATFORM_COMFIRMED )
        {   
            $rs_row   = [];
            $this->orderSettlementModel->sql->startTransactionDb();

            $flag = $this->orderSettlementModel->edit($os_id,['os_state'=>StateCode::SETTLEMENT_FINISH,'os_pay_date'=>get_datetime()]);
            check_rs($flag, $rs_row);

            $subsite_id = $row['subsite_id'];
            $subsite_base = Subsite_BaseModel::getInstance()->getOne( $subsite_id );
            $subsite_user = Subsite_UserModel::getInstance()->findOne( array('subsite_id'=>$subsite_id,'user_is_admin'=>1));

            $flag = $this->orderSettlementModel->doSubsiteSettle( $row['os_amount'],$subsite_user['user_id'],$row['os_id']);
            check_rs($flag, $rs_row);


            if ( is_ok($rs_row) && $this->orderSettlementModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->orderSettlementModel->sql->rollBackDb();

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
            $subsite_id = Zero_Perm::getUserId();
    
            if (!Zero_Perm::checkDataRights($subsite_id, $rows, 'subsite_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $data, $msg, $status);
    }

   
}
