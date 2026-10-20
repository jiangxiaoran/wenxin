<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 佣金划转到余额申请控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-06, Javi
 * @request int $duw_id ID
 * @request int $user_id 会员支付ID
 * @request float $duw_amount 提现额度
 * @request int $duw_state 是否成功(BOOL):0-申请中;1-提现通过
 * @request int $duw_user_id 操作管理员
 * @request string $duw_time 创建时间
 */
class Api_Distribution_UserWithdrawCtl extends Api_Controller
{
    /* @var $distributionUserWithdrawModel Distribution_UserWithdrawModel */
    public $distributionUserWithdrawModel = null;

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

        //$this->distributionUserWithdrawModel = new Distribution_UserWithdrawModel();
        $this->distributionUserWithdrawModel = Distribution_UserWithdrawModel::getInstance();

        $this->model = $this->distributionUserWithdrawModel;
    }

    /**
     * 佣金划转到余额申请列表数据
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

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }


        $data = $this->distributionUserWithdrawModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        $this->render('default', $data);
    }

    /**
     * 读取佣金划转到余额申请
     *
     * @access public
     */
    public function get()
    {
        $duw_id_row = id('duw_id'); //ID

        $rows = $this->distributionUserWithdrawModel->get($duw_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    public function dealWithdraw()
    {
        $duw_id      = s('duw_id');
        $duw_user_id = Zero_Perm::getUserId();
        $duw_row     = $this->distributionUserWithdrawModel->getOne($duw_id);


        // 查询一下是否开启了银联分账的模式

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

        if($fenxiaotype == 1 && $fenxiaosettle == 2){
            // 执行银商自动分账流程
            $filerow = [] ;
            $filerow["duw_state"] = 1 ;
            $filerow["duw_user_id"] = $duw_user_id  ; // 审核人员的id
            $filerow["settletype"] = 2 ;
            $filerow["settle_status"] = 1 ;
            // 修改状态
            $flag = $this->distributionUserWithdrawModel->edit($duw_id,$filerow);
            if($flag){
                $msg    = __('操作成功');
                $status = 200;
            }else{
                $msg    = __('操作失败');
                $status = 250;
            }
            $this->render('default', array(), $msg, $status);
            return  true ;
        }



        // 该条纪律存在且未进行提现处理
        if (Zero_Api_Controller::getPlantformRole() && $duw_row && !$duw_row['duw_state']) {

            $this->distributionUserWithdrawModel->sql->startTransactionDb();

            // 修改状态
            $flag = $this->distributionUserWithdrawModel->edit($duw_id, array('duw_state' => 1, 'duw_user_id' => $duw_user_id));
            if (false === check_rs($flag, $rs_row)) {
                throw new Zero_Exception_Db(__('修改提现状态失败!'));
            }

            // 转账
            $flag = User_ResourceModel::money($duw_row['user_id'], $duw_row['duw_amount'], StateCode::TRADE_TYPE_COMMISSION,'',$payment_type_id=StateCode::PAYMENT_TYPE_ONLINE);
            check_rs($flag, $rs_row);

            if (is_ok($rs_row) && $this->distributionUserWithdrawModel->sql->commitDb()) {
                $msg    = __('操作成功');
                $status = 200;
            } else {
                $msg    = __('操作失败');
                $status = 250;
            }
        } else {
            $this->distributionUserWithdrawModel->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('default', array(), $msg, $status);
    }
}