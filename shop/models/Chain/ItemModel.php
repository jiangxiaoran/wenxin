<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店商品-可以具备门店价格模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class Chain_ItemModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'chain_item';
    public $_tablePrimaryKey = 'chain_item_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'chain_item_cond'=>array(
            'chain_id' => null,
            'item_id' => null,
            'product_id'=>null,
            'chain_item_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('chain_item_id', 'chain_id', 'store_id', 'item_id', 'product_id'), 'numeric'=>array('chain_item_quantity', 'chain_item_unit_price'));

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

        $Product_BaseModel = Product_BaseModel::getInstance();
        $data['items'] = $Product_BaseModel->fixProductItemInfo($data['items']);

        //修正门店数据
        Chain_BaseModel::fixChain($data['items']);
        
        
        return $data;
    }
}

