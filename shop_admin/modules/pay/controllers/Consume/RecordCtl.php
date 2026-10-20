<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 交易明细-账户收支明细-资金流水-账户金额变化流水控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-11-15, Javi
 * @request string $consume_record_id 交易记录id
 * @request string $order_id 商户订单id
 * @request int $user_id 所属用id
 * @request string $user_nickname 昵称
 * @request float $record_money 金额
 * @request string $record_date 年-月-日
 * @request int $record_year 年
 * @request int $record_month 月
 * @request int $record_day 日
 * @request string $record_title 标题
 * @request string $record_desc 描述
 * @request string $record_time 创建时间
 * @request int $trade_type_id 交易类型
 */
class Consume_RecordCtl extends PayAdminController
{
    /**
     * 交易明细-账户收支明细-资金流水-账户金额变化流水首页
     * 
     * @access public
     */
    public function index()
    {
       
        $isPlantformRole =  "1" ;
        if($this->isPlantformRole){
          // 平台账号
          $isPlantformRole =  "2" ;
        }
        $data = array();
        $data["isPlantformRole"] = $isPlantformRole ;

        $this->render('default',$data);
    }
    
    /**
     * 交易明细-账户收支明细-资金流水-账户金额变化流水管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    public function pushlist()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 999999999); //每页记录条数
        $sort = grid_sort();

        $trade_type_id = i('trade_type_id', 0);

        $column_row = array();
        if ($trade_type_id) {
            $column_row['trade_type_id'] = $trade_type_id;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole()) {
            if ($store_id = Zero_Perm::getStoreId()) {
                $storeBase= Store_BaseModel::getInstance()->getOne($store_id);
                $column_row['user_id'] = $storeBase['user_id'];
            }

            if ($chain_id = Zero_Perm::getChainId()) {
                $column_row['chain_id'] = $chain_id;
            }
        }
        if ($order_id = s('order_id')) {
            $column_row['order_id:LIKE'] = '%' . $order_id . '%';
        }
        if ($user_account = s('user_account')) {


            $user = User_BaseModel::getInstance()->find(['user_account:LIKE' => '%' . $user_account . '%']);

            $column_row['user_id'] = array_column($user, 'user_id');
        }
        if ($start_datetime = s('start_datetime')) {
            $column_row['record_time:>='] = $start_datetime;
        }

        if ($end_datetime = s('end_datetime')) {
            $column_row['record_time:<='] = $end_datetime;
        }

        $data = Consume_RecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        // file_put_contents("C:/Users/Administrator/Desktop/ee.php",json_decode($data,true));

        //print_r(i('export',0));exit;
        if (i('export', 0) === 1) {
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $arr = [
                "1201" => "购物",
                "1202" => "转账",
                "1203" => "充值",
                "1204" => "提现",
                "1205" => "销售",
                "1206" => "佣金",
                "1207" => "退货付款",
                "1208" => "退货收款",
                "1209" => "转账收款",
                "1210" => "佣金付款",
                "1211" => "分红",
                "1212" => "购买SP",
                "1213" => "销售SP"
            ];

            $doc[] = ['支付流水号', '订单编号', '用户姓名', '金额', '标题', '交易类型', '付款状态', '支付时间'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['consume_record_id'],
                    $one['order_id'],
                    $one['user_nickname'],
                    $one['record_money'],
                    $one['record_title'],
                    $arr[$one['trade_type_id']],
                    $one['record_enable'] == 0 ? '待支付' : '已支付',
                    $one['record_time']
                ];
            }

            Tool_Excel::header_file($doc, '支付流水明细.xls', '支付流水明细');
            exit();
        }
    }
}
