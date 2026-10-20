<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author
 */
class WY_WYOrderSkuModel extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'wy_order_sku';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;


    public $fieldType = array();
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'wy_order_sku_cond' => array(
            'wy_order_id' => null,
            'order_id' => null,
            'id' => null,
            'skuId' => null,
            'sku_is_shipped' => null,
            'sku_is_received' => null,
            'sku_return_state_id' => null,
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


    public function getSkuExpressList($order_id){
        $rows = $this->find(['order_id'=>$order_id,'sku_is_shipped'=>3031]);

        $deliveryList = [];
        foreach ($rows as $item) {
            $expressCompany   = trim($item['expressCompany']);
            $expressCode      = trim($item['expressCode']);
            $expressNo        = trim($item['expressNo']);
            $groupKey         = $expressCode . '|' . $expressNo;

            if (!isset($deliveryList[$groupKey])) {
                $deliveryList[$groupKey] = [
                    'express_name'              => $expressCompany,
                    'order_tracking_number'     => $expressNo,
                    'expressCode'               => $expressCode,
                    'order_id'      => trim($item['order_id']),
                    'deliverSkuInfo' => []
                ];
            }

            $deliveryList[$groupKey]['deliverSkuInfo'][] = $item['name'] . ' X ' . $item['sku_delivery_num'];
        }

        return array_values($deliveryList);

    }



}