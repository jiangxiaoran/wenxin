<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 提现申请控制器
 *
 * @package    Controller
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-10-25, Xinze
 * @request int $withdraw_id ID
 * @request int $user_id 会员支付ID
 * @request int $store_id 所属店铺
 * @request string $order_id 所属订单
 * @request float $withdraw_amount 提现额度
 * @request int $withdraw_state 是否成功(BOOL):0-申请中;1-提现通过
 * @request string $withdraw_desc 描述
 * @request string $withdraw_bank 银行
 * @request string $withdraw_account_no 银行账户
 * @request string $withdraw_account_name 开户名称
 * @request float $withdraw_fee 提现手续费
 * @request string $withdraw_time 创建时间
 * @request string $withdraw_bankflow 打款后银行流水账号
 * @request int $withdraw_user_id 操作管理员
 * @request string $withdraw_opertime 操作时间
 */
class Api_Consume_WithdrawCtl extends Api_PayController
{
    /* @var $consumeWithdrawModel Consume_WithdrawModel */
    public $consumeWithdrawModel = null;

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

        //$this->consumeWithdrawModel = new Consume_WithdrawModel();
        $this->consumeWithdrawModel = Consume_WithdrawModel::getInstance();
        
        $this->model = $this->consumeWithdrawModel;
    }

    /**
     * 提现申请首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 提现申请管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 提现申请列表数据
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

        if( $user_id = s('user_id') ){
            $column_row['user_id'] =$user_id;
        }

        if( $withdraw_account_name = s('withdraw_account_name') ){
            $column_row['withdraw_account_name:LIKE'] = '%'.$withdraw_account_name.'%';
        }
        
        if( $withdraw_state = s('withdraw_state') ){
            $column_row['withdraw_state'] =$withdraw_state;
        }
        if( $start_datetime = s('start_datetime') ){
            $column_row['withdraw_time:>='] = $start_datetime;

        }

        if( $end_datetime = s('end_datetime') ){
            $column_row['withdraw_time:<='] = $end_datetime;
        }
        //权限判断
        // if (!Zero_Api_Controller::getPlantformRole())
        // {
        //     if ($store_id = Zero_Perm::getStoreId())
        //     {
        //         $column_row['store_id'] = $store_id;
        //     }
    
        //     if ($chain_id = Zero_Perm::getChainId())
        //     {
        //         $column_row['chain_id'] = $chain_id;
        //     }
        // }


          
        if($act_withdraw_state = s('act_withdraw_state') ){
           // 待平台审核的结算单信息
            if($act_withdraw_state  == "waitveriy"){
               $column_row["withdraw_state:!="] = 1 ;
            } 
        }
        $user_id=Zero_Perm::getUserId();
        $user_base=User_BaseModel::getInstance()->getOne($user_id);
       if($user_id!=10001&&$user_base['user_is_admin']!=1)
       {
       $column_row['user_id']=Zero_Perm::getUserId();
       }

        $data = $this->consumeWithdrawModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        for($i=0;$i<count($data['items']);$i++)
        {
            if($data['items'][$i]['withdraw_bank'] == -1)
            {
                $data['items'][$i]['withdraw_bank'] = "微信收款";
            }
            elseif ($data['items'][$i]['withdraw_bank'] == -2) {
                $data['items'][$i]['withdraw_bank'] = "支付宝收款";
            }
            else{
                $bank=User_BankCardModel::getInstance()->getOne($data['items'][$i]['withdraw_bank']);
                $bank_base=    Base_BankModel::getInstance()->getOne($bank['bank_id']);
                $data['items'][$i]['withdraw_bank'] = $bank_base['bank_name'];
                $data['items'][$i]['user_bank_card_address'] = $bank['user_bank_card_address'];
            }


            $data['items'][$i]['withdraw_account_no']=" ".$data['items'][$i]['withdraw_account_no']." ";
            if( $data['items'][$i]['store_id']==0)
            {
             $data['items'][$i]['store_id']=" ";
            }else{
              $store_bases=Store_BaseModel::getInstance()->findOne(['store_id'=>$data['items'][$i]['store_id']]);
               $data['items'][$i]['store_id']=$store_bases['store_name'];
            }


            $withdraw_statelabel = "";
            $withdraw_state = $data['items'][$i]['withdraw_state'] ;
            if($withdraw_state == "0"){
                $withdraw_statelabel = "不通过";
            }elseif($withdraw_state == "1"){
                $withdraw_statelabel = "提现通过";
            }elseif($withdraw_state == "2"){
                $withdraw_statelabel = "申请中";
            }
            $data['items'][$i]['withdraw_statelabel']=$withdraw_statelabel ;





        }
        $this->render('default', $data);
    }

    /**
     * 读取提现申请
     * 
     * @access public
     */
    public function get()
    {


        $withdraw_id_row = id('withdraw_id'); //ID

        $rows = $this->consumeWithdrawModel->get($withdraw_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }



    /**
     * 修改提现申请
     *
     * @access public
     */
    public function edit()
    {
        $user_id = Zero_Perm::getUserId();
        $store_id = Zero_Perm::getStoreId();


        $data['withdraw_id']            = i('withdraw_id')                ; // ID
        $data['withdraw_state']         =  i('withdraw_state')            ; // 是否成功(BOOL):2-申请中;1-提现通过
        $data['withdraw_desc']          = s('withdraw_desc')              ; // 描述
        $data['withdraw_bankflow']      = s('withdraw_bankflow')          ; // 打款后银行流水账号
        $data['withdraw_opertime']      = date("Y-m-d H:i:s")         ; // 打款后银行流水账号


        $withdraw_id = $data['withdraw_id'];
        $data_rs = $data;

        unset($data['withdraw_id']);
        $rs_row = array();

         // 获取操作员的信息
         $User_BaseModel = new User_BaseModel() ;
         $where =array();
         $where["user_id"] = $user_id  ;
        
         $adminInfo = $User_BaseModel -> findOne($where);
         $data['withdraw_user_id']      = $user_id ; // 操作员
         $data['withdraw_oper_username']  = $adminInfo["user_account"] ;



        // 安全性考虑，验证数据的有效性
        $rows = $this->consumeWithdrawModel->getOne($withdraw_id);
        if($rows){
        }else{
            $msg = __('操作失败,无效的申请');
            $status = 250;
            $data =  array();
            $this->render('default', $data, $msg, $status);
            return true ;
        }

        if($rows["withdraw_state"] == 2){
           
        }else{
              
            $msg = __('操作失败,已审核');
            $status = 250;
            $data =  array();
            $this->render('default', $data, $msg, $status);
            return true ;

        }

        if($rows["withdraw_state"] == "1"){
            $msg = __('操作失败,已经提现通过');
            $status = 250;
            $data =  array();
            $this->render('default', $data, $msg, $status);
            return true ;
        }

        // 仅平台可修改状态 权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {
            $this->consumeWithdrawModel->sql->startTransactionDb();

            if ($data['withdraw_state']  && $rows['withdraw_state'] == 2){
                // 执行提现审核通过操作
                //减去手续费
                $withdraw_amount=$rows['withdraw_amount']-$rows['withdraw_fee'];
                $flag = User_ResourceModel::money($rows['user_id'], -$withdraw_amount , StateCode::TRADE_TYPE_WITHDRAW);
                check_rs($flag, $rs_row);
            } else {
                $User_ResourceModel = new User_ResourceModel();
                $flag = $User_ResourceModel->editInc($rows['user_id'], array('user_money'=>$rows['withdraw_amount'], 'user_money_frozen'=>-$rows['withdraw_amount']));
                check_rs($flag, $flag);
            }

            $flag = $this->consumeWithdrawModel->edit($withdraw_id, $data);
            check_rs($flag, $flag);

            if (is_ok($rs_row) && $this->consumeWithdrawModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->consumeWithdrawModel->sql->rollBackDb();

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
