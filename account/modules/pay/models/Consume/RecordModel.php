<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 交易明细-账户收支明细-资金流水-账户金额变化流水模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-06-23, Xinze
 * @version    1.0
 * @todo
 */
class Consume_RecordModel extends Zero_Model
{
    public $_cacheName       = 'consume';
    public $_tableName       = 'consume_record';
    public $_tablePrimaryKey = 'consume_record_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'consume_record_cond'=>array(
            'store_id'=>null,
            'chain_id' => null,
            'order_id'=>null,
            'trade_type_id'=>null,
            'record_money'=>null,
            'user_id'=>null,
            'record_title'=>null,
            'record_enable'=>null,
            'finished_time' => null,
            'record_desc'=>null,
            'record_date'=>null,
            'record_month'=>null,
            'micro_withdraw'=>null,
            'record_time' =>null
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'record_year', 'record_month', 'record_day', 'trade_type_id', 'payment_type_id', 'payment_channel_id'), 'numeric'=>array('record_money'), 'date'=>array('record_date', 'record_time'));

    public $_validateLabels= array();




    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='pay', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_PAY_PREFIX;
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

        $channelList = Payment_ChannelModel::$channelList;

        foreach ($data['items'] as $k=>$item)
        {
            $data['items'][$k]['trade_type_name'] = StateCode::getText($item['trade_type_id']);
            if(strpos($data['items'][$k]['order_id'],"TH") !== false)
            {
                $order = Order_ReturnItemModel::getInstance()->findOne(array("return_id"=>$item['order_id']));
                $data['items'][$k]['order_id'] = $order['order_id'];
            }

            $data['items'][$k]['payment_channel_name'] = "";// 支付渠道
            $payment_channel_code = $item["payment_channel_code"];
            if(isset($channelList["$payment_channel_code"])){
                 $data['items'][$k]['payment_channel_name'] = $channelList["$payment_channel_code"] ;// 支付渠道
            }
        }
        
        User_InfoModel::fixUserAvatar($data['items']);
        
        return $data;
    }

    public function addRecordFlow($user_id, $user_name, $amount, $order_id, $order_time, $trade_type_id, $trade_title, $store_id,$record_desc){
        $time = time();
        $record[] = array(
            'order_id'          =>$order_id,
            'user_id'           =>$user_id,
            'user_nickname'     =>$user_name,
            'record_money'      =>$amount,
            'record_date'       =>date('Y-m-d',$time),
            'record_year'       =>date('Y'),
            'record_month'      =>date('n'),
            'record_day'        =>date('j'),
            'record_title'      =>$trade_title,
            'record_time'       =>$order_time,
            'trade_type_id'     =>$trade_type_id,
            'payment_type_id'=>StateCode::PAYMENT_TYPE_ONLINE,
            'store_id'          =>$store_id,
            'payment_met_id'          =>1,
            'record_enable'          =>1,
            'record_desc'=>$record_desc
        );
        $result = $this->add($record);
        return $result;
    }

    /**
     * 更新冻结记录的时间
     * 后续冻结转余额计划任务处理
     */

    public function updateFinishTime($order_id =null){


      // 更新完成时间
        if($order_id){
            
        }else{
            return false ;
        }
        /****
    $sql = "update ".$this->_tableName." set finished_time='".date("Y-m-d H:i:s",time())."' where record_enable='2' and  order_id='".$order_id."' ";
    ****/
    $sql = "update ".$this->_tableName." set   finished_time='".date("Y-m-d H:i:s",time())."' where  order_id='".$order_id."' ";
        $flag = $this->sql->exec($sql);
        return  true ;

    }


}

