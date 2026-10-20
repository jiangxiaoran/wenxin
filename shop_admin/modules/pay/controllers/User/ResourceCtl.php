<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户信息控制器
 *
 * @package    Controller
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2016-11-15, Xinze
 */
class User_ResourceCtl extends PayAdminController
{   


    /**
     * 用户信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 积分设置
     * 
     * @access public
     */
    public function moneyManage()
    {
        $this->render('default');
    }


    /**
     * 积分设置
     * 
     * @access public
     */
    public function pointsManage()
    {
        $this->render('default');
    }


    /**
     * 变更积分
     * 
     * @access public
     */
    public function setPoints()
    {   
        $user_id = i('user_id');
        $this->render('default');
    }
	
    public function setMoney(){
        $this->userResourceModel = User_ResourceModel::getInstance();
        $data['user_id'] = i('user_id');
        $data['user_money'] = s('user_money');

        $kind_id = i('kind_id');
        $remark = s('remark');
        
        if( $kind_id == 0 ){
            $data['user_money'] = -$data['user_money']; 
        }

        $money = $data['user_money'];
        $user_id = $data['user_id'];

        $resource_data['user_money'] = $money;
        $user_resource = User_ResourceModel::getInstance()->getOne($user_id);
        if($user_resource){
            $flag = User_ResourceModel::getInstance()->edit($user_id, $resource_data, true); //where
        }else{
            $resource_data['user_id'] = $user_id;
            $flag = User_ResourceModel::getInstance()->add($resource_data); //where
        }
        if($user_resource){
            $data['user_money'] += $user_resource['user_money'];
        }
        $record['order_id']               = "CZ-20200410-0021"                  ; // 商户订单id
        $record['store_id']               = 0                    ; // 所属用id
        $record['user_nickname']          = "平台管理账户"             ; // 昵称
        $record['record_money']           = $money             ; // 金额
        $record['record_date']            = date("Y-m-d")                ; // 年-月-日
        $record['record_year']            = date("Y")                ; // 年
        $record['record_month']           = date("m")               ; // 月
        $record['record_day']             = date("d")                 ; // 日
        $record['record_title']           = "管理员变更用户余额"              ; // 标题
        $record['record_desc']            = $remark                ; // 描述
        $record['record_time']            = date("Y-m-d H:i:s")                ; // 支付时间
        $record['trade_type_id']          = StateCode::TRADE_TYPE_PLATFORM              ; // 交易类型(ENUM):1201-购物; 1202-转账; 1203-充值; 1204-提现; 1205-销售; 1206-佣金;
        $record['payment_type_id']        = StateCode::PAYMENT_TYPE_ONLINE           ; // 支付方式(ENUM):1301-货到付款; 1302-在线支付; 1305-线下支付;
        $record['payment_channel_id']     = 0         ; //
        $record['user_id'] = $user_id;
        Consume_RecordModel::getInstance()->add($record, true);
        if( $flag ){
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data,$msg,$status);
    }

    public function lists()
    {
         $user_id = Zero_Perm::getUserId();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();
         $column_row['user_id'] = $user_id;
        $data = Consume_RecordModel::getInstance()->lists($column_row, $sort, $page, $rows);
      $this->render('default', $data);
    }
}
