<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 提现申请控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-10-25, Javi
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
class Consume_WithdrawCtl extends PayAdminController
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
     *
     *
     * @access public
     */
    public function jdindex()
    {
        $data = array();
        $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
        $token                          = $Jingdong_ConfigModel->getAccessToken();
        $data = JD::getUnionBalance($token);


        $this->render('default', $data);
    }

    public function push()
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

            if($data['items'][$i]['withdraw_state']==0){
                $data['items'][$i]['withdraw_state'] ='不通过';
            }
            if($data['items'][$i]['withdraw_state']==1){
                $data['items'][$i]['withdraw_state'] ='提现通过';
            }
            if($data['items'][$i]['withdraw_state']==2){
                $data['items'][$i]['withdraw_state'] ='申请中';
            }

            $data['items'][$i]['withdraw_account_no']=" ".$data['items'][$i]['withdraw_account_no']." ";
            if( $data['items'][$i]['store_id']==0)
            {
             $data['items'][$i]['store_id']=" ";
            }else{
              $store_bases=Store_BaseModel::getInstance()->findOne(['store_id'=>$data['items'][$i]['store_id']]);
               $data['items'][$i]['store_id']=$store_bases['store_name'];
            }
        }

        if (i('export',0) === 1){
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $doc[] = ['ID', '会员用户名', '提现金额','提现状态','银行名称','银行账户','开户支行','收款人姓名','提现手续费','申请时间','操作管理员','操作时间','联系手机'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['user_id'],
                    $one['user_nickname'],
                    $one['withdraw_amount'],
                    $one['withdraw_state'],
                    $one['withdraw_bank'],
                    $one['withdraw_account_no'],
                    $one['user_bank_card_address'],
                    $one['withdraw_account_name'],
                    $one['withdraw_fee'],
                    $one['withdraw_time'],
                    $one['withdraw_oper_username'],
                    $one['withdraw_opertime'],
                    $one['withdraw_mobile']
                ];
            }

            Tool_Excel::header_file($doc, '提现信息.xls', '提现信息');
            exit();
        }
        $this->render('default', $data);
    }
}
