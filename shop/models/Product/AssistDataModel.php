<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 *
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
class Product_AssistDataModel extends Zero_Model
{
	public $_cacheName       = 'product';
	public $_tableName       = 'product_assist_data_53';
	public $_tablePrimaryKey = 'product_assist_data_id';
	public $_useCache        = false;
	public $_typeId          = null;
	
	public $fieldType = array(  );
	
	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'product_assist_data_53_cond'=>array(
		)
	);
	
	public $_validateRules = array( 'integer' => array( 'product_assist_data_id','product_id', ), );
	
	public $_validateLabels= array(  );
	
	
	/**
	 * @param string $user  User Object
	 * @var   string $db_id 指定需要连接的数据库Id
	 * @return void
	 */
	public function __construct($type_id, &$db_id='shop_data', &$user=null)
	{
		$this->_useCache  = CHE;
		$this->_typeId  = $type_id;
		
		$this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
		$this->_tableName = 'product_assist_data_' . $type_id;
		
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
	 * 得到表名称
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public static function getProductTypeDataTableName($type_id)
	{
		return $table_name = sprintf('%sproduct_assist_data_%d', TABLE_SHOP_DATA_PREFIX, $type_id);
	}
	
	/**
	 * 创建表名
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public function createProductTypeDataTable($type_id=null)
	{
		if (null == $type_id)
		{
			$type_id = $this->_typeId;
		}
		
		if ($type_id)
		{
			$table_name = Product_AssistDataModel::getProductTypeDataTableName($type_id);
			
			$drop_sql  = 'DROP TABLE IF EXISTS `' . $table_name . '`;';
			$drop_flag = $this->sql->exec($drop_sql);
			
			$create_sql = ' CREATE TABLE IF NOT EXISTS `' . $table_name . '` (
			  `product_assist_data_id` int(10) NOT NULL AUTO_INCREMENT COMMENT "主键",
			  `product_id` int(10) unsigned NOT NULL COMMENT "商品Id",
			   PRIMARY KEY  (`product_assist_data_id`),
			   KEY `product_id` (`product_id`)
			) ENGINE = Innodb DEFAULT CHARSET = utf8 AUTO_INCREMENT = 0 COMMENT="商品辅助属性数据";';
			
			$create_flag = $this->sql->exec($create_sql);
		}
		
		return $create_flag;
	}
	
	/**
	 * 添加字段
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public function addProductTypeDataTableField($assist_id, $type_id=null)
	{
		if (null == $type_id)
		{
			$type_id = $this->_typeId;
		}
		
		if ($type_id)
		{
			$table_name = Product_AssistDataModel::getProductTypeDataTableName($type_id);
			
			$field = "assist_item_id_" . $assist_id;
			$sql   = "ALTER TABLE `" . $table_name . "` ADD `$field` mediumint(8) unsigned NOT NULL DEFAULT '0'";  //需要根据类型判断, 如果是checkbox, 则string
			
			$flag = $this->sql->exec($sql);
		}
		
		return $flag;
	}
	
	
	/**
	 * 删除字段
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public function dropProductTypeDataTableField($assist_id, $type_id=null)
	{
		if (null == $type_id)
		{
			$type_id = $this->_typeId;
		}
		
		if ($type_id)
		{
			$table_name = Product_AssistDataModel::getProductTypeDataTableName($type_id);
			
			$field = "assist_item_id_" . $assist_id;
			$sql   = "ALTER TABLE `" . $table_name . "` DROP `$field`";  //需要根据类型判断, 如果是checkbox, 则string
			
			$flag = $this->sql->exec($sql);
		}
		
		return $flag;
	}
	
	/**
	 * 删除表名
	 * @param  mix  $type_id
	 * @return string   表名
	 * @access public
	 */
	public function dropProductTypeDataTable($type_id=null)
	{
		if (null == $type_id)
		{
			$type_id = $this->_typeId;
		}
		
		if ($type_id)
		{
			$table_name = Product_AssistDataModel::getProductTypeDataTableName($type_id);
			
			$drop_sql  = 'DROP TABLE IF EXISTS `' . $table_name . '`;';
			$drop_flag = $this->sql->exec($drop_sql);
		}
		
		return $drop_flag;
	}
}
?>
