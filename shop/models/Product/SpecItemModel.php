<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品规格值模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class Product_SpecItemModel extends Zero_Model
{
	public $_cacheName       = 'product';
	public $_tableName       = 'product_spec_item';
	public $_tablePrimaryKey = 'spec_item_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'product_spec_item_cond'=>array(
		    'spec_id'=>null,
		    'store_id'=>null,
		    'spec_item_name' => null,
            'spec_item_id' =>null,
            'product_id' =>null ,
            'source_spec_item_id' =>null ,
		)
	);

	public $_validateRules = array('integer'=>array('spec_item_id', 'store_id', 'category_id', 'spec_id', 'spec_item_order'));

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

	
}

