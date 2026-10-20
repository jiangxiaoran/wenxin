<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 合并支付，一个或多个订单-所有支付入口-暂不使用：联合支付，传入多个订单id，合并计算价格，传入支付渠道更好？模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2018-02-07, Xinze
 * @version    1.0
 * @todo
 */
class Consume_TradeUorderModel extends Zero_Model
{
    public $_cacheName       = 'consume_uorder';
    public $_tableName       = 'consume_uorder';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    
    public $fieldType = array('order_ids'=>'DOT');
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'consume_uorder_cond'=>array(
            'order_ids'=>null,
		    'uorder_code'=>null
        )
    );
    


    public $_validateRules = array('array'=>array('order_ids'), 'date'=>array('ctc_time'));
    
    public $_validateLabels= array();
    
    
    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='pay', &$user=null)
    {
        $this->_useCache  = CHE;
        
        $this->_tabelPrefix  = TABLE_PAY_PREFIX;
        parent::__construct($db_id, $user);
    }
    
   
}