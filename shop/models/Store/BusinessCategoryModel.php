<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 店铺经营类目绑定
模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class Store_BusinessCategoryModel extends Zero_Model
{
	public $_cacheName       = 'store';
	public $_tableName       = 'store_business_category';
	public $_tablePrimaryKey = 'store_business_category_id';
	public $_useCache        = false;

	public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'store_business_category_cond'=>array(
			'store_id' => null,
			'store_business_category_enable' => null,
			'store_business_category_state_id' => null,
			 'category_id' => null ,
		)
	);

	public $_validateRules = array('integer'=>array('store_business_category_id', 'store_id', 'category_id', 'store_business_category_enable'), 'numeric'=>array('store_business_category_commission_rate'));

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
		
        $category_rows = Base_ProductCategoryModel::getInstance()->get(array_column_unique($data['items'],'category_id'));

        foreach($data['items'] as $k => $item)
        {
            $data['items'][$k]['category_name'] = $category_rows[$item['category_id']]['category_name'];
        }

		return $data;
	}


	public function fixBusinessCategoryData( $data ){
		if( $data ){
			$store_ids = array_column($data['items'], 'store_id');

			$store_rows = Store_BaseModel::getInstance()->get( $store_ids );

			$user_ids = array_column($store_rows,'user_id');

			$user_rows = User_BaseModel::getInstance()->get( $user_ids );

			foreach ($data['items'] as $key => $item ) {
				$data['items'][$key]['store_name'] = $store_rows[$item['store_id']]['store_name'];
				$data['items'][$key]['user_id']    = $store_rows[$item['store_id']]['user_id'];
				$data['items'][$key]['user_account']  = $user_rows[$store_rows[$item['store_id']]['user_id']]['user_account'];

			}
		}

		return $data;
	}
}

