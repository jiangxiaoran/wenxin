<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单商品模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-07, Javi
 * @version    1.0
 * @todo
 */
class Order_ItemModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_item';
    public $_tablePrimaryKey = 'order_item_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_item_cond'=>array(
            'order_id'     => null,
            'buyer_id' => null,
            'order_item_evaluation_status' => null,
            'item_id' => null,
            'product_id' => null,
            'store_id' => null,
            'activity_type_id' => null,
            'order_item_payment_amount'=>null,
            'order_item_time'=>null,
            'activity_id'=>null,
            'category_id'=>null,
            'goods_source_id'=>null,
            'external_sku_id'=>null,
        )
    );

    public $_validateRules = array('integer'=>array('buyer_id', 'store_id', 'category_id', 'spec_id', 'order_item_quantity', 'order_item_return_num', 'order_item_evaluation_status', 'item_type_id', 'promotion_id'), 'numeric'=>array('item_unit_price', 'order_item_unit_price', 'order_item_amount', 'order_item_discount_amount', 'order_item_adjust_fee', 'order_item_points_fee', 'order_item_payment_amount', 'order_item_commission_rate'),'array'=>array('activity_rule'));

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

    
     //获取导出订单列表
    public function getItemOrderListsBySql($column_row = array())
    {
        $sql = 'SELECT * FROM '.$this->_tableName.' WHERE 1=1 ';

        if(!empty($column_row))
        {
            foreach ($column_row as $key=>$val){
                if($val){
                    if(strpos($key,':') !== false){
                        $cond = explode(':',$key);
                        if($cond[1] && $cond[1] != 'IN'){
                            $sql .= ' AND '.$cond[0].$cond[1].' "'.$val.'"';
                        }

                        if($cond[1] && $cond[1] == 'IN'){
                            if(empty($val)){
                                $val = -1;
                            }else{
                                $val = implode(',',$val);
                            }
                            $sql.= ' AND '.$cond[0].' IN ('.$val.')';
                        }
                    }else{
                        if(is_numeric($val)){
                            $sql .= ' AND '.$key.' = '.$val;
                        }if(is_array($val)){
                            $val = array_map('untrim', $val);
                            $val = implode(',',$val);
                            $sql .= " AND ".$key." IN (".$val.")";
                        }else{
                            $sql .= " AND ".$key." = '".$val."'";
                        }
                    }
                }
            }
        }

        $sql.=' ORDER BY order_item_time DESC';
        $data = $this->sql->getAll($sql);

        return $data;
    }
}

