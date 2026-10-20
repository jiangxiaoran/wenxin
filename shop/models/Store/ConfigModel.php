<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺参数设置模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-07-24, Javi
 * @version    1.0
 * @todo
 */
class Store_ConfigModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_config';
    public $_tablePrimaryKey = 'store_id';
    public $_useCache        = false;
    
    public $fieldType = array('sc_product_tags'=>'JSON', 'sc_fund_account_settings'=>'JSON', 'sc_order_process'=>'DOT', 'sc_order_return_process'=>'DOT');
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_config_cond'=>array(
            'sc_settle_next_time'=>null
        )
    );
    
    public $_validateRules = array('integer'=>array('store_id', 'sc_allow_seller_buy', 'sc_auto_settle', 'sc_cps_rate', 'sc_second_is_enable', 'sc_second_cps_rate', 'sc_directseller_customer_exptime', 'sc_directseller_exptime_type', 'sc_directseller_rel_exptime', 'sc_is_verify', 'sc_settle_time_type', 'sc_third_cps_rate', 'sc_expenditure', 'sc_is_use_min_quantity', 'sc_is_use_max_quantity', 'sc_is_use_product_brand', 'sc_is_use_product_weight', 'sc_is_use_product_defined', 'sc_is_necessary_delivery_date', 'sc_is_use_order_min_money', 'sc_deduct_inventory_mode', 'sc_inventory_agent_show_type', 'sc_is_enabled_inventory_check', 'sc_is_enabled_share'), 'array'=>array('sc_product_tags', 'sc_fund_account_settings', 'sc_order_process', 'sc_order_return_process'), 'numeric'=>array('sc_order_min_money'));
    
    public $_validateLabels= array();
    
 
    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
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

    public static function val($store_id, $key=null)
    {
        if ($row = self::registry($store_id, array()))
        {
        
        }
        else
        {
            $row                      = self::getInstance()->getOne($store_id);
            self::$registry[$store_id] = $row;
        }
    
        if ($key)
        {
            return $row[$key];
        }
        else
        {
            return $row;
        }
    }

    
    /**
     * 是否允许负库存 - sc_inventory_agent_show_type == 0
     *
     * @param  int $store_id 店铺Id
     * @access public
     */
    public static function ifIgnoreStock($store_id)
    {
        $sc_order_process_row = self::val($store_id, 'sc_inventory_agent_show_type');
        
        if (0 == $sc_order_process_row[0])
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    
    
    /**
     * 是否启用库存 - sc_inventory_agent_show_type 0
     *
     * @param  int $store_id 店铺Id
     * @access public
     */
    public static function getStockShowType($store_id)
    {
        $sc_inventory_agent_show_type = self::val($store_id, 'sc_inventory_agent_show_type');
    
        return $sc_inventory_agent_show_type;
    }
    
    
    /**
     * 是否启用进销存
     *
     * @param  int $store_id 店铺Id
     * @access public
     */
    public static function ifEnabledInvoicing($store_id)
    {
        $sc_is_enabled_invoicing = Base_ConfigModel::ifInvoicing() && self::val($store_id, 'sc_is_enabled_invoicing');
        
        return $sc_is_enabled_invoicing;
    }
    
    /**
     * 读取配置，获得下一状态 sc_order_process
     *
     * @param  int $store_id 店铺Id
     * @param  int $order_state_id 当前订单状态
     * @return int $order_state_id 返回下一个订单状态
     * @access public
     */
    public static function getNextOrderProcess($store_id, $order_state_id)
    {
        $sc_order_process_row = self::val($store_id, 'sc_order_process');
    
        $index = array_search($order_state_id, $sc_order_process_row);

        //如果出库不是必须流程...., 修正下一个为发货
        if ($index === false/* && $order_state_id == StateCode::ORDER_PROCESS_OUT*/)
        {

            $index = array_search(StateCode::ORDER_PROCESS_SHIPPED, $sc_order_process_row);
        }

        if ($index !== false)
        {
            if (isset($sc_order_process_row[$index+1]))
            {
                return $sc_order_process_row[$index+1];
            }
            else
            {
                //客户确认收货
                if ($order_state_id == StateCode::ORDER_STATE_SHIPPED)
                {
                    //返回最终状态
                    return StateCode::ORDER_STATE_FINISH;
                }
                else
                {
                    throw  new Zero_Exception_Protocol(__('订单下一个状态配置数据有误！'));
                }
            }
        }
        else
        {
            throw  new Zero_Exception_Protocol(__('订单当前状态配置数据有误！'));
            //return StateCode::ORDER_STATE_WAIT_PAY;
        }
    }
    
    
    /**
     * 读取配置，获得初始化订单状态
     *
     * @param  int $store_id 店铺Id
     * @return int $order_state_id 返回下一个订单状态
     * @access public
     */
    public static function getInitOrderProcess($store_id)
    {
        $sc_order_process_row = self::val($store_id, 'sc_order_process');
        
        if ($sc_order_process_row[0])
        {
            return $sc_order_process_row[0];
        }
        else
        {
            return StateCode::ORDER_STATE_WAIT_PAY;
        }
    }
    
    
    
    /**
     * 读取配置，获得下一状态 sc_order_return_process
     *
     * @param  int $store_id                店铺Id
     * @param  int $current_return_state_id 当前订单状态
     *
     * @return int $return_next_state_id 返回下一个订单状态
     * @access public
     */
    public static function getNextReturnProcess($store_id, $current_return_state_id)
    {
        $sc_order_return_process = self::val($store_id, 'sc_order_return_process');
        
        $index = array_search($current_return_state_id, $sc_order_return_process);
        
        if ($index !== false)
        {
            if (isset($sc_order_return_process[$index+1]))
            {
                return $sc_order_return_process[$index+1];
            }
            else
            {
                //客户确认收货
                if ($current_return_state_id == StateCode::RETURN_PROCESS_CHECK
                    || $current_return_state_id == StateCode::RETURN_PROCESS_RECEIVED
                    || $current_return_state_id == StateCode::RETURN_PROCESS_REFUND
                    || $current_return_state_id == StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
                )
                {
                    //返回最终状态
                    return StateCode::RETURN_PROCESS_FINISH;
                }
                else
                {
                    throw  new Zero_Exception_Protocol(__('订单下一个状态配置数据有误！'));
                }
            }
        }
        else
        {
            throw  new Zero_Exception_Protocol(__('退货单状态配置数据有误！'));
            //return StateCode::ORDER_STATE_WAIT_PAY;
        }
    }

    public static function checkNeedRefund($return_state_id, $return_next_state_id){
        $ids = array(
            StateCode::RETURN_PROCESS_SUBMIT => 1,
            StateCode::RETURN_PROCESS_CHECK => 2,
            StateCode::RETURN_PROCESS_RECEIVED => 3,
            StateCode::RETURN_PROCESS_REFUND => 4,
            StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION => 5,
            StateCode::RETURN_PROCESS_FINISH => 6,
        );

        return $return_state_id != $return_next_state_id && $ids[$return_state_id] <= $ids[StateCode::RETURN_PROCESS_REFUND] && $ids[$return_next_state_id] >= $ids[StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION];
    }
    
    
    /**
     * 读取配置，获得初始化退货单状态
     *
     * @param  int $store_id 店铺Id
     * @return int $return_state_id 返回下一个订单状态
     * @access public
     */
    public static function getInitReturnProcess($store_id)
    {
        $sc_order_return_process = self::val($store_id, 'sc_order_return_process');
        
        if ($sc_order_return_process[0])
        {
            if (StateCode::RETURN_PROCESS_SUBMIT == $sc_order_return_process[0])
            {
                return StateCode::RETURN_PROCESS_CHECK;
            }
            else
            {
                return $sc_order_return_process[0];
            }
        }
        else
        {
            return StateCode::RETURN_PROCESS_CHECK;
        }
    }
    
    /**
     * 结算周期 - sc_inventory_agent_show_type 0
     *
     * @param  int $store_id 店铺Id
     * @access public
     */
    public static function getSettleCircle($store_id)
    {
        $sc_settle_circle = self::val($store_id, 'sc_settle_circle');
        
        if (!$sc_settle_circle)
        {
            $sc_settle_circle = 30;
        }
        
        return $sc_settle_circle;
    }
    
    public static function getSettleTime($store_id)
    {
        $sc_settle_time = self::val($store_id, 'sc_settle_last_time');
        
        if (!$sc_settle_time)
        {
            $sc_settle_time = strtotime(' -1 month ');
        }
        
        return $sc_settle_time;
    }
    
    
    public static function getNextSettleTime($store_id)
    {
        $sc_settle_time = self::val($store_id, 'sc_settle_next_time');
        
        if (!$sc_settle_time)
        {
            $sc_settle_time = time();
        }
        
        return $sc_settle_time;
    }
    
    public static function getCategoryShowMode($store_id)
    {
        $sc_category_show_mode = self::val($store_id, 'sc_category_show_mode');
        
        if (!$sc_category_show_mode)
        {
            $sc_category_show_mode = 0;
        }
        
        return $sc_category_show_mode;
    }
}