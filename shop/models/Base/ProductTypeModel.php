<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台自营 赠品 7天退货 品质承诺 破损补寄 急速物流 ： 默认 销量 人气 价格 等等字段也需要冗余到辅助属性表中
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
class Base_ProductTypeModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_product_type';
	public $_tablePrimaryKey = 'type_id';
	public $_useCache        = false;


	public $fieldType		= array('type_spec_ids'=>'DOT', 'type_brand_ids'=>'DOT', 'type_assist_ids'=>'DOT');
	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'base_product_type_cond'=>array(
			'type_is_draft'=>null,
			'type_name' => null,
		)
	);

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
	 * @param  int $column_row where查询条件, 需要设置在multiCond中, 方便处理为group名字,用来通过组更新缓存
	 * @param  string $group 组名称
	 * @param  int $page 当前页码
	 * @param  int $rows 每页显示记录数
	 * @param  int $sort 排序方式
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
	{
		//修改值 $column_row
		$data = $this->lists($column_row, $sort, $page, $rows);

		return $data;
	}

	/**
	 * 插入
	 * @param array $field_row 信息
	 * @return bool  是否成功
	 * @access public
	 */
	public function addType($field_row, $return_insert_id=false)
	{
		$type_id = $this->add($field_row, true);

		//创建表
		/*
		if ($type_id)
		{
			$Product_AssistDataModel = new Product_AssistDataModel($type_id);
			$create_flag = $Product_AssistDataModel->createProductTypeDataTable($type_id);
		}
		*/


		return $type_id;
	}

	/**
	 * 删除操作
	 * @param  mix  $table_primary_key_value
	 * @return bool $del_flag 是否成功
	 * @access public
	 */
	public function removeType($type_id)
	{
		//判断是否使用,有使用是否允许删除?
		$Base_ProductCategoryModel = new Base_ProductCategoryModel();
		$cat_id_row = $Base_ProductCategoryModel->findKey(array('type_id'=>$type_id));

		if ($cat_id_row)
		{
			$this->msg->setMessages(__('分类已经使用,禁止删除'));
			return false;
		}

		/*
		//删除表
		$Product_AssistDataModel = new Product_AssistDataModel(null);

		if (is_array($type_id))
		{
			foreach ($type_id as $item)
			{
				$flag = $Product_AssistDataModel->dropProductTypeDataTable($item);
			}
		}
		else
		{
			$flag = $Product_AssistDataModel->dropProductTypeDataTable($type_id);
		}
		*/

		//删除对应的辅助属性及value
		$Base_ProductAssistModel = new Base_ProductAssistModel();
		$flag = $Base_ProductAssistModel->removeByTypeId($type_id);

		if ($flag)
		{
			$flag = $this->remove($type_id);
		}

		return $flag;
	}


	/**
	 * 得到表名称
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public static function getProductTypeDataTableName($type_id)
	{
		return $table_name = sprintf('%sproduct_assist_map_%d', TABLE_SHOP_DATA_PREFIX, $type_id);;
	}
}
?>
