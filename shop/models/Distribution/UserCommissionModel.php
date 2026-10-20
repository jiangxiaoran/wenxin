<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广收益-用户赚取汇总模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-04, Javi
 * @version    1.0
 * @todo
 */
class Distribution_UserCommissionModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_user_commission';
    public $_tablePrimaryKey = 'user_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    
    public $fieldType = array();
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_user_commission_cond'=>array(
            'user_id'=>null
        )
    );
    
    public $_validateRules = array('integer'=>array('user_id'), 'numeric'=>array('commission_amount', 'commission_directseller_amount_0', 'commission_directseller_amount_1', 'commission_directseller_amount_2', 'commission_buy_amount_0', 'commission_buy_amount_1', 'commission_buy_amount_2', 'commission_click_amount_0', 'commission_click_amount_1', 'commission_click_amount_2', 'commission_reg_amount_0', 'commission_reg_amount_1', 'commission_reg_amount_2'));
    
    public $_validateLabels= array();
    
    
    /**
     * @param string $db_id
     * @param string $user User Object
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;
        
        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }
    
    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
        
        return $data;
    }
    
    //month_commission_buy
    //
    /**
     * 当月佣金
     *
     * @param  int $user_id 用户编号
     * @param int $month_flag
     * @return int
     * @access public
     */
    public static function calCommissionTotal($user_id = null, $month_flag=0)
    {
        //修改值 $column_row
        $column_row = array();
        
        $data = Distribution_UserOrderModel::getInstance()->calCommission($user_id, null, $month_flag);
        /*
        $Distribution_UserOrderItemModel = Distribution_UserOrderItemModel::getInstance();

        $data = array();
    
        $data['commission_buy_total'] = 0;
        
        //计算佣金 1、2、3
        for ($level=0; $level <3; $level++)
        {
            $data['user_fans']['level_' . $level] = $Distribution_UserOrderItemModel->calCommissionBuyerTotal($user_id, $level, $month_flag);
    
            $data['commission_buy_total'] = $data['commission_buy_total'] + $data['user_fans']['level_' . $level];
        }
        */
        
        return floatval($data['uo_buy_commission']);
    }
    
    public function doWithdrawBuy($user_id, $commission_buy_amount)
    {
        $rs_row  = array();
        
        $flag = $this->edit($user_id, array('commission_buy_settled' => $commission_buy_amount, 'commission_settled' => $commission_buy_amount), true);
        
        if (false === check_rs($flag, $rs_row)) {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }
        $auto_withdraw = Base_ConfigModel::getConfig('plantform_fx_auto_withdraw');
        
        // 添加提现记录到withdraw
        $duw_data = array(
            'user_id'    => $user_id,
            'duw_amount' => $commission_buy_amount,
            'duw_state'  => $auto_withdraw ? 0 : 1,
            'duw_time'   => get_datetime()
        );
        $flag = Distribution_UserWithdrawModel::getInstance()->add($duw_data);
        check_rs($flag, $rs_row);
        
        // 是否需要进行审核
        if (!$auto_withdraw) {
            $flag = User_ResourceModel::money($user_id, $commission_buy_amount, StateCode::TRADE_TYPE_COMMISSION);
            check_rs($flag, $rs_row);
        }
        
        
        
        
        return is_ok($rs_row);
    }
    
    
    
    public function doWithdraw($user_id, $user_commission_now)
    {
        $rs_row  = array();
      
        $flag = $this->edit($user_id, array('commission_settled' => $user_commission_now), true);
          
        if (false === check_rs($flag, $rs_row)) {
            throw new Zero_Exception_Db(__('保存数据失败!'));
        }
        $auto_withdraw = Base_ConfigModel::getConfig('plantform_fx_auto_withdraw');


        // 添加提现记录到withdraw
        $duw_data = array(
            'user_id'    => $user_id,
            'duw_amount' => $user_commission_now,
            'duw_state'  => $auto_withdraw ? 0 : 1,
            'duw_time'   => get_datetime()
        );

            // 如果开启银联分账的模式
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

                if($fenxiaotype == 1 && $fenxiaosettle == 2){
                    // 1:提现 2 到银商
                    // 直接添加一个待计划任务处理的申请记录
                    // 等待处理
                    $duw_data["duw_state"] = 1 ;
                    $duw_data["settletype"] = 2 ;
                    $duw_data["settle_status"] = 1 ;
                    $flag = Distribution_UserWithdrawModel::getInstance()->add($duw_data);
                    check_rs($flag, $rs_row);
                    return is_ok($rs_row);
                }

            }


       // 是否需要进行审核
        if (!$auto_withdraw) {
            $flag = User_ResourceModel::money($user_id, $user_commission_now, StateCode::TRADE_TYPE_COMMISSION);
            check_rs($flag, $rs_row);
            $duw_data["duw_state"] = 1 ;
            $duw_data["settletype"] = 0 ;
            $duw_data["settle_status"] = 2 ;
            $duw_data["settle_time"] = date("Y-m-d H:i:s") ;
            $duw_data["settle_note"] = "佣金结算【无需审核】【商城】" ;
        }
        $flag = Distribution_UserWithdrawModel::getInstance()->add($duw_data);
        check_rs($flag, $rs_row);
        
        
        return is_ok($rs_row);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getCommoinLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);
        
        return $data;
    }



}

