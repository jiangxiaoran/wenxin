<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 自定义物流模板内容-只处理区域及运费。模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-20, Javi
 * @version    1.0
 * @todo
 */
class Store_TransportItemModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_transport_item';
	public $_tablePrimaryKey = 'transport_item_id';
	public $_useCache        = false;

	public $fieldType = array('transport_item_city_ids'=>'DOT', 'transport_city_ids' => 'JSON', 'transport_item_city_name' => 'JSON');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_transport_item_cond'=>array(
		    'transport_type_id'=>null,
            'transport_item_city_ids'=>null
		)
	);

	public $_validateRules = array('integer'=>array('transport_item_id', 'transport_type_id', 'transport_item_default_num', 'transport_item_add_num'), 'numeric'=>array('transport_item_default_price', 'transport_item_add_price'), 'array'=>array('transport_item_city_ids'));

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

