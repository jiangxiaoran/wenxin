<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 产品索引-不读取数据只读主键模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-15, Javi
 * @version    1.0
 * @todo
 */
class Plantform_ProductIndexModel extends Zero_Model
{
	public $_cacheName       = 'product';
	public $_tableName       = 'plantform_product_index';
	public $_tablePrimaryKey = 'product_id';
	public $_useCache        = false;

	public $fieldType = array('product_name_index'=>'DOT', 'category_ids'=>'DOT', 'product_service_type_ids'=>'DOT', 'activity_type_ids'=>'DOT', 'contract_type_ids'=>'DOT', 'product_assist_data'=>'DOT', 'product_sale_district_ids'=>'DOT', 'product_region_district_ids'=>'DOT', 'product_tags'=>'DOT', 'store_category_ids'=>'DOT');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'plantform_product_index_cond'=>array(
			'product_id'=>null,
			'product_name'=>null,
			'product_name_index'=>null,
			'store_id'=>null,
			'category_id'=>null,
			'type_id'=>null,
			'product_quantity'=>null,
			'product_warn_quantity'=>null,
			'brand_id'=>null,
			'brand_name'=>null,
			'product_service_type_ids'=>null,
			'product_state_id'=>null,
			'product_verify_id'=>null,
			'product_is_invoices'=>null,
			'product_is_return'=>null,
			'product_is_recommend'=>null,
			'product_is_pre_sale'=>null,
			'product_is_virtual'=>null,
			'product_assist_data'=>null,
			'activity_type_ids'=>null,
			'store_category_ids'=>null,
			'category_ids'=>null,
			'contract_type_ids'=>null,
			'product_unit_price'=>null,
			'product_unit_points'=>null,
			'product_sale_district_ids'=>null,
			'product_region_district_ids'=>null,
			'product_tags'=>null,
			'store_is_selfsupport'=>null,
			'kind_id'=>null,
			'store_is_open'=>null,
			'product_type' =>null,
			'product_stock_status' => null,
			'product_is_distribution' => null,
            'product_plantform_price'=>null
		)
	);

	public $_validateRules = array('array'=>array('product_name_index', 'category_ids', 'product_service_type_ids', 'activity_type_ids', 'contract_type_ids', 'product_assist_data', 'product_sale_district_ids', 'product_region_district_ids', 'product_tags'), 'integer'=>array('store_id', 'store_is_open', 'category_id', 'type_id', 'product_quantity', 'product_warn_quantity', 'brand_id', 'product_state_id', 'product_verify_id', 'product_is_invoices', 'product_is_return', 'product_is_recommend', 'product_stock_status', 'kind_id', 'product_sale_num', 'product_favorite_num', 'product_evaluation_num'), 'numeric'=>array('product_unit_price', 'product_freight'));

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

