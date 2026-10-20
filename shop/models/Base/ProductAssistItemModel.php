<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品辅助属性值模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class Base_ProductAssistItemModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_product_assist_item';
	public $_tablePrimaryKey = 'assist_item_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'base_product_assist_item_cond'=>array(
            'assist_id'=>null,
            'assist_item_order'=>null,
            'assist_item_name' => null ,
		)
	);

	public $_validateRules = array('integer'=>array('assist_item_id', 'assist_id', 'assist_item_order'));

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
	public function getLists($column_row=array(), $sort=array('assist_item_order'=>'ASC'), $page=1, $rows=500)
	{
		//修改值 $column_row
		$data = $this->lists($column_row, $sort, $page, $rows);

		return $data;
	}

	public function fixProductAssistItem( $data ){
		
		foreach ($data as $key => $row ) {
			$data[$key]['assist_item_row'] = array_values($this->find(['assist_id'=>$row['assist_id']],['assist_item_order'=>'desc']));
		}

		return $data;
	}
}

