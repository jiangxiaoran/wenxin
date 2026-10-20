<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 消费者保障服务店铺关联模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-29, Javi
 * @version    1.0
 * @todo
 */
class Store_ContractModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_contract';
    public $_tablePrimaryKey = 'contract_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_contract_cond'=>array(
            'store_id'=>null,
            'contract_type_id'=>null,
            'contract_state'=>null,
            'contract_use_state'=>null
        )
    );

    public $_validateRules = array('integer'=>array('contract_id', 'contract_type_id', 'store_id', 'contract_state', 'contract_use_state', 'contract_log_id'), 'numeric'=>array('contract_cash'));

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
    
    
        //店铺信息
    
        $store_id_row = array_column_unique($data['items'],'store_id');
        
        if ($store_id_row)
        {
            $store_rows = Store_BaseModel::getInstance()->get($store_id_row);
    
            foreach ($data['items'] as $k=>$item)
            {
                $data['items'][$k] = array_merge($item, $data['items'][$k]);
            }
        }
    
        return $data;
    }


}
