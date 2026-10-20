<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class BenLai_OrderSkuModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'benlai_order_sku';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'benlai_order_sku_cond' => array(
            'out_trade_no' => null,
            'trade_no' => null,
            'order_id' => null,
            'id' => null,
            'product_id' => null,

        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }

    public function orderSkuClose($order_id,$close_sku_list = array()){
        $rs_row = array();
        foreach($close_sku_list as $key=>$value){
            $flag = $this->editCond(array('order_id'=>$order_id,'product_id'=>$value['product_id']),array('unable_delivery_quantity'=>$value['quantity'],'unable_delivery_price'=>$value['price']),false);
            check_rs($flag,$rs_row);
        }

        return is_ok($rs_row);
    }



}