<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品辅助属性模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @version    1.0
 * @todo
 */
class Base_ProductAssistModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_product_assist';
	public $_tablePrimaryKey = 'assist_id';
	public $_useCache        = false;

	public $fieldType = array('assist_item'=>'DOT');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'base_product_assist_cond'=>array(
            'type_id'=>null
		)
	);

	public $_validateRules = array('integer'=>array('assist_id', 'type_id', 'assist_is_search', 'assist_order'), 'array'=>array('assist_item'));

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

	/**
	 * 根据分类删除
	 *
	 * @param  int $type_id 类型id
	 * @return bool $del_flag 是否成功
	 * @access public
	 */
	public function removeAssist($assist_id)
	{
		$Base_ProductAssistItemModel = new Base_ProductAssistItemModel();
		$flag = $Base_ProductAssistItemModel->removeCond(array('assist_id'=>$assist_id));

		if ($flag)
		{
			$flag = $this->remove($assist_id);
		}

		return $flag;
	}


	/**
	 * 根据分类删除
	 *
	 * @param  int $type_id 类型id
	 * @return bool $del_flag 是否成功
	 * @access public
	 */
	public function removeByTypeId($type_id)
	{
		$assist_id_row = $this->findKey(array('type_id'=>$type_id));

		if ($assist_id_row)
		{
			//删除Items
			$Base_ProductAssistItemModel = new Base_ProductAssistItemModel();
			$flag = $Base_ProductAssistItemModel->removeCond(array('assist_id'=>$assist_id_row));

			if ($flag)
			{
				$flag = $this->remove($assist_id_row);
			}

		}
		else
		{
			$flag = true;
		}

		return $flag;
	}

}

